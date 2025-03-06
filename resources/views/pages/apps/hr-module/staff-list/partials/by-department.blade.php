<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#byDepartment_all" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active" tabindex="-1">
            All
            <span class="underline"></span>
        </a>
    </li>

    @foreach ($departments as $id => $abbr)
        <li class="nav-item-inner ms-1" role="presentation">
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
                        <th style="line-height:2" class="text-dark px-3">No</th>
                        <th style="line-height:2" class="text-dark px-5">Picture</th>
                        <th style="line-height:2" class="text-dark px-5" nowrap="nowrap">First Name</th>
                        <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Last Name</th>
                        <th style="line-height:2" class="text-dark px-5">Location</th>
                        <th style="line-height:2" class="text-dark px-5">Station</th>
                        <th style="line-height:2" class="text-dark px-5">Company</th>
                        <th style="line-height:2" class="text-dark px-5">Department</th>
                        <th style="line-height:2" class="text-dark px-5">Position</th>
                        <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Staff No</th>
                        <th style="line-height:2" class="text-dark px-5">Email</th>
                        <th style="line-height:2" class="text-dark px-5">DOJ</th>
                        <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Min Hrs</th>
                        <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Max Hrs</th>
                        <th nowrap="nowrap" style="line-height:2" class="text-dark px-5">Annual Leave</th>
                        <th style="line-height:2" class="text-dark px-5">Actions</th>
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

            var byDepartmentEmployeeTable;

            $(document).on('click', '#departmentTab', function() {
                initializeDepartmentEmployeeDataTable();
            });

            $(document).on('click', '.filter-department', function() {
                var departmentId = $(this).data('id');

                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected',
                    'false');
                $(this).addClass('active').attr('aria-selected', 'true');

                initializeDepartmentEmployeeDataTable(departmentId, true);
            });

            $(document).on('click', '[href="#byDepartment_all"]', function() {
                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected',
                    'false');
                $(this).addClass('active').attr('aria-selected', 'true');

                initializeDepartmentEmployeeDataTable(null, true);
            });

            function initializeDepartmentEmployeeDataTable(departmentId = null, resetNumbering = false) {
                if ($.fn.DataTable.isDataTable('#departmentTable')) {
                    $('#departmentTable').DataTable().destroy();
                }

                let page = 1;
                let isLoading = false;

                byDepartmentEmployeeTable = $('#departmentTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    scrollY: "400px",
                    scrollCollapse: true,
                    deferRender: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2
                    },
                    order: [
                        [0, 'asc']
                    ],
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
                    columns: [{
                            data: 'no',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'picture',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'first_name'
                        },
                        {
                            data: 'last_name'
                        },
                        {
                            data: 'branch_id'
                        },
                        {
                            data: 'station'
                        },
                        {
                            data: 'company'
                        },
                        {
                            data: 'department'
                        },
                        {
                            data: 'position'
                        },
                        {
                            data: 'staff_no'
                        },
                        {
                            data: 'email'
                        },
                        {
                            data: 'company_doj'
                        },
                        {
                            data: 'min_hours'
                        },
                        {
                            data: 'max_hours'
                        },
                        {
                            data: 'annual_leave'
                        },
                        {
                            data: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ]
                });

                function loadMoreData(departmentId) {
                    if (isLoading) return;
                    isLoading = true;
                    $("#loading").show();

                    $.ajax({
                        url: `/get-employee-data?page=${page}`,
                        type: "GET",
                        data: {
                            department_id: departmentId
                        },
                        success: function(response) {
                            if (response.data.length > 0) {
                                let newData = response.data.map((item, index) => {
                                    item.no = resetNumbering ? index + 1 :
                                        byDepartmentEmployeeTable.rows().count() + index + 1;
                                    return item;
                                });

                                console.log("New Data to Add:", newData);

                                byDepartmentEmployeeTable.clear().rows.add(newData).draw();
                                page = resetNumbering ? 2 : page + 1;
                            }
                            isLoading = false;
                            $("#loading").hide();
                        },
                        error: function() {
                            isLoading = false;
                            $("#loading").hide();
                        }
                    });
                }

                loadMoreData(departmentId);

                $('#departmentTable_wrapper .dataTables_scrollBody').on('scroll', function() {
                    let scrollPosition = $(this).scrollTop() + $(this).height();
                    let scrollHeight = $(this)[0].scrollHeight;

                    if (scrollPosition >= scrollHeight - 50) {
                        loadMoreData(departmentId);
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




        });
    </script>
@endpush
