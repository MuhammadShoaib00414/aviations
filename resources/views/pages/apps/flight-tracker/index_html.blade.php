<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Flight Tracker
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
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Flight Tracker</a></li>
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
                        <label class=" fs-7 ms-3 mb-0 mt-1 ms-7">Flight Number</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <select class="input  rounded h-25px ms-2  ">
                            <option>Flight Number 1</option>
                            <option>Flight Number 2</option>
                            <option>Flight Number 3</option>
                        </select>
                    </div>
                </div>
                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-7">From</label>
                    </div>
                    <div class="d-flex">
                        <input class="form-check-input w-17px h-15px mt-1-3" type="radio">
                        <input class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-100px">
                        Reset
                 <i class="fa-refresh  fa-solid"></i>   </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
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
                data-bs-toggle="tab" href="#flights" aria-selected="true" role="tab" tabindex="-1">
                Flights</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#flightMessages" aria-selected="false" role="tab" tabindex="-1">
                Flight Messages</button>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane show  active" id="flights" role="tabpanel">
            <div class="row exportBtnsRow">
                <div class="col searchCol ps-12">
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
                    <div class="d-flex justify-content-end exportBtns pe-9">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="jw5s0b">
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
                                <a class="menu-link px-3" data-kt-export="copy" id="flight_arrival_copy">Copy to
                                    clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a class="menu-link px-3" data-kt-export="excel" id="flight_arrival_excel">Export as
                                    Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a class="menu-link px-3" data-kt-export="csv" id="flight_arrival_csv">Export as
                                    CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a class="menu-link px-3" data-kt-export="pdf" id="flight_arrival_pdf">Export as
                                    PDF</a>
                            </div>
                        </div>
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                        <div data-kt-docs-table-toolbar="base">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end" fdprocessedid="zvnjzn">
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

            <div class="table-responsive">

                <table
                    class="table table-striped table-sm table-primary mt-0 tableStandard border-top no-footer dataTable"
                    id=" " role="grid" aria-describedby="">
                    <thead class="text-center" style="">
                        <tr>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting sorting_asc"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="Airline: activate to sort column descending" style="width: 58.8438px;"
                                aria-sort="ascending">Airline</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="Flt No: activate to sort column ascending" style="width: 43.7656px;">Flt
                                No</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="Notes: activate to sort column ascending" style="width: 43.7656px;">Notes
                            </th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="A/C REG (TYPE): activate to sort column ascending"
                                style="width: 100.719px;">A/C REG (TYPE)</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="ADEP: activate to sort column ascending" style="width: 41.7656px;">ADEP
                            </th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="STD: activate to sort column ascending" style="width: 43.7656px;">STD</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="DEP: activate to sort column ascending" style="width: 67.875px;">DEP</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="DL CODE: activate to sort column ascending" style="width: 57.8281px;">DL
                                CODE</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="TIME: activate to sort column ascending" style="width: 39.75px;">TIME</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="GATE: activate to sort column ascending" style="width: 41.7656px;">GATE
                            </th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting" tabindex="0"
                                aria-controls=" " rowspan="1" colspan="1"
                                aria-label="POS: activate to sort column ascending" style="width: 36.7344px;">POS</th>
                            <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="PAX: activate to sort column ascending" style="width: 97.7656px;">PAX</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="TOTAL: activate to sort column ascending" style="width: 50.7969px;">TOTAL
                            </th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="ADES: activate to sort column ascending" style="width: 41.7656px;">ADES
                            </th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting" tabindex="0"
                                aria-controls=" " rowspan="1" colspan="1"
                                aria-label="STA: activate to sort column ascending" style="width: 44.7812px;">STA</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 td-alignment sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="ARR: activate to sort column ascending" style="width: 67.875px;">ARR</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 text-start sorting"
                                tabindex="0" aria-controls=" " rowspan="1" colspan="1"
                                aria-label="FLT INFO: activate to sort column ascending" style="width: 81.4375px;">FLT
                                INFO</th>
                        </tr>
                    </thead>

                    <tbody style="">

                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no"><a href="{{url('flight-tracker')}}" target="_blank">IB 8713</a></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LOJ (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 04:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 04:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D24</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y92
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">92+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 07:10</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:10</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no"><a href="{{url('flight-tracker')}}" target="_blank">BA 963</a></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUYN (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 04:35</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 04:35</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B52</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C9 M107
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">116</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 06:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 06:07</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:07</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no"><a href="{{url('flight-tracker')}}" target="_blank">BA 901 </a></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUPY (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 04:40</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 04:42</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLAM/0003</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D8</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C9 M116
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">125+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 06:25</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 06:25</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:25</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 3273</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MXU (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 05:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C6 Y95
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">101+2 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 07:52</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:52</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 935</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUPJ (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 05:22</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:12</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C54</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C3 M69
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">72</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 06:40</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 06:47</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:47</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8827</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MOX (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 05:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D5</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J7 Y78
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">85+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:09</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:09</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 947</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-TTNW (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:20</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 05:41</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:21</span></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C16
                                M154 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">170</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:30</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 07:39</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:39</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 3137</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LEI (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:45</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 05:42</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:03</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B78</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C2 Y107
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">109+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:25</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:22</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:22</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1896</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LVS (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 04:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 04:32</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL89/0002</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B49</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y177
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">177</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 06:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 06:36</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:36</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1896</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LVS (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 04:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 04:30
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B49</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 06:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 06:36</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:36</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1812</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LAB (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 04:57</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:03</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B59</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y176
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">176</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 06:57</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 06:57</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1897</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LVS (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:25</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 07:32</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL/33/89</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:07</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B75</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y180
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">180+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 09:40</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 09:41</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:41</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 902</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUUN (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 06:06</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLPH/0011</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:11</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C63</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:30</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 07:36</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:36</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">UX 1515</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MQP (B738)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 05:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D54</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 07:36
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Unknown</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 964</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUYW (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:05</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:05</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A15</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C13
                                M143 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">156+3 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 07:42</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:42</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 692</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DEJ (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 06:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL89/0010</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:10</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">335F</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J2 Y155
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">157</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 07:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 07:43</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:43</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 530</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-DVI (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">SKG</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:15</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 05:15
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">22</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 07:48
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 07:48</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1813</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LAB (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 07:50
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D15</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y174
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">174+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 09:50
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:50</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 650</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DER (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 05:59
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:01</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">335E</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y153
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">153</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:15</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:05
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:05</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 948</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-TTNJ (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:03
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:07</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A22</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C12
                                M137 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">149+3 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:05</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 08:11</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:11</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 830</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-NEP (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">ATH</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 05:10
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B12</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:15</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:13
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:13</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1868</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-NYD (A21N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 06:21</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL/87/89</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:11</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A12</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y226
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">226+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">STR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:15</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 08:16</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:16</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 824</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-NER (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">ATH</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 05:05</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 05:18</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0013</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:13</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B26</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C7
                                Y159 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">166+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:20
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:20</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 8732</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-LCAG (E190)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LCY</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 07:06
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:04</span></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:40</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:22
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:22</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 693</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DEJ (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:25</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 08:31</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL/68/89</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:06</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C40</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y146
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">146</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 10:21</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 10:21</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1820</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MFL (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:00
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B45</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 08:45
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:45</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 352</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-LRD (A21N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 06:23</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0013</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:13</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">426</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J1
                                Y148 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">149</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 08:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 08:46</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 08:46</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 651</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DER (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL89/0005</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:05</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D3</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J4
                                Y157 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">161+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 11:05
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:05</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1869</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-NYD (A21N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">STR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:00
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">312</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y219
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">219</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:55</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 10:44
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 10:44</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 903</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUUN (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:05</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLAT/0015</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:15</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D7</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C14
                                M126 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">140</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:35</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:44</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:44</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 3140</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LRG (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:40</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:38
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">K87</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J12
                                Y163 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">175+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 09:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 09:07
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:07</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8706</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MSB (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:40</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:35
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:05</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">K84</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J17
                                Y81 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">98+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 09:25</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 09:08
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:08</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 949</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-TTNJ (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLAH/0014</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:15</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B9</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C20
                                M150 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">170+2 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:05</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:25</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:25</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">UX 1516</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MQP (B738)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:45</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 08:45
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D6</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:30</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:40</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:40</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 965</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUYW (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:17</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:27</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B52</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C7
                                M149 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">156+4 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:35</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:30</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:30</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 831</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-NEP (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:19</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0009</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:09</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A38</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">ATH</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:50</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:03
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:03</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 8733</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-LCAG (E190)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:35</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:21
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:14</span></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LCY</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 10:46
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 10:46</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1821</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MFL (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:25</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:23
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C08</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y156
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">156+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 11:52
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:52</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8684</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MQQ (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 06:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 06:55
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">K94</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J3
                                Y89 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">92</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 09:30</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 09:26
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:26</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 531</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-DVI (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:30</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0035</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:35</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A22</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">SKG</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:25</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 11:50
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 11:50</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 950</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUPS (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 07:45
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:05</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B48</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C26
                                M57 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">83</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 09:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="greenBtn">ATA</span>&nbsp;20 09:38
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 09:38</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EY 126</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">A6-BLX (B789)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:45</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:42
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:03</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C6</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J28
                                Y259 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">287+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">AUH</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 15:30</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 15:27
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 15:27</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 825</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-NER (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:43</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0033</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:33</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">9</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C7
                                Y71 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">78</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">ATH</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:43
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:43</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/AC.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">AC 837</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">C-GOFW (A333)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:47
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:03</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">L11</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">YYZ</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 18:55</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 18:24
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 18:24</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 353</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-LRD (A21N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:25</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 10:02</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL/13/81</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:37</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C10</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J4
                                Y158 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">162</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:11
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:11</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 3141</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LRG (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 10:07</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL51/0012</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:12</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B21</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C9
                                Y133 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">142</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:35</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:37
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:37</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8707</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MSB (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 10:08
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D21</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y90
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">90+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 13:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:58
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:58</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8685</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MQQ (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 10:20</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL87/0010</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:10</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D2</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J6
                                Y77 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">83+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 13:00</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:39
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:39</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 392</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DVI (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:15</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:41</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL93/0026</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:26</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">335C</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y165
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">165+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:25</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:25</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">A3 430</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SX-DGC (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HER</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 08:05</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 08:05
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:26</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:26</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/TU.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">TU 744</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">TS-IMZ (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">TUN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 09:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 09:15</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL81/0015</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:15</span></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C9
                                Y138 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">147+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 11:35</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="redBtn">ATA</span>&nbsp;20 11:38</div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Landed 11:38</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 951</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUPS (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 11:42</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLFR/0009</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:52</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">C3</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C30
                                M94 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">124</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:50</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 13:23
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 13:23</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">EI 393</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EI-DVI (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 12:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 12:00
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B47</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUB</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 14:05</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="lightBlueBtn">STA</span>&nbsp;20 14:05
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Unknown</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 962</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-TTNH (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:35</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 10:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLRA/0020</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:20</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A12</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C20
                                M145 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">165+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:19
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:19</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/MS.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">MS 785</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">SU-GFU (A21N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">CAI</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 08:10</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL32/0020</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:20</span></div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C14
                                Y160 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">174+3 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:10</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:27
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:27</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/TU.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">TU 745</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">TS-IMZ (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 12:35</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 12:35
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D2</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">TUN</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 14:55</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="lightBlueBtn">STA</span>&nbsp;20 14:55
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Unknown</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">BA 938</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">G-EUOG (A319)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">LHR</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:50</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 11:26</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DLRA/0036</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:36</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">A6</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C12
                                M116 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">128</div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">DUS</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:15</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:48
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:48</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 3270</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-MCS (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 10:00</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="greenBtn">ATD</span>&nbsp;20 09:58
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-success">00:02</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">J58</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;J8
                                Y154 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">162+3 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 12:55</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 12:50
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 12:50</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 3840</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-KLT (A320)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">PMI</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 11:33</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"><span class="text-danger">DL/64/81</span>
                                </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">03:38</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">D98</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;Y154
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">154+1 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 10:15</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 13:36
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 13:36</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">VY 1824</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-NFK (A20N)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">BCN</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 11:55</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 11:55
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">B59</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">HAM</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 14:45</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="lightBlueBtn">STA</span>&nbsp;20 14:45
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Unknown</td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">IB 8664</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">EC-LOV (CRJX)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">MAD</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 13:40</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="lightBlueBtn">STD</span>&nbsp;20 13:40
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">K93</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"></td>
                            <td class=" text-nowrap p-2 td-alignment"></td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">MUC</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 14:55</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="lightBlueBtn">STA</span>&nbsp;20 14:55
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Unknown</td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="w-65px mh-21px"
                                    src="/storage/airline_img/UK.png" alt="Airline Logo"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flt-no">UK 25</div>
                            </td>
                            <td class=" p-2 td-alignment"></td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-ac_registration">VT-TSN (B789)</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-adep">DEL</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-STD">20 07:20</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-dep_time"><span class="redBtn">ATD</span>&nbsp;20 07:42</div>
                            </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-flight_delays"></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-delayTime"><span class="text-danger">00:22</span></div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-gate">8</div>
                            </td>
                            <td class=" p-2"> </td>
                            <td class=" text-start text-nowrap p-2"><span class="lightBlueBtn">ACT</span>&nbsp;C22
                                S20 Y238 </td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-pax_total">280+5 INF </div>
                            </td>
                            <td class=" p-2 td-alignment">
                                <div class="td-ades">FRA</div>
                            </td>
                            <td class=" text-nowrap p-2 text-center">20 16:20</td>
                            <td class=" text-nowrap p-2 td-alignment">
                                <div class="td-arr_time"><span class="yellowBtn">ETA</span>&nbsp;20 16:26
                                </div>
                            </td>
                            <td class=" text-nowrap p-2 text-start">Est. Arrival 16:26</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
        <div class="tab-pane" id="flightMessages">
            <div class="table-responsive">
                <table
                    class="table table-striped table-sm table-primary tableStandard border-top no-footer dataTable">
                    <thead class="text-center" style="">
                        <tr>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting sorting_asc"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="Airline: activate to sort column descending" tabindex="0"
                                style="width: 0px;" aria-sort="ascending">Airline</th>
                            <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="Flt No: activate to sort column ascending" tabindex="0"
                                style="width: 0px;">Flt No</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="ADEP: activate to sort column ascending" tabindex="0"
                                style="width: 0px;">ADEP</th>
                            <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="DEP Time: activate to sort column ascending" tabindex="0"
                                style="width: 0px;">DEP Time</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="ADES: activate to sort column ascending" tabindex="0"
                                style="width: 0px;">ADES</th>
                            <th class="text-center align-middle px-3 text-nowrap text-start p-2 sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="ARR Time: activate to sort column ascending" tabindex="0"
                                style="width: 0px;">ARR Time</th>
                            <th class="text-center align-middle px-3 text-nowrap p-2 w-50 text-start sorting"
                                aria-controls="flightMessages" rowspan="1" colspan="1"
                                aria-label="Messages: activate to sort column ascending" tabindex="0"
                                style="width: 50%;">Messages</th>
                        </tr>
                    </thead>
                    <tbody style="">
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/AC.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">AC 836</td>
                            <td class=" p-2">YYZ</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">PAL <span
                                        class="badge badge-primary rounded-pill">2</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/TU.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">TU 745</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">TUN</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">PNL <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EY 125</td>
                            <td class=" p-2">AUH</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8713</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 04:30</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:10</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">N/A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 693</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATD 08:31</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATA 10:21</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">ADL <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">PNL <span
                                        class="badge badge-primary rounded-pill">14</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">SLS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1896</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATD 04:32</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:36</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 963</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATD 04:35</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:07</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 901</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 04:42</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:25</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">6</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1812</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATD 04:57</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:57</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 651</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:00</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:05</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">ADL <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">PDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">PNL <span
                                        class="badge badge-primary rounded-pill">16</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 3273</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:00</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:52</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">3</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8827</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:30</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:09</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">ACTION FILE <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 935</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:22</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:47</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 3137</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:42</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:22</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 353</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 10:02</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:11</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">ADL <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">PNL <span
                                        class="badge badge-primary rounded-pill">13</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 824</td>
                            <td class=" p-2">ATH</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:18</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:20</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">UX 1515</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:10</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ETA 07:36</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 947</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:41</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:39</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">NOTOC <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1820</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:00</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:45</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 692</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:00</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:43</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 650</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATD 05:59</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:05</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">2</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1868</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:21</td>
                            <td class=" p-2">STR</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:16</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 948</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:03</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:11</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 964</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:05</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:42</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 902</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:06</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:36</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 352</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:23</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:46</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8706</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:35</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:08</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 3140</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:38</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:07</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1896</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 06:36</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8684</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATD 06:55</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:26</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">PDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 8732</td>
                            <td class=" p-2">LCY</td>
                            <td class=" text-start text-nowrap p-2">ATD 07:06</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:22</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 950</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 07:45</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:38</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1897</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATD 07:32</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:41</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 530</td>
                            <td class=" p-2">SKG</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 07:48</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1813</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 07:50</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATA 09:50</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/MS.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">MS 785</td>
                            <td class=" p-2">CAI</td>
                            <td class=" text-start text-nowrap p-2">ATD 08:10</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:27</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 830</td>
                            <td class=" p-2">ATH</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 08:13</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/AI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">AI 121</td>
                            <td class=" p-2">DEL</td>
                            <td class=" text-start text-nowrap p-2">ATD 08:44</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ETA 17:04</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CREW <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 903</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:05</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:44</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1869</td>
                            <td class=" p-2">STR</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:00</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATA 10:44</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 949</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:10</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:25</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">NOTOC <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 965</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:17</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:30</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EI 392</td>
                            <td class=" p-2">DUB</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:41</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:25</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">5</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 8733</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:21</td>
                            <td class=" p-2">LCY</td>
                            <td class=" text-start text-nowrap p-2">ATA 10:46</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8664</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/EY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">EY 126</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:42</td>
                            <td class=" p-2">AUH</td>
                            <td class=" text-start text-nowrap p-2">ETA 15:27</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-purple">N/A <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-purple">NOTOC <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">SLS <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">2</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8707</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 10:08</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:58</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">N/A <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1821</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:23</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:52</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-red">LDM
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-blue">MVT A <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 831</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:19</td>
                            <td class=" p-2">ATH</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:03</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 3141</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ATD 10:07</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:37</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 3270</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:58</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:50</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">ASM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 531</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:30</td>
                            <td class=" p-2">SKG</td>
                            <td class=" text-start text-nowrap p-2">ETA 11:50</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/IB.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">IB 8685</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 10:20</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:39</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 825</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ATD 09:43</td>
                            <td class=" p-2">ATH</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:43</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-purple">
                                    <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">2</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 962</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 10:55</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:19</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">2</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 3840</td>
                            <td class=" p-2">PMI</td>
                            <td class=" text-start text-nowrap p-2">ATD 11:33</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ETA 13:36</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 938</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 11:26</td>
                            <td class=" p-2">DUS</td>
                            <td class=" text-start text-nowrap p-2">ETA 12:48</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">3</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/A3.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">A3 430</td>
                            <td class=" p-2">HER</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:26</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/VY.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">VY 1824</td>
                            <td class=" p-2">BCN</td>
                            <td class=" text-start text-nowrap p-2">ATD 11:50</td>
                            <td class=" p-2">HAM</td>
                            <td class=" text-start text-nowrap p-2">ETA 14:31</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CRF <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/UX.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">UX 1516</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">MAD</td>
                            <td class=" text-start text-nowrap p-2">ATA 11:40</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 951</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ATD 11:42</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ETA 13:23</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-purple">CPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-red">LDM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">LDS <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">MVA <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">4</span></span> <span
                                    class="py-2 label bg-color-purple">NOTOC <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-yellow">PSM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-pink">PTM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-grayDark">TPM <span
                                        class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">UCM <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/AI.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">AI 120</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">DEL</td>
                            <td class=" text-start text-nowrap p-2">ETA 02:51</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="even">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/BA.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">BA 952</td>
                            <td class=" p-2">LHR</td>
                            <td class=" text-start text-nowrap p-2">ATD 12:20</td>
                            <td class=" p-2">MUC</td>
                            <td class=" text-start text-nowrap p-2">ETA 14:16</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span
                                    class="py-2 label bg-color-green">MVT D <span
                                        class="badge badge-primary rounded-pill">1</span></span></td>
                        </tr>
                        <tr class="odd">
                            <td class="p-2 text-center sorting_1"><img class="ops-airline-logo w-60px mt-n1"
                                    src="/storage/airline_img/MS.png" alt="Airline Logo"></td>
                            <td class=" text-start text-nowrap p-2">MS 786</td>
                            <td class=" p-2">FRA</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2">CAI</td>
                            <td class=" text-start text-nowrap p-2">-</td>
                            <td class=" p-2 w-50 text-start text-nowrap"> <span class="py-2 label bg-color-blue">MVT
                                    A <span class="badge badge-primary rounded-pill">1</span></span> <span
                                    class="py-2 label bg-color-purple">N/A <span
                                        class="badge badge-primary rounded-pill">2</span></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>
