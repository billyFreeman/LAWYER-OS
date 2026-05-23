<?php

return [
    // MIME type whitelist for uploads.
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

    // Optional MIME map keyed by extension.
    'allowed_extensions' => [
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'txt'  => 'text/plain',
        'json' => 'application/json',
    ],

    // Disallowed extensions that may contain executable code.
    'blocked_extensions' => [
        'php', 'php3', 'php4', 'php5', 'phtml',
        'pl', 'py', 'rb', 'sh', 'bash', 'exe',
        'dll', 'bin', 'com', 'cmd', 'jar', 'js',
        'jsp', 'asp', 'aspx', 'csh', 'cgi', 'ps1',
        'vbs', 'msi', 'bat', 'scr', 'htaccess',
    ],

    // Disallowed mime patterns for additional screening.
    'forbidden_mime_patterns' => [
        'application/x-php',
        'text/x-php',
        'application/x-msdownload',
        'application/x-sh',
        'application/javascript',
    ],

    // Max upload size in kilobytes.
    'max_size_kb' => env('UPLOAD_MAX_SIZE_KB', 51200),
];
