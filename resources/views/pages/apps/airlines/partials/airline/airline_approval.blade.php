<div class="add-search row align-items-center mt-md-1">
    <div class="row mt-2 pe-0">

        <div class="col-12 mt-1 pe-0">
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
                        <button class="menu-link px-3 tableExportBtns copyToClipboardApproval">Copy to
                            Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcelApproval">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsvApproval">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdfApproval">Export to PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive align-middle w-100">
        <table class="table mt-4 align-middle tableStandard w-100" id="licenseApprovalTable">
            <thead class="text-center w-100">
                <tr class="align-middle w-100">
                    <th class="align-middle text-center px-2" scope="col">No.</th>
                    <th scope="col" class="px-5">Decode</th>
                    <th scope="col" class="px-5">Name</th>
                    <th scope="col" class="px-5">Attached Licenses & Approvals</th>
                    <th scope="col" class="px-5">Actions</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="editlicensemodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content  bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit/Attach License
                </h5>

                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="editattchlicense">
                    <input type="hidden" id="attachlicense_id">
                    <input type="hidden" id="airline_id" value="{{ $id }}">
                    <div class="row">
                        <div class="col-sm-12 d-flex">
                            <label class=" w-175px">Service</label>
                            <div class="input-group">
                                <select class="input rounded" id="serviceList">

                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <label class=" w-175px">Licenses</label>
                            <div class="input-group">
                                <select class="input rounded" id="licenseName" name="licenseName[]" multiple="multiple">

                                </select>
                            </div>
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer py-4">

                <button
                    type="button"class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                    id="attachlicenseBtn">Save <i class="fa-save fa-solid"></i></button>

            </div>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        $(document).ready(function() {
            var licenceapprovaltable;

            function initializeLicenseApprovalTable() {
                if ($.fn.DataTable.isDataTable('#licenseApprovalTable')) {
                    $('#licenseApprovalTable').DataTable().destroy();
                }
                licenceapprovaltable = $('#licenseApprovalTable').DataTable({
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
                        const $tableWrapper = $('#licenseApprovalTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                       fixedColumns: {
                                    leftColumns: 2,
                                },
                    dom: 'lfrtip',
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Airline License Approval",
                            filename: 'Airline_License_Approval_' + new Date().toISOString().slice(0,
                                10),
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
                            title: () => "Airline License Approval",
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
                    ajax: {
                        url: "{{ route('admin.airline-approved.index', ['id' => $id, 'mode' => $mode]) }}",

                        type: "GET",
                    },
                    "columns": [{
                            data: null,
                            className: "text-center",
                            orderable: false,
                            searchable: true
                        },
                        {
                            "data": "name",
                            "class": "text-nowrap text-start"
                        },
                        {
                            "data": "abbr",
                            "class": "text-nowrap"
                        },
                        {
                            "data": "licence_name",
                            "class": "text-nowrap"
                        },

                        {
                            "data": "action",
                            "class": "text-nowrap align-middle text-center",
                            "orderable": false,
                            "searchable": false
                        }

                    ],
                    order: [
                        [1, 'asc']
                    ],
                    rowCallback: function(row, data, index) {
                        $('td:eq(0)', row).html(index + 1);
                    },
                    columnDefs: [{
                        targets: 1,
                        orderable: true,
                        type: 'data-attribute',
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
            }
            $('#licenseApprovalTab').on('click', function() {
                initializeLicenseApprovalTable();
            });
            $('.exportCsvApproval').on('click', function() {
                licenceapprovaltable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcelApproval').on('click', function() {
                licenceapprovaltable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdfApproval').on('click', function() {
                licenceapprovaltable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboardApproval').on('click', function() {
                licenceapprovaltable.button('.buttons-copy').trigger();
            });

            // Ensure the modal closes properly and Select2 is destroyed to avoid memory leaks
            $('#editlicensemodal').on('hide.bs.modal', function() {
                // Reset all modal fields
                $('#serviceList').empty();
                $('#licenseName').empty().select2('destroy'); // Properly destroy select2 instance
                $('#attachlicense_id').val('');
            });


            // Handle the edit button click and fetch license data through AJAX
            $(document).on('click', '.editLicenseBtn', function() {
                var service_id = $(this).data('id');
                var airline_id = $(this).data('airline');
                $.ajax({
                    url: '/fetch-license/' + service_id,
                    type: 'GET',
                    data: {
                        airlineId: airline_id,
                    },
                    beforeSend: function() {
                        // Disable the button to prevent multiple requests
                        $('.editLicenseBtn').prop('disabled', true);
                    },
                    success: function(response) {
                        // Populate service and license data
                        $('#serviceList').empty().append('<option value="' + response.service
                            .id + '">' + response.service.abbr + '</option>');
                        var licenseList = $('#licenseName');
                        licenseList.empty();
                        $.each(response.licenses, function(index, license) {
                            licenseList.append('<option value="' + license.id + '">' +
                                license.name + '</option>');
                        });

                        licenseList.val(response.attachLiceses).trigger('change');
                        $('#attachlicense_id').val(service_id);

                        // Re-initialize Select2 for the license list
                        $('#licenseName').select2({
                            dropdownParent: "#editlicensemodal",
                            closeOnSelect: false,
                        });

                        // Show the modal
                        $('#editlicensemodal').modal('show');
                    },
                    complete: function() {
                        // Re-enable the edit button after the request completes
                        $('.editLicenseBtn').prop('disabled', false);
                    },
                    error: function(error) {
                        console.log('Error fetching license details:', error);
                    }
                });
            });

            // Handle the save button click event in the modal
            $(document).on('click', '#attachlicenseBtn', function(e) {
                e.preventDefault();

                // Disable the save button to prevent multiple submissions
                $('#attachlicenseBtn').prop('disabled', true);

                var attachlicense_id = $('#attachlicense_id').val();
                var airlineId = $('#airline_id').val();
                var licenseIds = $('#licenseName').val();
                var serviceId = $('#serviceList').val();

                $.ajax({
                    url: '/attach-license',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        attachlicense_id: attachlicense_id,
                        airline_id: airlineId,
                        license_ids: licenseIds,
                        service_id: serviceId
                    },

                    success: function(response) {
                        if (response.success) {
                            $('#editlicensemodal').modal('hide');
                            $('#licenseApprovalTable').DataTable().ajax.reload();
                            $('#flash-message-container').html(response.flasher);
                        }
                    },
                    complete: function() {
                        // Re-enable the save button after the request completes
                        $('#attachlicenseBtn').prop('disabled', false);
                    },
                    error: function(error) {
                        console.log('Error updating license:', error);
                        toastr.error('Failed to update license. Please try again.');
                    }
                });
            });

            // Handle the delete button click event
            $(document).on('click', '.deleteLicenseBtn', function(e) {
                e.preventDefault();

                var id = $(this).data('id');

                var result = confirm('Are you sure you want to detach all licenses from this approval?');


                if (result) {
                    $.ajax({
                        url: '/license/detach/' + id,
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                $('#licenseApprovalTable').DataTable().ajax.reload();

                            }
                        },
                        error: function(xhr, status, error) {

                        }
                    });
                }

            });
        });
    </script>
@endpush
