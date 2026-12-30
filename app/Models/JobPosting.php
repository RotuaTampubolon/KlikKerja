<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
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
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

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

    public function moderasiTerakhir(): HasOne
    {
        return $this->hasOne(JobModeration::class)->latestOfMany();
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    // Contoh: "Rp120.000"
    public function wageLabel(): string
    {
        return 'Rp'.number_format((float) $this->wage, 0, ',', '.');
    }

    // Contoh: "Jum, 1 Jan 2027"
    public function workDateLabel(): string
    {
        return Carbon::parse($this->work_date)->translatedFormat('D, j M Y');
    }

    // Lowongan hari ini belum dianggap lewat.
    public function sudahLewat(): bool
    {
        return Carbon::parse($this->work_date)->lt(today());
    }

    // Halamannya boleh dibuka orang lain: aktif, tidak diturunkan Admin, dan akun pemiliknya tidak dibatasi.
    public function bisaDilihatPublik(): bool
    {
        return $this->status === JobStatus::Active && ! $this->is_hidden && $this->user->currentRestriction() === null;
    }

    public function jumlahDiterima(): int
    {
        return $this->applications()->where('status', ApplicationStatus::Accepted->value)->count();
    }

    // Alasan pelamar tidak bisa diterima lagi, atau null kalau masih bisa. Menolak pelamar selalu boleh.
    public function halanganMenerima(): ?string
    {
        return match (true) {
            $this->is_hidden || $this->status === JobStatus::Unpublished => 'Lowongan ini diturunkan Admin, jadi pelamar tidak bisa diterima.',
            $this->sudahLewat() => 'Tanggal kerja sudah lewat, jadi pelamar tidak bisa diterima.',
            $this->jumlahDiterima() >= $this->worker_count => 'Jumlah pekerja sudah terpenuhi. Kalau butuh orang lagi, naikkan jumlah pekerja lewat Edit lowongan.',
            default => null,
        };
    }

    // Jarak hari ke tanggal kerja, mis. "Hari ini", "Besok", "5 hari lagi".
    public function startsInLabel(): string
    {
        $hari = (int) today()->diffInDays(Carbon::parse($this->work_date)->startOfDay());

        return match (true) {
            $hari < 0 => 'Sudah lewat',
            $hari === 0 => 'Hari ini',
            $hari === 1 => 'Besok',
            default => "{$hari} hari lagi",
        };
    }

    // Contoh: "08.00-16.00". Database menyimpan detik ("08:00:00"), pengguna tidak membutuhkannya.
    public function workTimeLabel(): string
    {
        return str_replace(':', '.', substr($this->start_time, 0, 5).'-'.substr($this->end_time, 0, 5));
    }

    // Menambah applications_count dan new_applications_count (lamaran yang belum dibuka pemiliknya).
    public function scopeWithApplicantCounts(Builder $query): Builder
    {
        return $query->withCount([
            'applications',
            'applications as new_applications_count' => fn ($q) => $q->where('status', ApplicationStatus::Sent->value),
        ]);
    }

    // Pencarian lowongan: q (kata kunci), category, region (termasuk wilayah di bawahnya), job_type.
    public function scopeSaring(Builder $query, array $saringan): Builder
    {
        return $query
            ->when($saringan['q'] ?? null, fn ($query, $q) => $query->where(
                fn ($search) => $search->where('title', 'like', "%{$q}%")->orWhere('description', 'like', "%{$q}%")
            ))
            ->when($saringan['category'] ?? null, fn ($query, $id) => $query->where('category_id', (int) $id))
            ->when($saringan['region'] ?? null, fn ($query, $id) => $query->whereIn('region_id', Region::withDescendantIds((int) $id)))
            ->when($saringan['job_type'] ?? null, fn ($query, $jenis) => $query->where('job_type', $jenis));
    }

    // Membuat lowongan baru yang langsung aktif. $isi sudah divalidasi JobPostingRequest.
    public static function terbitkan(User $pemilik, array $isi): self
    {
        return self::create([
            ...$isi,
            'user_id' => $pemilik->id,
            'slug' => self::slugUnik($isi['title']),
            'is_hidden' => false,
            'status' => JobStatus::Active,
        ]);
    }

    // Menyimpan perubahan; slug ikut berganti hanya kalau judulnya berubah.
    public function ubahIsi(array $isi): void
    {
        if ($isi['title'] !== $this->title) {
            $isi['slug'] = self::slugUnik($isi['title'], $this->id);
        }

        $this->update($isi);
    }

    // Berhenti menerima lamaran; false kalau lowongan sudah tidak aktif.
    // Syarat status ikut di query supaya tidak menimpa keputusan Admin yang masuk bersamaan.
    public function tutup(): bool
    {
        return self::whereKey($this->id)
            ->where('status', JobStatus::Active->value)
            ->update(['status' => JobStatus::Closed->value]) === 1;
    }

    private static function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul);
        $slug = $dasar;

        while (self::where('slug', $slug)->where('id', '!=', $kecualiId ?? 0)->exists()) {
            $slug = $dasar.'-'.Str::lower(Str::random(6));
        }

        return $slug;
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query
            ->where('status', JobStatus::Active->value)
            ->where('is_hidden', false)
            ->whereDate('work_date', '>=', today())
            ->whereNotIn('user_id', User::dibatasi()->select('id'));
    }
}
