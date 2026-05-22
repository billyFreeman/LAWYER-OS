<?php

namespace App\Onboarding\Actions;

use App\Models\Tenant;
use App\Models\Activity;
use App\Services\BrandingAssetService;

class ProcessBrandingAction
{
    public function __construct(
        protected BrandingAssetService $assetService
    ) {}

    public function execute(Tenant $tenant, array $data): void
    {
        if (isset($data['logo'])) {
            $tenant->update(['logo_path' => $this->assetService->storeLogo($data['logo'], $tenant->id)]);
        }
        if (isset($data['stamp'])) {
            $tenant->update(['stamp_path' => $this->assetService->storeStamp($data['stamp'], $tenant->id)]);
        }
        if (isset($data['signature'])) {
            $tenant->update(['signature_path' => $this->assetService->storeSignature($data['signature'], $tenant->id)]);
        }

        $tenant->update(['onboarding_step' => 4]);

        Activity::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'subject_id' => $tenant->id,
            'subject_type' => Tenant::class,
            'action' => 'branding_uploaded',
            'properties' => ['step' => 4],
        ]);
    }
}
