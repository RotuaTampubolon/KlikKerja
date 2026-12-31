<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminTaskType;
use App\Enums\NotificationType;
use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSupportTicketRequest;
use App\Models\Admin;
use App\Models\SupportTicket;
use App\Services\AdminTaskQueue;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class AdminTicketController extends Controller
{
    public function index(Request $request): View
    {
        $status = is_string($request->query('status')) ? SupportTicketStatus::tryFrom($request->query('status')) : null;

        $tickets = SupportTicket::with(['user', 'assignedAdmin'])
            ->when($status, fn ($q) => $q->where('status', $status->value))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.tiket.index', [
            'tickets' => $tickets,
            'statuses' => SupportTicketStatus::cases(),
        ]);
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load(['user', 'assignedAdmin']);

        return view('admin.tiket.show', [
            'ticket' => $ticket,
            'admins' => Admin::orderBy('name')->get(),
            'statuses' => SupportTicketStatus::cases(),
        ]);
    }

    public function update(UpdateSupportTicketRequest $request, SupportTicket $ticket): RedirectResponse
    {
        $statusLama = $ticket->status;
        $penugasLama = $ticket->assigned_to;
        $balasanLama = $ticket->admin_reply;

        $ticket->update($request->validated());
        $balasanBerubah = $ticket->admin_reply !== $balasanLama;

        AuditLogger::log($request->user('admin'), 'ticket.updated', $ticket, [
            'status_dari' => $statusLama->value,
            'status_ke' => $ticket->status->value,
            'ditugaskan_dari' => $penugasLama,
            'ditugaskan_ke' => $ticket->assigned_to,
            'balasan_berubah' => $balasanBerubah,
        ]);

        if ($ticket->status === SupportTicketStatus::Resolved) {
            AdminTaskQueue::complete(AdminTaskType::Ticket, 'support_ticket', $ticket->id, $request->user('admin'), 'tiket selesai');
        }

        if ($balasanBerubah || $ticket->status !== $statusLama) {
            // Notifikasi yang gagal tidak boleh membatalkan perubahan tiket.
            try {
                NotificationService::send(
                    $ticket->user,
                    NotificationType::TicketUpdated,
                    $balasanBerubah
                        ? "Tiket bantuan \"{$ticket->subject}\" sudah dibalas Admin. Status: {$ticket->status->label()}."
                        : "Tiket bantuan \"{$ticket->subject}\" sekarang berstatus {$ticket->status->label()}.",
                    'support_ticket',
                    $ticket->id,
                );
            } catch (Throwable $e) {
                report($e);
            }
        }

        return back()->with('status', 'Tiket diperbarui.');
    }
}
