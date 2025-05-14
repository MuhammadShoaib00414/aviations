@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
<table class="table tableStandard table-bordered border-dark mt-2 align-top">
    <thead class="">
        <tr>
            <th class="px-5 w-40px">No</th>
            <th nowrap="nowrap" class="px-5">Details</th>
            <th class="" style="width: 60% !important;">Services</th>
        </tr>
    </thead>
    <tbody>
        @php
            $i = 1;
        @endphp

        @foreach ($groupedFlightRosters->groupBy('flight_id') as $flightId => $employeeRosters)

            @php
                // Initialize counters
                $totalStaffReq = 0;
                $totalStaffMin = 0;
                $totalStaffAct = 0;

                $roster_services = \DB::table('roster_services')->where('flight_id', $flightId)->where('flight_id', '!=', -1)->first();

                $airportid = \DB::table('rosters')->where('id', $roster_services?->roster_id)->where('airline_id', '!=', -1)->first();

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
            @if($flightId != -1)
            <tr>
                <td>{{ $i++ }}</td>
                <td>
                    <div class="row py-2">
                        <div class="col-lg-4 col-sm-12">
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
                                <div class="greenBtn rounded py-1  text-center min-w-90px">
                                    Requirement Met
                                </div>
                            @else
                                <div class="deleteBtn rounded py-1  text-center min-w-90px">
                                    Minimum Not Met
                                </div>
                            @endif

                        </div>
                        <div class="col-lg-8 col-sm-12">
                            <!-- Service Information -->
                            <div class="d-flex align-items-center w-100">
                                <div class="w-125px fs-8 text-start">Station:</div>
                                <div class="bg-warning text-light py-1 rounded text-center me-2 w-75">
                                    {{ $airport_name->iata_code ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-125px fs-8 text-start">Service Type:</div>
                                <div class="darkbluebg text-light py-1 rounded text-center me-2 w-75">
                                    {{ $service?->arrival_service == 1 ? 'ARRIVAL' : 'DEPARTURE' }}
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-125px fs-8 text-start">STA/PTA:</div>
                                <div class="d-flex py-1 rounded me-2  text-center w-75">
                                    <div class="darkbluebg text-light py-1 rounded me-2  text-center w-55px">
                                        {{ $service?->arrival_service == 1 ? 'STA' : 'STD' }}
                                    </div>
                                    <div class="text-warning fs-8">
                                        {{ $flightsArrivalTime->format('d M y H:i') }}
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center w-100 mt-4">
                                <div class="w-80px fs-8 text-start">Staff Req:</div>
                                <div class="w-30px text-warning fs-8 text-start">{{ $totalStaffReq }}</div>
                                <div class="w-40px fs-8 text-start">Min:</div>
                                <div class="w-50px text-warning fs-8 text-start">{{ $totalStaffMin }}</div>
                                <div class="w-40px fs-8 text-start">Act:</div>
                                <div class="w-50px text-warning fs-8 text-start">{{ $totalStaffAct }}</div>
                            </div>

                        </div>
                    </div>
                </td>
                <td class="px-0" style="padding: 3px 0px!important;">
                    <div class="data-table table-responsive align-top">
                        <table class="table tableStandard table-bordered border-dark align-top mb-0">
                            <thead class="h-20px">
                                <tr>
                                    <th rowspan="2" class="align-middle text-nowrap px-5 ">No</th>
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

                                    <tr data-bs-toggle="collapse" data-bs-target="#collapse_{{ $flightt->id }}"
                                        aria-expanded="false" aria-controls="collapse_{{ $flightt->id }}"
                                        class="cursor-pointer">
                                        <td class=" text-center">{{ $j++ }}</td>
                                        <td>{{ $service_name->abbr ?? 'N/A' }}</td>
                                        <td>
                                            {{ $employeeroster && $employeeroster->time_in
                                                ? \Carbon\Carbon::parse($employeeroster->time_in)->format('j-M-y H:i')
                                                : '' }}
                                        </td>
                                        <td>
                                            {{ $employeeroster && $employeeroster->time_out
                                                ? \Carbon\Carbon::parse($employeeroster->time_out)->format('j-M-y H:i')
                                                : '' }}
                                        </td>

                                        <td class=" text-center">{{ $durationDifference ?? '0' }}</td>
                                        <td class=" text-center">{{ $service_sla_data->dep_staff_req ?? '0' }}</td>
                                        <td class=" text-center">{{ $service_sla_data->dep_staff_min ?? '0' }}</td>
                                        <td class=" text-center">{{ $employeeCount ?? '0' }}</td>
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
                                                    class="table tableStandard table-striped table-sm mb-0 align-top">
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
                                                                    ->where('id',$emp->employee_id)
                                                                    ->first();
                                                                $timeIn = Carbon::parse($emp->sla_time_in);
                                                                $timeOut = Carbon::parse($emp->sla_time_out);
                                                                // Get the difference in hours and minutes
                                                                $diffInHoursAndMinutes = $timeOut->diff($timeIn)->format('%h:%i');
                                                            @endphp
                                                            <tr>
                                                                <td class="">{{ $index + 1 }}</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded text-center w-40px me-2">
                                                                        {{ $airport_name->iata_code ?? 'N/A' }}</div>
                                                                    <div class="fs-8 w-150px text-start mx-2 text-nowrap ">
                                                                        {{ $employee?->first_name }}
                                                                        {{ $employee?->last_name }}</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded text-center w-125px">
                                                                        Manually Rostered</div>
                                                                </td>
                                                                <td>{{ \Carbon\Carbon::parse($emp->sla_time_in )->format('j-M-y H:i') }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($emp->sla_time_out  )->format('j-M-y H:i') }}</td>
                                                                <td class=" text-center">{{ $diffInHoursAndMinutes }}</td>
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
            @endif
        @endforeach


    </tbody>
</table>
