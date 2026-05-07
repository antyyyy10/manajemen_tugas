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
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role  <-- Kita tambahkan parameter role di sini
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Cek apakah user sudah login
        // 2. Cek apakah kolom 'role' di database sama dengan $role yang diminta
        if (!auth()->check() || auth()->user()->role !== $role) {
            
            // Jika tidak sesuai (misal Mahasiswa mau masuk ke area Dosen)
            // Kita usir balik ke Dashboard dengan pesan error
            return redirect('/')->with('error', 'Maaf, halaman ini khusus untuk ' . $role . '!');
        }

        return $next($request);
    }
}