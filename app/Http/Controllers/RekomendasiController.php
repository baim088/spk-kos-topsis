<?php

namespace App\Http\Controllers;

use App\Enums\JenisKos;
use App\Http\Requests\RekomendasiRequest;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RekomendasiController extends Controller
{
    public function form(Request $request): View
    {
        $konteks = $this->konteks($request);
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();
        $kampus = Pengaturan::koordinatKampus();
        $totalBobotDefault = (float) $kriteriaAktif->sum('bobot');

        $konfigurasiValid = $kriteriaAktif->isNotEmpty()
            && $totalBobotDefault > 0.0
            && $kampus !== null;

        $sesiInput = $request->session()->get($konteks['sessionInputKey'], []);

        return view("{$konteks['viewPrefix']}.form", [
            'kriteriaAktif' => $kriteriaAktif,
            'jenisOptions' => JenisKos::cases(),
            'kampus' => $kampus,
            'totalBobotDefault' => $totalBobotDefault,
            'konfigurasiValid' => $konfigurasiValid,
            'sesiInput' => is_array($sesiInput) ? $sesiInput : [],
            'jumlahKosAktif' => Kos::query()->aktif()->count(),
            'jumlahKosLengkap' => Kos::query()->aktif()->where('data_lengkap', true)->count(),
            'routePrefix' => $konteks['routePrefix'],
            'isAdmin' => $konteks['isAdmin'],
        ]);
    }

    public function hitung(RekomendasiRequest $request, TopsisService $topsisService): RedirectResponse
    {
        $konteks = $this->konteks($request);
        $validated = $request->validated();

        $filter = [
            'jenis' => $validated['jenis'] ?? 'semua',
            'harga_maksimum' => $validated['harga_maksimum'] ?? null,
            'jarak_maksimum' => $validated['jarak_maksimum'] ?? null,
        ];

        $bobotOverride = [];
        if (isset($validated['bobot']) && is_array($validated['bobot'])) {
            foreach ($validated['bobot'] as $kriteriaId => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    $bobotOverride[(int) $kriteriaId] = (float) $nilai;
                }
            }
        }

        $request->session()->put($konteks['sessionInputKey'], [
            'jenis' => $filter['jenis'],
            'harga_maksimum' => $filter['harga_maksimum'],
            'jarak_maksimum' => $filter['jarak_maksimum'],
            'bobot' => $bobotOverride,
        ]);

        $hasil = $topsisService->rekomendasi($filter, $bobotOverride);

        if (in_array($hasil['status'], ['konfigurasi_invalid', 'bobot_invalid'], true)) {
            return redirect()
                ->route("{$konteks['routePrefix']}.form")
                ->withInput()
                ->with('error', $hasil['pesan']);
        }

        $request->session()->put($konteks['sessionHasilKey'], $hasil);

        return redirect()->route("{$konteks['routePrefix']}.hasil");
    }

    public function hasil(Request $request): View
    {
        $konteks = $this->konteks($request);
        $hasil = $request->session()->get($konteks['sessionHasilKey']);

        return view("{$konteks['viewPrefix']}.hasil", [
            'hasil' => is_array($hasil) ? $hasil : null,
            'kampus' => Pengaturan::koordinatKampus(),
            'routePrefix' => $konteks['routePrefix'],
            'isAdmin' => $konteks['isAdmin'],
        ]);
    }

    public function detail(Request $request): View
    {
        $konteks = $this->konteks($request);
        $hasil = $request->session()->get($konteks['sessionHasilKey']);

        return view("{$konteks['viewPrefix']}.detail-perhitungan", [
            'hasil' => is_array($hasil) && ($hasil['status'] ?? null) === 'sukses' ? $hasil : null,
            'routePrefix' => $konteks['routePrefix'],
            'isAdmin' => $konteks['isAdmin'],
        ]);
    }

    /**
     * @return array{
     *     isAdmin: bool,
     *     routePrefix: string,
     *     viewPrefix: string,
     *     sessionInputKey: string,
     *     sessionHasilKey: string
     * }
     */
    private function konteks(Request $request): array
    {
        $isAdmin = $request->routeIs('admin.*');

        return [
            'isAdmin' => $isAdmin,
            'routePrefix' => $isAdmin ? 'admin.rekomendasi' : 'rekomendasi',
            'viewPrefix' => $isAdmin ? 'admin.rekomendasi' : 'rekomendasi',
            'sessionInputKey' => $isAdmin ? 'admin_rekomendasi.input' : 'rekomendasi.input',
            'sessionHasilKey' => $isAdmin ? 'admin_rekomendasi.terakhir' : 'rekomendasi.terakhir',
        ];
    }
}
