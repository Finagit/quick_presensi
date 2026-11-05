@extends('layouts.admin')

@section('title', 'Manajemen Kegiatan - KuickPresensi')
@section('page-title', 'Manajemen Kegiatan')

@section('styles')
  <!-- Leaflet CSS untuk Peta Interaktif -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
  <style>
    .leaflet-container {
      font-family: inherit;
      z-index: 10 !important;
    }
  </style>
@endsection

@section('content')

  <!-- Banner Hero Manajemen Kegiatan -->
  <div class="bg-slate-900 rounded-2xl p-4 sm:p-6 lg:p-8 text-white shadow-lg">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 sm:gap-6">
      <div class="space-y-2 max-w-2xl">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-800 border border-slate-700 text-cyan-400 text-xs font-semibold">
          <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
          <span>Panel Administrator</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
          Manajemen Kegiatan
        </h2>
        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
          Kelola seluruh kegiatan, pantau kehadiran secara real-time dengan QR Code dinamis dan geofencing radius akurat.
        </p>
      </div>

      <div class="grid grid-cols-3 gap-2 sm:gap-3 w-full sm:w-auto">
        <div class="bg-slate-800/80 rounded-xl p-2.5 sm:p-3.5 border border-slate-700 text-center min-w-0 flex-1">
          <div class="text-[11px] sm:text-xs text-emerald-400 font-semibold mb-0.5 truncate">Aktif</div>
          <div class="text-xl sm:text-2xl font-black text-white">{{ $totalAktif ?? 0 }}</div>
          <div class="text-[10px] text-slate-400 truncate">Sesi</div>
        </div>
        <div class="bg-slate-800/80 rounded-xl p-2.5 sm:p-3.5 border border-slate-700 text-center min-w-0 flex-1">
          <div class="text-[11px] sm:text-xs text-cyan-400 font-semibold mb-0.5 truncate">Peserta</div>
          <div class="text-xl sm:text-2xl font-black text-white">{{ $totalPeserta ?? 0 }}</div>
          <div class="text-[10px] text-slate-400 truncate">Total Hadir</div>
        </div>
        <div class="bg-slate-800/80 rounded-xl p-2.5 sm:p-3.5 border border-slate-700 text-center min-w-0 flex-1">
          <div class="text-[11px] sm:text-xs text-purple-400 font-semibold mb-0.5 truncate">Selesai</div>
          <div class="text-xl sm:text-2xl font-black text-white">{{ $totalSelesai ?? 0 }}</div>
          <div class="text-[10px] text-slate-400 truncate">Kegiatan</div>
        </div>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold p-4 rounded-xl flex items-center gap-3 shadow-sm">
      <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
      </svg>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold p-4 rounded-xl space-y-1 shadow-sm">
      <div class="flex items-center gap-2 font-bold text-rose-900">
        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span>Terjadi kesalahan saat memproses data:</span>
      </div>
      <ul class="list-disc list-inside pl-4 space-y-0.5">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Header Section & Tombol Buat Kegiatan -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pt-1">
    <div>
      <h3 class="text-lg font-bold text-slate-900 tracking-tight">Daftar Kegiatan</h3>
      <p class="text-xs text-slate-500">Menampilkan {{ $kegiatans->count() }} kegiatan terdaftar</p>
    </div>

    <button 
      type="button"
      onclick="openCreateModal()"
      class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 active:scale-95 text-slate-950 font-bold text-xs shadow-md shadow-cyan-500/20 transition cursor-pointer"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      <span>Tambah Kegiatan Baru</span>
    </button>
  </div>

  <!-- Grid Kartu Kegiatan -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($kegiatans as $k)
      @php
        $hadirCount = $k->presensi_count ?? $k->presensi()->count();
        $persen = $k->kuota_peserta > 0 ? round(($hadirCount / $k->kuota_peserta) * 100) : 0;
        $isAktif = $k->status_kegiatan === 'aktif';
        $hasCoords = !empty($k->latitude) && !empty($k->longitude);
        $mapsUrl = $hasCoords 
          ? "https://www.google.com/maps?q={$k->latitude},{$k->longitude}" 
          : "https://www.google.com/maps/search/?api=1&query=" . urlencode($k->lokasi_nama ?? 'Indonesia');
      @endphp
      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md hover:border-slate-300 transition-all flex flex-col justify-between space-y-4">
        
        <div class="space-y-3">
          <div class="flex items-center justify-between">
            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $isAktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
              ● {{ $k->kategori ?? 'Umum' }}
            </span>
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $isAktif ? 'text-emerald-600' : 'text-slate-400' }}">
              <span class="w-2 h-2 rounded-full {{ $isAktif ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></span>
              {{ $isAktif ? 'Sesi Aktif' : ($k->status_kegiatan === 'dibatalkan' ? 'Dibatalkan' : 'Selesai') }}
            </span>
          </div>

          <div>
            <h4 class="text-lg font-bold text-slate-800 capitalize leading-snug line-clamp-2">
              {{ $k->nama_kegiatan }}
            </h4>

            @if(isset($isSuperAdmin) && $isSuperAdmin)
              <div class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-indigo-50 border border-indigo-200/80 text-indigo-700 text-[11px] font-semibold">
                <svg class="w-3 h-3 text-indigo-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span>Penyelenggara: <strong>{{ $k->panitia->name ?? 'Admin' }}</strong> ({{ $k->panitia->instansi ?? 'Instansi Umum' }})</span>
              </div>
            @endif

            <div class="mt-3 space-y-2 text-sm text-slate-500">
              <!-- Lokasi dengan Tombol Buka di Google Maps -->
              <div class="flex items-center justify-between gap-2 bg-slate-50/80 p-2 rounded-xl border border-slate-100">
                <div class="flex items-center gap-2 min-w-0">
                  <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <span class="text-xs font-medium text-slate-700 truncate" title="{{ $k->lokasi_nama }}">
                    {{ $k->lokasi_nama ?? 'Lokasi belum diatur' }}
                  </span>
                </div>

                <a 
                  href="{{ $mapsUrl }}" 
                  target="_blank" 
                  rel="noopener noreferrer"
                  class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $hasCoords ? 'bg-cyan-500/10 text-cyan-700 hover:bg-cyan-500/20 border border-cyan-500/30' : 'bg-slate-200/70 text-slate-600 hover:bg-slate-300/70' }} transition shrink-0"
                  title="Buka lokasi ini di Google Maps"
                >
                  <svg class="w-3 h-3 {{ $hasCoords ? 'text-cyan-600' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                  </svg>
                  <span>{{ $hasCoords ? 'Google Maps' : 'Cari Maps' }}</span>
                </a>
              </div>

              @if(!empty($k->tanggal_kegiatan))
                <p class="flex items-center gap-2 text-xs">
                  <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                  </svg>
                  <span>{{ \Carbon\Carbon::parse($k->tanggal_kegiatan)->isoFormat('dddd, D MMMM Y') }}</span>
                </p>
              @endif

              @if(!empty($k->waktu_mulai))
                <p class="flex items-center gap-2 text-xs">
                  <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                  </svg>
                  <span>{{ substr($k->waktu_mulai, 0, 5) }} - {{ substr($k->waktu_selesai ?? 'Selesai', 0, 5) }} WIB</span>
                </p>
              @endif
            </div>
          </div>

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

        <!-- Tombol Aksi: Edit, Layar QR, Rekap Data, Hapus (Multi-Tenancy) -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5 sm:gap-2 pt-2 border-t border-slate-100">
          <button 
            type="button" 
            onclick='openEditModal(@json($k))'
            class="min-h-[38px] flex items-center justify-center gap-1 sm:gap-1.5 py-2 px-1.5 sm:px-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-[11px] sm:text-xs font-semibold border border-slate-200/80 transition cursor-pointer"
            title="Edit Detail Kegiatan & Titik Lokasi"
          >
            <svg class="w-3.5 h-3.5 text-slate-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <span class="truncate">Edit</span>
          </button>

          <a 
            href="{{ route('layar-qr', $k->id_kegiatan) }}" 
            target="_blank"
            class="min-h-[38px] flex items-center justify-center gap-1 sm:gap-1.5 py-2 px-1.5 sm:px-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-[11px] sm:text-xs font-semibold shadow-sm transition"
            title="Tampilkan Layar QR Proyektor"
          >
            <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span class="truncate">Layar QR</span>
          </a>

          <a 
            href="{{ route('rekap.index', $k->id_kegiatan) }}" 
            class="min-h-[38px] flex items-center justify-center gap-1 sm:gap-1.5 py-2 px-1.5 sm:px-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] sm:text-xs font-semibold border border-blue-200 transition"
            title="Buka Laporan Rekap Presensi"
          >
            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/>
            </svg>
            <span class="truncate">Rekap</span>
          </a>

          <button 
            type="button" 
            onclick="confirmDeleteKegiatan('{{ route('kegiatan.destroy', $k->id_kegiatan) }}', '{{ addslashes($k->nama_kegiatan) }}')"
            class="min-h-[38px] flex items-center justify-center gap-1 sm:gap-1.5 py-2 px-1.5 sm:px-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] sm:text-xs font-semibold border border-rose-200 transition cursor-pointer"
            title="Hapus Kegiatan"
          >
            <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            <span class="truncate">Hapus</span>
          </button>
        </div>

      </div>
    @empty
      <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-dashed border-slate-300 p-8 space-y-3">
        <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
        <h4 class="text-base font-bold text-slate-700">Belum Ada Kegiatan Terdaftar</h4>
        <p class="text-xs text-slate-400 max-w-sm mx-auto">Klik tombol "Tambah Kegiatan Baru" untuk mulai membuat sesi presensi QR dinamis.</p>
      </div>
    @endforelse
  </div>

  <!-- ======================================================== -->
  <!-- MODAL: BUAT KEGIATAN BARU                                -->
  <!-- ======================================================== -->
  <div id="modalBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4 transition-opacity hidden">
    <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl p-4 sm:p-6 lg:p-8 space-y-4 sm:space-y-5 max-h-[88vh] overflow-y-auto border border-slate-100">
      
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900">Buat Kegiatan Baru</h3>
            <p class="text-xs text-slate-400">Atur parameter kegiatan dan sesi presensi digital</p>
          </div>
        </div>
        <button type="button" onclick="closeCreateModal()" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Penyelenggara Otomatis (Multi-Tenancy) -->
        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3 flex items-center justify-between text-xs">
          <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-cyan-500"></span>
            <span class="text-slate-500 font-medium">Penyelenggara:</span>
            <span class="text-slate-800 font-bold">{{ auth()->user()->name }}</span>
          </div>
          <span class="px-2 py-0.5 rounded-md bg-cyan-100 text-cyan-800 font-semibold text-[11px]">{{ auth()->user()->instansi ?? 'Administrator' }}</span>
        </div>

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
            <div class="flex items-center justify-between">
              <label class="text-xs font-bold text-slate-700">Tanggal Acara <span class="text-rose-500">*</span></label>
              <span class="text-[10px] text-cyan-700 font-bold bg-cyan-50 px-2 py-0.5 rounded-md border border-cyan-200">DD-MM-YYYY</span>
            </div>
            <div class="relative flex items-center">
              <input 
                type="text" 
                name="tanggal_kegiatan"
                id="tambahTanggalKegiatan"
                required
                placeholder="Pilih Tanggal (DD-MM-YYYY)"
                value="{{ date('Y-m-d') }}"
                class="datepicker-id w-full bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition cursor-pointer"
              />
              <button 
                type="button" 
                onclick="openDatePicker('tambahTanggalKegiatan')"
                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 text-slate-400 hover:text-cyan-600 transition p-1.5 rounded-lg focus:outline-none cursor-pointer"
                title="Buka Kalender"
                aria-label="Pilih Tanggal"
              >
                <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </button>
            </div>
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

        <!-- ================= LOKASI & RUANGAN DENGAN PETA + GPS ================= -->
        <div class="space-y-2 p-3 sm:p-3.5 rounded-xl bg-slate-50 border border-slate-200/90">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
              <label class="text-xs font-bold text-slate-800">
                Lokasi / Ruangan <span class="text-slate-400 font-normal">(Alamat Fisik)</span>
              </label>
              <p class="text-[11px] text-slate-500">Ketik alamat manual, atau gunakan tombol di bawah untuk titik GPS presisi.</p>
            </div>

            <!-- Tombol Pilih di Peta & Gunakan Lokasi Saya -->
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
              <button 
                type="button" 
                onclick="toggleMap('create')" 
                id="btnToggleMapCreate"
                class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-700 border border-cyan-200 text-[11px] font-bold transition cursor-pointer"
                title="Tampilkan peta interaktif untuk memilih titik"
              >
                <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <span id="btnMapTextCreate">Pilih di Peta</span>
              </button>

              <button 
                type="button" 
                onclick="getCurrentLocation('create')" 
                id="btnGpsCreate"
                class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition cursor-pointer"
                title="Gunakan posisi GPS browser saat ini"
              >
                <svg id="gpsSpinnerCreate" class="w-3.5 h-3.5 text-emerald-600 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <svg id="gpsIconCreate" class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Gunakan Lokasi Saya</span>
              </button>
            </div>
          </div>

          <!-- Input Teks Alamat Manual (Dipertahankan) -->
          <input 
            type="text" 
            name="lokasi_nama"
            id="lokasiNamaCreate"
            value="Auditorium Gd. Rektorat Lt. 3"
            placeholder="Contoh: Gedung Rektorat Lt. 3, Jl. Merdeka No. 12"
            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />

          <!-- Hidden Input untuk Latitude dan Longitude -->
          <input type="hidden" name="latitude" id="latCreate" value="">
          <input type="hidden" name="longitude" id="lngCreate" value="">

          <!-- Banner Informasi Jika GPS Ditolak / Gagal (Input Manual Tetap Berfungsi) -->
          <div id="gpsAlertCreate" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-medium items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span id="gpsAlertMsgCreate">Akses GPS tidak diizinkan browser. Alamat manual Anda tetap tersimpan dan Anda dapat memilih titik secara manual di peta.</span>
          </div>

          <!-- Indikator Koordinat Terpilih & Tombol Cek Google Maps -->
          <div id="coordBoxCreate" class="hidden p-2.5 rounded-xl bg-white border border-cyan-500/30 flex items-center justify-between text-xs shadow-sm">
            <div class="flex items-center gap-2 truncate">
              <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0 animate-pulse"></span>
              <span class="text-slate-500 text-[11px]">Koordinat:</span>
              <span id="coordBadgeCreate" class="font-mono text-[11px] font-bold text-slate-800 truncate">-</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <a 
                id="previewGmapsCreate" 
                href="#" 
                target="_blank" 
                class="text-[11px] text-cyan-600 hover:text-cyan-800 font-semibold underline flex items-center gap-1"
                title="Buka titik koordinat di Google Maps"
              >
                <span>Cek di Google Maps</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
              </a>
              <button 
                type="button" 
                onclick="clearLocation('create')" 
                class="text-rose-500 hover:text-rose-700 text-[11px] font-bold"
                title="Hapus koordinat"
              >
                Hapus Titik
              </button>
            </div>
          </div>

          <!-- Peta Interaktif Leaflet (Collapsible) -->
          <div id="mapWrapperCreate" class="hidden border border-cyan-500/30 rounded-xl overflow-hidden shadow-sm relative transition-all">
            <div class="bg-slate-900 text-slate-200 px-3 py-1.5 text-[11px] flex items-center justify-between">
              <span class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                <span class="font-bold text-white">Peta Interaktif</span> — Geser peta & klik untuk letakkan pin lokasi
              </span>
              <button type="button" onclick="toggleMap('create')" class="text-slate-400 hover:text-white font-bold">✕ Sembunyikan</button>
            </div>
            <div id="mapCreate" style="height: 220px; width: 100%;"></div>
          </div>
        </div>

        <div class="space-y-1.5">
          <label class="text-xs font-bold text-slate-700">Target Kuota Peserta <span class="text-rose-500">*</span></label>
          <input 
            type="number" 
            name="kuota_peserta"
            value="200"
            min="1"
            required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
        </div>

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

        <div class="pt-2 flex justify-end gap-3">
          <button 
            type="button" 
            onclick="closeCreateModal()"
            class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition"
          >
            Batal
          </button>
          <button 
            type="submit" 
            class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-md transition"
          >
            Simpan & Terbitkan Kegiatan
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- ======================================================== -->
  <!-- MODAL: EDIT KEGIATAN & PERBARUI LOKASI                   -->
  <!-- ======================================================== -->
  <div id="modalEditBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-3 sm:p-4 transition-opacity hidden">
    <div class="w-full max-w-xl bg-white rounded-2xl shadow-2xl p-4 sm:p-6 lg:p-8 space-y-4 sm:space-y-5 max-h-[88vh] overflow-y-auto border border-slate-100">
      
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
          </div>
          <div>
            <h3 class="text-lg font-bold text-slate-900">Edit Kegiatan</h3>
            <p class="text-xs text-slate-400">Perbarui informasi acara, jadwal, dan koordinat lokasi</p>
          </div>
        </div>
        <button type="button" onclick="closeEditModal()" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form id="formEditKegiatan" method="POST" action="" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="space-y-1.5">
          <label class="text-xs font-bold text-slate-700">Nama Kegiatan <span class="text-rose-500">*</span></label>
          <input 
            type="text" 
            name="nama_kegiatan"
            id="editNamaKegiatan"
            required
            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Kategori / Divisi</label>
            <input 
              type="text" 
              name="kategori"
              id="editKategori"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <div class="flex items-center justify-between">
              <label class="text-xs font-bold text-slate-700">Tanggal Acara <span class="text-rose-500">*</span></label>
              <span class="text-[10px] text-cyan-700 font-bold bg-cyan-50 px-2 py-0.5 rounded-md border border-cyan-200">DD-MM-YYYY</span>
            </div>
            <div class="relative flex items-center">
              <input 
                type="text" 
                name="tanggal_kegiatan"
                id="editTanggalKegiatan"
                required
                placeholder="Pilih Tanggal (DD-MM-YYYY)"
                class="datepicker-id w-full bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition cursor-pointer"
              />
              <button 
                type="button" 
                onclick="openDatePicker('editTanggalKegiatan')"
                class="absolute right-3 top-1/2 -translate-y-1/2 z-10 text-slate-400 hover:text-cyan-600 transition p-1.5 rounded-lg focus:outline-none cursor-pointer"
                title="Buka Kalender"
                aria-label="Pilih Tanggal"
              >
                <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Waktu Mulai <span class="text-rose-500">*</span></label>
            <input 
              type="time" 
              name="waktu_mulai"
              id="editWaktuMulai"
              required
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Waktu Selesai <span class="text-rose-500">*</span></label>
            <input 
              type="time" 
              name="waktu_selesai"
              id="editWaktuSelesai"
              required
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>
        </div>

        <!-- ================= LOKASI & RUANGAN EDIT DENGAN PETA + GPS ================= -->
        <div class="space-y-2 p-3 sm:p-3.5 rounded-xl bg-slate-50 border border-slate-200/90">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
              <label class="text-xs font-bold text-slate-800">
                Lokasi / Ruangan <span class="text-slate-400 font-normal">(Alamat Fisik)</span>
              </label>
              <p class="text-[11px] text-slate-500">Perbarui alamat teks atau tentukan titik koordinat presisi.</p>
            </div>

            <!-- Tombol Pilih di Peta & Gunakan Lokasi Saya -->
            <div class="flex flex-wrap items-center gap-1.5 shrink-0">
              <button 
                type="button" 
                onclick="toggleMap('edit')" 
                id="btnToggleMapEdit"
                class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 text-cyan-700 border border-cyan-200 text-[11px] font-bold transition cursor-pointer"
                title="Tampilkan peta interaktif untuk memilih titik"
              >
                <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                <span id="btnMapTextEdit">Pilih di Peta</span>
              </button>

              <button 
                type="button" 
                onclick="getCurrentLocation('edit')" 
                id="btnGpsEdit"
                class="min-h-[36px] inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold transition cursor-pointer"
                title="Gunakan posisi GPS browser saat ini"
              >
                <svg id="gpsSpinnerEdit" class="w-3.5 h-3.5 text-emerald-600 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <svg id="gpsIconEdit" class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Gunakan Lokasi Saya</span>
              </button>
            </div>
          </div>

          <!-- Input Teks Alamat Manual (Dipertahankan) -->
          <input 
            type="text" 
            name="lokasi_nama"
            id="lokasiNamaEdit"
            placeholder="Contoh: Gedung Rektorat Lt. 3, Jl. Merdeka No. 12"
            class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
          />

          <!-- Hidden Input untuk Latitude dan Longitude -->
          <input type="hidden" name="latitude" id="latEdit" value="">
          <input type="hidden" name="longitude" id="lngEdit" value="">

          <!-- Banner Informasi Jika GPS Ditolak / Gagal -->
          <div id="gpsAlertEdit" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-medium items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span id="gpsAlertMsgEdit">Akses GPS tidak diizinkan browser. Alamat manual Anda tetap tersimpan dan Anda dapat memilih titik secara manual di peta.</span>
          </div>

          <!-- Indikator Koordinat Terpilih & Tombol Cek Google Maps -->
          <div id="coordBoxEdit" class="hidden p-2.5 rounded-xl bg-white border border-cyan-500/30 flex items-center justify-between text-xs shadow-sm">
            <div class="flex items-center gap-2 truncate">
              <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0 animate-pulse"></span>
              <span class="text-slate-500 text-[11px]">Koordinat:</span>
              <span id="coordBadgeEdit" class="font-mono text-[11px] font-bold text-slate-800 truncate">-</span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
              <a 
                id="previewGmapsEdit" 
                href="#" 
                target="_blank" 
                class="text-[11px] text-cyan-600 hover:text-cyan-800 font-semibold underline flex items-center gap-1"
                title="Buka titik koordinat di Google Maps"
              >
                <span>Cek di Google Maps</span>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
              </a>
              <button 
                type="button" 
                onclick="clearLocation('edit')" 
                class="text-rose-500 hover:text-rose-700 text-[11px] font-bold"
                title="Hapus koordinat"
              >
                Hapus Titik
              </button>
            </div>
          </div>

          <!-- Peta Interaktif Leaflet Edit (Collapsible) -->
          <div id="mapWrapperEdit" class="hidden border border-cyan-500/30 rounded-xl overflow-hidden shadow-sm relative transition-all">
            <div class="bg-slate-900 text-slate-200 px-3 py-1.5 text-[11px] flex items-center justify-between">
              <span class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                <span class="font-bold text-white">Peta Interaktif</span> — Geser peta & klik untuk letakkan pin lokasi
              </span>
              <button type="button" onclick="toggleMap('edit')" class="text-slate-400 hover:text-white font-bold">✕ Sembunyikan</button>
            </div>
            <div id="mapEdit" style="height: 220px; width: 100%;"></div>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Target Kuota Peserta <span class="text-rose-500">*</span></label>
            <input 
              type="number" 
              name="kuota_peserta"
              id="editKuotaPeserta"
              min="1"
              required
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            />
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold text-slate-700">Status Sesi Kegiatan</label>
            <select 
              name="status_kegiatan" 
              id="editStatusKegiatan"
              class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-cyan-500/30 focus:border-cyan-500 transition"
            >
              <option value="aktif">Sesi Aktif</option>
              <option value="selesai">Selesai</option>
              <option value="dibatalkan">Dibatalkan</option>
            </select>
          </div>
        </div>

        <div class="flex items-center justify-between p-3.5 rounded-xl bg-blue-50/70 border border-blue-200/80">
          <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox" name="is_dinamis" id="editIsDinamis" value="1" class="w-4 h-4 text-cyan-600 rounded focus:ring-cyan-500">
            <div>
              <span class="text-xs font-bold text-slate-900">Aktifkan QR Code Dinamis</span>
              <span class="block text-[11px] text-slate-500">Otomatis refresh setiap 10 detik untuk mencegah titip absen</span>
            </div>
          </label>
          <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0">
            Anti-Fraud
          </span>
        </div>

        <div class="pt-2 flex justify-end gap-3">
          <button 
            type="button" 
            onclick="closeEditModal()"
            class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition"
          >
            Batal
          </button>
          <button 
            type="submit" 
            class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-md transition"
          >
            Simpan Perubahan
          </button>
        </div>
      </form>

    </div>
  </div>

  <!-- Leaflet JavaScript CDN -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <script>
    // State Leaflet Map & Markers
    const maps = { create: null, edit: null };
    const markers = { create: null, edit: null };
    const defaultCoords = [-6.2088, 106.8456]; // Pusat default (Jakarta / Indonesia)

    function openCreateModal() {
      const tambahInput = document.getElementById('tambahTanggalKegiatan');
      if (tambahInput && tambahInput._flatpickr && !tambahInput.value) {
        tambahInput._flatpickr.setDate("{{ date('Y-m-d') }}", true);
      }
      document.getElementById('modalBackdrop').classList.remove('hidden');
    }

    function closeCreateModal() {
      document.getElementById('modalBackdrop').classList.add('hidden');
    }

    function closeEditModal() {
      document.getElementById('modalEditBackdrop').classList.add('hidden');
    }

    /**
     * Buka Modal Edit Kegiatan & Isi Data Otomatis
     */
    function openEditModal(k) {
      const form = document.getElementById('formEditKegiatan');
      form.action = `/kegiatan/${k.id_kegiatan}`;

      document.getElementById('editNamaKegiatan').value = k.nama_kegiatan || '';
      document.getElementById('editKategori').value = k.kategori || '';
      
      // Format Tanggal (Standard DD-MM-YYYY untuk Tampilan, YYYY-MM-DD untuk Backend)
      if (k.tanggal_kegiatan) {
        const rawDate = k.tanggal_kegiatan.split('T')[0];
        const editDateInput = document.getElementById('editTanggalKegiatan');
        if (editDateInput) {
          if (editDateInput._flatpickr) {
            editDateInput._flatpickr.setDate(rawDate, true);
          } else {
            editDateInput.value = rawDate;
          }
        }
      }
      
      // Format Waktu
      document.getElementById('editWaktuMulai').value = k.waktu_mulai ? k.waktu_mulai.substring(0, 5) : '09:00';
      document.getElementById('editWaktuSelesai').value = k.waktu_selesai ? k.waktu_selesai.substring(0, 5) : '12:00';
      
      document.getElementById('lokasiNamaEdit').value = k.lokasi_nama || '';
      document.getElementById('editKuotaPeserta').value = k.kuota_peserta || 200;
      document.getElementById('editStatusKegiatan').value = k.status_kegiatan || 'aktif';
      document.getElementById('editIsDinamis').checked = !!k.is_dinamis;

      // Reset Peta & Alert
      document.getElementById('gpsAlertEdit').classList.add('hidden');
      document.getElementById('mapWrapperEdit').classList.add('hidden');
      document.getElementById('btnMapTextEdit').textContent = 'Pilih di Peta';

      // Pasang Latitude & Longitude jika ada
      if (k.latitude && k.longitude) {
        const lat = parseFloat(k.latitude);
        const lng = parseFloat(k.longitude);
        updateCoordinates('edit', lat, lng, false);
      } else {
        clearLocation('edit');
      }

      document.getElementById('modalEditBackdrop').classList.remove('hidden');
    }

    /**
     * Inisialisasi Peta Leaflet untuk Mode 'create' atau 'edit'
     */
    function initMap(type, targetLat, targetLng) {
      const mapId = type === 'create' ? 'mapCreate' : 'mapEdit';
      const center = (targetLat && targetLng) ? [targetLat, targetLng] : defaultCoords;
      const zoom = (targetLat && targetLng) ? 15 : 12;

      if (!maps[type]) {
        maps[type] = L.map(mapId).setView(center, zoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(maps[type]);

        // Pasang Marker Draggable
        markers[type] = L.marker(center, { draggable: true }).addTo(maps[type]);

        markers[type].on('dragend', function (e) {
          const pos = e.target.getLatLng();
          updateCoordinates(type, pos.lat, pos.lng, true);
        });

        maps[type].on('click', function (e) {
          markers[type].setLatLng(e.latlng);
          updateCoordinates(type, e.latlng.lat, e.latlng.lng, true);
        });
      } else {
        maps[type].setView(center, zoom);
        if (markers[type]) {
          markers[type].setLatLng(center);
        }
      }

      setTimeout(() => {
        if (maps[type]) maps[type].invalidateSize();
      }, 200);
    }

    /**
     * Toggle Tampilan Container Peta
     */
    function toggleMap(type) {
      const wrapper = document.getElementById(type === 'create' ? 'mapWrapperCreate' : 'mapWrapperEdit');
      const btnText = document.getElementById(type === 'create' ? 'btnMapTextCreate' : 'btnMapTextEdit');
      const isHidden = wrapper.classList.contains('hidden');

      if (isHidden) {
        wrapper.classList.remove('hidden');
        btnText.textContent = 'Tutup Peta';
        
        const latInput = document.getElementById(type === 'create' ? 'latCreate' : 'latEdit').value;
        const lngInput = document.getElementById(type === 'create' ? 'lngCreate' : 'lngEdit').value;
        const lat = latInput ? parseFloat(latInput) : null;
        const lng = lngInput ? parseFloat(lngInput) : null;

        initMap(type, lat, lng);
      } else {
        wrapper.classList.add('hidden');
        btnText.textContent = 'Pilih di Peta';
      }
    }

    /**
     * Update Koordinat ke Input Tersembunyi, Teks Badge, dan Google Maps Link
     */
    function updateCoordinates(type, lat, lng, doReverseGeocode = false) {
      const latRounded = Number(lat).toFixed(6);
      const lngRounded = Number(lng).toFixed(6);

      document.getElementById(type === 'create' ? 'latCreate' : 'latEdit').value = latRounded;
      document.getElementById(type === 'create' ? 'lngCreate' : 'lngEdit').value = lngRounded;

      const coordBox = document.getElementById(type === 'create' ? 'coordBoxCreate' : 'coordBoxEdit');
      const coordBadge = document.getElementById(type === 'create' ? 'coordBadgeCreate' : 'coordBadgeEdit');
      const previewGmaps = document.getElementById(type === 'create' ? 'previewGmapsCreate' : 'previewGmapsEdit');

      coordBadge.textContent = `${latRounded}, ${lngRounded}`;
      previewGmaps.href = `https://www.google.com/maps?q=${latRounded},${lngRounded}`;
      coordBox.classList.remove('hidden');
      coordBox.classList.add('flex');

      // Reverse geocoding opsional jika input nama masih default/kosong
      if (doReverseGeocode) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`, {
          headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
          if (data && data.display_name) {
            const inputEl = document.getElementById(type === 'create' ? 'lokasiNamaCreate' : 'lokasiNamaEdit');
            if (inputEl && (!inputEl.value || inputEl.value === 'Auditorium Gd. Rektorat Lt. 3')) {
              inputEl.value = data.display_name;
            }
          }
        })
        .catch(() => {
          // Abaikan kesalahan koneksi Nominatim, input manual tetap normal
        });
      }
    }

    /**
     * Hapus Titik Koordinat yang Terpilih
     */
    function clearLocation(type) {
      document.getElementById(type === 'create' ? 'latCreate' : 'latEdit').value = '';
      document.getElementById(type === 'create' ? 'lngCreate' : 'lngEdit').value = '';
      const coordBox = document.getElementById(type === 'create' ? 'coordBoxCreate' : 'coordBoxEdit');
      coordBox.classList.add('hidden');
      coordBox.classList.remove('flex');
    }

    /**
     * Ambil Posisi Realtime Menggunakan Geolocation API Browser
     */
    function getCurrentLocation(type) {
      const spinner = document.getElementById(type === 'create' ? 'gpsSpinnerCreate' : 'gpsSpinnerEdit');
      const icon = document.getElementById(type === 'create' ? 'gpsIconCreate' : 'gpsIconEdit');
      const alertBox = document.getElementById(type === 'create' ? 'gpsAlertCreate' : 'gpsAlertEdit');
      const alertMsg = document.getElementById(type === 'create' ? 'gpsAlertMsgCreate' : 'gpsAlertMsgEdit');

      alertBox.classList.add('hidden');
      alertBox.classList.remove('flex');

      if (!navigator.geolocation) {
        alertBox.classList.remove('hidden');
        alertBox.classList.add('flex');
        alertMsg.textContent = 'Browser Anda tidak mendukung deteksi lokasi otomatis. Silakan ketik alamat manual atau pilih titik di peta.';
        return;
      }

      spinner.classList.remove('hidden');
      icon.classList.add('hidden');

      navigator.geolocation.getCurrentPosition(
        (position) => {
          spinner.classList.add('hidden');
          icon.classList.remove('hidden');

          const lat = position.coords.latitude;
          const lng = position.coords.longitude;

          // Buka peta jika masih tertutup
          const wrapper = document.getElementById(type === 'create' ? 'mapWrapperCreate' : 'mapWrapperEdit');
          if (wrapper.classList.contains('hidden')) {
            toggleMap(type);
          }

          initMap(type, lat, lng);
          updateCoordinates(type, lat, lng, true);
        },
        (error) => {
          spinner.classList.add('hidden');
          icon.classList.remove('hidden');

          let msg = 'Gagal mendeteksi lokasi saat ini.';
          if (error.code === error.PERMISSION_DENIED) {
            msg = 'Izin akses lokasi ditolak oleh browser. Anda tetap dapat memasukkan alamat secara manual atau memilih titik langsung pada peta.';
          } else if (error.code === error.POSITION_UNAVAILABLE) {
            msg = 'Sinyal GPS / posisi perangkat tidak tersedia. Silakan ketik alamat manual atau gunakan peta.';
          } else if (error.code === error.TIMEOUT) {
            msg = 'Waktu permintaan lokasi habis. Silakan coba kembali atau gunakan peta interaktif.';
          }

          alertBox.classList.remove('hidden');
          alertBox.classList.add('flex');
          alertMsg.textContent = msg;
        },
        {
          enableHighAccuracy: true,
          timeout: 10000,
          maximumAge: 0
        }
      );
    }

    let deleteActionUrl = '';
    function confirmDeleteKegiatan(url, title) {
      deleteActionUrl = url;
      document.getElementById('deleteKegiatanTitle').textContent = '"' + title + '"';
      document.getElementById('deleteModalBackdrop').classList.remove('hidden');
    }

    function closeDeleteModal() {
      document.getElementById('deleteModalBackdrop').classList.add('hidden');
      deleteActionUrl = '';
    }

    function executeDeleteKegiatan() {
      if (deleteActionUrl) {
        const form = document.getElementById('deleteKegiatanForm');
        form.action = deleteActionUrl;
        form.submit();
      }
    }
  </script>

  <!-- Form Tersembunyi untuk Hapus Kegiatan -->
  <form id="deleteKegiatanForm" method="POST" class="hidden">
    @csrf
    @method('DELETE')
  </form>

  <!-- Modal Konfirmasi Hapus Kegiatan -->
  <div id="deleteModalBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4 text-center">
      <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
        </svg>
      </div>
      <div>
        <h4 class="text-base font-bold text-slate-900">Hapus Kegiatan?</h4>
        <p class="text-xs text-slate-500 mt-1">
          Apakah Anda yakin ingin menghapus kegiatan <strong id="deleteKegiatanTitle" class="text-slate-800"></strong>? Tindakan ini juga akan menghapus data kehadiran peserta terkait secara permanen.
        </p>
      </div>
      <div class="flex items-center gap-3 pt-2">
        <button type="button" onclick="closeDeleteModal()" class="flex-1 py-2.5 rounded-xl border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition cursor-pointer">
          Batal
        </button>
        <button type="button" onclick="executeDeleteKegiatan()" class="flex-1 py-2.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 shadow-md shadow-rose-600/20 transition cursor-pointer">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>

@endsection
