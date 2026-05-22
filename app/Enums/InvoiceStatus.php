<?php

namespace App\Enums;

enum InvoiceStatus: string
{
    case Draft          = 'draft';
    case Sent           = 'sent';
    case PartiallyPaid  = 'partially_paid';
    case Paid           = 'paid';
    case Overdue        = 'overdue';
    case Cancelled      = 'cancelled';

    public function label(): string
    {
        return __("invoices.status.{$this->value}");
    }

    public function color(): string
    {
        return match($this) {
            self::Draft          => 'slate',
            self::Sent           => 'blue',
            self::PartiallyPaid  => 'cyan',
            self::Paid           => 'emerald',
            self::Overdue        => 'red',
            self::Cancelled      => 'amber',
        };
    }

    /**
     * Returns a complete, static Tailwind badge class string.
     * Safe from Tailwind's production purge — no dynamic class composition.
     * Usage: <span class="{{ $invoice->status->badgeClass() }}">
     */
    public function badgeClass(): string
    {
        return match($this) {
            self::Draft          => 'bg-slate-100 text-slate-700',
            self::Sent           => 'bg-blue-100 text-blue-700',
            self::PartiallyPaid  => 'bg-cyan-100 text-cyan-700',
            self::Paid           => 'bg-emerald-100 text-emerald-700',
            self::Overdue        => 'bg-red-100 text-red-700',
            self::Cancelled      => 'bg-amber-100 text-amber-700',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
