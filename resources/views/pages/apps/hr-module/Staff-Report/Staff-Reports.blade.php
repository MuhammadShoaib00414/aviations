<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <style>

    </style>
    @section('title')
        Staff Report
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
        #staffExportRosterTable tr,
        #staffAllocationTable tr{
            background: white !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">Staff Report</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        @can('Roster & Hours Report View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#Roster-&-Hours-Reports" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active">
                    Roster & Hours Reports
                </a>
            </li>
        @endcan

        @can('Expiry Report View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#Expiry-Reports" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    id="airline_info" tabindex="-1">
                    Expiry Report
                </a>
            </li>
        @endcan

        @can('Expiry Summary Report View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#Expiry-Summary-Report" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    id="airline_service" tabindex="-1">
                    Expiry Summary Report
                </a>
            </li>
        @endcan
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="Roster-&-Hours-Reports" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="card my-2">
                <form id="FilterReportForm">
                    <div class="card-body py-3 px-5">
                        <div class="row justify-content-center">
                            <h4 class="text-muted">Filter Criteria</h4>
                            <hr class="m-0">
                            <div class="col-lg-3 col-sm-6 mt-4 ">
                                <label class="mb-0 ms-2">Airline</label>
                                <select class="input rounded h-25px multiselect" id="airline_id" name="airline_ids[]"
                                    multiple>

                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}">
                                            {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>

                            <div class="col-lg-2 col-sm-6 mt-4  ">
                                <label class="mb-0 ms-2">Airport</label>
                                <select class="input rounded h-25px" data-control="select2" id="airport_id">
                                    <option disabled selected>Select Airport</option>
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->iata_code }} | {{ $airport->icao_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4  ">
                                <label class="mb-0 ms-2">SLA</label>
                                <select class="input rounded h-25px multiselect" id="sla_service_id"
                                    name="sla_service_id[]" multiple>

                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}">
                                            {{ $service->abbr }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-3 col-sm-6 mt-4  ">
                                <label class="mb-0 ms-2">Department</label>
                                <select class="input rounded h-25px" data-control="select2" id="department_id">
                                    <option disabled selected>Select Department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-2 col-sm-6 mt-4  ">
                                <div>
                                    <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Flight Number</label>
                                </div>
                                <div class="d-flex">
                                    <input class="form-check-input w-17px h-15px mt-1-3 me-2" id="flightcheckbox"
                                        type="radio">
                                    <select class="input rounded h-25px ms-2 multiselect flight_multiselect"
                                        id="flight_id" name="flight_id[]" multiple>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-start">
                            {{-- <div class="col-lg-2 col-sm-6 mt-2 d-flex justify-content-end align-items-center">
                                <label class="mt-6 mb-0">Export & Allocation Report</label>
                                <input type="radio" class="input h-15px w-15px mt-6">
                            </div> --}}
                            <div class="col-lg-2 col-sm-6 mt-4 ">
                                <div>
                                    <label class=" fs-7 my-0 ms-lg-9">From</label>
                                </div>
                                <div class="d-flex">
                                    <input class="form-check-input w-17px h-15px mt-1-3" id="from_checkbox"
                                        type="radio">
                                    <input class="datepicker  input  rounded h-25px ms-2" id="from_date">
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4   ">
                                <label class="my-0 ms-2">To </label>
                                <input class="datepicker input  rounded h-25px" id="to_date">
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4  ">
                                <div>
                                    <label class=" fs-7 my-0 ms-lg-9">Year</label>
                                </div>
                                <div class="d-flex">
                                    <input class="form-check-input w-17px h-15px mt-1-3" id="year_checkbox"
                                        type="radio">
                                    <select class="input  rounded h-25px ms-2" id="year">
                                        <option disabled selected>Select Year</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4  ">
                                <div>
                                    <label class=" fs-7 my-0 ms-2">Month</label>
                                </div>
                                <div class="d-flex">

                                    <select class="input  rounded h-25px ms-2  " data-control="select2"
                                        id="month">
                                        <option disabled selected>Select Month</option>
                                        <option value="01">January</option>
                                        <option value="02">February</option>
                                        <option value="03">March</option>
                                        <option value="04">April</option>
                                        <option value="05">May</option>
                                        <option value="06">June</option>
                                        <option value="07">July</option>
                                        <option value="08">August</option>
                                        <option value="09">September</option>
                                        <option value="10">October</option>
                                        <option value="11">November</option>
                                        <option value="12">December</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-4   ">
                                <div>
                                    <label class=" fs-7 my-0 ms-2">Period</label>
                                </div>
                                <div class="d-flex">

                                    <select class="input  rounded h-25px ms-2" id="period">
                                        <option disabled selected>Select</option>
                                        <option value="1-15">1 to 15 Days</option>
                                        <option value="16-30">16 to 30 Days</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            <div class="col mx-4"></div>
                            <div class="col mx-4"></div>
                            <div class="col mx-4"></div>
                            <div class="col mx-4"></div>
                        </div>
                    </div>
                    <div class="card-footer p-3">
                        <div class="d-flex justify-content-end pe-3">
                            <button type="button" id="resetButton"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                                Reset
                                <i class="fa-refresh  fa-solid"></i></button>
                            <button type="submit"
                                class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                                Generate
                                <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
                                    viewBox="0 0 512.000000 512.000000" fill="white" stroke="white"
                                    preserveAspectRatio="xMidYMid meet">

                                    <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                        fill="#ffff">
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
                </form>
            </div>

            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                @can('Hours Report View')
                    <li class="nav-item-inner" role="presentation">
                        <a role="tab" aria-selected="true" href="#Hours-Report" data-bs-toggle="tab"
                            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent active">
                            Hours Report
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('Export Roster View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#Export-Roster" data-bs-toggle="tab"
                            tabindex="-1">
                            Export Roster
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('Staff Allocation Report View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#Staff-Allocation-Report" data-bs-toggle="tab"
                            tabindex="-1">
                            Staff Allocation Report
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('By Staff View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#By-Staff" data-bs-toggle="tab" tabindex="-1">
                            By Staff
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('Office Duties View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#Office-Duties" data-bs-toggle="tab"
                            tabindex="-1">
                            Office Duties
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('By Airline View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#By-Airline" data-bs-toggle="tab"
                            tabindex="-1">
                            By Airline
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('By Flight View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#By-Flight" data-bs-toggle="tab" tabindex="-1">
                            By Flight
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('By Flight Date View')
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative bg-transparent"
                            role="tab" aria-selected="false" href="#By-Flight-Date" data-bs-toggle="tab"
                            tabindex="-1">
                            By Flight Date
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

            </ul>
            <div class="tab-content">
                {{-- Hours Report Tab --}}
                <div class="tab-pane fade show active" id="Hours-Report" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="hoursSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="rosterHoursReportTable"
                            class="table dataTable tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    {{--                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th> --}}
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Airline</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Flight Number</th>
                                    <th class="px-5 align-middle" rowspan="2">Sector</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Service Type</th>
                                    <th class="px-5 align-middle" rowspan="2">Type</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Date Time</th>
                                    <th class="px-5 align-middle" rowspan="2">Type</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff Number</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">First Name</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Last Name</th>
                                    <th class="px-5 align-middle" rowspan="2">Department</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Base</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Service</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Start Date Time</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Release Date Time
                                    </th>
                                    <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Total Duration</th>
                                </tr>
                                <tr>
                                    <th>PLN</th>
                                    <th>ACT</th>
                                    <th>PLN</th>
                                    <th>ACT</th>
                                    <th>Planned</th>
                                    <th>Actual</th>
                                </tr>
                            </thead>
                            <tbody>


                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End Hours Report Tab --}}

                {{-- Export Roster Tab --}}
                <div class="tab-pane fade" id="Export-Roster" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="exportTableSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="staffExportRosterTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">Flight Number
                                        (Sector)
                                    </th>
                                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">STD</th>
                                    <th rowspan="2" nowrap="nowrap" class="px-5 align-middle">STA</th>
                                    @foreach ($services as $service)
                                        <th class="px-5" colspan="3">{{ $service->abbr }}</th>
                                    @endforeach

                                </tr>
                                <tr>
                                    @foreach ($services as $service)
                                        <th nowrap="nowrap" class="px-5">Staff</th>
                                        <th nowrap="nowrap" class="px-5">Start - PLN</th>
                                        <th class="px-5" nowrap="nowrap">End - PLN</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody id="exportRostter">

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End Export Roster Tab --}}

                {{-- Staff Allocation Tab --}}
                <div class="tab-pane fade" id="Staff-Allocation-Report" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="sattAllocationSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table class="table tableStandard table-bordered border-dark mt-0 align-middle"
                            id="staffAllocationTable">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5">Flight Number (Sector)</th>
                                    <th class="px-5" nowrap="nowrap">STD</th>
                                    <th nowrap="nowrap" class="px-5">STA</th>

                                    @foreach ($services as $service)
                                        <th class="px-5" nowrap="nowrap">{{ $service->abbr }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody id="allocation_report">

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End Staff Allocation Tab --}}

                {{-- By Staff Tab --}}
                <div class="tab-pane fade " id="By-Staff" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="byStaffSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="byStaffTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">No</th>
                                    <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Staff No</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">First Name</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Last Name</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Department</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">Cost Crnter</th>
                                    <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Company</th>
                                    <th class="px-5 align-middle" rowspan="3">Base</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="3">P/F</th>
                                    <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Office Duties</th>
                                    <th class="px-5 align-middle" colspan="4" nowrap="nowrap">Roster Hours</th>
                                    <th class="px-5 align-middle" rowspan="3" nowrap="nowrap">Office Breaks</th>
                                    <th class="px-5 align-middle" colspan="2" nowrap="nowrap">Total Hours</th>
                                </tr>
                                <tr>
                                    <th nowrap="nowrap" class="px-5" colspan="2">
                                        Planned Hours
                                    </th>
                                    <th nowrap="nowrap" class="px-5" colspan="2">
                                        Actual Hours
                                    </th>
                                    <th nowrap="nowrap" class="px-5" colspan="2">
                                        Planned Hours
                                    </th>
                                    <th nowrap="nowrap" class="px-5" colspan="2">
                                        Actual Hours
                                    </th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">
                                        Planned
                                    </th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">
                                        Actual
                                    </th>

                                </tr>
                                <tr>
                                    <th nowrap="nowrap" class="px-5">
                                        With Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        Without Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        With Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        Without Overlap
                                    </th>

                                    <th nowrap="nowrap" class="px-5">
                                        With Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        Without Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        With Overlap
                                    </th>
                                    <th nowrap="nowrap" class="px-5">
                                        Without Overlap
                                    </th>
                                </tr>
                            </thead>
                            <tbody>


                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End By Staff Tab --}}

                {{-- Office Duties Tab --}}
                <div class="tab-pane fade " id="Office-Duties" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="offlicDutySearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="officeDutyTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">No</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Staff No</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">First Name</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Last Name</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Department</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Cost Crnter</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Company</th>
                                    <th class="px-5 align-middle" rowspan="2">Base</th>
                                    <th nowrap="nowrap" class="px-5 align-middle" rowspan="2">Duty</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Planned</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">PLN-Duration</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" colspan="2">Actual</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">ACT-Duration</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">RMKS</th>
                                    <th class="px-5 align-middle" nowrap="nowrap" rowspan="2">Created At</th>
                                </tr>
                                <tr>
                                    <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">To</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">From</th>
                                    <th class="px-5 align-middle" nowrap="nowrap">To</th>
                                </tr>
                            </thead>
                            <tbody>


                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End Office Duties Tab --}}


                {{-- By Airline Tab --}}
                <div class="tab-pane fade " id="By-Airline" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">
                                <input type="text" data-kt-docs-table-filter="search" id="airlineSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="airlineDataTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5 w-1">No</th>
                                    <th class="px-5" nowrap="nowrap">Logo</th>
                                    <th nowrap="nowrap" class="px-5">Airline</th>
                                    <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                    <th nowrap="nowrap" class="px-5">Actual Hours</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End By Airline Tab --}}

                {{-- By Flight Tab --}}
                <div class="tab-pane fade " id="By-Flight" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="byFlightSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="flightDataTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5 w-1">No</th>
                                    <th class="px-5" nowrap="nowrap">Flight</th>
                                    <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                    <th nowrap="nowrap" class="px-5">Actual Hours</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End By Flight Tab --}}

                {{-- By Flight Date Tab --}}
                <div class="tab-pane fade " id="By-Flight-Date" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mb-2 mt-4">
                        <div class="col ms-0 searchCol ps-lg-10">
                            <div class="d-flex align-items-center position-relative my-1">

                                <input type="text" data-kt-docs-table-filter="search" id="flightDateSearch"
                                    name="datatables-search" class="input rounded py-2 w-250px ps-4"
                                    placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1 pe-lg-11">
                            <div class="d-flex justify-content-end exportBtns s9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset
                                                </button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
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
                        <table id="byFlightDateTable"
                            class="table tableStandard table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th nowrap="nowrap" class="px-5 w-1">No</th>
                                    <th class="px-5" nowrap="nowrap">Flight Number</th>
                                    <th class="px-5" nowrap="nowrap">SVC Type</th>
                                    <th nowrap="nowrap" class="px-5">STA</th>
                                    <th nowrap="nowrap" class="px-5">STD</th>
                                    <th class="px-5" nowrap="nowrap">ATA</th>
                                    <th class="px-5" nowrap="nowrap">ATD</th>
                                    <th nowrap="nowrap" class="px-5">Planned Hours</th>
                                    <th nowrap="nowrap" class="px-5">Actual Hours</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End By Flight Date Tab --}}


            </div>
        </div>
        <div class="tab-pane fade" id="Expiry-Reports" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.hr-module.Staff-Report.expiry-reports')
        </div>
        <div class="tab-pane fade" id="Expiry-Summary-Report" role="tabpanel" aria-labelledby="flightsTab-tab">
            @include('pages.apps.hr-module.Staff-Report.expiry_summary_reports')
        </div>
    </div>
    {{--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> --}}
    {{--    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script> --}}

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true, // Enable search
                    selectAll: true // Enable "Select All" option
                });


                $('#airport_id').select2({
                    placeholder: "Select Airport",
                });


                $('#month').select2({
                    placeholder: "Select Month",
                });

                $(document).on("change", "#airline_id", function() {
                    var airline_ids = $(this).val();
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "/get-flights-by-airline",
                        data: {
                            "airline_ids": airline_ids
                        }
                    };

                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_id').empty();

                            response.forEach(function(flight) {
                                let airportDetail = (flight.departure_airport?.iata_code ||
                                        '') +
                                    ' - ' +
                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);

                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: flight
                                        .isSelected // Optional: Check if flight is pre-selected
                                });

                                $('#flight_id').append(option);
                            });

                            $('#flight_id').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                });

            });
        </script>
    @endpush

</x-default-layout>


<script>
    $(document).ready(function() {

        //  Field Disable
        $('.form-check-input[type="checkbox"]').change(function() {
            var yearChecked = $('#year_checkbox').is(':checked');
            var monthChecked = $('#month_checkbox').is(':checked');
            var periodChecked = $('#period_checkbox').is(':checked');

            // If any of Year, Month, or Period checkboxes are checked, disable From and To date fields and their checkboxes
            if (yearChecked || monthChecked || periodChecked) {
                $('#from_checkbox, #to_date').prop('disabled', true);
                $('#from_date').prop('disabled', true);
            } else {
                $('#from_checkbox, #to_date').prop('disabled', false);
                $('#from_date').prop('disabled', false);
            }

            var fromChecked = $('#from_checkbox').is(':checked');
            if (fromChecked) {
                // Disable Year, Month, and Period fields and their checkboxes
                $('#year_checkbox, #month_checkbox, #period_checkbox').prop('disabled', true);
                $('#year, #month, #period').prop('disabled', true);
            } else {
                // Enable Year, Month, and Period fields and their checkboxes
                $('#year_checkbox, #month_checkbox, #period_checkbox').prop('disabled', false);
                $('#year, #month, #period').prop('disabled', false);
            }
        });

        // Reset button click handler
        $('#resetButton').on('click', function() {
            // Clear all form fields
            // Reset Select2 or multiselect fields

            $('.multiselect').each(function() {
                $(this).multiselect('reset'); // Reset the multiselect using its API
            });
            $('#airport_id').val(null).trigger('change');
            $('#department_id').val(null).trigger('change');
            $('#month').val(null).trigger('change');


            // Clear datepickers
            $('#from_date, #to_date').val('');

            // Uncheck checkboxes
            $('#flightcheckbox, #from_checkbox, #year_checkbox').prop('checked', false);

            // Clear period dropdown
            $('#period').val(null).trigger('change');

        });

        // Submit the form on button click
        $('#FilterReportForm').on('submit', function(e) {
            e.preventDefault();

            // Collect form data with conditional checks for checkboxes
            var formData = {
                airline_id: $('#airline_id').val(),
                airport_id: $('#airport_id').val(),
                sla_service_id: $('#sla_service_id').val(),
                department_id: $('#department_id').val(),
                flight_id: $('#flightcheckbox').is(':checked') ? $('#flight_id').val() : null,
                from_date: $('#from_checkbox').is(':checked') ? $('#from_date').val() : null,
                to_date: $('#from_checkbox').is(':checked') ? $('#to_date').val() : null,
                year: $('#year_checkbox').is(':checked') ? $('#year').val() : null,
                month: $('#month_checkbox').is(':checked') ? $('#month').val() : null,
                period: $('#period_checkbox').is(':checked') ? $('#period').val() : null
            };

            // Define async function to handle loading all reports
            async function loadReports() {
                try {
                    // Run all report loading functions in parallel
                    await Promise.all([
                        loadHoursReport(formData),
                        loadExportReport(formData),
                        loadStaffAllocationReport(formData),
                        loadByStaffReport(formData),
                        loadOfficeDutiesReport(formData),
                        loadAirlineReport(formData),
                        loadFlightReport(formData),
                        loadFlightDateReport(formData)
                    ]);
                } catch (error) {
                    console.error("Error loading reports:", error);
                }
            }

            // Call loadReports to fetch data for all tabs
            loadReports();
        });


        $('.tab-selector').click(function() {
            let tab = $(this).data('tab');
            let formData = {
                /* gather relevant data here as done above */
            };

            switch (tab) {
                case 'hoursReport':
                    loadHoursReport(formData);
                    break;
                case 'exportReport':
                    loadExportReport(formData);
                    break;
                case 'staffAllocation':
                    loadStaffAllocationReport(formData);
                    break;
                case 'byStaffReport':
                    loadByStaffReport(formData);
                    break;
                case 'officeDutiesReport':
                    loadOfficeDutiesReport(formData);
                    break;
                case 'airlineReport':
                    loadAirlineReport(formData);
                    break;
                case 'flightReport':
                    loadFlightReport(formData);
                    break;
                case 'flightDateReport':
                    loadFlightDateReport(formData);
                    break;
                default:
                    console.log("Invalid tab selected");
                    break;
            }
        });


        // Load Roster Hours Report
        function loadHoursReport(formData) {

            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#rosterHoursReportTable')) {
                $('#rosterHoursReportTable').DataTable().destroy();
            }

            // Initialize the DataTable with the new form data
            var hoursTable = $('#rosterHoursReportTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2
                },
                ajax: {
                    url: '/get-roster-hours-report',
                    type: 'GET',
                    data: formData,
                },

                // Columns configuration (assuming your response data matches these fields)
                columns: [
                    // { data: 'no', name: 'no' },

                    {
                        data: 'airline_logo', // Specify the data source
                        name: 'airline_logo', // Name it accordingly
                        render: function(data, type, row) {
                            return '<a href="' + '{{ url('/admin/airlines/list') }}/' + row.airline_id + '">' +
                                '<img src="' + data + '" class="w-80px" alt="Airline Logo">' +
                                '</a>';
                            // return '<img src="' + data +
                            //     '" class="w-80px" alt="Airline Logo">'; // Render the image
                        }
                    },
                    {
                        data: 'flight_number',
                        name: 'flight_number'
                    },
                    {
                        data: 'sector',
                        name: 'sector'
                    },
                    {
                        data: 'service_type',
                        name: 'service_type'
                    },
                    {
                        data: 'std_type',
                        name: 'std_type'
                    },
                    {
                        data: 'std_date_time',
                        name: 'std_date_time'
                    },
                    {
                        data: 'atd_type',
                        name: 'atd_type'
                    },
                    {
                        data: 'atd_date_time',
                        name: 'atd_date_time'
                    },
                    {
                        data: 'staff_number',
                        name: 'staff_number'
                    },
                    {
                        data: 'first_name',
                        name: 'first_name'

                    },
                    {
                        data: 'last_name',
                        name: 'last_name'
                    },
                    {
                        data: 'position',
                        name: 'position'
                    },
                    {
                        data: 'base',
                        name: 'base'
                    },
                    {
                        data: 'service',
                        name: 'service'
                    },
                    {
                        data: 'start_date_time',
                        name: 'start_date_time'
                    },
                    {
                        data: 'actual_start_date_time',
                        name: 'actual_start_date_time'
                    },
                    {
                        data: 'release_date_time',
                        name: 'release_date_time'
                    },
                    {
                        data: 'actual_release_date_time',
                        name: 'actual_release_date_time'
                    },
                    {
                        data: 'total_hours',
                        name: 'total_hours'
                    },
                    {
                        data: 'total_actual_hours',
                        name: 'total_actual_hours'
                    },

                ],

            });

            // Search functionality for the by Staff table
            $('#hoursSearch').on('keyup', function() {
                hoursTable.search($('#hoursSearch').val()).draw();
            });
        }


        // Export Roster Report

        function loadExportReport(formData) {
            // $('a[href="#Export-Roster"]').on('shown.bs.tab', function () {

            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#staffExportRosterTable')) {
                $('#staffExportRosterTable').DataTable().destroy();
            }

            // Initialize DataTable if it hasn't been initialized already
            var staffExportTable = $('#staffExportRosterTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                // scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },
                ajax: {
                    url: '/export-report',
                    type: 'GET',
                    data: formData,
                    dataSrc: '',
                    error: function(xhr, status, error) {
                        console.error('Error fetching staff export data:', error);
                    }
                },
                columns: [{
                        "data": "flight_number"
                    },
                    {
                        "data": "std"
                    },
                    {
                        "data": "sta"
                    },
                    @foreach ($services as $service)
                        {
                            "data": "{{ $service->abbr }}_staff"
                        }, {
                            "data": "{{ $service->abbr }}_time_in"
                        }, {
                            "data": "{{ $service->abbr }}_time_out"
                        },
                    @endforeach
                ],
                columnDefs: [{
                    targets: '_all',
                    className: 'align-middle',
                    createdCell: function(td, cellData, rowData, row, col) {
                        td.style.setProperty('border', '1px solid #dddd',
                        'important'); // Apply border with !important
                    }
                }]
            });

            // Search functionality for the by Staff table
            $('#exportTableSearch').on('keyup', function() {
                staffExportTable.search($('#exportTableSearch').val()).draw();
            });


            // });
        }


        // Staff Allocation Report
        function loadStaffAllocationReport(formData) {
            // $('a[href="#Staff-Allocation-Report"]').on('shown.bs.tab', function () {
            // Check if DataTable is already initialized
            // Destroy existing DataTable instance if it exists (this ensures the new data is loaded fresh)
            if ($.fn.DataTable.isDataTable('#staffAllocationTable')) {
                $('#staffAllocationTable').DataTable().destroy();
            }

            var staffAllocationTable = $('#staffAllocationTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                // scrollX: true,
                fixedColumns: {
                    leftColumns: 3
                },

                ajax: {
                    url: '/staff-allocation-report',
                    type: 'GET',
                    data: formData,
                    dataSrc: '',
                    error: function(xhr, status, error) {
                        console.error('Error fetching staff allocation data:', error);
                    }
                },
                columns: [{
                        "data": "flight_number"
                    },
                    {
                        "data": "std"
                    },
                    {
                        "data": "sta"
                    },
                    @foreach ($services as $service)
                        {
                            "data": "{{ $service->abbr }}"
                        },
                    @endforeach
                ],
                columnDefs: [{
                    targets: '_all',
                    className: 'align-middle',
                    createdCell: function(td, cellData, rowData, row, col) {
                        td.style.setProperty('border', '1px solid #dddd',
                        'important'); // Apply border with !important
                    }
                }]
            });

            // Search functionality for the by Staff table
            $('#sattAllocationSearch').on('keyup', function() {
                staffAllocationTable.search($('#sattAllocationSearch').val()).draw();
            });

            // });
        }


        // By Staff Report
        function loadByStaffReport(formData) {
            // $('a[href="#By-Staff"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#byStaffTable')) {
                $('#byStaffTable').DataTable().destroy(); // Destroy previous instance if it exists
            }

            var byStafftable = $('#byStaffTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4
                },

                ajax: {
                    url: '/get-staff-data',
                    type: 'GET',
                    data: formData,

                    error: function(xhr, status, error) {
                        console.error('Error fetching staff data:', error);
                    }
                },
                "columns": [{
                        "data": "no"
                    },
                    {
                        "data": "staff_no"
                    },
                    {
                        "data": "first_name"
                    },
                    {
                        "data": "last_name"
                    },
                    {
                        "data": "position"
                    },
                    {
                        "data": "cost_center"
                    },
                    {
                        "data": "company"
                    },
                    {
                        "data": "base"
                    },
                    {
                        "data": "pf"
                    },
                    {
                        "data": "planned_hours_with_overlap"
                    },
                    {
                        "data": "planned_hours_without_overlap"
                    },
                    {
                        "data": "actual_hours_with_overlap"
                    },
                    {
                        "data": "actual_hours_without_overlap"
                    },
                    {
                        "data": "roster_hours_planned_with_overlap"
                    },
                    {
                        "data": "roster_hours_planned_without_overlap"
                    },
                    {
                        "data": "roster_hours_actual_with_overlap"
                    },
                    {
                        "data": "roster_hours_actual_without_overlap"
                    },
                    {
                        "data": "office_breaks"
                    },
                    {
                        "data": "total_hours"
                    },
                    {
                        "data": "total_office_hours"
                    }

                ]
            });

            // Search functionality for the by Staff table
            $('#byStaffSearch').on('keyup', function() {
                byStafftable.search($('#byStaffSearch').val()).draw();
            });

            // });
        }

        // By Office Duty Report
        function loadOfficeDutiesReport(formData) {
            // $('a[href="#Office-Duties"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#officeDutyTable')) {
                $('#officeDutyTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            var officeDutyTable = $('#officeDutyTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedColumns: {
                    leftColumns: 4
                },
                ajax: {
                    url: '/get-office-duty-data',
                    type: 'GET',
                    data: formData,
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        console.error('Error fetching office duty data:', error);
                    }
                },
                columns: [{
                        data: 'no',
                        title: 'No'
                    },
                    {
                        data: 'staff_no',
                        title: 'Staff No'
                    },
                    {
                        data: 'first_name',
                        title: 'First Name'
                    },
                    {
                        data: 'last_name',
                        title: 'Last Name'
                    },
                    {
                        data: 'position',
                        title: 'Position'
                    },
                    {
                        data: 'cost_center',
                        title: 'Cost Center'
                    },
                    {
                        data: 'company',
                        title: 'Company'
                    },
                    {
                        data: 'base',
                        title: 'Base'
                    },
                    {
                        data: 'duty',
                        title: 'Duty'
                    },
                    {
                        data: 'planned_from',
                        title: 'Planned From'
                    },
                    {
                        data: 'planned_to',
                        title: 'Planned To'
                    },
                    {
                        data: 'planned_duration',
                        title: 'PLN-Duration'
                    },
                    {
                        data: 'actual_from',
                        title: 'Actual From'
                    },
                    {
                        data: 'actual_to',
                        title: 'Actual To'
                    },
                    {
                        data: 'actual_duration',
                        title: 'ACT-Duration'
                    },
                    {
                        data: 'remarks',
                        title: 'Remarks'
                    },
                    {
                        data: 'created_at',
                        title: 'Created At'
                    }
                ]
            });

            // Search functionality for the Airline table
            $('#offlicDutySearch').on('keyup', function() {
                officeDutyTable.search($('#offlicDutySearch').val()).draw();
            });

            // });
        }

        // By Airline Report

        function loadAirlineReport(formData) {
            // $('a[href="#By-Airline"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#airlineDataTable')) {
                $('#airlineDataTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            var airlineTable = $('#airlineDataTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                ajax: {
                    url: '/get-airline-data',
                    type: 'GET',
                    data: formData,
                    dataType: 'json',
                    error: function(xhr, status, error) {
                        console.error('Error fetching airline data:', error);
                    }
                },
                columns: [{
                        data: 'no',
                        title: 'No'
                    },
                    {
                        data: 'logo',
                        class: 'text-center',
                        title: 'Logo',
                        render: function(data, type, row) {
                            return `<img class="ops-airline-logo w-70px" src="${data}" />`;
                        }
                    },
                    {
                        data: 'airline',
                        class: 'text-center',
                        title: 'Airline'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center',
                        title: 'Planned Hours'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center',
                        title: 'Actual Hours'
                    }
                ]
            });

            // Search functionality for the Airline table
            $('#airlineSearch').on('keyup', function() {
                airlineTable.search($('#airlineSearch').val()).draw();
            });

            // });

        }

        // By Flight


        function loadFlightReport(formData) {
            // $('a[href="#By-Flight"]').on('shown.bs.tab', function () {

            if ($.fn.DataTable.isDataTable('#flightDataTable')) {
                $('#flightDataTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }


            var flighttable = $('#flightDataTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,
                ajax: {
                    url: '/get-flight-data',
                    type: 'GET',
                    data: formData,
                    error: function(xhr, status, error) {
                        console.error('Error fetching flight data:', error);
                    }
                },
                columns: [{
                        data: 'no',
                        class: 'text-center'
                    },
                    {
                        data: 'flight',
                        class: 'text-center'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center'
                    }
                ]
            });


            // Search functionality for the flight table
            $('#byFlightSearch').on('keyup', function() {
                flighttable.search($('#byFlightSearch').val()).draw();
            });


            // });

        }


        // By Flight Date
        function loadFlightDateReport(formData) {
            // $('a[href="#By-Flight-Date"]').on('shown.bs.tab', function () {
            var byFlightDate;

            if ($.fn.DataTable.isDataTable('#byFlightDateTable')) {
                $('#byFlightDateTable').DataTable()
                    .destroy(); // Destroy previous instance if it exists
            }

            byFlightDate = $('#byFlightDateTable').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                fixedHeader: true,


                ajax: {
                    url: '/get-flight-by-date', // URL to fetch flight data by date
                    type: 'GET',
                    data: formData,

                    error: function(xhr, status, error) {
                        console.error('Error fetching flight data:', error);
                    }
                },
                columns: [{
                        data: 'no',
                        class: 'text-center'
                    },
                    {
                        data: 'flight_number',
                        class: 'text-center'
                    },
                    {
                        data: 'svc_type',
                        class: 'text-center'
                    },
                    {
                        data: 'sta',
                        class: 'text-center'
                    },
                    {
                        data: 'std',
                        class: 'text-center'
                    },
                    {
                        data: 'ata',
                        class: 'text-center'
                    },
                    {
                        data: 'atd',
                        class: 'text-center'
                    },
                    {
                        data: 'planned_hours',
                        class: 'text-center'
                    },
                    {
                        data: 'actual_hours',
                        class: 'text-center'
                    }
                ]
            });

            $('#flightDateSearch').on('keyup', function() {
                byFlightDate.search($('#flightDateSearch').val()).draw();
            });


            // });
        }


    });
</script>
