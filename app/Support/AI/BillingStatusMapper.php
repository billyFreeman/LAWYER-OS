<?php

namespace App\Support\AI;

/**
 * AI Billing Status Normalization Layer
 *
 * Centralizes normalization of AI-generated billing/invoice status values
 * before persistence. Prevents CHECK constraint violations on billing state columns.
 *
 * Allowed domain values: draft | sent | paid | overdue | cancelled
 *
 * @todo Align allowed values with App\Enums\InvoiceStatus (if exists).
 */
final class BillingStatusMapper
{
    private const ALLOWED = ['draft', 'sent', 'paid', 'overdue', 'cancelled'];
    private const DEFAULT = 'draft';

    public static function normalize(?string $status): string
    {
        $status = strtolower(trim((string) $status));

        return match ($status) {
            'draft', 'pending', 'new', 'created'          => 'draft',
            'sent', 'issued', 'emailed', 'delivered'       => 'sent',
            'paid', 'settled', 'completed', 'cleared'      => 'paid',
            'overdue', 'late', 'unpaid', 'past_due'        => 'overdue',
            'cancelled', 'canceled', 'voided', 'rejected'  => 'cancelled',
            default                                        => self::DEFAULT,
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
