<x-default-layout>
    @section('title')
        FLIGHT HANDLING REPORT
    @endsection
    <style>
        i.bi,
        i[class^="fonticon-"],
        i[class*=" fonticon-"],
        i[class^="fa-"],
        i[class^="la-"],
        i[class*=" la-"] {
            color: black !important;
            line-height: 0;
            font-size: 1.3rem;
        }

        table,
        td {
            border: 0px !important;
            border-right: 0px !important;
        }

        textarea:disabled~label {
            transform: translateY(-50%) scale(0.8);
            background-color: #ffffff;
            padding: 0rem;
            color: #032e66;
            height: 5px;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" onclick="window.history.go(-1); return false;" aria-current="page">Airline
                        Details</a></li>
                <li><a href="#">FHR</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4 justify-content-between px-5 align-items-center">
        <div class="col-2">
            @if ($flight && $flight->airline->picture)
                <img class="logo-img w-125px" src="{{ asset('storage/airline_img/' . $flight->airline->picture) }}"
                    alt="{{ $flight->airline->name }}">
            @endif
        </div>
        <div class="col-8">
            <div class="d-flex justify-content-between">
                <div class=" fs-7">
                    Flight No : <span class="fw-bold fs-6">
                        {{ $flight->flight_info }}
                    </span>
                </div>
                <div class=" fs-7">
                    Date : <span class="fw-bold fs-6">
                        {{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}
                    </span>
                </div>
                <div class=" fs-7">
                    Airport : <span class="fw-bold fs-6">
                        {{ $flight->departureAirport->iata_code ?? '' }} |
                        {{ $flight->departureAirport->icao_code ?? '' }}
                    </span>
                </div>
                <div class=" fs-7">
                    ATA : <span class="fw-bold fs-6">
                        @if ($flight->ata)
                            {{ date('d M y H:i', strtotime($flight->ata)) }}
                        @else
                        @endif
                    </span>
                </div>
                <div class=" fs-7">
                    ATD : <span class="fw-bold fs-6">
                        @if ($flight->atd)
                            {{ date('d M y H:i', strtotime($flight->atd)) }}
                        @else
                        @endif
                    </span>
                </div>
            </div>
        </div>
        <div class="col-2 text-center">
            <div class="fw-bold fs-5">
                Company Name
            </div>
            <div class="fw-semibold fs-8">
                Frankfurt, Germany
            </div>
        </div>
    </div>

    <div class="row ">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure min-h-225px">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-solid text-dark me-3 ms-1 fa-plane"></i> <b>FLIGHTS INFORMATION </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="align-top">

                                                @if (!empty($inbound_pairing_flight))
                                                    @php
                                                        $aircraft = \App\Models\Admin\Aircraft::where(
                                                            'id',
                                                            $inbound_pairing_flight->aircraft_id,
                                                        )
                                                            ->select('icao_code')
                                                            ->first();
                                                        $aircraftType = \App\Models\Admin\AircraftType::where(
                                                            'id',
                                                            $inbound_pairing_flight->aircraft_type_id,
                                                        )
                                                            ->select('icao')
                                                            ->first();
                                                        $flight_inbound = \App\Models\Admin\Flight::find(
                                                            $inbound_pairing_flight->flight_id,
                                                        );

                                                        $delay_codes = \App\Models\Admin\FlightDelays::where(
                                                            'flight_id',
                                                            $inbound_pairing_flight->flight_id,
                                                        )->get();
                                                        $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                                                        $totalDelayFormatted =
                                                            $totalDelaySeconds > 0
                                                                ? gmdate('H:i', $totalDelaySeconds)
                                                                : '';
                                                    @endphp
                                                    <table>

                                                        <tr>
                                                            <td colspan="2"><b> Inbound Flight</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>{{ $inbound_pairing_flight->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Type</td>
                                                            <td> : {{ $aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td> : {{ $aircraft ? $aircraft->icao_code : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> STA</td>
                                                            <td>
                                                                @php
                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight_inbound->flight_datetime),
                                                                    );
                                                                    $sta = $flight_inbound->sta
                                                                        ? date('Y-m-d', strtotime($flight_inbound->sta))
                                                                        : '';

                                                                @endphp

                                                                @if ($flight_datetime == $sta)
                                                                    :
                                                                    {{ $flight_inbound->sta ? date('H:i', strtotime($flight_inbound->sta)) : '' }}
                                                                @else
                                                                    :
                                                                    {{ $flight_inbound->sta ? date('d H:i', strtotime($flight_inbound->sta)) : '' }}
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> ATA</td>
                                                            <td>
                                                                @php

                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight_inbound->flight_datetime),
                                                                    );
                                                                    $ata = $flight_inbound->ata
                                                                        ? date('Y-m-d', strtotime($flight_inbound->ata))
                                                                        : '';

                                                                @endphp
                                                                @if ($flight_datetime == $ata)
                                                                    :
                                                                    {{ $flight_inbound->ata ? date('H:i', strtotime($flight_inbound->ata)) : '' }}
                                                                @else
                                                                    :
                                                                    {{ $flight_inbound->ata ? date('d H:i', strtotime($flight_inbound->ata)) : '' }}
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> Arrival Delay</td>
                                                            <td> : {{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @else
                                                    <table>
                                                        @php
                                                            $delay_codes = \App\Models\Admin\FlightDelays::where(
                                                                'flight_id',
                                                                $flight->id,
                                                            )->get();
                                                            $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                                                            $totalDelayFormatted =
                                                                $totalDelaySeconds > 0
                                                                    ? gmdate('H:i', $totalDelaySeconds)
                                                                    : '';
                                                        @endphp
                                                        <tr>
                                                            <td colspan="2"><b> Inbound Flight</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>: {{ $flight->flight_info }}>
                                                        </tr>
                                                        <tr>
                                                            <td> Aircraft Type</td>
                                                            <td>: {{ $flight->aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td> :
                                                            <td>
                                                                @if ($flight->aircraft)
                                                                    : {{ $flight->aircraft->icao_code }}
                                                                @else
                                                                    :
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> STA</td>
                                                            <td> : {{ date('d M y  H:i', strtotime($flight->std)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> ATA</td>
                                                            <td> :
                                                                @if ($flight->datetime == $flight->ata)
                                                                    {{ $flight->ata ? date('d H:i', strtotime($flight->ata)) : '' }}
                                                                @else
                                                                    {{ $flight->ata ? date('d M y H:i', strtotime($flight->ata)) : '' }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> Arrival Delay</td>
                                                            <td> : {{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </td>
                                            <td>
                                                @if (!empty($outbound_pairing_flight))
                                                    @php
                                                        $aircraft = \App\Models\Admin\Aircraft::where(
                                                            'id',
                                                            $outbound_pairing_flight->aircraft_id,
                                                        )
                                                            ->select('icao_code')
                                                            ->first();
                                                        $aircraftType = \App\Models\Admin\AircraftType::where(
                                                            'id',
                                                            $outbound_pairing_flight->aircraft_type_id,
                                                        )
                                                            ->select('icao')
                                                            ->first();
                                                        $flight_outbound = \App\Models\Admin\Flight::find(
                                                            $outbound_pairing_flight->flight_id,
                                                        );
                                                        $delay_codes = \App\Models\Admin\FlightDelays::where(
                                                            'flight_id',
                                                            $outbound_pairing_flight->flight_id,
                                                        )->get();
                                                        $dlCodeDisplay = $delay_codes
                                                            ->map(function ($item) {
                                                                return $item->delay_type . '' . $item->delay_code;
                                                            })
                                                            ->implode('/');

                                                        $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                                                        $totalDelayFormatted =
                                                            $totalDelaySeconds > 0
                                                                ? gmdate('H:i', $totalDelaySeconds)
                                                                : '';
                                                    @endphp
                                                    <table>
                                                        <tr>
                                                            <td colspan="2"><b> Outbound Flight</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td> : {{ $flight_outbound->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Type</td>
                                                            <td> : {{ $aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td> : {{ $aircraft->icao_code }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> STD</td>
                                                            <td> :
                                                                {{ date('d M y  H:i', strtotime($flight_outbound->std)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> ATD</td>
                                                            <td> :
                                                                {{ date('d M y  H:i', strtotime($flight_outbound->sta)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL CODE</td>
                                                            <td class="text-danger"> : {{ $dlCodeDisplay }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL TIME</td>
                                                            <td class="text-danger"> : {{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @else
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
                                                        $totalDelayFormatted =
                                                            $totalDelaySeconds > 0
                                                                ? gmdate('H:i', $totalDelaySeconds)
                                                                : '';

                                                    @endphp
                                                    <table>
                                                        <tr>
                                                            <td colspan="2"><b> Outbound Flight</b></td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>: {{ $flight->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Type</td>
                                                            <td>: {{ $flight->aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Reg</td>
                                                            <td>
                                                                @if ($flight->aircraft)
                                                                    : {{ $flight->aircraft->icao_code }}
                                                                @else
                                                                    :
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> STD</td>
                                                            <td>
                                                                @php
                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight->flight_datetime),
                                                                    );
                                                                    $std = $flight->std
                                                                        ? date('Y-m-d', strtotime($flight->std))
                                                                        : '';

                                                                @endphp

                                                                @if ($flight_datetime == $std)
                                                                    :
                                                                    {{ $flight->std ? date('H:i', strtotime($flight->std)) : '' }}
                                                                @else
                                                                    :
                                                                    {{ $flight->std ? date('d H:i', strtotime($flight->std)) : '' }}
                                                                @endif


                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> ATD</td>
                                                            <td>
                                                                @php

                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight->flight_datetime),
                                                                    );
                                                                    $atd = date('Y-m-d', strtotime($flight->atd));
                                                                @endphp

                                                                @if ($flight_datetime == $atd)
                                                                    {{ $flight->atd ? date('H:i', strtotime($flight->atd)) : '' }}
                                                                @else
                                                                    {{ $flight->atd ? date('d H:i', strtotime($flight->atd)) : '' }}
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL CODE</td>
                                                            <td class="text-danger">

                                                                : {{ $dlCodeDisplay }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL TIME</td>
                                                            <td class="text-danger"> : {{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </td>


                                        </tr>

                                    </tbody>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-3 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure  min-h-225px pb-0 mx-0">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="4">
                                <i class="fa-solid text-dark me-3 ms-1 fa-briefcase"></i> <b>Payload
                                </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="8">
                                <div class="row">
                                    <div class="col-lg-12 col-sm-12 mt-2">
                                        <div class="row">
                                            <div class="col-4 text-start"></div>
                                            <div class="col-4 text-center">
                                                PCs
                                            </div>
                                            <div class="col-4 text-center">
                                                Weight
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">CARGO</div>
                                            <div class="col-4 text-center">
                                                {{ $flight->cargo_pcs ?? '' }}
                                            </div>
                                            <div class="col-4 text-start">
                                                {{ $flight->cargo ?? '' }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">BAGGAGE</div>
                                            <div class="col-4 text-center">
                                                {{ $flight->baggage_pcs ?? '' }}
                                            </div>
                                            <div class="col-4 text-start">
                                                {{ $flight->baggage ?? '' }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">MAIL</div>
                                            <div class="col-4 text-center">
                                                {{ $flight->mail_pcs ?? '' }}
                                            </div>
                                            <div class="col-4 text-start">
                                                {{ $flight->mail ?? '' }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">EIC</div>
                                            <div class="col-4 text-center">
                                                {{ $flight->eic_pcs ?? '' }}
                                            </div>
                                            <div class="col-4 text-start">
                                                {{ $flight->eic ?? '' }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">TRANSIT</div>
                                            <div class="col-4 text-center">
                                                {{ $flight->transit_pcs ?? '' }}
                                            </div>
                                            <div class="col-4 text-start">
                                                {{ $flight->transit ?? '' }}
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-4 text-start">TOTAL</div>
                                            <div class="col-4 text-center"></div>
                                            <div class="col-4 text-center">
                                                @php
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
                                                    $formatted_total = $total > 0 ? number_format($total) : '';
                                                @endphp

                                                {{ $formatted_total }}
                                            </div>
                                        </div>
                                        {{-- <div class="row">
                                        <div class="col-2 text-center fw-bold">CARGO</div>
                                        <div class="col-2 text-center fw-bold">BAGGAGE</div>
                                        <div class="col-2 text-center fw-bold">MAIL</div>
                                        <div class="col-2 text-center fw-bold">EIC</div>
                                        <div class="col-2 text-center fw-bold">TRANSIT</div>
                                        <div class="col-2 text-center fw-bold">TOTAL</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-1 text-center">PCS</div>
                                        <div class="col-1 text-center">WT</div>
                                        <div class="col-1 text-center">PCS</div>
                                        <div class="col-1 text-center">WT</div>
                                        <div class="col-1 text-center">PCS</div>
                                        <div class="col-1 text-center">WT</div>
                                        <div class="col-1 text-center">PCS</div>
                                        <div class="col-1 text-center">WT</div>
                                        <div class="col-1 text-center">PCS</div>
                                        <div class="col-1 text-center">WT</div>
                                    </div> --}}
                                        {{-- <div class="row">
                                        <div class="col-1 text-center">
                                            {{ $flight->cargo_pcs ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->cargo ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->baggage_pcs ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->baggage ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->mail_pcs ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->mail ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->eic_pcs ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->eic ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->transit_pcs ?? '' }}
                                        </div>
                                        <div class="col-1 text-center">
                                            {{ $flight->transit ?? '' }}
                                        </div>
                                        <div class="col-2 text-center">
                                            @php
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
                                        </div>
                                    </div> --}}
                                    </div>
                                </div>

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure  min-h-225px pb-0">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="6">
                                <i class="fa-solid text-dark me-3 ms-1 fa-briefcase"></i> <b>Configuration
                                </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="">
                            <td style="width:17% !important;"></td>
                            @if ($flight->capacity_f != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    F
                                </td>
                            @else
                                <td style="width:12.5% !important;" class="text-center d-none">

                                </td>
                            @endif

                            @if ($flight->capacity_j != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    J
                                </td>
                            @elseif ($flight->capacity_c != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    C
                                </td>
                            @else
                                <td style="width:12.5% !important;" class="text-center d-none">

                                </td>
                            @endif

                            @if ($flight->capacity_s != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    S
                                </td>
                            @elseif ($flight->capacity_w != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    W
                                </td>
                            @else
                                <td style="width:12.5% !important;" class="text-center d-none">

                                </td>
                            @endif

                            @if ($flight->capacity_m != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">M</td>
                            @elseif($flight->capacity_y != null)
                                <td style="width:12.5% !important;" class="text-center pe-3">Y</td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td style="width:12.5% !important;" class="text-center pe-3">Y</td>
                            @else
                                <td style="width:12.5% !important;" class="text-center d-none">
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
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    Total
                                </td>
                                <td style="width:12.5% !important;" class="text-center pe-3">
                                    INF
                                </td>
                                {{-- <td style="width:12.5% !important;" class="text-center">
                                JMP
                            </td> --}}
                            @endif

                        </tr>
                        <tr>
                            <td style=""><b>CFG</b></td>
                            @if ($flight->capacity_f != null)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_f'] }}
                                    </div>
                                </td>
                            @endif


                            @if (!empty($flight->capacity_j))
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_j'] }}
                                    </div>
                                </td>
                            @elseif (!empty($flight->capacity_c))
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_c'] }}
                                    </div>

                                </td>
                            @endif



                            @if ($flight->capacity_s != null)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_s'] }}
                                    </div>
                                </td>
                            @elseif ($flight->capacity_w != null)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_w'] }}
                                    </div>
                                </td>
                            @endif



                            @if ($flight->capacity_m != null)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_m'] }}
                                    </div>
                                </td>
                            @elseif ($flight->capacity_y != null)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_y'] }}
                                    </div>
                                </td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight_details['flight']['capacity_y'] }}
                                    </div>
                                </td>
                            @else
                                <td style="width:12.5% !important;" class="text-center d-none">

                                </td>
                            @endif

                        </tr>
                        <tr class="">
                            <th style="width:50px">BKD Pax</th>
                            @if (
                                !empty($flight->capacity_f) ||
                                    !empty($flight->capacity_j) ||
                                    !empty($flight->capacity_c) ||
                                    !empty($flight->capacity_s) ||
                                    !empty($flight->capacity_w) ||
                                    !empty($flight->capacity_m) ||
                                    !empty($flight->capacity_y) ||
                                    !empty($flight_details['airline']['flag_mvt_ldm']))
                                @if ($flight->capacity_f != null)
                                    <td class=" text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_a_booked ?? '' }}
                                        </div>
                                    </td>
                                @endif

                                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                    <td class="text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_c_booked ?? '' }}
                                        </div> 
                                    </td>
                                @endif

                                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                    <td class=" text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_w_booked ?? '' }}
                                        </div>
                                    </td>
                                @endif


                                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                    <td class=" text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_y_booked ?? '' }}
                                        </div>
                                    </td>
                                @endif
                                <td class=" text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                    {{ ($flight->pax_a_booked ?? '0') +
                                        ($flight->pax_c_booked ?? '0') +
                                        ($flight->pax_w_booked ?? '0') +
                                        ($flight->pax_y_booked ?? '0') }}
                                    </div>
                                </td>
                                <td class=" text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight->pax_inf_booked ?? '' }}
                                    </div>
                                </td>
                                {{-- <td 
             ="text-center border-bottom border-5 border-light">
    
     <div style="background: #edeff5 !important;">
        
    </div>       </td> --}}
                            @endif
                        </tr>
                        <tr class="">
                            <td style=""><b>ACT Pax</b></td>
                            @if (
                                !empty($flight->capacity_f) ||
                                    !empty($flight->capacity_j) ||
                                    !empty($flight->capacity_c) ||
                                    !empty($flight->capacity_s) ||
                                    !empty($flight->capacity_w) ||
                                    !empty($flight->capacity_m) ||
                                    !empty($flight->capacity_y) ||
                                    !empty($flight_details['airline']['flag_mvt_ldm']))

                                @if ($flight->capacity_f != null)
                                    <td class="text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_a_actual ?? '' }}
                                        </div> 
                                    </td>
                                @endif

                                @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                    <td class="text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_c_actual ?? '' }}
                                        </div> 
                                    </td>
                                @endif

                                @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                    <td class="text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_w_actual ?? '' }}
                                        </div> 
                                    </td>
                                @endif

                                @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                    <td class="text-center border-bottom border-5 border-light pe-3">
                                        <div style="background: #edeff5 !important;">
                                            {{ $flight->pax_y_actual ?? '' }}
                                        </div> 
                                    </td>
                                @endif

                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                    {{ (int) ($flight->pax_a_actual ?? 0) +
                                        (int) ($flight->pax_c_actual ?? 0) +
                                        (int) ($flight->pax_w_actual ?? 0) +
                                        (int) ($flight->pax_y_actual ?? 0) }}
                                    </div>
                                </td>
                                <td class="text-center border-bottom border-5 border-light pe-3">
                                    <div style="background: #edeff5 !important;">
                                        {{ $flight->pax_inf_actual ?? '' }}
                                    </div> 
                                </td>
                                {{-- <td 
             ="text-center border-bottom border-5 border-light">
    
     <div style="background: #edeff5 !important;">
        
    </div>       </td> --}}
                            @endif
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="row ">
        <div class="col-lg-12 col-sm-12 mt-8">
            <div class="tabLowerTrc1 tables-structure">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-solid text-dark me-3 ms-1 fa-plane"></i> <b>FHR Details </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($fhr as $record)
                            <tr>
                                <td>
                                    <div class="">
                                        <div class="input-group my-4">
                                            <textarea type="text" autocomplete="off" class="input rounded" rows="2" disabled>{{ $record->value }}</textarea>
                                            <label class="user-label">{{ $record->name }}</label>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col-lg-5 col-sm-12">
            <div class="tabLowerTrc1 tables-structure h-md-100 mt-4">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="6">
                                <i class="fa-solid text-dark me-3 ms-1 fa-chart-simple"></i> <b>PTS </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">
                                Actual Ground Time
                            </td>
                            <td>
                                {{ $totalTimeOnLand }}
                            </td>
                        </tr>
                        @if (!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board))
                            <tr>
                                <td class="fw-bold">
                                    Cleaning Time
                                </td>
                                <td>
                                    {{ $totalCleaningTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->boarding_start_time) || !empty($pts->last_pax_boarding_at_gate))
                            <tr>
                                <td class="fw-bold">
                                    Boarding Time
                                </td>
                                <td>
                                    {{ $totalBoardingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->fueling_start) || !empty($pts->fueling_completed))
                            <tr>
                                <td class="fw-bold">
                                    Fueling Time
                                </td>
                                <td>
                                    {{ $totalFuelingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->first_bag_loaded) || !empty($pts->last_bag_loaded))
                            <tr>
                                <td class="fw-bold">
                                    Cargo and Baggage Loading Time (Loading)
                                </td>
                                <td>
                                    {{ $totalLoadingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->first_bag_offloaded) || !empty($pts->last_bag_offloaded))
                            <tr>
                                <td class="fw-bold">
                                    Cargo and Baggage Unloading Time
                                </td>
                                <td>
                                    {{ $totalUnloadingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
                            <tr>
                                <td class="fw-bold">
                                    Catering Time
                                </td>
                                <td>
                                    {{ $totalCateringTime }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
        <div class="col-lg-7 col-sm-12">
            <div class="tabLowerTrc1 tables-structure h-md-100 mt-4">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="4">
                                <i class="fa-solid text-dark me-3 ms-1 fa-user-plus"></i> <b>STAFF </b>
                            </th>
                        </tr>
                        <tr>
                            <td>
                                <div class="row">
                                    @foreach ($staffs as $staff)
                                        @php
                                            $airline_sla = \App\Models\Admin\AirlineSlaService::where(
                                                'id',
                                                $staff->service_id,
                                            )->first();
                                            $emp = \App\Models\HRM\RosterServiceClient::where(
                                                'roster_service_id',
                                                $staff->id,
                                            )
                                                ->where('is_active', 1)
                                                ->where('sla_id', $staff->service_id)
                                                ->pluck('employee_id');
                                            $employees = \App\Models\HRM\Employee::whereIn('id', $emp)
                                                ->get()
                                                ->map(function ($employee) {
                                                    return $employee->first_name . ' ' . $employee->last_name;
                                                });

                                        @endphp
                                        <div class="col-lg-3 col-sm-6">
                                            <div class="fw-bold text-center">
                                                {{ $airline_sla->abbr }}
                                            </div>
                                            <div class="staffName h-40px border-dark border-opacity-25 border-bottom">
                                                {{ $employees->implode(', ') }}
                                            </div>
                                        </div>
                                    @endforeach


                                </div>
                            </td>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
    <div class="row mb-5">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="2">
                                <i class="fa-regular text-dark me-3 ms-1 fa-clock"></i> <b>STATEMENTS </b>
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($trc->before_arrival) || !empty($trc->before_departure) || !empty($trc->after_departure))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        F.O.D.
                                    </div>
                                    <table>
                                        <tbody>
                                            @if (!empty($trc->before_arrival))
                                                <tr>
                                                    <td class="w-150px">
                                                        Before Arrival
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($trc->before_arrival)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($trc->before_departure))
                                                <tr>
                                                    <td class="w-150px">
                                                        Before Departure
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($trc->before_departure)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($trc->after_departure))
                                                <tr>
                                                    <td class="w-150px">
                                                        After Departure
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($trc->after_departure)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif

                        <tr>
                            <td class="d-flex">
                                <div class="w-150px fw-bold">
                                    Arrival
                                </div>

                                <table>
                                    <tbody>
                                        <tr>
                                            <td class="w-150px">
                                                TOUCHDOWN
                                            </td>
                                            <td class="px-5">
                                                14:16
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="w-150px">
                                                IN-BLOCKS
                                            </td>
                                            <td class="px-5">
                                                14:08
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>

                        {{-- JETWAY --}}
                        @if (
                            !empty($pts->jetway_steps) ||
                                !empty($pts->jetway_on) ||
                                !empty($pts->back_steps_used) ||
                                !empty($pts->jetway_steps_off))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        JETWAY
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->jetway_steps))
                                                <tr>
                                                    <td class="w-150px">
                                                        JETWAY / STEPS
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->jetway_steps }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->jetway_on))
                                                <tr>
                                                    <td class="w-150px">
                                                        JETWAY ON
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->jetway_on)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->back_steps_used))
                                                <tr>
                                                    <td class="w-150px">
                                                        BACK STEPS USED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->back_steps_used }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->jetway_steps_off))
                                                <tr>
                                                    <td class="w-150px">
                                                        JETWAY/STEPS OFF
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->jetway_steps_off)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- JETWAY End --}}

                        {{-- PAX --}}
                        <tr>
                            @if (
                                !empty($pts->first_pax_off) ||
                                    !empty($pts->last_pax_off) ||
                                    !empty($pts->first_pax_on_board) ||
                                    !empty($pts->last_pax_on_board) ||
                                    !empty($pts->accepted_pax) ||
                                    !empty($pts->first_pax_boarding_at_gate) ||
                                    !empty($pts->last_pax_boarding_at_gate))
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        PAX
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->first_pax_off) || !empty($pts->last_pax_off))
                                                <tr>
                                                    <td class="w-150px">
                                                        FIRST PAX OFF
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->first_pax_off ? date('H:i', strtotime($pts->first_pax_off)) : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="w-150px">
                                                        LAST PAX OFF
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->last_pax_off ? date('H:i', strtotime($pts->last_pax_off)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->first_pax_on_board) || !empty($pts->last_pax_on_board))
                                                <tr>
                                                    <td class="w-150px">
                                                        1ST PAX ON BOARD
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->first_pax_on_board ? date('H:i', strtotime($pts->first_pax_on_board)) : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="w-150px">
                                                        LAST PAX ON BOARD
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->last_pax_on_board ? date('H:i', strtotime($pts->last_pax_on_board)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->accepted_pax))
                                                <tr>
                                                    <td class="w-150px">
                                                        ACCEPTED PAX
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->accepted_pax ? date('H:i', strtotime($pts->accepted_pax)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->first_pax_boarding_at_gate) || !empty($pts->last_pax_boarding_at_gate))
                                                <tr>
                                                    <td class="w-150px">
                                                        1ST PAX BOARDED AT GATE
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->first_pax_boarding_at_gate ? date('H:i', strtotime($pts->first_pax_boarding_at_gate)) : '' }}
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td class="w-150px">
                                                        LAST PAX BOARDED AT GATE
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->last_pax_boarding_at_gate ? date('H:i', strtotime($pts->last_pax_boarding_at_gate)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            @endif
                        </tr>
                        {{-- PAX End --}}

                        {{-- Cleaning --}}
                        @if (!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        CLEANING
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->clearners_on_board))
                                                <tr>
                                                    <td class="w-150px">
                                                        CLEANERS ON BOARD
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->clearners_on_board ? date('H:i', strtotime($pts->clearners_on_board)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->clearners_off_board))
                                                <tr>
                                                    <td class="w-150px">
                                                        CLEANERS OFF
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->clearners_off_board ? date('H:i', strtotime($pts->clearners_off_board)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- Cleaning End --}}

                        {{-- Fueling --}}
                        @if (!empty($pts->fueling_start) || !empty($pts->fueling_completed))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        FUELLING
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->fueling_start))
                                                <tr>
                                                    <td class="w-150px">
                                                        STARTED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->fueling_start)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->fueling_completed))
                                                <tr>
                                                    <td class="w-150px">
                                                        COMPLETED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->fueling_completed)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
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
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        BAGGAGE
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->first_bag_loaded))
                                                <tr>
                                                    <td class="w-150px">
                                                        1ST BAG LOADED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->first_bag_loaded ? date('H:i', strtotime($pts->first_bag_loaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->last_bag_loaded))
                                                <tr>
                                                    <td class="w-150px">
                                                        LAST BAG LOADED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->last_bag_loaded ? date('H:i', strtotime($pts->last_bag_loaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_started))
                                                <tr>
                                                    <td class="w-150px">
                                                        1ST BAG OFFLOADED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->first_bag_offloaded ? date('H:i', strtotime($pts->first_bag_offloaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->last_bag_offloaded))
                                                <tr>
                                                    <td class="w-150px">
                                                        LAST BAG OFFLOADED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->last_bag_offloaded ? date('H:i', strtotime($pts->last_bag_offloaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_started))
                                                <tr>
                                                    <td class="w-150px">
                                                        BAG SEARCH STARTED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->bag_search_started ? date('H:i', strtotime($pts->bag_search_started)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_finished))
                                                <tr>
                                                    <td class="w-150px">
                                                        BAG SEARCH FINISHED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->bag_search_finished ? date('H:i', strtotime($pts->bag_search_finished)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->cabin_bags_at_checkin))
                                                <tr>
                                                    <td class="w-150px">
                                                        CABIN BAGS AT CHECK-IN
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->cabin_bags_at_checkin ? date('H:i', strtotime($pts->cabin_bags_at_checkin)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->cabin_bags_at_gate))
                                                <tr>
                                                    <td class="w-150px">
                                                        CABIN BAGS AT GATE
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->cabin_bags_at_gate ? date('H:i', strtotime($pts->cabin_bags_at_gate)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->gate_bags_collects_by_loading_team))
                                                <tr>
                                                    <td class="w-150px">
                                                        GATE BAGS COLLECT BY LOADING TEAM
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts && $pts->gate_bags_collects_by_loading_team ? date('H:i', strtotime($pts->gate_bags_collects_by_loading_team)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>

                        @endif

                        {{-- BAGGAGE ENd --}}



                        {{-- Ckin --}}
                        @if (!empty($pts->ckin_open) || !empty($pts->ckin_closed))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        CKIN
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->ckin_open))
                                                <tr>
                                                    <td class="w-150px">
                                                        OPEN
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->ckin_open ? date('H:i', strtotime($pts->ckin_open)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->ckin_closed))
                                                <tr>
                                                    <td class="w-150px">
                                                        CLOSE
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->ckin_closed ? date('H:i', strtotime($pts->ckin_closed)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- Ckin End --}}

                        {{-- Boarding --}}
                        @if (!empty($pts->boarding_start_time) || !empty($pts->pre_boarding_started))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        BOARDING
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->boarding_start_time))
                                                <tr>
                                                    <td class="w-150px">
                                                        BOARDING START TIME
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->boarding_start_time ? date('H:i', strtotime($pts->boarding_start_time)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->pre_boarding_started))
                                                <tr>
                                                    <td class="w-150px">
                                                        PRE-BOARDING STARTED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->pre_boarding_started ? date('H:i', strtotime($pts->pre_boarding_started)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- Boarding End --}}

                        {{-- CATERING --}}
                        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        CATERING
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->catering_start))
                                                <tr>
                                                    <td class="w-150px">
                                                        CATERING LOADING STARTED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->catering_start)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->catering_end))
                                                <tr>
                                                    <td class="w-150px">
                                                        CATERING LOADING COMPLETED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->catering_end)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- CATERING End --}}

                        {{-- GATE --}}
                        @if (!empty($pts->gate_open) || !empty($pts->crew_at_gate))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        GATE
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->gate_open))
                                                <tr>
                                                    <td class="w-150px">
                                                        GATE OPEN
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->gate_open)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->crew_at_gate))
                                                <tr>
                                                    <td class="w-150px">
                                                        CREW AT GATE
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->crew_at_gate)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- GATE End --}}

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
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        OTHER
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->loadsheet_on_board))
                                                <tr>
                                                    <td class="w-150px">
                                                        LOADSHEET ON BOARD
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->loadsheet_on_board)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->all_doors_closed))
                                                <tr>
                                                    <td class="w-150px">
                                                        ALL DOORS CLOSED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->all_doors_closed)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->tug_connected))
                                                <tr>
                                                    <td class="w-150px">
                                                        TUG CONNECTED
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->tug_connected)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->final_walk_around))
                                                <tr>
                                                    <td class="w-150px">
                                                        FINAL WALK AROUND
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->final_walk_around)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->pilot_headset))
                                                <tr>
                                                    <td class="w-150px">
                                                        PILOT HEADSET
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->pilot_headset)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->ready_to_go))
                                                <tr>
                                                    <td class="w-150px">
                                                        READY TO GO
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->ready_to_go)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->pushback))
                                                <tr>
                                                    <td class="w-150px">
                                                        PUSHBACK
                                                    </td>
                                                    <td class="px-5">
                                                        {{ date('H:i', strtotime($pts->pushback)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- OTHER --}}

                        {{-- MBH --}}
                        @if (!empty($pts->mhb_ahl) || !empty($pts->mhb_ahl) || !empty($pts->mhb_dhr))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-bold">
                                        MHB
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->mhb_ahl))
                                                <tr>
                                                    <td class="w-150px">
                                                        AHL
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->mhb_ahl }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->mhb_ohd))
                                                <tr>
                                                    <td class="w-150px">
                                                        OHD
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->mhb_ohd }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->mhb_dhr))
                                                <tr>
                                                    <td class="w-150px">
                                                        DHR
                                                    </td>
                                                    <td class="px-5">
                                                        {{ $pts->mhb_dhr }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- MBH End --}}


                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8">
                <div class="mt-4">
                    <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        <i class="fa-regular text-dark me-3 ms-1 fa-chart-bar"></i><b>GRAPH </b>
                    </div>
                    <div id="kt_charts_6" class="h-325px w-100 ps-4 pe-6"></div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script>
    var KTChartsWidget60 = function() {
        var chart = {
            self: null,
            rendered: false
        };


        var chartDataMinutes = [
            {{ $totalLandMinute }},
            {{ $totalCleaningMinute }},
            {{ $totalBoardingMinute }},
            {{ $totalFuelingMinute }},
            {{ $totalLoadingMinute }},
            {{ $totalUnloadingMinute }},
            {{ $totalCateringMinute }}
        ];

        // Convert minutes to H:i format
        var chartData = chartDataMinutes.map(function(minutes) {
            var hours = Math.floor(minutes / 60);
            var mins = minutes % 60;
            return `${hours}:${mins.toString().padStart(2, '0')}`;
        });

        var initChart = function(chart) {
            var element = document.getElementById("kt_charts_6");

            if (!element) {
                return;
            }

            var labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'Time (H:i)',
                    data: chartDataMinutes // Still use minutes for internal calculation if required
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: 350,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        vertical: true,
                        distributed: true,
                        barHeight: 50,
                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                var hours = Math.floor(val / 60);
                                var mins = val % 60;
                                return `${hours}:${mins.toString().padStart(2, '0')}`; // Display H:i format on bars
                            },
                            style: {
                                fontSize: '14px',
                                fontWeight: '600',
                                colors: ['#000']
                            }
                        }
                    }
                },
                legend: {
                    show: false
                },
                colors: ['#3E97FF', '#F1416C', '#50CD89', '#FFC700', '#7239EA'],
                xaxis: {
                    categories: ["Ground Time", "Cleaning", "Boarding", "Fueling", "Loading", "Unloading",
                        "Catering"
                    ],
                    labels: {
                        style: {
                            colors: [labelColor],
                            fontSize: '14px',
                            fontWeight: '600',
                            align: 'left'
                        }
                    },
                    axisBorder: {
                        show: false
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: labelColor,
                            fontSize: '14px',
                            fontWeight: '600'
                        },
                        offsetY: 2,
                        align: 'left',
                        formatter: function(val) {
                            var hours = Math.floor(val / 60);
                            var mins = val % 60;
                            return `${hours}:${mins.toString().padStart(2, '0')}`;
                        }
                    }
                },
                grid: {
                    borderColor: borderColor,
                    xaxis: {
                        lines: {
                            show: true
                        }
                    },
                    yaxis: {
                        lines: {
                            show: false
                        }
                    },
                    strokeDashArray: 4
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function(val) {
                            var hours = Math.floor(val / 60);
                            var mins = val % 60;
                            return `${hours}:${mins.toString().padStart(2, '0')}`;
                        }
                    }
                }
            };

            chart.self = new ApexCharts(element, options);

            setTimeout(function() {
                chart.self.render();
                chart.rendered = true;
            }, 200);
        }

        // Public methods
        return {
            init: function() {
                initChart(chart);

                // Update chart on theme mode change
                KTThemeMode.on("kt.thememode.change", function() {
                    if (chart.rendered) {
                        chart.self.destroy();
                    }

                    initChart(chart);
                });
            }
        }
    }();


    // Webpack support
    if (typeof module !== 'undefined') {
        module.exports = KTChartsWidget60;
    }

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTChartsWidget60.init();
    });
</script>
