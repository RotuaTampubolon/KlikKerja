<?php

namespace App\Enums;

enum ModerationAction: string
{
    case Hidden = 'hidden';
    case Restored = 'restored';
    case Unpublished = 'unpublished';

    public function label(): string
    {
        return match ($this) {
            self::Hidden => 'Disembunyikan',
            self::Restored => 'Ditampilkan Kembali',
            self::Unpublished => 'Publikasi Dihapus',
        };
    }
}
