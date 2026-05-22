<?php

namespace App\Services\AI;

use App\Models\LegalCase;
use App\Models\CaseAISummary;
use Illuminate\Support\Facades\Log;

class CaseSummaryInvalidationService
{
    public function __construct(
        protected CaseAISummaryService $summaryService
    ) {}

    /**
     * Mark the current summary as stale.
     * This keeps it visible but flags it for the UI to show "Needs Refresh".
     */
    public function markAsStale(int $caseId): void
    {
        try {
            $case = LegalCase::find($caseId);
            if (!$case) {
                return;
            }

            $latestSummary = CaseAISummary::where('legal_case_id', $caseId)
                ->where('is_latest', true)
                ->first();

            if ($latestSummary && !$latestSummary->is_stale) {
                $latestSummary->update([
                    'is_stale' => true,
                    'status' => 'stale'
                ]);

                // Flush the cache so the UI immediately pulls the 'stale' status
                $this->summaryService->flushCache($case);
            }
        } catch (\Exception $e) {
            Log::error("Failed to invalidate case summary for case {$caseId}: " . $e->getMessage());
        }
    }
}
