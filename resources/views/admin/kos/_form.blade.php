@props(['kos' => null, 'jenisOptions', 'kriteriaAktif', 'kampus' => null])

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
    {{-- Kolom Kiri: Form Utama --}}
    <div class="space-y-6 lg:col-span-8">
        {{-- Bagian 1: Data Umum Kos --}}
        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-heading text-base font-semibold text-[#172B29]">Data Umum Kos</h2>
                    <p class="mt-0.5 text-xs text-[#526461]">Identitas tempat kos, kategori penghuni, tautan listing, dan deskripsi fasilitas.</p>
                </div>
                <x-status-badge variant="neutral" label="Identitas Utama" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama" class="block text-sm font-medium text-[#172B29]">Nama Kos</label>
                    <input
                        id="nama"
                        name="nama"
                        type="text"
                        maxlength="255"
                        value="{{ old('nama', $kos?->nama) }}"
                        placeholder="Contoh: Kos Melati"
                        required
                        class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('nama') border-[#991B1B] @enderror"
                    >
                    @error('nama')
                        <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <span class="block text-sm font-medium text-[#172B29]">Jenis Kos</span>
                    @php $selectedJenis = old('jenis_kelamin', $kos?->jenis_kelamin?->value ?? \App\Enums\JenisKos::Putra->value); @endphp
                    <div class="mt-1.5 grid grid-cols-3 gap-2">
                        @foreach ($jenisOptions as $opsi)
                            <label class="flex min-h-[44px] cursor-pointer items-center justify-center rounded-lg border px-2 text-xs font-semibold transition-colors duration-150 has-[:checked]:border-[#087A4D] has-[:checked]:bg-[#E8F6EF] has-[:checked]:text-[#087A4D] has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-[#34C985] has-[:focus-visible]:ring-offset-1 border-[#E5ECE9] bg-white text-[#172B29] hover:bg-[#F3F6F5]">
                                <input type="radio" name="jenis_kelamin" value="{{ $opsi->value }}" class="sr-only" @checked($selectedJenis === $opsi->value)>
                                <span>{{ $opsi->label() }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-[#172B29]">Alamat Lengkap</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="2"
                    required
                    placeholder="Jalan, nomor, kelurahan, kecamatan"
                    class="mt-1.5 block w-full rounded-lg border border-[#74827F] bg-white px-3.5 py-2.5 text-sm text-[#172B29] @error('alamat') border-[#991B1B] @enderror"
                >{{ old('alamat', $kos?->alamat) }}</textarea>
                @error('alamat')
                    <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="tautan_sumber" class="block text-sm font-medium text-[#172B29]">Tautan Sumber Listing (Opsional)</label>
                <input
                    id="tautan_sumber"
                    name="tautan_sumber"
                    type="url"
                    maxlength="255"
                    value="{{ old('tautan_sumber', $kos?->tautan_sumber) }}"
                    placeholder="https://mamikos.com/room/..."
                    class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('tautan_sumber') border-[#991B1B] @enderror"
                >
                <p class="mt-1 text-xs text-[#526461]">Digunakan sebagai identitas unik saat impor ulang CSV agar data tidak terduplikasi.</p>
                @error('tautan_sumber')
                    <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-[#172B29]">Deskripsi &amp; Daftar Fasilitas (Opsional)</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="3"
                    placeholder="Contoh: AC, Kasur, Lemari, Meja Belajar, WiFi, CCTV, Penjaga Kos"
                    class="mt-1.5 block w-full rounded-lg border border-[#74827F] bg-white px-3.5 py-2.5 text-sm text-[#172B29] @error('deskripsi') border-[#991B1B] @enderror"
                >{{ old('deskripsi', $kos?->deskripsi) }}</textarea>
                <p class="mt-1 text-xs text-[#526461]">Pisahkan setiap fasilitas dengan tanda koma untuk tampilan detail kos.</p>
                @error('deskripsi')
                    <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2.5 rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] px-4 py-3">
                <input
                    id="aktif"
                    name="aktif"
                    type="checkbox"
                    value="1"
                    @checked(old('aktif', $kos?->aktif ?? true))
                    class="h-4 w-4 rounded border-[#74827F] text-[#087A4D]"
                >
                <label for="aktif" class="text-sm font-medium text-[#172B29]">Status aktif (tampil dalam pencarian rekomendasi)</label>
            </div>
        </section>

        {{-- Bagian 2: Koordinat & Lokasi Geografis --}}
        <section
            class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5"
            @if ($kampus)
                data-haversine-preview
                data-campus-lat="{{ $kampus['latitude'] }}"
                data-campus-lng="{{ $kampus['longitude'] }}"
            @endif
        >
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-heading text-base font-semibold text-[#172B29]">Koordinat &amp; Lokasi Geografis</h2>
                    <p class="mt-0.5 text-xs text-[#526461]">
                        Jarak garis lurus ke <strong class="font-semibold">{{ $kampus['nama'] ?? 'Kampus Acuan' }}</strong> dihitung otomatis menggunakan formula Haversine.
                    </p>
                </div>
                <x-status-badge variant="info" label="Formula Haversine" />
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label for="latitude" class="block text-sm font-medium text-[#172B29]">Latitude (-90 s.d. 90)</label>
                    <input
                        id="latitude"
                        name="latitude"
                        type="number"
                        step="any"
                        min="-90"
                        max="90"
                        value="{{ old('latitude', $kos?->latitude) }}"
                        placeholder="-6.3459038"
                        required
                        class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('latitude') border-[#991B1B] @enderror"
                    >
                    @error('latitude')
                        <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="longitude" class="block text-sm font-medium text-[#172B29]">Longitude (-180 s.d. 180)</label>
                    <input
                        id="longitude"
                        name="longitude"
                        type="number"
                        step="any"
                        min="-180"
                        max="180"
                        value="{{ old('longitude', $kos?->longitude) }}"
                        placeholder="106.6914715"
                        required
                        class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('longitude') border-[#991B1B] @enderror"
                    >
                    @error('longitude')
                        <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <p class="block text-sm font-medium text-[#172B29]">Pratinjau Jarak</p>
                    <div class="mt-1.5 flex min-h-[44px] items-center rounded-lg border border-[#E5ECE9] bg-[#E8F6EF]/60 px-3.5 text-sm font-bold text-[#087A4D] tabular-nums">
                        <span data-haversine-output>
                            @if ($kos !== null && $kampus !== null)
                                {{ number_format(app(\App\Services\JarakService::class)->hitungHaversine($kos->latitude, $kos->longitude, $kampus['latitude'], $kampus['longitude']), 4, ',', '.') }} km
                            @else
                                Dihitung saat simpan
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 3: Nilai Kriteria Aktif --}}
        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-heading text-base font-semibold text-[#172B29]">Nilai Kriteria Matriks TOPSIS</h2>
                    <p class="mt-0.5 text-xs text-[#526461]">
                        Masukkan angka non-negatif untuk setiap kriteria aktif. Nilai 0 valid; biarkan kosong jika data belum tersedia.
                    </p>
                </div>
                <x-status-badge variant="neutral" :label="$kriteriaAktif->count().' Kriteria Aktif'" />
            </div>

            @if ($kriteriaAktif->isEmpty())
                <x-alert type="warning" message="Belum ada kriteria aktif. Tambahkan atau aktifkan kriteria terlebih dahulu." />
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($kriteriaAktif as $kriteria)
                        @php
                            $nilaiTersimpan = $kos !== null ? $kos->nilaiUntukKriteria($kriteria->id) : null;
                        @endphp

                        @if ($kriteria->isJarakOtomatis())
                            <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5]/75 p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <label for="kriteria-jarak-readonly" class="text-sm font-medium text-[#172B29]">
                                        {{ $kriteria->kode }} - {{ $kriteria->nama }}
                                    </label>
                                    <x-status-badge variant="danger" label="Cost" />
                                </div>
                                <input
                                    id="kriteria-jarak-readonly"
                                    type="text"
                                    readonly
                                    value="{{ $nilaiTersimpan !== null ? number_format($nilaiTersimpan, 4, ',', '.').' '.$kriteria->satuan : 'Dihitung otomatis saat disimpan' }}"
                                    class="mt-2 block min-h-[44px] w-full rounded-lg border border-[#E5ECE9] bg-white px-3.5 text-sm text-[#526461] tabular-nums"
                                >
                                <p class="mt-1.5 text-xs text-[#526461]">Dihitung otomatis via formula Haversine ({{ $kriteria->satuan }}).</p>
                            </div>
                        @else
                            @php
                                $fieldKey = "nilai.{$kriteria->id}";
                                $nilaiInput = old($fieldKey, $nilaiTersimpan !== null ? rtrim(rtrim(number_format($nilaiTersimpan, 4, '.', ''), '0'), '.') : '');
                            @endphp
                            <div class="rounded-xl border border-[#E5ECE9] bg-white p-4">
                                <div class="flex items-center justify-between gap-2">
                                    <label for="nilai-{{ $kriteria->id }}" class="text-sm font-medium text-[#172B29]">
                                        {{ $kriteria->kode }} - {{ $kriteria->nama }} ({{ $kriteria->satuan }})
                                    </label>
                                    <x-status-badge
                                        :variant="$kriteria->tipe === \App\Enums\TipeKriteria::Benefit ? 'success' : 'danger'"
                                        :label="$kriteria->tipe->shortLabel()"
                                    />
                                </div>
                                <input
                                    id="nilai-{{ $kriteria->id }}"
                                    name="nilai[{{ $kriteria->id }}]"
                                    type="number"
                                    step="any"
                                    min="0"
                                    value="{{ $nilaiInput }}"
                                    placeholder="Masukkan angka (>= 0)"
                                    class="mt-2 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error($fieldKey) border-[#991B1B] @enderror"
                                >
                                @error($fieldKey)
                                    <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- Kolom Kanan: Panel Audit Kelengkapan & Kampus Acuan --}}
    <aside class="space-y-6 lg:sticky lg:top-20 lg:col-span-4">
        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-heading text-sm font-semibold text-[#172B29]">Status Kelengkapan Data</h2>
                @if ($kos !== null)
                    <x-status-badge
                        :variant="$kos->isDataLengkap($kriteriaAktif) ? 'success' : 'warning'"
                        :label="$kos->isDataLengkap($kriteriaAktif) ? 'Data Lengkap' : 'Belum Lengkap'"
                    />
                @else
                    <x-status-badge variant="neutral" label="Entri Baru" />
                @endif
            </div>

            <ul class="divide-y divide-[#E5ECE9] text-xs">
                @foreach ($kriteriaAktif as $kriteria)
                    @php
                        $nilaiCek = $kos !== null ? $kos->nilaiUntukKriteria($kriteria->id) : null;
                    @endphp
                    <li class="flex items-center justify-between gap-2 py-2">
                        <span class="text-[#172B29]">{{ $kriteria->kode }}: {{ $kriteria->nama }}</span>
                        @if ($kriteria->isJarakOtomatis())
                            <span class="font-semibold text-[#087A4D]">Otomatis</span>
                        @elseif ($nilaiCek !== null)
                            <span class="font-semibold text-[#087A4D] tabular-nums">Terisi</span>
                        @else
                            <span class="font-medium text-[#854D0E]">{{ $kos !== null ? 'Kosong' : 'Menunggu input' }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>

            <p class="text-xs leading-relaxed text-[#526461]">
                Sesuai kaidah TOPSIS, kos dengan nilai kriteria kosong otomatis dikecualikan dari normalisasi agar hasil tidak bias.
            </p>
        </section>

        <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-3">
            <h2 class="font-heading text-sm font-semibold text-[#172B29]">Titik Acuan Kampus</h2>
            @if ($kampus)
                <div class="rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] p-3.5 text-xs space-y-1">
                    <p class="font-semibold text-[#172B29]">{{ $kampus['nama'] }}</p>
                    <p class="text-[#526461] tabular-nums">
                        {{ number_format($kampus['latitude'], 6, ',', '.') }}, {{ number_format($kampus['longitude'], 6, ',', '.') }}
                    </p>
                </div>
                <p class="text-xs text-[#526461]">Radius bumi Haversine: 6.371 km.</p>
            @else
                <x-alert type="warning" message="Koordinat kampus belum diatur. Jarak belum dapat dihitung." />
            @endif
        </section>
    </aside>
</div>
