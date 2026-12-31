<?php

namespace App\Models;

use App\Enums\SanctionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

// user_id dan admin_id TIDAK fillable: keduanya ditentukan oleh server
// (user dari relasi, admin dari Admin yang sedang login), bukan dari input form.
#[Fillable(['type', 'reason', 'expires_at'])]
class UserSanction extends Model
{
    protected function casts(): array
    {
        return [
            'type' => SanctionType::class,
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    // Pesan untuk pengguna yang dibatasi. Alasannya ikut, karena notifikasi tidak bisa dibuka tanpa masuk.
    public function blockedMessage(): string
    {
        $alasan = 'Alasan: '.Str::finish($this->reason, '.');

        if ($this->type === SanctionType::Ban) {
            return "Akun Anda diblokir. {$alasan}";
        }

        if ($this->expires_at === null) {
            return "Akun Anda sedang ditangguhkan. {$alasan}";
        }

        $until = $this->expires_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H.i');

        return "Akun Anda ditangguhkan sampai {$until} WIB. {$alasan}";
    }
}