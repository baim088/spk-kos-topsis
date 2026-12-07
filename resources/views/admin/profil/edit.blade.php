<x-admin-layout title="Edit Profil Admin - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Edit Profil</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Edit Profil Administrator</h1>
                <p class="mt-1 text-sm text-[#526461]">
                    Perbarui nama tampilan dan alamat email akun administrator panel SPK Kos.
                </p>
            </div>
            <a href="{{ route('admin.password.edit') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]">
                Ubah Kata Sandi
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 lg:col-span-7">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Informasi Akun</h2>

                <form method="POST" action="{{ route('admin.profil.update') }}" class="mt-5 space-y-5" data-prevent-double-submit>
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-[#172B29]">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            required
                            maxlength="255"
                            value="{{ old('name', $user->name) }}"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('name') border-[#991B1B] @enderror"
                        >
                        @error('name')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#172B29]">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            required
                            maxlength="255"
                            value="{{ old('email', $user->email) }}"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('email') border-[#991B1B] @enderror"
                        >
                        @error('email')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-[#E5ECE9] pt-4 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            data-loading-text="Menyimpan..."
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </section>

            <aside class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-3 lg:col-span-5">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Ringkasan Hak Akses</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between border-b border-[#E5ECE9] pb-2.5">
                        <dt class="text-[#526461]">Peran Akun</dt>
                        <dd class="font-semibold text-[#087A4D]">{{ $user->role?->label() ?? 'Administrator' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="shrink-0 text-[#526461]">Email Login Aktif</dt>
                        <dd class="min-w-0 truncate font-medium text-[#172B29]" title="{{ $user->email }}">{{ $user->email }}</dd>
                    </div>
                </dl>
                <p class="pt-1 text-xs leading-relaxed text-[#526461]">
                    Perubahan alamat email akan langsung berlaku untuk proses masuk ke panel administrator berikutnya.
                </p>
            </aside>
        </div>
    </div>
</x-admin-layout>
