<?php

namespace App\Notifications;

use App\Models\Hearing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class HearingReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Hearing $hearing, public string $timeframe) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'         => 'hearing_reminder',
            'timeframe'    => $this->timeframe,
            'hearing_id'   => $this->hearing->id,
            'case_title'   => $this->hearing->legalCase->title,
            'hearing_date' => $this->hearing->hearing_date->format('d/m/Y H:i'),
            'message'      => "Reminder: Hearing in {$this->timeframe} for case {$this->hearing->legalCase->title}",
            'action_url'   => route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $this->hearing->id]),
        ];
    }
}
