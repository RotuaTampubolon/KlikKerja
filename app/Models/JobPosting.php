<?php

namespace App\Models;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\WageUnit;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'user_id',
    'category_id',
    'region_id',
    'title',
    'slug',
    'description',
    'requirements',
    'worker_count',
    'job_type',
    'work_date',
    'start_time',
    'end_time',
    'wage',
    'wage_unit',
    'payment_method',
    'payment_time',
    'location_detail',
    'is_hidden',
    'status',
])]
class JobPosting extends Model
{
    protected function casts(): array
    {
        return [
            'worker_count' => 'integer',
            'wage' => 'decimal:2',
            'is_hidden' => 'boolean',
            'status' => JobStatus::class,
            'job_type' => JobType::class,
            'wage_unit' => WageUnit::class,
            'payment_method' => PaymentMethod::class,
            'payment_time' => PaymentTime::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    public function moderations(): HasMany
    {
        return $this->hasMany(JobModeration::class);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', JobStatus::Active->value)
            ->where('is_hidden', false);
    }
}
