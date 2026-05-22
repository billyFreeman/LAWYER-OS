<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = app();
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$docs = \App\Models\Document::withoutGlobalScopes()->get();
foreach ($docs as $doc) {
    echo $doc->id . ' - path: ' . $doc->file_path . ' - disk: ' . $doc->disk . ' - is_generated: ' . $doc->is_generated . PHP_EOL;
}
