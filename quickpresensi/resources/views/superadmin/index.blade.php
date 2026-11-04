@extends('layouts.admin')

@section('title', 'KuickPresensi - Panel Super Admin')
@section('page-title', 'Panel Super Admin')

@section('content')
  <div class="space-y-6">

    <div class="bg-gradient-to-br from-slate-900 via-[#0a1636] to-slate-950 border border-amber-500/30 rounded-2xl p-4 sm:p-6 lg:p-8 text-white shadow-xl relative overflow-hidden">
      <div class="absolute -top-20 -right-20 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

      <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/15 border border-amber-500/30 text-amber-300 text-xs font-bold">
            <span class="text-sm">👑</span>
            <span>Hak Akses Tertinggi: Pemilik Sistem</span>
          </div>
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white flex items-center gap-2.5">
            <span>Pusat Kendali Super Admin</span>
          </h2>
          <p class="text-slate-300 text-sm leading-relaxed">
            Selamat datang, <strong class="text-white">{{ Auth::user()->name }}</strong>. Panel ini khusus pemilik KuickPresensi untuk mengelola seluruh hak akses administrator, memantau integritas database, dan mengamankan sistem.
          </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
          <form action="{{ route('superadmin.optimize') }}" method="POST">
            @csrf
            <button 
              type="submit" 
              class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 text-xs font-bold transition shadow-[0_0_20px_rgba(245,158,11,0.3)] active:scale-95 cursor-pointer"
            >
              <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
              </svg>
              <span>Optimasi Cache Sistem</span>
            </button>
          </form>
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
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pemilik Sistem</span>
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-100 font-bold text-sm">
            👑
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-2xl font-extrabold text-slate-900 tracking-tight truncate">{{ $superAdmin->name ?? 'Pemilik' }}</div>
          <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full">
            Tunggal
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1 font-mono truncate">{{ $superAdmin->email ?? 'admin' }}</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Administrator</span>
          <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $stats['total_admins'] }}</div>
          <span class="text-xs font-semibold text-cyan-700 bg-cyan-50 px-2.5 py-0.5 rounded-full">
            Panitia Aktif
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Dikelola langsung oleh Super Admin</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Database MySQL</span>
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-base font-bold text-emerald-700 tracking-tight truncate">{{ $stats['db_name'] }}</div>
          <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
            Online
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">{{ $stats['total_users'] }} total data pengguna terdaftar</p>
      </div>

      <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-200/80 hover:shadow-md transition">
        <div class="flex items-center justify-between">
          <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Environment Server</span>
          <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center border border-indigo-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
            </svg>
          </div>
        </div>
        <div class="mt-4 flex items-baseline justify-between">
          <div class="text-xl font-extrabold text-slate-900 tracking-tight">PHP {{ $stats['php_version'] }}</div>
          <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">
            Laravel {{ $stats['laravel_version'] }}
          </span>
        </div>
        <p class="text-[11px] text-slate-400 mt-1">Sistem berjalan optimal</p>
      </div>

    </div>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
      
      <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
          <h3 class="text-base font-bold text-slate-900 tracking-tight flex items-center gap-2">
            <span>Manajemen Hak Akses Administrator</span>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[11px] font-bold border border-amber-200">
              Eksklusif Super Admin
            </span>
          </h3>
          <p class="text-xs text-slate-400 mt-0.5">Kelola siapa saja yang berhak mengakses panel Admin KuickPresensi</p>
        </div>

        <div class="text-xs text-slate-500">
          Total Akun: <b>{{ $admins->count() }}</b>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
              <th class="py-3.5 px-6">Identitas Pengguna</th>
              <th class="py-3.5 px-6">Email Terdaftar</th>
              <th class="py-3.5 px-6">Hak Akses Saat Ini</th>
              <th class="py-3.5 px-6">Login Terakhir</th>
              <th class="py-3.5 px-6">Status Akun</th>
              <th class="py-3.5 px-6 text-right">Kelola Hak Akses</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100 text-xs">
            @foreach($admins as $adm)
              <tr class="hover:bg-slate-50/70 transition {{ $adm->isSuperAdmin() ? 'bg-amber-50/20' : '' }}">
                <td class="py-4 px-6">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $adm->isSuperAdmin() ? 'bg-gradient-to-tr from-amber-400 to-amber-600 text-slate-950 font-black' : 'bg-gradient-to-tr from-cyan-500 to-blue-600 text-white font-bold' }} text-xs flex items-center justify-center shrink-0 shadow-sm">
                      @if($adm->isSuperAdmin())
                        👑
                      @else
                        {{ strtoupper(substr($adm->name, 0, 2)) }}
                      @endif
                    </div>
                    <div>
                      <div class="font-bold text-slate-900 flex items-center gap-1.5">
                        <span>{{ $adm->name }}</span>
                        @if($adm->isSuperAdmin())
                          <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold border border-amber-300">
                            Pemilik Sistem
                          </span>
                        @endif
                      </div>
                      <div class="text-[11px] text-slate-400">{{ $adm->instansi ?? 'Umum' }}</div>
                    </div>
                  </div>
                </td>

                <td class="py-4 px-6 font-mono text-slate-700 font-medium">
                  {{ $adm->email }}
                </td>

                <td class="py-4 px-6">
                  @if($adm->isSuperAdmin())
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-extrabold bg-amber-50 text-amber-900 border border-amber-300">
                      <span>👑</span>
                      <span>Super Admin</span>
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-cyan-50 text-cyan-800 border border-cyan-200">
                      <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                      </svg>
                      Admin
                    </span>
                  @endif
                </td>

                <td class="py-4 px-6 text-slate-600">
                  @if($adm->last_login_at)
                    <div class="font-medium text-slate-800">{{ $adm->last_login_at->format('d M Y, H:i') }}</div>
                    <div class="text-[11px] text-slate-400">{{ $adm->last_login_at->diffForHumans() }}</div>
                  @else
                    <span class="text-slate-400 italic">Belum pernah</span>
                  @endif
                </td>

                <td class="py-4 px-6">
                  @if($adm->is_active)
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
                  @if($adm->isSuperAdmin())
                    <span class="inline-flex items-center gap-1 text-xs text-amber-700 font-bold bg-amber-50/80 px-3 py-1.5 rounded-lg border border-amber-200">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                      </svg>
                      Permanen
                    </span>
                  @else
                    <div class="flex items-center justify-end gap-2">
                      <form action="{{ route('superadmin.admins.role', $adm->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menurunkan {{ $adm->name }} menjadi Peserta Biasa? Hak akses admin akan dicabut.');">
                        @csrf
                        <input type="hidden" name="role" value="peserta">
                        <button 
                          type="submit" 
                          class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 transition"
                        >
                          Cabut Akses Admin
                        </button>
                      </form>

                      <form action="{{ route('monitoring-pengguna.toggle-status', $adm->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status aktif akun ini?');">
                        @csrf
                        <button 
                          type="submit" 
                          class="px-2.5 py-1 rounded-lg text-xs font-bold transition {{ $adm->is_active ? 'bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100 border border-emerald-200' }}"
                        >
                          {{ $adm->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                      </form>
                    </div>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    </section>

    <section class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <div>
          <h4 class="text-sm font-bold text-slate-900 flex items-center gap-2">
            <span>Log Keamanan & Audit Trail Sistem</span>
            <span class="px-2 py-0.5 rounded-full bg-cyan-50 text-cyan-800 text-[10px] font-bold border border-cyan-200">Real-time</span>
          </h4>
          <p class="text-xs text-slate-400 mt-0.5">Catatan seluruh aktivitas berisiko tinggi dan autentikasi administrator</p>
        </div>
      </div>

      <div class="space-y-2.5">
        @forelse($auditLogs as $log)
          <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs hover:bg-slate-100/70 transition">
            <div class="flex items-center gap-3">
              <div class="w-8 h-8 rounded-lg bg-slate-200 text-slate-700 font-bold flex items-center justify-center shrink-0 text-[11px]">
                {{ $log->user ? strtoupper(substr($log->user->name, 0, 2)) : '??' }}
              </div>
              <div>
                <div class="font-bold text-slate-900">
                  {{ $log->user->name ?? 'Sistem' }}
                  <span class="font-normal text-slate-500">({{ $log->user->email ?? '-' }})</span>
                </div>
                <div class="text-slate-600 mt-0.5">
                  {{ $log->description }}
                </div>
              </div>
            </div>

            <div class="text-right shrink-0">
              <span class="text-slate-500 font-medium block">
                {{ $log->created_at->diffForHumans() }}
              </span>
              <span class="text-[10px] text-slate-400 font-mono">
                IP: {{ $log->ip_address ?? '127.0.0.1' }}
              </span>
            </div>
          </div>
        @empty
          <div class="py-6 text-center text-slate-400 text-xs">
            Belum ada log audit keamanan khusus tercatat.
          </div>
        @endforelse
      </div>
    </section>

  </div>
@endsection

