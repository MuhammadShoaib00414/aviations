    <div class="row px-0">
    <div class="col-lg-4 col-sm-6 justify-content-center d-flex">
        <label class="px-1"><b>{{ $flight->flight_info }} {{ $flight->itinerary??'' }}</b></label>
    </div>

        @if(isset($rosterServiceClients[0]) &&  $rosterServiceClients[0]->dep_service==1)
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >STD:<b>{{dateTimeFormate($flight->std,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >ETD:<b>{{dateTimeFormate($flight->etd,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >ATD:<b>{{dateTimeFormate($flight->atd,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" ><b>DEP </b></label>
            </div>
        @elseif(isset($rosterServiceClients[0]) && $rosterServiceClients[0]->arr_service==1)
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >STA:<b>{{dateTimeFormate($flight->sta,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >ETA:<b>{{dateTimeFormate($flight->eta,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" >ATA:<b>{{dateTimeFormate($flight->ata,'H:i')}}</b></label>
            </div>
            <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
                <label class="px-1" ><b>ARR </b></label>
            </div>
        @endif

</div>
    <hr class="my-3">
    <div class="row">
        @if($rosterservices->isNotEmpty())
            @foreach($rosterservices  as $rosterService)
            @php
                $airline_sla = \App\Models\Admin\AirlineSlaService::where('id', $rosterService->service_id)->first();

                if($airline_sla){
                    if($airline_sla->turnaround_service == 1){
                        $total_staff_reqs =$airline_sla->turn_staff_req;
                    }elseif($airline_sla->departure_service == 1){
                        $total_staff_reqs =$airline_sla->dep_staff_req;
                    }elseif($airline_sla->arrival_service == 1){
                        $total_staff_reqs =$airline_sla->arr_staff_req;
                    }

                }

                $slaTime = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->first();


                $rosterServiceEmployees = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->get();


            @endphp


            <div class="col-sm-3">
                <div class="row text-center">
                    <div class="col-12 fs-6">{{ dateTimeFormate($slaTime->sla_time_in, 'H:i') }} - {{ dateTimeFormate($slaTime->sla_time_out, 'H:i') }}</div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-sm-12 col-12 d-flex">
                        <div
                            class="oceanBg text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center w-100">
                            {{$airline_sla->abbr}} - {{$total_staff_reqs}}

                        </div>
                    </div>
                    <div class="col-sm-12 ps-5">
                        @foreach ($rosterServiceEmployees as $rosterServiceEmp)
                            @php
                               $emp = \App\Models\HRM\Employee::where('id', $rosterServiceEmp->employee_id)->select('first_name','last_name')->first();

                            @endphp
                        <span class="fs-8">{{ $emp->first_name }} {{$emp->last_name}}</span>
                            <button onclick="staff_remove(this)"  class="rounded deleteBtn  h-25px fs-7"  data-id="{{ $rosterServiceEmp->id }}">X </button>
                          <br>
                        @endforeach

                    </div>
                </div>
            </div>
        @endforeach
        @endif
    </div>

    <hr class="my-3">
    <div class="col-lg-2">
        <select class="input rounded h-25px" id="staff_employees" name="staff_employees[]"
                multiple>

            @foreach($employees as $employee)
                <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
            @endforeach
        </select>
    </div>

    @if($rosterservices->isNotEmpty())
         @foreach($rosterservices  as $rosterService)
        @php

            $airline_sla = \App\Models\Admin\AirlineSlaService::where('id', $rosterService->service_id)->first();
            if($airline_sla){
                if($airline_sla->turnaround_service == 1){
                    $total_staff_reqs =$airline_sla->turn_staff_req;
                }elseif($airline_sla->departure_service == 1){
                    $total_staff_reqs =$airline_sla->dep_staff_req;
                }elseif($airline_sla->arrival_service == 1){
                    $total_staff_reqs =$airline_sla->arr_staff_req;
                }

            }

            $rosterServiceEmployees = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->get();


            $roster = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->first();

            // Get Data from Roster
             $ros = \App\Models\HRM\Roster::where('id', $roster->roster_id)->first();
             $roster_id = $ros->id;

            //
        @endphp

            <div class="row sla-info">
                <div class="col-sm-4 mt-2 col-12  d-flex align-items-center text-center ps-0">
                    <div class="oceanBg text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3" style="width: 70%">{{$airline_sla->abbr}} - {{$total_staff_reqs}}</div>
                    <input type="checkbox" name="service_id[]" style="margin-top:0px; margin-left:9px; transform: scale(1.7);"  data-roster_id="{{ $roster_id}}"  data-flight_id="{{ $roster->flight_id }}" data-airline_id="{{ $roster->airline_id }}" data-service_id="{{ $rosterService->service_id }}" >

                </div>
            </div>

                @foreach ($rosterServiceEmployees as $rosterServiceEmp)
                    <div class="row">

                        <div class="col-sm-4 ps-5">

                            @php
                                $emp = \App\Models\HRM\Employee::where('id', $rosterServiceEmp->employee_id)->select('first_name','last_name')->first();

                            @endphp
                            <span class="fs-8">{{ $emp->first_name }} {{$emp->last_name}}</span>
                            <button onclick="staff_remove(this)"  class="rounded deleteBtn  h-25px fs-7"  data-id="{{ $rosterServiceEmp->id }}">X </button>
                            <br>
                        </div>
                        <div class="col-sm-4 mt-2 ">
                            <div class="row mb-1 justify-content-end display-n">
                                {{--                        <div class="col-3">--}}
                                {{--                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>--}}
                                {{--                        </div>--}}
                                <div class=" col-8 p-0">
                                    <input type="hidden" id="start_time_sla" readonly disabled name="start_time_sla[]" value="{{ dateTimeFormate($rosterServiceEmp->sla_time_in) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"  />
                                </div>
                            </div>

                            <div class="row mb-1 justify-content-center">
                                <div class="col-3">
                                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                </div>
                                <div class=" col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%">
                                        <input type="text" id="start_time_pln" name="start_time_pln[]" value="{{ dateTimeFormate($rosterServiceEmp->sla_time_in) }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                                {{--                        <div class="col-3">--}}
                                {{--                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>--}}
                                {{--                        </div>--}}
                                <div class=" col-8 p-0">
                                    <input type="hidden" id="release_time_sla" readonly disabled name="release_time_sla[]" value="{{ dateTimeFormate($roster->sla_time_out) }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                                </div>
                            </div>
                            <div class="row mb-1 justify-content-end">
                                <div class="col-3">
                                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                </div>
                                <div class=" col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%">
                                        <input type="text" id="release_time_pln" name="release_time_pln[]" value="{{ dateTimeFormate($rosterServiceEmp->sla_time_out) }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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


         @endforeach
    @endif


<hr class="my-3">

    <button id="saveStaffButton"  onclick="staff_save()" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center saveChangesBtn  float-end me-0">Save <i class="fa-save fa-solid"></i>
    </button>



