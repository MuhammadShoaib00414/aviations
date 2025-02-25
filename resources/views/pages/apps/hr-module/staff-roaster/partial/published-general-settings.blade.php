
@php
    $i = 1;
    $airportid = \DB::table('rosters')
        ->where('id', $selectedRoster?->id)
        ->where('airline_id', '!=', -1)
        ->first();
@endphp

 @if (isset($airportid) && $airportid->status  == 1)


<div class="table-responsive">
    <table class="table tableStandard my-2">
        <thead>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">
                    <h3>General Settings</h3>
                </td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">Staff Assignment</td>
                <td style="padding: 3px 8px!important;text-align:start !important"></td>
            </tr>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">Max Hours</td>
                <td style="padding: 3px 8px!important;text-align:start !important">{{ $airportid->max_hours ?? 0 }}</td>
            </tr>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">Min Hours</td>
                <td style="padding: 3px 8px!important;text-align:start !important">{{ $airportid->min_hours ?? 0 }}</td>
            </tr>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">Min Rest Time</td>
                <td style="padding: 3px 8px!important;text-align:start !important">{{ $airportid->min_res_time ?? 0  }}</td>
            </tr>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">Airport License Check</td>
                <td style="padding: 3px 8px!important;text-align:start !important">
                    @if ($airportid->airport_license == 1)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                            </path>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                            </path>
                        </svg>
                    @endif
                </td>

            </tr>
            <tr>

                <td style="padding: 3px 8px!important;text-align:start !important">Airline License Check</td>
                <td style="padding: 3px 8px!important;text-align:start !important">
                    @if ($airportid->airport_license == 1)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                            <path
                                d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                            </path>
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                            </path>
                        </svg>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div class="table-responsive">
    <table class="table tableStandard my-2">
        <thead>
            <tr>
                <td style="padding: 3px 8px!important;text-align:start !important">
                    <h3>Manual Staff Assignment</h3>
                </td>
            </tr>
        </thead>
        <tbody>
            @foreach ($groupedFlightRosters->where('roster_id', $selectedRoster->id)->groupBy('flight_id') as $flightId => $employeeRosters)
                @php

                    $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->where('flight_id', '!=', -1)->first();

                    $airportid = \DB::table('rosters')
                        ->where('id', $roster_services?->roster_id)
                        ->where('airline_id', '!=', -1)
                        ->first();

                    $airport_name = \App\Models\Admin\Airport::find($airportid?->airport_id);

                    $service = \DB::table('airline_sla_services')->find($roster_services?->service_id);
                    $flight = \App\Models\Admin\Flight::find($flightId);
                    $departure_airport = \App\Models\Admin\Airport::find($flight?->departure_airport_id);
                    $arrival_airport = \App\Models\Admin\Airport::find($flight?->arrival_airport_id);
                    $airline_pic = \DB::table('airline')->find($flight?->airline_id);

                    $flightsArrivalTime =
                        $service && $service->arrival_service == 1
                            ? \Carbon\Carbon::parse($flight?->scheduled_arrival_time)
                            : \Carbon\Carbon::parse($flight?->scheduled_departure_time);

                    // Get the required, minimum, and actual staff counts
                    $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->get();


                    $departure_airport = \App\Models\Admin\Airport::find($flight?->departure_airport_id);
                    $arrival_airport = \App\Models\Admin\Airport::find($flight?->arrival_airport_id);


                @endphp

                <tr>
                    <td style="padding: 3px 8px!important;width:25%">
                        <div class="BlueBg text-light py-1 rounded  text-center me-2 w-55px">
                            {{ $i++ }}. Flight</div>
                    </td>
                    <td style="padding: 3px 8px!important;text-align:start !important">


                        {{ $flight?->flight_info ?? 'N/A' }} ( {{ $departure_airport?->iata_code ?? 'N/A' }}
                        -
                        {{ $arrival_airport?->iata_code ?? 'N/A' }}) PTD | {{ \Carbon\Carbon::parse($flight?->flight_datetime)->format('d-M-Y H:i') }}
                    </td>
                </tr>

                <tr>
                    <td style="padding: 3px 8px!important;text-align:start !important">Services Assigned</td>
                    <td style="padding: 3px 8px!important;text-align:start !important">Staff Assigned</td>
                </tr>
                <tr>
                    <td style="padding: 3px 8px!important;text-align:start !important">1) {{ $service?->abbr}}</td>
                    <td style="padding: 3px 8px!important;text-align:start !important">1) {{$airport_name?->iata_code}}-Mahesh Gur</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
