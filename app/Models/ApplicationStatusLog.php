<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationStatusLog extends Model
{
    // Log append-only: baris tidak pernah diubah, jadi tanpa updated_at.
    const UPDATED_AT = null;

    protected $fillable = ['application_id', 'from_status', 'to_status', 'changed_by'];

    protected function casts(): array
    {
        return [
            'from_status' => ApplicationStatus::class,
            'to_status' => ApplicationStatus::class,
        ];
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    // Foreign key bernama changed_by (bukan user_id), jadi disebut eksplisit.
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}