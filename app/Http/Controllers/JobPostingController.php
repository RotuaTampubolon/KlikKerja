<?php

namespace App\Http\Controllers;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\RegionType;
use App\Enums\WageUnit;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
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

    public function preview(Request $request): View
    {
        $validated = $request->validate($this->rules(), $this->messages());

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
            ->when(
                $request->filled('q'),
                fn ($query) => $query->where(
                    fn ($search) => $search
                        ->where('title', 'like', '%'.$request->string('q').'%')
                        ->orWhere('description', 'like', '%'.$request->string('q').'%')
                )
            )
            ->when(
                $request->filled('category'),
                fn ($query) => $query->where('category_id', $request->integer('category'))
            )
            ->when(
                $request->filled('region'),
                fn ($query) => $query->whereIn('region_id', Region::withDescendantIds($request->integer('region')))
            )
            ->when(
                $request->filled('job_type'),
                fn ($query) => $query->where('job_type', $request->string('job_type')->toString())
            )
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

        // Lamaran milik pengguna ini (jika ada) menentukan tombol yang tampil: Lamar atau Lihat lamaran.
        $profile = $request->user()?->seekerProfile;

        return view('job-postings.public-show', [
            'job' => $job,
            'myApplication' => $profile
                ? $job->applications()->where('seeker_profile_id', $profile->id)->first()
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $slug = Str::slug($validated['title']);

        while (JobPosting::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['title'])
                .'-'.Str::lower(Str::random(6));
        }

        JobPosting::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'is_hidden' => false,
            'status' => JobStatus::Active->value,
        ]);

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

    public function update(Request $request, JobPosting $jobPosting)
    {
        $this->authorizeOwnership($request, $jobPosting);

        $preserveExistingWorkDate = $request->input('work_date') === $jobPosting->work_date;
        $validated = $request->validate(
            $this->rules(isUpdate: true, preserveExistingWorkDate: $preserveExistingWorkDate),
            $this->messages()
        );

        // Modul 3 tetap berjalan meskipun tabel applications dari Modul 4
        // belum tersedia pada database.
        $hasApplicants = Schema::hasTable('applications')
            && DB::table('applications')
                ->where('job_id', $jobPosting->id)
                ->exists();

        if ($hasApplicants) {
            $errors = [];

            if ((int) $validated['category_id'] !== (int) $jobPosting->category_id) {
                $errors['category_id'] =
                    'Kategori tidak dapat diubah karena lowongan sudah memiliki pelamar.';
            }

            $newWage = number_format((float) $validated['wage'], 2, '.', '');
            $currentWage = number_format((float) $jobPosting->wage, 2, '.', '');

            if ($validated['wage_unit'] !== $jobPosting->wage_unit->value) {
                $errors['wage_unit'] =
                    'Satuan upah tidak dapat diubah karena lowongan sudah memiliki pelamar.';
            }

            if ($newWage !== $currentWage) {
                $errors['wage'] =
                    'Upah tidak dapat diubah karena lowongan sudah memiliki pelamar.';
            }

            if ($errors !== []) {
                return back()
                    ->withErrors($errors)
                    ->withInput();
            }
        }

        if ($validated['title'] !== $jobPosting->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                JobPosting::where('slug', $slug)
                    ->where('id', '!=', $jobPosting->id)
                    ->exists()
            ) {
                $slug = $originalSlug.'-'.$counter++;
            }

            $validated['slug'] = $slug;
        }

        $jobPosting->update($validated);

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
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

    private function rules(bool $isUpdate = false, bool $preserveExistingWorkDate = false): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'worker_count' => ['required', 'integer', 'min:1'],

            'job_type' => [
                'required',
                Rule::enum(JobType::class),
            ],

            'work_date' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                ...($isUpdate && $preserveExistingWorkDate ? [] : ['after_or_equal:today']),
            ],

            'start_time' => ['bail', 'required', 'date_format:H:i'],
            'end_time' => [
                'bail',
                'required',
                'date_format:H:i',
                'after:start_time',
            ],

            'wage' => ['required', 'numeric', 'decimal:0,2', 'min:1'],

            'wage_unit' => [
                'required',
                Rule::enum(WageUnit::class),
            ],

            'payment_method' => [
                'required',
                Rule::enum(PaymentMethod::class),
            ],

            'payment_time' => [
                'required',
                Rule::enum(PaymentTime::class),
            ],

            'location_detail' => ['required', 'string'],
        ];
    }

    private function messages(): array
    {
        return [
            'work_date.date_format' => 'Tanggal kerja harus menggunakan format YYYY-MM-DD.',
            'work_date.after_or_equal' => 'Tanggal kerja tidak boleh sebelum hari ini.',
            'start_time.date_format' => 'Jam mulai harus menggunakan format HH:MM.',
            'end_time.date_format' => 'Jam selesai harus menggunakan format HH:MM.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }
}
