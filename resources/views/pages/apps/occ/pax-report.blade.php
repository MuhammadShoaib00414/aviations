<x-default-layout>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    @section('title')
        Pax Report
    @endsection
    <style>
        a:hover {
            color: rgb(255, 0, 0) !important;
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

        .table>thead {
            height: 25px !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep">Pax Report</a></li>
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
                                style="margin-right: 8px;" checked>

                            <div id="selectContainer1" class="input-container content"
                                style="display: none; width: 100%">
                                <select id="yearSelect1" class="input rounded h-25px" disabled>
                                    <option>Select</option>
                                </select>
                            </div>
                            <div id="selectContainer2" class="input-container content" style="width: 100%">
                                <select name="year[]" id="yearSelect" class="input rounded h-25px multiselect"
                                    multiple>
                                    @for ($year = $currentYear; $year >= $endYear; $year--)
                                        <option value="{{ $year }}"
                                            {{ $year == $currentYear ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-2">Month</label>
                        </div>


                        <div class="d-flex">
                            <div id="selectContainer3" class="input-container content" style="width: 100%">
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
                    <div class="col mx-4 mt-4">
                        <div>
                            <label class="fs-7 my-0 ms-2">Period</label>
                        </div>
                        <div class="d-flex">
                            <select id="periodSelect" class="input rounded h-25px">
                                <option value="">Select Period</option>

                            </select>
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
                                name="filterOption" id="datepickerRadio" data-target="#fromDate,#toDate">
                            <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                                class="datepicker input rounded h-25px ms-2" disabled>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4">
                        <label class="my-0 ms-2">To </label>
                        <input id="toDate" name="toDate"
                            class="datepicker
                      input  rounded h-25px" disabled>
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

    <div class="row mt-2">
        <div class="col searchCol ps-12">
            <div class="d-flex align-items-center position-relative my-1">
                <i>
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                {{-- <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                    class="input rounded py-2 w-250px ps-4" placeholder="Search"> --}}
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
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
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="PaxTable">
            <thead class="h-25px">
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="3">No</th>
                    <th class="text-center align-middle text-nowrap px-5" rowspan="3">Departure Date</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="7">Departure</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="7">Arrival</th>
                </tr>
                <tr>
                    <th colspan="3">Capacity</th>
                    <th colspan="3">Pax</th>
                    <th rowspan="2">INF</th>
                    <th colspan="3">Capacity</th>
                    <th colspan="3">Pax</th>
                    <th rowspan="2">INF</th>
                </tr>
                <tr>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                    <th>C</th>
                    <th>Y</th>
                    <th>TOTAL</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-6">
            <div class="card p-4">
                <h2>Seat Factory Percentage</h2>
                <div id="chartContainer">
                    <canvas id="myChart"></canvas>
                    <div class="chart-pagination mt-3">
                        <button id="chartPrev" class="btn btn-sm btn-outline-primary">Previous</button>
                        <span id="chartPageInfo" class="mx-2">Loading data...</span>
                        <button id="chartNext" class="btn btn-sm btn-outline-primary">Next</button>

                    </div>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card p-4">
                <h2>PAX</h2>
                <div id="PaxChartContainer">
                    <canvas id="PaxChart"></canvas>
                    <div class="chart-pagination-controls mt-3 text-center">
                        <button id="paxPrev" class="btn btn-sm btn-outline-primary">
                            Previous
                        </button>
                        <span id="paxPageInfo" class="mx-3">Loading data...</span>
                        <button id="paxNext" class="btn btn-sm btn-outline-primary">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js'></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

        <script>
            var ctx = document.getElementById("myChart").getContext('2d');
            var SFChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Departure INF',
                        data: [],
                        backgroundColor: "#3279f5",
                        hoverBackgroundColor: "#2861c7",
                        borderWidth: 1
                    }, {
                        label: 'Arrival INF',
                        data: [],
                        backgroundColor: "#24b29a",
                        hoverBackgroundColor: "#1e997f",
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'INF Count'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Departure Date'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    var label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y;
                                    }
                                    return label;
                                },
                                afterLabel: function(context) {
                                    // You can add additional information here if needed
                                    return 'Date: ' + context.label;
                                }
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            });
            var chart = document.getElementById("PaxChart").getContext('2d');
            var PaxChart = new Chart(chart, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'PAX (Departures)',
                        data: [],
                        backgroundColor: "#3279f5",
                        hoverBackgroundColor: "#2861c7",
                        borderWidth: 1
                    }, {
                        label: 'PAX (Arrivals)',
                        data: [],
                        backgroundColor: "#24b29a",
                        hoverBackgroundColor: "#1e997f",
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Passenger Count'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Departure Date'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    var label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y.toLocaleString();
                                    }
                                    return label;
                                },
                                afterLabel: function(context) {
                                    return 'Date: ' + context.label;
                                }
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            });




            // Filter Select Work Here

            $(document).ready(function() {

                // Initialize the multiselect for Airport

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


                // Initialize the multiselect for Airline 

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
                            '<span class="airline-option-iata">' + (option.element.dataset.iata || ' ') +
                            '</span> | ' +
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
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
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
            })

            // Initialize the multiselect





            // Period Filter Here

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






            $(document).ready(function() {
                let dataTable;
                let selectedDay = null;
                let selectedWeek = null;
                let selectedMonth = null;
                let selectedQuarter = null;
                let selectedYear = null;
                let singleyear = null;



                // initialize DataTable Here

                function initializeDataTable() {
                    table = $("#PaxTable").DataTable({
                        serverSide: false,
                        ajax: {
                            url: '{{ route('occ.pax-report-data') }}',
                            type: 'GET',
                            data: function(d) {
                                d.airlines_ids = $('#airline_id').val();
                                d.airport_iata_code = $('#airport').val();
                                d.flight_number = $('#flightnumber').val();
                                d.type = $('#type').val();
                                d.fromDate = $('#fromDate').val();
                                d.toDate = $('#toDate').val();
                                d.period = $('#periodSelect').val()
                                d.year = $('#yearSelect').val();
                                d.month = $('#monthSelect').val();
                                d.itern = $('#itern').val();



                                console.log('Data being sent to the server:', d);
                            },
                            dataSrc: function(json) {
                                json.data.sort(function(a, b) {
                                    return new Date(a.departure_date) - new Date(b.departure_date);
                                });
                                updateSFChart(json.data);
                                updatePaxChart(json.data);
                                return json.data;
                            },
                            error: function(xhr, error, thrown) {
                                console.log('Error:', xhr.responseText);

                            }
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
                        fixedHeader: true,
                        scrollX: true, // Enable horizontal scrolling
                        fixedColumns: {
                            leftColumns: 2, // Fix the first two columns
                        },
                        columns: [{
                                data: null,
                                name: 'id',
                                render: function(data, type, row, meta) {
                                    return meta.row + meta.settings._iDisplayStart + 1;
                                }
                            },

                            {
                                data: 'departure_date_link',
                                name: 'departure_date_link'
                            },
                            {
                                data: 'departure_capacity_c',
                                name: 'departure_capacity_c'
                            },
                            {
                                data: 'departure_capacity_y',
                                name: 'departure_capacity_y'
                            },
                            {
                                data: 'departure_capacity_total',
                                name: 'departure_capacity_total'
                            },

                            {
                                data: 'departure_pax_c',
                                name: 'departure_pax_c'
                            },
                            {
                                data: 'departure_pax_y',
                                name: 'departure_pax_y'
                            },
                            {
                                data: 'departure_pax_total',
                                name: 'departure_pax_total'
                            },
                            {
                                data: 'departure_INF',
                                name: 'departure_INF'
                            },
                            {
                                data: 'arrival_capacity_c',
                                name: 'arrival_capacity_c'
                            },
                            {
                                data: 'arrival_capacity_y',
                                name: 'arrival_capacity_y'
                            },
                            {
                                data: 'arrival_capacity_total',
                                name: 'arrival_capacity_total'
                            },
                            {
                                data: 'arrival_pax_c',
                                name: 'arrival_pax_c'
                            },
                            {
                                data: 'arrival_pax_y',
                                name: 'arrival_pax_y'
                            },
                            {
                                data: 'arrival_pax_total',
                                name: 'arrival_pax_total'
                            },
                            {
                                data: 'arrival_INF',
                                name: 'arrival_INF'
                            },
                        ],
                        order: [
                            [0, 'asc']
                        ],

                    })
                }

                initializeDataTable();
                $('#tableContainer').show();

                var table = $('#PaxTable').DataTable();

                $('#search').on('keyup', function() {
                    table.search(this.value).draw();
                });



                // Global variables - Yeh sab upar rakhna
                var currentChartPage = 0;
                var chartPageSize = 7;
                var allChartData = [];
                var allChartDateGroups = {}; // Yeh naya variable add karna

                function updateSFChart(tableData) {
                    // Step 1: Pure data ko group karo
                    allChartDateGroups = {};
                    allChartData = tableData;

                    allChartData.forEach(function(row) {
                        if (!allChartDateGroups[row.departure_date]) {
                            allChartDateGroups[row.departure_date] = {
                                departure_INF: 0,
                                arrival_INF: 0
                            };
                        }
                        allChartDateGroups[row.departure_date].departure_INF += parseFloat(row.departure_INF) ||
                            0;
                        allChartDateGroups[row.departure_date].arrival_INF += parseFloat(row.arrival_INF) || 0;
                    });

                    // Step 2: Sort dates
                    var sortedDates = Object.keys(allChartDateGroups).sort(function(a, b) {
                        return new Date(a) - new Date(b);
                    });

                    // Step 3: Apply pagination
                    var visibleDates = sortedDates;
                    if (chartPageSize > 0) {
                        var start = currentChartPage * chartPageSize;
                        visibleDates = sortedDates.slice(start, start + chartPageSize);
                    }

                    // Step 4: Update chart
                    var labels = [],
                        departureData = [],
                        arrivalData = [];

                    visibleDates.forEach(function(date) {
                        labels.push(date);
                        departureData.push(allChartDateGroups[date].departure_INF);
                        arrivalData.push(allChartDateGroups[date].arrival_INF);
                    });

                    SFChart.data.labels = labels;
                    SFChart.data.datasets[0].data = departureData;
                    SFChart.data.datasets[1].data = arrivalData;
                    SFChart.update();

                    // Step 5: Update pagination info
                    updateChartPaginationInfo(sortedDates.length);
                }

                function updateChartPaginationInfo(totalDates) {
                    var totalPages = chartPageSize > 0 ? Math.ceil(totalDates / chartPageSize) : 1;
                    $('#chartPageInfo').text(chartPageSize > 0 ?
                        `Showing ${currentChartPage * chartPageSize + 1}-${Math.min((currentChartPage + 1) * chartPageSize, totalDates)} of ${totalDates} days` :
                        `Showing all ${totalDates} days`);

                    $('#chartPrev').prop('disabled', currentChartPage <= 0);
                    $('#chartNext').prop('disabled', currentChartPage >= totalPages - 1);
                }

                // Event handlers - Ye bhi update karna
                $('#chartPrev').click(function() {
                    if (currentChartPage > 0) {
                        currentChartPage--;
                        updateSFChart(allChartData);
                    }
                });

                $('#chartNext').click(function() {
                    var totalDates = Object.keys(allChartDateGroups).length;
                    var totalPages = chartPageSize > 0 ? Math.ceil(totalDates / chartPageSize) : 1;

                    if (currentChartPage < totalPages - 1) {
                        currentChartPage++;
                        updateSFChart(allChartData);
                    }
                });

                $('.chart-page-size').click(function() {
                    chartPageSize = parseInt($(this).data('size'));
                    currentChartPage = 0;
                    updateSFChart(allChartData);
                    $('.chart-page-size').removeClass('active');
                    $(this).addClass('active');
                });

                // Initialize with 7-day view active

                var currentPaxPage = 0;
                var paxPageSize = 7;
                var allPaxData = [];
                var allDateGroups = {};

                // Update function with pagination
                function updatePaxChart(tableData) {
                    // Store all data

                    // Group data by date to sum PAX values
                    allDateGroups = {};
                    allPaxData = tableData;

                    allPaxData.forEach(function(row) {
                        if (!allDateGroups[row.departure_date]) {
                            allDateGroups[row.departure_date] = {
                                departure_pax: 0,
                                arrival_pax: 0
                            };
                        }
                        allDateGroups[row.departure_date].departure_pax += parseFloat(row
                                .departure_pax_total) ||
                            0;
                        allDateGroups[row.departure_date].arrival_pax += parseFloat(row.arrival_pax_total) || 0;
                    });

                    // Sort dates chronologically
                    var sortedDates = Object.keys(allDateGroups).sort(function(a, b) {
                        return new Date(a) - new Date(b);
                    });

                    // Apply pagination
                    var visibleDates = sortedDates;
                    if (paxPageSize > 0) {
                        var start = currentPaxPage * paxPageSize;
                        visibleDates = sortedDates.slice(start, start + paxPageSize);
                    }

                    var labels = [];
                    var departureData = [];
                    var arrivalData = [];

                    visibleDates.forEach(function(date) {
                        labels.push(date);
                        departureData.push(allDateGroups[date].departure_pax);
                        arrivalData.push(allDateGroups[date].arrival_pax);
                    });

                    // Update chart
                    PaxChart.data.labels = labels;
                    PaxChart.data.datasets[0].data = departureData;
                    PaxChart.data.datasets[1].data = arrivalData;
                    PaxChart.update();

                    // Update pagination info
                    updatePaxPaginationInfo(sortedDates.length);
                }

                function updatePaxPaginationInfo(totalDates) {
                    var totalPages = paxPageSize > 0 ? Math.ceil(totalDates / paxPageSize) : 1;
                    $('#paxPageInfo').text(paxPageSize > 0 ?
                        `Showing ${currentPaxPage * paxPageSize + 1}-${Math.min((currentPaxPage + 1) * paxPageSize, totalDates)} of ${totalDates} days` :
                        `Showing all ${totalDates} days`);

                    $('#paxPrev').prop('disabled', currentPaxPage <= 0);
                    $('#paxNext').prop('disabled', currentPaxPage >= totalPages - 1);
                }

                $('#paxPrev').click(function() {
                    if (currentPaxPage > 0) {
                        currentPaxPage--;
                        updatePaxChart(allPaxData);
                    }
                });

                $('#paxNext').click(function() {
                    var totalDates = Object.keys(allDateGroups).length;
                    var totalPages = paxPageSize > 0 ? Math.ceil(totalDates / paxPageSize) : 1;
                    if (currentPaxPage < totalPages - 1) {
                        currentPaxPage++;
                        updatePaxChart(allPaxData);
                    }
                });

                $('.pax-page-size').click(function() {
                    paxPageSize = parseInt($(this).data('size'));
                    currentPaxPage = 0;
                    updatePaxChart(allPaxData);
                    $('.pax-page-size').removeClass('active');
                    $(this).addClass('active');
                })

                // Filter form submit
                $('#filterForm').on('submit', function(e) {
                    e.preventDefault();

                    console.log('Submit pressed');

                    if ($.fn.DataTable.isDataTable('#PaxTable')) {
                        $('#PaxTable').DataTable().destroy();
                        $('#PaxTable tbody').empty();
                    }

                    // Reinitialize with new filters
                    initializeDataTable();

                    // Show the container
                    $('#tableContainer').show();
                });

                // Reset button
                $('#reset').on('click', function() {
                    $('#airport').val('').trigger('change');
                    $('#airline_id').val('').trigger('change');
                    $('#type').val('departure_airport_id');
                    $('#itern').multiselect('reset');
                    $('#flightnumber').multiselect('reset');
                    $('#fromDate').val('');
                    $('#toDate').val('');
                    $('input[type="radio"]').prop('checked', false);
                    $('#periodSelect').val('')
                    $('#yearSelect').multiselect('reset');
                    $('#monthSelect').multiselect('reset');


                    $('#tableContainer').hide();

                    if ($.fn.DataTable.isDataTable('#PaxTable')) {
                        let table = $('#PaxTable').DataTable();
                        table.destroy();
                    }



                    currentPaxPage = 0;
                    paxPageSize = 7;
                    currentChartPage = 0;
                    chartPageSize = 7;

                    $('.pax-page-size').removeClass('active');
                    $('#paxPageInfo').text('');
                    $('#paxPrev').prop('disabled', true);
                    $('#paxNext').prop('disabled', true);
                    $('#chartPageInfo').text('');
                    $('#chartPrev').prop('disabled', true);
                    $('#chartNext').prop('disabled', true);



                    PaxChart.data.labels = [];
                    PaxChart.data.datasets[0].data = [];
                    PaxChart.data.datasets[1].data = [];
                    PaxChart.update();

                    SFChart.data.labels = [];
                    SFChart.data.datasets[0].data = [];
                    SFChart.data.datasets[1].data = [];
                    SFChart.update();
                    $('#PaxTable tbody').empty();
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
                    //$('#selectContainer1').show();
                    // $('#selectContainer4').show();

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
            })
        </script>
    @endpush


</x-default-layout>
