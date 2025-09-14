<x-default-layout>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    @section('title')
        OPS Report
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

        .disabled {
            pointer-events: none;
            background-color: #e9ecef;
            color: #6c757d;
        }

        .d-none {
            display: none;
        }

        .disabled-dropdown {
            pointer-events: none;
            opacity: 0.5;
        }

        .select2-results__option {
            font-size: 12px
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            margin-top: 2px !important;
            padding-left: 3px !important;
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }

        #tableContainer .dataTables_length {
            padding-right: 1.25rem !important
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
                <li><a href="#" class="secondStep">OPS Report</a></li>
            </ul>
        </div>
    </div>

    <form id="filterForm">

        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col me-4 mt-4 ">
                        <label class="mb-0 w-60px ms-2">Airline</label>
                        <select autocomplete="off" class="input rounded" name="airlines_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airline" data-allow-clear="true"
                            id="airline_id" multiple="multiple">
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

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 w-60px ms-2">Airport</label>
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
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-6 mb-0 mt-1 ms-lg-9">Type</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio3"
                                name="deptsac">
                            <select class="input ms-2 rounded h-25px type" id="type" name="type">
                                <option value="departure_airport_id"> Departure </option>
                                <option value="arrival_airport_id"> Arrival </option>
                                <option value="all"> All </option>
                            </select>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-3 mb-0 mt-1 ms-lg-9">Sector</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3" type="radio" id="radio4"
                                name="deptsac">
                            <!-- Container for the first select -->
                            <div id="selectContainer5" class="input-container ms-2 content"
                                style="display: none; width: 100%">
                                <select id="depsac" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                            <div id="selectContainer6" class="input-container ms-2 content"
                                style="display: none; width: 100%">

                                <select class="input rounded h-25px ms-2 multiselect" name="itern[]" id="itern"
                                    multiple>
                                    @foreach ($itineraries as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 ms-2 mb-0 mt-1">Flight Number</label>
                        </div>
                        <div class="d-flex">
                            <select class="input rounded h-25px multiselect" id="flightnumber" name="flight_number[]"
                                multiple>
                                @foreach ($flightno as $codes)
                                    <option value="{{ $codes->flight_info }}">
                                        {{ $codes->flight_info }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col me-4 mt-4">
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
                                <option value="Daily">Days</option>
                            </select>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4">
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
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <?php
                    $currentYear = date('Y');
                    $endYear = date('Y') - 2;
                    ?>
                    <div class="col mx-4 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-lg-9">Year</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter1" type="radio"
                                name="filterOption" id="radio1" data-target="#selectContainer1,#selectContainer2"
                                style="margin-right: 8px;">

                            <div id="selectContainer1" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                            <div id="selectContainer2" class="input-container content"
                                style="display: none; width: 100%">
                                <select name="year[]" id="yearSelect" class="input rounded h-25px  multiselect"
                                    multiple>
                                    <option value="{{ $currentYear }}">{{ $currentYear }}</option>
                                    @for ($year = $currentYear - 1; $year >= $endYear; $year--)
                                        <option value="{{ $year }}">{{ $year }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex">
                            <input class="form-check-input w-17px h-15px mt-1-3 radio-filter" type="radio"
                                name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate" checked>
                            <input value="{{ $yesterday ? $yesterday : old('fromDate') }}" id="fromDate" name="fromDate"
                                class="datepicker input rounded h-25px ms-2" >
                        </div>
                    </div>
                    <div class="col mx-4 mt-4">
                        <label class="my-0 ms-2">To </label>
                        <input id="toDate" name="toDate" value="{{ $yesterday ? $yesterday : '' }}"
                            class="datepicker
                      input  rounded h-25px" >
                    </div>

                </div>
            </div>
            <div class="card-footer p-3">
                <div class="col-sm-12 mt-1 ">
                    <div class="d-flex justify-content-end ">
                        <button id="reset" type="button"
                            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                            fdprocessedid="vg8z6f">
                            Reset
                            <i class="fa-refresh  fa-solid"></i> </button>
                        <button id="generate" type="submit"
                            class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                            fdprocessedid="8uokhd">
                            Search <i class="fa-search fa-solid"> </i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div id="yearlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="quarterlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="monthlyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="weeklyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div id="dailyButtonContainer" class="d-flex flex-wrap mb-3 mt-3 d-none">
    </div>
    <div class="row mt-2">
        <div class="col-12 mt-1 ">
            <div class="d-flex justify-content-end exportBtns me-5">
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

    <div class="data-table table-responsive" id="tableContainer" style="display: none">
        <table id="OpsTable" class="table dataTable mt-4 tableStandard">
            <thead class="h-20px">
                <tr>
                    <th rowspan="2" class="px-4 align-middle">Date</th>
                    <th rowspan="2" class="px-4 align-middle text-nowrap">Flight No.</th>
                    <th rowspan="2" class="px-4 align-middle">From</th>
                    <th rowspan="2" class="px-4 align-middle">To</th>
                    <th rowspan="2" class="px-4 align-middle">Notes</th>
                    <th rowspan="2" class="px-4 align-middle">CAPT</th>
                    <th rowspan="2" class="px-4 align-middle">A/C</th>
                    <th rowspan="2" class="px-4 align-middle">STD</th>
                    <th rowspan="2" class="px-4 align-middle">PTD</th>
                    <th rowspan="2" class="px-4 align-middle">ATD</th>
                    <th rowspan="2" class="px-4 align-middle">ABN</th>
                    <th rowspan="2" class="px-4 align-middle">PKD</th>
                    <th colspan="2" class="px-4 align-middle">Delay Code</th>
                    <th colspan="3" class="px-4 align-middle">PAX</th>
                    <th rowspan="2" class="px-4 align-middle">Baggage</th>
                    <th rowspan="2" class="px-4 align-middle">MAIL</th>
                    <th rowspan="2" class="px-4 align-middle">CARGO</th>
                    <th rowspan="2" class="px-4 align-middle">STA</th>
                    <th rowspan="2" class="px-4 align-middle">PTA</th>
                    <th rowspan="2" class="px-4 align-middle">ATA</th>
                    <th rowspan="2" class="px-4 align-middle">TDN</th>
                    <th rowspan="2" class="px-4 align-middle">DEP</th>

                </tr>
                <tr>
                    <th class="px-4 align-middle">Code</th>
                    <th class="px-4 align-middle">Time</th>
                    <th class="px-4 align-middle">BKD</th>
                    <th class="px-4 align-middle">ACT</th>
                    <th class="px-4 align-middle">INF</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

    </div>
</x-default-layout>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script>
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
                '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') + '</span> | ' +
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
            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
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
        let selectedDay = null;
        let selectedWeek = null;
        let selectedMonth = null;
        let selectedQuarter = null;
        let selectedYear = null;
        let singleyear = null;

        function fetchAvailablePeriods() {
            const baseUrl = "{{ url('/') }}"; // Base URL of the application
            const url = `${baseUrl}/airline-ops/available-periods`;

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    fromDate: $('#fromDate').val(),
                    type: $('#type').val(),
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


        $('input[name="filterOption"]').on('change', function() {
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
            selectedYear = null;
            selectedMonth = null;
            selectedQuarter = null;
            selectedWeek = null;
            selectedDay = null;
            singleyear = null;

        });

        function initializeDataTable() {
            table = $('#OpsTable').DataTable({
                // $('#OpsTable').DataTable({
                serverSide: false,
                ajax: {
                    url: '/OPS-report-data',
                    type: 'GET',
                    data: function(d) {
                        d.airlines_ids = $('#airline_id').val();
                        d.airport_iata_code = $('#airport').val();
                        d.flight_number = $('#flightnumber').val();
                        d.type = $('#type').val();
                        d.fromDate = $('#fromDate').val();
                        d.toDate = $('#toDate').val();
                        d.year = $('#yearSelect').val();
                        d.month = $('#monthSelect').val();
                        d.itern = $('#itern').val();
                        d.yearly = selectedYear;
                        d.monthly = selectedMonth;
                        d.quarterly = selectedQuarter;
                        d.weekly = selectedWeek;
                        d.daily = selectedDay;
                        d.singleyear = singleyear;

                        // Send the selected year
                        // d.year = selectedYear; // Send the selected year
                        // d.month = selectedMonth; // Send the selected month
                        console.log('Data being sent to the server:', d);
                    },
                    error: function(xhr, error, thrown) {
                        console.log('Error:', xhr.responseText);
                    }
                    // dataSrc: 'data',
                },
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                info: true,
                language: {
                    info: "Showing _START_ to _END_ of _TOTAL_ Flights",
                    infoEmpty: "No Flights Available",
                    infoFiltered: "(filtered from _MAX_ total flights)"
                },
                fixedHeader: true,
                scrollX: true, // Enable horizontal scrolling
                fixedColumns: {
                    leftColumns: 2, // Fix the first two columns
                },
                initComplete: function() {
                    const $tableWrapper = $('#OpsTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                columns: [{
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'flight_info',
                        name: 'flight_info'
                    },
                    {
                        data: 'from',
                        name: 'from'
                    },
                    {
                        data: 'to',
                        name: 'to'
                    },
                    {
                        data: 'notes',
                        name: 'notes'
                    },
                    {
                        data: 'capt',
                        name: 'capt'
                    },
                    {
                        data: 'A/C',
                        name: 'a_c'
                    },
                    {
                        data: 'std',
                        name: 'std'
                    },
                    {
                        data: 'ptd',
                        name: 'ptd'
                    },
                    {
                        data: 'atd',
                        name: 'atd'
                    },
                    {
                        data: 'abn',
                        name: 'abn'
                    },
                    {
                        data: 'pkd',
                        name: 'pkd'
                    },
                    {
                        data: 'dlcode',
                        name: 'dlcode',
                        render: function(data, type, row) {
                            if (data) {
                                return `<span class="text-danger">${data}</span>`;
                            }
                            return '';
                        }
                    },
                    {
                        data: 'delay_time',
                        name: 'delay_time'
                    },
                    {
                        data: 'pax_bkd',
                        name: 'pax_bkd'
                    },
                    {
                        data: 'pax_act',
                        name: 'pax_act'
                    },
                    {
                        data: 'pax_inf',
                        name: 'pax_inf'
                    },
                    {
                        data: 'baggage',
                        name: 'baggage'
                    },
                    {
                        data: 'mail',
                        name: 'mail'
                    },
                    {
                        data: 'cargo',
                        name: 'cargo'
                    },
                    {
                        data: 'sta',
                        name: 'sta'
                    },
                    {
                        data: 'pta',
                        name: 'pta'
                    },
                    {
                        data: 'ata',
                        name: 'ata'
                    },
                    {
                        data: 'tdn',
                        name: 'tdn'
                    },
                    {
                        data: 'dep',
                        name: 'dep'
                    },

                ],
                order: [
                    [0, 'desc']
                ],
            });
        }
        initializeDataTable();
        $('#tableContainer').show();

        var table = $('#OpsTable').DataTable();

        $('#search').on('keyup', function() {
            table.search(this.value).draw();
        });

        // $('#generate').on('click', function() {
        //     if ($.fn.DataTable.isDataTable('#OpsTable')) {
        //         table.destroy();
        //     }

        //     fetchAvailablePeriods();

        //     initializeDataTable();


        //     $('#tableContainer').show();
        //     table.ajax.reload();
        // });
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();

            console.log('sumbit');
            if ($.fn.DataTable.isDataTable('#OpsTable')) {
                table.destroy();
            }

            initializeDataTable();
            $('#tableContainer').show();
        });
        $('#reset').on('click', function() {

            $('#airport').multiselect('reset');
            $('#airline_id').multiselect('reset');
            $('#type').val('departure_airport_id');
            $('#itern').multiselect('reset');
            $('#flightnumber').multiselect('reset');
            $('#periodSelect').val('');
            $('#monthSelect').multiselect('reset');
            $('#yearSelect').multiselect('reset');
            $('#fromDate').val('');
            $('#toDate').val('');
            $('#search').val('');
            $('#periodSelect').val('').trigger('change');
            $('#yearlyButtonContainer,#monthlyButtonContainer, #quarterlyButtonContainer, #weeklyButtonContainer, #dailyButtonContainer')
                .addClass('d-none');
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

            $('#tableContainer').hide();
            if ($.fn.DataTable.isDataTable('#OpsTable')) {
                table.destroy();
            }
            // location.reload();
        });
        // Handle month button click
        $(document).on('click', '.month-button', function() {
            selectedMonth = $(this).data(
                'month');
            singleyear = $(this).data('year');

            $('.month-button').removeClass('active');
            $(this).addClass('active'); // Add active class to the clicked button

            console.log('Selected Month:', selectedMonth); // Debugging output

            table.ajax.reload(); // Automatically reload the table
        });

        $(document).on('click', '.year-button', function() {
            selectedYear = $(this).data('year'); // Set selectedYear
            $('.year-button').removeClass('active'); // Highlight the selected button
            $(this).addClass('active');
            console.log('Selected Year:', selectedYear); // Debugging output
            table.ajax.reload(); // Automatically reload the table

        });

        $(document).on('click', '.quarter-button', function() {
            selectedQuarter = $(this).data('quarter');
            singleyear = $(this).data('year');

            $('.quarter-button').removeClass('active');
            $(this).addClass('active');

            console.log('Selected Quarter:', selectedQuarter);

            table.ajax.reload();
        });

        // Handle week button click
        $(document).on('click', '.week-button', function() {
            selectedWeek = $(this).data('week');
            singleyear = $(this).data('year');

            $('.week-button').removeClass('active');
            $(this).addClass('active');
            console.log('Selected Week:', selectedWeek, singleyear);

            // console.log('Selected Week:', selectedWeek);

            table.ajax.reload();
        });


        $(document).on('click', '.day-button', function() {
            selectedDay = $(this).data('day');
            $('.day-button').removeClass('active');
            $(this).addClass('active');
            console.log('Selected Day:', selectedDay);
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
                    $('#periodSelect').val('');

                } else if ($(this).attr('id') === 'datepickerRadio') {
                    $('#selectContainer1').show();
                    $('#selectContainer4').show();
                    $('.datepicker').prop('disabled', false);
                    $('#monthSelect').multiselect('reset');
                    $('#yearSelect').multiselect('reset');
                    $('#periodSelect').val('');

                    // $('#yearSelect').multiSelect('select_all');

                }
            });

            $('#selectContainer5').show();
            $('.type').prop('disabled', true);

            $('input[name="deptsac"]').on('change', function() {
                // Hide all content
                $('#selectContainer6').show();
                $('#selectContainer5').hide();
                $('.type').prop('disabled', true);
                $('.type').val('departure_airport_id')

                // Show the content corresponding to the checked radio button
                if ($(this).attr('id') === 'radio3') {
                    $('#selectContainer5').show();
                    $('#selectContainer6').hide();
                    $('.type').prop('disabled', false);
                } else if ($(this).attr('id') === '') {
                    // $('#selectContainer5').hide();


                    // $('.datepicker').prop('disabled', false);

                } else if ($(this).attr('id') === 'radio3') {
                    $('#content3').show();
                } else {
                    $('.type').val('all')
                    $('#content1').show();
                }
            });

        });
    });
</script>
