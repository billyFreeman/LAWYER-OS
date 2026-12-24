<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = app();
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Storage;
$doc = \App\Models\Document::withoutGlobalScopes()->where('id', 19)->first();
if ($doc) {
    echo "Exists: " . (Storage::disk($doc->disk)->exists($doc->file_path) ? 'Yes' : 'No') . "\n";
    try {
        echo "Size: " . Storage::disk($doc->disk)->size($doc->file_path) . "\n";
    } catch (\Exception $e) {
        echo "Size Error: " . $e->getMessage() . "\n";
    }
}
