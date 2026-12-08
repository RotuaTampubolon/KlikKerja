<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Sent = 'sent';         // Terkirim
    case Seen = 'seen';         // Dilihat
    case Accepted = 'accepted'; // Diterima
    case Rejected = 'rejected'; // Ditolak

    // Label untuk tampilan (Blade).
    public function label(): string
    {
        return match ($this) {
            self::Sent => 'Terkirim',
            self::Seen => 'Dilihat',
            self::Accepted => 'Diterima',
            self::Rejected => 'Ditolak',
        };
    }

    // Status akhir tidak boleh diubah lagi (aturan Tahap 3 panduan).
    public function isFinal(): bool
    {
        return in_array($this, [self::Accepted, self::Rejected], true);
    }
}