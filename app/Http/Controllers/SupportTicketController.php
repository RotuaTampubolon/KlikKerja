<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportTicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = SupportTicket::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('support-tickets.index', compact('tickets'));
    }

    public function show(Request $request, SupportTicket $supportTicket): View
    {
        abort_unless(
            $supportTicket->user_id === $request->user()->id,
            403
        );

        return view('support-tickets.show', compact('supportTicket'));
    }
}