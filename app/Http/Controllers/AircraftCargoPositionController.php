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
use Illuminate\Support\Facades\Log;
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
        $flights = $this->getAvailableFlights();
       
        $flight_data = ['cpm' => []];
        $cpm_data = null;
        $iframeSrc = null;
        $seatMapHtml = null;

        // Process flight-specific data if flight_id is provided
        if ($request->has('flight_id') && $request->input('flight_id')) {
            $flightId = $request->input('flight_id');

            // Get flight cargo data
            $flight_data = $this->getFlightCargoData($request);

            // Get CPM parsed message
            $cpm_data = $this->getCpmParsedMessage($flightId);

            // Get seat map iframe source
            $iframeSrc = $this->getSeatMapIframeSrc($flightId);           
        }
        $flightdata = null;
        if ($request->has('flight_id') && $request->input('flight_id')) {
          $flightdata = Flight::select('id', 'airline_id', 'aircraft_type_id')
        ->with(['airline:id,name', 'aircraftType:id,name'])
        ->find($request->input('flight_id'));
        }

        return view('pages.apps.aircraft-cargo.aircraft-cargo-position', compact(
            'flights',
            'flight_data',
            'cpm_data',
            'seatMapHtml',
            'iframeSrc',
            'flightdata'
        ));
    }

    /**
     * Get available flights with CPM messages from previous and current month
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getAvailableFlights()
    {
        $previousMonth = Carbon::now()->subMonth()->format('Y-m');
        $currentMonth = Carbon::now()->format('Y-m');

        return Flight::query()
            ->where(function ($query) use ($previousMonth, $currentMonth) {
                $query->whereRaw("DATE_FORMAT(flight_datetime, '%Y-%m') = ?", [$previousMonth])
                    ->orWhereRaw("DATE_FORMAT(flight_datetime, '%Y-%m') = ?", [$currentMonth]);
            })
            ->whereHas('cpmMessages')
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
    }

    /**
     * Get flight cargo data
     * 
     * @param Request $request
     * @return array
     */
    private function getFlightCargoData(Request $request)
    {
        $data = $this->getFlightData($request);

        if ($data->getStatusCode() === 200) {
            return json_decode($data->getContent(), true);
        }

        return ['cpm' => []];
    }

    /**
     * Get CPM parsed message for a flight
     * 
     * @param int $flightId
     * @return CpmParsedMessage|null
     */
    private function getCpmParsedMessage($flightId)
    {
        return CpmParsedMessage::where('flight_id', $flightId)
            ->with([
                'details',
                'flight.messages' => function ($query) {
                    $query->where('message_type', 'CPM');
                }
            ])
            ->first();
    }

    /**
     * Get seat map iframe source for a flight
     * 
     * @param int $flightId
     * @return string|null
     */
    private function getSeatMapIframeSrc($flightId)
    {
        try {
            $flight = Flight::select('id', 'airline_id', 'aircraft_type_id')
                ->with(['airline:id,name', 'aircraftType:id,name'])
                ->find($flightId);

            if (!$flight || !$flight->airline || !$flight->aircraftType) {
                return null;
            }

            $airlineName = trim($flight->airline->name);
            $aircraftName = trim($flight->aircraftType->name);

            if ($airlineName == 'TUI fly Deutschland') {
                $airlineName = 'TUI fly (germany)';
            }
            // Get airline URL from seatmaps.com
            $airlineUrl = $this->findAirlineUrl($airlineName);

            if (!$airlineUrl) {
                return null;
            }

            // Get aircraft URL from airline page
            $aircraftUrl = $this->findAircraftUrl($airlineUrl, $aircraftName);
            // dd($aircraftUrl);
            if (!$aircraftUrl) {
                return null;
            }

            // Extract plane ID and construct iframe URL
            return $this->extractSeatMapUrl($aircraftUrl);

        } catch (\Exception $e) {
            Log::error("Error fetching seat map: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Find airline URL on seatmaps.com
     * 
     * @param string $airlineName
     * @return string|null
     */
    private function findAirlineUrl($airlineName)
    {
        $html = $this->curlGet('https://seatmaps.com/airlines/');

        if (!$html) {
            return null;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $nodes = $xpath->query("//div[contains(@class, 'content-items')]//a");

        foreach ($nodes as $node) {
            $title = trim($node->getAttribute('title'));
            $href = $node->getAttribute('href');

            if (strcasecmp($title, $airlineName) === 0) {
                return 'https://seatmaps.com' . $href;
            }
        }

        return null;
    }

    /**
     * Find aircraft URL on airline page
     * 
     * @param string $airlineUrl
     * @param string $aircraftName
     * @return string|null
     */
    private function findAircraftUrl($airlineUrl, $aircraftName)
    {
        $html = $this->curlGet($airlineUrl);

        if (!$html) {
            return null;
        }

        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML($html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $aircraftNodes = $xpath->query("//div[contains(@class, 'tabs-content')]//ul/li/a");

        foreach ($aircraftNodes as $aircraftNode) {
            // $title = trim($aircraftNode->getAttribute('title'));

            // $href = $aircraftNode->getAttribute('href');

            // if (stripos($title, $aircraftName) !== false) {
            //     return 'https://seatmaps.com' . $href;
            // }

            $title = trim($aircraftNode->getAttribute('title'));
            $href = $aircraftNode->getAttribute('href');

            // // First check for exact match
            // if (stripos($title, $aircraftName) !== false) {
            //     return 'https://seatmaps.com' . $href;
            // }

            // // If no exact match, try partial family match (e.g. Airbus A220-100 vs Airbus A220-103)
            // $aircraftBase = preg_replace('/\-\d+$/', '-', $aircraftName); // Remove number part after '-'
            // if (stripos($title, $aircraftBase) !== false) {
            //     return 'https://seatmaps.com' . $href;
            // }
            // 1. Exact match

            // 1. Exact match
            if (stripos($title, $aircraftName) !== false) {
                return 'https://seatmaps.com' . $href;
            }

            // 2. Match base model (e.g. Airbus A320 vs Airbus A320-272N)
            $aircraftBase = preg_replace('/\-\d+.*/', '', $aircraftName); // Remove suffix like -272N
            if (stripos($title, trim($aircraftBase)) !== false) {
                return 'https://seatmaps.com' . $href;
            }

            // 3. Handle variations like “Boeing 737-800 Winglets” → “Boeing 737-800”
            preg_match('/([A-Za-z\s]+\d{3,4}[\-\d]*)/', $aircraftName, $matches);
            if (!empty($matches[1]) && stripos($title, trim($matches[1])) !== false) {
                return 'https://seatmaps.com' . $href;
            }

        }

        return null;
    }

    /**
     * Extract seat map URL from aircraft page
     * 
     * @param string $aircraftUrl
     * @return string|null
     */
    private function extractSeatMapUrl($aircraftUrl)
    {
        $html = $this->curlGet($aircraftUrl);

        if (!$html) {
            return null;
        }

        $planeId = $this->extractPlaneId($html);

        if ($planeId) {
            return "https://seatmaps.com/seatmaps/{$planeId}.html?seatbar=hide&tooltip_on_hover=true";
        }

        return null;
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
            // dd($cpmData);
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
                return (int) $bNum <=> (int) $aNum;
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
                } elseif ($pos == 5) {
                    // NIL or N positions → count as 0
                    $count = 1;
                } else {
                    // bulk (like position "5") → count separately
                    $count++;
                }
            }

            $compartment['uld_count'] = $count;
        }
        unset($compartment); // break reference

        // Add +1 to first and last compartment uld_count
        if (!empty($cptData)) {
            $firstKey = array_key_first($cptData);
            $lastKey = array_key_last($cptData);

            $cptData[$firstKey]['uld_count'] += 1;
            if ($lastKey !== $firstKey) {
                $cptData[$lastKey]['uld_count'] += 1;
            }
        }
        unset($compartment);

        // ✅ Ensure CPT-5 exists even if no ULDs mapped there
        if (!isset($cptData['CPT-5'])) {
            $cptData['CPT-5'] = [
                'weight_kgs' => 0,
                'CPM' => 0,
                'LDM' => 0,
                'ulds' => [
                    [
                        "position" => "6",
                        "container" => "",
                        "weight_kgs" => 0,
                        "compartment" => "NIL",
                        "status" => null,
                        "type" => "cargo"
                    ]
                ],
                'uld_count' => 2
            ];
        }
        // Calculate total CPM weight
        $totalCpmWeight = 0;
        foreach ($cptData as $compartment) {
            $totalCpmWeight += $compartment['CPM'];
        }

        return [
            'compartments' => $cptData,
            'total_weight' => $totalCpmWeight
        ];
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
            $message = Messages::find($messageId);

            if (!$message) {
                return response()->json(['error' => 'Message not found'], 404);
            }

            // Parse the message with enhanced parser
            $parser = new CPMMessageParser($message->message);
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

    public function scrape(Request $request)
    {
        $url = 'https://seatmaps.com/airlines/a3-aegean-airlines/atr-72-600/';
        $html = $this->curlGet($url);

        if (!$html) {
            return response()->json(['error' => 'Could not fetch HTML'], 500);
        }

        // Extract the part with class="tabs-content"
        $tabsContentHtml = $this->extractTabsContent($html);

        return response()->json([
            'tabs_content' => $tabsContentHtml,
        ]);
    }

    protected function curlGet(string $url): ?string
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        // set a user agent (some sites block default UA)
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; MyScraper/1.0)');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // optional: follow redirects
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        // optional: set timeout
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $result = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($result === false) {
            Log::error("cURL error: {$err}");
            return null;
        }
        return $result;
    }

    /**
     * Extract plane ID from data-plane-id attribute
     * 
     * @param string $html
     * @return string|null
     */
    protected function extractPlaneId(string $html): ?string
    {
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        // Search for div with class containing 'embed-seat-map-close-btn' and data-plane-id attribute
        $nodes = $xpath->query("//div[contains(@class, 'embed-seat-map-close-btn')][@data-plane-id]");

        if ($nodes->length === 0) {
            return null;
        }

        $node = $nodes->item(0);
        return $node->getAttribute('data-plane-id');
    }

    /**
     * Extract iframe src attribute from HTML
     * 
     * @param string $html
     * @return string|null
     */
    protected function extractIframeSrc(string $html): ?string
    {
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        $nodes = $xpath->query("//iframe[@id='seat-map-iframe']");

        if ($nodes->length === 0) {
            return null;
        }

        $iframe = $nodes->item(0);
        return $iframe->getAttribute('src');
    }

    /**
     * Extract tabs content section from HTML
     * 
     * @param string $html
     * @return string|null
     */
    protected function extractTabsContent(string $html): ?string
    {

        // Option A: Use DOMDocument + DOMXPath
        libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        $doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $xpath = new \DOMXPath($doc);
        // select by class "tabs-content"
        // $nodes = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' tabs-content ' , ' ' , ' tabs-content-left ')]");
        $nodes = $xpath->query("//iframe[@id='seat-map-iframe']");


        if ($nodes->length === 0) {
            return null;
        }

        // If multiple, you can loop; here, just return first
        $node = $nodes->item(0);

        // Get the inner HTML of that node
        $innerHtml = '';
        foreach ($node->childNodes as $child) {
            $innerHtml .= $doc->saveHTML($child);
        }

        return $innerHtml;
    }


}
