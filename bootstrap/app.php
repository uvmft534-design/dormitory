<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Http\Request; 

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // 1. Daftarkan Middleware Admin
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // 2. INI OBATNYA! Atur mau kemana kalau user sudah login
        $middleware->redirectUsersTo(function (Request $request) {
            
            // Cek: Apakah yang sedang login itu Admin?
            if (Auth::guard('admin')->check()) {
                return route('admin.dashboard'); // Lempar ke Dashboard Admin
            }
            
            // Kalau bukan Admin (berarti User Biasa)
            return route('dashboard'); // Lempar ke Dashboard User
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();