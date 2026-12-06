<?php

namespace Database\Seeders;

use App\Enums\TipeKriteria;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kriteriaAwal = [
            [
                'kode' => 'C1',
                'kunci_sistem' => Kriteria::KUNCI_HARGA,
                'nama' => 'Harga Sewa',
                'satuan' => 'Rp/bulan',
                'tipe' => TipeKriteria::Cost,
                'bobot' => 0.3000,
                'urutan' => 1,
                'aktif' => true,
            ],
            [
                'kode' => 'C2',
                'kunci_sistem' => Kriteria::KUNCI_JARAK,
                'nama' => 'Jarak ke Kampus',
                'satuan' => 'km',
                'tipe' => TipeKriteria::Cost,
                'bobot' => 0.2000,
                'urutan' => 2,
                'aktif' => true,
            ],
            [
                'kode' => 'C3',
                'kunci_sistem' => Kriteria::KUNCI_LUAS,
                'nama' => 'Luas Kamar',
                'satuan' => 'm²',
                'tipe' => TipeKriteria::Benefit,
                'bobot' => 0.1500,
                'urutan' => 3,
                'aktif' => true,
            ],
            [
                'kode' => 'C4',
                'kunci_sistem' => Kriteria::KUNCI_FASILITAS,
                'nama' => 'Fasilitas Kamar',
                'satuan' => 'item',
                'tipe' => TipeKriteria::Benefit,
                'bobot' => 0.1500,
                'urutan' => 4,
                'aktif' => true,
            ],
            [
                'kode' => 'C5',
                'kunci_sistem' => Kriteria::KUNCI_KAMAR_MANDI,
                'nama' => 'Kamar Mandi Dalam',
                'satuan' => 'ada/tidak',
                'tipe' => TipeKriteria::Benefit,
                'bobot' => 0.1000,
                'urutan' => 5,
                'aktif' => true,
            ],
            [
                'kode' => 'C6',
                'kunci_sistem' => Kriteria::KUNCI_KEAMANAN,
                'nama' => 'Keamanan',
                'satuan' => 'skor',
                'tipe' => TipeKriteria::Benefit,
                'bobot' => 0.1000,
                'urutan' => 6,
                'aktif' => true,
            ],
        ];

        foreach ($kriteriaAwal as $item) {
            Kriteria::query()->updateOrCreate(
                ['kunci_sistem' => $item['kunci_sistem']],
                $item
            );
        }
    }
}
