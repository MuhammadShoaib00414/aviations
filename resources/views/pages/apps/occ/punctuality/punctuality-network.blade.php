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
                    <select class="input rounded h-25px">
                        <option value="2">
                            4R | SEK | Star East Airlines
                        </option>
                        <option value="21">
                            O8 | MTO | Marathon Airlines
                        </option>
                        <option value="32">
                            KK | NGN | Leav Aviation
                        </option>
                        <option value="37">
                            A3 | AEE | Aegean Airlines
                        </option>
                        <option value="38">
                            EI | EIN | Aer Lingus
                        </option>
                        <option value="39">
                            AH | DAH | Air Algerie
                        </option>
                        <option value="40">
                            KC | KZR | Air Astana
                        </option>
                        <option value="41">
                            AC | ACA | Air Canada
                        </option>
                        <option value="43">
                            AI | AIC | Air India
                        </option>
                        <option value="44">
                            YW | ANE | Air Nostrum
                        </option>
                        <option value="45">
                            YP | APZ | Air Premia
                        </option>
                        <option value="47">
                            AA | AAL | American Airlines
                        </option>
                        <option value="48">
                            CJ | CFE | BA CityFlyer
                        </option>
                        <option value="49">
                            BA | BAW | British Airways
                        </option>
                        <option value="51">
                            MS | MSR | Egyptair
                        </option>
                        <option value="52">
                            EY | ETD | Etihad Airways
                        </option>
                        <option value="53">
                            ZQ | GER | German Airways
                        </option>
                        <option value="54">
                            HG | HBN | Hibernian Airlines
                        </option>
                        <option value="55">
                            IB | IBE | Iberia
                        </option>
                        <option value="56">
                            I2 | IBS | IBERIA EXPRESS
                        </option>
                        <option value="57">
                            LA | LAN | LATAM Airlines
                        </option>
                        <option value="58">
                            NE | NMA | Nesma Airlines
                        </option>
                        <option value="59">
                            WY | OMA | Oman Air
                        </option>
                        <option value="60">
                            QR | QTR | Qatar Airways
                        </option>
                        <option value="61">
                            SK | SAS | Scandinavian Airlines
                        </option>
                        <option value="62">
                            QS | TVS | Smartwings
                        </option>
                        <option value="63">
                            6D | TVQ | Smartwings Slovakia
                        </option>
                        <option value="65">
                            TU | TAR | Tunisair
                        </option>
                        <option value="66">
                            HY | UZB | Uzbekistan Airways
                        </option>
                        <option value="67">
                            UK | VTI | Vistara
                        </option>
                        <option valgue="68">
                            VY | VY | Vueling Airlines
                        </option>
                        <option value="72">
                            UX | AEA | Air Europa
                        </option>
                        <option value="73">
                            IV | GPX | GP Aviation
                        </option>
                        <option value="74">
                            VN | HVN | Vietnam Airlines
                        </option>
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Type</label>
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
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Sector</label>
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
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Flight Number</label>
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
            </div>
            <div class="row justify-content-center">
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Year</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">2023</option>
                            <option value="flight2">2022</option>
                            <option value="flight3">2021</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Month</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option value="flight1">Jan</option>
                        <option value="flight2">Feb</option>
                        <option value="flight3">Mar</option>
                        </select>
                    </div>
                </div>

                <div class="col mx-4 mt-4   ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">Period</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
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
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-6">
                        Reset
                 <i class="fa-refresh  fa-solid"></i>   </button>
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px" viewBox="0 0 512.000000 512.000000" fill="white" stroke="white" preserveAspectRatio="xMidYMid meet">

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
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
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
                        </table>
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
                    <div class="data-table table-responsive  ">
                        <table class="table  dataTable no-footer mt-4 align-middle tableStandard"
                            style="height: 146px">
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
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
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
            <div class="data-table table-responsive  ">
                <table class="table  dataTable mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="px-4">No</th>
                            <th class="px-4">Airline</th>
                            <th class="px-4">Date</th>
                            <th class="px-4 text-nowrap">Flight Number</th>
                            <th class="px-4">Note</th>
                            <th class="px-4">From</th>
                            <th class="px-4">To</th>
                            <th class="px-4">AC</th>
                            <th class="px-4 text-nowrap">AC Type</th>
                            <th class="px-4">STD</th>
                            <th class="px-4">PTD</th>
                            <th class="px-4">ETD</th>
                            <th class="px-4">ATD</th>
                            <th class="px-4">ABN</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">DL</th>
                            <th class="px-4">TIME</th>
                            <th class="px-4">STA</th>
                            <th class="px-4">PTA</th>
                            <th class="px-4">ETA</th>
                            <th class="px-4">ATA</th>
                            <th class="px-4">TDN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>6</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>7</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>8</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>9</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>10</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>11</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>

                        <tr>
                            <td>12</td>
                            <td><img src="assets/media/Logo-2.jpg" alt="Logo"></td>
                            <td class="text-nowrap">01-Sep-23</td>
                            <td><a class="text-danger" target="_blank" href="#">EI 693</a></td>
                            <td></td>
                            <td>DUS</td>
                            <td>DUB</td>
                            <td class="text-nowrap">IE-DEP</td>
                            <td>A320</td>
                            <td class="text-nowrap">01-Sep-23 08:25</td>
                            <td>08:25</td>
                            <td>---</td>
                            <td>08:39</td>
                            <td>08:46</td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td class="text-nowrap"><a class="text-danger" target="_blank" href="#">EI 89</a>
                            </td>
                            <td><a class="text-danger" target="_blank" href="#">EI 93</a></td>
                            <td></td>
                            <td></td>
                            <td class="text-nowrap">01-Sep-23 10:20</td>
                            <td>10:20</td>
                            <td>10:15</td>
                            <td>10:15</td>
                            <td>10:22</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>
