@php
    //$groupedFlightRosters = App\Models\HRM\RosterService::with(['roster', 'service', 'rosterServiceEmployees'])->get();
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
    $rosterservices = \DB::table('roster_services')->where('flight_id', $flight_id)->first();
@endphp
<div class="container">
    <div class="row px-3">
        <div class="col-lg-12 staff-container p-0 mh-500px min-h-175px" data-type="">
            @if (!empty($rosterservices))
                <table class="table-responsive border-bottom w-100 tableStandard mt-3" id="sodTable"
                    style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                    <thead>
                        <tr>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">SLA
                            </th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Staff</th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Start Time</th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Release Time</th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedFlightRosters->groupBy('flight_id') as $flightId => $employeeRosters)
                            @php
                                // Initialize counters
                                $totalStaffReq = 0;
                                $totalStaffMin = 0;
                                $totalStaffAct = 0;
                                $roster_services = \DB::table('roster_services')
                                    ->where('flight_id', $flightId)
                                    ->where('flight_id', '!=', -1)
                                    ->first();
                                $airportid = \DB::table('rosters')
                                    ->select('id', 'airport_id')
                                    ->where('id', $roster_services?->roster_id)
                                    ->where('airline_id', '!=', -1)
                                    ->first();
                                $airport_name = \App\Models\Admin\Airport::select('id', 'iata_code')
                                    ->where('id', $airportid?->airport_id)
                                    ->first();
                                $service = \DB::table('airline_sla_services')->find($roster_services?->service_id);
                                $flight = \App\Models\Admin\Flight::find($flightId);
                                $departure_airport = \App\Models\Admin\Airport::find($flight?->departure_airport_id);
                                $arrival_airport = \App\Models\Admin\Airport::find($flight?->arrival_airport_id);
                                $airline_pic = \DB::table('airline')->find($flight?->airline_id);

                                $flightsArrivalTime =
                                    $service && $service->arrival_service == 1
                                        ? \Carbon\Carbon::parse($flight?->sta)
                                        : \Carbon\Carbon::parse($flight?->std);

                                // Get the required, minimum, and actual staff counts
                                $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->get();
                                foreach ($roster_services as $roster_service) {
                                    $ser = \DB::table('airline_sla_services')
                                        ->select('id', 'dep_staff_req', 'dep_staff_min')
                                        ->where('id', $roster_service->service_id)
                                        ->first();

                                    $totalStaffReq += $ser->dep_staff_req ?? 0;
                                    $totalStaffMin += $ser->dep_staff_min ?? 0;
                                    $staffAct = \DB::table('roster_service_employee')
                                        ->where('roster_service_id', $roster_service->id)
                                        ->count();
                                    $totalStaffAct += $staffAct;
                                }
                            @endphp
                            @if ($flightId != -1 && $flightId == $flight_id)
                                @php
                                    $j = 1;
                                @endphp
                                @foreach ($employeeRosters as $flightt)
                                    @php
                                        $service_sla_data = \DB::table('airline_sla_services')
                                            ->select(
                                                'id',
                                                'airline_sla_id',
                                                'abbr',
                                                'dep_report_time',
                                                'dep_release_time',
                                            )
                                            ->where('id', $flightt->service_id)
                                            ->first();

                                        $sla = \DB::table('airline_sla')
                                            ->select('id', 'service_id')
                                            ->where('id', $service_sla_data?->airline_sla_id)
                                            ->first();

                                        $data = \DB::table('services')
                                            ->select('id', 'color')
                                            ->where('id', $sla?->service_id)
                                            ->first();

                                        $depReportTime = $service_sla_data?->dep_report_time;
                                        $depReleaseTime = $service_sla_data?->dep_release_time;

                                        $employeeCount = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->count();

                                        $employeeroster = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->where('is_active', 1)
                                            ->first();

                                        $timeIn = Carbon::parse($employeeroster->time_in);
                                        $timeOut = Carbon::parse($employeeroster->time_out);

                                        // Get total difference in minutes
                                        $diffInMinutes = $timeOut->diffInMinutes($timeIn);

                                        // Convert to hours and minutes
                                        $hours = floor($diffInMinutes / 60);
                                        $minutes = $diffInMinutes % 60;

                                        $durationDifference = sprintf('%02d:%02d', $hours, $minutes);

                                        // Total hours in a day

                                    @endphp
                                    @php
                                        $employees = \DB::table('roster_service_employee')
                                            ->select(
                                                'id',
                                                'employee_id',
                                                'sla_time_in',
                                                'sla_time_out',
                                                'time_in',
                                                'time_out',
                                                'actual_time_in',
                                                'actual_time_out',
                                            )
                                            ->where('roster_service_id', $flightt->id)
                                            ->where('is_active', 1)
                                            ->get();
                                    @endphp
                                    <tr class="bgLightYellow ">
                                        <td>
                                            <div style="background: {{ $data->color ?? '' }}; border-width: 0 !important; padding: 0 !important;"
                                                class="text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                                {{ $service_sla_data->abbr ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="fw-bold fs-6">

                                            <span
                                                class="label label-warning-ActStaff rounded px-1 h-25px inline-flex text-light fw-normal fs-7 darkbluebg text-light rounded">
                                                {{ $service?->arrival_service == 1 ? 'ARRIVAL' : 'DEPARTURE' }}</span>
                                            <span class="label fw-bold fs-8 text-dark ps-3">Required :
                                                {{ count($employees) }}</span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <span
                                                class="label label-warning-slaStaff p-1 text-light fw-normal fs-8 me-0"
                                                style="border-radius: 0.2rem;margin-left:0.2rem">SLA</span>
                                            <span class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">
                                                {{ $employeeroster && $employeeroster->sla_time_in
                                                    ? \Carbon\Carbon::parse($employeeroster->sla_time_in)->format('j-M-y H:i')
                                                    : '' }}
                                            </span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <span
                                                class="label label-warning-slaStaff p-1 text-light fw-normal fs-8 me-0"
                                                style="border-radius: 0.2rem;margin-left:0.2rem">SLA</span>
                                            <span
                                                class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">{{ $employeeroster && $employeeroster->sla_time_out
                                                    ? \Carbon\Carbon::parse($employeeroster->sla_time_out)->format('j-M-y H:i')
                                                    : '' }}</span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <!-- <span
                                                                                                                                                                                                            class="label label-warning-ActStaff p-1 text-light fw-normal fs-8 ms-10 style="border-radius: 0.2rem"">ACT</span> -->
                                            <span class="label fw-bold fs-8 text-dark ps-0">
                                                {{ $durationDifference ?? '0' }}</span>
                                        </td>
                                    </tr>


                                    <tr class="cursor-pointer" style="display:none">
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            {{ $j++ }}</td>
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            {{ $service_sla_data->abbr ?? 'N/A' }}</td>
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">


                                            {{ $employeeroster && $employeeroster->time_in
                                                ? \Carbon\Carbon::parse($employeeroster->time_in)->format('j-M-y H:i')
                                                : '' }}
                                        </td>
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">

                                            {{ $employeeroster && $employeeroster->time_out
                                                ? \Carbon\Carbon::parse($employeeroster->time_out)->format('j-M-y H:i')
                                                : '' }}
                                        </td>

                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">

                                            {{ $durationDifference ?? '0' }}</td>
                                        <!-- <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">{{ $service_sla_data->dep_staff_req ?? '0' }}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <td>{{ $service_sla_data->dep_staff_min ?? '0' }}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <td>{{ $employeeCount ?? '0' }}</td> -->
                                    </tr>


                                    @foreach ($employees as $index => $emp)
                                        <tr>
                                            @php
                                                $employee = \DB::table('hrm_employees')
                                                    ->select('id', 'first_name', 'last_name')
                                                    ->where('id', $emp->employee_id)
                                                    ->first();
                                                $timeInSla = Carbon::parse($emp->sla_time_in);
                                                $timeOutSla = Carbon::parse($emp->sla_time_out);
                                                // Get the difference in hours and minutes
                                                $diffInHoursAndMinutes = $timeOutSla->diff($timeInSla)->format('%h:%i');

                                                $timeIn = Carbon::parse($emp->time_in);
                                                $timeOut = Carbon::parse($emp->time_out);
                                                // Get the difference in hours and minutes
                                                $diffInHoursAndMinutesPLN = $timeOut->diff($timeIn)->format('%h:%i');

                                                if ($emp->actual_time_in && $emp->actual_time_out) {
                                                    $timeInACT = Carbon::parse($emp->actual_time_in);
                                                    $timeOutACT = Carbon::parse($emp->actual_time_out);
                                                    $diffInHoursAndMinutesACT = $timeOutACT
                                                        ->diff($timeInACT)
                                                        ->format('%h:%i');
                                                } else {
                                                    $diffInHoursAndMinutesACT = ''; // or 'N/A'
                                                }

                                            @endphp

                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center  text-center text-nowrap">{{ $index + 1 }}</td>
                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-nowrap">

                                                {{ $airport_name->iata_code ?? 'N/A' }} -

                                                {{ $employee?->first_name }}
                                                {{ $employee?->last_name }}


                                            </td>
                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center text-nowrap">

                                                <div class="fs-8 ">
                                                    <span
                                                        class="label label-warning-PlnStaff p-1 text-light fw-normal fs-8 me-0"
                                                        style="border-radius: 0.2rem;margin-left:0.2rem">PLN</span>
                                                    <span
                                                        class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">
                                                        {{ $emp && $emp->time_in ? \Carbon\Carbon::parse($emp->time_in)->format('j-M-y H:i') : '' }}
                                                    </span>
                                                </div>
                                                <div class="fs-8 mt-2">
                                                    <span
                                                        class="label label-warning-ActStaff p-1 text-light fw-normal fs-8 me-0"
                                                        style="border-radius: 0.2rem;margin-left:0.2rem">ACT</span>
                                                    <span
                                                        class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">
                                                        {{ $emp && $emp->actual_time_in ? \Carbon\Carbon::parse($emp->actual_time_in)->format('j-M-y H:i') : '' }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center text-nowrap">
                                                <div class="fs-8 ">
                                                    <span
                                                        class="label label-warning-PlnStaff p-1 text-light fw-normal fs-8 me-0"
                                                        style="border-radius: 0.2rem;margin-left:0.2rem">PLN</span>
                                                    <span
                                                        class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">
                                                        {{ $emp && $emp->time_out ? \Carbon\Carbon::parse($emp->time_out)->format('j-M-y H:i') : '' }}
                                                    </span>
                                                </div>
                                                <div class="fs-8 mt-2">
                                                    <span
                                                        class="label label-warning-ActStaff p-1 text-light fw-normal fs-8 me-0"
                                                        style="border-radius: 0.2rem;margin-left:0.2rem">ACT</span>
                                                    <span
                                                        class="label fw-bold fs-8 text-dark ps-0 d-inline-flex w-87px">
                                                        {{ $emp && $emp->actual_time_out ? \Carbon\Carbon::parse($emp->actual_time_out)->format('j-M-y H:i') : '' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center text-nowrap">
                                                <div class="fs-8 ">
                                                    {{ $diffInHoursAndMinutesPLN }}
                                                </div>
                                                <div class="fs-8 mt-2">
                                                    {{ $diffInHoursAndMinutesACT }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            @endif
                        @endforeach
                    </tbody>
                </table>
            @else
                {{-- Not Roster Data --}}
                <table class="table-responsive border-bottom w-100 tableStandard mt-3" id="sodTable"
                    style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                    <thead>
                        <tr>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">SLA
                            </th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Start Time</th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Release Time</th>
                            <th class="fw-light text-center fs-7 text-dark bg-gray-200"
                                style="font-weight: 300 !important">
                                Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($flights as $key => $flight)
                            @php
                                if ($flight->turnaround_service == 1) {
                                    $turn_paired = app()
                                        ->make('App\Services\FilghtSlaService')
                                        ->getTurnPaired($flight->flight_info, $startDate, $endDate);
                                    if ($turn_paired) {
                                        $times = calculate_flight_turnaround_time(
                                            $flight->std,
                                            $turn_paired->sta,
                                            $turn_paired->turn_report_type,
                                            $turn_paired->turn_release_type,
                                            $flight->turn_report_type,
                                            $flight->turn_release_type,
                                            $flight->turn_release_time,
                                            $flight->turn_report_time,
                                            $turn_paired->turn_report_time,
                                            $turn_paired->turn_release_time,
                                        );
                                    }
                                } else {
                                    $times = calculate_flight_time(
                                        $flights[0]->std,
                                        $flights[0]->sta,
                                        $flight->arr_report_type,
                                        $flight->arr_release_type,
                                        $flight->dep_report_type,
                                        $flight->dep_release_type,
                                        $flight->dep_release_time,
                                        $flight->dep_report_time,
                                        $flight->arr_report_time,
                                        $flight->arr_release_time,
                                        $flight->departure_service,
                                        $flight->arrival_service,
                                    );
                                }

                                $dataService = \DB::table('services')
                                    ->select('color')
                                    ->where('abbr', $flight->abbr)
                                    ->first();
                            @endphp

                            <tr class="bgLightYellow ">
                                <td class="fw-bold d-flex justify-content-center fs-6">
                                    <div style="background: {{ $dataService->color ?? '' }}; border-width: 0 !important; padding: 0 !important;"
                                        class="text-white rounded h-25px fs-7 d-flex w-90px justify-content-center align-items-center text-center">
                                        {{ $flight->abbr }}
                                    </div>
                                </td>
                                <td class="fw-bold text-center fs-6"
                                    style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                    <span
                                        class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-8 me-0"
                                        style="border-radius: 0.2rem;">SLA</span>
                                    <span class="label fw-bold fs-8 text-dark ps-0">
                                        {{ dateTimeFormate($times['startTime'], 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="fw-bold text-center fs-8"
                                    style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                    <span
                                        class="label label-warning-slaStaff rounded p-1 text-light fw-normal fs-8 me-0"
                                        style="border-radius: 0.2rem;">SLA</span>
                                    <span class="label fw-bold fs-8 text-dark ps-0">
                                        {{ dateTimeFormate($times['endTime'], 'd M Y H:i') }}
                                    </span>
                                </td>
                                <td class="fw-bold text-center fs-6"
                                    style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">

                                    <span class="label fw-bold fs-8 text-dark ps-0">
                                        {{ \Carbon\Carbon::createFromFormat('H:i', dateTimeFormate($times['startTime'], 'H:i'))->diff(\Carbon\Carbon::createFromFormat('H:i', dateTimeFormate($times['endTime'], 'H:i')))->format('%H:%I') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @endif
        </div>
    </div>

</div>
