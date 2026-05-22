<?php

namespace App\Listeners\AI;

use App\Events\AI\AIDeadlineExtracted;
use App\Models\Hearing;
use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CreateProceduralTasksListener
{

    /**
     * Handle the event.
     */
    public function handle(AIDeadlineExtracted $event): void
    {
        Log::info("CreateProceduralTasksListener processing extracted deadline event for Case ID: {$event->caseId}");

        $details = $event->deadlineDetails;
        $tenantId = $event->tenantId;
        $caseId = $event->caseId;

        // 1. Create a follow-up hearing if next_hearing_date is set and create_hearing is requested
        if (!empty($details['next_hearing_date']) && !empty($details['create_hearing'])) {
            try {
                $hearingDate = Carbon::parse($details['next_hearing_date']);
                
                $hearing = new Hearing();
                $hearing->tenant_id = $tenantId;
                $hearing->case_id = $caseId;
                $hearing->hearing_date = $hearingDate;
                $hearing->title = __('hearings.ai_auto_scheduled_title', [], 'en'); // Fallback to safe english or general key
                $hearing->hearing_type = \App\Enums\HearingType::Pleading;
                $hearing->status = \App\Enums\HearingStatus::Scheduled;
                $hearing->procedural_notes = $details['summary'] ?? 'Automatically scheduled via AI review.';
                $hearing->save();

                Log::info("Hearing ID: {$hearing->id} created successfully for case: {$caseId}");
            } catch (\Exception $e) {
                Log::warning("Failed to parse or create next_hearing_date '{$details['next_hearing_date']}' for Case ID {$caseId}: " . $e->getMessage());
            }
        }

        // 2. Create an urgent deadline task if appeal_deadline is set and create_appeal_task is requested
        if (!empty($details['appeal_deadline']) && !empty($details['create_appeal_task'])) {
            try {
                $dueDate = Carbon::parse($details['appeal_deadline']);

                $task = new Task();
                $task->tenant_id = $tenantId;
                $task->case_id = $caseId;
                $task->title = __('tasks.ai_auto_scheduled_title', [], 'en');
                $task->description = $details['summary'] ?? 'Urgent appeal deadline extracted via AI analysis.';
                $task->due_date = $dueDate;
                $task->priority = 'high';
                $task->status = 'pending';
                $task->save();

                Log::info("Task ID: {$task->id} deadline created successfully for case: {$caseId}");
            } catch (\Exception $e) {
                Log::warning("Failed to parse or create appeal_deadline '{$details['appeal_deadline']}' for Case ID {$caseId}: " . $e->getMessage());
            }
        }
    }
}
