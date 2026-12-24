<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

$t = Tenant::create([
    'name' => 'LexMorocco Core',
    'status' => 'approved'
]);

User::create([
    'name' => 'Super Admin',
    'email' => 'superadmin@lexmorocco.ma',
    'password' => Hash::make('password'),
    'role' => 'super_admin',
    'tenant_id' => $t->id
]);

echo "Super Admin Seeded Successfully\n";
