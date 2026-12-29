<?php

use App\Http\Middleware\EnsureUserIsAccepted;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // // bypass csrf token
        // $middleware->validateCsrfTokens(except:[
        //     'register'
        // ]);

        $middleware->trustProxies(at: '*');

        $middleware->validateCsrfTokens(except: [
            '/lacak-service/*',
            '/lacak-service/*/midtrans-qris',
            '/lacak-service/*/midtrans-snap',
            '/lacak-service/*/midtrans-qris*',
        ]);

        $middleware->alias([
            'is_accepted' => EnsureUserIsAccepted::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
