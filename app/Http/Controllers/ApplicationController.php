<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Region;
use App\Services\ApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function store(Request $request, JobPosting $job): RedirectResponse
    {
        Gate::authorize('create', [Application::class, $job]);

        if (ApplicationService::submit($request->user(), $job) === null) {
            return back()->withErrors(['application' => 'Anda sudah melamar lowongan ini.']);
        }

        return redirect()->route('applications.index')->with('status', 'Lamaran terkirim.');
    }

    public function index(Request $request): View
    {
        $profile = $request->user()->seekerProfile;

        $applications = Application::with(['job.category', 'job.'.Region::DENGAN_INDUK])
            ->where('seeker_profile_id', $profile?->id)
            ->latest()
            ->paginate(10);

        return view('lamaran.index', compact('applications'));
    }

    public function show(Application $application): View
    {
        Gate::authorize('view', $application);

        $application->load(['job.category', 'job.region', 'statusLogs' => fn ($query) => $query->orderBy('id')]);

        return view('lamaran.show', compact('application'));
    }
}