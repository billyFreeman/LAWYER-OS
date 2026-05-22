<?php

namespace App\Services\Hearings;

use App\Enums\HearingOutcomeType;
use App\Enums\HearingStatus;
use App\Events\HearingScheduled;
use App\Models\CaseEvent;
use App\Models\Hearing;
use App\Repositories\HearingRepository;
use App\Services\Calendar\CalendarEventService;
use App\Services\Calendar\DeadlineService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HearingService
{
    public function __construct(
        public HearingRepository $repository,
        protected CalendarEventService $calendarService,
        protected DeadlineService $deadlineService,
    ) {}

    /**
     * Create a new hearing and notify.
     */
    public function create(array $data): Hearing
    {
        return DB::transaction(function () use ($data) {
            $hearing = Hearing::create(array_merge($data, [
                'uuid' => (string) Str::uuid(),
                'status' => $data['status'] ?? HearingStatus::Scheduled,
            ]));

            // Dispatch event for immediate notification
            event(new HearingScheduled($hearing));

            $this->logTimelineEvent($hearing, 'scheduled', [
                'action'       => 'Hearing Scheduled',
                'hearing_date' => $hearing->hearing_date->format('Y-m-d H:i'),
            ]);

            // 📅 Sync to unified calendar
            \App\Jobs\Calendar\SyncCalendarEventJob::dispatchAfterResponse('hearing', $hearing->id);

            return $hearing->load(['legalCase', 'assignedLawyer', 'court']);
        });
    }

    /**
     * Update hearing and re-notify if date changed.
     * Consolidates status transition logic.
     */
    public function update(Hearing $hearing, array $data): Hearing
    {
        return DB::transaction(function () use ($hearing, $data) {
            $oldDate   = $hearing->hearing_date;
            $oldStatus = $hearing->status;
            
            // 1. Update the hearing model with all provided data
            $hearing->update($data);
            $hearing = $hearing->fresh();

            // 2. Detect and handle Date Change
            if ($data['hearing_date'] ?? false) {
                $newDate = Carbon::parse($data['hearing_date']);
                if ($oldDate->format('Y-m-d H:i') !== $newDate->format('Y-m-d H:i')) {
                    event(new HearingScheduled($hearing));
                    
                    $this->logTimelineEvent($hearing, 'updated', [
                        'action'   => 'Hearing Rescheduled',
                        'old_date' => $oldDate->format('Y-m-d H:i'),
                        'new_date' => $newDate->format('Y-m-d H:i'),
                    ]);
                }
            }

            // 3. Detect and handle Status Transition
            $newStatus = $hearing->status;
            if ($oldStatus !== $newStatus) {
                $this->handleStatusTransition($hearing, $oldStatus, $newStatus, $data);
            }

            // 4. Sync to unified calendar
            \App\Jobs\Calendar\SyncCalendarEventJob::dispatchAfterResponse('hearing', $hearing->id);

            return $hearing->load(['legalCase', 'assignedLawyer', 'court']);
        });
    }

    /**
     * Handle specialized side effects when a hearing changes state.
     */
    protected function handleStatusTransition(Hearing $hearing, HearingStatus $oldStatus, HearingStatus $newStatus, array $data): void
    {
        switch ($newStatus) {
            case HearingStatus::Completed:
                $this->logTimelineEvent($hearing, 'completed', [
                    'action'  => 'Hearing Completed',
                    'outcome' => $hearing->outcome_type ? $hearing->outcome_type->label() : 'N/A',
                ]);

                // ⚖️ Auto-generate procedural deadlines
                if ($hearing->outcome_type === HearingOutcomeType::JudgmentIssued) {
                    $this->deadlineService->generateAppealDeadline($hearing);
                    $this->deadlineService->generateJudgmentNotificationDeadline($hearing);
                } elseif ($hearing->outcome_type === HearingOutcomeType::ExpertiseOrdered) {
                    $this->deadlineService->generateExpertiseDeadline($hearing);
                }
                break;

            case HearingStatus::Postponed:
                $this->logTimelineEvent($hearing, 'postponed', [
                    'action'   => 'Hearing Postponed',
                    'old_date' => $hearing->hearing_date->format('Y-m-d H:i'),
                    'new_date' => $hearing->next_hearing_date?->format('Y-m-d H:i') ?? 'TBD',
                    'reason'   => $hearing->postponement_reason,
                ]);
                break;

            case HearingStatus::Canceled:
                $this->logTimelineEvent($hearing, 'canceled', [
                    'action' => 'Hearing Canceled',
                    'reason' => $hearing->postponement_reason,
                ]);
                break;
        }
    }

    /**
     * Mark as completed with outcome. (Specialized wrapper)
     */
    public function markAsCompleted(Hearing $hearing, array $data): Hearing
    {
        return $this->update($hearing, array_merge($data, ['status' => HearingStatus::Completed]));
    }

    /**
     * Postpone hearing and log reason. (Specialized wrapper)
     */
    public function postpone(Hearing $hearing, string $newDate, ?string $reason = null): Hearing
    {
        return $this->update($hearing, [
            'status'              => HearingStatus::Postponed,
            'next_hearing_date'   => $newDate,
            'postponement_reason' => $reason,
        ]);
    }

    /**
     * Cancel hearing. (Specialized wrapper)
     */
    public function cancel(Hearing $hearing, ?string $reason = null): Hearing
    {
        return $this->update($hearing, [
            'status' => HearingStatus::Canceled,
            'postponement_reason' => $reason,
        ]);
    }

    /**
     * Delete hearing.
     */
    public function delete(Hearing $hearing): void
    {
        $hearing->delete();
    }

    /**
     * Log timeline event.
     */
    protected function logTimelineEvent(Hearing $hearing, string $actionType, array $metadata): void
    {
        CaseEvent::create([
            'tenant_id'    => $hearing->tenant_id,
            'case_id'      => $hearing->case_id,
            'type'         => 'hearing',
            'title'        => $metadata['action'],
            'description'  => $this->generateEventDescription($actionType, $metadata),
            'event_date'   => now(),
            'performed_by' => auth()->id() ?? $hearing->created_by,
            'metadata'     => array_merge($metadata, [
                'hearing_id'  => $hearing->id,
                'action_type' => $actionType,
            ]),
        ]);
    }

    protected function generateEventDescription(string $type, array $meta): string
    {
        return match($type) {
            'scheduled' => "New hearing scheduled for " . ($meta['hearing_date'] ?? 'unknown'),
            'updated'   => "Hearing rescheduled to " . ($meta['new_date'] ?? 'unknown'),
            'postponed' => "Hearing moved to " . ($meta['new_date'] ?? 'TBD') . ". Reason: " . ($meta['reason'] ?? 'None'),
            'completed' => "Hearing completed with outcome: " . ($meta['outcome'] ?? 'N/A'),
            'canceled'  => "Hearing canceled. " . ($meta['reason'] ?? ''),
            default     => "Hearing update recorded.",
        };
    }
}
