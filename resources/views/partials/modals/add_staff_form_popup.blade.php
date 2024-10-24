<div class="tab-pane text-center">
    <label class="px-1">Flight:<b>{{ $flights[0]->flight_info }}</b></label>
    @if($flights[0]->arr_staff_req??0 > 0)
        <label class="px-1" >STA:<b> {{ \Carbon\Carbon::parse($flights[0]->scheduled_arrival_time)->format('d H:i') }}</b></label>
        <label class="px-1" ><b> Arrival</b></label>
    @else
        <label class="px-1" >STD:<b>{{ \Carbon\Carbon::parse($flights[0]->scheduled_departure_time)->format('d H:i') }}</b></label>
        <label class="px-1" ><b>Departure </b></label>
    @endif
    <label class="px-1">Airport:<b>{{ $airport_name }}</b></label>
    <hr>
    <form>
        <input type="hidden" class="airline_id" value="{{$flights[0]->airline_id}}">
        <input type="hidden" class="flight_scheduled_arrival_time" value="{{$flights[0]->scheduled_arrival_time}}">
        <input type="hidden" class="flight_scheduled_departure_time" value="{{$flights[0]->scheduled_departure_time}}">
        <input type="hidden" class="flight_id" value="{{$flight_id}}">

        <div class="row px-3">
            <div class="col-sm-4 mt-2">
            </div>
            <div class="col-sm-4 mt-2 text-start">
                <b class="staffTime h-6px">Start Time</b>
            </div>
            <div class="col-sm-4 mt-2 text-start">
                <b class="staffTime h-6px ps-5">Release Time</b>
            </div>
        </div>
        @foreach ($flights as $flight)
        @php($times=calculate_flight_time($flights[0]->scheduled_departure_time, $flights[0]->scheduled_arrival_time, $flight->arr_report_type, $flight->arr_release_type, $flight->dep_report_type, $flight->dep_release_type, $flight->dep_release_time, $flight->dep_report_time, $flight->arr_report_time, $flight->arr_release_time, $flight->departure_service, $flight->arrival_service))
        @php($rosterServices=getRosterServices($roster->id??0,$flight_id,$flight->service_id))
        @php($total_staff_reqs=$flight->dep_staff_req??0 + $flight->arr_staff_req??0 )

        @for($i = 0; $i < $total_staff_reqs; $i++)
            @php($emp_id=0)
            @php($emp_id='')
            @php($time_in='')
            @php($time_out='')
            @php($actual_time_in='')
            @php($actual_time_out='')
            @if (isset($rosterServices[$i])) 
            @php($emp_id=$rosterServices[$i]->roster_employees->employee_id)
            @php($time_in=$rosterServices[$i]->roster_employees->time_in)
            @php($time_out=$rosterServices[$i]->roster_employees->time_out)
            @php($actual_time_in=$rosterServices[$i]->roster_employees->actual_time_in)
            @php($actual_time_out=$rosterServices[$i]->roster_employees->actual_time_out)
            @endif

        <div class="row sla-info px-3 mt-1">
            <div class="col-sm-4 mt-2">
                <div class="row mb-2">
                    <div class="col-10 p-0">
                        <div class="label-warning-PlnStaff text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">{{ $flight->abbr }} </div>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col-10 p-0">
                        <div class="input-group align-items-style">
                            <select class="form-select fs-8 h-25px input rounded employee_id" data-close-on-select="false" data-dep_release_time="{{ $flight->dep_release_time}}" data-dep_report_time="{{ $flight->dep_report_time}}" data-departure_service="{{$flight->departure_service}}" data-arrival_service="{{ $flight->arrival_service }}" data-service_id="{{ $flight->service_id }}" data-arr_report_time="{{ $flight->arr_report_time }}" data-arr_release_time="{{ $flight->arr_release_time }}" data-arr_report_type="{{ $flight->arr_report_type }}" data-arr_release_type="{{ $flight->arr_release_type }}" data-dep_report_type="{{ $flight->dep_report_type }}" data-dep_release_type="{{ $flight->dep_release_type }}" name="employee_id[]" data-control="select2" data-close-on-select="true" data-placeholder="Select Employee" data-allow-clear="true" multiple>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @if($employee->id==$emp_id) selected @endif>{{ $employee->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 mt-2">
                <div class="row mb-1">
                    <div class="col-2 p-0">
                        <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                    </div>
                    <div class="col-9 p-0">
                        <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="{{ \Carbon\Carbon::create($times['startTime'])->format('Y-m-d H:i') }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                    </div>
                </div>

                <div class="row my-2">
                    <div class="col-2 p-0">
                        <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                    </div>
                    <div class="col-9 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="start_time_pln" name="start_time_pln[]" value="{{ $time_in??'' }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                            <input type="text" id="start_time_act" name="start_time_act[]" value="{{ $actual_time_in??'' }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                <div class="row mb-1 justify-content-end">
                    <div class="col-2 p-0">
                        <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                    </div>
                    <div class="col-9 p-0">
                        <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="{{ \Carbon\Carbon::create($times['endTime'])->format('Y-m-d H:i') }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                    </div>
                </div>
                <div class="row my-2 justify-content-end">
                    <div class="col-2 p-0">
                        <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                    </div>
                    <div class="col-9 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="release_time_pln" name="release_time_pln[]" value="{{ $time_out??'' }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
                            <input type="text" id="release_time_act" name="release_time_act[]"  value="{{ $actual_time_out??'' }}" autocomplete="off" class="input rounded-start h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
        </div>
        @endfor
        @endforeach
    <hr>
    <button id="saveReportButton" type="submit" class="float-end submitButton manualCreatedMainSubmitBtn">Submit</button>
    </form>

</div>

    <script>

        $(document).ready(function () {
            $(".modal .modal-content").draggable({
                handle: ".modal-header"
            });

            // Reset modal position when it is opened
            $('.modal').on('show.bs.modal', function () {
                $(this).find('.modal-content').css({
                    top: '',
                    left: ''
                });
            });
            jQuery('.employee_id').on('change', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            $('select[name="employee_id[]"]').trigger('change');

            $('#saveReportButton').on('click', function (event) {
                event.preventDefault();
                var services = $('select[name="employee_id[]"]').map(function() {
                    var employeeId = $(this).val()
                    if (!employeeId || employeeId.length === 0) {
                        employeeId = '';
                    }
                    return {
                        service_id       : $(this).data('service_id'),
                        departure_service: $(this).data('departure_service'),
                        arrival_service  : $(this).data('arrival_service'),
                        dep_release_time : $(this).data('dep_release_time'),
                        dep_report_time  : $(this).data('dep_report_time'),
                        arr_report_time  : $(this).data('arr_report_time'),
                        arr_release_time : $(this).data('arr_release_time'),
                        arr_report_type  : $(this).data('arr_report_type'),
                        arr_release_type : $(this).data('arr_release_type'),
                        dep_report_type  : $(this).data('dep_report_type'),
                        dep_release_type : $(this).data('dep_release_type'),
                        employee_id      : employeeId
                    };
                }).get();

                var serviceTimes = [];
                var totalElements = $('input[name="start_time_sla[]"]').length;
                for (var i = 0; i < totalElements; i++) {
                    var startTimeSla   = $('input[name="start_time_sla[]"]').eq(i).val();
                    var startTimeAct   = $('input[name="start_time_act[]"]').eq(i).val();
                    var startTimePln   = $('input[name="start_time_pln[]"]').eq(i).val();
                    var releaseTimeSla = $('input[name="release_time_sla[]"]').eq(i).val();
                    var releaseTimePln = $('input[name="release_time_pln[]"]').eq(i).val();
                    var releaseTimeAct = $('input[name="release_time_act[]"]').eq(i).val();

                    serviceTimes.push({
                        startTimeSla   : startTimeSla,
                        startTimeAct   : startTimeAct,
                        startTimePln   : startTimePln,
                        releaseTimeSla : releaseTimeSla,
                        releaseTimePln : releaseTimePln,
                        releaseTimeAct : releaseTimeAct,
                    });
                }
                $('#loader').show()
                    $.ajax({
                        url: '{{ route('admin.assignEmployee') }}',
                        type: 'POST',
                        data: {
                            _token                          : '{{ csrf_token() }}',
                            airport_id                      : $('#airport').find(":selected").val(),
                            date                            : $('.dateFilter').val(),
                            airline_id                      : $('.airline_id').val(),
                            flight_id                       : $('.flight_id').val(),
                            flight_scheduled_arrival_time   : $('.flight_scheduled_arrival_time').val(),
                            flight_scheduled_departure_time : $('.flight_scheduled_departure_time').val(),
                            services                        : services,
                            serviceTimes                    : serviceTimes,
                        },
                        success: function (response) {

                            // Handle success
                            $('#loader').hide();

                            $("#addNewStaffModalMain").modal('hide');
                                var inputDate = $(".dateFilter").val();
                                var airlines    = jQuery('#airline').val();
                                var airport     = jQuery('#airport').val();
                                customMethod(inputDate, airlines, airport);
                                toastr.success("Success", "Roster created successfully.", 'Success');
                        },
                        error: function (xhr) {
                            // Handle error
                            if (xhr.status === 422) {
                                let errors = JSON.parse(xhr.responseText).errors;
                                let errorMessage = '';
                                for (let key in errors) {
                                    errorMessage += errors[key].join('<br>');
                                }
                                $('#reportResult').html('<div class="alert alert-danger">' +
                                    errorMessage + '</div>');
                            } else {
                                console.log(xhr.responseText);
                                alert('An error occurred. Please try again.');
                            }
                        }
                    });
            });
        });
    </script>
