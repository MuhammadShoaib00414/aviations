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

    .select2-results__option {
        font-size: 12px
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
</style>
<div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
    <div class="card my-2">
        @if ($mode === 'edit')
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Airport</label>
                        </div>
                        <div class="d-flex">
                            <select class="input rounded h-25px" id="airport_field" name="airport_id[]"
                                data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($airport1 as $codes)
                                    <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9 ms-2">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter" type="radio"
                                name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate" checked>
                            <input id="fromDate" class="datepicker input rounded h-25px ms-2" name="fromDate">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input id="toDate" class="datepicker input  rounded h-25px" name="toDate">
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-2">Period</label>
                        </div>
                        <div class="d-flex">
                            <select id="periodSelect" class="input rounded h-25px">
                                <option value="" disabled selected>Select Period</option>
                                <option value="Yearly">Yearly</option>
                                <option value="Quarterly">Quarterly</option>
                                <option value="Monthly">Monthly</option>
                                <option value="Weekly">Weekly</option>
                                {{-- <option value="Daily">Daily</option> --}}
                                <option value="Daily">Days</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-2">Month</label>
                        </div>


                        <div class="d-flex">
                            <div id="selectContainer3" class="input-container content"
                                style="display: none; width: 100%">
                                <select name="month[]" id="monthSelect" class="input rounded h-25px ms-2 multiselect"
                                    multiple>
                                    <option value="1">Jan</option>
                                    <option value="2">Feb</option>
                                    <option value="3">Mar</option>
                                    <option value="4">Apr</option>
                                    <option value="5">May</option>
                                    <option value="6">Jun</option>
                                    <option value="7">Jul</option>
                                    <option value="8">Aug</option>
                                    <option value="9">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                            </div>
                            <div id="selectContainer4" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="year1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @php
                        $currentYear = date('Y');
                        $lastYear = $currentYear - 1;
                    @endphp
                    <div class="col-lg-2 col-sm-6 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-lg-9 ms-2">Year</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter1" type="radio"
                                name="filterOption" id="radio1" data-target="#selectContainer1,#selectContainer2"
                                style="margin-right: 8px;">

                            <!-- Container for the first select -->
                            <div id="selectContainer1" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>

                            <!-- Container for the second select -->
                            <div id="selectContainer2" class="input-container content"
                                style="display: none; width: 100%">
                                <select name="year[]" id="yearSelect" class="input rounded h-25px  multiselect"
                                    multiple>
                                    {{-- @for ($year = $currentYear; $year >= 2018; $year--)
                                    <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>{{ $year }}</option>
                                    @endfor --}}


                                    <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                    <option value="{{ $lastYear }}">{{ $lastYear }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-lg-6 col-sm-6 ps-lg-4">
                        <a href="{{ route('admin.fhr-settings', request('id')) }}"
                            class=" submitButton submitButton-info w-90px pt-3 me-0 ps-3">FHR Setting</a>
                    </div>
                    <div class="col-lg-6 col-sm-6 ">
                        <div class="d-flex justify-content-end pe-2 ">
                            <button {{-- id="exportButton" --}} type="button" data-bs-toggle="modal"
                                data-bs-target="#directExport"
                                class="submitButton submitButton-info h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                                <span class="me-5">Direct Export</span>
                                <i class="ki-duotone ki-exit-up fs-2 text-light">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                            </button>

                            <button type="submit" id="reset_fhr"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                                fdprocessedid="fqx5rw">
                                Reset
                                <i class="fa-refresh  fa-solid"></i> </button>
                            <button type="submit" id="generate_fhr"
                                class="submitButton h-30px d-flex justify-content-between align-items-center ms-0 w-95px"
                                fdprocessedid="69pauh">
                                Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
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
                </div>
            </div>
        @endif
    </div>
</div>

<div id="yearlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    <!-- Yearly buttons will be dynamically added here -->
</div>
<div id="quarterlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    <!-- Quarterly buttons will be dynamically added here -->
</div>
<div id="monthButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    <!-- Monthly buttons will be dynamically added here -->
</div>
<div id="weeklyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    <!-- Weekly buttons will be dynamically added here -->
</div>
<div id="dailyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    <!-- Daily buttons will be dynamically added here -->
</div>

<div class="row mt-2">
    <div class="col-12 mt-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end" fdprocessedid="5ytvr9">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to PDF</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle" id="tableContainer">
    <table class="table mt-4 align-middle" id="airlineFHRTable">
        <thead class="text-center">
            <tr class="align-middle">

                <th rowspan="2" class="text-nowrap px-5">Date</th>
                <th rowspan="2" class="text-nowrap px-5">Station</th>
                <th rowspan="2" class="text-nowrap px-5">DEP FLT NO.</th>


                <th rowspan="2" class="text-nowrap px-5">To</th>
                <th rowspan="2" class="text-nowrap px-5">STD</th>
                <th rowspan="2" class="text-nowrap px-5">ARR FLT NO.</th>
                <th rowspan="2" class="text-nowrap px-5">From</th>
                <th rowspan="2" class="text-nowrap px-5">STA</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Reg</th>
                <th rowspan="2" class="text-nowrap px-5">A/C Type</th>
                <th rowspan="2" class="text-nowrap px-5">ATA</th>
                <th rowspan="2" class="text-nowrap px-5">ATD</th>
                <th colspan="2" class="text-nowrap px-5">DL Code</th>
                <th colspan="4" class="text-nowrap px-5">PAX</th>
                <th rowspan="2" class="text-nowrap px-5">FHR</th>
            <tr>
                <th class="px-5" style="color:black !important">Code</th>
                <th class="px-5" style="color:black !important">Time</th>
                <th class="px-5">IN </th>
                <th class="px-5">INF</th>
                <th class="px-5"> OUT</th>
                <th class="px-5">INF</th>
            </tr>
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
                    <div class="col-lg-3 col-sm-6 mt-4  ">
                        <label class="mb-0 w-60px ms-2">Airport</label>
                        {{-- <select class="input  rounded h-25px multiselect" id="airportexport"
                            name="airport_iata_code[]" multiple>
                            @foreach ($airport1 as $codes)
                                <option value="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                            @endforeach
                        </select> --}}

                        <select class="input rounded h-25px" id="airportexport" name="airport_iata_code[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($airport1 as $codes)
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
                            <input type="radio" name="exportfilterOption"
                                class="form-check-input w-17px h-15px mt-1-3" id="fromToRadioexport" checked>
                            <input type="text" class="datepicker input rounded h-25px ms-2" id="fromDateexport">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input type="text" class="datepicker input rounded h-25px" id="toDateexport">
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Year</label>
                        </div>
                        <?php
                        $currentYear = date('Y');
                        ?>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter1" type="radio"
                                name="exportfilterOption" id="exportradio1"
                                data-target="#selectContainer5,#selectContainer6" style="margin-right: 8px;">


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
                            <div id="selectContainer6" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                            <div id="selectContainer5" class="input-container content"
                                style="display: none; width: 100%">
                                <select name="month[]" id="monthSelectexport"
                                    class="input rounded h-25px ms-2 multiselect" multiple>
                                    <option value="1">Jan</option>
                                    <option value="2">Feb</option>
                                    <option value="3">Mar</option>
                                    <option value="4">Apr</option>
                                    <option value="5">May</option>
                                    <option value="6">Jun</option>
                                    <option value="7">Jul</option>
                                    <option value="8">Aug</option>
                                    <option value="9">Sep</option>
                                    <option value="10">Oct</option>
                                    <option value="11">Nov</option>
                                    <option value="12">Dec</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4   ">
                        <div>
                            <label class=" fs-7 my-0 ms-2 ms-lg-9">Period</label>
                        </div>
                        <div class="d-flex">
                            <div class="w-25px">
                            </div>
                            <select id="periodSelectexport" class="input rounded h-25px">
                                <option value="" selected disabled>Select Period</option>
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="monthly">Monthly</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="exportButton" type="button"
                    class="submitButton submitButton-yellow h-36px d-flex justify-content-center align-items-center w-auto px-3 me-3">
                    <span class="me-5">Export</span>
                    <i class="ki-duotone ki-exit-up fs-2 text-light">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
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

            $('#airport_field').select2({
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


            $('#airport_field').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                        true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#airport_field').on('change', function() {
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
                        '<span class="airport-option-icao">' + (option.element.dataset.icao || ' ') +
                        '</span> | ' +
                        '<span class="airport-option-iata">' + option.element.dataset.iata + '</span>' +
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
        jQuery(document).ready(function() {
            // 'use strict';

            jQuery('#from_date, #to_date').datetimepicker({
                format: 'Y-m-d',
                timepicker: true
            });
        });

        $('#exportButton').on('click', function() {
            const id = "{{ $id }}";

            if (!id) {
                console.error("ID is missing!");
                return;
            }

            // Get selected period from the dropdown
            const period = $('#periodSelectexport').val();

            if (!period) {
                alert("Please select a period (Daily, Weekly, Monthly).");
                return;
            }



            // Get other form values
            const airports = $('#airportexport').val();
            const fromDate = $('#fromDateexport').val();
            const toDate = $('#toDateexport').val();
            const year = $('#yearSelectexport').val();
            const month = $('#monthSelectexport').val();

            // Build query parameters
            const params = new URLSearchParams();

            if (airports && airports.length) {
                airports.forEach(airport => params.append('airport_iata_code[]', airport));
            }
            if (fromDate) params.append('fromDate', fromDate);
            if (toDate) params.append('toDate', toDate);
            if (year) params.append('year', year);
            if (month) params.append('month', month);
            if (period) params.append('period', period);

            // Determine the route based on the selected period
            let route;
            switch (period) {
                case 'daily':
                    route = "{{ route('admin.fhrdailyexport.flights', ['id' => '__ID__']) }}";
                    break;
                case 'weekly':
                    route = "{{ route('admin.fhrweeklyexport.flights', ['id' => '__ID__']) }}";
                    break;
                case 'monthly':
                    route = "{{ route('admin.fhrexport.flights', ['id' => '__ID__']) }}";
                    break;
                default:
                    console.error("Invalid period selected!");
                    return;
            }

            // Redirect to the appropriate route
            window.location.href = route.replace('__ID__', id) + `?${params.toString()}`;
        });
    </script>
    <script>
        $(document).ready(function() {
            var fhrTable;
            let selectedDay = null;
            let selectedWeek = null;
            let selectedMonth = null;
            let selectedQuarter = null;
            let selectedYear = null;


            const monthly = [{
                    name: 'Jan',
                    value: 1
                },
                {
                    name: 'Feb',
                    value: 2
                },
                {
                    name: 'Mar',
                    value: 3
                },
                {
                    name: 'Apr',
                    value: 4
                },
                {
                    name: 'May',
                    value: 5
                },
                {
                    name: 'Jun',
                    value: 6
                },
                {
                    name: 'Jul',
                    value: 7
                },
                {
                    name: 'Aug',
                    value: 8
                },
                {
                    name: 'Sep',
                    value: 9
                },
                {
                    name: 'Oct',
                    value: 10
                },
                {
                    name: 'Nov',
                    value: 11
                },
                {
                    name: 'Dec',
                    value: 12
                }
            ];

            // Generate buttons for each month
            const container = $('#monthButtonContainer');
            monthly.forEach((month) => {
                const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button" data-month="${month.value}">
                        ${month.name}
                      </button>`);
                container.append(button);
            });

            // Generate buttons for each year (last 10 years)
            const currentYear = new Date().getFullYear();
            const yearContainer = $('#yearlyButtonContainer');
            for (let i = currentYear; i >= currentYear - 2; i--) {
                const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 year-button" data-year="${i}">
                            ${i}
                          </button>`);
                yearContainer.append(button);
            }
            // Generate quarterly buttons
            const quarters = [{
                    name: 'Q1 (Jan-Mar)',
                    value: 1
                },
                {
                    name: 'Q2 (Apr-Jun)',
                    value: 2
                },
                {
                    name: 'Q3 (Jul-Sep)',
                    value: 3
                },
                {
                    name: 'Q4 (Oct-Dec)',
                    value: 4
                }
            ];

            const quarterlyContainer = $('#quarterlyButtonContainer');
            quarters.forEach((quarter) => {
                const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 quarter-button" data-quarter="${quarter.value}">
                        ${quarter.name}
                      </button>`);
                quarterlyContainer.append(button);
            });
            // Week names array
            const weekly = [{
                    name: 'Week 1 (1-7)',
                    value: 1
                },
                {
                    name: 'Week 2 (8-14)',
                    value: 2
                },
                {
                    name: 'Week 3 (15-21)',
                    value: 3
                },
                {
                    name: 'Week 4 (22-28)',
                    value: 4
                },
                {
                    name: 'Week 5 (29-31)',
                    value: 5
                }
            ];

            // Generate buttons for each week
            const weeklyContainer = $('#weeklyButtonContainer');
            weekly.forEach((week) => {
                const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 week-button" data-week="${week.value}">
                            ${week.name}
                          </button>`);
                weeklyContainer.append(button);
            });

            // Day names array (Monday to Sunday)
            const daysOfWeek = [{
                    name: 'Monday',
                    value: 1
                },
                {
                    name: 'Tuesday',
                    value: 2
                },
                {
                    name: 'Wednesday',
                    value: 3
                },
                {
                    name: 'Thursday',
                    value: 4
                },
                {
                    name: 'Friday',
                    value: 5
                },
                {
                    name: 'Saturday',
                    value: 6
                },
                {
                    name: 'Sunday',
                    value: 7
                }
            ];
            // Generate buttons for each day of the week
            const dailyContainer = $('#dailyButtonContainer');
            daysOfWeek.forEach((day) => {
                const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 day-button" data-day="${day.value}">
                            ${day.name}
                          </button>`);
                dailyContainer.append(button);
            });

            //     // Generate buttons for each day (1-31)
            //     const dailyContainer = $('#dailyButtonContainer');
            // for (let i = 1; i <= 31; i++) {
            //     const button = $(`<button class="btn btn-primary mx-2 my-2 day-button" data-day="${i}">
        //                         Day ${i}
        //                       </button>`);
            //     dailyContainer.append(button);
            // }
            // Handle dropdown change
            $('#periodSelect').on('change', function() {
                const selectedPeriod = $(this).val();

                if (selectedPeriod === 'Yearly') {
                    $('#yearlyButtonContainer').removeClass('d-none');
                    $('#monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                        .addClass('d-none');
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Monthly') {
                    $('#monthButtonContainer').removeClass('d-none');
                    $('#yearlyButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                        .addClass('d-none');
                    selectedYear = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Quarterly') {
                    $('#quarterlyButtonContainer').removeClass('d-none');
                    $('#yearlyButtonContainer, #monthButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                        .addClass('d-none');
                    selectedYear = null;
                    selectedMonth = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Weekly') {
                    $('#weeklyButtonContainer').removeClass('d-none');
                    $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #dailyButtonContainer')
                        .addClass('d-none');
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Daily') {
                    $('#dailyButtonContainer').removeClass('d-none');
                    $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer')
                        .addClass('d-none');
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                } else {
                    // Hide all if no valid option is selected
                    $('#yearlyButtonContainer, #monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                        .addClass('d-none');
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                }


            });

            function initializeFHRDataTable() {
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }

                fhrTable = $('#airlineFHRTable').DataTable({
                    processing: true,
                    serverSide: false,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedColumns: {
                        leftColumns: 6,
                    },
                    fixedHeader: true,
                    scrollX: true,

                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "FHR Report",
                            filename: 'FHR_Report_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "FHR Report",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    ajax: {
                        url: "{{ route('admin.airlineFHR.data', ['id' => $id, 'mode' => $mode]) }}",
                        type: 'GET',
                        data: function(d) {
                            // Add filter values to the request
                            d.airport_iata = $('#airport_field').val();
                            d.fromDate = $('#fromDate').val();
                            d.toDate = $('#toDate').val();
                            d.year = $('#yearSelect').val();
                            d.month = $('#monthSelect').val();
                            d.yearly = selectedYear;
                            d.monthly = selectedMonth;
                            d.quarterly = selectedQuarter;
                            d.weekly = selectedWeek;
                            d.daily = selectedDay;
                        },
                    },

                    columns: [{
                            data: 'flight_datetime',
                            name: 'flight_datetime'
                        },
                        {
                            data: 'departure_airport_code',
                            name: 'departure_airport_code'
                        }, // Station
                        {
                            data: 'flight_info',
                            name: 'flight_info'
                        }, // DEP FLT No
                        {
                            data: 'arrival_airport_code',
                            name: 'arrival_airport_code'
                        }, // TO
                        {
                            data: 'std',
                            name: 'std',
                            // render: function(data, type, row) {
                            //     return new Date(data).toLocaleTimeString('en-GB', {
                            //         hour: '2-digit',
                            //         minute: '2-digit'
                            //     });
                            // }
                        },
                        {
                            data: 'fo',
                            name: 'fo'
                        }, // ARR FLT No
                        {
                            data: 'arrival_airport_code',
                            name: 'arrival_airport_code'
                        },
                        {
                            data: 'statime',
                            name: 'statime',
                            // render: function(data, type, row) {
                            //     return new Date(data).toLocaleTimeString('en-GB', {
                            //         hour: '2-digit',
                            //         minute: '2-digit'
                            //     });
                            // }
                        },
                        {
                            data: 'ACR',
                            name: 'ACR'
                        }, // A/C Reg
                        {
                            data: 'aircraft_type',
                            name: 'aircraft_type'
                        },
                        {
                            data: 'atatime',
                            name: 'atatime',
                            // render: function(data, type, row) {
                            //     return data ? new Date(data).toLocaleTimeString('en-GB', {
                            //         hour: '2-digit',
                            //         minute: '2-digit'
                            //     }) : '';
                            // }
                        },
                        {
                            data: 'atd',
                            name: 'atd',
                            // render: function(data, type, row) {
                            //     return data ? new Date(data).toLocaleTimeString('en-GB', {
                            //         hour: '2-digit',
                            //         minute: '2-digit'
                            //     }) : '';
                            // }
                        },
                        {
                            data: 'delay_type',
                            render: function(data, type, row) {
                                if (data) {
                                    return `${row.delay_type} ${row.delay_code}`;
                                }
                                return data || ' ';
                            },
                            name: 'delay_type',
                            class:'redTime'
                        },
                        {
                            data: 'delay_time_combined',
                            name: 'delay_time',
                            class:'redTime',
                            render: function(data, type, row) {
                                if (data && data.length === 4) {
                                    return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                                }
                                return data || ''; // Return original value or fallback
                            },
                        },
                        {
                            data: 'total_pax_In',
                            name: 'pax_y_actual'
                        },
                        {
                            data: 'pax_inf_fo',
                            name: 'pax_inf_actual'
                        },
                        {
                            data: 'total_pax_out',
                            name: 'pax_mvt_total'
                        }, // PAX - OUT
                        {
                            data: 'pax_inf_actual',
                            name: 'pax_mvt_inf'
                        },
                        {
                            data: 'fhr',
                            name: 'fhr',
                            render: function(data, type, row) {
                                return `<a href="{{ url('/fhr-report') }}/${row.id}">FHR</a>`;
                            }
                        },
                    ],
                });
            }
            initializeFHRDataTable();

            // generate_fhr
            $(document).on('click', '#generate_fhr', function() {
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }

                initializeFHRDataTable();
                $('#tableContainer').show();

            });
            $('.exportCsv').on('click', function() {
                fhrTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                fhrTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                fhrTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                fhrTable.button('.buttons-copy').trigger();
            });

            $('#reset_fhr').on('click', function() {
                $('#airport_field').val('').trigger('change');
                $('#yearSelect').multiselect('reset');
                $('#monthSelect').multiselect('reset');
                $('#fromDate').val('');
                $('#toDate').val('');
                $('#periodSelect').val('');
                $('#yearlyButtonContainer,#monthButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                $('#tableContainer').hide();
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }
            });


            $('#airlineFhrSearch').on('keyup', function() {
                fhrTable.search($('#airlineFhrSearch').val()).draw();
            });

            var table = $('#airlineFHRTable').DataTable();

            // Handle month button click
            $(document).on('click', '.month-button', function() {
                selectedMonth = $(this).data(
                    'month'); // Update selectedMonth with the clicked month's value
                $('.month-button').removeClass('active'); // Remove active class from all buttons
                $(this).addClass('active'); // Add active class to the clicked button

                console.log('Selected Month:', selectedMonth); // Debugging output

                // table.ajax.reload(); // Automatically reload the table
            });

            $(document).on('click', '.year-button', function() {
                selectedYear = $(this).data('year'); // Set selectedYear
                $('.year-button').removeClass('active'); // Highlight the selected button
                $(this).addClass('active');
                console.log('Selected Year:', selectedYear); // Debugging output
                // table.ajax.reload(); // Automatically reload the table

            });

            $(document).on('click', '.quarter-button', function() {
                selectedQuarter = $(this).data('quarter');
                $('.quarter-button').removeClass('active');
                $(this).addClass('active');

                console.log('Selected Quarter:', selectedQuarter);

                // table.ajax.reload();
            });

            // Handle week button click
            $(document).on('click', '.week-button', function() {
                selectedWeek = $(this).data('week');
                $('.week-button').removeClass('active');
                $(this).addClass('active');

                console.log('Selected Week:', selectedWeek);
                // table.ajax.reload();
            });


            $(document).on('click', '.day-button', function() {
                selectedDay = $(this).data('day');
                $('.day-button').removeClass('active');
                $(this).addClass('active');
                console.log('Selected Day:', selectedDay);
                // table.ajax.reload();
            });
            $(document).ready(function() {

                $(".radio-filter").on("click", function() {
                    const targetFields = $(this).data("target").split(",");

                    if (this.checked) {

                        targetFields.forEach(function(fieldId) {
                            $(fieldId).prop("disabled", false);
                        });
                    } else {

                        $(this).prop("checked", false);
                        targetFields.forEach(function(fieldId) {
                            $(fieldId).prop("disabled", true);
                        });
                    }
                });


                $(".radio-filter").on("change", function() {
                    if (this.checked) {
                        $(".radio-filter1").not(this).each(function() {
                            const otherFields = $(this).data("target").split(",");
                            $(this).prop("checked", false);
                            otherFields.forEach(function(fieldId) {
                                $(fieldId).prop("disabled",
                                    true);
                            });
                        });
                    }
                });
            });


            $(document).ready(function() {
                $('#selectContainer1').show();
                $('#selectContainer4').show();

                $('input[name="filterOption"]').on('change', function() {
                    // Hide all content
                    $('#selectContainer2').hide();
                    $('#selectContainer3').hide();

                    // Show the content corresponding to the checked radio button
                    if ($(this).attr('id') === 'radio1') {
                        $('#selectContainer2').show();
                        $('#selectContainer3').show();
                        $('#selectContainer1').hide();
                        $('#selectContainer4').hide();
                        $('.datepicker').prop('disabled', true);
                        $('.datepicker').val('');

                    } else if ($(this).attr('id') === 'datepickerRadio') {
                        $('#selectContainer1').show();
                        $('#selectContainer4').show();
                        $('.datepicker').prop('disabled', false);

                    }
                });

                $('#selectContainer6').show();
                $('.type').prop('disabled', true);

                $('input[name="exportfilterOption"]').on('change', function() {
                    $('#yearSelectexport').prop('disabled', true);

                    // Show the content corresponding to the checked radio button
                    if ($(this).attr('id') === 'exportradio1') {
                        $('#selectContainer5').show();
                        $('#selectContainer6').hide();
                        $('#fromDateexport').prop('disabled', true);
                        $('#toDateexport').prop('disabled', true);
                        $('#fromDateexport').val('');
                        $('#toDateexport').val('');
                        $('#yearSelectexport').prop('disabled', false);

                    } else {
                        $('#selectContainer5').hide();
                        $('#selectContainer6').show();
                        $('#yearSelectexport').prop('disabled', true);
                        $('#yearSelectexport').val('');
                        $('#monthSelectexport').multiselect('reset');

                        $('#fromDateexport').prop('disabled', false);
                        $('#toDateexport').prop('disabled', false);
                    }
                });

            });
            $(document).ready(function() {
                $('#yearSelect, #monthSelect').multiselect();

                $('#periodSelect').on('change', function() {
                    $('#yearSelect, #monthSelect').multiselect('reset');
                    $('#fromDate, #toDate ').val('');
                });
                $('#yearSelect').on('change', function() {
                    $('#yearlyButtonContainer')
                        .addClass('d-none');
                    $('#periodSelect').val('');
                });
                $('#monthSelect').on('change', function() {
                    $('#monthButtonContainer')
                        .addClass('d-none');
                    $('#periodSelect').val('');
                });
                $('#fromDate').on('click', function() {
                    $('#yearlyButtonContainer')
                        .addClass('d-none');
                    $('#periodSelect').val('');
                });
                $('#toDate').on('click', function() {
                    $('#yearlyButtonContainer')
                        .addClass('d-none');
                    $('#periodSelect').val('');
                })
                $('#datepickerRadio').on('change', function() {
                    $('#yearSelect, #monthSelect').multiselect('reset');
                });
            });

        });
    </script>
@endpush
