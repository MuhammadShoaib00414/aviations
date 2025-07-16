@push('styles')
    <style>
        .w-12 {
            width: 12px !important;
        }
    </style>
@endpush

@can('Airline Detail Flight Numbers Create')
    @if ($mode === 'edit')
        <div class="row">
            <div class="add-button px-1 col-11 col-lg-4 text-md-start">
                <button id="addFlightNumberButton" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Flight No
                </button>
            </div>
        </div>
    @endif
@endCan

<div class="container">
    <div class="card-body py-3 px-5">
        <div class="row">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col-lg-2 col-sm-6 mt-4 ">
                <div>
                    <label class="fhrLabel fs-7 my-0 ms-2">Flight Type</label>
                </div>
                <div class="d-flex">
                    <select class="input rounded h-25px" id="flight_filter_field" name="flight_filter_field[]"
                        data-close-on-select="false" data-placeholder="Select Flight Type" data-allow-clear="true"
                        multiple="multiple">
                        <option value="select-all">Select All</option>
                        @foreach ($flighttypes ?? [] as $flighttype)
                            <option value="{{ $flighttype->id }}"> {{ $flighttype->code }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


        </div>
    </div>

    <div class="card-footer p-3">
        <div class="row">
            <div class="col-lg-6 col-sm-6 ">
                <div class="d-flex  pe-2 ">
                    <button type="submit" id="reset_flight_Number"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="generate_flight_Number"
                        class="submitButton h-30px d-flex justify-content-between align-items-center mx-0 w-95px">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                            viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                            preserveAspectRatio="xMidYMid meet">

                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                <path
                                    d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                            40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                            -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                            20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                            45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                            -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                            293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z">
                                </path>
                                <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                            49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                            -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                            96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                            -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                            24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                            -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                            115 -145 321 -181 364 -47 55 -115 77 -176 55z"></path>
                                <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                            -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                            -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                            -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                            202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                            105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                            154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                            -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                            -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                            23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z">
                                </path>
                            </g>
                        </svg>
                    </button>
                </div>


            </div>
        </div>
    </div>
</div>

@can('Airline Detail Flight Numbers Delete')
    @if ($mode === 'edit')
        <div class="row mt-2">
            <div class="col-sm-5 d-flex align-items-center ps-9">
                <input class="FlightNumberAllChecked border border-1 ms-1 border-black select-all-checkbox h-15px w-15px"
                    flight-for="Live" type="checkbox" id="selectAllFNCheckbox" aria-label="Select All">
                <label class="fs-5 mt-n2" for="selectAllFNCheckbox">Select All</label>
                <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px" id="deleteAllCheckedFN">Delete
                    selected flight numbers</button>
            </div>
            <div class="col mt-1 m-t-1">
                <div class="d-flex justify-content-end exportBtns">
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
                            <button class="menu-link px-3 tableExportBtns copyToClipboardFlight">Copy to
                                Clipboard</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportExcelFlight">Export to Excel</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportCsvFlight">Export to CSV</button>
                        </div>
                        <div class="menu-item px-3">
                            <button class="menu-link px-3 tableExportBtns exportPdfFlight">Export to PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endCan
<div class="table-responsive">
    <table class="table mt-4 align-middle" id="kt_table_flightNum">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="px-0" scope="col">Sel</th>
                <th class="px-5" class="align-middle text-center" scope="col">No.</th>
                {{-- <th class="px-5" scope="col">Airline</th> --}}
                <th class="px-5" scope="col">Flight Number</th>
                <th class="px-5" scope="col">Flight Type</th>
                <th class="px-5" scope="col">Call Sign</th>
                <th class="px-5" scope="col">Departure Airport</th>
                <th class="px-5" scope="col">Arrival Airport</th>
                <th class="px-5" scope="col">Direction</th>
                <th class="px-5" scope="col">Duration</th>
                <th class="px-5" scope="col">Distance (km)</th>
                <th class="px-5" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
</div>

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
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-125px" for="airline_id">Airline</label>
                            <div class="input-group w-325px">
                                <select class="fs-8 h-25px input rounded" data-control="select2"
                                    data-close-on-select="true" data-placeholder="Select" id="airline_id"
                                    name="airline_id">
                                    @foreach ($airlines ?? [] as $airline)
                                        @if ($airline->id == $id)
                                            <option value="{{ $airline->id }}">
                                                {{ !empty($airline->iata) ? $airline->iata : '' }} |
                                                {{ !empty($airline->icao) ? $airline->icao : '' }} |
                                                {{ $airline->name }}</option>
                                        @endif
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
                                <select class="fs-8 h-25px input rounded" data-close-on-select="true" required
                                    data-placeholder="Select" id="departure_airport"
                                    name="departure_airport"></select>
                            </div>
                        </div>

                        <!-- Arrival Airport Dropdown -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-125px" for="arrival_airport">Arrival Airport</label>
                            <div class="input-group w-325px">
                                <select class="fs-8 h-25px input rounded" data-close-on-select="true" required
                                    data-placeholder="Select" id="arrival_airport" name="arrival_airport"></select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-125px" for="distance">Distance (km)</label>
                            <div class="input-group w-325px">
                                <input type="number" name="distance" id="distance" class="input rounded"
                                    required />
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7 ">
                            <label class="w-125px" for="flight_type_id">Flight Type</label>
                            <div class="input-group w-325px ">
                                <select class=" fs-8 h-25px input rounded" data-control="select2"
                                    data-close-on-select="true" data-placeholder="Select" id="flight_type_id"
                                    name="flight_type_id" required>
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
                <div class="modal-footer">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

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
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px">Save
                        Changes
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@php
    $h_airports = $handling_airports->pluck('id')->toArray();
    $non_handling_airports = $airports->filter(function ($records) use ($h_airports) {
        return !in_array($records->id, $h_airports);
    });
@endphp

@push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize both Select2 instances with the shared format functions
            $('#arrival_airport').select2({
                dropdownAutoWidth: true,
                templateResult: formatOption,
                templateSelection: formatSelection
            });

            $('#flight_filter_field').select2({
                dropdownAutoWidth: true,
                closeOnSelect: false
            });

            $('#flight_filter_field').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop(
                        'selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#flight_filter_field').on('change', function() {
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

            $('#departure_airport').select2({
                dropdownAutoWidth: true,
                templateResult: formatOption,
                templateSelection: formatSelection
            });

            // $(".FlightNumberAllChecked").on("change", function() {
            //     var isChecked = $(this).prop("checked");
            //     console.log(isChecked)

            //     $('.FlightNumberAllChecked').prop("checked", isChecked);
            // })
            // First, create a shared format function that can be used by both Select2 instances
            function formatOption(option) {
                if (!option.id) return option.text; // For placeholder
                const $option = $(option.element);
                const iata = $option.data('iata');
                const icao = $option.data('icao');
                const name = $option.data('name');

                // Create a jQuery object for the formatted option
                const $container = $('<div>').css({
                    display: 'grid',
                    gridTemplateColumns: '28px 5px 34px 5px 2fr',
                    gap: '3px'
                });

                $container.append(
                    $('<span>').text(iata),
                    $('<span>').text('|'),
                    $('<span>').text(icao),
                    $('<span>').text('|'),
                    $('<span>').text(name)
                );

                return $container;
            }

            function formatSelection(option) {
                if (!option.id) return option.text; // For placeholder
                const $option = $(option.element);
                const iata = $option.data('iata');
                const icao = $option.data('icao');
                const name = $option.data('name');

                return iata + ' | ' + icao + ' | ' + name;
            }
        });

        $("#addFlightNumberModal").on("show.bs.modal", function() {
            $('#addFlightNumberForm')[0].reset();
            $('#direction').val('').trigger('change');
            $('#departure_airport').val('').trigger('change');
            $('#arrival_airport').val('').trigger('change');
            $('#flight_type_id').val('').trigger('change');
        })

        $(document).ready(function() {
            $(document).on('click', ".addFlightType", function() {
                $(".flight_type_fields").css("display", "block");
            });

            var airlineId = window.location.pathname.split('/').pop();
            var FlightNumberTable;

            function initializeFlightNumberDataTable() {
                if ($.fn.DataTable.isDataTable('#kt_table_flightNum')) {
                    $('#kt_table_flightNum').DataTable().destroy();
                }
                let FlightType = $('#flight_filter_field').val();

                FlightNumberTable = $('#kt_table_flightNum').DataTable({
                    fixedColumns: {
                        leftColumns: 3
                    },
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_flightNum').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Flight-Number",
                            filename: 'Flight-Number_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Flight-Number"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Flight-Number",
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
                    fixedHeader: true,
                    scrollX: true,
                    ajax: {
                        url: "{{ route('admin.flight-number.index') }}",
                        data: {
                            airline_id: airlineId,
                            FlightType : FlightType,
                        },
                        data1: function(d) {
                            d.airline_id = airlineId;

                        },
                        type: "GET",
                    },
                    columns: [

                        {
                            data: 'sel',
                            class: 'w-1',
                            searchable: false,
                            sortable: false
                        },
                        {
                            data: 'DT_RowIndex',
                            searchable: false
                        },
                        // {
                        //     data: 'airline_name',
                        //     class: 'text-nowrap'
                        // },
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
                        @if ($mode == 'edit')
                            {
                                data: 'actions',
                                class: 'text-nowrap'
                            }
                        @elseif ($mode == 'view') {
                                data: 'actions',
                                visible: false
                            }
                        @endif

                    ],
                });

                FlightNumberTable.fixedHeader.adjust();
                // Export to CSV
                $('.exportCsvFlight').on('click', function() {
                    FlightNumberTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcelFlight').on('click', function() {
                    FlightNumberTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdfFlight').on('click', function() {
                    FlightNumberTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboardFlight').on('click', function() {
                    FlightNumberTable.button('.buttons-copy').trigger();
                });
            }

            $('#AirlineSearchFlightNumber').on('keyup', function() {
                FlightNumberTable.search($('#AirlineSearchFlightNumber').val()).draw();
            });

            $('#flnum').on('click', function() {
                initializeFlightNumberDataTable();
            });

            $('#generate_flight_Number').on('click', function() {
                initializeFlightNumberDataTable();
            })

            $('#reset_flight_Number').on('click', function() {
                $('#flight_filter_field').val('').trigger('change');
                initializeFlightNumberDataTable();

            })

            //Bulk Delete Begin
            $('.FlightNumberAllChecked').on('change', function() {
                console.log("Select All Checkbox Changed");
                var isChecked = $(this).prop('checked');
                $('.FlightNumberCheckBox').prop('checked', isChecked);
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

                // console.log($('input[class="FlightNumberCheckBox"]:checked'))
                $('.FlightNumberCheckBox:checked').each(function() {

                    // console.log($(this).val())
                    selectedIds.push($(this).val());
                }).get();

                if (selectedIds.length === 0) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Please select items to delete.' // Message
                    );
                    return;
                }

                if (confirm('Are you sure you want to delete the selected items?')) {
                    $.ajax({
                        url: "{{ route('admin.airline.flight-number.delete_selected') }}",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                            airlineId: airlineId
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(data) {
                            if (data.status == false) {
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    'Failed to remove flight number.' // Message
                                );
                                // toastr.error("", "Failed to remove flight number", '');
                            } else {
                                renderFlasher(
                                    'success', // Type (success/error/warning/info)
                                    'Success', // Title
                                    'Flight number deleted.' // Message
                                );
                                // toastr.success("", data.message, '');
                                $("#selectAllFNCheckbox").prop('checked', false);
                                FlightNumberTable.ajax.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to remove flight number";
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                            // toastr.error("", errorMessage, '');
                        }
                    });
                }

            });

            $(document).on('click', '.deleteFlightNumber', function() {
                var Id = $(this).attr('data-id');
                var result = confirm("Are you sure you want to delete this flight number?");

                if (result) {
                    $.ajax({
                        url: "{{ route('admin.airline.flight-number.delete', ['id' => ':Id']) }}"
                            .replace(':Id', Id),
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                FlightNumberTable.ajax.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }

                    });
                }

            });

            $(document).on('click', '#addFlightNumberButton', function() {
                $("#addFlightNumberModal").modal("show");
            });

            $(document).on('change', '#direction', function() {
                var direction = $(this).val();
                var handling_airports = @json($handling_airports);
                var airports = @json($non_handling_airports);
                $("#departure_airport").empty();
                $("#arrival_airport").empty();

                $("#departure_airport").append('<option value="">Select</option>');
                $("#arrival_airport").append('<option value="">Select</option>');
                // if (direction == "In Bound") {
                //     // $.each(airports, function(index, airport) {
                //     //     var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                //     //         airport.name;
                //     //     $("#departure_airport").append('<option value="' + airport.id + '" ' +
                //     //         'data-iata="' + airport.iata_code + '" ' +
                //     //         'data-icao="' + airport.icao_code + '" ' +
                //     //         'data-name="' + airport.name +  '">' +
                //     //         airport_opt + '</option>');
                //     // });
                //     $.each(handling_airports, function(index, airport) {
                //         var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                //             airport.name;
                //         $("#arrival_airport").append(
                //             '<option value="' + airport.id + '" ' +
                //             'data-iata="' + airport.iata_code + '" ' +
                //             'data-icao="' + airport.icao_code + '" ' +
                //             'data-name="' + airport.name + '">' +
                //             airport_opt + '</option>'
                //         );
                //     });

                //     // $.each(handling_airports, function(index, airport) {
                //     //     var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                //     //         airport.name;
                //     //     $("#arrival_airport").append('<option value="' + airport.id + '">' +
                //     //         airport_opt + '</option>');
                //     // });
                //     // For Arrival Airport
                //     $.each(airports, function(index, airport) {
                //         var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                //             airport.name;
                //         $("#departure_airport").append(
                //             '<option value="' + airport.id + '" ' +
                //             'data-iata="' + airport.iata_code + '" ' +
                //             'data-icao="' + airport.icao_code + '" ' +
                //             'data-name="' + airport.name + '">' +
                //             airport_opt + '</option>'
                //         );
                //     });
                // } else {
                //     $.each(airports, function(index, airport) {
                //         var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                //             airport.name;
                //         $("#arrival_airport").append(
                //             '<option value="' + airport.id + '" ' +
                //             'data-iata="' + airport.iata_code + '" ' +
                //             'data-icao="' + airport.icao_code + '" ' +
                //             'data-name="' + airport.name + '">' +
                //             airport_opt + '</option>'
                //         );
                //     });
                //     $.each(handling_airports, function(index, airport) {
                //         var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                //             airport.name;
                //         $("#departure_airport").append(
                //             '<option value="' + airport.id + '" ' +
                //             'data-iata="' + airport.iata_code + '" ' +
                //             'data-icao="' + airport.icao_code + '" ' +
                //             'data-name="' + airport.name + '">' +
                //             airport_opt + '</option>'
                //         );
                //     });
                //     // $.each(handling_airports, function(index, airport) {
                //     //     var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                //     //         airport.name;
                //     //     $("#departure_airport").append('<option value="' + airport.id + '">' +
                //     //         airport_opt + '</option>');
                //     // });

                //     // $.each(airports, function(index, airport) {
                //     //     var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                //     //         airport.name;
                //     //     $("#arrival_airport").append('<option value="' + airport.id + '">' +
                //     //         airport_opt + '</option>');
                //     // });
                // }
                if (direction == "In Bound") {
                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                            airport.name;
                        $("#arrival_airport").append(
                            $('<option>', {
                                value: airport.id,
                                'data-iata': airport.iata_code,
                                'data-icao': airport.icao_code,
                                'data-name': airport.name,
                                text: airport_opt
                            })
                        );
                    });

                    $.each(airports, function(index, airport) {
                        var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                            airport.name;
                        $("#departure_airport").append(
                            $('<option>', {
                                value: airport.id,
                                'data-iata': airport.iata_code,
                                'data-icao': airport.icao_code,
                                'data-name': airport.name,
                                text: airport_opt
                            })
                        );
                    });
                } else {
                    $.each(airports, function(index, airport) {
                        var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                            airport.name;
                        $("#arrival_airport").append(
                            $('<option>', {
                                value: airport.id,
                                'data-iata': airport.iata_code,
                                'data-icao': airport.icao_code,
                                'data-name': airport.name,
                                text: airport_opt
                            })
                        );
                    });

                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.iata_code + '|' + airport.icao_code + '|' +
                            airport.name;
                        $("#departure_airport").append(
                            $('<option>', {
                                value: airport.id,
                                'data-iata': airport.iata_code,
                                'data-icao': airport.icao_code,
                                'data-name': airport.name,
                                text: airport_opt
                            })
                        );
                    });
                }
                $('#addFlightNumberForm [data-control="select2"]').select2({
                    dropdownParent: "#addFlightNumberModal"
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

            $(document).on("submit", "#addFlightNumberForm", function(e) {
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


                if (flag == true) {
                    var requestData = {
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
                        // success: function(data) {
                        //     // if (data.status == false) {
                        //     //     toastr.error("", data.message, '');
                        //     // } else {
                        //
                        //         $("#addFlightNumberModal").modal('hide');
                        //         $("#addFlightNumberForm")[0].reset();
                        //         toastr.success("", data.message, '');
                        //         FlightNumberTable.ajax.reload();
                        //         // var $section = $('#airport-filter');
                        //         // $section.load(window.location.href + ' #airport-filter > *');
                        //     // }
                        // },
                        success: function(response) {
                            if (response.success) {
                                $("#addFlightNumberModal").modal('hide');
                                $("#addFlightNumberForm")[0].reset();
                                $('#flash-message-container').html(response.flasher);
                                FlightNumberTable.ajax.reload();
                            }

                        },
                        error: function(xhr, status, error) {
                            // var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            //     .responseJSON.message : "Failed to remove flight";
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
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
                        $("#editFlightNumberForm").html(data);
                        $('#updateFlightNumberForm [data-control="select2"]').select2({
                            dropdownParent: "#editFlightNumberModal"
                        });
                        $("#editFlightNumberModal").modal("show");
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'An error occurred while fetching data. Please check the console for more details.' // Message
                        );

                        // alert
                        //     'An error occurred while fetching data. Please check the console for more details.'
                        // );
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
                        $("#e_departure_airport").append('<option value="' + airport.id + '">' +
                            airport_opt + '</option>');
                    });

                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                            airport.name;
                        $("#e_arrival_airport").append('<option value="' + airport.id + '">' +
                            airport_opt + '</option>');
                    });
                } else {
                    $.each(handling_airports, function(index, airport) {
                        var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                            airport.name;
                        $("#e_departure_airport").append('<option value="' + airport.id + '">' +
                            airport_opt + '</option>');
                    });

                    $.each(airports, function(index, airport) {
                        var airport_opt = airport.iata_code + ' | ' + airport.icao_code + ' | ' +
                            airport.name;
                        $("#e_arrival_airport").append('<option value="' + airport.id + '">' +
                            airport_opt + '</option>');
                    });
                }

                $('#updateFlightNumberForm [data-control="select2"]').select2({
                    dropdownParent: "#editFlightNumberModal"
                });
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

                if (airline_id == "") {
                    flag = false;
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Airline is required.' // Message
                    );
                    // toastr.error("", "Airline is required.", '');
                }

                if (flight_number == "") {
                    flag = false;
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Flight number is required.' // Message
                    );
                    // toastr.error("", "Flight number is required.", '');
                }

                if (direction == "") {
                    flag = false;
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Direction is required.' // Message
                    );
                    // toastr.error("", "Direction is required.", '');
                }

                if (departure_airport == "") {
                    flag = false;
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Departure airport is required.' // Message
                    );
                    // toastr.error("", "Departure airport is required.", '');
                }

                if (arrival_airport == "") {
                    flag = false;
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Arrival airport is required.' // Message
                    );
                    // toastr.error("", "Arrival airport is required.", '');
                }

                if (flag == true) {
                    var requestData = {
                        id: id,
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
                                FlightNumberTable.ajax.reload();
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
        // // First, create a shared format function that can be used by both Select2 instances
        // function formatOption(option) {
        //     if (!option.id) return option.text; // For placeholder
        //     const $option = $(option.element);
        //     const iata = $option.data('iata');
        //     const icao = $option.data('icao');
        //     const name = $option.data('name');

        //     // Create a jQuery object for the formatted option
        //     const $container = $('<div>').css({
        //         display: 'grid',
        //         gridTemplateColumns: '28px 5px 34px 5px 2fr',
        //         gap: '3px'
        //     });

        //     $container.append(
        //         $('<span>').text(iata),
        //         $('<span>').text('|'),
        //         $('<span>').text(icao),
        //         $('<span>').text('|'),
        //         $('<span>').text(name)
        //     );

        //     return $container;
        // }

        // function formatSelection(option) {
        //     if (!option.id) return option.text; // For placeholder
        //     const $option = $(option.element);
        //     const iata = $option.data('iata');
        //     const icao = $option.data('icao');
        //     const name = $option.data('name');

        //     return iata + ' | ' + icao + ' | ' + name;
        // }

        // $(document).ready(function() {
        //     // Initialize both Select2 instances with the shared format functions
        //     $('#arrival_airport').select2({
        //         dropdownAutoWidth: true,
        //         templateResult: formatOption,
        //         templateSelection: formatSelection
        //     });

        //     $('#departure_airport').select2({
        //         dropdownAutoWidth: true,
        //         templateResult: formatOption,
        //         templateSelection: formatSelection
        //     });
        // });

        // $(document).ready(function() {




        /*$('#btnflightNumber').click(function() {
            var departureAirportInput = $('input[name="departure_airport"]');
            var arrivalAirportInput = $('input[name="arrival_airport"]');

            var departureAirportId = getSelectedAirportId(departureAirportInput,
                '#departureAirportDatalist');

            var arrivalAirportId = getSelectedAirportId(arrivalAirportInput, '#arrivalAirportDatalist');

            function getSelectedAirportId(inputElement, datalistId) {
                var enteredValue = inputElement.val().trim().toLowerCase();
                var matchingOption = $(datalistId + ' option').filter(function() {
                    return $(this).val().trim().toLowerCase() === enteredValue;
                });

                if (matchingOption.length > 0) {
                    return matchingOption.data('id');
                } else {
                    return null;
                }
            }
            var flightType = $('#flight_type_id').val();
            var airlineInput = $('input[name="airline"]');
            var selectedAirlineId = getSelectedAirlineId(airlineInput, '#airlineDatalist');

            function getSelectedAirlineId(inputElement, datalistId) {
                var enteredValue = inputElement.val().trim().toLowerCase();
                var matchingOption = $(datalistId + ' option').filter(function() {
                    return $(this).val().trim().toLowerCase() === enteredValue;
                });

                if (matchingOption.length > 0) {
                    return matchingOption.data('id');
                } else {
                    return null;
                }
            }


            var direction = $('select[name="direction"]').val();
            var flightNumber = $('input[name="flight_number"]').val();
            var duration = $('input[name="duration"]').val();
            if (departureAirportId && arrivalAirportId) {

                var departureLat = parseFloat(getSelectedAirportData(departureAirportInput,
                    '#departureAirportDatalist', 'latitude'));
                var departureLon = parseFloat(getSelectedAirportData(departureAirportInput,
                    '#departureAirportDatalist', 'longitude'));

                var arrivalLat = parseFloat(getSelectedAirportData(arrivalAirportInput,
                    '#arrivalAirportDatalist', 'latitude'));
                var arrivalLon = parseFloat(getSelectedAirportData(arrivalAirportInput,
                    '#arrivalAirportDatalist', 'longitude'));

                function getSelectedAirportData(inputElement, datalistId, dataAttribute) {
                    var enteredValue = inputElement.val().trim().toLowerCase();
                    var matchingOption = $(datalistId + ' option').filter(function() {
                        return $(this).val().trim().toLowerCase() === enteredValue;
                    });

                    if (matchingOption.length > 0) {
                        return matchingOption.data(dataAttribute);
                    } else {
                        return null;
                    }
                }
                var distance = calculateDistance(departureLat, departureLon, arrivalLat, arrivalLon);
                $('input[name="distance"]').val(distance.toFixed(2));

            } else {
                alert('Please select both departure and arrival airports.');
            }

            var requestData = {
                id: editedServiceId,
                departure_airport_id: departureAirportId,
                arrival_airport_id: arrivalAirportId,
                flight_type_id: flightType,
                airline_id: selectedAirlineId,
                bound: direction,
                flight_number: flightNumber,
                duration: duration,
                distance: distance,
                _token: "{{ csrf_token() }}",
            };

            $.ajax({
                type: 'POST',
                url: '{{ route('admin.airline.flightnum-add') }}',
                data: requestData,
                dataType: 'json',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Flight Numbers Added',
                        text: response.message,
                    });
                    $('select[name="departure_airport_id"]').val('');
                    $('select[name="arrival_airport_id"]').val('');
                    $('#flight_type_id').val('');
                    $('select[name="airline_id"]').val('');
                    $('select[name="direction"]').val('');
                    $('input[name="flight_number"]').val('');
                    $('input[name="duration"]').val('');
                    $('input[name="distance"]').val('');
                    $('#kt_table_flightNum').DataTable().ajax.reload();
                    $('#exampleModalToggle').modal('hide');
                    $('body').removeClass('modal-open');
                    $('.modal-backdrop').remove();
                    clearModalInputs();
                    if (response.success) {}
                },
                error: function(error) {
                    alert('Error adding flight type. Please try again.');
                }
            });

        });*/

        /*$('#submitBtn').click(function(event) {
            event.preventDefault();

            var name = $('#flight_type_name').val();
            var code = $('#code').val();

            var requestData = {
                name: name,
                code: code,
                _token: "{{ csrf_token() }}",
            };

            $.ajax({
                type: 'POST',
                url: '{{ route('admin.airline.flighttype-add') }}',
                data: requestData,
                dataType: 'json',
                success: function(response) {
                    clearModalInputs();
                    Swal.fire({
                        icon: 'success',
                        title: 'Flight Type Added',
                        text: response.message,
                    });
                    if (response.success) {
                        $('#flight_type_id').load(window.location.href +
                            ' #flight_type_id > *');
                    }
                },
                error: function(error) {
                    alert('Error adding flight type. Please try again.');
                }
            });
        });

        $('#backToFirstBtn').click(function() {
            $('form').submit();
        });


        var editedServiceId;
        $(document).on('click', '[id^="editBtn_"]', function() {
            editedServiceId = $(this).data('service-id');
            console.log('Clicked Edit Button. Service ID:', editedServiceId);

            clearModalInputs();

            var editRoute = "{{ route('admin.airline-flight-number.edit', ['id' => ':id']) }}".replace(':id',
                editedServiceId);

            if (editRoute) {
                editRoute = editRoute.replace(':id', editedServiceId);
                $.ajax({
                    type: 'GET',
                    url: editRoute,
                    success: function(data) {
                        console.log('the data for flight numbers are :', data);
                        $('#serviceId').val(data.id);
                        $('select[name="flight_type_id"]').val(data.flight_type_id);
                        $('input[name="duration"]').val(data.duration);
                        $('select[name="direction"]').val(data.bound);
                        $('input[name="distance"]').val(data.distance);


                        $('#airlineDatalist option').each(function() {
                            if ($(this).data('id') == data.airline_id) {
                                $('#airline').val($(this).text());
                                return false;
                            }
                        });
                        $('#departureAirportDatalist option').each(function() {
                            if ($(this).data('id') == data.departure_airport_id) {
                                $('#departureAirport').val($(this).text());
                                return false;
                            }
                        });
                        $('#arrivalAirportDatalist option').each(function() {
                            if ($(this).data('id') == data.arrival_airport_id) {
                                $('#arrivalAirport').val($(this).text());
                                return false;
                            }
                        });
                        $('input[name="flight_number"]').val(data.flight_number);
                        // Show the modal
                        $('#exampleModalToggle').modal('show');
                    },
                    error: function(error) {
                        console.log('Error fetching data:', error);
                    }
                });
            } else {
                console.log('Edit route is not defined.');
            }
        });

        // Function to clear modal inputs
        function clearModalInputs() {
            $('#serviceId').val('');
            $('select[name="flight_type_id"]').val('');
            $('input[name="duration"]').val('');
            $('select[name="direction"]').val('');
            $('input[name="distance"]').val('');
            $('#airline').val('');
            $('#departureAirport').val('');
            $('#arrivalAirport').val('');
            $('input[name="flight_number"]').val('');
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Find the button by its ID
            var addButton = document.getElementById('addFlightButton');

            // Attach a click event listener to the button
            addButton.addEventListener("click", function() {
                // Find the modal form by its ID
                var modalForm = document.getElementById('flightForm');

                // Reset the form
                clearModalInputs();
            });
        });*/
        // });
    </script>
@endpush
