<x-default-layout>
    @section('title')
        Flight Handling Report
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
    <div class=" d-flex align-items-center justify-content-between">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" onclick="window.history.go(-1); return false;" aria-current="page">Airline
                        Details</a></li>
                <li><a href="#">FHR</a></li>
            </ul>
        </div>
        <form method="GET" action="{{ route('admin.fhrdetailexport.flights', $flight->id) }}">
            <div class="d-flex justify-content-end w-100 ">
                <button type="submit" name="export" value="1" class="btn btn-primary btn-sm w-95px me-5">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            </div>
        </form>
    </div>
    <h3 class="text-center mt-4">Flight Handling Report (FHR)</h3>
    <div class="row mt-4 justify-content-between px-5 align-items-center">
        <div class="col-2">
            @if ($flight && $flight->airline->picture)
                <img class="logo-img w-125px" src="{{ asset('storage/airline_img/' . $flight->airline->picture) }}"
                    alt="{{ $flight->airline->name }}">
            @endif
        </div>
        <div class="col-6">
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
                        {{ $flight->departureAirport->iata_code ?? '' }}
                    </span>
                </div>
                {{-- <div class=" fs-7">
                     <span class="fw-bold fs-6">

                    </span>
                </div> --}}
                {{-- <div class=" fs-7">
                    ATD : <span class="fw-bold fs-6">
                        @if ($flight->atd)
                            {{ date('d M y H:i', strtotime($flight->atd)) }}
                        @else
                        @endif
                    </span>
                </div> --}}
            </div>
        </div>
        <div class="col-2 text-end">

            <div class="fw-bold fs-5 me-5">
                <img src="{{ asset('storage/uploads/sample/logo_gsrm.png') }}" height="50px">
            </div>
        </div>
    </div>

    <div class="row ">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure min-h-300px" style="">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pb-1 pt-0 border-dark fw-semibold border-opacity-25"
                                colspan="2">
                                <i class="fa-solid text-dark mx-1 fa-plane"></i> <b>Flights Information </b>
                            </th>
                        </tr>
                        <tr>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>


                        <tr>
                            @if (in_array($flight->departure_airport_id, $h_airports))
                                <th class="text-center fs-xxl-6 fs-lg-8">Departure</th>
                            @elseif(in_array($flight->arrival_airport_id, $h_airports))
                                <th class="text-center fs-xxl-6 fs-lg-8">Arrival</th>
                            @else
                                <th class="text-center fs-xxl-6 fs-lg-8">Turnaround</th>
                            @endif

                        </tr>
                        <tr>
                            <td>
                                <div class="row justify-content-between mx-5">
                                    <div class="col-6">
                                            @if (!empty($inbound_pairing_flight))
                                                @php

                                                    $aircraft = \App\Models\Admin\Aircraft::where(
                                                        'id',
                                                        $inbound_pairing_flight->aircraft_id,
                                                    )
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
                                                        <td class="fs-xxl-6 fs-lg-8"><b>Inbound</b></td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-nowrap">{{ $depature_airport }}-{{ $arrival_airport }}</td>

                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> Flight No</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $inbound_pairing_flight->flight_info }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">A/C Type</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $aircraftType->icao }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> A/C Reg</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $aircraft ? $aircraft->icao_code : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">SIBT</p>| STA
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">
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
                                                                {{ $flight_inbound->sta ? date('H:i', strtotime($flight_inbound->sta)) : '' }}
                                                            @else
                                                                {{ $flight_inbound->sta ? date('d H:i', strtotime($flight_inbound->sta)) : '' }}
                                                            @endif

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">ALDT</p>| TDN
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ $flight_inbound->tdn ? date('H:i', strtotime($flight_inbound->tdn)) : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">AIBT</p>| ATA
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">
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
                                                                {{ $flight_inbound->ata ? date('H:i', strtotime($flight_inbound->ata)) : '' }}
                                                            @else
                                                                {{ $flight_inbound->ata ? date('d H:i', strtotime($flight_inbound->ata)) : '' }}
                                                            @endif

                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 w-100px"> Arrival Delay</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $totalDelayFormatted }}</td>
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
                                                        <td class="fs-xxl-6 fs-lg-8"><b> Inbound</b></td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-nowrap">LHR-MUC</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> Flight No</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $flight->flight_info }}>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">A/C Type</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $flight->aircraftType->icao }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> A/C Reg</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            @if ($flight->aircraft)
                                                                {{ $flight->aircraft->icao_code }}
                                                            @else
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">SIBT</p>| STA
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ date('d M y  H:i', strtotime($flight->std)) }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">ALDT</p> | TDN
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ $flight->tdn ? date('H:i', strtotime($flight->tdn)) : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 d-flex">
                                                            <p class="mb-0 w-40px">AIBT</p>| ATA
                                                        </td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            @if ($flight->datetime == $flight->ata)
                                                                {{ $flight->ata ? date('d H:i', strtotime($flight->ata)) : '' }}
                                                            @else
                                                                {{ $flight->ata ? date('d M y H:i', strtotime($flight->ata)) : '' }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> Arrival Delay</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $totalDelayFormatted }}</td>
                                                    </tr>
                                                </table>
                                            @endif
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex justify-content-end">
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
                                                        <td class="fs-xxl-6 fs-lg-8"><b> Outbound</b></td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-nowrap">MUC-LHR</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> Flight No</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $flight_outbound->flight_info }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> A/C Type</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $aircraftType->icao }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> A/C Reg</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $aircraft->icao_code }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">SOBT | STD</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ date('d M y  H:i', strtotime($flight_outbound->std)) }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">AOBT | ATD</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ date('d M y  H:i', strtotime($flight_outbound->sta)) }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">ATOT | ABN</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ $flight_outbound->abn ? date('H:i', strtotime($flight_outbound->abn)) : '' }}

                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> DL CODE</td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-danger"> {{ $dlCodeDisplay }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> DL TIME</td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-danger"> {{ $totalDelayFormatted }}</td>
                                                    </tr>
                                                </table>
                                            @else
                                                @php
                                                    $delay_codes = \App\Models\Admin\FlightDelays::where(
                                                        'flight_id',
                                                        $flight->id,
                                                    )->get();

                                                    $depature_airport = \App\Models\Admin\Airport::where(
                                                        'id',
                                                        $flight->departure_airport_id,
                                                    )->value('iata_code');

                                                    $arrival_airport = \App\Models\Admin\Airport::where(
                                                        'id',
                                                        $flight->arrival_airport_id,
                                                    )->value('iata_code');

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
                                                        <td class="fs-xxl-6 fs-lg-8"><b> Outbound</b></td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-nowrap">{{ $depature_airport }}-{{ $arrival_airport }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> Flight No</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $flight->flight_info }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">A/C Type</td>
                                                        <td class="fs-xxl-6 fs-lg-8">{{ $flight->aircraftType->icao }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">A/C Reg</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            @if ($flight->aircraft)
                                                                {{ $flight->aircraft->icao_code }}
                                                            @else
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">SOBT | STD</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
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
                                                                {{ $flight->std ? date('H:i', strtotime($flight->std)) : '' }}
                                                            @else
                                                                {{ $flight->std ? date('d H:i', strtotime($flight->std)) : '' }}
                                                            @endif


                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8">AOBT | ATD</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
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
                                                        <td class="fs-xxl-6 fs-lg-8">ATOT | ABN</td>
                                                        <td class="fs-xxl-6 fs-lg-8">
                                                            {{ $flight->abn ? date('H:i', strtotime($flight->abn)) : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8"> DL CODE</td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-danger">{{ $dlCodeDisplay }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-6 fs-lg-8 w-100px"> DL TIME</td>
                                                        <td class="fs-xxl-6 fs-lg-8 text-danger ">{{ $totalDelayFormatted }}</td>
                                                    </tr>
                                                </table>
                                            @endif
                                        </div>

                                    </div>
                                </div>
                                {{-- <table class="w-100">
                                    <tbody>
                                        <tr>
                                            <td class="align-top ps-xxl-8 ps-lg-8 ps-md-3">

                                                @if (!empty($inbound_pairing_flight))
                                                    @php

                                                        $aircraft = \App\Models\Admin\Aircraft::where(
                                                            'id',
                                                            $inbound_pairing_flight->aircraft_id,
                                                        )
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
                                                            <td><b>Inbound</b></td>
                                                            <td class="text-nowrap">{{ $depature_airport }}-{{ $arrival_airport }}</td>

                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>{{ $inbound_pairing_flight->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Type</td>
                                                            <td>{{ $aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td>{{ $aircraft ? $aircraft->icao_code : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">SIBT</p>| STA
                                                            </td>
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
                                                                    {{ $flight_inbound->sta ? date('H:i', strtotime($flight_inbound->sta)) : '' }}
                                                                @else
                                                                    {{ $flight_inbound->sta ? date('d H:i', strtotime($flight_inbound->sta)) : '' }}
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">ALDT</p>| TDN
                                                            </td>
                                                            <td>
                                                                {{ $flight_inbound->tdn ? date('H:i', strtotime($flight_inbound->tdn)) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">AIBT</p>| ATA
                                                            </td>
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
                                                                    {{ $flight_inbound->ata ? date('H:i', strtotime($flight_inbound->ata)) : '' }}
                                                                @else
                                                                    {{ $flight_inbound->ata ? date('d H:i', strtotime($flight_inbound->ata)) : '' }}
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-100px"> Arrival Delay</td>
                                                            <td>{{ $totalDelayFormatted }}</td>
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
                                                            <td colspan="2"><b> Inbound</b> LHR-MUC</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>{{ $flight->flight_info }}>
                                                        </tr>
                                                        <tr>
                                                            <td> Aircraft Type</td>
                                                            <td>{{ $flight->aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td>
                                                            <td>
                                                                @if ($flight->aircraft)
                                                                    {{ $flight->aircraft->icao_code }}
                                                                @else
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">SIBT</p>| STA
                                                            </td>
                                                            <td>{{ date('d M y  H:i', strtotime($flight->std)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">ALDT</p> | TDN
                                                            </td>
                                                            <td>
                                                                {{ $flight->tdn ? date('H:i', strtotime($flight->tdn)) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="d-flex">
                                                                <p class="mb-0 w-35px">AIBT</p>| ATA
                                                            </td>
                                                            <td>
                                                                @if ($flight->datetime == $flight->ata)
                                                                    {{ $flight->ata ? date('d H:i', strtotime($flight->ata)) : '' }}
                                                                @else
                                                                    {{ $flight->ata ? date('d M y H:i', strtotime($flight->ata)) : '' }}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> Arrival Delay</td>
                                                            <td>{{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </td>
                                            <td class="ps-xxl-15 ps-xxl-8 ps-lg-8 ps-md-3">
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
                                                            <td colspan="2"><b> Outbound</b> MUC-LHR</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>{{ $flight_outbound->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Type</td>
                                                            <td>{{ $aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> A/C Reg</td>
                                                            <td>{{ $aircraft->icao_code }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>SOBT | STD</td>
                                                            <td>
                                                                {{ date('d M y  H:i', strtotime($flight_outbound->std)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>AOBT | ATD</td>
                                                            <td>
                                                                {{ date('d M y  H:i', strtotime($flight_outbound->sta)) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>ATOT | ABN</td>
                                                            <td>
                                                                {{ $flight_outbound->abn ? date('H:i', strtotime($flight_outbound->abn)) : '' }}

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td> DL CODE</td>
                                                            <td class="text-danger"> {{ $dlCodeDisplay }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL TIME</td>
                                                            <td class="text-danger"> {{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @else
                                                    @php
                                                        $delay_codes = \App\Models\Admin\FlightDelays::where(
                                                            'flight_id',
                                                            $flight->id,
                                                        )->get();

                                                        $depature_airport = \App\Models\Admin\Airport::where(
                                                            'id',
                                                            $flight->departure_airport_id,
                                                        )->value('iata_code');

                                                        $arrival_airport = \App\Models\Admin\Airport::where(
                                                            'id',
                                                            $flight->arrival_airport_id,
                                                        )->value('iata_code');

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
                                                            <td><b> Outbound</b></td>
                                                            <td class="text-nowrap">{{ $depature_airport }}-{{ $arrival_airport }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td> Flight No</td>
                                                            <td>{{ $flight->flight_info }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Type</td>
                                                            <td>{{ $flight->aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>A/C Reg</td>
                                                            <td>
                                                                @if ($flight->aircraft)
                                                                    {{ $flight->aircraft->icao_code }}
                                                                @else
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>SOBT | STD</td>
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
                                                                    {{ $flight->std ? date('H:i', strtotime($flight->std)) : '' }}
                                                                @else
                                                                    {{ $flight->std ? date('d H:i', strtotime($flight->std)) : '' }}
                                                                @endif


                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>AOBT | ATD</td>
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
                                                            <td>ATOT | ABN</td>
                                                            <td>
                                                                {{ $flight->abn ? date('H:i', strtotime($flight->abn)) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td> DL CODE</td>
                                                            <td class="text-danger">{{ $dlCodeDisplay }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-100px"> DL TIME</td>
                                                            <td class="text-danger ">{{ $totalDelayFormatted }}</td>
                                                        </tr>
                                                    </table>
                                                @endif
                                            </td>


                                        </tr>

                                    </tbody>
                                </table> --}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="row">
                <div class="col-lg-12 col-sm-12">
                    <div class="tabLowerTrc1 tables-structure pt-3 min-h-150px">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pb-1 pt-0 border-dark fw-semibold border-opacity-25"
                                        colspan="6">
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg" width="20px"
                                            class="text-dark mx-1" height="20px"
                                            viewBox="0 0 200.000000 200.000000" preserveAspectRatio="xMidYMid meet">

                                            <g transform="translate(0.000000,200.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M166 1789 c-48 -37 -56 -67 -56 -199 0 -136 10 -168 63 -200 31 -19
                                                56 -20 827 -20 771 0 796 1 827 20 53 32 63 64 63 200 0 132 -8 162 -56 199
                                                -27 21 -30 21 -834 21 -804 0 -807 0 -834 -21z" />
                                                <path d="M180 1167 c-13 -7 -35 -28 -47 -46 -23 -34 -23 -34 -23 -438 0 -446
                                                -1 -443 63 -482 33 -20 45 -21 453 -21 387 0 422 1 453 18 71 38 71 40 71 480
                                                0 435 -1 445 -62 482 -32 19 -49 20 -458 20 -320 0 -431 -3 -450 -13z m526
                                                -281 c40 -40 45 -83 15 -132 -57 -94 -201 -52 -201 59 1 66 43 106 114 107 30
                                                0 45 -7 72 -34z m75 -284 c46 -28 69 -70 69 -125 0 -73 -12 -77 -220 -77 -208
                                                0 -220 4 -220 76 0 114 66 157 236 151 81 -3 108 -8 135 -25z" />
                                                <path
                                                    d="M1316 1164 c-21 -21 -20 -57 2 -77 16 -15 51 -17 279 -17 239 0 261
                                                1 276 18 22 24 21 55 -1 75 -16 15 -51 17 -280 17 -224 0 -263 -2 -276 -16z" />
                                                <path
                                                    d="M1317 942 c-21 -23 -22 -56 -1 -76 13 -14 53 -16 278 -16 242 0 264
                                                1 279 18 22 24 21 55 -1 75 -16 15 -51 17 -279 17 -239 0 -261 -1 -276 -18z" />
                                                <path d="M1322 724 c-24 -17 -30 -62 -10 -82 9 -9 86 -12 285 -12 259 0 273 1
                                                283 19 16 31 12 59 -12 75 -33 24 -513 24 -546 0z" />
                                                <path
                                                    d="M1312 498 c-20 -20 -14 -65 10 -82 19 -14 63 -16 275 -16 240 0 254
                                                1 273 20 24 24 26 53 4 74 -13 14 -53 16 -283 16 -194 0 -270 -3 -279 -12z" />
                                                <path
                                                    d="M1316 274 c-21 -21 -20 -57 2 -77 16 -15 51 -17 279 -17 239 0 261 1
                                                276 18 22 24 21 55 -1 75 -16 15 -51 17 -280 17 -224 0 -263 -2 -276 -16z" />
                                            </g>
                                        </svg>
                                        <b>PAX
                                        </b>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="pb-3"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="">
                                    <td style="width:17% !important;"></td>
                                    @if ($flight->capacity_f != null)
                                        <td style="width:12.5% !important;" class="text-center">
                                            F
                                        </td>
                                    @else
                                        <td style="width:12.5% !important;" class="text-center d-none">

                                        </td>
                                    @endif

                                    @if ($flight->capacity_j != null)
                                        <td style="width:12.5% !important;" class="text-center">
                                            J
                                        </td>
                                    @elseif ($flight->capacity_c != null)
                                        <td style="width:12.5% !important;" class="text-center">
                                            C
                                        </td>
                                    @else
                                        <td style="width:12.5% !important;" class="text-center d-none">

                                        </td>
                                    @endif

                                    @if ($flight->capacity_s != null)
                                        <td style="width:12.5% !important;" class="text-center">
                                            S
                                        </td>
                                    @elseif ($flight->capacity_w != null)
                                        <td style="width:12.5% !important;" class="text-center">
                                            W
                                        </td>
                                    @else
                                        <td style="width:12.5% !important;" class="text-center d-none">

                                        </td>
                                    @endif

                                    @if ($flight->capacity_m != null)
                                        <td style="width:12.5% !important;" class="text-center">M</td>
                                    @elseif($flight->capacity_y != null)
                                        <td style="width:12.5% !important;" class="text-center">Y</td>
                                    @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                        <td style="width:12.5% !important;" class="text-center">Y</td>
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
                                        <td style="width:12.5% !important;" class="text-center">
                                            Total
                                        </td>
                                        <td style="width:12.5% !important;" class="text-center">
                                            INF
                                        </td>
                                        <td style="width:12.5% !important;" class="text-center">
                                            JMP
                                        </td>
                                    @endif

                                </tr>
                                <tr>
                                    <td class="ps-xxl-8 ps-lg-8 ps-md-3">Configuration</td>
                                    @if ($flight->capacity_f != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_f'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif


                                    @if (!empty($flight->capacity_j))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_j'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @elseif (!empty($flight->capacity_c))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_c'] }}
                                                </div>
                                            </div>

                                        </td>
                                    @endif



                                    @if ($flight->capacity_s != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_s'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @elseif ($flight->capacity_w != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_w'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif



                                    @if ($flight->capacity_m != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_m'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @elseif ($flight->capacity_y != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight_details['flight']['capacity_y'] }}
                                                </div>
                                            </div>
                                        </td>
                                    @else
                                        <td style="width:12.5% !important;" class="text-center d-none">

                                        </td>
                                    @endif
                                    <td class=" text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px">
                                                {{ (int) ($flight_details['flight']['capacity_f'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_j'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_c'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_s'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_w'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_m'] ?? '0') +
                                                    (int) ($flight_details['flight']['capacity_y'] ?? '0') }}
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                                <tr class="">
                                    <td class="ps-xxl-8 ps-lg-8 ps-md-3 w-50px">Booked Pax</td>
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
                                            <td class=" text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_a_booked ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                            <td class="text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div class="d-flex justify-content-center">
                                                        <div style="background: #edeff5 !important;" class="w-55px">
                                                            {{ $flight->pax_c_booked ?? '' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                            <td class=" text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_w_booked ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif


                                        @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                            <td class=" text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_y_booked ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif
                                        <td class=" text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ ($flight->pax_a_booked ?? '0') +
                                                        ($flight->pax_c_booked ?? '0') +
                                                        ($flight->pax_w_booked ?? '0') +
                                                        ($flight->pax_y_booked ?? '0') }}
                                                </div>
                                            </div>

                                        </td>
                                        <td class=" text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight->pax_inf_booked ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center border-bottom border-5 border-light">
                                            <div style="background: #edeff5 !important;" class="w-55px">

                                            </div>
                                        </td>
                                    @endif
                                </tr>

                                <tr class="">
                                    <td class="ps-xxl-8 ps-lg-8 ps-md-3">Actual Pax</td>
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
                                            <td class="text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_a_actual ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                            <td class="text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_c_actual ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                            <td class="text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_w_actual ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                            <td class="text-center border-bottom border-5 border-white">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;" class="w-55px">
                                                        {{ $flight->pax_y_actual ?? '' }}
                                                    </div>
                                                </div>
                                            </td>
                                        @endif

                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ (int) ($flight->pax_a_actual ?? 0) +
                                                        (int) ($flight->pax_c_actual ?? 0) +
                                                        (int) ($flight->pax_w_actual ?? 0) +
                                                        (int) ($flight->pax_y_actual ?? 0) }}
                                                </div>
                                            </div>

                                        </td>
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px">
                                                    {{ $flight->pax_inf_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center border-bottom border-5 border-light">
                                            <div style="background: #edeff5 !important;" class="w-55px">
                                                {{ $flight->pax_jmp_actual ?? '' }}
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                                {{-- <tr>
                                <td colspan="7">
                                    <hr class="mb-2 mt-0">
                                </td>
                            </tr> --}}

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12">
                    <div class="tabLowerTrc1 tables-structure pt-0 min-h-75px ">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                        colspan="12">
                                        <i class="fa-solid text-dark mx-1 fa-briefcase"></i> <b>Payload
                                        </b>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="pb-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="2" class="text-center fw-semibold">
                                        Cargo
                                    </td>
                                    <td colspan="2" class="text-center fw-semibold">
                                        Baggage
                                    </td>
                                    <td colspan="2" class="text-center fw-semibold">
                                        Mail
                                    </td>
                                    @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                        <td colspan="2" class="text-center fw-semibold">
                                            EIC
                                        </td>
                                    @endif
                                    @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                        <td colspan="2" class="text-center fw-semibold">
                                            Transit
                                        </td>
                                    @endif

                                    <td colspan="2" class="text-center fw-semibold">
                                        Total
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        PCS
                                    </td>
                                    <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                        WT
                                    </td>
                                    <td class="text-center">
                                        PCS
                                    </td>
                                    <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                        WT
                                    </td>
                                    <td class="text-center">
                                        PCS
                                    </td>
                                    <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                        WT
                                    </td>
                                    @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                        <td class="text-center">
                                            PCS
                                        </td>
                                        <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                            WT
                                        </td>
                                    @endif
                                    @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                        <td class="text-center">
                                            PCS
                                        </td>
                                        <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                            WT
                                        </td>
                                    @endif
                                    <td class="text-center ps-0"
                                        colspan="2">
                                        WT
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">
                                        {{ $flight->cargo_pcs ?? '' }}
                                    </td>
                                    <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                        {{ $flight->cargo ?? '' }}
                                    </td>
                                    <td class="text-center">
                                        {{ $flight->baggage_pcs ?? '' }}
                                    </td>
                                    <td
                                        class="text-center border-end border-dark border-opacity-25 ps-0">
                                        {{ $flight->baggage ?? '' }}
                                    </td>
                                    <td class="text-center">
                                        {{ $flight->mail_pcs ?? '' }}
                                    </td>
                                    <td
                                        class="text-center border-end border-dark border-opacity-25 ps-0">
                                        {{ $flight->mail ?? '' }}
                                    </td>
                                    @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                        <td class="text-center">
                                            {{ $flight->eic_pcs ?? '' }}
                                        </td>

                                        <td
                                            class="text-center border-end border-dark border-opacity-25 ps-0">
                                            {{ $flight->eic ?? '' }}
                                        </td>
                                    @endif

                                    @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                        <td class="text-center">
                                            {{ $flight->transit_pcs ?? '' }}
                                        </td>
                                        <td class="text-center border-end border-dark border-opacity-25 ps-0">
                                            {{ $flight->transit ?? '' }}
                                        </td>
                                    @endif
                                    <td class="text-center">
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
                                    </td>
                                    <div class="col-lg-12 col-sm-12 mt-2">
                                        {{-- <div class="row">
                                            <div class="col-2 text-center fw-semibold">Cargo</div>
                                            <div class="col-2 text-center fw-semibold">Baggage</div>
                                            <div class="col-2 text-center fw-semibold">Mail</div>
                                            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                                <div class="col-2 text-center fw-semibold">EIC</div>
                                            @endif

                                            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                                <div class="col-2 text-center fw-semibold">Transit</div>
                                            @endif

                                            <div class="col-2 text-center fw-semibold">Total</div>
                                        </div> --}}
                                        {{-- <div class="row">
                                            <div class="col-1 text-center">PCS</div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                WT
                                            </div>
                                            <div class="col-1 text-center">PCS</div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                WT
                                            </div>
                                            <div class="col-1 text-center">PCS</div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                WT
                                            </div>
                                            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                                <div class="col-1 text-center">PCS</div>
                                                <div
                                                    class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                    WT
                                                </div>
                                            @endif

                                            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                                <div class="col-1 text-center">PCS</div>
                                                <div class="col-1 text-center ps-0">WT</div>
                                            @endif
                                        </div> --}}

                                        {{-- <div class="row">
                                            <div class="col-1 text-center">
                                                {{ $flight->cargo_pcs ?? '' }}
                                            </div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                {{ $flight->cargo ?? '' }}
                                            </div>
                                            <div class="col-1 text-center">
                                                {{ $flight->baggage_pcs ?? '' }}
                                            </div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                {{ $flight->baggage ?? '' }}
                                            </div>
                                            <div class="col-1 text-center">
                                                {{ $flight->mail_pcs ?? '' }}
                                            </div>
                                            <div
                                                class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                {{ $flight->mail ?? '' }}
                                            </div>
                                            @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                                <div class="col-1 text-center">
                                                    {{ $flight->eic_pcs ?? '' }}
                                                </div>

                                                <div
                                                    class="col-1 text-center border-end border-dark border-opacity-25 ps-0">
                                                    {{ $flight->eic ?? '' }}
                                                </div>
                                            @endif

                                            @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                                <div class="col-1 text-center">
                                                    {{ $flight->transit_pcs ?? '' }}
                                                </div>
                                                <div class="col-1 text-center ps-0">
                                                    {{ $flight->transit ?? '' }}
                                                </div>
                                            @endif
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
                                                    $formatted_total = $total > 0 ? number_format($total) : '';
                                                @endphp

                                                {{ $formatted_total }}
                                            </div>
                                        </div> --}}
                                    </div>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row ">
        <div class="col-lg-5 col-sm-12">
            <div class="tabLowerTrc1 tables-structure h-md-100 mt-4">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                colspan="6">
                                <i class="fa-solid text-dark mx-1 fa-chart-simple"></i> <b>PTS </b>
                            </th>
                        </tr>
                        <tr>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                Actual Ground Time
                            </td>
                            <td class="text-center">
                                {{ $totalTimeOnLand }}
                            </td>
                        </tr>
                        @if (!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Cleaning
                                </td>
                                <td class="text-center">
                                    {{ $totalCleaningTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->boarding_start_time) || !empty($pts->last_pax_boarding_at_gate))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Boarding
                                </td>
                                <td class="text-center">
                                    {{ $totalBoardingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->fueling_start) || !empty($pts->fueling_completed))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Fueling
                                </td>
                                <td class="text-center">
                                    {{ $totalFuelingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->first_bag_loaded) || !empty($pts->last_bag_loaded))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Cargo/Baggage Loading
                                </td>
                                <td class="text-center">
                                    {{ $totalLoadingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->first_bag_offloaded) || !empty($pts->last_bag_offloaded))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Cargo/Baggage Unloading
                                </td>
                                <td class="text-center">
                                    {{ $totalUnloadingTime }}
                                </td>
                            </tr>
                        @endif

                        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
                            <tr>
                                <td class="fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                    Catering
                                </td>
                                <td class="text-center">
                                    {{ $totalCateringTime }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
        <div class="col-lg-7 col-sm-12">

            <div class="tabLowerTrc1 tables-structure h-md-100">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                colspan="4">
                                <i class="fa-solid text-dark mx-1 fa-user-plus"></i> <b>Staff </b>
                            </th>
                        </tr>
                        <tr>
                            <td>
                                <div class="row pt-3">

                                    @php
                                        $sortedStaffs = $staffs
                                            ->map(function ($staff) {
                                                $airline_sla = \App\Models\Admin\AirlineSlaService::where(
                                                    'id',
                                                    $staff->service_id,
                                                )->first();

                                                return [
                                                    'staff' => $staff,
                                                    'abbr' => $airline_sla ? $airline_sla->abbr : '',
                                                    'employees' => \App\Models\HRM\RosterServiceClient::where(
                                                        'roster_service_id',
                                                        $staff->id,
                                                    )
                                                        ->where('is_active', 1)
                                                        ->where('sla_id', $staff->service_id)
                                                        ->pluck('employee_id')
                                                        ->map(
                                                            fn($id) => \App\Models\HRM\Employee::find($id)
                                                                ?->first_name .
                                                                ' ' .
                                                                \App\Models\HRM\Employee::find($id)?->last_name,
                                                        ),

                                                    'employee_count' => \App\Models\HRM\RosterServiceClient::where(
                                                        'roster_service_id',
                                                        $staff->id,
                                                    )
                                                        ->where('is_active', 1)
                                                        ->count(),
                                                ];
                                            })
                                            ->sortBy('abbr'); // Sorting by abbreviation (A to Z)

                                    @endphp

                                    @foreach ($sortedStaffs as $data)
                                        <div class="col-lg-2 col-sm-6 mt-2">
                                            <div class="fw-semibold text-start ps-xxl-10 ps-lg-10 ps-md-3">
                                                {{ $data['abbr'] }}
                                            </div>
                                        </div>
                                        <div class="col-lg-10 col-sm-6 mt-2">
                                            @if (isset($staff_option) && $staff_option->field_name === 'name')
                                                <div class="staffName h-25px">
                                                    {{ $data['employees']->implode(', ') }}
                                                </div>
                                            @else
                                                <div>
                                                    {{ $data['employee_count'] }}
                                                </div>
                                            @endif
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
    <div class="row">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8 min-h-300px">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                colspan="2">
                                <i class="fa-solid fa-clock text-dark mx-1"></i><b>Other </b>
                            </th>
                        </tr>
                        <tr>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>

                        {{-- MBH --}}
                        @if (!empty($pts->mhb_ahl) || !empty($pts->mhb_ahl) || !empty($pts->mhb_dhr))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        MHB
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->mhb_ahl))
                                                <tr>
                                                    <td class="w-175px">
                                                        AHL
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->mhb_ahl }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->mhb_ohd))
                                                <tr>
                                                    <td class="w-175px">
                                                        OHD
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->mhb_ohd }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->mhb_dhr))
                                                <tr>
                                                    <td class="w-175px">
                                                        DPR
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
            <div class="tabLowerTrc1 tables-structure mt-8 min-h-375px">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                colspan="2">
                                <i class="fa-solid fa-clock text-dark mx-1"></i><b>RAMP </b>
                            </th>
                        </tr>
                        <tr>
                            <th class="pb-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (!empty($trc->before_arrival) || !empty($trc->before_departure) || !empty($trc->after_departure))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        F.O.D.
                                    </div>
                                    <table>
                                        <tbody>
                                            @if (!empty($trc->before_arrival))
                                                <tr>
                                                    <td class="w-175px">
                                                        Before Arrival
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($trc->before_arrival)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($trc->before_departure))
                                                <tr>
                                                    <td class="w-175px">
                                                        Before Departure
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($trc->before_departure)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($trc->after_departure))
                                                <tr>
                                                    <td class="w-175px">
                                                        After Departure
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($trc->after_departure)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endif
                        {{-- JETWAY --}}
                        @if (
                            !empty($pts->jetway_steps) ||
                                !empty($pts->jetway_on) ||
                                !empty($pts->back_steps_used) ||
                                !empty($pts->jetway_steps_off))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Jetway
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->jetway_steps))
                                                <tr>
                                                    <td class="w-175px">
                                                        Jetway / Steps
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->jetway_steps }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->jetway_on))
                                                <tr>
                                                    <td class="w-175px">
                                                        Jetway On
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->jetway_on)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->back_steps_used))
                                                <tr>
                                                    <td class="w-175px">
                                                        Back Steps Used
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->back_steps_used }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->jetway_steps_off))
                                                <tr>
                                                    <td class="w-175px">
                                                        Jetway/Steps Off
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
                            @if (!empty($pts->first_pax_off) || !empty($pts->last_pax_off))
                                <td class="d-flex">
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        PAX
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->first_pax_off) || !empty($pts->last_pax_off))
                                                <tr>
                                                    <td class="w-175px">
                                                        First PAX Off
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->first_pax_off ? date('H:i', strtotime($pts->first_pax_off)) : '' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="w-175px">
                                                        Last PAX Off
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->last_pax_off ? date('H:i', strtotime($pts->last_pax_off)) : '' }}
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
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Cleaning
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->clearners_on_board))
                                                <tr>
                                                    <td class="w-175px">
                                                        Cleaners On Borad
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->clearners_on_board ? date('H:i', strtotime($pts->clearners_on_board)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->clearners_off_board))
                                                <tr>
                                                    <td class="w-175px">
                                                        Cleaners Off
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Fueling
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->fueling_start))
                                                <tr>
                                                    <td class="w-175px">
                                                        Started
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->fueling_start)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->fueling_completed))
                                                <tr>
                                                    <td class="w-175px">
                                                        Completed
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Baggage
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->first_bag_loaded))
                                                <tr>
                                                    <td class="w-175px">
                                                        1st Bag Loaded
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->first_bag_loaded ? date('H:i', strtotime($pts->first_bag_loaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->last_bag_loaded))
                                                <tr>
                                                    <td class="w-175px">
                                                        Last Bag Loaded
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->last_bag_loaded ? date('H:i', strtotime($pts->last_bag_loaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_started))
                                                <tr>
                                                    <td class="w-175px">
                                                        1st Bag Offloaded
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->first_bag_offloaded ? date('H:i', strtotime($pts->first_bag_offloaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->last_bag_offloaded))
                                                <tr>
                                                    <td class="w-175px">
                                                        Last Bag Offloaded
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->last_bag_offloaded ? date('H:i', strtotime($pts->last_bag_offloaded)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_started))
                                                <tr>
                                                    <td class="w-175px">
                                                        Bag Search Started
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->bag_search_started ? date('H:i', strtotime($pts->bag_search_started)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->bag_search_finished))
                                                <tr>
                                                    <td class="w-175px">
                                                        Bag Search Finished
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->bag_search_finished ? date('H:i', strtotime($pts->bag_search_finished)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->cabin_bags_at_checkin))
                                                <tr>
                                                    <td class="w-175px">
                                                        Cabin Bags At Check-In
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->cabin_bags_at_checkin ? date('H:i', strtotime($pts->cabin_bags_at_checkin)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->cabin_bags_at_gate))
                                                <tr>
                                                    <td class="w-175px">
                                                        Cabin Bags At Gate
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts && $pts->cabin_bags_at_gate ? date('H:i', strtotime($pts->cabin_bags_at_gate)) : '' }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->gate_bags_collects_by_loading_team))
                                                <tr>
                                                    <td class="w-175px">
                                                        Gate Bage Collect By Loading Team
                                                    </td>
                                                    <td class="ps-8 w-75px">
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




                        {{-- CATERING --}}
                        @if (!empty($pts->catering_start) || !empty($pts->catering_end))
                            <tr>
                                <td class="d-flex">
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Catering
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->catering_start))
                                                <tr>
                                                    <td class="w-175px">
                                                        Catering Loading Started
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->catering_start)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->catering_end))
                                                <tr>
                                                    <td class="w-175px">
                                                        Catering Loading Completed
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        Other
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->loadsheet_on_board))
                                                <tr>
                                                    <td class="w-175px">
                                                        Loadsheet On Board
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->loadsheet_on_board)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->all_doors_closed))
                                                <tr>
                                                    <td class="w-175px">
                                                        All Doors Closd
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->all_doors_closed)) }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->tug_connected))
                                                <tr>
                                                    <td class="w-175px">
                                                        TUG Connected
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->tug_connected)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->final_walk_around))
                                                <tr>
                                                    <td class="w-175px">
                                                        Final Walk Around
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->final_walk_around)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->pilot_headset))
                                                <tr>
                                                    <td class="w-175px">
                                                        Pilot Headset
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->pilot_headset)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->ready_to_go))
                                                <tr>
                                                    <td class="w-175px">
                                                        Ready To Go
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ date('H:i', strtotime($pts->ready_to_go)) }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->pushback))
                                                <tr>
                                                    <td class="w-175px">
                                                        Pushback
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
                                    <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                        MHB
                                    </div>

                                    <table>
                                        <tbody>
                                            @if (!empty($pts->mhb_ahl))
                                                <tr>
                                                    <td class="w-175px">
                                                        AHL
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->mhb_ahl }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if (!empty($pts->mhb_ohd))
                                                <tr>
                                                    <td class="w-175px">
                                                        OHD
                                                    </td>
                                                    <td class="ps-8 w-75px">
                                                        {{ $pts->mhb_ohd }}
                                                    </td>
                                                </tr>
                                            @endif

                                            @if (!empty($pts->mhb_dhr))
                                                <tr>
                                                    <td class="w-175px">
                                                        DPR
                                                    </td>
                                                    <td class="ps-8 w-75px">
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
            <div class="row">
                <div class="col-lg-12 col-sm-12 mt-4 ">
                    <div class="tabLowerTrc1 tables-structure min-h-300px">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                        colspan="4">
                                        <i class="fa-solid fa-truck-ramp-box text-dark mx-1"></i><b>Check-In /
                                            Boarding </b>
                                    </th>
                                </tr>
                                <tr>
                                    <td class="pb-3">

                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($pts->ckin_open) || !empty($pts->ckin_closed))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                                Check-In
                                            </div>

                                            <table class="w-100">
                                                <tbody>
                                                    @if (!empty($pts->ckin_open))
                                                        <tr>
                                                            <td class="w-250px">
                                                                CKIN Open
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts->ckin_open ? date('H:i', strtotime($pts->ckin_open)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (!empty($pts->ckin_closed))
                                                        <tr>
                                                            <td class="w-250px">
                                                                CKIN Closed
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts->ckin_closed ? date('H:i', strtotime($pts->ckin_closed)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                @endif
                                {{-- GATE --}}
                                @if (!empty($pts->gate_open) || !empty($pts->crew_at_gate))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                                GATE
                                            </div>

                                            <table class="w-100">
                                                <tbody>
                                                    @if (!empty($pts->gate_open) || !empty($flight->gate))
                                                        <tr>
                                                            <td class="w-250px">
                                                                Boarding Gate
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $flight->gate }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-250px">
                                                                Gate Open
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ date('H:i', strtotime($pts->gate_open)) }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (!empty($pts->crew_at_gate))
                                                        <tr>
                                                            <td class="w-250px">
                                                                Crew At Gate
                                                            </td>
                                                            <td class="px-5 text-end">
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
                                {{-- Boarding --}}
                                @if (!empty($pts->boarding_start_time) || !empty($pts->pre_boarding_started))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                                Boarding
                                            </div>

                                            <table class="w-100">
                                                <tbody>
                                                    @if (!empty($pts->boarding_start_time))
                                                        <tr>
                                                            <td class="w-250px">
                                                                Boarding Start Time
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts->boarding_start_time ? date('H:i', strtotime($pts->boarding_start_time)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (!empty($pts->pre_boarding_started))
                                                        <tr>
                                                            <td class="w-250px">
                                                                Pre-Boarding Started
                                                            </td>
                                                            <td class="px-5 text-end">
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
                                {{-- PAX --}}
                                <tr>
                                    @if (
                                        !empty($pts->first_pax_on_board) ||
                                            !empty($pts->last_pax_on_board) ||
                                            !empty($pts->first_pax_boarding_at_gate) ||
                                            !empty($pts->last_pax_boarding_at_gate))
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3">
                                                PAX
                                            </div>

                                            <table class="w-100">
                                                <tbody>
                                                    @if (!empty($pts->first_pax_boarding_at_gate) || !empty($pts->last_pax_boarding_at_gate))
                                                        <tr>
                                                            <td class="w-250px">
                                                                1st PAX Boarded At Gate
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts && $pts->first_pax_boarding_at_gate ? date('H:i', strtotime($pts->first_pax_boarding_at_gate)) : '' }}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="w-250px">
                                                                Last PAX Boarded At Gate
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts && $pts->last_pax_boarding_at_gate ? date('H:i', strtotime($pts->last_pax_boarding_at_gate)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (!empty($pts->first_pax_on_board) || !empty($pts->last_pax_on_board))
                                                        <tr>
                                                            <td class="w-250px">
                                                                1st PAX On Borad
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts && $pts->first_pax_on_board ? date('H:i', strtotime($pts->first_pax_on_board)) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="w-250px">
                                                                Last PAX On Borad
                                                            </td>
                                                            <td class="px-5 text-end">
                                                                {{ $pts && $pts->last_pax_on_board ? date('H:i', strtotime($pts->last_pax_on_board)) : '' }}
                                                            </td>
                                                        </tr>
                                                    @endif


                                                </tbody>
                                            </table>
                                        </td>
                                    @endif
                                </tr>
                                {{-- PAX End --}}

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12 col-sm-12 ">

                    <div class="tabLowerTrc1 tables-structure min-h-350px pb-0">
                        <div
                            class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25">
                            <i class="fa-regular text-dark mx-1 fa-chart-bar"></i><b>Graph </b>
                        </div>
                        <div id="kt_charts_6" class="min-h-300px w-100 ps-4 pe-6"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row ">
        <div class="col-lg-12 col-sm-12">
            <div class="tabLowerTrc1 tables-structure">
                <table class=" inline-table w-100">
                    <thead>
                        <tr>
                            <th class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25"
                                colspan="2">
                                <i class="fa-solid text-dark mx-1 fa-plane"></i> <b>Feedback-Check-In / Gate /
                                    Ramp
                                </b>
                            </th>
                        </tr>
                        <tr>
                            <th class="pb-3"></th>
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
                    height: 340,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 0,
                        columnWidth: ['35%'],
                        vertical: true,
                        distributed: true,
                        barHeight: 50,
                        startingShape: 'flat',
                        dataLabels: {
                            position: "top", // top, center, bottom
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
