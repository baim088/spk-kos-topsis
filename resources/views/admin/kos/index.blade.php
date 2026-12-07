<x-admin-layout title="Data Kos - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Data Kos</span>
        </nav>

        <div>
            <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Data Kos</h1>
            <p class="mt-1 text-sm text-[#526461]">
                Kelola data alternatif tempat kos mahasiswa, verifikasi kelengkapan nilai kriteria, dan jarak kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card label="Total Kos" :value="$totalKos" note="Seluruh alternatif terdaftar" />
            <x-stat-card label="Kos Aktif" :value="$kosAktif" tone="success" note="Tersedia untuk penyaringan" />
            <x-stat-card label="Data Lengkap" :value="$dataLengkap" tone="success" note="Siap masuk komputasi TOPSIS" />
            <x-stat-card
                label="Data Tidak Lengkap"
                :value="$dataTidakLengkap"
                :tone="$dataTidakLengkap > 0 ? 'warning' : 'neutral'"
                note="Dikecualikan dari TOPSIS"
            />
        </div>

        @if ($dataTidakLengkap > 0)
            <x-alert type="warning">
                Terdapat <strong class="font-semibold tabular-nums">{{ $dataTidakLengkap }}</strong> data kos dengan nilai kriteria aktif yang belum lengkap. Kos dengan status Data Tidak Lengkap otomatis dikecualikan agar normalisasi matriks TOPSIS tidak terdistorsi.
            </x-alert>
        @endif

        {{-- Filter & Tabel Daftar Data Kos (Konsep Container Seragam Data Kriteria) --}}
        <section class="overflow-hidden rounded-2xl border border-[#E5ECE9] bg-white">
            <div class="space-y-4 border-b border-[#E5ECE9] p-4 sm:p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Daftar Alternatif Data Kos</h2>
                            <span class="rounded-full bg-[#F3F6F5] px-2.5 py-0.5 text-xs font-medium text-[#526461] tabular-nums">
                                {{ $daftarKos->total() }} alternatif
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs text-[#526461]">Kelola data kos, jarak kampus Haversine, dan kelengkapan nilai kriteria TOPSIS.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5 sm:shrink-0">
                        <a
                            href="{{ route('admin.impor.create') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#087A4D] bg-white px-4 text-sm font-semibold text-[#087A4D] transition-colors duration-150 hover:bg-[#E8F6EF]"
                        >
                            Impor CSV
                        </a>
                        <a
                            href="{{ route('admin.kos.create') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Tambah Kos
                        </a>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.kos.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:flex lg:items-center">
                    <div class="sm:col-span-2 lg:min-w-[220px] lg:flex-1">
                        <label for="cari" class="sr-only">Cari nama atau alamat kos</label>
                        <input
                            id="cari"
                            name="cari"
                            type="search"
                            value="{{ $kataKunci }}"
                            placeholder="Cari nama atau alamat..."
                            class="min-h-[40px] w-full rounded-lg border border-[#74827F] bg-white px-3 text-xs text-[#172B29] placeholder:text-[#526461]/70 focus:border-[#087A4D] focus:outline-none focus:ring-2 focus:ring-[#34C985]/30"
                        >
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="sr-only">Filter jenis kos</label>
                        <select
                            id="jenis_kelamin"
                            name="jenis_kelamin"
                            class="min-h-[40px] w-full rounded-lg border border-[#74827F] bg-white px-3 text-xs text-[#172B29] focus:border-[#087A4D] focus:outline-none focus:ring-2 focus:ring-[#34C985]/30 lg:w-40"
                        >
                            <option value="">Semua Jenis</option>
                            @foreach ($jenisOptions as $opsi)
                                <option value="{{ $opsi->value }}" @selected($jenisFilter === $opsi->value)>
                                    {{ $opsi->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="kelengkapan" class="sr-only">Filter kelengkapan data</label>
                        <select
                            id="kelengkapan"
                            name="kelengkapan"
                            class="min-h-[40px] w-full rounded-lg border border-[#74827F] bg-white px-3 text-xs text-[#172B29] focus:border-[#087A4D] focus:outline-none focus:ring-2 focus:ring-[#34C985]/30 lg:w-44"
                        >
                            <option value="">Semua Kelengkapan</option>
                            <option value="lengkap" @selected($kelengkapanFilter === 'lengkap')>Data Lengkap</option>
                            <option value="tidak_lengkap" @selected($kelengkapanFilter === 'tidak_lengkap')>Tidak Lengkap</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1 lg:shrink-0">
                        <button
                            type="submit"
                            class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#087A4D] px-4 text-xs font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] lg:flex-none"
                        >
                            Filter
                        </button>

                        @if ($kataKunci !== '' || $jenisFilter !== '' || $kelengkapanFilter !== '')
                            <a
                                href="{{ route('admin.kos.index') }}"
                                class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg border border-[#E5ECE9] px-3.5 text-xs font-medium text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5] lg:flex-none"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($daftarKos->isEmpty())
                <div class="p-6">
                    @if ($kataKunci !== '' || $jenisFilter !== '' || $kelengkapanFilter !== '')
                        <x-empty-state
                            title="Tidak ada data kos yang cocok"
                            description="Ubah kata kunci pencarian atau filter kelengkapan untuk melihat data kos lainnya."
                            actionLabel="Reset Filter"
                            :actionUrl="route('admin.kos.index')"
                        />
                    @elseif ($daftarKos->currentPage() > 1)
                        <x-empty-state
                            title="Halaman tidak ditemukan"
                            description="Nomor halaman melebihi jumlah data kos yang tersedia."
                            actionLabel="Kembali ke Halaman 1"
                            :actionUrl="route('admin.kos.index')"
                        />
                    @else
                        <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5]/50 px-6 py-10 text-center">
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F6EF] text-[#087A4D]">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                                </svg>
                            </div>
                            <h3 class="mt-4 font-heading text-lg font-semibold text-[#172B29]">Belum ada data kos</h3>
                            <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#526461]">
                                Sistem pendukung keputusan TOPSIS belum memiliki data alternatif kos untuk dianalisis. Tambahkan alternatif secara manual atau impor berkas CSV.
                            </p>
                            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                                <a href="{{ route('admin.kos.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white hover:bg-[#06643F]">
                                    Tambah Kos
                                </a>
                                <a href="{{ route('admin.impor.create') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-5 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]">
                                    Impor CSV
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="w-full overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                        <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                            <tr>
                                <th scope="col" class="min-w-[180px] py-3.5 pl-4 pr-3">Nama Kos</th>
                                <th scope="col" class="min-w-[130px] px-3 py-3.5">Alamat</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3.5">Jenis</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3.5 text-right">Harga</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3.5 text-right">Jarak</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3.5">Kelengkapan</th>
                                <th scope="col" class="whitespace-nowrap px-3 py-3.5">Status</th>
                                <th scope="col" class="whitespace-nowrap py-3.5 pl-3 pr-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5ECE9] bg-white">
                            @foreach ($daftarKos as $kos)
                                @php
                                    $harga = $kriteriaHarga !== null ? $kos->nilaiUntukKriteria($kriteriaHarga->id) : null;
                                    $jarak = $kriteriaJarak !== null ? $kos->nilaiUntukKriteria($kriteriaJarak->id) : null;
                                    $lengkap = $kos->isDataLengkap($kriteriaAktif);
                                @endphp
                                <tr class="hover:bg-[#F3F6F5]/50 {{ ! $lengkap ? 'bg-[#FEF3C7]/20' : '' }}">
                                    <td class="max-w-[230px] py-3.5 pl-4 pr-3 font-medium text-[#172B29]">
                                        <a href="{{ route('admin.kos.edit', $kos) }}" class="line-clamp-2 leading-snug hover:text-[#087A4D] hover:underline" title="{{ $kos->nama }}">
                                            {{ $kos->nama }}
                                        </a>
                                    </td>
                                    <td class="max-w-[165px] px-3 py-3.5 text-[#526461]">
                                        <span class="block truncate" title="{{ $kos->alamat }}">
                                            {{ $kos->alamat }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        <x-status-badge variant="neutral" :label="$kos->jenis_kelamin->label()" />
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-medium text-[#172B29] tabular-nums">
                                        @if ($harga !== null)
                                            Rp{{ number_format($harga, 0, ',', '.') }}
                                        @else
                                            <span class="text-[#526461]">Kosong</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-medium text-[#172B29] tabular-nums">
                                        @if ($jarak !== null)
                                            {{ number_format($jarak, 2, ',', '.') }} km
                                        @else
                                            <span class="text-[#526461]">Belum dihitung</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        @if ($lengkap)
                                            <x-status-badge variant="success" label="Data Lengkap" />
                                        @else
                                            <x-status-badge variant="warning" label="Data Tidak Lengkap" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        @if ($kos->aktif)
                                            <x-status-badge variant="success" label="Aktif" />
                                        @else
                                            <x-status-badge variant="neutral" label="Nonaktif" />
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            <a
                                                href="{{ route('admin.kos.edit', $kos) }}"
                                                class="inline-flex min-h-[38px] items-center rounded-lg border border-[#E5ECE9] bg-white px-2.5 text-xs font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                                            >
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('admin.kos.destroy', $kos) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    data-confirm-trigger
                                                    data-confirm-title="Hapus Data {{ $kos->nama }}"
                                                    data-confirm-message="Menghapus {{ $kos->nama }} juga akan menghapus seluruh nilai kriteria terkait dari basis data. Tindakan ini tidak dapat dibatalkan."
                                                    data-confirm-action="Hapus Kos"
                                                    class="inline-flex min-h-[38px] items-center rounded-lg border border-[#FEE2E2] bg-[#FEE2E2] px-2.5 text-xs font-semibold text-[#991B1B] hover:bg-[#FECACA]"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($daftarKos->hasPages())
                    <div class="border-t border-[#E5ECE9] px-4 py-3">
                        {{ $daftarKos->links() }}
                    </div>
                @endif
            @endif
        </section>

        <x-alert type="info">
            Hanya data kos dengan status <strong>Data Lengkap</strong> (seluruh kriteria aktif terisi valid) dan berstatus <strong>Aktif</strong> yang diikutsertakan dalam pembentukan matriks keputusan X dan perhitungan TOPSIS.
        </x-alert>
    </div>
</x-admin-layout>
