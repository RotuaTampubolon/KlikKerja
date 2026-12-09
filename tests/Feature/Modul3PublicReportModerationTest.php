<?php

namespace Tests\Feature;

use App\Enums\JobStatus;
use App\Enums\JobType;
use App\Enums\ModerationAction;
use App\Enums\PaymentMethod;
use App\Enums\PaymentTime;
use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Enums\SanctionType;
use App\Enums\WageUnit;
use App\Models\Admin;
use App\Models\Category;
use App\Models\JobModeration;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class Modul3PublicReportModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_filters_hide_hidden_jobs_and_show_detail(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $visible = $this->createJob($employer, $category, $region, 'Lowongan Kebersihan', 'visible-lowongan');
        $this->createJob($employer, $category, $region, 'Lowongan Tersembunyi', 'hidden-lowongan', true);
        $inactive = $this->createJob($employer, $category, $region, 'Lowongan Kebersihan Nonaktif', 'inactive-lowongan');
        $inactive->update(['status' => JobStatus::Closed->value]);
        $employer->employerProfile()->create([
            'account_type' => 'business',
            'display_name' => 'Pemberi Kerja Privat',
            'additional_info' => 'Alamat rahasia profil pemberi kerja',
        ]);
        DB::table('users')
            ->where('id', $employer->id)
            ->update(['whatsapp_number' => '081234567890']);

        $this->get(route('job-postings.public.index', [
            'q' => 'Kebersihan',
            'category' => $category->id,
            'region' => $region->id,
            'job_type' => JobType::Harian->value,
        ]))
            ->assertOk()
            ->assertSee('Lowongan Kebersihan')
            ->assertDontSee('Lowongan Tersembunyi')
            ->assertDontSee('Lowongan Kebersihan Nonaktif')
            ->assertDontSee('Alamat rahasia')
            ->assertDontSee('081234567890');

        $this->get(route('job-postings.public.show', $visible))
            ->assertOk()
            ->assertSee('Lowongan Kebersihan')
            ->assertDontSee('Alamat rahasia pemilik')
            ->assertDontSee('081234567890');

        $hidden = JobPosting::where('slug', 'hidden-lowongan')->firstOrFail();
        $this->get(route('job-postings.public.show', $hidden))->assertNotFound();
        $this->get(route('job-postings.public.show', $inactive))->assertNotFound();
    }

    public function test_preview_route_validates_and_renders_job_preview(): void
    {
        $employer = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        $this->actingAs($employer)
            ->post(route('job-postings.preview'), $this->validData($category, $region))
            ->assertOk()
            ->assertViewIs('job-postings.preview')
            ->assertSee('Petugas Kebersihan Kantor');
    }

    public function test_admin_moderation_history_displays_entries_with_pagination_and_indonesian_dates(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Riwayat', 'lowongan-riwayat');
        $admin = Admin::create([
            'name' => 'Admin Riwayat',
            'email' => 'admin-riwayat@example.test',
            'password' => 'password',
        ]);
        $latestTime = now('Asia/Jakarta')->setDate(2026, 12, 6)->setTime(12, 18);

        for ($index = 1; $index <= 21; $index++) {
            $timestamp = $latestTime->copy()->subMinutes($index - 1);
            $moderation = JobModeration::create([
                'job_posting_id' => $job->id,
                'admin_id' => $admin->id,
                'action' => ModerationAction::Hidden,
                'reason' => "Alasan moderasi {$index}",
            ]);
            DB::table('job_moderations')
                ->where('id', $moderation->id)
                ->update(['created_at' => $timestamp, 'updated_at' => $timestamp]);
        }

        $this->actingAs($admin, 'admin')
            ->get(route('admin.moderations.index'))
            ->assertOk()
            ->assertViewIs('admin.moderasi.index')
            ->assertSee('Lowongan Riwayat')
            ->assertSee('Admin Riwayat')
            ->assertSee('Alasan moderasi 1')
            ->assertSee(ModerationAction::Hidden->label())
            ->assertSee('06 Desember 2026, 12.18 WIB')
            ->assertSee('rel="next"', false)
            ->assertViewHas('moderations', fn ($moderations) => $moderations->total() === 21 && $moderations->hasPages());
    }

    public function test_admin_moderation_history_displays_an_informative_empty_state(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Tanpa Riwayat',
            'email' => 'admin-empty-moderations@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.moderations.index'))
            ->assertOk()
            ->assertSee('Belum ada riwayat moderasi')
            ->assertSee('Tindakan moderasi pada lowongan akan tercatat dan ditampilkan di sini.');
    }

    public function test_admin_moderation_history_handles_missing_job_and_admin_relations(): void
    {
        $moderation = new JobModeration([
            'action' => ModerationAction::Hidden,
            'reason' => 'Lowongan melanggar ketentuan.',
        ]);
        $moderation->created_at = now('Asia/Jakarta');
        $moderation->setRelation('jobPosting', null);
        $moderation->setRelation('admin', null);
        $moderations = new LengthAwarePaginator(collect([$moderation]), 1, 20);

        $html = view('admin.moderasi.index', compact('moderations'))->render();

        $this->assertStringContainsString('Lowongan tidak tersedia', $html);
        $this->assertStringContainsString('Admin tidak tersedia', $html);
        $this->assertStringContainsString('Lowongan melanggar ketentuan.', $html);
    }

    public function test_admin_report_list_displays_report_details_and_keeps_pagination(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Daftar', 'lowongan-daftar');

        for ($index = 1; $index <= 20; $index++) {
            $reporter = User::factory()->seeker()->create();
            $olderReport = $this->createReport($job, $reporter);
            $olderReport->created_at = now()->subMinutes($index);
            $olderReport->save();
        }

        $reporter = User::factory()->seeker()->create(['name' => 'Pelapor Daftar']);
        $report = $this->createReport($job, $reporter);
        $admin = Admin::create([
            'name' => 'Admin Daftar',
            'email' => 'admin-daftar@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertViewIs('admin.laporan.index')
            ->assertSee('Pelapor Daftar')
            ->assertSee('Penipuan')
            ->assertSee('Normal')
            ->assertSee('Menunggu')
            ->assertSee($report->created_at->format('d/m/Y H:i'))
            ->assertSee('Lowongan Daftar')
            ->assertSee(route('admin.reports.show', $report), false)
            ->assertSee('rel="next"', false)
            ->assertViewHas('reports', fn ($reports) => $reports->total() === 21 && $reports->hasPages());

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('reports', fn ($reports) => $reports->currentPage() === 2);
    }

    public function test_admin_report_list_shows_informative_empty_state(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Tanpa Laporan',
            'email' => 'admin-empty-reports@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Belum ada laporan')
            ->assertSee('Laporan lowongan dari pengguna akan muncul di sini untuk ditinjau oleh admin.');
    }

    public function test_admin_report_detail_displays_job_without_private_contact_or_address(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Detail', 'lowongan-detail-view');
        $reporter = User::factory()->seeker()->create(['name' => 'Pelapor Detail']);
        $report = $this->createReport($job, $reporter);
        $admin = Admin::create([
            'name' => 'Admin Detail',
            'email' => 'admin-detail-report@example.test',
            'password' => 'password',
        ]);
        DB::table('users')
            ->where('id', $employer->id)
            ->update(['whatsapp_number' => '081234567890']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertViewIs('admin.laporan.show')
            ->assertSee('Pelapor Detail')
            ->assertSee('ID pengguna #'.$reporter->id)
            ->assertSee('Penipuan')
            ->assertSee('Keterangan dari pelapor')
            ->assertSee('Keterangan laporan uji.')
            ->assertSee('Normal')
            ->assertSee('Menunggu')
            ->assertSee($report->created_at->format('d/m/Y H:i'))
            ->assertSee('Lowongan Detail')
            ->assertSee('Membersihkan area kantor.')
            ->assertSee($category->name)
            ->assertSee($region->name)
            ->assertDontSee('Alamat rahasia pemilik')
            ->assertDontSee('081234567890')
            ->assertSee(route('admin.reports.close', $report), false)
            ->assertSee('name="_token"', false)
            ->assertSee('minlength="3"', false)
            ->assertSee('Alasan penutupan belum dapat disimpan', false)
            ->assertDontSee('type="hidden" name="reason"', false);
    }

    public function test_moderation_buttons_follow_job_visibility_and_status(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $admin = Admin::create([
            'name' => 'Admin Status Lowongan',
            'email' => 'admin-job-status@example.test',
            'password' => 'password',
        ]);
        $reporter = User::factory()->seeker()->create();
        $visible = $this->createJob($employer, $category, $region, 'Lowongan Terlihat', 'lowongan-terlihat-buttons');
        $hidden = $this->createJob($employer, $category, $region, 'Lowongan Tersembunyi', 'lowongan-tersembunyi-buttons', true);
        $unpublished = $this->createJob($employer, $category, $region, 'Lowongan Unpublished', 'lowongan-unpublished-buttons', true);
        $unpublished->update(['status' => JobStatus::Unpublished->value]);
        $visibleReport = $this->createReport($visible, $reporter);
        $hiddenReport = $this->createReport($hidden, User::factory()->seeker()->create());
        $unpublishedReport = $this->createReport($unpublished, User::factory()->seeker()->create());

        $visibleResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.show', $visibleReport))
            ->assertOk()
            ->assertSee('Sembunyikan')
            ->assertSee('Hapus Publikasi')
            ->assertDontSee('Pulihkan');

        $hiddenResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.show', $hiddenReport))
            ->assertOk()
            ->assertDontSee('Sembunyikan')
            ->assertSee('Pulihkan')
            ->assertSee('Hapus Publikasi');

        $unpublishedResponse = $this->actingAs($admin, 'admin')
            ->get(route('admin.reports.show', $unpublishedReport))
            ->assertOk()
            ->assertDontSee('Sembunyikan')
            ->assertDontSee('Pulihkan')
            ->assertDontSee('Hapus Publikasi');
    }

    public function test_close_report_form_is_hidden_for_closed_and_dismissed_reports(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Laporan Selesai', 'lowongan-laporan-selesai');
        $admin = Admin::create([
            'name' => 'Admin Status Laporan',
            'email' => 'admin-report-status@example.test',
            'password' => 'password',
        ]);
        $closedReport = $this->createReport($job, User::factory()->seeker()->create(), ReportStatus::Closed);
        $dismissedReport = $this->createReport($job, User::factory()->seeker()->create(), ReportStatus::Dismissed);

        foreach ([$closedReport, $dismissedReport] as $report) {
            $this->actingAs($admin, 'admin')
                ->get(route('admin.reports.show', $report))
                ->assertOk()
                ->assertDontSee('action="'.route('admin.reports.close', $report).'"', false);
        }
    }

    public function test_user_can_report_job_and_duplicate_is_rejected(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Dilaporkan', 'lowongan-dilaporkan');
        $reporter = User::factory()->seeker()->create();
        $spoofedUser = User::factory()->seeker()->create();

        $payload = [
            'job_id' => $job->id,
            'reason' => ReportReason::ChildLabor->value,
            'description' => 'Berpotensi melibatkan pekerja anak.',
            'user_id' => $spoofedUser->id,
        ];

        $this->actingAs($reporter)->post(route('reports.store'), $payload)
            ->assertRedirect();

        $report = Report::firstOrFail();
        $this->assertSame($reporter->id, $report->user_id);
        $this->assertSame($job->id, $report->reportable_id);
        $this->assertSame(ReportReason::ChildLabor, $report->reason);
        $this->assertSame('high', $report->priority->value);
        $this->assertSame(ReportStatus::Pending, $report->status);

        $this->actingAs($reporter)->post(route('reports.store'), $payload)
            ->assertSessionHasErrors([
                'laporan' => 'Anda sudah pernah melaporkan lowongan ini.',
            ]);

        $this->assertDatabaseCount('reports', 1);
    }

    public function test_guest_cannot_submit_report(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Publik', 'lowongan-publik');

        $this->post(route('reports.store'), [
            'job_id' => $job->id,
            'reason' => ReportReason::Fraud->value,
        ])->assertRedirectToRoute('login');

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_blocked_user_cannot_submit_report(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Dilaporkan', 'lowongan-diblokir');
        $reporter = User::factory()->seeker()->create();
        $reporter->sanctions()->create(['type' => SanctionType::Ban]);

        $this->actingAs($reporter)
            ->post(route('reports.store'), [
                'job_id' => $job->id,
                'reason' => ReportReason::Fraud->value,
            ])
            ->assertRedirectToRoute('login');

        $this->assertGuest();
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_report_input_validation_returns_clear_errors(): void
    {
        $reporter = User::factory()->seeker()->create();

        $this->actingAs($reporter)
            ->post(route('reports.store'), [
                'job_id' => 999999,
                'reason' => 'invalid_reason',
                'description' => str_repeat('x', 2001),
            ])
            ->assertSessionHasErrors([
                'job_id' => 'Lowongan yang dilaporkan tidak ditemukan.',
                'reason' => 'Alasan laporan tidak valid.',
                'description' => 'Keterangan laporan tidak boleh lebih dari 2000 karakter.',
            ]);

        $this->assertDatabaseCount('reports', 0);
    }

    public function test_hidden_and_inactive_jobs_can_still_be_reported(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $hidden = $this->createJob(
            $employer,
            $category,
            $region,
            'Lowongan Tersembunyi untuk Laporan',
            'hidden-report-target',
            true
        );
        $inactive = $this->createJob(
            $employer,
            $category,
            $region,
            'Lowongan Nonaktif untuk Laporan',
            'inactive-report-target'
        );
        $inactive->update(['status' => JobStatus::Closed->value]);
        $reporter = User::factory()->seeker()->create();

        foreach ([$hidden, $inactive] as $job) {
            $this->actingAs($reporter)
                ->post(route('reports.store'), [
                    'job_id' => $job->id,
                    'reason' => ReportReason::Other->value,
                ])
                ->assertSessionHas('success', 'Laporan berhasil dikirim.');

            $this->assertDatabaseHas('reports', [
                'user_id' => $reporter->id,
                'reportable_type' => $job->getMorphClass(),
                'reportable_id' => $job->id,
                'priority' => 'normal',
                'status' => 'pending',
            ]);
        }

        $this->assertDatabaseCount('reports', 2);
    }

    public function test_admin_can_moderate_job_and_history_is_recorded(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Dimoderasi', 'lowongan-dimoderasi');
        $admin = Admin::create([
            'name' => 'Admin Modul 3',
            'email' => 'modul3-admin@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.job-postings.hide', $job), ['reason' => 'Konten melanggar ketentuan.'])
            ->assertRedirect();

        $this->assertTrue($job->fresh()->is_hidden);
        $moderation = JobModeration::firstOrFail();
        $this->assertSame(ModerationAction::Hidden, $moderation->action);
        $this->assertSame($admin->id, $moderation->admin_id);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.job-postings.restore', $job), ['reason' => 'Telah ditinjau dan dipulihkan.'])
            ->assertRedirect();

        $this->assertFalse($job->fresh()->is_hidden);
        $this->assertSame(JobStatus::Active, $job->fresh()->status);
    }

    public function test_restore_does_not_republish_unpublished_job(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Dihapus', 'lowongan-dihapus', true);
        $job->update(['status' => JobStatus::Unpublished->value]);
        $admin = Admin::create([
            'name' => 'Admin Restore Uji',
            'email' => 'admin-restore@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.job-postings.restore', $job), ['reason' => 'Uji pemulihan lowongan.'])
            ->assertSessionHasErrors([
                'moderation' => 'Lowongan yang publikasinya telah dihapus tidak dapat dipulihkan melalui tindakan ini.',
            ]);

        $this->assertSame(JobStatus::Unpublished, $job->fresh()->status);
        $this->assertTrue($job->fresh()->is_hidden);
        $this->assertDatabaseCount('job_moderations', 0);
    }

    public function test_restoring_hidden_closed_job_keeps_it_closed(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Ditutup', 'lowongan-ditutup', true);
        $job->update(['status' => JobStatus::Closed->value]);
        $admin = Admin::create([
            'name' => 'Admin Closed Restore',
            'email' => 'admin-closed-restore@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.job-postings.restore', $job), ['reason' => 'Lowongan ditampilkan, tetapi tetap ditutup.'])
            ->assertRedirect();

        $this->assertSame(JobStatus::Closed, $job->fresh()->status);
        $this->assertFalse($job->fresh()->is_hidden);
        $this->assertSame(ModerationAction::Restored, JobModeration::firstOrFail()->action);
    }

    public function test_all_job_moderation_routes_require_admin_authentication_and_role(): void
    {
        foreach ([
            'admin.reports.index',
            'admin.reports.show',
            'admin.reports.close',
            'admin.job-postings.hide',
            'admin.job-postings.restore',
            'admin.job-postings.unpublish',
            'admin.moderations.index',
        ] as $routeName) {
            $route = Route::getRoutes()->getByName($routeName);

            $this->assertNotNull($route, "Route {$routeName} should exist.");
            $this->assertContains('auth:admin', $route->gatherMiddleware());
            $this->assertContains('role:admin', $route->gatherMiddleware());
        }
    }

    public function test_closing_report_updates_status_and_handled_at_without_overwriting_report_details(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Dilaporkan', 'lowongan-ditutup-report');
        $reporter = User::factory()->seeker()->create();
        $report = $job->reports()->create([
            'user_id' => $reporter->id,
            'reason' => ReportReason::Fraud->value,
            'description' => 'Keterangan dari pelapor.',
        ]);
        $admin = Admin::create([
            'name' => 'Admin Penutup Laporan',
            'email' => 'admin-close-report@example.test',
            'password' => 'password',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.reports.close', $report), [
                'reason' => 'Sudah selesai ditinjau.',
            ])
            ->assertRedirect();

        $this->assertSame(ReportStatus::Closed, $report->fresh()->status);
        $this->assertNotNull($report->fresh()->handled_at);
        $this->assertSame('Keterangan dari pelapor.', $report->fresh()->description);
    }

    public function test_guest_cannot_perform_job_moderation(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Aman', 'lowongan-aman-guest');

        $this->post(route('admin.job-postings.hide', $job), ['reason' => 'Percobaan tanpa login.'])
            ->assertRedirectToRoute('admin.login');

        $this->assertDatabaseCount('job_moderations', 0);
    }

    public function test_job_change_rolls_back_when_moderation_history_cannot_be_created(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Rollback', 'lowongan-rollback');
        $admin = Admin::create([
            'name' => 'Admin Rollback',
            'email' => 'admin-rollback@example.test',
            'password' => 'password',
        ]);
        JobModeration::creating(static function (JobModeration $moderation): void {
            throw new RuntimeException('Simulated moderation history failure.');
        });

        $this->actingAs($admin, 'admin')
            ->post(route('admin.job-postings.hide', $job), ['reason' => 'Uji transaksi.'])
            ->assertInternalServerError();

        $this->assertFalse($job->fresh()->is_hidden);
        $this->assertDatabaseCount('job_moderations', 0);
    }

    public function test_regular_user_cannot_moderate_job(): void
    {
        [$employer, $category, $region] = $this->createBase();
        $job = $this->createJob($employer, $category, $region, 'Lowongan Aman', 'lowongan-aman');
        $user = User::factory()->seeker()->create();

        $this->actingAs($user)
            ->post(route('admin.job-postings.hide', $job), ['reason' => 'Percobaan penyalahgunaan.'])
            ->assertRedirectToRoute('admin.login');

        $this->assertDatabaseCount('job_moderations', 0);
    }

    private function createReport(
        JobPosting $job,
        User $reporter,
        ReportStatus $status = ReportStatus::Pending
    ): Report {
        return $job->reports()->create([
            'user_id' => $reporter->id,
            'reason' => ReportReason::Fraud->value,
            'description' => 'Keterangan laporan uji.',
            'priority' => ReportPriority::Normal->value,
            'status' => $status->value,
        ]);
    }

    private function createBase(): array
    {
        $employer = User::factory()->employer()->identityVerified()->create();
        [$category, $region] = $this->createCategoryAndRegion();

        return [$employer, $category, $region];
    }

    private function createCategoryAndRegion(): array
    {
        $category = Category::create([
            'name' => 'Kebersihan',
            'slug' => 'kebersihan-'.uniqid(),
        ]);

        $region = Region::create([
            'name' => 'Medan',
            'slug' => 'medan-'.uniqid(),
            'type' => 'city',
        ]);

        return [$category, $region];
    }

    private function createJob(
        User $employer,
        Category $category,
        Region $region,
        string $title,
        string $slug,
        bool $hidden = false
    ): JobPosting {
        return JobPosting::create([
            ...$this->validData($category, $region),
            'title' => $title,
            'slug' => $slug,
            'user_id' => $employer->id,
            'is_hidden' => $hidden,
            'status' => JobStatus::Active->value,
            'location_detail' => 'Alamat rahasia pemilik',
        ]);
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
            'job_type' => JobType::Harian->value,
            'work_date' => now()->addDay()->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'wage' => 100000,
            'wage_unit' => WageUnit::PerHari->value,
            'payment_method' => PaymentMethod::Tunai->value,
            'payment_time' => PaymentTime::SetelahPekerjaan->value,
            'location_detail' => 'Alamat rahasia pemilik',
        ];
    }
}
