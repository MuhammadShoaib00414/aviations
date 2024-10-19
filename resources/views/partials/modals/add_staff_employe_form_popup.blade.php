
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
<div class="tab-pane" style="width: 100%">    
    <label>Employee:<b>{{ $employee_name??'' }}</b></label>
    <label class="float-end">Airport:<b>{{ $airport_name??'' }}</b></label>
    <form>
    <div class="row sla-info">
            @php($lastFlightInfo = null)
            @foreach ($flights as $key =>$row)
                @if($row->flight_info !== $lastFlightInfo)
                    <hr class="m-3">
                    <button style="width: 140px;" class="btn btn-primary" type="button" data-toggle="collapse" data-target="#myCollapse{{ $key }}" aria-expanded="false" aria-controls="myCollapse">{{ $row->flight_info }}</button>
                    @php($lastFlightInfo = $row->flight_info)
                @endif
                @php($total_staff_reqs = $row->arr_staff_req??0 + $row->dep_staff_req??0)
                <div class="collapse" id="myCollapse{{ $key }}">
                    <div class="row">
                        <div class="col-sm-2 mt-2">
                        </div>
                        <div class="col-sm-5 mt-2 text-start">
                            <b class="no-padding staffTime h-6px">Start Time</b>
                        </div>
                        <div class="col-sm-5 mt-2 text-start">
                            <b class="no-padding staffTime h-6px">Release Time</b>
                        </div>
                    </div>
                @for($i = 1; $i <= $total_staff_reqs; $i++) 
                <div class="row">
                    <div class="col-sm-2 mt-2 col-12  d-flex justify-content-center align-items-center text-center">
                        <div class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">{{ $row->abbr }}</div>            
                        <input type="checkbox" name="service_id[]" style="margin-top:5px; margin-left:9px; transform: scale(1.7);" data-employee_id="{{ $employee_id }}" data-scheduled_departure_time="{{$row->scheduled_departure_time}}" data-scheduled_arrival_time="{{$row->scheduled_arrival_time}}" data-flight_id="{{ $row->flight_id }}" data-airline_id="{{ $row->airline_id }}" data-service_id="{{ $row->service_id }}" data-dep_release_time="{{ $row->dep_release_time}}" data-dep_report_time="{{ $row->dep_report_time}}" data-departure_service="{{$row->departure_service??0}}" data-arrival_service="{{ $row->arrival_service??0 }}"  data-arr_report_time="{{ $row->arr_report_time }}" data-arr_release_time="{{ $row->arr_release_time }}" data-arr_report_type="{{ $row->arr_report_type }}" data-arr_release_type="{{ $row->arr_release_type }}" data-dep_report_type="{{ $row->dep_report_type }}" data-dep_release_type="{{ $row->dep_release_type }}">
                    </div>
                    
                    <div class="col-sm-5 mt-2">
                        <div class="row mb-1">
                            <div class="col-2">
                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                            </div>
                            <div class="col-10 p-0">
                                <input type="text" id="start_time_sla" readonly disabled name="start_time_sla[]" value="" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" />
                            </div>
                        </div>

                        <div class="row mb-1">
                            <div class="col-2">
                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                            </div>
                            <div class="col-10 p-0 d-flex">
                                <div class="no-padding" style="width: 100%">
                                    <input type="text" id="start_time_pln" name="start_time_pln[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                        <div class="row">
                            <div class="col-2">
                                    <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                            </div>
                            <div class="col-10 p-0 d-flex">
                                <div class="no-padding" style="width: 100%">
                                    <input type="text" id="start_time_act" name="start_time_act[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input" />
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
                        <div class="row mb-2">
                            <div class="col-2">
                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                            </div>
                            <div class="col-10 p-0">
                                <input type="text" id="release_time_sla" readonly disabled name="release_time_sla[]" value="" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 "/>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-2">
                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                            </div>
                            <div class="col-10 p-0 d-flex">
                                <div class="no-padding" style="width: 100%">
                                    <input type="text" id="release_time_pln" name="release_time_pln[]" value="" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
                        <div class="row">
                            <div class="col-2">
                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                            </div>
                            <div class="col-10 p-0 d-flex">
                                <div class="no-padding" style="width: 100%">
                                    <input type="text" id="release_time_act" name="release_time_act[]" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input"/>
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
                @endfor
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
                var services = $('input[name="service_id[]"]:checked').map(function() {
                    return {
                        service_id               : $(this).data('service_id'),
                        departure_service        : $(this).data('departure_service'),
                        arrival_service          : $(this).data('arrival_service'),
                        dep_release_time         : $(this).data('dep_release_time'),
                        dep_report_time          : $(this).data('dep_report_time'),
                        airline_id               : $(this).data('airline_id'),
                        flight_id                : $(this).data('flight_id'),
                        scheduled_arrival_time   : $(this).data('scheduled_arrival_time'),
                        scheduled_departure_time : $(this).data('scheduled_departure_time'),
                        arr_report_time          : $(this).data('arr_report_time'),
                        arr_release_time         : $(this).data('arr_release_time'),
                        arr_report_type          : $(this).data('arr_report_type'),
                        arr_release_type         : $(this).data('arr_release_type'),
                        dep_report_type          : $(this).data('dep_report_type'),
                        dep_release_type         : $(this).data('dep_release_type'),
                        employee_id              : $(this).data('employee_id'),
                    };
                }).get();

                $('#loader').show()
                    $.ajax({
                        url: '{{ route('admin.assignServiceEmployee') }}',
                        type: 'POST',
                        data: {
                            _token                          : '{{ csrf_token() }}',
                            airport_id                      : $('#airport').find(":selected").val(),
                            date                            : $('.dateFilter').val(),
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