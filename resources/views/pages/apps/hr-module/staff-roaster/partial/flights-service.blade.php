<div class="row">
    @push('styles')
    <style>
        .input:focus ~ label, input:valid ~ label, select:valid ~ label, textarea:valid ~ label {
            transform: translateY(0%) scale(0.8);
        }
        div.ms-options-wrap {
            width: 155px!important;
        }
    </style>
    <link href="{{asset('multiselect/jquery.multiselect.css')}}" rel="stylesheet" />
    @endpush
    {{-- @if (isset($departureCombinedData))
        <form id="saveReportForm" method="POST">
            @csrf <!-- Include CSRF token for security -->
            <input type="hidden" name="airport_id" value="{{ $airportId }}">
            <input type="hidden" name="airline_ids[]" id="airline_ids" value="{{ implode(',', $airline_ids) }}">
            <input type="hidden" name="fromDate" value="{{ $fromDate }}">
            <input type="hidden" name="toDate" value="{{ $toDate }}">
            @php
                $currentDate = null;
            @endphp
            @foreach ($departureCombinedData as $flight)
                @if ($flight->services->where('arrival_service', 1)->count() > 0)
                    @php
                        $isDeparture = $flight->services->contains('departure_service', 1);
                        $flightDate = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                        $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                    @endphp
                    @if ($currentDate !== $flightDate)
                        @if ($currentDate !== null)
                            <hr>
                        @endif
                        <h3>{{ $flightDate }}</h3>
                        @php
                            $currentDate = $flightDate;
                        @endphp
                    @endif
                    @if ($flight->departure_airport_id == $airportName->id)
                        <div class="row">
                            <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}" class="flight-id">
                            <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                                <div
                                    class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path
                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </div>
                                {{ $loop->iteration }}. /DEP/{{ $flight->flight_info }} ({{ $airportName->iata_code }})
                                {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                            </div>
                            <br>

                            @if ($flight->services->isNotEmpty())
                                @foreach ($flight->services as $service)
                                    @if ($service->departure_service == 1)
                                        <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                            <div
                                                class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                                {{ $service->service_abbr }}
                                            </div>
                                            <div class="input-group w-175px ms-3">

                                                <select name="service_{{ $service->id }}_users[]" autocomplete="off"
                                                    class="input rounded h-25px select2" multiple>
                                                    <option>SELECT</option>

                                                    @foreach ($employees as $employee)
                                                        @php
                                                            $userDetails = $employeeDetails->get($employee->id);
                                                        @endphp
                                                        @if ($userDetails)
                                                            <option value="{{ $employee->id }}">
                                                                {{ $userDetails->first_name }} -
                                                                {{ $userDetails->last_name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>


                                        </div>
                                    @endif
                                @endforeach
                            @endif
                    @endif
                @endif
                @if ($flight->services->where('arrival_service', 1)->count() > 0)
                    @if ($flight->arrival_airport_id == $airportName->id)
                        <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}" class="flight-id">
                        <div class="row">
                            <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                                <div
                                    class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path
                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </div>
                                {{ $loop->iteration }}. /ARR/{{ $flight->flight_info }}
                                ({{ $airportName->iata_code }})
                                {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                            </div>
                            <br>
                            @if ($flight->services->isNotEmpty())
                                @foreach ($flight->services as $service)
                                    @if ($service->arrival_service == 1)
                                        <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                            <div
                                                class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                                {{ $service->service_abbr }}
                                            </div>
                                            <div class="input-group w-175px ms-3">
                                                <select name="service_{{ $service->id }}_users[]" autocomplete="off"
                                                    class="input rounded h-25px select2" multiple>
                                                    <option>SELECT</option>

                                                    @foreach ($employees as $employee)
                                                        @php
                                                            $userDetails = $employeeDetails->get($employee->id);
                                                        @endphp
                                                        @if ($userDetails)
                                                            <option value="{{ $employee->id }}">
                                                                {{ $userDetails->first_name }} -
                                                                {{ $userDetails->last_name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                    @endif
                @endif
                @php
                    $flights_number = \DB::table('flight_numbers')
                        ->where('paired_id', $airportName->id)
                        ->first();
                @endphp
                @if ($flight->services->where('turnaround_service', 1)->count() > 0)
                    @if ($flight->arrival_airport_id == $flights_number?->paired_id)
                        <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}" class="flight-id">
                        <div class="row">
                            <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                                <div
                                    class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path
                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </div>
                                {{ $loop->iteration }}. /TA/{{ $flight->flight_info }}
                                ({{ $airportName->iata_code }})
                                {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                            </div>
                            <br>
                            @if ($flight->services->isNotEmpty())
                                @foreach ($flight->services as $service)
                                    @if ($service->turnaround_service == 1)
                                        <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                            <div
                                                class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                                {{ $service->service_abbr }}
                                            </div>
                                            <div class="input-group w-175px ms-3">
                                                <selec name="service_{{ $service->id }}_users[]" autocomplete="off"
                                                    class="input rounded h-25px select2" multiple>
                                                    <option>SELECT</option>

                                                    @foreach ($employees as $employee)
                                                        @php
                                                            $userDetails = $employeeDetails->get($employee->id);
                                                        @endphp
                                                        @if ($userDetails)
                                                            <option value="{{ $employee->id }}">
                                                                {{ $userDetails->first_name }} -
                                                                {{ $userDetails->last_name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                    </select>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                        </div>
                    @endif
                @endif
            @endforeach

        </form>
    @endif --}}
    <style>
        .deleteBtn.w-25px.h-25px.d-flex.align-items-center.justify-content-center.rounded.me-2 {
            cursor: pointer;
        }
    </style>
    @if (isset($departureCombinedData))
        <form id="saveReportForm" method="POST">
            @csrf <!-- Include CSRF token for security -->
            <input type="hidden" name="airport_id" value="{{ $airportId }}">
            <input type="hidden" name="airline_ids[]" id="airline_ids" value="{{ implode(',', $airline_ids) }}">
            <input type="hidden" name="fromDate" value="{{ $fromDate }}">
            <input type="hidden" name="toDate" value="{{ $toDate }}">

            @php $currentDate = null; @endphp

            @foreach ($departureCombinedData as $flight)
                @php
                    $isDeparture = $flight->services->contains('departure_service', 1);
                    $isArrival = $flight->services->contains('arrival_service', 1);
                    $flightDate = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                    $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                @endphp

                @if ($currentDate !== $flightDate)
                    @if ($currentDate !== null)
                        <hr>
                    @endif
                    <h3>{{ $flightDate }}</h3>
                    @php $currentDate = $flightDate; @endphp
                @endif

                @if ($flight->departure_airport_id == $airportName->id || $flight->arrival_airport_id == $airportName->id)
                    <div class="row flight-row">
                        <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}" class="flight-id">

                        <!-- Flight Details -->
                        <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                            <div
                                class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path
                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                </svg>
                            </div>
                            {{ $loop->iteration }}.
                            /{{ $isDeparture ? 'DEP' : ($isArrival ? 'ARR' : 'TA') }}/{{ $flight->flight_info }}
                            ({{ $airportName->iata_code }})
                            {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}
                        </div>
                        <br>
                        @php
                            $flights_number = \DB::table('flight_numbers')
                                ->where('paired_id', $airportName->id)
                                ->first();
                        @endphp
                        @foreach ($flight->services as $service)
                            @if (
                                ($service->departure_service == 1 && $flight->departure_airport_id == $airportName->id) ||
                                    ($service->arrival_service == 1 && $flight->arrival_airport_id == $airportName->id) ||
                                    ($service->turnaround_service == 1 && $flight->arrival_airport_id == $flights_number?->paired_id))
                                <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                    <div
                                        class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                        {{ $service->service_abbr }}
                                    </div>
                                    <div class="input-group w-175px ms-3">
                                        
                                        <select name="service_{{ $service->id }}_users[]" autocomplete="off"
                                            class="input rounded h-25px select2" multiple>
                                            <option>SELECT</option>
                                            @foreach ($employees as $employee)
                                                @php $userDetails = $employeeDetails->get($employee->id); @endphp
                                                @if ($userDetails)
                                                    <option value="{{ $employee->id }}">
                                                        {{ $userDetails->first_name }} - {{ $userDetails->last_name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endforeach
        </form>
    @endif

</div>
<style>
    hr {
        margin-top: 18px !important;
    }
</style>
@push('scripts')
<script>

    $(document).ready(function() {
        // Handle delete button click
        $('.deleteBtn').on('click', function() {
            // Find the parent row and remove it
            $(this).closest('.flight-row').remove();
        });
    });
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "SELECT",
            allowClear: true
        });
    });
    // $(document).ready(function() {
    //     $('#saveReportButton').on('click', function(event) {
    //         event.preventDefault();
    //         var formData = new FormData();
    //         var hasValidFlight = false;
    //         $('#loader').show();
    //         // Get common form data
    //         formData.append('_token', $('input[name="_token"]').val());
    //         formData.append('airport_id', $('input[name="airport_id"]').val());
    //         formData.append('airline_ids', $('input[name="airline_ids[]"]').val());
    //         formData.append('fromDate', $('input[name="fromDate"]').val());
    //         formData.append('toDate', $('input[name="toDate"]').val());

    //         formData.append('max_hours', $('input[name="max_hours"]').val());
    //         formData.append('min_hours', $('input[name="min_hours"]').val());
    //         formData.append('min_res_time', $('input[name="min_res_time"]').val());
    //         formData.append('airport_license', $('input[name="airport_license"]').val());
    //         formData.append('airline_license', $('input[name="airline_license"]').val());


    //         // Loop through each flight row
    //         $('#saveReportForm .row').each(function() {
    //             var row = $(this);
    //             var flightId = row.find('input[name="flight_ids[]"]').val();

    //             var hasSelectedUsers = false;

    //             // Loop through each service for the flight
    //             row.find('select[name^="service_"]').each(function() {
    //                 var serviceSelect = $(this);
    //                 var selectedUsers = serviceSelect.val(); // Get selected user IDs
    //                 var serviceId = serviceSelect.attr('name').split('_')[
    //                     1]; // Extract service_id

    //                 if (selectedUsers && selectedUsers.length > 0) {
    //                     hasSelectedUsers = true;

    //                     // Append flight_id, service_id, and users_id[] to FormData
    //                     formData.append('flight_ids[]', flightId);
    //                     formData.append(`service_ids[${flightId}][]`, serviceId);
    //                     selectedUsers.forEach(function(userId) {
    //                         formData.append(
    //                             `users_ids[${flightId}][${serviceId}][]`,
    //                             userId);
    //                     });
    //                 }
    //             });

    //             if (hasSelectedUsers) {
    //                 hasValidFlight = true;
    //             }
    //         });

    //         if (hasValidFlight) {
    //             // If there is at least one flight with selected users, send the form data via AJAX
    //             $.ajax({
    //                 url: '{{ route('admin.saveFlightData') }}',
    //                 type: 'POST',
    //                 data: formData,
    //                 processData: false,
    //                 contentType: false,
    //                 success: function(response) {
    //                     // Handle success
    //                     // setTimeout(function() {
    //                     //     $('#loader').hide();
    //                     //     location.reload();
    //                     // }, 2000);
    //                 },
    //                 error: function(xhr) {
    //                     // Handle error
    //                     if (xhr.status === 422) {
    //                         let errors = JSON.parse(xhr.responseText).errors;
    //                         let errorMessage = '';
    //                         for (let key in errors) {
    //                             errorMessage += errors[key].join('<br>');
    //                         }
    //                         $('#reportResult').html('<div class="alert alert-danger">' +
    //                             errorMessage + '</div>');
    //                     } else {
    //                         console.log(xhr.responseText);
    //                         alert('An error occurred. Please try again.');
    //                     }
    //                 }
    //             });
    //         } else {
    //             alert('Please select at least one user for a flight.');
    //         }
    //     });
    // });
    $(document).ready(function() {
        $('#saveReportButton').on('click', function(event) {
            event.preventDefault();
            var formData = new FormData();
            var hasValidFlight = false;
            $('#loader').show();

            // Get common form data
            formData.append('_token', $('input[name="_token"]').val());
            formData.append('airport_id', $('input[name="airport_id"]').val());
            formData.append('airline_ids', $('input[name="airline_ids[]"]').val());
            formData.append('fromDate', $('input[name="fromDate"]').val());
            formData.append('toDate', $('input[name="toDate"]').val());

            formData.append('max_hours', $('input[name="max_hours"]').val());
            formData.append('min_hours', $('input[name="min_hours"]').val());
            formData.append('min_res_time', $('input[name="min_res_time"]').val());
            formData.append('airport_license', $('input[name="airport_license"]').val());
            formData.append('airline_license', $('input[name="airline_license"]').val());

            // Loop through each flight row
            $('#saveReportForm .row').each(function() {
                var row = $(this);
                var flightId = row.find('input[name="flight_ids[]"]').val();

                var hasSelectedUsers = false;

                // Loop through each service for the flight
                row.find('select[name^="service_"]').each(function() {
                    var serviceSelect = $(this);
                    var selectedUsers = serviceSelect.val(); // Get selected user IDs
                    var serviceId = serviceSelect.attr('name').split('_')[
                        1]; // Extract service_id

                    if (selectedUsers && selectedUsers.length > 0) {
                        hasSelectedUsers = true;

                        // Append flight_id, service_id, and users_id[] to FormData
                        formData.append('flight_ids[]', flightId);
                        formData.append(`service_ids[${flightId}][]`, serviceId);
                        selectedUsers.forEach(function(userId) {
                            formData.append(
                                `users_ids[${flightId}][${serviceId}][]`,
                                userId);
                        });
                    }
                });

                if (hasSelectedUsers) {
                    hasValidFlight = true;
                }
            });

            if (hasValidFlight) {
                // If there is at least one flight with selected users, send the form data via AJAX
                $.ajax({
                    url: '{{ route('admin.saveFlightData') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // Handle success
                        $('#loader').hide();
                        location.reload(); // Optionally reload the page or handle success response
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
            } else {
                alert('Please select at least one user for a flight.');
            }
        });
    });
</script>
@endpush