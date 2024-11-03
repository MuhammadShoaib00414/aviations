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
            <select class="multiselect w-100" name="airline[]" multiple>
                @foreach ($airlines as $airline)
                <option value="{{ $airline->id }}" {{ in_array($airline->id, (array) request('airline')) ? 'selected' : '' }}>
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
        <select class="multiselect input w-115px rounded h-25px" multiple >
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
    <div class="col-lg-2 col-sm-6 mt-4 px-2 mx-3  d-flex">
        <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
        <label class="w-45px mt-4 fs-5">Year</label>
        <?php
    $currentYear = date('Y');
    ?>

<select name="year[]" id="yearSelect" class="multiselect input w-115px rounded h-25px" multiple>
    @for ($year = 2018; $year <= $currentYear; $year++)
        <option value="{{ $year }}">{{ $year }}</option>
    @endfor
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
        <button type="submit" id="generateButton" class="submitButton  h-30px d-flex justify-content-between align-items-center w-95px mx-0">
            Generate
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
        search: true,
        selectAll: true,
        placeholder: 'Select options',
        selectAllText: 'Select All',
        maxHeight: 200,
        buttonWidth: '100%'
    });
    $('#generateButton').on('click', function() {
        var selectedAirlines = $('select[name="airline[]"]').val();
        var selectedAirports = $('select[name="airport[]"]').val();
        var dateFrom = $('input[name="date_from"]').val();
        var dateTo = $('input[name="date_to"]').val();
        var selectedMonths = $('select[name="month[]"]').val();
        var selectedYears = $('select[name="year[]"]').val();
        var period = $('#tabSelector').val();

        // Ensure selectedYears is defined and is an array
        if (!selectedYears || selectedYears.length === 0) {
            console.error('selectedYears is undefined or empty');
            alert('Please select at least one year.');
            return; // Stop execution if selectedYears is invalid
        }

        // Show the appropriate section based on the selected period
        if (period === 'yearly') {
            $('#yearly').show();
            $('.content-section').not('#yearly').hide();
        } else if (period === 'monthly') {
            $('#monthly').show();
            $('.content-section').not('#monthly').hide();
        }

        // Prepare columns based on the selected period
        var columns = [
            { data: 'DT_RowIndex', title: 'No' },
            {
                data: 'picture',
                title: 'Airline',
                render: function(data, type, row) {
                    if (data) {
                        return `<img src="/storage/airline_img/${data}" alt="${row.name}" class="mh-35px mw-80px">`;
                    } else {
                        return row.name; // Fallback to text if no image available
                    }
                }
            },
            { data: 'icao', title: 'ICAO' },
            { data: 'iata', title: 'IATA' },
            { data: 'flights_count', title: 'Total Flights' }
        ];

        if (period === 'yearly') {
            var currentYear = new Date().getFullYear();
            for (var year = 2018; year <= currentYear; year++) {
                columns.push({ data: 'flights_' + year, title: year.toString() });
            }
        } else if (period === 'monthly') {
            var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        for (var month = 1; month <= 12; month++) {
            columns.push({
                data: 'flights_month_' + month,
                title: monthNames[month - 1] + ', ' + (selectedYears.length > 0 ? selectedYears[0] : new Date().getFullYear())
            });
        }
        }

        // Initialize or reload DataTable
        $('#kt_airline_reports').DataTable({
            destroy: true, // Destroy the previous instance
            processing: true,
            serverSide: false, // Set to false if you are loading data manually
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
                    period: period
                },
                dataSrc: 'data' // Adjusted to match the key in your JSON response
            },
            columns: columns, // Use the prepared columns array
            pageLength: 500, // Show 500 records per page
            lengthMenu: [[10, 25, 50, 100, 500], [10, 25, 50, 100, 500]] // Options for number of records per page
        });
    });
});



</script>

@endpush