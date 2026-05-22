<?php

namespace App\Notifications\Calendar;

use Illuminate\Notifications\Messages\MailMessage;

class OverdueDeadlineNotification extends BaseCalendarNotification
{
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('calendar.notifications.overdue_subject'))
            ->greeting(__('calendar.notifications.hello', ['name' => $notifiable->name]))
            ->line(__('calendar.notifications.overdue_line', [
                'title' => $this->event->title,
                'date'  => $this->event->start_at?->translatedFormat('l j F Y'),
            ]))
            ->action(__('calendar.notifications.view_calendar'), url('/'.app()->getLocale().'/calendar'))
            ->line(__('calendar.notifications.overdue_footer'));
    }
}
