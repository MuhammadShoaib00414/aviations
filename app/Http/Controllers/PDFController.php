<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Services\FlightDataService;
// use Spatie\PdfToText\Pdf;
use App\Models\FlightCommPDF;
use App\Models\Admin\Messages;
use App\Models\Psm;
use App\Models\PsmDetail;
use Spatie\PdfToImage\Pdf;
use TesseractOCR;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;
use Illuminate\Support\Facades\DB;

class PDFController extends Controller
{

    protected $flightDataService;

    public function __construct(FlightDataService $flightDataService)
    {
        $this->flightDataService = $flightDataService;
    }

    public function index()
    {

        $flightCommPDFs = FlightCommPDF::latest()->limit(1)->get();

        // Pass the data to the view
        return view('pages.apps.hr-module.staff-roaster.upload-pdf', compact('flightCommPDFs'));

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
        return back()->with('success', 'PDF uploaded and processed successfully!');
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
        $flightData = array_filter($flightData);
        // dd($flightData);
        FlightCommPDF::create($flightData);
        return back()->with('success', 'Flight data saved successfully');
    }




    public function processPDF($pdfFilePath)
    {
        // $pdfFilePath

        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LIR/4.pdf'); 
        //  $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/10.pdf'); 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/3.pdf');
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/4.pdf'); 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/5.pdf');  //  (inprogress) 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/6.pdf'); // (inprogress) 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/7.pdf'); 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/8.pdf');
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/9.pdf'); // (inprogress) 
        // $extractedText = $this->flightDataService->extractTextFromPDF($pdfFilePath);


        // dd($extractedText);
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfFilePath);

        $pdfText = $pdf->getText();

        if ($pdfText == null) {
            $extractor = new FlightDataService();
            // $extractedText = $extractor->extractTextFromImagePdf($pdfFilePath);
            // $inputPdf = $request->file('pdf')->store('uploads');
            $outputPdf = storage_path('app/converted_text_based.pdf');

            $extractedText = $extractor->convertImagePdfToTextPdf($pdfFilePath, $outputPdf);

            // return response()->download($outputPdf)->deleteFileAfterSend(true);
            //         $extractedText = $this->flightDataService->extractTextFromPDF($pdfFilePath);
            return response()->json([
                'text' => $extractedText ?: 'No text could be extracted. The PDF may contain unreadable images.',
            ]);
        }
        // dd($pdfText);
        if ($this->containsLoadsheetHeader($pdfText)) {
            $parsedData = $this->flightDataService->parseFlightData($pdfText);
            $this->saveFlightData($parsedData);
            // dd($parsedData, count($parsedData));
            return response()->json($parsedData);
        }
        if ($this->containsLoadsheetInfo($pdfText)) {
            $parsedData = $this->flightDataService->parseLoadSheetInfo($pdfText);
            // $data = explode(' ', $parsedData);
            // dd($parsedData);
            $this->saveFlightData($parsedData);
            return response()->json($parsedData);
        }
        if ($this->containsLoadinginstruction($pdfText)) {
            $parsedData = $this->flightDataService->parseLoadinginstruction($pdfText);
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



    function parsePSMData()
    {
        // ->where('id','=',353531)
        // 256547
        // ->where('id', '=', 256547)
        $psmData = Messages::where('message_type', 'PSM')->select(['message', 'flight_id'])->get();
        $results = [];
        // dd($psmData->toArray());

        foreach ($psmData as $data) {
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

        return response()->json($results, 200);
    }
    function storePSMData($data)
    {
        // dd($data);
        // Insert into PMS table
        $psm = Psm::create([
            'flight_id' => $data['flight_id'],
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
            PsmDetail::create([
                'psm_id' => $psmId,
                'name' => $passenger['Name'],
                'seat' => $passenger['Seat'],
                'class' => $passenger['Class'],
                'special_request' => $passenger['Special Request'],
            ]);
        }
    }
}
