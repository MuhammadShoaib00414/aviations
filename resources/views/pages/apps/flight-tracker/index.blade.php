<x-default-layout>
    @section('title')
        Flight Tracker
    @endsection

    @push('styles')
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <style>
            #flightMessages_filter {display: none;}.buttons-csv {display: none;}.buttons-excel {display: none;}.buttons-pdf {display: none;}.buttons-copy {display: none;}.buttons-print{display:none}#departure_all_filter {display: none;}#arrival_all_filter {display: none;}#all_flights_filter {display: none;}.departure_all_filter{display:none}

            .dataTables_wrapper .btn-group {
                display: none;
            }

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
            div.dataTables_wrapper div.bottom {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
            }
            .mt-1-3 {
                margin-top: 0.35rem
            }
            .card{
                --bs-card-box-shadow: 0px 4px 12px 0px rgba(0, 0, 0, .1);
            }

            .lightBlueBtn {
                background: #075aaa !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .redBtn {
                background: #eb2226 !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .greenBtn {
                background: rgb(12, 175, 85) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }

            .yellowBtn {
                background: rgb(240, 160, 11) !important;
                color: var(--bs-primary-inverse) !important;
                padding: 2px 4px 2px 4px !important;
                border-radius: 0.2rem;
                font-size: 0.65rem !important;
            }
            div.dataTables_wrapper div.bottom {
                display: flex;
                justify-content: space-between;
                margin-top: 10px;
            }
        </style>
    @endpush

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
            </ul>
        </div>
    </div>

    @php
        $airline_id = request()->input('airline_id')??"";
        $airlineIds = !empty($airline_id)?explode('-', $airline_id):[];

        $airport_id = request()->input('airport_id');
        $airportIds = !empty($airport_id)?explode('-', $airport_id):[];

        $flight_no = request()->input('flight_no');
        $flightNos = !empty($flight_no)?explode('-', $flight_no):[];

        $startDate = request()->input('start_date')??date("Y-m-d");
        $endDate = request()->input('end_date')??date("Y-m-d");
    @endphp

    <div class="card my-2">
        <form action="javascript:void(0)" id="searchForm">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col col-md-3 mx-4 mt-4 ">
                        <label class="mb-0 w-60px" for="airline_id">Airline</label>
                        <select name="airline_id" multiple id="airline_id" class="multiselect">
                            @if(isset($airlines) && count($airlines) > 0)
                                @foreach ($airlines as $airline)
                                    <option {{ in_array($airline->id, $airlineIds) ? 'selected' : '' }} value="{{$airline->id}}"><span>{{ $airline->icao }}</span> | <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col col-md-2 mx-4 mt-4  ">
                        <label class="mb-0 w-60px" for="airport_id">Airport</label>
                        <select name="airport_id" multiple id="airport_id" class="multiselect">
                            @if(isset($airports) && count($airports) > 0)
                                @foreach ($airports as $airport)
                                    <option {{ in_array($airport->id, $airportIds) ? 'selected' : '' }} value="{{$airport->id}}"><span>{{ $airport->icao_code ?? 'X' }}</span> | <span>{{ $airport->iata_code ?? 'X' }}</span></option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col mx-4 mt-4 col-md-2">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-7" for="flight_no">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio">

                            <select name="flight_no" multiple id="flight_no" class="multiselect">
                                <option value="">Select</option>
                            </select>

                        </div>
                    </div>

                    <div class="col mx-4 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-7" for="start_date">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                            <input id="start_date" name="start_date" class="datepicker  input  rounded h-25px ms-2  " value="{{ $startDate??date('Y-m-d') }}">
                        </div>
                    </div>

                    <div class="col mx-4 mt-4   ">
                        <label class="my-0" for="end_date">To </label>
                        <input id="end_date" name="end_date" class="datepicker input  rounded h-25px" value="{{ $endDate??date('Y-m-d') }}">
                    </div>
                </div>
            </div>

            <div class="card-footer p-3">
                <div class="d-flex justify-content-end pe-4">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4" fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px" fdprocessedid="8uokhd">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px" viewBox="0 0 512.000000 512.000000" fill="white" stroke="white" preserveAspectRatio="xMidYMid meet">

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
        </form>
    </div>

    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                <li class="nav-item-inner px-0" role="presentation">
                    <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active " data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1"> Flights</button>
                </li>
                @can('Flights Messages View')
                    <li class="nav-item-inner px-0" role="presentation">
                        <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 " data-bs-toggle="tab" href="#flightMessagesTab" aria-selected="false" role="tab" tabindex="-1"> Flight Messages</button>
                    </li>
                @endcan
            </ul>

            <div class="tab-content">
                <div class="tab-pane show active" id="flights" role="tabpanel">

                    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative active"
                                role="tab" aria-selected="false" href="#allFlightsTab" data-bs-toggle="tab" tabindex="-1">
                                All
                                <span class="underline"></span>
                            </a>
                        </li>

                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                                role="tab" aria-selected="true" href="#departureTab" data-bs-toggle="tab" tabindex="-1">
                                Departure
                                <span class="underline"></span>
                            </a>
                        </li>
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-0  text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="#arrivalTab" data-bs-toggle="tab" tabindex="-1">
                                Arrival
                                <span class="underline"></span>
                            </a>
                        </li>

                    </ul>

                    <div class="tab-content mt-5">
                        {{-- All Flights Begin --}}
                            <div class="tab-pane fade show active bg-color-white  w-100" id="allFlightsTab">
                                <div class="row">
                                    <div class="col searchCol">
                                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="mySearchButtonAllFlights" data-kt-docs-table-filter="search"
                                                name="datatables-search"  class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                                fdprocessedid="v4yw7m">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns pe-4">
                                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="4xjyo5">
                                                <i class="ki-duotone ki-exit-up fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Export
                                            </button>
                                            <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                                                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="fiq64q">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                                                    <option selected="" value="Y">Online</option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>

                                                        <div class="d-flex justify-content-end">
                                                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top" id="all_flights" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- All Flights End --}}

                        {{-- Departure Begin --}}
                            <div class="tab-pane fade show  bg-color-white  w-100" id="departureTab">
                                <div class="row">
                                    <div class="col searchCol">
                                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="mySearchButtonDeparture" data-kt-docs-table-filter="search"
                                                name="datatables-search"  class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                                fdprocessedid="v4yw7m">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns pe-4">
                                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="4xjyo5">
                                                <i class="ki-duotone ki-exit-up fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Export
                                            </button>
                                            <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                                                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="fiq64q">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                                                    <option selected="" value="Y">Online</option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>

                                                        <div class="d-flex justify-content-end">
                                                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top" id="departure_all" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- Departure Begin --}}

                        {{-- Arrival Begin --}}
                            <div class="tab-pane fade show bg-color-white  w-100" id="arrivalTab">
                                <div class="row">
                                    <div class="col searchCol">
                                        <div class="d-flex align-items-center position-relative mt-2 mb-0">
                                            <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            <input type="text" id="mySearchButtonArrival" data-kt-docs-table-filter="search"
                                                name="datatables-search"  class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                                fdprocessedid="v4yw7m">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 mb-0">
                                        <div class="d-flex justify-content-end exportBtns pe-4">
                                            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="4xjyo5">
                                                <i class="ki-duotone ki-exit-up fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Export
                                            </button>
                                            <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                                                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="fiq64q">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                                                    <option selected="" value="Y">Online</option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>

                                                        <div class="d-flex justify-content-end">
                                                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped table-sm  dataTable tableStandard border-top" id="arrival_all" role="grid">
                                        <thead class="text-center">
                                            <tr>
                                                <th class="text-center align-middle px-3 text-nowrap">Airline
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Flt No
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">Notes
                                                </th>
                                                <th class="text-center align-middle px-3 text-nowrap">A/C REG
                                                    (TYPE)</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ADEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STD</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DEP</th>
                                                <th class="text-center align-middle px-3 text-nowrap">DELAY CODE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TIME</th>
                                                <th class="text-center align-middle px-3 text-nowrap">GATE</th>
                                                <th class="text-center align-middle px-3 text-nowrap">POS</th>
                                                <th class="text-center align-middle px-3 text-nowrap">PAX</th>
                                                <th class="text-center align-middle px-3 text-nowrap">TOTAL</th>

                                                <th class="text-center align-middle px-3 text-nowrap">ADES</th>
                                                <th class="text-center align-middle px-3 text-nowrap">STA</th>
                                                <th class="text-center align-middle px-3 text-nowrap">ARR</th>
                                                <th class="text-center align-middle px-3 text-nowrap">FLT INFO
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        {{-- Arrival End --}}


                    </div>
                </div>

                <div class="tab-pane" id="flightMessagesTab" role="tabpanel">
                    <div class="row exportBtnsRow">
                        <div class="col searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" id="mySearchButtonMessages"
                                    data-kt-docs-table-filter="search" name="datatables-search"
                                     class="input rounded py-2 w-250px ps-4" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 mb-2">
                            <div class="d-flex justify-content-end exportBtns pe-4">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="4xjyo5">
                                    <i class="ki-duotone ki-exit-up fs-2">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    Export
                                </button>
                                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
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
                                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="fiq64q">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                        <div class="px-7 py-5">
                                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                        </div>
                                        <div class="separator border-gray-200"></div>
                                        <div class="px-7 py-5">
                                            <section class="mb-10">
                                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                                    <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- flightmessagestable --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-sm  dataTable tableStandard border-top"
                            id="flightMessages" role="grid" aria-describedby="flightMessages_info">
                            <thead class="text-center">
                                <tr>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="AIRLINE: activate to sort column ascending">Airline
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">Flt. No
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ADEP
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">DEP Time
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ADES
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">ARR Time
                                    </th>
                                    <th class="text-center align-middle px-3 text-nowrap"
                                        aria-controls="flightMessages" rowspan="1" colspan="1"
                                        aria-label="FLT: activate to sort column ascending">Messages
                                    </th>

                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

     @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            jQuery(document).ready(function() {
                var baseUrl = "{{ asset('') }}";

                $(document).on("change","#airline_id",function(){
                    var airline_ids = $(this).val();
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-airline-flight-numbers",
                        data: {"airline_ids":airline_ids}
                    };
                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_no').empty();
                            var flight_no = "{{$flight_no}}";
                            let flightNumbers = flight_no.split('-');
                            response.forEach(function (flight) {
                                let airportDetail = (flight.departure_airport?.iata_code || '') +
                                                    ' - ' +
                                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);
                                let isSelected = flightNumbers.includes(flight.id.toString());
                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: isSelected
                                });

                                $('#flight_no').append(option);
                            });

                            $('#flight_no').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                });

                loadFilter()

                function loadFilter(){
                    var airline_ids = {!! json_encode($airlineIds) !!};
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-airline-flight-numbers",
                        data: {"airline_ids":airline_ids}
                    };
                    request = $.ajax(requestData);
                    request.done(function(response) {
                        if (response && response.length) {
                            $('#flight_no').empty();
                            var flight_no = "{{$flight_no}}";
                            let flightNumbers = flight_no.split('-');
                            response.forEach(function (flight) {
                                let airportDetail = (flight.departure_airport?.iata_code || '') +
                                                    ' - ' +
                                                    (flight.arrival_airport?.iata_code || '');
                                let flightInfo = flight.flight_info.substring(2);
                                let isSelected = flightNumbers.includes(flight.id.toString());
                                let option = $('<option>', {
                                    value: flight.id,
                                    text: flightInfo + ' ' + airportDetail,
                                    selected: isSelected
                                });

                                $('#flight_no').append(option);
                            });

                            $('#flight_no').multiselect('reload');
                        }
                    });
                    request.fail(function(jqXHR, textStatus) {
                        console.log(textStatus);
                    });
                }

                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                    $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().fixedHeader.adjust();
                });


                $(document).on('submit','#searchForm',function(){
                    loadFlights();
                });

                $(document).on('click','.resetSearchForm',function(){
                    $("#searchForm")[0].reset();
                    loadFlights();
                });

                loadFlights();

                var flightColumns = [
                    {
                        "data": null,
                        "title": "Airline",
                        className: "p-2 text-center",
                        "render": function(data) {
                            var url = "/storage/airline_img/" + data.logo;
                            return "<img class='w-65px mh-21px' src='" + url + "' alt='Airline Logo'/>";
                        }
                    },
                    {
                        "data": null,
                        "title": "Flt No",
                        className: "text-nowrap",
                        render: function(data, type, row) {
                            return `<a href="/flight-tracker-history/${row.flight_id}" target="_blank">
                                        <div class='td-flt-no'>${row.fltflt_no}</div>
                                    </a>`;
                        }
                    },
                    {
                        "data": "notes",
                        "title": "Notes",
                        className: "",
                    },
                    {
                        "data": "ac_registration",
                        "title": "A/C REG (TYPE)",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-ac_registration'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "adep",
                        "title": "ADEP",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-adep'>" + data + "</div>";
                        }
                    },
                    {
                        "data": null,
                        "title": "STD",
                        className: "text-nowrap",
                        "render": function(data) {
                            return data.std.day_time !== '--' ? "<div class='td-STD'>" + data.std.day_time + "</div>" : ' ';
                        }
                    },
                    {
                        "data": "dep_time",
                        "title": "DEP",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-dep_time'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "flight_delays",
                        "title": "DL CODE",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-flight_delays'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "delayTime",
                        "title": "TIME",
                        className: "",
                        "render": function(data) {
                            return "<div class='td-delayTime'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "gate",
                        "title": "GATE",
                        className: "",
                        "render": function(data) {
                            return data ? "<div class='td-gate'>" + data + "</div>" : "";
                        }
                    },
                    {
                        "data": "pos",
                        "title": "POS",
                        className: "p-2"
                    },
                    {
                        "data": "pax_string",
                        "title": "PAX",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-pax_string'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "pax_total",
                        "title": "TOTAL",
                        className: "text-nowrap",
                        "render": function(data) {
                            return data != 0 ? "<div class='td-pax_total'>" + data + "</div>" : "";
                        }
                    },
                    {
                        "data": "ades",
                        "title": "ADES",
                        className: "",
                        "render": function(data) {
                            return "<div class='td-ades'>" + data + "</div>";
                        }
                    },
                    {
                        "data": null,
                        "title": "STA",
                        className: "text-nowrap p-2 text-center",
                        "render": function(data) {
                            return data.sta.day_time !== '--' ? data.sta.day_time : ' ';
                        }
                    },
                    {
                        "data": "arr_time",
                        "title": "ARR",
                        className: "text-nowrap",
                        "render": function(data) {
                            return "<div class='td-arr_time'>" + data + "</div>";
                        }
                    },
                    {
                        "data": "flt_info",
                        "title": "FLT INFO",
                        className: "text-nowrap p-2 text-start",
                        "render": function(data) {
                            return data;
                        }
                    }
                ];

                async function loadFlights() {
                    try {
                        var flight_no = "{{$flight_no}}";
                        flight_no = flight_no != ""?flight_no.split('-'):"";

                        if($('select[name="flight_no"]').val() != ""){
                            flight_no = $('select[name="flight_no"]').val();
                        }

                        var filter = {
                            airline_id: $('select[name="airline_id"]').val()??"",
                            airport_id: $('select[name="airport_id"]').val()??"",
                            flight_no: flight_no,
                            start_date: $('input[name="start_date"]').val()??"",
                            end_date:   $('input[name="end_date"]').val()??"",
                        };

                        var requestData = {
                            type: "GET",
                            dataType: "JSON",
                            url: baseUrl + "flight-tracker-data",
                            data: filter
                        };

                        const data = await $.ajax(requestData);

                        if (typeof data.success !== "undefined") {
                            var flightTables = data.flightTables;

                            var table_1 = $('#departure_all').DataTable();
                            table_1.destroy();
                            var table_1 = $('#departure_all').DataTable({
                                "data": flightTables["DEPARTURE"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                enableExport: true,
                                // dom: 'lfrtip',
                                // dom: 't<"bottom"ilp>',
                                // buttons: [
                                //     'copy', 'csv', 'excel', 'pdf', 'print'
                                // ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                // dom: 't<"top"ilp>',
                                processing: true,
                                serverSide: false,
                                searching: true,
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });

                            $('#mySearchButtonDeparture').on('keyup', function() {
                                table_1.search($('#mySearchButtonDeparture').val()).draw();
                            });

                            var table_2 = $('#arrival_all').DataTable();
                            table_2.destroy();
                            var table_2 = $('#arrival_all').DataTable({
                                "data": flightTables["ARRIVAL"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                enableExport: true,
                                // dom: 'lfrtip',
                                // dom: 't<"bottom"ilp>',
                                // buttons: [
                                //     'copy', 'csv', 'excel', 'pdf', 'print'
                                // ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                // dom: 't<"top"ilp>',
                                processing: true,
                                serverSide: false,
                                searching: true,
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });
                            $('#mySearchButtonArrival').on('keyup', function() {
                                table_2.search($('#mySearchButtonArrival').val()).draw();
                            });


                            var table_3 = $('#all_flights').DataTable();
                            table_3.destroy();
                            var table_3 = $('#all_flights').DataTable({
                                "data": flightTables["ALL"],
                                "bPaginate": true,
                                lengthChange: true,
                                fixedHeader: true,
                                scrollX: true,
                                enableExport: true,
                                // dom: 'lfrtip',
                                // dom: 't<"bottom"ilp>',
                                // buttons: [
                                //     'copy', 'csv', 'excel', 'pdf', 'print'
                                // ],
                                fixedColumns: {
                                    leftColumns:2,
                                },
                                paging: true,
                                pageLength: 500,
                                // dom: 't<"top"ilp>',
                                processing: true,
                                serverSide: false,
                                searching: true,
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                columns: flightColumns
                            });
                            $('#mySearchButtonAllFlights').on('keyup', function() {
                                table_3.search($('#mySearchButtonAllFlights').val()).draw();
                            });

                            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust().fixedHeader.adjust();
                            });
                        } else {
                            toastr.error(data.text, "Error!");
                        }
                    } catch (error) {
                        toastr.error("Request failed: " + error.statusText, "Error!");
                    } finally {
                        //Call Messages
                        flightMessages(filter);
                    }
                }

                function flightMessages(filter) {
                    var request;
                    var requestData = {
                        type: "GET",
                        dataType: "JSON",
                        url: baseUrl + "ft-flight-messages",
                        data: filter
                    };

                    request = $.ajax(requestData);
                    request.done(function(responseData) {
                        if ($.fn.DataTable.isDataTable('#flightMessages')) {
                            $('#flightMessages').DataTable().destroy();
                        }

                        var table = $('#flightMessages').DataTable({
                            columnDefs: [{
                                "defaultContent": "-",
                                "targets": "_all"
                            }],
                            "data": responseData,
                            "bPaginate": true,
                            lengthChange: true,
                            fixedHeader: true,
                            scrollX: true,
                            enableExport: true,
                            // dom: 'lfrtip',
                            // dom: 't<"bottom"ilp>',
                            // buttons: [
                            //     'copy', 'csv', 'excel', 'pdf', 'print'
                            // ],
                            fixedColumns: {
                                leftColumns:2,
                            },
                            paging: true,
                            pageLength: 500,
                            // dom: 't<"top"ilp>',
                            processing: true,
                            serverSide: false,
                            searching: true,
                            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],


                            // fixedHeader: true,
                            // scrollX: true,
                            // "bPaginate": false,
                            // dom: 'Bfrtip',
                            // buttons: [
                            //     'copy', 'csv', 'excel', 'pdf', 'print'
                            // ],
                            columns: [

                                {
                                    "data": null,
                                    "title": "Airline",
                                    className: "p-2 text-center",
                                    "render": function(data) {
                                        var url = baseUrl + "storage/airline_img/" + data.logo;
                                        return "<img class='ops-airline-logo w-60px mt-n1' src='" + url +
                                            "' alt='Airline Logo'/>";
                                    }
                                },
                                {
                                    "data": "fltflt_no",
                                    "title": "Flt No",
                                    className: "text-start text-nowrap p-2"
                                },
                                {
                                    "data": "adep",
                                    "title": "ADEP",
                                    className: "p-2"
                                },
                                {
                                    "data": null,
                                    "title": "DEP Time",
                                    className: "text-start text-nowrap p-2",
                                    "render": function(data) {
                                        if (data.atd.time != '--') {
                                            return 'ATD  ' + data.atd.time;
                                        } else if (data.etd.time != '--') {
                                            return 'ETD  ' + data.etd.time;
                                        } else if (data.ptd.time != '--') {
                                            return 'PTD  ' + data.ptd.time;
                                        }
                                    }
                                },
                                {
                                    "data": "ades",
                                    "title": "ADES",
                                    className: "p-2"
                                },
                                {
                                    "data": null,
                                    "title": "ARR Time",
                                    className: "text-start text-nowrap p-2",
                                    "render": function(data) {
                                        if (data.ata.time != '--') {
                                            return 'ATA  ' + data.ata.time;
                                        } else if (data.eta.time != '--') {
                                            return 'ETA  '+ data.eta.time;
                                        } else if (data.pta.time != '--') {
                                            return 'PTA  ' + data.pta.time;
                                        }
                                    }
                                },
                                {
                                    "data": "message_type_count",
                                    "title": "Messages",
                                    className: "p-2 w-50 text-start text-nowrap",
                                    "render": function(data) {
                                        if (Array.isArray(data)) {
                                            var messageTypes = data.map(function(item) {
                                                if (item.message_type == 'MVT' && item.is_arrival ==
                                                    0) {
                                                    return " <span class='py-2 label bg-color-green'>MVT D <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'MVT' && item
                                                    .is_arrival == 1) {
                                                    return " <span class='py-2 label bg-color-blue'>MVT A <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PSM') {
                                                    return " <span class='py-2 label bg-color-yellow'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PSM') {
                                                    return " <span class='py-2 label bg-color-yellow'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'PTM') {
                                                    return " <span class='py-2 label bg-color-pink'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'TPM') {
                                                    return " <span class='py-2 label bg-color-grayDark'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else if (item.message_type == 'LDM') {
                                                    return " <span class='py-2 label bg-color-red'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                } else {
                                                    return " <span class='py-2 label bg-color-purple'>" +
                                                        item.message_type +
                                                        " <span class='badge badge-primary rounded-pill'>" +
                                                        item.count + "</span></span>";
                                                }
                                            }).join('  '); // Join message types with commas
                                            return messageTypes;
                                        } else {
                                            return "no data available"; // Return the data as is if it's not an array
                                        }
                                    }
                                },
                            ]
                        });
                        $('#mySearchButtonMessages').on('keyup', function() {
                            table.search($('#mySearchButtonMessages').val()).draw();
                        });
                    });
                    request.fail(function(jqXHR, textStatus) {
                        // showMessage("Request failed: " + textStatus, "Error!", MESSAGE_DANGER, messageBlock);
                    });
                    request.always(function() {
                        // loading.delay(2000).fadeOut(500);
                    });
                }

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
        </script>
    @endpush
</x-default-layout>
