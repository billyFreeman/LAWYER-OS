<?php

namespace App\Enums;

enum CalendarEventPriority: string
{
    case Low    = 'low';
    case Normal = 'normal';
    case High   = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return __("calendar.priorities.{$this->value}");
    }

    public function color(): string
    {
        return match($this) {
            self::Low    => '#94A3B8',  // Slate
            self::Normal => '#3B82F6',  // Blue
            self::High   => '#F59E0B',  // Amber
            self::Urgent => '#EF4444',  // Red
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Low    => 'bg-slate-100 text-slate-600 border-slate-200',
            self::Normal => 'bg-blue-50 text-blue-700 border-blue-100',
            self::High   => 'bg-amber-50 text-amber-700 border-amber-100',
            self::Urgent => 'bg-red-50 text-red-700 border-red-100 animate-pulse',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Low    => 'arrow_downward',
            self::Normal => 'remove',
            self::High   => 'arrow_upward',
            self::Urgent => 'priority_high',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
