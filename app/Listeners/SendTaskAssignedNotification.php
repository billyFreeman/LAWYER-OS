<?php

namespace App\Listeners;

use App\Events\TaskAssigned;
use App\Notifications\TaskAssignedNotification;

class SendTaskAssignedNotification
{
    public function handle(TaskAssigned $event): void
    {
        $task = $event->task;

        $task->loadMissing('assignee', 'assigner');

        if (!$task->assignee || $task->assignee->tenant_id !== $task->tenant_id) {
            return;
        }

        if ($task->assigned_to === $task->assigned_by) {
            return;
        }

        $task->assignee->notify(new TaskAssignedNotification($task));
    }
}
