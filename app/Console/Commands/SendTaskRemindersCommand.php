<?php

namespace App\Console\Commands;

use App\Jobs\ProcessTaskReminderJob;
use App\Models\Task;
use Illuminate\Console\Command;

class SendTaskRemindersCommand extends Command
{
    protected $signature = 'tasks:send-reminders';

    protected $description = 'Dispatch reminders for tasks due within the next 24 hours';

    public function handle()
    {
        $targetDate = now()->addHours(24);

        $tasks = Task::query()
            ->whereNotNull('assigned_to')
            ->whereNull('last_reminded_at')
            ->whereIn('status', ['pending', 'in_progress'])
            ->where('due_date', '<=', $targetDate)
            ->where('due_date', '>=', now()) // Ensure we don't send for deeply past due tasks if missed
            ->get();

        foreach ($tasks as $task) {
            ProcessTaskReminderJob::dispatch($task);
        }

        $this->info('Dispatched reminders for ' . $tasks->count() . ' tasks.');
    }
}
