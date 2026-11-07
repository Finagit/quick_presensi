<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - QuickPresensi</title>
  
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
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Animasi CSS infinite scrolling gelombang secara horizontal */
    .waves {
      position: relative;
      width: 100%;
      height: 12vh;
      min-height: 80px;
      max-height: 140px;
    }

    .parallax > use {
      animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
    }
    .parallax > use:nth-child(1) {
      animation-delay: -2s;
      animation-duration: 7s;
    }
    .parallax > use:nth-child(2) {
      animation-delay: -3s;
      animation-duration: 10s;
    }
    .parallax > use:nth-child(3) {
      animation-delay: -4s;
      animation-duration: 13s;
    }
    .parallax > use:nth-child(4) {
      animation-delay: -5s;
      animation-duration: 20s;
    }

    @keyframes move-forever {
      0% {
        transform: translate3d(-90px, 0, 0);
      }
      100% { 
        transform: translate3d(85px, 0, 0);
      }
    }

    @media (max-width: 768px) {
      .waves {
        height: 70px;
        min-height: 70px;
      }
    }
  </style>
</head>
<body class="bg-[#0a0f1c] text-white overflow-x-hidden">

  <!-- Container Utama -->
  <div class="min-h-screen bg-[#0a0f1c] relative overflow-hidden flex flex-col font-sans w-full">

    <!-- Ambient Glow Visual -->
    <div class="absolute top-1/4 left-1/4 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-blue-600/15 rounded-full blur-[130px] pointer-events-none z-0"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-cyan-500/10 rounded-full blur-[130px] pointer-events-none z-0"></div>

    <!-- Navbar -->
    <header class="w-full px-4 sm:px-6 py-4 sm:py-6 flex justify-between items-center absolute top-0 z-50">
      <!-- Kiri: Logo QuickPresensi -->
      <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-2.5 text-xl sm:text-2xl font-black tracking-tight text-white hover:text-cyan-400 transition">
        <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-7 h-7 sm:w-8 sm:h-8 object-contain rounded-lg shrink-0">
        <span class="truncate">QuickPresensi</span>
      </a>

      <!-- Kanan: Tombol Login dan Register -->
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <button 
          type="button" 
          onclick="toggleLoginForm()"
          class="min-h-[40px] px-3.5 sm:px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold text-white bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md transition shadow-sm cursor-pointer"
        >
          Login
        </button>
        <a 
          href="{{ route('register') }}" 
          class="min-h-[40px] flex items-center justify-center px-3.5 sm:px-5 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-950 bg-cyan-400 hover:bg-cyan-300 shadow-lg shadow-cyan-400/25 hover:scale-105 active:scale-95 transition"
        >
          Register
        </a>
      </div>
    </header>

    <!-- Konten Utama (Grid) -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center pt-24 pb-8 z-10">
      
      <!-- Kolom Kiri (Teks): Badge bilingual, Judul H1 'QuickPresensi', dan paragraf penjelasan bilingual -->
      <div class="space-y-5 sm:space-y-6 text-left">
        <!-- Badge Bilingual -->
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-cyan-950/70 border border-cyan-500/30 text-cyan-300 text-xs sm:text-sm font-semibold backdrop-blur-md shadow-inner shadow-cyan-500/10">
          <span class="flex h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
          <span>✨ Next-Gen Attendance Solution</span>
        </div>

        <!-- Judul H1 'QuickPresensi' (Responsive font clamp untuk mencegah overflow di layar HP sempit) -->
        <h1 class="text-3xl sm:text-5xl lg:text-7xl font-black text-white tracking-tight leading-tight break-words">
          QuickPresensi
        </h1>

        <!-- Paragraf Penjelasan Bilingual -->
        <p class="text-sm sm:text-lg lg:text-xl text-slate-200 font-normal leading-relaxed max-w-xl">
          Sistem presensi pintar yang terintegrasi dengan <span class="text-cyan-300 font-medium">Seamless QR Code Scanning</span> dan <span class="text-sky-300 font-medium">Real-time Geolocation Tracking</span>. Cepat, akurat, dan <span class="text-white font-semibold">highly reliable</span> untuk mendigitalisasi kegiatan Anda.
        </p>

        <!-- Poin Fitur Tambahan -->
        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 pt-1 sm:pt-2">
          <span class="px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 flex items-center gap-1.5 backdrop-blur-sm">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Dynamic Anti-fraud QR
          </span>
          <span class="px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 flex items-center gap-1.5 backdrop-blur-sm">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Radius Geofencing
          </span>
          <span class="px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 flex items-center gap-1.5 backdrop-blur-sm">
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Instant Live Export
          </span>
        </div>
      </div>

      <!-- Kolom Kanan (Ilustrasi & Form) -->
      <div class="w-full flex justify-center lg:justify-end items-center relative min-h-[420px] sm:min-h-[460px]">

        <!-- 1. Illustration Box (Tampil Default) -->
        <div id="illustration-box" class="flex justify-center transition-all duration-500 w-full">
          <div class="w-full max-w-md p-6 sm:p-10 rounded-3xl bg-white/[0.05] border border-white/10 backdrop-blur-xl shadow-2xl flex flex-col items-center justify-center text-center relative overflow-hidden">
            
            <!-- Glow Internal -->
            <div class="absolute -top-16 -right-16 w-48 h-48 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Ilustrasi QR Code Bercahaya & Radar Laser -->
            <div class="relative mb-6">
              <div class="absolute inset-0 rounded-3xl bg-gradient-to-tr from-cyan-500 to-blue-600 blur-xl opacity-40 animate-pulse"></div>
              
              <div class="relative w-36 h-36 sm:w-40 sm:h-40 rounded-3xl bg-slate-900/80 border border-cyan-500/40 p-4 flex flex-col items-center justify-center shadow-2xl backdrop-blur-md">
                <!-- Laser Scanner Beam Animasi -->
                <div class="absolute inset-x-3 top-4 h-0.5 bg-gradient-to-r from-transparent via-cyan-400 to-transparent shadow-[0_0_12px_#06b6d4] animate-bounce"></div>

                <!-- SVG QR Icon Modern -->
                <svg class="w-20 h-20 text-cyan-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                </svg>

                <div class="mt-2 flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-cyan-950/80 border border-cyan-500/40 text-[10px] font-bold text-cyan-300">
                  <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                  <span>SCAN READY</span>
                </div>
              </div>
            </div>

            <h3 class="text-xl font-bold text-white tracking-tight">Presensi Digital Modern</h3>
            <p class="text-xs text-slate-300 mt-2 max-w-xs leading-relaxed">
              Tekan tombol di bawah atau tombol Login di navbar untuk membuka form masuk.
            </p>

            <button 
              type="button" 
              onclick="showLoginForm()"
              class="mt-6 px-6 py-2.5 rounded-xl bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-slate-950 font-bold text-xs shadow-lg shadow-cyan-500/25 hover:scale-105 active:scale-95 transition-all duration-200 cursor-pointer flex items-center gap-2"
            >
              <span>Buka Form Login</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- 2. Form Login Box (Glassmorphism, Tersembunyi Default) -->
        <div id="form-login-box" class="hidden transition-all duration-500 bg-white/10 backdrop-blur-md p-5 sm:p-8 rounded-2xl sm:rounded-3xl border border-white/20 w-full max-w-md shadow-2xl relative">
          
          <!-- Tombol X untuk Menutup -->
          <button 
            type="button" 
            onclick="hideLoginForm()"
            class="absolute top-4 right-4 p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 transition-colors cursor-pointer"
            title="Tutup Form"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>

          <!-- Judul Form -->
          <div class="mb-5">
            <h2 class="text-xl font-bold text-white tracking-tight">Masuk ke Akun</h2>
            <p class="text-xs text-slate-300 mt-0.5">Silakan pilih role dan isi kredensial Anda</p>
          </div>

          <!-- Pesan Status / Sukses -->
          @if(session('status'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/30 text-emerald-200 text-xs font-medium flex items-center gap-2">
              <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
              </svg>
              <span>{{ session('status') }}</span>
            </div>
          @endif

          <!-- Pesan Error -->
          @if(isset($errors) && $errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-500/20 border border-red-500/30 text-red-200 text-xs font-medium space-y-1">
              @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif

          <form action="{{ route('login.post') }}" method="POST" class="space-y-4" autocomplete="off">
            @csrf

            <!-- Tab Pilihan Role -->
            <input type="hidden" name="login_role" id="login_role" value="{{ old('login_role', 'peserta') }}">
            <div class="p-1 bg-white/5 rounded-xl flex items-center border border-white/10 shadow-inner">
              <button 
                type="button" 
                id="tab-peserta" 
                onclick="setRole('peserta')" 
                class="flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>Login Peserta</span>
              </button>
              <button 
                type="button" 
                id="tab-admin" 
                onclick="setRole('admin')" 
                class="flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer"
              >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Login Admin</span>
              </button>
            </div>

            <!-- Input Email -->
            <div class="space-y-1.5">
              <label class="block text-xs font-semibold text-slate-300">Email</label>
              <input 
                type="email" 
                name="email" 
                id="email"
                required 
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="off"
                class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition"
              />
            </div>

            <!-- Input Password -->
            <div class="space-y-1.5">
              <label class="block text-xs font-semibold text-slate-300">Password</label>
              <div class="relative">
                <input 
                  type="password" 
                  name="password" 
                  id="password"
                  required 
                  value=""
                  placeholder="••••••••"
                  autocomplete="new-password"
                  class="w-full pl-4 pr-11 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 transition"
                />
                <button 
                  type="button" 
                  onclick="togglePassword()"
                  class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-cyan-300 transition-colors cursor-pointer focus:outline-none"
                  aria-label="Tampilkan atau sembunyikan password"
                >
                  <!-- Ikon Mata Terbuka (Default saat password tersembunyi) -->
                  <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <!-- Ikon Mata Tertutup/Coret (Saat password terlihat) -->
                  <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Tombol Masuk -->
            <button 
              type="submit" 
              class="w-full py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-bold text-sm shadow-lg shadow-cyan-400/20 hover:scale-[1.02] active:scale-[0.98] transition duration-200 cursor-pointer"
            >
              Masuk
            </button>
          </form>

        </div>
      </div>

    </main>

    <!-- Footer Media Sosial Resmi QuickPresensi di Bagian Bawah Halaman Login -->
    <footer class="w-full relative z-20 px-4 pt-4 pb-2 mt-auto pointer-events-auto">
      <x-social-media title="Ikuti Media Sosial Kami" />
    </footer>

    <!-- SVG Bentuk Gelombang (Waves) di Bagian Bottom -->
    <div class="w-full overflow-hidden leading-none pointer-events-none z-0">
      <svg 
        class="waves w-full h-[70px] sm:h-[120px] -mb-1" 
        xmlns="http://www.w3.org/2000/svg" 
        xmlns:xlink="http://www.w3.org/1999/xlink" 
        viewBox="0 24 150 28" 
        preserveAspectRatio="none" 
        shape-rendering="auto"
      >
        <defs>
          <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax">
          <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(6, 182, 212, 0.10)" />
          <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(14, 165, 233, 0.18)" />
          <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(37, 99, 235, 0.25)" />
          <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(10, 15, 28, 0.85)" />
        </g>
      </svg>
    </div>

  </div>

  <!-- JavaScript Toggle Logika & Role -->
  <script>
    function showLoginForm() {
      const formBox = document.getElementById('form-login-box');
      const illuBox = document.getElementById('illustration-box');

      illuBox.classList.add('hidden');
      formBox.classList.remove('hidden');
    }

    function hideLoginForm() {
      const formBox = document.getElementById('form-login-box');
      const illuBox = document.getElementById('illustration-box');

      formBox.classList.add('hidden');
      illuBox.classList.remove('hidden');
    }

    function toggleLoginForm() {
      const formBox = document.getElementById('form-login-box');
      if (formBox.classList.contains('hidden')) {
        showLoginForm();
      } else {
        hideLoginForm();
      }
    }

    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeOpen = document.getElementById('eye-open');
      const eyeClosed = document.getElementById('eye-closed');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
      } else {
        passwordInput.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
      }
    }

    function setRole(role) {
      const hiddenInput = document.getElementById('login_role');
      hiddenInput.value = role;

      const tabPeserta = document.getElementById('tab-peserta');
      const tabAdmin = document.getElementById('tab-admin');

      if (role === 'admin') {
        tabAdmin.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer";
        tabPeserta.className = "flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer";
      } else {
        tabPeserta.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-cyan-400 text-slate-950 shadow-sm cursor-pointer";
        tabAdmin.className = "flex-1 py-2 px-3 rounded-lg text-xs font-semibold text-slate-300 hover:text-white transition-all duration-200 flex items-center justify-center gap-1.5 cursor-pointer";
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const hasFeedback = @json((isset($errors) && $errors->any()) || session('status'));
      if (hasFeedback) {
        showLoginForm();
      }

      const currentRole = document.getElementById('login_role').value || 'peserta';
      setRole(currentRole);

      // Pastikan input password selalu kosong saat halaman dimuat
      const passwordInput = document.getElementById('password');
      if (passwordInput) {
        passwordInput.value = '';
      }

      @if(session('status'))
        // Jika baru saja logout, pastikan input email dikosongkan
        const emailInput = document.getElementById('email');
        if (emailInput) {
          emailInput.value = '';
        }
      @endif
    });
  </script>

</body>
</html>