<?php

namespace App\Enums;

enum CaseBillingPaymentMethod: string
{
    case Cash = 'cash';
    case BankTransfer = 'bank_transfer';
    case Cheque = 'cheque';
    case Card = 'card';
    case Other = 'other';

    public function label(): string
    {
        return match($this) {
            self::Cash => __('cases.billing.payments.cash'),
            self::BankTransfer => __('cases.billing.payments.bank_transfer'),
            self::Cheque => __('cases.billing.payments.cheque'),
            self::Card => __('cases.billing.payments.card'),
            self::Other => __('cases.billing.payments.other'),
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Cash => 'emerald',
            self::BankTransfer => 'blue',
            self::Cheque => 'amber',
            self::Card => 'purple',
            self::Other => 'slate',
        };
    }
}
