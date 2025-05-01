<?php

namespace App\Jobs;

use App\Models\Flight;
use App\Models\User;
use App\Models\Employee;
use App\Models\RosterService;
use App\Models\RosterServiceClient;
use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendFlightUpdateNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $flightId;
    protected $updateMessage;

    public function __construct($flightId, $updateMessage)
    {
        $this->flightId = $flightId;
        $this->updateMessage = $updateMessage;
    }

    public function handle()
    {
        notifyFlightUpdates($this->flightId, $this->updateMessage);
    }
}