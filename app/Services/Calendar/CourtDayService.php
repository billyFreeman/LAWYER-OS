<?php

namespace App\Services\Calendar;

use App\Enums\HearingStatus;
use App\Models\Hearing;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class CourtDayService
{
    /**
     * Get today's complete litigation schedule for a tenant,
     * grouped by court/city for route optimization.
     */
    public function getTodaySchedule(?int $tenantId): array
    {
        if (!$tenantId) {
            return [
                'date'          => today()->translatedFormat('l, j F Y'),
                'total_hearings' => 0,
                'cities'        => [],
                'conflicts'     => [],
                'summary'       => [],
            ];
        }

        $hearings = Hearing::where('tenant_id', $tenantId)
            ->whereDate('hearing_date', today())
            ->whereNotIn('status', [HearingStatus::Canceled->value])
            ->with(['court', 'legalCase.client', 'assignedLawyer'])
            ->orderBy('hearing_date')
            ->get();

        $grouped = $hearings->groupBy(fn ($h) => $h->court?->city ?? __('calendar.court_day.unknown_city'));

        $schedule = [];

        foreach ($grouped as $city => $cityHearings) {
            $schedule[] = [
                'city'        => $city,
                'court_name'  => $cityHearings->first()->court?->name ?? __('calendar.court_day.unknown_court'),
                'hearings'    => $cityHearings->map(fn ($h) => [
                    'id'             => $h->id,
                    'uuid'           => $h->uuid,
                    'time'           => $h->hearing_date->format('H:i'),
                    'title'          => $h->title ?? $h->hearing_type?->label(),
                    'case_title'     => $h->legalCase?->title,
                    'case_ref'       => $h->legalCase?->reference_number,
                    'client_name'    => $h->legalCase?->client?->name,
                    'courtroom'      => $h->courtroom,
                    'judge'          => $h->judge_name,
                    'lawyer'         => $h->assignedLawyer?->name,
                    'status'         => $h->status?->value,
                    'is_urgent'      => $h->hearing_date->diffInHours(now(), false) >= -2,
                    'checklist'      => $this->getProceduralChecklist($h),
                ]),
                'hearing_count' => $cityHearings->count(),
                'urgent_count'  => $cityHearings->filter(
                    fn ($h) => $h->hearing_date->diffInHours(now(), false) >= -2
                )->count(),
            ];
        }

        return [
            'date'          => today()->translatedFormat('l, j F Y'),
            'total_hearings' => $hearings->count(),
            'cities'        => $schedule,
            'conflicts'     => $this->detectConflicts($tenantId, today()),
            'summary'       => $this->generateDaySummary($hearings),
        ];
    }

    /**
     * Detect scheduling conflicts (same-time hearings for same lawyer).
     */
    public function detectConflicts(?int $tenantId, Carbon $date): array
    {
        if (!$tenantId) return [];

        $hearings = Hearing::where('tenant_id', $tenantId)
            ->whereDate('hearing_date', $date)
            ->whereNotIn('status', [HearingStatus::Canceled->value])
            ->with(['court', 'legalCase', 'assignedLawyer'])
            ->orderBy('assigned_to')
            ->orderBy('hearing_date')
            ->get();

        $conflicts = [];

        // Group by assigned lawyer
        $byLawyer = $hearings->groupBy('assigned_to');

        foreach ($byLawyer as $lawyerId => $lawyerHearings) {
            if ($lawyerHearings->count() <= 1) continue;

            // Check for time overlaps (within 30 min of each other)
            $sorted = $lawyerHearings->sortBy('hearing_date');
            $arr = $sorted->values();

            for ($i = 0; $i < count($arr) - 1; $i++) {
                $current = $arr[$i];
                $next    = $arr[$i + 1];

                $diffMinutes = abs($current->hearing_date->diffInMinutes($next->hearing_date));

                if ($diffMinutes < 30) {
                    $conflicts[] = [
                        'lawyer'     => $current->assignedLawyer?->name ?? __('calendar.court_day.unknown_lawyer'),
                        'hearing_1'  => [
                            'id'   => $current->id,
                            'time' => $current->hearing_date->format('H:i'),
                            'case' => $current->legalCase?->title,
                            'court' => $current->court?->name,
                        ],
                        'hearing_2'  => [
                            'id'   => $next->id,
                            'time' => $next->hearing_date->format('H:i'),
                            'case' => $next->legalCase?->title,
                            'court' => $next->court?->name,
                        ],
                        'diff_minutes' => $diffMinutes,
                    ];
                }
            }
        }

        return $conflicts;
    }

    /**
     * Generate a procedural checklist for a hearing.
     */
    public function getProceduralChecklist(Hearing $hearing): array
    {
        $checklist = [
            ['label' => __('calendar.checklist.case_file'),       'done' => (bool) $hearing->legalCase],
            ['label' => __('calendar.checklist.client_docs'),     'done' => false],
            ['label' => __('calendar.checklist.court_fees'),      'done' => false],
            ['label' => __('calendar.checklist.procedural_notes'),'done' => !empty($hearing->procedural_notes)],
            ['label' => __('calendar.checklist.judge_known'),     'done' => !empty($hearing->judge_name)],
            ['label' => __('calendar.checklist.courtroom_known'), 'done' => !empty($hearing->courtroom)],
        ];

        // If judgment — add appeal checklist
        if ($hearing->outcome_type?->value === 'judgment_issued') {
            $checklist[] = ['label' => __('calendar.checklist.appeal_deadline'), 'done' => false];
        }

        return $checklist;
    }

    /**
     * Get urgent upcoming hearings (next 48 hours).
     */
    public function getUrgentHearings(?int $tenantId): Collection
    {
        if (!$tenantId) return collect();

        return Hearing::where('tenant_id', $tenantId)
            ->where('status', HearingStatus::Scheduled)
            ->where('hearing_date', '>=', now())
            ->where('hearing_date', '<=', now()->addHours(48))
            ->with(['court', 'legalCase.client', 'assignedLawyer'])
            ->orderBy('hearing_date')
            ->get();
    }

    // ─────────────────────────────────────────────
    // Internal Helpers
    // ─────────────────────────────────────────────

    protected function generateDaySummary(Collection $hearings): array
    {
        return [
            'scheduled'        => $hearings->where('status', HearingStatus::Scheduled->value)->count(),
            'completed'        => $hearings->where('status', HearingStatus::Completed->value)->count(),
            'postponed'        => $hearings->where('status', HearingStatus::Postponed->value)->count(),
            'total_cases'      => $hearings->pluck('case_id')->unique()->count(),
            'lawyers_involved' => $hearings->pluck('assigned_to')->filter()->unique()->count(),
        ];
    }
}
