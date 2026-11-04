@extends('layouts.admin')

@section('title', 'QuickPresensi - Dashboard Admin')
@section('page-title', 'Dashboard Utama')

@section('content')
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-1 bg-slate-900 rounded-xl p-6 text-white flex flex-col justify-between shadow-sm border border-slate-800 relative">
      <div>
        <h2 class="text-2xl font-bold mb-2">Welcome Back, Admin! 👋</h2>
        <p class="text-lg font-semibold text-cyan-400 mb-4">Ready to make every moment count?</p>
        <p class="mb-4 text-slate-300">Selamat datang di KuickPresensi, your smart attendance solution! 🚀<br>Hadir dengan teknologi QR Code, KuickPresensi memudahkan proses pencatatan kehadiran menjadi lebih cepat, praktis, dan efisien. Tidak perlu lagi proses presensi yang rumit—cukup scan QR Code, kehadiran tercatat dengan mudah!</p>
        <ul class="space-y-2 mb-4 text-sm text-slate-200">
          <li>✨ <b>Fast & Easy</b> — Presensi lebih cepat hanya dengan sekali scan.</li>
          <li>📱 <b>Smart Attendance</b> — Solusi presensi digital yang praktis dan modern.</li>
          <li>📊 <b>Effortless Management</b> — Kelola dan pantau data kehadiran dalam satu platform.</li>
          <li>🔒 <b>Organized & Reliable</b> — Data kehadiran lebih terstruktur dan mudah dikelola.</li>
        </ul>
        <p class="font-bold text-cyan-400">KuickPresensi — Scan Smarter, Manage Better, Stay Productive! 💙</p>

        <div class="absolute -top-6 -right-6 lg:static lg:mt-6 bg-slate-800/50 p-6 rounded-2xl border border-slate-700/50 backdrop-blur-sm shadow-[0_0_30px_rgba(34,211,238,0.2)] flex flex-col items-center justify-center w-fit">
          <div class="w-20 h-20 text-cyan-400">
            <svg class="w-full h-full stroke-cyan-400 drop-shadow-md" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
              <rect x="5.5" y="5.5" width="2" height="2" fill="currentColor"/>
              <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
              <rect x="16.5" y="5.5" width="2" height="2" fill="currentColor"/>
              <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
              <rect x="5.5" y="16.5" width="2" height="2" fill="currentColor"/>
              <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h3v1h-3zM20 14h1v3h-1zM10.5 4h.01M10.5 8h.01M10.5 12h.01M10.5 16h.01M10.5 20h.01M4 10.5h.01M8 10.5h.01M16 10.5h.01M20 10.5h.01"/>
            </svg>
          </div>
          <span class="mt-3 text-xs font-bold text-cyan-400 bg-cyan-400/10 px-3 py-1 rounded-full tracking-wider">● SCAN READY</span>
        </div>
      </div>

      <div class="pt-6">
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
