/**
 * dashboard.js - Logika Role-Based Access Dashboard & Visualisasi Chart.js
 * QuickPresensi Web
 *
 * Mendukung:
 * 1. Analisis Terpadu Dual-Grafik (Mirip Layout Fanruan / Excel Sales Analysis):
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

    // Update nama di hero banner
    const heroName = document.getElementById('heroUserName');
    if (heroName) {
      heroName.textContent = currentUser.name || (isSuperAdmin ? 'Super Admin' : 'Guru / Admin');
    }

    // Update teks tombol hero sesuai role
    const btnHeroText = document.getElementById('heroBtnDataSiswaText');
    if (btnHeroText) {
      btnHeroText.textContent = isSuperAdmin ? 'Data Siswa yang Sudah Terdaftar' : 'Tambahkan Data Siswa';
    }

    // 2. Injeksi Sidebar Desktop & Mobile, Topbar Header, dan Footer
    AdminLayout.render('dashboard', 'Dashboard Utama');

    // 3. Tarik Data Database Supabase
    await loadDashboardData();
  });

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

    if (view === 'dual') {
      if (secDual) secDual.classList.remove('hidden');
      if (secGlobal) secGlobal.classList.add('hidden');
      if (btnDual) {
        btnDual.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all bg-emerald-400 text-slate-950 shadow-md cursor-pointer flex items-center gap-1.5';
      }
      if (btnGlobal) {
        btnGlobal.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-emerald-200 hover:text-white transition-all cursor-pointer flex items-center gap-1.5';
      }
      renderChartAdminAkunSendiri();
      renderChartKumpulanSemuaData();
    } else {
      if (secGlobal) secGlobal.classList.remove('hidden');
      if (secDual) secDual.classList.add('hidden');
      if (btnGlobal) {
        btnGlobal.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all bg-emerald-400 text-slate-950 shadow-md cursor-pointer flex items-center gap-1.5';
      }
      if (btnDual) {
        btnDual.className = 'px-4 py-2 rounded-xl text-xs font-semibold text-emerald-200 hover:text-white transition-all cursor-pointer flex items-center gap-1.5';
      }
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
    document.getElementById('statPerforma').textContent = rate >= 85 ? 'Sangat Baik ⭐' : (rate >= 60 ? 'Cukup Baik 👍' : 'Perlu Evaluasi ⚠️');

    // 3. Update Badges Ringkasan
    updateBadgesRingkasan(rawKegiatans, rawPresensis, rawSiswa);

    // 4. Default Tampilan: Tampilkan Analisis Dual-Grafik (Sesuai Permintaan User)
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
    document.getElementById('statPerforma').textContent = rate >= 85 ? 'Sangat Baik ⭐' : (rate >= 60 ? 'Cukup Baik 👍' : 'Perlu Evaluasi ⚠️');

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

    // Ambil data kegiatan yang relevan (maksimal 6 sesi terbaru)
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
            backgroundColor: 'rgba(52, 211, 153, 0.75)',
            borderColor: '#10b981',
            borderWidth: 1.5,
            borderRadius: { topLeft: 5, topRight: 5 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'bar',
            label: 'Peserta Hadir',
            data: hadirData,
            backgroundColor: 'rgba(45, 212, 191, 0.85)',
            borderColor: '#14b8a6',
            borderWidth: 1.5,
            borderRadius: { topLeft: 5, topRight: 5 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'line',
            label: '% Kehadiran',
            data: rateData,
            borderColor: '#f59e0b',
            backgroundColor: 'rgba(245, 158, 11, 0.15)',
            borderWidth: 3,
            pointBackgroundColor: '#f59e0b',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 1.5,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.35,
            order: 1,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(10, 32, 22, 0.95)',
            titleColor: '#ffffff',
            bodyColor: '#a7f3d0',
            borderColor: '#34d399',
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
            ticks: { color: '#d1fae5', font: { size: 10, weight: 'bold' } }
          },
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            beginAtZero: true,
            suggestedMax: Math.max(...targetData, 10) + 5,
            grid: { color: 'rgba(255, 255, 255, 0.08)' },
            ticks: { color: '#a7f3d0', font: { size: 10 } }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            min: 0,
            max: 100,
            grid: { drawOnChartArea: false },
            ticks: {
              color: '#fde68a',
              font: { size: 10 },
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

    // 1. Data Akun Admin Terdaftar
    const totalAdmins = rawUsers.filter(u => AuthModule.isAdmin(u) || u.role === 'admin' || u.role === 'superadmin' || u.role === 'super_admin').length || 1;

    // 2. Data Banyaknya Peserta Kegiatan
    const totalPeserta = rawPresensis.length > 0 
      ? new Set(rawPresensis.map(p => p.nim || p.email || p.id)).size 
      : 0;

    // 3. Data Peserta yang Hadir
    const totalHadir = rawPresensis.filter(p => p.status === 'hadir').length;

    // 4. Data Peserta yang Tidak Hadir
    const totalKuotaSemua = rawKegiatans.reduce((a, k) => a + (k.kuota_peserta || 0), 0);
    const totalTidakHadir = Math.max(0, totalKuotaSemua > rawPresensis.length ? (totalKuotaSemua - rawPresensis.length) : rawPresensis.filter(p => p.status === 'tidak_hadir' || p.status === 'alpa' || p.status === 'terlambat').length);

    // 5. Data Siswa yang Terdaftar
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

    // Rasio / Distribusi untuk Line Curve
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
              'rgba(245, 158, 11, 0.85)',  // Amber / Gold (Akun Admin)
              'rgba(14, 165, 233, 0.85)',  // Sky Blue (Total Peserta)
              'rgba(16, 185, 129, 0.85)',  // Emerald Green (Peserta Hadir)
              'rgba(244, 63, 94, 0.85)',   // Rose Red (Tidak Hadir)
              'rgba(168, 85, 247, 0.85)'   // Purple (Siswa Terdaftar)
            ],
            borderColor: [
              '#f59e0b',
              '#0ea5e9',
              '#10b981',
              '#f43f5e',
              '#a855f7'
            ],
            borderWidth: 1.5,
            borderRadius: { topLeft: 6, topRight: 6 },
            order: 2,
            yAxisID: 'y'
          },
          {
            type: 'line',
            label: 'Distribusi Rasio Data (%)',
            data: lineRatios,
            borderColor: '#38bdf8',
            backgroundColor: 'rgba(56, 189, 248, 0.15)',
            borderWidth: 3,
            pointBackgroundColor: '#38bdf8',
            pointBorderColor: '#ffffff',
            pointBorderWidth: 1.5,
            pointRadius: 5,
            pointHoverRadius: 7,
            tension: 0.35,
            order: 1,
            yAxisID: 'y1'
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
          mode: 'index',
          intersect: false
        },
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(10, 32, 22, 0.95)',
            titleColor: '#ffffff',
            bodyColor: '#a7f3d0',
            borderColor: '#38bdf8',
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
            ticks: { color: '#d1fae5', font: { size: 10, weight: 'bold' } }
          },
          y: {
            type: 'linear',
            display: true,
            position: 'left',
            beginAtZero: true,
            suggestedMax: Math.max(...countData, 10) + 2,
            grid: { color: 'rgba(255, 255, 255, 0.08)' },
            ticks: { color: '#a7f3d0', font: { size: 10 } }
          },
          y1: {
            type: 'linear',
            display: true,
            position: 'right',
            min: 0,
            max: 100,
            grid: { drawOnChartArea: false },
            ticks: {
              color: '#bae6fd',
              font: { size: 10 },
              callback: v => v + '%'
            }
          }
        }
      }
    });
  }

  // ==========================================================================
  // TABEL DATA KOMPARASI (MIRIP TABEL DI BAWAH GRAFIK REFERENSI)
  // ==========================================================================

  function renderAdminKegiatanTable(kegiatans, presensis) {
    const tbody = document.getElementById('adminKegiatanTableBody');
    if (!tbody) return;

    if (!kegiatans || kegiatans.length === 0) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="py-8 text-center text-emerald-200/60 text-xs">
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

      // Warna progress bar horizontal di dalam sel
      const barColor = rate >= 75 ? 'from-emerald-400 to-teal-400' : (rate >= 40 ? 'from-cyan-400 to-sky-500' : 'from-amber-400 to-rose-400');

      return `
        <tr class="hover:bg-white/5 transition-colors">
          <td class="py-3.5 px-4 font-bold text-white flex items-center gap-2">
            <span class="w-2 h-2 rounded-full ${isAktif ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400'}"></span>
            <span class="truncate max-w-[200px]" title="${escapeHtml(k.nama_kegiatan)}">${escapeHtml(k.nama_kegiatan || 'Tanpa Nama')}</span>
          </td>
          <td class="py-3.5 px-4 text-emerald-200 font-semibold">${kuota > 0 ? kuota + ' Orang' : 'Tanpa Kuota'}</td>
          <td class="py-3.5 px-4 text-teal-300 font-bold">${countHadir} Orang</td>
          <td class="py-3.5 px-4">
            <div class="flex items-center gap-2.5">
              <div class="flex-1 bg-black/40 rounded-full h-2.5 overflow-hidden border border-white/10 min-w-[70px]">
                <div class="h-full bg-gradient-to-r ${barColor} rounded-full transition-all duration-500" style="width: ${rate}%"></div>
              </div>
              <span class="font-extrabold text-[11px] text-white min-w-[34px]">${rate}%</span>
            </div>
          </td>
          <td class="py-3.5 px-4 text-rose-300 font-semibold">${sisa} Orang</td>
          <td class="py-3.5 px-4 text-center">
            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold ${isAktif ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-slate-500/20 text-slate-300 border border-slate-400/30'}">
              ${isAktif ? 'Aktif' : 'Selesai'}
            </span>
          </td>
          <td class="py-3.5 px-4 text-center">
            <div class="flex items-center justify-center gap-1.5">
              <a href="layar-qr.html?id=${k.id_kegiatan}" class="px-2.5 py-1 rounded-lg bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-300 border border-emerald-400/30 font-bold text-[11px] transition" title="Buka Layar QR">
                QR
              </a>
              <a href="rekap.html?id=${k.id_kegiatan}" class="px-2.5 py-1 rounded-lg bg-cyan-500/20 hover:bg-cyan-500/30 text-cyan-300 border border-cyan-400/30 font-bold text-[11px] transition" title="Lihat Rekap Presensi">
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

    const gradHadir = ctx.createLinearGradient(0, 0, 0, 300);
    gradHadir.addColorStop(0, 'rgba(52, 211, 153, 0.45)');
    gradHadir.addColorStop(1, 'rgba(52, 211, 153, 0.02)');

    const gradTelat = ctx.createLinearGradient(0, 0, 0, 300);
    gradTelat.addColorStop(0, 'rgba(251, 191, 36, 0.35)');
    gradTelat.addColorStop(1, 'rgba(251, 191, 36, 0.02)');

    chartTrenGlobalInstance = new Chart(ctx, {
      type: 'line',
      data: {
        labels: dailyLabels,
        datasets: [
          {
            label: 'Tepat Waktu',
            data: dailyHadir,
            borderColor: '#34d399',
            backgroundColor: gradHadir,
            fill: true,
            tension: 0.38,
            borderWidth: 3,
            pointBackgroundColor: '#34d399',
            pointBorderColor: '#ffffff',
            pointRadius: 4
          },
          {
            label: 'Terlambat',
            data: dailyTelat,
            borderColor: '#fbbf24',
            backgroundColor: gradTelat,
            fill: true,
            tension: 0.38,
            borderWidth: 2.5,
            pointBackgroundColor: '#fbbf24',
            pointBorderColor: '#ffffff',
            pointRadius: 4
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: true,
            labels: { color: '#d1fae5', font: { weight: 'bold', size: 11 } }
          }
        },
        scales: {
          x: {
            grid: { color: 'rgba(255, 255, 255, 0.08)' },
            ticks: { color: '#a7f3d0', font: { size: 10, weight: 'bold' } }
          },
          y: {
            beginAtZero: true,
            suggestedMax: Math.max(...dailyHadir, ...dailyTelat, 4) + 1,
            grid: { color: 'rgba(255, 255, 255, 0.08)' },
            ticks: { color: '#a7f3d0', stepSize: 1, font: { size: 10, weight: 'bold' } }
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

    chartKategoriInstance = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Absensi Sekolah', 'Acara Umum'],
        datasets: [{
          data: [sekolahCount || 1, umumCount || 1],
          backgroundColor: ['#10b981', '#06b6d4'],
          borderColor: '#0f2e21',
          borderWidth: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { color: '#d1fae5', font: { weight: 'bold', size: 11 } }
          }
        },
        cutout: '70%'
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

    const adminNames = [];
    const adminData = [];

    const sortedAdmins = Object.entries(adminMap)
      .sort((a, b) => b[1] - a[1])
      .slice(0, 5);

    sortedAdmins.forEach(([pId, count]) => {
      const u = rawUsers.find(user => user.id === pId);
      adminNames.push(u ? (u.nama || u.email?.split('@')[0]) : 'Admin');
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
          backgroundColor: 'rgba(52, 211, 153, 0.85)',
          borderColor: '#10b981',
          borderWidth: 1.5,
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { color: '#d1fae5', font: { size: 11, weight: 'bold' } }
          },
          y: {
            beginAtZero: true,
            suggestedMax: Math.max(...adminData, 4) + 1,
            grid: { color: 'rgba(255, 255, 255, 0.08)' },
            ticks: { color: '#a7f3d0', stepSize: 1, font: { size: 10, weight: 'bold' } }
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
