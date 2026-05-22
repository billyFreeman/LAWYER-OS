<?php

namespace App\Onboarding\Actions;

use App\Models\Tenant;
use App\Models\Activity;
use App\Onboarding\Enums\TenantStatus;

class CompleteOnboardingAction
{
    public function execute(Tenant $tenant): void
    {
        $duration = null;
        if ($tenant->onboarding_started_at) {
            $duration = now()->diffInSeconds($tenant->onboarding_started_at);
        }

        $tenant->update([
            'status' => TenantStatus::PENDING->value,
            'is_onboarding_completed' => true,
            'onboarding_completed_at' => now(),
            'onboarding_step' => 5,
            'onboarding_duration' => $duration,
            'completed_from_locale' => app()->getLocale(),
        ]);

        Activity::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'subject_id' => $tenant->id,
            'subject_type' => Tenant::class,
            'action' => 'onboarding_completed',
            'properties' => [
                'step' => 5,
                'duration_seconds' => $duration,
                'locale' => app()->getLocale(),
            ],
        ]);
    }
}
