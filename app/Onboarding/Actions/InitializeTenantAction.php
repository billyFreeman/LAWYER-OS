<?php

namespace App\Onboarding\Actions;

use App\Models\Tenant;
use App\Models\Activity;
use App\Onboarding\Enums\TenantStatus;
use Illuminate\Support\Facades\DB;

class InitializeTenantAction
{
    public function execute(array $data): Tenant
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::create([
                'name' => $data['firm_name'],
                'legal_name' => $data['legal_name'],
                'city' => $data['city'],
                'phone' => $data['firm_phone'],
                'email' => $data['firm_email'],
                'status' => TenantStatus::ONBOARDING->value,
                'onboarding_started_at' => now(),
                'onboarding_step' => 1,
            ]);

            Activity::create([
                'tenant_id' => $tenant->id,
                'user_id' => null, // No user yet
                'subject_id' => $tenant->id,
                'subject_type' => Tenant::class,
                'action' => 'tenant_created',
                'properties' => ['step' => 1],
            ]);

            return $tenant;
        });
    }
}
