<?php

namespace App\Jobs\Documents;

use App\Models\Document;
use App\Services\DocumentGeneratorService;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateDocumentPdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 2;
    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Document $document,
        public bool $withSignature = false
    ) {
        $this->captureTenantContext();
        $this->onQueue('documents');
    }

    /**
     * Execute the job.
     */
    public function handle(DocumentGeneratorService $generatorService): void
    {
        $this->restoreTenantContext();

        try {
            // DocumentGeneratorService should handle the actual PDF generation and storage
            $generatorService->generatePdf($this->document, $this->withSignature);
            
            // Log success for metrics
            Log::channel('queue')->info("Generated PDF for Document ID: {$this->document->id}");
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed generating PDF for Document ID: {$this->document->id}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
