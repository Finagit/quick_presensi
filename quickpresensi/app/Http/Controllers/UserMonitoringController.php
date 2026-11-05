<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use App\Models\Kegiatan;
use App\Models\Presensi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UserMonitoringController extends Controller
{
    /**
     * Menampilkan halaman Monitoring Pengguna (Multi-Tenancy).
     * Super Admin dapat memonitor seluruh pengguna sistem.
     * Admin biasa hanya dapat memonitor data akunnya sendiri dan peserta dari kegiatannya.
     */
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $isSuperAdmin = $currentUser->isSuperAdmin();

        // 1. Query Dasar Daftar Pengguna sesuai hak akses
        $baseQuery = User::query();

        if (!$isSuperAdmin) {
            // Isolasi data: Admin hanya melihat akunnya sendiri dan peserta terkait kegiatannya / instansinya
            $myKegiatanIds = Kegiatan::where('id_panitia', $currentUser->id)->pluck('id_kegiatan');
            $myPesertaNims = Presensi::whereIn('id_kegiatan', $myKegiatanIds)->pluck('nim');
            $myPesertaEmails = Mahasiswa::whereIn('nim', $myPesertaNims)->whereNotNull('email')->pluck('email');

            $baseQuery->where(function ($q) use ($currentUser, $myPesertaEmails) {
                $q->where('id', $currentUser->id)
                  ->orWhere(function ($sub) use ($currentUser, $myPesertaEmails) {
                      $sub->where('role', 'peserta')
                          ->where(function ($nested) use ($currentUser, $myPesertaEmails) {
                              if (!empty($currentUser->instansi)) {
                                  $nested->where('instansi', $currentUser->instansi);
                              }
                              if ($myPesertaEmails->isNotEmpty()) {
                                  $nested->orWhereIn('email', $myPesertaEmails);
                              }
                          });
                  });
            });
        }

        // 2. Hitung Metrik Statistik Pengguna sesuai Scope
        if ($isSuperAdmin) {
            $totalPengguna = User::count();
            $penggunaAktifHariIni = User::where('last_active_at', '>=', Carbon::today())->count();
            $penggunaAktif7Hari = User::where('last_active_at', '>=', Carbon::now()->subDays(7)->startOfDay())->count();
            $totalSuperAdmin = User::where('role', 'superadmin')->count();
            $totalAdmin = User::where('role', 'admin')->count();
            $totalPeserta = User::where('role', 'peserta')->count();
        } else {
            $totalPengguna = (clone $baseQuery)->count();
            $penggunaAktifHariIni = (clone $baseQuery)->where('last_active_at', '>=', Carbon::today())->count();
            $penggunaAktif7Hari = (clone $baseQuery)->where('last_active_at', '>=', Carbon::now()->subDays(7)->startOfDay())->count();
            $totalSuperAdmin = 0;
            $totalAdmin = 1;
            $totalPeserta = (clone $baseQuery)->where('role', 'peserta')->count();
        }

        // 3. Filter Pencarian dan Kriteria
        $query = clone $baseQuery;

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('instansi', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            if (in_array($role, ['superadmin', 'admin', 'peserta'])) {
                $query->where('role', $role);
            }
        }

        if ($request->has('status') && $request->input('status') !== '') {
            $status = $request->input('status') === '1';
            $query->where('is_active', $status);
        }

        $users = $query->orderByRaw('COALESCE(last_active_at, created_at) DESC')->paginate(12)->withQueryString();

        // 4. Log Aktivitas Sesuai Scope
        if ($isSuperAdmin) {
            $recentActivities = UserActivity::with('user')
                ->latest()
                ->limit(10)
                ->get();
        } else {
            $allowedUserIds = (clone $baseQuery)->pluck('id');
            $recentActivities = UserActivity::with('user')
                ->whereIn('user_id', $allowedUserIds)
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('monitoring-pengguna', compact(
            'users',
            'totalPengguna',
            'penggunaAktifHariIni',
            'penggunaAktif7Hari',
            'totalAdmin',
            'totalSuperAdmin',
            'totalPeserta',
            'recentActivities',
            'isSuperAdmin'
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
            abort(403, 'Akses Ditolak: Hanya Super Admin yang berwenang mengubah status akun Administrator.');
        }

        // 4. Admin biasa hanya boleh menonaktifkan peserta di bawah kelolaannya
        if (!Auth::user()->isSuperAdmin()) {
            $myKegiatanIds = Kegiatan::where('id_panitia', Auth::id())->pluck('id_kegiatan');
            $myPesertaNims = Presensi::whereIn('id_kegiatan', $myKegiatanIds)->pluck('nim');
            $myPesertaEmails = Mahasiswa::whereIn('nim', $myPesertaNims)->whereNotNull('email')->pluck('email');

            $isParticipantInEvent = $myPesertaEmails->contains($user->email);
            $isSameInstansi = !empty(Auth::user()->instansi) && $user->instansi === Auth::user()->instansi;

            if (!$isParticipantInEvent && !$isSameInstansi) {
                abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengelola akun peserta dari universitas/organisasi lain.');
            }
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
