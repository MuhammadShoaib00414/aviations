<hr class="m-3">
<div class="tab-pane text-center">
    <label class="px-1">Flight:<b>{{ $flights[0]->flight_info }}</b></label>
    @if($flights[0]->arr_staff_req??0 > 0)
        <label class="px-1" >STA:<b> {{ \Carbon\Carbon::parse($flights[0]->sta)->format('d H:i') }}</b></label>
        <label class="px-1" ><b> Arrival</b></label>
    @else
        <label class="px-1" >STD:<b>{{ \Carbon\Carbon::parse($flights[0]->std)->format('d H:i') }}</b></label>
        <label class="px-1" ><b>Departure </b></label>
    @endif
</div>
<div class="row">
    @foreach ($flights as $flight)
        @php($total_staff_reqs = $flight->arr_staff_req??0 + $flight->dep_staff_req??0)
        @php($rosterServiceEmps=getRosterServices($roster_id??0, $flight->flight_id, 0,  $flight->service_id))
        @php($calTimes=calculate_flight_time($flights[0]->std, $flights[0]->sta, $flight->arr_report_type, $flight->arr_release_type, $flight->dep_report_type, $flight->dep_release_type, $flight->dep_release_time, $flight->dep_report_time, $flight->arr_report_time, $flight->arr_release_time, $flight->departure_service, $flight->arrival_service))
        <div class="col-sm-3">
            <div class="row mb-1">
                <div class="col-2">
                    <span class="fs-9">Start</span>
                </div>
                <div class=" col-10">
                    <input type="text" readonly disable value="{{ dateTimeFormate($calTimes['startTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                </div>
            </div>
            <div class="row ">
                <div class="col-2">
                    <span class="fs-9">End</span>
                </div>
                <div class="col-10">
                    <input type="text" readonly disabled  value="{{ dateTimeFormate($calTimes['endTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 mt-2 col-12 d-flex">
                    <div class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3" style="width: 100% !important">{{ $flight->abbr }} - {{ $total_staff_reqs }}</div>
                </div>
                <div class="col-sm-12 ">
                @foreach ($rosterServiceEmps as $rosterServiceEmp)
                
                <span class="fs-9">{{ $rosterServiceEmp->roster_employees->get_employee->first_name }} {{ $rosterServiceEmp->roster_employees->get_employee->last_name }}</span>
                <br>    
                @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>
<hr class="m-3">
<div class="row">
    <div class="col-sm-2 mt-2">
    </div>
    <div class="col-sm-5 mt-2">
        <p class="staffTime h-6px w-110px text-end fw-bold">Start Time</p>
    </div>
    <div class="col-sm-5 mt-2">
        <p class="staffTime h-6px w-130px text-end fw-bold ps-3">Release Time</p>
    </div>
</div>
@foreach ($flights as $key =>$row)
    @php($times=calculate_flight_time($flights[0]->std, $flights[0]->sta, $row->arr_report_type, $row->arr_release_type, $row->dep_report_type, $row->dep_release_type, $row->dep_release_time, $row->dep_report_time, $row->arr_report_time, $row->arr_release_time, $row->departure_service, $row->arrival_service))
    <div class="row sla-info">
        <div class="col-sm-2 mt-2 col-12  d-flex justify-content-center align-items-center text-center">
            <div class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">{{ $row->abbr }}</div>
            <input type="checkbox" name="service_id[]" style="margin-top:10px; margin-left:9px; transform: scale(1.7);" data-employee_id="{{ $employee_id }}" data-scheduled_departure_time="{{$row->std}}" data-scheduled_arrival_time="{{$row->sta}}" data-flight_id="{{ $row->flight_id }}" data-airline_id="{{ $row->airline_id }}" data-service_id="{{ $row->service_id }}" data-dep_release_time="{{ $row->dep_release_time}}" data-dep_report_time="{{ $row->dep_report_time}}" data-departure_service="{{$row->departure_service??0}}" data-arrival_service="{{ $row->arrival_service??0 }}"  data-arr_report_time="{{ $row->arr_report_time }}" data-arr_release_time="{{ $row->arr_release_time }}" data-arr_report_type="{{ $row->arr_report_type }}" data-arr_release_type="{{ $row->arr_release_type }}" data-dep_report_type="{{ $row->dep_report_type }}" data-dep_release_type="{{ $row->dep_release_type }}">
        </div>

        <div class="col-sm-5 mt-2 ">
            <div class="row mb-1 justify-content-end display-n">
                <div class="col-2">
                    <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                </div>
                <div class=" col-8 p-0">
                    <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="{{ dateTimeFormate($times['startTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                </div>
            </div>

            <div class="row mb-1 justify-content-end">
                <div class="col-2">
                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="start_time_pln" name="start_time_pln[]" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
            <div class="row justify-content-end">
                <div class="col-2">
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
        <div class="col-sm-5 mt-2">
            <div class="row mb-1 justify-content-end display-n">
                <div class="col-2">
                    <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                </div>
                <div class=" col-8 p-0">
                    <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="{{ dateTimeFormate($times['endTime']) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                </div>
            </div>
            <div class="row mb-1 justify-content-end">
                <div class="col-2">
                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                </div>
                <div class=" col-8 p-0 d-flex">
                    <div class="no-padding" style="width: 100%">
                        <input type="text" id="release_time_pln" name="release_time_pln[]" value="" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
                <div class="col-2">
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

