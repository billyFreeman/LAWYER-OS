<?php

namespace App\Services\AI\OCR;

use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use Illuminate\Support\Facades\Log;

class LegalEntityExtractionService
{
    protected AIOrchestratorService $orchestrator;

    public function __construct(AIOrchestratorService $orchestrator)
    {
        $this->orchestrator = $orchestrator;
    }

    /**
     * Extracts structured legal entities from OCR text dynamically respecting the locale.
     */
    public function extract(string $text, int $tenantId, ?int $userId = null): array
    {
        $locale = app()->getLocale();
        Log::info("LegalEntityExtractionService starting extraction under locale: {$locale} for Tenant ID: {$tenantId}");

        // Build locale-specific instructions
        if ($locale === 'ar') {
            $langInstruction = "Write the judgment summary ('summary') exclusively in formal Moroccan Arabic, utilizing precise Moroccan judicial terminology (e.g. منطوق الحكم, صائر الدعوى, غرامة تهديدية) and supreme procedural clarity.";
        } elseif ($locale === 'fr') {
            $langInstruction = "Write the judgment summary ('summary') exclusively in formal French matching Moroccan litigation standards (e.g., dispositif du jugement, dépens, astreinte).";
        } else {
            $langInstruction = "Write the judgment summary ('summary') in formal legal English matching Moroccan litigation standards.";
        }

        $prompt = "You are an expert Moroccan judicial clerk and legal intake specialist. Your goal is to analyze the provided Moroccan court judgment text and extract highly structured operational entities.
$langInstruction
Ensure supreme legal accuracy and return the output conforming strictly to the requested JSON schema.
Raw judgment text:
{$text}";

        $systemInstruction = "You are an expert Moroccan legal assistant parsing mixed Arabic/French court judgments. You extract precise CRM, Litigation, Financial, and Procedural metadata.";

        $schema = [
            'type' => 'OBJECT',
            'properties' => [
                'plaintiff_name' => ['type' => 'STRING'],
                'defendant_name' => ['type' => 'STRING'],
                'plaintiff_lawyer' => ['type' => 'STRING'],
                'defendant_lawyer' => ['type' => 'STRING'],
                'cin' => ['type' => 'STRING'],
                'phone' => ['type' => 'STRING'],
                'address' => ['type' => 'STRING'],
                
                'court_name' => ['type' => 'STRING'],
                'chamber' => ['type' => 'STRING'],
                'case_number' => ['type' => 'STRING'],
                'judgment_number' => ['type' => 'STRING'],
                'hearing_date' => ['type' => 'STRING'],
                'filing_date' => ['type' => 'STRING'],
                'judgment_date' => ['type' => 'STRING'],
                
                'claim_amount' => ['type' => 'STRING'],
                'awarded_amount' => ['type' => 'STRING'],
                'legal_fees' => ['type' => 'STRING'],
                'penalties' => ['type' => 'STRING'],
                
                'judgment_type' => ['type' => 'STRING'],
                'appeal_deadline' => ['type' => 'STRING'],
                'execution_deadline' => ['type' => 'STRING'],
                'procedural_status' => ['type' => 'STRING'],
                
                'summary' => ['type' => 'STRING'],
                'confidence' => ['type' => 'NUMBER']
            ],
            'required' => [
                'plaintiff_name',
                'defendant_name',
                'court_name',
                'case_number',
                'judgment_number',
                'judgment_type',
                'summary',
                'confidence'
            ]
        ];

        $aiRequest = new AIRequest(
            $prompt,
            $systemInstruction,
            ['temperature' => 0.1, 'max_tokens' => 4096],
            $tenantId,
            $userId,
            'judgment_intake_extraction'
        );

        try {
            $response = $this->orchestrator->extractStructuredData($aiRequest, $schema);
            $extracted = json_decode($response->text, true);

            if (!is_array($extracted)) {
                throw new \Exception("Failed to decode Gemini response into JSON: " . $response->text);
            }

            return $extracted;
        } catch (\Exception $e) {
            Log::error("LegalEntityExtractionService failed: " . $e->getMessage());
            throw $e;
        }
    }
}
