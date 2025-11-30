<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'tree_creator' => \App\Http\Middleware\TreeCreatorMiddleware::class,
            'checkuser' => \App\Http\Middleware\CheckUserStatus::class,
            'platform.security' => \App\Http\Middleware\PlatformSecurityMiddleware::class,
            'admin_assistant' => \App\Http\Middleware\CheckAdminAssistant::class,
            'track_visitors' => \App\Http\Middleware\TrackVisitor::class,
            'check.plan.permission' => \App\Http\Middleware\CheckPlanPermission::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
