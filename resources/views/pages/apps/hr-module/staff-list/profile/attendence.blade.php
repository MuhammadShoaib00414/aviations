<div class="card-body pt-2">
    <div class="data-table table-responsive align-middle">
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
            <thead class="text-center">
            <tr>
                <th class="text-nowrap ">No</th>
                <th class="text-nowrap px-5">Date</th>
                <th class="text-nowrap px-5">Station</th>
                <th class="text-nowrap px-5">Service</th>
                <th class="text-nowrap px-2">PLN Start Time</th>
                <th class="text-nowrap px-2">ACT Start Time</th>
                <th class="text-nowrap px-2">PLN End time</th>
                <th class="text-nowrap px-2">ACT End time</th>
                <th class="text-nowrap px-2">PNL Duration</th>
                <th class="text-nowrap px-2">ACT Duration</th>
                <th class="text-nowrap px-5">Time In</th>
                <th class="text-nowrap px-5">Time Out</th>
            </tr>
            </thead>
            <tbody>

            @foreach($attendances as  $attendance)
                @php


                    // Show Aiport Station
                    $arlineSla = DB::table('airline_sla')->where('airline_id', $attendance->airline_id)->first();
                    $airport= DB::table('airports')->where('id', $arlineSla->airport_id)->first();

                    // Show Service
                    $service = DB::table('services')->where('id', $arlineSla->service_id)->first();

                   // Show Roster Service Employee
                    $roster_service_employee = DB::table('roster_service_employee')->where('employee_id', $attendance->employee->id)->first();


                    // Calculate PNL Duration including hours and minutes
//                     $plannedDuration = $roster_service_employee->time_in && $roster_service_employee->time_out
//                         ? \Carbon\Carbon::parse($roster_service_employee->time_in)->diff(\Carbon\Carbon::parse($roster_service_employee    ->time_out))->format('%H hours %I minutes')
//                         : 'N/A';

                   // Calculate ACT Duration including hours and minutes--}}
//                        $actualDuration = $roster_service_employee && $roster_service_employee->actual_time_in && $roster_service_employee->actual_time_out
//                            ? \Carbon\Carbon::parse($roster_service_employee->actual_time_in)->diff(\Carbon\Carbon::parse($roster_service_employee->actual_time_out))->format('%H hours %I minutes')
//                         : 'N/A';
                @endphp
                <tr>
                    <td rowspan="2">{{ $loop->iteration }}</td>
                    <td rowspan="2">{{ $attendance->date ?? 'N/A' }}</td>
                    <td rowspan="2">{{ $airport->iata_code ?? 'N/A' }}</td>
                    <td rowspan="2">{{ $service->abbr ?? 'N/A' }}</td>

                    <td>{{ $roster_service_employee->time_in ?? '-' }}</td>
                    <td>{{ $roster_service_employee->actual_time_in ?? '-' }}</td>
                    <td>{{ $roster_service_employee->time_out ?? '-' }}</td>
                    <td>{{ $roster_service_employee->actual_time_out ?? '-' }}</td>
                    <td>0.0</td>
                    <td>0.0</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_in)) }}</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_out)) }}</td>
                </tr>
            @endforeach



            </tbody>
        </table>

    </div>
</div>
