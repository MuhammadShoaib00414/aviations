<?php

namespace App\Libraries;

class CPMMessageParser
{
    private $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function parse()
    {
        $result = [
            'flight' => null,
            'departure' => null,
            'arrival' => null,
            'containers' => [],
        ];

        $lines = preg_split("/[\r\n]+/", trim($this->message));

        if (count($lines) < 2) {
            return ['error' => 'Invalid CPM message'];
        }

        // --- Flight Info ---
        $flightLine = $lines[1] ?? null;
        $routeLine = $lines[2] ?? null;

        $departureCode = substr($routeLine ?? '', 0, 3) ?: null;
        $arrivalCode = substr($routeLine ?? '', 3, 3) ?: null;

        $parsedFlight = $this->parseAirlineMessage($flightLine);

        $result['flight'] = $parsedFlight;
        $result['departure'] = $departureCode;
        $result['arrival'] = $arrivalCode;

        // --- Containers ---
        foreach (array_slice($lines, 2) as $line) {
            // --- Routing & Timing ---
            if (preg_match('/^-5\/([A-Z]{3})\/(\d{2})\/([A-Z]{2})\/([A-Z]{3})\/(\d{2})\/(.+)$/', $line, $matches)) {
                $result['routing'] = [
                    'departure_airport' => $matches[1],
                    'departure_time' => $matches[2],
                    'handling_code' => $matches[3],
                    'arrival_airport' => $matches[4],
                    'arrival_time' => $matches[5],
                    'handling_info' => explode('.', $matches[6]),
                ];
                continue;
            }
            if (preg_match('/-(\d{2})\/(.*)/', $line, $matches)) {
                $containerData = explode('/', $matches[2]);
                $containerCode = $matches[1];

                $parsedContainer = $this->parseContainerCode($containerData[0]);

                $result['containers'][] = [
                    'container_number' => $containerCode,
                    'container_code' => $containerData[0] ?? null,
                    'destination_code' => $containerData[1] ?? null,
                    'weight' => isset($containerData[2]) ? (int) $containerData[2] : null,
                    'special_handling' => $containerData[3] ?? null,
                    'uld_type' => $parsedContainer['type'] ?? null,
                    'serial_number' => $parsedContainer['number'] ?? null,
                    'airline_code' => $parsedContainer['airline'] ?? null,
                ];
            }
        }

        return $result;
    }

    public function parseAirlineMessage($message)
    {
        $pattern = '/^([A-Z]{2}\d{3,4})(?:\/(\d{2})\.(\w+))?$/';

        if (preg_match($pattern, $message, $matches)) {
            return [
                'flight_name' => substr($matches[1], 0, 2), // Airline Code
                'flight_number' => $matches[1],               // Full Flight Number
                'flight_date' => $matches[2] ?? null,       // Day of Month
                'flight_code' => $matches[3] ?? null,       // Last part after dot
            ];
        }

        return ['error' => 'Invalid flight format'];
    }

    public function parseContainerCode($code)
    {
        $pattern = '/^(?<type>[A-Z]{3})(?<number>\d{5})(?<airline>[A-Z]{2})$/';

        if (preg_match($pattern, $code, $matches)) {
            return [
                'type' => $matches['type'],
                'number' => $matches['number'],
                'airline' => $matches['airline'],
            ];
        }

        return null;
    }
}
