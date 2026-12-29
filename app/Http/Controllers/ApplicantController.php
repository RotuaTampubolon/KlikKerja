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
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(Request $request, JobPosting $job): View
    {
        abort_unless((int) $job->user_id === (int) $request->user()->id, 403);

        // Saat daftar dibuka, semua lamaran berstatus Terkirim menjadi Dilihat.
        $newlySeen = Application::where('job_id', $job->id)
            ->where('status', ApplicationStatus::Sent->value)
            ->with('seekerProfile.user')
            ->get();

        DB::transaction(function () use ($newlySeen, $request) {
            foreach ($newlySeen as $application) {
                $this->changeStatus($application, ApplicationStatus::Seen, $request->user()->id);
            }
        });

        foreach ($newlySeen as $application) {
            NotificationService::send(
                $application->seekerProfile->user,
                NotificationType::ApplicationSeen,
                'Lamaran Anda untuk "'.$job->title.'" telah dilihat.',
                'application',
                $application->id,
            );
        }

        $applicants = Application::where('job_id', $job->id)
            ->with(['seekerProfile.user', 'seekerProfile.workExperiences'])
            ->latest()
            ->paginate(15);

        return view('lamaran.pelamar', compact('job', 'applicants'));
    }

    public function update(UpdateApplicationStatusRequest $request, JobPosting $job, Application $application): RedirectResponse
    {
        // Pastikan lamaran ini memang milik lowongan di URL, lalu cek kepemilikan.
        abort_unless((int) $application->job_id === (int) $job->id, 404);
        Gate::authorize('manage', $application);

        $new = ApplicationStatus::from($request->validated('status'));

        $ditutup = false;

        $error = DB::transaction(function () use ($job, $application, $new, $request, &$ditutup) {
            // Lowongan dikunci lebih dulu supaya dua penerimaan bersamaan tidak salah menghitung.
            $lowongan = JobPosting::lockForUpdate()->findOrFail($job->id);

            // Kunci baris supaya dua keputusan bersamaan tidak saling menimpa.
            $locked = Application::lockForUpdate()->findOrFail($application->id);

            if ($locked->status->isFinal()) {
                return 'Status akhir tidak dapat diubah lagi.';
            }

            $this->changeStatus($locked, $new, $request->user()->id);

            // Pekerja sudah cukup: berhenti menerima lamaran. Pelamar yang sudah masuk tetap bisa diputuskan.
            $ditutup = $new === ApplicationStatus::Accepted
                && Application::where('job_id', $lowongan->id)
                    ->where('status', ApplicationStatus::Accepted->value)
                    ->count() >= $lowongan->worker_count
                && $lowongan->tutup();

            return null;
        });

        if ($error) {
            return back()->withErrors(['status' => $error]);
        }

        NotificationService::send(
            $application->seekerProfile->user,
            $new === ApplicationStatus::Accepted
                ? NotificationType::ApplicationAccepted
                : NotificationType::ApplicationRejected,
            $new === ApplicationStatus::Accepted
                ? 'Lamaran Anda untuk "'.$job->title.'" diterima.'
                : 'Lamaran Anda untuk "'.$job->title.'" ditolak.',
            'application',
            $application->id,
        );

        return back()->with('status', $ditutup
            ? 'Status lamaran diperbarui. Lowongan ditutup karena jumlah pekerja sudah terpenuhi.'
            : 'Status lamaran diperbarui.');
    }

    // Satu tempat untuk mengubah status sekaligus mencatat riwayatnya.
    private function changeStatus(Application $application, ApplicationStatus $to, int $actorId): void
    {
        $from = $application->status;

        // status TIDAK ada di $fillable, jadi diisi langsung (bukan lewat update([...])).
        $application->status = $to;
        $application->save();

        $application->statusLogs()->create([
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => $actorId,
        ]);
    }
}