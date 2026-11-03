<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $kegiatan->nama_kegiatan ?? 'Layar QR Proyektor' }} - QuickPresensi</title>

  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          animation: {
            'laser': 'scanLaser 3s ease-in-out infinite',
            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            scanLaser: {
              '0%, 100%': { top: '6%', opacity: '0.2' },
              '50%': { top: '90%', opacity: '0.8' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      user-select: none;
    }
    /* Pastikan gambar canvas QR Code selalu persegi sempurna dan tidak terdistorsi */
    #qrcode-canvas {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 100%;
    }
    #qrcode-canvas img, #qrcode-canvas canvas {
      display: block !important;
      margin: auto !important;
      max-width: 100% !important;
      max-height: 100% !important;
      aspect-ratio: 1 / 1 !important;
      object-fit: contain !important;
      border-radius: 12px;
    }
  </style>
</head>
<body class="bg-[#0a0f1c] text-white min-h-screen flex flex-col justify-between relative overflow-x-hidden antialiased selection:bg-cyan-500 selection:text-slate-950">

  <!-- ======================================================== -->
  <!-- AMBIENT GLOW EFFECTS PRESENTASI (LATAR BELAKANG MEWAH)   -->
  <!-- ======================================================== -->
  <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-blue-600/15 rounded-full blur-[140px] pointer-events-none"></div>
  <div class="absolute top-1/3 -right-32 w-[600px] h-[600px] bg-cyan-500/15 rounded-full blur-[160px] pointer-events-none"></div>
  <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[140px] pointer-events-none"></div>

  <!-- ======================================================== -->
  <!-- 1. TOPBAR HEADER PROYEKTOR                              -->
  <!-- ======================================================== -->
  <header class="w-full px-6 lg:px-12 py-4 flex items-center justify-between z-20 border-b border-white/10 bg-slate-950/50 backdrop-blur-md">
    
    <!-- Sisi Kiri: Logo & Status Live -->
    <div class="flex items-center gap-4">
      <a href="{{ route('kegiatan.index') }}" class="flex items-center gap-3 group">
        <div class="w-10 h-10 rounded-xl bg-white/10 p-1.5 border border-white/20 flex items-center justify-center shadow-inner group-hover:scale-105 transition">
          <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
        </div>
        <div>
          <span class="text-lg font-black tracking-tight text-white group-hover:text-cyan-400 transition">QuickPresensi</span>
          <span class="block text-[10px] font-bold text-cyan-400 tracking-wider uppercase">Live Presentation Mode</span>
        </div>
      </a>

      <!-- Live Broadcast Badge -->
      <div class="hidden sm:flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-950/70 border border-emerald-500/40 text-emerald-400 text-xs font-bold">
        <span id="liveStatusDot" class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
        <span id="liveStatusText">SIARAN PRESENSI AKTIF</span>
      </div>
    </div>

    <!-- Sisi Tengah: Jam Digital Proyektor -->
    <div class="hidden md:flex items-center gap-2 px-4 py-1.5 rounded-2xl bg-white/5 border border-white/10 text-slate-300 font-mono text-sm shadow-inner">
      <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
      </svg>
      <span id="digitalClock" class="font-bold tracking-widest text-white">00:00:00 WIB</span>
    </div>

    <!-- Sisi Kanan: Tombol Kontrol & Tombol Kembali -->
    <div class="flex items-center gap-2.5">
      <!-- Tombol Kembali (Keluar ke Halaman Sebelumnya / Dashboard) -->
      <button 
        type="button" 
        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('kegiatan.index') }}'; }"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white text-xs font-bold border border-white/15 transition cursor-pointer"
        title="Kembali ke halaman sebelumnya"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Kembali</span>
      </button>

      <!-- Tombol Jeda QR -->
      <button 
        type="button" 
        id="btnTogglePauseQR"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-slate-200 text-xs font-bold border border-white/15 transition cursor-pointer"
        title="Jeda perputaran QR Code"
      >
        <svg id="iconPause" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M10 15V9m4 6V9"/>
        </svg>
        <span id="textPauseBtn" class="hidden sm:inline">Jeda QR</span>
      </button>

      <!-- Tombol Kunci Sesi -->
      <button 
        type="button" 
        id="btnLockSession"
        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-xs font-bold border border-rose-500/30 transition cursor-pointer"
        title="Tutup & Kunci sesi presensi"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
        </svg>
        <span id="textLockBtn" class="hidden sm:inline">Kunci Sesi</span>
      </button>

      <!-- Tombol Fullscreen -->
      <button 
        type="button" 
        onclick="toggleFullscreen()"
        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 text-xs font-black shadow-lg shadow-cyan-400/25 hover:scale-105 active:scale-95 transition cursor-pointer"
        title="Buka / Tutup Layar Penuh (F11)"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
        </svg>
        <span class="hidden sm:inline">Layar Penuh</span>
      </button>
    </div>

  </header>

  <!-- ======================================================== -->
  <!-- 2. MAIN CENTER STAGE PRESENTASI (FULL PROJECTION VIEW)   -->
  <!-- ======================================================== -->
  <main class="flex-1 flex flex-col items-center justify-center px-4 sm:px-6 py-6 sm:py-8 text-center max-w-6xl mx-auto w-full z-10">
    
    <!-- Info Kegiatan Header & Jarak Rapih -->
    <div class="space-y-4 max-w-3xl mx-auto mb-8 sm:mb-10 text-center">
      <!-- Badge Kategori -->
      <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-cyan-950/80 border border-cyan-500/40 text-cyan-300 text-xs sm:text-sm font-bold backdrop-blur-md shadow-inner shadow-cyan-500/10">
        <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
        <span>{{ $kegiatan->kategori ?? 'Sidang & Seminar Akademik' }}</span>
      </div>

      <!-- Judul Kegiatan Raksasa Terbaca Jauh -->
      <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight drop-shadow-lg">
        {{ $kegiatan->nama_kegiatan ?? 'Seminar Nasional AI & Karir 2026' }}
      </h1>

      <!-- Meta Lokasi, Waktu & Panitia: Berada Rapi Tepat di Tengah (Center) -->
      <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 pt-1 text-xs sm:text-sm text-slate-300 font-medium">
        <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-xl backdrop-blur-sm shadow-sm">
          <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
          </svg>
          <span>{{ $kegiatan->lokasi_nama ?? 'Auditorium Utama Gd. Rektorat' }}</span>
        </div>

        <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-xl backdrop-blur-sm shadow-sm">
          <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
          </svg>
          <span>{{ $kegiatan ? \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') . ' WIB' : '09:00 - 12:00 WIB' }}</span>
        </div>

        <div class="inline-flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-xl backdrop-blur-sm shadow-sm">
          <svg class="w-4 h-4 text-cyan-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
          <span>{{ $kegiatan->panitia->name ?? 'Panitia Penyelenggara' }}</span>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- KOTAK QR CODE PERSEGI SEMPURNA (ASPECT-SQUARE PROPOSIONAL) -->
    <!-- ======================================================== -->
    <div class="relative inline-flex items-center justify-center my-4 sm:my-6">
      
      <!-- Frame Sudut Fokus Proyektor (Corner Brackets Pas Menempel di Kotak) -->
      <div id="qrCornerBrackets" class="absolute -inset-3 sm:-inset-4 pointer-events-none transition duration-300 z-10">
        <div class="absolute top-0 left-0 w-8 sm:w-10 h-8 sm:h-10 border-t-4 border-l-4 border-cyan-400 rounded-tl-2xl shadow-[0_0_12px_#22d3ee]"></div>
        <div class="absolute top-0 right-0 w-8 sm:w-10 h-8 sm:h-10 border-t-4 border-r-4 border-cyan-400 rounded-tr-2xl shadow-[0_0_12px_#22d3ee]"></div>
        <div class="absolute bottom-0 left-0 w-8 sm:w-10 h-8 sm:h-10 border-b-4 border-l-4 border-cyan-400 rounded-bl-2xl shadow-[0_0_12px_#22d3ee]"></div>
        <div class="absolute bottom-0 right-0 w-8 sm:w-10 h-8 sm:h-10 border-b-4 border-r-4 border-cyan-400 rounded-br-2xl shadow-[0_0_12px_#22d3ee]"></div>
      </div>

      <!-- Kotak Putih Tempat QR Code: Persegi Sempurna (aspect-square) -->
      <div 
        id="qrcode-display" 
        class="relative w-72 h-72 sm:w-[350px] sm:h-[350px] aspect-square shrink-0 bg-white rounded-3xl p-5 sm:p-6 shadow-[0_0_50px_rgba(6,182,212,0.25)] flex items-center justify-center border-4 border-white overflow-hidden transition-all duration-300"
      >
        <!-- Garis Animasi Laser Pemindai -->
        <div class="absolute inset-x-6 h-1 bg-gradient-to-r from-transparent via-cyan-500 to-transparent shadow-[0_0_15px_#06b6d4] animate-laser pointer-events-none z-10"></div>

        <!-- Kontainer Canvas QR Code (Dihasilkan oleh QRCode.js dengan Aspect Square) -->
        <div id="qrcode-canvas" class="w-full h-full aspect-square flex items-center justify-center"></div>

        <!-- Logo Overlay di Tengah QR Code -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-20">
          <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#0a0f1c] text-cyan-400 flex items-center justify-center shadow-xl border-4 border-white p-2">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
          </div>
        </div>
      </div>

      <!-- Tampilan Pengganti Saat Sesi Presensi Dikunci (aspect-square) -->
      <div 
        id="sessionLockedDisplay" 
        class="hidden relative w-72 h-72 sm:w-[350px] sm:h-[350px] aspect-square shrink-0 bg-rose-950/85 border-4 border-dashed border-rose-500/80 rounded-3xl flex flex-col items-center justify-center p-6 text-center space-y-3 shadow-2xl backdrop-blur-md"
      >
        <div class="w-16 h-16 rounded-3xl bg-rose-500/20 text-rose-400 flex items-center justify-center border border-rose-500/40">
          <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
          </svg>
        </div>
        <div class="space-y-1.5">
          <h2 class="text-lg sm:text-xl font-black text-white">
            Sesi Presensi Ditutup
          </h2>
          <p class="text-xs text-rose-300 font-medium max-w-xs mx-auto">
            QR Code telah dinonaktifkan oleh panitia. Terima kasih atas partisipasi Anda.
          </p>
        </div>
      </div>

    </div>

    <!-- ======================================================== -->
    <!-- COUNTDOWN TIMER AUTO-REFRESH BESAR                       -->
    <!-- ======================================================== -->
    <div class="w-full max-w-md space-y-2.5 mt-4 sm:mt-6">
      <div class="flex items-center justify-between text-xs sm:text-sm">
        <div class="flex items-center gap-2 font-bold text-cyan-300">
          <svg class="w-4 h-4 animate-spin text-cyan-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
          </svg>
          <span id="countdownText" class="tracking-wide">Berganti otomatis dalam 10s</span>
        </div>
        <span class="text-slate-400 text-xs">Anti-Fraud TOTP</span>
      </div>

      <!-- Bar Progress Countdown -->
      <div class="w-full bg-white/10 rounded-full h-3 overflow-hidden p-0.5 border border-white/15">
        <div id="countdownBar" class="bg-gradient-to-r from-cyan-400 to-blue-500 h-2 rounded-full w-full transition-all duration-1000 shadow-[0_0_10px_#22d3ee]"></div>
      </div>

      <p class="text-[11px] sm:text-xs text-slate-400">
        Arahkan kamera smartphone ke kode QR di atas untuk mencatat kehadiran Anda.
      </p>
    </div>

  </main>

  <!-- ======================================================== -->
  <!-- 3. BOTTOM BAR: STATISTIK & LIVE TICKER REAL-TIME        -->
  <!-- ======================================================== -->
  <footer class="w-full px-6 lg:px-12 py-4 bg-slate-950/60 border-t border-white/10 backdrop-blur-md z-20">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      
      <!-- Statistik Kehadiran -->
      <div class="flex items-center gap-4 shrink-0">
        <div class="text-left">
          <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Kehadiran</div>
          <div class="flex items-baseline gap-2">
            <span id="stat-total" class="text-2xl sm:text-3xl font-black text-white">{{ $totalHadir }}</span>
            <span class="text-sm font-bold text-slate-400">/ {{ $kegiatan->kuota_peserta ?? 200 }} Mahasiswa</span>
          </div>
        </div>

        <span id="stat-persentase" class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-extrabold text-xs sm:text-sm border border-emerald-500/30">
          ● {{ $persentase }}%
        </span>
      </div>

      <!-- Ticker Live Check-In Peserta Terakhir -->
      <div class="flex items-center gap-3 overflow-hidden">
        <span class="text-[11px] font-bold text-cyan-400 uppercase tracking-wider shrink-0 hidden sm:inline">Presensi Terbaru:</span>
        <div id="live-checkin-ticker" class="flex items-center gap-3 overflow-x-auto py-1">
          @forelse($liveCheckIns as $item)
            @php
              $nama = $item->mahasiswa->nama_lengkap ?? 'Peserta ' . $item->nim;
            @endphp
            <div class="flex items-center gap-2 px-3 py-1 rounded-xl bg-white/5 border border-white/10 text-xs shrink-0">
              <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
              <span class="font-bold text-white">{{ $nama }}</span>
              <span class="text-slate-400">({{ $item->nim }})</span>
            </div>
          @empty
            <span class="text-xs text-slate-400">Menunggu peserta pertama memindai QR code...</span>
          @endforelse
        </div>
      </div>

    </div>
  </footer>

  <!-- ======================================================== -->
  <!-- JAVASCRIPT: QR CODE GENERATOR, REALTIME CLOCK & POLLING  -->
  <!-- ======================================================== -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <script>
    // 1. Digital Clock WIB
    function updateClock() {
      const now = new Date();
      const hours = String(now.getHours()).padStart(2, '0');
      const minutes = String(now.getMinutes()).padStart(2, '0');
      const seconds = String(now.getSeconds()).padStart(2, '0');
      const clockEl = document.getElementById('digitalClock');
      if (clockEl) {
        clockEl.textContent = `${hours}:${minutes}:${seconds} WIB`;
      }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // 2. Fullscreen Toggle
    function toggleFullscreen() {
      if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch(() => {});
      } else {
        document.exitFullscreen().catch(() => {});
      }
    }

    // 3. Generator QR Code Dinamis Berskala Presisi (Persegi 1:1)
    const kegiatanId = "{{ $kegiatan->id_kegiatan ?? 1 }}";
    const initialToken = "{{ $kegiatan->qr_token ?? 'SEC-98A2F1' }}";
    
    // Ukuran pixel QR Code disesuaikan agar pas di dalam kontainer 350px / 288px
    const qrSize = window.innerWidth < 640 ? 240 : 290;

    const qrcodeContainer = document.getElementById("qrcode-canvas");
    let qrcodeObj = null;

    if (qrcodeContainer && typeof QRCode !== 'undefined') {
      qrcodeObj = new QRCode(qrcodeContainer, {
        text: `kegiatan_id=${kegiatanId}&token=${initialToken}`,
        width: qrSize,
        height: qrSize,
        colorDark: "#0a0f1c",
        colorLight: "#FFFFFF",
        correctLevel: QRCode.CorrectLevel.H
      });
    }

    function updateQrCode(token) {
      if (qrcodeObj) {
        qrcodeObj.clear();
        qrcodeObj.makeCode(`kegiatan_id=${kegiatanId}&token=${token}`);
      }
    }

    // 4. Kontrol Auto-Refresh Countdown (10 Detik)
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
          const randomToken = 'SEC-' + Math.random().toString(36).substring(2, 8).toUpperCase();
          updateQrCode(randomToken);
        }

        if (countdownText) {
          countdownText.textContent = `Berganti otomatis dalam ${secondsLeft.toString().padStart(2, '0')}s`;
        }
        if (countdownBar) {
          countdownBar.style.width = `${(secondsLeft / 10) * 100}%`;
        }
      }, 1000);
    }

    startCountdown();

    // Event Listener: Tombol Jeda QR
    if (btnTogglePauseQR) {
      btnTogglePauseQR.addEventListener('click', function() {
        if (isLocked) return;

        if (!isPaused) {
          isPaused = true;
          if (countdownInterval) {
            clearInterval(countdownInterval);
            countdownInterval = null;
          }
          if (textPauseBtn) textPauseBtn.textContent = 'Lanjut QR';
          btnTogglePauseQR.classList.remove('bg-white/10', 'text-slate-200');
          btnTogglePauseQR.classList.add('bg-amber-500/20', 'text-amber-300', 'border-amber-500/40');
          if (countdownText) countdownText.textContent = 'Perputaran QR Dijeda';
        } else {
          isPaused = false;
          startCountdown();
          if (textPauseBtn) textPauseBtn.textContent = 'Jeda QR';
          btnTogglePauseQR.classList.remove('bg-amber-500/20', 'text-amber-300', 'border-amber-500/40');
          btnTogglePauseQR.classList.add('bg-white/10', 'text-slate-200');
        }
      });
    }

    // Event Listener: Tombol Kunci Sesi
    if (btnLockSession) {
      btnLockSession.addEventListener('click', function() {
        if (isLocked) return;

        isLocked = true;
        isPaused = true;

        if (countdownInterval) {
          clearInterval(countdownInterval);
          countdownInterval = null;
        }

        if (qrcodeDisplay) qrcodeDisplay.classList.add('hidden');
        if (qrCornerBrackets) qrCornerBrackets.classList.add('hidden');
        if (sessionLockedDisplay) sessionLockedDisplay.classList.remove('hidden');

        if (liveStatusDot) liveStatusDot.className = 'w-2.5 h-2.5 rounded-full bg-rose-500';
        if (liveStatusText) liveStatusText.textContent = 'SESI PRESENSI DITUTUP';
        if (countdownText) countdownText.textContent = 'Sesi Telah Terkunci';
        if (countdownBar) {
          countdownBar.style.width = '100%';
          countdownBar.className = 'bg-rose-500 h-2 rounded-full w-full';
        }

        if (btnTogglePauseQR) {
          btnTogglePauseQR.disabled = true;
          btnTogglePauseQR.classList.add('opacity-40', 'cursor-not-allowed');
        }

        btnLockSession.disabled = true;
        btnLockSession.classList.add('opacity-60', 'cursor-not-allowed');
        if (textLockBtn) textLockBtn.textContent = 'Terkunci';
      });
    }

    // 5. Polling Real-Time Live Feed Kehadiran (Tiap 4 Detik)
    if (kegiatanId) {
      setInterval(async () => {
        try {
          const response = await fetch(`/api/live-feed/${kegiatanId}`);
          if (!response.ok) return;
          const data = await response.json();

          const totalEl = document.getElementById('stat-total');
          const persentaseEl = document.getElementById('stat-persentase');
          const tickerContainer = document.getElementById('live-checkin-ticker');

          if (totalEl) totalEl.textContent = data.total_hadir;
          if (persentaseEl) persentaseEl.textContent = `● ${data.persentase}%`;

          if (tickerContainer && data.recent && data.recent.length > 0) {
            tickerContainer.innerHTML = data.recent.map(item => `
              <div class="flex items-center gap-2 px-3 py-1 rounded-xl bg-white/5 border border-white/10 text-xs shrink-0 animate-fade-in">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span class="font-bold text-white">${item.nama}</span>
                <span class="text-slate-400">(${item.nim})</span>
              </div>
            `).join('');
          }
        } catch(err) {
          console.warn('Gagal memperbarui feed:', err);
        }
      }, 4000);
    }
  </script>

</body>
</html>
