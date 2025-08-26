<ul class="nav nav-tabs nav-line-tabs ps-6" role="tablist">
    <li class="nav-item-inner cursor-pointer me-3" role="presentation">
        <a role="tab" aria-selected="true" href="#byDepartment_all" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active" tabindex="-1">
            All
            <span class="underline"></span>
        </a>
    </li>

    @foreach ($departments as $id => $abbr)
        <li class="nav-item-inner cursor-pointer me-3" role="presentation">
            <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative filter-department"
                role="tab" aria-selected="false" data-id="{{ $id }}">
                {{ $abbr }}
                <span class="underline"></span>
            </a>
        </li>
    @endforeach


</ul>
<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="byDepartment_all" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="row">
            <div class="col-sm-5 d-flex align-items-center ps-9">
                <input class="border border-1 ms-1 mt-n1 border-black select-all-checkbox h-15px w-15px"
                flight-for="Live" type="checkbox" id="selectAllDepartmentStaffCheckbox" aria-label="Select All">
                <label class="fs-5 mt-n2" for="selectAllDepartmentStaffCheckbox">Select All</label>
                @can('Staff By Department Delete')
                <button type="button" class="deleteBtn rounded fs-7 py-1 ms-5 h-30px"
                id="deleteAllCheckedDepartmentStaff">Delete
                selected Staff</button>
                @endcan

            </div>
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
                                <button class="menu-link px-3 tableExportBtns copyToClipboard3">Copy to Clipboard</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportExcel3">Export to Excel</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportCsv3">Export to CSV</button>
                            </div>
                            <div class="menu-item px-3">
                                <button class="menu-link px-3 tableExportBtns exportPdf3">Export to PDF</button>
                            </div>
                        </div>
                    @endCan
                </div>
            </div>
        </div>
        <div class="data-table table-responsive  ">
            <table class="table tableStandard table-bordered border-dark mt-0 align-middle " id="departmentTable">
                <thead class="text-center">
                    <tr>
                        <th class="text-dark px-3 align-middle text-nowrap">Sel</th>
                        <th class="text-dark px-3 align-middle text-nowrap">No</th>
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
                        <th class="text-dark px-5 align-middle">Actions</th>
                    </tr>

                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
    </div>
    {{--    <div class="tab-pane fade" id="byDepartment_airport" role="tabpanel" aria-labelledby="flightsTab-tab"> --}}
    {{--        Department --}}
    {{--    </div> --}}
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            // by Department


            var departmentTable

            $(document).on('click', '#departmentTab', function() {
                initializeDepartmentEmployeeDataTable();
            });

            $(document).on('click', '.filter-department', function() {
                var departmentId = $(this).data('id'); // Get department ID

                // Remove "active" class from all department filters
                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected',
                    'false');

                // Add "active" class to clicked tab
                $(this).addClass('active').attr('aria-selected', 'true');

                // Initialize table with selected department
                initializeDepartmentEmployeeDataTable(departmentId);
            });

            $(document).on('click', '[href="#byDepartment_all"]', function() {
                // Remove "active" from all department tabs
                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected',
                    'false');

                // Mark "All" tab as active
                $(this).addClass('active').attr('aria-selected', 'true');

                // Show all departments (no filter)
                initializeDepartmentEmployeeDataTable(null);
            });

            function initializeDepartmentEmployeeDataTable(departmentId = null) {
                if ($.fn.DataTable.isDataTable('#departmentTable')) {
                    $('#departmentTable').DataTable().destroy();
                }
                byDepartmentEmployeeTable = $('#departmentTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, "All"]
                    ],
                    initComplete: function() {
                        const $tableWrapper = $('#departmentTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2
                    },
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Staff-List-By-Department",
                            filename: 'Staff-List-By-Department_' + new Date().toISOString().slice(0,
                                10),
                            exportOptions: {
                                columns: ':visible'
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Staff-List-By-Department"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Staff-List-By-Department",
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
                    ajax: {
                        url: "{{ url('get-employee-data') }}",
                        type: "GET",
                        data: function(d) {
                            d.department_id = departmentId;
                            d.request_type = 'by_department';
                        }
                    },
                    columns: [
                        // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        {
                            data: 'sel',
                            name: 'sel',
                            class: 'text-center',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'no',
                            name: 'no',
                            class: 'text-center',
                            orderable: false,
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
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    order: [
                        [3, 'asc']
                    ],
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(1, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
            }





            // Export to CSV
            $('.exportCsv3').on('click', function() {
                byDepartmentEmployeeTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel3').on('click', function() {
                byDepartmentEmployeeTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf3').on('click', function() {
                byDepartmentEmployeeTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard3').on('click', function() {
                byDepartmentEmployeeTable.button('.buttons-copy').trigger();
            });
            $('#selectAllDepartmentStaffCheckbox').on('change', function() {
                var isChecked = $(this).prop('checked');
                $('#departmentTable input[class^="select-Staff-checkbox"]').prop('checked',
                    isChecked);
            });

            $(document).on('change', '#departmentTable .select-Staff-checkbox', function() {
                if ($('#departmentTable .select-Staff-checkbox:checked').length === $(
                        '#departmentTable .select-Staff-checkbox').length) {
                    $("#selectAllDepartmentStaffCheckbox").prop('checked', true);
                } else {
                    $("#selectAllDepartmentStaffCheckbox").prop('checked', false);
                }
            });

            $('#deleteAllCheckedDepartmentStaff').on('click', function() {
                var selectedIds = [];

                $('#departmentTable input[class^="select-Staff-checkbox"]:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    alert('Please select at least one staff member to delete');
                    return;
                }
                var result = confirm("Are you sure you want to delete selected staff members?");

                if (result) {
                    $.ajax({
                        url: "{{ route('hr.staff.MultipleStaffDelete') }}",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.status) {
                                $('#flash-message-container').html(response.flasher);
                                window.location.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#flash-message-container').html(xhr.responseJSON.flasher);
                        }
                    });
                }
            });
        });
    </script>
@endpush
