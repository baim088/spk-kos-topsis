<x-admin-layout title="Tambah Kos - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.kos.index') }}" class="hover:text-[#172B29] hover:underline">Data Kos</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Tambah Kos</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29]">Tambah Data Kos</h1>
                <p class="mt-1 text-sm text-[#526461]">Lengkapi data umum, koordinat lokasi untuk hitung jarak Haversine, dan nilai kriteria TOPSIS.</p>
            </div>
            <a href="{{ route('admin.kos.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]">
                Kembali ke Data Kos
            </a>
        </div>

        <form method="POST" action="{{ route('admin.kos.store') }}" class="space-y-6" data-prevent-double-submit>
            @csrf

            @include('admin.kos._form', [
                'jenisOptions' => $jenisOptions,
                'kriteriaAktif' => $kriteriaAktif,
                'kampus' => $kampus,
            ])

            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-[#E5ECE9] bg-white p-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.kos.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    data-loading-text="Menyimpan..."
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white hover:bg-[#06643F]"
                >
                    Simpan Data Kos
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
