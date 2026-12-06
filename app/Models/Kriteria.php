<?php

namespace App\Models;

use App\Enums\TipeKriteria;
use Database\Factories\KriteriaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'kunci_sistem', 'nama', 'satuan', 'tipe', 'bobot', 'urutan', 'aktif'])]
class Kriteria extends Model
{
    /** @use HasFactory<KriteriaFactory> */
    use HasFactory;

    public const string KUNCI_HARGA = 'harga';

    public const string KUNCI_JARAK = 'jarak';

    public const string KUNCI_LUAS = 'luas_kamar';

    public const string KUNCI_FASILITAS = 'fasilitas_kamar';

    public const string KUNCI_KAMAR_MANDI = 'kamar_mandi_dalam';

    public const string KUNCI_KEAMANAN = 'keamanan';

    protected $table = 'kriteria';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tipe' => TipeKriteria::class,
            'bobot' => 'float',
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    public function nilaiKos(): HasMany
    {
        return $this->hasMany(NilaiKos::class, 'kriteria_id');
    }

    #[Scope]
    protected function aktif(Builder $query): Builder
    {
        return $query->where('aktif', true);
    }

    #[Scope]
    protected function terurut(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function isKriteriaSistem(): bool
    {
        return $this->kunci_sistem !== null;
    }

    public function isJarakOtomatis(): bool
    {
        return $this->kunci_sistem === self::KUNCI_JARAK;
    }
}
