<?php

namespace App\Enums;

enum WageUnit: string
{
    case PerJam = 'per_jam';
    case PerHari = 'per_hari';
    case PerPekerjaan = 'per_pekerjaan';
    case PerBulan = 'per_bulan';

    public function label(): string
    {
        return match ($this) {
            self::PerJam => 'Per Jam',
            self::PerHari => 'Per Hari',
            self::PerPekerjaan => 'Per Pekerjaan',
            self::PerBulan => 'Per Bulan',
        };
    }
}
