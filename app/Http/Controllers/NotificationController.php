<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(20);
        
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->update(['is_read' => true]);

        // Redirect to loan detail if available
        if ($notification->loan_id) {
            // Redirect based on user role
            if (Auth::user()->role === 'peminjam') {
                return redirect()->route('peminjaman.saya')->with('success', 'Notifikasi ditandai sudah dibaca');
            } else {
                return redirect()->route('peminjaman.riwayat')->with('success', 'Notifikasi ditandai sudah dibaca');
            }
        }

        return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Auth::user()->notifications()->where('is_read', false)->update(['is_read' => true]);

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca');
    }

    /**
     * Delete notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        $notification->delete();

        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus');
    }

    /**
     * Get unread count for AJAX
     */
    public function getUnreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotificationsCount()
        ]);
    }
}

