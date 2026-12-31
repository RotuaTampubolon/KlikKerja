<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Http\Requests\UpdateSeekerProfileRequest;
use App\Models\Application;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Enums\Role;
use App\Http\Requests\UpdateEmployerProfileRequest;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        // Pemberi Kerja punya halaman profil sendiri.
        if ($request->user()->role === Role::Employer) {
            return app(EmployerProfileController::class)->show($request);
        }

        // --- Bagian Pencari Kerja: hanya menyentuh seekerProfile ---
        $profile = $request->user()->seekerProfile()->firstOrCreate([]);
        $experiences = $profile->workExperiences()->orderByDesc('started_at')->get();

        $lamaran = Application::where('seeker_profile_id', $profile->id);

        return view('profil.pencari', [
            'user' => $request->user(),
            'profile' => $profile,
            'experiences' => $experiences,
            'angka' => [
                'Lamaran dikirim' => $lamaran->count(),
                'Diterima' => (clone $lamaran)->where('status', ApplicationStatus::Accepted->value)->count(),
            ],
        ]);
    }

    public function update(UpdateSeekerProfileRequest $request): RedirectResponse
    {

        if ($request->user()->role === Role::Employer) {
        // Form Request dibuat lewat container supaya validasinya tetap berjalan.
            return app(EmployerProfileController::class)->update(app(UpdateEmployerProfileRequest::class));
        }

        $profile = $request->user()->seekerProfile()->firstOrCreate();

        // validated() hanya berisi kolom yang lolos aturan (di sini: summary),
        // jadi input lain seperti user_id tidak pernah masuk.
        $profile->update($request->validated());

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }
}