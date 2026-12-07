<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class JobPostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_job_posting_index(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();

        $response = $this->actingAs($user)->get('/lowongan-saya');

        $response->assertOk();
        $response->assertViewIs('job-postings.index');
    }

    public function test_authenticated_user_can_view_create_job_posting_form(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();

        $response = $this->actingAs($user)->get('/lowongan-saya/buat');

        $response->assertOk();
        $response->assertViewIs('job-postings.create');
    }

    public function test_job_posting_index_route_is_protected_by_auth_middleware(): void
    {
        $route = Route::getRoutes()->getByName('job-postings.index');

        $this->assertNotNull($route);
        $this->assertContains('auth', $route->gatherMiddleware());
    }

    public function test_create_job_posting_route_is_protected_by_auth_middleware(): void
    {
        $route = Route::getRoutes()->getByName('job-postings.create');

        $this->assertNotNull($route);
        $this->assertContains('auth', $route->gatherMiddleware());
    }

    public function test_authenticated_user_can_store_job_posting(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $response = $this->actingAs($user)
            ->post('/lowongan-saya', $this->validJobPostingData($category, $region));

        $response->assertRedirect(route('job-postings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('job_postings', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'region_id' => $region->id,
            'title' => 'Petugas Kebersihan Kantor',
            'worker_count' => 2,
            'wage' => 100000,
            'status' => 'active',
            'is_hidden' => false,
        ]);
    }

    public function test_invalid_end_time_format_is_rejected_with_clear_message(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['end_time'] = '25:00';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors([
            'end_time' => 'Jam selesai harus menggunakan format HH:MM.',
        ]);
    }

    public function test_employer_can_update_other_fields_without_changing_past_work_date(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $pastDate = now()->subDay()->toDateString();
        $data['work_date'] = $pastDate;
        $job = JobPosting::create([
            ...$data,
            'user_id' => $user->id,
            'slug' => 'lowongan-tanggal-lama',
            'is_hidden' => false,
            'status' => 'active',
        ]);
        $data['description'] = 'Deskripsi diperbarui tanpa mengubah tanggal.';

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertRedirect(route('job-postings.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'work_date' => $pastDate,
            'description' => 'Deskripsi diperbarui tanpa mengubah tanggal.',
        ]);
    }

    public function test_employer_cannot_change_work_date_to_a_past_date(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();
        $data = $this->validJobPostingData($category, $region);
        $futureDate = $data['work_date'];
        $job = JobPosting::create([
            ...$data,
            'user_id' => $user->id,
            'slug' => 'lowongan-tanggal-akan-datang',
            'is_hidden' => false,
            'status' => 'active',
        ]);
        $data['work_date'] = now()->subDay()->toDateString();

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertSessionHasErrors([
            'work_date' => 'Tanggal kerja tidak boleh sebelum hari ini.',
        ]);
        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'work_date' => $futureDate,
        ]);
    }

    public function test_employer_cannot_update_with_invalid_work_date_format(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();
        $data = $this->validJobPostingData($category, $region);
        $job = JobPosting::create([
            ...$data,
            'user_id' => $user->id,
            'slug' => 'lowongan-format-tanggal',
            'is_hidden' => false,
            'status' => 'active',
        ]);
        $data['work_date'] = 'bukan-tanggal';

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $data);

        $response->assertSessionHasErrors([
            'work_date' => 'Tanggal kerja harus menggunakan format YYYY-MM-DD.',
        ]);
    }

    public function test_job_posting_with_zero_wage_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['wage'] = 0;

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('wage');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    public function test_job_posting_with_zero_worker_count_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['worker_count'] = 0;

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('worker_count');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    public function test_job_posting_with_past_work_date_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['work_date'] = now()->subDay()->toDateString();

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors([
            'work_date' => 'Tanggal kerja tidak boleh sebelum hari ini.',
        ]);

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    /**
     * Jam selesai sebelum jam mulai harus ditolak.
     */
    public function test_job_posting_with_end_time_before_start_time_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['start_time'] = '17:00';
        $data['end_time'] = '08:00';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors([
            'end_time' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    /**
     * Jenis pekerjaan yang tidak sesuai pilihan harus ditolak.
     */
    public function test_job_posting_with_invalid_job_type_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['job_type'] = 'tidak_valid';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('job_type');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    /**
     * Membuat kategori dan wilayah untuk keperluan testing.
     */
    public function test_job_posting_with_invalid_wage_unit_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['wage_unit'] = 'satuan_tidak_valid';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('wage_unit');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }
    public function test_job_posting_with_invalid_payment_method_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['payment_method'] = 'metode_salah';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('payment_method');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }
    public function test_job_posting_with_invalid_payment_time_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['payment_time'] = 'waktu_salah';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('payment_time');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    public function test_job_posting_without_location_detail_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['location_detail'] = '';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('location_detail');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }


    public function test_job_posting_without_description_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['description'] = '';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors('description');

        $this->assertDatabaseMissing('job_postings', [
            'user_id' => $user->id,
            'title' => $data['title'],
        ]);
    }

    public function test_authenticated_user_can_view_edit_job_posting_form(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);

        $job = \App\Models\JobPosting::create([
            ...$data,
            'user_id' => $user->id,
            'slug' => 'lowongan-edit-test',
            'is_hidden' => false,
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)
            ->get(route('job-postings.edit', $job));

        $response->assertOk();
        $response->assertViewIs('job-postings.edit');
    }

    public function test_authenticated_user_can_update_own_job_posting(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);

        $job = \App\Models\JobPosting::create([
            ...$data,
            'user_id' => $user->id,
            'slug' => 'lowongan-update-test',
            'is_hidden' => false,
            'status' => 'active',
        ]);

        $updatedData = $data;
        $updatedData['title'] = 'Petugas Kebersihan Updated';
        $updatedData['wage'] = 150000;

        $response = $this->actingAs($user)
            ->put(route('job-postings.update', $job), $updatedData);

        $response->assertRedirect(route('job-postings.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'user_id' => $user->id,
            'title' => 'Petugas Kebersihan Updated',
            'wage' => 150000,
        ]);
    }

    public function test_user_cannot_view_edit_form_for_another_users_job_posting(): void
    {
        $owner = User::factory()->employer()->identityVerified()->create();
        $otherUser = User::factory()->employer()->identityVerified()->create();

        [$category, $region] = $this->createCategoryAndRegion();
        $data = $this->validJobPostingData($category, $region);

        $job = \App\Models\JobPosting::create([
            ...$data,
            'user_id' => $owner->id,
            'slug' => 'lowongan-owner-test',
            'is_hidden' => false,
            'status' => 'active',
        ]);

        $response = $this->actingAs($otherUser)
            ->get(route('job-postings.edit', $job));

        $response->assertForbidden();
    }

    public function test_user_cannot_update_another_users_job_posting(): void
    {
        $owner = User::factory()->employer()->identityVerified()->create();
        $otherUser = User::factory()->employer()->identityVerified()->create();

        [$category, $region] = $this->createCategoryAndRegion();
        $data = $this->validJobPostingData($category, $region);

        $job = \App\Models\JobPosting::create([
            ...$data,
            'user_id' => $owner->id,
            'slug' => 'lowongan-update-owner-test',
            'is_hidden' => false,
            'status' => 'active',
        ]);

        $updatedData = $data;
        $updatedData['title'] = 'Judul Diubah Orang Lain';

        $response = $this->actingAs($otherUser)
            ->put(route('job-postings.update', $job), $updatedData);

        $response->assertForbidden();

        $this->assertDatabaseHas('job_postings', [
            'id' => $job->id,
            'user_id' => $owner->id,
            'title' => 'Petugas Kebersihan Kantor',
        ]);
    }
    private function createCategoryAndRegion(): array
    {
        $category = Category::create([
            'name' => 'Kebersihan',
            'slug' => 'kebersihan',
            'description' => 'Pekerjaan kebersihan',
        ]);

        $region = Region::create([
            'name' => 'Medan',
            'slug' => 'medan',
        ]);

        return [$category, $region];
    }

    /**
     * Menyediakan data lowongan valid sebagai data dasar test.
     */
    private function validJobPostingData(Category $category, Region $region): array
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
