<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Middlewareエイリアスを登録
        $middleware->alias([
            'nickname.ensure' => \App\Http\Middleware\EnsureUserHasNickname::class,
            // 'localization' => \App\Http\Middleware\LocalizationMiddleware::class, // 必要であればエイリアスは残しても良い
        ]);

        // LocalizationMiddleware を 'web' グループの最後に追加入
        $middleware->appendToGroup('web', [
            \App\Http\Middleware\LocalizationMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
