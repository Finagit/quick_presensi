@extends('layouts.admin')

@section('title', 'QuickPresensi - Manajemen Kegiatan')
@section('page-title', 'Manajemen Kegiatan')
@section('page-subtitle', 'Pantau jadwal kegiatan, kuota peserta, dan kontrol layar absensi')

@section('content')
  <!-- ======================================================== -->
  <!-- 1. HEADER UTAMA (SATU KARTU 'SELAMAT DATANG')           -->
  <!-- ======================================================== -->
  <section class="bg-gradient-to-br from-[#0a0f1c] via-[#101b38] to-[#1e293b] rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden border border-slate-800">
    <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/3 w-48 h-48 rounded-full bg-blue-600/10 blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      <div class="space-y-3 max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-950/80 border border-cyan-500/30 text-cyan-300 text-xs font-semibold backdrop-blur-md">
          <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
          <span>PANEL ADMINISTRATOR</span>
        </div>
        <h2 class="text-2xl font-bold tracking-tight text-white">
          Selamat Datang, {{ Auth::user()->name ?? 'Panitia' }} 👋
        </h2>
        <p class="text-slate-300 text-sm leading-relaxed">
          Kelola seluruh kegiatan, pantau kehadiran secara real-time dengan QR Code dinamis dan geofencing radius akurat.
        </p>
      </div>

      <!-- 3 Stat Counter Cards -->
      <div class="grid grid-cols-3 gap-3 sm:gap-4 shrink-0">
        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex flex-col items-center justify-center text-center min-w-[90px] sm:min-w-[110px]">
          <div class="flex items-center gap-1.5 text-xs text-emerald-400 font-semibold mb-1">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            Aktif
          </div>
          <div class="text-2xl sm:text-3xl font-black text-white">{{ $totalAktif ?? 0 }}</div>
          <div class="text-[11px] text-slate-400 mt-0.5">Sesi Berjalan</div>
        </div>

        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex flex-col items-center justify-center text-center min-w-[90px] sm:min-w-[110px]">
          <div class="flex items-center gap-1.5 text-xs text-cyan-400 font-semibold mb-1">
            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
            Peserta
          </div>
          <div class="text-2xl sm:text-3xl font-black text-white">{{ $totalPeserta ?? 0 }}</div>
          <div class="text-[11px] text-slate-400 mt-0.5">Total Hadir</div>
        </div>

        <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex flex-col items-center justify-center text-center min-w-[90px] sm:min-w-[110px]">
          <div class="flex items-center gap-1.5 text-xs text-purple-400 font-semibold mb-1">
            <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
            Selesai
          </div>
          <div class="text-2xl sm:text-3xl font-black text-white">{{ $totalSelesai ?? 0 }}</div>
          <div class="text-[11px] text-slate-400 mt-0.5">Kegiatan</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Notifikasi Flash Success -->
  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold p-4 rounded-2xl flex items-center gap-3 shadow-sm">
      <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
      </div>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  <!-- ======================================================== -->
  <!-- 2. SECTION HEADER & TOMBOL AKSI                         -->
  <!-- ======================================================== -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-2">
    <div>
      <h3 class="text-lg font-bold text-slate-900 tracking-tight">Daftar Kegiatan Terdaftar</h3>
      <p class="text-xs text-slate-500">Menampilkan {{ $kegiatans->count() }} kegiatan yang tercatat di sistem</p>
    </div>

    <button 
      id="btnOpenModal"
      type="button"
      class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 active:scale-95 text-slate-950 font-bold text-xs shadow-md shadow-cyan-500/20 transition cursor-pointer"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      <span>+ Tambah Kegiatan Baru</span>
    </button>
  </div>

  <!-- ======================================================== -->
  <!-- 3. SATU AREA GRID KARTU KEGIATAN (RESPONSIVE FULL-WIDTH) -->
  <!-- ======================================================== -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($kegiatans as $k)
      @php
        $hadirCount = $k->presensi_count ?? $k->presensi()->count();
        $persen = $k->kuota_peserta > 0 ? round(($hadirCount / $k->kuota_peserta) * 100) : 0;
        $isAktif = $k->status_kegiatan === 'aktif';
      @endphp
      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-slate-300 transition-all flex flex-col justify-between space-y-4">
        
        <div class="space-y-3">
          <!-- Top Tag: Kategori & Status Sesi (text-xs font-semibold) -->
          <div class="flex items-center justify-between">
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $isAktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
              ● {{ $k->kategori ?? 'Umum' }}
            </span>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $isAktif ? 'text-emerald-600' : 'text-slate-400' }}">
              <span class="w-2 h-2 rounded-full {{ $isAktif ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></span>
              {{ $isAktif ? 'Sesi Aktif' : 'Selesai' }}
            </span>
          </div>

          <!-- Judul Kegiatan: text-lg font-bold text-slate-800 capitalize -->
          <div>
            <h4 class="text-lg font-bold text-slate-800 capitalize leading-snug line-clamp-2">
              {{ $k->nama_kegiatan }}
            </h4>

            <!-- Teks Detail & Ikon: text-sm text-slate-500 space-y-1.5 flex items-center gap-2 -->
            <div class="mt-3 space-y-1.5 text-sm text-slate-500">
              <p class="flex items-center gap-2">
                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="truncate">{{ $k->lokasi_nama }}</span>
              </p>
              @if(!empty($k->tanggal_kegiatan))
                <p class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <span>{{ \Carbon\Carbon::parse($k->tanggal_kegiatan)->isoFormat('dddd, D MMMM Y') }}</span>
                </p>
              @endif
              @if(!empty($k->waktu_mulai))
                <p class="flex items-center gap-2">
                  <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                  </svg>
                  <span>{{ substr($k->waktu_mulai, 0, 5) }} - {{ substr($k->waktu_selesai ?? 'Selesai', 0, 5) }} WIB</span>
                </p>
              @endif
            </div>
          </div>

          <!-- Progress Kuota Kapasitas -->
          <div class="space-y-1.5 bg-slate-50 p-3 rounded-xl border border-slate-100">
            <div class="flex items-center justify-between text-xs">
              <span class="text-slate-500 font-medium">Okupansi Kuota</span>
              <span class="text-slate-800 font-semibold">{{ $hadirCount }} / {{ $k->kuota_peserta }} ({{ $persen }}%)</span>
            </div>
            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
              <div class="bg-gradient-to-r from-blue-600 via-cyan-500 to-emerald-400 h-2 rounded-full transition-all duration-500" style="width: {{ min(100, $persen) }}%;"></div>
            </div>
          </div>
        </div>

        <!-- Tombol Aksi: text-xs font-semibold -->
        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
          <a 
            href="{{ route('layar-qr', $k->id_kegiatan) }}" 
            target="_blank"
            class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#0a0f1c] hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition"
          >
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span>Layar QR</span>
          </a>

          <a 
            href="{{ route('rekap.index', $k->id_kegiatan) }}" 
            class="flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold border border-blue-200 transition"
          >
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/>
            </svg>
            <span>Rekap Data</span>
          </a>
        </div>

      </div>
    @empty
      <div class="col-span-full text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8 space-y-3">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
        <h4 class="text-base font-bold text-slate-700">Belum Ada Kegiatan Terdaftar</h4>
        <p class="text-xs text-slate-400 max-w-sm mx-auto">Klik tombol "+ Tambah Kegiatan Baru" untuk mulai membuat sesi presensi QR dinamis.</p>
      </div>
    @endforelse
  </div>

  <!-- ======================================================== -->
  <!-- 4. MODAL DIALOG: BUAT KEGIATAN BARU                     -->
  <!-- ======================================================== -->
  <div id="modalBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-opacity hidden">
    <div class="w-full max-w-xl bg-white rounded-3xl shadow-2xl p-6 sm:p-8 space-y-5 max-h-[90vh] overflow-y-auto border border-slate-100">
      
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-extrabold text-slate-900">Buat Kegiatan Baru</h3>
            <p class="text-xs text-slate-400">Atur parameter kegiatan dan sesi presensi digital</p>
          </div>
        </div>
        <button id="btnCloseModal" type="button" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <!-- Form Inputs -->
      <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-4">
        @csrf

        <div class="space-y-1.5">
          <label class="text-xs font-bold text-slate-700">Nama Kegiatan <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nama_kegiatan"
            required
            placeholder="Contoh: Seminar Nasional Teknologi & AI 2026"
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Kategori / Divisi</label>
            <input 
              type="text" 
              name="kategori"
              placeholder="Contoh: Akademik / Seminar"
              value="{{ old('kategori') }}"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Tanggal Acara <span class="text-rose-500">*</span></label>
            <input 
              type="date" 
              name="tanggal_kegiatan"
              required
              value="{{ date('Y-m-d') }}"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Waktu Mulai <span class="text-rose-500">*</span></label>
            <input 
              type="time" 
              name="waktu_mulai"
              required
              value="09:00"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Waktu Selesai <span class="text-rose-500">*</span></label>
            <input 
              type="time" 
              name="waktu_selesai"
              required
              value="12:00"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Lokasi / Ruangan</label>
            <input 
              type="text" 
              name="lokasi_nama"
              value="Auditorium Gd. Rektorat Lt. 3"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Target Kuota Peserta</label>
            <input 
              type="number" 
              name="kuota_peserta"
              value="200"
              min="1"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>
        </div>

        <!-- Opsi QR Dinamis -->
        <div class="flex items-center justify-between p-3.5 rounded-xl bg-blue-50/70 border border-blue-200/80">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_dinamis" value="1" checked class="w-4 h-4 text-cyan-600 rounded focus:ring-cyan-500">
            <div>
              <span class="text-xs font-bold text-slate-900">Aktifkan QR Code Dinamis</span>
              <span class="block text-[11px] text-slate-500">Otomatis refresh setiap 10 detik untuk mencegah titip absen</span>
            </div>
          </label>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
            Anti-Fraud
          </span>
        </div>

        <!-- Tombol Simpan -->
        <div class="pt-2 flex justify-end gap-3">
          <button 
            type="button" 
            onclick="document.getElementById('modalBackdrop').classList.add('hidden')"
            class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition"
          >
            Batal
          </button>
          <button 
            type="submit" 
            class="px-6 py-2.5 rounded-xl bg-[#0a0f1c] hover:bg-slate-800 text-white text-xs font-bold shadow-md transition"
          >
            Simpan & Terbitkan Kegiatan
          </button>
        </div>
      </form>

    </div>
  </div>
@endsection

@section('scripts')
  <script>
    const modal = document.getElementById('modalBackdrop');
    const btnOpen = document.getElementById('btnOpenModal');
    const btnClose = document.getElementById('btnCloseModal');

    if (btnOpen) {
      btnOpen.addEventListener('click', () => {
        modal.classList.remove('hidden');
      });
    }

    if (btnClose) {
      btnClose.addEventListener('click', () => {
        modal.classList.add('hidden');
      });
    }
  </script>
@endsection
