<?php

namespace App\Support\AI;

/**
 * Centralized AI Task Priority Normalization Layer
 *
 * AI-generated priority values MUST NEVER be persisted raw.
 * All AI task creation flows must pass through TaskPriorityMapper::safe()
 * before any database operation.
 *
 * Architecture Rules:
 *  - Stateless, pure PHP — zero DB queries, zero container resolution.
 *  - Single source of truth for priority mapping.
 *  - Extend normalize() for any new AI provider vocabulary.
 */
final class TaskPriorityMapper
{
    /**
     * Allowed domain priority values.
     */
    private const ALLOWED = ['low', 'medium', 'high'];

    /**
     * Default fallback priority.
     */
    private const DEFAULT = 'medium';

    /**
     * Map an arbitrary AI-generated priority string to a domain-valid value.
     *
     * Mappings:
     *   urgent | critical | important | high  => high
     *   normal | standard | medium            => medium
     *   minor  | low                          => low
     *   (anything else / null)                => medium
     */
    public static function normalize(?string $priority): string
    {
        $priority = strtolower(trim((string) $priority));

        return match ($priority) {
            'urgent', 'critical', 'important', 'high' => 'high',
            'normal', 'standard', 'medium'             => 'medium',
            'minor', 'low'                             => 'low',
            default                                    => self::DEFAULT,
        };
    }

    /**
     * Returns true if the given value is a valid domain priority.
     */
    public static function isValid(string $priority): bool
    {
        return in_array($priority, self::ALLOWED, true);
    }

    /**
     * Normalize and guarantee a valid domain priority.
     *
     * This is the ONLY method that should be called in production code.
     * It combines normalize() + isValid() in a single, safe operation.
     *
     * Usage:
     *   $priority = TaskPriorityMapper::safe($aiPriority);
     */
    public static function safe(?string $priority): string
    {
        $normalized = self::normalize($priority);

        return self::isValid($normalized) ? $normalized : self::DEFAULT;
    }
}
