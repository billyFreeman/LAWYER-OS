<?php

namespace Tests\Unit\AI;

use App\Support\AI\TaskPriorityMapper;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for TaskPriorityMapper
 *
 * Verifies that ALL AI-generated priority values are correctly normalized
 * to domain-valid values before persistence.
 *
 * No SQL, no container, no I/O — pure PHP assertions.
 */
class TaskPriorityMapperTest extends TestCase
{
    // ─── normalize() ──────────────────────────────────────────────

    /** @test */
    public function it_maps_urgent_to_high(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('urgent'));
    }

    /** @test */
    public function it_maps_critical_to_high(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('critical'));
    }

    /** @test */
    public function it_maps_important_to_high(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('important'));
    }

    /** @test */
    public function it_maps_high_to_high(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('high'));
    }

    /** @test */
    public function it_maps_normal_to_medium(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize('normal'));
    }

    /** @test */
    public function it_maps_standard_to_medium(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize('standard'));
    }

    /** @test */
    public function it_maps_medium_to_medium(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize('medium'));
    }

    /** @test */
    public function it_maps_minor_to_low(): void
    {
        $this->assertSame('low', TaskPriorityMapper::normalize('minor'));
    }

    /** @test */
    public function it_maps_low_to_low(): void
    {
        $this->assertSame('low', TaskPriorityMapper::normalize('low'));
    }

    /** @test */
    public function it_falls_back_to_medium_for_null(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize(null));
    }

    /** @test */
    public function it_falls_back_to_medium_for_empty_string(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize(''));
    }

    /** @test */
    public function it_falls_back_to_medium_for_random_string(): void
    {
        $this->assertSame('medium', TaskPriorityMapper::normalize('random_value'));
    }

    /** @test */
    public function it_is_case_insensitive(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('URGENT'));
        $this->assertSame('high', TaskPriorityMapper::normalize('Critical'));
        $this->assertSame('low',  TaskPriorityMapper::normalize('LOW'));
    }

    /** @test */
    public function it_trims_whitespace(): void
    {
        $this->assertSame('high', TaskPriorityMapper::normalize('  urgent  '));
        $this->assertSame('low',  TaskPriorityMapper::normalize(' low '));
    }

    // ─── isValid() ────────────────────────────────────────────────

    /** @test */
    public function it_validates_allowed_domain_values(): void
    {
        $this->assertTrue(TaskPriorityMapper::isValid('low'));
        $this->assertTrue(TaskPriorityMapper::isValid('medium'));
        $this->assertTrue(TaskPriorityMapper::isValid('high'));
    }

    /** @test */
    public function it_rejects_invalid_domain_values(): void
    {
        $this->assertFalse(TaskPriorityMapper::isValid('urgent'));
        $this->assertFalse(TaskPriorityMapper::isValid('critical'));
        $this->assertFalse(TaskPriorityMapper::isValid('normal'));
        $this->assertFalse(TaskPriorityMapper::isValid(''));
        $this->assertFalse(TaskPriorityMapper::isValid('unknown'));
    }

    // ─── safe() — single method for production use ────────────────

    /** @test */
    public function safe_always_returns_valid_domain_value(): void
    {
        $inputs = ['urgent', 'critical', 'important', 'normal', 'standard', 'minor', null, '', 'garbage'];

        foreach ($inputs as $input) {
            $result = TaskPriorityMapper::safe($input);
            $this->assertTrue(
                TaskPriorityMapper::isValid($result),
                "safe() returned invalid value '{$result}' for input '{$input}'"
            );
        }
    }

    /** @test */
    public function safe_never_returns_urgent(): void
    {
        $this->assertNotSame('urgent', TaskPriorityMapper::safe('urgent'));
        $this->assertSame('high', TaskPriorityMapper::safe('urgent'));
    }

    /** @test */
    public function safe_never_throws_sql_constraint_violation(): void
    {
        // Ensure every possible AI output maps to a DB-safe value
        $aiOutputs = ['urgent', 'critical', 'important', 'normal', 'standard', 'minor', null, '???', 'عاجل'];

        foreach ($aiOutputs as $output) {
            $result = TaskPriorityMapper::safe($output);
            $this->assertContains($result, ['low', 'medium', 'high'],
                "safe() produced a value that would violate DB CHECK constraint: '{$result}'"
            );
        }
    }
}
