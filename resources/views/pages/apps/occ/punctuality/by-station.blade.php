<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    @section('title')
        OTP-By Station
    @endsection
    <style>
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
                <li><a href="#">By Station</a></li>
            </ul>
        </div>
    </div>

    <div id="filterForm">

        <form id="optFilterForm">
            <div class="card my-2">
                <div class="card-body py-3 px-5">
                    <div class="row justify-content-center">
                        <h4 class="text-muted">Filter Criteria</h4>
                        <hr class="m-0">
                        <div class="col-lg-2 col-sm-6 mt-4 ">
                            <label class="mb-0 w-60px ms-2">Airline</label>
                            <select autocomplete="off" class="input rounded" name="airline[]"
                                data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true"
                                id="airline" multiple="multiple">
                                <option value="select-all" class="airline-option">select all</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" class="airline-option"
                                        data-icao="{{ $airline->icao }}"
                                        data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}">
                                        <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                        <span>{{ $airline->icao }}</span> | {{ $airline->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="mb-0 w-60px ms-2">Airport</label>
                            <select class="input rounded h-25px" id="airport" name="airport[]"
                                data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                                multiple="multiple">
                                <option value="select-all">Select All</option>
                                @foreach ($airports as $codes)
                                    <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                        data-iata="{{ $codes->iata_code }}">
                                        {{ $codes->icao_code }} | {{ $codes->iata_code }}
                                    </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="mb-0 w-60px ms-2">Type</label>
                            <select class="input rounded h-25px type" name="type">
                                <option value="All" selected>All</option>
                                <option value="Departure">Departure</option>
                                <option value="Arrival">Arrival</option>
                            </select>
                        </div>

                        <div class="col-lg-2 col-sm-6 mt-4">
                            <div>
                                <label class=" fs-7 my-0 ms-lg-9">From</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                    id="fromToRadio">
                                <input type="text" class="datepicker input rounded h-25px ms-2" name="date_from"
                                    id="fromDate" disabled>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="my-0 ms-2">To </label>
                            <input type="text" class="datepicker input rounded h-25px" id="toDate" name="date_to"
                                disabled>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <label class="mb-0 w-60px ms-2">Sector</label>
                            <select class="input rounded h-25px ms-2 multiselect" name="itinerary[]" id="itern"
                                multiple>
                                @foreach ($itineraries as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-lg-2 col-sm-6 mt-4">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Period</label>
                            </div>
                            <div class="d-flex">
                                <select id="periodSelect" name="period" class="input rounded h-25px">
                                    <option value="" selected disabled>Select Period</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-4 ps-lg-10">
                            <div>
                                <label class=" fs-7 my-0 ms-2">Month</label>
                            </div>
                            <div class="d-flex">
                                {{-- <input class="form-check-input w-17px h-15px mt-1-3" type="radio"> --}}
                                <select name="month" id="monthSelect" class="input rounded h-25px ">
                                    <option value="" selected disabled>Select Month</option>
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

                        <div class="col-lg-2 col-sm-6 mt-4 ">
                            <div>
                                <label class=" fs-7 my-0 ms-lg-9">Year</label>
                            </div>
                            <?php
                            $currentYear = date('Y');
                            $endYear = date('Y') - 2;
                            ?>
                            <div class="d-flex align-items-center gap-2">
                                <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                    id="fromToRadioyear" checked>
                                <select name="year" id="yearSelect" class="input rounded h-25px">
                                    <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                    @for ($year = $currentYear - 1; $year >= $endYear; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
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
                                Generate <svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px"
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
                                </svg> </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="BlueBg px-2 py-1 text-light">Punctuality By Station</div>

    <div id="tableContainer">
        @include('pages.apps.occ.punctuality.partials.otp_table')
    </div>

    <div class="card-body d-flex  py-0 px-3">

        <div class="row">
            <div class="col ps-0">
                <div class="card m-2 ms-0">

                    <h4 class="p-5">On-Time</h4>
                    <div id="kt_charts_widget_38chart" class="h-200px w-400px">
                    </div>
                </div>

            </div>
            <div class="col ps-0">
                <div class="card m-2 ms-0">

                    <h4 class="p-5">Within 30 min</h4>
                    <div id="kt_charts_widget_38chart_2" class="h-200px w-400px">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col pe-0">
                <div class="card m-2 me-0">

                    <h4 class="p-5">Within 15 min</h4>
                    <div id="kt_charts_widget_38chart_1" class="h-200px w-400px">
                    </div>
                </div>

            </div>
            <div class="col pe-0">
                <div class="card m-2 me-0">

                    <h4 class="p-5">Above 1 hr</h4>
                    <div id="kt_charts_widget_38chart_3" class="h-200px w-400px">
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{--    <div class="row"> --}}
    {{--        <div class="col-lg-4 col-sm-12 mt-4 px-1"> --}}
    {{--            <div class="card pt-4 ps-0 pe-2 pb-0"> --}}
    {{--                <h4 class="ps-9">On-Time</h4> --}}
    {{--                <div id="kt_charts_widget_38chart" class="h-200px w-400px"> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--        <div class="col-lg-4 col-sm-12 mt-4 px-1"> --}}
    {{--            <div class="card pt-4 ps-0 pe-2 pb-0"> --}}
    {{--                <h4 class="ps-4 mb-0">Within 15 mins</h4> --}}
    {{--                <div id="kt_charts_widget_38chart_1" class="h-200px w-400px"> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--        <div class="col-lg-4 col-sm-12 mt-4 px-1"> --}}
    {{--            <div class="card pt-4 ps-0 pe-2 pb-0"> --}}
    {{--                <h4 class="ps-4 mb-0">Within 30 mins</h4> --}}
    {{--                <div id="kt_charts_widget_38chart_2" class="h-200px w-400px"> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--        <div class="col-lg-4 col-sm-12 mt-4 px-1"> --}}
    {{--            <div class="card pt-4 ps-0 pe-2 pb-0"> --}}
    {{--                <h4 class="ps-4 mb-0">Within 60 mins</h4> --}}
    {{--                <div id="kt_charts_widget_27_3" class="min-h-auto mb-3 h-250px"></div> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--        <div class="col-lg-4 col-sm-12 mt-4 px-1"> --}}
    {{--            <div class="card py-4 ps-0 pe-2 pb-0"> --}}
    {{--                <h4 class="ps-4 mb-0">Above 1 hr</h4> --}}
    {{--                <div id="kt_charts_widget_38chart_3" class="h-200px w-400px"> --}}
    {{--            </div> --}}
    {{--        </div> --}}
    {{--    </div> --}}

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const yearSelect = document.getElementById("yearSelect");
                const monthSelect = document.getElementById("monthSelect");
                const periodSelect = document.getElementById("periodSelect");
                const fromToRadio = document.getElementById("fromToRadio");
                const fromDate = document.getElementById("fromDate");
                const toDate = document.getElementById("toDate");
                const fromToRadioyear = document.getElementById("fromToRadioyear");

                fromToRadioyear.addEventListener("change", function() {
                    if (fromToRadioyear.checked) {
                        fromToRadio.checked = false;
                        yearSelect.disabled = false;

                        // Disable From/To fields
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

            // $(document).ready(function () {
            //     var currentYear = new Date().getFullYear();
            //     var currentMonth = new Date().getMonth() + 1; // Get current month (1-12)
            //     var daysInMonth = new Date(currentYear, currentMonth, 0).getDate(); // Get total days in month

            //     // Set default selected values on page load
            //     $('#yearSelect').val(currentYear); // Select current year
            //     $('#monthSelect').val(currentMonth); // Select current month
            //     $('#periodSelect option:first').prop('selected', true); // Auto-select first period option

            //     // Set default bi-monthly option
            //     var biMonthly2Option = document.getElementById('biMonthly2Option');
            //     if (biMonthly2Option) {
            //         biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${currentYear}-${currentMonth}`;
            //     }

            //     function toggleDateFields() {
            //         if ($('#fromToRadio').is(':checked')) {
            //             // Enable date inputs and clear year/month/period selects
            //             $('#fromDate, #toDate').prop('disabled', false).val('');
            //             $('#yearSelect, #monthSelect, #periodSelect').prop('disabled', true).val('');
            //         } else if ($('#fromToRadioyear').is(':checked')) {
            //             // Enable year/month/period selects and clear date inputs
            //             $('#fromDate, #toDate').prop('disabled', true).val('');
            //             $('#yearSelect, #monthSelect, #periodSelect').prop('disabled', false);

            //             // Set default values again if cleared
            //             if (!$('#yearSelect').val()) $('#yearSelect').val(currentYear);
            //             if (!$('#monthSelect').val()) $('#monthSelect').val(currentMonth);

            //             // **Force select the first period option**
            //             if (!$('#periodSelect').val() || $('#periodSelect').val() === "") {
            //                 $('#periodSelect option:first').prop('selected', true);
            //             }

            //             // Update bi-monthly option dynamically
            //             daysInMonth = new Date($('#yearSelect').val(), $('#monthSelect').val(), 0).getDate();
            //             if (biMonthly2Option) {
            //                 biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${$('#yearSelect').val()}-${$('#monthSelect').val()}`;
            //             }
            //         }
            //     }

            //     // Set initial state on page load
            //     $('#fromToRadioyear').prop('checked', true); // Ensure "Year" is selected by default
            //     toggleDateFields();

            //     // Listen for changes on radio buttons
            //     $('input[name="dateToggle"]').change(function () {
            //         toggleDateFields();
            //     });

            //     // Update bi-monthly option when year or month is changed
            //     $('#yearSelect, #monthSelect').change(function () {
            //         daysInMonth = new Date($('#yearSelect').val(), $('#monthSelect').val(), 0).getDate();
            //         if (biMonthly2Option) {
            //             biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${$('#yearSelect').val()}-${$('#monthSelect').val()}`;
            //         }
            //     });
            // });



            $('.dateFilter').datetimepicker({
                format: 'd-M-Y',
                timepicker: false,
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
            $('#airline').select2({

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
            $('#airline').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {
                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });
            $('#airline').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
            });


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
                        '<span class="airport-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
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

            $('#airport').on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);
                if (selectedValue === "select-all") {

                    $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $('#airport').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                }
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

                    const monthlyOption = document.createElement('option');
                    monthlyOption.value = `monthly-${selectedYear}-${selectedMonth}`;
                    monthlyOption.textContent = 'Monthly';
                    periodSelect.appendChild(monthlyOption);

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
        </script>

        <script>
            $(document).ready(function() {


                $("#optFilterForm").submit(function(event) {
                    event.preventDefault(); // Default submit ko rokna

                    let formData = $(this).serialize();

                    $.ajax({
                        url: "otp-station-data", // Laravel API endpoint
                        type: "GET",
                        data: formData,
                        dataType: "json",

                        success: function(response) {
                            console.log("Chart Data:", response.chart);

                            // Update table HTML dynamically
                            $("#tableContainer").html(response.table);

                            // Update charts
                            // updateCharts(response.chart);

                            var airportLabels = response.chart.airportLabels;

                            // Update charts
                            loadStationGraph('kt_charts_widget_38chart', 'On-Time', '--bs-green',
                                response.chart.on_time, airportLabels);
                            loadStationGraph('kt_charts_widget_38chart_1', 'Within 15 min',
                                '--bs-blue', response.chart.within_15_mins, airportLabels);
                            loadStationGraph('kt_charts_widget_38chart_2', 'Within 30 min',
                                '--bs-orange', response.chart.within_30_mins, airportLabels);
                            loadStationGraph('kt_charts_widget_38chart_3', 'Above 1 hr',
                                '--bs-pink', response.chart.above_60_mins, airportLabels);
                        },
                        error: function() {
                            console.log("Request failed");
                        }
                    });
                });
            });

            var stationCharts = {};

            function loadStationGraph(id, name, color, data, airportLabels) {
                if (stationCharts[id]) {
                    stationCharts[id].destroy();
                }

                var element = document.getElementById(id);
                if (!element) {
                    return;
                }

                var height = parseInt(KTUtil.css(element, 'height'));
                var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
                var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

                var options = {
                    series: [{
                        name: name,
                        data: data
                    }],
                    chart: {
                        fontFamily: 'inherit',
                        type: 'bar',
                        height: height,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: ['28%'],
                            borderRadius: 0,
                            dataLabels: {
                                position: "top"
                            },
                            startingShape: 'flat'
                        },
                    },
                    legend: {
                        show: false
                    },
                    dataLabels: {
                        enabled: true,
                        offsetY: -28,
                        style: {
                            fontSize: '11px',
                            colors: [labelColor]
                        },
                        formatter: function(val) {
                            return val;
                        }
                    },
                    stroke: {
                        show: true,
                        width: 2,
                        colors: ['transparent']
                    },
                    xaxis: {
                        categories: airportLabels, // ✅ Dynamically use airport labels here
                        axisBorder: {
                            show: false,
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                fontSize: '11px'
                            }
                        },
                        crosshairs: {
                            fill: {
                                gradient: {
                                    opacityFrom: 0,
                                    opacityTo: 0
                                }
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                                fontSize: '11px'
                            },
                            formatter: function(val) {
                                return val;
                            }
                        }
                    },
                    fill: {
                        opacity: 1
                    },
                    states: {
                        normal: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        hover: {
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        },
                        active: {
                            allowMultipleDataPointsSelection: false,
                            filter: {
                                type: 'none',
                                value: 0
                            }
                        }
                    },
                    tooltip: {
                        style: {
                            fontSize: '12px'
                        },
                        y: {
                            formatter: function(val) {
                                return +val;
                            }
                        }
                    },
                    colors: [KTUtil.getCssVariableValue(color), KTUtil.getCssVariableValue('--bs-success-light')],
                    grid: {
                        borderColor: borderColor,
                        strokeDashArray: 5,
                        yaxis: {
                            lines: {
                                show: true
                            }
                        }
                    }
                };

                stationCharts[id] = new ApexCharts(element, options);

                // Set timeout to properly get the parent elements width
                setTimeout(function() {
                    stationCharts[id].render();
                }, 100);
            }
        </script>
    @endpush
</x-default-layout>
