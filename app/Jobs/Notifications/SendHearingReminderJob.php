<?php

namespace App\Jobs\Notifications;

use App\Models\Hearing;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendHearingReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 3;
    public $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Hearing $hearing,
        public string $channel = 'email', // email, whatsapp, sms
        public bool $isUrgent = false
    ) {
        $this->captureTenantContext();
        $this->onQueue($this->isUrgent ? 'high' : 'notifications');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->restoreTenantContext();

        try {
            // Future implementation: Use NotificationOrchestratorService here
            Log::channel('queue')->info("Sending Hearing Reminder for ID: {$this->hearing->id} via {$this->channel}");
            
            // This must be idempotent (e.g., check if reminder was already sent)
            // Stubs for future WhatsApp/Email logic
            
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed sending Hearing Reminder for ID: {$this->hearing->id}", [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
