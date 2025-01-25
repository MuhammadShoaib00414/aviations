<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Services\FlightDataService;
use Spatie\PdfToText\Pdf;
use App\Models\FlightCommPDF;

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
        $request->validate([
            'pdf_file' => 'required|mimes:pdf|max:2048', // Ensure it's a PDF with a max size of 2MB
        ]);

        if ($request->hasFile('pdf_file')) {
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
        } else {
            return back()->withErrors(['pdf_file' => 'File upload failed.']);
        }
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

        // try {
        // Map the incoming data to the database fields
        $flightComm = new FlightCommPDF();

        // General Details
        $flightComm->checked_by = $flightData['checked_by'] ?? null;
        $flightComm->approved_by = $flightData['approved_by'] ?? null;
        $flightComm->edno = $flightData['edno'] ?? null;
        $flightComm->load_in_compartments = $flightData['load_in_compartments'] ?? null;
        $flightComm->compartment_1 = $flightData['compartment_1'] ?? null;
        $flightComm->compartment_3 = $flightData['compartment_3'] ?? null;
        $flightComm->compartment_4 = $flightData['compartment_4'] ?? null;
        $flightComm->compartment_5 = $flightData['compartment_5'] ?? null;
        $flightComm->compartment_0 = $flightData['compartment_0'] ?? null;

        // Passenger Data
        $flightComm->passenger_cabin_bag = $flightData['passenger_cabin_bag'] ?? null;
        $flightComm->male = $flightData['male'] ?? null;
        $flightComm->male_cabin_bag = $flightData['male_cabin_bag'] ?? null;
        $flightComm->female = $flightData['female'] ?? null;
        $flightComm->total_passengers = $flightData['total_passengers'] ?? null;

        // Flight Details
        $flightComm->dry_operating_weight = $flightData['dry_operating_weight'] ?? null;
        $flightComm->take_off_fuel = $flightData['take_off_fuel'] ?? null;
        $flightComm->trip_fuel = $flightData['trip_fuel'] ?? null;

        // Weight and Balance
        $flightComm->zero_fuel_weight_actual_max = $flightData['zero_fuel_weight_actual_max'] ?? null;
        $flightComm->zero_fuel_weight_actual_adj = $flightData['zero_fuel_weight_actual_adj'] ?? null;
        $flightComm->take_off_weight_actual_max = $flightData['take_off_weight_actual_max'] ?? null;
        $flightComm->take_off_weight_actual_adj = $flightData['take_off_weight_actual_adj'] ?? null;
        $flightComm->landing_weight_actual_max = $flightData['landing_weight_actual_max'] ?? null;
        $flightComm->landing_weight_actual_adj = $flightData['landing_weight_actual_adj'] ?? null;

        // Additional Fields
        $flightComm->from = $flightData['from'] ?? null;
        $flightComm->to = $flightData['to'] ?? null;
        $flightComm->flight = $flightData['flight'] ?? null;
        $flightComm->flight_day = $flightData['flight_day'] ?? null;
        $flightComm->a_c_reg = $flightData['a_c_reg'] ?? null;
        $flightComm->version = $flightData['version'] ?? null;
        $flightComm->crew = $flightData['crew'] ?? null;
        $flightComm->flight_date = $flightData['flight_date'] ?? null;
        $flightComm->time = $flightData['time'] ?? null;

        // Save the data to the database
        $flightComm->save();

        return back()->with('success', 'Flight data saved successfully');

        // return response()->json(['message' => 'Flight data saved successfully.'], 200);
        // } catch (\Exception $e) {
        //     return back()->withErrors(['pdf_file' => 'File upload failed.']);
        // }
    }




    public function processPDF($pdfFilePath)
    {




        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/1.pdf'); 
        //  $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/2.pdf'); 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/3.pdf');
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/4.pdf'); 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/5.pdf');  //  (inprogress) 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/6.pdf'); // (inprogress) 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/7.pdf'); 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/8.pdf');
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/9.pdf'); // (inprogress) 
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfFilePath);
        $pdfText = $pdf->getText();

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
        return back()->with('error', 'L O A D S H E E T not found');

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


}
