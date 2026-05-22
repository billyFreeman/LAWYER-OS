<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\TaskAssigned;
use App\Events\TaskCompleted;
use App\Listeners\SendTaskAssignedNotification;
use App\Listeners\SendTaskCompletedNotification;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        TaskAssigned::class => [
            SendTaskAssignedNotification::class,
        ],
        TaskCompleted::class => [
            SendTaskCompletedNotification::class,
        ],
        \App\Events\HearingScheduled::class => [
            \App\Listeners\SendHearingNotification::class,
        ],
        \App\Events\AI\AISuggestionApproved::class => [
            \App\Listeners\AI\RefreshBriefingListener::class,
            \App\Listeners\AI\SyncSearchIndexListener::class,
            \App\Listeners\AI\NotifyLawyerListener::class,
        ],
        \App\Events\AI\AISuggestionRejected::class => [
            \App\Listeners\AI\RefreshBriefingListener::class,
        ],
        \App\Events\AI\AIFailed::class => [
            \App\Listeners\AI\RefreshBriefingListener::class,
            \App\Listeners\AI\NotifyLawyerListener::class,
        ],
        \App\Events\AI\AIDeadlineExtracted::class => [
            \App\Listeners\AI\CreateProceduralTasksListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }
}
