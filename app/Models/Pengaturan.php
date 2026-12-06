<?php

namespace App\Models;

use Database\Factories\PengaturanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['kunci', 'nilai', 'keterangan'])]
class Pengaturan extends Model
{
    /** @use HasFactory<PengaturanFactory> */
    use HasFactory;

    public const string KUNCI_KAMPUS_NAMA = 'kampus_nama';

    public const string KUNCI_KAMPUS_LAT = 'kampus_lat';

    public const string KUNCI_KAMPUS_LNG = 'kampus_lng';

    protected $table = 'pengaturan';

    public static function ambil(string $kunci, ?string $default = null): ?string
    {
        return static::query()
            ->where('kunci', $kunci)
            ->value('nilai') ?? $default;
    }

    public static function tetapkan(string $kunci, ?string $nilai, ?string $keterangan = null): self
    {
        $attributes = ['nilai' => $nilai];
        if ($keterangan !== null) {
            $attributes['keterangan'] = $keterangan;
        }

        return static::query()->updateOrCreate(
            ['kunci' => $kunci],
            $attributes
        );
    }

    /**
     * @return array{nama: string, latitude: float, longitude: float}|null
     */
    public static function koordinatKampus(): ?array
    {
        $items = static::query()
            ->whereIn('kunci', [
                self::KUNCI_KAMPUS_NAMA,
                self::KUNCI_KAMPUS_LAT,
                self::KUNCI_KAMPUS_LNG,
            ])
            ->pluck('nilai', 'kunci');

        $lat = $items->get(self::KUNCI_KAMPUS_LAT);
        $lng = $items->get(self::KUNCI_KAMPUS_LNG);

        if ($lat === null || $lat === '' || $lng === null || $lng === '') {
            return null;
        }

        if (! is_numeric($lat) || ! is_numeric($lng)) {
            return null;
        }

        return [
            'nama' => (string) ($items->get(self::KUNCI_KAMPUS_NAMA) ?: 'Kampus Acuan'),
            'latitude' => (float) $lat,
            'longitude' => (float) $lng,
        ];
    }
}
