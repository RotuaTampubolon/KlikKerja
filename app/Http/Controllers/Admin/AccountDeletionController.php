<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountDeletionController extends Controller
{
    // Hanya akun yang pemiliknya sendiri mengajukan penghapusan. Lowongan, lamaran, dan
    // dokumen identitasnya ikut terhapus (cascade di database dan event di model User).
    public function __invoke(User $user): RedirectResponse
    {
        $terhapus = DB::transaction(function () use ($user): bool {
            // Dibaca ulang dan dikunci: pengguna bisa saja baru membatalkan pengajuannya.
            $akun = User::whereKey($user->id)->lockForUpdate()->first();

            if ($akun?->deletion_requested_at === null) {
                return false;
            }

            // Nama dan email sengaja tidak dicatat: pemiliknya meminta datanya dihapus.
            AuditLogger::log(Auth::guard('admin')->user(), 'user.deleted', $akun, [
                'role' => $akun->role?->value,
                'requested_at' => $akun->deletion_requested_at->toIso8601String(),
            ]);

            return (bool) $akun->delete();
        });

        if (! $terhapus) {
            return redirect()->route('admin.users.index')
                ->withErrors(['deletion' => 'Akun ini tidak sedang meminta dihapus.']);
        }

        return redirect()->route('admin.users.index', ['tampilan' => 'hapus'])->with('status', 'Akun dihapus permanen.');
    }
}
