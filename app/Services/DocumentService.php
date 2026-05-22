<?php

namespace App\Services;

use App\Models\Document;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentService extends BaseService
{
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

            // 1. Generate unique filename to prevent overwrites
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            
            // 2. Define storage path: documents/{tenant_id}/{case_id}/
            $storagePath = "documents/{$tenantId}/{$caseId}";
            
            // 3. Store file physically on 'local' disk (private)
            $path = $file->storeAs($storagePath, $filename, 'local');

            // 4. Persist metadata to DB
            $document = new Document([
                'case_id'       => $caseId,
                'name'          => $data['name'],
                'original_name' => $file->getClientOriginalName(),
                'file_path'     => $path,
                'size'          => $file->getSize(),
                'mime_type'     => $file->getMimeType(),
                'disk'          => 'local',
                'is_generated'  => $data['is_generated'] ?? false,
                'template_id'   => $data['template_id'] ?? null,
            ]);

            // Security: Manually set sensitive fields
            $document->uploaded_by = auth()->id();
            // tenant_id is auto-handled by the BelongsToTenant trait but we can be explicit if needed:
            $document->tenant_id = $tenantId;

            $document->save();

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
