<style>
    .ms-options-wrap {
        display: flex;
        justify-content: center
    }
</style>

<div class="card my-2">
    <!-- <div class="card-body py-3 px-5">
        <div class="row justify-content-center">

            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">

        </div>
    </div> -->

    <div class="card-body py-3 px-5">
        <div class="row">
            <h4 class="text-muted">Filter Criteria</h4>
            <hr class="m-0">
            <div class="col mt-4">
                <label class="mb-0 ps-8">Airline</label>
                <div class="d-flex">
                    <div class="w-25px">
                    </div>
                    <div class="input-group justify-content-center">
                        <select class="multiselect" name="airline[]" multiple>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
                                    <span class=" mb-0 ml-0 w-35px"> {{ $airline->iata }} | {{ $airline->icao }} |
                                        {{ $airline->name }} </span>
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="col mt-4 ">
                <label class="mb-0 ps-2 w-65px">Airport</label>
                <select class="multiselect" name="airport[]" multiple="multiple">
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}" {{ in_array($airport->id, (array) request('airport')) ? 'selected' : '' }}>
                            {{ $airport->iata_code }} | {{ $airport->icao_code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col mt-4 ">
                <label class="mb-0 ps-2 w-60px">Type</label>
                <div class="input-group justify-content-center">
                    <select class="input rounded h-25px" name="type">
                        <option value="All" selected>All</option>
                        <option value="Departure" selected>Departure</option>
                        <option value="Arrival">Arrival</option>
                    </select>
                </div>
            </div>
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
        </div>



        <div class="row">
            <div class="col mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                        name="filterType" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
                        <option selected value="1">January</option>
                        <option selected value="2">February</option>
                        <option selected value="3">March</option>
                        <option selected value="4">April</option>
                        <option selected value="5">May</option>
                        <option selected value="6">June</option>
                        <option selected value="7">July</option>
                        <option selected value="8">August</option>
                        <option selected value="9">September</option>
                        <option selected value="10">October</option>
                        <option selected value="11">November</option>
                        <option selected value="12">December</option>

                        <!-- Other months -->
                    </select>

                </div>
            </div>

            <div class="col mt-4 from_to_show_default">
                <div>
                    <label class="mb-0 ps-2 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= date('Y'); $year++)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>


            <div class="col mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-8">Month</label>
                </div>
                <div class="d-flex">
                    <input id="monthYearRadio" class="form-check-input me-2 w-17px h-15px mt-1-3" type="radio"
                        name="filterType" checked>
                    <select id="monthSelect" name="month[]" class="multiselect input rounded h-25px" multiple>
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
                        <!-- Other months -->
                    </select>

                </div>
            </div>

            <div class="col mt-4 from_to_show_none d-none">
                <div>
                    <label class="mb-0 ps-2 w-65px">Year</label>
                </div>
                <div class="d-flex">
                    <select id="yearSelect" name="year[]" class="multiselect input rounded h-25px" multiple>
                        @for ($year = 2018; $year <= date('Y'); $year++)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col mt-4">
                <div>
                    <label class="mb-0 ps-2">Period</label>
                </div>
                <div class="d-flex">
                    <div class="input-group justify-content-center">
                        <select class="input rounded h-25px" id="tabSelector">
                            <option value="yearly">Yearly</option>
                            <option value="quarterly">Quarterly</option>
                            <option selected value="monthly">Monthly</option>
                            <option value="weekly">Weekly</option>
                            <option value="weekdays">Weekdays</option>
                            <option value="daily">Daily</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col"></div>
            <div class="col"></div>
        </div>
    </div>

    <div class="card-footer p-3">
        <div class="row">
            <div class="col-lg-2 col-sm-6">
                <div class="form-check">
                    <input class="w-15px h-15px" type="checkbox" id="flexCheckChecked">
                    <label class="mb-0 fs-5 ms-n2" for="flexCheckChecked"
                        style="transform: translateY(-8%) scale(0.8);">
                        Group by Airport
                    </label>
                </div>
            </div>
            <div class="col-lg-10 col-sm-6 mt-1 ">
                <div class="d-flex justify-content-end pe-6">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="generateButton"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0">
                        Search
                        <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col searchCol ps-14">
        <div class="d-flex align-items-center position-relative my-1">
            <i>
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <!-- <input type="text" id="search" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-4" placeholder="Search "> -->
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
                            <label class="mb-0 form-label fs-5 fw-semibold mb-3">Status:</label>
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
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_yearly">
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
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_quarterly">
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
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>

    </div>
    <div class="content-section" id="monthly" style="display: none;">
        <div class="table-responsive">
            <table class="table dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_monthly">
                <thead>
                    <tr>
                        <!-- Dynamic columns will be added here by DataTable -->
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be dynamically loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-section" id="weekly" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_weekly">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="weekdays" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_weekdays">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    <div class="content-section" id="daily" style="display: none;">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="kt_airline_reports_daily">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-section" id="groupAirport">
        <div class="table-responsive">
            <table class="table  dataTable no-footer mt-4 align-middle tableStandard"
                id="kt_airline_reports_groupAirport">
                <thead>
                    <tr>
                        <th class="text-center align-middle text-nowrap px-5">No</th>
                        <th class="text-center align-middle text-nowrap px-5">Airline</th>
                        <th class="text-center align-middle text-nowrap px-5">ICAO</th>
                        <th class="text-center align-middle text-nowrap px-5">IATA</th>
                        <th class="text-center align-middle text-nowrap px-5">Total Flights</th>
                    </tr>
                </thead>

                <tbody>

                </tbody>

                <tbody style="display: none;">
                    <tr>
                        <td rowspan="5">1</td>
                        <td rowspan="4" class="text-center">
                            <img src="{{ asset('storage/airline_img/A3.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td rowspan="4" class="text-center">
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
                        <td class="bgLightYellow text-center">MUC</td>
                        <td class="bgLightYellow text-end pe-3">2,054</td>
                        <td class="bgLightYellow text-end pe-3">116</td>
                        <td class="bgLightYellow text-end pe-3">131</td>
                        <td class="bgLightYellow text-end pe-3">175</td>
                        <td class="bgLightYellow text-end pe-3">283</td>
                    </tr>
                    <tr>
                        <td class="bgLightYellow text-center">HAM</td>
                        <td class="bgLightYellow text-end pe-3">591</td>
                        <td class="bgLightYellow text-end pe-3">60</td>
                        <td class="bgLightYellow text-end pe-3">52</td>
                        <td class="bgLightYellow text-end pe-3">61</td>
                        <td class="bgLightYellow text-end pe-3">60</td>
                    </tr>
                    <tr>
                        <td class="bgLightYellow text-center">DUS</td>
                        <td class="bgLightYellow text-end pe-3">686</td>
                        <td class="bgLightYellow text-end pe-3">51</td>
                        <td class="bgLightYellow text-end pe-3">67</td>
                        <td class="bgLightYellow text-end pe-3">71</td>
                        <td class="bgLightYellow text-end pe-3">57</td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td></td>
                        <td></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue  text-end pe-3">5,568</td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                        <td class="bgLightBlue text-end pe-3"></td>
                    </tr>
                    <tr>
                        <td rowspan="4">2</td>
                        <td rowspan="3" class=" text-center">
                            <img src="{{ asset('storage/airline_img/BA.png') }}" class="mh-35px mw-80px">
                        </td>
                        <td rowspan="3" class=" text-center">

                            BAW </td>
                        <td rowspan="3" class=" text-center">

                            BA </td>
                        <td class="bgLightYellow text-center">FRA</td>
                        <td class="bgLightYellow text-end pe-3">116</td>
                        <td class="bgLightYellow text-end pe-3">131</td>
                        <td class="bgLightYellow text-end pe-3">175</td>
                        <td class="bgLightYellow text-end pe-3">283</td>
                        <td class="bgLightYellow text-end pe-3">45</td>
                    </tr>
                    <tr>
                        <td class="bgLightYellow text-center">STR</td>
                        <td class="bgLightYellow text-end pe-3">591</td>
                        <td class="bgLightYellow text-end pe-3">60</td>
                        <td class="bgLightYellow text-end pe-3">52</td>
                        <td class="bgLightYellow text-end pe-3">61</td>
                        <td class="bgLightYellow text-end pe-3">60</td>
                    </tr>
                    <tr>
                        <td class="bgLightYellow text-center">DUS</td>
                        <td class="bgLightYellow text-end pe-3">456</td>
                        <td class="bgLightYellow text-end pe-3">51</td>
                        <td class="bgLightYellow text-end pe-3">67</td>
                        <td class="bgLightYellow text-end pe-3">71</td>
                        <td class="bgLightYellow text-end pe-3">57</td>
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
</div>
@push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>

    <link rel="stylesheet" href="{{ asset('multiselect/jquery.multiselect.css') }}">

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


        $('.multiselect').multiselect({
            search: true,
            selectAll: true,
            placeholder: 'Select options',
            selectAllText: 'Select All',
            maxHeight: 200,
            buttonWidth: '100%'
        });
        // document.getElementById('flexCheckChecked').addEventListener('change', function () {
        //     const groupAirportSection = document.getElementById('groupAirport');
        //     if (this.checked) {
        //         groupAirportSection.style.display = 'block'; // Show the section
        //     } else {
        //         groupAirportSection.style.display = 'none'; // Hide the section
        //     }
        // });

        // // Ensure the section is initially hidden
        // document.addEventListener('DOMContentLoaded', function () {
        //     document.getElementById('groupAirport').style.display = 'none';
        // });
        // return;

        $(document).ready(function () {


            function loadTableData(filters = {}) {
                const tableID = '#kt_airline_reports_monthly';
                const sectionID = '#monthly';
                // Determine if grouping by airport is enabled
                const groupByAirport = filters.group_by_airport || false;
                if ($.fn.DataTable.isDataTable(tableID)) {
                    $(tableID).DataTable().clear().destroy();
                }

                $('.content-section').hide();
                $(sectionID).show();

                const columns = [{
                    title: 'No',
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1,
                },
                {
                    title: 'Airline',
                    data: 'name'
                },
                {
                    title: 'ICAO',
                    data: 'icao'
                },
                {
                    title: 'IATA',
                    data: 'iata'
                },
                {
                    title: 'Total Flights',
                    data: 'flights_count',
                    class: 'text-nowrap text-center'
                },
                {
                    title: new Date().getFullYear().toString(),
                    data: 'flights_' + new Date().getFullYear(),
                    class: 'text-center'
                },

                ];

                const thead = $(`${tableID} thead`);
                const headerRow = $('<tr></tr>');
                columns.forEach((col) => {
                    headerRow.append(`<th class="text-center px-3">${col.title}</th>`);
                });
                thead.html(headerRow);
                if (!$.fn.DataTable.isDataTable('#kt_airline_reports_monthly')) {
                    $(tableID).DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true, // Enable horizontal scrolling
                        fixedColumns: {
                            leftColumns: 5 // Freeze the first three columns
                        },
                        language: {
                            info: "_TOTAL_ entries"
                        },
                        ajax: {
                            url: '/admin/airlines',
                            type: 'GET',
                            data: {
                                tab: 'reports',
                                ...filters,
                                group_by_airport: $('#flexCheckChecked').is(':checked')
                            },
                            dataSrc: function (json) {
                                json.data.forEach((row) => {
                                    const key = `flights_${new Date().getFullYear()}`;
                                    if (!row.hasOwnProperty(key)) {
                                        row[key] = 0;
                                    }
                                });
                                console.log('data 2', json.data);
                                return json.data;
                            },
                        },
                        columns: columns,
                        // lengthMenu: [
                        //     [10, 25, 50, 100, 500],
                        //     [10, 25, 50, 100, 500]
                        // ],

                    });
                }
                $('#report_tab').on('click', function () {

                    // $('#approvedstaff_table').hide(); // Hide the first table
                    // $('#approvedstaff_tables_edit').show(); // Show the edit table

                    // Ensure proper column alignment for the edit table
                    var table = $('#kt_airline_reports_monthly').DataTable();
                    table.columns.adjust().fixedColumns().relayout();
                });
            }
            $(document).on('click', '#report_tab', function () {
                // loadTableData();
                $('#generateButton').trigger('click');

            });


            $('#generateButton').on('click', function () {

                let data;
                var group_by_airport = $('#flexCheckChecked').is(':checked');
                var selectedAirlines = $('select[name="airline[]"]').val();
                var selectedAirports = $('select[name="airport[]"]').val();
                var dateFrom = $('input[name="date_from"]').val();
                var dateTo = $('input[name="date_to"]').val();
                var selectedMonths = $('select[name="month[]"]').val();
                var selectedYears = $('select[name="year[]"]').val();
                var period = $('#tabSelector').val();
                var type = $('select[name="type"]').val();
                let tableID, sectionID;
                if (period === 'monthly') {
                    tableID = '#kt_airline_reports_monthly';
                    sectionID = '#monthly';
                } else if (period === 'yearly') {
                    tableID = '#kt_airline_reports_yearly';
                    sectionID = '#yearly';
                } else if (period === 'quarterly') {
                    tableID = '#kt_airline_reports_quarterly';
                    sectionID = '#quarterly';
                } else if (period === 'weekly') {
                    tableID = '#kt_airline_reports_weekly';
                    sectionID = '#weekly';
                } else if (period === 'weekdays') {
                    tableID = '#kt_airline_reports_weekdays';
                    sectionID = '#weekdays';
                } else if (period === 'daily') {
                    tableID = '#kt_airline_reports_daily';
                    sectionID = '#daily';
                } else if (period === 'yearly' && group_by_airport === true) {
                    console.log('group by airport');
                    tableID = '#kt_airline_reports_groupAirport';
                    sectionID = '#groupAirport';
                }

                if (!tableID || !sectionID) {
                    console.error("Invalid period or table configuration.");
                    return;
                }

                if ($.fn.DataTable.isDataTable(tableID)) {
                    $(tableID).DataTable().clear().destroy();
                }

                $('.content-section').hide();
                $(sectionID).show();

                $(`${tableID} thead`).empty();

                var columns = [{
                    title: 'No',
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1,
                    class: 'text-center'
                }];



                if (group_by_airport === true) {
                    columns.push({
                        title: 'Airline',
                        data: 'name'
                    });

                    columns.push({
                        title: 'IATA',
                        data: 'iata'
                    });
                    columns.push({
                        title: 'ICAO',
                        data: 'icao'
                    });
                    columns.push({
                        title: 'Airports',
                        data: 'airports'
                    });
                } else {

                    columns.push({
                        title: 'Airline',
                        data: 'name'
                    });

                    columns.push({
                        title: 'IATA',
                        data: 'iata'
                    });
                    columns.push({
                        title: 'ICAO',
                        data: 'icao'
                    });
                }


                columns.push({
                    title: 'Total Flights',
                    data: 'flights_count',
                    class: 'text-center'
                });



                if (period === 'monthly' && dateFrom && dateTo) {
                    var fromMonth = moment(dateFrom).month() + 1;
                    var fromYear = moment(dateFrom).year();
                    var toMonth = moment(dateTo).month() + 1;
                    var toYear = moment(dateTo).year();

                    console.log('fromMonth', fromMonth);
                    console.log('fromYear', fromYear);
                    console.log('toMonth', toMonth);
                    console.log('toYear', toYear);

                    if (fromYear === toYear) {
                        for (var i = fromMonth; i <= toMonth; i++) {
                            var monthYear = moment([fromYear, i - 1]).format('MMM, YYYY');
                            var columnKey = 'flights_' + i + '_' + fromYear;

                            columns.push({
                                data: columnKey,
                                title: monthYear,
                                class: 'text-center'
                            });
                        }
                    } else {
                        for (var i = fromYear; i <= toYear; i++) {
                            if (i === fromYear) {
                                for (var j = fromMonth; j <= 12; j++) {
                                    var monthYear = moment([i, j - 1]).format('MMM, YYYY');
                                    var columnKey = 'flights_' + j + '_' + i;

                                    columns.push({
                                        data: columnKey,
                                        title: monthYear,
                                        class: 'text-center'
                                    });
                                }
                            } else if (i === toYear) {
                                for (var j = 1; j <= toMonth; j++) {
                                    var monthYear = moment([i, j - 1]).format('MMM, YYYY');
                                    var columnKey = 'flights_' + j + '_' + i;

                                    columns.push({
                                        data: columnKey,
                                        title: monthYear,
                                        class: 'text-center'
                                    });
                                }
                            } else {
                                for (var j = 1; j <= 12; j++) {
                                    var monthYear = moment([i, j - 1]).format('MMM, YYYY');
                                    var columnKey = 'flights_' + j + '_' + i;

                                    columns.push({
                                        data: columnKey,
                                        title: monthYear,
                                        class: 'text-center'
                                    });
                                }
                            }
                        }
                    }
                }


                if (period === 'monthly') {
                    var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                        'Nov', 'Dec'
                    ];
                    console.log('selectedYears', selectedYears);
                    console.log('selectedMonths', selectedMonths);
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        selectedYears.forEach(function (year) {
                            selectedMonths.forEach(function (month) {
                                var monthIndex = parseInt(month) - 1;
                                var monthYear = monthNames[monthIndex] + ', ' + year;
                                var columnKey = 'flights_' + month + '_' + year;

                                columns.push({
                                    data: columnKey,
                                    title: monthYear,
                                    class: 'text-center'
                                });
                            });
                        });
                    } else {
                        // alert('Please select at least one month and one year.');
                        // return;
                    }
                }


                // if (period === 'yearly') {
                //     if (selectedYears && selectedYears.length > 0) {
                //         selectedYears.forEach(function(year) {
                //             columns.push({
                //                 data: 'flights_' + year,
                //                 title: year
                //             });
                //         });
                //     } else {
                //         alert('Please select at least one year.');
                //         return;
                //     }
                // }

                // console.log('period', period,'group_by_airport',dateFrom,'to_Date',dateTo);

                // if (period === 'quarterly') {
                //     if (selectedYears && selectedYears.length > 0) {
                //         selectedYears.forEach(function (year) {
                //             for (var quarter = 1; quarter <= 4; quarter++) {
                //                 columns.push({
                //                     data: 'flights_Q' + quarter + '_' + year,
                //                     title: 'Q' + quarter + ', ' + year
                //                 });
                //             }
                //         });
                //     } else {
                //         // alert('Please select at least one year.');
                //         // return;
                //     }
                // }

                if (period === 'quarterly' && dateFrom && dateTo) {
                    // Calculate selectedYears from dateFrom and dateTo
                    const fromYear = new Date(dateFrom).getFullYear();
                    const toYear = new Date(dateTo).getFullYear();
                    const selectedYears = [];

                    for (let year = fromYear; year <= toYear; year++) {
                        selectedYears.push(year);
                    }

                    console.log('selectedYears:', selectedYears);

                    if (selectedYears && selectedYears.length > 0) {
                        selectedYears.forEach(year => {
                            for (let quarter = 1; quarter <= 4; quarter++) {
                                columns.push({
                                    data: `flights_Q${quarter}_${year}`,
                                    title: `Q${quarter}, ${year}`,
                                    class: 'text-center'
                                });
                            }
                        });
                    } else {
                        // alert('Please select a valid date range.');
                        // return;
                    }
                }

                if (period === 'quarterly') {
                    console.log('Selected Years:', selectedYears);
                    if (selectedYears && selectedYears.length > 0) {
                        selectedYears.forEach(function (year) {
                            for (var quarter = 1; quarter <= 4; quarter++) {
                                columns.push({
                                    data: 'flights_Q' + quarter + '_' + year,
                                    title: 'Q' + quarter + ', ' + year,
                                    class: 'text-center'
                                });
                            }
                        });
                    } else {
                        // Handle case where no years are selected
                    }
                }

                if (period === 'weekly' && !dateFrom && !dateTo) {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears.length > 0) {
                        const selectedYear = selectedYears;
                        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

                        let globalWeekNumber = 1; // Week counter across all selected months

                        selectedYear.forEach(year => {
                            selectedMonths.forEach(month => {
                                const daysInMonth = new Date(year, month, 0).getDate();
                                const firstDay = new Date(year, month - 1, 1);
                                const weeksInMonth = Math.ceil((daysInMonth + firstDay.getDay()) / 7);

                                for (let week = 1; week <= weeksInMonth; week++) {
                                    // Calculate start day and end day of the week
                                    const startDay = 1 + (week - 1) * 7; // Start day for the week
                                    const endDay = Math.min(startDay + 6, daysInMonth); // End day for the week

                                    // Format dates for the week range
                                    const startFormatted = `${String(startDay).padStart(2, '0')} ${monthNames[month - 1]}`;
                                    const endFormatted = `${String(endDay).padStart(2, '0')} ${monthNames[month - 1]} ${year}`;

                                    // Calculate the ISO week number for the start date
                                    const weekNumber = getISOWeekNumber(new Date(year, month - 1, startDay));

                                    // Generate the title in required format (e.g., WK 49 (01 Dec - 07 Dec 2024))
                                    const title = `WK ${String(weekNumber).padStart(2, '0')} (${startFormatted} - ${endFormatted})`;

                                    // Match with server keys (logic unchanged)
                                    const weekKey = `week_${month}_${week}_${year}`;
                                    columns.push({
                                        data: weekKey,
                                        title: title,
                                        class: 'text-center'
                                    });

                                    globalWeekNumber++; // Increment global week counter
                                }
                            });
                        });
                    } else {
                        alert('Please select at least one month and one year.');
                        return;
                    }
                }

                // Function to calculate ISO week number
                function getISOWeekNumber(date) {
                    const tempDate = new Date(date.getTime());
                    tempDate.setHours(0, 0, 0, 0);
                    tempDate.setDate(tempDate.getDate() + 3 - (tempDate.getDay() + 6) % 7); // Set to nearest Thursday
                    const firstThursday = new Date(tempDate.getFullYear(), 0, 1);
                    return Math.ceil((((tempDate - firstThursday) / 86400000) + 1) / 7);
                }
                if (period === 'weekly' && dateFrom && dateTo) {
                    const fromYear = new Date(dateFrom).getFullYear();
                    const fromMonth = new Date(dateFrom).getMonth() + 1;
                    const toYear = new Date(dateTo).getFullYear();
                    const toMonth = new Date(dateTo).getMonth() + 1;

                    const selectedYears = [];
                    for (let year = fromYear; year <= toYear; year++) {
                        selectedYears.push(year);
                    }

                    const selectedMonths = [];
                    for (let month = fromMonth; month <= toMonth; month++) {
                        selectedMonths.push(month);
                    }

                    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep',
                        'Oct', 'Nov', 'Dec'
                    ];

                    let globalWeekNumber = 1; // Week counter across all selected months

                    selectedYears.forEach(year => {
                        selectedMonths.forEach(month => {
                            const daysInMonth = new Date(year, month, 0).getDate();
                            const firstDay = new Date(year, month - 1, 1);
                            const weeksInMonth = Math.ceil((daysInMonth + firstDay
                                .getDay()) / 7);

                            for (let week = 1; week <= weeksInMonth; week++) {
                                // Calculate start day and end day of the week
                                const startDay = 1 + (week - 1) *
                                    7; // Start day for the week
                                const endDay = Math.min(startDay + 6,
                                    daysInMonth); // End day for the week

                                // Format dates for title
                                const startFormatted =
                                    `${String(startDay).padStart(2, '0')}${monthNames[month - 1]}`;
                                const endFormatted =
                                    `${String(endDay).padStart(2, '0')}${monthNames[month - 1]}${year.toString().slice(2)}`;

                                // Generate the title in required format
                                const title =
                                    `WK ${String(globalWeekNumber).padStart(2, '0')} / ${startFormatted} - ${endFormatted}`;

                                // Match with server keys (logic unchanged)
                                const weekKey = `week_${month}_${week}_${year}`;
                                columns.push({
                                    data: weekKey,
                                    title: title,
                                    class: 'text-center'
                                });

                                globalWeekNumber++; // Increment global week counter
                            }
                        });
                    });
                }




                // if (period === 'weekdays') {
                //     if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears.length > 0) {
                //         const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                //         const weekdayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

                //         selectedYears.forEach(year => {
                //             selectedMonths.forEach(month => {
                //                 const daysInMonth = new Date(year, month, 0).getDate();

                //                 for (let day = 1; day <= daysInMonth; day++) {
                //                     const date = new Date(year, month - 1, day);
                //                     const dayOfWeek = date.toLocaleDateString('en-US', { weekday: 'long' });

                //                     if (weekdayNames.includes(dayOfWeek)) {
                //                         const formattedDate = date.toISOString().split('T')[0].replace(/-/g, '_');
                //                         const columnTitle = `${String(day).padStart(2, '0')} ${monthNames[month - 1]} ${dayOfWeek}, ${year}`;

                //                         columns.push({
                //                             data: formattedDate,
                //                             title: columnTitle,
                //                         });
                //                     }
                //                 }
                //             });
                //         });
                //     } else {
                //         alert('Please select at least one month and one year.');
                //         return;
                //     }
                // }
                if (period === 'weekdays' && !dateFrom && !dateTo) {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                        .length > 0) {
                        const weekdayNames = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday',
                            'Saturday', 'Sunday'
                        ];

                        // Add columns for weekdays
                        weekdayNames.forEach(weekday => {
                            columns.push({
                                data: weekday,
                                title: weekday,
                                class: 'text-center'
                            });
                        });

                    }
                }
                if (period === 'weekdays' && dateFrom && dateTo) {
                    const fromDate = new Date(dateFrom);
                    const toDate = new Date(dateTo);
                    const selectedMonths = [];
                    const selectedYears = [];
                    const weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

                    for (let date = fromDate; date <= toDate; date.setDate(date.getDate() + 1)) {
                        const month = date.getMonth() + 1;
                        const year = date.getFullYear();
                        const dayOfWeek = date.getDay(); // 0 is Sunday, 1 is Monday, etc.

                        // Add unique months and years
                        if (!selectedMonths.includes(month)) {
                            selectedMonths.push(month);
                        }
                        if (!selectedYears.includes(year)) {
                            selectedYears.push(year);
                        }

                        // Check if it's a weekday (Monday to Friday)
                        if (dayOfWeek > 0 && dayOfWeek < 6) {
                            const weekdayName = weekdayNames[dayOfWeek];

                            // Check if the column for the weekday already exists
                            if (!columns.some(column => column.title === weekdayName)) {
                                columns.push({
                                    data: weekdayName,
                                    title: weekdayName,
                                    class: 'text-center'
                                });
                            }
                        }
                    }
                }

                // if (period === 'daily' && !dateFrom && !dateTo) {
                //     if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears
                //         .length > 0) {
                //             console.log('Step 2: Iterating over selected months', selectedMonths);
                //             console.log('Step 2: Iterating over selected months', selectedYears);
                //         console.log('Step 3: Initializing columns');
                //         let columnTitles = []; // Initialize columns
                //         selectedYears.forEach(function (year) {
                //             console.log('Step 4: Iterating over selected years', year);
                //             selectedMonths.forEach(function (month) {
                //                 console.log('Step 5: Iterating over selected months',
                //                     month);
                //                 let daysInMonth = new Date(year, month, 0).getDate();
                //                 console.log('Step 6: Number of days in month', daysInMonth);
                //                 for (let day = 1; day <= Math.min(30, daysInMonth); day++) {
                //                     console.log('Step 7: Iterating over days', day);
                //                     let date = new Date(year, month - 1, day);
                //                     let formattedDate = date.toISOString().split('T')[0]
                //                         .replace(/-/g, '_');
                //                     let columnTitle = date.toLocaleDateString('en-US', {
                //                         day: '2-digit',
                //                         month: 'short',
                //                         year: 'numeric',
                //                     });
                //                     console.log('before columnTitle',columnTitle);
                //                     if (!columnTitles.includes(columnTitle) && day <= daysInMonth) {
                //                     console.log('before columnTitle',columnTitle);
                //                         columns.push({
                //                             data: formattedDate,
                //                             title: columnTitle,
                //                             visible: true,
                //                             class: 'text-center'
                //                         });
                //                     }
                //                 }
                //             });
                //         });
                //     }
                // }
                // if (period === 'daily' && dateFrom && dateTo) {
                //     const fromDate = new Date(dateFrom);
                //     const toDate = new Date(dateTo);

                //     let currentDate = new Date(fromDate); // Start from the correct date
                //     let columnTitles = []; // Initialize columns

                //     console.log('Step 1: Looping through all dates from dateFrom to dateTo');
                //     while (currentDate <= toDate) {
                //         let formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                //         console.log(`Step 2: Adding column for date ${formattedDate}`);

                //         columnTitles.push(formattedDate); // Collect the formatted date
                //         columns.push({
                //             data: formattedDate.replace(/-/g, '_'), // Replace hyphens with underscores for data field
                //             title: formattedDate, // Use YYYY-MM-DD format for the title
                //             visible: true,
                //             class: 'text-center',
                //             searchable: false,
                //             orderable: false
                //         });

                //         currentDate.setDate(currentDate.getDate() + 1); // Increment date by one day
                //         console.log(`Step 3: Incremented date to ${currentDate.toISOString().split('T')[0]}`);
                //     }
                // } else if (period === 'daily' && !dateFrom && !dateTo) {
                //     console.log('Step 1: Iterating over selected months');
                //     if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears.length > 0) {
                //         console.log('Step 2: Iterating over selected months', selectedMonths);
                //         console.log('Step 2: Iterating over selected years', selectedYears);
                //         let columnTitles = []; // Initialize columns
                //         selectedYears.forEach(function (year) {
                //             console.log('Step 4: Iterating over selected years', year);
                //             selectedMonths.forEach(function (month) {
                //                 console.log('Step 5: Iterating over selected months', month);
                //                 // Validate the month parameter
                //                 if (month < 1 || month > 12) {
                //                     console.error('Invalid month:', month);
                //                     return;
                //                 }
                //                 // Correct the days in the current month
                //                 let daysInMonth = new Date(year, month, 0).getDate();
                //                 console.log(`Step 6: Number of days in month ${month}, year ${year}:`, daysInMonth);
                //                 for (let day = 1; day <= daysInMonth; day++) {
                //                     console.log('Step 7: Iterating over days', day);
                //                     // Correct initialization of the date
                //                     let date = new Date(year, month - 1, day);
                //                     let utcDate = new Date(Date.UTC(year, month - 1, day));

                //                     let formattedDate = utcDate.toISOString().split('T')[0];
                //                     let columnTitle = formattedDate; // Directly use formattedDate for consistency

                //                     // Ensure no duplicates
                //                     if (!columnTitles.includes(formattedDate)) {
                //                         columnTitles.push(formattedDate); // Add to avoid duplicates
                //                         columns.push({
                //                             data: formattedDate.replace(/-/g, '_'),
                //                             title: columnTitle,
                //                             visible: true,
                //                             class: 'text-center',
                //                             searchable: false,
                //                             orderable: false
                //                         });
                //                         console.log('Added column:', { data: formattedDate, title: columnTitle });
                //                     } else {
                //                         console.warn('Duplicate column skipped:', { data: formattedDate, title: columnTitle });
                //                     }
                //                 }
                //             });
                //         });
                //     } else {
                //         console.error('No selected months or years provided.');
                //     }
                // }

                if (period === 'daily' && !dateFrom && !dateTo) {
                    if (selectedMonths && selectedMonths.length > 0 && selectedYears && selectedYears.length > 0) {
                        console.log('Step 2: Iterating over selected months', selectedMonths);
                        console.log('Step 2: Iterating over selected years', selectedYears);
                        let columnTitles = []; // Initialize columns
                        selectedYears.forEach(function (year) {
                            console.log('Step 4: Iterating over selected years', year);
                            selectedMonths.forEach(function (month) {
                                console.log('Step 5: Iterating over selected months', month);
                                // Validate the month parameter
                                if (month < 1 || month > 12) {
                                    console.error('Invalid month:', month);
                                    return;
                                }
                                // Correct the days in the current month
                                let daysInMonth = new Date(year, month, 0).getDate();
                                console.log(`Step 6: Number of days in month ${month}, year ${year}:`, daysInMonth);
                                for (let day = 1; day <= daysInMonth; day++) {
                                    console.log('Step 7: Iterating over days', day);
                                    // Correct initialization of the date
                                    let date = new Date(year, month - 1, day);
                                    let utcDate = new Date(Date.UTC(year, month - 1, day));

                                    let formattedDate = utcDate.toISOString().split('T')[0];
                                    let columnTitle = formattedDate; // Directly use formattedDate for consistency

                                    // Ensure no duplicates
                                    if (!columnTitles.includes(formattedDate)) {
                                        columnTitles.push(formattedDate); // Add to avoid duplicates
                                        columns.push({
                                            data: formattedDate.replace(/-/g, '_'),
                                            title: columnTitle,
                                            visible: true,
                                            class: 'text-center',
                                            searchable: false,
                                            orderable: false
                                        });
                                        console.log('Added column:', { data: formattedDate, title: columnTitle });
                                    } else {
                                        console.warn('Duplicate column skipped:', { data: formattedDate, title: columnTitle });
                                    }
                                }
                            });
                        });
                    } else {
                        console.error('No selected months or years provided.');
                    }
                }


                if (period === 'daily' && dateFrom && dateTo) {
                    const fromDate = new Date(dateFrom);
                    const toDate = new Date(dateTo);

                    let currentDate = new Date(fromDate); // Start from the correct date
                    let columnTitles = []; // Initialize columns

                    console.log('Step 1: Looping through all dates from dateFrom to dateTo');
                    while (currentDate <= toDate) {
                        let formattedDate = currentDate.toISOString().split('T')[0]; // Format as YYYY-MM-DD
                        console.log(`Step 2: Adding column for date ${formattedDate}`);

                        columnTitles.push(formattedDate); // Collect the formatted date
                        columns.push({
                            data: formattedDate.replace(/-/g, '_'), // Replace hyphens with underscores for data field
                            title: formattedDate, // Use YYYY-MM-DD format for the title
                            visible: true,
                        });

                        currentDate.setDate(currentDate.getDate() + 1); // Increment date by one day
                        console.log(`Step 3: Incremented date to ${currentDate.toISOString().split('T')[0]}`);
                    }
                }
                // if (period === 'daily' && dateFrom && dateTo) {
                //     const fromDate = new Date(dateFrom);
                //     const toDate = new Date(dateTo);
                //     const totalDays = Math.ceil(Math.abs(toDate - fromDate) / (1000 * 60 * 60 * 24));

                //     console.log('Total days:', totalDays);

                //     // Initialize an array to hold the column configurations
                //     let columnTitles = [];

                //     // Loop through each day in the specified date range
                //     for (let date = new Date(fromDate); date <= toDate; date.setDate(date.getDate() + 1)) {
                //         const utcDate = new Date(Date.UTC(date.getFullYear(), date.getMonth(), date.getDate()));
                //         const formattedDate = utcDate.toISOString().split('T')[0].replace(/-/g, '_'); // Format as Y_m_d
                //         const columnTitle = utcDate.toLocaleDateString('en-US', {
                //             day: '2-digit',
                //             month: 'short',
                //             year: 'numeric',
                //         });

                //         // Avoid duplicates in column titles
                //         if (!columnTitles.some(column => column.data === formattedDate)) {
                //             columnTitles.push({
                //                 data: formattedDate,
                //                 title: columnTitle,
                //                 visible: true,
                //                 class: 'text-center',
                //                 searchable: false,
                //                 orderable: false
                //             });
                //             console.log('Added column:', { data: formattedDate, title: columnTitle });
                //         } else {
                //             console.warn('Duplicate column skipped:', { data: formattedDate, title: columnTitle });
                //         }
                //     }

                //     // Log final column configuration for debugging
                //     console.log('Final columns:', columnTitles);

                //     // Further code to apply the columns in your table configuration...
                // } else {
                //     console.error('Invalid period or date range.');
                // }

                if (period === 'yearly') {
                    // if (group_by_airport) {
                    //     columns.push({
                    //         data: 'airports',
                    //         title: 'Airports',
                    //     });
                    // }
                    console.log('yearly', selectedYears);
                    if (dateFrom && dateTo) {
                        const fromYear = new Date(dateFrom).getFullYear();
                        const toYear = new Date(dateTo).getFullYear();

                        for (let year = fromYear; year <= toYear; year++) {
                            columns.push({
                                data: 'flights_' + year,
                                title: year.toString(),
                                class: 'text-center'
                            });
                        }
                    } else if (selectedYears && selectedYears.length > 0) {
                        selectedYears.forEach(function (year) {
                            columns.push({
                                data: 'flights_' + year,
                                title: year.toString(),
                                class: 'text-center'
                            });
                        });
                    } else {
                        // alert('Please select at least one year or provide From and To dates.');
                        // return;
                    }


                }

                var thead = $(`${tableID} thead`);
                var headerRow = $('<tr></tr>');
                columns.forEach(col => {
                    headerRow.append(`<th class="text-center px-3 text-nowrap">${col.title}</th>`);
                });
                thead.append(headerRow);



                $(tableID).DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 5 // Freeze the first three columns
                    },
                    language: {
                        info: "_TOTAL_ entries"
                    },
                    ajax: {
                        url: '/admin/airlines',
                        type: 'GET',
                        data: {
                            tab: 'reports',
                            airline: selectedAirlines,
                            airport: selectedAirports,
                            date_from: dateFrom,
                            date_to: dateTo,
                            month: selectedMonths,
                            year: selectedYears,
                            period: period,
                            type: type,
                            group_by_airport: $('#flexCheckChecked').is(':checked')
                        },
                        dataSrc: function (json) {
                            const dynamicColumns = json.all_columns || [];
                            json.data.forEach(row => {
                                dynamicColumns.forEach(column => {
                                    if (!row.hasOwnProperty(column)) {
                                        row[column] = 0;
                                    }
                                });
                            });

                            console.log('Airports Data:', json.data);
                            return json.data;
                        }


                    },
                    columns: columns,
                    pageLength: 500,
                    // lengthMenu: [
                    //     [10, 25, 50, 100, 500],
                    //     [10, 25, 50, 100, 500]
                    // ]
                });

                loadTableData(filters);
            });


        });
        $('#flexCheckChecked').on('change', function () {
            if ($('#generateButton').length) {
                $('#generateButton').click();
            } else {
                loadTableData({
                    group_by_airport: this.checked
                });
            }
        });
    </script>
@endpush
<style>
    .ms-options-wrap>.ms-options .ms-selectall {
        text-transform: capitalize !important;
    }

    table.dataTable {
        width: -1% !important;
        margin: 0 !important;
    }

    img.mh-35px.mw-80px.image_airline {
        position: relative;
        left: 700px;
    }

    td.dtfc-fixed-left {
        text-align: center;
    }
</style>