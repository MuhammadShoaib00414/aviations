<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class LDMMessageParser
{
    private string $message;
    private string $aircraft_config = "";
    private int $flight_details_line = 0;
    private bool $debug = true;
    private array $debug_data = [];

    public function __construct($message)
    {
        $this->message = $message;
    }

    private function addDebugData($key, $index, $line) {
        $this->debug_data[$key] = ['index' => $index, 'line' => $line];
    }

    private function print_debug_data() {
        $table = "<table class='table table-sm table-striped table-bordered table-light'>";
        $table .= "<thead class='table-dark'><tr><th>Key</th><th>Index</th><th>Line</th></tr></thead><tbody>";
        foreach ($this->debug_data as $key => $value) {
            $table .= "<tr>";
            $table .= "<td>" . htmlspecialchars($key) . "</td>";
            $table .= "<td>" . htmlspecialchars($value['index']) . "</td>";
            $table .= "<td>" . htmlspecialchars($value['line']) . "</td>";
            $table .= "</tr>";
        }
        $table .= "</tbody></table>";
        echo $table;
    }

    public function parse()
    {
        $lines  = explode("\n", $this->message);
        $data   = [
            'message_type'          => [],
            'flight_details'        => [],
            'load_details'          => [],
            'supplementary_info'    => [],
        ];

        foreach ($lines as $index => $line) {
            $line = trim($line);
            $line = str_replace(['\x07','',''], '', $line);
           
            if($index === 1) {
                $line = str_replace(' ', '', $line);
            }

            if (preg_match('/^(LDM)$/', $line)) {
                $this->addDebugData('1', $index, $line);
                $data['message_type'] = $line;
                $this->flight_details_line = 1;
            } elseif ($this->flight_details_line === 1 && Str::startsWith($line, '.PAX/') === false && preg_match('/^[A-Z0-9\/.]+\.[A-Z0-9\/.]+\.[A-Z0-9\/.]+\.[A-Z0-9\/.]+$/', $line)) {
                $this->addDebugData('2', $index, $line);
                if(empty($data['flight_details'])) {
                $data['message_type'] = $line;                
                $this->flight_details_line = 1;
            } elseif ($this->flight_details_line === 1 && Str::startsWith($line, '.PAX/') === false && preg_match('/^[A-Z0-9\/.]+\.[A-Z0-9\/.]+\.[A-Z0-9\/.]+\.[A-Z0-9\/.]+$/', $line)) {           
                if(empty($data['flight_details'])) {                    
                    $data['flight_details'] = $this->parseFlightDetails($line);
                }
                $this->flight_details_line = 0;
            } elseif ($this->flight_details_line === 1 && Str::startsWith($line, '.PAX/') === false && preg_match('/^[A-Z]{1`,3}\d+\/\d{1,2}\.\w+\.\w+\.\d+\/\d+$/', $line)) {
                $this->addDebugData('3', $index, $line);
                if(empty($data['flight_details'])) {
                    $data['flight_details'] = $this->parseFlightDetails($line);
                }
                $this->flight_details_line = 0;
            } elseif ($this->flight_details_line === 1 && Str::startsWith($line, '.PAX/') === false && preg_match('/^[A-Z]{1,3}\d+\/\d{1,2}\.\w+\.\d{3}[A-Z]\/[A-Z]\d{3}\.\d+\/\d+$/', $line)) {
                $this->addDebugData('4', $index, $line);
                if(empty($data['flight_details'])) {
                    $data['flight_details'] = $this->parseFlightDetailsV2($line);
                }
                $this->flight_details_line = 0;
            } elseif (preg_match('/^-[\w]+\.(\d+\/\d+\/\d+\/\d+|(\d+\/\d+))/', $line,$matches)) {      
                $this->addDebugData('5', $index, $line);        
                $data['load_details'][] = $this->parseLoadDetails($line);
                $data['supplementary_info'] = [];
                foreach($data['load_details'] as $item){
                    if (array_key_exists('baggage', $item) || array_key_exists('mail', $item) || array_key_exists('cargo', $item)) {
                        $result = [
                            'baggage' => ($item['baggage']) ?? '',
                            'cargo' => ($item['cargo']) ?? '',
                            'mail' => ($item['mail']) ?? '',
                        ];
                        $data['supplementary_info'][] = $result;
                    }
                }
                $this->flight_details_line = 0;
            } elseif (Str::startsWith($line, '.PAX/')) {
                $this->addDebugData('6', $index, $line);
                $line   = substr($line, 1);
                $parts  = explode('.', trim($line));
                $load_details_index = 0;
                if(isset($data['load_details'][0]['pax_by_cabin']) and !empty($data['load_details'][0]['pax_by_cabin'])) {
                    $load_details_index = 1;
                }
                foreach ($parts as $part) {
                    if($part && Str::startsWith($part, 'PAX/') && isset($data['load_details'][0])) {
                        $paxCounts = explode('/', substr($part, 4));
                        $data['load_details'][$load_details_index]['pax_by_cabin'] = substr($part, 4);
                        if(count($paxCounts) === 1 && Str::contains($this->aircraft_config, 'Y')) {
                            $data['load_details'][$load_details_index]['pax_y'] = $paxCounts[0] ?? '';
                        }else {
                            if ($this->aircraft_config) {
                                preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $this->aircraft_config, $matches, PREG_SET_ORDER);
                                $matches = array_map('array_filter', $matches);
                                $matches = array_map('array_values', $matches);
                                foreach ($matches as $pax_index => $pax_name) {
                                    foreach ($pax_name as $pax_alpha) {
                                        if (ctype_alpha($pax_alpha)) {
                                            $paxRelation = $this->pax_relation($pax_alpha);
                                            if ($paxRelation) {
                                                $data['load_details'][$load_details_index][$paxRelation] = $paxCounts[$pax_index] ?? '';
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    } elseif (Str::startsWith($part, 'JMP/')) {
                        $data['load_details'][$load_details_index]['jump_seat_passenger'] = substr($part, 4); // Extracting number of jump seat passengers
                    } elseif (Str::startsWith($part, 'CRW/')) {
                        $data['load_details'][$load_details_index]['additional_crew'] = substr($part, 4); // Extracting number of additional crew members
                    } elseif (Str::startsWith($part, 'PAD/')) {
                        $data['load_details'][$load_details_index]['passenger_available_for_disembarkation'] = substr($part, 4); // Extracting PAD details
                    } elseif (Str::startsWith($part, 'DHC/')) {
                        $data['load_details'][$load_details_index]['deadhead_crew'] = substr($part, 4);
                    } elseif (preg_match('/^B(\d+)\/(\d+)/', $part,$matches)) {
                        $data['supplementary_info'][0]['baggage'] = ['pieces'=> $matches[1] , 'weight'=> $matches[2] ];
                    } elseif (preg_match('/^C(\d+)/', $part,$matches)) {
                        $data['supplementary_info'][0]['cargo'] = [ 'weight'=> $matches[1] ];
                    } elseif (preg_match('/^M(\d+)/', $part,$matches)) {
                        $data['supplementary_info'][0]['mail'] = [ 'weight'=> $matches[1] ];
                    }

                }
                $this->flight_details_line = 0;
            } elseif (preg_match('/^\.H[1-9]/', $line)) {
                $this->addDebugData('7', $index, $line);
                $line   = substr($line, 1);
                $parts  = explode('.', trim($line));
                $load_details_index = 0;
                if(isset($data['load_details'][0]['pax_by_cabin']) and !empty($data['load_details'][0]['pax_by_cabin'])) {
                    $load_details_index = 1;
                }
                foreach ($parts as $part) {
                    if($part && Str::startsWith($part, 'PAX/') && isset($data['load_details'][0])) {
                        $paxCounts = explode('/', substr($part, 4));
                        $data['load_details'][$load_details_index]['pax_by_cabin'] = substr($part, 4);
                        if(count($paxCounts) === 1 && Str::contains($this->aircraft_config, 'Y')) {
                            $data['load_details'][$load_details_index]['pax_y'] = $paxCounts[0] ?? '';
                        }else {
                            if ($this->aircraft_config) {
                                preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $this->aircraft_config, $matches, PREG_SET_ORDER);
                                $matches = array_map('array_filter', $matches);
                                $matches = array_map('array_values', $matches);
                                foreach ($matches as $pax_index => $pax_name) {
                                    foreach ($pax_name as $pax_alpha) {
                                        if (ctype_alpha($pax_alpha)) {
                                            $paxRelation = $this->pax_relation($pax_alpha);
                                            if ($paxRelation) {
                                                $data['load_details'][$load_details_index][$paxRelation] = $paxCounts[$pax_index] ?? '';
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }elseif (Str::startsWith($part, 'JMP/')) {
                        $data['load_details'][$load_details_index]['jump_seat_passenger'] = substr($part, 4); // Extracting number of jump seat passengers
                    } elseif (Str::startsWith($part, 'CRW/')) {
                        $data['load_details'][$load_details_index]['additional_crew'] = substr($part, 4); // Extracting number of additional crew members
                    } elseif (Str::startsWith($part, 'PAD/')) {
                        $data['load_details'][$load_details_index]['passenger_available_for_disembarkation'] = substr($part, 4); // Extracting PAD details
                    } elseif (Str::startsWith($part, 'DHC/')) {
                        $data['load_details'][$load_details_index]['deadhead_crew'] = substr($part, 4);
                    }
                }
                $this->flight_details_line = 0;
            } elseif (Str::startsWith($line, 'SI ')) {
                $this->addDebugData('8', $index, $line);
                $line = preg_replace('/\s+/', ' ', $line);
                $result = [];
                $total = $data['load_details'];
                foreach ($total as $item) {
                    if (array_key_exists('total_dead_weight', $item)) {
                        $result[] = [
                            'destination' => $item['destination'],
                            'total_dead_weight' => $item['total_dead_weight']
                        ];
                    }
                }

                $supplementary_info = $this->parseSupplementaryInfo($line,$result);
                if($supplementary_info){
                    foreach($result as $index_cc => $cc){
                        if(isset($cc['destination']) && is_array($supplementary_info) && $cc['destination'] === $supplementary_info['destination']){
                            $data['supplementary_info'][$index_cc] = $this->parseSupplementaryInfo($line,$total);
                        }
                    }

                }
            }elseif (preg_match('/^\.B(\d+)/', $line,$matches)) {
                $this->addDebugData('9', $index, $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
            }elseif (preg_match('/^[A-Z]{3} C /', $line)) {
                $this->addDebugData('10', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/^\.B[1-9]/', $line,$matches)) {
                    $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
                    $this->flight_details_line = 0;
            } elseif (preg_match('/^[A-Z]{3} C /', $line)) {

                if(isset($data['supplementary_info'][0])){
                    if (!array_key_exists('pieces', $data['supplementary_info'][0]['baggage'])){
                        $line = preg_replace('/\s+/', ' ', $line);
                        $data['supplementary_info'][0] = $this->parseSupplementaryInfo($line,$total='');
                    }
                }else{
                    $data['supplementary_info'][0] = $this->parseSupplementaryInfo($line,$total='');
                }
            }elseif(preg_match('/[A-Z]{3}\s{1,}BAG\s/', $line)) {
                $this->addDebugData('11', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/[A-Z]{3}\s{1,}BAG\s/', $line)) {
                if(isset($data['supplementary_info'][0])){
                    if (!array_key_exists('pieces', $data['supplementary_info'][0]['baggage'])){
                        $line = preg_replace('/\s+/', ' ', $line);
                        $data['supplementary_info'][0] = $this->parseSupplementaryInfo($line,$total='');
                    }
                }else{
                    $data['supplementary_info'][0] = $this->parseSupplementaryInfo($line,$total='');
                }
            }elseif(preg_match('/[A-Z]{3}\s{1,}FRE\s{1,}/', $line)) {
                $this->addDebugData('12', $index, $line);
                $line = preg_replace('/\s+/', ' ', $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
            }elseif(preg_match('/[A-Z]{3}\s{1,}POS\s{1,}/', $line)) {
                $this->addDebugData('13', $index, $line);
                $line = preg_replace('/\s+/', ' ', $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
            }elseif(preg_match('/[A-Z]{3}\.\d+/', $line)) {
                $this->addDebugData('14', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/[A-Z]{3}\s{1,}FRE\s{1,}/', $line)) {
                $line = preg_replace('/\s+/', ' ', $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
                $this->flight_details_line = 0;
            } elseif (preg_match('/[A-Z]{3}\s{1,}POS\s{1,}/', $line)) {
                $line = preg_replace('/\s+/', ' ', $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
                $this->flight_details_line = 0;
            } elseif (preg_match('/[A-Z]{3}\.\d+/', $line)) {
                $result = [];
                $total = $data['load_details'] ?? null;
                if(!empty($total) and is_array($total)) {
                    foreach ($total as $item) {
                        if (array_key_exists('total_dead_weight', $item)) {
                            $result[] = [
                                'destination' => $item['destination'],
                                'total_dead_weight' => $item['total_dead_weight']
                            ];
                        }
                    }
                }
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$result);
            }elseif (preg_match('/^(?!\.pax).B\/(\d+)/', $line,$matches)) {
                $this->addDebugData('15', $index, $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
            }elseif (preg_match('/BAGS\s(\d+)/', $line,$matches)) {
                $this->addDebugData('16', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/^(?!\.pax).B\/(\d+)/', $line,$matches)) {
     
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
                $this->flight_details_line = 0;
            } elseif (preg_match('/BAGS\s(\d+)/', $line,$matches)) {
                $baggagePieces = $this->parseSupplementaryInfo($line,$total='');
                $pieces = $baggagePieces['baggage']['pieces'];
                if($pieces !=null){
                    $data['supplementary_info'][0]['baggage']['pieces'] = $pieces ;
                }
            }elseif (preg_match('/\.B/', $line,$matches)) {
                $this->addDebugData('17', $index, $line);
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
            }elseif (preg_match('/^\d+\s+CGO\s+LDD\s+H\/\d+$/', $line)) {
                $this->addDebugData('18', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/\.B/', $line,$matches)) {
           
                $data['supplementary_info'][] = $this->parseSupplementaryInfo($line,$total='');
                $this->flight_details_line = 0;
            } elseif (preg_match('/^\d+\s+CGO\s+LDD\s+H\/\d+$/', $line)) {
                $data['loading_info'] = $this->parseLoadingInfo($line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/^NOTOC:.+$/', $line)) {
                $this->addDebugData('19', $index, $line);
                $data['notoc'] = $this->parseNotoc($line);
            }elseif (preg_match('/FUEL IN TANKS (\d+)/', $line, $matches)) {
                $this->addDebugData('20', $index, $line);
                $data['fuel'] = $matches[1];
            }elseif (preg_match('/^\.PAX\/(\d+)/', $line)) {
                $this->addDebugData('21', $index, $line);
                $parts = explode('.', $line);
                foreach ($parts as $part) {
                    if($part && Str::startsWith($part, 'PAX/') && isset($data['load_details'][0])) {
                        $paxCounts = explode('/', substr($part, 4));
                        $data['load_details'][0]['pax_by_cabin'] = substr($part, 4);
                        if($this->aircraft_config) {
                            preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $this->aircraft_config, $matches, PREG_SET_ORDER);
                            $matches = array_map('array_filter', $matches);
                            $matches = array_map('array_values', $matches);
                            foreach ($matches as $pax_index => $pax_name) {
                                foreach($pax_name as $pax_alpha) {
                                    if(ctype_alpha($pax_alpha)) {
                                        $paxRelation = $this->pax_relation($pax_alpha);
                                        if($paxRelation) {
                                            $data['load_details'][0][$paxRelation] = $paxCounts[$pax_index] ?? '';
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }elseif (Str::contains($line,'PAX/')) {
                $this->addDebugData('22', $index, $line);
                $this->flight_details_line = 0;
            } elseif (preg_match('/FUEL IN TANKS (\d+)/', $line, $matches)) {
                $data['fuel'] = $matches[1];
                $this->flight_details_line = 0;
            } elseif (preg_match('/^\.PAX\/(\d+)/', $line)) {
                $parts = explode('.', $line);
                foreach ($parts as $part) {
                    if($part && Str::startsWith($part, 'PAX/') && isset($data['load_details'][0])) {
                        $paxCounts = explode('/', substr($part, 4));
                        $data['load_details'][0]['pax_by_cabin'] = substr($part, 4);
                        if($this->aircraft_config) {
                            preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $this->aircraft_config, $matches, PREG_SET_ORDER);
                            $matches = array_map('array_filter', $matches);
                            $matches = array_map('array_values', $matches);
                            foreach ($matches as $pax_index => $pax_name) {
                                foreach($pax_name as $pax_alpha) {
                                    if(ctype_alpha($pax_alpha)) {
                                        $paxRelation = $this->pax_relation($pax_alpha);
                                        if($paxRelation) {
                                            $data['load_details'][0][$paxRelation] = $paxCounts[$pax_index] ?? '';
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
                $this->flight_details_line = 0;
            }
        }
        if($this->debug) {
            $this->print_debug_data();
        }
        return $data;
    }

    private function parseFlightDetails($line){
        $parts          = explode('.', $line);
        $flight         = explode('/', $parts[0]);
        $aircraftConfig = $parts[2] ?: "";

        // Parsing the aircraft configuration for class and seat count
        //preg_match_all('/([FCJWYS])(\d+)/', $aircraftConfig, $matches, PREG_SET_ORDER);
        preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $aircraftConfig, $matches, PREG_SET_ORDER);
        $matches = array_map('array_filter', $matches);
        $matches = array_map('array_values', $matches);

        $classInfo = [];
        foreach ($matches as $match) {
            $classType = "";
            if($match[1] === "C" || $match[2] === "C") {
                $classType = "Business Class";
            }elseif($match[1] === "Y" || $match[2] === "Y") {
                $classType = "Economy Class";
            }elseif($match[1] === "F" || $match[2] === "F") {
                $classType = "First Class";
            }elseif($match[1] === "W" || $match[2] === "W") {
                $classType = "Premium Economy Class";
            }elseif($match[1] === "J" || $match[2] === "J") {
                $classType = "Business Class";
            }elseif($match[1] === "S" || $match[2] === "S") {
                $classType = "Basic Economy Class";
            }elseif($match[1] === "M" || $match[2] === "M") {
                $classType = "Economy Class";
            }
            $seatCount      = 0;
            $seatType       = 0;

            if(isset($match[2]) and is_numeric($match[2])) {
                $seatCount = $match[2];
            }elseif (isset($match[1]) and is_numeric($match[1])) {
                $seatCount = $match[1];
            }
            if(isset($match[2]) and !is_numeric($match[2])) {
                $seatType = $match[2];
            }elseif (isset($match[1]) and !is_numeric($match[1])) {
                $seatType = $match[1];
            }

            $classInfo[]    = [
                'class'         => $classType,
                'total_seats'   => $seatCount,
                'type'          => $seatType ?? "",
                'formatted'     => $match[0] ?? "",
                'custom_format' => ($seatType.$seatCount) ?? $match[0] ?? ""
            ];
        }

        $flight_day         = $flight[1] ?? 0;
        $flight_date        = "";

        if($flight_day) {
            $flight_date    = date('Y-m-') .$flight_day;
            $utcDate        = Carbon::createFromFormat('Y-m-d', $flight_date, 'UTC');
            $currentUtcDate = Carbon::now('UTC');
            if ($utcDate->gt($currentUtcDate)) {
                $utcDate->subMonth();
                $flight_date = $utcDate->toDateString();
            }
        }
        $code_counter = 2;
        if(isset($flight[0]) and !empty($flight[0])) {
            if(Str::startsWith($flight[0], "EJU")) {
                $code_counter = 3;
            }
        }
        $this->aircraft_config = $parts[2] ?? "";
        if(trim(substr($flight[0], $code_counter))) {
            return [
                'call_sign'         => trim($flight[0]) ?? "",
                'airline_code'      => trim(substr($flight[0], 0, $code_counter)),
                'flight_number'     => trim(substr($flight[0], $code_counter)),
                'date'              => $flight_day,
                'flight_date'       => $flight_date,
                'aircraft_reg'      => $parts[1],
                'aircraft_config'   => $parts[2],
                'class_info'        => $classInfo,
                'crew'              => $parts[3]
            ];
        }
    }

    private function parseFlightDetailsV2($line){
        $parts          = explode('.', $line);
        $flight         = explode('/', $parts[0]);
        $aircraftConfig = $parts[2] ?: "";

        // Parsing the aircraft configuration for class and seat count
        preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $aircraftConfig, $matches, PREG_SET_ORDER);
        $matches = array_map('array_filter', $matches);
        $matches = array_map('array_values', $matches);

        $classInfo = [];
        foreach ($matches as $match) {
            $classType = "";
            if($match[1] === "C" || $match[2] === "C") {
                $classType = "Business Class";
            }elseif($match[1] === "Y" || $match[2] === "Y") {
                $classType = "Economy Class";
            }elseif($match[1] === "F" || $match[2] === "F") {
                $classType = "First Class";
            }elseif($match[1] === "W" || $match[2] === "W") {
                $classType = "Premium Economy Class";
            }elseif($match[1] === "J" || $match[2] === "J") {
                $classType = "Business Class";
            }elseif($match[1] === "S" || $match[2] === "S") {
                $classType = "Basic Economy Class";
            }elseif($match[1] === "M" || $match[2] === "M") {
                $classType = "Economy Class";
            }
            $seatCount      = 0;
            $seatType       = 0;

            if(isset($match[2]) and is_numeric($match[2])) {
                $seatCount = $match[2];
            }elseif (isset($match[1]) and is_numeric($match[1])) {
                $seatCount = $match[1];
            }
            if(isset($match[2]) and !is_numeric($match[2])) {
                $seatType = $match[2];
            }elseif (isset($match[1]) and !is_numeric($match[1])) {
                $seatType = $match[1];
            }

            $classInfo[]    = [
                'class'         => $classType,
                'total_seats'   => $seatCount,
                'type'          => $seatType ?? "",
                'formatted'     => $match[0] ?? "",
                'custom_format' => ($seatType.$seatCount) ?? $match[0] ?? ""
            ];
        }

        $flight_day         = $flight[1];
        $flight_date        = "";

        if($flight_day) {
            $flight_date    = date('Y-m-') .$flight_day;
            $utcDate        = Carbon::createFromFormat('Y-m-d', $flight_date, 'UTC');
            $currentUtcDate = Carbon::now('UTC');
            if ($utcDate->gt($currentUtcDate)) {
                $utcDate->subMonth();
                $flight_date = $utcDate->toDateString();
            }
        }
        $code_counter = 2;
        if(isset($flight[0]) and !empty($flight[0])) {
            if(Str::startsWith($flight[0], "EJU")) {
                $code_counter = 3;
            }
        }
        $aircraft = explode('/', $parts[2]);
        return [
            'call_sign'         => trim($flight[0]) ?? "",
            'airline_code'      => trim(substr($flight[0], 0, $code_counter)),
            'flight_number'     => trim(substr($flight[0], $code_counter)),
            'date'              => $flight_day,
            'flight_date'       => $flight_date,
            'aircraft_reg'      => $parts[1],
            'aircraft_config'   => $aircraft[0] ?? null,
            'aircraft_type'     => $aircraft[1] ?? null,
            'class_info'        => $classInfo,
            'crew'              => $parts[3]
        ];
    }

    private function parseLoadDetails($line)
    {
        $data = [
            'destination'           => '',
            'pax_counts'            => [],
            'cargo_in_cabin'        => '',
            'total_dead_weight'     => '',
            'compartment_weights'   => [],
            'deadhead_crew'         => '',
            'jump_seat_passenger'   => '',
            'additional_crew'       => '',
            'passenger_available_for_disembarkation' => '',
            'pax_by_cabin'          => '',
            'pax_c'                 => '',
            'pax_y'                 => '',
            'pax_w'                 => '',
            'pax_f'                 => ''
        ];
        $parts = explode('.', $line);
        // dd($parts);
        foreach ($parts as $part) {
            if (Str::startsWith($part, '-')) {
                $data['destination'] = substr($part, 1);
            } elseif (Str::startsWith($part, 'B/')) {
                $data['baggage']['weight'] = substr($part, 2);
            } elseif (preg_match('/^B(\d+)\/(\d+)/',$part,$matches)) {
                $data['baggage']=['pieces'=> $matches[1],'weight'=>$matches[2]];
            } elseif (preg_match('/^C(\d+)/',$part,$matches)) {
                $data['cargo']=['weight'=> $matches[1]];
            } elseif (preg_match('/^M(\d+)/',$part,$matches)) {
                $data['mail']=['weight'=> $matches[1]];
            } elseif (Str::startsWith($part, 'C/')) {
                $data['cargo']['weight'] = substr($part, 2);
            } elseif (Str::startsWith($part, 'M/')) {
                $data['mail']['weight'] = substr($part, 2);
            } elseif (Str::startsWith($part, 'T')) {
                $data['total_dead_weight'] = substr($part, 1);
            } elseif (Str::startsWith($part, 'PAX/')) {
                $paxCounts = explode('/', substr($part, 4));
                $data['pax_by_cabin'] = substr($part, 4);

                if($this->aircraft_config) {

                    preg_match_all('/([FCJMWYS])(\d+)|(\d+)([FCJMWYS])/', $this->aircraft_config, $matches, PREG_SET_ORDER);
                    $matches = array_map('array_filter', $matches);
                    $matches = array_map('array_values', $matches);

                    foreach ($matches as $pax_index => $pax_name) {
                        foreach($pax_name as $pax_alpha) {
                            if(ctype_alpha($pax_alpha)) {
                                $paxRelation = $this->pax_relation($pax_alpha);
                                if($paxRelation) {
                                    $data[$paxRelation] = $paxCounts[$pax_index] ?? '';
                                }
                            }
                        }
                    }
                }
            } elseif (Str::startsWith($part, 'DHC/')) {
                $data['deadhead_crew'] = substr($part, 4);
            } elseif (preg_match('/^(\d+)\/(\d+)\/(\d+)(\/\d+)?$/', $part, $matches)) {
                // Check if there are 4 parts (M/F/C/I) or 3 parts (A/C/I)
                if(isset($matches[4])) {
                    // Male/Female/Child/Infant format
                    $data['pax_counts'] = [
                        'male'      => $matches[1],
                        'female'    => $matches[2],
                        'child'     => $matches[3],
                        'infant'    => substr($matches[4], 1) // Remove leading '/'
                    ];
                } else {
                    // Adult/Child/Infant format
                    $data['pax_counts'] = [
                        'adult' => $matches[1],
                        'child' => $matches[2],
                        'infant' => $matches[3]
                    ];
                }
            } elseif (preg_match('/^\d+\/\d+$/', $part)) {
                $data['compartment_weights'][] = $part;
            } elseif (is_numeric($part)) {
                $data['cargo_in_cabin'] = $part;
            }elseif (Str::startsWith($part, 'JMP/')) {
                $data['jump_seat_passenger'] = substr($part, 4); // Extracting number of jump seat passengers
            } elseif (Str::startsWith($part, 'CRW/')) {
                $data['additional_crew'] = substr($part, 4); // Extracting number of additional crew members
            } elseif (Str::startsWith($part, 'PAD/')) {
                $data['passenger_available_for_disembarkation'] = substr($part, 4); // Extracting PAD details
            }
        }

        return $data;
    }

    private function parseSupplementaryInfo($line,$result)
    {
        $item = $line;
        $data = [
            'cargo'         => '',
            'mail'          => '',
            'baggage'       => '',
            'eic'           => '',
            'transit'       => '',
            'other_info'    => '',
            'destination'   => '',
        ];

        if(preg_match('/\b(CHECKED BAGGAGE|DLW|CARGO|PIECES|LOAD)\b/i',$item,$matches)){
            return true;
        }
        if (preg_match('/SI\s([A-Za-z]+)\s\d+\/\d+/', $item, $matches)) {
            return true;
        }

        if(preg_match('/^SI\s+\d+/i',$item,$matches)){
            return true;
        }

        if(preg_match('/SI\s([A-Z]+)\sB\/(\d+)/', $item, $matches)  ) {
            $data['baggage'] = ['weight'=> $matches[2]];
            $data['destination'] = $matches[1];
        }

        if(preg_match('/BAGS\s(\d+)\sPCS/', $item, $matches)  ) {
            $data['baggage'] = ['pieces'=>$matches[1]];
        }

        if(preg_match('/SI\s([A-Z]+)\sFRE\s(\d+)\sPOS\s(\d+)\sBAG\s(\d+)\sTRA/', $item, $matches)  ) {
            $data['baggage'] = ['weight'=> $matches[4]];
            $data['destination'] = $matches[1];
            $data['cargo'] = ['weight'=> $matches[2]];
            $data['mail'] = ['weight'=> $matches[3]];
        }
        if(preg_match('/([A-Z]+)\s{1,}C\s{1,}\s(\d+)\s{1,}M\s{1,}(\d+)\s{1,}B\s{1,}(\d+)\/\s{1,}(\d+)\s{1,}O\s{1,}(\d+)\s{1,}T\s{1,}(\d+)/', $item, $matches)  ) {
            $data['destination'] = $matches[1];
            $data['baggage'] = ['pieces'=> $matches[4] , 'weight'=> $matches[5]];
            $data['cargo'] = ['weight'=> $matches[2]];
            $data['mail'] = ['weight'=> $matches[3]];
            $data['transit'] = ['weight'=> $matches[7]];
            $data['eic'] = $matches[6];
        }

        if(preg_match('/SI\s([A-Z]+)\sTRA\s(\d+)\sFRE\s(\d+)\sBAG\s(\d+)/', $item, $matches)  ) {
            $data['transit'] = ['weight'=> $matches[2]];
            $data['destination'] = $matches[1];
            $data['cargo'] = ['weight'=> $matches[3]];
            $data['baggage'] = ['weight'=> $matches[4]];
        }


        if(preg_match('/([A-Z]+)\sPOS\s(\d+)\sFRE\s(\d+)\sTRA\s(\d+)\sBAG\s(\d+)/', $item, $matches)  ) {
            $data['destination'] = $matches[1];
            $data['baggage'] = ['weight'=> $matches[5]];
            $data['cargo'] = ['weight'=> $matches[3]];
            $data['mail'] = ['weight'=> $matches[2]];
            $data['transit'] = ['weight'=> $matches[4]];
        }


        if(preg_match('/^\.B(\d+)\/(\d+).C\/(\d+).M\/(\d+)/',$item,$matches)){
            
            $data['baggage'] = ['pieces'=> $matches[1],'weight'=> $matches[2]];
            $data['cargo'] = ['weight'=> $matches[3]];
            $data['mail'] = ['weight'=> $matches[4]];
        }

        if(preg_match('/^\.C(\d+).M(\d+)/',$item,$matches)){
            $data['cargo'] = ['weight'=> $matches[1]];
            $data['mail'] = ['weight'=> $matches[2]];
        }


        if(preg_match('/^\.[A-Z]{3}\/(\d+)\/(\d+)\.B(\d+)\/(\d+)/',$item,$matches)){

            $data['baggage'] = ['pieces'=> $matches[3],'weight'=> $matches[4]];
        }


        if(preg_match('/([A-Z]+)\s{1,}FRE\s{1,}(\d+)\s{1,}POS\s{1,}(\d+)\s{1,}BAG\s{1,}(\d+)\s{1,}TRA\s{1,}(\d+)/', $item, $matches)  ) {

            $data['destination'] = $matches[1];
            $data['cargo'] = ['weight'=> $matches[2]];
            $data['mail'] = ['weight'=> $matches[3]];
            $data['baggage'] = ['weight'=> $matches[4]];
            $data['transit'] = ['weight'=> $matches[5]];
        }

        if(preg_match('/([A-Z]+)\s{1,}BAG\s{1,}(\d+)\s{1,}FRE\s{1,}(\d+)\s{1,}POS\s{1,}(\d+)\s{1,}TRA\s{1,}(\d+)/', $item, $matches)  ) {

            $data['destination'] = $matches[1];
            $data['baggage'] = ['weight'=> $matches[2]];
            $data['cargo'] = ['weight'=> $matches[3]];
            $data['mail'] = ['weight'=> $matches[4]];
            $data['transit'] = ['weight'=> $matches[5]];
        }

        if(preg_match('/SI\s{1,}([A-Z]+)\s{1,}BAG\s{1,}(\d+)\s{1,}FRE\s{1,}(\d+)\s{1,}POS\s{1,}(\d+)/', $item, $matches)  ) {
            $data['destination'] = $matches[1];
            $data['baggage'] = ['weight'=> $matches[2]];
            $data['cargo'] = ['weight'=> $matches[3]];
            $data['mail'] = ['weight'=> $matches[4]];
        }

        if(preg_match('/SI\s([A-Z]+)\sBAG\s(\d+)\sPOS\s(\d+)\sFRE\s(\d+)/', $item, $matches)  ) {
            $data['baggage'] = ['weight'=> $matches[2]];
            $data['cargo'] = ['weight'=> $matches[4]];
            $data['mail'] = ['weight'=> $matches[3]];
        }

        if(preg_match('/SI\s([A-Z]+)\sFRE\s(\d+)\sPOS\s(\d+)\sBAG\s(\d+)/', $item, $matches)  ) {
            $data['baggage'] = ['weight'=> $matches[4]];
            $data['cargo'] = ['weight'=> $matches[2]];
            $data['mail'] = ['weight'=> $matches[3]];
        }

        if(preg_match('/SI\s([A-Z]+)\.(\d+)bags/', $item, $matches)  ) {

            $data['destination'] = $matches[1];
            $data['baggage'] = ['pieces'=> $matches[2]];
        }
        elseif (preg_match('/B\/(\d+)\/(\d+)/', $item, $baggageMatches)) {
            $data['baggage'] = ['pieces' => $baggageMatches[1], 'weight' => $baggageMatches[2]];
        }elseif(preg_match('/B\/(\d+)/', $item, $baggageMatches)){
            $data['baggage'] = ['weight' => $baggageMatches[1]];
        }elseif(preg_match('/B (\d+)\/ (\d+)/', $item, $baggageMatches)){
            $data['baggage'] = ['pieces' => $baggageMatches[1], 'weight' => $baggageMatches[2]];
        }elseif(preg_match('/B(\d+)\/(\d+)/', $item, $baggageMatches)){
            $data['baggage'] = ['pieces' => $baggageMatches[1], 'weight' => $baggageMatches[2]];
        }elseif(preg_match('/.(\d+)bags/', $item, $baggageMatches)){
            $data['baggage'] = ['pieces' => $baggageMatches[1]];
        }elseif(preg_match('/\sB\s(\d+)\/(\d+)/', $item, $baggageMatches)){
            $data['baggage'] = ['pieces' => $baggageMatches[1],'weight' => $baggageMatches[2]];
        }
        if (preg_match('/\sC\/(\d+)\/(\d+)/', $item, $cargoMatches)) {
            $data['cargo'] = ['pieces' => $cargoMatches[1], 'weight' => $cargoMatches[2]];
        }elseif((preg_match('/\sC\/(\d+)/', $item, $cargoMatches))){
            $data['cargo'] = ['weight' => $cargoMatches[1]];
        }elseif((preg_match('/C (\d+)/', $item, $cargoMatches))){
            $data['cargo'] = ['weight' => $cargoMatches[1]];
        }elseif((preg_match('/C(\d+)/', $item, $cargoMatches))){
            $data['cargo'] = ['weight' => $cargoMatches[1]];
        }

        if (preg_match('/M\/(\d+)/', $item, $mailMatches)) {
            $data['mail'] = ['weight'=>$mailMatches[1]];
        }elseif(preg_match('/M\/(\d+)/', $item, $mailMatches)){
            $data['mail'] = ['weight'=>$mailMatches[1]];
        }elseif((preg_match('/M (\d+)/', $item, $mailMatches))){
            $data['mail'] = ['weight'=>$mailMatches[1]];
        }elseif((preg_match('/M(\d+)/', $item, $mailMatches))){
            $data['mail'] = ['weight'=>$mailMatches[1]];
        }


        if (preg_match('/O (\d+)/', $item, $eicMatches)) {
            $data['eic'] = $eicMatches[1];
        }

        if (preg_match('/T (\d+)/', $item, $transitMatches)) {
            $data['transit'] = $transitMatches[1];
        }

        if(preg_match('/([A-Z]+)\.(\d+)bags/', $line,$baggageMatches)){
            $data['destination'] = $baggageMatches[1];
            $data['baggage']=['pieces'=> $baggageMatches[2]];
        }

        if (preg_match('/([A-Z]{3})\.(\d+)bags/', $line, $matches)) {
            $data['destination'] = $matches[1];
        }

        if (preg_match('/^SI\s([A-Za-z]+)\./', $line, $matches)) {
            $data['destination'] = $matches[1];
        }

        if(preg_match('/SI\s([A-Z]+)\sB\/(\d+)\/(\d+)\.C\/(\d+)\/(\d+)/',$item,$matches)){

            $data['destination'] = $matches[1];
            $data['baggage'] = ['pieces' => $matches[2], 'weight' => $matches[3]];
            $data['cargo'] = ['pieces' => $matches[4], 'weight' => $matches[5]];
        }

        if(preg_match('/SI\s([A-Z]+)\sB\/(\d+)\.C\/(\d+)\.M\/(\d+)/',$item,$matches)){
            $data['destination'] = $matches[1];
            $data['baggage'] = ['weight' => $matches[2]];
            $data['cargo'] = ['weight' => $matches[3]];
            $data['mail'] = ['weight' => $matches[4]];
        }

        if(preg_match('/SI\s([A-Z]+)\sC\s(\d+)\sM\s(\d+)\sB\s(\d+)\/\s(\d+)\sO\s(\d+)\sT\s(\d+)/',$item,$matches)){
            $data['destination'] = $matches[1];
            $data['cargo'] = ['weight' => $matches[2]];
            $data['baggage'] = ['pieces' => $matches[4],'weight' => $matches[5]];
            $data['mail'] = ['weight' => $matches[6]];
            $data['transit'] = ['weight' => $matches[7]];
        }

        if(preg_match('/.(\d+)bags/', $item, $baggageMatches)){
            foreach($result as $sub){
                if($sub['destination']==$data['destination']){
                    $total_cargo            = $data['cargo']['weight'] ?? '0';
                    $total_baggage_weight   = $sub['total_dead_weight']- $total_cargo;
                    $data['baggage']        = [
                        'pieces' => $data['baggage']['pieces'] ?? 0,
                        'weight' => $total_baggage_weight
                    ];
                }
            }
        }
        return $data;
    }

    private function parseLoadingInfo($line){
        if (!preg_match('/^(\d+)\s+CGO\s+LDD\s+H\/(\d+)$/', $line, $matches)) {
            return null; // or return an appropriate default structure
        }
        return [
            'number_of_pieces' => $matches[1],
            'hold_number' => $matches[2]
        ];
    }

    private function parseNotoc($line){
        return [
            'notoc' => trim(explode(':', $line)[1])
        ];
    }

    private function pax_relation($pax) {
        $pax = strtolower($pax);
        $paxMap = [
            "c" => "pax_c",
            "y" => "pax_y",
            "w" => "pax_w",
            "f" => "pax_f",
            "s" => "pax_w",
            "m" => "pax_y",
            "j" => "pax_c"
        ];
        return $paxMap[$pax] ?? null;
    }
}
