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
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if ($request->is('api/*')) {
                $status = 500;
                $message = $e->getMessage() ?: 'An error occurred';
                $errors = [];

                if ($e instanceof \Illuminate\Validation\ValidationException) {
                    $status = 422;
                    $errors = $e->errors();
                    $message = 'Validation failed';
                } elseif ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    $status = 401;
                    $message = 'Unauthenticated';
                } elseif ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
                    $status = 429;
                    $message = 'Too many requests';
                } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                    $status = 404;
                    $message = 'Resource not found';
                } elseif ($e instanceof \Illuminate\Auth\Access\AuthorizationException || $e instanceof \Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException) {
                    $status = 403;
                    $message = 'Forbidden';
                } elseif ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface) {
                    $status = $e->getStatusCode();
                }

                return \App\Http\Responses\ApiResponse::error($message, $status, $errors);
            }
        });
    })->create();
