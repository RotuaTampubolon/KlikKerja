<?php

namespace App\Enums;

enum PaymentTime: string
{
    case SetelahPekerjaan = 'setelah_pekerjaan';
    case Harian = 'harian';
    case Mingguan = 'mingguan';
    case Bulanan = 'bulanan';

    public function label(): string
    {
        return match ($this) {
            self::SetelahPekerjaan => 'Setelah Pekerjaan Selesai',
            self::Harian => 'Harian',
            self::Mingguan => 'Mingguan',
            self::Bulanan => 'Bulanan',
        };
    }
}
