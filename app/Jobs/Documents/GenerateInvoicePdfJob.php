<?php

namespace App\Jobs\Documents;

use App\Models\CaseBilling;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class GenerateInvoicePdfJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 2;
    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public CaseBilling $billing
    ) {
        $this->captureTenantContext();
        $this->onQueue('documents');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->restoreTenantContext();

        try {
            $this->billing->load(['items', 'payments', 'client', 'case']);
            
            $tenant = \App\Models\Tenant::find($this->billing->tenant_id);

            $pdf = Pdf::loadView('pdf.billing-invoice', [
                'billing' => $this->billing,
                'client' => $this->billing->client,
                'case' => $this->billing->case,
                'tenant' => $tenant,
            ]);

            $filename = 'invoices/' . $this->billing->tenant_id . '/' . $this->billing->invoice_number . '.pdf';
            Storage::disk('local')->put($filename, $pdf->output());

            Log::channel('queue')->info("Generated PDF for Invoice: {$this->billing->invoice_number}");
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed generating PDF for Invoice: {$this->billing->invoice_number}", [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
