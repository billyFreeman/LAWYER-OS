<?php

namespace App\Services\Notifications;

use App\Models\Hearing;
use App\Models\SignatureRequest;
use App\Models\User;
use App\Jobs\Notifications\SendHearingReminderJob;
use App\Jobs\Notifications\SendSignatureRequestJob;
use Illuminate\Support\Facades\Log;

class NotificationOrchestratorService
{
    /**
     * Dispatch a signature request notification.
     */
    public function dispatchSignatureRequest(SignatureRequest $signatureRequest): void
    {
        // Future logic to determine user's preferred channel (email, WhatsApp)
        // For now, always dispatches the email-based job
        
        Log::info("NotificationOrchestrator: Dispatching signature request for ID {$signatureRequest->id}");
        SendSignatureRequestJob::dispatch($signatureRequest);
    }

    /**
     * Dispatch a hearing reminder notification.
     */
    public function dispatchHearingReminder(Hearing $hearing, bool $isUrgent = false): void
    {
        // Centralized logic to determine channels
        $channels = ['email']; // Stub: would fetch from tenant or user preferences

        foreach ($channels as $channel) {
            Log::info("NotificationOrchestrator: Dispatching hearing reminder for ID {$hearing->id} via {$channel}");
            SendHearingReminderJob::dispatch($hearing, $channel, $isUrgent);
        }
    }

    /**
     * Future integration point for WhatsApp notifications.
     */
    public function dispatchWhatsAppMessage(string $phoneNumber, string $messageTemplate, array $data = []): void
    {
        // Placeholder for future WhatsApp API integration
        Log::info("WhatsApp dispatch triggered for {$phoneNumber}");
    }
}
