<?php

namespace Database\Seeders;

use App\Models\Hearing;
use App\Models\LegalCase;
use App\Models\User;
use App\Models\Court;
use App\Enums\HearingType;
use App\Enums\HearingStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HearingSeeder extends Seeder
{
    public function run(): void
    {
        $cases = LegalCase::all();
        $courts = Court::all();
        $lawyers = User::whereIn('role', ['admin', 'lawyer'])->get();

        if ($cases->isEmpty() || $lawyers->isEmpty()) {
            return;
        }

        foreach ($cases as $case) {
            // Create 2-3 hearings per case
            for ($i = 1; $i <= rand(2, 3); $i++) {
                $date = now()->addDays(rand(-30, 60))->setHour(rand(9, 16))->setMinute(0);
                $status = $date->isPast() ? HearingStatus::Completed : HearingStatus::Scheduled;
                $type = HearingType::cases()[array_rand(HearingType::cases())];

                Hearing::create([
                    'uuid' => (string) Str::uuid(),
                    'tenant_id' => $case->tenant_id,
                    'case_id' => $case->id,
                    'title' => "{$type->label()} - Session {$i}",
                    'hearing_type' => $type->value,
                    'status' => $status->value,
                    'hearing_date' => $date,
                    'court_id' => $courts->isNotEmpty() ? $courts->random()->id : null,
                    'assigned_to' => $lawyers->random()->id,
                    'courtroom' => 'Room ' . rand(1, 20),
                    'judge_name' => 'Judge ' . fake()->lastName(),
                    'procedural_notes' => 'Procedural session notes for development testing.',
                    'result' => $status == HearingStatus::Completed ? 'Session completed as scheduled.' : null,
                    'created_by' => $lawyers->random()->id,
                ]);
            }
        }
    }
}
