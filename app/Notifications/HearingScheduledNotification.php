<?php

namespace App\Notifications;

use App\Models\Hearing;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class HearingScheduledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Hearing $hearing) {}

    public function via($notifiable): array
    {
        return ['database']; // Add 'mail' if configured
    }

    public function toArray($notifiable): array
    {
        return [
            'type'         => 'hearing_scheduled',
            'hearing_id'   => $this->hearing->id,
            'case_id'      => $this->hearing->case_id,
            'case_title'   => $this->hearing->legalCase->title,
            'hearing_date' => $this->hearing->hearing_date->format('d/m/Y H:i'),
            'court_name'   => $this->hearing->court ? $this->hearing->court->name : 'N/A',
            'type_label'   => $this->hearing->hearing_type->label(),
            'message'      => "New hearing session scheduled for: {$this->hearing->legalCase->title}",
            'action_url'   => route('hearings.show', ['locale' => app()->getLocale(), 'hearing' => $this->hearing->id]),
        ];
    }
}
