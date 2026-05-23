<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class DocumentUploadApiController extends BaseApiController
{
    /**
     * Upload a single file (MVP) using a chunk-ready architecture.
     */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|max:51200', // max 50MB
            'type' => 'required|string|in:document,ocr,cin,vault',
            // 'chunk_index' => 'nullable|integer', // Prepared for chunking
            // 'total_chunks' => 'nullable|integer',
        ]);

        $file = $request->file('file');
        
        // TODO: Pass to UploadService -> StorageResolverService -> Queue dispatch
        // For now, simulate the architecture by returning the required payload
        
        $uploadId = Str::uuid()->toString();

        $data = [
            'upload_id' => $uploadId,
            'status' => 'processing', // Could be 'completed' if synchronous MVP
            'polling_url' => url('/api/v1/ai/status/' . $uploadId), // Mock polling url
            'file' => [
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]
        ];

        return $this->success($data, 'File upload initiated successfully', 202);
    }
}
