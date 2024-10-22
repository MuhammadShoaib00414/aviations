<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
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
                <div class="col mx-4 mt-4   ">
                    <div class=" d-flex align-items-center">
                        <input type="checkbox" class="h-15px w-17px mt-8">
                        <label class="bg-transparent fs-3 mt-6">
                            Include SSR </label>

                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit" class="submitButton d-flex justify-content-between align-items-center mx-0 submitButton-orange me-6 w-100px">
                        Reset
                        <div class="icon-box bg-white rounded-circle p-1 d-flex justify-content-center align-items-center">
                            <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-20px h-20px" viewBox="0 0 512.000000 512.000000"
                            preserveAspectRatio="xMidYMid meet">

                           <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                           fill="#000000" stroke="none">
                           <path d="M3795 4479 c-128 -30 -196 -167 -150 -299 8 -23 15 -44 15 -47 0 -2
                           -26 14 -57 35 -207 139 -488 245 -763 288 -139 22 -419 22 -557 1 -419 -66
                           -777 -245 -1072 -537 -560 -553 -725 -1392 -415 -2117 266 -622 841 -1059
                           1513 -1148 126 -17 353 -19 471 -5 771 96 1400 625 1621 1363 60 203 97 527
                           69 611 -16 48 -63 102 -111 127 -70 35 -180 20 -237 -34 -50 -46 -65 -94 -73
                           -233 -14 -222 -59 -396 -155 -589 -205 -413 -580 -699 -1054 -801 -121 -27
                           -439 -27 -560 0 -474 102 -849 387 -1054 801 -108 218 -156 422 -156 665 0
                           709 476 1299 1179 1461 129 30 405 37 542 14 183 -30 344 -86 496 -171 l66
                           -37 -29 -12 c-75 -31 -131 -128 -122 -209 8 -65 50 -130 106 -163 l47 -28 350
                           -3 c417 -4 436 -2 505 68 39 38 50 58 61 104 l13 58 -122 367 c-105 317 -127
                           372 -156 404 -53 58 -135 83 -211 66z"/>
                           </g>
                           </svg>
                        </div>
                    </button>
                    <button type="submit" class="submitButton d-flex justify-content-between align-items-center mx-0 w-100px">
                        Generate
                        <div class="icon-box bg-white rounded-circle p-1  d-flex justify-content-center align-items-center ms-2">
                            <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-20px h-20px" viewBox="0 0 512.000000 512.000000"
                            preserveAspectRatio="xMidYMid meet">

                           <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                           fill="#000000" stroke="none">
                           <path d="M2341 4784 c-219 -59 -361 -251 -361 -489 0 -64 -5 -90 -22 -125 -21
                           -41 -34 -51 -143 -108 -66 -35 -152 -86 -192 -113 -40 -27 -92 -54 -117 -61
                           -44 -12 -47 -11 -148 40 -164 81 -250 97 -377 67 -152 -36 -250 -120 -353
                           -302 -103 -182 -111 -204 -116 -315 -3 -79 0 -110 17 -167 40 -130 112 -212
                           283 -316 18 -11 42 -34 53 -51 20 -30 21 -43 21 -287 -1 -243 -2 -257 -22
                           -284 -11 -15 -35 -37 -53 -48 -172 -107 -242 -186 -282 -316 -28 -94 -24 -239
                           10 -314 52 -117 156 -286 208 -338 99 -100 243 -155 374 -143 80 7 120 21 244
                           82 94 47 97 48 141 36 25 -7 77 -34 117 -61 40 -27 126 -78 192 -113 109 -57
                           122 -67 143 -108 17 -35 22 -61 22 -125 0 -240 143 -432 365 -490 81 -21 349
                           -21 430 0 222 58 365 250 365 490 0 64 5 90 23 125 20 41 33 51 140 107 65 34
                           151 85 192 112 41 28 94 56 119 63 45 12 48 11 138 -35 120 -60 166 -76 247
                           -83 131 -12 275 43 374 143 52 52 156 221 208 338 34 75 38 220 10 314 -40
                           130 -112 212 -283 316 -18 11 -42 34 -53 51 -20 30 -21 43 -21 287 1 243 2
                           257 22 284 11 15 35 37 53 48 172 107 242 186 282 316 17 57 20 88 17 167 -5
                           111 -13 133 -115 314 -103 182 -202 267 -354 303 -127 30 -213 14 -377 -67
                           -101 -51 -104 -52 -148 -40 -25 7 -78 35 -119 63 -41 27 -127 78 -192 112
                           -107 56 -120 66 -140 107 -18 35 -23 61 -23 125 0 240 -143 432 -365 490 -79
                           20 -357 20 -434 -1z m838 -1213 c17 -13 38 -36 47 -53 15 -30 63 -318 64 -384
                           0 -50 -40 -115 -87 -140 -49 -26 -359 -71 -416 -60 -20 4 -52 21 -71 39 -55
                           52 -65 124 -27 195 10 19 8 22 -16 29 -16 4 -73 7 -128 6 -179 -2 -331 -69
                           -454 -198 -70 -74 -128 -172 -156 -265 -9 -31 -19 -109 -22 -178 -5 -103 -9
                           -129 -27 -155 -59 -87 -190 -93 -255 -12 -36 47 -44 91 -38 209 10 186 59 336
                           156 484 238 362 697 527 1100 395 75 -24 90 -22 91 14 0 20 52 75 85 89 42 20
                           116 12 154 -15z m230 -791 c46 -13 99 -65 111 -110 39 -138 -22 -428 -124
                           -598 -105 -173 -233 -290 -411 -377 -157 -77 -255 -99 -430 -98 -137 0 -198
                           11 -341 58 -18 6 -24 1 -33 -27 -21 -63 -86 -108 -154 -108 -44 0 -107 38
                           -130 77 -18 31 -66 313 -67 391 0 47 34 106 76 133 42 26 328 73 405 66 111
                           -9 176 -126 125 -224 l-16 -33 27 -7 c16 -4 73 -7 128 -6 363 3 635 293 635
                           674 0 111 26 156 107 185 47 16 50 16 92 4z"/>
                           </g>
                           </svg>

                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col searchCol ps-12">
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
                <button type="button" class="btn btn-primary btn-sm  me-6 w-100px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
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
                    <button type="button" class="btn btn-primary btn-sm w-100px" data-kt-menu-trigger="click"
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
    <div class="data-table table-responsive  ">
        <table class="table  dataTable mt-4 tableStandard">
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
                    <th colspan="2" class="px-4 align-middle text-nowrap">DL Code</th>
                    <th colspan="4" class="px-4 align-middle">PAX</th>
                    <th colspan="4" class="px-4 align-middle">Baggage</th>
                    <th colspan="4" class="px-4 align-middle">Cargo</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">No. of CKIN Counters</th>
                    <th colspan="2" class="px-4 align-middle">WCHR</th>
                    <th colspan="2" class="px-4 align-middle">WCHS</th>
                    <th colspan="2" class="px-4 align-middle">BLND</th>
                    <th colspan="2" class="px-4 align-middle">MEDA</th>
                    <th colspan="2" class="px-4 align-middle">DEPU</th>
                    <th colspan="2" class="px-4 align-middle">MAAS</th>
                    <th colspan="2" class="px-4 align-middle">WCHC</th>
                    <th colspan="2" class="px-4 align-middle">DEAF</th>
                    <th colspan="2" class="px-4 align-middle">OTHS</th>
                    <th colspan="2" class="px-4 align-middle">SEMN</th>
                    <th colspan="2" class="px-4 align-middle">WCMP</th>
                    <th colspan="2" class="px-4 align-middle">TIER</th>
                    <th colspan="2" class="px-4 align-middle">PETC</th>
                    <th colspan="2" class="px-4 align-middle">SPBG</th>
                    <th colspan="2" class="px-4 align-middle">BIKE</th>
                    <th colspan="2" class="px-4 align-middle">DPNA</th>
                    <th colspan="2" class="px-4 align-middle">LIMO</th>
                    <th colspan="2" class="px-4 align-middle">WCLB</th>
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
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
                    <th class="px-4 align-middle" rowspan="2">IN</th>
                    <th class="px-4 align-middle" rowspan="2">OUT</th>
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
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-12
                    </td>
                    <td>
                        MUC
                    </td>
                    <td>
                        A3-433
                    </td>
                    <td>
                        HER
                    </td>
                    <td>
                        10:05
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        A20N
                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>

                    </td>
                    <td>
                        0
                    </td>
                </tr>
                <tr>
                    <td class="text-nowrap">
                        2024-05-16</td>
                    <td class="text-nowrap">
                        DUS BA-939</td>
                    <td>
                        LHR</td>
                    <td>
                        10:50</td>
                    <td>
                        BA-938</td>
                    <td>
                        LHR</td>
                    <td>
                        09:45</td>
                    <td>
                        G-EUUY</td>
                    <td>
                        A320</td>
                    <td>
                        09:47</td>
                    <td>
                        11:03</td>
                    <td class="text-nowrap">
                        DL UNKNOWN</td>
                    <td>
                        131</td>
                    <td>
                        1 </td>
                    <td>
                        173 </td>
                    <td>
                        1 </td>
                    <td>
                        1274 </td>
                    <td>
                        1758 </td>
                    <td>
                        20 </td>
                    <td>
                        12 </td>
                    <td>
                        3 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1 </td>
                    <td>
                        1
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>
                    </td>
                    <td>1
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
