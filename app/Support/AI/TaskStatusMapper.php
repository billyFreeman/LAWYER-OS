<?php

namespace App\Support\AI;

/**
 * AI Task Status Normalization Layer
 *
 * Centralizes normalization of AI-generated task status values
 * before persistence. Prevents CHECK constraint violations on the `status` column.
 *
 * Allowed domain values: pending | in_progress | completed | cancelled
 *
 * @todo Populate mappings when AI task automation generates status values.
 */
final class TaskStatusMapper
{
    private const ALLOWED = ['pending', 'in_progress', 'completed', 'cancelled'];
    private const DEFAULT = 'pending';

    public static function normalize(?string $status): string
    {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'pending', 'new', 'open', 'todo'    => 'pending',
            'in_progress', 'active', 'ongoing'  => 'in_progress',
            'completed', 'done', 'finished'     => 'completed',
            'cancelled', 'canceled', 'rejected' => 'cancelled',
            default                             => self::DEFAULT,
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
