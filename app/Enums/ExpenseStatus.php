<?php

namespace App\Enums;

enum ExpenseStatus: string
{
    case Paid        = 'paid';
    case Pending     = 'pending';
    case Reimbursed  = 'reimbursed';

    public function label(): string
    {
        return __("expenses.status.{$this->value}");
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Paid       => 'bg-emerald-100 text-emerald-700',
            self::Pending    => 'bg-amber-100 text-amber-700',
            self::Reimbursed => 'bg-blue-100 text-blue-700',
        };
    }

    public function iconName(): string
    {
        return match($this) {
            self::Paid       => 'check_circle',
            self::Pending    => 'hourglass_top',
            self::Reimbursed => 'undo',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
