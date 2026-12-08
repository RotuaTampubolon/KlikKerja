<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ContactAccessLog;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ContactController extends Controller
{
    // Pencari Kerja melihat kontak Pemberi Kerja.
    public function forSeeker(Request $request, Application $application): Response
    {
        Gate::authorize('openContact', $application);

        // Rute ini khusus pelamar; pemilik lowongan memakai rute di bawah.
        abort_unless((int) $application->seekerProfile->user_id === (int) $request->user()->id, 404);

        return $this->reveal($request, $application, User::findOrFail($application->job->user_id), 'seeker');
    }

    // Pemberi Kerja melihat kontak Pencari Kerja.
    public function forEmployer(Request $request, JobPosting $job, Application $application): Response
    {
        // Lamaran harus benar-benar milik lowongan di URL.
        abort_unless((int) $application->job_id === (int) $job->id, 404);

        Gate::authorize('openContact', $application);

        abort_unless((int) $job->user_id === (int) $request->user()->id, 404);

        return $this->reveal($request, $application, $application->seekerProfile->user, 'employer');
    }

    private function reveal(Request $request, Application $application, User $target, string $viewer): Response
    {
        // Setiap pembukaan dicatat. Tabel hanya punya application_id dan user_id.
        ContactAccessLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
        ]);

        return response()
            ->view('lamaran.kontak', [
                'application' => $application,
                'contact' => $target,
                'viewer' => $viewer,
            ])
            ->header('Cache-Control', 'no-store'); // kontak tidak boleh tersimpan di cache browser
    }
}