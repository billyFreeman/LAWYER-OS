<?php

namespace App\Services\Notifications\WhatsApp;

use App\Contracts\Notifications\WhatsAppChannelInterface;
use App\Models\DailyBriefing;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class MockWhatsAppChannel implements WhatsAppChannelInterface
{
    public function sendDailyBriefing(User $user, DailyBriefing $briefing): bool
    {
        Log::info("WhatsApp (MOCK) — Daily Briefing sent to {$user->name} (+{$user->phone})", [
            'briefing_uuid' => $briefing->uuid,
            'tenant_id' => $briefing->tenant_id,
            'summary' => $briefing->priority_summary
        ]);

        return true;
    }

    public function sendUrgentAlert(User $user, array $alert): bool
    {
        Log::warning("WhatsApp (MOCK) — URGENT ALERT to {$user->name}", [
            'priority' => $alert['priority'] ?? 'high',
            'message' => $alert['message'] ?? ''
        ]);

        return true;
    }

    public function sendHearingReminder(User $user, array $hearingData): bool
    {
        Log::info("WhatsApp (MOCK) — Hearing Reminder to {$user->name}", [
            'hearing_id' => $hearingData['id'] ?? null,
            'time' => $hearingData['time'] ?? ''
        ]);

        return true;
    }
}
