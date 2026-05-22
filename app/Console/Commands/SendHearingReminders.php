<?php

namespace App\Console\Commands;

use App\Models\Hearing;
use App\Enums\HearingStatus;
use App\Notifications\HearingReminderNotification;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendHearingReminders extends Command
{
    protected $signature = 'hearings:send-reminders';
    protected $description = 'Send automated reminders for upcoming hearings at T-3d, T-1d, and T-2h';

    public function handle(): int
    {
        $this->info('Scanning for upcoming hearings needing reminders...');

        $remindersSent = 0;

        // Window 1: 3 Days before (between 72 and 72.5 hours away)
        $remindersSent += $this->processWindow(now()->addDays(3), '3 days');

        // Window 2: 1 Day before (between 24 and 24.5 hours away)
        $remindersSent += $this->processWindow(now()->addDay(), '24 hours');

        // Window 3: 2 Hours before (between 2 and 2.5 hours away)
        $remindersSent += $this->processWindow(now()->addHours(2), '2 hours');

        $this->info("Reminders process complete. Sent {$remindersSent} notifications.");
        
        return 0;
    }

    protected function processWindow(Carbon $targetTime, string $label): int
    {
        $count = 0;
        
        // Find hearings scheduled in the next 30 minutes from the target window
        $hearings = Hearing::where('status', HearingStatus::Scheduled)
            ->whereBetween('hearing_date', [
                $targetTime->copy()->subMinutes(15), 
                $targetTime->copy()->addMinutes(15)
            ])
            ->with(['assignedLawyer', 'legalCase.assignedTo'])
            ->get();

        foreach ($hearings as $hearing) {
            $notified = false;
            
            if ($hearing->assignedLawyer) {
                $hearing->assignedLawyer->notify(new HearingReminderNotification($hearing, $label));
                $notified = true;
            }

            // Also notify case manager if different
            $caseManager = $hearing->legalCase->assignedTo;
            if ($caseManager && (!$hearing->assignedLawyer || $caseManager->id !== $hearing->assignedLawyer->id)) {
                $caseManager->notify(new HearingReminderNotification($hearing, $label));
                $notified = true;
            }
            
            if ($notified) $count++;
        }

        return $count;
    }
}
