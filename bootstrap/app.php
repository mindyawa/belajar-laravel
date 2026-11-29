<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Mendaftarkan alias middleware 'role'
        $middleware->alias([
            'role' => \App\Http\Middleware\CekRole::class,
        ]);

        // Tamu yang belum login diarahkan ke halaman login yang sesuai
        $middleware->redirectGuestsTo(function (Request $request) {
            return $request->is('perpus/*') ? '/perpus/login' : '/login';
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();