<?php

namespace App\Listeners\AI;

use App\Events\AI\AISuggestionApproved;
use App\Services\Search\Contracts\SearchEngineInterface;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SyncSearchIndexListener implements ShouldQueue
{
    public string $queue = 'ai';

    public function __construct(protected SearchEngineInterface $searchEngine)
    {
    }

    /**
     * Handle the event.
     */
    public function handle(AISuggestionApproved $event): void
    {
        Log::info("SyncSearchIndexListener updating search indexes for document ID: {$event->document->id}");

        // Re-index the document via the search abstraction layer
        $this->searchEngine->index($event->document);

        // Also re-index the parent legal case to incorporate any updated client references or details
        if ($event->document->case) {
            $this->searchEngine->index($event->document->case);
        }

        Log::info("SyncSearchIndexListener completed search index synchronization.");
    }
}
