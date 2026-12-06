<?php

namespace App\Enums;

enum TipeKriteria: string
{
    case Benefit = 'benefit';
    case Cost = 'cost';

    public function label(): string
    {
        return match ($this) {
            self::Benefit => 'Manfaat (Benefit)',
            self::Cost => 'Biaya (Cost)',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Benefit => 'Manfaat',
            self::Cost => 'Biaya',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Benefit => 'Nilai lebih besar lebih baik',
            self::Cost => 'Nilai lebih kecil lebih baik',
        };
    }
}
