<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class JobPostingApplicantLockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        /*
         * Migration applications milik Modul 4 belum tentu sudah
         * terintegrasi pada branch Modul 3.
         *
         * Siapkan schema minimal untuk menguji relasi job_id.
         */
        if (! Schema::hasTable('applications')) {
            Schema::create('applications', function ($table) {
                $table->id();
                $table->unsignedBigInteger('job_id');
                $table->unsignedBigInteger('seeker_profile_id');
                $table->string('status', 30)->default('sent');
                $table->timestamps();
                $table->index(['job_id', 'status']);
            });
        }
    }

    public function test_category_cannot_be_changed_when_job_has_applicants(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $newCategory, $region] = $this->createCategoriesAndRegion();

        $job = $this->createJob($user, $category, $region);

        $this->createApplicant($job);

        $data = $this->validData($category, $region);
        $data['category_id'] = $newCategory->id;

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertSessionHasErrors('category_id');

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_wage_cannot_be_changed_when_job_has_applicants(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $newCategory, $region] = $this->createCategoriesAndRegion();

        $job = $this->createJob($user, $category, $region);

        $this->createApplicant($job);

        $data = $this->validData($category, $region);
        $data['wage'] = 200000;

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertSessionHasErrors('wage');

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'wage' => 100000,
        ]);
    }

    public function test_other_fields_can_be_updated_when_job_has_applicants(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $newCategory, $region] = $this->createCategoriesAndRegion();

        $job = $this->createJob($user, $category, $region);

        $this->createApplicant($job);

        $data = $this->validData($category, $region);
        $data['title'] = 'Judul Lowongan Diperbarui';
        $data['description'] = 'Deskripsi lowongan telah diperbarui.';

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertRedirect(route('job-postings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'title' => 'Judul Lowongan Diperbarui',
            'description' => 'Deskripsi lowongan telah diperbarui.',
            'category_id' => $category->id,
            'wage' => 100000,
        ]);
    }

    public function test_category_and_wage_can_be_changed_when_job_has_no_applicants(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $newCategory, $region] = $this->createCategoriesAndRegion();

        $job = $this->createJob($user, $category, $region);

        $data = $this->validData($newCategory, $region);
        $data['wage'] = 200000;

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertRedirect(route('job-postings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'category_id' => $newCategory->id,
            'wage' => 200000,
        ]);
    }

    private function createApplicant(JobPosting $job): void
    {
        $seeker = User::factory()->seeker()->create();
        $profile = $seeker->seekerProfile()->create();

        DB::table('applications')->insert([
            'job_id' => $job->id,
            'seeker_profile_id' => $profile->id,
            'status' => 'sent',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createJob(
        User $user,
        Category $category,
        Region $region
    ): JobPosting {
        return JobPosting::create([
            ...$this->validData($category, $region),
            'user_id' => $user->id,
            'slug' => 'test-lowongan-'.uniqid(),
            'is_hidden' => false,
            'status' => 'active',
        ]);
    }

    private function createCategoriesAndRegion(): array
    {
        $category = Category::create([
            'name' => 'Kebersihan',
            'slug' => 'kebersihan-'.uniqid(),
            'description' => 'Pekerjaan kebersihan.',
        ]);

        $newCategory = Category::create([
            'name' => 'Administrasi',
            'slug' => 'administrasi-'.uniqid(),
            'description' => 'Pekerjaan administrasi.',
        ]);

        $region = Region::create([
            'name' => 'Medan',
            'slug' => 'medan-'.uniqid(),
        ]);

        return [$category, $newCategory, $region];
    }

    private function validData(Category $category, Region $region): array
    {
        return [
            'title' => 'Petugas Kebersihan Kantor',
            'category_id' => $category->id,
            'region_id' => $region->id,
            'description' => 'Membersihkan area kantor.',
            'requirements' => 'Rajin dan bertanggung jawab.',
            'worker_count' => 2,
            'job_type' => 'harian',
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'wage' => 100000,
            'wage_unit' => 'per_hari',
            'payment_method' => 'tunai',
            'payment_time' => 'setelah_pekerjaan',
            'location_detail' => 'Medan',
        ];
    }
}
