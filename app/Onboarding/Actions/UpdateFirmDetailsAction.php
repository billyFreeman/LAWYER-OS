<?php

namespace App\Onboarding\Actions;

use App\Models\Tenant;
use App\Models\Activity;

class UpdateFirmDetailsAction
{
    public function execute(Tenant $tenant, array $data): void
    {
        $tenant->update([
            'expected_team_size' => $data['expected_team_size'],
            'practice_areas' => $data['practice_areas'],
            'preferred_language' => $data['preferred_language'],
            'onboarding_step' => 3,
        ]);

        Activity::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'subject_id' => $tenant->id,
            'subject_type' => Tenant::class,
            'action' => 'onboarding_step_completed',
            'properties' => ['step' => 3],
        ]);
    }
}
