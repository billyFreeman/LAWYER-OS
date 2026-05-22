<?php

namespace App\Jobs\Calendar;

use App\Models\CaseBilling;
use App\Models\Hearing;
use App\Models\SignatureRequest;
use App\Models\Task;
use App\Services\Calendar\CalendarEventService;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncCalendarEventJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 3;
    public $backoff = 30;

    /**
     * Create a new job instance.
     * 
     * @param string $sourceType 'hearing', 'task', 'billing', 'signature'
     * @param int $sourceId
     */
    public function __construct(
        public string $sourceType,
        public int $sourceId
    ) {
        $this->captureTenantContext();
        $this->onQueue('high');
    }

    /**
     * Execute the job.
     */
    public function handle(CalendarEventService $calendarEventService): void
    {
        $this->restoreTenantContext();

        try {
            // Retrieve the latest model instance
            $model = match ($this->sourceType) {
                'hearing' => Hearing::find($this->sourceId),
                'task' => Task::find($this->sourceId),
                'billing' => CaseBilling::find($this->sourceId),
                'signature' => SignatureRequest::find($this->sourceId),
                default => null,
            };

            if (!$model) {
                Log::channel('queue')->warning("SyncCalendarEventJob: Source model not found ({$this->sourceType} #{$this->sourceId})");
                return;
            }

            // The CalendarEventService methods use updateOrCreate ensuring idempotency
            match ($this->sourceType) {
                'hearing' => $calendarEventService->syncHearing($model),
                'task' => $calendarEventService->syncTask($model),
                'billing' => $calendarEventService->syncBillingDueDate($model),
                'signature' => $calendarEventService->syncSignatureDeadline($model),
            };
            
            Log::channel('queue')->info("Synced Calendar Event for {$this->sourceType} #{$this->sourceId}");
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed syncing Calendar Event for {$this->sourceType} #{$this->sourceId}", [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
