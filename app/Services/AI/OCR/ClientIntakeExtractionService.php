<?php

namespace App\Services\AI\OCR;

use App\Services\AI\AIOrchestratorService;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\OCR\OCRPipelineService;
use App\Services\AI\OCR\OCRConfidenceService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class ClientIntakeExtractionService
{
    protected OCRConfidenceService $confidenceService;
    protected OCRPipelineService $ocrPipeline;

    public function __construct(OCRConfidenceService $confidenceService, OCRPipelineService $ocrPipeline)
    {
        $this->confidenceService = $confidenceService;
        $this->ocrPipeline = $ocrPipeline;
    }

    /**
     * Preprocesses a private document file and extracts text using real Tesseract OCR.
     */
    public function extractTextWithTesseract(string $filePath): string
    {
        $absolutePath = Storage::disk('local')->path($filePath);

        if (!file_exists($absolutePath)) {
            // Fallback for absolute paths
            $absolutePath = $filePath;
        }

        Log::info("Running real local Tesseract OCR on path: {$absolutePath}");

        try {
            $ocrResult = $this->ocrPipeline->executeOCR($absolutePath);
            return $ocrResult['text'] ?? '';
        } catch (Exception $e) {
            Log::error("Real Tesseract OCR execution failed: " . $e->getMessage());
            // Return empty string to force Gemini Vision fallback naturally
            return '';
        }
    }

    /**
     * Escalates to Gemini multimodal vision parser for a high-accuracy real legal extraction.
     */
    public function extractWithGemini(string $filePath, string $type, string $face = 'front'): array
    {
        $absolutePath = Storage::disk('local')->path($filePath);
        if (!file_exists($absolutePath)) {
            $absolutePath = $filePath;
        }

        Log::info("Confidence escalation: Running real Gemini multimodal vision parsing on {$absolutePath} for type: {$type}, face: {$face}");

        try {
            $fileContents = file_get_contents($absolutePath);
            if ($fileContents === false) {
                throw new Exception("Unable to read file contents for Gemini analysis.");
            }

            $mimeType = 'image/jpeg';
            if (Str::endsWith(strtolower($filePath), '.png')) {
                $mimeType = 'image/png';
            } elseif (Str::endsWith(strtolower($filePath), '.webp')) {
                $mimeType = 'image/webp';
            }

            $base64Data = base64_encode($fileContents);
            $options = [
                'images' => [
                    [
                        'mime_type' => $mimeType,
                        'data' => $base64Data
                    ]
                ],
                'temperature' => 0.1,
                'max_tokens' => 2048
            ];

            $orchestrator = app(AIOrchestratorService::class);
            $tenantId = auth()->user()->tenant_id ?? 1;
            $userId = auth()->id();

            if ($type === 'company') {
                $prompt = "Analyze this Moroccan corporate document (e.g. Registre de Commerce, Patent, or ICE Certificate). Extract only the real fields from the document. DO NOT INVENT OR MOCK ANY DATA. If a field is not visible or not readable, set its value to null. Output standard JSON.";
                $schema = [
                    'type' => 'OBJECT',
                    'properties' => [
                        'name' => ['type' => 'STRING', 'description' => 'Company legal name (Arabic or French)'],
                        'rc' => ['type' => 'STRING', 'description' => 'Registre de Commerce number if present'],
                        'patent' => ['type' => 'STRING', 'description' => 'Patent/Patente number if present'],
                        'ice' => ['type' => 'STRING', 'description' => '15-digit Identifiant Commun de l\'Entreprise if present'],
                        'cnss_number' => ['type' => 'STRING', 'description' => 'CNSS number if present'],
                        'address' => ['type' => 'STRING', 'description' => 'Official company address if present'],
                        'company_representative_payload' => ['type' => 'STRING', 'description' => 'Legal representative/gérant full name if present'],
                        'email' => ['type' => 'STRING', 'description' => 'Email address if present'],
                        'phone' => ['type' => 'STRING', 'description' => 'Phone number if present'],
                        'confidence' => ['type' => 'NUMBER', 'description' => 'Estimated confidence score between 0 and 100 based on readability']
                    ],
                    'required' => ['name', 'rc', 'patent', 'ice', 'confidence']
                ];
            } else {
                if ($face === 'front') {
                    $prompt = "Analyze the FRONT side (Face 1) of this Moroccan National Identity Card (CIN). Extract only: name (Full Name in French/Arabic), cin (stricter CIN Card number like AB123456), and birth_date (format YYYY-MM-DD or DD/MM/YYYY). DO NOT attempt to extract the address from the front side. Output standard JSON.";
                    $schema = [
                        'type' => 'OBJECT',
                        'properties' => [
                            'name' => ['type' => 'STRING', 'description' => 'Full name in Arabic and French'],
                            'cin' => ['type' => 'STRING', 'description' => 'CIN number (e.g. AB123456)'],
                            'birth_date' => ['type' => 'STRING', 'description' => 'Birth date in format YYYY-MM-DD or DD/MM/YYYY'],
                            'confidence' => ['type' => 'NUMBER', 'description' => 'Estimated confidence score']
                        ],
                        'required' => ['name', 'cin', 'birth_date', 'confidence']
                    ];
                } else {
                    $prompt = "Analyze the BACK side (Face 2) of this Moroccan National Identity Card (CIN). Extract ONLY the address (official resident address) from the card. DO NOT extract names, birth date, or card number. Output standard JSON.";
                    $schema = [
                        'type' => 'OBJECT',
                        'properties' => [
                            'address' => ['type' => 'STRING', 'description' => 'Full address details from the back of the card'],
                            'confidence' => ['type' => 'NUMBER', 'description' => 'Estimated confidence score']
                        ],
                        'required' => ['address', 'confidence']
                    ];
                }
            }

            $aiRequest = new AIRequest($prompt, null, $options, $tenantId, $userId, 'client_ocr_intake');
            $response = $orchestrator->extractStructuredData($aiRequest, $schema);

            $decoded = json_decode($response->text, true);
            if (!is_array($decoded)) {
                throw new Exception("Gemini returned invalid JSON output.");
            }

            // Convert structured output to UI DTO list format
            $results = [];
            $geminiConfidence = $decoded['confidence'] ?? 95.0;

            foreach ($decoded as $key => $val) {
                if ($key === 'confidence') continue;
                if ($val === null || $val === 'null' || trim($val) === '') continue;
                
                // Strictly filter out hallucinated fields based on face mapping
                if ($type === 'cin') {
                    if ($face === 'front' && $key === 'address') continue; // NEVER take address from front
                    if ($face === 'back' && in_array($key, ['name', 'cin', 'birth_date'])) continue; // NEVER take identity from back
                }

                $fieldConfidence = $geminiConfidence;

                // Strict Moroccan CIN Regex Validation
                if ($key === 'cin') {
                    $cleanCin = strtoupper(str_replace(' ', '', $val));
                    if (!preg_match('/^[A-Z]{1,2}[0-9]{4,8}$/i', $cleanCin)) {
                        $fieldConfidence = 30.0; // Flag as uncertain if it breaks rules
                    }
                    $val = $cleanCin;
                }

                $results[$key] = [
                    'field' => $key,
                    'value' => $val,
                    'confidence' => $fieldConfidence,
                    'source' => 'gemini',
                    'approved' => false
                ];
            }

            return $results;

        } catch (Exception $e) {
            Log::error("Real Gemini structured extraction failed: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Helper to parse Tesseract raw text using regex (strict fallback - never invents data).
     */
    public function parseRawTextToDTO(string $rawText, string $type, float $confidence, string $face = 'front'): array
    {
        Log::info("Executing strict regex extraction on raw Tesseract text for type: {$type}, face: {$face}");

        $results = [];
        if (empty(trim($rawText))) {
            return $results;
        }

        if ($type === 'company') {
            // Regex parse for corporate details
            if (preg_match('/RC\s*[:：]?\s*(\d+)/i', $rawText, $match)) {
                $results['rc'] = [
                    'field' => 'rc',
                    'value' => trim($match[1]),
                    'confidence' => $confidence,
                    'source' => 'ocr',
                    'approved' => false
                ];
            }

            if (preg_match('/(?:Patente|Patent)\s*[:：]?\s*(\d+)/i', $rawText, $match)) {
                $results['patent'] = [
                    'field' => 'patent',
                    'value' => trim($match[1]),
                    'confidence' => $confidence,
                    'source' => 'ocr',
                    'approved' => false
                ];
            }

            if (preg_match('/ICE\s*[:：]?\s*(\d{15})/i', $rawText, $match)) {
                $results['ice'] = [
                    'field' => 'ice',
                    'value' => trim($match[1]),
                    'confidence' => $confidence,
                    'source' => 'ocr',
                    'approved' => false
                ];
            }

            if (preg_match('/CNSS\s*[:：]?\s*(\d+)/i', $rawText, $match)) {
                $results['cnss_number'] = [
                    'field' => 'cnss_number',
                    'value' => trim($match[1]),
                    'confidence' => $confidence,
                    'source' => 'ocr',
                    'approved' => false
                ];
            }

            $lines = explode("\n", $rawText);
            foreach ($lines as $line) {
                if (preg_match('/(?:Société|Company|SARL|SA|EURL)\s*[:：]?\s*([^\n\r]+)/iu', $line, $match)) {
                    $results['name'] = [
                        'field' => 'name',
                        'value' => trim($match[1]),
                        'confidence' => $confidence,
                        'source' => 'ocr',
                        'approved' => false
                    ];
                    break;
                }
            }
        } else {
            // Strict Moroccan CIN extraction based on face
            if ($face === 'front') {
                // Strict Moroccan CIN format validation: 1-2 letters + 4-8 digits
                if (preg_match('/([A-Z]{1,2}\s*\d{4,8})/i', $rawText, $match)) {
                    $cleanCin = strtoupper(str_replace(' ', '', $match[1]));
                    if (preg_match('/^[A-Z]{1,2}[0-9]{4,8}$/i', $cleanCin)) {
                        $results['cin'] = [
                            'field' => 'cin',
                            'value' => $cleanCin,
                            'confidence' => $confidence,
                            'source' => 'ocr',
                            'approved' => false
                        ];
                    }
                }

                // Name extraction
                $lines = explode("\n", $rawText);
                foreach ($lines as $line) {
                    if (preg_match('/(?:Nom|الاسم|الكامل)\s*[:：]?\s*([^\n\r]+)/iu', $line, $match)) {
                        $results['name'] = [
                            'field' => 'name',
                            'value' => trim($match[1]),
                            'confidence' => $confidence,
                            'source' => 'ocr',
                            'approved' => false
                        ];
                        break;
                    }
                }

                // Birth Date
                if (preg_match('/(?:Né|Née|تاريخ الازدياد)\s*le\s*[:：]?\s*(\d{2}[\/\.-]\d{2}[\/\.-]\d{4})/i', $rawText, $match)) {
                    $results['birth_date'] = [
                        'field' => 'birth_date',
                        'value' => trim($match[1]),
                        'confidence' => $confidence,
                        'source' => 'ocr',
                        'approved' => false
                    ];
                }
            } else {
                // Address only on back side
                if (preg_match('/(?:Adresse|العنوان|السكني)\s*[:：]?\s*([^\n\r]+)/iu', $rawText, $match)) {
                    $results['address'] = [
                        'field' => 'address',
                        'value' => trim($match[1]),
                        'confidence' => $confidence,
                        'source' => 'ocr',
                        'approved' => false
                    ];
                }
            }
        }

        return $results;
    }
}
