<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountSettingsController extends Controller
{
    public function show(Request $request): View
    {
        return view('pengaturan.show', ['user' => $request->user()]);
    }

    public function update(UpdateAccountRequest $request): RedirectResponse
    {
        // validated() hanya berisi 'name'. Input lain (email, role) dibuang oleh Form Request,
        // dan 'role' memang tidak fillable di model, jadi dua lapis pengaman.
        $request->user()->update($request->validated());

        return redirect()->route('settings.show')->with('status', 'Pengaturan disimpan.');
    }

    public function requestDeletion(DeleteAccountRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Pengajuan kedua tidak boleh menimpa waktu pengajuan pertama.
        if ($user->deletion_requested_at !== null) {
            return redirect()->route('settings.show')
                ->withErrors(['confirmation' => 'Penghapusan akun sudah diajukan sebelumnya.']);
        }

        // deletion_requested_at bukan kolom fillable (kolom sistem), jadi diisi dengan forceFill.
        $user->forceFill(['deletion_requested_at' => now()])->save();

        return redirect()->route('settings.show')->with('status', 'Penghapusan akun diajukan.');
    }

    public function cancelDeletion(Request $request): RedirectResponse
    {
        $request->user()->forceFill(['deletion_requested_at' => null])->save();

        return redirect()->route('settings.show')->with('status', 'Pengajuan penghapusan akun dibatalkan.');
    }
}
