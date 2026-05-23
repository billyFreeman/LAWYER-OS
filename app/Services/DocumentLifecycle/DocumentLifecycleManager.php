<?php

namespace App\Services\DocumentLifecycle;

use App\Models\Document;
use Illuminate\Support\Facades\Log;

class DocumentLifecycleManager implements DocumentLifecycleManagerInterface
{
    public function markUploaded(Document $document): void
    {
        Log::info('document.lifecycle.uploaded', [
            'document_id' => $document->id,
            'tenant_id' => $document->tenant_id,
            'file_path' => $document->file_path,
        ]);
    }

    public function markProcessing(Document $document): void
    {
        Log::info('document.lifecycle.processing', [
            'document_id' => $document->id,
            'tenant_id' => $document->tenant_id,
        ]);
    }

    public function markCompleted(Document $document): void
    {
        Log::info('document.lifecycle.completed', [
            'document_id' => $document->id,
            'tenant_id' => $document->tenant_id,
        ]);
    }

    public function markFailed(Document $document, ?string $reason = null): void
    {
        Log::warning('document.lifecycle.failed', [
            'document_id' => $document->id,
            'tenant_id' => $document->tenant_id,
            'reason' => $reason,
        ]);
    }
}
