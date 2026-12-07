<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SPK Pemilihan Tempat Kos Mahasiswa' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col bg-[#F3F6F5] text-[#172B29] antialiased">
    <a href="#public-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#087A4D] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    @php
        $isHome = request()->routeIs('home');
        $anchorPrefix = $isHome ? '' : route('home');
        $navItems = [
            ['label' => 'Beranda', 'href' => $anchorPrefix.'#beranda', 'active' => $isHome],
            ['label' => 'Cara Kerja', 'href' => $anchorPrefix.'#cara-kerja', 'active' => false],
            ['label' => 'Alur Sistem', 'href' => $anchorPrefix.'#alur-kerja', 'active' => false],
            ['label' => 'Kriteria', 'href' => $anchorPrefix.'#kriteria-penilaian', 'active' => false],
            ['label' => 'Peringkat', 'href' => $anchorPrefix.'#peringkat-teratas', 'active' => false],
        ];
    @endphp

    <header
        data-sticky-navbar
        data-transparent-navbar="{{ $transparentNavbar ? 'true' : 'false' }}"
        data-scrolled="false"
        class="{{ $transparentNavbar ? 'fixed inset-x-0 top-0 border-b border-transparent bg-transparent' : 'sticky top-0 border-b border-[#00534C] bg-[#003F3B]' }} z-30 text-white transition-all duration-300"
    >
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ $anchorPrefix }}#beranda" class="flex shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-[#34C985]">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#087A4D] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                </span>
                <div>
                    <span class="block font-heading text-base font-bold leading-tight text-white">SPK Kos</span>
                    <span class="block text-[11px] font-medium text-white/85">Metode TOPSIS</span>
                </div>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                @foreach ($navItems as $nav)
                    <a
                        href="{{ $nav['href'] }}"
                        class="inline-flex min-h-[44px] items-center whitespace-nowrap rounded-lg px-3 text-xs font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-[#34C985] xl:px-3.5 xl:text-sm {{ $nav['active'] ? 'bg-[#00534C]/80 text-white font-semibold' : 'text-white/90 hover:bg-[#00534C]/70 hover:text-white' }}"
                    >
                        {{ $nav['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 items-center gap-2.5 lg:flex">
                @auth
                    <a
                        href="{{ route('admin.dashboard') }}"
                        data-nav-surface
                        class="inline-flex min-h-[44px] items-center whitespace-nowrap rounded-lg border px-3.5 text-xs font-medium text-white transition-colors duration-150 hover:bg-[#00534C]/80 focus-visible:outline-2 focus-visible:outline-[#34C985] xl:px-4 xl:text-sm {{ $transparentNavbar ? 'border-white/30 bg-[#003F3B]/55' : 'border-white/25 bg-[#00534C]' }}"
                    >
                        Dashboard Admin
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        data-nav-surface
                        class="inline-flex min-h-[44px] items-center whitespace-nowrap rounded-lg border px-3.5 text-xs font-medium text-white transition-colors duration-150 hover:bg-[#00534C]/80 focus-visible:outline-2 focus-visible:outline-[#34C985] xl:px-4 xl:text-sm {{ $transparentNavbar ? 'border-white/30 bg-[#003F3B]/55' : 'border-white/25 bg-[#00534C]' }}"
                    >
                        Masuk Admin
                    </a>
                @endauth
                <a
                    href="{{ route('rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center whitespace-nowrap rounded-lg bg-[#087A4D] px-3.5 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985] xl:px-4 xl:text-sm"
                >
                    Cari Kos Sekarang
                </a>
            </div>

            <button
                type="button"
                data-drawer-open="public-mobile-drawer"
                data-nav-surface
                aria-expanded="false"
                aria-controls="public-mobile-drawer"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border px-3 text-sm font-medium text-white hover:bg-[#00534C]/80 focus-visible:outline-2 focus-visible:outline-[#34C985] lg:hidden {{ $transparentNavbar ? 'border-white/30 bg-[#003F3B]/55' : 'border-white/25 bg-[#00534C]' }}"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </header>

    {{-- Drawer Mobile Publik --}}
    <div id="public-mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi publik">
        <div data-drawer-backdrop class="fixed inset-0 bg-[#172B29]/55"></div>
        <div class="relative z-10 ml-auto flex h-full w-72 max-w-[85vw] flex-col bg-[#003F3B] p-4 text-white shadow-xl">
            <div class="flex items-center justify-between border-b border-[#00534C] pb-3">
                <span class="font-heading text-base font-semibold text-white">Menu</span>
                <button
                    type="button"
                    data-drawer-close
                    aria-label="Tutup menu"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg text-white/90 hover:bg-[#00534C] focus-visible:outline-2 focus-visible:outline-[#34C985]"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="mt-4 flex flex-col gap-1" aria-label="Navigasi seluler">
                @foreach ($navItems as $nav)
                    <a href="{{ $nav['href'] }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium focus-visible:outline-2 focus-visible:outline-[#34C985] {{ $nav['active'] ? 'border-l-4 border-[#34C985] bg-[#00534C] text-white font-semibold' : 'text-white/85 hover:bg-[#00534C]/70 hover:text-white' }}">
                        {{ $nav['label'] }}
                    </a>
                @endforeach

                <div class="my-2 border-t border-[#00534C]"></div>

                <a href="{{ route('rekomendasi.form') }}" class="flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-3 text-sm font-semibold text-white hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985]">
                    Cari Kos Sekarang
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-white/85 hover:bg-[#00534C]/70 hover:text-white focus-visible:outline-2 focus-visible:outline-[#34C985]">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-white/85 hover:bg-[#00534C]/70 hover:text-white focus-visible:outline-2 focus-visible:outline-[#34C985]">
                        Masuk Admin
                    </a>
                @endauth
            </nav>
        </div>
    </div>

    <main id="public-main" class="flex-1">
        @if ($fullBleed)
            @if (session('error'))
                <div class="mx-auto max-w-[1200px] px-4 pt-20 sm:px-6 lg:px-8">
                    <x-alert type="danger" :message="session('error')" />
                </div>
            @endif
            {{ $slot }}
        @else
            <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:pt-6 lg:pb-10">
                @if (session('error'))
                    <div class="mb-6">
                        <x-alert type="danger" :message="session('error')" />
                    </div>
                @endif
                {{ $slot }}
            </div>
        @endif
    </main>

    <footer class="border-t border-[#00534C] bg-[#003F3B] text-white">
        <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="space-y-2.5 md:col-span-6">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#087A4D] text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                            </svg>
                        </span>
                        <p class="font-heading text-base font-bold text-white">SPK Pemilihan Tempat Kos Mahasiswa</p>
                    </div>
                    <p class="max-w-md text-sm leading-relaxed text-white/85">
                        Sistem pendukung keputusan berbasis metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution) untuk membantu mahasiswa membandingkan alternatif kos secara objektif dan transparan.
                    </p>
                </div>

                <div class="space-y-2 md:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Navigasi Sistem</p>
                    <ul class="space-y-1.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-white/90 hover:text-[#34C985] hover:underline focus-visible:outline-2 focus-visible:outline-[#34C985]">Beranda</a></li>
                        <li><a href="{{ route('rekomendasi.form') }}" class="text-white/90 hover:text-[#34C985] hover:underline focus-visible:outline-2 focus-visible:outline-[#34C985]">Form Rekomendasi</a></li>
                        <li><a href="{{ route('home') }}#kriteria-penilaian" class="text-white/90 hover:text-[#34C985] hover:underline focus-visible:outline-2 focus-visible:outline-[#34C985]">Kriteria Penilaian</a></li>
                    </ul>
                </div>

                <div class="space-y-2 md:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-white/80">Portal Pengelola</p>
                    <p class="text-sm text-white/85">Kelola data kos, kriteria, bobot, impor CSV, dan titik kampus acuan.</p>
                    <div class="pt-1">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985]">
                                Buka Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985]">
                                Portal Masuk Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-[#00534C] pt-5 text-xs text-white/80">
                Sistem Pendukung Keputusan Pemilihan Tempat Kos Mahasiswa menggunakan Metode TOPSIS.
            </div>
        </div>
    </footer>
</body>
</html>
