<style>
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        text-align: end;
        margin-top: 0.15rem;
        padding-right: 8px;
        font-weight: 500;
    }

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
<div class="row mt-4">
    <div class="col-lg-4 col-sm-6 mt-4 px-2 mx-3 d-flex">
        <label class="w-75px" style="padding-right: 11px">Airline</label>
        <div class="input-group">
            <select class="multiselect w-100"  name="airline[]" multiple>
                @foreach ($airlines as $airline)
                    <option  value="{{ $airline->id }}" {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
                        <span class=" mb-0 ml-0 w-35px">{{ $airline->icao }} </span>
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-2 col-sm-6 mt-4 px-2 mx-3 d-flex">
        <label class="w-65px">Airport</label>
        <select class="multiselect" name="airport[]" multiple="multiple">
            @foreach ($airports as $airport)
                <option value="{{ $airport->id }}" {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                    {{ $airport->iata_code }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-lg-2 col-sm-6 mt-4 px-2 mx-3  d-flex">
        <label class="w-60px">Type</label>
        <select class="input w-115px rounded h-25px">
            <option>Departure</option>
            <option>Arrival</option>
            <option>All</option>
        </select>
    </div>
</div>
<div class="row">
    <div class="col-lg-4 col-sm-6 mt-4 px-2 mx-3 d-flex ">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-60px mt-4 fs-5">From</label>
        <input class=" input w-115px rounded h-25px datepicker" placeholder="">
        <label class="w-45px  mt-4 fs-5">To </label>
        <input placeholder="" class="input w-115px rounded h-25px datepicker" id="input4">
    </div>

    <div class="col-lg-2 col-sm-6 mt-4 px-2 mx-3  d-flex">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-50px mt-4 fs-5">Month</label>
        <select class="input w-115px rounded h-25px">
            <option value="flight1">Jan</option>
            <option value="flight2">Feb</option>
            <option value="flight3">Mar</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2 mx-3  d-flex">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-45px mt-4 fs-5">Year</label>
        <select class="input w-115px rounded h-25px">
            <option value="flight1">2023</option>
            <option value="flight2">2022</option>
            <option value="flight3">2021</option>
        </select>
    </div>
    <div class="col-lg-2 col-sm-6 mt-4 px-2 ms-3 d-flex">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-45px mt-4 fs-5">Period</label>
        <select class="input w-115px rounded h-25px" id="tabSelector">
            <option value="yearly" selected>Yearly</option>
            <option value="quarterly">Quarterly</option>
            <option value="monthly">Monthly</option>
            <option value="weekly">Weekly</option>
            <option value="weekdays">Weekdays</option>
            <option value="daily">Daily</option>
        </select>
    </div>
    <div class="col mt-1 d-flex justify-content-end">
        <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px mx-0">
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
<div class="row">
    <div class="col">
        <div class="form-check">
            <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked">
            <label class="fs-5" for="flexCheckChecked" style="transform: translateY(-8%) scale(0.8);">
                Group by airport
            </label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" id="search" data-kt-docs-table-filter="search" name="datatables-search"
                   class="input rounded py-2 w-250px ps-15" placeholder="Search ">
        </div>

    </div>
    <div class="col-sm-5 mt-1 ">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-duotone ki-exit-up fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export Report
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

<div id="content-sections">
    <div class="content-section" id="yearly">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    @foreach ($years as $year)
                        <th class="text-center align-middle text-nowrap px-5">{{ $year }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                <!-- Data will be loaded via AJAX, so no static rows needed here -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-section" id="quarterly" style="display: none;">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    @foreach ($years as $year)
                        <th class="text-center align-middle text-nowrap px-5">{{ $year }}</th>
                    @endforeach
                </tr>
                </thead>

            </table>
        </div>

    </div>
    <div class="content-section" id="monthly" style="display: none;">
        <div class="data-table table-responsive  ">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    <th class="text-center align-middle text-nowrap px-5">Jan, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Feb, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Mar, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Apr, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Jun, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Jul, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Aug, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Sep, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Oct, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Nov, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Dec, 2024</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                    </td>
                    <td class="text-center">AEE</td>
                    <td class="text-center">A3</td>
                    <td class="text-end pe-3">885</td>
                    <td class="text-end pe-3">88</td>
                    <td class="text-end pe-3">84</td>
                    <td class="text-end pe-3">86</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">93</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">93</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">78</td>
                    <td class="text-end pe-3"></td>
                    <td class="text-end pe-3"></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekly" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 35<br>26 AUG - 01 SEP 24</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 36<br>02 SEP - 08 SEP 24</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 37<br>09 SEP - 15 SEP 24</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 38<br>16 SEP - 22 SEP 24</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 39<br>23 SEP - 29 SEP 24</th>
                    <th class="text-center align-middle text-nowrap px-5">WEEK 40<br>30 SEP - 06 OCT 24</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                    </td>
                    <td class="text-center">AEE</td>
                    <td class="text-center">A3</td>
                    <td class="text-end pe-3">885</td>
                    <td class="text-end pe-3">88</td>
                    <td class="text-end pe-3">84</td>
                    <td class="text-end pe-3">86</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">93</td>
                    <td class="text-end pe-3">90</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekdays" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    <th class="text-center align-middle text-nowrap px-5">Monday</th>
                    <th class="text-center align-middle text-nowrap px-5">Tuesday</th>
                    <th class="text-center align-middle text-nowrap px-5">Wednesday</th>
                    <th class="text-center align-middle text-nowrap px-5">Thursday</th>
                    <th class="text-center align-middle text-nowrap px-5">Friday</th>
                    <th class="text-center align-middle text-nowrap px-5">Saturday</th>
                    <th class="text-center align-middle text-nowrap px-5">Sunday</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                    </td>
                    <td class="text-center">AEE</td>
                    <td class="text-center">A3</td>
                    <td class="text-end pe-3">885</td>
                    <td class="text-end pe-3">88</td>
                    <td class="text-end pe-3">84</td>
                    <td class="text-end pe-3">86</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">93</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">90</td>
                </tr>

                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="daily" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-20</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-21</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-22</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-23</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-24</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-25</th>
                    <th class="text-center align-middle text-nowrap px-5">2024-09-26</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                    </td>
                    <td class="text-center">AEE</td>
                    <td class="text-center">A3</td>
                    <td class="text-end pe-3">885</td>
                    <td class="text-end pe-3">88</td>
                    <td class="text-end pe-3">84</td>
                    <td class="text-end pe-3">86</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">93</td>
                    <td class="text-end pe-3">90</td>
                    <td class="text-end pe-3">90</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="groupAirport" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
                <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-2 w-30px">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                    <th class="text-center align-middle text-nowrap px-5">IATA</th>
                    <th class="text-center align-middle text-nowrap px-5">Airport</th>
                    <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    <th class="text-center align-middle text-nowrap px-5">Q1, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Q2, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Q3, 2024</th>
                    <th class="text-center align-middle text-nowrap px-5">Q4, 2024</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td rowspan="5">1</td>
                    <td rowspan="4" class=" text-center">
                        <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                    </td>
                    <td rowspan="4" class=" text-center">
                        AEE
                    </td>
                    <td rowspan="4" class=" text-center">
                        A3
                    </td>
                    <td class="bgLightYellow text-center">FRA</td>
                    <td class="bgLightYellow text-end pe-3">885</td>
                    <td class="bgLightYellow text-end pe-3">88</td>
                    <td class="bgLightYellow text-end pe-3">84</td>
                    <td class="bgLightYellow text-end pe-3">86</td>
                    <td class="bgLightYellow text-end pe-3">90</td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td></td>
                    <td></td>
                    <td class="bgLightBlue text-end pe-3"></td>
                    <td class="bgLightBlue  text-end pe-3">1,150</td>
                    <td class="bgLightBlue text-end pe-3"></td>
                    <td class="bgLightBlue text-end pe-3"></td>
                    <td class="bgLightBlue text-end pe-3"></td>
                    <td class="bgLightBlue text-end pe-3"></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{asset('multiselect/jquery.multiselect.js')}}"></script>

    <!-- jQuery Multiselect CSS -->
    <link rel="stylesheet" href="{{asset('multiselect/jquery.multiselect.css')}}">
    <script>
        $(document).ready(function() {
            $('.multiselect').multiselect({
                search: true, // Enables the search box
                selectAll: true, // Adds the "Select all" option
                placeholder: 'Select options', // Placeholder for the input box
                selectAllText: 'Select All', // Customize the "Select all" text
                maxHeight: 200, // Set the maximum height of the dropdown
                buttonWidth: '100%', // Set the button width
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const tabSelector = document.getElementById('tabSelector');
            const checkbox = document.getElementById('flexCheckChecked');
            const contentSections = document.querySelectorAll('.content-section');

            // Function to hide all content sections
            function hideAllSections() {
                contentSections.forEach(section => {
                    section.style.display = 'none';
                });
            }

            // Event listener for select dropdown changes
            tabSelector.addEventListener('change', function() {
                // Hide all sections before showing the selected one
                hideAllSections();

                // Show the selected section from dropdown
                const selectedSection = document.getElementById(this.value);
                if (selectedSection) {
                    selectedSection.style.display = 'block';
                }
            });

            // Event listener for checkbox changes
            checkbox.addEventListener('change', function() {
                // Hide all sections before showing the groupAirport section
                hideAllSections();

                // Show or hide the groupAirport section based on checkbox status
                const groupAirportSection = document.getElementById('groupAirport');
                if (this.checked) {
                    groupAirportSection.style.display = 'block';
                }
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $('#report_tab').on('click', function() {
                if ($.fn.DataTable.isDataTable('#kt_airline_reports')) {
                    $('#kt_airline_reports').DataTable().destroy();
                }

                $('#kt_airline_reports').DataTable({
                    processing: true,
                    serverSide: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 3,
                        rightColumns: 1
                    },
                    ajax: {
                        url: "{{ route('admin.airlines.index') }}",
                        type: "GET",
                        data: function(d) {
                            d.tab = 'reports'; // Specify it's the reports tab
                            d.airline = $('select[name="airline[]"]').val(); // Get multiple airline values
                            d.airport = $('select[name="airport[]"]').val(); // Get multiple airport values
                            d.date_from = $('input[name="date_from"]').val(); // Selected "From" date
                            d.date_to = $('input[name="date_to"]').val(); // Selected "To" date
                            d.type = $('select[name="type"]').val(); // Selected type (Departure/Arrival/All)
                        },
                        dataSrc: 'data'
                    },
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500],
                        [10, 25, 50, 100, 500]
                    ],
                    columns: [{
                        data: 'id',
                        title: 'No',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                        {
                            data: 'iata',
                            title: 'Airline',
                            render: function(data, type, row) {
                                return '<img src="/storage/airline_img/' + data + '.png" class="mh-35px mw-80px">';
                            }
                        },
                        {
                            data: 'icao',
                            title: 'ICAO'
                        },
                        {
                            data: 'iata',
                            title: 'IATA'
                        },
                        {
                            data: 'flights_count',
                            title: 'Total Flights'
                        },
                        {
                            data: 'flights_2018',
                            title: '2018 Flights'
                        },
                        {
                            data: 'flights_2019',
                            title: '2019 Flights'
                        },
                        {
                            data: 'flights_2020',
                            title: '2020 Flights'
                        },
                        {
                            data: 'flights_2021',
                            title: '2021 Flights'
                        },
                        {
                            data: 'flights_2022',
                            title: '2022 Flights'
                        },
                        {
                            data: 'flights_2023',
                            title: '2023 Flights'
                        },
                        {
                            data: 'flights_2024',
                            title: '2024 Flights'
                        }
                    ]
                });
            });

            // Trigger filter logic when the 'Generate' button is clicked
            $('.submitButton').on('click', function() {
                $('#report_tab').trigger('click');
            });
        });
    </script>
@endpush
