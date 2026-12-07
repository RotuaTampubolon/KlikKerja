<?php

namespace App\Models;

use App\Enums\ContentType;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = ['type', 'title', 'body', 'is_published', 'sort_order'];

    protected function casts(): array
    {
        return [
            'type' => ContentType::class,
            'is_published' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
      return $query->where('is_published', true);
    }
}