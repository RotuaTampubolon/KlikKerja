<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        // Setelah daftar diambil, supaya kunjungan ini masih bisa menandai mana yang baru.
        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifikasi.index', compact('notifications'));
    }

    public function count(Request $request): JsonResponse
    {
        return response()->json([
            'unread' => $request->user()->notifications()->whereNull('read_at')->count(),
        ]);
    }
}
