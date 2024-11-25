<div class="card my-2">
    <div class="card-body py-3 px-5">
        <div class="row justify-content-center">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col mx-4 mt-4 ">
                <label class="mb-0 ps-2 w-75px">Airline</label>
                <div class="input-group">
                    <select class="multiselect w-100" name="airline[]" multiple>
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}"
                                {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
                                <span class=" mb-0 ml-0 w-35px">{{ $airline->icao }} </span>
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col mx-4 mt-4  ">
                <label class="mb-0 ps-2 w-65px">Airport</label>
                <select class="multiselect" name="airport[]" multiple="multiple">
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}"
                            {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                            {{ $airport->iata_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col mx-4 mt-4  ">
                <label class="mb-0 ps-2 w-60px">Type</label>
                <select class="input rounded h-25px" name="type">
                    <option value="All" selected>All</option>
                    <option value="Departure">Departure</option>
                    <option value="Arrival">Arrival</option>
                </select>
            </div>
            <div class="col mx-4 mt-4  ">
                <div>
                    <label class="mb-0  fs-7 my-0 ms-lg-9">From</label>
                </div>
                <div class="d-flex">
                    <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                    <input class=" input rounded h-25px datepicker ms-2" name="date_from" autocomplete="off">
                </div>
            </div>
            <div class="col mx-4 mt-4  ">
                <label class="mb-0 ps-2">To </label>
                <input placeholder="" class="input rounded h-25px datepicker" name="date_to" autocomplete="off"
                    id="input4">
            </div>
        </div>
        <div class="row justify-content-center">

            <div class="col mx-4 mt-4  ">
                <div>
                    <label class="mb-0  fs-7 my-0 ms-lg-9">Month</label>
                </div>
                <div class="d-flex">
                    <input class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio">
                    <select name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option value="1">Jan</option>
                        <option value="2">Feb</option>
                        <option value="3">Mar</option>
                        <option value="4">Apr</option>
                        <option value="5">May</option>
                        <option value="6">Jun</option>
                        <option value="7">Jul</option>
                        <option value="8">Aug</option>
                        <option value="9">Sep</option>
                        <option value="10">Oct</option>
                        <option value="11">Nov</option>
                        <option value="12">Dec</option>
                    </select>
                </div>
            </div>

            <div class="col mx-4 mt-4   ">
                <div>
                    <label class="mb-0  fs-7 my-0 ms-lg-9">Year</label>
                </div>
                <div class="d-flex">
                    <input class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio">
                    <?php
                    $currentYear = date('Y');
                    ?>

                    <select name="year[]" id="yearSelect" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= $currentYear; $year++)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="col mx-4 mt-4  ">
                <div>
                    <label class="mb-0  fs-7 my-0 ms-lg-9">Period</label>
                </div>
                <div class="d-flex">
                    <input class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio">
                    <select class="input rounded h-25px" id="tabSelector">
                        <option value="yearly" selected>Yearly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="monthly">Monthly</option>
                        <option value="weekly">Weekly</option>
                        <option value="weekdays">Weekdays</option>
                        <option value="daily">Daily</option>
                    </select>
                </div>
            </div>
            <div class="col mx-4 mt-4   ">

            </div>
            <div class="col mx-4 mt-4   ">

            </div>
        </div>
    </div>
    <div class="card-footer p-3">
        <div class="row">
            <div class="col-lg-2 col-sm-6">
                <div class="form-check">
                    <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked">
                    <label class="mb-0 fs-5" for="flexCheckChecked" style="transform: translateY(-8%) scale(0.8);">
                        Group by airport
                    </label>
                </div>
            </div>
            <div class="col-lg-10 col-sm-6 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="generateButton"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                            viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                            preserveAspectRatio="xMidYMid meet">

                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                        40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                        -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                        20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                        45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                        -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                        293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z"></path>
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
</div>
<div class="row">
    <div class="col searchCol ps-12">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" id="search" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-4" placeholder="Search ">
        </div>

    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns pe-9">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export Report
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                    id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="mb-0 form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                    id="filter_status">

                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="content-sections">
    <div class="content-section" id="yearly">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_yearly">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        @foreach ($years as $year)
                            <th class="text-center align-middle text-nowrap px-5">{{ $year }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX, so no static rows needed here -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-section" id="quarterly" style="display: none;">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard"
                id="kt_airline_reports_quarterly">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                        @foreach ($years as $year)
                            <th class="text-center align-middle text-nowrap px-5">{{ $year }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>

    </div>
    <div class="content-section" id="monthly" style="display: none;">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_monthly">
                <thead>
                    <tr>
                        <!-- Dynamic columns will be added here by DataTable -->
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be dynamically loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-section" id="weekly" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_weekly">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekdays" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard"
                id="kt_airline_reports_weekdays">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="daily" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_daily">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="groupAirport" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-2 w-30px">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Airport</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">

    <script>
        $('.multiselect').multiselect({
            search: true,
            selectAll: true,
            placeholder: 'Select options',
            selectAllText: 'Select All',
            maxHeight: 200,
            buttonWidth: '100%'
        });
        $(document).ready(function() {
            function loadTableData(filters = {}) {
                const tableID = '#kt_airline_reports_yearly';
                const sectionID = '#yearly';

                if ($.fn.DataTable.isDataTable(tableID)) {
                    $(tableID).DataTable().clear().destroy();
                }

                $('.content-section').hide();
                $(sectionID).show();

                const columns = [{
                        title: 'No',
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1,
                    },
                    {
                        title: 'Airline',
                        data: 'name'
                    },
                    {
                        title: 'ICAO',
                        data: 'icao'
                    },
                    {
                        title: 'IATA',
                        data: 'iata'
                    },
                    {
                        title: 'Total Flights',
                        data: 'flights_count',
                        class:'text-nowrap'
                    },
                ];

                const currentYear = new Date().getFullYear();
                const startYear = 2018;
                for (let year = startYear; year <= currentYear; year++) {
                    columns.push({
                        title: year.toString(),
                        data: 'flights_' + year,
                    });
                }

                const thead = $(`${tableID} thead`);
                const headerRow = $('<tr></tr>');
                columns.forEach((col) => {
                    headerRow.append(`<th class="text-center px-3">${col.title}</th>`);
                });
                thead.html(headerRow);

                $(tableID).DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    ajax: {
                        url: '/admin/airlines',
                        type: 'GET',
                        data: {
                            tab: 'reports',
                            ...filters,
                        },
                        dataSrc: function(json) {
                            const years = [...Array(currentYear - startYear + 1).keys()].map(
                                (i) => startYear + i
                            );
                            json.data.forEach((row) => {
                                years.forEach((year) => {
                                    const key = `flights_${year}`;
                                    if (!row.hasOwnProperty(key)) {
                                        row[key] = 0;
                                    }
                                });
                            });
                            return json.data;
                        },
                    },
                    columns: columns,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500],
                        [10, 25, 50, 100, 500]
                    ],
                });
            }

            loadTableData();


            $('#generateButton').on('click', function() {
                var selectedAirlines = $('select[name="airline[]"]').val();
                var selectedAirports = $('select[name="airport[]"]').val();
                var dateFrom = $('input[name="date_from"]').val();
                var dateTo = $('input[name="date_to"]').val();
                var selectedMonths = $('select[name="month[]"]').val();
                var selectedYears = $('select[name="year[]"]').val();
                var period = $('#tabSelector').val();
                var type = $('select[name="type"]').val();


                let tableID, sectionID;
                if (period === 'monthly') {
                    tableID = '#kt_airline_reports_monthly';
                    sectionID = '#monthly';
                } else if (period === 'yearly') {
                    tableID = '#kt_airline_reports_yearly';
                    sectionID = '#yearly';
                } else if (period === 'quarterly') {
                    tableID = '#kt_airline_reports_quarterly';
                    sectionID = '#quarterly';
                } else if (period === 'weekly') {
                    tableID = '#kt_airline_reports_weekly';
                    sectionID = '#weekly';
                } else if (period === 'weekdays') {
                    tableID = '#kt_airline_reports_weekdays';
                    sectionID = '#weekdays';
                } else if (period === 'daily') {
                    tableID = '#kt_airline_reports_daily';
                    sectionID = '#daily';
                }

                if (!tableID || !sectionID) {
                    console.error("Invalid period or table configuration.");
                    return;
                }

                if ($.fn.DataTable.isDataTable(tableID)) {
                    $(tableID).DataTable().clear().destroy();
                }

                $('.content-section').hide();
                $(sectionID).show();

                $(`${tableID} thead`).empty();

                var columns = [{
                        title: 'No',
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        title: 'Airline',
                        data: 'name'
                    },
                    {
                        title: 'ICAO',
                        data: 'icao'
                    },
                    {
                        title: 'IATA',
                        data: 'iata'
                    },
                    {
                        title: 'Total Flights',
                        data: 'flights_count'
                    }
                ];

                if (period === 'monthly') {
                    var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ];

                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        selectedYears.forEach(function(year) {
                            selectedMonths.forEach(function(month) {
                                var monthIndex = parseInt(month) - 1;
                                var monthYear = monthNames[monthIndex] + ', ' + year;
                                var columnKey = 'flights_' + month + '_' + year;

                                columns.push({
                                    data: columnKey,
                                    title: monthYear,
                                });
                            });
                        });
                    } else {
                        alert('Please select at least one month and one year.');
                        return;
                    }
                }


                // if (period === 'yearly') {
                //     if (selectedYears && selectedYears.length > 0) {
                //         selectedYears.forEach(function(year) {
                //             columns.push({
                //                 data: 'flights_' + year,
                //                 title: year
                //             });
                //         });
                //     } else {
                //         alert('Please select at least one year.');
                //         return;
                //     }
                // }

                if (period === 'quarterly') {
                    if (selectedYears && selectedYears.length > 0) {
                        selectedYears.forEach(function(year) {
                            for (var quarter = 1; quarter <= 4; quarter++) {
                                columns.push({
                                    data: 'flights_Q' + quarter + '_' + year,
                                    title: 'Q' + quarter + ', ' + year
                                });
                            }
                        });
                    } else {
                        alert('Please select at least one year.');
                        return;
                    }
                }

                if (period === 'weekly') {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        const selectedYear = selectedYears[0];
                        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                            'Oct', 'Nov', 'Dec'
                        ];

                        selectedMonths.forEach(month => {
                            const daysInMonth = new Date(selectedYear, month, 0).getDate();
                            const firstDay = new Date(selectedYear, month - 1, 1);
                            const weeksInMonth = Math.ceil((daysInMonth + firstDay.getDay()) / 7);

                            for (let week = 1; week <= weeksInMonth; week++) {
                                const weekKey =
                                `week_${month}_${week}_${selectedYear}`; // Match with server keys
                                const title = `${monthNames[month - 1]} Week ${week}`;

                                columns.push({
                                    data: weekKey,
                                    title: title
                                });
                            }
                        });
                    } else {
                        alert('Please select at least one month and one year.');
                        return;
                    }
                }


                if (period === 'weekdays') {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                            'Oct', 'Nov', 'Dec'
                        ];

                        selectedYears.forEach(year => {
                            selectedMonths.forEach(month => {
                                const daysInMonth = new Date(year, month, 0).getDate();

                                for (let day = 1; day <= daysInMonth; day++) {
                                    const date = new Date(year, month - 1, day);
                                    const formattedDate = date.toISOString().split('T')[0]
                                        .replace(/-/g, '_');
                                    const columnTitle =
                                        `${String(day).padStart(2, '0')} ${monthNames[month - 1]} ${date.toLocaleDateString('en-US', { weekday: 'long' })}, ${year}`;

                                    columns.push({
                                        data: formattedDate,
                                        title: columnTitle,
                                    });
                                }
                            });
                        });
                    } else {
                        alert('Please select at least one month and one year.');
                        return;
                    }
                }


                if (period === 'daily') {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        selectedYears.forEach(function(year) {
                            selectedMonths.forEach(function(month) {
                                var daysInMonth = new Date(year, month, 0)
                            .getDate(); // Get number of days in the month

                                for (var day = 1; day <= daysInMonth; day++) {
                                    var date = new Date(year, month - 1, day);
                                    var formattedDate = date.toISOString().split('T')[0]
                                        .replace(/-/g, '_'); // e.g., 2024_01_01
                                    var columnTitle = date.toLocaleDateString('en-US', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric',
                                    });

                                    columns.push({
                                        data: formattedDate,
                                        title: columnTitle,
                                    });
                                }
                            });
                        });
                    } else {
                        alert('Please select at least one month and one year.');
                        return;
                    }
                }


                if (period === 'yearly') {
                    if (dateFrom && dateTo) {
                        const fromYear = new Date(dateFrom).getFullYear();
                        const toYear = new Date(dateTo).getFullYear();

                        for (let year = fromYear; year <= toYear; year++) {
                            columns.push({
                                data: 'flights_' + year,
                                title: year.toString(),
                            });
                        }
                    } else if (selectedYears && selectedYears.length > 0) {
                        selectedYears.forEach(function(year) {
                            columns.push({
                                data: 'flights_' + year,
                                title: year.toString(),
                            });
                        });
                    } else {
                        alert('Please select at least one year or provide From and To dates.');
                        return;
                    }
                }




                var thead = $(`${tableID} thead`);
                var headerRow = $('<tr></tr>');
                columns.forEach(col => {
                    headerRow.append(`<th class="text-center px-3 text-nowrap">${col.title}</th>`);
                });
                thead.append(headerRow);

                $(tableID).DataTable({
                    destroy: true,
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '/admin/airlines',
                        type: 'GET',
                        data: {
                            tab: 'reports',
                            airline: selectedAirlines,
                            airport: selectedAirports,
                            date_from: dateFrom,
                            date_to: dateTo,
                            month: selectedMonths,
                            year: selectedYears,
                            period: period,
                            type: type
                        },
                        dataSrc: function(json) {
                            const dynamicColumns = json.all_columns || [];
                            json.data.forEach(row => {
                                dynamicColumns.forEach(column => {
                                    if (!row.hasOwnProperty(column)) {
                                        row[column] = 0;
                                    }
                                });
                            });
                            return json.data;
                        }


                    },
                    columns: columns,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500],
                        [10, 25, 50, 100, 500]
                    ]
                });
                loadTableData(filters);
            });


        });
    </script>
@endpush
