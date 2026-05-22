<?php

namespace App\Contracts\Calendar;

interface NotificationChannelInterface
{
    /**
     * Send a hearing reminder notification.
     * Implement for Email, WhatsApp, SMS, or in-app.
     */
    public function sendHearingReminder(array $payload): bool;

    /**
     * Send an overdue deadline alert.
     */
    public function sendOverdueAlert(array $payload): bool;

    /**
     * Send a postponement notification.
     */
    public function sendPostponementNotice(array $payload): bool;

    /**
     * Check if this channel is available/configured.
     */
    public function isAvailable(): bool;
}
