<?php

namespace App\Http\Controllers;

use App\Enums\AccountType;
use App\Http\Requests\UpdateEmployerProfileRequest;
use App\Models\EmployerProfile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployerProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profile = $request->user()->employerProfile ?? new EmployerProfile();

        return view('profil.pemberi', [
            'user' => $request->user(),
            'profile' => $profile,
            'accountTypes' => AccountType::cases(),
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
