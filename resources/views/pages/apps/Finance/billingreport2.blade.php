<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/css/select2.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

    @section('title')
        Finance
    @endsection
    <style>
        #tableContainer {
            display: none;
        }

        .text-success {
            color: #25ab62 !important
        }

        .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 3px !important;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            padding-left: 3px !important;
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }

        .airline-option span {
            display: inline-block;
        }

        .airline-option span.airline-option-iata {
            width: 20px;
        }

        .airline-option span.airline-option-icao {
            width: 27px;
        }

        .airport-option span {
            display: inline-block;
        }

        .airport-option span.airport-option-iata {
            width: 35px;
        }

        .airport-option span.airport-option-icao {
            width: 30px;
        }

        .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-search__field {
            margin-top: 5px;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Finance</a></li>
                <li><a href="#" class="secondStep">Billing Report</a></li>
            </ul>
        </div>
    </div>

    <form id="filterForm">
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col mt-4 ">
                        <label class="mb-0 w-60px ms-2">Airline</label>
                        <select class="input rounded h-25px" id="airline_id" name="airlines_ids">
                            <option value="" selected disabled>Select airline</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                    data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                    {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mt-4  ">
                        <label class="mb-0 w-60px ms-2">Airport</label>
                        {{-- <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                            multiple>
                            @foreach ($handling as $codes)
                                <option value="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                            @endforeach
                        </select> --}}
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
                    <div class="col mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex align-items-center">
                            <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                id="fromToRadio">
                            <input type="text" class="datepicker input rounded h-25px ms-2" id="fromDate" disabled>
                        </div>
                    </div>
                    <div class="col mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        {{-- <input class="datepicker input  rounded h-25px" id="toDate"> --}}
                        <input type="text" class="datepicker input rounded h-25px" id="toDate" disabled>
                    </div>
                    <div class="col mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9 ms-2">Year</label>
                        </div>
                        <?php
                        $currentYear = date('Y');
                        ?>
                        <div class="d-flex align-items-center gap-2">
                            <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                id="fromToRadioyear" checked>
                            <select name="year" id="yearSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Year</option>
                                @for ($year = $currentYear; $year >= 2018; $year--)
                                    <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                                        {{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Month</label>
                        </div>
                        <?php
                        $currentMonth = date('n'); // Get the current month as a number (1-12)
                        ?>
                        <div class="d-flex">
                            {{-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio"> --}}
                            <select name="month" id="monthSelect" class="input rounded h-25px ">
                                <option value="" disabled>Select Month</option>
                                <option value="1" {{ $currentMonth == 1 ? 'selected' : '' }}>January</option>
                                <option value="2" {{ $currentMonth == 2 ? 'selected' : '' }}>February</option>
                                <option value="3" {{ $currentMonth == 3 ? 'selected' : '' }}>March</option>
                                <option value="4" {{ $currentMonth == 4 ? 'selected' : '' }}>April</option>
                                <option value="5" {{ $currentMonth == 5 ? 'selected' : '' }}>May</option>
                                <option value="6" {{ $currentMonth == 6 ? 'selected' : '' }}>June</option>
                                <option value="7" {{ $currentMonth == 7 ? 'selected' : '' }}>July</option>
                                <option value="8" {{ $currentMonth == 8 ? 'selected' : '' }}>August</option>
                                <option value="9" {{ $currentMonth == 9 ? 'selected' : '' }}>September</option>
                                <option value="10" {{ $currentMonth == 10 ? 'selected' : '' }}>October</option>
                                <option value="11" {{ $currentMonth == 11 ? 'selected' : '' }}>November</option>
                                <option value="12" {{ $currentMonth == 12 ? 'selected' : '' }}>December</option>
                            </select>
                        </div>
                    </div>
                    <div class="col mt-4   ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Period</label>
                        </div>
                        <div class="d-flex">
                            {{-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio"> --}}
                            <select id="periodSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Period</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="d-flex justify-content-end ">
                    <button {{-- id="exportButton" --}} type="button" data-bs-toggle="modal" data-bs-target="#directExport"
                        class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                        <span class="me-5">Direct Export</span>
                        <i class="ki-duotone ki-exit-up fs-2 text-light">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                    {{-- <button id="exportButton2" type="button"
                        class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                        <span class="me-5">Direct airline Export</span>
                        <i class="ki-duotone ki-exit-up fs-2 text-light">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button> --}}
                    <button id="resetButton" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="nkv37y">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button id="generateButton" type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px ms-0"
                        fdprocessedid="unnfva">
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
    </form>

    <div class="row">
        <div class="col-12 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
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
                        <button id="copyToClipboard" class="menu-link px-3 tableExportBtns">Copy to Clipboard</button>

                    </div>
                    <div class="menu-item px-3">
                        <button id="exportExcel" class="menu-link px-3 tableExportBtns">Export to Excel</button>

                    </div>
                    <div class="menu-item px-3">
                        <button id="exportCsv" class="menu-link px-3 tableExportBtns">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button id="exportPdf" class="menu-link px-3 tableExportBtns">Export to PDF</button>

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
    <div id="errorMessage" style="display: none; color: red; margin-bottom: 10px;"></div>

    <div class="data-table table-responsive" id="tableContainer" style="display: none;">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="BillingReportTable"
            aria-describedby="tableFltDepartures_info">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Date</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Station</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Flight</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Reg</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">A/C Type</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">I/B FLT No</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATA</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATD</th>
                    <th class="text-nowrap px-5 align-middle" colspan="3">Delay / Reason</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">PAX</th>
                    <th class="text-nowrap px-5 align-middle" colspan="2">MAAS</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">No Of CKIN Counters</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">No Of CKIN Staff</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Notes</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">Cancelled</th>
                </tr>
                <tr>
                    <th class="text-nowrap px-5 align-middle text-dark">DL Code</th>
                    <th class="text-nowrap px-5 align-middle text-dark">Minutes</th>
                    <th class="text-nowrap px-5 align-middle">Ind.Min</th>
                    <th class="text-nowrap px-5 align-middle">IN</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">OUT</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">IN</th>
                    <th class="text-nowrap px-5 align-middle">OUT</th>
                    <th class="text-nowrap px-5 align-middle">By</th>
                    <th class="text-nowrap px-5 align-middle">Date Time</th>
                    <th class="text-nowrap px-5 align-middle">Received at</th>
                    <th class="text-nowrap px-5 align-middle">Reason</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="modal fade" id="directExport" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Direct Export
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 mt-4 ">
                            <label class="mb-0 w-60px ms-2">Airline</label>
                            {{-- <select class="input rounded h-25px multiselect" id="airline_idexport" name="airlines_ids" multiple>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" data-iata="{{ $airline->iata }}"
                                    data-icao="{{ $airline->icao }}" data-name="{{ $airline->name }}">
                                    {{ $airline->iata }}|{{ $airline->icao }}|{{ $airline->name }}
                                </option>
                            @endforeach
                        </select> --}}
                            <select autocomplete="off" class="input rounded" name="airlines_ids[]"
                                data-close-on-select="false" data-placeholder="Select Options"
                                data-allow-clear="true" id="airline_idexport" multiple="multiple">
                                <option value="select-all" class="airline-option">select all</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" class="airline-option"
                                        data-icao="{{ $airline->icao }}"
                                        data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                        <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                        <span>{{ $airline->icao }}</span> | {{ $airline->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4  ">
                            <label class="mb-0 w-60px ms-2">Airport</label>
                            {{-- <select class="input  rounded h-25px multiselect" id="airportexport"
                            name="airport_iata_code[]" multiple>
                            @foreach ($handling as $codes)
                                <option value="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                            @endforeach
                        </select> --}}
                            <select class="input rounded h-25px" id="airportexport" name="airport_iata_code[]"
                                data-close-on-select="false" data-placeholder="Select Airport"
                                data-allow-clear="true" multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($handling as $codes)
                                    <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4 ">
                            <div>
                                <label class=" fs-7 my-0 ms-lg-9">From</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                    id="fromToRadioexport">
                                <input type="text" class="datepicker input rounded h-25px ms-2"
                                    id="fromDateexport" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4   ">
                            <label class="my-0 ms-2">To </label>
                            <input type="text" class="datepicker input rounded h-25px" id="toDateexport" disabled>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4  ">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Year</label>
                            </div>
                            <?php
                            $currentYear = date('Y');
                            ?>
                            <div class="d-flex">
                                <select name="year" id="yearSelectexport" class="input rounded h-25px">
                                    <option value="" selected disabled>Select Year</option>
                                    @for ($year = $currentYear; $year >= 2018; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4  ">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Month</label>
                            </div>
                            <div class="d-flex">
                                {{-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio"> --}}
                                <select name="month" id="monthSelectexport" class="input rounded h-25px ">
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
                        <div class="col-lg-3 col-sm-6 mt-4   ">
                            <div>
                                <label class=" fs-7 my-0 ms-2 ms-lg-9">Period</label>
                            </div>
                            <div class="d-flex">
                                <div class="w-25px">
                                </div> <select id="periodSelectexport" class="input rounded h-25px">
                                    <option value="" selected disabled>Select Period</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button id="exportButton2" type="button"
                        class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                        <span class="me-5">Export By Airline</span>
                        <i class="ki-duotone ki-exit-up fs-2 text-light">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                    <button id="exportButton" type="button"
                        class="submitButton submitButton-yellow h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                        <span class="me-5">Export By Month</span>
                        <i class="ki-duotone ki-exit-up fs-2 text-light">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>

                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>


@if (session('alert'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'warning',
            title: 'Alert',
            text: "{{ session('alert') }}",
        });
    </script>
@endif

<script>
    $(document).ready(function() {

        $('#airportexport').select2({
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
                    '<span class="airport-option-icao">' + (option.element.dataset.iata || ' ') +
                    '</span> | ' +
                    '<span class="airport-option-iata">' + option.element.dataset.icao + '</span>' +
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
                return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
            }
        }


        $('#airportexport').on('select2:select', function(e) {
            const selectedValue = e.params.data.id;
            const $select = $(this);
            if (selectedValue === "select-all") {

                $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                    true);
                $select.trigger('change');
                $select.select2("close");
            }
        });

        $('#airportexport').on('change', function() {
            const $select = $(this);
            const numSelected = $select.select2('data').length;
            const allSelected = $select.find('option').not('[value="select-all"]').length ===
                numSelected - 1;

            $select.find('option[value="select-all"]').prop('selected', allSelected);

            if (numSelected > 1) {
                $select.next('span.select2').find('ul').html(function() {
                    return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                });
            }
        });
    });
    $(document).ready(function() {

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
                    '<span class="airport-option-icao">' + (option.element.dataset.iata || ' ') +
                    '</span> | ' +
                    '<span class="airport-option-iata">' + option.element.dataset.icao + '</span>' +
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
                return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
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
            const numSelected = $select.select2('data').length;
            const allSelected = $select.find('option').not('[value="select-all"]').length ===
                numSelected - 1;

            $select.find('option[value="select-all"]').prop('selected', allSelected);

            if (numSelected > 1) {
                $select.next('span.select2').find('ul').html(function() {
                    return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                });
            }
        });
    });
    $(document).ready(function() {
        $('#airline_id').select2({
            dropdownAutoWidth: true,
            placeholder: 'Select Airline',
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return $(
                `<div style="display: grid; grid-template-columns: 20px 5px 30px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }


        function formatSelection(option) {
            if (!option.id) return option.text;
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return `${iata} | ${icao} | ${name}`;
        }
    });
    $('#exportButton').on('click', function() {
        const airline = $('#airline_idexport').val();
        const airports = $('#airportexport').val();
        const fromDate = $('#fromDateexport').val();
        const toDate = $('#toDateexport').val();
        const year = $('#yearSelectexport').val();
        const month = $('#monthSelectexport').val();
        const period = $('#periodSelectexport').val();

        const params = new URLSearchParams();

        // if (airline) params.append('airlines_ids', airline);
        if (airline && airline.length) {
            airline.forEach(airline => params.append('airlines_ids[]', airline));
        }
        if (airports && airports.length) {
            airports.forEach(airport => params.append('airport_iata_code[]', airport));
        }
        if (fromDate) params.append('fromDate', fromDate);
        if (toDate) params.append('toDate', toDate);
        if (year) params.append('year', year);
        if (month) params.append('month', month);
        if (period) params.append('period', period);

        // Redirect with dynamically generated query string
        window.location.href = `/export-to-excel?${params.toString()}`;
    });




    $('#airline_idexport').select2({

        dropdownAutoWidth: true,
        templateResult: formatAirlineOption,
        templateSelection: formatAirlineOption,
        //closeOnSelect: false // Allow multiple selections without closing the dropdown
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

    $('#airline_idexport').on('select2:select', function(e) {
        const selectedValue = e.params.data.id;
        const $select = $(this);
        if (selectedValue === "select-all") {
            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
            $select.trigger('change');
            $select.select2("close");
        }
    });

    $('#airline_idexport').on('change', function() {
        const $select = $(this);
        const numSelected = $select.select2('data').length;
        const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;
        $select.find('option[value="select-all"]').prop('selected', allSelected);
        if (numSelected > 0) {
            $select.next('span.select2').find('ul').html(function() {
                return `<li class="select2-selection__choice">${numSelected} selected</li>`;
            });
        }
    });







    $('#exportButton2').on('click', function() {
        const airline = $('#airline_idexport').val();
        const airports = $('#airportexport').val();
        const fromDate = $('#fromDateexport').val();
        const toDate = $('#toDateexport').val();
        const year = $('#yearSelectexport').val();
        const month = $('#monthSelectexport').val();
        const period = $('#periodSelectexport').val();

        const params = new URLSearchParams();

        // if (airline) params.append('airlines_ids', airline);
        if (airline && airline.length) {
            airline.forEach(airline => params.append('airlines_ids[]', airline)); // Append each airport
            console.log(airline);
        }
        if (airports && airports.length) {
            airports.forEach(airport => params.append('airport_iata_code[]', airport)); // Append each airport
        }
        if (fromDate) params.append('fromDate', fromDate);
        if (toDate) params.append('toDate', toDate);
        if (year) params.append('year', year);
        if (month) params.append('month', month);
        if (period) params.append('period', period);


        window.location.href = `/export-to-excel-Airline?${params.toString()}`;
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

            // Add monthly option
            const monthlyOption = document.createElement('option');
            monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
            monthlyOption.textContent = 'Monthly';
            periodSelect.appendChild(monthlyOption);

            // Add bi-monthly options
            const biMonthly1Option = document.createElement('option');
            biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${selectedMonth}`;
            biMonthly1Option.textContent = 'Bi-Monthly 1-15';
            periodSelect.appendChild(biMonthly1Option);

            const biMonthly2Option = document.createElement('option');
            biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`;
            biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
            periodSelect.appendChild(biMonthly2Option);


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

    $(document).ready(function() {
        let dataTable;


        function initializeDataTable() {
            dataTable = $('#BillingReportTable').DataTable({
                dom: 'frtip', // Define the layout, but the buttons won't appear automatically
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Billing-Report",
                        filename: 'Biling_Report_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Billing-Report",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10, 10];
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5',
                        text: 'Copy to Clipboard',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ],
                serverSide: false,
                processing: true,
                searching: true,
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
                    leftColumns: 6,
                },
                ajax: {
                    url: '/Billing-Report-data2',
                    type: 'GET',
                    data: function(d) {
                        d.airlines_ids = $('#airline_id').val();
                        d.airport_iata_code = $('#airport').val();
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                        d.year = $('#yearSelect').val();
                        d.month = $('#monthSelect').val();
                        d.period = $('#periodSelect').val();
                    },
                    // error: function(xhr, error, thrown) {
                    //     const response = xhr.responseJSON;
                    //     if (response && response.error) {
                    //         alert(response.message);
                    //     } else {
                    //         alert('An unexpected error occurred.');
                    //     }
                    // }
                    // },
                    error: function(xhr) {
                        const response = xhr.responseJSON;
                        $('#tableContainer').hide(); // Hide the table
                        if (response && response.error) {
                            $('#errorMessage').text(response.message).show(); // Show error message
                        } else {
                            $('#errorMessage').text('An unexpected error occurred.').show();
                        }
                    },
                    dataSrc: function(json) {
                        if (!json || !json.data || json.data.length === 0) {
                            $('#tableContainer').hide();
                            $('#errorMessage').text(
                                'No data available. Please adjust your filters.').show();
                            return [];
                        }
                        $('#errorMessage').hide();
                        $('#tableContainer').show();
                        return json.data;
                    }
                },
                columns: [{
                        data: 'flight_datetime',
                        name: 'flight_datetime',

                    }, // Date
                    {
                        data: 'departure_airport_code',
                        name: 'departure_airport_code'
                    }, // Station
                    {
                        data: 'flight_info',
                        name: 'flight_info',
                        render: function(data, type, row) {
                            if (type === 'display' && data) {

                                return `<span class="text-danger">${data}</span>`;
                            }
                            return data;
                        }
                    },
                    {
                        data: 'ACR',
                        name: 'ACR'
                    }, // A/C Reg
                    {
                        data: 'aircraft_type',
                        name: 'aircraft_type'
                    }, // A/C Type
                    {
                        data: 'fo',
                        name: 'fo',
                        render: function(data, type, row) {
                            if (type === 'display' && data) {
                                return `<span class="text-success">${data}</span>`;
                            }
                            return data;
                        }
                    }, //I/B FLT NO

                    {
                        data: 'std',
                        name: 'atatime',
                    }, // STD
                    // ATA
                    {
                        data: 'atd',
                        name: 'atd',
                    },
                    // ATD
                    {
                        data: 'delay_type',
                        render: function(data, type, row) {
                            if (data) {
                                return `${row.delay_type} ${row.delay_code}`;
                            }
                            return data || '';
                        },
                        name: 'delay_type',
                        class: 'text-danger'

                    }, // DL Code - Code
                    {
                        data: 'delay_time_combined',
                        name: 'delay_time_combined',
                        class: 'text-danger'
                    },

                    {
                        data: 'total_delay',
                        name: 'total_delay',

                    },
                    {
                        data: 'total_pax_In',
                        name: 'total_pax_In',
                        render: function(data, type, row) {
                            return data !== null ? data : '';
                        }
                    },
                    {
                        data: 'pax_inf_fo',
                        name: 'pax_inf_fo'
                    },

                    {
                        data: 'total_pax_out',
                        name: 'total_pax_out',
                    },
                    {
                        data: 'pax_inf_actual',
                        name: 'pax_inf_actual'
                    }, // PAX - INF
                    {
                        data: 'umnr_out_value',
                        name: 'UMNR'
                    },

                    {
                        data: 'umnr_value',
                        name: 'UMNR_out'
                    }, // Baggage IN - PCs
                    {
                        data: 'No_Of_Ckin',
                        name: 'No_Of_Ckin'
                    }, // No_Of_Ckin Counter
                    {
                        data: 'No_Of_Ckin',
                        name: 'No_Of_Ckin'
                    }, // No_Of_Ckin Counter
                    {
                        data: 'No_Of_Ckin',
                        name: 'No_Of_Ckin'
                    }, // No_Of_Ckin Counter
                    {
                        data: 'cancel_by_name',
                        name: 'cancel_by_name'
                    },
                    {
                        data: 'cancellation_received_at',
                        name: 'DateTime'
                    }, // Cancelation Date Time
                    {
                        data: 'cancellation_received_at',
                        name: 'cancel_time'
                    }, // Cancellation Recived At
                    {
                        data: 'cancellation_reason',
                        name: 'cancellation_reason'
                    }, //cancellation_reason
                    // { data: 'cargo_pcs', name: 'cargo_pcs' },             // Cargo IN - PCs

                    // No. of CKIN Counters

                ],
                order: [
                    [0, 'desc']
                ]
            });
        }

        $('#filterForm').on('submit', function(e) {
            e.preventDefault();

            if ($.fn.DataTable.isDataTable('#BillingReportTable')) {
                dataTable.destroy();
            }

            initializeDataTable();
            $('#tableContainer').show();
        });

        // Reset Filters and Reload DataTable
        $('#resetButton').on('click', function() {
            $('#airline_id').val('').trigger('change');
            $('#airport').val('').trigger('change');
            $('#fromDate').val('');
            $('#toDate').val('');
            $('#yearSelect').val('');
            $('#monthSelect').val('');
            $('#periodSelect').val('');
            $('#airline_idexport').val('').trigger('change');
            $('#airportexport').val('').trigger('change');
            $('#fromDateexport').val('');
            $('#toDateexport').val('');
            $('#yearSelectexport').val('');
            $('#monthSelectexport').val('');
            $('#periodSelectexport').val('');
            $('#search').val('');
            $('#tableContainer').hide();

            if ($.fn.DataTable.isDataTable('#BillingReportTable')) {
                dataTable.destroy();
            }
        });

        // Custom Search
        $('#search').on('keyup', function() {
            if (dataTable) {
                dataTable.search(this.value).draw();
            }
        });
        // Export to CSV
        $('#exportCsv').on('click', function() {
            dataTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('#exportExcel').on('click', function() {
            dataTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('#exportPdf').on('click', function() {
            dataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('#copyToClipboard').on('click', function() {
            dataTable.button('.buttons-copy').trigger();
        });

        // initializeDataTable();
    });
    document.addEventListener("DOMContentLoaded", function() {
        const yearSelect = document.getElementById("yearSelect");
        const monthSelect = document.getElementById("monthSelect");
        const periodSelect = document.getElementById("periodSelect");
        const fromToRadio = document.getElementById("fromToRadio");
        const fromDate = document.getElementById("fromDate");
        const toDate = document.getElementById("toDate");


        fromToRadioyear.addEventListener("change", function() {
            if (fromToRadioyear.checked) {

                fromToRadio.checked = false;
                yearSelect.disabled = false;


                fromDate.disabled = true;
                toDate.disabled = true;
                $('#fromDate').val('');
                $('#toDate').val('');

                monthSelect.disabled = false;
                periodSelect.disabled = false;
            } else {

                fromDate.disabled = false;
                toDate.disabled = false;
            }
        });


        fromToRadio.addEventListener("change", function() {
            if (fromToRadio.checked) {

                yearSelect.value = "";
                yearSelect.disabled = true;


                monthSelect.disabled = true;
                periodSelect.disabled = true;
                $('#monthSelect').val('');
                $('#periodSelect').val('');

                fromDate.disabled = false;
                toDate.disabled = false;
            } else {
                $('#fromDate').val('');
                $('#toDate').val('');
                monthSelect.disabled = false;
                periodSelect.disabled = false;
            }
        });
    });

    // for export filters
    document.addEventListener("DOMContentLoaded", function() {
        const monthSelect = document.getElementById('monthSelectexport');
        const yearSelect = document.getElementById('yearSelectexport');
        const periodSelect = document.getElementById('periodSelectexport');


        const currentDate = new Date();
        const currentYear = currentDate.getFullYear();
        const currentMonth = currentDate.getMonth() + 1;
        const currentDay = currentDate.getDate();


        yearSelect.value = currentYear;
        monthSelect.value = currentMonth;


        function updatePeriodOptions(selectedYear, selectedMonth) {

            periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';


            const daysInMonth = new Date(selectedYear, selectedMonth, 0).getDate();

            // Add monthly option
            const monthlyOption = document.createElement('option');
            monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
            monthlyOption.textContent = 'Monthly';
            periodSelect.appendChild(monthlyOption);

            // Add bi-monthly options
            const biMonthly1Option = document.createElement('option');
            biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${selectedMonth}`;
            biMonthly1Option.textContent = 'Bi-Monthly 1-15';
            periodSelect.appendChild(biMonthly1Option);

            const biMonthly2Option = document.createElement('option');
            biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${selectedMonth}`;
            biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
            periodSelect.appendChild(biMonthly2Option);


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

    document.addEventListener("DOMContentLoaded", function() {
        const yearSelect = document.getElementById("yearSelectexport");
        const monthSelect = document.getElementById("monthSelectexport");
        const periodSelect = document.getElementById("periodSelectexport");
        const fromToRadio = document.getElementById("fromToRadioexport");
        const fromDate = document.getElementById("fromDateexport");
        const toDate = document.getElementById("toDateexport");


        yearSelect.addEventListener("change", function() {
            if (yearSelect.value) {
                fromToRadio.checked = false;

                fromDate.disabled = true;
                toDate.disabled = true;

                monthSelect.disabled = false;
                periodSelect.disabled = false;
            } else {

                fromDate.disabled = false;
                toDate.disabled = false;
            }
        });

        fromToRadio.addEventListener("change", function() {
            if (fromToRadio.checked) {
                yearSelect.value = "";

                monthSelect.disabled = true;
                periodSelect.disabled = true;
                $('#monthSelectexport').val('');
                $('#periodSelectexport').val('');

                fromDate.disabled = false;
                toDate.disabled = false;
            } else {
                monthSelect.disabled = false;
                periodSelect.disabled = false;
            }
        });
    });
</script>
