<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SupportTicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSupportTicketRequest;
use App\Models\Admin;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = SupportTicket::with(['user', 'assignedAdmin'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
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
            'admins' => Admin::orderBy('name')->get(), // ASUMSI: kolom name
            'statuses' => SupportTicketStatus::cases(),
        ]);
    }

    public function update(UpdateSupportTicketRequest $request, SupportTicket $ticket): RedirectResponse
    {
        $ticket->update($request->validated());

        // TODO setelah AuditLogger (Anggota 2) tersedia: catat perubahan status dan penugasan.

        return back()->with('status', 'Tiket diperbarui.');
    }
}