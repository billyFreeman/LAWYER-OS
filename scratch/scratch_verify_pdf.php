<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use App\Models\Invoice;
use App\Services\InvoicePdfService;

// Bypass TenantScope for testing
app()->singleton('tenant_id', function() {
    return 1; 
});

$invoice = Invoice::withoutGlobalScopes()->with(['client', 'legalCase', 'items', 'tenant'])->first();

if (!$invoice) {
    echo "No invoice found in database.\n";
    exit(1);
}

try {
    $service = app(InvoicePdfService::class);
    $mpdf = $service->generate($invoice);
    $path = storage_path('app/test-invoice.pdf');
    $mpdf->Output($path, 'F');
    
    if (file_exists($path)) {
        echo "✅ PDF Generated successfully!\n";
        echo "Size: " . filesize($path) . " bytes\n";
        echo "Path: " . $path . "\n";
    } else {
        echo "❌ PDF file was not created.\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
