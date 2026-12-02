<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ContactAccessLog;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ContactController extends Controller
{
    // Pencari Kerja melihat kontak Pemberi Kerja.
    public function forSeeker(Request $request, Application $application): Response
    {
        $this->authorize('openContact', $application);

        return $this->reveal($request, $application, $application->job->employer, 'seeker'); // ASUMSI: relasi employer
    }

    // Pemberi Kerja melihat kontak Pencari Kerja.
    public function forEmployer(Request $request, JobPosting $job, Application $application): Response
    {
        // Lamaran harus benar-benar milik lowongan di URL.
        abort_unless($application->job_id === $job->id, 404);

        $this->authorize('openContact', $application);

        return $this->reveal($request, $application, $application->seekerProfile->user, 'employer');
    }

    private function reveal(Request $request, Application $application, User $target, string $viewer): Response
    {
        // Setiap pembukaan dicatat.
        ContactAccessLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id, // ASUMSI: nama kolom
            'target_user_id' => $target->id,   // ASUMSI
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