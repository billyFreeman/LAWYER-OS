<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class AIProcessingCompletedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Document $document) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'        => 'ai_processing_completed',
            'document_id' => $this->document->id,
            'case_id'     => $this->document->case_id,
            'name'        => $this->document->name,
            'message'     => "AI Analysis completed for document: {$this->document->name}.",
            'action_url'  => route('documents.workspace', ['locale' => app()->getLocale()]),
        ];
    }
}
