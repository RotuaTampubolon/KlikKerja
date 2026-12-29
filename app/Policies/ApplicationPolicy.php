<?php

namespace App\Policies;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ApplicationPolicy
{
    // Dipanggil: Gate::authorize('create', [Application::class, $job])
    public function create(User $user, JobPosting $job): bool
    {
        // status di-cast menjadi enum JobStatus, jadi harus dibandingkan dengan enum, bukan teks.
        return $job->status === JobStatus::Active && ! $job->is_hidden && ! $job->sudahLewat();
    }

    // Pencari Kerja hanya boleh melihat lamarannya sendiri.
    public function view(User $user, Application $application): bool
    {
        return (int) $application->seekerProfile->user_id === (int) $user->id;
    }

    // Pemberi Kerja hanya boleh mengelola pelamar dari lowongan miliknya.
    public function manage(User $user, Application $application): bool
    {
        return (int) $application->job->user_id === (int) $user->id;
    }

    public function openContact(User $user, Application $application): Response
    {
        $isSeeker = (int) $application->seekerProfile->user_id === (int) $user->id;
        $isEmployer = (int) $application->job->user_id === (int) $user->id;

        // Orang di luar lamaran ini tidak perlu tahu halamannya ada.
        if (! $isSeeker && ! $isEmployer) {
            return Response::denyAsNotFound();
        }

        if ($application->status !== ApplicationStatus::Accepted) {
            return Response::deny('Kontak baru terbuka setelah lamaran diterima.');
        }

        if ($user->contact_restricted_at !== null) {
            return Response::deny('Akses kontak Anda dibatasi oleh Admin.');
        }

        return Response::allow();
    }
}