<?php

namespace App\Actions\Auth;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterUserAction
{
    public function __invoke(array $data): array
    {
        // 1. Create the tenant idempotently
        $tenant = Tenant::firstOrCreate(
            ['name' => $data['tenant_name']],
            ['subscription_plan' => 'free']
        );

        // 2. Create the admin user for this tenant
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
            'tenant_id' => $tenant->id,
        ]);

        // 3. Generate Token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
