<?php

namespace App\Http\Controllers;

use App\Enums\ContentType;
use App\Http\Requests\StoreSupportTicketRequest;
use App\Models\Content;
use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    // GET /bantuan: FAQ dan halaman bantuan dari Admin, plus form dan tiket milik sendiri.
    public function index(Request $request): View
    {
        // ASUMSI: case ContentType::Faq dan ContentType::HelpPage, kolom is_active.
        $contents = Content::whereIn('type', [ContentType::Faq, ContentType::HelpPage])
            ->where('is_active', true)
            ->get();

        $tickets = $request->user()
            ? SupportTicket::where('user_id', $request->user()->id)->latest()->get()
            : collect();

        return view('bantuan.index', compact('contents', 'tickets'));
    }

    // POST /bantuan/tiket
    public function store(StoreSupportTicketRequest $request): RedirectResponse
    {
        $ticket = DB::transaction(function () use ($request) {
            return SupportTicket::create([
                'user_id' => $request->user()->id,
                ...$request->validated(),
                // status tidak diisi: default database = 'open'
            ]);

            // TODO setelah AdminTaskQueue (Anggota 2) tersedia, tempatkan sebelum return:
            // AdminTaskQueue::push('support_ticket', 'support_ticket', $ticket->id);
        });

        return redirect()->route('help.index')->with('status', 'Tiket terkirim. Admin akan menindaklanjuti.');
    }

    public function show(SupportTicket $ticket): View
    {
        Gate::authorize('view', $ticket);

        return view('bantuan.tiket', compact('ticket'));
    }
}