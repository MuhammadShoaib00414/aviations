<style>
    label {
        display: inline-block;
        max-width: 100%;
        margin-bottom: 5px;
        margin-top: 0.15rem;
        font-weight: 500;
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
</style>
<div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
    <div class="card my-2">
        @if ($mode === 'edit')
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col mx-4 mt-4  ">
                        <label class="mb-0 w-60px">Airport</label>

                        <select class="input rounded h-25px multiselect" name="airport_id[]" id="airport_field" multiple>
                            {{-- <option value="" disabled>Select Airport</option> --}}
                            @forelse($airport1 as $airport)
                                <option value="{{ $airport->iata_code }}">
                                    {{ $airport->iata_code }} | {{ $airport->icao_code }}
                            </option> @empty
                                <option value="" disabled>No airports available</option>
                            @endforelse
                        </select>
                    </div>
                    <div class="col mx-4 mt-4 ">
                        <div>
                            <label class=" fs-7 my-0 ms-2">From</label>
                        </div>
                        <div class="d-flex">
                            <input id="fromDate" class="datepicker input rounded h-25px ms-2" name="fromDate">
                        </div>
                    </div>
                    <div class="col mx-4 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input id="toDate" class="datepicker input  rounded h-25px" name="toDate">
                    </div>
                    <div class="col mx-4 mt-4  ">

                    </div>
                    <div class="col mx-4 mt-4  ">

                    </div>
                </div>
            </div>

            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-lg-6 col-sm-6 ps-lg-8">
                        <a href="{{ route('admin.fhr-settings', request('id')) }}"
                            class=" submitButton submitButton-info w-90px pt-3 me-0 ps-3">FHR Setting</a>
                    </div>
                    <div class="col-lg-6 col-sm-6 ">
                        <div class="d-flex justify-content-end pe-2 ">
                            <button type="submit" id="reset_fhr"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5"
                                fdprocessedid="fqx5rw">
                                Reset
                                <i class="fa-refresh  fa-solid"></i> </button>
                            <button type="submit" id="generate_fhr"
                                class="submitButton h-30px d-flex justify-content-between align-items-center ms-0 w-95px"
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
<div class="row mt-2">
    <div class="col-12 mt-1">
        <div class="d-flex justify-content-end exportBtns">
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

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="airlineFHRTable">
        <thead class="text-center">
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
                <th class="px-5">Code</th>
                <th class="px-5">Time</th>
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
@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

    <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            // 'use strict';

            jQuery('#from_date, #to_date').datetimepicker({
                format: 'Y-m-d',
                timepicker: true
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            var fhrTable;

            function initializeFHRDataTable() {
                if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }

                fhrTable = $('#airlineFHRTable').DataTable({
                    processing: true,
                    serverSide: false,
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
                        },
                    },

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
                            render: function(data, type, row) {
                                return new Date(data).toLocaleTimeString('en-GB', {
                                    hour: '2-digit',
                                    minute: '2-digit'
                                });
                            }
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
                            render: function(data, type, row) {
                                return new Date(data).toLocaleTimeString('en-GB', {
                                    hour: '2-digit',
                                    minute: '2-digit'
                                });
                            }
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
                            render: function(data, type, row) {
                                return data ? new Date(data).toLocaleTimeString('en-GB', {
                                    hour: '2-digit',
                                    minute: '2-digit'
                                }) : '';
                            }
                        },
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
                        {
                            data: 'delay_type',
                            render: function(data, type, row) {
                                if (data) {
                                    return `${row.delay_type} ${row.delay_code}`;
                                }
                                return data || ' ';
                            },
                            name: 'delay_type'
                        },
                        {
                            data: 'delay_time',
                            name: 'delay_time',
                            render: function(data, type, row) {
                                if (data && data.length === 4) {
                                    return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                                }
                                return data || ' '; // Return original value or fallback
                            },
                        },
                        {
                            data: 'pax_y_actual',
                            name: 'pax_y_actual'
                        },
                        {
                            data: 'pax_inf_actual',
                            name: 'pax_inf_actual'
                        },
                        {
                            data: 'pax_mvt_total',
                            name: 'pax_mvt_total'
                        }, // PAX - OUT
                        {
                            data: 'pax_mvt_inf',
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
                });
            }

            // generate_fhr
            $(document).on('click', '#generate_fhr', function() {
                    if ($.fn.DataTable.isDataTable('#airlineFHRTable')) {
                    $('#airlineFHRTable').DataTable().destroy();
                }
                initializeFHRDataTable();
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
                $('#airport_field').multiselect('reset');
                $('#fromDate').val('');
                $('#toDate').val('');
                fhrTable.ajax.reload();
            });

            
            $('#airlineFhrSearch').on('keyup', function() {
                fhrTable.search($('#airlineFhrSearch').val()).draw();
            });
        });
    </script>
@endpush
