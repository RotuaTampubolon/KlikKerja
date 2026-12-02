<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\User;

class ApplicationPolicy
{
    // Dipanggil: $this->authorize('create', [Application::class, $job])
    public function create(User $user, JobPosting $job): bool
    {
        // ASUMSI: kolom status berisi 'active' dan ada kolom is_hidden (disebut di panduan Anggota 3)
        return $job->status === 'active' && ! $job->is_hidden;
    }

    // Pencari Kerja hanya boleh melihat lamarannya sendiri.
    public function view(User $user, Application $application): bool
    {
        return $application->seekerProfile->user_id === $user->id;
    }
    // Pemberi Kerja hanya boleh mengelola pelamar dari lowongan miliknya.
public function manage(User $user, Application $application): bool
{
    // ASUMSI: JobPosting punya kolom user_id pemilik lowongan.
    return $application->job->user_id === $user->id;
}
use App\Enums\ApplicationStatus;
use Illuminate\Auth\Access\Response;

public function openContact(User $user, Application $application): Response
{
    $isSeeker = $application->seekerProfile->user_id === $user->id;
    $isEmployer = $application->job->user_id === $user->id; // ASUMSI: kolom user_id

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