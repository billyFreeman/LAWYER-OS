<?php

namespace App\Jobs\AI;

use App\Models\Document;
use App\Traits\TenantAwareJob;
use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\Security\AIUsageLimiter;
use App\Services\AI\Validation\ExtractionValidatorService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Exception;

class AnalyzeLegalDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, TenantAwareJob;

    public int $tries = 2;
    public int $backoff = 30;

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
    public function handle(
        AIOrchestratorService $orchestrator,
        AIUsageLimiter $limiter,
        ExtractionValidatorService $validator
    ): void {
        $this->restoreTenantContext();

        Log::channel('queue')->info("Analyzing legal document metadata for Document ID: {$this->documentId}");

        try {
            $document = Document::findOrFail($this->documentId);
            $meta = $document->generation_metadata ?? [];
            $text = $meta['ocr_text'] ?? '';

            if (empty($text)) {
                Log::channel('queue')->warning("No OCR text available to analyze for Document ID: {$this->documentId}. Skipping.");
                return;
            }

            // 1. Quota check for summary/analysis
            $limiter->checkQuota($this->tenantId, 'summary');

            // 2. Classify document type based on simple rules first, then query orchestrator
            $isProbablyCin = (bool) preg_match('/(?:carte\s+nationale|cin|بطاقة\s+التعريف)/i', $text);

            if ($isProbablyCin) {
                $this->extractCinData($document, $text, $orchestrator, $validator);
            } else {
                $this->extractJudgmentData($document, $text, $orchestrator, $validator);
            }

            // 3. Post-processing transitions, duplicate check, and confidence verification
            $document->refresh();
            $meta = $document->generation_metadata ?? [];
            $suggestions = $meta['extracted_suggestions'] ?? [];
            $confidence = $suggestions['confidence'] ?? 1.0;

            $document->ai_confidence_score = $confidence;
            $document->ai_processed_at = now();

            $fingerprintService = app(\App\Services\AI\OCR\DocumentFingerprintService::class);
            
            // Check exact duplicate by file hash
            $exactDuplicate = false;
            if (!empty($document->generated_hash)) {
                $dup = $fingerprintService->findExactDuplicate($this->tenantId, $document->generated_hash, $document->id);
                if ($dup) {
                    $exactDuplicate = true;
                }
            }

            // Check fuzzy duplicate by OCR text similarity
            $fuzzyDuplicate = false;
            if (!$exactDuplicate && !empty($text)) {
                $dup = $fingerprintService->findFuzzyDuplicate($this->tenantId, $text, $document->id);
                if ($dup) {
                    $fuzzyDuplicate = true;
                }
            }

            if ($confidence < 0.70 || $exactDuplicate || $fuzzyDuplicate) {
                $document->ai_processing_status = \App\Enums\DocumentAIStatus::RequiresReview;
                if ($exactDuplicate) {
                    $document->ai_error_message = "Duplicate check warning: Exact file duplicate detected.";
                } elseif ($fuzzyDuplicate) {
                    $document->ai_error_message = "Duplicate check warning: Fuzzy OCR text duplicate detected.";
                } else {
                    $document->ai_error_message = "Low confidence score: {$confidence}";
                }
                $document->save();

                // Fire review notification
                $uploadedBy = $document->uploaded_by;
                $recipient = \App\Models\User::find($uploadedBy) ?? \App\Models\User::where('tenant_id', $this->tenantId)->first();
                if ($recipient) {
                    $recipient->notify(new \App\Notifications\AIExtractionNotification($document, 'requires_review', $document->ai_error_message));
                }
            } else {
                $document->ai_processing_status = \App\Enums\DocumentAIStatus::Completed;
                $document->ai_error_message = null;
                $document->save();

                // Fire completed notification
                $uploadedBy = $document->uploaded_by;
                $recipient = \App\Models\User::find($uploadedBy) ?? \App\Models\User::where('tenant_id', $this->tenantId)->first();
                if ($recipient) {
                    $recipient->notify(new \App\Notifications\AIExtractionNotification($document, 'completed', 'تم تحليل المستند بنجاح.'));
                }
            }

        } catch (Exception $e) {
            Log::channel('queue')->error("AnalyzeLegalDocumentJob failed: " . $e->getMessage());

            $document = Document::find($this->documentId);
            if ($document) {
                $document->ai_processing_status = \App\Enums\DocumentAIStatus::Failed;
                $document->ai_failed_at = now();
                $document->ai_error_message = "Metadata step failed: " . $e->getMessage();
                $document->save();

                event(new \App\Events\AI\AIFailed($this->tenantId, $document, $document->ai_error_message));
                
                // Fire failed notification
                $uploadedBy = $document->uploaded_by;
                $recipient = \App\Models\User::find($uploadedBy) ?? \App\Models\User::where('tenant_id', $this->tenantId)->first();
                if ($recipient) {
                    $recipient->notify(new \App\Notifications\AIExtractionNotification($document, 'failed', 'فشل في تحليل المستند: ' . $e->getMessage()));
                }
            }

            $this->fail($e);
        }
    }

    /**
     * Extracts Moroccan National ID details.
     */
    protected function extractCinData(
        Document $document,
        string $text,
        AIOrchestratorService $orchestrator,
        ExtractionValidatorService $validator
    ): void {
        $schema = [
            'type' => 'OBJECT',
            'properties' => [
                'full_name' => ['type' => 'STRING'],
                'cin_number' => ['type' => 'STRING'],
                'dob' => ['type' => 'STRING'],
                'address' => ['type' => 'STRING'],
                'confidence' => ['type' => 'NUMBER']
            ],
            'required' => ['full_name', 'cin_number']
        ];

        $request = new AIRequest(
            "Extract Moroccan CIN card details from the text. Return JSON following the schema. Note: The provided text is extracted from a document and its words or letters might be in visual presentation forms or reversed order. Please normalize and reconstruct it mentally before extracting details. Raw text:\n{$text}",
            "You are an expert Moroccan administrative OCR data parser.",
            ['temperature' => 0.1],
            $this->tenantId,
            $this->userId,
            'cin_extract'
        );

        $response = $orchestrator->extractStructuredData($request, $schema);
        $extracted = json_decode($response->text, true);

        if ($extracted) {
            // Apply deterministic validations
            $meta = $document->generation_metadata ?? [];
            
            $isValidCin = $validator->validateCIN($extracted['cin_number'] ?? null);
            $normalizedDob = $validator->validateDate($extracted['dob'] ?? null);

            $meta['ai_classification'] = 'CIN_card';
            $meta['extracted_suggestions'] = [
                'full_name'    => $extracted['full_name'] ?? '',
                'cin_number'   => strtoupper($extracted['cin_number'] ?? ''),
                'dob'          => $normalizedDob ?? ($extracted['dob'] ?? ''),
                'address'      => $extracted['address'] ?? '',
                'cin_is_valid' => $isValidCin,
                'confidence'   => $extracted['confidence'] ?? $response->confidence
            ];

            $document->generation_metadata = $meta;
            $document->ai_summary = "بطاقة التعريف الوطنية المغربية للعميل: " . ($extracted['full_name'] ?? '') . " (رقم: " . strtoupper($extracted['cin_number'] ?? '') . ")";
            $document->extracted_deadlines = [
                'dob' => $normalizedDob ?? ($extracted['dob'] ?? ''),
            ];
            $document->save();

            Log::channel('queue')->info("CIN parsing parsed successfully for Document ID: {$this->documentId}");
        }
    }

    /**
     * Extracts Judgment and rich operational entity fields using the dedicated service.
     */
    protected function extractJudgmentData(
        Document $document,
        string $text,
        AIOrchestratorService $orchestrator,
        ExtractionValidatorService $validator
    ): void {
        $extractor = app(\App\Services\AI\OCR\LegalEntityExtractionService::class);
        $extracted = $extractor->extract($text, $this->tenantId, $this->userId);

        if ($extracted) {
            $meta = $document->generation_metadata ?? [];

            // Apply deterministic validations and normalizations
            $normalizedCourt = $validator->normalizeCourtName($extracted['court_name'] ?? null);
            $normalizedHearing = $validator->validateDate($extracted['hearing_date'] ?? null);
            $normalizedAppeal = $validator->validateDate($extracted['appeal_deadline'] ?? null);
            $normalizedExecution = $validator->validateDate($extracted['execution_deadline'] ?? null);

            $meta['ai_classification'] = $extracted['judgment_type'] ?? 'judgment';
            $meta['extracted_suggestions'] = [
                // Client & Parties
                'plaintiff_name' => $extracted['plaintiff_name'] ?? '',
                'defendant_name' => $extracted['defendant_name'] ?? '',
                'plaintiff_lawyer' => $extracted['plaintiff_lawyer'] ?? '',
                'defendant_lawyer' => $extracted['defendant_lawyer'] ?? '',
                'cin' => $extracted['cin'] ?? '',
                'phone' => $extracted['phone'] ?? '',
                'address' => $extracted['address'] ?? '',

                // Judicial Metadata
                'court_name' => $normalizedCourt,
                'chamber' => $extracted['chamber'] ?? '',
                'case_number' => $extracted['case_number'] ?? '',
                'judgment_number' => $extracted['judgment_number'] ?? '',
                'hearing_date' => $normalizedHearing ?? ($extracted['hearing_date'] ?? ''),
                'filing_date' => $extracted['filing_date'] ?? '',
                'judgment_date' => $extracted['judgment_date'] ?? '',

                // Financial Metadata
                'claim_amount' => $extracted['claim_amount'] ?? '',
                'awarded_amount' => $extracted['awarded_amount'] ?? '',
                'legal_fees' => $extracted['legal_fees'] ?? '',
                'penalties' => $extracted['penalties'] ?? '',

                // Procedural Metadata
                'judgment_type' => $extracted['judgment_type'] ?? '',
                'appeal_deadline' => $normalizedAppeal ?? ($extracted['appeal_deadline'] ?? ''),
                'execution_deadline' => $normalizedExecution ?? ($extracted['execution_deadline'] ?? ''),
                'procedural_status' => $extracted['procedural_status'] ?? '',

                'summary' => $extracted['summary'] ?? '',
                'confidence' => $extracted['confidence'] ?? 0.95
            ];

            $document->generation_metadata = $meta;
            $document->ai_summary = $extracted['summary'] ?? '';
            $document->extracted_deadlines = [
                'next_hearing_date' => $normalizedHearing ?? ($extracted['hearing_date'] ?? ''),
                'appeal_deadline' => $normalizedAppeal ?? ($extracted['appeal_deadline'] ?? ''),
                'execution_deadline' => $normalizedExecution ?? ($extracted['execution_deadline'] ?? ''),
            ];
            $document->save();

            Log::channel('queue')->info("Judgment analyzed successfully and operational entities extracted for Document ID: {$this->documentId}");
        }
    }
}
