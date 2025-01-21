<style>
   .dropDown #ms-list-4{
        width: 80%;
    }
</style>
<div class="row px-0">
    <div class="col-lg-4 col-sm-6 justify-content-center d-flex">
        <label class="px-1"><b>{{ $flight->flight_info }} {{ $flight->itinerary ?? '' }}</b></label>
    </div>

    @if (isset($rosterServiceClients[0]) && $rosterServiceClients[0]->dep_service == 1)
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">STD:<b>{{ dateTimeFormate($flight->std, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">ETD:<b>{{ dateTimeFormate($flight->etd, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">ATD:<b>{{ dateTimeFormate($flight->atd, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1"><b>DEP </b></label>
        </div>
    @elseif(isset($rosterServiceClients[0]) && $rosterServiceClients[0]->arr_service == 1)
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">STA:<b>{{ dateTimeFormate($flight->sta, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">ETA:<b>{{ dateTimeFormate($flight->eta, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1">ATA:<b>{{ dateTimeFormate($flight->ata, 'H:i') }}</b></label>
        </div>
        <div class="col-lg-2 col-sm-6 justify-content-center d-flex">
            <label class="px-1"><b>ARR </b></label>
        </div>
    @endif

</div>
<hr class="my-3">

{{--<div class="row">--}}
{{--    <div class="col-lg-4 mb-3 ps-lg-1 dropDown">--}}
{{--        <select class="input rounded h-25px w-75" id="staff_employees" name="staff_employees[]" multiple>--}}


{{--        </select>--}}
{{--    </div>--}}
{{--</div>--}}


@if ($rosterservices->isNotEmpty())
    @foreach ($rosterservices as $rosterService)
        @php

            $airline_sla = \App\Models\Admin\AirlineSlaService::where('id', $rosterService->service_id)->first();
            if ($airline_sla) {
                if ($airline_sla->turnaround_service == 1) {
                    $total_staff_reqs = $airline_sla->turn_staff_req;
                } elseif ($airline_sla->departure_service == 1) {
                    $total_staff_reqs = $airline_sla->dep_staff_req;
                } elseif ($airline_sla->arrival_service == 1) {
                    $total_staff_reqs = $airline_sla->arr_staff_req;
                }
            }

            $slaTime = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->first();
            $rosterServiceEmployees = \App\Models\HRM\RosterServiceClient::where(
                'roster_service_id',
                $rosterService->id,
            )->get();

            $roster = \App\Models\HRM\RosterServiceClient::where('roster_service_id', $rosterService->id)->first();

            // Get Data from Roster
            $ros = \App\Models\HRM\Roster::where('id', $roster->roster_id)->first();
            $roster_id = $ros->id;

            //

        @endphp

        <div class="row sla-info">
            <div class="row text-center">
                <div class="col-sm-4 fs-6">
                    <div class="w-75">
                        {{ dateTimeFormate($slaTime->sla_time_in, 'H:i') }}
                        - {{ dateTimeFormate($slaTime->sla_time_out, 'H:i') }}
                    </div>
                </div>
            </div>
            <div class="col-sm-4 col-12  d-flex align-items-center text-center ps-0">
                <div class="oceanBg text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center"
                    style="width: 70%">{{ $airline_sla->abbr }} - {{ $total_staff_reqs }}</div>
                <input type="checkbox" class="service-checkbox" name="service_id[]"
                    style="margin-top:0px; margin-left:9px; transform: scale(1.7);"
                    data-roster_id="{{ $roster_id }}" data-flight_id="{{ $roster->flight_id }}"
                    data-airline_id="{{ $roster->airline_id }}" data-service_id="{{ $rosterService->service_id }}"
                    data-sla-time-in="{{ dateTimeFormate($slaTime->sla_time_in) }}"
                    data-sla-time-out="{{ dateTimeFormate($slaTime->sla_time_out) }}" />

            </div>
        </div>


        <div class="row">
            @php
                $airlinesla = \App\Models\Admin\AirlineSlaService::where('id', $rosterService->service_id)
                 ->select('airline_sla_id')
                 ->first();

                $sla = \App\Models\Admin\Sla::find($airlinesla->airline_sla_id);

                $user_id = Illuminate\Support\Facades\DB::table('staff_airline_slas')
                        ->where('service_id', $sla->service_id)
                        ->where('airline_id', $sla->airline_id)
                        ->where('airport_id', $sla->airport_id)
                        ->pluck('staff_id');

                 $employes =\App\Models\HRM\Employee::whereIn('user_id', $user_id)
                            ->select('id', 'first_name', 'last_name')
                            ->get();

            @endphp
            <div class="col-lg-4 mb-3 ps-lg-1 dropDown">
                <select class="input rounded h-25px w-75 staff_employees staff_{{ $rosterService->service_id }}" id="staff_employees" name="staff_employees[]" multiple>
                        @foreach($employes as $employee)
                            <option value="{{ $employee->id }}">{{ $employee->first_name }} {{ $employee->last_name }}</option>
                        @endforeach

                </select>
            </div>
        </div>



        @foreach ($rosterServiceEmployees as $rosterServiceEmp)
            <div class="row">

                <div class="col-sm-4">

                    @php
                        $emp = \App\Models\HRM\Employee::where('id', $rosterServiceEmp->employee_id)
                            ->select('first_name', 'last_name')
                            ->first();

                    @endphp
                    <div class="d-flex mt-2">
                        <div style="width: 70.8%"><strong>{{ $emp->first_name }} {{ $emp->last_name }}</strong></div>
                        <button onclick="staff_remove(this)" class="rounded deleteBtn  h-20px fs-7"
                            data-id="{{ $rosterServiceEmp->id }}">X
                        </button>
                    </div>
                </div>
                <div class="col-sm-4 mt-2 ">

                    <div class="row justify-content-end display-n">
                        {{--                        <div class="col-3"> --}}
                        {{--                            <span class="label label-warning-slaStaff default-label-staff">SLA</span> --}}
                        {{--                        </div> --}}
                        <div class=" col-8 p-0">
                            <input type="hidden" id="start_time_sla" readonly disabled name="start_time_sla[]"
                                data-emp-id="{{ $rosterServiceEmp->employee_id }}"
                                value="{{ dateTimeFormate($rosterServiceEmp->sla_time_in) }}" autocomplete="off"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                        </div>
                    </div>

                    <div class="row mb-1 justify-content-center">
                        <div class="col-3">
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </div>
                        <div class=" col-8 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="start_time_pln" name="start_time_pln[]"
                                    value="{{ dateTimeFormate($rosterServiceEmp->sla_time_in) }}" autocomplete="off"
                                    class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                                class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px copy_sla_start_time">
                                    <path stroke-linecap="round" stroke-linejoin="round"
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
                                <input type="text" id="start_time_act" name="start_time_act[]" autocomplete="off"
                                    value="{{ dateTimeFormate($rosterServiceEmp->actual_time_in) }}"
                                    class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                                class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-20px copy_act_start_time">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 mt-2">
                    <div class="row justify-content-end display-n">
                        {{--                        <div class="col-3"> --}}
                        {{--                            <span class="label label-warning-slaStaff default-label-staff">SLA</span> --}}
                        {{--                        </div> --}}
                        <div class=" col-8 p-0">
                            <input type="hidden" id="release_time_sla" readonly disabled name="release_time_sla[]"
                                value="{{ dateTimeFormate($rosterServiceEmp->sla_time_out) }}" autocomplete="off"
                                class="input rounded h-25px border border-dark fs-8 border-opacity-50 " />
                        </div>
                    </div>
                    <div class="row mb-1 justify-content-end">
                        <div class="col-3">
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </div>
                        <div class=" col-8 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="release_time_pln" name="release_time_pln[]"
                                    value="{{ dateTimeFormate($rosterServiceEmp->sla_time_out) }}" autocomplete="off"
                                    class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                                class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-20px copy_sla_release_time">
                                    <path stroke-linecap="round" stroke-linejoin="round"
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
                                <input type="text" id="release_time_act" name="release_time_act[]"
                                    autocomplete="off"
                                    value="{{ dateTimeFormate($rosterServiceEmp->actual_time_out) }}"
                                    class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                                class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 h-20px copy_act_release_time">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="col-12 mt-3" id="service-employee-container-{{ $rosterService->service_id }}"></div>
    @endforeach
@endif


<hr class="my-3">

<button id="saveStaffButton" onclick="staff_save()"
    class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center saveChangesBtn  float-end me-0">
    Save <i class="fa-save fa-solid"></i>
</button>

<script>
    $(document).ready(function() {


        // $('.staff_employees').on('change', function () {
        //
        //
        //     const selectedEmployees = $(this).find('option:selected'); // Get selected employees
        //     const slaTimeIn = $('.service-checkbox:checked').data('sla-time-in'); // SLA Time In
        //     const slaTimeOut = $('.service-checkbox:checked').data('sla-time-out'); // SLA Time Out
        //     var serviceId = $('.service-checkbox:checked').data('service_id'); // Get service ID
        //
        //     alert(serviceId);
        //     const container = $(`#service-employee-container-${serviceId}`); // Container for appending employees
        //
        //     // Clear container to avoid duplicate entries
        //     container.empty();
        //
        //     // Iterate through selected employees and append them
        //     selectedEmployees.each(function () {
        //         const employeeId = $(this).val();
        //         const employeeName = $(this).text();
        //
        //         // Create the HTML block for the employee
        //         const employeeRow = `
        //         <div class="row" data-employee-id="${employeeId}">
        //             <div class="col-sm-4">
        //                 <strong>${employeeName}</strong>
        //             </div>
        //             <div class="col-sm-4">
        //                 <label>SLA Time In:</label>
        //                 <span>${slaTimeIn}</span>
        //             </div>
        //             <div class="col-sm-4">
        //                 <label>SLA Time Out:</label>
        //                 <span>${slaTimeOut}</span>
        //             </div>
        //         </div>
        //     `;
        //
        //         // Append the row to the container
        //         container.append(employeeRow);
        //     });
        // });


        $('.service-checkbox').on('change', function () {
            // Get the latest checked service_id and SLA times
            var serviceId = $(this).data('service_id');
            const slaTimeIn = $(this).data('sla-time-in'); // SLA Time In
            const slaTimeOut = $(this).data('sla-time-out'); // SLA Time Out

            // Reset and update the latest selected service ID
            $('.staff_employees').data('selected-service-id', serviceId);
            $('.staff_employees').data('sla-time-in', slaTimeIn);
            $('.staff_employees').data('sla-time-out', slaTimeOut);

            // alert('Latest selected service ID: ' + serviceId); // Alert for testing
        });

        $('.staff_employees').on('change', function () {
            // Get the service_id from the latest checked checkbox
            const selectedServiceId = $('.staff_employees').data('selected-service-id');
            const slaTimeIn = $('.staff_employees').data('sla-time-in'); // SLA Time In
            const slaTimeOut = $('.staff_employees').data('sla-time-out'); // SLA Time Out

            // If no service is selected, alert the user and exit
            if (!selectedServiceId) {
                alert('Please select a service first.');
                return;
            }

            // Get the selected employees
            const selectedEmployees = $(this).find('option:selected');
            const container = $(`#service-employee-container-${selectedServiceId}`); // Get the container for the selected service

            // Clear the container before appending new data
            container.empty();

            // Iterate through selected employees and append them
            selectedEmployees.each(function () {
                const employeeId = $(this).val();
                const employeeName = $(this).text();

                // Create the HTML block for the employee
                const employeeRow = `
                    <div class="row">
                        <div class="col-sm-4 ps-5">
                            <div class="row mt-2" data-employee-id="${employeeId}">
                                <strong>${employeeName}</strong>
                            </div>
                        </div>

                        <div class="col-sm-4 mt-2">
                            <!-- SLA Time In Section -->
                            <div class="row mb-1 justify-content-end display-n">
                                <div class="col-8 p-0">
                                    <input type="hidden" id="start_time_sla" readonly disabled name="start_time_sla[]"
                                           value="${slaTimeIn}" autocomplete="off" data-emp-id="${employeeId}"
                                           class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                                </div>
                            </div>
                            <div class="row mb-1 justify-content-center">
                                <div class="col-3">
                                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                </div>
                                <div class="col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%;">
                                        <input type="text" id="start_time_pln" name="start_time_pln[]"
                                               value="${slaTimeIn}" autocomplete="off"
                                               class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                    </div>
                                    <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor" class="w-6 h-6 h-20px copy_sla_start_time">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-3">
                                    <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                </div>
                                <div class="col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%;">
                                        <input type="text" id="start_time_act" name="start_time_act[]"
                                               autocomplete="off"
                                               class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                    </div>
                                    <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor" class="w-6 h-6 h-20px copy_act_start_time">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-4 mt-2">
                            <!-- SLA Time Out Section -->
                            <div class="row mb-1 justify-content-end display-n">
                                <div class="col-8 p-0">
                                    <input type="hidden" id="release_time_sla" readonly disabled name="release_time_sla[]"
                                           value="${slaTimeOut}" autocomplete="off"
                                           class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                                </div>
                            </div>
                            <div class="row mb-1 justify-content-end">
                                <div class="col-3">
                                    <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                </div>
                                <div class="col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%;">
                                        <input type="text" id="release_time_pln" name="release_time_pln[]"
                                               value="${slaTimeOut}" autocomplete="off"
                                               class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                    </div>
                                    <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor" class="w-6 h-6 h-20px copy_sla_release_time">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            <div class="row justify-content-end">
                                <div class="col-3">
                                    <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                </div>
                                <div class="col-8 p-0 d-flex">
                                    <div class="no-padding" style="width: 100%;">
                                        <input type="text" id="release_time_act" name="release_time_act[]"
                                               autocomplete="off"
                                               class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                    </div>
                                    <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor" class="w-6 h-6 h-20px copy_act_release_time">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;

                // Append the row to the container
                container.append(employeeRow);
            });
        });











        // $('.service-checkbox').on('change', function () {
        //     const isChecked = $(this).is(':checked');
        //     const serviceId = $(this).data('service_id'); // Get service ID
        //     const container = $(`#service-employee-container-${serviceId}`); // Container for appending employees
        //     const staffDropdown = $('#staff_employees'); // Employee dropdown
        //
        //     if (isChecked) {
        //         // Clear the dropdown and container
        //         staffDropdown.empty();
        //         container.empty();
        //
        //         // Fetch employees based on service ID via AJAX
        //         $.ajax({
        //             url: `/getEmployeesByService/${serviceId}`, // API endpoint
        //             method: 'GET',
        //             success: function (response) {
        //                 if (response && response.employees) {
        //                     // Populate dropdown with employees
        //                     staffDropdown.empty();
        //                     response.employees.forEach(employee => {
        //                         staffDropdown.append(
        //                             `<option value="${employee.id}">${employee.first_name} ${employee.last_name}</option>`
        //                         );
        //                     });
        //
        //                     staffDropdown.multiselect({
        //                         columns: 1,
        //                         texts: {
        //                             placeholder: 'Select',
        //                             search: 'Search'
        //                         },
        //                         width: '100%',
        //                         search: true, // Enable search
        //                         selectAll: true // Enable "Select All" option
        //                     });
        //
        //                     staffDropdown.multiselect('rebuild');
        //                 } else {
        //                     staffDropdown.append(
        //                         '<option value="">No employees available</option>'
        //                     );
        //                 }
        //             },
        //             error: function () {
        //                 alert('Failed to load employees for the selected SLA.');
        //             },
        //         });
        //     } else {
        //
        //         // Clear dropdown and container if unchecked
        //         staffDropdown.empty(); // Clear the dropdown
        //         staffDropdown.multiselect('destroy').multiselect({ // Reinitialize empty multi-select
        //             nonSelectedText: 'Select Staff',
        //             buttonWidth: '100%',
        //         });
        //         container.empty(); // Clear the container
        //     }
        // });






        // $('.service-checkbox').on('change', function() {
        //     const isChecked = $(this).is(':checked');
        //     const serviceId = $(this).data('service_id'); // Get service ID
        //     const slaTimeIn = $(this).data('sla-time-in'); // SLA Time In
        //     const slaTimeOut = $(this).data('sla-time-out'); // SLA Time Out
        //     const employeeSelect = $('#staff_employees'); // Employee dropdown
        //     const container = $(
        //         `#service-employee-container-${serviceId}`); // Service-specific container
        //
        //     if (isChecked) {
        //         // Clear the container to avoid duplicates
        //         container.empty();
        //
        //         // Iterate over selected employees
        //         employeeSelect.find('option:selected').each(function() {
        //             const employeeName = $(this).text(); // Get employee name
        //             const employeeId = $(this).val(); // Get employee ID
        //
        //             // Create a row for the selected employee
        //             const employeeRow = `
        //             <div class="row">
        //                 <div class="col-sm-4 ps-5">
        //                     <div class="row mt-2" data-employee-id="${employeeId}">
        //                         <strong>${employeeName}</strong>
        //                     </div>
        //                 </div>
        //
        //                 <div class="col-sm-4 mt-2">
        //                     <!-- SLA Time In Section -->
        //                     <div class="row mb-1 justify-content-end display-n">
        //                         <div class="col-8 p-0">
        //                             <input type="hidden" id="start_time_sla" readonly disabled name="start_time_sla[]"
        //                                    value="${slaTimeIn}" autocomplete="off" data-emp-id="${employeeId}"
        //                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
        //                         </div>
        //                     </div>
        //                     <div class="row mb-1 justify-content-center">
        //                         <div class="col-3">
        //                             <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
        //                         </div>
        //                         <div class="col-8 p-0 d-flex">
        //                             <div class="no-padding" style="width: 100%;">
        //                                 <input type="text" id="start_time_pln" name="start_time_pln[]"
        //                                        value="${slaTimeIn}" autocomplete="off"
        //                                        class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
        //                             </div>
        //                             <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
        //                                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        //                                      stroke="currentColor" class="w-6 h-6 h-20px copy_sla_start_time">
        //                                     <path stroke-linecap="round" stroke-linejoin="round"
        //                                           d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        //                                 </svg>
        //                             </a>
        //                         </div>
        //                     </div>
        //                     <div class="row justify-content-center">
        //                         <div class="col-3">
        //                             <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
        //                         </div>
        //                         <div class="col-8 p-0 d-flex">
        //                             <div class="no-padding" style="width: 100%;">
        //                                 <input type="text" id="start_time_act" name="start_time_act[]"
        //                                        autocomplete="off"
        //                                        class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
        //                             </div>
        //                             <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
        //                                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        //                                      stroke="currentColor" class="w-6 h-6 h-20px copy_act_start_time">
        //                                     <path stroke-linecap="round" stroke-linejoin="round"
        //                                           d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        //                                 </svg>
        //                             </a>
        //                         </div>
        //                     </div>
        //                 </div>
        //
        //                 <div class="col-sm-4 mt-2">
        //                     <!-- SLA Time Out Section -->
        //                     <div class="row mb-1 justify-content-end display-n">
        //                         <div class="col-8 p-0">
        //                             <input type="hidden" id="release_time_sla" readonly disabled name="release_time_sla[]"
        //                                    value="${slaTimeOut}" autocomplete="off"
        //                                    class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
        //                         </div>
        //                     </div>
        //                     <div class="row mb-1 justify-content-end">
        //                         <div class="col-3">
        //                             <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
        //                         </div>
        //                         <div class="col-8 p-0 d-flex">
        //                             <div class="no-padding" style="width: 100%;">
        //                                 <input type="text" id="release_time_pln" name="release_time_pln[]"
        //                                        value="${slaTimeOut}" autocomplete="off"
        //                                        class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
        //                             </div>
        //                             <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
        //                                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        //                                      stroke="currentColor" class="w-6 h-6 h-20px copy_sla_release_time">
        //                                     <path stroke-linecap="round" stroke-linejoin="round"
        //                                           d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        //                                 </svg>
        //                             </a>
        //                         </div>
        //                     </div>
        //                     <div class="row justify-content-end">
        //                         <div class="col-3">
        //                             <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
        //                         </div>
        //                         <div class="col-8 p-0 d-flex">
        //                             <div class="no-padding" style="width: 100%;">
        //                                 <input type="text" id="release_time_act" name="release_time_act[]"
        //                                        autocomplete="off"
        //                                        class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
        //                             </div>
        //                             <a class="pt-1 greenBtn h-25px w-30px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
        //                                 <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        //                                      stroke="currentColor" class="w-6 h-6 h-20px copy_act_release_time">
        //                                     <path stroke-linecap="round" stroke-linejoin="round"
        //                                           d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        //                                 </svg>
        //                             </a>
        //                         </div>
        //                     </div>
        //                 </div>
        //             </div>
        //             `;
        //
        //
        //             // Append employee row to the service-specific container
        //             container.append(employeeRow);
        //         });
        //     } else {
        //         // If unchecked, clear all employees under this service
        //         container.empty();
        //     }
        //
        //     initDateTimePicker();
        //
        // });

        // function initDateTimePicker() {
        //     $(".datetimepicker-input").datetimepicker({
        //         format: 'Y-m-d H:i',
        //         step: 5,
        //         closeOnDateSelect: true,
        //         onChangeDateTime: function(ct, $i) {
        //             var formattedDate = moment(ct).format("DD H:mm");
        //             if (formattedDate !== "Invalid date") {
        //                 $(this).parent().find('.datetimepicker-view.active').focus().html(
        //                     formattedDate).blur();
        //             }
        //             $(this).parent().find('.datetimepicker-view.active').css({
        //                 'display': 'flex',
        //                 'align-items': 'center'
        //             });
        //             $(this).parent().find('.datetimepicker-view.active').removeClass('active');
        //             $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
        //         }
        //     });
        // }




    });
</script>
