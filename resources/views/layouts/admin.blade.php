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
            <header class="sticky top-0 z-30 flex items-center justify-between gap-3 border-b border-[#E5ECE9] bg-white px-4 py-2.5 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        data-drawer-open="admin-mobile-drawer"
                        aria-expanded="false"
                        aria-controls="admin-mobile-drawer"
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-lg border border-[#E5ECE9] bg-white px-3 text-sm font-medium text-[#172B29] hover:bg-[#F3F6F5] lg:hidden"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Menu</span>
                    </button>

                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-heading text-base font-bold text-[#172B29] lg:hidden">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#003F3B] text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                            </svg>
                        </span>
                        <span>SPK Kos Admin</span>
                    </a>

                    <span class="hidden text-xs font-semibold uppercase tracking-wider text-[#526461] lg:inline">
                        Panel Manajemen SPK TOPSIS
                    </span>
                </div>

                @auth
                    <div class="relative ml-auto" data-user-menu>
                        <button
                            type="button"
                            data-user-menu-trigger
                            aria-haspopup="menu"
                            aria-expanded="false"
                            aria-label="Menu akun administrator"
                            title="{{ auth()->user()->name }}"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E5ECE9] bg-[#003F3B] text-white transition-colors duration-150 hover:bg-[#087A4D] focus-visible:outline-2 focus-visible:outline-[#087A4D]"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                            </svg>
                        </button>

                        <div
                            data-user-menu-panel
                            role="menu"
                            aria-label="Opsi akun administrator"
                            class="absolute right-0 mt-2 hidden w-64 rounded-2xl border border-[#E5ECE9] bg-white p-2 shadow-lg"
                        >
                            <div class="border-b border-[#E5ECE9] px-3 py-2.5">
                                <p class="truncate text-sm font-semibold text-[#172B29]">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs text-[#526461]">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="py-1 space-y-0.5">
                                <a
                                    href="{{ route('admin.profil.edit') }}"
                                    role="menuitem"
                                    class="flex min-h-[40px] items-center gap-2.5 rounded-lg px-3 text-sm font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5] hover:text-[#087A4D]"
                                >
                                    <svg class="h-4 w-4 text-[#526461]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 21a8 8 0 0 0-16 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                                    </svg>
                                    <span>Edit Profil</span>
                                </a>

                                <a
                                    href="{{ route('admin.password.edit') }}"
                                    role="menuitem"
                                    class="flex min-h-[40px] items-center gap-2.5 rounded-lg px-3 text-sm font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5] hover:text-[#087A4D]"
                                >
                                    <svg class="h-4 w-4 text-[#526461]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span>Edit Password</span>
                                </a>
                            </div>

                            <div class="border-t border-[#E5ECE9] pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        role="menuitem"
                                        class="flex min-h-[40px] w-full items-center gap-2.5 rounded-lg px-3 text-left text-sm font-medium text-[#991B1B] transition-colors duration-150 hover:bg-[#FEE2E2]"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" />
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endauth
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
