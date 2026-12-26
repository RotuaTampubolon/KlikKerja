<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

// Satu pintu untuk mengirim lamaran, dipakai halaman web dan REST API.
class ApplicationService
{
    // Mengembalikan null jika pengguna sudah pernah melamar lowongan ini.
    public static function submit(User $user, JobPosting $job): ?Application
    {
        $profile = $user->seekerProfile()->firstOrCreate();

        try {
            $application = DB::transaction(fn () => Application::create([
                'job_id' => $job->id,
                'seeker_profile_id' => $profile->id,
                // status tidak diisi: default database = 'sent'
            ]));
        } catch (UniqueConstraintViolationException) {
            // Unique (job_id, seeker_profile_id) menolak lamaran ganda, termasuk dua klik bersamaan.
            return null;
        }

        NotificationService::send(
            User::findOrFail($job->user_id), // pemilik lowongan
            NotificationType::NewApplication,
            'Ada lamaran baru untuk lowongan "'.$job->title.'".',
            'application',
            $application->id,
        );

        return $application->fresh();
    }
}
