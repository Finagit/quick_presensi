/**
 * kegiatan.js - Manajemen Kegiatan & Sesi Presensi
 * QuickPresensi Web
 */

let rawKegiatans = [];
let allPresensis = [];
let currentActiveTab = 'all'; // 'all' | 'Tertutup' | 'Terbuka'
let flatpickrInstance = null;

document.addEventListener('DOMContentLoaded', async function () {
  const user = await AuthModule.requireAuth(['admin', 'superadmin', 'super_admin']);
  if (!user) return;

  AdminLayout.render('kegiatan', 'Manajemen Kegiatan');

  flatpickrInstance = flatpickr("#kegTanggal", {
    dateFormat: "d-m-Y",
    defaultDate: new Date(),
    locale: "id",
    allowInput: true
  });

  await loadKegiatanData(user);
});

function openDatePickerCalendar() {
  if (flatpickrInstance) flatpickrInstance.open();
}

/**
 * Muat data kegiatan dan rekap presensi dari Supabase
 */
async function loadKegiatanData(user) {
  let query = window.supabaseClient.from('kegiatan').select('*').order('id_kegiatan', { ascending: false });

  // Multi-tenancy: admin hanya melihat miliknya sendiri, superadmin melihat semua
  if (!AuthModule.isSuperAdmin(user)) {
    query = query.eq('id_panitia', user.id);
  }

  const { data: kegiatans } = await query;
  rawKegiatans = kegiatans || [];

  // Dapatkan presensi
  const { data: presensis } = await window.supabaseClient.from('presensi').select('*');
  const allPresensi = presensis || [];

  // Hitung ringkasan
  const aktifCount = rawKegiatans.filter(k => k.status_kegiatan === 'aktif').length;
  const selesaiCount = rawKegiatans.filter(k => k.status_kegiatan === 'selesai').length;

  const myKegiatanIds = rawKegiatans.map(k => k.id_kegiatan);
  allPresensis = allPresensi.filter(p => myKegiatanIds.includes(p.id_kegiatan));

  const elAktif = document.getElementById('sumKegiatanAktif');
  const elSelesai = document.getElementById('sumKegiatanSelesai');
  const elPresensi = document.getElementById('sumTotalPresensi');

  if (elAktif) elAktif.textContent = aktifCount;
  if (elSelesai) elSelesai.textContent = selesaiCount;
  if (elPresensi) elPresensi.textContent = allPresensis.length;

  updateTabBadges();
  filterKegiatanList();
}

/**
 * Perbarui angka badge counter di setiap tombol tab filter
 */
function updateTabBadges() {
  const countAll = rawKegiatans.length;
  const countSekolah = rawKegiatans.filter(k => k.tipe_presensi === 'Tertutup').length;
  const countUmum = rawKegiatans.filter(k => (k.tipe_presensi || 'Terbuka') === 'Terbuka').length;

  const elAll = document.getElementById('badgeCountAll');
  const elSekolah = document.getElementById('badgeCountSekolah');
  const elUmum = document.getElementById('badgeCountUmum');

  if (elAll) elAll.textContent = countAll;
  if (elSekolah) elSekolah.textContent = countSekolah;
  if (elUmum) elUmum.textContent = countUmum;
}

/**
 * Berpindah tab filter ('all', 'Tertutup', 'Terbuka') dengan efek visual aktif
 */
function setKegiatanTab(tab) {
  currentActiveTab = tab;

  const btnAll = document.getElementById('tabFilterAll');
  const btnSekolah = document.getElementById('tabFilterSekolah');
  const btnUmum = document.getElementById('tabFilterUmum');

  // Reset tampilan ketiga tab ke state tidak aktif
  const inactiveClass = 'tab-btn px-4 py-2.5 rounded-t-xl text-xs flex items-center gap-2 transition-all cursor-pointer border-t-2 border-x border-b-0 border-transparent text-slate-600 hover:text-emerald-900 hover:bg-emerald-100/60 font-bold relative -mb-px';
  if (btnAll) btnAll.className = inactiveClass;
  if (btnSekolah) btnSekolah.className = inactiveClass;
  if (btnUmum) btnUmum.className = inactiveClass;

  // Berikan efek visual aktif sesuai tab yang dipilih (Glossy Hunter Green)
  if (tab === 'all') {
    if (btnAll) {
      btnAll.className = 'tab-btn px-4 py-2.5 rounded-t-xl text-xs flex items-center gap-2 transition-all cursor-pointer border-t-2 border-x border-b-0 border-emerald-400 bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-800 text-white font-black shadow-md relative -mb-px z-10';
    }
  } else if (tab === 'Tertutup') {
    if (btnSekolah) {
      btnSekolah.className = 'tab-btn px-4 py-2.5 rounded-t-xl text-xs flex items-center gap-2 transition-all cursor-pointer border-t-2 border-x border-b-0 border-teal-400 bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-800 text-white font-black shadow-md relative -mb-px z-10';
    }
  } else if (tab === 'Terbuka') {
    if (btnUmum) {
      btnUmum.className = 'tab-btn px-4 py-2.5 rounded-t-xl text-xs flex items-center gap-2 transition-all cursor-pointer border-t-2 border-x border-b-0 border-emerald-400 bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-800 text-white font-black shadow-md relative -mb-px z-10';
    }
  }

  // Terapkan filter ke kartu
  filterKegiatanList();
}

/**
 * Filter data kegiatan berdasarkan tab aktif dan input pencarian
 */
function filterKegiatanList() {
  const q = (document.getElementById('inputSearchKegiatan')?.value || '').toLowerCase().trim();

  const filtered = rawKegiatans.filter(k => {
    // 1. Filter Tipe Presensi sesuai Tab
    const tipe = k.tipe_presensi || 'Terbuka';
    let matchTab = true;
    if (currentActiveTab === 'Tertutup') {
      matchTab = tipe === 'Tertutup';
    } else if (currentActiveTab === 'Terbuka') {
      matchTab = tipe === 'Terbuka';
    }

    // 2. Filter Keyword Pencarian
    const matchSearch = !q ||
      (k.nama_kegiatan && k.nama_kegiatan.toLowerCase().includes(q)) ||
      (k.kategori && k.kategori.toLowerCase().includes(q));

    return matchTab && matchSearch;
  });

  // Perbarui teks status ringkasan
  const statusEl = document.getElementById('tabFilterStatus');
  if (statusEl) {
    if (currentActiveTab === 'Tertutup') {
      statusEl.textContent = `Menampilkan ${filtered.length} sesi Absensi Sekolah`;
    } else if (currentActiveTab === 'Terbuka') {
      statusEl.textContent = `Menampilkan ${filtered.length} sesi Acara Umum`;
    } else {
      statusEl.textContent = `Menampilkan ${filtered.length} dari total ${rawKegiatans.length} kegiatan`;
    }
  }

  renderKegiatanCards(filtered, allPresensis);
}

/**
 * Render kartu kegiatan ke dalam grid container
 */
function renderKegiatanCards(kegiatans, presensis) {
  const container = document.getElementById('kegiatanListContainer');
  if (!container) return;

  if (!kegiatans || kegiatans.length === 0) {
    let emptyTitle = 'Belum Ada Kegiatan Terdaftar';
    let emptyDesc = 'Klik "Tambah Kegiatan Baru" untuk membuat sesi presensi QR dinamis.';
    if (currentActiveTab === 'Tertutup') {
      emptyTitle = 'Belum Ada Sesi Absensi Sekolah';
      emptyDesc = 'Buat sesi baru dengan tipe "Absensi Kelas Sekolah" untuk siswa.';
    } else if (currentActiveTab === 'Terbuka') {
      emptyTitle = 'Belum Ada Sesi Acara Umum';
      emptyDesc = 'Buat sesi baru dengan tipe "Acara Umum / Seminar" untuk peserta umum.';
    }

    container.innerHTML = `
      <div class="col-span-full text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300 p-8 space-y-2">
        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-xl">
          📂
        </div>
        <h4 class="text-sm font-bold text-slate-700">${emptyTitle}</h4>
        <p class="text-xs text-slate-400">${emptyDesc}</p>
      </div>
    `;
    return;
  }

  container.innerHTML = kegiatans.map(k => {
    const hadirCount = (presensis || []).filter(p => p.id_kegiatan === k.id_kegiatan).length;
    const kuota = k.kuota_peserta || 100;
    const isAktif = k.status_kegiatan === 'aktif';
    const persenHadir = Math.min(100, Math.round((hadirCount / kuota) * 100));

    return `
      <div class="card-light p-5 flex flex-col justify-between space-y-4 group relative overflow-hidden transition-all duration-300 hover:-translate-y-1">
        
        <div class="space-y-3 relative z-10">
          <!-- Top Badges -->
          <div class="flex items-center justify-between gap-2 flex-wrap">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold ${
              isAktif 
                ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' 
                : 'bg-slate-500/20 text-slate-300 border border-slate-500/30'
            }">
              <span class="w-1.5 h-1.5 rounded-full ${isAktif ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400'}"></span>
              ${isAktif ? 'Sesi Aktif' : 'Selesai'}
            </span>
            <div class="flex items-center gap-1.5 flex-wrap">
              <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border ${
                k.tipe_presensi === 'Tertutup' 
                  ? 'bg-teal-500/20 text-teal-300 border-teal-400/30' 
                  : 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30'
              }">
                ${k.tipe_presensi === 'Tertutup' ? '📋 Absensi Sekolah' : '⌨️ Acara Umum'}
              </span>
              ${
                k.tipe_presensi !== 'Tertutup' && (k.jenjang || (k.deskripsi && k.deskripsi.includes('Jenjang: ')))
                  ? `<span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-cyan-500/20 text-cyan-300 border border-cyan-400/30">🎯 ${k.jenjang || k.deskripsi.split('Jenjang: ')[1]?.split('\n')[0]?.trim()}</span>`
                  : ''
              }
              <span class="text-[11px] font-bold text-emerald-200 bg-white/10 border border-white/15 px-2 py-0.5 rounded-lg truncate max-w-[120px]">
                ${k.kategori || 'Seminar'}
              </span>
            </div>
          </div>

          <!-- Title -->
          <h3 class="text-base font-extrabold text-white group-hover:text-emerald-300 transition-colors leading-snug tracking-tight">
            ${k.nama_kegiatan}
          </h3>

          <!-- Event Details -->
          <div class="text-xs text-emerald-100/90 space-y-1.5 pt-0.5 font-semibold">
            <div class="flex items-center gap-2">
              <span class="text-emerald-400">📅</span>
              <span class="text-white">${k.tanggal_kegiatan}</span>
              <span class="text-emerald-300/60">•</span>
              <span class="text-emerald-400">⏰</span>
              <span class="text-white">${k.waktu_mulai?.substring(0, 5)} - ${k.waktu_selesai?.substring(0, 5)} WIB</span>
            </div>
          </div>

          <!-- Attendance Bar -->
          <div class="pt-1">
            <div class="flex items-center justify-between text-xs font-semibold mb-1">
              <span class="text-emerald-200 font-bold">Kehadiran Peserta:</span>
              <span class="text-white font-mono"><strong class="text-emerald-300 font-black text-sm">${hadirCount}</strong> / ${kuota}</span>
            </div>
            <div class="w-full bg-black/30 rounded-full h-2 overflow-hidden border border-white/10">
              <div class="bg-gradient-to-r from-emerald-400 to-teal-300 h-2 rounded-full transition-all duration-500 shadow-sm" style="width: ${persenHadir}%"></div>
            </div>
          </div>
        </div>

        <!-- Bottom Actions -->
        <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-2 relative z-10">
          <div class="flex items-center gap-2 flex-1">
            <a href="layar-qr.html?id=${k.id_kegiatan}" target="_blank"
               class="flex-1 px-3 py-2 rounded-xl bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500 hover:from-emerald-300 hover:to-teal-300 text-slate-950 font-black text-xs flex items-center justify-center gap-1.5 shadow-md shadow-emerald-500/20 transition-all cursor-pointer group/btn"
               title="Buka Layar QR Proyektor">
              <svg class="w-4 h-4 text-slate-950 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
              </svg>
              <span class="truncate">Layar QR</span>
            </a>

            <a href="rekap.html?id=${k.id_kegiatan}"
               class="flex-1 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs flex items-center justify-center gap-1.5 transition-all cursor-pointer shadow-xs"
               title="Buka Rekap Kehadiran">
              <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10" />
              </svg>
              <span class="truncate">Rekap</span>
            </a>
          </div>

          <div class="flex items-center gap-1.5">
            <button type="button" onclick="openEditModal(${k.id_kegiatan})"
                    class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-emerald-200 border border-white/20 transition cursor-pointer"
                    title="Edit Kegiatan">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
              </svg>
            </button>
            <button type="button" onclick="deleteKegiatan(${k.id_kegiatan})"
                    class="p-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 transition cursor-pointer"
                    title="Hapus Kegiatan">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
            </button>
          </div>
        </div>

      </div>
    `;
  }).join('');
}

function syncTipePresensiCards() {
  const radios = document.querySelectorAll('input[name="kegTipePresensi"]');
  radios.forEach(radio => {
    const card = radio.closest('.tipe-presensi-card');
    if (!card) return;
    if (radio.checked) {
      if (radio.value === 'Terbuka') {
        card.classList.add('border-cyan-500', 'bg-cyan-50/80', 'ring-2', 'ring-cyan-500/20', 'shadow-sm');
        card.classList.remove('border-slate-200', 'bg-white', 'border-indigo-500', 'bg-indigo-50/80', 'ring-indigo-500/20');
      } else {
        card.classList.add('border-indigo-500', 'bg-indigo-50/80', 'ring-2', 'ring-indigo-500/20', 'shadow-sm');
        card.classList.remove('border-slate-200', 'bg-white', 'border-cyan-500', 'bg-cyan-50/80', 'ring-cyan-500/20');
      }
    } else {
      card.classList.remove('border-cyan-500', 'bg-cyan-50/80', 'ring-2', 'ring-cyan-500/20', 'border-indigo-500', 'bg-indigo-50/80', 'ring-indigo-500/20', 'shadow-sm');
      card.classList.add('border-slate-200', 'bg-white');
    }
  });
}

function onTipePresensiChange() {
  syncTipePresensiCards();
  const selectedTipe = document.querySelector('input[name="kegTipePresensi"]:checked')?.value || 'Terbuka';
  const wrapSekolah = document.getElementById('wrapFieldSekolah');
  const wrapUmum = document.getElementById('wrapFieldUmum');
  const lblNama = document.getElementById('lblKegNama');
  const inputNama = document.getElementById('kegNama');
  const inputLokasi = document.getElementById('kegLokasi');
  const lblTanggal = document.getElementById('lblKegTanggal');
  const kegKelas = document.getElementById('kegKelas');
  const kegMapel = document.getElementById('kegMapel');
  const kegKategori = document.getElementById('kegKategori');

  if (selectedTipe === 'Tertutup') {
    // Mode Absensi Sekolah
    if (wrapSekolah) wrapSekolah.classList.remove('hidden');
    if (wrapUmum) wrapUmum.classList.add('hidden');
    if (lblNama) lblNama.innerHTML = 'Topik / Materi Pembelajaran <span class="text-rose-500">*</span>';
    if (inputNama) inputNama.placeholder = 'Contoh: Pertemuan 3 - Algoritma Pemrograman';
    if (inputLokasi) inputLokasi.placeholder = 'Contoh: Ruang Kelas 12 RPL 1 / Lab Komputer';
    if (lblTanggal) lblTanggal.innerHTML = 'Tanggal Pertemuan <span class="text-rose-500">*</span>';
    if (kegKelas) kegKelas.setAttribute('required', 'required');
    if (kegMapel) kegMapel.setAttribute('required', 'required');
    if (kegKategori) kegKategori.removeAttribute('required');
  } else {
    // Mode Acara Umum
    if (wrapSekolah) wrapSekolah.classList.add('hidden');
    if (wrapUmum) wrapUmum.classList.remove('hidden');
    if (lblNama) lblNama.innerHTML = 'Nama Kegiatan <span class="text-rose-500">*</span>';
    if (inputNama) inputNama.placeholder = 'Contoh: Seminar Nasional AI 2026';
    if (inputLokasi) inputLokasi.placeholder = 'Contoh: Auditorium Gd. Rektorat Lt. 3';
    if (lblTanggal) lblTanggal.innerHTML = 'Tanggal Acara <span class="text-rose-500">*</span>';
    if (kegKelas) kegKelas.removeAttribute('required');
    if (kegMapel) kegMapel.removeAttribute('required');
  }
}

/**
 * Menyiapkan pilihan target kelas otomatis pada input kelas (VII, VIII, IX, dll)
 */
async function setupKelasOptionsList() {
  const kegKelas = document.getElementById('kegKelas');
  if (!kegKelas) return;

  let datalist = document.getElementById('listOpsiTargetKelas');
  if (!datalist) {
    datalist = document.createElement('datalist');
    datalist.id = 'listOpsiTargetKelas';
    document.body.appendChild(datalist);
  }
  kegKelas.setAttribute('list', 'listOpsiTargetKelas');

  const defaultClasses = ['VII', 'VIII', 'IX', 'X', 'XI', 'XII', '7A', '7B', '8A', '8B', '9A', '9B'];
  const kelasSet = new Set(defaultClasses);

  try {
    const { data } = await window.supabaseClient.from('master_peserta').select('kelas_kelompok');
    (data || []).forEach(item => {
      const k = (item.kelas_kelompok || '').trim();
      if (k) kelasSet.add(k);
    });
  } catch (_) {}

  datalist.innerHTML = Array.from(kelasSet).map(k => `<option value="${escapeHtml(k)}"></option>`).join('');
}

function openCreateModal() {
  document.getElementById('editKegiatanId').value = '';
  document.getElementById('modalKegiatanTitle').textContent = 'Buat Sesi Kegiatan / Kelas Baru';
  document.getElementById('formKegiatan').reset();
  const defaultRadio = document.querySelector('input[name="kegTipePresensi"][value="Terbuka"]');
  if (defaultRadio) defaultRadio.checked = true;
  const kegKelas = document.getElementById('kegKelas');
  const kegMapel = document.getElementById('kegMapel');
  const kegKategori = document.getElementById('kegKategori');
  const kegJenjang = document.getElementById('kegJenjang');
  if (kegKelas) kegKelas.value = '';
  if (kegMapel) kegMapel.value = '';
  if (kegKategori) kegKategori.value = '';
  if (kegJenjang) kegJenjang.value = 'Kuliah';
  onTipePresensiChange();
  setupKelasOptionsList();
  if (flatpickrInstance) {
    flatpickrInstance.setDate(new Date(), true);
  }
  document.getElementById('modalKegiatan').classList.remove('hidden');
}

function openEditModal(id) {
  const k = rawKegiatans.find(item => item.id_kegiatan == id);
  if (!k) return;
  document.getElementById('editKegiatanId').value = k.id_kegiatan;
  document.getElementById('modalKegiatanTitle').textContent = 'Edit Data Kegiatan / Kelas';
  document.getElementById('kegNama').value = k.nama_kegiatan || '';

  const tipe = k.tipe_presensi || 'Terbuka';
  const radioTipe = document.querySelector(`input[name="kegTipePresensi"][value="${tipe}"]`);
  if (radioTipe) radioTipe.checked = true;

  if (tipe === 'Tertutup') {
    let extractedKelas = k.target_kelas || k.kelas || '';
    let extractedMapel = k.kategori || '';
    if (k.deskripsi) {
      k.deskripsi.split('\n').forEach(line => {
        if (!extractedKelas && line.startsWith('Kelas: ')) extractedKelas = line.replace('Kelas: ', '').trim();
        if (line.startsWith('Mata Pelajaran: ')) extractedMapel = line.replace('Mata Pelajaran: ', '').trim();
      });
    }
    const elKelas = document.getElementById('kegKelas');
    const elMapel = document.getElementById('kegMapel');
    if (elKelas) elKelas.value = extractedKelas;
    if (elMapel) elMapel.value = extractedMapel;
  } else {
    const elKategori = document.getElementById('kegKategori');
    if (elKategori) elKategori.value = k.kategori || '';

    // Ambil jenjang dari k.jenjang atau dari k.deskripsi
    let extractedJenjang = k.jenjang || '';
    if (!extractedJenjang && k.deskripsi && k.deskripsi.includes('Jenjang: ')) {
      extractedJenjang = k.deskripsi.split('Jenjang: ')[1]?.split('\n')[0]?.trim();
    }
    const elJenjang = document.getElementById('kegJenjang');
    if (elJenjang) elJenjang.value = extractedJenjang || 'Kuliah';
  }

  onTipePresensiChange();
  setupKelasOptionsList();

  if (flatpickrInstance && k.tanggal_kegiatan) {
    flatpickrInstance.setDate(k.tanggal_kegiatan, true);
  } else {
    document.getElementById('kegTanggal').value = k.tanggal_kegiatan || '';
  }

  document.getElementById('kegMulai').value = k.waktu_mulai || '09:00';
  document.getElementById('kegSelesai').value = k.waktu_selesai || '12:00';
  document.getElementById('kegKuota').value = k.kuota_peserta || 100;
  document.getElementById('kegLokasi').value = k.lokasi_nama || '';
  document.getElementById('kegLat').value = k.latitude || '';
  document.getElementById('kegLon').value = k.longitude || '';
  document.getElementById('modalKegiatan').classList.remove('hidden');
}

function closeKegiatanModal() {
  document.getElementById('modalKegiatan').classList.add('hidden');
}

function getCurrentGpsLocation() {
  // GPS dinonaktifkan
}

document.getElementById('formKegiatan')?.addEventListener('submit', async function (e) {
  e.preventDefault();

  const btnSubmit = document.getElementById('btnSaveKegiatan');
  const originalBtnText = btnSubmit ? btnSubmit.textContent : 'Simpan Kegiatan';

  try {
    if (btnSubmit) {
      btnSubmit.disabled = true;
      btnSubmit.textContent = 'Menyimpan...';
    }

    // 1. Ambil sesi user aktif
    const { data: authData, error: authError } = await window.supabaseClient.auth.getUser();
    let user = authData?.user;

    if (!user) {
      const { data: sessionData } = await window.supabaseClient.auth.getSession();
      user = sessionData?.session?.user;
    }

    if (!user) {
      user = await AuthModule.getCurrentUser();
    }

    if (!user || authError) {
      alert('Sesi login Anda telah berakhir atau tidak valid. Silakan login kembali.');
      window.location.href = 'login.html';
      return;
    }

    const editId = document.getElementById('editKegiatanId').value;

    let tgl = document.getElementById('kegTanggal').value;
    if (tgl.includes('-') && tgl.split('-')[0].length === 2) {
      const [d, m, y] = tgl.split('-');
      tgl = `${y}-${m}-${d}`;
    }

    const tipePresensi = document.querySelector('input[name="kegTipePresensi"]:checked')?.value || 'Terbuka';

    let finalKategori = '';
    let finalDeskripsi = '';
    let selectedJenjang = 'Kuliah';

    if (tipePresensi === 'Tertutup') {
      const kelas = document.getElementById('kegKelas')?.value.trim() || '';
      const mapel = document.getElementById('kegMapel')?.value.trim() || '';
      finalKategori = mapel ? (mapel + (kelas ? ` (${kelas})` : '')) : (kelas || 'Pelajaran Sekolah');
      finalDeskripsi = `Kelas: ${kelas}\nMata Pelajaran: ${mapel || 'Pembelajaran'}`;
      selectedJenjang = 'Sekolah';
    } else {
      finalKategori = document.getElementById('kegKategori')?.value.trim() || 'Seminar/Workshop';
      selectedJenjang = document.getElementById('kegJenjang')?.value || 'Kuliah';
      finalDeskripsi = `Acara Umum / Seminar\nJenjang: ${selectedJenjang}`;
    }

    const payload = {
      nama_kegiatan: document.getElementById('kegNama').value.trim(),
      tipe_presensi: tipePresensi,
      target_kelas: tipePresensi === 'Tertutup' ? (document.getElementById('kegKelas')?.value.trim() || null) : null,
      kelas: tipePresensi === 'Tertutup' ? (document.getElementById('kegKelas')?.value.trim() || null) : null,
      jenjang: selectedJenjang,
      kategori: finalKategori,
      deskripsi: finalDeskripsi,
      tanggal_kegiatan: tgl,
      waktu_mulai: document.getElementById('kegMulai').value,
      waktu_selesai: document.getElementById('kegSelesai').value,
      kuota_peserta: parseInt(document.getElementById('kegKuota').value) || 100,
      lokasi_nama: document.getElementById('kegLokasi')?.value?.trim() || '-',
      latitude: null,
      longitude: null,
      status_kegiatan: 'aktif'
    };

    if (editId) {
      let { error } = await window.supabaseClient.from('kegiatan').update(payload).eq('id_kegiatan', editId);
      if (error && error.message && (error.message.includes('target_kelas') || error.message.includes('kelas') || error.message.includes('jenjang'))) {
        delete payload.target_kelas;
        delete payload.kelas;
        delete payload.jenjang;
        const retry = await window.supabaseClient.from('kegiatan').update(payload).eq('id_kegiatan', editId);
        error = retry.error;
      }
      if (error) {
        alert('Gagal memperbarui kegiatan: ' + error.message);
        return;
      }
    } else {
      try {
        await window.supabaseClient.from('profiles').upsert({
          id: user.id,
          name: user.user_metadata?.name || (user.email ? user.email.split('@')[0] : 'Admin'),
          email: user.email,
          username: user.user_metadata?.username || (user.email ? user.email.split('@')[0] : ''),
          instansi: 'Instansi QuickPresensi',
          role: 'admin',
          is_active: true
        }, { onConflict: 'id', ignoreDuplicates: true });
      } catch (_) {}

      payload.id_panitia = user.id;
      payload.qr_token = 'SEC-' + Math.random().toString(36).substring(2, 8).toUpperCase();
      payload.totp_secret = Math.random().toString(36).substring(2, 18).toUpperCase();
      payload.is_dinamis = true;

      let { error } = await window.supabaseClient.from('kegiatan').insert(payload);
      if (error && error.message && (error.message.includes('target_kelas') || error.message.includes('kelas') || error.message.includes('jenjang'))) {
        delete payload.target_kelas;
        delete payload.kelas;
        delete payload.jenjang;
        const retry = await window.supabaseClient.from('kegiatan').insert(payload);
        error = retry.error;
      }

      if (error) {
        if (error.code === 'PGRST205' || (error.message && error.message.includes('schema cache'))) {
          alert('Tabel "public.kegiatan" belum dibuat di Supabase Cloud.\nSilakan jalankan skrip SQL di menu SQL Editor Supabase Dashboard Anda terlebih dahulu.');
        } else if (error.code === '42501' || (error.message && error.message.toLowerCase().includes('permission denied'))) {
          alert('Gagal menambahkan kegiatan: Izin ditolak (Permission Denied for table kegiatan).\nPastikan akun Anda memiliki hak akses atau role yang sesuai di Supabase.');
        } else {
          alert('Gagal menambahkan kegiatan: ' + error.message);
        }
        return;
      }
    }

    closeKegiatanModal();
    const profileUser = await AuthModule.getCurrentUser();
    await loadKegiatanData(profileUser || user);
  } catch (err) {
    console.error('Error saat menyimpan kegiatan:', err);
    alert('Terjadi kesalahan: ' + (err.message || 'Gagal menyimpan kegiatan'));
  } finally {
    if (btnSubmit) {
      btnSubmit.disabled = false;
      btnSubmit.textContent = originalBtnText;
    }
  }
});

async function deleteKegiatan(id) {
  if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini beserta seluruh data presensinya?')) {
    const user = await AuthModule.getCurrentUser();
    const { error } = await window.supabaseClient.from('kegiatan').delete().eq('id_kegiatan', id);
    if (error) alert('Gagal menghapus kegiatan: ' + error.message);
    await loadKegiatanData(user);
  }
}
