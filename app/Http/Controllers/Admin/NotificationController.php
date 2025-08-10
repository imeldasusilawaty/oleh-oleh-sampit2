<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the notifications for the authenticated admin.
     */
    public function index(Request $request)
    {
        // Only admin can access via admin middleware
        $notificationsQuery = Notification::where('user_id', Auth::id())
            ->latest();

        // Optional filter for read/unread
        if ($request->get('status') === 'unread') {
            $notificationsQuery->where('read', false);
        }

        $notifications = $notificationsQuery->paginate(15);

        // Mark displayed notifications as read automatically
        Notification::whereIn('id', $notifications->where('read', false)->pluck('id'))
            ->update(['read' => true]);

        return view('admin.notifications.index', compact('notifications'));
    }

    /**
     * Mark a specific notification as read.
     */
    public function markRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['read' => true]);

        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }
}
