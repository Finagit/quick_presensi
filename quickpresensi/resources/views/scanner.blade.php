@extends('layouts.app')

@section('title', 'QuickPresensi - Scanner')
@section('subtitle', 'Scanner')

@section('content')
  <!-- ======================================================== -->
  <!-- 1. CARD INFO KEGIATAN AKTIF                             -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100/80 relative overflow-hidden">
    <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-slate-50 pointer-events-none"></div>

    <div class="relative z-10 space-y-2">
      <!-- Status & Waktu Pill -->
      <div class="flex items-center justify-between">
        @if($kegiatan && $kegiatan->status_kegiatan === 'aktif')
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#D1FAE5] text-[#059669]">
            <span class="w-1.5 h-1.5 rounded-full bg-[#059669] animate-pulse"></span>
            Berlangsung
          </span>
        @else
          <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
            Selesai / Nonaktif
          </span>
        @endif

        <div class="flex items-center gap-1 text-xs text-slate-500 font-medium">
          <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
          </svg>
          <span>
            {{ $kegiatan ? \Carbon\Carbon::parse($kegiatan->waktu_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($kegiatan->waktu_selesai)->format('H:i') . ' WIB' : '09:00 - 12:00 WIB' }}
          </span>
        </div>
      </div>

      <!-- Judul Acara -->
      <h2 class="text-base font-bold text-[#0B1E48] leading-snug">
        {{ $kegiatan->nama_kegiatan ?? 'Belum ada kegiatan aktif' }}
      </h2>

      <!-- Lokasi & Sesi -->
      <div class="flex items-center gap-1.5 text-xs text-slate-500">
        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span class="truncate">{{ $kegiatan->lokasi_nama ?? 'Auditorium Gedung Rektorat Lt. 3' }}</span>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 2. CAMERA SCANNER CONTAINER                             -->
  <!-- ======================================================== -->
  <section class="bg-[#1E2538] rounded-3xl p-3.5 text-white shadow-lg border border-slate-700/40 relative">
    
    <div id="camera-container" class="relative w-full aspect-square rounded-2xl bg-[#0F1422] overflow-hidden flex items-center justify-center border border-slate-700/50">
      
      <!-- Penampung Kamera html5-qrcode -->
      <div id="qr-reader" class="absolute inset-0 w-full h-full object-cover"></div>

      <!-- Pola Grid Background -->
      <div class="absolute inset-0 opacity-15 pointer-events-none bg-[radial-gradient(#60A5FA_1px,transparent_1px)] [background-size:16px_16px]"></div>

      <!-- Faint QR Code Placeholder -->
      <svg class="w-32 h-32 text-slate-600/50 pointer-events-none" fill="currentColor" viewBox="0 0 24 24">
        <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm13-2h3v2h-3v-2zm-5 0h2v2h-2v-2zm2 2h2v2h-2v-2zm3 2h2v2h-2v-2zm-5 2h2v2h-2v-2zm2 2h5v2h-5v-2z"/>
      </svg>

      <!-- Corner Brackets -->
      <div class="absolute top-6 left-6 w-8 h-8 border-t-2 border-l-2 border-[#5EEAD4] rounded-tl-md pointer-events-none"></div>
      <div class="absolute top-6 right-6 w-8 h-8 border-t-2 border-r-2 border-[#5EEAD4] rounded-tr-md pointer-events-none"></div>
      <div class="absolute bottom-12 left-6 w-8 h-8 border-b-2 border-l-2 border-[#5EEAD4] rounded-bl-md pointer-events-none"></div>
      <div class="absolute bottom-12 right-6 w-8 h-8 border-b-2 border-r-2 border-[#5EEAD4] rounded-br-md pointer-events-none"></div>

      <!-- Laser Scanner Line -->
      <div class="absolute left-6 right-6 h-[2px] bg-gradient-to-r from-transparent via-[#5EEAD4] to-transparent shadow-[0_0_12px_#5EEAD4] animate-scan-laser pointer-events-none"></div>

      <!-- Kontrol Bottom Overlay (Pill Instruksi & Tombol Flash) -->
      <div class="absolute bottom-3.5 z-10 flex items-center justify-between gap-2 px-3.5 w-full">
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-900/80 backdrop-blur-sm border border-slate-700/60 text-[11px] font-medium text-slate-200">
          <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
          <span>Arahkan kamera ke QR Code</span>
        </div>

        <!-- Tombol Flash Glassmorphism -->
        <button 
          type="button" 
          id="btnToggleFlash" 
          class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 active:scale-95 backdrop-blur-md border border-white/20 text-amber-300 text-[11px] font-semibold shadow-sm transition-all duration-200 cursor-pointer"
          title="Nyalakan / Matikan Senter"
        >
          <svg class="w-3.5 h-3.5 text-amber-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
          <span id="textFlash">Flash</span>
        </button>
      </div>
    </div>
  </section>

  <!-- ======================================================== -->
  <!-- 3. CONTAINER ILUSTRASI ABSENSI ESTETIK                  -->
  <!-- ======================================================== -->
  <div class="w-full overflow-hidden rounded-2xl shadow-sm border border-slate-200/80 bg-white p-2">
    <img 
      src="{{ asset('img/attendance-illustration.svg') }}" 
      alt="Ilustrasi Absensi" 
      class="w-full h-auto object-cover rounded-xl mt-4"
    />
  </div>

  <!-- ======================================================== -->
  <!-- 4. ALERT STATUS HASIL PRESENSI                           -->
  <!-- ======================================================== -->
  @if(session('presensi_sukses'))
    <section class="bg-white rounded-2xl p-3.5 shadow-sm border border-emerald-200 space-y-2.5 relative animate-fade-in">
      <div class="flex items-start justify-between">
        <div class="flex items-start gap-2.5">
          <div class="w-9 h-9 rounded-full bg-[#6EE7B7] flex items-center justify-center shrink-0 mt-0.5">
            <svg class="w-5 h-5 text-[#0B1E48]" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <div>
            <h3 class="text-sm font-extrabold text-[#0B1E48] leading-tight">Presensi Berhasil!</h3>
            <p class="text-xs text-slate-500 font-medium">{{ session('presensi_sukses.nama') }} • {{ session('presensi_sukses.nim') }}</p>
            @if(!empty(session('presensi_sukses.jarak')))
              <p class="text-[11px] text-emerald-600 font-semibold mt-0.5 flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Jarak: {{ session('presensi_sukses.jarak') }} (Radius Aman)
              </p>
            @endif
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between pt-1 border-t border-slate-50">
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-[#D1FAE5] text-[#059669]">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
          </svg>
          {{ session('presensi_sukses.status_label') ?? 'Tepat Waktu' }}
        </span>
        <span class="text-xs font-bold text-[#0B1E48] tracking-tight">{{ session('presensi_sukses.waktu') }}</span>
      </div>
    </section>
  @endif

  @if(session('presensi_gagal'))
    <section class="bg-red-50 rounded-2xl p-3.5 shadow-sm border border-red-200 text-red-700 text-xs font-semibold flex items-start gap-2.5 animate-fade-in">
      <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center shrink-0 mt-0.5">
        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
        </svg>
      </div>
      <div>
        <h4 class="font-bold text-red-800">Validasi Presensi Gagal</h4>
        <p class="text-red-700 text-[11px] font-medium leading-relaxed">{{ session('presensi_gagal') }}</p>
      </div>
    </section>
  @endif

  <!-- ======================================================== -->
  <!-- 5. KARTU INPUT MANUAL NIM & VERIFIKASI MANDIRI          -->
  <!-- ======================================================== -->
  <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100/90 space-y-3">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
          </svg>
        </div>
        <h3 class="text-sm font-bold text-[#0B1E48]">Input NIM & Verifikasi Mandiri</h3>
      </div>
      <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-[#E8EEFF] text-[#2563EB]">
        Khusus Peserta
      </span>
    </div>

    <p class="text-xs text-slate-400 font-normal leading-relaxed">
      Alternatif presensi manual jika kamera mengalami kendala.
    </p>

    <form action="{{ route('presensi.store') }}" method="POST" class="space-y-3" id="formPresensi">
      @csrf
      <input type="hidden" name="id_kegiatan" value="{{ $kegiatan->id_kegiatan ?? '' }}">
      <input type="hidden" name="qr_token" id="inputQrToken" value="{{ $kegiatan->qr_token ?? '' }}">
      <input type="hidden" name="latitude" id="inputLatitude" value="">
      <input type="hidden" name="longitude" id="inputLongitude" value="">

      <div class="space-y-1">
        <label class="block text-xs font-bold text-[#0B1E48]">NIM Mahasiswa <span class="text-rose-500">*</span></label>
        <div class="relative">
          <input 
            type="text" 
            name="nim"
            required
            placeholder="Masukkan NIM Anda (contoh: 2110511042)"
            value="{{ old('nim') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
          />
          <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="space-y-1">
        <label class="block text-xs font-bold text-[#0B1E48]">Nama Mahasiswa</label>
        <div class="relative">
          <input 
            type="text" 
            name="nama"
            placeholder="Masukkan Nama Mahasiswa (contoh: Zidan)"
            value="{{ old('nama') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
          />
          <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
          </div>
        </div>
      </div>

      <button 
        type="submit" 
        id="btnSubmitManual"
        class="w-full bg-[#0B1E48] hover:bg-[#132d69] active:scale-[0.98] text-white text-sm font-bold py-3.5 rounded-xl flex items-center justify-center gap-2 shadow-md shadow-blue-950/20 transition duration-150"
      >
        <svg class="w-4 h-4 text-white rotate-45 -mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
        </svg>
        Kirim Presensi
      </button>
    </form>
  </section>
@endsection

@section('scripts')
  <script src="https://unpkg.com/html5-qrcode"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const presensiForm = document.getElementById('formPresensi');
      const nimInput = document.querySelector('input[name="nim"]');
      const tokenInput = document.getElementById('inputQrToken');
      const inputLat = document.getElementById('inputLatitude');
      const inputLon = document.getElementById('inputLongitude');

      const gpsStatusText = document.getElementById('gps-status-text');
      const gpsIndicator = document.getElementById('gps-indicator');

      // ========================================================
      // 1. FUNGSI SENSOR GPS (OTOMATIS DI LATAR BELAKANG)
      // ========================================================
      function requestUserLocation(onSuccess, onError) {
        if (!navigator.geolocation) {
          if (gpsStatusText) gpsStatusText.textContent = "Browser tidak mendukung GPS";
          if (onError) onError({ message: "Geolocation tidak didukung" });
          return;
        }

        if (gpsStatusText) gpsStatusText.textContent = "Mengunci koordinat GPS...";
        if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-amber-400 animate-ping";

        navigator.geolocation.getCurrentPosition(
          (position) => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;

            inputLat.value = lat;
            inputLon.value = lon;

            if (gpsStatusText) gpsStatusText.textContent = "Anti-Curang: GPS Aktif (Batas 50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse";

            if (onSuccess) onSuccess(lat, lon);
          },
          (error) => {
            let errorMsg = "Gagal mengambil lokasi GPS.";
            if (error.code === error.PERMISSION_DENIED) {
              errorMsg = "Akses lokasi ditolak! Izin GPS wajib diaktifkan untuk presensi.";
            } else if (error.code === error.TIMEOUT) {
              errorMsg = "Waktu pencarian sinyal GPS habis.";
            }

            if (gpsStatusText) gpsStatusText.textContent = "Anti-Curang: Akses GPS Ditolak / Nonaktif";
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

      // Otomatisasi: Mengambil lokasi GPS di latar belakang saat halaman dimuat
      requestUserLocation();

      // Terus perbarui koordinat di latar belakang jika perangkat berpindah posisi
      if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
          (position) => {
            inputLat.value = position.coords.latitude;
            inputLon.value = position.coords.longitude;
            if (gpsStatusText) gpsStatusText.textContent = "Anti-Curang: GPS Aktif (Batas 50m)";
            if (gpsIndicator) gpsIndicator.className = "w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse";
          },
          (err) => {},
          { enableHighAccuracy: true, maximumAge: 10000 }
        );
      }

      // ========================================================
      // 2. SUBMIT FORM MANUAL NIM (VERIFIKASI GPS OTOMATIS)
      // ========================================================
      if (presensiForm) {
        presensiForm.addEventListener('submit', function(e) {
          // Jika koordinat belum terisi otomatis, minta ulang sebelum submit
          if (!inputLat.value || !inputLon.value) {
            e.preventDefault();
            requestUserLocation(
              () => {
                presensiForm.submit();
              },
              (err, msg) => {
                alert(`Peringatan Anti-Curang:\n${msg || 'Izin lokasi wajib diaktifkan.'}`);
              }
            );
          }
        });
      }

      // ========================================================
      // 3. SCANNER KAMERA REAL-TIME (HTML5-QRCODE + GPS OTOMATIS)
      // ========================================================
      const qrReaderElement = document.getElementById('qr-reader');
      const btnToggleFlash = document.getElementById('btnToggleFlash');
      const textFlash = document.getElementById('textFlash');
      let isFlashOn = false;

      function updateFlashUI(active) {
        if (!btnToggleFlash) return;
        if (active) {
          btnToggleFlash.className = "flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-400 text-slate-950 font-bold text-[11px] shadow-md shadow-amber-400/30 transition-all duration-200 cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash ON";
        } else {
          btnToggleFlash.className = "flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 active:scale-95 backdrop-blur-md border border-white/20 text-amber-300 text-[11px] font-semibold shadow-sm transition-all duration-200 cursor-pointer";
          if (textFlash) textFlash.textContent = "Flash";
        }
      }

      if (btnToggleFlash) {
        btnToggleFlash.addEventListener('click', async function() {
          try {
            isFlashOn = !isFlashOn;
            let applied = false;

            // 1. Coba lewat MediaStreamTrack langsung dari video element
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

            // 2. Jika belum berhasil, coba via html5QrCode.applyVideoConstraints
            if (!applied && typeof html5QrCode !== 'undefined' && html5QrCode.isScanning) {
              await html5QrCode.applyVideoConstraints({
                advanced: [{ torch: isFlashOn }]
              });
              applied = true;
            }

            updateFlashUI(isFlashOn);
          } catch(err) {
            console.warn('Perangkat/browser tidak mendukung flash senter:', err);
            alert('Fitur Flash/Senter tidak didukung pada browser atau perangkat kamera ini.');
            isFlashOn = false;
            updateFlashUI(false);
          }
        });
      }

      if (qrReaderElement && typeof Html5Qrcode !== 'undefined') {
        const html5QrCode = new Html5Qrcode("qr-reader");
        const config = { fps: 10, qrbox: { width: 220, height: 220 } };

        Html5Qrcode.getCameras().then(cameras => {
          if (cameras && cameras.length) {
            const cameraId = cameras[cameras.length - 1].id;
            html5QrCode.start(
              cameraId, 
              config, 
              (decodedText) => {
                // Jeda scanner sementara agar tidak scan berulang kali
                html5QrCode.pause(true);

                // Parse QR Code payload
                let tokenScanned = decodedText;
                let nimScanned = nimInput ? nimInput.value.trim() : '';

                try {
                  const data = JSON.parse(decodedText);
                  if (data.token) tokenScanned = data.token;
                  if (data.nim && !nimScanned) nimScanned = data.nim;
                } catch(e) {
                  if (decodedText.includes('token=')) {
                    tokenScanned = decodedText;
                  }
                }

                if (tokenInput) tokenInput.value = tokenScanned;

                // Logika Submit dengan Koordinat GPS Otomatis
                const proceedSubmit = () => {
                  if (!nimScanned) {
                    const userNim = prompt("QR Code Berhasil Terbaca!\nMasukkan NIM Anda untuk memverifikasi presensi:");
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

                // Jika koordinat GPS sudah terkunci otomatis di background
                if (inputLat.value && inputLon.value) {
                  proceedSubmit();
                } else {
                  // Jika belum terkunci, ambil koordinat sekarang secara otomatis
                  requestUserLocation(
                    () => {
                      proceedSubmit();
                    },
                    (err, msg) => {
                      alert(`Peringatan Anti-Curang:\n${msg || 'Lokasi tidak dapat dideteksi. Pastikan izin GPS aktif.'}`);
                      setTimeout(() => { try { html5QrCode.resume(); } catch(err){} }, 2000);
                    }
                  );
                }
              },
              (errorMessage) => {}
            ).catch(err => {
              console.log('Kamera scanner tidak aktif atau belum diizinkan:', err);
            });
          }
        }).catch(err => {
          console.log('Tidak dapat mengakses perangkat kamera:', err);
        });
      }
    });
  </script>
@endsection
