<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // <--- Jangan lupa ini

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: Apakah dia login pakai guard 'admin'?
        if (Auth::guard('admin')->check()) {
            return $next($request); // Silakan masuk bos
        }

        // Kalau bukan admin, tendang ke Login Page (JANGAN ke /home)
        return redirect('/')->with('error', 'Anda harus login sebagai Admin!');
    }
}