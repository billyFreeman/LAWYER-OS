<?php

namespace App\Services;

use App\Repositories\TenantRepository;

class TenantService
{
    protected $tenantRepository;

    public function __construct(TenantRepository $tenantRepository)
    {
        $this->tenantRepository = $tenantRepository;
    }

    public function getAllTenants()
    {
        return $this->tenantRepository->findAll();
    }

    public function getTenantDetails($id)
    {
        return $this->tenantRepository->findById($id);
    }

    public function approveTenant($tenantId, $adminId)
    {
        return $this->tenantRepository->updateStatus($tenantId, [
            'status' => \App\Onboarding\Enums\TenantStatus::ACTIVE->value,
            'verified_at' => now(),
            'verified_by' => $adminId,
        ]);
    }

    public function rejectTenant($tenantId, $adminId)
    {
        return $this->tenantRepository->updateStatus($tenantId, [
            'status' => \App\Onboarding\Enums\TenantStatus::REJECTED->value,
            'verified_at' => now(),
            'verified_by' => $adminId,
        ]);
    }

    public function getRecentVerifications()
    {
        return $this->tenantRepository->getRecentVerifications();
    }
}
