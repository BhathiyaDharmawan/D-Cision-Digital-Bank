<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
{
    // Cek apakah user sudah login DAN memiliki role yang sesuai
    if (!$request->user() || $request->user()->role !== $role) {
        // Jika tidak sesuai, lempar ke dashboard dengan pesan error
        return redirect('/dashboard')->with('error', 'Akses ditolak! Halaman ini khusus untuk ' . $role);
    }

    return $next($request);
}
}
