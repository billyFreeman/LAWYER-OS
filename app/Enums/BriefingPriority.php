<?php

namespace App\Enums;

enum BriefingPriority: string
{
    case Low      = 'low';
    case Medium   = 'medium';
    case High     = 'high';
    case Critical = 'critical';

    public function label(): string
    {
        return __("briefing.priority.{$this->value}");
    }

    public function color(): string
    {
        return match($this) {
            self::Low      => '#64748B', // Slate
            self::Medium   => '#3B82F6', // Blue
            self::High     => '#F59E0B', // Amber
            self::Critical => '#EF4444', // Red
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::Low      => 'info',
            self::Medium   => 'notifications',
            self::High     => 'warning',
            self::Critical => 'error',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Low      => 'bg-slate-50 text-slate-700 border-slate-100',
            self::Medium   => 'bg-blue-50 text-blue-700 border-blue-100',
            self::High     => 'bg-amber-50 text-amber-700 border-amber-100',
            self::Critical => 'bg-red-50 text-red-700 border-red-100 animate-pulse',
        };
    }
}
