<?php

namespace App\Support\AI;

/**
 * AI Hearing Status Normalization Layer
 *
 * Centralizes normalization of AI-generated hearing status values
 * before persistence. Maps AI vocabulary to HearingStatus enum values.
 *
 * Allowed domain values: scheduled | completed | postponed | cancelled
 *
 * @todo Align allowed values with App\Enums\HearingStatus cases.
 */
final class HearingStatusMapper
{
    private const ALLOWED = ['scheduled', 'completed', 'postponed', 'cancelled'];
    private const DEFAULT = 'scheduled';

    public static function normalize(?string $status): string
    {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'scheduled', 'upcoming', 'pending', 'set' => 'scheduled',
            'completed', 'done', 'held', 'finished'   => 'completed',
            'postponed', 'adjourned', 'delayed'        => 'postponed',
            'cancelled', 'canceled', 'rejected'        => 'cancelled',
            default                                    => self::DEFAULT,
        };
    }

    public static function isValid(string $status): bool
    {
        return in_array($status, self::ALLOWED, true);
    }

    public static function safe(?string $status): string
    {
        $normalized = self::normalize($status);
        return self::isValid($normalized) ? $normalized : self::DEFAULT;
    }
}
