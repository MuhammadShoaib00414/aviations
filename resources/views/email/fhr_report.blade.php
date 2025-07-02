<!DOCTYPE html>
<html>

<head>

    <title>Flight Handling Report (FHR)</title>
    <style>
        :root {
            --bs-dark-rgb: 7, 20, 55;
            --bs-border-width: 1px;
            --bs-border-style: solid;
            --bs-border-color: #F1F1F2;
            --bs-dark-rgb: 7, 20, 55;
        }

        .border-opacity-25 {
            --bs-border-opacity: 0.25;
        }

        .border-dark {
            --bs-border-opacity: 1;
            border-color: rgba(var(--bs-dark-rgb), var(--bs-border-opacity)) !important;
        }

        .border-bottom {
            border-bottom: var(--bs-border-width) var(--bs-border-style) var(--bs-border-color) !important;
        }

        .border-end {
            border-right: var(--bs-border-width) var(--bs-border-style) var(--bs-border-color) !important;
        }

        .pt-3px {
            padding-top: 3px
        }

        .text-center {
            text-align: center !important
        }

        .mt-n1 {
            margin-top: -0.25rem
        }

        .align-items-center {
            align-items: center !important
        }

        .mt-4 {
            margin-top: 1rem !important;
        }

        .ps-lg-10 {
            padding-left: 2.5rem !important;
        }

        .ps-lg-8 {
            padding-left: 2rem !important;
        }

        .ps-lg-6 {
            padding-left: 1.5rem !important;
        }

        .w-150px {
            width: 150px !important;
        }

        .w-175px {
            width: 175px !important;
        }

        .w-250px {
            width: 250px !important;
        }

        .ps-8 {
            padding-left: 2rem !important;
        }

        .w-75px {
            width: 75px !important;
        }

        .row {
            --bs-gutter-x: 1.5rem;
            --bs-gutter-y: 0;
            display: flex;
            flex-wrap: wrap;
            margin-top: calc(-1* var(--bs-gutter-y));
            margin-right: calc(-0.5* var(--bs-gutter-x));
            margin-left: calc(-0.5* var(--bs-gutter-x));
        }


        .col-lg-1 {
            flex: 0 0 auto;
            width: 8.33333333%;
        }

        .col-lg-2 {
            flex: 0 0 auto;
            width: 16.66666667%;
        }

        .col-lg-3 {
            flex: 0 0 auto;
            width: 25%;
        }

        .col-lg-4 {
            flex: 0 0 auto;
            width: 33.33333333%;
        }

        .col-lg-5 {
            flex: 0 0 auto;
            width: 41.66666667%;
        }

        .col-lg-6 {
            flex: 0 0 auto;
            width: 50%;
        }

        .col-lg-7 {
            flex: 0 0 auto;
            width: 58.33333333%;
        }

        .col-lg-8 {
            flex: 0 0 auto;
            width: 66.66666667%;
        }

        .col-lg-9 {
            flex: 0 0 auto;
            width: 75%;
        }

        .col-lg-10 {
            flex: 0 0 auto;
            width: 83.33333333%;
        }

        .col-lg-11 {
            flex: 0 0 auto;
            width: 91.66666667%;
        }

        .col-lg-12 {
            flex: 0 0 auto;
            width: 100%;
        }

        @media (max-width: 576px) {
            .col-sm-12 {
                flex: 0 0 auto;
                width: 100%;
            }

            .ps-md-3 {
                padding-left: 0.75rem !important;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }

        .container {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #ddd;
        }

        .section {
            border: 1px solid #00abf1;
            margin: 13px;
            padding: 3px 0.75rem;
            border-radius: 20px;
        }

        .section-title {
            font-weight: bold;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 3px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 5px 0;
        }

        .header div {
            font-size: 14px;
            color: #666;
        }

        .inline-table td {
            font-size: 0.75rem !important;

        }

        .inline-table th {
            font-size: 1rem !important;
            height: 35px !important;

        }

        .fs-lg-8 {
            font-size: 0.85rem !important;
        }

        .fs-8 {
            font-size: 0.85rem !important;
        }

        @media (min-width: 1400px) {
            .fs-xxl-7 {
                font-size: 0.95rem !important;
            }

            .fs-xxl-6 {
                font-size: 1.075rem !important;
            }
        }

        .text-start {
            text-align: start
        }

        .min-h-100px {
            min-height: 100px !important;
        }

        .min-h-125px {
            min-height: 125px !important;
        }

        .min-h-150px {
            min-height: 150px !important;
        }

        .min-h-200px {
            min-height: 200px !important;
        }

        .min-h-300px {
            min-height: 300px !important;
        }

        .min-h-350px {
            min-height: 350px !important;
        }

        .inline-table {
            display: inline-table !important;
        }

        .mx-0 {
            margin-right: 0rem !important;
            margin-left: 0rem !important;
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        .col-6 {
            flex: 0 0 auto;
            width: 50%;
        }

        .w-100 {
            width: 100% !important;
        }

        .w-100px {
            width: 100px !important;
        }

        .text-capitalize {
            text-transform: capitalize !important;
        }

        .fw-semibold {
            font-weight: 500 !important;
        }

        .pb-1 {
            padding-bottom: 0.25rem !important;
        }

        .pt-0 {
            padding-top: 0 !important;
        }

        .border-opacity-25 {
            --bs-border-opacity: 0.25;
        }

        .border-dark {
            --bs-border-opacity: 1;
            border-color: rgba(var(--bs-dark-rgb), var(--bs-border-opacity)) !important;
        }

        .border-bottom {
            border-bottom: var(--bs-border-width) var(--bs-border-style) var(--bs-border-color) !important;
        }

        table,
        td {
            border: 0px !important;
            border-right: 0px !important;
        }

        .h-100 {
            height: 100% !important;
        }

        .d-flex {
            display: flex !important;
        }

        .w-35px {
            width: 35px !important;
        }

        .m-0 {
            margin: 0px !important;
        }

        .align-middle {
            vertical-align: middle !important
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h2>Flight Handling Report (FHR)</h2>
            <div>Flight No: <strong>{{ $flight->flight_info }}</strong> | Date:
                <strong>{{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}</strong>
                | Airport: <strong>{{ $flight->departureAirport->iata_code ?? '' }}</strong>
            </div>
        </div>
        <div class="col-2">
            @if ($flight && $flight->airline->picture)
                <img class="logo-img mw-125px" src="{{ asset('storage/airline_img/' . $flight->airline->picture) }}"
                    alt="{{ $flight->airline->name }}">
            @endif
        </div>
        @php
            $logo = \App\Models\ClientConfiguration::first();
        @endphp
        <div class="col-2 text-end">
            <div class="d-flex align-items-end justify-content-end flex-column">
                <div class="fw-bold fs-5">
                    <!-- <img src="{{ $logo && $logo->logo_path && file_exists(public_path($logo->logo_path)) ? asset($logo->logo_path) : asset('images/default-logo.png') }}"
                        class="mh-70px mw-150px"> -->
                    <img src="{{ asset('storage/uploads/sample/logo_gsrm.png') }}" height="50px">
                </div>
                <div class="redTime fs-2 fw-semibold">
                    GSRM
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-lg-5 col-sm-12">
                <div class="section min-h-300px">
                    <table class=" inline-table w-100">
                        <thead>
                            <tr>
                                <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-1 pb-0 border-dark fw-semibold border-opacity-25 align-middle"
                                    colspan="2">
                                    <img src="{{ asset('storage/uploads/sample/ICons/Flight.png') }}" height="25px"
                                        class="me-2 align-middle">
                                    <b class="align-middle">Flights Information</b>
                                </th>

                            </tr>
                        </thead>
                        <tbody>


                            <tr>
                                @if (!empty($airline_operation_type))

                                    @if ($airline_operation_type === 'hub_operations')
                                        <th class="text-center fs-xxl-6 fs-lg-8">Hub Operation</th>
                                    @elseif($airline_operation_type === 'turnaround')
                                        <th class="text-center fs-xxl-6 fs-lg-8">Turnaround</th>
                                    @endif
                                @elseif (!empty($inbound_pairing_flight) || !empty($outbound_pairing_flight))
                                    <th class="text-center fs-xxl-6 fs-lg-8 pb-2">Turnaround</th>
                                @else
                                    <th class="text-center fs-xxl-6 fs-lg-8 pb-2">Departure</th>
                                @endif

                            </tr>
                            <tr>
                                <td>
                                    <div class="row justify-content-between mx-0">
                                        @if (!empty($inbound_pairing_flight))
                                            <div class="col-6">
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
                                                    // $totalDelayFormatted =
                                                    //     $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                                                    $sta = $flight_inbound->sta
                                                        ? \Carbon\Carbon::parse($flight_inbound->sta)
                                                        : null;
                                                    $ata = $flight_inbound->ata
                                                        ? \Carbon\Carbon::parse($flight_inbound->ata)
                                                        : null;

                                                    $totalDelayFormatted = '';

                                                    if ($sta && $ata) {
                                                        $differenceInMinutes = $ata->diffInMinutes($sta, false); // false gives signed diff

                                                        $hours = floor(abs($differenceInMinutes) / 60);
                                                        $minutes = abs($differenceInMinutes) % 60;

                                                        $sign = $differenceInMinutes > 0 ? '-' : '';

                                                        $totalDelayFormatted =
                                                            $sign . sprintf('%02d:%02d', $hours, $minutes);
                                                    }
                                                @endphp
                                                <table>

                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8"><b>Inbound</b></td>
                                                        <td class="fs-xxl-7 fs-lg-8 text-nowrap">
                                                            {{ $depature_airport }}-{{ $arrival_airport }}
                                                        </td>

                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8"> Flight No</td>
                                                        <td class="fs-xxl-7 fs-lg-8">
                                                            {{ $inbound_pairing_flight->flight_info }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8">A/C Type</td>
                                                        <td class="fs-xxl-7 fs-lg-8">{{ $aircraftType->icao }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8"> A/C Reg</td>
                                                        <td class="fs-xxl-7 fs-lg-8">
                                                            {{ $aircraft ? $aircraft->icao_code : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8 d-flex">
                                                            <p class="m-0 w-35px">SIBT</p>| STA
                                                        </td>
                                                        <td class="fs-xxl-7 fs-lg-8">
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
                                                        <td class="fs-xxl-7 fs-lg-8 d-flex">
                                                            <p class="m-0 w-35px">ALDT</p>| TDN
                                                        </td>
                                                        <td class="fs-xxl-7 fs-lg-8">
                                                            {{ $flight_inbound->tdn ? date('H:i', strtotime($flight_inbound->tdn)) : '' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fs-xxl-7 fs-lg-8 d-flex">
                                                            <p class="m-0 w-35px">AIBT</p>| ATA
                                                        </td>
                                                        <td class="fs-xxl-7 fs-lg-8">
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
                                                    @php
                                                        $isDelayed =
                                                            !empty($totalDelayFormatted) &&
                                                            str_starts_with($totalDelayFormatted, '-') === false;
                                                    @endphp
                                                    <tr>
                                                        @if (!empty($totalDelayFormatted))
                                                            <td class="fs-xxl-7 fs-lg-8"> Arrival Delay</td>
                                                            <td
                                                                class="fs-xxl-7 fs-lg-8 {{ $isDelayed ? 'text-danger' : '' }}">
                                                                {{ $totalDelayFormatted }}
                                                            </td>
                                                        @endif
                                                    </tr>
                                                </table>
                                            </div>
                                        @endif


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
                                                    $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';
                                            @endphp
                                            <div class="col-6">
                                                <div class="d-flex justify-content-end">

                                                    <table>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"><b> Outbound</b></td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-nowrap">
                                                                {{ $depature_airport }}-{{ $arrival_airport }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> Flight No</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                {{ $flight_outbound->flight_info }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> A/C Type</td>
                                                            <td class="fs-xxl-7 fs-lg-8">{{ $aircraftType->icao }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> A/C Reg</td>
                                                            <td class="fs-xxl-7 fs-lg-8">{{ $aircraft->icao_code }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">SOBT | STD</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                @php
                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight_outbound->flight_datetime),
                                                                    );
                                                                    $std = $flight->std
                                                                        ? date(
                                                                            'Y-m-d',
                                                                            strtotime($flight_outbound->std),
                                                                        )
                                                                        : '';

                                                                @endphp

                                                                @if ($flight_datetime == $std)
                                                                    {{ $flight_outbound->std ? date('H:i', strtotime($flight_outbound->std)) : '' }}
                                                                @else
                                                                    {{ $flight_outbound->std ? date('d H:i', strtotime($flight_outbound->std)) : '' }}
                                                                @endif


                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">AOBT | ATD</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                @php

                                                                    $flight_datetime = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight_outbound->flight_datetime),
                                                                    );
                                                                    $atd = date(
                                                                        'Y-m-d',
                                                                        strtotime($flight_outbound->atd),
                                                                    );
                                                                @endphp

                                                                @if ($flight_datetime == $atd)
                                                                    {{ $flight_outbound->atd ? date('H:i', strtotime($flight_outbound->atd)) : '' }}
                                                                @else
                                                                    {{ $flight_outbound->atd ? date('d H:i', strtotime($flight_outbound->atd)) : '' }}
                                                                @endif

                                                            </td>

                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">ATOT | ABN</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                {{ $flight_outbound->abn ? date('H:i', strtotime($flight_outbound->abn)) : '' }}

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> DL CODE</td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-danger">
                                                                {{ $dlCodeDisplay }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> DL TIME</td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-danger">
                                                                {{ $totalDelayFormatted }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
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
                                                    $totalDelaySeconds > 0 ? gmdate('H:i', $totalDelaySeconds) : '';

                                            @endphp
                                            <div class="col-6">
                                                <div class="d-flex justify-content-end">
                                                    <table>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"><b> Outbound</b></td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-nowrap">
                                                                {{ $depature_airport }}-{{ $arrival_airport }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> Flight No</td>
                                                            <td class="fs-xxl-7 fs-lg-8">{{ $flight->flight_info }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">A/C Type</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                {{ $flight->aircraftType->icao }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">A/C Reg</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                @if ($flight->aircraft)
                                                                    {{ $flight->aircraft->icao_code }}
                                                                @else
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8">SOBT | STD</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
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
                                                            <td class="fs-xxl-7 fs-lg-8">AOBT | ATD</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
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
                                                            <td class="fs-xxl-7 fs-lg-8">ATOT | ABN</td>
                                                            <td class="fs-xxl-7 fs-lg-8">
                                                                {{ $flight->abn ? date('H:i', strtotime($flight->abn)) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> DL CODE</td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-danger">
                                                                {{ $dlCodeDisplay }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fs-xxl-7 fs-lg-8"> DL TIME</td>
                                                            <td class="fs-xxl-7 fs-lg-8 text-danger ">
                                                                {{ $totalDelayFormatted }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif

                                    </div>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-7 col-sm-12">
                <div class="section min-h-150px">
                    {{-- <div class="icon-title">👥 PAX</div> --}}
                    <table class=" inline-table w-100">
                        <thead>
                            <tr>
                                <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-1 pb-0 border-dark fw-semibold border-opacity-25 align-middle"
                                    colspan="10">
                                    <img src="{{ asset('storage/uploads/sample/ICons/Profiles.png') }}" height="25px"
                                        class="me-2 align-middle">
                                    <b class="align-middle">PAX
                                    </b>
                                </th>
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
                                    @if (!empty($flight->pax_jmp_actual))
                                        <td style="width:12.5% !important;" class="text-center">
                                            JMP
                                        </td>
                                    @endif
                                @endif
                            </tr>
                            <tr>
                                <td class="ps-xxl-8 ps-lg-8 ps-md-3">Configuration</td>
                                @if ($flight->capacity_f != null)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_f'] }}
                                            </div>
                                        </div>
                                    </td>
                                @endif


                                @if (!empty($flight->capacity_j))
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_j'] }}
                                            </div>
                                        </div>
                                    </td>
                                @elseif (!empty($flight->capacity_c))
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_c'] }}
                                            </div>
                                        </div>

                                    </td>
                                @endif



                                @if ($flight->capacity_s != null)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_s'] }}
                                            </div>
                                        </div>
                                    </td>
                                @elseif ($flight->capacity_w != null)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_w'] }}
                                            </div>
                                        </div>
                                    </td>
                                @endif



                                @if ($flight->capacity_m != null)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_m'] }}
                                            </div>
                                        </div>
                                    </td>
                                @elseif ($flight->capacity_y != null)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight_details['flight']['capacity_y'] }}
                                            </div>
                                        </div>
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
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
                                        <div style="background: #edeff5 !important;" class="w-55px h-20px">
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
                                        !empty($flight->pax_jmp_actual) ||
                                        !empty($flight_details['airline']['flag_mvt_ldm']))
                                    @if ($flight->capacity_f != null)
                                        <td class=" text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_a_booked ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div class="d-flex justify-content-center">
                                                    <div style="background: #edeff5 !important;"
                                                        class="w-55px h-20px">
                                                        {{ $flight->pax_c_booked ?? '' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                        <td class=" text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_w_booked ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif


                                    @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                        <td class=" text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_y_booked ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif
                                    <td class=" text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            @php
                                                $totalPax =
                                                    ($flight->pax_a_booked ?? 0) +
                                                    ($flight->pax_c_booked ?? 0) +
                                                    ($flight->pax_w_booked ?? 0) +
                                                    ($flight->pax_y_booked ?? 0);
                                            @endphp
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $totalPax === 0 ? null : $totalPax }}
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                    <td class=" text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight->pax_inf_booked ?? '' }}
                                            </div>
                                        </div>
                                    </td>
                                    @if ($flight->pax_jmp_actual != null)
                                        <td class="text-center border-bottom border-5 border-light">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">

                                                </div>
                                            </div>
                                        </td>
                                    @endif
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
                                        !empty($flight->pax_jmp_actual) ||
                                        !empty($flight_details['airline']['flag_mvt_ldm']))

                                    @if ($flight->capacity_f != null)
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_a_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    @if (!empty($flight->capacity_j) || !empty($flight->capacity_c))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_c_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    @if (!empty($flight->capacity_s) || !empty($flight->capacity_w))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_w_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    @if (!empty($flight->capacity_m) || !empty($flight->capacity_y) || !empty($flight_details['airline']['flag_mvt_ldm']))
                                        <td class="text-center border-bottom border-5 border-white">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_y_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif

                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            @php
                                                $totalPaxActual =
                                                    (int) ($flight->pax_a_actual ?? 0) +
                                                    (int) ($flight->pax_c_actual ?? 0) +
                                                    (int) ($flight->pax_w_actual ?? 0) +
                                                    (int) ($flight->pax_y_actual ?? 0);
                                            @endphp
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $totalPaxActual === 0 ? null : $totalPaxActual }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center border-bottom border-5 border-white">
                                        <div class="d-flex justify-content-center">
                                            <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                {{ $flight->pax_inf_actual == 0 ? '-' : $flight->pax_inf_actual }}
                                            </div>
                                        </div>
                                    </td>
                                    @if ($flight->pax_jmp_actual != null)
                                        <td class="text-center border-bottom border-5 border-light">
                                            <div class="d-flex justify-content-center">
                                                <div style="background: #edeff5 !important;" class="w-55px h-20px">
                                                    {{ $flight->pax_jmp_actual ?? '' }}
                                                </div>
                                            </div>
                                        </td>
                                    @endif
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
                <div class="section min-h-125px pt-0">
                    <table class=" inline-table w-100">
                        <thead>
                            <tr>
                                <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-1 pb-0 border-dark fw-semibold border-opacity-25 align-middle"
                                    colspan="12">
                                    <img src="{{ asset('storage/uploads/sample/ICons/Payload.png') }}"
                                        class="me-2 align-middle">
                                    <b class="align-middle">Payload
                                    </b>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="2" class="text-center fw-semibold">

                                    <u>Cargo</u>
                                </td>
                                <td colspan="2" class="text-center fw-semibold">
                                    <u>Baggage</u>
                                </td>
                                <td colspan="2" class="text-center fw-semibold">
                                    <u>Mail</u>
                                </td>
                                @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                    <td colspan="2" class="text-center fw-semibold">
                                        <u>EIC</u>
                                    </td>
                                @endif
                                @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                    <td colspan="2" class="text-center fw-semibold">
                                        <u>Transit</u>
                                    </td>
                                @endif

                                <td colspan="2" class="text-center fw-semibold ps-4">
                                    Total
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center fs-7 pt-2 ps-4">
                                    PCS
                                </td>
                                <td class="text-center fs-7 pt-2 border-end border-dark border-opacity-25 pe-4">
                                    WT
                                </td>
                                <td class="text-center fs-7 pt-2 ps-4">
                                    PCS
                                </td>
                                <td class="text-center fs-7 pt-2 border-end border-dark border-opacity-25 pe-4">
                                    WT
                                </td>
                                <td class="text-center fs-7 pt-2 ps-4">
                                    PCS
                                </td>
                                <td class="text-center fs-7 pt-2 border-end border-dark border-opacity-25 pe-4">
                                    WT
                                </td>
                                @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                    <td class="text-center fs-7 pt-2 ps-4">
                                        PCS
                                    </td>
                                    <td class="text-center fs-7 pt-2 border-end border-dark border-opacity-25 pe-4">
                                        WT
                                    </td>
                                @endif
                                @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                    <td class="text-center fs-7 pt-2 ps-4">
                                        PCS
                                    </td>
                                    <td class="text-center fs-7 pt-2 border-end border-dark border-opacity-25 pe-4">
                                        WT
                                    </td>
                                @endif
                                <td class="text-center fs-7 pt-2 ps-4" colspan="2">
                                    Weight
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center ps-4">
                                    {{ $flight->cargo_pcs == 0 ? '-' : $flight->cargo_pcs }}
                                </td>
                                <td class="text-center border-end border-dark border-opacity-25 pe-4">
                                    {{ $flight->cargo == 0 ? '-' : $flight->cargo }}

                                </td>
                                <td class="text-center ps-4">
                                    {{ $flight->baggage_pcs == 0 ? '-' : $flight->baggage_pcs }}
                                </td>
                                <td class="text-center border-end border-dark border-opacity-25 pe-4">
                                    {{ $flight->baggage == 0 ? '-' : $flight->baggage }}
                                </td>
                                <td class="text-center ps-4">
                                    {{ $flight->mail_pcs == 0 ? '-' : $flight->mail_pcs }}
                                </td>
                                <td class="text-center border-end border-dark border-opacity-25 pe-4">
                                    {{ $flight->mail == 0 ? '-' : $flight->mail }}
                                </td>
                                @if (!empty($flight->eic_pcs) || !empty($flight->eic))
                                    <td class="text-center ps-4">
                                        {{ $flight->eic_pcs == 0 ? '-' : $flight->eic_pcs }}

                                    </td>

                                    <td class="text-center border-end border-dark border-opacity-25 pe-4">
                                        {{ $flight->eic == 0 ? '-' : $flight->eic }}
                                    </td>
                                @endif

                                @if (!empty($flight->transit_pcs) || !empty($flight->transit))
                                    <td class="text-center fs-7 ps-4">
                                        {{ $flight->transit_pcs ?? '' }}
                                    </td>
                                    <td class="text-center fs-7 border-end border-dark border-opacity-25 pe-4">
                                        {{ $flight->transit ?? '' }}
                                    </td>
                                @endif
                                <td class="text-center fs-7 ps-4">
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
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 col-sm-12">
                <div class="section min-h-300px">
                    {{-- <div class="icon-title">⏱️ PTS</div> --}}
                    <div>
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                                        colspan="6">
                                        <img src="{{ asset('storage/uploads/sample/ICons/PTS.png') }}" height="25px"
                                            class="me-2 align-middle">
                                        <b class="align-middle">PTS </b>
                                    </th>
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
            </div>
            <div class="col-lg-7 col-sm-12">
                <div class="section min-h-300px">
                    <div class="icon-title">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                                        colspan="4">
                                        <img src="{{ asset('storage/uploads/sample/ICons/Staff.png') }}"
                                            class="me-2 align-middle" height="25px">
                                        <b class="align-middle">Staff </b>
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
                                                <div class="col-lg-4 col-sm-6 mt-2">
                                                    <div class="fw-semibold text-start ps-xxl-10 ps-lg-10 ps-md-3">
                                                        {{ $data['abbr'] }}
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-sm-6 mt-2">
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
        </div>

        <div class="row">
            <div class="col-lg-5 col-sm-12">
                <div class="section min-h-300px">
                    <div class="icon-title">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                                        colspan="2">
                                        <img src="{{ asset('storage/uploads/sample/ICons/other.png') }}"
                                            class="me-2 align-middle" height="20px">
                                        <b class="align-middle">Other </b>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>

                                {{-- MBH --}}
                                @if (!empty($pts->mhb_ahl) || !empty($pts->mhb_ahl) || !empty($pts->mhb_dhr))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-6 ps-md-3 pt-3px">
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
            </div>
            <div class="col-lg-7 col-sm-12">
                <div class="section min-h-300px">
                    <div class="icon-title">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                                        colspan="4">
                                        <img src="{{ asset('storage/uploads/sample/ICons/Check-in-Boarding.png') }}"
                                            class="me-2 align-middle" height="20px">
                                        <b class="align-middle">Check-In /
                                            Boarding </b>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($pts->ckin_open) || !empty($pts->ckin_closed))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-6 pt-3px ps-md-3">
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
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-6 pt-3px ps-md-3">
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
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-6 pt-3px ps-md-3">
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
                                            <div class="w-150px fw-semibold ps-xxl-8 ps-lg-6 pt-3px ps-md-3">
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
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 col-sm-12">
                <div class="section min-h-350px">
                    <div class="icon-title">
                        <table class=" inline-table w-100">
                            <thead>
                                <tr>
                                    <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                                        colspan="2">
                                        <img src="{{ asset('storage/uploads/sample/ICons/Ramp.png') }}"
                                            class="me-2 align-middle" height="25px">
                                        <b class="align-middle">RAMP </b>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (!empty($trc->before_arrival) || !empty($trc->before_departure) || !empty($trc->after_departure))
                                    <tr>
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                        <td class="d-flex justify-content-between">
                                            <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                                {{-- @if (!empty($pts->mhb_ahl) || !empty($pts->mhb_ahl) || !empty($pts->mhb_dhr))
                        <tr>
                            <td class="d-flex justify-content-between">
                                <div class="w-100px fw-semibold ps-xxl-8 ps-lg-8 ps-md-3 pt-3px">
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
                    @endif --}}
                                {{-- MBH End --}}


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 col-sm-12">
                <div class="section min-h-350px">
                    <div class="icon-title">
                        <div class="tabLowerTrc1 tables-structure min-h-350px pb-0">
                            <div
                                class="fs-xxl-5 fs-lg-6 border-bottom text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle">
                                <i class="fa-regular text-dark mx-1 fa-chart-bar"></i>
                                <b class="align-middle">Graph </b>
                            </div>
                            <div id="kt_charts_6" class="min-h-300px w-100 ps-4 pe-6"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section min-h-200px">
            <table class=" inline-table w-100">
                <thead>
                    <tr>
                        <th class="fs-xxl-5 fs-lg-6 border-bottom text-start text-capitalize pt-0 pb-1 border-dark fw-semibold border-opacity-25 align-middle"
                            colspan="2">
                            <img src="{{ asset('storage/uploads/sample/ICons/fedback.png') }}">
                            <b class="align-middle">Feedback - Check-In / Gate /
                                Ramp / Other
                            </b>
                        </th>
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
</body>

</html>
