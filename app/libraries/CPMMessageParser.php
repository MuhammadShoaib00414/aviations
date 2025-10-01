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
        // 🔹 Remove footer text (anything starting with "This is an automated" or "Please do not reply")
        $cleanMessage = preg_replace('/This is an automated.*$/is', '', $this->message);

        $blocks = preg_split("/\n\s*\n/", trim($cleanMessage)); // split messages by blank line
        $result = [];

        foreach ($blocks as $block) {
            $lines = preg_split("/[\r\n]+/", trim($block));
            if (count($lines) < 2) {
                continue;
            }

            // --- Flight Info ---
            $flightLine = $lines[1];
            $flightParts = explode('/', $flightLine);

            $flightNo = $flightParts[0] ?? null;
            $day = null;
            $airport = null;

            if (isset($flightParts[1])) {
                $dayAirport = explode('.', $flightParts[1]);
                $day = $dayAirport[0] ?? null;
                $airport = $dayAirport[1] ?? null;
            }

            $entry = [
                'flight_no' => $flightNo,
                'day' => $day,
                'aircraft_registration' => $airport,
                'ulds' => [],
                'special_instructions' => null,
                'si_breakdown' => [],
            ];

            // --- Parse ULD lines ---
            foreach (array_slice($lines, 2) as $line) {
                // Handle multiple ULDs in one line with different formats:
                // 1. Space-separated: "-43L/... -43R/..."
                // 2. Dash-separated: "-11L/AKE55222AI/BOM/78/X-11R/AKE36524AI/BOM/78/X"
                
                // First, split by spaces to handle space-separated entries
                $spaceParts = preg_split('/\s+(?=-\d{1,2}[A-Z]?)/', trim($line));
                
                foreach ($spaceParts as $spacePart) {
                    $spacePart = trim($spacePart);
                    if ($spacePart === '') continue;
                    
                    // Now handle dash-separated entries within each space part
                    // Split by dash when followed by position pattern (digit+optional letter)
                    $dashParts = preg_split('/(?<!\/)(?=-\d{1,2}[A-Z]?\/)/', $spacePart);
                    
                    foreach ($dashParts as $linePart) {
                        $linePart = trim($linePart);
                        if ($linePart === '') continue;

                    // Special instructions
                    if (stripos($linePart, 'SI') === 0) {
                        $entry['special_instructions'] = trim(str_replace('SI', '', $linePart));
                        continue;
                    }
                    

                    // Detailed SI bulk breakdown lines (e.g., "45L - 10 BT" or "44R -20 BF , 19 BB")
                    if (preg_match_all('/(\d{2}[A-Z]?)\s*-\s*(\d+)\s*([A-Z]+)/', $linePart, $matches, PREG_SET_ORDER)) {
                        foreach ($matches as $m) {
                            $entry['si_breakdown'][] = [
                                'position' => $m[1],
                                'weight' => (int)$m[2],
                                'cargo' => $m[3],
                            ];
                        }
                        continue;
                    }

                    // Extra handling line like: 42/AKH43038BA/T5S
                    if (preg_match('/^(\d{2})\/([A-Z0-9]+)\/(.*)$/', $linePart, $m)) {
                        $entry['extra'] = [
                            'position' => $m[1],
                            'uld' => $m[2],
                            'note' => $m[3],
                        ];
                        continue;
                    }

                    // Normal ULD / bulk / NIL
                    if (preg_match('/^-(\d{1,2}[A-Z]?)\/(.*)$/', $linePart, $m)) {
                        $position = $m[1];
                        $parts = explode('/', $m[2]);

                        // NIL or N
                        if (strtoupper($parts[0]) === 'N' || strtoupper($parts[0]) === 'NIL') {
                            $entry['ulds'][] = [
                                'position' => $position,
                                'status' => strtoupper($parts[0]),
                            ];
                            continue;
                        }

                        // Bulk cargo multi-segment (e.g. -5/BU/109/BS/119/BT.VR351)
                        if ($position == '5' && count($parts) >= 3) {
                            $bulks = [];
                            $remarks = null;

                            // check if last part contains remarks like BT.VR351
                            if (strpos(end($parts), '.') !== false) {
                                $last = array_pop($parts);
                                [$comp, $remarks] = explode('.', $last, 2);
                                $parts[] = $comp;
                            }

                            // group in triplets: COMPARTMENT / WEIGHT / NEXT_COMPARTMENT
                            // For format like BU/109/BS/119/BT
                            for ($i = 0; $i < count($parts); $i += 2) {
                                if (isset($parts[$i]) && isset($parts[$i+1])) {
                                    $bulks[] = [
                                        'cargo' => $parts[$i],
                                        'weight' => is_numeric($parts[$i+1]) ? (int)$parts[$i+1] : null,
                                        'destination' => null, // Bulk cargo typically doesn't have destination
                                    ];
                                }
                            }

                            $bulkEntry = [
                                'position' => $position,
                                'bulk' => $bulks,
                                'is_bulk' => true,
                            ];
                            if ($remarks) {
                                $bulkEntry['remarks'] = $remarks;
                            }

                            $entry['ulds'][] = $bulkEntry;
                            continue;
                        }

                        // Single bulk cargo (e.g. -5/208/JD)
                        if ($position == '5' && count($parts) === 2 && is_numeric($parts[0])) {
                            $entry['ulds'][] = [
                                'bulk' => [
                                    'weight' => (int)$parts[0],
                                    'cargo' => $parts[1],
                                ]
                            ];
                            continue;
                        }

                        // Standard ULD case
                        $uld = [
                            'position' => $position,
                            'uld' => $parts[0] ?? null,
                            'weight' => isset($parts[2]) ? (int)$parts[2] : null,
                            'cargo' => $parts[3] ?? null,
                        ];

                        if (!empty($parts[1]) && !is_numeric($parts[1])) {
                            $uld['destination'] = $parts[1];
                        }

                        // If remarks exist after cargo
                        if (isset($parts[4])) {
                            $uld['remarks'] = implode('/', array_slice($parts, 4));
                        } elseif (isset($parts[3]) && str_contains($parts[3], '.')) {
                            $compParts = explode('.', $parts[3]);
                            $uld['cargo'] = $compParts[0];
                            $uld['remarks'] = $compParts[1];
                        }

                        $entry['ulds'][] = $uld;
                        }
                    }
                }
            }

            $result[] = $entry;
        }

        return $result;
    }
}
