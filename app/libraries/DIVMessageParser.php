<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class DIVMessageParser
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

            if (preg_match('/^(DIV)$/', $line)) {
                $data['message_type'] = $line;
            } elseif (preg_match('/^(\w+\/\d+\.\w+\.\w+)$/', $line)) {
                $data['flight_details'] = array_merge($data['flight_details'], $this->parseFlightDetails($line));
            } elseif (preg_match('/^EA(\d{4,6}) (\w{3})$/', $line, $matches)) {
                $data['flight_details']['estimated_arrival']        = substr($matches[1], -4);
                $data['flight_details']['estimated_arrival_day']    = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['flight_details']['final_destination']        = trim($matches[2]);
            } elseif (Str::contains($line,'PX')) {
                $pattern = '/PX(\d+)/';
                if (preg_match($pattern, $line, $matches)) {
                    $paxValue = $matches[1];
                    $data['flight_details']['pax'] = $paxValue;
                }
            }
        }

        return $data;
    }
    private function parseFlightDetails($line) {
        $parts          = explode('.', $line);
        list($flightNumber, $date_string) = explode('/', $parts[0]);
        $day            = (int) trim($date_string);
        $flight_date    = "";

        if ($day) {
            $flight_date    = checkDayValidity($day);
            if($flight_date) {
                $currentUtcDate = Carbon::now('UTC');
                if ($flight_date->gt($currentUtcDate)) {
                    $flight_date->subMonth();
                }
            }
            $flight_date = ($flight_date) ? $flight_date->toDateString() : "";
        }

        return [
            'flight_number'         => $flightNumber,
            'flight_info'           => $parts[0],
            'flight_date'           => $flight_date,
            'flight_day'            => $day,
            'aircraft_registration' => $parts[1],
            'destination'           => $parts[2]
        ];
    }

}
