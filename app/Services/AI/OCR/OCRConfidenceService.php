<?php

namespace App\Services\AI\OCR;

class OCRConfidenceService
{
    /**
     * Evaluates the extracted OCR text to calculate a confidence score (0 to 100).
     */
    public function evaluate(string $text): float
    {
        if (empty(trim($text))) {
            return 0.0;
        }

        $keywords = [
            'المملكة المغربية',
            'بطاقة التعريف الوطنية',
            'الوطنية',
            'التعريف',
            'البطاقة',
            'ROYAUME DU MAROC',
            'CARTE NATIONALE',
            'CIN',
            'REGISTRE',
            'COMMERCE',
            'RC',
            'PATENTE',
            'CNSS',
            'ICE',
            'GÉRANT'
        ];

        $matchedCount = 0;
        foreach ($keywords as $keyword) {
            if (mb_stripos($text, $keyword) !== false) {
                $matchedCount++;
            }
        }

        // Base rating on text length and keyword density
        $lengthScore = min(strlen($text) / 200 * 30, 40); // Max 40% based on text length
        $keywordScore = min(($matchedCount / 3) * 60, 60); // Max 60% based on keywords

        $confidence = $lengthScore + $keywordScore;

        return min(max(round($confidence, 2), 10.0), 100.0);
    }

    /**
     * Determines if the confidence level warrants escalating to Gemini Vision.
     */
    public function shouldEscalate(float $confidence): bool
    {
        return $confidence < 75.0;
    }

    /**
     * Merges suggestions from multi-image extractions into a final DTO structure.
     */
    public function mergeResults(array $results): array
    {
        $merged = [];
        foreach ($results as $result) {
            foreach ($result as $field => $data) {
                if (!isset($merged[$field]) || ($data['confidence'] ?? 0) > ($merged[$field]['confidence'] ?? 0)) {
                    $merged[$field] = [
                        'field' => $field,
                        'value' => $data['value'] ?? '',
                        'confidence' => $data['confidence'] ?? 50.0,
                        'source' => $data['source'] ?? 'ocr',
                        'approved' => false
                    ];
                }
            }
        }
        return array_values($merged);
    }
}
