<x-app-layout title="Beranda - SPK Pemilihan Tempat Kos Mahasiswa" :transparent-navbar="true" :full-bleed="true">
    @php
        $jumlahCost = $kriteriaAktif->where('tipe', \App\Enums\TipeKriteria::Cost)->count();
        $jumlahBenefit = $kriteriaAktif->where('tipe', \App\Enums\TipeKriteria::Benefit)->count();
        $peringkatPertama = $ringkasanTopsis['hasil'][0] ?? null;

        $alurKerja = [
            [
                'nomor' => '01',
                'judul' => 'Input Filter & Bobot',
                'deskripsi' => 'Pengguna memilih jenis kos (Putra, Putri, atau Campur), batas harga dan jarak maksimal, serta menyesuaikan bobot prioritas tiap kriteria.',
                'ikon' => 'M3 4a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v2.586a1 1 0 0 1-.293.707l-6.414 6.414a1 1 0 0 0-.293.707V17l-4 4v-6.586a1 1 0 0 0-.293-.707L3.293 7.293A1 1 0 0 1 3 6.586V4Z',
            ],
            [
                'nomor' => '02',
                'judul' => 'Saring & Hitung Jarak',
                'deskripsi' => 'Sistem menyaring kos aktif berdata lengkap dan menghitung jarak garis lurus koordinat kos ke kampus acuan menggunakan formula Haversine.',
                'ikon' => 'M12 21s-6-5.33-6-10a6 6 0 1 1 12 0c0 4.67-6 10-6 10Z M12 11a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z',
            ],
            [
                'nomor' => '03',
                'judul' => 'Normalisasi R & Y',
                'deskripsi' => 'Nilai matriks keputusan awal (X) dinormalisasi dengan pembagi Euclidean (R), lalu dikalikan bobot preferensi yang telah dinormalisasi (Y).',
                'ikon' => 'M4 6h16M4 10h16M4 14h10M4 18h10M17 14v6M14 17h6',
            ],
            [
                'nomor' => '04',
                'judul' => 'Solusi Ideal A⁺ & A⁻',
                'deskripsi' => 'Menentukan solusi ideal positif (A⁺) dan negatif (A⁻) sesuai orientasi Benefit atau Cost, lalu menghitung jarak D⁺ dan D⁻ tiap alternatif.',
                'ikon' => 'M3 3v18h18M7 15l4-4 3 3 5-6',
            ],
            [
                'nomor' => '05',
                'judul' => 'Preferensi & Peringkat',
                'deskripsi' => 'Menghitung skor relatif Vᵢ = Dᵢ⁻ / (Dᵢ⁺ + Dᵢ⁻) untuk memeringkat kos terbaik secara objektif disertai transparansi 6 tahap matriks TOPSIS.',
                'ikon' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 0 0 1.946-.806 3.42 3.42 0 0 1 4.438 0 3.42 3.42 0 0 0 1.946.806 3.42 3.42 0 0 1 3.138 3.138 3.42 3.42 0 0 0 .806 1.946 3.42 3.42 0 0 1 0 4.438 3.42 3.42 0 0 0-.806 1.946 3.42 3.42 0 0 1-3.138 3.138 3.42 3.42 0 0 0-1.946.806 3.42 3.42 0 0 1-4.438 0 3.42 3.42 0 0 0-1.946-.806 3.42 3.42 0 0 1-3.138-3.138 3.42 3.42 0 0 0-.806-1.946 3.42 3.42 0 0 1 0-4.438 3.42 3.42 0 0 0 .806-1.946 3.42 3.42 0 0 1 3.138-3.138Z',
            ],
        ];
    @endphp

    {{-- Section 1: Hero Full-Bleed dengan Latar bg-hero.webp Blur + Overlay Deep Teal --}}
    <section id="beranda" class="relative overflow-hidden bg-[#003F3B] pt-24 pb-10 sm:pt-28 sm:pb-12 lg:flex lg:min-h-dvh lg:flex-col lg:justify-center lg:pt-24 lg:pb-10">
        <img
            src="{{ asset('images/bg-hero.webp') }}"
            alt=""
            aria-hidden="true"
            width="1200"
            height="800"
            fetchpriority="high"
            decoding="async"
            class="pointer-events-none absolute inset-0 h-full w-full scale-105 object-cover blur-[3px]"
        >
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[#003F3B]/80"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1200px] space-y-6 px-4 sm:px-6 lg:space-y-8 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="space-y-5 lg:col-span-7">
                    <h1 class="font-heading text-3xl font-bold leading-tight text-white sm:text-4xl lg:text-[42px] xl:text-[46px]">
                        Temukan Kos yang Paling Sesuai dengan Prioritasmu
                    </h1>
                    <p class="max-w-xl text-base leading-relaxed text-white/90 xl:text-[17px]">
                        Sistem Pendukung Keputusan berbasis metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution) membantu mahasiswa menemukan pilihan kos terbaik secara objektif dan transparan berdasarkan multikriteria.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="{{ route('rekomendasi.form') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985] lg:min-h-[48px] lg:px-7"
                        >
                            Cari Rekomendasi Kos
                        </a>
                        <a
                            href="#cara-kerja"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-white/30 bg-[#00534C]/80 px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#00534C] focus-visible:outline-2 focus-visible:outline-[#34C985] lg:min-h-[48px] lg:px-6"
                        >
                            Pelajari Cara Kerja
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-white p-5 shadow-sm lg:col-span-5 lg:p-6">
                    @if ($peringkatPertama !== null)
                        <div class="flex items-center justify-between gap-2">
                            <x-badge-peringkat :peringkat="1" />
                            <x-status-badge variant="neutral" :label="'Kos '.$peringkatPertama['jenis_label']" />
                        </div>
                        <h2 class="mt-3 font-heading text-lg font-bold text-[#172B29]">{{ $peringkatPertama['nama'] }}</h2>
                        <p class="mt-1 text-xs text-[#526461]">{{ $peringkatPertama['alamat'] }}</p>

                        <div class="mt-4 rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-4">
                            <p class="text-xs font-medium text-[#526461]">Nilai Preferensi Default (V<sub>i</sub>)</p>
                            <p class="mt-1 text-3xl font-bold text-[#087A4D] tabular-nums">
                                {{ number_format((float) $peringkatPertama['preferensi'], 4, ',', '.') }}
                            </p>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#E5ECE9]">
                                <div class="h-full rounded-full bg-[#087A4D]" style="width: {{ round(min(1, max(0, (float) $peringkatPertama['preferensi'])) * 100, 1) }}%"></div>
                            </div>
                        </div>

                        <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-lg border border-[#E5ECE9] bg-[#F3F6F5] p-2.5">
                                <dt class="text-[#526461]">Harga Sewa</dt>
                                <dd class="mt-0.5 font-semibold text-[#172B29] tabular-nums">
                                    {{ $peringkatPertama['harga'] !== null ? 'Rp'.number_format((float) $peringkatPertama['harga'], 0, ',', '.') : '-' }}
                                </dd>
                            </div>
                            <div class="rounded-lg border border-[#E5ECE9] bg-[#F3F6F5] p-2.5">
                                <dt class="text-[#526461]">Jarak Kampus</dt>
                                <dd class="mt-0.5 font-semibold text-[#172B29] tabular-nums">
                                    {{ $peringkatPertama['jarak'] !== null ? number_format((float) $peringkatPertama['jarak'], 2, ',', '.').' km' : '-' }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-4">
                            <a
                                href="{{ route('kos.show', $peringkatPertama['slug'] ?? $peringkatPertama['id']) }}"
                                class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-[#087A4D] bg-white px-4 text-xs font-semibold text-[#087A4D] transition-colors duration-150 hover:bg-[#E8F6EF]"
                            >
                                Lihat Detail Peringkat #1
                            </a>
                        </div>
                    @else
                        <h2 class="font-heading text-base font-semibold text-[#172B29]">Ringkasan Kesiapan Data</h2>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex items-center justify-between border-b border-[#E5ECE9] pb-2.5">
                                <dt class="text-[#526461]">Metode Perangkingan</dt>
                                <dd class="font-semibold text-[#172B29]">TOPSIS</dd>
                            </div>
                            <div class="flex items-center justify-between border-b border-[#E5ECE9] pb-2.5">
                                <dt class="text-[#526461]">Kriteria Aktif</dt>
                                <dd class="font-semibold text-[#172B29] tabular-nums">{{ $kriteriaAktif->count() }} kriteria</dd>
                            </div>
                            <div class="flex items-center justify-between border-b border-[#E5ECE9] pb-2.5">
                                <dt class="text-[#526461]">Kos Siap Dievaluasi</dt>
                                <dd class="font-semibold text-[#172B29] tabular-nums">{{ $jumlahKosLengkap }} dari {{ $jumlahKosAktif }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-[#526461]">Kampus Acuan</dt>
                                <dd class="font-semibold text-[#172B29]">{{ $kampus['nama'] ?? 'Belum diatur' }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-xs leading-relaxed text-[#526461]">
                            Tambahkan minimal 2 data kos lengkap melalui panel admin untuk menampilkan pratinjau peringkat langsung di sini.
                        </p>
                    @endif
                </div>
            </div>

            {{-- 4 Kartu Ringkasan Metodologi Nyata --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card
                    label="Metodologi"
                    value="TOPSIS"
                    note="Solusi ideal positif dan negatif"
                />
                <x-stat-card
                    label="Kriteria Aktif"
                    :value="$kriteriaAktif->count().' Parameter'"
                    tone="success"
                    :note="$jumlahCost.' Biaya (Cost) dan '.$jumlahBenefit.' Manfaat (Benefit)'"
                />
                <x-stat-card
                    label="Formula Jarak"
                    value="Haversine"
                    note="Jarak garis lurus koordinat ke kampus"
                />
                <x-stat-card
                    label="Alternatif Siap Hitung"
                    :value="$jumlahKosLengkap.' Kos'"
                    :tone="$jumlahKosLengkap >= 2 ? 'success' : 'warning'"
                    :note="'Dari total '.$jumlahKosAktif.' kos berstatus aktif'"
                />
            </div>
        </div>
    </section>

    {{-- Section 2: Cara Kerja (Latar Putih #FFFFFF) --}}
    <section id="cara-kerja" class="border-t border-[#E5ECE9] bg-white py-14 lg:flex lg:min-h-dvh lg:flex-col lg:justify-center lg:py-24">
        <div class="mx-auto w-full max-w-[1200px] space-y-8 px-4 sm:px-6 lg:space-y-10 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Bagaimana Sistem Membantu Keputusanmu?</h2>
                <p class="mt-1.5 text-sm text-[#526461]">
                    Tiga langkah sederhana bagi mahasiswa untuk mendapatkan rekomendasi kos tanpa perlu mendaftar atau login.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">01</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Tentukan Preferensi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Pilih jenis kos (Putra, Putri, atau Campur), batas harga sewa bulanan maksimum, serta radius jarak maksimum ke kampus.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">02</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Atur Prioritas</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Gunakan bobot default atau sesuaikan bobot setiap kriteria untuk sesi pencarian Anda. Bobot dinormalisasi otomatis oleh sistem.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5] p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">03</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Lihat Rekomendasi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Dapatkan peringkat kos berdasarkan nilai preferensi TOPSIS beserta rincian enam tahap matriks perhitungannya.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section 3: Alur Kerja Sistem Interaktif (Latar Canvas #F3F6F5) --}}
    <section id="alur-kerja" class="border-t border-[#E5ECE9] bg-[#F3F6F5] py-14 lg:flex lg:min-h-dvh lg:flex-col lg:justify-center lg:py-24">
        <div class="mx-auto w-full max-w-[1200px] space-y-8 px-4 sm:px-6 lg:space-y-10 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Alur Kerja Sistem TOPSIS</h2>
                    <p class="mt-1.5 text-sm text-[#526461]">
                        Lima tahapan pemrosesan data dari input kriteria hingga perangkingan akhir. Arahkan kursor atau ketuk setiap tahap untuk membaca penjelasan lengkapnya.
                    </p>
                </div>
            </div>

            <div class="relative">
                <div aria-hidden="true" class="pointer-events-none absolute top-11 right-12 left-12 hidden h-0.5 bg-[#E5ECE9] lg:block"></div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
                    @foreach ($alurKerja as $tahap)
                        <article
                            data-flow-card
                            data-flow-open="false"
                            class="group relative z-10 flex flex-col rounded-2xl border border-[#E5ECE9] bg-white p-5 transition-all duration-200 hover:border-[#087A4D] hover:shadow-sm"
                        >
                            <button
                                type="button"
                                data-flow-trigger
                                aria-expanded="false"
                                class="flex w-full flex-col items-start text-left focus-visible:outline-2 focus-visible:outline-[#087A4D]"
                            >
                                <div class="flex w-full items-center justify-between gap-2">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#E8F6EF] text-xs font-bold text-[#087A4D] tabular-nums">
                                        {{ $tahap['nomor'] }}
                                    </span>
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#F3F6F5] text-[#003F3B] transition-colors duration-200 group-hover:bg-[#087A4D] group-hover:text-white group-data-[flow-open=true]:bg-[#087A4D] group-data-[flow-open=true]:text-white">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tahap['ikon'] }}" />
                                        </svg>
                                    </span>
                                </div>

                                <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">
                                    {{ $tahap['judul'] }}
                                </h3>

                                <span class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-[#087A4D]">
                                    <span>Detail tahapan</span>
                                    <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:rotate-180 group-data-[flow-open=true]:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                    </svg>
                                </span>
                            </button>

                            <div class="flow-card-detail">
                                <div>
                                    <p class="mt-3 border-t border-[#E5ECE9] pt-3 text-xs leading-relaxed text-[#526461]">
                                        {{ $tahap['deskripsi'] }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Section 4: Daftar Kriteria Penilaian Dinamis (Latar Putih #FFFFFF) --}}
    <section id="kriteria-penilaian" class="border-t border-[#E5ECE9] bg-white py-14 lg:flex lg:min-h-dvh lg:flex-col lg:justify-center lg:py-24">
        <div class="mx-auto w-full max-w-[1200px] space-y-6 px-4 sm:px-6 lg:space-y-8 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Kriteria Penilaian Aktif</h2>
                    <p class="mt-1 text-sm text-[#526461]">
                        Setiap kos dievaluasi menggunakan parameter terukur berikut sesuai bobot bawaan dari administrator.
                    </p>
                </div>
                <a href="{{ route('rekomendasi.form') }}" class="text-sm font-semibold text-[#087A4D] hover:underline">
                    Sesuaikan Bobot Sekarang
                </a>
            </div>

            @if ($kriteriaAktif->isEmpty())
                <x-empty-state
                    title="Kriteria penilaian belum tersedia"
                    description="Administrator belum mengaktifkan kriteria penilaian di sistem."
                />
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($kriteriaAktif as $kriteria)
                        <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5] p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#172B29] tabular-nums">
                                    {{ $kriteria->kode }}
                                </span>
                                @if ($kriteria->tipe === \App\Enums\TipeKriteria::Benefit)
                                    <x-status-badge variant="success" label="Manfaat (Benefit)" />
                                @else
                                    <x-status-badge variant="danger" label="Biaya (Cost)" />
                                @endif
                            </div>
                            <h3 class="mt-3 font-heading text-base font-semibold text-[#172B29]">{{ $kriteria->nama }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-[#526461]">
                                {{ $kriteria->tipe->description() }}.
                            </p>
                            <div class="mt-4 flex items-center justify-between border-t border-[#E5ECE9] pt-3 text-xs">
                                <span class="text-[#526461]">Satuan: <strong class="text-[#172B29]">{{ $kriteria->satuan }}</strong></span>
                                <span class="text-[#526461] tabular-nums">
                                    Bobot: <strong class="text-[#172B29]">{{ number_format($kriteria->bobot, 2, ',', '.') }} ({{ round($kriteria->bobot * 100) }}%)</strong>
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Section 5: Pratinjau Peringkat Teratas Default (Latar Canvas #F3F6F5) --}}
    <section id="peringkat-teratas" class="border-t border-[#E5ECE9] bg-[#F3F6F5] py-14 lg:flex lg:min-h-dvh lg:flex-col lg:justify-center lg:py-24">
        <div class="mx-auto w-full max-w-[1200px] space-y-5 px-4 sm:px-6 lg:space-y-8 lg:px-8">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Peringkat Teratas Saat Ini (Bobot Default)</h2>
                    <p class="mt-1 text-sm text-[#526461]">
                        @if ($ringkasanTopsis !== null)
                            Tiga alternatif teratas dari {{ $ringkasanTopsis['jumlah_layak'] }} kos lengkap tanpa filter tambahan.
                        @else
                            Pratinjau peringkat teratas akan muncul otomatis setelah minimal 2 data kos lengkap tersedia.
                        @endif
                    </p>
                </div>
                <a href="{{ route('rekomendasi.form') }}" class="text-sm font-semibold text-[#087A4D] hover:underline">
                    Buka Filter &amp; Pembobotan Penuh
                </a>
            </div>

            @if ($ringkasanTopsis !== null)
                <div class="overflow-x-auto rounded-2xl border border-[#E5ECE9] bg-white">
                    <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                        <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Peringkat</th>
                                <th scope="col" class="px-4 py-3.5">Nama Kos</th>
                                <th scope="col" class="px-4 py-3.5">Jenis</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Harga Sewa</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Jarak</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Skor Preferensi (V<sub>i</sub>)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E5ECE9] bg-white">
                            @foreach (array_slice($ringkasanTopsis['hasil'], 0, 3) as $baris)
                                <tr class="{{ $baris['peringkat'] === 1 ? 'bg-[#E8F6EF]/40' : '' }}">
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <x-badge-peringkat :peringkat="$baris['peringkat']" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-[#172B29]">
                                        <a href="{{ route('kos.show', $baris['slug'] ?? $baris['id']) }}" class="hover:text-[#087A4D] hover:underline">
                                            {{ $baris['nama'] }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <x-status-badge variant="neutral" :label="$baris['jenis_label']" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right text-[#172B29] tabular-nums">
                                        {{ $baris['harga'] !== null ? 'Rp'.number_format((float) $baris['harga'], 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right text-[#172B29] tabular-nums">
                                        {{ $baris['jarak'] !== null ? number_format((float) $baris['jarak'], 2, ',', '.').' km' : '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right font-bold text-[#087A4D] tabular-nums">
                                        {{ number_format((float) $baris['preferensi'], 4, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state
                    title="Belum ada pratinjau peringkat kos"
                    description="Tambahkan minimal 2 data kos aktif dengan nilai kriteria lengkap melalui panel admin untuk menampilkan peringkat default."
                    actionLabel="Buka Form Rekomendasi"
                    :actionUrl="route('rekomendasi.form')"
                />
            @endif
        </div>
    </section>

    {{-- Section 6: CTA Penutup (Latar Soft Green #E8F6EF) --}}
    <section class="border-t border-[#087A4D]/20 bg-[#E8F6EF] py-12 text-[#172B29] lg:py-16">
        <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl space-y-2">
                    <h2 class="font-heading text-xl font-bold text-[#172B29] sm:text-2xl">Siap Membandingkan Pilihan Kos?</h2>
                    <p class="text-sm leading-relaxed text-[#526461]">
                        Atur filter pencarian dan bobot prioritas Anda untuk mendapatkan urutan rekomendasi kos terbaik beserta rincian perhitungannya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('rekomendasi.form') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#087A4D] px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                    >
                        Mulai Cari Rekomendasi
                    </a>
                    <a
                        href="#kriteria-penilaian"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg border border-[#087A4D]/35 bg-white px-5 text-sm font-semibold text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                    >
                        Lihat Bobot Kriteria
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
