<style>
    .fhrLabel {
        margin-top: 0.15rem;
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

    #tableContainer .dataTables_length {
        padding-right: 1.25rem !important;
    }

    #airlineFHRTable tbody tr {
        height: 30px !important;
    }

    .mt-n22 {
        margin-top: -5.4rem
    }

    @media(max-width:1250px) {
        .mt-n22 {
            margin-top: -7.9rem !important
        }
    }
</style>
@can('Airline Detail FHR Seattings View')
    <a href="{{ route('admin.fhr-settings', request('id')) }}" target="_blank"><button
            class="submitButton submitButton-info w-100px me-1 float-end mt-n22 text-center">FHR Setting</button></a>
@endcan
<div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
    <div class="card my-2">
        @if ($mode === 'edit')
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col-lg-2 col-sm-6 mt-4 ">
                        <div>
                            <label class="fhrLabel fs-7 my-0 ms-2">Airport</label>
                        </div>
                        <div class="d-flex">
                            <select class="input rounded h-25px" id="airport_field" name="airport_id[]"
                                data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>

                                @foreach ($mapping_airline_airports as $mapping)
                                    <option value="{{ $mapping->airport->id }}"
                                        data-icao="{{ $mapping->airport->icao_code }}"
                                        data-iata="{{ $mapping->airport->iata_code }}"
                                        {{ count($mapping_airline_airports) === 1 ? 'selected' : '' }}>
                                        {{ $mapping->airport->icao_code }} | {{ $mapping->airport->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 pe-lg-0 ">
                        <div>
                            <label class="fhrLabel fs-7 my-0 ms-lg-9 ms-2">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter" type="radio"
                                name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate" checked>
                            <input id="fromDate" class="datepicker input rounded h-25px ms-2" name="fromDate">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-6">
                        <label class="fhrLabel my-0 ms-2">To </label>
                        <input id="toDate" class="datepicker input  rounded h-25px" name="toDate">
                    </div>

                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-6">
                        <div>
                            <label class="fhrLabelfs-7 my-0 ms-2">Period</label>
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
                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-6">
                        <div>
                            <label class="fhrLabelfs-7 my-0 ms-2">Month</label>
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
                                <select id="month1" class="input rounded h-25px" disabled>
                                    <option value="" disabled selected>Select Month</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @php
                        $currentYear = date('Y');
                        $lastYear = $currentYear - 1;
                        $secondlastYear = $currentYear - 2;
                    @endphp
                    <div class="col-lg-2 col-sm-6 mt-4 ps-lg-6">
                        <div>
                            <label class="fhrLabelfs-7 my-0 ms-lg-9 ms-2">Year</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter1" type="radio"
                                name="filterOption" id="radio1" value="radio1"
                                data-target="#selectContainer1,#selectContainer2" style="margin-right: 8px;">

                            <!-- Container for the first select -->
                            <div id="selectContainer1" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option value="" disabled selected>Select year</option>
                                </select>
                            </div>

                            <!-- Container for the second select -->
                            <div id="selectContainer2" class="input-container content"
                                style="display: none; width: 100%">
                                <select name="year[]" id="yearSelect" class="input rounded h-25px  multiselect"
                                    multiple>
                                    <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                    <option value="{{ $lastYear }}">{{ $lastYear }}</option>
                                    <option value="{{ $secondlastYear }}">{{ $secondlastYear }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-lg-12 col-sm-6 ">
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
                                class="submitButton h-30px d-flex justify-content-between align-items-center mx-0 w-95px"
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
<div id="monthlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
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
        <div class="d-flex justify-content-end exportBtns pe-5">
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
        <thead class="text-center h-20px">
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
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-lg-3 col-sm-6 mt-4  ">
                        <label class="fhrLabel mb-0 w-60px ms-2">Airport</label>
                        <select class="input rounded h-25px" id="airportexport" name="airport_iata_code[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>

                            @foreach ($mapping_airline_airports as $mapping)
                                <option value="{{ $mapping->airport->id }}"
                                    data-icao="{{ $mapping->airport->icao_code }}"
                                    data-iata="{{ $mapping->airport->iata_code }}"
                                    {{ count($mapping_airline_airports) === 1 ? 'selected' : '' }}>
                                    {{ $mapping->airport->icao_code }} | {{ $mapping->airport->iata_code }}
                                </option>
                            @endforeach

                            {{--                            @foreach ($airport1 as $codes) --}}
                            {{--                                <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}" --}}
                            {{--                                    data-iata="{{ $codes->iata_code }}"> --}}
                            {{--                                    {{ $codes->iata_code }} | {{ $codes->icao_code }} --}}
                            {{--                                </option> --}}
                            {{--                            @endforeach --}}
                        </select>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4 ">
                        <div>
                            <label class="fhrLabel fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex align-items-center">
                            <input type="radio" name="exportfilterOption"
                                class="form-check-input w-17px h-15px mt-1-3" id="fromToRadioexport" checked>
                            <input type="text" class="datepicker input rounded h-25px ms-2" id="fromDateexport">
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4  ps-9 ">
                        <label class="fhrLabel my-0 ms-2">To </label>
                        <input type="text" class="datepicker input rounded h-25px" id="toDateexport">
                    </div>
                    <div class="col-lg-3 col-sm-6 mt-4  ">
                        <div>
                            <label class="fhrLabel fs-7 my-0 ms-lg-9">Year</label>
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
                            <label class="fhrLabel fs-7 my-0 ms-2">Month</label>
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
                            <label class="fhrLabel fs-7 my-0 ms-2 ms-lg-9">Period</label>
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
                    class="submitButton submitButton-yellow h-36px d-flex justify-content-center align-items-center w-auto px-3 me-1">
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
    <script src="{{ asset('assets/js/custom/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom/moment/moment-timezone-with-data.min.js') }}"></script>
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
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Unselect All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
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
                    return option.element.dataset.iata + ' | ' + option.element.dataset.icao; // Display ICAO | IATA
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

            function fetchAvailablePeriods() {
                const baseUrl = "{{ url('/') }}"; // Base URL of the application
                const id = "{{ $id }}"; // ID from the Blade template
                const url = `${baseUrl}/airline-fhr/${id}/available-periods`;

                $.ajax({
                    url: url,
                    type: 'GET',
                    data: {
                        fromDate: $('#fromDate').val(),
                        toDate: $('#toDate').val(),
                        year: $('#yearSelect').val(),
                        month: $('#monthSelect').val(),
                    },
                    success: function(response) {
                        updatePeriodTabs(response);
                        console.log(response)
                    }
                });
            }
            // fetchAvailablePeriods();

            function updatePeriodTabs(availablePeriods) {
                // Update Days
                const daysOfWeek = [{
                        name: 'Sunday',
                        value: 1
                    },
                    {
                        name: 'Monday',
                        value: 2
                    },
                    {
                        name: 'Tuesday',
                        value: 3
                    },
                    {
                        name: 'Wednesday',
                        value: 4
                    },
                    {
                        name: 'Thursday',
                        value: 5
                    },
                    {
                        name: 'Friday',
                        value: 6
                    },
                    {
                        name: 'Saturday',
                        value: 7
                    }
                ];
                const dailyContainer = $('#dailyButtonContainer');
                dailyContainer.empty();
                daysOfWeek.forEach(day => {
                    if (availablePeriods.days.includes(day.value)) {
                        const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 day-button" data-day="${day.value}">
    ${day.name}
</button>`);
                        dailyContainer.append(button);
                    }
                });

                // Ensure weeks are sorted properly
                availablePeriods.weeks.sort((a, b) => {
                    const getWeekData = str => {
                        const match = str.match(/Week (\d+), (\d+)/);
                        return match ? {
                            week: parseInt(match[1]),
                            year: parseInt(match[2])
                        } : null;
                    };

                    const weekA = getWeekData(a);
                    const weekB = getWeekData(b);

                    if (weekA.year !== weekB.year) {
                        return weekA.year - weekB.year; // Sort by year first
                    }
                    return weekA.week - weekB.week; // Then by week number
                });

                const weeklyContainer = $('#weeklyButtonContainer');
                weeklyContainer.empty();

                availablePeriods.weeks.forEach(week => {
                    const [_, weekNumber, year] = week.match(/Week (\d+), (\d+)/); // Extract week & year

                    const button = $(`
<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 week-button"
data-week="${weekNumber}" data-year="${year}">
${week}
</button>
`);
                    weeklyContainer.append(button);
                });

                const monthContainer = $('#monthlyButtonContainer');
                monthContainer.empty();

                console.log("Appending Month Buttons...");

                availablePeriods.months.forEach(month => {
                    console.log("Processing Month:", month.name); // Debugging

                    const button = $(`
<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button"
data-month="${month.month_number}" data-year="${month.year}">
${month.name}
</button>
`);
                    monthContainer.append(button);
                });

                console.log("Final HTML inside monthlyButtonContainer:", monthContainer.html());


                const quarterlyContainer = $('#quarterlyButtonContainer');
                quarterlyContainer.empty();

                availablePeriods.quarters.forEach(quarter => {
                    const button = $(`
<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 quarter-button"
data-quarter="${quarter.quarter}" data-year="${quarter.year}">
${quarter.name}
</button>
`);
                    quarterlyContainer.append(button);
                });

                // Update Years
                const yearContainer = $('#yearlyButtonContainer');
                yearContainer.empty();
                availablePeriods.years.forEach(year => {
                    const button = $(`<button class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 year-button" data-year="${year}">
${year}
</button>`);
                    yearContainer.append(button);
                });
            }

            $('#periodSelect').on('change', function() {
                let selectedDay = null;
                let selectedWeek = null;
                let singleyear = null;
                let selectedMonth = null;
                let selectedQuarter = null;
                let selectedYear = null;
                const selectedPeriod = $(this).val();
                console.log(selectedPeriod)
                const periods = ['daily', 'weekly', 'monthly', 'quarterly', 'yearly'];

                // Hide all period containers
                periods.forEach(period => {
                    $(`#${period}ButtonContainer`).addClass('d-none');
                });

                // Show the selected period container
                if (selectedPeriod) {
                    $(`#${selectedPeriod.toLowerCase()}ButtonContainer`).removeClass('d-none');
                }
                // fetchAvailablePeriods();
            });

            // $('#fromDate').on('change', function() {
            //     fetchAvailablePeriods();
            // });

            // $('#toDate').on('change', function() {
            //     fetchAvailablePeriods();
            // })
            // });
            // $(document).ready(function() {
            let fhrTable;
            let dataTable;
            let selectedDay = null;
            let selectedWeek = null;
            let singleyear = null;
            let selectedMonth = null;
            let selectedQuarter = null;
            let selectedYear = null;


            $('#periodSelect').on('change', function() {
                const selectedPeriod = $(this).val();

                if (selectedPeriod === 'Yearly') {
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Monthly') {
                    selectedYear = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Quarterly') {
                    selectedYear = null;
                    selectedMonth = null;
                    selectedWeek = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Weekly') {
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedDay = null;
                } else if (selectedPeriod === 'Daily') {
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                } else {
                    selectedYear = null;
                    selectedMonth = null;
                    selectedQuarter = null;
                    selectedWeek = null;
                    selectedDay = null;
                    singleyear = null;
                }


            });

            function initializeFHRDataTable() {
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }

                fhrTable = $('#airlineFHRTable').DataTable({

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
                    initComplete: function() {
                        const $tableWrapper = $('#airlineFHRTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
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
                            d.singleyear = singleyear;
                            d.month = $('#monthSelect').val();
                            d.singlemonth = $('#month1').val();
                            d.yearly = selectedYear;
                            d.monthly = selectedMonth;
                            d.quarterly = selectedQuarter;
                            d.weekly = selectedWeek;
                            d.daily = selectedDay;
                        },
                    },
                    processing: true,
                    serverSide: false,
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
                        },
                        {
                            data: 'atd',
                            name: 'atd',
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
                            class: 'redTime'
                        },
                        {
                            data: 'delay_time_combined',
                            name: 'delay_time',
                            class: 'redTime',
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
                    language: {
                        info: "Showing _START_ to _END_ of _TOTAL_ flights",
                    },
                    columnDefs: [{
                        targets: 1,
                        orderable: true,
                        type: 'data-attribute',
                    }],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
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
                fetchAvailablePeriods();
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
                $('#month1').val('');
                $('#periodSelect option[value="Yearly"]').prop('disabled', false);
                $('#periodSelect option[value="Weekly"]').prop('disabled', false);
                $('#yearlyButtonContainer,#monthlyButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                    .addClass('d-none');
                $('#tableContainer').hide();
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }
                // Reset period selection dropdown
                $('#periodSelect').val('').trigger('change');

                // Hide all period containers
                const periods = ['daily', 'weekly', 'monthly', 'quarterly', 'yearly'];
                periods.forEach(period => {
                    $(`#${period}ButtonContainer`).addClass('d-none');
                });
                selectedYear = null;
                selectedMonth = null;
                selectedQuarter = null;
                selectedWeek = null;
                selectedDay = null;
                singleyear = null;
                // Optionally, clear previously fetched data
                $('#monthButtonContainer').empty();
                $('#weeklyButtonContainer').empty();
                $('#quarterlyButtonContainer').empty();
                $('#yearlyButtonContainer').empty();
                $('#dailyButtonContainer').empty();

                // Fetch available periods again (if necessary)
                fetchAvailablePeriods();

            });


            $('#airlineFhrSearch').on('keyup', function() {
                fhrTable.search($('#airlineFhrSearch').val()).draw();
            });

            var table = $('#airlineFHRTable').DataTable();

            // Handle month button click
            $(document).on('click', '.month-button', function() {
                selectedMonth = $(this).data('month');
                singleyear = $(this).data('year'); // Capture the selected year
                $('.month-button').removeClass('active');
                $(this).addClass('active');
                console.log('Selected Month:', selectedMonth, 'Year:', selectedYear);
                initializeFHRDataTable();
                table.ajax.reload();
            });

            $(document).on('click', '.year-button', function() {
                selectedYear = $(this).data('year'); // Set selectedYear
                $('.year-button').removeClass('active'); // Highlight the selected button
                $(this).addClass('active');
                console.log('Selected Year:', selectedYear); // Debugging
                initializeFHRDataTable();
                table.ajax.reload(); // Automatically reload the table

            });

            $(document).on('click', '.quarter-button', function() {
                selectedQuarter = $(this).data('quarter');
                singleyear = $(this).data('year');

                $('.quarter-button').removeClass('active');
                $(this).addClass('active');

                console.log('Selected Quarter:', selectedQuarter, 'Year:', selectedYear);
                initializeFHRDataTable();

                table.ajax.reload();
            });

            // Handle week button click
            $(document).on('click', '.week-button', function() {
                selectedWeek = $(this).data('week');
                singleyear = $(this).data('year');
                $('.week-button').removeClass('active');
                $(this).addClass('active');
                console.log('Selected Week:', selectedWeek, singleyear);
                initializeFHRDataTable();
                table.ajax.reload();
            });


            $(document).on('click', '.day-button', function() {
                selectedDay = $(this).data('day');
                $('.day-button').removeClass('active');
                $(this).addClass('active');
                console.log('Selected Day:', selectedDay);
                initializeFHRDataTable();
                table.ajax.reload();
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

                // Listen for changes in the period select dropdown
                // $('#periodSelect').on('change', function() {
                //     let selectedPeriod = $(this).val(); // Get the selected period
                //     console.log(selectedPeriod + ' selected');

                //     // Get the value of the selected radio button
                //     let selectedRadio = $('input[name="filterOption"]:checked').val();
                //     console.log('Selected Radio Button:', selectedRadio);

                //     if (selectedPeriod === 'Monthly' || selectedPeriod === 'Quarterly' ||
                //         selectedPeriod === 'Weekly' || selectedPeriod === 'Daily' ||
                //         selectedPeriod === 'Yearly') {
                //         $('#selectContainer2').hide();
                //         $('#selectContainer1').show();
                //         $('#yearSelect').multiselect('reset'); // Reset multiselect

                //         if (selectedPeriod === 'Monthly' || selectedPeriod === 'Daily') {
                //             $('#selectContainer4').show();
                //             $('#selectContainer3').hide();
                //             $('#monthSelect').multiselect('reset');

                //             // Check the radio button value and enable/disable #month1
                //             if (selectedRadio === "datepickerRadio") {
                //                 $('#month1').prop('disabled', true);
                //                 $('#month1').val('');
                //                 $('#yearSelect1').val('');
                //                 console.log("datepickerRadio selected: #month1 disabled");

                //             } else if (selectedRadio === "radio1") {
                //                 $('#month1').prop('disabled', false);
                //                 console.log("radio1 selected: #month1 enabled");
                //             }

                //         } else {
                //             if (selectedRadio === "radio1") {
                //                 $('#selectContainer3').show();
                //                 $('#selectContainer4').hide();
                //                 $('#month1').prop('disabled', false);
                //                 console.log("radio1 selected: #month1 enabled");
                //             } else if (selectedRadio === "datepickerRadio") {
                //                 $('#month1').prop('disabled', true);
                //                 console.log("datepickerRadio selected: #month1 disabled");
                //             }
                //         }
                //     } else {
                //         $('#selectContainer2').show();
                //         $('#selectContainer3').show();
                //         $('#selectContainer1').hide();
                //         $('#selectContainer4').hide();
                //         $('.datepicker').prop('disabled', true).val('');
                //         console.log("Other period selected: Containers adjusted");
                //     }
                // });

                // $(document).ready(function() {
                //     $('#selectContainer1').show();
                //     $('#selectContainer4').show();

                //     // Listen for changes in the period select dropdown
                //     $('#periodSelect').on('change', function() {
                //         let selectedPeriod = $(this).val(); // Get the selected period
                //         console.log(selectedPeriod + ' selected');

                //         if (selectedPeriod === 'Monthly' || selectedPeriod === 'Quarterly' ||
                //             selectedPeriod === 'Weekly' || selectedPeriod === 'Daily' ||
                //             selectedPeriod === 'Yearly') {
                //             $('#selectContainer2').hide();
                //             $('#selectContainer1').show();
                //             $('#yearSelect').multiselect('reset');
                //              // Reset multiselect
                //             if (selectedPeriod === 'Monthly' || selectedPeriod === 'Daily') {
                //                 $('#selectContainer4').show();
                //                 $('#selectContainer3').hide();
                //                 $('#monthSelect').multiselect('reset');

                //                 if ($('input[name="filterOption"]:checked').val() === "datepickerRadio") {
                //                     $('#month1').prop('disabled', true);
                //                     $('#month1').val('');
                //                     $('#yearSelect1').val('');
                //                     console.log("datepickerRadio");
                //                 }
                //                 if ($('input[name="filterOption"]:checked').val() === "radio1") {
                //                     $('#month1').prop('disabled', false);
                //                     console.log("radio1");

                //                 }

                //             } else {
                //                 $('#selectContainer3').show();
                //                 $('#selectContainer4').hide();
                //                 if ($('input[name="filterOption"]:checked').val() === "radio1") {
                //                     $('#month1').prop('disabled', false);
                //                 }                        }
                //         } else {
                //             $('#selectContainer2').show();
                //             $('#selectContainer3').show();
                //             $('#selectContainer1').hide();
                //             $('#selectContainer4').hide();
                //             $('.datepicker').prop('disabled', true).val('');
                //         }
                //     });

                // Listen for changes in the filter option (radio buttons)
                $('input[name="filterOption"]').on('change', function() {
                    let selectedFilter = $(this).attr('id'); // Get selected radio button ID
                    let selectedPeriod = $('#periodSelect').val(); // Get the selected period

                    if (selectedFilter === 'radio1') {
                        // Period-based filtering
                        $('#selectContainer2').show();
                        $('#selectContainer3').show();
                        $('#selectContainer4').hide();
                        $('#selectContainer1').hide();
                        $('.datepicker').prop('disabled', true).val('');

                    } else if (selectedFilter === 'datepickerRadio') {
                        $('#selectContainer2').hide();
                        $('#selectContainer3').hide();
                        $('#selectContainer4').show();
                        $('#selectContainer1').show();
                        $('#yearSelect1').prop('disabled', true);
                        $('.datepicker').prop('disabled', false);
                        $('#month1').prop('disabled', true);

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

                // $('#periodSelect').on('change', function() {
                //     // $('#yearSelect, #monthSelect').multiselect('reset');
                //     // $('#fromDate, #toDate ').val('');
                // });
                // $('#periodSelect').on('change', function() {
                //     let selectedPeriod = $(this).val(); // Get the selected value
                //     console.log(selectedPeriod + ' selected');

                //     if (selectedPeriod === 'Monthly' || selectedPeriod === 'Quarterly' ||
                //         selectedPeriod === 'Weekly' || selectedPeriod === 'Daily') {
                //         $('#selectContainer2').hide(); // Hide multiselect container
                //         $('#selectContainer1').show(); // Show single-select container
                //         $('#yearSelect').multiselect('reset'); // Reset multiselect
                //     }
                // });



                // generateWeeklyButtons(selectedYear);




                $('#datepickerRadio').on('change', function() {
                    // $('#periodSelect option[value="Weekly"]').prop('disabled', true);
                    // $('#weeklyButtonContainer')
                    // .addClass('d-none');
                    $('#yearSelect, #monthSelect').multiselect('reset');
                    // $('#periodSelect option[value="Yearly"]').prop('disabled', false);
                });
            });

        });
    </script>
@endpush
