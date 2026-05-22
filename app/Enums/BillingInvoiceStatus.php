<?php

namespace App\Enums;

enum BillingInvoiceStatus: string
{
    case Pending  = 'pending';
    case Paid     = 'paid';
    case Failed   = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match($this) {
            self::Pending  => __('billing.invoice_status.pending'),
            self::Paid     => __('billing.invoice_status.paid'),
            self::Failed   => __('billing.invoice_status.failed'),
            self::Refunded => __('billing.invoice_status.refunded'),
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Pending  => 'bg-amber-100 text-amber-700',
            self::Paid     => 'bg-emerald-100 text-emerald-700',
            self::Failed   => 'bg-red-100 text-red-700',
            self::Refunded => 'bg-slate-100 text-slate-700',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
