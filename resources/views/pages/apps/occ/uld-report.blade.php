<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Uld-Report
    @endsection
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            text-align: end !important;
            padding-right: 8px !important;
            font-weight: 500 !important;
            color: black
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep">Uld Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mt-4 ">
                    <label class="mb-0 ms-2 w-60px">Airline</label>
                    <select autocomplete="off" class="input rounded" name="airlines_ids[]" data-close-on-select="false"
                        data-placeholder="Select Airline" data-allow-clear="true" id="airline_id" multiple="multiple">
                        <option value="select-all" class="airline-option">select all</option>
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}"
                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col mt-4  ">
                    <label class="mb-0 ms-2 w-60px">Airport</label>
                    <select autocomplete="off" name="station_id[]" id="station_id" class="input rounded h-25px"
                        data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                        multiple="multiple" required>
                        <option value="select-all">Select All</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->iata_code }}" data-icao="{{ $airport->icao_code }}"
                                data-iata="{{ $airport->iata_code }}">
                                {{ $airport->icao_code }} | {{ $airport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col mt-4  ">
                    <div>
                        <label class="fs-7 ms-3 mb-0 ms-lg-9">Type</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option> Departure </option>
                            <option> Arrival </option>
                            <option> All </option>
                        </select>
                    </div>
                </div>
                <div class="col mt-4  ">
                    <div>
                        <label class="fs-7 ms-3 mb-0 ms-lg-9">Sector</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="airline1">Sector 1</option>
                            <option value="airline2">Sector 2</option>
                            <option value="airline3">Sector 3</option>
                        </select>
                    </div>
                </div>
                <div class="col mt-4  ">
                    <div>
                        <label class="fs-7 ms-3 mb-0 ms-lg-9">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="airline1">Flight Number 1</option>
                            <option value="airline2">Flight Number 2</option>
                            <option value="airline3">Flight Number 3</option>
                        </select>
                    </div>
                </div>
                <div class="col mt-4   ">
                    <label class="my-0 ms-2">Uld Type </label>
                    <input class=" input  rounded h-25px" id="input4">
                </div>
                <div class="col mt-4   ">
                    <label class="my-0 ms-2">Datetime </label>
                    <input class="datetimepicker input  rounded h-25px" id="input4">
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-2">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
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
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0  active"
                data-bs-toggle="tab" href="#tabuldm" aria-selected="true" role="tab" tabindex="-1">
                ULD Movements</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabulds" aria-selected="false" role="tab" tabindex="-1">
                ULD Stock By Type</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabuldi" aria-selected="false" role="tab" tabindex="-1">
                ULD Stock By ID</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#tabuldus" aria-selected="false" role="tab" tabindex="-1">
                ULD Search</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="tabuldm" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ps-12">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable mt-4 tableStandard">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle w-1" rowspan="2">No</th>
                            <th colspan="4">Flight Details</th>
                            <th colspan="4">Container Details</th>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <th>Flight No</th>
                            <th>Sector</th>
                            <th>Date</th>
                            <th>Id</th>
                            <th>Type</th>
                            <th>Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="w-1">1</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">2</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">3</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">4</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">5</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">6</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">7</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">8</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">9</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">10</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                        <tr>
                            <td class="w-1">11</td>
                            <td><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="bi bi-arrow-right text-success h-15px w-15px" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z">
                                    </path>
                                </svg>IN</td>
                            <td>A1120</td>
                            <td>DEL-FRA</td>
                            <td>4 May 23</td>
                            <td><a class="text-danger" target="_blank" href="{{ url('Report') }}">AKE1166AI</a></td>
                            <td>AKE</td>
                            <td>AI</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabulds" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ps-12">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable mt-4 tableStandard">
                    <thead class="h-20px">
                        <tr>
                            <th rowspan="3" class="w-1">No</th>
                            <th rowspan="3">Type</th>
                            <th rowspan="3">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>PAG</td>
                            <td>58</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>AKE</td>
                            <td>94</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>AMP</td>
                            <td>6</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>PMC</td>
                            <td>7</td>
                        </tr>
                        <tr>
                            <td></td>
                            <td>Total</td>
                            <td>165</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabuldi" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ps-12">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable mt-4 tableStandard">
                    <thead class="h-20px">
                        <tr>
                            <th class="text-center align-middle w-1" rowspan="2">No</th>
                            <th class="text-center align-middle" rowspan="2">ID</th>
                            <th class="text-center align-middle" rowspan="2">Type</th>
                            <th class="text-center align-middle" rowspan="2">Owner</th>
                            <th colspan="2">Last Arrival Flight</th>
                            <th class="text-center align-middle" rowspan="2">Movement</th>
                        </tr>
                        <tr>
                            <th>Flight No</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> 1</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31</td>
                        </tr>
                        <tr>
                            <td> 2</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31</td>
                        </tr>
                        <tr>
                            <td> 3</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 4</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 5</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+)
                                AI-121 / 2023 08:31 </td>
                        </tr>
                        <tr>
                            <td> 6</td>
                            <td><a class="text-danger" target="_blank" href="#"> AKE1166AI</a></td>
                            <td> PAG</td>
                            <td> AI</td>
                            <td> AI-121</td>
                            <td> 23-08-31</td>
                            <td> (+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 <br>(+) AI-121 / 2023 08:31 </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="tabuldus" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol ps-12">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-4" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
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
            <div class="row mt-2 border-top">
                <div class="col-lg-2 col-sm-6 mt-4 d-flex">
                    <label class="w-75px">Airline</label>
                    <select class="input rounded h-25px">
                        <option value="airline1">AEE | A3</option>
                        <option value="airline2">EIN | EI</option>
                        <option value="airline3">BAW | BA</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex">
                    <label class="w-100px">Uld Type</label>
                    <select class="input rounded h-25px">
                        <option value="airline1">Type 1</option>
                        <option value="airline2">Type 2</option>
                        <option value="airline3">Type 3</option>
                    </select>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  d-flex pe-0">
                    <input class="form-check-input w-20px h-15px mt-1" type="radio">
                    <label class="w-75px mt-4 fs-5">Uld Id</label>
                    <select class="input rounded h-25px">
                        <option value="" disabled="" selected="">Select Uld Id</option>
                        <option value="airline1">Uld Id 1</option>
                        <option value="airline2">Uld Id 2</option>
                        <option value="airline3">Uld Id 3</option>
                    </select>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 d-flex justify-content-end">
                    <button type="submit" class="submitButton">
                        Submit
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#station_id').select2({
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
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao;
                    }
                }


                $('#station_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });


                $('#station_id').on('change', function() {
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
                            '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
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
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                        console.log(selectedValue)
                    }
                });

                $('#airline_id').on('change', function() {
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

            })
        </script>
    @endpush
</x-default-layout>
