<?php

namespace App\Onboarding\Enums;

enum PracticeArea: string
{
    case FAMILY_LAW = 'family_law';
    case CORPORATE = 'corporate';
    case CRIMINAL = 'criminal';
    case REAL_ESTATE = 'real_estate';
    case INTELLECTUAL_PROPERTY = 'intellectual_property';
    case LABOR_LAW = 'labor_law';

    public function label(): string
    {
        return match ($this) {
            self::FAMILY_LAW => __('Family Law'),
            self::CORPORATE => __('Corporate'),
            self::CRIMINAL => __('Criminal'),
            self::REAL_ESTATE => __('Real Estate'),
            self::INTELLECTUAL_PROPERTY => __('Intellectual Property'),
            self::LABOR_LAW => __('Labor Law'),
        };
    }
    
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
