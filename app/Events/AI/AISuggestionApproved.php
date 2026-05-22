<?php

namespace App\Events\AI;

use App\Models\Document;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AISuggestionApproved
{
    use Dispatchable, SerializesModels;

    public int $tenantId;
    public int $userId;
    public Document $document;
    public string $feature;
    public array $originalPayload;
    public array $approvedPayload;
    public ?array $confidenceData;

    public function __construct(
        int $tenantId,
        int $userId,
        Document $document,
        string $feature,
        array $originalPayload,
        array $approvedPayload,
        ?array $confidenceData = null
    ) {
        $this->tenantId = $tenantId;
        $this->userId = $userId;
        $this->document = $document;
        $this->feature = $feature;
        $this->originalPayload = $originalPayload;
        $this->approvedPayload = $approvedPayload;
        $this->confidenceData = $confidenceData;
    }
}
