<?php

return [
    // Allowed MIME types (can be extended per category)
    'allowed_mimes' => [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
        'application/json',
    ],

    // Disallowed extensions/mimetypes for extra safety
    'forbidden_mime_patterns' => [
        'application/x-php',
        'text/x-php',
        'application/x-msdownload',
        'application/x-sh',
        'application/javascript',
    ],

    // Max upload size in kilobytes default (e.g., 51200 = 50MB)
    'max_size_kb' => env('UPLOAD_MAX_SIZE_KB', 51200),
];
