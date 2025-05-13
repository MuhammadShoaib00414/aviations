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

    // public function getUserNotifications()
    // {
    //     $notifications = Notification::where('user_id', auth()->id())
    //         ->whereNull('read_at')
    //         ->latest()
    //         ->get();

    //     $generalTitles = ['License Expiry', 'Library', 'Leave Management'];
    //     $flightTitles = ['Flight Comm', 'Flight Chat', 'Flight Update'];

    //     $generalNotifications = $notifications->filter(function ($notification) use ($generalTitles) {
    //         return in_array($notification->title, $generalTitles);
    //     })->values();

    //     $flightNotifications = $notifications->filter(function ($notification) use ($flightTitles) {
    //         return in_array($notification->title, $flightTitles);
    //     })->values();

    //     session()->put('general_notifications', $generalNotifications);
    //     session()->put('flight_notifications', $flightNotifications);
    //     return response()->json([
    //         'general' => $generalNotifications,
    //         'flight' => $flightNotifications,
    //     ]);
    // }
    public function getUserNotifications()
    {
        session()->forget('general_notifications');
        session()->forget('flight_notifications');
        $notificationsQuery = Notification::where('user_id', auth()->id())
            ->whereNull('read_at');

        // Get all unread notifications
        $notifications = $notificationsQuery->latest()->get();

        // Get count of unread notifications
        $unreadCount = $notifications->count();

        $generalTitles = ['License Expiry', 'Library', 'Leave Management'];
        $flightTitles = ['Flight Comm', 'Flight Chat', 'Flight Update'];

        $generalNotifications = $notifications->filter(function ($notification) use ($generalTitles) {
            return in_array($notification->title, $generalTitles);
        })->values();

        $flightNotifications = $notifications->filter(function ($notification) use ($flightTitles) {
            return in_array($notification->title, $flightTitles);
        })->values();

        // Store in session
        session()->put('general_notifications', $generalNotifications);
        session()->put('flight_notifications', $flightNotifications);
        session()->put('notifications_read', $unreadCount);

        return response()->json([
            'general' => $generalNotifications,
            'flight' => $flightNotifications,
            'unread_count' => $unreadCount,
        ]);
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
