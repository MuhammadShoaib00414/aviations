<div class="tab-pane" style="width: 100%">
    @if ($view_form == 0)
        <label>Employee:<b> {{ $employee_name ?? '' }}</b></label>
        <label class="float-end">Airport:<b> {{ $airport_name ?? '' }}</b></label>
        @php($rosterServices = getRosterServices($roster->id ?? 0, null, $employee_id))
        @if ($rosterServices)
            <hr>
            <div class="row">
                <label class="float-end"><b> Selected Services</b></label>
                @foreach ($rosterServices as $rosterService)
                    <div class="col-sm-3">
                        <div class="row">
                            <div class="col-10 text-center fs-6 ps-4">
                                {{ dateTimeFormate($rosterService->sla_time_in, 'H:i') }} -
                                {{ dateTimeFormate($rosterService->sla_time_out, 'H:i') }}</div>
                        </div>
                        <div class="row">
                            <div class="col-12 d-flex dynamic-row">
                                <button
                                    class="{{ $rosterService->service->sla_service->abbr }} text-white rounded p-2 h-25px fs-7 d-flex justify-content-center align-items-center text-center mb-3 selectFlight w-100"
                                    data-flight_id="{{ $rosterService->service->flight->id }}"
                                    style="border: none; padding:0.5rem !important;">{{ $rosterService->service->flight->flight_info }}
                                    - {{ $rosterService->service->sla_service->abbr }} </button>&nbsp;
                                <button class="rounded deleteBtn removeRowemp h-25px fs-7"
                                    data-id="{{ $rosterService->id }}">X </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
        <hr>
    @endif
    <form>
        <input type="hidden" class="roster_id" value="{{ $roster->id ?? 0 }}">
        <input type="hidden" class="employee_id" data-department_id="{{ $department_id ?? 0 }}"
            value="{{ $employee_id }}">
        <select class="form-select fs-8 h-25px input pt-2 rounded flight" id="flight" data-close-on-select="true"
            name="flight[]" data-control="select2" data-placeholder="Select Flight">
            <option value="" selected disabled>Select Flight</option>

            @foreach ($flights as $flight)
                @php($depCode = App\Models\Admin\Airport::where('id', $flight->departure_airport_id)->select('iata_code')->first());
                @php($arrCode = App\Models\Admin\Airport::where('id', $flight->arrival_airport_id)->select('iata_code')->first());
                @php(\Log::info($depCode));
                @php(\Log::info($arrCode));

                <option value="{{ $flight->flight_id }}" data-flight-info="{{ $flight->flight_info }}"
                    data-dep-iata ="{{ $depCode?->iata_code }}" data-arr-iata ="{{ $arrCode?->iata_code }}"
                    @if ($flight->departure_airport_id == $airport_id) data-flight-stdtime="{{ 'STD ' . dateTimeFormate($flight->std, 'H:i') }}" 
                    @elseif($flight->arrival_airport_id == $airport_id) data-flight-statime="{{ 'STA ' . dateTimeFormate($flight->sta, 'H:i') }}" @endif
                    data-flight-itinerary="{{ $flight->itinerary }}">{{ $flight->flight_info }}
                    {{ $depCode?->iata_code }}-{{ $arrCode?->iata_code }}
                    @if ($flight->departure_airport_id == $airport_id)
                        STD:{{ dateTimeFormate($flight->std, 'H:i') }}
                    @elseif($flight->arrival_airport_id == $airport_id)
                        STA:{{ dateTimeFormate($flight->sta, 'H:i') }}
                    @endif
                </option>
            @endforeach
        </select>
        <div class="row flightData w-100" style="margin-left: 0.10rem">
        </div>
        <hr>
        <button id="saveReportButton" type="submit"
            class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center manualCreatedMainSubmitBtn mt-0 float-end me-0">Save
            <i class="fa-save fa-solid"></i>
        </button>
    </form>
</div>



<script>
    $(document).ready(function() {
        $('#flight').select2({
            dropdownAutoWidth: true,
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder

            const flightInfo = $(option.element).data('flight-info');
            const stdTime = $(option.element).data('flight-stdtime');
            const staTime = $(option.element).data('flight-statime');
            const depCode = $(option.element).data('dep-iata');
            const arrCode = $(option.element).data('arr-iata');

            let time = '';
            let color = '';

            if (stdTime) {
                time = stdTime;
                color = '#6DBBDB'; // skyblue (darker than lightblue)
            } else if (staTime) {
                time = staTime;
                color = '#66bb6a'; // medium green
            }

            return $(`
               <div style="color:${color}; display: grid; grid-template-columns: 55px 80px 80px;">
                   <span>${flightInfo}</span>
                   <span>${depCode}-${arrCode}</span>
                   <span>${time}</span>
               </div>
           `);
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const flightInfo = $(option.element).data('flight-info');
            const stdTime = $(option.element).data('flight-stdtime');
            const staTime = $(option.element).data('flight-statime');
            const depCode = $(option.element).data('dep-iata');
            const arrCode = $(option.element).data('arr-iata');

            time = stdTime ? stdTime : staTime;

            return `${flightInfo} ${depCode}-${arrCode} ${time}`;
        }
    });
    $(document).ready(function() {
        $('.removeRowemp').on('click', function() {
            $(this).closest('.dynamic-row').remove();
            $.ajax({
                url: '{{ route('admin.removeEmployeeService') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: $(this).data('id')
                },
                success: function(response) {
                    var inputDate = $(".dateFilter").val();
                    var airlines = jQuery('#airline').val();
                    var airport = jQuery('#airport').val();
                    customMethod(inputDate, airlines, airport);
                    // toastr.success("Success", "Employee removed from service successfully.", 'Success');
                    renderFlasher(
                        'success', // Type (success/error/warning/info)
                        'Staff Watch', // Title
                        'Employee removed from service successfully.' // Message
                    );
                },
                error: function(xhr) {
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
        $('#saveReportButton').on('click', function(event) {
            event.preventDefault();
            var services = $('input[name="service_id[]"]').map(function() {
                if ($(this).is(':checked')) {
                    var ischecked = 1;
                } else {
                    var ischecked = 0;
                }
                return {
                    service_id: $(this).data('service_id'),
                    departure_service: $(this).data('departure_service'),
                    arrival_service: $(this).data('arrival_service'),
                    turnaround_service: $(this).data('turnaround_service'),
                    dep_release_time: $(this).data('dep_release_time'),
                    dep_report_time: $(this).data('dep_report_time'),
                    airline_id: $(this).data('airline_id'),
                    flight_id: $(this).data('flight_id'),
                    scheduled_arrival_time: $(this).data('scheduled_arrival_time'),
                    scheduled_departure_time: $(this).data('scheduled_departure_time'),
                    arr_report_time: $(this).data('arr_report_time'),
                    arr_release_time: $(this).data('arr_release_time'),
                    arr_report_type: $(this).data('arr_report_type'),
                    arr_release_type: $(this).data('arr_release_type'),
                    dep_report_type: $(this).data('dep_report_type'),
                    dep_release_type: $(this).data('dep_release_type'),
                    employee_id: $(this).data('employee_id'),
                    department_id: $(this).data('department_id'),
                    ischecked: ischecked,
                };
            }).get();


            var serviceTimes = [];
            var totalElements = $('input[name="start_time_sla[]"]').length;
            for (var i = 0; i < totalElements; i++) {
                var startTimeSla = $('input[name="start_time_sla[]"]').eq(i).val();
                var startTimeAct = $('input[name="start_time_act[]"]').eq(i).val();
                var startTimePln = $('input[name="start_time_pln[]"]').eq(i).val();
                var releaseTimeSla = $('input[name="release_time_sla[]"]').eq(i).val();
                var releaseTimePln = $('input[name="release_time_pln[]"]').eq(i).val();
                var releaseTimeAct = $('input[name="release_time_act[]"]').eq(i).val();

                serviceTimes.push({
                    startTimeSla: startTimeSla,
                    startTimeAct: startTimeAct,
                    startTimePln: startTimePln,
                    releaseTimeSla: releaseTimeSla,
                    releaseTimePln: releaseTimePln,
                    releaseTimeAct: releaseTimeAct,
                });
            }
            $('#loader').show()
            if (services != '') {
                $.ajax({
                    url: '{{ route('admin.assignServiceEmployee') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        airport_id: $('#airport').find(":selected").val(),
                        date: $('.dateFilter').val().split(' - ')[0],
                        services: services,
                        serviceTimes: serviceTimes,
                    },
                    success: function(response) {

                        // Handle success
                        $('#loader').hide();

                        $("#addNewStaffModalMain").modal('hide');
                        var inputDate = $(".dateFilter").val();
                        var airlines = jQuery('#airline').val();
                        var airport = jQuery('#airport').val();
                        customMethod(inputDate, airlines, airport);
                        // toastr.success("Success", "Roster created successfully.", 'Success');
                        renderFlasher(
                            'success', // Type (success/error/warning/info)
                            'Staff Watch', // Title
                            'Roster created successfully.' // Message
                        );
                    },
                    error: function(xhr) {
                        $('#loader').hide();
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
            }
            $('#loader').hide();
        });

        $('.selectFlight').click(function() {
            $('.flight').val($(this).data('flight_id')).trigger('change');
        });
        $('.flight').on('change', function() {
            $('#loader').show()
            let flight_id = $(this).val()
            let date = $('.dateFilter').val().split(' - ')[0]
            let airport_id = $('#airport').find(":selected").val()
            $.ajax({
                url: "{{ url('api/staff-watch/add-new-employe-data') }}",
                method: 'GET',
                data: {
                    'employee_id': $('.employee_id').val(),
                    'department_id': $('.employee_id').data('department_id'),
                    'roster_id': $('.roster_id').val(),
                    'date': date,
                    'airport_id': airport_id,
                    'flight_id': flight_id
                },
                success: function(data) {
                    $('#loader').hide();
                    $(".flightData").html(data);
                    $('.dmyDatepicker').datetimepicker({
                        format: 'd-M-Y',
                        timepicker: false
                    });
                    initDateTimePicker();
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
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
    });
</script>
