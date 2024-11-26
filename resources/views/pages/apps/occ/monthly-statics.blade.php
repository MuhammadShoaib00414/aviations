<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet"/>
    @section('title')
        Monthly Statistics
    @endsection
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            margin-top: 0.15rem;
            font-weight: 500;
        }

        .input:focus ~ label,
        input:valid ~ label,
        select:valid ~ label,
        textarea:valid ~ label {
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
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep w-200px">Monthly Statistics</a></li>
            </ul>
        </div>
    </div>


    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4 ">
                    <label class="mb-0 w-60px">Airline</label>
                    <select class="input rounded h-25px multiselect" id="airline_id" name="airlines_ids[]"
                            multiple>
                        @foreach ($airlines as $airline )
                            <option value="{{ $airline->id }}">
                                {{$airline->iata}} | {{$airline->icao}} | {{$airline->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                            multiple>
                        @foreach ( $handling as $codes)
                            <option value="{{$codes->iata_code}}">
                                {{$codes->icao_code}} | {{$codes->iata_code}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                               class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input value="{{ old('toDate') }}" id="toDate" name="toDate"
                           class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4   ">
                    <div class=" d-flex align-items-center">
                        <input id="includeSSR" type="checkbox" class="h-15px w-17px mt-8">
                        <label class="bg-transparent fs-3 mt-6">
                            Include SSR </label>

                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end pe-4">
                <button id="reset" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="vg8z6f">
                    Reset
                    <i class="fa-refresh  fa-solid"></i></button>
                <button id="generate" type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="8uokhd">
                    Generate
                    <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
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
    <div class="row mt-2">
        <div class="col searchCol ps-12">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                {{-- <form method="GET" id="searchForm"> --}}
                {{-- <input type="text" name="search" id="search" class="form-control" placeholder="Search..." value="{{ request('search') }}"> --}}
                {{-- <input type="text" data-kt-docs-table-filter="search" name="search"
                 class="input rounded py-2 w-250px ps-4" placeholder="Search" id="search" value="{{old('search') }}"> --}}
                {{-- </form> --}}
                <input type="text" data-kt-docs-table-filter="search"
                       class="input rounded py-2 w-250px ps-4" placeholder="Search" id="search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns pe-9">
                <button type="button" class="btn btn-primary btn-sm  me-6 w-95px" data-kt-menu-trigger="click"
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
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                                </button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table id="monthlyStaticsTable" class="table  dataTable mt-4 tableStandard">
            <thead>
            <tr>
                <th rowspan="3" class="px-4 align-middle">Date</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">Station</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">DEP FLT No</th>
                <th rowspan="3" class="px-4 align-middle">TO</th>
                <th rowspan="3" class="px-4 align-middle">STD</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">ARR FLT No</th>
                <th rowspan="3" class="px-4 align-middle ">FROM</th>
                <th rowspan="3" class="px-4 align-middle">STA</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Reg</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Type</th>
                <th rowspan="3" class="px-4 align-middle">ATA</th>
                <th rowspan="3" class="px-4 align-middle">ATD</th>
                <th colspan="2" class="px-4 align-middle text-nowrap">DL Code</th>
                <th colspan="4" class="px-4 align-middle">PAX</th>
                <th colspan="4" class="px-4 align-middle">Baggage</th>
                <th colspan="4" class="px-4 align-middle">Cargo</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">No. of CKIN Counters</th>
            </tr>
            <tr>
                <th rowspan="2" class="px-4 align-middle">Code</th>
                <th rowspan="2" class="px-4 align-middle">Time</th>
                <th class="px-4 align-middle" rowspan="2">IN</th>
                <th class="px-4 align-middle" rowspan="2">INF</th>
                <th class="px-4 align-middle" rowspan="2">OUT</th>
                <th class="px-4 align-middle" rowspan="2">INF</th>
                <th class="px-4 align-middle" colspan="2">IN</th>
                <th class="px-4 align-middle" colspan="2">OUT</th>
                <th class="px-4 align-middle" colspan="2">IN</th>
                <th class="px-4 align-middle" colspan="2">OUT</th>
            </tr>
            <tr>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

</x-default-layout>


{{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> --}}
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script>
    // Initialize multiselect dropdown
    $('.multiselect').multiselect({
        columns: 1,
        texts: {
            placeholder: 'Select',
            search: 'Search'
        },
        search: true,       // Enable search
        selectAll: true     // Enable "Select All" option
    });

    $(document).ready(function () {

        var includeSSR = $('#includeSSR').is(':checked');

        $('#monthlyStaticsTable').DataTable({
            processing: true,
            serverSide: false,
            searching: true,
            ajax: {
                url: '/Monthly-Statics-data', // API endpoint
                type: 'GET',
                data: function (d) {
                    d.airlines_ids = $('#airline_id').val();  // Ensure this is passed correctly
                    d.airport_iata_code = $('#airport').val();  // Ensure this is passed correctly
                    d.fromDate = $('#fromDate').val();  // Ensure this is passed correctly
                    d.toDate = $('#toDate').val();  // Ensure this is passed correctly
                    d.includeSSR = $('#includeSSR').is(':checked') ? 1 : 0;  // Ensure this is passed correctly
                },
                error: function (xhr, error, thrown) {
                    console.log('Error:', xhr.responseText);  // Log the error message for debugging
                }
            },
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            fixedHeader: true,
            scrollX: true,   // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 2,
            },

            columns: [
                {data: 'flight_datetime', name: 'flight_datetime'},       // Date
                {data: 'departure_airport_code', name: 'departure_airport_code'}, // Station
                {data: 'flight_info', name: 'flight_info'},               // DEP FLT No
                {data: 'arrival_airport_code', name: 'arrival_airport_code'}, // TO
                {
                    data: 'std', name: 'std',
                    render: function (data, type, row) {
                        return new Date(data).toLocaleTimeString('en-GB', {hour: '2-digit', minute: '2-digit'});
                    }
                },                               // STD
                {data: 'fo', name: 'fo'},                                 // ARR FLT No
                {data: 'arrival_airport_code', name: 'arrival_airport_code'}, // FROM
                {
                    data: 'statime', name: 'statime',
                    render: function (data, type, row) {
                        return new Date(data).toLocaleTimeString('en-GB', {hour: '2-digit', minute: '2-digit'});
                    }
                },                       // STA
                {data: 'ACR', name: 'ACR'},                               // A/C Reg
                {data: 'aircraft_type', name: 'aircraft_type'},           // A/C Type
                {
                    data: 'atatime', name: 'atatime',
                    render: function (data, type, row) {
                        return data ? new Date(data).toLocaleTimeString('en-GB', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '';
                    }
                },                       // ATA
                {
                    data: 'atd', name: 'atd',
                    render: function (data, type, row) {
                        return data ? new Date(data).toLocaleTimeString('en-GB', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '';
                    }
                },                               // ATD
                {
                    data: 'delay_type',
                    render: function (data, type, row) {
                        if (data) {
                            return `${row.delay_type} ${row.delay_code}`;
                        }
                        return data || 'N/A';
                    }, name: 'delay_type'
                },                 // DL Code - Code
                {
                    data: 'delay_time', name: 'delay_time',
                    render: function (data, type, row) {
                        if (data && data.length === 4) {
                            return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                        }
                        return data || 'N/A'; // Return original value or fallback
                    },
                },                 // DL Code - Time
                {data: 'pax_y_actual', name: 'pax_y_actual'},             // PAX - IN
                {data: 'pax_inf_actual', name: 'pax_inf_actual'},         // PAX - INF
                {data: 'pax_mvt_total', name: 'pax_mvt_total'},           // PAX - OUT
                {data: 'pax_mvt_inf', name: 'pax_mvt_inf'},               // PAX - INF
                {data: 'baggage_pcs', name: 'baggage_pcs'},                // Baggage IN - PCs
                {data: 'baggage', name: 'baggage'}, // Baggage IN - Wt
                {data: 'baggage_pcs', name: 'baggage_pcs'}, // Baggage OUT - PCs
                {data: 'baggage', name: 'baggage'},
                {data: 'cargo_pcs', name: 'cargo_pcs'},             // Cargo IN - PCs
                {data: 'cargo', name: 'cargo'},                     // Cargo IN - Wt
                {data: 'cargo_pcs', name: 'cargo_pcs'},
                {data: 'cargo', name: 'cargo'},
                {data: 'ckin_desk_no', name: 'ckin_desk_no', visible: false},

                // No. of CKIN Counters

            ],

            order: [[0, 'desc']] // Default sorting by the first column (flight_datetime) in ascending order

        });
        // Add click listener for the Generate button
        $('#generate').on('click', function () {
            // Check the state of the SSR checkbox
            var isSSRChecked = $('#includeSSR').is(':checked');

            // Update the visibility of the SSR-related columns dynamically

            table.column('ckin_desk_no:name').visible(isSSRChecked);
            // // Update the visibility of the CKIN Counters column
            // var ckinColumnIndex = table.column(':contains("No. of CKIN Counters")').index();
            // if (ckinColumnIndex !== undefined) {
            //     table.column(ckinColumnIndex).visible(isSSRChecked);
            // }

            // Reload the table data while respecting all filters
            table.ajax.reload();
        });
        // Reload DataTables on #generate button click
        $('#generate').on('click', function () {
            table.ajax.reload();
        });
        var table = $('#monthlyStaticsTable').DataTable();

        // // Custom search
        $('#search').on('keyup', function () {
            table.search(this.value).draw();
        });

        // Reset filter button functionality
        $('#reset').on('click', function () {
            // Reload the page, which resets all filters and the table
            location.reload();
        });


    });


</script>
