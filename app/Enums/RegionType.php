<?php

namespace App\Enums;

enum RegionType: string
{
    case Province = 'province';
    case Regency = 'regency';
    case City = 'city';
    case District = 'district';
    case Village = 'village';

    public function label(): string
    {
        return match ($this) {
            self::Province => 'Provinsi',
            self::Regency => 'Kabupaten',
            self::City => 'Kota',
            self::District => 'Kecamatan',
            self::Village => 'Desa/Kelurahan',
        };
    }
}
