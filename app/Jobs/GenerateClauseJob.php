<?php

namespace App\Jobs;

use App\Models\AIGeneration;
use App\Services\AI\AIService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateClauseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 120;
    public $tries = 2;

    public function __construct(
        protected int $generationId,
        protected string $jurisdiction,
        protected string $language,
        protected string $documentType,
        protected string $clauseType,
        protected array $context = []
    ) {}

    public function handle(AIService $aiService): void
    {
        $generation = AIGeneration::find($this->generationId);
        
        if (!$generation) {
            return;
        }

        $aiService->processClause(
            $generation,
            $this->jurisdiction,
            $this->language,
            $this->documentType,
            $this->clauseType,
            $this->context
        );
    }
}
