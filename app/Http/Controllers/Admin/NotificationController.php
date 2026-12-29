<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->paginate(20);

        return view('admin.notifikasi.index', compact('notifications'));
    }

    public function latest(): JsonResponse
    {
        $user = auth()->user();
        $notifications = $user->notifications()->latest()->limit(6)->get()->map(function ($n) {
            $data = $n->data;
            return [
                'id' => $n->id,
                'event' => $data['event'] ?? null,
                'title' => $data['title'] ?? 'Notifikasi',
                'message' => $data['message'] ?? '',
                'url' => $data['url'] ?? null,
                'created_at' => $n->created_at->diffForHumans(),
                'read_at' => $n->read_at?->toIso8601String(),
            ];
        });

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'pending' => \App\Models\Reservation::where('status', 'pending')->count()
                + \App\Models\RoomBooking::where('status', 'pending')->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markAllRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', __('messages.admin.notifikasi.marked_all'));
    }

    public function markRead(Request $request, string $notification): RedirectResponse
    {
        $n = auth()->user()->notifications()->where('id', $notification)->firstOrFail();
        $n->markAsRead();

        $url = $n->data['url'] ?? route('admin.notifikasi.index');
        return redirect()->to($url);
    }
}
