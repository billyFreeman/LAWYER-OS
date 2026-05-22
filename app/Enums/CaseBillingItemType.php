<?php

namespace App\Enums;

enum CaseBillingItemType: string
{
    case Service = 'service';
    case Hearing = 'hearing';
    case Filing = 'filing';
    case Expertise = 'expertise';
    case Travel = 'travel';
    case ExpenseRecovery = 'expense_recovery';
    case Consultation = 'consultation';
    case Custom = 'custom';

    public function label(): string
    {
        return match($this) {
            self::Service => __('cases.billing.types.service'),
            self::Hearing => __('cases.billing.types.hearing'),
            self::Filing => __('cases.billing.types.filing'),
            self::Expertise => __('cases.billing.types.expertise'),
            self::Travel => __('cases.billing.types.travel'),
            self::ExpenseRecovery => __('cases.billing.types.expense_recovery'),
            self::Consultation => __('cases.billing.types.consultation'),
            self::Custom => __('cases.billing.types.custom'),
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Service => 'gavel',
            self::Hearing => 'balance',
            self::Filing => 'description',
            self::Expertise => 'psychology',
            self::Travel => 'directions_car',
            self::ExpenseRecovery => 'receipt_long',
            self::Consultation => 'forum',
            self::Custom => 'widgets',
        };
    }
}
