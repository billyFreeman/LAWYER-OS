<?php

namespace App\Notifications\Calendar;

use Illuminate\Notifications\Messages\MailMessage;

class HearingTomorrowNotification extends BaseCalendarNotification
{
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('calendar.notifications.hearing_tomorrow_subject'))
            ->greeting(__('calendar.notifications.hello', ['name' => $notifiable->name]))
            ->line(__('calendar.notifications.hearing_tomorrow_line', [
                'title'   => $this->event->title,
                'date'    => $this->event->start_at?->translatedFormat('l j F Y H:i'),
            ]))
            ->action(__('calendar.notifications.view_calendar'), url('/'.app()->getLocale().'/calendar'))
            ->line(__('calendar.notifications.footer'));
    }
}
