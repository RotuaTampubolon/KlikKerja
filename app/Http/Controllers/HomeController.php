<?php

namespace App\Http\Controllers;

use App\Enums\ContentType;
use App\Enums\RegionType;
use App\Enums\Role;
use App\Models\Application;
use App\Models\Category;
use App\Models\Content;
use App\Models\JobPosting;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

// GET /: tamu melihat pencarian dan lowongan terbaru, pengguna yang sudah masuk juga melihat urusannya sendiri.
class HomeController extends Controller
{
    private const JUMLAH_KARTU = 6;

    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $banners = Content::active()->where('type', ContentType::Banner->value)->orderBy('sort_order')->get();

        $latestJobs = JobPosting::publiclyVisible()
            ->with(['category', 'region'])
            ->latest()
            ->limit(self::JUMLAH_KARTU)
            ->get();

        if ($user === null) {
            return view('publik.beranda', [
                'banners' => $banners,
                'categories' => Category::orderBy('name')->get(),
                'latestJobs' => $latestJobs,
                'regionGroups' => Region::orderBy('name')->get()
                    ->sortBy(fn (Region $region) => array_search($region->type, RegionType::cases(), true))
                    ->groupBy(fn (Region $region) => $region->type->label()),
            ]);
        }

        return view('publik.beranda-pengguna', [
            'user' => $user,
            'banners' => $banners,
            'categories' => Category::orderBy('name')->get(),
            'latestJobs' => $latestJobs,
            'soonJobs' => JobPosting::publiclyVisible()
                ->with(['category', 'region'])
                ->whereDate('work_date', '>=', today())
                ->orderBy('work_date')
                ->limit(4)
                ->get(),
            'myApplications' => $user->seekerProfile
                ? Application::where('seeker_profile_id', $user->seekerProfile->id)->with('job')->latest()->limit(3)->get()
                : collect(),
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
