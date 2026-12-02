<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosting;
use App\Services\NotificationService;
use App\Enums\NotificationType;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function store(Request $request, JobPosting $job): RedirectResponse
    {
        $this->authorize('create', [Application::class, $job]);

        $profile = $request->user()->seekerProfile()->firstOrCreate();

        try {
            $application = DB::transaction(fn () => Application::create([
                'job_id' => $job->id,
                'seeker_profile_id' => $profile->id,
                // status tidak diisi: default database = 'sent'
            ]));
        } catch (UniqueConstraintViolationException) {
            // Unique (job_id, seeker_profile_id) menolak lamaran ganda, termasuk saat dua klik bersamaan.
            return back()->withErrors(['application' => 'Anda sudah melamar lowongan ini.']);
        }

        // ASUMSI: relasi $job->employer mengembalikan User, dan case NotificationType::NewApplication ada.
        NotificationService::send(
            $job->employer,
            NotificationType::NewApplication,
            'Ada lamaran baru untuk lowongan "'.$job->title.'".',
            'application',
            $application->id,
        );

        return redirect()->route('applications.index')->with('status', 'Lamaran terkirim.');
    }

    public function index(Request $request): View
    {
        $profile = $request->user()->seekerProfile;

        $applications = Application::with('job')
            ->where('seeker_profile_id', $profile?->id)
            ->latest()
            ->paginate(10);

        return view('lamaran.index', compact('applications'));
    }

    public function show(Application $application): View
    {
        $this->authorize('view', $application);

        $application->load(['job', 'statusLogs']);

        return view('lamaran.show', compact('application'));
    }
}