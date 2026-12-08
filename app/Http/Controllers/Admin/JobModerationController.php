<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JobStatus;
use App\Enums\ModerationAction;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\JobModeration;
use App\Models\JobPosting;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JobModerationController extends Controller
{
    public function reports(Request $request): View
    {
        $reports = Report::query()
            ->with(['user', 'reportable'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.laporan.index', compact('reports'));
    }

    public function report(Report $report): View
    {
        $report->load(['user', 'reportable']);

        return view('admin.laporan.show', compact('report'));
    }

    public function closeReport(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        DB::transaction(function () use ($report) {
            $report->update([
                'status' => ReportStatus::Closed->value,
                'handled_at' => now(),
            ]);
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
        });

        return back()->with('success', 'Tindakan moderasi berhasil disimpan.');
    }
}
