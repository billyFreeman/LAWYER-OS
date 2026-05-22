<?php

namespace App\Notifications;

use App\Models\Task;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class TaskAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $tries = 3;
    public $backoff = 10;

    const TYPE = 'task_assigned';

    public $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => self::TYPE,
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'priority' => $this->task->priority,
            'status' => $this->task->status,
            'tenant_id' => $this->task->tenant_id,
            'url' => route('tasks.show', [
                'locale' => app()->getLocale(),
                'task' => $this->task->id
            ]),
        ];
    }

    public function failed(Exception $exception)
    {
        \Illuminate\Support\Facades\Log::error('Notification failed', [
            'error' => $exception->getMessage(),
            'task_id' => $this->task->id ?? null,
            'user_id' => $this->notifiable->id ?? null,
            'type' => static::class,
        ]);
    }
}
