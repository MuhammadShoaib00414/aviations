<?php

namespace App\Services;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;

use Spatie\PdfToText\Pdf;
class FlightDataService
{


    function OLDparseFlightData($pdfText)
    {
        $data = [];
        $lines = explode("\n", $pdfText);
        foreach ($lines as $line) {
            // echo $line . "<br>";
            if (preg_match('/ALL WEIGHTS IN KILOGRAM(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = ''; // As no approved person is mentioned
                $data['edno'] = (int) $matches[3];
            }
            if (preg_match('/ALL WEIGHTS\s+IN KILOS\s+(\d+)/', $line, $matches)) {

                $data['checked_by'] = '';
                $data['approved_by'] = '';

                $data['edno'] = $matches[1];

            }
            if (preg_match('/ALL WEIGHTS IN KG(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = ''; // As no approved person is mentioned
                $data['edno'] = (int) $matches[3];
            }
            if (strpos($line, 'LOAD IN COMPARTMENTS') !== false) {
                $line = trim(preg_replace('/\s+/', ' ', $line));

                // Pattern for various formats of "LOAD IN COMPARTMENTS"
                if (preg_match('/LOAD IN COMPARTMENTS\s+(\d+)\s+1\/\s*(\d+)\s+3\/\s*(\d+)\s+4\/\s*(\d+)/', $line, $matches)) {
                    $data['load_in_compartments'] = (int) $matches[1];
                    $data['compartment_1'] = (int) $matches[2];
                    $data['compartment_3'] = (int) $matches[3];
                    $data['compartment_4'] = (int) $matches[4];
                    $data['compartment_5'] = 0;
                    $data['compartment_0'] = 0;
                } elseif (preg_match('/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)/', $line, $matches)) {
                    $data['load_in_compartments'] = (int) $matches[1];
                    $data['compartment_1'] = (int) $matches[3];
                    $data['compartment_4'] = (int) $matches[5];
                    $data['compartment_0'] = (int) $matches[7];
                } elseif (preg_match('/LOAD IN COMPARTMENTS\s+T(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/', $line, $matches)) {
                    $data['load_in_compartments'] = (int) $matches[1];
                    $data['compartment_1'] = (int) $matches[3];
                    $data['compartment_3'] = (int) $matches[5];
                    $data['compartment_4'] = (int) $matches[7];
                    $data['compartment_5'] = (int) $matches[9];
                    $data['compartment_0'] = (int) $matches[11];
                } elseif (preg_match('/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/', $line, $matches)) {
                    $data['load_in_compartments'] = (int) $matches[1];
                    $data['compartment_2'] = (int) $matches[2];
                    $data['compartment_3'] = (int) $matches[3];
                    $data['compartment_4'] = 0; // Default value
                    $data['compartment_5'] = 0; // Default value



                }

            }
            if (strpos($line, 'PASSENGER/CABIN BAG') !== false || strpos($line, 'PASSENGER / CABIN BAG') !== false) {
                $patterns = [
                    '/PASSENGER\/CABIN BAG\s+(\d+)\s+(\d+)\/\s*(\d+)\/\s*(\d+)\/\s*(\d+)\s+TTL\s+(\d+)\s+CAB\s+(\d+)/',
                    '/PASSENGER \/ CABIN BAG\s+(\d+)\s+(\d+)\/(\d+)\/(\d+)\s+TTL\s+(\d+)\+(\d+)/'
                ];

                foreach ($patterns as $pattern) {
                    if (preg_match($pattern, $line, $matches)) {
                        $data["passenger_cabin_bag"] = (int) $matches[1];
                        $data["male"] = (int) $matches[2];
                        $data["male_cabin_bag"] = (int) $matches[3];
                        $data["female"] = (int) $matches[4];
                        $data["total_passengers"] = (int) $matches[5];
                        $data["extra"] = (int) $matches[6];
                        break; // Exit loop once a match is found
                    }
                }
            }



            if (strpos($line, 'CAPTAINS NAME') !== false) {
                if (preg_match('/CAPTAINS NAME\s+([A-Za-z\s]+)/', $line, $matches)) {
                    // Assign the captain's name to the data array
                    $data["captains_name"] = trim($matches[1]);
                }
            }
            if (strpos($line, 'TRIP FUEL') !== false) {
                if (preg_match('/TRIP FUEL\s+(\d+)/', $line, $matches)) {
                    // Assign the captain's name to the data array
                    $data["trip_fuel"] = trim($matches[1]);
                }
            }
            if (strpos($line, 'TAKE OFF FUEL') !== false) {
                if (preg_match('/TAKE OFF FUEL\s+(\d+)/', $line, $matches)) {
                    // Assign the captain's name to the data array
                    $data["take_off_fuel"] = trim($matches[1]);
                }
            }

            if (strpos($line, 'TOTAL TRAFFIC LOAD') !== false) {
                if (preg_match('/TOTAL TRAFFIC LOAD\s+(\d+)/', $line, $matches)) {
                    // Assign the captain's name to the data array
                    $data["total_traffic_load"] = trim($matches[1]);
                }
            }

            if (strpos($line, 'DRY OPERATING WEIGHT') !== false) {
                if (preg_match('/DRY OPERATING WEIGHT\s+(\d+)/', $line, $matches)) {
                    // Assign the captain's name to the data array
                    $data["dry_operating_weight"] = trim($matches[1]);
                }
            }

        }
        $lineCount = count($lines);
        for ($i = 0; $i < $lineCount; $i++) {
            $line = $lines[$i];
            $pattern = '/(?P<from>\w{3})\s(?P<to>\w{3})\s(?P<flight>[A-Z0-9]+)\s(?P<a_c_reg>[A-Z0-9]+)\s(?P<version>[A-Z0-9\/]+)\s(?P<crew>\d{1,2}\/\d{1,2})\s(?P<date>\d{2}[A-Za-z]{3}\d{2})\s(?P<time>\d{4})/';
            if (preg_match($pattern, $line, $matches)) {
                $data = [
                    'from' => $matches['from'],
                    'to' => $matches['to'],
                    'flight' => $matches['flight'],
                    'a_c_reg' => $matches['a_c_reg'],
                    'version' => $matches['version'],
                    'crew' => $matches['crew'],
                    'date' => $matches['date'],
                    'time' => $matches['time']
                ];
            }
            if (preg_match('/FROM\/TO FLIGHT\s+A\/C REG\s+VERSION\s+CREW\s+DATE\s+TIME/', $line)) {
                // Ensure $i+1 exists
                if ($i + 1 < $lineCount) {
                    $next_line = $lines[$i + 1];
                    if (preg_match('/(\w+)\s+(\w+)\s+(\w+\s*\d+\/\d+)\s+(\S+)\s+(\S+)\s+(\S+)\s+(\d{2}\w{3}\d{2})\s+(\d{4})/', trim($next_line), $matches)) {
                        $data['from'] = $matches[1];
                        $data['to'] = $matches[2];
                        list($data['flight'], $data['flight_day']) = explode('/', $matches[3]);
                        $data['a_c_reg'] = $matches[4];
                        $data['version'] = $matches[5];
                        $data['crew'] = $matches[6];
                        $data['date'] = $matches[7];
                        $data['time'] = $matches[8];
                    }
                }
            }
        }

        preg_match('/ZERO FUEL WEIGHT ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+(?:L\s+)?ADJ/', $pdfText, $matches);
        if (!empty($matches)) {
            // $data['dry_operating_weight'] = (int) $matches[1];
            // $data['dry_operating_weight'] = (int) $matches[2];
            $data['zero_fuel_weight_actual_max'] = (int) $matches[1];
            $data['zero_fuel_weight_actual_adj'] = (int) $matches[2];
        }

        // Extract take off fuel, weight, trip fuel, and landing weight
        preg_match('/TAKE OFF FUEL\s+(\d+)\s+TAKE OFF WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+ADJ/', $pdfText, $matches);
        if (!empty($matches)) {
            $data['take_off_fuel'] = (int) $matches[1];
            $data['take_off_weight_actual_max'] = (int) $matches[2];
            $data['take_off_weight_actual_adj'] = (int) $matches[3];
            $data['take_off_weight_actual_adj'] = (int) $matches[3];

        }

        preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+L\s+ADJ/', $pdfText, $matches);
        if (!empty($matches)) {
            // $data['trip_fuel'] = (int) $matches[1];
            $data['landing_weight_actual_max'] = (int) $matches[1];
            $data['landing_weight_actual_adj'] = (int) $matches[2];
        }

        // dd($lines);
        if (preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+ADJ/', $pdfText, $matches)) {
            $data['landing_weight_actual'] = (int) $matches[1];
            $data['landing_weight_max'] = (int) $matches[2];
        }

        $reorderedData = $this->reorderData($data);

        // return response()->json($reorderedData);
        // return $reorderedData;
        echo "<pre>";
        print_r(($data));
        echo "</pre>";

    }

    function parseFlightData($pdfText)
    {
        $data = [];
        $lines = explode("\n", $pdfText);
       
        foreach ($lines as $line) {
            $line = trim($line);
            if (preg_match('/ALL WEIGHTS IN KILOGRAM(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[3];
            } elseif (preg_match('/ALL WEIGHTS\s+IN KILOS\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = '';
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[1];
            } elseif (preg_match('/ALL WEIGHTS IN KG(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[3];
            } elseif (strpos($line, 'LOAD IN COMPARTMENTS') !== false) {
                $this->parseLoadInCompartments($line, $data);
            } elseif (preg_match('/PASSENGER\/CABIN BAG|PASSENGER \/ CABIN BAG/', $line)) {
                $this->parsePassengerCabinBag($line, $data);
            } elseif (preg_match('/PASSENGER\s*\/\s*CABIN\s*BAG/', $line)){
                $this->parsePassengerCabinBag($line, $data);    
            } elseif (preg_match('/CAPTAINS NAME\s+([A-Za-z\s]+)/', $line, $matches)) {
                $data['captains_name'] = trim($matches[1]);
            } elseif (preg_match('/TRIP FUEL\s+(\d+)/', $line, $matches)) {
                $data['trip_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TAKE OFF FUEL\s+(\d+)/', $line, $matches)) {
                $data['take_off_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TOTAL TRAFFIC LOAD\s+(\d+)/', $line, $matches)) {
                $data['total_traffic_load'] = (int) $matches[1];
            } elseif (preg_match('/DRY OPERATING WEIGHT\s+(\d+)/', $line, $matches)) {
                $data['dry_operating_weight'] = (int) $matches[1];
            }
        }
        $this-> parseFlightDetails($lines, $data);
        $this-> parseWeights($pdfText, $data);
        echo "<pre>";
        print_r($data);
        echo "</pre>";
    }

    function parseLoadInCompartments($line, &$data)
    {
        $line = preg_replace('/\s+/', ' ', $line);
        $patterns = [
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+1\/\s*(\d+)\s+3\/\s*(\d+)\s+4\/\s*(\d+)/',
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)/',
            '/LOAD IN COMPARTMENTS\s+T(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/',
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/'
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $line, $matches)) {
                $data['load_in_compartments'] = (int) $matches[1];
                $data['compartment_1'] = isset($matches[2]) ? (int) $matches[2] : 0;
                $data['compartment_3'] = isset($matches[3]) ? (int) $matches[3] : 0;
                $data['compartment_4'] = isset($matches[4]) ? (int) $matches[4] : 0;
                $data['compartment_5'] = isset($matches[5]) ? (int) $matches[5] : 0;
                $data['compartment_0'] = isset($matches[6]) ? (int) $matches[6] : 0;
                break;
            }
        }
    }

    function parsePassengerCabinBag($line, &$data)
    {
        $patterns = [
            '/PASSENGER\/CABIN BAG\s+(\d+)\s+(\d+)\/\s*(\d+)\/\s*(\d+)\/\s*(\d+)\s+TTL\s+(\d+)\s+CAB\s+(\d+)/',
            '/PASSENGER \/ CABIN BAG\s+(\d+)\s+(\d+)\/(\d+)\/(\d+)\s+TTL\s+(\d+)\+(\d+)/',
        ];
       
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $line, $matches)) {
                $data['passenger_cabin_bag'] = (int) $matches[1];
                $data['male'] = (int) $matches[2];
                $data['male_cabin_bag'] = (int) $matches[3];
                $data['female'] = (int) $matches[4];
                $data['total_passengers'] = (int) $matches[5];
                $data['extra'] = (int) $matches[6];
                break;
            }
        }
        if (preg_match('/PASSENGER\/CABIN\s+BAG\s+(\d+)\s+(\d+)\/\s*(\d+)\/\s*(\d+)\/\s*(\d+)\s*\/?\s*TTL\s+(\d+)/', $line, $matches)) {
            $data['passenger_cabin_bag'] = (int) $matches[1];  // Total bag weight
            $data['male'] = (int) $matches[2];                 // Male passengers
            $data['male_cabin_bag'] = (int) $matches[3];       // Male cabin bags
            $data['female'] = (int) $matches[4];               // Female passengers
            $data['extra'] = (int) $matches[5];                // Additional passengers or category
            $data['total_passengers'] = (int) $matches[6];     // Total passengers
        }
    }
   
    
    
    

    function parseFlightDetails($lines, &$data)
    {
        $pattern = '/(?P<from>\w{3})\s(?P<to>\w{3})\s(?P<flight>[A-Z0-9]+)\s(?P<a_c_reg>[A-Z0-9]+)\s(?P<version>[A-Z0-9\/]+)\s(?P<crew>\d{1,2}\/\d{1,2})\s(?P<date>\d{2}[A-Za-z]{3}\d{2})\s(?P<time>\d{4})/';
        foreach ($lines as $line) {
            if (preg_match($pattern, $line, $matches)) {
                $data['from'] = $matches['from'];
                $data['to'] = $matches['to'];
                $data['flight'] = $matches['flight'];
                $data['a_c_reg'] = $matches['a_c_reg'];
                $data['version'] = $matches['version'];
                $data['crew'] = $matches['crew'];
                $data['date'] = $matches['date'];
                $data['time'] = $matches['time'];
                return;
            }
        }
        for ($i = 0, $lineCount = count($lines); $i < $lineCount; $i++) {
            if (preg_match('/FROM\/TO FLIGHT\s+A\/C REG\s+VERSION\s+CREW\s+DATE\s+TIME/', $lines[$i])) {
                if ($i + 1 < $lineCount) {
                    $nextLine = $lines[$i + 1];
                    if (preg_match('/(\w+)\s+(\w+)\s+(\w+\s*\d+\/\d+)\s+(\S+)\s+(\S+)\s+(\S+)\s+(\d{2}\w{3}\d{2})\s+(\d{4})/', trim($nextLine), $matches)) {
                        $data['from'] = $matches[1];
                        $data['to'] = $matches[2];
                        list($data['flight'], $data['flight_day']) = explode('/', $matches[3]);
                        $data['a_c_reg'] = $matches[4];
                        $data['version'] = $matches[5];
                        $data['crew'] = $matches[6];
                        $data['date'] = $matches[7];
                        $data['time'] = $matches[8];
                    }
                }
            }
        }
    }

    function parseWeights($pdfText, &$data)
    {
        preg_match('/ZERO FUEL WEIGHT ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+(?:L\s+)?ADJ/', $pdfText, $matches);
        if (!empty($matches)) {
            $data['zero_fuel_weight_actual_max'] = (int) $matches[1];
            $data['zero_fuel_weight_actual_adj'] = (int) $matches[2];
        }
        $pattern = '/ZERO\s+FUEL\s+WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)(?:\s+L\s+ADJ\s+(\d+))?/';

        if (preg_match($pattern, $pdfText, $matches)) {
            $data['zero_fuel_weight_actual'] = (int) $matches[1]; // Actual zero fuel weight
            $data['zero_fuel_weight_max'] = (int) $matches[2];    // Maximum zero fuel weight
        }
        preg_match('/TAKE OFF FUEL\s+(\d+)\s+TAKE OFF WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+ADJ/', $pdfText, $matches);
    
        if (!empty($matches)) {
            $data['take_off_fuel'] = (int) $matches[1];
            $data['take_off_weight_actual_max'] = (int) $matches[2];
            $data['take_off_weight_actual_adj'] = (int) $matches[3];
        }
        preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+L\s+ADJ/', $pdfText, $matches);
        if (!empty($matches)) {
            $data['landing_weight_actual_max'] = (int) $matches[1];
            $data['landing_weight_actual_adj'] = (int) $matches[2];
        }
        if (preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+ADJ/', $pdfText, $matches) ||
            preg_match('/LANDING\s+WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)(?:\s+ADJ\s+(\d+))?/', $pdfText, $matches)) {
            $data['landing_weight_actual'] = (int) $matches[1];
            $data['landing_weight_max'] = (int) $matches[2];
        }

        // $pattern = '/LANDING\s+WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)(?:\s+ADJ\s+(\d+))?/';

    // if (preg_match($pattern, $pdfText, $matches)) {
    //     $data['landing_weight_actual'] = (int) $matches[1];  // Actual landing weight
    //     $data['landing_weight_max'] = (int) $matches[2];     // Maximum landing weight
    //     $data['landing_weight_adj'] = isset($matches[3]) ? (int) $matches[3] : 0; // Adjustment if present
    // }
    }


    function parseLoadSheetInfo($pdfText)
    {
        $lines = explode("\n", $pdfText);
        $data = [];

        foreach ($lines as $line) {
            if (preg_match('/FLIGHT NO\. (\w+)/', $line, $matches)) {
                $data['flight'] = $matches[1];
            } elseif (preg_match('/FROM\/TO (\w+)-(\w+)/', $line, $matches)) {
                $data['from'] = $matches[2];
                $data['to'] = $matches[1];
            } elseif (preg_match('/DATE (\d{4}-\d{2}-\d{2})/', $line, $matches)) {
                $data['date'] = $matches[1];
            } elseif (preg_match('/A\/C REG\. (\w+)/', $line, $matches)) {
                $data['a_c_reg'] = $matches[1];
            } elseif (preg_match('/CAPTAIN (.+)/', $line, $matches)) {
                $data['captain'] = $matches[1];
            } elseif (preg_match('/CREW VERSION (\d+) \/ (\d+)/', $line, $matches)) {
                $data['crew'] = intval($matches[1]);
                $data['version'] = (int) $matches[2];
            } elseif (preg_match('/DOW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['dow'] = intval($matches[1]);
            } elseif (preg_match('/DOI/', $line)) {
                $data['doi'] = ''; // DOI is not provided, so we assign an empty string
            } elseif (preg_match('/MTOW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['mtow'] = intval($matches[1]);
            } elseif (preg_match('/MLW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['mlw'] = intval($matches[1]);
            } elseif (preg_match('/T\/O FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['to_fuel'] = intval($matches[1]);
            } elseif (preg_match('/TRIP FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['trip_fuel'] = intval($matches[1]);
            } elseif (preg_match('/TAXI FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['taxi_fuel'] = intval($matches[1]);
            } elseif (preg_match('/EET\s+([\d:]+\s+h)/', $line, $matches)) {
                $data['eet'] = intval($matches[1]);
            }
        }

        $reorderedData = $this->reorderData($data);

        header('Content-Type: application/json');
        echo json_encode($reorderedData, JSON_PRETTY_PRINT);
    }
    function reorderData(array $data)
    {
        $orderedKeys = [
            "from",
            "to",
            "flight",
            "a_c_reg",
            "version",
            "crew",
            "date",
            "time",
            "checked_by",
            "approved_by",
            "edno",
            "flight_day",
            "load_in_compartments",
            "compartment_1",
            "compartment_3",
            "compartment_4",
            "compartment_5",
            "compartment_0",
            "passenger_cabin_bag",
            "male",
            "male_cabin_bag",
            "female",
            "total_passengers",
            "extra",
            "captain",
            "dow",
            "doi",
            "mtow",
            "mlw",
            "to_fuel",
            "taxi_fuel",
            "eet",
            "total_traffic_load",
            "dry_operating_weight",
            "zero_fuel_weight_actual_max",
            "zero_fuel_weight_actual_adj",
            "take_off_fuel",
            "take_off_weight_actual_max",
            "take_off_weight_actual_adj",
            "trip_fuel",
            "landing_weight_actual_max",
            "landing_weight_actual_adj"
        ];

        $reorderedData = [];
        foreach ($orderedKeys as $key) {
            if (array_key_exists($key, $data)) {
                $reorderedData[$key] = $data[$key];
            }
        }

        return $reorderedData;
    }

    public function readPDFTest()
    {
        // Specify the path to the PDF file
        $filePath = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/4.pdf'); // Update the path as needed
        $parser = new Parser();
        // Parse the PDF file
        $pdf = $parser->parseFile($filePath);
        // Get the text content from the PDF
        $text = $pdf->getText();
        if (strpos($text, 'L O A D S H E E T') !== false) {
            // Extract the lines from the text
            $lines = explode("\n", $text);

            // Initialize keys and their corresponding patterns for matching data
            $keys = [
                "from",
                "to",
                "flight",
                "a_c_reg",
                "version",
                "crew",
                "date",
                "time"
            ];

            $values = [];

            // Regex patterns for matching specific fields
            $patterns = [
                'flight' => '/HAM MAD IB 3273\/30/',
                'total_traffic_load' => '/TOTAL TRAFFIC LOAD\s+(\d+)/',
                'dry_operating_weight' => '/DRY OPERATING WEIGHT\s+(\d+)/',
                'zero_fuel_weight_actual' => '/ZERO FUEL WEIGHT ACTUAL\s+(\d+)\s+MAX\s+(\d+)/',
                'take_off_fuel' => '/TAKE OFF FUEL\s+(\d+)/',
                'take_off_weight_actual' => '/OFF WEIGHT  ACTUAL\s+(\d+)\s+MAX\s+(\d+)/',
                'trip_fuel' => '/TRIP FUEL\s+(\d+)/',
                'landing_weight_actual' => '/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)/',
                'passenger_cabin_bag' => '/PASSENGER \/ CABIN BAG\s+(\d+)\s+(\d+)\/(\d+)\/(\d+)\s+TTL\s+(\d+)\+(\d+)/',
                'load_in_compartments' => '/LOAD IN COMPARTMENTS\s+T(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/'
            ];


            // Iterate through lines and capture relevant information
            foreach ($lines as $line) {
                if (preg_match('/ALL WEIGHTS IN KILOGRAM\s+(.*?)\s+(\d+)/', $line, $matches)) {
                    $data['checked_by'] = trim($matches[1]);
                    $data['approved_by'] = ''; // As no approved person is mentioned
                    $data['edno'] = (int) $matches[2];
                }
                if (preg_match($patterns['flight'], $line)) {
                    $valueParts = preg_split('/\s+/', $line);
                    if (count($valueParts) >= 8) {
                        // Extract '/30' and split into flight number and flight day
                        $flightParts = explode('/', $valueParts[2] . ' ' . $valueParts[3]);
                        $flightNumber = $flightParts[0];  // e.g., "IB 3273"
                        $flightDay = $flightParts[1];     // e.g., "30"

                        $values = [
                            $valueParts[0],
                            $valueParts[1],
                            $flightNumber,
                            $valueParts[4],
                            $valueParts[5],
                            $valueParts[6],
                            $valueParts[7],
                            $valueParts[8] ?? 'N/A'
                        ];

                        // Add the extracted flight day to the data array
                        $data['flight_day'] = (int) $flightDay;
                    }
                }
                // dd($patterns);

                // Check other patterns in the remaining lines
                foreach ($patterns as $key => $pattern) {
                    // Skip the flight pattern since it's already handled
                    if ($key === 'flight')
                        continue;

                    // Execute regex match and store result
                    if (preg_match($pattern, $line, $matches)) {
                        // Handle multiple match cases (e.g., two values for "ZERO FUEL WEIGHT ACTUAL")
                        switch ($key) {
                            case 'zero_fuel_weight_actual':
                                $data["zero_fuel_weight_actual_max"] = (int) $matches[1];
                                $data["zero_fuel_weight_actual_adj"] = (int) $matches[2];
                                break;
                            case 'take_off_weight_actual':
                                $data["take_off_weight_actual_max"] = (int) $matches[1];
                                $data["take_off_weight_actual_adj"] = (int) $matches[2];
                                break;
                            case 'landing_weight_actual':
                                $data["landing_weight_actual_max"] = (int) $matches[1];
                                $data["landing_weight_actual_adj"] = (int) $matches[2];
                                break;
                            case 'passenger_cabin_bag':
                                $data["passenger_cabin_bag"] = (int) $matches[1];
                                $data["male"] = (int) $matches[2];
                                $data["male_cabin_bag"] = (int) $matches[3];
                                $data["female"] = (int) $matches[4];
                                $data["total_passengers"] = (int) $matches[5];
                                $data["extra"] = (int) $matches[6];
                                break;
                            case 'load_in_compartments':
                                $data["load_in_compartments"] = (int) $matches[1];
                                $data["compartment_1"] = (int) $matches[3];
                                $data["compartment_3"] = (int) $matches[5];
                                $data["compartment_4"] = (int) $matches[7];
                                $data["compartment_5"] = (int) $matches[9];
                                $data["compartment_0"] = (int) $matches[11];
                                break;
                            default:
                                $data[$key] = isset($matches[1]) ? (int) $matches[1] : null;
                                break;
                        }
                    }
                }
            }

            // Combine flight info (from, to, etc.) with the other parsed data
            $result = array_combine($keys, $values);
            // dd($result);
            // Return the result as a JSON response
            return response()->json(array_merge($result, $data), 200, ['Content-Type' => 'application/json; charset=UTF-8'], JSON_PRETTY_PRINT);
        }
    }
}
