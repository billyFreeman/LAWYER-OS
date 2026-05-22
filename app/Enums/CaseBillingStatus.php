<?php

namespace App\Enums;

enum CaseBillingStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case PartiallyPaid = 'partially_paid';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Canceled = 'canceled';

    public function label(): string
    {
        return match($this) {
            self::Draft => __('cases.billing.status.draft'),
            self::Sent => __('cases.billing.status.sent'),
            self::PartiallyPaid => __('cases.billing.status.partially_paid'),
            self::Paid => __('cases.billing.status.paid'),
            self::Overdue => __('cases.billing.status.overdue'),
            self::Canceled => __('cases.billing.status.canceled'),
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Draft => 'slate',
            self::Sent => 'blue',
            self::PartiallyPaid => 'amber',
            self::Paid => 'emerald',
            self::Overdue => 'red',
            self::Canceled => 'slate',
        };
    }

    public function badgeClass(): string
    {
        $color = $this->color();
        return "bg-{$color}-50 text-{$color}-600 border-{$color}-100";
    }
}
