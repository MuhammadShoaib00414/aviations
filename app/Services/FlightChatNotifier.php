<?php

namespace App\Services;

use App\Models\Chat;
use App\Models\User;
use App\Models\Employee;
use App\Models\Admin\Flight;
use App\Models\Notification;
use App\Models\FavoriteFlight;
use App\Models\HRM\RosterService;
use App\Models\HRM\RosterServiceClient;

class FlightChatNotifier
{
    protected $firebaseService;

    public function __construct(\App\Services\FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function notify($flightId)
    {
//        $flightId = $chat->flight_id;
//        $senderId = $chat->sender_id;
        $authUserId = auth()->id();
        $senderName = auth()->user()->name ?? 'Someone';

//        $senderName = optional(User::find($senderId))->name ?? 'Someone';

        // 1. Get roster services for this flight
        $rosterServiceIds = RosterService::where('flight_id', $flightId)->pluck('id');

        // 2. Get employees from roster
        $employeeIds = RosterServiceClient::whereIn('roster_service_id', $rosterServiceIds)
            ->pluck('employee_id');
        $users = collect();
        if ($employeeIds->isNotEmpty()) {
            // Get users via employees from roster
            $users = Employee::whereIn('id', $employeeIds)
                ->with('user:id,name,fcm_token')
                ->get()
                ->pluck('user') // get user from each employee
                ->filter(fn($u) => $u && $u->id !== $authUserId); // ✅ exclude sender
            } else {
            // Get users via favorite flights
            $users = FavoriteFlight::where('flight_id', $flightId)
                ->with('user:id,name,fcm_token')
                ->get()
                ->pluck('user')
                ->filter(fn($u) => $u && $u->id !== $authUserId); // ✅ exclude sender
            }



        // ->filter(fn($e) => $e->user && $e->user->id !== $senderId);
        $flight = Flight::select('id', 'flight_info', 'scheduled_arrival_time')->find($flightId);

        if ($flight) {
            $formattedDate = \Carbon\Carbon::parse($flight->date)->format('d-M-Y');
            $message = "$senderName sent a new message related to flight {$flight->flight_info}";

            $url = url('/flight-comms') . '?date=' . urlencode($formattedDate) . '&flight_id=' . $flightId;
        } else {
            $message = "$senderName sent a new message related to flight ID $flightId";
            $url = url('/flight-comms') . '?flight_id=' . $flightId;
        }


        foreach ($users as $user) {
            // $user = $employee->user;
            if ($user && $user->fcm_token) {
                $flight = Flight::select('id', 'flight_info')->find($flightId);

                if ($flight) {
                    $message = "$senderName sent a new message related to flight {$flight->flight_info}";
                } else {
                    $message = "$senderName sent a new message related to flight ID $flightId";
                }

                // FCM Notification
                $this->firebaseService->sendNotification('Flight Chat', $message, $user->fcm_token);

                // DB Notification
                Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Flight Chat',
                    'notification' => $message,
                    'url' => $url,
                    'document' => null,
                ]);
            }
        }
    }
}
