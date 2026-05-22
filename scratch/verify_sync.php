<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Invoice;
use App\Repositories\InvoiceRepository;

// Bind tenant to bypass scope issues
app()->instance('tenant_id', 1);

$invoice = Invoice::with('items')->where('status', 'draft')->first();
if (!$invoice) {
    echo "No draft invoice found\n";
    exit;
}

$originalTotal = $invoice->total_amount;
$originalIds = $invoice->items->pluck('id')->toArray();

// Simulate an update: change qty of first item
$items = $invoice->items->map(fn($i) => [
    'id'         => $i->id,
    'description'=> $i->description,
    'quantity'   => $i->quantity + 1,
    'unit_price' => $i->unit_price,
])->toArray();

app(InvoiceRepository::class)->updateWithItems($invoice, [], $items);

$updated = $invoice->fresh(['items']);
$newIds = $updated->items->pluck('id')->toArray();

echo "Original Total: " . $originalTotal . "\n";
echo "New Total: " . $updated->total_amount . "\n";
echo "IDs Stable: " . (count(array_diff($originalIds, $newIds)) === 0 ? "YES" : "NO") . "\n";
echo "Changed: " . ($originalTotal != $updated->total_amount ? "YES" : "NO") . "\n";
