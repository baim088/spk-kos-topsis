<?php

namespace App\Models;

use App\Enums\JenisKos;
use Database\Factories\KosFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['nama', 'slug', 'jenis_kelamin', 'alamat', 'latitude', 'longitude', 'deskripsi', 'tautan_sumber', 'data_lengkap', 'aktif'])]
class Kos extends Model
{
    /** @use HasFactory<KosFactory> */
    use HasFactory;

    protected $table = 'kos';

    protected static function booted(): void
    {
        static::creating(function (Kos $kos): void {
            if (empty($kos->slug)) {
                $kos->slug = static::buatSlugUnik($kos->nama);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis_kelamin' => JenisKos::class,
            'latitude' => 'float',
            'longitude' => 'float',
            'data_lengkap' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function nilaiKos(): HasMany
    {
        return $this->hasMany(NilaiKos::class, 'kos_id');
    }

    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    /**
     * Memeriksa apakah seluruh kriteria aktif memiliki nilai numerik pada kos ini.
     *
     * @param  EloquentCollection<int, Kriteria>  $kriteriaAktif
     */
    public function isDataLengkap(EloquentCollection $kriteriaAktif): bool
    {
        if ($kriteriaAktif->isEmpty()) {
            return false;
        }

        $nilaiMap = $this->nilaiKos->keyBy('kriteria_id');

        foreach ($kriteriaAktif as $kriteria) {
            $nilaiModel = $nilaiMap->get($kriteria->id);

            if ($nilaiModel === null || $nilaiModel->nilai === null) {
                return false;
            }
        }

        return true;
    }

    public function nilaiUntukKriteria(int $kriteriaId): ?float
    {
        $nilaiModel = $this->nilaiKos->firstWhere('kriteria_id', $kriteriaId);

        return $nilaiModel !== null ? (float) $nilaiModel->nilai : null;
    }

    /**
     * Menyinkronkan kolom data_lengkap untuk satu kos berdasarkan kriteria aktif saat ini.
     *
     * @param  EloquentCollection<int, Kriteria>|null  $kriteriaAktif
     */
    public function sinkronkanDataLengkap(?EloquentCollection $kriteriaAktif = null): bool
    {
        $kriteriaAktif ??= Kriteria::query()->aktif()->terurut()->get();
        $this->load('nilaiKos');
        $lengkap = $this->isDataLengkap($kriteriaAktif);

        if ($this->data_lengkap !== $lengkap) {
            $this->forceFill(['data_lengkap' => $lengkap])->saveQuietly();
        }

        return $lengkap;
    }

    /**
     * Menyinkronkan kolom data_lengkap untuk seluruh data kos.
     *
     * @param  EloquentCollection<int, Kriteria>|null  $kriteriaAktif
     */
    public static function sinkronkanDataLengkapSemua(?EloquentCollection $kriteriaAktif = null): void
    {
        $kriteriaAktif ??= Kriteria::query()->aktif()->terurut()->get();

        static::query()
            ->with('nilaiKos')
            ->orderBy('id')
            ->chunkById(200, function (EloquentCollection $daftarKos) use ($kriteriaAktif): void {
                foreach ($daftarKos as $kos) {
                    $lengkap = $kos->isDataLengkap($kriteriaAktif);
                    if ($kos->data_lengkap !== $lengkap) {
                        $kos->forceFill(['data_lengkap' => $lengkap])->saveQuietly();
                    }
                }
            });
    }

    public static function buatSlugUnik(string $nama, ?int $abaikanId = null): string
    {
        $dasar = Str::limit(Str::slug($nama), 240, '');
        if ($dasar === '') {
            $dasar = 'kos';
        }

        $kandidat = $dasar;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $kandidat)
                ->when($abaikanId !== null, fn (Builder $q): Builder => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $kandidat = "{$dasar}-{$counter}";
            $counter++;
        }

        return $kandidat;
    }
}
