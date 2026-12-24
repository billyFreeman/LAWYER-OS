<?php

/**
 * Local seeding helper for a fresh development database.
 *
 * Creates one tenant and a super_admin user for it.
 *
 * Password: never hardcoded.
 *   - Set SEED_ADMIN_PASSWORD (in .env or the shell) to choose it, or
 *   - leave it unset and the script generates a random one and prints it once.
 *
 * Safety: the script refuses to run when APP_ENV is production.
 *
 * This is a local tool only. Do not call it from the application, a seeder,
 * a deploy script or a route.
 *
 * Running it twice creates a second tenant and a second user.
 *
 * Usage: php scratch/seed_admin.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

if (app()->environment('production')) {
    fwrite(STDERR, "Refusing to run: APP_ENV is production. This script creates a super_admin account and is meant for local development only.\n");
    exit(1);
}

$password = (string) env('SEED_ADMIN_PASSWORD', '');
$generated = false;

if ($password === '') {
    $password = bin2hex(random_bytes(12));
    $generated = true;
}

$t = Tenant::create([
    'name' => 'LexMorocco Core',
    'status' => 'approved'
]);

User::create([
    'name' => 'Super Admin',
    'email' => 'superadmin@lexmorocco.ma',
    'password' => Hash::make($password),
    'role' => 'super_admin',
    'tenant_id' => $t->id
]);

echo "Super Admin Seeded Successfully\n";
echo "Email: superadmin@lexmorocco.ma\n";

if ($generated) {
    echo "Generated password (shown once, save it now): {$password}\n";
} else {
    echo "Password: the value of SEED_ADMIN_PASSWORD\n";
}
