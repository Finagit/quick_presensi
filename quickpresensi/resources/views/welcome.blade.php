<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>QuickPresensi - Sistem Presensi QR Code Modern & Otomatis</title>
  
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            brand: {
              dark: '#0B101E',
              navy: '#121B2F',
              deepBlue: '#1A2747',
              cyan: '#06B6D4',
              accentBlue: '#2563EB',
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

    /* Animasi SVG Gelombang (Infinite Wave Flow) */
    .waves {
      position: relative;
      width: 100%;
      height: 12vh;
      min-height: 90px;
      max-height: 160px;
    }

    .parallax > use {
      animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
    }
    .parallax > use:nth-child(1) {
      animation-delay: -2s;
      animation-duration: 8s;
    }
    .parallax > use:nth-child(2) {
      animation-delay: -3s;
      animation-duration: 12s;
    }
    .parallax > use:nth-child(3) {
      animation-delay: -4s;
      animation-duration: 16s;
    }
    .parallax > use:nth-child(4) {
      animation-delay: -5s;
      animation-duration: 22s;
    }

    @keyframes move-forever {
      0% {
        transform: translate3d(-90px, 0, 0);
      }
      100% { 
        transform: translate3d(85px, 0, 0);
      }
    }

    @media (max-width: 768px) {
      .waves {
        height: 80px;
        min-height: 80px;
      }
    }
  </style>
</head>
<body class="bg-gradient-to-br from-[#0B101E] via-[#121B2F] to-[#1A2747] text-slate-100 min-h-screen flex flex-col justify-between relative overflow-x-hidden antialiased selection:bg-cyan-500 selection:text-slate-900">

  <!-- Ambient Glow Efek Visual Mewah -->
  <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-blue-600/15 rounded-full blur-[130px] pointer-events-none -z-10"></div>
  <div class="absolute top-1/3 left-1/4 w-80 h-80 bg-cyan-500/10 rounded-full blur-[110px] pointer-events-none -z-10"></div>
  <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-600/15 rounded-full blur-[140px] pointer-events-none -z-10"></div>

  <!-- Navbar (Header Glassmorphism) -->
  <header class="sticky top-0 z-50 w-full backdrop-blur-md bg-[#0B101E]/60 border-b border-white/10 px-4 sm:px-8 py-3.5 transition-all duration-300">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
      
      <!-- Brand Logo & Nama -->
      <a href="{{ url('/') }}" class="flex items-center gap-3 group">
        <img 
          src="{{ asset('img/logo.png') }}?v={{ filemtime(public_path('img/logo.png')) }}" 
          alt="QuickPresensi Logo" 
          class="w-10 h-10 object-contain rounded-xl shadow-md border border-white/10 transition-transform duration-300 group-hover:scale-105"
        />
        <div class="flex items-center gap-2">
          <span class="text-xl font-extrabold text-white tracking-tight group-hover:text-cyan-300 transition-colors">QuickPresensi</span>
          <span class="hidden sm:inline-block px-2 py-0.5 text-[10px] font-bold text-cyan-300 bg-cyan-950/60 border border-cyan-800/60 rounded-full uppercase tracking-wider">SaaS</span>
        </div>
      </a>

      <!-- Menu Aksi Autentikasi -->
      <nav class="flex items-center gap-3">
        @auth
          @if(Auth::user()->role === 'admin')
            <a 
              href="{{ route('kegiatan.index') }}" 
              class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-950 bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 shadow-lg shadow-cyan-500/20 hover:scale-105 transition-all duration-200"
            >
              Panel Admin
            </a>
          @else
            <a 
              href="{{ route('scanner.index') }}" 
              class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-950 bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 shadow-lg shadow-cyan-500/20 hover:scale-105 transition-all duration-200"
            >
              Scan Presensi
            </a>
          @endif
        @else
          <!-- Tombol Login (Outline Putih Estetik) -->
          <a 
            href="{{ route('login') }}" 
            class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-semibold text-white border border-white/30 hover:border-white hover:bg-white/10 transition-all duration-200 shadow-sm"
          >
            Login
          </a>

          <!-- Tombol Register (Solid Biru Terang / Cyan Mencolok) -->
          <a 
            href="{{ route('register') }}" 
            class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-950 bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 shadow-lg shadow-cyan-500/25 hover:shadow-cyan-500/40 hover:scale-105 active:scale-95 transition-all duration-200 flex items-center gap-1.5"
          >
            <span>Register</span>
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
          </a>
        @endauth
      </nav>

    </div>
  </header>

  <!-- Hero Section (Tengah Layar) -->
  <main class="relative z-20 flex-1 flex flex-col items-center justify-center px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center max-w-5xl mx-auto">
    
    <!-- Badge Pill -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cyan-950/70 border border-cyan-500/30 text-cyan-300 text-xs sm:text-sm font-medium mb-8 backdrop-blur-sm shadow-inner shadow-cyan-500/10">
      <span class="flex h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
      <span>Generasi Baru Presensi QR Pintar & GPS Geolocation</span>
    </div>

    <!-- Heading Utama (Besar, Tebal & Gradasi Elegan) -->
    <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-white tracking-tight leading-[1.15] max-w-4xl mx-auto">
      Sistem Presensi QR Code <br class="hidden sm:inline">
      <span class="bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400 bg-clip-text text-transparent drop-shadow-sm">Modern & Otomatis</span>
    </h1>

    <!-- Sub-judul (Abu-abu Terang / Slate-300) -->
    <p class="mt-6 text-base sm:text-lg lg:text-xl text-slate-300 max-w-2xl mx-auto leading-relaxed font-normal">
      Solusi presensi digital instan untuk kegiatan, event, divisi, dan seminar tanpa antrean panjang. Dilengkapi verifikasi radius GPS dan keamanan Dynamic Smart QR Token.
    </p>

    <!-- Tombol Aksi Utama (CTA) -->
    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4 w-full max-w-md mx-auto">
      @auth
        @if(Auth::user()->role === 'admin')
          <a 
            href="{{ route('kegiatan.index') }}" 
            class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-bold text-slate-950 bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400 hover:from-cyan-300 hover:to-blue-300 shadow-xl shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:scale-105 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2.5 group"
          >
            <span>Buka Dashboard Kegiatan</span>
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </a>
        @else
          <a 
            href="{{ route('scanner.index') }}" 
            class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-bold text-slate-950 bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400 hover:from-cyan-300 hover:to-blue-300 shadow-xl shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:scale-105 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2.5 group"
          >
            <span>Buka Scanner Kamera</span>
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </a>
        @endif
      @else
        <a 
          href="{{ route('register') }}" 
          class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-bold text-slate-950 bg-gradient-to-r from-cyan-400 via-sky-300 to-blue-400 hover:from-cyan-300 hover:to-blue-300 shadow-xl shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:scale-105 active:scale-95 transition-all duration-300 flex items-center justify-center gap-2.5 group"
        >
          <span>Mulai Sekarang</span>
          <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>

        <a 
          href="{{ route('login') }}" 
          class="w-full sm:w-auto px-8 py-4 rounded-2xl text-base font-semibold text-white bg-white/5 hover:bg-white/10 border border-white/20 hover:border-white/40 backdrop-blur-md hover:scale-105 active:scale-95 transition-all duration-300 flex items-center justify-center"
        >
          Masuk ke Portal
        </a>
      @endauth
    </div>

    <!-- Fitur Unggulan (Glassmorphism Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 sm:mt-20 w-full max-w-4xl text-left">
      <!-- Card 1: Dynamic Smart QR -->
      <div class="p-6 rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-md hover:border-cyan-500/40 hover:bg-white/[0.07] transition-all duration-300 group shadow-lg">
        <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/20 flex items-center justify-center text-cyan-400 mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white group-hover:text-cyan-300 transition-colors">Dynamic Smart QR</h3>
        <p class="text-sm text-slate-300 mt-2 leading-relaxed">
          Kode QR otomatis refresh berkala dengan token unik anti-screenshot untuk mencegah kecurangan kehadiran.
        </p>
      </div>

      <!-- Card 2: Radius Geolocation -->
      <div class="p-6 rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-md hover:border-cyan-500/40 hover:bg-white/[0.07] transition-all duration-300 group shadow-lg">
        <div class="w-12 h-12 rounded-xl bg-sky-500/10 border border-sky-500/20 flex items-center justify-center text-sky-400 mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white group-hover:text-sky-300 transition-colors">Geofencing Radius</h3>
        <p class="text-sm text-slate-300 mt-2 leading-relaxed">
          Pengecekan presisi koordinat GPS peserta untuk memastikan kehadiran fisik tepat berada di lokasi kegiatan.
        </p>
      </div>

      <!-- Card 3: Rekap & Export Excel -->
      <div class="p-6 rounded-2xl bg-white/[0.04] border border-white/10 backdrop-blur-md hover:border-cyan-500/40 hover:bg-white/[0.07] transition-all duration-300 group shadow-lg">
        <div class="w-12 h-12 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-blue-400 mb-4 group-hover:scale-110 transition-transform">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
        </div>
        <h3 class="text-lg font-bold text-white group-hover:text-blue-300 transition-colors">Rekap & Export Excel</h3>
        <p class="text-sm text-slate-300 mt-2 leading-relaxed">
          Data absensi tersimpan terisolasi per kegiatan, lengkap dengan status kehadiran dan ekspor spreadsheet satu-klik.
        </p>
      </div>
    </div>

  </main>

  <!-- Animasi SVG Gelombang (Waves) Multi-layer di Bagian Bawah Layar -->
  <div class="w-full overflow-hidden leading-none z-10 pointer-events-none mt-auto">
    <svg 
      class="waves w-full h-[60px] sm:h-[110px] -mb-1" 
      xmlns="http://www.w3.org/2000/svg" 
      xmlns:xlink="http://www.w3.org/1999/xlink" 
      viewBox="0 24 150 28" 
      preserveAspectRatio="none" 
      shape-rendering="auto"
    >
      <defs>
        <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
      </defs>
      <g class="parallax">
        <!-- Lapis 1 (Transparansi Paling Lembut) -->
        <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(14, 165, 233, 0.12)" />
        <!-- Lapis 2 -->
        <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(56, 189, 248, 0.20)" />
        <!-- Lapis 3 -->
        <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(6, 182, 212, 0.30)" />
        <!-- Lapis 4 (Paling Pekat Menyatu dengan Footer / Dasar) -->
        <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(11, 16, 30, 0.85)" />
      </g>
    </svg>

    <!-- Footer Copyright Sederhana & Elegan -->
    <footer class="bg-[#0B101E]/90 py-5 text-center text-xs text-slate-400 border-t border-white/5 pointer-events-auto">
      <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p>&copy; {{ date('Y') }} QuickPresensi. Sistem Presensi Terintegrasi.</p>
        <div class="flex items-center gap-4 text-slate-400 text-xs">
          <a href="{{ route('login') }}" class="hover:text-cyan-400 transition-colors">Portal Masuk</a>
          <span class="text-slate-600">&bull;</span>
          <a href="{{ route('register') }}" class="hover:text-cyan-400 transition-colors">Pendaftaran Akun</a>
        </div>
      </div>
    </footer>
  </div>

</body>
</html>