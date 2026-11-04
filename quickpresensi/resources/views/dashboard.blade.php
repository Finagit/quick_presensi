@extends('layouts.admin')

@section('title', 'QuickPresensi - Dashboard Admin')
@section('page-title', 'Dashboard Utama')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-1 bg-slate-900 rounded-xl p-6 text-white flex flex-col justify-between shadow-sm border border-slate-800">
      <div class="space-y-3">
        <span class="inline-block px-3 py-1 bg-slate-800 rounded-full text-xs font-semibold text-cyan-400 border border-slate-700">
          Panel Administrator
        </span>
        <h2 class="text-2xl font-bold tracking-tight text-white leading-snug">
          Kelola pendaftaran dan kehadiran peserta kegiatan
        </h2>
        <p class="text-slate-300 text-sm leading-relaxed">
          Pantau seluruh aktivitas kegiatan, validasi kehadiran peserta, dan kelola presensi secara real-time.
        </p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=QuickPresensi" alt="QR Dummy" class="w-32 h-32 mt-4 bg-white p-2 rounded-lg shadow" />
      </div>

      <div class="pt-4">
        <a 
          href="/kegiatan" 
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold text-xs shadow transition active:scale-95"
        >
          <span>Kelola Kegiatan</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
          </svg>
        </a>
      </div>
    </div>

    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-600">TOTAL PESERTA</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +12%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">1,248</div>
            <p class="text-xs text-slate-400 mt-0.5">Peserta terdaftar aktif</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 34 C 25 34, 30 18, 50 24 C 70 30, 80 12, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-600">TOTAL PENGGUNA</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +8%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">856</div>
            <p class="text-xs text-slate-400 mt-0.5">Peserta & panitia terdaftar</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 32 C 20 28, 35 36, 55 18 C 75 8, 85 16, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-600">TOTAL KEGIATAN</span>
          <span class="text-xs font-medium text-cyan-600 bg-cyan-50 px-2 py-0.5 rounded-full">
            4 Aktif
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">32</div>
            <p class="text-xs text-slate-400 mt-0.5">Kegiatan telah diselenggarakan</p>
          </div>
          <div class="text-slate-300">
            <svg class="w-20 h-10" viewBox="0 0 100 40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 30 C 25 35, 40 20, 60 22 C 75 24, 85 12, 95 6"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="bg-white rounded-xl p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition">
        <div class="flex items-center justify-between text-slate-500">
          <span class="text-xs font-bold uppercase tracking-wider text-slate-600">TINGKAT KEHADIRAN</span>
          <span class="text-xs font-medium text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full">
            +2.4%
          </span>
        </div>
        <div class="flex items-end justify-between mt-3">
          <div>
            <div class="text-3xl font-extrabold text-slate-800 tracking-tight">94.6%</div>
            <p class="text-xs text-slate-400 mt-0.5">Rata-rata kehadiran peserta</p>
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
