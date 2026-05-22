<?php

namespace App\Jobs\Briefings;

use App\Models\User;
use App\Services\Briefing\SmartDailyBriefingService;
use App\Traits\TenantAwareJob;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateDailyBriefingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAwareJob;

    public $tries = 1;
    public $timeout = 180;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User $user,
        public bool $forceRefresh = false
    ) {
        $this->captureTenantContext();
        $this->onQueue('analytics');
    }

    /**
     * Execute the job.
     */
    public function handle(SmartDailyBriefingService $briefingService): void
    {
        $this->restoreTenantContext();

        try {
            if ($this->forceRefresh) {
                $briefingService->clearCache($this->user);
            }

            // Generate will updateOrCreate the database record
            $briefingService->generate($this->user);
            
            Log::channel('queue')->info("Generated Daily Briefing for User ID: {$this->user->id}");
        } catch (\Exception $e) {
            Log::channel('queue')->error("Failed generating Daily Briefing for User ID: {$this->user->id}", [
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
