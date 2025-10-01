<x-default-layout>
    <style>
        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 3px !important;
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }

        div.dataTables_wrapper div.dataTables_length {
            padding-right: 1.25rem !important
        }
    </style>
    @section('title')
        Flight Numbers
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>

    @push('styles')
        <style>
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep w-200px">Flight Numbers</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">

        <form id="FlightNumberFilterForm">
            <div class="card-body py-3 px-5">

                <div class="row ">
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">Airline</label>
                        <select autocomplete="off" class="input rounded" name="airlines_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airline" data-allow-clear="true"
                            id="fil_airline_id" multiple="multiple">
                            <option value="select-all" class="airline-option">select all</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" class="airline-option"
                                    data-icao="{{ $airline->icao }}"
                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                    <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 mt-4">
                        <div>
                            <label class="mb-0 ms-2">Type</label>
                        </div>
                        <select class="input rounded h-25px type" id="type" name="type">
                            <option value="all"> All </option>
                            <option value="departure"> Departure </option>
                            <option value="arrival"> Arrival </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">

                <div class=" mt-2 d-flex justify-content-end">
                    <button type="button" id="FilReset"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="nkv37y">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                        Search
                        <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <div class="row mt-3">
        @can('Flight Numbers Create')
            <div class="col-lg-4 ps-10">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addFlightNumberButton"><span
                        class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>Add New Flight No
                </button>
            </div>
        @endcan
        <div class="col mt-1">
            <div class="d-flex justify-content-end exportBtns me-5">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row align-items-center my-2">
        <div class="col-sm-5 d-flex align-items-center ps-9">
            <input class="border border-1 ms-1 mt-n1 border-black select-all-checkbox h-15px w-15px" flight-for="Live"
                type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
            <label class="fs-5 mt-n2" for="selectAllFNCheckbox">Select All</label>
            @can('Flight Numbers Delete')
                <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px" id="deleteAllCheckedFN">Delete
                    selected flight numbers</button>
            @endcan

        </div>
        <div class="col pe-8">
            <div class="d-flex justify-content-end">
                <label class="w-100px pt-1">Flight Type</label>
                <select name="flight_type" id="FlightTypeApply" class="w-150px input rounded h-30px ms-lg-2">
                    <option value="" selected>Select</option>
                    @foreach ($flighttypes as $flighttype)
                        <option value="{{ $flighttype->id }}">{{ $flighttype->code }}</option>
                    @endforeach
                </select>
                <button type="button" class="ms-lg-2 btn btn-primary btn-sm apply-selected-btn"
                    id="FlightTypeApplyBtn">Apply</button>
            </div>
        </div>
    </div>
    <div>
        <table class="table tableStandard table-bordered border-dark mt-0 align-middle" id="flightNumberTable">
            <thead class="text-center">
                <tr>
                    <th class="px-0 align-middle">Sel</th>
                    <th class="px-5 align-middle">No.</th>
                    <th class="px-5 align-middle">Airline</th>
                    <th class="px-5 align-middle">Flight Number</th>
                    <th class="px-5 align-middle">Flight Type</th>
                    <th class="px-5 align-middle">Call Sign</th>
                    <th class="px-5 align-middle">Departure Airport</th>
                    <th class="px-5 align-middle">Arrival Airport</th>
                    <th class="px-5 align-middle">Direction</th>
                    <th class="px-5 align-middle">Duration</th>
                    <th class="px-5 align-middle">Distance (km)</th>
                    <th class="px-5 align-middle">Actions</th>
                </tr>
            </thead>
        </table>
    </div>

    <!-- Flight Number Add Begin-->
    <div class="modal fade" id="addFlightNumberModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Flight Number
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="addFlightNumberForm">
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="airline_id">Airline</label>

                                <div class="input-group w-325px">
                                    {{-- <select class="fs-8 h-25px input rounded airline_field" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="airline_id" name="airline_id" required>
                                        <option value="">Select</option>
                                        @foreach ($airlines ?? [] as $airline)
                                            <option value="{{ $airline->id }}">{{!empty($airline->iata) ? $airline->iata : ""}} | {{!empty($airline->icao) ? $airline->icao : ""}} | {{ $airline->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    <select class="input rounded h-25px" id="airline_id" name="airline_id">
                                        <option value="" selected disabled>Select airline</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                                data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                                {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="flight_number">Flight Number</label>
                                <div class="input-group w-325px">
                                    <input name="flight_number" id="flight_number" class="input rounded" required />
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="direction">Direction</label>
                                <div class="input-group w-325px">
                                    <select name="direction" id="direction" class="input rounded" required>
                                        <option value="">Select Direction</option>
                                        <option value="In Bound">In-Bound</option>
                                        <option value="Out Bound">Out-Bound</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Departure Airport Dropdown -->
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="departure_airport">Departure Airport</label>
                                <div class="input-group w-325px">
                                    <select class="fs-8 h-25px input rounded" data-control="select2"
                                        data-close-on-select="true" data-placeholder="Select" id="departure_airport"
                                        name="departure_airport" required></select>
                                </div>
                            </div>

                            <!-- Arrival Airport Dropdown -->
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="arrival_airport">Arrival Airport</label>
                                <div class="input-group w-325px">
                                    <select class="fs-8 h-25px input rounded" data-control="select2"
                                        data-close-on-select="true" data-placeholder="Select" id="arrival_airport"
                                        name="arrival_airport" required></select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="distance">Distance (km)</label>
                                <div class="input-group w-325px">
                                    <input type="number" name="distance" id="distance" class="input rounded" />
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-125px" for="flight_type_id">Flight Type</label>
                                <div class="input-group w-325px">
                                    <select class=" fs-8 h-25px input rounded" id="flight_type_id"
                                        name="flight_type_id">
                                        <option value="">Select</option>

                                        @foreach ($flighttypes ?? [] as $flighttype)
                                            <option value="{{ $flighttype->id }}"> {{ $flighttype->code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex">
                                <div class="w-125px">

                                </div>
                                <p class="text-danger fs-7 w-325px ps-2 mt-2">*Note that the
                                    distance is calculated based on latitude and longitude points at
                                    airports and may not be precised</p>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Flight Number Add End-->

    <!-- Edit Flight Number Begin -->
    <div class="modal fade" id="editFlightNumberModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
        tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">Edit
                        Flight Number
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="updateFlightNumberForm">
                    <div class="modal-body py-2" id="editFlightNumberForm">

                    </div>
                    <div class="modal-footer">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                            Changes<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Edit Flight Number End -->

    @php
        $h_airports = $handling_airports->pluck('id')->toArray();
        $non_handling_airports = $airports->filter(function ($records) use ($h_airports) {
            return !in_array($records->id, $h_airports);
        });
    @endphp

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#airline_id').select2({
                    // minimumResultsForSearch: Infinity,
                    dropdownParent: $('#addFlightNumberModal'),
                    dropdownAutoWidth: true,
                    templateResult: formatOption, // Customize option appearance
                    templateSelection: formatSelection // Customize selected item
                });

                $('#flight_type_id').select2({
                    // minimumResultsForSearch: Infinity,
                    dropdownParent: $('#addFlightNumberModal'),
                    dropdownAutoWidth: true,

                });

                // Format options with minimized spacing
                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return $(
                        `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
                    );
                }

                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }
            });


            $('#fil_airline_id').select2({
                dropdownAutoWidth: true,
                templateResult: formatAirlineOption,
                templateSelection: formatAirlineOption,
                closeOnSelect: false
            });

            function formatAirlineOption(option) {
                if (!option.id) {
                    return option.text;
                }
                if (option.text === "select all") {
                    var $option = $('<div class="airline-option">Select All</div>');
                } else {
                    var $option = $(
                        '<div class="airline-option">' +
                        '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                        '</span> | ' +
                        '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                        option.text.split('|')[2].trim() +
                        '</div>'
                    );
                }
                return $option;
            }

            $('#fil_airline_id').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                    console.log(selectedValue)
                }
            });

            $('#fil_airline_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
            });

            $("#addFlightNumberModal").on("show.bs.modal", function() {
                $('#addFlightNumberForm')[0].reset();
                $('#airline_id').val('').trigger('change');
                $('#direction').val('').trigger('change');
                $('#departure_airport').val('').trigger('change');
                $('#arrival_airport').val('').trigger('change');
                $('#flight_type_id').val('').trigger('change');
            })

            $(document).ready(function() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                var flightNumberTable = null;

                function DatatableIntialize() {
                    flightNumberTable = $('#flightNumberTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        reportName: "Export Airline Handling Airports",
                        pageLength: 500,
                        dom: 'lfrtip',
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Flight-Numbers",
                                filename: 'Flight-Numbers_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "Flight-Numbers"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Flight-Numbers",
                                orientation: 'landscape',
                                pageSize: 'A2',
                                customize: (doc) => {
                                    doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                    doc.content[1].layout = {
                                        hLineWidth: () => 0.5,
                                        vLineWidth: () => 0.1,
                                        paddingLeft: () => 4,
                                        paddingRight: () => 4
                                    };
                                }
                            },
                            {
                                extend: 'copyHtml5', // Add Copy Button
                                text: 'Copy to Clipboard', // Customize button text
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            }
                        ],
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        fixedHeader: true,
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 4
                        },
                        info: true,
                        language: {
                            info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                            infoEmpty: "No Flights Available",
                            infoFiltered: "(filtered from _MAX_ total flights)"
                        },
                        ajax: {
                            url: "{{ route('admin.admin-flight-number.index') }}",
                            data: function(d) {
                                d.airline_id = $('#fil_airline_id').val();
                                d.type = $('#type').val();
                            }
                        },
                        "columns": [{
                                data: 'sel',
                                class: 'w-12',
                                searchable: false,
                                sortable: false
                            },
                            {
                                data: 'DT_RowIndex',
                                searchable: false
                            },
                            {
                                data: 'airline_name',
                                class: 'text-nowrap'

                            },
                            {
                                data: 'flight_info',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'flight_type',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'call_sign',
                                class: 'text-nowrap'
                            },
                            {

                                data: 'departure_airport',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'arrival_airport',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'bound',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'duration',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'distance',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'actions',
                                class: 'text-nowrap'
                            },
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                        initComplete: function() {
                            const $tableWrapper = $('#flightNumberTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        }
                    });
                }


                // Export to CSV
                $('.exportCsv').on('click', function() {
                    flightNumberTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    flightNumberTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    flightNumberTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    flightNumberTable.button('.buttons-copy').trigger();
                });
                $('#searchFlightNumber').on('keyup', function() {
                    var searchText = $(this).val();
                    flightNumberTable.search(searchText).draw();
                });

                DatatableIntialize();

                // FIlter Form Submit

                $(document).on('submit', '#FlightNumberFilterForm', function(e) {
                    e.preventDefault();

                    if ($.fn.DataTable.isDataTable('#flightNumberTable')) {
                        $('#flightNumberTable').DataTable().destroy();
                        $('#flightNumberTable tbody').empty();
                    }

                    DatatableIntialize();

                });

                $(document).on('click', '#FilReset', function() {
                    $('#FlightNumberFilterForm')[0].reset();
                    $('#fil_airline_id').val('').trigger('change');

                    if ($.fn.DataTable.isDataTable('#flightNumberTable')) {
                        let table = $('#flightNumberTable').DataTable();
                        table.destroy();
                        $('#flightNumberTable tbody').empty();

                    }

                });

                $(document).on('click', '#addFlightNumberButton', function() {
                    $("#addFlightNumberModal").modal('show');
                });

                function formatOption(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return $(
                        `<div style="display: grid; grid-template-columns: 25px 5px 35px 5px 2fr; gap: 6px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
                    );
                }

                // Format the selected option
                function formatSelection(option) {
                    if (!option.id) return option.text; // For placeholder
                    const iata = $(option.element).data('iata');
                    const icao = $(option.element).data('icao');
                    const name = $(option.element).data('name');

                    return `${iata} | ${icao} | ${name}`;
                }

                $(document).on('change', '#direction', function() {
                    var direction = $(this).val();
                    var handling_airports = @json($handling_airports);
                    var airports = @json($non_handling_airports);
                    $("#departure_airport").empty();
                    $("#arrival_airport").empty();

                    $("#departure_airport").append('<option value="">Select</option>');
                    $("#arrival_airport").append('<option value="">Select</option>');
                    if (direction == "In Bound") {
                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' +
                                airport.name;
                            $("#departure_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });

                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' +
                                airport.name;
                            $("#arrival_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '"  value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });
                    } else {
                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' +
                                airport.name;
                            $("#departure_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });

                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.icao_code + ' | ' + airport.iata_code + ' | ' +
                                airport.name;
                            $("#arrival_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });
                    }

                    $('#addFlightNumberForm [data-control="select2"]').select2({
                        dropdownParent: "#addFlightNumberModal",
                        dropdownAutoWidth: true,
                        templateResult: formatOption, // Customize option appearance
                        templateSelection: formatSelection // Customize selected item
                    });
                });

                $(document).on("change", "#departure_airport,#arrival_airport", function() {
                    var departure_airport = $("#departure_airport").val();
                    var arrival_airport = $("#arrival_airport").val();
                    var airports = @json($airports);
                    // Filter airports for matching departure airport ID
                    var dep_air = airports.filter(function(airport) {
                        return airport.id ==
                            departure_airport; // Match departure_airport with airport id
                    });

                    // Filter airports for matching arrival airport ID
                    var arr_air = airports.filter(function(airport) {
                        return airport.id == arrival_airport; // Match arrival_airport with airport id
                    });

                    if (dep_air.length > 0 && arr_air.length > 0) {
                        var dep_lat = dep_air[0].latitude;
                        var dep_long = dep_air[0].longitude;

                        var arr_lat = arr_air[0].latitude;
                        var arr_long = arr_air[0].longitude;
                        var distance = calculateDistance(dep_lat, dep_long, arr_lat, arr_long);
                        $("#distance").val(distance);
                    }
                });

                function calculateDistance(lat1, lon1, lat2, lon2) {
                    var R = 6371;
                    var dLat = (lat2 - lat1) * (Math.PI / 180);
                    var dLon = (lon2 - lon1) * (Math.PI / 180);
                    var a =
                        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                        Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) *
                        Math.sin(dLon / 2) * Math.sin(dLon / 2);
                    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    var distance = R * c;

                    distance = Math.round(distance);
                    return distance;
                }

                $(document).on('click', '.deleteFlightNumber', function() {
                    var Id = $(this).attr('data-id');
                    var result = confirm("Are you sure you want to delete this flight number?");

                    if (result) {
                        $.ajax({
                            url: "{{ route('admin.airline.flight-number.delete', ['id' => ':Id']) }}"
                                .replace(':Id', Id),
                            type: 'DELETE',
                            data: {
                                module: "Operation",

                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    flightNumberTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                $('#flash-message-container').html(xhr.responseJSON.flasher);
                            }

                        });
                    }

                });

                //Bulk Delete Begin
                $('#selectAllFNCheckbox').on('change', function() {
                    var isChecked = $(this).prop('checked');
                    $('input[class^="select-fn-checkbox"]').prop('checked', isChecked);
                });

                $(document).on('change', '.select-fn-checkbox', function() {
                    if ($('.select-fn-checkbox:checked').length === $('.select-fn-checkbox').length) {
                        $("#selectAllFNCheckbox").prop('checked', true);
                    } else {
                        $("#selectAllFNCheckbox").prop('checked', false);
                    }
                });

                $('#deleteAllCheckedFN').on('click', function() {
                    var selectedIds = [];

                    $('input[class^="select-fn-checkbox"]:checked').each(function() {
                        selectedIds.push($(this).val());
                    });

                    if (selectedIds.length === 0) {
                        alert('Please select at least one flight number to delete');
                        return;
                    }
                    var result = confirm("Are you sure you want to delete selected flight numbers?");

                    if (result) {
                        $.ajax({
                            url: "{{ route('admin.airline.flight-number.delete_selected') }}",
                            type: 'DELETE',
                            data: {
                                ids: selectedIds,
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    flightNumberTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                $('#flash-message-container').html(xhr.responseJSON.flasher);
                            }
                        });
                    }
                });

                // Apply Select Flight Type To Selected Flight Number Work Here
                $('#FlightTypeApplyBtn').on('click', function() {
                    var selectedIds = [];
                    var FlightTypeId = $('#FlightTypeApply').val();

                    $('input[class^="select-fn-checkbox"]:checked').each(function() {
                        selectedIds.push($(this).val());
                    });

                    if (selectedIds.length === 0) {
                        alert('Please select at least one flight number to delete');
                        return;
                    }
                    if (FlightTypeId == "") {
                        alert('Please select at least one flight Type');
                        return;
                    }


                    $.ajax({
                        url: "{{ route('admin.airline.flight-number.flight_type_update') }}",
                        type: 'POST',
                        data: {
                            ids: selectedIds,
                            FlightTypeId: FlightTypeId,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                flightNumberTable.ajax.reload();
                                $('#selectAllFNCheckbox').prop('checked', false)
                                $('#FlightTypeApply').val('')
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    });

                });
                //Bulk Delete End

                $(document).on("submit", '#addFlightNumberForm', function(e) {
                    e.preventDefault();
                    var flag = true;
                    var flight_type_id = $("#flight_type_id").val();
                    var flight_type_name = $("#flight_type_name").val() ?? "";
                    var flight_type_code = $("#flight_type_code").val() ?? "";
                    var airline_id = $("#airline_id").val();
                    var flight_number = $("#flight_number").val();
                    var direction = $("#direction").val();
                    var departure_airport = $("#departure_airport").val();
                    var arrival_airport = $("#arrival_airport").val();
                    var distance = $("#distance").val();

                    if (airline_id == "") {
                        flag = false;
                        $.get('/get-flash-message', function(flasherHtml) {
                            $('#flash-message-container').html('Airline is required');
                        });

                    }

                    if (flight_number == "") {
                        flag = false;
                        $('#flash-message-container').html('Flight number is required');
                        // $('#flash-message-container').html('Airline is required');
                        // toastr.error("", "Flight number is required.", '');
                    }

                    if (direction == "") {
                        flag = false;
                        toastr.error("", "Direction is required.", '');
                    }

                    if (departure_airport == "") {
                        flag = false;
                        toastr.error("", "Departure airport is required.", '');
                    }

                    if (arrival_airport == "") {
                        flag = false;
                        toastr.error("", "Arrival airport is required.", '');
                    }

                    if (flag == true) {
                        var requestData = {
                            module: "Operation",
                            airline_id: airline_id,
                            departure_airport_id: departure_airport,
                            arrival_airport_id: arrival_airport,
                            flight_type_id: flight_type_id,
                            flight_type_name: flight_type_name,
                            flight_type_code: flight_type_code,
                            bound: direction,
                            flight_number: flight_number,
                            distance: distance,
                            _token: "{{ csrf_token() }}",
                        };
                        $.ajax({
                            url: "{{ route('admin.airline.flightnum-add') }}",
                            method: 'POST',
                            data: requestData,
                            success: function(response) {
                                if (response.success) {
                                    $("#addFlightNumberModal").modal('hide');
                                    $("#addFlightNumberForm")[0].reset();
                                    $('#flash-message-container').html(response.flasher);
                                    flightNumberTable.ajax.reload();
                                }

                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                    xhr
                                    .responseJSON.message : "Failed to remove flight";
                                toastr.error("", errorMessage, '');
                            }
                        });
                    }
                });



                //Edit Code Begin
                $(document).on("click", ".editFlightNumber", function() {
                    var id = $(this).data("id");
                    var editRoute = "{{ route('admin.airline-flight-number.edit', ['id' => ':id']) }}".replace(
                        ':id', id);
                    $.ajax({
                        url: editRoute,
                        type: "GET",

                        success: function(data) {
                            // console.log(data);
                            $("#editFlightNumberForm").html(data);
                            $('#updateFlightNumberForm [data-control="select2"]').select2({
                                dropdownParent: "#editFlightNumberModal"
                            });
                            $("#editFlightNumberModal").modal("show");
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                            alert(
                                'An error occurred while fetching data. Please check the console for more details.'
                            );
                        }
                    });
                });

                $(document).on('change', '#e_direction', function() {
                    var direction = $(this).val();
                    var handling_airports = @json($handling_airports);
                    var airports = @json($non_handling_airports);
                    $("#e_departure_airport").empty();
                    $("#e_arrival_airport").empty();
                    $("#e_distance").val("");

                    $("#e_departure_airport").append('<option value="">Select</option>');
                    $("#e_arrival_airport").append('<option value="">Select</option>');
                    if (direction == "In Bound") {
                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                                airport.name;
                            $("#e_departure_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });

                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                                airport.name;
                            $("#e_arrival_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });
                    } else {
                        $.each(handling_airports, function(index, airport) {
                            var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                                airport.name;
                            $("#e_departure_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });

                        $.each(airports, function(index, airport) {
                            var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                                airport.name;
                            $("#e_arrival_airport").append('<option data-icao="' + airport.icao_code +
                                '" data-iata="' + airport.iata_code + '" data-name="' + airport
                                .name + '" value="' + airport.id + '">' +
                                airport_opt + '</option>');
                        });
                    }


                    // $('#updateFlightNumberForm [data-control="select2"]').select2({
                    //     dropdownParent: "#editFlightNumberModal",
                    //     dropdownAutoWidth: true,
                    //     templateResult: formatOption, // Customize option appearance
                    //     templateSelection: formatSelection // Customize selected item
                    // });
                });

                $(document).on("change", "#e_departure_airport,#e_arrival_airport", function() {
                    var departure_airport = $("#e_departure_airport").val();
                    var arrival_airport = $("#e_arrival_airport").val();
                    var airports = @json($airports);
                    // Filter airports for matching departure airport ID
                    var dep_air = airports.filter(function(airport) {
                        return airport.id ==
                            departure_airport; // Match departure_airport with airport id
                    });

                    // Filter airports for matching arrival airport ID
                    var arr_air = airports.filter(function(airport) {
                        return airport.id == arrival_airport; // Match arrival_airport with airport id
                    });

                    if (dep_air.length > 0 && arr_air.length > 0) {
                        var dep_lat = dep_air[0].latitude;
                        var dep_long = dep_air[0].longitude;

                        var arr_lat = arr_air[0].latitude;
                        var arr_long = arr_air[0].longitude;
                        var distance = calculateDistance(dep_lat, dep_long, arr_lat, arr_long);
                        $("#e_distance").val(distance);
                    }
                });

                $(document).on("submit", "#updateFlightNumberForm", function(e) {
                    e.preventDefault();
                    var flag = true;

                    var id = $("#e_id").val();
                    var flight_type_id = $("#e_flight_type_id").val();
                    var flight_type_name = $("#e_flight_type_name").val() ?? "";
                    var flight_type_code = $("#e_flight_type_code").val() ?? "";
                    var airline_id = $("#e_airline_id").val();
                    var flight_number = $("#e_flight_number").val();
                    var direction = $("#e_direction").val();
                    var departure_airport = $("#e_departure_airport").val();
                    var arrival_airport = $("#e_arrival_airport").val();
                    var distance = $("#e_distance").val();



                    if (flag == true) {
                        var requestData = {
                            id: id,
                            module: "Operation",
                            airline_id: airline_id,
                            departure_airport_id: departure_airport,
                            arrival_airport_id: arrival_airport,
                            flight_type_id: flight_type_id,
                            flight_type_name: flight_type_name,
                            flight_type_code: flight_type_code,
                            bound: direction,
                            flight_number: flight_number,
                            distance: distance,
                            _token: "{{ csrf_token() }}",
                        };
                        $.ajax({
                            url: "{{ route('admin.airline-flight-number.update') }}",
                            method: 'POST',
                            data: requestData,
                            success: function(response) {
                                if (response.success) {

                                    $("#editFlightNumberModal").modal('hide');
                                    $("#updateFlightNumberForm")[0].reset();
                                    $('#flash-message-container').html(response.flasher);
                                    flightNumberTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                $('#flash-message-container').html(xhr.responseJSON.flasher);
                            }
                        });
                    }
                });
                //Edit Code End

            });
        </script>
    @endpush
</x-default-layout>
