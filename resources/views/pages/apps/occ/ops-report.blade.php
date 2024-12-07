<x-default-layout>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        OPS Report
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

        .disabled {
            pointer-events: none;
            /* Prevent interactions */
            background-color: #e9ecef;
            /* Light gray background */
            color: #6c757d;
            /* Gray text */
        }

        .d-none {
            display: none;
        }

        .disabled-dropdown {
            pointer-events: none;
            opacity: 0.5;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">OPS Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Airline</label>
                    <select class="input rounded h-25px multiselect" id="airline_id" name="airlines_ids[]" multiple>
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}">
                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px ms-2">Airport</label>
                    <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                        multiple>
                        @foreach ($handling as $codes)
                            <option value="{{ $codes->iata_code }}">
                                {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-6 mb-0 mt-1 ms-lg-9">Type</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio3"
                            name="deptsac">
                        <select class="input ms-2 rounded h-25px type" id="type" name="type">
                            <option value="departure_airport_id"> Departure </option>
                            <option value="arrival_airport_id"> Arrival </option>
                            <option value="all"> All </option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Sector</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio4"
                            name="deptsac">
                        <!-- Container for the first select -->
                        <div id="selectContainer5" class="input-container ms-2 content"
                            style="display: none; width: 100%">
                            <select id="depsac" class="input rounded h-25px" disabled>
                                <option>Select</option>
                            </select>
                        </div>
                        <div id="selectContainer6" class="input-container ms-2 content"
                            style="display: none; width: 100%">

                            <select class="input rounded h-25px ms-2 multiselect" name="itern[]" id="itern"
                                multiple>
                                @foreach ($itineraries as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-2 mb-0 mt-1">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        {{-- <select class="input  rounded h-25px ms-2  ">
                            <option value="airline1">Flight Number 1</option>
                            <option value="airline2">Flight Number 2</option>
                            <option value="airline3">Flight Number 3</option>
                        </select> --}}
                        <select class="input rounded h-25px multiselect" id="flightnumber" name="flight_number[]"
                            multiple>
                            @foreach ($flightno as $codes)
                                <option value="{{ $codes->flight_info }}">
                                    {{ $codes->flight_info }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col mx-4 mt-4">
                    <div>
                        <label class="fs-7 my-0 ms-2">Period</label>
                    </div>
                    <div class="d-flex">
                        <select id="periodSelect" class="input rounded h-25px">
                            <option value="" disabled selected>Select Period</option>
                            <option value="Yearly">Yearly</option>
                            <option value="Quarterly">Quarterly</option>
                            <option value="Monthly">Monthly</option>
                            <option value="Weekly">Weekly</option>
                            {{-- <option value="Daily">Daily</option> --}}
                            <option value="Daily">Days</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4">
                    <div>
                        <label class="fs-7 my-0 ms-2">Month</label>
                    </div>
                    <!-- Container for the second select -->

                    <div class="d-flex">
                        <div id="selectContainer3" class="input-container content"
                            style="display: none; width: 100%">
                            <select name="month[]" id="monthSelect" class="input rounded h-25px ms-2 multiselect"
                                multiple>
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
                        <div id="selectContainer4" class="input-container content"
                            style="display: none; width: 100%">
                            <select id="yearSelect1" class="input rounded h-25px" disabled>
                                <option>Select</option>
                            </select>
                        </div>
                    </div>
                </div>
                <?php
                $currentYear = date('Y');
                ?>
                <div class="col mx-4 mt-4">
                    <div>
                        <label class="fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3 radio-filter1" type="radio"
                            name="filterOption" id="radio1" data-target="#selectContainer1,#selectContainer2"
                            style="margin-right: 8px;">

                        <!-- Container for the first select -->
                        <div id="selectContainer1" class="input-container content"
                            style="display: none; width: 100%">
                            <select id="yearSelect1" class="input rounded h-25px" disabled>
                                <option>Select</option>
                            </select>
                        </div>

                        <!-- Container for the second select -->
                        <div id="selectContainer2" class="input-container content"
                            style="display: none; width: 100%">
                            <select name="year[]" id="yearSelect" class="input rounded h-25px  multiselect" multiple>
                                @for ($year = 2018; $year <= $currentYear; $year++)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col mx-4 mt-4">
                    <div>
                        <label class="fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3 radio-filter" type="radio"
                            name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate">
                        <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                            class="datepicker input rounded h-25px ms-2" disabled>
                    </div>
                </div>
                <div class="col mx-4 mt-4">
                    <label class="my-0 ms-2">To </label>
                    <input id="toDate" name="toDate"
                        class="datepicker
                      input  rounded h-25px" disabled>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-4">
                    <button id="reset" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button id="generate" type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="8uokhd">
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
    {{-- <div id="yearlyButtonContainer" class="mt-3 d-none">
        <button class="btn btn-primary">Yearly Button 1</button>
        <button class="btn btn-primary">Yearly Button 2</button>
    </div> --}}
    {{-- <div id="yearlyButtonContainer" class=" d-flex flex-wrap mb-3 mt-3 d-none">
        @for ($year = 2018; $year <= $currentYear; $year++)
            <button
                type="button"
                class="btn btn-primary m-1 year-button"
                data-year="{{ $year }}">
                {{ $year }}
            </button>
        @endfor
    </div> --}}
    <!-- Hidden input to store selected years -->
    {{-- <input type="hidden" name="year[]" id="selectedYears"> --}}
    <div id="yearlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="quarterlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
        <!-- Quarterly buttons will be dynamically added here -->
    </div>
    <div id="monthButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="weeklyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="dailyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div class="row mt-2">
        <div class="col searchCol ps-5">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" id="search" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
                    Export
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
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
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

    <div class="data-table table-responsive">
        <table id="OpsTable" class="table dataTable mt-4 tableStandard">
            <thead>
                <tr>
                    <th rowspan="2" class="px-4 align-middle">Date</th>
                    <th rowspan="2" class="px-4 align-middle text-nowrap">Flight No.</th>
                    <th rowspan="2" class="px-4 align-middle">From</th>
                    <th rowspan="2" class="px-4 align-middle">TO</th>
                    <th rowspan="2" class="px-4 align-middle">Notes</th>
                    <th rowspan="2" class="px-4 align-middle">CAPT</th>
                    <th rowspan="2" class="px-4 align-middle">A/C</th>
                    <th rowspan="2" class="px-4 align-middle">STD</th>
                    <th rowspan="2" class="px-4 align-middle">PTD</th>
                    <th rowspan="2" class="px-4 align-middle">ATD</th>
                    <th rowspan="2" class="px-4 align-middle">ABN</th>
                    <th rowspan="2" class="px-4 align-middle">PKD</th>
                    <th colspan="2" class="px-4 align-middle">Delay Code</th>
                    <th colspan="3" class="px-4 align-middle">PAX</th>
                    <th rowspan="2" class="px-4 align-middle">Baggage</th>
                    <th rowspan="2" class="px-4 align-middle">MAIL</th>
                    <th rowspan="2" class="px-4 align-middle">CARGO</th>
                    <th rowspan="2" class="px-4 align-middle">STA</th>
                    <th rowspan="2" class="px-4 align-middle">PTA</th>
                    <th rowspan="2" class="px-4 align-middle">ATA</th>
                    <th rowspan="2" class="px-4 align-middle">TDN</th>
                    <th rowspan="2" class="px-4 align-middle">DEP</th>
                    <th rowspan="2" class="px-4 align-middle">REM.FUEL</th>
                </tr>
                <tr>
                    <th class="px-4 align-middle">Code</th>
                    <th class="px-4 align-middle">Time</th>
                    <th class="px-4 align-middle">BKD</th>
                    <th class="px-4 align-middle">ACT</th>
                    <th class="px-4 align-middle">INF</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

    </div>
</x-default-layout>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script>
    // document.querySelectorAll('.radio-filter').forEach(radio => {
    //         radio.addEventListener('change', function () {
    //             // Disable all inputs and selects
    //             document.querySelectorAll('.input').forEach(el => {
    //                 el.disabled = true;
    //             });

    //             // Enable the target input or select
    //             const target = document.querySelector(this.getAttribute('data-target'));
    //             if (target) {
    //                 target.disabled = false;
    //             }
    //         });
    //     });
    // document.querySelectorAll('.radio-filter').forEach((radio) => {
    //     radio.addEventListener('change', function () {
    //         document.querySelectorAll('.input').forEach((select) => {
    //             select.disabled = true; // Disable all select inputs
    //         });
    //         const target = document.querySelector(this.dataset.target);
    //         if (target) {
    //             target.disabled = false; // Enable the target select input
    //         }
    //     });
    // });
    $('.multiselect').multiselect({
        columns: 1,
        texts: {
            placeholder: 'Select',
            search: 'Search'
        },
        search: true, // Enable search
        selectAll: true // Enable "Select All" option
    });

    $(document).ready(function() {
        let selectedDay = null; // Track selected day
        let selectedWeek = null; // Track selected week
        let selectedMonth = null; // Track selected month
        let selectedQuarter = null; // Track selected quarter
        let selectedYear = null; // Track selected year

        // Month names array
        const monthly = [{
                name: 'January',
                value: 1
            },
            {
                name: 'February',
                value: 2
            },
            {
                name: 'March',
                value: 3
            },
            {
                name: 'April',
                value: 4
            },
            {
                name: 'May',
                value: 5
            },
            {
                name: 'June',
                value: 6
            },
            {
                name: 'July',
                value: 7
            },
            {
                name: 'August',
                value: 8
            },
            {
                name: 'September',
                value: 9
            },
            {
                name: 'October',
                value: 10
            },
            {
                name: 'November',
                value: 11
            },
            {
                name: 'December',
                value: 12
            }
        ];

        // Generate buttons for each month
        const container = $('#monthButtonContainer');
        monthly.forEach((month) => {
            const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" data-month="${month.value}">
                        ${month.name}
                      </button>`);
            container.append(button);
        });

        // Generate buttons for each year (last 10 years)
        const currentYear = new Date().getFullYear();
        const yearContainer = $('#yearlyButtonContainer');
        for (let i = currentYear; i >= currentYear - 6; i--) {
            const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 year-button" data-year="${i}">
                            ${i}
                          </button>`);
            yearContainer.append(button);
        }
        // Generate quarterly buttons
        const quarters = [{
                name: 'Q1 (Jan-Mar)',
                value: 1
            },
            {
                name: 'Q2 (Apr-Jun)',
                value: 2
            },
            {
                name: 'Q3 (Jul-Sep)',
                value: 3
            },
            {
                name: 'Q4 (Oct-Dec)',
                value: 4
            }
        ];

        const quarterlyContainer = $('#quarterlyButtonContainer');
        quarters.forEach((quarter) => {
            const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 quarter-button" data-quarter="${quarter.value}">
                        ${quarter.name}
                      </button>`);
            quarterlyContainer.append(button);
        });
        // Week names array
        const weekly = [{
                name: 'Week 1 (1-7)',
                value: 1
            },
            {
                name: 'Week 2 (8-14)',
                value: 2
            },
            {
                name: 'Week 3 (15-21)',
                value: 3
            },
            {
                name: 'Week 4 (22-28)',
                value: 4
            },
            {
                name: 'Week 5 (29-31)',
                value: 5
            }
        ];

        // Generate buttons for each week
        const weeklyContainer = $('#weeklyButtonContainer');
        weekly.forEach((week) => {
            const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 week-button" data-week="${week.value}">
                            ${week.name}
                          </button>`);
            weeklyContainer.append(button);
        });

        // Day names array (Monday to Sunday)
        const daysOfWeek = [{
                name: 'Monday',
                value: 1
            },
            {
                name: 'Tuesday',
                value: 2
            },
            {
                name: 'Wednesday',
                value: 3
            },
            {
                name: 'Thursday',
                value: 4
            },
            {
                name: 'Friday',
                value: 5
            },
            {
                name: 'Saturday',
                value: 6
            },
            {
                name: 'Sunday',
                value: 7
            }
        ];
        // Generate buttons for each day of the week
        const dailyContainer = $('#dailyButtonContainer');
        daysOfWeek.forEach((day) => {
            const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 day-button" data-day="${day.value}">
                            ${day.name}
                          </button>`);
            dailyContainer.append(button);
        });

        //     // Generate buttons for each day (1-31)
        //     const dailyContainer = $('#dailyButtonContainer');
        // for (let i = 1; i <= 31; i++) {
        //     const button = $(`<button class="btn btn-primary mx-2 my-2 day-button" data-day="${i}">
        //                         Day ${i}
        //                       </button>`);
        //     dailyContainer.append(button);
        // }
        // Handle dropdown change
        $('#periodSelect').on('change', function() {
            const selectedPeriod = $(this).val();

            if (selectedPeriod === 'Yearly') {
                $('#yearlyButtonContainer').removeClass('d-none');
                $('#monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                selectedMonth = null;
                selectedQuarter = null;
                selectedWeek = null;
                selectedDay = null;
            } else if (selectedPeriod === 'Monthly') {
                $('#monthButtonContainer').removeClass('d-none');
                $('#yearlyButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                selectedYear = null;
                selectedQuarter = null;
                selectedWeek = null;
                selectedDay = null;
            } else if (selectedPeriod === 'Quarterly') {
                $('#quarterlyButtonContainer').removeClass('d-none');
                $('#yearlyButtonContainer, #monthButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                selectedYear = null;
                selectedMonth = null;
                selectedWeek = null;
                selectedDay = null;
            } else if (selectedPeriod === 'Weekly') {
                $('#weeklyButtonContainer').removeClass('d-none');
                $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                selectedYear = null;
                selectedMonth = null;
                selectedQuarter = null;
                selectedDay = null;
            } else if (selectedPeriod === 'Daily') {
                $('#dailyButtonContainer').removeClass('d-none');
                $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer')
                    .addClass('d-none');
                selectedYear = null;
                selectedMonth = null;
                selectedQuarter = null;
                selectedWeek = null;
            } else {
                // Hide all if no valid option is selected
                $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                selectedYear = null;
                selectedMonth = null;
                selectedQuarter = null;
                selectedWeek = null;
                selectedDay = null;
            }

            // table.ajax.reload(); // Reload the table with the cleared filters
        });
        $('#OpsTable').DataTable({
            processing: true,
            serverSide: false,
            searching: true,
            ajax: {
                url: '/OPS-report-data', // API endpoint
                type: 'GET',
                data: function(d) {
                    d.airlines_ids = $('#airline_id').val(); // Ensure this is passed correctly
                    d.airport_iata_code = $('#airport').val(); // Ensure this is passed correctly
                    d.flight_number = $('#flightnumber').val(); // Ensure this is passed correctly
                    d.type = $('#type').val();
                    d.fromDate = $('#fromDate').val(); // Ensure this is passed correctly
                    d.toDate = $('#toDate').val(); // Ensure this is passed correctly
                    d.year = $('#yearSelect').val(); // Multi-select year
                    d.month = $('#monthSelect').val(); // Multi-select month
                    d.itern = $('#itern').val();
                    d.yearly = selectedYear; // Correctly assign selectedYear
                    d.monthly = selectedMonth;
                    d.quarterly = selectedQuarter; // Pass selected quarter
                    d.weekly = selectedWeek; // Pass selected week
                    d.daily = selectedDay; // Pass selected day

                    // Send the selected year
                    // d.year = selectedYear; // Send the selected year
                    // d.month = selectedMonth; // Send the selected month
                    console.log('Data being sent to the server:', d);
                },
                error: function(xhr, error, thrown) {
                    console.log('Error:', xhr.responseText); // Log the error message for debugging
                }
                // dataSrc: 'data',
            },
            paging: true,
            pageLength: 500,
            lengthMenu: [
                [10, 25, 50, 100, 500, -1],
                [10, 25, 50, 100, 500, "All"]
            ],
            fixedHeader: true,
            scrollX: true, // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 2, // Fix the first two columns
            },
            columns: [{
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'flight_info',
                    name: 'flight_info'
                },
                {
                    data: 'from',
                    name: 'from'
                },
                {
                    data: 'to',
                    name: 'to'
                },
                {
                    data: 'notes',
                    name: 'notes'
                },
                {
                    data: 'capt',
                    name: 'capt'
                },
                {
                    data: 'A/C',
                    name: 'a_c'
                },
                {
                    data: 'std',
                    name: 'std'
                },
                {
                    data: 'ptd',
                    name: 'ptd'
                },
                {
                    data: 'atd',
                    name: 'atd'
                },
                {
                    data: 'abn',
                    name: 'abn'
                },
                {
                    data: 'pkd',
                    name: 'pkd'
                },
                {
                    data: 'dlcode',
                    name: 'dlcode'
                },
                {
                    data: 'delay_time',
                    name: 'delay_time'
                },
                {
                    data: 'pax_bkd',
                    name: 'pax_bkd'
                },
                {
                    data: 'pax_act',
                    name: 'pax_act'
                },
                {
                    data: 'pax_inf',
                    name: 'pax_inf'
                },
                {
                    data: 'baggage',
                    name: 'baggage'
                },
                {
                    data: 'mail',
                    name: 'mail'
                },
                {
                    data: 'cargo',
                    name: 'cargo'
                },
                {
                    data: 'sta',
                    name: 'sta'
                },
                {
                    data: 'pta',
                    name: 'pta'
                },
                {
                    data: 'ata',
                    name: 'ata'
                },
                {
                    data: 'tdn',
                    name: 'tdn'
                },
                {
                    data: 'dep',
                    name: 'dep'
                },
                {
                    data: 'rem_fuel',
                    name: 'rem_fuel'
                },
            ],
            order: [
                [0, 'desc']
            ], // Default sorting by the first column
        });
        var table = $('#OpsTable').DataTable();

        $('#search').on('keyup', function() {
            table.search(this.value).draw();
        });

        $('#generate').on('click', function() {
            table.ajax.reload();
        });

        $('#reset').on('click', function() {
            location.reload();
        });
        // Handle month button click
        $(document).on('click', '.month-button', function() {
            selectedMonth = $(this).data(
            'month'); // Update selectedMonth with the clicked month's value
            $('.month-button').removeClass('active'); // Remove active class from all buttons
            $(this).addClass('active'); // Add active class to the clicked button

            console.log('Selected Month:', selectedMonth); // Debugging output

            table.ajax.reload(); // Automatically reload the table
        });

        $(document).on('click', '.year-button', function() {
            selectedYear = $(this).data('year'); // Set selectedYear
            $('.year-button').removeClass('active'); // Highlight the selected button
            $(this).addClass('active');
            console.log('Selected Year:', selectedYear); // Debugging output
            table.ajax.reload(); // Automatically reload the table

        });

        $(document).on('click', '.quarter-button', function() {
            selectedQuarter = $(this).data('quarter'); // Update selectedQuarter
            $('.quarter-button').removeClass('active'); // Remove active class from all buttons
            $(this).addClass('active'); // Add active class to the clicked button

            console.log('Selected Quarter:', selectedQuarter); // Debugging output

            table.ajax.reload(); // Reload the table
        });

        // Handle week button click
        $(document).on('click', '.week-button', function() {
            selectedWeek = $(this).data('week'); // Update selectedWeek
            $('.week-button').removeClass('active'); // Remove active class from all buttons
            $(this).addClass('active'); // Add active class to the clicked button

            console.log('Selected Week:', selectedWeek); // Debugging output

            table.ajax.reload(); // Reload the table
        });
        // Handle day button click
        $(document).on('click', '.day-button', function() {
            selectedDay = $(this).data('day'); // Update selectedDay
            $('.day-button').removeClass('active');
            $(this).addClass('active');
            console.log('Selected Day:', selectedDay);
            table.ajax.reload(); // Reload the table
        });
        $(document).ready(function() {
            $(".radio-filter").on("click", function() {
                const targetFields = $(this).data("target").split(",");

                if (this.checked) {
                    // Enable the fields
                    targetFields.forEach(function(fieldId) {
                        $(fieldId).prop("disabled", false);
                    });
                } else {
                    // Uncheck and disable fields
                    $(this).prop("checked", false);
                    targetFields.forEach(function(fieldId) {
                        $(fieldId).prop("disabled", true);
                    });
                }
            });

            // Optional: Deselect other radios if this one is checked (if they are in the same group)
            $(".radio-filter").on("change", function() {
                if (this.checked) {
                    $(".radio-filter1").not(this).each(function() {
                        const otherFields = $(this).data("target").split(",");
                        $(this).prop("checked", false); // Uncheck other radios
                        otherFields.forEach(function(fieldId) {
                            $(fieldId).prop("disabled",
                            true); // Disable their fields
                        });
                    });
                }
            });
        });


        // $(document).ready(function () {
        //     $(".radio-filter1").on("click", function () {
        //         const targetFields = $(this).data("target").split(",");

        //         if (this.checked) {
        //             // Enable the fields
        //             targetFields.forEach(function (fieldId) {
        //                 $(fieldId).prop("disabled", false);
        //             });
        //         } else {
        //             // Uncheck and disable fields
        //             $(this).prop("checked", false);
        //             targetFields.forEach(function (fieldId) {
        //                 $(fieldId).prop("disabled", true);
        //             });
        //         }
        //     });

        //     // Optional: Deselect other radios if this one is checked (if they are in the same group)
        //     $(".radio-filter1").on("change", function () {
        //         if (this.checked) {
        //             $(".radio-filter").not(this).each(function () {
        //                 const otherFields = $(this).data("target").split(",");
        //                 $(this).prop("checked", false); // Uncheck other radios
        //                 otherFields.forEach(function (fieldId) {
        //                     $(fieldId).prop("disabled", true); // Disable their fields
        //                 });
        //             });
        //         }
        //     });
        // });
        $(document).ready(function() {
            // Radio button change event
            // $('.content').show().prop('disabled', true);

            // $('input[name="filterOption"]').on('change', function () {
            //     const target = $(this).data('target'); // Get the target element(s) to toggle

            //     // Hide all content

            //     $('.content1').hide().prop('disabled', true);

            //     if ($(this).is(':checked')) {
            //         // Show the targeted elements and enable them
            //         $(target).show().prop('disabled', false);
            //         $('.content').hide().prop('disabled', true);
            //     } else {
            //         $('.content').show().prop('disabled', true);
            //     }
            // });
            $('#selectContainer1').show();
            $('#selectContainer4').show();

            $('input[name="filterOption"]').on('change', function() {
                // Hide all content
                $('#selectContainer2').hide();
                $('#selectContainer3').hide();

                // Show the content corresponding to the checked radio button
                if ($(this).attr('id') === 'radio1') {
                    $('#selectContainer2').show();
                    $('#selectContainer3').show();
                    $('#selectContainer1').hide();
                    $('#selectContainer4').hide();
                    $('.datepicker').prop('disabled', true);
                    $('.datepicker').val('');

                } else if ($(this).attr('id') === 'datepickerRadio') {
                    $('#selectContainer1').show();
                    $('#selectContainer4').show();
                    $('.datepicker').prop('disabled', false);
                    $('#yearSelect').multiSelect('select_all');

                }
            });

            $('#selectContainer5').show();
            $('.type').prop('disabled', true);

            $('input[name="deptsac"]').on('change', function() {
                // Hide all content
                $('#selectContainer6').show();
                $('#selectContainer5').hide();
                $('.type').prop('disabled', true);
                $('.type').val('departure_airport_id')

                // Show the content corresponding to the checked radio button
                if ($(this).attr('id') === 'radio3') {
                    $('#selectContainer5').show();
                    $('#selectContainer6').hide();

                    $('.type').prop('disabled', false);
                } else if ($(this).attr('id') === '') {
                    // $('#selectContainer5').hide();


                    // $('.datepicker').prop('disabled', false);

                } else if ($(this).attr('id') === 'radio3') {
                    $('#content3').show();
                } else {
                    $('#content1').show();
                }
            });
            // $(document).ready(function () {
            //     $('#radio1').on('change', function () {
            //         if ($(this).is(':checked')) {
            //             // Show the second select container and hide the first
            //             $('#selectContainer1').hide();
            //             $('#selectContainer2').show();
            //         } else if($(this).is(':unchecked')) {
            //             // Show the first select container and hide the second
            //             $('#selectContainer1').show();
            //             $('#selectContainer2').hide();
            //         }
            //     });
        });
    });
</script>
