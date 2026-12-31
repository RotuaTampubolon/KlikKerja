<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminTaskType;
use App\Enums\JobStatus;
use App\Enums\ModerationAction;
use App\Enums\NotificationType;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\JobModeration;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\Report;
use App\Services\AdminTaskQueue;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class JobModerationController extends Controller
{
    // GET /admin/lowongan: semua lowongan, termasuk yang disembunyikan.
    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $filter = $request->query('tampilan');

        $jobPostings = JobPosting::query()
            ->with(['user', 'category', Region::DENGAN_INDUK])
            ->withCount(['applications', 'reports as open_reports_count' => fn ($query) => $query->open()])
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->when($filter === 'tampil', fn ($query) => $query->publiclyVisible())
            ->when($filter === 'tersembunyi', fn ($query) => $query->where('is_hidden', true))
            ->when($filter === 'dilaporkan', fn ($query) => $query->whereHas('reports', fn ($r) => $r->open()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.lowongan.index', compact('jobPostings', 'q', 'filter'));
    }

    // GET /admin/lowongan/{jobPosting}: detail, laporan, dan riwayat moderasi.
    public function show(JobPosting $jobPosting): View
    {
        $jobPosting->load([
            'user',
            'category',
            'region',
            'reports' => fn ($query) => $query->with('user')->latest(),
            'moderations' => fn ($query) => $query->with('admin')->latest('id'),
        ]);

        return view('admin.lowongan.show', ['job' => $jobPosting]);
    }

    public function reports(Request $request): View
    {
        $reports = Report::query()
            ->with(['user', 'reportable'])
            // Yang belum selesai di atas, dan di antaranya yang mendesak lebih dulu.
            ->orderByRaw('case when status in (?, ?) then 0 else 1 end', [ReportStatus::Pending->value, ReportStatus::UnderReview->value])
            ->orderByRaw('case when priority = ? then 0 else 1 end', [ReportPriority::High->value])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.laporan.index', compact('reports'));
    }

    public function report(Report $report): View
    {
        $report->load(['user', 'reportable']);

        // Alasan penutupan hanya tercatat di audit log.
        $penutupan = AuditLog::with('actor')->whereMorphedTo('subject', $report)->where('action', 'report.closed')->latest('id')->first();

        return view('admin.laporan.show', compact('report', 'penutupan'));
    }

    public function closeReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $report, $validated) {
            $report->update([
                'status' => ReportStatus::Closed->value,
                'handled_at' => now(),
            ]);

            // Tabel reports tidak punya kolom alasan, jadi alasan disimpan di audit log dan antrean Admin.
            $admin = $request->user('admin');
            AdminTaskQueue::complete(AdminTaskType::Report, 'report', $report->id, $admin, 'ditutup: '.$validated['reason']);
            AuditLogger::log($admin, 'report.closed', $report, ['reason' => $validated['reason']]);
        });

        return back()->with('success', 'Laporan ditutup.');
    }

    public function hide(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        return $this->moderate(
            $request,
            $jobPosting,
            ModerationAction::Hidden,
            fn () => $jobPosting->update(['is_hidden' => true])
        );
    }

    public function restore(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        if ($jobPosting->status === JobStatus::Unpublished) {
            return back()
                ->withErrors([
                    'moderation' => 'Lowongan yang publikasinya telah dihapus tidak dapat dipulihkan melalui tindakan ini.',
                ]);
        }

        return $this->moderate(
            $request,
            $jobPosting,
            ModerationAction::Restored,
            fn () => $jobPosting->update(['is_hidden' => false])
        );
    }

    public function unpublish(Request $request, JobPosting $jobPosting): RedirectResponse
    {
        return $this->moderate(
            $request,
            $jobPosting,
            ModerationAction::Unpublished,
            fn () => $jobPosting->update(['is_hidden' => true, 'status' => JobStatus::Unpublished->value])
        );
    }

    public function history(): View
    {
        $moderations = JobModeration::query()
            ->with(['admin', 'jobPosting'])
            ->latest()
            ->paginate(20);

        return view('admin.moderasi.index', compact('moderations'));
    }

    private function moderate(
        Request $request,
        JobPosting $jobPosting,
        ModerationAction $action,
        callable $change
    ): RedirectResponse {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        DB::transaction(function () use ($jobPosting, $action, $validated, $change) {
            $change();

            JobModeration::create([
                'job_posting_id' => $jobPosting->id,
                'admin_id' => auth('admin')->id(),
                'action' => $action->value,
                'reason' => $validated['reason'],
                'metadata' => null,
            ]);

            AuditLogger::log(auth('admin')->user(), 'job_posting.'.$action->value, $jobPosting, [
                'reason' => $validated['reason'],
            ]);
        });

        // Di luar transaksi: notifikasi yang gagal tidak boleh membatalkan keputusan Admin.
        try {
            NotificationService::send(
                $jobPosting->user,
                NotificationType::ModerationAction,
                "Lowongan \"{$jobPosting->title}\": {$action->label()}. Alasan: {$validated['reason']}",
                'job_posting',
                $jobPosting->id,
            );
        } catch (Throwable $e) {
            report($e);
        }

        // Menurunkan lowongan tidak menutup laporannya: Admin tetap menulis alasan penutupan sendiri.
        $terbuka = $action === ModerationAction::Restored ? 0 : $jobPosting->reports()
            ->whereIn('status', [ReportStatus::Pending->value, ReportStatus::UnderReview->value])
            ->count();

        return back()->with('success', 'Tindakan moderasi berhasil disimpan.'
            .($terbuka > 0 ? " Jangan lupa tutup laporannya, masih ada {$terbuka} yang terbuka." : ''));
    }
}
