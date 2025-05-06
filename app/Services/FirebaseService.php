<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Factory;

class FirebaseService
{
    protected $projectId;
    protected $messagingUrl;
    protected $credentials;
    protected $database; //For Flights

    public function __construct()
    {
        $this->projectId = config('app.FIREBASE_PROJECT_ID');
        $this->credentials = json_decode(file_get_contents(storage_path('firebase/gsrm-service-account.json')), true);
        $this->messagingUrl = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        //For Flights
            $factory = (new Factory)
                ->withServiceAccount(storage_path('firebase/gsrm-service-account.json'))
                ->withDatabaseUri('https://gsrm-44069-default-rtdb.firebaseio.com');

            $this->database = $factory->createDatabase();
        //For Flights
    }

    public function sendNotification($title, $body, $token)
    {
        $accessToken = $this->getAccessToken();

        $response = Http::withToken($accessToken)
            ->post($this->messagingUrl, [
                "message" => [
                    "token" => $token,
                    "notification" => [
                        "title" => $title,
                        "body" => $body,
                    ],
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'sound' => 'default',
                        ]
                    ],
                    'apns' => [
                        'payload' => [
                            'aps' => [
                                'sound' => 'default'
                            ]
                        ]
                    ]
                ]
            ]);

        return $response->json();
    }

    //For Flights
    public function addUpdateFlight($flight)
    {
        $flightData = [
            'id'            =>  $flight->id,
            'flight_info'   =>  $flight->flight_info,
            'flight_day'    =>  $flight->flight_day,
            'airline_id'    =>  $flight->airline_id,
            'aircraft_id'   =>  $flight->aircraft_id,
            'aircraft_type_id'  =>  $flight->aircraft_type_id,
            'departure_airport_id'  =>  $flight->departure_airport_id,
            'arrival_airport_id'    =>  $flight->arrival_airport_id,
            'flight_datetime'   =>  $flight->flight_datetime,
            'scheduled_departure_time'  =>  $flight->scheduled_departure_time,
            'scheduled_arrival_time'    =>  $flight->scheduled_arrival_time,
        ];

        $data = $this->database->getReference('latest_flight')->set($flightData);
    }
    //For Flights

    private function getAccessToken()
    {
        $client = new \Google_Client();
        $client->setAuthConfig($this->credentials);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->addScope('https://www.googleapis.com/auth/firebase.database'); //For Flights
        if ($client->isAccessTokenExpired()) {
            $client->fetchAccessTokenWithAssertion();
        }

        return $client->getAccessToken()['access_token'];
    }
}
