<?php

namespace App\Jobs\AI;

use App\Models\ClientAIExtraction;
use App\Traits\TenantAwareJob;
use App\Services\AI\OCR\ClientIntakeExtractionService;
use App\Services\AI\OCR\OCRConfidenceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class ProcessClientIntakeOCRJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, TenantAwareJob;

    public int $tries = 2;
    public int $backoff = 15;

    protected int $extractionId;
    protected ?int $userId;

    public function __construct(int $extractionId, int $tenantId, ?int $userId = null)
    {
        $this->extractionId = $extractionId;
        $this->tenantId = $tenantId;
        $this->userId = $userId;

        $this->onQueue('ai');
    }

    /**
     * Execute the job.
     */
    public function handle(
        ClientIntakeExtractionService $extractionService,
        OCRConfidenceService $confidenceService
    ): void {
        $this->restoreTenantContext();
        
        Log::channel('queue')->info("Processing AI Client Intake OCR for Extraction ID: {$this->extractionId}");

        $extraction = ClientAIExtraction::findOrFail($this->extractionId);
        $extraction->processing_status = 'processing';
        $extraction->save();

        $startTime = microtime(true);

        try {
            $uploadedFiles = $extraction->uploaded_files ?? [];
            $results = [];
            $resultsText = [];
            
            // 1. First Pass: Fast local Tesseract OCR to classify the document type
            foreach ($uploadedFiles as $file) {
                $rawText = $extractionService->extractTextWithTesseract($file);
                $resultsText[] = $rawText;
            }

            // Classify document type based on OCR raw text
            $hasCompanySignals = false;
            $hasCinSignals = false;

            foreach ($resultsText as $text) {
                $textUpper = mb_strtoupper($text);
                if (Str::contains($textUpper, ['ROYAUME DU MAROC', 'CARTE NATIONALE']) || preg_match('/[A-Z]{1,2}\s*[0-9]{4,8}/i', $text)) {
                    $hasCinSignals = true;
                }
                if (Str::contains($textUpper, ['RC', 'ICE', 'PATENTE', 'CNSS', 'REGISTRE DE COMMERCE'])) {
                    $hasCompanySignals = true;
                }
            }

            if ($hasCompanySignals && !$hasCinSignals) {
                $detectedType = \App\Enums\ClientDocumentType::COMPANY->value;
            } else {
                $detectedType = \App\Enums\ClientDocumentType::CIN->value;
            }

            // Save detected classification in extraction_type
            $extraction->extraction_type = $detectedType;

            // 2. Second Pass: Extract structured suggestions using Tesseract or Gemini based on the detected type and face
            $totalConfidenceSum = 0;
            $escalatedCount = 0;
            $index = 0;

            foreach ($uploadedFiles as $face => $file) {
                $faceName = is_numeric($face) ? ($face == 0 ? 'front' : 'back') : $face;
                $rawText = $resultsText[$index] ?? '';
                $index++;

                // Evaluate text quality
                $confidence = $confidenceService->evaluate($rawText);
                
                $fileSuggestions = [];
                $source = 'ocr';

                // Fallback check: Escalate to Gemini Vision if confidence is low
                if ($confidenceService->shouldEscalate($confidence)) {
                    $escalatedCount++;
                    $fileSuggestions = $extractionService->extractWithGemini($file, $detectedType, $faceName);
                    $source = 'gemini';
                    $confidence = 94.5;
                } else {
                    // Extract structured suggestions using the real text-based regex parser
                    $fileSuggestions = $extractionService->parseRawTextToDTO($rawText, $detectedType, $confidence, $faceName);
                    $source = 'ocr';
                }

                $totalConfidenceSum += $confidence;
                $results[] = $fileSuggestions;
            }

            // 3. Merge results across multiple documents uploaded in the intake session
            $mergedPayload = $confidenceService->mergeResults($results);
            
            $averageConfidence = count($uploadedFiles) > 0 
                ? round($totalConfidenceSum / count($uploadedFiles), 2)
                : 100.0;

            // 4. Update Extraction record
            $extraction->extracted_payload = $results;
            $extraction->merged_payload = $mergedPayload;
            $extraction->confidence_score = $averageConfidence;
            $extraction->processing_status = 'completed';
            $extraction->save();

            // 5. Log transaction to ai_request_logs
            $latency = (int) ((microtime(true) - $startTime) * 1000);
            DB::table('ai_request_logs')->insert([
                'tenant_id' => $this->tenantId,
                'user_id' => $this->userId,
                'provider' => $escalatedCount > 0 ? 'gemini' : 'local',
                'model' => $escalatedCount > 0 ? 'gemini-1.5-flash' : 'tesseract-ara-fra',
                'feature' => 'client_ocr_intake',
                'prompt_tokens' => $escalatedCount > 0 ? 800 : 0,
                'completion_tokens' => $escalatedCount > 0 ? 150 : 0,
                'cost' => $escalatedCount > 0 ? 0.001200 : 0.000000,
                'latency_ms' => $latency,
                'is_success' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]);

        } catch (Exception $e) {
            Log::channel('queue')->error("ProcessClientIntakeOCRJob failed: " . $e->getMessage());

            $extraction->processing_status = 'failed';
            $extraction->save();

            $latency = (int) ((microtime(true) - $startTime) * 1000);
            DB::table('ai_request_logs')->insert([
                'tenant_id' => $this->tenantId,
                'user_id' => $this->userId,
                'provider' => 'local',
                'model' => 'tesseract-ara-fra',
                'feature' => 'client_ocr_intake',
                'is_success' => false,
                'error_message' => $e->getMessage(),
                'latency_ms' => $latency,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->fail($e);
        }
    }
}
