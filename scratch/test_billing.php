<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CaseBilling;
use App\Models\CaseBillingItem;
use Illuminate\Support\Facades\DB;

DB::enableQueryLog();

try {
    DB::transaction(function() {
        $tenantId = 1; // Assuming tenant 1 exists
        $caseId = 1; // Assuming case 1 exists
        $clientId = 1; // Assuming client 1 exists

        // Get actual IDs from DB just to be safe
        $tenantId = DB::table('tenants')->first()->id ?? 1;
        $caseId = DB::table('cases')->first()->id ?? 1;
        $clientId = DB::table('clients')->first()->id ?? 1;

        $billing = CaseBilling::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'tenant_id' => $tenantId,
            'case_id' => $caseId,
            'client_id' => $clientId,
            'invoice_number' => 'TEST-001',
            'sequence_number' => 1,
            'title' => 'Test Invoice',
            'subtotal' => 100,
            'total_amount' => 100,
            'balance_due' => 100,
            'status' => 'draft',
        ]);

        echo "Billing ID is: " . var_export($billing->id, true) . "\n";
        echo "Billing UUID is: " . var_export($billing->uuid, true) . "\n";
        echo "Billing getKey() is: " . var_export($billing->getKey(), true) . "\n";

        $billing->items()->create([
            'billing_id' => $billing->id,
            'type' => 'service',
            'description' => 'Test item',
            'quantity' => 1,
            'unit_price' => 100,
            'total' => 100,
        ]);
        
        echo "Item created successfully\n";
        
        // Rollback so we don't pollute DB
        throw new \Exception("Rollback intentional");
    });
} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}

print_r(DB::getQueryLog());
