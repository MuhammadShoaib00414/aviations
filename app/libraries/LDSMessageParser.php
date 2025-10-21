<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class LDSMessageParser
{
    private $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function parse()
    {
            $data = [];
            $lines = explode("\n", $this->message);
            // dd($lines);
            foreach ($lines as $index => $line) {

                $line = trim($line);

                // Extract file type from lines containing "L O A D S H E E T"
                if (preg_match('/L\s+O\s+A\s+D\s+S\s+H\s+E\s+E\s+T/', $line, $matches)) {
                    $data['file_type'] = 'LOADSHEET';
                }

                // Parse loadsheet header: LOADSHEET FINAL 0950 EDNO1
                if (preg_match('/LOADSHEET\s+(FINAL|DRAFT)\s+(\d{4})\s+EDNO(\d+)/', $line, $matches)) {
                    $data['loadsheet_type'] = $matches[1];
                    $data['loadsheet_time'] = $matches[2];
                    $data['edno'] = (int) $matches[3];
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
                    $data['dow'] = (int) $matches[1];
                } elseif (preg_match('/DRY\s+OPERATING\s+WEIGHT\s+(\d+)/', $line, $matches)) {
                    $data['dow'] = (int) $matches[1];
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

                // Parse stability trim (e.g., A30.B91.C78.D131)
                if (preg_match('/STAB:\s*([A-Z]\d+\.B\d+\.C\d+\.D\d+)/', $line, $matches)) {
                    $data['stability_trim'] = trim($matches[1]);
                }

                // Parse stability flap data (e.g., STAB:FLAP 20 6.4 UP)
                if (preg_match('/STAB:FLAP\s+(\d+)\s+([\d\.]+)\s+(UP|DOWN)/', $line, $matches)) {
                    $data['stability_flap_' . $matches[1]] = [
                        'flap' => (int) $matches[1],
                        'value' => (float) $matches[2],
                        'direction' => $matches[3]
                    ];
                }

                // Parse seat row trim
                if (preg_match('/SEATROW TRIM\s*(.*?)(?:\n|$)/', $line, $matches)) {
                    $data['seat_row_trim'] = trim($matches[1]);
                }

                // Parse underload before LMC
                if (preg_match('/UNDERLOAD BEFORE LMC\s+(\d+)/', $line, $matches)) {
                    $data['underload_before_lmc'] = (int) $matches[1];
                }

                // Parse load message and captains information
                if (preg_match('/LOADMESSAGE AND CAPTAINS INFORMATION BEFORE LMC\s*(.*?)(?:\n|$)/', $line, $matches)) {
                    $data['load_message_captains_info'] = trim($matches[1]);
                }

                // Parse taxi fuel and weight
                if (preg_match('/TAXI FUEL\s+(\d+)\s+TAXI WGT\s+(\d+)\s+MAX\s+(\d+)/', $line, $matches)) {
                    $data['taxi_fuel'] = (int) $matches[1];
                    $data['taxi_weight'] = (int) $matches[2];
                    $data['max_weight'] = (int) $matches[3];
                }

                // Parse prepared by details
                if (preg_match('/PREPARED BY\s+([A-Za-z\/]+)\s+(\d+)\s+(\d+)\s+(\d+)/', $line, $matches)) {
                    $data['prepared_by_name'] = trim($matches[1]);
                    $data['prepared_by_phone_1'] = trim($matches[2]);
                    $data['prepared_by_phone_2'] = trim($matches[3]);
                    $data['prepared_by_phone_3'] = trim($matches[4]);
                }

                // Parse service weight adjustment
                if (preg_match('/SERVICE WEIGHT ADJUSTMENT WEIGHT\/INDEX\s*(.*?)(?:\n|$)/', $line, $matches)) {
                    $data['service_weight_adjustment'] = trim($matches[1]);
                }

                // Parse deductions
                if (preg_match('/DEDUCTIONS\s*(.*?)(?:\n|$)/', $line, $matches)) {
                    $data['deductions'] = trim($matches[1]);
                }

                // Parse freight, position, baggage, and traffic details
                if (preg_match('/([A-Z]{3})\s+FRE\s+(\d+)\s+POS\s+(\d+)\s+BAG\s+(\d+)\s+TRA\s+(\d+)/', $line, $matches)) {
                    
                        $data['station'] = $matches[1];
                        $data['freight'] = (int) $matches[2];   
                        $data['position'] = (int) $matches[3];
                        $data['baggage'] = (int) $matches[4];
                        $data['traffic'] = (int) $matches[5];
                    
                }
                

                // Parse aircraft type
                if (preg_match('/B787-9UX/', $line, $matches)) {
                    $data['aircraft_type'] = 'B787-9UX';
                }

                // Parse aircraft type: B737-800I
                if (preg_match('/^([A-Z]\d{3}-\d{3}[A-Z]?)$/', $line, $matches)) {
                    $data['aircraft_type'] = $matches[1];
                }

                // Parse all tanks fuel
                if (preg_match('/ALL TANKS\s+(\d+)/', $line, $matches)) {
                    $data['all_tanks_fuel'] = (int) $matches[1];
                }

                // Parse authorisation note
                if (preg_match('/AUTHORISED WEIGHTS USED FOR PASSENGERS CREW AND BAGGAGE/', $line)) {
                    $data['authorised_weights_note'] = true;
                }

                // Parse load message format (e.g., -MAD.149/142/39/3.0.T7539.2/3399.3/4081.5/59)
                if (preg_match('/^-([A-Z]{3})\.(\d+)\/(\d+)\/(\d+)\/(\d+)\.(\d+)\.T(\d+)\.(\d+)\/(\d+)\.(\d+)\/(\d+)\.(\d+)\/(\d+)/', $line, $matches)) {
                    $data['load_message'] = [
                        'station' => $matches[1],
                        'pax_1' => (int) $matches[2],
                        'pax_2' => (int) $matches[3],
                        'pax_3' => (int) $matches[4],
                        'pax_4' => (int) $matches[5],
                        'pax_5' => (int) $matches[6],
                        'total_weight' => (int) $matches[7],
                        'comp_1' => (int) $matches[8],
                        'comp_2' => (int) $matches[9],
                        'comp_3' => (int) $matches[10],
                        'comp_4' => (int) $matches[11],
                        'comp_5' => (int) $matches[12]
                    ];
                }

                // Parse additional load message details (e.g., .PAX/330.PAD/0.WCH/33R/25.WCH/33R/10.RFL/23P)
                if (preg_match('/\.PAX\/(\d+)\.PAD\/(\d+)\.WCH\/(\d+[A-Z])\/(\d+)\.WCH\/(\d+[A-Z])\/(\d+)\.RFL\/(\d+[A-Z])/', $line, $matches)) {
                    $data['load_message_details'] = [
                        'total_pax' => (int) $matches[1],
                        'pad' => (int) $matches[2],
                        'wch_1_type' => $matches[3],
                        'wch_1_count' => (int) $matches[4],
                        'wch_2_type' => $matches[5],
                        'wch_2_count' => (int) $matches[6],
                        'rfl_type' => $matches[7]
                    ];
                }

                // Parse SI checked baggage pieces
                if (preg_match('/SI CHECKED BAGGAGE PIECES\s+([A-Z]{3})\s+(\d+)\/([A-Z])\/(\d+)\s+(\d+)\/([A-Z])\/(\d+)\s+(\d+)\/([A-Z])\/(\d+)/', $line, $matches)) {
                    $data['si_checked_baggage'] = [
                        'station' => $matches[1],
                        'comp_2_pieces' => (int) $matches[2],
                        'comp_2_type' => $matches[3],
                        'comp_2_weight' => (int) $matches[4],
                        'comp_3_pieces' => (int) $matches[5],
                        'comp_3_type' => $matches[6],
                        'comp_3_weight' => (int) $matches[7],
                        'comp_5_pieces' => (int) $matches[8],
                        'comp_5_type' => $matches[9],
                        'comp_5_weight' => (int) $matches[10]
                    ];
                }

                // Parse SI checked baggage pieces: MAD 2/T/24/Y/76 3/G/2/H/35/J/13
                if (preg_match('/SI CHECKED BAGGAGE PIECES\s+([A-Z]{3})\s+(\d+)\/([A-Z])\/(\d+)\/([A-Z])\/(\d+)\s+(\d+)\/([A-Z])\/(\d+)\/([A-Z])\/(\d+)\/([A-Z])\/(\d+)/', $line, $matches)) {
                    $data['si_checked_baggage_station'] = $matches[1];
                    $data['si_comp_2_pieces'] = (int) $matches[2];
                    $data['si_comp_2_type1'] = $matches[3];
                    $data['si_comp_2_weight1'] = (int) $matches[4];
                    $data['si_comp_2_type2'] = $matches[5];
                    $data['si_comp_2_weight2'] = (int) $matches[6];
                    $data['si_comp_3_pieces'] = (int) $matches[7];
                    $data['si_comp_3_type1'] = $matches[8];
                    $data['si_comp_3_weight1'] = (int) $matches[9];
                    $data['si_comp_3_type2'] = $matches[10];
                    $data['si_comp_3_weight2'] = (int) $matches[11];
                    $data['si_comp_3_type3'] = $matches[12];
                    $data['si_comp_3_weight3'] = (int) $matches[13];
                }

                // Parse CMD loadsheet format patterns
                // Parse flight header: AI2029/31     31AUG25
                if (preg_match('/^([A-Z]{2}\d{4})\/(\d+)\s+(\d{2}[A-Z]{3}\d{2})$/', $line, $matches)) {
                    $data['flight'] = $matches[1];
                    $data['flight_day'] = $matches[2];
                    $data['flight_date'] = $matches[3];
                }
                if (preg_match('/(\d{1,2})\s*([A-Z]{3})\s*(\d{2,4})\s*(\d{4})Z/', $line, $matches)) {
                    $data['flight_date'] = str_pad($matches[1], 2, '0', STR_PAD_LEFT)
                        . strtoupper($matches[2])
                        . substr($matches[3], -2);
                   // $data['flight_time'] = substr($matches[4], 0, 2) . ':' . substr($matches[4], 2, 2); // 0530 → 05:30
                }
                
                

                // Parse route and aircraft: DEL FRA VT-TSO   2/11
                if (preg_match('/^([A-Z]{3})\s+([A-Z]{3})\s+([A-Z0-9\-]+)\s+(\d+)\/(\d+)$/', $line, $matches)) {
                    $data['from'] = $matches[1];
                    $data['to'] = $matches[2];
                    $data['aircraft'] = $matches[3];
                    $data['crew'] = $matches[4] . '/' . $matches[5];
                }

                // Parse ZFW: ZFW 161158 MAX 172000  L
                if (preg_match('/ZFW\s+(\d+)\s+MAX\s+(\d+)(?:\s+([A-Z]))?/', $line, $matches)) {
                    $data['zfw'] = (int) $matches[1];
                    $data['zfw_max'] = (int) $matches[2];
                    $data['zfw_adj'] = isset($matches[3]) ? $matches[3] : '';
                }

                // Parse TOF: TOF 56570
                if (preg_match('/TOF\s+(\d+)/', $line, $matches)) {
                    $data['take_off_fuel'] = (int) $matches[1];
                }

                // Parse TOW: TOW 217728 MAX 233917
                if (preg_match('/TOW\s+(\d+)\s+MAX\s+(\d+)/', $line, $matches)) {
                    $data['tow'] = (int) $matches[1];
                    $data['tow_max'] = (int) $matches[2];
                }

                // Parse TIF: TIF 48826
                if (preg_match('/TIF\s+(\d+)/', $line, $matches)) {
                    $data['trip_fuel'] = (int) $matches[1];
                }

                // Parse LAW: LAW 168902 MAX 192776
                if (preg_match('/LAW\s+(\d+)\s+MAX\s+(\d+)/', $line, $matches)) {
                    $data['law'] = (int) $matches[1];
                    $data['law_max'] = (int) $matches[2];
                }

                // Parse UNDLD: UNDLD 10842
                if (preg_match('/UNDLD\s+(\d+)/', $line, $matches)) {
                    $data['undld'] = (int) $matches[1];
                }

                // Parse PAX: PAX/26/20/247 TTL 296
                if (preg_match('/PAX\/(\d+)\/(\d+)\/(\d+)\s+TTL\s+(\d+)/', $line, $matches)) {
                    $data['pax_1'] = (int) $matches[1];
                    $data['pax_2'] = (int) $matches[2];
                    $data['pax_3'] = (int) $matches[3];
                    $data['pax_total'] = (int) $matches[4];
                }

                // Parse PAX details: PAX 293 PLUS 3
                if (preg_match('/PAX\s+(\d+)\s+PLUS\s+(\d+)/', $line, $matches)) {
                    $data['pax_count'] = (int) $matches[1];
                    $data['pax_plus'] = (int) $matches[2];
                }

                // Parse PAX weights used: PAX WEIGHTS USED A84 C35 I0
                if (preg_match('/PAX WEIGHTS USED\s+A(\d+)\s+C(\d+)\s+I(\d+)/', $line, $matches)) {
                    $data['pax_weights_used_a'] = (int) $matches[1];
                    $data['pax_weights_used_c'] = (int) $matches[2];
                    $data['pax_weights_used_i'] = (int) $matches[3];
                }

                // Parse PAX count by gender: PAX COUNT BY GENDER A064/C000/I000
                if (preg_match('/PAX COUNT BY GENDER\s+A(\d+)\/C(\d+)\/I(\d+)/', $line, $matches)) {
                    $data['pax_count_gender_a'] = (int) $matches[1];
                    $data['pax_count_gender_c'] = (int) $matches[2];
                    $data['pax_count_gender_i'] = (int) $matches[3];
                }

                // Parse seat distribution: A26 B20 C108 D139
                if (preg_match('/A(\d+)\s+B(\d+)\s+C(\d+)\s+D(\d+)/', $line, $matches)) {
                    $data['zone_seat_a'] = (int) $matches[1];
                    $data['zone_seat_b'] = (int) $matches[2];
                    $data['zone_seat_c'] = (int) $matches[3];
                    $data['zone_seat_d'] = (int) $matches[4];    
                }

                // Parse extended seat distribution: A8 B8 C15 D9 E12 F12
                if (preg_match('/A(\d+)\s+B(\d+)\s+C(\d+)\s+D(\d+)\s+E(\d+)\s+F(\d+)/', $line, $matches)) {
                    $data['zone_seat_a'] = (int) $matches[1];
                    $data['zone_seat_b'] = (int) $matches[2];
                    $data['zone_seat_c'] = (int) $matches[3];
                    $data['zone_seat_d'] = (int) $matches[4];
                    $data['zone_seat_e'] = (int) $matches[5];
                    $data['zone_seat_f'] = (int) $matches[6];
                }

                // Parse SEATROW TRIM
                if (preg_match('/SEATROW TRIM/', $line)) {
                    $data['seatrow_trim'] = true;
                }

                // Parse RADIO
                if (preg_match('/RADIO/', $line)) {
                    $data['radio'] = true;
                }

                // Parse station details: FRA FRE 3642 POS    0 BAG 7353 TRA    0
                if (preg_match('/([A-Z]{3})\s+FRE\s+(\d+)\s+POS\s+(\d+)\s+BAG\s+(\d+)\s+TRA\s+(\d+)/', $line, $matches)) {
                    $data['station'] = $matches[1];
                    $data['fre'] = (int) $matches[2];
                    $data['pos'] = (int) $matches[3];
                    $data['bag'] = (int) $matches[4];
                    $data['tra'] = (int) $matches[5];
                }

                // Parse SI CAPT: SI CAPT. BARRETTO LIONEL
                if (preg_match('/SI CAPT\.\s+([A-Za-z\s]+)/', $line, $matches)) {
                    $data['captain'] = trim($matches[1]);
                }

                // Parse PREPARED BY: PREPARED BY ABU HURERAH/SHAIKH LC-095
                if (preg_match('/PREPARED BY\s+([A-Za-z\/\s]+)\s+([A-Z0-9\-]+)/', $line, $matches)) {
                    $data['prepared_by'] = trim($matches[1]);
                    $data['prepared_by_code'] = trim($matches[2]);
                }

                // Parse phone number: 9624729798 or 221101236
                if (preg_match('/^(\d{9,15})$/', $line, $matches)) {
                    $data['phone'] = $matches[1];
                }

                // Parse checked baggage pieces: CPH 6/F/2/T/26/L/7
                if (preg_match('/([A-Z]{3})\s+(\d+)\/([A-Z])\/(\d+)\/([A-Z])\/(\d+)\/([A-Z])\/(\d+)/', $line, $matches)) {
                    $data['checked_baggage_station'] = $matches[1];
                    $data['checked_baggage_comp'] = (int) $matches[2];
                    $data['checked_baggage_type1'] = $matches[3];
                    $data['checked_baggage_count1'] = (int) $matches[4];
                    $data['checked_baggage_type2'] = $matches[5];
                    $data['checked_baggage_count2'] = (int) $matches[6];
                    $data['checked_baggage_type3'] = $matches[7];
                    $data['checked_baggage_count3'] = (int) $matches[8];
                }

                // Parse BT, BL, BF data: BT 6/26/485, BL 6/7/96, BF 6/2/42
                if (preg_match('/BT\s+(\d+)\/(\d+)\/(\d+)/', $line, $matches)) {
                    $data['bt_comp'] = (int) $matches[1];
                    $data['bt_count'] = (int) $matches[2];
                    $data['bt_weight'] = (int) $matches[3];
                }
                if (preg_match('/BL\s+(\d+)\/(\d+)\/(\d+)/', $line, $matches)) {
                    $data['bl_comp'] = (int) $matches[1];
                    $data['bl_count'] = (int) $matches[2];
                    $data['bl_weight'] = (int) $matches[3];
                }
                if (preg_match('/BF\s+(\d+)\/(\d+)\/(\d+)/', $line, $matches)) {
                    $data['bf_comp'] = (int) $matches[1];
                    $data['bf_count'] = (int) $matches[2];
                    $data['bf_weight'] = (int) $matches[3];
                }

                // Parse DOW: DOW 127799
                if (preg_match('/DOW\s+(\d+)/', $line, $matches)) {
                    $data['dow'] = (int) $matches[1];
                }

                // Parse SERVICE WEIGHT ADJUSTMENT
                if (preg_match('/SERVICE WEIGHT ADJUSTMENT WEIGHT\/INDEX/', $line)) {
                    $data['service_weight_adjustment'] = true;
                }

                // Parse ADD
                if (preg_match('/ADD/', $line)) {
                    $data['add'] = true;
                }

                // Parse potable water: FRA POTABLE WATER 1058   4.5
                if (preg_match('/([A-Z]{3})\s+POTABLE WATER\s+(\d+)\s+([\d\.]+)/', $line, $matches)) {
                    $data['potable_water_station'] = $matches[1];
                    $data['potable_water_weight'] = (int) $matches[2];
                    $data['potable_water_index'] = (float) $matches[3];
                }

                // Parse DEDUCTIONS
                if (preg_match('/DEDUCTIONS/', $line)) {
                    $data['deductions'] = true;
                }

                // Parse potable water deduction: FRA POTW 75% 264    1.2-
                if (preg_match('/([A-Z]{3})\s+POTW\s+(\d+)%\s+(\d+)\s+([\d\.]+)-/', $line, $matches)) {
                    $data['potw_station'] = $matches[1];
                    $data['potw_percentage'] = (int) $matches[2];
                    $data['potw_weight'] = (int) $matches[3];
                    $data['potw_index'] = (float) $matches[4];
                }

                // Parse LOAD IN CPTS: LOAD IN CPTS 0/0 1/2604 2/3020 3/3074 4/2994 5/422
                if (preg_match('/LOAD IN CPTS\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/', $line, $matches)) {
                    $data['cpt_0'] = (int) $matches[1];
                    $data['compartment_0'] = (int) $matches[2];
                    $data['cpt_1'] = (int) $matches[3];
                    $data['compartment_1'] = (int) $matches[4];
                    $data['cpt_2'] = (int) $matches[5];
                    $data['compartment_2'] = (int) $matches[6];
                    $data['cpt_3'] = (int) $matches[7];
                    $data['compartment_3'] = (int) $matches[8];
                    $data['cpt_4'] = (int) $matches[9];
                    $data['compartment_4'] = (int) $matches[10];
                    $data['cpt_5'] = (int) $matches[11];
                    $data['compartment_5'] = (int) $matches[12];
                }

                // Parse LOAD IN CPTS with compartment 6: LOAD IN CPTS 0/0 1/0 2/0 6/623
                if (preg_match('/LOAD IN CPTS\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)\s+(\d+)\/(\d+)/', $line, $matches)) {
                    $data['cpt_0'] = (int) $matches[1];
                    $data['compartment_0'] = (int) $matches[2];
                    $data['cpt_1'] = (int) $matches[3];
                    $data['compartment_1'] = (int) $matches[4];
                    $data['cpt_2'] = (int) $matches[5];
                    $data['compartment_2'] = (int) $matches[6];
                    // $data['cpt_6'] = (int) $matches[7];
                    // $data['compartment_6'] = (int) $matches[8];
                }

                // Parse PANTRY CODE: PANTRY CODE  NON ULR
                if (preg_match('/PANTRY CODE\s+([A-Z\s]+)/', $line, $matches)) {
                    $data['pantry_code'] = trim($matches[1]);
                }

                // Parse NOTOC: NOTOC: NO
                if (preg_match('/NOTOC:\s+([A-Z]+)/', $line, $matches)) {
                    $data['notoc'] = $matches[1];
                }

                // Parse ALL WEIGHTS IN KGS
                if (preg_match('/ALL WEIGHTS IN KGS/', $line)) {
                    $data['weights_in_kgs'] = true;
                }

                // Parse BW: BW  122562
                if (preg_match('/BW\s+(\d+)/', $line, $matches)) {
                    $data['bw'] = (int) $matches[1];
                }

                // Parse CREW EFFECT: CREW EFFECT  1249 / 0.3 -
                if (preg_match('/CREW EFFECT\s+(\d+)\s+\/\s+([\d\.]+)\s*-/', $line, $matches)) {
                    $data['crew_effect_weight'] = (int) $matches[1];
                    $data['crew_effect_index'] = (float) $matches[2];
                }

                // Parse PANTRY EFFECT: PANTRY EFFECT  3194 / 0
                if (preg_match('/PANTRY EFFECT\s+(\d+)\s+\/\s+([\d\.]+)/', $line, $matches)) {
                    $data['pantry_effect_weight'] = (int) $matches[1];
                    $data['pantry_effect_index'] = (float) $matches[2];
                }

                // Parse balance and seating conditions section
                if (preg_match('/BALANCE AND SEATING CONDITIONS/', $line)) {
                    $data['balance_seating_conditions'] = true;
                }

                // Parse security search requirement
                if (preg_match('/SECURITY SEARCH REQUIREMENT FULFILLED/', $line)) {
                    $data['security_search_requirement'] = 'FULFILLED';
                }

                // Parse ground stability warning
                if (preg_match('/GROUND STABILITY WARNING, CHECK LOAD IN CPT (\d+)\./', $line, $matches)) {
                    $data['ground_stability_warning'] = true;
                    $data['ground_stability_warning_compartment'] = (int) $matches[1];
                } elseif (preg_match('/GROUND STABILITY WARNING, CHECK LOAD/', $line)) {
                    $data['ground_stability_warning'] = true;
                    // Check next line for compartment number
                    if (isset($lines[$index + 1]) && preg_match('/IN CPT (\d+)\./', $lines[$index + 1], $matches)) {
                        $data['ground_stability_warning_compartment'] = (int) $matches[1];
                    }
                }

                // Parse last minute changes
                if (preg_match('/LAST MINUTE CHANGES/', $line)) {
                    $data['last_minute_changes'] = true;
                }

                // Parse forward and aft limits
                if (preg_match('/FWD-LMT\s+ACTL\s+AFT-LMT/', $line)) {
                    $data['limits_header'] = true;
                }

                // // Parse ZFMAC limits (ZFW limits)
                // if (preg_match('/ZFMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/', $line, $matches)) {
                //     $data['zfmac_limits'] = [
                //         'fwd_limit' => (float) $matches[1],
                //         'actual' => (float) $matches[2],
                //         'aft_limit' => (float) $matches[3]
                //     ];
                // }

                // Parse TOMAC limits (TOW limits)
                // if (preg_match('/TOMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/', $line, $matches)) {
                //     $data['tomac_limits'] = [
                //         'fwd_limit' => (float) $matches[1],
                //         'actual' => (float) $matches[2],
                //         'aft_limit' => (float) $matches[3]
                //     ];
                // }

                // // Parse LWMAC limits (Landing Weight limits)
                // if (preg_match('/LWMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/', $line, $matches)) {
                //     $data['lwmac_limits'] = [
                //         'fwd_limit' => (float) $matches[1],
                //         'actual' => (float) $matches[2],
                //         'aft_limit' => (float) $matches[3]
                //     ];
                // }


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
                    'lwmac' => '/\bLWMAC\s+([\d.]+)\s+([\d.]+)\s+([\d.]+)/',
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
                        } elseif ($key === 'lwmac') {
                            $data['lwmac_1'] = (float) $matches[1];
                            $data['lwmac_2'] = (float) $matches[2];
                            $data['lwmac_3'] = (float) $matches[3];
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
                    '/SI DOW (\d+)/' => 'dow',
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
            $this->parseWeights($this->message, $data);
            // echo "<pre>";
            // print_r($data);
            // print_r(count($data));
            // echo "</pre>";
            // header('Content-Type: application/json');
            // dd($data);
            return ($data);
        }
        private function parseWeights($pdfText, &$data)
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
        private function parseFlightDetails($lines, &$data) 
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
            
            // New pattern for the format: "HAM MAD UX462/23 EC-MSZ J30Y303 2/8 23AUG25 1357"
            $pattern = '/(?P<from>\w{3})\s+(?P<to>\w{3})\s+(?P<flight>[A-Z0-9]+)\/(?P<flight_day>\d+)\s+(?P<a_c_reg>[A-Z0-9\-]+)\s+(?P<version>[A-Z0-9]+)\s+(?P<crew>\d+\/\d+)\s+(?P<date>\d{2}[A-Za-z]{3}\d{2})\s+(?P<time>\d{4})/';
            foreach ($lines as $line) {
                if (preg_match($pattern, $line, $matches)) {
                    $data['from'] = $matches['from'];
                    $data['to'] = $matches['to'];
                    $data['flight'] = $matches['flight'];
                    $data['flight_day'] = $matches['flight_day'];
                    $data['a_c_reg'] = $matches['a_c_reg'];
                    $data['version'] = $matches['version'];
                    $data['crew'] = $matches['crew'];
                    $data['flight_date'] = $matches['date'];
                    $data['time'] = $matches['time'];
                    return;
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
                $data['flight_date'] = trim($matches['date']);
                $data['from_to'] = trim($matches['from_to']);
                $data['etd'] = trim($matches['etd']);
                $data['a_c_reg'] = trim($matches['a_c_reg']);
                $data['version'] = trim($matches['version']);
            }

            // Parse format: SK658/03 03SEP25
            $pattern = '/^(?P<flight>\w+)\/(?P<flight_day>\d+)\s+(?P<date>\d{2}[A-Z]{3}\d{2})/';
            foreach ($lines as $line) {
                if (preg_match($pattern, $line, $matches)) {
                    $data['flight'] = trim($matches['flight']);
                    $data['flight_day'] = trim($matches['flight_day']);
                    $data['flight_date'] = trim($matches['date']);
                    break;
                }
            }

            // Parse format: AN EI-GED/FI SK658/MA 002A
            $pattern = '/AN\s+(?P<a_c_reg>[A-Z0-9\-]+)\/(?P<ac_type>[A-Z0-9]+)\s+(?P<flight>\w+)\/(?P<flight_day>\w+)\s+(?P<version>[A-Z0-9]+)/';
            foreach ($lines as $line) {
                if (preg_match($pattern, $line, $matches)) {
                    $data['a_c_reg'] = trim($matches['a_c_reg']);
                    $data['ac_type'] = trim($matches['ac_type']);
                    $data['flight'] = trim($matches['flight']);
                    // Don't override flight_day if it was already set from SK658/03 pattern
                    if (!isset($data['flight_day'])) {
                        $data['flight_day'] = trim($matches['flight_day']);
                    }
                    $data['version'] = trim($matches['version']);
                    break;
                }
            }

            // Parse format: FRA FCO AZ407/21 EIEID 174Y A 2/4 21JUN25 1819
            $pattern = '/(?P<from>[A-Z]{3})\s+(?P<to>[A-Z]{3})\s+(?P<flight>[A-Z0-9]+)\/(?P<flight_day>\d+)\s+(?P<a_c_reg>[A-Z0-9]+)\s+(?P<version>[A-Z0-9\s]+)\s+(?P<crew>\d+\/\d+)\s+(?P<date>\d{2}[A-Z]{3}\d{2})\s+(?P<time>\d{4})/';
            foreach ($lines as $line) {
                if (preg_match($pattern, $line, $matches)) {
                    $data['from'] = trim($matches['from']);
                    $data['to'] = trim($matches['to']);
                    $data['flight'] = trim($matches['flight']);
                    $data['flight_day'] = trim($matches['flight_day']);
                    $data['a_c_reg'] = trim($matches['a_c_reg']);
                    $data['version'] = trim($matches['version']);
                    $data['crew'] = trim($matches['crew']);
                    $data['flight_date'] = trim($matches['date']);
                    $data['time'] = trim($matches['time']);
                    break;
                }
            }

            // Parse format: MUC MAD UX1518/01   EC-OBP   189Y-I       2/5      01SEP25 1842
            $pattern = '/(?P<from>[A-Z]{3})\s+(?P<to>[A-Z]{3})\s+(?P<flight>[A-Z0-9]+)\/(?P<flight_day>\d+)\s+(?P<a_c_reg>[A-Z0-9\-]+)\s+(?P<version>[A-Z0-9\-]+)\s+(?P<crew>\d+\/\d+)\s+(?P<date>\d{2}[A-Z]{3}\d{2})\s+(?P<time>\d{4})/';
            foreach ($lines as $line) {
                if (preg_match($pattern, $line, $matches)) {
                    $data['from'] = trim($matches['from']);
                    $data['to'] = trim($matches['to']);
                    $data['flight'] = trim($matches['flight']);
                    $data['flight_day'] = trim($matches['flight_day']);
                    $data['a_c_reg'] = trim($matches['a_c_reg']);
                    $data['version'] = trim($matches['version']);
                    $data['crew'] = trim($matches['crew']);
                    $data['flight_date'] = trim($matches['date']);
                    $data['time'] = trim($matches['time']);
                    break;
                }
            }

        }

    

    private function parseLoadInCompartments($line, &$data)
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

    private function parsePassengerCabinBag($line, &$data)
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
}
