<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
    /**
     * Get the employer who owns the job posting.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of the job posting.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the region of the job posting.
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }
}