{{-- <x-default-layout> --}}
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

<div id="flash-message-container"></div>

@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush
<div class="row">
    <div class="col-xl-12">
        <div class="card p-5">
            <div class="card-body p-0">
                <div class="row justify-content-center pb-3">
                    <!-- Airline Dropdown -->
                    <div class="col mx-2">
                        <label class="">Airline</label>
                        <div class="d-flex">
                            <!-- onchange="fetchAirportsByAirlines()" -->
                            <div class="input-group justify-content-center">
                                {{-- <select name="airline_id[]" onchange="fetchAirportsByAirlines()"
                                    class="form-select rounded multi-select multiselect" multiple id="airline-select">
                                    <!-- <option value="">Select Airline</option> -->
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}">
                                            {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select> --}}
                                <select autocomplete="off" class="input rounded" onchange="fetchAirportsByAirlines()" name="airline_id[]" data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true" id="airline-select" multiple="multiple">
                                    <option value="select-all" class="airline-option">select all</option>
                                    @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}" data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"><span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | <span>{{ $airline->icao }}</span> | {{ $airline->name }}</option>
                                    @endforeach
                                </select>

                            </div>
                        </div>
                    </div>


                    <!-- Airport Dropdown -->
                    <div class="col mx-2  ">
                        <label class="">Airport</label>
                        <div class="airport-dropdown"></div>
                        <div class="d-flex airport-dropdown-hide">
                            <div class="input-group justify-content-center">
                                <!-- onchange="fetchAirlinesByAirports()" -->
                                {{-- <select name="airport_id[]" onchange="fetchAirlinesByAirports()"
                                    class="form-select rounded multi-select multiselect" multiple id="airport-select"> --}}

                                    {{-- @foreach ($airports as $airport)
                                            <option value="{{ $airport->id }}">
                                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                                            </option>
                                        @endforeach --}}
                                    {{-- @foreach ($handlingairports as $airport)
                                        <option value="{{ $airport->id ?? '' }}">
                                            {{ $airport->iata_code ?? '' }} | {{ $airport->icao_code ?? '' }}
                                        </option>
                                    @endforeach
                                </select> --}}
                                <select class="input rounded h-25px" id="airport-select" name="airport_id[]" onchange="fetchAirlinesByAirports()" data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true" multiple="multiple">
                                    <option value="select-all">Select All</option>
                                    @foreach ($handlingairports as $codes)
                                        <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}" data-iata="{{ $codes->iata_code }}">
                                            {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col mx-2 mt-5">
                        <button type="button" id="submitSelection"
                            class="submitButton h-25px py-3 mt-3 mb-1 submitButton-green d-flex justify-content-between align-items-center float-end me-0">
                            Save
                            <i class="fa-save fa-solid"></i>
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="data-tables table-responsive align-middle">
                            <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                                id="kt_table_handling_airline_service_01">
                                <thead>
                                    <tr>
                                        <th>Airline</th>
                                        <th>Airports</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($employeeAirlineAirport as $airline)
                                        <tr>
                                            <td class="ms-15 text-center">{{ $airline['airline_name'] }}</td>

                                            <td class="text-center">
                                                @foreach ($airline['airports'] as $airport)
                                                    <span class="me-1">{{ $airport }}</span>
                                                @endforeach
                                                <span class="me-1 airport-badges"></span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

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
                    $(document).ready(function () {
                        formatselection();

});
            $('#airline-select').select2({

dropdownAutoWidth: true,
templateResult: formatAirlineOption,
templateSelection: formatAirlineOption,
//closeOnSelect: false // Allow multiple selections without closing the dropdown
});

function formatAirlineOption(option) {
if (!option.id) {
    return option.text;
}
if (option.text === "select all") {
    var $option = $('<div class="airline-option">Select All</div>');
}else{
    var $option = $(
        '<div class="airline-option">' +
        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
        option.text.split('|')[2].trim() +
        '</div>'
    );
}
return $option;
}

$('#airline-select').on('select2:select', function(e) {
const selectedValue = e.params.data.id;
const $select = $(this);
if (selectedValue === "select-all") {
    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
    $select.trigger('change');
    $select.select2("close");
}
});

$('#airline-select').on('change', function() {
const $select = $(this);
const numSelected = $select.select2('data').length;
const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;
$select.find('option[value="select-all"]').prop('selected', allSelected);
if (numSelected > 0) {
    $select.next('span.select2').find('ul').html(function() {
        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
    });
}
});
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

        // $(document).ready(function() {
        //     $('#airline-select').select2();
        //     $('.select2').select2();
        //     $('#designation_id').select2();
        //     $('#report_id').select2();
        //     $('#department_id').select2();
        //     $('#branch_id').select2();
        // });

        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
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
        $(document).ready(function() {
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


        $(document).ready(function() {
            // Initialize the first table
            if (!$.fn.DataTable.isDataTable('#kt_table_handling_airline_service_01')) {
                var staffList1 = $('#kt_table_handling_airline_service_01').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    }
                });

                $('#search-input').on('keyup', function() {
                    staffList1.search($(this).val()).draw();
                });
            }


        });
        $(document).ready(function() {
            $('#submitSelection').on('click', function() {
                const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs as an array
                const selectedAirports = $('#airport-select').val(); // Get selected airport IDs as an array
                console.log('selectedAirlines:', selectedAirlines);
                console.log('selectedAirports:', selectedAirports);
                if (!selectedAirlines || selectedAirlines.length === 0 || !selectedAirports ||
                    selectedAirports.length === 0) {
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
                    success: function(response) {
                        if (response.success) {
                            const airlineBadgesContainer = $('.airline-badges');
                            const airportBadgesContainer = $('.airport-badges');

                            airlineBadgesContainer.empty(); // Clear current airline badges
                            airportBadgesContainer.empty(); // Clear current airport badges

                            $.get('/get-flash-message', function(flasherHtml) {
                                $('#flash-message-container').html(flasherHtml);
                            });
                            setTimeout(function() {
                                window.location.reload();
                            }, 5000);

                            $('#airline-select').val(null).trigger(
                            'change'); // Reset airline dropdown
                            $('#airport-select').val(null).trigger(
                            'change'); // Reset airport dropdown
                            // alert(response.message); // Success message
                        } else {
                            // alert(response.message); // Error message
                        }
                    },
                    error: function(xhr) {
                        // alert('An error occurred: ' + (xhr.responseJSON.message || 'Unable to process request.'));
                    }
                });
            });
        });
        function fetchAirportsByAirlines() {
    console.log('fetchAirportsByAirlines() - START');
    const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs
    const airportDropdownContainer = $('.airport-dropdown'); // Target container

    $('.airport-dropdown-hide').addClass('d-none');

    // If no airline is selected, clear the airport dropdown container
    if (!selectedAirlines || selectedAirlines.length === 0) {
        console.log('No airline selected, clearing dropdown.');
        airportDropdownContainer.html(''); // Clear existing dropdown
        $('.airport-dropdown-hide').removeClass('d-none');
        formatselection();
        return;
    }

    console.log('Sending AJAX request to fetch airports.');
    $.ajax({
        url: "{{ url('get-airports-by-airlines') }}",
        type: "POST",
        data: {
            airline_id: selectedAirlines,
            _token: "{{ csrf_token() }}"
        },
        dataType: 'json',
        success: function(response) {
            console.log('AJAX response received:', response);

            // Clear and create a new select element
            airportDropdownContainer.html(''); // Clear old dropdown
            const dropdown = $(`
                <select class="input rounded h-25px" id="airport-select" name="airport_id[]"  
                        data-close-on-select="false" data-placeholder="Select Airport" 
                        data-allow-clear="true" multiple="multiple">
                </select>
            `);

            // Append "Select All" option
            dropdown.append('<option value="select-all">Select All</option>');

            // Populate airport options if available
            if (response.airports && response.airports.length > 0) {
                response.airports.forEach(airport => {
                    dropdown.append(`<option value="${airport.id}" 
                                            data-icao="${airport.icao_code}" 
                                            data-iata="${airport.iata_code || ''}">
                                            ${airport.iata_code || ''} | ${airport.icao_code}
                                     </option>`);
                });
            } else {
                console.warn('No airports found for the selected airline(s).');
                airportDropdownContainer.html('<p>No airports available</p>');
                return;
            }

            // Append the dynamically created dropdown to the container
            airportDropdownContainer.append(dropdown);

            formatselection();
            console.log('Dropdown populated and Select2 initialized.');
        },
        error: function(xhr, status, error) {
            console.error('Error fetching airports:', error);
        },
        complete: function() {
            console.log('fetchAirportsByAirlines() - END');
        }
    });
}

function formatselection() {
$('#airport-select').select2({
    dropdownAutoWidth: true,
    templateResult: formatAirportOption,
    templateSelection: formatAirportSelection,
    closeOnSelect: false
});

function formatAirportOption(option) {
    if (!option.id) {
        return option.text;
    }
    if (option.text === "Select All") {
        return $('<div class="airport-option">Select All</div>');
    } else {
        return $(
            '<div class="airport-option">' +
            '<span class="airport-option-icao">' + (option.element.dataset.iata|| ' ') + '</span> | ' +
            '<span class="airport-option-iata">' + option.element.dataset.icao + '</span>' +
            '</div>'
        );
    }
}


function formatAirportSelection(option) {
    if (!option.id) {
        return option.text;
    }
    if (option.text === "Select All") {
        return "Select All";
    } else {
        return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
    }
}


$('#airport-select').on('select2:select', function (e) {
    const selectedValue = e.params.data.id;
    const $select = $(this);
    if (selectedValue === "select-all") {

        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
        $select.trigger('change');
        $select.select2("close");
    }
});

$('#airport-select').on('change', function () {
    const $select = $(this);
    const numSelected = $select.select2('data').length;
    const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;

    $select.find('option[value="select-all"]').prop('selected', allSelected);

    if (numSelected > 1) {
        $select.next('span.select2').find('ul').html(function () {
            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
        });
    }
});
}


        // function fetchAirportsByAirlines() {
        //     const selectedAirlines = $('#airline-select').val(); // Get selected airline IDs
        //     $('.airport-dropdown-hide').addClass('d-none');
        //     // If no airline is selected, clear the airport dropdown container
        //     if (!selectedAirlines || selectedAirlines.length === 0) {
        //         $('.airport-dropdown').html(''); // Clear existing dropdown
        //         $('.airport-dropdown-hide').removeClass('d-none');
        //         return;
        //     }

        //     // Send AJAX request to get airports
        //     fetch('{{ url('get-airports-by-airlines') }}', {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
        //             },
        //             body: JSON.stringify({
        //                 airline_id: selectedAirlines
        //             })
        //         })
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
        //                 // const label = $('<label>', {
        //                 //     class: 'mb-0 ps-5 w-65px',
        //                 //     text: 'Airport',
        //                 // });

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
        //                 // airportDropdownContainer.append(label);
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

        function fetchAirlinesByAirports() {
    console.log('fetchAirlinesByAirports() - START');
    const selectedAirports = $('#airport-select').val(); // Get selected airport IDs
    console.log('selectedAirports:', selectedAirports);

    if (!selectedAirports || selectedAirports.length === 0) {
        console.log('No airport selected, clearing dropdown.');
        $('#airline-select').html('<option value="">Select Airline</option>').trigger('change'); // Reset dropdown
        return;
    }

    console.log('Sending AJAX request to fetch airlines.');
    $.ajax({
        url: "{{ url('get-airlines-by-airports') }}",
        type: "POST",
        data: {
            airport_id: selectedAirports,
            _token: "{{ csrf_token() }}"
        },
        dataType: 'json',
        success: function(response) {
            console.log('AJAX response received:', response);
            const airlineDropdown = $('#airline-select');

            airlineDropdown.empty(); // Clear old options
            airlineDropdown.append('<option value="select-all" class="airline-option">Select All</option>'); // Add "Select All"

            if (response.airlines && response.airlines.length > 0) {
                console.log('Populating airline dropdown.');
                response.airlines.forEach(airline => {
                    airlineDropdown.append(`<option value="${airline.id}" class="airline-option" 
                                                data-icao="${airline.icao}" 
                                                data-iata="${airline.iata || ''}">
                                                ${airline.iata || ''} | ${airline.icao} | ${airline.name}
                                            </option>`);
                });
            } else {
                console.warn('No airlines found for the selected airport(s).');
            }

            // **Reinitialize Select2** after modifying dropdown
            airlineDropdown.select2();  
        },
        error: function(xhr, status, error) {
            console.error('Error fetching airlines:', error);
        },
        complete: function() {
            console.log('fetchAirlinesByAirports() - END');
        }
    });
}
        // function fetchAirlinesByAirports() {
        //     console.log('fetchAirlinesByAirports() - START');
        //     const selectedAirports = $('#airport-select').val(); // Get selected airport IDs
        //     console.log('selectedAirports:', selectedAirports);
        //     if (!selectedAirports || selectedAirports.length === 0) {
        //         console.log('No airport selected, clearing dropdown.');
        //         $('#airline-select').html('<option value="">Select Airline</option>'); // Reset dropdown
        //         return;
        //     }

        //     // AJAX request to fetch airlines
        //     console.log('Sending AJAX request to fetch airlines.');
        //     $.ajax({
        //         url: "{{ url('get-airlines-by-airports') }}",
        //         type: "POST",
        //         data: {
        //             airport_id: selectedAirports,
        //             _token: "{{ csrf_token() }}" // CSRF token for security
        //         },
        //         dataType: 'json',
        //         success: function(response) {
        //             console.log('AJAX response received:', response);
        //             const airlineDropdown = $('#airline-select');
        //             airlineDropdown.html('<option value="">Select Airline</option>'); // Reset dropdown

        //             // Check if response contains airlines and populate
        //             if (response.airlines && response.airlines.length > 0) {
        //                 console.log('Populating airline dropdown.');
        //                 response.airlines.forEach(airline => {
        //                     airlineDropdown.append(`<option value="${airline.id}">
        //                                                 ${airline.iata} | ${airline.icao} | ${airline.name}
        //                                             </option>`);
        //                 });
        //             } else {
        //                 console.warn('No airlines found for the selected airport(s).');
        //             }
        //         },
        //         error: function(xhr, status, error) {
        //             console.error('Error fetching airlines:', error);
        //         },
        //         complete: function() {
        //             console.log('fetchAirlinesByAirports() - END');
        //         }
        //     });
        // }
    </script>
@endpush
{{-- </x-default-layout> --}}
