@extends('layouts.app')

@section('title', 'KuickPresensi - Scanner Presensi Peserta')
@section('subtitle', 'Presensi Scanner QR')

@section('styles')
  <style>
    /* ======================================================== */
    /* ANIMASI GELOMBANG CSS (WAVES BIRU MUDA & NAVY)           */
    /* ======================================================== */
    .wave-bg-container {
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none !important;
      overflow: hidden;
      z-index: -1 !important;
    }

    .waves {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 95px;
      min-height: 55px;
      max-height: 120px;
      pointer-events: none !important;
      user-select: none !important;
      z-index: -1 !important;
    }

    .wave-bg-container,
    .wave-bg-container *,
    .waves,
    .waves * {
      pointer-events: none !important;
      user-select: none !important;
    }

    .parallax > use {
      animation: move-forever 22s cubic-bezier(.55,.5,.45,.5) infinite;
    }
    .parallax > use:nth-child(1) {
      animation-delay: -2s;
      animation-duration: 8s;
    }
    .parallax > use:nth-child(2) {
      animation-delay: -3s;
      animation-duration: 12s;
    }
    .parallax > use:nth-child(3) {
      animation-delay: -4s;
      animation-duration: 16s;
    }
    .parallax > use:nth-child(4) {
      animation-delay: -5s;
      animation-duration: 22s;
    }

    @keyframes move-forever {
      0% { transform: translate3d(-90px, 0, 0); }
      100% { transform: translate3d(85px, 0, 0); }
    }

    @keyframes laserPulse {
      0%, 100% { top: 6%; opacity: 0.85; }
      50% { top: 92%; opacity: 0.85; }
    }

    .animate-laser,
    .animate-scan-laser {
      animation: laserPulse 2.4s ease-in-out infinite;
    }

    #qr-reader video {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      border-radius: 1rem !important;
    }
    #qr-reader {
      border: none !important;
    }

    @media (prefers-reduced-motion: reduce) {
      .parallax > use,
      .animate-laser,
      .animate-scan-laser {
        animation: none !important;
      }
    }
  </style>
@endsection

@section('content')

  <!-- ======================================================== -->
  <!-- ANIMASI GELOMBANG BIRU MUDA & NAVY LEMBUT DI BACKGROUND  -->
  <!-- ======================================================== -->
  <div class="wave-bg-container fixed inset-0 pointer-events-none overflow-hidden select-none" style="z-index: -1 !important;" aria-hidden="true">
    <!-- Subtle gradient light header background -->
    <div class="absolute top-0 inset-x-0 h-96 bg-gradient-to-b from-blue-50/70 via-slate-50/40 to-transparent pointer-events-none"></div>

    <!-- Animated Gentle Waves at bottom -->
    <svg class="waves pointer-events-none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
      <defs>
        <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
      </defs>
      <g class="parallax pointer-events-none">
        <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(219, 234, 254, 0.45)" />
        <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(191, 219, 254, 0.35)" />
        <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(147, 197, 253, 0.20)" />
        <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(30, 58, 138, 0.08)" />
      </g>
    </svg>
  </div>

  <!-- ======================================================== -->
  <!-- KONTEN UTAMA PRESENSI (RESPONSIF, BERSIH & PROPORSIAL)   -->
  <!-- ======================================================== -->
  <div class="relative max-w-4xl mx-auto space-y-4 sm:space-y-5 pb-32 sm:pb-24 w-full overflow-x-hidden" style="position: relative; z-index: 10; isolation: isolate;">

    <!-- ======================================================== -->
    <!-- 1. BAR SAPAAN & DROPDOWN PANDUAN PRESENSI               -->
    <!-- ======================================================== -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-white/95 backdrop-blur-md border border-slate-200/80 px-4 sm:px-5 py-3 rounded-2xl shadow-sm">
      <div class="flex items-center gap-2.5 min-w-0">
        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
        <div class="truncate">
          <span class="text-xs text-slate-500 font-medium">Selamat datang, </span>
          <strong class="text-xs sm:text-sm font-bold text-slate-900">{{ Auth::check() ? Auth::user()->name : 'Peserta Kegiatan' }}</strong>
        </div>
      </div>

      <!-- Tombol Dropdown Panduan Presensi -->
      <button 
        type="button" 
        onclick="toggleGuideDropdown()"
        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-[#0B1E48] border border-blue-200/80 text-xs font-semibold transition shrink-0 cursor-pointer shadow-sm"
        title="Lihat petunjuk scan QR dan bantuan kendala"
      >
        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <span>Panduan Presensi</span>
        <svg id="guideDropdownIcon" class="w-3.5 h-3.5 text-blue-600 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>
    </div>

    <!-- Dropdown / Collapsible Panel Panduan Presensi -->
    <div id="guideDropdown" class="hidden bg-white border border-blue-100 rounded-2xl p-4 sm:p-5 shadow-md space-y-4 transition-all">
      <div class="flex items-center justify-between pb-2 border-b border-slate-100">
        <h4 class="text-xs font-bold text-[#0B1E48] uppercase tracking-wider flex items-center gap-2">
          <span class="w-2 h-2 rounded-full bg-blue-600"></span>
          <span>Petunjuk Presensi QR & Pemecahan Masalah</span>
        </h4>
        <button type="button" onclick="toggleGuideDropdown()" class="text-slate-400 hover:text-slate-600 text-xs font-bold">
          ✕ Tutup
        </button>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
        <!-- Langkah Presensi -->
        <div class="space-y-2 bg-slate-50/70 p-3.5 rounded-xl border border-slate-100">
          <div class="font-bold text-slate-800">Petunjuk Presensi QR:</div>
          <ol class="list-decimal list-inside space-y-1.5 text-slate-600 pl-0.5">
            <li>Izinkan akses kamera dan lokasi GPS perangkat saat diminta.</li>
            <li>Arahkan kamera ke QR Code kegiatan yang terpampang di proyektor.</li>
            <li>Sistem otomatis mendeteksi token presensi dan memvalidasi radius 50m.</li>
            <li>Notifikasi konfirmasi kehadiran akan muncul seketika setelah berhasil.</li>
          </ol>
        </div>

        <!-- Bantuan Kendala -->
        <div class="space-y-2 bg-slate-50/70 p-3.5 rounded-xl border border-slate-100">
          <div class="font-bold text-slate-800">Bantuan Jika Kamera Mengalami Kendala:</div>
          <ul class="space-y-1.5 text-slate-600">
            <li><strong>Izin Ditolak:</strong> Buka setelan browser di bilah alamat, ubah izin Kamera ke <em>"Izinkan (Allow)"</em> lalu muat ulang.</li>
            <li><strong>QR Buram:</strong> Gunakan tombol <em>Flash/Senter</em> atau atur jarak sekitar 30 - 50 cm dari layar.</li>
            <li><strong>Kamera Rusak:</strong> Gunakan formulir <em>Presensi Manual</em> di bawah kamera dengan memasukkan NIM Anda.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- 2. STATUS HASIL PRESENSI (NOTIFIKASI SESI BACKEND)       -->
    <!-- ======================================================== -->
    @if(session('presensi_sukses'))
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-950 flex items-start justify-between gap-3 shadow-sm animate-fade-in">
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold text-sm mt-0.5 shadow-sm">
            ✓
          </div>
          <div class="space-y-0.5">
            <div class="text-xs font-bold text-emerald-800 flex items-center gap-1.5">
              <span>Presensi Berhasil Dicatat</span>
              <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold border border-emerald-200">
                {{ session('presensi_sukses.status_label') ?? 'Tepat Waktu' }}
              </span>
            </div>
            <div class="text-sm font-bold text-emerald-950">
              {{ session('presensi_sukses.nama') }} <span class="text-slate-500 text-xs font-normal">({{ session('presensi_sukses.nim') }})</span>
            </div>
            @if(!empty(session('presensi_sukses.jarak')))
              <div class="text-[11px] text-emerald-700 pt-0.5">
                Verifikasi Geofencing: {{ session('presensi_sukses.jarak') }}
              </div>
            @endif
          </div>
        </div>
        <span class="text-xs font-mono font-bold text-emerald-800 bg-white/90 px-2.5 py-1 rounded-lg border border-emerald-200 shadow-sm shrink-0">
          {{ session('presensi_sukses.waktu') }}
        </span>
      </div>
    @endif

    @if(session('presensi_gagal'))
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-950 flex items-start gap-3 shadow-sm animate-fade-in">
        <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold text-sm mt-0.5 shadow-sm">
          ✕
        </div>
        <div class="space-y-0.5">
          <div class="text-xs font-bold text-rose-800">Presensi Belum Berhasil</div>
          <div class="text-xs text-rose-900 leading-relaxed font-medium">
            {{ session('presensi_gagal') }}
          </div>
        </div>
      </div>
    @endif

    <!-- ======================================================== -->
    <!-- 3. INFORMASI KEGIATAN DI BAGIAN ATAS (RINGKAS & JELAS)   -->
    <!-- ======================================================== -->
    @php
      $hadirCount = $kegiatan ? ($kegiatan->presensi_count ?? $kegiatan->presensi()->count()) : 0;
      $kuota = $kegiatan ? $kegiatan->kuota_peserta : 200;
      $persenOkupansi = $kuota > 0 ? round(($hadirCount / $kuota) * 100) : 0;
      $isAktif = $kegiatan && $kegiatan->status_kegiatan === 'aktif';
      $hasCoords = $kegiatan && !empty($kegiatan->latitude) && !empty($kegiatan->longitude);
      $mapsUrl = $hasCoords 
        ? "https://www.google.com/maps?q={$kegiatan->latitude},{$kegiatan->longitude}"
        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($kegiatan->lokasi_nama ?? 'Indonesia');
    @endphp

    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-sm space-y-3">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        
        <div class="space-y-1 min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Informasi Kegiatan</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $isAktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
              <span class="w-1.5 h-1.5 rounded-full {{ $isAktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
              {{ $isAktif ? 'Sesi Aktif' : 'Selesai' }}
            </span>
            <span class="text-xs text-slate-500 font-medium">● {{ $kegiatan->kategori ?? 'Umum' }}</span>
          </div>

          <h2 class="text-base sm:text-lg font-bold text-[#0B1E48] tracking-tight leading-snug truncate" title="{{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan' }}">
            {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan aktif' }}
          </h2>
        </div>

        <div class="flex items-center gap-3 shrink-0 text-xs">
          <div class="text-right hidden sm:block">
            <div class="font-bold text-[#0B1E48]">
              {{ $kegiatan ? substr($kegiatan->waktu_mulai, 0, 5) . ' - ' . substr($kegiatan->waktu_selesai ?? 'Selesai', 0, 5) . ' WIB' : '09:00 - 12:00 WIB' }}
            </div>
            <div class="text-[11px] text-slate-500 font-medium">
              {{ $hadirCount }} / {{ $kuota }} Hadir ({{ $persenOkupansi }}%)
            </div>
          </div>

          <a 
            href="{{ $mapsUrl }}" 
            target="_blank" 
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#0B1E48] border border-slate-200 text-xs font-semibold transition shrink-0 shadow-sm"
            title="Buka titik lokasi di Google Maps"
          >
            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="truncate max-w-[130px] sm:max-w-[160px]">{{ $kegiatan->lokasi_nama ?? 'Lokasi Acara' }}</span>
          </a>
        </div>

      </div>

      <!-- Okupansi Progress Bar -->
      <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 h-2 rounded-full transition-all duration-700" style="width: {{ min(100, $persenOkupansi) }}%;"></div>
      </div>
    </section>

    <!-- ======================================================== -->
    <!-- 4. SCANNER QR CODE (FOKUS UTAMA HALAMAN)                  -->
    <!-- ======================================================== -->
    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-md space-y-4">
      
      <!-- Top Status Bar Kamera & GPS -->
      <div class="flex items-center justify-between gap-2 text-xs">
        
        <div id="cameraStatusBadge" class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-xs">
          <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span id="cameraStatusText">Mempersiapkan Kamera...</span>
        </div>

        <div id="gpsStatusContainer" class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-semibold text-xs">
          <span id="gpsIndicator" class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span id="gpsStatusText">Mengunci GPS...</span>
        </div>

      </div>

      <!-- Kamera Viewport (Responsif: aspect-square di HP, aspect-[4/3] di tablet & laptop) -->
      <div id="camera-container" class="relative w-full aspect-square sm:aspect-[4/3] max-h-[380px] sm:max-h-[420px] rounded-xl sm:rounded-2xl bg-slate-900 overflow-hidden flex items-center justify-center border border-slate-300 shadow-inner">
        
        <!-- Target Elemen Video HTML5-QRCODE -->
        <div id="qr-reader" class="absolute inset-0 w-full h-full object-cover"></div>

        <!-- Placeholder Sebelum Kamera Terbuka -->
        <div id="cameraPlaceholder" class="flex flex-col items-center justify-center text-center p-6 space-y-2 pointer-events-none z-0">
          <div class="w-12 h-12 rounded-xl bg-slate-800 text-slate-400 flex items-center justify-center">
            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <p class="text-xs text-slate-300 font-medium">Arahkan kamera ke QR Code kegiatan</p>
        </div>

        <!-- Frame Sudut Rapi (Clean Blue Accents) -->
        <div class="absolute top-4 left-4 w-7 h-7 border-t-2 border-l-2 border-cyan-400 rounded-tl-md pointer-events-none z-10"></div>
        <div class="absolute top-4 right-4 w-7 h-7 border-t-2 border-r-2 border-cyan-400 rounded-tr-md pointer-events-none z-10"></div>
        <div class="absolute bottom-14 left-4 w-7 h-7 border-b-2 border-l-2 border-cyan-400 rounded-bl-md pointer-events-none z-10"></div>
        <div class="absolute bottom-14 right-4 w-7 h-7 border-b-2 border-r-2 border-cyan-400 rounded-br-md pointer-events-none z-10"></div>

        <!-- Garis Laser Scan Halus -->
        <div class="absolute left-6 right-6 h-[2px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent animate-laser pointer-events-none z-10"></div>

        <!-- Kontrol Tombol di Bawah Kamera -->
        <div class="absolute bottom-3 inset-x-2.5 sm:inset-x-3 z-20 flex items-center justify-between gap-2">
          <div class="px-2 py-1 sm:px-2.5 rounded-lg bg-slate-900/80 backdrop-blur-md text-[10px] sm:text-[11px] font-medium text-slate-200 border border-slate-700 truncate max-w-[130px] sm:max-w-none">
            Arahkan QR ke bingkai
          </div>

          <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <!-- Tombol Switch Kamera Depan/Belakang -->
            <button 
              type="button" 
              id="btnSwitchCamera"
              onclick="switchCamera()"
              class="hidden min-h-[34px] px-2.5 sm:px-3 py-1 rounded-lg bg-white/20 hover:bg-white/30 backdrop-blur-md text-white text-xs font-semibold border border-white/30 transition cursor-pointer"
              title="Ganti Lensa Kamera"
            >
              Putar
            </button>

            <!-- Tombol Flash Senter -->
            <button 
              type="button" 
              id="btnToggleFlash" 
              class="min-h-[34px] px-2.5 sm:px-3 py-1 rounded-lg bg-white/20 hover:bg-white/30 backdrop-blur-md text-amber-300 text-xs font-semibold border border-white/30 transition cursor-pointer"
              title="Nyalakan Senter"
            >
              <span id="textFlash">Flash</span>
            </button>
          </div>
        </div>

      </div>
    </section>

    <!-- ======================================================== -->
    <!-- 5. FORMULIR PRESENSI MANUAL DI BAWAH SCANNER            -->
    <!-- (TAMPIL REAL, LENGKAP INPUT NIM & NAMA, TOMBOL BEKERJA)  -->
    <!-- ======================================================== -->
    <section 
      class="relative bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-md space-y-3.5"
      style="position: relative; z-index: 20; transform: translateZ(0); isolation: isolate;"
    >
      
      <div class="flex items-center justify-between pb-2 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
            ⌨️
          </div>
          <div>
            <h3 class="text-sm font-bold text-[#0B1E48]">Presensi Manual (Input NIM)</h3>
            <p class="text-[11px] text-slate-400">Alternatif resmi jika kamera tidak dapat membaca QR</p>
          </div>
        </div>

        <!-- Tombol Toggle Buka/Tutup Input Manual -->
        <button 
          type="button" 
          id="btnToggleManual"
          onclick="toggleManualForm()" 
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer"
        >
          <span id="textToggleManual">Tutup Formulir Manual</span>
          <svg id="iconToggleManual" class="w-3.5 h-3.5 transform transition-transform rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>
      </div>

      <!-- Container Formulir Manual (Terbuka dan Siap Digunakan) -->
      <div id="manualFormWrapper" class="transition-all relative" style="position: relative; z-index: 25;">
        <form 
          id="formPresensi" 
          action="{{ route('presensi.store') }}" 
          method="POST" 
          class="space-y-3.5 pt-1"
        >
          @csrf
          <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">
          <input type="hidden" name="qr_token" id="inputQrToken" value="{{ $kegiatan->qr_token ?? '' }}">
          <input type="hidden" name="latitude" id="inputLatitude" value="">
          <input type="hidden" name="longitude" id="inputLongitude" value="">

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <!-- Input NIM -->
            <div class="space-y-1">
              <label class="block text-xs font-bold text-slate-700">
                Nomor Induk Mahasiswa (NIM) <span class="text-rose-500">*</span>
              </label>
              <div class="relative">
                <input 
                  type="text" 
                  name="nim" 
                  id="inputNim"
                  required
                  placeholder="Contoh: 2110511042"
                  value="{{ old('nim', Auth::check() && Auth::user()->role === 'peserta' ? (Auth::user()->username ?? '') : '') }}"
                  class="w-full min-h-[44px] bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
                />
              </div>
            </div>

            <!-- Input Nama -->
            <div class="space-y-1">
              <label class="block text-xs font-bold text-slate-700">
                Nama Lengkap Peserta
              </label>
              <div class="relative">
                <input 
                  type="text" 
                  name="nama" 
                  id="inputNama"
                  placeholder="Contoh: Muhammad Zidan"
                  value="{{ old('nama', Auth::check() ? Auth::user()->name : '') }}"
                  class="w-full min-h-[44px] bg-slate-50 border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
                />
              </div>
            </div>
          </div>

          <!-- Tombol Kirim Presensi -->
          <button 
            type="submit" 
            id="btnSubmitManual"
            style="position: relative; z-index: 30; transform: translateZ(0);"
            class="w-full min-h-[48px] bg-gradient-to-r from-[#0B1E48] via-[#122b68] to-[#1E40AF] hover:from-[#132d69] hover:via-[#1a3a8f] hover:to-[#2563EB] active:scale-[0.99] text-white text-xs sm:text-sm font-bold py-3 sm:py-3.5 rounded-xl transition-all duration-200 cursor-pointer shadow-md hover:shadow-lg flex items-center justify-center gap-2"
          >
            <svg class="w-4 h-4 text-cyan-400 rotate-45 -mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
            <span>Kirim Presensi Kehadiran</span>
          </button>
        </form>
      </div>

    </section>

  </div>

@endsection

@section('scripts')
  <!-- Library HTML5-QRCODE CDN -->
  <script src="https://unpkg.com/html5-qrcode"></script>

  <script>
    /**
     * Buka/Tutup Dropdown Panduan Presensi
     */
    function toggleGuideDropdown() {
      const guide = document.getElementById('guideDropdown');
      const icon = document.getElementById('guideDropdownIcon');
      guide.classList.toggle('hidden');
      icon.classList.toggle('rotate-180');
    }

    /**
     * Buka/Tutup Formulir Input Manual NIM
     */
    function toggleManualForm() {
      const wrapper = document.getElementById('manualFormWrapper');
      const text = document.getElementById('textToggleManual');
      const icon = document.getElementById('iconToggleManual');

      if (wrapper.classList.contains('hidden')) {
        wrapper.classList.remove('hidden');
        text.textContent = 'Tutup Formulir Manual';
        icon.classList.add('rotate-180');
      } else {
        wrapper.classList.add('hidden');
        text.textContent = 'Buka Formulir Manual';
        icon.classList.remove('rotate-180');
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const presensiForm = document.getElementById('formPresensi');
      const nimInput = document.getElementById('inputNim');
      const tokenInput = document.getElementById('inputQrToken');
      const inputLat = document.getElementById('inputLatitude');
      const inputLon = document.getElementById('inputLongitude');

      const cameraStatusDot = document.getElementById('cameraStatusDot');
      const cameraStatusText = document.getElementById('cameraStatusText');
      const cameraPlaceholder = document.getElementById('cameraPlaceholder');

      const gpsStatusText = document.getElementById('gpsStatusText');
      const gpsIndicator = document.getElementById('gpsIndicator');

      const btnToggleFlash = document.getElementById('btnToggleFlash');
      const textFlash = document.getElementById('textFlash');
      const btnSwitchCamera = document.getElementById('btnSwitchCamera');

      let html5QrCode = null;
      let availableCameras = [];
      let currentCameraIndex = 0;
      let isFlashOn = false;

      // ========================================================
      // 1. SENSOR GPS OTOMATIS DI LATAR BELAKANG
      // ========================================================
      function requestUserLocation(onSuccess, onError) {
        if (!navigator.geolocation) {
          if (gpsStatusText) gpsStatusText.textContent = "Browser Tanpa GPS";
          if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-rose-500";
          if (onError) onError({ message: "Geolocation tidak didukung" });
          return;
        }

        if (gpsStatusText) gpsStatusText.textContent = "Mengunci GPS...";
        if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-amber-400";

        navigator.geolocation.getCurrentPosition(
          (position) => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            inputLat.value = lat;
            inputLon.value = lon;

            if (gpsStatusText) gpsStatusText.textContent = "GPS Terkunci (50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-emerald-500";

            if (onSuccess) onSuccess(lat, lon);
          },
          (error) => {
            let errorMsg = "GPS Belum Terkunci";
            if (error.code === error.PERMISSION_DENIED) {
              errorMsg = "Izin GPS Ditolak";
            } else if (error.code === error.TIMEOUT) {
              errorMsg = "Pencarian GPS Timeout";
            }

            if (gpsStatusText) gpsStatusText.textContent = errorMsg;
            if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-rose-500";

            if (onError) onError(error, errorMsg);
          },
          {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 5000
          }
        );
      }

      // Jalankan sensor GPS di latar belakang
      requestUserLocation();

      if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
          (position) => {
            inputLat.value = position.coords.latitude;
            inputLon.value = position.coords.longitude;
            if (gpsStatusText) gpsStatusText.textContent = "GPS Terkunci (50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-emerald-500";
          },
          (err) => {},
          { enableHighAccuracy: true, maximumAge: 10000 }
        );
      }

      // ========================================================
      // 2. SUBMIT FORM MANUAL NIM
      // ========================================================
      if (presensiForm) {
        presensiForm.addEventListener('submit', function(e) {
          if (!inputLat.value || !inputLon.value) {
            e.preventDefault();
            requestUserLocation(
              () => {
                presensiForm.submit();
              },
              (err, msg) => {
                if (confirm("Peringatan Radius Geofencing:\n" + (msg || "Izin lokasi diperlukan untuk verifikasi posisi.") + "\n\nTetap kirim data presensi?")) {
                  presensiForm.submit();
                }
              }
            );
          }
        });
      }

      // ========================================================
      // 3. FLASH / SENTER KAMERA
      // ========================================================
      function updateFlashUI(active) {
        if (!btnToggleFlash) return;
        if (active) {
          btnToggleFlash.className = "px-3 py-1 rounded-lg bg-amber-400 text-slate-950 font-bold text-xs transition cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash ON";
        } else {
          btnToggleFlash.className = "px-3 py-1 rounded-lg bg-white/20 hover:bg-white/30 backdrop-blur-md text-amber-300 text-xs font-semibold border border-white/30 transition cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash";
        }
      }

      if (btnToggleFlash) {
        btnToggleFlash.addEventListener('click', async function() {
          try {
            isFlashOn = !isFlashOn;
            let applied = false;

            const videoElem = document.querySelector('#qr-reader video');
            if (videoElem && videoElem.srcObject) {
              const tracks = videoElem.srcObject.getVideoTracks();
              if (tracks && tracks.length > 0) {
                await tracks[0].applyConstraints({
                  advanced: [{ torch: isFlashOn }]
                });
                applied = true;
              }
            }

            if (!applied && html5QrCode && html5QrCode.isScanning) {
              await html5QrCode.applyVideoConstraints({
                advanced: [{ torch: isFlashOn }]
              });
              applied = true;
            }

            updateFlashUI(isFlashOn);
          } catch(err) {
            console.warn('Perangkat tidak mendukung flash senter:', err);
            isFlashOn = false;
            updateFlashUI(false);
          }
        });
      }

      // ========================================================
      // 4. SCANNER REAL-TIME DENGAN STATUS & SWITCH CAMERA
      // ========================================================
      function startCamera(cameraId) {
        if (!html5QrCode) return;

        const config = { 
          fps: 12, 
          qrbox: (viewfinderWidth, viewfinderHeight) => {
            const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
            const qrEdge = Math.floor(minEdge * 0.72);
            return { width: qrEdge, height: qrEdge };
          }
        };

        cameraStatusDot.className = "w-2 h-2 rounded-full bg-amber-400";
        cameraStatusText.textContent = "Menghubungkan Kamera...";

        html5QrCode.start(
          cameraId,
          config,
          (decodedText) => {
            try { html5QrCode.pause(true); } catch(e){}

            cameraStatusDot.className = "w-2 h-2 rounded-full bg-emerald-500";
            cameraStatusText.textContent = "QR Code Terbaca!";

            let tokenScanned = decodedText;
            let nimScanned = nimInput ? nimInput.value.trim() : '';

            try {
              const parsed = JSON.parse(decodedText);
              if (parsed.token) tokenScanned = parsed.token;
              if (parsed.nim && !nimScanned) nimScanned = parsed.nim;
            } catch(e) {
              if (decodedText.includes('token=')) {
                tokenScanned = decodedText;
              }
            }

            if (tokenInput) tokenInput.value = tokenScanned;

            const proceed = () => {
              if (!nimScanned) {
                const userNim = prompt("QR Code Berhasil Terbaca!\nMasukkan NIM Anda untuk memvalidasi presensi:", "");
                if (!userNim) {
                  alert("Presensi dibatalkan: NIM wajib diisi.");
                  setTimeout(() => { try { html5QrCode.resume(); } catch(err){} }, 1000);
                  return;
                }
                nimScanned = userNim.trim();
              }

              if (nimInput) nimInput.value = nimScanned;
              presensiForm.submit();
            };

            if (inputLat.value && inputLon.value) {
              proceed();
            } else {
              requestUserLocation(
                () => { proceed(); },
                (err, msg) => {
                  proceed();
                }
              );
            }
          },
          (errorMessage) => {}
        )
        .then(() => {
          cameraStatusDot.className = "w-2 h-2 rounded-full bg-emerald-500";
          cameraStatusText.textContent = "Kamera Aktif & Memindai";
          if (cameraPlaceholder) cameraPlaceholder.style.display = 'none';
        })
        .catch((err) => {
          console.warn("Gagal membuka kamera:", err);
          cameraStatusDot.className = "w-2 h-2 rounded-full bg-rose-500";
          cameraStatusText.textContent = "Kamera Nonaktif / Izin Ditolak";
        });
      }

      window.switchCamera = function() {
        if (!html5QrCode || availableCameras.length < 2) return;
        
        currentCameraIndex = (currentCameraIndex + 1) % availableCameras.length;
        html5QrCode.stop().then(() => {
          startCamera(availableCameras[currentCameraIndex].id);
        }).catch(err => {
          console.error("Gagal putar kamera:", err);
        });
      };

      // Inisialisasi Deteksi Kamera
      const qrReaderElem = document.getElementById('qr-reader');
      if (qrReaderElem && typeof Html5Qrcode !== 'undefined') {
        html5QrCode = new Html5Qrcode("qr-reader");

        Html5Qrcode.getCameras().then(cameras => {
          if (cameras && cameras.length) {
            availableCameras = cameras;
            currentCameraIndex = cameras.length - 1; // Kamera belakang prioritas

            if (cameras.length > 1 && btnSwitchCamera) {
              btnSwitchCamera.classList.remove('hidden');
            }

            startCamera(cameras[currentCameraIndex].id);
          } else {
            cameraStatusDot.className = "w-2 h-2 rounded-full bg-rose-500";
            cameraStatusText.textContent = "Tidak Ada Kamera Terdeteksi";
          }
        }).catch(err => {
          cameraStatusDot.className = "w-2 h-2 rounded-full bg-rose-500";
          cameraStatusText.textContent = "Izin Kamera Ditolak Browser";
        });
      }
    });
  </script>
@endsection
