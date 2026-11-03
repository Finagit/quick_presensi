@php
  if (!Auth::check()) {
      $targetUrl = route('login');
  } elseif (Auth::user()->role === 'admin') {
      $targetUrl = route('kegiatan.index');
  } else {
      $targetUrl = route('scanner.index');
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>QuickPresensi</title>
  
  <!-- Tailwind CSS via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            brand: {
              navy: '#0B1E48',
              blue: '#1E40AF',
              mint: '#6EE7B7',
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      -webkit-tap-highlight-color: transparent;
    }
  </style>
</head>
<body class="bg-[#0B1E48] text-white antialiased flex justify-center items-center min-h-screen p-4">

  <!-- Mobile Viewport Container (Maksimal 430px) -->
  <main class="w-full max-w-[430px] min-h-[500px] flex flex-col justify-between items-center text-center py-12 px-6 relative">

    <div></div>

    <!-- Center Content: Logo & Judul -->
    <div class="space-y-5 animate-pulse">
      <div class="w-24 h-24 rounded-3xl bg-white/10 backdrop-blur-md border border-white/20 text-[#6EE7B7] flex items-center justify-center mx-auto shadow-2xl shadow-emerald-500/10">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
        </svg>
      </div>

      <div class="space-y-1.5">
        <h1 class="text-3xl font-black text-white tracking-tight">QuickPresensi</h1>
        <p class="text-xs text-slate-300 font-medium max-w-[260px] mx-auto leading-relaxed">
          Sistem Absensi Mahasiswa Berbasis QR Dinamis & Geolocation
        </p>
      </div>
    </div>

    <!-- Bottom Indicator -->
    <div class="space-y-3 w-48">
      <div class="w-full bg-white/10 rounded-full h-1.5 overflow-hidden">
        <div id="splashProgressBar" class="bg-[#6EE7B7] h-1.5 rounded-full w-0 transition-all duration-[2000ms] ease-out"></div>
      </div>
      <p class="text-[11px] text-slate-400 font-medium">Memuat aplikasi...</p>
    </div>

  </main>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Animasi progress bar
      const bar = document.getElementById('splashProgressBar');
      if (bar) {
        setTimeout(() => {
          bar.style.width = '100%';
        }, 50);
      }

      // Sesuai kriteria: setTimeout selama 2000ms (2 detik) lalu redirect secara dinamis
      const destination = "{{ $targetUrl }}";
      setTimeout(function() {
        window.location.href = destination;
      }, 2000);
    });
  </script>

</body>
</html>

