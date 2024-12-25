<x-default-layout>
    <div id="flash-message-container"></div>
    @push('styles')
        <!-- <style>
                                                                                                .input:focus~label,
                                                                                                input:valid~label,
                                                                                                select:valid~label,
                                                                                                textarea:valid~label {
                                                                                                    transform: translateY(0%) scale(0.8);
                                                                                                }

                                                                                                .tableStandard td,
                                                                                                #tabgeneral td,
                                                                                                .airlineDetailsTable td {
                                                                                                    text-align: center !important;
                                                                                                }
                                                                                            </style> -->
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom-staff.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
    <link rel="stylesheet" href="{{ asset('hrm/assets/css/plugins/datepicker-bs5.min.css') }}">


    <!-- Include intl-tel-input JS and utils.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

    @php
        $profile = \App\Models\Utility::get_file('uploads/avatar/');

    @endphp
    @push('script-page')
        <script>
            var scrollSpy = new bootstrap.ScrollSpy(document.body, {
                target: '#useradd-sidenav',
                offset: 300
            })
        </script>
    @endpush
    @section('title')
    Edit Staff
    @endsection
    <style>
        .cursor-pointer {
            cursor: pointer;
        }
    </style>
    <?php
    ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff Module </a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            {{ Form::model($userDetail, ['route' => ['hr.update.account'], 'method' => 'post', 'enctype' => 'multipart/form-data', 'id' => 'myForm']) }}
            @csrf

            @if(\Auth::user()->type === 'user')
                @include('pages.apps.hr-module.staff-list.user-profile.employee-header')
            @elseif(\Auth::user()->type === 'roaster')
                @include('pages.apps.hr-module.staff-list.roaster-profile.employee-header')
            @else
                @include('pages.apps.hr-module.staff-list.profile.employee-header')
            @endif
            <div class="card p-5">
                <div class="card-body py-3 px-5">
                    <div class="row justify-content-center pb-4">
                        <div class="row justify-content-center">
                            <!-- Airline Dropdown -->
                            <div class="col mx-2 mt-4">
                                <label class="">Airline</label>
                                <div class="d-flex">
                                    <!-- onchange="fetchAirportsByAirlines()" -->
                                    <div class="input-group justify-content-center">
                                        <select name="airline_id[]" class="form-select rounded multi-select multiselect"
                                            multiple id="airline-select">
                                            <!-- <option value="">Select Airline</option> -->
                                            @foreach ($airlines as $airline)
                                                <option value="{{ $airline->id }}">
                                                    {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Airport Dropdown -->
                            <div class="col mx-2 mt-4">
                                <label class="">Airport</label>
                                <div class="d-flex">
                                    <div class="input-group justify-content-center">
                                        <!-- onchange="fetchAirlinesByAirports()" -->
                                        <select name="airport_id[]" class="form-select rounded multi-select multiselect"
                                            multiple id="airport-select">
                                            <!-- <option value="">Select Airport</option> -->
                                            @foreach ($airports as $airport)
                                                <option value="{{ $airport->id }}">
                                                    {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col mx-2 mt-8">
                                <button type="button" id="submitSelection"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                                    Save
                                    <i class="fa-save fa-solid"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="data-tables table-responsive align-middle">
                                    <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Airline</th>
                                                <th>Airports</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($employeeAirlineAirport as $airline)
                                                <tr>
                                                    <td class="text-center">{{ $airline['airline_name'] }}</td>

                                                    <td class="text-center">
                                                        @foreach ($airline['airports'] as $airport)
                                                            <span class="badge bg-secondary me-1">{{ $airport }}</span>
                                                        @endforeach
                                                        <span class="badge bg-secondary me-1 airport-badges"></span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="2" class="text-center">No data available</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    </div>


    @push('scripts')

        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            function initializeMultiSelect() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
            }

            $(document).ready(function () {
                $('.select2').select2();
                $('#designation_id').select2();
                $('#report_id').select2();
                $('#department_id').select2();
                $('#branch_id').select2();
            });

            function initDateTimePicker() {
                $(".datetimepicker-input").datetimepicker({
                    format: 'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    onChangeDateTime: function (ct, $i) {
                        var formattedDate = moment(ct).format("DD H:mm");
                        if (formattedDate !== "Invalid date") {
                            $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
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
            $('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });
            $(document).ready(function () {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

            });

        </script>

        <script>
            $(document).ready(function () {
                $('#submitSelection').on('click', function () {
                    const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs as an array
                    const selectedAirports = $('#airport-select').val(); // Get selected airport IDs as an array
                    console.log('selectedAirlines:', selectedAirlines);
                    console.log('selectedAirports:', selectedAirports);
                    if (!selectedAirlines || selectedAirlines.length === 0 || !selectedAirports || selectedAirports.length === 0) {
                        alert('Please select at least one airline and one airport.');
                        return;
                    }

                    $.ajax({
                        url: "{{ url('staff-modules-permissions-save-airlines') }}", // Laravel route
                        type: "POST",
                        data: {
                            airline_ids: selectedAirlines, // Pass airline IDs array
                            airport_ids: selectedAirports, // Pass airport IDs array
                            employee_id: "{{ $employee->id }}",
                            _token: "{{ csrf_token() }}" // CSRF token for security
                        },
                        dataType: 'json',
                        success: function (response) {
                            if (response.success) {
                                const airlineBadgesContainer = $('.airline-badges');
                                const airportBadgesContainer = $('.airport-badges');

                                airlineBadgesContainer.empty(); // Clear current airline badges
                                airportBadgesContainer.empty(); // Clear current airport badges

                                // response.airports.forEach(item => {
                                //     airlineBadgesContainer.append(
                                //         `<span class="badge bg-secondary me-1">${item.airline_name}</span>`
                                //     );

                                //     item.airports.forEach(airport => {
                                //         airportBadgesContainer.append(
                                //             `<span class="badge bg-secondary me-1">${airport}</span>`
                                //         );
                                //     });
                                // });
                                $.get('/get-flash-message', function (flasherHtml) {
                                    $('#flash-message-container').html(flasherHtml);
                                });
                                setTimeout(function () {
                                    window.location.reload();
                                }, 5000);

                                $('#airline-select').val(null).trigger('change'); // Reset airline dropdown
                                $('#airport-select').val(null).trigger('change'); // Reset airport dropdown
                                // alert(response.message); // Success message
                            } else {
                                // alert(response.message); // Error message
                            }
                        },
                        error: function (xhr) {
                            // alert('An error occurred: ' + (xhr.responseJSON.message || 'Unable to process request.'));
                        }
                    });
                });
            });

            // $(document).ready(function () {
            //     $('#submitSelection').on('click', function () {
            //         const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs
            //         const selectedAirports = $('#airport-select').val(); // Get selected airport IDs

            //         // if (!selectedAirlines || !selectedAirports) {
            //         //     alert('Please select at least one airline and one airport.');
            //         //     return;
            //         // }

            //         $.ajax({
            //             url: "{{ url('staff-modules-permissions-save-airlines') }}", // Laravel route
            //             type: "POST",
            //             data: {
            //                 airline_id: selectedAirlines,   // Pass airline IDs array
            //                 airport_ids: selectedAirports,  // Pass airport IDs array
            //                 employee_id: "{{ $employee->id }}",
            //                 _token: "{{ csrf_token() }}"   // CSRF token for security
            //             },
            //             dataType: 'json',
            //             success: function (response) {
            //                 console.log('response', response.success);
            //                 if (response.success) {
            //                     console.log('response p')
            //                     $.get('/get-flash-message', function (flasherHtml) {
            //                         $('#flash-message-container').html(flasherHtml);
            //                     });
            //                     // Update the badge list with the newly selected airlines and airports
            //                     // const updatedAirlines = response.data.airlines; // Updated airline data from the server
            //                     const updatedAirports = response.data.airports; // Updated airport data from the server

            //                     const airlineBadgesContainer = $('.airline-badges'); // Target the airline badges container
            //                     const airportBadgesContainer = $('.airport-badges'); // Target the airport badges container

            //                     airlineBadgesContainer.empty(); // Clear the current airline badges
            //                     airportBadgesContainer.empty(); // Clear the current airport badges

            //                     updatedAirlines.forEach(airline => {
            //                         airlineBadgesContainer.append(
            //                             `<span class="badge bg-secondary me-1">${airline.iata}</span>`
            //                         );
            //                     });

            //                     updatedAirports.forEach(airport => {
            //                         airportBadgesContainer.append(
            //                             `<span class="badge bg-primary me-1">${airport.name}</span>`
            //                         );
            //                     });

            //                     // Fetch flash messages (optional)


            //                     // Reset the selects
            //                     $('#airline-select').val(null).trigger('change');
            //                     $('#airport-select').val(null).trigger('change');
            //                 }
            //                 else {

            //                     $.get('/get-flash-message', function (flasherHtml) {
            //                         $('#flash-message-container').html(flasherHtml);
            //                     });
            //                 }

            //             },
            //             error: function (xhr, status, error) {
            //                 alert('An error occurred: ' + xhr.responseJSON.message);
            //             }
            //         });
            //     });
            // });

            // function fetchAirportsByAirlines() {
            //     const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs

            //     // If no airline is selected, clear the airport dropdown container
            //     if (!selectedAirlines || selectedAirlines.length === 0) {
            //         $('.airport-dropdown').html(''); // Clear existing dropdown
            //         return;
            //     }

            //     // Send AJAX request to get airports
            //     fetch('{{ url('get-airports-by-airlines') }}', {
            //         method: 'POST',
            //         headers: {
            //             'Content-Type': 'application/json',
            //             'X-CSRF-TOKEN': '{{ csrf_token() }}'
            //         },
            //         body: JSON.stringify({ airline_id: selectedAirlines })
            //     })
            //         .then(response => {
            //             if (!response.ok) throw new Error('Network response was not ok');
            //             return response.json();
            //         })
            //         .then(data => {
            //             console.log(data); // Debug the data
            //             const airportDropdownContainer = $('.airport-dropdown'); // Target container

            //             // Clear current dropdown
            //             airportDropdownContainer.html('');

            //             // Populate new dropdown
            //             if (data.airports && data.airports.length > 0) {
            //                 // Clear the container
            //                 airportDropdownContainer.html('');

            //                 // Create label and dropdown
            //                 const label = $('<label>', {
            //                     class: 'mb-0 ps-5 w-65px',
            //                     text: 'Airport',
            //                 });

            //                 const dropdown = $('<select>', {
            //                     name: 'airports_ids[]',
            //                     multiple: true,
            //                     class: 'form-select rounded multiselect h-30px',
            //                     id: 'airport-select',
            //                 });

            //                 // Add airport options
            //                 data.airports.forEach(airport => {
            //                     const option = $('<option>', {
            //                         value: airport.id,
            //                         text: `${airport.icao_code} | ${airport.iata_code}`,
            //                     });
            //                     dropdown.append(option);
            //                 });

            //                 // Append label and dropdown to the container
            //                 airportDropdownContainer.append(label);
            //                 airportDropdownContainer.append(dropdown);

            //                 // Reinitialize the multi-select plugin for the new dropdown
            //                 dropdown.multiselect({
            //                     columns: 1,
            //                     texts: {
            //                         placeholder: 'Select',
            //                         search: 'Search',
            //                     },
            //                     search: true,
            //                     selectAll: true,
            //                 });
            //             } else {
            //                 // Show a "No airports available" message
            //                 airportDropdownContainer.html('<p>No airports available</p>');
            //             }


            //         })
            //         .catch(error => console.error('Error fetching airports:', error));
            // }

            // $(document).ready(function () {
            //     $('#airline-select').select2({
            //         placeholder: "Select an airline",
            //         allowClear: true,
            //     });
            // });

            // Function to fetch airports based on selected airlines
            function fetchAirportsByAirlines() {
                const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs

                // If no airline is selected, clear the airport dropdown
                if (!selectedAirlines || selectedAirlines.length === 0) {
                    $('#airport-select').html('<option value="">Select Airport</option>'); // Reset dropdown
                    return;
                }

                // AJAX request to fetch airports
                $.ajax({
                    url: "{{ url('get-airports-by-airlines') }}",
                    type: "POST",
                    data: {
                        airline_id: selectedAirlines,
                        _token: "{{ csrf_token() }}" // CSRF token for security
                    },
                    dataType: 'json',
                    success: function (response) {
                        const airportDropdown = $('#airport-select');
                        airportDropdown.html('<option value="">Select Airport</option>'); // Reset dropdown
                        if (response.airports && response.airports.length > 0) {
                            response.airports.forEach(airport => {
                                airportDropdown.append(`<option value="${airport.id}">
                                                    ${airport.icao_code} | ${airport.iata_code}</option>`);
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching airports:', error);
                    }
                });
            }

            // Function to fetch airlines based on selected airports
            function fetchAirlinesByAirports() {
                const selectedAirports = $('#airport-select').val(); // Get selected airport IDs
                if (!selectedAirports || selectedAirports.length === 0) {
                    $('#airline-select').html('<option value="">Select Airline</option>'); // Reset dropdown
                    return;
                }

                // AJAX request to fetch airlines
                $.ajax({
                    url: "{{ url('get-airlines-by-airports') }}",
                    type: "POST",
                    data: {
                        airport_id: selectedAirports,
                        _token: "{{ csrf_token() }}" // CSRF token for security
                    },
                    dataType: 'json',
                    success: function (response) {
                        const airlineDropdown = $('#airline-select');
                        airlineDropdown.html('<option value="">Select Airline</option>'); // Reset dropdown

                        // Check if response contains airlines and populate
                        if (response.airlines && response.airlines.length > 0) {
                            response.airlines.forEach(airline => {
                                airlineDropdown.append(`<option value="${airline.id}">
                                            ${airline.iata} | ${airline.icao} | ${airline.name}
                                        </option>`);
                            });
                        } else {
                            console.warn('No airlines found for the selected airport(s).');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching airlines:', error);
                    }
                });
            }

        </script>


    @endpush
</x-default-layout>