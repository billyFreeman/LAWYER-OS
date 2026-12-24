<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Passwords are never hardcoded. Each seeded account reads its password
     * from an env var, and falls back to a generated one printed once.
     * See seedAccount() for the exact rules.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException(
                'DatabaseSeeder refuses to run when APP_ENV is production: it creates accounts with seeded passwords. Run it against a local or testing database.'
            );
        }

        // 1. Create Super Admin
        $this->seedAccount(
            'superadmin@lawyer.com',
            'Super Admin',
            'super_admin',
            null,
            'SEED_SUPER_ADMIN_PASSWORD'
        );

        // 2. Create Tenant 1
        $tenant1 = Tenant::firstOrCreate(
            ['name' => 'Alpha Law Firm'],
            ['subscription_plan' => 'premium']
        );

        // Admin for Tenant 1
        $this->seedAccount(
            'admin@alphalaw.com',
            'John Doe (Admin)',
            'admin',
            $tenant1->id,
            'SEED_TENANT_ADMIN_PASSWORD'
        );

        // Lawyer for Tenant 1
        $this->seedAccount(
            'lawyer@alphalaw.com',
            'Jane Smith (Lawyer)',
            'lawyer',
            $tenant1->id,
            'SEED_LAWYER_PASSWORD'
        );

        // Client for Tenant 1
        $this->seedAccount(
            'client@bob.com',
            'Bob Client',
            'client',
            $tenant1->id,
            'SEED_CLIENT_PASSWORD'
        );

        // ── Invoice Seeder ──────────────────────────────────────────
        $this->call(InvoiceSeeder::class);

        // ── Document Template Seeder ────────────────────────────────
        $this->call(DocumentTemplateSeeder::class);

        // ── Expense Category Seeder (system categories — idempotent) ─
        $this->call(ExpenseCategorySeeder::class);
    }

    /**
     * Create a seeded account, or reset its password when its env var is set.
     *
     * Password rules:
     *  - env var set: that value is used, on a new account and on an existing one.
     *  - env var empty: a new account gets a generated password, printed once;
     *    an existing account keeps the password it already has.
     */
    protected function seedAccount(string $email, string $name, string $role, ?int $tenantId, string $envVar): void
    {
        $password = (string) env($envVar, '');
        $user = User::where('email', $email)->first();

        if ($user !== null && $password === '') {
            $this->command?->line("  {$email}: already exists, password left unchanged.");
            return;
        }

        if ($password === '') {
            $password = bin2hex(random_bytes(12));
        }

        if ($user !== null) {
            $user->forceFill(['password' => Hash::make($password)])->save();
            $this->command?->warn("  {$email}: password reset from {$envVar}.");

            return;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
            'tenant_id' => $tenantId,
        ]);

        if (env($envVar)) {
            $this->command?->warn("  {$email}: created, password from {$envVar}.");
        } else {
            $this->command?->warn("  {$email}: created, generated password (shown once): {$password}");
        }
    }
}
