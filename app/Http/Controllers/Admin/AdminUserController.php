<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $mintaDihapus = $request->query('tampilan') === 'hapus';

        $users = User::query()
            // when(): bagian where hanya dipasang kalau ada kata kunci.
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
            ))
            ->when($mintaDihapus, fn ($query) => $query->whereNotNull('deletion_requested_at'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString(); // kata kunci tetap terbawa saat pindah halaman

        return view('admin.pengguna.index', compact('users', 'q', 'mintaDihapus'));
    }

    // {user} di route otomatis menjadi model User (404 kalau tidak ada).
    public function show(User $user): View
    {
        $user->load(['employerProfile', 'seekerProfile.workExperiences' => fn ($query) => $query->orderByDesc('started_at')]);

        return view('admin.pengguna.show', [
            'user' => $user,
            'wilayah' => Region::find($user->employerProfile?->region_id),
            'restriction' => $user->currentRestriction(),
            // with('admin'): ambil nama Admin sekaligus, bukan satu query per baris.
            'sanctions' => $user->sanctions()->with('admin')->latest('id')->get(),
            // Tampil di data akun, dan ikut hilang kalau akun ini dihapus.
            'jumlahLowongan' => JobPosting::where('user_id', $user->id)->count(),
            'jumlahLamaran' => Application::whereIn('job_id', JobPosting::where('user_id', $user->id)->select('id'))
                ->orWhereIn('seeker_profile_id', $user->seekerProfile()->select('id'))
                ->count(),
        ]);
    }
}