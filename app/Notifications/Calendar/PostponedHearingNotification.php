<?php

namespace App\Notifications\Calendar;

use Illuminate\Notifications\Messages\MailMessage;

class PostponedHearingNotification extends BaseCalendarNotification
{
    public function toMail(object $notifiable): MailMessage
    {
        $nextDate = $this->event->metadata['next_hearing_date'] ?? null;

        return (new MailMessage)
            ->subject(__('calendar.notifications.postponed_subject'))
            ->greeting(__('calendar.notifications.hello', ['name' => $notifiable->name]))
            ->line(__('calendar.notifications.postponed_line', [
                'title'    => $this->event->title,
                'new_date' => $nextDate ?? __('calendar.notifications.tbd'),
            ]))
            ->action(__('calendar.notifications.view_calendar'), url('/'.app()->getLocale().'/calendar'))
            ->line(__('calendar.notifications.footer'));
    }
}
