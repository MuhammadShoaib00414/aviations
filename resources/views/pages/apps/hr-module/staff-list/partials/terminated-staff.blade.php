<div class="row">
    <div class="col mt-1">
        <div class="d-flex justify-content-end exportBtns pe-0">
            @can('Staff Export')
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
            @endCan
            @can('Staff Clipboard')
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns copyToClipboard4">Copy to Clipboard</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportExcel4">Export to Excel</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportCsv4">Export to CSV</button>
                    </div>
                    <div class="menu-item px-3">
                        <button class="menu-link px-3 tableExportBtns exportPdf4">Export to PDF</button>
                    </div>
                </div>
            @endCan
        </div>
    </div>
</div>

<div class="data-table table-responsive  ">
    <table class="table tableStandard table-bordered border-dark mt-0 align-middle staffListTable"
        id="terminateStaffTable">
        <thead class="text-center">
            <tr>
                <th class="text-dark px-5 align-middle text-nowrap">No</th>
                <th class="text-dark px-5 align-middle">Picture</th>
                <th class="text-dark px-5 align-middle" nowrap="nowrap">First Name</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Last Name</th>
                <th class="text-dark px-5 align-middle">Location</th>
                <th class="text-dark px-5 align-middle">Station</th>
                <th class="text-dark px-5 align-middle">Company</th>
                <th class="text-dark px-5 align-middle">Department</th>
                <th class="text-dark px-5 align-middle">Position</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Staff No</th>
                <th class="text-dark px-5 align-middle">Email</th>
                <th class="text-dark px-5 align-middle">DOJ</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Min Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Max Hrs</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Annual Leave</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Date Of Termination</th>
                <th nowrap="nowrap" class="text-dark px-5 align-middle">Reason</th>

            </tr>

        </thead>
        <tbody>

        </tbody>
    </table>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            var terminateStaffTable

            $(document).on('click', '#terminateStaffTab', function() {
                initializeTerminateStaffDataTable();
            });

            function initializeTerminateStaffDataTable() {
                if ($.fn.DataTable.isDataTable('#terminateStaffTable')) {
                    $('#terminateStaffTable').DataTable().destroy();
                }
                terminateStaffTable = $('#terminateStaffTable').DataTable({
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#terminateStaffTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    fixedColumns: {
                        leftColumns: 2
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Staff-List-Terminated",
                            filename: 'Staff-List-Terminated_' + new Date().toISOString().slice(0,
                                10),
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Staff-List-Terminated"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Staff-List-Terminated",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10];
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5',
                            text: 'Copy to Clipboard',
                            exportOptions: {
                                columns: ':visible'
                            }
                        }
                    ],
                    scrollX: true,

                    ajax: {
                        url: "{{ url('get-terminateStaff-data') }}",
                        type: "GET",
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            class: 'text-center',
                            searchable: false
                        },
                        {
                            data: 'picture',
                            name: 'picture',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'first_name',
                            name: 'first_name'
                        },
                        {
                            data: 'last_name',
                            name: 'last_name'
                        },
                        {
                            data: 'branch_id',
                            name: 'branch_id'
                        },
                        {
                            data: 'station',
                            name: 'station'
                        },
                        {
                            data: 'company',
                            name: 'company'
                        },
                        {
                            data: 'department',
                            name: 'department'
                        },
                        {
                            data: 'position',
                            name: 'position'
                        },
                        {
                            data: 'staff_no',
                            name: 'staff_no'
                        },
                        {
                            data: 'email',
                            name: 'email'
                        },
                        {
                            data: 'company_doj',
                            name: 'company_doj'
                        },
                        {
                            data: 'min_hours',
                            name: 'min_hours'
                        },
                        {
                            data: 'max_hours',
                            name: 'max_hours'
                        },
                        {
                            data: 'annual_leave',
                            name: 'annual_leave'
                        },
                        {
                            data: 'terminated_at',
                            name: 'terminated_at',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'reasonTermination',
                            name: 'reasonTermination',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    order: [
                        [2, 'asc']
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
            }
            // Export to CSV
            $('.exportCsv4').on('click', function() {
                terminateStaffTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel4').on('click', function() {
                terminateStaffTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf4').on('click', function() {
                terminateStaffTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard4').on('click', function() {
                terminateStaffTable.button('.buttons-copy').trigger();
            });
        });
    </script>
@endpush
