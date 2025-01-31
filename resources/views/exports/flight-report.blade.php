<table>
    <thead>
        <tr>
            <th>Flight No:</th>
            <td><strong>{{ $flight->flight_info }}</strong></td>
            <th>Date:</th>
            <td><strong>{{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}</strong></td>
            <th>Airport:</th>
            <td><strong>{{ $flight->departureAirport->iata_code ?? '' }} | {{ $flight->departureAirport->icao_code ?? '' }}</strong></td>
            <th>ATA:</th>
            <td><strong>{{ $flight->atd ? date('d M y H:i', strtotime($flight->atd)) : '' }}</strong></td>
            <th></th>
            <th colspan="2"> <strong>Company Name</strong></th>
        </tr>
        <tr>
            <td colspan="9"></td> <!-- Empty cells to align the next row -->
            <td colspan="2">Frankfurt, Germany</td> <!-- Align under "Company Name" -->
        </tr>
    </thead>
    <tbody>
        <!-- Add your table body content here -->
    </tbody>
</table>

<table style="border-collapse: collapse; width: 100%;" border="1">
    <thead>
        <tr>
            <th colspan="4" style="border: 1px solid black; padding: 5px;"><Strong>FLIGHTS INFORMATION</Strong></th>
            <th></th>
            <th colspan="6">
                <strong>PASSENGERS, BAGGAGE, CARGO, MAIL EIC</strong> 
             </th>
        </tr>
        <tr>
            <th colspan="2"><strong>Inbound Flight</strong></th>
            <th colspan="2"><strong>Outbound Flight</strong></th>
            <th></th>
            <th colspan="2"><strong>Configuration</strong></th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($inbound_pairing_flight))
            @php
                $aircraft = \App\Models\Admin\Aircraft::where('id', $inbound_pairing_flight->aircraft_id)
                    ->select('icao_code')
                    ->first();
                $aircraftType = \App\Models\Admin\AircraftType::where('id', $inbound_pairing_flight->aircraft_type_id)
                    ->select('icao')
                    ->first();
                $flight_inbound = \App\Models\Admin\Flight::find($inbound_pairing_flight->flight_id);
                $delay_codes = \App\Models\Admin\FlightDelays::where('flight_id', $inbound_pairing_flight->flight_id)->get();
                $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                $totalDelayFormatteds = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
            @endphp
        @endif

        @if (!empty($outbound_pairing_flight))
            @php
                $aircraft = \App\Models\Admin\Aircraft::where('id', $outbound_pairing_flight->aircraft_id)
                    ->select('icao_code')
                    ->first();
                $aircraftType = \App\Models\Admin\AircraftType::where('id', $outbound_pairing_flight->aircraft_type_id)
                    ->select('icao')
                    ->first();
                $flight_outbound = \App\Models\Admin\Flight::find($outbound_pairing_flight->flight_id);
                $delay_codes = \App\Models\Admin\FlightDelays::where('flight_id', $outbound_pairing_flight->flight_id)->get();
                $dlCodeDisplay = $delay_codes->map(function ($item) {
                    return $item->delay_type . '' . $item->delay_code;
                })->implode('/');
                $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
            @endphp
        @endif
        @php
        $delay_codes = \App\Models\Admin\FlightDelays::where(
        'flight_id',
        $flight->id,
        )->get();
        $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
        $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
    @endphp

        <tr>
            <td>Flight No</td>
            <td>: {{ $inbound_pairing_flight->flight_info ?? ($flight->flight_info ?? '') }}</td>
            <td>Flight No</td>
            <td>: {{ $outbound_pairing_flight->flight_info ?? ($flight->flight_info ?? '') }}</td>
            <td></td>
            <td colspan="2"></td>
            @if ($flight->capacity_f != null)
            <td>
                F
            </td>
            @endif
            @if ($flight->capacity_j != null)
            <td>
                J
            </td>
            @elseif ($flight->capacity_c != null)
            <td>
                C
            </td>
             @endif
             @if ($flight->capacity_s != null)
             <td>
                 S
             </td>
             @elseif ($flight->capacity_w != null)
             <td>
                 W
             </td>
             @endif
             @if ($flight->capacity_m != null)
             <td>M</td>
             @elseif($flight->capacity_y != null)
             <td>Y</td>
             @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
             <td>Y</td>
             @endif
             @if(!empty($flight->capacity_f) || !empty($flight->capacity_j) || !empty($flight->capacity_c) || !empty($flight->capacity_s) || !empty($flight->capacity_w) || !empty($flight->capacity_m) || !empty($flight->capacity_y))
             <td>
                 Total
             </td>
             <td>
                 INF
             </td>
             <td>
                 JMP
             </td>
            @endif
         
        </tr>
        <tr>
            <td>A/C Type</td>
            <td>: {{ $aircraftType->icao ?? ($flight->aircraftType->icao ?? '') }}</td>
            <td>A/C Type</td>
            <td>: {{ $aircraftType->icao ?? ($flight->aircraftType->icao ?? '') }}</td>
            <td></td>
            <td colspan="2"> <strong>CFG</strong></td>
            @if ($flight->capacity_f != null)
            <td>
                {{ $flight_details['flight']['capacity_f'] }}
            </td>
            @endif
            @if (!empty($flight->capacity_j))
            <td>
                {{ $flight_details['flight']['capacity_j'] }}
            </td>
            @elseif (!empty($flight->capacity_c))
            <td>
                {{ $flight_details['flight']['capacity_c'] }}
            </td>
            @endif
            @if ($flight->capacity_s != null)
            <td>
                {{ $flight_details['flight']['capacity_s'] }}
            </td>
            @elseif ($flight->capacity_w != null)
            <td>
                {{ $flight_details['flight']['capacity_w'] }}
            </td>
            @endif
            
            @if ($flight->capacity_m != null)
            <td>
                {{ $flight_details['flight']['capacity_m'] }}
            </td>
            @elseif ($flight->capacity_y != null)
            <td>
                {{ $flight_details['flight']['capacity_y'] }}
            </td>
            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
            <td>
                {{ $flight_details['flight']['capacity_y'] }}
            </td>
            @endif
        </tr>
        <tr>
            <td>A/C Reg</td>
            <td>: {{ $aircraft->icao_code ?? ($flight->aircraft->icao_code ?? '') }}</td>
            <td>A/C Reg</td>
            <td>: {{ $aircraft->icao_code ?? ($flight->aircraft->icao_code ?? '') }}</td>
            <td></td>
            <td colspan="2"> <strong>Booked Pax</strong></td>
            @if(!empty($flight->capacity_f) || !empty($flight->capacity_j) || !empty($flight->capacity_c) || !empty($flight->capacity_s) || !empty($flight->capacity_w) || !empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
            @if ($flight->capacity_f != null)
                <td>
                    {{ $flight->pax_a_booked ?? '' }}
                </td>
            @endif
            @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                <td>
                    {{ $flight->pax_c_booked ?? '' }}
                </td>
            @endif
            @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                <td>
                    {{ $flight->pax_w_booked ?? '' }}
                </td>
            @endif
            @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                <td>
                    {{ $flight->pax_y_booked ?? '' }}
                </td>
            @endif
            <td>
                {{ ($flight->pax_a_booked ?? '0') +
                    ($flight->pax_c_booked ?? '0') +
                    ($flight->pax_w_booked ?? '0') +
                    ($flight->pax_y_booked ?? '0') }}
            </td>
            <td>
                {{ $flight->pax_inf_booked ?? '' }}
            </td>
        @endif
        </tr>
        <tr>
            <td>STA</td>
            <td>: @php
                $flight_datetime = date('Y-m-d', strtotime($flight_inbound->flight_datetime));
                $sta =  $flight_inbound->sta ? date('Y-m-d', strtotime($flight_inbound->sta)) : '';

            @endphp

            @if ($flight_datetime == $sta)
                  {{$flight_inbound->sta ?  date('H:i', strtotime($flight_inbound->sta)) : ''}}
            @else
                 {{$flight_inbound->sta ?  date('d H:i', strtotime($flight_inbound->sta)) : ''}}
            @endif</td>
            <td>STD</td>
            <td>:                                                   
            @php
                $flight_datetime = date('Y-m-d', strtotime($flight->flight_datetime));
                $std =  $flight->std ? date('Y-m-d', strtotime($flight->std)) : '';
            @endphp
            @if ($flight_datetime == $std)
               {{$flight->std ?  date('H:i', strtotime($flight->std)) : ''}}
            @else
              {{$flight->std ?  date('d H:i', strtotime($flight->std)) : ''}}
            @endif
            </td>
            <td></td>
            <td colspan="2"> <strong>Actual Pax</strong></td>
            @if(!empty($flight->capacity_f) || !empty($flight->capacity_j) || !empty($flight->capacity_c) || !empty($flight->capacity_s) || !empty($flight->capacity_w) || !empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))

                            @if ($flight->capacity_f != null)
                            <td>
                                {{ $flight->pax_a_actual ?? '' }}
                            </td>
                            @endif
                            @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                            <td>
                                {{ $flight->pax_c_actual ?? '' }}
                            </td>
                            @endif
                            @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                            <td>
                                {{ $flight->pax_w_actual ?? '' }}
                            </td>
                            @endif
                            @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                <td>
                                    {{ $flight->pax_y_actual ?? '' }}
                                </td>
                            @endif
                            <td>
                                {{ (int) ($flight->pax_a_actual ?? 0) +
                                    (int) ($flight->pax_c_actual ?? 0) +
                                    (int) ($flight->pax_w_actual ?? 0) +
                                    (int) ($flight->pax_y_actual ?? 0) }}
                            </td>
                            <td>
                                {{ $flight->pax_inf_actual ?? '' }}
                            </td>
                        @endif
        </tr>
        <tr>
            <td>ATA</td>
            <td>: @php

                $flight_datetime = date('Y-m-d', strtotime($flight_inbound->flight_datetime));
                $ata =  $flight_inbound->ata ? date('Y-m-d', strtotime($flight_inbound->ata)) : '';


            @endphp
            @if ($flight_datetime == $ata)
                  {{$flight_inbound->ata ?  date('H:i', strtotime($flight_inbound->ata)) : ''}}
            @else
                 {{$flight_inbound->ata ?  date('d H:i', strtotime($flight_inbound->ata)) : ''}}
            @endif</td>
            <td>ATD</td>
            <td>                                                        
             @php
                $flight_datetime = date('Y-m-d', strtotime($flight->flight_datetime));
                $atd = date('Y-m-d', strtotime($flight->atd));
            @endphp

            @if ($flight_datetime == $atd)
                {{ $flight->atd ? date('H:i', strtotime($flight->atd)) : '' }}
            @else
                {{ $flight->atd ? date('d H:i', strtotime($flight->atd)) : '' }}
            @endif
        </td>
        <td></td>
        <td colspan="2"><strong> Payload</strong></td>
        </tr>
        @php
        $delay_codes = \App\Models\Admin\FlightDelays::where(
            'flight_id',
            $flight->id,
        )->get();
        $dlCodeDisplay = $delay_codes
            ->map(function ($item) {
                return $item->delay_type . '' . $item->delay_code;
            })
            ->implode('/');
        $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
       $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
    @endphp
        <tr>
            <td>Arrival Delay</td>
            <td style="color: red;">: {{ $totalDelayFormatteds ?? '' }}</td>
            <td>DL CODE</td>
            <td style="color: red;">: {{ $dlCodeDisplay }}</td>
            <td></td>
            <td colspan="2"><strong>CARGO</strong></td>
            <td colspan="2"><strong>BAGGAGE</strong></td>
            <td colspan="2"><strong>MAIL</strong></td>
            <td colspan="2"><strong>EIC</strong></td>
            <td colspan="2"><strong>TRANSIT</strong></td>
            <td><strong>TOTAL</strong></td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>DL TIME</td>
            <td style="color: red;">: {{ $totalDelayFormatted ?? '' }}</td>
            <td></td>
            <td>PCS</td>
            <td>WT</td>            
            <td>PCS</td>
            <td>WT</td>
            <td>PCS</td>
            <td>WT</td>
            <td>PCS</td>
            <td>WT</td>
            <td>PCS</td>
            <td>WT</td>

        </tr>
        <tr>
            <td colspan="5"></td>
            <td>{{ $flight->cargo_pcs ?? '' }}</td>
            <td>{{ $flight->cargo ?? '' }}</td>
            <td>{{ $flight->baggage_pcs ?? '' }}</td>
            <td>{{ $flight->baggage ?? '' }}</td>
            <td>{{ $flight->mail_pcs ?? '' }}</td>
            <td>{{ $flight->mail ?? '' }}</td>
            <td>{{ $flight->eic_pcs ?? '' }}</td>
            <td>{{ $flight->eic ?? '' }}</td>
            <td>{{ $flight->transit_pcs ?? '' }}</td>
            <td>{{ $flight->transit ?? '' }}</td>
            <td> @php
                $cargo_pcs = $flight->cargo ?? '';
                $cargo = $flight->cargo ?? '';
                $baggage_pcs = $flight->baggage_pcs ?? '';
                $baggage = $flight->baggage ?? '';
                $mail_pcs = $flight->mail_pcs ?? '';
                $mail = $flight->mail ?? '';
                $eic_pcs = $flight->eic_pcs ?? '';
                $eic = $flight->eic ?? '';
                $transit_pcs = $flight->transit_pcs ?? '';
                $transit = $flight->transit ?? '';

                // Calculate total
                $total =
                (float) str_replace(',', '', $cargo_pcs) +
                (float) str_replace(',', '', $cargo) +
                (float) str_replace(',', '', $baggage_pcs) +
                (float) str_replace(',', '', $baggage) +
                (float) str_replace(',', '', $mail_pcs) +
                (float) str_replace(',', '', $mail) +
                (float) str_replace(',', '', $eic_pcs) +
                (float) str_replace(',', '', $eic) +
                (float) str_replace(',', '', $transit_pcs) +
                (float) str_replace(',', '', $transit);

                // Format total with commas
               $formatted_total = ($total > 0) ? number_format($total) : '';
            @endphp

            {{ $formatted_total }}
        </td>
        </tr>
        <tr><td></td></tr>
    </tbody>
</table>

<table>
    <thead>
        <th>
            FHR Details
        </th>
    </thead>
    <tbody>
        @foreach ($fhr as $record)
        <tr>
            <td rows="2">
                        <textarea  >{{ $record->value }}</textarea>
                        <label >{{ $record->name }}</label>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>