<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\UserMonitoringController;
use App\Http\Controllers\SuperAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - QuickPresensi
|--------------------------------------------------------------------------
*/

// 1. Splash Screen Route Root (/)
Route::get('/', function () {
    return view('splash');
})->name('splash');

// 2. Autentikasi Pengguna (Login, Register & Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/profile/update', [AuthController::class, 'updateProfile'])->middleware('auth')->name('profile.update');

// 3. Modul Khusus Role 'peserta'
Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/scanner', [PresensiController::class, 'scanner'])->name('scanner.index');
});

// Pemrosesan Presensi (Dapat diakses oleh peserta saat scan & admin saat input manual)
Route::post('/presensi/scan', [PresensiController::class, 'store'])
    ->middleware(['auth', 'role:peserta,admin'])
    ->name('presensi.store');

// 4. Modul Khusus Role 'admin' (Panitia & Manajemen)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $isSuperAdmin = $user && $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $kegiatanBase = \App\Models\Kegiatan::query();
            $presensiBase = \App\Models\Presensi::query();
            $totalPengguna = \App\Models\User::count();
            $totalPesertaRole = \App\Models\User::where('role', 'peserta')->count();
            $totalAdminRole = \App\Models\User::whereIn('role', ['admin', 'superadmin'])->count();
            $penggunaAktifMingguIni = \App\Models\User::where('last_active_at', '>=', \Carbon\Carbon::now()->subDays(7))->count();
        } else {
            // Multi-Tenancy: Admin hanya melihat statistik kegiatan & peserta miliknya sendiri
            $myKegiatanIds = \App\Models\Kegiatan::where('id_panitia', $user->id)->pluck('id_kegiatan');
            $kegiatanBase = \App\Models\Kegiatan::where('id_panitia', $user->id);
            $presensiBase = \App\Models\Presensi::whereIn('id_kegiatan', $myKegiatanIds);
            $totalPesertaDistinct = (clone $presensiBase)->distinct('nim')->count('nim');
            $totalPengguna = $totalPesertaDistinct + 1; // Peserta unik + Admin sendiri
            $totalPesertaRole = $totalPesertaDistinct;
            $totalAdminRole = 1;
            $penggunaAktifMingguIni = (clone $presensiBase)->where('waktu_hadir', '>=', \Carbon\Carbon::now()->subDays(7))->distinct('nim')->count('nim') + 1;
        }

        // Statistik Kegiatan
        $totalKegiatan = (clone $kegiatanBase)->count();
        $kegiatanAktif = (clone $kegiatanBase)->where('status_kegiatan', 'aktif')->count();
        $kegiatanSelesai = (clone $kegiatanBase)->where('status_kegiatan', 'selesai')->count();
        $kegiatanHariIni = (clone $kegiatanBase)->whereDate('tanggal_kegiatan', \Carbon\Carbon::today())->count();

        // Statistik Presensi & Kehadiran
        $totalPresensi = (clone $presensiBase)->count();
        $presensiHadir = (clone $presensiBase)->where('status', 'hadir')->count();
        $presensiTerlambat = (clone $presensiBase)->where('status', 'terlambat')->count();
        $tingkatKehadiran = $totalPresensi > 0 ? round(($presensiHadir / $totalPresensi) * 100, 1) : 100.0;
        $totalPeserta = (clone $presensiBase)->distinct('nim')->count('nim');
        $presensiHariIni = (clone $presensiBase)->whereDate('waktu_hadir', \Carbon\Carbon::today())->count();

        // Data Grafik Harian (7 Hari Terakhir)
        $dailyLabels = [];
        $dailyHadir = [];
        $dailyTerlambat = [];
        $dailyTotal = [];
        for ($i = 6; $i >= 0; $i--) {
            $cDate = \Carbon\Carbon::now()->subDays($i);
            $dateStr = $cDate->format('Y-m-d');
            $dailyLabels[] = $cDate->isoFormat('D MMM');
            $hadirCount = (clone $presensiBase)->whereDate('waktu_hadir', $dateStr)->where('status', 'hadir')->count();
            $terlambatCount = (clone $presensiBase)->whereDate('waktu_hadir', $dateStr)->where('status', 'terlambat')->count();
            $dailyHadir[] = $hadirCount;
            $dailyTerlambat[] = $terlambatCount;
            $dailyTotal[] = $hadirCount + $terlambatCount;
        }

        // Data Grafik Mingguan (4 Minggu Terakhir)
        $weeklyLabels = [];
        $weeklyHadir = [];
        $weeklyTerlambat = [];
        $weeklyTotal = [];
        for ($w = 3; $w >= 0; $w--) {
            $startOfWeek = \Carbon\Carbon::now()->subWeeks($w)->startOfWeek();
            $endOfWeek = \Carbon\Carbon::now()->subWeeks($w)->endOfWeek();
            $weeklyLabels[] = $startOfWeek->isoFormat('D MMM') . ' - ' . $endOfWeek->isoFormat('D MMM');
            $hadirW = (clone $presensiBase)->whereBetween('waktu_hadir', [$startOfWeek, $endOfWeek])->where('status', 'hadir')->count();
            $terlambatW = (clone $presensiBase)->whereBetween('waktu_hadir', [$startOfWeek, $endOfWeek])->where('status', 'terlambat')->count();
            $weeklyHadir[] = $hadirW;
            $weeklyTerlambat[] = $terlambatW;
            $weeklyTotal[] = $hadirW + $terlambatW;
        }

        return view('dashboard', compact(
            'totalPengguna',
            'totalPeserta',
            'totalPesertaRole',
            'totalAdminRole',
            'penggunaAktifMingguIni',
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'kegiatanHariIni',
            'totalPresensi',
            'presensiHadir',
            'presensiTerlambat',
            'presensiHariIni',
            'tingkatKehadiran',
            'isSuperAdmin',
            'dailyLabels',
            'dailyHadir',
            'dailyTerlambat',
            'dailyTotal',
            'weeklyLabels',
            'weeklyHadir',
            'weeklyTerlambat',
            'weeklyTotal'
        ));
    })->name('dashboard');

    Route::get('/monitoring-pengguna', [UserMonitoringController::class, 'index'])->name('monitoring-pengguna.index');
    Route::post('/monitoring-pengguna/{user}/toggle-status', [UserMonitoringController::class, 'toggleStatus'])->name('monitoring-pengguna.toggle-status');
    Route::post('/monitoring-pengguna/{user}/change-role', [UserMonitoringController::class, 'changeRole'])->name('monitoring-pengguna.change-role');

    // Modul Eksklusif Pemilik Sistem (Super Admin)
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->name('index');
        Route::post('/optimize', [SuperAdminController::class, 'optimizeSystem'])->name('optimize');
        Route::post('/admins/{user}/role', [SuperAdminController::class, 'updateAdminRole'])->name('admins.role');
    });

    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
    Route::match(['put', 'post'], '/kegiatan/{id}', [KegiatanController::class, 'update'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
    Route::get('/layar-qr/{id?}', [KegiatanController::class, 'layarQr'])->name('layar-qr');
    Route::get('/rekap/{id_kegiatan}', [PresensiController::class, 'rekap'])->name('rekap.index');
    Route::get('/rekap', function () {
        $user = auth()->user();
        $query = ($user && $user->isSuperAdmin()) 
            ? \App\Models\Kegiatan::query() 
            : \App\Models\Kegiatan::where('id_panitia', auth()->id());
        $latest = $query->latest('id_kegiatan')->first();
        return $latest 
            ? redirect()->route('rekap.index', $latest->id_kegiatan)
            : redirect()->route('kegiatan.index')->with('info', 'Silakan buat kegiatan baru terlebih dahulu untuk melihat rekapitulasi.');
    });
    Route::get('/peserta', function () {
        $user = auth()->user();
        $query = ($user && $user->isSuperAdmin()) 
            ? \App\Models\Kegiatan::query() 
            : \App\Models\Kegiatan::where('id_panitia', auth()->id());
        $latest = $query->latest('id_kegiatan')->first();
        return $latest 
            ? redirect()->route('rekap.index', $latest->id_kegiatan)
            : redirect()->route('kegiatan.index')->with('info', 'Silakan buat kegiatan baru terlebih dahulu untuk melihat data peserta.');
    })->name('peserta.index');
    Route::get('/export-presensi/{id_kegiatan}', [PresensiController::class, 'export'])->name('presensi.export');
});

// 5. API Realtime Feed untuk Layar QR
Route::get('/api/live-feed/{id_kegiatan}', [PresensiController::class, 'liveFeed'])->name('api.live-feed');
