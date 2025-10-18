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
        if (config('firebase.fireabse_credentials') != "") {
            $this->projectId = config('firebase.project_id');
            $this->credentials = json_decode(file_get_contents(storage_path(config('firebase.fireabse_credentials'))), true);
            $this->messagingUrl = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

            //For Flights
                $factory = (new Factory)
                    ->withServiceAccount(storage_path(config('firebase.fireabse_credentials')))
                    ->withDatabaseUri(config('firebase.database_url'));

                $this->database = $factory->createDatabase();
            //For Flights
        }
    }

    public function sendNotification($title, $body, $token)
    {
        try {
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

            if ($response->failed()) {
                Log::warning('Firebase notification failed: ' . $response->body());
            }

            return $response->json() ?? [];

        } catch (\Throwable $e) {
            // Log::error('Firebase sendNotification error: ' . $e->getMessage(), [
            //     'file' => $e->getFile(),
            //     'line' => $e->getLine(),
            // ]);

            // Return graceful response instead of breaking main process
            return ['error' => $e->getMessage()];
        }
    }


    //For Flights
    public function addUpdateFlight($flight)
    {
        try {
            if (!$this->database) {
                Log::warning('Firebase database connection not initialized.');
                return;
            }

            $flightData = [
                'id'                        =>  $flight->id,
                'flight_info'               =>  $flight->flight_info,
                'flight_day'                =>  $flight->flight_day,
                'airline_id'                =>  $flight->airline_id,
                'aircraft_id'               =>  $flight->aircraft_id,
                'aircraft_type_id'          =>  $flight->aircraft_type_id,
                'departure_airport_id'      =>  $flight->departure_airport_id,
                'arrival_airport_id'        =>  $flight->arrival_airport_id,
                'flight_datetime'           =>  $flight->flight_datetime,
                'scheduled_departure_time'  =>  $flight->scheduled_departure_time,
                'scheduled_arrival_time'    =>  $flight->scheduled_arrival_time,
            ];

            $this->database->getReference('latest_flight')->set($flightData);

        } catch (\Throwable $e) {
            // Log::error('Firebase addUpdateFlight failed: ' . $e->getMessage(), [
            //     'file' => $e->getFile(),
            //     'line' => $e->getLine(),
            // ]);
        }
    }

    //For Flights

    private function getAccessToken()
    {
        try {
            $client = new \Google_Client();
            $client->setAuthConfig($this->credentials);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $client->addScope('https://www.googleapis.com/auth/firebase.database');
            if ($client->isAccessTokenExpired()) {
                $client->fetchAccessTokenWithAssertion();
            }

            $token = $client->getAccessToken();

            if (!isset($token['access_token'])) {
                throw new \Exception('Access token not retrieved from Firebase');
            }

            return $token['access_token'];

        } catch (\Throwable $e) {
            // Log::error('Firebase getAccessToken failed: ' . $e->getMessage());
            return null; // ensure it doesn’t break flow
        }
    }
}
