<x-app-layout :title="$kos->nama.' - Detail Kos'">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('home') }}" class="hover:text-[#172B29] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            @if (session()->has('rekomendasi.terakhir'))
                <a href="{{ route('rekomendasi.hasil') }}" class="hover:text-[#172B29] hover:underline">Hasil Rekomendasi</a>
                <span aria-hidden="true">/</span>
            @endif
            <span class="font-medium text-[#172B29]">{{ $kos->nama }}</span>
        </nav>

        {{-- Header Kos --}}
        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge variant="neutral" :label="'Kos '.$kos->jenis_kelamin->label()" />
                        @if ($sesiItem !== null)
                            <x-badge-peringkat :peringkat="$sesiItem['peringkat']" />
                        @endif
                        @if ($dataLengkap)
                            <x-status-badge variant="success" label="Data Lengkap" />
                        @else
                            <x-status-badge variant="warning" label="Data Belum Lengkap" />
                        @endif
                    </div>

                    <div>
                        <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">{{ $kos->nama }}</h1>
                        <p class="mt-1.5 text-sm leading-relaxed text-[#526461]">{{ $kos->alamat }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @if (session()->has('rekomendasi.terakhir'))
                        <a
                            href="{{ route('rekomendasi.hasil') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Kembali ke Hasil
                        </a>
                    @else
                        <a
                            href="{{ route('rekomendasi.form') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Cari Rekomendasi Kos
                        </a>
                    @endif

                    @if ($kos->tautan_sumber)
                        <a
                            href="{{ $kos->tautan_sumber }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Lihat Listing Asli
                        </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- Grid Utama 2 Kolom --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Kolom Kiri: Evaluasi Kriteria & Fasilitas --}}
            <div class="space-y-6 lg:col-span-8">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-[#172B29]">Evaluasi Kriteria TOPSIS</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">
                                Nilai terukur untuk seluruh kriteria aktif. Skor keamanan berdasarkan fitur keamanan yang tercantum pada listing, bukan jaminan keamanan lapangan secara mutlak.
                            </p>
                        </div>
                    </div>

                    @if ($kriteriaAktif->isEmpty())
                        <x-alert type="warning" message="Belum ada kriteria aktif yang tersedia." />
                    @else
                        @php $bobotSesiMap = collect($sesiKriteria)->keyBy('id'); @endphp
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            @foreach ($kriteriaAktif as $kriteria)
                                @php
                                    $nilai = $kos->nilaiUntukKriteria($kriteria->id);
                                    $bobotTampil = $bobotSesiMap->has($kriteria->id)
                                        ? (float) $bobotSesiMap->get($kriteria->id)['bobot_normal']
                                        : (float) $kriteria->bobot;
                                @endphp
                                <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5]/65 p-4 space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-xs font-semibold text-[#172B29]">
                                                {{ $kriteria->kode }} - {{ $kriteria->nama }}
                                            </p>
                                            <p class="text-[11px] text-[#526461] tabular-nums">
                                                Bobot: {{ number_format($bobotTampil, 2, ',', '.') }} ({{ round($bobotTampil * 100) }}%)
                                            </p>
                                        </div>
                                        @if ($kriteria->tipe === \App\Enums\TipeKriteria::Benefit)
                                            <x-status-badge variant="success" label="Benefit" />
                                        @else
                                            <x-status-badge variant="danger" label="Cost" />
                                        @endif
                                    </div>

                                    <p class="text-xl font-bold text-[#172B29] tabular-nums">
                                        @if ($nilai === null)
                                            <span class="text-sm font-medium text-[#854D0E]">Data belum tersedia</span>
                                        @elseif ($kriteria->kunci_sistem === \App\Models\Kriteria::KUNCI_HARGA)
                                            Rp{{ number_format($nilai, 0, ',', '.') }}/bulan
                                        @elseif ($kriteria->kunci_sistem === \App\Models\Kriteria::KUNCI_KAMAR_MANDI)
                                            {{ $nilai >= 1 ? 'Tersedia (1)' : 'Tidak ada (0)' }}
                                        @elseif (floor($nilai) == $nilai)
                                            {{ number_format($nilai, 0, ',', '.') }} {{ $kriteria->satuan }}
                                        @else
                                            {{ number_format($nilai, 2, ',', '.') }} {{ $kriteria->satuan }}
                                        @endif
                                    </p>

                                    @if ($kriteria->isJarakOtomatis() && $nilai !== null)
                                        <p class="text-xs text-[#526461]">
                                            Jarak garis lurus ke {{ $kampus['nama'] ?? 'kampus acuan' }} via Haversine.
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-heading text-lg font-semibold text-[#172B29]">Deskripsi &amp; Fasilitas Tercatat</h2>
                        @if ($daftarFasilitas !== [])
                            <span class="rounded-full bg-[#F3F6F5] px-3 py-1 text-xs font-medium text-[#526461] tabular-nums">
                                {{ count($daftarFasilitas) }} item tercatat
                            </span>
                        @endif
                    </div>

                    @if ($daftarFasilitas === [])
                        <p class="text-sm text-[#526461]">Deskripsi dan daftar fasilitas rinci belum tersedia untuk kos ini.</p>
                    @else
                        <ul class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($daftarFasilitas as $fasilitas)
                                @php
                                    $tidakTersedia = str_starts_with(mb_strtolower($fasilitas), 'tanpa ');
                                @endphp
                                <li class="flex items-center gap-2.5 rounded-xl border px-3.5 py-2.5 text-sm {{ $tidakTersedia ? 'border-[#E5ECE9] bg-[#F3F6F5]/65 text-[#526461]' : 'border-[#E5ECE9] bg-[#F3F6F5] font-medium text-[#172B29]' }}">
                                    @if ($tidakTersedia)
                                        <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E5ECE9] text-[#526461]" aria-hidden="true">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                            </svg>
                                        </span>
                                    @else
                                        <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#E8F6EF] text-[#087A4D]" aria-hidden="true">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    @endif
                                    <span class="leading-snug">{{ $fasilitas }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- Kolom Kanan: Ringkasan Skor TOPSIS & Sumber Lokasi --}}
            <aside class="space-y-6 lg:sticky lg:top-24 lg:col-span-4">
                @if ($sesiItem !== null)
                    <section class="rounded-2xl border border-[#087A4D]/30 bg-white p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="font-heading text-sm font-semibold text-[#172B29]">Ringkasan Sesi TOPSIS</h2>
                            <x-badge-peringkat :peringkat="$sesiItem['peringkat']" />
                        </div>

                        <div>
                            <p class="text-xs text-[#526461]">Nilai Preferensi Relatif (V<sub>i</sub>)</p>
                            <p class="mt-1 text-3xl font-bold text-[#087A4D] tabular-nums">
                                {{ number_format((float) $sesiItem['preferensi'], 4, ',', '.') }}
                            </p>
                            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[#F3F6F5]">
                                <div class="h-full rounded-full bg-[#087A4D]" style="width: {{ round(min(1, max(0, (float) $sesiItem['preferensi'])) * 100, 1) }}%"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-3">
                                <p class="text-[11px] text-[#526461]">Solusi Ideal (+)</p>
                                <p class="mt-0.5 font-bold text-[#172B29] tabular-nums">
                                    D<sup>+</sup> {{ number_format((float) $sesiItem['d_plus'], 4, ',', '.') }}
                                </p>
                            </div>
                            <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-3">
                                <p class="text-[11px] text-[#526461]">Solusi Ideal (&minus;)</p>
                                <p class="mt-0.5 font-bold text-[#172B29] tabular-nums">
                                    D<sup>&minus;</sup> {{ number_format((float) $sesiItem['d_minus'], 4, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-2.5 pt-2">
                            <a
                                href="{{ route('rekomendasi.detail') }}"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white hover:bg-[#06643F]"
                            >
                                Lihat Matriks Perhitungan TOPSIS
                            </a>
                            <a
                                href="{{ route('rekomendasi.hasil') }}"
                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-[#E5ECE9] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                            >
                                Kembali ke Hasil Rekomendasi
                            </a>
                        </div>
                    </section>
                @else
                    <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4">
                        <h2 class="font-heading text-base font-semibold text-[#172B29]">Bandingkan dengan Kos Lain</h2>
                        <p class="text-sm leading-relaxed text-[#526461]">
                            Jalankan perhitungan TOPSIS pada form rekomendasi untuk melihat peringkat relatif dan skor preferensi kos ini dibandingkan alternatif lain sesuai prioritas Anda.
                        </p>
                        <a
                            href="{{ route('rekomendasi.form') }}"
                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white hover:bg-[#06643F]"
                        >
                            Hitung Rekomendasi TOPSIS
                        </a>
                    </section>
                @endif

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-3">
                    <h2 class="font-heading text-base font-semibold text-[#172B29]">Sumber Listing &amp; Lokasi Koordinat</h2>
                    <dl class="space-y-3 text-sm">
                        <div>
                            <dt class="text-xs text-[#526461]">Koordinat Kos</dt>
                            <dd class="mt-0.5 font-medium text-[#172B29] tabular-nums">
                                {{ number_format($kos->latitude, 6, ',', '.') }}, {{ number_format($kos->longitude, 6, ',', '.') }}
                            </dd>
                        </div>
                        @if ($kampus)
                            <div>
                                <dt class="text-xs text-[#526461]">Kampus Acuan</dt>
                                <dd class="mt-0.5 font-medium text-[#172B29]">{{ $kampus['nama'] }}</dd>
                            </div>
                        @endif
                    </dl>
                    @if ($kos->tautan_sumber)
                        <div class="pt-1">
                            <a
                                href="{{ $kos->tautan_sumber }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-[#E5ECE9] bg-[#F3F6F5] px-3.5 text-xs font-semibold text-[#172B29] transition-colors duration-150 hover:bg-[#E8F6EF] hover:text-[#087A4D]"
                            >
                                Buka Halaman Listing Sumber
                            </a>
                        </div>
                    @endif
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
