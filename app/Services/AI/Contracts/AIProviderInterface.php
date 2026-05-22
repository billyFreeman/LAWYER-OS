<?php

namespace App\Services\AI\Contracts;

use App\Services\AI\DTO\AIRequest;
use App\Services\AI\DTO\AIResponse;

interface AIProviderInterface
{
    /**
     * Generate plain text response from requests.
     */
    public function generateText(AIRequest $request): AIResponse;

    /**
     * Extract structured data from context using dynamic schemas.
     */
    public function extractStructuredData(AIRequest $request, array $schema): AIResponse;

    /**
     * Generate float text embeddings for semantic indexation.
     */
    public function generateEmbeddings(string $text): array;
}
