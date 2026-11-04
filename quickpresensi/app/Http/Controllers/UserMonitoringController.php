<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UserMonitoringController extends Controller
{
    /**
     * Menampilkan halaman Monitoring Pengguna khusus Administrator.
     */
    public function index(Request $request)
    {
        // 1. Hitung Metrik Statistik Pengguna dari Database MySQL
        $totalPengguna = User::count();
        $penggunaAktifHariIni = User::where('last_active_at', '>=', Carbon::today())->count();
        $penggunaAktif7Hari = User::where('last_active_at', '>=', Carbon::now()->subDays(7)->startOfDay())->count();
        $totalSuperAdmin = User::where('role', 'superadmin')->count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPeserta = User::where('role', 'peserta')->count();

        // 2. Query Daftar Pengguna dengan Pencarian dan Filter
        $query = User::query();

        // Filter pencarian nama / email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%");
            });
        }

        // Filter Role (superadmin / admin / peserta)
        if ($role = $request->input('role')) {
            if (in_array($role, ['superadmin', 'admin', 'peserta'])) {
                $query->where('role', $role);
            }
        }

        // Filter Status Aktif
        if ($request->has('status') && $request->input('status') !== '') {
            $status = $request->input('status') === '1';
            $query->where('is_active', $status);
        }

        // Urutkan berdasarkan waktu login / aktivitas terbaru
        $users = $query->orderByRaw('COALESCE(last_active_at, created_at) DESC')->paginate(12)->withQueryString();

        // 3. Ambil Log Aktivitas Pengguna Terbaru (10 log terakhir)
        $recentActivities = UserActivity::with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('monitoring-pengguna', compact(
            'users',
            'totalPengguna',
            'penggunaAktifHariIni',
            'penggunaAktif7Hari',
            'totalAdmin',
            'totalSuperAdmin',
            'totalPeserta',
            'recentActivities'
        ));
    }

    /**
     * Toggle status aktif pengguna (Aktifkan / Nonaktifkan akun).
     */
    public function toggleStatus(User $user)
    {
        // 1. Akun Super Admin tidak boleh dinonaktifkan oleh siapa pun
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akses Ditolak: Akun Super Admin pemilik sistem tidak dapat dinonaktifkan.');
        }

        // 2. Cegah admin menonaktifkan akun miliknya sendiri
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        // 3. Hanya Super Admin yang berhak menonaktifkan akun admin lain
        if ($user->role === 'admin' && !Auth::user()->isSuperAdmin()) {
            return back()->with('error', 'Akses Ditolak: Hanya Super Admin yang berwenang mengubah status akun Administrator.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'status_change',
            'description' => 'Mengubah status pengguna ' . $user->name . ' menjadi ' . ($user->is_active ? 'Aktif' : 'Non-aktif'),
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->userAgent() ?? '', 0, 255),
        ]);

        $statusText = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Status akun pengguna {$user->name} berhasil {$statusText}.");
    }

    /**
     * Mengubah peran (role) pengguna: Hanya Super Admin yang berwenang.
     */
    public function changeRole(Request $request, User $user)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses Ditolak: Hanya Super Admin yang memiliki hak istimewa mengubah peran pengguna.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Peran akun Super Admin pemilik sistem tidak dapat diubah.');
        }

        $request->validate([
            'role' => 'required|in:admin,peserta',
        ]);

        $newRole = $request->input('role');
        $oldRole = $user->role;
        $user->role = $newRole;
        $user->save();

        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => 'role_change',
            'description' => "Mengubah peran pengguna {$user->name} dari {$oldRole} menjadi {$newRole}",
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        return back()->with('success', "Peran pengguna {$user->name} berhasil diubah menjadi " . ucfirst($newRole) . ".");
    }
}

