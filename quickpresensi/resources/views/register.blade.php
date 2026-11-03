<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>Daftar Akun Baru - QuickPresensi</title>
  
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
              accentBlue: '#2563EB',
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
    @keyframes marquee-left {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    @keyframes marquee-right {
      0% { transform: translateX(-50%); }
      100% { transform: translateX(0%); }
    }
    .animate-marquee-slow {
      display: flex;
      width: 200%;
      animation: marquee-left 30s linear infinite;
    }
    .animate-marquee-slow-reverse {
      display: flex;
      width: 200%;
      animation: marquee-right 35s linear infinite;
    }
  </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-slate-800 antialiased flex flex-col justify-center items-center min-h-screen p-4 relative overflow-hidden">

  <!-- Ambient Glow Efek Mewah -->
  <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-blue-500/20 blur-3xl pointer-events-none -z-10"></div>
  <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-indigo-500/20 blur-3xl pointer-events-none -z-10"></div>

  <!-- Background Marquee Typography (Teks Bergerak Abstrak) -->
  <div class="absolute inset-0 pointer-events-none select-none overflow-hidden -z-10 flex flex-col justify-around py-10 opacity-70">
    <div class="animate-marquee-slow whitespace-nowrap opacity-10">
      <span class="text-7xl sm:text-8xl md:text-9xl font-black tracking-widest text-white uppercase font-sans">
        QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; 
      </span>
      <span class="text-7xl sm:text-8xl md:text-9xl font-black tracking-widest text-white uppercase font-sans">
        QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; 
      </span>
    </div>

    <div class="animate-marquee-slow-reverse whitespace-nowrap opacity-5">
      <span class="text-6xl sm:text-7xl md:text-8xl font-black tracking-widest text-white uppercase font-sans">
        SMART QR CODE &bull; GPS GEOLOCATION &bull; SMART QR CODE &bull; GPS GEOLOCATION &bull; 
      </span>
      <span class="text-6xl sm:text-7xl md:text-8xl font-black tracking-widest text-white uppercase font-sans">
        SMART QR CODE &bull; GPS GEOLOCATION &bull; SMART QR CODE &bull; GPS GEOLOCATION &bull; 
      </span>
    </div>

    <div class="animate-marquee-slow whitespace-nowrap opacity-10">
      <span class="text-7xl sm:text-8xl md:text-9xl font-black tracking-widest text-white uppercase font-sans">
        QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; 
      </span>
      <span class="text-7xl sm:text-8xl md:text-9xl font-black tracking-widest text-white uppercase font-sans">
        QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; QUICKPRESENSI &bull; 
      </span>
    </div>
  </div>

  <!-- Mobile Viewport Container (Card Register Mengambang Mewah) -->
  <main class="relative z-10 w-full max-w-[440px] bg-white rounded-3xl shadow-2xl shadow-black/40 border border-white/20 p-6 sm:p-7 space-y-5 my-auto">

    <!-- Header Logo & Branding -->
    <div class="text-center pt-1">
      <img 
        src="{{ asset('img/logo.png') }}?v={{ filemtime(public_path('img/logo.png')) }}" 
        alt="Logo QuickPresensi" 
        class="w-16 h-16 object-contain mx-auto mb-3 rounded-2xl shadow-sm transition-transform duration-300 hover:scale-105"
      />
      <h1 class="text-2xl font-black text-[#0B1E48] tracking-tight">Daftar Akun Baru</h1>
      <p class="text-xs text-slate-500 font-medium mt-0.5">Registrasi akun untuk sistem presensi QR</p>
    </div>

    <!-- Alert Notifikasi / Error -->
    @if(isset($errors) && $errors->any())
      <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium space-y-1">
        @foreach($errors->all() as $error)
          <div class="flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
            </svg>
            <span>{{ $error }}</span>
          </div>
        @endforeach
      </div>
    @endif

    <!-- Form Register -->
    <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
      @csrf

      <!-- Pilihan Role (Peserta / Admin) -->
      <div class="space-y-1.5">
        <label class="text-xs font-bold text-slate-700">Pilih Tipe Pendaftaran:</label>
        <input type="hidden" name="role" id="register_role" value="{{ old('role', 'peserta') }}">
        <div class="p-1 bg-slate-100 rounded-2xl flex items-center border border-slate-200/80 shadow-inner">
          <button 
            type="button" 
            id="tab-reg-peserta" 
            onclick="setRegisterRole('peserta')" 
            class="flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-white text-[#0B1E48] shadow-sm"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Peserta</span>
          </button>
          <button 
            type="button" 
            id="tab-reg-admin" 
            onclick="setRegisterRole('admin')" 
            class="flex-1 py-2 px-3 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-all duration-200 flex items-center justify-center gap-1.5"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <span>Admin</span>
          </button>
        </div>
      </div>

      <!-- Field Nama Lengkap -->
      <div class="space-y-1">
        <label class="text-xs font-bold text-slate-700">Nama Lengkap</label>
        <div class="relative">
          <input 
            type="text" 
            name="name" 
            id="registerName"
            required 
            placeholder="Contoh: Muhammad Farhan" 
            value="{{ old('name') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
          />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </span>
        </div>
      </div>

      <!-- Field Email Pribadi / Kampus -->
      <div class="space-y-1">
        <label class="text-xs font-bold text-slate-700">Alamat Email</label>
        <div class="relative">
          <input 
            type="email" 
            name="email" 
            id="registerEmail"
            required 
            placeholder="nama@email.com" 
            value="{{ old('email') }}"
            class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
          />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
            </svg>
          </span>
        </div>
      </div>

      <!-- Field Password -->
      <div class="space-y-1">
        <label class="text-xs font-bold text-slate-700">Kata Sandi (Minimal 6 Karakter)</label>
        <div class="relative">
          <input 
            type="password" 
            name="password" 
            id="registerPassword"
            required 
            placeholder="Minimal 6 karakter" 
            class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition"
          />
          <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>
            </svg>
          </span>
        </div>
      </div>

      <!-- Info Role Dinamis -->
      <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-100 flex items-center gap-2.5 text-[11px] text-blue-700 font-medium">
        <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>
        </svg>
        <span id="role-info-text">Akun terdaftar sebagai <strong>Peserta (Siswa)</strong> untuk melakukan scan presensi.</span>
      </div>

      <!-- Tombol Daftar -->
      <button 
        type="submit" 
        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-700 to-indigo-800 hover:from-blue-600 hover:to-indigo-700 active:scale-[0.98] text-white text-xs font-bold shadow-md shadow-blue-900/30 transition duration-150 flex items-center justify-center gap-2"
      >
        <span>Daftar Akun Sekarang</span>
        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
        </svg>
      </button>

      <!-- Tautan Navigasi ke Halaman Login -->
      <div class="text-center pt-1">
        <p class="text-xs text-slate-500">
          Sudah punya akun? 
          <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-800 transition underline underline-offset-2">
            Masuk
          </a>
        </p>
      </div>
    </form>
  </main>

  <script>
    function setRegisterRole(role) {
      document.getElementById('register_role').value = role;
      const tabPeserta = document.getElementById('tab-reg-peserta');
      const tabAdmin = document.getElementById('tab-reg-admin');
      const infoText = document.getElementById('role-info-text');

      if (role === 'admin') {
        tabAdmin.className = "flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-white text-[#0B1E48] shadow-sm";
        tabPeserta.className = "flex-1 py-2 px-3 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-all duration-200 flex items-center justify-center gap-1.5";
        if (infoText) {
          infoText.innerHTML = "Akun terdaftar sebagai <strong>Admin</strong> untuk mengelola kegiatan, presensi, & QR Code.";
        }
      } else {
        tabPeserta.className = "flex-1 py-2 px-3 rounded-xl text-xs font-bold transition-all duration-200 flex items-center justify-center gap-1.5 bg-white text-[#0B1E48] shadow-sm";
        tabAdmin.className = "flex-1 py-2 px-3 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-800 transition-all duration-200 flex items-center justify-center gap-1.5";
        if (infoText) {
          infoText.innerHTML = "Akun terdaftar sebagai <strong>Peserta (Siswa)</strong> untuk melakukan scan presensi kegiatan.";
        }
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const currentRole = document.getElementById('register_role').value || 'peserta';
      setRegisterRole(currentRole);
    });
  </script>

</body>
</html>