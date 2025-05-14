<div class="card-body pt-2">
    <div class="data-table table-responsive align-middle">
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
            <thead class="text-center">
            <tr>
                <th class="text-nowrap align-middle">No</th>
                <th class="text-nowrap align-middle px-5">Date</th>
                <th class="text-nowrap align-middle px-5">Station</th>
                <th class="text-nowrap align-middle px-5">Service</th>
                <th class="text-nowrap align-middle px-2">PLN Start Time</th>
                <th class="text-nowrap align-middle px-2">ACT Start Time</th>
                <th class="text-nowrap align-middle px-2">PLN End Time</th>
                <th class="text-nowrap align-middle px-2">ACT End Time</th>
                <th class="text-nowrap align-middle px-2">PLN Duration</th>
                <th class="text-nowrap align-middle px-2">ACT Duration</th>
                <th class="text-nowrap align-middle px-5">Time In</th>
                <th class="text-nowrap align-middle px-5">Time Out</th>
            </tr>
            </thead>
            <tbody>
            @php

                $emp = $employee;  // Employee variable comes from the controller

                // Fetching user and airport details
                $user = \App\Models\User::where('id', $emp->user_id)->first();
                $airport = \App\Models\HRM\Airport::where('id', $user->airport_id)->first();
                $station = $airport ? $airport->iata_code : 'N/A';

                // Fetching roster service details
                $roster_service_employee = \App\Models\HRM\RosterServiceClient::where('employee_id', $employee->id)
                    ->orderBy('date', 'asc') // Order by date
                    ->get();

                // Grouping by date for row spanning
                $groupedByDate = $roster_service_employee->groupBy('date');


                // Fetching attendance details
                $attendances = \App\Models\HRM\Attendance::where('employee_id', $emp->id)->get()->keyBy('date');

            @endphp

            @foreach($groupedByDate as $date => $services)
                @foreach($services as $index => $roster)
                    <tr class="h-20px">
                        @if($loop->first)
                            <td rowspan="{{ count($services) }}">{{ $loop->parent->iteration }}</td>
                            <td rowspan="{{ count($services) }}">{{ $date ?? 'N/A' }}</td>
                            <td rowspan="{{ count($services) }}">{{ $station }}</td>
                        @endif
{{--                        <td>--}}
{{--                            @php--}}
{{--                                $rosterService = $roster->rosterService;--}}
{{--                                $slaService = $rosterService->slaService;--}}

{{--                                $plannedDuration = $roster && $roster->time_in && $roster->time_out--}}
{{--                                 ? \Carbon\Carbon::parse($roster->time_in)->diff(\Carbon\Carbon::parse($roster->time_out))->format('%H hours %I minutes')--}}
{{--                                 : '-';--}}
{{--                                 $actualDuration = $roster && $roster->actual_time_in && $roster->actual_time_out--}}
{{--                                     ? \Carbon\Carbon::parse($roster->actual_time_in)->diff(\Carbon\Carbon::parse($roster->actual_time_out))->format('%H hours %I minutes')--}}
{{--                                     : '-';--}}
{{--                            @endphp--}}
{{--                            {{ $slaService->abbr ?? '-' }}--}}
{{--                        </td>--}}
                        <td>
                            @php
                                $rosterService = $roster->rosterService;
                                $slaService = optional($rosterService)->slaService;

                                $plannedDuration = ($roster && $roster->time_in && $roster->time_out)
                                    ? \Carbon\Carbon::parse($roster->time_in)->diff(\Carbon\Carbon::parse($roster->time_out))->format('%H hours %I minutes')
                                    : '-';

                                $actualDuration = ($roster && $roster->actual_time_in && $roster->actual_time_out)
                                    ? \Carbon\Carbon::parse($roster->actual_time_in)->diff(\Carbon\Carbon::parse($roster->actual_time_out))->format('%H hours %I minutes')
                                    : '-';
                            @endphp

                            {{ $slaService->abbr ?? '-' }}
                        </td>
                        <td>{{ date('H:i', strtotime($roster->time_in)) }}</td>
                        <td>{{ $roster->actual_time_in ? date('H:i', strtotime($roster->actual_time_in)) : '-' }}</td>
                        <td>{{ date('H:i', strtotime($roster->time_out)) }}</td>
                        <td>{{ $roster->actual_time_out ? date('H:i', strtotime($roster->actual_time_out)) : '-' }}</td>
                        <td>{{$plannedDuration}}</td>
                        <td>{{$actualDuration}}</td>

                        @if($loop->first)
                            @php
                                $attendance = $attendances->get($date);
                            @endphp
                            <td rowspan="{{ count($services) }}">{{ $attendance ? date('H:i', strtotime($attendance->time_in)) : '-' }}</td>
                            <td rowspan="{{ count($services) }}">
                                {{ $attendance && $attendance->time_out ? date('H:i', strtotime($attendance->time_out)) : '-' }}
                            </td>
                        @endif
                    </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>
</div>
