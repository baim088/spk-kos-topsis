<?php

namespace Tests\Unit;

use App\Services\TopsisService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class TopsisServiceTest extends TestCase
{
    public function test_calculates_topsis_ranking_and_intermediate_matrices_accurately(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => 0.5],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Luas', 'tipe' => 'benefit', 'bobot' => 0.3],
            ['id' => 3, 'kode' => 'C3', 'nama' => 'Fasilitas', 'tipe' => 'benefit', 'bobot' => 0.2],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos A', 'harga' => 100.0, 'nilai' => [1 => 100.0, 2 => 3.0, 3 => 4.0]],
            ['id' => 2, 'nama' => 'Kos B', 'harga' => 200.0, 'nilai' => [1 => 200.0, 2 => 4.0, 3 => 0.0]],
            ['id' => 3, 'nama' => 'Kos C', 'harga' => 200.0, 'nilai' => [1 => 200.0, 2 => 0.0, 3 => 3.0]],
        ];

        $result = $service->hitungMatriks($alternatif, $kriteria);

        $this->assertSame(1, $result['hasil'][0]['id']);
        $this->assertSame(2, $result['hasil'][1]['id']);
        $this->assertSame(3, $result['hasil'][2]['id']);

        $this->assertEqualsWithDelta(0.82996977, $result['hasil'][0]['preferensi'], 0.0001);
        $this->assertEqualsWithDelta(0.50951486, $result['hasil'][1]['preferensi'], 0.0001);
        $this->assertEqualsWithDelta(0.28921241, $result['hasil'][2]['preferensi'], 0.0001);

        $this->assertEqualsWithDelta(0.06, $result['hasil'][0]['d_plus'], 0.0001);
        $this->assertEqualsWithDelta(0.29287844, $result['hasil'][0]['d_minus'], 0.0001);
        $this->assertEqualsWithDelta(1.0 / 6.0, $result['matriks']['ideal_positif'][1], 0.0001);
        $this->assertEqualsWithDelta(1.0 / 3.0, $result['matriks']['ideal_negatif'][1], 0.0001);
    }

    public function test_handles_all_zero_column_without_division_by_zero(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => 0.5],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Keamanan', 'tipe' => 'benefit', 'bobot' => 0.5],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos A', 'harga' => 300.0, 'nilai' => [1 => 300.0, 2 => 0.0]],
            ['id' => 2, 'nama' => 'Kos B', 'harga' => 400.0, 'nilai' => [1 => 400.0, 2 => 0.0]],
        ];

        $result = $service->hitungMatriks($alternatif, $kriteria);

        $this->assertSame(0.0, $result['matriks']['normalisasi'][1][2]);
        $this->assertSame(0.0, $result['matriks']['normalisasi'][2][2]);
        $this->assertSame(1, $result['hasil'][0]['id']);
        $this->assertEqualsWithDelta(1.0, $result['hasil'][0]['preferensi'], 0.0001);
    }

    public function test_identical_alternatives_produce_zero_preference_and_tie_break_by_cheaper_price(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => 0.5],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Luas', 'tipe' => 'benefit', 'bobot' => 0.5],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos Mahal', 'harga' => 1500000.0, 'nilai' => [1 => 1000.0, 2 => 12.0]],
            ['id' => 2, 'nama' => 'Kos Murah', 'harga' => 1200000.0, 'nilai' => [1 => 1000.0, 2 => 12.0]],
        ];

        $result = $service->hitungMatriks($alternatif, $kriteria);

        $this->assertSame(0.0, $result['hasil'][0]['preferensi']);
        $this->assertSame(0.0, $result['hasil'][1]['preferensi']);
        $this->assertSame(2, $result['hasil'][0]['id']);
        $this->assertSame(1, $result['hasil'][1]['id']);
    }

    public function test_normalizes_weights_that_do_not_sum_to_one(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => 3.0],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Luas', 'tipe' => 'benefit', 'bobot' => 1.0],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos A', 'harga' => 300.0, 'nilai' => [1 => 3.0, 2 => 4.0]],
            ['id' => 2, 'nama' => 'Kos B', 'harga' => 400.0, 'nilai' => [1 => 4.0, 2 => 3.0]],
        ];

        $result = $service->hitungMatriks($alternatif, $kriteria);

        $this->assertEqualsWithDelta(0.75, $result['kriteria'][0]['bobot_normal'], 1e-9);
        $this->assertEqualsWithDelta(0.25, $result['kriteria'][1]['bobot_normal'], 1e-9);
    }

    public function test_rejects_fewer_than_two_alternatives(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => 1.0],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos Tunggal', 'harga' => 1000000.0, 'nilai' => [1 => 1000000.0]],
        ];

        $this->expectException(InvalidArgumentException::class);

        $service->hitungMatriks($alternatif, $kriteria);
    }

    public function test_rejects_negative_weights_and_negative_values(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => -0.5],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Luas', 'tipe' => 'benefit', 'bobot' => 1.5],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos A', 'nilai' => [1 => 100.0, 2 => 10.0]],
            ['id' => 2, 'nama' => 'Kos B', 'nilai' => [1 => 200.0, 2 => 12.0]],
        ];

        $this->expectException(InvalidArgumentException::class);

        $service->hitungMatriks($alternatif, $kriteria);
    }

    public function test_computes_100_alternatives_under_two_seconds(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'nama' => 'C1', 'tipe' => 'cost', 'bobot' => 0.30],
            ['id' => 2, 'nama' => 'C2', 'tipe' => 'cost', 'bobot' => 0.20],
            ['id' => 3, 'nama' => 'C3', 'tipe' => 'benefit', 'bobot' => 0.15],
            ['id' => 4, 'nama' => 'C4', 'tipe' => 'benefit', 'bobot' => 0.15],
            ['id' => 5, 'nama' => 'C5', 'tipe' => 'benefit', 'bobot' => 0.10],
            ['id' => 6, 'nama' => 'C6', 'tipe' => 'benefit', 'bobot' => 0.10],
        ];
        $alternatif = [];
        for ($i = 1; $i <= 100; $i++) {
            $alternatif[] = [
                'id' => $i,
                'nama' => "Kos {$i}",
                'harga' => 800000.0 + ($i * 10000),
                'nilai' => [
                    1 => 800000.0 + ($i * 10000),
                    2 => 0.3 + ($i * 0.05),
                    3 => 9.0 + ($i % 8),
                    4 => (float) ($i % 7),
                    5 => (float) ($i % 2),
                    6 => (float) ($i % 4),
                ],
            ];
        }

        $mulai = microtime(true);
        $result = $service->hitungMatriks($alternatif, $kriteria);
        $durasi = microtime(true) - $mulai;

        $this->assertCount(100, $result['hasil']);
        $this->assertLessThan(2.0, $durasi);
    }

    public function test_rejects_non_finite_weights(): void
    {
        $service = new TopsisService;
        $kriteria = [
            ['id' => 1, 'kode' => 'C1', 'nama' => 'Harga', 'tipe' => 'cost', 'bobot' => INF],
            ['id' => 2, 'kode' => 'C2', 'nama' => 'Luas', 'tipe' => 'benefit', 'bobot' => 1.0],
        ];
        $alternatif = [
            ['id' => 1, 'nama' => 'Kos A', 'nilai' => [1 => 100.0, 2 => 10.0]],
            ['id' => 2, 'nama' => 'Kos B', 'nilai' => [1 => 200.0, 2 => 12.0]],
        ];

        $this->expectException(InvalidArgumentException::class);

        $service->hitungMatriks($alternatif, $kriteria);
    }
}
