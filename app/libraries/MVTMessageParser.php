<?php

namespace App\libraries;

use Carbon\Carbon;
use Illuminate\Support\Str;

class MVTMessageParser
{
    private string $message;

    public function __construct($message)
    {
        $this->message = trim($message);
    }

    public function parse(): array
    {
        $lines = explode("\n", $this->message);
        $data = [];
        foreach ($lines as $line) {
            $line = trim($line);

            if (preg_match('/^(MVT|MVA)$/', $line)) {
                $data['message_type'] = $line;
            } elseif (preg_match('/^(\w+\/\d+\.\w+\.\w+)$/', $line, $matches)) {
                $flightDetails = explode(".", $matches[1]);
                if(!empty($flightDetails) and isset($flightDetails[0]) and !empty($line)) {
                    if(Str::contains($flightDetails[0],'EI0352K')) {
                        $flightDetails[0]   = str_replace('EI0352K','EI0352',$flightDetails[0]);
                        $line               = str_replace('EI0352K','EI0352',$line);
                    }
                }
                $data['flight_identifier'] = $line;
                $data['flight_info'] = $flightDetails[0] ?? null;
                $data['flight_code'] = substr($data['flight_info'],0,3);
                $data['aircraft_registration'] = $flightDetails[1] ?? null;
                $data['destination'] = (isset($flightDetails[2]) and !empty($flightDetails[2])) ? trim($flightDetails[2]==='KIV' ? 'RMO' : $flightDetails[2]  ) : null;
                if (!empty($data['flight_info'])) {
                    $flight_day = explode('/', $data['flight_info'])[1] ?? null;
                    if ($flight_day) {
                        $flight_date    = checkDayValidity($flight_day);
                        if($flight_date) {
                            $currentUtcDate = Carbon::now('UTC');
                            if ($flight_date->gt($currentUtcDate)) {
                                $flight_date->subMonth();
                            }
                        }
                        $data['flight_date'] = ($flight_date) ? $flight_date->toDateString() : "";
                    }
                }
            } elseif (preg_match('/^AD(\d{4,6})\/(\d{4,6}) EA(\d{4,6}) (\w+)$/', $line, $matches)) {
                $data['actual_departure'] = substr($matches[1], -4);
                $data['actual_departure_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['actual_take_off_time'] = substr($matches[2], -4);
                $data['actual_take_off_time_day'] = strlen($matches[2]) == 6 ? substr($matches[2], 0, 2) : '';
                $data['estimated_arrival'] = substr($matches[3], -4);
                $data['estimated_arrival_day'] = strlen($matches[3]) == 6 ? substr($matches[3], 0, 2) : '';
                $data['final_destination'] = trim($matches[4]==='KIV' ? 'RMO' : $matches[4] );
            } elseif (preg_match('/^AD(\d{4,6})\/(\d{4,6}) EA (\d{4,6}) (\w+)$/', $line, $matches)) {
                $data['actual_departure'] = substr($matches[1], -4);
                $data['actual_departure_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['actual_take_off_time'] = substr($matches[2], -4);
                $data['actual_take_off_time_day'] = strlen($matches[2]) == 6 ? substr($matches[2], 0, 2) : '';
                $data['estimated_arrival'] = substr($matches[3], -4);
                $data['estimated_arrival_day'] = strlen($matches[3]) == 6 ? substr($matches[3], 0, 2) : '';
                $data['final_destination'] = trim($matches[4]==='KIV' ? 'RMO' : $matches[4] );
            } elseif (preg_match('/^AD(\d{4,6}) RR(\d{4,6})/', $line, $matches)) {
                $data['actual_departure']           = substr($matches[1], -4);
                $data['actual_departure_day']       = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['return_to_ramp']             = substr($matches[2], -4);
                $data['return_to_ramp_day']         = strlen($matches[2]) == 6 ? substr($matches[3], 0, 2) : '';
            } elseif (preg_match('/^FR(\d{4,6})\/(\d{4,6})/', $line, $matches)) {
                $data['forced_return']              = substr($matches[1], -4);
                $data['forced_return_day']          = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['forced_onblock']             = substr($matches[2], -4);
                $data['forced_onblock_day']         = strlen($matches[2]) == 6 ? substr($matches[3], 0, 2) : '';
            } elseif (preg_match('/^FR(\d{4,6})/', $line, $matches)) {
                $data['forced_return']              = substr($matches[1], -4);
                $data['forced_return_day']          = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
            } elseif (preg_match('/^AD(\d{4,6})(?: EO(\d{4,6}))? EA(\d{4,6}) (\w+)$/', $line, $matches)) {
                $data['actual_departure'] = substr($matches[1], -4);
                $data['actual_departure_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['estimated_take_off_time'] = substr($matches[2], -4);
                $data['estimated_take_off_time_day'] = strlen($matches[2]) == 6 ? substr($matches[2], 0, 2) : '';
                $data['estimated_arrival'] = substr($matches[3], -4);
                $data['estimated_arrival_day'] = strlen($matches[3]) == 6 ? substr($matches[3], 0, 2) : '';
                $data['final_destination'] = trim($matches[4]==='KIV' ? 'RMO' : $matches[4] );
            } elseif (preg_match('/^AD(\d{4,6})\/(\d{4,6})$/', $line, $matches)) {
                $data['actual_departure'] = substr($matches[1], -4);
                $data['actual_departure_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                $data['actual_take_off_time'] = substr($matches[2], -4);
                $data['actual_take_off_time_day'] = strlen($matches[2]) == 6 ? substr($matches[2], 0, 2) : '';
            } elseif (preg_match('/^ED(\d{4,6})$/', $line, $matches)) {
                $data['estimated_departure'] = substr($matches[1], -4);
                $data['estimated_departure_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
            } elseif (preg_match('/^AA(\d{4,6})(?:\/(\d{4,6}))?/', $line, $matches)) {
                $data['arrival_touchdown'] = substr($matches[1], -4);
                $data['arrival_touchdown_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                if(isset($matches[2]) and !empty($matches[2])){
                    $data['arrival_onblock'] = substr($matches[2], -4);
                    $data['arrival_onblock_day'] = strlen($matches[2]) == 6 ? substr($matches[2], 0, 2) : '';
                }
                if (isset($data['destination']) and !empty($data['destination'])) {
                    $data['final_destination'] = trim($data['destination']);
                    unset($data['destination']);
                }
            } elseif (preg_match('/^AA(\d{4}) EB(\d{4})$/', $line, $matches)) {
                $data['arrival_touchdown'] = $matches[1] ?? '';
                $data['estimated_onblock'] = $matches[2] ?? '';
                if (isset($data['destination']) and !empty($data['destination'])) {
                    $data['final_destination'] = trim($data['destination']);
                    unset($data['destination']);
                }
            } elseif (preg_match('/^EA(\d{4,6})$/', $line, $matches)) {
                $data['estimated_arrival'] = substr($matches[1], -4);
                $data['estimated_arrival_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
                if (isset($data['destination']) and !empty($data['destination'])) {
                    $data['final_destination'] = trim($data['destination']);
                    unset($data['destination']);
                }
            } elseif (preg_match('/^EB(\d{4,6})$/', $line, $matches)) {
                $data['estimated_onblock'] = substr($matches[1], -4);
                $data['estimated_onblock_day'] = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
            } elseif (preg_match('/^DL(\d+[A-Z]?\d*)\/(\d+[A-Z]?\d*)\/(\d{4})\/(\d{4})$/', $line, $matches)) {
                $data['flight_delay'][] = [
                    'delay_type' => 'DL',
                    'delay_code' => $matches[1],
                    'delay_time' => $matches[3]
                ];
                $data['flight_delay'][] = [
                    'delay_type' => 'DL',
                    'delay_code' => $matches[2],
                    'delay_time' => $matches[4]
                ];
            } elseif (preg_match('/^DL(\d+[A-Z]?\d*)\/(.+)$/', $line, $matches)) {
                $data['flight_delay'][] = [
                    'delay_type' => 'DL',
                    'delay_code' => $matches[1],
                    'delay_time' => $matches[2]
                ];
            } elseif (preg_match('/^PX(\d+)$/', $line, $matches)) {
                $data['number_of_passengers'] = (int)$matches[1];
            } elseif (preg_match('/^SI INF\/(\w+) B\/(\d+) FIREARM\/(\d+)$/', $line, $matches)) {
                $data['infants'] = ($matches[1] !== 'NIL') ? (int)$matches[1] : null;
                $data['baggage_count'] = (int)$matches[2];
                $data['firearms'] = (int)$matches[3];
            } elseif (preg_match('/^SI INF\/(\w+) B\/(\d+)/', $line, $matches)) {
                $data['infants'] = ($matches[1] !== 'NIL') ? (int)$matches[1] : null;
                $data['baggage_count'] = (int)$matches[2];
            } elseif (preg_match('/^INF\/(\w+) B\/(\d+)/', $line, $matches)) {
                $data['infants'] = ($matches[1] !== 'NIL') ? (int)$matches[1] : null;
                $data['baggage_count'] = (int)$matches[2];
            } elseif (preg_match('/^PSM WCHR\/(\d+) WCHS\/(\d+) WCHC\/(\d+) WEAP\/(\d+)$/', $line, $matches)) {
                $data['wheelchair_ramp_required'] = (int)$matches[1];
                $data['wheelchair_stairs_required'] = (int)$matches[2];
                $data['wheelchair_cabin_required'] = (int)$matches[3];
                $data['weapons'] = (int)$matches[4];
            } elseif (preg_match('/^(BLND|DPNA|WCMP|WCBD|WCBW|WCLB|DEAF|PETC|NUT)\/(\d+)$/', $line, $matches)) {
                $data[strtolower($matches[1])] = (int)$matches[2];
            } elseif (preg_match('/^MAXIMUM (\d+)$/', $line, $matches)) {
                $data['maximum_passengers'] = (int)$matches[1];
            } elseif (preg_match('/^(\d+)\+(\d+)$/', $line, $matches)) {
                $data['exceeds_maximum'] = [
                    'base' => (int)$matches[1],
                    'excess' => (int)$matches[2]
                ];
            } elseif (preg_match('/^EXP\/(\d+)\/(\w+)$/', $line, $matches)) {
                $data['exp'] = [
                    'value' => (int)$matches[1],
                    'type' => $matches[2]
                ];
            } elseif (preg_match('/^DL(\d+) (.+) AFTER DCS (\d+)$/', $line, $matches)) {
                $data['additional_delay_code'] = $matches[1];
                $data['additional_delay_reason'] = $matches[2];
                $data['additional_delay_dcs_time'] = $matches[3];
            } elseif (preg_match('/^DL([A-Za-z]{2,3})\/(\d{4})?$/', $line, $matches)) {
                $data['alpha_delay_code'] = $matches[1];
                $data['alpha_delay_time'] = $matches[2] ?? "";
            } elseif (preg_match('/^DL([A-Za-z]{2,3})\/(\w{2})\/(\d{4})\/(\d{4})$/', $line, $matches)) {
                $data['alpha_delay_code1']   = $matches[1];
                $data['alpha_delay_code2'] = $matches[2];
                $data['alpha_delay_time1']  = $matches[3];
                $data['alpha_delay_time2']  = $matches[4];
            } elseif (preg_match('/^EDL(\d+)\/(\d{4})$/', $line, $matches)) {
                $data['flight_delay'][] = [
                    'delay_type' => 'EDL',
                    'delay_code' => $matches[1],
                    'delay_time' => $matches[2]
                ];
            } elseif (preg_match('/^DLA(\d+)(\w)\/(\d+\w)\/\/$/', $line, $matches)) {
                $data['dla_code'] = $matches[1];
                $data['dla_type_1'] = $matches[2];
                $data['dla_type_2'] = $matches[3];
            } elseif (preg_match('/^PX(\d+)$/', $line, $matches)) {
                $data['number_of_passengers'] = (int)$matches[1];
            } elseif (preg_match('/^SI LIAC (\d{4})\/(\d+\w) (\d{4})\/(\d+\w) (.+)$/', $line, $matches)) {
                $data['liac_time_1'] = $matches[1];
                $data['liac_code_1'] = $matches[2];
                $data['liac_time_2'] = $matches[3];
                $data['liac_code_2'] = $matches[4];
                $data['liac_reason'] = $matches[5];
            } elseif (preg_match('/(?:SI\s+)?CTOT\s*(\d{4})Z(?:.*?TSAT\s*(\d{4})Z)?/', $line, $matches)) {
                $data['CTOT'] = $matches[1] ?? null;
                $data['TSAT'] = $matches[2] ?? null;
            } elseif (preg_match('/^AD(\d{4,6})/', $line, $matches)) {
                $data['actual_departure']           = substr($matches[1], -4);
                $data['actual_departure_day']       = strlen($matches[1]) == 6 ? substr($matches[1], 0, 2) : '';
            } elseif (preg_match('/^(AI\d{4,6}\/\d{2})/', $line, $matches)) {
                $data['flight_info'] = $matches[1] ?? null;
                $data['msg_for'] = "AI";
                
                if (!empty($data['flight_info'])) {
                    $flight_day = explode('/', $data['flight_info'])[1] ?? null;
                    if ($flight_day) {
                        $flight_date    = checkDayValidity($flight_day);
                        if($flight_date) {
                            $currentUtcDate = Carbon::now('UTC');
                            if ($flight_date->gt($currentUtcDate)) {
                                $flight_date->subMonth();
                            }
                        }
                        $data['flight_date'] = ($flight_date) ? $flight_date->toDateString() : "";
                    }
                }
            }

        }
        return $data;
    }
}
