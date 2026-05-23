<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Logical Storage Disk Mapping
    |--------------------------------------------------------------------------
    |
    | This configuration maps logical storage categories to actual filesystem
    | disks. Use the resolver service to keep path and disk logic abstracted.
    |
    */

    'disks' => [
        'vault' => env('VAULT_DISK', 'local'),
        'documents' => env('DOCUMENTS_DISK', 'local'),
        'private' => env('PRIVATE_DISK', 'local'),
        'ocr' => env('OCR_DISK', 'local'),
        'signatures' => env('SIGNATURES_DISK', 'local'),
    ],

    'paths' => [
        'vault' => 'vault',
        'documents' => 'documents',
        'private' => 'private',
        'ocr' => 'ocr',
        'signatures' => 'signatures',
    ],
];
