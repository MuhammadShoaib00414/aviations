<x-default-layout>
    @section('title')
        Pax Report Detail
    @endsection
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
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
                <li><a href="#" aria-current="page">Pax Report</a></li>
                <li><a href="#">Details</a></li>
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
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        @can('Arrivals View')
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#Arrival" aria-selected="true" role="tab" tabindex="-1">
                    Arrivals</button>
            </li>
        @endcan

        @can('Departures View')
            <li class="nav-item-inner px-0" role="presentation">
                <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#Departure" id="DepartureTabButton" aria-selected="false" role="tab"
                    tabindex="-1">
                    Departures</button>
            </li>
        @endcan

    </ul>
    <div class="tab-content">
        <input type="hidden" name="date" id="date" value="{{ $date }}">
        <input type="hidden" name="aircraft_id" id="aircraft_id" value="{{ $aircraftId }}">
        @can('Arrivals View')
            <div class="tab-pane show  active" id="Arrival" role="Arrival">
                <div class="row mt-2">
                    <div class="col searchCol ps-12">
                        {{-- <div class="d-flex align-items-center position-relative my-1">
                                <i  >
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                     class="input rounded py-2 w-250px ps-4" placeholder="Search">
                            </div> --}}
                    </div>
                    <div class="col mt-1 ">
                        <div class="d-flex justify-content-end exportBtns pe-9">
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
                                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                        Excel</a>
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
                <div class="data-table table-responsive  " id="ArrivaltableContainer">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="ArrivalPaxTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-1 w-1" rowspan="2">No</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2"> Flight Number
                                </th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">Sector</th>
                                <th class="text-center align-middle text-nowrap px-2" rowspan="2">Departures</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">A/C</th>
                                <th class="text-center align-middle text-nowrap px-3"colspan="3">Capacity</th>
                                <th class="text-center align-middle text-nowrap px-3"colspan="3">Pax</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">SF</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-3">C</th>
                                <th class="text-center align-middle text-nowrap px-3">Y</th>
                                <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                <th class="text-center align-middle text-nowrap px-3">C</th>
                                <th class="text-center align-middle text-nowrap px-3">Y</th>
                                <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr> --}}

                        </tbody>
                    </table>
                </div>
                <div class="card py-3">
                    <h4>PAX ACT</h4>
                    <div class="BlueBg px-2 py-1 text-light">Seat Factors (Arrival), %</div>
                    <div id="kt_charts_widget_18_chart" class="h-325px w-100 min-h-auto"></div>
                </div>
            </div>
        @endcan

        @can('Departures View')
            <div class="tab-pane" id="Departure">
                <div class="row mt-2">
                    <div class="col searchCol ps-12">
                        {{-- <div class="d-flex align-items-center position-relative my-1">
                                <i  >
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                     class="input rounded py-2 w-250px ps-4" placeholder="Search">
                            </div> --}}
                    </div>
                    <div class="col mt-1 ">
                        <div class="d-flex justify-content-end exportBtns pe-9">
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
                                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                        clipboard</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                        Excel</a>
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
                <div class="data-table table-responsive  " id="DeparturetableContainer">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="DeparturePaxTable">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-1 w-1" rowspan="2">No</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2"> Flight Number
                                </th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">Sector</th>
                                <th class="text-center align-middle text-nowrap px-2" rowspan="2">Departures</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">A/C</th>
                                <th class="text-center align-middle text-nowrap px-3"colspan="3">Capacity</th>
                                <th class="text-center align-middle text-nowrap px-3"colspan="3">Pax</th>
                                <th class="text-center align-middle text-nowrap px-3" rowspan="2">SF</th>
                            </tr>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-3">C</th>
                                <th class="text-center align-middle text-nowrap px-3">Y</th>
                                <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                                <th class="text-center align-middle text-nowrap px-3">C</th>
                                <th class="text-center align-middle text-nowrap px-3">Y</th>
                                <th class="text-center align-middle text-nowrap  px-2">TOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- <tr>
                                    <td>
                                        1
                                    </td>
                                    <td>
                                        SK-1655
                                    </td>
                                    <td class="text-start">
                                        -STR
                                    </td>
                                    <td>
                                        04:00
                                    </td>
                                    <td class="text-start">
                                        EI-FPI
                                    </td>
                                    <td>
                                        14
                                    </td>
                                    <td>
                                        76
                                    </td>
                                    <td>
                                        90
                                    </td>
                                    <td class="bg-success">
                                        06
                                    </td>
                                    <td class="bg-success">
                                        60
                                    </td>
                                    <td class="bg-success">
                                        66
                                    </td>
                                    <td>
                                        73%
                                    </td>
                                </tr> --}}
                        </tbody>
                    </table>
                </div>
                <div class="card py-3">
                    <h4>PAX ACT</h4>
                    <div class="BlueBg px-2 py-1 text-light">Seat Factors (Departure), %</div>
                    <div id="kt_charts_widget_18_chart_1" class="h-325px w-100 min-h-auto"></div>
                </div>
            </div>
        @endcan

    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/d3/7.8.5/d3.min.js"></script>
    <script src="https://d3js.org/d3.v5.min.js"></script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.2.2/Chart.min.js'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <script>
        // Initialize the multiselect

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

            // Initialize DataTable Here
            // function initializeDataTable() {
            //     Arrivaltable = $("#ArrivalPaxTable").DataTable({
            //         serverSide: false,
            //         ajax: {
            //             url: '{{ route('occ.pax-report-detail-date') }}',
            //             type: 'GET',
            //             data: function(d) {
            //                 d.date = $('#date').val();
            //                 d.aircraft_id = $('#aircraft_id').val();
            //                 d.Requesttype = "arrival"
            //                 d.airlines_ids = $('#airline_id').val();
            //                 d.airport_iata_code = $('#airport').val();
            //                 d.flight_number = $('#flightnumber').val();
            //                 d.type = $('#type').val();
            //                 d.fromDate = $('#fromDate').val();
            //                 d.toDate = $('#toDate').val();
            //                 d.year = $('#yearSelect').val();
            //                 d.month = $('#monthSelect').val();
            //                 d.itern = $('#itern').val();

            //                 console.log('Data being sent to the server:', d);
            //             },
            //             error: function(xhr, error, thrown) {
            //                 console.log('Error:', xhr.responseText);

            //             }
            //         },
            //         processing: true,
            //         searching: true,
            //         paging: true,
            //         pageLength: 500,
            //         lengthMenu: [
            //             [10, 25, 50, 100, 500, -1],
            //             [10, 25, 50, 100, 500, "All"]
            //         ],
            //         dom: 'lfrtip',
            //         fixedHeader: true,
            //         scrollX: true, // Enable horizontal scrolling
            //         fixedColumns: {
            //             leftColumns: 2, // Fix the first two columns
            //         },
            //         columns: [{
            //                 data: null,
            //                 name: 'id',
            //                 render: function(data, type, row, meta) {
            //                     return meta.row + meta.settings._iDisplayStart + 1;
            //                 }
            //             },

            //             {
            //                 data: 'flight_number',
            //                 name: 'flight_number'
            //             },
            //             {
            //                 data: 'sector',
            //                 name: 'sector'
            //             },
            //             {
            //                 data: 'flight_time',
            //                 name: 'flight_time'
            //             },
            //             {
            //                 data: 'A/C',
            //                 name: 'A/C'
            //             },

            //             {
            //                 data: 'capacity_c',
            //                 name: 'capacity_c'
            //             },
            //             {
            //                 data: 'capacity_y',
            //                 name: 'capacity_y'
            //             },
            //             {
            //                 data: 'capacity_total',
            //                 name: 'capacity_total'
            //             },
            //             {
            //                 data: 'pax_c',
            //                 name: 'pax_c'
            //             },
            //             {
            //                 data: 'pax_y',
            //                 name: 'pax_y'
            //             },
            //             {
            //                 data: 'pax_total',
            //                 name: 'pax_total'
            //             },
            //             {
            //                 data: 'SF',
            //                 name: 'SF'
            //             },

            //         ],
            //         order: [
            //             [0, 'asc']
            //         ],
            //     })

            // }

            // let isDataLoaded = false;
            // $("#DepartureTabButton").on("click", function() {


            //     if (isDataLoaded) {
            //         console.log("Data already loaded. No new request will be made.");
            //         return; 
            //     }


            //     if ($.fn.dataTable.isDataTable('#DeparturePaxTable')) {
            //         $('#DeparturePaxTable').DataTable().clear().destroy();
            //     }


            //     Departuretable = $("#DeparturePaxTable").DataTable({
            //         serverSide: false,
            //         ajax: {
            //             url: '{{ route('occ.pax-report-detail-date') }}',
            //             type: 'GET',
            //             data: function(d) {
            //                 d.date = $('#date').val();
            //                 d.aircraft_id = $('#aircraft_id').val();
            //                 d.Requesttype = "departure";
            //                 d.airlines_ids = $('#airline_id').val();
            //                 d.airport_iata_code = $('#airport').val();
            //                 d.flight_number = $('#flightnumber').val();
            //                 d.type = $('#type').val();
            //                 d.fromDate = $('#fromDate').val();
            //                 d.toDate = $('#toDate').val();
            //                 d.year = $('#yearSelect').val();
            //                 d.month = $('#monthSelect').val();
            //                 d.itern = $('#itern').val();

            //                 console.log('Data being sent to the server:', d);
            //             },
            //             error: function(xhr, error, thrown) {
            //                 console.log('Error:', xhr.responseText);
            //             }
            //         },
            //         processing: true,
            //         searching: true,
            //         paging: true,
            //         pageLength: 500,
            //         lengthMenu: [
            //             [10, 25, 50, 100, 500, -1],
            //             [10, 25, 50, 100, 500, "All"]
            //         ],
            //         dom: 'lfrtip',
            //         fixedHeader: true,
            //         scrollX: true, // Enable horizontal scrolling
            //         fixedColumns: {
            //             leftColumns: 2, // Fix the first two columns
            //         },
            //         columns: [{
            //                 data: null,
            //                 name: 'id',
            //                 render: function(data, type, row, meta) {
            //                     return meta.row + meta.settings._iDisplayStart + 1;
            //                 }
            //             },
            //             {
            //                 data: 'flight_number',
            //                 name: 'flight_number'
            //             },
            //             {
            //                 data: 'sector',
            //                 name: 'sector'
            //             },
            //             {
            //                 data: 'flight_time',
            //                 name: 'flight_time'
            //             },
            //             {
            //                 data: 'A/C',
            //                 name: 'A/C'
            //             },
            //             {
            //                 data: 'capacity_c',
            //                 name: 'capacity_c'
            //             },
            //             {
            //                 data: 'capacity_y',
            //                 name: 'capacity_y'
            //             },
            //             {
            //                 data: 'capacity_total',
            //                 name: 'capacity_total'
            //             },
            //             {
            //                 data: 'pax_c',
            //                 name: 'pax_c'
            //             },
            //             {
            //                 data: 'pax_y',
            //                 name: 'pax_y'
            //             },
            //             {
            //                 data: 'pax_total',
            //                 name: 'pax_total'
            //             },
            //             {
            //                 data: 'SF',
            //                 name: 'SF'
            //             },
            //         ],
            //         order: [
            //             [0, 'asc']
            //         ],
            //     })

            //     isDataLoaded = true;
            // });


            // initializeDataTable()
            // $('#ArrivaltableContainer').show();
            // $('#DeparturetableContainer').show();


            // var Arrivaltable = $('#ArrivalPaxTable').DataTable();
            // var Departuretable = $('#DeparturePaxTable').DataTable();

            // $('#search').on('keyup', function() {
            //     Arrivaltable.search(this.value).draw();
            //     Departuretable.search(this.value).draw();
            // });


            // // Filter form submit
            // $('#filterForm').on('submit', function(e) {
            //     e.preventDefault();
            //     console.log('Filter submitted');

            //     // Destroy and clear Arrival Table
            //     if ($.fn.DataTable.isDataTable('#ArrivalPaxTable')) {
            //         $('#ArrivalPaxTable').DataTable().destroy();
            //         $('#ArrivalPaxTable tbody').empty();
            //     }

            //     // Destroy and clear Departure Table
            //     if ($.fn.DataTable.isDataTable('#DeparturePaxTable')) {
            //         $('#DeparturePaxTable').DataTable().destroy();
            //         $('#DeparturePaxTable tbody').empty();
            //     }

            //     // Reinitialize both tables
            //     initializeDataTable();


            //     $('#ArrivaltableContainer').show();
            //     $('#DeparturetableContainer').show();
            // });




            // // Reset button
            // $('#reset').on('click', function() {
            //     // Reset filters
            //     isDataLoaded = false;
            //     $('#airport').val('').trigger('change');
            //     $('#airline_id').val('').trigger('change');
            //     $('#type').val('departure_airport_id');
            //     $('#fromDate').val('');
            //     // $('#toDate').val('');
            //     // $('#itern').multiselect('reset');
            //     // $('#flightnumber').multiselect('reset');
            //     $('#ArrivaltableContainer').show();
            //     $('#DeparturetableContainer').show();

            //     // Destroy and clear Arrival table
            //     if ($.fn.DataTable.isDataTable('#ArrivalPaxTable')) {
            //         let arrivalTable = $('#ArrivalPaxTable').DataTable();
            //         arrivalTable.destroy();
            //         $('#ArrivalPaxTable tbody').empty(); // Clear tbody only
            //     }

            //     // Destroy and clear Departure table
            //     if ($.fn.DataTable.isDataTable('#DeparturePaxTable')) {
            //         let departureTable = $('#DeparturePaxTable').DataTable();
            //         departureTable.destroy();
            //         $('#DeparturePaxTable tbody').empty(); // Clear tbody only
            //     }
            // });




            // Initialize Arrival DataTable
            function initializeArrivalDataTable() {
                Arrivaltable = $("#ArrivalPaxTable").DataTable({
                    serverSide: false,
                    ajax: {
                        url: '{{ route('occ.pax-report-detail-date') }}',
                        type: 'GET',
                        data: function(d) {
                            d.date = $('#date').val();
                            d.aircraft_id = $('#aircraft_id').val();
                            d.Requesttype = "arrival";
                            d.airlines_ids = $('#airline_id').val();
                            d.airport_iata_code = $('#airport').val();
                            d.flight_number = $('#flightnumber').val();
                            d.type = $('#type').val();
                            d.fromDate = $('#fromDate').val();
                            d.toDate = $('#toDate').val();
                            d.year = $('#yearSelect').val();
                            d.month = $('#monthSelect').val();
                            d.itern = $('#itern').val();

                            console.log('Data being sent to the server:', d);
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
                            render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart +
                                1
                        },
                        {
                            data: 'flight_number',
                            name: 'flight_number'
                        },
                        {
                            data: 'sector',
                            name: 'sector'
                        },
                        {
                            data: 'flight_time',
                            name: 'flight_time'
                        },
                        {
                            data: 'A/C',
                            name: 'A/C'
                        },
                        {
                            data: 'capacity_c',
                            name: 'capacity_c'
                        },
                        {
                            data: 'capacity_y',
                            name: 'capacity_y'
                        },
                        {
                            data: 'capacity_total',
                            name: 'capacity_total'
                        },
                        {
                            data: 'pax_c',
                            name: 'pax_c'
                        },
                        {
                            data: 'pax_y',
                            name: 'pax_y'
                        },
                        {
                            data: 'pax_total',
                            name: 'pax_total'
                        },
                        {
                            data: 'SF',
                            name: 'SF'
                        },
                    ],
                    order: [
                        [0, 'asc']
                    ],
                });
            }

            // Initialize Departure DataTable
            function initializeDepartureDataTable() {
                Departuretable = $("#DeparturePaxTable").DataTable({
                    serverSide: false,
                    ajax: {
                        url: '{{ route('occ.pax-report-detail-date') }}',
                        type: 'GET',
                        data: function(d) {
                            d.date = $('#date').val();
                            d.aircraft_id = $('#aircraft_id').val();
                            d.Requesttype = "departure";
                            d.airlines_ids = $('#airline_id').val();
                            d.airport_iata_code = $('#airport').val();
                            d.flight_number = $('#flightnumber').val();
                            d.type = $('#type').val();
                            d.fromDate = $('#fromDate').val();
                            d.toDate = $('#toDate').val();
                            d.year = $('#yearSelect').val();
                            d.month = $('#monthSelect').val();
                            d.itern = $('#itern').val();

                            console.log('Data being sent to the server:', d);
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
                            render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart +
                                1
                        },
                        {
                            data: 'flight_number',
                            name: 'flight_number'
                        },
                        {
                            data: 'sector',
                            name: 'sector'
                        },
                        {
                            data: 'flight_time',
                            name: 'flight_time'
                        },
                        {
                            data: 'A/C',
                            name: 'A/C'
                        },
                        {
                            data: 'capacity_c',
                            name: 'capacity_c'
                        },
                        {
                            data: 'capacity_y',
                            name: 'capacity_y'
                        },
                        {
                            data: 'capacity_total',
                            name: 'capacity_total'
                        },
                        {
                            data: 'pax_c',
                            name: 'pax_c'
                        },
                        {
                            data: 'pax_y',
                            name: 'pax_y'
                        },
                        {
                            data: 'pax_total',
                            name: 'pax_total'
                        },
                        {
                            data: 'SF',
                            name: 'SF'
                        },
                    ],
                    order: [
                        [0, 'asc']
                    ],
                });
            }

            initializeArrivalDataTable()



            // 🔄 Tab Change Handler
            $(document).on('shown.bs.tab', 'button[data-bs-toggle="tab"]', function(e) {
                let target = $(e.target).attr('href');
                let tabButton = $(e.target);

                // Form Data
                let currentFormData = {
                    date: $('#date').val(),
                    aircraft_id: $('#aircraft_id').val(),
                    airlines_ids: $('#airline_id').val(),
                    airport_iata_code: $('#airport').val(),
                    flight_number: $('#flightnumber').val(),
                    type: $('#type').val(),
                    fromDate: $('#fromDate').val(),
                    toDate: $('#toDate').val(),
                    year: $('#yearSelect').val(),
                    month: $('#monthSelect').val(),
                    itern: $('#itern').val()
                };

                let previousFormData = tabButton.data('form-data');

                if (!previousFormData || JSON.stringify(previousFormData) !== JSON.stringify(
                        currentFormData)) {
                    if (target === '#Arrival') {
                        if ($.fn.dataTable.isDataTable('#ArrivalPaxTable')) {
                            $('#ArrivalPaxTable').DataTable().destroy();
                            $('#ArrivalPaxTable tbody').empty();
                        }
                        initializeArrivalDataTable();
                    }
                    if (target === '#Departure') {
                        if ($.fn.dataTable.isDataTable('#DeparturePaxTable')) {
                            $('#DeparturePaxTable').DataTable().destroy();
                            $('#DeparturePaxTable tbody').empty();
                        }
                        initializeDepartureDataTable();
                    }
                    tabButton.data('form-data', currentFormData);
                } else {
                    console.log("Tab already loaded and form data unchanged:", target);
                }
            });

            // 📤 Form Submit Handler
            $('#filterForm').on('submit', function(e) {
                e.preventDefault();
                $('button[data-bs-toggle="tab"]').removeData('form-data');

                let activeTabId = $('.nav-link.active').attr('href');

                if (activeTabId === '#Arrival') {
                    if ($.fn.dataTable.isDataTable('#ArrivalPaxTable')) {
                        $('#ArrivalPaxTable').DataTable().destroy();
                        $('#ArrivalPaxTable tbody').empty();
                    }
                    initializeArrivalDataTable();
                }

                if (activeTabId === '#Departure') {
                    if ($.fn.dataTable.isDataTable('#DeparturePaxTable')) {
                        $('#DeparturePaxTable').DataTable().destroy();
                        $('#DeparturePaxTable tbody').empty();
                    }
                    initializeDepartureDataTable();
                }
            });

            // Reset button
            $('#reset').on('click', function() {
                // Reset filters

                $('#airport').val('').trigger('change');
                $('#airline_id').val('').trigger('change');
                $('#type').val('departure_airport_id');
                $('#fromDate').val('');
                $('input[type="radio"]').prop('checked', false);
                $('button[data-bs-toggle="tab"]').removeData('form-data');
                // Reset filter options
                // $('#toDate').val('');
                // $('#itern').multiselect('reset');
                // $('#flightnumber').multiselect('reset');

                // Destroy and clear both tables
                if ($.fn.DataTable.isDataTable('#ArrivalPaxTable')) {
                    let arrivalTable = $('#ArrivalPaxTable').DataTable();
                    arrivalTable.destroy();
                    $('#ArrivalPaxTable tbody').empty(); // Clear tbody only
                }
                if ($.fn.DataTable.isDataTable('#DeparturePaxTable')) {
                    let departureTable = $('#DeparturePaxTable').DataTable();
                    departureTable.destroy();
                    $('#DeparturePaxTable tbody').empty(); // Clear tbody only
                }

            });

            // let isDataLoaded = {
            //     arrival: false,
            //     departure: false
            // };

            // let currentTab = 'arrival'; // Track the current tab (initially 'arrival')



            // initializeArrivalDataTable()
            // isDataLoaded.arrival = true;


            // $("#DepartureTabButton").on("click", function() {
            //     if (currentTab === 'departure') {
            //         console.log("Departure")
            //         console.log("Already on Departure tab. No new request.");
            //         return; // If already on the departure tab, do nothing
            //     }

            //     currentTab = 'departure'; // Switch to departure tab

            //     // Destroy and reinitialize Departure DataTable
            //     if ($.fn.dataTable.isDataTable('#DeparturePaxTable')) {
            //         $('#DeparturePaxTable').DataTable().clear().destroy();
            //     }

            //     if (!isDataLoaded.departure) {
            //         initializeDepartureDataTable();
            //     }
            // });

            // $("#ArrivalTabButton").on("click", function() {
            //     if (currentTab === 'arrival') {
            //         console.log("Arrival")
            //         console.log("Already on Arrival tab. No new request.");
            //         return; // If already on the arrival tab, do nothing
            //     }

            //     currentTab = 'arrival'; // Switch to arrival tab

            //     // Destroy and reinitialize Arrival DataTable
            //     if ($.fn.dataTable.isDataTable('#ArrivalPaxTable')) {
            //         $('#ArrivalPaxTable').DataTable().clear().destroy();
            //     }

            //     if (!isDataLoaded.arrival) {
            //         initializeArrivalDataTable();
            //     } // Mark arrival as loaded
            // });

            // // Filter form submit for the active tab
            // $('#filterForm').on('submit', function(e) {
            //     e.preventDefault();
            //     console.log('Filter submitted');

            //     if ($.fn.DataTable.isDataTable('#ArrivalPaxTable')) {
            //         $('#ArrivalPaxTable').DataTable().destroy();
            //         $('#ArrivalPaxTable tbody').empty();
            //         isDataLoaded.arrival = false;
            //     }

            //     if ($.fn.DataTable.isDataTable('#DeparturePaxTable')) {
            //         $('#DeparturePaxTable').DataTable().destroy();
            //         $('#DeparturePaxTable tbody').empty();
            //         isDataLoaded.departure = false;
            //     }

            //     // Destroy and clear active table (Arrival or Departure)


            //         initializeArrivalDataTable();      
            //         initializeDepartureDataTable();


            //     $('#ArrivaltableContainer').show();
            //     $('#DeparturetableContainer').show();
            // });







            // radio Filter here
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


        })
    </script>
</x-default-layout>
