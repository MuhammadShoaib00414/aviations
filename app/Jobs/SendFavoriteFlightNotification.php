<?php

namespace App\Jobs;

use App\Models\HRM\Employee;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use App\Services\FirebaseService;
use App\Models\Admin\Flight;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendFavoriteFlightNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $flightId;
    protected $status;

    public function __construct($user, $flightId, $status)
    {
        $this->onQueue('flight-Comm-favourites'); 
        $this->user = $user;
        $this->flightId = $flightId;
        $this->status = $status;
    }
    
    public function handle()
    {
        $device_token = $this->user->fcm_token;
        $employee = Employee::where('user_id', $this->user->id)->first();
        $flight = Flight::where('id', $this->flightId)->first(); // get full flight data
        if (!$employee || !$flight) return;
    
        $formattedDate = \Carbon\Carbon::parse($flight->scheduled_arrival_time)->format('d-M-Y'); // assuming `date` column exists
        $message = $flight->flight_info . ' has been ' . $this->status . ' as a favorite successfully.';
    
        // Generate proper URL with query params
        $url = url('/flight-comms') . '?date=' . urlencode($formattedDate) . '&flight_id=' . $this->flightId;
    
        // Send FCM notification
        app(FirebaseService::class)->sendNotification('Flight Comm', $message, $device_token);
    
        // Save to notifications table
        Notification::create([
            'user_id' => $this->user->id,
            'title' => 'Flight Comm',
            'notification' => $message,
            'url' => $url,
            'document' => null,
        ]);
    }
}

