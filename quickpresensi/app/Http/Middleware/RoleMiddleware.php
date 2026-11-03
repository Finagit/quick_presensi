<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memproteksi hak akses routes berdasarkan peran (role: admin atau peserta).
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Jika belum login, redirect ke /login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Jika role ada dalam daftar yang diizinkan, lanjutkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Jika role tidak sesuai, redirect ke jalurnya masing-masing sesuai hak akses
        if ($user->role === 'peserta') {
            return redirect()->route('scanner.index');
        }

        if ($user->role === 'admin') {
            return redirect()->route('kegiatan.index');
        }

        return redirect()->route('login');
    }
}

