<x-app-layout title="Detail Perhitungan TOPSIS - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('home') }}" class="hover:text-[#172B29] hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('rekomendasi.hasil') }}" class="hover:text-[#172B29] hover:underline">Hasil Rekomendasi</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Detail Perhitungan TOPSIS</span>
        </nav>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Detail Perhitungan TOPSIS</h1>
                <p class="mt-1.5 text-sm text-[#526461]">
                    Transparansi enam tahap perhitungan matematis dari matriks keputusan awal hingga nilai preferensi akhir.
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap items-center gap-3">
                @if ($hasil !== null)
                    <a
                        href="{{ route('rekomendasi.hasil') }}"
                        class="inline-flex min-h-[44px] items-center justify-center whitespace-nowrap rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] transition-colors duration-150 hover:bg-[#F3F6F5]"
                    >
                        Kembali ke Hasil Rekomendasi
                    </a>
                @endif
                <a
                    href="{{ route('rekomendasi.form') }}"
                    class="inline-flex min-h-[44px] items-center justify-center whitespace-nowrap rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                >
                    Ubah Bobot Preferensi
                </a>
            </div>
        </div>

        @if ($hasil === null)
            <x-empty-state
                title="Sesi detail perhitungan tidak tersedia"
                description="Belum ada perhitungan TOPSIS yang dijalankan pada sesi ini atau sesi telah berakhir."
                actionLabel="Buka Form Rekomendasi"
                :actionUrl="route('rekomendasi.form')"
            />
        @else
            @php
                $kriteriaList = $hasil['kriteria'];
                $barisKos = $hasil['hasil'];
                $matriks = $hasil['matriks'];
                $totalBobotNormal = array_sum(array_column($kriteriaList, 'bobot_normal'));
                $jumlahCost = count(array_filter($kriteriaList, static fn (array $k): bool => $k['tipe'] === 'cost'));
                $jumlahBenefit = count(array_filter($kriteriaList, static fn (array $k): bool => $k['tipe'] === 'benefit'));
                $terbaik = $barisKos[0] ?? null;
                $kedua = $barisKos[1] ?? null;
            @endphp

            {{-- 4 Kartu Ringkasan Sesi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-stat-card label="Alternatif Dinilai" :value="count($barisKos).' Kos'" tone="success" note="Lolos filter dan lengkap" />
                <x-stat-card label="Kriteria Aktif" :value="count($kriteriaList).' Parameter'" :note="$jumlahCost.' Biaya, '.$jumlahBenefit.' Manfaat'" />
                <x-stat-card label="Filter Jenis" :value="$hasil['filter']['jenis'] === 'semua' ? 'Semua' : ucfirst($hasil['filter']['jenis'])" note="Sesuai parameter sesi terakhir" />
                <x-stat-card label="Total Bobot Normal" :value="number_format($totalBobotNormal, 4, ',', '.')" tone="success" note="Tervalidasi sama dengan 1" />
            </div>

            {{-- Jump Links Tahapan --}}
            <nav aria-label="Navigasi tahap perhitungan" class="flex flex-wrap items-center gap-2 rounded-2xl border border-[#E5ECE9] bg-white p-4">
                <span class="mr-2 text-xs font-semibold uppercase tracking-wider text-[#526461]">Lompat Tahap:</span>
                <a href="#tahap-1" class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-semibold text-[#172B29] hover:bg-[#E8F6EF] hover:text-[#087A4D]">1. Matriks X</a>
                <a href="#tahap-2" class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-semibold text-[#172B29] hover:bg-[#E8F6EF] hover:text-[#087A4D]">2. Normalisasi R</a>
                <a href="#tahap-3" class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-semibold text-[#172B29] hover:bg-[#E8F6EF] hover:text-[#087A4D]">3. Terbobot Y</a>
                <a href="#tahap-4" class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-semibold text-[#172B29] hover:bg-[#E8F6EF] hover:text-[#087A4D]">4. Solusi A+ / A-</a>
                <a href="#tahap-5-6" class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-semibold text-[#172B29] hover:bg-[#E8F6EF] hover:text-[#087A4D]">5-6. Jarak D+ / D- &amp; Preferensi V</a>
            </nav>

            <x-alert type="info">
                Seluruh nilai pada tahap 2 sampai 6 dihitung dengan presisi penuh tanpa pembulatan antara dan ditampilkan hingga 4 desimal (format Indonesia). Matriks keputusan mempertahankan nilai dan satuan asli setiap kos.
            </x-alert>

            {{-- Tahap 1: Matriks Keputusan --}}
            <x-tabel-matriks id="tahap-1" title="Tahap 1: Matriks Keputusan (X)" stepNumber="1" formula="X = [x_ij]">
                <x-slot:description>
                    Nilai asli setiap alternatif yang lolos filter beserta pembagi Euclidean untuk tiap kolom kriteria.
                </x-slot:description>

                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                        <tr>
                            <th scope="col" class="px-4 py-3">Alternatif</th>
                            @foreach ($kriteriaList as $krit)
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">
                                    {{ $krit['kode'] }}: {{ $krit['nama'] }} ({{ $krit['satuan'] }})
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                        @foreach ($barisKos as $alt)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-[#172B29]">{{ $alt['nama'] }}</td>
                                @foreach ($kriteriaList as $krit)
                                    @php $val = (float) $matriks['keputusan'][$alt['id']][$krit['id']]; @endphp
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-[#172B29] tabular-nums">
                                        @if (($krit['kunci_sistem'] ?? null) === \App\Models\Kriteria::KUNCI_HARGA)
                                            Rp{{ number_format($val, 0, ',', '.') }}
                                        @elseif (floor($val) == $val)
                                            {{ number_format($val, 0, ',', '.') }}
                                        @else
                                            {{ number_format($val, 4, ',', '.') }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-[#F3F6F5] text-xs font-semibold text-[#172B29]">
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3">Pembagi Euclidean (akar jumlah x_ij^2)</td>
                            @foreach ($kriteriaList as $krit)
                                <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                    {{ number_format((float) $matriks['pembagi'][$krit['id']], 4, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>
                    </tfoot>
                </table>
            </x-tabel-matriks>

            {{-- Tahap 2: Matriks Normalisasi --}}
            <x-tabel-matriks id="tahap-2" title="Tahap 2: Matriks Normalisasi (R)" stepNumber="2" formula="r_ij = x_ij / akar(jumlah x_ij^2)">
                <x-slot:description>
                    Normalisasi vektor untuk menyamakan skala antar kriteria. Jika seluruh nilai pada suatu kolom bernilai nol, nilai normalisasi kolom tersebut adalah 0,0000.
                </x-slot:description>

                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                        <tr>
                            <th scope="col" class="px-4 py-3">Alternatif</th>
                            @foreach ($kriteriaList as $krit)
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">{{ $krit['kode'] }} ({{ $krit['nama'] }})</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                        @foreach ($barisKos as $alt)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-[#172B29]">{{ $alt['nama'] }}</td>
                                @foreach ($kriteriaList as $krit)
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-[#172B29] tabular-nums">
                                        {{ number_format((float) $matriks['normalisasi'][$alt['id']][$krit['id']], 4, ',', '.') }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-tabel-matriks>

            {{-- Tahap 3: Matriks Normalisasi Terbobot --}}
            <x-tabel-matriks id="tahap-3" title="Tahap 3: Matriks Normalisasi Terbobot (Y)" stepNumber="3" formula="y_ij = w_j * r_ij">
                <x-slot:description>
                    Perkalian matriks normalisasi dengan bobot ternormalisasi:
                    @foreach ($kriteriaList as $krit)
                        {{ $krit['kode'] }}={{ number_format((float) $krit['bobot_normal'], 4, ',', '.') }}@if (! $loop->last), @endif
                    @endforeach
                </x-slot:description>

                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                        <tr>
                            <th scope="col" class="px-4 py-3">Alternatif</th>
                            @foreach ($kriteriaList as $krit)
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">
                                    {{ $krit['kode'] }} (w={{ number_format((float) $krit['bobot_normal'], 4, ',', '.') }})
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                        @foreach ($barisKos as $alt)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 font-medium text-[#172B29]">{{ $alt['nama'] }}</td>
                                @foreach ($kriteriaList as $krit)
                                    <td class="whitespace-nowrap px-4 py-3 text-right text-[#172B29] tabular-nums">
                                        {{ number_format((float) $matriks['terbobot'][$alt['id']][$krit['id']], 4, ',', '.') }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-tabel-matriks>

            {{-- Tahap 4: Solusi Ideal Positif & Negatif --}}
            <x-tabel-matriks id="tahap-4" title="Tahap 4: Solusi Ideal Positif (A+) dan Negatif (A-)" stepNumber="4" formula="Benefit: max/min | Cost: min/max">
                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                        <tr>
                            <th scope="col" class="px-4 py-3">Solusi Ideal</th>
                            @foreach ($kriteriaList as $krit)
                                <th scope="col" class="whitespace-nowrap px-4 py-3 text-right">
                                    {{ $krit['kode'] }} ({{ $krit['tipe'] === 'cost' ? 'Biaya' : 'Manfaat' }})
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                        <tr class="bg-[#E8F6EF]/40">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#087A4D]">Solusi Ideal Positif (A+)</td>
                            @foreach ($kriteriaList as $krit)
                                <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-[#087A4D] tabular-nums">
                                    {{ number_format((float) $matriks['ideal_positif'][$krit['id']], 4, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>
                        <tr class="bg-[#FEE2E2]/30">
                            <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#991B1B]">Solusi Ideal Negatif (A-)</td>
                            @foreach ($kriteriaList as $krit)
                                <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-[#991B1B] tabular-nums">
                                    {{ number_format((float) $matriks['ideal_negatif'][$krit['id']], 4, ',', '.') }}
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </x-tabel-matriks>

            {{-- Tahap 5 & 6: Jarak Solusi Ideal, Nilai Preferensi, dan Peringkat --}}
            <x-tabel-matriks id="tahap-5-6" title="Tahap 5 dan 6: Jarak Solusi Ideal (D+, D-), Nilai Preferensi (V), dan Peringkat" stepNumber="5-6" formula="V_i = D-_i / (D+_i + D-_i)">
                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                        <tr>
                            <th scope="col" class="px-4 py-3">Peringkat</th>
                            <th scope="col" class="px-4 py-3">Nama Kos</th>
                            <th scope="col" class="px-4 py-3 text-right">Jarak Ideal Positif (D+)</th>
                            <th scope="col" class="px-4 py-3 text-right">Jarak Ideal Negatif (D-)</th>
                            <th scope="col" class="px-4 py-3 text-right">Total (D+ + D-)</th>
                            <th scope="col" class="px-4 py-3 text-right">Nilai Preferensi (V)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                        @foreach ($barisKos as $alt)
                            <tr class="{{ $alt['peringkat'] === 1 ? 'bg-[#E8F6EF]/45' : '' }}">
                                <td class="whitespace-nowrap px-4 py-3">
                                    <x-badge-peringkat :peringkat="$alt['peringkat']" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#172B29]">
                                    <a href="{{ route('kos.show', $alt['slug'] ?? $alt['id']) }}" class="hover:text-[#087A4D] hover:underline">
                                        {{ $alt['nama'] }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-[#172B29] tabular-nums">
                                    {{ number_format((float) $alt['d_plus'], 4, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-[#172B29] tabular-nums">
                                    {{ number_format((float) $alt['d_minus'], 4, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right text-[#526461] tabular-nums">
                                    {{ number_format((float) ($alt['d_plus'] + $alt['d_minus']), 4, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-bold text-[#087A4D] tabular-nums">
                                    {{ number_format((float) $alt['preferensi'], 4, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-tabel-matriks>

            {{-- Kesimpulan Analisis Komputasi Berbasis Data Nyata --}}
            @if ($terbaik !== null)
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <div class="space-y-2 lg:max-w-2xl">
                            <h2 class="font-heading text-base font-semibold text-[#172B29]">Kesimpulan Perhitungan Sesi</h2>
                            <p class="text-sm leading-relaxed text-[#526461]">
                                Berdasarkan evaluasi {{ count($barisKos) }} alternatif kos dengan {{ count($kriteriaList) }} kriteria aktif,
                                <strong class="text-[#172B29]">{{ $terbaik['nama'] }}</strong> menempati peringkat tertinggi dengan nilai preferensi
                                <strong class="text-[#087A4D] tabular-nums">V = {{ number_format((float) $terbaik['preferensi'], 4, ',', '.') }}</strong>
                                (D+ = <span class="tabular-nums">{{ number_format((float) $terbaik['d_plus'], 4, ',', '.') }}</span>,
                                D- = <span class="tabular-nums">{{ number_format((float) $terbaik['d_minus'], 4, ',', '.') }}</span>)
                                @if ($kedua !== null)
                                    mengungguli <strong class="text-[#172B29]">{{ $kedua['nama'] }}</strong>
                                    (V = <span class="tabular-nums">{{ number_format((float) $kedua['preferensi'], 4, ',', '.') }}</span>).
                                @endif
                            </p>
                        </div>

                        <div class="rounded-xl border border-[#087A4D]/25 bg-[#E8F6EF] px-5 py-4 text-center lg:min-w-[220px]">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#087A4D]">Nilai Preferensi Tertinggi</p>
                            <p class="mt-1 text-3xl font-bold text-[#087A4D] tabular-nums">
                                {{ number_format((float) $terbaik['preferensi'], 4, ',', '.') }}
                            </p>
                            <p class="mt-1 text-xs font-medium text-[#172B29]">{{ $terbaik['nama'] }} (Peringkat 1)</p>
                        </div>
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-app-layout>
