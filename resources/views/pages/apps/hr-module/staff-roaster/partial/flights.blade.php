@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
<table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
    <thead class="">
        <tr>
            <th class="px-5">No</th>
            <th nowrap="nowrap" class="px-5">Details</th>
            <th class="w-50">Services</th>
        </tr>
    </thead>
    <tbody>
        {{-- @php
            $i = 1;
        @endphp
        @foreach ($groupedFlightRosters->groupBy('flight_id') as $flightId => $employeeRosters)
            @php
                $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->first();
                $service = \DB::table('airline_sla_services')->find($roster_services->service_id);
                $flight = \App\Models\Admin\Flight::find($flightId);
                $departure_airport = \App\Models\Admin\Airport::find($flight->departure_airport_id);
                $arrival_airport = \App\Models\Admin\Airport::find($flight->arrival_airport_id);
                $airline_pic = \DB::table('airline')->find($flight->airline_id);
                $flightsArrivalTime =
                    $service && $service->arrival_service == 1
                        ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                        : \Carbon\Carbon::parse($flight->scheduled_departure_time);



                $startTime = $flightsArrivalTime->copy()->sub($depReportInterval);
                $endTime =
                    $depReleaseTime && $depReleaseTime != 0
                        ? $flightsArrivalTime->copy()->addMinutes($depReleaseTime)
                        : $flightsArrivalTime;
                $durationDifference = $startTime && $endTime ? $endTime->diff($startTime)->format('%H:%I') : 'N/A';
                $formattedStartTime = $startTime ? $startTime->format('j-M-y H:i') : 'N/A';
                $formattedEndTime = $endTime ? $endTime->format('j-M-y H:i') : 'N/A';
            @endphp
            <tr>
                <td>{{ $i++ }}</td>
                <td>
                    <div class="row">
                        <div class="col-3">
                            <div class="staff-img d-flex align-items-start mb-2">
                                @if ($airline_pic && $airline_pic->picture)
                                    <img src="{{ asset('storage/airline_img/' . $airline_pic->picture) }}" alt=""
                                        class="align-self-start rounded mh-45px mw-100px">
                                @else
                                    <img src="{{ asset('storage/airline_img/no_logo.png') }}" alt="No Logo"
                                        class="align-self-start rounded mh-45px mw-100px">
                                @endif
                            </div>
                            <div class="text-warning text-start mb-2">
                                {{ $flight->flight_info ?? 'N/A' }}
                            </div>
                            <div class="text-warning text-start mb-2">
                                {{ $departure_airport->iata_code ?? 'N/A' }}
                                -
                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                            </div>
                            <div class="deleteBtn rounded py-1 min-w-90px">
                                Minimun Not Met
                            </div>
                        </div>
                        <div class="col-9">
                            <div class="d-flex align-items-center w-100">
                                <div class="w-125px fs-5 text-start">
                                    station:
                                </div>
                                <div class="bg-warning text-light py-1 rounded me-2 w-75">
                                    {{ $airport_name->iata_code ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-125px fs-5 text-start">
                                    Service Type:
                                </div>
                                <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                    @if ($service->arrival_service == 1)
                                        ARRIVAL
                                    @else
                                        DEPARTURE
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-100px fs-5 text-start">
                                    STA/PTA:
                                </div>
                                <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-55px">
                                    @if ($service->arrival_service == 1)
                                        STA
                                    @else
                                        STD
                                    @endif
                                </div>
                                <div class="text-warning fs-5">
                                    {{ $flightsArrivalTime->format('d M y H:i') }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-80px fs-5 text-start">
                                    Staff Req:
                                </div>
                                <div class="w-40px text-warning fs-5 text-start">
                                    5
                                </div>
                                <div class="w-40px fs-5 text-start">
                                    Min:
                                </div>
                                <div class="w-50px text-warning fs-5 text-start">
                                    5
                                </div>
                                <div class="w-40px fs-5 text-start">
                                    Act:
                                </div>
                                <div class="w-50px text-warning fs-5 text-start">
                                    5
                                </div>
                            </div>
                        </div>
                    </div>
                </td>
                <td class="p-0">
                    <div class="data-table table-responsive align-top">
                        <table class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Service</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Report Time</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Release Time
                                    </th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration (mins)
                                    </th>
                                    <th colspan="3">Setting (Hrs)</th>
                                </tr>
                                <tr>
                                    <th nowrap="nowrap" class="px-5">Req</th>
                                    <th nowrap="nowrap" class="px-5">Min</th>
                                    <th nowrap="nowrap" class="px-5">Act</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($employeeRosters as $flightt)
                                    @php
                                        $service_name = \DB::table('services')
                                            ->where('id', $flightt->service_id)
                                            ->first();

                                        $service_sla_data = \DB::table('airline_sla_services')
                                            ->where('id', $roster_services->service_id)
                                            ->first();
                                    @endphp
                                    <tr data-bs-toggle="collapse" data-bs-target="#collapse_{{ $flightt->id }}"
                                        aria-expanded="false" aria-controls="collapse_{{ $flightt->id }}"
                                        class="cursor-pointer">
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $service_name->abbr ?? 'N/A' }}</td>
                                      =
                                        <td>{{ $formattedStartTime }}</td>
                                        <td>{{ $formattedEndTime }}</td>
                                        <td>{{ $durationDifference }}</td>
                                        <td>{{ $service_sla_data->dep_staff_req }}</td>
                                        <td>{{ $service_sla_data->dep_staff_min }}</td>
                                        <td>0</td>
                                    </tr>

                                    @php
                                        $employees = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->get();
                                    @endphp
                                    <tr class="collapse" id="collapse_{{ $flightt->id }}">
                                        <td colspan="8" class="p-0">
                                            <div class="data-table table-responsive">
                                                <table
                                                    class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                    <thead>
                                                        <tr>
                                                            <th class="px-5">No</th>
                                                            <th class="px-5">Staff Details</th>
                                                            <th class="px-5">Report Time</th>
                                                            <th class="px-5">Release Time</th>
                                                            <th class="px-5">Duration</th>
                                                            <th class="px-5">Rest Time</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($employees as $index => $emp)
                                                            @php
                                                                $employee = \DB::table('hrm_employees')
                                                                    ->whereUserId($emp->employee_id)
                                                                    ->first();
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        {{ $airport_name->iata_code ?? 'N/A' }}</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        {{ $employee?->first_name }}
                                                                        {{ $employee?->last_name }}</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rostered</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 15:05</td>
                                                                <td class="text-nowrap">14 Feb 24 21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </td>
            </tr>
        @endforeach --}}

        @php
            $i = 1;
        @endphp
        @foreach ($groupedFlightRosters->groupBy('flight_id') as $flightId => $employeeRosters)

            @php
                // Initialize counters
                $totalStaffReq = 0;
                $totalStaffMin = 0;
                $totalStaffAct = 0;

                $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->first();

                $airportid = \DB::table('rosters')->where('id', $roster_services->roster_id)->first();

                $airport_name = \App\Models\Admin\Airport::find($airportid->airport_id);


                $service = \DB::table('airline_sla_services')->find($roster_services->service_id);
                $flight = \App\Models\Admin\Flight::find($flightId);
                $departure_airport = \App\Models\Admin\Airport::find($flight->departure_airport_id);
                $arrival_airport = \App\Models\Admin\Airport::find($flight->arrival_airport_id);
                $airline_pic = \DB::table('airline')->find($flight->airline_id);




                $flightsArrivalTime =
                    $service && $service->arrival_service == 1
                        ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                        : \Carbon\Carbon::parse($flight->scheduled_departure_time);

                // Get the required, minimum, and actual staff counts
                $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->get();
                foreach ($roster_services as $roster_service) {
                    $service = \DB::table('airline_sla_services')->find($roster_service->service_id);
                    $totalStaffReq += $service->dep_staff_req ?? 0;
                    $totalStaffMin += $service->dep_staff_min ?? 0;
                    $staffAct = \DB::table('roster_service_employee')
                        ->where('roster_service_id', $roster_service->id)
                        ->count();
                    $totalStaffAct += $staffAct;
                }
            @endphp

            <tr>
                <td>{{ $i++ }}</td>
                <td>
                    <div class="row">
                        <div class="col-4">
                            <!-- Airline Picture and Flight Information -->
                            <div class="staff-img d-flex align-items-start mb-2">
                                @if ($airline_pic && $airline_pic->picture)
                                    <img src="{{ asset('storage/airline_img/' . $airline_pic->picture) }}" alt=""
                                        class="align-self-start rounded mh-45px mw-100px">
                                @else
                                    <img src="{{ asset('storage/airline_img/no_logo.png') }}" alt="No Logo"
                                        class="align-self-start rounded mh-45px mw-100px">
                                @endif
                            </div>
                            <div class="text-warning text-start mb-2">
                                {{ $flight->flight_info ?? 'N/A' }}
                            </div>
                            <div class="text-warning text-start mb-2">
                                {{ $departure_airport->iata_code ?? 'N/A' }} -
                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                            </div>

                            {{-- Minimun Not Met --}}
                            @if ($totalStaffMin < $totalStaffAct )
                                <div class="greenBtn rounded py-1 min-w-90px">
                                    Requirement Met
                                </div>
                            @else
                                <div class="deleteBtn rounded py-1 min-w-90px">
                                    Minimum Not Met
                                </div>
                            @endif

                        </div>
                        <div class="col-8">
                            <!-- Service Information -->
                            <div class="d-flex align-items-center w-100">
                                <div class="w-125px fs-5 text-start">Station:</div>
                                <div class="bg-warning text-light py-1 rounded me-2 w-75">
                                    {{ $airport_name->iata_code ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-125px fs-5 text-start">Service Type:</div>
                                <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                    {{ $service->arrival_service == 1 ? 'ARRIVAL' : 'DEPARTURE' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-100px fs-5 text-start">STA/PTA:</div>
                                <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-55px">
                                    {{ $service->arrival_service == 1 ? 'STA' : 'STD' }}
                                </div>
                                <div class="text-warning fs-5">
                                    {{ $flightsArrivalTime->format('d M y H:i') }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-80px fs-5 text-start">Staff Req:</div>
                                <div class="w-40px text-warning fs-5 text-start">{{ $totalStaffReq }}</div>
                                <div class="w-40px fs-5 text-start">Min:</div>
                                <div class="w-50px text-warning fs-5 text-start">{{ $totalStaffMin }}</div>
                                <div class="w-40px fs-5 text-start">Act:</div>
                                <div class="w-50px text-warning fs-5 text-start">{{ $totalStaffAct }}</div>
                            </div>

                        </div>
                    </div>
                </td>
                <td class="p-0">
                    <div class="data-table table-responsive align-top">
                        <table class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Service</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Report Time</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Release Time</th>
                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration (mins)</th>
                                    <th colspan="3">Setting (Hrs)</th>
                                </tr>
                                <tr>
                                    <th nowrap="nowrap" class="px-5">Req</th>
                                    <th nowrap="nowrap" class="px-5">Min</th>
                                    <th nowrap="nowrap" class="px-5">Act</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $j = 1;
                                @endphp
                                @foreach ($employeeRosters as $flightt)
                                    @php
                                        $service_name = \DB::table('airline_sla_services')
                                            ->where('id', $flightt->service_id)
                                            ->first();
                                        $service_sla_data = \DB::table('airline_sla_services')
                                            ->where('id', $flightt->service_id)
                                            ->first();

                                        $depReportTime = intval($service_sla_data->dep_report_time);
                                        $depReleaseTime = intval($service_sla_data->dep_release_time);
                                        $depReportInterval = \Carbon\CarbonInterval::minutes($depReportTime);
                                        $startTime = $flightsArrivalTime->copy()->sub($depReportInterval);
                                        $endTime =
                                            $depReleaseTime && $depReleaseTime != 0
                                                ? $flightsArrivalTime->copy()->addMinutes($depReleaseTime)
                                                : $flightsArrivalTime;
                                        $durationDifference =
                                            $startTime && $endTime
                                                ? $endTime->diff($startTime)->format('%H:%I')
                                                : 'N/A';
                                        $formattedStartTime = $startTime ? $startTime->format('j-M-y H:i') : 'N/A';
                                        $formattedEndTime = $endTime ? $endTime->format('j-M-y H:i') : 'N/A';
                                        $employeeCount = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->count();
                                    @endphp
                                    <tr data-bs-toggle="collapse" data-bs-target="#collapse_{{ $flightt->id }}"
                                        aria-expanded="false" aria-controls="collapse_{{ $flightt->id }}"
                                        class="cursor-pointer">
                                        <td>{{ $j++ }}</td>
                                        <td>{{ $service_name->abbr ?? 'N/A' }}</td>
                                        <td>{{ $formattedStartTime }}</td>
                                        <td>{{ $formattedEndTime }}</td>
                                        <td>{{ $durationDifference ?? '0' }}</td>
                                        <td>{{ $service_sla_data->dep_staff_req ?? '0' }}</td>
                                        <td>{{ $service_sla_data->dep_staff_min ?? '0' }}</td>
                                        <td>{{ $employeeCount ?? '0' }}</td>
                                    </tr>
                                    @php
                                        $employees = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->get();
                                    @endphp
                                    <tr class="collapse" id="collapse_{{ $flightt->id }}">
                                        <td colspan="8" class="p-0">
                                            <div class="data-table table-responsive">
                                                <table
                                                    class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                    <thead>
                                                        <tr>
                                                            <th class="px-5">No</th>
                                                            <th class="px-5">Staff Details</th>
                                                            <th class="px-5">Report Time</th>
                                                            <th class="px-5">Release Time</th>
                                                            <th class="px-5">Duration</th>
                                                            {{-- <th class="px-5">Rest Time</th> --}}
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($employees as $index => $emp)
                                                            @php
                                                                $employee = \DB::table('hrm_employees')
                                                                    ->whereUserId($emp->employee_id)
                                                                    ->first();
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        {{ $airport_name->iata_code ?? 'N/A' }}</div>
                                                                    <div class="fs-6 w-150px text-start mx-2 text-nowrap ">
                                                                        {{ $employee?->first_name }}
                                                                        {{ $employee?->last_name }}</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rostered</div>
                                                                </td>
                                                                <td>{{ $formattedStartTime }}</td>
                                                                <td>{{ $formattedEndTime }}</td>
                                                                <td>{{ $durationDifference }}</td>
                                                                {{-- <td></td> --}}
                                                            </tr>
                                                        @endforeach


                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        @endforeach


    </tbody>
</table>
<div class="container">
    <h1>Service Times</h1>

    @php

        // function calculateTotalTimeSpent(array $services)
        // {
        //     usort($services, function ($a, $b) {
        //         return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
        //     });

        //     $totalTimeSpent = [];
        //     $lastEndTime = Carbon::createFromTimestamp(0);

        //     foreach ($services as $index => $service) {
        //         $start = $service['start_datetime'];
        //         $end = $service['end_datetime'];

        //         if ($lastEndTime !== null && $start->lt($lastEndTime)) {
        //             $start = $lastEndTime;
        //         }

        //         if ($start->lt($end)) {
        //             $totalTimeSpent[$index] = $start->diffInMinutes($end);
        //         } else {
        //             $totalTimeSpent[$index] = 0;
        //         }

        //         $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
        //     }

        //     return $totalTimeSpent;
        // }

        // Example usage
        $services = [
            // ['start_datetime' => Carbon::parse('2024-08-29 01:00:00'), 'end_datetime' => Carbon::parse('2024-08-29 03:00:00')],
            // ['start_datetime' => Carbon::parse('2024-08-29 02:00:00'), 'end_datetime' => Carbon::parse('2024-08-29 04:00:00')],
            // ['start_datetime' => Carbon::parse('2024-08-29 05:00:00'), 'end_datetime' => Carbon::parse('2024-08-29 06:00:00')],
            // Add more services as needed

            ['start_datetime' => Carbon::parse('2024-08-01 10:48:00'), 'end_datetime' => Carbon::parse('2024-08-01 15:18:00')],
            // ['start_datetime' => Carbon::parse('2024-08-01 08:16:00'), 'end_datetime' => Carbon::parse('2024-08-01 11:01:00')],
            // ['start_datetime' => Carbon::parse('2024-08-01 10:16:00'), 'end_datetime' => Carbon::parse('2024-08-01 10:16:00')],

        ];

        // $totalTimeSpent = calculateTotalTimeSpent($services);
    @endphp

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Service #</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Total Time Spent (minutes)</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($services as $index => $service)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $service['start_datetime']->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $service['end_datetime']->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $totalTimeSpent[$index] }} minutes</td>
                </tr>
            @endforeach --}}
        </tbody>
    </table>
</div>
