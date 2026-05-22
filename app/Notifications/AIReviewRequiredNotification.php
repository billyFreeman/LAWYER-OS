<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class AIReviewRequiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Document $document, public string $reason) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'type'        => 'ai_review_required',
            'document_id' => $this->document->id,
            'case_id'     => $this->document->case_id,
            'name'        => $this->document->name,
            'reason'      => $this->reason,
            'message'     => "AI requires manual review for document: {$this->document->name} (Reason: {$this->reason}).",
            'action_url'  => route('documents.workspace', ['locale' => app()->getLocale()]),
        ];
    }
}
