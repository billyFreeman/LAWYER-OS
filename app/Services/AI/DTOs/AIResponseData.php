<?php

namespace App\Services\AI\DTOs;

class AIResponseData
{
    public function __construct(
        public readonly string $content,
        public readonly int $tokensUsed,
        public readonly ?string $finishReason = null
    ) {}

    public function toArray(): array
    {
        return [
            'content' => $this->content,
            'tokens_used' => $this->tokensUsed,
            'finish_reason' => $this->finishReason,
        ];
    }
}
