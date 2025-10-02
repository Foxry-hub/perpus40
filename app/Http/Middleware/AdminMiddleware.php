<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Cek apakah user sudah login DAN rolenya adalah 'admin'
    if (Auth::check() && Auth::user()->role == 'admin') {
        // Jika ya, izinkan akses ke halaman berikutnya
        return $next($request);
    }

    // Jika tidak, tendang kembali ke dashboard dengan pesan error
    return redirect('/dashboard')->with('error', 'Anda tidak memiliki akses Admin!');
}
}
