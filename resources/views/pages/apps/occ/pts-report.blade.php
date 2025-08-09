<x-default-layout>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    @section('title')
        PTS Report
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <style>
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
          #tableContainer .dataTables_length {
                padding-right: 1.25rem !important
            }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep">PTS Report</a></li>
            </ul>
        </div>
    </div>

    <form id="filterForm">

        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <label class="mb-0 w-60px ms-2">Airline</label>
                        <select autocomplete="off" class="input rounded" name="airlines_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airline" data-allow-clear="true"
                            id="airline_id" multiple="multiple">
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
                        <select class="input rounded h-25px" id="airport" name="airport_iata_code[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($handling as $codes)
                                <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Type</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio3"
                                name="deptsac" checked>
                            <select class="input ms-2 rounded h-25px type" id="type" name="type">
                                <option value="departure_airport_id"> Departure </option>
                                <option value="arrival_airport_id"> Arrival </option>
                                <option value="all"> All </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Sector</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio4"
                                name="deptsac">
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
                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-2">Flight Number</label>
                        </div>
                        <div class="d-flex">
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
                    <?php
                    $currentYear = date('Y');
                    $endYear = date('Y') - 2;
                    ?>
                    <div class="col-lg-2 col-sm-6 mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">Year</label>
                        </div>
                        <div class="d-flex">
                            <input type="radio" class="form-check-input w-17px h-15px mt-1-3 me-2" name="filterOption"
                                id="fromToRadioyear" checked>
                            <select name="year" id="yearSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Year</option>
                                <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                @for ($year = $currentYear - 1; $year >= $endYear; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Month</label>
                        </div>
                        <div class="d-flex">
                            <select name="month" id="monthSelect" class="input rounded h-25px ">
                                <option value="" selected disabled>Select Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                    </div>



                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">Period</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 me-2" type="radio">
                            <select id="periodSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Period</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter" type="radio"
                                name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate">
                            <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                                class="datepicker input rounded h-25px ms-2" disabled>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                        <label class="my-0 ms-2">To </label>
                        <input id="toDate" name="toDate" class="datepicker input  rounded h-25px" disabled>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end">
                        <button id="reset" type="button"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                            fdprocessedid="vg8z6f">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                            Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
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

    <div class="row mt-2">
        <div class="col mt-1 ">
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
            </div>
        </div>
    </div>
    <div id="errorMessage" style="display: none; color: red; margin-bottom: 10px;"></div>

    <div class="data-table table-responsive" id="tableContainer" style="display: none;">
        <table id="PtsTable" class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead class="h-20px">
                <tr>
                    {{-- <th class="text-center align-middle text-nowrap px-5" rowspan="2">No</th> --}}
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Date</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Station</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">DEP
                        FLT No</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">To</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">STD</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">ARR
                        FLT No</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">From</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">STA</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2"> A/C Reg</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">A/C Type</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">ATA</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">ATD</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Delay Code</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Jetway/Steps</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Jetway On</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">First Pax Off</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Last Pax Off</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Cleaners On Board</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Fuelling Started</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Pre Boarding Started</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Cleaners Off</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Pilot Headset</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Board Pax</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">All Pax On Board</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Gate Bags Collected By
                        Loading Team</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Loadsheet Onboard</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">All Doors Closed</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Tug Connected</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Jetway Off</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Pushback</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Final Walk Around</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">All Doors & Panels Are Closed
                    </th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Back Steps Used</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Cabin Bags At Check-In</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Cabin Bags At Gate</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Ckin Open</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">Ckin Close</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">MHB AHL</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">MHB OHD</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="2">MHB DPR</th>

                </tr>
                <tr>
                    <th class="text-center align-middle text-nowrap px-10">Code</th>
                    <th class="text-center align-middle text-nowrap px-10">Time</th>
                </tr>
            </thead>
            <tbody>

            </tbody>

        </table>
    </div>
</x-default-layout>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

<script>
    $(document).ready(function() {
        let table;

        function initializeDataTable() {

            table = $('#PtsTable').DataTable({
                processing: true,
                serverSide: false,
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
                    leftColumns: 3,
                },
                initComplete: function() {
                    const $tableWrapper = $('#PtsTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: {
                    url: '/occ/pts-report-data',
                    type: 'GET',
                    data: function(d) {
                        d.airlines_ids = $('#airline_id').val();
                        d.airport_iata_code = $('#airport').val();
                        d.flight_number = $('#flightnumber').val();
                        d.type = $('#type').val();
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                        d.year = $('#yearSelect').val();
                        d.month = $('#monthSelect').val();
                        d.period = $('#periodSelect').val();
                        d.itern = $('#itern').val();
                    },
                    error: function(xhr, status, error) {
                        const response = xhr.responseJSON;
                        if (response && response.error) {
                            $('#errorMessage').text(response.message).show();
                            $('#tableContainer').hide();

                        } else {
                            $('#errorMessage').text('An unexpected error occurred.').show();
                        }
                        console.error('❌ AJAX Error:', error);
                        console.log('❌ Response Text:', xhr.responseText);
                    }
                },
                columns: [{
                        data: 'flight_datetime',
                        name: 'flight_datetime'
                    }, // Date
                    {
                        data: 'departure_airport_code',
                        name: 'departure_airport_code'
                    }, // Station
                    {
                        data: 'flight_info',
                        name: 'flight_info'
                    }, // DEP FLT No
                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // TO
                    {
                        data: 'std',
                        name: 'std',

                    }, // STD
                    {
                        data: 'fo',
                        name: 'fo'
                    }, // ARR FLT No
                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // FROM
                    {
                        data: 'statime',
                        name: 'statime',

                    }, // STA
                    {
                        data: 'ACR',
                        name: 'ACR'
                    }, // A/C Reg
                    {
                        data: 'aircraft_type',
                        name: 'aircraft_type'
                    }, // A/C Type
                    {
                        data: 'atatime',
                        name: 'atatime',

                    }, // ATA
                    {
                        data: 'atd',
                        name: 'atd',

                    },
                    {
                        data: 'delay_type',
                        render: function(data, type, row) {
                            if (data) {
                                return ` <span class="text-danger"">${row.delay_type} ${row.delay_code} </span>`;
                            }
                            return data || '';
                        },
                        name: 'delay_type'
                    }, // DL Code - Code
                    {
                        data: 'delay_time_combined',
                        name: 'delay_time',
                        render: function(data, type, row) {
                            if (data && data.length === 4) {
                                return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                            }
                            return data || '';
                        },
                    },
                    {
                        data: 'jetway_steps',
                        name: 'jetway_steps',
                    },
                    {
                        data: 'jetway_on',
                        name: 'jetway_on',
                    },
                    {
                        data: 'first_pax_off',
                        name: 'first_pax_off',
                    },
                    {
                        data: 'last_pax_off',
                        name: 'last_pax_off',
                    },
                    {
                        data: 'clearners_on_board',
                        name: 'clearners_on_board',
                    },
                    {
                        data: 'fueling_start',
                        name: 'fueling_start',
                    },
                    {
                        data: 'boarding_start_time',
                        name: 'boarding_start_time',
                    },
                    {
                        data: 'clearners_off_board',
                        name: 'clearners_off_board',
                    },
                    {
                        data: 'pilot_headset',
                        name: 'pilot_headset',
                    },
                    {
                        data: 'board_pax',
                        name: 'board_pax',
                    },
                    {
                        data: 'accepted_pax',
                        name: 'accepted_pax',
                    },
                    {
                        data: 'first_bag_loaded',
                        name: 'first_bag_loaded',
                    },
                    {
                        data: 'loadsheet_on_board',
                        name: 'loadsheet_on_board',
                    },
                    {
                        data: 'all_doors_closed',
                        name: 'all_doors_closed',
                    },
                    {
                        data: 'tug_connected',
                        name: 'tug_connected',
                    },
                    {
                        data: 'jetway_steps_off',
                        name: 'jetway_steps_off',
                    },
                    {
                        data: 'pushback',
                        name: 'pushback',
                    },
                    {
                        data: 'final_walk_around',
                        name: 'final_walk_around',
                    },
                    {
                        data: 'all_doors_and_panels_are_closed',
                        name: 'all_doors_and_panels_are_closed',
                    },
                    {
                        data: 'back_steps_used',
                        name: 'back_steps_used',
                    },
                    {
                        data: 'cabin_bags_at_checkin',
                        name: 'cabin_bags_at_checkin',
                    },
                    {
                        data: 'cabin_bags_at_gate',
                        name: 'cabin_bags_at_gate',
                    },
                    {
                        data: 'ckin_open',
                        name: 'ckin_open',
                    },
                    {
                        data: 'ckin_closed',
                        name: 'ckin_closed',
                    },
                    {
                        data: 'mhb_ahl',
                        name: 'mhb_ahl',
                    },
                    {
                        data: 'mhb_ohd',
                        name: 'mhb_ohd',
                    },
                    {
                        data: 'mhb_dhr',
                        name: 'mhb_dhr',
                    },
                ]
            });
            // Dynamic column visibility handler
            table.on('draw.dt', function() {
                const startColumnIndex = 14; // First jetway_steps column index
                const columnCount = table.columns().indexes().length;

                for (let colIdx = startColumnIndex; colIdx < columnCount; colIdx++) {
                    const column = table.column(colIdx);
                    const columnData = column.data().toArray(); // Convert to plain array

                    const hasData = columnData.some(value => {
                        return value !== null &&
                            value !== undefined &&
                            value !== '' &&
                            !(typeof value === 'string' && value.trim() === '');
                    });

                    // Toggle visibility based on data presence
                    column.visible(hasData);

                    // Debugging: Log column name and visibility status
                    // console.log(`Column ${colIdx}: ${column.header().innerText} - Visible: ${hasData}`);
                }
            });

            // Trigger initial check after table initialization
            table.draw();
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            if ($.fn.DataTable.isDataTable('#PtsTable')) {
                table.destroy();
            }
            initializeDataTable();
            $('#tableContainer').show();
        });

        $('#reset').on('click', function() {

            $('#airport').val('').trigger('change');
            $('#airline_id').val('').trigger('change');
            $('#type').val('departure_airport_id');
            $('#itern').multiselect('reset');
            $('#flightnumber').multiselect('reset');
            $('#periodSelect').val('');
            $('#monthSelect').val('');
            $('#yearSelect').val('');
            $('#fromDate').val('');
            $('#toDate').val('');

            $('#tableContainer').hide();
            if ($.fn.DataTable.isDataTable('#OpsTable')) {
                table.destroy();
            }
            // location.reload();
        });
    });
</script>






















{{-- Filters --}}

<script>
    $(document).ready(function() {
        $('input[name="filterOption"]').on('change', function() {
            if ($(this).attr('id') === 'fromToRadioyear') {
                $('.datepicker').prop('disabled', true);
                $('.datepicker').val('');
                $('#monthSelect').prop('disabled', false);
                $('#yearSelect').prop('disabled', false);
                $('#periodSelect').prop('disabled', false);
            } else if ($(this).attr('id') === 'datepickerRadio') {
                $('.datepicker').prop('disabled', false);
                $('#monthSelect').val('').prop('disabled', true);
                $('#yearSelect').val('').prop('disabled', true);
                $('#periodSelect').val('').prop('disabled', true);
            }
        });

        $('#selectContainer5').show();
        $('input[name="deptsac"]').on('change', function() {
            $('#selectContainer6').show();
            $('#selectContainer5').hide();
            $('.type').prop('disabled', true);
            $('.type').val('departure_airport_id')
            if ($(this).attr('id') === 'radio3') {
                $('#selectContainer5').show();
                $('#selectContainer6').hide();
                $('.type').prop('disabled', false);
            } else if ($(this).attr('id') === 'radio4') {
                $('.type').val('all')
            }
        });
    });


    document.addEventListener("DOMContentLoaded", function() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const periodSelect = document.getElementById('periodSelect');


        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth() + 1;
        const currentDay = currentDate.getDate();


        yearSelect.value = currentYear;
        monthSelect.value = currentMonth;


        function updatePeriodOptions(selectedYear, selectedMonth) {

            periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';


            const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();


            const monthlyOption = document.createElement('option');
            monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
            monthlyOption.textContent = 'Monthly';
            periodSelect.appendChild(monthlyOption);


            const biMonthly1Option = document.createElement('option');
            biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${selectedMonth}`;
            biMonthly1Option.textContent = 'Bi-Monthly 1-15';
            periodSelect.appendChild(biMonthly1Option);

            const biMonthly2Option = document.createElement('option');
            biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`;
            biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
            periodSelect.appendChild(biMonthly2Option);

            // Auto-select the appropriate period if it's the current year and month
            if (selectedYear === currentYear && selectedMonth === currentMonth) {
                if (currentDay <= 15) {
                    biMonthly1Option.selected = true;
                } else {
                    biMonthly2Option.selected = true;
                }
            }
        }


        yearSelect.addEventListener('change', function() {
            const selectedYear = parseInt(this.value) || currentYear;
            const selectedMonth = parseInt(monthSelect.value) || currentMonth;
            updatePeriodOptions(selectedYear, selectedMonth);
        });

        monthSelect.addEventListener('change', function() {
            const selectedMonth = parseInt(this.value) || currentMonth;
            const selectedYear = parseInt(yearSelect.value) || currentYear;
            updatePeriodOptions(selectedYear, selectedMonth);
        });


        updatePeriodOptions(currentYear, currentMonth);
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
                '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') +
                '</span> | ' +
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
            return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
        }
    }

    $('#airport').on('select2:select', function(e) {
        const selectedValue = e.params.data.id;
        const $select = $(this);
        if (selectedValue === "select-all") {
            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                true);
            $select.trigger('change');
            $select.select2("close");
        }
    });

    $('#airport').on('change', function() {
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


    $('#airline_id').select2({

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
                '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
                '<span class="airline-option-icao">' + option.element.dataset.icao + '</span> | ' +
                option.text.split('|')[2].trim() +
                '</div>'
            );
        }
        return $option;
    }

    $('#airline_id').on('select2:select', function(e) {
        const selectedValue = e.params.data.id;
        const $select = $(this);
        if (selectedValue === "select-all") {
            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
            $select.trigger('change');
            $select.select2("close");
        }
    });

    $('#airline_id').on('change', function() {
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
