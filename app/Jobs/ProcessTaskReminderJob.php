<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessTaskReminderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function handle(): void
    {
        // Double check it hasn't been reminded and is still assigned
        if ($this->task->reminded_at === null && $this->task->assigned_to) {
            
            $this->task->assignee->notify(new TaskReminderNotification($this->task));
            
            // Mark as reminded
            $this->task->update(['reminded_at' => now()]);
        }
    }
}
