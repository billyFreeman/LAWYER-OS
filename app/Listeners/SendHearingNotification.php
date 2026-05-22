<?php

namespace App\Listeners;

use App\Events\HearingScheduled;
use App\Notifications\HearingScheduledNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendHearingNotification implements ShouldQueue
{
    public $tries = 3;
    public $backoff = 10;

    public function handle(HearingScheduled $event): void
    {
        $hearing = $event->hearing->load(['assignedLawyer', 'legalCase']);

        // Notify assigned lawyer
        if ($hearing->assignedLawyer) {
            $hearing->assignedLawyer->notify(
                new HearingScheduledNotification($hearing)
            );
        }

        // Also notify case owner if different
        $caseOwner = $hearing->legalCase->assignedTo;
        if ($caseOwner && (!$hearing->assignedLawyer || $caseOwner->id !== $hearing->assignedLawyer->id)) {
            $caseOwner->notify(new HearingScheduledNotification($hearing));
        }
    }
}
