/**
 * rekap.js - Manajemen Kehadiran Siswa & Laporan Rekapitulasi Presensi
 * QuickPresensi Web
 *
 * Fitur:
 * 1. Menampilkan seluruh siswa di kelas/sesi dari database Supabase (master_peserta & mahasiswa)
 * 2. Siswa yang sudah scan QR otomatis berstatus "Hadir" (warna hijau)
 * 3. Guru/Admin dapat mengelola kehadiran manual siswa (Sakit, Izin, Alpa, Hadir) dengan 1 klik tombol
 * 4. Data tersimpan dan ter-update secara instan ke database Supabase (tabel public.presensi)
 * 5. Ekspor laporan lengkap ke file Excel/CSV
 */

(function () {
  'use strict';

  let myKegiatans = [];
  let currentKegiatanId = null;
  let currentKegiatanObj = null;
  let rawMasterPeserta = [];
  let allMergedAttendees = [];
  let selectedKelasFilter = '';
  let activeStatusFilter = 'semua';
  let activeSeminarFilter = 'semua';
  let isUpdatingStatus = false;
  let currentUser = null;

  document.addEventListener('DOMContentLoaded', async function () {
    // 1. Verifikasi Autentikasi Pengguna (Admin & Super Admin)
    currentUser = await AuthModule.requireAuth(['admin', 'superadmin', 'super_admin']);
    if (!currentUser) return;

    // 2. Render Sidebar, Topbar Header, dan Layout Dinamis
    AdminLayout.render('rekap', 'Laporan Rekap Presensi');

    // 3. Tarik Daftar Sesi Kegiatan dari Database Supabase
    await loadKegiatanList();

    // 4. Tarik Master Peserta & Isi Dropdown Filter Kelas
    await loadMasterPeserta();

    // 5. Muat Data Rekap untuk Kegiatan Pertama atau dari URL (?id=...)
    const urlParams = new URLSearchParams(window.location.search);
    const queryId = urlParams.get('id');

    if (queryId && myKegiatans.some(k => String(k.id_kegiatan) === String(queryId))) {
      currentKegiatanId = queryId;
    } else if (myKegiatans.length > 0) {
      currentKegiatanId = myKegiatans[0].id_kegiatan;
    }

    const selectKeg = document.getElementById('selectKegiatan');
    if (selectKeg && currentKegiatanId) {
      selectKeg.value = currentKegiatanId;
    }

    if (currentKegiatanId) {
      await loadRekapData(currentKegiatanId);
    }
  });

  /**
   * Mengambil daftar kegiatan sesuai hak akses (Multi-tenancy)
   */
  async function loadKegiatanList() {
    try {
      let qKeg = window.supabaseClient.from('kegiatan').select('*').order('id_kegiatan', { ascending: false });

      // Multi-tenancy: admin biasa hanya melihat kegiatan miliknya, superadmin melihat semua
      if (!AuthModule.isSuperAdmin(currentUser)) {
        qKeg = qKeg.eq('id_panitia', currentUser.id);
      }

      const { data, error } = await qKeg;
      if (error) throw error;

      myKegiatans = data || [];
      const selectKeg = document.getElementById('selectKegiatan');

      if (!selectKeg) return;

      if (myKegiatans.length === 0) {
        selectKeg.innerHTML = '<option value="">Belum ada kegiatan/sesi kelas</option>';
        const tbody = document.getElementById('attendeeTableBody');
        if (tbody) {
          tbody.innerHTML = `
            <tr>
              <td colspan="6" class="text-center py-12 text-emerald-200/70 italic">
                Belum ada kegiatan yang terdaftar. Buat sesi terlebih dahulu di menu "Manajemen Kegiatan".
              </td>
            </tr>
          `;
        }
        return;
      }

      selectKeg.innerHTML = myKegiatans.map(k => {
        const isSekolah = k.tipe_presensi === 'Tertutup';
        const icon = isSekolah ? '📋' : '🌐';
        return `
          <option value="${k.id_kegiatan}">
            ${icon} ${escapeHtml(k.nama_kegiatan)} (${k.tanggal_kegiatan || '-'})
          </option>
        `;
      }).join('');
    } catch (err) {
      console.error('Gagal mengambil daftar kegiatan:', err);
    }
  }

  /**
   * Mengambil data master siswa dari tabel master_peserta & mengisi filter kelas
   */
  async function loadMasterPeserta() {
    try {
      let query = window.supabaseClient.from('master_peserta').select('*');

      // Filter kepemilikan admin jika bukan superadmin
      if (!AuthModule.isSuperAdmin(currentUser)) {
        query = query.eq('user_id', currentUser.id);
      }

      const { data, error } = await query;
      if (error) {
        console.warn('Catatan master_peserta:', error.message);
      }

      rawMasterPeserta = data || [];

      // Kumpulkan semua kelas unik untuk dropdown filter
      const kelasSet = new Set();
      rawMasterPeserta.forEach(s => {
        if (s.kelas_kelompok && s.kelas_kelompok.trim()) {
          kelasSet.add(s.kelas_kelompok.trim());
        }
      });

      const selectKelas = document.getElementById('selectKelasFilter');
      if (selectKelas) {
        const sortedKelas = Array.from(kelasSet).sort();
        selectKelas.innerHTML = '<option value="">Semua Kelas</option>' +
          sortedKelas.map(k => `<option value="${escapeHtml(k)}">${escapeHtml(k)}</option>`).join('');
      }
    } catch (err) {
      console.warn('Gagal memuat master_peserta:', err);
    }
  }

  /**
   * Handler saat dropdown kegiatan diganti oleh guru/admin
   */
  window.changeKegiatanSelection = async function () {
    const select = document.getElementById('selectKegiatan');
    if (!select) return;
    currentKegiatanId = select.value;

    // Periksa apakah kegiatan memiliki informasi kelas spesifik
    const keg = myKegiatans.find(k => String(k.id_kegiatan) === String(currentKegiatanId));
    if (keg && keg.deskripsi) {
      let targetKelas = '';
      keg.deskripsi.split('\n').forEach(line => {
        if (line.startsWith('Kelas: ')) targetKelas = line.replace('Kelas: ', '').trim();
      });
      const selectKelas = document.getElementById('selectKelasFilter');
      if (selectKelas && targetKelas) {
        // Cek apakah opsi kelas ada di dropdown
        const hasOption = Array.from(selectKelas.options).some(o => o.value === targetKelas);
        if (hasOption) {
          selectKelas.value = targetKelas;
          selectedKelasFilter = targetKelas;
        }
      }
    }

    await loadRekapData(currentKegiatanId);
  };

  /**
   * Handler saat dropdown filter kelas diganti oleh guru/admin
   */
  window.changeKelasSelection = async function () {
    const select = document.getElementById('selectKelasFilter');
    selectedKelasFilter = select ? select.value.trim() : '';
    await loadRekapData(currentKegiatanId);
  };

  /**
   * Memuat data rekap presensi (Otomatis menyesuaikan Mode Absensi Sekolah vs Mode Seminar/Acara Umum)
   */
  async function loadRekapData(kegiatanId) {
    if (!kegiatanId) return;

    currentKegiatanObj = myKegiatans.find(k => String(k.id_kegiatan) === String(kegiatanId));
    if (!currentKegiatanObj) return;

    const isSekolah = currentKegiatanObj.tipe_presensi === 'Tertutup';

    // 1. Perbarui Badge Tipe Kegiatan di UI
    const badgeTipe = document.getElementById('kegiatanTypeBadge');
    if (badgeTipe) {
      if (isSekolah) {
        badgeTipe.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-teal-500/20 text-teal-300 border border-teal-400/35';
        badgeTipe.innerHTML = '<span>📋</span> Absensi Sekolah';
      } else {
        badgeTipe.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/35';
        badgeTipe.innerHTML = '<span>🌐</span> Acara Umum / Seminar';
      }
    }

    // 2. Sesuaikan Header, Kartu Statistik, dan Filter Tabs Berdasarkan Tipe Kegiatan
    const titleEl = document.getElementById('rekapTitle');
    const subTitleEl = document.getElementById('rekapSubtitle');
    const wrapFilterKelas = document.getElementById('wrapFilterKelas');
    const statsContainerSekolah = document.getElementById('statsContainerSekolah');
    const statsContainerSeminar = document.getElementById('statsContainerSeminar');
    const filterTabsSekolah = document.getElementById('filterTabsSekolah');
    const filterTabsSeminar = document.getElementById('filterTabsSeminar');
    const tableTitle = document.getElementById('tableTitle');
    const tableGuruTip = document.getElementById('tableGuruTip');
    const thColNama = document.getElementById('thColNama');
    const thColKelas = document.getElementById('thColKelas');
    const thColAksi = document.getElementById('thColAksi');
    const inputSearch = document.getElementById('inputSearchAttendee');

    if (isSekolah) {
      // === MODE ABSENSI SEKOLAH ===
      if (titleEl) titleEl.textContent = 'Laporan Rekapitulasi & Presensi Kelas';
      if (subTitleEl) subTitleEl.textContent = 'Pantau siswa yang hadir via scan QR, serta kelola status manual (Sakit, Izin, Alpa) bagi siswa yang belum hadir.';
      if (wrapFilterKelas) wrapFilterKelas.classList.remove('hidden');
      if (statsContainerSekolah) statsContainerSekolah.classList.remove('hidden');
      if (statsContainerSeminar) statsContainerSeminar.classList.add('hidden');
      if (filterTabsSekolah) filterTabsSekolah.classList.remove('hidden');
      if (filterTabsSeminar) filterTabsSeminar.classList.add('hidden');
      if (tableTitle) tableTitle.textContent = 'Daftar Kehadiran Siswa';
      if (tableGuruTip) tableGuruTip.classList.remove('hidden');
      if (thColNama) thColNama.textContent = 'Siswa';
      if (thColKelas) thColKelas.textContent = 'Kelas / Rombel';
      if (thColAksi) thColAksi.classList.remove('hidden');
      if (inputSearch) inputSearch.placeholder = 'Cari berdasarkan nama siswa atau NIS/Kelas...';
    } else {
      // === MODE SEMINAR & ACARA UMUM ===
      const namaKeg = currentKegiatanObj.nama_kegiatan || 'Seminar';
      if (titleEl) titleEl.textContent = `Laporan Rekapitulasi Presensi: ${namaKeg}`;
      if (subTitleEl) subTitleEl.textContent = `Daftar seluruh peserta yang telah melakukan presensi pada sesi ${namaKeg}.`;
      if (wrapFilterKelas) wrapFilterKelas.classList.add('hidden');
      if (statsContainerSekolah) statsContainerSekolah.classList.add('hidden');
      if (statsContainerSeminar) statsContainerSeminar.classList.remove('hidden');
      if (filterTabsSekolah) filterTabsSekolah.classList.add('hidden');
      if (filterTabsSeminar) filterTabsSeminar.classList.remove('hidden');
      if (tableTitle) tableTitle.textContent = 'Daftar Kehadiran Peserta Seminar';
      if (tableGuruTip) tableGuruTip.classList.add('hidden');
      if (thColNama) thColNama.textContent = 'Nama Peserta';
      if (thColKelas) thColKelas.textContent = 'NIM / Instansi';
      if (thColAksi) thColAksi.classList.add('hidden');
      if (inputSearch) inputSearch.placeholder = 'Cari berdasarkan nama peserta atau NIM / Instansi...';
    }

    // 3. Tarik data presensi tersimpan untuk sesi kegiatan ini
    let presensiList = [];
    try {
      const { data, error: pErr } = await window.supabaseClient
        .from('presensi')
        .select('*')
        .eq('id_kegiatan', kegiatanId)
        .order('waktu_hadir', { ascending: false });

      if (pErr) console.warn('Peringatan membaca tabel presensi:', pErr);
      presensiList = data || [];
    } catch (err) {
      console.error('Error membaca data presensi:', err);
    }

    let presensiMap = {};
    presensiList.forEach(p => {
      if (p.nim) presensiMap[p.nim.trim()] = p;
    });

    allMergedAttendees = [];

    if (isSekolah) {
      // ==========================================
      // LOGIKA DATA: ABSENSI SEKOLAH (BERBASIS KELAS)
      // ==========================================
      let targetKelas = selectedKelasFilter;
      if (!targetKelas && currentKegiatanObj.deskripsi) {
        currentKegiatanObj.deskripsi.split('\n').forEach(line => {
          if (line.startsWith('Kelas: ')) targetKelas = line.replace('Kelas: ', '').trim();
        });
      }

      let studentPool = [...rawMasterPeserta];
      if (targetKelas) {
        const classFiltered = studentPool.filter(s => (s.kelas_kelompok || '').toLowerCase().trim() === targetKelas.toLowerCase().trim());
        if (classFiltered.length > 0) {
          studentPool = classFiltered;
        }
      }

      const recordedNims = new Set();
      if (studentPool.length > 0) {
        studentPool.forEach(s => {
          const sNim = (s.nim_identitas || '').trim();
          recordedNims.add(sNim);

          const record = presensiMap[sNim];
          if (record) {
            const statusKehadiran = record.status_kehadiran || (record.status === 'hadir' || record.status === 'terlambat' ? 'Hadir' : 'Hadir');
            allMergedAttendees.push({
              nim: sNim,
              nama: s.nama_lengkap || 'Siswa ' + sNim,
              kelas: s.kelas_kelompok || targetKelas || 'Kelas',
              waktu_hadir: record.waktu_hadir,
              statusKehadiran: statusKehadiran,
              status: record.status || 'hadir',
              metode: record.jarak_meter > 0 ? `${record.jarak_meter} m (Scan QR)` : (record.status_kehadiran && record.status_kehadiran !== 'Hadir' ? 'Manual Guru' : 'Scan QR'),
              hasRecord: true
            });
          } else {
            allMergedAttendees.push({
              nim: sNim,
              nama: s.nama_lengkap || 'Siswa ' + sNim,
              kelas: s.kelas_kelompok || targetKelas || 'Kelas',
              waktu_hadir: null,
              statusKehadiran: 'Belum Hadir',
              status: 'belum_hadir',
              metode: '-',
              hasRecord: false
            });
          }
        });
      }

      // Tambahkan siswa lain yang ada di presensi tapi belum tercatat di filter rombel
      Object.keys(presensiMap).forEach(pNim => {
        if (!recordedNims.has(pNim)) {
          recordedNims.add(pNim);
          const record = presensiMap[pNim];
          allMergedAttendees.push({
            nim: pNim,
            nama: 'Siswa ' + pNim,
            kelas: targetKelas || 'Kelas',
            waktu_hadir: record.waktu_hadir,
            statusKehadiran: record.status_kehadiran || 'Hadir',
            status: record.status || 'hadir',
            metode: record.jarak_meter > 0 ? `${record.jarak_meter} m (Scan QR)` : 'Scan QR',
            hasRecord: true
          });
        }
      });

      // Urutkan siswa berdasarkan nama
      allMergedAttendees.sort((a, b) => a.nama.localeCompare(b.nama));
      calculateAndRenderStatsSekolah();

    } else {
      // ==========================================
      // LOGIKA DATA: SEMINAR & ACARA UMUM
      // ==========================================
      // Peserta murni berasal dari yang sudah melakukan presensi di sesi acara ini
      const nims = presensiList.map(p => p.nim).filter(Boolean);
      let mhsMap = {};

      if (nims.length > 0) {
        try {
          const { data: mhsData, error: mhsErr } = await window.supabaseClient
            .from('mahasiswa')
            .select('*')
            .in('nim', nims);

          if (!mhsErr && mhsData) {
            mhsData.forEach(m => {
              if (m.nim) mhsMap[m.nim.trim()] = m;
            });
          }
        } catch (mErr) {
          console.warn('Peringatan mengambil profil mahasiswa/peserta:', mErr);
        }
      }

      presensiList.forEach(record => {
        const pNim = (record.nim || '').trim();
        const mhs = mhsMap[pNim] || {};
        const namaPeserta = mhs.nama_lengkap || (pNim ? pNim : 'Peserta Seminar');

        // Deteksi rincian instansi / prodi / jurusan dari data_tambahan JSONB atau program_studi
        let instansi = mhs.program_studi || '-';
        const extra = record.data_tambahan || {};
        if (extra.fakultas || extra.prodi) {
          instansi = `${extra.fakultas || ''} - ${extra.prodi || ''}`.replace(/^ - | - $/g, '');
        } else if (extra.jurusan || extra.kelas) {
          instansi = `${extra.jurusan || ''} ${extra.kelas ? `(${extra.kelas})` : ''}`.trim();
        } else if (extra.jenjang === 'MTs' && extra.kelas) {
          instansi = `Kelas ${extra.kelas}`;
        } else if (extra.jenjang === 'Guru') {
          instansi = 'Tenaga Pendidik / Guru';
        }

        const isLate = record.status === 'terlambat';

        allMergedAttendees.push({
          nim: pNim,
          nama: namaPeserta,
          kelas: instansi,
          instansi: instansi,
          dataTambahan: extra,
          waktu_hadir: record.waktu_hadir,
          status: record.status || 'hadir',
          statusKehadiran: isLate ? 'Terlambat' : 'Tepat Waktu',
          metode: record.jarak_meter > 0 ? `${record.jarak_meter} m (Scan QR)` : 'Scan QR',
          hasRecord: true
        });
      });

      // Urutkan peserta seminar berdasarkan waktu presensi terbaru
      allMergedAttendees.sort((a, b) => {
        if (a.waktu_hadir && b.waktu_hadir) {
          return new Date(b.waktu_hadir) - new Date(a.waktu_hadir);
        }
        return a.nama.localeCompare(b.nama);
      });

      calculateAndRenderStatsSeminar();
    }

    // Render Tabel & Terapkan Filter
    filterAttendeeTable();
  }

  /**
   * Menghitung statistik ringkasan kehadiran untuk Mode Absensi Sekolah
   */
  function calculateAndRenderStatsSekolah() {
    const total = allMergedAttendees.length;
    const hadir = allMergedAttendees.filter(a => a.statusKehadiran === 'Hadir').length;
    const sakit = allMergedAttendees.filter(a => a.statusKehadiran === 'Sakit').length;
    const izin = allMergedAttendees.filter(a => a.statusKehadiran === 'Izin').length;
    const alpa = allMergedAttendees.filter(a => a.statusKehadiran === 'Alpa' || a.statusKehadiran === 'Belum Hadir').length;

    const elTotal = document.getElementById('statTotalPeserta');
    const elHadir = document.getElementById('statHadir');
    const elSakit = document.getElementById('statSakit');
    const elIzin = document.getElementById('statIzin');
    const elAlpa = document.getElementById('statAlpa');

    if (elTotal) elTotal.textContent = total + ' Org';
    if (elHadir) elHadir.textContent = hadir + ' Org';
    if (elSakit) elSakit.textContent = sakit + ' Org';
    if (elIzin) elIzin.textContent = izin + ' Org';
    if (elAlpa) elAlpa.textContent = alpa + ' Org';

    // Perbarui badge angka pada tab filter sekolah
    const bAll = document.getElementById('badgeFilterAll');
    const bHadir = document.getElementById('badgeFilterHadir');
    const bSakit = document.getElementById('badgeFilterSakit');
    const bIzin = document.getElementById('badgeFilterIzin');
    const bAlpa = document.getElementById('badgeFilterAlpa');

    if (bAll) bAll.textContent = total;
    if (bHadir) bHadir.textContent = hadir;
    if (bSakit) bSakit.textContent = sakit;
    if (bIzin) bIzin.textContent = izin;
    if (bAlpa) bAlpa.textContent = alpa;
  }

  /**
   * Menghitung statistik ringkasan kehadiran untuk Mode Seminar & Acara Umum
   */
  function calculateAndRenderStatsSeminar() {
    const totalHadir = allMergedAttendees.length;
    const tepatWaktu = allMergedAttendees.filter(a => a.status !== 'terlambat').length;
    const terlambat = allMergedAttendees.filter(a => a.status === 'terlambat').length;
    const kuota = currentKegiatanObj ? (parseInt(currentKegiatanObj.kuota, 10) || 0) : 0;

    const elTotal = document.getElementById('statSeminarTotalHadir');
    const elTepat = document.getElementById('statSeminarTepatWaktu');
    const elTerlambat = document.getElementById('statSeminarTerlambat');
    const elKuota = document.getElementById('statSeminarKuota');
    const elSisa = document.getElementById('statSeminarSisaKuota');

    if (elTotal) elTotal.textContent = totalHadir + ' Peserta';
    if (elTepat) elTepat.textContent = tepatWaktu + ' Org';
    if (elTerlambat) elTerlambat.textContent = terlambat + ' Org';
    if (elKuota) elKuota.textContent = kuota > 0 ? (kuota + ' Peserta') : 'Tidak Terbatas';
    if (elSisa) {
      if (kuota > 0) {
        const sisa = Math.max(0, kuota - totalHadir);
        const persen = Math.min(100, Math.round((totalHadir / kuota) * 100));
        elSisa.textContent = `${sisa} Sisa Kursi (${persen}% Terisi)`;
      } else {
        elSisa.textContent = 'Kapasitas terbuka tanpa batas';
      }
    }

    // Badge Tab Seminar
    const bAll = document.getElementById('badgeSemFilterAll');
    const bTepat = document.getElementById('badgeSemFilterTepat');
    const bTerlambat = document.getElementById('badgeSemFilterTerlambat');

    if (bAll) bAll.textContent = totalHadir;
    if (bTepat) bTepat.textContent = tepatWaktu;
    if (bTerlambat) bTerlambat.textContent = terlambat;
  }

  /**
   * Render baris-baris siswa atau peserta seminar ke dalam tabel HTML
   */
  function renderAttendeeTable(list) {
    const tbody = document.getElementById('attendeeTableBody');
    const subtitle = document.getElementById('tableSubtitleInfo');
    const isSekolah = currentKegiatanObj?.tipe_presensi === 'Tertutup';

    if (subtitle) {
      if (isSekolah) {
        subtitle.textContent = `Menampilkan ${list.length} dari total ${allMergedAttendees.length} siswa / peserta terdaftar`;
      } else {
        subtitle.textContent = `Menampilkan ${list.length} dari total ${allMergedAttendees.length} peserta seminar yang telah hadir`;
      }
    }

    if (!tbody) return;

    if (!list || list.length === 0) {
      const colSpanCount = isSekolah ? 6 : 5;
      const emptyMsg = isSekolah
        ? 'Tidak ada siswa yang sesuai dengan kriteria filter atau pencarian saat ini.'
        : 'Belum ada peserta yang hadir pada sesi seminar/acara ini.';
      tbody.innerHTML = `
        <tr>
          <td colspan="${colSpanCount}" class="text-center py-12 text-emerald-200/70 italic">
            ${emptyMsg}
          </td>
        </tr>
      `;
      return;
    }

    tbody.innerHTML = list.map((item, idx) => {
      const initial = item.nama ? item.nama.charAt(0).toUpperCase() : (isSekolah ? 'S' : 'P');
      const waktuStr = item.waktu_hadir
        ? new Date(item.waktu_hadir).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB'
        : '-';

      // ==============================================
      // JIKA MODE SEMINAR & ACARA UMUM (NON-SEKOLAH)
      // ==============================================
      if (!isSekolah) {
        const isLate = item.status === 'terlambat';
        const badgeStatus = isLate
          ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/40 shadow-sm shadow-amber-500/10">⏰ Terlambat</span>`
          : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/40 shadow-sm shadow-emerald-500/10"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>🟢 Tepat Waktu</span>`;

        return `
          <tr class="hover:bg-white/5 border-b border-white/10 transition group">
            <td class="py-3 px-4 text-center font-bold text-emerald-300 font-mono">${idx + 1}</td>
            <td class="py-3 px-4">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-500/30 to-teal-600/30 border border-emerald-400/40 text-emerald-300 flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                  ${initial}
                </div>
                <div>
                  <div class="font-bold text-white group-hover:text-emerald-300 transition-colors">${escapeHtml(item.nama)}</div>
                  <div class="text-[11px] text-emerald-200/80 font-mono">${escapeHtml(item.nim || '-')}</div>
                </div>
              </div>
            </td>
            <td class="py-3 px-4">
              <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-500/20 text-teal-300 border border-teal-400/30">
                ${escapeHtml(item.kelas || item.instansi || '-')}
              </span>
            </td>
            <td class="py-3 px-4">
              <div class="font-semibold text-white">${waktuStr}</div>
              <div class="text-[10px] text-emerald-200/70">${escapeHtml(item.metode)}</div>
            </td>
            <td class="py-3 px-4 text-center">
              ${badgeStatus}
            </td>
          </tr>
        `;
      }

      // ==============================================
      // JIKA MODE ABSENSI SEKOLAH (DENGAN AKSI GURU)
      // ==============================================
      let statusBadge = '';
      if (item.statusKehadiran === 'Hadir') {
        statusBadge = `
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/40 shadow-sm shadow-emerald-500/10">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Hadir
          </span>
        `;
      } else if (item.statusKehadiran === 'Sakit') {
        statusBadge = `
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-400/20 text-amber-300 border border-amber-400/40 shadow-sm shadow-amber-500/10">
            🤒 Sakit
          </span>
        `;
      } else if (item.statusKehadiran === 'Izin') {
        statusBadge = `
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-sky-400/20 text-sky-300 border border-sky-400/40 shadow-sm shadow-sky-500/10">
            📩 Izin
          </span>
        `;
      } else if (item.statusKehadiran === 'Alpa') {
        statusBadge = `
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 shadow-sm shadow-rose-500/10">
            ❌ Alpa
          </span>
        `;
      } else {
        statusBadge = `
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/10 text-slate-300 border border-white/20">
            ⏳ Belum Scan
          </span>
        `;
      }

      const isHadir = item.statusKehadiran === 'Hadir';
      const isSakit = item.statusKehadiran === 'Sakit';
      const isIzin = item.statusKehadiran === 'Izin';
      const isAlpa = item.statusKehadiran === 'Alpa';

      return `
        <tr class="hover:bg-white/5 border-b border-white/10 transition group">
          <td class="py-3 px-4 text-center font-bold text-emerald-300 font-mono">${idx + 1}</td>
          <td class="py-3 px-4">
            <div class="flex items-center gap-2.5">
              <div class="w-8 h-8 rounded-xl bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 flex items-center justify-center font-black text-xs shrink-0 shadow-sm">
                ${initial}
              </div>
              <div>
                <div class="font-bold text-white group-hover:text-emerald-300 transition-colors">${escapeHtml(item.nama)}</div>
                <div class="text-[11px] text-emerald-200/80 font-mono">NIS: ${escapeHtml(item.nim)}</div>
              </div>
            </div>
          </td>
          <td class="py-3 px-4">
            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-teal-500/20 text-teal-300 border border-teal-400/30">
              ${escapeHtml(item.kelas || '-')}
            </span>
          </td>
          <td class="py-3 px-4">
            <div class="font-semibold text-white">${waktuStr}</div>
            <div class="text-[10px] text-emerald-200/70">${escapeHtml(item.metode)}</div>
          </td>
          <td class="py-3 px-4 text-center">
            ${statusBadge}
          </td>
          <td class="py-3 px-4 text-center">
            <div class="inline-flex items-center gap-1.5 p-1 rounded-xl bg-black/40 border border-white/15 shadow-inner">
              <button 
                type="button" 
                onclick="updateManualStatus('${escapeHtml(item.nim)}', '${escapeHtml(item.nama)}', '${escapeHtml(item.kelas)}', 'Hadir')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer active:scale-95 ${
                  isHadir 
                    ? 'bg-emerald-500 text-slate-950 font-black shadow-md shadow-emerald-500/40 ring-1 ring-emerald-300' 
                    : 'text-emerald-300 hover:bg-emerald-500/20 hover:text-white'
                }"
                title="Tandai Hadir"
              >
                ✅ Hadir
              </button>
              <button 
                type="button" 
                onclick="updateManualStatus('${escapeHtml(item.nim)}', '${escapeHtml(item.nama)}', '${escapeHtml(item.kelas)}', 'Sakit')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer active:scale-95 ${
                  isSakit 
                    ? 'bg-amber-400 text-slate-950 font-black shadow-md shadow-amber-400/40 ring-1 ring-amber-300' 
                    : 'text-amber-300 hover:bg-amber-500/20 hover:text-white'
                }"
                title="Tandai Sakit"
              >
                🤒 Sakit
              </button>
              <button 
                type="button" 
                onclick="updateManualStatus('${escapeHtml(item.nim)}', '${escapeHtml(item.nama)}', '${escapeHtml(item.kelas)}', 'Izin')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer active:scale-95 ${
                  isIzin 
                    ? 'bg-sky-400 text-slate-950 font-black shadow-md shadow-sky-400/40 ring-1 ring-sky-300' 
                    : 'text-sky-300 hover:bg-sky-500/20 hover:text-white'
                }"
                title="Tandai Izin"
              >
                📩 Izin
              </button>
              <button 
                type="button" 
                onclick="updateManualStatus('${escapeHtml(item.nim)}', '${escapeHtml(item.nama)}', '${escapeHtml(item.kelas)}', 'Alpa')"
                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-all cursor-pointer active:scale-95 ${
                  isAlpa 
                    ? 'bg-rose-500 text-white font-black shadow-md shadow-rose-500/40 ring-1 ring-rose-400' 
                    : 'text-rose-300 hover:bg-rose-500/20 hover:text-white'
                }"
                title="Tandai Alpa"
              >
                ❌ Alpa
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');
  }

  /**
   * Filter tabel berdasarkan kata kunci pencarian dan tab status aktif
   */
  window.filterAttendeeTable = function () {
    const q = (document.getElementById('inputSearchAttendee')?.value || '').toLowerCase().trim();
    const isSekolah = currentKegiatanObj?.tipe_presensi === 'Tertutup';

    const filtered = allMergedAttendees.filter(item => {
      // 1. Filter Pencarian Nama / NIM / Kelas / Instansi
      const matchSearch = !q ||
        (item.nama && item.nama.toLowerCase().includes(q)) ||
        (item.nim && item.nim.toLowerCase().includes(q)) ||
        (item.kelas && item.kelas.toLowerCase().includes(q)) ||
        (item.instansi && item.instansi.toLowerCase().includes(q));

      if (!matchSearch) return false;

      // 2. Filter Status Tab
      if (isSekolah) {
        if (activeStatusFilter === 'Hadir') {
          return item.statusKehadiran === 'Hadir';
        } else if (activeStatusFilter === 'Sakit') {
          return item.statusKehadiran === 'Sakit';
        } else if (activeStatusFilter === 'Izin') {
          return item.statusKehadiran === 'Izin';
        } else if (activeStatusFilter === 'Alpa') {
          return item.statusKehadiran === 'Alpa' || item.statusKehadiran === 'Belum Hadir';
        }
        return true;
      } else {
        // Filter Tab Seminar (semua, tepat, terlambat)
        if (activeSeminarFilter === 'tepat') {
          return item.status !== 'terlambat';
        } else if (activeSeminarFilter === 'terlambat') {
          return item.status === 'terlambat';
        }
        return true;
      }
    });

    renderAttendeeTable(filtered);
  };

  /**
   * Berpindah tab filter status untuk Mode Absensi Sekolah
   */
  window.filterStatusAttendee = function (status) {
    activeStatusFilter = status;

    const buttons = {
      'semua': document.getElementById('btnFilterAll'),
      'Hadir': document.getElementById('btnFilterHadir'),
      'Sakit': document.getElementById('btnFilterSakit'),
      'Izin': document.getElementById('btnFilterIzin'),
      'Alpa': document.getElementById('btnFilterAlpa')
    };

    const inactiveClass = 'px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-200 hover:text-white hover:bg-white/10 cursor-pointer whitespace-nowrap transition';
    const activeClass = 'px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-400 text-slate-950 shadow-sm cursor-pointer whitespace-nowrap transition';

    Object.keys(buttons).forEach(k => {
      if (buttons[k]) {
        buttons[k].className = (k === status) ? activeClass : inactiveClass;
      }
    });

    filterAttendeeTable();
  };

  /**
   * Berpindah tab filter status untuk Mode Seminar & Acara Umum
   */
  window.filterStatusSeminar = function (status) {
    activeSeminarFilter = status;

    const buttons = {
      'semua': document.getElementById('btnSemFilterAll'),
      'tepat': document.getElementById('btnSemFilterTepat'),
      'terlambat': document.getElementById('btnSemFilterTerlambat')
    };

    const inactiveClass = 'px-3 py-1.5 rounded-xl text-xs font-bold text-emerald-200 hover:text-white hover:bg-white/10 cursor-pointer whitespace-nowrap transition';
    const activeClass = 'px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-400 text-slate-950 shadow-sm cursor-pointer whitespace-nowrap transition';

    Object.keys(buttons).forEach(k => {
      if (buttons[k]) {
        buttons[k].className = (k === status) ? activeClass : inactiveClass;
      }
    });

    filterAttendeeTable();
  };

  /**
   * Menyimpan / Meng-update status kehadiran siswa ke database Supabase
   * saat Guru/Admin mengeklik tombol Hadir, Sakit, Izin, atau Alpa
   */
  window.updateManualStatus = async function (nim, nama, kelas, newStatus) {
    if (isUpdatingStatus) return;
    isUpdatingStatus = true;

    try {
      if (!currentKegiatanId) {
        throw new Error('Sesi kegiatan belum dipilih.');
      }

      // 1. Pastikan data siswa ada di tabel mahasiswa (karena foreign key nim REFERENCES mahasiswa(nim))
      try {
        await window.supabaseClient.from('mahasiswa').upsert({
          nim: nim,
          nama_lengkap: nama,
          program_studi: kelas || 'Siswa Sekolah',
          angkatan: new Date().getFullYear()
        }, { onConflict: 'nim' });
      } catch (mhsErr) {
        console.warn('Upsert mahasiswa note:', mhsErr);
      }

      // 2. Periksa apakah sudah ada record presensi siswa untuk sesi ini
      const { data: existing, error: checkErr } = await window.supabaseClient
        .from('presensi')
        .select('id_presensi, status_kehadiran')
        .eq('id_kegiatan', currentKegiatanId)
        .eq('nim', nim);

      if (checkErr) {
        // Cek jika error karena kolom status_kehadiran belum ada di Supabase
        if (checkErr.message && checkErr.message.includes('status_kehadiran')) {
          showToast('Kolom status_kehadiran belum ada di Supabase. Jalankan kueri SQL di Supabase SQL Editor.', 'error');
          alert('PENTING: Kolom status_kehadiran belum ada di database Supabase Anda.\n\nSilakan jalankan kueri SQL berikut di Supabase SQL Editor:\n\nALTER TABLE public.presensi ADD COLUMN status_kehadiran VARCHAR(50) DEFAULT \'Hadir\';\nALTER TABLE public.presensi DROP CONSTRAINT IF EXISTS presensi_status_check;');
          return;
        }
        throw checkErr;
      }

      if (existing && existing.length > 0) {
        // Update record yang sudah ada
        const { error: updErr } = await window.supabaseClient
          .from('presensi')
          .update({
            status_kehadiran: newStatus,
            status: 'hadir'
          })
          .eq('id_kegiatan', currentKegiatanId)
          .eq('nim', nim);

        if (updErr) {
          if (updErr.message && updErr.message.includes('status_kehadiran')) {
            alert('PENTING: Kolom status_kehadiran belum ada di database Supabase Anda.\n\nSilakan jalankan kueri SQL:\nALTER TABLE public.presensi ADD COLUMN status_kehadiran VARCHAR(50) DEFAULT \'Hadir\';');
            return;
          }
          throw updErr;
        }
      } else {
        // Siswa belum pernah absen sebelumnya: Insert baris baru ke tabel presensi
        const { error: insErr } = await window.supabaseClient
          .from('presensi')
          .insert({
            id_kegiatan: currentKegiatanId,
            nim: nim,
            waktu_hadir: new Date().toISOString(),
            status: 'hadir',
            status_kehadiran: newStatus,
            jarak_meter: 0
          });

        if (insErr) {
          if (insErr.message && insErr.message.includes('status_kehadiran')) {
            alert('PENTING: Kolom status_kehadiran belum ada di database Supabase Anda.\n\nSilakan jalankan kueri SQL:\nALTER TABLE public.presensi ADD COLUMN status_kehadiran VARCHAR(50) DEFAULT \'Hadir\';');
            return;
          }
          throw insErr;
        }
      }

      // Tampilkan notifikasi sukses interaktif
      showToast(`Status ${nama} berhasil disimpan sebagai "${newStatus}"`, 'success');

      // Refresh tampilan data seketika tanpa reload halaman
      await loadRekapData(currentKegiatanId);
    } catch (err) {
      console.error('Gagal memperbarui status kehadiran:', err);
      showToast('Gagal menyimpan status: ' + (err.message || 'Terjadi kesalahan'), 'error');
    } finally {
      isUpdatingStatus = false;
    }
  };

  /**
   * Menampilkan floating toast notification
   */
  function showToast(message, type = 'success') {
    const toast = document.getElementById('toastNotification');
    const icon = document.getElementById('toastIcon');
    const text = document.getElementById('toastMessage');
    if (!toast || !text) return;

    text.textContent = message;

    if (type === 'success') {
      icon.className = 'w-7 h-7 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 font-black';
      icon.textContent = '✓';
    } else if (type === 'error') {
      icon.className = 'w-7 h-7 rounded-xl bg-rose-500/20 text-rose-300 flex items-center justify-center shrink-0 font-black';
      icon.textContent = '✕';
    } else {
      icon.className = 'w-7 h-7 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0 font-black';
      icon.textContent = 'ℹ';
    }

    toast.classList.remove('translate-x-full', 'opacity-0');
    toast.classList.add('translate-x-0', 'opacity-100');

    setTimeout(() => {
      toast.classList.remove('translate-x-0', 'opacity-100');
      toast.classList.add('translate-x-full', 'opacity-0');
    }, 3500);
  }

  /**
   * Ekspor seluruh data kehadiran ke file CSV (Excel)
   * Menyesuaikan kolom apakah Mode Seminar atau Mode Absensi Sekolah
   */
  window.exportDataPresensi = function () {
    if (!currentKegiatanObj) return;
    const isSekolah = currentKegiatanObj.tipe_presensi === 'Tertutup';

    if (!isSekolah) {
      // Ekspor Khusus Seminar & Acara Umum
      const headers = ['No', 'Nama Peserta', 'NIM / Instansi', 'Waktu Presensi', 'Status Kehadiran', 'Metode'];
      const rows = (allMergedAttendees || []).map((p, idx) => {
        const waktu = p.waktu_hadir ? new Date(p.waktu_hadir).toLocaleString('id-ID') : '-';
        return [
          idx + 1,
          `"${(p.nama || '').replace(/"/g, '""')}"`,
          `"${(p.kelas || p.nim || '').replace(/"/g, '""')}"`,
          `"${waktu}"`,
          `"${p.statusKehadiran || (p.status === 'terlambat' ? 'Terlambat' : 'Tepat Waktu')}"`,
          `"${(p.metode || 'Scan QR').replace(/"/g, '""')}"`
        ].join(',');
      });

      const csvContent = '\uFEFF' + [headers.join(','), ...rows].join('\r\n');
      const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = `Rekap_Presensi_Seminar_${(currentKegiatanObj.nama_kegiatan || 'Acara').replace(/[\s\W]+/g, '_')}.csv`;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      return;
    }

    // Default: Ekspor Absensi Sekolah
    PresensiModule.exportToCsv(
      currentKegiatanObj.nama_kegiatan || 'Kelas',
      allMergedAttendees,
      {}
    );
  };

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
