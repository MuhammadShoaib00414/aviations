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

            // Skip header lines like "CPM" and find the actual flight line
            $flightLineIndex = 0;
            while ($flightLineIndex < count($lines)) {
                if (preg_match('/^[A-Z0-9]+\/\d+\./', $lines[$flightLineIndex])) {
                    break;
                }
                $flightLineIndex++;
            }
            
            if ($flightLineIndex >= count($lines)) {
                continue; // No valid flight line found
            }

            // --- Flight Info ---
            $flightLine = $lines[$flightLineIndex];
            $flightParts = explode('/', $flightLine);

            $flightNo = $flightParts[0] ?? null;
            $day = null;
            $aircraft_registration = null;

            if (isset($flightParts[1])) {
                $dayAircraft = explode('.', $flightParts[1]);
                $day = $dayAircraft[0] ?? null;
                $aircraft_registration = $dayAircraft[1] ?? null;
            }

            $entry = [
                'flight_no' => $flightNo,
                'day' => $day,
                'aircraft_registration' => $aircraft_registration,
                'ulds' => [],
                'special_instructions' => null,
                'si_breakdown' => [],
            ];

            // --- Parse ULD lines ---
            $siMode = false; // Track if we're in special instructions mode
            
            // First, handle line continuation by joining lines that don't start with -
            $processedLines = [];
            $currentLine = '';
            
            foreach (array_slice($lines, $flightLineIndex + 1) as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                
                // If line starts with -, it's a new ULD entry (including NIL entries with dots)
                if (preg_match('/^-[A-Z0-9]{1,3}[\/\.]/', $line) || stripos($line, 'SI') === 0) {
                    if (!empty($currentLine)) {
                        $processedLines[] = $currentLine;
                    }
                    $currentLine = $line;
                } else {
                    // Continuation line
                    $currentLine .= $line;
                }
            }
            
            // Add the last line
            if (!empty($currentLine)) {
                $processedLines[] = $currentLine;
            }
            
            foreach ($processedLines as $line) {
                // Handle multiple ULDs in one line with different formats:
                // 1. Space-separated: "-43L/... -43R/..."
                // 2. Dash-separated: "-11L/AKE55222AI/BOM/78/X-11R/AKE36524AI/BOM/78/X"
                
                // First, try to extract all ULD patterns from the line
                $allUldParts = [];
                
                // Extract all ULD entries regardless of separation method
                if (preg_match_all('/-[A-Z0-9]{1,3}\/[^-]*?(?=\s+-[A-Z0-9]{1,3}\/|-[A-Z0-9]{1,3}\/|\s*$)/', $line, $allMatches)) {
                    $allUldParts = $allMatches[0];
                }
                
                // If no ULD patterns found, treat the whole line as one entry
                if (empty($allUldParts)) {
                    $allUldParts = [trim($line)];
                }
                
                foreach ($allUldParts as $linePart) {
                        $linePart = trim($linePart);
                        if ($linePart === '') continue;

                    // Special instructions
                    if (stripos($linePart, 'SI') === 0) {
                        $siMode = true;
                        $siContent = trim(str_replace('SI', '', $linePart));
                        
                        // If SI is alone, capture it as "SI"
                        if (trim($linePart) === 'SI') {
                            $entry['special_instructions'] = 'SI';
                        } else {
                            if ($entry['special_instructions']) {
                                $entry['special_instructions'] .= ' ' . $siContent;
                            } else {
                                $entry['special_instructions'] = $siContent;
                            }
                        }
                        continue;
                    }
                    
                    // If we're in SI mode and this line doesn't start with -, it's continuation of SI
                    if ($siMode && !preg_match('/^-\d/', $linePart)) {
                        if ($entry['special_instructions']) {
                            $entry['special_instructions'] .= ' ' . trim($linePart);
                        } else {
                            $entry['special_instructions'] = trim($linePart);
                        }
                        continue;
                    }
                    
                    // If we encounter a ULD line, exit SI mode
                    if (preg_match('/^-[A-Z0-9]{1,3}/', $linePart)) {
                        $siMode = false;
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

                    // Handle NIL with dots (e.g., -3.NIL, -4.NIL, -F.NIL)
                    if (preg_match('/^-([A-Z0-9]{1,3})\.NIL$/', $linePart, $m)) {
                        $position = $m[1];
                        $entry['ulds'][] = [
                            'position' => $position,
                            'status' => 'NIL',
                        ];
                        continue;
                    }

                    // Normal ULD / bulk / NIL (supports both numeric and letter positions)
                    if (preg_match('/^-([A-Z0-9]{1,3})\/(.*)$/', $linePart, $m)) {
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

                        // Standard ULD case with destination (e.g., AKE55222AT/BOM/78/X)
                        if (count($parts) >= 4 && preg_match('/^[A-Z0-9]{3,}$/', $parts[0]) && preg_match('/^[A-Z]{3}$/', $parts[1])) {
                            $uld = [
                                'position' => $position,
                                'uld' => $parts[0],
                                'destination' => $parts[1],
                                'weight' => isset($parts[2]) && is_numeric($parts[2]) ? (int)$parts[2] : null,
                                'cargo' => $parts[3] ?? null,
                                'is_bulk' => false,
                            ];

                            // If remarks exist after cargo
                            if (isset($parts[4])) {
                                $uld['remarks'] = implode('/', array_slice($parts, 4));
                            } elseif (isset($parts[3]) && str_contains($parts[3], '.')) {
                                $compParts = explode('.', $parts[3]);
                                $uld['cargo'] = $compParts[0];
                                $uld['remarks'] = $compParts[1];
                            }

                            $entry['ulds'][] = $uld;
                            continue;
                        }

                        // Single bulk cargo with destination (e.g. -2/MUC/1014/BB.VR7)
                        if (count($parts) === 3 && preg_match('/^[A-Z]{3}$/', $parts[0]) && is_numeric($parts[1])) {
                            $bulkEntry = [
                                'position' => $position,
                                
                                    'destination' => $parts[0],
                                    'weight' => (int)$parts[1],
                                    'cargo' => $parts[2],
                                // ],
                                'is_bulk' => true,
                            ];
                            
                            // Handle remarks in cargo field (e.g., BB.VR7)
                            if (isset($parts[2]) && str_contains($parts[2], '.')) {
                                $cargoParts = explode('.', $parts[2]);
                                $bulkEntry['bulk']['cargo'] = $cargoParts[0];
                                $bulkEntry['remarks'] = $cargoParts[1];
                            }
                            
                            $entry['ulds'][] = $bulkEntry;
                            continue;
                        }

                        // Standard ULD case without destination (e.g., MUC/66/BB/57/BF/66/BT.VR3)
                        if (count($parts) >= 4 && preg_match('/^[A-Z0-9]{3,}$/', $parts[0]) && is_numeric($parts[1])) {
                            $uld = [
                                'position' => $position,
                                'uld' => $parts[0],
                                'weight' => (int)$parts[1],
                                'cargo' => $parts[2] ?? null,
                                'is_bulk' => false,
                            ];

                            // If remarks exist after cargo
                            if (isset($parts[3])) {
                                $uld['remarks'] = implode('/', array_slice($parts, 3));
                            } elseif (isset($parts[2]) && str_contains($parts[2], '.')) {
                                $compParts = explode('.', $parts[2]);
                                $uld['cargo'] = $compParts[0];
                                $uld['remarks'] = $compParts[1];
                            }

                            $entry['ulds'][] = $uld;
                            continue;
                        }

                        // Bulk cargo multi-segment (e.g. -5/BU/109/BS/119/BT.VR351, -1/MUC/66/BB/57/BF/66/BT.VR3)
                        // Also handles complex patterns like -A/FCO/381/BT/65/D.VR1, -C/FCO/127/BJ/230/BT/141/BY/69/E.FKT/69.VR6
                        if (count($parts) >= 3 && (
                            // Pattern 1: Airport code followed by bulk segments (BOM/189/BS/119/BT.VR351)
                            (preg_match('/^[A-Z]{3}$/', $parts[0]) && is_numeric($parts[1]) && !preg_match('/^[A-Z0-9]{3,}$/', $parts[0])) ||
                            // Pattern 2: Direct bulk segments (FCO/381/BT/65/D.VR1)
                            (!preg_match('/^[A-Z0-9]{3,}$/', $parts[0]) && count($parts) >= 4) ||
                            // Pattern 3: Position 5 bulk cargo (BOM/189/BS/119/BT.VR351)
                            ($position == '5' && count($parts) >= 4)
                        )) {
                            $bulks = [];
                            $remarks = null;
                            $destination = null;

                            // Check if first part is a destination (3-letter airport code)
                            if (preg_match('/^[A-Z]{3}$/', $parts[0])) {
                                $destination = array_shift($parts);
                            }

                            // Check if last part contains remarks like BT.VR351 or 69.VR6
                            $lastPart = end($parts);
                            if (strpos($lastPart, '.') !== false) {
                                $last = array_pop($parts);
                                
                                // Handle numeric weight with remark (e.g., 69.VR6)
                                if (preg_match('/^(\d+)\.(.+)$/', $last, $remarkMatch)) {
                                    $parts[] = $remarkMatch[1]; // Add back the weight
                                    $remarks = $remarkMatch[2];
                                }
                                // Handle cargo type with remark (e.g., BT.VR351)
                                elseif (preg_match('/^([A-Z]+)\.(.+)$/', $last, $remarkMatch)) {
                                    $parts[] = $remarkMatch[1]; // Add back the cargo type
                                    $remarks = $remarkMatch[2];
                                }
                            }
                            
                            // Check if second to last part contains a dot (e.g., E.FKT before 69.VR6)
                            if (count($parts) >= 2) {
                                $secondLastPart = $parts[count($parts) - 2];
                                if (strpos($secondLastPart, '.') !== false) {
                                    // Remove the second to last part and parse it
                                    array_splice($parts, -2, 1);
                                    if (preg_match('/^([A-Z]+)\.([A-Z]+)$/', $secondLastPart, $cargoMatch)) {
                                        // Add back as separate cargo entries
                                        $parts[] = $cargoMatch[1]; // First cargof
                                        $parts[] = $cargoMatch[2]; // Second cargo (like FKT)
                                    }
                                }
                            }

                            // Group in pairs: WEIGHT / CARGO_TYPE
                            for ($i = 0; $i < count($parts); $i += 2) {
                                if (isset($parts[$i]) && isset($parts[$i+1])) {
                                    $bulks[] = [
                                        'cargo' => $parts[$i+1],
                                        'weight' => is_numeric($parts[$i]) ? (int)$parts[$i] : null,
                                        'destination' => $destination,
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
                        if (count($parts) >= 2 && is_numeric($parts[0])) {
                            $bulkEntry = [
                                'position' => $position,
                                'bulk' => [
                                    'weight' => (int)$parts[0],
                                    'cargo' => $parts[1],
                                ],
                                'is_bulk' => true,
                            ];
                            
                            // Handle remarks in cargo field (e.g., BB.VR7)
                            if (isset($parts[1]) && str_contains($parts[1], '.')) {
                                $cargoParts = explode('.', $parts[1]);
                                $bulkEntry['bulk']['cargo'] = $cargoParts[0];
                                $bulkEntry['remarks'] = $cargoParts[1];
                            }
                            
                            $entry['ulds'][] = $bulkEntry;
                            continue;
                        }

                        // Fallback: Standard ULD case for other patterns
                        $uld = [
                            'position' => $position,
                            'uld' => $parts[0] ?? null,
                            'weight' => isset($parts[2]) && is_numeric($parts[2]) ? (int)$parts[2] : null,
                            'cargo' => $parts[3] ?? null,
                            'is_bulk' => false,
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

            $result[] = $entry;
        }

        return $result;
    }
}
