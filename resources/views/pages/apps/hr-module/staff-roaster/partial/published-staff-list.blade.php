@php
    use Carbon\Carbon;
    use Carbon\CarbonInterval;
@endphp
@push('styles')
    <style>
        .tableStandard td {
            padding: 3px 8px !important;
        }
    </style>
@endpush
<ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
    @can('Roster')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                role="tab" aria-selected="false" href="#StaffListLoads" data-bs-toggle="tab" tabindex="-1">
                Staff List
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Flights')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                aria-selected="false" href="#FlightsLoads" data-bs-toggle="tab" tabindex="-1">
                Flights
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Settings')
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                aria-selected="false" href="#SettingsLoads" data-bs-toggle="tab" tabindex="-1">
                Settings
                <span class="underline"></span>
            </a>
        </li>
    @endcan
</ul>
<div class="tab-content">
    @can('Roster')
        <div class="tab-pane fade  show active" id="StaffListLoads" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive align-top">
                <table class="table tableStandard table-bordered border-dark mt-2 align-top">
                    <thead class="">
                        <tr>
                            <th class="px-5">No</th>
                            <th nowrap="nowrap" class="px-5">Details</th>
                            <th class="w-75">Roster</th>
                        </tr>
                    </thead>
                    <tbody>

                        @php
                            $i = 1;
                        @endphp

                        @foreach ($groupedRosters as $employeeId => $employeeRosters)
                            @php
                                $employee = \App\Models\HRM\Employee::where('id', $employeeId)->first();
                            @endphp
                            <tr>
                                <td style="padding: 3px 8px!important;" class=" text-center">{{ $loop->iteration }}</td>
                                <td style="padding:8px!important;" class="w-100 ps-0">
                                    <div class="row">
                                        <div class="col-2">
                                            @php
                                                if (isset($employee->user) && !empty($employee->user->avatar)) {
                                                    $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                                                } else {
                                                    // Check gender and set default image
                                                    if ($employee->gender === 'Male') {
                                                        $profileImage = asset('uploads/avatar/male.jpg');
                                                    } elseif ($employee->gender === 'Female') {
                                                        $profileImage = asset('uploads/avatar/female.jpg');
                                                    } else {
                                                        $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                                    }
                                                }
                                            @endphp
                                            <div class="staff-img d-flex align-items-start">
                                                <img src='{{ $profileImage }}' height="55px"
                                                    class="align-self-start rounded">
                                            </div>
                                            <div class="BlueBg text-light mt-2 rounded w-55px text-center">
                                                @php
                                                    $roster = $employeeRosters->first()->roster;
                                                    $airport_name = \App\Models\Admin\Airport::find(
                                                        $roster->airport_id,
                                                    );
                                                @endphp

                                                {{ $airport_name->iata_code ?? 'N/A' }}
                                            </div>
                                            <p class="mb-0 py-2 text-start"> @php
                                                $positions = null;
                                                if (!is_null($employee)) {
                                                    $positions = DB::table('positions')
                                                        ->where('id', $employee->designation_id)
                                                        ->first();
                                                }
                                            @endphp
                                                {{ $positions->name ?? 'N/A' }}
                                            </p>
                                        </div>

                                        <div class="col-10">
                                            <div class="row">
                                                <div class="col-lg-5 col-sm-6 ps-5">
                                                    <div class="fs-8 text-start text-wrap">
                                                        <p class="mb-0">{{ $employee?->first_name }}
                                                            {{ $employee?->last_name }}</p>
                                                        Max Weekly:
                                                        <div class="text-warning fw-bold">{{ $employee?->max_hours / 4 }}
                                                            Hrs</div>
                                                        Shifts:
                                                        <span class="text-warning fw-bold">3</span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7 col-sm-6">
                                                    <div class="d-flex flex-column align-items-center w-100">
                                                        <div class="d-flex justify-content-between w-100">
                                                            <div class="h-40px fs-8">
                                                                Max Monthly:
                                                                <div class="text-warning fw-bold  text-center">
                                                                    {{ $employee?->max_hours }}:00
                                                                </div>
                                                            </div>
                                                            <div class="h-40px fs-8">
                                                                Actual:
                                                                <div class="text-warning fw-bold  text-center">00:00</div>
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center flex-column mt-3 w-150px">
                                                            @php
                                                                $progressPercentage = min(
                                                                    10,
                                                                    ($employee?->max_hours / 100) * 4,
                                                                );
                                                            @endphp
                                                            <div
                                                                class="d-flex justify-content-between fw-bold fs-6 text-dark opacity-75 w-150px mt-auto mb-2 fs-8">
                                                                <span>Monthly Progress</span>
                                                                <span>{{ $progressPercentage }}%</span>
                                                            </div>
                                                            <div class="h-8px mx-3 w-150px bg-dark bg-opacity-50 rounded">
                                                                <div class="bg-warning rounded h-8px" role="progressbar"
                                                                    style="width: {{ $progressPercentage }}%;"
                                                                    aria-valuenow="{{ $progressPercentage }}"
                                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 3px 0px!important;" class="p-0">
                                    <div class="data-table table-responsive align-middle">

                                        <table class="table tableStandard table-bordered border-dark align-middle mb-0">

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
                                                    <th rowspan="2" class="align-middle text-nowrap px-5">Overlap
                                                        Time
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

                                                $index = 1;
                                                $totalDurationMinutes = 0;
                                            @endphp


                                            @foreach ($employeeRostersGrouped as $date => $rosters)
                                                @php
                                                    $index = 1;
                                                    $services = [];
                                                    $totalDurationMinutes = 0;

                                                    foreach ($rosters as $roster) {
                                                        $timeIn = Carbon::parse($roster->time_in);
                                                        $timeOut = Carbon::parse($roster->time_out);

                                                        // Get the difference in hours and minutes
                                                        $diffInHoursAndMinutes = $timeOut
                                                            ->diff($timeIn)
                                                            ->format('%h:%i');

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
                                                                ? \Carbon\Carbon::parse($flight->sta)
                                                                : \Carbon\Carbon::parse($flight->std);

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
                                                        $services[] = [
                                                            'start_datetime' => $startTime,
                                                            'end_datetime' => $endTime,
                                                        ];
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

                                                    usort($services, function ($a, $b) {
                                                        return $a['start_datetime']->lt($b['start_datetime']) ? -1 : 1;
                                                    });

                                                    $totalTimeSpentMinutes = 0;
                                                    $lastEndTime = Carbon::createFromTimestamp(0);

                                                    foreach ($services as $service) {
                                                        $start = $service['start_datetime'];
                                                        $end = $service['end_datetime'];

                                                        // Ensure no overlap by adjusting the start time
                                                        if ($lastEndTime !== null && $start->lt($lastEndTime)) {
                                                            $start = $lastEndTime;
                                                        }

                                                        // Calculate time spent only if the adjusted start time is before the end time
                                                        if ($start->lt($end)) {
                                                            $totalTimeSpentMinutes += $start->diffInMinutes($end);
                                                        }

                                                        // Update the last end time for the next iteration
                                                        $lastEndTime = $end->gt($lastEndTime) ? $end : $lastEndTime;
                                                    }

                                                    // Total minutes in 24 hours
                                                    $totalMinutes24Hours = 24 * 60; // 1440 minutes
                                                    $remainingMinutes = $totalMinutes24Hours - $totalTimeSpentMinutes;

                                                    // Format the remaining time
                                                    $remainingHours = floor($remainingMinutes / 60);
                                                    $remainingMinutes = $remainingMinutes % 60;
                                                    $remainingTimeFormatted = sprintf(
                                                        '%02d:%02d',
                                                        $remainingHours,
                                                        $remainingMinutes,
                                                    );

                                                    // Total hours in a day
                                                    $totalHoursInDay = Carbon::createFromTime(24, 0); // 24 hours, 00 minutes

                                                    // Assuming $diffInHoursAndMinutes = '1:15'
                                                    [$hours, $minutes] = explode(':', $diffInHoursAndMinutes); // Separate hours and minutes

                                                    // Convert $diffInHoursAndMinutes to Carbon object
                                                    $diffTime = Carbon::createFromTime($hours, $minutes);

                                                    // Subtract the time difference from 24 hours
                                                    $remainingTime = $totalHoursInDay
                                                        ->subHours($diffTime->hour)
                                                        ->subMinutes($diffTime->minute);

                                                    // Format the remaining time as "H:i" (hours:minutes)
                                                    $remainingHoursAndMinutes = $remainingTime->format('H:i');

                                                    // Now, format the remaining hours and minutes (since elapsedHours is in whole hours, minutes will be 0)

                                                @endphp



                                                {{-- var_dump( $totalTimeSpent[0]); --}}

                                                <tr data-bs-toggle="collapse"
                                                    data-bs-target="#collapse_{{ $date }}_{{ $employeeId }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapse_{{ $date }}_{{ $employeeId }}">
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $index }}</td>
                                                    <td style="padding: 3px 8px!important;">
                                                        <div class="deleteBtn rounded py-1 w-75px  text-center">Night</div>
                                                    </td>
                                                    <td style="padding: 3px 8px!important;"
                                                        class="text-nowrap text-center">
                                                        {{ \Carbon\Carbon::parse($roster->time_in)->format('j-M-y H:i') }}


                                                    </td>
                                                    <td style="padding: 3px 8px!important;"
                                                        class="text-nowrap text-center">

                                                        {{ \Carbon\Carbon::parse($roster->time_out)->format('j-M-y H:i') }}

                                                    </td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $diffInHoursAndMinutes }}</td>
                                                    <td style="padding: 3px 8px!important;"class=" text-center">
                                                        {{-- {{ $remainingDurationFormatted }} --}}
                                                        {{ $remainingHoursAndMinutes }}
                                                    </td>
                                                    <td style="padding: 3px 8px!important;"class=" text-center">

                                                        {{ sprintf('%02d:%02d', floor($totalTimeSpentMinutes / 60), $totalTimeSpentMinutes % 60) }}


                                                    </td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $rosters->first()->roster->max_hours ?? '0' }}</td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $rosters->first()->roster->min_hours ?? '0' }}</td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $rosters->first()->roster->min_res_time ?? '0' }}</td>
                                                </tr>

                                                <tr class="collapse"
                                                    id="collapse_{{ $date }}_{{ $employeeId }}">
                                                    <td style="padding: 3px 8px!important;" colspan="10">
                                                        <div class="p-3">
                                                            <table
                                                                class="table tableStandard table-striped table-sm mb-0 align-top">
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
                                                                                        $flight->sta,
                                                                                    )
                                                                                    : \Carbon\Carbon::parse(
                                                                                        $flight->std,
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
                                                                            <td style="padding: 3px 8px!important;"
                                                                                class=" text-center">
                                                                                {{ $loop->iteration }}</td>
                                                                            <td style="padding: 3px 8px!important;"
                                                                                class=" text-center">
                                                                                {{ $flight->flight_info ?? 'N/A' }}
                                                                            </td>
                                                                            <td style="padding: 3px 8px!important;"
                                                                                class="text-nowrap text-center">
                                                                                {{ $departure_airport->iata_code ?? 'N/A' }}
                                                                                -
                                                                                {{ $arrival_airport->iata_code ?? 'N/A' }}
                                                                            </td>
                                                                            <td style="padding: 3px 8px!important;"
                                                                                class="d-flex text-center">
                                                                                <p class="mb-0 w-100px">
                                                                                    {{ $flightsArrivalTime->format('d M y H:i') }}
                                                                                    @if ($service->arrival_service == 1)
                                                                                </p>
                                                                                <div
                                                                                    class="lightBlueBtn w-30px h-15px text-center">
                                                                                    STA</div>
                                                                            @else
                                                                                <div
                                                                                    class="lightBlueBtn w-30px h-15px text-center">
                                                                                    STD </div>
                                                                    @endif

                                                    </td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $service->abbr ?? 'N/A' }}</td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ \Carbon\Carbon::parse($roster->time_in)->format('j-M-y H:i') }}
                                                    </td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ \Carbon\Carbon::parse($roster->time_out)->format('j-M-y H:i') }}
                                                    </td>
                                                    <td style="padding: 3px 8px!important;" class=" text-center">
                                                        {{ $diffInHoursAndMinutes }}</td>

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
        </tbody>
        </table>
    </div>
    </div>
@endcan
@can('Flights')
    <div class="tab-pane fade  " id="FlightsLoads" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive align-top">
            @include('pages.apps.hr-module.staff-roaster.partial.published-flights')
        </div>
    </div>
@endcan
@can('Settings')
    <div class="tab-pane fade  " id="SettingsLoads" role="tabpanel" aria-labelledby="flightsTab-tab">
        @include('pages.apps.hr-module.staff-roaster.partial.published-general-settings')
    </div>
@endcan
</div>
@push('scripts')
    <script>
        document.getElementById('loadFlightsBtn').addEventListener('click', function() {
            // Get the selected value from the dropdown
            var selectedValue = document.getElementById('flightSelect').value;

            // Check if a value is selected
            if (selectedValue) {
                // Redirect to the URL with the selected key
                window.location.href = "staff-roster" + selectedValue;
            } else {
                alert('Please select a flight first.');
            }
        });
    </script>
@endpush
