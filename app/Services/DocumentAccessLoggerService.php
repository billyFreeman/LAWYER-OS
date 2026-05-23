<?php

namespace App\Services;

use App\Jobs\DocumentAccessLogJob;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentAccessLoggerService
{
    public function log(Document $document, string $action, ?\Illuminate\Auth\Models\User $user = null, ?Request $request = null): void
    {
        $tenantId = $document->tenant_id ?? null;
        $documentId = $document->id ?? null;
        $userId = $user->id ?? auth()->id();
        $ip = $request?->ip() ?? request()->ip();
        $ua = $request?->header('User-Agent') ?? request()->header('User-Agent');

        // Queue the log write so it doesn't block requests
        DocumentAccessLogJob::dispatch($tenantId, $documentId, $userId, $action, $ip, $ua);
    }
}
