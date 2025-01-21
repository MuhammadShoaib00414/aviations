<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet"/>
    @section('title')
        Monthly Statistics
    @endsection
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            margin-top: 0.15rem;
            font-weight: 500;
        }

        .input:focus ~ label,
        input:valid ~ label,
        select:valid ~ label,
        textarea:valid ~ label {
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
                <li><a href="#" class="secondStep w-200px">Monthly Statistics</a></li>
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
                    <label class="mb-0 w-60px">Airline</label>
                    <select class="input rounded h-25px multiselect" id="airline_id" name="airlines_ids[]"
                            multiple>
                        @foreach ($airlines as $airline )
                            <option value="{{ $airline->id }}">
                                {{$airline->iata}} | {{$airline->icao}} | {{$airline->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4  ">
                    <label class="mb-0 w-60px">Airport</label>
                    <select class="input  rounded h-25px multiselect" id="airport" name="airport_iata_code[]"
                            multiple>
                        @foreach ( $handling as $codes)
                            <option value="{{$codes->iata_code}}">
                                {{$codes->icao_code}} | {{$codes->iata_code}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col mx-4 mt-4 ">
                    <div>
                        <label class=" fs-7 my-0 ms-lg-9">From</label>
                    </div>
                    <div class="d-flex">
                        <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                               class="datepicker  input  rounded h-25px ms-2  ">
                    </div>
                </div>
                <div class="col mx-4 mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input value="{{ old('toDate') }}" id="toDate" name="toDate"
                           class="datepicker input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4   ">
                    <div class=" d-flex align-items-center">
                        <input id="includeSSR" type="checkbox" class="h-15px w-17px mt-8">
                        <label class="bg-transparent fs-3 mt-6">
                            Include SSR </label>

                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="d-flex justify-content-end">
                <button id="reset" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                        fdprocessedid="vg8z6f">
                    Reset
                    <i class="fa-refresh  fa-solid"></i></button>
                <button id="generate" type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        fdprocessedid="8uokhd">
                    Search <i class="fa-search fa-solid"></i>
                </button>
            </div>
        </div>

    </div>
</form>

    <div class="row mt-2">
        <div class="col-12 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-6 w-95px" data-kt-menu-trigger="click"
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
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset
                                </button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive" id="tableContainer" style="display: none;">
        <table id="monthlyStaticsTable" class="table  dataTable mt-4 tableStandard">
            <thead>
            <tr>
                <th rowspan="3" class="px-4 align-middle">Date</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">Station</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">DEP FLT No</th>
                <th rowspan="3" class="px-4 align-middle">TO</th>
                <th rowspan="3" class="px-4 align-middle">STD</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">ARR FLT No</th>
                <th rowspan="3" class="px-4 align-middle ">FROM</th>
                <th rowspan="3" class="px-4 align-middle">STA</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Reg</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">A/C Type</th>
                <th rowspan="3" class="px-4 align-middle">ATA</th>
                <th rowspan="3" class="px-4 align-middle">ATD</th>
                <th colspan="2" class="px-4 align-middle text-nowrap">DL Code</th>
                <th colspan="4" class="px-4 align-middle">PAX</th>
                <th colspan="4" class="px-4 align-middle">Baggage</th>
                <th colspan="4" class="px-4 align-middle">Cargo</th>
                <th rowspan="3" class="px-4 align-middle text-nowrap">No. of CKIN Counters</th>
            </tr>
            <tr>
                <th rowspan="2" class="px-4 align-middle">Code</th>
                <th rowspan="2" class="px-4 align-middle">Time</th>
                <th class="px-4 align-middle" rowspan="2">IN</th>
                <th class="px-4 align-middle" rowspan="2">INF</th>
                <th class="px-4 align-middle" rowspan="2">OUT</th>
                <th class="px-4 align-middle" rowspan="2">INF</th>
                <th class="px-4 align-middle" colspan="2">IN</th>
                <th class="px-4 align-middle" colspan="2">OUT</th>
                <th class="px-4 align-middle" colspan="2">IN</th>
                <th class="px-4 align-middle" colspan="2">OUT</th>
            </tr>
            <tr>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
                <th class="px-4 align-middle"> PCs</th>
                <th class="px-4 align-middle"> Wt</th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>

</x-default-layout>


{{-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> --}}
<script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
<script>
    // Initialize multiselect dropdown
    $('.multiselect').multiselect({
        columns: 1,
        texts: {
            placeholder: 'Select',
            search: 'Search'
        },
        search: true,       
        selectAll: true     
    });
    // $(document).ready(function() {
    //     let dataTable;


    //     function initializeDataTable() {

            $(document).ready(function () {
    let dataTable;
        var includeSSR = $('#includeSSR').is(':checked');

    function initializeDataTable() {
        dataTable = $('#monthlyStaticsTable').DataTable({
            serverSide: false,
            ajax: {
                url: '/Monthly-Statics-data', // API endpoint
                type: 'GET',
                data: function (d) {
                    d.airlines_ids = $('#airline_id').val();  // Ensure this is passed correctly
                    d.airport_iata_code = $('#airport').val();  // Ensure this is passed correctly
                    d.fromDate = $('#fromDate').val();  // Ensure this is passed correctly
                    d.toDate = $('#toDate').val();  // Ensure this is passed correctly
                    d.includeSSR = $('#includeSSR').is(':checked') ? 1 : 0;  // Ensure this is passed correctly
                },
                error: function (xhr, error, thrown) {
                    console.log('Error:', xhr.responseText);  // Log the error message for debugging
                }
            },
            processing: true,
            searching: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            dom: 'lfrtip',
            fixedHeader: true,
            scrollX: true,   // Enable horizontal scrolling
            fixedColumns: {
                leftColumns: 2,
            },

            columns: [
                {data: 'flight_datetime', name: 'flight_datetime'},       // Date
                {data: 'departure_airport_code', name: 'departure_airport_code'}, // Station
                {data: 'flight_info', name: 'flight_info'},               // DEP FLT No
                {data: 'arrival_airport_code', name: 'arrival_airport_code'}, // TO
                {
                    data: 'std', name: 'std',

                },                               // STD
                {data: 'fo', name: 'fo'},                                 // ARR FLT No
                {data: 'arrival_airport_code', name: 'arrival_airport_code'}, // FROM
                {
                    data: 'statime', name: 'statime',

                },                       // STA
                {data: 'ACR', name: 'ACR'},                               // A/C Reg
                {data: 'aircraft_type', name: 'aircraft_type'},           // A/C Type
                {
                    data: 'atatime', name: 'atatime',

                },                       // ATA
                {
                    data: 'atd', name: 'atd',

                },                               // ATD
                {
                    data: 'delay_type',
                    render: function (data, type, row) {
                        if (data) {
                            return `${row.delay_type} ${row.delay_code}`;
                        }
                        return data || '';
                    }, name: 'delay_type'
                },                 // DL Code - Code
                {
                    data: 'delay_time_combined', name: 'delay_time',
                    render: function (data, type, row) {
                        if (data && data.length === 4) {
                            return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                        }
                        return data || ''; // Return original value or fallback
                    },
                },                 // DL Code - Time
                {data: 'total_pax_In', name: 'pax_y_actual'},             // PAX - IN
                {data: 'pax_inf_fo', name: 'pax_inf_actual'},         // PAX - INF
                {data: 'total_pax_out', name: 'pax_mvt_total'},           // PAX - OUT
                {data: 'pax_inf_actual', name: 'pax_mvt_inf'},               // PAX - INF
                {data: 'baggage_pcs_in', name: 'baggage_pcs'},                // Baggage IN - PCs
                {data: 'baggage_in', name: 'baggage'}, // Baggage IN - Wt
                {data: 'baggage_pcs', name: 'baggage_pcs'}, // Baggage OUT - PCs
                {data: 'baggage', name: 'baggage'},
                {data: 'cargo_pcs_in', name: 'cargo_pcs'},             // Cargo IN - PCs
                {data: 'cargo_in', name: 'cargo'},                     // Cargo IN - Wt
                {data: 'cargo_pcs', name: 'cargo_pcs'},
                {data: 'cargo', name: 'cargo'},
                {data: 'No_Of_Ckin', name: 'ckin_desk_no', visible: false},

                // No. of CKIN Counters

                ],
            order: [[0, 'desc']],
        });
    }
    $('#includeSSR').on('change', function () {
        const isSSRChecked = $(this).is(':checked');
        if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
            dataTable.column('ckin_desk_no:name').visible(isSSRChecked);
        }
    });
    $('#filterForm').on('submit', function (e) {
        e.preventDefault();


        
        if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
            dataTable.destroy();
        }

        
        initializeDataTable();

        
        $('#tableContainer').show();
        
    const isSSRChecked = $('#includeSSR').is(':checked');
    if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
        dataTable.column('ckin_desk_no:name').visible(isSSRChecked);
    }
    });

    $('#reset').on('click', function () {
        
        $('.multiselect').multiselect('deselectAll', false);
        $('#airport').multiselect('reset');
        $('#airline_id').multiselect('reset');
        $('#includeSSR').prop('checked', false);
        $('#fromDate').val('');
        $('#toDate').val('');
        $('#search').val('');
        $('#tableContainer').hide(); // Hide the table container
        if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
            dataTable.destroy();
        }
    });
});

    // $('#filterForm').on('submit', function(e) {
    //         e.preventDefault();

    //         if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
    //             dataTable.destroy();
    //         }

    //         initializeDataTable();
    //         $('#tableContainer').show();
    //     });
    //     // Reset Filters and Reload DataTable
    //     $('#reset').on('click', function() {
    //         $('.multiselect').multiselect('deselectAll', false); // Deselect all options
    //         $('#airport').val([]); // Clear selected values
    //         $('#airport').multiselect('refresh'); // Refresh the multiselect UI
    //         $('#airline_id').val('');
    //         $('#includeSSR').prop('checked', false);
    //         $('#fromDate').val('');
    //         $('#toDate').val('');
    //         $('#search').val('');
    //         $('#tableContainer').hide();

    //         if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
    //             dataTable.destroy();
    //         }
    //     });
    //     $('#generate').on('click', function () {
    //         var isSSRChecked = $('#includeSSR').is(':checked');


    //         table.column('ckin_desk_no:name').visible(isSSRChecked);
    //         // // Update the visibility of the CKIN Counters column
    //         // var ckinColumnIndex = table.column(':contains("No. of CKIN Counters")').index();
    //         // if (ckinColumnIndex !== undefined) {
    //         //     table.column(ckinColumnIndex).visible(isSSRChecked);
    //         // }

    //         // Reload the table data while respecting all filters
    //         table.ajax.reload();
    //     });
    //     // Reload DataTables on #generate button click
    //     $('#generate').on('click', function () {
    //         table.ajax.reload();
    //     });
    //     var table = $('#monthlyStaticsTable').DataTable();

    //     // // Custom search
    //     $('#search').on('keyup', function () {
    //         table.search(this.value).draw();
    //     });

    //     // Reset filter button functionality
    //     // $('#reset').on('click', function () {
    //     //     // Reload the page, which resets all filters and the table
    //     //     location.reload();
    //     // });

    // });


</script>
