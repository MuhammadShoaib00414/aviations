<div id="filterForm">


    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col-lg-2 col-sm-6 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Airline</label>
                    {{-- <select class="multiselect" id="airline_id" name="airline[]" multiple>

                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}">
                                {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                            </option>
                        @endforeach
                    </select> --}}
                    <select autocomplete="off" class="input rounded" name="airline[]" data-close-on-select="false" data-placeholder="Select Options" data-allow-clear="true" id="airline" multiple="multiple">
                        <option value="select-all" class="airline-option">select all</option>
                        @foreach ($airlines as $airline)
                        <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}" data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"><span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | <span>{{ $airline->icao }}</span> | {{ $airline->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-sm-6 mt-4  ">
                    <label class="mb-0 w-60px ms-2">Airport</label>
                    {{-- <select class="multiselect" id="airport" name="airport[]" multiple>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                        @endforeach
                    </select> --}}
                    {{-- <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                        multiple>
                        @foreach ($handling as $codes)
                            <option value="{{ $codes->iata_code }}">
                                {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                        @endforeach
                    </select> --}}
                    <select class="input rounded h-25px" id="airport" name="airport_iata_code[]" data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true" multiple="multiple">
                        <option value="select-all">Select All</option> 
                        @foreach ($handling as $codes)
                            <option value="{{ $codes->iata_code }}" data-icao="{{ $codes->icao_code }}" data-iata="{{ $codes->iata_code }}">
                                {{ $codes->icao_code }} | {{ $codes->iata_code }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <div class="col-lg-2 col-sm-6 mt-4  ">
                    <label class="mb-0 w-60px ms-2">Type</label>
                    <select class="input rounded h-25px type" name="type">
                        <option value="All" selected>All</option>
                        <option value="Departure">Departure</option>
                        <option value="Arrival">Arrival</option>
                    </select>


                </div>
                <div class="col-lg-2 col-sm-6 mt-4 ">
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
                <div class="col-lg-2 col-sm-6 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    {{-- <input class="datepicker input  rounded h-25px" id="toDate"> --}}
                    <input type="text" class="datepicker input rounded h-25px" id="toDate" name="date_to"
                        disabled>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4 ">
                    <label class="mb-0 w-60px">Sector</label>

                    {{-- <select class="multiselect" name="itinerary[]" multiple="multiple">
                        @foreach ($flights->unique('itinerary') as $data)
                            <option value="{{ $data->itinerary }}">
                                {{ $data->itinerary }}
                            </option>
                        @endforeach
                    </select> --}}
                    <select class="input rounded h-25px ms-2 multiselect" name="itinerary[]" id="itern"
                    multiple>
                    @foreach ($itineraries as $item)
                        <option value="{{ $item }}">{{ $item }}</option>
                    @endforeach
                </select>

                </div>
            </div>
            <div class="row ">


                <div class="col-lg-2 col-sm-6 mt-4  ">
                    <div>
                        <label class=" fs-7 my-0 ms-2">Year</label>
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
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 mt-4  ">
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
                        </svg> </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card my-2" style="display:none">
    <div class="card-body py-3 px-5">
        <div>
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mt-4">
                    <label class="mb-0 ps-6">Airline</label>
                    <div class="d-flex">
                        <div class="w-10px"></div>
                        <div class="input-group justify-content-center">
                            <select class="multiselect" name="airline[]" multiple>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}">
                                        <span class=" mb-0 ml-0 w-35px"> {{ $airline->iata }} | {{ $airline->icao }}
                                            |
                                            {{ $airline->name }} </span>
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col mt-4 ">
                    <label class="mb-0 ps-5 w-65px">Airport</label>
                    <select class="multiselect" name="airport[]" multiple>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">
                                {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option>
                        @endforeach
                    </select>


                </div>
                <div class="col mt-4 ">
                    <label class="mb-0 ps-6 w-60px">Type</label>
                    <div class="input-group justify-content-center">
                        <select class="input rounded h-25px type" name="type" style="width:90%">
                            <option value="All" selected>All</option>
                            <option value="Departure">Departure</option>
                            <option value="Arrival">Arrival</option>
                        </select>
                    </div>
                </div>


                <div class="col mt-4 ">
                    <label class="mb-0 ps-5 w-65px">Sector</label>
                    <select class="multiselect" name="itinerary[]" multiple>
                        @foreach ($flights->unique('itinerary') as $data)
                            <option value="{{ $data->itinerary }}">
                                {{ $data->itinerary }}
                            </option>
                        @endforeach
                    </select>


                </div>
                <div class="col mt-4 ">
                    <label class="mb-0 w-100px">Flight Number</label>
                    <div class="input-group justify-content-center">
                        <select class="multiselect" name="flights[]" multiple="multiple">
                            @foreach ($flights->unique('flight_info') as $flight)
                                <option value="{{ $flight->flight_info }}">
                                    {{ $flight->flight_info }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>
            <div class="row">
                <div class="col mt-4">
                    <div>
                        <label class="mb-0 ps-8">From</label>
                    </div>
                    <div class="d-flex">
                        <input id="fromToRadio" class="form-check-input w-17px h-15px mt-1-3" type="radio"
                            name="filterType">
                        <input id="dateFrom" class="input rounded h-25px datepicker ms-2" name="date_from"
                            autocomplete="off">
                    </div>
                </div>
                <div class="col mt-4">
                    <label class="mb-0 ps-2 w-65px">To </label>
                    <input placeholder="" class="input rounded h-25px datepicker" name="date_to" autocomplete="off"
                        id="dateTo">
                </div>
                <div class="col mt-4 from_to_show_default" style="display:none">
                    <div>
                        <label class="mb-0 ps-8">Month</label>
                    </div>
                    <div class="d-flex">
                        <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                            name="filterType" checked>
                        <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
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
                            <!-- Other months -->
                        </select>

                    </div>
                </div>

                <div class="col mt-4 from_to_show_default" style="display:none">
                    <div>
                        <label class="mb-0 ps-4 w-65px">Year</label>
                    </div>
                    <div class="d-flex">
                        <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                            @for ($year = 2018; $year <= 2026; $year++)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>


                <div class="col mt-4 from_to_show_none d-none" style="display:none">
                    <div>
                        <label class="mb-0 ps-8">Month</label>
                    </div>
                    <div class="d-flex">
                        <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                            name="filterType" checked>
                        <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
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
                            <!-- Other months -->
                        </select>

                    </div>
                </div>

                <div class="col mt-4 from_to_show_none d-none" style="display:none">
                    <div>
                        <label class="mb-0 ps-4 w-65px">Year</label>
                    </div>
                    <div class="d-flex">
                        <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                            @for ($year = 2018; $year <= date('Y'); $year++)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

            </div>
            <div class="row p-5">
                <div class="col mt-4 " style="display:none">
                    <label class="mb-0 w-80px">Period</label>

                    <select class="input rounded h-25px" id="tabSelector" style="width: 90%">
                        <option value="yearly" selected>Yearly</option>
                        <!-- <option value="quarterly">Quarterly</option> -->
                        <option value="monthly">Monthly</option>
                        <!-- <option value="weekly">Weekly</option>
                            <option value="weekdays">Weekdays</option> -->
                        <option value="daily">Daily</option>
                    </select>

                </div>
                <div class="col mt-4 ">
                    <label class="mb-0 w-100px">Flight Number</label>
                    <div class="input-group justify-content-center">
                        <select class="multiselect" name="flights[]" multiple="multiple">
                            @foreach ($flights->unique('flight_info') as $flight)
                                <option value="{{ $flight->flight_info }}">
                                    {{ $flight->flight_info }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>


            </div>
        </div>

    </div>
</div>
</div>
<script src="{{ asset('hrm/assets/js/plugins/simple-datatables.js') }}"></script>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

    <script>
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
                '<span class="airport-option-icao">' + (option.element.dataset.iata || ' ') + '</span> | ' +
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

 
    $('#airport').on('select2:select', function (e) {
        const selectedValue = e.params.data.id;
        const $select = $(this);
        if (selectedValue === "select-all") {

            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
            $select.trigger('change');
            $select.select2("close");
        }
    });

    $('#airport').on('change', function () {
        const $select = $(this);
        const numSelected = $select.select2('data').length;
        const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;

        $select.find('option[value="select-all"]').prop('selected', allSelected);

        if (numSelected > 1) {
            $select.next('span.select2').find('ul').html(function () {
                return `<li class="select2-selection__choice">${numSelected} selected</li>`;
            });
        }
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
}else{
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
const numSelected = $select.select2('data').length;
const allSelected = $select.find('option').not('[value="select-all"]').length === numSelected - 1;
$select.find('option[value="select-all"]').prop('selected', allSelected);
if (numSelected > 0) {
    $select.next('span.select2').find('ul').html(function() {
        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
    });
}
});

        $('#exportButton').on('click', function() {
            const airline = $('#airline_id').val();
            const airport = $('#airport').val();
            const fromDate = $('#fromDate').val();
            const toDate = $('#toDate').val();
            const year = $('#yearSelect').val();
            const month = $('#monthSelect').val();
            const period = $('#periodSelect').val();

            // Redirect to the export route with query parameters for filters
            window.location.href =
                `/export-billing-report?airlines_ids=${airline}&airport_iata_code[]=${airport}&fromDate=${fromDate}&toDate=${toDate}&year=${year}&month=${month}&period=${period}`;
        });


        document.addEventListener("DOMContentLoaded", function () {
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


    yearSelect.addEventListener('change', function () {
        const selectedYear = parseInt(this.value) || currentYear;
        const selectedMonth = parseInt(monthSelect.value) || currentMonth;
        updatePeriodOptions(selectedYear, selectedMonth);
    });

    monthSelect.addEventListener('change', function () {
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



        // $(document).ready(function () {
        //     let dataTable;

        //     $('#filterForm').on('submit', function (e) {
        //         e.preventDefault();

        //         const airline = $('#airline_id').val();
        //         const airport = $('#airport').val();
        //         const formdata = $('#fromDate').val();
        //         const todate = $('#toDate').val();
        //         const year =$('#yearSelect').val();
        //         const month = $('#monthSelect').val();
        //         const period = $('#periodSelect').val();

        //         if ($.fn.DataTable.isDataTable('#BillingReportTable')) {
        //     $('#BillingReportTable').DataTable().destroy();
        // }
        // // $('#BillingReportTable').empty(); // Optional: Clear the table if needed before reinitialization.


        //         $('#tableContainer').show(); // Show the table container


        // $('#BillingReportTable').DataTable({
        //     dom: 'Bftip',
        //         buttons: [
        //             {
        //             extend: 'excelHtml5',
        //             text: '<i class="fa fa-file-excel-o"></i> Excel', // Add icon and custom text
        //             className: 'btn btn-success',
        //             title : function() {
        //                     return "Billing-Report";
        //                 },
        //             titleAttr: 'Excel',
        //             filename: 'Biling_Report_' + new Date().toISOString().slice(0, 10),
        //             exportOptions: {
        //                 columns: ':visible' // Export only visible columns
        //             }
        //         },
        //               {
        //             extend: 'csvHtml5',
        //             text: 'CSV',
        //             className: 'btn btn-info'
        //         },
        //         {
        //                 extend : 'pdfHtml5',
        //                 title : function() {
        //                     return "Billing-Report";
        //                 },
        //                 orientation : 'landscape',
        //                 pageSize : 'A2',
        //                 text : '<i class="fa fa-file-pdf-o"> PDF</i>',
        //                 titleAttr : 'PDF',
        //                 customize: function (doc) {
        //         doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
        //         doc.content[1].layout = {
        //             hLineWidth: function () { return 0.5; },
        //             vLineWidth: function () { return 0.1; },
        //             paddingLeft: function () { return 4; },
        //             paddingRight: function () { return 4; }
        //         };
        //     }
        //             }
        //         ],
        //     processing: true,
        //     serverSide: false,
        //     searching: true,
        //     ajax: {
        //         url: '/Billing-Report-data', // API endpoint
        //         type: 'GET',
        //         data: function (d) {
        //             d.airlines_ids = airline;
        //             d.airport_iata_code = airport;
        //             d.fromDate = formdata;
        //             d.toDate = todate;
        //             d.year = year;  // Multi-select year
        //             d.month = month;
        //             d.period = period; // Include the selected period
        //         },
        //         error: function (xhr, error, thrown) {
        //             // Handle error response
        //             const response = xhr.responseJSON;
        //             if (response && response.error) {
        //                 alert(response.message); // Display the error message
        //             } else {
        //                 alert('An unexpected error occurred.');
        //             }
        //         }

        //     },
        //      paging: true,
        //         pageLength: 50,
        //         lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
        //         fixedHeader: true,
        //         scrollX: true,   // Enable horizontal scrolling
        //         fixedColumns: {
        //             leftColumns: 6,
        //         },

        //     columns: [
        //         { data: 'flight_datetime', name: 'flight_datetime',

        //     },       // Date
        //         { data: 'departure_airport_code', name: 'departure_airport_code' }, // Station
        //         {
        //     data: 'flight_info', // The data field
        //     name: 'flight_info', // The column name
        //     render: function(data, type, row) {
        //         if (type === 'display' && data) {
        //             // Return the formatted HTML with styled text
        //             return `<span class="text-danger">${data}</span>`;
        //         }
        //         return data; // Fallback for other types or if data is missing
        //     }
        // },
        //         { data: 'ACR', name: 'ACR' },   // A/C Reg
        //         { data: 'aircraft_type', name: 'aircraft_type' },           // A/C Type
        //         { data: 'fo', name: 'fo',
        //         render: function (data, type, row) {
        //             if (type === 'display' && data) {
        //                 return `<span class="text-success">${data}</span>`;
        //             }
        //                  return data; // Fallback for other types or if data is missing
        //         }
        //         },//I/B FLT NO
        //         { data: 'arrival_airport_code', name: 'arrival_airport_code' }, // TO
        //         { data: 'statime', name: 'statime' ,
        //         render: function(data, type, row) {
        //             return new Date(data).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
        //         }
        //         },

        //     { data: 'atatime', name: 'atatime',
        //         render: function(data, type, row) {
        //             return data ? new Date(data).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }) : '';
        //         }
        //         },                      // STD
        //         {
        //     data: null, // Custom rendering logic
        //     name: 'late_arrival_minutes',
        //     render: function(data, type, row) {
        //         const parseTime = (timeString) => {
        //             const [hours, minutes] = timeString.split(':').map(Number);
        //             return hours * 60 + minutes; // Convert to total minutes
        //         };

        //         const formatMinutesToHours = (minutes) => {
        //             const hours = Math.floor(minutes / 60);
        //             const mins = minutes % 60;
        //             return `${hours}.${mins.toString().padStart(2, '0')}`;
        //         };

        //         if (row.statime && row.atatime) {
        //             const staMinutes = parseTime(new Date(row.statime).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }));
        //             const ataMinutes = parseTime(new Date(row.atatime).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }));

        //             if (ataMinutes > staMinutes) {
        //                 const lateMinutes = ataMinutes - staMinutes;
        //                 return formatMinutesToHours(lateMinutes); // Convert late minutes to hours with decimal precision
        //             }
        //         }

        //         return ''; // Show nothing if conditions are not met
        //     }
        // },

        //         { data: 'arrival_airport_code', name: 'arrival_airport_code' }, // FROM
        //         // STA
        //         { data: 'std', name: 'std',
        //          render: function(data, type, row) {
        //             return new Date(data).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
        //         }
        //     },
        //                       // ATA
        //         { data: 'atd', name: 'atd',
        //         render: function(data, type, row) {
        //             return data ? new Date(data).toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' }) : '';
        //         }
        //          },
        //                             // ATD
        //         { data: 'delay_type',
        //         render: function(data, type, row) {
        //             if(data){
        //                 return `${row.delay_type} ${row.delay_code}`;
        //             }
        //             return data || '';
        //         }, name: 'delay_type'
        //         },                 // DL Code - Code
        //         {
        //     data: null, // Use null to handle custom rendering logic for multiple fields
        //     name: 'delay_time_combined',
        //     render: function (data, type, row) {
        //         // Format the delay_time for the current flight
        //         const delayTime = row.delay_time && row.delay_time.length === 4
        //             ? `${row.delay_time.substring(0, 2)}:${row.delay_time.substring(2, 4)}`
        //             : null;

        //         // Format the delay_time_fo for the paired flight
        //         const delayTimeFo = row.delay_time_fo && row.delay_time_fo.length === 4
        //             ? `${row.delay_time_fo.substring(0, 2)}:${row.delay_time_fo.substring(2, 4)}`
        //             : null;

        //         // Combine the two values based on their existence
        //         if (delayTime && delayTimeFo) {
        //             return `${delayTime}/${delayTimeFo}`;
        //         } else if (delayTime) {
        //             return delayTime;
        //         } else if (delayTimeFo) {
        //             return delayTimeFo;
        //         } else {
        //             return ''; // Return empty if both are null
        //         }
        //     }
        // },

        // {
        //     data: null, // Use null for custom rendering
        //     name: 'total_delay',
        //     render: function (data, type, row) {
        //         const formatTime = (time) => {
        //             if (time && time.length === 4) {
        //                 const hours = parseInt(time.substring(0, 2), 10);
        //                 const minutes = parseInt(time.substring(2, 4), 10);
        //                 return hours * 60 + minutes; // Convert to total minutes
        //             }
        //             return 0; // Default to 0 if invalid
        //         };

        //         // Parse delay times
        //         const delayTime = formatTime(row.delay_time);
        //         const delayTimeFo = formatTime(row.delay_time_fo);

        //         // Calculate total delay in minutes
        //         const totalMinutes = delayTime + delayTimeFo;

        //         // If total delay is 0, return an empty string
        //         if (totalMinutes === 0) {
        //             return ''; // Don't show anything
        //         }

        //         // Convert total minutes back to HH:mm format
        //         const hours = Math.floor(totalMinutes / 60);
        //         const minutes = totalMinutes % 60;

        //         return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
        //     }
        // },     // DL Code - Time
        // {
        //     data: null, // Use null for custom rendering logic
        //     name: 'total_delay',
        //     render: function (data, type, row) {
        //         // Helper function to parse time in HHMM format to total minutes
        //         const formatTime = (time) => {
        //             if (time && time.length === 4) {
        //                 const hours = parseInt(time.substring(0, 2), 10);
        //                 const minutes = parseInt(time.substring(2, 4), 10);
        //                 return hours * 60 + minutes; // Convert to total minutes
        //             }
        //             return 0; // Default to 0 if invalid or N/A
        //         };

        //         // Helper function to round to the nearest specified step
        //         const roundToStep = (value, step) => {
        //             return Math.round(value / step) * step;
        //         };

        //         // Parse delay times into minutes
        //         const delayTimeMinutes = formatTime(row.delay_time);
        //         const delayTimeFoMinutes = formatTime(row.delay_time_fo);

        //         // Calculate total delay in minutes
        //         const totalMinutes = delayTimeMinutes + delayTimeFoMinutes;

        //         // Convert total minutes to hours as a decimal
        //         const delayInHours = totalMinutes / 60;

        //         // Round the delay in hours to the nearest 0.25
        //         const roundedDelay = roundToStep(delayInHours, 0.25);

        //         // If rounded delay is 0, return an empty string
        //         if (roundedDelay === 0) {
        //             return '';
        //         }

        //         // Return the rounded delay
        //         return roundedDelay.toFixed(2); // Ensure 2 decimal places for consistency
        //     }
        // },
        // {
        //     data: 'total_pax_In', // This matches the computed column from the query
        //     name: 'total_pax_In', // The column name
        //     render: function(data, type, row) {
        //         return data !== null ? data : ''; // Show 'N/A' if the data is null
        //     }
        // },
        //         { data: 'pax_inf_fo', name: 'pax_inf_fo'},
        //         {
        //     data: 'pax_tra',
        //     name: 'pax_tra',
        //     render: function (data) {
        //         return data ? data : ''; // Return empty string for null values
        //     }
        // },
        // {
        //     data: 'inf',
        //     name: 'inf',
        //     render: function (data) {
        //         return data ? data : ''; // Return empty string for null values
        //     }
        // },
        //         {
        //     data: null, // Use null because the data will be computed
        //     name: 'total_pax_out', // Name for the column
        //     render: function(data, type, row) {
        //         // Ensure the required fields are available and handle null values
        //         const paxYActual = row.pax_y_actual ? parseInt(row.pax_y_actual, 10) : '';
        //         const paxCActual = row.pax_c_actual ? parseInt(row.pax_c_actual, 10) : '';

        //         // Compute the total
        //         const totalPaxOut = paxYActual + paxCActual;

        //         // Return the computed value
        //         return totalPaxOut;
        //     }
        // },
        //         { data: 'pax_inf_actual', name: 'pax_inf_actual' },         // PAX - INF
        //         { data: 'umnr_value', name: 'UMNR' },
        //         { data: 'umnr_out_value', name: 'UMNR_out' },         // Baggage IN - PCs
        //         { data: 'No_Of_Ckin', name: 'No_Of_Ckin'}, // No_Of_Ckin Counter
        //         { data: 'cancel_by_name', name: 'cancel_by_name'},
        //         { data: 'cancellation_received_at', name: 'DateTime'}, // Cancelation Date Time
        //         { data: 'cancellation_received_at', name: 'cancel_time' },// Cancellation Recived At
        //         { data: 'cancellation_reason', name: 'cancellation_reason' },//cancellation_reason
        //         // { data: 'cargo_pcs', name: 'cargo_pcs' },             // Cargo IN - PCs

        //         // No. of CKIN Counters

        //     ],

        //         order: [[0, 'desc']] // Default sorting by the first column (flight_datetime) in ascending order

        //     });

        // // $('#generate').on('click', function () {
        // //     table.ajax.reload();
        // // });

        //     var table = $('#BillingReportTable').DataTable();

        //     // // Custom search
        //     $('#search').on('keyup', function() {
        //         table.search(this.value).draw();
        //     });

        // // $('#reset').on('click', function() {
        // //     location.reload();
        // // });
        // // Reset Filters and Reload DataTable
        // // $('#resetButton').on('click', function () {
        // //     $('#airline_id').val('').trigger('change');  // Reset airline filter
        // //     $('#airport').val('').trigger('change');  // Reset airport filter
        // //     $('#fromDate').val('');  // Reset from date
        // //     $('#toDate').val('');  // Reset to date
        // //     $('#BillingReportTable').DataTable().ajax.reload();  // Reload DataTable
        // // });
        //     // Reset filters
        //     $('#resetButton').on('click', function () {
        //         $('#airline_id').val('');
        //         $('select[name="airlines_ids[]"]').val('')
        //         $('#airport').val('');
        //         $('#fromDate').val('');
        //         $('#toDate').val('');
        //         $('#yearSelect').val('');
        //         $('#monthSelect').val('');
        //         $('#periodSelect').val('');
        //         $('#search').val('');
        //         $('#tableContainer').hide(); // Show the table container
        //         table.ajax.reload();
        //     });
        // // Generate Report with Filters
        // $('#generateButton').on('click', function () {
        //     $('#BillingReportTable').DataTable().ajax.reload();  // Reload DataTable with filters
        // });
        // });
        // });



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
    </script>

    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fromToRadio = document.getElementById('fromToRadio');
            const monthYearRadio = document.getElementById('monthYearRadio');
            const monthSelect = $('#monthSelect'); // Using jQuery selector for multiselect
            const yearSelect = $('#yearSelect');
            const dateFrom = $('#dateFrom');
            const dateTo = $('#dateTo');

            function toggleInputs() {
                if (fromToRadio.checked) {

                    $('.from_to_show_default').addClass('d-none');
                    $('.from_to_show_none').removeClass('d-none');

                    // Enable "From and To" inputs, disable "Month and Year" selects
                    dateFrom.prop('disabled', false);
                    dateTo.prop('disabled', false);

                    // Reset the values in the "Month and Year" selects
                    monthSelect.prop('disabled', true);
                    yearSelect.prop('disabled', true);


                    // Clear Select2 dropdowns (deselect all options)
                    monthSelect.val([]).trigger('change'); // Clear Select2 and reset
                    yearSelect.val([]).trigger('change'); // Clear Select2 and reset
                } else if (monthYearRadio.checked) {
                    $('.from_to_show_default').removeClass('d-none');
                    $('.from_to_show_none').addClass('d-none');
                    // Enable "Month and Year" multiselects, disable "From and To" inputs
                    monthSelect.prop('disabled', false);
                    yearSelect.prop('disabled', false);

                    dateFrom.prop('disabled', true);
                    dateTo.prop('disabled', true);

                    // Reset the values in the "From and To" date inputs
                    dateFrom.val('');
                    dateTo.val('');
                }
            }

            // Attach event listeners to radio buttons
            $('#fromToRadio, #monthYearRadio').on('change', toggleInputs);

            // Initialize the state on page load
            toggleInputs();
        });
        $(document).ready(function() {
            // Initialize multiselect
            $('.multiselect').multiselect({
                search: true,
                selectAll: true,
                placeholder: 'Select options',
                maxHeight: 200,
                buttonWidth: '100%'
            });

            // Handle Reset button click
            $('#resetBtn').on('click', function() {
                $('select.multiselect').val(null).multiselect('refresh');
                $('input.datepicker').val('');
                $('select[name="type"]').val('All');
                $('#tabSelector').val('yearly');
            });
        });
        // On click of the Generate button
        $(document).ready(function() {
            var staffList = $('#filteredResult').DataTable({
                processing: true,
                serverSide: false,
                paging: false, // No pagination needed for this table
                ajax: {
                    url: "{{ url('get-opt-punctuality-data') }}",
                    type: "GET",
                    data: function(d) {
                        d.airline_id = $('select[name="airline[]"]').val();
                        d.airport_id = $('select[name="airport[]"]').val();
                        d.type = $('select[name="type"]').val(); // type is single select
                        d.sector = $('select[name="itinerary[]"]').val();
                        d.flight_number = $('select[name="flights[]"]').val();
                        d.from_date = $('input[name="date_from"]').val();
                        d.to_date = $('input[name="date_to"]').val();
                        d.year = $('select[name="year[]"]').val();
                        d.month = $('select[name="month[]"]').val();
                        d.period = $('select[name="period"]').val();
                    }
                },
                columns: [{
                        data: 'color_class',
                        render: function(data) {
                            return `<div class="colorBox w-60px h-20px ${data}"></div>`;
                        },
                        orderable: false,
                        searchable: false,
                    },
                    {
                        data: 'time_category',
                        className: 'align-middle'
                    },
                    {
                        data: 'count',
                        className: 'align-middle'
                    },
                    {
                        data: 'percentage',
                        className: 'align-middle',
                        render: function(data) {
                            return data + '%';
                        },
                    },
                ],
            });


            $('#search-input').on('keyup', function() {
                staffList.search($(this).val()).draw();
            });
            // $('.multiselect, .datepicker, input[name="fillter"], .fillter, year,.type').on('change', function () {
            // fetchDataAndInitChart();
            //     staffList.ajax.reload();
            // });
            $('#generateBtn').on('click', function() {
                staffList.ajax.reload();
                fetchDataAndInitChart();
                fetchDataAndInitPieChart();
            });

            $('#resetBtn').on('click', function() {
                // Reset all filters
                $('select[name="airline[]"], select[name="airport[]"], select[name="itinerary[]"], select[name="flights[]"], select[name="year[]"], select[name="month[]"], select[name="period"]')
                    .val([]).trigger('change');
                $('input[name="date_from"], input[name="date_to"]').val('');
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



        $(document).ready(function() {
            fetchDataAndInitPieChart();
            var staffList = $('#delayCodeTable').DataTable({
                processing: true,
                serverSide: true, // Enabling server-side processing
                paging: false, // No pagination needed for this table
                ajax: {
                    url: "{{ url('get-opt-delaycode-data') }}",
                    type: "GET",
                    data: function(d) {
                        // Dynamically pass the form field values to the request
                        d.airline_id = $('select[name="airline[]"]').val();
                        d.airport_id = $('select[name="airport[]"]').val();
                        d.type = $('select[name="type"]').val(); // type is single select
                        d.sector = $('select[name="itinerary[]"]').val();
                        d.flight_number = $('select[name="flights[]"]').val();
                        d.from_date = $('input[name="date_from"]').val();
                        d.to_date = $('input[name="date_to"]').val();
                        d.year = $('select[name="year[]"]').val();
                        d.month = $('select[name="month[]"]').val();
                        d.period = $('select[name="period"]').val();
                    }
                },
                columns: [
                    // { data: 'flight_id', name: 'flight_id' },
                    {
                        data: 'flight_delays',
                        name: 'flight_delays'
                    },
                    {
                        data: 'delayTime',
                        name: 'delayTime'
                    },
                    {
                        data: 'flight_no',
                        name: 'flight_no'
                    }, // Delay count
                    {
                        data: 'delayTime_count',
                        name: 'delayTime_count'
                    }, // Delay time count
                    {
                        data: 'percentage',
                        name: 'percentage'
                    }, // Percentage
                ],
                order: [
                    [0, 'asc']
                ] // Optional: Ordering the data by flight_id initially (optional)
            });

            $('#search-input').on('keyup', function() {
                staffList.search($(this).val()).draw();
            });
            // $('.multiselect, .datepicker, input[name="fillter"], .fillter, year,.type').on('change', function () {
            //     //  fetchDataAndInitChart();
            //     staffList.ajax.reload();
            // });
            $('#generateBtn').on('click', function() {
                fetchDataAndInitPieChart(); // Reload chart data
                staffList.ajax.reload();
            });
            $('#resetBtn').on('click', function() {
                // Reset all filters
                $('select[name="airline[]"], select[name="airport[]"], select[name="itinerary[]"], select[name="flights[]"], select[name="year[]"], select[name="month[]"], select[name="period"]')
                    .val([]).trigger('change');
                $('input[name="date_from"], input[name="date_to"]').val('');
                staffList.ajax.reload();
            });
        });

        var KTChartsWidget27_5 = function() {
            var chart = {
                self: null,
                rendered: false
            };

            // Constants for shared settings
            const labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
            const borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
            const maxValue = 18;

            // Private method to initialize chart with dynamic data
            var initChart = function(data) {
                const element = document.getElementById("kt_charts_widget_27_5");

                if (!element) return;

                // Chart options
                const chartOptions = {
                    series: [{
                        name: ' ',
                        data: data || [55, 65, 85, 14, 33] // Default data if none is passed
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
                            dataLabels: {
                                position: 'bottom'
                            }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        textAnchor: 'start',
                        offsetX: 0,
                        formatter: function(val) {
                            var formattedVal = wNumb({
                                thousand: ','
                            }).to(val * 1000);
                            return formattedVal;
                        },
                        style: {
                            fontSize: '0px',
                            fontWeight: '600',
                            align: 'left',
                        }
                    },
                    legend: {
                        show: false
                    },
                    colors: ['#50CD89', '#50cd898f', '#f1416c3d', '#f1416c94', '#f1416c'],
                    xaxis: {
                        categories: ["On-Time", "Within 15 mins", 'Within 30 mins', 'Within 60 mins',
                            'Above 60 mins'
                        ],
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
                            formatter: function(val) {
                                if (Number.isInteger(val)) {
                                    const percentage = parseInt(val * 100 / maxValue).toString();
                                    return val + ' - ' + percentage + '%';
                                }
                                return val;
                            },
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
                            formatter: function(val) {
                                return val;
                            }
                        }
                    }
                };

                chart.self = new ApexCharts(element, chartOptions);

                setTimeout(function() {
                    chart.self.render();
                    chart.rendered = true;
                }, 200);
            };

            // Public method to initialize with custom data
            return {
                init: function(data) {
                    initChart(data);

                    // Update chart on theme mode change
                    KTThemeMode.on("kt.thememode.change", function() {
                        if (chart.rendered) {
                            chart.self.destroy();
                        }

                        initChart(data); // Re-initialize chart with custom data on theme change
                    });
                }
            }
        }();

        // Webpack support
        if (typeof module !== 'undefined') {
            module.exports = KTChartsWidget27_5;
        }
        var chartInstance = null; // Global chart instance

        function fetchDataAndInitChart() {
            var requestData = {
                airline_id: $('select[name="airline[]"]').val(),
                airport_id: $('select[name="airport[]"]').val(),
                type: $('select[name="type"]').val(),
                sector: $('select[name="itinerary[]"]').val(),
                flight_number: $('select[name="flights[]"]').val(),
                from_date: $('input[name="date_from"]').val(),
                to_date: $('input[name="date_to"]').val(),
                year: $('select[name="year[]"]').val(),
                month: $('select[name="month[]"]').val(),
                period: $('select[name="period"]').val()
            };

            console.log('requestData', requestData); // Debug requestData

            $.ajax({
                url: "{{ url('get-opt-punctuality-data') }}", // Adjust the API URL if needed
                type: "GET",
                data: requestData,
                success: function(response) {
                    console.log('Response:', response); // Debug response

                    if (response && response.data) {
                        // Prepare the data for the chart
                        var dynamicData = {
                            categories: response.data.slice(0, 5).map(item => item.time_category),
                            values: response.data.slice(0, 5).map(item => item.percentage)
                        };

                        console.log('dynamicData', dynamicData); // Debug dynamic data

                        // Destroy the old chart if it exists
                        if (chartInstance) {
                            chartInstance.destroy(); // This will remove the previous chart
                        }

                        // Define chart options with consistent design
                        var chartOptions = {
                            series: [{
                                name: 'Punctuality',
                                data: dynamicData.values
                            }],
                            chart: {
                                type: 'bar',
                                height: 250,
                                fontFamily: 'inherit',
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
                                    dataLabels: {
                                        position: 'bottom' // Text positioning
                                    }
                                }
                            },
                            dataLabels: {
                                enabled: true,
                                textAnchor: 'start',
                                offsetX: 0,
                                formatter: function(val, opts) {
                                    var val = val * 1000;
                                    var Format = wNumb({
                                        thousand: ','
                                    });

                                    return Format.to(val);
                                },
                                style: {
                                    fontSize: '0px',
                                    fontWeight: '600',
                                    align: 'left',
                                }
                            },
                            legend: {
                                show: false
                            },
                            colors: ['#50CD89', '#50cd898f', '#f1416c3d', '#f1416c94', '#f1416c'],
                            xaxis: {
                                categories: dynamicData.categories,
                                labels: {
                                    style: {
                                        colors: '#6c757d', // Label color (you can change this)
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
                                    formatter: function(val, opt) {
                                        if (Number.isInteger(val)) {
                                            var percentage = parseInt(val * 100 / 18)
                                                .toString(); // Adjust max value as needed
                                            return val + ' - ' + percentage + '%';
                                        } else {
                                            return val;
                                        }
                                    },
                                    style: {
                                        colors: '#6c757d', // Label color
                                        fontSize: '14px',
                                        fontWeight: '600'
                                    },
                                    offsetY: 2,
                                    align: 'left'
                                }
                            },
                            grid: {
                                borderColor: '#e1e4e9', // Grid color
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
                                    formatter: function(val) {
                                        return val;
                                    }
                                }
                            }
                        };

                        // Initialize the new chart with the same design options
                        chartInstance = new ApexCharts(document.getElementById("kt_charts_widget_27_5"),
                            chartOptions);

                        // Render the new chart
                        chartInstance.render();
                    } else {
                        console.error('Invalid response data:', response);
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }

        // On document ready, you can call this function to fetch data and initialize the chart
        KTUtil.onDOMContentLoaded(function() {
            fetchDataAndInitChart(); // Initialize chart with fetched data
        });



        var pieChartInstance = null; // Global chart instance

        function fetchDataAndInitPieChart() {
            var requestData = {
                airline_id: $('select[name="airline[]"]').val(),
                airport_id: $('select[name="airport[]"]').val(),
                type: $('select[name="type"]').val(),
                sector: $('select[name="itinerary[]"]').val(),
                flight_number: $('select[name="flights[]"]').val(),
                from_date: $('input[name="date_from"]').val(),
                to_date: $('input[name="date_to"]').val(),
                year: $('select[name="year[]"]').val(),
                month: $('select[name="month[]"]').val(),
                period: $('select[name="period"]').val()
            };

            console.log('requestData', requestData); // Debug requestData

            $.ajax({
                url: "{{ url('get-opt-delaycode-data') }}", // Adjust the API URL if needed
                type: "GET",
                data: requestData,
                success: function(response) {
                    console.log('Response:', response); // Debug response
                    if (response && response.data) {
                        // Destroy the old chart if it exists
                        if (pieChartInstance) {
                            pieChartInstance.destroy(); // This will remove the previous chart
                        }
                        console.log('response upd', response);
                        // Define pie chart options with dynamic data
                        var pieChartOptions = {
                            type: 'pie',
                            data: {
                                labels: ['BA RA', 'BA GA', 'Others'], // Labels for the chart
                                // labels: dynamicLabels,  // Dynamically set the labels
                                datasets: [{
                                    label: 'Reasons Of Delay',
                                    data: [response.racountpercentage, response.gacountpercentage,
                                        response.othercountpercentage
                                    ],
                                    // data: dynamicData,  // Dynamically set the data
                                    backgroundColor: ['#f44336', '#4CAF50',
                                        '#E4E6EF'
                                    ], // Use predefined colors, or make it dynamic
                                    borderColor: ['#f44336', '#4CAF50', '#E4E6EF'],
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'top'
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(tooltipItem) {
                                                return tooltipItem.label + ': ' + tooltipItem.raw +
                                                    '%'; // Add percentage to tooltip
                                            }
                                        }
                                    }
                                }
                            }
                        };

                        // Get the context of the canvas element
                        var ctx = document.getElementById('myChart').getContext('2d');

                        // Initialize the new chart with the dynamic data
                        pieChartInstance = new Chart(ctx, pieChartOptions);
                    } else {
                        console.error('Invalid response data:', response);
                    }
                },
                error: function(error) {
                    console.error('Error fetching data:', error);
                }
            });
        }



        // Set up the chart data
        // var ctx = document.getElementById('myChart').getContext('2d');
        // var myChart = new Chart(ctx, {
        //     type: 'pie', // Pie chart
        //     data: {
        //         labels: ['BA RA', 'BA GA', 'Others'], // Labels for the chart
        //         datasets: [{
        //             label: 'Reasons Of Delay',
        //             data: [50, 30, 20], // Data corresponding to the labels (percentages or values)
        //             backgroundColor: ['#f44336', '#4CAF50', '#E4E6EF'], // Color for each segment
        //             borderColor: ['#f44336', '#4CAF50', '#E4E6EF'],
        //             borderWidth: 1
        //         }]
        //     },
        //     options: {
        //         responsive: true,
        //         plugins: {
        //             legend: {
        //                 position: 'top'
        //             },
        //             tooltip: {
        //                 callbacks: {
        //                     label: function (tooltipItem) {
        //                         return tooltipItem.label + ': ' + tooltipItem.raw + '%'; // Add percentage to tooltip
        //                     }
        //                 }
        //             }
        //         }
        //     }
        // });
    </script>
@endpush
