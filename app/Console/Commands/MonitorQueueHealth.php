<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MonitorQueueHealth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:monitor-health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitor the health of the enterprise queues.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $failedCount = DB::table('failed_jobs')->count();
        $this->info("Current Failed Jobs Count: {$failedCount}");

        // In a real scenario, this would check Redis lengths,
        // stuck jobs, and maybe push an alert if it crosses a threshold.
        
        if ($failedCount > 50) {
            $this->error("CRITICAL: High number of failed jobs detected ({$failedCount}).");
            Log::channel('queue')->error("CRITICAL: High number of failed jobs detected ({$failedCount}).");
        } else {
            $this->info("Queue health is normal.");
        }

        // Additional observability metrics can be hooked into QueueMetrics service
        return self::SUCCESS;
    }
}
