<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserActivity;
use Symfony\Component\HttpFoundation\Response;

class RecordUserActivity
{
    /**
     * Catat aktivitas pengguna secara otomatis saat mengakses aplikasi.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Perbarui last_active_at jika belum ada atau sudah lebih dari 2 menit yang lalu
            if (!$user->last_active_at || $user->last_active_at->diffInMinutes(now()) >= 2) {
                $user->timestamps = false; // Hindari update updated_at agar tidak terganggu
                $user->last_active_at = now();
                $user->is_active = true;
                $user->save();
                $user->timestamps = true;
            }

            // Catat log aktivitas jika request berupa halaman utama (bukan polling live-feed atau aset)
            if ($request->isMethod('GET') && !$request->is('api/*') && !$request->ajax()) {
                $routeName = $request->route() ? $request->route()->getName() : null;
                $path = $request->path();

                // Cek apakah sudah dicatat aktivitas dalam 15 menit terakhir untuk path ini
                $recentActivity = UserActivity::where('user_id', $user->id)
                    ->where('created_at', '>=', now()->subMinutes(15))
                    ->where('description', 'like', "%{$path}%")
                    ->exists();

                if (!$recentActivity) {
                    $description = 'Mengakses halaman: /' . ltrim($path, '/');
                    if ($path === 'dashboard') {
                        $description = 'Melihat Dashboard Utama';
                    } elseif ($path === 'kegiatan') {
                        $description = 'Mengakses Manajemen Kegiatan';
                    } elseif ($path === 'scanner') {
                        $description = 'Membuka Scanner QR Kehadiran';
                    } elseif (str_starts_with($path, 'monitoring-pengguna')) {
                        $description = 'Membuka Monitoring Pengguna';
                    } elseif (str_starts_with($path, 'rekap')) {
                        $description = 'Melihat Laporan Rekap Kegiatan';
                    }

                    UserActivity::create([
                        'user_id' => $user->id,
                        'activity_type' => 'page_visit',
                        'description' => $description,
                        'ip_address' => $request->ip(),
                        'user_agent' => substr($request->userAgent() ?? '', 0, 255),
                    ]);
                }
            }
        }

        return $next($request);
    }
}

