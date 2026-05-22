<?php

namespace App\Enums;

enum HearingStatus: string
{
    case Scheduled  = 'scheduled';
    case Completed  = 'completed';
    case Postponed  = 'postponed';
    case Canceled   = 'canceled';

    public function label(): string
    {
        return __("hearings.status.{$this->value}");
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Scheduled => 'bg-blue-50 text-blue-700 border-blue-100',
            self::Completed => 'bg-emerald-50 text-emerald-700 border-emerald-100',
            self::Postponed => 'bg-amber-50 text-amber-700 border-amber-100',
            self::Canceled  => 'bg-rose-50 text-rose-700 border-rose-100',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Scheduled => 'event',
            self::Completed => 'task_alt',
            self::Postponed => 'update',
            self::Canceled  => 'cancel',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
