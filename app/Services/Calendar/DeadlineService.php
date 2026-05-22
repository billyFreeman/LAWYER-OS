<?php

namespace App\Services\Calendar;

use App\Enums\CalendarEventPriority;
use App\Enums\CalendarEventType;
use App\Enums\HearingStatus;
use App\Models\CalendarEvent;
use App\Models\Hearing;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class DeadlineService
{
    public function __construct(
        protected CalendarEventService $calendarService
    ) {}

    /**
     * Appeal deadline: 30 days after judgment issued (Moroccan procedure).
     */
    public function generateAppealDeadline(Hearing $hearing): CalendarEvent
    {
        $deadline = $hearing->hearing_date->copy()->addDays(30);

        return $this->createDeadlineEvent($hearing, [
            'title'       => __('calendar.deadlines.appeal', ['case' => $hearing->legalCase?->title]),
            'description' => __('calendar.deadlines.appeal_desc'),
            'start_at'    => $deadline,
            'priority'    => CalendarEventPriority::Urgent->value,
            'metadata'    => [
                'deadline_type'    => 'appeal',
                'hearing_id'       => $hearing->id,
                'judgment_date'    => $hearing->hearing_date->toDateString(),
                'moroccan_article' => 'Article 134 CPC',
                'ai_signals'       => $this->defaultAiSignals(),
            ],
        ]);
    }

    /**
     * Execution deadline: 10 days after judgment becomes final.
     */
    public function generateExecutionDeadline(Hearing $hearing): CalendarEvent
    {
        $deadline = $hearing->hearing_date->copy()->addDays(10);

        return $this->createDeadlineEvent($hearing, [
            'title'       => __('calendar.deadlines.execution', ['case' => $hearing->legalCase?->title]),
            'description' => __('calendar.deadlines.execution_desc'),
            'start_at'    => $deadline,
            'priority'    => CalendarEventPriority::High->value,
            'metadata'    => [
                'deadline_type' => 'execution',
                'hearing_id'    => $hearing->id,
                'ai_signals'    => $this->defaultAiSignals(),
            ],
        ]);
    }

    /**
     * Procedural filing deadline: configurable days from hearing.
     */
    public function generateFilingDeadline(Hearing $hearing, string $type, int $days = 15): CalendarEvent
    {
        $deadline = $hearing->hearing_date->copy()->addDays($days);

        return $this->createDeadlineEvent($hearing, [
            'title'       => __('calendar.deadlines.filing', ['type' => $type]),
            'description' => __('calendar.deadlines.filing_desc', ['days' => $days]),
            'start_at'    => $deadline,
            'priority'    => CalendarEventPriority::High->value,
            'metadata'    => [
                'deadline_type' => 'filing',
                'filing_type'   => $type,
                'days_from'     => $days,
                'hearing_id'    => $hearing->id,
                'ai_signals'    => $this->defaultAiSignals(),
            ],
        ]);
    }

    /**
     * Expertise deadline: 30 days for expert report submission.
     */
    public function generateExpertiseDeadline(Hearing $hearing): CalendarEvent
    {
        $deadline = $hearing->hearing_date->copy()->addDays(30);

        return $this->createDeadlineEvent($hearing, [
            'title'       => __('calendar.deadlines.expertise', ['case' => $hearing->legalCase?->title]),
            'description' => __('calendar.deadlines.expertise_desc'),
            'start_at'    => $deadline,
            'priority'    => CalendarEventPriority::High->value,
            'metadata'    => [
                'deadline_type' => 'expertise',
                'hearing_id'    => $hearing->id,
                'ai_signals'    => $this->defaultAiSignals(),
            ],
        ]);
    }

    /**
     * Judgment notification deadline: 8 days to notify (Moroccan procedure).
     */
    public function generateJudgmentNotificationDeadline(Hearing $hearing): CalendarEvent
    {
        $deadline = $hearing->hearing_date->copy()->addDays(8);

        return $this->createDeadlineEvent($hearing, [
            'title'       => __('calendar.deadlines.judgment_notification', ['case' => $hearing->legalCase?->title]),
            'description' => __('calendar.deadlines.judgment_notification_desc'),
            'start_at'    => $deadline,
            'priority'    => CalendarEventPriority::Urgent->value,
            'metadata'    => [
                'deadline_type'    => 'judgment_notification',
                'hearing_id'       => $hearing->id,
                'moroccan_article' => 'Article 138 CPC',
                'ai_signals'       => $this->defaultAiSignals(),
            ],
        ]);
    }

    // ─────────────────────────────────────────────
    // Internal
    // ─────────────────────────────────────────────

    protected function createDeadlineEvent(Hearing $hearing, array $attrs): CalendarEvent
    {
        $key = $attrs['metadata']['deadline_type'] ?? 'deadline';

        return CalendarEvent::withoutGlobalScopes()->updateOrCreate(
            [
                'source_type' => CalendarEventType::Deadline->value,
                'source_id'   => $hearing->id,
                'status'      => $key,
            ],
            array_merge([
                'uuid'        => (string) Str::uuid(),
                'tenant_id'   => $hearing->tenant_id,
                'source_type' => CalendarEventType::Deadline->value,
                'source_id'   => $hearing->id,
                'case_id'     => $hearing->case_id,
                'assigned_to' => $hearing->assigned_to,
                'all_day'     => true,
                'color'       => CalendarEventType::Deadline->color(),
                'icon'        => CalendarEventType::Deadline->icon(),
            ], $attrs)
        );
    }

    protected function defaultAiSignals(): array
    {
        return [
            'conflict_risk'      => null,
            'delay_pattern'      => null,
            'outcome_prediction' => null,
            'missing_action'     => null,
        ];
    }
}
