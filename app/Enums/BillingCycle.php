<?php

namespace App\Enums;

enum BillingCycle: string
{
    case Monthly = 'monthly';
    case Yearly  = 'yearly';

    public function label(): string
    {
        return match($this) {
            self::Monthly => __('billing.cycle.monthly'),
            self::Yearly  => __('billing.cycle.yearly'),
        };
    }

    public function discountLabel(): string
    {
        return match($this) {
            self::Monthly => '',
            self::Yearly  => __('billing.cycle.yearly_discount'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
