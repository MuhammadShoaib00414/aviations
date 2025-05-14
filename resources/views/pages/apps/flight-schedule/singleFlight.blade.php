<x-default-layout>
    <style>
        #emailGroupsTable_filter {
        display: none;
    }
    </style>
        @section('title', 'Flight Schedule')
        <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

        <main class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <ul class="nav nav-tabs nav-line-tabs mb-2" role="tablist">
                        <li class="nav-item  fs-7 pb-2" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" aria-selected="true"
                                role="tab" tabindex="-1">{{$import_flight_schedule->template_name}} ({{\Carbon\Carbon::parse($import_flight_schedule->from_date)->format('d M y') .'-'. \Carbon\Carbon::parse($import_flight_schedule->to_date)->format('d M y') }})</a>
                        </li>
                    </ul>

                    <div class="data-table table-responsive align-middle mt-3">
                        <table class="table align-middle tableStandard">
                            <thead class="text-center h-20px">
                                <tr class="align-middle">
                                    <th rowspan="1">No</th>
                                    <th rowspan="1">Logo</th>
                                    <th rowspan="1">Airline</th>
                                    <th rowspan="1">IATA</th>
                                    <th rowspan="1">ICAO</th>
                                    <th rowspan="1">Flights</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($import_flight_schedule) && !empty($import_flight_schedule) > 0)
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            @php
                                            $image_path = ($import_flight_schedule->Airline->picture) ? asset('storage/airline_img/' . $import_flight_schedule->Airline->picture) : asset('storage/airline_img/no_logo.png');

                                            @endphp
                                            <a href="{{route('occ.sinlgeFlightDetails',$import_flight_schedule->id)}}" target="_blank">
                                                <img class="ops-airline-logo w-70px" src="{{ $image_path }}">
                                            </a>
                                        </td>

                                        <td><a href="{{route('occ.sinlgeFlightDetails',$import_flight_schedule->id)}}" target="_blank"> {{$import_flight_schedule->Airline?$import_flight_schedule->Airline->name:'-'}}</a></td>

                                        <td>{{$import_flight_schedule->Airline?$import_flight_schedule->Airline->iata:'-'}}</td>
                                        <td>{{$import_flight_schedule->Airline?$import_flight_schedule->Airline->icao:'-'}}</td>

                                        <td>{{$import_flight_schedule->totalFlights()??'-'}}</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>



    </x-default-layout>
