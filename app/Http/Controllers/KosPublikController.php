<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use Illuminate\View\View;

class KosPublikController extends Controller
{
    public function show(Kos $kos): View
    {
        if (! $kos->aktif) {
            abort(404);
        }

        $kos->load('nilaiKos');
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();
        $kampus = Pengaturan::koordinatKampus();

        $daftarFasilitas = array_values(array_filter(
            array_map('trim', explode(',', (string) $kos->deskripsi)),
            static fn (string $item): bool => $item !== ''
        ));

        $sesiTerakhir = session('rekomendasi.terakhir');
        $sesiItem = null;
        $sesiKriteria = [];

        if (is_array($sesiTerakhir) && ($sesiTerakhir['status'] ?? null) === 'sukses') {
            $sesiKriteria = $sesiTerakhir['kriteria'] ?? [];
            foreach ($sesiTerakhir['hasil'] ?? [] as $item) {
                if ((int) ($item['id'] ?? 0) === $kos->id) {
                    $sesiItem = $item;
                    break;
                }
            }
        }

        return view('kos.show', [
            'kos' => $kos,
            'kriteriaAktif' => $kriteriaAktif,
            'kampus' => $kampus,
            'daftarFasilitas' => $daftarFasilitas,
            'dataLengkap' => $kos->isDataLengkap($kriteriaAktif),
            'sesiItem' => $sesiItem,
            'sesiKriteria' => $sesiKriteria,
        ]);
    }
}
