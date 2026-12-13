/**
 * Admin Layout Renderer & Component Injector
 * QuickPresensi Web
 *
 * Injects Desktop Fixed Sidebar, Mobile Sidebar, Header Bar, Footer, and Profile/Settings Modals.
 * Gaya Portal Sistem Informasi Akademik Kampus (Putih, Slate, Aksen Navy #1e3a8a).
 */

const AdminLayout = {
  render(activePage = 'dashboard', pageTitle = 'Dashboard Utama') {
    if (!document.getElementById('customThemeStylesheet')) {
      const linkEl = document.createElement('link');
      linkEl.id = 'customThemeStylesheet';
      linkEl.rel = 'stylesheet';
      linkEl.href = 'css/custom-theme.css';
      document.head.appendChild(linkEl);
    }

    const escapeHtml = (str) => String(str || '').replace(/[&<>"']/g, m => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));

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
    const userInitials = userName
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

    const dataSiswaLabel = isSuperAdmin ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa';

    const linkClass = (pageKey) => activePage === pageKey
      ? 'flex items-center gap-3 px-3 py-2 rounded-md text-[13px] bg-blue-50 text-[#1e3a8a] font-semibold border-l-[3px] border-[#1e3a8a]'
      : 'flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors';

    const iconClass = (pageKey) => activePage === pageKey
      ? 'w-4 h-4 text-[#1e3a8a] shrink-0'
      : 'w-4 h-4 text-slate-500 shrink-0';

    const mobileLinkClass = (pageKey) => activePage === pageKey
      ? 'flex items-center px-3 py-2 rounded-md text-[13px] bg-blue-50 text-[#1e3a8a] font-semibold border-l-[3px] border-[#1e3a8a]'
      : 'flex items-center px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:bg-slate-100';

    const sidebarEl = document.getElementById('sidebar-container');
    if (sidebarEl) {
      sidebarEl.innerHTML = `
        <!-- SIDEBAR DESKTOP -->
        <aside class="w-64 bg-white text-slate-800 hidden md:flex flex-col shrink-0 border-r border-slate-200 h-screen fixed inset-y-0 left-0 z-30">
          <div class="h-14 px-5 border-b border-slate-200 flex items-center gap-2.5 shrink-0 bg-white">
            <img src="img/logo.png" alt="Logo QuickPresensi" class="w-7 h-7 object-contain shrink-0">
            <div class="flex items-center gap-1.5 min-w-0">
              <span class="font-bold text-sm tracking-tight text-[#1e3a8a] truncate">QuickPresensi</span>
              <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-[#1e3a8a] border border-slate-200 font-semibold">${isSuperAdmin ? 'Owner' : 'Admin'}</span>
            </div>
          </div>

          <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 min-h-0">
            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider px-3 mb-2">
              Menu Utama
            </div>

            <a href="dashboard.html" class="${linkClass('dashboard')}">
              <svg class="${iconClass('dashboard')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
              </svg>
              <span>Dashboard</span>
            </a>

            ${isSuperAdmin ? `
            <a href="superadmin.html" class="${linkClass('superadmin')}">
              <svg class="${iconClass('superadmin')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
              </svg>
              <span>Panel Super Admin</span>
            </a>
            ` : ''}

            <a href="kegiatan.html" class="${linkClass('kegiatan')}">
              <svg class="${iconClass('kegiatan')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
              <span>Manajemen Kegiatan</span>
            </a>

            <a href="data-siswa.html" class="${linkClass('data-siswa')}">
              <svg class="${iconClass('data-siswa')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
              </svg>
              <span class="leading-snug">${escapeHtml(dataSiswaLabel)}</span>
            </a>

            <a href="monitoring-pengguna.html" class="${linkClass('monitoring-pengguna')}">
              <svg class="${iconClass('monitoring-pengguna')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              <span>Monitoring Pengguna</span>
            </a>

            <a href="rekap.html" class="${linkClass('peserta')}">
              <svg class="${iconClass('peserta')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Data Peserta</span>
            </a>

            <a href="rekap.html" class="${linkClass('rekap')}">
              <svg class="${iconClass('rekap')}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
              </svg>
              <span>Laporan Rekap</span>
            </a>

            <a href="layar-qr.html" target="_blank" class="flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors">
              <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
              </svg>
              <span>Layar QR Proyektor</span>
            </a>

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
                ${escapeHtml(userInitials)}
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
            <a href="dashboard.html" class="${mobileLinkClass('dashboard')}">Dashboard</a>
            ${isSuperAdmin ? `<a href="superadmin.html" class="${mobileLinkClass('superadmin')}">Panel Super Admin</a>` : ''}
            <a href="kegiatan.html" class="${mobileLinkClass('kegiatan')}">Manajemen Kegiatan</a>
            <a href="data-siswa.html" class="${mobileLinkClass('data-siswa')}">${escapeHtml(dataSiswaLabel)}</a>
            <a href="monitoring-pengguna.html" class="${mobileLinkClass('monitoring-pengguna')}">Monitoring Pengguna</a>
            <a href="rekap.html" class="${mobileLinkClass('peserta')}">Data Peserta</a>
            <a href="rekap.html" class="${mobileLinkClass('rekap')}">Laporan Rekap</a>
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
            <h1 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight">${escapeHtml(pageTitle)}</h1>
            <span class="hidden lg:inline-block text-slate-300">|</span>
            <span class="hidden lg:inline-block text-xs text-slate-500 font-normal">${escapeHtml(todayLabel)}</span>
          </div>
          <div class="flex items-center gap-3">
            <div class="hidden sm:flex flex-col text-right">
              <span class="text-xs font-semibold text-slate-900">${escapeHtml(userName)}</span>
              <span class="text-[11px] text-[#1e3a8a] font-medium">${escapeHtml(userInstansi)}</span>
            </div>
            <div class="w-8 h-8 rounded-md bg-[#1e3a8a] text-white font-semibold text-xs flex items-center justify-center">
              ${escapeHtml(userInitials)}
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
      <!-- MODAL PROFIL SAYA -->
      <div id="modalProfileSaya" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40">
        <div class="bg-white border border-slate-200 rounded-lg p-6 max-w-md w-full space-y-4 text-slate-900 relative">
          <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">
              <span>Profil Pengguna</span>
            </h3>
            <button onclick="AdminLayout.closeProfileModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <div class="space-y-3 text-xs">
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Nama Lengkap</label>
              <div class="p-2.5 rounded-md bg-slate-50 border border-slate-200 font-semibold text-slate-900">${user.name || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Alamat Email</label>
              <div class="p-2.5 rounded-md bg-slate-50 border border-slate-200 font-semibold text-slate-900">${user.email || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Peran / Hak Akses</label>
              <div class="p-2.5 rounded-md bg-blue-50 border border-blue-200 font-bold text-[#1e3a8a] uppercase tracking-wider">${user.role || '-'}</div>
            </div>
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Instansi</label>
              <div class="p-2.5 rounded-md bg-slate-50 border border-slate-200 font-semibold text-slate-900">${user.instansi || '-'}</div>
            </div>
          </div>
          <div class="pt-2">
            <button onclick="AdminLayout.closeProfileModal()" class="w-full py-2.5 rounded-md bg-[#1e3a8a] hover:bg-[#172554] font-semibold text-xs text-white transition cursor-pointer">Tutup</button>
          </div>
        </div>
      </div>

      <!-- MODAL PENGATURAN AKUN -->
      <div id="modalAccountSettings" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40">
        <div class="bg-white border border-slate-200 rounded-lg p-6 max-w-md w-full space-y-4 text-slate-900 relative">
          <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">
              <span>Pengaturan Akun &amp; Supabase</span>
            </h3>
            <button onclick="AdminLayout.closeAccountSettingsModal()" class="p-1 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
          </div>
          <div class="space-y-3 text-xs">
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Project Supabase URL</label>
              <input type="text" id="cfgSupabaseUrl" value="${window.CONFIG.SUPABASE_URL}" placeholder="https://xyz.supabase.co" class="w-full p-2.5 rounded-md bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-[#1e3a8a] font-mono text-[11px]">
            </div>
            <div>
              <label class="text-slate-500 font-semibold block mb-1">Supabase Anon Key</label>
              <textarea id="cfgSupabaseKey" rows="2" placeholder="eyJhbGciOi..." class="w-full p-2.5 rounded-md bg-white border border-slate-300 text-slate-900 focus:outline-none focus:border-[#1e3a8a] font-mono text-[10px]">${window.CONFIG.SUPABASE_ANON_KEY}</textarea>
            </div>
            <p class="text-[11px] text-slate-500">Kredensial disimpan langsung di browser dan akan menghubungkan aplikasi ke database online Anda.</p>
          </div>
          <div class="flex gap-2 pt-2">
            <button onclick="AdminLayout.closeAccountSettingsModal()" class="flex-1 py-2.5 rounded-md bg-slate-100 hover:bg-slate-200 font-semibold text-xs text-slate-700 transition cursor-pointer">Batal</button>
            <button onclick="AdminLayout.saveConfig()" class="flex-1 py-2.5 rounded-md bg-[#1e3a8a] hover:bg-[#172554] font-semibold text-xs text-white transition cursor-pointer">Simpan &amp; Muat Ulang</button>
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
