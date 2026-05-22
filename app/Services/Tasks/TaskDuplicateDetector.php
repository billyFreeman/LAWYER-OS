<?php

namespace App\Services\Tasks;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Detects whether a suggested AI task is a duplicate of an existing case task.
 *
 * Performance contract:
 *  - Existing tasks are loaded ONCE per detector instance (preloaded).
 *  - No DB queries occur during individual exists() checks.
 *  - Safe to call in Blade-level loops without N+1 risk.
 *
 * Duplicate match criteria (ALL must pass):
 *  1. same tenant_id + case_id (enforced by preload query)
 *  2. title similarity: exact normalized match OR levenshtein ≤ threshold
 *  3. due_date within ±1 day (only when both dates are provided)
 *  4. existing task status is NOT 'completed'
 */
final class TaskDuplicateDetector
{
    /** Levenshtein distance threshold for near-duplicate titles. */
    private const LEVENSHTEIN_THRESHOLD = 8;

    /** similar_text() percentage threshold for secondary match. */
    private const SIMILARITY_THRESHOLD = 72.0;

    /** @var Collection<int, Task> */
    private Collection $existingTasks;

    /**
     * Preload all non-completed tasks for a case.
     * Call once before entering any suggestion loop.
     */
    public function preload(int $tenantId, int $caseId): void
    {
        $this->existingTasks = Task::where('tenant_id', $tenantId)
            ->where('case_id', $caseId)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->get(['id', 'title', 'due_date']);
    }

    /**
     * Check whether a suggestion is a duplicate of any preloaded task.
     *
     * @return array{is_duplicate: bool, existing_task_id: int|null}
     */
    public function check(string $title, ?Carbon $dueDate): array
    {
        if (empty($this->existingTasks)) {
            return ['is_duplicate' => false, 'existing_task_id' => null];
        }

        $normalizedCandidate = $this->normalizeTitle($title);

        foreach ($this->existingTasks as $task) {
            $normalizedExisting = $this->normalizeTitle($task->title ?? '');

            // ── Primary match: exact normalized title ──
            if ($normalizedCandidate === $normalizedExisting) {
                if ($this->dueDateMatches($dueDate, $task->due_date)) {
                    return ['is_duplicate' => true, 'existing_task_id' => $task->id];
                }
            }

            // ── Secondary match: levenshtein distance ──
            $distance = levenshtein($normalizedCandidate, $normalizedExisting);
            if ($distance <= self::LEVENSHTEIN_THRESHOLD) {
                if ($this->dueDateMatches($dueDate, $task->due_date)) {
                    return ['is_duplicate' => true, 'existing_task_id' => $task->id];
                }
            }

            // ── Tertiary match: similar_text() percentage ──
            similar_text($normalizedCandidate, $normalizedExisting, $percent);
            if ($percent >= self::SIMILARITY_THRESHOLD) {
                if ($this->dueDateMatches($dueDate, $task->due_date)) {
                    return ['is_duplicate' => true, 'existing_task_id' => $task->id];
                }
            }
        }

        return ['is_duplicate' => false, 'existing_task_id' => null];
    }

    /**
     * Normalize a task title for duplicate comparison.
     *
     * - lowercase
     * - remove all punctuation and special characters
     * - collapse multiple spaces to single space
     * - trim
     */
    public function normalizeTitle(string $title): string
    {
        $title = mb_strtolower($title);
        // Remove Arabic/Latin punctuation, brackets, numbers
        $title = preg_replace('/[\p{P}\p{S}\d]+/u', ' ', $title);
        // Collapse multiple spaces
        $title = preg_replace('/\s+/', ' ', $title);
        return trim($title);
    }

    /**
     * Returns true if both dates are within a ±1 day window,
     * OR if either date is null (date-agnostic match).
     */
    private function dueDateMatches(?Carbon $candidate, mixed $existing): bool
    {
        if ($candidate === null || $existing === null) {
            return true; // No date constraint → match on title alone
        }

        $existingCarbon = $existing instanceof Carbon ? $existing : Carbon::parse($existing);

        return abs($candidate->diffInDays($existingCarbon)) <= 1;
    }
}
