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

    function checkMissingKeysInArray(array $requiredKeys, array $dataArray)
    {
        $missingKeys = [];
        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $dataArray)) {
                $missingKeys[] = $key;
            }
        }
        return !empty($missingKeys) ? $missingKeys : "All keys are present.";
    }


    public function processPDF()
    {
        $requiredKeys = [
            'checked_by',
            'approved_by',
            'edno',
            'load_in_compartments',
            'compartment_1',
            'compartment_3',
            'compartment_4',
            'compartment_5',
            'compartment_0',
            'passenger_cabin_bag',
            'male',
            'male_cabin_bag',
            'female',
            'total_passengers',
            'extra',
            'total_traffic_load',
            'dry_operating_weight',
            'take_off_fuel',
            'trip_fuel',
            'bi',
            'doi',
            'dli',
            'lizfw',
            'macdlw',
            'maczfw',
            'litow',
            'mactow',
            'lilaw',
            'maclaw',
            'zfmac_1',
            'zfmac_2',
            'zfmac_3',
            'tomac_1',
            'tomac_2',
            'tomac_3',
            'smlaa_underload_before_lmc',
            'smlaa_taxi_fuel',
            'smlaa_taxi_wgt',
            'smlaa_max',
            'smlaa_pax',
            'smlaa_jmp',
            'smlaa_crw',
            'smlaa_pad',
            'smlaa_si_dow',
            'smlaa_doi',
            'smlaa_dlw',
            'smlaa_dli',
            'smlaa_macdl',
            'smlaa_ath_potable_water',
            'smlaa_pantry_code',
            'smlaa_pantry_effect_1',
            'smlaa_pantry_effect_2',
            'smlaa_crew_code',
            'smlaa_ath_c',
            'smlaa_m',
            'smlaa_b',
            'smlaa_o',
            'smlaa_t',
            'smlaa_pax_weights_used_m',
            'smlaa_pax_weights_used_f',
            'smlaa_pax_weights_used_c',
            'smlaa_pax_weights_used',
            'smlaa_average_bags_weights_used',
            'smlaa_ioannis_1',
            'smlaa_ioannis_2',
            'smlaa_ioannis_3',
            'smlaa_notoc',
            'smlaa_saleable_configuration_1',
            'smlaa_saleable_configuration_2',
            'smlaa_fuel_density',
            'from',
            'to',
            'flight',
            'flight_day',
            'a_c_reg',
            'version',
            'crew',
            'flight_date',
            'time',
            'zero_fuel_weight_actual_max',
            'zero_fuel_weight_actual_adj',
            'zero_fuel_weight_actual',
            'zero_fuel_weight_max',
            'take_off_weight_actual_max',
            'take_off_weight_actual_adj',
            'landing_weight_actual_max',
            'landing_weight_actual_adj',
            'landing_weight_actual',
            'landing_weight_max',
            'captains_name',
            'captains',
        ];



        //  $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/1.pdf'); 
        //  $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/2.pdf'); 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/3.pdf');
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/4.pdf'); 
         // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/5.pdf');  //  (inprogress) 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/6.pdf'); // (inprogress) 
        // $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/7.pdf'); 
        //$pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/8.pdf');
        $pdfFilePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/9.pdf'); // (inprogress) 
        $parser = new Parser();
        $pdf = $parser->parseFile($pdfFilePath);
        $pdfText = $pdf->getText();
        if ($this->containsLoadsheetHeader($pdfText)) {
            $parsedData = $this->flightDataService->parseFlightData($pdfText);
            // $missingKeys = $this->checkMissingKeysInArray($requiredKeys, $parsedData);
            // if (is_array($missingKeys)) {
            //     // Handle missing keys
            //     foreach ($missingKeys as $missingKey) {
            //         echo $missingKey . PHP_EOL;
            //     }
            // } else {
            //     echo $missingKeys; // All keys are present
            // }
            dd($parsedData, count($parsedData));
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
