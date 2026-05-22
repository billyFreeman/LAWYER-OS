<?php

namespace App\Listeners;

use App\Events\TaskCompleted;
use App\Notifications\TaskCompletedNotification;

class SendTaskCompletedNotification
{
    public function handle(TaskCompleted $event): void
    {
        $task = $event->task;

        $task->loadMissing('assignee', 'assigner');

        if (!$task->assigner || $task->assigner->tenant_id !== $task->tenant_id) {
            return;
        }

        if ($task->assigned_to === $task->assigned_by) {
            return;
        }

        $task->assigner->notify(new TaskCompletedNotification($task));
    }
}
