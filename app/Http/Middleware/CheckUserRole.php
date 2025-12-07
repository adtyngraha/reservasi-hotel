<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\RedirectResponse; // <-- Wajib di-import
use Illuminate\Support\Facades\Auth; // <-- Wajib di-import

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    // UBAH TIPE RETURN DARI Response MENJADI Response|RedirectResponse
    public function handle(Request $request, Closure $next, string $role): Response|RedirectResponse
    {
        // 1. Cek apakah pengguna sudah login
        // Penggunaan $request->user() sudah mencakup pengecekan Auth

        // 2. Cek apakah role pengguna sesuai dengan role yang dibutuhkan (contoh: 'admin')
        if ($request->user() && $request->user()->role === $role) {
            return $next($request);
        }

        // Jika tidak sesuai, arahkan ke dashboard dan berikan pesan error
        return redirect('/dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
    }
}
