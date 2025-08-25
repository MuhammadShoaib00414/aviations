<?php

namespace App\Services;

use Exception;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Imagick;
use ImagickDraw;


use Spatie\PdfToImage\Pdf;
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
                    'flight_date' => $matches['date'],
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
                        $data['flight_date'] = $matches[7];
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

        // $reorderedData = $this->reorderData($data);

        header('Content-Type: application/json');
        return json_encode($data, JSON_PRETTY_PRINT);
        // return response()->json($reorderedData);
        // return $reorderedData;
        // echo "<pre>";
        // print_r(($data));
        // echo "</pre>";


    }

    function parseFlightData($pdfText)
    {

       
     $data = [];
        $lines = explode("\n", $pdfText);

        foreach ($lines as $index => $line) {

            $line = trim($line);
          
            // Extract file type from lines containing "L O A D S H E E T"
            if (preg_match('/L\s+O\s+A\s+D\s+S\s+H\s+E\s+E\s+T/', $line, $matches)) {
                $data['file_type'] = 'LOADSHEET';
            }
            
            // Extract APPROVED field
            if (preg_match('/APPROVED\s+([A-Za-z\s]+)/', $line, $matches)) {
                $data['approved_by'] = trim($matches[1]);
            }
           
            // echo $line .'<br>';
            if (preg_match('/ALL WEIGHTS IN KILOGRAM(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {

                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[3];
            } elseif (preg_match('/ALL WEIGHTS\s+IN KILOS\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = '';
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[1];
            } elseif (preg_match('/ALL WEIGHTS IN KG(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {
               
                $data_fillter = explode(' ', $matches[2]);
                $final_data = array_filter($data_fillter);
                // dd($final_data,$line);
                if ($final_data && isset($final_data[9])) {
                    $data['prepared_by'] = isset($final_data[1]) ? trim($final_data[1]) : null;
                    $data['checked_by'] = trim($final_data[9] . ' ' . ($final_data[1] ?? ''));
                } elseif ($final_data && isset($final_data[0])) {
                    $data['prepared_by'] = trim(($final_data[0] ?? '') . ' ' . ($final_data[1] ?? ''));
                    $data['checked_by'] = trim(
                        ($final_data[10] ?? '') . ' ' . 
                        ($final_data[12] ?? '') . ' ' . 
                        ($final_data[13] ?? '')
                    );
                    $data['approved_by'] = $final_data[14] ?? null;
                } else {
                    $data['checked_by'] = trim($matches[2] ?? '');
                }
                

                if ($final_data && isset($final_data[15])) {
                    $data['approved_by'] = $final_data[15];
                } else {
                    $data['approved_by'] = '';
                }

                $data['edno'] = (int) $matches[3];

            } elseif (strpos($line, 'LOAD IN COMPARTMENTS') !== false) {
                $this->parseLoadInCompartments($line, $data);
            } elseif (preg_match('/PASSENGER\/CABIN BAG|PASSENGER \/ CABIN BAG/', $line)) {
                $this->parsePassengerCabinBag($line, $data);
            } elseif (preg_match('/PASSENGER\s*\/\s*CABIN\s*BAG/', $line)) {
                $this->parsePassengerCabinBag($line, $data);
            } elseif (preg_match('/CAPTAINS NAME\s+([A-Za-z\s]+)/', $line, $matches)) {
                $data['captains_name'] = trim($matches[1]);
            } elseif (preg_match('/TRIP FUEL\s+(\d+)/', $line, $matches)) {
                $data['trip_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TAKE OFF FUEL\s+(\d+)/', $line, $matches)) {
                $data['take_off_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TOTAL TRAFFIC LOAD\s+(\d+)/', $line, $matches)) {
                $data['total_traffic_load'] = (int) $matches[1];
            } elseif (preg_match('/TOTAL\s+TRAFFIC\s+LOAD\s+(\d+)/', $line, $matches)) {
                $data['total_traffic_load'] = (int) $matches[1];
            } elseif (preg_match('/DRY OPERATING WEIGHT\s+(\d+)/', $line, $matches)) {
                $data['dry_operating_weight'] = (int) $matches[1];
            } elseif (preg_match('/DRY\s+OPERATING\s+WEIGHT\s+(\d+)/', $line, $matches)) {
                $data['dry_operating_weight'] = (int) $matches[1];
            } elseif (preg_match('/ZERO FUEL WEIGHT ACTUAL\s+(\d+)/', $line, $matches)) {
                $data['zero_fuel_weight_actual'] = (int) $matches[1];
            } elseif (preg_match('/TAKE OFF WEIGHT\s+ACTUAL\s+(\d+)/', $line, $matches)) {
                $data['take_off_weight_actual'] = (int) $matches[1];
            } elseif (preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)/', $line, $matches)) {
                $data['landing_weight_actual'] = (int) $matches[1];
            } elseif (preg_match('/ZERO FUEL WEIGHT.*?MAX\s+(\d+)/', $line, $matches)) {
                $data['zero_fuel_weight_max'] = (int) $matches[1];
            } elseif (preg_match('/TAKE OFF WEIGHT.*?MAX\s+(\d+)/', $line, $matches)) {
                $data['take_off_weight_max'] = (int) $matches[1];
            } elseif (preg_match('/LANDING WEIGHT.*?MAX\s+(\d+)/', $line, $matches)) {
                $data['landing_weight_max'] = (int) $matches[1];
            }

            // Match seat zone patterns like A35.B45.C47 or 0A54.0B54.0C60.0D48
            if (preg_match('/0*A\s*(\d+)\.0*B\s*(\d+)\.0*C\s*(\d+)(?:\.0*D\s*(\d+))?/i', $line, $matches)) {
                $data['zone_seat_a'] = isset($matches[1]) ? (int) $matches[1] : 0;
                $data['zone_seat_b'] = isset($matches[2]) ? (int) $matches[2] : 0;
                $data['zone_seat_c'] = isset($matches[3]) ? (int) $matches[3] : 0;
                $data['zone_seat_d'] = isset($matches[4]) ? (int) $matches[4] : 0;
            }
            
           
            $patterns_data = [
                'bi' => '/\bBI\s+([\d.]+)/',
                'doi' => '/\bDOI\s+([\d.]+)/',
                'dli' => '/\bDLI\s+([\d.]+)/',
                'lizfw' => '/\bLIZFW\s+([\d.]+)/',
                'macdlw' => '/\bMACDLW\s+([\d.]+)/',
                'maczfw' => '/\bMACZFW\s+([\d.]+)/',
                'litow' => '/\bLITOW\s+([\d.]+)/',
                'mactow' => '/\bMACTOW\s+([\d.]+)/',
                'lilaw' => '/\bLILAW\s+([\d.]+)/',
                'maclaw' => '/\bMACLAW\s+([\d.]+)/',
                'zfmac' => '/\bZFMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/',
                'tomac' => '/\bTOMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/',
            ];
           
            foreach ($patterns_data as $key => $pattern) {
                if (preg_match($pattern, $line, $matches)) {
                    if ($key === 'zfmac') {
                        // Store all matched values as individual keys
                        $data['zfmac_1'] = (float) $matches[1];
                        $data['zfmac_2'] = (float) $matches[2];
                        $data['zfmac_3'] = (float) $matches[3];
                    } elseif ($key === 'tomac') {
                        $data['tomac_1'] = (float) $matches[1];
                        $data['tomac_2'] = (float) $matches[2];
                        $data['tomac_3'] = (float) $matches[3];
                        // Store all matched values as an array
                    } else {
                        $data[$key] = (float) $matches[1];
                    }
                }
            }

            $patterns_zm = [
                'zfmac_1' => '/ZF:(\d+\.\d+)/',
                'zfmac_2' => '/ZF:.*?\n.*?\n(\d+\.\d+)\s*\*/',
                'tomac_1' => '/TO:(\d+\.\d+)/',
                'tomac_2' => '/TO:.*?\n.*?\n(\d+\.\d+)\s*\*/',
                'ldmac_1' => '/LD:(\d+\.\d+)/',
                'ldmac_2' => '/LD:.*?\n.*?\n(\d+\.\d+)\s*\*/',
                // 'smlaa_underload_before_lmc' => '/UNDERLOAD.*?LMC\s+(\d+)/',
            ];
            foreach ($patterns_zm as $key => $pattern) {
                if (preg_match($pattern, $line, $matches)) {
                    $data[$key] = is_numeric($matches[1]) ? (float) $matches[1] : $matches[1];
                }
            }
            // Check for second values (tomac_2, ldmac_2) more robustly
            if (preg_match('/ZF:(\d+\.\d+)/', $line, $matches)) {
                if (isset($lines[$index + 2]) && preg_match('/(\d+\.\d+)\s*\*/', $lines[$index + 2], $matches)) {
                    $data['zfmac_2'] = (float) $matches[1];
                }
            } elseif (preg_match('/TO:(\d+\.\d+)/', $line, $matches)) {
                if (preg_match('/I.*?(\d+\.\d+)\s*\*/', $line, $matches)) {
                    $data['tomac_2'] = (float) $matches[1];
                }
            } elseif (preg_match('/LD:(\d+\.\d+)/', $line, $matches)) {
                if (preg_match('/I.*?(\d+\.\d+)\s*\*/', $line, $matches)) {
                    $data['ldmac_2'] = (float) $matches[1];
                }
            }
            $patterns_smlaa = [
                '/UNDERLOAD BEFORE LMC\s+(\d+)/' => 'smlaa_underload_before_lmc',
                '/TAXI FUEL\s+(\d+)\s+TAXI WGT\s+(\d+)\s+MAX\s+(\d+)/' => ['smlaa_taxi_fuel', 'smlaa_taxi_wgt', 'smlaa_max'],
                '/PAX\/(\d+)\/(\d+)\.JMP\/(\d+)\.CRW\/(\d+)\.PAD\/(\d+)\/(\d+)/' => ['smlaa_pax', 'smlaa_jmp', 'smlaa_crw', 'smlaa_pad'],
                '/SI DOW (\d+)/' => 'smlaa_si_dow',
                '/DOI (\d+\.\d+)/' => 'smlaa_doi',
                '/DLW (\d+)\s+DLI (\d+\.\d+)\s+MACDL (\d+\.\d+)/' => ['smlaa_dlw', 'smlaa_dli', 'smlaa_macdl'],
                '/ATH POTABLE WATER\s+(\d+)\s+([\d\.]+-)/' => 'smlaa_ath_potable_water',
                '/PANTRY CODE\s+(\S+)/' => 'smlaa_pantry_code',
                '/PANTRY EFFECT\s+(\d+)\s*\/\s*([\d\.]+)/' => ['smlaa_pantry_effect_1', 'smlaa_pantry_effect_2'],
                '/CREW CODE\s+(\S+)/' => 'smlaa_crew_code',
                '/ATH C\s+(\d+)\s+M\s+(\d+)\s+B\s+(\d+)\/\s+(\d+)\s+O\s+(\d+)\s+T\s+(\d+)/' => ['smlaa_ath_c', 'smlaa_m', 'smlaa_b', 'smlaa_o', 'smlaa_t'],
                '/PAX WEIGHTS USED M(\d+) F(\d+) C(\d+) I(\d+)/' => ['smlaa_pax_weights_used_m', 'smlaa_pax_weights_used_f', 'smlaa_pax_weights_used_c', 'smlaa_pax_weights_used'],
                '/PAX WEIGHTS USED: A([\d\.]+) C([\d\.]+) I([\d\.]+)/' => ['smlaa_pax_weights_used_m', 'smlaa_pax_weights_used_f', 'smlaa_pax_weights_used_c'],
                '/AVERAGE BAGS WEIGHTS USED: ACTUAL (\d+\.\d+)/' => 'smlaa_average_bags_weights_used',
                '/PREPARED BY \S+ (\d+)\s+(\d+)\s+(\d+)/' => ['smlaa_ioannis_1', 'smlaa_ioannis_2', 'smlaa_ioannis_3'],
                '/NOTOC:\s+(\S+)/' => 'smlaa_notoc',
                '/SALEABLE CONFIGURATION (\d+)C\/(\d+)Y/' => ['smlaa_saleable_configuration_1', 'smlaa_saleable_configuration_2'],
                '/FUEL DENSITY\s+([\d\.]+)\s+KG\/L/' => 'smlaa_fuel_density',
                '/FUEL DENSITY\s+([\d\.]+)/' => 'smlaa_fuel_density',
                '/LANDING LIMITED TOGW\s+(\d+)/' => 'landing_togw',
                '/A28\.B42\.C43\.D48\.JMP(\d+)/' => 'jmp',
                '/PANTRY\s+(\S+)/' => 'smlaa_pantry_code',
                '/A\/C TYPE:\s+(\S+)/' => 'ac_type',
                '/FWD\/AFT ZFW LIMITS: INDEX ([\d\.]+) \/ ([\d\.]+)/' => ['zfw_limit_index', 'zfw_limit_value'],
                '/FWD\/AFT TOW LIMITS: INDEX ([\d\.]+) \/ ([\d\.]+)/' => ['tow_limit_index', 'tow_limit_value'],
                '/NOTOC - (\S+)/' => 'notoc',

            ];

            foreach ($patterns_smlaa as $pattern => $keys) {
                if (preg_match($pattern, $line, $matches)) {
                    if (is_array($keys)) {
                        foreach ($keys as $index => $key) {
                            $data[$key] = floatval($matches[$index + 1]);
                        }
                    } else {
                        $data[$keys] = floatval($matches[1]);
                    }
                }
            }

            // pdf no 5
            $patterns_pdf_5 = [
                '/FROM\s+(\w+)\s+TO\s+(\w+)\s+FLIGHT\s+(\w+)\s+A\/C REG\s+(\w+)\s+A\/C Type\s+(\w+)\s+VERSION\s+(\w+)\s+CREW\s+(\d+\/\d+)\s+DATE\s+([\d\/]+)\s+TIME\s+([\d:]+)/' => [
                    'from',
                    'to',
                    'flight',
                    'a_c_reg',
                    'ac_type',
                    'version',
                    'crew',
                    'flight_date',
                    'time'
                ],
                '/LOAD IN COMPARTMENTS\s+(\d+)\s+H1\/(\d+)\s+H2\/(\d+)\s+H3\/(\d+)\s+H4\/(\d+)\s+H5\/(\d+)/' => [
                    'load_in_compartments',
                    'compartment_1',
                    'compartment_2',
                    'compartment_3',
                    'compartment_4',
                    'compartment_5'
                ],
                '/PASSENGER\/CABIN BAG\s+(\d+)\s+(\d+)\/(\d+)\/(\d+)\/(\d+)\s+(\d+)\+(\d+)/' => [
                    'passenger_cabin_bag',
                    'male',
                    'female',
                    'male_cabin_bag',
                    'total_passengers',
                    'extra'
                ],
                '/TAXI FUEL\s+(\d+)/' => 'taxi_fuel',
                '/PAX WEIGHT USED\s+M(\d+)\s+F(\d+)\s+C(\d+)\s+I(\d+)/' => [
                    'smlaa_pax_weights_used_m',
                    'smlaa_pax_weights_used_f',
                    'smlaa_pax_weights_used_c',
                    'smlaa_pax_weights_used'
                ],
                '/UNDERLOAD\s+(\d+)/' => 'smlaa_underload_before_lmc'
            ];


            foreach ($patterns_pdf_5 as $pattern => $keys) {
                if (preg_match($pattern, $line, $matches)) {
                    if (is_array($keys)) {
                        foreach ($keys as $index => $key) {
                            $data[$key] = floatval(trim($matches[$index + 1]));
                        }
                    } else {
                        $data[$keys] = floatval(trim($matches[1]));
                    }
                }

            }


        }
        $this->parseFlightDetails($lines, $data);
        $this->parseWeights($pdfText, $data);
        // echo "<pre>";
        // print_r($data);
        // print_r(count($data));
        // echo "</pre>";
        // header('Content-Type: application/json');
        // dd($data);
        return ($data);
    }

    function parseLoadInCompartments($line, &$data)
    {
        $line = preg_replace('/\s+/', ' ', $line);
        $patterns = [
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+1\/\s*(\d+)\s+3\/\s*(\d+)\s+4\/\s*(\d+)/',
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)\s+(\d+)\/\s*(\d+)/',
            '/LOAD IN COMPARTMENTS\s+T(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/',
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/',
            // New pattern for the format: "LOAD IN COMPARTMENTS 2297 1/1767 3/499 4/0 5/31 0/0"
            '/LOAD IN COMPARTMENTS\s+(\d+)\s+1\/(\d+)\s+3\/(\d+)\s+4\/(\d+)\s+5\/(\d+)\s+0\/(\d+)/'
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
            // New pattern for the format: "PASSENGER / CABIN BAG 12048 86/63/2/1 TTL 152 CAB"
            '/PASSENGER\s*\/\s*CABIN\s*BAG\s+(\d+)\s+(\d+)\/(\d+)\/(\d+)\/(\d+)\s+TTL\s+(\d+)\s+CAB/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $line, $matches)) {
                $data['passenger_cabin_bag'] = (int) $matches[1];
                $data['male'] = (int) $matches[2];
                $data['male_cabin_bag'] = (int) $matches[3];
                $data['female'] = (int) $matches[4];
                $data['total_passengers'] = (int) $matches[5];
                $data['extra'] = isset($matches[6]) ? (int) $matches[6] : 0;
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

        for ($i = 0, $lineCount = count($lines); $i < $lineCount; $i++) {
            // Check for the header line
            if (preg_match('/FROM\s+TO\s+FLIGHT\s+A\/C REG\s+A\/C Type\s+VERSION\s+CREW\s+DATE\s+TIME/', $lines[$i])) {

                // Check the next line for the actual data
                if ($i + 1 < $lineCount) {
                    $nextLine = $lines[$i + 1];
                    // Match the next line with the expected data pattern
                    if (preg_match('/(\w+)\s+(\w+)\s+(\w+)\s+(\S+)\s+([\w-]+)\s+(\S+)\s+(\d+\/\d+)\s+([\d\/]+)\s+([\d:]+)/', trim($nextLine), $matches)) {
                        $data['from'] = $matches[1];
                        $data['to'] = $matches[2];
                        $data['flight'] = $matches[3];
                        $data['a_c_reg'] = $matches[4];
                        $data['ac_type'] = $matches[5];
                        $data['version'] = $matches[6];
                        $data['crew'] = $matches[7];
                        $data['flight_date'] = $matches[8];
                        $data['time'] = $matches[9];
                    }
                }
            }
        }
        $pattern = '/(?P<from>\w{3})\s(?P<to>\w{3})\s(?P<flight>[A-Z0-9]+)\s(?P<a_c_reg>[A-Z0-9]+)\s(?P<version>[A-Z0-9\/]+)\s(?P<crew>\d{1,2}\/\d{1,2})\s(?P<date>\d{2}[A-Za-z]{3}\d{2})\s(?P<time>\d{4})/';
        foreach ($lines as $line) {

            if (preg_match($pattern, $line, $matches)) {
                // dd($line);

                $data['from'] = $matches['from'];
                $data['to'] = $matches['to'];
                $data['flight'] = $matches['flight'];
                $data['a_c_reg'] = $matches['a_c_reg'];
                $data['version'] = $matches['version'];
                $data['crew'] = $matches['crew'];
                $data['flight_date'] = $matches['date'];
                $data['time'] = $matches['time'];
                return;
            }
        }
        for ($i = 0, $lineCount = count($lines); $i < $lineCount; $i++) {
            if (preg_match('/FROM\/TO FLIGHT\s+A\/C REG\s+VERSION\s+CREW\s+DATE\s+TIME/', $lines[$i])) {
                // dd('s');
                if ($i + 1 < $lineCount) {
                    $nextLine = $lines[$i + 1];
                    if (preg_match('/(\w+)\s+(\w+)\s+(\w+\s*\d+\/\d+)\s+(\S+)\s+(\S+)\s+(\S+)\s+(\d{2}\w{3}\d{2})\s+(\d{4})/', trim($nextLine), $matches)) {
                        $data['from'] = $matches[1];
                        $data['to'] = $matches[2];
                        list($data['flight'], $data['flight_day']) = explode('/', $matches[3]);
                        $data['a_c_reg'] = $matches[4];
                        $data['version'] = $matches[5];
                        $data['crew'] = $matches[6];
                        $data['flight_date'] = $matches[7];
                        $data['time'] = $matches[8];
                    }
                }
            }
        }


        $pattern = '/(?P<from>\w{3})\s+(?P<to>\w{3})\s+(?P<flight>[A-Z0-9]+)\s+(?P<a_c_reg>[A-Z0-9\-]+)\s+(?P<version>[A-Z0-9\-\/]+)\s+(?P<date>\d{2}[A-Za-z]{3}\d{2})\s+(?P<time>\d{4})/';

        foreach ($lines as $line) {
            if (preg_match($pattern, $line, $matches)) {
                $data['from'] = $matches['from'];
                $data['to'] = $matches['to'];
                $data['flight'] = $matches['flight'];
                $data['a_c_reg'] = $matches['a_c_reg'];
                $data['version'] = $matches['version'];
                $data['flight_date'] = $matches['date'];
                $data['time'] = $matches['time'];
            }
        }

        $pattern = '/^(?P<flight>\w+)\s+(?P<date>\w+)\s+(?P<from_to>[A-Z]{3}-[A-Z]{3})\s+(?P<etd>\d{4})\s+(?P<a_c_reg>\w+)\s+(?P<version>\w+)/';

        if (preg_match($pattern, $line, $matches)) {
            $data['flight'] = trim($matches['flight']);
            $data['date'] = trim($matches['date']);
            $data['from_to'] = trim($matches['from_to']);
            $data['etd'] = trim($matches['etd']);
            $data['a_c_reg'] = trim($matches['a_c_reg']);
            $data['version'] = trim($matches['version']);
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
        if (
            preg_match('/LANDING WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)\s+ADJ/', $pdfText, $matches) ||
            preg_match('/LANDING\s+WEIGHT\s+ACTUAL\s+(\d+)\s+MAX\s+(\d+)(?:\s+ADJ\s+(\d+))?/', $pdfText, $matches)
        ) {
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
        // dd($pdfText);
        $lines = explode("\n", $pdfText);
        $data = [];
        // dd($lines);
        foreach ($lines as $line) {
            if (preg_match('/FLIGHT NO\. (\w+)/', $line, $matches)) {
                $data['flight'] = $matches[1];
            } elseif (preg_match('/FROM\/TO (\w+)-(\w+)/', $line, $matches)) {
                $data['from'] = $matches[2];
                $data['to'] = $matches[1];
            } elseif (preg_match('/DATE (\d{4}-\d{2}-\d{2})/', $line, $matches)) {
                $data['flight_date'] = $matches[1];
            } elseif (preg_match('/A\/C REG\. (\w+)/', $line, $matches)) {
                $data['a_c_reg'] = $matches[1];
            } elseif (preg_match('/CAPTAIN (.+)/', $line, $matches)) {
                $data['captain'] = $matches[1];
            } elseif (preg_match('/CREW VERSION (\d+) \/ (\d+)/', $line, $matches)) {
                $data['crew'] = intval($matches[1]);
                $data['version'] = (int) $matches[2];
            } elseif (preg_match('/DOW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['smlaa_si_dow'] = intval($matches[1]);
            } elseif (preg_match('/DOI/', $line)) {
                $data['doi'] = ''; // DOI is not provided, so we assign an empty string
            } elseif (preg_match('/MTOW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['mtow'] = intval($matches[1]);
            } elseif (preg_match('/MLW\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['mlw'] = intval($matches[1]);
            } elseif (preg_match('/T\/O FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['take_off_fuel'] = intval($matches[1]);
            } elseif (preg_match('/TRIP FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['smlaa_taxi_fuel'] = intval($matches[1]);
            } elseif (preg_match('/TAXI FUEL\s+(\d+\s+KGS)/', $line, $matches)) {
                $data['smlaa_taxi_fuel'] = intval($matches[1]);
            } elseif (preg_match('/EET\s+([\d:]+\s+h)/', $line, $matches)) {
                $data['eet'] = intval($matches[1]);
            }
        }
        return ($data);

        // $reorderedData = $this->reorderData($data);

        // header('Content-Type: application/json');
        // echo json_encode($data, JSON_PRETTY_PRINT);
    }
    function parseLoadinginstruction($pdfText)
    {
        $lines = explode("\n", $pdfText);
        $data = [];
        // dd($lines);
        foreach ($lines as $line) {


            if (preg_match('/ALL WEIGHTS IN KILOGRAM(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {

                $data['checked_by'] = trim($matches[2]);
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[3];
            } elseif (preg_match('/ALL WEIGHTS\s+IN KILOS\s+(\d+)/', $line, $matches)) {
                $data['checked_by'] = '';
                $data['approved_by'] = '';
                $data['edno'] = (int) $matches[1];
            } elseif (preg_match('/\s*(?P<prepared_by>[A-Z\s]+)\s+(?P<edno>\d+)\s+(?P<time>\d{4})$/', $line, $matches)) {
                $data['prepared_by'] = trim($matches['prepared_by']);
                $data['time'] = $matches['time'];
                $data['edno'] = (int) $matches['edno'];
            } elseif (preg_match('/BY\s+(?P<prepared_by>[\w._-]+)\s+EDNO\s+(?P<edno>\d+)/', $line, $matches)) {
                $data['prepared_by'] = $matches['prepared_by'];
                $data['edno'] = $matches['edno'];

            } elseif (preg_match('/ALL WEIGHTS IN KG(S?)\s+(.*?)\s+(\d+)/', $line, $matches)) {

                $data_fillter = explode(' ', $matches[2]);
                $final_data = array_filter($data_fillter);
                if ($final_data && $final_data[9]) {
                    $data['prepared_by'] = trim($final_data[1]);
                    $data['checked_by'] = trim($final_data[9] . ' ' . $final_data[1]);
                } else {
                    $data['checked_by'] = trim($matches[2]);
                }

                if ($final_data && $final_data[15]) {
                    $data['approved_by'] = $final_data[15];
                } else {
                    $data['approved_by'] = '';
                }

                $data['edno'] = (int) $matches[3];

            } elseif (strpos($line, 'LOAD IN COMPARTMENTS') !== false) {
                $this->parseLoadInCompartments($line, $data);
            } elseif (preg_match('/PASSENGER\/CABIN BAG|PASSENGER \/ CABIN BAG/', $line)) {
                $this->parsePassengerCabinBag($line, $data);
            } elseif (preg_match('/PASSENGER\s*\/\s*CABIN\s*BAG/', $line)) {
                $this->parsePassengerCabinBag($line, $data);
            } elseif (preg_match('/CAPTAINS NAME\s+([A-Za-z\s]+)/', $line, $matches)) {
                $data['captains_name'] = trim($matches[1]);
            } elseif (preg_match('/TRIP FUEL\s+(\d+)/', $line, $matches)) {
                $data['trip_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TAKE OFF FUEL\s+(\d+)/', $line, $matches)) {
                $data['take_off_fuel'] = (int) $matches[1];
            } elseif (preg_match('/TOTAL TRAFFIC LOAD\s+(\d+)/', $line, $matches)) {
                $data['total_traffic_load'] = (int) $matches[1];
            } elseif (preg_match('/TOTAL\s+TRAFFIC\s+LOAD\s+(\d+)/', $line, $matches)) {
                $data['total_traffic_load'] = (int) $matches[1];
            } elseif (preg_match('/DRY OPERATING WEIGHT\s+(\d+)/', $line, $matches)) {
                $data['dry_operating_weight'] = (int) $matches[1];
            } elseif (preg_match('/DRY\s+OPERATING\s+WEIGHT\s+(\d+)/', $line, $matches)) {
                $data['dry_operating_weight'] = (int) $matches[1];
            }
            if (strpos($line, 'LOADING INSTRUCTION/REPORT') !== false) {
                $data_fillter = explode(' ', $line);
                $final_data = array_filter($data_fillter);
                if ($final_data[0] != "***") {

                    $data['prepared_by'] = trim($final_data[5] . ' ' . str_replace('EDNO', '', $final_data[6]));
                } else {

                }
            }

            // if (preg_match('/PREPARED BY\s+(?P<prepared_by>[\w\.\s]+)\s+EDNO/', $line, $matches)) {
            //     $data['prepared_by'] = trim($matches['prepared_by']);
            // }
            $pattern = '/(?P<from>\w{3})\s+(?P<to>\w{3})\s+(?P<flight>[A-Z0-9]+)\s+(?P<a_c_reg>[A-Z0-9-]+)\s+(?P<version>[A-Z0-9-\/]+)\s+(?P<gate>[A-Z]?)\s+(?P<date>\d{2}[A-Za-z]{3}\d{2})\s+(?P<time>\d{4})/';
            if (preg_match($pattern, $line, $matches)) {
                $data = [
                    "from" => $matches['from'],       // FRA
                    "to" => $matches['to'],           // RIX
                    "flight" => $matches['flight'],   // BT244
                    "a_c_reg" => $matches['a_c_reg'], // YL-ABB
                    "version" => $matches['version'], // A220-300
                    "date" => $matches['date'],       // 13JAN25
                    "time" => $matches['time']        // 0727
                ];
            }



            $categories = ['transit', 'reload', 'subtotal', 'onload', 'total', 'maximum'];


            foreach ($lines as $line) {
                foreach ($categories as $category) {
                    // Using \s* to allow any space/tab characters
                    if (preg_match("/\|" . preg_quote(strtoupper($category), '/') . "\s*(KG\.)?\s*\|\s*(\d+)\s*\|\s*(\d+)\s*\|\s*(\d+)\s*\|\s*(\d+)/i", $line, $matches)) {
                        $data["{$category}_h1"] = (int) $matches[2];
                        $data["{$category}_h2"] = (int) $matches[3];
                        $data["{$category}_h3"] = (int) $matches[4];
                        $data["{$category}_h4"] = (int) $matches[5];
                    }
                }
            }

        }

        $this->parseFlightDetails($lines, $data);
        // dd($data);
        foreach ($lines as $key => $line) {
            // Extract FWD MACTOW
            if (preg_match('/FWD MACTOW LIMIT (?P<fwd_mactow>\d+\.\d+)/', $line, $matches)) {
                $data['mactow'] = (int) $matches['fwd_mactow'];
            }

            // Extract AFT MACTOW
            if (preg_match('/AFT MACTOW LIMIT (?P<after_mactow>\d+\.\d+)/', $line, $matches)) {
                $data['after_mactow'] = (int) $matches['after_mactow'];
            }

            // Extract SALEABLE CONFIGURATION
            if (preg_match('/SALEABLE CONFIGURATION (?P<smlaa_saleable_configuration_1>\d+)C\/(?P<smlaa_saleable_configuration_2>\d+)Y/', $line, $matches)) {
                $data['smlaa_saleable_configuration_1'] = (int) $matches['smlaa_saleable_configuration_1'];
                $data['smlaa_saleable_configuration_2'] = (int) $matches['smlaa_saleable_configuration_2'];
            }


            $pattern = '/C\s(?P<auth_c>\d+)\s+Y\s(?P<auth_y>\d+)\s+C\s(?P<auth_c2>\d+)\s+M\s(?P<auth_m>\d+)\s+B\s(?P<auth_b>\d+)/';

            if (preg_match($pattern, $line, $matches)) {

                $data['smlaa_ath_c'] = (int) $matches['auth_c'];
                $data['auth_y'] = (int) $matches['auth_y'];
                $data['smlaa_ath_c2'] = (int) $matches['auth_c2']; // Another occurrence of C (if not needed, remove)
                $data['smlaa_m'] = (int) $matches['auth_m'];
                $data['smlaa_b'] = (int) $matches['auth_b'];
            }
            $pattern = '/(?P<auth_y>\d+)Y\s+\/\s+(?P<smlaa_ath_c>\d+)C\s+(?P<smlaa_m>\d+)M\s+(?P<smlaa_b>\d+)B/';

            if (preg_match($pattern, $line, $matches)) {

                $data['smlaa_ath_c'] = (int) $matches['smlaa_ath_c'];
                $data['auth_y'] = (int) $matches['auth_y'];
                $data['smlaa_m'] = (int) $matches['smlaa_m'];
                $data['smlaa_b'] = (int) $matches['smlaa_b'];


                // print_r($data);
            }
            if (preg_match('/(\w+)\s+Y(\d+)\s+C\s+(\d+)\s+M\s+(\d+)\s+B\s+(\d+)/', $line, $matches)) {
                // $data["destination"] = $matches[1]; 
                $data["auth_y"] = (int) $matches[2];
                $data["smlaa_ath_c"] = (int) $matches[3]; // 0
                $data["smlaa_m"] = (int) $matches[4]; // 0
                $data["smlaa_b"] = (int) $matches[5]; // 1980

            }

            $pattern = '/(?P<from>\w{3})\s+C\s+(?P<c1>\d+)\s+Y\s+(?P<y>\d+)\s+C\s+(?P<c2>\d+)\s+M\s+(?P<m>\d+)\s+B\s+(?P<b>\d+)/';

            if (preg_match($pattern, $line, $matches)) {

                $data["smlaa_ath_c"] = (int) $matches['c1']; // First C (0)
                $data["auth_y"] = (int) $matches['y'];       // Y (44)
                $data["smlaa_ath_c2"] = (int) $matches['c2']; // Second C (0)
                $data["smlaa_m"] = (int) $matches['m'];       // M (687)
                $data["smlaa_b"] = (int) $matches['b'];       // B (322)

            }


            $pattern = '/0\/(?P<passenger_cabin_bag>\d+)\s+1\/(?P<male>\d+)\s+2\/(?P<male_cabin_bag>\d+)\s+3\/(?P<female>\d+)\s+4\/(?P<extra>\d+)/';

            if (preg_match($pattern, $line, $matches)) {

                $data['passenger_cabin_bag'] = (int) $matches['passenger_cabin_bag'];
                $data['male'] = (int) $matches['male'];
                $data['male_cabin_bag'] = (int) $matches['male_cabin_bag'];
                $data['female'] = (int) $matches['female'];
                $data['extra'] = (int) $matches['extra'];
            }
            $patterns = '/(?P<flight>\w+)\s+(?P<date>\d{2}[A-Z]{3})\s+(?P<from>\w+)-(?P<to>\w+)\s+(?P<etd>\d{4})\s+(?P<ac_reg>\w+)\s+(?P<version>\S+)/';

            if (preg_match($patterns, $line, $matches)) {
                $data['flight'] = trim($matches['flight']);
                $data['date'] = trim($matches['date']);
                $data['from'] = trim($matches['from']);
                $data['to'] = trim($matches['to']);
                $data['etd'] = trim($matches['etd']);
                $data['ac_reg'] = trim($matches['ac_reg']);
                $data['version'] = trim($matches['version']);
            }

            // Extract PREPARED BY (with Unicode spaces support)
            foreach ($lines as $line) {
                if (preg_match('/PREPARED BY[\p{Zs}\xA0]+([A-Za-z\p{Zs}\xA0]+?)[\p{Zs}\xA0]+EDNO/ui', $line, $matches)) {
                    $data['prepared_by'] = preg_replace('/[\p{Zs}\xA0]+/u', ' ', trim($matches[1]));
                }
            }

            $pattern_flight = '/(?P<from>\w+)\s+(?P<to>\w+)\s+(?P<flight>\w+)\s+(?P<a_c_reg>[A-Z0-9-]+)\s+(?P<version>[A-Z0-9-]+)?\s+(?P<date>\d{2}[A-Z]{3}\d{2})\s+(?P<time>\d{4})/';

            foreach ($lines as $line) {
                // Replace non-breaking spaces (if present)
                $line = preg_replace('/\x{A0}/u', ' ', $line);
            
                if (preg_match($pattern_flight, trim($line), $matches)) {
                    $data['from'] = $matches['from'];
                    $data['to'] = $matches['to'];
                    $data['flight'] = $matches['flight'];
                    $data['a_c_reg'] = $matches['a_c_reg'];
                    $data['version'] = isset($matches['version']) ? $matches['version'] : ''; // Handle missing versions
                    $data['date'] = $matches['date'];
                    $data['time'] = $matches['time'];
                    $data['flight_date'] = $matches['date'];
                }
            }
            


            // Extract Flight Details (Line 3)

            // Extract Cargo/Baggage Details (Line 6)

            $cargoLine = preg_replace('/\xA0/u', ' ', $lines[6]);

            preg_match('/J\s+(\d+)/', $cargoLine, $j) && $data['smlaa_ath_c'] = (int) $j[1];
            preg_match('/Y\s+(\d+)/', $cargoLine, $y) && $data['auth_y'] = (int) $y[1];
            preg_match('/C\s+(\d+)/', $cargoLine, $c) && $data['smlaa_ath_c2'] = (int) $c[1];
            preg_match('/M\s+(\d+)/', $cargoLine, $m) && $data['smlaa_m'] = (int) $m[1];
            preg_match('/B\s+(\d+)/', $cargoLine, $b) && $data['smlaa_b'] = (int) $b[1];



            // Extract Prepared By
            $pattern_prepared = '/PREPARED BY\s+(?P<prepared_by>[A-Za-z\s]+)/';
            if (preg_match($pattern_prepared, $line, $matches)) {
                $data['prepared_by'] = trim($matches['prepared_by']);
            }
            $pattern = '/(\d+):\s+A(\d+)/';



            if (preg_match($pattern, $line, $matches)) {
                $data['aircraft_' . (int) $matches[1]] = (int) $matches[2];
            }

            if (strpos($line, 'LOADING INSTRUCTION/REPORT') !== false) {
                $data_fillter = explode(' ', $line);
                $final_data = array_filter($data_fillter);
                if ($final_data[0] != "***") {

                    $data['prepared_by'] = trim($final_data[5] . ' ' . str_replace('EDNO', '', $final_data[6]));
                } else {

                }
            }

        }
        dd($data);
        return ($data);

        // $reorderedData = $this->reorderData($data);

        // header('Content-Type: application/json');
        // echo json_encode($data, JSON_PRETTY_PRINT);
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
    // public function extractTextFromPDF($pdfFilePath)
    // {
    //     $pdfFilePaths = storage_path('app/public/pdf-data-parse/LDS-LOADSHEET/01.jpg'); 



    //    $imagick = new Imagick();
    //     $imagick->readImage($pdfFilePaths);

    //     $text = '';

    //     foreach ($imagick as $pageNumber => $image) {
    //         // Convert each PDF page to PNG
    //         $image->setImageFormat('png');
    //         $tempImagePath = sys_get_temp_dir() . "/page-{$pageNumber}.png";
    //         $image->writeImage($tempImagePath);

    //         // Extract text from the image using Tesseract
    //         $ocr = new TesseractOCR($tempImagePath);
    //         $text .= $ocr->run() . "\n";

    //         // Clean up temporary image
    //         unlink($tempImagePath);
    //     }

    //     // Free resources
    //     $imagick->clear();
    //     $imagick->destroy();

    //     return $text;
    // }




    function convertImagePdfToTextPdf($inputPdfPath, $outputPdfPath)
    {
        // Step 1: Convert PDF pages to images
        $pdf = new Pdf($inputPdfPath);
        $totalPages = $pdf->getNumberOfPages();

        $extractedText = '';

        for ($page = 1; $page <= $totalPages; $page++) {
            // Save the page as an image
            $imagePath = storage_path("app/page_{$page}.jpg");
            $pdf->setPage($page)->saveImage($imagePath);

            // Step 2: Perform OCR on the image
            $ocr = new TesseractOCR($imagePath);
            $extractedText .= $ocr->run() . "\n\n";

            // Delete the temporary image file
            unlink($imagePath);
        }

        // Step 3: Create a text-based PDF
        $dompdf = new Dompdf();
        $dompdf->loadHtml(nl2br(htmlspecialchars($extractedText)));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Save the output PDF
        file_put_contents($outputPdfPath, $dompdf->output());

        return "Text-based PDF created at: $outputPdfPath";
    }
    public function extractTextFromImagePdf($pdfPath)
    {
        // dd($pdfPath);
        // $outputText = '';
        // $imageDirectory = storage_path('app/public/pdf_images');

        // // Ensure the directory exists
        // if (!file_exists($imageDirectory)) {
        //     mkdir($imageDirectory, 0755, true);
        // }
        // $pdfPath = storage_path('app/public/sample.pdf'); // Path to PDF
        $outputPath = storage_path('app/public/images/'); // Output directory

        // Ensure the directory exists
        if (!file_exists($outputPath)) {
            mkdir($outputPath, 0755, true);
        }



        $imagick = new \Imagick();
        $imagick->setResolution(300, 300); // Set DPI for high-quality images
        $imagick->readImage($pdfPath);
        dd($imagick);
        foreach ($imagick as $page => $imagickPage) {
            dd($imagickPage);
            $imagickPage->setImageFormat('jpeg');
            $imagePath = $outputPath . "page-{$page}.jpg";
            $imagickPage->writeImage($imagePath);
        }

        $imagick->clear();
        $imagick->destroy();
        // try {
        // Get the number of pages using Imagick
        // $imagick = new Imagick();
        // $imagick->readImage($pdfPath);
        // $numberOfPages = $imagick->getNumberImages(); // Total number of pages
        // $imagick->clear();
// dd($numberOfPages);
        // Convert PDF to images
        // $pdf = new Pdf($pdfPath);
        // $pageNumber = 1;

        // // foreach (range(1, $numberOfPages) as $pageNumber) {
        //     $imagePath = $imageDirectory . "/page_{$pageNumber}.png";

        //     $pdf->setPage($pageNumber)->saveImage($imagePath);
        //     dd($imagePath);
        //     // Perform OCR on the image
        //     $text = (new TesseractOCR($imagePath))->run();
        //     $outputText .= $text . "\n";
        // }
        // } catch (\Exception $e) {
        //     return "Error: " . $e->getMessage();
        // }

        return $outputText;
    }

    public function extractTextFromPDFdddddddd($pdfFilePath)
    {
        if (!class_exists('Imagick')) {
            throw new Exception('Imagick is not installed or enabled.');
        }

        if (!class_exists('TesseractOCR')) {
            return 'TesseractOCR is not installed or enabled. Please install Tesseract to enable text extraction.';
        }

        $imagick = new Imagick();
        $text = '';

        try {
            // Set resolution for better OCR accuracy
            $imagick->setResolution(300, 300);
            $imagick->readImage($pdfFilePath);

            foreach ($imagick as $pageNumber => $image) {
                $image->setImageFormat('png');

                $tempImagePath = sys_get_temp_dir() . "/page-{$pageNumber}.png";

                try {
                    $image->writeImage($tempImagePath);

                    // Perform OCR on the image
                    $ocr = new TesseractOCR($tempImagePath);
                    $text .= $ocr->run() . "\n";
                } finally {
                    // Clean up temporary image
                    if (file_exists($tempImagePath)) {
                        unlink($tempImagePath);
                    }
                }

                // Free resources for each page
                $image->clear();
                $image->destroy();
            }
        } catch (Exception $e) {
            return 'Error processing PDF: ' . $e->getMessage();
        } finally {
            // Free Imagick resources
            $imagick->clear();
            $imagick->destroy();
        }

        return $text;
    }

}

function checkMissingKeys(array $requiredKeys, array $dataArray)
{
    $missingKeys = [];

    foreach ($requiredKeys as $key) {
        if (!array_key_exists($key, $dataArray)) {
            $missingKeys[] = $key;
        }
    }

    if (!empty($missingKeys)) {
        return $missingKeys;
    } else {
        return "All keys are present.";
    }
}


