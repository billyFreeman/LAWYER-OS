<?php

namespace App\Jobs;

use App\Models\DocumentAccessLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DocumentAccessLogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int|null $tenantId;
    public int|null $documentId;
    public int|null $userId;
    public string $action;
    public ?string $ip;
    public ?string $ua;

    public function __construct($tenantId, $documentId, $userId, string $action, ?string $ip, ?string $ua)
    {
        $this->tenantId = $tenantId;
        $this->documentId = $documentId;
        $this->userId = $userId;
        $this->action = $action;
        $this->ip = $ip;
        $this->ua = $ua;
    }

    public function handle(): void
    {
        DocumentAccessLog::create([
            'tenant_id' => $this->tenantId,
            'document_id' => $this->documentId,
            'user_id' => $this->userId,
            'action' => $this->action,
            'ip_address' => $this->ip,
            'user_agent' => $this->ua,
        ]);
    }
}
