<?php

namespace Tests\Unit\Tasks;

use App\Services\Tasks\TaskDuplicateDetector;
use PHPUnit\Framework\TestCase;
use Carbon\Carbon;

/**
 * Unit tests for TaskDuplicateDetector.
 *
 * Uses reflection to inject mock task data into the detector
 * without touching the database — pure unit tests.
 */
class TaskDuplicateDetectorTest extends TestCase
{
    private function makeDetectorWithTasks(array $tasks): TaskDuplicateDetector
    {
        $detector = new TaskDuplicateDetector();

        // Inject a mock Collection via reflection (avoids DB dependency)
        $collection = collect(array_map(function ($t) {
            $obj = new \stdClass();
            $obj->id       = $t['id'];
            $obj->title    = $t['title'];
            $obj->due_date = isset($t['due_date']) ? Carbon::parse($t['due_date']) : null;
            return $obj;
        }, $tasks));

        $ref = new \ReflectionClass($detector);
        $prop = $ref->getProperty('existingTasks');
        $prop->setAccessible(true);
        $prop->setValue($detector, $collection);

        return $detector;
    }

    // ──────────────────────────────────────────────────────────────────
    // normalizeTitle()
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_normalizes_title_to_lowercase(): void
    {
        $detector = new TaskDuplicateDetector();
        $this->assertSame('تقديم مقال', $detector->normalizeTitle('تقديم مقال'));
        $this->assertSame('submit appeal', $detector->normalizeTitle('Submit Appeal'));
    }

    /** @test */
    public function it_removes_punctuation_from_title(): void
    {
        $detector = new TaskDuplicateDetector();
        $normalized = $detector->normalizeTitle('تقديم — مقال (استئنافي)!');
        $this->assertStringNotContainsString('—', $normalized);
        $this->assertStringNotContainsString('(', $normalized);
        $this->assertStringNotContainsString('!', $normalized);
    }

    /** @test */
    public function it_collapses_multiple_spaces(): void
    {
        $detector = new TaskDuplicateDetector();
        $this->assertSame('تقديم مقال', $detector->normalizeTitle('تقديم   مقال'));
    }

    /** @test */
    public function it_trims_whitespace(): void
    {
        $detector = new TaskDuplicateDetector();
        $this->assertSame('مهمة قانونية', $detector->normalizeTitle('   مهمة قانونية   '));
    }

    // ──────────────────────────────────────────────────────────────────
    // check() — empty existing tasks
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_returns_no_duplicate_when_no_existing_tasks(): void
    {
        $detector = $this->makeDetectorWithTasks([]);
        $result = $detector->check('تقديم مقال استئنافي', Carbon::now()->addDays(14));

        $this->assertFalse($result['is_duplicate']);
        $this->assertNull($result['existing_task_id']);
    }

    // ──────────────────────────────────────────────────────────────────
    // check() — exact normalized match
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_detects_exact_title_match(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 42, 'title' => 'تقديم مقال استئنافي', 'due_date' => '2026-06-01'],
        ]);

        $result = $detector->check('تقديم مقال استئنافي', Carbon::parse('2026-06-01'));

        $this->assertTrue($result['is_duplicate']);
        $this->assertSame(42, $result['existing_task_id']);
    }

    /** @test */
    public function it_detects_case_insensitive_exact_match(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 5, 'title' => 'Submit Appeal Document', 'due_date' => '2026-06-10'],
        ]);

        $result = $detector->check('SUBMIT APPEAL DOCUMENT', Carbon::parse('2026-06-10'));

        $this->assertTrue($result['is_duplicate']);
    }

    /** @test */
    public function it_detects_match_ignoring_punctuation(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 7, 'title' => 'تقديم مقال (استئنافي)!', 'due_date' => '2026-06-01'],
        ]);

        // Candidate without punctuation should still match
        $result = $detector->check('تقديم مقال استئنافي', Carbon::parse('2026-06-01'));

        $this->assertTrue($result['is_duplicate']);
    }

    // ──────────────────────────────────────────────────────────────────
    // check() — levenshtein near-duplicate
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_detects_near_duplicate_via_levenshtein(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 10, 'title' => 'تقديم مقال استئنافي عاجل', 'due_date' => '2026-06-05'],
        ]);

        // 1 character difference — within threshold
        $result = $detector->check('تقديم مقال استئنافي عاجل', Carbon::parse('2026-06-05'));

        $this->assertTrue($result['is_duplicate']);
    }

    // ──────────────────────────────────────────────────────────────────
    // check() — date window
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_detects_duplicate_within_one_day_window(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 20, 'title' => 'طلب النسخة التنفيذية', 'due_date' => '2026-06-01'],
        ]);

        // Same title, date is 1 day apart — still a duplicate
        $result = $detector->check('طلب النسخة التنفيذية', Carbon::parse('2026-06-02'));

        $this->assertTrue($result['is_duplicate']);
    }

    /** @test */
    public function it_does_not_flag_duplicate_when_date_is_too_far(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 21, 'title' => 'طلب النسخة التنفيذية', 'due_date' => '2026-06-01'],
        ]);

        // Same title but 10 days apart — NOT a duplicate
        $result = $detector->check('طلب النسخة التنفيذية', Carbon::parse('2026-06-11'));

        $this->assertFalse($result['is_duplicate']);
    }

    /** @test */
    public function it_matches_on_title_alone_when_no_date_provided(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 30, 'title' => 'إشعار الموكل بالحكم', 'due_date' => '2026-06-15'],
        ]);

        // No due_date on candidate — date-agnostic match
        $result = $detector->check('إشعار الموكل بالحكم', null);

        $this->assertTrue($result['is_duplicate']);
    }

    // ──────────────────────────────────────────────────────────────────
    // check() — no false positives
    // ──────────────────────────────────────────────────────────────────

    /** @test */
    public function it_does_not_flag_completely_different_titles(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 99, 'title' => 'طلب النسخة التنفيذية', 'due_date' => '2026-06-01'],
        ]);

        $result = $detector->check('تحضير الملف للجلسة القادمة', Carbon::parse('2026-06-01'));

        $this->assertFalse($result['is_duplicate']);
    }

    /** @test */
    public function it_returns_first_matching_task_id(): void
    {
        $detector = $this->makeDetectorWithTasks([
            ['id' => 100, 'title' => 'تقديم مقال', 'due_date' => '2026-06-01'],
            ['id' => 101, 'title' => 'تقديم مقال', 'due_date' => '2026-06-01'],
        ]);

        $result = $detector->check('تقديم مقال', Carbon::parse('2026-06-01'));

        $this->assertTrue($result['is_duplicate']);
        $this->assertSame(100, $result['existing_task_id']); // Returns first match
    }
}
