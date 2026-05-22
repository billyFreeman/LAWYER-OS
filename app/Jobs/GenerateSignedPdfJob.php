<?php

namespace App\Jobs;

use App\Models\Document;
use App\Models\DocumentSignature;
use App\Services\Signature\DocumentSignatureService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateSignedPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected Document $document,
        protected DocumentSignature $signature
    ) {}

    public function handle(DocumentSignatureService $service): void
    {
        $signatures = $this->document->signatures()->get();
        
        $pdfPath = $service->generateSignedPdf($this->document, $signatures);

        $this->signature->update([
            'signed_pdf_path' => $pdfPath,
            'signature_hash' => $service->generateFileHash($pdfPath),
        ]);

        $service->logEvent($this->document, 'pdf_generated', [
            'signature_id' => $this->signature->id,
            'hash' => $this->signature->signature_hash,
        ]);
        
        // Dispatch Audit Certificate Job if this is the final signer
        // For simplicity, we dispatch it for every signature in this phase
        GenerateAuditCertificateJob::dispatch($this->document);
    }
}
