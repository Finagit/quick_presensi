<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>@yield('title', 'QuickPresensi')</title>
  
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            brand: {
              navy: '#0B1E48',
              blue: '#1E40AF',
              accentBlue: '#2563EB',
              lightBlue: '#EEF2FF',
              emerald: '#10B981',
              mint: '#6EE7B7',
              darkCard: '#1E2538',
            }
          },
          animation: {
            'scan-laser': 'laser 2.5s ease-in-out infinite',
          },
          keyframes: {
            laser: {
              '0%, 100%': { top: '8%' },
              '50%': { top: '88%' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      -webkit-tap-highlight-color: transparent;
    }
    ::-webkit-scrollbar {
      display: none;
    }
  </style>

  @yield('styles')
</head>
<body class="bg-[#040817] text-white antialiased min-h-screen flex flex-col m-0 p-0 overflow-x-hidden selection:bg-cyan-400 selection:text-slate-950">

  <!-- Fullscreen Edge-to-Edge Container -->
  <main class="w-full min-h-screen flex flex-col justify-between relative overflow-hidden bg-[#040817]">

    <!-- ======================================================== -->
    <!-- TOP APP BAR (Sleek Dark Futuristic Header)              -->
    <!-- ======================================================== -->
    <header class="w-full px-4 sm:px-8 lg:px-12 pt-4 pb-3.5 bg-[#040817]/85 backdrop-blur-xl sticky top-0 z-40 border-b border-cyan-500/20 shadow-[0_4px_25px_rgba(2,6,23,0.8)] flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-cyan-500/10 border border-cyan-500/30 p-1 flex items-center justify-center shrink-0 shadow-[0_0_15px_rgba(34,211,238,0.25)]">
          <img src="{{ asset('img/logo.png') }}" alt="Logo KuickPresensi" class="w-full h-full object-contain drop-shadow-sm">
        </div>
        <div>
          <div class="flex items-center gap-2">
            <h1 class="text-base sm:text-lg font-black text-white tracking-tight leading-tight">KuickPresensi</h1>
            <span class="px-2 py-0.5 rounded-md bg-cyan-400/15 text-cyan-300 border border-cyan-400/30 text-[10px] font-bold">Peserta</span>
          </div>
          <p class="text-xs text-slate-400 font-medium">@yield('subtitle', 'Presensi Scanner QR')</p>
        </div>
      </div>

      <div class="flex items-center gap-2.5 sm:gap-4">
        @auth
          <div class="hidden sm:flex flex-col text-right">
            <span class="text-xs font-bold text-white leading-tight">{{ Auth::user()->name }}</span>
            <span class="text-[10px] font-semibold text-cyan-400">{{ Auth::user()->email }}</span>
          </div>

          <span class="flex items-center gap-1.5 px-3 py-1 rounded-full {{ Auth::user()->role === 'admin' || Auth::user()->role === 'superadmin' ? 'bg-blue-500/20 text-blue-300 border border-blue-400/30' : 'bg-emerald-500/15 text-emerald-300 border border-emerald-400/30' }} text-[11px] font-bold">
            <span class="w-2 h-2 rounded-full {{ Auth::user()->role === 'admin' || Auth::user()->role === 'superadmin' ? 'bg-blue-400' : 'bg-emerald-400 animate-pulse' }}"></span>
            {{ ucfirst(Auth::user()->role) }}
          </span>

          <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" title="Logout dari Aplikasi" class="w-9 h-9 rounded-xl bg-slate-900 hover:bg-rose-500/20 hover:text-rose-400 text-slate-400 border border-slate-800 flex items-center justify-center shadow-sm transition cursor-pointer">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 text-xs font-bold shadow-md shadow-cyan-400/20 transition">
            Login
          </a>
        @endauth
      </div>
    </header>

    <!-- Content Section (Full-Width Edge-to-Edge Canvas) -->
    <div class="w-full flex-1 relative z-10 px-4 sm:px-8 lg:px-12 py-6 sm:py-8">
      @yield('content')
    </div>

    <!-- ======================================================== -->
    <!-- BOTTOM NAVIGATION BAR (Khusus Mobile)                   -->
    <!-- ======================================================== -->
    <nav class="fixed bottom-0 left-0 right-0 w-full bg-[#070f26]/90 backdrop-blur-xl border-t border-cyan-500/20 px-4 py-2.5 flex items-center justify-around z-40 sm:hidden shadow-[0_-5px_25px_rgba(2,6,23,0.7)]">
      @auth
        @if(Auth::user()->role === 'peserta')
          <!-- Khusus Peserta: Hanya Scanner -->
          <a href="{{ url('/scanner') }}" class="flex flex-col items-center gap-1 text-[#2563EB] font-bold transition">
            <div class="p-1">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
            </div>
            <span class="text-[10px]">Scanner</span>
          </a>
        @else
          <!-- Khusus Admin: Kegiatan & Rekap (Layar QR diakses via tombol card kegiatan) -->
          <a href="{{ url('/kegiatan') }}" class="flex flex-col items-center gap-1 {{ request()->is('kegiatan*') ? 'text-[#2563EB] font-bold' : 'text-slate-400 hover:text-slate-600 font-semibold' }} transition px-6 py-1">
            <div class="p-1">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <span class="text-[10px]">Kegiatan</span>
          </a>

          <a href="{{ url('/rekap') }}" class="flex flex-col items-center gap-1 {{ request()->is('rekap*') ? 'text-[#2563EB] font-bold' : 'text-slate-400 hover:text-slate-600 font-semibold' }} transition px-6 py-1">
            <div class="p-1">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
            </div>
            <span class="text-[10px]">Rekap</span>
          </a>
        @endif
      @endauth
    </nav>

  </main>

  @yield('scripts')

</body>
</html>

