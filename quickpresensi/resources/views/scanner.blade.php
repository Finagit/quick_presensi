@extends('layouts.app')

@section('title', 'KuickPresensi - Scanner Presensi')
@section('subtitle', 'Presensi Scanner QR')

@section('styles')
  <style>
    /* Animasi garis cahaya biru melingkar yang halus dan tenang */
    @keyframes spinSmooth {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    @keyframes spinSmoothReverse {
      from { transform: rotate(360deg); }
      to { transform: rotate(0deg); }
    }
    @keyframes laserPulse {
      0%, 100% { top: 8%; opacity: 0.8; }
      50% { top: 90%; opacity: 0.8; }
    }

    .animate-spin-subtle {
      animation: spinSmooth 45s linear infinite;
    }
    .animate-spin-subtle-reverse {
      animation: spinSmoothReverse 38s linear infinite;
    }
    .animate-laser,
    .animate-scan-laser {
      animation: laserPulse 2.5s ease-in-out infinite;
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
      .animate-spin-subtle,
      .animate-spin-subtle-reverse,
      .animate-laser {
        animation: none !important;
      }
    }
  </style>
@endsection

@section('content')

  <!-- ======================================================== -->
  <!-- BACKGROUND NAVY DENGAN GARIS BIRU HALUS & ELEGAN        -->
  <!-- ======================================================== -->
  <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
    <!-- Ambient Soft Glow -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-blue-600/10 rounded-full blur-[120px]"></div>
    <div class="absolute -bottom-40 -right-40 w-[600px] h-[600px] bg-cyan-600/10 rounded-full blur-[130px]"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-blue-700/5 rounded-full blur-[100px]"></div>

    <!-- Garis Lingkaran Abstrak Halus Berputar -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[720px] h-[720px] rounded-full border border-blue-500/10 animate-spin-subtle">
      <div class="absolute top-0 left-1/3 w-32 h-[1.5px] bg-gradient-to-r from-transparent via-cyan-400/40 to-transparent"></div>
    </div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[540px] h-[540px] rounded-full border border-dashed border-cyan-500/10 animate-spin-subtle-reverse"></div>
  </div>

  <!-- ======================================================== -->
  <!-- KONTEN UTAMA PRESENSI (CENTERED & FOKUS)                 -->
  <!-- ======================================================== -->
  <div class="relative z-10 max-w-3xl mx-auto space-y-4 sm:space-y-5">

    <!-- ======================================================== -->
    <!-- 1. TOP BAR: SAPAAN PESERTA & TOMBOL PANDUAN PRESENSI    -->
    <!-- ======================================================== -->
    <div class="flex items-center justify-between gap-3 bg-[#0a122c]/70 backdrop-blur-md border border-slate-800/80 px-4 py-3 rounded-2xl shadow-sm">
      <div class="flex items-center gap-2.5 min-w-0">
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <div class="truncate">
          <span class="text-xs text-slate-400">Selamat datang, </span>
          <strong class="text-xs sm:text-sm font-bold text-white">{{ Auth::check() ? Auth::user()->name : 'Peserta Kegiatan' }}</strong>
        </div>
      </div>

      <!-- Tombol Dropdown / Modal Panduan Presensi -->
      <button 
        type="button" 
        onclick="openGuideModal()"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800/90 hover:bg-slate-700/90 text-cyan-300 border border-slate-700/80 text-xs font-semibold transition shrink-0 cursor-pointer shadow-sm"
        title="Lihat petunjuk scan QR dan solusi kendala kamera"
      >
        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <span>Panduan Presensi</span>
      </button>
    </div>

    <!-- ======================================================== -->
    <!-- 2. STATUS HASIL PRESENSI (JIKA ADA NOTIFIKASI BACKEND)   -->
    <!-- ======================================================== -->
    @if(session('presensi_sukses'))
      <div class="p-4 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-white backdrop-blur-md flex items-start justify-between gap-3 shadow-md animate-fade-in">
        <div class="flex items-start gap-3">
          <div class="w-8 h-8 rounded-xl bg-emerald-500 text-slate-950 flex items-center justify-center shrink-0 font-bold text-sm mt-0.5">
            ✓
          </div>
          <div class="space-y-0.5">
            <div class="text-xs font-bold text-emerald-300 flex items-center gap-1.5">
              <span>Presensi Berhasil Dicatat</span>
              <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-400/20 text-emerald-300 border border-emerald-400/30">
                {{ session('presensi_sukses.status_label') ?? 'Tepat Waktu' }}
              </span>
            </div>
            <div class="text-sm font-semibold text-white">
              {{ session('presensi_sukses.nama') }} <span class="text-slate-400 text-xs">({{ session('presensi_sukses.nim') }})</span>
            </div>
            @if(!empty(session('presensi_sukses.jarak')))
              <div class="text-[11px] text-emerald-200/90 pt-0.5">
                Verifikasi Geofence: {{ session('presensi_sukses.jarak') }}
              </div>
            @endif
          </div>
        </div>
        <span class="text-xs font-mono text-emerald-300 bg-slate-900/60 px-2.5 py-1 rounded-lg border border-emerald-500/30 shrink-0">
          {{ session('presensi_sukses.waktu') }}
        </span>
      </div>
    @endif

    @if(session('presensi_gagal'))
      <div class="p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-white backdrop-blur-md flex items-start gap-3 shadow-md animate-fade-in">
        <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold text-sm mt-0.5">
          ✕
        </div>
        <div class="space-y-0.5">
          <div class="text-xs font-bold text-rose-300">Presensi Belum Berhasil</div>
          <div class="text-xs text-rose-100 leading-relaxed font-medium">
            {{ session('presensi_gagal') }}
          </div>
        </div>
      </div>
    @endif

    <!-- ======================================================== -->
    <!-- 3. INFORMASI KEGIATAN SECARA RINGKAS DI ATAS SCANNER    -->
    <!-- ======================================================== -->
    @php
      $hadirCount = $kegiatan ? ($kegiatan->presensi_count ?? $kegiatan->presensi()->count()) : 0;
      $kuota = $kegiatan ? $kegiatan->kuota_peserta : 200;
      $isAktif = $kegiatan && $kegiatan->status_kegiatan === 'aktif';
      $hasCoords = $kegiatan && !empty($kegiatan->latitude) && !empty($kegiatan->longitude);
      $mapsUrl = $hasCoords 
        ? "https://www.google.com/maps?q={$kegiatan->latitude},{$kegiatan->longitude}"
        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($kegiatan->lokasi_nama ?? 'Indonesia');
    @endphp

    <section class="bg-[#0b1433]/85 backdrop-blur-md border border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm space-y-3">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
        
        <div class="space-y-1 min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Informasi Kegiatan</span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-semibold {{ $isAktif ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-slate-800 text-slate-400' }}">
              <span class="w-1.5 h-1.5 rounded-full {{ $isAktif ? 'bg-emerald-400' : 'bg-slate-400' }}"></span>
              {{ $isAktif ? 'Sesi Aktif' : 'Selesai' }}
            </span>
            <span class="text-xs text-slate-400">● {{ $kegiatan->kategori ?? 'Umum' }}</span>
          </div>

          <h2 class="text-base sm:text-lg font-bold text-white tracking-tight truncate" title="{{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan' }}">
            {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan aktif' }}
          </h2>
        </div>

        <div class="flex items-center gap-3 shrink-0 text-xs text-slate-300">
          <div class="text-right hidden sm:block">
            <div class="font-bold text-white font-mono">
              {{ $kegiatan ? substr($kegiatan->waktu_mulai, 0, 5) . ' - ' . substr($kegiatan->waktu_selesai ?? 'Selesai', 0, 5) . ' WIB' : '09:00 - 12:00 WIB' }}
            </div>
            <div class="text-[11px] text-slate-400">
              {{ $hadirCount }} / {{ $kuota }} Hadir
            </div>
          </div>

          <a 
            href="{{ $mapsUrl }}" 
            target="_blank" 
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-800/80 hover:bg-slate-700/80 text-slate-200 border border-slate-700/80 text-xs font-medium transition"
            title="Buka lokasi kegiatan di Google Maps"
          >
            <svg class="w-3.5 h-3.5 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span class="truncate max-w-[120px] sm:max-w-[160px]">{{ $kegiatan->lokasi_nama ?? 'Lokasi Acara' }}</span>
          </a>
        </div>

      </div>
    </section>

    <!-- ======================================================== -->
    <!-- 4. SCANNER QR CODE (FOKUS UTAMA HALAMAN)                  -->
    <!-- ======================================================== -->
    <section class="bg-[#0b1433]/90 backdrop-blur-md border border-slate-800/90 rounded-2xl p-4 sm:p-5 shadow-lg space-y-4">
      
      <!-- Status Bar Kamera & GPS -->
      <div class="flex items-center justify-between gap-2 text-xs">
        
        <!-- Status Kamera -->
        <div id="cameraStatusBadge" class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/90 border border-slate-800 text-slate-200 text-xs font-medium">
          <span id="cameraStatusDot" class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span id="cameraStatusText">Mempersiapkan Kamera...</span>
        </div>

        <!-- Status GPS -->
        <div id="gpsStatusContainer" class="flex items-center gap-2 px-3 py-1 rounded-full bg-slate-900/90 border border-slate-800 text-slate-300 text-xs font-medium">
          <span id="gpsIndicator" class="w-2 h-2 rounded-full bg-amber-400"></span>
          <span id="gpsStatusText">Mengunci GPS...</span>
        </div>

      </div>

      <!-- Kamera Viewport -->
      <div id="camera-container" class="relative w-full aspect-[4/3] max-h-[380px] rounded-xl bg-slate-950 overflow-hidden flex items-center justify-center border border-slate-800 shadow-inner">
        
        <!-- Target Elemen Video HTML5-QRCODE -->
        <div id="qr-reader" class="absolute inset-0 w-full h-full object-cover"></div>

        <!-- Placeholder Sebelum Kamera Terbuka -->
        <div id="cameraPlaceholder" class="flex flex-col items-center justify-center text-center p-6 space-y-2 pointer-events-none z-0">
          <div class="w-12 h-12 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 flex items-center justify-center">
            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <p class="text-xs text-slate-400">Arahkan kamera ke QR Code kegiatan</p>
        </div>

        <!-- Frame Sudut Rapi (Clean & Minimalist) -->
        <div class="absolute top-4 left-4 w-7 h-7 border-t-2 border-l-2 border-cyan-400 rounded-tl-md pointer-events-none z-10"></div>
        <div class="absolute top-4 right-4 w-7 h-7 border-t-2 border-r-2 border-cyan-400 rounded-tr-md pointer-events-none z-10"></div>
        <div class="absolute bottom-14 left-4 w-7 h-7 border-b-2 border-l-2 border-cyan-400 rounded-bl-md pointer-events-none z-10"></div>
        <div class="absolute bottom-14 right-4 w-7 h-7 border-b-2 border-r-2 border-cyan-400 rounded-br-md pointer-events-none z-10"></div>

        <!-- Garis Laser Scan Halus -->
        <div class="absolute left-6 right-6 h-[2px] bg-gradient-to-r from-transparent via-cyan-400/80 to-transparent animate-laser pointer-events-none z-10"></div>

        <!-- Kontrol Tombol di Bawah Kamera -->
        <div class="absolute bottom-3 inset-x-3 z-20 flex items-center justify-between">
          <div class="px-2.5 py-1 rounded-lg bg-slate-900/80 backdrop-blur-md text-[11px] font-medium text-slate-300 border border-slate-800">
            Posisikan QR di dalam bingkai
          </div>

          <div class="flex items-center gap-1.5">
            <!-- Tombol Switch Kamera Depan/Belakang -->
            <button 
              type="button" 
              id="btnSwitchCamera"
              onclick="switchCamera()"
              class="hidden px-2.5 py-1 rounded-lg bg-slate-900/90 hover:bg-slate-800 text-cyan-300 text-xs font-medium border border-slate-700/80 transition cursor-pointer"
              title="Ganti Lensa Kamera"
            >
              Putar
            </button>

            <!-- Tombol Flash Senter -->
            <button 
              type="button" 
              id="btnToggleFlash" 
              class="px-2.5 py-1 rounded-lg bg-slate-900/90 hover:bg-slate-800 text-amber-300 text-xs font-medium border border-slate-700/80 transition cursor-pointer"
              title="Nyalakan Senter"
            >
              <span id="textFlash">Flash</span>
            </button>
          </div>
        </div>

      </div>

      <!-- ======================================================== -->
      <!-- 5. ALTERNATIF INPUT MANUAL YANG RINGKAS                 -->
      <!-- ======================================================== -->
      <div class="pt-1">
        
        <!-- Toggle Tombol Form Manual -->
        <div class="flex items-center justify-between border-t border-slate-800/80 pt-3">
          <div class="text-xs text-slate-400">
            Kamera bermasalah?
          </div>

          <button 
            type="button" 
            onclick="toggleManualForm()" 
            class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 transition cursor-pointer inline-flex items-center gap-1"
          >
            <span id="textToggleManual">Buka Input NIM Manual</span>
            <svg id="iconToggleManual" class="w-3.5 h-3.5 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>
        </div>

        <!-- Form Manual (Collapsible / Default Tertutup Rapi) -->
        <form 
          id="formPresensi" 
          action="{{ route('presensi.store') }}" 
          method="POST" 
          class="hidden pt-3 space-y-3 transition-all"
        >
          @csrf
          <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">
          <input type="hidden" name="qr_token" id="inputQrToken" value="{{ $kegiatan->qr_token ?? '' }}">
          <input type="hidden" name="latitude" id="inputLatitude" value="">
          <input type="hidden" name="longitude" id="inputLongitude" value="">

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div class="space-y-1">
              <label class="block text-xs font-semibold text-slate-300">
                Nomor Induk Mahasiswa (NIM) <span class="text-rose-400">*</span>
              </label>
              <input 
                type="text" 
                name="nim"
                id="inputNim"
                required
                placeholder="Contoh: 2110511042"
                value="{{ old('nim', Auth::check() && Auth::user()->role === 'peserta' ? (Auth::user()->username ?? '') : '') }}"
                class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-xs font-medium text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition"
              />
            </div>

            <div class="space-y-1">
              <label class="block text-xs font-semibold text-slate-300">
                Nama Lengkap Peserta
              </label>
              <input 
                type="text" 
                name="nama"
                id="inputNama"
                placeholder="Contoh: Muhammad Zidan"
                value="{{ old('nama', Auth::check() ? Auth::user()->name : '') }}"
                class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-3.5 py-2.5 text-xs font-medium text-white placeholder-slate-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 focus:border-cyan-500 transition"
              />
            </div>
          </div>

          <button 
            type="submit" 
            id="btnSubmitManual"
            class="w-full bg-cyan-500 hover:bg-cyan-400 text-slate-950 text-xs font-bold py-2.5 rounded-xl transition cursor-pointer shadow-sm flex items-center justify-center gap-1.5"
          >
            <span>Kirim Presensi Mandiri</span>
          </button>
        </form>

      </div>

    </section>

  </div>

  <!-- ======================================================== -->
  <!-- MODAL: PANDUAN PRESENSI & BANTUAN KENDALA KAMERA         -->
  <!-- ======================================================== -->
  <div id="modalGuide" class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden transition-opacity">
    <div class="w-full max-w-lg bg-[#0b1433] border border-slate-700 rounded-2xl shadow-2xl p-5 sm:p-6 space-y-4 text-white">
      
      <div class="flex items-center justify-between pb-3 border-b border-slate-800">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-cyan-500/10 text-cyan-400 flex items-center justify-center font-bold text-sm">
            i
          </div>
          <div>
            <h3 class="text-sm font-bold text-white">Panduan & Bantuan Presensi</h3>
            <p class="text-[11px] text-slate-400">Petunjuk penggunaan scanner & pemecahan masalah</p>
          </div>
        </div>

        <button type="button" onclick="closeGuideModal()" class="text-slate-400 hover:text-white p-1 rounded-lg">
          ✕
        </button>
      </div>

      <div class="space-y-3.5 text-xs text-slate-300 max-h-[60vh] overflow-y-auto pr-1">
        <!-- Langkah Presensi -->
        <div class="space-y-2">
          <div class="font-bold text-cyan-400">Petunjuk Presensi QR:</div>
          <ol class="list-decimal list-inside space-y-1 pl-1 text-slate-300">
            <li>Izinkan akses kamera dan lokasi GPS saat diminta oleh browser.</li>
            <li>Arahkan kamera ke QR Code dinamis di layar utama / proyektor panitia.</li>
            <li>Sistem otomatis mendeteksi token QR dan mengunci verifikasi radius kegiatan.</li>
            <li>Konfirmasi kehadiran berhasil akan muncul di layar seketika.</li>
          </ol>
        </div>

        <!-- Bantuan Masalah -->
        <div class="space-y-2 pt-2 border-t border-slate-800">
          <div class="font-bold text-amber-300">Bantuan Jika Kamera Mengalami Kendala:</div>
          <div class="space-y-2">
            <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-0.5">
              <div class="font-semibold text-white">1. Izin Kamera Ditolak?</div>
              <p class="text-[11px] text-slate-400">Klik ikon setelan/gembok di URL bar browser Anda, pilih <strong>"Izinkan Kamera"</strong> dan muat ulang halaman.</p>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-0.5">
              <div class="font-semibold text-white">2. QR Code Sulit Terbaca?</div>
              <p class="text-[11px] text-slate-400">Gunakan tombol <strong>Flash</strong> untuk menerangi, atau sesuaikan jarak kamera sekitar 30 - 50 cm dari layar.</p>
            </div>
            <div class="p-2.5 rounded-xl bg-slate-900/80 border border-slate-800 space-y-0.5">
              <div class="font-semibold text-white">3. Kamera Rusak / Tidak Tersedia?</div>
              <p class="text-[11px] text-slate-400">Tutup panduan ini dan klik <strong>"Buka Input NIM Manual"</strong> pada halaman utama untuk mengisi NIM Anda.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="pt-2 flex justify-end">
        <button 
          type="button" 
          onclick="closeGuideModal()" 
          class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-white transition"
        >
          Tutup Panduan
        </button>
      </div>

    </div>
  </div>

@endsection

@section('scripts')
  <!-- Library HTML5-QRCODE CDN -->
  <script src="https://unpkg.com/html5-qrcode"></script>

  <script>
    function openGuideModal() {
      document.getElementById('modalGuide').classList.remove('hidden');
    }

    function closeGuideModal() {
      document.getElementById('modalGuide').classList.add('hidden');
    }

    function toggleManualForm() {
      const form = document.getElementById('formPresensi');
      const text = document.getElementById('textToggleManual');
      const icon = document.getElementById('iconToggleManual');

      const isHidden = form.classList.contains('hidden');
      if (isHidden) {
        form.classList.remove('hidden');
        text.textContent = 'Tutup Input Manual';
        icon.classList.add('rotate-180');
      } else {
        form.classList.add('hidden');
        text.textContent = 'Buka Input NIM Manual';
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
            if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-emerald-400";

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

      // Permintaan lokasi GPS otomatis saat buka halaman
      requestUserLocation();

      if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
          (position) => {
            inputLat.value = position.coords.latitude;
            inputLon.value = position.coords.longitude;
            if (gpsStatusText) gpsStatusText.textContent = "GPS Terkunci (50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2 h-2 rounded-full bg-emerald-400";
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
                if (confirm("Peringatan Radius:\n" + (msg || "Izin lokasi diperlukan untuk verifikasi posisi.") + "\n\nTetap kirim data presensi?")) {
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
          btnToggleFlash.className = "px-2.5 py-1 rounded-lg bg-amber-400 text-slate-950 font-bold text-xs transition cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash ON";
        } else {
          btnToggleFlash.className = "px-2.5 py-1 rounded-lg bg-slate-900/90 hover:bg-slate-800 text-amber-300 text-xs font-medium border border-slate-700/80 transition cursor-pointer";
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
            console.warn('Perangkat tidak mendukung torch:', err);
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

            cameraStatusDot.className = "w-2 h-2 rounded-full bg-emerald-400";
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
          cameraStatusDot.className = "w-2 h-2 rounded-full bg-emerald-400";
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
            currentCameraIndex = cameras.length - 1;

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
