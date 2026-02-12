<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\EmailNotification;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications.
     */
    public function index()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->paginate(20);
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        
        $notification->markAsRead();

        return back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    /**
     * Delete a notification.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->where('id', $id)->firstOrFail();
        
        $notification->delete();

        return back()->with('success', 'Notifikasi telah dihapus.');
    }

    /**
     * Delete all notifications.
     */
    public function destroyAll()
    {
        $user = Auth::user();
        $user->notifications()->delete();

        return back()->with('success', 'Semua notifikasi telah dihapus.');
    }

    /**
     * Get unread notifications count (for AJAX).
     */
    public function getUnreadCount()
    {
        $count = Auth::user()->unreadNotifications()->count();
        
        return response()->json(['count' => $count]);
    }

    /**
     * Send test notification (for testing).
     */
    public function sendTestNotification()
    {
        $user = Auth::user();
        
        $user->notify(new EmailNotification(
            subject: 'Notifikasi Test',
            message: 'Ini adalah notifikasi test dari sistem.',
            type: 'info',
            url: route('dashboard')
        ));

        return back()->with('success', 'Notifikasi test telah dikirim!');
    }

    /**
     * Send notification to specific user (admin function).
     */
    public function sendToUser(Request $request, $userId)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error',
        ]);

        $user = User::findOrFail($userId);
        
        $user->notify(new EmailNotification(
            subject: $request->subject,
            message: $request->message,
            type: $request->type,
            url: $request->url
        ));

        return back()->with('success', 'Notifikasi telah dikirim ke ' . $user->name);
    }

    /**
     * Send notification to all users (admin function).
     */
    public function sendToAll(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error',
        ]);

        $users = User::all();
        
        foreach ($users as $user) {
            $user->notify(new EmailNotification(
                subject: $request->subject,
                message: $request->message,
                type: $request->type,
                url: $request->url
            ));
        }

        return back()->with('success', 'Notifikasi telah dikirim ke semua pengguna.');
    }
}