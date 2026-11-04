@extends('layouts.admin')

@section('title', 'QuickPresensi - Dashboard Admin')
@section('page-title', 'Dashboard Utama')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Kolom Kiri: Selamat Datang -->
    <div class="lg:col-span-1 bg-indigo-500 rounded-xl p-6 text-white flex flex-col justify-between space-y-6 shadow-sm">
      <div class="space-y-3">
        <span class="inline-block px-3 py-1 bg-indigo-600/60 rounded-full text-xs font-medium tracking-wide">
          Panel Administrator
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight leading-snug">
          Selamat Datang, Admin
        </h2>
        <p class="text-indigo-100 text-sm leading-relaxed">
          Pantau ringkasan kehadiran mahasiswa dan kelola seluruh jadwal serta aktivitas presensi kampus secara terpadu.
        </p>
      </div>

      <div>
        <a 
          href="/kegiatan" 
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white text-indigo-600 font-semibold text-sm shadow hover:bg-indigo-50 active:scale-95 transition"
        >
          <span>Kelola Kegiatan</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
          </svg>
        </a>
      </div>
    </div>

    <!-- Kolom Kanan: 4 Kartu Statistik -->
    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

      <!-- Kartu 1: Total Pendaftar -->
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-semibold uppercase tracking-wider">Total Pendaftar</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +12%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">1,248</div>
            <p class="text-xs text-slate-400 mt-0.5">Pendaftar baru semester ini</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 34 C 25 34, 30 18, 50 24 C 70 30, 80 12, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Kartu 2: Total Pengguna -->
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-semibold uppercase tracking-wider">Total Pengguna</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +8%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">856</div>
            <p class="text-xs text-slate-400 mt-0.5">Mahasiswa & panitia aktif</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 32 C 20 28, 35 36, 55 18 C 75 8, 85 16, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Kartu 3: Total Kegiatan -->
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-semibold uppercase tracking-wider">Total Kegiatan</span>
          <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">
            4 Aktif
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">32</div>
            <p class="text-xs text-slate-400 mt-0.5">Seminar & presensi terlaksana</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 30 C 25 35, 40 20, 60 22 C 75 24, 85 12, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Kartu 4: Tingkat Kehadiran -->
      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-semibold uppercase tracking-wider">Tingkat Kehadiran</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +2.4%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">94.6%</div>
            <p class="text-xs text-slate-400 mt-0.5">Rata-rata kehadiran valid</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 35 C 20 30, 40 28, 60 16 C 75 10, 85 14, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

    </div>

  </div>
@endsection
