@extends('layouts.admin')

@section('title', 'QuickPresensi - Rekap Kehadiran')
@section('page-title', 'Rekap Kehadiran Peserta')
@section('page-subtitle', 'Data presensi real-time, statistik kehadiran, dan ekspor laporan')

@section('content')
  <!-- Flash Notifications -->
  @if(session('presensi_sukses'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold p-4 rounded-2xl flex items-center justify-between gap-3 shadow-sm">
      <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <div>
          <span>{{ session('presensi_sukses.message') }}</span>
          @if(!empty(session('presensi_sukses.nama')))
            <span class="font-bold text-slate-800">— {{ session('presensi_sukses.nama') }} ({{ session('presensi_sukses.nim') }})</span>
          @endif
        </div>
      </div>
    </div>
  @endif

  @if(session('presensi_gagal'))
    <div class="bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold p-4 rounded-2xl flex items-center gap-3 shadow-sm">
      <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
      </div>
      <span>{{ session('presensi_gagal') }}</span>
    </div>
  @endif

  <!-- ======================================================== -->
  <!-- 1. ACARA BANNER & KONTROL UTAMA                         -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-slate-200/80 space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
      
      <!-- Info Acara -->
      <div class="flex items-start gap-4">
        <div class="w-14 h-14 rounded-2xl bg-[#0a0f1c] text-cyan-400 flex items-center justify-center shrink-0 shadow-md">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
        </div>
        <div class="space-y-1.5">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-xs font-bold {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
              <span class="w-1.5 h-1.5 rounded-full {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
              {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'Sesi Berlangsung' : 'Sesi Selesai' }}
            </span>
            <span class="text-xs text-slate-400">• ID Kegiatan: #{{ $kegiatan->id_kegiatan ?? '-' }}</span>
          </div>
          <h2 class="text-xl sm:text-2xl font-black text-slate-900 leading-tight">
            {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan yang dipilih' }}
          </h2>
          <p class="text-xs sm:text-sm text-slate-500 flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
            <span>{{ $kegiatan->lokasi_nama ?? 'Auditorium Utama' }}</span>
          </p>
        </div>
      </div>

      <!-- Tombol Aksi Kanan (Export Excel & Input Manual & Layar QR) -->
      <div class="flex flex-wrap items-center gap-3">
        @if($kegiatan)
          <a 
            href="{{ route('layar-qr', $kegiatan->id_kegiatan) }}" 
            target="_blank"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition shadow-sm"
          >
            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span>Layar QR</span>
          </a>

          <button 
            type="button"
            id="btnToggleManual"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold border border-blue-200 transition shadow-sm cursor-pointer"
          >
            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <span id="btnToggleManualText">+ Input Manual</span>
          </button>

          <a 
            href="{{ route('presensi.export', $kegiatan->id_kegiatan) }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 active:scale-95 text-slate-950 text-xs font-black shadow-md shadow-emerald-500/20 transition"
          >
            <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span>Export Excel</span>
          </a>
        @endif
      </div>

    </div>

    <!-- Okupansi Ruangan Progress Bar -->
    <div class="space-y-2 pt-4 border-t border-slate-100">
      <div class="flex items-center justify-between text-xs sm:text-sm">
        <span class="text-slate-500 font-medium">Tingkat Okupansi Kehadiran</span>
        <span class="text-slate-900 font-bold">{{ $totalHadir }} / {{ $kegiatan->kuota_peserta ?? 200 }} Kursi ({{ $okupansiPersen }}%)</span>
      </div>
      <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden flex">
        <div class="bg-gradient-to-r from-cyan-500 to-emerald-500 h-3 rounded-full transition-all duration-500" style="width: {{ $okupansiPersen }}%;"></div>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 2. STAT CARDS: 4 INDIKATOR (TOTAL, TEPAT, TERLAMBAT, DLL) -->
  <!-- ======================================================== -->
  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center shrink-0 border border-cyan-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900">{{ $totalHadir }}</div>
        <div class="text-xs font-semibold text-slate-400">Total Hadir</div>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900">{{ $tepatWaktu }}</div>
        <div class="text-xs font-semibold text-slate-400">Tepat Waktu</div>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0 border border-indigo-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
        </svg>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900">{{ $terlambat }}</div>
        <div class="text-xs font-semibold text-slate-400">Terlambat</div>
      </div>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 flex items-center gap-4">
      <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center shrink-0 border border-rose-100">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
        </svg>
      </div>
      <div>
        <div class="text-2xl font-black text-slate-900">{{ $belumHadir }}</div>
        <div class="text-xs font-semibold text-slate-400">Sisa Kuota</div>
      </div>
    </div>
  </div>

  <!-- ======================================================== -->
  <!-- 3. PANEL INPUT PRESENSI MANUAL (COLLAPSIBLE)            -->
  <!-- ======================================================== -->
  <div id="cardManualInput" class="hidden bg-white rounded-3xl p-6 sm:p-7 shadow-sm border border-blue-200 space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </div>
        <div>
          <h4 class="text-base font-bold text-slate-900">Input Presensi Manual Mahasiswa</h4>
          <p class="text-xs text-slate-400">Gunakan jika peserta mengalami kendala kamera atau scan QR</p>
        </div>
      </div>
      <button 
        type="button" 
        onclick="document.getElementById('cardManualInput').classList.add('hidden')"
        class="text-slate-400 hover:text-slate-600 p-1"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>

    <form action="{{ route('presensi.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
      @csrf
      <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">

      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-slate-700">NIM Mahasiswa <span class="text-rose-500">*</span></label>
        <input 
          type="text" 
          name="nim" 
          required 
          placeholder="Contoh: 2110511042"
          value="{{ old('nim') }}"
          class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        />
      </div>

      <div class="space-y-1.5">
        <label class="block text-xs font-bold text-slate-700">Nama Lengkap Mahasiswa <span class="text-rose-500">*</span></label>
        <input 
          type="text" 
          name="nama" 
          required 
          placeholder="Contoh: Muhammad Zidan"
          value="{{ old('nama') }}"
          class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
        />
      </div>

      <div>
        <button 
          type="submit" 
          class="w-full py-2.5 px-4 rounded-xl bg-[#0a0f1c] hover:bg-slate-800 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          <span>Simpan Kehadiran</span>
        </button>
      </div>
    </form>
  </div>

  <!-- ======================================================== -->
  <!-- 4. TABEL DAFTAR KEHADIRAN & TOOLBAR FILTER REALTIME     -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
    
    <!-- Table Toolbar Header -->
    <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div>
        <div class="flex items-center gap-3">
          <h3 class="text-base font-bold text-slate-900">Log Kehadiran Peserta</h3>
          <span id="counterBadge" class="px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 text-cyan-700 border border-cyan-200">
            {{ $attendees->count() }} Data Tercatat
          </span>
        </div>
        <p class="text-xs text-slate-400 mt-1">Daftar riwayat peserta yang telah memindai QR code kegiatan ini</p>
      </div>

      <!-- Filter & Search Toolbar -->
      <form method="GET" action="{{ route('rekap.index', $kegiatan->id_kegiatan ?? '') }}" id="formSearch" class="flex items-center gap-3">
        <!-- Search Input -->
        <div class="relative w-64 sm:w-72">
          <input 
            type="text" 
            name="q"
            id="searchInput"
            value="{{ request('q') ?? request('search') }}"
            placeholder="Cari NIM atau Nama..." 
            autocomplete="off"
            class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
            </svg>
          </span>
        </div>

        <!-- Status Filter Dropdown -->
        <select 
          name="status" 
          id="statusFilter"
          onchange="this.form.submit()"
          class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-700 text-xs font-semibold border border-slate-200 hover:bg-slate-100 transition cursor-pointer focus:outline-none focus:ring-2 focus:ring-cyan-500/30"
        >
          <option value="">Semua Status</option>
          <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir (Tepat)</option>
          <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
        </select>
      </form>
    </div>

    <!-- Data Table Responsive -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
            <th class="py-3.5 px-6">Peserta</th>
            <th class="py-3.5 px-6">NIM</th>
            <th class="py-3.5 px-6">Waktu Presensi</th>
            <th class="py-3.5 px-6">Status</th>
            <th class="py-3.5 px-6 text-right">Verifikasi</th>
          </tr>
        </thead>
        <tbody id="attendeesListContainer" class="divide-y divide-slate-100 text-xs">
          @forelse($attendees as $att)
            @php
              $namaMhs = $att->mahasiswa->nama_lengkap ?? 'Peserta ' . $att->nim;
              $inisial = strtoupper(substr($namaMhs, 0, 2));
              $isHadir = $att->status === 'hadir';
            @endphp
            <tr class="attendee-row hover:bg-slate-50/70 transition"
                data-nim="{{ strtolower($att->nim) }}" 
                data-nama="{{ strtolower($namaMhs) }}"
                data-status="{{ $att->status }}">
              
              <!-- Nama & Avatar -->
              <td class="py-4 px-6">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl {{ $isHadir ? 'bg-cyan-100 text-cyan-800' : 'bg-indigo-100 text-indigo-800' }} font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $inisial }}
                  </div>
                  <div>
                    <div class="font-bold text-slate-900">{{ $namaMhs }}</div>
                    <div class="text-[11px] text-slate-400">Mahasiswa Aktif</div>
                  </div>
                </div>
              </td>

              <!-- NIM -->
              <td class="py-4 px-6 font-mono text-slate-700 font-semibold">
                {{ $att->nim }}
              </td>

              <!-- Waktu Presensi -->
              <td class="py-4 px-6 text-slate-600">
                <span class="inline-flex items-center gap-1.5 font-medium">
                  <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                  </svg>
                  {{ \Carbon\Carbon::parse($att->waktu_hadir)->format('H:i:s') }} WIB
                </span>
              </td>

              <!-- Status Badge -->
              <td class="py-4 px-6">
                @if($isHadir)
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Tepat Waktu
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                    </svg>
                    Terlambat
                  </span>
                @endif
              </td>

              <!-- Verifikasi -->
              <td class="py-4 px-6 text-right">
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400">
                  <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                  Tervalidasi
                </span>
              </td>
            </tr>
          @empty
            <tr id="emptyState">
              <td colspan="5" class="text-center py-12 text-slate-400">
                Belum ada data kehadiran yang tercatat untuk kegiatan ini.
              </td>
            </tr>
          @endforelse

          <tr id="clientSearchEmptyState" class="hidden">
            <td colspan="5" class="text-center py-12 text-slate-400">
              Tidak ada data peserta yang cocok dengan pencarian Anda.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

  </section>
@endsection

@section('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // 1. Toggle Form Input Manual Panitia
      const btnToggleManual = document.getElementById('btnToggleManual');
      const cardManualInput = document.getElementById('cardManualInput');
      const btnToggleText = document.getElementById('btnToggleManualText');

      if (btnToggleManual && cardManualInput) {
        btnToggleManual.addEventListener('click', function () {
          const isHidden = cardManualInput.classList.contains('hidden');
          if (isHidden) {
            cardManualInput.classList.remove('hidden');
            if (btnToggleText) btnToggleText.textContent = '✕ Tutup Form Manual';
          } else {
            cardManualInput.classList.add('hidden');
            if (btnToggleText) btnToggleText.textContent = '+ Input Manual';
          }
        });
      }

      // 2. Logika Pencarian Realtime Client-Side (Search Bar OR: NIM || Nama)
      const searchInput = document.getElementById('searchInput');
      const attendeeRows = document.querySelectorAll('.attendee-row');
      const counterBadge = document.getElementById('counterBadge');
      const clientEmpty = document.getElementById('clientSearchEmptyState');

      if (searchInput && attendeeRows.length > 0) {
        searchInput.addEventListener('input', function (e) {
          const keyword = e.target.value.toLowerCase().trim();
          let visibleCount = 0;

          attendeeRows.forEach(row => {
            const nim = row.getAttribute('data-nim') || '';
            const nama = row.getAttribute('data-nama') || '';

            if (!keyword || nim.includes(keyword) || nama.includes(keyword)) {
              row.style.display = '';
              visibleCount++;
            } else {
              row.style.display = 'none';
            }
          });

          if (counterBadge) {
            counterBadge.textContent = visibleCount + ' Data Tercatat';
          }

          if (clientEmpty) {
            if (visibleCount === 0 && keyword !== '') {
              clientEmpty.classList.remove('hidden');
            } else {
              clientEmpty.classList.add('hidden');
            }
          }
        });
      }
    });
  </script>
@endsection
