<?php

namespace App\Jobs\AI;

use App\Models\Document;
use App\Traits\TenantAwareJob;
use App\Services\AI\OCR\OCRPipelineService;
use App\Services\AI\Security\PromptSanitizerService;
use App\Services\AI\Security\AIUsageLimiter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Exception;

class ProcessDocumentOCRJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, TenantAwareJob;
    
    public int $tries = 3;
    public int $backoff = 15;

    protected int $documentId;
    protected ?int $userId;

    public function __construct(int $documentId, int $tenantId, ?int $userId = null)
    {
        $this->documentId = $documentId;
        $this->tenantId = $tenantId;
        $this->userId = $userId;
        
        $this->onQueue('ai');
    }

    public function handle(
        OCRPipelineService $ocrService,
        PromptSanitizerService $sanitizer,
        AIUsageLimiter $limiter
    ): void {
        $this->restoreTenantContext();

        Log::channel('queue')->info("Processing asynchronous OCR job for Document ID: {$this->documentId}");

        try {
            $document = Document::findOrFail($this->documentId);
            
            // Transition status to Processing
            $document->ai_processing_status = \App\Enums\DocumentAIStatus::Processing;
            $document->save();

            $filePath = \Illuminate\Support\Facades\Storage::disk('local')->path($document->file_path);

            if (!file_exists($filePath)) {
                $filePath = storage_path('app/' . $document->file_path);
                if (!file_exists($filePath)) {
                    $filePath = $document->file_path; // Fallback to raw string path if base is already absolute
                }
            }

            // 1. Quota Audit Check
            $limiter->checkQuota($this->tenantId, 'ocr', [
                'size_bytes' => $document->size ?? 0,
                'pages' => 1 // Single page or direct file processing
            ]);

            // 2. Execute Local OCR subprocess
            $ocrResult = $ocrService->executeOCR($filePath);

            // 3. Clean raw output against prompt injection
            $sanitizedText = $sanitizer->sanitize($ocrResult['text'] ?? '');

            // 4. Update Document Model metadata
            $meta = $document->generation_metadata ?? [];
            $meta['ocr_text'] = $sanitizedText;
            $meta['ocr_confidence'] = $ocrResult['confidence'] ?? 1.0;
            $meta['ocr_pages'] = $ocrResult['pages'] ?? [];
            $meta['detected_language'] = $ocrResult['detected_language'] ?? 'fra';
            
            $document->generation_metadata = $meta;
            $document->save();

            Log::channel('queue')->info("OCR Process completed successfully for Document ID: {$this->documentId} (Confidence: {$ocrResult['confidence']})");

            // 5. Dispatch Document Metadata Analysis
            AnalyzeLegalDocumentJob::dispatch($this->documentId, $this->tenantId, $this->userId);

        } catch (Exception $e) {
            Log::channel('queue')->error("OCR Job execution failed: " . $e->getMessage());
            
            $document = Document::find($this->documentId);
            if ($document) {
                $document->ai_processing_status = \App\Enums\DocumentAIStatus::Failed;
                $document->ai_failed_at = now();
                $document->ai_error_message = "OCR step failed: " . $e->getMessage();
                $document->save();

                // Broadcast failure event
                event(new \App\Events\AI\AIFailed($this->tenantId, $document, $document->ai_error_message));
            }

            $this->fail($e);
        }
    }
}
