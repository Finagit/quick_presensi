@extends('layouts.admin')

@section('title', 'KuickPresensi - Dashboard Utama')
@section('page-title', 'Dashboard Utama')
@section('body-bg', 'bg-[#040817]')
@section('wrapper-bg', 'bg-[#040817]')
@section('main-bg', 'bg-[#040817]')
@section('content-padding', 'p-3.5 sm:p-5 lg:p-6')

@section('styles')
<style>
  header {
    background-color: #040817 !important;
    border-color: rgba(30, 58, 138, 0.3) !important;
  }
  header h1, header .text-slate-900, header .text-slate-800 {
    color: #ffffff !important;
  }
  header .text-slate-600, header .text-slate-400 {
    color: #94a3b8 !important;
  }

  @keyframes floatSlow {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-10px) rotate(1.5deg); }
  }
  @keyframes floatReverse {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(8px) rotate(-1.5deg); }
  }
  @keyframes pulseGlow {
    0%, 100% { opacity: 0.35; transform: scale(1); }
    50% { opacity: 0.75; transform: scale(1.04); }
  }
  @keyframes particleFloat1 {
    0% { transform: translateY(0) scale(0.85); opacity: 0.3; }
    50% { transform: translateY(-18px) scale(1.15); opacity: 0.85; }
    100% { transform: translateY(0) scale(0.85); opacity: 0.3; }
  }
  @keyframes particleFloat2 {
    0% { transform: translateY(0) scale(1); opacity: 0.4; }
    50% { transform: translateY(-24px) scale(1.3); opacity: 0.9; }
    100% { transform: translateY(0) scale(1); opacity: 0.4; }
  }

  .animate-float-slow {
    animation: floatSlow 6s ease-in-out infinite;
  }
  .animate-float-reverse {
    animation: floatReverse 7s ease-in-out infinite;
  }
  .animate-pulse-glow {
    animation: pulseGlow 5s ease-in-out infinite;
  }
  .animate-particle-1 {
    animation: particleFloat1 5.5s ease-in-out infinite;
  }
  .animate-particle-2 {
    animation: particleFloat2 7s ease-in-out 1.2s infinite;
  }
  .bg-radial-grid {
    background-image: radial-gradient(rgba(34, 211, 238, 0.22) 1.2px, transparent 1.2px);
    background-size: 20px 20px;
  }
</style>
@endsection

@section('content')
  <div class="relative text-white overflow-hidden space-y-5 sm:space-y-6">

    <!-- Efek Dekorasi Cahaya Latar Belakang -->
    <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-gradient-to-br from-blue-700/25 via-cyan-600/15 to-transparent rounded-full blur-[100px] pointer-events-none animate-pulse-glow"></div>
    <div class="absolute top-1/2 -right-32 w-[650px] h-[650px] bg-gradient-to-tl from-indigo-700/20 via-blue-600/15 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-cyan-500/15 rounded-full blur-[90px] pointer-events-none"></div>

    <div class="absolute bottom-4 right-4 w-48 h-48 bg-radial-grid opacity-30 pointer-events-none"></div>
    <div class="absolute top-10 left-8 w-36 h-36 bg-radial-grid opacity-20 pointer-events-none"></div>

    <div class="absolute top-20 right-1/4 w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-400/30 via-blue-700/40 to-slate-950/80 border border-cyan-400/20 shadow-[0_0_20px_rgba(34,211,238,0.2)] pointer-events-none animate-float-slow"></div>
    <div class="absolute bottom-32 left-16 w-8 h-8 rounded-full bg-gradient-to-br from-blue-400/30 to-slate-950 border border-blue-400/20 shadow-[0_0_15px_rgba(59,130,246,0.2)] pointer-events-none animate-float-reverse"></div>
    <div class="absolute top-1/3 left-1/4 w-2 h-2 rounded-full bg-cyan-400/80 shadow-[0_0_8px_rgba(34,211,238,0.8)] pointer-events-none animate-particle-1"></div>
    <div class="absolute top-2/3 right-1/3 w-2.5 h-2.5 rounded-full bg-blue-400/70 shadow-[0_0_8px_rgba(96,165,250,0.8)] pointer-events-none animate-particle-2"></div>

    <!-- ======================================================== -->
    <!-- 1. HERO BANNER UTAMA (Welcome Back)                      -->
    <!-- ======================================================== -->
    <div class="w-full bg-gradient-to-br from-[#070f26]/95 via-[#0b1739]/90 to-[#050b1a]/95 border border-cyan-500/20 backdrop-blur-xl rounded-2xl sm:rounded-3xl p-5 sm:p-8 lg:p-10 relative overflow-hidden shadow-[0_20px_50px_rgba(2,6,23,0.8)]">
      
      <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 right-1/3 w-80 h-80 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute top-4 right-4 w-32 h-32 bg-radial-grid opacity-20 pointer-events-none"></div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center relative z-10">
        
        <div class="lg:col-span-7 space-y-3.5 sm:space-y-4">
          <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
            Welcome Back, <span class="text-cyan-400">Admin!</span> 👋
          </h2>

          <p class="text-base sm:text-lg font-semibold text-cyan-400 tracking-wide">
            Ready to make every moment count?
          </p>

          <p class="text-slate-300 text-xs sm:text-sm leading-relaxed max-w-xl">
            Selamat datang di <strong class="text-white font-semibold">KuickPresensi</strong>, your smart attendance solution! 🚀<br>
            Hadir dengan teknologi QR Code, KuickPresensi memudahkan proses pencatatan kehadiran menjadi lebih cepat, praktis, dan efisien. Tidak perlu lagi proses presensi yang rumit—cukup scan QR Code, kehadiran tercatat dengan mudah!
          </p>

          <p class="text-xs sm:text-sm font-semibold text-cyan-400 flex items-center gap-1.5 pt-1">
            <span>🚀</span>
            <span>KuickPresensi — Scan Smarter, Manage Better, Stay Productive! 💙</span>
          </p>

          <div class="pt-2">
            <a 
              href="/kegiatan" 
              class="min-h-[44px] inline-flex items-center gap-2.5 px-6 py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-xs sm:text-sm shadow-[0_0_25px_rgba(34,211,238,0.4)] hover:shadow-[0_0_35px_rgba(34,211,238,0.6)] transition-all transform active:scale-95 group"
            >
              <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h3v1h-3zM20 14h1v3h-1z"/>
              </svg>
              <span>Kelola Kegiatan</span>
              <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
              </svg>
            </a>
          </div>
        </div>

        <div class="lg:col-span-5 flex flex-col items-center justify-center relative mt-4 lg:mt-0">
          
          <div class="relative flex flex-col items-center justify-center py-4 w-full max-w-[280px] sm:max-w-[320px]">
            
            <div class="absolute -top-4 -left-4 w-10 h-10 rounded-full bg-gradient-to-tr from-cyan-500/30 to-blue-900/60 border border-cyan-400/30 backdrop-blur-sm shadow-[0_0_20px_rgba(34,211,238,0.25)] animate-float-slow"></div>
            <div class="absolute top-10 -right-6 w-14 h-14 rounded-full bg-gradient-to-br from-blue-500/30 via-slate-900/80 to-slate-950 border border-blue-400/20 backdrop-blur-sm shadow-[0_0_25px_rgba(59,130,246,0.25)] animate-float-reverse"></div>
            <div class="absolute bottom-2 -left-3 w-6 h-6 rounded-full bg-gradient-to-br from-cyan-400/40 to-blue-950 border border-cyan-300/30 shadow-[0_0_15px_rgba(34,211,238,0.3)] animate-particle-2"></div>

            <div class="relative z-10 animate-float-slow flex flex-col items-center">
              
              <div class="w-44 h-44 sm:w-56 sm:h-56 rounded-3xl bg-[#07132e]/90 border-2 border-cyan-400 p-4 sm:p-5 shadow-[0_0_35px_rgba(34,211,238,0.45)] backdrop-blur-xl relative flex flex-col items-center justify-center">
                <span class="absolute -top-1.5 -left-1.5 w-5 h-5 border-t-2 border-l-2 border-cyan-300 rounded-tl-lg shadow-[0_0_10px_rgba(34,211,238,0.8)]"></span>
                <span class="absolute -top-1.5 -right-1.5 w-5 h-5 border-t-2 border-r-2 border-cyan-300 rounded-tr-lg shadow-[0_0_10px_rgba(34,211,238,0.8)]"></span>
                <span class="absolute -bottom-1.5 -left-1.5 w-5 h-5 border-b-2 border-l-2 border-cyan-300 rounded-bl-lg shadow-[0_0_10px_rgba(34,211,238,0.8)]"></span>
                <span class="absolute -bottom-1.5 -right-1.5 w-5 h-5 border-b-2 border-r-2 border-cyan-300 rounded-br-lg shadow-[0_0_10px_rgba(34,211,238,0.8)]"></span>

                <svg class="w-full h-full text-white drop-shadow-[0_0_12px_rgba(34,211,238,0.6)]" viewBox="0 0 100 100" fill="currentColor">
                  <rect x="8" y="8" width="30" height="30" rx="6" fill="none" stroke="currentColor" stroke-width="7" />
                  <rect x="17" y="17" width="12" height="12" rx="3" fill="#22d3ee" />
                  <rect x="62" y="8" width="30" height="30" rx="6" fill="none" stroke="currentColor" stroke-width="7" />
                  <rect x="71" y="17" width="12" height="12" rx="3" fill="#22d3ee" />
                  <rect x="8" y="62" width="30" height="30" rx="6" fill="none" stroke="currentColor" stroke-width="7" />
                  <rect x="17" y="71" width="12" height="12" rx="3" fill="#22d3ee" />
                  <rect x="46" y="10" width="8" height="8" rx="2" fill="#22d3ee" />
                  <rect x="46" y="24" width="8" height="8" rx="2" fill="currentColor" />
                  <rect x="10" y="46" width="8" height="8" rx="2" fill="#22d3ee" />
                  <rect x="24" y="46" width="8" height="8" rx="2" fill="currentColor" />
                  <rect x="46" y="46" width="8" height="8" rx="2" fill="#22d3ee" />
                  <rect x="60" y="46" width="8" height="8" rx="2" fill="currentColor" />
                  <rect x="74" y="46" width="8" height="8" rx="2" fill="#22d3ee" />
                  <rect x="88" y="46" width="8" height="8" rx="2" fill="currentColor" />
                  <rect x="46" y="60" width="8" height="8" rx="2" fill="currentColor" />
                  <rect x="62" y="62" width="12" height="12" rx="3" fill="#22d3ee" />
                  <rect x="80" y="62" width="12" height="26" rx="3" fill="currentColor" />
                  <rect x="62" y="80" width="12" height="8" rx="2" fill="currentColor" />
                  <rect x="46" y="74" width="8" height="14" rx="2" fill="#22d3ee" />
                </svg>
              </div>

              <div class="-mt-3 z-20 px-5 py-1 rounded-full bg-[#0a1533] border border-cyan-400/60 shadow-[0_0_15px_rgba(34,211,238,0.4)] text-xs font-bold tracking-wider text-white">
                KuickPresensi
              </div>
            </div>

            <div class="relative -mt-5 w-full flex flex-col items-center">
              <div class="w-44 h-9 rounded-[100%] bg-gradient-to-b from-cyan-400/40 via-blue-600/30 to-blue-950/80 border-2 border-cyan-400/60 shadow-[0_0_35px_rgba(34,211,238,0.6)] backdrop-blur-sm z-0"></div>
              <div class="-mt-5 w-60 h-11 rounded-[100%] bg-gradient-to-b from-blue-700/40 via-slate-900/80 to-slate-950 border border-blue-500/40 shadow-[0_15px_40px_rgba(6,182,212,0.35)] -z-10"></div>
              <div class="absolute -bottom-3 w-64 h-12 bg-cyan-500/20 blur-xl rounded-full -z-20"></div>
            </div>

          </div>

        </div>

      </div>

    </div>

    <!-- ======================================================== -->
    <!-- 2. KARTU STATISTIK UTAMA (Lebih Informatif & Lengkap)     -->
    <!-- ======================================================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">

      <!-- 1. TOTAL PESERTA (Cyan Theme) -->
      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-cyan-500/40 rounded-2xl p-4 sm:p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between space-y-3">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-400/30 text-cyan-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(34,211,238,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </div>
            <div>
              <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL PESERTA</span>
              <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalPeserta ?? 0) }}</div>
            </div>
          </div>

          <!-- Rincian Informasi Pendukung -->
          <div class="mt-3 pt-2.5 border-t border-cyan-500/15 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                <span>Tepat Waktu:</span>
              </span>
              <span class="font-bold text-cyan-300">{{ number_format($presensiHadir ?? 0) }} Org</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Terlambat:</span>
              </span>
              <span class="font-bold text-amber-300">{{ number_format($presensiTerlambat ?? 0) }} Org</span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-between border-t border-slate-800/60">
          <span class="text-[11px] font-bold text-cyan-400 flex items-center gap-1">
            <span>↑</span> +12% vs lalu
          </span>
          <div class="w-24 h-8 text-cyan-400">
            <svg class="w-full h-full" viewBox="0 0 120 40" fill="none">
              <defs>
                <linearGradient id="cyanGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#22d3ee" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="#22d3ee" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0 32 C 30 35, 45 18, 70 24 C 95 30, 105 12, 120 8 L 120 40 L 0 40 Z" fill="url(#cyanGrad)"/>
              <path d="M0 32 C 30 35, 45 18, 70 24 C 95 30, 105 12, 120 8" stroke="#22d3ee" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- 2. TOTAL PENGGUNA (Purple Theme) -->
      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-purple-500/40 rounded-2xl p-4 sm:p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between space-y-3">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-400/30 text-purple-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(168,85,247,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
              </svg>
            </div>
            <div>
              <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL PENGGUNA</span>
              <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalPengguna ?? 0) }}</div>
            </div>
          </div>

          <!-- Informasi Pendukung Pengguna -->
          <div class="mt-3 pt-2.5 border-t border-purple-500/15 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                <span>Role Peserta:</span>
              </span>
              <span class="font-bold text-purple-300">{{ number_format($totalPesertaRole ?? 0) }} Akun</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
                <span>Role Admin:</span>
              </span>
              <span class="font-bold text-indigo-300">{{ number_format($totalAdminRole ?? 1) }} Akun</span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-between border-t border-slate-800/60">
          <span class="text-[11px] font-bold text-purple-400 flex items-center gap-1">
            <span>↑</span> +8% vs lalu
          </span>
          <div class="w-24 h-8 text-purple-400">
            <svg class="w-full h-full" viewBox="0 0 120 40" fill="none">
              <defs>
                <linearGradient id="purpleGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#c084fc" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="#c084fc" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0 34 C 25 30, 45 36, 65 20 C 85 10, 100 18, 120 8 L 120 40 L 0 40 Z" fill="url(#purpleGrad)"/>
              <path d="M0 34 C 25 30, 45 36, 65 20 C 85 10, 100 18, 120 8" stroke="#c084fc" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- 3. TOTAL KEGIATAN (Emerald Theme) -->
      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-emerald-500/40 rounded-2xl p-4 sm:p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between space-y-3">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(16,185,129,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <div>
              <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL KEGIATAN</span>
              <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalKegiatan ?? 0) }}</div>
            </div>
          </div>

          <!-- Informasi Pendukung Kegiatan -->
          <div class="mt-3 pt-2.5 border-t border-emerald-500/15 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Sesi Aktif:</span>
              </span>
              <span class="font-bold text-emerald-300">{{ number_format($kegiatanAktif ?? 0) }} Sesi</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                <span>Telah Selesai:</span>
              </span>
              <span class="font-bold text-slate-300">{{ number_format($kegiatanSelesai ?? 0) }} Sesi</span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-between border-t border-slate-800/60">
          <span class="text-[11px] font-bold text-emerald-400 flex items-center gap-1">
            <span>↑</span> +4% vs lalu
          </span>
          <div class="w-24 h-8 text-emerald-400">
            <svg class="w-full h-full" viewBox="0 0 120 40" fill="none">
              <defs>
                <linearGradient id="emeraldGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#34d399" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="#34d399" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0 30 C 25 35, 50 18, 70 24 C 90 28, 105 14, 120 6 L 120 40 L 0 40 Z" fill="url(#emeraldGrad)"/>
              <path d="M0 30 C 25 35, 50 18, 70 24 C 90 28, 105 14, 120 6" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- 4. TINGKAT KEHADIRAN (Amber Theme) -->
      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-amber-500/40 rounded-2xl p-4 sm:p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between space-y-3">
        <div>
          <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-400/30 text-amber-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(245,158,11,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TINGKAT KEHADIRAN</span>
              <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ $tingkatKehadiran ?? 100 }}%</div>
            </div>
          </div>

          <!-- Informasi Pendukung Tingkat Kehadiran -->
          <div class="mt-3 pt-2.5 border-t border-amber-500/15 space-y-1.5">
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                <span>Rasio Valid:</span>
              </span>
              <span class="font-bold text-cyan-300">{{ $presensiHadir ?? 0 }}/{{ $totalPresensi ?? 0 }} Presensi</span>
            </div>
            <div class="flex items-center justify-between text-[11px]">
              <span class="text-slate-400 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                <span>Performa:</span>
              </span>
              <span class="font-bold text-amber-300">
                @if(($tingkatKehadiran ?? 0) >= 85)
                  Sangat Baik ⭐
                @elseif(($tingkatKehadiran ?? 0) >= 60)
                  Cukup Baik 👍
                @else
                  Perlu Evaluasi ⚠️
                @endif
              </span>
            </div>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-between border-t border-slate-800/60">
          <span class="text-[11px] font-bold text-amber-400 flex items-center gap-1">
            <span>↑</span> +2.4% vs lalu
          </span>
          <div class="w-24 h-8 text-amber-400">
            <svg class="w-full h-full" viewBox="0 0 120 40" fill="none">
              <defs>
                <linearGradient id="amberGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#fbbf24" stop-opacity="0.4"/>
                  <stop offset="100%" stop-color="#fbbf24" stop-opacity="0"/>
                </linearGradient>
              </defs>
              <path d="M0 35 C 30 32, 50 26, 75 14 C 95 8, 110 12, 120 6 L 120 40 L 0 40 Z" fill="url(#amberGrad)"/>
              <path d="M0 35 C 30 32, 50 26, 75 14 C 95 8, 110 12, 120 6" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>

    </div>

    <!-- ======================================================== -->
    <!-- 3. SECTION: GRAFIK & ANALITIK KEHADIRAN PESERTA          -->
    <!-- ======================================================== -->
    <div class="w-full bg-gradient-to-br from-[#070f26]/95 via-[#0b1739]/90 to-[#050b1a]/95 border border-cyan-500/20 backdrop-blur-xl rounded-2xl sm:rounded-3xl p-5 sm:p-7 relative overflow-hidden shadow-[0_20px_50px_rgba(2,6,23,0.8)] space-y-6">
      
      <!-- Efek Cahaya Halus di Pojok Grafik -->
      <div class="absolute -top-20 -right-20 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>

      <!-- Header Grafik: Judul & Toggle Filter Harian / Mingguan -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-blue-500/15 relative z-10">
        <div>
          <div class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full bg-cyan-500/10 border border-cyan-400/30 text-cyan-400 text-[11px] font-semibold mb-1">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
            <span>Analitik Presensi Real-Time</span>
          </div>
          <h3 class="text-lg sm:text-xl font-extrabold text-white tracking-tight flex items-center gap-2">
            <span>Grafik Statistik Kehadiran</span>
          </h3>
          <p class="text-xs text-slate-300 mt-0.5">
            Pantau tren kehadiran peserta per sesi berdasarkan data harian atau mingguan dari database.
          </p>
        </div>

        <!-- Filter Periode (Harian vs Mingguan) -->
        <div class="flex items-center p-1 bg-[#040817]/90 rounded-xl border border-blue-500/30 shadow-inner shrink-0 self-start sm:self-auto">
          <button 
            type="button" 
            id="btnChartHarian" 
            onclick="switchChartPeriod('harian')"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer flex items-center gap-1.5"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Harian (7 Hari)</span>
          </button>
          <button 
            type="button" 
            id="btnChartMingguan" 
            onclick="switchChartPeriod('mingguan')"
            class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all duration-200 cursor-pointer flex items-center gap-1.5"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/>
            </svg>
            <span>Mingguan (4 Minggu)</span>
          </button>
        </div>
      </div>

      <!-- Grid Grafik: 8 Cols (Line Area Chart) + 4 Cols (Donut & Status Breakdown) -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 relative z-10">
        
        <!-- Kolom Kiri: Tren Fluktuasi Presensi (8 Cols) -->
        <div class="lg:col-span-8 bg-[#09132b]/80 border border-blue-500/20 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-lg">
          
          <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
              <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TREN FLUKTUASI KEHADIRAN</span>
              <span class="text-[11px] text-cyan-400 font-medium" id="chartPeriodSubtitle">7 Hari Terakhir</span>
            </div>

            <!-- Legend Badge Kustom -->
            <div class="flex items-center gap-3 text-xs">
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.8)]"></span>
                <span class="text-slate-300 font-semibold text-[11px]">Tepat Waktu</span>
              </div>
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.8)]"></span>
                <span class="text-slate-300 font-semibold text-[11px]">Terlambat</span>
              </div>
              <div class="flex items-center gap-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-400"></span>
                <span class="text-slate-300 font-semibold text-[11px]">Total Presensi</span>
              </div>
            </div>
          </div>

          <!-- Canvas Container -->
          <div class="relative w-full h-64 sm:h-72">
            <canvas id="attendanceTrendChart"></canvas>
          </div>
        </div>

        <!-- Kolom Kanan: Donut Chart & Komposisi Status (4 Cols) -->
        <div class="lg:col-span-4 bg-[#09132b]/80 border border-blue-500/20 rounded-2xl p-4 sm:p-5 flex flex-col justify-between shadow-lg space-y-4">
          
          <div>
            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">KOMPOSISI STATUS PRESENSI</span>
            <p class="text-[11px] text-slate-400 mt-0.5">Perbandingan peserta tepat waktu vs keterlambatan</p>
          </div>

          <!-- Donut Canvas Container -->
          <div class="relative w-full h-44 sm:h-48 flex items-center justify-center">
            <canvas id="attendanceStatusDonut"></canvas>
            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
              <span class="text-2xl sm:text-3xl font-black text-white leading-none">{{ number_format($totalPresensi ?? 0) }}</span>
              <span class="text-[10px] uppercase font-bold text-slate-400 mt-1">Total Presensi</span>
            </div>
          </div>

          <!-- Rincian Parameter Kehadiran -->
          <div class="space-y-2 pt-2 border-t border-blue-500/15">
            <div class="flex items-center justify-between text-xs p-2 rounded-xl bg-cyan-500/10 border border-cyan-400/20">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-cyan-400 shadow-[0_0_8px_rgba(34,211,238,0.8)]"></span>
                <span class="text-slate-200 font-semibold">Tepat Waktu</span>
              </div>
              <span class="font-extrabold text-cyan-300">{{ number_format($presensiHadir ?? 0) }} ({{ $totalPresensi > 0 ? round(($presensiHadir / $totalPresensi) * 100) : 0 }}%)</span>
            </div>

            <div class="flex items-center justify-between text-xs p-2 rounded-xl bg-amber-500/10 border border-amber-400/20">
              <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-400 shadow-[0_0_8px_rgba(251,191,36,0.8)]"></span>
                <span class="text-slate-200 font-semibold">Terlambat</span>
              </div>
              <span class="font-extrabold text-amber-300">{{ number_format($presensiTerlambat ?? 0) }} ({{ $totalPresensi > 0 ? round(($presensiTerlambat / $totalPresensi) * 100) : 0 }}%)</span>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-400 px-1 pt-1">
              <span>Rata-rata/Kegiatan:</span>
              <span class="text-slate-200 font-bold">{{ $totalKegiatan > 0 ? round($totalPresensi / $totalKegiatan, 1) : 0 }} Kehadiran</span>
            </div>
          </div>

        </div>

      </div>

    </div>

    <!-- ======================================================== -->
    <!-- 4. FOOTER DASHBOARD (Follow Us - Media Sosial Resmi)     -->
    <!-- ======================================================== -->
    <footer class="pt-6 sm:pt-8 pb-4 border-t border-cyan-500/20 relative z-10">
      <x-social-media title="Follow Us" />
    </footer>

  </div>

  <!-- Chart.js Script dengan Fallback Otomatis -->
  <script src="{{ asset('js/chart.min.js') }}"></script>
  <script>
    if (typeof Chart === 'undefined') {
      document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
    }
  </script>

  <!-- Skrip Inisialisasi Grafik Kehadiran Interaktif -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Data Harian dari Database
      const dailyLabels = @json($dailyLabels);
      const dailyHadir = @json($dailyHadir);
      const dailyTerlambat = @json($dailyTerlambat);
      const dailyTotal = @json($dailyTotal);

      // Data Mingguan dari Database
      const weeklyLabels = @json($weeklyLabels);
      const weeklyHadir = @json($weeklyHadir);
      const weeklyTerlambat = @json($weeklyTerlambat);
      const weeklyTotal = @json($weeklyTotal);

      // 1. Inisialisasi Line Area Chart (Tren Fluktuasi)
      const ctxTrend = document.getElementById('attendanceTrendChart').getContext('2d');

      // Buat Gradien Warna Neon Cyan & Amber
      const cyanGradient = ctxTrend.createLinearGradient(0, 0, 0, 260);
      cyanGradient.addColorStop(0, 'rgba(34, 211, 238, 0.45)');
      cyanGradient.addColorStop(1, 'rgba(34, 211, 238, 0.0)');

      const amberGradient = ctxTrend.createLinearGradient(0, 0, 0, 260);
      amberGradient.addColorStop(0, 'rgba(251, 191, 36, 0.35)');
      amberGradient.addColorStop(1, 'rgba(251, 191, 36, 0.0)');

      const trendChart = new Chart(ctxTrend, {
        type: 'line',
        data: {
          labels: dailyLabels,
          datasets: [
            {
              label: 'Tepat Waktu',
              data: dailyHadir,
              borderColor: '#22d3ee',
              backgroundColor: cyanGradient,
              borderWidth: 2.5,
              tension: 0.38,
              fill: true,
              pointBackgroundColor: '#22d3ee',
              pointBorderColor: '#07132e',
              pointBorderWidth: 2,
              pointRadius: 4,
              pointHoverRadius: 6,
            },
            {
              label: 'Terlambat',
              data: dailyTerlambat,
              borderColor: '#fbbf24',
              backgroundColor: amberGradient,
              borderWidth: 2.5,
              tension: 0.38,
              fill: true,
              pointBackgroundColor: '#fbbf24',
              pointBorderColor: '#07132e',
              pointBorderWidth: 2,
              pointRadius: 4,
              pointHoverRadius: 6,
            },
            {
              label: 'Total Presensi',
              data: dailyTotal,
              borderColor: '#818cf8',
              borderWidth: 2,
              borderDash: [5, 5],
              tension: 0.38,
              fill: false,
              pointBackgroundColor: '#818cf8',
              pointBorderColor: '#07132e',
              pointBorderWidth: 2,
              pointRadius: 3,
              pointHoverRadius: 5,
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          interaction: {
            mode: 'index',
            intersect: false,
          },
          plugins: {
            legend: {
              display: false // Menggunakan kustom legend HTML di atas
            },
            tooltip: {
              backgroundColor: 'rgba(7, 19, 46, 0.95)',
              borderColor: 'rgba(34, 211, 238, 0.4)',
              borderWidth: 1,
              titleColor: '#ffffff',
              titleFont: { weight: 'bold', size: 12 },
              bodyColor: '#e2e8f0',
              bodyFont: { size: 11 },
              padding: 10,
              cornerRadius: 12,
              displayColors: true,
              boxPadding: 4,
            }
          },
          scales: {
            x: {
              grid: {
                color: 'rgba(255, 255, 255, 0.05)',
                drawBorder: false,
              },
              ticks: {
                color: '#94a3b8',
                font: { size: 11, weight: '500' }
              }
            },
            y: {
              beginAtZero: true,
              suggestedMax: Math.max(...dailyTotal, 5) + 2,
              grid: {
                color: 'rgba(255, 255, 255, 0.05)',
                drawBorder: false,
              },
              ticks: {
                color: '#94a3b8',
                font: { size: 11, weight: '500' },
                precision: 0,
                stepSize: 1
              }
            }
          }
        }
      });

      // 2. Inisialisasi Donut Chart (Komposisi Status)
      const ctxDonut = document.getElementById('attendanceStatusDonut').getContext('2d');
      const totalHadirVal = {{ (int) ($presensiHadir ?? 0) }};
      const totalTerlambatVal = {{ (int) ($presensiTerlambat ?? 0) }};
      const hasAnyData = (totalHadirVal + totalTerlambatVal) > 0;

      const donutChart = new Chart(ctxDonut, {
        type: 'doughnut',
        data: {
          labels: ['Tepat Waktu', 'Terlambat'],
          datasets: [{
            data: hasAnyData ? [totalHadirVal, totalTerlambatVal] : [1, 0],
            backgroundColor: hasAnyData 
              ? ['#22d3ee', '#fbbf24'] 
              : ['rgba(34, 211, 238, 0.2)', 'rgba(251, 191, 36, 0.1)'],
            borderColor: '#07132e',
            borderWidth: 3,
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '74%',
          plugins: {
            legend: { display: false },
            tooltip: {
              enabled: hasAnyData,
              backgroundColor: 'rgba(7, 19, 46, 0.95)',
              borderColor: 'rgba(34, 211, 238, 0.4)',
              borderWidth: 1,
              titleColor: '#ffffff',
              bodyColor: '#e2e8f0',
              padding: 10,
              cornerRadius: 10,
              callbacks: {
                label: function(context) {
                  const val = context.raw || 0;
                  const total = totalHadirVal + totalTerlambatVal;
                  const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                  return ` ${context.label}: ${val} (${pct}%)`;
                }
              }
            }
          }
        }
      });

      // 3. Logika Pergantian Periode (Harian vs Mingguan)
      window.switchChartPeriod = function(period) {
        const btnHarian = document.getElementById('btnChartHarian');
        const btnMingguan = document.getElementById('btnChartMingguan');
        const subtitle = document.getElementById('chartPeriodSubtitle');

        if (period === 'harian') {
          // Tombol Aktif Harian
          btnHarian.className = "px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer flex items-center gap-1.5";
          btnMingguan.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all duration-200 cursor-pointer flex items-center gap-1.5";
          subtitle.textContent = "7 Hari Terakhir";

          trendChart.data.labels = dailyLabels;
          trendChart.data.datasets[0].data = dailyHadir;
          trendChart.data.datasets[1].data = dailyTerlambat;
          trendChart.data.datasets[2].data = dailyTotal;
          trendChart.options.scales.y.suggestedMax = Math.max(...dailyTotal, 5) + 2;
        } else {
          // Tombol Aktif Mingguan
          btnMingguan.className = "px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-200 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer flex items-center gap-1.5";
          btnHarian.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white transition-all duration-200 cursor-pointer flex items-center gap-1.5";
          subtitle.textContent = "4 Minggu Terakhir";

          trendChart.data.labels = weeklyLabels;
          trendChart.data.datasets[0].data = weeklyHadir;
          trendChart.data.datasets[1].data = weeklyTerlambat;
          trendChart.data.datasets[2].data = weeklyTotal;
          trendChart.options.scales.y.suggestedMax = Math.max(...weeklyTotal, 5) + 2;
        }
        trendChart.update();
      };
    });
  </script>
@endsection
