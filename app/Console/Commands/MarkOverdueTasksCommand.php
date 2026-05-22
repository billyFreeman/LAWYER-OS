<?php

namespace App\Console\Commands;

use App\Models\Task;
use Illuminate\Console\Command;

class MarkOverdueTasksCommand extends Command
{
    protected $signature = 'tasks:mark-overdue';

    protected $description = 'Mark pending or in_progress tasks as overdue if past due date';

    public function handle()
    {
        $tasks = Task::query()
            ->where('due_date', '<', now())
            ->whereNotIn('status', ['completed', 'overdue'])
            ->get();

        $count = 0;
        foreach ($tasks as $task) {
            $oldStatus = $task->status;
            $task->update(['status' => 'overdue']);
            
            // Log activity manually since it's bypassing the TaskService
            $task->activities()->create([
                'tenant_id' => $task->tenant_id,
                'user_id' => null, // System action
                'action' => 'status_changed',
                'properties' => [
                    'old' => ['status' => $oldStatus],
                    'new' => ['status' => 'overdue'],
                ],
            ]);

            $count++;
        }

        $this->info("Marked {$count} tasks as overdue.");
    }
}
