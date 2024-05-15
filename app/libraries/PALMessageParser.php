<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class PALMessageParser
{
    private $message;
    public function __construct($message)
    {
        $this->message = $message;
    }
    public function parse()
    {
        $lines = explode("\n", $this->message);
        $data = ['message_type' => '', 'flight_details' => []];
        foreach ($lines as $line) {
            $line = trim($line);

            if (preg_match('/^(PAL)$/', $line)) {
                $data['message_type'] = $line;
            } elseif (preg_match('/^(\w+\/\d{2}\w{3}) (\w+)( PART\d+)?$/', $line)) {
                $data['flight_details'] = array_merge($data['flight_details'], $this->parseFlightDetails($line));
            }elseif (Str::startsWith($line,'-')) {
                $data['flight_details'] = array_merge($data['flight_details'], $this->parseFlightArrivalDetails($line));
            }
        }

        return $data;
    }
    private function parseFlightDetails($line) {
        $parts = explode(' ', $line);
        list($flightNumber, $date_string) = explode('/', $parts[0]);
        $date_string    .= date('Y');
        $date           = Carbon::createFromFormat('dMY', $date_string)->format('Y-m-d');
        $day            = Carbon::createFromFormat('dMY', $date_string)->format('d');

        return [
            'flight_number' => $flightNumber,
            'flight_info'   => $parts[0],
            'flight_date'   => $date,
            'flight_day'    => $day,
            'destination'   => $parts[1]
        ];
    }
    private function parseFlightArrivalDetails($line) {
        $line = ltrim($line, '-');
        $finalDestination = substr($line, 0, 3);
        $aircraftConfig = substr($line, 3);
        return [
            'final_destination' => trim($finalDestination),
            //'aircraft_config' => trim($aircraftConfig)
        ];
    }

}
