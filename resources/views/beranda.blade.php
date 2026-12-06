<x-app-layout title="Beranda - SPK Pemilihan Tempat Kos Mahasiswa">
    @php
        $jumlahCost = $kriteriaAktif->where('tipe', \App\Enums\TipeKriteria::Cost)->count();
        $jumlahBenefit = $kriteriaAktif->where('tipe', \App\Enums\TipeKriteria::Benefit)->count();
        $peringkatPertama = $ringkasanTopsis['hasil'][0] ?? null;
    @endphp

    <div class="space-y-10 lg:space-y-14">
        {{-- Strip Titik Acuan Kampus --}}
        @if ($kampus)
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-[#E5ECE9] bg-white px-4 py-2.5 text-xs text-[#526461]">
                <p>
                    <strong class="font-semibold text-[#172B29]">Titik Acuan Perhitungan Jarak:</strong>
                    {{ $kampus['nama'] }}
                    <span class="tabular-nums">({{ number_format($kampus['latitude'], 6, ',', '.') }}, {{ number_format($kampus['longitude'], 6, ',', '.') }})</span>
                    menggunakan formula Haversine.
                </p>
                <span class="font-medium text-[#087A4D] tabular-nums">{{ $jumlahKosLengkap }} kos siap dihitung</span>
            </div>
        @endif

        {{-- Hero Section 2 Kolom --}}
        <section class="rounded-[20px] border border-[#E5ECE9] bg-white p-6 sm:p-8 lg:p-10">
            <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="space-y-5 lg:col-span-7">
                    <h1 class="font-heading text-3xl font-bold leading-tight text-[#172B29] sm:text-4xl lg:text-[44px]">
                        Temukan Kos yang Paling Sesuai dengan Prioritasmu
                    </h1>
                    <p class="max-w-xl text-base leading-relaxed text-[#526461]">
                        Sistem Pendukung Keputusan berbasis metode TOPSIS (Technique for Order of Preference by Similarity to Ideal Solution) membantu mahasiswa menemukan pilihan kos terbaik secara objektif dan transparan berdasarkan multikriteria.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a
                            href="{{ route('rekomendasi.form') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Cari Rekomendasi Kos
                        </a>
                        <a
                            href="#cara-kerja"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-5 text-sm font-semibold text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                        >
                            Pelajari Cara Kerja
                        </a>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-[#F3F6F5] p-5 lg:col-span-5">
                    @if ($peringkatPertama !== null)
                        <div class="flex items-center justify-between gap-2">
                            <x-badge-peringkat :peringkat="1" />
                            <x-status-badge variant="neutral" :label="'Kos '.$peringkatPertama['jenis_label']" />
                        </div>
                        <h2 class="mt-3 font-heading text-lg font-bold text-[#172B29]">{{ $peringkatPertama['nama'] }}</h2>
                        <p class="mt-1 text-xs text-[#526461]">{{ $peringkatPertama['alamat'] }}</p>

                        <div class="mt-4 rounded-xl border border-[#E5ECE9] bg-white p-4">
                            <p class="text-xs font-medium text-[#526461]">Nilai Preferensi Default (V)</p>
                            <p class="mt-1 text-3xl font-bold text-[#087A4D] tabular-nums">
                                {{ number_format((float) $peringkatPertama['preferensi'], 4, ',', '.') }}
                            </p>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#F3F6F5]">
                                <div class="h-full rounded-full bg-[#087A4D]" style="width: {{ round(min(1, max(0, (float) $peringkatPertama['preferensi'])) * 100, 1) }}%"></div>
                            </div>
                        </div>

                        <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
                            <div class="rounded-lg bg-white p-2.5 border border-[#E5ECE9]">
                                <dt class="text-[#526461]">Harga Sewa</dt>
                                <dd class="mt-0.5 font-semibold text-[#172B29] tabular-nums">
                                    {{ $peringkatPertama['harga'] !== null ? 'Rp'.number_format((float) $peringkatPertama['harga'], 0, ',', '.') : '-' }}
                                </dd>
                            </div>
                            <div class="rounded-lg bg-white p-2.5 border border-[#E5ECE9]">
                                <dt class="text-[#526461]">Jarak Kampus</dt>
                                <dd class="mt-0.5 font-semibold text-[#172B29] tabular-nums">
                                    {{ $peringkatPertama['jarak'] !== null ? number_format((float) $peringkatPertama['jarak'], 2, ',', '.').' km' : '-' }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-4">
                            <a
                                href="{{ route('kos.show', $peringkatPertama['slug'] ?? $peringkatPertama['id']) }}"
                                class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-[#087A4D] bg-white px-4 text-xs font-semibold text-[#087A4D] hover:bg-[#E8F6EF]"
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
        </section>

        {{-- 4 Kartu Ringkasan Metodologi Nyata --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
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
        </section>

        {{-- Cara Kerja --}}
        <section id="cara-kerja" class="space-y-6">
            <div class="max-w-2xl">
                <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Bagaimana Sistem Membantu Keputusanmu?</h2>
                <p class="mt-1.5 text-sm text-[#526461]">
                    Tiga tahapan sistematis untuk menghasilkan peringkat kos tanpa perlu mendaftar atau login.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-6">
                <div class="rounded-2xl border border-[#E5ECE9] bg-white p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">01</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Tentukan Preferensi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Pilih jenis kos (Putra, Putri, atau Campur), batas harga sewa bulanan maksimum, serta radius jarak maksimum ke kampus.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-white p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">02</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Atur Prioritas</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Gunakan bobot default atau sesuaikan bobot setiap kriteria untuk sesi pencarian Anda. Bobot dinormalisasi otomatis oleh sistem.
                    </p>
                </div>

                <div class="rounded-2xl border border-[#E5ECE9] bg-white p-6">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">03</span>
                    <h3 class="mt-4 font-heading text-base font-semibold text-[#172B29]">Lihat Rekomendasi</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">
                        Dapatkan peringkat kos berdasarkan nilai preferensi TOPSIS beserta rincian enam tahap matriks perhitungannya.
                    </p>
                </div>
            </div>
        </section>

        {{-- Daftar Kriteria Penilaian Dinamis --}}
        <section id="kriteria-penilaian" class="space-y-6">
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
                        <div class="rounded-2xl border border-[#E5ECE9] bg-white p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-[#F3F6F5] px-2.5 py-1 text-xs font-semibold text-[#172B29] tabular-nums">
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
        </section>

        {{-- Pratinjau Peringkat Nyata (Jika >= 2 kos lengkap tersedia) --}}
        @if ($ringkasanTopsis !== null)
            <section class="space-y-4">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="font-heading text-xl font-semibold text-[#172B29] sm:text-2xl">Peringkat Teratas Saat Ini (Bobot Default)</h2>
                        <p class="mt-1 text-sm text-[#526461]">
                            Tiga alternatif teratas dari {{ $ringkasanTopsis['jumlah_layak'] }} kos lengkap tanpa filter tambahan.
                        </p>
                    </div>
                    <a href="{{ route('rekomendasi.form') }}" class="text-sm font-semibold text-[#087A4D] hover:underline">
                        Buka Filter &amp; Pembobotan Penuh
                    </a>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#E5ECE9] bg-white">
                    <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                        <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                            <tr>
                                <th scope="col" class="px-4 py-3.5">Peringkat</th>
                                <th scope="col" class="px-4 py-3.5">Nama Kos</th>
                                <th scope="col" class="px-4 py-3.5">Jenis</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Harga Sewa</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Jarak</th>
                                <th scope="col" class="px-4 py-3.5 text-right">Skor Preferensi (V)</th>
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
            </section>
        @endif

        {{-- CTA Section --}}
        <section class="rounded-[20px] bg-[#003F3B] px-6 py-8 text-white sm:px-8 sm:py-10">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-xl space-y-2">
                    <h2 class="font-heading text-xl font-bold sm:text-2xl">Siap Membandingkan Pilihan Kos?</h2>
                    <p class="text-sm leading-relaxed text-white/85">
                        Atur filter pencarian dan bobot prioritas Anda untuk mendapatkan urutan rekomendasi kos terbaik beserta rincian perhitungannya.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('rekomendasi.form') }}"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg bg-[#087A4D] px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] focus-visible:outline-2 focus-visible:outline-[#34C985]"
                    >
                        Mulai Cari Rekomendasi
                    </a>
                    <a
                        href="#kriteria-penilaian"
                        class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg border border-white/25 bg-[#00534C] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#00534C]/80 focus-visible:outline-2 focus-visible:outline-[#34C985]"
                    >
                        Lihat Bobot Kriteria
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
