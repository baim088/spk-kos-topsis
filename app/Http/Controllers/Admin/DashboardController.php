<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisKos;
use App\Enums\TipeKriteria;
use App\Http\Controllers\Controller;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $daftarKriteria = Kriteria::query()->terurut()->get();
        $kriteriaAktif = $daftarKriteria->where('aktif', true)->values();
        $totalBobotAktif = (float) $kriteriaAktif->sum('bobot');
        $bobotValid = $kriteriaAktif->isNotEmpty() && abs($totalBobotAktif - 1.0) <= 0.0001;
        $jumlahBenefit = $kriteriaAktif->where('tipe', TipeKriteria::Benefit)->count();
        $jumlahCost = $kriteriaAktif->where('tipe', TipeKriteria::Cost)->count();

        $semuaKos = Kos::query()
            ->with('nilaiKos')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $totalKos = $semuaKos->count();
        $kosAktif = $semuaKos->where('aktif', true)->count();
        $dataLengkap = $semuaKos->filter(
            fn (Kos $kos): bool => $kos->isDataLengkap($kriteriaAktif)
        )->count();
        $dataTidakLengkap = $totalKos - $dataLengkap;
        $persentaseLengkap = $totalKos > 0 ? round(($dataLengkap / $totalKos) * 100, 1) : 0.0;

        $sebaranJenis = [];
        foreach (JenisKos::cases() as $jenis) {
            $sebaranJenis[] = [
                'jenis' => $jenis,
                'jumlah' => $semuaKos->where('jenis_kelamin', $jenis)->count(),
            ];
        }

        $kriteriaHarga = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_HARGA);
        $kriteriaJarak = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_JARAK);

        return view('admin.dashboard', [
            'totalKos' => $totalKos,
            'kosAktif' => $kosAktif,
            'dataLengkap' => $dataLengkap,
            'dataTidakLengkap' => $dataTidakLengkap,
            'persentaseLengkap' => $persentaseLengkap,
            'totalKriteria' => $daftarKriteria->count(),
            'kriteriaAktif' => $kriteriaAktif,
            'jumlahBenefit' => $jumlahBenefit,
            'jumlahCost' => $jumlahCost,
            'totalBobotAktif' => $totalBobotAktif,
            'bobotValid' => $bobotValid,
            'sebaranJenis' => $sebaranJenis,
            'kosTerbaru' => $semuaKos->take(5),
            'kriteriaHarga' => $kriteriaHarga,
            'kriteriaJarak' => $kriteriaJarak,
            'kampus' => Pengaturan::koordinatKampus(),
        ]);
    }
}
