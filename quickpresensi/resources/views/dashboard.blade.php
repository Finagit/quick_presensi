@extends('layouts.admin')

@section('title', 'QuickPresensi - Dashboard Admin')
@section('page-title', 'Dashboard Utama')

@section('content')

  <!-- Banner Sambutan Dashboard -->
  <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 rounded-2xl p-6 sm:p-7 text-white shadow-md border border-slate-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="space-y-1.5">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 text-xs font-semibold">
        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
        <span>Monitoring Real-time Aktif</span>
      </div>
      <h2 class="text-2xl font-bold tracking-tight text-white">
        Ringkasan Sistem & Aktivitas Presensi
      </h2>
      <p class="text-slate-300 text-xs sm:text-sm">
        Selamat datang di panel kontrol QuickPresensi. Pantau performa kehadiran dan statistik mahasiswa secara menyeluruh.
      </p>
    </div>

    <div class="flex items-center gap-2 shrink-0">
      <a 
        href="/kegiatan" 
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs shadow transition active:scale-95"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        <span>Kelola Kegiatan</span>
      </a>
    </div>
  </div>

  <!-- ======================================================== -->
  <!-- 1. BAGIAN ATAS: 4 KARTU STATISTIK (GRID-COLS-4)          -->
  <!-- ======================================================== -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <!-- 1. Total Mahasiswa -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Mahasiswa</span>
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline justify-between">
        <div class="text-3xl font-extrabold text-slate-900 tracking-tight">1,280</div>
        <span class="text-xs font-semibold text-emerald-600 flex items-center gap-0.5">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
          +12% bln ini
        </span>
      </div>
      <p class="text-[11px] text-slate-400 mt-1">Terdaftar aktif di basis data</p>
    </div>

    <!-- 2. Total Kegiatan -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Kegiatan</span>
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline justify-between">
        <div class="text-3xl font-extrabold text-slate-900 tracking-tight">24</div>
        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">
          Semester Ini
        </span>
      </div>
      <p class="text-[11px] text-slate-400 mt-1">Acara akademik & seminar terbit</p>
    </div>

    <!-- 3. Presensi Hari Ini -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Presensi Hari Ini</span>
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline justify-between">
        <div class="text-3xl font-extrabold text-slate-900 tracking-tight">342</div>
        <span class="text-xs font-semibold text-emerald-600 flex items-center gap-1">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
          Live Sync
        </span>
      </div>
      <p class="text-[11px] text-slate-400 mt-1">Mahasiswa berhasil check-in</p>
    </div>

    <!-- 4. Rata-rata Kehadiran -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
      <div class="flex items-center justify-between">
        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Rata-rata Kehadiran</span>
        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center border border-purple-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
          </svg>
        </div>
      </div>
      <div class="mt-4 flex items-baseline justify-between">
        <div class="text-3xl font-extrabold text-slate-900 tracking-tight">94.8%</div>
        <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-md">
          Sangat Baik
        </span>
      </div>
      <p class="text-[11px] text-slate-400 mt-1">Rasio partisipasi peserta</p>
    </div>

  </div>

  <!-- ======================================================== -->
  <!-- 2. BAGIAN BAWAH: TABEL LOG AKTIVITAS PRESENSI TERBARU    -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
    
    <!-- Table Header -->
    <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <h3 class="text-base font-bold text-slate-900 tracking-tight">Log Aktivitas Presensi Terbaru</h3>
        <p class="text-xs text-slate-400 mt-0.5">Riwayat transaksi pemindaian QR code yang baru saja tervalidasi</p>
      </div>

      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          Realtime Feed
        </span>
      </div>
    </div>

    <!-- Data Table (3 Baris Data Dummy Lengkap) -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
            <th class="py-3.5 px-6">Mahasiswa</th>
            <th class="py-3.5 px-6">NIM</th>
            <th class="py-3.5 px-6">Kegiatan</th>
            <th class="py-3.5 px-6">Waktu Scan</th>
            <th class="py-3.5 px-6">Status Kehadiran</th>
            <th class="py-3.5 px-6 text-right">Metode Validasi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          
          <!-- Baris Dummy 1 -->
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-4 px-6">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-cyan-100 text-cyan-800 font-bold text-xs flex items-center justify-center shrink-0">
                  MZ
                </div>
                <div>
                  <div class="font-bold text-slate-900">Muhammad Zidan Al-Fatih</div>
                  <div class="text-[11px] text-slate-400">Teknik Informatika</div>
                </div>
              </div>
            </td>
            <td class="py-4 px-6 font-mono text-slate-700 font-semibold">2110511042</td>
            <td class="py-4 px-6 font-medium text-slate-800">Seminar Nasional Artificial Intelligence 2026</td>
            <td class="py-4 px-6 text-slate-600">
              <span class="inline-flex items-center gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
                08:52:14 WIB (3 mnt lalu)
              </span>
            </td>
            <td class="py-4 px-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Tepat Waktu
              </span>
            </td>
            <td class="py-4 px-6 text-right">
              <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600 bg-emerald-50/60 px-2.5 py-1 rounded-lg">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                QR Dinamis + Geofence
              </span>
            </td>
          </tr>

          <!-- Baris Dummy 2 -->
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-4 px-6">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-800 font-bold text-xs flex items-center justify-center shrink-0">
                  AR
                </div>
                <div>
                  <div class="font-bold text-slate-900">Anindya Rizky Paramitha</div>
                  <div class="text-[11px] text-slate-400">Sistem Informasi</div>
                </div>
              </div>
            </td>
            <td class="py-4 px-6 font-mono text-slate-700 font-semibold">2210512019</td>
            <td class="py-4 px-6 font-medium text-slate-800">Seminar Nasional Artificial Intelligence 2026</td>
            <td class="py-4 px-6 text-slate-600">
              <span class="inline-flex items-center gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
                08:58:40 WIB (7 mnt lalu)
              </span>
            </td>
            <td class="py-4 px-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Tepat Waktu
              </span>
            </td>
            <td class="py-4 px-6 text-right">
              <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600 bg-emerald-50/60 px-2.5 py-1 rounded-lg">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                QR Dinamis + Geofence
              </span>
            </td>
          </tr>

          <!-- Baris Dummy 3 -->
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-4 px-6">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-800 font-bold text-xs flex items-center justify-center shrink-0">
                  FA
                </div>
                <div>
                  <div class="font-bold text-slate-900">Fajar Adriansyah Nugraha</div>
                  <div class="text-[11px] text-slate-400">Teknik Informatika</div>
                </div>
              </div>
            </td>
            <td class="py-4 px-6 font-mono text-slate-700 font-semibold">2010511088</td>
            <td class="py-4 px-6 font-medium text-slate-800">Workshop Pemrograman Web Modern</td>
            <td class="py-4 px-6 text-slate-600">
              <span class="inline-flex items-center gap-1.5 font-medium">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
                09:16:02 WIB (15 mnt lalu)
              </span>
            </td>
            <td class="py-4 px-6">
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
                Terlambat
              </span>
            </td>
            <td class="py-4 px-6 text-right">
              <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Verifikasi Manual Panitia
              </span>
            </td>
          </tr>

        </tbody>
      </table>
    </div>

  </section>

@endsection

