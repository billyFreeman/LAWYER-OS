<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class GeminiProvider implements AIProviderInterface
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key', env('GEMINI_API_KEY', ''));
        $this->model = config('services.gemini.model', 'gemini-2.5-flash');
    }

    public function generateText(AIRequest $request): AIResponse
    {
        $parts = [['text' => $request->prompt]];

        if (!empty($request->options['images']) && is_array($request->options['images'])) {
            foreach ($request->options['images'] as $img) {
                if (isset($img['mime_type'], $img['data'])) {
                    $parts[] = [
                        'inlineData' => [
                            'mimeType' => $img['mime_type'],
                            'data' => $img['data']
                        ]
                    ];
                }
            }
        }

        $generationConfig = [
            'temperature' => $request->options['temperature'] ?? 0.2,
            'maxOutputTokens' => $request->options['max_tokens'] ?? 2048,
            'thinkingConfig' => [
                'thinkingBudget' => 0
            ]
        ];

        // Respect response_format JSON options
        if (isset($request->options['response_format']['type']) && $request->options['response_format']['type'] === 'json_object') {
            $generationConfig['responseMimeType'] = 'application/json';
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => $parts
                ]
            ],
            'generationConfig' => $generationConfig
        ];

        if ($request->systemInstruction) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $request->systemInstruction]]
            ];
        }

        return $this->sendRequest($request, $payload);
    }

    public function extractStructuredData(AIRequest $request, array $schema): AIResponse
    {
        $parts = [['text' => $request->prompt]];

        if (!empty($request->options['images']) && is_array($request->options['images'])) {
            foreach ($request->options['images'] as $img) {
                if (isset($img['mime_type'], $img['data'])) {
                    $parts[] = [
                        'inlineData' => [
                            'mimeType' => $img['mime_type'],
                            'data' => $img['data']
                        ]
                    ];
                }
            }
        }

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => $parts
                ]
            ],
            'generationConfig' => [
                'temperature' => $request->options['temperature'] ?? 0.1,
                'maxOutputTokens' => $request->options['max_tokens'] ?? 4096,
                'responseMimeType' => 'application/json',
                'responseSchema' => $schema,
                'thinkingConfig' => [
                    'thinkingBudget' => 0
                ]
            ]
        ];

        if ($request->systemInstruction) {
            $payload['systemInstruction'] = [
                'parts' => [['text' => $request->systemInstruction]]
            ];
        }

        return $this->sendRequest($request, $payload);
    }

    public function generateEmbeddings(string $text): array
    {
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout(15)
            ->post("{$this->baseUrl}/models/text-embedding-004:embedContent?key={$this->apiKey}", [
                'content' => [
                    'parts' => [['text' => $text]]
                ]
            ]);

            if ($response->failed()) {
                throw new Exception("Gemini embedding failure: " . $response->body());
            }

            return $response->json('embedding.values', []);
        } catch (Exception $e) {
            Log::error("Gemini embedding crash: " . $e->getMessage());
            return [];
        }
    }

    protected function sendRequest(AIRequest $request, array $payload): AIResponse
    {
        if (empty($this->apiKey)) {
            throw new Exception("Gemini API key is not configured. Please supply GEMINI_API_KEY in .env.");
        }

        $url = "{$this->baseUrl}/models/{$this->model}:generateContent?key={$this->apiKey}";
        
        $startTime = microtime(true);
        
        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])
            ->timeout($request->options['timeout'] ?? 45)
            ->post($url, $payload);

            $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

            if ($response->failed()) {
                Log::error("Gemini request failed: Status {$response->status()} | Payload: " . $response->body());
                throw new Exception("Gemini API Request Failed with status: " . $response->status());
            }

            $data = $response->json();
            
            // Extract text response
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

            // Strip markdown JSON fences if present (Gemini 2.5 sometimes wraps JSON in ```json...```)
            if (str_starts_with(trim($text), '```')) {
                $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
                $text = preg_replace('/\s*```$/', '', $text);
                $text = trim($text);
            }
            
            // Token counting (Gemini sometimes outputs metadata, or fallback defaults)
            $promptTokens = $data['usageMetadata']['promptTokenCount'] ?? $this->estimateTokens($request->prompt);
            $completionTokens = $data['usageMetadata']['candidatesTokenCount'] ?? $this->estimateTokens($text);
            
            // Calculate Cost ($0.075 / 1M input tokens, $0.30 / 1M output tokens as standard pricing)
            $inputCost = ($promptTokens / 1000000) * 0.075;
            $outputCost = ($completionTokens / 1000000) * 0.30;
            $totalCost = $inputCost + $outputCost;

            // Confidence rating parsing helper
            $confidence = 1.0;
            if ($request->feature === 'ocr' || $request->feature === 'extraction') {
                // If it is structured JSON output, we check for a potential custom 'confidence' attribute
                $decoded = json_decode($text, true);
                if (is_array($decoded) && isset($decoded['confidence'])) {
                    $confidence = (float) $decoded['confidence'];
                }
            }

            return new AIResponse(
                $text,
                $confidence,
                $data,
                $promptTokens,
                $completionTokens,
                $totalCost
            );

        } catch (Exception $e) {
            Log::channel('queue')->error("Gemini exception occurred: " . $e->getMessage());
            throw $e;
        }
    }

    protected function estimateTokens(string $text): int
    {
        // Fallback simple token estimation: ~4 chars per token
        return max(1, (int) (mb_strlen($text) / 4));
    }
}
