@php
    $routePrefix = $routePrefix ?? 'rekomendasi';
    $isAdmin = $isAdmin ?? false;
@endphp

<div class="space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
        @if ($isAdmin)
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
        @else
            <a href="{{ route('home') }}" class="hover:text-[#172B29] hover:underline">Beranda</a>
        @endif
        <span aria-hidden="true">/</span>
        <span class="font-medium text-[#172B29]">{{ $isAdmin ? 'Hitung Rekomendasi TOPSIS' : 'Form Rekomendasi' }}</span>
    </nav>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">
                {{ $isAdmin ? 'Hitung Rekomendasi Kos (Admin)' : 'Form Rekomendasi Kos' }}
            </h1>
            <p class="mt-1.5 text-sm text-[#526461]">
                Tentukan batasan pencarian dan atur preferensi bobot kriteria sesuai kebutuhan sebelum perhitungan TOPSIS dijalankan.
            </p>
        </div>
        @if ($kampus)
            <span class="inline-flex shrink-0 items-center rounded-lg border border-[#E5ECE9] bg-white px-3.5 py-2 text-xs font-medium text-[#172B29] tabular-nums">
                Titik Acuan: {{ $kampus['nama'] }} ({{ number_format($kampus['latitude'], 4, ',', '.') }}, {{ number_format($kampus['longitude'], 4, ',', '.') }})
            </span>
        @endif
    </div>

    @if (! $konfigurasiValid)
        <x-alert type="warning">
            Konfigurasi kriteria aktif atau koordinat kampus acuan belum lengkap. Lengkapi pengaturan kriteria dan titik kampus terlebih dahulu sebelum menjalankan perhitungan TOPSIS.
        </x-alert>
    @endif

    @if ($errors->any())
        <x-alert type="danger" :message="$errors->first()" />
    @endif

    <form
        method="POST"
        action="{{ route("{$routePrefix}.hitung") }}"
        class="space-y-6"
        data-weight-form
        data-config-valid="{{ $konfigurasiValid ? '1' : '0' }}"
        data-prevent-double-submit
    >
        @csrf

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Kolom Kiri: Bagian A Filter Pencarian --}}
            <div class="space-y-6 lg:sticky lg:top-24 lg:col-span-5">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5">
                    <div>
                        <h2 class="font-heading text-lg font-semibold text-[#172B29]">Bagian A: Filter Pencarian</h2>
                        <p class="mt-0.5 text-xs text-[#526461]">Kosongkan batas harga atau jarak jika tidak ingin membatasi.</p>
                    </div>

                    @php
                        $selectedJenis = old('jenis', $sesiInput['jenis'] ?? 'semua');
                        $oldHarga = old('harga_maksimum', $sesiInput['harga_maksimum'] ?? '');
                        $oldJarak = old('jarak_maksimum', $sesiInput['jarak_maksimum'] ?? '');
                    @endphp

                    <div>
                        <span class="block text-sm font-medium text-[#172B29]">Jenis Kos</span>
                        <div class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-2">
                            <label class="flex min-h-[44px] cursor-pointer items-center justify-center rounded-lg border px-3 text-sm font-medium transition-colors duration-150 has-[:checked]:border-[#087A4D] has-[:checked]:bg-[#E8F6EF] has-[:checked]:text-[#087A4D] has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#34C985] has-[:focus-visible]:ring-offset-1 border-[#E5ECE9] bg-white text-[#172B29] hover:bg-[#F3F6F5]">
                                <input type="radio" name="jenis" value="semua" class="sr-only" @checked($selectedJenis === 'semua')>
                                <span>Semua Jenis</span>
                            </label>
                            @foreach ($jenisOptions as $opsi)
                                <label class="flex min-h-[44px] cursor-pointer items-center justify-center rounded-lg border px-3 text-sm font-medium transition-colors duration-150 has-[:checked]:border-[#087A4D] has-[:checked]:bg-[#E8F6EF] has-[:checked]:text-[#087A4D] has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#34C985] has-[:focus-visible]:ring-offset-1 border-[#E5ECE9] bg-white text-[#172B29] hover:bg-[#F3F6F5]">
                                    <input type="radio" name="jenis" value="{{ $opsi->value }}" class="sr-only" @checked($selectedJenis === $opsi->value)>
                                    <span>{{ $opsi->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('jenis')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_maksimum" class="block text-sm font-medium text-[#172B29]">Harga Maksimum (Rp/bulan)</label>
                        <input
                            id="harga_maksimum"
                            name="harga_maksimum"
                            type="number"
                            step="1000"
                            min="0"
                            value="{{ $oldHarga }}"
                            placeholder="Contoh: 1500000"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('harga_maksimum') border-[#991B1B] @enderror"
                        >
                        <p class="mt-1 text-xs text-[#526461]">Kos dengan harga melebihi batas ini akan disaring sebelum perhitungan.</p>
                        @error('harga_maksimum')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="jarak_maksimum" class="block text-sm font-medium text-[#172B29]">Jarak Maksimum (km)</label>
                        <input
                            id="jarak_maksimum"
                            name="jarak_maksimum"
                            type="number"
                            step="0.1"
                            min="0"
                            value="{{ $oldJarak }}"
                            placeholder="Contoh: 2.5"
                            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('jarak_maksimum') border-[#991B1B] @enderror"
                        >
                        <p class="mt-1 text-xs text-[#526461]">
                            Jarak garis lurus ke {{ $kampus['nama'] ?? 'kampus acuan' }} menggunakan formula Haversine.
                        </p>
                        @error('jarak_maksimum')
                            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#526461]">Kesiapan Data Basis Data</p>
                    <div class="flex items-baseline justify-between gap-2">
                        <p class="text-xl font-bold text-[#172B29] tabular-nums">
                            {{ $jumlahKosLengkap }} dari {{ $jumlahKosAktif }} Kos Siap Hitung
                        </p>
                        @if ($jumlahKosAktif > 0)
                            <x-status-badge
                                :variant="$jumlahKosLengkap >= 2 ? 'success' : 'warning'"
                                :label="$jumlahKosLengkap >= 2 ? 'Siap TOPSIS' : 'Perlu >= 2 kos lengkap'"
                            />
                        @endif
                    </div>
                    <p class="text-xs text-[#526461]">
                        Hanya kos aktif yang memiliki seluruh nilai kriteria lengkap yang diikutsertakan pada matriks keputusan.
                    </p>
                </section>
            </div>

            {{-- Kolom Kanan: Bagian B Bobot Kriteria --}}
            <div class="lg:col-span-7">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-heading text-lg font-semibold text-[#172B29]">Bagian B: Bobot Kriteria</h2>
                            <p class="mt-0.5 text-xs text-[#526461]">
                                Penyesuaian bobot hanya berlaku untuk sesi perhitungan ini dan tidak mengubah bobot bawaan di Data Kriteria.
                            </p>
                        </div>
                        <button
                            type="button"
                            data-reset-weights
                            class="inline-flex min-h-[40px] shrink-0 items-center justify-center rounded-lg border border-[#E5ECE9] bg-white px-3.5 text-xs font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Reset Bobot Default
                        </button>
                    </div>

                    <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-4" aria-live="polite">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-sm font-medium text-[#172B29]">Total Bobot:</span>
                            <span data-weight-total class="text-base font-bold text-[#172B29] tabular-nums">
                                {{ round($totalBobotDefault * 100) }}%
                            </span>
                        </div>
                        <p data-weight-status class="mt-1.5 text-xs font-medium text-[#526461]"></p>
                    </div>

                    @if ($kriteriaAktif->isEmpty())
                        <x-empty-state
                            title="Kriteria penilaian belum tersedia"
                            description="Belum ada kriteria aktif yang dapat digunakan untuk pembobotan."
                        />
                    @else
                        <div class="space-y-3.5">
                            @foreach ($kriteriaAktif as $kriteria)
                                @php
                                    $bobotSesi = $sesiInput['bobot'][$kriteria->id] ?? null;
                                    $nilaiAwal = old("bobot.{$kriteria->id}", $bobotSesi !== null ? $bobotSesi : $kriteria->bobot);
                                    $formatDesimal = static function (float $angka): string {
                                        $teks = number_format($angka, 4, '.', '');
                                        $bagian = explode('.', $teks);
                                        $pecahan = rtrim($bagian[1] ?? '', '0');

                                        return $bagian[0].'.'.str_pad($pecahan, 2, '0');
                                    };
                                    $formattedBobot = $formatDesimal((float) $nilaiAwal);
                                    $defaultBobot = $formatDesimal((float) $kriteria->bobot);
                                @endphp
                                <div class="rounded-xl border border-[#E5ECE9] p-4">
                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="space-y-1">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="rounded bg-[#F3F6F5] px-2 py-0.5 text-xs font-semibold text-[#172B29] tabular-nums">
                                                    {{ $kriteria->kode }}
                                                </span>
                                                <label for="bobot-input-{{ $kriteria->id }}" class="text-sm font-semibold text-[#172B29]">
                                                    {{ $kriteria->nama }}
                                                </label>
                                                @if ($kriteria->tipe === \App\Enums\TipeKriteria::Benefit)
                                                    <x-status-badge variant="success" label="Manfaat (Benefit)" />
                                                @else
                                                    <x-status-badge variant="danger" label="Biaya (Cost)" />
                                                @endif
                                            </div>
                                            <p class="text-xs text-[#526461]">
                                                {{ $kriteria->tipe->description() }} (satuan: {{ $kriteria->satuan }}).
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-3 sm:w-64">
                                            <label for="bobot-slider-{{ $kriteria->id }}" class="sr-only">
                                                Penggeser bobot {{ $kriteria->nama }}
                                            </label>
                                            <input
                                                id="bobot-slider-{{ $kriteria->id }}"
                                                type="range"
                                                min="0"
                                                max="1"
                                                step="0.01"
                                                value="{{ min(1, max(0, (float) $nilaiAwal)) }}"
                                                class="h-2 flex-1 accent-[#087A4D]"
                                            >
                                            <input
                                                id="bobot-input-{{ $kriteria->id }}"
                                                name="bobot[{{ $kriteria->id }}]"
                                                type="number"
                                                min="0"
                                                step="0.0001"
                                                value="{{ $formattedBobot }}"
                                                data-weight-input
                                                data-sync-slider="bobot-slider-{{ $kriteria->id }}"
                                                data-default-weight="{{ $defaultBobot }}"
                                                required
                                                class="min-h-[44px] w-24 rounded-lg border border-[#74827F] bg-white px-3 text-right text-sm font-semibold text-[#172B29] tabular-nums @error("bobot.{$kriteria->id}") border-[#991B1B] @enderror"
                                            >
                                        </div>
                                    </div>
                                    @error("bobot.{$kriteria->id}")
                                        <p class="mt-2 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>

        {{-- Bar Aksi Bawah --}}
        <div class="flex flex-col gap-4 rounded-2xl border border-[#E5ECE9] bg-white p-5 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs leading-relaxed text-[#526461]">
                Algoritma TOPSIS akan mengurutkan alternatif kos yang lolos filter berdasarkan kedekatan relatif terhadap solusi ideal positif (A<sup>+</sup>) dan negatif (A<sup>&minus;</sup>).
            </p>
            <button
                type="submit"
                @disabled(! $konfigurasiValid)
                data-loading-text="Menghitung TOPSIS..."
                class="inline-flex min-h-[48px] shrink-0 items-center justify-center rounded-lg bg-[#087A4D] px-6 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F] disabled:bg-[#74827F]"
            >
                Hitung Rekomendasi
            </button>
        </div>
    </form>

    {{-- 3 Kartu Penjelasan Metode --}}
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-2xl border border-[#E5ECE9] bg-white p-5">
            <h3 class="font-heading text-sm font-semibold text-[#172B29]">Normalisasi Otomatis</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-[#526461]">
                Perhitungan menggunakan normalisasi vektor Euclidean dan matriks terbobot secara serentak untuk seluruh alternatif layak.
            </p>
        </div>
        <div class="rounded-2xl border border-[#E5ECE9] bg-white p-5">
            <h3 class="font-heading text-sm font-semibold text-[#172B29]">Jarak Garis Lurus Haversine</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-[#526461]">
                Jarak dihitung otomatis dari koordinat masing-masing kos ke koordinat kampus acuan yang dikonfigurasi admin.
            </p>
        </div>
        <div class="rounded-2xl border border-[#E5ECE9] bg-white p-5">
            <h3 class="font-heading text-sm font-semibold text-[#172B29]">Transparansi Penuh</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-[#526461]">
                Setiap hasil rekomendasi disertai rincian lengkap enam tahapan perhitungan TOPSIS dari matriks X hingga nilai V<sub>i</sub>.
            </p>
        </div>
    </section>
</div>
