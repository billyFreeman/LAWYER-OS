<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OpenAIProvider;
use App\Services\AI\Providers\FakeAIProvider;
use App\Services\AI\Observability\AIUsageTracker;
use Exception;
use Illuminate\Support\Facades\Log;

class AIOrchestratorService
{
    protected string $defaultProvider;
    protected array $providers = [];
    protected AIUsageTracker $tracker;

    public function __construct(AIUsageTracker $tracker)
    {
        $this->tracker = $tracker;
        $this->defaultProvider = env('AI_DEFAULT_PROVIDER', config('ai.provider', 'gemini'));
        
        $this->providers['gemini'] = new GeminiProvider();
        $this->providers['openai'] = new OpenAIProvider();
        $this->providers['fake'] = new FakeAIProvider();
    }

    /**
     * Resolve requested provider adapter.
     */
    public function getProvider(?string $name = null): AIProviderInterface
    {
        $name = $name ?? $this->defaultProvider;
        
        if (!isset($this->providers[$name])) {
            throw new Exception("AI Provider [{$name}] is not supported.");
        }
        
        return $this->providers[$name];
    }

    /**
     * Orchestrated text generation with telemetry tracking.
     */
    public function generateText(AIRequest $request, ?string $providerName = null): AIResponse
    {
        $provider = $this->getProvider($providerName);
        $providerKey = $providerName ?? $this->defaultProvider;
        $startTime = microtime(true);

        try {
            $response = $provider->generateText($request);
            $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

            // Log Telemetry success
            $this->tracker->logRequest(
                $request,
                $response,
                $providerKey,
                $latencyMs,
                true
            );

            return $response;
        } catch (Exception $e) {
            $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

            // Log Telemetry failure
            $this->tracker->logFailure(
                $request,
                $providerKey,
                $latencyMs,
                $e->getMessage()
            );

            throw $e;
        }
    }

    /**
     * Orchestrated structured data extraction with schema mapping.
     */
    public function extractStructuredData(AIRequest $request, array $schema, ?string $providerName = null): AIResponse
    {
        $provider = $this->getProvider($providerName);
        $providerKey = $providerName ?? $this->defaultProvider;
        $startTime = microtime(true);

        try {
            $response = $provider->extractStructuredData($request, $schema);
            $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

            // Log Telemetry success
            $this->tracker->logRequest(
                $request,
                $response,
                $providerKey,
                $latencyMs,
                true
            );

            return $response;
        } catch (Exception $e) {
            $latencyMs = (int) ((microtime(true) - $startTime) * 1000);

            // Log Telemetry failure
            $this->tracker->logFailure(
                $request,
                $providerKey,
                $latencyMs,
                $e->getMessage()
            );

            throw $e;
        }
    }
}
