<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek: Apakah user sudah login DAN rolenya adalah 'admin'?
        if (Auth::check() && Auth::user()->role == 'admin') {
            // Jika ya, izinkan lewat.
            return $next($request);
        }

        // Jika tidak, tendang ke halaman dashboard dengan pesan error.
        return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses admin!');
    }
}