<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Document;
use Illuminate\Notifications\Messages\BroadcastMessage;

class AIExtractionNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Document $document;
    public string $status;
    public ?string $message;

    /**
     * Create a new notification instance.
     */
    public function __construct(Document $document, string $status, ?string $message = null)
    {
        $this->document = $document;
        $this->status = $status;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $title = match($this->status) {
            'completed' => 'اكتمل تحليل المستند',
            'requires_review' => 'مستند يتطلب مراجعتك',
            'failed' => 'فشل في تحليل المستند',
            default => 'تحديث من الذكاء الاصطناعي'
        };

        return [
            'type' => 'ai_extraction',
            'title' => $title,
            'document_id' => $this->document->id,
            'document_name' => $this->document->name,
            'message' => $this->message,
            'icon' => 'auto_awesome',
            'url' => route('documents.ai.activity', ['locale' => app()->getLocale()])
        ];
    }

    /**
     * Get the broadcastable representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage([
            'data' => $this->toArray($notifiable)
        ]);
    }
}
