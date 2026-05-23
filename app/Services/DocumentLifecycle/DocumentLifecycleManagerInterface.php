<?php

namespace App\Services\DocumentLifecycle;

use App\Models\Document;

interface DocumentLifecycleManagerInterface
{
    public function markUploaded(Document $document): void;

    public function markProcessing(Document $document): void;

    public function markCompleted(Document $document): void;

    public function markFailed(Document $document, ?string $reason = null): void;
}
