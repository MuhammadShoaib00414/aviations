<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

use Carbon\Carbon;
use Illuminate\Support\Str;

class LirParserService
{
    /**
     * Parse LIR message text and return structured data
     *
     * @param string $lirText
     * @return array
     */
    public function parse(string $lirText): array
    {
        $lines = explode("\n", $lirText);
        
        $messageData = $this->parseHeaderInfo($lines);
        $compartmentsData = $this->parseCompartments($lines);
        
        return [
            'message' => $messageData,
            'compartments' => $compartmentsData
        ];
    }

    /**
     * Parse header information from LIR message
     *
     * @param array $lines
     * @return array
     */
    private function parseHeaderInfo(array $lines): array
    {
        $headerData = [
            'from' => '',
            'to' => '',
            'flight_no' => '',
            'aircraft_reg' => '',
            'aircraft_type' => '',
            'date' => null,
            'time' => null,
            'cargo' => 0,
            'mail' => 0,
            'courier' => 0,
            'military' => 0,
            'baggage' => 0,
            'business_class' => 0,
            'premium_economy' => 0,
            'economy_class' => 0,
            'dangerous_goods' => false,
            'special_instructions' => '',
            'prepared_by' => '',
            'phone' => '',
            'licence' => '',
        ];

        $foundFromToFlight = false;
        
        foreach ($lines as $index => $line) {
            $line = trim($line);
            
            // Parse FROM/TO FLIGHT line - look for the line after "FROM/TO FLIGHT"
            if (strpos($line, 'FROM/TO FLIGHT') !== false) {
                $foundFromToFlight = true;
                continue;
            }
            
            // Parse the flight details line (immediately after FROM/TO FLIGHT)
            if ($foundFromToFlight && !empty($line) && strpos($line, 'AIRCRAFT TYPE') === false && strpos($line, 'PLANNED LOAD') === false) {
                $parts = preg_split('/\s+/', trim($line));
                if (count($parts) >= 6) {
                    $headerData['from'] = $parts[0] ?? '';
                    $headerData['to'] = $parts[1] ?? '';
                    $headerData['flight_no'] = $parts[2] ?? '';
                    $headerData['aircraft_reg'] = $parts[3] ?? '';
                    $headerData['aircraft_type'] = $parts[4] ?? '';
                    
                    // Parse date
                    $dateString = $parts[5] ?? '';
                    if ($dateString) {
                        $year = substr($dateString, -2);
                        $fourDigitYear = '20' . $year;
                        $dateString = substr($dateString, 0, -2) . $fourDigitYear;
                        try {
                            $date = Carbon::createFromFormat('dMY', $dateString);
                            $headerData['date'] = $date->format('Y-m-d');
                        } catch (\Exception $e) {
                            $headerData['date'] = null;
                        }
                    }
                    
                    $headerData['time'] = $parts[6] ?? '';
                }
                $foundFromToFlight = false; // Reset flag after processing
            }
            
            // Parse planned joining load
            if (strpos($line, 'PLANNED JOINING LOAD') !== false) {
                $nextLine = $this->getNextLine($lines, $line);
                if ($nextLine) {
                    // Parse load information like "MAD   J 6     W 0     Y 151   C 675   M 0     B 1521"
                    if (preg_match('/J\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['business_class'] = (int) $matches[1];
                    }
                    if (preg_match('/W\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['premium_economy'] = (int) $matches[1];
                    }
                    if (preg_match('/Y\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['economy_class'] = (int) $matches[1];
                    }
                    if (preg_match('/C\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['cargo'] = (int) $matches[1];
                    }
                    if (preg_match('/M\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['mail'] = (int) $matches[1];
                    }
                    if (preg_match('/B\s+(\d+)/', $nextLine, $matches)) {
                        $headerData['baggage'] = (int) $matches[1];
                    }
                }
            }
            
            // Parse prepared by information
            if (strpos($line, 'PREPARED BY') !== false) {
                $headerData['prepared_by'] = trim(str_replace('PREPARED BY', '', $line));
            }
            
            // Parse prepared by from the header line
            if (strpos($line, 'LOADING INSTRUCTION/REPORT') !== false) {
                $nextLine = $this->getNextLine($lines, $line);
                if ($nextLine && strpos($nextLine, 'ALL WEIGHTS IN KG') !== false) {
                    $parts = preg_split('/\s+/', trim($nextLine));
                    if (count($parts) >= 5) {
                        $headerData['prepared_by'] = $parts[2] . ' ' . $parts[3] . ' ' . $parts[4];
                    }
                }
            }
            
            // Parse phone
            if (strpos($line, 'PHONE') !== false) {
                $headerData['phone'] = trim(str_replace('PHONE', '', $line));
            }
            
            // Parse licence
            if (strpos($line, 'LICENCE') !== false) {
                $headerData['licence'] = trim(str_replace('LICENCE', '', $line));
            }
        }
        
                 // Parse special instructions (SI section) - only the actual SI content
         $specialInstructions = [];
         $inSpecialInstructions = false;
         
         foreach ($lines as $line) {
             $line = trim($line);
             
             if (strpos($line, 'SI') !== false && strpos($line, 'SI NOTOC:') === false) {
                 $inSpecialInstructions = true;
                 continue;
             }
             
             if ($inSpecialInstructions && !empty($line)) {
                 // Stop at any line that indicates we're out of SI section
                 if (strpos($line, 'PRINT NAME') !== false || 
                     strpos($line, 'SIGNATURE') !== false ||
                     strpos($line, 'THIS AIRCRAFT HAS BEEN LOADED') !== false ||
                     strpos($line, 'CPT') !== false ||
                     strpos($line, 'LOCN JOIN/TRAN') !== false) {
                     break;
                 }
                 $specialInstructions[] = $line;
             }
         }
         
         $headerData['special_instructions'] = implode(' ', $specialInstructions);
        
        return $headerData;
    }

    /**
     * Parse compartments from LIR message
     *
     * @param array $lines
     * @return array
     */
    public function parseCompartments(array $lines): array
    {
        $compartments = [];
        
        // Split into CPT blocks
        preg_match_all('/CPT\s+\d+.*?(?=(?:CPT\s+\d+|$))/s', implode("\n", $lines), $blocks);
    
        foreach ($blocks[0] as $block) {
    
            // Get compartment number + max weight
            preg_match('/CPT\s+(\d+)\s+MAX\s+(\d+)/', $block, $header);
            $compartmentNo = $header[1] ?? null;
            $maxWeight     = isset($header[2]) ? (int)$header[2] : null;
    
            // Check NIL
            if (preg_match('/NO FIT|NIL/', $block)) {
                $compartments[] = [
                    'compartment_no' => $compartmentNo,
                    'position'       => null,
                    'max_weight'     => $maxWeight,
                    'uld_code'       => null,
                    'onload_airport' => null,
                    'cargo_type'     => 'NIL',
                    'weight'         => 0,
                    'pieces'         => 0,
                ];
                continue;
            }
    
            // Extract ULD codes + onload info
            preg_match_all('/:([0-9]+)\s+([A-Z0-9]+)\*/', $block, $uldMatches, PREG_SET_ORDER);
            preg_match_all('/:ONLOAD:\s+([A-Z]{3})\s+([A-Z0-9]+)?\s*\/?\s*(\d+)?\/?(\d+)?PCS?\*/',
                $block, $onloadMatches, PREG_SET_ORDER);
    
            foreach ($onloadMatches as $i => $match) {
                $compartments[] = [
                    'compartment_no' => $compartmentNo,
                    'position'       => null,
                    'max_weight'     => $maxWeight,
                    'uld_code'       => $uldMatches[$i][2] ?? null,
                    'onload_airport' => $match[1] ?? null,
                    'cargo_type'     => $match[2] ?? null,
                    'weight'         => isset($match[3]) ? (int)$match[3] : null,
                    'pieces'         => isset($match[4]) ? (int)$match[4] : null,
                ];
            }
        }
    // dd($compartments);
        return $compartments;
    }
    

    /**
     * Find the ONLOAD line for a given ULD line and parse weight/pieces from next line
     *
     * @param array $lines
     * @param string $uldLine
     * @return array|null
     */
    private function findOnloadLine(array $lines, string $uldLine): ?array
    {
        $uldIndex = array_search($uldLine, $lines);
        if ($uldIndex === false) {
            return null;
        }
        
        // Look for ONLOAD line in the next few lines
        for ($i = $uldIndex + 1; $i < min($uldIndex + 5, count($lines)); $i++) {
            if (strpos($lines[$i], 'ONLOAD:') !== false) {
                $onloadLine = trim($lines[$i]);
                $onloadData = $this->parseOnloadLine($onloadLine);
                
                // Check if weight/pieces are on the next line (like "467/28PCS*")
                if ($i + 1 < count($lines)) {
                    $nextLine = trim($lines[$i + 1]);
                    if (preg_match('/^\s*(\d+)\/(\d+)PCS/', $nextLine, $matches)) {
                        $onloadData['weight'] = (float) $matches[1];
                        $onloadData['pieces'] = (int) $matches[2];
                    }
                }
                
                return $onloadData;
            }
        }
        
        return null;
    }

    /**
     * Parse ONLOAD line like ":ONLOAD: LHR X/84" or ":ONLOAD: LHR BM/" with weight/pieces on next line
     *
     * @param string $onloadLine
     * @return array|null
     */
    private function parseOnloadLine(string $onloadLine): ?array
    {
        // Remove ":ONLOAD:" prefix
        $onloadLine = str_replace(':ONLOAD:', '', $onloadLine);
        $onloadLine = trim($onloadLine);
        
        // Parse pattern like "LHR X/84" (simple format)
        if (preg_match('/^([A-Z]{3})\s+([A-Z]+)\/(\d+)$/', $onloadLine, $matches)) {
            return [
                'airport' => $matches[1],
                'cargo_type' => $matches[2],
                'weight' => 0, // No weight in this format
                'pieces' => (int) $matches[3],
            ];
        }
        
        // Parse pattern like "LHR BM/" (weight/pieces on next line)
        if (preg_match('/^([A-Z]{3})\s+([A-Z\s]+)\/$/', $onloadLine, $matches)) {
            return [
                'airport' => $matches[1],
                'cargo_type' => trim($matches[2]),
                'weight' => 0, // Will be filled by findOnloadLine
                'pieces' => 0, // Will be filled by findOnloadLine
            ];
        }
        
        // Parse pattern like "LHR BT R/" (with space in cargo type)
        if (preg_match('/^([A-Z]{3})\s+([A-Z\s]+)\/$/', $onloadLine, $matches)) {
            return [
                'airport' => $matches[1],
                'cargo_type' => trim($matches[2]),
                'weight' => 0,
                'pieces' => 0,
            ];
        }
        
        return null;
    }

    /**
     * Get the next line after a specific line
     *
     * @param array $lines
     * @param string $searchLine
     * @return string|null
     */
    private function getNextLine(array $lines, string $searchLine): ?string
    {
        $searchLine = trim($searchLine);
        foreach ($lines as $index => $line) {
            if (trim($line) === $searchLine && isset($lines[$index + 1])) {
                return trim($lines[$index + 1]);
            }
        }
        return null;
    }

    /**
     * Test method to verify parsing functionality
     *
     * @return array
     */
    public function testParse(): array
    {
        $sampleLirText = "LOADING INSTRUCTION/REPORT  PREPARED BY LINH TRANG DAO   EDNO
ALL WEIGHTS IN KG                                           2
FROM/TO FLIGHT  A/C REG   VERSION   GATE TARMAC   DATE     TIME
STR LHR BA919   GDBCF     A319-131                20JUN25  1134
PAGE 1
PLANNED JOINING LOAD
LHR    C 8      M 84     C 0      M 0      B 946    
JOINING SPECS:   SEE SUMMARY
TRANSIT SPECS:   SEE SUMMARY
RELOADS:         
                                                         ACTUAL
                                                         PIECES
LOADING INSTRUCTION                                      WEIGHT
***************************************************************
CPT 1     MAX 02268
:11  AKH2BA*                                           :      D
:ONLOAD: LHR X/84                                      :      O
:SPECS: NONE                                           :      O
:REPORT:                                               :      D
---------------------------------------------------------------
:12                                                    :       
:NO FIT                                                :       
:                                                      :       
:                                          CPT  1 TOTAL:       
***************************************************************
CPT 4     MAX 02268
:41  AKH1BA*                                           :       
:ONLOAD: LHR BM/                                       :       
:            467/28PCS*                                :       
:SPECS: NONE                                           :       
:REPORT:                                               :       
---------------------------------------------------------------
:42  AKH3BA*                                           :      D
:ONLOAD: LHR BT R/                                     :      O
:            424/22PCS*                                :      O
:SPECS: NONE                                           :      O
:REPORT:                                   CPT  4 TOTAL:       
***************************************************************
CPT 5     MAX 01497
:51       MAX 01497                                    :       
:ONLOAD: LHR BM R/                                     :       
:            55/4PCS*                                  :       
:SPECS: NONE                                           :       
:REPORT:                                   CPT  5 TOTAL:       
***************************************************************
NO SPECIAL LOAD/DANGEROUS GOODS
SI NOTOC: NO
PREPARED BY LINH TRANG/DAO 44 20856 41074
LICENCE OSR074
REVISED LIR D/T REQUEST
** DO NOT USE BULK (CPT 5) UNLESS A ULD IS LOADED IN POS 42 **";

        return $this->parse($sampleLirText);
    }
}
