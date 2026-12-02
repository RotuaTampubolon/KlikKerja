<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupportTicketRequest;
use App\Models\SupportTicket;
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

        return view('bantuan.index', compact('tickets'));
    }

    // POST /bantuan/tiket
    public function store(StoreSupportTicketRequest $request): RedirectResponse
    {
        SupportTicket::create([
            'user_id' => $request->user()->id,
            ...$request->validated(),
            // status tidak diisi: default database = 'open'
        ]);

        // TODO setelah AdminTaskQueue (Anggota 2) tersedia:
        // ubah baris di atas menjadi $ticket = SupportTicket::create([...]);
        // lalu panggil AdminTaskQueue::push('support_ticket', 'support_ticket', $ticket->id);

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