<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TipeKriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKriteriaRequest;
use App\Http\Requests\Admin\UpdateKriteriaRequest;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KriteriaController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('cari', ''));
        $tipeFilter = (string) $request->query('tipe', '');

        $semuaKriteria = Kriteria::query()->terurut()->get();
        $kriteriaAktif = $semuaKriteria->where('aktif', true);
        $totalBobotAktif = (float) $kriteriaAktif->sum('bobot');
        $jumlahAktif = $kriteriaAktif->count();

        $daftarKriteria = $semuaKriteria;
        if ($kataKunci !== '') {
            $needle = mb_strtolower($kataKunci);
            $daftarKriteria = $daftarKriteria->filter(
                static fn (Kriteria $k): bool => str_contains(mb_strtolower($k->kode), $needle)
                    || str_contains(mb_strtolower($k->nama), $needle)
            );
        }
        if (in_array($tipeFilter, array_column(TipeKriteria::cases(), 'value'), true)) {
            $daftarKriteria = $daftarKriteria->filter(
                static fn (Kriteria $k): bool => $k->tipe->value === $tipeFilter
            );
        }

        return view('admin.kriteria.index', [
            'daftarKriteria' => $daftarKriteria->values(),
            'kriteriaAktif' => $kriteriaAktif->values(),
            'totalKriteria' => $semuaKriteria->count(),
            'jumlahAktif' => $jumlahAktif,
            'totalBobotAktif' => $totalBobotAktif,
            'bobotValid' => $jumlahAktif > 0 && abs($totalBobotAktif - 1.0) <= 0.0001,
            'bisaNormalisasi' => $jumlahAktif > 0 && $totalBobotAktif > 0.0,
            'kataKunci' => $kataKunci,
            'tipeFilter' => $tipeFilter,
            'tipeOptions' => TipeKriteria::cases(),
        ]);
    }

    public function create(): View
    {
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        return view('admin.kriteria.create', [
            'tipeOptions' => TipeKriteria::cases(),
            'urutanBerikutnya' => ((int) Kriteria::query()->max('urutan')) + 1,
            'kriteriaAktif' => $kriteriaAktif,
            'totalBobotAktif' => (float) $kriteriaAktif->sum('bobot'),
            'kampus' => Pengaturan::koordinatKampus(),
        ]);
    }

    public function store(StoreKriteriaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? (((int) Kriteria::query()->max('urutan')) + 1);

        $kriteria = Kriteria::query()->create($data);
        Kos::sinkronkanDataLengkapSemua();

        $pesan = "Kriteria {$kriteria->kode} ({$kriteria->nama}) berhasil ditambahkan.";

        if ($kriteria->aktif && Kos::query()->exists()) {
            $pesan .= ' Data kos yang sudah ada perlu dilengkapi nilai kriteria barunya agar tetap masuk perhitungan TOPSIS.';
        }

        return redirect()
            ->route('admin.kriteria.index')
            ->with('sukses', $pesan);
    }

    public function edit(Kriteria $kriteria): View
    {
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        return view('admin.kriteria.edit', [
            'kriteria' => $kriteria,
            'tipeOptions' => TipeKriteria::cases(),
            'kriteriaAktif' => $kriteriaAktif,
            'totalBobotAktif' => (float) $kriteriaAktif->sum('bobot'),
            'kampus' => Pengaturan::koordinatKampus(),
        ]);
    }

    public function update(UpdateKriteriaRequest $request, Kriteria $kriteria): RedirectResponse
    {
        $data = $request->validated();
        $data['urutan'] = $data['urutan'] ?? $kriteria->urutan;

        $kriteria->update($data);
        Kos::sinkronkanDataLengkapSemua();

        return redirect()
            ->route('admin.kriteria.index')
            ->with('sukses', "Kriteria {$kriteria->kode} ({$kriteria->nama}) berhasil diperbarui.");
    }

    public function destroy(Kriteria $kriteria): RedirectResponse
    {
        if (in_array($kriteria->kunci_sistem, [Kriteria::KUNCI_HARGA, Kriteria::KUNCI_JARAK], true)) {
            return redirect()
                ->route('admin.kriteria.index')
                ->with('error', "Kriteria inti {$kriteria->nama} tidak dapat dihapus karena digunakan oleh filter dan perhitungan jarak otomatis. Nonaktifkan statusnya jika tidak digunakan.");
        }

        $nama = "{$kriteria->kode} ({$kriteria->nama})";
        $kriteria->delete();
        Kos::sinkronkanDataLengkapSemua();

        return redirect()
            ->route('admin.kriteria.index')
            ->with('sukses', "Kriteria {$nama} dan seluruh nilai terkait berhasil dihapus.");
    }

    public function normalisasi(): RedirectResponse
    {
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        if ($kriteriaAktif->isEmpty()) {
            return redirect()
                ->route('admin.kriteria.index')
                ->with('error', 'Normalisasi gagal karena tidak ada kriteria aktif.');
        }

        $total = (float) $kriteriaAktif->sum('bobot');

        if ($total <= 0.0) {
            return redirect()
                ->route('admin.kriteria.index')
                ->with('error', 'Normalisasi gagal karena total bobot kriteria aktif bernilai nol.');
        }

        DB::transaction(function () use ($kriteriaAktif, $total): void {
            $indeksTerakhir = $kriteriaAktif->keys()->last();
            $akumulasi = 0.0;

            foreach ($kriteriaAktif as $index => $kriteria) {
                if ($index === $indeksTerakhir) {
                    $bobotBaru = max(0.0, round(1.0 - $akumulasi, 4));
                } else {
                    $bobotBaru = round($kriteria->bobot / $total, 4);
                    $akumulasi += $bobotBaru;
                }

                $kriteria->update(['bobot' => $bobotBaru]);
            }
        });

        return redirect()
            ->route('admin.kriteria.index')
            ->with('sukses', 'Bobot kriteria aktif berhasil dinormalisasi menjadi total 1,0000.');
    }
}
