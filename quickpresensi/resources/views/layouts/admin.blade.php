<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard - QuickPresensi')</title>

  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            navy: {
              900: '#0a0f1c',
              800: '#111827',
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>

  @yield('styles')
</head>
<body class="@yield('body-bg', 'bg-slate-50') text-slate-800 antialiased overflow-x-hidden">

  <!-- ======================================================== -->
  <!-- WRAPPER UTAMA: min-h-screen flex bg-slate-900            -->
  <!-- ======================================================== -->
  <div class="min-h-screen flex @yield('wrapper-bg', 'bg-slate-900') overflow-x-hidden w-full">

    <!-- ======================================================== -->
    <!-- SIDEBAR (Kiri, w-64, dark navy/slate-900, teks putih)    -->
    <!-- hidden md:flex flex-col                                  -->
    <!-- ======================================================== -->
    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shrink-0 border-r border-slate-800 h-screen sticky top-0 z-30 shadow-xl">
      
      <!-- Logo Teks 'QuickPresensi Admin' -->
      <div class="h-16 px-6 border-b border-slate-800/80 flex items-center gap-3 shrink-0">
        <div class="w-9 h-9 rounded-xl bg-cyan-500/10 border border-cyan-500/30 p-1.5 flex items-center justify-center shrink-0">
          <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
        </div>
        <div class="font-extrabold text-base tracking-tight text-white flex items-center gap-1.5">
          <span>QuickPresensi</span>
          <span class="text-xs px-2 py-0.5 rounded-md bg-cyan-500/20 text-cyan-400 font-bold">Admin</span>
        </div>
      </div>

      <!-- Daftar Menu Navigasi & Logout -->
      <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 min-h-0">
        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">
          Menu Navigasi
        </div>

        <!-- 1. Dashboard -->
        <a 
          href="/dashboard" 
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('dashboard') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('dashboard') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span>Dashboard</span>
        </a>

        @if(Auth::check() && Auth::user()->isSuperAdmin())
          <!-- Khusus Super Admin: Panel Kendali Eksekutif -->
          <a 
            href="/superadmin" 
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->is('superadmin*') ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40 shadow-[0_0_15px_rgba(245,158,11,0.2)]' : 'text-amber-400 hover:text-amber-200 hover:bg-amber-500/10 border border-amber-500/20' }}"
          >
            <span class="text-base">👑</span>
            <span>Panel Super Admin</span>
          </a>
        @endif

        <!-- 2. Manajemen Kegiatan -->
        <a 
          href="/kegiatan" 
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('kegiatan*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('kegiatan*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
          <span>Manajemen Kegiatan</span>
        </a>

        <!-- 3. Monitoring Pengguna -->
        <a 
          href="/monitoring-pengguna" 
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('monitoring-pengguna*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('monitoring-pengguna*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
          <span>Monitoring Pengguna</span>
        </a>

        <!-- 4. Data Peserta -->
        <a 
          href="/peserta" 
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('peserta*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('peserta*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <span>Data Peserta</span>
        </a>

        <!-- 4. Laporan Rekap -->
        <a 
          href="/rekap" 
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('rekap*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('rekap*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
          </svg>
          <span>Laporan Rekap</span>
        </a>

        <!-- 5. Layar QR (Akses Cepat) -->
        <a 
          href="{{ route('layar-qr') }}" 
          target="_blank"
          class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-slate-800/60 transition"
        >
          <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
          </svg>
          <span>Layar QR Proyektor</span>
        </a>

        <!-- 6. Logout (Tepat setelah menu navigasi) -->
        <div class="pt-3 border-t border-slate-800/80 mt-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition cursor-pointer"
            >
              <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              <span>Logout</span>
            </button>
          </form>
        </div>
      </nav>

      <!-- Sidebar Profil Admin (Menempel di Posisi Paling Bawah dengan mt-auto) -->
      <div class="mt-auto shrink-0 p-4 border-t border-slate-800 bg-slate-950/60">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black' }} text-sm flex items-center justify-center shrink-0 shadow">
            @if(Auth::user() && Auth::user()->isSuperAdmin())
              👑
            @else
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            @endif
          </div>
          <div class="truncate">
            <div class="text-xs font-bold text-white truncate flex items-center gap-1">
              <span>{{ Auth::user()->name ?? 'Administrator' }}</span>
            </div>
            <div class="text-[10px] {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'text-amber-400 font-semibold' : 'text-cyan-400' }} truncate">
              {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin (Owner)' : (Auth::user()->instansi ?? Auth::user()->email ?? 'admin@quickpresensi.id') }}
            </div>
          </div>
        </div>
      </div>
    </aside>

    <!-- ======================================================== -->
    <!-- MOBILE DRAWER (Off-Canvas untuk Layar HP)                -->
    <!-- ======================================================== -->
    <div 
      id="mobileSidebarBackdrop" 
      onclick="toggleMobileSidebar()" 
      class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"
    ></div>

    <aside 
      id="mobileSidebar" 
      class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-white z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col shadow-2xl"
    >
      <div class="h-16 px-4 sm:px-5 border-b border-slate-800 flex items-center justify-between">
        <div class="flex items-center gap-2 min-w-0">
          <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain shrink-0">
          <span class="text-base font-bold text-white truncate">QuickPresensi Admin</span>
        </div>
        <button onclick="toggleMobileSidebar()" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/80 transition" aria-label="Tutup Menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <!-- Mobile Nav & Logout -->
      <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 min-h-0">
        <a href="/dashboard" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('dashboard') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-200 hover:bg-slate-800' }}">
          <span>Dashboard</span>
        </a>
        @if(Auth::check() && Auth::user()->isSuperAdmin())
          <a href="/superadmin" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-amber-300 hover:bg-slate-800 bg-amber-500/10 border border-amber-500/30 transition">
            <span>👑 Panel Super Admin</span>
          </a>
        @endif
        <a href="/kegiatan" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('kegiatan*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-200 hover:bg-slate-800' }}">
          <span>Manajemen Kegiatan</span>
        </a>
        <a href="/monitoring-pengguna" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('monitoring-pengguna*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-200 hover:bg-slate-800' }}">
          <span>Monitoring Pengguna</span>
        </a>
        <a href="/peserta" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('peserta*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-200 hover:bg-slate-800' }}">
          <span>Data Peserta</span>
        </a>
        <a href="/rekap" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('rekap*') ? 'bg-cyan-500/15 text-cyan-300 font-bold border border-cyan-500/30' : 'text-slate-200 hover:bg-slate-800' }}">
          <span>Laporan Rekap</span>
        </a>
        <a href="{{ route('layar-qr') }}" target="_blank" class="min-h-[44px] flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-slate-800 transition">
          <span>Layar QR Proyektor</span>
        </a>

        <!-- Logout (Tepat setelah navigasi) -->
        <div class="pt-3 border-t border-slate-800 mt-3">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full min-h-[44px] flex items-center justify-center gap-2 py-2.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-xs font-bold transition">
              <svg class="w-4 h-4 text-rose-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              <span>Logout</span>
            </button>
          </form>
        </div>
      </nav>

      <!-- Profil Admin Mobile (Menempel di Posisi Paling Bawah dengan mt-auto) -->
      <div class="mt-auto shrink-0 p-4 border-t border-slate-800 bg-slate-950/60">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black' }} text-sm flex items-center justify-center shrink-0 shadow">
            @if(Auth::user() && Auth::user()->isSuperAdmin())
              👑
            @else
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            @endif
          </div>
          <div class="min-w-0 flex-1">
            <div class="text-xs font-bold text-white truncate flex items-center gap-1.5">
              <span>{{ Auth::user()->name ?? 'Administrator' }}</span>
              @if(Auth::user() && Auth::user()->isSuperAdmin())
                <span class="px-1.5 py-0.5 rounded text-[9px] font-black bg-amber-500/30 text-amber-300 border border-amber-500/40">OWNER</span>
              @endif
            </div>
            <div class="text-[10px] text-slate-400 truncate">
              {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin / Pemilik' : (Auth::user()->role_label ?? 'Administrator Sistem') }}
            </div>
          </div>
        </div>
      </div>
    </aside>

    <!-- ======================================================== -->
    <!-- BAGIAN KANAN (Main Wrapper: flex-1 flex flex-col)        -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden @yield('main-bg', 'bg-slate-50')">
      
      <!-- TOPBAR (Atas): h-16, putih, shadow-sm, px-3 sm:px-6     -->
      <header class="h-16 bg-white shadow-sm flex justify-between items-center px-3 sm:px-6 sticky top-0 z-20 border-b border-slate-100">
        
        <!-- Sisi Kiri: Tombol Hamburger Menu Mobile -->
        <div class="flex items-center gap-2 sm:gap-3 min-w-0">
          <button 
            type="button" 
            onclick="toggleMobileSidebar()" 
            class="md:hidden w-10 h-10 flex items-center justify-center rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none shrink-0"
            aria-label="Toggle Menu"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <div class="truncate">
            <h1 class="text-sm sm:text-lg font-bold text-slate-900 leading-tight truncate">
              @yield('page-title', 'Dashboard Admin')
            </h1>
          </div>
        </div>

        <!-- Sisi Kanan: Profil Admin (Nama & Foto Profil Dummy) -->
        <div class="flex items-center gap-2.5 sm:gap-4 shrink-0">
          <div class="text-right hidden sm:block">
            <div class="text-xs font-bold text-slate-800 leading-tight">
              {{ Auth::user()->name ?? 'Administrator' }}
            </div>
            <span class="inline-block text-[10px] font-semibold text-slate-400">
              {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin (Owner)' : (Auth::user()->instansi ?? 'Admin QuickPresensi') }}
            </span>
          </div>

          <!-- Foto Profil Dummy / Avatar Estetik -->
          <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-slate-900 text-cyan-400 p-0.5 border-2 border-slate-200 shadow-sm flex items-center justify-center overflow-hidden shrink-0">
            <img 
              src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=0a0f1c&color=22d3ee&bold=true" 
              alt="Avatar Admin" 
              class="w-full h-full object-cover rounded-full"
            />
          </div>
        </div>

      </header>

      <!-- Area Konten Utama (Ditampilkan Tepat 1 Kali) -->
      <div class="@yield('content-padding', 'p-3.5 sm:p-5 lg:p-6') flex-1 overflow-x-hidden min-w-0">
        <div class="w-full space-y-5 sm:space-y-6">
          @yield('content')
        </div>
      </div>

    </div>

  </div>

  <script>
    function toggleMobileSidebar() {
      const sidebar = document.getElementById('mobileSidebar');
      const backdrop = document.getElementById('mobileSidebarBackdrop');
      
      const isOpen = !sidebar.classList.contains('-translate-x-full');
      if (isOpen) {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      } else {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      }
    }
  </script>

  @yield('scripts')

</body>
</html>
