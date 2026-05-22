<?php

namespace App\Services\AI\DTO;

class AIRequest
{
    public string $prompt;
    public ?string $systemInstruction;
    public array $options;
    public int $tenantId;
    public ?int $userId;
    public string $feature;

    public function __construct(
        string $prompt,
        ?string $systemInstruction = null,
        array $options = [],
        int $tenantId = 0,
        ?int $userId = null,
        string $feature = 'general'
    ) {
        $this->prompt = $prompt;
        $this->systemInstruction = $systemInstruction;
        $this->options = $options;
        $this->tenantId = $tenantId;
        $this->userId = $userId;
        $this->feature = $feature;
    }
}
