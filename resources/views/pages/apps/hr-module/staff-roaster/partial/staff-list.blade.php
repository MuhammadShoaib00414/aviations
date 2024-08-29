@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
<div class="row mt-4">
    <div class="col-lg-4 col-sm-6 d-flex">
        <label class="w-75px">Flights</label>
        <div class="input-group">
            <select autocomplete="off" class="input rounded h-25px">
                <option selected>FRA | Published on: 27/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 27/Jan/24 | From: 15/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 22/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
                <option>FRA | Published on: 20/Jan/24 | From: 01/Feb/24 To: 29/Feb/24</option>
            </select>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 d-flex">
        <div class="mt-n2" role="group" aria-label="Basic example">
            <button type="button" class="submitButton submitButton-yellow w-100px">Load
                Flights</button>
            <button type="button" class="submitButton submitButton-green w-100px">Publish</button>
        </div>
    </div>
</div>
<ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
            role="tab" aria-selected="false" href="#StaffListLoad" data-bs-toggle="tab" tabindex="-1">
            Staff List
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#FlightsLoad" data-bs-toggle="tab" tabindex="-1">
            Flights
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
            aria-selected="false" href="#SettingsLoad" data-bs-toggle="tab" tabindex="-1">
            Settings
            <span class="underline"></span>
        </a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade  show active" id="StaffListLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                <thead class="">
                    <tr>
                        <th class="px-5">No</th>
                        <th nowrap="nowrap" class="px-5">Details</th>
                        <th class="w-75">Roster</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @php
                    $i = 1;
                    $uniqueEmployeeIds = $rosters->pluck('employee_id')->unique();
                @endphp --}}
                    {{-- @foreach ($uniqueEmployeeIds as $employeeId)
                    @php
                        $employee = \App\Models\HRM\Employee::where('user_id', $employeeId)->first();
                        $employeeRosters = $rosters->where('employee_id', $employeeId);
                    @endphp

                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        @php
                                            $airport_id = \App\Models\HRM\Roster::find($employeeRosters->first()->roster_id);
                                            $airport_name = \App\Models\Admin\Airport::find($airport_id->airport_id);
                                        @endphp
                                        {{ $airport_name->iata_code ?? 'N/A' }}
                                    </div>
                                    <div class="staff-img d-flex align-items-start">
                                        <img src="assets/media/avatars/300-25.jpg" height="75px" class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">
                                        <p>{{ $employee->first_name }} - {{ $employee->last_name }}</p>
                                        Max Weekly:
                                        <div class="text-warning fw-bold">40:00</div>
                                        Shifts:
                                        <div class="text-warning fw-bold">3</div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">160:00</div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">00:00</div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>50%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-middle">
                                <table class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employeeRosters as $roster)

                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td><div class="deleteBtn rounded py-1 w-75px">Night</div></td>
                                            <td class="text-nowrap">12 Feb 24 15:05</td>
                                            <td class="text-nowrap">12 Feb 24 21:05</td>
                                            <td>06:00</td>
                                            <td>18:00</td>
                                            <td>{{$employee->max_hours ?? '0'}}</td>
                                            <td>{{$employee->min_hours ?? '0'}}</td>
                                            <td>0</td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No</th>
                                                                <th nowrap="nowrap" class="px-5">Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">Sector</th>
                                                                <th nowrap="nowrap" class="px-5">Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">Service</th>
                                                                <th nowrap="nowrap" class="px-5">Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">Duration</th>
                                                                <th nowrap="nowrap" class="px-5">Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05</td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05</td>
                                                                <td class="text-nowrap">14 Feb 24 21:05</td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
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
                    @foreach ($groupedRosters as $employeeId => $employeeRosters)
                        @php
                            $employee = \App\Models\HRM\Employee::where('user_id', $employeeId)->first();
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="row">
                                    <div class="col-2">
                                        <div class="darkbluebg text-light mb-1 rounded w-75px">
                                            @php
                                                $roster = $employeeRosters->first()->roster;
                                                $airport_name = \App\Models\Admin\Airport::find($roster->airport_id);
                                            @endphp

                                            {{ $airport_name->iata_code ?? 'N/A' }}
                                        </div>
                                        @if ($employee->user && $employee->user->avatar)
                                            <div class="staff-img d-flex align-items-start">
                                                <img src="{{ $employee->user->avatar }}" height="75px"
                                                    class="align-self-start rounded">
                                            </div>
                                        @else
                                            <div class="staff-img d-flex align-items-start">
                                                <img src="/storage/uploads/avatar/avatar.png" height="75px"
                                                    class="align-self-start rounded">
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-10 d-flex">
                                        <div class="w-175px fs-5">
                                            <p>{{ $employee->first_name }} - {{ $employee->last_name }}</p>
                                            Max Weekly:
                                            <div class="text-warning fw-bold">{{ $employee->max_hours / 4 }}:00</div>
                                            Shifts:
                                            <div class="text-warning fw-bold">3</div>
                                        </div>
                                        <div class="d-flex flex-column align-items-center w-100">
                                            <div class="d-flex">
                                                <div class="w-175px h-50px fs-5">
                                                    Max Monthly:
                                                    <div class="text-warning fw-bold">{{ $employee->max_hours }}:00
                                                    </div>
                                                </div>
                                                <div class="w-125px h-50px fs-5">
                                                    Actual:
                                                    <div class="text-warning fw-bold">00:00</div>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center flex-column mt-3 w-200px">

                                                @php
                                                    // Calculate the progress as a percentage

                                                    $progressPercentage = min(10, ($employee->max_hours / 100) * 4);
                                                @endphp
                                                <div
                                                    class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                    <span>Monthly Progress</span>
                                                    <span>{{ $progressPercentage }}%</span>
                                                </div>
                                                <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                    <div class="bg-warning rounded h-8px" role="progressbar"
                                                        style="width: {{ $progressPercentage }}%;"
                                                        aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-0">
                                <div class="data-table table-responsive align-middle">
                                    {{-- <table
                                        class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                        <thead>
                                            @foreach ($employeeRosters as $index => $roster)
                                            <tr>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">Start Time</th>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">End Time</th>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">Duration </th>
                                                <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time </th>
                                                <th colspan="3">Setting (Hrs)</th>
                                            </tr>
                                            <tr>
                                                <th nowrap="nowrap" class="px-5">Max</th>
                                                <th nowrap="nowrap" class="px-5">Min</th>
                                                <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                            </tr>
                                        </thead>
                                        @php

                                            $totalDurationMinutes = 0;
                                            $totalServices = $employeeRosters->count();
                                            $firstService = $employeeRosters->first();
                                            $lastService = $employeeRosters->last();
                                            $startTime = null;
                                            $endTime = null;
                                            $totalDuration = 0;
                                            if ($firstService) {
                                                $serviceFirst = \DB::table('airline_sla_services')->find(
                                                    $firstService->service->service_id,
                                                );
                                                $flightFirst = \App\Models\Admin\Flight::find(
                                                    $firstService->service->flight_id,
                                                );

                                                $flightsArrivalTimeFirst =
                                                    $serviceFirst && $serviceFirst->arrival_service == 1
                                                        ? \Carbon\Carbon::parse($flightFirst->scheduled_arrival_time)
                                                        : \Carbon\Carbon::parse($flightFirst->scheduled_departure_time);

                                                $depReportTimeFirst = $serviceFirst->dep_report_time;
                                                if (is_numeric($depReportTimeFirst)) {
                                                    $depReportTimeFirst = \Carbon\CarbonInterval::minutes(
                                                        $depReportTimeFirst,
                                                    );
                                                } else {
                                                    $depReportTimeFirst = \Carbon\CarbonInterval::createFromFormat(
                                                        '%h hours %i minutes',
                                                        $depReportTimeFirst,
                                                    );
                                                }
                                                $startTime = $flightsArrivalTimeFirst->copy()->sub($depReportTimeFirst);
                                            }

                                            if ($lastService) {
                                                $serviceLast = \DB::table('airline_sla_services')->find(
                                                    $lastService->service->service_id,
                                                );
                                                $flightLast = \App\Models\Admin\Flight::find(
                                                    $lastService->service->flight_id,
                                                );

                                                $flightsArrivalTimeLast =
                                                    $serviceLast && $serviceLast->arrival_service == 1
                                                        ? \Carbon\Carbon::parse($flightLast->scheduled_arrival_time)
                                                        : \Carbon\Carbon::parse($flightLast->scheduled_departure_time);

                                                $depReleaseTimeLast = $serviceLast->dep_release_time;
                                                if ($depReleaseTimeLast && $depReleaseTimeLast != '0') {
                                                    $depReleaseMinutesLast = intval($depReleaseTimeLast);
                                                    $depReleaseTimeLast = \Carbon\CarbonInterval::minutes(
                                                        $depReleaseMinutesLast,
                                                    );
                                                    $endTime = $flightsArrivalTimeLast
                                                        ->copy()
                                                        ->add($depReleaseTimeLast);
                                                } else {
                                                    $endTime = $flightsArrivalTimeLast;
                                                }
                                            }
                                            $durationDifference =
                                                $startTime && $endTime
                                                    ? $endTime->diff($startTime)->format('%H:%I')
                                                    : 'N/A';
                                            $formattedStartTime = $startTime ? $startTime->format('j-M-y H:i') : 'N/A';
                                            $formattedEndTime = $endTime ? $endTime->format('j-M-y H:i') : 'N/A';

                                        @endphp

                                        @php
                                            $totalDurationMinutes = 0;

                                            foreach ($employeeRosters as $roster) {
                                                $service = \DB::table('airline_sla_services')->find(
                                                    $roster->service->service_id,
                                                );
                                                $flight = \App\Models\Admin\Flight::find($roster->service->flight_id);
                                                $flightsArrivalTime =
                                                    $service && $service->arrival_service == 1
                                                        ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                        : \Carbon\Carbon::parse($flight->scheduled_departure_time);

                                                $depReportTime = $service->dep_report_time;
                                                if (is_numeric($depReportTime)) {
                                                    $depReportTime = \Carbon\CarbonInterval::minutes($depReportTime);
                                                } else {
                                                    $depReportTime = \Carbon\CarbonInterval::createFromFormat(
                                                        '%h hours %i minutes',
                                                        $depReportTime,
                                                    );
                                                }
                                                $startTime = $flightsArrivalTime->copy()->sub($depReportTime);

                                                $endTime = null;
                                                if ($service->dep_release_time && $service->dep_release_time != '0') {
                                                    $depReleaseMinutes = intval($service->dep_release_time);
                                                    $depReleaseTime = \Carbon\CarbonInterval::minutes(
                                                        $depReleaseMinutes,
                                                    );
                                                    $endTime = $flightsArrivalTime->copy()->add($depReleaseTime);
                                                } else {
                                                    $endTime = $flightsArrivalTime;
                                                }

                                                $durationDifferenceservice =
                                                    $endTime && $startTime
                                                        ? $endTime->diff($startTime)->format('%H:%I')
                                                        : 'N/A';

                                                if ($durationDifferenceservice != 'N/A') {
                                                    [$hours, $minutes] = explode(':', $durationDifferenceservice);
                                                    $totalDurationMinutes += $hours * 60 + $minutes;
                                                }
                                            }

                                            $totalHours = floor($totalDurationMinutes / 60);
                                            $totalMinutes = $totalDurationMinutes % 60;

                                            $totalDurationFormatted = sprintf('%02d:%02d', $totalHours, $totalMinutes);

                                            $totalDurationCarbon = Carbon::createFromFormat(
                                                'H:i',
                                                $totalDurationFormatted,
                                            );

                                            $adjustedDurationCarbon = $totalDurationCarbon->subHours(6);

                                            $adjustedDuration = $adjustedDurationCarbon->format('H:i');

                                        @endphp
                                      
                                            <tbody>
                                                <tr data-bs-toggle="collapse"
                                                    data-bs-target="#servicesCollapse_{{ $loop->iteration }}"
                                                    aria-expanded="false"
                                                    aria-controls="servicesCollapse_{{ $loop->iteration }}">
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                    </td>
                                                    <td class="text-nowrap">{{ $formattedStartTime }}</td>
                                                    <td class="text-nowrap">{{ $formattedEndTime }}</td>
                                                    <td>
                                                        {{ $adjustedDuration }}

                                                    </td>
                                                    <td>
                                                        0
                                                      
                                                    </td>

                                                    <td>{{ $firstService->roster->max_hours ?? '0' }}</td>
                                                    <td>{{ $firstService->roster->min_hours ?? '0' }}</td>
                                                    <td>{{ $firstService->roster->min_res_time ?? '0' }}</td>
                                                </tr>



                                                <tr class="collapse" id="servicesCollapse_{{ $loop->iteration }}">
                                                    <td colspan="9" class="p-0">
                                                        <div class="data-table table-responsive align-middle">
                                                            <table
                                                                class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                <thead>
                                                                    <tr>
                                                                        <th nowrap="nowrap" class="px-5">No</th>
                                                                        <th nowrap="nowrap" class="px-5">Flight
                                                                            Number
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Sector</th>
                                                                        <th nowrap="nowrap" class="px-5">Departure
                                                                            Arrival</th>
                                                                        <th nowrap="nowrap" class="px-5">Service
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Report Time
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Release
                                                                            Time
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Duration
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Rest Time
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>


                                                                    @php
                                                                        $service = \DB::table(
                                                                            'airline_sla_services',
                                                                        )->find($roster->service->service_id);
                                                                        $flight = \App\Models\Admin\Flight::find(
                                                                            $roster->service->flight_id,
                                                                        );
                                                                        $flightsArrivalTime =
                                                                            $service && $service->arrival_service == 1
                                                                                ? \Carbon\Carbon::parse(
                                                                                    $flight->scheduled_arrival_time,
                                                                                )
                                                                                : \Carbon\Carbon::parse(
                                                                                    $flight->scheduled_departure_time,
                                                                                );

                                                                        $depReportTime = $service->dep_report_time;
                                                                        if (is_numeric($depReportTime)) {
                                                                            $depReportTime = \Carbon\CarbonInterval::minutes(
                                                                                $depReportTime,
                                                                            );
                                                                        } else {
                                                                            $depReportTime = \Carbon\CarbonInterval::createFromFormat(
                                                                                '%h hours %i minutes',
                                                                                $depReportTime,
                                                                            );
                                                                        }
                                                                        $startTime = $flightsArrivalTime
                                                                            ->copy()
                                                                            ->sub($depReportTime);

                                                                        $endTime = null;
                                                                        if (
                                                                            $service->dep_release_time &&
                                                                            $service->dep_release_time != '0'
                                                                        ) {
                                                                            $depReleaseMinutes = intval(
                                                                                $service->dep_release_time,
                                                                            );
                                                                            $depReleaseTime = \Carbon\CarbonInterval::minutes(
                                                                                $depReleaseMinutes,
                                                                            );
                                                                            $endTime = $flightsArrivalTime
                                                                                ->copy()
                                                                                ->add($depReleaseTime);
                                                                        } else {
                                                                            $endTime = $flightsArrivalTime;
                                                                        }

                                                                        $durationDifferenceservice =
                                                                            $endTime && $startTime
                                                                                ? $endTime
                                                                                    ->diff($startTime)
                                                                                    ->format('%H:%I')
                                                                                : 'N/A';
                                                                        if ($durationDifferenceservice != 'N/A') {
                                                                            [$hours, $minutes] = explode(
                                                                                ':',
                                                                                $durationDifferenceservice,
                                                                            );
                                                                            $totalDurationMinutes +=
                                                                                $hours * 60 + $minutes;
                                                                        }

                                                                        $formattedStartTime = $startTime
                                                                            ? $startTime->format('j-M-y H:i')
                                                                            : 'N/A';
                                                                        $formattedEndTime = $endTime
                                                                            ? $endTime->format('j-M-y H:i')
                                                                            : 'N/A';

                                                                        $departure_airport = \App\Models\Admin\Airport::find(
                                                                            $flight->departure_airport_id,
                                                                        );
                                                                        $arrival_airport = \App\Models\Admin\Airport::find(
                                                                            $flight->arrival_airport_id,
                                                                        );

                                                                        $service_sla = \DB::table('services')
                                                                            ->where('id', $roster->service->service_id)
                                                                            ->first();
                                                                    @endphp

                                                                    <tr>
                                                                        <td>{{ $index + 1 }}</td>
                                                                        <td>{{ $flight->flight_info ?? 'N/A' }}</td>
                                                                        <td class="text-nowrap">
                                                                            {{ $departure_airport->iata_code ?? 'N/A' }}-
                                                                            {{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                        </td>
                                                                        <td class="text-nowrap">
                                                                            @if ($service->arrival_service == 1)
                                                                                {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                <span
                                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px p-3">STA</span>
                                                                            @else
                                                                                {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                <span
                                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px p-3">STD</span>
                                                                            @endif
                                                                        </td>
                                                                        <td class="text-nowrap">
                                                                            {{ $service_sla->abbr }}</td>
                                                                        <td class="text-nowrap">
                                                                            {{ $formattedStartTime }}</td>
                                                                        <td class="text-nowrap">
                                                                            {{ $formattedEndTime }}</td>
                                                                        <td>{{ $durationDifferenceservice }}</td>
                                                                      
                                                                    </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        @endforeach

                                    </table> --}}
                                    {{-- @foreach ($employeeRosters->groupBy(function ($roster) {
        // Group by date, using the first service's flight date
        $service = \DB::table('airline_sla_services')->find($roster->service->service_id);
        $flight = \App\Models\Admin\Flight::find($roster->service->flight_id);
        $flightsArrivalTime = $service && $service->arrival_service == 1 ? Carbon::parse($flight->scheduled_arrival_time) : Carbon::parse($flight->scheduled_departure_time);
        return $flightsArrivalTime->format('Y-m-d');
    }) as $date => $rosters)
                                        <h4>{{ Carbon::parse($date)->format('j-M-y') }}</h4>
                                        <table
                                            class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Start Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">End Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time
                                                    </th>
                                                    <th colspan="3">Setting (Hrs)</th>
                                                </tr>
                                                <tr>
                                                    <th nowrap="nowrap" class="px-5">Max</th>
                                                    <th nowrap="nowrap" class="px-5">Min</th>
                                                    <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($rosters as $index => $roster)
                                                    @php
                                                        $service = \DB::table('airline_sla_services')->find(
                                                            $roster->service->service_id,
                                                        );
                                                        $flight = \App\Models\Admin\Flight::find(
                                                            $roster->service->flight_id,
                                                        );
                                                        $flightsArrivalTime =
                                                            $service && $service->arrival_service == 1
                                                                ? Carbon::parse($flight->scheduled_arrival_time)
                                                                : Carbon::parse($flight->scheduled_departure_time);

                                                        $depReportTime = intval($service->dep_report_time);
                                                        $depReleaseTime = intval($service->dep_release_time);

                                                        // Convert dep_report_time to a CarbonInterval
                                                        $depReportInterval = CarbonInterval::minutes($depReportTime);

                                                        // Calculate startTime by subtracting depReportInterval from flightsArrivalTime
                                                        $startTime = $flightsArrivalTime
                                                            ->copy()
                                                            ->sub($depReportInterval);

                                                        // Calculate endTime by adding depReleaseTime to flightsArrivalTime
                                                        if ($depReleaseTime && $depReleaseTime != 0) {
                                                            $endTime = $flightsArrivalTime
                                                                ->copy()
                                                                ->addMinutes($depReleaseTime);
                                                        } else {
                                                            $endTime = $flightsArrivalTime;
                                                        }

                                                        $durationDifference =
                                                            $endTime && $startTime
                                                                ? $endTime->diff($startTime)->format('%H:%I')
                                                                : 'N/A';
                                                        $formattedStartTime = $startTime
                                                            ? $startTime->format('j-M-y H:i')
                                                            : 'N/A';
                                                        $formattedEndTime = $endTime
                                                            ? $endTime->format('j-M-y H:i')
                                                            : 'N/A';

                                                        $totalDurationMinutes = $totalDurationMinutes ?? 0;
                                                        if ($durationDifference != 'N/A') {
                                                            [$hours, $minutes] = explode(':', $durationDifference);
                                                            $totalDurationMinutes += $hours * 60 + $minutes;
                                                        }
                                                        $totalHours = floor($totalDurationMinutes / 60);
                                                        $totalMinutes = $totalDurationMinutes % 60;
                                                        $totalDurationFormatted = sprintf(
                                                            '%02d:%02d',
                                                            $totalHours,
                                                            $totalMinutes,
                                                        );
                                                        $service_sla = \DB::table('services')
                                                            ->where('id', $roster->service->service_id)
                                                            ->first();
                                                    @endphp
                                                    <tr data-bs-toggle="collapse"
                                                        data-bs-target="#servicesCollapse_{{ $index + 1 }}"
                                                        aria-expanded="false"
                                                        aria-controls="servicesCollapse_{{ $index + 1 }}">
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                        </td>
                                                        <td class="text-nowrap">{{ $formattedStartTime }}</td>
                                                        <td class="text-nowrap">{{ $formattedEndTime }}</td>
                                                        <td>{{ $totalDurationFormatted }}</td>
                                                        <td>0</td>
                                                        <td>{{ $roster->roster->max_hours ?? '0' }}</td>
                                                        <td>{{ $roster->roster->min_hours ?? '0' }}</td>
                                                        <td>{{ $roster->roster->min_res_time ?? '0' }}</td>
                                                    </tr>
                                                    <tr class="collapse" id="servicesCollapse_{{ $index + 1 }}">
                                                        <td colspan="9" class="p-0">
                                                            <div class="data-table table-responsive align-middle">
                                                                <table
                                                                    class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                                    <thead>
                                                                        <tr>
                                                                            <th nowrap="nowrap" class="px-5">No</th>
                                                                            <th nowrap="nowrap" class="px-5">Flight
                                                                                Number</th>
                                                                            <th nowrap="nowrap" class="px-5">Sector
                                                                            </th>
                                                                            <th nowrap="nowrap" class="px-5">
                                                                                Departure Arrival</th>
                                                                            <th nowrap="nowrap" class="px-5">Service
                                                                            </th>
                                                                            <th nowrap="nowrap" class="px-5">Report
                                                                                Time</th>
                                                                            <th nowrap="nowrap" class="px-5">Release
                                                                                Time</th>
                                                                            <th nowrap="nowrap" class="px-5">
                                                                                Duration</th>
                                                                            <th nowrap="nowrap" class="px-5">Rest
                                                                                Time</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>{{ $index + 1 }}</td>
                                                                            <td>{{ $flight->flight_info ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $departure_airport->iata_code ?? 'N/A' }}-{{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                @if ($service->arrival_service == 1)
                                                                                    {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                    <span
                                                                                        class="label-warning-ActStaff text-light rounded py-1 w-75px p-3">STA</span>
                                                                                @else
                                                                                    {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                    <span
                                                                                        class="label-warning-ActStaff text-light rounded py-1 w-75px p-3">STD</span>
                                                                                @endif
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $service_sla->abbr }}</td>
                                                                            <td class="text-nowrap">
                                                                                {{ $formattedStartTime }}</td>
                                                                            <td class="text-nowrap">
                                                                                {{ $formattedEndTime }}</td>
                                                                            <td>{{ $durationDifference }}</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endforeach --}}

                                    {{-- <table
                                        class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                        <thead>
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Start Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">End Time</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time
                                                    </th>
                                                    <th colspan="3" class="text-center">Setting (Hrs)</th>
                                                </tr>
                                                <tr>
                                                    <th nowrap="nowrap" class="px-5">Max</th>
                                                    <th nowrap="nowrap" class="px-5">Min</th>
                                                    <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                </tr>
                                            </thead>

                                            @php
                                                $employeeRostersGrouped = $employeeRosters->groupBy(function ($item) {
                                                    // Assuming you want to group by the flight's arrival or departure date
                                                $service = \DB::table('airline_sla_services')->find(
                                                    $item->service->service_id,
                                                );
                                                $flight = \App\Models\Admin\Flight::find($item->service->flight_id);
                                                $flightsArrivalTime =
                                                    $service && $service->arrival_service == 1
                                                        ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                        : \Carbon\Carbon::parse($flight->scheduled_departure_time);
                                                return $flightsArrivalTime->format('Y-m-d');
                                                });
                                                $totalDurationMinutes = 0;
                                                $index = 0;
                                            @endphp

                                            @foreach ($employeeRostersGrouped as $date => $rosters)
                                                @php
                                                    $index++;
                                                @endphp

                                                <tr data-bs-toggle="collapse"
                                                    data-bs-target="#serviceDetails{{ $index }}"
                                                    aria-expanded="false"
                                                    aria-controls="serviceDetails{{ $index }}">
                                                    <td>{{ $index }}</td>
                                                    <td>
                                                        <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                    </td>
                                                    <td class="text-nowrap">{{ $date }}</td>
                                                    <td class="text-nowrap">{{ $rosters->first()->startTime ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $rosters->first()->durationDifference ?? 'N/A' }}</td>
                                                    <td>0</td>
                                                    <td>{{ $rosters->first()->max_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->min_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->min_res_time ?? '0' }}</td>
                                                </tr>

                                                <tr class="collapse" id="serviceDetails{{ $index }}">
                                                    <td colspan="9">
                                                        <div class="p-3">
                                                            <table class="table table-sm">
                                                                <thead>
                                                                    <tr>
                                                                        <th nowrap="nowrap" class="px-5">No</th>
                                                                        <th nowrap="nowrap" class="px-5">Flight
                                                                            Number</th>
                                                                        <th nowrap="nowrap" class="px-5">Sector</th>
                                                                        <th nowrap="nowrap" class="px-5">Departure
                                                                            Arrival</th>
                                                                        <th nowrap="nowrap" class="px-5">Service
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Report Time
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Release
                                                                            Time</th>
                                                                        <th nowrap="nowrap" class="px-5">Duration
                                                                        </th>
                                                                        <th nowrap="nowrap" class="px-5">Rest Time
                                                                        </th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($rosters as $roster)
                                                                        @php
                                                                            $service = \DB::table(
                                                                                'airline_sla_services',
                                                                            )->find($roster->service->service_id);
                                                                            $flight = \App\Models\Admin\Flight::find(
                                                                                $roster->service->flight_id,
                                                                            );
                                                                            $flightsArrivalTime =
                                                                                $service &&
                                                                                $service->arrival_service == 1
                                                                                    ? \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_arrival_time,
                                                                                    )
                                                                                    : \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_departure_time,
                                                                                    );
                                                                            $depReportTime = is_numeric(
                                                                                $service->dep_report_time,
                                                                            )
                                                                                ? \Carbon\CarbonInterval::minutes(
                                                                                    $service->dep_report_time,
                                                                                )
                                                                                : \Carbon\CarbonInterval::createFromFormat(
                                                                                    '%h hours %i minutes',
                                                                                    $service->dep_report_time,
                                                                                );
                                                                            $startTime = $flightsArrivalTime
                                                                                ->copy()
                                                                                ->sub($depReportTime);
                                                                            $endTime =
                                                                                $service->dep_release_time &&
                                                                                $service->dep_release_time != '0'
                                                                                    ? $flightsArrivalTime
                                                                                        ->copy()
                                                                                        ->addMinutes(
                                                                                            $service->dep_release_time,
                                                                                        )
                                                                                    : $flightsArrivalTime;
                                                                            $durationDifference =
                                                                                $startTime && $endTime
                                                                                    ? $endTime
                                                                                        ->diff($startTime)
                                                                                        ->format('%H:%I')
                                                                                    : 'N/A';
                                                                            $formattedStartTime = $startTime
                                                                                ? $startTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                            $formattedEndTime = $endTime
                                                                                ? $endTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                            [$hours, $minutes] = explode(
                                                                                ':',
                                                                                $durationDifference,
                                                                            );
                                                                            $totalDurationMinutes +=
                                                                                $hours * 60 + $minutes;
                                                                            $departure_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->departure_airport_id,
                                                                            );
                                                                            $arrival_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->arrival_airport_id,
                                                                            );
                                                                            $service_sla = \DB::table('services')
                                                                                ->where(
                                                                                    'id',
                                                                                    $roster->service->service_id,
                                                                                )
                                                                                ->first();
                                                                        @endphp

                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ $flight->flight_info ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $departure_airport->iata_code ?? 'N/A' }}
                                                                                -
                                                                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                <span
                                                                                    class="label-warning-ActStaff text-light rounded py-1 w-75px p-3">
                                                                                    {{ $service->arrival_service == 1 ? 'STA' : 'STD' }}
                                                                                </span>
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $service_sla->abbr }}</td>
                                                                            <td class="text-nowrap">
                                                                                {{ $formattedStartTime }}</td>
                                                                            <td class="text-nowrap">
                                                                                {{ $formattedEndTime }}</td>
                                                                            <td>{{ $durationDifference }}</td>
                                                                            <td>0</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </thead>
                                    </table> --}}
                                    <table
                                        class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">

                                        <thead>
                                            <thead>
                                                <tr>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Shift</th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Start Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">End Time
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Duration
                                                    </th>
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Rest Time
                                                    </th>
                                                    <th colspan="3" class="text-center">Setting (Hrs)</th>
                                                </tr>
                                                <tr>
                                                    <th nowrap="nowrap" class="px-5">Max</th>
                                                    <th nowrap="nowrap" class="px-5">Min</th>
                                                    <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                                </tr>
                                            </thead>

                                            @php
                                                $employeeRostersGrouped = $employeeRosters->groupBy(function ($item) {
                                                    $service = \DB::table('airline_sla_services')->find(
                                                        $item->service->service_id,
                                                    );
                                                    $flight = \App\Models\Admin\Flight::find($item->service->flight_id);
                                                    $flightsArrivalTime =
                                                        $service && $service->arrival_service == 1
                                                            ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                            : \Carbon\Carbon::parse($flight->scheduled_departure_time);
                                                    return $flightsArrivalTime->format('Y-m-d');
                                                });

                                                $index = 0;
                                                $totalDurationMinutes = 0;
                                            @endphp


                                            @foreach ($employeeRostersGrouped as $date => $rosters)
                                                @php
                                                    $index++;
                                                    $totalDurationMinutes = 0;
                                                    $service = \DB::table('airline_sla_services')->find(
                                                        $rosters->first()->service->service_id,
                                                    );
                                                    $flight = \App\Models\Admin\Flight::find(
                                                        $rosters->first()->service->flight_id,
                                                    );

                                                    $flightsArrivalTime =
                                                        $service && $service->arrival_service == 1
                                                            ? Carbon::parse($flight->scheduled_arrival_time)
                                                            : Carbon::parse($flight->scheduled_departure_time);

                                                    $depReportTime = intval($service->dep_report_time);
                                                    $depReleaseTime = intval($service->dep_release_time);

                                                    $depReportInterval = CarbonInterval::minutes($depReportTime);

                                                    $startTime = $flightsArrivalTime->copy()->sub($depReportInterval);

                                                    $endTime =
                                                        $depReleaseTime && $depReleaseTime != 0
                                                            ? $flightsArrivalTime->copy()->addMinutes($depReleaseTime)
                                                            : $flightsArrivalTime;

                                                    $durationDifference =
                                                        $endTime && $startTime
                                                            ? $endTime->diff($startTime)->format('%H:%I')
                                                            : 'N/A';

                                                    $formattedStartTime = $startTime
                                                        ? $startTime->format('j-M-y H:i')
                                                        : 'N/A';
                                                    $formattedEndTime = $endTime
                                                        ? $endTime->format('j-M-y H:i')
                                                        : 'N/A';

                                                    if ($durationDifference != 'N/A') {
                                                        [$hours, $minutes] = explode(':', $durationDifference);
                                                        $totalDurationMinutes += $hours * 60 + $minutes;
                                                    }

                                                    $totalHours = floor($totalDurationMinutes / 60);
                                                    $totalMinutes = $totalDurationMinutes % 60;
                                                    $totalDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $totalHours,
                                                        $totalMinutes,
                                                    );

                                                    $service_sla = \DB::table('services')
                                                        ->where('id', $rosters->first()->service->service_id)
                                                        ->first();
                                                @endphp
                                                @php
                                                    $totalDurationMinutes = 0;

                                                    foreach ($rosters as $roster) {
                                                        $service = \DB::table('airline_sla_services')->find(
                                                            $roster->service->service_id,
                                                        );
                                                        $flight = \App\Models\Admin\Flight::find(
                                                            $roster->service->flight_id,
                                                        );
                                                        $departure_airport = \App\Models\Admin\Airport::find(
                                                            $flight->departure_airport_id,
                                                        );
                                                        $arrival_airport = \App\Models\Admin\Airport::find(
                                                            $flight->arrival_airport_id,
                                                        );
                                                        $service_sla = \DB::table('services')
                                                            ->where('id', $roster->service->service_id)
                                                            ->first();
                                                        $flightsArrivalTime =
                                                            $service && $service->arrival_service == 1
                                                                ? \Carbon\Carbon::parse($flight->scheduled_arrival_time)
                                                                : \Carbon\Carbon::parse(
                                                                    $flight->scheduled_departure_time,
                                                                );

                                                        $depReportTime = intval($service->dep_report_time);
                                                        $depReleaseTime = intval($service->dep_release_time);
                                                        $depReportInterval = CarbonInterval::minutes($depReportTime);

                                                        $startTime = $flightsArrivalTime
                                                            ->copy()
                                                            ->sub($depReportInterval);
                                                        $endTime =
                                                            $depReleaseTime && $depReleaseTime != 0
                                                                ? $flightsArrivalTime
                                                                    ->copy()
                                                                    ->addMinutes($depReleaseTime)
                                                                : $flightsArrivalTime;

                                                        $durationDifference =
                                                            $startTime && $endTime
                                                                ? $endTime->diff($startTime)->format('%H:%I')
                                                                : 'N/A';

                                                        $formattedStartTime = $startTime
                                                            ? $startTime->format('j-M-y H:i')
                                                            : 'N/A';
                                                        $formattedEndTime = $endTime
                                                            ? $endTime->format('j-M-y H:i')
                                                            : 'N/A';

                                                        if ($durationDifference != 'N/A') {
                                                            [$hours, $minutes] = explode(':', $durationDifference);
                                                            $totalDurationMinutes += $hours * 60 + $minutes;
                                                        }
                                                    }

                                                    $totalHours = floor($totalDurationMinutes / 60);
                                                    $totalMinutes = $totalDurationMinutes % 60;
                                                    $totalDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $totalHours,
                                                        $totalMinutes,
                                                    );

                                                    $totalMinutes24Hours = 24 * 60; // 1440 minutes
                                                    $remainingMinutes = $totalMinutes24Hours - $totalDurationMinutes;

                                                    $remainingHours = floor($remainingMinutes / 60);
                                                    $remainingMinutes = $remainingMinutes % 60;
                                                    $remainingDurationFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $remainingHours,
                                                        $remainingMinutes,
                                                    );
                                                @endphp


                                                <tr data-bs-toggle="collapse"
                                                    data-bs-target="#collapse_{{ $date }}_{{ $index }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapse_{{ $date }}_{{ $index }}">
                                                    <td>{{ $index }}</td>
                                                    <td>
                                                        <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                                    </td>
                                                    <td class="text-nowrap">{{ $formattedStartTime }}</td>
                                                    <td class="text-nowrap">{{ $formattedEndTime }}</td>
                                                    <td>{{$totalDurationFormatted}}</td>
                                                    <td> {{ $remainingDurationFormatted }}</td>
                                                   
                                                    <td>{{ $rosters->first()->roster->max_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->roster->min_hours ?? '0' }}</td>
                                                    <td>{{ $rosters->first()->roster->min_res_time ?? '0' }}</td>
                                                </tr>

                                                <tr class="collapse"
                                                    id="collapse_{{ $date }}_{{ $index }}">
                                                    <td colspan="9">
                                                        <div class="p-3">
                                                            <table
                                                                class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                                <thead>
                                                                    <tr>

                                                                        <th>No</th>
                                                                        <th>Flight Number</th>
                                                                        <th>Sector</th>
                                                                        <th>Departure Arrival</th>
                                                                        <th>Service</th>
                                                                        <th>Report Time</th>
                                                                        <th>Release Time</th>
                                                                        <th>Duration</th>

                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($rosters as $roster)
                                                                        @php
                                                                            $service = \DB::table(
                                                                                'airline_sla_services',
                                                                            )->find($roster->service->service_id);

                                                                            $flight = \App\Models\Admin\Flight::find(
                                                                                $roster->service->flight_id,
                                                                            );
                                                                            $departure_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->departure_airport_id,
                                                                            );
                                                                            $arrival_airport = \App\Models\Admin\Airport::find(
                                                                                $flight->arrival_airport_id,
                                                                            );
                                                                            $service_sla = \DB::table('services')
                                                                                ->where(
                                                                                    'id',
                                                                                    $roster->service->service_id,
                                                                                )
                                                                                ->first();
                                                                            $flightsArrivalTime =
                                                                                $service &&
                                                                                $service->arrival_service == 1
                                                                                    ? \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_arrival_time,
                                                                                    )
                                                                                    : \Carbon\Carbon::parse(
                                                                                        $flight->scheduled_departure_time,
                                                                                    );
                                                                            $depReportTime = intval(
                                                                                $service->dep_report_time,
                                                                            );
                                                                            $depReleaseTime = intval(
                                                                                $service->dep_release_time,
                                                                            );
                                                                            $depReportInterval = CarbonInterval::minutes(
                                                                                $depReportTime,
                                                                            );
                                                                            $startTime = $flightsArrivalTime
                                                                                ->copy()
                                                                                ->sub($depReportInterval);
                                                                            $endTime =
                                                                                $depReleaseTime && $depReleaseTime != 0
                                                                                    ? $flightsArrivalTime
                                                                                        ->copy()
                                                                                        ->addMinutes($depReleaseTime)
                                                                                    : $flightsArrivalTime;
                                                                            $durationDifference =
                                                                                $startTime && $endTime
                                                                                    ? $endTime
                                                                                        ->diff($startTime)
                                                                                        ->format('%H:%I')
                                                                                    : 'N/A';
                                                                            $formattedStartTime = $startTime
                                                                                ? $startTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                            $formattedEndTime = $endTime
                                                                                ? $endTime->format('j-M-y H:i')
                                                                                : 'N/A';
                                                                        @endphp

                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ $flight->flight_info ?? 'N/A' }}
                                                                            </td>
                                                                            <td class="text-nowrap">
                                                                                {{ $departure_airport->iata_code ?? 'N/A' }}
                                                                                -
                                                                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                            </td>
                                                                            <td>{{ $flightsArrivalTime->format('d M y H:i') }}
                                                                            </td>
                                                                            <td>{{ $service_sla->abbr ?? 'N/A' }}</td>
                                                                            <td>{{ $formattedStartTime }}</td>
                                                                            <td>{{ $formattedEndTime }}</td>
                                                                            <td>{{ $durationDifference }}</td>

                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </thead>
                                    </table>

                                </div>
                            </td>
                        </tr>
                    @endforeach



                    {{-- <tr>
                        <td>1</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        FRA
                                    </div>
                                    <div class="staff-img d-flex align-items-start ">
                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                            class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">

                                        Miguel
                                        Gael
                                        Max Weekly:
                                        <div class="text-warning fw-bold">
                                            40:00
                                        </div>
                                        Shifts:
                                        <div class="text-warning fw-bold">
                                            4
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">
                                                    160:00
                                                </div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">
                                                    00:00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div
                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>60%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                    style="width: 60%;" aria-valuenow="50" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-top">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0 ">
                                                <div class="data-table table-responsive align-top toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>4</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        FRA
                                    </div>
                                    <div class="staff-img d-flex align-items-start ">
                                        <img src="assets/media/avatars/300-25.jpg" height="75px"
                                            class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">

                                        Daniel
                                        Théo
                                        Max Weekly:
                                        <div class="text-warning fw-bold">
                                            40:00
                                        </div>
                                        Shifts:
                                        <div class="text-warning fw-bold">
                                            3
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">
                                                    160:00
                                                </div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">
                                                    00:00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div
                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>50%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                    style="width: 50%;" aria-valuenow="50" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        FRA
                                    </div>
                                    <div class="staff-img d-flex align-items-start ">
                                        <img src="assets/media/avatars/300-20.jpg" height="75px"
                                            class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">
                                        Julie Alvin
                                        Max Weekly:
                                        <div class="text-warning fw-bold">
                                            40:00
                                        </div>
                                        Shifts:
                                        <div class="text-warning fw-bold">
                                            4
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">
                                                    160:00
                                                </div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">
                                                    00:00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div
                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>72%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                    style="width: 72%;" aria-valuenow="50" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>4</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        FRA
                                    </div>
                                    <div class="staff-img d-flex align-items-start ">
                                        <img src="assets/media/avatars/300-15.jpg" height="75px"
                                            class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">

                                        Bautista Dyllan
                                        Max Weekly:
                                        <div class="text-warning fw-bold">
                                            40:00
                                        </div>
                                        Shifts:
                                        <div class="text-warning fw-bold">
                                            3
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">
                                                    160:00
                                                </div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">
                                                    00:00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div
                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>72%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                    style="width: 72%;" aria-valuenow="50" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>
                            <div class="row">
                                <div class="col-2">
                                    <div class="darkbluebg text-light mb-1 rounded w-75px">
                                        FRA
                                    </div>
                                    <div class="staff-img d-flex align-items-start ">
                                        <img src="assets/media/avatars/300-14.jpg" height="75px"
                                            class="align-self-start rounded">
                                    </div>
                                </div>
                                <div class="col-10 d-flex">
                                    <div class="w-175px fs-5">
                                        Mateo Juan
                                        Max Weekly:
                                        <div class="text-warning fw-bold">
                                            40:00
                                        </div>
                                        Shifts:
                                        <div class="text-warning fw-bold">
                                            2
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column align-items-center w-100">
                                        <div class="d-flex">
                                            <div class="w-175px h-50px fs-5">
                                                Max Monthly:
                                                <div class="text-warning fw-bold">
                                                    160:00
                                                </div>
                                            </div>
                                            <div class="w-125px h-50px fs-5">
                                                Actual:
                                                <div class="text-warning fw-bold">
                                                    00:00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center flex-column mt-3 w-200px">
                                            <div
                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-200px mt-auto mb-2">
                                                <span>Monthly Progress</span>
                                                <span>15%</span>
                                            </div>
                                            <div class="h-8px mx-3 w-200px bg-dark bg-opacity-50 rounded">
                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                    style="width: 15%;" aria-valuenow="50" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="data-table table-responsive align-middle">
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Shift</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Start Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                End Time</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Duration</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">
                                                Rest Time</th>
                                            <th colspan="3">Setting (Hrs)</th>
                                        </tr>
                                        <tr>
                                            <th nowrap="nowrap" class="px-5">Max</th>
                                            <th nowrap="nowrap" class="px-5">Min</th>
                                            <th nowrap="nowrap" class="px-5">Min Rest Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                <div class="deleteBtn rounded py-1 w-75px">Night</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                <div class="label-warning-ActStaff text-light rounded py-1 w-75px">
                                                    Day</div>
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                06:00
                                            </td>
                                            <td>
                                                18:00
                                            </td>
                                            <td>
                                                10:00
                                            </td>
                                            <td>
                                                03:00
                                            </td>
                                            <td>
                                                10:30
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive align-middle toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-middle">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">No
                                                                </th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Flight Number</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Sector</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Departure Arrival</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Service</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td>LA-8071</td>
                                                                <td class="text-nowrap">15 Feb 24 08:05
                                                                </td>
                                                                <td>TKGT</td>
                                                                <td class="text-nowrap">14 Feb 24 15:05
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24 21:05
                                                                </td>
                                                                <td>06:00</td>
                                                                <td>18:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>

                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </td>
                    </tr> --}}
                </tbody>
            </table>

        </div>
    </div>
    <div class="tab-pane fade  " id="FlightsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            <table class="table tableStandard table-bordered table-hover border-dark mt-2 align-top">
                <thead class="">
                    <tr>
                        <th class="px-5">No</th>
                        <th nowrap="nowrap" class="px-5">Details</th>
                        <th class="w-50">Services</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>
                            <div class="row">
                                <div class="col-3">
                                    <div class="staff-img d-flex align-items-start mb-2">
                                        <img src="storage/airline_img/lot.png"
                                            class="align-self-start rounded mh-45px mw-100px">
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        LOT-8714
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        FRA-LCY
                                    </div>
                                    <div class="aircraft text-start  mb-2">
                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png" height="35px">
                                    </div>
                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                        Minimun Not Met
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="w-125px fs-5 text-start">
                                            Status:
                                        </div>
                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-125px fs-5 text-start">
                                            Service Type:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                            DEPARTURE</div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-100px fs-5 text-start">
                                            STA/PTA:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                            PTA</div>
                                        <div class="text-warning fs-5">
                                            12-Feb-24 18:25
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
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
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
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                CKIN
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                75
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Eloise Ophelia</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td>3</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Nora Nicholas</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td>4</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Emma Charlotte Ava</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                            <tr>
                                                                <td>5</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Isabella Mia</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                SPVR
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                45
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                GATE
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                15
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>
                            <div class="row">
                                <div class="col-3">
                                    <div class="staff-img d-flex align-items-start mb-2">
                                        <img src="storage/airline_img/pc.png"
                                            class="align-self-start rounded mh-45px mw-100px">
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        PA-1963
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        FRA-MAD
                                    </div>
                                    <div class="aircraft text-start  mb-2">
                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png" height="35px">
                                    </div>
                                    <div class="greenBtn rounded py-1 min-w-90px">
                                        Requirement Met
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="w-125px fs-5 text-start">
                                            Status:
                                        </div>
                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-125px fs-5 text-start">
                                            Service Type:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                            DEPARTURE</div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-100px fs-5 text-start">
                                            STA/PTA:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                            PTA</div>
                                        <div class="text-warning fs-5">
                                            12-Feb-24 18:25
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
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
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
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                CKIN
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                75
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                SPVR
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                45
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                GATE
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                15
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>4</td>
                                            <td>
                                                CKIN
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                75
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>
                            <div class="row">
                                <div class="col-3">
                                    <div class="staff-img d-flex align-items-start mb-2">
                                        <img src="storage/airline_img/bt.png"
                                            class="align-self-start rounded mh-45px mw-100px">
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        BA-2965
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        FRA-LHR
                                    </div>
                                    <div class="aircraft text-start  mb-2">
                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png" height="35px">
                                    </div>
                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                        Minimun Not Met
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="w-125px fs-5 text-start">
                                            Status:
                                        </div>
                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-125px fs-5 text-start">
                                            Service Type:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                            DEPARTURE</div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-100px fs-5 text-start">
                                            STA/PTA:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                            PTA</div>
                                        <div class="text-warning fs-5">
                                            12-Feb-24 18:25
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
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Service</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Report Time
                                            </th>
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
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                ADMIN
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                75
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                SPVR
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                45
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                GATE
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                15
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>
                            <div class="row">
                                <div class="col-3">
                                    <div class="staff-img d-flex align-items-start mb-2">
                                        <img src="storage/airline_img/u2.png"
                                            class="align-self-start rounded mh-45px mw-100px">
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        BA-2965
                                    </div>
                                    <div class="text-warning text-start mb-2">
                                        FRA-LHR
                                    </div>
                                    <div class="aircraft text-start  mb-2">
                                        <img src="http://aviation.test/storage/turnIcon/arrPicc.png" height="35px">
                                    </div>
                                    <div class="deleteBtn rounded py-1 min-w-90px">
                                        Minimun Not Met
                                    </div>
                                </div>
                                <div class="col-9">
                                    <div class="d-flex align-items-center w-100">
                                        <div class="w-125px fs-5 text-start">
                                            Status:
                                        </div>
                                        <div class="bg-warning text-light py-1 rounded me-2 w-75">FRA
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-125px fs-5 text-start">
                                            Service Type:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 w-75">
                                            DEPARTURE</div>
                                    </div>
                                    <div class="d-flex align-items-center w-100 mt-4">
                                        <div class="w-100px fs-5 text-start">
                                            STA/PTA:
                                        </div>
                                        <div class="darkbluebg text-light py-1 rounded me-2 ms-7 w-40px">
                                            PTA</div>
                                        <div class="text-warning fs-5">
                                            12-Feb-24 18:25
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
                                <table
                                    class="table tableStandard table-bordered table-hover border-dark align-top mb-0">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">No</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Service</th>
                                            <th rowspan="2" class="align-middle text-nowrap px-5">Report Time
                                            </th>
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
                                        <tr class="toggleRow">
                                            <td>1</td>
                                            <td>
                                                ADMIN
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                75
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>2</td>
                                            <td>
                                                SPVR
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                45
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                            <td>
                                                2
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="8" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="toggleRow">
                                            <td>3</td>
                                            <td>
                                                GATE
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 15:05
                                            </td>
                                            <td class="text-nowrap">
                                                12 Feb 24 21:05
                                            </td>
                                            <td>
                                                15
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                            <td>
                                                1
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="9" class="p-0">
                                                <div class="data-table table-responsive toggleTable">
                                                    <table
                                                        class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                                        <thead class="">
                                                            <tr>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    No</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Staff Details</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Report Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Release Time</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Duration</th>
                                                                <th nowrap="nowrap" class="px-5">
                                                                    Rest Time</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>1</td>
                                                                <td class="d-flex">
                                                                    <div
                                                                        class="bg-warning text-light py-1 rounded w-40px me-2">
                                                                        FRA</div>
                                                                    <div class="fs-5 me-2 text-nowrap">
                                                                        Elodie Kahlani Eloise</div>
                                                                    <div
                                                                        class="bg-danger text-light py-1 rounded w-125px">
                                                                        Manually Rosterred</div>
                                                                </td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    15:05</td>
                                                                <td class="text-nowrap">14 Feb 24
                                                                    21:05</td>
                                                                <td>06:00</td>
                                                                <td></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
    <div class="tab-pane fade  " id="SettingsLoad" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td>
                            <h3>General Settings</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Staff Assignment</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Max Hours</td>
                        <td>10</td>
                    </tr>
                    <tr>
                        <td>Min Hours</td>
                        <td>3</td>
                    </tr>
                    <tr>
                        <td>Min Rest Time</td>
                        <td>10.5</td>
                    </tr>
                    <tr>
                        <td>Airport License Check</td>
                        <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                    <tr>
                        <td>Airline License Check</td>
                        <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16">
                                <path
                                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z">
                                </path>
                            </svg></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="table-responsive">
            <table class="table tableStandard my-2">
                <thead>
                    <tr>
                        <td>
                            <h3>Manual Staff Assignment</h3>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                1. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                2. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                3. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                4. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT</td>
                        <td>1) FRA-Mahesh Gur</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                    <tr>
                        <td>
                            <div class="darkbluebg text-light py-1 rounded me-2 w-55px">
                                5. Flight</div>
                        </td>
                        <td>A3-531 (FRA-SKG) | PTD: 28/Aug/24 08:55</td>
                    </tr>
                    <tr>
                        <td>Services Assigned</td>
                        <td>Staff Assigned</td>
                    </tr>
                    <tr>
                        <td>1) TKGT-T</td>
                        <td>1) FRA-Lingou Ratatouille</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $(document).ready(function() {
            $(".toggleTable").hide();
            $(".toggleRow").click(function() {
                $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            // Use Bootstrap's collapse functionality and jQuery for managing the open state
            const collapseElements = document.querySelectorAll('[data-bs-toggle="collapse"]');

            collapseElements.forEach(element => {
                element.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-bs-target');
                    const targetElement = document.querySelector(targetId);

                    // Collapse all other elements
                    collapseElements.forEach(el => {
                        const elTargetId = el.getAttribute('data-bs-target');
                        if (elTargetId !== targetId) {
                            const elTargetElement = document.querySelector(elTargetId);
                            if (elTargetElement.classList.contains('show')) {
                                elTargetElement.classList.remove('show');
                            }
                        }
                    });

                    // Toggle the current element
                    targetElement.classList.toggle('show');
                });
            });
        });
    </script>
@endpush
