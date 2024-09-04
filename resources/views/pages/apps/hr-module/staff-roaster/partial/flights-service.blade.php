<div class="row">
    @if (isset($departureCombinedData))
        <form id="saveReportForm" method="POST">
            @csrf <!-- Include CSRF token for security -->

            <!-- Hidden Inputs for Static Data -->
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
                        {{-- <h1>Depature Flights</h1> --}}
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
                                                        <option value="{{ $employee->id }}">
                                                            {{ $employee->name }}-{{ $employee->id }}
                                                        </option>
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
                        {{-- <h1>Depature Flights</h1> --}}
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
                                                        <option value="{{ $employee->id }}">{{ $employee->name }}
                                                        </option>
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
                                                        <option value="{{ $employee->id }}">{{ $employee->name }}
                                                        </option>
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
    @endif
    </form>
</div>
<style>
    hr {
        margin-top: 18px !important;
    }
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "SELECT",
            allowClear: true
        });
    });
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
                        setTimeout(function() {
                         $('#loader').hide();
                            location.reload();
                        }, 2000);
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
