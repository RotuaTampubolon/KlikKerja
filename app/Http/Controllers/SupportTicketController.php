<?php

namespace App\Http\Controllers;

use App\Enums\AdminTaskType;
use App\Enums\ContentType;
use App\Http\Requests\StoreSupportTicketRequest;
use App\Models\Content;
use App\Models\SupportTicket;
use App\Services\AdminTaskQueue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    // GET /bantuan: boleh dibuka tamu; tiket milik sendiri hanya tampil untuk yang login.
    public function index(Request $request): View
    {
        $tickets = $request->user()
            ? SupportTicket::where('user_id', $request->user()->id)->latest()->get()
            : collect();

        // Konten yang diterbitkan Admin, dikelompokkan menurut jenis: 'faq' dan 'help_page'.
        $contents = Content::active()
            ->whereIn('type', [ContentType::Faq->value, ContentType::HelpPage->value])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->groupBy(fn (Content $content) => $content->type->value);

        return view('bantuan.index', compact('tickets', 'contents'));
    }

    // POST /bantuan/tiket
    public function store(StoreSupportTicketRequest $request): RedirectResponse
    {
        $ticket = SupportTicket::create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
            // status tidak diisi: default database = 'open'
        ]);

        // Tiket masuk ke antrean Admin lewat service Anggota 2.
        AdminTaskQueue::push(AdminTaskType::Ticket, 'support_ticket', $ticket->id);

        return redirect()->route('help.index')
            ->with('status', 'Tiket terkirim. Admin akan menindaklanjuti.');
    }

    // GET /bantuan/tiket/{ticket}
    public function show(SupportTicket $ticket): View
    {
        Gate::authorize('view', $ticket);

        return view('bantuan.tiket', compact('ticket'));
    }
}