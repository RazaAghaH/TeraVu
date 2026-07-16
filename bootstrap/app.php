<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php', // 1. TAMBAHKAN INI agar file routes/api.php terbaca
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 2. DAFTARKAN ALIAS MIDDLEWARE DI SINI
        $middleware->alias([
            'auth.apikey' => \App\Http\Middleware\CheckApiKey::class,
            'auth.basic_custom' => \App\Http\Middleware\CheckBasicAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();