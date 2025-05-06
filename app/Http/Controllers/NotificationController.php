<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Notification;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class NotificationController extends Controller
{
    public function index(Request $request)
    {

        if ($request->ajax()) {
            $notifications = Notification::with('user'); // Eager load user
            return DataTables::of($notifications)
                ->addColumn('user', function ($row) {
                    return $row->user->name ?? '--'; // Display user name
                })
                ->addColumn('title', function ($row) {
                    return $row->title;
                })
                ->addColumn('notification', function ($row) {
                    return $row->notification;
                })
                ->addColumn('created_at', function ($row) {
                    return Carbon::parse($row->created_at)->format('d M Y h:i A'); // Example: 29 Mar 2025 11:46 AM
                })
                ->addColumn('document', function ($row) {
                    return $row->document ? '<a href="' . asset($row->document) . '" target="_blank">View</a>' : '-';
                })

                ->addColumn('actions', function ($row) {
                    return '<button class="btn btn-danger delete-btn" data-id="' . $row->id . '">Delete</button>';
                })
                ->rawColumns(['document', 'actions'])
                ->make(true);
        }
        // return view('notifications.index');
        return view('pages.apps.notification.index');
    }

    public function getUserNotifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->whereNull('read_at')  // Better than ->where('read_at', null)
            ->latest()
            ->get();
    
        session()->put('new_notifications', $notifications);
    
        return response()->json($notifications);
    }
    public function getUnreadNotificationCount()
    {
        // session()->forget('notifications_read');

        $unreadCount = Notification::where('user_id', auth()->id())
            ->whereNull('read_at') // Only count unread notifications
            ->count();

        // session(['notifications_read' => $unreadCount]);
        session()->put('notifications_read', $unreadCount);

        return response()->json(['unread_count' => $unreadCount]);
    }

    public function markNotificationsAsRead()
    {
        Notification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]); // Mark all unread notifications as read

        return response()->json(['message' => 'Notifications marked as read']);
    }

    // Mark single notification as read
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id()) // Ensure it's for the logged-in user
            ->where('id', $id)
            ->firstOrFail();  // Find notification safely

        $notification->update(['read_at' => now()]); // Mark as read
        return response()->json(['success' => true]);
    }
}
