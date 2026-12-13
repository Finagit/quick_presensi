/**
 * dashboard.js - Logika Role-Based Access Dashboard & Visualisasi Chart.js
 * QuickPresensi Web (Desain Minimalis Sistem Informasi Kampus)
 *
 * Mendukung:
 * 1. Analisis Terpadu Dual-Grafik:
 *    - Grafik 1: Analisis Performa Kegiatan Akun Pribadi (Bar: Target vs Hadir, Line: % Kehadiran)
 *    - Grafik 2: Grafik Kumpulan Dari Semua Data yang Ada (Bar: Akun Admin, Peserta, Hadir, Tidak Hadir, Siswa, Line: Rasio Akumulasi)
 *    - Tabel Rincian Data Komparasi dengan Progress Bar Kehadiran Visual
 * 2. Monitoring Eksekutif Super Admin (3 Grafik Global Terpadu)
 */

(function () {
  'use strict';

  // State & Data Stores
  let currentUser = null;
  let isSuperAdmin = false;

  let rawUsers = [];
  let rawKegiatans = [];
  let rawPresensis = [];
  let rawSiswa = [];

  // Data terfilter untuk Admin Biasa
  let myKegiatans = [];
  let myPresensis = [];
  let mySiswa = [];

  // Chart Instances
  let chartAdminAkunSendiriInstance = null;
  let chartKumpulanSemuaDataInstance = null;
  let chartTrenGlobalInstance = null;
  let chartKategoriInstance = null;
  let chartTopAdminInstance = null;

  let currentViewMode = 'dual'; // 'dual' (Analisis Dual-Grafik) | 'global' (Monitoring Eksekutif Super Admin)

  document.addEventListener('DOMContentLoaded', async function () {
    // 1. Verifikasi Autentikasi Admin & Super Admin
    currentUser = await AuthModule.requireAuth(['admin', 'superadmin', 'super_admin']);
    if (!currentUser) return;

    // Deteksi Role
    isSuperAdmin = AuthModule.isSuperAdmin(currentUser);

    // Update nama di header ringkas
    const heroName = document.getElementById('heroUserName');
    if (heroName) {
      heroName.textContent = currentUser.name || (isSuperAdmin ? 'Super Admin' : 'Dosen / Admin');
    }

    // Update teks tombol data siswa sesuai role
    const btnHeroText = document.getElementById('heroBtnDataSiswaText');
    if (btnHeroText) {
      btnHeroText.textContent = isSuperAdmin ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa';
    }

    // 2. Injeksi layout & modal bawaan, lalu terapkan tata letak kampus khusus halaman Dashboard
    AdminLayout.render('dashboard', 'Dashboard Utama');
    applyCampusDashboardLayout(currentUser, isSuperAdmin);

    // 3. Tarik Data Database Supabase
    await loadDashboardData();
  });

  /**
   * Merender ulang sidebar, topbar, dan footer khusus halaman Dashboard
   * dengan gaya portal sistem informasi kampus (putih, abu-abu muda, aksen biru tua)
   * tanpa memengaruhi halaman lain.
   */
  function applyCampusDashboardLayout(user, isSuper) {
    const userName = user?.name || 'Administrator';
    const userEmail = user?.email || 'admin@quickpresensi.id';
    const userInstansi = isSuper ? 'Super Admin (Owner)' : (user?.instansi || 'Administrator Sistem');
    const initials = userName
      .split(' ')
      .filter(Boolean)
      .map(n => n[0])
      .join('')
      .substring(0, 2)
      .toUpperCase() || 'AD';

    const todayLabel = new Date().toLocaleDateString('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric'
    });

    const dataSiswaLabel = isSuper ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa';

    const sidebarEl = document.getElementById('sidebar-container');
    if (sidebarEl) {
      sidebarEl.innerHTML = `
        <!-- SIDEBAR DESKTOP (PORTAL KAMPUS MINIMALIS) -->
        <aside class="w-64 bg-white text-slate-800 hidden md:flex flex-col shrink-0 border-r border-slate-200 h-screen fixed inset-y-0 left-0 z-30">
          <!-- Brand Header -->
          <div class="h-14 px-5 border-b border-slate-200 flex items-center gap-2.5 shrink-0 bg-white">
            <img src="img/logo.png" alt="Logo QuickPresensi" class="w-7 h-7 object-contain shrink-0">
            <div class="flex items-center gap-1.5 min-w-0">
              <span class="font-bold text-sm tracking-tight text-[#1e3a8a] truncate">QuickPresensi</span>
              <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-[#1e3a8a] border border-slate-200 font-semibold">Admin</span>
            </div>
          </div>

          <!-- Nav Menu -->
          <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 min-h-0">
            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
              Menu Utama
            </div>

            <!-- Dashboard (Aktif) -->
            <a href="dashboard.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] bg-blue-50 text-[#1e3a8a] font-semibold border-l-[3px] border-[#1e3a8a]">
              <svg class="w-4 h-4 text-[#1e3a8a] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              <span>Dashboard</span>
            </a>

            ${isSuper ? `
            <!-- Panel Super Admin -->
            <a href="superadmin.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-[#1e3a8a] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
              <span>Panel Super Admin</span>
            </a>
            ` : ''}

            <!-- Manajemen Kegiatan -->
            <a href="kegiatan.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span>Manajemen Kegiatan</span>
            </a>

            <!-- Data Siswa -->
            <a href="data-siswa.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
              <span class="leading-snug">${escapeHtml(dataSiswaLabel)}</span>
            </a>

            <!-- Monitoring Pengguna -->
            <a href="monitoring-pengguna.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              <span>Monitoring Pengguna</span>
            </a>

            <!-- Data Peserta -->
            <a href="rekap.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Data Peserta</span>
            </a>

            <!-- Laporan Rekap -->
            <a href="rekap.html" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <span>Laporan Rekap</span>
            </a>

            <!-- Layar QR Proyektor -->
            <a href="layar-qr.html" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
              <span>Layar QR Proyektor</span>
            </a>

            <!-- Logout -->
            <div class="pt-3 border-t border-slate-200 mt-3">
              <button type="button" onclick="AuthModule.logout()" class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
              </button>
            </div>
          </nav>

          <!-- Sidebar Profil Admin (Bawah) -->
          <div class="mt-auto shrink-0 p-3 border-t border-slate-200 bg-slate-50 relative">
            <div id="sidebarProfileDropdown" class="hidden absolute bottom-[calc(100%+0.5rem)] left-2.5 right-2.5 bg-white border border-slate-200 rounded-lg shadow-sm p-1.5 z-50">
              <div class="px-2.5 py-2 border-b border-slate-100 mb-1">
                <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Masuk Sebagai</p>
                <p class="text-xs font-semibold text-slate-900 truncate mt-0.5">${escapeHtml(userName)}</p>
                <p class="text-[11px] text-slate-500 truncate">${escapeHtml(userEmail)}</p>
              </div>

              <button type="button" onclick="AdminLayout.openProfileModal(); AdminLayout.closeSidebarProfileDropdown();" class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium text-slate-700 hover:bg-slate-100 transition-colors text-left cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Profil Saya</span>
              </button>

              <button type="button" onclick="AdminLayout.openAccountSettingsModal(); AdminLayout.closeSidebarProfileDropdown();" class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium text-slate-700 hover:bg-slate-100 transition-colors text-left cursor-pointer">
                <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Pengaturan Akun</span>
              </button>

              <div class="my-1 border-t border-slate-100"></div>

              <button type="button" onclick="AuthModule.logout()" class="w-full flex items-center gap-2 px-2.5 py-1.5 rounded-md text-xs font-medium text-rose-700 hover:bg-rose-50 transition-colors text-left cursor-pointer">
                <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span>Logout</span>
              </button>
            </div>

            <button type="button" id="sidebarProfileBtn" onclick="AdminLayout.toggleSidebarProfileDropdown(event)" class="w-full flex items-center gap-2.5 p-1.5 rounded-md hover:bg-slate-200/60 transition-colors text-left cursor-pointer group focus:outline-none">
              <div class="w-8 h-8 rounded-md bg-[#1e3a8a] text-white font-semibold text-xs flex items-center justify-center shrink-0">
                ${escapeHtml(initials)}
              </div>
              <div class="truncate flex-1 min-w-0">
                <div class="text-xs font-semibold text-slate-900 truncate">${escapeHtml(userName)}</div>
                <div class="text-[11px] text-slate-500 truncate">${escapeHtml(userInstansi)}</div>
              </div>
              <svg id="sidebarProfileChevron" class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
              </svg>
            </button>
          </div>
        </aside>

        <!-- MOBILE DRAWER BACKDROP & SIDEBAR -->
        <div id="mobileSidebarBackdrop" onclick="AdminLayout.toggleMobileSidebar()" class="fixed inset-0 bg-slate-900/40 z-40 hidden md:hidden"></div>
        <aside id="mobileSidebar" class="fixed inset-y-0 left-0 w-64 bg-white text-slate-800 border-r border-slate-200 z-50 transform -translate-x-full transition-transform duration-200 ease-in-out md:hidden flex flex-col">
          <div class="h-14 px-4 border-b border-slate-200 flex items-center justify-between bg-white">
            <div class="flex items-center gap-2 min-w-0">
              <img src="img/logo.png" alt="Logo" class="w-7 h-7 object-contain shrink-0">
              <span class="text-sm font-bold text-[#1e3a8a] truncate">QuickPresensi Admin</span>
            </div>
            <button onclick="AdminLayout.toggleMobileSidebar()" class="w-8 h-8 flex items-center justify-center rounded-md text-slate-500 hover:text-slate-800 hover:bg-slate-100 cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 min-h-0">
            <a href="dashboard.html" class="flex items-center px-3 py-2 rounded-md text-[13px] bg-blue-50 text-[#1e3a8a] font-semibold border-l-[3px] border-[#1e3a8a]">Dashboard</a>
            ${isSuper ? `<a href="superadmin.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Panel Super Admin</a>` : ''}
            <a href="kegiatan.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Manajemen Kegiatan</a>
            <a href="data-siswa.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">${escapeHtml(dataSiswaLabel)}</a>
            <a href="monitoring-pengguna.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Monitoring Pengguna</a>
            <a href="rekap.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Data Peserta</a>
            <a href="rekap.html" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Laporan Rekap</a>
            <a href="layar-qr.html" target="_blank" class="flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100">Layar QR Proyektor</a>
            <div class="pt-3 border-t border-slate-200 mt-3">
              <button type="button" onclick="AuthModule.logout()" class="w-full py-2 rounded-md border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">
                Logout
              </button>
            </div>
          </nav>
        </aside>
      `;
    }

    const headerEl = document.getElementById('header-container');
    if (headerEl) {
      headerEl.innerHTML = `
        <header class="h-14 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200 flex items-center justify-between sticky top-0 z-20">
          <div class="flex items-center gap-3">
            <button onclick="AdminLayout.toggleMobileSidebar()" class="md:hidden p-1.5 rounded-md text-slate-600 hover:text-slate-900 hover:bg-slate-100 cursor-pointer" aria-label="Buka Menu">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">Dashboard Utama</h1>
            <span class="hidden lg:inline-block text-slate-300">|</span>
            <span class="hidden lg:inline-block text-xs text-slate-500 font-normal">${escapeHtml(todayLabel)}</span>
          </div>
          <div class="flex items-center gap-3">
            <div class="hidden sm:flex flex-col text-right">
              <span class="text-xs font-semibold text-slate-900">${escapeHtml(userName)}</span>
              <span class="text-[11px] text-[#1e3a8a] font-medium">${escapeHtml(userInstansi)}</span>
            </div>
            <div class="w-8 h-8 rounded-md bg-[#1e3a8a] text-white font-semibold text-xs flex items-center justify-center">
              ${escapeHtml(initials)}
            </div>
          </div>
        </header>
      `;
    }

    const footerEl = document.getElementById('footer-container');
    if (footerEl) {
      footerEl.innerHTML = `
        <footer class="mt-auto py-3.5 px-4 sm:px-6 lg:px-8 bg-white border-t border-slate-200 text-xs text-slate-500">
          <div class="max-w-[1440px] mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; 2026 QuickPresensi &mdash; Sistem Informasi Presensi Akademik</span>
            <span class="text-[11px] text-slate-400">Portal Administrasi Kehadiran</span>
          </div>
        </footer>
      `;
    }

    // Bersihkan emoji pada judul modal bawaan AdminLayout agar konsisten minimalis
    const modalProfile = document.getElementById('modalProfileSaya');
    if (modalProfile) {
      const h3 = modalProfile.querySelector('h3');
      if (h3) h3.innerHTML = '<span>Profil Pengguna</span>';
    }
    const modalSettings = document.getElementById('modalAccountSettings');
    if (modalSettings) {
      const h3 = modalSettings.querySelector('h3');
      if (h3) h3.innerHTML = '<span>Pengaturan Akun &amp; Supabase</span>';
    }
  }

  /**
   * Mengambil seluruh data dari Supabase dan mengatur visibilitas berdasarkan role
   */
  async function loadDashboardData() {
    try {
      const [usersRes, kegiatanRes, presensiRes, siswaRes] = await Promise.all([
        window.supabaseClient.from('profiles').select('*'),
        window.supabaseClient.from('kegiatan').select('*').order('created_at', { ascending: false }),
        window.supabaseClient.from('presensi').select('*').order('waktu_hadir', { ascending: false }),
        window.supabaseClient.from('master_peserta').select('*')
      ]);

      rawUsers = usersRes.data || [];
      rawKegiatans = kegiatanRes.data || [];
      rawPresensis = presensiRes.data || [];
      rawSiswa = siswaRes.data || [];

      // Filter data khusus untuk Admin Biasa
      myKegiatans = rawKegiatans.filter(k => k.id_panitia === currentUser.id);
      const myKegiatanIds = new Set(myKegiatans.map(k => k.id_kegiatan));
      myPresensis = rawPresensis.filter(p => myKegiatanIds.has(p.id_kegiatan));
      mySiswa = rawSiswa.filter(s => s.user_id === currentUser.id);

      // Render sesuai Role
      if (isSuperAdmin) {
        setupSuperAdminDashboard();
      } else {
        setupAdminBiasaDashboard();
      }
    } catch (err) {
      console.error('Gagal memuat data dashboard:', err);
    }
  }

  // ==========================================================================
  // VIEW SWITCHER: DUAL-GRAFIK VS MONITORING GLOBAL
  // ==========================================================================

  window.switchDashboardView = function (view) {
    currentViewMode = view;
    const secDual = document.getElementById('sectionGrafikAdminBiasa');
    const secGlobal = document.getElementById('sectionGrafikSuperAdmin');
    const btnDual = document.getElementById('btnViewDualCombo');
    const btnGlobal = document.getElementById('btnViewSuperGlobal');

    const activeCls = 'px-3.5 py-1.5 rounded-md text-xs font-semibold transition-colors bg-[#1e3a8a] text-white cursor-pointer flex items-center gap-1.5';
    const inactiveCls = 'px-3.5 py-1.5 rounded-md text-xs font-medium text-slate-600 hover:text-slate-900 transition-colors cursor-pointer flex items-center gap-1.5';

    if (view === 'dual') {
      if (secDual) secDual.classList.remove('hidden');
      if (secGlobal) secGlobal.classList.add('hidden');
      if (btnDual) btnDual.className = activeCls;
      if (btnGlobal) btnGlobal.className = inactiveCls;
      renderChartAdminAkunSendiri();
      renderChartKumpulanSemuaData();
    } else {
      if (secGlobal) secGlobal.classList.remove('hidden');
      if (secDual) secDual.classList.add('hidden');
      if (btnGlobal) btnGlobal.className = activeCls;
      if (btnDual) btnDual.className = inactiveCls;
      renderChart1TrenGlobal();
      renderChart2KategoriDoughnut();
      renderChart3TopAdmin();
    }
  };

  // ==========================================================================
  // A. LOGIKA TAMPILAN SUPER ADMIN
  // ==========================================================================

  function setupSuperAdminDashboard() {
    // 1. Munculkan tombol tab monitoring global khusus Super Admin
    const btnGlobal = document.getElementById('btnViewSuperGlobal');
    if (btnGlobal) btnGlobal.classList.remove('hidden');

    // 2. Hitung & Tampilkan Stat Cards Global
    const totalPresensi = rawPresensis.length;
    const hadirCount = rawPresensis.filter(p => p.status === 'hadir').length;
    const terlambatCount = rawPresensis.filter(p => p.status === 'terlambat').length;
    const distinctNims = new Set(rawPresensis.map(p => p.nim)).size;

    // Card 1: Total Peserta Global
    document.getElementById('statTotalPeserta').textContent = distinctNims || totalPresensi;
    document.getElementById('statTepatWaktu').textContent = hadirCount + ' Org';
    document.getElementById('statTerlambat').textContent = terlambatCount + ' Org';

    // Card 2: Total Admin Global
    const totalAdmins = rawUsers.filter(u => AuthModule.isAdmin(u) || u.role === 'admin' || u.role === 'superadmin' || u.role === 'super_admin').length || 1;
    const lblCard2 = document.getElementById('lblStatCard2');
    if (lblCard2) lblCard2.textContent = 'Total Admin';
    const subCard2 = document.getElementById('subStatCard2Label');
    if (subCard2) subCard2.textContent = 'Terdaftar:';
    document.getElementById('statTotalPengguna').textContent = totalAdmins;
    document.getElementById('statRoleAdmin').textContent = totalAdmins + ' Akun';

    // Card 3: Total Kegiatan Global
    const kegAktif = rawKegiatans.filter(k => k.status_kegiatan === 'aktif').length;
    const kegSelesai = rawKegiatans.filter(k => k.status_kegiatan === 'selesai').length;
    document.getElementById('statTotalKegiatan').textContent = rawKegiatans.length;
    document.getElementById('statKegiatanAktif').textContent = kegAktif + ' Sesi';
    document.getElementById('statKegiatanSelesai').textContent = kegSelesai + ' Sesi';

    // Card 4: Tingkat Kehadiran Global
    const rate = totalPresensi > 0 ? Math.round((hadirCount / totalPresensi) * 100) : 100;
    document.getElementById('statTingkatKehadiran').textContent = rate + '%';
    document.getElementById('statRasioValid').textContent = `${hadirCount}/${totalPresensi} Presensi`;
    document.getElementById('statPerforma').textContent = rate >= 85 ? 'Sangat Baik' : (rate >= 60 ? 'Cukup Baik' : 'Perlu Evaluasi');

    // 3. Update Badges Ringkasan
    updateBadgesRingkasan(rawKegiatans, rawPresensis, rawSiswa);

    // 4. Default Tampilan: Analisis Dual-Grafik
    switchDashboardView('dual');

    // 5. Render Tabel Kegiatan
    renderAdminKegiatanTable(rawKegiatans, rawPresensis);
  }

  // ==========================================================================
  // B. LOGIKA TAMPILAN ADMIN BIASA (GURU / PANITIA)
  // ==========================================================================

  function setupAdminBiasaDashboard() {
    // 1. Sembunyikan tab global (hanya milik super admin)
    const btnGlobal = document.getElementById('btnViewSuperGlobal');
    if (btnGlobal) btnGlobal.classList.add('hidden');

    // 2. Hitung & Tampilkan Stat Cards Khusus Kegiatan Admin Ini
    const totalPresensi = myPresensis.length;
    const hadirCount = myPresensis.filter(p => p.status === 'hadir').length;
    const terlambatCount = myPresensis.filter(p => p.status === 'terlambat').length;
    const distinctNims = new Set(myPresensis.map(p => p.nim)).size;

    // Card 1: Total Peserta Kegiatan Saya
    document.getElementById('statTotalPeserta').textContent = distinctNims || totalPresensi;
    document.getElementById('statTepatWaktu').textContent = hadirCount + ' Org';
    document.getElementById('statTerlambat').textContent = terlambatCount + ' Org';

    // Card 2: Siswa Terdaftar (dari master_peserta milik guru)
    const lblCard2 = document.getElementById('lblStatCard2');
    if (lblCard2) lblCard2.textContent = 'Siswa Terdaftar';
    const subCard2 = document.getElementById('subStatCard2Label');
    if (subCard2) subCard2.textContent = 'Database:';
    document.getElementById('statTotalPengguna').textContent = mySiswa.length;
    document.getElementById('statRoleAdmin').textContent = mySiswa.length + ' Siswa';

    // Card 3: Total Kegiatan Saya
    const kegAktif = myKegiatans.filter(k => k.status_kegiatan === 'aktif').length;
    const kegSelesai = myKegiatans.filter(k => k.status_kegiatan === 'selesai').length;
    document.getElementById('statTotalKegiatan').textContent = myKegiatans.length;
    document.getElementById('statKegiatanAktif').textContent = kegAktif + ' Sesi';
    document.getElementById('statKegiatanSelesai').textContent = kegSelesai + ' Sesi';

    // Card 4: Tingkat Kehadiran Sesi Saya
    const rate = totalPresensi > 0 ? Math.round((hadirCount / totalPresensi) * 100) : 100;
    document.getElementById('statTingkatKehadiran').textContent = rate + '%';
    document.getElementById('statRasioValid').textContent = `${hadirCount}/${totalPresensi} Presensi`;
    document.getElementById('statPerforma').textContent = rate >= 85 ? 'Sangat Baik' : (rate >= 60 ? 'Cukup Baik' : 'Perlu Evaluasi');

    // 3. Update Badges Ringkasan
    updateBadgesRingkasan(myKegiatans, myPresensis, mySiswa);

    // 4. Tampilkan Dual-Grafik
    switchDashboardView('dual');

    // 5. Render Tabel Sesi Kegiatan Saya
    renderAdminKegiatanTable(myKegiatans, myPresensis);
  }

  /**
   * Helper Update 5 Badges Ringkasan
   */
  function updateBadgesRingkasan(kegiatans, presensis, siswa) {
    const totalKuota = kegiatans.reduce((acc, k) => acc + (k.kuota_peserta || 0), 0);
    const hadirCount = presensis.filter(p => p.status === 'hadir').length;
    const totalPeserta = presensis.length > 0 ? new Set(presensis.map(p => p.nim || p.id)).size : 0;
    const tidakHadir = Math.max(0, totalKuota > presensis.length ? totalKuota - presensis.length : 0);

    const bKeg = document.getElementById('badgeAdminKegiatan');
    const bPes = document.getElementById('badgeAdminPeserta');
    const bHad = document.getElementById('badgeAdminHadir');
    const bTdk = document.getElementById('badgeAdminTidakHadir');
    const bSis = document.getElementById('badgeAdminSiswa');

    if (bKeg) bKeg.textContent = kegiatans.length + ' Sesi';
    if (bPes) bPes.textContent = (totalPeserta || presensis.length) + ' Orang';
    if (bHad) bHad.textContent = hadirCount + ' Orang';
    if (bTdk) bTdk.textContent = tidakHadir + ' Orang';
    if (bSis) bSis.textContent = siswa.length + ' Siswa';
  }

  // ==========================================================================
  // DUAL-GRAFIK: GRAFIK 1 (AKUN SENDIRI) & GRAFIK 2 (KUMPULAN SEMUA DATA)
  // ==========================================================================

  /**
   * GRAFIK 1 (KIRI): Analisis Performa Kegiatan Saya (Combo Bar + Line)
   */
  function renderChartAdminAkunSendiri() {
    const canvas = document.getElementById('chartAdminAkunSendiri');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartAdminAkunSendiriInstance) {
      chartAdminAkunSendiriInstance.destroy();
      chartAdminAkunSendiriInstance = null;
    }

    const dataSourceKegs = (isSuperAdmin ? rawKegiatans : myKegiatans);
    const dataSourcePres = (isSuperAdmin ? rawPresensis : myPresensis);

    const displayKegs = dataSourceKegs.length > 0 
      ? dataSourceKegs.slice(0, 6) 
      : [{ nama_kegiatan: 'Sesi Contoh (Belum Ada)', kuota_peserta: 30, id_kegiatan: 'dummy' }];

    const labels = displayKegs.map(k => {
      const name = k.nama_kegiatan || 'Sesi';
      return name.length > 14 ? name.substring(0, 14) + '...' : name;
    });

    const targetData = displayKegs.map(k => k.kuota_peserta || 20);
    const hadirData = displayKegs.map(k => {
      return dataSourcePres.filter(p => p.id_kegiatan === k.id_kegiatan && (p.status === 'hadir' || p.status === 'terlambat')).length;
    });
    const rateData = targetData.map((t, idx) => {
      const h = hadirData[idx] || 0;
      return Math.min(100, Math.round((h / Math.max(t, 1)) * 100));
    });

    chartAdminAkunSendiriInstance = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            type: 'bar',
            label: 'Target / Kuota Peserta',
            data: targetData,
            backgroundColor: '#cbd5e1',
            borderColor: '#94a3b8',
            borderWidth: 1,
            borderRadius: { topLeft: 4, topRight: 4 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'bar',
            label: 'Peserta Hadir',
            data: hadirData,
            backgroundColor: '#1e3a8a',
            borderColor: '#172554',
            borderWidth: 1,
            borderRadius: { topLeft: 4, topRight: 4 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'line',
            label: '% Kehadiran',
            data: rateData,
            borderColor: '#d97706',
            backgroundColor: 'rgba(217, 119, 6, 0.1)',
            borderWidth: 2.5,
            pointBackgroundColor: '#d97706',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 1.5,
            pointRadius: 3.5,
            pointHoverRadius: 5,
            tension: 0.25,
            order: 1,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#0f172a',
            titleColor: '#ffffff',
            bodyColor: '#e2e8f0',
            borderColor: '#334155',
            borderWidth: 1,
            padding: 10,
            callbacks: {
              label: function(ctx) {
                if (ctx.dataset.type === 'line') {
                  return ` % Kehadiran: ${ctx.parsed.y}%`;
                }
                return ` ${ctx.dataset.label}: ${ctx.parsed.y} Orang`;
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#475569', font: { size: 11, weight: '500' } }
          },
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            beginAtZero: true,
            suggestedMax: Math.max(...targetData, 10) + 5,
            grid: { color: '#e2e8f0' },
            ticks: { color: '#64748b', font: { size: 11 } }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            min: 0,
            max: 100,
            grid: { drawOnChartArea: false },
            ticks: {
              color: '#b45309',
              font: { size: 11 },
              callback: v => v + '%'
            }
          }
        }
      }
    });
  }

  /**
   * GRAFIK 2 (KANAN): Grafik Kumpulan Dari Semua Data yang Ada (Combo Bar + Line)
   */
  function renderChartKumpulanSemuaData() {
    const canvas = document.getElementById('chartKumpulanSemuaData');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartKumpulanSemuaDataInstance) {
      chartKumpulanSemuaDataInstance.destroy();
      chartKumpulanSemuaDataInstance = null;
    }

    const totalAdmins = rawUsers.filter(u => AuthModule.isAdmin(u) || u.role === 'admin' || u.role === 'superadmin' || u.role === 'super_admin').length || 1;
    const totalPeserta = rawPresensis.length > 0 
      ? new Set(rawPresensis.map(p => p.nim || p.email || p.id)).size 
      : 0;
    const totalHadir = rawPresensis.filter(p => p.status === 'hadir').length;
    const totalKuotaSemua = rawKegiatans.reduce((a, k) => a + (k.kuota_peserta || 0), 0);
    const totalTidakHadir = Math.max(0, totalKuotaSemua > rawPresensis.length ? (totalKuotaSemua - rawPresensis.length) : rawPresensis.filter(p => p.status === 'tidak_hadir' || p.status === 'alpa' || p.status === 'terlambat').length);
    const totalSiswa = rawSiswa.length;

    const labels = [
      'Akun Admin',
      'Total Peserta',
      'Peserta Hadir',
      'Tidak Hadir',
      'Siswa Terdaftar'
    ];

    const countData = [
      totalAdmins,
      totalPeserta || totalHadir,
      totalHadir,
      totalTidakHadir,
      totalSiswa
    ];

    const maxVal = Math.max(...countData, 1);
    const lineRatios = countData.map(v => Math.min(100, Math.round((v / maxVal) * 100)));

    chartKumpulanSemuaDataInstance = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [
          {
            type: 'bar',
            label: 'Jumlah Akumulasi Data',
            data: countData,
            backgroundColor: [
              '#1e3a8a',
              '#2563eb',
              '#0f766e',
              '#dc2626',
              '#475569'
            ],
            borderWidth: 0,
            borderRadius: { topLeft: 4, topRight: 4 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'line',
            label: 'Distribusi Rasio Data (%)',
            data: lineRatios,
            borderColor: '#0f172a',
            backgroundColor: 'rgba(15, 23, 42, 0.08)',
            borderWidth: 2,
            pointBackgroundColor: '#0f172a',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 1.5,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.25,
            order: 1,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#0f172a',
            titleColor: '#ffffff',
            bodyColor: '#e2e8f0',
            borderColor: '#334155',
            borderWidth: 1,
            padding: 10,
            callbacks: {
              label: function(ctx) {
                if (ctx.dataset.type === 'line') {
                  return ` Rasio Relatif: ${ctx.parsed.y}%`;
                }
                return ` ${ctx.dataset.label}: ${ctx.parsed.y} Record`;
              }
            }
          }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#475569', font: { size: 11, weight: '500' } }
          },
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            beginAtZero: true,
            suggestedMax: Math.max(...countData, 10) + 2,
            grid: { color: '#e2e8f0' },
            ticks: { color: '#64748b', font: { size: 11 } }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            min: 0,
            max: 100,
            grid: { drawOnChartArea: false },
            ticks: {
              color: '#334155',
              font: { size: 11 },
              callback: v => v + '%'
            }
          }
        }
      }
    });
  }

  // ==========================================================================
  // TABEL DATA KOMPARASI
  // ==========================================================================

  function renderAdminKegiatanTable(kegiatans, presensis) {
    const tbody = document.getElementById('adminKegiatanTableBody');
    if (!tbody) return;

    if (!kegiatans || kegiatans.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="py-8 text-center text-slate-500 text-xs">
            Belum ada kegiatan yang dibuat. Klik tombol "Kelola Kegiatan" untuk menambahkan kegiatan pertama Anda.
          </td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = kegiatans.map(k => {
      const kuota = k.kuota_peserta || 0;
      const countHadir = (presensis || []).filter(p => p.id_kegiatan === k.id_kegiatan && (p.status === 'hadir' || p.status === 'terlambat')).length;
      const rate = kuota > 0 ? Math.min(100, Math.round((countHadir / kuota) * 100)) : (countHadir > 0 ? 100 : 0);
      const sisa = Math.max(0, kuota - countHadir);
      const isAktif = k.status_kegiatan === 'aktif';

      const barColor = rate >= 75 ? 'bg-[#1e3a8a]' : (rate >= 40 ? 'bg-blue-600' : 'bg-amber-600');

      return `
        <tr class="hover:bg-slate-50 transition-colors">
          <td class="py-3 px-4 font-semibold text-slate-900">
            <div class="flex items-center gap-2">
              <span class="w-2 h-2 rounded-full shrink-0 ${isAktif ? 'bg-emerald-600' : 'bg-slate-400'}"></span>
              <span class="truncate max-w-[220px]" title="${escapeHtml(k.nama_kegiatan)}">${escapeHtml(k.nama_kegiatan || 'Tanpa Nama')}</span>
            </div>
          </td>
          <td class="py-3 px-4 text-slate-600 tabular-nums">${kuota > 0 ? kuota + ' Orang' : 'Tanpa Kuota'}</td>
          <td class="py-3 px-4 text-slate-900 font-semibold tabular-nums">${countHadir} Orang</td>
          <td class="py-3 px-4">
            <div class="flex items-center gap-2.5">
              <div class="flex-1 bg-slate-200 rounded-full h-2 overflow-hidden min-w-[70px]">
                <div class="h-full ${barColor} rounded-full transition-all duration-300" style="width: ${rate}%"></div>
              </div>
              <span class="font-semibold text-[11px] text-slate-700 tabular-nums min-w-[34px]">${rate}%</span>
            </div>
          </td>
          <td class="py-3 px-4 text-slate-600 tabular-nums">${sisa} Orang</td>
          <td class="py-3 px-4 text-center">
            <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-medium ${isAktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200'}">
              ${isAktif ? 'Aktif' : 'Selesai'}
            </span>
          </td>
          <td class="py-3 px-4 text-center">
            <div class="flex items-center justify-center gap-1.5">
              <a href="layar-qr.html?id=${k.id_kegiatan}" class="px-2.5 py-1 rounded border border-blue-200 bg-blue-50 hover:bg-blue-100 text-[#1e3a8a] font-semibold text-[11px] transition-colors" title="Buka Layar QR">
                QR
              </a>
              <a href="rekap.html?id=${k.id_kegiatan}" class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 font-semibold text-[11px] transition-colors" title="Lihat Rekap Presensi">
                Rekap
              </a>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  // ==========================================================================
  // 3 GRAFIK GLOBAL SUPER ADMIN (MONITORING EKSEKUTIF)
  // ==========================================================================

  function renderChart1TrenGlobal() {
    const canvas = document.getElementById('chartTrenKehadiranGlobal');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartTrenGlobalInstance) chartTrenGlobalInstance.destroy();

    const dailyLabels = [];
    const dailyHadir = [];
    const dailyTelat = [];

    for (let i = 6; i >= 0; i--) {
      const d = new Date();
      d.setDate(d.getDate() - i);
      const dateStr = d.toISOString().split('T')[0];
      dailyLabels.push(d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' }));

      const h = rawPresensis.filter(p => p.waktu_hadir?.startsWith(dateStr) && p.status === 'hadir').length;
      const t = rawPresensis.filter(p => p.waktu_hadir?.startsWith(dateStr) && p.status === 'terlambat').length;

      dailyHadir.push(h);
      dailyTelat.push(t);
    }

    const totalTepat = dailyHadir.reduce((a, b) => a + b, 0);
    const totalTelat = dailyTelat.reduce((a, b) => a + b, 0);
    const elTepat = document.getElementById('statTrenTepat');
    const elTelat = document.getElementById('statTrenTerlambat');
    if (elTepat) elTepat.textContent = totalTepat + ' Org';
    if (elTelat) elTelat.textContent = totalTelat + ' Org';

    chartTrenGlobalInstance = new Chart(ctx, {
      type: 'line',
      data: {
        labels: dailyLabels,
        datasets: [
          {
            label: 'Tepat Waktu',
            data: dailyHadir,
            borderColor: '#1e3a8a',
            backgroundColor: 'rgba(30, 58, 138, 0.08)',
            fill: true,
            tension: 0.25,
            borderWidth: 2.5,
            pointBackgroundColor: '#1e3a8a',
            pointBorderColor: '#ffffff',
            pointRadius: 3.5
          },
          {
            label: 'Terlambat',
            data: dailyTelat,
            borderColor: '#d97706',
            backgroundColor: 'rgba(217, 119, 6, 0.08)',
            fill: true,
            tension: 0.25,
            borderWidth: 2,
            pointBackgroundColor: '#d97706',
            pointBorderColor: '#ffffff',
            pointRadius: 3.5
          }
        ]
      },
      options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            labels: { color: '#334155', font: { weight: '600', size: 11 } }
          }
        },
        scales: {
          x: {
            grid: { color: '#f1f5f9' },
            ticks: { color: '#475569', font: { size: 11 } }
          },
          y: {
            beginAtZero: true,
            suggestedMax: Math.max(...dailyHadir, ...dailyTelat, 4) + 1,
            grid: { color: '#e2e8f0' },
            ticks: { color: '#64748b', stepSize: 1, font: { size: 11 } }
          }
        }
      }
    });
  }

  function renderChart2KategoriDoughnut() {
    const canvas = document.getElementById('chartKategoriKegiatan');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartKategoriInstance) chartKategoriInstance.destroy();

    const sekolahCount = rawKegiatans.filter(k => k.tipe_presensi === 'Tertutup').length;
    const umumCount = rawKegiatans.filter(k => k.tipe_presensi !== 'Tertutup').length;
    const total = sekolahCount + umumCount;

    const cSek = document.getElementById('badgeCountSekolah');
    const pSek = document.getElementById('badgePctSekolah');
    const cUmum = document.getElementById('badgeCountUmum');
    const pUmum = document.getElementById('badgePctUmum');
    if (cSek) cSek.textContent = sekolahCount + ' Sesi';
    if (pSek) pSek.textContent = (total > 0 ? Math.round((sekolahCount / total) * 100) : 0) + '%';
    if (cUmum) cUmum.textContent = umumCount + ' Sesi';
    if (pUmum) pUmum.textContent = (total > 0 ? Math.round((umumCount / total) * 100) : 0) + '%';

    chartKategoriInstance = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Absensi Sekolah', 'Acara Umum'],
        datasets: [{
          data: [sekolahCount || 1, umumCount || 1],
          backgroundColor: ['#1e3a8a', '#3b82f6'],
          borderColor: '#ffffff',
          borderWidth: 2
        }]
      },
      options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { color: '#334155', font: { weight: '600', size: 11 } }
          }
        },
        cutout: '68%'
      }
    });
  }

  function renderChart3TopAdmin() {
    const canvas = document.getElementById('chartTopAdminKegiatan');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');

    if (chartTopAdminInstance) chartTopAdminInstance.destroy();

    const adminMap = {};
    rawKegiatans.forEach(k => {
      const pId = k.id_panitia || 'Unknown';
      adminMap[pId] = (adminMap[pId] || 0) + 1;
    });

    const elTotalRank = document.getElementById('statTotalAdminRank');
    if (elTotalRank) elTotalRank.textContent = Object.keys(adminMap).length;

    const adminNames = [];
    const adminData = [];

    const sortedAdmins = Object.entries(adminMap)
      .sort((a, b) => b[1] - a[1])
      .slice(0, 5);

    sortedAdmins.forEach(([pId, count]) => {
      const u = rawUsers.find(user => user.id === pId);
      adminNames.push(u ? (u.name || u.nama || u.email?.split('@')[0]) : 'Admin');
      adminData.push(count);
    });

    if (adminNames.length === 0) {
      adminNames.push('Admin');
      adminData.push(1);
    }

    chartTopAdminInstance = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: adminNames,
        datasets: [{
          label: 'Jumlah Kegiatan',
          data: adminData,
          backgroundColor: '#1e3a8a',
          borderColor: '#172554',
          borderWidth: 1,
          borderRadius: 4
        }]
      },
      options: {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#475569', font: { size: 11, weight: '500' } }
          },
          y: {
            beginAtZero: true,
            suggestedMax: Math.max(...adminData, 4) + 1,
            grid: { color: '#e2e8f0' },
            ticks: { color: '#64748b', stepSize: 1, font: { size: 11 } }
          }
        }
      }
    });
  }

  /**
   * Helper pencegah XSS
   */
  function escapeHtml(text) {
    if (!text) return '';
    return String(text)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

})();
