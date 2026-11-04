@extends('layouts.app')

@section('title', 'KuickPresensi - Scanner Presensi Peserta')
@section('subtitle', 'Scanner & Presensi Mandiri')

@section('styles')
  <style>
    /* ======================================================== */
    /* KEYFRAMES ANIMASI PURE CSS BACKGROUND & SCANNER          */
    /* ======================================================== */
    @keyframes spinSlow {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }
    @keyframes spinReverse {
      from { transform: rotate(360deg); }
      to { transform: rotate(0deg); }
    }
    @keyframes pulseGlow {
      0%, 100% { opacity: 0.35; transform: scale(1); }
      50% { opacity: 0.75; transform: scale(1.05); }
    }
    @keyframes particleFloat1 {
      0%, 100% { transform: translateY(0px) translateX(0px); opacity: 0.3; }
      50% { transform: translateY(-26px) translateX(14px); opacity: 0.9; }
    }
    @keyframes particleFloat2 {
      0%, 100% { transform: translateY(0px) translateX(0px); opacity: 0.25; }
      50% { transform: translateY(-34px) translateX(-18px); opacity: 0.85; }
    }
    @keyframes particleFloat3 {
      0%, 100% { transform: translateY(0px) scale(0.9); opacity: 0.4; }
      50% { transform: translateY(-20px) scale(1.25); opacity: 0.95; }
    }
    @keyframes scanLaser {
      0%, 100% { top: 6%; opacity: 0.95; }
      50% { top: 92%; opacity: 0.95; }
    }

    .animate-spin-slow {
      animation: spinSlow 32s linear infinite;
    }
    .animate-spin-reverse {
      animation: spinReverse 26s linear infinite;
    }
    .animate-pulse-glow {
      animation: pulseGlow 6s ease-in-out infinite;
    }
    .animate-particle-1 {
      animation: particleFloat1 6.5s ease-in-out infinite;
    }
    .animate-particle-2 {
      animation: particleFloat2 8s ease-in-out 1.2s infinite;
    }
    .animate-particle-3 {
      animation: particleFloat3 5.5s ease-in-out 0.6s infinite;
    }
    .animate-scan-laser {
      animation: scanLaser 2.4s ease-in-out infinite;
    }

    .bg-radial-grid {
      background-image: radial-gradient(rgba(34, 211, 238, 0.22) 1.2px, transparent 1.2px);
      background-size: 22px 22px;
    }

    #qr-reader video {
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      border-radius: 1.25rem !important;
    }
    #qr-reader {
      border: none !important;
    }

    /* Hormati Pengaturan Pengguna: Reduced Motion */
    @media (prefers-reduced-motion: reduce) {
      .animate-spin-slow,
      .animate-spin-reverse,
      .animate-pulse-glow,
      .animate-particle-1,
      .animate-particle-2,
      .animate-particle-3,
      .animate-scan-laser {
        animation: none !important;
        transform: none !important;
      }
    }
  </style>
@endsection

@section('content')

  <!-- ======================================================== -->
  <!-- FULLSCREEN BACKGROUND VISUALS (NAVY GELAP & NEON CYBER)   -->
  <!-- ======================================================== -->
  <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
    
    <!-- Ambient Radial Light Blobs -->
    <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-gradient-to-br from-blue-700/25 via-cyan-600/15 to-transparent rounded-full blur-[110px] animate-pulse-glow"></div>
    <div class="absolute top-1/2 -right-32 w-[650px] h-[650px] bg-gradient-to-tl from-indigo-700/20 via-blue-600/15 to-transparent rounded-full blur-[120px]"></div>
    <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-cyan-500/12 rounded-full blur-[100px]"></div>

    <!-- Pola Radial Grid Cyber -->
    <div class="absolute top-12 left-10 w-64 h-64 bg-radial-grid opacity-25"></div>
    <div class="absolute bottom-12 right-10 w-72 h-72 bg-radial-grid opacity-20"></div>

    <!-- Lingkaran Abstrak 1 (Cahaya Biru Neon Berputar Lambat) -->
    <div class="absolute -top-40 -left-40 w-[650px] h-[650px] lg:w-[850px] lg:h-[850px] rounded-full border border-cyan-500/15 shadow-[0_0_80px_rgba(34,211,238,0.12)] animate-spin-slow">
      <div class="absolute top-0 left-1/3 w-48 h-1 bg-gradient-to-r from-transparent via-cyan-400 to-transparent blur-[1px]"></div>
      <div class="absolute bottom-16 right-1/4 w-52 h-1 bg-gradient-to-r from-transparent via-blue-400 to-transparent blur-[1px]"></div>
    </div>

    <!-- Lingkaran Abstrak 2 (Putaran Terbalik Dengan Aksen Biru Elektrik) -->
    <div class="absolute top-1/4 -right-44 w-[550px] h-[550px] lg:w-[750px] lg:h-[750px] rounded-full border border-blue-500/20 shadow-[0_0_90px_rgba(59,130,246,0.15)] animate-spin-reverse">
      <div class="absolute top-1/3 right-0 w-44 h-1.5 bg-gradient-to-r from-cyan-400 via-blue-500 to-transparent blur-[1px]"></div>
    </div>

    <!-- Lingkaran Abstrak 3 (Orbit Konsentrik di Tengah Layar) -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[420px] sm:w-[620px] h-[420px] sm:h-[620px] rounded-full border border-dashed border-cyan-400/15 animate-spin-slow"></div>

    <!-- Partikel Bercahaya Bergerak Perlahan -->
    <div class="absolute top-24 left-1/4 w-2.5 h-2.5 rounded-full bg-cyan-400/90 shadow-[0_0_12px_rgba(34,211,238,0.9)] animate-particle-1"></div>
    <div class="absolute top-1/2 right-1/4 w-3 h-3 rounded-full bg-blue-400/80 shadow-[0_0_14px_rgba(96,165,250,0.85)] animate-particle-2"></div>
    <div class="absolute bottom-32 left-1/5 w-2 h-2 rounded-full bg-cyan-300/85 shadow-[0_0_10px_rgba(103,232,249,0.9)] animate-particle-3"></div>
    <div class="absolute top-1/3 right-12 w-2 h-2 rounded-full bg-indigo-400/80 shadow-[0_0_10px_rgba(129,140,248,0.8)] animate-particle-1"></div>
  </div>

  <!-- ======================================================== -->
  <!-- KONTEN UTAMA PRESENSI (MAX-W-7XL BERSIH & TERPUSAT)     -->
  <!-- ======================================================== -->
  <div class="relative z-10 max-w-7xl mx-auto space-y-6">

    <!-- ======================================================== -->
    <!-- 1. BANNER SAPAAN PESERTA (DARK GLASSMORPHISM)           -->
    <!-- ======================================================== -->
    <section class="bg-[#07132e]/85 backdrop-blur-xl border border-cyan-500/25 rounded-3xl p-5 sm:p-7 text-white shadow-[0_15px_40px_rgba(2,6,23,0.7)] relative overflow-hidden">
      <!-- Glow Halus Internal -->
      <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-cyan-500/10 rounded-full blur-2xl pointer-events-none"></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        
        <div class="space-y-1.5 max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-400/10 border border-cyan-400/25 text-cyan-400 text-xs font-bold tracking-wide">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
            <span>PRESENSI DIGITAL KUICKPRESENSI</span>
          </div>

          <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
            Selamat Datang, <span class="text-cyan-400">{{ Auth::check() ? Auth::user()->name : 'Peserta' }}</span> 👋
          </h2>

          <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
            Sistem presensi cerdas berbasis <span class="text-cyan-400 font-semibold">QR Code Dinamis</span> & verifikasi <span class="text-emerald-400 font-semibold">Geofencing GPS</span>. Arahkan kamera atau gunakan input manual untuk mencatat kehadiran.
          </p>
        </div>

        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
          <div class="bg-slate-900/80 border border-slate-700/80 rounded-2xl px-4 py-3 text-left">
            <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Tanggal Sesi</div>
            <div class="text-xs sm:text-sm font-bold text-white mt-0.5">
              {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
            </div>
          </div>

          @auth
            <div class="bg-slate-900/80 border border-slate-700/80 rounded-2xl px-4 py-3 text-left">
              <div class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Status Akun</div>
              <div class="text-xs sm:text-sm font-bold text-cyan-400 mt-0.5 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>{{ ucfirst(Auth::user()->role) }}</span>
              </div>
            </div>
          @endauth
        </div>

      </div>
    </section>

    <!-- ======================================================== -->
    <!-- 2. STATUS HASIL PRESENSI (ALERT DINAMIS DARI BACKEND)   -->
    <!-- ======================================================== -->
    @if(session('presensi_sukses'))
      <section class="bg-gradient-to-r from-emerald-950/90 via-[#062c20]/90 to-emerald-950/90 border-2 border-emerald-400/60 rounded-3xl p-5 text-white shadow-[0_10px_35px_rgba(5,150,105,0.3)] space-y-3 relative overflow-hidden backdrop-blur-xl animate-fade-in">
        <div class="flex items-start justify-between gap-4">
          <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-emerald-500 text-slate-950 flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/30 font-black text-lg">
              ✓
            </div>
            <div class="space-y-1">
              <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-400/20 text-emerald-300 border border-emerald-400/40">
                ● {{ session('presensi_sukses.status_label') ?? 'Tepat Waktu' }}
              </span>
              <h3 class="text-lg font-extrabold text-white">Presensi Berhasil Diverifikasi!</h3>
              <p class="text-xs sm:text-sm text-emerald-100 font-medium">
                Nama: <strong class="text-white">{{ session('presensi_sukses.nama') }}</strong> 
                (NIM: <span class="font-mono text-cyan-300">{{ session('presensi_sukses.nim') }}</span>)
              </p>
            </div>
          </div>

          <div class="text-right shrink-0">
            <span class="text-xs font-mono font-bold text-emerald-300 bg-slate-950/80 px-3 py-1 rounded-xl border border-emerald-500/30 block">
              {{ session('presensi_sukses.waktu') }}
            </span>
          </div>
        </div>

        @if(!empty(session('presensi_sukses.jarak')))
          <div class="pt-2.5 border-t border-emerald-500/30 flex items-center justify-between text-xs text-emerald-200">
            <span class="flex items-center gap-2">
              <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
              <span>Verifikasi Lokasi: <strong>{{ session('presensi_sukses.jarak') }}</strong></span>
            </span>
            <span class="text-[10px] font-bold text-emerald-300 bg-emerald-500/20 px-2.5 py-0.5 rounded-full border border-emerald-400/30">
              Radius Valid
            </span>
          </div>
        @endif
      </section>
    @endif

    @if(session('presensi_gagal'))
      <section class="bg-gradient-to-r from-rose-950/90 via-[#360913]/90 to-rose-950/90 border-2 border-rose-500/60 rounded-3xl p-5 text-white shadow-[0_10px_35px_rgba(225,29,72,0.3)] space-y-2 relative overflow-hidden backdrop-blur-xl animate-fade-in">
        <div class="flex items-start gap-3.5">
          <div class="w-11 h-11 rounded-2xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-rose-500/30 font-black text-lg">
            ✕
          </div>
          <div class="space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-400/20 text-rose-300 border border-rose-400/40">
              Peringatan Validasi
            </span>
            <h3 class="text-lg font-bold text-white">Presensi Belum Berhasil</h3>
            <p class="text-xs sm:text-sm text-rose-200 leading-relaxed font-medium">
              {{ session('presensi_gagal') }}
            </p>
          </div>
        </div>
      </section>
    @endif

    <!-- ======================================================== -->
    <!-- 3. MAIN GRID (KOLOM KIRI: INFO & PANDUAN; KANAN: SCANNER)-->
    <!-- ======================================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

      <!-- ======================================================== -->
      <!-- KOLOM KIRI (5 KOLOM): INFORMASI ACARA & PANDUAN         -->
      <!-- ======================================================== -->
      <div class="lg:col-span-5 space-y-6">
        
        <!-- KARTU INFORMASI KEGIATAN AKTIF -->
        <section class="bg-[#07132e]/85 backdrop-blur-xl border border-cyan-500/25 rounded-3xl p-6 text-white shadow-[0_15px_35px_rgba(2,6,23,0.7)] space-y-4">
          
          <div class="flex items-center justify-between border-b border-slate-700/60 pb-3">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Informasi Kegiatan</span>
            
            @if($kegiatan && $kegiatan->status_kegiatan === 'aktif')
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/40 shadow-[0_0_15px_rgba(52,211,153,0.2)]">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Sesi Sedang Aktif
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-400 border border-slate-700">
                ● Sesi Selesai / Ditutup
              </span>
            @endif
          </div>

          <div class="space-y-1.5">
            <span class="inline-block px-3 py-1 rounded-lg text-[11px] font-bold bg-cyan-400/15 text-cyan-300 border border-cyan-400/30">
              {{ $kegiatan->kategori ?? 'Umum' }}
            </span>
            <h3 class="text-lg sm:text-xl font-bold text-white leading-snug">
              {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan yang diterbitkan' }}
            </h3>
          </div>

          <!-- Detail Jadwal & Lokasi -->
          <div class="space-y-3 pt-2 text-xs">
            <!-- Waktu -->
            <div class="flex items-center gap-3 bg-slate-900/60 p-3 rounded-2xl border border-slate-800">
              <div class="w-9 h-9 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                </svg>
              </div>
              <div>
                <div class="font-bold text-white text-sm">
                  {{ $kegiatan ? substr($kegiatan->waktu_mulai, 0, 5) . ' - ' . substr($kegiatan->waktu_selesai ?? 'Selesai', 0, 5) . ' WIB' : '09:00 - 12:00 WIB' }}
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5">
                  {{ $kegiatan && $kegiatan->tanggal_kegiatan ? \Carbon\Carbon::parse($kegiatan->tanggal_kegiatan)->isoFormat('dddd, D MMMM Y') : 'Jadwal Hari Ini' }}
                </div>
              </div>
            </div>

            <!-- Lokasi & Google Maps Link -->
            <div class="flex items-center justify-between gap-2 bg-slate-900/60 p-3 rounded-2xl border border-slate-800">
              <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center shrink-0">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                </div>
                <div class="truncate">
                  <div class="font-bold text-white truncate" title="{{ $kegiatan->lokasi_nama ?? 'Auditorium' }}">
                    {{ $kegiatan->lokasi_nama ?? 'Auditorium Gedung Rektorat Lt. 3' }}
                  </div>
                  <div class="text-[10px] text-slate-400">Lokasi Fisik Kegiatan</div>
                </div>
              </div>

              @php
                $hasCoords = $kegiatan && !empty($kegiatan->latitude) && !empty($kegiatan->longitude);
                $mapsUrl = $hasCoords 
                  ? "https://www.google.com/maps?q={$kegiatan->latitude},{$kegiatan->longitude}"
                  : "https://www.google.com/maps/search/?api=1&query=" . urlencode($kegiatan->lokasi_nama ?? 'Indonesia');
              @endphp
              <a 
                href="{{ $mapsUrl }}" 
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold {{ $hasCoords ? 'bg-cyan-500/20 text-cyan-300 hover:bg-cyan-500/30 border border-cyan-400/40 shadow-[0_0_15px_rgba(34,211,238,0.25)]' : 'bg-slate-800 text-slate-300 hover:bg-slate-700 border border-slate-700' }} transition shrink-0"
                title="Buka titik koordinat di Google Maps"
              >
                <svg class="w-3.5 h-3.5 {{ $hasCoords ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>{{ $hasCoords ? 'Maps' : 'Cari' }}</span>
              </a>
            </div>
          </div>

          <!-- Okupansi Kehadiran Realtime -->
          @php
            $hadirCount = $kegiatan ? ($kegiatan->presensi_count ?? $kegiatan->presensi()->count()) : 0;
            $kuota = $kegiatan ? $kegiatan->kuota_peserta : 200;
            $persenOkupansi = $kuota > 0 ? round(($hadirCount / $kuota) * 100) : 0;
          @endphp
          <div class="bg-slate-900/80 p-3.5 rounded-2xl border border-slate-800 space-y-2">
            <div class="flex items-center justify-between text-xs">
              <span class="text-slate-400 font-medium">Okupansi Kehadiran:</span>
              <span class="font-extrabold text-cyan-300 font-mono">{{ $hadirCount }} / {{ $kuota }} Hadir ({{ $persenOkupansi }}%)</span>
            </div>
            <div class="w-full bg-slate-950 rounded-full h-2.5 overflow-hidden p-0.5 border border-slate-800">
              <div class="bg-gradient-to-r from-blue-600 via-cyan-400 to-emerald-400 h-1.5 rounded-full transition-all duration-700 shadow-[0_0_10px_rgba(34,211,238,0.5)]" style="width: {{ min(100, $persenOkupansi) }}%;"></div>
            </div>
          </div>

        </section>

        <!-- PETUNJUK CARA SCAN QR (1-2-3-4) -->
        <section class="bg-[#07132e]/85 backdrop-blur-xl border border-cyan-500/25 rounded-3xl p-6 text-white shadow-[0_15px_35px_rgba(2,6,23,0.7)] space-y-3.5">
          <h4 class="text-xs font-bold text-cyan-400 uppercase tracking-wider flex items-center gap-2">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Petunjuk Presensi QR</span>
          </h4>

          <div class="space-y-3 text-xs text-slate-300">
            <div class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-lg bg-cyan-400/20 text-cyan-300 font-bold flex items-center justify-center shrink-0 text-xs border border-cyan-400/30">1</span>
              <p>Izinkan akses kamera dan lokasi GPS saat browser meminta izin.</p>
            </div>
            <div class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-lg bg-cyan-400/20 text-cyan-300 font-bold flex items-center justify-center shrink-0 text-xs border border-cyan-400/30">2</span>
              <p>Arahkan lensa kamera perangkat ke QR Code dinamis di layar utama / proyektor.</p>
            </div>
            <div class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-lg bg-cyan-400/20 text-cyan-300 font-bold flex items-center justify-center shrink-0 text-xs border border-cyan-400/30">3</span>
              <p>Sistem otomatis membaca token QR dan mengunci verifikasi radius posisi Anda.</p>
            </div>
            <div class="flex items-start gap-3">
              <span class="w-6 h-6 rounded-lg bg-cyan-400/20 text-cyan-300 font-bold flex items-center justify-center shrink-0 text-xs border border-cyan-400/30">4</span>
              <p>Jika kamera perangkat bermasalah, gunakan opsi <strong>Input Manual NIM</strong> di sebelah kanan.</p>
            </div>
          </div>
        </section>

        <!-- PANDUAN BANTUAN JIKA KAMERA BERMASALAH (ACCORDION) -->
        <section class="bg-[#07132e]/85 backdrop-blur-xl border border-cyan-500/25 rounded-3xl p-5 text-white shadow-[0_15px_35px_rgba(2,6,23,0.7)] space-y-3">
          <button 
            type="button" 
            onclick="toggleHelpBox()" 
            class="w-full flex items-center justify-between text-left text-xs font-bold text-white hover:text-cyan-300 transition cursor-pointer"
          >
            <span class="flex items-center gap-2.5">
              <span class="w-7 h-7 rounded-xl bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center justify-center shrink-0 font-bold">?</span>
              <span>Bantuan Jika Kamera Mengalami Kendala</span>
            </span>
            <svg id="arrowHelp" class="w-4 h-4 text-cyan-400 transform transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
            </svg>
          </button>

          <div id="contentHelp" class="hidden pt-3 border-t border-slate-700/60 text-xs text-slate-300 space-y-2.5">
            <div class="p-3 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-1">
              <div class="font-bold text-cyan-300">1. Izin Kamera Ditolak?</div>
              <p class="text-[11px] text-slate-400">Klik ikon gembok pada URL bar browser Anda, pilih <strong>"Izinkan Kamera"</strong> lalu muat ulang halaman.</p>
            </div>
            <div class="p-3 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-1">
              <div class="font-bold text-cyan-300">2. QR Code Sulit Terbaca?</div>
              <p class="text-[11px] text-slate-400">Nyalakan tombol <strong>Flash/Senter</strong> pada layar scanner atau atur jarak sekitar 30 - 50 cm dari layar proyektor.</p>
            </div>
            <div class="p-3 rounded-2xl bg-slate-900/80 border border-slate-800 space-y-1">
              <div class="font-bold text-cyan-300">3. Kamera Rusak / Tidak Tersedia?</div>
              <p class="text-[11px] text-slate-400">Gunakan formulir <strong>Input Presensi Manual</strong> dengan memasukkan NIM Anda. Kehadiran tetap sah.</p>
            </div>
          </div>
        </section>

      </div>

      <!-- ======================================================== -->
      <!-- KOLOM KANAN (7 KOLOM): SCANNER QR UTAMA & INPUT MANUAL  -->
      <!-- ======================================================== -->
      <div class="lg:col-span-7 space-y-6">
        
        <!-- ================= KAMERA SCANNER QR UTAMA ================= -->
        <section class="bg-[#07132e]/90 backdrop-blur-xl rounded-3xl p-5 sm:p-6 text-white shadow-[0_20px_50px_rgba(2,6,23,0.85)] border border-cyan-500/35 relative overflow-hidden">
          
          <!-- Ornamen Glow di Dalam Box Kamera -->
          <div class="absolute -top-16 -right-16 w-56 h-56 bg-cyan-500/15 rounded-full blur-3xl pointer-events-none"></div>

          <!-- Top Status Bar (Status Kamera & Status GPS) -->
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-3.5 border-b border-slate-700/60 mb-4 gap-2.5 relative z-10">
            
            <!-- Indikator Status Kamera -->
            <div id="cameraStatusBadge" class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-950/80 border border-slate-700/80 text-xs font-semibold text-slate-200 shadow-sm">
              <span id="cameraStatusDot" class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping"></span>
              <span id="cameraStatusText">Menghubungkan Kamera...</span>
            </div>

            <!-- Indikator Status GPS Anti-Curang -->
            <div id="gpsStatusContainer" class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-950/80 border border-slate-700/80 text-[11px] font-semibold text-slate-300 shadow-sm">
              <span id="gpsIndicator" class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
              <span id="gpsStatusText">Mengunci Sinyal GPS...</span>
            </div>

          </div>

          <!-- Viewport Kamera Scanner (Tajam, Persegi/Rasio Pas) -->
          <div id="camera-container" class="relative w-full aspect-square sm:aspect-[4/3] rounded-2xl bg-[#030712] overflow-hidden flex items-center justify-center border-2 border-cyan-500/30 shadow-[inset_0_0_40px_rgba(2,6,23,0.9)]">
            
            <!-- Elemen HTML5-QRCODE Video Target -->
            <div id="qr-reader" class="absolute inset-0 w-full h-full object-cover"></div>

            <!-- Background Texture Grid -->
            <div class="absolute inset-0 opacity-20 pointer-events-none bg-[radial-gradient(#22d3ee_1px,transparent_1px)] [background-size:18px_18px]"></div>

            <!-- Placeholder Saat Kamera Sedang Memuat -->
            <div id="cameraPlaceholder" class="flex flex-col items-center justify-center text-center p-6 space-y-3 pointer-events-none z-0">
              <div class="w-20 h-20 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center shadow-[0_0_25px_rgba(34,211,238,0.25)]">
                <svg class="w-10 h-10 text-cyan-400 animate-pulse" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                  <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                  <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                  <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h3v1h-3zM20 14h1v3h-1z"/>
                </svg>
              </div>
              <p class="text-xs font-semibold text-slate-300">Mempersiapkan sensor kamera pemindai...</p>
            </div>

            <!-- Neon Cyan Corner Brackets Glowing -->
            <div class="absolute top-5 left-5 w-10 h-10 border-t-2 border-l-2 border-cyan-400 rounded-tl-xl pointer-events-none shadow-[0_0_15px_rgba(34,211,238,0.8)] z-20"></div>
            <div class="absolute top-5 right-5 w-10 h-10 border-t-2 border-r-2 border-cyan-400 rounded-tr-xl pointer-events-none shadow-[0_0_15px_rgba(34,211,238,0.8)] z-20"></div>
            <div class="absolute bottom-16 left-5 w-10 h-10 border-b-2 border-l-2 border-cyan-400 rounded-bl-xl pointer-events-none shadow-[0_0_15px_rgba(34,211,238,0.8)] z-20"></div>
            <div class="absolute bottom-16 right-5 w-10 h-10 border-b-2 border-r-2 border-cyan-400 rounded-br-xl pointer-events-none shadow-[0_0_15px_rgba(34,211,238,0.8)] z-20"></div>

            <!-- Laser Scanner Line Cyan Berkilau -->
            <div class="absolute left-6 right-6 h-[2.5px] bg-gradient-to-r from-transparent via-cyan-400 to-transparent shadow-[0_0_20px_#22d3ee] animate-scan-laser pointer-events-none z-20"></div>

            <!-- Kontrol Overlay Bawah Kamera (Tombol Flash & Putar Kamera) -->
            <div class="absolute bottom-3.5 z-30 flex items-center justify-between gap-2 px-4 w-full">
              
              <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/90 backdrop-blur-md border border-cyan-500/30 text-[11px] font-bold text-white shadow-md">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>Posisikan QR di Kotak</span>
              </div>

              <div class="flex items-center gap-2">
                <!-- Tombol Putar / Ganti Kamera -->
                <button 
                  type="button" 
                  id="btnSwitchCamera"
                  onclick="switchCamera()"
                  class="hidden flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-900/90 hover:bg-slate-800 active:scale-95 backdrop-blur-md border border-cyan-500/30 text-cyan-300 text-[11px] font-bold shadow-md transition cursor-pointer"
                  title="Ganti Lensa Kamera"
                >
                  <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                  <span>Putar</span>
                </button>

                <!-- Tombol Flash Senter -->
                <button 
                  type="button" 
                  id="btnToggleFlash" 
                  class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-900/90 hover:bg-slate-800 active:scale-95 backdrop-blur-md border border-amber-400/40 text-amber-300 text-[11px] font-bold shadow-md transition-all duration-200 cursor-pointer"
                  title="Nyalakan Senter"
                >
                  <svg class="w-3.5 h-3.5 text-amber-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                  <span id="textFlash">Flash</span>
                </button>
              </div>

            </div>

          </div>

          <div class="mt-3.5 flex items-center justify-between text-[11px] text-slate-400 px-1">
            <span class="flex items-center gap-1.5">
              <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
              <span>Sensor Presensi KuickPresensi v2.0</span>
            </span>
            <span class="text-cyan-400 font-semibold font-mono">Batas Geofence: 50m</span>
          </div>

        </section>

        <!-- ================= KARTU INPUT PRESENSI MANUAL ================= -->
        <section class="bg-[#07132e]/85 backdrop-blur-xl border border-cyan-500/25 rounded-3xl p-6 text-white shadow-[0_15px_35px_rgba(2,6,23,0.7)] space-y-4">
          
          <div class="flex items-center justify-between border-b border-slate-700/60 pb-3">
            <div class="flex items-center gap-2.5">
              <div class="w-9 h-9 rounded-xl bg-cyan-500/10 border border-cyan-500/30 text-cyan-400 flex items-center justify-center font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </div>
              <div>
                <h3 class="text-sm font-bold text-white">Input Presensi Mandiri (Manual)</h3>
                <p class="text-[11px] text-slate-400">Alternatif jika kamera buram atau mengalami kendala</p>
              </div>
            </div>

            <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-cyan-400/15 text-cyan-300 border border-cyan-400/30">
              Jalur Cadangan
            </span>
          </div>

          <form action="{{ route('presensi.store') }}" method="POST" class="space-y-4" id="formPresensi">
            @csrf
            <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">
            <input type="hidden" name="qr_token" id="inputQrToken" value="{{ $kegiatan->qr_token ?? '' }}">
            <input type="hidden" name="latitude" id="inputLatitude" value="">
            <input type="hidden" name="longitude" id="inputLongitude" value="">

            <!-- Input NIM -->
            <div class="space-y-1.5">
              <label class="block text-xs font-bold text-slate-200">
                Nomor Induk Mahasiswa (NIM) <span class="text-rose-400">*</span>
              </label>
              <div class="relative">
                <input 
                  type="text" 
                  name="nim"
                  id="inputNim"
                  required
                  placeholder="Masukkan NIM Anda (contoh: 2110511042)"
                  value="{{ old('nim', Auth::check() && Auth::user()->role === 'peserta' ? (Auth::user()->username ?? '') : '') }}"
                  class="w-full bg-[#03081a] border border-slate-700/80 rounded-xl px-4 py-3 text-xs sm:text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/40 focus:border-cyan-400 transition"
                />
                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                  <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                  </svg>
                </div>
              </div>
            </div>

            <!-- Input Nama -->
            <div class="space-y-1.5">
              <label class="block text-xs font-bold text-slate-200">
                Nama Lengkap Peserta
              </label>
              <div class="relative">
                <input 
                  type="text" 
                  name="nama"
                  id="inputNama"
                  placeholder="Masukkan nama lengkap Anda (contoh: Muhammad Zidan)"
                  value="{{ old('nama', Auth::check() ? Auth::user()->name : '') }}"
                  class="w-full bg-[#03081a] border border-slate-700/80 rounded-xl px-4 py-3 text-xs sm:text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-cyan-500/40 focus:border-cyan-400 transition"
                />
                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">
                  <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                </div>
              </div>
            </div>

            <!-- Tombol Kirim Presensi Manual -->
            <button 
              type="submit" 
              id="btnSubmitManual"
              class="w-full bg-cyan-400 hover:bg-cyan-300 active:scale-[0.98] text-slate-950 text-xs sm:text-sm font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-[0_0_25px_rgba(34,211,238,0.35)] hover:shadow-[0_0_35px_rgba(34,211,238,0.5)] transition duration-200 cursor-pointer"
            >
              <svg class="w-4 h-4 text-slate-950 rotate-45 -mt-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
              </svg>
              <span>Kirim Data Presensi</span>
            </button>
          </form>

        </section>

      </div>

    </div>

  </div>

@endsection

@section('scripts')
  <!-- Library HTML5-QRCODE CDN -->
  <script src="https://unpkg.com/html5-qrcode"></script>

  <script>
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
          if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-rose-500";
          if (onError) onError({ message: "Geolocation tidak didukung browser" });
          return;
        }

        if (gpsStatusText) gpsStatusText.textContent = "Mengunci Sinyal GPS...";
        if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping";

        navigator.geolocation.getCurrentPosition(
          (position) => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            inputLat.value = lat;
            inputLon.value = lon;

            if (gpsStatusText) gpsStatusText.textContent = "GPS Terkunci (Radius 50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-emerald-400";

            if (onSuccess) onSuccess(lat, lon);
          },
          (error) => {
            let errorMsg = "GPS Belum Terkunci.";
            if (error.code === error.PERMISSION_DENIED) {
              errorMsg = "Izin GPS Ditolak Browser.";
            } else if (error.code === error.TIMEOUT) {
              errorMsg = "Pencarian GPS Timeout.";
            }

            if (gpsStatusText) gpsStatusText.textContent = errorMsg;
            if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-rose-500";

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

      // Perbarui posisi GPS jika pengguna bergerak
      if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
          (position) => {
            inputLat.value = position.coords.latitude;
            inputLon.value = position.coords.longitude;
            if (gpsStatusText) gpsStatusText.textContent = "GPS Terkunci (Radius 50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-emerald-400";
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
          // Jika koordinat belum terisi otomatis, coba minta lagi sebelum submit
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
          btnToggleFlash.className = "flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-400 text-slate-950 font-bold text-[11px] shadow-lg shadow-amber-400/50 transition-all duration-200 cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash ON";
        } else {
          btnToggleFlash.className = "flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-slate-900/90 hover:bg-slate-800 active:scale-95 backdrop-blur-md border border-amber-400/40 text-amber-300 text-[11px] font-bold shadow-md transition-all duration-200 cursor-pointer";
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

        cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping";
        cameraStatusText.textContent = "Menghubungkan Kamera...";

        html5QrCode.start(
          cameraId,
          config,
          (decodedText) => {
            // Jeda scanner sesaat agar tidak scan double
            try { html5QrCode.pause(true); } catch(e){}

            cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse";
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
                const userNim = prompt("QR Code Berhasil Terbaca! ✨\nMasukkan NIM Anda untuk memverifikasi kehadiran:", "");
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

            // Jika koordinat GPS sudah tersedia
            if (inputLat.value && inputLon.value) {
              proceed();
            } else {
              requestUserLocation(
                () => { proceed(); },
                (err, msg) => {
                  proceed(); // Lanjut submit, backend yang akan memverifikasi geofencing
                }
              );
            }
          },
          (errorMessage) => {}
        )
        .then(() => {
          cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-emerald-400";
          cameraStatusText.textContent = "Kamera Aktif & Memindai";
          if (cameraPlaceholder) cameraPlaceholder.style.display = 'none';
        })
        .catch((err) => {
          console.warn("Gagal membuka kamera:", err);
          cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-rose-500";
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
            currentCameraIndex = cameras.length - 1; // Prioritaskan kamera belakang

            if (cameras.length > 1 && btnSwitchCamera) {
              btnSwitchCamera.classList.remove('hidden');
            }

            startCamera(cameras[currentCameraIndex].id);
          } else {
            cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-rose-500";
            cameraStatusText.textContent = "Tidak Ada Kamera Terdeteksi";
          }
        }).catch(err => {
          cameraStatusDot.className = "w-2.5 h-2.5 rounded-full bg-rose-500";
          cameraStatusText.textContent = "Izin Kamera Ditolak Browser";
        });
      }
    });

    // Toggle Bantuan Troubleshooting
    function toggleHelpBox() {
      const content = document.getElementById('contentHelp');
      const arrow = document.getElementById('arrowHelp');
      content.classList.toggle('hidden');
      arrow.classList.toggle('rotate-180');
    }
  </script>
@endsection
