<x-guest-layout title="Masuk ke Dashboard Admin - SPK Kos">
    <div class="grid w-full max-w-5xl overflow-hidden rounded-[22px] border border-[#E5ECE9] bg-white shadow-sm lg:grid-cols-12">
        {{-- Panel Kiri Identitas --}}
        <div class="flex flex-col justify-between bg-[#003F3B] p-8 text-white lg:col-span-6 lg:p-10">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#087A4D] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                </span>
                <div>
                    <p class="font-heading text-base font-bold leading-tight">SPK Kos</p>
                    <p class="text-[11px] uppercase tracking-wider text-white/75">Sistem Multikriteria TOPSIS</p>
                </div>
            </div>

            <div class="my-8 space-y-4">
                <h2 class="font-heading text-2xl font-bold leading-snug lg:text-3xl">
                    Bantu mahasiswa memilih kos yang paling sesuai, secara objektif dan transparan.
                </h2>
                <p class="text-sm leading-relaxed text-white/80">
                    Panel administrator digunakan untuk mengelola bobot kriteria, data alternatif kos, impor CSV, serta koordinat titik kampus acuan.
                </p>
            </div>

            <div class="flex flex-wrap gap-x-5 gap-y-2 border-t border-white/15 pt-5 text-xs text-white/80">
                <span>Matriks Normalisasi Terbobot</span>
                <span>Jarak Solusi Ideal (D<sup>+</sup> dan D<sup>&minus;</sup>)</span>
            </div>
        </div>

        {{-- Panel Kanan Form Login --}}
        <div class="flex flex-col justify-center p-6 sm:p-8 lg:col-span-6 lg:p-10">
            <div class="mx-auto w-full max-w-sm space-y-6">
                <div>
                    <h1 class="font-heading text-2xl font-bold text-[#172B29]">Masuk ke Dashboard Admin</h1>
                    <p class="mt-1.5 text-sm text-[#526461]">Gunakan akun administrator untuk mengelola data kos dan kriteria.</p>
                </div>

                @if ($errors->any())
                    <x-alert type="danger" :message="$errors->first()" />
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4" data-prevent-double-submit>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#172B29]">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@spkkos.test"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] placeholder:text-[#526461]/70 @error('email') border-[#991B1B] @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-[#172B29]">Kata Sandi</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white py-2 pl-3.5 pr-12 text-sm text-[#172B29] @error('password') border-[#991B1B] @enderror"
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center rounded-r-lg text-[#526461] hover:text-[#172B29]"
                            >
                                <svg data-eye-show class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-hide class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.83 2.83M9.88 5.09A9.77 9.77 0 0 1 12 5c6.5 0 10 7 10 7a16.8 16.8 0 0 1-3.17 4.2M6.61 6.61A16.8 16.8 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 4.39-1.05" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            class="h-4 w-4 rounded border-[#74827F] text-[#087A4D]"
                        >
                        <label for="remember" class="text-sm text-[#526461]">Ingat sesi saya</label>
                    </div>

                    <button
                        type="submit"
                        data-loading-text="Memproses..."
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                    >
                        Masuk
                    </button>
                </form>

                <div class="border-t border-[#E5ECE9] pt-4 text-center text-xs text-[#526461]">
                    <p>Hanya untuk administrator terdaftar.</p>
                    <a href="{{ route('home') }}" class="mt-2 inline-block text-sm font-medium text-[#087A4D] hover:underline">
                        Kembali ke Beranda Publik
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
