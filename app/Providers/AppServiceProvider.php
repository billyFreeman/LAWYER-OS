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

        // Storage abstraction layer
        $this->app->singleton(\App\Services\Storage\StorageResolverService::class);
        $this->app->singleton(\App\Services\Storage\FilePathService::class);
        $this->app->singleton(\App\Services\DocumentUrlService::class);
        $this->app->singleton(\App\Services\DocumentAccessLoggerService::class);
        $this->app->singleton(\App\Services\Upload\UploadSecurityService::class);
        $this->app->singleton(\App\Services\Monitoring\UploadMonitoringService::class);
        $this->app->singleton(\App\Services\Monitoring\StorageHealthService::class);
        $this->app->singleton(\App\Services\Upload\UploadService::class);
        $this->app->singleton(\App\Services\DocumentLifecycle\DocumentLifecycleManagerInterface::class, \App\Services\DocumentLifecycle\DocumentLifecycleManager::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();


        \Illuminate\Support\Facades\URL::defaults([
            'locale' => request()->segment(1) ?: 'en'
        ]);

        \Illuminate\Support\Facades\Gate::policy(\App\Models\LegalCase::class, \App\Policies\LegalCasePolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Task::class, \App\Policies\TaskPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Client::class, \App\Policies\ClientPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Document::class, \App\Policies\DocumentStoragePolicy::class);
        // Billing Policies
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Subscription::class, \App\Policies\SubscriptionPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\BillingInvoice::class, \App\Policies\BillingInvoicePolicy::class);
        // 📅 Calendar Engine Policy
        \Illuminate\Support\Facades\Gate::policy(\App\Models\CalendarEvent::class, \App\Policies\CalendarEventPolicy::class);
    }

    /**
     * Configure the rate limiters for the application APIs.
     */
    protected function configureRateLimiting(): void
    {
        \Illuminate\Support\Facades\RateLimiter::for('api.auth', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(config('api.limits.auth'))->by($request->ip());
        });

        \Illuminate\Support\Facades\RateLimiter::for('api', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(config('api.limits.api'))->by($request->user()?->id ?: $request->ip());
        });

        \Illuminate\Support\Facades\RateLimiter::for('api.ai', function (\Illuminate\Http\Request $request) {
            $tenantId = app('tenant_id') ?: ($request->user()?->id ?: $request->ip());
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(config('api.limits.ai'))->by('ai_tenant_' . $tenantId);
        });

        \Illuminate\Support\Facades\RateLimiter::for('api.uploads', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(config('api.limits.uploads'))->by($request->user()?->id ?: $request->ip());
        });

        \Illuminate\Support\Facades\RateLimiter::for('api.polling', function (\Illuminate\Http\Request $request) {
            return \Illuminate\Cache\RateLimiting\Limit::perMinute(config('api.limits.polling'))->by($request->user()?->id ?: $request->ip());
        });
    }
}
