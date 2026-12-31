<?php

namespace Tests\Feature;

use App\Enums\JobStatus;
use App\Models\Application;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Support\MembuatLowongan;
use Tests\TestCase;

class JobPostingTest extends TestCase
{
    use MembuatLowongan;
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
     * Jam selesai yang sama dengan jam mulai harus ditolak.
     */
    public function test_job_posting_with_end_time_equal_to_start_time_is_rejected(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $data = $this->validJobPostingData($category, $region);
        $data['start_time'] = '17:00';
        $data['end_time'] = '17:00';

        $response = $this->actingAs($user)->post('/lowongan-saya', $data);

        $response->assertSessionHasErrors([
            'end_time' => 'Jam selesai tidak boleh sama dengan jam mulai.',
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

    public function test_pesan_berhasil_tampil_setelah_membuat_dan_mengubah_lowongan(): void
    {
        $user = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();
        $data = $this->validJobPostingData($category, $region);

        $this->actingAs($user)->followingRedirects()->post('/lowongan-saya', $data)
            ->assertSee('Lowongan berhasil dibuat.');

        $this->followingRedirects()->put(route('job-postings.update', JobPosting::sole()), $data)
            ->assertSee('Lowongan berhasil diperbarui.');
    }

    public function test_lowongan_yang_dibuat_bersamaan_urutannya_tetap_di_semua_halaman(): void
    {
        $this->freezeTime();
        $pemilik = User::factory()->employer()->identityVerified()->create();
        $ids = collect(range(1, 13))->map(fn () => $this->buatLowongan(['user_id' => $pemilik->id])->id);
        $terbaruDulu = $ids->reverse()->values()->all();

        foreach (['/lowongan', '/lowongan-saya'] as $alamat) {
            $tampil = collect([1, 2])->flatMap(
                fn (int $halaman) => $this->actingAs($pemilik)->get("{$alamat}?page={$halaman}")->viewData('jobPostings')->pluck('id')
            );

            $this->assertSame($terbaruDulu, $tampil->all(), $alamat);
        }
    }

    public function test_pemilik_menutup_lowongan_sehingga_tidak_tampil_dan_tidak_bisa_dilamar(): void
    {
        $job = $this->buatLowongan(['title' => 'Jaga Toko']);
        $pencari = User::factory()->seeker()->identityVerified()->create();
        Application::create(['job_id' => $job->id, 'seeker_profile_id' => $pencari->seekerProfile()->create()->id]);

        $this->actingAs($job->user)->get(route('job-postings.index'))
            ->assertSee(route('job-postings.close', $job))
            ->assertSee('return confirm(\'Tutup lowongan ini?', false);

        $this->followingRedirects()->patch(route('job-postings.close', $job))
            ->assertSee('Lowongan ditutup.')
            ->assertSee('Ditutup')
            ->assertDontSee(route('job-postings.close', $job));

        $this->assertSame(JobStatus::Closed, $job->fresh()->status);

        // Pelamar yang sudah masuk tetap bisa diputuskan.
        $lamaran = Application::sole();
        $this->patch(route('applicants.update', [$job, $lamaran]), ['status' => 'accepted'])->assertSessionHasNoErrors();
        $this->assertSame('accepted', $lamaran->fresh()->status->value);

        $this->actingAs(User::factory()->seeker()->identityVerified()->create());
        $this->get(route('job-postings.public.index'))->assertDontSee('Jaga Toko');
        $this->post(route('applications.store', $job))->assertForbidden();
    }

    public function test_hanya_pemilik_yang_bisa_menutup_lowongan(): void
    {
        $job = $this->buatLowongan();

        $this->patch(route('job-postings.close', $job))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->employer()->identityVerified()->create())
            ->patch(route('job-postings.close', $job))->assertForbidden();

        $this->assertSame(JobStatus::Active, $job->fresh()->status);
    }

    public function test_lowongan_yang_diturunkan_admin_tidak_bisa_ditutup(): void
    {
        $job = $this->buatLowongan(['status' => 'unpublished']);

        $this->actingAs($job->user)->get(route('job-postings.index'))->assertDontSee(route('job-postings.close', $job));
        $this->followingRedirects()->from(route('job-postings.index'))->patch(route('job-postings.close', $job))
            ->assertSee('Hanya lowongan aktif yang dapat ditutup.');

        $this->assertSame(JobStatus::Unpublished, $job->fresh()->status);
    }
}
