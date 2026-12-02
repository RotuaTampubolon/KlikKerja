<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminContactRestrictionController extends Controller
{
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $restricted = $user->contact_restricted_at === null;

        $user->update(['contact_restricted_at' => $restricted ? now() : null]);

        // TODO: AuditLogger::log(...) setelah service Anggota 2 tersedia.
        // Alasan: $data['reason']

        return back()->with('status', $restricted
            ? 'Akses kontak pengguna dibatasi.'
            : 'Akses kontak pengguna dipulihkan.');
    }
}