<?php

namespace App\Events\AI;

use App\Models\Document;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AIFailed
{
    use Dispatchable, SerializesModels;

    public int $tenantId;
    public Document $document;
    public string $errorMessage;

    public function __construct(int $tenantId, Document $document, string $errorMessage)
    {
        $this->tenantId = $tenantId;
        $this->document = $document;
        $this->errorMessage = $errorMessage;
    }
}
