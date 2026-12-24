<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = app();
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$doc = \App\Models\Document::withoutGlobalScopes()->where('id', 19)->first();
if ($doc) {
    echo json_encode(['path' => $doc->file_path, 'disk' => $doc->disk]);
}
