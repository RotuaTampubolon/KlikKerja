<?php

namespace App\Enums;

enum JobType: string
{
    case Harian = 'harian';
    case ParuhWaktu = 'paruh_waktu';
    case PenuhWaktu = 'penuh_waktu';
    case Kontrak = 'kontrak';

    public function label(): string
    {
        return match ($this) {
            self::Harian => 'Harian',
            self::ParuhWaktu => 'Paruh Waktu',
            self::PenuhWaktu => 'Penuh Waktu',
            self::Kontrak => 'Kontrak',
        };
    }
}
