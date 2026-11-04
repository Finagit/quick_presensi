@extends('layouts.admin')

@section('title', 'KuickPresensi - Monitoring Pengguna')
@section('page-title', 'Monitoring Pengguna')

@section('content')
  <div class="space-y-6">

    <div class="bg-gradient-to-br from-slate-900 via-[#07132e] to-slate-900 border border-cyan-500/20 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
      <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-600/15 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-cyan-500/15 border border-cyan-500/30 text-cyan-400 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
            <span>Live MySQL User Tracking</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
            Monitoring & Manajemen Pengguna
          </h2>
          <p class="text-slate-300 text-sm leading-relaxed">
            Pantau seluruh data pengguna terdaftar, riwayat login terakhir, dan aktivitas sistem secara real-time langsung dari basis data.
          </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <a 
            href="{{ route('monitoring-pengguna.index') }}" 
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-bold transition shadow-sm"
          >
            <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            <span>Segarkan Data</span>
          </a>
        </div>
      </div>
    </div>

    @if(session('success'))
      <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm font-semibold p-4 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('success') }}</span>
      </div>
    @endif

    @if(session('error'))
      <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm font-semibold p-4 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-rose-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ session('error') }}</span>
      </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
      
      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pengguna</span>
          <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalPengguna) }}</div>
          <span class="text-xs font-semibold text-slate-500">
            {{ $totalAdmin }} Admin · {{ $totalPeserta }} Peserta
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Terdaftar di basis data MySQL</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Aktif Hari Ini</span>
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-emerald-600 tracking-tight">{{ number_format($penggunaAktifHariIni) }}</div>
          <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
            Hari ini
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Pengguna yang berinteraksi hari ini</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Aktif 7 Hari Terakhir</span>
          <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-indigo-600 tracking-tight">{{ number_format($penggunaAktif7Hari) }}</div>
          <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">
            1 Pekan
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Aktivitas terdeteksi 7 hari ke belakang</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Rasio Keaktifan</span>
          <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ $totalPengguna > 0 ? round(($penggunaAktif7Hari / $totalPengguna) * 100, 1) : 0 }}%
          </div>
          <span class="text-xs font-semibold text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded-full">
            Mingguan
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Persentase retensi pengguna aktif</p>
      </div>

    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5">
      <form action="{{ route('monitoring-pengguna.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
        
        <div class="sm:col-span-6 relative">
          <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
          <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}"
            placeholder="Cari nama pengguna, email, atau instansi..."
            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition"
          />
        </div>

        <div class="sm:col-span-3">
          <select 
            name="role" 
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition text-slate-700"
          >
            <option value="">Semua Peran (Role)</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin (Panitia)</option>
            <option value="peserta" {{ request('role') === 'peserta' ? 'selected' : '' }}>Peserta</option>
          </select>
        </div>

        <div class="sm:col-span-3 flex items-center gap-2">
          <select 
            name="status" 
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 outline-none transition text-slate-700"
          >
            <option value="">Semua Status</option>
            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Non-aktif</option>
          </select>

          <button 
            type="submit" 
            class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow-sm transition active:scale-95"
          >
            Filter
          </button>

          @if(request()->hasAny(['search', 'role', 'status']))
            <a 
              href="{{ route('monitoring-pengguna.index') }}" 
              class="p-2.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition"
              title="Reset Filter"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </a>
          @endif
        </div>

      </form>
    </div>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
      
      <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h3 class="text-base font-bold text-slate-900 tracking-tight">Daftar Pengguna Terdaftar</h3>
          <p class="text-xs text-slate-400 mt-0.5">Memantau identitas, hak akses, waktu login, dan status keaktifan akun</p>
        </div>

        <div class="flex items-center gap-2">
          <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
            Menampilkan {{ $users->total() }} total pengguna
          </span>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
              <th class="py-3.5 px-6">Pengguna</th>
              <th class="py-3.5 px-6">Alamat Email</th>
              <th class="py-3.5 px-6">Peran (Role)</th>
              <th class="py-3.5 px-6">Tanggal Pendaftaran</th>
              <th class="py-3.5 px-6">Login Terakhir</th>
              <th class="py-3.5 px-6">Status Akun</th>
              <th class="py-3.5 px-6 text-right">Tindakan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            @forelse($users as $u)
              @php
                $isOnline = $u->isOnline();
              @endphp
              <tr class="hover:bg-slate-50/70 transition">
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3">
                    <div class="relative shrink-0">
                      <div class="w-10 h-10 rounded-xl {{ $u->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : ($u->role === 'admin' ? 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-slate-950 font-bold' : 'bg-gradient-to-tr from-indigo-500 to-purple-600 text-white font-bold') }} text-xs flex items-center justify-center shadow-sm">
                        @if($u->isSuperAdmin())
                          👑
                        @else
                          {{ strtoupper(substr($u->name, 0, 2)) }}
                        @endif
                      </div>
                      @if($isOnline)
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-500 border-2 border-white rounded-full" title="Online Sekarang"></span>
                      @endif
                    </div>
                    <div>
                      <div class="font-bold text-slate-900 flex items-center gap-1.5">
                        <span>{{ $u->name }}</span>
                        @if($u->isSuperAdmin())
                          <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold border border-amber-300">Pemilik</span>
                        @elseif($u->id === Auth::id())
                          <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold border border-blue-200">Anda</span>
                        @endif
                      </div>
                      <div class="text-[11px] text-slate-400">{{ $u->instansi ?? 'Umum' }}</div>
                    </div>
                  </div>
                </td>

                <td class="py-4 px-6 font-mono text-slate-700 font-medium">
                  {{ $u->email }}
                </td>

                <td class="py-4 px-6">
                  @if($u->isSuperAdmin())
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-50 text-amber-900 border border-amber-300">
                      <span>👑</span>
                      <span>Super Admin</span>
                    </span>
                  @elseif($u->role === 'admin')
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-800 border border-cyan-200">
                      <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                      </svg>
                      Admin
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                      <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                      </svg>
                      Peserta
                    </span>
                  @endif
                </td>

                <td class="py-4 px-6 text-slate-600">
                  <div class="font-medium text-slate-800">
                    {{ $u->created_at ? $u->created_at->format('d M Y, H:i') : '-' }}
                  </div>
                  <div class="text-[11px] text-slate-400">
                    {{ $u->created_at ? $u->created_at->diffForHumans() : '' }}
                  </div>
                </td>

                <td class="py-4 px-6 text-slate-600">
                  @if($u->last_login_at)
                    <div class="font-medium text-slate-800 flex items-center gap-1.5">
                      <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                      </svg>
                      <span>{{ $u->last_login_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="text-[11px] text-slate-400 pl-5">
                      {{ $u->last_login_at->diffForHumans() }}
                    </div>
                  @else
                    <span class="text-slate-400 italic">Belum tercatat</span>
                  @endif
                </td>

                <td class="py-4 px-6">
                  @if($u->is_active)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                      Aktif
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                      <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                      Non-aktif
                    </span>
                  @endif
                </td>

                <td class="py-4 px-6 text-right">
                  @if($u->isSuperAdmin())
                    <span class="inline-flex items-center gap-1 text-xs text-amber-700 font-bold bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">
                      <span>👑</span>
                      <span>Pemilik Sistem</span>
                    </span>
                  @elseif($u->id === Auth::id())
                    <span class="text-xs text-slate-400 italic">Akun aktif Anda</span>
                  @elseif($u->role === 'admin' && !Auth::user()->isSuperAdmin())
                    <span class="text-xs text-slate-400 italic">Terkunci (Khusus Super Admin)</span>
                  @else
                    <form action="{{ route('monitoring-pengguna.toggle-status', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status akun {{ $u->name }}?');">
                      @csrf
                      <button 
                        type="submit" 
                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition {{ $u->is_active ? 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200' }}"
                      >
                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="py-12 text-center text-slate-400">
                  <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                  </svg>
                  <p class="font-semibold text-slate-600">Tidak ada data pengguna yang sesuai dengan filter pencarian.</p>
                  <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau reset filter pencarian Anda.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($users->hasPages())
        <div class="p-4 border-t border-slate-100 flex items-center justify-between">
          {{ $users->links() }}
        </div>
      @endif

    </section>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <div>
          <h4 class="text-sm font-bold text-slate-900">Log Aktivitas Pengguna Terbaru</h4>
          <p class="text-xs text-slate-400 mt-0.5">Catatan aktivitas otomatis pengguna yang terdaftar di basis data MySQL</p>
        </div>
        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-800 border border-cyan-200">
          <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 animate-pulse"></span>
          Audit Trail Aktif
        </span>
      </div>

      <div class="space-y-3">
        @forelse($recentActivities as $act)
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs hover:bg-slate-100/70 transition">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-slate-200 text-slate-700 font-bold flex items-center justify-center shrink-0 text-[11px]">
                {{ $act->user ? strtoupper(substr($act->user->name, 0, 2)) : '??' }}
              </div>
              <div>
                <div class="font-bold text-slate-900">
                  {{ $act->user->name ?? 'Pengguna Tidak Dikenal' }}
                  <span class="font-normal text-slate-500">({{ $act->user->email ?? '-' }})</span>
                </div>
                <div class="text-slate-600 mt-0.5">
                  {{ $act->description }}
                </div>
              </div>
            </div>

            <div class="text-right shrink-0">
              <span class="text-slate-500 font-medium block">
                {{ $act->created_at->diffForHumans() }}
              </span>
              <span class="text-[10px] text-slate-400 font-mono">
                IP: {{ $act->ip_address ?? '127.0.0.1' }}
              </span>
            </div>
          </div>
        @empty
          <div class="py-6 text-center text-slate-400 text-xs">
            Belum ada aktivitas tercatat hari ini. Aktivitas pengguna akan otomatis tersimpan saat login atau mengakses modul aplikasi.
          </div>
        @endforelse
      </div>
    </section>

  </div>
@endsection

