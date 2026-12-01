<?php

namespace App\Models;

use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    // Kolom yang boleh diisi massal lewat Notification::create([...]).
    // 'read_at' sengaja tidak ada: waktu dibaca hanya diisi oleh sistem
    // saat pengguna membuka notifikasi, bukan dari input mentah.
    protected $fillable = [
        'user_id',
        'type',
        'message',
        'ref_type',
        'ref_id',
    ];

    protected $casts = [
        'type' => NotificationType::class,
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}