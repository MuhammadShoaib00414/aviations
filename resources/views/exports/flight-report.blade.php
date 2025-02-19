<table>
    @if (!empty($inbound_pairing_flight))
        @php
            $aircraft = \App\Models\Admin\Aircraft::where('id', $inbound_pairing_flight->aircraft_id)
                ->select('icao_code')
                ->first();
            $depature_airport = \App\Models\Admin\Airport::where(
                'id',
                $inbound_pairing_flight->departure_airport_id,
            )->value('iata_code');
            $arrival_airport = \App\Models\Admin\Airport::where(
                'id',
                $inbound_pairing_flight->arrival_airport_id,
            )->value('iata_code');
            $aircraftType = \App\Models\Admin\AircraftType::where('id', $inbound_pairing_flight->aircraft_type_id)
                ->select('icao')
                ->first();
            $flight_inbound = \App\Models\Admin\Flight::find($inbound_pairing_flight->flight_id);
            $delay_codes = \App\Models\Admin\FlightDelays::where(
                'flight_id',
                $inbound_pairing_flight->flight_id,
            )->get();
            $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
            $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
        @endphp
    @endif



    <thead>
        <tr>
            <th>Flight No</th>
            <td><strong>{{ $flight->flight_info }}</strong></td>
            <th>Date</th>
            <td><strong>{{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}</strong>
            </td>
            <th>Airport</th>
            <td><strong>{{ $flight->departureAirport->iata_code ?? '' }} |
                    {{ $flight->departureAirport->icao_code ?? '' }}</strong></td>
            <th>ATA</th>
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

{{-- <table style="border-collapse: collapse; width: 100%;" border="1"> --}}
<table>
    <thead>
        <tr>
            <th colspan="4" style="border: 1px solid black; padding: 5px;"><Strong>FLIGHTS INFORMATION</Strong></th>
            <th></th>
            <th colspan="6">
                <strong>PAX</strong>
            </th>
        </tr>


        <tr>
            @if (!empty($airline_operation_type))
                @if ($airline_operation_type === 'hub_operations')
                    <th colspan="4">Hub Operation</th>
                @elseif($airline_operation_type === 'turnaround')
                    <th colspan="4">Turnaround</th>
                @endif
            @elseif (!empty($inbound_pairing_flight) || !empty($outbound_pairing_flight))
                <th colspan="4">Turnaround</th>
            @else
                <th colspan="4">Departure</th>
            @endif
            <th></th>
            <th></th>
            {{-- FLIGHT PAX CAPACITY DETAILS START --}}
            @if ($flight->capacity_f != null)
                <td>
                    F
                </td>
                {{-- @else --}}
            @endif

            @if ($flight->capacity_j != null)
                <td>
                    J
                </td>
            @elseif ($flight->capacity_c != null)
                <td>
                    C
                </td>
                {{-- @else --}}
            @endif

            @if ($flight->capacity_s != null)
                <td>
                    S
                </td>
            @elseif ($flight->capacity_w != null)
                <td>
                    W
                </td>
                {{-- @else --}}
            @endif

            @if ($flight->capacity_m != null)
                <td>M</td>
            @elseif($flight->capacity_y != null)
                <td>Y</td>
            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                <td style="width:12.5% !important;" class="text-center">Y</td>
            @else
                <td>
                </td>
            @endif

            @if (
                !empty($flight->capacity_f) ||
                    !empty($flight->capacity_j) ||
                    !empty($flight->capacity_c) ||
                    !empty($flight->capacity_s) ||
                    !empty($flight->capacity_w) ||
                    !empty($flight->capacity_m) ||
                    !empty($flight->capacity_y))
                <td>
                    Total
                </td>
                <td>
                    INF
                </td>
                @if (!empty($flight->pax_jmp_actual))
                    <td>
                        JMP
                    </td>
                @endif
            @endif

        </tr>




        <tr>
            {{-- INBOUND FLIGHT --}}
            @if (!empty($inbound_pairing_flight))
                @php
                    $depature_airport = \App\Models\Admin\Airport::where(
                        'id',
                        $inbound_pairing_flight->departure_airport_id,
                    )->value('iata_code');
                    $arrival_airport = \App\Models\Admin\Airport::where(
                        'id',
                        $inbound_pairing_flight->arrival_airport_id,
                    )->value('iata_code');
                @endphp
                <th colspan="1"><strong>Inbound</strong></th>
                <th colspan="1"> {{ $depature_airport }}-{{ $arrival_airport }}</th>
            @endif
            {{-- OUTBOUND FLIGHT --}}
            @if (!empty($outbound_pairing_flight))
                @php
                    $depature_airport = \App\Models\Admin\Airport::where(
                        'id',
                        $outbound_pairing_flight->departure_airport_id,
                    )->value('iata_code');

                    $arrival_airport = \App\Models\Admin\Airport::where(
                        'id',
                        $outbound_pairing_flight->arrival_airport_id,
                    )->value('iata_code');
                @endphp
                <th colspan="1"><strong>Outbound</strong></th>
                <th colspan="1">
                    {{ $depature_airport }}-{{ $arrival_airport }}
                </th>
                {{-- ELSE CONDITION OUTBOUND FLIGHT --}}
            @else
                @php
                    $depature_airport = \App\Models\Admin\Airport::where('id', $flight->departure_airport_id)->value(
                        'iata_code',
                    );
                    $arrival_airport = \App\Models\Admin\Airport::where('id', $flight->arrival_airport_id)->value(
                        'iata_code',
                    );
                @endphp
                <th colspan="1"><strong>Outbound</strong></th>
                <th colspan="1">
                    {{ $depature_airport }}-{{ $arrival_airport }}
                </th>
            @endif


            <th></th>



            {{-- CONFIGURATION DETAILS START --}}
            <th colspan="1">Configuration</th>

            {{-- CAPACITY F --}}
            @if ($flight->capacity_f != null)
                <td>{{ $flight_details['flight']['capacity_f'] }}</td>
            @endif

            {{-- CAPACITY J --}}
            @if (!empty($flight->capacity_j))
                <td>{{ $flight_details['flight']['capacity_j'] }}</td>

                {{-- CAPACITY C --}}
            @elseif (!empty($flight->capacity_c))
                <td>{{ $flight_details['flight']['capacity_c'] }}</td>
            @endif

            {{-- CAPACITY S --}}
            @if ($flight->capacity_s != null)
                <td>
                    {{ $flight_details['flight']['capacity_s'] }}
                </td>

                {{-- CAPACITY W --}}
            @elseif ($flight->capacity_w != null)
                <td>
                    {{ $flight_details['flight']['capacity_w'] }}
                </td>
            @endif

            {{-- CAPACITY M --}}
            @if ($flight->capacity_m != null)
                <td>
                    {{ $flight_details['flight']['capacity_m'] }}
                </td>
                {{-- CAPACITY Y --}}
            @elseif ($flight->capacity_y != null)
                <td>
                    {{ $flight_details['flight']['capacity_y'] }}
                </td>
            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                <td>
                    {{ $flight_details['flight']['capacity_y'] }}
                </td>
            @else
                <td>
                </td>
            @endif
            <td>
                {{ (int) ($flight_details['flight']['capacity_f'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_j'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_c'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_s'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_w'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_m'] ?? '0') +
                    (int) ($flight_details['flight']['capacity_y'] ?? '0') }}
            </td>
        </tr>
    </thead>

    <tbody>
        <tr>
            {{-- FLIGHT NO --}}
            @if (!empty($inbound_pairing_flight))
                <td>Flight No</td>
                <td>{{ $inbound_pairing_flight->flight_info }}</td>
            @endif
            @if (!empty($outbound_pairing_flight))
                <td>Flight No</td>
                <td>{{ $flight_outbound->flight_info }}</td>
            @else
                <td>Flight No</td>
                <td>{{ $flight->flight_info }}</td>
            @endif
            {{-- FLIGHT NO END --}}

            <td></td>
            {{-- BOOKED PAX START --}}
            <td>Booked Pax</td>

            {{-- CAPACITY F --}}

            @if (
                !empty($flight->capacity_f) ||
                    !empty($flight->capacity_j) ||
                    !empty($flight->capacity_c) ||
                    !empty($flight->capacity_s) ||
                    !empty($flight->capacity_w) ||
                    !empty($flight->capacity_m) ||
                    !empty($flight->capacity_y) ||
                    !empty($flight->pax_jmp_actual) ||
                    !empty($flight_details['airline']['flag_mvt_ldm']))
                @if ($flight->capacity_f != null)
                    <td>
                        {{ $flight->pax_a_booked ?? '' }}
                    </td>
                @endif
                {{-- CAPACITY J/C --}}

                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                    <td>
                        {{ $flight->pax_c_booked ?? '' }}
                    </td>
                @endif
                {{-- CAPACITY S/W --}}
                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                    <td>
                        {{ $flight->pax_w_booked ?? '' }}
                    </td>
                @endif

                {{-- CAPACITY M/Y --}}
                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                    <td>
                        {{ $flight->pax_y_booked ?? '' }}
                    </td>
                @endif

                {{-- CAPACITY TOTAL --}}

                <td>
                    @php
                        $totalPax =
                            ($flight->pax_a_booked ?? 0) +
                            ($flight->pax_c_booked ?? 0) +
                            ($flight->pax_w_booked ?? 0) +
                            ($flight->pax_y_booked ?? 0);
                    @endphp
                    {{ $totalPax === 0 ? null : $totalPax }}
                </td>

                {{-- CAPACITY INF --}}
                <td>
                    {{ $flight->pax_inf_booked ?? '' }}
                </td>
                @if ($flight->pax_jmp_actual != null)
                    <td></td>
                @endif
            @endif
        </tr>

        <tr>
            {{-- AIRCRAFT TYPE --}}

            @if (!empty($inbound_pairing_flight))
                @php
                    $aircraftType = \App\Models\Admin\AircraftType::where(
                        'id',
                        $inbound_pairing_flight->aircraft_type_id,
                    )
                        ->select('icao')
                        ->first();
                @endphp
                <td>A/C Type</td>
                <td>{{ $aircraftType->icao }}</td>
            @endif
            @if (!empty($outbound_pairing_flight))
                @php
                    $aircraftType = \App\Models\Admin\AircraftType::where(
                        'id',
                        $outbound_pairing_flight->aircraft_type_id,
                    )
                        ->select('icao')
                        ->first();
                @endphp
                <td>A/C Type</td>
                <td>{{ $aircraftType->icao }}</td>
            @else
                <td>A/C Type</td>
                <td>{{ $flight->aircraftType->icao }}</td>
            @endif
            {{-- AIRCRAFT TYPE END --}}

            <td></td>

            {{-- ACTUAL PAX START --}}
            <td>Actual Pax</td>
            @if (
                !empty($flight->capacity_f) ||
                    !empty($flight->capacity_j) ||
                    !empty($flight->capacity_c) ||
                    !empty($flight->capacity_s) ||
                    !empty($flight->capacity_w) ||
                    !empty($flight->capacity_m) ||
                    !empty($flight->capacity_y) ||
                    !empty($flight->pax_jmp_actual) ||
                    !empty($flight_details['airline']['flag_mvt_ldm']))

                {{-- ACTUAL CAPACITY F --}}
                @if ($flight->capacity_f != null)
                    <td>
                        {{ $flight->pax_a_actual ?? '' }}
                    </td>
                @endif

                {{-- ACTUAL CAPACITY J/C --}}
                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                    <td>
                        {{ $flight->pax_c_actual ?? '' }}
                    </td>
                @endif

                {{-- ACTUAL CAPACITY S/W --}}
                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                    <td>
                        {{ $flight->pax_w_actual ?? '' }}
                    </td>
                @endif

                {{-- ACTUAL CAPACITY M/Y --}}
                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                    <td>
                        {{ $flight->pax_y_actual ?? '' }}
                    </td>
                @endif

                <td>
                    @php
                        $totalPaxActual =
                            (int) ($flight->pax_a_actual ?? 0) +
                            (int) ($flight->pax_c_actual ?? 0) +
                            (int) ($flight->pax_w_actual ?? 0) +
                            (int) ($flight->pax_y_actual ?? 0);
                    @endphp

                    {{ $totalPaxActual === 0 ? null : $totalPaxActual }}
                </td>

                {{-- ACTUAL CAPACITY INF --}}
                <td>
                    {{ $flight->pax_inf_actual == 0 ? '-' : $flight->pax_inf_actual }}
                </td>
                @if ($flight->pax_jmp_actual != null)
                    <td>
                        {{ $flight->pax_jmp_actual ?? '' }}
                    </td>
                @endif
            @endif
        </tr>


        <tr>
            {{-- AIRCRAFT REGISTRATION --}}
            @if (!empty($inbound_pairing_flight))
                @php
                    $aircraft = \App\Models\Admin\Aircraft::where('id', $inbound_pairing_flight->aircraft_id)
                        ->select('icao_code')
                        ->first();
                @endphp
                <td>A/C Reg</td>
                <td>{{ $aircraft->icao_code }}</td>
            @endif

            {{-- OUTBOUND CONDITION AIRCRAFT REGISTRATION --}}
            @if (!empty($outbound_pairing_flight))
                @php
                    $aircraft = \App\Models\Admin\Aircraft::where('id', $outbound_pairing_flight->aircraft_id)
                        ->select('icao_code')
                        ->first();
                @endphp
                <td>A/C Reg</td>
                <td>{{ $aircraft->icao_code }}</td>

                {{-- OUTBOUND ELSE CONDITION AIRCRAFT REGISTRATION --}}
            @else
                <td>A/C Reg</td>
                <td>
                    @if ($flight->aircraft)
                        {{ $flight->aircraft->icao_code }}
                    @else
                    @endif
                </td>
            @endif
            {{-- AIRCRAFT REGISTRATION END --}}

        </tr>


        <tr>
            {{-- STA INBOUND FLIGHT --}}

            @if (!empty($inbound_pairing_flight))
                @php
                    $flight_datetime = date('Y-m-d', strtotime($flight_inbound->flight_datetime));
                    $sta = $flight_inbound->sta ? date('Y-m-d', strtotime($flight_inbound->sta)) : '';
                @endphp
                <td>SIBT | STA</td>
                <td>
                    @if ($flight_datetime == $sta)
                        {{ $flight_inbound->sta ? date('H:i', strtotime($flight_inbound->sta)) : '' }}
                    @else
                        {{ $flight_inbound->sta ? date('d H:i', strtotime($flight_inbound->sta)) : '' }}
                    @endif
                </td>
            @endif

            {{-- STD OUTBOUND FLIGHT --}}
            @if (!empty($outbound_pairing_flight))
                <td>SOBT | STD</td>
                <td>
                    @php
                        $flight_outbound = \App\Models\Admin\Flight::find($outbound_pairing_flight->flight_id);
                    @endphp
                    @php
                        $flight_datetime = date('Y-m-d', strtotime($flight_outbound->flight_datetime));
                        $std = $flight->std ? date('Y-m-d', strtotime($flight_outbound->std)) : '';

                    @endphp

                    @if ($flight_datetime == $std)
                        {{ $flight_outbound->std ? date('H:i', strtotime($flight_outbound->std)) : '' }}
                    @else
                        {{ $flight_outbound->std ? date('d H:i', strtotime($flight_outbound->std)) : '' }}
                    @endif
                </td>

                {{-- STD OUTBOUND ELSE CONDITION --}}
            @else
                <td>SOBT | STD</td>
                <td>
                    @php
                        $flight_datetime = date('Y-m-d', strtotime($flight->flight_datetime));
                        $std = $flight->std ? date('Y-m-d', strtotime($flight->std)) : '';

                    @endphp

                    @if ($flight_datetime == $std)
                        {{ $flight->std ? date('H:i', strtotime($flight->std)) : '' }}
                    @else
                        {{ $flight->std ? date('d H:i', strtotime($flight->std)) : '' }}
                    @endif
                </td>
            @endif
            {{-- STD CONDITION END --}}
        </tr>

        <tr>
            {{-- TDN INBOUND CONDITION START --}}
            @if (!empty($inbound_pairing_flight))
                <td>ALDT | TDN</td>
                <td>{{ $flight_inbound->tdn ? date('H:i', strtotime($flight_inbound->tdn)) : '' }}</td>
            @endif

            {{-- ATD OUTBOUND CONDITION START --}}
            @if (!empty($outbound_pairing_flight))
                <td>AOBT | ATD</td>
                <td>
                    @php
                        $flight_outbound = \App\Models\Admin\Flight::find($outbound_pairing_flight->flight_id);
                    @endphp
                    @php

                        $flight_datetime = date('Y-m-d', strtotime($flight_outbound->flight_datetime));
                        $atd = date('Y-m-d', strtotime($flight_outbound->atd));
                    @endphp

                    @if ($flight_datetime == $atd)
                        {{ $flight_outbound->atd ? date('H:i', strtotime($flight_outbound->atd)) : '' }}
                    @else
                        {{ $flight_outbound->atd ? date('d H:i', strtotime($flight_outbound->atd)) : '' }}
                    @endif
                </td>
                {{-- ATD OUTBOUND ELSE CONDITION START --}}
            @else
                <td>AOBT | ATD</td>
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
            @endif
            {{-- ATD OUTBOUND  CONDITION END --}}

            {{-- Payload STARTS --}}
            <td></td>
            <td><strong>Payload</strong></td>

        </tr>

        <tr>
            {{-- ATA INBOUND CONDITION START --}}
            @if (!empty($inbound_pairing_flight))
                @php
                    $flight_datetime = date('Y-m-d', strtotime($flight_inbound->flight_datetime));
                    $ata = $flight_inbound->ata ? date('Y-m-d', strtotime($flight_inbound->ata)) : '';
                @endphp
                <td>AIBT | ATA</td>
                <td>
                    @if ($flight_datetime == $ata)
                        {{ $flight_inbound->ata ? date('H:i', strtotime($flight_inbound->ata)) : '' }}
                    @else
                        {{ $flight_inbound->ata ? date('d H:i', strtotime($flight_inbound->ata)) : '' }}
                    @endif
                </td>
            @endif
            {{-- ATA INBOUND CONDITION END --}}

            {{-- ABN OUTBOUND CONDITION START --}}
            @if (!empty($outbound_pairing_flight))
                @php
                    $flight_outbound = \App\Models\Admin\Flight::find($outbound_pairing_flight->flight_id);
                @endphp
                <td>ATOT | ABN</td>
                <td style="color: red;">
                    {{ $flight_outbound->abn ? date('H:i', strtotime($flight_outbound->abn)) : '' }}
                </td>

                {{-- ABN OUTBOUND ELSE CONDITION START --}}
            @else
                <td>ATOT | ABN</td>
                <td>
                    {{ $flight->abn ? date('H:i', strtotime($flight->abn)) : '' }}
                </td>
            @endif
            {{-- ABN OUTBOUND CONDITION END --}}

            {{-- PAYLOAD DATA --}}
            <td></td>
            <td colspan="2">Cargo</td>
            <td colspan="2">Baggage</td>
            <td colspan="2">Mail</td>
            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                <td colspan="2">EIC</td>
            @endif
            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                <td colspan="2">Transit</td>
            @endif

            <td>Total</td>
        </tr>

        <tr>
            {{-- ARRIVAL DELAY INBOUND CONDITION START --}}
            @if (!empty($inbound_pairing_flight))
                @php
                    $totalDelaySeconds = $delay_codes->sum('delay_date') * 60;
                    $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                @endphp
                @if (!empty($totalDelayFormatted))
                    <td> Arrival Delay</td>
                    <td>{{ $totalDelayFormatted }}</td>
                @else
                    <td></td>
                    <td></td>
                @endif
            @endif

            {{-- DELAY CODE OUTBOUND CONDITION START --}}
            @if (!empty($outbound_pairing_flight))
                @php
                    $delay_codes = \App\Models\Admin\FlightDelays::where(
                        'flight_id',
                        $outbound_pairing_flight->flight_id,
                    )->get();
                    $dlCodeDisplay = $delay_codes
                        ->map(function ($item) {
                            return $item->delay_type . '' . $item->delay_code;
                        })
                        ->implode('/');
                @endphp
                <td>DL CODE</td>
                <td style="color: red;">{{ $dlCodeDisplay }}</td>

                {{-- DELAY CODE ELSE OUTBOUND CONDITION START --}}
            @else
                @php
                    $delay_codes = \App\Models\Admin\FlightDelays::where('flight_id', $flight->id)->get();
                    $dlCodeDisplay = $delay_codes
                        ->map(function ($item) {
                            return $item->delay_type . '' . $item->delay_code;
                        })
                        ->implode('/');
                @endphp

                <td>DL CODE</td>
                <td style="color: red;">{{ $dlCodeDisplay }}</td>
            @endif
            {{-- DELAY CODE OUTBOUND CONDITION END --}}

            <td></td>
            {{-- PAYLOAD DATA --}}
            <td>PCS</td>
            <td>WT</td>
            <td>PCS</td>
            <td>WT </td>
            <td>PCS</td>
            <td>WT</td>
            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                <td>PCS</td>
                <td>WT</td>
            @endif
            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                <td>PCS</td>
                <td>WT </td>
            @endif
            <td> Weight</td>

        </tr>

        <tr>
            <td></td>
            <td></td>
            @if (!empty($outbound_pairing_flight))
                @php
                    $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                    $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                @endphp
                <td>DL TIME</td>
                <td style="color: red;">{{ $totalDelayFormatted }}</td>
            @else
                @php
                    $totalDelaySeconds = $delay_codes->sum('delay_date') * 60;
                    $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                @endphp
                <td>DL TIME</td>
                <td style="color: red;">{{ $totalDelayFormatted }}</td>
            @endif


            {{-- PAYLOAD DATA PCS/WT --}}
            <td></td>
            <td>
                {{ $flight->cargo_pcs == 0 ? '-' : $flight->cargo_pcs }}
            </td>
            <td>
                {{ $flight->cargo == 0 ? '-' : $flight->cargo }}
            </td>
            <td>
                {{ $flight->baggage_pcs == 0 ? '-' : $flight->baggage_pcs }}
            </td>
            <td>
                {{ $flight->baggage == 0 ? '-' : $flight->baggage }}
            </td>
            <td>
                {{ $flight->mail_pcs == 0 ? '-' : $flight->mail_pcs }}
            </td>
            <td>
                {{ $flight->mail == 0 ? '-' : $flight->mail }}
            </td>
            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                <td>
                    {{ $flight->eic_pcs == 0 ? '-' : $flight->eic_pcs }}
                </td>

                <td>
                    {{ $flight->eic == 0 ? '-' : $flight->eic }}
                </td>
            @endif

            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                <td>
                    {{ $flight->transit_pcs ?? '' }}
                </td>
                <td>
                    {{ $flight->transit ?? '' }}
                </td>
            @endif
            <td>
                @php
                    $cargo = $flight->cargo ?? '';
                    $baggage = $flight->baggage ?? '';
                    $mail = $flight->mail ?? '';
                    $eic = $flight->eic ?? '';
                    $transit = $flight->transit ?? '';

                    // Calculate total
                    $total =
                        (float) str_replace(',', '', $cargo) +
                        (float) str_replace(',', '', $baggage) +
                        (float) str_replace(',', '', $mail) +
                        (float) str_replace(',', '', $eic) +
                        (float) str_replace(',', '', $transit);

                    // Format total with commas
                    $formatted_total = $total > 0 ? number_format($total) : '';
                @endphp

                {{ $formatted_total }}
            </td>
        </tr>



    </tbody>
</table>
<table>
    <thead>
        <tr>
            <th colspan="4"> <strong>PTS</strong></th>
            <th></th>
            <th colspan="4"> <strong>STAFF</strong></th>
        </tr>
    </thead>
    @php
        $sortedStaffs = $staffs
            ->map(function ($staff) {
                $airline_sla = \App\Models\Admin\AirlineSlaService::where('id', $staff->service_id)->first();

                return [
                    'staff' => $staff,
                    'abbr' => $airline_sla ? $airline_sla->abbr : '',
                    'employees' => \App\Models\HRM\RosterServiceClient::where('roster_service_id', $staff->id)
                        ->where('is_active', 1)
                        ->where('sla_id', $staff->service_id)
                        ->pluck('employee_id')
                        ->map(
                            fn($id) => \App\Models\HRM\Employee::find($id)?->first_name .
                                ' ' .
                                \App\Models\HRM\Employee::find($id)?->last_name,
                        ),

                    'employee_count' => \App\Models\HRM\RosterServiceClient::where('roster_service_id', $staff->id)
                        ->where('is_active', 1)
                        ->count(),
                ];
            })
            ->sortBy('abbr'); // Sorting by abbreviation (A to Z)
    @endphp
    <tbody>
        <tr>
            {{-- ACTUAL GROUND TIME --}}
            <td colspan="2">Actual Ground Time</td>
            <td colspan="2">
                {{ $totalTimeOnLand }}
            </td>

            <td></td>
            {{-- STAFF NAME --}}

            @foreach ($sortedStaffs as $data)
                <td colspan="2">{{ $data['abbr'] }}</td>
            @endforeach

        </tr>




        @if (!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board))
            <tr>
                <td colspan="2">Cleaning</td>
                <td colspan="2">
                    {{ $totalCleaningTime }}
                </td>
                <td></td>
                @foreach ($sortedStaffs as $data)
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="2">{{ $data['employees']->implode(', ') }}</td>
                    @else
                        <td colspan="2">{{ $data['employee_count'] }}</td>
                    @endif
                @endforeach
            </tr>
        @else
            <td colspan="5">></td>
            @foreach ($sortedStaffs as $data)
                <td colspan="2">{{ $data['abbr'] }}</td>
            @endforeach
        @endif

        @if (!empty($pts->boarding_start_time) || !empty($pts->last_pax_boarding_at_gate))
            <tr>
                <td colspan="2">Boarding</td>
                <td colspan="2">
                    {{ $totalBoardingTime }}
                </td>
            </tr>
        @endif

        @if (!empty($pts->fueling_start) || !empty($pts->fueling_completed))
            <tr>
                <td colspan="2">Fueling</td>
                <td colspan="2">
                    {{ $totalFuelingTime }}
                </td>
            </tr>
        @endif

        @if (!empty($pts->first_bag_loaded) || !empty($pts->last_bag_loaded))
            <tr>
                <td colspan="2">Cargo/Baggage Loading</td>
                <td colspan="2">
                    {{ $totalLoadingTime }}
                </td>
            </tr>
        @endif

        @if (!empty($pts->first_bag_offloaded) || !empty($pts->last_bag_offloaded))
            <tr>
                <td colspan="2">Cargo/Baggage Unloading</td>
                <td colspan="2">
                    {{ $totalUnloadingTime }}
                </td>
            </tr>
        @endif

        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
            <tr>
                <td colspan="2">Catering</td>
                <td colspan="2">
                    {{ $totalCateringTime }}
                </td>
            </tr>
        @endif
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th colspan="12">
               <strong>FHR Details</strong> 
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fhr as $record)
        <tr>
            <td colspan="12">
                <strong><label>{{ $record->name }}</label></strong>
            </td>
        </tr>
        
        @php
            // Split text into chunks of approx 100 characters (adjust as needed)
            $chunks = str_split($record->value, 125);
        @endphp

        @foreach ($chunks as $chunk)
        <tr>
            <td colspan="12">
                <textarea style="width: 100%; height: auto; min-height: 50px; white-space: pre-wrap;">{{ $chunk }}</textarea>
            </td>
        </tr>
        @endforeach

        @endforeach
    </tbody>
</table>
