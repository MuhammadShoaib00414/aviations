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
            @if($flight && $flight->airline->picture)
                <img class="logo-img w-125px"
                     src="{{ asset('storage/airline_img/' . $flight->airline->picture) }}"
                     alt="{{ $flight->airline->name }}">
            @endif
        </div>
        <div class="col-2 text-center">
            <div class="fw-bold fs-5">
                Company Name
            </div>
            <div class="fw-semibold fs-8">
                Frankfurt, Germany
            </div>
        </div>
        <div class="col-2">
            <div class="border rounded p-1 border-dark border-opacity-25">
                <div class=" fs-7">
                    Date : <span class="fw-bold fs-6">
                     {{ $flight->flight_datetime ? date('d M Y', strtotime($flight->flight_datetime)) : '' }}
                    </span>
                </div>
                <hr class="my-1">
                <div class=" fs-7">
                    Airport : <span class="fw-bold fs-6">
                        {{ $flight->departureAirport->iata_code ?? '' }} /
                        {{ $flight->arrivalAirport->iata_code ?? '' }}


                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row ">
        <div class="col-lg-5 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure h-md-100">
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
                                    <td>
                                        Airline <span class="mb-0 ms-12">:</span> <b>{{ $flight->airline->name }} </b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        @if(!empty($outbound_pairing_flight))
                                            @php
                                                $aircraftType = \App\Models\Admin\AircraftType::where('id',$outbound_pairing_flight->aircraft_type_id)->select('icao')->first();
                                                $flight_outbound = \App\Models\Admin\Flight::find($outbound_pairing_flight->flight_id);
                                                $delay_codes = \App\Models\Admin\FlightDelays::where('flight_id', $outbound_pairing_flight->flight_id)->get();
                                                $dlCodeDisplay = $delay_codes->map(function ($item) {
                                                      return  $item->delay_type . '' . $item->delay_code;
                                                })->implode('/');

                                                 $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                                                 $totalDelayFormatted = gmdate('H:i', $totalDelaySeconds);
                                            @endphp
                                            <table>
                                                <tr>
                                                    <td colspan="2"><b> Outbound Flight</b></td>
                                                </tr>
                                                <tr>
                                                    <td> Flight No</td>
                                                    <td> : {{$flight_outbound->flight_info}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Type</td>
                                                    <td> : {{$aircraftType->icao}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Reg</td>
                                                    <td> :</td>
                                                </tr>
                                                <tr>
                                                    <td> STD</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight_outbound->std))}}</td>
                                                </tr>
                                                <tr>
                                                    <td> ATD</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight_outbound->sta))}}</td>
                                                </tr>
                                                <tr>
                                                    <td> DL CODE</td>
                                                    <td class="text-danger"> : {{$dlCodeDisplay}}</td>
                                                </tr>
                                                <tr>
                                                    <td> DL TIME</td>
                                                    <td class="text-danger"> : {{$totalDelayFormatted}}</td>
                                                </tr>
                                            </table>
                                        @else
                                            @php
                                                $delay_codes = \App\Models\Admin\FlightDelays::where('flight_id', $flight->id)->get();
                                                $dlCodeDisplay = $delay_codes->map(function ($item) {
                                                      return  $item->delay_type . '' . $item->delay_code;
                                                })->implode('/');

                                                 $totalDelaySeconds = $delay_codes->sum('delay_date') * 60; // Assuming duration is in minutes
                                                 $totalDelayFormatted = gmdate('H:i', $totalDelaySeconds);

                                            @endphp
                                            <table>
                                                <tr>
                                                    <td colspan="2"><b> Outbound Flight</b></td>
                                                </tr>
                                                <tr>
                                                    <td> Flight No</td>
                                                    <td>: {{$flight->flight_info}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Type</td>
                                                    <td>: {{$flight->aircraftType->icao}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Reg</td>
                                                    <td>@if($flight->aircraft)
                                                            :{{ $flight->aircraft->icao_code }}
                                                        @else
                                                            :
                                                        @endif </td>
                                                </tr>
                                                <tr>
                                                    <td> STD</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight->std))}}</td>
                                                </tr>
                                                <tr>
                                                    <td> ATD</td>
                                                    <td> @if($flight->atd)
                                                          :{{ date('d M y H:i', strtotime($flight->atd)) }}
                                                        @else
                                                          :
                                                        @endif</td>
                                                </tr>
                                                <tr>
                                                    <td> DL CODE</td>
                                                    <td class="text-danger">

                                                        :{{$dlCodeDisplay}}</td>
                                                </tr>
                                                <tr>
                                                    <td> DL TIME</td>
                                                    <td class="text-danger"> : {{$totalDelayFormatted}}</td>
                                                </tr>
                                            </table>
                                        @endif
                                    </td>
                                    <td class="align-top">
                                        @if(!empty($inbound_pairing_flight))
                                            @php
                                                $aircraftType = \App\Models\Admin\AircraftType::where('id',$inbound_pairing_flight->aircraft_type_id)->select('icao')->first();
                                               $flight_inbound = \App\Models\Admin\Flight::find($inbound_pairing_flight->flight_id);
                                            @endphp
                                            <table>
                                                <tr>
                                                    <td colspan="2"><b> Inbound Flight</b></td>
                                                </tr>
                                                <tr>
                                                    <td> Flight No</td>
                                                    <td>{{$inbound_pairing_flight->flight_info}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Type</td>
                                                    <td> : {{$aircraftType->icao}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Reg</td>
                                                    <td> :</td>
                                                </tr>
                                                <tr>
                                                    <td> STA</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight_inbound->std))}}</td>
                                                </tr>
                                                <tr>
                                                    <td> ATA</td>
                                                    <td> @if($flight_inbound->ata)
                                                            :{{ date('d M y H:i', strtotime($flight_inbound->ata)) }}
                                                        @else
                                                            :
                                                        @endif</td>
                                                </tr>
                                            </table>
                                        @else
                                            <table>
                                                <tr>
                                                    <td colspan="2"><b> Inbound Flight</b></td>
                                                </tr>
                                                <tr>
                                                    <td> Flight No</td>
                                                    <td>: {{$flight->flight_info}}>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Type</td>
                                                    <td>: {{$flight->aircraftType->icao}}</td>
                                                </tr>
                                                <tr>
                                                    <td> Aircraft Reg</td>
                                                    <td> : 1234</td>
                                                </tr>
                                                <tr>
                                                    <td> STA</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight->std))}}</td>
                                                </tr>
                                                <tr>
                                                    <td> ATA</td>
                                                    <td> : {{date('d M y  H:i', strtotime($flight->sta))}}</td>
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
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure h-md-100">
                <table class=" inline-table w-100">
                    <thead>
                    <tr>
                        <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold" colspan="4">
                            <i class="fa-solid text-dark me-3 ms-1 fa-briefcase"></i> <b>PASSENGERS, BAGGAGE, CARGO,
                                MAIL EIC
                            </b>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 mt-2">
                                    <div class="border border-dark border-opacity-50 rounded p-2">
                                        <div><b>CFG</b></div>
                                        <div class="row">
                                            @if ($flight->capacity_f != null)
                                                <div class="col-3 text-center">
                                                    F
                                                </div>
                                            @else
                                                <div class="col-3 text-center">

                                                </div>
                                            @endif

                                            @if ($flight->capacity_j != null)
                                                <div class="col-3 text-center">
                                                    J
                                                </div>
                                            @elseif ($flight->capacity_c != null)
                                                <div class="col-3 text-center">
                                                    C
                                                </div>
                                            @else
                                                <div class="col-3 text-center">

                                                </div>
                                            @endif

                                            @if ($flight->capacity_s != null)
                                                <div class="col-3 text-center">
                                                    S
                                                </div>
                                            @elseif ($flight->capacity_w != null)
                                                <div class="col-3 text-center">
                                                    W
                                                </div>
                                            @else
                                                <div class="col-3 text-center">

                                                </div>
                                            @endif

                                            @if ($flight->capacity_m != null)
                                                <div class="col-3 text-center">M</div>

                                            @elseif($flight->capacity_y != null)
                                                <div class="col-3 text-center">Y</div>
                                            @else
                                                <div class="col-3 text-center">
                                                </div>
                                            @endif

                                        </div>
                                        <div class="row">
                                            <div class="col-3">
                                                @if ($flight->capacity_f != null)
                                                    {{ $flight->capacity_f }}
                                                @endif
                                            </div>
                                            <div class="col-3">
                                                @if ($flight->capacity_j != null)
                                                    {{ $flight->capacity_j }}
                                                @elseif ($flight->capacity_c != null)
                                                    {{ $flight->capacity_c }}
                                                @endif
                                            </div>
                                            <div class="col-3">
                                                @if ($flight->capacity_s != null)
                                                    {{ $flight->capacity_s }}
                                                @elseif ($flight->capacity_w != null)
                                                    {{ $flight->capacity_w }}
                                                @endif
                                            </div>
                                            <div class="col-3">
                                                @if ($flight->capacity_m != null)
                                                    {{ $flight->capacity_m }}
                                                @elseif ($flight->capacity_y != null)
                                                    {{ $flight->capacity_y }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-sm-6 mt-2">
                                    <div class="border border-dark border-opacity-50 rounded p-2">
                                        <div><b>Booked Pax</b></div>
                                        <div class="row">
                                            <div class="col-2 text-center">
                                                F
                                            </div>
                                            <div class="col-2 text-center">
                                                C
                                            </div>
                                            <div class="col-2 text-center">
                                                W
                                            </div>
                                            <div class="col-2 text-center">
                                                Y
                                            </div>
                                            <div class="col-2 text-center">
                                                Total
                                            </div>
                                            <div class="col-2 text-center">
                                                INF
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-2">
                                                {{ $flight->pax_a_booked ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_c_booked ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_w_booked ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_y_booked ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{
                                                      ($flight->pax_a_booked ?? '0') +
                                                      ($flight->pax_c_booked ?? '0') +
                                                      ($flight->pax_w_booked ?? '0') +
                                                      ($flight->pax_y_booked ?? '0')
                                                  }}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_inf_booked ?? ''}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-sm-6 mt-2">
                                    <div class="border border-dark border-opacity-50 rounded p-2">
                                        <div><b>Actual Pax</b></div>
                                        <div class="row">
                                            <div class="col-2 text-center">
                                                F
                                            </div>
                                            <div class="col-2 text-center">
                                                C
                                            </div>
                                            <div class="col-2 text-center">
                                                W
                                            </div>
                                            <div class="col-2 text-center">
                                                Y
                                            </div>
                                            <div class="col-2 text-center">
                                                Total
                                            </div>
                                            <div class="col-2 text-center">
                                                INF
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-2">
                                                {{ $flight->pax_a_actual ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_c_actual ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_w_actual ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_y_actual ?? ''}}
                                            </div>
                                            <div class="col-2">
                                                {{
                                                      ($flight->pax_a_actual ?? '0') +
                                                      ($flight->pax_c_actual ?? '0') +
                                                      ($flight->pax_w_actual ?? '0') +
                                                      ($flight->pax_y_actual ?? '0')
                                               }}
                                            </div>
                                            <div class="col-2">
                                                {{ $flight->pax_inf_actual ?? ''}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 col-sm-12 mt-2">
                                    <div class="border border-dark border-opacity-50 rounded p-2">
                                        <div><b>Payload</b></div>
                                        <div class="row">
                                            <div class="col-2 text-center">
                                                CARGO
                                            </div>
                                            <div class="col-2 text-center">
                                                BAGGAGE
                                            </div>
                                            <div class="col-2 text-center">
                                                MAIL
                                            </div>
                                            <div class="col-2 text-center">
                                                EIC
                                            </div>
                                            <div class="col-2 text-center">
                                                TRANSIT
                                            </div>
                                            <div class="col-2 text-center">
                                                TOTAL
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-1 text-center">
                                                WT
                                            </div>

                                            <div class="col-1 text-center">
                                                PCS
                                                WT
                                            </div>
                                            <div class="col-1 text-center">
                                                WT
                                            </div>
                                            <div class="col-1 text-center">
                                                WT
                                            </div>
                                            <div class="col-1 text-center">
                                                WT
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-1">
                                                {{$flight->cargo ?? ''}}
                                            </div>
                                            <div class="col-1">
                                                {{$flight->baggage ?? ''}}
                                                {{$flight->baggage_pcs ?? ''}}
                                            </div>
                                            <div class="col-1">
                                                {{$flight->mail ?? ''}}
                                            </div>
                                            <div class="col-1">
                                                {{$flight->eic ?? ''}}
                                            </div>
                                            <div class="col-1">
                                                {{$flight->transit ?? ''}}
                                            </div>
                                            <div class="col-2  text-center">
                                                {{ ($flight->cargo ?? 0) +
                                                    ($flight->baggage ?? 0) +
                                                    ($flight->mail ?? 0) +
                                                    ($flight->eic ?? 0) +
                                                    ($flight->transit ?? 0)
                                                }}
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </td>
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
                                        <textarea type="text" autocomplete="off"
                                                  class="input rounded" rows="2" disabled>{{$record->value}}</textarea>
                                        <label class="user-label">{{$record->name}}</label>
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
                        <td>
                            Actual Ground Time
                        </td>
                        <td>
                            {{$totalTimeOnLand}}
                        </td>
                    </tr>
                    @if(!empty($pts->clearners_on_board) || !empty($pts->clearners_off_board ))
                        <tr>
                            <td>
                                Cleaning Time
                            </td>
                            <td>
                                {{$totalCleaningTime}}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($pts->boarding_start_time) || !empty($pts->last_pax_boarding_at_gate))
                        <tr>
                            <td>
                                Boarding Time
                            </td>
                            <td>
                                {{$totalBoardingTime}}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($pts->fueling_start) || !empty($pts->fueling_completed))
                        <tr>
                            <td>
                                Fueling Time
                            </td>
                            <td>
                                {{$totalFuelingTime}}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($pts->first_bag_loaded) || !empty($pts->last_bag_loaded))
                        <tr>
                            <td>
                                Cargo and Baggage Loading Time (Loading)
                            </td>
                            <td>
                                {{$totalLoadingTime}}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($pts->first_bag_offloaded) || !empty($pts->last_bag_offloaded))
                        <tr>
                            <td>
                                Cargo and Baggage Unloading Time
                            </td>
                            <td>
                                {{$totalUnloadingTime}}
                            </td>
                        </tr>
                    @endif

                    @if(!empty($pts->catering_start) || !empty($pts->catering_end))
                        <tr>
                            <td>
                                Catering Time
                            </td>
                            <td>
                                {{$totalCateringTime}}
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
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>
                            Mechanic FAA / JAAR - Hrs.
                        </td>
                        <td class="w-70px">
                            1
                        </td>
                        <td rowspan="8" class="w-25"> Notes:
                            <div class="fw-bold">
                                Delay 223
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Local Mechanic - Hrs.
                        </td>
                        <td class="w-70px">
                            1
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Supervisor - Hrs
                        </td>
                        <td class="w-70px">
                            3
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Overnight toilet
                        </td>
                        <td class="w-70px">
                            4
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Aseo turn around
                        </td>
                        <td class="w-70px">
                            9
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Ramp Agents
                        </td>
                        <td class="w-70px">
                            8
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Ramp makeup agents
                        </td>
                        <td class="w-70px">
                            4
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Terminal Ramp Agents
                        </td>
                        <td class="w-70px">
                            4
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Ramp agents check-in
                        </td>
                        <td class="w-70px">
                            6
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Additional personnel requested
                        </td>
                        <td class="w-70px">
                            1
                        </td>
                    </tr>
                    </tbody>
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
                            <i class="fa-regular text-dark me-3 ms-1 fa-clock"></i> <b>TIMES </b>
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="d-flex justify-content-between">
                            <div class="">
                                F.O.D.
                            </div>
                            <table>
                                <tbody>
                                <tr>
                                    <td class="w-150px">
                                        Before Arrival
                                    </td>
                                    <td class="px-5">
                                        14:02
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        Before Departure
                                    </td>
                                    <td class="px-5">
                                        14:57
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        After Departure
                                    </td>
                                    <td class="px-5">
                                        15:02
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="d-flex justify-content-between">
                            <div class="">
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
                    <tr>
                        <td class="d-flex justify-content-between">
                            <div class="">
                                Baggage
                            </div>

                            <table>
                                <tbody>
                                <tr>
                                    <td class="w-150px">
                                        AM Open
                                    </td>
                                    <td class="px-5">
                                        14:19
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        First BAG Off-loaded
                                    </td>
                                    <td class="px-5">
                                        {{ $pts && $pts->first_bag_loaded ? date('H:i', strtotime($pts->first_bag_loaded)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        Last BAG Off-loaded
                                    </td>
                                    <td class="px-5">
                                        {{$pts && $pts->last_bag_loaded ? date('H:i', strtotime($pts->last_bag_loaded)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        First suitcase loaded
                                    </td>
                                    <td class="px-5">
                                        14:25
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        BIN closed
                                    </td>
                                    <td class="px-5">
                                        14:42
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="d-flex justify-content-between">
                            <div class="">
                                Baggage in
                                Terminal
                            </div>

                            <table>
                                <tbody>
                                <tr>
                                    <td class="w-150px">
                                        First bag delivered
                                    </td>
                                    <td class="px-5">
                                        14:30
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        Last Bag delivered
                                    </td>
                                    <td class="px-5">
                                        14:39
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="d-flex justify-content-between">
                            <div class="">
                                Cleaning
                            </div>

                            <table>
                                <tbody>
                                <tr>
                                    <td class="w-150px">
                                        Started
                                    </td>
                                    <td class="px-5">
                                        {{$pts && $pts->clearners_on_board ? date('H:i', strtotime($pts->clearners_on_board)) : '' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="w-150px">
                                        Finished
                                    </td>
                                    <td class="px-5">
                                        {{$pts && $pts->clearners_off_board ? date('H:i', strtotime($pts->clearners_off_board)) : '' }}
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
        <div class="col-lg-7 col-sm-12 mt-4">
            <div class="tabLowerTrc1 tables-structure mt-8">
                <div class="mt-4">
                    <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        <i class="fa-regular text-dark me-3 ms-1 fa-chart-bar"></i><b>GRAPH </b>
                    </div>
                    <div id="kt_charts_widget_6" class="h-325px w-100 ps-4 pe-6"></div>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>

<script>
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
        var element = document.getElementById("kt_charts_widget_6");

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
                categories: ["Ground Time","Cleaning","Boarding","Fueling","Loading","Unloading","Catering"],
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
                    formatter: function (val) {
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
                    formatter: function (val) {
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
</script>

