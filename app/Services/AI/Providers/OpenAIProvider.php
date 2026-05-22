<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;
use Exception;

class OpenAIProvider implements AIProviderInterface
{
    public function generateText(AIRequest $request): AIResponse
    {
        throw new Exception("OpenAI provider adapter is not configured yet. Set provider to gemini in settings.");
    }

    public function extractStructuredData(AIRequest $request, array $schema): AIResponse
    {
        throw new Exception("OpenAI provider adapter is not configured yet. Set provider to gemini in settings.");
    }

    public function generateEmbeddings(string $text): array
    {
        throw new Exception("OpenAI provider adapter is not configured yet. Set provider to gemini in settings.");
    }
}
