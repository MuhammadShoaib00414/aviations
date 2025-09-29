<?php

namespace App\Http\Controllers;

use App\Models\Admin\Messages;
use App\Models\CpmParsedMessage;
use App\Models\CpmMessageDetails;
use App\Models\UCMMessage;
use App\Models\FlightSectorLdm;
use App\Libraries\LDMMessageParser;
use App\Libraries\CPMMessageParser;
use App\Libraries\UCMMessageParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\Flight;
use Carbon\Carbon;

/**
 * Aircraft Demo Controller
 * 
 * Handles aircraft cargo position manifest (CPM) display and related LDM/UCM 
 * data processing for aviation operations. Provides a visual representation 
 * of aircraft cargo compartments with real-time data from CPM and LDM messages.
 * 
 * Features:
 * - Dynamic cargo visualization with color-coded cargo types
 * - Position mapping for various aircraft configurations  
 * - Real-time weight updates from CPM and LDM data
 * - Support for ULD, bulk cargo, and mixed load types
 * - Compartment-based organization (CPT-1 through CPT-5)
 */
class AircraftCargoPositionController extends Controller
{
    /**
     * Display the CPM (Cargo Position Manifest) view with real data
     * 
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function showCPM(Request $request)
    {
        $currentMonth = Carbon::now()->format('Y-m');

        $flights = Flight::query()
            ->whereRaw("DATE_FORMAT(flight_datetime, '%Y-%m') = ?", [$currentMonth])
            ->whereHas('cpmMessages') // must have CPM
            ->whereHas('ldmMessages') // must have LDM
            ->with([
                'aircraft:id,iata_code',
                'messages' => function ($query) {
                    $query->select('id', 'flight_id', 'message_type')
                        ->whereIn('message_type', ['CPM', 'LDM']);
                }
            ])
            ->orderBy('flight_datetime', 'desc')
            ->select('id', 'flight_info', 'flight_datetime', 'aircraft_id')
            ->get();

        // Initialize empty flight data
        $flight_data = ['cpm' => []];
        
        // If flight_id is provided, get the flight data
        if ($request->has('flight_id') && $request->input('flight_id')) {
            $data = $this->getFlightData($request);
            
            // Check if the response is successful
            if ($data->getStatusCode() === 200) {
                // Decode JSON response into array
                $flight_data = json_decode($data->getContent(), true);
            }
        }

        return view('pages.apps.aircraft-cargo.aircraft-cargo-position', compact('flights', 'flight_data'));
    }






    /**
     * Get flight data including CPM and LDM information via API
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getFlightData(Request $request)
    {
        $flightId = $request->input('flight_id');

        if (!$flightId) {
            return response()->json(['error' => 'Flight ID is required'], 400);
        }

        try {
            // Get flight details
            $flight = Flight::with('aircraft')->find($flightId);

            if (!$flight) {
                return response()->json(['error' => 'Flight not found'], 404);
            }

            // Get CPM data
            $cpmData = $this->getCPMData($flightId);

            // Get LDM data
            $ldmData = $this->getLDMData($flightId);

            return response()->json([
                'success' => true,
                'flight' => [
                    'id' => $flight->id,
                    'flight_info' => $flight->flight_info,
                    'aircraft_reg' => $flight->aircraft->iata_code ?? 'N/A',
                    'flight_datetime' => Carbon::parse($flight->flight_datetime)->format('M d, Y H:i')
                ],
                'cpm' => $cpmData,
                'ldm' => $ldmData
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to retrieve flight data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get CPM data for a specific flight
     * 
     * @param int $flightId
     * @return array
     */
    // private function getCPMData($flightId)
    // {
    //     $cpmMessage = CpmParsedMessage::where('flight_id', $flightId)
    //         ->with('details')
    //         ->first();

    //     if (!$cpmMessage) {
    //         return [
    //             'exists' => false,
    //             'compartments' => [],
    //             'positions' => [],
    //             'total_weight' => 0
    //         ];
    //     }

    //     // Group details by compartment and create position mapping
    //     $compartments = [];
    //     $positions = [];
    //     $totalWeight = 0;

    //     foreach ($cpmMessage->details as $detail) {
    //         $compartmentNum = $this->getCompartmentNumber($detail->compartment ?? 'Unknown');
    //         $position = $detail->position;
    //         $weight = $detail->weight ?? 0;

    //         // Initialize compartment if not exists
    //         if (!isset($compartments[$compartmentNum])) {
    //             $compartments[$compartmentNum] = [
    //                 'weight' => 0,
    //                 'positions' => []
    //             ];
    //         }

    //         // Determine cargo type and color
    //         $cargoType = $this->determineCargoType($detail);

    //         // Add to compartment
    //         $compartments[$compartmentNum]['weight'] += $weight;
    //         $compartments[$compartmentNum]['positions'][] = [
    //             'position' => $position,
    //             'uld' => $detail->uld,
    //             'destination' => $detail->destination,
    //             'weight' => $weight,
    //             'status' => $detail->status,
    //             'remarks' => $detail->remarks,
    //             'cargo_type' => $cargoType,
    //             'is_bulk' => $detail->is_bulk ?? false
    //         ];

    //         // Create position mapping for visual grid
    //         $positions[$position] = [
    //             'compartment' => $compartmentNum,
    //             'uld' => $detail->uld,
    //             'destination' => $detail->destination,
    //             'weight' => $weight,
    //             'cargo_type' => $cargoType,
    //             'color_class' => $this->getColorClass($cargoType),
    //             'display_text' => $this->getDisplayText($detail),
    //             'is_bulk' => $detail->is_bulk ?? false,
    //             'status' => $detail->status,
    //             'remarks' => $detail->remarks
    //         ];

    //         $totalWeight += $weight;
    //     }

    //     return [
    //         'exists' => true,
    //         'compartments' => $compartments,
    //         'positions' => $positions,
    //         'total_weight' => $totalWeight,
    //         'flight_no' => $cpmMessage->flight_no,
    //         'airport' => $cpmMessage->airport
    //     ];
    // }
    private function getCPMData($flightId)
    {
        $cpmMessage = CpmParsedMessage::where('flight_id', $flightId)
            ->with('details')
            ->first();
    
        if (!$cpmMessage) {
            return [];
        }
    
        $cptData = [];
    
        foreach ($cpmMessage->details as $detail) {
            $position = $detail->position;
    
            // Extract numeric part of position (e.g., '11P' → 11)
            preg_match('/\d+/', $position, $matches);
            $positionNumber = isset($matches[0]) ? (int) $matches[0] : 0;
    
            // Map to CPT based on position ranges
            if ($position === "5") {
                $compartmentKey = 'CPT-5'; // bulk
            } elseif ($positionNumber >= 1 && $positionNumber <= 19) {
                $compartmentKey = 'CPT-1';
            } elseif ($positionNumber >= 20 && $positionNumber <= 29) {
                $compartmentKey = 'CPT-2';
            } elseif ($positionNumber >= 30 && $positionNumber <= 39) {
                $compartmentKey = 'CPT-3';
            } elseif ($positionNumber >= 40 && $positionNumber <= 49) {
                $compartmentKey = 'CPT-4';
            } elseif ($positionNumber >= 50 && $positionNumber <= 59) {
                $compartmentKey = 'CPT-5';
            } else {
                $compartmentKey = 'CPT-Unknown';
            }
    
            if (!isset($cptData[$compartmentKey])) {
                $cptData[$compartmentKey] = [
                    'weight_kgs' => 0,
                    'CPM' => 0,
                    'LDM' => 0,
                    'ulds' => [],
                    'uld_count' => 0 // <-- new field
                ];
            }
    
            $weight = $detail->weight ?? 0;
    
            $cptData[$compartmentKey]['weight_kgs'] += $weight;
            $cptData[$compartmentKey]['CPM'] += $weight;
            $cptData[$compartmentKey]['LDM'] += $weight;
    
            $cptData[$compartmentKey]['ulds'][] = [
                'position' => $position,
                'container' => $detail->uld,
                'weight_kgs' => $weight,
                'compartment' => $detail->compartment,
                'status' => $detail->status,
                'type' => $this->determineCargoType($detail)
            ];
        }
    
        // 🔥 Sort & Count ULDs
        foreach ($cptData as $compartmentKey => &$compartment) {
            // Sort by numeric position desc
            usort($compartment['ulds'], function ($a, $b) {
                preg_match('/\d+/', $a['position'], $aMatches);
                preg_match('/\d+/', $b['position'], $bMatches);
                $aNum = $aMatches[0] ?? 0;
                $bNum = $bMatches[0] ?? 0;
                return (int)$bNum <=> (int)$aNum;
            });
    
            // Count ULDs:
            // P positions count as 1, L+R pair count as 1
            $seen = [];
            $count = 0;
    
            foreach ($compartment['ulds'] as $uld) {
                $pos = $uld['position'];
    
                if (str_ends_with($pos, 'P')) {
                    // Each P position is a unique container
                    $count++;
                } elseif (preg_match('/(\d+)([LR])/', $pos, $m)) {
                    // L or R positions → group by number
                    $num = $m[1];
                    if (!isset($seen[$num])) {
                        $seen[$num] = true;
                        $count++;
                    }
                }elseif($pos == 5) {
                    // NIL or N positions → count as 0
                    $count = 1;
                } else {
                    // bulk (like position "5") → count separately
                    $count++;
                }
            }
    
            $compartment['uld_count'] = $count;
        }
        unset($compartment);
    
        return $cptData;
    }
    

    /**
     * Get compartment number from compartment string
     * 
     * @param string $compartmentStr
     * @return int
     */
    private function getCompartmentNumber($compartmentStr)
    {
        if (is_numeric($compartmentStr)) {
            return (int) $compartmentStr;
        }

        // Handle different compartment naming conventions
        $compartmentStr = strtoupper(trim($compartmentStr));

        // Extract number from string patterns like "CPT-1", "COMP1", etc.
        if (preg_match('/(\d+)/', $compartmentStr, $matches)) {
            return (int) $matches[1];
        }

        // Handle text-based compartment names
        switch ($compartmentStr) {
            case 'AFT':
            case 'REAR':
            case 'A':
                return 5;
            case 'BULK':
            case 'B':
                return 4;
            case 'CENTER':
            case 'CENTRE':
            case 'C':
                return 3;
            case 'FORWARD':
            case 'F':
                return 2;
            case 'NOSE':
            case 'FRONT':
            case 'N':
                return 1;
            default:
                return 0; // Unknown compartment
        }
    }

    /**
     * Determine cargo type from CPM detail
     * 
     * @param object $detail
     * @return string
     */
    private function determineCargoType($detail)
    {
        $uld = strtoupper($detail->uld ?? '');
        $remarks = strtoupper($detail->remarks ?? '');

        // Check for specific cargo types in ULD code or remarks
        if (strpos($uld, 'BAG') !== false || strpos($remarks, 'BAG') !== false) {
            return 'baggage';
        }

        if (strpos($uld, 'MAIL') !== false || strpos($remarks, 'MAIL') !== false) {
            return 'mail';
        }

        if (strpos($uld, 'CARGO') !== false || strpos($remarks, 'CARGO') !== false) {
            return 'cargo';
        }

        if ($detail->is_bulk) {
            return 'bulk';
        }

        // Default to cargo for ULD containers
        return 'cargo';
    }

    /**
     * Get CSS color class based on cargo type
     * 
     * @param string $cargoType
     * @return string
     */
    private function getColorClass($cargoType)
    {
        switch ($cargoType) {
            case 'baggage':
                return 'blue';
            case 'cargo':
                return 'green';
            case 'mail':
                return 'purple';
            case 'bulk':
                return 'lightgreen';
            case 'courier':
                return 'skyblue';
            case 'eic':
                return 'pink';
            case 'mixed':
                return 'caramel';
            default:
                return 'gray';
        }
    }

    /**
     * Get display text for position cell
     * 
     * @param object $detail
     * @return string
     */
    private function getDisplayText($detail)
    {
        if ($detail->status === 'NIL' || $detail->status === 'N') {
            return '-';
        }

        return $detail->uld ?? ($detail->weight ? $detail->weight . ' KGs' : '-');
    }

    /**
     * Reprocess a CPM message with the enhanced parser (for testing)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reprocessCpmMessage(Request $request)
    {
        $messageId = $request->input('message_id');

        if (!$messageId) {
            return response()->json(['error' => 'Message ID is required'], 400);
        }

        try {
            $message = \App\Models\Admin\Messages::find($messageId);

            if (!$message) {
                return response()->json(['error' => 'Message not found'], 404);
            }

            // Parse the message with enhanced parser
            $parser = new \App\Libraries\CPMMessageParser($message->message);
            $parsedData = $parser->parse();

            // Process and store the parsed data
            if ($message->flight_id) {
                CPMHandler($parsedData, $message, $message->message, $message->flight_id);
            }

            return response()->json([
                'success' => true,
                'message' => 'CPM message reprocessed successfully',
                'parsed_data' => $parsedData,
                'flight_id' => $message->flight_id
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to reprocess message: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get LDM data for a specific flight
     * 
     * @param int $flightId
     * @return array
     */
    private function getLDMData($flightId)
    {
        $ldmData = FlightSectorLdm::where('flight_id', $flightId)
            ->with('arrivalAirport:id,iata_code,name')
            ->first();

        if (!$ldmData) {
            return [
                'exists' => false,
                'compartments' => []
            ];
        }

        $compartments = [];

        // Map compartment weights from LDM data
        for ($i = 1; $i <= 5; $i++) {
            $weightField = "cmp_{$i}_wt";
            $weight = $ldmData->$weightField ?? 0;

            if ($weight > 0) {
                $compartments[$i] = [
                    'weight' => $weight,
                    'type' => 'LDM'
                ];
            }
        }

        return [
            'exists' => true,
            'compartments' => $compartments,
            'total_weight' => $ldmData->cmp_total_wt ?? 0,
            'arrival_airport' => $ldmData->arrivalAirport->iata_code ?? 'N/A',
            'passenger_data' => [
                'pax_adults' => $ldmData->pax_adults_actual,
                'pax_children' => $ldmData->pax_ch_actual,
                'pax_infants' => $ldmData->pax_inf_actual,
                'pax_male' => $ldmData->pax_m_actual,
                'pax_female' => $ldmData->pax_f_actual
            ],
            'cargo_data' => [
                'baggage' => $ldmData->baggage,
                'baggage_pcs' => $ldmData->baggage_pcs,
                'cargo' => $ldmData->cargo,
                'cargo_pcs' => $ldmData->cargo_pcs,
                'mail' => $ldmData->mail,
                'mail_pcs' => $ldmData->mail_pcs
            ]
        ];
    }


}
