<?php

namespace App\Console\Commands;

use App\Models\AIGeneration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CleanAIGenerationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai:cleanup {--days=30 : The number of days to retain successful generations} {--failed-days=7 : The number of days to retain failed generations}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old AI generation records to save database space';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $failedDays = (int) $this->option('failed-days');

        $this->info("Starting AI generations cleanup...");

        // Delete successful and pending generations older than $days
        $deletedSuccessful = AIGeneration::withoutGlobalScopes()
            ->whereIn('status', ['completed', 'pending', 'processing'])
            ->where('created_at', '<', now()->subDays($days))
            ->delete();

        // Delete failed generations older than $failedDays
        $deletedFailed = AIGeneration::withoutGlobalScopes()
            ->where('status', 'failed')
            ->where('created_at', '<', now()->subDays($failedDays))
            ->delete();

        $totalDeleted = $deletedSuccessful + $deletedFailed;

        if ($totalDeleted > 0) {
            $this->info("Cleanup completed. Deleted {$totalDeleted} old AI generation records.");
            Log::info("AI Cleanup: Deleted {$deletedSuccessful} successful/pending records older than {$days} days, and {$deletedFailed} failed records older than {$failedDays} days.");
        } else {
            $this->info("Cleanup completed. No records to delete.");
        }
    }
}
