<?php

namespace App\Models;

use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Route;

class Notification extends Model
{
    // read_at sengaja tidak di sini; controller mengisinya langsung.
    protected $fillable = ['user_id', 'type', 'message', 'ref_type', 'ref_id']; // ASUMSI: nama kolom

    protected function casts(): array
    {
        return [
            'type' => NotificationType::class,
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Tautan tujuan. Null = notifikasi hanya informasi, tanpa halaman tujuan.
    public function url(): ?string
    {
        // Notifikasi yang tidak terkait lamaran.
        if ($this->type === NotificationType::VerificationResult) {
            return route('profile.show');
        }

        if ($this->type === NotificationType::ModerationAction) {
            return route('job-postings.index');
        }

        if ($this->type === NotificationType::TicketUpdated) {
            return route('support-tickets.show', $this->ref_id);
        }

        if ($this->ref_type !== 'application' || $this->ref_id === null) {
            return null;
        }

        return match ($this->type) {
            // Dikirim ke Pemberi Kerja: arahkan ke daftar pelamar lowongan terkait.
            NotificationType::NewApplication => $this->employerApplicantsUrl(),

            // Dikirim ke Pencari Kerja: arahkan ke detail lamarannya.
            NotificationType::ApplicationSeen,
            NotificationType::ApplicationAccepted,
            NotificationType::ApplicationRejected => Route::has('applications.show')
                ? route('applications.show', $this->ref_id)
                : null,

            default => null,
        };
    }

    private function employerApplicantsUrl(): ?string
    {
        $jobId = Application::whereKey($this->ref_id)->value('job_id');

        return ($jobId && Route::has('applicants.index'))
            ? route('applicants.index', $jobId)
            : null;
    }
}