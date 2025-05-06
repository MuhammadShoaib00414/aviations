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
                                        ? \Carbon\Carbon::parse($flight?->sta)
                                        : \Carbon\Carbon::parse($flight?->std);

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
                            @if ($flightId != -1 && $flightId == $flight_id)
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

                                        $depReportTime = intval($service_sla_data?->dep_report_time);
                                        $depReleaseTime = intval($service_sla_data?->dep_release_time);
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

                                        $employeeroster = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->first();

                                        // Total hours in a day

                                    @endphp
                                    @php
                                        $employees = \DB::table('roster_service_employee')
                                            ->where('roster_service_id', $flightt->id)
                                            ->get();
                                    @endphp
                                    <tr class="bgLightYellow ">
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"><span
                                                class="label font-sm label-warning-ActStaff rounded px-1 text-light fw-normal fs-9">
                                                {{ $service_name->abbr ?? 'N/A' }}</span>
                                        </td>
                                        <td class="fw-bold fs-6">

                                            <span
                                                class="label label-warning-ActStaff rounded px-1 text-light fw-normal fs-9 darkbluebg text-light rounded">
                                                {{ $service?->arrival_service == 1 ? 'ARRIVAL' : 'DEPARTURE' }}</span>
                                            <span class="label fw-bold fs-9 text-dark ps-3">Required :
                                                {{ count($employees) }}</span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <span
                                                class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                            <span class="label fw-bold fs-9 text-dark ps-0">
                                                {{ $employeeroster && $employeeroster->sla_time_in
                                                    ? \Carbon\Carbon::parse($employeeroster->sla_time_in)->format('j-M-y H:i')
                                                    : '' }}
                                            </span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <span
                                                class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                            <span
                                                class="label fw-bold fs-9 text-dark ps-0">{{ $employeeroster && $employeeroster->sla_time_out
                                                    ? \Carbon\Carbon::parse($employeeroster->sla_time_out)->format('j-M-y H:i')
                                                    : '' }}</span>
                                        </td>
                                        <td class="fw-bold text-center fs-6"
                                            style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            <!-- <span
                                                                                                                                                                                                            class="label label-warning-ActStaff rounded px-1 text-light fw-normal fs-9 ms-10">ACT</span> -->
                                            <span class="label fw-bold fs-9 text-dark ps-0">
                                                {{ $durationDifference ?? '0' }}</span>
                                        </td>
                                    </tr>


                                    <tr class="cursor-pointer" style="display:none">
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            {{ $j++ }}</td>
                                        <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                            {{ $service_name->abbr ?? 'N/A' }}</td>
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

                                                $timeInACT = Carbon::parse($emp->time_in);
                                                $timeOutACT = Carbon::parse($emp->time_out);
                                                // Get the difference in hours and minutes
                                                $diffInHoursAndMinutesACT = $timeOutACT
                                                    ->diff($timeInACT)
                                                    ->format('%h:%i');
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

                                                <div class="fs-9 ">
                                                    <span
                                                        class="label label-warning-PlnStaff rounded px-1 text-light fw-normal me-0 fs-9">PLN</span>
                                                    {{ $emp && $emp->time_in ? \Carbon\Carbon::parse($emp->time_in)->format('j-M-y H:i') : '' }}
                                                </div>
                                                <div class="fs-9 mt-1">
                                                    <span
                                                        class="label label-warning-ActStaff mt-2 rounded px-1 text-light fw-normal me-0 fs-9">ACT</span>
                                                    {{ $emp && $emp->actual_time_in ? \Carbon\Carbon::parse($emp->actual_time_in)->format('j-M-y H:i') : '' }}
                                                </div>
                                            </td>
                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center text-nowrap">
                                                <div class="fs-9 ">
                                                    <span
                                                        class="label label-warning-PlnStaff rounded px-1 text-light fw-normal me-0 fs-9">PLN</span>
                                                    {{ $emp && $emp->time_out ? \Carbon\Carbon::parse($emp->time_out)->format('j-M-y H:i') : '' }}
                                                </div>
                                                <div class="fs-9 mt-1">
                                                    <span
                                                        class="label label-warning-ActStaff mt-2 rounded px-1 text-light fw-normal me-0 fs-9">ACT</span>
                                                    {{ $emp && $emp->actual_time_out ? \Carbon\Carbon::parse($emp->actual_time_out)->format('j-M-y H:i') : '' }}
                                                </div>
                                            </td>
                                            </td>
                                            <td style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"
                                                class="text-center text-nowrap">
                                                <div class="fs-9 ">
                                                    {{ $diffInHoursAndMinutesPLN }}
                                                </div>
                                                <div class="fs-9 mt-1">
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
                        <tr class="bgLightYellow ">
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"><span
                                    class="label font-sm label-warning-ActStaff rounded px-1 text-light fw-normal fs-9">
                                    CKIN</span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <span
                                    class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                <span class="label fw-bold fs-9 text-dark ps-0">
                                    2-May-25 06:55
                                </span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <span
                                    class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                <span class="label fw-bold fs-9 text-dark ps-0">2-May-25 10:10</span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <!-- <span
                                                                                                                                                                                                class="label label-warning-ActStaff rounded px-1 text-light fw-normal fs-9 ms-10">ACT</span> -->
                                <span class="label fw-bold fs-9 text-dark ps-0">
                                    05:15</span>
                            </td>
                        </tr>
                        <tr class="bgLightYellow ">
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;"><span
                                    class="label font-sm label-warning-ActStaff rounded px-1 text-light fw-normal fs-9">
                                    GATE</span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <span
                                    class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                <span class="label fw-bold fs-9 text-dark ps-0">
                                    2-May-25 10:30
                                </span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <span
                                    class="label label-warning-slaStaff rounded px-1 text-light fw-normal fs-9 me-0">SLA</span>
                                <span class="label fw-bold fs-9 text-dark ps-0">2-May-25 13:40</span>
                            </td>
                            <td class="fw-bold text-center fs-6"
                                style="border: 1px solid rgba(221, 221, 221, 0.867) !important;">
                                <!-- <span
                                                                                                                                                                                                class="label label-warning-ActStaff rounded px-1 text-light fw-normal fs-9 ms-10">ACT</span> -->
                                <span class="label fw-bold fs-9 text-dark ps-0">
                                    05:15</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</div>
