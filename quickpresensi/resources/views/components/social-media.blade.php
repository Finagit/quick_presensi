@props([
    'title' => 'Follow Us',
    'subtitle' => null,
    'class' => '',
])

@php
    $socialLinks = [
        [
            'name' => 'Instagram',
            'handle' => '@quickpresensi_1',
            'url' => 'https://www.instagram.com/quickpresensi_1/',
            'aria' => 'Kunjungi akun Instagram resmi QuickPresensi',
            'hoverClasses' => 'hover:border-pink-500/60 hover:text-pink-300 hover:shadow-[0_0_20px_rgba(244,114,182,0.35)] hover:bg-pink-500/10',
            'iconColor' => 'text-pink-400 group-hover:scale-110',
            'icon' => 'instagram',
        ],
        [
            'name' => 'YouTube',
            'handle' => 'QuickPresensi',
            'url' => 'https://www.youtube.com/channel/UCcpC5zX4p6g2vYgm2prXWqw',
            'aria' => 'Kunjungi kanal YouTube resmi QuickPresensi',
            'hoverClasses' => 'hover:border-rose-500/60 hover:text-rose-300 hover:shadow-[0_0_20px_rgba(244,63,94,0.35)] hover:bg-rose-500/10',
            'iconColor' => 'text-rose-500 group-hover:scale-110',
            'icon' => 'youtube',
        ],
        [
            'name' => 'TikTok',
            'handle' => '@quickpresensi0',
            'url' => 'https://www.tiktok.com/@quickpresensi0',
            'aria' => 'Kunjungi akun TikTok resmi QuickPresensi',
            'hoverClasses' => 'hover:border-cyan-400/60 hover:text-cyan-300 hover:shadow-[0_0_20px_rgba(34,211,238,0.35)] hover:bg-cyan-500/10',
            'iconColor' => 'text-cyan-400 group-hover:scale-110',
            'icon' => 'tiktok',
        ],
    ];
@endphp

<div class="w-full flex flex-col items-center justify-center {{ $class }}">
  <!-- Title / Heading -->
  <div class="flex items-center justify-center gap-3 mb-3">
    <span class="h-px w-8 sm:w-16 bg-gradient-to-r from-transparent to-cyan-500/40"></span>
    <span class="text-xs sm:text-sm font-bold text-slate-300 tracking-wider uppercase flex items-center gap-2">
      <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
      <span>{{ $title }}</span>
    </span>
    <span class="h-px w-8 sm:w-16 bg-gradient-to-l from-transparent to-cyan-500/40"></span>
  </div>

  @if($subtitle)
    <p class="text-[11px] text-slate-400 -mt-1 mb-3 text-center max-w-sm">{{ $subtitle }}</p>
  @endif

  <!-- Social Icons Grid / Flex List -->
  <div class="flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
    @foreach($socialLinks as $soc)
      <a 
        href="{{ $soc['url'] }}" 
        target="_blank" 
        rel="noopener noreferrer"
        aria-label="{{ $soc['aria'] }}"
        title="{{ $soc['name'] }} - {{ $soc['handle'] }}"
        class="group flex items-center gap-2 sm:gap-2.5 px-3.5 py-2 sm:px-4 sm:py-2 rounded-xl bg-slate-900/80 hover:bg-slate-800/90 border border-slate-700/60 backdrop-blur-md text-slate-200 text-xs sm:text-sm font-semibold transition-all duration-300 ease-out transform hover:-translate-y-0.5 {{ $soc['hoverClasses'] }}"
      >
        <!-- Icon Resmi -->
        <span class="transition-transform duration-300 {{ $soc['iconColor'] }}">
          @if($soc['icon'] === 'instagram')
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
            </svg>
          @elseif($soc['icon'] === 'youtube')
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
            </svg>
          @elseif($soc['icon'] === 'tiktok')
            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
            </svg>
          @endif
        </span>

        <!-- Nama Platform -->
        <span class="tracking-tight">{{ $soc['name'] }}</span>

        <!-- Indikator Panah External Link -->
        <svg class="w-3 h-3 text-slate-500 group-hover:text-current transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
      </a>
    @endforeach
  </div>
</div>

