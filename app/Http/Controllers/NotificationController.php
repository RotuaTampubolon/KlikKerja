<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        return view('notifikasi.index', compact('notifications'));
    }

    public function count(Request $request): JsonResponse
    {
        return response()->json([
            'unread' => $request->user()->notifications()->whereNull('read_at')->count(),
        ]);
    }

    public function markAsRead(Notification $notification): RedirectResponse
    {
        // 403 jika bukan milik pengguna yang login.
        Gate::authorize('update', $notification);

        if ($notification->read_at === null) {
            // read_at tidak ada di $fillable, jadi diisi langsung.
            $notification->read_at = now();
            $notification->save();
        }

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        // Query builder update() melewati $fillable, dan hanya menyentuh
        // notifikasi milik pengguna yang login.
        $request->user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back();
    }
}