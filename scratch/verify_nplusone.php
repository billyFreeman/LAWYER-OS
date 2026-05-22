<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Invoice;
use App\Policies\InvoicePolicy;
use Illuminate\Support\Facades\DB;

DB::enableQueryLog();

// 1. Get a client user
$user = User::withoutGlobalScopes()->where('role', 'client')->first();
if (!$user) {
    echo "No client user found\n";
    exit;
}

// Bind tenant for relations/scopes
app()->instance('tenant_id', $user->tenant_id);

// 2. Fetch invoices with eager loading (simulating a list view)
$invoices = Invoice::withoutGlobalScopes()
    ->where('tenant_id', $user->tenant_id)
    ->with(['client', 'legalCase', 'items'])
    ->get();

echo "Fetched " . $invoices->count() . " invoices.\n";

// 3. Run policy checks on each
$policy = app(InvoicePolicy::class);
foreach ($invoices as $invoice) {
    $policy->view($user, $invoice);
}

// 4. Analyze queries
$queries = DB::getQueryLog();
$totalQueries = count($queries);

echo "Total Queries: " . $totalQueries . "\n";
echo "N+1 Present: " . ($totalQueries > 6 ? "YES" : "NO") . "\n";

if ($totalQueries > 6) {
    print_r($queries);
}
