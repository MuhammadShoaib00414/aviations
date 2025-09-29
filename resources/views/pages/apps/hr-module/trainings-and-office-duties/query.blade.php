<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<form id="queryDataForm">
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">

                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Airport</label>
                    <div class="input-group">
                        <select class="input rounded h-25px" id="airport_field_id" name="airport_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airport" data-allow-clear="true"
                            multiple="multiple">
                            <option value="select-all">Select All</option>
                            @foreach ($handling_airlines as $codes)
                                <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"
                                    data-iata="{{ $codes->iata_code }}">
                                    {{ $codes->iata_code }} | {{ $codes->icao_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Staff</label>
                    <div class="input-group">
                        <select name="staff_ids[]" id="staff_field_id" data-close-on-select="false"
                            data-allow-clear="true" multiple="multiple" class="input rounded h-25px "
                            data-placeholder="Select Staff">
                            <option value="select-all">Select All</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                </option>
                            @endforeach
                        </select>

                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Condition</label>
                    <div class="input-group d-flex">
                        <select name="condition_ids[]" id="condition_field_id" data-close-on-select="false"
                            data-allow-clear="true" multiple="multiple" class="input rounded h-25px "
                            data-placeholder="Select Condition">
                            <option value="select-all">Select All</option>
                            @foreach ($conditions as $condition)
                                <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">SLA</label>
                    <div class="input-group">
                        <select name="sla_ids[]" id="sla_field_id" data-close-on-select="false" data-allow-clear="true"
                            multiple="multiple" class="input rounded h-25px " data-placeholder="Select SLA">
                            <option value="select-all">Select All</option>
                            @foreach ($sla as $service)
                                <option value="{{ $service->id }}">{{ $service->abbr }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Airline</label>
                    <div class="input-group">
                        <select autocomplete="off" class="input rounded" name="airline_ids[]"
                            data-close-on-select="false" data-placeholder="Select Airline" data-allow-clear="true"
                            id="airline_field_id" multiple="multiple">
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
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Shift</label>
                    <div class="input-group">
                        <select name="shift_ids[]" id="shift_field_id" data-close-on-select="false"
                            data-allow-clear="true" multiple="multiple" class="input rounded h-25px "
                            data-placeholder="Select Shift">
                            <option value="select-all">Select All</option>
                            @foreach ($shifts as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                            @endforeach

                        </select>

                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0">Roster Type</label>
                    <div class="input-group">
                        <select name="roster_type_id[]" id="roster_type_id" class="input rounded h-25px"
                            data-placeholder="Select Roster Type">
                            <option value="all">All</option>
                            <option value="2">Office Duties</option>
                            <option value="1">Operational Duties</option>
                        </select>
                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">Start Date</label>
                    <div class="input-group">
                        <input id="startTime" name="text" autocomplete="off"
                            class="input rounded h-25px dmyDatepicker" value="">
                    </div>
                </div>
                <div class="col mt-3 px-2">
                    <label class="ps-2 mb-0 w-75px">End Date</label>
                    <div class="input-group">
                        <input id="endTime" name="text" autocomplete="off"
                            class="input rounded h-25px dmyDatepicker" value="">
                    </div>
                </div>

            </div>
        </div>
        <div class="card-footer p-3">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-0">
                    <button type="submit"
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4"
                        fdprocessedid="vg8z6f">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="button"
                        class="submitButton h-30px d-flex justify-content-between align-items-center w-95px"
                        id="searchBtn">
                        Search <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>


<div class="row mt-2">
    <div class="col mt-1 ">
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
<div class="table-responsive">
    <table class="table mt-1 tableStandard" id="queryTable">
        <thead class="text-center h-20px">
            <tr>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">No.</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Staff</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Station</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Condition</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Shift</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Airline</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Service</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Note</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">PLN-Start Date Time</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">ACT-Start Date Time</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">PLN-Release Date Time</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">ACT-Release Date Time</th>
                <th class="px-5 align-middle text-center" colspan="2">Created</th>
                <th class="px-5 align-middle text-center" colspan="2">Updated</th>
                <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">Actions</th>
            </tr>
            <tr>
                <th class="px-5">User
                </th>
                <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                </th>
                <th class="px-5">User
                </th>
                <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                </th>

            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>





<div class="modal fade" id="EditQuery" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit Duty
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="modelFormData">
                <div class="modal-body py-2">
                    <div class="row">
                        <input type="hidden" id="query_id" value="">
                        <!-- Other input fields as in your HTML -->
                        <div class="col-sm-12 d-flex mt-5">
                            <label class="w-175px">Staff</label>
                            <div class="input-group">
                                <input id="staff_id" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <!-- Condition Multi-select -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Condition</label>
                            <select name="condition_ids" id="conditions_id" class=" input rounded h-25px">
                            </select>
                        </div>
                        <!-- SLA Multi-select -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">SLA</label>
                            <select name="sla_ids" id="slas_id" class="input rounded h-25px">
                            </select>
                        </div>
                        <!-- Airline Multi-select -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Airline</label>
                            <select name="airline_ids" id="airlines_id" class=" input rounded h-25px">
                            </select>
                        </div>
                        <!-- Shift Select -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Shift</label>
                            <select name="shift_ids" id="shift_ids" class="shift_field_id input rounded h-25px">
                            </select>
                        </div>
                        <!-- Start and End Time Inputs -->
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">Start</label>
                            <div class="input-group">
                                <input id="start_time" type="text" autocomplete="off"
                                    class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class="w-175px">End</label>
                            <div class="input-group">
                                <input id="end_time" type="text" autocomplete="off"
                                    class="input rounded datetimepicker-input" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button type="submit" id="submitEdit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#roster_type_id').select2({
                placeholder: "SELECT",
                allowClear: true,
            });
        });
        $('#airline_field_id').select2({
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

        $('#airline_field_id').on('select2:select', function(e) {
            const selectedValue = e.params.data.id;
            const $select = $(this);
            if (selectedValue === "select-all") {
                $select.find('option').not(':selected').not('[value="select-all"]').prop('selected', true);
                $select.trigger('change');
                $select.select2("close");
                console.log(selectedValue)
            }
        });

        $('#airline_field_id').on('change', function() {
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


        const selectFields = [
            '#airport_field_id',
            '#staff_field_id',
            '#condition_field_id',
            '#sla_field_id',
            '#shift_field_id'
        ];

        // Initialize Select2
        selectFields.forEach(fieldId => {
            const options = {
                dropdownAutoWidth: true,
                closeOnSelect: false
            };

            // Only for airport: use templates
            if (fieldId === '#airport_field_id') {
                options.templateResult = formatAirportOption;
                options.templateSelection = formatAirportSelection;
            }

            $(fieldId).select2(options);
        });

        // Handle select-all logic
        selectFields.forEach(fieldId => {
            $(fieldId).on('select2:select', function(e) {
                const selectedValue = e.params.data.id;
                const $select = $(this);

                if (selectedValue === "select-all") {
                    $select.find('option')
                        .not(':selected')
                        .not('[value="select-all"]')
                        .prop('selected', true);
                    $select.trigger('change');
                    $select.select2("close");
                }
            });

            $(fieldId).on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.val()?.length || 0;
                const allSelected = selectedOptions === allOptions.length;

                $select.find('option[value="select-all"]')
                    .prop('selected', allSelected)
                    .text(allSelected ? "Unselect All" : "Select All");

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                }
            });
        });

        // Custom formatting for airport options
        function formatAirportOption(option) {
            if (!option.id) return option.text;

            if (option.text === "Select All") {
                return $('<div class="airport-option">Select All</div>');
            } else {
                return $(`
            <div class="airport-option">
                <span class="airport-option-iata">${option.element.dataset.iata || ' '}</span> |
                <span class="airport-option-icao">${option.element.dataset.icao}</span>
            </div>
        `);
            }
        }

        function formatAirportSelection(option) {
            if (!option.id) return option.text;

            return option.text === "Select All" ?
                "Select All" :
                `${option.element.dataset.iata} | ${option.element.dataset.icao}`;
        }

        // var queryDataTable = $('#queryTable').DataTable({});
        $(document).on('click', '#searchBtn', function() {
            const staff_field_id = $('#staff_field_id').val();
            const condition_field_id = $('#condition_field_id').val();
            const sla_field_id = $('#sla_field_id').val();
            const airport_field_id = $('#airport_field_id').val();
            const airline_field_id = $('#airline_field_id').val();
            const shift_field_id = $('#shift_field_id').val();
            const start = $('#startTime').val();
            const end = $('#endTime').val();
            const roster_type_id = $('#roster_type_id').val();

            $.ajax({
                url: '{{ url('querySearchReport') }}',
                type: 'get',
                data: {
                    staff_id: staff_field_id,
                    condition_id: condition_field_id,
                    sla_id: sla_field_id,
                    airport_id: airport_field_id,
                    airline_id: airline_field_id,
                    shift_id: shift_field_id,
                    start: start,
                    end: end,
                    roster_type_id: roster_type_id,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if ($.fn.DataTable.isDataTable('#queryTable')) {
                        $('#queryTable').DataTable().clear().destroy();
                    }

                    queryDataTable = $('#queryTable').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        fixedHeader: true,
                        scrollX: true,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],
                        initComplete: function() {
                            const $tableWrapper = $('#queryTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first();
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        dom: 'lfrtip',
                        fixedColumns: {
                            leftColumns: 3
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "Office-Duties",
                                filename: 'Office-Duties_' + new Date().toISOString()
                                    .slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "Office-Duties"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "Office-Duties",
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
                        data: response.data,
                        columns: [{
                                data: null,
                                orderable: false,
                                searchable: false,
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            {
                                data: 'staff',
                                name: 'staff'
                            },
                            {
                                data: 'station',
                                name: 'station'
                            },
                            {
                                data: 'condition',
                                name: 'condition'
                            },
                            {
                                data: 'shift',
                                name: 'shift'
                            },
                            {
                                data: 'airline',
                                name: 'airline'
                            },
                            {
                                data: 'service',
                                name: 'service'
                            },
                            {
                                data: 'note',
                                name: 'note'
                            },
                            {
                                data: 'time_in',
                                name: 'time_in'
                            },
                            {
                                data: 'actual_time_in',
                                name: 'actual_time_in'
                            },
                            {
                                data: 'time_out',
                                name: 'time_out'
                            },
                            {
                                data: 'actual_time_out',
                                name: 'actual_time_out'
                            },
                            {
                                data: 'created_by',
                                name: 'created_by'
                            },
                            {
                                data: 'created_at',
                                name: 'created_at'
                            },

                            {
                                data: 'updated_by',
                                name: 'updated_by'
                            },
                            {
                                data: 'updated_at',
                                name: 'updated_at'
                            },

                            {
                                data: null,
                                render: function(data, type, row) {
                                    let buttons = [];

                                    // Edit button
                                    @can('Query Edit')
                                        buttons.push(
                                            `<button class="editBtn editQueryModel w-45px" data-bs-toggle="modal" data-id="${row.id}">Edit</button>`
                                        );
                                    @endcan

                                    // Delete button
                                    @can('Query Delete')
                                        buttons.push(
                                            `<button class="deleteBtn delQueryData w-45px" data-id="${row.id}">Delete</button>`
                                        );
                                    @endcan

                                    // Apply rounded classes dynamically
                                    if (buttons.length === 1) {
                                        buttons[0] = buttons[0].replace('w-45px',
                                            'w-45px rounded');
                                    } else if (buttons.length === 2) {
                                        buttons[0] = buttons[0].replace('w-45px',
                                            'w-45px rounded-start');
                                        buttons[1] = buttons[1].replace('w-45px',
                                            'w-45px rounded-end');
                                    }

                                    return `<div class="btn-group btn-group-sm">${buttons.join('')}</div>`;
                                }
                            }

                        ],
                        "order": [],
                        "columnDefs": [{
                            "orderable": true, // Columns sortable hain
                            "sorting": false, // Initial state me sorting off
                        }],
                        drawCallback: function(settings) {
                            var table = this.api();
                            table.column(0, {
                                order: 'applied'
                            }).nodes().each(function(cell, i) {
                                cell.innerHTML = i + 1;
                            });
                        }
                    });
                },
                error: function(xhr) {
                    alert('An error occurred: ' + xhr.responseText);
                }
            });
            // Export to CSV
            $('.exportCsv').on('click', function() {
                queryDataTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                queryDataTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                queryDataTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                queryDataTable.button('.buttons-copy').trigger();
            });
        });


        // Edit Model Data
        $(document).on('click', '.editQueryModel', function() {
            const id = $(this).data('id');

            $.ajax({
                url: `/query/${id}/edit`, // Endpoint to fetch data
                method: 'GET',
                success: function(data) {
                    $('#EditQuery').modal('show'); // Open the modal

                    $('#query_id').val(data.id);
                    $('#staff_id').val(data.staff);

                    // Populate select fields with options from the server
                    $('#conditions_id').empty().append(
                        data.conditions.map(cond =>
                            `<option value="${cond.id}">${cond.name}</option>`)
                    ).val(data.condition_ids).trigger('change');
                    $('#conditions_id').select2();

                    $('#slas_id').empty().append(
                        data.slas.map(sla => `<option value="${sla.id}">${sla.abbr}</option>`)
                    ).val(data.sla_ids).trigger('change');
                    $('#slas_id').select2();

                    $('#airlines_id').empty().append(
                        data.airlines.map(airline =>
                            `<option data-icao="${airline.icao}" data-iata="${airline.iata}"  value="${airline.id}">${airline.iata} | ${airline.icao}</option>`
                        )
                    ).val(data.airline_ids).trigger('change');

                    $('#airlines_id').select2({
                        templateResult: formatOption, // Customize option appearance
                        templateSelection: formatSelection // Customize selected item
                    });

                    function formatOption(option) {
                        if (!option.id) return option.text; // For placeholder
                        const iata = $(option.element).data('iata');
                        const icao = $(option.element).data('icao');


                        return $(
                            `<div style="display: grid; grid-template-columns: 18px 5px 18px 5px 2fr; gap: 4px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>

                </div>`
                        );
                    }
                    // Format the selected option
                    function formatSelection(option) {
                        if (!option.id) return option.text; // For placeholder
                        const iata = $(option.element).data('iata');
                        const icao = $(option.element).data('icao');


                        return `${iata} | ${icao}`;
                    }

                    $('#shift_ids').empty().append(
                        data.shifts.map(shift =>
                            `<option value="${shift.id}">${shift.shift_name}</option>`)
                    ).val(data.shift_ids);
                    $('#shift_ids').select2();

                    $('#start_time').val(data.start);
                    console.log(data.start);
                    $('#end_time').val(data.end);

                    // const modalElement = document.getElementById('EditQuery');
                    // const modalInstance = new bootstrap.Modal(modalElement, {
                    //     backdrop: 'static', // or true/false
                    //     keyboard: true
                    // });
                    // modalInstance.show();
                },
                error: function() {
                    alert('Failed to load data. Please try again.');
                }
            });
        });

        // Update Model Data
        $(document).on('click', '#submitEdit', function(e) {
            e.preventDefault();

            const id = $('#query_id').val();

            // Collect the form data
            const formData = {
                id: id,
                staff: $('#staff_id').val(),
                condition_id: $('#conditions_id').val(),
                sla_id: $('#slas_id').val(),
                airline_id: $('#airlines_id').val(),
                shift_id: $('#shift_ids').val(),
                start: $('#start_time').val(),
                end: $('#end_time').val(),
            };

            // Send the data via Ajax to the update route
            $.ajax({
                url: `/query/${id}`,
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#flash-message-container').html(response.flasher);
                    $('#EditQuery').modal('hide'); // Open the modal

                    // const modalInstance = bootstrap.Modal.getInstance(document.getElementById(
                    //     'EditQuery'));
                    // modalInstance.hide();
                    // $('.modal-backdrop').remove();
                    // $('body').removeClass('modal-open');
                    $("#searchBtn").click();
                },
                error: function() {
                    alert('Failed to update data. Please try again.');
                }
            });
        });

        // Delete Data
        $(document).on('click', '.delQueryData', function() {
            const id = $(this).data('id');

            if (confirm('Are you sure you want to delete this record?')) {

                $.ajax({
                    url: `/query-delete/${id}`, // URL for delete action
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // CSRF token for security
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        $("#searchBtn").click();
                    },
                    error: function() {
                        alert('Failed to delete data. Please try again.');
                    }
                });
            }
        });
    </script>
@endpush
