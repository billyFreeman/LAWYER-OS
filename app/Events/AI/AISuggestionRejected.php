<?php

namespace App\Events\AI;

use App\Models\Document;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AISuggestionRejected
{
    use Dispatchable, SerializesModels;

    public int $tenantId;
    public int $userId;
    public Document $document;
    public string $feature;
    public array $originalPayload;

    public function __construct(
        int $tenantId,
        int $userId,
        Document $document,
        string $feature,
        array $originalPayload
    ) {
        $this->tenantId = $tenantId;
        $this->userId = $userId;
        $this->document = $document;
        $this->feature = $feature;
        $this->originalPayload = $originalPayload;
    }
}
