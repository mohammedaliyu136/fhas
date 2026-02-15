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
        // Redirect authenticated users away from routes using the "guest" middleware:
        $middleware->redirectUsersTo(function () {
            if (auth('admin')->check()) {
                return route('admin.dashboard');
            }

            if (auth('vendor')->check()) {
                return route('vendor.dashboard');
            }

            return route('dashboard');
        });

        // Redirect unauthenticated users to the correct login page:
        $middleware->redirectTo(function ($request) {
            if ($request->is('admin/*')) {
                return route('admin.login');
            }

            if ($request->is('vendor/*')) {
                return route('vendor.login');
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
