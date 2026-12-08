<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending = 'pending';
    case UnderReview = 'under_review';
    case Closed = 'closed';
    case Dismissed = 'dismissed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::UnderReview => 'Sedang Ditinjau',
            self::Closed => 'Ditutup',
            self::Dismissed => 'Ditolak',
        };
    }
}
