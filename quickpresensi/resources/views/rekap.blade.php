@extends('layouts.admin')

@section('title', 'KuickPresensi - Rekap Kehadiran: ' . ($kegiatan->nama_kegiatan ?? 'Kegiatan'))
@section('page-title', 'Laporan Rekap Presensi')

@section('content')
  <div class="space-y-6">

    @if(session('presensi_sukses'))
      <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm font-semibold p-4 rounded-2xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <div>
          <span>{{ session('presensi_sukses.message') }}</span>
          @if(!empty(session('presensi_sukses.nama')))
            <span class="font-bold text-white">— {{ session('presensi_sukses.nama') }} ({{ session('presensi_sukses.nim') }})</span>
          @endif
        </div>
      </div>
    @endif

    @if(session('presensi_gagal'))
      <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm font-semibold p-4 rounded-2xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span>{{ session('presensi_gagal') }}</span>
      </div>
    @endif

    <div class="bg-gradient-to-br from-slate-900 via-[#07132e] to-slate-950 border border-cyan-500/20 rounded-2xl p-4 sm:p-6 lg:p-8 text-white shadow-xl relative overflow-hidden">
      <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="relative z-10 space-y-5 sm:space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
          
          <div class="flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center shrink-0 shadow-[0_0_20px_rgba(34,211,238,0.2)]">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
              </svg>
            </div>
            
            <div class="space-y-1.5">
              <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-slate-800 text-slate-400 border border-slate-700' }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'bg-emerald-400 animate-pulse' : 'bg-slate-400' }}"></span>
                  {{ $kegiatan && $kegiatan->status_kegiatan === 'aktif' ? 'Sesi Aktif Berlangsung' : 'Sesi Telah Selesai' }}
                </span>
                <span class="text-xs text-slate-400 font-mono">ID: #{{ $kegiatan->id_kegiatan ?? '-' }}</span>
              </div>
              <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan yang dipilih' }}
              </h2>
              <div class="flex flex-wrap items-center gap-4 text-xs text-slate-300 pt-1">
                <span class="flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  </svg>
                  <span>{{ $kegiatan->lokasi_nama ?? 'Lokasi Kegiatan' }}</span>
                </span>
                <span class="flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <span>{{ $kegiatan && $kegiatan->tanggal_kegiatan ? \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->isoFormat('dddd, D MMMM Y') : 'Hari ini' }}</span>
                </span>
                <span class="flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                  </svg>
                  <span>{{ substr($kegiatan->waktu_mulai ?? '08:00', 0, 5) }} - {{ substr($kegiatan->waktu_selesai ?? '12:00', 0, 5) }} WIB</span>
                </span>
              </div>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-3 shrink-0">
            @if($kegiatan)
              <a 
                href="{{ route('layar-qr', $kegiatan->id_kegiatan) }}" 
                target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-bold transition shadow-sm"
              >
                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>Layar QR</span>
              </a>

              <button 
                type="button"
                id="btnToggleManual"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-cyan-500/10 hover:bg-cyan-500/20 text-cyan-400 text-xs font-bold border border-cyan-500/30 transition cursor-pointer"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                <span id="btnToggleManualText">+ Input Manual</span>
              </button>

              <a 
                href="{{ route('presensi.export', $kegiatan->id_kegiatan) }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 active:scale-95 text-slate-950 text-xs font-extrabold shadow-[0_0_20px_rgba(16,185,129,0.3)] transition"
              >
                <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Excel</span>
              </a>
            @endif
          </div>

        </div>

        <div class="space-y-2 pt-4 border-t border-slate-800">
          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-400 font-medium flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
              <span>Tingkat Okupansi Kuota Ruangan</span>
            </span>
            <span class="text-white font-bold">{{ $totalHadir }} / {{ $kegiatan->kuota_peserta ?? 200 }} Peserta ({{ $okupansiPersen }}%)</span>
          </div>
          <div class="w-full bg-slate-800/80 rounded-full h-2.5 overflow-hidden flex border border-slate-700/60">
            <div class="bg-gradient-to-r from-cyan-400 via-blue-500 to-emerald-400 h-2.5 rounded-full transition-all duration-500 shadow-[0_0_10px_rgba(34,211,238,0.5)]" style="width: {{ min(100, $okupansiPersen) }}%;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
      
      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Hadir</span>
          <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $totalHadir }}</div>
          <span class="text-xs font-bold text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded-full">
            {{ $okupansiPersen }}% Kuota
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Total peserta presensi tercatat</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tepat Waktu</span>
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-emerald-600 tracking-tight">{{ $tepatWaktu }}</div>
          <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
            On-time
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Sesuai batas toleransi acara</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Terlambat</span>
          <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-indigo-600 tracking-tight">{{ $terlambat }}</div>
          <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">
            Melebihi Waktu
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Presensi di luar batas waktu</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sisa Kuota</span>
          <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center border border-rose-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $belumHadir }}</div>
          <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2.5 py-0.5 rounded-full">
            Tersedia
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Kapasitas kursi tersisa</p>
      </div>

    </div>

    <div id="cardManualInput" class="hidden bg-white rounded-2xl p-6 shadow-sm border border-cyan-200 space-y-4">
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
          </div>
          <div>
            <h4 class="text-sm font-bold text-slate-900">Input Presensi Manual Peserta</h4>
            <p class="text-[11px] text-slate-400">Verifikasi kehadiran peserta secara manual oleh panitia acara</p>
          </div>
        </div>
        <button 
          type="button" 
          onclick="document.getElementById('cardManualInput').classList.add('hidden'); document.getElementById('btnToggleManualText').textContent = '+ Input Manual';"
          class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form action="{{ route('presensi.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
        @csrf
        <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">

        <div class="sm:col-span-5 space-y-1.5">
          <label class="block text-xs font-bold text-slate-700">NIM / Nomor Identitas Peserta <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nim" 
            required 
            placeholder="Contoh: 2110511042"
            value="{{ old('nim') }}"
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
        </div>

        <div class="sm:col-span-5 space-y-1.5">
          <label class="block text-xs font-bold text-slate-700">Nama Lengkap Peserta <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nama" 
            required 
            placeholder="Contoh: Muhammad Zidan Al-Fatih"
            value="{{ old('nama') }}"
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
        </div>

        <div class="sm:col-span-2">
          <button 
            type="submit" 
            class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold flex items-center justify-center gap-2 shadow-sm transition active:scale-95 cursor-pointer"
          >
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>Simpan</span>
          </button>
        </div>
      </form>
    </div>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
      
      <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <div class="flex items-center gap-3">
            <h3 class="text-base font-bold text-slate-900 tracking-tight">Log Kehadiran Peserta</h3>
            <span id="counterBadge" class="px-3 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-700 border border-cyan-200">
              {{ $attendees->count() }} Data Tercatat
            </span>
          </div>
          <p class="text-xs text-slate-400 mt-1">Daftar riwayat peserta yang telah memindai QR code kegiatan ini</p>
        </div>

        <form method="GET" action="{{ route('rekap.index', $kegiatan->id_kegiatan ?? '') }}" id="formSearch" class="flex items-center gap-3">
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

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
              <th class="py-3.5 px-6">Peserta</th>
              <th class="py-3.5 px-6">NIM</th>
              <th class="py-3.5 px-6">Waktu Presensi</th>
              <th class="py-3.5 px-6">Status Kehadiran</th>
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
                
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl {{ $isHadir ? 'bg-cyan-100 text-cyan-800' : 'bg-indigo-100 text-indigo-800' }} font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
                      {{ $inisial }}
                    </div>
                    <div>
                      <div class="font-bold text-slate-900">{{ $namaMhs }}</div>
                      <div class="text-[11px] text-slate-400">{{ $att->mahasiswa->program_studi ?? 'Peserta' }}</div>
                    </div>
                  </div>
                </td>

                <td class="py-4 px-6 font-mono text-slate-700 font-semibold">
                  {{ $att->nim }}
                </td>

                <td class="py-4 px-6 text-slate-600">
                  <span class="inline-flex items-center gap-1.5 font-medium">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                      <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                    </svg>
                    {{ \Carbon\Carbon::parse($att->waktu_hadir)->format('H:i:s') }} WIB
                  </span>
                </td>

                <td class="py-4 px-6">
                  @if($isHadir)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                      </svg>
                      Tepat Waktu
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                      <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                      </svg>
                      Terlambat
                    </span>
                  @endif
                </td>

                <td class="py-4 px-6 text-right">
                  <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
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
                  <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                  </svg>
                  <p class="font-semibold text-slate-600">Belum ada data kehadiran yang tercatat untuk kegiatan ini.</p>
                  <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Layar QR" untuk menampilkan barcode presensi atau "+ Input Manual" untuk input langsung.</p>
                </td>
              </tr>
            @endforelse

            <tr id="clientSearchEmptyState" class="hidden">
              <td colspan="5" class="text-center py-12 text-slate-400">
                Tidak ada data peserta yang cocok dengan kata kunci pencarian Anda.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </section>

  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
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
