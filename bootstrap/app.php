<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Auth;

use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);

        
        $middleware->redirectGuestsTo('/login');
    })

    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (
            TokenMismatchException $e,
            $request
        ) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->with('error', 'Session habis, silakan login kembali.');
        });

        $exceptions->render(function (
            UnauthorizedException $e,
            $request
        ) {

            if (!Auth::check()) {

                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/login')
                    ->with('error', 'Session habis, silakan login kembali.');
            }

            
            abort(403, 'Anda tidak memiliki akses.');
        });
    })

    ->create();