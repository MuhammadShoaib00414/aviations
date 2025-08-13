@push('styles')
    <style>
        table.terminalsTable tr td {
            white-space: nowrap;
            padding: 8px;
        }
    </style>
@endpush
<div class="row mt-2">
    <div class="add-button col-sm-6 col-lg-2  text-md-start">
        @can('Hanling Airport Create')
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-1 addAirport">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add Airport
            </button>
        @endcan

    </div>
    <div class="col-sm-6 col-lg-10">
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
<div class=" table-responsive">
    <table class="table align-middle tableStandard" id="kt_table_handling_airports">
        <thead>
            <tr>
                <th class="text-nowrap px-5 align-middle">No.</th>
                <th class="text-nowrap px-5 align-middle">Name</th>
                <th class="text-nowrap px-5 align-middle">IATA</th>
                <th class="text-nowrap px-5 align-middle">ICAO</th>
                <th class="text-nowrap px-5 align-middle">City</th>
                <th class="text-nowrap px-5 align-middle">Country</th>
                <th class="text-nowrap px-5 align-middle">Time-zone</th>
                <th class="text-nowrap px-5 align-middle">Handling Airports</th>
                <th class="text-nowrap px-5 align-middle">Terminals</th>
                <th class="text-nowrap px-5 align-middle">Staff Locations</th>
                <th class="text-nowrap px-5 align-middle">Flight Watch</th>
                <th class="text-nowrap px-5 align-middle">Email Forwarding</th>
                <th class="text-nowrap px-5 align-middle no_export">Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="modal fade" id="addTerminalModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="{{ route('admin.airport.terminal.store') }}" id="submitAirportTerminal">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="addTerminalTitle">Add New Terminal</span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body modal-body pb-2 pt-0">
                    <input type="hidden" name="terminal_airport_id" id="terminal_airport_id">
                    <div id="oldAirportTerminals"></div>
                    <div class="row newAirports">
                        <div class="col-sm-12 d-flex mt-7">

                            <label class="w-100px">Terminal:</label>
                            <div class="input-group">
                                <input type="text" name="terminals[]" autocomplete="off"
                                    class="input rounded terminals" value="">
                            </div>
                            <button class="button border-0 bg-transparent px-0 removeTerminal ps-2"
                                fdprocessedid="mxun6">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </button>

                        </div>
                    </div>
                    <a href="javascript:void(0)"
                        class="button border-0 bg-transparent addMoreTerminal mt-7 float-end h-25px w-25px"
                        fdprocessedid="r7bcqs" style="padding-left: 0.05rem">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </a>
                </div>
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton h-30px me-2 d-flex w-100px justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addDistance" data-airport-id="">
                        Distance <i class="fa-arrow-right fa-solid"></i>
                    </button>

                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>
<div class="modal fade" id="addDistance" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">

    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold" id="">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="">Add Distance</span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="submitDistanceForm" action="{{ route('admin.terminal.distance.store') }}" method="POST">
                @csrf
                <input type="hidden" id="distance_airport_id" name="airport_id">

                <div class="modal-body">
                    <div class="row">
                        <div class="col-3">
                            <label class="w-100 text-center">From</label>
                        </div>
                        <div class="col-3">
                            <label class="w-100 text-center">To</label>
                        </div>
                        <div class="col-4">
                            <label class="w-100 text-center">Distance</label>
                        </div>
                        <div class="col-2">
                            <label class="w-100 text-center">Add</label>
                        </div>
                    </div>

                    <div id="distanceRowsContainer" class="mt-3"></div>

                    <div class="row mt-7">
                        <div class="col-3">
                            <select id="terminal_from" name="terminal_from[]" class="input rounded h-25px">
                                <option value="">Select From</option>
                            </select>
                        </div>
                        <div class="col-3">
                            <select id="terminal_to" name="terminal_to[]" class="input rounded h-25px">
                                <option value="">Select To</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <input type="text" name="distance[]" class="input rounded h-25px" />
                        </div>
                        <div class="col-2 d-flex justify-content-center">

                            <a href="javascript:void(0)"
                                class="addDistanceRow button border-0 bg-transparent h-25px w-25px"
                                style="padding-left: 0.05rem">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg> <!-- icon here -->
                            </a>

                        </div>
                    </div>

                </div>
                <div class="modal-footer py-4">
                    <button type="button"
                        class="submitButton h-30px submitButton-red me-2 d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addTerminalModal">Back <i
                            class="fa-arrow-left fa-solid"></i></button>
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>

            </form>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="editAirportsModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <input type="hidden" id="distance_airport_id" name="airport_id">

    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <div class="d-flex align-items-center">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="editAirportsTitle">
                        Add Airport Number
                    </h5>
                </div>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="updateAirportsForm" method="POST" action="{{ route('admin.airport.updateAirport') }}">
                @csrf
                <div class="modal-body py-2" id="editAirportsFormBody">

                </div>
                <div class="modal-footer py-4">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                        Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(window).on('load', function() {

            handlingAirportTable = $('#kt_table_handling_airports').DataTable({
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: true,
                reportName: "Export Handling Airports",
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airports').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Handling-Airports",
                        filename: 'Handling-Airports_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Handling-Airports"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Handling-Airports",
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
                scrollX: true,
                fixedColumns: {
                    leftColumns: 4,
                },
                ajax: {
                    type: "GET",
                    url: "{{ route('admin.airports.index') }}",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold'
                    },
                    {
                        data: 'name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'iata_code'
                    },
                    {
                        data: 'icao_code'
                    },
                    {
                        data: 'city',
                        class: 'text-start'
                    },
                    {
                        data: 'country',
                        class: 'text-start'
                    },
                    {
                        data: 'timezone'
                    },
                    {
                        data: 'handling_airports',
                        class: 'text-center'
                    },
                    {
                        orderable: false,
                        searchable: false,
                        data: 'terminals',
                        class: 'text-center'
                    },
                    {
                        data: 'staff_locations',
                        class: 'text-center'
                    },
                    {
                        data: 'flight_watch',
                        class: 'text-center'
                    },
                    {
                        data: 'email_fordwarding',
                        class: 'text-center'
                    },
                    {
                        data: 'actions',
                        class: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ],
                 drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
            });

            // Export to CSV
            $('.exportCsv').on('click', function() {
                handlingAirportTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel').on('click', function() {
                handlingAirportTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf').on('click', function() {
                handlingAirportTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard').on('click', function() {
                handlingAirportTable.button('.buttons-copy').trigger();
            });
            $('#handlingAirportSearch').on('keyup', function() {
                handlingAirportTable.search($('#handlingAirportSearch').val()).draw();
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if (btn.is('.btn-filter-apply')) {
                    handlingAirportTable.data.filter_status = filter_status.val();
                }
                if (btn.is('.btn-filter-reset')) {
                    handlingAirportTable.data.filter_status = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                handlingAirportTable.refreshTable();
            });
        });


        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click', '.airportTerminal', function() {
                var airport_id = $(this).attr('data-id');
                var airport_name = $(this).attr('airport-name');

                $.ajax({
                    url: "{{ url('admin/airport/terminals/') }}/" +
                        airport_id, // Route to handle the form submission
                    type: 'GET',
                    success: function(response) {
                        $("#oldAirportTerminals").empty();
                        $("#oldAirportTerminals").html(response);
                        if ($('.terminals').length > 1) {
                            $('.removeTerminal').css('display', 'block');
                        }
                        $("#terminal_airport_id").val(airport_id);
                        $('.newAirports').not(':first').remove();
                        $('.newAirports input').val('');
                        $("#addTerminalTitle").text(airport_name + " Terminal");
                        $("#addTerminalModal").modal('show');

                        $('.submitButton[data-bs-target="#addDistance"]').attr(
                            'data-airport-id', airport_id);

                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        // toastr.error(error);
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            error // Message
                        );
                    }
                });


            });



            $('#addDistance').on('show.bs.modal', function(e) {
               
                const button = $(e.relatedTarget); // The button that triggered the modal
                // const airportId = button.data('airport-id');
                const airportId = e.relatedTarget.getAttribute('data-airport-id');
                console.log('🟢 Modal Opening');
                console.log('Button:', button);
                console.log('Airport ID from button:', airportId);

                // Set airport ID in hidden input
                $('#distance_airport_id').val(airportId);

                // Clear old options
                const fromSelect = $('#terminal_from');
                const toSelect = $('#terminal_to');
                fromSelect.empty().append('<option value="">Select From</option>');
                toSelect.empty().append('<option value="">Select To</option>');

                // Fetch terminals via AJAX
                $.ajax({
                    url: `/terminals/${airportId}`, // Make sure this returns terminal data
                    method: 'GET',
                    success: function(terminals) {
                        $.each(terminals, function(id, name) {
                            fromSelect.append(
                                `<option value="${name}">${name}</option>`);
                            toSelect.append(`<option value="${name}">${name}</option>`);
                        });
                    },
                    error: function(xhr) {
                        console.error(xhr);
                        renderFlasher('error', 'Error', 'Unable to fetch terminals.');
                    }
                });
            });

            $('#addDistance').on('show.bs.modal', function(e) {
                const button = $(e.relatedTarget);
                // const airportId = button.data('airport-id');
                const airportId = e.relatedTarget.getAttribute('data-airport-id');
                $('#distance_airport_id').val(airportId);

                const container = $('#distanceRowsContainer');
                container.empty();

                // Step 1: Fetch terminals
                $.get(`/terminals/${airportId}`, function(terminals) {
                    let terminalOptions = '';
                    $.each(terminals, function(index, terminalName) {
                        terminalOptions +=
                            `<option value="${terminalName}">${terminalName}</option>`;
                    });

                    // Step 2: Fetch existing distances
                    $.getJSON(`/terminal-distances/${airportId}`, function(rows) {
                        if (rows.length) {
                            rows.forEach(row => {
                                const html = generateDistanceRow(row.terminal_from,
                                    row.terminal_to, row.distance, row.id,
                                    terminalOptions);
                                container.append(html);
                            });
                        } else {
                            container.append(generateDistanceRow('', '', '', null,
                                terminalOptions));
                        }
                    }).fail(() => {
                        renderFlasher('error', 'Error', 'Failed loading distances.');
                    });
                }).fail(() => {
                    renderFlasher('error', 'Error', 'Failed loading terminals.');
                });
            });

            function generateDistanceRow(from = '', to = '', distance = '', id = null, options = '') {
                return `
                    <div class="row mb-2 distance-row" data-id="${id ?? ''}">
                       <div class="col-3">
                            <select id="terminal_from" name="terminal_from[]" class="input rounded h-25px">
                                ${options.replace(`value="${from}"`, `value="${from}" selected`)}
                            </select>
                      </div>
                      <div class="col-3">
                            <select id="terminal_to" name="terminal_to[]" class="input rounded h-25px">
                                ${options.replace(`value="${to}"`, `value="${to}" selected`)}
                            </select>
                     </div>
                     <div class="col-4">
                            <input type="number" name="distance[]" class="input rounded h-25px" value="${distance}">
                     </div>
                     <div class="col-2 d-flex justify-content-center">

                            <a href="javascript:void(0)"
                                class="removeDistanceRow button border-0 bg-transparent h-25px w-25px"
                                style="padding-left: 0.05rem">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg> <!-- icon here -->
                            </a>

                    </div>
    </div>`;
            }


            $('#submitDistanceForm').submit(function(e) {
                e.preventDefault();
                let form = $(this);
                let url = form.attr('action');

                $.ajax({
                    type: "POST",
                    url: url,
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#addDistance').modal('hide');
                            renderFlasher('success', 'Saved', response.message);
                        } else if (response.info) {
                            renderFlasher('error', 'Invalid', response.message);
                        } else {
                            renderFlasher('error', 'Error', 'Failed to save distance.');
                        }
                    },
                    error: function(xhr) {
                        renderFlasher('error', 'Validation Error', xhr.responseJSON.message);
                    }
                });
            });

            $(document).on('click', '.removeDistanceRow', function() {
                $(this).closest('.row').remove();
            });

            $(document).on('click', '.addDistanceRow', function() {
                const currentRow = $(this).closest('.row');
                const clone = currentRow.clone();

                // Clear values
                clone.find('select').val('');
                clone.find('input').val('');

                // Replace the "+" button with a "Remove" button
                clone.find('.addDistanceRow')
                    .removeClass('addDistanceRow')
                    .addClass('removeDistanceRow')
                    .html(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                <path d="M9 9L15 15" stroke-width="1.5"></path>
                <path d="M15 9L9 15" stroke-width="1.5"></path>
            </svg>`);

                // Append clone after current row
                currentRow.after(clone);
            });

            $(document).on('click', '.addMoreTerminal', function() {
                var row = $(this).closest('.modal-body').find('.row').last();
                var row_clone = row.clone();
                row_clone.find('input').val('');
                row.after(row_clone);
                if ($('.terminals').length > 1) {
                    $('.removeTerminal').css('display', 'block');
                }
            });

            $(document).on('click', '.removeTerminal', function() {
                var id = $(this).attr('data-id');
                if (id != undefined) {
                    $.ajax({
                        url: "{{ route('admin.airport.terminal.airportTerminalDelete') }}",
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            console.log(response);
                            handlingAirportTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                error // Message
                            );
                            // toastr.error(error);
                        }
                    });
                }
                $(this).closest('.row').remove();
                if ($('.terminals').length < 2) {
                    $('.removeTerminal').css('display', 'none');
                }
            });

            $("#submitAirportTerminal").submit(function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var form_data = $(this).serialize();
                $.ajax({
                    url: url, // Route to handle the form submission
                    type: 'POST',
                    data: form_data, // Serialize the form data
                    success: function(response) {
                        if (response.success) {
                            $("#addTerminalModal").modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            handlingAirportTable.ajax.reload();

                        } else {
                            $('#flash-message-container').html(response.flasher);
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#flash-message-container').html(response.flasher);
                    }
                });
            });

            $(document).on('click', '.removeHandlingAirport', function() {
                var id = $(this).attr('data-id');
                var url = $(this).attr('data-url');
                if (confirm('Are you sure you to remove?')) {
                    $.ajax({
                        url: url, // Route to handle the form submission
                        type: 'POST',
                        data: {
                            id: id
                        }, // Serialize the form data
                        success: function(response) {
                            if (response.success) {
                                $("#addTerminalModal").modal('hide');
                                $('#flash-message-container').html(response.flasher);
                                handlingAirportTable.ajax.reload();
                                window.location.href = "/admin/airports";

                            }
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                'an error occur' // Message
                            );
                            // alert('an error occur');
                        }
                    });
                }
            });
            // document.querySelectorAll(".licenseApprovalBtn").forEach(button => {
            $(document).on('click', '.licenseApprovalBtn', function() {
                let iataCode = this.getAttribute("data-iata");
                if (iataCode) {
                    let redirectUrl =
                        `/admin/licence-approval?selected_airport=${iataCode}`;
                    window.open(redirectUrl, "_blank"); // Opens in a new tab
                }
            });

            $(document).on('click', '.editAirportBtn', function() {
                var id = $(this).attr('data-id');
                var title = $(this).attr('data-title');
                var url = $(this).attr('href');
                $('#editAirportsTitle').text('Edit ' + title);
                $.ajax({
                    url: url,
                    success: function(response) {
                        $("#editAirportsFormBody").html(response);
                        $('[data-control="select2"]').select2({
                            dropdownParent: "#updateAirportsForm"
                        })
                        $('#editAirportsModal').modal('show');
                        if ($('.terminals2').length > 1) {
                            $('.removeTerminal2').css('display', 'block');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            error // Message
                        );
                        // toastr.error(error);
                    }
                });
            });

        })
    </script>
@endpush
