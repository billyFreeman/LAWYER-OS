<?php

namespace App\Jobs\Notifications;

use App\Models\SignatureRequest;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSignatureRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 3;
    public $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public SignatureRequest $signatureRequest
    ) {
        $this->captureTenantContext();
        $this->onQueue('notifications');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->restoreTenantContext();

        try {
            // Future implementation: Use NotificationOrchestratorService here
            // Currently mocking email/notification send
            Log::channel('queue')->info("Sending Signature Request ID: {$this->signatureRequest->id} to {$this->signatureRequest->signer_email}");
            
            // Mark as sent if it's the first time
            if ($this->signatureRequest->status === 'draft') {
                $this->signatureRequest->update(['status' => 'pending']);
            }
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed sending Signature Request ID: {$this->signatureRequest->id}", [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
