<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create the default admin account for a local database.
     *
     * The password is never hardcoded. It comes from SEED_ADMIN_ACCOUNT_PASSWORD,
     * and when that is empty a generated one is printed once.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException(
                'AdminSeeder refuses to run when APP_ENV is production: it creates an admin account with a seeded password. Run it against a local or testing database.'
            );
        }

        $email = 'admin@admin.com';
        $password = (string) env('SEED_ADMIN_ACCOUNT_PASSWORD', '');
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
            $this->command?->warn("  {$email}: password reset from SEED_ADMIN_ACCOUNT_PASSWORD.");

            return;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'tenant_id' => 1, // Default tenant
        ]);

        if (env('SEED_ADMIN_ACCOUNT_PASSWORD')) {
            $this->command?->warn("  {$email}: created, password from SEED_ADMIN_ACCOUNT_PASSWORD.");
        } else {
            $this->command?->warn("  {$email}: created, generated password (shown once): {$password}");
        }
    }
}
