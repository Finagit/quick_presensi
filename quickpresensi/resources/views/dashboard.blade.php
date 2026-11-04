@extends('layouts.admin')

@section('title', 'KuickPresensi - Dashboard Utama')
@section('page-title', 'Dashboard Utama')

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
  <div class="relative -m-3.5 sm:-m-5 lg:-m-6 p-3.5 sm:p-5 lg:p-8 min-h-[calc(100vh-4rem)] bg-[#040817] text-white overflow-hidden space-y-5 sm:space-y-6">

    <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-gradient-to-br from-blue-700/25 via-cyan-600/15 to-transparent rounded-full blur-[100px] pointer-events-none animate-pulse-glow"></div>
    <div class="absolute top-1/2 -right-32 w-[650px] h-[650px] bg-gradient-to-tl from-indigo-700/20 via-blue-600/15 to-transparent rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-cyan-500/15 rounded-full blur-[90px] pointer-events-none"></div>

    <div class="absolute bottom-4 right-4 w-48 h-48 bg-radial-grid opacity-30 pointer-events-none"></div>
    <div class="absolute top-10 left-8 w-36 h-36 bg-radial-grid opacity-20 pointer-events-none"></div>

    <div class="absolute top-20 right-1/4 w-12 h-12 rounded-full bg-gradient-to-tr from-cyan-400/30 via-blue-700/40 to-slate-950/80 border border-cyan-400/20 shadow-[0_0_20px_rgba(34,211,238,0.2)] pointer-events-none animate-float-slow"></div>
    <div class="absolute bottom-32 left-16 w-8 h-8 rounded-full bg-gradient-to-br from-blue-400/30 to-slate-950 border border-blue-400/20 shadow-[0_0_15px_rgba(59,130,246,0.2)] pointer-events-none animate-float-reverse"></div>
    <div class="absolute top-1/3 left-1/4 w-2 h-2 rounded-full bg-cyan-400/80 shadow-[0_0_8px_rgba(34,211,238,0.8)] pointer-events-none animate-particle-1"></div>
    <div class="absolute top-2/3 right-1/3 w-2.5 h-2.5 rounded-full bg-blue-400/70 shadow-[0_0_8px_rgba(96,165,250,0.8)] pointer-events-none animate-particle-2"></div>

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

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">

      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-cyan-500/40 rounded-2xl p-4 sm:p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-400/30 text-cyan-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(34,211,238,0.2)]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <div>
            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL PESERTA</span>
            <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalPeserta ?? 1248) }}</div>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
          <span class="text-xs font-bold text-cyan-400 flex items-center gap-1">
            <span>↑</span> +12%
          </span>
          <div class="w-28 h-10 text-cyan-400">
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

      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-purple-500/40 rounded-2xl p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-xl bg-purple-500/15 border border-purple-400/30 text-purple-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(168,85,247,0.2)]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
          </div>
          <div>
            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL PENGGUNA</span>
            <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalPengguna ?? 856) }}</div>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
          <span class="text-xs font-bold text-purple-400 flex items-center gap-1">
            <span>↑</span> +8%
          </span>
          <div class="w-28 h-10 text-purple-400">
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

      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-emerald-500/40 rounded-2xl p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(16,185,129,0.2)]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
          <div>
            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TOTAL KEGIATAN</span>
            <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ number_format($totalKegiatan ?? 32) }}</div>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
          <span class="text-xs font-bold text-emerald-400 flex items-center gap-1">
            <span>↑</span> +4%
          </span>
          <div class="w-28 h-10 text-emerald-400">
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

      <div class="bg-[#09132b]/85 border border-blue-500/20 hover:border-amber-500/40 rounded-2xl p-5 backdrop-blur-md relative overflow-hidden shadow-[0_10px_25px_rgba(2,6,23,0.5)] transition duration-300 group flex flex-col justify-between">
        <div class="flex items-center gap-3">
          <div class="w-11 h-11 rounded-xl bg-amber-500/15 border border-amber-400/30 text-amber-400 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(245,158,11,0.2)]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <span class="text-xs font-bold text-slate-300 uppercase tracking-wider block">TINGKAT KEHADIRAN</span>
            <div class="text-3xl font-extrabold text-white tracking-tight mt-0.5">{{ $tingkatKehadiran ?? 94.6 }}%</div>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
          <span class="text-xs font-bold text-amber-400 flex items-center gap-1">
            <span>↑</span> +2.4%
          </span>
          <div class="w-28 h-10 text-amber-400">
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

  </div>
@endsection
