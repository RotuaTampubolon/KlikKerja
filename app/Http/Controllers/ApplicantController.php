<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\NotificationType;
use App\Http\Requests\UpdateApplicationStatusRequest;
use App\Models\Application;
use App\Models\JobPosting;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(Request $request, JobPosting $job): View
    {
        abort_unless($job->user_id === $request->user()->id, 403); // ASUMSI: kolom user_id

        // Saat daftar dibuka, semua lamaran berstatus Terkirim menjadi Dilihat.
        $newlySeen = $job->applications()
            ->where('status', ApplicationStatus::Sent)
            ->get();

        DB::transaction(function () use ($newlySeen, $request) {
            foreach ($newlySeen as $application) {
                $this->changeStatus($application, ApplicationStatus::Seen, $request->user()->id);
            }
        });

        foreach ($newlySeen as $application) {
            NotificationService::send(
                $application->seekerProfile->user,
                NotificationType::ApplicationSeen, // ASUMSI: nama case
                'Lamaran Anda untuk "'.$job->title.'" telah dilihat.',
                'application',
                $application->id,
            );
        }

        $applicants = $job->applications()
            ->with('seekerProfile.user')
            ->latest()
            ->paginate(15);

        return view('lamaran.pelamar', compact('job', 'applicants'));
    }

    public function update(UpdateApplicationStatusRequest $request, JobPosting $job, Application $application): RedirectResponse
    {
        // Pastikan lamaran ini memang milik lowongan di URL, lalu cek kepemilikan.
        abort_unless($application->job_id === $job->id, 404);
        $this->authorize('manage', $application);

        $new = ApplicationStatus::from($request->validated('status'));

        $error = DB::transaction(function () use ($application, $new, $request) {
            // Kunci baris supaya dua keputusan bersamaan tidak saling menimpa.
            $locked = Application::lockForUpdate()->find($application->id);

            if ($locked->status->isFinal()) {
                return 'Status akhir tidak dapat diubah lagi.';
            }

            $this->changeStatus($locked, $new, $request->user()->id);

            return null;
        });

        if ($error) {
            return back()->withErrors(['status' => $error]);
        }

        NotificationService::send(
            $application->seekerProfile->user,
            $new === ApplicationStatus::Accepted
                ? NotificationType::ApplicationAccepted  // ASUMSI
                : NotificationType::ApplicationRejected, // ASUMSI
            $new === ApplicationStatus::Accepted
                ? 'Lamaran Anda untuk "'.$job->title.'" diterima.'
                : 'Lamaran Anda untuk "'.$job->title.'" ditolak.',
            'application',
            $application->id,
        );

        return back()->with('status', 'Status lamaran diperbarui.');
    }

    // Satu tempat untuk mengubah status sekaligus mencatat riwayatnya.
    private function changeStatus(Application $application, ApplicationStatus $to, int $actorId): void
    {
        $from = $application->status;

        $application->update(['status' => $to]);

        $application->statusLogs()->create([
            'from_status' => $from,   // ASUMSI: nama kolom log
            'to_status' => $to,       // ASUMSI
            'changed_by' => $actorId, // ASUMSI
        ]);
    }
}