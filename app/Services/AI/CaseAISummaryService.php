<?php

namespace App\Services\AI;

use App\Models\LegalCase;
use App\Models\CaseAISummary;
use App\Jobs\GenerateCaseSummaryJob;
use Illuminate\Support\Facades\Cache;

class CaseAISummaryService
{
    /**
     * Get the latest summary either from Redis Hot Cache or DB.
     */
    public function getLatestSummary(LegalCase $case): ?CaseAISummary
    {
        $tenantId = $case->tenant_id;
        $cacheKey = "case_summary:{$tenantId}:{$case->id}";
        $cacheTags = ['case_summary', "tenant:{$tenantId}"];

        // If Redis doesn't support tags (e.g. file cache in local), it will fall back correctly if handled,
        // but Laravel Cache::tags() throws an error on non-tagged stores like 'file'.
        // So we will safely check if tags are supported or use standard keys.
        $store = Cache::getStore();
        if ($store instanceof \Illuminate\Cache\TaggableStore) {
            return Cache::tags($cacheTags)->remember($cacheKey, now()->addDays(7), function () use ($case) {
                return $this->getLatestFromDB($case);
            });
        }

        // Fallback for non-tagged cache stores
        return Cache::remember($cacheKey, now()->addDays(7), function () use ($case) {
            return $this->getLatestFromDB($case);
        });
    }

    protected function getLatestFromDB(LegalCase $case): ?CaseAISummary
    {
        return CaseAISummary::where('legal_case_id', $case->id)
            ->where('is_latest', true)
            ->first();
    }

    /**
     * Check if there is an active generation job for this case.
     */
    public function getActiveGeneration(LegalCase $case): ?CaseAISummary
    {
        return CaseAISummary::where('legal_case_id', $case->id)
            ->whereIn('status', ['pending', 'processing'])
            ->first();
    }

    /**
     * Generate deterministic source hash for cache busting.
     */
    public function generateSourceHash(LegalCase $case): string
    {
        $case->loadMissing(['documents', 'hearings', 'tasks', 'claims']);

        $caseDate = $case->updated_at?->timestamp ?? 0;
        $docsDate = $case->documents->max('updated_at')?->timestamp ?? 0;
        $hearingsDate = $case->hearings->max('updated_at')?->timestamp ?? 0;
        $tasksDate = $case->tasks->max('updated_at')?->timestamp ?? 0;
        $claimsDate = $case->claims->max('updated_at')?->timestamp ?? 0;
        
        return sha1("{$caseDate}_{$docsDate}_{$hearingsDate}_{$tasksDate}_{$claimsDate}");
    }

    /**
     * Dispatch the job to generate a new AI summary.
     */
    public function generateSummary(LegalCase $case, int $userId): void
    {
        $hash = $this->generateSourceHash($case);

        // Pre-emptively create a 'pending' state DB record if not exists
        $existingPending = CaseAISummary::where('legal_case_id', $case->id)
            ->whereIn('status', ['pending', 'processing'])
            ->first();

        if (!$existingPending) {
            $latestVersion = CaseAISummary::where('legal_case_id', $case->id)->max('version') ?? 0;
            
            $summary = CaseAISummary::create([
                'tenant_id' => $case->tenant_id,
                'legal_case_id' => $case->id,
                'generated_by' => $userId,
                'status' => 'pending',
                'source_hash' => $hash,
                'version' => $latestVersion + 1,
            ]);

            // Flush the cache so the UI sees the pending status (it will not be is_latest=true yet, 
            // but the UI logic can query for pending specifically or we update is_latest logic)
            // Wait, if it's pending, should it be is_latest? If we make it is_latest, it overrides the old summary!
            // The CTO explicitly said "DO NOT REMOVE OLD SUMMARY... keep latest summary visible... while regeneration happens asynchronously".
            // So we DO NOT set is_latest=true on the pending record yet!
            // We dispatch the job, the job will set it to is_latest=true when completed!

            GenerateCaseSummaryJob::dispatch($case->id, $userId, $hash, $summary->id);
        }
    }

    /**
     * Flush Redis cache for a specific case.
     */
    public function flushCache(LegalCase $case): void
    {
        $tenantId = $case->tenant_id;
        $cacheKey = "case_summary:{$tenantId}:{$case->id}";
        
        $store = Cache::getStore();
        if ($store instanceof \Illuminate\Cache\TaggableStore) {
            Cache::tags(['case_summary', "tenant:{$tenantId}"])->forget($cacheKey);
        } else {
            Cache::forget($cacheKey);
        }
    }
}
