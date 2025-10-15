<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        FHR
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page" class="w-200px">Email Notification</a></li>
                <li><a href="#">FHR</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-2 align-items-center">
        <div class="add-button col-lg-3  text-md-start">
            @can('FHR Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium" data-bs-toggle="modal"
                    data-bs-target="#createFhr" fdprocessedid="3g0xk">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New FHR
                </button>
            @endcan

        </div>
        <div class="col mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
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
    <div class="data-table table-responsive">
        <table class="table dataTable mt-4 tableStandard" id="fhr-table">
            <thead class="h-20px">
                <tr>
                    <th class="text-nowrap align-middle px-5" rowspan="2">No</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Name</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Airline</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Email Address</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">ATD (+mins)</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Disabled</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Notes</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Created</th>
                    <th class="text-nowrap align-middle px-5" colspan="2">Update</th>
                    <th class="text-nowrap align-middle px-5" rowspan="2">Actions</th>
                <tr>
                    <th class="px-5">User</th>
                    <th class="px-5">Time</th>
                    <th class="px-5">User</th>
                    <th class="px-5">Time</th>
                </tr>
                </tr>
            </thead>
        </table>
    </div>
    <div class="modal fade" id="createFhr" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modal-title">Add FHR</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="fhr-form">
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="fhr_id" id="fhr_id">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="name" id="fhr_name"
                                        autocomplete="off" class="input rounded " value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="airline_id"
                                        id="airline_id">
                                        <option value="">Select Airline</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-icao="{{ $airline->icao }}"
                                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"
                                                data-name="{{ $airline->name }}">
                                                {{ empty($airline->iata) ? ' ' : $airline->iata }} |
                                                {{ $airline->icao }} | {{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-90px mb-0">Station</label>
                                <label class="mb-0">Recipients Email List (Separate Emails With Semicolon
                                    ';')</label>
                            </div>
                            @foreach ($handling_airports as $airport)
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-115px">{{ $airport->iata_code }}</label>
                                    <div class="input-group">
                                        <textarea name="airpot_ids[][{{ $airport->id }}]" id="{{ strtolower($airport->iata_code) }}_emails"
                                            autocomplete="off" class="input rounded email-validation" rows="1"></textarea>
                                        <span class="text-danger error-message"
                                            style="display: none; font-size: 14px;">Invalid email
                                            format!</span>
                                    </div>
                                </div>
                            @endforeach


                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">ATD (+mins)</label>
                                <div class="input-group">
                                    <input type="number" name="atd_minutes" id="atd_minutes" class="input rounded"
                                        value="0">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-115px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" id="notes" autocomplete="off" class="input rounded"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-115px">Disabled</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox"
                                            name="disabled" role="switch" id="disabled">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="editFhr" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="modal-title">Edit FHR</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="edit_fhr_form">
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="fhr_id" id="edit_fhr_id">
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="name" id="edit_fhr_name"
                                        autocomplete="off" class="input rounded " value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">Airline</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="airline_id"
                                        id="edit_airline_id">
                                        <option value="">Select Airline</option>
                                        @foreach ($airlines as $airline)
                                            <option value="{{ $airline->id }}" data-icao="{{ $airline->icao }}"
                                                data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"
                                                data-name="{{ $airline->name }}">
                                                {{ empty($airline->iata) ? ' ' : $airline->iata }} |
                                                {{ $airline->icao }} | {{ $airline->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-90px mb-0">Station</label>
                                <label class="mb-0">Recipients Email List (Separate Emails With Semicolon
                                    ';')</label>
                            </div>
                            @foreach ($edit_handling_airports as $airport)
                                <div class="col-sm-12 d-flex mt-7">
                                    <label class="w-115px">{{ $airport->iata_code }}</label>
                                    <div class="input-group">
                                        <textarea {{ !in_array($airport->id, $AuthEmployeeAirportIds) ? 'readonly' : '' }}
                                            name="airpot_ids[][{{ $airport->id }}]" id="edit_{{ strtolower($airport->iata_code) }}_emails"
                                            autocomplete="off" class="input rounded email-validation" rows="1"></textarea>
                                        <span class="text-danger error-message"
                                            style="display: none; font-size: 14px;">Invalid email
                                            format!</span>
                                    </div>
                                </div>
                            @endforeach


                            <div class="col-sm-12 d-flex mt-7">
                                <label class="w-115px">ATD (+mins)</label>
                                <div class="input-group">
                                    <input type="number" name="atd_minutes" id="edit_atd_minutes"
                                        class="input rounded" value="0">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-115px">Notes</label>
                                <div class="input-group">
                                    <textarea name="notes" id="edit_notes" autocomplete="off" class="input rounded"></textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-7">
                                <label class=" w-115px">Disabled</label>
                                <div class="input-group">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input border-dark border-opacity-50" type="checkbox"
                                            name="disabled" role="switch" id="edit_disabled">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#airline_id').select2({
                    dropdownParent: $('#createFhr'),
                    dropdownAutoWidth: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption,
                });

                function formatAirlineOption(option) {
                    if (!option.id) {
                        return option.text;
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
                    }
                });

                $('#airline_id').on('change', function() {
                    const $select = $(this);
                    const numSelected = $select.select2('data').length;
                    const allSelected = $select.find('option').not('[value="select-all"]').length ===
                        numSelected - 1;
                    $select.find('option[value="select-all"]').prop('selected', allSelected);
                    if (numSelected > 0) {
                        $select.next('span.select2').find('ul').html(function() {
                            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                        });
                    }
                });

                $('#edit_airline_id').select2({
                    dropdownParent: $('#editFhr'),
                    dropdownAutoWidth: true,
                    templateResult: formatAirlineOption,
                    templateSelection: formatAirlineOption,
                });

                function formatAirlineOption(option) {
                    if (!option.id) {
                        return option.text;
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

                $('#edit_airline_id').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#edit_airline_id').on('change', function() {
                    const $select = $(this);
                    const numSelected = $select.select2('data').length;
                    const allSelected = $select.find('option').not('[value="select-all"]').length ===
                        numSelected - 1;
                    $select.find('option[value="select-all"]').prop('selected', allSelected);
                    if (numSelected > 0) {
                        $select.next('span.select2').find('ul').html(function() {
                            return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                        });
                    }
                });

            });



            $(document).ready(function() {
                // Initialize DataTable
                var table = $('#fhr-table').DataTable({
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
                        leftColumns: 3,
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Email-Notification-FHR",
                            filename: 'Email-Notification-FHR_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Email-Notification-FHR"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Email-Notification-FHR",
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
                    ajax: "{{ route('admin.FHR.index') }}",

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'airline_logo',
                            name: 'airline_id',
                            orderable: false
                        },
                        {
                            data: 'emails',
                            name: 'emails',
                            orderable: false
                        },
                        {
                            data: 'atd_minutes',
                            name: 'atd_minutes'
                        },
                        {
                            data: 'disabled_icon',
                            name: 'disabled',
                            orderable: false
                        },
                        {
                            data: 'notes',
                            name: 'notes'
                        },
                        {
                            data: 'creator.name',
                            name: 'creator.name',
                            defaultContent: ''
                        },
                        {
                            data: 'created_at_formatted',
                            name: 'created_at',
                            defaultContent: ''
                        },
                        {
                            data: 'updater.name',
                            name: 'updater.name',
                            defaultContent: ''
                        },
                        {
                            data: 'updated_at_formatted',
                            name: 'updated_at',
                            defaultContent: ''
                        },

                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    "order": [],
                    "columnDefs": [{
                        "orderable": true, // Columns sortable hain
                        "sorting": false, // Initial state me sorting off
                    }],
                    initComplete: function() {
                        const $tableWrapper = $('#fhr-table').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
                table.on('draw.dt', function() {
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                        '[data-bs-toggle="tooltip"]'));
                    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                });
                // Export to CSV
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
                // Search functionality
                $('#handlingAirportSearch').on('keyup', function() {
                    table.search($(this).val()).draw();
                });

                // Form submission for creating/updating FHR
                $('#fhr-form').on('submit', function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize() + '&_token=' + '{{ csrf_token() }}';

                    var fhrId = $('#fhr_id').val();
                    var url = "{{ route('admin.FHR.store') }}";
                    var method = 'POST';
                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#createFhr').modal('hide');
                                $('#airline_id').val(null).trigger('change');
                                $('#fhr-form')[0].reset();
                                table.ajax.reload();
                                $('#flash-message-container').html(response.flasher);

                                // toastr.success(response.message);
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                var errors = xhr.responseJSON.errors;
                                $.each(errors, function(key, value) {
                                    toastr.error(value[0]);
                                });
                            } else {
                                toastr.error('Something went wrong. Please try again.');
                            }
                        }
                    });
                });

                $('#edit_fhr_form').on('submit', function(e) {
                    e.preventDefault();
                    var formData = $(this).serialize() + '&_token=' + '{{ csrf_token() }}';

                    var fhrId = $('#edit_fhr_id').val();
                    var url = "{{ route('admin.FHR.update', ':id') }}".replace(':id', fhrId);
                    var method = 'PUT';
                    $.ajax({
                        url: url,
                        method: method,
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                $('#editFhr').modal('hide');
                                table.ajax.reload();
                                $('#flash-message-container').html(response.flasher);

                                // toastr.success(response.message);
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                var errors = xhr.responseJSON.errors;
                                $.each(errors, function(key, value) {
                                    toastr.error(value[0]);
                                });
                            } else {
                                toastr.error('Something went wrong. Please try again.');
                            }
                        }
                    });
                });

                // Edit FHR
                $(document).on('click', '.editBtn', function(e) {
                    e.preventDefault(); // Prevent any default action

                    console.log('Edit button clicked');
                    var fhrId = $(this).data('id');
                    console.log('FHR ID:', fhrId);

                    if (!fhrId) {
                        console.error('No data-id found on edit button');
                        toastr.error('Could not find record ID. Please refresh the page and try again.');
                        return;
                    }

                    $('#modal-title').text('Edit FHR');

                    // Show modal first to improve user experience

                    // Now fetch the data
                    $.ajax({
                        url: "{{ route('admin.FHR.show', ':id') }}".replace(':id', fhrId),
                        method: 'GET',
                        beforeSend: function() {
                            console.log('Making AJAX request to:',
                                "{{ route('admin.FHR.show', ':id') }}".replace(':id', fhrId));
                        },
                        success: function(response) {
                            console.log('Response received:', response);

                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);

                                var fhr = response.data;
                                $('#edit_fhr_id').val(fhr.id);
                                $('#edit_fhr_name').val(fhr.name);
                                $('#edit_airline_id').val(fhr.airline_id).trigger('change');
                                $('#edit_atd_minutes').val(fhr.atd_minutes);
                                $('#edit_notes').val(fhr.notes);
                                $('#edit_disabled').prop('checked', fhr.disabled == 1);

                                // Clear all email fields first
                                $('textarea[id$="_emails"]').val('');

                                // Check if airpot_ids exists and is an array
                                console.log('Airport IDs:', fhr.airpot_ids);

                                if (fhr.airpot_ids && Array.isArray(fhr.airpot_ids)) {
                                    // Map airport IDs to their IATA codes for easier reference
                                    var airportMap = {};
                                    @foreach ($edit_handling_airports as $airport)
                                        airportMap['{{ $airport->id }}'] =
                                            '{{ strtolower($airport->iata_code) }}';
                                    @endforeach

                                    console.log('Airport mapping:', airportMap);

                                    // Process each airport email entry
                                    fhr.airpot_ids.forEach(function(item) {
                                        for (var airport_id in item) {
                                            if (airportMap[airport_id]) {
                                                var iataCode = airportMap[airport_id];
                                                var textareaId = '#edit_' + iataCode +
                                                    '_emails';
                                                console.log('Setting value for', textareaId,
                                                    'to', item[airport_id]);
                                                $(textareaId).val(item[airport_id]);
                                            }
                                        }
                                    });

                                    $('#editFhr').modal('show');

                                } else {
                                    console.error(
                                        'No airpot_ids found in response or not an array');
                                }
                            } else {
                                console.error('Response indicated failure:', response.message);
                                toastr.error(response.message || 'Failed to load FHR data');
                                $('#createFhr').modal('hide');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', status, error);
                            console.error('Response:', xhr.responseText);
                            toastr.error('Failed to load FHR data. Please try again.');
                        }
                    });
                });

                // Delete FHR
                $(document).on('click', '.deleteBtn:not([data-bs-dismiss])', function() {
                    var fhrId = $(this).data('id');

                    if (confirm('Are you sure you want to delete this FHR?')) {
                        $.ajax({
                            url: "{{ route('admin.FHR.destroy', ':id') }}".replace(':id', fhrId),
                            method: 'DELETE',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                if (response.success) {
                                    table.ajax.reload();
                                    $('#flash-message-container').html(response.flasher);
                                }
                            },
                            error: function() {
                                toastr.error('Something went wrong. Please try again.');
                            }
                        });
                    }
                });

                // Reset form when modal is closed
                $('#createFhr').on('hidden.bs.modal', function() {
                    $('#fhr-form')[0].reset();
                    $('#fhr_id').val('');
                    $('#modal-title').text('Add FHR');
                });

                // Open modal for creating new FHR
                $('[data-bs-target="#createFhr"]').on('click', function() {
                    $('#fhr-form')[0].reset();
                    $('#fhr_id').val('');
                    $('#modal-title').text('Add FHR');
                });
            });

            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll(".email-validation").forEach(function(textarea) {
                    textarea.addEventListener("input", function() {
                        let emails = this.value.split(/[;, ]+/).map(e => e.trim()).filter(e => e !==
                            ""); // Split by comma, semicolon, or space
                        let isValid = emails.every(email =>
                            /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email));

                        let errorMessage = this.closest('.d-flex').querySelector('.error-message');
                        if (!isValid && emails.length > 0) {
                            errorMessage.style.display = "inline";
                        } else {
                            errorMessage.style.display = "none";
                        }
                    });
                });
            });
        </script>
    @endpush
</x-default-layout>
