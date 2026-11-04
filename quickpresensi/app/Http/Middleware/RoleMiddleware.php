<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memproteksi hak akses routes berdasarkan peran (superadmin, admin, atau peserta).
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Jika belum login, redirect ke /login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // 2. Jika rute meminta role 'superadmin', HANYA superadmin yang boleh masuk
        if (in_array('superadmin', $roles)) {
            if ($user->isSuperAdmin()) {
                return $next($request);
            }
            abort(403, 'Akses Ditolak: Fitur ini hanya dapat diakses oleh Pemilik Sistem (Super Admin).');
        }

        // 3. Jika rute meminta role 'admin', maka 'superadmin' dan 'admin' diizinkan
        if (in_array('admin', $roles)) {
            if ($user->isAdmin()) {
                return $next($request);
            }
        }

        // 4. Jika role pengguna ada langsung di daftar yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 5. Jika role tidak sesuai, redirect ke jalurnya masing-masing sesuai hak akses
        if ($user->isPeserta()) {
            return redirect()->route('scanner.index');
        }

        if ($user->isAdmin()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }
}
