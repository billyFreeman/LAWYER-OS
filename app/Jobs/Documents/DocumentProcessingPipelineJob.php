<?php

namespace App\Jobs\Documents;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Document;
use App\Services\DocumentLifecycle\DocumentLifecycleManagerInterface;
use Illuminate\Support\Facades\Log;
use Throwable;

class DocumentProcessingPipelineJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $documentId;

    public function __construct(int $documentId)
    {
        $this->documentId = $documentId;
    }

    public function handle(DocumentLifecycleManagerInterface $lifecycle): void
    {
        // Placeholder orchestration: dispatch OCR, AI extraction, indexing, thumbnails.
        $document = Document::find($this->documentId);
        if (! $document) {
            Log::warning("DocumentProcessingPipelineJob: document {$this->documentId} not found");
            return;
        }

        $lifecycle->markProcessing($document);

        try {
            // Mark as queued for processing (non-blocking)
            $document->update(['storage_status' => 'scanned']);

            // Future: dispatch OCR job, indexing job, thumbnail job
            Log::info("DocumentProcessingPipelineJob: queued downstream jobs for document {$this->documentId}");
        } catch (Throwable $exception) {
            $lifecycle->markFailed($document, $exception->getMessage());
            Log::error("DocumentProcessingPipelineJob failed for document {$this->documentId}", [
                'exception' => $exception->getMessage(),
            ]);
            throw $exception;
        }
    }

    public function failed(Throwable $exception): void
    {
        $document = Document::find($this->documentId);
        if ($document) {
            app(DocumentLifecycleManagerInterface::class)->markFailed($document, $exception->getMessage());
        }

        Log::error("DocumentProcessingPipelineJob failed after queue execution for document {$this->documentId}", [
            'exception' => $exception->getMessage(),
        ]);
    }
}
