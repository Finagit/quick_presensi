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
            brand: {
              navy: '#0a0f1c',
              dark: '#0f172a',
              blue: '#2563EB',
              cyan: '#06b6d4',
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
    /* Custom scrollbar halus untuk area konten dan sidebar */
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

  <div class="flex-1 flex min-h-screen">

    <!-- ======================================================== -->
    <!-- 1. SIDEBAR DESKTOP (Kiri, w-64, Navy Gelap bg-[#0a0f1c]) -->
    <!-- ======================================================== -->
    <aside class="w-64 bg-[#0a0f1c] text-white shrink-0 border-r border-slate-800 hidden md:flex flex-col h-screen sticky top-0 z-30">
      
      <!-- Brand Logo Header -->
      <div class="p-6 border-b border-white/10 flex items-center justify-between">
        <a href="{{ route('kegiatan.index') }}" class="flex items-center gap-3 group">
          <div class="w-10 h-10 rounded-xl bg-white/10 p-1.5 border border-white/20 flex items-center justify-center shadow-inner group-hover:scale-105 transition">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
          </div>
          <div>
            <div class="text-base font-black tracking-tight text-white group-hover:text-cyan-400 transition">QuickPresensi</div>
            <div class="text-[10px] font-semibold text-cyan-400 tracking-wider uppercase">Admin Portal</div>
          </div>
        </a>
      </div>

      <!-- Navigasi Menu Sidebar -->
      <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">
          Menu Utama
        </div>

        <!-- Dashboard / Kegiatan -->
        <a 
          href="{{ route('kegiatan.index') }}" 
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold transition {{ request()->is('kegiatan*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('kegiatan*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
          </svg>
          <span>Dashboard Kegiatan</span>
        </a>

        <!-- Rekap / Data Peserta -->
        <a 
          href="{{ url('/rekap') }}" 
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold transition {{ request()->is('rekap*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('rekap*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
          </svg>
          <span>Data Peserta & Rekap</span>
        </a>

        <!-- Layar QR Stand / Proyektor -->
        <a 
          href="{{ route('layar-qr') }}" 
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold transition {{ request()->is('layar-qr*') ? 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 font-bold shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/5' }}"
        >
          <svg class="w-5 h-5 {{ request()->is('layar-qr*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
          </svg>
          <span>Layar QR Proyektor</span>
        </a>

        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider px-3 pt-6 mb-2">
          Preferensi
        </div>

        <!-- Pengaturan -->
        <a 
          href="#pengaturan" 
          onclick="openProfileModal(); return false;" 
          class="flex items-center gap-3 px-3.5 py-3 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/5 transition"
        >
          <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
          <span>Pengaturan Akun</span>
        </a>
      </nav>

      <!-- Sidebar Footer (Profil Mini & Logout) -->
      <div class="p-4 border-t border-white/10 bg-slate-950/40">
        <div class="flex items-center justify-between gap-3">
          <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-black text-sm flex items-center justify-center shrink-0 shadow-md">
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            </div>
            <div class="truncate">
              <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Administrator' }}</div>
              <div class="text-[10px] text-cyan-400 truncate">{{ Auth::user()->email ?? 'admin@quickpresensi.id' }}</div>
            </div>
          </div>

          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              title="Keluar" 
              class="p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 transition"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </button>
          </form>
        </div>
      </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 2. MOBILE DRAWER SIDEBAR (Off-canvas untuk HP)          -->
    <!-- ======================================================== -->
    <div 
      id="mobileSidebarBackdrop" 
      onclick="toggleMobileSidebar()" 
      class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"
    ></div>

    <aside 
      id="mobileSidebar" 
      class="fixed inset-y-0 left-0 w-64 bg-[#0a0f1c] text-white z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col shadow-2xl"
    >
      <div class="p-5 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
          <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain rounded-lg">
          <span class="text-base font-black text-white">QuickPresensi</span>
        </div>
        <button onclick="toggleMobileSidebar()" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <a href="{{ route('kegiatan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('kegiatan*') ? 'bg-cyan-500/15 text-cyan-300 font-bold' : 'text-slate-300 hover:bg-white/5' }}">
          <span>Dashboard Kegiatan</span>
        </a>
        <a href="{{ url('/rekap') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('rekap*') ? 'bg-cyan-500/15 text-cyan-300 font-bold' : 'text-slate-300 hover:bg-white/5' }}">
          <span>Data Peserta & Rekap</span>
        </a>
        <a href="{{ route('layar-qr') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('layar-qr*') ? 'bg-cyan-500/15 text-cyan-300 font-bold' : 'text-slate-300 hover:bg-white/5' }}">
          <span>Layar QR Proyektor</span>
        </a>
        <a href="#pengaturan" onclick="toggleMobileSidebar(); openProfileModal(); return false;" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:bg-white/5">
          <span>Pengaturan Akun</span>
        </a>
      </nav>

      <div class="p-4 border-t border-white/10 bg-slate-950/40">
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-white/10 hover:bg-rose-500/20 text-slate-200 hover:text-rose-300 text-xs font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Keluar dari Akun
          </button>
        </form>
      </div>
    </aside>

    <!-- ======================================================== -->
    <!-- 3. MAIN WRAPPER (Topbar & Content Full-Width)           -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
      
      <!-- TOPBAR (Putih, shadow-sm, Hamburger + Profil Admin) -->
      <header class="h-16 bg-white border-b border-slate-200/80 shadow-sm px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20">
        
        <!-- Sisi Kiri: Tombol Hamburger Mobile + Judul Halaman -->
        <div class="flex items-center gap-3">
          <button 
            type="button" 
            onclick="toggleMobileSidebar()" 
            class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none"
            aria-label="Buka Menu"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>

          <div>
            <h1 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight leading-tight">
              @yield('page-title', 'Dashboard')
            </h1>
            <p class="text-xs text-slate-400 hidden sm:block">
              @yield('page-subtitle', 'Kelola kegiatan dan data kehadiran secara real-time')
            </p>
          </div>
        </div>

        <!-- Sisi Kanan: Indikator Profil Admin & Tombol Cepat -->
        <div class="flex items-center gap-3 sm:gap-4">
          <!-- Status Real-Time -->
          <div class="hidden lg:flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Sistem Online</span>
          </div>

          <!-- Divider -->
          <div class="hidden sm:block h-6 w-px bg-slate-200"></div>

          <!-- Profil Admin Indicator -->
          <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
              <div class="text-xs font-bold text-slate-800 leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</div>
              <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-100 text-blue-700 uppercase tracking-wide">
                {{ Auth::user()->role ?? 'Admin' }}
              </span>
            </div>

            <div class="w-9 h-9 rounded-xl bg-slate-900 text-cyan-400 font-black text-xs flex items-center justify-center shadow-sm border border-slate-200">
              {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
            </div>

            <!-- Tombol Logout Cepat Desktop -->
            <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
              @csrf
              <button 
                type="submit" 
                title="Keluar" 
                class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
              </button>
            </form>
          </div>
        </div>

      </header>

      <!-- MAIN CONTENT (Background bg-slate-50, Padding p-6/p-8) -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 bg-slate-50 overflow-y-auto">
        <div class="max-w-7xl mx-auto space-y-6">
          @yield('content')
        </div>
      </main>

    </div>

  </div>

  <!-- Modal Ubah Profil / Pengaturan Sederhana -->
  <div id="profileModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 border border-slate-100">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <h3 class="text-base font-bold text-slate-900">Pengaturan Akun Admin</h3>
        <button onclick="closeProfileModal()" class="text-slate-400 hover:text-slate-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>

      <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
          <input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" required class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-600/30">
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
          <input type="email" value="{{ Auth::user()->email ?? '' }}" disabled class="w-full px-3.5 py-2 text-xs bg-slate-100 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
        </div>

        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Opsional)</label>
          <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-600/30">
        </div>

        <div class="pt-2 flex justify-end gap-2">
          <button type="button" onclick="closeProfileModal()" class="px-4 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
          <button type="submit" class="px-4 py-2 text-xs font-bold bg-[#0a0f1c] text-white hover:bg-slate-800 rounded-xl transition shadow">Simpan</button>
        </div>
      </form>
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

    function openProfileModal() {
      document.getElementById('profileModal').classList.remove('hidden');
    }

    function closeProfileModal() {
      document.getElementById('profileModal').classList.add('hidden');
    }
  </script>

  @yield('scripts')

</body>
</html>

