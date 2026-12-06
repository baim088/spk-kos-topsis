@props(['hideHeader' => false])

@unless ($hideHeader)
    <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#087A4D] text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
            </svg>
        </span>
        <div>
            <p class="font-heading text-base font-bold leading-tight text-white">SPK Kos</p>
            <p class="text-xs text-white/75">Panel Administrator</p>
        </div>
    </div>
@endunless

<nav class="flex-1 space-y-6 px-3 py-5" aria-label="Navigasi admin">
    <div>
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/60">Ringkasan</p>
        <ul class="space-y-1">
            <li>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] {{ request()->routeIs('admin.dashboard') ? 'bg-[#00534C] text-white font-semibold border-l-4 border-[#34C985]' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="9" rx="1" />
                        <rect x="14" y="3" width="7" height="5" rx="1" />
                        <rect x="14" y="12" width="7" height="9" rx="1" />
                        <rect x="3" y="16" width="7" height="5" rx="1" />
                    </svg>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
    </div>

    <div>
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/60">Manajemen Data</p>
        <ul class="space-y-1">
            <li>
                <a
                    href="{{ route('admin.kriteria.index') }}"
                    class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] {{ request()->routeIs('admin.kriteria.*') ? 'bg-[#00534C] text-white font-semibold border-l-4 border-[#34C985]' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h14" />
                    </svg>
                    <span>Data Kriteria</span>
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.kos.index') }}"
                    class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] {{ request()->routeIs('admin.kos.*') ? 'bg-[#00534C] text-white font-semibold border-l-4 border-[#34C985]' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                    <span>Data Kos</span>
                </a>
            </li>
            <li>
                <a
                    href="{{ route('admin.impor.create') }}"
                    class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] {{ request()->routeIs('admin.impor.*') ? 'bg-[#00534C] text-white font-semibold border-l-4 border-[#34C985]' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4M4 17v2a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2" />
                    </svg>
                    <span>Impor Data</span>
                </a>
            </li>
        </ul>
    </div>

    <div>
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-white/60">Konfigurasi</p>
        <ul class="space-y-1">
            <li>
                <a
                    href="{{ route('admin.pengaturan.edit') }}"
                    class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] {{ request()->routeIs('admin.pengaturan.*') ? 'bg-[#00534C] text-white font-semibold border-l-4 border-[#34C985]' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}"
                >
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z" />
                        <circle cx="12" cy="11" r="2" />
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<div class="border-t border-white/10 px-3 py-4 space-y-3">
    <a
        href="{{ route('home') }}"
        class="flex min-h-[44px] items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-white/85 transition-colors duration-150 hover:bg-[#00534C]/70 hover:text-white focus-visible:outline-2 focus-visible:outline-[#34C985]"
    >
        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4M14 4h6m0 0v6m0-6L10 14" />
        </svg>
        <span>Lihat Situs Publik</span>
    </a>

    @auth
        <div class="rounded-lg bg-[#00534C]/60 px-3 py-2.5">
            <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
            <p class="truncate text-xs text-white/75">{{ auth()->user()->email }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="flex min-h-[44px] w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium text-white/90 transition-colors duration-150 hover:bg-[#991B1B]/80 hover:text-white focus-visible:outline-2 focus-visible:outline-[#34C985]"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    @endauth
</div>
