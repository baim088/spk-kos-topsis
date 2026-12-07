<x-admin-layout title="Pengaturan Kampus - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Pengaturan Kampus</span>
        </nav>

        <div>
            <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Pengaturan Titik Acuan Kampus</h1>
            <p class="mt-1 text-sm text-[#526461]">
                Kelola nama dan koordinat kampus yang menjadi tolok ukur perhitungan kriteria jarak (C2) seluruh kos.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Form Koordinat Kampus --}}
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5 lg:sticky lg:top-20 lg:col-span-7">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="font-heading text-base font-semibold text-[#172B29]">Identitas &amp; Koordinat Kampus</h2>
                        <p class="mt-0.5 text-xs text-[#526461]">Pusat kalkulasi jarak garis lurus kriteria C2.</p>
                    </div>
                    <x-status-badge variant="success" label="Titik Acuan Aktif" />
                </div>

                <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-5" data-prevent-double-submit>
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="kampus_nama" class="block text-sm font-medium text-[#172B29]">Nama Kampus Acuan</label>
                        <input
                            id="kampus_nama"
                            name="kampus_nama"
                            type="text"
                            value="{{ old('kampus_nama', $kampusNama) }}"
                            required
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('kampus_nama') border-[#991B1B] @enderror"
                        >
                        @error('kampus_nama')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="kampus_lat" class="block text-sm font-medium text-[#172B29]">Latitude (Garis Lintang)</label>
                            <input
                                id="kampus_lat"
                                name="kampus_lat"
                                type="number"
                                step="any"
                                min="-90"
                                max="90"
                                value="{{ old('kampus_lat', $kampusLat) }}"
                                required
                                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('kampus_lat') border-[#991B1B] @enderror"
                            >
                            <p class="mt-1 text-xs text-[#526461]">Rentang valid: -90 s.d. 90 desimal.</p>
                            @error('kampus_lat')
                                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="kampus_lng" class="block text-sm font-medium text-[#172B29]">Longitude (Garis Bujur)</label>
                            <input
                                id="kampus_lng"
                                name="kampus_lng"
                                type="number"
                                step="any"
                                min="-180"
                                max="180"
                                value="{{ old('kampus_lng', $kampusLng) }}"
                                required
                                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('kampus_lng') border-[#991B1B] @enderror"
                            >
                            <p class="mt-1 text-xs text-[#526461]">Rentang valid: -180 s.d. 180 desimal.</p>
                            @error('kampus_lng')
                                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="radius_bumi" class="block text-sm font-medium text-[#172B29]">Radius Bumi Rata-rata (R)</label>
                        <input
                            id="radius_bumi"
                            type="text"
                            readonly
                            value="6.371 km (Konstanta Formula Haversine)"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#E5ECE9] bg-[#F3F6F5] px-3.5 text-sm text-[#526461]"
                        >
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#E5ECE9] pt-4">
                        <button
                            type="submit"
                            data-loading-text="Menyimpan & Menghitung Ulang..."
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </section>

            {{-- Panel Informasi & Sampel Jarak --}}
            <div class="space-y-6 lg:col-span-5">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-3">
                    <h2 class="font-heading text-base font-semibold text-[#172B29]">Dampak Perubahan Koordinat</h2>
                    <p class="text-sm leading-relaxed text-[#526461]">
                        Menyimpan koordinat baru akan memicu perhitungan ulang jarak garis lurus Haversine untuk seluruh
                        <strong class="text-[#172B29] tabular-nums">{{ $jumlahKos }}</strong> data kos secara atomik di database.
                    </p>
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-heading text-base font-semibold text-[#172B29]">Sampel Jarak Kos Saat Ini</h2>
                        <a href="{{ route('admin.kos.index') }}" class="text-xs font-semibold text-[#087A4D] hover:underline">Lihat Semua</a>
                    </div>

                    @if ($sampelKos->isEmpty())
                        <p class="text-sm text-[#526461]">Belum ada data kos yang tersimpan.</p>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-[#E5ECE9]">
                            <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-xs">
                                <thead class="bg-[#F3F6F5] font-semibold text-[#526461]">
                                    <tr>
                                        <th scope="col" class="px-3 py-2.5">Nama Kos</th>
                                        <th scope="col" class="px-3 py-2.5">Koordinat</th>
                                        <th scope="col" class="px-3 py-2.5 text-right">Jarak (C2)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5ECE9] bg-white">
                                    @foreach ($sampelKos as $kosItem)
                                        @php $jarakItem = $kriteriaJarak !== null ? $kosItem->nilaiUntukKriteria($kriteriaJarak->id) : null; @endphp
                                        <tr>
                                            <td class="px-3 py-2.5 font-medium text-[#172B29]">{{ $kosItem->nama }}</td>
                                            <td class="whitespace-nowrap px-3 py-2.5 text-[#526461] tabular-nums">
                                                {{ number_format($kosItem->latitude, 4, ',', '.') }}, {{ number_format($kosItem->longitude, 4, ',', '.') }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-2.5 text-right font-semibold text-[#087A4D] tabular-nums">
                                                {{ $jarakItem !== null ? number_format($jarakItem, 2, ',', '.').' km' : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-admin-layout>
