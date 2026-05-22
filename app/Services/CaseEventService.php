<?php

namespace App\Services;

use App\Models\CaseEvent;
use App\Models\LegalCase;
use Illuminate\Support\Facades\DB;

class CaseEventService extends BaseService
{
    /**
     * Create a new event and optionally attach documents.
     */
    public function createEvent(LegalCase $case, array $data, array $documentIds = []): CaseEvent
    {
        return DB::transaction(function () use ($case, $data, $documentIds) {
            $data['tenant_id'] = $case->tenant_id;
            $data['case_id'] = $case->id;
            $data['performed_by'] ??= auth()->id();

            $event = CaseEvent::create($data);

            if (!empty($documentIds)) {
                $case->documents()
                    ->whereIn('id', $documentIds)
                    ->update(['case_event_id' => $event->id]);
            }

            return $event;
        });
    }

    /**
     * Get the timeline for a case.
     */
    public function getTimeline(LegalCase $case)
    {
        return $case->events()
            ->with(['documents', 'performer'])
            ->latest('event_date')
            ->get();
    }
}
