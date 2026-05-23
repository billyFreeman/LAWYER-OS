<?php

namespace App\Services\Signature;

use App\Models\Document;
use App\Models\DocumentSignature;
use App\Models\DocumentSignatureEvent;
use App\Models\SignatureRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class DocumentSignatureService
{
    protected \App\Services\Upload\UploadService $uploadService;
    protected \App\Services\Storage\FilePathService $filePathService;

    public function __construct()
    {
        $this->uploadService = app(\App\Services\Upload\UploadService::class);
        $this->filePathService = app(\App\Services\Storage\FilePathService::class);
    }
    /**
     * Create a new signature request for a document.
     */
    public function requestSignature(Document $document, array $data): SignatureRequest
    {
        return DB::transaction(function () use ($document, $data) {
            $request = SignatureRequest::create([
                'tenant_id' => $document->tenant_id,
                'document_id' => $document->id,
                'requested_by' => auth()->id(),
                'signer_name' => $data['signer_name'],
                'signer_email' => $data['signer_email'] ?? null,
                'signer_phone' => $data['signer_phone'] ?? null,
                'signer_order' => $data['signer_order'] ?? 1,
                'token' => Str::random(64),
                'verification_method' => $data['verification_method'] ?? 'email',
                'expires_at' => isset($data['expires_in_days']) ? now()->addDays($data['expires_in_days']) : null,
                'status' => 'pending',
            ]);

            $this->logEvent($request, 'created', [
                'signer_name' => $request->signer_name,
                'signer_email' => $request->signer_email,
            ]);

            return $request;
        });
    }

    /**
     * Complete the signing process for a request.
     */
    public function signDocument(SignatureRequest $request, array $data): DocumentSignature
    {
        return DB::transaction(function () use ($request, $data) {
            // 1. Handle Signature Image
            $signaturePath = null;
            if (isset($data['signature_data'])) {
                $signatureData = $data['signature_data']; // base64
                $signatureData = str_replace('data:image/png;base64,', '', $signatureData);
                $signatureData = str_replace(' ', '+', $signatureData);
                $content = base64_decode($signatureData);
                $signaturePath = $this->uploadService->storeRaw($content, 'signatures', 'png', $request->tenant_id);
            }

            // 3. Create Signature Record
            $signature = DocumentSignature::create([
                'tenant_id' => $request->tenant_id,
                'document_id' => $request->document_id,
                'signature_request_id' => $request->id,
                'signed_by_user_id' => auth()->id(),
                'signer_name' => $request->signer_name,
                'signer_email' => $request->signer_email,
                'signature_type' => $data['signature_type'] ?? 'drawn',
                'signature_path' => $signaturePath,
                'signed_pdf_path' => 'pending',
                'signature_hash' => 'pending',
                'signed_at' => now(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'device_fingerprint' => $data['device_fingerprint'] ?? null,
                'verification_code' => $data['verification_code'] ?? null,
                'verification_method' => $request->verification_method,
            ]);

            // 4. Update Request Status
            $request->update([
                'status' => 'signed',
                'signed_at' => now(),
            ]);

            // 5. Dispatch PDF Generation Job (Async)
            \App\Jobs\Documents\GenerateDocumentPdfJob::dispatchAfterResponse($request->document, true);

            // 6. Log Event
            $this->logEvent($request, 'signed', [
                'signature_id' => $signature->id,
            ]);

            return $signature;
        });
    }

    /**
     * Get the next pending signature request for sequential signing.
     */
    public function getNextPendingRequest(Document $document): ?SignatureRequest
    {
        return SignatureRequest::where('document_id', $document->id)
            ->where('status', 'pending')
            ->orderBy('signer_order', 'asc')
            ->first();
    }

    /**
     * Check if a specific request is allowed to sign (based on order).
     */
    public function isAllowedToSign(SignatureRequest $request): bool
    {
        $nextRequest = $this->getNextPendingRequest($request->document);
        
        if (!$nextRequest) return false;
        
        return $nextRequest->id === $request->id;
    }

    /**
     * Generate the final signed PDF with all signatures.
     */
    protected function generateSignedPdf(Document $document, $signatures): string
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('documents.signed-pdf', [
            'document' => $document,
            'signatures' => $signatures,
        ]);

        $content = $pdf->output();
        $path = $this->uploadService->storeRaw($content, 'documents', 'pdf', $document->tenant_id);
        return $path;
    }

    /**
     * Generate the audit certificate PDF.
     */
    public function generateAuditCertificate(Document $document): string
    {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('documents.audit-certificate', [
            'document' => $document,
        ]);

        $content = $pdf->output();
        $path = $this->uploadService->storeRaw($content, 'documents', 'pdf', $document->tenant_id);
        return $path;
    }

    /**
     * Log a signature event for audit trail.
     */
    public function logEvent(SignatureRequest|Document $model, string $type, array $metadata = []): DocumentSignatureEvent
    {
        $documentId = $model instanceof Document ? $model->id : $model->document_id;
        $requestId = $model instanceof SignatureRequest ? $model->id : null;

        return DocumentSignatureEvent::create([
            'tenant_id' => $model->tenant_id,
            'document_id' => $documentId,
            'signature_request_id' => $requestId,
            'event_type' => $type,
            'actor_name' => $model instanceof SignatureRequest ? $model->signer_name : (auth()->user()?->name ?? 'System'),
            'actor_email' => $model instanceof SignatureRequest ? $model->signer_email : (auth()->user()?->email ?? null),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    /**
     * Generate the immutable SHA256 hash of a file.
     */
    public function generateFileHash(string $path, string $disk = 'local'): string
    {
        $content = \Illuminate\Support\Facades\Storage::disk($disk)->get($path);
        return hash('sha256', $content);
    }
    
    /**
     * Verify the integrity of a signed document by comparing hashes.
     */
    public function verifyIntegrity(DocumentSignature $signature): bool
    {
        $disk = $signature->storage_disk ?? app(\App\Services\Storage\StorageResolverService::class)->resolve('documents');
        if (!\Illuminate\Support\Facades\Storage::disk($disk)->exists($signature->signed_pdf_path)) {
            return false;
        }

        $currentHash = $this->generateFileHash($signature->signed_pdf_path, $disk);
        return hash_equals($signature->signature_hash, $currentHash);
    }
}
