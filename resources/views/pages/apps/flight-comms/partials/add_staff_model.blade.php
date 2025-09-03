<div class="tab-pane text-center">
    <div class="d-flex justify-content-between">
        @if($flights->isNotEmpty())
            <label class="px-1"><b>{{ $flights[0]->flight_info }} {{ $flights[0]->itinerary ?? '' }}</b></label>
            @if ($flights[0]->departure_service == 1)
                <label class="px-1">STD:<b>{{ dateTimeFormate($flights[0]->std, 'H:i') }}</b></label>
                <label class="px-1">ETD:<b>{{ dateTimeFormate($flights[0]->etd, 'H:i') }}</b></label>
                <label class="px-1">ATD:<b>{{ dateTimeFormate($flights[0]->atd, 'H:i') }}</b></label>
            @elseif($flights[0]->arrival_service == 1)
                <label class="px-1">STA:<b>{{ dateTimeFormate($flights[0]->sta, 'H:i') }}</b></label>
                <label class="px-1">ETA:<b>{{ dateTimeFormate($flights[0]->eta, 'H:i') }}</b></label>
                <label class="px-1">ATA:<b>{{ dateTimeFormate($flights[0]->ata, 'H:i') }}</b></label>
            @endif
            <label class="px-1">Airport:<b>{{ $airport_name }}</b></label>
        @endif

    </div>
    <hr>
    @if($flights->isNotEmpty())
      <form>
        <input type="hidden" class="airline_id" value="{{ $flights[0]->airline_id }}">
        <input type="hidden" class="flight_scheduled_arrival_time" value="{{ $flights[0]->sta }}">
        <input type="hidden" class="flight_scheduled_departure_time" value="{{ $flights[0]->std }}">
        <input type="hidden" class="flight_id" value="{{ $flight_id }}">

        <div class="row">
            @foreach ($flights as $key => $flight)
                @if ($flight->turnaround_service == 1)
                    @php
                        $turn_paired = app()
                            ->make('App\Services\FilghtSlaService')
                            ->getTurnPaired($flight->flight_info, $startDate, $endDate);
                        if ($turn_paired) {
                            $times = calculate_flight_turnaround_time(
                                $flight->std,
                                $turn_paired->sta,
                                $turn_paired->turn_report_type,
                                $turn_paired->turn_release_type,
                                $flight->turn_report_type,
                                $flight->turn_release_type,
                                $flight->turn_release_time,
                                $flight->turn_report_time,
                                $turn_paired->turn_report_time,
                                $turn_paired->turn_release_time,
                            );
                        }
                    @endphp
                @else
                    @php($times = calculate_flight_time($flights[0]->std, $flights[0]->sta, $flight->arr_report_type, $flight->arr_release_type, $flight->dep_report_type, $flight->dep_release_type, $flight->dep_release_time, $flight->dep_report_time, $flight->arr_report_time, $flight->arr_release_time, $flight->departure_service, $flight->arrival_service))
                @endif
                @php($rosterServiceEmps = getRosterServices($roster->id ?? 0, $flight_id, 0, $flight->service_id))

                <div class="col-sm-3 mt-2">
                    <div class="row justify-content-center">
                        <div class="col-12 fs-6">{{ dateTimeFormate($times['startTime'], 'H:i') }} -
                            {{ dateTimeFormate($times['endTime'], 'H:i') }}</div>
                    </div>
                    <div class="row justify-content-center mb-2">
                        <div class="col-12 text-start">

                            <div style="background: {{ $flight->color }}; border-width: 0 !important; padding: 0 !important;"
                                 class="text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                {{ $flight->abbr }}-{{ ($flight->dep_staff_req ?? 0) + ($flight->arr_staff_req ?? 0) + ($flight->turn_staff_req ?? 0) }}
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mb-1">
                        <div class="col-12 text-start">
                            <div class="input-group align-items-style">
                                    <?php
                                    $excludedEmployeeIds = [];
                                    $desplayEmployees = '';
                                    foreach ($rosterServiceEmps as $rosterServiceEmp) {
                                        $excludedEmployeeIds[] = $rosterServiceEmp->employee_id;
                                        $empname = $rosterServiceEmp->get_employee->name ?? '';

                                        $desplayEmployees = $desplayEmployees . '<span class="fs-8">' . $empname . '</span><br>';
                                    }
                                    $excludedEmployeeIds = array_unique($excludedEmployeeIds);
                                    $filteredEmployees = $employees->filter(function ($employee) use ($excludedEmployeeIds) {
                                        return !in_array($employee->id, $excludedEmployeeIds);
                                    });
                                    ?>
                                <select class="form-select fs-8 h-25px input rounded add_employee_id"
                                        name="add_employee_id[]"
                                        data-calc_time="{{ timeDiff($times['startTime'], $times['endTime']) }}"
                                        data-end_time="{{ dateTimeFormate($times['endTime']) }}"
                                        data-start_time="{{ dateTimeFormate($times['startTime']) }}"
                                        data-turnaround_service="{{ $flight->turnaround_service }}"
                                        data-arrival_service="{{ $flight->arrival_service }}"
                                        data-departure_service="{{ $flight->departure_service }}"
                                        data-service_id="{{ $flight->service_id }}" data-abbr="{{ $flight->abbr }}" data-color="{{ $flight->color }}"
                                        data-close-on-select="false" data-control="select2" data-close-on-select="true"
                                        data-placeholder="Select Employee" data-allow-clear="true" multiple>
                                    @foreach ($filteredEmployees as $employee)
                                        @if ($employee->staffAirlineServices()->where('service_id', $flight->airline_sla_service_id)->where('airline_id', $flights[0]->airline_id)->exists())
                                            <option value="{{ $employee->id }}"
                                                    data-department_id="{{ $employee->department_id ?? 0 }}">
                                                {{ $employee->airport->iata_code ?? ($employee->airport->icao_code ?? 'Unknown Airport') }} - {{ $employee->first_name ?? '' }} {{ $employee->last_name ?? '' }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-start">
                            {!! $desplayEmployees !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>



        <hr>
        @php($rosterServices = getRosterServices($roster->id ?? 0, $flight_id))
        @php($serviceCount = [])
        @foreach ($rosterServices as $rosterService)
                <?php
                $serviceKey = $rosterService->service->sla_service->abbr . '-' . $rosterService->service->service_id . '-' . $flights[0]->departure_service . '-' . $flights[0]->arrival_service . '-' . $flights[0]->turnaround_service;
                $serviceCount[$serviceKey] = ($serviceCount[$serviceKey] ?? 0) + 1;
                $isDuplicate = $serviceCount[$serviceKey] > 1;
                $displayClass = $isDuplicate ? 'display-n' : '';
                ?>
            <div class="row sla-info px-3 mt-1 dynamic-row">
                <div class="col-sm-4 mt-2">
                    <div class="row mb-2">
                        <div class="col-10 p-0">

                            <div style="background: {{ $rosterService->airline_sla_service->color ?? '' }}; border-width: 0 !important; padding: 0 !important;"
                                 class="text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">
                                {{ $rosterService->service->sla_service->abbr ?? '' }}
                            </div>
                        </div>
                    </div>
                    <div class="row mb-1">
                        <div class="col-10 p-0">
                            <div class="input-group align-items-style">
                                <input type="hidden" name="employee_id[]" value="{{ $rosterService->employee_id }}"
                                       data-department_id="{{ $rosterService->department_id ?? 0 }}"
                                       data-arrival_service="{{ $flights[0]->arrival_service }}"
                                       data-turnaround_service="{{ $flights[0]->turnaround_service }}"
                                       data-departure_service="{{ $flights[0]->departure_service }}"
                                       data-service_id="{{ $rosterService->service->service_id }}">
                                <label>{{ $rosterService->get_employee->first_name ?? '' }}
                                    {{ $rosterService->get_employee->last_name ?? '' }}</label>&nbsp;
                                <button class="rounded deleteBtn removeRow mb-1 h-20px fs-9">X</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-4 mt-2">
                    <div class="row mb-1 {{ $displayClass }}">
                        <div class="col-2 p-0">
                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                        </div>
                        <div class="col-9 p-0">
                            <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]"
                                   value="{{ dateTimeFormate($rosterService->sla_time_in) }}" autocomplete="off"
                                   class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-2 p-0">
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </div>
                        <div class="col-9 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="start_time_pln" name="start_time_pln[]"
                                       value="{{ dateTimeFormate($rosterService->time_in) }}" autocomplete="off"
                                       class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                               class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px copy_sla_start_time">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-2 p-0">
                            <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                        </div>
                        <div class="col-9 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="start_time_act" name="start_time_act[]"
                                       value="{{ dateTimeFormate($rosterService->actual_time_in) }}" autocomplete="off"
                                       class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                               class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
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
                    <div class="row mb-1 justify-content-end {{ $displayClass }}">
                        <div class="col-2 p-0">
                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                        </div>
                        <div class="col-9 p-0  d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="release_time_sla" readonly disabled
                                       name="release_time_sla[]"
                                       value="{{ dateTimeFormate($rosterService->sla_time_out) }}" autocomplete="off"
                                       class="input rounded h-25px border border-dark fs-8 border-opacity-50 " />
                            </div>
                            <a class="pt-1 greenBtn h-25px w-60px rounded-end"
                               style="align-content: center; font-size: 10px !important;">
                                {{ timeDiff($rosterService->sla_time_in, $rosterService->sla_time_out) }}
                            </a>
                        </div>
                    </div>
                    <div class="row my-2 justify-content-end">
                        <div class="col-2 p-0">
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </div>
                        <div class="col-9 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="release_time_pln" name="release_time_pln[]"
                                       value="{{ dateTimeFormate($rosterService->time_out) }}" autocomplete="off"
                                       class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                               class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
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
                        <div class="col-2 p-0">
                            <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                        </div>
                        <div class="col-9 p-0 d-flex">
                            <div class="no-padding" style="width: 100%">
                                <input type="text" id="release_time_act" name="release_time_act[]"
                                       value="{{ dateTimeFormate($rosterService->actual_time_out) }}" autocomplete="off"
                                       class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                            </div>
                            <a id=""
                               class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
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

        <div id="addNewService">
        </div>
        <hr>
        <button id="saveReportButton" type="button"
                class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn  float-end me-0">Save
            <i class="fa-save fa-solid"></i></button>
    </form>
    @else
        <div class="alert alert-warning">
            No flight data available.
        </div>
    @endif

</div>

<script>
    $(document).ready(function() {
        $(".modal .modal-content").draggable({
            handle: ".modal-header"
        });

        // Reset modal position when it is opened
        $('.modal').on('show.bs.modal', function() {
            $(this).find('.modal-content').css({
                top: '',
                left: ''
            });
        });


        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
                    var formattedDate = moment(ct).format("DD H:mm");
                    if (formattedDate !== "Invalid date") {
                        $(this).parent().find('.datetimepicker-view.active').focus().html(
                            formattedDate).blur();
                    }
                    $(this).parent().find('.datetimepicker-view.active').css({
                        'display': 'flex',
                        'align-items': 'center'
                    });
                    $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                }
            });
        }
        initDateTimePicker();

        // Function to process all dropdowns and append rows based on selected values
        function processDropdowns() {
            // Clear the container where rows will be appended
            $('#addNewService').empty();
            let uniqueServices = {};
            // Iterate over each dropdown with class .add_employee_id
            $('.add_employee_id').each(function() {
                var $dropdown = $(this);
                var abbr = $dropdown.data('abbr');
                var color = $dropdown.data('color');
                var service_id = $dropdown.data('service_id');
                var departure_service = $dropdown.data('departure_service');
                var arrival_service = $dropdown.data('arrival_service');
                var turnaround_service = $dropdown.data('turnaround_service');
                var start_time = $dropdown.data('start_time');
                var end_time = $dropdown.data('end_time');
                var calc_time = $dropdown.data('calc_time');

                var selectedOptions = $dropdown.find("option:selected");

                selectedOptions.each(function() {
                    var employee_id = $(this).val();
                    var employee_name = $(this).text();
                    var department_id = $(this).data('department_id');
                    let serviceKey =
                        `${abbr}-${service_id}-${departure_service}-${arrival_service}-${turnaround_service}`;

                    uniqueServices[serviceKey] = (uniqueServices[serviceKey] || 0) + 1;
                    let displayClass = uniqueServices[serviceKey] > 1 ? "display-n" : "";

                    let newRow = `<div class="row sla-info px-3 mt-1">
                                <div class="col-sm-4 mt-2">
                                    <div class="row mb-2">
                                        <div class="col-10 p-0">
                                            <div style =" background:` + color + `!important; border-width: 0 !important; padding: 0 !important;"; class="text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">` +
                        abbr + `</div>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-10 p-0">
                                            <div class="input-group align-items-style">
                                                <input type="hidden" name="employee_id[]" value="` + employee_id +
                        `"  data-department_id="` + department_id + `" data-arrival_service="` +
                        arrival_service + `" data-turnaround_service="` + turnaround_service +
                        `" data-departure_service="` + departure_service +
                        `" data-service_id="` + service_id + `">
                                                <label>` + employee_name +
                        `</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <div class="col-sm-4 mt-2">
                                <div class="row mb-1 ${displayClass}">
                                    <div class="col-2 p-0">
                                        <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                    </div>
                                    <div class="col-9 p-0">
                                        <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="` + start_time + `" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                                    </div>
                                </div>

                                <div class="row my-2">
                                    <div class="col-2 p-0">
                                        <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                    </div>
                                    <div class="col-9 p-0 d-flex">
                                        <div class="no-padding" style="width: 100%">
                                            <input type="text" id="start_time_pln" name="start_time_pln[]" value="` +
                        start_time +
                        `" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                        </div>
                                        <a id="" class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_start_time">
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
                                <div class="row">
                                    <div class="col-2 p-0">
                                            <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                    </div>
                                    <div class="col-9 p-0 d-flex">
                                        <div class="no-padding" style="width: 100%">
                                            <input type="text" id="start_time_act" name="start_time_act[]" value="" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
                                        </div>
                                        <a id="" class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_start_time">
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
                                <div class="row mb-1 justify-content-end ${displayClass}">
                                    <div class="col-2 p-0">
                                        <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                    </div>
                                    <div class="col-9 p-0  d-flex">
                                        <div class="no-padding" style="width: 100%">
                                            <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="` +
                        end_time + `" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end" style="align-content: center; font-size: 10px !important;">
                                           ` + calc_time +
                        `
                                        </a>
                                    </div>
                                </div>
                                <div class="row my-2 justify-content-end">
                                    <div class="col-2 p-0">
                                        <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                    </div>
                                    <div class="col-9 p-0 d-flex">
                                        <div class="no-padding" style="width: 100%">
                                            <input type="text" id="release_time_pln" name="release_time_pln[]" value="` +
                        end_time + `" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
                                        </div>
                                        <a id=""
                                            class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_sla_release_time">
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
                                    <div class="col-2 p-0">
                                        <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                    </div>
                                    <div class="col-9 p-0 d-flex">
                                        <div class="no-padding" style="width: 100%">
                                            <input type="text" id="release_time_act" name="release_time_act[]"  value="" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
                                        </div>
                                        <a id="" class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton copy_act_release_time">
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
                        </div>`;

                    // Append the new row to the main container
                    $('#addNewService').append(newRow);
                });
            });
            $('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });
            initDateTimePicker();
        }

        // Attach the function to the change event of each dropdown
        $('.add_employee_id').change(function() {
            processDropdowns();
        });

        jQuery('.add_employee_id').on('change', function() {
            const $select = $(this);
            const numSelected = $select.select2('data').length;
            if (numSelected > 0) {
                $select.next('span.select2').find('ul').html(function() {
                    return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                });
            }
        });

        $(document).on('click', '.removeRow', function() {
            $(this).closest('.dynamic-row').remove();
        });

        {{--$('#saveReportButton').on('click', function(event) {--}}
        {{--    event.preventDefault();--}}
        {{--    var services = $('input[name="employee_id[]"]').map(function() {--}}
        {{--        return {--}}
        {{--            service_id: $(this).data('service_id'),--}}
        {{--            departure_service: $(this).data('departure_service'),--}}
        {{--            arrival_service: $(this).data('arrival_service'),--}}
        {{--            turnaround_service: $(this).data('turnaround_service'),--}}
        {{--            employee_id: $(this).val(),--}}
        {{--            department_id: $(this).data('department_id')--}}
        {{--        };--}}
        {{--    }).get();--}}

        {{--    var serviceTimes = [];--}}
        {{--    var totalElements = $('input[name="start_time_sla[]"]').length;--}}
        {{--    for (var i = 0; i < totalElements; i++) {--}}
        {{--        var startTimeSla = $('input[name="start_time_sla[]"]').eq(i).val();--}}
        {{--        var startTimeAct = $('input[name="start_time_act[]"]').eq(i).val();--}}
        {{--        var startTimePln = $('input[name="start_time_pln[]"]').eq(i).val();--}}
        {{--        var releaseTimeSla = $('input[name="release_time_sla[]"]').eq(i).val();--}}
        {{--        var releaseTimePln = $('input[name="release_time_pln[]"]').eq(i).val();--}}
        {{--        var releaseTimeAct = $('input[name="release_time_act[]"]').eq(i).val();--}}

        {{--        serviceTimes.push({--}}
        {{--            startTimeSla: startTimeSla,--}}
        {{--            startTimeAct: startTimeAct,--}}
        {{--            startTimePln: startTimePln,--}}
        {{--            releaseTimeSla: releaseTimeSla,--}}
        {{--            releaseTimePln: releaseTimePln,--}}
        {{--            releaseTimeAct: releaseTimeAct,--}}
        {{--        });--}}
        {{--    }--}}
        {{--    $('#loader').show()--}}
        {{--    $.ajax({--}}
        {{--        url: '{{ route('flight_comm_staff_save') }}',--}}
        {{--        type: 'POST',--}}
        {{--        headers: {--}}
        {{--            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')--}}
        {{--        },--}}
        {{--        data: {--}}
        {{--            _token: '{{ csrf_token() }}',--}}
        {{--            airport_id: $('#airport').find(":selected").val(),--}}
        {{--            date: $('.dateFilter').val(),--}}
        {{--            airline_id: $('.airline_id').val(),--}}
        {{--            flight_id: $('.flight_id').val(),--}}
        {{--            flight_scheduled_arrival_time: $('.flight_scheduled_arrival_time').val(),--}}
        {{--            flight_scheduled_departure_time: $('.flight_scheduled_departure_time')--}}
        {{--                .val(),--}}
        {{--            services: services,--}}
        {{--            serviceTimes: serviceTimes,--}}
        {{--            sendChat: $('#sendChat').val(),--}}

        {{--        },--}}
        {{--        success: function(response) {--}}

        {{--            // Handle success--}}
        {{--            $('#loader').hide();--}}

        {{--            $("#addNewStaffModalMain").modal('hide');--}}
        {{--            var inputDate = $(".dateFilter").val();--}}
        {{--            var airlines = jQuery('#airline').val();--}}
        {{--            var airport = jQuery('#airport').val();--}}
        {{--            customMethod(inputDate, airlines, airport);--}}
        {{--            // toastr.success("Success", "Roster created successfully.", 'Success');--}}
        {{--            renderFlasher(--}}
        {{--                'success', // Type (success/error/warning/info)--}}
        {{--                'Staff Watch', // Title--}}
        {{--                'Roster created successfully.' // Message--}}
        {{--            );--}}
        {{--        },--}}
        {{--        error: function(xhr) {--}}
        {{--            $('#loader').hide();--}}
        {{--            // Handle error--}}
        {{--            if (xhr.status === 422) {--}}
        {{--                let errors = JSON.parse(xhr.responseText).errors;--}}
        {{--                let errorMessage = '';--}}
        {{--                for (let key in errors) {--}}
        {{--                    errorMessage += errors[key].join('<br>');--}}
        {{--                }--}}
        {{--                $('#reportResult').html('<div class="alert alert-danger">' +--}}
        {{--                    errorMessage + '</div>');--}}
        {{--            } else {--}}
        {{--                console.log(xhr.responseText);--}}
        {{--                alert('An error occurred. Please try again.');--}}
        {{--            }--}}
        {{--        }--}}
        {{--    });--}}
        {{--});--}}
    });
</script>
