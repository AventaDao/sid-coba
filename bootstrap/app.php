<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/commands.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withProviders([
        // ... Provider default framework ada di sini

        // ===== TAMBAHKAN PROVIDER INI DI BAWAH INI =====
        \SocialiteProviders\Manager\ServiceProvider::class,
        // ===== END TAMBAHKAN =====
    ])
    ->create();