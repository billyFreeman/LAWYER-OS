<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = app();
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Document;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Config;

$docs = Document::withoutGlobalScopes()
    ->where(function($q) {
        $q->where('file_path', '')
          ->orWhereNull('file_path');
    })->get();

$disk = Config::get('legal.documents_disk', 'local');

foreach ($docs as $doc) {
    if (isset($doc->generation_metadata['content'])) {
        $content = $doc->generation_metadata['content'];
        $tenantId = $doc->tenant_id;
        $caseId = $doc->case_id ?? 'general';
        $filename = Str::slug($doc->name) . '_' . time() . '.txt';
        $storagePath = (app(\App\Services\Upload\UploadService::class))->storeRaw($content, 'documents', 'txt', $tenantId);

        $doc->file_path = $storagePath;
        $doc->disk = app(\App\Services\Storage\StorageResolverService::class)->resolve('documents');
        $doc->mime_type = 'text/plain';
        $doc->size = strlen($content);
        $doc->save();
        echo "Fixed doc ID: {$doc->id} with new path: {$storagePath}\n";
    } else {
        echo "Doc ID {$doc->id} has no content in metadata, cannot fix.\n";
        // Just set a dummy path so it doesn't crash on empty string
        $doc->file_path = 'missing/file_' . $doc->id;
        $doc->save();
    }
}
echo "Done.\n";
