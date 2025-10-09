<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class FlightCommModalResource extends JsonResource
{
    /**
     *
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $scheduledDepartureTime = Carbon::parse($this->scheduled_departure_time) ??  '';
        $scheduledArrivalTime = Carbon::parse($this->scheduled_arrival_time) ??  '';

        $capacityString         = ($this->capacity_c ? $this->capacity_c . ' ' : '')
                                    . ($this->capacity_j ? $this->capacity_j . ' ' : '')
                                    . ($this->capacity_w ? $this->capacity_w . ' ' : '')
                                    . ($this->capacity_s ? $this->capacity_s . ' ' : '')
                                    . ($this->capacity_y ? $this->capacity_y . ' ' : '')
                                    . ($this->capacity_m ? $this->capacity_m . ' ' : '')
                                    . ($this->capacity_f ? $this->capacity_f . ' ' : '');


        $flight_no_with_icao = "";
        if( $this->flight?->flight_info ) {
            $flight_info_parts = explode(' ', $this->flight?->flight_info, 2);
            if(count($flight_info_parts) > 1 and !empty($this->airline?->icao)) {
                $flight_no_with_icao = $this->airline?->icao . $flight_info_parts[1];
            } else {
                $flight_no_with_icao =  $this->flight?->flight_info;
            }
        }

        // $total_pax = ($this->pax_adults_actual + $this->pax_m_actual + $this->pax_f_actual + $this->pax_ch_actual ) ?? 0;

        $baggage = is_numeric($this->baggage)?$this->baggage:0;
        $cargo = is_numeric($this->cargo)?$this->cargo:0;
        $mail = is_numeric($this->mail)?$this->mail:0;
        $total_bcem = ($baggage + $cargo + $mail);

        $aircraft_aircraft_gate = $this->aircraft?->name;

        if(!empty($this->aircraftType?->icao)) {
            $aircraft_aircraft_gate .= "({$this->aircraftType?->icao})";
        }

        if(!empty($capacityString)) {
            $aircraft_aircraft_gate .= " | {$capacityString}";
        }

        //Flight Comms
            $flight_comms_second_row = "";
            $flight_comm_aircraft = "";
            $flight_comm_actual_pax = "";
            $flight_com_capacity = "";

            if(!empty($this->aircraftType?->icao)) {
                $flight_comms_second_row .= "{$this->aircraftType?->icao}";
                $flight_comm_aircraft =  "{$this->aircraftType?->icao}";
            }

            $flight_comms_second_row .= ' | '.$this->aircraft?->name;
            $flight_comm_aircraft    .= ' | '.$this->aircraft?->name;

            if(!empty($capacityString)) {
                $flight_comms_second_row .= " | <span class='badge lightBlueBtn' style='font-size:12px!important'>CFG</span> {$capacityString}";
                $flight_com_capacity     .= " | <span class='badge lightBlueBtn' style='font-size:12px!important'>CFG</span> {$capacityString}";
            }

            //Booked Pax Begin
                $booked_pax_string  =   "";
                if (!empty($this->capacity_f) && $this->capacity_f != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_a_booked'])
                                ? $item['pax_a_booked']
                                : 0;
                        }
                    }

                    if (!empty($this->pax_a_booked) && $this->pax_a_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_a_booked) ? $this->pax_a_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'F'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_j) && $this->capacity_j != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_c_booked'])
                                ? $item['pax_c_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_c_booked) && $this->pax_c_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_c_booked) ? $this->pax_c_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'J'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_c) && $this->capacity_c != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_c_booked'])
                                ? $item['pax_c_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_c_booked) && $this->pax_c_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_c_booked) ? $this->pax_c_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'C'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_s) && $this->capacity_s != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_w_booked'])
                                ? $item['pax_w_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_w_booked) && $this->pax_w_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_w_booked) ? $this->pax_w_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'S'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_w) && $this->capacity_w != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_w_booked'])
                                ? $item['pax_w_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_w_booked) && $this->pax_w_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_w_booked) ? $this->pax_w_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'W'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_m) && $this->capacity_m != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_y_booked'])
                                ? $item['pax_y_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'M'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->capacity_y) && $this->capacity_y != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_y_booked'])
                                ? $item['pax_y_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'Y'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->flag_mvt_ldm) && $this->flag_mvt_ldm != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_y_booked'])
                                ? $item['pax_y_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_y_booked) && $this->pax_y_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_y_booked) ? $this->pax_y_booked : 0;
                    }

                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= 'Y'.$booked_pax_total.' ';
                    }
                }

                if (!empty($this->pax_inf_booked) && $this->pax_inf_booked != '-') {
                    $booked_pax_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $booked_pax_total += is_numeric($item['pax_inf_booked'])
                                ? $item['pax_inf_booked']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_inf_booked) && $this->pax_inf_booked != '-' ) {
                        $booked_pax_total += is_numeric($this->pax_inf_booked)
                                        ? $this->pax_inf_booked
                                        : 0;;
                    }
                    if ($booked_pax_total > 0) {
                        $booked_pax_string .= '+'.$booked_pax_total.' INF'.' ';
                    }
                }

                if (!empty($booked_pax_string)) {
                    $flight_comms_second_row .= " | <span class='badge lightBlueBtn' style='font-size:12px!important'>BKD</span> {$booked_pax_string}";
                }
            //Booked Pax Begin

            //Actual Pax Begin
                $actual_pax_string  =   "";

                if (!empty($this->capacity_f) && $this->capacity_f != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_a_actual'])
                                ? $item['pax_a_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_a_actual) && $this->pax_a_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_a_actual)
                                        ? $this->pax_a_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'F'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_j) && $this->capacity_j != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_c_actual'])
                                ? $item['pax_c_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_c_actual) && $this->pax_c_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_c_actual)
                                        ? $this->pax_c_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'J'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_c) && $this->capacity_c != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_c_actual'])
                                ? $item['pax_c_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_c_actual) && $this->pax_c_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_c_actual)
                                        ? $this->pax_c_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'C'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_s) && $this->capacity_s != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_w_actual'])
                                ? $item['pax_w_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_w_actual) && $this->pax_w_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_w_actual)
                                        ? $this->pax_w_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'S'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_w) && $this->capacity_w != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_w_actual'])
                                ? $item['pax_w_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_w_actual) && $this->pax_w_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_w_actual)
                                        ? $this->pax_w_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'W'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_m) && $this->capacity_m != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_y_actual'])
                                ? $item['pax_y_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_y_actual) && $this->pax_y_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_y_actual)
                                        ? $this->pax_y_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'M'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->capacity_y) && $this->capacity_y != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_y_actual'])
                                ? $item['pax_y_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_y_actual) && $this->pax_y_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_y_actual)
                                        ? $this->pax_y_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'Y'.$pax_actual_total.' ';
                    }
                }
                if (!empty($this->airline?->flag_mvt_ldm) && $this->airline?->flag_mvt_ldm != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_mvt_total'])
                                ? $item['pax_mvt_total']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_mvt_total) && $this->pax_mvt_total != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_mvt_total)
                                        ? $this->pax_mvt_total
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= 'Y'.$pax_actual_total.' ';
                    }
                }

                if (!empty($this->pax_inf_actual) && $this->pax_inf_actual != '-') {
                    $pax_actual_total = 0;
                    if (isset($this->sector_ldm) && count($this->sector_ldm) > 0) {
                        foreach ($this->sector_ldm as $item) {
                            $pax_actual_total += is_numeric($item['pax_inf_actual'])
                                ? $item['pax_inf_actual']
                                : 0;
                        }
                    }
                    if (!empty($this->pax_inf_actual) && $this->pax_inf_actual != '-' ) {
                        $pax_actual_total += is_numeric($this->pax_inf_actual)
                                        ? $this->pax_inf_actual
                                        : 0;
                    }
                    if ($pax_actual_total > 0) {
                        $actual_pax_string .= '+'.$pax_actual_total.' INF'.' ';
                    }
                }

                if (!empty($actual_pax_string)) {
                    $flight_comm_actual_pax .= " | <span class='badge lightBlueBtn' style='font-size:12px!important'>ACT</span> {$actual_pax_string}";
                    $flight_comms_second_row .= " | <span class='badge lightBlueBtn' style='font-size:12px!important'>ACT</span> {$actual_pax_string}";
                }
            //Actual Pax End
        //Flight Comms

        return [
            'id' => $this->id,
            'aircraft_type_id'  =>  $this->aircraft_type_id??'',
            'flight_id' => $this->flight_id,
            'aircraft_id' => $this->aircraft_id,
            'airline_id' => $this->airline_id,
            'flight_datetime' => $this->flight_datetime,
            'departure_airport_id' => $this->departure_airport_id,
            'arrival_airport_id' => $this->arrival_airport_id,
            'scheduled_departure_time' => $scheduledDepartureTime->format('H:i') ?? '',
            'scheduled_departure_date' => $scheduledDepartureTime->format('d M y'),
            'scheduled_arrival_time' => $scheduledArrivalTime->format('H:i'),
            'scheduled_arrival_date' => $scheduledArrivalTime->format('d M y'),
            'aircraft_aircraft_gate' => $aircraft_aircraft_gate,
            'flight_comms_second_row'   =>  $flight_comms_second_row,
            'flight_comms_actual_pax' =>  $flight_comm_actual_pax,
            'flight_comm_aircraft'    =>  $flight_comm_aircraft,
            'flight_com_capacity'     =>  $flight_com_capacity,
            'airline' => [
                'id' => $this->airline?->id,
                'name' => $this->airline?->name,
                'iata' => $this->airline?->iata,
                'icao' => $this->airline?->icao,
                'callsign' => $this->airline?->callsign,
                'flag_mvt_ldm' => $this->airline?->flag_mvt_ldm
            ],
            'aircraft' => [
                'id' => $this->aircraft?->id,
                'name' => $this->aircraft?->name,
                'config_a' => $this->aircraft?->config_a,
                'config_c' => $this->aircraft?->config_c,
                'config_w' => $this->aircraft?->config_w,
                'config_y' => $this->aircraft?->config_y,
                'aircraftType' => [
                    'id' => $this->aircraft?->aircraftType?->id,
                    'icao' => $this->aircraft?->aircraftType?->icao,
                    'iata' => $this->aircraft?->aircraftType?->iata_name,
                    'airline_id' => $this->aircraft?->aircraftType?->airline_id
                ],
            ],
            'aircraftType' => [
                'id' => $this->aircraftType?->id,
                'icao' => $this->aircraftType?->icao,
                'iata' => $this->aircraftType?->iata_name,
                'airline_id' => $this->aircraftType?->airline_id
            ],
            'departure_airport' => [
                'id' => $this->departureAirport?->id,
                'country_id' => $this->departureAirport?->country_id,
                'name' => $this->departureAirport?->name,
                'city' => $this->departureAirport?->city,
                'icao_code' => $this->departureAirport?->icao_code,
                'iata_code' => $this->departureAirport?->iata_code,
                'country' => [
                    'id' => $this->departureAirport?->country?->id,
                    'name' => $this->departureAirport?->country?->name,
                ],
            ],
            'arrival_airport' => [
                'id' => $this->arrivalAirport?->id,
                'country_id' => $this->arrivalAirport?->country_id,
                'name' => $this->arrivalAirport?->name,
                'city' => $this->arrivalAirport?->city,
                'icao_code' => $this->arrivalAirport?->icao_code,
                'iata_code' => $this->arrivalAirport?->iata_code,
                'country' => [
                    'id' => $this->arrivalAirport?->country?->id,
                    'name' => $this->arrivalAirport?->country?->name,
                ],
            ],

            'flight' => [
                'aircraft_type_id'      => $this->aircraft_type_id ?? null,
                'flight_number_id'      => $this->flight_number_id,
                'master_id'             =>  $this->master_id,
                'sector_ldm'            => $this->sector_ldm ,
                'call_sign'         =>  $this->call_sign??'',
                'gate'              =>   $this->gate ?? '',
                'stand'              =>   $this->stand ?? '',
                'baggage_belt'              =>   $this->baggage_belt ?? '',
                'id'                => $this->id,
                'flight_info'       => $this->flight_info,
                'flight_no_icao'    => $flight_no_with_icao,
                'flight_day'        => $this->flight?->flight_day,
                'std'               => formatTimestamps($this->std),
                'ptd'               => formatTimestamps($this->ptd),
                'etd'               => formatTimestamps($this->etd),
                'atd'               => formatTimestamps($this->atd),
                'etot'              => formatTimestamps($this->etot),
                'sta'               => formatTimestamps($this->sta),
                'pta'               => formatTimestamps($this->pta),
                'eta'               => formatTimestamps($this->eta),
                'ata'               => formatTimestamps($this->ata),
                'abn'               => formatTimestamps($this->abn),
                'tdn'               => formatTimestamps($this->tdn),
                'tsat'              => $this->tsat ? Carbon::parse($this->tsat)->format('H:i') : '',
                'tobt'              => $this->tobt ? Carbon::parse($this->tobt)->format('H:i') : '',
                'ctot'              => $this->ctot ? Carbon::parse($this->ctot)->format('H:i') : '',                'pax_mvt_total'     => $this->pax_mvt_total ?? '-',
                'pax_mvt_inf'       => $this->pax_mvt_inf ?? '-',
                'pax_total'         => ($this->pax_mvt_total + $this->pax_mvt_inf ?? '-'),

                'pax_adults_actual' => $this->pax_adults_actual ?? '',
                'pax_m_actual'      => $this->pax_m_actual ?? '',
                'pax_ch_actual'     => $this->pax_ch_actual ?? '',

                'pax_f_actual'      => $this->pax_f_actual ?? '',
                'pax_w_actual'      => $this->pax_w_actual ?? '',
                'pax_c_actual'      => $this->pax_c_actual ?? '',
                'pax_y_actual'      => $this->pax_y_actual ?? '',
                'pax_inf_actual'    => $this->pax_inf_actual ?? '',
                'pax_jmp_actual'    =>  $this->pax_jmp_actual??'',

                'pax_a_booked'      => $this->pax_a_booked ?? '',
                'pax_f_booked'      => $this->pax_f_booked ?? '',
                'pax_c_booked'      => $this->pax_c_booked ?? '',
                'pax_w_booked'      => $this->pax_w_booked ?? '',
                'pax_y_booked'      => $this->pax_y_booked ?? '',
                'pax_inf_booked'    => $this->pax_inf_booked ?? '',

                'cmp_total_wt'      => $this->cmp_total_wt ?? '',
                'cmp_1_wt'          => $this->cmp_1_wt ?? '',
                'cmp_2_wt'          => $this->cmp_2_wt ?? '-',
                'cmp_3_wt'          => $this->cmp_3_wt ?? '-',
                'cmp_4_wt'          => $this->cmp_4_wt ?? '-',
                'cmp_5_wt'          => $this->cmp_5_wt ?? '-',
                'crew'              => $this->crew ?? '',
                'baggage'           => $this->baggage ?? '',
                'baggage_pcs'       => $this->baggage_pcs ?? '',
                'transit'               => $this->transit ?? '',
                'transit_pcs'               => $this->transit_pcs ?? '',
                'cargo'             => $this->cargo ?? '',
                'cargo_pcs'         => $this->cargo_pcs ?? '',
                'mail'              => $this->mail ?? '',
                'mail_pcs'          => $this->mail_pcs ?? '',
                'eic'                   => $this->eic ?? '',
                'eic_pcs'                   => $this->eic_pcs ?? '',
                'total_bcem'        => $total_bcem ?? '-',
                'fuel'              => '-',
                'capacity_f'            => str_replace('F','', $this->capacity_f) ?? '-',
                'capacity_c'            => str_replace('C','', $this->capacity_c) ?? '-',
                'capacity_j'            => str_replace('J','', $this->capacity_j) ?? '-',
                'capacity_w'            => str_replace('W','', $this->capacity_w) ?? '-',
                'capacity_y'            => str_replace('Y','', $this->capacity_y) ?? '-',
                'capacity_s'            => str_replace('S','', $this->capacity_s) ?? '-',
                'capacity_m'            => str_replace('M','', $this->capacity_m) ?? '-',

                'gate_staff'           =>   $this->gate_staff ?? '',
                'pos'                   =>   $this->pos ?? '',
                'ckin_desk_no'          =>   $this->ckin_desk_no ?? '',
                'ckin_secured'          =>   $this->ckin_secured ?? '',
                'ckin_desk_used'        =>   $this->ckin_desk_used ?? '',
                'secured_gate'          =>   $this->secured_gate ?? '',
                'ckin_opened'           =>   formatTimestamps($this->ckin_opened),
                'ckin_closed'           =>   formatTimestamps($this->ckin_closed),
                'bdg_gate_opened'       =>   formatTimestamps($this->bdg_gate_opened),
                'bdg_gate_started'      =>   formatTimestamps($this->bdg_gate_started),
                'bdg_gate_completed'    =>   formatTimestamps($this->bdg_gate_completed),
                'ckin_staff'            =>   $this->ckin_staff ?? '',
                'spvr'                  =>   $this->spvr ?? '',
                'spvr_remarks'          =>   $this->spvr_remarks ?? '',
                'flight_other'          =>   $this->flight_other ?? '',
                'flight_ramp'           =>   $this->flight_ramp ?? '',
                'flight_docs_check'     =>   $this->flight_docs_check ?? '',
                'flight_schedule_info'  =>   $this->flight_schedule_info ?? '',
                'flight_booking_status' =>   $this->flight_booking_status ?? '',
                'flight_special'        =>   $this->flight_special ?? '',
                'pax_a_actual'          =>   $this->pax_a_actual ?? '',
                'lofo'                      =>   $this->arr->lofo ?? '',
                'lofo_remarks'          =>   $this->arr->lofo_remarks ?? '',
                'start_time'          =>   $this->arr->end_time  ?? '',
                'end_time'          =>   $this->arr->end_time ?? '',
                'mhb_ahl'          =>   $this->arr->mhb_ahl ?? '',
                'ohd'          =>   $this->arr->ohd ?? '',
                'dpr'          =>   $this->arr->dpr ?? '',

                'trcs'   =>[
                    'name' =>  $this->trcs->name ?? '',
                    'remarks' =>  $this->trcs->remarks ?? '',
                    'crew' =>  $this->trcs->crew ?? '',
                    'pantry' =>  $this->trcs->pantry ?? '',
                    'uplifted' =>  $this->trcs->uplifted ?? '',
                    'captain' =>  $this->trcs->captain ?? '',
                    'dow' =>  $this->trcs->dow ?? '',
                    'doi_trc' =>  $this->trcs->doi_trc ?? '',
                    'mtow' =>  $this->trcs->mtow ?? '',
                    'rtow' =>  $this->trcs->rtow ?? '',
                    'taxi' =>  $this->trcs->taxi ?? '',
                    'block' =>  $this->trcs->block ?? '',
                    'altn' =>  $this->trcs->altn ?? '',
                    'take_off' =>  $this->trcs->take_off ?? '',
                    'trip' =>  $this->trcs->trip ?? '',
                    'eet' =>  $this->trcs->eet ?? '',
                    'dest' =>  $this->trcs->dest ?? '',
                    'pos_2' =>  $this->trcs->pos_2 ?? '',
                    'lr' =>  $this->trcs->lr ?? '',
                    'content' =>  $this->trcs->content ?? '',
                    'uld_id' =>  $this->trcs->uld_id ?? '',
                    'owner' =>  $this->trcs->owner ?? '',
                    'pcs' =>  $this->trcs->pcs ?? '',
                    'wt' =>  $this->trcs->wt ?? '',
                    'vr' =>  $this->trcs->vr ?? '',
                    'noctoc' =>  $this->trcs->noctoc ?? '',
                    'details' =>  $this->trcs->details ?? '',
                    'gate_trc' =>  $this->trcs->gate_trc ?? '',
                    'pos_trc' =>  $this->trcs->pos_trc ?? ''
                ],
                'zone_seating'=> [
                    'oa' =>  $this->zone_seating->oa ?? '',
                    'ob' =>  $this->zone_seating->ob ?? '',
                    'oc' =>  $this->zone_seating->oc ?? '',
                    'od' =>  $this->zone_seating->od ?? '',
                    'oe' =>  $this->zone_seating->oe ?? '',
                ],
                'catering'=> [
                    'catering_f' =>  $this->catering->catering_f ?? '',
                    'catering_c' =>  $this->catering->catering_c ?? '',
                    'catering_w' =>  $this->catering->catering_w ?? '',
                    'catering_y' =>  $this->catering->catering_y ?? '',
                    'catering_inf' =>  $this->catering->catering_inf ?? '',
                    'std_meal_f' =>  $this->catering->std_meal_f ?? '',
                    'std_meal_c' =>  $this->catering->std_meal_c ?? '',
                    'std_meal_w' =>  $this->catering->std_meal_w ?? '',
                    'std_meal_y' =>  $this->catering->std_meal_y ?? '',
                    'std_meal_inf' =>  $this->catering->std_meal_inf ?? '',
                    'spcl_meal_f' =>  $this->catering->spcl_meal_f ?? '',
                    'spcl_meal_c' =>  $this->catering->spcl_meal_c ?? '',
                    'spcl_meal_w' =>  $this->catering->spcl_meal_w ?? '',
                    'spcl_meal_y' =>  $this->catering->spcl_meal_y ?? '',
                    'spcl_meal_inf' =>  $this->catering->spcl_meal_inf ?? '',

                ]
            ],
        ];
    }
}
