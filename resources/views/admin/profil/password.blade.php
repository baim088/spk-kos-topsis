<x-admin-layout title="Edit Password Admin - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.profil.edit') }}" class="hover:text-[#172B29] hover:underline">Profil</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Edit Password</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Edit Password Administrator</h1>
                <p class="mt-1 text-sm text-[#526461]">
                    Ganti kata sandi secara berkala untuk menjaga keamanan akses manajemen data kos dan bobot TOPSIS.
                </p>
            </div>
            <a href="{{ route('admin.profil.edit') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]">
                Edit Profil
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 lg:col-span-7">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Perbarui Kata Sandi</h2>

                <form method="POST" action="{{ route('admin.password.update') }}" class="mt-5 space-y-5" data-prevent-double-submit>
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-medium text-[#172B29]">Kata Sandi Saat Ini</label>
                        <div class="relative mt-1.5">
                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white pl-3.5 pr-12 text-sm text-[#172B29] @error('current_password') border-[#991B1B] @enderror"
                            >
                            <button
                                type="button"
                                data-password-toggle="current_password"
                                aria-pressed="false"
                                aria-label="Tampilkan kata sandi saat ini"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#526461] hover:text-[#172B29]"
                            >
                                <svg data-eye-show class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-hide class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.84 2.84M9.88 4.24A10.94 10.94 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.35 4.65M6.61 6.61A17.73 17.73 0 0 0 2 12s3.5 8 10 8a10.7 10.7 0 0 0 5.39-1.61" />
                                </svg>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-[#172B29]">Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                class="block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white pl-3.5 pr-12 text-sm text-[#172B29] @error('password') border-[#991B1B] @enderror"
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                aria-pressed="false"
                                aria-label="Tampilkan kata sandi baru"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#526461] hover:text-[#172B29]"
                            >
                                <svg data-eye-show class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-hide class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.84 2.84M9.88 4.24A10.94 10.94 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.35 4.65M6.61 6.61A17.73 17.73 0 0 0 2 12s3.5 8 10 8a10.7 10.7 0 0 0 5.39-1.61" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-[#172B29]">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative mt-1.5">
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                class="block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white pl-3.5 pr-12 text-sm text-[#172B29]"
                            >
                            <button
                                type="button"
                                data-password-toggle="password_confirmation"
                                aria-pressed="false"
                                aria-label="Tampilkan konfirmasi kata sandi baru"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#526461] hover:text-[#172B29]"
                            >
                                <svg data-eye-show class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg data-eye-hide class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.84 2.84M9.88 4.24A10.94 10.94 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.35 4.65M6.61 6.61A17.73 17.73 0 0 0 2 12s3.5 8 10 8a10.7 10.7 0 0 0 5.39-1.61" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#E5ECE9] pt-4 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Kembali ke Dashboard
                        </a>
                        <button
                            type="submit"
                            data-loading-text="Memperbarui..."
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Simpan Kata Sandi Baru
                        </button>
                    </div>
                </form>
            </section>

            <aside class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-2.5 text-xs leading-relaxed text-[#526461] lg:col-span-5">
                <h2 class="font-heading text-sm font-semibold text-[#172B29]">Panduan Kata Sandi</h2>
                <p>Gunakan minimal 8 karakter dan hindari kombinasi yang mudah ditebak.</p>
                <p>Kata sandi saat ini wajib diisi untuk memastikan perubahan hanya dilakukan oleh pemilik akun aktif.</p>
            </aside>
        </div>
    </div>
</x-admin-layout>
