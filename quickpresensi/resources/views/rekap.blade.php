@extends('layouts.app')

@section('title', 'QuickPresensi - Rekap Kehadiran')
@section('subtitle', 'Rekap')

@section('content')
  <!-- Notifikasi Flash Message -->
  @if(session('presensi_sukses'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold p-3 rounded-xl flex items-center justify-between gap-2 shadow-sm animate-fade-in">
      <div class="flex items-center gap-2">
        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span>
          <strong>{{ session('presensi_sukses.message') }}</strong> 
          @if(!empty(session('presensi_sukses.nama')))
            — {{ session('presensi_sukses.nama') }} ({{ session('presensi_sukses.nim') }})
          @endif
        </span>
      </div>
    </div>
  @endif

  @if(session('presensi_gagal'))
    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold p-3 rounded-xl flex items-center gap-2 shadow-sm animate-fade-in">
      <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
      </svg>
      <span>{{ session('presensi_gagal') }}</span>
    </div>
  @endif

  <!-- ======================================================== -->
  <!-- 1. CARD HEADER ACARA & OKUPANSI RUANGAN                 -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
    <div class="flex items-start justify-between">
      <div class="flex items-start gap-3">
        <div class="w-11 h-11 rounded-xl bg-[#0B1E48] text-white flex items-center justify-center shrink-0 shadow-sm">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
          </svg>
        </div>
        <div class="space-y-1">
          <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
            ● {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'Sesi Berlangsung' : 'Sesi Selesai' }}
          </span>
          <h2 class="text-sm font-bold text-[#0B1E48] leading-tight">
            {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan' }}
          </h2>
          <p class="text-[11px] text-slate-400 flex items-center gap-1">
            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{ $kegiatan->lokasi_nama ?? 'Auditorium Utama' }} • {{ $totalHadir }} Kehadiran tercatat
          </p>
        </div>
      </div>

      <a href="{{ request()->fullUrl() }}" class="w-8 h-8 rounded-full bg-[#EEF2FF] text-[#2563EB] flex items-center justify-center hover:bg-blue-100 transition shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
      </a>
    </div>

    <!-- Tingkat Okupansi Ruangan Progress Bar -->
    <div class="space-y-1.5 pt-1 border-t border-slate-50">
      <div class="flex items-center justify-between text-xs">
        <span class="text-slate-500 font-medium">Tingkat Okupansi Ruangan</span>
        <span class="text-[#0B1E48] font-bold">{{ $totalHadir }} / {{ $kegiatan->kuota_peserta ?? 200 }} Kursi ({{ $okupansiPersen }}%)</span>
      </div>
      <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden flex">
        <div class="bg-emerald-600 h-2" style="width: {{ $okupansiPersen }}%;"></div>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 2. TIGA STAT CARD (TEPAT WAKTU, TERLAMBAT, BELUM HADIR) -->
  <!-- ======================================================== -->
  <section class="grid grid-cols-3 gap-2.5">
    <div class="bg-white rounded-2xl p-3 shadow-sm border border-slate-100 flex flex-col items-center text-center space-y-1">
      <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
      </div>
      <div class="text-xl font-black text-[#0B1E48]">{{ $tepatWaktu }}</div>
      <div class="text-[10px] font-semibold text-slate-500">Tepat Waktu</div>
    </div>

    <div class="bg-white rounded-2xl p-3 shadow-sm border border-slate-100 flex flex-col items-center text-center space-y-1">
      <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
        </svg>
      </div>
      <div class="text-xl font-black text-[#0B1E48]">{{ $terlambat }}</div>
      <div class="text-[10px] font-semibold text-slate-500">Terlambat</div>
    </div>

    <div class="bg-white rounded-2xl p-3 shadow-sm border border-slate-100 flex flex-col items-center text-center space-y-1">
      <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-500 flex items-center justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
        </svg>
      </div>
      <div class="text-xl font-black text-[#0B1E48]">{{ $belumHadir }}</div>
      <div class="text-[10px] font-semibold text-slate-500">Belum Hadir</div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 3. TOMBOL EKSPOR KE EXCEL (UTAMA) & INPUT MANUAL        -->
  <!-- ======================================================== -->
  <section class="space-y-2">
    <a 
      href="{{ route('presensi.export', $kegiatan->id_kegiatan) }}"
      class="w-full flex items-center justify-center gap-2 py-3.5 rounded-2xl bg-[#6EE7B7] hover:bg-[#5cd4a6] active:scale-[0.98] text-[#0B1E48] text-xs font-extrabold shadow-sm shadow-emerald-500/20 transition duration-150"
    >
      <svg class="w-4 h-4 text-[#0B1E48]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
      </svg>
      <span>Export ke Excel</span>
    </a>

    <!-- Tombol Toggle Form Input Manual Panitia -->
    <button 
      type="button"
      id="btnToggleManual"
      class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-[#2563EB] text-xs font-bold border border-blue-200/80 shadow-sm transition"
    >
      <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
      </svg>
      <span id="btnToggleManualText">+ Input Presensi Manual (Panitia)</span>
    </button>

    <!-- Kartu Form Input Presensi Manual (Bisa Di-toggle) -->
    <div id="cardManualInput" class="hidden bg-white rounded-2xl p-4 shadow-sm border border-blue-100 space-y-3 animate-fade-in">
      <div class="flex items-center justify-between pb-1 border-b border-slate-100">
        <div class="flex items-center gap-1.5 text-xs font-bold text-[#0B1E48]">
          <span class="w-2 h-2 rounded-full bg-blue-600"></span>
          Input Presensi Manual Mahasiswa
        </div>
        <span class="text-[10px] text-slate-400">Verifikasi Panitia</span>
      </div>

      <form action="{{ route('presensi.store') }}" method="POST" class="space-y-2.5">
        @csrf
        <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">

        <div class="space-y-1">
          <label class="block text-[11px] font-bold text-slate-600">NIM Mahasiswa <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nim" 
            required 
            placeholder="Contoh: 2110511042"
            value="{{ old('nim') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200/90 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30"
          />
        </div>

        <div class="space-y-1">
          <label class="block text-[11px] font-bold text-slate-600">Nama Mahasiswa <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nama" 
            required 
            placeholder="Contoh: Zidan"
            value="{{ old('nama') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200/90 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30"
          />
        </div>

        <button 
          type="submit" 
          class="w-full py-2.5 rounded-xl bg-[#0B1E48] hover:bg-[#132d69] text-white text-xs font-bold flex items-center justify-center gap-1.5 shadow-sm transition"
        >
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          Simpan Presensi Manual
        </button>
      </form>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 4. SEARCH & FILTER BAR                                  -->
  <!-- ======================================================== -->
  <form method="GET" action="{{ route('rekap.index', $kegiatan->id_kegiatan ?? '') }}" id="formSearch" class="flex items-center gap-2">
    <div class="relative flex-1">
      <input 
        type="text" 
        name="q"
        id="searchInput"
        value="{{ request('q') ?? request('search') }}"
        placeholder="Cari NIM atau Nama Mahasiswa..." 
        autocomplete="off"
        class="w-full bg-white border border-slate-200/90 rounded-xl pl-9 pr-3 py-2.5 text-xs font-medium text-[#0B1E48] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 shadow-sm"
      />
      <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
        </svg>
      </span>
    </div>

    <select 
      name="status" 
      id="statusFilter"
      onchange="this.form.submit()"
      class="px-3 py-2.5 rounded-xl bg-[#EEF2FF] text-[#2563EB] text-xs font-bold shrink-0 border border-blue-200/60 shadow-sm hover:bg-blue-100 transition appearance-none cursor-pointer"
    >
      <option value="">Semua Status</option>
      <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
      <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
    </select>
  </form>

  <!-- ======================================================== -->
  <!-- 5. SECTION DAFTAR KEHADIRAN (DINAMIS DARI DB)           -->
  <!-- ======================================================== -->
  <section class="space-y-2.5">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <h3 class="text-sm font-bold text-[#0B1E48]">Daftar Kehadiran</h3>
        <span id="counterBadge" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#EEF2FF] text-[#2563EB]">
          {{ $attendees->count() }} Ditampilkan
        </span>
      </div>
      <div class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-600">
        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
        <span>Realtime Sync</span>
      </div>
    </div>

    <div id="attendeesListContainer" class="bg-white rounded-2xl shadow-sm border border-slate-100 divide-y divide-slate-100 overflow-hidden">
      @forelse($attendees as $att)
        @php
          $namaMhs = $att->mahasiswa->nama_lengkap ?? 'Peserta ' . $att->nim;
          $inisial = strtoupper(substr($namaMhs, 0, 2));
          $isHadir = $att->status === 'hadir';
        @endphp
        <div class="attendee-row flex items-center justify-between p-3 hover:bg-slate-50 transition" 
             data-nim="{{ strtolower($att->nim) }}" 
             data-nama="{{ strtolower($namaMhs) }}"
             data-status="{{ $att->status }}">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full {{ $isHadir ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }} font-bold text-xs flex items-center justify-center shrink-0">
              {{ $inisial }}
            </div>
            <div>
              <h4 class="text-xs font-bold text-[#0B1E48]">{{ $namaMhs }}</h4>
              <p class="text-[11px] text-slate-400 flex items-center gap-1">
                <span class="font-mono text-slate-600">{{ $att->nim }}</span>
                <span>•</span>
                <span class="flex items-center gap-0.5">
                  <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                  {{ \Carbon\Carbon::parse($att->waktu_hadir)->format('H:i') }} WIB
                </span>
              </p>
            </div>
          </div>

          @if($isHadir)
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#D1FAE5] text-[#059669]">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
              Hadir
            </span>
          @else
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EEF2FF] text-[#4F46E5]">
              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
              </svg>
              Terlambat
            </span>
          @endif
        </div>
      @empty
        <div id="emptyState" class="text-center py-6 text-xs text-slate-400">
          Tidak ada data kehadiran yang cocok dengan pencarian.
        </div>
      @endforelse

      <div id="clientSearchEmptyState" class="hidden text-center py-6 text-xs text-slate-400">
        Tidak ada data kehadiran yang cocok dengan pencarian nama atau NIM tersebut.
      </div>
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
            btnToggleText.textContent = '✕ Tutup Form Input Manual';
            btnToggleManual.classList.add('bg-slate-100');
          } else {
            cardManualInput.classList.add('hidden');
            btnToggleText.textContent = '+ Input Presensi Manual (Panitia)';
            btnToggleManual.classList.remove('bg-slate-100');
          }
        });
      }

      // 2. Logika Pencarian Realtime (Search Bar OR: NIM || Nama)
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

            // Evaluasi logika OR: Cocok dengan NIM ATAU cocok dengan Nama
            if (!keyword || nim.includes(keyword) || nama.includes(keyword)) {
              row.style.display = '';
              visibleCount++;
            } else {
              row.style.display = 'none';
            }
          });

          if (counterBadge) {
            counterBadge.textContent = visibleCount + ' Ditampilkan';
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
