<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            Pengaturan::KUNCI_KAMPUS_NAMA => [
                'nilai' => (string) env('SPK_KAMPUS_NAMA', 'Kampus Acuan'),
                'keterangan' => 'Nama resmi kampus acuan untuk perhitungan jarak kos.',
            ],
            Pengaturan::KUNCI_KAMPUS_LAT => [
                'nilai' => (string) env('SPK_KAMPUS_LAT', '-6.345903757928618'),
                'keterangan' => 'Koordinat garis lintang (latitude) titik acuan kampus.',
            ],
            Pengaturan::KUNCI_KAMPUS_LNG => [
                'nilai' => (string) env('SPK_KAMPUS_LNG', '106.69147148032177'),
                'keterangan' => 'Koordinat garis bujur (longitude) titik acuan kampus.',
            ],
        ];

        foreach ($defaults as $kunci => $item) {
            Pengaturan::query()->firstOrCreate(
                ['kunci' => $kunci],
                $item
            );
        }
    }
}
