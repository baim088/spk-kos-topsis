@props(['item', 'kriteria' => [], 'keputusan' => [], 'detailUrl' => null, 'detailLabel' => 'Lihat Detail Kos'])

@php
    $peringkat = (int) $item['peringkat'];
    $persentase = round(min(1, max(0, (float) $item['preferensi'])) * 100, 2);
    $cardStyle = match ($peringkat) {
        1 => 'border-[#087A4D] ring-1 ring-[#087A4D]/25 bg-white',
        2 => 'border-[#74827F]/45 bg-white',
        3 => 'border-[#4387C5]/45 bg-white',
        default => 'border-[#E5ECE9] bg-white',
    };
@endphp

<article {{ $attributes->merge(['class' => "rounded-2xl border p-5 sm:p-6 transition-shadow duration-150 hover:shadow-sm {$cardStyle}"]) }}>
    <div class="flex flex-col gap-5 lg:flex-row lg:items-stretch lg:justify-between">
        <div class="flex-1 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <x-badge-peringkat :peringkat="$peringkat" />
                @if (! empty($item['jenis_label']))
                    <x-status-badge variant="neutral" :label="'Kos '.$item['jenis_label']" />
                @endif
                @if ($peringkat === 1)
                    <x-status-badge variant="success" label="Rekomendasi Teratas" />
                @endif
            </div>

            <div>
                <h2 class="font-heading text-lg font-bold text-[#172B29] sm:text-xl">
                    {{ $item['nama'] }}
                </h2>
                @if (! empty($item['alamat']))
                    <p class="mt-1 text-sm text-[#526461]">{{ $item['alamat'] }}</p>
                @endif
            </div>

            {{-- Rincian Nilai Kriteria Dinamis --}}
            @if (! empty($kriteria) && ! empty($keputusan))
                <dl class="grid grid-cols-2 gap-3 rounded-xl border border-[#E5ECE9] bg-[#F3F6F5]/65 p-3.5 sm:grid-cols-3">
                    @foreach ($kriteria as $krit)
                        @php $nilaiKrit = $keputusan[$krit['id']] ?? null; @endphp
                        <div>
                            <dt class="text-[11px] font-medium text-[#526461]">
                                {{ $krit['kode'] }}: {{ $krit['nama'] }}
                            </dt>
                            <dd class="mt-0.5 text-sm font-semibold text-[#172B29] tabular-nums">
                                @if ($nilaiKrit === null)
                                    Kosong
                                @elseif (($krit['kunci_sistem'] ?? null) === \App\Models\Kriteria::KUNCI_HARGA)
                                    Rp{{ number_format((float) $nilaiKrit, 0, ',', '.') }}
                                @elseif (($krit['kunci_sistem'] ?? null) === \App\Models\Kriteria::KUNCI_KAMAR_MANDI)
                                    {{ (float) $nilaiKrit >= 1 ? 'Ada (1)' : 'Tidak (0)' }}
                                @elseif (floor((float) $nilaiKrit) == (float) $nilaiKrit)
                                    {{ number_format((float) $nilaiKrit, 0, ',', '.') }} {{ $krit['satuan'] }}
                                @else
                                    {{ number_format((float) $nilaiKrit, 2, ',', '.') }} {{ $krit['satuan'] }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <dl class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                    <div>
                        <dt class="inline text-[#526461]">Harga:</dt>
                        <dd class="inline font-semibold text-[#172B29] tabular-nums">
                            @if ($item['harga'] !== null)
                                Rp{{ number_format((float) $item['harga'], 0, ',', '.') }}/bulan
                            @else
                                Tidak tersedia
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="inline text-[#526461]">Jarak:</dt>
                        <dd class="inline font-semibold text-[#172B29] tabular-nums">
                            @if ($item['jarak'] !== null)
                                {{ number_format((float) $item['jarak'], 2, ',', '.') }} km
                            @else
                                Tidak tersedia
                            @endif
                        </dd>
                    </div>
                </dl>
            @endif
        </div>

        <div class="flex flex-col justify-between gap-4 border-t border-[#E5ECE9] pt-4 lg:w-64 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0">
            <div class="space-y-2.5">
                <div>
                    <p class="text-xs font-medium text-[#526461]">Nilai Preferensi (V<sub>i</sub>)</p>
                    <p class="mt-0.5 text-3xl font-bold text-[#087A4D] tabular-nums">
                        {{ number_format((float) $item['preferensi'], 4, ',', '.') }}
                    </p>
                </div>

                <div class="space-y-1">
                    <div class="h-2 w-full overflow-hidden rounded-full bg-[#F3F6F5]">
                        <div class="h-full rounded-full bg-[#087A4D]" style="width: {{ $persentase }}%"></div>
                    </div>
                    <div class="flex justify-between text-[11px] text-[#526461] tabular-nums">
                        <span>D<sup>+</sup>: {{ number_format((float) $item['d_plus'], 4, ',', '.') }}</span>
                        <span>D<sup>&minus;</sup>: {{ number_format((float) $item['d_minus'], 4, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <a
                href="{{ $detailUrl ?? route('kos.show', $item['slug'] ?? $item['id']) }}"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-[#087A4D] px-4 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
            >
                {{ $detailLabel }}
            </a>
        </div>
    </div>
</article>
