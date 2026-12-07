<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanRequest;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use App\Services\JarakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function edit(): View
    {
        $kampus = Pengaturan::koordinatKampus();
        $kriteriaJarak = Kriteria::query()
            ->where('kunci_sistem', Kriteria::KUNCI_JARAK)
            ->first();

        $sampelKos = Kos::query()
            ->with('nilaiKos')
            ->orderBy('id')
            ->limit(5)
            ->get();

        return view('admin.pengaturan.edit', [
            'kampusNama' => $kampus['nama'] ?? (Pengaturan::ambil(Pengaturan::KUNCI_KAMPUS_NAMA) ?? ''),
            'kampusLat' => $kampus['latitude'] ?? (Pengaturan::ambil(Pengaturan::KUNCI_KAMPUS_LAT) ?? ''),
            'kampusLng' => $kampus['longitude'] ?? (Pengaturan::ambil(Pengaturan::KUNCI_KAMPUS_LNG) ?? ''),
            'jumlahKos' => Kos::query()->count(),
            'sampelKos' => $sampelKos,
            'kriteriaJarak' => $kriteriaJarak,
        ]);
    }

    public function update(UpdatePengaturanRequest $request, JarakService $jarakService): RedirectResponse
    {
        $data = $request->validated();

        $jumlahDiperbarui = DB::transaction(function () use ($data, $jarakService): int {
            Pengaturan::tetapkan(
                Pengaturan::KUNCI_KAMPUS_NAMA,
                $data['kampus_nama'],
                'Nama resmi kampus acuan untuk perhitungan jarak kos.'
            );
            Pengaturan::tetapkan(
                Pengaturan::KUNCI_KAMPUS_LAT,
                (string) $data['kampus_lat'],
                'Koordinat garis lintang (latitude) titik acuan kampus.'
            );
            Pengaturan::tetapkan(
                Pengaturan::KUNCI_KAMPUS_LNG,
                (string) $data['kampus_lng'],
                'Koordinat garis bujur (longitude) titik acuan kampus.'
            );

            return $jarakService->hitungUlangSemuaKos();
        });

        return redirect()
            ->route('admin.pengaturan.edit')
            ->with('sukses', "Pengaturan kampus berhasil disimpan. Jarak untuk {$jumlahDiperbarui} data kos telah dihitung ulang.");
    }
}
