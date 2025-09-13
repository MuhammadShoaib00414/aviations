<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
    @section('title')
        Monthly Statistics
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

        .select2-results__option {
            font-size: 12px
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }

        .table>thead {
            height: 25px !important;
        }
          #tableContainer .dataTables_length {
                padding-right: 1.25rem !important
            }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Operations</a></li>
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

                    <div class="col mx-4 mt-4 ">
                        <label class="my-0 ms-2">From</label>
                        <input value="{{ old('fromDate') }}" id="fromDate" name="fromDate"
                            class="datepicker  input  rounded h-25px">
                    </div>
                    <div class="col mx-4 mt-4   ">
                        <label class="my-0 ms-2">To </label>
                        <input value="{{ old('toDate') }}" id="toDate" name="toDate"
                            class="datepicker input  rounded h-25px" id="input4">
                    </div>
                    <div class="col mx-4 mt-4   ">
                        <div class=" d-flex align-items-center">
                            <input id="includeSSR" type="checkbox" class="h-15px w-17px mt-8">
                            <label class="bg-transparent fs-3 mt-4">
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
            <div class="d-flex justify-content-end exportBtns me-5">
                <button type="button" class="btn btn-primary btn-sm  w-95px" data-kt-menu-trigger="click"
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                            Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                            Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv">Export to
                            CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf">Export to
                            PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="errorMessage" style="display: none; color: red; margin-bottom: 10px;"></div>

    <div class="data-table table-responsive" id="tableContainer" style="display: none;">
        <table id="monthlyStaticsTable" class="table  dataTable mt-4 tableStandard">
            <thead class="h-20px">
                <tr>
                    <th rowspan="3" class="px-4 align-middle">Date</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">Station</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">DEP FLT No</th>
                    <th rowspan="3" class="px-4 align-middle">To</th>
                    <th rowspan="3" class="px-4 align-middle">STD</th>
                    <th rowspan="3" class="px-4 align-middle text-nowrap">ARR FLT No</th>
                    <th rowspan="3" class="px-4 align-middle ">From</th>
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
                return option.element.dataset.icao + ' | ' + option.element.dataset.iata; // Display ICAO | IATA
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
        }
    });

    $('#airline_id').on('change', function() {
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

    $(document).ready(function() {
        let dataTable;
        var includeSSR = $('#includeSSR').is(':checked');

        function initializeDataTable() {
            dataTable = $('#monthlyStaticsTable').DataTable({
                serverSide: false,
                ajax: {
                    url: '/Monthly-Statics-data', // API endpoint
                    type: 'GET',
                    data: function(d) {
                        d.airlines_ids = $('#airline_id').val(); // Ensure this is passed correctly
                        d.airport_iata_code = $('#airport')
                            .val(); // Ensure this is passed correctly
                        d.fromDate = $('#fromDate').val(); // Ensure this is passed correctly
                        d.toDate = $('#toDate').val(); // Ensure this is passed correctly
                        d.includeSSR = $('#includeSSR').is(':checked') ? 1 :
                            0; // Ensure this is passed correctly
                        $('#errorMessage').hide();

                    },
                    error: function(xhr, error, thrown) {
                        const response = xhr.responseJSON;
                        if (response && response.error) {
                            $('#errorMessage').text(response.message).show();
                            $('#tableContainer').hide();
                        } else {
                            $('#errorMessage').text('An unexpected error occurred.').show();
                        }
                        console.log('Error:', xhr
                            .responseText);
                    }
                },
                initComplete: function() {
                    const $tableWrapper = $('#monthlyStaticsTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Monthly-Statics",
                        filename: 'Monthly-Statics_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Monthly-Statics"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Monthly-Statics",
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
                    leftColumns: 2,
                },

                columns: [{
                        data: 'flight_datetime',
                        name: 'flight_datetime'
                    }, // Date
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

                    }, // STD
                    {
                        data: 'fo',
                        name: 'fo'
                    }, // ARR FLT No
                    {
                        data: 'arrival_airport_code',
                        name: 'arrival_airport_code'
                    }, // FROM
                    {
                        data: 'statime',
                        name: 'statime',

                    }, // STA
                    {
                        data: 'ACR',
                        name: 'ACR'
                    }, // A/C Reg
                    {
                        data: 'aircraft_type',
                        name: 'aircraft_type'
                    }, // A/C Type
                    {
                        data: 'atatime',
                        name: 'atatime',

                    }, // ATA
                    {
                        data: 'atd',
                        name: 'atd',

                    }, // ATD
                    {
                        data: 'delay_type',
                        render: function(data, type, row) {
                            if (data) {
                                return ` <span class="text-danger"">${row.delay_type} ${row.delay_code} </span>`;
                            }
                            return data || '';
                        },
                        name: 'delay_type'
                    }, // DL Code - Code
                    {
                        data: 'delay_time_combined',
                        name: 'delay_time',
                        render: function(data, type, row) {
                            if (data && data.length === 4) {
                                return `${data.substring(0, 2)}:${data.substring(2, 4)}`; // Format to 00:28
                            }
                            return data || '';
                        },
                    }, // DL Code - Time
                    {
                        data: 'total_pax_In',
                        name: 'pax_y_actual'
                    }, // PAX - IN
                    {
                        data: 'pax_inf_fo',
                        name: 'pax_inf_actual'
                    }, // PAX - INF
                    {
                        data: 'total_pax_out',
                        name: 'pax_mvt_total'
                    }, // PAX - OUT
                    {
                        data: 'pax_inf_actual',
                        name: 'pax_mvt_inf'
                    }, // PAX - INF
                    {
                        data: 'baggage_pcs_in',
                        name: 'baggage_pcs'
                    }, // Baggage IN - PCs
                    {
                        data: 'baggage_in',
                        name: 'baggage'
                    }, // Baggage IN - Wt
                    {
                        data: 'baggage_pcs',
                        name: 'baggage_pcs'
                    }, // Baggage OUT - PCs
                    {
                        data: 'baggage',
                        name: 'baggage'
                    },
                    {
                        data: 'cargo_pcs_in',
                        name: 'cargo_pcs'
                    }, // Cargo IN - PCs
                    {
                        data: 'cargo_in',
                        name: 'cargo'
                    }, // Cargo IN - Wt
                    {
                        data: 'cargo_pcs',
                        name: 'cargo_pcs'
                    },
                    {
                        data: 'cargo',
                        name: 'cargo'
                    },
                    {
                        data: 'No_Of_Ckin',
                        name: 'ckin_desk_no',
                        visible: false
                    },

                    // No. of CKIN Counters

                ],
                order: [
                    [0, 'desc']
                ],
            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                dataTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                dataTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                dataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                dataTable.button('.buttons-copy').trigger();
            });
        }
        $('#includeSSR').on('change', function() {
            const isSSRChecked = $(this).is(':checked');
            if ($.fn.DataTable.isDataTable('#monthlyStaticsTable')) {
                dataTable.column('ckin_desk_no:name').visible(isSSRChecked);
            }
        });
        $('#filterForm').on('submit', function(e) {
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

        $('#reset').on('click', function() {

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
