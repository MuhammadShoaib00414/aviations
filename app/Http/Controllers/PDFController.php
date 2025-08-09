<?php

namespace App\Http\Controllers;

use App\Models\Admin\Flight;
use App\Models\CpmParsedMessage;
use App\Models\CRFFlight;
use App\Models\MovementMessage;
use App\Models\UCMMessage;
use App\Models\UCMUldMovement;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Services\FlightDataService;
// use Spatie\PdfToText\Pdf;
// use App\Models\FlightCommPDF;
use App\Models\TRC;
use App\Models\Admin\Messages;
use App\Models\FlightCommPDF;
use App\Models\Messages as ModelsMessages;
use App\Models\Psm;
use App\Models\PsmDetail;
use Spatie\PdfToImage\Pdf;
use TesseractOCR;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Illuminate\Log\Logger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\ZoneSeating;


class PDFController extends Controller
{

    protected $flightDataService;

    public function __construct(FlightDataService $flightDataService)
    {
        $this->flightDataService = $flightDataService;
    }

    public function index()
    {

        $appUrl = env('APP_URL');
       
        if ($appUrl == 'https://staging.avsysdev.com') {
            $flightCommPDFs = FlightCommPDF::latest()->limit(1)->get();
            return view('pages.apps.hr-module.staff-roaster.upload-pdf', compact('flightCommPDFs'));
        }
    }

    public function upload(Request $request)
    {

        // Validate the uploaded file
        // $request->validate([
        //     'pdf_file' => 'required|mimes:pdf|max:2048', // Ensure it's a PDF with a max size of 2MB
        // ]);

        // if ($request->hasFile('pdf_file')) {
        // Get the file
        $file = $request->file('pdf_file');

        // Define the destination path in the public directory
        $destinationPath = public_path('pdf'); // e.g., public/uploads

        // Ensure the directory exists
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Generate a unique name for the file
        $fileName = time() . '_' . $file->getClientOriginalName();

        // Move the file to the public/uploads directory
        $filePath = $file->move($destinationPath, $fileName);

        // Call processPDF with the file path
        $this->processPDF($filePath);

        // Return success response
        return back()->with('success', 'PDF uploaded and processed');
        // } else {
        //     return back()->withErrors(['pdf_file' => 'File upload failed.']);
        // }
    }



    // public function readPDFGeneric()
    // {

    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/2.pdf'); 
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/3.pdf');
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/4.pdf'); 
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/5.pdf');  //  (inprogress)
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/6.pdf'); //(inprogress)
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/7.pdf'); 
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/8.pdf'); //(inprogress)
    //     $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/9.pdf');

    //     $parser = new Parser();
    //     $pdf = $parser->parseFile($filePath);
    //     $text = $pdf->getText();
    //     if (strpos($text, 'L O A D S H E E T') !== false || strpos($text, 'LOADSHEET') !== false) {
    //         $data = $this->flightDataService->ParseFlightData($text);
    //         return response()->json($data);
    //     }
    //     if (strpos($text, 'Loadsheet Info') !== false) {
    //         $data = $this->flightDataService->parseLoadSheetInfo($text);
    //           return response()->json($data);
    //         // $data = $this->parseLoadSheetInfo($text);
    //         // Return the parsed data as JSON
    //         // return response()->json($data);
    //     }
    //     // Return error response if "L O A D S H E E T" is not found
    //     return response()->json(['error' => 'L O A D S H E E T not found'], 404);
    // }
    // Ensure you have a FlightComm model

    public function saveFlightData(array $flightData)
    {
        // dd($flightData);
        $flightData = array_filter($flightData);
        // Check if flight_id exists
        if (!empty($flightData['flight_id'])) {
            // Try to find existing FlightCommPDF record
            $existingRecord = FlightCommPDF::where('flight_id', $flightData['flight_id'])->first();
            $UpdateFlight = Flight::where('id', $flightData['flight_id'])->first();

            $UpdateFlight['crew'] = $flightData['crew'] ?? null;
            $UpdateFlight->save();

            if ($existingRecord) {
                // Update existing record
                $existingRecord->update($flightData);
                $existingRecord;
            } else {
                // Create new record
                FlightCommPDF::create($flightData);
            }

            // Map the relevant data for TRC table
            $trcData = [
                'flight_id' => $flightData['flight_id'],
                'pantry' => $flightData['smlaa_pantry_code'] ?? null,
                'crew' => $flightData['crew'] ?? null,
                'dow' => $flightData['dry_operating_weight'] ?? null,
                'doi_trc' => $flightData['doi'] ?? null,
                'mtow' => $flightData['mtow'] ?? null,
                'rtow' => null, // Not found in FlightCommPDF data
                'eet' => $flightData['eet'] ?? null,
                'taxi' => $flightData['taxi_fuel'] ?? null,
                'tof_fuel' => $flightData['take_off_fuel'] ?? null,
                'trip' => $flightData['trip_fuel'] ?? null
            ];

            // Try to find existing TRC record
            $trc = TRC::where('flight_id', $flightData['flight_id'])->first();

            if ($trc) {
                // Update existing record
                $trc->update(array_filter($trcData));
            } else {
                // Create new record
                TRC::create(array_filter($trcData));
            }

            $zoneData = [
                'flight_id' => $flightData['flight_id'],
                'oa' => $flightData['zone_seat_a'] ?? null,
                'ob' => $flightData['zone_seat_b'] ?? null,
                'oc' => $flightData['zone_seat_c'] ?? null,
            ];

            $zone = ZoneSeating::where('flight_id', $flightData['flight_id'])->first();
            if ($zone) {
                $zone->update(array_filter($zoneData));
            } else {
                ZoneSeating::create($zoneData);
            }


            return back()->with('success', 'Flight data saved and updated successfully');
        }

        // If no flight_id, create new FlightCommPDF record without TRC
        FlightCommPDF::create($flightData);
        return back()->with('success', 'Flight data saved without flight ID');
    }
    public function processPDF($pdfFilePath, $flight_id = null)
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfFilePath);
        $pdfText = $pdf->getText();

        if ($pdfText == null) {
            $extractor = new FlightDataService();
            $outputPdf = storage_path('app/converted_text_based.pdf');
            $extractedText = $extractor->convertImagePdfToTextPdf($pdfFilePath, $outputPdf);
            return response()->json([
                'text' => $extractedText ?: 'No text could be extracted. The PDF may contain unreadable images.',
            ]);
        }
        // Get flight information if flight_id is provided
        if ($flight_id) {
            $flight = Flight::find($flight_id);
            if (!$flight) {
                return response()->json([
                    'error' => true,
                    'message' => 'Flight not found'
                ], 404);
            }
        }

        if ($this->containsLoadsheetHeader($pdfText)) {
            $parsedData = $this->flightDataService->parseFlightData($pdfText);


            // Check if flight info matches
            if ($flight_id) {
                $validation = $this->validateFlightInfo($parsedData, $flight);
                if (!$validation['valid']) {
                    return response()->json([
                        'error' => true,
                        'message' => $validation['message']
                    ], 400);
                }
                $parsedData['flight_id'] = $flight_id;
            }

            $this->saveFlightData($parsedData);
            return response()->json($parsedData);
        }

        if ($this->containsLoadsheetInfo($pdfText)) {
            $parsedData = $this->flightDataService->parseLoadSheetInfo($pdfText);

            // Check if flight info matches
            if ($flight_id) {
                $validation = $this->validateFlightInfo($parsedData, $flight);
                if (!$validation['valid']) {
                    return response()->json([
                        'error' => true,
                        'message' => $validation['message']
                    ], 400);
                }
                $parsedData['flight_id'] = $flight_id;
            }

            $this->saveFlightData($parsedData);
            return response()->json($parsedData);
        }

        if ($this->containsLoadinginstruction($pdfText)) {
            $parsedData = $this->flightDataService->parseLoadinginstruction($pdfText);

            // Check if flight info matches
            if ($flight_id) {
                $validation = $this->validateFlightInfo($parsedData, $flight);
                if (!$validation['valid']) {
                    return response()->json([
                        'error' => true,
                        'message' => $validation['message']
                    ], 400);
                }
                $parsedData['flight_id'] = $flight_id;
            }

            $this->saveFlightData($parsedData);
            return response()->json($parsedData);
        }

        return back()->with('error', 'LOADING INSTRUCTION/REPORT not found');
        // return response()->json(['error' => 'L O A D S H E E T not found'], 404);
    }



    private function containsLoadsheetHeader($text)
    {
        return strpos($text, 'L O A D S H E E T') !== false || strpos($text, 'LOADSHEET') !== false;
    }

    private function containsLoadsheetInfo($text)
    {

        return strpos($text, 'Loadsheet Info') !== false;
    }


    public function testReadPdf(Request $request)
    {
        $parsedData = $this->flightDataService->readPDFTest();
        return $parsedData;
    }

    private function containsLoadinginstruction($text)
    {
        return strpos($text, 'LOADING') !== false && strpos($text, 'INSTRUCTION/REPORT') !== false;

        // return strpos($text, 'LOADING INSTRUCTION/REPORT') !== false || strpos($text, "LOADING \t INSTRUCTION/REPORT \t PREPARED \t BY FRA_E.Gunes \t EDNO 01") !== false;
    }

    /**
     * Validate that the parsed flight data matches the flight record
     *
     * @param array $parsedData The data parsed from the PDF
     * @param Flight $flight The flight record to validate against
     * @return bool
     */
    private function validateFlightInfo(array $parsedData, Flight $flight): array
    {
 
        $flightNumber = str_replace(' ', '', $flight->flight_info);

        // Check flight number if available
        if (!empty($parsedData['flight'])) {
            if ($flightNumber !== $parsedData['flight']) {
                return [
                    'valid' => false,
                    'message' => "Flight number mismatch! PDF is for flight {$parsedData['flight']}, but you're trying to attach it to flight {$flightNumber}"
                ];
            }
        }

        // If we've made it here, all available checks have passed
        return ['valid' => true];
    }



    // function parsePSMData()
    // {

    //     $psmData = Messages::where('message_type', 'PSM')->get('message')->take(10);

    //     $lines = explode("\n", trim($psmData->message));
    //     $result = [];


    //     // Extract flight details
    //     preg_match('/AI(\d+)\/(\d{2}[A-Z]{3}) BOM PART1/', $lines[1], $flightMatches);

    //     preg_match('/-FRA (\d{1,2})PAX \/ (\d{1,2})SSR/', $lines[2], $flightMatche);

    //     $result['Flight Information'] = [
    //         'Flight Number' => 'AI' . $flightMatches[1],
    //         'Date' => $flightMatches[2],
    //         'Origin' => 'BOM (Mumbai)',
    //         'Segment' => 'PART1',
    //         'Destination' => 'FRA (Frankfurt)',
    //         'Passengers' => (int) filter_var($flightMatche[1], FILTER_SANITIZE_NUMBER_INT),
    //         'Special Service Requests (SSR)' => (int) filter_var($flightMatche[2], FILTER_SANITIZE_NUMBER_INT)
    //     ];

    //     // Extract SSR breakdown
    //     preg_match('/WCHR .* (\d{3}Y)/', $lines[3], $wchrMatch);
    //     preg_match('/WCHS .* (\d{3}Y)/', $lines[4], $wchsMatch);
    //     $result['Special Service Requests Breakdown'] = [
    //         'Wheelchair Requests (WCHR)' => [
    //             'Y Class' => (int) filter_var($wchrMatch[1], FILTER_SANITIZE_NUMBER_INT)
    //         ],
    //         'Wheelchair Requests (WCHS)' => [
    //             'Y Class' => (int) filter_var($wchsMatch[1], FILTER_SANITIZE_NUMBER_INT)
    //         ]
    //     ];

    //     // Extract class breakdown
    //     $result['Class Breakdown'] = [
    //         'C Class' => 'NIL',
    //         'R Class' => 'NIL',
    //         'Y Class' => '10 passengers / 10 SSR'
    //     ];

    //     // Extract passenger list
    //     $passengerList = [];
    //     for ($i = 9; $i < count($lines); $i++) {
    //         if (strpos($lines[$i], 'ENDPSM') !== false) {
    //             break;
    //         }

    //         if (preg_match('/(\d)([A-Z]+\/.*) (\d{3}[A-Z])/', $lines[$i], $matches)) {
    //             $passenger = [
    //                 'Name' => trim($matches[2]),
    //                 'Seat' => trim($matches[3]),
    //                 'Special Request' => ''
    //             ];

    //             if (isset($lines[$i + 1]) && preg_match('/(LH\d+[A-Z]\d+)([A-Z]{3})([A-Z]{3})\d{4}[A-Z]{2}/', $lines[$i + 1], $flightDetails)) {
    //                 $passenger['Flight'] = $flightDetails[1] . ' ' . $flightDetails[2] . ' → ' . $flightDetails[3];
    //                 $i++;
    //             }

    //             if (isset($lines[$i + 1]) && strpos($lines[$i + 1], 'WCHR') !== false || strpos($lines[$i + 1], 'WCHS') !== false) {
    //                 $passenger['Special Request'] = trim($lines[$i + 1]);
    //                 $i++;
    //             }

    //             $passengerList[] = $passenger;
    //         }
    //     }

    //     $result['Passenger List with Details'] = $passengerList;
    //     // dd($result);
    //     // Call separate function to store data
    //     $this->storePSMData($result);

    //     return json_encode($result, JSON_PRETTY_PRINT);
    // }


    // function storePSMData($data)
    // {
    //     // Insert into PMS table
    //     $psm = Psm::create([
    //         'flight_number' => $data['Flight Information']['Flight Number'],
    //         'date' => $data['Flight Information']['Date'],
    //         'origin' => $data['Flight Information']['Origin'],
    //         'segment' => $data['Flight Information']['Segment'],
    //         'destination' => $data['Flight Information']['Destination'],
    //         'passengers' => $data['Flight Information']['Passengers'],
    //         'ssr' => $data['Flight Information']['Special Service Requests (SSR)'],
    //         'wchr_y' => $data['Special Service Requests Breakdown']['Wheelchair Requests (WCHR)']['Y Class'] ?? 0,
    //         'wchr_c' => 0, // Assuming missing values should be 0
    //         'wchs_y' => $data['Special Service Requests Breakdown']['Wheelchair Requests (WCHS)']['Y Class'] ?? 0,
    //         'wchs_c' => 0,
    //     ]);
    //     $psmId = $psm->id;

    //     // Insert into PMS Details table
    //     foreach ($data['Passenger List with Details'] as $passenger) {
    //         PsmDetail::create([
    //             'psm_id' => $psmId,
    //             'name' => $passenger['Name'],
    //             'seat' => $passenger['Seat'],
    //             'special_request' => $passenger['Special Request'],
    //             'flight' => $passenger['Flight'] ?? null,
    //         ]);
    //     }
    // }

    protected function parseFlightInfo($info)
    {
        // Expecting a pattern: {flight_code}/{segment}.{suffix}
        $parts = explode('/', $info);
        if (count($parts) == 2) {
            $flight_code = $parts[0]; // e.g. "IB0758"
            $rest = $parts[1];        // e.g. "01.ECNVS"
            $subParts = explode('.', $rest);
            $flight_segment = $subParts[0] ?? null;  // e.g. "01"
            $flight_suffix = $subParts[1] ?? null;     // e.g. "ECNVS"
            return [$flight_code, $flight_segment, $flight_suffix];
        }
        return [null, null, null];
    }

    /**
     * Parse a segment line starting with a dash.
     * For example: "-11/AKH19514IB/MAD/683/BT/BF/BL0"
     *
     * @param string $line
     * @return array
     */
    protected function parseSegmentLine($line)
    {
        // Remove leading dash and trim spaces
        $cleanLine = ltrim($line, '-');

        // Split the line by "/"
        $parts = array_map('trim', explode('/', $cleanLine));

        // Return as an associative array with keys
        return [
            'code' => $parts[1] ?? null,
            'route' => $parts[2] ?? null,
            'number' => $parts[3] ?? null,
            'type' => $parts[4] ?? null,
            'extra' => $parts[5] ?? null,
        ];
    }
    function formatTime($time)
    {
        return substr($time, 0, 2) . ':' . substr($time, 2, 2);
    }
    private function parseTimes($line)
    {
        $times = [];

        // Regex to find 6-digit times in the format HHMMSS or HHMM
        preg_match_all('/\b(\d{2})(\d{2})(\d{2})?\b/', $line, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $hours = $match[1];
            $minutes = $match[2];

            // Convert to HH:MM format
            $time = $hours . ':' . $minutes;

            // Identify as departure or arrival based on line context
            if (Str::contains(strtolower($line), 'dep')) {
                $times['departure'] = $time;
            } elseif (Str::contains(strtolower($line), 'arr')) {
                $times['arrival'] = $time;
            } else {
                // Default behavior if no clear identifier is present
                if (!isset($times['departure'])) {
                    $times['departure'] = $time;
                } else {
                    $times['arrival'] = $time;
                }
            }
        }

        return $times;
    }

    public function parseContainerCode($code)
    {

        $pattern = '/^(?<type>[A-Z]{3})(?<number>\\d{5})(?<airline>[A-Z]{2})$/';
        if (preg_match($pattern, $code, $matches)) {

            return [
                'type' => $matches['type'],
                'number' => $matches['number'],
                'airline' => $matches['airline'],
            ];
        }
        return null;
    }

    function parseAirlineMessage($message)
    {

        // $pattern = '/^([A-Z]{2})(\d{3})\/(\d{2})\.([A-Z0-9]+)$/';
        $pattern = '/^([A-Z]{2}\d{3,4})(?:\/(\d{2})\.(\w+))?$/';

        if (preg_match($pattern, $message, $matches)) {
            // dd($matches);
            return [
                'flight_name' => substr($matches[1], 0, 2),    // Airline Code (e.g., BA, EI)
                'flight_number' => $matches[1],  // Full Flight No (e.g., BA953)
                'flight_date' => $matches[2],    // Day of Month (e.g., 01)
                'flight_code' => $matches[3],    // The last part after dot (e.g., GEUPU, EIDVL)
            ];
        }

        return ['error' => 'Invalid format'];
    }

    function parseFlightMessage($message)
    {
        $pattern = '/^([A-Z]{2}\d{3,4})(?:\/(\d{2})\.(\w+)(?:\.(\w+))?)?$/';

        if (preg_match($pattern, $message, $matches)) {

            return [
                'flight_number' => $matches[1], // Always present
                'flight_name' => substr($matches[1], 0, 2),    // Airline Code (e.g., BA, EI)
                'flight_date' => isset($matches[2]) ? $matches[2] : null, // Optional
                'flight_code' => isset($matches[3]) ? $matches[3] : null, // Optional
                'airport_name' => isset($matches[4]) ? $matches[4] : null, // Optional
            ];
        }

        return ['error' => 'Invalid format'];
    }


    function parseULD($uldCode)
    {
        $pattern = '/^([A-Z]{3})(\d{5})([A-Z]{2})$/';

        if (preg_match($pattern, $uldCode, $matches)) {
            return [
                'uld_type' => $matches[1], // ULD Type (AKH, AKE, PMC, etc.)
                'uld_serial' => $matches[2], // Serial Number
                'airline_code' => $matches[3], // Airline Code (EI, BA, etc.)
            ];
        }

        return ['error' => 'Invalid ULD format'];
    }

    function parsePSMData($type)
    {
        // ->where('id','=',353531)
        // 256547
        // ->where('id', '=', 256547)
        // SELECT message_type, COUNT(*) as total FROM messages GROUP BY message_type;
        // DB::table('cpm_messages')->delete();
        // DB::table('cpm_message_details')->delete();
        // exit;
        // ->where('id', '=', 257259)
        // 256478
        // 256539
        // CPM data parse
        // ->where('id', '=', 256478)
        // UCM data parse
        // ->where('id', '=', 256562)
        // ->where('id', '=', 256562)
        $parseData = Messages::where('message_type', $type)->select(['message', 'flight_id'])->get();



        if ($type == 'CPM') {

            // DB::table('cpm_messages')->delete();
            foreach ($parseData as $message) {
                if (stripos($message['message'], 'CPM') === false)
                    continue;
                $lines = preg_split("/[\r\n]+/", $message['message']);
                // $parseAirlineMessage = $this->parseAirlineMessage($lines[1] ?? null);
                $flightNumber = $lines[1] ?? null;
                $route = $lines[2] ?? null;
                $departureCode = substr($route ?? '', 0, 3) ?: null;
                $arrivalCode = substr($route ?? '', 3, 3) ?: null;
                $parseAirlineMessage = $this->parseAirlineMessage($lines[1] ?? null);

                $parsedMessage = \App\Models\CpmParsedMessage::updateOrCreate(
                    ['flight_id' => $message['flight_id']],
                    [
                        'flight_number' => $parseAirlineMessage['flight_number'] ?? null,
                        'flight_name' => $parseAirlineMessage['flight_name'] ?? null,
                        'flight_date' => $parseAirlineMessage['flight_date'] ?? null,
                        'flight_code' => $parseAirlineMessage['flight_code'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );


                $parsedMessageId = $parsedMessage->id;

                foreach (array_slice($lines, 2) as $line) {
                    if (preg_match('/-(\d{2})\/(.*)/', $line, $matches)) {
                        $containerData = explode('/', $matches[2]);
                        $containercode = explode('/', $matches[1]);
                        $data = $this->parseContainerCode($containerData[0]);

                        if (trim($containerData[0]) !== 'N') {


                            if (!in_array($containerData[0], ['DUS', 'MUC', 'MAD', 'LHR'])) {

                                DB::table('cpm_message_details')->updateOrInsert(
                                    ['cpm_messages_id' => $parsedMessageId, 'container_code' => $containerData[0] ?? null],
                                    [
                                        'destination_code' => $containerData[1] ?? null,
                                        'container_number' => $containercode[0] ?? null,
                                        'weight' => isset($containerData[2]) ? (int) $containerData[2] : null,
                                        'special_handling_code' => $containerData[3] ?? null,
                                        'uld_type' => $data['type'] ?? null,
                                        'serial_number' => $data['number'] ?? null,
                                        'airline_code' => $data['airline'] ?? null,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]
                                );

                            } else {

                                //    dd('a');
                                // dd(explode('/', $lines[1])[0], $containercode[0],isset($containerData[1]) ? (int)$containerData[1]:null ,$containerData[2]);
                                // $exitdata  =  DB::table('cpm_message_details')->where('cpm_messages_id',$parsedMessageId)->first()
                                try {
                                    DB::table('cpm_message_details')->insert(
                                        [
                                            'cpm_messages_id' => $parsedMessageId,
                                            'container_code' => explode('/', $lines[1])[0] ?? null,
                                            'container_number' => $containercode[0] ?? null,
                                            'weight' => isset($containerData[1]) ? (int) $containerData[1] : null,
                                            'destination_code' => $containerData[0],

                                            'special_handling_code' => $containerData[2] ?? null,

                                            'uld_type' => $data['type'] ?? null,

                                            'serial_number' => $data['number'] ?? null,
                                            'airline_code' => $data['airline'] ?? null,

                                            'created_at' => now(),
                                            'updated_at' => now(),
                                        ]
                                    );
                                } catch (\Exception $e) {
                                    Log::error($e->getMessage());
                                }


                            }

                        }
                    }
                }
            }
        }
        if ($type == 'CAL') {
            dd($parseData);

            $results = [];

            foreach ($parseData as $data) {
                // dd($data['message']);
                preg_match('/(MVT|QU|COR)/', $data['message'], $typeMatch);
                preg_match('/([A-Z]{2}\d{3,4})/', $data['message'], $flightMatch);
                preg_match('/\/(\d{2})/', $data['message'], $dateMatch);
                preg_match('/([A-Z]{2}\d{3,4})\/\d{2}\.([A-Z0-9]+)/', $data['message'], $regMatch);
                preg_match('/\b([A-Z]{3})\b/', $data['message'], $locationMatch);
                preg_match('/AD(\d{6})\/(\d{6})/', $data['message'], $arrivalDepartureMatch);
                preg_match('/EA(\d{4})\s([A-Z]{3})/', $data['message'], $estimatedArrivalMatch);
                preg_match('/DL(\d{2})\/(\d{4})/', $data['message'], $delayMatch);
                preg_match('/PX(\d+)/', $data['message'], $passengerMatch);
                preg_match('/SI\s+(.+)/', $data['message'], $specialMatch);

                preg_match_all('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $data['message'], $emailMatches);

                $emails = json_encode($emailMatches[0]);//implode(', ', $emailMatches[0]); // Convert array to comma-separated string


                MovementMessage::updateOrCreate(
                    [
                        'flight_id' => $data['flight_id'],
                        'message_type' => $typeMatch[1] ?? 'UNKNOWN',
                    ],
                    [
                        'flight_number' => $flightMatch[1] ?? 'UNKNOWN',
                        'flight_date' => $dateMatch[1] ?? null,
                        'aircraft_reg' => $regMatch[2] ?? null,
                        'station' => $locationMatch[1] ?? null,
                        'arrival_time' => isset($arrivalDepartureMatch[1]) ? $this->formatTime($arrivalDepartureMatch[1]) : null,
                        'departure_time' => isset($arrivalDepartureMatch[2]) ? $this->formatTime($arrivalDepartureMatch[2]) : null,
                        'estimated_arrival' => isset($estimatedArrivalMatch[1]) ? $this->formatTime($estimatedArrivalMatch[1]) : null,
                        'arrival_airport' => $estimatedArrivalMatch[2] ?? null,
                        'delay_code' => $delayMatch[1] ?? null,
                        'delay_time' => isset($delayMatch[2]) ? $this->formatTime($delayMatch[2]) : null,
                        'passenger_count' => $passengerMatch[1] ?? null,
                        'special_instructions' => $specialMatch[1] ?? null,
                        'emails' => $emails ?? null
                    ]
                );
            }

        }

        if ($type == 'UCM') {
            foreach ($parseData as $message) {
                $lines = preg_split("/[\r\n]+/", $message['message']);

                // Extract flight details from the first valid line
                $flightDetails = $this->parseFlightMessage(trim($lines[1] ?? ''));

                if (isset($flightDetails['error'])) {
                    continue; // Skip invalid messages
                }

                $ucmSections = preg_split('/\bUCM\b/', $message['message'], -1, PREG_SPLIT_NO_EMPTY);

                foreach ($ucmSections as $ucmText) {
                    $lines = explode("\n", trim($ucmText));

                    $uldMovements = [];

                    foreach ($lines as $line) {
                        $line = trim($line);

                        if (preg_match_all('/\.(\w+\/\w+\/\w)/', $line, $matches)) {
                            foreach ($matches[1] as $uldInfo) {
                                list($uldNumber, $destination, $position) = explode('/', $uldInfo);
                                $uldMovements[] = [
                                    'uld_number' => $uldNumber,
                                    'destination' => $destination,
                                    'position' => $position,
                                ];
                            }
                        }
                    }

                    // dd($message['flight_id']);
                    // Store flight details
                    $ucmMessage = UCMMessage::updateOrCreate(
                        ['flight_id' => $message['flight_id']],
                        [
                            'flight_number' => $flightDetails['flight_number'] ?? '',
                            'flight_name' => $flightDetails['flight_name'] ?? '',
                            'flight_date' => $flightDetails['flight_date'] ?? '',
                            'flight_code' => $flightDetails['flight_code'] ?? '',
                            'airport_name' => $flightDetails['airport_name'] ?? '',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                    $parsedMessageId = $ucmMessage->id;
                    // Store ULD movements
                    foreach ($uldMovements as $uld) {
                        $data = $this->parseULD($uld['uld_number']);
                        UCMUldMovement::create([
                            'ucm_id' => $parsedMessageId,
                            'uld_number' => $uld['uld_number'] ?? '',
                            'destination' => $uld['destination'] ?? '',
                            'position' => $uld['position'] ?? '',
                            'uld_type' => $data['uld_type'] ?? '',
                            'uld_serial' => $data['uld_serial'] ?? '',
                            'airline_code' => $data['airline_code'] ?? '',


                        ]);




                    }
                }

            }
        }


        // crf data parse
        if ($type == 'CRF') {

            $results = [];
            // Parse data and update or create CRF flights
            foreach ($parseData as $data) {
                // Extract flight code from the message
                preg_match('/CRF\s+([\w\d]+)/i', $data['message'], $matches);
                $flightCode = $matches[1] ?? null;

                if ($flightCode) {
                    CRFFlight::updateOrCreate(
                        ['flight_id' => $data['flight_id']],
                        ['flight_code' => strtoupper($flightCode)]
                    );
                }
            }
        }

        if ($type == 'PSM') {
            $results = [];
            // dd($psmData->toArray());

            foreach ($parseData as $data) {
                $lines = explode("\n", trim($data->message));
                $result = [];
                $result['flight_id'] = $data->flight_id;

                // Extract flight details
                if (preg_match('/([A-Z]{2}\d+)\/(\d{2}[A-Z]{3})\s+([A-Z]{3})\s+PART1/', $lines[1], $flightMatches)) {
                    $result['Flight Information'] = [
                        'Flight Number' => $flightMatches[1],
                        'Date' => $flightMatches[2],
                        'Origin' => $flightMatches[3],
                        'Segment' => 'PART1',
                    ];
                }

                // Extract passenger and SSR details
                if (preg_match('/-([A-Z]{3})\s+(\d{1,2})PAX\s+\/\s+(\d{1,2})SSR/', $lines[2], $passengerMatches)) {
                    $result['Flight Information']['Destination'] = $passengerMatches[1];
                    $result['Flight Information']['Passengers'] = (int) $passengerMatches[2];
                    $result['Flight Information']['Special Service Requests (SSR)'] = (int) $passengerMatches[3];
                }

                // Extract SSR breakdown
                $result['Special Service Requests Breakdown'] = [];
                foreach ($lines as $line) {
                    if (preg_match('/(WCHR|WCHS|WCHC|WCMP|BLND|PETC|SPEQ)\s+(\d{3}[A-Z])\s+(\d{3}[A-Z])/', $line, $ssrMatches)) {
                        $result['Special Service Requests Breakdown'][$ssrMatches[1]] = [
                            'C Class' => (int) $ssrMatches[2], // Updated to handle C and M classes
                            'M Class' => (int) $ssrMatches[3], // Updated to handle C and M classes
                        ];
                    }
                }

                // Extract class breakdown and passenger list
                $result['Class Breakdown'] = [];
                $passengerList = [];
                $currentClass = '';

                foreach ($lines as $index => $line) {


                    if (preg_match('/(J|Y|C|M)\s+CLASS\s+(\d{1,2})PAX\s+\/\s+(\d{1,2})SSR/', $line, $classMatches)) {
                        $currentClass = $classMatches[1];
                        $result['Class Breakdown'][$currentClass . ' Class'] = $classMatches[2] . ' passengers / ' . $classMatches[3] . ' SSR';

                    } elseif (preg_match('/(\d)([A-Z]+\/[A-Z]+(?:\s[A-Z]+)*)\s+(\d{1,3}[A-Z])/', trim($line), $matches)) {
                        // dd(trim($matches[3]));
                        $passenger = [
                            'Name' => trim($matches[2]),
                            'Seat' => $matches[3],
                            'Class' => $currentClass,
                            'Special Request' => ''
                        ];
                        $passengerList[] = $passenger;
                    } elseif (preg_match('/(\d)([A-Z]+\/[A-Z]+)\s+(\d{1,2}[A-Z])/', $line, $passengerMatches)) {
                        $passenger = [
                            'Name' => $passengerMatches[2],
                            'Seat' => $passengerMatches[3],
                            'Class' => $currentClass,
                            'Special Request' => ''
                        ];

                        // Check the next line for special requests
                        $nextLine = next($lines);
                        if (preg_match('/(WCHR|WCHS|WCHC|WCMP|BLND|PETC|SPEQ)/', $nextLine, $specialRequestMatches)) {
                            $passenger['Special Request'] = $specialRequestMatches[1];
                        }
                        if (isset($lines[$index + 1]) && preg_match('/(WCHR|WCHS|WCHC|WCMP|BLND|PETC|SPEQ|Buggy RTAD)/', trim($lines[$index + 1]), $specialRequestMatches)) {
                            $passenger['Special Request'] = $specialRequestMatches[1];
                        }

                        $passengerList[] = $passenger;
                    }
                }
                $result['Passenger List with Details'] = $passengerList;


                $result['Passenger List with Details'] = $passengerList;

                // Adjust the Class Breakdown SSR count based on SSR Breakdown
                foreach ($result['Class Breakdown'] as $class => $classData) {
                    if (preg_match('/(\d+) passengers \/ (\d+) SSR/', $classData, $matches)) {
                        $passengerCount = (int) $matches[1];
                        $actualSsrCount = (int) $matches[2];

                        // Calculate total SSR count from breakdown for this class
                        $ssrTotal = 0;
                        foreach ($result['Special Service Requests Breakdown'] as $ssrType => $values) {
                            $ssrTotal += $values[$class[0] . ' Class'] ?? 0; // Extract based on class (J, Y, C, M)
                        }

                        // Update if there is a mismatch
                        if ($ssrTotal !== $actualSsrCount) {
                            $result['Class Breakdown'][$class] = "$passengerCount passengers / $ssrTotal SSR";
                        }
                    }
                }

                // dd($result);
                // Store the parsed data

                $this->storePSMData($result);
                $results[] = $result;


            }
        }
        return response()->json(['message' => "Data parsed for $type."], 200);
    }
    function storePSMData($data)
    {
        // dd($data);
        // Insert into PMS table
        $psm = Psm::firstOrCreate([
            'flight_id' => $data['flight_id'],
        ], [
            'flight_number' => $data['Flight Information']['Flight Number'] ?? null,
            'date' => $data['Flight Information']['Date'] ?? null,
            'origin' => $data['Flight Information']['Origin'] ?? null,
            'segment' => $data['Flight Information']['Segment'] ?? null,
            'destination' => $data['Flight Information']['Destination'] ?? null,
            'passengers' => $data['Flight Information']['Passengers'] ?? 0,
            'ssr' => $data['Flight Information']['Special Service Requests (SSR)'] ?? 0,
            'wchr_c' => $data['Special Service Requests Breakdown']['WCHR']['C Class'] ?? 0,
            'wchr_m' => $data['Special Service Requests Breakdown']['WCHR']['M Class'] ?? 0,
            'wchs_c' => $data['Special Service Requests Breakdown']['WCHS']['C Class'] ?? 0,
            'wchs_m' => $data['Special Service Requests Breakdown']['WCHS']['M Class'] ?? 0,
            'wchc_c' => $data['Special Service Requests Breakdown']['WCHC']['C Class'] ?? 0,
            'wchc_m' => $data['Special Service Requests Breakdown']['WCHC']['M Class'] ?? 0,
            'wcmp_c' => $data['Special Service Requests Breakdown']['WCMP']['C Class'] ?? 0,
            'wcmp_m' => $data['Special Service Requests Breakdown']['WCMP']['M Class'] ?? 0,
            'blnd_c' => $data['Special Service Requests Breakdown']['BLND']['C Class'] ?? 0,
            'blnd_m' => $data['Special Service Requests Breakdown']['BLND']['M Class'] ?? 0,
            'petc_c' => $data['Special Service Requests Breakdown']['PETC']['C Class'] ?? 0,
            'petc_m' => $data['Special Service Requests Breakdown']['PETC']['M Class'] ?? 0,
            'speq_c' => $data['Special Service Requests Breakdown']['SPEQ']['C Class'] ?? 0,
            'speq_m' => $data['Special Service Requests Breakdown']['SPEQ']['M Class'] ?? 0,
        ]);
        $psmId = $psm->id;

        // Insert into PMS Details table
        foreach ($data['Passenger List with Details'] as $passenger) {
            PsmDetail::updateOrCreate(
                [
                    'psm_id' => $psmId,
                    'name' => $passenger['Name'],
                    'seat' => $passenger['Seat'],
                ],
                [
                    'class' => $passenger['Class'],
                    'special_request' => $passenger['Special Request'],
                ]
            );
        }
    }




    private function getUniqueFlightIds()
    {
        return Messages::select('flight_id')->whereIn('message_type', ['CPM', 'UCM'])->distinct()->pluck('flight_id');
        // ->distinct()
    }

    // Show form with available flights
    public function showAddPSMForm()
    {
        $uniqueFlightIds = $this->getUniqueFlightIds();
        // dd($uniqueFlightIds);
        return view('partials.widgets.custom.cpm_data_parse_view', compact('uniqueFlightIds'));
    }

    // Handle form submission and display data based on flight_id
    public function AddPSMForm(Request $request)
    {
        $flight_id = $request->query('flight_id'); // Get flight_id from query string
        $uniqueFlightIds = $this->getUniqueFlightIds();
        // dd($uniqueFlightIds);
        // Retrieve CPM data for the selected flight_id (if provided)
        $cpmData = CpmParsedMessage::with('details')->where('flight_id', '=', $flight_id)
            // ->when($flight_id, fn($query) => $query->where('flight_id', $flight_id))
            ->get();

        $uCMData = UCMMessage::with('uldMovements')->where('flight_id', '=', $flight_id)->get();

        $aircraftTypes = [
            'Boeing 737',
            'Boeing 747',
            'Boeing 777',
            'Boeing 787',
            'Airbus A320',
            'Airbus A330',
            'Airbus A350',
            'Airbus A380',
            'Embraer E190',
            'Bombardier CRJ900'
        ];

        return view('partials.widgets.custom.cpm_data_parse_view', compact('cpmData', 'uCMData', 'uniqueFlightIds', 'flight_id', 'aircraftTypes'));
    }

}
