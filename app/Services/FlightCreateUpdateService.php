<?php

namespace App\Services;

use App\Models\Admin\Flight;

class FlightCreateUpdateService
{
    protected $firebaseService;

    public function __construct(\App\Services\FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function updateFlight(Flight $flight)
    {
        $this->firebaseService->addUpdateFlight($flight);
    }
}
