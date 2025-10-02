<?php

namespace App\Libraries;

use Illuminate\Support\Facades\Log;

class UCMMessageParser
{
    private $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function parse()
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($this->message));
        $data = [
            'flight_number' => null,
            'flight_day' => null,
            'registration' => null,
            'departure' => null,
            'arrival' => null,
            'inbound' => [],
            'outbound' => [],
        ];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line === 'UCM') {
                continue;
            }

            // Parse header like: EI650/20.EIEDP.DUB
            if (preg_match('/^([A-Z0-9]+)\/(\d+)\.([A-Z0-9]+)\.([A-Z0-9]+)/', $line, $m)) {
                $data['flight_number'] = $m[1];
                $data['flight_day'] = $m[2];
                $data['registration'] = $m[3];
                $data['departure'] = $m[4] ?? null;
                continue;
            }

            // IN/OUT sections
            if (str_starts_with($line, 'IN')) {
                $section = 'inbound';
                continue;
            }
            if (str_starts_with($line, 'OUT')) {
                $section = 'outbound';
                continue;
            }

            // Ignore single flags like .N
            if ($line === '.N') {
                continue;
            }

            // Handle containers in OUT/IN
            if (!empty($section) && str_starts_with($line, '.')) {
                $line = ltrim($line, '.');

                // Split by "." but keep codes grouped properly
                $parts = preg_split('/\./', $line, -1, PREG_SPLIT_NO_EMPTY);

                foreach ($parts as $part) {
                    $entry = $this->parseContainerPart($part);
                    if ($entry) {
                        $data[$section][] = $entry;
                    }
                }
            }
        }

        return $data;
    }

    private function parseContainerPart($part)
    {
        // Example parts:
        // AKH67640/B
        // 43309BA/C
        // 67648/B
        // AKH68102/B
        // AKH18364IB

        // Match ULD (AKE/AKH/PMC/etc) with airline code
        if (preg_match('/^([A-Z0-9]{3})(\d{4,5})([A-Z0-9]{2})?\/?([A-Z])?$/', $part, $m)) {
            return [
                'uld_type' => $m[1],
                'uld_number' => $m[2],
                'airline' => $m[3] ?? null,
                'position' => $m[4] ?? null,
            ];
        }

        // Match bare numbers + airline + position (43309BA/C)
        if (preg_match('/^(\d{4,5})([A-Z0-9]{2})\/([A-Z])$/', $part, $m)) {
            return [
                'uld_type' => null,
                'uld_number' => $m[1],
                'airline' => $m[2],
                'position' => $m[3],
            ];
        }

        // Match bare numbers + /Position (67648/B)
        if (preg_match('/^(\d{4,5})\/([A-Z])$/', $part, $m)) {
            return [
                'uld_type' => null,
                'uld_number' => $m[1],
                'airline' => null,
                'position' => $m[2],
            ];
        }

        return null;
    }
}
