<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

    @section('title')
        Finance
    @endsection
    <style>
        #tableContainer {
            display: none;
            /* Hidden by default */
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
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col mx-4 mt-4 ">
                        <label class="mb-0 w-60px ms-2">Airline</label>
                        <select class="input rounded h-25px" id="airline_id" name="airlines_ids">
                            <option value="" selected disabled>Select airline</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}">
                                    {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 w-60px ms-2">Airport</label>
                        <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                            multiple>
                            @foreach ($handling as $codes)
                                <option value="{{ $codes->iata_code }}">
                                    {{ $codes->icao_code }} | {{ $codes->iata_code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col mx-4 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-lg-9">From</label>
                        </div>
                        <div class="d-flex align-items-center">
                            <input type="radio" name="dateToggle" class="form-check-input w-17px h-15px mt-1-3"
                                id="fromToRadio">
                            <input type="text" class="datepicker input rounded h-25px ms-2" id="fromDate" disabled>
                        </div>
                    </div>
                    <div class="col mx-4 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        {{-- <input class="datepicker input  rounded h-25px" id="toDate"> --}}
                        <input type="text" class="datepicker input rounded h-25px" id="toDate" disabled>
                    </div>
                    <div class="col mx-4 mt-4  ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">Year</label>
                        </div>
                        <?php
                        $currentYear = date('Y');
                        ?>
                        <div class="d-flex">
                            <select name="year" id="yearSelect" class="input rounded h-25px">
                                <option value="" selected disabled>Select Year</option>
                                @for ($year = $currentYear; $year >= 2018; $year--)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col mx-4 mt-4  ">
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
                    <div class="col mx-4 mt-4   ">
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
                    <div class="col mx-4 mt-4  ">

                    </div>
                    <div class="col mx-4 mt-4  ">

                    </div>
                    <div class="col mx-4 mt-4  ">

                    </div>
                </div>
            </div>
            <div class="card-footer p-3">
                <div class="d-flex justify-content-end pe-4">
                    <button id="exportButton" type="button"
                        class="submitButton h-36px d-flex justify-content-center align-items-center w-auto px-3">
                        <span class="me-5">Direct Export</span>
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>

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
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </form>

    <div class="row">
        <div class="col-12 mt-1 m-t-1 pe-lg-8">
            <div class="d-flex justify-content-end exportBtns pe-4">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                {{-- <a href="/export-billing-report?fromDate=2024-12-01&toDate=2024-12-11" class="btn btn-primary">
                    Export to Excel
                </a> --}}

                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        {{-- <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                            clipboard</a> --}}
                        <button id="copyToClipboard" class="menu-link px-3">Copy to Clipboard</button>

                    </div>
                    <div class="menu-item px-3">
                        {{-- <a href="#" id="exportExcel" class="menu-link px-3" data-kt-export="excel">Export as
                            Excel</a> --}}
                        <button id="exportExcel" class="menu-link px-3">Export to Excel</button>

                    </div>
                    <div class="menu-item px-3">
                        {{-- <a href="#" id="exportCsv" class="menu-link px-3" data-kt-export="csv">Export as
                            CSV</a> --}}
                        <button id="exportCsv" class="menu-link px-3">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        {{-- <a href="#" id="exportPdf" class="menu-link px-3" data-kt-export="pdf">Export as
                            PDF</a> --}}
                        <button id="exportPdf" class="menu-link px-3">Export to PDF</button>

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
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Origin</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">STA</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATA</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Late ARR MINs</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Destination</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">STD</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">ATD</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">Delay / Reason</th>
                    <th class="text-nowrap px-5 align-middle" colspan="6">PAX</th>
                    <th class="text-nowrap px-5 align-middle" colspan="2">UMNR</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">No Of CKIN Counters</th>
                    <th class="text-nowrap px-5 align-middle" colspan="4">Cancelled</th>
                <tr>
                    <th class="text-nowrap px-5 align-middle">DL Code</th>
                    <th class="text-nowrap px-5 align-middle">Minutes</th>
                    <th class="text-nowrap px-5 align-middle">Total Delay MINs</th>
                    <th class="text-nowrap px-5 align-middle">Ind.Min</th>
                    <th class="text-nowrap px-5 align-middle">IN</th>
                    <th class="text-nowrap px-5 align-middle">INF</th>
                    <th class="text-nowrap px-5 align-middle">TRA</th>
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
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>
</x-default-layout>
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>

<script>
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

    document.addEventListener("DOMContentLoaded", function() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const periodSelect = document.getElementById('periodSelect');

        // Default to the current year
        let selectedYear = new Date().getFullYear();

        // Update selectedYear if the user selects a year
        yearSelect.addEventListener('change', function() {
            selectedYear = parseInt(this.value) ||
            selectedYear; // Use the selected year or default to the current year
        });

        // Update period options based on the selected month and year
        monthSelect.addEventListener('change', function() {
            const month = parseInt(this.value); // Get the selected month as a number

            // Clear existing options
            periodSelect.innerHTML = '<option value="" selected disabled>Select Period</option>';

            // Determine the number of days in the selected month
            const daysInMonth = new Date(selectedYear, month, 0)
        .getDate(); // Adjust for leap years if needed

            // Add monthly option
            const monthlyOption = document.createElement('option');
            monthlyOption.value = `monthly-${selectedYear}-${month}`;
            monthlyOption.textContent = 'Monthly';
            periodSelect.appendChild(monthlyOption);

            // Add bi-monthly options
            const biMonthly1Option = document.createElement('option');
            biMonthly1Option.value = `bi-monthly-1-15-${selectedYear}-${month}`;
            biMonthly1Option.textContent = 'Bi-Monthly 1-15';
            periodSelect.appendChild(biMonthly1Option);

            const biMonthly2Option = document.createElement('option');
            biMonthly2Option.value = `bi-monthly-16-${daysInMonth}-${selectedYear}-${month}`;
            biMonthly2Option.textContent = `Bi-Monthly 16-${daysInMonth}`;
            periodSelect.appendChild(biMonthly2Option);
        });
    });

    $('.multiselect').multiselect({
        columns: 1,
        texts: {
            placeholder: 'Select',
            search: 'Search'
        },
        search: true, // Enable search
        selectAll: true // Enable "Select All" option
    });








    $(document).ready(function() {
        let dataTable;

        // Initialize DataTable only when necessary

        function initializeDataTable() {
            dataTable = $('#BillingReportTable').DataTable({
                dom: 'frtip', // Define the layout, but the buttons won't appear automatically
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Billing-Report",
                        filename: 'Biling_Report_' + new Date().toISOString().slice(0, 10),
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
                        title: () => "Billing-Report",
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
                    url: '/Billing-Report-data',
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
                    error: function(xhr, error, thrown) {
                        const response = xhr.responseJSON;
                        if (response && response.error) {
                            alert(response.message);
                        } else {
                            alert('An unexpected error occurred.');
                        }
                    }
                },
                columns: [

                    {
                        data: 'flight_datetime',
                        name: 'flight_datetime',

                    }, // Date
                    {
                        data: 'departure_airport_code',
                        name: 'departure_airport_code'
                    }, // Station
                    {
                        data: 'flight_info', // The data field
                        name: 'flight_info', // The column name
                        render: function(data, type, row) {
                            if (type === 'display' && data) {
                                // Return the formatted HTML with styled text
                                return `<span class="text-danger">${data}</span>`;
                            }
                            return data; // Fallback for other types or if data is missing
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
                            return data; // Fallback for other types or if data is missing
                        }
                    }, //I/B FLT NO  
                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // TO
                    {
                        data: 'statime',
                        name: 'statime',
                        render: function(data, type, row) {
                            return new Date(data).toLocaleTimeString('en-GB', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        }
                    },

                    {
                        data: 'atatime',
                        name: 'atatime',
                        render: function(data, type, row) {
                            return data ? new Date(data).toLocaleTimeString('en-GB', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) : '';
                        }
                    }, // STD
                    {
                        data: null, // Custom rendering logic
                        name: 'late_arrival_minutes',
                        render: function(data, type, row) {
                            const parseTime = (timeString) => {
                                const [hours, minutes] = timeString.split(':').map(Number);
                                return hours * 60 + minutes; // Convert to total minutes
                            };

                            const formatMinutesToHours = (minutes) => {
                                const hours = Math.floor(minutes / 60);
                                const mins = minutes % 60;
                                return `${hours}.${mins.toString().padStart(2, '0')}`;
                            };

                            if (row.statime && row.atatime) {
                                const staMinutes = parseTime(new Date(row.statime)
                                    .toLocaleTimeString('en-GB', {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    }));
                                const ataMinutes = parseTime(new Date(row.atatime)
                                    .toLocaleTimeString('en-GB', {
                                        hour: '2-digit',
                                        minute: '2-digit'
                                    }));

                                if (ataMinutes > staMinutes) {
                                    const lateMinutes = ataMinutes - staMinutes;
                                    return formatMinutesToHours(
                                    lateMinutes); // Convert late minutes to hours with decimal precision
                                }
                            }

                            return ''; // Show nothing if conditions are not met
                        }
                    },

                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // FROM
                    // STA
                    {
                        data: 'std',
                        name: 'std',
                        render: function(data, type, row) {
                            return new Date(data).toLocaleTimeString('en-GB', {
                                hour: '2-digit',
                                minute: '2-digit'
                            });
                        }
                    },
                    // ATA
                    {
                        data: 'atd',
                        name: 'atd',
                        render: function(data, type, row) {
                            return data ? new Date(data).toLocaleTimeString('en-GB', {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) : '';
                        }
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
                        name: 'delay_type'
                    }, // DL Code - Code
                    {
                        data: null, // Use null to handle custom rendering logic for multiple fields
                        name: 'delay_time_combined',
                        render: function(data, type, row) {
                            // Format the delay_time for the current flight
                            const delayTime = row.delay_time && row.delay_time.length === 4 ?
                                `${row.delay_time.substring(0, 2)}:${row.delay_time.substring(2, 4)}` :
                                null;

                            // Format the delay_time_fo for the paired flight
                            const delayTimeFo = row.delay_time_fo && row.delay_time_fo
                                .length === 4 ?
                                `${row.delay_time_fo.substring(0, 2)}:${row.delay_time_fo.substring(2, 4)}` :
                                null;

                            // Combine the two values based on their existence
                            if (delayTime && delayTimeFo) {
                                return `${delayTime}/${delayTimeFo}`;
                            } else if (delayTime) {
                                return delayTime;
                            } else if (delayTimeFo) {
                                return delayTimeFo;
                            } else {
                                return ''; // Return empty if both are null
                            }
                        }
                    },

                    {
                        data: null, // Use null for custom rendering
                        name: 'total_delay',
                        render: function(data, type, row) {
                            const formatTime = (time) => {
                                if (time && time.length === 4) {
                                    const hours = parseInt(time.substring(0, 2), 10);
                                    const minutes = parseInt(time.substring(2, 4), 10);
                                    return hours * 60 + minutes; // Convert to total minutes
                                }
                                return 0; // Default to 0 if invalid
                            };

                            // Parse delay times
                            const delayTime = formatTime(row.delay_time);
                            const delayTimeFo = formatTime(row.delay_time_fo);

                            // Calculate total delay in minutes
                            const totalMinutes = delayTime + delayTimeFo;

                            // If total delay is 0, return an empty string
                            if (totalMinutes === 0) {
                                return ''; // Don't show anything
                            }

                            // Convert total minutes back to HH:mm format
                            const hours = Math.floor(totalMinutes / 60);
                            const minutes = totalMinutes % 60;

                            return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}`;
                        }
                    }, // DL Code - Time
                    {
                        data: null, // Use null for custom rendering logic
                        name: 'total_delay',
                        render: function(data, type, row) {
                            // Helper function to parse time in HHMM format to total minutes
                            const formatTime = (time) => {
                                if (time && time.length === 4) {
                                    const hours = parseInt(time.substring(0, 2), 10);
                                    const minutes = parseInt(time.substring(2, 4), 10);
                                    return hours * 60 + minutes; // Convert to total minutes
                                }
                                return 0; // Default to 0 if invalid or N/A
                            };

                            // Helper function to round to the nearest specified step
                            const roundToStep = (value, step) => {
                                return Math.round(value / step) * step;
                            };

                            // Parse delay times into minutes
                            const delayTimeMinutes = formatTime(row.delay_time);
                            const delayTimeFoMinutes = formatTime(row.delay_time_fo);

                            // Calculate total delay in minutes
                            const totalMinutes = delayTimeMinutes + delayTimeFoMinutes;

                            // Convert total minutes to hours as a decimal
                            const delayInHours = totalMinutes / 60;

                            // Round the delay in hours to the nearest 0.25
                            const roundedDelay = roundToStep(delayInHours, 0.25);

                            // If rounded delay is 0, return an empty string
                            if (roundedDelay === 0) {
                                return '';
                            }

                            // Return the rounded delay
                            return roundedDelay.toFixed(
                            2); // Ensure 2 decimal places for consistency
                        }
                    },
                    {
                        data: 'total_pax_In', // This matches the computed column from the query
                        name: 'total_pax_In', // The column name
                        render: function(data, type, row) {
                            return data !== null ? data : ''; // Show 'N/A' if the data is null
                        }
                    },
                    {
                        data: 'pax_inf_fo',
                        name: 'pax_inf_fo'
                    },
                    {
                        data: 'pax_tra',
                        name: 'pax_tra',
                        render: function(data) {
                            return data ? data : ''; // Return empty string for null values
                        }
                    },
                    {
                        data: 'inf',
                        name: 'inf',
                        render: function(data) {
                            return data ? data : ''; // Return empty string for null values
                        }
                    },
                    {
                        data: null, // Use null because the data will be computed
                        name: 'total_pax_out', // Name for the column
                        render: function(data, type, row) {
                            // Ensure the required fields are available and handle null values
                            const paxYActual = row.pax_y_actual ? parseInt(row.pax_y_actual,
                                10) : '';
                            const paxCActual = row.pax_c_actual ? parseInt(row.pax_c_actual,
                                10) : '';

                            // Compute the total
                            const totalPaxOut = paxYActual + paxCActual;

                            // Return the computed value
                            return totalPaxOut;
                        }
                    },
                    {
                        data: 'pax_inf_actual',
                        name: 'pax_inf_actual'
                    }, // PAX - INF
                    {
                        data: 'umnr_value',
                        name: 'UMNR'
                    },
                    {
                        data: 'umnr_out_value',
                        name: 'UMNR_out'
                    }, // Baggage IN - PCs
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
                ] // Default sorting by the first column
            });
        }

        // Filter Form Submit Handler
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();

            // Destroy DataTable if it already exists
            if ($.fn.DataTable.isDataTable('#BillingReportTable')) {
                dataTable.destroy();
            }

            initializeDataTable();
            $('#tableContainer').show();
        });

        // Reset Filters and Reload DataTable
        $('#resetButton').on('click', function() {
            $('.multiselect').multiselect('deselectAll', false); // Deselect all options
            $('#airport').val([]); // Clear selected values
            $('#airport').multiselect('refresh'); // Refresh the multiselect UI
            $('#airline_id').val('');
            $('#airport').val('');
            $('#fromDate').val('');
            $('#toDate').val('');
            $('#yearSelect').val('');
            $('#monthSelect').val('');
            $('#periodSelect').val('');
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
        // Initialize table on page load
        // initializeDataTable();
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

        // Disable/Enable logic for Year, Month, and Period
        yearSelect.addEventListener("change", function() {
            if (yearSelect.value) {
                // Uncheck the radio button if a year is selected
                fromToRadio.checked = false;

                // Disable From/To fields
                fromDate.disabled = true;
                toDate.disabled = true;

                // Enable Month and Period
                monthSelect.disabled = false;
                periodSelect.disabled = false;
            } else {
                // Re-enable From/To fields if "Select Year" is chosen
                fromDate.disabled = false;
                toDate.disabled = false;
            }
        });

        // Disable/Enable logic for From/To Date
        fromToRadio.addEventListener("change", function() {
            if (fromToRadio.checked) {
                // Reset Year dropdown and unselect value
                yearSelect.value = "";

                // Disable Month and Period
                monthSelect.disabled = true;
                periodSelect.disabled = true;

                // Enable From/To fields
                fromDate.disabled = false;
                toDate.disabled = false;
            } else {
                // Enable Year, Month, and Period
                monthSelect.disabled = false;
                periodSelect.disabled = false;
            }
        });
    });
</script>
