<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Services\FlightDataService;
use Spatie\PdfToText\Pdf;

class PDFController extends Controller
{

    protected $flightDataService;

    public function __construct(FlightDataService $flightDataService)
    {
        $this->flightDataService = $flightDataService;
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



    public function processPDF()
    {
       



        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/1.pdf'); 
        //  $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/2.pdf'); 
         $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/3.pdf');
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
            
            // dd($parsedData, count($parsedData));
            return response()->json($parsedData);
        }

        if ($this->containsLoadsheetInfo($pdfText)) {
    
            $parsedData = $this->flightDataService->parseLoadSheetInfo($pdfText);
            return response()->json($parsedData);
        }

        return response()->json(['error' => 'L O A D S H E E T not found'], 404);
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
