<div class="row">

    @push('styles')
        <style>
            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            div.ms-options-wrap {
                width: 155px !important;
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            div.ms-options-wrap {
                width: 155px !important;
            }
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    @endpush

    <style>
        .deleteBtn.w-25px.h-25px.d-flex.align-items-center.justify-content-center.rounded.me-2 {
            cursor: pointer;
        }
    </style>

    @if (isset($departureCombinedData))

        <form id="saveReportForm" method="POST">
            @csrf
            <input type="hidden" name="airport_id" id="airport_id" value="{{ $airportId }}">
            <input type="hidden" name="airline_ids[]" id="airline_ids" value="{{ implode(',', $airline_ids) }}">
            <input type="hidden" name="fromDate" id="from_date" value="{{ $fromDate }}">
            <input type="hidden" name="toDate" id="to_date" value="{{ $toDate }}">
            <input type="hidden" name="time_zone" id="time_zone" value="{{ $time_zone }}">

            @php    $currentDate = null; @endphp
            <div id="flight-container">
                @foreach ($departureCombinedData as $flight)

                        @php
                            $isDeparture = $flight->departure_airport_id == $airportId;
                            $isArrival = $flight->arrival_airport_id == $airportId;
                            $flightDate = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                            $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                            $departure_airport = \App\Models\Admin\Airport::find($flight->departure_airport_id);
                            $arrival_airport = \App\Models\Admin\Airport::find($flight->arrival_airport_id);
                            $hasService = false; // Initialize flag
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

                        {{-- Check for services in the flight --}}
                        @foreach ($flight->services as $service)
                            @php
                                $rosterService = \DB::table('roster_services')
                                    ->where('flight_id', $flight->id)
                                    ->where('service_id', $service->id)
                                    ->first();
                            @endphp

                            @if (
                                    ($service->departure_service == 1 && $flight->departure_airport_id == $airportId) ||
                                    ($service->arrival_service == 1 && $flight->arrival_airport_id == $airportId) ||
                                    ($service->turnaround_service == 1 && $flight->arrival_airport_id == $airportId)
                                )
                                @php
                                    $hasService = true; // Service found, set flag to true
                                @endphp
                                @break


                            @endif
                        @endforeach

                        {{-- Show flight details only if a service exists --}}
                        <!-- @if ($hasService) -->
                        <div class="row flight-row">
                            <input type="hidden" name="flight_ids[]" value="{{ $flight->id }}" class="flight-id">

                            <!-- Flight Details -->
                            <div class="col-lg-3 mt-2 col-sm-6 d-flex pe-0">
                                <div class="deleteBtn w-25px h-25px d-flex align-items-center justify-content-center rounded me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-x-lg" viewBox="0 0 16 16">
                                        <path
                                            d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                                    </svg>
                                </div>

                                {{ $loop->iteration }}.
                                /{{ $isDeparture ? 'DEP' : ($isArrival ? 'ARR' : 'TA') }}/{{ $flight->flight_info }}
                                ({{ $departure_airport->iata_code ?? 'N/A' }} -
                                {{ $arrival_airport->iata_code ?? 'N/A' }})
                                {{ \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y H:i') }}


                            </div>
                            <br>

                            <!-- Display services -->
                            @foreach ($flight->services as $service)
                                    @php
                                        $rosterService = \DB::table('roster_services')
                                            ->where('flight_id', $flight->id)
                                            ->where('service_id', $service->id)
                                            ->first();

                                        $selected_employee_ids = [];
                                        if ($rosterService) {
                                            $selected_employee_ids = \DB::table('roster_service_employee')
                                                ->where('roster_service_id', $rosterService->id)
                                                ->pluck('employee_id')
                                                ->toArray();
                                        }

                                    @endphp

                                    @if (
                                            ($service->departure_service == 1 && $flight->departure_airport_id == $airportId) ||
                                            ($service->arrival_service == 1 && $flight->arrival_airport_id == $airportId) ||
                                            ($service->turnaround_service == 1 && $flight->arrival_airport_id == $airportId)
                                        )
                                            <div class="col-lg-3 mt-2 col-sm-6 d-flex">
                                                <div
                                                    class="label-warning-PlnStaff text-white rounded w-100px h-25px fs-7 d-flex justify-content-center align-items-center text-center">
                                                    {{ $service->service_abbr }}
                                                </div>

                                                <div class="input-group w-175px ms-3 align-items-style">
                                                    <span class="sla-staff-required">Required:
                                                        {{-- {{ $isDeparture ? $services->dep_staff_req : ($isArrival ? $services->arr_staff_req :
                                                        '') }}
                                                        --}}
                                                        @if($isArrival)
                                                            {{$service->arr_staff_req ?? 0 }}
                                                        @else
                                                            {{$service->dep_staff_req ?? 0}}
                                                        @endif
                                                    </span>
                                                    <select name="service_{{ $service->id }}_users[]" multiple
                                                        class="input rounded multiselect h-20px" required>
                                                        @foreach ($employees as $employee)
                                                                    @php                    $userDetails = $employeeDetails->get($employee->id);
                                                                        $emp_id = \DB::table('hrm_employees')->where('user_id', $employee->id)->first();
                                                                        $onLeave = \DB::table('hrm_leaves')
                                                                            ->where('employee_id', $emp_id->id)
                                                                            ->where('status', 'approved')
                                                                            ->where(function ($query) use ($fromDate, $toDate) {
                                                                                $query->whereBetween('start_date', [$fromDate, $toDate])
                                                                                    ->orWhereBetween('end_date', [$fromDate, $toDate]);
                                                                            })
                                                                            ->exists();
                                                                        $employeeOffDays = \DB::table('employee_off_days')
                                                                            ->where('employee_id', $emp_id->id)
                                                                            ->value('off_days');

                                                                        $offDays = $employeeOffDays ? json_decode($employeeOffDays, true) : [];
                                                                        $period = \Carbon\CarbonPeriod::create($fromDate, $toDate);
                                                                        $daysInRange = [];

                                                                        foreach ($period as $date) {
                                                                            $daysInRange[] = $date->format('l');
                                                                        }

                                                                        $hasOffDayInRange = !empty(array_intersect($offDays, $daysInRange));               
                                                                    @endphp
                                                                    @if ($userDetails)
                                                                        <option value="{{ $employee->id }}" {{ $include_roster_staff == 1 && in_array($emp_id->id, $selected_employee_ids) ? 'selected' : '' }} {{ $onLeave || $hasOffDayInRange ? 'disabled' : '' }}>

                                                                            {{ $userDetails->first_name }} - {{ $userDetails->last_name }}

                                                                            @if($onLeave)
                                                                                - (On Leave)
                                                                            @elseif($hasOffDayInRange)
                                                                                - (Day Off)
                                                                            @endif
                                                                        </option>
                                                                    @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                    @endif
                            @endforeach
                        </div>

                        <!-- @endif -->
                @endforeach
                <!-- <a href="" class="btn btn-primary">Next</a> -->
                {{-- <input type="text" value="" id="paginateData"> --}}

            </div>

        </form>
    @endif

</div>

@push('scripts')
    {{--
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script>

        // @if(isset($departureCombinedData) && !$departureCombinedData->isEmpty())
            //     let nextPageUrl = "{{ $departureFlights->nextPageUrl() }}"; // Get the next page URL from the paginated data
        // @else
            //     let nextPageUrl = $('#paginateData').val();
        // @endif

        // Infinite Scroll Handler
        // window.onscroll = function () {
        //     console.log('a', window.innerHeight + window.scrollY);
        //     console.log('b', document.body.offsetHeight);
        //     console.log('c', $('#paginateData').val());
        //     var nextPageUrl = $('#paginateData').val();
        //     if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
        //         if (nextPageUrl) {
        //             loadMoreFlights(nextPageUrl);
        //         }
        //     }
        // };

        function loadMoreFlights(url) {
            console.log("Loading next flights from URL: ", url); // Check URL before the request is made

            $.ajax({
                url: url,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}' // Pass CSRF token as part of the data payload
                },
                success: function (response) {
                    // Check if the response contains HTML to append and a nextPage URL
                    if (response.html) {
                        $('#flight-container').append(response.html); // Append new data
                        nextPageUrl = response.nextPage; // Update the next page URL
                        console.log("Next page URL updated to: ", nextPageUrl); // Log next page URL for debugging
                    } else {
                        nextPageUrl = null; // Stop loading if no more data
                        console.log("No more data. Stopping scroll.");
                    }
                },
                error: function () {
                    console.log('Failed to load more flights.');
                }
            });
        }


    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Get all select elements with the class 'service-employee-select'
            const serviceSelectElements = document.querySelectorAll('.service-employee-select');

            // Iterate over each select element and populate the employee options
            serviceSelectElements.forEach(function (selectElement) {
                const serviceId = selectElement.getAttribute('data-service-id'); // Get the service ID
                populateEmployeeOptions(selectElement, serviceId); // Call the function to append options
            });
        });

        // Function to append employee options to the select element
        function populateEmployeeOptions(selectElement, serviceId) {
            // Iterate over the employees data
            employeesData.forEach(function (employee) {
                // Create an option element
                const option = document.createElement('option');
                option.value = employee.id; // Set employee ID as value
                option.textContent = `${employee.first_name} - ${employee.last_name}`; // Set employee name as text

                // Optionally check if the employee is already selected for the service
                const isSelected = /* Logic to check if the employee is already selected for this service */
                    false; // Replace this with actual logic
                if (isSelected) {
                    option.selected = true;
                }

                // Append the option to the select element
                selectElement.appendChild(option);
            });
        }
    </script>

    <script>
        $(document).ready(function () {
            $(".toggleTable").hide();
            $(".toggleRow").click(function () {
                $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            // Handle delete button click
            $('.deleteBtn').on('click', function () {
                // Find the parent row and remove it
                $(this).closest('.flight-row').remove();
            });
        });

        $(document).ready(function () {
            $('#saveReportButton').on('click', function (event) {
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
                $('#saveReportForm .row').each(function () {
                    var row = $(this);
                    var flightId = row.find('input[name="flight_ids[]"]').val();

                    var hasSelectedUsers = false;

                    // Loop through each service for the flight
                    row.find('select[name^="service_"]').each(function () {
                        var serviceSelect = $(this);
                        var selectedUsers = serviceSelect.val(); // Get selected user IDs
                        var serviceId = serviceSelect.attr('name').split('_')[
                            1]; // Extract service_id

                        if (selectedUsers && selectedUsers.length > 0) {
                            hasSelectedUsers = true;

                            // Append flight_id, service_id, and users_id[] to FormData
                            formData.append('flight_ids[]', flightId);
                            formData.append(`service_ids[${flightId}][]`, serviceId);
                            selectedUsers.forEach(function (userId) {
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
                        success: function (response) {
                            // Handle success
                            $('#loader').hide();
                            location
                                .reload(); // Optionally reload the page or handle success response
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
                } else {
                    alert('Please select at least one user for a flight.');
                }
            });
        });



        $(document).ready(function () {

            // Handle disabled options
            $('.multiselect option[disabled]').each(function () {
                const $option = $(this);
                console.log($option.val());
                const labelText = $option.text();

                // Find the associated label and checkbox input
                const $input = $('.multiselect').siblings('.multiselect-container').find('input[value="' + $option.val() + '"]');
                const $label = $input.closest('label');

                // Disable the input and change the label style
                $input.prop('disabled', true);
                $label.css({
                    'color': 'gray', // Change color to indicate disabled
                    'cursor': 'not-allowed'
                });

                // Optionally add a class for additional styling
                $label.addClass('disabled-option');
            });
        });
    </script>
@endpush
<style>
    .align-items-style {
        position: relative;
        top: -21px;
    }
</style>