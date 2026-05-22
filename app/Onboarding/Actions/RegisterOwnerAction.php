<?php

namespace App\Onboarding\Actions;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterOwnerAction
{
    public function execute(Tenant $tenant, array $data): User
    {
        return DB::transaction(function () use ($tenant, $data) {
            $user = User::create([
                'name' => $data['full_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'admin',
                'is_firm_owner' => true,
                'tenant_id' => $tenant->id,
                'bar_number' => $data['bar_number'],
                'professional_phone' => $data['professional_phone'],
            ]);

            $tenant->update([
                'owner_user_id' => $user->id,
                'onboarding_step' => 2,
            ]);

            Activity::create([
                'tenant_id' => $tenant->id,
                'user_id' => $user->id,
                'subject_id' => $user->id,
                'subject_type' => User::class,
                'action' => 'owner_registered',
                'properties' => ['step' => 2],
            ]);

            // Automatically log in the user after creating the owner account
            Auth::login($user);

            return $user;
        });
    }
}
