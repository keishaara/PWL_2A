<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectUsersTo(function (Request $request) {
            return match ($request->user()?->role) {
                'admin'     => route('admin.dashboard'),
                'organizer' => route('organisasi.dashboard'),
                default     => route('dashboard'),
            };
        });
        $middleware->web(append: [
            \App\Http\Middleware\PreventBackHistory::class,
        ]);
        $middleware->alias([
            'student'   => \App\Http\Middleware\EnsureStudent::class,
            'admin'     => \App\Http\Middleware\EnsureAdmin::class,
            'organizer' => \App\Http\Middleware\EnsureOrganizer::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            if ($request->is('logout')) {
                return redirect('/login')->with('session_timeout', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
            }
        });
    })->create();
