<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="{{asset('multiselect/jquery.multiselect.css')}}">
    @section('title')
    OTP-Network
    @endsection
    @push('styles')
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

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .input:focus~label,
            input:valid~label,
            select:valid~label,
            textarea:valid~label {
                transform: translateY(0%) scale(0.8);
            }

            .deleteBtn.w-25px.h-25px.d-flex.align-items-center.justify-content-center.rounded.me-2 {
                cursor: pointer;
            }

            hr {
                margin-top: 18px !important;
            }
        </style>
    @endpush
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">Network</a></li>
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
                    <select class="multiselect" name="airline_ids[]" multiple="multiple">
                        @foreach($airlines as $airline)
                            <option value="{{ $airline->id }}">
                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="multiselect" name="airport_id[]" multiple="multiple">
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">
                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class="mb-0 w-60px">Type</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <select class="multiselect" name="type[]" multiple="multiple">
                            @foreach ($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class="mb-0 w-60px">Sector</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"
                            value="sector1"> -->
                        <select class="multiselect" name="itinerary[]" multiple="multiple">
                            @foreach ($delayFlights->unique('itinerary') as $data)
                                <option value="{{ $data->itinerary }}">
                                    {{ $data->itinerary }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class="mb-0 w-90px">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <select class="multiselect" name="flights[]" multiple="multiple">
                            @foreach ($flights as $flight)
                                <option value="{{ $flight->id }}">
                                    {{ $flight->flight_info }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class="mb-0 w-60px">From</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <input class="datepicker  input  rounded h-25px ms-2" name="from_date">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4" name="to_date">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class="mb-0 w-60px">Year</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <select class="input  rounded h-25px ms-2" name="year" class="fillter">
                            <option value="">Select Year</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class="mb-0 w-60px">Month</label>
                    </div>
                    <div class="d-flex">
                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <select class="input  rounded h-25px ms-2 " name="fillter" class="fillter">
                            <option value="">Select Month</option>
                            @foreach ($months as $monthNumber => $monthName)
                                <option value="{{ $monthNumber }}">{{ $monthName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col mx-4 mt-4   ">
                    <div>
                        <label class="mb-0 w-60px">Period</label>
                    </div>
                    <div class="d-flex">

                        <!-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio" name="fillter"> -->
                        <select class="input  rounded h-25px ms-2" name="fillter" class="fillter">
                            <option value="">Select Period</option>
                            <option>Yearly</option>
                            <option>Monthly</option>
                            <option>Daily</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6"
                        id="resetBtn">
                        Reset <i class="fa-refresh fa-solid"></i>
                    </button>
                    <button type="submit" id="generateBtn"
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
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#dashboard" aria-selected="true" role="tab" tabindex="-1">
                Dashboard</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" id="service_sla" href="#delayedflights" aria-selected="false" role="tab"
                tabindex="-1">
                Delayed Flights</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane show active" id="dashboard" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row">
                <div class="col-6 mt-4">
                    <div class="BlueBg px-2 py-1 text-light">Punctuality</div>

                    <div class="data-table table-responsive  ">
                        <!-- <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Time</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-success"></div>
                                    </td>
                                    <td class="text-start">On-Time</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>
                                    </td>
                                    <td class="text-start">Within 15 mins</td>
                                    <td>4</td>
                                    <td>70%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>
                                    </td>
                                    <td class="text-start">Within 30 mins</td>
                                    <td>4</td>
                                    <td>70%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>
                                    </td>
                                    <td class="text-start">Within 60 mins</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="colorBox w-60px h-20px bg-danger"></div>
                                    </td>
                                    <td class="text-start">Above 60 mins</td>
                                    <td>12</td>
                                    <td>52%</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-start" colspan="2">
                                        Total
                                    </td>
                                    <td>365</td>
                                    <td>100%</td>
                                </tr>
                            </tbody>
                        </table> -->



                        <!-- <table id="filteredResults" class="table dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Time</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center loading-data">Loading...</td>
                                </tr>
                            </tbody>
                        </table> -->

                        <div class="data-table table-responsive">
                            <table class="table table-bordered table-striped align-middle" id="filteredResult">
                                <thead>
                                    <tr class="text-center">
                                        <th></th>
                                        <th class="text-nowrap px-4">Time</th>
                                        <th class="text-nowrap px-4">No.</th>
                                        <th class="text-nowrap px-4">%</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>



                    </div>
                </div>
                <div class="col-6 mt-4">
                    <div class="BlueBg px-2 py-1 text-light">Reasons Of Delay</div>
                    <div class="row mt-2">
                        <div class="col mt-1 ">
                            <div class="d-flex justify-content-end exportBtns pe-9">
                                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                    fdprocessedid="5ztvpj">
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
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                        fdprocessedid="sfj2f8">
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
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" style="height: 146px">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">Code</th>
                                    <th class="text-center align-middle text-nowrap px-5">Reason</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">Duration</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA RA</td>
                                    <td class="text-start text-nowrap">AIRCRAFT ROTATION</td>
                                    <td>62</td>
                                    <td>05:55</td>
                                    <td>34.3%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA AF</td>
                                    <td class="text-start text-nowrap">AIRPORT FCLTY / 3rd PTY SPT / LCL POWER</td>
                                    <td>18</td>
                                    <td>02:33</td>
                                    <td>9.9%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA TD</td>
                                    <td class="text-start text-nowrap">AIRCRAFT DEFECTS</td>
                                    <td>11</td>
                                    <td>02:50</td>
                                    <td>6.1%</td>
                                </tr>
                                <tr>
                                    <td class="text-start ps-3 text-nowrap">BA GA</td>
                                    <td class="text-start text-nowrap">TURNAROUND COORDINATION</td>
                                    <td>10</td>
                                    <td>02:02</td>
                                    <td>5.5%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div> -->

                    <div class="data-table table-responsive">
                        <table id="delayCodeTable" class="table dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">Code</th>
                                    <th class="text-center align-middle text-nowrap px-5">Reason</th>
                                    <th class="text-center align-middle text-nowrap px-5">No.</th>
                                    <th class="text-center align-middle text-nowrap px-5">%</th>
                                </tr>

                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" class="text-center loading-data">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
            <div class="row">
                <div class="col-6 mt-4">
                    <div class="BlueBg px-2 py-1 text-light">Punctuality</div>
                    <div id="kt_charts_widget_27_5" class="min-h-auto mb-3 h-250px"></div>
                </div>
                <div class="col-6 mt-4">
                    <div class="BlueBg px-2 py-1 text-light">Reasons Of Delay</div>
                    <div class="card-body pt-2 pb-4">
                        <div class="d-flex justify-content-center w-100">
                            <div class="d-flex fs-6 fw-semibold align-items-center">
                                <div class="bullet w-8px h-6px rounded-2 bg-danger me-3"></div>
                                <div class="text-gray-500 flex-grow-1 me-4">BA RA</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center my-3">
                                <div class="bullet w-8px h-6px rounded-2 bg-success me-3"></div>
                                <div class="text-gray-500 flex-grow-1 me-4">BA GA</div>
                            </div>
                            <div class="d-flex fs-6 fw-semibold align-items-center">
                                <div class="bullet w-8px h-6px rounded-2 me-3" style="background-color: #E4E6EF">
                                </div>
                                <div class="text-gray-500 flex-grow-1 me-4">Others</div>
                            </div>
                        </div>
                        <div class="d-flex flex-center me-5 pt-2">
                            <div id="kt_card_widget_4_chart" style="min-width: 200px; min-height: 200px"
                                data-kt-size="200" data-kt-line="50">
                                <span></span><canvas height="20" width="10"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade " id="delayedflights" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @include('pages.apps.occ.punctuality.delayed_flights')

        </div>
    </div>

    @push('scripts')
        {{--
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
        <script src="{{asset('multiselect/jquery.multiselect.js')}}"></script>

        <script>
            $('.multiselect').multiselect({
                search: true,
                selectAll: true,
                placeholder: 'Select options',
                selectAllText: 'Select All',
                maxHeight: 200,
                buttonWidth: '100%'
            });
            $(document).ready(function () {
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

            $(document).ready(function () {
                $(".toggleTable").hide();
                $(".toggleRow").click(function () {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });


            // On click of the Generate button
            $(document).ready(function () {
                // On click of the Generate button
                $('#generateBtn').on('click', function (e) {
                    e.preventDefault(); // Prevent form submission

                    var filters = {
                        airline_id: $("select[name='airline_id']").val(),
                        airport_id: $("select[name='airport_id']").val(),
                        type: $("select[name='type']").val(),
                        sector: $("select[name='sector']").val(),
                        flight_id: $("select[name='flight_id']").val(),
                        from_date: $("input[name='from_date']").val(),
                        to_date: $("input[name='to_date']").val(),
                        year: $("select[name='year']").val(),
                        month: $("select[name='month']").val(),
                        period: $("select[name='period']").val(),
                    };

                    // AJAX request to fetch filtered data
                    $.ajax({
                        url: '/get-opt-punctuality-data', // Your backend route
                        type: 'GET',
                        data: filters,
                        success: function (data) {
                            fetchDataAndInitChart();
                            // Update the page with the filtered data
                            $('#filteredResult').html(data); // Assuming your results are inside this container
                        }
                    });
                });


            });

            $(document).ready(function () {
                var staffList = $('#filteredResult').DataTable({
                    processing: true,
                    serverSide: false,
                    paging: false, // No pagination needed for this table
                    ajax: {
                        url: "{{ url('get-opt-punctuality-data') }}",
                        type: "GET",
                        data: function (d) {
                            d.airline_id = $('select[name="airline_ids[]"]').val();
                            d.airport_id = $('select[name="airport_id[]"]').val();
                            d.type = $('select[name="type[]"]').val();
                            d.from_date = $('input[name="from_date"]').val();
                            d.to_date = $('input[name="to_date"]').val();
                        }
                    },
                    columns: [
                        {
                            data: 'color_class',
                            render: function (data) {
                                return `<div class="colorBox w-60px h-20px ${data}"></div>`;
                            },
                            orderable: false,
                            searchable: false,
                        },
                        { data: 'time_category', className: 'text-center align-middle' },
                        { data: 'count', className: 'text-center align-middle' },
                        {
                            data: 'percentage',
                            className: 'text-center align-middle',
                            render: function (data) {
                                return data + '%';
                            },
                        },
                    ],
                });


                $('#search-input').on('keyup', function () {
                    staffList.search($(this).val()).draw();
                });
                $('.multiselect, .datepicker, input[name="fillter"], .fillter, year').on('change', function () {
                    //  fetchDataAndInitChart();
                    staffList.ajax.reload();
                });
            });


            function getBgColorClass(timeCategory) {
                if (timeCategory === "On-Time") return "bg-success";
                if (timeCategory === "Within 15 mins") return "bg-success bg-opacity-50";
                if (timeCategory === "Within 30 mins") return "bg-danger bg-opacity-25";
                if (timeCategory === "Within 60 mins") return "bg-danger bg-opacity-50";
                if (timeCategory === "Above 60 mins") return "bg-danger";
                return "";
            }

            //     $(document).ready(function () {
            //         loadDelayCodeData(filters);
            //         // Bind Generate button click event
            //         $('#generateBtn').click(function () {
            //             const filters = {
            //                 from_date: $('[name="from_date"]').val(),
            //                 to_date: $('[name="to_date"]').val(),
            //                 year: $('[name="year"]').val(),
            //                 month: $('[name="month"]').val(),
            //             };
            //             loadDelayCodeData(filters);
            //         // });

            //         function loadDelayCodeData(filters = {}) {
            //             const tbody = $('#delayCodeTable tbody');

            //             // Show loading indicator in table
            //             tbody.html('<tr><td colspan="4" class="text-center loading-data">Loading...</td></tr>');

            //             $.ajax({
            //                 url: '/get-opt-delaycode-data', // Backend route
            //                 type: 'GET',
            //                 data: filters, // Pass filters to the backend
            //                 success: function (response) {
            //                     $('.loading-data').hide(); // Hide loading indicator
            //                     tbody.empty(); // Clear existing rows

            //                     if (response.data.length > 0) {
            //                         // Populate table with response data
            //                         response.data.forEach(function (item) {
            //                             const row = `
            //                             <tr>
            //                                 <td class="text-start ps-3 text-nowrap">${item.code}</td>
            //                                 <td class="text-start text-nowrap">${item.reason}</td>
            //                                 <td class="text-center">${item.count}</td>
            //                                 <td class="text-center">${item.percentage}</td>
            //                             </tr>
            //                         `;
            //                             tbody.append(row);
            //                         });
            //                     } else {
            //                         tbody.html('<tr><td colspan="4" class="text-center">No data available</td></tr>');
            //                     }
            //                 },
            //                 error: function (xhr) {
            //                     console.error('An error occurred while fetching delay code data:', xhr.responseText);
            //                     tbody.html('<tr><td colspan="4" class="text-center text-danger">Error loading data</td></tr>');
            //                 }
            //             });
            //         }
            //     });
            // });



        </script>
    @endpush
</x-default-layout>

<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
<script>
    const dataTable = new simpleDatatables.DataTable("#kt_table_handling_airports");
</script>
<script>
    $(document).ready(function () {
        // Handle the search functionality
        $('#search-input').on('keyup', function () {
            var value = $(this).val().toLowerCase();
            $('#kt_table_handling_airports tbody tr').filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });


    // Initialize the chart
    var KTChartsWidget27_5 = function () {
    var chart = {
        self: null,
        rendered: false
    };

    // Private methods
    var initChart = function (chart, dynamicData) {
        var element = document.getElementById("kt_charts_widget_27_5");

        if (!element) {
            return;
        }

        var labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
        var maxValue = Math.max(...dynamicData.values);

        var options = {
            series: [{
                name: 'Percentage',
                data: dynamicData.values // Dynamic percentages
            }],
            chart: {
                fontFamily: 'inherit',
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                }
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
                textAnchor: 'start',
                offsetX: 0,
                formatter: function (val) {
                    return `${val}%`; // Display percentage
                },
                style: {
                    fontSize: '12px',
                    fontWeight: '600',
                    align: 'left',
                }
            },
            legend: {
                show: false
            },
            colors: ['#50CD89', '#50cd898f', '#f1416c3d', '#f1416c94', '#f1416c'],
            xaxis: {
                categories:  ["On-Time", "Within 15 mins", 'Within 30 mins', 'Within 60 mins', 'Above 60 mins'],//dynamicData.categories, // Dynamic categories
                labels: {
                    style: {
                        colors: labelColor,
                        fontSize: '14px',
                        fontWeight: '600',
                        align: 'left'
                    }
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: labelColor,
                        fontSize: '14px',
                        fontWeight: '600'
                    },
                    offsetY: 2,
                    align: 'left'
                }
            },
            grid: {
                borderColor: borderColor,
                xaxis: {
                    lines: {
                        show: true
                    }
                },
                yaxis: {
                    lines: {
                        show: true
                    }
                },
                strokeDashArray: 4
            },
            tooltip: {
                style: {
                    fontSize: '12px'
                },
                y: {
                    formatter: function (val) {
                        return `${val}%`;
                    }
                }
            }
        };

        chart.self = new ApexCharts(element, options);

        setTimeout(function () {
            chart.self.render();
            chart.rendered = true;
        }, 200);
    };

    // Fetch data from API and initialize chart
    var fetchDataAndInitChart = function () {
        fetch("{{ url('get-opt-punctuality-data') }}", {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        })
            .then(response => response.json())
            .then(response => {
                console.log(response); // Debug API response

                // Extract necessary data
                var dynamicData = {
                    // categories: response.data.slice(0, 5).map(item => item.time_category), // First 5 categories (excluding "Total")
                    values: response.data.slice(0, 5).map(item => item.percentage) // Corresponding percentages
                };
                initChart(chart, dynamicData);
            })
            .catch(error => {
                console.error('Error fetching data:', error);
            });
    };

    // Public methods
    return {
        init: function () {
            fetchDataAndInitChart();

            // Update chart on theme mode change
            KTThemeMode.on("kt.thememode.change", function () {
                if (chart.rendered) {
                    chart.self.destroy();
                }

                fetchDataAndInitChart();
            });
        }
    }
}();

// Initialize the chart
// KTChartsWidget27_5.init();


</script>


<style scoped>

</style>