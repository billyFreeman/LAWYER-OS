<?php

namespace App\Services\AI\Deadlines;

use App\Models\LegalCase;
use App\Services\Calendar\CalendarEventService;
use App\Services\CaseEventService;
use App\Services\TaskService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DeadlineExtractionService
{
    protected CalendarEventService $calendarService;
    protected CaseEventService $caseEventService;

    public function __construct(CalendarEventService $calendarService, CaseEventService $caseEventService)
    {
        $this->calendarService = $calendarService;
        $this->caseEventService = $caseEventService;
    }

    /**
     * Extracts and synchronizes judgment deadlines, scheduling tasks and logging CaseEvents.
     */
    public function syncDeadlines(LegalCase $case, array $suggestions): void
    {
        Log::info("DeadlineExtractionService synchronizing deadlines for Case ID: {$case->id}");

        $tenantId = $case->tenant_id;
        $userId = auth()->id();

        // 1. Appeal Deadline
        if (!empty($suggestions['appeal_deadline'])) {
            try {
                $appealDate = Carbon::parse($suggestions['appeal_deadline']);

                // A. Create Task — routed through TaskService (single source of truth)
                // TaskService enforces priority normalization, tenant isolation and auditing.
                $task = app(TaskService::class)->create([
                    'case_id'     => $case->id,
                    'title'       => '🤖 أجل الاستئناف المجدول تلقائياً',
                    'description' => 'هذا الموعد تم استخراجه تلقائياً بواسطة الذكاء الاصطناعي بناءً على الحكم رقم ' . ($suggestions['judgment_number'] ?? ''),
                    'due_date'    => $appealDate,
                    'priority'    => 'high', // was 'urgent' — now domain-valid
                    'status'      => 'pending',
                ]);

                // B. Sync to Calendar
                $this->calendarService->syncTask($task);

                // C. Log CaseEvent
                $this->caseEventService->createEvent($case, [
                    'type' => 'procedural',
                    'title' => "🤖 AI generated appeal deadline",
                    'description' => "تم تحديد أجل الطعن بالاستئناف تلقائياً وتاريخ الاستحقاق هو: " . $appealDate->toDateString(),
                    'event_date' => Carbon::now()
                ]);

            } catch (\Exception $e) {
                Log::warning("Failed to parse or schedule appeal_deadline: " . $e->getMessage());
            }
        }

        // 2. Execution Deadline
        if (!empty($suggestions['execution_deadline'])) {
            try {
                $execDate = Carbon::parse($suggestions['execution_deadline']);

                // A. Create Task — routed through TaskService (single source of truth)
                $task = app(TaskService::class)->create([
                    'case_id'     => $case->id,
                    'title'       => '🤖 أجل التنفيذ المجدول تلقائياً',
                    'description' => 'هذا الموعد تم استخراجه تلقائياً بواسطة الذكاء الاصطناعي لبدء إجراءات التنفيذ الجبري للحكم رقم ' . ($suggestions['judgment_number'] ?? ''),
                    'due_date'    => $execDate,
                    'priority'    => 'high',
                    'status'      => 'pending',
                ]);

                // B. Sync to Calendar
                $this->calendarService->syncTask($task);

                // C. Log CaseEvent
                $this->caseEventService->createEvent($case, [
                    'type' => 'procedural',
                    'title' => "🤖 AI generated execution deadline",
                    'description' => "تم تحديد أجل البدء في التنفيذ تلقائياً وتاريخ الاستحقاق هو: " . $execDate->toDateString(),
                    'event_date' => Carbon::now()
                ]);

            } catch (\Exception $e) {
                Log::warning("Failed to parse or schedule execution_deadline: " . $e->getMessage());
            }
        }

        // 3. Log extracted judgment summary timeline entry
        if (!empty($suggestions['summary'])) {
            try {
                $this->caseEventService->createEvent($case, [
                    'type' => 'milestone',
                    'title' => "🤖 AI extracted judgment summary",
                    'description' => $suggestions['summary'],
                    'event_date' => Carbon::now()
                ]);
            } catch (\Exception $e) {
                Log::warning("Failed to log judgment summary timeline event: " . $e->getMessage());
            }
        }
    }
}
