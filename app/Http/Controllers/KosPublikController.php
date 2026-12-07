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

        $potonganFasilitas = preg_split('/[;\r\n,]+/', (string) $kos->deskripsi) ?: [];
        $daftarFasilitas = [];
        $sudahTercatat = [];

        foreach ($potonganFasilitas as $item) {
            $bersih = trim($item);
            if ($bersih === '') {
                continue;
            }

            $kunciUnik = mb_strtolower((string) preg_replace('/\s+/', ' ', $bersih));
            if (isset($sudahTercatat[$kunciUnik])) {
                continue;
            }

            $sudahTercatat[$kunciUnik] = true;
            $daftarFasilitas[] = $bersih;
        }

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
