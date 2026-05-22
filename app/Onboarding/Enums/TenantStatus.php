<?php

namespace App\Onboarding\Enums;

enum TenantStatus: string
{
    case ONBOARDING = 'onboarding';
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case REJECTED = 'rejected';
    case SUSPENDED = 'suspended';
    case ARCHIVED = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::ONBOARDING => __('Incomplete Setup'),
            self::PENDING => __('Pending Approval'),
            self::ACTIVE => __('Active'),
            self::REJECTED => __('Rejected'),
            self::SUSPENDED => __('Suspended'),
            self::ARCHIVED => __('Archived'),
        };
    }
}
