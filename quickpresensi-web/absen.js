/**
 * absen.js - Logika Presensi Publik Cepat (Tanpa Login & Tanpa GPS)
 * QuickPresensi Web
 * 
 * Fitur:
 * 1. Membaca parameter ?id= dari URL untuk mengambil data sesi kegiatan.
 * 2. Mode Presensi Cepat: Siswa/peserta langsung memilih nama atau mengisi data tanpa perlu izin lokasi/GPS.
 * 3. Menghindari ribetnya perizinan GPS/BTS yang sering error atau melompat.
 * 4. Melakukan INSERT langsung (Nama, NIM/Nomor Absen, ID Kegiatan) ke tabel presensi di Supabase.
 */

(function () {
  'use strict';

  // State Halaman
  let currentKegiatan = null;
  let isSubmitting = false;

  // Format Tanggal Indonesia (DD MMMM YYYY)
  function formatTanggalIndo(dateStr) {
    if (!dateStr) return '-';
    try {
      const d = new Date(dateStr);
      return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    } catch (e) {
      return dateStr;
    }
  }

  // Inisialisasi saat DOM siap
  document.addEventListener('DOMContentLoaded', async function () {
    // 1. Ekstrak parameter id kegiatan dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const reqId = urlParams.get('id');

    // 2. Muat Data Kegiatan dari Supabase
    await loadKegiatanData(reqId);

    // 3. Pasang Event Listener Form
    const form = document.getElementById('formPresensiPublik');
    if (form) {
      form.addEventListener('submit', handlePresensiSubmit);
    }
  });

  /**
   * Muat informasi kegiatan berdasarkan ID dari URL
   */
  async function loadKegiatanData(kegiatanId) {
    const titleEl = document.getElementById('eventTitle');
    const descEl = document.getElementById('eventDesc');
    const badgeEl = document.getElementById('eventBadge');
    const waktuEl = document.getElementById('eventWaktu');

    try {
      let query = window.supabaseClient.from('kegiatan').select('*');

      if (kegiatanId) {
        query = query.eq('id_kegiatan', kegiatanId);
      } else {
        // Fallback jika tidak ada parameter id di URL: ambil kegiatan aktif terbaru
        query = query.eq('status_kegiatan', 'aktif').order('id_kegiatan', { ascending: false }).limit(1);
      }

      const { data, error } = await query;
      const kegiatan = data?.[0] || null;

      if (error || !kegiatan) {
        if (titleEl) titleEl.textContent = 'Kegiatan Tidak Ditemukan';
        if (descEl) descEl.textContent = 'Tautan presensi mungkin salah atau sesi kegiatan telah berakhir.';
        if (badgeEl) {
          badgeEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-300 border border-rose-500/30';
          badgeEl.textContent = 'Tidak Ditemukan';
        }
        disableForm('Sesi kegiatan tidak ditemukan. Hubungi panitia kegiatan.');
        return;
      }

      currentKegiatan = kegiatan;

      // Update Tampilan Informasi Kegiatan
      if (titleEl) titleEl.textContent = kegiatan.nama_kegiatan;
      if (descEl) descEl.textContent = kegiatan.deskripsi || 'Silakan lengkapi nama dan identitas Anda di bawah ini.';
      
      const tglStr = formatTanggalIndo(kegiatan.tanggal_kegiatan);
      const waktuStr = `${kegiatan.waktu_mulai ? kegiatan.waktu_mulai.substring(0, 5) : '08:00'} - ${kegiatan.waktu_selesai ? kegiatan.waktu_selesai.substring(0, 5) : 'Selesai'} WIB`;
      if (waktuEl) waktuEl.textContent = `${tglStr} • ${waktuStr}`;

      if (kegiatan.status_kegiatan === 'aktif') {
        if (badgeEl) {
          badgeEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 flex items-center gap-1.5';
          badgeEl.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Sesi Presensi Aktif';
        }
      } else {
        if (badgeEl) {
          badgeEl.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-500/30';
          badgeEl.textContent = `Sesi ${kegiatan.status_kegiatan.toUpperCase()}`;
        }
        disableForm('Sesi kegiatan ini telah ditutup.');
      }

      // Konfigurasi Form berdasarkan Tipe Presensi (Terbuka / Tertutup)
      await setupTipePresensi(kegiatan);

    } catch (err) {
      console.error('Error loadKegiatanData:', err);
      if (titleEl) titleEl.textContent = 'Gagal Memuat Kegiatan';
    }
  }

  /**
   * Escape HTML string helper untuk mencegah XSS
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

  /**
   * Helper ekstraksi kategori jenjang dari data kegiatan
   */
  function getJenjangKegiatan(kegiatan) {
    if (!kegiatan) return 'Kuliah';
    if (kegiatan.jenjang && kegiatan.jenjang.trim()) {
      return kegiatan.jenjang.trim();
    }
    if (kegiatan.deskripsi && kegiatan.deskripsi.includes('Jenjang: ')) {
      const part = kegiatan.deskripsi.split('Jenjang: ')[1]?.split('\n')[0]?.trim();
      if (part) return part;
    }
    return 'Kuliah';
  }

  /**
   * Helper ekstraksi target kelas kegiatan (untuk sesi Absensi Sekolah)
   */
  function getTargetKelasKegiatan(kegiatan) {
    if (!kegiatan) return '';
    if (kegiatan.target_kelas && String(kegiatan.target_kelas).trim()) {
      return String(kegiatan.target_kelas).trim();
    }
    if (kegiatan.kelas && String(kegiatan.kelas).trim()) {
      return String(kegiatan.kelas).trim();
    }
    if (kegiatan.deskripsi) {
      const match = kegiatan.deskripsi.match(/Kelas:\s*([^\n\r]+)/i);
      if (match && match[1].trim()) {
        return match[1].trim();
      }
    }
    if (kegiatan.kategori) {
      const matchKat = kegiatan.kategori.match(/\(([^)]+)\)/);
      if (matchKat && matchKat[1].trim()) {
        return matchKat[1].trim();
      }
    }
    return '';
  }

  /**
   * Mengatur antarmuka Presensi berdasarkan tipe kegiatan:
   * - 'Terbuka': Acara Umum (Dinamis: Kuliah, SMK/MA, MTs, Guru)
   * - 'Tertutup': Absensi Sekolah (Hanya 1 Dropdown Nama murni dari master_peserta yang sesuai Target Kelas)
   */
  async function setupTipePresensi(kegiatan) {
    const tipe = kegiatan.tipe_presensi || 'Terbuka';
    const tipeBadge = document.getElementById('eventTipeBadge');
    const wrapManual = document.getElementById('wrapInputManual');
    const wrapSelect = document.getElementById('wrapSelectPeserta');
    const inputNama = document.getElementById('inputNama');
    const selectPeserta = document.getElementById('selectPeserta');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.getElementById('formSubtitle');
    const btnSubmitText = document.getElementById('btnSubmitText');

    if (tipeBadge) {
      tipeBadge.classList.remove('hidden');
      if (tipe === 'Tertutup') {
        const klsBadge = getTargetKelasKegiatan(kegiatan);
        tipeBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-500/20 text-teal-300 border border-teal-400/30 flex items-center gap-1';
        tipeBadge.innerHTML = `<span>📋</span> Absensi Sekolah ${klsBadge ? `(Kelas ${escapeHtml(klsBadge)})` : ''}`;
      } else {
        const j = getJenjangKegiatan(kegiatan);
        tipeBadge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 flex items-center gap-1';
        tipeBadge.innerHTML = `<span>🌐</span> Acara Umum (${escapeHtml(j)})`;
      }
    }

    if (tipe === 'Tertutup') {
      // ========================================================
      // Mode Absensi Sekolah: Filter Kueri Otomatis Berdasarkan Target Kelas
      // ========================================================
      if (wrapManual) wrapManual.classList.add('hidden');
      if (wrapSelect) wrapSelect.classList.remove('hidden');

      const targetKelas = getTargetKelasKegiatan(kegiatan);

      if (formTitle) formTitle.textContent = targetKelas ? `Presensi Siswa Kelas ${targetKelas}` : 'Presensi Siswa';
      if (formSubtitle) {
        formSubtitle.textContent = targetKelas
          ? `Sesi Presensi Khusus Kelas ${targetKelas}. Pilih nama Anda dari daftar lalu tekan Kirim.`
          : 'Pilih nama Anda dari daftar berikut lalu tekan Kirim.';
      }
      if (btnSubmitText) btnSubmitText.textContent = 'Kirim Kehadiran Siswa';

      if (inputNama) inputNama.removeAttribute('required');

      if (selectPeserta) {
        selectPeserta.setAttribute('required', 'required');
        selectPeserta.innerHTML = `<option value="">-- Memuat daftar siswa ${targetKelas ? `Kelas ${escapeHtml(targetKelas)} ` : ''}dari database... --</option>`;

        try {
          // 1. Tarik dari tabel master_peserta dengan filter Supabase sesuai target kelas
          let qPeserta = window.supabaseClient.from('master_peserta').select('*');

          if (kegiatan.id_panitia) {
            qPeserta = qPeserta.eq('user_id', kegiatan.id_panitia);
          }

          // FILTER KUERI SUPABASE: HANYA tampilkan nama siswa yang kelasnya sama persis dengan target_kelas
          if (targetKelas) {
            qPeserta = qPeserta.eq('kelas_kelompok', targetKelas);
          }

          let { data, error } = await qPeserta.order('nama_lengkap', { ascending: true });

          // Fallback jika nama kolom di Supabase adalah 'kelas' (bukan 'kelas_kelompok')
          if (error && error.message && error.message.includes('kelas_kelompok')) {
            let qFallback = window.supabaseClient.from('master_peserta').select('*');
            if (kegiatan.id_panitia) qFallback = qFallback.eq('user_id', kegiatan.id_panitia);
            if (targetKelas) qFallback = qFallback.eq('kelas', targetKelas);
            const resFallback = await qFallback.order('nama_lengkap', { ascending: true });
            data = resFallback.data;
            error = resFallback.error;
          }

          // Fallback multi-tenant jika data panitia kosong tapi target kelas ada di master_peserta global
          if ((!data || data.length === 0) && kegiatan.id_panitia && targetKelas) {
            let qGlobal = window.supabaseClient.from('master_peserta').select('*');
            qGlobal = qGlobal.eq('kelas_kelompok', targetKelas);
            let resGlobal = await qGlobal.order('nama_lengkap', { ascending: true });
            if (resGlobal.error && resGlobal.error.message && resGlobal.error.message.includes('kelas_kelompok')) {
              resGlobal = await window.supabaseClient.from('master_peserta').select('*').eq('kelas', targetKelas).order('nama_lengkap', { ascending: true });
            }
            if (resGlobal.data && resGlobal.data.length > 0) {
              data = resGlobal.data;
            }
          }

          let pesertaList = data || [];

          // Filter ketat in-memory: Pastikan HANYA siswa dari target kelas yang sama persis
          if (targetKelas && pesertaList.length > 0) {
            pesertaList = pesertaList.filter(p => {
              const kls = String(p.kelas_kelompok || p.kelas || '').trim().toLowerCase();
              return kls === targetKelas.trim().toLowerCase();
            });
          }

          // 2. Cek siapa saja yang SUDAH presensi di kegiatan ini
          const { data: presensiSudah } = await window.supabaseClient
            .from('presensi')
            .select('nim')
            .eq('id_kegiatan', kegiatan.id_kegiatan);
          
          const setSudahHadir = new Set((presensiSudah || []).map(p => String(p.nim || '').trim()));

          if (pesertaList.length === 0) {
            const msg = targetKelas 
              ? `Tidak ada siswa terdaftar untuk Kelas "${escapeHtml(targetKelas)}"` 
              : 'Belum ada data siswa terdaftar untuk sesi ini';
            selectPeserta.innerHTML = `<option value="">-- ${msg} --</option>`;
          } else {
            selectPeserta.innerHTML = `<option value="">-- Sentuh untuk Memilih Nama Anda (${pesertaList.length} Siswa Kelas ${escapeHtml(targetKelas || '')}) --</option>`;
            
            pesertaList.forEach(p => {
              const sNama = p.nama_lengkap || '';
              const sNim = p.nim_identitas || p.nomor_induk || p.nis || '-';
              const sKelas = p.kelas_kelompok || p.kelas || targetKelas || '';

              const opt = document.createElement('option');
              opt.value = sNama;
              opt.setAttribute('data-nim', sNim);
              opt.setAttribute('data-kelas', sKelas);
              opt.setAttribute('data-id', p.id || p.id_peserta || '');
              opt.className = 'bg-[#0f2e21] text-white py-1';

              const noAbsen = sNim && sNim !== '-' ? ` [No: ${sNim}]` : '';
              const kelasInfo = sKelas ? ` - ${sKelas}` : '';
              const sudahHadir = setSudahHadir.has(String(sNim).trim()) || setSudahHadir.has(String(sNama).trim());

              if (sudahHadir) {
                opt.textContent = `✓ ${sNama}${noAbsen}${kelasInfo} (Sudah Hadir)`;
                opt.disabled = true;
                opt.className = 'bg-[#0c2419] text-emerald-400/60 font-normal italic py-1';
              } else {
                opt.textContent = `${sNama}${noAbsen}${kelasInfo}`;
              }

              selectPeserta.appendChild(opt);
            });
          }

          // Event listener auto-fill input hidden nama dan nim saat dropdown dipilih
          selectPeserta.onchange = function () {
            const selectedOpt = selectPeserta.options[selectPeserta.selectedIndex];
            if (selectedOpt && selectedOpt.value) {
              if (inputNama) inputNama.value = selectedOpt.value;
              const nimData = selectedOpt.getAttribute('data-nim');
              const inputNim = document.getElementById('inputNim');
              if (inputNim) inputNim.value = nimData || '-';
            } else {
              if (inputNama) inputNama.value = '';
              const inputNim = document.getElementById('inputNim');
              if (inputNim) inputNim.value = '';
            }
          };

        } catch (e) {
          console.warn('Gagal memuat master_peserta:', e);
          selectPeserta.innerHTML = '<option value="">Gagal memuat daftar siswa. Coba muat ulang.</option>';
        }
      }

    } else {
      // ========================================================
      // Mode Terbuka (Acara Umum: Dinamis Sesuai Target Jenjang)
      // ========================================================
      if (wrapManual) wrapManual.classList.remove('hidden');
      if (wrapSelect) wrapSelect.classList.add('hidden');
      if (selectPeserta) selectPeserta.removeAttribute('required');

      const jenjang = getJenjangKegiatan(kegiatan);
      const badgeJenjangInfo = document.getElementById('badgeJenjangInfo');
      const badgeJenjangText = document.getElementById('badgeJenjangText');

      const grpKuliah = document.getElementById('groupJenjangKuliah');
      const grpSmk = document.getElementById('groupJenjangSmk');
      const grpMts = document.getElementById('groupJenjangMts');
      const grpGuru = document.getElementById('groupJenjangGuru');

      const inNama = document.getElementById('inputNama');
      const inFakultas = document.getElementById('inputFakultas');
      const inProdi = document.getElementById('inputProdi');
      const inNimKuliah = document.getElementById('inputNimKuliah');
      const inJurusan = document.getElementById('inputJurusan');
      const inKelasSmk = document.getElementById('inputKelasSmk');
      const inNoAbsenSmk = document.getElementById('inputNoAbsenSmk');
      const inKelasMts = document.getElementById('inputKelasMts');
      const inNoAbsenMts = document.getElementById('inputNoAbsenMts');
      const inNipGuru = document.getElementById('inputNipGuru');

      if (badgeJenjangInfo) badgeJenjangInfo.classList.remove('hidden');
      if (inNama) inNama.setAttribute('required', 'required');

      // Reset semua status required input dinamis
      [inFakultas, inProdi, inNimKuliah, inJurusan, inKelasSmk, inNoAbsenSmk, inKelasMts, inNoAbsenMts, inNipGuru].forEach(el => {
        if (el) el.removeAttribute('required');
      });

      // Sembunyikan semua grup jenjang
      [grpKuliah, grpSmk, grpMts, grpGuru].forEach(g => {
        if (g) g.classList.add('hidden');
      });

      // Aktifkan form spesifik sesuai jenjang acara
      if (jenjang === 'Kuliah') {
        if (badgeJenjangText) badgeJenjangText.textContent = '🎓 Kuliah (Mahasiswa)';
        if (grpKuliah) grpKuliah.classList.remove('hidden');
        if (inFakultas) inFakultas.setAttribute('required', 'required');
        if (inProdi) inProdi.setAttribute('required', 'required');
        if (inNimKuliah) inNimKuliah.setAttribute('required', 'required');
        if (formTitle) formTitle.textContent = 'Formulir Presensi Mahasiswa';
        if (formSubtitle) formSubtitle.textContent = 'Silakan lengkapi Nama, Fakultas, Program Studi, dan NIM Anda.';
      } else if (jenjang === 'SMK/MA') {
        if (badgeJenjangText) badgeJenjangText.textContent = '🏫 Siswa (SMK / MA)';
        if (grpSmk) grpSmk.classList.remove('hidden');
        if (inJurusan) inJurusan.setAttribute('required', 'required');
        if (inKelasSmk) inKelasSmk.setAttribute('required', 'required');
        if (inNoAbsenSmk) inNoAbsenSmk.setAttribute('required', 'required');
        if (formTitle) formTitle.textContent = 'Formulir Presensi Siswa SMK/MA';
        if (formSubtitle) formSubtitle.textContent = 'Silakan lengkapi Nama, Jurusan, Kelas, dan No. Absen Anda.';
      } else if (jenjang === 'MTs') {
        if (badgeJenjangText) badgeJenjangText.textContent = '🎒 Siswa (MTs / SMP)';
        if (grpMts) grpMts.classList.remove('hidden');
        if (inKelasMts) inKelasMts.setAttribute('required', 'required');
        if (inNoAbsenMts) inNoAbsenMts.setAttribute('required', 'required');
        if (formTitle) formTitle.textContent = 'Formulir Presensi Siswa MTs';
        if (formSubtitle) formSubtitle.textContent = 'Silakan lengkapi Nama, Kelas, dan No. Absen Anda.';
      } else if (jenjang === 'Guru') {
        if (badgeJenjangText) badgeJenjangText.textContent = '👨‍🏫 Guru / Tenaga Pendidik';
        if (grpGuru) grpGuru.classList.remove('hidden');
        if (inNipGuru) inNipGuru.setAttribute('required', 'required');
        if (formTitle) formTitle.textContent = 'Formulir Presensi Guru';
        if (formSubtitle) formSubtitle.textContent = 'Silakan lengkapi Nama dan NIP Anda untuk mencatat kehadiran.';
      }

      if (btnSubmitText) btnSubmitText.textContent = 'Kirim Presensi Sekarang';
    }
  }

  /**
   * Handle Submit Formulir Presensi (Dinamis Berdasarkan Target Jenjang)
   */
  async function handlePresensiSubmit(e) {
    e.preventDefault();
    if (isSubmitting) return;

    const inputNama = document.getElementById('inputNama');
    const selectPeserta = document.getElementById('selectPeserta');
    const isTertutup = currentKegiatan?.tipe_presensi === 'Tertutup';
    const jenjang = isTertutup ? 'Sekolah' : getJenjangKegiatan(currentKegiatan);

    let cleanNama = '';
    let cleanNim = '';
    let detailProgramStudi = '';
    let dataTambahan = {};

    // 1. Validasi & Ambil Nilai Berdasarkan Format Form yang Aktif
    if (isTertutup) {
      if (!selectPeserta || !selectPeserta.value) {
        showAlert('Silakan pilih nama Anda dari daftar siswa.', 'warning');
        if (selectPeserta) selectPeserta.focus();
        return;
      }
      const opt = selectPeserta.options[selectPeserta.selectedIndex];
      cleanNama = selectPeserta.value.trim();
      cleanNim = opt ? (opt.getAttribute('data-nim') || '-') : '-';
      const targetKelas = getTargetKelasKegiatan(currentKegiatan);
      detailProgramStudi = targetKelas ? `Siswa Kelas ${targetKelas}` : 'Siswa Kelas';
      dataTambahan = { jenjang: 'Sekolah', kelas: targetKelas, no_absen: cleanNim };
    } else {
      // Mode Acara Umum: Ambil data sesuai jenjang yang aktif
      cleanNama = inputNama ? inputNama.value.trim() : '';
      if (!cleanNama) {
        showAlert('Silakan masukkan nama lengkap Anda.', 'warning');
        if (inputNama) inputNama.focus();
        return;
      }

      if (jenjang === 'Kuliah') {
        const inFakultas = document.getElementById('inputFakultas');
        const inProdi = document.getElementById('inputProdi');
        const inNimKuliah = document.getElementById('inputNimKuliah');

        const fakultas = inFakultas ? inFakultas.value.trim() : '';
        const prodi = inProdi ? inProdi.value.trim() : '';
        cleanNim = inNimKuliah ? inNimKuliah.value.trim() : '';

        if (!fakultas || !prodi || !cleanNim) {
          showAlert('Silakan lengkapi Fakultas, Program Studi, dan NIM Anda.', 'warning');
          return;
        }

        detailProgramStudi = `${fakultas} - ${prodi}`;
        dataTambahan = { jenjang: 'Kuliah', fakultas, prodi, nim: cleanNim };

      } else if (jenjang === 'SMK/MA') {
        const inJurusan = document.getElementById('inputJurusan');
        const inKelasSmk = document.getElementById('inputKelasSmk');
        const inNoAbsenSmk = document.getElementById('inputNoAbsenSmk');

        const jurusan = inJurusan ? inJurusan.value.trim() : '';
        const kelas = inKelasSmk ? inKelasSmk.value.trim() : '';
        cleanNim = inNoAbsenSmk ? inNoAbsenSmk.value.trim() : '';

        if (!jurusan || !kelas || !cleanNim) {
          showAlert('Silakan lengkapi Jurusan, Kelas, dan No. Absen Anda.', 'warning');
          return;
        }

        detailProgramStudi = `${jurusan} (${kelas})`;
        dataTambahan = { jenjang: 'SMK/MA', jurusan, kelas, no_absen: cleanNim };

      } else if (jenjang === 'MTs') {
        const inKelasMts = document.getElementById('inputKelasMts');
        const inNoAbsenMts = document.getElementById('inputNoAbsenMts');

        const kelas = inKelasMts ? inKelasMts.value.trim() : '';
        cleanNim = inNoAbsenMts ? inNoAbsenMts.value.trim() : '';

        if (!kelas || !cleanNim) {
          showAlert('Silakan lengkapi Kelas dan No. Absen Anda.', 'warning');
          return;
        }

        detailProgramStudi = `Kelas ${kelas}`;
        dataTambahan = { jenjang: 'MTs', kelas, no_absen: cleanNim };

      } else if (jenjang === 'Guru') {
        const inNipGuru = document.getElementById('inputNipGuru');
        cleanNim = inNipGuru ? inNipGuru.value.trim() : '';

        if (!cleanNim) {
          showAlert('Silakan masukkan NIP/NUPTK Anda (atau tanda - bila non-PNS).', 'warning');
          if (inNipGuru) inNipGuru.focus();
          return;
        }

        detailProgramStudi = 'Tenaga Pendidik / Guru';
        dataTambahan = { jenjang: 'Guru', nip: cleanNim };
      }
    }

    if (!cleanNim) cleanNim = '-';

    if (!currentKegiatan) {
      showAlert('Sesi kegiatan tidak valid.', 'error');
      return;
    }

    if (currentKegiatan.status_kegiatan !== 'aktif') {
      showAlert('Sesi kegiatan ini telah ditutup oleh panitia.', 'error');
      return;
    }

    // Mulai Proses Simpan ke Supabase Secara Langsung & Cepat
    setLoading(true, 'Mencatat kehadiran...');
    hideAlert();

    try {
      // 1. Cek Presensi Ganda (Anti-Duplikasi Berdasarkan Sesi & Identitas NIM/No Absen)
      const { data: existingList } = await window.supabaseClient
        .from('presensi')
        .select('*')
        .eq('id_kegiatan', currentKegiatan.id_kegiatan)
        .eq('nim', cleanNim);

      if (existingList && existingList.length > 0) {
        setLoading(false);
        const prev = existingList[0];
        const jamStr = new Date(prev.waktu_hadir).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
        showDuplicateCard(cleanNama, cleanNim, jamStr, prev.status);
        return;
      }

      // 2. Simpan / Perbarui Data Mahasiswa/Peserta Terdaftar
      try {
        const { data: mhsExist } = await window.supabaseClient
          .from('mahasiswa')
          .select('nim')
          .eq('nim', cleanNim);

        if (!mhsExist || mhsExist.length === 0) {
          await window.supabaseClient.from('mahasiswa').insert({
            nim: cleanNim,
            nama_lengkap: cleanNama,
            program_studi: detailProgramStudi || 'Peserta Acara',
            angkatan: new Date().getFullYear()
          });
        } else {
          await window.supabaseClient.from('mahasiswa').update({
            nama_lengkap: cleanNama,
            program_studi: detailProgramStudi || 'Peserta Acara'
          }).eq('nim', cleanNim);
        }
      } catch (mhsErr) {
        console.warn('Mahasiswa upsert note:', mhsErr);
      }

      // 3. Tentukan Status Kehadiran (Tepat Waktu / Terlambat)
      let statusHadir = 'hadir';
      const now = new Date();
      if (currentKegiatan.waktu_mulai) {
        const [h, m] = currentKegiatan.waktu_mulai.split(':');
        const batas = new Date(currentKegiatan.tanggal_kegiatan || now);
        batas.setHours(parseInt(h) || 8, (parseInt(m) || 0) + 15, 0, 0);
        if (now > batas) {
          statusHadir = 'terlambat';
        }
      }

      // 4. INSERT DATA KE TABEL PRESENSI SUPABASE (Termasuk data_tambahan JSONB)
      const payloadPresensi = {
        id_kegiatan: currentKegiatan.id_kegiatan,
        nim: cleanNim,
        waktu_hadir: now.toISOString(),
        status: statusHadir,
        status_kehadiran: 'Hadir',
        data_tambahan: dataTambahan,
        jarak_meter: 0,
        latitude: null,
        longitude: null,
        user_agent: navigator.userAgent
      };

      let { data: inserted, error: insertErr } = await window.supabaseClient
        .from('presensi')
        .insert(payloadPresensi)
        .select();

      if (insertErr) {
        // Fallback cerdas jika kolom data_tambahan atau status_kehadiran belum dibuat di database Supabase
        if (insertErr.message && (insertErr.message.includes('data_tambahan') || insertErr.message.includes('status_kehadiran'))) {
          delete payloadPresensi.data_tambahan;
          delete payloadPresensi.status_kehadiran;
          const { error: retryErr } = await window.supabaseClient
            .from('presensi')
            .insert(payloadPresensi);
          if (retryErr) throw retryErr;
        } else {
          throw insertErr;
        }
      }

      // 5. Sukses! Tampilkan Kartu Keberhasilan
      setLoading(false);
      const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
      showSuccessCard(cleanNama, cleanNim, timeStr, statusHadir, jenjang, detailProgramStudi);

    } catch (err) {
      console.error('Error submit presensi:', err);
      setLoading(false);
      showAlert('Gagal mencatat presensi: ' + (err.message || 'Terjadi gangguan koneksi jaringan.'), 'error');
    }
  }

  // Tampilkan Kartu Berhasil
  function showSuccessCard(nama, nim, waktu, status, jenjang, detail) {
    const formCard = document.getElementById('cardFormContainer');
    const resultCard = document.getElementById('cardResultSuccess');

    if (formCard) formCard.classList.add('hidden');
    if (resultCard) {
      resultCard.classList.remove('hidden');

      const elNama = document.getElementById('resNama');
      const elNim = document.getElementById('resNim');
      const lblResNim = document.getElementById('lblResNim');
      const elWaktu = document.getElementById('resWaktu');
      const elStatus = document.getElementById('resStatus');
      const rowResJenjang = document.getElementById('rowResJenjang');
      const resJenjang = document.getElementById('resJenjang');
      const rowResDetail = document.getElementById('rowResDetail');
      const lblResDetail = document.getElementById('lblResDetail');
      const resDetail = document.getElementById('resDetail');

      if (elNama) elNama.textContent = nama;
      if (elNim) elNim.textContent = nim;
      if (elWaktu) elWaktu.textContent = waktu;
      if (elStatus) {
        elStatus.textContent = status === 'hadir' ? 'Tepat Waktu' : 'Terlambat';
        elStatus.className = status === 'hadir' ? 'font-bold text-emerald-400 text-right' : 'font-bold text-amber-400 text-right';
      }

      if (jenjang && jenjang !== 'Sekolah') {
        if (rowResJenjang && resJenjang) {
          rowResJenjang.classList.remove('hidden');
          resJenjang.textContent = jenjang;
        }
        if (rowResDetail && resDetail && detail) {
          rowResDetail.classList.remove('hidden');
          resDetail.textContent = detail;
          if (lblResDetail) {
            lblResDetail.textContent = jenjang === 'Kuliah' ? 'Fakultas / Prodi:' : (jenjang === 'SMK/MA' ? 'Jurusan / Kelas:' : (jenjang === 'MTs' ? 'Kelas:' : 'Status:'));
          }
        }
        if (lblResNim) {
          lblResNim.textContent = jenjang === 'Kuliah' ? 'NIM Mahasiswa:' : (jenjang === 'Guru' ? 'NIP Guru:' : 'No. Absen / NIS:');
        }
      } else {
        if (lblResNim) lblResNim.textContent = 'Nomor Absen:';
      }
    }

    // Scroll ke atas dengan mulus
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  // Tampilkan Notifikasi Duplikat
  function showDuplicateCard(nama, nim, waktu, status) {
    showAlert(`Perhatian: Anda sudah melakukan presensi untuk kegiatan ini sebelumnya pada pukul ${waktu}.`, 'warning');
  }

  // State Loading Button
  function setLoading(loading, text) {
    isSubmitting = loading;
    const btn = document.getElementById('btnSubmit');
    const btnText = document.getElementById('btnSubmitText');
    const btnSpinner = document.getElementById('btnSubmitSpinner');
    const btnIcon = document.getElementById('btnSubmitIcon');

    if (!btn) return;

    if (loading) {
      btn.disabled = true;
      btn.classList.add('opacity-80', 'cursor-wait');
      if (btnSpinner) btnSpinner.classList.remove('hidden');
      if (btnIcon) btnIcon.classList.add('hidden');
      if (btnText) btnText.textContent = text || 'Memproses Presensi...';
    } else {
      btn.disabled = false;
      btn.classList.remove('opacity-80', 'cursor-wait');
      if (btnSpinner) btnSpinner.classList.add('hidden');
      if (btnIcon) btnIcon.classList.remove('hidden');
      if (btnText) {
        btnText.textContent = currentKegiatan?.tipe_presensi === 'Tertutup' ? 'Kirim Kehadiran Siswa' : 'Kirim Presensi Sekarang';
      }
    }
  }

  // Menampilkan Alert Box Ringkas
  function showAlert(msg, type = 'info') {
    const box = document.getElementById('alertBox');
    const text = document.getElementById('alertText');
    if (!box || !text) return;

    text.textContent = msg;
    box.classList.remove('hidden', 'bg-rose-500/15', 'border-rose-500/30', 'text-rose-200', 'bg-amber-500/15', 'border-amber-500/30', 'text-amber-200', 'bg-emerald-500/15', 'border-emerald-500/30', 'text-emerald-200');

    if (type === 'error') {
      box.classList.add('bg-rose-500/15', 'border', 'border-rose-500/30', 'text-rose-200');
    } else if (type === 'warning') {
      box.classList.add('bg-amber-500/15', 'border', 'border-amber-500/30', 'text-amber-200');
    } else {
      box.classList.add('bg-emerald-500/15', 'border', 'border-emerald-500/30', 'text-emerald-200');
    }

    box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }

  function hideAlert() {
    const box = document.getElementById('alertBox');
    if (box) box.classList.add('hidden');
  }

  function disableForm(reason) {
    const btn = document.getElementById('btnSubmit');
    const btnText = document.getElementById('btnSubmitText');
    if (btn) {
      btn.disabled = true;
      btn.classList.add('opacity-50', 'cursor-not-allowed');
    }
    if (btnText) btnText.textContent = reason || 'Formulir Ditutup';
  }

})();
