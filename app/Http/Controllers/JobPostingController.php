<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    public function index(Request $request): View
    {
        $jobPostings = JobPosting::query()
            ->where('user_id', $request->user()->id)
            ->with(['category', 'region'])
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

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $slug = Str::slug($validated['title']);

        while (JobPosting::where('slug', $slug)->exists()) {
            $slug = Str::slug($validated['title']) . '-' . Str::lower(Str::random(6));
        }

        JobPosting::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'slug' => $slug,
            'is_hidden' => false,
            'status' => 'active',
        ]);

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    /**
     * Menampilkan form edit lowongan milik pengguna.
     */
    public function edit(Request $request, JobPosting $jobPosting): View
    {
        $this->authorizeOwnership($request, $jobPosting);

        $categories = Category::orderBy('name')->get();
        $regions = Region::orderBy('name')->get();

        return view('job-postings.edit', compact('jobPosting', 'categories', 'regions'));
    }

    /**
     * Memperbarui lowongan milik pengguna.
     */
    public function update(Request $request, JobPosting $jobPosting)
    {
        $this->authorizeOwnership($request, $jobPosting);

        $validated = $request->validate($this->rules());

        if ($validated['title'] !== $jobPosting->title) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;

            while (
                JobPosting::where('slug', $slug)
                    ->where('id', '!=', $jobPosting->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $validated['slug'] = $slug;
        }

        $jobPosting->update($validated);

        return redirect()
            ->route('job-postings.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    /**
     * Memastikan lowongan hanya dapat diakses pemiliknya.
     */
    private function authorizeOwnership(Request $request, JobPosting $jobPosting): void
    {
        abort_unless($jobPosting->user_id === $request->user()->id, 403);
    }

    /**
     * Aturan validasi untuk pembuatan dan perubahan lowongan.
     */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'region_id' => ['required', 'exists:regions,id'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'worker_count' => ['required', 'integer', 'min:1'],
            'job_type' => ['required', 'in:harian,paruh_waktu,penuh_waktu,kontrak'],
            'work_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'wage' => ['required', 'numeric', 'min:1'],
            'wage_unit' => ['required', 'in:per_jam,per_hari,per_pekerjaan,per_bulan'],
            'payment_method' => ['required', 'in:tunai,transfer'],
            'payment_time' => ['required', 'in:setelah_pekerjaan,harian,mingguan,bulanan'],
            'location_detail' => ['required', 'string'],
        ];
    }
}
