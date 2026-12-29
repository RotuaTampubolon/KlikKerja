<?php

namespace App\Http\Controllers;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\RegionType;
use App\Http\Requests\JobPostingRequest;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function index(Request $request): View
    {
        $jobPostings = JobPosting::query()
            ->where('user_id', $request->user()->id)
            ->with(['category', 'region'])
            ->withApplicantCounts()
            ->latest()
            ->paginate(10);

        return view('job-postings.index', compact('jobPostings'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('name')->get();

        return view('job-postings.create', compact('categories', 'regions'));
    }

    public function preview(JobPostingRequest $request): View
    {
        $validated = $request->validated();

        $job = new JobPosting($validated);
        $job->setRelation('category', Category::findOrFail($validated['category_id']));
        $job->setRelation('region', Region::findOrFail($validated['region_id']));

        // Supaya isian tidak hilang saat pengguna menekan "Kembali Mengedit".
        $request->flash();

        return view('job-postings.preview', ['job' => $job]);
    }

    public function publicIndex(Request $request): View
    {
        $jobPostings = JobPosting::query()
            ->publiclyVisible()
            ->with(['category', 'region'])
            ->saring($request->only(['q', 'category', 'region', 'job_type']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('job-postings.public-index', [
            'jobPostings' => $jobPostings,
            'categories' => Category::orderBy('name')->get(),
            // Dikelompokkan per tingkat, karena daftar datar ratusan wilayah sulit dicari.
            'regionGroups' => Region::orderBy('name')->get()
                ->sortBy(fn (Region $region) => array_search($region->type, RegionType::cases(), true))
                ->groupBy(fn (Region $region) => $region->type->label()),
            'appliedJobIds' => $request->user()?->appliedJobIds() ?? [],
            'jobTypes' => JobType::cases(),
        ]);
    }

    public function publicShow(Request $request, JobPosting $job): View
    {
        abort_unless(
            $job->status === JobStatus::Active && ! $job->is_hidden,
            404
        );

        $job->load(['category', 'region', 'user.employerProfile']);

        // Tamu yang masuk setelah membuka lowongan ini dikembalikan ke sini, bukan ke beranda.
        if ($request->user() === null) {
            redirect()->setIntendedUrl($request->url());
        }

        // Lamaran milik pengguna ini (jika ada) menentukan tombol yang tampil: Lamar atau Lihat lamaran.
        $profile = $request->user()?->seekerProfile;

        return view('job-postings.public-show', [
            'job' => $job,
            'myApplication' => $profile
                ? $job->applications()->where('seeker_profile_id', $profile->id)->first()
                : null,
        ]);
    }

    public function store(JobPostingRequest $request): RedirectResponse
    {
        JobPosting::terbitkan($request->user(), $request->validated());

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function edit(Request $request, JobPosting $jobPosting): View
    {
        $this->authorizeOwnership($request, $jobPosting);

        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('name')->get();

        return view(
            'job-postings.edit',
            compact('jobPosting', 'categories', 'regions')
        );
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting): RedirectResponse
    {
        $jobPosting->ubahIsi($request->validated());

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    // Berhenti menerima lamaran. Pelamar yang sudah masuk tetap bisa diputuskan.
    public function close(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOwnership($request, $jobPosting);

        return $jobPosting->tutup()
            ? redirect()->route('job-postings.index')->with('success', 'Lowongan ditutup.')
            : redirect()->route('job-postings.index')->withErrors(['status' => 'Hanya lowongan aktif yang dapat ditutup.']);
    }

    private function authorizeOwnership(
        Request $request,
        JobPosting $jobPosting
    ): void {
        abort_unless(
            (int) $jobPosting->user_id === (int) $request->user()->id,
            403
        );
    }
}
