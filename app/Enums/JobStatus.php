<?php

namespace App\Enums;

enum JobStatus: string
{
    case Active = 'active';
    case Closed = 'closed';
    case Unpublished = 'unpublished';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::Closed => 'Ditutup',
            self::Unpublished => 'Diturunkan',
        };
    }
}
