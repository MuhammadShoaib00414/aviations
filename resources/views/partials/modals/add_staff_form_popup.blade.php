<style>
.select2-container--bootstrap5 .select2-selection--multiple .select2-selection__rendered{
    height: -webkit-fill-available;
    overflow: auto;
}
</style>
<div class="tab-pane text-center">    
    <label class="px-5">Flight:<b>{{ $flights[0]->flight_info }}</b></label>
    <label class="px-5" >Service Type:<b>@if($flights[0]->arr_staff_req??0 > 0) Arrival @else Departure @endif</b></label>
    <label class="px-5">Airport:<b>{{ $airport_name }}</b></label>
    <hr>
    <form>
    <div class="row">
        <input type="hidden" class="airline_id" value="{{$flights[0]->airline_id}}">
        <input type="hidden" class="flight_scheduled_arrival_time" value="{{$flights[0]->scheduled_arrival_time}}">
        <input type="hidden" class="flight_scheduled_departure_time" value="{{$flights[0]->scheduled_departure_time}}">
        <input type="hidden" class="flight_id" value="{{$flight_id}}">
        @foreach ($flights as $flight)
        <div class="col-sm-6 mt-2 d-flex">
            <div class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center mt-3">{{ $flight->abbr }} - {{($flight->arr_staff_req ??'')}} {{($flight->dep_staff_req ??'')}} </div>
            <div class="input-group ms-3 align-items-style"> 
                
                <select class="mt-3 form-select fs-8 h-25px input rounded employee_id" data-dep_release_time="{{ $flight->dep_release_time}}" data-dep_report_time="{{ $flight->dep_report_time}}" data-departure_service="{{$flight->departure_service}}" data-arrival_service="{{ $flight->arrival_service }}" data-service_id="{{ $flight->service_id }}" data-arr_report_time="{{ $flight->arr_report_time }}" data-arr_release_time="{{ $flight->arr_release_time }}" data-arr_report_type="{{ $flight->arr_report_type }}" data-arr_release_type="{{ $flight->arr_release_type }}" data-dep_report_type="{{ $flight->dep_report_type }}" data-dep_release_type="{{ $flight->dep_release_type }}" name="employee_id[]" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" multiple>                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                    @endforeach
                </select>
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