@extends('layouts.app')

@section('title', 'QuickPresensi - Layar QR Dinamis')
@section('subtitle', 'Layar Qr')

@section('content')
  <!-- ======================================================== -->
  <!-- 1. STATUS BAR TOP                                       -->
  <!-- ======================================================== -->
  <div class="flex items-center justify-between text-[11px] font-bold">
    <div class="flex items-center gap-1.5 text-slate-700">
      <span id="liveStatusDot" class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
      <span id="liveStatusText">SIARAN LANGSUNG PRESENSI</span>
    </div>
    <div class="flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#EEF2FF] text-[#4F46E5] border border-indigo-100">
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
      </svg>
      <span>Anti-Titip Absen Aktif</span>
    </div>
  </div>

  <!-- ======================================================== -->
  <!-- 2. CARD INFO ACARA                                      -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 relative">
    <div class="flex items-start justify-between">
      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#EEF2FF] text-[#2563EB]">
        {{ $kegiatan->kategori ?? 'Sidang & Seminar Akademik' }}
      </span>
      <div class="w-8 h-8 rounded-xl bg-[#EEF2FF] text-[#2563EB] flex items-center justify-center">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
        </svg>
      </div>
    </div>

    <h2 class="text-base font-bold text-[#0B1E48] mt-1.5 mb-2">
      {{ $kegiatan->nama_kegiatan ?? 'Seminar Nasional AI & Karir 2025' }}
    </h2>

    <div class="space-y-1.5">
      <div class="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg">
        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        <span class="font-medium">{{ $kegiatan->panitia->name ?? 'Panitia BEM Fasilkom' }}</span>
      </div>

      <div class="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg">
        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
        <span class="font-medium">{{ $kegiatan->lokasi_nama ?? 'Auditorium Utama' }}</span>
      </div>

      <div class="flex items-center gap-2 text-xs text-slate-600 bg-slate-50 px-3 py-1.5 rounded-lg">
        <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
        </svg>
        <span class="font-medium">
          {{ $kegiatan ? \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') . ' WIB' : '09:00 - 12:00 WIB' }}
        </span>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 3. MAIN DYNAMIC QR CODE DISPLAY CARD                    -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-3xl p-5 shadow-sm border border-slate-100 space-y-4">
    <div class="flex items-center justify-between text-xs font-semibold">
      <div class="flex items-center gap-1.5 text-indigo-600">
        <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        <span>Siklus Sinkronisasi: 10s</span>
      </div>
      <span class="px-2.5 py-0.5 rounded-full bg-[#EEF2FF] text-[#4F46E5] font-bold text-[11px] border border-indigo-100">
        Token: {{ $kegiatan->qr_token ?? 'SEC-98A2F1' }}
      </span>
    </div>

    <!-- Center Large QR Box Container -->
    <div id="qr-main-wrapper" class="relative flex items-center justify-center py-4">
      <div id="qrCornerBrackets" class="absolute w-[240px] h-[240px] pointer-events-none transition duration-300">
        <div class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-indigo-600 rounded-tl-lg"></div>
        <div class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-indigo-600 rounded-tr-lg"></div>
        <div class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-indigo-600 rounded-bl-lg"></div>
        <div class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-indigo-600 rounded-br-lg"></div>
      </div>

      <div id="qrcode-display" class="relative w-[210px] h-[210px] bg-white flex items-center justify-center p-2 rounded-2xl shadow-inner border border-slate-100 overflow-hidden transition duration-300">
        <!-- Kontainer Gambar QR Code Dinamis berbasis JavaScript -->
        <div id="qrcode-canvas" class="flex items-center justify-center"></div>

        <!-- Logo Overlay di Tengah (Graduation Cap) -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
          <div class="w-10 h-10 rounded-xl bg-[#0B1E48] text-white flex items-center justify-center shadow-md border-2 border-white">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Tampilan Pengganti Saat Sesi Presensi Dikunci (Hidden by default) -->
      <div id="sessionLockedDisplay" class="hidden relative w-[240px] h-[210px] bg-rose-50/90 border-2 border-dashed border-rose-300 rounded-2xl flex flex-col items-center justify-center p-4 text-center space-y-2.5 animate-fade-in shadow-inner">
        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shadow-sm">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
          </svg>
        </div>
        <div class="space-y-1">
          <h3 class="text-sm font-extrabold text-rose-700 leading-tight">
            Sesi Presensi Telah Ditutup
          </h3>
          <p class="text-[11px] text-rose-500 font-medium">
            QR Code dinonaktifkan. Mahasiswa tidak dapat memindai lagi.
          </p>
        </div>
      </div>
    </div>

    <!-- Countdown Timer Bar -->
    <div class="space-y-1.5 pt-1">
      <div class="flex items-center justify-between text-xs">
        <div class="flex items-center gap-1 font-bold text-indigo-600">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          <span id="countdownText">Berganti dalam 10s</span>
        </div>
        <span class="text-slate-400 font-medium">Auto-refresh 10s</span>
      </div>

      <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
        <div id="countdownBar" class="bg-indigo-600 h-2 rounded-full w-full transition-all duration-1000"></div>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 4. CARD TOTAL KEHADIRAN                                 -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-2.5">
    <div class="flex items-center justify-between text-xs font-bold text-slate-500">
      <span>TOTAL KEHADIRAN</span>
      <span id="stat-persentase" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 font-bold">
        ● {{ $persentase }}%
      </span>
    </div>

    <div class="flex items-baseline justify-between">
      <div>
        <span id="stat-total" class="text-3xl font-black text-[#0B1E48]">{{ $totalHadir }}</span>
        <span class="text-lg font-bold text-slate-400">/ {{ $kegiatan->kuota_peserta ?? 200 }}</span>
      </div>
      <span class="text-xs font-semibold text-slate-500">Mahasiswa Hadir</span>
    </div>

    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
      <div id="stat-progressbar" class="bg-[#0B1E48] h-2.5 rounded-full transition-all duration-500" style="width: {{ min(100, $persentase) }}%;"></div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 5. CARD LIVE CHECK-IN                                   -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="text-[#0B1E48]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
          </svg>
        </div>
        <h3 class="text-sm font-bold text-[#0B1E48]">Live Check-In</h3>
      </div>
      <span id="live-checkin-count" class="text-xs font-semibold text-slate-400">{{ $liveCheckIns->count() }} Terakhir</span>
    </div>

    <div id="live-checkin-container" class="space-y-1">
      @forelse($liveCheckIns as $item)
        @php
          $nama = $item->mahasiswa->nama_lengkap ?? 'Peserta';
          $inisial = strtoupper(substr($nama, 0, 2));
        @endphp
        <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-b-0">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
              {{ $inisial }}
            </div>
            <div>
              <h4 class="text-xs font-bold text-[#0B1E48]">{{ $nama }}</h4>
              <p class="text-[11px] text-slate-400">NIM {{ $item->nim }}</p>
            </div>
          </div>
          <div class="flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ \Carbon\Carbon::parse($item->waktu_hadir)->diffForHumans(null, true) }} lalu</span>
          </div>
        </div>
      @empty
        <p class="text-xs text-slate-400 text-center py-2">Belum ada peserta yang melakukan presensi.</p>
      @endforelse
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 6. SECTION KONTROL DISPLAY                              -->
  <!-- ======================================================== -->
  <section class="space-y-2.5 pt-1">
    <div class="flex items-center gap-2">
      <svg class="w-4 h-4 text-[#0B1E48]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
      </svg>
      <h3 class="text-xs font-bold text-[#0B1E48] uppercase tracking-wider">Kontrol Display</h3>
    </div>

    <div class="grid grid-cols-2 gap-2.5">
      <button 
        type="button" 
        onclick="toggleFullscreen()"
        class="flex items-center justify-center gap-2 py-3 rounded-xl bg-[#0B1E48] hover:bg-[#132d69] text-white text-xs font-bold shadow-md transition"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
        </svg>
        Layar Penuh
      </button>

      <button 
        type="button" 
        id="btnTogglePauseQR"
        class="flex items-center justify-center gap-2 py-3 rounded-xl bg-[#EEF2FF] hover:bg-indigo-100 text-[#4F46E5] text-xs font-bold border border-indigo-200/80 transition"
      >
        <svg id="iconPause" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M10 15V9m4 6V9"/>
        </svg>
        <span id="textPauseBtn">Jeda QR</span>
      </button>
    </div>

    <button 
      type="button" 
      id="btnLockSession"
      class="w-full flex items-center justify-center gap-2 py-3 rounded-xl bg-[#FEE2E2] hover:bg-red-200 text-[#DC2626] text-xs font-bold transition"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
      </svg>
      <span id="textLockBtn">Kunci Sesi</span>
    </button>
  </section>
@endsection

@section('scripts')
  <!-- Pustaka JavaScript Pembuat QR Code -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <script>
    function toggleFullscreen() {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(() => {});
      } else {
        document.exitFullscreen().catch(() => {});
      }
    }

    // ========================================================
    // 1. GENERATOR QR CODE DINAMIS
    // ========================================================
    // Teks percobaan sesuai instruksi: 'kegiatan_id=1&token=rahasia123'
    const qrTestPayload = "kegiatan_id=1&token=rahasia123";

    const qrcodeContainer = document.getElementById("qrcode-canvas");
    let qrcodeObj = null;

    if (qrcodeContainer && typeof QRCode !== 'undefined') {
      // Inisialisasi QRCode dengan tingkat koreksi kesalahan High (Level H)
      // agar ikon di tengah tidak mengganggu proses pemindaian
      qrcodeObj = new QRCode(qrcodeContainer, {
        text: qrTestPayload,
        width: 185,
        height: 185,
        colorDark: "#0B1E48",
        colorLight: "#FFFFFF",
        correctLevel: QRCode.CorrectLevel.H
      });
    }

    // Fungsi helper jika ingin memperbarui payload QR Code secara dinamis
    function updateQrCode(newText) {
      if (qrcodeObj) {
        qrcodeObj.clear();
        qrcodeObj.makeCode(newText);
      }
    }

    // ========================================================
    // 2. KONTROL AUTO-REFRESH, JEDA QR, DAN KUNCI SESI
    // ========================================================
    let secondsLeft = 10;
    let isPaused = false;
    let isLocked = false;
    let countdownInterval = null;

    const countdownText = document.getElementById('countdownText');
    const countdownBar = document.getElementById('countdownBar');
    const btnTogglePauseQR = document.getElementById('btnTogglePauseQR');
    const textPauseBtn = document.getElementById('textPauseBtn');
    const iconPause = document.getElementById('iconPause');
    const btnLockSession = document.getElementById('btnLockSession');
    const textLockBtn = document.getElementById('textLockBtn');
    const qrcodeDisplay = document.getElementById('qrcode-display');
    const qrCornerBrackets = document.getElementById('qrCornerBrackets');
    const sessionLockedDisplay = document.getElementById('sessionLockedDisplay');
    const liveStatusDot = document.getElementById('liveStatusDot');
    const liveStatusText = document.getElementById('liveStatusText');

    function startCountdown() {
      if (countdownInterval) clearInterval(countdownInterval);
      countdownInterval = setInterval(() => {
        if (isPaused || isLocked) return;

        secondsLeft--;
        if (secondsLeft <= 0) {
          secondsLeft = 10;
          // Perputaran token QR dinamis (TOTP)
        }

        if (countdownText) {
          countdownText.textContent = `Berganti dalam ${secondsLeft.toString().padStart(2, '0')}s`;
        }
        if (countdownBar) {
          countdownBar.style.width = `${(secondsLeft / 10) * 100}%`;
        }
      }, 1000);
    }

    // Jalankan auto-refresh awal
    startCountdown();

    // Event Listener: Tombol Jeda QR / Lanjut QR
    if (btnTogglePauseQR) {
      btnTogglePauseQR.addEventListener('click', function() {
        if (isLocked) return; // Tidak bisa diubah jika sesi sudah terkunci

        if (!isPaused) {
          // Aksi Jeda: Hentikan interval perputaran QR Code
          isPaused = true;
          if (countdownInterval) {
            clearInterval(countdownInterval);
            countdownInterval = null;
          }

          // Ubah tampilan tombol menjadi 'Lanjut QR'
          if (textPauseBtn) textPauseBtn.textContent = 'Lanjut QR';
          btnTogglePauseQR.classList.remove('bg-[#EEF2FF]', 'text-[#4F46E5]', 'border-indigo-200/80');
          btnTogglePauseQR.classList.add('bg-amber-50', 'text-amber-700', 'border-amber-300');

          if (iconPause) {
            iconPause.innerHTML = '<polygon points="8 6 18 12 8 18 8 6" fill="currentColor"/>';
          }
          if (countdownText) countdownText.textContent = 'Perputaran QR Dijeda';
        } else {
          // Aksi Lanjut: Jalankan kembali interval auto-refresh
          isPaused = false;
          startCountdown();

          // Kembalikan tampilan tombol menjadi 'Jeda QR'
          if (textPauseBtn) textPauseBtn.textContent = 'Jeda QR';
          btnTogglePauseQR.classList.remove('bg-amber-50', 'text-amber-700', 'border-amber-300');
          btnTogglePauseQR.classList.add('bg-[#EEF2FF]', 'text-[#4F46E5]', 'border-indigo-200/80');

          if (iconPause) {
            iconPause.innerHTML = '<circle cx="12" cy="12" r="10"/><path d="M10 15V9m4 6V9"/>';
          }
        }
      });
    }

    // Event Listener: Tombol Kunci Sesi
    if (btnLockSession) {
      btnLockSession.addEventListener('click', function() {
        if (isLocked) return;

        isLocked = true;
        isPaused = true;

        // 1. Hentikan auto-refresh secara permanen
        if (countdownInterval) {
          clearInterval(countdownInterval);
          countdownInterval = null;
        }

        // 2. Sembunyikan elemen gambar QR Code dan bingkai sudutnya
        if (qrcodeDisplay) qrcodeDisplay.classList.add('hidden');
        if (qrCornerBrackets) qrCornerBrackets.classList.add('hidden');

        // 3. Tampilkan pesan peringatan 'Sesi Presensi Telah Ditutup'
        if (sessionLockedDisplay) sessionLockedDisplay.classList.remove('hidden');

        // 4. Update status display atas dan countdown bar
        if (liveStatusDot) liveStatusDot.className = 'w-2 h-2 rounded-full bg-rose-500';
        if (liveStatusText) liveStatusText.textContent = 'SESI PRESENSI TELAH DITUTUP';
        if (countdownText) countdownText.textContent = 'Sesi Telah Terkunci';
        if (countdownBar) {
          countdownBar.style.width = '100%';
          countdownBar.className = 'bg-rose-500 h-2 rounded-full w-full transition-all duration-300';
        }

        // 5. Nonaktifkan kontrol tombol Jeda QR
        if (btnTogglePauseQR) {
          btnTogglePauseQR.disabled = true;
          btnTogglePauseQR.classList.add('opacity-40', 'cursor-not-allowed');
          if (textPauseBtn) textPauseBtn.textContent = 'Jeda QR';
        }

        // 6. Ubah tampilan tombol Kunci Sesi menjadi status nonaktif
        btnLockSession.disabled = true;
        btnLockSession.classList.remove('hover:bg-red-200');
        btnLockSession.classList.add('opacity-70', 'cursor-not-allowed', 'bg-slate-200', 'text-slate-600');
        if (textLockBtn) textLockBtn.textContent = 'Sesi Telah Terkunci';
      });
    }

    // ========================================================
    // 3. POLLING REAL-TIME LIVE FEED KEHADIRAN (TIAP 5 DETIK)
    // ========================================================
    const kegiatanId = "{{ $kegiatan->id_kegiatan ?? '' }}";
    if (kegiatanId) {
      setInterval(async () => {
        try {
          const response = await fetch(`/api/live-feed/${kegiatanId}`);
          if (!response.ok) return;
          const data = await response.json();

          // Update data statistik
          const totalEl = document.getElementById('stat-total');
          const persentaseEl = document.getElementById('stat-persentase');
          const progressEl = document.getElementById('stat-progressbar');
          const countEl = document.getElementById('live-checkin-count');
          const container = document.getElementById('live-checkin-container');

          if (totalEl) totalEl.textContent = data.total_hadir;
          if (persentaseEl) persentaseEl.textContent = `● ${data.persentase}%`;
          if (progressEl) progressEl.style.width = `${Math.min(100, data.persentase)}%`;
          if (countEl && data.recent) countEl.textContent = `${data.recent.length} Terakhir`;

          // Update daftar check-in terbaru
          if (container && data.recent && data.recent.length > 0) {
            container.innerHTML = data.recent.map(item => `
              <div class="flex items-center justify-between py-1.5 border-b border-slate-50 last:border-b-0 animate-fade-in">
                <div class="flex items-center gap-2.5">
                  <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center">
                    ${item.inisial}
                  </div>
                  <div>
                    <h4 class="text-xs font-bold text-[#0B1E48]">${item.nama}</h4>
                    <p class="text-[11px] text-slate-400">NIM ${item.nim}</p>
                  </div>
                </div>
                <div class="flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                  </svg>
                  <span>${item.waktu_ago}</span>
                </div>
              </div>
            `).join('');
          }
        } catch(err) {
          console.warn('Gagal memuat live-feed:', err);
        }
      }, 5000);
    }
  </script>
@endsection
