<x-default-layout>

    @section('title')
    Airline Setting
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>

    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airline Details</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{asset('multiselect/jquery.multiselect.css')}}" rel="stylesheet" />


    <ul class="nav nav-tabs nav-line-tabs" id="airport-filter" role="tablist" style="border-bottom: none;">
        <div class="d-flex w-50">
            @foreach ($handling_airports as $index => $handling_airport)
            <span role="presentation" class="mr-3 nav-item-inner ms-1">
                <a role="tab" aria-selected="{{ $index == 0 ? 'true' : 'false' }}" href="javascript:void(0)"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0  filter-anchor airport-tab {{ $index == 0 ? 'active' : '' }}"
                    data-airport-id="{{ $handling_airport->id }}" data-airline-id="{{ $airline->id }}"
                    id="airport-tab-{{ $handling_airport->id }}">
                    {{ $handling_airport->iata_code }}
                </a>
            </span>
            @endforeach
        </div>
    </ul>


    <div class="tab-content mt-4" id="airport-fields">
        <div class="airport-form ">
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group mb-3">
                        <label for="delay-tolerance">Delay Tolerance (In Minutes)</label>
                        <input type="number" class="input rounded h-25px" id="delay-tolerance" placeholder="Enter delay tolerance">
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group mb-3">
                        <label for="flight-no-not-parse">Flight No not to parse (Flight numbers)</label>
                        <select class="input rounded h-25px" id="flight-no-not-parse" multiple="multiple"></select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group mb-3">
                        <label for="delay-codes">Delay Codes</label>
                        <select class="input rounded h-25px" id="delay-codes">
                            <option value="Alpha">Alpha</option>
                            <option value="Numeric">Numeric</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="form-group mb-3">
                        <label for="delay-codes">Flight auto created by</label>
                        <select class="input rounded h-25px" id="flight_auto_created_by" name="flight_auto_created_by"
                            multiple="multiple">
                            <option value="MVT">MVT</option>
                            <option value="LDM">LDM</option>
                            <option value="CPM">CPM</option>
                            <option value="PSM">PSM</option>
                            <option value="PTM">PTM</option>
                            <option value="PAL">PAL</option>
                            <option value="CAL">CAL</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="data-table table-responsive align-middle">
    <!-- First Class Section -->
    <h4>
        <label>
            <input type="checkbox" name="first_class_enabled" class="cabin-checkbox" id="firstClassCheckbox">
            First Class
        </label>
    </h4>
    <table class="table align-middle w-100 tableStandard">
        <thead class="text-center">
            <tr>
                <th class="px-5" nowrap="nowrap">Category</th>
                <th class="px-5">Symbol</th>
                <th class="px-5">Actions</th>
            </tr>
        </thead>
        <tbody id="firstClassRows">
            <tr class="dynamicRow">
                <td>
                    <select name="category_first_class[]" autocomplete="off" class="input rounded h-25px">
                        <option value="">Not Applicable</option>
                        <option value="L/H">Long Haul</option>
                        <option value="S/H">Short Haul</option>
                        <option value="M/H">Mid Haul</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="symbol_first_class[]" class="input rounded h-25px">
                </td>
                <td>
                    <button class="button bg-transparent border-0 addRow" data-class="firstClassRows" type="button">
                        +
                    </button>
                    <button class="button bg-transparent border-0 removeRow" type="button">
                        -
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Business Class Section -->
    <h4>
        <label>
            <input type="checkbox" name="business_class_enabled" class="cabin-checkbox" id="businessClassCheckbox">
            Business Class
        </label>
    </h4>
    <table class="table align-middle w-100 tableStandard">
        <thead class="text-center">
            <tr>
                <th class="px-5" nowrap="nowrap">Category</th>
                <th class="px-5">Symbol</th>
                <th class="px-5">Actions</th>
            </tr>
        </thead>
        <tbody id="businessClassRows">
            <tr class="dynamicRow">
                <td>
                    <select name="category_business_class[]" autocomplete="off" class="input rounded h-25px">
                        <option value="">Not Applicable</option>
                        <option value="L/H">Long Haul</option>
                        <option value="S/H">Short Haul</option>
                        <option value="M/H">Mid Haul</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="symbol_business_class[]" class="input rounded h-25px">
                </td>
                <td>
                    <button class="button bg-transparent border-0 addRow" data-class="businessClassRows" type="button">
                        +
                    </button>
                    <button class="button bg-transparent border-0 removeRow" type="button">
                        -
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Economy Class Section -->
    <h4>
        <label>
            <input type="checkbox" name="economy_class_enabled" class="cabin-checkbox" id="economyClassCheckbox">
            Economy Class
        </label>
    </h4>
    <table class="table align-middle w-100 tableStandard">
        <thead class="text-center">
            <tr>
                <th class="px-5" nowrap="nowrap">Category</th>
                <th class="px-5">Symbol</th>
                <th class="px-5">Actions</th>
            </tr>
        </thead>
        <tbody id="economyClassRows">
            <tr class="dynamicRow">
                <td>
                    <select name="category_economy_class[]" autocomplete="off" class="input rounded h-25px">
                        <option value="">Not Applicable</option>
                        <option value="L/H">Long Haul</option>
                        <option value="S/H">Short Haul</option>
                        <option value="M/H">Mid Haul</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="symbol_economy_class[]" class="input rounded h-25px">
                </td>
                <td>
                    <button class="button bg-transparent border-0 addRow" data-class="economyClassRows" type="button">
                        +
                    </button>
                    <button class="button bg-transparent border-0 removeRow" type="button">
                        -
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Premium Economy Class Section -->
    <h4>
        <label>
            <input type="checkbox" name="premium_economy_enabled" class="cabin-checkbox" id="premiumEconomyCheckbox">
            Premium Economy
        </label>
    </h4>
    <table class="table align-middle w-100 tableStandard">
        <thead class="text-center">
            <tr>
                <th class="px-5" nowrap="nowrap">Category</th>
                <th class="px-5">Symbol</th>
                <th class="px-5">Actions</th>
            </tr>
        </thead>
        <tbody id="premiumEconomyRows">
            <tr class="dynamicRow">
                <td>
                    <select name="category_premium_economy[]" autocomplete="off" class="input rounded h-25px">
                        <option value="">Not Applicable</option>
                        <option value="L/H">Long Haul</option>
                        <option value="S/H">Short Haul</option>
                        <option value="M/H">Mid Haul</option>
                    </select>
                </td>
                <td>
                    <input type="text" name="symbol_premium_economy[]" class="input rounded h-25px">
                </td>
                <td>
                    <button class="button bg-transparent border-0 addRow" data-class="premiumEconomyRows" type="button">
                        +
                    </button>
                    <button class="button bg-transparent border-0 removeRow" type="button">
                        -
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>




            <!-- Save Changes Button -->
            <button id="save-changes" class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1">Save Changes <i class="fa-save fa-solid"></i></button>
        </div>
    </div>
    @push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- <script src="{{ asset('vendor/flasher/flasher.min.js') }}"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/@flasher/flasher@1.1.1/dist/flasher.min.js"></script>
    <script src="{{asset('multiselect/jquery.multiselect.js')}}"></script>




    <script>
        $(document).ready(function() {

            // Initialize Select2 for flight numbers (with tags)
            $('#flight-no-not-parse').select2({
                tags: true, // Enable tagging
                tokenSeparators: [',', ' '], // Allow comma and space as separators
                placeholder: 'Enter flight numbers',
                width: '100%'
            });

            $('#flight_auto_created_by').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });

            // Automatically trigger click event on the first tab to make it active by default
            var firstAirportTab = $('.airport-tab').first();
            firstAirportTab.addClass('active'); // Mark the first tab as active
            var firstAirportId = firstAirportTab.data('airport-id');
            var firstAirlineId = firstAirportTab.data('airline-id');

            // Fetch data for the first airport by default on page load
            fetchAirportFields(firstAirportId, firstAirlineId);

            // Handle the click event on airport tabs
            $('.airport-tab').on('click', function() {
                // Remove active class from all tabs
                $('.airport-tab').removeClass('active');

                // Add active class to the clicked tab
                $(this).addClass('active');

                var airportId = $(this).data('airport-id');
                var airlineId = $(this).data('airline-id');

                // Fetch data from the backend for the selected tab (airport)
                fetchAirportFields(airportId, airlineId);
            });

            // Fetch the fields from the database for the selected airport and airline
            function fetchAirportFields(airportId, airlineId) {
                $.ajax({
                    url: '/get-airport-settings', // Update this URL as needed for your route
                    type: 'GET',
                    data: {
                        airport_id: airportId,
                        airline_id: airlineId
                    },
                    success: function(response) {
                        // Populate the fields with the data from the server
                        $('#delay-tolerance').val(response.delay_tolerance);

                        // Split flight_numbers into an array
                        var flightNumbersArray = response.flight_numbers ? response.flight_numbers
                            .split(',') : [];

                        // Clear existing tags and add new ones for flight numbers
                        $('#flight-no-not-parse').empty();
                        flightNumbersArray.forEach(function(flightNumber) {
                            var newOption = new Option(flightNumber, flightNumber, true, true);
                            $('#flight-no-not-parse').append(newOption).trigger('change');
                        });

                        $('#delay-codes').val(response.delay_codes);

                        // Populate the 'Flight auto created by' field
                        if (response.flight_auto_created_by) {
                            var autoCreatedByArray = response.flight_auto_created_by.split(',');
                            $('#flight_auto_created_by').val(autoCreatedByArray).multiselect(
                                'reload'); // Update the multi-select with saved values
                        } else {
                            $('#flight_auto_created_by').val([]).multiselect(
                                'reload'); // Clear if no data
                        }
                    },

                    error: function(xhr) {
                        console.error("Error fetching airport fields:", xhr.responseText);
                    }
                });
            }

            // Handle the form submission (Save Changes)
            $('#save-changes').on('click', function() {
                var airportId = $('.airport-tab.active').data('airport-id');
                var airlineId = $('.airport-tab.active').data('airline-id');

                var delayTolerance = $('#delay-tolerance').val();
                var flightNumbers = $('#flight-no-not-parse').val();
                var delayCodes = $('#delay-codes').val();
                var flightAutoCreatedBy = $('#flight_auto_created_by').val(); // New field

                var flightNumbersString = flightNumbers.join(',');

                if (!airportId || !airlineId || !delayTolerance || !flightNumbersString || !delayCodes || !
                    flightAutoCreatedBy) {
                    alert('Please fill in all fields.');
                    return;
                }

                // Make an AJAX request to save the data
                $.ajax({
                    url: '/save-airport-fields',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        airport_id: airportId,
                        airline_id: airlineId,
                        delay_tolerance: delayTolerance,
                        flight_numbers: flightNumbersString,
                        delay_codes: delayCodes,
                        flight_auto_created_by: flightAutoCreatedBy.join(
                            ','), // Convert to comma-separated string
                    },
                    success: function(response) {
                        if (response.success) {
                            $.get('/get-flash-message', function(flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error("Error saving changes:", xhr.responseText);
                        alert('Error saving changes.');
                    }
                });
            });


        });
    </script>

    <script>
        $(document).ready(function() {
            function initializePickers(row) {
                row.find('.calenderdate').datetimepicker({
                    format: 'Y-m-d',
                    timepicker: false,
                    datepicker: true,
                    todayButton: true
                });


                row.find(".fromField").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
                row.find(".toField").flatpickr({
                    enableTime: true,
                    noCalendar: true,
                    dateFormat: "H:i",
                    time_24hr: true
                });
            }


            initializePickers($('.dynamicRow:first'));


            $(document).ready(function() {
                // Handle the add row functionality
                $(document).on('click', '.addRow', function() {
                    var cabinClass = $(this).data('class'); // Get the cabin class (e.g., firstClassRows)
                    var clonedRow = $('#' + cabinClass + ' .dynamicRow:first').clone(); // Clone the first row
                    clonedRow.find('input').val(''); // Clear the input values
                    clonedRow.find('select').prop('selectedIndex', 0); // Reset the dropdown
                    $('#' + cabinClass).append(clonedRow); // Append the cloned row to the respective cabin
                });

                // Handle the remove row functionality
                $(document).on('click', '.removeRow', function() {
                    if ($(this).closest('tbody').find('.dynamicRow').length > 1) {
                        $(this).closest('.dynamicRow').remove(); // Remove the row if there's more than one
                    }
                });
            });


            $(document).on('change', '#dynamicRows .shiftDropdown', function() {
                var selectedOption = $(this).find('option:selected');
                var startTime = selectedOption.data('start');
                var endTime = selectedOption.data('end');
                var row = $(this).closest('.dynamicRow');
                row.find('.fromField').val(startTime);
                row.find('.toField').val(endTime);
            });
        });
    </script>


    @endpush

</x-default-layout>