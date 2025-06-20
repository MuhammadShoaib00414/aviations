@push('styles')
    <style>
        .w-12 {
            width: 12px !important;
        }

        table.terminalsTable tr td {
            white-space: nowrap;
            padding: 8px;
        }

        #kt_table_all_airports_processing {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1050;
            /* Ensures it is above other elements */
        }
    </style>
@endpush



@can('All Airport Create')
    <div class="add-button col-sm-6  col-lg-2  text-md-start mt-2">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 addAirport">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Airport
        </button>
    </div>
@endcan
<div class="row align-items-center mt-4">
    @can('All Airport Delete')
        <div class="col d-flex align-items-center ps-10">
            <input
                class="form-check-input border border-1 border-black me-0 select-all-checkbox h-15px w-15px aaSelectAllCheckbox"
                flight-for="Live" type="checkbox" id="aaSelectAllCheckbox" aria-label="Select All">
            <label class="fs-5" for="aaSelectAllCheckbox">Select All</label>
            <button type="button" class="deleteBtn rounded fs-7 py-1 aaDeleteSelectAllCheckbox ms-4 h-30px"
                action-from="Live">Delete selected airports</button>
        </div>
    @endcan
    <div class="col-lg-7 col-sm-6  ">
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
                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to Clipboard</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                </div>
                <div class="menu-item px-3">
                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                </div>
            </div>

        </div>
    </div>
</div>
<div class=" table-responsive">
    <table class="table align-middle tableStandard" id="kt_table_all_airports">
        <thead>
            <tr>
                <th class="text-nowrap align-middle px-5 w-1">Sel</th>
                <th class="text-nowrap align-middle px-5 w-1">No</th>
                <th class="text-nowrap align-middle px-5">Name</th>
                <th class="text-nowrap align-middle px-5">IATA</th>
                <th class="text-nowrap align-middle px-5">ICAO</th>
                <th class="text-nowrap align-middle px-5">LID</th>
                <th class="text-nowrap align-middle px-5">Elevation</th>
                <th class="text-nowrap align-middle px-5">City</th>
                <th class="text-nowrap align-middle px-5">Country</th>
                <th class="text-nowrap align-middle px-5">Time-zone</th>
                <th class="text-nowrap align-middle px-5 no_export">Actions</th>
            </tr>
        </thead>
        {{-- <tbody></tbody> --}}
    </table>
</div>

<div class="modal fade" id="editAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <div class="d-flex align-items-center">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="editAirportTitle">
                        Add Airport Number
                    </h5>
                </div>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="updateAirportForm" action="{{ route('admin.airport.updateAirport') }}">
                <div class="modal-body py-2" id="editAirportFormBody">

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
        var allAirportTable;

        function initializeAllAirportDataTable() {
            if ($.fn.DataTable.isDataTable('#kt_table_all_airports')) {
                $('#kt_table_all_airports').DataTable().destroy();
            }

            allAirportTable = $('#kt_table_all_airports').DataTable({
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
                    const $tableWrapper = $('#kt_table_all_airports').closest(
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
                ajax: {
                    type: "GET",
                    url: "{{ route('admin.airport.all_airports') }}",
                },
                order: [
                    [2, 'asc']
                ],
                columns: [{
                        data: 'sel',
                        class: 'w-12',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold w-12'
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
                        data: 'local_code'
                    },
                    {
                        data: 'elevation_ft'
                    },
                    {
                        data: 'city',
                        class: 'text-start text-nowrap'
                    },
                    {
                        data: 'country',
                        class: 'text-start text-nowrap',
                        sortable: false
                    },
                    {
                        data: 'timezone'
                    },
                    {
                        data: 'actions',
                        class: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ]
            });

            allAirportTable.fixedHeader.adjust();
        }
        // Export to CSV
        $('.exportCsv2').on('click', function() {
            allAirportTable.button('.buttons-csv').trigger(); // Trigger CSV export
        });

        // Export to Excel
        $('.exportExcel2').on('click', function() {
            allAirportTable.button('.buttons-excel').trigger(); // Trigger Excel export
        });

        // Export to PDF
        $('.exportPdf2').on('click', function() {
            allAirportTable.button('.buttons-pdf').trigger(); // Trigger PDF export
        });

        // Trigger Copy to Clipboard
        $('.copyToClipboard2').on('click', function() {
            allAirportTable.button('.buttons-copy').trigger();
        });
        $(document).ready(function() {
            $('#allAirportSearch').on('keyup', function() {
                allAirportTable.search($('#allAirportSearch').val()).draw();
            });


            $('#allAirportTab').on('click', function() {
                initializeAllAirportDataTable();
            });


            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click', '.editAirport', function() {
                var id = $(this).attr('data-id');
                var title = $(this).attr('data-title');
                var url = $(this).attr('href');
                $('#editAirportTitle').text('Edit ' + title);
                $.ajax({
                    url: url,
                    success: function(response) {
                        $("#editAirportFormBody").html(response);
                        $('[data-control="select2"]').select2({
                            dropdownParent: "#updateAirportForm"
                        })
                        $('#editAirportModal').modal('show');
                        if ($('.terminals2').length > 1) {
                            $('.removeTerminal2').css('display', 'block');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        toastr.error(error);
                    }
                });
            });

            // $(document).on('submit', '#updateAirportForm', function(e) {
            //     e.preventDefault(); // Prevent default form submission

            //     var url = $(this).attr('action');
            //     var form_data = $(this).serialize();

            //     $.ajax({
            //         url: url,
            //         type: 'POST',
            //         data: form_data,
            //         success: function(response) {
            //             // window.location.reload();

            //             if (response.success) {
            //                 $("#editAirportModal").modal('hide');
            //                 $('#updateAirportForm')[0].reset();
            //                 $('#flash-message-container').html(response.flasher);
            //                 allAirportTable.ajax.reload();

            //             }
            //         },
            //         error: function(xhr, status, error) {
            //             console.error(error);
            //             $('#flash-message-container').html(response.flasher);
            //         }
            //     });
            // })

            $(document).on('click', '.addMoreTerminal2', function() {
                var row = $(this).closest('.modal-body').find('.newAirports2').last();
                var row_clone = row.clone();

                // Clear values and update names for new terminals
                row_clone.find('input').val('').attr('name', 'new_terminals[]');

                // Remove any existing terminal ID (for new entries)
                row_clone.find('input').removeAttr('id');

                row.after(row_clone);

                if ($('.terminals2').length > 1) {
                    $('.t-lable').closest('.col-sm-12').addClass('d-flex');
                    $('.t-lable').removeClass('w-175px');
                    $('.removeTerminal2').css('display', 'block');
                }
            });

            $(document).on('click', '.removeTerminal2', function() {
                $(this).closest('.row').remove();
                if ($('.terminals2').length < 2) {
                    $('.t-lable').closest('.row').find('.col-sm-12').removeClass('d-flex');
                    $('.t-lable').addClass('w-175px');
                    $('.removeTerminal2').css('display', 'none');
                }
            });
            $(document).on('click', '.deleteAirport', function() {
                var id = $(this).attr('data-id');
                var url = $(this).attr('data-url');
                var result = confirm("Are you sure you want to delete?");

                if (result) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            id: id
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                allAirportTable.ajax.reload();

                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(error);
                            $('#flash-message-container').html(response.flasher);
                        }
                    });
                }
            });

            $('.aaSelectAllCheckbox').change(function() {
                $('.aa-select-checkbox').prop('checked', $(this).prop('checked'));
            });

            $(document).on('change', '.select-checkbox', function() {
                var flight_for = $(this).attr('flight-for');

                if ($('.aa-select-checkbox:checked').length === $('.aa-select-checkbox').length) {
                    $(".aaSelectAllCheckbox").prop('checked', true);
                } else {
                    $(".aaSelectAllCheckbox").prop('checked', false);
                }
            });

            $(document).on('click', '.aaDeleteSelectAllCheckbox', function() {
                var checkedIds = [];
                $('.aa-select-checkbox:checked').each(function() {
                    checkedIds.push($(this).val());
                });
                if (checkedIds.length > 0) {
                    if (confirm('Are you sure you want to delete?')) {
                        $.ajax({
                            url: "{{ route('admin.airport.deleteMultipleAirport') }}",
                            method: 'POST',
                            data: {
                                'airport_ids': checkedIds
                            },
                            success: function(data) {
                                if (data.status == false) {
                                    renderFlasher(
                                        'error', // Type (success/error/warning/info)
                                        'Error', // Title
                                        data.message // Message
                                    );
                                    // toastr.error(data.message);
                                } else {
                                    // toastr.success(data.message);
                                    renderFlasher(
                                        'success', // Type (success/error/warning/info)
                                        'Success', // Title
                                        data.message // Message
                                    );
                                    $(".aaSelectAllCheckbox").prop('checked', false);
                                    allAirportTable.ajax.reload();
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON
                                    .message ? xhr
                                    .responseJSON.message : "Failed to remove flight";
                                // toastr.error("Error", errorMessage, '');
                                renderFlasher(
                                    'error', // Type (success/error/warning/info)
                                    'Error', // Title
                                    errorMessage // Message
                                );
                            }
                        });
                    }
                } else {
                    renderFlasher(
                        'error', // Type (success/error/warning/info)
                        'Error', // Title
                        'Please checked the checkbox first' // Message
                    );
                    // toastr.error("Please checked the checkbox first");
                }
            });
        })
    </script>
@endpush
