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
                    $dateString = $parts[5] ?? date('dMY'); // Fallback to current date if $parts[5] is not set

                    // Extract the 2-digit year and convert it to 4 digits
                    $year = substr($dateString, -2); // Get the last 2 characters (e.g., '25')
                    $fourDigitYear = '20' . $year; // Convert to 4-digit year (e.g., '2025')

                    // Replace the 2-digit year with the 4-digit year in the date string
                    $dateString = substr($dateString, 0, -2) . $fourDigitYear; // e.g., '03JAN2025'

                    // Parse the date with the corrected year
                    $date = Carbon::createFromFormat('dMY', $dateString);
                    $formattedDate = $date->format('Y-m-d');
                    
                    // $date = Carbon::createFromFormat('dMY', $parts[5] ?? date('dMY'));
                    // $formattedDate = $date->format('Y-m-d');
                    // dd($formattedDate);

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
