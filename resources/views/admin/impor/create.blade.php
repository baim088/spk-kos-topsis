<x-admin-layout title="Impor Data CSV - SPK Kos">
    <div class="space-y-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-[#526461]">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-[#172B29] hover:underline">Admin</a>
            <span aria-hidden="true">/</span>
            <span class="font-medium text-[#172B29]">Impor Data CSV</span>
        </nav>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-bold text-[#172B29] sm:text-3xl">Impor Data Kos via CSV</h1>
                <p class="mt-1 text-sm text-[#526461]">
                    Unggah berkas CSV hasil pengumpulan data listing Mamikos untuk menambahkan atau memperbarui data kos.
                </p>
            </div>

            <a
                href="{{ route('admin.impor.template') }}"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-lg border border-[#087A4D] bg-white px-4 text-sm font-semibold text-[#087A4D] hover:bg-[#E8F6EF]"
            >
                Unduh Template CSV (.csv)
            </a>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
            {{-- Form Unggah --}}
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 lg:col-span-7">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Unggah Berkas CSV</h2>
                <p class="mt-1 text-xs text-[#526461]">
                    Mendukung format .csv atau .txt dengan pemisah koma (,) atau titik koma (;), ukuran maksimal 2 MB (2.048 KB).
                </p>

                <form method="POST" action="{{ route('admin.impor.store') }}" enctype="multipart/form-data" class="mt-5 space-y-5" data-prevent-double-submit>
                    @csrf

                    <div
                        data-csv-dropzone
                        class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed border-[#74827F] bg-[#F3F6F5]/60 px-6 py-10 text-center transition-colors duration-150"
                    >
                        <svg class="h-10 w-10 text-[#087A4D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0-4 4m4-4 4 4M4 17v2a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-2" />
                        </svg>
                        <p class="mt-3 text-sm font-medium text-[#172B29]">
                            Tarik dan letakkan berkas CSV di sini, atau pilih berkas dari komputer Anda
                        </p>
                        <label
                            for="file_csv"
                            class="mt-4 inline-flex min-h-[44px] items-center justify-center rounded-lg border border-[#74827F] bg-white px-4 text-sm font-semibold text-[#172B29] hover:bg-[#F3F6F5]"
                        >
                            Pilih File CSV
                        </label>
                        <input
                            id="file_csv"
                            name="file_csv"
                            type="file"
                            accept=".csv,.txt,text/csv"
                            required
                            class="sr-only"
                        >
                        <p data-csv-filename class="mt-3 text-xs text-[#526461]">Belum ada berkas CSV dipilih.</p>
                    </div>

                    @error('file_csv')
                        <p class="text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                    @enderror

                    <div class="flex justify-end">
                        <button
                            type="submit"
                            data-loading-text="Memproses CSV..."
                            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
                        >
                            Unggah dan Proses CSV
                        </button>
                    </div>
                </form>
            </section>

            {{-- Kebijakan & Kolom Wajib --}}
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-4 lg:col-span-5">
                <h2 class="font-heading text-base font-semibold text-[#172B29]">Kebijakan Pembaruan &amp; Kolom Wajib</h2>
                <p class="text-xs leading-relaxed text-[#526461]">
                    Baris pertama file CSV wajib memuat seluruh kolom berikut. Jangan menyertakan kolom jarak karena jarak dihitung otomatis via Haversine.
                </p>

                <ul class="flex flex-wrap gap-1.5">
                    @foreach ($kolomWajib as $kolom)
                        <li class="rounded-md border border-[#E5ECE9] bg-[#F3F6F5] px-2.5 py-1 font-mono text-xs text-[#172B29]">
                            {{ $kolom }}
                        </li>
                    @endforeach
                </ul>

                <div class="space-y-2.5 border-t border-[#E5ECE9] pt-4 text-xs leading-relaxed text-[#526461]">
                    <p><strong class="text-[#172B29]">Pembaruan Otomatis (Upsert):</strong> Data dengan tautan sumber (<code class="font-mono text-[#172B29]">url_sumber</code>) yang sama akan diperbarui, bukan diduplikasi.</p>
                    <p><strong class="text-[#172B29]">Validasi Ketat:</strong> Baris dengan harga atau koordinat kosong akan ditolak dan dicatat nomor baris serta alasannya.</p>
                    <p><strong class="text-[#172B29]">Impor Internal:</strong> Seluruh proses impor membaca file CSV unggahan Anda secara langsung tanpa scraping otomatis di server.</p>
                </div>
            </section>
        </div>

        {{-- Hasil Validasi & Impor --}}
        @if (is_array($hasilImpor))
            <section class="rounded-2xl border border-[#E5ECE9] bg-white p-6 space-y-6">
                <h2 class="font-heading text-lg font-semibold text-[#172B29]">Ringkasan Hasil Impor</h2>

                @if (! $hasilImpor['status_header'])
                    <x-alert type="danger" :message="$hasilImpor['pesan_header']" />
                @else
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <x-stat-card label="Total Baris CSV" :value="$hasilImpor['total_baris']" note="Baris data terbaca" />
                        <x-stat-card
                            label="Berhasil Diproses"
                            :value="$hasilImpor['berhasil']"
                            tone="success"
                            :note="$hasilImpor['dibuat'].' baru, '.$hasilImpor['diperbarui'].' diperbarui'"
                        />
                        <x-stat-card
                            label="Ditolak (Gagal)"
                            :value="$hasilImpor['gagal']"
                            :tone="$hasilImpor['gagal'] > 0 ? 'danger' : 'neutral'"
                            :note="$hasilImpor['gagal'] > 0 ? 'Lihat rincian alasan di bawah' : 'Semua baris valid'"
                        />
                    </div>

                    @if (! empty($hasilImpor['pratinjau_berhasil']))
                        <div class="space-y-3">
                            <h3 class="font-heading text-sm font-semibold text-[#172B29]">
                                Pratinjau Data Berhasil (maksimal 5 entri pertama)
                            </h3>
                            <div class="overflow-x-auto rounded-xl border border-[#E5ECE9]">
                                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                                    <thead class="bg-[#F3F6F5] text-xs font-semibold text-[#526461]">
                                        <tr>
                                            <th scope="col" class="px-4 py-3">Nama Kos</th>
                                            <th scope="col" class="px-4 py-3">Jenis</th>
                                            <th scope="col" class="px-4 py-3 text-right">Harga (C1)</th>
                                            <th scope="col" class="px-4 py-3 text-right">Jarak (C2)</th>
                                            <th scope="col" class="px-4 py-3">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                                        @foreach ($hasilImpor['pratinjau_berhasil'] as $item)
                                            <tr>
                                                <td class="px-4 py-3 font-medium text-[#172B29]">
                                                    {{ $item['nama'] }}
                                                    <span class="block text-xs font-normal text-[#526461]">{{ $item['alamat'] }}</span>
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3">
                                                    <x-status-badge variant="neutral" :label="$item['jenis_label']" />
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                    Rp{{ number_format((float) $item['harga'], 0, ',', '.') }}
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums">
                                                    {{ $item['jarak'] !== null ? number_format((float) $item['jarak'], 2, ',', '.').' km' : '-' }}
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3">
                                                    <x-status-badge :variant="$item['status'] === 'Diperbarui' ? 'info' : 'success'" :label="$item['status']" />
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if (! empty($hasilImpor['daftar_error']))
                        <div class="space-y-3">
                            <h3 class="font-heading text-sm font-semibold text-[#991B1B]">
                                Daftar Baris Gagal &amp; Alasan Validasi ({{ count($hasilImpor['daftar_error']) }})
                            </h3>
                            <div class="overflow-x-auto rounded-xl border border-[#E5ECE9]">
                                <table class="min-w-full divide-y divide-[#E5ECE9] text-left text-sm">
                                    <thead class="bg-[#FEE2E2]/60 text-xs font-semibold text-[#991B1B]">
                                        <tr>
                                            <th scope="col" class="px-4 py-3">Baris CSV</th>
                                            <th scope="col" class="px-4 py-3">Nama Kos</th>
                                            <th scope="col" class="px-4 py-3">Tautan Sumber</th>
                                            <th scope="col" class="px-4 py-3">Alasan Penolakan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E5ECE9] bg-white">
                                        @foreach ($hasilImpor['daftar_error'] as $err)
                                            <tr>
                                                <td class="whitespace-nowrap px-4 py-3 font-semibold text-[#172B29] tabular-nums">
                                                    Baris {{ $err['baris'] }}
                                                </td>
                                                <td class="whitespace-nowrap px-4 py-3 text-[#172B29]">
                                                    {{ $err['nama'] }}
                                                </td>
                                                <td class="max-w-xs truncate px-4 py-3 text-xs text-[#526461]">
                                                    {{ $err['tautan_sumber'] ?? '-' }}
                                                </td>
                                                <td class="px-4 py-3 text-[#991B1B]">
                                                    {{ $err['alasan'] }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                @endif
            </section>
        @endif
    </div>
</x-admin-layout>
