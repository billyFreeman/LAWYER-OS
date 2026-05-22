<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Services\AI\Contracts\AIProviderInterface::class, \App\Services\AI\AIProviderManager::class);

        // Search engine abstraction layer binding
        $this->app->singleton(\App\Services\Search\Contracts\SearchEngineInterface::class, function ($app) {
            return new \App\Services\Search\SearchEngineManager($app);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\URL::defaults([
            'locale' => request()->segment(1) ?: 'en'
        ]);

        \Illuminate\Support\Facades\Gate::policy(\App\Models\LegalCase::class, \App\Policies\LegalCasePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Task::class, \App\Policies\TaskPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Client::class, \App\Policies\ClientPolicy::class);
        // Billing Policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Subscription::class, \App\Policies\SubscriptionPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\BillingInvoice::class, \App\Policies\BillingInvoicePolicy::class);
        // 📅 Calendar Engine Policy
        \Illuminate\Support\Facades\Gate::policy(\App\Models\CalendarEvent::class, \App\Policies\CalendarEventPolicy::class);
    }
}
