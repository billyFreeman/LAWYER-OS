<?php

namespace App\Listeners\AI;

use App\Events\AI\AISuggestionApproved;
use App\Events\AI\AISuggestionRejected;
use App\Events\AI\AIFailed;
use App\Services\Briefing\BriefingCacheManager;
use App\Jobs\Briefings\GenerateDailyBriefingJob;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class RefreshBriefingListener implements ShouldQueue
{
    public string $queue = 'ai';

    public function __construct(protected BriefingCacheManager $cacheManager)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        Log::info("RefreshBriefingListener handling AI event: " . get_class($event));

        $userId = $event->userId ?? null;
        
        if (!$userId && isset($event->document)) {
            $userId = $event->document->uploaded_by;
        }

        if (!$userId) {
            Log::warning("No user ID associated with event. Skipping briefing refresh.");
            return;
        }

        $user = User::find($userId);
        if (!$user) {
            Log::warning("User ID {$userId} not found. Skipping briefing refresh.");
            return;
        }

        // 1. Invalidate cache version
        $this->cacheManager->invalidateUser($user);

        // 2. Dispatch GenerateDailyBriefingJob to compile/warmup cache in the background
        GenerateDailyBriefingJob::dispatch($user, true);

        Log::info("RefreshBriefingListener successfully rotated briefing cache version and pre-warmed for User ID: {$userId}");
    }
}
