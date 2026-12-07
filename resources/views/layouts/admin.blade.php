<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin - SPK Pemilihan Kos' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#F3F6F5] text-[#172B29] antialiased">
    <a href="#admin-main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-[#087A4D] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten admin
    </a>

    <div class="min-h-dvh overflow-x-clip lg:flex">
        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:fixed lg:inset-y-0 lg:left-0 lg:flex lg:w-60 lg:flex-col lg:bg-[#003F3B] lg:text-white">
            @include('layouts.partials.admin-sidebar-content')
        </aside>

        {{-- Drawer Mobile & Tablet --}}
        <div id="admin-mobile-drawer" class="fixed inset-0 z-50 hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu navigasi admin">
            <div data-drawer-backdrop class="fixed inset-0 bg-[#172B29]/50"></div>
            <aside class="relative z-10 flex h-full w-72 max-w-[85vw] flex-col bg-[#003F3B] text-white shadow-xl">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
                    <span class="font-heading text-sm font-semibold text-white">Menu Admin</span>
                    <button
                        type="button"
                        data-drawer-close
                        aria-label="Tutup menu navigasi"
                        class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-lg text-white/90 hover:bg-[#00534C] focus-visible:outline-2 focus-visible:outline-[#34C985]"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex flex-1 flex-col overflow-y-auto">
                    @include('layouts.partials.admin-sidebar-content', ['hideHeader' => true])
                </div>
            </aside>
        </div>

        {{-- Konten Utama --}}
        <div class="flex min-h-dvh min-w-0 flex-1 flex-col lg:pl-60">
            <header class="sticky top-0 z-30 flex items-center justify-between border-b border-[#E5ECE9] bg-white px-4 py-3 lg:hidden">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-heading text-base font-bold text-[#172B29]">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#003F3B] text-white">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                        </svg>
                    </span>
                    <span>SPK Kos Admin</span>
                </a>

                <button
                    type="button"
                    data-drawer-open="admin-mobile-drawer"
                    aria-expanded="false"
                    aria-controls="admin-mobile-drawer"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-[#E5ECE9] bg-white px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5]"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>Menu</span>
                </button>
            </header>

            <main id="admin-main" class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl space-y-6">
                    @if (session('sukses'))
                        <x-alert type="success" :message="session('sukses')" />
                    @endif

                    @if (session('error'))
                        <x-alert type="danger" :message="session('error')" />
                    @endif

                    @if (session('peringatan'))
                        <x-alert type="warning" :message="session('peringatan')" />
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <x-confirm-dialog />
</body>
</html>
