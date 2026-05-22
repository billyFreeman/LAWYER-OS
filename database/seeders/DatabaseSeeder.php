<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Super Admin
        User::firstOrCreate(
            ['email' => 'superadmin@lawyer.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'tenant_id' => null, // Super admin bypasses tenants
            ]
        );

        // 2. Create Tenant 1
        $tenant1 = Tenant::firstOrCreate(
            ['name' => 'Alpha Law Firm'],
            ['subscription_plan' => 'premium']
        );

        // Admin for Tenant 1
        User::firstOrCreate(
            ['email' => 'admin@alphalaw.com'],
            [
                'name' => 'John Doe (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'tenant_id' => $tenant1->id,
            ]
        );

        // Lawyer for Tenant 1
        User::firstOrCreate(
            ['email' => 'lawyer@alphalaw.com'],
            [
                'name' => 'Jane Smith (Lawyer)',
                'password' => Hash::make('password'),
                'role' => 'lawyer',
                'tenant_id' => $tenant1->id,
            ]
        );
        
        // Client for Tenant 1
        User::firstOrCreate(
            ['email' => 'client@bob.com'],
            [
                'name' => 'Bob Client',
                'password' => Hash::make('password'),
                'role' => 'client',
                'tenant_id' => $tenant1->id,
            ]
        );
        
        // ── Invoice Seeder ──────────────────────────────────────────
        $this->call(InvoiceSeeder::class);

        // ── Document Template Seeder ────────────────────────────────
        $this->call(DocumentTemplateSeeder::class);

        // ── Expense Category Seeder (system categories — idempotent) ─
        $this->call(ExpenseCategorySeeder::class);
    }
}
