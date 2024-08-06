<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class LIRMessageParser
{
    private $message;
    public function __construct($message)
    {
        $this->message = $message;
    }
    public function parse()
    {
        $lines = explode("\n", $this->message);

        $data = [
            'message_type'          => 'LIR',
            'flight_details'        => [
                'flight_number'             => '',
                'flight_info'               => '',
                'destination'               => '',
                'final_destination'         => '',
                'aircraft_registration'     => '',
                'flight_date'               => '',
                'flight_time'               => '',
                'flight_day'                => '',
            ],
        ];

        foreach ($lines as $line) {
            if (strpos($line, 'FROM/TO FLIGHT') !== false) {
                $flightLine = $lines[array_search($line, $lines) + 1];
                $parts = preg_split('/\s+/', trim($flightLine));

                if (count($parts) >= 7) {

                    $date = Carbon::createFromFormat('dMY', $parts[5] ?? date('dMY'));
                    $formattedDate = $date->format('Y-m-d');

                    $data['flight_details']['flight_number']            = preg_replace('/\/\d+/', '', $parts[2]);
                    $data['flight_details']['flight_info']              = $parts[2] ?? "";
                    $data['flight_details']['destination']              = $parts[0] ?? "";
                    $data['flight_details']['final_destination']        = $parts[1] ?? "";
                    $data['flight_details']['aircraft_registration']    = $parts[3] ?? "";
                    $data['flight_details']['flight_date']              = $formattedDate;
                    $data['flight_details']['flight_time']              = $parts[6] ?? "";
                    $data['flight_details']['flight_day']               = intval($date->format('d') ?? date('d'));
                }
                break;
            }
        }
        return $data;
    }
}
