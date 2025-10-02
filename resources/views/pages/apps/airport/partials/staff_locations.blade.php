<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<div class="row mt-2">
    <div class="col searchCol">
        @can('Staff Location Create')
            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                data-bs-target="#addStaffLocation">
                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                Add Staff Location
            </button>
        @endcan

    </div>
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
        </div>
    </div>
</div>
<div class=" table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_stafflocations">
        <thead>
            <tr>
                <th class="px-5 text-nowrap align-middle">No.</th>
                <th class="px-5 text-nowrap align-middle">Name</th>
                <th class="px-5 text-nowrap align-middle">IATA</th>
                <th class="px-5 text-nowrap align-middle">ICAO</th>
                <th class="px-5 text-nowrap align-middle">City</th>

                <th class="px-5 text-nowrap align-middle">Country</th>
                <th class="px-5 text-nowrap align-middle">Time-zone</th>
                <th class="px-5 text-nowrap align-middle">Handling Airports</th>
                <th class="px-5 text-nowrap align-middle">Email Forwarding</th>
                <th class="px-5 text-nowrap align-middle no_export">Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <div class="modal fade" id="addStaffLocation" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form id="create-modal-form" data-url="{{ route('admin.staff-location.store') }}">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add New Staff Location
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close" fdprocessedid="bwar4">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12 d-flex">
                                <label class="w-100px mb-0">Locations</label>
                                <select class="input rounded h-25px" id="airport_id">
                                    <option value="" selected disabled>Select airports</option>
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                                            data-icao="{{ $airport->icao_code }}">
                                            {{ $airport->iata_code }}|{{ $airport->icao_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                            data-dismiss="modal">Save <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>


</div>
@push('scripts')
    <script>
        $(document).on('submit', '#create-modal-form', function(e) {
            e.preventDefault();

            const $form = $(this);
            const url = $form.data('url');
            const airportId = $('#airport_id').val();

            if (!airportId) {
                alert('Please select an airport.');
                return;
            }

            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    airport_id: airportId
                },
                success: function(response) {
                    if (response.status) {
                        $('#addStaffLocation').modal('hide');
                        $('#kt_table_handling_stafflocations').DataTable().ajax.reload(null, false);
                        // Optional: Display success message
                        $('#flash-message-container').html(response.flasher);
                    }
                },
                error: function(xhr) {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Failed to add staff location' // Message
                    );
                    // toastr.error("Failed to add staff location.");
                    console.error(xhr.responseText);
                }
            });
        });
        $(document).ready(function() {
            $('#airport_id').select2({
                minimumResultsForSearch: Infinity, // Hides the search box
                maximumSelectionLength: 2,
                placeholder: 'Select Airport',

                dropdownAutoWidth: true,
                templateResult: formatOption, // Customize option appearance
                templateSelection: formatSelection // Customize selected item
            });
            // Format options with minimized spacing
            function formatOption(option) {
                if (!option.id) return option.text; // For placeholder
                const iata = $(option.element).data('iata');
                const icao = $(option.element).data('icao');


                return $(
                    `<div style="display: grid; grid-template-columns: 30px 5px 30px 5px 2fr; gap: 4px;">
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
        });

        var staffAirportTable;

        function initializeStaffAirportDataTable() {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_stafflocations')) {
                $('#kt_table_handling_stafflocations').DataTable().destroy();
            }
            staffAirportTable = $('#kt_table_handling_stafflocations').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],

                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_stafflocations').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "All-Airports",
                        filename: 'All-Airports_' + new Date().toISOString().slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "All-Airports"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "All-Airports",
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
                fixedColumns: {
                    leftColumns: 3,
                    rightColumns: 1,
                },
                ajax: "{{ route('admin.staff-location.index') }}",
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
                        data: 'iata_code',
                        name: 'iata_code'
                    },
                    {
                        data: 'icao_code',
                        name: 'icao_code'
                    },
                    {
                        data: 'city',
                        name: 'city'
                    },
                    {
                        data: 'country',
                        name: 'country'
                    },
                    {
                        data: 'timezone',
                        name: 'timezone'
                    },
                    {
                        data: 'handling_airports',
                        name: 'handling_airports'
                    },
                    {
                        data: 'email_fordwarding',
                        name: 'email_fordwarding'
                    },
                    {
                        data: 'actions',
                        name: 'actions',
                        class: 'text-center',
                        orderable: false,
                        searchable: false
                    },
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
            staffAirportTable.fixedHeader.adjust();
        }

        // Export to CSV
        $('.exportCsv2').on('click', function() {
            staffAirportTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            staffAirportTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            staffAirportTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            staffAirportTable.button('.buttons-copy').trigger();
        });
        $(document).ready(function() {
            $('#staffAirportTab').on('click', function() {
                initializeStaffAirportDataTable();
            });
        });
        $(document).on('click', '.StaffLocationRemoveBtn', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const url = $btn.data('url');

            if (!url) return;

            if (confirm("Are you sure you want to deactivate this staff location?")) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        _method: 'POST'
                    },
                    success: function(response) {
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_handling_stafflocations').DataTable().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        // alert("Something went wrong.");
                        renderFlasher(
                            'error', // Type (success/error/warning/info)
                            'Error', // Title
                            'Something went wrong' // Message
                        );
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    </script>
@endpush
