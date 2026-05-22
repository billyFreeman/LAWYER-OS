<?php

namespace App\Services\AI;

use App\Models\AIGeneration;
use App\Services\BaseService;
use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\Prompts\LegalAutofillPrompt;
use App\Services\AI\Prompts\ClauseGenerationPrompt;
use App\Services\AI\Prompts\DocumentDraftPrompt;
use App\Services\AI\Exceptions\AIException;
use Illuminate\Support\Facades\Log;

class AIService extends BaseService
{
    public function __construct(
        protected AIProviderInterface $provider
    ) {}

    /**
     * Remove sensitive internal fields before sending data to AI.
     */
    protected function sanitizeInput(array $data): array
    {
        $sensitiveKeys = ['password', 'remember_token', 'api_token', 'billing_notes', 'internal_notes'];
        
        foreach ($data as $key => $value) {
            if (in_array($key, $sensitiveKeys)) {
                unset($data[$key]);
            } elseif (is_array($value)) {
                $data[$key] = $this->sanitizeInput($value);
            }
        }
        
        return $data;
    }

    /**
     * Process Autofill Suggestions synchronously (called by Job).
     */
    public function processAutofill(AIGeneration $generation, array $caseData, array $clientData, array $missingVariables, string $templateContext): void
    {
        $this->markAsProcessing($generation);

        try {
            $sanitizedCase = $this->sanitizeInput($caseData);
            $sanitizedClient = $this->sanitizeInput($clientData);

            $messages = LegalAutofillPrompt::build($sanitizedCase, $sanitizedClient, $missingVariables, $templateContext);

            $request = $this->messagesToRequest($messages, 'autofill', ['response_format' => ['type' => 'json_object']]);
            $response = $this->provider->generateText($request);

            $this->markAsCompleted($generation, $response->text, $response->promptTokens + $response->completionTokens);

        } catch (\Exception $e) {
            $this->markAsFailed($generation, $e->getMessage());
            Log::error("AI Autofill Failed: " . $e->getMessage());
        }
    }

    /**
     * Process Clause Generation synchronously (called by Job).
     */
    public function processClause(AIGeneration $generation, string $jurisdiction, string $language, string $documentType, string $clauseType, array $context = []): void
    {
        $this->markAsProcessing($generation);

        try {
            $sanitizedContext = $this->sanitizeInput($context);
            $messages = ClauseGenerationPrompt::build($jurisdiction, $language, $documentType, $clauseType, $sanitizedContext);

            $request = $this->messagesToRequest($messages, 'clause');
            $response = $this->provider->generateText($request);

            $this->markAsCompleted($generation, $response->text, $response->promptTokens + $response->completionTokens);

        } catch (\Exception $e) {
            $this->markAsFailed($generation, $e->getMessage());
            Log::error("AI Clause Generation Failed: " . $e->getMessage());
        }
    }

    /**
     * Process Document Draft synchronously (called by Job).
     */
    public function processDocumentDraft(AIGeneration $generation, string $documentType, string $jurisdiction, string $language, array $caseDetails, array $goals, string $aiInstructions = ''): void
    {
        $this->markAsProcessing($generation);

        try {
            $sanitizedCaseDetails = $this->sanitizeInput($caseDetails);
            $sanitizedGoals = $this->sanitizeInput($goals);

            // Fallback to fetch from generation prompt if not explicitly passed
            $aiInstructions = $aiInstructions ?: ($generation->prompt['ai_instructions'] ?? '');

            $messages = DocumentDraftPrompt::build($documentType, $jurisdiction, $language, $sanitizedCaseDetails, $sanitizedGoals, $aiInstructions);
            
            $maxRetries = 2;
            $attempts = 0;
            $success = false;
            $finalContent = null;
            $totalTokens = 0;

            $resolver = new \App\Services\AI\DocumentPromptResolverService();
            $validator = new \App\Services\AI\DocumentStructureValidator();
            
            // Re-resolve config for validation
            $typeMapping = [
                'مذكرة دفاع' => 'defense_memo',
                'defense memo' => 'defense_memo',
                'عقد' => 'contract',
                'contract' => 'contract',
                'شكاية' => 'complaint',
                'complaint' => 'complaint',
                'إنذار' => 'warning_notice',
                'warning' => 'warning_notice',
                'مقال افتتاحي' => 'petition',
                'petition' => 'petition',
                'اتفاقية تجارية' => 'commercial_agreement',
                'commercial agreement' => 'commercial_agreement',
            ];
            $mappedType = $typeMapping[mb_strtolower($documentType)] ?? 'defense_memo';
            
            try {
                $resolvedConfig = $resolver->resolve($mappedType);
            } catch (\Exception $e) {
                $resolvedConfig = $resolver->resolve('defense_memo');
            }

            while ($attempts <= $maxRetries && !$success) {
                $attempts++;

                $request = $this->messagesToRequest($messages, 'document_draft');
                $response = $this->provider->generateText($request);
                $totalTokens += ($response->promptTokens + $response->completionTokens);

                try {
                    $validatedJson = $validator->validate($response->text, $resolvedConfig);
                    $finalContent = json_encode($validatedJson, JSON_UNESCAPED_UNICODE);
                    $success = true;
                } catch (\Exception $validationException) {
                    if ($attempts > $maxRetries) {
                        throw new \Exception("AI failed structural validation after {$maxRetries} retries. " . $validationException->getMessage());
                    }

                    // Add correction prompt to messages to retry
                    $messages[] = [
                        'role' => 'assistant',
                        'content' => $response->text
                    ];
                    $messages[] = [
                        'role' => 'user',
                        'content' => "Your previous output failed validation: " . $validationException->getMessage() . " Please correct the output and ensure it strictly follows the schema and required/forbidden sections."
                    ];
                }
            }

            if ($success && $finalContent) {
                // Optional secondary audit log — never let this break the primary completion
                try {
                    \App\Models\DocumentAIGeneration::create([
                        'tenant_id'         => tenant(),
                        'provider'          => config('ai.provider', 'gemini'),
                        'model'             => config('services.gemini.model', 'gemini-2.5-flash'),
                        'document_type'     => $mappedType,
                        'generated_content' => json_decode($finalContent, true),
                        'created_by'        => auth()->id(),
                    ]);
                } catch (\Exception $auditEx) {
                    Log::warning('DocumentAIGeneration audit log failed (non-critical): ' . $auditEx->getMessage());
                }

                $this->markAsCompleted($generation, $finalContent, $totalTokens);
            }

        } catch (\Exception $e) {
            $this->markAsFailed($generation, $e->getMessage());
            Log::error("AI Document Draft Failed: " . $e->getMessage());
        }
    }

    /**
     * Convert a messages array (system + user roles) into an AIRequest DTO
     * so all providers receive the correct contract type.
     */
    protected function messagesToRequest(array $messages, string $feature = 'general', array $options = []): AIRequest
    {
        $systemInstruction = null;
        $userPrompt = '';

        foreach ($messages as $msg) {
            if (($msg['role'] ?? '') === 'system') {
                $systemInstruction = $msg['content'];
            } elseif (($msg['role'] ?? '') === 'user') {
                $userPrompt .= $msg['content'] . "\n";
            } elseif (($msg['role'] ?? '') === 'assistant') {
                // Append assistant turns into the user prompt for retry loops
                $userPrompt .= "[Previous AI response]: " . $msg['content'] . "\n";
            }
        }

        return new AIRequest(
            prompt: trim($userPrompt),
            systemInstruction: $systemInstruction,
            options: $options,
            tenantId: (int) tenant(),
            userId: auth()->id(),
            feature: $feature
        );
    }

    /**
     * Helper to initiate a new generation record.
     */
    public function createGenerationRecord(string $featureType, array $promptData): AIGeneration
    {
        return AIGeneration::create([
            'tenant_id' => tenant(),
            'user_id' => auth()->id(),
            'feature_type' => $featureType,
            'status' => 'pending',
            'prompt_version' => 1,
            'prompt' => $promptData,
        ]);
    }

    protected function markAsProcessing(AIGeneration $generation): void
    {
        $generation->update(['status' => 'processing']);
    }

    protected function markAsCompleted(AIGeneration $generation, string $responseContent, int $tokensUsed): void
    {
        $payload = $responseContent;
        if ($generation->feature_type === 'autofill') {
            $payload = json_decode($responseContent, true) ?? ['raw' => $responseContent];
        }

        $generation->update([
            'status' => 'completed',
            'response' => $payload,
            'tokens_used' => $tokensUsed,
        ]);

        $this->logAIActivity($generation);
    }

    protected function markAsFailed(AIGeneration $generation, string $errorMessage): void
    {
        $generation->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
        ]);

        $this->logAIActivity($generation);
    }

    protected function logAIActivity(AIGeneration $generation): void
    {
        $processingTimeMs = now()->diffInMilliseconds($generation->created_at);

        $properties = [
            'generation_id' => $generation->id,
            'feature_type' => $generation->feature_type,
            'status' => $generation->status,
            'tokens_used' => $generation->tokens_used,
            'processing_time_ms' => $processingTimeMs,
        ];

        if ($generation->status === 'failed') {
            $properties['error_message'] = $generation->error_message;
        }

        // Try to link to Case if possible via prompt context
        $caseId = $generation->prompt['case_id'] ?? null;
        if ($caseId) {
            $case = \App\Models\LegalCase::find($caseId);
            if ($case && method_exists($case, 'activities')) {
                $case->activities()->create([
                    'tenant_id' => $generation->tenant_id,
                    'user_id' => $generation->user_id,
                    'action' => "ai_generation_{$generation->feature_type}",
                    'properties' => $properties,
                ]);
                return;
            }
        }
        
        // Fallback to Tenant activity if case not found or not linked
        $tenant = \App\Models\Tenant::find($generation->tenant_id);
        if ($tenant && method_exists($tenant, 'activities')) {
            $tenant->activities()->create([
                'tenant_id' => $generation->tenant_id,
                'user_id' => $generation->user_id,
                'action' => "ai_generation_{$generation->feature_type}",
                'properties' => $properties,
            ]);
        }
    }
}
