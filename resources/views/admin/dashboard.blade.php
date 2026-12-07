<x-admin-layout title="Dashboard Admin - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <span>Admin</span>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Dashboard</span>
        </nav>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Dashboard</h1>
                <p class="mt-1 text-sm text-[#526461]">
                    Selamat datang, {{ auth()->user()->name }}. Ringkasan kesiapan data kos dan parameter preferensi TOPSIS terkini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('admin.rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                >
                    Hitung Rekomendasi
                </a>
            </div>
        </div>

        {{-- 4 Kartu Statistik Utama --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                label="Total Data Kos"
                :value="$totalKos"
                :note="$kosAktif.' kos aktif dalam sistem'"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Total Kriteria"
                :value="$totalKriteria"
                tone="success"
                :note="$jumlahBenefit.' Benefit, '.$jumlahCost.' Cost aktif'"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h10M4 18h14" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Total Bobot"
                :value="round($totalBobotAktif * 100).'%'"
                :tone="$bobotValid ? 'success' : 'warning'"
                :note="$bobotValid ? 'Sesuai (100%)' : 'Belum sama dengan 100%'"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M5 8h14M7 21h10" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>

            <x-stat-card
                label="Kelengkapan Data"
                :value="number_format($persentaseLengkap, 1, ',', '.').'%'"
                :tone="$dataTidakLengkap > 0 ? 'warning' : 'success'"
                :note="$dataLengkap.' dari '.$totalKos.' data lengkap'"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
                    </svg>
                </x-slot:icon>
            </x-stat-card>
        </div>

        {{-- Grid Konten Utama --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Kolom Kiri: Kelengkapan Data, Kriteria Aktif, & Sebaran Kategori Kos --}}
            <div class="space-y-6 lg:sticky lg:top-20 lg:col-span-7">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Kelengkapan Data Alternatif</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">Evaluasi ketersediaan nilai kriteria seluruh entri kos.</p>
                        </div>
                        <x-status-badge variant="neutral" :label="$totalKos.' Alternatif'" />
                    </div>

                    <div class="space-y-2">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#FEE2E2]">
                            <div class="h-full rounded-full bg-[#087A4D]" style="width: {{ $persentaseLengkap }}%"></div>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-[#087A4D] tabular-nums">{{ $dataLengkap }} Data Lengkap (Siap dihitung TOPSIS)</span>
                            <span class="font-semibold text-[#991B1B] tabular-nums">{{ $dataTidakLengkap }} Data Tidak Lengkap</span>
                        </div>
                    </div>

                    <p class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-3.5 text-xs leading-relaxed text-[#526461]">
                        Data tidak lengkap otomatis dikecualikan dari proses normalisasi dan perangkingan matriks TOPSIS untuk menjaga akurasi solusi ideal positif (A<sup>+</sup>) dan negatif (A<sup>&minus;</sup>).
                    </p>
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Kriteria Aktif &amp; Bobot TOPSIS</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">Parameter matriks evaluasi multikriteria saat ini.</p>
                        </div>
                        <a href="{{ route('admin.kriteria.index') }}" class="text-xs font-semibold text-[#087A4D] hover:underline">
                            Kelola Kriteria
                        </a>
                    </div>

                    @if ($kriteriaAktif->isEmpty())
                        <p class="text-sm text-[#526461]">Belum ada kriteria aktif yang terdaftar.</p>
                    @else
                        <div class="overflow-x-auto rounded-xl border border-[#E5ECE9]">
                            <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                                <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                                    <tr>
                                        <th scope="col" class="px-3.5 py-2.5">Kode &amp; Kriteria</th>
                                        <th scope="col" class="px-3.5 py-2.5">Satuan</th>
                                        <th scope="col" class="px-3.5 py-2.5">Tipe</th>
                                        <th scope="col" class="px-3.5 py-2.5 text-right">Bobot (W)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5ECE9] bg-white">
                                    @foreach ($kriteriaAktif as $kriteria)
                                        <tr>
                                            <td class="px-3.5 py-2.5 font-medium text-[#172B29]">
                                                <span class="mr-1.5 rounded bg-[#F3F6F5] px-1.5 py-0.5 text-xs font-semibold tabular-nums">{{ $kriteria->kode }}</span>
                                                {{ $kriteria->nama }}
                                            </td>
                                            <td class="whitespace-nowrap px-3.5 py-2.5 text-xs text-[#526461]">{{ $kriteria->satuan }}</td>
                                            <td class="whitespace-nowrap px-3.5 py-2.5">
                                                <x-status-badge
                                                    :variant="$kriteria->tipe === \App\Enums\TipeKriteria::Benefit ? 'success' : 'danger'"
                                                    :label="$kriteria->tipe->shortLabel()"
                                                />
                                            </td>
                                            <td class="whitespace-nowrap px-3.5 py-2.5 text-right font-semibold text-[#172B29] tabular-nums">
                                                {{ round($kriteria->bobot * 100) }}%
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="flex items-center justify-between rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] px-4 py-2.5 text-sm">
                            <span class="font-medium text-[#172B29]">Status Verifikasi Pembobotan</span>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-[#172B29] tabular-nums">Total: {{ round($totalBobotAktif * 100) }}%</span>
                                <x-status-badge :variant="$bobotValid ? 'success' : 'warning'" :label="$bobotValid ? 'Valid' : 'Perlu Normalisasi'" />
                            </div>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Sebaran Kategori Kos</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">Distribusi alternatif berdasarkan kategori penghuni.</p>
                        </div>
                        <a href="{{ route('admin.kos.index') }}" class="text-xs font-semibold text-[#087A4D] hover:underline">
                            Kelola Data Kos
                        </a>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                        @foreach ($sebaranJenis as $itemJenis)
                            <a
                                href="{{ route('admin.kos.index', ['jenis_kelamin' => $itemJenis['jenis']->value]) }}"
                                class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-3.5 transition-colors duration-150 hover:border-[#087A4D] hover:bg-[#E8F6EF]/40"
                            >
                                <p class="text-xs font-medium text-[#526461]">Kos {{ $itemJenis['jenis']->label() }}</p>
                                <p class="mt-1 text-2xl font-bold text-[#172B29] tabular-nums">{{ $itemJenis['jumlah'] }}</p>
                            </a>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Kos Terbaru & Kampus Acuan --}}
            <div class="space-y-6 lg:col-span-5">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Kos Terbaru Ditambahkan</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">Maksimal 5 entri data kos terbaru dalam sistem.</p>
                        </div>
                        <a href="{{ route('admin.kos.create') }}" class="text-xs font-semibold text-[#087A4D] hover:underline">
                            Tambah Kos
                        </a>
                    </div>

                    @if ($kosTerbaru->isEmpty())
                        <x-empty-state
                            title="Belum ada data kos"
                            description="Tambahkan data kos manual atau unggah melalui halaman Impor CSV."
                            actionLabel="Impor CSV"
                            :actionUrl="route('admin.impor.create')"
                        />
                    @else
                        <ul class="divide-y divide-[#E5ECE9]">
                            @foreach ($kosTerbaru as $kos)
                                @php
                                    $harga = $kriteriaHarga !== null ? $kos->nilaiUntukKriteria($kriteriaHarga->id) : null;
                                @endphp
                                <li class="flex items-start justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.kos.edit', $kos) }}" class="truncate text-sm font-semibold text-[#172B29] hover:text-[#087A4D] hover:underline">
                                                {{ $kos->nama }}
                                            </a>
                                            <x-status-badge variant="neutral" :label="$kos->jenis_kelamin->label()" />
                                        </div>
                                        <p class="mt-0.5 truncate text-xs text-[#526461]">{{ $kos->alamat }}</p>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <p class="text-sm font-bold text-[#087A4D] tabular-nums">
                                            {{ $harga !== null ? 'Rp'.number_format($harga, 0, ',', '.') : '-' }}
                                        </p>
                                        <p class="text-[11px] text-[#526461]">{{ $kos->data_lengkap ? 'Lengkap' : 'Belum lengkap' }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="border-t border-[#E5ECE9] pt-3 text-right">
                            <a href="{{ route('admin.kos.index') }}" class="text-xs font-semibold text-[#087A4D] hover:underline">
                                Lihat Semua Data Kos
                            </a>
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Lokasi Kampus Acuan</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">Titik acuan hitung kriteria jarak (C2).</p>
                        </div>
                        <x-status-badge :variant="$kampus ? 'success' : 'warning'" :label="$kampus ? 'Aktif' : 'Belum diatur'" />
                    </div>

                    @if ($kampus)
                        <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-4 space-y-1">
                            <p class="text-sm font-semibold text-[#172B29]">{{ $kampus['nama'] }}</p>
                            <p class="text-xs text-[#526461] tabular-nums">
                                Latitude: {{ number_format($kampus['latitude'], 6, ',', '.') }} | Longitude: {{ number_format($kampus['longitude'], 6, ',', '.') }}
                            </p>
                        </div>
                        <p class="text-xs leading-relaxed text-[#526461]">
                            Menggunakan formula Haversine untuk menghitung jarak garis lurus (km) dari koordinat kos ke titik kampus.
                        </p>
                    @else
                        <x-alert type="warning" message="Koordinat kampus belum dikonfigurasi. Atur titik kampus agar jarak kos dapat dihitung." />
                    @endif

                    <a
                        href="{{ route('admin.pengaturan.edit') }}"
                        class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-[#E5ECE9] bg-white px-4 text-xs font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                    >
                        Ubah Pengaturan Kampus
                    </a>
                </section>
            </div>
        </div>
    </div>
</x-admin-layout>
