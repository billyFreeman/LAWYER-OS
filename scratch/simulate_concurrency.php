<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Services\InvoiceService;
use Illuminate\Support\Collection;

app()->instance('tenant_id', 1);

$results = [];
$service = app(InvoiceService::class);

$reflection = new ReflectionClass($service);
$method = $reflection->getMethod('generateInvoiceNumber');
$method->setAccessible(true);

for ($i = 0; $i < 3; $i++) {
    // Note: In a real simulation we would need to persist the record to see sequential growth.
    // Without persisting, the generator will read the same 'last' record.
    // However, the retry logic has a check: if (!Invoice::where('number', $number)->exists())
    // So if we don't save, it will always return the same number because it's 'free'.
    
    // To test the sequence, we'll manually create a dummy invoice with the returned number.
    $number = $method->invoke($service);
    $results[] = $number;
    
    \App\Models\Invoice::withoutGlobalScopes()->create([
        'tenant_id' => 1,
        'client_id' => 1,
        'number' => $number,
        'issue_date' => now(),
        'due_date' => now()->addDays(30),
    ]);
}

$allUnique = count($results) === count(array_unique($results));
$allValid = collect($results)->every(fn($n) => str_starts_with($n, 'INV-'));

echo "Generated: " . implode(', ', $results) . "\n";
echo "All Unique: " . ($allUnique ? "YES" : "NO") . "\n";
echo "All Valid: " . ($allValid ? "YES" : "NO") . "\n";
