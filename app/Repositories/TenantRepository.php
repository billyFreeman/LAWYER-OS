<?php

namespace App\Repositories;

use App\Models\Tenant;

class TenantRepository
{
    public function findAll()
    {
        return Tenant::with('verifier')->latest()->get();
    }

    public function findById($id)
    {
        return Tenant::with(['verifier', 'users'])->findOrFail($id);
    }

    public function updateStatus($id, array $data)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->update($data);
        return $tenant;
    }

    public function getPendingTenants()
    {
        return Tenant::where('status', \App\Onboarding\Enums\TenantStatus::PENDING->value)->latest()->get();
    }

    public function getRecentVerifications()
    {
        return Tenant::whereIn('status', [
            \App\Onboarding\Enums\TenantStatus::ACTIVE->value, 
            \App\Onboarding\Enums\TenantStatus::REJECTED->value
        ])
            ->whereNotNull('verified_at')
            ->with('verifier')
            ->latest('verified_at')
            ->limit(5)
            ->get();
    }
}
