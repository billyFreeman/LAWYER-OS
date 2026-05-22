<?php

namespace App\Jobs\AI;

use App\Models\Document;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class RetryDocumentAIProcessingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, TenantAwareJob;

    protected int $documentId;
    protected ?int $userId;

    public function __construct(int $documentId, int $tenantId, ?int $userId = null)
    {
        $this->documentId = $documentId;
        $this->tenantId = $tenantId;
        $this->userId = $userId;

        $this->onQueue('ai');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->restoreTenantContext();

        Log::channel('queue')->info("Manually retrying AI processing for Document ID: {$this->documentId}");

        $document = Document::findOrFail($this->documentId);

        // Reset tracking parameters
        $document->ai_processing_status = \App\Enums\DocumentAIStatus::Queued;
        $document->ai_failed_at = null;
        $document->ai_error_message = null;
        $document->ai_confidence_score = null;
        $document->save();

        // Re-dispatch OCR pipeline which subsequently triggers analyze job
        ProcessDocumentOCRJob::dispatch($this->documentId, $this->tenantId, $this->userId);

        Log::channel('queue')->info("Successfully re-queued AI processing pipelines for Document ID: {$this->documentId}");
    }
}
