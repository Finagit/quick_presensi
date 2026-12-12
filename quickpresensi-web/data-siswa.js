/**
 * data-siswa.js - Manajemen Master Data Siswa untuk Absensi Sekolah
 * QuickPresensi Web
 */

(function () {
  'use strict';

  let currentUser = null;
  let rawSiswaList = [];
  let isSaving = false;

  document.addEventListener('DOMContentLoaded', async function () {
    // 1. Verifikasi Autentikasi Admin
    currentUser = await AuthModule.requireAuth(['admin', 'superadmin', 'super_admin']);
    if (!currentUser) return;

    // 2. Render Sidebar, Topbar Header, dan Footer
    AdminLayout.render('data-siswa', 'Master Data Siswa');

    // 3. Terapkan Pembatasan Hak Akses (Role Permissions)
    // Super Admin: sembunyikan kotak form Tambah Siswa Baru & hanya izinkan mode pantau/view
    // Admin biasa: tampilkan form input siswa baru
    const isSuperAdmin = AuthModule.isSuperAdmin(currentUser);
    applyRolePermissions(isSuperAdmin);

    // 4. Muat Data Siswa dari Database
    await loadDataSiswa();

    // 5. Pasang Event Listener Form & Filter
    setupEventListeners();
  });

  /**
   * Mengatur visibilitas elemen UI berdasarkan Hak Akses (Role)
   */
  function applyRolePermissions(isSuperAdmin) {
    const formBox = document.getElementById('containerFormTambahSiswa');
    const bannerSuperAdmin = document.getElementById('bannerSuperAdminViewOnly');
    const thAksi = document.getElementById('thAksiSiswa');
    const pageTitle = document.getElementById('pageHeaderTitle');
    const pageSubtitle = document.getElementById('pageHeaderSubtitle');

    if (isSuperAdmin) {
      // Super Admin: sembunyikan form input dan kolom aksi edit/hapus
      if (formBox) formBox.classList.add('hidden');
      if (bannerSuperAdmin) bannerSuperAdmin.classList.remove('hidden');
      if (thAksi) thAksi.classList.add('hidden');
      if (pageTitle) pageTitle.textContent = 'Data Siswa yang Sudah Terdaftar';
      if (pageSubtitle) pageSubtitle.textContent = 'Memantau database seluruh siswa terdaftar di seluruh kelas (Mode Pemantauan Global).';
    } else {
      // Admin biasa: tampilkan form input dan kolom aksi
      if (formBox) formBox.classList.remove('hidden');
      if (bannerSuperAdmin) bannerSuperAdmin.classList.add('hidden');
      if (thAksi) thAksi.classList.remove('hidden');
      if (pageTitle) pageTitle.textContent = 'Master Data Siswa';
      if (pageSubtitle) pageSubtitle.textContent = 'Daftarkan nama siswa dan nomor absen/NIS untuk presensi cepat otomatis saat siswa scan QR Code.';
    }
  }

  /**
   * Mengambil data siswa dari tabel master_peserta di Supabase
   */
  async function loadDataSiswa() {
    try {
      let query = window.supabaseClient.from('master_peserta').select('*');

      // Multi-tenancy: admin hanya melihat siswa miliknya, superadmin melihat semua
      if (!AuthModule.isSuperAdmin(currentUser)) {
        query = query.eq('user_id', currentUser.id);
      }

      const { data, error } = await query.order('nama_lengkap', { ascending: true });

      if (error) {
        if (error.code === 'PGRST205' || (error.message && error.message.includes('schema cache'))) {
          showTableNotice('Tabel "public.master_peserta" belum ada di Supabase. Silakan jalankan skrip SQL di Supabase SQL Editor terlebih dahulu.');
        } else {
          showTableNotice('Gagal mengambil data siswa: ' + error.message);
        }
        return;
      }

      rawSiswaList = data || [];
      updateSummaryStats(rawSiswaList);
      populateFilterKelas(rawSiswaList);
      applyFilterAndRender();

    } catch (err) {
      console.error('Error loadDataSiswa:', err);
      showTableNotice('Terjadi kesalahan koneksi saat memuat data siswa.');
    }
  }

  /**
   * Menampilkan pemberitahuan di dalam area tabel
   */
  function showTableNotice(message) {
    const tbody = document.getElementById('tbodySiswa');
    const subtitle = document.getElementById('tableSubtitle');
    const colSpan = AuthModule.isSuperAdmin(currentUser) ? 4 : 5;
    if (subtitle) subtitle.textContent = 'Terjadi kendala saat memuat';
    if (tbody) {
      tbody.innerHTML = `
        <tr>
          <td colspan="${colSpan}" class="py-8 text-center text-rose-400 font-medium">
            <div class="max-w-md mx-auto space-y-2">
              <span class="text-xl">⚠️</span>
              <p class="text-xs leading-relaxed">${escapeHtml(message)}</p>
            </div>
          </td>
        </tr>
      `;
    }
  }

  /**
   * Hitung dan perbarui angka statistik ringkas
   */
  function updateSummaryStats(list) {
    const elTotal = document.getElementById('statTotalSiswa');
    const elKelas = document.getElementById('statTotalKelas');

    if (elTotal) elTotal.textContent = list.length;

    // Hitung kelas unik
    const kelasSet = new Set();
    list.forEach(s => {
      if (s.kelas_kelompok && s.kelas_kelompok.trim()) {
        kelasSet.add(s.kelas_kelompok.trim());
      }
    });
    if (elKelas) elKelas.textContent = kelasSet.size;
  }

  /**
   * Isi pilihan dropdown filter kelas
   */
  function populateFilterKelas(list) {
    const select = document.getElementById('filterKelas');
    if (!select) return;

    const currentVal = select.value;
    const kelasSet = new Set();
    list.forEach(s => {
      if (s.kelas_kelompok && s.kelas_kelompok.trim()) {
        kelasSet.add(s.kelas_kelompok.trim());
      }
    });

    const sortedKelas = Array.from(kelasSet).sort();
    select.innerHTML = '<option value="">Semua Kelas</option>' +
      sortedKelas.map(k => `<option value="${escapeHtml(k)}">${escapeHtml(k)}</option>`).join('');

    if (currentVal && kelasSet.has(currentVal)) {
      select.value = currentVal;
    }
  }

  /**
   * Filter pencarian dan kelas lalu render tabel
   */
  function applyFilterAndRender() {
    const q = (document.getElementById('searchSiswa')?.value || '').toLowerCase().trim();
    const filterKls = (document.getElementById('filterKelas')?.value || '').trim();

    const filtered = rawSiswaList.filter(s => {
      const matchQuery = !q ||
        (s.nama_lengkap && s.nama_lengkap.toLowerCase().includes(q)) ||
        (s.nim_identitas && s.nim_identitas.toLowerCase().includes(q)) ||
        (s.kelas_kelompok && s.kelas_kelompok.toLowerCase().includes(q));

      const matchKelas = !filterKls || (s.kelas_kelompok && s.kelas_kelompok.trim() === filterKls);

      return matchQuery && matchKelas;
    });

    renderTabelSiswa(filtered);
  }

  /**
   * Render baris tabel siswa
   */
  function renderTabelSiswa(list) {
    const tbody = document.getElementById('tbodySiswa');
    const subtitle = document.getElementById('tableSubtitle');
    const emptyBox = document.getElementById('boxEmptyState');
    const isSuperAdmin = AuthModule.isSuperAdmin(currentUser);

    if (subtitle) {
      if (isSuperAdmin) {
        subtitle.textContent = `Menampilkan ${list.length} dari total ${rawSiswaList.length} siswa (Database Global)`;
      } else {
        subtitle.textContent = `Menampilkan ${list.length} dari total ${rawSiswaList.length} siswa`;
      }
    }

    if (!list || list.length === 0) {
      if (tbody) tbody.innerHTML = '';
      if (emptyBox) {
        emptyBox.classList.remove('hidden');
        const emptyDesc = emptyBox.querySelector('p');
        if (emptyDesc) {
          emptyDesc.textContent = isSuperAdmin
            ? 'Belum ada data siswa yang diinputkan ke dalam database sekolah.'
            : 'Gunakan formulir "Tambah Siswa Baru" di atas untuk mendaftarkan nama siswa yang dapat memilih namanya saat presensi sekolah.';
        }
      }
      return;
    }

    if (emptyBox) emptyBox.classList.add('hidden');

    if (tbody) {
      tbody.innerHTML = list.map((s, idx) => {
        return `
          <tr class="hover:bg-white/5 transition-colors group border-b border-white/10">
            <td class="py-3 px-4 text-center font-bold text-emerald-200/90 font-mono">${idx + 1}</td>
            <td class="py-3 px-4 font-extrabold text-white flex items-center gap-2.5">
              <div class="w-7 h-7 rounded-lg bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 flex items-center justify-center text-xs shrink-0 font-black">
                ${s.nama_lengkap ? s.nama_lengkap.charAt(0).toUpperCase() : 'S'}
              </div>
              <span class="truncate">${escapeHtml(s.nama_lengkap)}</span>
            </td>
            <td class="py-3 px-4 font-mono font-bold">
              <span class="bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 px-2 py-0.5 rounded-md text-[11px]">
                ${escapeHtml(s.nim_identitas || '-')}
              </span>
            </td>
            <td class="py-3 px-4">
              ${s.kelas_kelompok ? `
                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-teal-500/20 text-teal-300 border border-teal-400/30">
                  ${escapeHtml(s.kelas_kelompok)}
                </span>
              ` : `
                <span class="text-emerald-200/50 text-[11px] italic">Tidak ditentukan</span>
              `}
            </td>
            ${!isSuperAdmin ? `
            <td class="py-3 px-4 text-center">
              <button 
                type="button" 
                onclick="window.hapusSiswa(${s.id}, '${escapeHtml(s.nama_lengkap)}')"
                class="px-2.5 py-1.5 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 text-xs font-bold transition flex items-center gap-1 mx-auto cursor-pointer shadow-xs"
                title="Hapus data siswa ini"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Hapus</span>
              </button>
            </td>
            ` : ''}
          </tr>
        `;
      }).join('');
    }
  }

  /**
   * Setup Event Listeners
   */
  function setupEventListeners() {
    // Form Tambah Siswa (hanya dipasang jika bukan superadmin)
    const form = document.getElementById('formTambahSiswa');
    if (form) {
      form.addEventListener('submit', handleTambahSiswa);
    }

    // Input Search & Filter
    const searchInput = document.getElementById('searchSiswa');
    if (searchInput) {
      searchInput.addEventListener('input', applyFilterAndRender);
    }

    const filterKls = document.getElementById('filterKelas');
    if (filterKls) {
      filterKls.addEventListener('change', applyFilterAndRender);
    }
  }

  /**
   * Handle Submit Tambah Siswa
   */
  async function handleTambahSiswa(e) {
    e.preventDefault();
    if (isSaving) return;

    // Keamanan Role: Super Admin dilarang menginput data
    if (AuthModule.isSuperAdmin(currentUser)) {
      alert('Akses Ditolak: Super Admin hanya memiliki izin untuk memantau data (Read-Only) dan tidak diizinkan menambahkan siswa baru.');
      return;
    }

    const inputNama = document.getElementById('inputNamaSiswa');
    const inputNis = document.getElementById('inputNisSiswa');
    const inputKelas = document.getElementById('inputKelasSiswa');

    const nama = inputNama ? inputNama.value.trim() : '';
    const nis = inputNis ? inputNis.value.trim() : '';
    const kelas = inputKelas ? inputKelas.value.trim() : '';

    if (!nama) {
      alert('Nama lengkap siswa wajib diisi.');
      inputNama?.focus();
      return;
    }

    if (!nis) {
      alert('Nomor Absen / NIS siswa wajib diisi.');
      inputNis?.focus();
      return;
    }

    setSavingState(true);

    try {
      const payload = {
        nama_lengkap: nama,
        nim_identitas: nis,
        kelas_kelompok: kelas || null,
        user_id: currentUser.id
      };

      const { data, error } = await window.supabaseClient
        .from('master_peserta')
        .insert(payload)
        .select();

      if (error) {
        throw error;
      }

      // Reset form dan fokus kembali ke nama untuk input cepat berurutan
      if (inputNama) inputNama.value = '';
      if (inputNis) inputNis.value = '';
      // Kelas dibiarkan jika guru sedang menginput siswa dalam 1 kelas berurutan
      inputNama?.focus();

      // Refresh data tabel
      await loadDataSiswa();

    } catch (err) {
      console.error('Error simpan siswa:', err);
      alert('Gagal menyimpan data siswa: ' + (err.message || 'Terjadi kesalahan sistem.'));
    } finally {
      setSavingState(false);
    }
  }

  /**
   * Hapus data siswa
   */
  window.hapusSiswa = async function (id, nama) {
    // Keamanan Role: Super Admin dilarang menghapus data
    if (AuthModule.isSuperAdmin(currentUser)) {
      alert('Akses Ditolak: Super Admin hanya memiliki izin untuk memantau data (Read-Only).');
      return;
    }

    const konfirmasi = confirm(`Apakah Anda yakin ingin menghapus data siswa "${nama}"?`);
    if (!konfirmasi) return;

    try {
      let query = window.supabaseClient.from('master_peserta').delete().eq('id', id);

      // Pastikan admin hanya bisa menghapus datanya sendiri
      query = query.eq('user_id', currentUser.id);

      const { error } = await query;

      if (error) {
        throw error;
      }

      // Refresh list
      await loadDataSiswa();

    } catch (err) {
      console.error('Error hapus siswa:', err);
      alert('Gagal menghapus siswa: ' + (err.message || 'Terjadi kendala sistem.'));
    }
  };

  /**
   * Helper Loading Button
   */
  function setSavingState(saving) {
    isSaving = saving;
    const btn = document.getElementById('btnSimpanSiswa');
    const icon = document.getElementById('iconSimpan');
    const spinner = document.getElementById('spinnerSimpan');
    const text = document.getElementById('textBtnSimpan');

    if (!btn) return;
    btn.disabled = saving;

    if (saving) {
      btn.classList.add('opacity-75', 'cursor-not-allowed');
      if (icon) icon.classList.add('hidden');
      if (spinner) spinner.classList.remove('hidden');
      if (text) text.textContent = 'Menyimpan...';
    } else {
      btn.classList.remove('opacity-75', 'cursor-not-allowed');
      if (icon) icon.classList.remove('hidden');
      if (spinner) spinner.classList.add('hidden');
      if (text) text.textContent = 'Simpan Siswa';
    }
  }

  /**
   * Escape HTML string helper
   */
  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

})();
