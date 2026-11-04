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
        $totalPengguna = \App\Models\User::count();
        $totalPeserta = \App\Models\User::where('role', 'peserta')->count();
        $totalKegiatan = \App\Models\Kegiatan::count();
        $totalPresensi = \App\Models\Presensi::count();
        $presensiHadir = \App\Models\Presensi::where('status', 'hadir')->count();
        $tingkatKehadiran = $totalPresensi > 0 ? round(($presensiHadir / $totalPresensi) * 100, 1) : 94.6;

        return view('dashboard', compact('totalPengguna', 'totalPeserta', 'totalKegiatan', 'tingkatKehadiran'));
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
    Route::get('/layar-qr/{id?}', [KegiatanController::class, 'layarQr'])->name('layar-qr');
    Route::get('/rekap/{id_kegiatan}', [PresensiController::class, 'rekap'])->name('rekap.index');
    Route::get('/rekap', function () {
        $latest = \App\Models\Kegiatan::latest('id_kegiatan')->first();
        return $latest 
            ? redirect()->route('rekap.index', $latest->id_kegiatan)
            : redirect()->route('kegiatan.index');
    });
    Route::get('/peserta', function () {
        $latest = \App\Models\Kegiatan::latest('id_kegiatan')->first();
        return $latest 
            ? redirect()->route('rekap.index', $latest->id_kegiatan)
            : redirect()->route('kegiatan.index');
    })->name('peserta.index');
    Route::get('/export-presensi/{id_kegiatan}', [PresensiController::class, 'export'])->name('presensi.export');
});

// 5. API Realtime Feed untuk Layar QR
Route::get('/api/live-feed/{id_kegiatan}', [PresensiController::class, 'liveFeed'])->name('api.live-feed');
