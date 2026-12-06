@props(['kriteria' => null, 'tipeOptions', 'urutanDefault' => 1])

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="kode" class="block text-sm font-medium text-[#172B29]">Kode Kriteria</label>
            <input
                id="kode"
                name="kode"
                type="text"
                maxlength="20"
                value="{{ old('kode', $kriteria?->kode) }}"
                placeholder="Contoh: C7"
                required
                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('kode') border-[#991B1B] @enderror"
            >
            @error('kode')
                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="satuan" class="block text-sm font-medium text-[#172B29]">Satuan Ukur</label>
            <input
                id="satuan"
                name="satuan"
                type="text"
                maxlength="50"
                value="{{ old('satuan', $kriteria?->satuan) }}"
                placeholder="Contoh: poin, km, m2"
                required
                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('satuan') border-[#991B1B] @enderror"
            >
            @error('satuan')
                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="nama" class="block text-sm font-medium text-[#172B29]">Nama Kriteria</label>
        <input
            id="nama"
            name="nama"
            type="text"
            maxlength="255"
            value="{{ old('nama', $kriteria?->nama) }}"
            placeholder="Contoh: Akses Transportasi"
            required
            class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] @error('nama') border-[#991B1B] @enderror"
        >
        @error('nama')
            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <span class="block text-sm font-medium text-[#172B29]">Tipe Sifat Kriteria</span>
        @php $selectedTipe = old('tipe', $kriteria?->tipe?->value ?? \App\Enums\TipeKriteria::Benefit->value); @endphp
        <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-2">
            @foreach ($tipeOptions as $opsi)
                <label class="flex cursor-pointer flex-col gap-1 rounded-xl border p-4 transition-colors duration-150 has-[:checked]:border-[#087A4D] has-[:checked]:bg-[#E8F6EF]/60 border-[#E5ECE9] bg-white hover:bg-[#F3F6F5]">
                    <span class="flex items-center gap-2 text-sm font-semibold text-[#172B29]">
                        <input
                            type="radio"
                            name="tipe"
                            value="{{ $opsi->value }}"
                            @checked($selectedTipe === $opsi->value)
                            class="h-4 w-4 accent-[#087A4D]"
                        >
                        <span>{{ $opsi->label() }}</span>
                    </span>
                    <span class="pl-6 text-xs text-[#526461]">{{ $opsi->description() }}.</span>
                </label>
            @endforeach
        </div>
        @error('tipe')
            <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="bobot" class="block text-sm font-medium text-[#172B29]">Bobot (0 s.d. 1)</label>
            <input
                id="bobot"
                name="bobot"
                type="number"
                step="0.0001"
                min="0"
                max="1"
                value="{{ old('bobot', $kriteria !== null ? number_format($kriteria->bobot, 4, '.', '') : '0.1000') }}"
                required
                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('bobot') border-[#991B1B] @enderror"
            >
            @error('bobot')
                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="urutan" class="block text-sm font-medium text-[#172B29]">Urutan Tampilan</label>
            <input
                id="urutan"
                name="urutan"
                type="number"
                min="0"
                max="999"
                value="{{ old('urutan', $kriteria?->urutan ?? $urutanDefault) }}"
                class="mt-1.5 block min-h-[44px] w-full rounded-lg border border-[#74827F] bg-white px-3.5 text-sm text-[#172B29] tabular-nums @error('urutan') border-[#991B1B] @enderror"
            >
            @error('urutan')
                <p class="mt-1 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-2.5 rounded-xl border border-[#E5ECE9] bg-[#F3F6F5] px-4 py-3">
        <input
            id="aktif"
            name="aktif"
            type="checkbox"
            value="1"
            @checked(old('aktif', $kriteria?->aktif ?? true))
            class="h-4 w-4 rounded border-[#74827F] text-[#087A4D]"
        >
        <label for="aktif" class="text-sm font-medium text-[#172B29]">Status kriteria aktif (ikut dalam kalkulasi matriks TOPSIS)</label>
    </div>
</div>
