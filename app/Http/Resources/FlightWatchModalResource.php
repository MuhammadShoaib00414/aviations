<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class FlightWatchModalResource extends JsonResource
{
    /**
     *
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $aircraft_aircraft_gate     = "";
        $capacityString             = "";
        $scheduledDepartureTime     = Carbon::parse($this->scheduled_departure_time) ??  '';
        $scheduledArrivalTime       = Carbon::parse($this->scheduled_arrival_time) ??  '';
        $capacityString             = ($this->capacity_c ? $this->capacity_c . ' ' : '')
                                    . ($this->capacity_j ? $this->capacity_j . ' ' : '')
                                    . ($this->capacity_w ? $this->capacity_w . ' ' : '')
                                    . ($this->capacity_s ? $this->capacity_s . ' ' : '')
                                    . ($this->capacity_r ? $this->capacity_r . ' ' : '')
                                    . ($this->capacity_y ? $this->capacity_y . ' ' : '')
                                    . ($this->capacity_m ? $this->capacity_m . ' ' : '')
                                    . ($this->capacity_f ? $this->capacity_f . ' ' : '');

        $flight_no_with_icao = "";
        if( $this->flight_info ) {
            $flight_info_parts = explode(' ', $this->flight_info, 2);
            if(count($flight_info_parts) > 1 and !empty($this->airline?->icao)) {
                $flight_no_with_icao = $this->airline?->icao . $flight_info_parts[1];
            } else {
                $flight_no_with_icao =  $this->flight_info;
            }
        }

        // $total_pax = ($this->pax_adults_actual + $this->pax_m_actual + $this->pax_f_actual + $this->pax_ch_actual ) ?? 0;
        // $total_bcem = ($this->baggage + $this->cargo + $this->mail);

        // if(!empty($this->call_sign)) {
        //     $aircraft_aircraft_gate .= $this->call_sign.' | ';
        // }

        if(!empty($this->aircraft?->name)) {
            $aircraft_aircraft_gate .= $this->aircraft?->name;
        }
        if(!empty($this->aircraftType?->icao)) {
            $aircraft_aircraft_gate .= " ({$this->aircraftType?->icao})";
        }
        if(!empty($capacityString)) {
            $aircraft_aircraft_gate .= " | {$capacityString}";
        } else {
            $aircraft_config = "";
            if(!empty($this->aircraft)) {
                
                $cabins = optional($this->airline->setting)->cabins ?? collect();
                if ($this->aircraft?->config_a) {
                    $firstCabins = $cabins->where('cabin_type', 'First class');

                    if ($this->aircraft?->config_a === null || $firstCabins->isEmpty()) {
                        $aircraft_config .= '';
                    }

                    $symbols = $firstCabins->pluck('symbol')->implode('/');
                    $aircraft_config .= $symbols . ' ' . $this->aircraft?->config_a.' ';
                }

                if ($this->aircraft?->config_c) {
                    $businessCabins = $cabins->where('cabin_type', 'Business class');

                    if ($this->aircraft?->config_c === null || $businessCabins->isEmpty()) {
                        $aircraft_config .= '';
                    }
                    $symbols = $businessCabins->pluck('symbol')->implode('/');

                    $aircraft_config .= $symbols . ' ' . $this->aircraft?->config_c.' ';
                }

                if ($this->aircraft?->config_w) {
                    $premiumCabins = $cabins->where('cabin_type', 'Premium economy');

                    if ($this->aircraft?->config_w === null || $premiumCabins->isEmpty()) {
                        $aircraft_config .= '';
                    }

                    $symbols = $premiumCabins->pluck('symbol')->implode('/');
                    $aircraft_config .= $symbols . ' ' . $this->aircraft?->config_w.' ';
                }

                if ($this->aircraft?->config_y) {
                    $economyCabins = $cabins->where('cabin_type', 'Economy class');
                    if ($this->aircraft?->config_y === null || $economyCabins->isEmpty()) {
                        $aircraft_config .= '';
                    }
                    
                    $symbols = $economyCabins->pluck('symbol')->implode('/');
                    $aircraft_config .= $symbols . ' ' . $this->aircraft?->config_y.' ';
                }

            } else {
                if ($this->aircraftType?->config_a) {
                    $aircraft_config .= 'A'.$this->aircraftType?->config_a.' ';
                }
                if ($this->aircraftType?->config_c) {
                    $aircraft_config .= 'C'.$this->aircraftType?->config_c.' ';
                }
                if ($this->aircraftType?->config_w) {
                    $aircraft_config .= 'W'.$this->aircraftType?->config_w.' ';
                }
                if ($this->aircraftType?->config_y) {
                    $aircraft_config .= 'Y'.$this->aircraftType?->config_y.' ';
                }
            }
            
            if (!empty($aircraft_config)) {
                $aircraft_aircraft_gate .= " | {$aircraft_config}";
            }
        }

//        $std_offset     =   !empty($this->std_offset)?"UTC ".$this->std_offset:"";
//        $sta_offset     =   !empty($this->sta_offset)?"UTC ".$this->sta_offset:"";
//        if (empty($this->std_offset) && !empty($this->departureAirport)) {
//            $std_offset     =   "UTC ".$this->departureAirport->timezone;
//        }
//        if (empty($sta_offset) && !empty($this->arrivalAirport)) {
//            $sta_offset     =   "UTC ".$this->arrivalAirport->timezone;
//        }
        $std_offset = null;
        $sta_offset = null;

        if (!empty($this->std_offset)) {
            $std_offset = "UTC " . ($this->std_offset >= 0 ? '+' . $this->std_offset : $this->std_offset);
        }

        if (!empty($this->sta_offset)) {
            $sta_offset = "UTC " . ($this->sta_offset >= 0 ? '+' . $this->sta_offset : $this->sta_offset);
        }

        if (empty($this->std_offset) && !empty($this->departureAirport)) {
            $std_offset = "UTC " . ($this->departureAirport->timezone >= 0 ? '+' . $this->departureAirport->timezone : $this->departureAirport->timezone);
        }

        if (empty($this->sta_offset) && !empty($this->arrivalAirport)) {
            $sta_offset = "UTC " . ($this->arrivalAirport->timezone >= 0 ? '+' . $this->arrivalAirport->timezone : $this->arrivalAirport->timezone);
        }

        return [
            'id' => $this->id,
            'flight_id' => $this->flight_id,
            'aircraft_id' => $this->aircraft_id,
            'airline_id' => $this->airline_id,

            'flight_datetime' => $this->flight_datetime,
            'departure_airport_id' => $this->departure_airport_id,
            'arrival_airport_id' => $this->arrival_airport_id,
            'scheduled_departure_time' => $scheduledDepartureTime->format('H:i') ?? '',
            'scheduled_departure_date' => $scheduledDepartureTime->format('d M y'),
            'scheduled_departure_date_format' => $scheduledDepartureTime->format('Y-m-d'),
            'scheduled_arrival_time' => $scheduledArrivalTime->format('H:i'),
            'scheduled_arrival_date' => $scheduledArrivalTime->format('d M y'),
            'aircraft_aircraft_gate' => $aircraft_aircraft_gate,
            'airline' => [
                'id' => $this->airline?->id,
                'name' => $this->airline?->name,
                'iata' => $this->airline?->iata,
                'icao' => $this->airline?->icao,
                'callsign' => $this->airline?->callsign,
                'flag_mvt_ldm' => $this->airline?->flag_mvt_ldm,
                'picture'   =>  $this->airline?->picture,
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
                'handling_airport'  =>  $this->departureAirport?->handling_airport,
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
                'handling_airport'  =>  $this->arrivalAirport?->handling_airport,
                'country' => [
                    'id' => $this->arrivalAirport?->country?->id,
                    'name' => $this->arrivalAirport?->country?->name,
                ],
            ],
            'flight' => [
                'sector_ldm'            => $this->sector_ldm ,
                'gate'                  => $this->gate ?? '',
                'gate_dep'              =>  $this->gate_dep?? '',
                'route'                 =>  $this->route??"",
                'aircraft_id'           => $this->aircraft_id ?? null,
                'aircraft_type_id'      => $this->aircraft_type_id ?? null,
                'id'                    => $this->id,
                'flight_info'           => $this->flight_info,
                'flight_no_icao'        => $flight_no_with_icao,
                'flight_day'            => $this->flight_day,
                'call_sign'             => $this->call_sign,
                'flight_number_id'      => $this->flight_number_id,
                'master_id'             =>  $this->master_id,
                'std_offset'            =>  $std_offset,
                'sta_offset'            =>  $sta_offset,
                'std'                   => formatTimestamps($this->std),
                'ptd'                   => formatTimestamps($this->ptd),
                'etd'                   => formatTimestamps($this->etd),
                'atd'                   => formatTimestamps($this->atd),
                'etot'                  => formatTimestamps($this->etot),
                'sta'                   => formatTimestamps($this->sta),
                'pta'                   => formatTimestamps($this->pta),
                'eta'                   => formatTimestamps($this->eta),
                'ata'                   => formatTimestamps($this->ata),
                'abn'                   => formatTimestamps($this->abn),
                'tdn'                   => formatTimestamps($this->tdn),
                'ctot'                   => formatTimestamps($this->ctot),
                'tobt'                   => formatTimestamps($this->tobt),
                'eibt'                   => formatTimestamps($this->eibt),
                'tsat'                   => formatTimestamps($this->tsat),
                'update_atd'    =>  $this->update_atd??0,
                'update_ata'    =>  $this->update_ata??0,
                'pax_mvt_total'         => $this->pax_mvt_total ?? '-',
                'pax_mvt_inf'           => $this->pax_mvt_inf ?? '-',
                'pax_total'             => ($this->pax_mvt_total + $this->pax_mvt_inf ?? '-'),

                'pax_adults_actual'     => $this->pax_adults_actual ?? '-',
                'pax_m_actual'          => $this->pax_m_actual ?? '-',
                'pax_ch_actual'         => $this->pax_ch_actual ?? '-',

                'pax_f_actual'          => $this->pax_f_actual ?? '-',
                'pax_w_actual'          => $this->pax_w_actual ?? '-',
                'pax_c_actual'          => $this->pax_c_actual ?? '-',
                'pax_y_actual'          => $this->pax_y_actual ?? '-',
                'pax_inf_actual'        => $this->pax_inf_actual ?? '-',
                'pax_jmp_actual'        => $this->pax_jmp_actual ?? '-',

                'pax_a_booked'          => $this->pax_a_booked ?? '-',
                'pax_f_booked'          => $this->pax_f_booked ?? '-',
                'pax_c_booked'          => $this->pax_c_booked ?? '-',
                'pax_w_booked'          => $this->pax_w_booked ?? '-',
                'pax_y_booked'          => $this->pax_y_booked ?? '-',
                'pax_inf_booked'        => $this->pax_inf_booked ?? '-',

                'cmp_total_wt'          => $this->cmp_total_wt ?? '-',
                'cmp_1_wt'              => $this->cmp_1_wt ?? '-',
                'cmp_2_wt'              => $this->cmp_2_wt ?? '-',
                'cmp_3_wt'              => $this->cmp_3_wt ?? '-',
                'cmp_4_wt'              => $this->cmp_4_wt ?? '-',
                'cmp_5_wt'              => $this->cmp_5_wt ?? '-',
                'crew'                  => $this->crew ?? '-',
                'baggage'               => $this->baggage ?? '-',
                'baggage_pcs'           => $this->baggage_pcs ?? '-',
                'transit'               => $this->transit ?? '-',
                'transit_pcs'               => $this->transit_pcs ?? '-',
                'cargo'                 => $this->cargo ?? '-',
                'cargo_pcs'             => $this->cargo_pcs ?? '-',
                'mail'                  => $this->mail ?? '-',
                'mail_pcs'              => $this->mail_pcs ?? '-',
                'eic'                   => $this->eic ?? '-',
                'eic_pcs'                   => $this->eic_pcs ?? '-',
                'total_bcem'            => $this->cmp_total_wt ?? '-',
                'fuel'                  => '-',
                'capacity_f'            => str_replace('F','', $this->capacity_f) ?? '-',
                'capacity_c'            => str_replace('C','', $this->capacity_c) ?? '-',
                'capacity_j'            => str_replace('J','', $this->capacity_j) ?? '-',
                'capacity_w'            => str_replace('W','', $this->capacity_w) ?? '-',
                'capacity_y'            => str_replace('Y','', $this->capacity_y) ?? '-',
                'capacity_s'            => str_replace('S','', $this->capacity_s) ?? '-',
                'capacity_m'            => str_replace('M','', $this->capacity_m) ?? '-',
                'capacity_r'            => str_replace('R','', $this->capacity_r) ?? '-',
                'gate_staff'            => $this->gate_staff ?? '',
                'pos'                   => $this->pos ?? '',
                'ckin_desk_no'          => $this->ckin_desk_no ?? '',
                'ckin_secured'          => $this->ckin_secured ?? '',
                'ckin_desk_used'        => $this->ckin_desk_used ?? '',
                'secured_gate'          => $this->secured_gate ?? '',
                'ckin_opened'           => formatTimestamps($this->ckin_opened),
                'ckin_closed'           => formatTimestamps($this->ckin_closed),
                'bdg_gate_opened'       => formatTimestamps($this->bdg_gate_opened),
                'bdg_gate_started'      => formatTimestamps($this->bdg_gate_started),
                'bdg_gate_completed'    => formatTimestamps($this->bdg_gate_completed),
                'ckin_staff'            => $this->ckin_staff ?? '',
                'spvr'                  => $this->spvr ?? '',
                'spvr_remarks'          => $this->spvr_remarks ?? '',
                'flight_other'          => $this->flight_other ?? '',
                'flight_ramp'           => $this->flight_ramp ?? '',
                'flight_docs_check'     => $this->flight_docs_check ?? '',
                'flight_schedule_info'  => $this->flight_schedule_info ?? '',
                'flight_booking_status' => $this->flight_booking_status ?? '',
                'flight_special'        => $this->flight_special ?? '',
                'pax_a_actual'          => $this->pax_a_actual ?? '-',
                'lofo'                  => $this->arr->lofo ?? '',
                'lofo_remarks'          => $this->arr->lofo_remarks ?? '',
                'start_time'            => $this->arr->end_time  ?? '',
                'end_time'              => $this->arr->end_time ?? '',
                'mhb_ahl'               => $this->arr->mhb_ahl ?? '',
                'ohd'                   => $this->arr->ohd ?? '',
                'dpr'                   => $this->arr->dpr ?? '',
                'note_1'                =>  $this->note_1??'',
                'note_2'                =>  $this->note_2??'',
                'flight_info_check'     =>  substr($this->flight_info,0,2),
                'trcs'   =>[
                    'name' =>  $this->trcs->name ?? '-',
                    'remarks' =>  $this->trcs->remarks ?? '-',
                    'crew' =>  $this->trcs->crew ?? '-',
                    'pantry' =>  $this->trcs->pantry ?? '-',
                    'uplifted' =>  $this->trcs->uplifted ?? '-',
                    'captain' =>  $this->trcs->captain ?? '-',
                    'dow' =>  $this->trcs->dow ?? '-',
                    'doi_trc' =>  $this->trcs->doi_trc ?? '-',
                    'mtow' =>  $this->trcs->mtow ?? '-',
                    'rtow' =>  $this->trcs->rtow ?? '-',
                    'taxi' =>  $this->trcs->taxi ?? '-',
                    'block' =>  $this->trcs->block ?? '-',
                    'altn' =>  $this->trcs->altn ?? '-',
                    'take_off' =>  $this->trcs->take_off ?? '-',
                    'trip' =>  $this->trcs->trip ?? '-',
                    'eet' =>  $this->trcs->eet ?? '-',
                    'dest' =>  $this->trcs->dest ?? '-',
                    'pos_2' =>  $this->trcs->pos_2 ?? '-',
                    'lr' =>  $this->trcs->lr ?? '-',
                    'content' =>  $this->trcs->content ?? '',
                    'uld_id' =>  $this->trcs->uld_id ?? '',
                    'owner' =>  $this->trcs->owner ?? '',
                    'pcs' =>  $this->trcs->pcs ?? '',
                    'wt' =>  $this->trcs->wt ?? '',
                    'vr' =>  $this->trcs->vr ?? '',
                    'noctoc' =>  $this->trcs->noctoc ?? '',
                    'details' =>  $this->trcs->details ?? '',
                    'gate_trc' =>  $this->trcs->gate_trc ?? '',
                    'pos_trc' =>  $this->trcs->pos_trc ?? '',
                    'tof_fuel' =>  $this->trcs->tof_fuel ?? '-',
                ],
                'ckin'=>[
                    'desk_used' => $this->ckin->desk_used ?? '',
                    'desk_no' => $this->ckin->desk_no ?? '',
                ],
                'ssr'=> [
                    'ssr_name' =>  $this->chat_ssr->ssr_name ?? '',
                    'umnr' =>  $this->chat_ssr->umnr ?? '',
                    'vip' =>  $this->chat_ssr->vip ?? '',
                    'maas' =>  $this->chat_ssr->maas ?? '',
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

                ],
                'zone_seating'=> [
                    'oa' =>  $this->zone_seating->oa ?? '',
                    'ob' =>  $this->zone_seating->ob ?? '',
                    'oc' =>  $this->zone_seating->oc ?? '',
                    'od' =>  $this->zone_seating->od ?? '',
                    'oe' =>  $this->zone_seating->oe ?? '',
                ]
            ],
        ];
    }
}
