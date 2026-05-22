<?php

namespace App\Listeners\AI;

use App\Events\AI\AISuggestionApproved;
use App\Events\AI\AISuggestionRejected;
use App\Events\AI\AIFailed;
use App\Models\User;
use App\Notifications\AIProcessingCompletedNotification;
use App\Notifications\AIReviewRequiredNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyLawyerListener implements ShouldQueue
{
    public string $queue = 'ai';

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        Log::info("NotifyLawyerListener handling event: " . get_class($event));

        $document = $event->document ?? null;
        if (!$document) {
            return;
        }

        // 1. Identify recipient: the user who uploaded the document, or fallback to first tenant user
        $uploadedBy = $document->uploaded_by;
        $recipient = null;
        
        if ($uploadedBy) {
            $recipient = User::find($uploadedBy);
        }

        if (!$recipient) {
            $recipient = User::where('tenant_id', $document->tenant_id)->first();
        }

        if (!$recipient) {
            Log::warning("No valid lawyer recipient found for notifications in Tenant ID: {$document->tenant_id}");
            return;
        }

        // 2. Route events to correct notifications
        if ($event instanceof AIFailed) {
            $recipient->notify(new AIReviewRequiredNotification($document, 'AI extraction failed: ' . $event->errorMessage));
        } elseif ($event instanceof AISuggestionApproved) {
            $recipient->notify(new AIProcessingCompletedNotification($document));
        }

        Log::info("NotifyLawyerListener successfully notified user ID: {$recipient->id}");
    }
}
