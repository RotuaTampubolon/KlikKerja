<?php

namespace App\Http\Controllers;

use App\Enums\ContentType;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Content;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\View\View;

// GET /: tamu melihat pengenalan, pengguna yang sudah masuk langsung melihat lowongan.
class HomeController extends Controller
{
    private const JUMLAH_KARTU = 10;

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $banners = Content::active()->where('type', ContentType::Banner->value)->orderBy('sort_order')->get();

        if ($user === null) {
            return view('publik.beranda', compact('banners'));
        }

        return view('publik.beranda-pengguna', [
            'user' => $user,
            'banners' => $banners,
            'categories' => Category::orderBy('name')->get(),
            'latestJobs' => JobPosting::publiclyVisible()
                ->with(['category', 'region'])
                ->latest()
                ->limit(self::JUMLAH_KARTU)
                ->get(),
            'appliedJobIds' => $user->appliedJobIds(),
            'myJobs' => $user->role === Role::Employer
                ? JobPosting::where('user_id', $user->id)
                    ->with(['category', 'region'])
                    ->withApplicantCounts()
                    ->latest()
                    ->limit(self::JUMLAH_KARTU)
                    ->get()
                : collect(),
        ]);
    }
}
