<?php

namespace App\Models;

use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'user_id',
    'reportable_type',
    'reportable_id',
    'reason',
    'description',
    'priority',
    'status',
    'handled_at',
])]
class Report extends Model
{
    protected function casts(): array
    {
        return [
            'reason' => ReportReason::class,
            'priority' => ReportPriority::class,
            'status' => ReportStatus::class,
            'handled_at' => 'datetime',
        ];
    }

    // Laporan yang belum diputuskan Admin.
    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [ReportStatus::Pending->value, ReportStatus::UnderReview->value]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }
}
