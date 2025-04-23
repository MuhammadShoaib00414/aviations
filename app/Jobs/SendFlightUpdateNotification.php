<?php

namespace App\Jobs;

use App\Models\Flight;
use App\Models\User;
use App\Models\Employee;
use App\Models\RosterService;
use App\Models\RosterServiceClient;
use App\Models\Notification;
use App\Services\FirebaseService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendFlightUpdateNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $flightId;
    // protected $senderId;
    protected $updateMessage;

    public function __construct($flightId, $updateMessage)
    {
        $this->flightId = $flightId;
        // $this->senderId = $senderId;
        $this->updateMessage = $updateMessage;
    }

    public function handle(FirebaseService $firebaseService)
    {
        notifyFlightUpdates($this->flightId, $this->updateMessage);
    }
}