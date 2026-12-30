<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $tampilan = $request->query('tampilan');

        $users = User::query()
            // when(): bagian where hanya dipasang kalau ada kata kunci.
            ->when($q !== '', fn ($query) => $query->where(
                fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
            ))
            ->when($tampilan === 'hapus', fn ($query) => $query->whereNotNull('deletion_requested_at'))
            ->when($tampilan === 'dibatasi', fn ($query) => $query->dibatasi())
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString(); // kata kunci tetap terbawa saat pindah halaman

        $dibatasi = User::dibatasi()->whereKey($users->pluck('id'))->pluck('id');

        return view('admin.pengguna.index', compact('users', 'q', 'tampilan', 'dibatasi'));
    }

    // {user} di route otomatis menjadi model User (404 kalau tidak ada).
    public function show(User $user): View
    {
        $user->load(['employerProfile', 'seekerProfile.workExperiences' => fn ($query) => $query->orderByDesc('started_at')]);

        return view('admin.pengguna.show', [
            'user' => $user,
            'wilayah' => Region::find($user->employerProfile?->region_id),
            'restriction' => $user->currentRestriction(),
            // Alasan pembatasan kontak hanya tercatat di audit log.
            'pembatasanKontak' => $user->contact_restricted_at
                ? AuditLog::with('actor')->whereMorphedTo('subject', $user)->where('action', 'user.contact_restricted')->latest('id')->first()
                : null,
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