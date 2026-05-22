<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\FakeAIProvider;
use App\Services\AI\Providers\OpenAIProvider;
use Exception;

class AIProviderManager implements AIProviderInterface
{
    protected array $providers = [];

    public function __construct()
    {
        $this->providers['gemini'] = new GeminiProvider();
        $this->providers['openai'] = new OpenAIProvider();
        $this->providers['fake']   = new FakeAIProvider();
    }

    /**
     * Resolve the active AI provider based on the fallback chain.
     */
    public function getActiveProvider(): AIProviderInterface
    {
        $providerName = $this->resolveProviderName();

        if (empty($providerName)) {
            $providerName = 'gemini';
        }

        if (!isset($this->providers[$providerName])) {
            throw new Exception("AI Provider [{$providerName}] is not supported.");
        }

        return $this->providers[$providerName];
    }

    /**
     * Resolve provider name based on the required fallback chain:
     * 1. tenant setting
     * 2. system setting
     * 3. env('AI_PROVIDER')
     * 4. hardcoded 'gemini'
     */
    protected function resolveProviderName(): ?string
    {
        // 1. tenant setting
        if (auth()->check() && auth()->user()->tenant) {
            $tenant = auth()->user()->tenant;
            if (isset($tenant->ai_provider) && !empty($tenant->ai_provider)) {
                return $tenant->ai_provider;
            }
            if (isset($tenant->settings) && is_array($tenant->settings) && isset($tenant->settings['ai_provider']) && !empty($tenant->settings['ai_provider'])) {
                return $tenant->settings['ai_provider'];
            }
        }

        // 2. system setting (via helper if exists)
        if (function_exists('setting')) {
            try {
                $sysVal = setting('ai_provider');
                if (!empty($sysVal)) {
                    return $sysVal;
                }
            } catch (\Exception $e) {}
        }

        // 3. env('AI_PROVIDER') / config
        $configVal = config('ai.provider');
        if (!empty($configVal)) {
            return $configVal;
        }

        $envVal = env('AI_PROVIDER');
        if (!empty($envVal)) {
            return $envVal;
        }

        // 4. hardcoded fallback
        return 'gemini';
    }

    public function generateText(AIRequest $request): AIResponse
    {
        return $this->getActiveProvider()->generateText($request);
    }

    public function extractStructuredData(AIRequest $request, array $schema): AIResponse
    {
        return $this->getActiveProvider()->extractStructuredData($request, $schema);
    }

    public function generateEmbeddings(string $text): array
    {
        return $this->getActiveProvider()->generateEmbeddings($text);
    }
}
