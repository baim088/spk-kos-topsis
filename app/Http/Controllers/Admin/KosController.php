<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisKos;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreKosRequest;
use App\Http\Requests\Admin\UpdateKosRequest;
use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use App\Models\Pengaturan;
use App\Services\JarakService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KosController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('cari', ''));
        $jenisFilter = (string) $request->query('jenis_kelamin', $request->query('jenis', ''));
        $kelengkapanFilter = (string) $request->query('kelengkapan', '');

        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();
        $kriteriaHarga = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_HARGA);
        $kriteriaJarak = $kriteriaAktif->firstWhere('kunci_sistem', Kriteria::KUNCI_JARAK);

        $semuaKos = Kos::query()->with('nilaiKos')->get();
        $totalKos = $semuaKos->count();
        $kosAktif = $semuaKos->where('aktif', true)->count();
        $dataLengkap = $semuaKos->filter(
            fn (Kos $kos): bool => $kos->isDataLengkap($kriteriaAktif)
        )->count();
        $dataTidakLengkap = $totalKos - $dataLengkap;

        $query = Kos::query()
            ->with('nilaiKos')
            ->orderByDesc('updated_at')
            ->orderByDesc('id');

        if ($kataKunci !== '') {
            $query->where(function ($subQuery) use ($kataKunci): void {
                $subQuery->where('nama', 'like', "%{$kataKunci}%")
                    ->orWhere('alamat', 'like', "%{$kataKunci}%");
            });
        }

        if (in_array($jenisFilter, array_column(JenisKos::cases(), 'value'), true)) {
            $query->where('jenis_kelamin', $jenisFilter);
        }

        if ($kelengkapanFilter === 'lengkap') {
            $query->where('data_lengkap', true);
        } elseif ($kelengkapanFilter === 'tidak_lengkap') {
            $query->where('data_lengkap', false);
        }

        $daftarKos = $query->paginate(12)->withQueryString();

        return view('admin.kos.index', [
            'daftarKos' => $daftarKos,
            'kriteriaAktif' => $kriteriaAktif,
            'kriteriaHarga' => $kriteriaHarga,
            'kriteriaJarak' => $kriteriaJarak,
            'jenisOptions' => JenisKos::cases(),
            'kataKunci' => $kataKunci,
            'jenisFilter' => $jenisFilter,
            'kelengkapanFilter' => $kelengkapanFilter,
            'totalKos' => $totalKos,
            'kosAktif' => $kosAktif,
            'dataLengkap' => $dataLengkap,
            'dataTidakLengkap' => $dataTidakLengkap,
        ]);
    }

    public function create(): View
    {
        return view('admin.kos.create', [
            'jenisOptions' => JenisKos::cases(),
            'kriteriaAktif' => Kriteria::query()->aktif()->terurut()->get(),
            'kampus' => Pengaturan::koordinatKampus(),
        ]);
    }

    public function store(StoreKosRequest $request, JarakService $jarakService): RedirectResponse
    {
        $data = $request->validated();
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        $kos = DB::transaction(function () use ($data, $kriteriaAktif, $jarakService): Kos {
            $kos = Kos::query()->create([
                'nama' => $data['nama'],
                'slug' => Kos::buatSlugUnik($data['nama']),
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tautan_sumber' => $data['tautan_sumber'],
                'aktif' => $data['aktif'],
            ]);

            $this->sinkronkanNilaiKriteria($kos, $kriteriaAktif, $data['nilai'] ?? []);
            $jarakService->perbaruiJarakUntukKos($kos);
            $kos->sinkronkanDataLengkap($kriteriaAktif);

            return $kos;
        });

        return redirect()
            ->route('admin.kos.index')
            ->with('sukses', "Data {$kos->nama} berhasil ditambahkan dan jarak ke kampus telah dihitung.");
    }

    public function edit(Kos $kos): View
    {
        $kos->load('nilaiKos');

        return view('admin.kos.edit', [
            'kos' => $kos,
            'jenisOptions' => JenisKos::cases(),
            'kriteriaAktif' => Kriteria::query()->aktif()->terurut()->get(),
            'kampus' => Pengaturan::koordinatKampus(),
        ]);
    }

    public function update(UpdateKosRequest $request, Kos $kos, JarakService $jarakService): RedirectResponse
    {
        $data = $request->validated();
        $kriteriaAktif = Kriteria::query()->aktif()->terurut()->get();

        DB::transaction(function () use ($kos, $data, $kriteriaAktif, $jarakService): void {
            $kos->update([
                'nama' => $data['nama'],
                'slug' => Kos::buatSlugUnik($data['nama'], $kos->id),
                'jenis_kelamin' => $data['jenis_kelamin'],
                'alamat' => $data['alamat'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'tautan_sumber' => $data['tautan_sumber'],
                'aktif' => $data['aktif'],
            ]);

            $this->sinkronkanNilaiKriteria($kos, $kriteriaAktif, $data['nilai'] ?? []);
            $jarakService->perbaruiJarakUntukKos($kos);
            $kos->sinkronkanDataLengkap($kriteriaAktif);
        });

        return redirect()
            ->route('admin.kos.index')
            ->with('sukses', "Data {$kos->nama} berhasil diperbarui dan jarak ke kampus telah dihitung ulang.");
    }

    public function destroy(Kos $kos): RedirectResponse
    {
        $nama = $kos->nama;
        $kos->delete();

        return redirect()
            ->route('admin.kos.index')
            ->with('sukses', "Data {$nama} beserta seluruh nilai kriterianya berhasil dihapus.");
    }

    /**
     * Menyimpan atau menghapus nilai kriteria non-jarak agar nilai nol tetap dibedakan dari data kosong.
     *
     * @param  EloquentCollection<int, Kriteria>  $kriteriaAktif
     * @param  array<int|string, mixed>  $nilaiInput
     */
    private function sinkronkanNilaiKriteria(Kos $kos, EloquentCollection $kriteriaAktif, array $nilaiInput): void
    {
        foreach ($kriteriaAktif as $kriteria) {
            if ($kriteria->isJarakOtomatis()) {
                continue;
            }

            $raw = $nilaiInput[$kriteria->id] ?? null;

            if ($raw === null || $raw === '') {
                NilaiKos::query()
                    ->where('kos_id', $kos->id)
                    ->where('kriteria_id', $kriteria->id)
                    ->delete();

                continue;
            }

            NilaiKos::query()->updateOrCreate(
                [
                    'kos_id' => $kos->id,
                    'kriteria_id' => $kriteria->id,
                ],
                [
                    'nilai' => (float) $raw,
                ]
            );
        }
    }
}
