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
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'student.session' => \App\Http\Middleware\EnsureStudentSession::class,
            'role' => \App\Http\Middleware\EnsureRole::class,
        ]);

        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            if (auth()->check()) {
                return match (auth()->user()->role) {
                    'admin_prodi' => route('admin.dashboard', absolute: false),
                    'kaprodi' => route('kaprodi.dashboard', absolute: false),
                    default => route('dashboard', absolute: false),
                };
            }
            if ($request->session()->has('student_internship_id')) {
                return route('student.dashboard', absolute: false);
            }
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
