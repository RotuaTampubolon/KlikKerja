<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Enums\JobStatus;
use App\Http\Requests\UpdateEmployerProfileRequest;
use App\Models\EmployerProfile;
use App\Models\JobPosting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployerProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profile = $request->user()->employerProfile ?? new EmployerProfile();

        $lowongan = JobPosting::where('user_id', $request->user()->id);

        return view('profil.pemberi', [
            'user' => $request->user(),
            'profile' => $profile,
            'accountTypes' => AccountType::cases(),
            'angka' => [
                'Lowongan dibuat' => $lowongan->count(),
                'Masih aktif' => (clone $lowongan)->where('status', JobStatus::Active->value)->whereDate('work_date', '>=', today())->count(),
            ],
        ]);
    }

    public function update(UpdateEmployerProfileRequest $request): RedirectResponse
    {
        // updateOrCreate: aman dijalankan meski profil belum pernah dibuat.
        // Hanya field hasil validasi yang masuk. user_id terisi otomatis oleh relasi.
        $request->user()->employerProfile()->updateOrCreate([], $request->validated());

        return redirect()->route('profile.show')->with('status', 'Profil disimpan.');
    }
}
