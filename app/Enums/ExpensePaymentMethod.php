<?php

namespace App\Enums;

enum ExpensePaymentMethod: string
{
    case Cash         = 'cash';
    case BankTransfer = 'bank_transfer';
    case Cheque       = 'cheque';
    case CreditCard   = 'credit_card';
    case Other        = 'other';

    public function label(): string
    {
        return __("expenses.payment_method.{$this->value}");
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
