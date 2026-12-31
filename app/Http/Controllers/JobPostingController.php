<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatus;
use App\Enums\JobType;
use App\Http\Requests\JobPostingRequest;
use App\Models\Category;
use App\Models\ContactAccessLog;
use App\Models\JobPosting;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function index(Request $request): Response
    {
        $jobPostings = JobPosting::query()
            ->where('user_id', $request->user()->id)
            ->with(['category', Region::DENGAN_INDUK, 'moderasiTerakhir'])
            ->withApplicantCounts()
            ->latest()
            ->latest('id') // urutan tetap saat waktu pembuatannya sama
            ->paginate(10);

        $perluDikabari = $this->pekerjaPerluDikabari($request);

        return response()
            ->view('job-postings.index', compact('jobPostings', 'perluDikabari'))
            ->withHeaders($perluDikabari->isEmpty() ? [] : ['Cache-Control' => 'no-store']); // nomor pekerja tidak boleh tersimpan di browser
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('job-postings.create', compact('categories'));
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
        // Isian seperti ?q[]=1 bukan dari formulir kita, jadi diabaikan.
        $request->query->replace(array_filter($request->query(), 'is_string'));

        $jobPostings = JobPosting::query()
            ->publiclyVisible()
            ->with(['category', Region::DENGAN_INDUK])
            ->saring($request->only(['q', 'category', 'region', 'job_type']))
            ->latest()
            ->latest('id') // urutan tetap saat waktu pembuatannya sama
            ->paginate(12)
            ->withQueryString();

        return view('job-postings.public-index', [
            'jobPostings' => $jobPostings,
            'categories' => Category::orderBy('name')->get(),
            'provinces' => Region::perProvinsi(),
            'appliedJobIds' => $request->user()?->appliedJobIds() ?? [],
            'jobTypes' => JobType::cases(),
        ]);
    }

    public function publicShow(Request $request, JobPosting $job): View
    {
        abort_unless($job->bisaDilihatPublik(), 404);

        $job->load(['category', 'region', 'user.employerProfile']);

        // Tamu yang masuk setelah membuka lowongan ini dikembalikan ke sini, bukan ke beranda.
        if ($request->user() === null) {
            redirect()->setIntendedUrl($request->url());
        }

        // Lamaran milik pengguna ini (jika ada) menentukan tombol yang tampil: Lamar atau Lihat lamaran.
        $profile = $request->user()?->seekerProfile;

        return view('job-postings.public-show', [
            'job' => $job,
            'wilayahPemberi' => Region::find($job->user->employerProfile?->region_id),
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

        return view(
            'job-postings.edit',
            [
                'jobPosting' => $jobPosting,
                'categories' => $categories,
                'terkunci' => $jobPosting->applications()->exists(),
            ]
        );
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting): RedirectResponse
    {
        $sebelum = $this->jadwalDanAlamat($jobPosting);
        $jobPosting->ubahIsi($request->validated());

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil diperbarui.')
            ->with('jadwal_berubah', $sebelum !== $this->jadwalDanAlamat($jobPosting) ? $jobPosting->id : null);
    }

    // Berhenti menerima lamaran. Pelamar yang sudah masuk tetap bisa diputuskan.
    public function close(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        $this->authorizeOwnership($request, $jobPosting);

        return $jobPosting->tutup()
            ? redirect()->route('job-postings.index')->with('success', 'Lowongan ditutup.')
            : redirect()->route('job-postings.index')->withErrors(['status' => 'Hanya lowongan aktif yang dapat ditutup.']);
    }

    // Disamakan bentuknya: database menyimpan detik, dan browser mengirim baris baru sebagai \r\n.
    private function jadwalDanAlamat(JobPosting $job): array
    {
        return [
            substr((string) $job->work_date, 0, 10),
            substr((string) $job->start_time, 0, 5),
            substr((string) $job->end_time, 0, 5),
            (int) $job->region_id,
            str_replace("\r\n", "\n", $job->location_detail),
        ];
    }

    // Lamaran yang sudah diterima di lowongan yang jadwal atau alamatnya baru saja diubah.
    // Aturannya sama dengan ContactController: akses diperiksa dan setiap nomor yang tampil dicatat.
    private function pekerjaPerluDikabari(Request $request): Collection
    {
        $job = JobPosting::where('user_id', $request->user()->id)->find($request->session()->get('jadwal_berubah'));

        if ($job === null) {
            return collect();
        }

        return $job->applications()
            ->where('status', ApplicationStatus::Accepted->value)
            ->with(['seekerProfile.user', 'job.region'])
            ->get()
            ->filter(fn ($lamaran) => Gate::allows('openContact', $lamaran))
            ->each(fn ($lamaran) => ContactAccessLog::create([
                'application_id' => $lamaran->id,
                'user_id' => $request->user()->id,
            ]));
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
