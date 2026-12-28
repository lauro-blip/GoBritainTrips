<?php

use App\Http\Middleware\AdminAbility;
use App\Http\Middleware\CaptureTracking;
use App\Http\Middleware\SecurityHeaders;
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
        // The consent choice is written by JavaScript (plain JSON), so it is not an encrypted cookie.
        $middleware->encryptCookies(except: ['gbt_consent']);
        $middleware->web(append: [SecurityHeaders::class, CaptureTracking::class, \App\Http\Middleware\CountVisit::class]);

        // Guests hitting /admin go to the admin login; admins hitting login go to the dashboard.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route(\App\Support\AdminRoles::homeRoute(auth('admin')->user())));
        $middleware->alias(['ability' => AdminAbility::class, 'idle' => \App\Http\Middleware\AdminIdleTimeout::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
