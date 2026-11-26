<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
<<<<<<< HEAD
<<<<<<< HEAD
use Illuminate\Http\Request;
=======
>>>>>>> origin/andhika
=======
use App\Http\Middleware\CekAksesPoliklinik;
>>>>>>> origin/irsyad

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
<<<<<<< HEAD
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
<<<<<<< HEAD
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
=======
        //
>>>>>>> origin/andhika
    })->create();
=======
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'cek.poliklinik' => CekAksesPoliklinik::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
>>>>>>> origin/irsyad
