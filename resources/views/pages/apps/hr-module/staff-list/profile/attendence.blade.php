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
                     $user = DB::table('users')->where('id', $attendance->employee->user_id)->first();
                     $airport = DB::table('airports')->where('id', $user->airport_id)->first();
                     if($airport){
                         $station = $airport->iata_code;
                     }else{
                          $station = 'N/A';
                     }

                    // Show Service

//                    $roster_service_employee = DB::table('roster_service_employee')->where('employee_id', $attendance->employee->id)
//                      ->where('date', $attendance->date)->first();

                     $roster_service_employee = DB::table('roster_service_employee')->where('employee_id', $user->id)->first();
                     if($roster_service_employee){
                         $roster_service = DB::table('roster_services')->where('id', $roster_service_employee->roster_service_id)->first();

                         $airline_sla = DB::table('airline_sla')->where('id', $roster_service->service_id)->first();
                         $service = DB::table('services')->where('id', $airline_sla->service_id)->first();
                         $abbr = $service->abbr;

                            // Calculate PNL Duration including hours and minutes
                         $plannedDuration = $roster_service_employee->time_in && $roster_service_employee->time_out
                            ? \Carbon\Carbon::parse($roster_service_employee->time_in)
                           ->diff(\Carbon\Carbon::parse($roster_service_employee->time_out))
                           ->format('%H hours %I minutes')
                            : null;

                          // Calculate ACT Duration including hours and minutes--}}
                       $actualDuration = $roster_service_employee && $roster_service_employee->actual_time_in && $roster_service_employee->actual_time_out
                            ? \Carbon\Carbon::parse($roster_service_employee->actual_time_in)
                           ->diff(\Carbon\Carbon::parse($roster_service_employee->actual_time_out))
                           ->format('%H hours %I minutes')
                            : null;



                     } else {
                         $abbr = 'N/A';
                         $actualDuration = '-';
                         $plannedDuration = '-';
                     }




//                      $roster_service = DB::table('roster_services')->where('id', $roster_service_employee->roster_service_id)->first();
//                      dd($roster_service);
//                      $service
//                     $service = $roster_service_employee->service->name ?? 'N/A';





                    // Calculate PNL Duration including hours and minutes
//                     $plannedDuration = $roster_service_employee->time_in && $roster_service_employee->time_out
//                         ? \Carbon\Carbon::parse($roster_service_employee->time_in)->diff(\Carbon\Carbon::parse($roster_service_employee    ->time_out))->format('%H hours %I minutes')
//                         : 'N/A';


                @endphp
                <tr>
                    <td rowspan="2">{{ $loop->iteration }}</td>
                    <td rowspan="2">{{ $attendance->date ?? 'N/A' }}</td>
                    <td rowspan="2">{{ $station }}</td>
                    <td >
                        @if($abbr)
                            {{ $abbr }}
                        @else
                            N/A
                        @endif

                    </td>

                    <td>{{ $roster_service_employee->time_in ?? '-' }}</td>
                    <td>{{ $roster_service_employee->actual_time_in ?? '-' }}</td>
                    <td>{{ $roster_service_employee->time_out ?? '-' }}</td>
                    <td>{{ $roster_service_employee->actual_time_out ?? '-' }}</td>
                    <td>{{ $plannedDuration }}</td>
                    <td>{{ $actualDuration }}</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_in)) }}</td>
                    <td rowspan="2">{{ date('H:i', strtotime($attendance->time_out)) }}</td>
                </tr>
                <tr>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>
                    <td  class="text-center">Remarks</td>

                </tr>
            @endforeach



            </tbody>
        </table>

    </div>
</div>
