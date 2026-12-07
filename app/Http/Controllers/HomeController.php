<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use App\Services\TopsisService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(TopsisService $topsisService): View
    {
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();
        $kampus = Pengaturan::koordinatKampus();
        $jumlahKosAktif = Kos::query()->aktif()->count();
        $jumlahKosLengkap = Kos::query()->aktif()->where('data_lengkap', true)->count();

        $ringkasanTopsis = null;
        if ($kampus !== null && $jumlahKosLengkap >= 2 && $kriteriaAktif->isNotEmpty() && (float) $kriteriaAktif->sum('bobot') > 0.0) {
            $hasil = $topsisService->rekomendasi();
            if (($hasil['status'] ?? null) === 'sukses') {
                $ringkasanTopsis = $hasil;
            }
        }

        return view('beranda', [
            'kriteriaAktif' => $kriteriaAktif,
            'kampus' => $kampus,
            'jumlahKosAktif' => $jumlahKosAktif,
            'jumlahKosLengkap' => $jumlahKosLengkap,
            'ringkasanTopsis' => $ringkasanTopsis,
        ]);
    }
}
