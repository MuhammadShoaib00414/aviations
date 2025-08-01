<x-default-layout>
    @section('title')
        SLA Report
    @endsection
    <style>
        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }

        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(95, 95, 95, 0.6);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .plane-animation {
            width: 200px;
            height: 200px;
            background-image: url('/storage/uploads/sample/loader-blue.png');
            background-size: contain;
            background-repeat: no-repeat;
            animation: fly-plane 1s linear infinite;
            /* Faster speed (1s instead of 2s) */
        }

        @keyframes fly-plane {
            0% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(90deg);
                /* Negative values for anti-clockwise */
            }

            50% {
                transform: rotate(180deg);
            }

            75% {
                transform: rotate(270deg);
            }

            100% {
                transform: rotate(360deg);
                /* Full anti-clockwise rotation */
            }
        }
    </style>
    <div id="plane-loader" class="loader-overlay">
        <div class="plane-animation"></div>
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="secondStep">SLA Report</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col-2 me-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">SLA</label>
                    <select class="input rounded h-25px" id="service-select" name="service-select[]" multiple="multiple"
                        data-allow-clear="true" data-close-on-select="false" data-placeholder="Select Service">
                        @if (!empty($services))
                            <option value="select-all" class="department-option">Select All</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" class="service-option">{{ $service->abbr }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-lg-2 mt-4  ">
                    <label class="ms-2 mb-0">Department</label>
                    <select class="input rounded h-25px" id="department" name="department[]" multiple="multiple"
                        data-allow-clear="true" data-close-on-select="false" data-placeholder="Select Department">
                        <option value="select-all" class="department-option">Select All</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" class="department-option">
                                {{ $department->name }}</option>
                        @endforeach
                    </select>

                </div>
                <div class="col-lg-2 mt-4  ">
                    <label class="ms-2 mb-0">Station</label>
                    <select class="input rounded h-25px" id="station" name="station_id[]" data-close-on-select="false"
                        data-placeholder="Select Station" data-allow-clear="true" multiple="multiple">
                        <option value="select-all">Select All</option>
                        @foreach ($handling as $codes)
                            <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                data-iata="{{ $codes->iata_code }}">
                                {{ $codes->icao_code }} | {{ $codes->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col me-4 mt-4 ">
                    <label class="mb-0 w-60px ms-2">Airline</label>
                    <select autocomplete="off" class="input rounded" name="airlines_ids[]" data-close-on-select="false"
                        data-placeholder="Select Airline" data-allow-clear="true" id="airline_id" multiple="multiple">
                        <option value="select-all" class="airline-option">select all</option>
                        @foreach ($airlines as $airline)
                            <option value="{{ $airline->id }}" class="airline-option" data-icao="{{ $airline->icao }}"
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
                            <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                data-iata="{{ $codes->iata_code }}">
                                {{ $codes->icao_code }} | {{ $codes->iata_code }}
                            </option>
                        @endforeach
                    </select>

                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end ">
                    <button id="reset" type="button"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit" id="submitBtn"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                        Search <i class="fa-search fa-solid"> </i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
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

    <div class="data-table table-responsive" id="table-container">
        <table class="table dataTable no-footer mt-4 tableStandard" id="ServiceTable">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Staff</th>
                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Designation</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airline</th>
                    <th class="text-center align-middle text-nowrap px-5">Authorized Airport</th>
                </tr>
            </thead>
            <tbody>
                {{-- <tr>
                    <td class="">1</td>
                    <td class="">Ander Romaniaka</td>
                    <td class="">FRA</td>
                    <td class="">AY | FIN | Finnair</td>
                    <td class="">FRA | MUC
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Orge Mathew</td>
                    <td class="">HAM</td>
                    <td class="">BT | BTI |Air Baltic</td>
                    <td class="">FRA | HAM | MUC</td>
                </tr>
                <tr>
                    <td class="">3</td>
                    <td class="">Linea Keblucia</td>
                    <td class="">FRA</td>
                    <td class="">XR | CXI | Corendon Airlines</td>
                    <td class="">FRA</td>
                </tr>
                <tr>
                    <td class="">4</td>
                    <td class="">Carmelio Foller</td>
                    <td class="">MUC</td>
                    <td class="">U2 | EZY | EasyJet</td>
                    <td class="">FRA | HAM | MUC | STR</td>
                </tr> --}}
            </tbody>
        </table>
    </div>
    {{-- @push('scripts')
        <script>
            $(document).ready(function() {
                $('#service-select').select2();

                function FetchData() {
                    table = $('#ServiceTable').DataTable({
                        processing: true,
                        searching: true,
                        enableExport: true,
                        paging: true,
                        pageLength: 500,

                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        dom: 'lfrtip',
                        scrollX: true,
                        fixedHeader: true,
                        fixedColumns: {
                            leftColumns: 2,
                        },
                        ajax: {
                            url: "{{ route('hr.slaReportData') }}",
                            data: {
                                filter_status: 'Y',
                                service_id: $('#service-select').val(),
                                _token: $('meta[name="csrf-token"]').attr('content'),
                            },
                            type: "POST",
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "SLAReport",
                                filename: 'SLAReport_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "SLAReport"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "SLAReport",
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
                        columns: [{
                                data: 'DT_RowIndex',
                                searchable: false,
                                sortable: true,
                                // class: 'fw-bold'
                            },
                            {
                                data: 'staff',
                            },
                            {
                                data: 'station',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'airline',
                                class: 'text-nowrap text-start'
                            },
                            {
                                data: 'airport',
                                class: 'text-nowrap  text-start'
                            },
                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                        initComplete: function() {
                            const $tableWrapper = $('#ServiceTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        }

                    });

                    $('.exportCsv').on('click', function() {
                        table.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.exportExcel').on('click', function() {
                        table.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.exportPdf').on('click', function() {
                        table.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.copyToClipboard').on('click', function() {
                        table.button('.buttons-copy').trigger();
                    });

                }



                $('#submitBtn').on("click", function() {

                    if ($.fn.DataTable.isDataTable('#ServiceTable')) {
                        table.destroy();
                        $('#ServiceTable tbody').empty();
                    }


                    FetchData();

                })

                $('#reset').on("click", function() {

                    var table = $('#ServiceTable').DataTable();
                    $('#service-select').val('').trigger('change');

                    if ($.fn.DataTable.isDataTable('#ServiceTable')) {
                        table.destroy();
                        $('#ServiceTable tbody').empty();
                    }
                })

            })
        </script>
    @endpush --}}

    @push('scripts')
        <script>
            $(document).ready(function() {
                // Initialize Multiple Select Filter Here
                $('#station').select2({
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
                        return option.element.dataset.iata + ' | ' + option.element.dataset.icao;
                    }
                }


                $('#station').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });


                $('#station').on('change', function() {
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

                $('#department').select2({
                    dropdownAutoWidth: true,
                    closeOnSelect: false,
                    templateSelection: function(data) {
                        if (data.id === 'select-all') return data.text; // don't show × for select-all
                        return data.text;
                    }
                });

                $('#department').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);

                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#department').on('change', function() {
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

                    // Show count like "3 selected"
                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });


                $('#service-select').select2({
                    dropdownAutoWidth: true,
                    closeOnSelect: false,
                    templateSelection: function(data) {
                        if (data.id === 'select-all') return data.text; // don't show × for select-all
                        return data.text;
                    }
                });

                $('#service-select').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);

                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#service-select').on('change', function() {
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

                    // Show count like "3 selected"
                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next('span.select2').find('ul').html('');
                    }
                });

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

                function FetchData() {
                    document.getElementById('plane-loader').style.display = 'flex';
                    $.ajax({
                        url: "{{ route('hr.slaReportData') }}",
                        method: 'POST',
                        data: {
                            filter_status: 'Y',
                            department_id: $('#department').
                            val(),
                            station: $('#station').val(),
                            airline_id: $('#airline_id').val(),
                            airport_id: $('#airport').val(),
                            service_id: $('#service-select').val(),
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
                        beforeSend: function() {
                            $('#loader').show();
                        },
                        success: function(response) {

                            $('#table-container').html(response.html);
                            DataTable()

                            document.getElementById('plane-loader').style.display = 'none';

                        },

                        error: function(error) {
                            console.error("Error fetching data", error);
                            $('#loader').hide();
                        },
                        complete: function() {
                            $('#loader').hide();
                        }
                    });

                    let table;
                    function DataTable() {
                        table = $('#ServiceTable').DataTable({
                            reportName: "Export SLA Reports",
                            serverSide: false,
                            processing: true,
                            searching: true,
                            enableExport: true,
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
                                leftColumns: 3
                            },
                            buttons: [{
                                    extend: 'excelHtml5',
                                    title: () => "Airline Services",
                                    filename: 'SLA_Report_' + new Date().toISOString()
                                        .slice(0, 10),
                                    exportOptions: {
                                        columns: ':visible' // Export only visible columns
                                    }
                                },
                                {
                                    extend: 'csvHtml5',
                                    title: () => "SLA Reports",
                                    text: 'CSV',
                                },
                                {
                                    extend: 'pdfHtml5',
                                    title: () => "SLA Reports",
                                    orientation: 'landscape',
                                    pageSize: 'A2',
                                    customize: (doc) => {
                                        doc.pageMargins = [10, 10, 10,
                                            10
                                        ]; // Reduce margins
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
                            ordering: true,
                            order: [],
                            columnDefs: [{
                                    targets: 0,
                                    orderable: false
                                },
                                {
                                    targets: 4,
                                    orderable: true
                                },
                                {
                                    targets: '_all',
                                    orderable: true
                                }
                            ],
                            initComplete: function() {
                                const $tableWrapper = $('#ServiceTable').closest(
                                    '.dataTables_wrapper');
                                const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                    .first(); // Use first to avoid multiple matches
                                enableHorizontalScrollOnDrag($scrollBody);
                                // Add order event listener for the Airport column (index 4)

                            },
                        });
                    }

                    $('.exportCsv').on('click', function() {
                        table.button('.buttons-csv').trigger(); // Trigger CSV export
                    });

                    // Export to Excel
                    $('.exportExcel').on('click', function() {
                        table.button('.buttons-excel').trigger(); // Trigger Excel export
                    });

                    // Export to PDF
                    $('.exportPdf').on('click', function() {
                        table.button('.buttons-pdf').trigger(); // Trigger PDF export
                    });

                    // Trigger Copy to Clipboard
                    $('.copyToClipboard').on('click', function() {
                        table.button('.buttons-copy').trigger();
                    });

                }


                $('#submitBtn').on("click", function() {


                    FetchData();

                })

                $('#reset').on("click", function() {

                    var table = $('#ServiceTable').DataTable();
                    $('#service-select').val('').trigger('change');
                    $('#department').val('').trigger('change');
                    $('#station').val('').trigger('change');
                    $('#airport').val('').trigger('change');
                    $('#airline_id').val('').trigger('change');

                    if ($.fn.DataTable.isDataTable('#ServiceTable')) {
                        table.destroy();
                        $('#ServiceTable tbody').empty();
                    }

                    $('#table-container').
                    html(`
                        <table class="table dataTable no-footer mt-4 tableStandard" id="ServiceTable">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                    <th class="text-center align-middle text-nowrap px-5">Staff</th>
                                    <th class="text-center align-middle text-nowrap px-5">Station</th>
                                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                                    <th class="text-center align-middle text-nowrap px-5">Designation</th>
                                    <th class="text-center align-middle text-nowrap px-5">Authorized Airline</th>
                                    <th class="text-center align-middle text-nowrap px-5">Authorized Airport</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    `)
                })

            })
        </script>
    @endpush
</x-default-layout>
