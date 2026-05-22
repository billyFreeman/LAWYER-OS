<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role'                => \App\Http\Middleware\CheckRole::class,
            'setlocale'           => \App\Http\Middleware\SetLocale::class,
            'set.tenant'          => \App\Http\Middleware\SetTenantFromUser::class,
            'verified.tenant'     => \App\Http\Middleware\EnsureTenantIsVerified::class,
            'onboarding.completed' => \App\Onboarding\Middleware\OnboardingMiddleware::class,
            'subscription.active' => \App\Http\Middleware\EnsureSubscriptionIsActive::class,
            'feature'             => \App\Http\Middleware\EnsureFeatureAccess::class,
        ]);
        $middleware->redirectGuestsTo(fn (\Illuminate\Http\Request $request) => route('login', ['locale' => $request->segment(1) ?: 'en']));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
