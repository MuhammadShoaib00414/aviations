<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#byDepartment_all" data-bs-toggle="tab"
           class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active"
           tabindex="-1"> All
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
    <div class="tab-pane fade show active" id="byDepartment_all" role="tabpanel"
         aria-labelledby="flightsTab-tab">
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
{{--    <div class="tab-pane fade" id="byDepartment_airport" role="tabpanel" aria-labelledby="flightsTab-tab">--}}
{{--        Department--}}
{{--    </div>--}}
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            // by Department

            var departmentTable

            $(document).on('click', '#departmentTab', function () {
                initializeDepartmentEmployeeDataTable();
            });

            $(document).on('click', '.filter-department', function () {
                var departmentId = $(this).data('id'); // Get department ID

                // Remove "active" class from all department filters
                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');

                // Add "active" class to clicked tab
                $(this).addClass('active').attr('aria-selected', 'true');

                // Initialize table with selected department
                initializeDepartmentEmployeeDataTable(departmentId);
            });

            $(document).on('click', '[href="#byDepartment_all"]', function () {
                // Remove "active" from all department tabs
                $('.filter-department, .nav-link.subNav').removeClass('active').attr('aria-selected', 'false');

                // Mark "All" tab as active
                $(this).addClass('active').attr('aria-selected', 'true');

                // Show all departments (no filter)
                initializeDepartmentEmployeeDataTable(null);
            });

            function initializeDepartmentEmployeeDataTable(departmentId = null) {
                if ($.fn.DataTable.isDataTable('#departmentTable')) {
                    $('#departmentTable').DataTable().destroy();
                }

                $('#departmentTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 50,
                    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: { leftColumns: 2 },
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            title: () => "Department-Staff-List",
                            filename: 'Department-Staff-List_' + new Date().toISOString().slice(0, 10),
                            exportOptions: { columns: ':visible' }
                        }
                    ],
                    ajax: {
                        url: "{{ url('get-employee-data') }}",
                        type: "GET",
                        data: function (d) {
                            d.department_id = departmentId;
                        }
                    },
                    columns: [
                        // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        {data: 'no', name: 'no', orderable: false, searchable: false},
                        { data: 'picture', name: 'picture', orderable: false, searchable: false },
                        { data: 'first_name', name: 'first_name' },
                        { data: 'last_name', name: 'last_name' },
                        { data: 'branch_id', name: 'branch_id' },
                        { data: 'station', name: 'station' },
                        { data: 'company', name: 'company' },
                        { data: 'department', name: 'department' },
                        { data: 'position', name: 'position' },
                        { data: 'staff_no', name: 'staff_no' },
                        { data: 'email', name: 'email' },
                        { data: 'company_doj', name: 'company_doj' },
                        { data: 'min_hours', name: 'min_hours' },
                        { data: 'max_hours', name: 'max_hours' },
                        { data: 'annual_leave', name: 'annual_leave' },
                        { data: 'actions', name: 'actions', orderable: false, searchable: false }
                    ],
                });
            }




        });

    </script>
@endpush
