<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class PTMMessageParser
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

            if (preg_match('/^(PTM)$/', $line)) {
                $data['message_type'] = $line;
            } elseif (preg_match('/^(\w+\/\d{2}\w{3}) (\w+)( PART\d+)?$/', $line)) {
                $data['flight_details'] = array_merge($data['flight_details'], $this->parseFlightDetails($line));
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

        $destination = substr($parts[1], 0, 3);
        $final_destination = substr($parts[1], 3, 3);

        return [
            'flight_number'         => $flightNumber,
            'flight_info'           => $parts[0],
            'flight_date'           => $date,
            'flight_day'            => $day,
            'destination'           => $destination,
            'final_destination'     => $final_destination
        ];
    }

}
