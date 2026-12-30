<?php

namespace App\Models;

use App\Enums\AdminTaskType;
use App\Enums\Role;
use App\Enums\SanctionType;
use App\Enums\VerificationStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;

// Kolom yang BOLEH diisi massal. Sengaja TIDAK ada:
// Kolom yang BOLEH diisi massal. Sengaja TIDAK ada:
// - password: pengguna login lewat Google
// - role: diisi eksplisit lewat kode saat memilih peran (cegah mass assignment)
// - verification_status, whatsapp_number, pending_whatsapp_number, deletion_requested_at: diisi sistem
#[Fillable(['name', 'email', 'google_id', 'avatar_url'])]
// Disembunyikan saat model diubah ke array/JSON.
#[Hidden(['password', 'remember_token', 'pending_whatsapp_number'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    // Jenis sanksi yang menentukan apakah akun dibatasi. Peringatan tidak ikut.
    private const SANKSI_PENENTU = [SanctionType::Suspension->value, SanctionType::Ban->value, SanctionType::Restoration->value];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'deletion_requested_at' => 'datetime',
            'password' => 'hashed',
            // String di database -> objek enum (NULL tetap NULL).
            'role' => Role::class,
            // 'unverified' dst. di database -> objek enum VerificationStatus.
            'verification_status' => VerificationStatus::class,
        ];
        
    }

    // Path foto KTP/selfie yang harus dihapus setelah akun terhapus (bukan kolom database).
    private array $berkasIdentitas = [];

    // Baris verifications ikut terhapus oleh database, tetapi FILE-nya tidak.
    // Path dicatat sebelum akun dihapus, lalu filenya dibuang setelah penghapusan berhasil.
    protected static function booted(): void
    {
        static::deleting(function (User $user) {
            $user->berkasIdentitas = Verification::where('user_id', $user->id)
                ->get(['ktp_path', 'selfie_path'])
                ->flatMap(fn (Verification $v) => [$v->ktp_path, $v->selfie_path])
                ->filter()
                ->all();

            // Tabel berikut tidak punya foreign key ke users, jadi tidak ikut terhapus oleh database.
            $user->tokens()->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            foreach ([
                AdminTaskType::Verification->value => Verification::class,
                AdminTaskType::Report->value => Report::class,
                AdminTaskType::Ticket->value => SupportTicket::class,
            ] as $jenis => $model) {
                AdminTask::where('type', $jenis)
                    ->whereIn('ref_id', $model::where('user_id', $user->id)->select('id'))
                    ->delete();
            }
        });

        static::deleted(function (User $user) {
            $berkas = $user->berkasIdentitas;
            DB::afterCommit(fn () => Storage::disk('private')->delete($berkas));
        });
    }

    // Relasi modul Lamaran/Notifikasi (Anggota 4).
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    // Satu user punya satu profil Pencari Kerja.
    public function seekerProfile(): HasOne
    {
        return $this->hasOne(SeekerProfile::class);
    }

    // Satu user punya satu profil Pemberi Kerja.
    public function employerProfile(): HasOne
    {
        return $this->hasOne(EmployerProfile::class);
    }

    // Riwayat persetujuan syarat dan privasi.
    public function consents(): HasMany
    {
        return $this->hasMany(UserConsent::class);
    }

    // Riwayat sanksi dari Admin.
    public function sanctions(): HasMany
    {
        return $this->hasMany(UserSanction::class);
    }

    // Mengembalikan sanksi yang SEDANG membatasi akun, atau null kalau akun bebas.
    // Dipakai saat login dan oleh middleware not.blocked.
    public function currentRestriction(): ?UserSanction
    {
        // Sanksi terbaru yang bukan peringatan. Pemulihan ikut dihitung karena
        // ia membatalkan suspend/blokir sebelumnya.
        $latest = $this->sanctions()
            ->whereIn('type', self::SANKSI_PENENTU)
            ->latest('id')
            ->first();

        if ($latest === null) {
            return null;
        }

        return match ($latest->type) {
            SanctionType::Ban => $latest,
            // Suspend tanpa batas waktu, atau batasnya belum lewat: masih berlaku.
            SanctionType::Suspension => ($latest->expires_at === null || $latest->expires_at->isFuture())
                ? $latest
                : null,
            // Restoration: akun bebas.
            default => null,
        };
    }

    // Akun yang sedang dibatasi. Aturannya harus sama dengan currentRestriction(), tapi untuk banyak akun sekaligus.
    public function scopeDibatasi(Builder $query): Builder
    {
        return $query->whereHas('sanctions', fn ($sanksi) => $sanksi
            ->where('user_sanctions.id', fn ($terbaru) => $terbaru
                ->from('user_sanctions as terbaru')
                ->selectRaw('max(terbaru.id)')
                ->whereColumn('terbaru.user_id', 'user_sanctions.user_id')
                ->whereIn('terbaru.type', self::SANKSI_PENENTU))
            ->where(fn ($berlaku) => $berlaku
                ->where('type', SanctionType::Ban->value)
                ->orWhere(fn ($suspend) => $suspend
                    ->where('type', SanctionType::Suspension->value)
                    ->where(fn ($batas) => $batas->whereNull('expires_at')->orWhere('expires_at', '>', now())))));
    }

    /**
     * ID lowongan yang sudah dilamar pengguna ini, untuk menandai kartunya.
     *
     * @return array<int, int>
     */
    public function appliedJobIds(): array
    {
        $profile = $this->seekerProfile;

        return $profile ? Application::where('seeker_profile_id', $profile->id)->pluck('job_id')->all() : [];
    }
}
