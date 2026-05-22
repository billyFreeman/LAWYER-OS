<?php

namespace App\Enums;

enum HearingType: string
{
    case FirstSession    = 'first_session';
    case Pleading        = 'pleading';
    case Deliberation    = 'deliberation';
    case Expertise       = 'expertise';
    case Witness         = 'witness';
    case Judgment        = 'judgment';
    case Appeal          = 'appeal';
    case Execution       = 'execution';
    case Urgent          = 'urgent';

    public function label(): string
    {
        return __("hearings.types.{$this->value}");
    }

    public function icon(): string
    {
        return match($this) {
            self::FirstSession => 'start',
            self::Pleading     => 'gavel',
            self::Deliberation => 'balance',
            self::Expertise    => 'psychology',
            self::Witness      => 'person_search',
            self::Judgment     => 'rule',
            self::Appeal       => 'upgrade',
            self::Execution    => 'check_circle',
            self::Urgent       => 'priority_high',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Judgment, self::Execution => 'emerald',
            self::Urgent                     => 'red',
            self::Appeal                     => 'blue',
            default                          => 'slate',
        };
    }

    public function badgeClass(): string
    {
        return match($this) {
            self::Judgment, self::Execution => 'bg-emerald-50 text-emerald-700 border-emerald-100',
            self::Urgent                     => 'bg-rose-50 text-rose-700 border-rose-100',
            self::Appeal                     => 'bg-blue-50 text-blue-700 border-blue-100',
            self::Expertise, self::Witness   => 'bg-amber-50 text-amber-700 border-amber-100',
            default                          => 'bg-slate-50 text-slate-700 border-slate-100',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
