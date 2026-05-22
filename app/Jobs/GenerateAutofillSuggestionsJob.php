<?php

namespace App\Jobs;

use App\Models\AIGeneration;
use App\Services\AI\AIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateAutofillSuggestionsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;
    public $tries = 2;

    public function __construct(
        protected int $generationId,
        protected array $caseData,
        protected array $clientData,
        protected array $missingVariables,
        protected string $templateContext
    ) {}

    public function handle(AIService $aiService): void
    {
        $generation = AIGeneration::find($this->generationId);
        
        if (!$generation) {
            return;
        }

        $aiService->processAutofill(
            $generation,
            $this->caseData,
            $this->clientData,
            $this->missingVariables,
            $this->templateContext
        );
    }
}
