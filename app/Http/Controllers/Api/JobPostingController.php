<?php

namespace App\Http\Controllers\Api;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobPostingRequest;
use App\Http\Resources\JobPostingResource;
use App\Models\JobPosting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JobPostingController extends Controller
{
    private const RELASI = ['category', 'region'];

    // Publik: lowongan aktif yang tidak disembunyikan.
    public function index(Request $request): AnonymousResourceCollection
    {
        $saringan = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'integer'],
            'region' => ['nullable', 'integer'],
            'job_type' => ['nullable', Rule::enum(JobType::class)],
        ]);

        return JobPostingResource::collection(
            JobPosting::publiclyVisible()->saring($saringan)->with(self::RELASI)->latest()->paginate(12)->withQueryString()
        );
    }

    public function show(JobPosting $job): JobPostingResource
    {
        abort_unless($job->status === JobStatus::Active && ! $job->is_hidden, 404);

        return new JobPostingResource($job->load(self::RELASI));
    }

    // Pemberi Kerja: lowongan miliknya sendiri.
    public function mine(Request $request): AnonymousResourceCollection
    {
        return JobPostingResource::collection(
            JobPosting::where('user_id', $request->user()->id)->with(self::RELASI)->withCount('applications')->latest()->paginate(12)
        );
    }

    public function store(JobPostingRequest $request): JsonResponse
    {
        $job = JobPosting::terbitkan($request->user(), $request->validated());

        return (new JobPostingResource($job->load(self::RELASI)))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('api.jobs.show', $job));
    }

    public function update(JobPostingRequest $request, JobPosting $jobPosting): JobPostingResource
    {
        $jobPosting->ubahIsi($request->validated());

        return new JobPostingResource($jobPosting->load(self::RELASI));
    }

    public function close(Request $request, JobPosting $jobPosting): JobPostingResource
    {
        abort_unless((int) $jobPosting->user_id === (int) $request->user()->id, 403);
        abort_unless($jobPosting->tutup(), 409, 'Hanya lowongan aktif yang dapat ditutup.');

        return new JobPostingResource($jobPosting->refresh()->load(self::RELASI));
    }

    // Lowongan yang sudah punya pelamar, laporan, atau riwayat moderasi tidak boleh hilang.
    public function destroy(Request $request, JobPosting $jobPosting): Response
    {
        abort_unless((int) $jobPosting->user_id === (int) $request->user()->id, 403);

        DB::transaction(function () use ($jobPosting) {
            // Kunci baris supaya lamaran yang masuk bersamaan tidak ikut terhapus.
            $job = JobPosting::lockForUpdate()->findOrFail($jobPosting->id);

            abort_if(
                $job->applications()->exists() || $job->reports()->exists() || $job->moderations()->exists(),
                409,
                'Lowongan yang sudah memiliki pelamar, laporan, atau riwayat moderasi tidak dapat dihapus.'
            );

            $job->delete();
        });

        return response()->noContent();
    }
}
