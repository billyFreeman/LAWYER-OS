<?php

namespace App\Services;

use App\Models\Document;
use App\Models\LegalCase;
use App\Services\Storage\FilePathService;
use App\Services\Storage\StorageResolverService;
use App\Services\Upload\UploadService;
use App\Services\DocumentLifecycle\DocumentLifecycleManagerInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Jobs\Documents\DocumentProcessingPipelineJob;

class DocumentService extends BaseService
{
    protected StorageResolverService $storageResolver;
    protected FilePathService $filePathService;
    protected UploadService $uploadService;
    protected DocumentLifecycleManagerInterface $lifecycle;

    public function __construct(
        StorageResolverService $storageResolver,
        FilePathService $filePathService,
        UploadService $uploadService,
        DocumentLifecycleManagerInterface $lifecycle
    ) {
        $this->storageResolver = $storageResolver;
        $this->filePathService = $filePathService;
        $this->uploadService = $uploadService;
        $this->lifecycle = $lifecycle;
    }
    /**
     * Store a new document and its physical file.
     * 
     * @param array $data Validated data from StoreDocumentRequest
     * @return Document
     */
    public function store(array $data): Document
    {
        return DB::transaction(function () use ($data) {
            $file = $data['file'];
            $caseId = $data['case_id'];
            $case = LegalCase::findOrFail($caseId);
            
            // SECURITY: Use the case's tenant_id if tenant() helper is null (e.g. SuperAdmin)
            $tenantId = tenant() ?? $case->tenant_id;

            // 1. Determine safe extension and filename
            $origName = $file->getClientOriginalName();
            $extension = pathinfo($origName, PATHINFO_EXTENSION) ?: $file->getClientOriginalExtension();
            $extension = $this->filePathService->sanitizeExtension($extension) ?? '';
            $filename = $this->filePathService->generateFilename($extension);

            // 2. Store file through the centralized upload service to preserve tenant isolation and resolver behavior.
            $path = $this->uploadService->storeUploadedFile($file, 'documents', $tenantId);
            $diskName = $this->storageResolver->resolve('documents');

            // 3. Compute checksum (sha256) where possible
            $checksum = null;
            try {
                $realPath = $file->getRealPath();
                if ($realPath && file_exists($realPath)) {
                    $checksum = hash_file('sha256', $realPath);
                } else {
                    $checksum = hash('sha256', $file->get());
                }
            } catch (\Throwable $e) {
                $checksum = null;
            }

            // Resolve storage provider driver
            $storageProvider = $this->storageResolver->provider('documents');

            // 5. Persist metadata to DB (preserve existing fields for backward compatibility)
            $document = new Document([
                'case_id'           => $caseId,
                'name'              => $data['name'],
                'original_name'     => $origName,
                'original_filename' => $origName,
                'file_path'         => $path,
                'storage_path'      => $path,
                'size'              => $file->getSize(),
                'mime_type'         => $file->getClientMimeType(),
                'extension'         => $extension,
                'disk'              => $diskName,
                'storage_disk'      => $diskName,
                'storage_provider'  => $storageProvider,
                'checksum'          => $checksum,
                'visibility'        => 'private',
                'is_generated'      => $data['is_generated'] ?? false,
                'template_id'       => $data['template_id'] ?? null,
            ]);

            // Security: Manually set sensitive fields
            $document->uploaded_by = auth()->id();
            // tenant_id is auto-handled by the BelongsToTenant trait but we can be explicit if needed:
            $document->tenant_id = $tenantId;

            $document->save();

            $this->lifecycle->markUploaded($document);

            // Dispatch async processing pipeline (OCR, AI, indexing) in background
            DocumentProcessingPipelineJob::dispatch($document->id);

            // 5. Log Activity for the Case
            if ($case) {
                $case->activities()->create([
                    'tenant_id' => $tenantId,
                    'user_id'   => auth()->id(),
                    'action'    => 'document_uploaded',
                    'properties' => [
                        'document_id'   => $document->id,
                        'document_name' => $document->name,
                    ],
                ]);
            }

            return $document;
        });
    }
}
