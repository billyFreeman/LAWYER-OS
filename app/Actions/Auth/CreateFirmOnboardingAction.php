<?php

namespace App\Actions\Auth;

use App\Models\Tenant;
use App\Models\User;
use App\Services\BrandingAssetService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CreateFirmOnboardingAction
{
    public function __construct(
        protected BrandingAssetService $assetService
    ) {}

    public function __invoke(array $data): array
    {
        return DB::transaction(function () use ($data) {
            // 1. Create the tenant
            $tenant = Tenant::create([
                'name' => $data['firm_name'],
                'legal_name' => $data['legal_name'],
                'email' => $data['firm_email'],
                'phone' => $data['firm_phone'],
                'city' => $data['city'],
                'subscription_plan' => 'trial',
                'expected_team_size' => $data['expected_team_size'] ?? null,
                'practice_areas' => $data['practice_areas'] ?? [],
                'preferred_language' => $data['preferred_language'] ?? 'en',
                'onboarding_started_at' => now(),
                'onboarding_step' => 1,
            ]);

            // 2. Create the owner user
            $user = User::create([
                'name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'admin',
                'is_firm_owner' => true,
                'tenant_id' => $tenant->id,
                'bar_number' => $data['bar_number'] ?? null,
                'professional_phone' => $data['professional_phone'] ?? null,
                'specialties' => $data['practice_areas'] ?? [],
            ]);

            // 3. Update tenant with owner_user_id
            $tenant->update(['owner_user_id' => $user->id]);

            // 4. Handle branding assets if provided
            if (isset($data['logo'])) {
                $tenant->update(['logo_path' => $this->assetService->storeLogo($data['logo'], $tenant->id)]);
            }
            if (isset($data['stamp'])) {
                $tenant->update(['stamp_path' => $this->assetService->storeStamp($data['stamp'], $tenant->id)]);
            }
            if (isset($data['signature'])) {
                $tenant->update(['signature_path' => $this->assetService->storeSignature($data['signature'], $tenant->id)]);
            }

            return [
                'user' => $user,
                'tenant' => $tenant,
            ];
        });
    }
}
