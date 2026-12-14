<?php

use App\Http\Middleware\CabecerasSeguridad;
use App\Http\Middleware\CuentaActiva;
use App\Http\Middleware\VerificarRol;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Cabeceras de seguridad y control de cuentas activas en todas las rutas web.
        $middleware->web(append: [
            CabecerasSeguridad::class,
            CuentaActiva::class,
        ]);

        // Alias para proteger rutas por rol: ->middleware('rol:ong')
        $middleware->alias([
            'rol' => VerificarRol::class,
        ]);

        // Usuarios no autenticados son enviados al login.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('panel'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api', 'api/*') || $request->expectsJson(),
        );
    })->create();
