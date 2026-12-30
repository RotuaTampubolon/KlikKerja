<?php

namespace App\Http\Controllers;

use App\Enums\AdminTaskType;
use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Models\JobPosting;
use App\Services\AdminTaskQueue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'job_id' => ['bail', 'required', 'integer', 'exists:job_postings,id'],
            'reason' => ['bail', 'required', Rule::enum(ReportReason::class)],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'job_id.required' => 'Lowongan yang dilaporkan wajib dipilih.',
            'job_id.integer' => 'ID lowongan tidak valid.',
            'job_id.exists' => 'Lowongan yang dilaporkan tidak ditemukan.',
            'reason.required' => 'Alasan laporan wajib dipilih.',
            'reason.enum' => 'Alasan laporan tidak valid.',
            'description.string' => 'Keterangan laporan harus berupa teks.',
            'description.max' => 'Keterangan laporan tidak boleh lebih dari 2000 karakter.',
        ]);

        $job = JobPosting::findOrFail($validated['job_id']);

        if ((int) $job->user_id === (int) $request->user()->id) {
            return back()->withErrors(['laporan' => 'Anda tidak bisa melaporkan lowongan sendiri.']);
        }

        $reason = ReportReason::from($validated['reason']);

        $report = $job->reports()->createOrFirst(
            ['user_id' => $request->user()->id],
            [
                'reason' => $reason->value,
                'description' => $validated['description'] ?? null,
                'priority' => $reason === ReportReason::ChildLabor
                    ? ReportPriority::High->value
                    : ReportPriority::Normal->value,
                'status' => ReportStatus::Pending->value,
            ]
        );

        if (! $report->wasRecentlyCreated) {
            return back()
                ->withErrors(['laporan' => 'Anda sudah pernah melaporkan lowongan ini.'])
                ->withInput();
        }

        AdminTaskQueue::push(AdminTaskType::Report, 'report', $report->id);

        return back()->with('success', 'Laporan berhasil dikirim.');
    }
}
