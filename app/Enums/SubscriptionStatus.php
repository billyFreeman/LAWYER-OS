<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case Trial    = 'trial';
    case Active   = 'active';
    case PastDue  = 'past_due';
    case Canceled = 'canceled';
    case Expired  = 'expired';

    public function label(): string
    {
        return match($this) {
            self::Trial    => __('billing.status.trial'),
            self::Active   => __('billing.status.active'),
            self::PastDue  => __('billing.status.past_due'),
            self::Canceled => __('billing.status.canceled'),
            self::Expired  => __('billing.status.expired'),
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Trial    => 'bg-blue-100 text-blue-700',
            self::Active   => 'bg-emerald-100 text-emerald-700',
            self::PastDue  => 'bg-orange-100 text-orange-700',
            self::Canceled => 'bg-slate-100 text-slate-700',
            self::Expired  => 'bg-red-100 text-red-700',
        };
    }

    public function isUsable(): bool
    {
        return in_array($this, [self::Trial, self::Active]);
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
