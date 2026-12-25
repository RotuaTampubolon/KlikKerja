<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminContactRestrictionController extends Controller
{
    public function __invoke(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $restricted = $user->contact_restricted_at === null;

        DB::transaction(function () use ($request, $user, $restricted, $data) {
            $user->contact_restricted_at = $restricted ? now() : null;
            $user->save();

            AuditLogger::log(
                $request->user('admin'),
                $restricted ? 'user.contact_restricted' : 'user.contact_restored',
                $user,
                ['reason' => $data['reason']],
            );
        });

        return back()->with('status', $restricted
            ? 'Akses kontak pengguna dibatasi.'
            : 'Akses kontak pengguna dipulihkan.');
    }
}
