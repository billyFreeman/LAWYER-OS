<?php

namespace App\Services\Registration;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TenantAdminOnboardingService
{
    /**
     * Handle the complete onboarding flow for a new Tenant Admin.
     *
     * @param array $data
     * @return User
     */
    public function onboard(array $data): User
    {
        return DB::transaction(function () use ($data) {
            // 1. Create the Tenant (Firm)
            $tenant = Tenant::create([
                'name' => $data['firm_name'] ?? ($data['name'] . "'s Firm"),
                'city' => $data['city'] ?? null,
                'subscription_plan' => 'trial',
                'bar_number' => $data['bar_number'] ?? null,
                'status' => 'pending',
            ]);

            // 2. Create the User (Admin)
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'admin',
                'tenant_id' => $tenant->id,
                'is_firm_owner' => true,
            ]);

            // 3. Authenticate the user
            Auth::login($user);

            return $user;
        });
    }
}
