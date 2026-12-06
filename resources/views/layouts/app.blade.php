<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SPK Pemilihan Tempat Kos Mahasiswa' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#F3F6F5] text-[#172B29] antialiased">
    <a href="#public-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#087A4D] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <header class="sticky top-0 z-30 border-b border-[#E5ECE9] bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex max-w-[1200px] items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#003F3B] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                </span>
                <div>
                    <span class="block font-heading text-base font-bold leading-tight text-[#172B29]">SPK Kos</span>
                    <span class="block text-[11px] font-medium text-[#526461]">Metode TOPSIS</span>
                </div>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-3.5 text-sm font-medium transition-colors duration-150 {{ request()->routeIs('home') ? 'bg-[#E8F6EF] text-[#087A4D] font-semibold' : 'text-[#526461] hover:bg-[#F3F6F5] hover:text-[#172B29]' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-3.5 text-sm font-medium transition-colors duration-150 {{ request()->routeIs('rekomendasi.*') ? 'bg-[#E8F6EF] text-[#087A4D] font-semibold' : 'text-[#526461] hover:bg-[#F3F6F5] hover:text-[#172B29]' }}"
                >
                    Cari Rekomendasi
                </a>
                <a
                    href="{{ route('home') }}#kriteria-penilaian"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-3.5 text-sm font-medium text-[#526461] transition-colors duration-150 hover:bg-[#F3F6F5] hover:text-[#172B29]"
                >
                    Kriteria Penilaian
                </a>
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                @auth
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="inline-flex min-h-[44px] items-center rounded-lg border border-[#E5ECE9] bg-white px-4 text-sm font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                    >
                        Dashboard Admin
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex min-h-[44px] items-center rounded-lg border border-[#E5ECE9] bg-white px-4 text-sm font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                    >
                        Masuk Admin
                    </a>
                @endauth
                <a
                    href="{{ route('rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                >
                    Cari Kos Sekarang
                </a>
            </div>

            <button
                type="button"
                data-drawer-open="public-mobile-drawer"
                aria-expanded="false"
                aria-controls="public-mobile-drawer"
                class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-[#E5ECE9] bg-white px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5] md:hidden"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </header>

    {{-- Drawer Mobile Publik --}}
    <div id="public-mobile-drawer" class="fixed inset-0 z-50 hidden md:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi publik">
        <div data-drawer-backdrop class="fixed inset-0 bg-[#172B29]/50"></div>
        <div class="relative z-10 ml-auto flex h-full w-72 max-w-[85vw] flex-col bg-white p-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-[#E5ECE9] pb-3">
                <span class="font-heading text-base font-semibold text-[#172B29]">Menu</span>
                <button
                    type="button"
                    data-drawer-close
                    aria-label="Tutup menu"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg text-[#526461] hover:bg-[#F3F6F5] hover:text-[#172B29]"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <nav class="mt-4 flex flex-col gap-1" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('home') ? 'bg-[#E8F6EF] text-[#087A4D] font-semibold' : 'text-[#172B29] hover:bg-[#F3F6F5]' }}">
                    Beranda
                </a>
                <a href="{{ route('rekomendasi.form') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium {{ request()->routeIs('rekomendasi.*') ? 'bg-[#E8F6EF] text-[#087A4D] font-semibold' : 'text-[#172B29] hover:bg-[#F3F6F5]' }}">
                    Cari Rekomendasi
                </a>
                <a href="{{ route('home') }}#kriteria-penilaian" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5]">
                    Kriteria Penilaian
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5]">
                        Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex min-h-[44px] items-center rounded-lg px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5]">
                        Masuk Admin
                    </a>
                @endauth
            </nav>
        </div>
    </div>

    <main id="public-main" class="flex-1">
        <div class="mx-auto max-w-[1200px] px-4 py-6 sm:px-6 sm:py-8 lg:px-8 lg:py-10">
            @if (session('error'))
                <div class="mb-6">
                    <x-alert type="danger" :message="session('error')" />
                </div>
            @endif
            {{ $slot }}
        </div>
    </main>

    <footer class="border-t border-[#E5ECE9] bg-white">
        <div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="space-y-2 md:col-span-6">
                    <p class="font-heading text-base font-bold text-[#172B29]">SPK Pemilihan Tempat Kos Mahasiswa</p>
                    <p class="max-w-md text-sm leading-relaxed text-[#526461]">
                        Sistem pendukung keputusan berbasis metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution) untuk membantu mahasiswa membandingkan alternatif kos secara objektif dan transparan.
                    </p>
                </div>

                <div class="space-y-2 md:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#526461]">Navigasi Sistem</p>
                    <ul class="space-y-1.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-[#172B29] hover:text-[#087A4D] hover:underline">Beranda</a></li>
                        <li><a href="{{ route('rekomendasi.form') }}" class="text-[#172B29] hover:text-[#087A4D] hover:underline">Form Rekomendasi</a></li>
                        <li><a href="{{ route('home') }}#kriteria-penilaian" class="text-[#172B29] hover:text-[#087A4D] hover:underline">Kriteria Penilaian</a></li>
                    </ul>
                </div>

                <div class="space-y-2 md:col-span-3">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#526461]">Portal Pengelola</p>
                    <p class="text-sm text-[#526461]">Kelola data kos, kriteria, bobot, impor CSV, dan titik kampus acuan.</p>
                    <div class="pt-1">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white hover:bg-[#06643F]">
                                Buka Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex min-h-[40px] items-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white hover:bg-[#06643F]">
                                Portal Masuk Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-[#E5ECE9] pt-5 text-xs text-[#526461]">
                Sistem Pendukung Keputusan Pemilihan Tempat Kos Mahasiswa menggunakan Metode TOPSIS.
            </div>
        </div>
    </footer>
</body>
</html>
