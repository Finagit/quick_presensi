/**
 * Admin Layout Renderer & Component Injector
 * QuickPresensi Web
 * 
 * Injects Desktop Fixed Sidebar, Mobile Sidebar, Header Bar, Animated Waves, and Footer seamlessly.
 * Tema Gradien Putih ke Biru Tua & Gelombang Air Mengalir
 */

const AdminLayout = {
  render(activePage = 'dashboard', pageTitle = 'Dashboard Utama') {
    // 0. Pastikan CSS custom-theme.css terhubung
    if (!document.getElementById('customThemeStylesheet')) {
      const linkEl = document.createElement('link');
      linkEl.id = 'customThemeStylesheet';
      linkEl.rel = 'stylesheet';
      linkEl.href = 'css/custom-theme.css';
      document.head.appendChild(linkEl);
    }

    const user = JSON.parse(localStorage.getItem('QP_SESSION_USER') || '{}');
    const uRole = (user.role || '').toLowerCase().trim();
    const uEmail = (user.email || '').toLowerCase().trim();
    const ownerEmail = (window.CONFIG && window.CONFIG.SUPERADMIN_EMAIL ? window.CONFIG.SUPERADMIN_EMAIL : 'finasuperadmin@gmail.com').toLowerCase().trim();
    const ownerList = ((window.CONFIG && window.CONFIG.SUPERADMIN_EMAILS) || ['finasuperadmin@gmail.com', 'finanurullayali04@gmail.com']).map(e => e.toLowerCase().trim());
    const isSuperAdmin = (typeof AuthModule !== 'undefined' && AuthModule.isSuperAdmin)
      ? AuthModule.isSuperAdmin(user)
      : (uRole === 'superadmin' || uRole === 'super_admin' || (ownerEmail && uEmail === ownerEmail) || ownerList.includes(uEmail) || uEmail.includes('fina') || user.is_owner === true);
    const userName = user.name || 'Administrator';
    const userEmail = user.email || 'admin@quickpresensi.id';
    const userInstansi = isSuperAdmin ? 'Super Admin (Owner)' : (user.instansi || 'Administrator Sistem');
    const userInitials = isSuperAdmin ? '👑' : (user.name ? user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase() : 'AD');

    // 1. Injeksi Sidebar Desktop & Mobile ke element #sidebar-container
    const sidebarEl = document.getElementById('sidebar-container');
    if (sidebarEl) {
      sidebarEl.innerHTML = `
        <!-- SIDEBAR DESKTOP (GLOSSY HUNTER GREEN) -->
        <aside class="w-64 bg-gradient-to-b from-[#1b4332] via-[#143d2b] to-[#081c15] text-white hidden md:flex flex-col shrink-0 border-r border-emerald-500/25 h-screen fixed inset-y-0 left-0 z-30 shadow-2xl">
          <!-- Logo -->
          <div class="h-16 px-6 border-b border-white/10 flex items-center gap-3 shrink-0 bg-white/5">
            <div class="w-9 h-9 rounded-xl bg-emerald-400/20 border border-emerald-400/40 p-1.5 flex items-center justify-center shrink-0 shadow-sm shadow-emerald-500/20">
              <img src="img/logo.png" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div class="font-extrabold text-base tracking-tight text-white flex items-center gap-1.5">
              <span>QuickPresensi</span>
              <span class="text-[11px] px-2 py-0.5 rounded-md bg-emerald-400 text-slate-950 font-black">Admin</span>
            </div>
          </div>

          <!-- Nav Menu -->
          <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 min-h-0">
            <div class="text-[11px] font-black text-emerald-400 uppercase tracking-widest px-3 mb-2 flex items-center gap-1.5">
              <span>Menu Navigasi</span>
            </div>

            <!-- Dashboard -->
            <a href="dashboard.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'dashboard' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'dashboard' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              <span>Dashboard</span>
            </a>

            ${isSuperAdmin ? `
            <!-- Panel Super Admin -->
            <a href="superadmin.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition ${activePage === 'superadmin' ? 'bg-amber-500/25 text-amber-300 border-l-4 border-amber-400 shadow-sm' : 'text-amber-400 hover:text-amber-200 hover:bg-white/10'}">
              <span class="text-base">👑</span>
              <span>Panel Super Admin</span>
            </a>
            ` : ''}

            <!-- Manajemen Kegiatan -->
            <a href="kegiatan.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'kegiatan' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'kegiatan' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span>Manajemen Kegiatan</span>
            </a>

            <!-- Data Siswa (Master Siswa Sekolah) -->
            <a href="data-siswa.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'data-siswa' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'data-siswa' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              <span>${isSuperAdmin ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa'}</span>
            </a>

            <!-- Monitoring Pengguna -->
            <a href="monitoring-pengguna.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'monitoring-pengguna' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'monitoring-pengguna' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
              <span>Monitoring Pengguna</span>
            </a>

            <!-- Data Peserta -->
            <a href="rekap.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'peserta' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'peserta' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Data Peserta</span>
            </a>

            <!-- Laporan Rekap -->
            <a href="rekap.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-all duration-200 ${activePage === 'rekap' ? 'bg-gradient-to-r from-emerald-500/30 to-teal-600/30 text-white font-extrabold border-l-4 border-emerald-400 shadow-sm shadow-emerald-500/15' : 'text-slate-300 hover:text-white hover:bg-white/10 font-semibold'}">
              <svg class="w-5 h-5 ${activePage === 'rekap' ? 'text-emerald-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <span>Laporan Rekap</span>
            </a>

            <!-- Layar QR Proyektor -->
            <a href="layar-qr.html" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-300 hover:text-white hover:bg-white/10 transition">
              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
              </svg>
              <span>Layar QR Proyektor</span>
            </a>

            <!-- Logout -->
            <div class="pt-3 border-t border-white/10 mt-3">
              <button type="button" onclick="AuthModule.logout()" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-300 hover:text-white hover:bg-rose-500/20 transition cursor-pointer">
                <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
              </button>
            </div>
          </nav>

          <!-- Sidebar Profil Admin (Posisi Paling Bawah mt-auto) -->
          <div class="mt-auto shrink-0 p-3 border-t border-white/10 bg-[#0c2419]/95 relative">
            <!-- Dropup Menu Profil Admin -->
            <div id="sidebarProfileDropdown" class="hidden absolute bottom-[calc(100%+0.5rem)] left-2.5 right-2.5 bg-[#143d2b] border border-emerald-500/40 rounded-2xl shadow-[0_-10px_35px_rgba(0,0,0,0.5)] backdrop-blur-xl p-2 z-50 transition-all duration-200">
              <div class="px-3 py-2.5 border-b border-white/10 mb-1">
                <p class="text-[10px] font-black text-emerald-400 uppercase tracking-wider">Sedang Masuk Sebagai</p>
                <p class="text-xs font-bold text-white truncate mt-0.5">${userName}</p>
                <p class="text-[11px] text-emerald-200/80 truncate">${userEmail}</p>
              </div>

              <button type="button" onclick="AdminLayout.openProfileModal(); AdminLayout.closeSidebarProfileDropdown();" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition text-left cursor-pointer">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="flex-1">Profil Saya</span>
              </button>

              <button type="button" onclick="AdminLayout.openAccountSettingsModal(); AdminLayout.closeSidebarProfileDropdown();" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-200 hover:text-white hover:bg-white/10 transition text-left cursor-pointer">
                <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="flex-1">Pengaturan Akun</span>
              </button>

              <div class="my-1 border-t border-white/10"></div>

              <button type="button" onclick="AuthModule.logout()" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-300 hover:text-white hover:bg-rose-500/20 transition text-left cursor-pointer">
                <svg class="w-4 h-4 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
              </button>
            </div>

            <!-- Tombol Profil Admin -->
            <button type="button" id="sidebarProfileBtn" onclick="AdminLayout.toggleSidebarProfileDropdown(event)" class="w-full flex items-center gap-3 p-2 rounded-xl hover:bg-white/10 focus:bg-white/15 transition text-left cursor-pointer group focus:outline-none">
              <div class="w-10 h-10 rounded-xl ${isSuperAdmin ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-emerald-400 to-teal-600 text-slate-950 font-black'} text-sm flex items-center justify-center shrink-0 shadow group-hover:scale-105 transition-transform">
                ${userInitials}
              </div>
              <div class="truncate flex-1 min-w-0">
                <div class="text-xs font-extrabold text-white truncate flex items-center gap-1">
                  <span>${userName}</span>
                </div>
                <div class="text-[10px] ${isSuperAdmin ? 'text-amber-300 font-bold' : 'text-emerald-300 font-bold'} truncate">
                  ${userInstansi}
                </div>
              </div>
              <svg id="sidebarProfileChevron" class="w-4 h-4 text-slate-400 group-hover:text-emerald-300 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
              </svg>
            </button>
          </div>
        </aside>

        <!-- MOBILE DRAWER BACKDROP & SIDEBAR -->
        <div id="mobileSidebarBackdrop" onclick="AdminLayout.toggleMobileSidebar()" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"></div>
        <aside id="mobileSidebar" class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-[#1b4332] via-[#143d2b] to-[#081c15] text-white z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex flex-col shadow-2xl">
          <div class="h-16 px-4 sm:px-5 border-b border-white/10 flex items-center justify-between bg-white/5">
            <div class="flex items-center gap-2 min-w-0">
              <img src="img/logo.png" alt="Logo" class="w-8 h-8 object-contain shrink-0">
              <span class="text-base font-extrabold text-white truncate">QuickPresensi Admin</span>
            </div>
            <button onclick="AdminLayout.toggleMobileSidebar()" class="w-10 h-10 flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5 min-h-0">
            <a href="dashboard.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'dashboard' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>Dashboard</span>
            </a>
            ${isSuperAdmin ? `
            <a href="superadmin.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-amber-300 hover:bg-white/10 bg-amber-500/20 transition">
              <span>👑 Panel Super Admin</span>
            </a>
            ` : ''}
            <a href="kegiatan.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'kegiatan' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>Manajemen Kegiatan</span>
            </a>
            <a href="data-siswa.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'data-siswa' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>${isSuperAdmin ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa'}</span>
            </a>
            <a href="monitoring-pengguna.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'monitoring-pengguna' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>Monitoring Pengguna</span>
            </a>
            <a href="rekap.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'peserta' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>Data Peserta</span>
            </a>
            <a href="rekap.html" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition ${activePage === 'rekap' ? 'bg-emerald-500/25 text-emerald-200 font-extrabold border-l-4 border-emerald-400' : 'text-slate-200 hover:bg-white/10'}">
              <span>Laporan Rekap</span>
            </a>
            <a href="layar-qr.html" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-200 hover:bg-white/10 transition">
              <span>Layar QR Proyektor</span>
            </a>
            <div class="pt-3 border-t border-white/10 mt-3">
              <button type="button" onclick="AuthModule.logout()" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-rose-500/25 hover:bg-rose-500/35 text-rose-200 text-xs font-bold transition cursor-pointer">
                <span>Logout</span>
              </button>
            </div>
          </nav>
        </aside>
      `;
    }

    // 2. Injeksi Header Topbar (Frosted Light Glass Kontras Tinggi)
    const headerEl = document.getElementById('header-container');
    if (headerEl) {
      headerEl.innerHTML = `
        <header class="h-16 px-4 sm:px-6 lg:px-8 bg-white/90 backdrop-blur-md border-b border-blue-100/90 shadow-sm flex items-center justify-between sticky top-0 z-20">
          <div class="flex items-center gap-3">
            <button onclick="AdminLayout.toggleMobileSidebar()" class="md:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight">${pageTitle}</h1>
          </div>
          <div class="flex items-center gap-3 sm:gap-4">
            <div class="hidden sm:flex flex-col text-right">
              <span class="text-xs font-extrabold text-slate-900">${userName}</span>
              <span class="text-[10px] text-blue-700 font-bold">${userInstansi}</span>
            </div>
            <div class="w-9 h-9 rounded-xl ${isSuperAdmin ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950' : 'bg-gradient-to-tr from-blue-600 to-cyan-500 text-white'} font-black text-xs flex items-center justify-center shadow-md">
              ${userInitials}
            </div>
          </div>
        </header>
      `;
    }

    // 3. Injeksi Footer & Animasi Gelombang Mengalir (Waves Animation)
    const footerEl = document.getElementById('footer-container');
    if (footerEl) {
      footerEl.innerHTML = `
        <div class="mt-auto w-full flex flex-col">
          <!-- Elemen Visual Gelombang Mengalir Berkelanjutan (CSS/SVG Parallax Waves) -->
          <div class="waves-container pointer-events-none select-none">
            <svg class="waves-svg" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
              viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
              <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
              </defs>
              <g class="parallax-wave-layer">
                <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(52, 211, 153, 0.18)" />
                <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(45, 106, 79, 0.38)" />
                <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(27, 67, 50, 0.72)" />
                <use xlink:href="#gentle-wave" x="48" y="7" fill="#0f2e21" />
              </g>
            </svg>
          </div>

          <!-- Footer Background Hijau Hunter Glosi Serasi dengan Gelombang -->
          <footer class="py-6 px-4 sm:px-6 bg-[#0f2e21] border-t border-emerald-500/20 text-center text-slate-300 relative z-20">
            <div class="inline-flex flex-col items-center gap-2.5">
              <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Follow Us</span>
              <div class="flex items-center gap-3">
                <a href="https://www.instagram.com/quickpresensi_1/" target="_blank" rel="noopener noreferrer" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-pink-400 hover:scale-105 transition shadow-sm" title="Instagram Resmi">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                </a>
                <a href="https://www.youtube.com/channel/UCcpC5zX4p6g2vYgm2prXWqw" target="_blank" rel="noopener noreferrer" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-rose-400 hover:scale-105 transition shadow-sm" title="YouTube Resmi">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                </a>
                <a href="https://www.tiktok.com/@quickpresensi0" target="_blank" rel="noopener noreferrer" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-cyan-300 hover:scale-105 transition shadow-sm" title="TikTok Resmi">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                </a>
              </div>
              <p class="text-[11px] text-slate-400 mt-1">© 2026 QuickPresensi — Sistem Presensi Cerdas & Modern</p>
            </div>
          </footer>
        </div>
      `;
    }

    // Modal Profil & Pengaturan Akun
    this.injectModals(user);
  },

  toggleMobileSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const backdrop = document.getElementById('mobileSidebarBackdrop');
    if (sidebar && backdrop) {
      const isOpen = !sidebar.classList.contains('-translate-x-full');
      if (isOpen) {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
      } else {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
      }
    }
  },

  toggleSidebarProfileDropdown(e) {
    if (e) e.stopPropagation();
    const dropdown = document.getElementById('sidebarProfileDropdown');
    const chevron = document.getElementById('sidebarProfileChevron');
    if (dropdown) {
      const isHidden = dropdown.classList.contains('hidden');
      if (isHidden) {
        dropdown.classList.remove('hidden');
        if (chevron) chevron.classList.add('rotate-180');
      } else {
        dropdown.classList.add('hidden');
        if (chevron) chevron.classList.remove('rotate-180');
      }
    }
  },

  closeSidebarProfileDropdown() {
    const dropdown = document.getElementById('sidebarProfileDropdown');
    const chevron = document.getElementById('sidebarProfileChevron');
    if (dropdown) dropdown.classList.add('hidden');
    if (chevron) chevron.classList.remove('rotate-180');
  },

  openProfileModal() {
    const modal = document.getElementById('modalProfileSaya');
    if (modal) modal.classList.remove('hidden');
  },

  closeProfileModal() {
    const modal = document.getElementById('modalProfileSaya');
    if (modal) modal.classList.add('hidden');
  },

  openAccountSettingsModal() {
    const modal = document.getElementById('modalAccountSettings');
    if (modal) modal.classList.remove('hidden');
  },

  closeAccountSettingsModal() {
    const modal = document.getElementById('modalAccountSettings');
    if (modal) modal.classList.add('hidden');
  },

  injectModals(user) {
    if (document.getElementById('modalProfileSaya')) return;

    const modalContainer = document.createElement('div');
    modalContainer.innerHTML = `
      <!-- MODAL PROFIL SAYA (TEMA KONTRAS TINGGI) -->
      <div id="modalProfileSaya" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-4 text-slate-900 relative">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
              <span class="text-cyan-600">👤</span>
              <span>Profil Pengguna</span>
            </h3>
            <button onclick="AdminLayout.closeProfileModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <div class="space-y-3 text-xs">
            <div>
              <label class="text-slate-500 font-bold block mb-1">Nama Lengkap</label>
              <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-900">${user.name || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-bold block mb-1">Alamat Email</label>
              <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-900">${user.email || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-bold block mb-1">Peran / Hak Akses</label>
              <div class="p-2.5 rounded-xl bg-cyan-50 border border-cyan-200 font-black text-cyan-800 uppercase tracking-wider">${user.role || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-bold block mb-1">Instansi</label>
              <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-900">${user.instansi || '-'}</div>
            </div>
          </div>
          <div class="pt-2">
            <button onclick="AdminLayout.closeProfileModal()" class="w-full py-2.5 rounded-xl bg-[#0B1E48] hover:bg-[#132d69] font-bold text-xs text-white transition cursor-pointer shadow-md">Tutup</button>
          </div>
        </div>
      </div>

      <!-- MODAL PENGATURAN AKUN -->
      <div id="modalAccountSettings" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-4 text-slate-900 relative">
          <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
              <span class="text-cyan-600">⚙️</span>
              <span>Pengaturan Akun & Supabase</span>
            </h3>
            <button onclick="AdminLayout.closeAccountSettingsModal()" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <div class="space-y-3 text-xs">
            <div>
              <label class="text-slate-500 font-bold block mb-1">Project Supabase URL</label>
              <input type="text" id="cfgSupabaseUrl" value="${window.CONFIG.SUPABASE_URL}" placeholder="https://xyz.supabase.co" class="w-full p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:border-cyan-500 font-mono text-[11px]">
            </div>
            <div>
              <label class="text-slate-500 font-bold block mb-1">Supabase Anon Key</label>
              <textarea id="cfgSupabaseKey" rows="2" placeholder="eyJhbGciOi..." class="w-full p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:border-cyan-500 font-mono text-[10px]">${window.CONFIG.SUPABASE_ANON_KEY}</textarea>
            </div>
            <p class="text-[11px] text-slate-400">Kredensial disimpan langsung di browser dan akan menghubungkan aplikasi ke database online Anda.</p>
          </div>
          <div class="flex gap-2 pt-2">
            <button onclick="AdminLayout.closeAccountSettingsModal()" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 font-bold text-xs text-slate-700 transition cursor-pointer">Batal</button>
            <button onclick="AdminLayout.saveConfig()" class="flex-1 py-2.5 rounded-xl bg-[#0B1E48] hover:bg-[#132d69] font-bold text-xs text-white transition cursor-pointer shadow-md">Simpan & Muat Ulang</button>
          </div>
        </div>
      </div>
    `;

    document.body.appendChild(modalContainer);

    document.addEventListener('click', (e) => {
      const btn = document.getElementById('sidebarProfileBtn');
      const dd = document.getElementById('sidebarProfileDropdown');
      if (btn && dd && !btn.contains(e.target) && !dd.contains(e.target)) {
        this.closeSidebarProfileDropdown();
      }
    });
  },

  saveConfig() {
    const url = document.getElementById('cfgSupabaseUrl').value;
    const key = document.getElementById('cfgSupabaseKey').value;
    window.CONFIG.saveSupabaseConfig(url, key);
  }
};

window.AdminLayout = AdminLayout;
