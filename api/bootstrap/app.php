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
        $middleware->trustProxies(at: '*');
        $middleware->redirectGuestsTo(fn () => null);
        $middleware->alias([
            'owner.or.admin' => \App\Http\Middleware\EnsureOwnerOrAdmin::class,
        ]);
        $middleware->appendToGroup('api', \App\Http\Middleware\CheckSubscription::class);
        $middleware->appendToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\CheckSubscription::class
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
