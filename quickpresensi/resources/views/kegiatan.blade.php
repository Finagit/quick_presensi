@extends('layouts.app')

@section('title', 'QuickPresensi - Manajemen Kegiatan')
@section('subtitle', 'Kegiatan')

@section('content')
  <!-- ======================================================== -->
  <!-- 1. HERO DASHBOARD BANNER                                -->
  <!-- ======================================================== -->
  <section class="bg-gradient-to-br from-[#1E3A8A] via-[#1E295A] to-[#0F172A] rounded-2xl p-4 text-white shadow-lg relative overflow-hidden">
    <div class="absolute -right-8 -top-8 w-32 h-32 rounded-full bg-blue-500/10 blur-xl pointer-events-none"></div>

    <div class="relative z-10 space-y-3">
      <div class="flex items-center justify-between text-[11px] font-semibold text-blue-200">
        <span class="flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-900/60 border border-blue-400/30">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
          KELOLA KEGIATAN
        </span>
      </div>

      <h2 class="text-lg font-bold tracking-tight">
        Halo, {{ Auth::user()->name ?? 'Panitia' }} 👋
      </h2>

      <!-- 3 Mini Stats Dinamis -->
      <div class="grid grid-cols-3 gap-2 pt-1">
        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-2.5 border border-white/10">
          <div class="flex items-center gap-1 text-[10px] text-emerald-400 font-medium">
            <span>●</span> Aktif
          </div>
          <div class="text-xl font-extrabold text-white">{{ $totalAktif ?? 0 }}</div>
          <div class="text-[10px] text-slate-300">Kegiatan</div>
        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-2.5 border border-white/10">
          <div class="flex items-center gap-1 text-[10px] text-blue-300 font-medium">
            <span>●</span> Peserta
          </div>
          <div class="text-xl font-extrabold text-white">{{ $totalPeserta ?? 0 }}</div>
          <div class="text-[10px] text-slate-300">Total</div>
        </div>

        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-2.5 border border-white/10">
          <div class="flex items-center gap-1 text-[10px] text-purple-300 font-medium">
            <span>●</span> Selesai
          </div>
          <div class="text-xl font-extrabold text-white">{{ $totalSelesai ?? 0 }}</div>
          <div class="text-[10px] text-slate-300">Acara</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Notifikasi Flash Success -->
  @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold p-3 rounded-xl flex items-center gap-2">
      <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
      </svg>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  <!-- ======================================================== -->
  <!-- 2. SECTION HEADER & TOMBOL BUAT KEGIATAN                -->
  <!-- ======================================================== -->
  <div class="flex items-center justify-between pt-1">
    <div>
      <h3 class="text-sm font-bold text-[#0B1E48]">Jadwal & Pengawasan</h3>
      <p class="text-[11px] text-slate-400">Daftar Acara Terdaftar ({{ $kegiatans->count() }})</p>
    </div>
    <button 
      id="btnOpenModal"
      class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 active:scale-95 text-xs font-bold text-white shadow-md shadow-blue-500/20 transition"
    >
      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
      </svg>
      Buat Kegiatan
    </button>
  </div>

  <!-- ======================================================== -->
  <!-- 3. LIST KEGIATAN CARD (DINAMIS DARI DATABASE)           -->
  <!-- ======================================================== -->
  <div class="space-y-3">
    @forelse($kegiatans as $k)
      @php
        $hadirCount = $k->presensi_count ?? $k->presensi()->count();
        $persen = $k->kuota_peserta > 0 ? round(($hadirCount / $k->kuota_peserta) * 100) : 0;
      @endphp
      <section class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 space-y-3">
        <div class="flex items-center justify-between">
          <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $k->status_kegiatan === 'aktif' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
            ● {{ $k->kategori ?? 'Kegiatan' }}
          </span>
          <span class="text-[11px] font-semibold text-slate-400">
            {{ $k->status_kegiatan === 'aktif' ? 'Sesi Aktif' : 'Selesai' }}
          </span>
        </div>

        <div>
          <h4 class="text-sm font-bold text-[#0B1E48]">{{ $k->nama_kegiatan }}</h4>
          <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            </svg>
            <span class="truncate">{{ $k->lokasi_nama }}</span>
          </p>
        </div>

        <!-- Progress Kuota -->
        <div class="space-y-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
          <div class="flex items-center justify-between text-xs">
            <span class="text-slate-500 text-[11px] font-medium">Kapasitas Kuota</span>
            <span class="text-[#0B1E48] font-bold text-[11px]">{{ $hadirCount }} / {{ $k->kuota_peserta }} ({{ $persen }}%)</span>
          </div>
          <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-emerald-400 h-2 rounded-full" style="width: {{ min(100, $persen) }}%;"></div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="grid grid-cols-2 gap-2 pt-1">
          <a href="{{ route('layar-qr', $k->id_kegiatan) }}" class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-[#0B1E48] hover:bg-[#132d69] text-white text-xs font-bold shadow-sm transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            Tampilkan QR
          </a>
          <a href="{{ route('rekap.index', $k->id_kegiatan) }}" class="flex items-center justify-center gap-1.5 py-2.5 rounded-xl bg-[#EEF2FF] hover:bg-blue-100 text-[#2563EB] text-xs font-bold border border-blue-200/60 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/>
            </svg>
            Rekap
          </a>
        </div>
      </section>
    @empty
      <div class="text-center py-10 bg-white rounded-2xl border border-dashed border-slate-200">
        <p class="text-xs text-slate-400">Belum ada kegiatan yang terdaftar.</p>
      </div>
    @endforelse
  </div>

  <!-- ======================================================== -->
  <!-- 4. BOTTOM SHEET MODAL: BUAT KEGIATAN BARU                -->
  <!-- ======================================================== -->
  <div id="modalBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-end justify-center transition-opacity hidden">
    <div class="w-full max-w-[430px] bg-white rounded-t-3xl shadow-2xl p-5 space-y-4 max-h-[92vh] overflow-y-auto border-t border-slate-200">
      
      <div class="flex items-center justify-between pb-1 border-b border-slate-100">
        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-xl bg-[#EEF2FF] text-[#2563EB] flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
          <h3 class="text-base font-extrabold text-[#0B1E48]">Buat Kegiatan Baru</h3>
        </div>
        <button id="btnCloseModal" type="button" class="text-slate-400 hover:text-slate-600 p-1">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <form action="{{ route('kegiatan.store') }}" method="POST" class="space-y-3.5">
        @csrf

        <div class="space-y-1">
          <label class="text-xs font-bold text-slate-700">Nama Kegiatan</label>
          <div class="relative">
            <input 
              type="text" 
              name="nama_kegiatan"
              required
              placeholder="Contoh: Workshop Pemrograman Web Modern"
              class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30"
            />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="space-y-1">
          <label class="text-xs font-bold text-slate-700">Kategori / Divisi</label>
          <div class="relative">
            <input 
              type="text" 
              name="kategori"
              placeholder="Contoh: Divisi HRD / Seminar Umum"
              value="{{ old('kategori') }}"
              class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30"
            />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="space-y-1">
          <label class="text-xs font-bold text-slate-700">Tanggal Acara</label>
          <div class="relative">
            <input 
              type="date" 
              name="tanggal_kegiatan"
              required
              value="{{ date('Y-m-d') }}"
              class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48] focus:outline-none focus:ring-2 focus:ring-blue-600/30"
            />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-2.5">
          <div class="space-y-1">
            <label class="text-xs font-bold text-slate-700">Waktu Mulai</label>
            <div class="relative">
              <input 
                type="time" 
                name="waktu_mulai"
                required
                value="09:00"
                class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48]"
              />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              </span>
            </div>
          </div>

          <div class="space-y-1">
            <label class="text-xs font-bold text-slate-700">Waktu Selesai</label>
            <div class="relative">
              <input 
                type="time" 
                name="waktu_selesai"
                required
                value="12:00"
                class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48]"
              />
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
              </span>
            </div>
          </div>
        </div>

        <div class="space-y-1">
          <label class="text-xs font-bold text-slate-700">Lokasi / Ruangan</label>
          <div class="relative">
            <input 
              type="text" 
              name="lokasi_nama"
              value="Auditorium Gd. Rektorat Lt. 3"
              class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48]"
            />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="space-y-1">
          <label class="text-xs font-bold text-slate-700">Target Kuota Peserta</label>
          <div class="relative">
            <input 
              type="number" 
              name="kuota_peserta"
              value="200"
              min="1"
              class="w-full bg-[#F5F7FC] border border-slate-200 rounded-xl px-9 py-2.5 text-xs font-semibold text-[#0B1E48]"
            />
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
              </svg>
            </span>
          </div>
        </div>

        <div class="flex items-center justify-between p-3 rounded-xl bg-blue-50/60 border border-blue-100">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_dinamis" value="1" checked class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
            <span class="text-xs font-bold text-[#0B1E48]">Aktifkan QR Code Dinamis <span class="block text-[10px] text-slate-500 font-normal">(Refresh 10 Detik)</span></span>
          </label>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#6EE7B7] text-[#0B1E48]">
            Anti-Titip Absen
          </span>
        </div>

        <button 
          type="submit" 
          class="w-full bg-[#0B1E48] hover:bg-[#132d69] text-white text-sm font-bold py-3.5 rounded-xl shadow-md transition"
        >
          Simpan & Terbitkan Kegiatan
        </button>
      </form>

    </div>
  </div>
@endsection

@section('scripts')
  <script>
    const modal = document.getElementById('modalBackdrop');
    const btnOpen = document.getElementById('btnOpenModal');
    const btnClose = document.getElementById('btnCloseModal');

    btnOpen.addEventListener('click', () => {
      modal.classList.remove('hidden');
    });

    btnClose.addEventListener('click', () => {
      modal.classList.add('hidden');
    });
  </script>
@endsection
