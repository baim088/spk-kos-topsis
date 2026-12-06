<?php

namespace App\Services;

use App\Models\Kos;
use App\Models\Kriteria;
use App\Models\NilaiKos;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\DB;

class JarakService
{
    private const float EARTH_RADIUS_KM = 6371.0;

    /**
     * Menghitung jarak garis lurus dua titik koordinat dalam kilometer menggunakan rumus Haversine.
     */
    public function hitungHaversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLng = deg2rad($lng2 - $lng1);

        $a = sin($deltaLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($deltaLng / 2) ** 2);

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return self::EARTH_RADIUS_KM * $c;
    }

    /**
     * Menghitung dan menyimpan nilai kriteria jarak (C2) untuk satu data kos.
     *
     * @param  array{nama: string, latitude: float, longitude: float}|null  $kampus
     */
    public function perbaruiJarakUntukKos(Kos $kos, ?Kriteria $kriteriaJarak = null, ?array $kampus = null): ?float
    {
        $kriteriaJarak ??= Kriteria::query()
            ->where('kunci_sistem', Kriteria::KUNCI_JARAK)
            ->first();

        $kampus ??= Pengaturan::koordinatKampus();

        if ($kriteriaJarak === null || $kampus === null) {
            return null;
        }

        $jarak = round(
            $this->hitungHaversine($kos->latitude, $kos->longitude, $kampus['latitude'], $kampus['longitude']),
            4
        );

        NilaiKos::query()->updateOrCreate(
            [
                'kos_id' => $kos->id,
                'kriteria_id' => $kriteriaJarak->id,
            ],
            [
                'nilai' => $jarak,
            ]
        );

        return $jarak;
    }

    /**
     * Menghitung ulang jarak seluruh kos terhadap koordinat kampus aktif secara atomik.
     */
    public function hitungUlangSemuaKos(): int
    {
        $kriteriaJarak = Kriteria::query()
            ->where('kunci_sistem', Kriteria::KUNCI_JARAK)
            ->first();

        $kampus = Pengaturan::koordinatKampus();

        if ($kriteriaJarak === null || $kampus === null) {
            return 0;
        }

        $totalDiperbarui = 0;
        $now = now();

        DB::transaction(function () use ($kriteriaJarak, $kampus, $now, &$totalDiperbarui): void {
            Kos::query()
                ->select(['id', 'latitude', 'longitude'])
                ->orderBy('id')
                ->chunkById(200, function ($daftarKos) use ($kriteriaJarak, $kampus, $now, &$totalDiperbarui): void {
                    $rows = [];

                    foreach ($daftarKos as $kos) {
                        $jarak = round(
                            $this->hitungHaversine(
                                $kos->latitude,
                                $kos->longitude,
                                $kampus['latitude'],
                                $kampus['longitude']
                            ),
                            4
                        );

                        $rows[] = [
                            'kos_id' => $kos->id,
                            'kriteria_id' => $kriteriaJarak->id,
                            'nilai' => $jarak,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if ($rows !== []) {
                        NilaiKos::query()->upsert($rows, ['kos_id', 'kriteria_id'], ['nilai', 'updated_at']);
                        $totalDiperbarui += count($rows);
                    }
                });
        });

        Kos::sinkronkanDataLengkapSemua();

        return $totalDiperbarui;
    }
}
