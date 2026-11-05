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

  <!-- Flatpickr CSS (Indonesian Datepicker Format DD-MM-YYYY) -->
  <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
  <style>
    /* Styling Flatpickr agar harmonis dengan tema QuickPresensi */
    .flatpickr-calendar {
      background: #0f172a !important;
      border: 1px solid rgba(56, 189, 248, 0.25) !important;
      box-shadow: 0 15px 35px rgba(2, 6, 23, 0.7) !important;
      border-radius: 1rem !important;
      font-family: inherit !important;
      color: #f8fafc !important;
    }
    .flatpickr-calendar.arrowTop:before, .flatpickr-calendar.arrowTop:after {
      border-bottom-color: #0f172a !important;
    }
    .flatpickr-calendar.arrowBottom:before, .flatpickr-calendar.arrowBottom:after {
      border-top-color: #0f172a !important;
    }
    .flatpickr-months {
      background: #090d16 !important;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
      padding: 0.5rem 0 !important;
    }
    .flatpickr-current-month {
      color: #f8fafc !important;
      font-weight: 700 !important;
    }
    .flatpickr-current-month .flatpickr-monthDropdown-months {
      background: #090d16 !important;
      color: #38bdf8 !important;
      font-weight: 700 !important;
    }
    .flatpickr-weekdays {
      background: #090d16 !important;
    }
    span.flatpickr-weekday {
      color: #94a3b8 !important;
      font-weight: 700 !important;
      font-size: 11px !important;
    }
    .flatpickr-day {
      color: #e2e8f0 !important;
      border-radius: 0.5rem !important;
      font-weight: 600 !important;
      font-size: 12px !important;
    }
    .flatpickr-day:hover {
      background: rgba(56, 189, 248, 0.2) !important;
      border-color: transparent !important;
      color: #38bdf8 !important;
    }
    .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange {
      background: #06b6d4 !important;
      border-color: #06b6d4 !important;
      color: #020617 !important;
      font-weight: 800 !important;
    }
    .flatpickr-day.today {
      border-color: #38bdf8 !important;
      color: #38bdf8 !important;
    }
    .flatpickr-day.prevMonthDay, .flatpickr-day.nextMonthDay {
      color: #475569 !important;
    }
    .flatpickr-months .flatpickr-prev-month, .flatpickr-months .flatpickr-next-month {
      color: #94a3b8 !important;
      fill: #94a3b8 !important;
    }
    .flatpickr-months .flatpickr-prev-month:hover, .flatpickr-months .flatpickr-next-month:hover {
      color: #38bdf8 !important;
      fill: #38bdf8 !important;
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
    <!-- Posisi FIXED di kiri layar, tidak ikut ter-scroll        -->
    <!-- ======================================================== -->
    <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shrink-0 border-r border-slate-800 h-screen fixed inset-y-0 left-0 z-30 shadow-xl">
      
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

      <!-- Sidebar Profil Admin (Menempel di Posisi Paling Bawah dengan mt-auto & Dropdown Menu) -->
      <div class="mt-auto shrink-0 p-3 border-t border-slate-800 bg-slate-950/70 relative">
        
        <!-- Dropup Menu Profil Admin (Muncul ke Atas saat Profil Diklik) -->
        <div 
          id="sidebarProfileDropdown" 
          class="hidden absolute bottom-[calc(100%+0.5rem)] left-2.5 right-2.5 bg-slate-900 border border-slate-700/80 rounded-2xl shadow-[0_-10px_35px_rgba(0,0,0,0.6)] backdrop-blur-xl p-2 z-50 transition-all duration-200"
        >
          <!-- Info Ringkas Pengguna -->
          <div class="px-3 py-2.5 border-b border-slate-800/80 mb-1">
            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-wider">Sedang Masuk Sebagai</p>
            <p class="text-xs font-bold text-white truncate mt-0.5">{{ Auth::user()->name ?? 'Administrator' }}</p>
            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@quickpresensi.id' }}</p>
          </div>

          <!-- Menu Item 1: Profil Saya -->
          <button 
            type="button" 
            onclick="openProfileModal(); closeSidebarProfileDropdown();" 
            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
          >
            <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="flex-1">Profil Saya</span>
          </button>

          <!-- Menu Item 2: Pengaturan Akun -->
          <button 
            type="button" 
            onclick="openAccountSettingsModal(); closeSidebarProfileDropdown();" 
            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
          >
            <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="flex-1">Pengaturan Akun</span>
          </button>

          <div class="my-1 border-t border-slate-800/80"></div>

          <!-- Menu Item 3: Logout -->
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition text-left cursor-pointer"
            >
              <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              <span>Logout</span>
            </button>
          </form>
        </div>

        <!-- Tombol Profil Admin (Bisa Diklik) -->
        <button 
          type="button" 
          id="sidebarProfileBtn" 
          onclick="toggleSidebarProfileDropdown(event)"
          class="w-full flex items-center gap-3 p-2 rounded-xl hover:bg-slate-800/60 focus:bg-slate-800/80 transition text-left cursor-pointer group focus:outline-none"
          aria-expanded="false"
          aria-haspopup="true"
        >
          <div class="w-10 h-10 rounded-xl {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black' }} text-sm flex items-center justify-center shrink-0 shadow group-hover:scale-105 transition-transform">
            @if(Auth::user() && Auth::user()->isSuperAdmin())
              👑
            @else
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            @endif
          </div>
          <div class="truncate flex-1 min-w-0">
            <div class="text-xs font-bold text-white truncate flex items-center gap-1">
              <span>{{ Auth::user()->name ?? 'Administrator' }}</span>
            </div>
            <div class="text-[10px] {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'text-amber-400 font-semibold' : 'text-cyan-400' }} truncate">
              {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin (Owner)' : (Auth::user()->instansi ?? Auth::user()->email ?? 'admin@quickpresensi.id') }}
            </div>
          </div>
          <svg id="sidebarProfileChevron" class="w-4 h-4 text-slate-400 group-hover:text-cyan-300 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
          </svg>
        </button>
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

      <!-- Profil Admin Mobile (Menempel di Posisi Paling Bawah dengan mt-auto & Dropdown) -->
      <div class="mt-auto shrink-0 p-3 border-t border-slate-800 bg-slate-950/70 relative">
        
        <!-- Dropup Menu Profil Mobile -->
        <div 
          id="mobileProfileDropdown" 
          class="hidden absolute bottom-[calc(100%+0.5rem)] left-2 right-2 bg-slate-900 border border-slate-700/80 rounded-2xl shadow-[0_-10px_35px_rgba(0,0,0,0.6)] backdrop-blur-xl p-2 z-50 transition-all duration-200"
        >
          <!-- Info Ringkas Pengguna -->
          <div class="px-3 py-2 border-b border-slate-800/80 mb-1">
            <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-wider">Sedang Masuk Sebagai</p>
            <p class="text-xs font-bold text-white truncate mt-0.5">{{ Auth::user()->name ?? 'Administrator' }}</p>
            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@quickpresensi.id' }}</p>
          </div>

          <!-- Menu Item 1: Profil Saya -->
          <button 
            type="button" 
            onclick="openProfileModal(); closeMobileProfileDropdown(); toggleMobileSidebar();" 
            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
          >
            <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="flex-1">Profil Saya</span>
          </button>

          <!-- Menu Item 2: Pengaturan Akun -->
          <button 
            type="button" 
            onclick="openAccountSettingsModal(); closeMobileProfileDropdown(); toggleMobileSidebar();" 
            class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
          >
            <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="flex-1">Pengaturan Akun</span>
          </button>

          <div class="my-1 border-t border-slate-800/80"></div>

          <!-- Menu Item 3: Logout -->
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition text-left cursor-pointer"
            >
              <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              <span>Logout</span>
            </button>
          </form>
        </div>

        <!-- Tombol Profil Mobile (Bisa Diklik) -->
        <button 
          type="button" 
          id="mobileProfileBtn" 
          onclick="toggleMobileProfileDropdown(event)"
          class="w-full flex items-center gap-3 p-2 rounded-xl hover:bg-slate-800/60 focus:bg-slate-800/80 transition text-left cursor-pointer group focus:outline-none"
          aria-expanded="false"
          aria-haspopup="true"
        >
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
          <svg id="mobileProfileChevron" class="w-4 h-4 text-slate-400 group-hover:text-cyan-300 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
          </svg>
        </button>
      </div>
    </aside>

    <!-- ======================================================== -->
    <!-- BAGIAN KANAN (Main Wrapper: flex-1 flex flex-col)        -->
    <!-- md:ml-64 agar tidak tertutup Sidebar Fixed di kiri       -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 md:ml-64 overflow-x-hidden @yield('main-bg', 'bg-slate-50')">
      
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

        <!-- Sisi Kanan: Profil Admin (Bisa Diklik Dropdown) -->
        <div class="relative shrink-0">
          <button 
            type="button" 
            id="topbarProfileBtn" 
            onclick="toggleTopbarProfileDropdown(event)"
            class="flex items-center gap-2.5 sm:gap-3 p-1.5 sm:px-3 sm:py-2 rounded-xl hover:bg-slate-800/40 focus:bg-slate-800/60 transition text-left cursor-pointer group focus:outline-none"
            aria-expanded="false"
            aria-haspopup="true"
          >
            <div class="text-right hidden sm:block">
              <div class="text-xs font-bold text-slate-800 group-hover:text-cyan-600 leading-tight transition">
                {{ Auth::user()->name ?? 'Administrator' }}
              </div>
              <span class="inline-block text-[10px] font-semibold text-slate-400">
                {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin (Owner)' : (Auth::user()->instansi ?? 'Administrator Sistem') }}
              </span>
            </div>

            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black' }} text-xs sm:text-sm flex items-center justify-center shrink-0 shadow border border-cyan-400/20 group-hover:scale-105 transition-transform">
              @if(Auth::user() && Auth::user()->isSuperAdmin())
                👑
              @else
                {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
              @endif
            </div>

            <svg id="topbarProfileChevron" class="w-4 h-4 text-slate-400 group-hover:text-cyan-500 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <!-- Dropdown Topbar (Muncul ke Bawah) -->
          <div 
            id="topbarProfileDropdown" 
            class="hidden absolute right-0 top-full mt-2 w-60 bg-slate-900 border border-slate-700/80 rounded-2xl shadow-[0_15px_35px_rgba(0,0,0,0.6)] backdrop-blur-xl p-2 z-50 transition-all duration-200"
          >
            <!-- Info Ringkas Pengguna -->
            <div class="px-3 py-2.5 border-b border-slate-800/80 mb-1">
              <p class="text-[10px] font-bold text-cyan-400 uppercase tracking-wider">Sedang Masuk Sebagai</p>
              <p class="text-xs font-bold text-white truncate mt-0.5">{{ Auth::user()->name ?? 'Administrator' }}</p>
              <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->email ?? 'admin@quickpresensi.id' }}</p>
            </div>

            <!-- Menu Item 1: Profil Saya -->
            <button 
              type="button" 
              onclick="openProfileModal(); closeTopbarProfileDropdown();" 
              class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
            >
              <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              <span class="flex-1">Profil Saya</span>
            </button>

            <!-- Menu Item 2: Pengaturan Akun -->
            <button 
              type="button" 
              onclick="openAccountSettingsModal(); closeTopbarProfileDropdown();" 
              class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-slate-800/80 transition text-left cursor-pointer"
            >
              <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <span class="flex-1">Pengaturan Akun</span>
            </button>

            <div class="my-1 border-t border-slate-800/80"></div>

            <!-- Menu Item 3: Logout -->
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button 
                type="submit" 
                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-400 hover:text-white hover:bg-rose-500/20 transition text-left cursor-pointer"
              >
                <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
              </button>
            </form>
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

  <!-- ======================================================== -->
  <!-- MODAL: PROFIL SAYA & PENGATURAN AKUN                     -->
  <!-- ======================================================== -->
  <div id="userProfileModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop gelap blur -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closeProfileModal()"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
      <div class="relative transform overflow-hidden rounded-2xl bg-slate-900 border border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg text-white">
        
        <!-- Header Modal & Switch Tab -->
        <div class="flex items-center justify-between border-b border-slate-800 px-6 py-4 bg-slate-950/60">
          <div class="flex items-center gap-2">
            <button id="tabBtnProfile" onclick="switchProfileTab('profile')" class="px-3.5 py-1.5 rounded-lg text-xs font-bold text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 transition">
              Profil Saya
            </button>
            <button id="tabBtnSettings" onclick="switchProfileTab('settings')" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/60 transition">
              Pengaturan Akun
            </button>
          </div>
          <button type="button" onclick="closeProfileModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>

        <!-- TAB 1: PROFIL SAYA (Tampilan Rincian Profil) -->
        <div id="tabContentProfile" class="p-6 space-y-5">
          <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black' }} text-xl flex items-center justify-center shrink-0 shadow-lg">
              @if(Auth::user() && Auth::user()->isSuperAdmin())
                👑
              @else
                {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
              @endif
            </div>
            <div class="min-w-0 flex-1">
              <h3 class="text-lg font-bold text-white truncate flex items-center gap-2">
                <span>{{ Auth::user()->name ?? 'Administrator' }}</span>
                @if(Auth::user() && Auth::user()->isSuperAdmin())
                  <span class="px-2 py-0.5 rounded text-[10px] font-black bg-amber-500/20 text-amber-300 border border-amber-500/40">OWNER</span>
                @endif
              </h3>
              <p class="text-xs text-cyan-400 mt-0.5 truncate">{{ Auth::user()->email ?? '-' }}</p>
              <p class="text-[11px] text-slate-400 mt-0.5">{{ Auth::user() && Auth::user()->isSuperAdmin() ? 'Super Admin / Pemilik Sistem' : (Auth::user()->role_label ?? 'Administrator Sistem') }}</p>
            </div>
          </div>

          <div class="bg-slate-950/60 rounded-xl p-4 border border-slate-800/80 space-y-3">
            <div class="flex justify-between items-center text-xs">
              <span class="text-slate-400">Instansi / Universitas:</span>
              <span class="font-semibold text-slate-200">{{ Auth::user()->instansi ?? 'Tidak Ditentukan' }}</span>
            </div>
            <div class="flex justify-between items-center text-xs">
              <span class="text-slate-400">Hak Akses (Role):</span>
              <span class="font-semibold {{ Auth::user() && Auth::user()->isSuperAdmin() ? 'text-amber-400' : 'text-cyan-400' }}">{{ strtoupper(Auth::user()->role ?? 'ADMIN') }}</span>
            </div>
            <div class="flex justify-between items-center text-xs">
              <span class="text-slate-400">Status Akun:</span>
              <span class="font-bold text-emerald-400 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Aktif</span>
              </span>
            </div>
          </div>

          <div class="flex items-center justify-end gap-3 pt-2">
            <button type="button" onclick="switchProfileTab('settings')" class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-bold transition shadow-[0_0_15px_rgba(34,211,238,0.3)] cursor-pointer">
              Ubah Profil / Pengaturan
            </button>
            <button type="button" onclick="closeProfileModal()" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition cursor-pointer">
              Tutup
            </button>
          </div>
        </div>

        <!-- TAB 2: PENGATURAN AKUN (Form Edit Nama & Instansi) -->
        <div id="tabContentSettings" class="p-6 space-y-4 hidden">
          <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
              <label class="block text-xs font-bold text-slate-300 mb-1.5">Nama Lengkap</label>
              <input 
                type="text" 
                name="name" 
                value="{{ Auth::user()->name ?? '' }}" 
                required 
                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-white text-xs transition placeholder-slate-500" 
                placeholder="Masukkan nama lengkap"
              >
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-300 mb-1.5">Instansi / Universitas</label>
              <input 
                type="text" 
                name="instansi" 
                value="{{ Auth::user()->instansi ?? '' }}" 
                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/70 border border-slate-700 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 text-white text-xs transition placeholder-slate-500" 
                placeholder="Contoh: Universitas Dian Nuswantoro"
              >
            </div>

            <div>
              <label class="block text-xs font-bold text-slate-300 mb-1.5">Alamat Email (Akun)</label>
              <input 
                type="email" 
                value="{{ Auth::user()->email ?? '' }}" 
                disabled 
                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-800/50 border border-slate-800 text-slate-400 text-xs cursor-not-allowed"
              >
              <p class="text-[10px] text-slate-500 mt-1">Email akun tertaut dengan identitas login sistem.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
              <button type="button" onclick="switchProfileTab('profile')" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition cursor-pointer">
                Kembali
              </button>
              <button type="submit" class="px-4 py-2 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-bold transition shadow-[0_0_15px_rgba(34,211,238,0.3)] cursor-pointer">
                Simpan Perubahan
              </button>
            </div>
          </form>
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

    // Toggle Dropup Profil di Sidebar Desktop
    function toggleSidebarProfileDropdown(event) {
      if (event) event.stopPropagation();
      const dropdown = document.getElementById('sidebarProfileDropdown');
      const chevron = document.getElementById('sidebarProfileChevron');
      if (!dropdown) return;
      
      closeTopbarProfileDropdown();
      closeMobileProfileDropdown();

      const isHidden = dropdown.classList.contains('hidden');
      if (isHidden) {
        dropdown.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
      } else {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    function closeSidebarProfileDropdown() {
      const dropdown = document.getElementById('sidebarProfileDropdown');
      const chevron = document.getElementById('sidebarProfileChevron');
      if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    // Toggle Dropdown Profil di Topbar / Header
    function toggleTopbarProfileDropdown(event) {
      if (event) event.stopPropagation();
      const dropdown = document.getElementById('topbarProfileDropdown');
      const chevron = document.getElementById('topbarProfileChevron');
      if (!dropdown) return;

      closeSidebarProfileDropdown();
      closeMobileProfileDropdown();

      const isHidden = dropdown.classList.contains('hidden');
      if (isHidden) {
        dropdown.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
      } else {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    function closeTopbarProfileDropdown() {
      const dropdown = document.getElementById('topbarProfileDropdown');
      const chevron = document.getElementById('topbarProfileChevron');
      if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    // Toggle Dropup Profil di Mobile Sidebar
    function toggleMobileProfileDropdown(event) {
      if (event) event.stopPropagation();
      const dropdown = document.getElementById('mobileProfileDropdown');
      const chevron = document.getElementById('mobileProfileChevron');
      if (!dropdown) return;

      closeSidebarProfileDropdown();
      closeTopbarProfileDropdown();

      const isHidden = dropdown.classList.contains('hidden');
      if (isHidden) {
        dropdown.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
      } else {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    function closeMobileProfileDropdown() {
      const dropdown = document.getElementById('mobileProfileDropdown');
      const chevron = document.getElementById('mobileProfileChevron');
      if (dropdown && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }

    // Modal Profil Saya & Pengaturan Akun
    function openProfileModal() {
      switchProfileTab('profile');
      const modal = document.getElementById('userProfileModal');
      if (modal) modal.classList.remove('hidden');
    }

    function openAccountSettingsModal() {
      switchProfileTab('settings');
      const modal = document.getElementById('userProfileModal');
      if (modal) modal.classList.remove('hidden');
    }

    function closeProfileModal() {
      const modal = document.getElementById('userProfileModal');
      if (modal) modal.classList.add('hidden');
    }

    function switchProfileTab(tab) {
      const tabProfile = document.getElementById('tabContentProfile');
      const tabSettings = document.getElementById('tabContentSettings');
      const btnProfile = document.getElementById('tabBtnProfile');
      const btnSettings = document.getElementById('tabBtnSettings');

      if (tab === 'profile') {
        tabProfile.classList.remove('hidden');
        tabSettings.classList.add('hidden');
        btnProfile.className = "px-3.5 py-1.5 rounded-lg text-xs font-bold text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 transition";
        btnSettings.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/60 transition";
      } else {
        tabProfile.classList.add('hidden');
        tabSettings.classList.remove('hidden');
        btnProfile.className = "px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-400 hover:text-white hover:bg-slate-800/60 transition";
        btnSettings.className = "px-3.5 py-1.5 rounded-lg text-xs font-bold text-cyan-400 bg-cyan-500/15 border border-cyan-500/30 transition";
      }
    }

    // Tutup dropdown ketika klik di luar atau tekan tombol Escape
    document.addEventListener('click', function(e) {
      const sidebarBtn = document.getElementById('sidebarProfileBtn');
      const sidebarDropdown = document.getElementById('sidebarProfileDropdown');
      if (sidebarDropdown && !sidebarDropdown.contains(e.target) && (!sidebarBtn || !sidebarBtn.contains(e.target))) {
        closeSidebarProfileDropdown();
      }

      const topbarBtn = document.getElementById('topbarProfileBtn');
      const topbarDropdown = document.getElementById('topbarProfileDropdown');
      if (topbarDropdown && !topbarDropdown.contains(e.target) && (!topbarBtn || !topbarBtn.contains(e.target))) {
        closeTopbarProfileDropdown();
      }

      const mobileBtn = document.getElementById('mobileProfileBtn');
      const mobileDropdown = document.getElementById('mobileProfileDropdown');
      if (mobileDropdown && !mobileDropdown.contains(e.target) && (!mobileBtn || !mobileBtn.contains(e.target))) {
        closeMobileProfileDropdown();
      }
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeSidebarProfileDropdown();
        closeTopbarProfileDropdown();
        closeMobileProfileDropdown();
        closeProfileModal();
      }
    });
  </script>

  <!-- Flatpickr JS & Locale Indonesia (Format DD-MM-YYYY) -->
  <script src="{{ asset('js/flatpickr.min.js') }}"></script>
  <script src="{{ asset('js/flatpickr-id.js') }}"></script>
  <script>
    // Buka/Tutup Datepicker saat ikon kalender diklik
    function openDatePicker(inputId) {
      const el = document.getElementById(inputId);
      if (el) {
        if (el._flatpickr) {
          if (el._flatpickr.isOpen) {
            el._flatpickr.close();
          } else {
            el._flatpickr.open();
          }
        } else {
          el.focus();
        }
      }
    }

    // Inisialisasi otomatis Datepicker Indonesia (DD-MM-YYYY) untuk seluruh halaman aplikasi
    function initAppDatepickers() {
      if (typeof flatpickr !== "undefined") {
        if (flatpickr.l10ns && flatpickr.l10ns.id) {
          flatpickr.localize(flatpickr.l10ns.id);
        }

        document.querySelectorAll('.datepicker-id, input[type="date"], input[data-datepicker="indonesia"]').forEach(function(el) {
          if (el._flatpickr) return; // hindari duplikasi

          const existingVal = el.value || el.getAttribute('value') || '';
          
          flatpickr(el, {
            locale: "id",
            altInput: true,
            altFormat: "d-m-Y", // Format tampilan standar Indonesia: Tanggal-Bulan-Tahun (DD-MM-YYYY)
            dateFormat: "Y-m-d", // Format standar database (YYYY-MM-DD)
            defaultDate: existingVal || null,
            altInputClass: "w-full bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition cursor-pointer",
            allowInput: true,
            disableMobile: true
          });
        });
      }
    }

    document.addEventListener("DOMContentLoaded", initAppDatepickers);
  </script>

  @yield('scripts')

</body>
</html>
