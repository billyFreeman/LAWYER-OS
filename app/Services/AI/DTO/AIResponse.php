<?php

namespace App\Services\AI\DTO;

class AIResponse
{
    public string $text;
    public float $confidence;
    public array $rawPayload;
    public int $promptTokens;
    public int $completionTokens;
    public float $cost;

    public function __construct(
        string $text,
        float $confidence = 1.0,
        array $rawPayload = [],
        int $promptTokens = 0,
        int $completionTokens = 0,
        float $cost = 0.0
    ) {
        $this->text = $text;
        $this->confidence = $confidence;
        $this->rawPayload = $rawPayload;
        $this->promptTokens = $promptTokens;
        $this->completionTokens = $completionTokens;
        $this->cost = $cost;
    }
}
