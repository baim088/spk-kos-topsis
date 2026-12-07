<x-admin-layout title="Data Kriteria - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Data Kriteria</span>
        </nav>

        <div>
            <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Data Kriteria</h1>
            <p class="mt-1 text-sm text-[#526461]">
                Kelola kriteria penentu keputusan metode TOPSIS, bobot preferensi, dan tipe Manfaat/Biaya.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <x-stat-card label="Total Kriteria" :value="$totalKriteria" note="Seluruh kriteria terdaftar" />
            <x-stat-card label="Kriteria Aktif" :value="$jumlahAktif" tone="success" note="Diikutkan dalam perhitungan TOPSIS" />
            <x-stat-card
                label="Total Bobot Aktif"
                :value="round($totalBobotAktif * 100).'%'"
                :tone="$bobotValid ? 'success' : 'warning'"
                :note="$bobotValid ? '100% terdistribusi valid' : 'Belum sama dengan 100%'"
            />
        </div>

        {{-- Panel Validasi & Normalisasi Bobot --}}
        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 sm:p-6 space-y-4">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="font-heading text-base font-semibold text-[#172B29]">
                            Validasi Bobot Kriteria Aktif: <span class="tabular-nums">{{ round($totalBobotAktif * 100) }}%</span>
                        </h2>
                        @if ($bobotValid)
                            <x-status-badge variant="success" label="Bobot sesuai (100%)" />
                        @else
                            <x-status-badge variant="warning" label="Bobot belum sesuai" />
                        @endif
                    </div>
                    <p class="mt-1 text-sm text-[#526461]">
                        @if ($jumlahAktif === 0)
                            Tidak ada kriteria aktif. Aktifkan minimal satu kriteria terlebih dahulu sebelum menormalisasi bobot.
                        @elseif ($totalBobotAktif <= 0)
                            Total bobot kriteria aktif bernilai nol. Isi bobot positif pada minimal satu kriteria aktif untuk dapat menormalisasi.
                        @elseif ($bobotValid)
                            Akumulasi bobot seluruh kriteria aktif telah bernilai tepat 100%. Matriks terbobot TOPSIS siap dihitung.
                        @else
                            @php
                                $persenAkumulasi = abs($totalBobotAktif - 1.0) > 0.0001 && round($totalBobotAktif * 100) === 100.0
                                    ? number_format($totalBobotAktif * 100, 2, ',', '.')
                                    : (string) round($totalBobotAktif * 100);
                            @endphp
                            Akumulasi bobot aktif saat ini {{ $persenAkumulasi }}%. Jalankan Normalisasi Bobot untuk menyesuaikan proporsi otomatis menjadi 100%.
                        @endif
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.kriteria.normalisasi') }}" data-prevent-double-submit>
                    @csrf
                    <button
                        type="submit"
                        @disabled(! $bisaNormalisasi)
                        data-loading-text="Menormalisasi..."
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg border border-[#087A4D] bg-white px-4 text-sm font-semibold text-[#087A4D] transition-colors duration-150 hover:bg-[#E8F6EF] disabled:border-[#E5ECE9] disabled:bg-[#F3F6F5] disabled:text-[#526461]"
                    >
                        Normalisasi Bobot
                    </button>
                </form>
            </div>

            @if ($kriteriaAktif->isNotEmpty())
                <div class="flex flex-wrap gap-2 border-t border-[#E5ECE9] pt-3 text-xs">
                    @foreach ($kriteriaAktif as $aktifItem)
                        <span class="rounded-lg bg-[#F3F6F5] px-2.5 py-1 text-[#172B29] tabular-nums">
                            {{ $aktifItem->kode }}: <strong>{{ round($aktifItem->bobot * 100) }}%</strong>
                        </span>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Filter & Tabel Daftar Kriteria --}}
        <section class="overflow-hidden rounded-2xl border border-[#E5ECE9] bg-white">
            <div class="space-y-4 border-b border-[#E5ECE9] p-4 sm:p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Daftar Kriteria Penilaian TOPSIS</h2>
                            <span class="rounded-full bg-[#F3F6F5] px-2.5 py-0.5 text-xs font-medium text-[#526461] tabular-nums">
                                {{ $daftarKriteria->count() }} kriteria
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-[#526461]">Konfigurasi bobot preferensi dan orientasi Manfaat/Biaya.</p>
                    </div>

                    <a
                        href="{{ route('admin.kriteria.create') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                    >
                        Tambah Kriteria
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.kriteria.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:items-center">
                    <div class="sm:col-span-2 lg:min-w-[220px] lg:flex-1">
                        <label for="cari-kriteria" class="sr-only">Cari kode atau nama kriteria</label>
                        <input
                            id="cari-kriteria"
                            name="cari"
                            type="search"
                            value="{{ $kataKunci }}"
                            placeholder="Cari kode atau nama..."
                            class="min-h-[40px] w-full rounded-lg border border-[#74827F] bg-white px-3 text-xs text-[#172B29] placeholder:text-[#526461]/70 focus:border-[#087A4D] focus:outline-none focus:ring-2 focus:ring-[#34C985]/30"
                        >
                    </div>

                    <div>
                        <label for="filter-tipe" class="sr-only">Filter tipe kriteria</label>
                        <select
                            id="filter-tipe"
                            name="tipe"
                            class="min-h-[40px] w-full rounded-lg border border-[#74827F] bg-white px-3 text-xs text-[#172B29] focus:border-[#087A4D] focus:outline-none focus:ring-2 focus:ring-[#34C985]/30 lg:w-44"
                        >
                            <option value="">Semua Tipe</option>
                            @foreach ($tipeOptions as $opsi)
                                <option value="{{ $opsi->value }}" @selected($tipeFilter === $opsi->value)>{{ $opsi->shortLabel() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1 lg:shrink-0">
                        <button
                            type="submit"
                            class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] lg:flex-none"
                        >
                            Filter
                        </button>
                        @if ($kataKunci !== '' || $tipeFilter !== '')
                            <a
                                href="{{ route('admin.kriteria.index') }}"
                                class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg border border-[#E5ECE9] px-3.5 text-xs font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5] lg:flex-none"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($daftarKriteria->isEmpty())
                <div class="p-6">
                    <x-empty-state
                        title="Tidak ada kriteria ditemukan"
                        description="Ubah filter pencarian atau tambahkan kriteria penilaian baru."
                        actionLabel="Tambah Kriteria"
                        :actionUrl="route('admin.kriteria.create')"
                    />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                        <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Kode</th>
                                <th scope="col" class="px-4 py-3.5">Nama Kriteria</th>
                                <th scope="col" class="px-4 py-3.5">Satuan</th>
                                <th scope="col" class="px-4 py-3.5">Tipe</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Bobot (W)</th>
                                <th scope="col" class="px-4 py-3.5">Status</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5ECE9] bg-white">
                            @foreach ($daftarKriteria as $kriteria)
                                <tr class="hover:bg-[#F3F6F5]/50">
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <span class="rounded bg-[#F3F6F5] px-2 py-1 text-xs font-semibold text-[#172B29] tabular-nums">{{ $kriteria->kode }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 font-medium text-[#172B29]">
                                        {{ $kriteria->nama }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-[#526461]">
                                        {{ $kriteria->satuan }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        @if ($kriteria->tipe === \App\Enums\TipeKriteria::Benefit)
                                            <x-status-badge variant="success" label="Manfaat (Benefit)" />
                                        @else
                                            <x-status-badge variant="danger" label="Biaya (Cost)" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right font-semibold text-[#172B29] tabular-nums">
                                        {{ round($kriteria->bobot * 100) }}%
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        @if ($kriteria->aktif)
                                            <x-status-badge variant="success" label="Aktif" />
                                        @else
                                            <x-status-badge variant="neutral" label="Nonaktif" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.kriteria.edit', $kriteria) }}"
                                                class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E5ECE9] bg-white px-3 text-xs font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                                            >
                                                Edit
                                            </a>

                                            @if ($kriteria->kunci_sistem === null)
                                                <form method="POST" action="{{ route('admin.kriteria.destroy', $kriteria) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="submit"
                                                        data-confirm-trigger
                                                        data-confirm-title="Hapus Kriteria {{ $kriteria->kode }}"
                                                        data-confirm-message="Menghapus kriteria {{ $kriteria->kode }} ({{ $kriteria->nama }}) juga akan menghapus seluruh nilai kriteria terkait pada setiap data kos. Lanjutkan?"
                                                        data-confirm-action="Hapus Kriteria"
                                                        class="inline-flex min-h-[38px] items-center rounded-lg border border-[#FEE2E2] bg-[#FEE2E2] px-3 text-xs font-semibold text-[#991B1B] hover:bg-[#FECACA]"
                                                    >
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E5ECE9] bg-[#F3F6F5] px-3 text-xs font-medium text-[#526461]" title="Kriteria inti sistem tidak dapat dihapus">
                                                    Inti Sistem
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <x-alert type="info">
            Kriteria bertipe <strong>Biaya (Cost)</strong> meminimalkan nilai solusi ideal positif (A<sup>+</sup> = min), sedangkan kriteria <strong>Manfaat (Benefit)</strong> memaksimalkan nilai solusi ideal positif (A<sup>+</sup> = max).
        </x-alert>
    </div>
</x-admin-layout>
