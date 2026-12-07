<x-app-layout title="Hasil Rekomendasi Kos - SPK TOPSIS">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('home') }}" class="hover:text-[#172B29] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('rekomendasi.form') }}" class="hover:text-[#172B29] hover:underline">Form Rekomendasi</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Hasil Rekomendasi</span>
        </nav>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Hasil Rekomendasi Kos</h1>
                <p class="mt-1.5 text-sm text-[#526461]">
                    Urutan prioritas alternatif kos berdasarkan kedekatan relatif solusi ideal metode TOPSIS pada sesi ini.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                >
                    Ubah Filter &amp; Bobot
                </a>

                @if ($hasil !== null && ($hasil['status'] ?? null) === 'sukses')
                    <a
                        href="{{ route('rekomendasi.detail') }}"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white hover:bg-[#06643F]"
                    >
                        Lihat Detail Perhitungan TOPSIS
                    </a>
                @endif
            </div>
        </div>

        @if ($hasil === null)
            <x-empty-state
                title="Belum ada hasil perhitungan"
                description="Silakan atur filter dan bobot kriteria terlebih dahulu untuk menghitung peringkat kos."
                actionLabel="Buka Form Rekomendasi"
                :actionUrl="route('rekomendasi.form')"
            />
        @else
            {{-- 2 Kartu Metrik Konteks Sesi --}}
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#526461]">Titik Acuan &amp; Filter Aktif</p>
                    <p class="text-sm font-semibold text-[#172B29]">
                        {{ $kampus ? $kampus['nama'] : 'Kampus Acuan' }}
                        @if ($kampus)
                            <span class="font-normal text-[#526461] tabular-nums">({{ number_format($kampus['latitude'], 4, ',', '.') }}, {{ number_format($kampus['longitude'], 4, ',', '.') }})</span>
                        @endif
                    </p>
                    <div class="flex flex-wrap gap-2 pt-1 text-xs">
                        <span class="rounded-lg bg-[#F3F6F5] px-2.5 py-1 text-[#172B29]">
                            Jenis: <strong>{{ $hasil['filter']['jenis'] === 'semua' ? 'Semua Jenis' : ucfirst($hasil['filter']['jenis']) }}</strong>
                        </span>
                        <span class="rounded-lg bg-[#F3F6F5] px-2.5 py-1 text-[#172B29] tabular-nums">
                            Harga Maks: <strong>{{ $hasil['filter']['harga_maksimum'] !== null ? 'Rp'.number_format((float) $hasil['filter']['harga_maksimum'], 0, ',', '.') : 'Tanpa batas' }}</strong>
                        </span>
                        <span class="rounded-lg bg-[#F3F6F5] px-2.5 py-1 text-[#172B29] tabular-nums">
                            Jarak Maks: <strong>{{ $hasil['filter']['jarak_maksimum'] !== null ? number_format((float) $hasil['filter']['jarak_maksimum'], 2, ',', '.').' km' : 'Tanpa batas' }}</strong>
                        </span>
                    </div>
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#526461]">Status Alternatif &amp; Bobot Sesi</p>
                    <p class="text-sm font-semibold text-[#172B29] tabular-nums">
                        {{ $hasil['jumlah_layak'] }} Kos Memenuhi Syarat
                        <span class="font-normal text-[#526461]">dari {{ $hasil['jumlah_kos_aktif'] }} kos aktif</span>
                    </p>
                    @if (! empty($hasil['kriteria']))
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach ($hasil['kriteria'] as $krit)
                                <span class="rounded-md border border-[#E5ECE9] bg-[#F3F6F5] px-2 py-0.5 text-[11px] text-[#172B29] tabular-nums">
                                    {{ $krit['kode'] }}: <strong>{{ number_format((float) $krit['bobot_normal'], 4, ',', '.') }}</strong>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            @if ($hasil['status'] === 'kurang_alternatif')
                <x-empty-state
                    title="Alternatif tidak mencukupi untuk TOPSIS"
                    :description="$hasil['pesan'].' Saat ini ditemukan '.$hasil['jumlah_layak'].' alternatif yang lolos filter dan memiliki data lengkap. Perlonggar batas harga, batas jarak, atau ubah filter jenis kos.'"
                    actionLabel="Sesuaikan Filter Pencarian"
                    :actionUrl="route('rekomendasi.form')"
                />
            @else
                @php $terbaik = $hasil['hasil'][0]; @endphp

                <x-alert type="success">
                    <strong>{{ $terbaik['nama'] }}</strong> menempati peringkat #1 dengan nilai preferensi tertinggi
                    <strong class="tabular-nums">V<sub>i</sub> = {{ number_format((float) $terbaik['preferensi'], 4, ',', '.') }}</strong>.
                    Nilai V<sub>i</sub> adalah skor relatif TOPSIS (0 sampai 1) untuk kumpulan alternatif dan bobot pada sesi ini, bukan probabilitas atau ulasan penghuni. Jika terdapat nilai V<sub>i</sub> yang sama, kos dengan harga lebih murah diurutkan lebih tinggi.
                </x-alert>

                <div class="space-y-4">
                    @foreach ($hasil['hasil'] as $item)
                        <x-kartu-kos
                            :item="$item"
                            :kriteria="$hasil['kriteria']"
                            :keputusan="$hasil['matriks']['keputusan'][$item['id']] ?? []"
                        />
                    @endforeach
                </div>

                {{-- Daftar Alternatif Belum Terpenuhi / Dikecualikan --}}
                @if (! empty($hasil['daftar_tidak_lengkap']))
                    <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                        <div>
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">
                                Alternatif Dikecualikan ({{ count($hasil['daftar_tidak_lengkap']) }})
                            </h2>
                            <p class="mt-0.5 text-xs text-[#526461]">
                                Kos berikut tidak diikutsertakan dalam perhitungan TOPSIS karena masih memiliki nilai kriteria aktif yang kosong.
                            </p>
                        </div>

                        <div class="space-y-3">
                            @foreach ($hasil['daftar_tidak_lengkap'] as $kosKurang)
                                <div class="flex flex-col gap-3 rounded-xl border border-[#FEE2E2] bg-[#FEE2E2]/25 p-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-heading text-sm font-semibold text-[#172B29]">{{ $kosKurang['nama'] }}</span>
                                            <x-status-badge variant="neutral" :label="$kosKurang['jenis_label']" />
                                            <x-status-badge variant="warning" label="Data Tidak Lengkap" />
                                        </div>
                                        <p class="text-xs text-[#526461]">{{ $kosKurang['alamat'] }}</p>
                                        <div class="flex flex-wrap gap-1.5 pt-0.5">
                                            @foreach ($kosKurang['kriteria_hilang'] as $hilang)
                                                <span class="rounded bg-[#FEE2E2] px-2 py-0.5 text-[11px] font-medium text-[#991B1B]">
                                                    Belum terisi: {{ $hilang }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                    <a
                                        href="{{ route('kos.show', $kosKurang['slug'] ?? $kosKurang['id']) }}"
                                        class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-lg border border-[#E5ECE9] bg-white px-3.5 text-xs font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                                    >
                                        Lihat Informasi Kos
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Banner Transparansi Detail Perhitungan --}}
                <section class="rounded-2xl border border-[#087A4D]/25 bg-[#E8F6EF] p-6 text-[#172B29]">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="space-y-2">
                            <h2 class="font-heading text-lg font-bold text-[#172B29]">Ingin Mengetahui Bagaimana Nilai Preferensi (V<sub>i</sub>) Dihitung?</h2>
                            <p class="text-sm text-[#526461]">
                                Telusuri enam tahap perhitungan matematis mulai dari matriks keputusan awal hingga solusi ideal positif dan negatif.
                            </p>
                        </div>
                        <a
                            href="{{ route('rekomendasi.detail') }}"
                            class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Lihat Detail Perhitungan TOPSIS
                        </a>
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-app-layout>
