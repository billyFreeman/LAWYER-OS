<?php

namespace App\Contracts\Notifications;

use App\Models\DailyBriefing;
use App\Models\User;

interface WhatsAppChannelInterface
{
    /**
     * Send the structured daily briefing to a user via WhatsApp.
     */
    public function sendDailyBriefing(User $user, DailyBriefing $briefing): bool;

    /**
     * Send a critical alert notification.
     */
    public function sendUrgentAlert(User $user, array $alert): bool;

    /**
     * Send a reminder for an upcoming hearing.
     */
    public function sendHearingReminder(User $user, array $hearingData): bool;
}
