<hr class="my-3">
<div class="row px-0">
    <div class="col-lg-4 col-sm-6 justify-content-center d-flex">
        <label class="px-1"><b>{{ $flights[0]->flight_info }} {{ $flights[0]->itinerary??'' }}</b></label>
    </div>
    @if($flights[0]->departure_service==1)
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >STD:<b>{{dateTimeFormate($flights[0]->std,'H:i')}}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >ETD:<b>{{dateTimeFormate($flights[0]->etd,'H:i')}}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >ATD:<b>{{dateTimeFormate($flights[0]->atd,'H:i')}}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" ><b>DEP </b></label>
        </div>
    @elseif($flights[0]->arrival_service==1)
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >STA:<b>{{dateTimeFormate($flights[0]->sta,'H:i')}}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >ETA:<b>{{dateTimeFormate($flights[0]->eta,'H:i')}}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" >ATA:<b>{{dateTimeFormate($flights[0]->ata,'H:i')}}</b></label>
        </div>
         <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1" ><b>ARR </b></label>
        </div>
    @endif
</div>
<hr class="my-3">
<div class="row px-0">
    @foreach ($flights as $flight)
        
        @if($flight->turnaround_service==1)
            @php
                $turn_paired = app()->make('App\Services\FilghtSlaService')->getTurnPaired($flight->flight_info, $startDate, $endDate);
               if($turn_paired){
                   $calTimes = calculate_flight_turnaround_time($flight->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $flight->turn_report_type, $flight->turn_release_type, $flight->turn_release_time, $flight->turn_report_time, $turn_paired->turn_report_time , $turn_paired->turn_release_time);
                }
            @endphp
        @else
            @php($calTimes=calculate_flight_time($flights[0]->std, $flights[0]->sta, $flight->arr_report_type, $flight->arr_release_type, $flight->dep_report_type, $flight->dep_release_type, $flight->dep_release_time, $flight->dep_report_time, $flight->arr_report_time, $flight->arr_release_time, $flight->departure_service, $flight->arrival_service))
        @endif

        @php($total_staff_reqs = ($flight->arr_staff_req??0) + ($flight->dep_staff_req??0) + ($flight->turn_staff_req??0))
        @php($rosterServiceEmps=getRosterServices($roster_id??0, $flight->flight_id, 0,  $flight->service_id))
        <div class="col-sm-3">
            <div class="row text-center">
                <div class="col-12 fs-6">{{dateTimeFormate($calTimes['startTime'],'H:i')}} - {{ dateTimeFormate($calTimes['endTime'],'H:i') }}</div>
            </div>
            <div class="row justify-content-center">
                <div class="col-sm-12 col-12 d-flex">
                    <div class="oceanBg text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center w-100">{{ $flight->abbr }}-{{ $total_staff_reqs }}</div>
                </div>
                <div class="col-sm-12 ps-5">
                @foreach ($rosterServiceEmps as $rosterServiceEmp)
                <span class="fs-8">{{ $rosterServiceEmp->get_employee->first_name }} {{ $rosterServiceEmp->get_employee->last_name }}</span>
                <br>
                @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>
<hr class="my-3">

@foreach ($flights as $key =>$row)

    <?php
        if($row->turnaround_service==1){
                $turn_paired = app()->make('App\Services\FilghtSlaService')->getTurnPaired($row->flight_info, $startDate, $endDate);
               if($turn_paired){
                   $times = calculate_flight_turnaround_time($row->std, $turn_paired->sta, $turn_paired->turn_report_type, $turn_paired->turn_release_type, $row->turn_report_type, $row->turn_release_type, $row->turn_release_time, $row->turn_report_time, $turn_paired->turn_report_time , $turn_paired->turn_release_time);
                }
        }else{
            $times=calculate_flight_time($flights[0]->std, $flights[0]->sta, $row->arr_report_type, $row->arr_release_type, $row->dep_report_type, $row->dep_release_type, $row->dep_release_time, $row->dep_report_time, $row->arr_report_time, $row->arr_release_time, $row->departure_service, $row->arrival_service, $row->turnaround_service);
        }
        ?>

    <div class="row sla-info">
        <div class="col-sm-4 mt-2 col-12  d-flex align-items-center text-center ps-0">
            <div class="oceanBg text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3" style="width: 70%">{{ $row->abbr }}</div>
            <input type="checkbox" name="service_id[]" style="margin-top:0px; margin-left:9px; transform: scale(1.7);" data-department_id="{{ $department_id??0 }}" data-employee_id="{{ $employee_id }}" data-scheduled_departure_time="{{$row->std}}" data-scheduled_arrival_time="{{$row->sta}}" data-flight_id="{{ $row->flight_id }}" data-airline_id="{{ $row->airline_id }}" data-service_id="{{ $row->service_id }}" data-dep_release_time="{{ $row->dep_release_time}}" data-dep_report_time="{{ $row->dep_report_time}}" data-departure_service="{{$row->departure_service??0}}" data-arrival_service="{{ $row->arrival_service??0 }}" data-turnaround_service="{{ $row->turnaround_service??0 }}"  data-arr_report_time="{{ $row->arr_report_time }}" data-arr_release_time="{{ $row->arr_release_time }}" data-arr_report_type="{{ $row->arr_report_type }}" data-arr_release_type="{{ $row->arr_release_type }}" data-dep_report_type="{{ $row->dep_report_type }}" data-dep_release_type="{{ $row->dep_release_type }}">
        </div>

        <div class="col-sm-4 mt-2 ">
            <div class="row mb-1 justify-content-end display-n">
                <div class="col-3">
                    <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                </div>
                <div class=" col-8 p-0">
                    <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="{{ dateTimeFormate($times['startTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                </div>
            </div>

            <div class="row mb-1 justify-content-center">
                <div class="col-3">
                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="start_time_pln" name="start_time_pln[]" value="{{ dateTimeFormate($times['startTime']) }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                    </div>
                    <a id="" class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-6 h-6 h-20px copy_sla_start_time">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-3">
                        <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="start_time_act" name="start_time_act[]" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                    </div>
                    <a id="" class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-6 h-6 h-20px copy_act_start_time">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-sm-4 mt-2">
            <div class="row mb-1 justify-content-end display-n">
                <div class="col-3">
                    <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                </div>
                <div class=" col-8 p-0">
                    <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="{{ dateTimeFormate($times['endTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                </div>
            </div>
            <div class="row mb-1 justify-content-end">
                <div class="col-3">
                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="release_time_pln" name="release_time_pln[]" value="{{ dateTimeFormate($times['endTime']) }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
                    </div>
                    <a id=""
                        class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-6 h-6 h-20px copy_sla_release_time">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
            <div class="row justify-content-end">
                <div class="col-3">
                    <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="release_time_act" name="release_time_act[]" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
                    </div>
                    <a id="" class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            class="w-6 h-6 h-20px copy_act_release_time">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

@endforeach

