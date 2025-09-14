<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        OTP-Network
    @endsection
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            margin-top: 0.15rem;
            font-weight: 500;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            font-weight: 500 !important;
            color: black;
            transform: translateY(0%) scale(0.8);
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }

        .card {
            --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">Network</a></li>
            </ul>
        </div>
    </div>

    <div id="filterForm">

        <form id="optNetworksFilterForm">
            <div class="card my-2">
                <div class="card-body py-3 px-5">
                    <div class="row">
                        <h4 class="text-muted">Filter Criteria</h4>
                        <hr class="m-0">
                        <div class="col-lg-2 col-sm-6 mt-4 ">
                            <label class="mb-0 w-60px ms-2">Airline</label>
                            <select autocomplete="off" class="input rounded" name="airline[]"
                                data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true"
                                id="airline" multiple="multiple">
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

                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="mb-0 w-60px ms-2">Airport</label>
                            <select class="input rounded h-25px" id="airport" name="airport[]"
                                data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($airports as $codes)
                                    <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="mb-0 w-60px ms-2">Type</label>
                            <select class="input rounded h-25px type" name="type" id="type">
                                <option value="All">All</option>
                                <option value="Departure" selected>Departure</option>
                                <option value="Arrival">Arrival</option>
                            </select>
                        </div>

                        <div class="col-lg-2 col-sm-6 mt-4 ">
                            <div>
                                <label class=" fs-7 my-0 ms-lg-9">From</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                    id="fromToRadio">
                                <input type="text" class="datepicker input rounded h-25px ms-2" name="date_from"
                                    id="fromDate" disabled>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="my-0 ms-2">To </label>
                            <input type="text" class="datepicker input rounded h-25px" id="toDate" name="date_to"
                                disabled>
                        </div>



                    </div>

                    <div class="row ">
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Period</label>
                            </div>
                            <div class="d-flex">
                                <select id="periodSelect" name="period" class="input rounded h-25px">
                                    <option value="" selected disabled>Select Period</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Month</label>
                            </div>
                            <?php
                            $currentMonth = date('n'); // Get the current month as a number (1-12)
                            ?>
                            <div class="d-flex">
                                {{-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio"> --}}
                                <select name="month" id="monthSelect" class="input rounded h-25px ">
                                    <option value="" disabled>Select Month</option>
                                    <option value="1" {{ $currentMonth == 1 ? 'selected' : '' }}>January</option>
                                    <option value="2" {{ $currentMonth == 2 ? 'selected' : '' }}>February</option>
                                    <option value="3" {{ $currentMonth == 3 ? 'selected' : '' }}>March</option>
                                    <option value="4" {{ $currentMonth == 4 ? 'selected' : '' }}>April</option>
                                    <option value="5" {{ $currentMonth == 5 ? 'selected' : '' }}>May</option>
                                    <option value="6" {{ $currentMonth == 6 ? 'selected' : '' }}>June</option>
                                    <option value="7" {{ $currentMonth == 7 ? 'selected' : '' }}>July</option>
                                    <option value="8" {{ $currentMonth == 8 ? 'selected' : '' }}>August</option>
                                    <option value="9" {{ $currentMonth == 9 ? 'selected' : '' }}>September
                                    </option>
                                    <option value="10" {{ $currentMonth == 10 ? 'selected' : '' }}>October</option>
                                    <option value="11" {{ $currentMonth == 11 ? 'selected' : '' }}>November
                                    </option>
                                    <option value="12" {{ $currentMonth == 12 ? 'selected' : '' }}>December
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4  ">
                            <div>
                                <label class=" fs-7 my-0 ms-lg-9">Year</label>
                            </div>
                            <?php
                            $currentYear = date('Y');
                            ?>
                            <div class="d-flex align-items-center gap-2">
                                <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                    id="fromToRadioyear" checked>
                                <select name="year" id="yearSelect" class="input rounded h-25px">
                                    <option value="" selected disabled>Select Year</option>
                                    @for ($year = $currentYear; $year >= 2018; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer p-3">
                    <div class="col-sm-12 mt-1 ">
                        <div class="d-flex justify-content-end">
                            <button type="button" id="resetButton"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6">
                                Reset
                                <i class="fa-refresh  fa-solid"></i></button>
                            <button type="submit"
                                class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                                Generate
                                <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                                    viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                                    preserveAspectRatio="xMidYMid meet">

                                    <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                        fill="#ffff">
                                        <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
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
                                        23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"></path>
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>



    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        @can('Networks Dashboard View')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#dashboard" aria-selected="true" role="tab" tabindex="-1">
                    Dashboard
                </button>
            </li>
        @endcan

        @can('Networks Delayed Flights View')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 ms-2 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#delayedflights" aria-selected="false" role="tab"
                    tabindex="-1">
                    Delayed Flights
                </button>
            </li>
        @endcan


    </ul>
    <div class="tab-content">
        @can('Networks Dashboard View')
            <div class="tab-pane show active" id="dashboard" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row">
                    <div class="col-6 mt-4" id="punctualityTable">
                        @include('pages.apps.occ.punctuality.partials.punctuality-table')

                    </div>
                    <div class="col-6 mt-4" id="delayTable">
                        @include('pages.apps.occ.punctuality.partials.delay-table')
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mt-4">
                        <div class="BlueBg px-2 py-1 text-light">Punctuality</div>
                        <div id="kt_charts_widget_27_500" class="min-h-auto mb-3 h-250px">
                        </div>
                    </div>
                    <div class="col-6 mt-4">
                        <div class="BlueBg px-2 py-1 text-light">Reasons Of Delay</div>
                        <div class="card-body pt-2 pb-4">
                            <div class="d-flex flex-center me-5 pt-2">
                                <div id="kt_card_widget_4_chart" style="min-width: 280px; min-height: 200px"
                                    data-kt-size="200" data-kt-line="50">
                                    <canvas id="myChart" width="280" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        @can('Networks Delayed Flights View')
            <div class="tab-pane fade " id="delayedflights" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.occ.punctuality.partials.delay-flights')
            </div>
        @endcan

    </div>


    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            let dataTable;
            let isDelayedFlightsTableInitialized = false;

            function getFilterData() {
                return {
                    airlines_ids: $('#airline').val(),
                    airport_iata_code: $('#airport').val(),
                    fromDate: $('#fromDate').val(),
                    toDate: $('#toDate').val(),
                    year: $('#yearSelect').val(),
                    month: $('#monthSelect').val(),
                    period: $('#periodSelect').val(),
                    type: $('#type').val(),
                };
            }
            // Initialize DataTable only when necessary

            function initializeDataTable() {
                dataTable = $('#OtpReportTable').DataTable({
                    serverSide: false,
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
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 6,
                    },
                    info: true,
                    language: {
                        info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                        infoEmpty: "No Flights Available",
                        infoFiltered: "(filtered from _MAX_ total flights)"
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Billing-Report",
                            filename: 'Biling_Report_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Billing-Report",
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
                    initComplete: function() {
                        const $tableWrapper = $('#OtpReportTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    ajax: {
                        url: '/get-OtpReport-Data',
                        type: 'GET',
                        data: function(d) {
                            const filters = getFilterData();
                            console.log(filters);
                            d.airlines_ids = filters.airlines_ids;
                            d.airport_iata_code = filters.airport_iata_code;
                            d.fromDate = filters.fromDate;
                            d.toDate = filters.toDate;
                            d.year = filters.year;
                            d.month = filters.month;
                            d.period = filters.period;
                            d.type = filters.type;
                        },
                        error: function(xhr) {
                            const response = xhr.responseJSON;
                            $('#tableContainer').hide();
                            if (response && response.error) {
                                $('#errorMessage').text(response.message).show(); // Show error message
                            } else {
                                $('#errorMessage').text('An unexpected error occurred.').show();
                            }
                        },
                        dataSrc: function(json) {
                            if (!json || !json.data || json.data.length === 0) {
                                $('#tableContainer').hide(); // Hide the table
                                $('#errorMessage').text(
                                    'No data available. Please adjust your filters.').show();
                                return []; // Return empty data
                            }
                            $('#errorMessage').hide();
                            $('#tableContainer').show();
                            return json.data;
                        }
                    },

                    columns: [{
                            data: null,
                            name: 'serial',
                            render: function(data, type, row, meta) {
                                return meta.row + 1 + meta.settings._iDisplayStart;
                            }
                        },

                        {
                            data: 'flight_datetime',
                            name: 'flight_datetime',

                        }, // Date
                        {
                            data: 'flight_info', // The data field
                            name: 'flight_info', // The column name
                            render: function(data, type, row) {
                                if (type === 'display' && data) {
                                    // Return the formatted HTML with styled text
                                    return `<span class="text-danger">${data}</span>`;
                                }
                                return data; // Fallback for other types or if data is missing
                            }
                        },
                        {
                            data: 'note',
                            name: 'note',
                        }, //I/B FLT NO

                        {
                            data: 'departure_airport_code',
                            name: 'departure_airport_code'
                        }, // Station
                        {
                            data: 'arrival_airport_code',
                            name: 'arrival_airport_code'
                        }, // TO
                        {
                            data: 'ACR',
                            name: 'ACR'
                        }, // A/C Reg
                        {
                            data: 'aircraft_type',
                            name: 'aircraft_type'
                        }, // A/C Type
                        {
                            data: 'std',
                            name: 'std',
                        },
                        {
                            data: 'ptd',
                            name: 'ptd',
                        },
                        {
                            data: 'etd',
                            name: 'etd',
                        },
                        {
                            data: 'atd',
                            name: 'atd',
                        },
                        {
                            data: 'abn',
                            name: 'abn',
                        }, // STD

                        {
                            data: 'delay_type',
                            render: function(data, type, row) {
                                if (data) {
                                    return ` <span class="text-danger"">${row.delay_type} ${row.delay_code} </span>`;
                                }
                                return data || '';
                            },
                            name: 'delay_type',
                            class: 'text-danger'

                        }, // DL Code - Code
                        {
                            data: 'delay_time_combined', // Use null to handle custom rendering logic for multiple fields
                            name: 'delay_time_combined',
                            class: 'text-danger'

                        },
                        // STA
                        {
                            data: 'statime',
                            name: 'statime',

                        },
                        {
                            data: 'pta',
                            name: 'PTA',

                        },
                        {
                            data: 'eta',
                            name: 'ETA',

                        },
                        {
                            data: 'atatime',
                            name: 'ATA',

                        },
                        {
                            data: 'tdn',
                            name: 'TDN',

                        },
                    ],
                    // order: [
                    //     [0, 'desc']
                    // ]
                });
            }

            $('#optNetworksFilterForm').on('submit', function(e) {
                e.preventDefault();


                if ($.fn.DataTable.isDataTable('#OtpReportTable')) {
                    dataTable.destroy();
                }
                isDelayedFlightsTableInitialized = false;
                initializeDataTable();
                $('#tableContainer').show();
            });

            // Reset Filters and Reload DataTable
            $('#resetButton').on('click', function() {
                $('#airline').val('').trigger('change');
                $('#airport').val('').trigger('change');
                $('#fromDate').val('');
                $('#toDate').val('');
                $('#yearSelect').val('');
                $('#monthSelect').val('');
                $('#periodSelect').val('');
                $('#OtpReportTable').DataTable().clear().destroy();
                $('#tableContainer').hide();
                isDelayedFlightsTableInitialized = false;
            });

            // Custom Search
            $('#search').on('keyup', function() {
                if (dataTable) {
                    dataTable.search(this.value).draw();
                }
            });
            // Export to CSV
            $('#exportCsv').on('click', function() {
                dataTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('#exportExcel').on('click', function() {
                dataTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('#exportPdf').on('click', function() {
                dataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('#copyToClipboard').on('click', function() {
                dataTable.button('.buttons-copy').trigger();
            });
            // Initialize table on page load
            // initializeDataTable();


            document.addEventListener("DOMContentLoaded", function() {
                const delayedFlightsTab = document.getElementById('service_sla');

                delayedFlightsTab.addEventListener('shown.bs.tab', function() {
                    if (!isDelayedFlightsTableInitialized) {
                        $('#OtpReportTable').DataTable().clear().destroy();

                        initializeDataTable(); // Call your DataTable init here
                        isDelayedFlightsTableInitialized = true;
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                var currentYear = new Date().getFullYear();
                var currentMonth = new Date().getMonth() + 1; // Get current month (1-12)
                var daysInMonth = new Date(currentYear, currentMonth, 0).getDate(); // Get total days in month

                // Set default selected values on page load
                $('#yearSelect').val(currentYear); // Select current year
                $('#monthSelect').val(currentMonth); // Select current month
                $('#periodSelect option:first').prop('selected', true); // Auto-select first period option

                // Set default bi-monthly option
                var biMonthly2Option = document.getElementById('biMonthly2Option');
                if (biMonthly2Option) {
                    biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${currentYear}-${currentMonth}`;
                }

                function toggleDateFields() {
                    if ($('#fromToRadio').is(':checked')) {
                        // Enable date inputs and clear year/month/period selects
                        $('#fromDate, #toDate').prop('disabled', false).val('');
                        $('#yearSelect, #monthSelect, #periodSelect').prop('disabled', true).val('');
                    } else if ($('#fromToRadioyear').is(':checked')) {
                        // Enable year/month/period selects and clear date inputs
                        $('#fromDate, #toDate').prop('disabled', true).val('');
                        $('#yearSelect, #monthSelect, #periodSelect').prop('disabled', false);

                        // Set default values again if cleared
                        if (!$('#yearSelect').val()) $('#yearSelect').val(currentYear);
                        if (!$('#monthSelect').val()) $('#monthSelect').val(currentMonth);

                        // **Force select the first period option**
                        if (!$('#periodSelect').val() || $('#periodSelect').val() === "") {
                            $('#periodSelect option:first').prop('selected', true);
                        }

                        // Update bi-monthly option dynamically
                        daysInMonth = new Date($('#yearSelect').val(), $('#monthSelect').val(), 0).getDate();
                        if (biMonthly2Option) {
                            biMonthly2Option.value =
                                `bi-monthly-16-${daysInMonth}-${$('#yearSelect').val()}-${$('#monthSelect').val()}`;
                        }
                    }
                }

                // Set initial state on page load
                $('#fromToRadioyear').prop('checked', true); // Ensure "Year" is selected by default
                toggleDateFields();

                // Listen for changes on radio buttons
                $('input[name="dateToggle"]').change(function() {
                    toggleDateFields();
                });

                // Update bi-monthly option when year or month is changed
                $('#yearSelect, #monthSelect').change(function() {
                    daysInMonth = new Date($('#yearSelect').val(), $('#monthSelect').val(), 0).getDate();
                    if (biMonthly2Option) {
                        biMonthly2Option.value =
                            `bi-monthly-16-${daysInMonth}-${$('#yearSelect').val()}-${$('#monthSelect').val()}`;
                    }
                });
            });


            $('.dateFilter').datetimepicker({
                format: 'd-M-Y',
                timepicker: false,
            });


            $('.multiselect').multiselect({
                columns: 1,
                texts: {
                    placeholder: 'Select',
                    search: 'Search'
                },
                search: true,
                selectAll: true
            });
            $('#airline').select2({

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
                } else {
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

            $('#airline').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });
            $('#airline').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });


            $('#airport').select2({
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
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                        '<span class="airport-option-icao">' + option.element.dataset.icao + '</span>' +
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

            $('#airport').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#airport').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });
        </script>

        <script>
            $(document).ready(function() {
                function LoaOTPData(element) {
                    let formData = $(element).serialize();
                    $.ajax({
                        url: "otp-network-data", // Laravel API endpoint
                        type: "GET",
                        data: formData,
                        dataType: "json",

                        success: function(response) {

                            // Update table HTML dynamically
                            $("#punctualityTable").html(response.table);
                            $("#delayTable").html(response.delayTable);

                            // Load Punctuality Graph
                            loadPunctualityChart(response.graphData);

                            // Load Delay Chart
                            loadDelayPieChart(response.delaySummary);
                            // loadDelayPieChart(
                            //     response.racountpercentage,
                            //     response.gacountpercentage,
                            //     response.othercountpercentage
                            // );
                        },
                        error: function() {
                            console.log("Request failed");
                        }
                    });
                }

                setTimeout(() => {
                    LoaOTPData("#optNetworksFilterForm");
                }, 70)


                $("#optNetworksFilterForm").submit(function(event) {
                    event.preventDefault(); // Default submit ko rokna

                    LoaOTPData("#optNetworksFilterForm");
                });


                // $("#optNetworksFilterForm").submit(function(event) {
                //     event.preventDefault(); // Default submit ko rokna

                //     let formData = $(this).serialize();
                //     $.ajax({
                //         url: "otp-network-data", // Laravel API endpoint
                //         type: "GET",
                //         data: formData,
                //         dataType: "json",

                //         success: function(response) {

                //             // Update table HTML dynamically
                //             $("#punctualityTable").html(response.table);
                //             $("#delayTable").html(response.delayTable);

                //             // Load Punctuality Graph
                //             loadPunctualityChart(response.graphData);

                //             // Load Delay Chart
                //             loadDelayPieChart(response.delaySummary);
                //             // loadDelayPieChart(
                //             //     response.racountpercentage,
                //             //     response.gacountpercentage,
                //             //     response.othercountpercentage
                //             // );
                //         },
                //         error: function() {
                //             console.log("Request failed");
                //         }
                //     });
                // });



                var KTChartsWidget27_500 = {
                    self: null,
                    rendered: false
                };

                function loadPunctualityChart(data) {
                    const element = document.getElementById("kt_charts_widget_27_500");

                    if (!element) return;

                    if (KTChartsWidget27_500.self) {
                        KTChartsWidget27_500.self.destroy();
                    }

                    const labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
                    const borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

                    const options = {
                        series: [{
                            name: 'Punctuality',
                            data: data.series
                        }],
                        chart: {
                            type: 'bar',
                            height: 250,
                            toolbar: {
                                show: false
                            },
                            fontFamily: 'inherit'
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 2,
                                horizontal: true,
                                distributed: true,
                                barHeight: 30,

                            }
                        },
                        dataLabels: {
                            enabled: true,
                            formatter: function(val) {
                                return val + '%';
                            },
                            style: {
                                colors: ['#fff']
                            }
                        },
                        colors: ['#24b29a', '#3279f5', 'rgb(253, 126, 20)', 'rgb(220, 53, 69)', '#ff4181'],
                        xaxis: {
                            categories: data.labels,
                            labels: {
                                style: {
                                    colors: labelColor,
                                    fontSize: '14px',
                                    fontWeight: '600',
                                    align: 'left'
                                }
                            }
                        },
                        yaxis: {
                            labels: {
                                style: {
                                    colors: labelColor,
                                    fontSize: '14px',
                                    fontWeight: '600'
                                }
                            }
                        },
                        grid: {
                            borderColor: borderColor,
                            strokeDashArray: 4
                        },
                        tooltip: {
                            y: {
                                formatter: function(val, opts) {
                                    const index = opts.dataPointIndex;
                                    const count = data.counts[index];
                                    return `${count} flights`;
                                }
                            }
                        }
                    };

                    KTChartsWidget27_500.self = new ApexCharts(element, options);
                    KTChartsWidget27_500.self.render();
                    KTChartsWidget27_500.rendered = true;
                }


                let pieChartInstance = null;


                function loadDelayPieChart(delaySummary) {
                    if (pieChartInstance) {
                        pieChartInstance.destroy();
                    }

                    // Generate dynamic labels and data
                    const labels = delaySummary.map(item => item.code);
                    const data = delaySummary.map(item => parseFloat(item.percentage.replace('%', '')));

                    // Generate colors dynamically
                    const colors = [
                        '#ff4181', // Red
                        '#24b29a', // Green
                        '#2196F3', // Blue
                        '#FF9800', // Orange
                        '#9C27B0', // Purple
                        '#E4E6EF' // Gray for Others
                    ];

                    const ctx = document.getElementById('myChart').getContext('2d');

                    pieChartInstance = new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Reasons of Delay',
                                data: data,
                                backgroundColor: colors.slice(0, labels.length),
                                borderColor: colors.slice(0, labels.length),
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(tooltipItem) {
                                            return tooltipItem.label + ': ' + tooltipItem.raw + '%';
                                        }
                                    }
                                }
                            }
                        }
                    });
                }


            });
            document.addEventListener("DOMContentLoaded", function() {
                setTimeout(() => {
                    const monthSelect = document.getElementById('monthSelect');
                    const yearSelect = document.getElementById('yearSelect');
                    const periodSelect = document.getElementById('periodSelect');

                    const currentDate = new Date();
                    const currentYear = currentDate.getFullYear();
                    const currentMonth = currentDate.getMonth() + 1;
                    const currentDay = currentDate.getDate();

                    // Set year and month after DOM is fully ready
                    yearSelect.value = currentYear;
                    monthSelect.value = currentMonth;

                    function updatePeriodOptions(selectedYear, selectedMonth) {
                        periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';

                        const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

                        const monthlyOption = new Option('Monthly', `monthly-${selectedYear}-${selectedMonth}`);
                        const biMonthly1 = new Option('Bi-Monthly 1-15',
                            `bi-monthly-1-15-${selectedYear}-${selectedMonth}`);
                        const biMonthly2 = new Option(`Bi-Monthly 16-${daysInMonth}`,
                            `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`);

                        periodSelect.add(monthlyOption);
                        periodSelect.add(biMonthly1);
                        periodSelect.add(biMonthly2);

                        if (selectedYear === currentYear && selectedMonth === currentMonth) {
                            periodSelect.value = currentDay <= 15 ? biMonthly1.value : biMonthly2.value;
                        }
                    }

                    yearSelect.addEventListener('change', () => {
                        updatePeriodOptions(parseInt(yearSelect.value), parseInt(monthSelect.value));
                    });

                    monthSelect.addEventListener('change', () => {
                        updatePeriodOptions(parseInt(yearSelect.value), parseInt(monthSelect.value));
                    });

                    updatePeriodOptions(currentYear, currentMonth);
                }, 50); // Delay to let everything else (like Livewire/Blade re-render) settle
            });
        </script>
    @endpush
</x-default-layout>
