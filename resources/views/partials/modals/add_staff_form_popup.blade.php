<style>
.select2-container--bootstrap5 .select2-selection--multiple .select2-selection__rendered{
    height: -webkit-fill-available;
    overflow: auto;
}
</style>
<div class="tab-pane text-center">    
    <label class="px-1">Flight:<b>{{ $flights[0]->flight_info }}</b></label>
    <label class="px-1" >STA:<b>{{ $flights[0]->scheduled_arrival_time }}</b></label>
    <label class="px-1" >STD:<b>{{ $flights[0]->scheduled_departure_time }}</b></label>
    <label class="px-1" >Service Type:<b>@if($flights[0]->arr_staff_req??0 > 0) Arrival @else Departure @endif</b></label>
    <label class="px-1">Airport:<b>{{ $airport_name }}</b></label>
    <hr>
    <form>
    <div class="row">
        <input type="hidden" class="airline_id" value="{{$flights[0]->airline_id}}">
        <input type="hidden" class="flight_scheduled_arrival_time" value="{{$flights[0]->scheduled_arrival_time}}">
        <input type="hidden" class="flight_scheduled_departure_time" value="{{$flights[0]->scheduled_departure_time}}">
        <input type="hidden" class="flight_id" value="{{$flight_id}}">
        

        @foreach ($flights as $flight)
        @php($times=calculate_flight_time($flights[0]->scheduled_departure_time, $flights[0]->scheduled_arrival_time, $flight->arr_report_type, $flight->arr_release_type, $flight->dep_report_type, $flight->dep_release_type, $flight->dep_release_time, $flight->dep_report_time, $flight->arr_report_time, $flight->arr_release_time))

        <div class="row sla-info">
            <div class="col-sm-4 mt-2">
                <div class="row mb-1">
                    <div class="col-2 p-0" style="width: 100%">
                        <div class="label-warning-PlnStaff text-white rounded h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">{{ $flight->abbr }} - {{($flight->arr_staff_req ??'')}} {{($flight->dep_staff_req ??'')}} </div>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col-12 p-0">
                        <div class="input-group align-items-style"> 
                            <select class="form-select fs-8 h-25px input rounded employee_id" data-dep_release_time="{{ $flight->dep_release_time}}" data-dep_report_time="{{ $flight->dep_report_time}}" data-departure_service="{{$flight->departure_service}}" data-arrival_service="{{ $flight->arrival_service }}" data-service_id="{{ $flight->service_id }}" data-arr_report_time="{{ $flight->arr_report_time }}" data-arr_release_time="{{ $flight->arr_release_time }}" data-arr_report_type="{{ $flight->arr_report_type }}" data-arr_release_type="{{ $flight->arr_release_type }}" data-dep_report_type="{{ $flight->dep_report_type }}" data-dep_release_type="{{ $flight->dep_release_type }}" name="employee_id[]" data-control="select2" data-close-on-select="true" data-placeholder="Select Employee" data-allow-clear="true" multiple>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-4 mt-2">

                <div class="row mb-1">
                    <div class="col-4 p-0">
                        <b class="no-padding staffTime h-6px">Start Time
                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                        </b>
                    </div>
                    <div class="col-8 p-0">
                        <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="{{ $times['startTime'] }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                    </div>
                </div>

                <div class="row mb-1">
                    <div class="col-4 p-0">
                        <b class="no-padding staffTime  h-6px">Start Time
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </b>
                    </div>
                    <div class="col-8 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="start_time_pln" name="start_time_pln[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                    <div class="col-4 p-0">
                        <b class="no-padding staffTime">Start Time
                            <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                        </b>
                    </div>
                    <div class="col-8 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="start_time_act" name="start_time_act[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                <div class="row mb-1">
                    <div class="col-5 p-0">
                        <b class="no-padding staffTime h-6px">Release Time
                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                        </b>
                    </div>
                    <div class="col-7 p-0">
                        <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="{{ $times['endTime'] }}" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col-5 p-0">
                        <b class="no-padding staffTime h-6px">Release Time
                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                        </b>
                    </div>
                    <div class="col-7 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="release_time_pln" name="release_time_pln[]" value="" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
                <div class="row">
                    <div class="col-5 p-0">
                        <b class="no-padding staffTime">Release Time
                            <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                        </b>
                    </div>
                    <div class="col-7 p-0 d-flex">
                        <div class="no-padding" style="width: 100%">
                            <input type="text" id="release_time_act" name="release_time_act[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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

        @endforeach
    </div>
    <hr>
    <button id="saveReportButton" type="submit" class="float-end submitButton manualCreatedMainSubmitBtn">Submit</button>
    </form>

</div>


<script>
        

        $(document).ready(function () {
            $('#saveReportButton').on('click', function (event) {
                event.preventDefault();
                var services = $('select[name="employee_id[]"]').map(function() {
                    var employeeId = $(this).val()
                    if (!employeeId || employeeId.length === 0) {
                        employeeId = '';
                    }
                    return {
                        service_id: $(this).data('service_id'),
                        departure_service: $(this).data('departure_service'),
                        arrival_service: $(this).data('arrival_service'),
                        dep_release_time: $(this).data('dep_release_time'),
                        dep_report_time: $(this).data('dep_report_time'),
                        arr_report_time: $(this).data('arr_report_time'),
                        arr_release_time: $(this).data('arr_release_time'),
                        arr_report_type: $(this).data('arr_report_type'),
                        arr_release_type: $(this).data('arr_release_type'),
                        dep_report_type: $(this).data('dep_report_type'),
                        dep_release_type: $(this).data('dep_release_type'),
                        employee_id:employeeId
                    };
                }).get();
       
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