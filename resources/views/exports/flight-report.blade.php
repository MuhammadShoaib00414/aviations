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
            <th colspan="15" style="font-size: 16px; text-align:center;"><strong>Flight Handling Report (FHR)</strong>
            </th>
        </tr>
        <tr></tr>
        <tr>
            <th colspan="3"></th>
            <th colspan="1" style="text-align: right">Flight No:</th>
            <td><strong>{{ $flight->flight_info }}</strong></td>
            <th colspan="2" style="text-align: right">Date:</th>
            <td colspan="2">
                <strong>{{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}</strong>
            </td>
            <th colspan="2" style="text-align: right">Airport</th>
            <td colspan="2"><strong>{{ $flight->departureAirport->iata_code ?? '' }}</strong></td>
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
            <th></th>
            <th colspan="4" style="text-align: center"><Strong>FLIGHT INFORMATION</Strong></th>
            <th></th>
            <th colspan="7" style="text-align: center">
                <strong>PASSENGER INFORMATION</strong>
            </th>
        </tr>


        <tr>
            <th></th>
            @if (!empty($airline_operation_type))
                @if ($airline_operation_type === 'hub_operations')
                    <th colspan="4" style="text-align: center;"><strong>Hub Operation</strong></th>
                @elseif($airline_operation_type === 'turnaround')
                    <th colspan="4" style="text-align: center;"><strong>Turnaround</strong></th>
                @endif
            @elseif (!empty($inbound_pairing_flight) || !empty($outbound_pairing_flight))
                <th colspan="4" style="text-align: center;"><strong>Turnaround</strong></th>
            @else
                <th colspan="4" style="text-align: center;"><strong>Departure</strong></th>
            @endif
            <th></th>
            <th colspan="2"></th>
            {{-- FLIGHT PAX CAPACITY DETAILS START --}}
            @if ($flight->capacity_f != null)
                <td style="text-align: center;">
                    <strong>F</strong>
                </td>
            @else
                <td></td>
            @endif

            @if ($flight->capacity_j != null)
                <td style="text-align: center;">
                    <strong>J</strong>
                </td>
            @elseif ($flight->capacity_c != null)
                <td style="text-align: center;">
                    <strong>C</strong>
                </td>
            @endif

            @if ($flight->capacity_m != null)
                <td style="text-align: center;"><strong>M</strong></td>
            @elseif($flight->capacity_y != null)
                <td style="text-align: center;"><strong>Y</strong></td>
            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                <td style="text-align: center;"><strong>Y</strong></td>
            @else
                <td>
                </td>
            @endif

            @if ($flight->capacity_s != null)
                <td style="text-align: center;">
                    <strong>S</strong>
                </td>
            @elseif ($flight->capacity_w != null)
                <td style="text-align: center;">
                    <strong>W</strong>
                </td>
            @else
                @if (empty($flight->pax_jmp_actual))
                    <td></td>
                @endif
            @endif



            @if (
                !empty($flight->capacity_f) ||
                    !empty($flight->capacity_j) ||
                    !empty($flight->capacity_c) ||
                    !empty($flight->capacity_s) ||
                    !empty($flight->capacity_w) ||
                    !empty($flight->capacity_m) ||
                    !empty($flight->capacity_y))
                <td style="text-align: center;">
                    <strong>Total</strong>
                </td>
                <td style="text-align: center;">
                    <strong>INF</strong>
                </td>
                @if (!empty($flight->pax_jmp_actual))
                    <td style="text-align: center;">
                        <strong>JMP</strong>
                    </td>
                @endif
            @endif

        </tr>


        <tr>
            <th></th>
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

            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif

            <th></th>



            {{-- CONFIGURATION DETAILS START --}}
            <th colspan="2">Configuration</th>

            {{-- CAPACITY F --}}
            @if ($flight->capacity_f != null)
                <td style="text-align: center;">{{ $flight_details['flight']['capacity_f'] }}</td>
            @else
                <td></td>
            @endif

            {{-- CAPACITY J --}}
            @if (!empty($flight->capacity_j))
                <td style="text-align: center;">{{ $flight_details['flight']['capacity_j'] }}</td>

                {{-- CAPACITY C --}}
            @elseif (!empty($flight->capacity_c))
                <td style="text-align: center;">{{ $flight_details['flight']['capacity_c'] }}</td>
            @endif


            {{-- CAPACITY M --}}
            @if ($flight->capacity_m != null)
                <td style="text-align: center;">
                    {{ $flight_details['flight']['capacity_m'] }}
                </td>
                {{-- CAPACITY Y --}}
            @elseif ($flight->capacity_y != null)
                <td style="text-align: center;">
                    {{ $flight_details['flight']['capacity_y'] }}
                </td>
            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                <td style="text-align: center;">
                    {{ $flight_details['flight']['capacity_y'] }}
                </td>
            @else
                <td>
                </td>
            @endif
            {{-- CAPACITY S --}}
            @if ($flight->capacity_s != null)
                <td style="text-align: center;">
                    {{ $flight_details['flight']['capacity_s'] }}
                </td>
                {{-- CAPACITY W --}}
            @elseif ($flight->capacity_w != null)
                <td style="text-align: center;">
                    {{ $flight_details['flight']['capacity_w'] }}
                </td>
            @else
                @if (empty($flight->pax_jmp_actual))
                    <td></td>
                @endif
            @endif
            <td style="text-align: center;">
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
            <th></th>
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
            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            <td></td>
            {{-- BOOKED PAX START --}}
            <td colspan="2">Booked Pax</td>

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
                    <td style="text-align: center;">
                        {{ $flight->pax_a_booked ?? '' }}
                    </td>
                @else
                    <td></td>
                @endif
                {{-- CAPACITY J/C --}}

                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                    <td style="text-align: center;">
                        {{ $flight->pax_c_booked ?? '' }}
                    </td>
                @endif
                {{-- CAPACITY M/Y --}}
                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                    <td style="text-align: center;">
                        {{ $flight->pax_y_booked ?? '' }}
                    </td>
                @endif
                {{-- CAPACITY S/W --}}
                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                    <td style="text-align: center;">
                        {{ $flight->pax_w_booked ?? '' }}
                    </td>
                @else
                @endif



                {{-- CAPACITY TOTAL --}}

                <td style="text-align: center;">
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
                <td style="text-align: center;">
                    {{ $flight->pax_inf_booked ?? '' }}
                </td>
                @if ($flight->pax_jmp_actual != null)
                    <td></td>
                @endif
            @endif
        </tr>

        <tr>
            <th></th>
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
            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            <td></td>

            {{-- ACTUAL PAX START --}}
            <td colspan="2">Actual Pax</td>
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
                    <td style="text-align: center;">
                        {{ $flight->pax_a_actual ?? '' }}
                    </td>
                @else
                    <td></td>
                @endif

                {{-- ACTUAL CAPACITY J/C --}}
                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                    <td style="text-align: center;">
                        {{ $flight->pax_c_actual ?? '' }}
                    </td>
                @endif
                {{-- ACTUAL CAPACITY M/Y --}}
                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                    <td style="text-align: center;">
                        {{ $flight->pax_y_actual ?? '' }}
                    </td>
                @endif
                {{-- ACTUAL CAPACITY S/W --}}
                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                    <td style="text-align: center;">
                        {{ $flight->pax_w_actual ?? '' }}
                    </td>
                @else
                    @if (empty($flight->pax_jmp_actual))
                        <td></td>
                    @endif
                @endif



                <td style="text-align: center;">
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
                <td style="text-align: center;">
                    {{ $flight->pax_inf_actual == 0 ? '-' : $flight->pax_inf_actual }}
                </td>
                @if ($flight->pax_jmp_actual != null)
                    <td style="text-align: center;">
                        {{ $flight->pax_jmp_actual ?? '' }}
                    </td>
                @endif
            @endif
        </tr>


        <tr>
            <th></th>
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
            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
        </tr>


        <tr>
            <th></th>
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
                        @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            {{-- STD CONDITION END --}}
            <td></td>
            <td><strong>Payload</strong></td>

        </tr>

        <tr>
            <th></th>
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
            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            {{-- Payload STARTS --}}
            <td></td>

        </tr>

        <tr>
            <th></th>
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
                        @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            {{-- ABN OUTBOUND CONDITION END --}}

            {{-- PAYLOAD DATA --}}
            <td></td>
            <td colspan="2" style="text-align: center; text-decoration: underline;">Cargo</td>
            <td colspan="2" style="text-align: center; text-decoration: underline;">Baggage</td>
            <td colspan="2" style="text-align: center; text-decoration: underline;">Mail</td>
            @if (!empty($flight->eic))
                <td colspan="1" style="text-align: center; text-decoration: underline;">EIC</td>
            @endif
            @if (!empty($flight->transit))
                <td colspan="1" style="text-align: center; text-decoration: underline;">Transit</td>
            @endif

            <td style="text-align: center; text-decoration: underline;" colspan="2">Total</td>
        </tr>

        <tr>
            <th></th>
            {{-- ARRIVAL DELAY INBOUND CONDITION START --}}
            @if (!empty($inbound_pairing_flight))
                @php
                    $sta = $flight_inbound->sta ? \Carbon\Carbon::parse($flight_inbound->sta) : null;
                    $ata = $flight_inbound->ata ? \Carbon\Carbon::parse($flight_inbound->ata) : null;

                    $totalDelayFormatted = '';

                    if ($sta && $ata) {
                        $differenceInMinutes = $ata->diffInMinutes($sta, false); // false gives signed diff

                        $hours = floor(abs($differenceInMinutes) / 60);
                        $minutes = abs($differenceInMinutes) % 60;

                        $sign = $differenceInMinutes > 0 ? '-' : '';

                        $totalDelayFormatted = $sign . sprintf('%02d:%02d', $hours, $minutes);
                    }
                    // $totalDelaySeconds = $delay_codes->sum('delay_date') * 60;
                    // $totalDelayFormatted = $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                    $isDelayed = !empty($totalDelayFormatted) && str_starts_with($totalDelayFormatted, '-') === false;
                @endphp
                @if (!empty($totalDelayFormatted))
                    <td> Arrival Delay</td>
                    <td style="{{ $isDelayed ? 'color: red' : '' }}">{{ $totalDelayFormatted }}</td>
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
            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            <td></td>
            {{-- PAYLOAD DATA --}}
            <td style="text-align: center;">PCS</td>
            <td style="text-align: center;">WT</td>
            <td style="text-align: center;">PCS</td>
            <td style="text-align: center;">WT </td>
            <td style="text-align: center;">PCS</td>
            <td style="text-align: center;">WT</td>
            @if (!empty($flight->eic))
                {{-- <td style="text-align: center;">PCS</td> --}}
                <td style="text-align: center;">WT</td>
            @endif
            @if (!empty($flight->transit))
                {{-- <td style="text-align: center;">PCS</td> --}}
                <td style="text-align: center;">WT </td>
            @endif
            <td style="text-align: center;" colspan="2"> WT</td>

        </tr>

        <tr>
            @if (!empty($inbound_pairing_flight))
            <th></th>
            <td></td>
            @endif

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

            @if (empty($inbound_pairing_flight) || empty($outbound_pairing_flight))
                <th></th>
                <th></th>
            @endif
            {{-- PAYLOAD DATA PCS/WT --}}
            <td></td>
            <td style="text-align: center;">
                {{ $flight->cargo_pcs == 0 ? '-' : $flight->cargo_pcs }}
            </td>
            <td style="text-align: center;">
                {{ $flight->cargo == 0 ? '-' : $flight->cargo }}
            </td>
            <td style="text-align: center;">
                {{ $flight->baggage_pcs == 0 ? '-' : $flight->baggage_pcs }}
            </td>
            <td style="text-align: center;">
                {{ $flight->baggage == 0 ? '-' : $flight->baggage }}
            </td>
            <td style="text-align: center;">
                {{ $flight->mail_pcs == 0 ? '-' : $flight->mail_pcs }}
            </td>
            <td style="text-align: center;">
                {{ $flight->mail == 0 ? '-' : $flight->mail }}
            </td>
            @if (!empty($flight->eic))
                {{-- <td style="text-align: center;">
                    {{ $flight->eic_pcs == 0 ? '-' : $flight->eic_pcs }}
                </td> --}}

                <td style="text-align: center;">
                    {{ $flight->eic == 0 ? '-' : $flight->eic }}
                </td>
            @endif

            @if (!empty($flight->transit))
                {{-- <td style="text-align: center;">
                    {{ $flight->transit_pcs ?? '' }}
                </td> --}}
                <td style="text-align: center;">
                    {{ $flight->transit ?? '' }}
                </td>
            @endif
            <td style="text-align: center;" colspan="2">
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
            <th></th>
            <th colspan="4" style="text-align: center"> <strong>PTS</strong></th>
            <th></th>
            <th colspan="7" style="text-align: center"> <strong>STAFF</strong></th>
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
        @php
            // Count PTS values that are not empty
            $ptsFields = [
                'clearners_on_board',
                'boarding_start_time',
                'fueling_start',
                'first_bag_loaded',
                'first_bag_offloaded',
                'catering_start',
            ];

            $ptsCount = 0;
            if (isset($pts)) {
                foreach ($ptsFields as $field) {
                    if (!empty($pts->$field)) {
                        $ptsCount++;
                    }
                }
            }

            // Count staff rows
            $staffCount = isset($sortedStaffs) ? $sortedStaffs->count() : 0;

            // Take the greater of the two
            $maxOfTwo = max($ptsCount, $staffCount);

            // Check if filler rows are needed
            $fillerRowsNeeded = $maxOfTwo < 3 ? 3 - $maxOfTwo : 0;
        @endphp
        <tr>
            <th></th>
            {{-- ACTUAL GROUND TIME --}}
            <td colspan="2">Actual Ground Time</td>
            <td colspan="2" style="text-align: center;">
                {{ $totalTimeOnLand }}
            </td>

            <td></td>
            {{-- STAFF NAME --}}

            @if (!empty($sortedStaffs) && isset($sortedStaffs[0]))
                <td colspan="1" style=" white-space:normal; word-wrap:break-word;">
                    {{ $sortedStaffs[0]['abbr'] }}</td>
                @if (isset($staff_option) && $staff_option->field_name === 'name')
                    <td colspan="1" style="text-align: center; white-space:normal; word-wrap:break-word; ">
                        {{ $sortedStaffs[0]['employee_count'] }}</td>
                    <td colspan="5" style="white-space:normal; word-wrap:break-word;">
                        {{ $sortedStaffs[0]['employees']->implode(' , ') }}
                    </td>
                @else
                    <td colspan="5">{{ $sortedStaffs[0]['employee_count'] }}</td>
                @endif
            @endif

        </tr>




        @if ((isset($pts) && !empty($pts->clearners_on_board)) || !empty($pts->clearners_off_board))
            <tr>
                <th></th>
                <td colspan="2">Cleaning</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalCleaningTime }}
                </td>
                <td></td>
                {{-- @foreach ($sortedStaffs as $data)
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="2">{{ $data['employees']->implode(', ') }}</td>
                    @else
                        <td colspan="2">{{ $data['employee_count'] }}</td>
                    @endif
                @endforeach --}}
                @if (!empty($sortedStaffs) && isset($sortedStaffs[1]))
                    <td colspan="1">{{ $sortedStaffs[1]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[1]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[1]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[1]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            <td colspan="5"></td>
            @if (!empty($sortedStaffs) && isset($sortedStaffs[1]))
                <td colspan="1">{{ $sortedStaffs[1]['abbr'] }}</td>
                @if (isset($staff_option) && $staff_option->field_name === 'name')
                    <td colspan="1" style="text-align: center">{{ $sortedStaffs[1]['employee_count'] }}</td>
                    <td colspan="5">{{ $sortedStaffs[1]['employees']->implode(' , ') }}</td>
                @else
                    <td colspan="5">{{ $sortedStaffs[1]['employee_count'] }}</td>
                @endif
            @endif
        @endif

        @if ((isset($pts) && !empty($pts->boarding_start_time)) || !empty($pts->last_pax_boarding_at_gate))
            <tr>
                <th></th>
                <td colspan="2">Boarding</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalBoardingTime }}
                </td>
                <td></td>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[2]))
                    <td colspan="1">{{ $sortedStaffs[2]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[2]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[2]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[2]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            @if (!empty($sortedStaffs) && isset($sortedStaffs[2]))
                <tr>
                    <td colspan="6"></td>
                    <td colspan="1">{{ $sortedStaffs[2]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[2]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[2]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[2]['employee_count'] }}</td>
                    @endif
                </tr>
            @endif
        @endif

        @if ((isset($pts) && !empty($pts->fueling_start)) || !empty($pts->fueling_completed))
            <tr>
                <th></th>
                <td colspan="2">Fueling</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalFuelingTime }}
                </td>
                <td></td>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[3]))
                    <td colspan="1">{{ $sortedStaffs[3]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[3]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[3]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[3]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            @if (!empty($sortedStaffs) && isset($sortedStaffs[3]))
                <tr>
                    <td colspan="1">{{ $sortedStaffs[3]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[3]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[3]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[3]['employee_count'] }}</td>
                    @endif
                </tr>
            @endif
        @endif

        @if ((isset($pts) && !empty($pts->first_bag_loaded)) || !empty($pts->last_bag_loaded))
            <tr>
                <th></th>
                <td colspan="2">Cargo/Baggage Loading</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalLoadingTime }}
                </td>
                <td></td>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[4]))
                    <td colspan="1">{{ $sortedStaffs[4]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[4]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[4]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[4]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            @if (!empty($sortedStaffs) && isset($sortedStaffs[4]))
                <td colspan="2">{{ $sortedStaffs[4]['abbr'] }}</td>
                @if (isset($staff_option) && $staff_option->field_name === 'name')
                    <td colspan="9">{{ $sortedStaffs[4]['employees']->implode(' , ') }}</td>
                @else
                    <td colspan="9">{{ $sortedStaffs[4]['employee_count'] }}</td>
                @endif
            @endif
        @endif

        @if ((isset($pts) && !empty($pts->first_bag_offloaded)) || !empty($pts->last_bag_offloaded))
            <tr>
                <th></th>
                <td colspan="2">Cargo/Baggage Unloading</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalUnloadingTime }}
                </td>
                <td></td>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[5]))
                    <td colspan="1">{{ $sortedStaffs[5]['abbr'] }}</td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[5]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[5]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[5]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            @if (!empty($sortedStaffs) && isset($sortedStaffs[5]))
                <td colspan="1">{{ $sortedStaffs[5]['abbr'] }}</td>
                @if (isset($staff_option) && $staff_option->field_name === 'name')
                    <td colspan="1" style="text-align: center">{{ $sortedStaffs[5]['employee_count'] }}</td>
                    <td colspan="5">{{ $sortedStaffs[5]['employees']->implode(' , ') }}</td>
                @else
                    <td colspan="5">{{ $sortedStaffs[5]['employee_count'] }}</td>
                @endif
            @endif
        @endif

        @if ((isset($pts) && !empty($pts->catering_start)) || !empty($pts->catering_end))
            <tr>
                <th></th>
                <td colspan="2">Catering</td>
                <td colspan="2" style="text-align: center;">
                    {{ $totalCateringTime }}
                </td>
                <td></td>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[6]))
                    <td colspan="1"><strong>{{ $sortedStaffs[6]['abbr'] }}</strong></td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[6]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[6]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[6]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
        @else
            <tr>
                <th></th>
                @if (!empty($sortedStaffs) && isset($sortedStaffs[6]))
                    <td colspan="4"></td>
                    <td></td>
                    <td colspan="1"><strong>{{ $sortedStaffs[6]['abbr'] }}</strong></td>
                    @if (isset($staff_option) && $staff_option->field_name === 'name')
                        <td colspan="1" style="text-align: center">{{ $sortedStaffs[6]['employee_count'] }}</td>
                        <td colspan="5">{{ $sortedStaffs[6]['employees']->implode(' , ') }}</td>
                    @else
                        <td colspan="5">{{ $sortedStaffs[6]['employee_count'] }}</td>
                    @endif
                @endif
            </tr>
            @for ($i = 0; $i < $fillerRowsNeeded; $i++)
                <tr>
                    <td colspan="12" style="text-align: center; color: #999;">&nbsp;</td>
                </tr>
            @endfor
        @endif
    </tbody>
</table>

<table>
    @php
        $checkinandBording = [
            'ckin_open',
            'ckin_closed',
            'gate_open',
            'crew_at_gate',
            'boarding_start_time',
            'pre_boarding_started',
            'first_pax_on_board',
            'last_pax_on_board',
            'first_pax_boarding_at_gate',
            'last_pax_boarding_at_gate',
        ];

        $checkinBoardingCount = 0;
        if (isset($pts)) {
            foreach ($checkinandBording as $field) {
                if (!empty($pts->$field)) {
                    $checkinBoardingCount++;
                }
            }
        }
        if ($checkinBoardingCount == 0) {
            $checkinRows = 4;
        } else {
            $checkinRows = 0;
        }
    @endphp
    <thead>
        <tr>
            <th></th>
            <th colspan="4" style="text-align: center"><strong>Other</strong></th>
            <th></th>
            <th colspan="7" style="text-align: center"><strong>Check-In &amp; Boarding</strong></th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th></th>
            @if (!empty($pts->mhb_ahl) || !empty($pts->mhb_ahl) || !empty($pts->mhb_dhr))
                <td colspan="1"><strong>MHB</strong></td>
            @else
                <td colspan="1"></td>
            @endif
            @if (!empty($pts->mhb_ahl))
                <td>AHL</td>
                {{-- <td>{{ $pts->mhb_ahl }}</td> --}}
            @else
                <td colspan="2"></td>
            @endif
            @if (!empty($pts->mhb_ohd))
                <td>OHD</td>
            @else
                <td colspan="1"></td>
            @endif
            @if (!empty($pts->mhb_dhr))
                <td>DPR</td>
                {{-- <td>{{ $pts->mhb_dhr }}</td> --}}
            @else
                <td colspan="1"></td>
            @endif

            @php
                $closedckin = '';
            @endphp
            <td></td>
            @if (!empty($pts->ckin_open) || !empty($pts->ckin_closed))
                <td colspan="2">Check-In</td>
                @if (!empty($pts->ckin_open))
                    <td colspan="4">CKIN Open</td>
                    <td></td>
                    <td>{{ $pts->ckin_open ? date('H:i', strtotime($pts->ckin_open)) : '' }}</td>
                @elseif(!empty($pts->ckin_closed))
                    @php
                        $closedckin = $pts->ckin_closed;
                    @endphp
                    <td colspan="4">CKIN Closed</td>
                    <td colspan="2"></td>
                    <td> {{ $pts->ckin_closed ? date('H:i', strtotime($pts->ckin_closed)) : '' }}</td>
                @endif
            @endif

        </tr>

        <tr>
            <th></th>
            <th></th>
            @if (!empty($pts->mhb_ahl))
                <td style="text-align: left">{{ $pts->mhb_ahl }}</td>
            @else
                <td></td>
            @endif

            @if (!empty($pts->mhb_ohd))
                <td style="text-align: left">{{ $pts->mhb_ohd }}</td>
            @else
                <td colspan="1"></td>
            @endif
            @if (!empty($pts->mhb_dhr))
                <td style="text-align: left">{{ $pts->mhb_dhr }}</td>
            @else
                <td colspan="1"></td>
            @endif

            <td></td>
            @if (!empty($pts->ckin_closed) && !$closedckin)
                <td colspan="2"></td>
                @if (!empty($pts->ckin_closed))
                    <td colspan="4">CKIN Closed</td>
                    <td colspan="1"></td>
                    <td> {{ $pts->ckin_closed ? date('H:i', strtotime($pts->ckin_closed)) : '' }}</td>
                @endif
            @endif
        </tr>

        <tr>
            <th></th>
            {{-- @if (!empty($pts->mhb_dhr))
                <td colspan="2"></td>
                <td>DPR</td>
                <td>{{ $pts->mhb_dhr }}</td>
            @else
                <td colspan="2"></td>
                <td colspan="2"></td>
            @endif --}}
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            @if (!empty($pts->gate_open) || !empty($pts->crew_at_gate))
                <td colspan="2">GATE</td>

                @if (!empty($flight->gate))
                    <td colspan="4"> Boarding Gate</td>
                    <td colspan="1"></td>
                    <td> {{ $flight->gate }} </td>
                @endif
            @endif

        </tr>

        @if (!empty($pts->gate_open))
            <tr>
                <th></th>
                <td></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="2"></td>
                <td colspan="4">Gate Open</td>
                <td colspan="1"></td>
                <td>{{ date('H:i', strtotime($pts->gate_open)) }}</td>
            </tr>
        @endif

        @if (!empty($pts->crew_at_gate))
            <tr>
                <th></th>
                <td colspan="4"></td>
                <td></td>
                <td colspan="2"></td>
                <td colspan="4">Crew At Gate</td>
                <td colspan="1"></td>
                <td>{{ date('H:i', strtotime($pts->crew_at_gate)) }}</td>
            </tr>
        @endif

        @if (!empty($pts->boarding_start_time) || !empty($pts->pre_boarding_started))
            <tr>
                <th></th>
                <td colspan="4"></td>
                <td></td>
                <td colspan="2">Boarding</td>

                @if (!empty($pts->boarding_start_time))
                    <td colspan="4">Boarding Start Time</td>
                    <td colspan="1"></td>

                    <td>{{ $pts->boarding_start_time ? date('H:i', strtotime($pts->boarding_start_time)) : '' }}</td>
                @endif
            </tr>
        @endif

        @if (!empty($pts->boarding_start_time) || !empty($pts->pre_boarding_started))
            <tr>
                <th></th>
                <td colspan="4"></td>
                <td></td>
                <td colspan="2"></td>
                @if (!empty($pts->pre_boarding_started))
                    <td colspan="4">Pre-Boarding Started</td>
                    <td colspan="1"></td>

                    <td>{{ $pts->pre_boarding_started ? date('H:i', strtotime($pts->pre_boarding_started)) : '' }}
                    </td>
                @endif
            </tr>
        @endif

        @if (
            !empty($pts->first_pax_on_board) ||
                !empty($pts->last_pax_on_board) ||
                !empty($pts->first_pax_boarding_at_gate) ||
                !empty($pts->last_pax_boarding_at_gate))
            <tr>
                <th></th>
                <td colspan="4"></td>
                <td></td>
                <td colspan="2"> PAX</td>
                @if (!empty($pts->first_pax_boarding_at_gate))
                    <td colspan="4"> 1st PAX Boarded At Gate</td>
                    <td colspan="1"></td>
                    <td>{{ $pts && $pts->first_pax_boarding_at_gate ? date('H:i', strtotime($pts->first_pax_boarding_at_gate)) : '' }}
                    </td>
                @endif
            </tr>
            @if (!empty($pts->last_pax_boarding_at_gate))
                <tr>
                    <th></th>
                    <td colspan="4"></td>
                    <td></td>
                    <td colspan="2"></td>
                    <td colspan="4">Last PAX Boarded At Gate</td>
                    <td colspan="1"></td>
                    <td>{{ $pts && $pts->last_pax_boarding_at_gate ? date('H:i', strtotime($pts->last_pax_boarding_at_gate)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->first_pax_on_board))
                <tr>
                    <th></th>
                    <td colspan="4"></td>
                    <td></td>
                    <td colspan="2"></td>
                    <td colspan="4">1st PAX On Borad</td>
                    <td colspan="1"></td>
                    <td>{{ $pts && $pts->first_pax_on_board ? date('H:i', strtotime($pts->first_pax_on_board)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->last_pax_on_board))
                <tr>
                    <th></th>
                    <td colspan="4"></td>
                    <td></td>
                    <td colspan="2"></td>
                    <td colspan="4">Last PAX On Borad</td>
                    <td colspan="1"></td>
                    <td>{{ $pts && $pts->last_pax_on_board ? date('H:i', strtotime($pts->last_pax_on_board)) : '' }}
                    </td>
                </tr>
            @endif
        @endif
        @for ($i = 0; $i < $checkinRows; $i++)
            <tr>
                <td colspan="12" style="text-align: center; color: #999;">&nbsp;</td>
            </tr>
        @endfor
    </tbody>
</table>

<table>
    @php
        $ramp_fields = [
            'jetway_steps',
            'jetway_on',
            'back_steps_used',
            'jetway_steps_off',
            'first_pax_off',
            'last_pax_off',
            'clearners_on_board',
            'clearners_off_board',
            'fueling_start',
            'fueling_completed',
            'first_bag_loaded',
            'last_bag_loaded',
            'last_bag_offloaded',
            'bag_search_started',
            'bag_search_finished',
            'cabin_bags_at_checkin',
            'cabin_bags_at_gate',
            'gate_bags_collects_by_loading_team',
            'catering_start',
            'catering_end',
            'all_doors_closed',
            'tug_connected',
            'final_walk_around',
            'pilot_headset',
            'ready_to_go',
            'pushback',
            'loadsheet_on_board',
        ];

        $ramp_count = 0; // Changed variable name from $ramp to $ramp_count
        if (isset($pts)) {
            foreach ($ramp_fields as $field) {
                if (!empty($pts->$field)) {
                    $ramp_count++;
                }
            }
        }
        if ($ramp_count == 0) {
            $rampinRows = 10;
        } else {
            $rampinRows = 0;
        }
    @endphp
    <thead>
        <tr></tr>
        <tr>
            <th></th>
            <th colspan="4" style="text-align: center"><strong>RAMP</strong></th>
            <th></th>
            <th colspan="7" style="text-align: center"><strong>Graph</strong></th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($trc->before_arrival) || !empty($trc->before_departure) || !empty($trc->after_departure))
            <tr>
                <th></th>
                <td>F.O.D.</td>

                @if (!empty($trc->before_arrival))
                    <td colspan="2">Before Arrival</td>
                    <td>{{ date('H:i', strtotime($trc->before_arrival)) }}</td>
                @endif
            </tr>

            @if (!empty($trc->before_departure))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Before Departure</td>
                    <td>{{ date('H:i', strtotime($trc->before_departure)) }}</td>
                </tr>
            @endif

            @if (!empty($trc->after_departure))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">After Departure</td>
                    <td>{{ date('H:i', strtotime($trc->after_departure)) }}</td>
                </tr>
            @endif
        @endif

        {{-- JETWAY --}}

        @if (
            !empty($pts->jetway_steps) ||
                !empty($pts->jetway_on) ||
                !empty($pts->back_steps_used) ||
                !empty($pts->jetway_steps_off))
            <tr>
                <th></th>
                <td>Jetway</td>
                @if (!empty($pts->jetway_steps))
                    <td colspan="2">Jetway / Steps</td>
                    <td>{{ $pts->jetway_steps }}</td>
                @endif
            </tr>


            @if (!empty($pts->jetway_on))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Jetway On</td>
                    <td>{{ date('H:i', strtotime($pts->jetway_on)) }}</td>
                </tr>
            @endif


            @if (!empty($pts->back_steps_used))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Back Steps Used</td>
                    <td>{{ $pts->back_steps_used }}</td>
                </tr>
            @endif


            @if (!empty($pts->jetway_steps_off))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2"> Jetway/Steps Off</td>
                    <td>{{ date('H:i', strtotime($pts->jetway_steps_off)) }}</td>
                </tr>
            @endif

        @endif

        {{-- PAX --}}
        @if (!empty($pts->first_pax_off) || !empty($pts->last_pax_off))
            <tr>
                <th></th>
                <td>PAX</td>

                @if (!empty($pts->first_pax_off))
                    <td colspan="2">First PAX Off</td>
                    <td>{{ $pts && $pts->first_pax_off ? date('H:i', strtotime($pts->first_pax_off)) : '' }}</td>
                @endif

            </tr>

            @if (!empty($pts->last_pax_off))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Last PAX Off</td>
                    <td>{{ $pts && $pts->last_pax_off ? date('H:i', strtotime($pts->last_pax_off)) : '' }}</td>
                </tr>
            @endif
        @endif
        {{-- PAX End --}}

        {{-- Cleaning --}}
        @if (!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board))
            <tr>
                <th></th>
                <td>Cleaning</td>
                @if (!empty($pts->clearners_on_board))
                    <td colspan="2">Clearners On Board</td>
                    <td> {{ $pts && $pts->clearners_on_board ? date('H:i', strtotime($pts->clearners_on_board)) : '' }}
                    </td>
                @endif

            </tr>

            @if (!empty($pts->clearners_off_board))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Cleaners Off</td>
                    <td>{{ $pts && $pts->clearners_off_board ? date('H:i', strtotime($pts->clearners_off_board)) : '' }}
                    </td>
                </tr>
            @endif
        @endif
        {{-- Cleaning End --}}

        {{-- Fueling --}}
        @if (!empty($pts->fueling_start) || !empty($pts->fueling_completed))
            <tr>
                <th></th>
                <td>Fueling</td>
                @if (!empty($pts->fueling_start))
                    <td colspan="2">Started</td>
                    <td>{{ date('H:i', strtotime($pts->fueling_start)) }}</td>
                @endif

            </tr>

            @if (!empty($pts->fueling_completed))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Completed</td>
                    <td>{{ date('H:i', strtotime($pts->fueling_completed)) }}</td>
                </tr>
            @endif
        @endif
        {{-- Fueling End --}}


        {{-- BAGGAGE --}}
        @if (
            !empty($pts->first_bag_loaded) ||
                !empty($pts->last_bag_loaded) ||
                !empty($pts->first_bag_offloaded) ||
                !empty($pts->last_bag_offloaded) ||
                !empty($pts->bag_search_started) ||
                !empty($pts->bag_search_finished) ||
                !empty($pts->cabin_bags_at_checkin) ||
                !empty($pts->cabin_bags_at_gate) ||
                !empty($pts->gate_bags_collects_by_loading_team))

            <tr>
                <th></th>
                <td>Baggage</td>
                @if (!empty($pts->first_bag_loaded))
                    <td colspan="2">1st Bag Loaded</td>
                    <td>{{ $pts && $pts->first_bag_loaded ? date('H:i', strtotime($pts->first_bag_loaded)) : '' }}
                    </td>
                @endif

            </tr>

            @if (!empty($pts->last_bag_loaded))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Last Bag Loaded</td>
                    <td>{{ $pts && $pts->last_bag_loaded ? date('H:i', strtotime($pts->last_bag_loaded)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->bag_search_started))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">1st Bag Offloaded</td>
                    <td>{{ $pts && $pts->first_bag_offloaded ? date('H:i', strtotime($pts->first_bag_offloaded)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->last_bag_offloaded))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Last Bag Offloaded</td>
                    <td>{{ $pts && $pts->last_bag_offloaded ? date('H:i', strtotime($pts->last_bag_offloaded)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->bag_search_started))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Bag Search Started</td>
                    <td>{{ $pts && $pts->bag_search_started ? date('H:i', strtotime($pts->bag_search_started)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->bag_search_finished))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Bag Search Finished</td>
                    <td>{{ $pts && $pts->bag_search_finished ? date('H:i', strtotime($pts->bag_search_finished)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->cabin_bags_at_checkin))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Cabin Bags At Check-In</td>
                    <td>{{ $pts && $pts->cabin_bags_at_checkin ? date('H:i', strtotime($pts->cabin_bags_at_checkin)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->cabin_bags_at_gate))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Cabin Bags At Gate</td>
                    <td>{{ $pts && $pts->cabin_bags_at_gate ? date('H:i', strtotime($pts->cabin_bags_at_gate)) : '' }}
                    </td>
                </tr>
            @endif

            @if (!empty($pts->gate_bags_collects_by_loading_team))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Gate Bage Collect By Loading Team</td>
                    <td>{{ $pts && $pts->gate_bags_collects_by_loading_team ? date('H:i', strtotime($pts->gate_bags_collects_by_loading_team)) : '' }}
                    </td>
                </tr>
            @endif

        @endif
        {{-- BAGGAGE ENd --}}

        {{-- CATERING --}}
        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
            <tr>
                <th></th>
                <td>Catering</td>

                @if (!empty($pts->catering_start))
                    <td colspan="2">Catering Loading Started</td>
                    <td>{{ date('H:i', strtotime($pts->catering_start)) }}</td>
                @endif

            </tr>

            @if (!empty($pts->catering_end))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Catering Loading Completed</td>
                    <td>{{ date('H:i', strtotime($pts->catering_end)) }}</td>
                </tr>
            @endif

        @endif
        {{-- CATERING End --}}

        {{-- OTHER --}}
        @if (
            !empty($pts->all_doors_closed) ||
                !empty($pts->tug_connected) ||
                (!empty($pts->final_walk_around) ||
                    !empty($pts->pilot_headset) ||
                    !empty($pts->ready_to_go) ||
                    !empty($pts->pushback)) ||
                !empty($pts->loadsheet_on_board))

            <tr>
                <th></th>
                <td>Other</td>

                @if (!empty($pts->loadsheet_on_board))
                    <td colspan="2">Loadsheet On Board</td>
                    <td>{{ date('H:i', strtotime($pts->loadsheet_on_board)) }}</td>
                @endif

            </tr>

            @if (!empty($pts->all_doors_closed))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">All Doors Closd</td>
                    <td>{{ date('H:i', strtotime($pts->all_doors_closed)) }}</td>
                </tr>
            @endif

            @if (!empty($pts->tug_connected))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">TUG Connected</td>
                    <td>{{ date('H:i', strtotime($pts->tug_connected)) }}</td>
                </tr>
            @endif

            @if (!empty($pts->final_walk_around))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Final Walk Around</td>
                    <td>{{ date('H:i', strtotime($pts->final_walk_around)) }}</td>
                </tr>
            @endif

            @if (!empty($pts->pilot_headset))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Pilot Headset</td>
                    <td>{{ date('H:i', strtotime($pts->pilot_headset)) }}</td>
                </tr>
            @endif

            @if (!empty($pts->ready_to_go))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Ready To Go</td>
                    <td>{{ date('H:i', strtotime($pts->ready_to_go)) }}</td>
                </tr>
            @endif

            @if (!empty($pts->pushback))
                <tr>
                    <th></th>
                    <td></td>
                    <td colspan="2">Pushback</td>
                    <td>{{ date('H:i', strtotime($pts->pushback)) }}</td>
                </tr>
            @endif
        @endif
        @for ($i = 0; $i < $rampinRows; $i++)
            <tr>
                <td colspan="12" style="text-align: center; color: #999;">&nbsp;</td>
            </tr>
        @endfor
    </tbody>
</table>

<table style="border: 1px solid black; border-collapse: collapse;">
    <thead>
        {{-- <tr></tr> --}}
        <tr>
            <th></th>
            <th colspan="12" style="text-align: center">
                <strong>Feedback - Check-In , Gate ,
                    Ramp , Other</strong>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fhr as $record)
            <tr></tr>
            <tr>
                <td></td>
                <td colspan="4" style="text-decoration: underline;">
                    <strong><label>{{ $record->name }}</label></strong>
                </td>
            </tr>


            @php
                // Split text into chunks of approx 100 characters (adjust as needed)
                $chunks = str_split($record->value, 100);
            @endphp

            @foreach ($chunks as $chunk)
                <tr>
                    <td></td>
                    <td colspan="12">
                        <textarea style="width: 100%; height: auto; min-height: 50px;white-space:normal; word-wrap:break-word;">{{ $chunk }}</textarea>
                    </td>
                </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
