<?php

namespace App\Enums;

enum ClientType: string
{
    case INDIVIDUAL = 'individual';
    case CORPORATE = 'corporate';

    public function label(): string
    {
        return match ($this) {
            self::INDIVIDUAL => __('clients.form.individual'),
            self::CORPORATE => __('clients.form.corporate'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
