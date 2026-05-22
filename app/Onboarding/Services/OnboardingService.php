<?php

namespace App\Onboarding\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Onboarding\Enums\TenantStatus;

class OnboardingService
{
    private const SESSION_KEY = 'onboarding_uuid';
    private const CACHE_PREFIX = 'onboarding_step_';

    public function generateSecureSession(Tenant $tenant): void
    {
        $uuid = Str::uuid()->toString();
        
        $tenant->update([
            'onboarding_uuid' => $uuid,
        ]);

        Session::put(self::SESSION_KEY, $uuid);
        Session::save(); // Force persistence immediately
    }

    public function getTenantFromSession(): ?Tenant
    {
        $sessionUuid = Session::get(self::SESSION_KEY);
        if (!$sessionUuid) {
            return null;
        }
        
        return Tenant::where('onboarding_uuid', $sessionUuid)
                     ->where('status', TenantStatus::ONBOARDING->value)
                     ->first();
    }

    public function validateSession(Tenant $tenant): bool
    {
        if ($tenant->status !== TenantStatus::ONBOARDING->value) {
            return false;
        }

        // If user is authenticated and belongs to this tenant, they are securely validated
        if (Auth::check() && Auth::user()->tenant_id === $tenant->id) {
            return true;
        }

        $sessionUuid = Session::get(self::SESSION_KEY);
        dump(Session::all()); // Debugging

        return $sessionUuid && $sessionUuid === $tenant->onboarding_uuid;
    }

    public function clearSession(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public function saveCurrentStep(Tenant $tenant, int $step): void
    {
        $tenant->update(['onboarding_step' => $step]);
        Cache::put(self::CACHE_PREFIX . $tenant->id, $step, now()->addHours(24));
    }

    public function getCurrentStep(Tenant $tenant): int
    {
        return Cache::remember(self::CACHE_PREFIX . $tenant->id, now()->addHours(24), function () use ($tenant) {
            return $tenant->onboarding_step ?? 1;
        });
    }

    public function resumeSessionIfValid(Tenant $tenant): void
    {
        // If the user logs back in during onboarding, restore the session UUID so they can continue
        if ($tenant->status === TenantStatus::ONBOARDING->value && $tenant->onboarding_uuid) {
            Session::put(self::SESSION_KEY, $tenant->onboarding_uuid);
        }
    }
}
