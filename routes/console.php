<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Existing tasks hardened
\Illuminate\Support\Facades\Schedule::command('tasks:send-reminders')->daily()->withoutOverlapping()->onOneServer();
\Illuminate\Support\Facades\Schedule::command('tasks:mark-overdue')->everySixHours()->withoutOverlapping()->onOneServer();
\Illuminate\Support\Facades\Schedule::command('ai:cleanup')->daily()->withoutOverlapping()->onOneServer();

// New Async Tasks for Queues
\Illuminate\Support\Facades\Schedule::call(function () {
    // Dispatch GenerateDailyBriefingJob for each active user
    // In a real scenario, chunk through active users
    $users = \App\Models\User::where('is_active', true)->get();
    foreach ($users as $user) {
        \App\Jobs\Briefings\GenerateDailyBriefingJob::dispatch($user);
    }
})->dailyAt('07:00')->name('daily_briefings')->withoutOverlapping()->onOneServer();

\Illuminate\Support\Facades\Schedule::call(function () {
    // Detect overdue hearings across all tenants
    $tenants = \App\Models\Tenant::all();
    foreach ($tenants as $tenant) {
        app(\App\Services\Calendar\CalendarEventService::class)->detectOverdue($tenant->id);
    }
})->everyFifteenMinutes()->name('detect_overdue_events')->withoutOverlapping()->onOneServer();

\Illuminate\Support\Facades\Schedule::command('hearings:send-reminders')->hourly()->withoutOverlapping()->onOneServer();

\Illuminate\Support\Facades\Schedule::call(function () {
    // Refresh procedural deadlines
    // Stub for deadline service refresh
})->daily()->name('refresh_procedural_deadlines')->withoutOverlapping()->onOneServer();
