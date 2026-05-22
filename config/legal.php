<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Document Storage Disk
    |--------------------------------------------------------------------------
    |
    | This configuration defines which filesystem disk should be used for
    | storing generated legal documents and templates.
    | Compatible with 'local', 's3', 'r2', etc.
    |
    */
    'documents_disk' => env('LEGAL_DOCUMENTS_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | PDF Generation Settings
    |--------------------------------------------------------------------------
    */
    'pdf_font_family' => 'Amiri', // Default serif font for legal docs
];
