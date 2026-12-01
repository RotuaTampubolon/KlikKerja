<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
     * Pemberi kerja pemilik lowongan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Kategori lowongan.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Wilayah lowongan.
     */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Daftar lamaran yang masuk ke lowongan ini.
     * applications.job_id mengacu ke job_postings.id.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
