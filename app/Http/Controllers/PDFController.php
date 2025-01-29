<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Services\FlightDataService;
// use Spatie\PdfToText\Pdf;
use App\Models\FlightCommPDF;

use Spatie\PdfToImage\Pdf;
use TesseractOCR;
use Barryvdh\DomPDF\Facade\Pdf as DomPDF;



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

        if($pdfText == null){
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

           dd($pdfText);
            $parsedData = $this->flightDataService->parseLoadinginstruction($pdfText);
            // $this->saveFlightData($parsedData);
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
        
       
       dd( strpos($text, "LOADING \t INSTRUCTION/REPORT \t PREPARED \t BY FRA_E.Gunes \t EDNO 01") !== false);
        return strpos($text, 'LOADING INSTRUCTION/REPORT') !== false || strpos($text, "LOADING \t INSTRUCTION/REPORT \t") !== false;
    }



}
