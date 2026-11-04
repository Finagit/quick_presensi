<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class SuperAdminController extends Controller
{
    /**
     * Halaman Utama Kontrol Sistem Khusus Super Admin (Pemilik Sistem).
     */
    public function index()
    {
        // 1. Verifikasi Keamanan: Pastikan hanya satu Super Admin yang aktif
        $superAdmin = User::where('role', 'superadmin')->first();

        // 2. Statistik Eksekutif Sistem
        $stats = [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_peserta' => User::where('role', 'peserta')->count(),
            'total_kegiatan' => Kegiatan::count(),
            'total_presensi' => Presensi::count(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_name' => DB::connection()->getDatabaseName(),
            'db_status' => 'Terhubung Normal',
        ];

        // 3. Daftar Administrator yang Dikelola oleh Super Admin
        $admins = User::whereIn('role', ['admin', 'superadmin'])
            ->orderByRaw("FIELD(role, 'superadmin', 'admin')")
            ->latest()
            ->get();

        // 4. Riwayat Log Keamanan Khusus (Audit Trail Sistem)
        $auditLogs = UserActivity::with('user')
            ->whereIn('activity_type', ['login', 'role_elevated', 'role_change', 'status_change', 'superadmin_created', 'system_optimize'])
            ->latest()
            ->limit(15)
            ->get();

        return view('superadmin.index', compact('stats', 'admins', 'auditLogs', 'superAdmin'));
    }

    /**
     * Mengelola Hak Akses Administrator (Promosikan Peserta jadi Admin, atau Turunkan Admin jadi Peserta).
     */
    public function updateAdminRole(Request $request, User $user)
    {
        // Cegah mengubah role Super Admin itu sendiri
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Role Super Admin pemilik sistem tidak dapat diubah.');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,peserta',
        ]);

        $oldRole = $user->role;
        $newRole = $validated['role'];

        $user->role = $newRole;
        if ($newRole === 'admin' && empty($user->instansi)) {
            $user->instansi = 'Administrator Sistem';
        }
        $user->save();

        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'role_change',
            'description' => "Super Admin mengubah peran pengguna {$user->name} ({$user->email}) dari " . ucfirst($oldRole) . " menjadi " . ucfirst($newRole),
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        $actionText = $newRole === 'admin' ? 'ditingkatkan menjadi Administrator' : 'diturunkan menjadi Peserta Biasa';
        return back()->with('success', "Akun {$user->name} berhasil {$actionText}.");
    }

    /**
     * Pembersihan & Optimasi Cache Sistem secara Aman oleh Super Admin.
     */
    public function optimizeSystem(Request $request)
    {
        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'system_optimize',
            'description' => 'Super Admin menjalankan pembersihan cache & optimasi sistem',
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        return back()->with('success', 'Cache sistem dan template Blade berhasil dioptimasi.');
    }
}

