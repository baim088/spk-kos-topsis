<x-admin-layout title="Edit Kriteria - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('admin.kriteria.index') }}" class="hover:text-[#172B29] hover:underline">Data Kriteria</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Edit {{ $kriteria->kode }}</span>
        </nav>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29]">Edit Kriteria: {{ $kriteria->kode }}</h1>
                <p class="mt-1 text-sm text-[#526461]">Perbarui detail, sifat Manfaat/Biaya, dan bobot kriteria {{ $kriteria->nama }}.</p>
            </div>
            <a href="{{ route('admin.kriteria.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]">
                Kembali ke Data Kriteria
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 lg:col-span-8">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Parameter Kriteria Penilaian</h2>

                <form method="POST" action="{{ route('admin.kriteria.update', $kriteria) }}" class="mt-5 space-y-6" data-prevent-double-submit>
                    @csrf
                    @method('PUT')

                    @include('admin.kriteria._form', [
                        'kriteria' => $kriteria,
                        'tipeOptions' => $tipeOptions,
                    ])

                    <div class="flex flex-col-reverse gap-3 border-t border-[#E5ECE9] pt-4 sm:flex-row sm:justify-end">
                        <a
                            href="{{ route('admin.kriteria.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Batal
                        </a>
                        <button
                            type="submit"
                            data-loading-text="Menyimpan..."
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white hover:bg-[#06643F]"
                        >
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>

            <aside class="space-y-6 lg:sticky lg:top-6 lg:col-span-4">
                <section class="rounded-2xl border border-[#E5ECE9] bg-white p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-heading text-sm font-semibold text-[#172B29]">Sebaran Bobot Aktif</h2>
                        <x-status-badge variant="neutral" :label="$kriteriaAktif->count().' Kriteria'" />
                    </div>

                    @if ($kriteriaAktif->isEmpty())
                        <p class="text-xs text-[#526461]">Belum ada kriteria aktif.</p>
                    @else
                        <ul class="divide-y divide-[#E5ECE9] text-xs">
                            @foreach ($kriteriaAktif as $item)
                                <li class="flex items-center justify-between gap-2 py-2 {{ $item->id === $kriteria->id ? 'font-bold text-[#087A4D]' : 'text-[#172B29]' }}">
                                    <span>{{ $item->kode }} {{ $item->nama }}</span>
                                    <span class="tabular-nums">
                                        {{ number_format($item->bobot, 2, ',', '.') }} ({{ round($item->bobot * 100) }}%)
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex items-center justify-between border-t border-[#E5ECE9] pt-3 text-xs font-semibold">
                            <span>Total Bobot Saat Ini:</span>
                            <span class="tabular-nums text-[#087A4D]">{{ number_format($totalBobotAktif, 2, ',', '.') }}</span>
                        </div>
                    @endif
                </section>
            </aside>
        </div>
    </div>
</x-admin-layout>
