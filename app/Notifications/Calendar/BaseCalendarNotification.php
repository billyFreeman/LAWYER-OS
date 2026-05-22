<?php

namespace App\Notifications\Calendar;

use App\Models\CalendarEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

abstract class BaseCalendarNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected CalendarEvent $event
    ) {}

    /**
     * In-app notification channel always enabled.
     * Email enabled by default. WhatsApp/SMS are stubs.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
        // Future: add 'whatsapp', 'sms' when drivers are implemented
    }

    /**
     * In-app (database) notification array.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_uuid'  => $this->event->uuid,
            'title'       => $this->event->title,
            'type'        => $this->event->source_type?->value,
            'start_at'    => $this->event->start_at?->toIso8601String(),
            'case_id'     => $this->event->case_id,
            'priority'    => $this->event->priority?->value,
            'icon'        => $this->event->getEffectiveIcon(),
            'color'       => $this->event->getEffectiveColor(),
        ];
    }

    /**
     * WhatsApp stub — implement when WhatsApp Business API is configured.
     */
    public function toWhatsApp(object $notifiable): array
    {
        // TODO: Implement WhatsApp Business API driver
        return [];
    }

    /**
     * SMS stub — implement when SMS gateway is configured.
     */
    public function toSms(object $notifiable): array
    {
        // TODO: Implement SMS gateway driver
        return [];
    }
}
