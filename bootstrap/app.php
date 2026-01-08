<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'single.session' => \App\Http\Middleware\SingleSessionPerDevice::class,
        ]);
        
        // Add rate limiting for login attempts
        $middleware->throttleApi();
        
        // Add cleanup middleware to kasir routes
        $middleware->web(append: [
            \App\Http\Middleware\CleanupExpiredStock::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->booted(function () {
        // Set timezone untuk seluruh aplikasi
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
    })
    ->create();
