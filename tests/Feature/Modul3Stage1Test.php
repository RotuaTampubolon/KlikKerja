<?php

namespace Tests\Feature;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\ModerationAction;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\RegionType;
use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Enums\WageUnit;
use App\Models\Admin;
use App\Models\Application;
use App\Models\Category;
use App\Models\EmployerProfile;
use App\Models\JobModeration;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Modul3Stage1Test extends TestCase
{
    use RefreshDatabase;

    public function test_modul3_routes_are_registered_with_expected_names_and_middleware(): void
    {
        $this->assertNotNull(Route::getRoutes()->getByName('regions.index'));

        foreach ([
            'job-postings.index',
            'job-postings.create',
            'job-postings.store',
            'job-postings.edit',
            'job-postings.update',
        ] as $routeName) {
            $route = Route::getRoutes()->getByName($routeName);
            $this->assertNotNull($route, "Route {$routeName} should exist.");
            $this->assertContains('auth', $route->gatherMiddleware());
            $this->assertContains('not.blocked', $route->gatherMiddleware());
            $this->assertContains('role:employer', $route->gatherMiddleware());
            $this->assertContains('identity.verified', $route->gatherMiddleware());
        }
    }

    public function test_modul3_enums_have_labels(): void
    {
        $enumClasses = [
            JobType::class,
            JobStatus::class,
            WageUnit::class,
            PaymentMethod::class,
            PaymentTime::class,
            RegionType::class,
            ReportReason::class,
            ReportPriority::class,
            ReportStatus::class,
            ModerationAction::class,
        ];

        foreach ($enumClasses as $enumClass) {
            $cases = $enumClass::cases();
            $this->assertNotEmpty($cases);

            foreach ($cases as $case) {
                $this->assertNotSame('', trim($case->label()));
            }
        }
    }

    public function test_job_postings_public_indexes_exist(): void
    {
        $indexNames = array_column(Schema::getIndexes('job_postings'), 'name');

        $this->assertContains('job_postings_public_listing_index', $indexNames);
        $this->assertContains('job_postings_title_index', $indexNames);
    }

    public function test_job_moderations_enforces_admin_foreign_key_and_casts(): void
    {
        $employer = User::factory()->employer()->identityVerified()->create();
        $category = Category::create(['name' => 'Kebersihan', 'slug' => 'kebersihan']);
        $region = Region::create(['name' => 'Medan', 'slug' => 'medan', 'type' => 'city']);

        $job = JobPosting::create([
            'user_id' => $employer->id,
            'category_id' => $category->id,
            'region_id' => $region->id,
            'title' => 'Bersih Rumah',
            'slug' => 'bersih-rumah',
            'description' => 'Membersihkan rumah.',
            'worker_count' => 1,
            'job_type' => JobType::Harian->value,
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '16:00',
            'wage' => 100000,
            'wage_unit' => WageUnit::PerHari->value,
            'payment_method' => PaymentMethod::Tunai->value,
            'payment_time' => PaymentTime::SetelahPekerjaan->value,
            'location_detail' => 'Medan Baru',
            'is_hidden' => false,
            'status' => JobStatus::Active->value,
        ]);

        $admin = Admin::create([
            'name' => 'Admin Moderasi',
            'email' => 'admin-mod@klikkerja.test',
            'password' => 'rahasia123',
        ]);

        $moderation = JobModeration::create([
            'job_posting_id' => $job->id,
            'admin_id' => $admin->id,
            'action' => ModerationAction::Hidden->value,
            'reason' => 'Konten melanggar aturan.',
            'metadata' => ['source' => 'test'],
        ])->fresh();

        $this->assertSame(ModerationAction::Hidden, $moderation->action);
        $this->assertTrue($moderation->admin->is($admin));
        $this->assertTrue($moderation->jobPosting->is($job));
        $this->assertCount(1, $job->moderations);

        $this->expectException(QueryException::class);

        JobModeration::create([
            'job_posting_id' => $job->id,
            'admin_id' => 999999,
            'action' => ModerationAction::Hidden->value,
            'reason' => 'Admin tidak valid.',
        ]);
    }

    public function test_models_relations_casts_and_public_scope_work(): void
    {
        $employer = User::factory()->employer()->identityVerified()->create();
        $reporter = User::factory()->seeker()->create();
        $category = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner']);
        $region = Region::create(['name' => 'Sumatera Utara', 'slug' => 'sumatera-utara', 'type' => RegionType::Province->value]);

        $this->assertSame(RegionType::Province, $region->fresh()->type);

        $employer->employerProfile()->create([
            'account_type' => 'business',
            'display_name' => 'Warung Maju',
            'region_id' => $region->id,
        ]);

        $this->assertCount(1, $region->employerProfiles);
        $this->assertInstanceOf(EmployerProfile::class, $region->employerProfiles->first());

        $visibleJob = JobPosting::create([
            'user_id' => $employer->id,
            'category_id' => $category->id,
            'region_id' => $region->id,
            'title' => 'Jaga Warung',
            'slug' => 'jaga-warung',
            'description' => 'Menjaga warung harian.',
            'worker_count' => 2,
            'job_type' => JobType::Harian->value,
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'wage' => 120000,
            'wage_unit' => WageUnit::PerHari->value,
            'payment_method' => PaymentMethod::Tunai->value,
            'payment_time' => PaymentTime::Harian->value,
            'location_detail' => 'Medan Kota',
            'is_hidden' => false,
            'status' => JobStatus::Active->value,
        ])->fresh();

        JobPosting::create([
            'user_id' => $employer->id,
            'category_id' => $category->id,
            'region_id' => $region->id,
            'title' => 'Lowongan Tersembunyi',
            'slug' => 'lowongan-tersembunyi',
            'description' => 'Tidak boleh tampil.',
            'worker_count' => 1,
            'job_type' => JobType::Harian->value,
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'wage' => 100000,
            'wage_unit' => WageUnit::PerHari->value,
            'payment_method' => PaymentMethod::Tunai->value,
            'payment_time' => PaymentTime::Harian->value,
            'location_detail' => 'Medan Kota',
            'is_hidden' => true,
            'status' => JobStatus::Active->value,
        ]);

        $this->assertFalse($visibleJob->is_hidden);
        $this->assertSame(2, $visibleJob->worker_count);
        $this->assertSame('120000.00', $visibleJob->wage);
        $this->assertSame([$visibleJob->id], JobPosting::publiclyVisible()->pluck('id')->all());

        $report = $visibleJob->reports()->create([
            'user_id' => $reporter->id,
            'reason' => ReportReason::ChildLabor->value,
            'description' => 'Indikasi pekerja anak.',
            'priority' => ReportPriority::High->value,
            'status' => ReportStatus::Pending->value,
        ])->fresh();

        $this->assertSame(ReportReason::ChildLabor, $report->reason);
        $this->assertSame(ReportPriority::High, $report->priority);
        $this->assertSame(ReportStatus::Pending, $report->status);
        $this->assertCount(1, $visibleJob->reports);

        // Pastikan relasi applications tersedia dan mengacu pada foreign key job_id
        // apabila model Application milik Anggota 4 sudah ter-merge.
        $this->assertTrue(method_exists(JobPosting::class, 'applications'));

        if (class_exists(Application::class)) {
            $this->assertSame('job_id', $visibleJob->applications()->getForeignKeyName());
        }

        if (! Schema::hasTable('applications')) {
            Schema::create('applications', function ($table) {
                $table->id();
                $table->unsignedBigInteger('job_id');
                $table->unsignedBigInteger('seeker_profile_id');
                $table->string('status', 30)->default('sent');
                $table->timestamps();
            });
        }

        DB::table('applications')->insert([
            'job_id' => $visibleJob->id,
            'seeker_profile_id' => $reporter->seekerProfile()->create()->id,
            'status' => 'sent',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame(1, DB::table('applications')->where('job_id', $visibleJob->id)->count());
    }
}
