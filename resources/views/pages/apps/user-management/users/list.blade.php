<x-default-layout>
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(0%) scale(0.95) !important;
            background-color: #ffffff;
            padding: 0rem;
            color: #032e66;
            height: 7px;
        }

        .select-all-container {
            text-align: right;
            /* Align the Select All checkbox to the right */
        }
<<<<<<< HEAD
=======

        .sticky-employee-row {
            position: sticky !important;
            top: 37px !important;
            /* DataTable ke header ke baad */
            background-color: white !important;
            z-index: 99;
            border-bottom: 1px solid #dee2e6;
        }

        #userTable td {
            padding: 3px 10px !important
        }

        .toggleTable table tr,
        .toggleTable table tr td {
            background-color: white !important
        }

        .table-striped>tbody>tr:nth-of-type(odd)>*,
        .table-striped>tbody>tr:nth-of-type(even)>* {
            --bs-table-bg-type: white !important;
        }

        .tableStandard tr:nth-child(even),
        .tableStandard tr:nth-child(odd),
        {
        background: #ffffff !important;
        }
        .toggleTable table{
            background-color: white
        }
>>>>>>> 7f69835142e0edee90f6cd5e9e869ed2f44b6b9a
    </style>


    @section('title')
        User Admin
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">User Admin</a></li>
            </ul>
        </div>
    </div>
    <form method="GET" action="{{ route('admin-list') }}">
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">First Name</label>
                        <input class="input rounded h-25px" name="employee_first_name" id="input4"
                            value="{{ request('employee_first_name') }}">
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Last Name</label>
                        <input class="input rounded h-25px" name="employee_last_name" id="input4"
                            value="{{ request('employee_last_name') }}">
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Department</label>
                        <select class="input rounded h-25px" name="department">
                            <option value="">All</option>
                            @foreach ($departments as $dep)
                                <option value="{{ $dep->id }}"
                                    {{ request('department') == $dep->id ? 'selected' : '' }}>{{ $dep->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Privilege</label>
                        <select class="input rounded h-25px" name="employee_role">
                            <option value="" selected>All</option>
                            @foreach ($filteredRoles as $val)
                                <option value="{{ $val->id }}"
                                    {{ request('employee_role') == $val->id ? 'selected' : '' }}>{{ $val->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-12 mt-1 px-1 d-flex justify-content-end pe-lg-6">
                        <a href="{{ route('admin-list') }}">
                            <button type="button"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                                Reset
                                <i class="fa-refresh  fa-solid"></i></button>
                        </a>
                        <button type="submit"
                            class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">

                            Search
                            <i class="fa-search  fa-solid"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>


    <div class="row mt-2">
        <div class="col-12 mt-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                        id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                        id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                    data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                    data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table id="userTable" class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Picture</th>
                    <th class="text-center align-middle text-nowrap px-5">First Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Email</th>
                    <th class="text-center align-middle text-nowrap px-5">Base</th>
                    <th class="text-center align-middle text-nowrap px-5">User Role</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    <th class="text-center align-middle text-nowrap px-5">Privilige</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($employees as $employee)
                    <tr class="toggleRow" data-id="{{ $employee->id }}">
                        <td class="align-middle text-nowrap px-5">{{ $loop->iteration }}</td>
                        <td class="align-middle text-nowrap px-5">
                            <span class="theme-avtar">
                                <img id="blah" width="35" src="{{ $employee->profileImage }}" />
                            </span>
                        </td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->first_name }}</td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->last_name }}</td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->user->email }}</td>
                        <td class="align-middle text-nowrap px-5">
                            @php
                                $airport_name = DB::table('airports')
                                    ->where('id', $employee->user?->airport_id)
                                    ->first();
                                if ($airport_name) {
                                    echo $airport_name->iata_code;
                                } else {
                                    echo 'N/A';
                                }
                            @endphp
                        </td>
                        <td class="align-middle text-nowrap px-5">
                            {{ $employee->user->type }}
                        </td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->department->name ?? '-' }}
                        </td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->position->name ?? '-' }}
                        </td>
                        <td class="align-middle text-nowrap px-5">
                            @if ($employee->is_active == 1)
                                <span class="badge badge-light-success">Activated</span>
                            @else
                                <span class="badge badge-light-danger">Deactivated</span>
                            @endif
                        </td>
                        <td class="text-start toggleRow">
                            <div class="d-flex justify-content-center align-items-center">
                                <select name="privilege" class="input rounded w-150px h-25px"
                                    id="privilege_{{ $employee->id }}">
                                    <option value="" disabled selected>Select a role</option>
                                    @foreach ($filteredRoles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ $employee->user->type == $role->name ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>

                <tr class="toggleRow" data-id="{{ $employee->id }}">
                    <td class="text-center align-middle text-nowrap px-5">{{ $loop->iteration }}</td>
                    <td class="text-center align-middle text-nowrap px-5">
                        <span class="theme-avtar">
                            <img id="blah" width="35"
                                src="{{ isset($employee->user) && !empty($employee->user->avatar) ? asset('uploads/avatar/' . $employee->user->avatar) : asset('uploads/avatar/avatar.png') }}" />

                        </span>
                    </td>
                    <td class="text-center align-middle text-nowrap px-5">{{ $employee->first_name }}</td>
                    <td class="text-center align-middle text-nowrap px-5">{{ $employee->last_name }}</td>
                    <td class="text-center align-middle text-nowrap px-5">{{ $employee->user->email }}</td>
                    <td class="text-center align-middle text-nowrap px-5">
                        @php
                        $airport_name = DB::table('airports')
                        ->where('id', $employee->user?->airport_id)
                        ->first();
                        if ($airport_name) {
                        echo $airport_name->iata_code;
                        } else {
                        echo 'N/A';
                        }
                        @endphp
                    </td>
                    <td class="text-center align-middle text-nowrap px-5">
                        {{ $employee->user->type }}
                    </td>
                    <td class="text-center align-middle text-nowrap px-5">{{ $employee->department->name ?? '-' }}</td>
                    <td class="text-center align-middle text-nowrap px-5">{{ $employee->position->name ?? '-'}}</td>
                    <td class="text-center align-middle text-nowrap px-5">
                        @if($employee->is_active == 1)
                        <span class="badge badge-light-success">Activated</span>
                        @else
                        <span class="badge badge-light-danger">Deactivated</span>
                        @endif
                    </td>
                    <td class="text-start toggleRow">
                        <div class="d-flex justify-content-center align-items-center">
                            <select name="privilege" class="input rounded w-200px h-25px" id="privilege_{{ $employee->id }}">
                                <option value="" disabled selected>Select a role</option>
                                @foreach($filteredRoles as $role)
                                <option value="{{ $role->id }}" {{ $employee->user->type == $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                                @endforeach
                            </select>

                            <!-- <button type="button" class="btn btn-sm btn-success ms-2 save-btn" data-id="{{ $employee->id }}">Save</button>
                              -->
                                <button type="button"
                                    class="submitButton submitButton-green py-2 h-25px w-50px save-btn"
                                    data-id="{{ $employee->id }}"
                                    data-user-id="{{ $employee->user->id }}">Save</button>

                            </div>
                        </td>
                        <td class="align-middle text-nowrap px-5">
                            <div class="d-flex justify-content-center align-items-center">
                                <select name="user_actions" class="input rounded w-150px h-25px user-actions-select"
                                    id="user_actions_{{ $employee->id }}" data-id="{{ $employee->id }}"
                                    data-user-id="{{ $employee->user->id }}">
                                    <option value="">Select an action</option>
                                    <option value="Delete staff">Delete staff</option>
                                    <option value="Bypass Proxy">Bypass Proxy</option>
                                    <option value="Permanent delete staff">Permanent delete staff</option>
                                    <option value="Activate staff">Activate staff</option>
                                    <option value="Reset password">Reset password</option>
                                    <option value="Forget device">Forget device</option>
                                    <option value="Delete session">Delete session</option>
                                    <option value="Block IP">Block IP</option>
                                    <option value="View Logs">View Logs</option>
                                    <option value="View Demographics">View Demographics</option>
                                </select>
                            </div>
                        </td>



                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {

                window.userTable = $('#userTable').DataTable({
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
                        leftColumns: 3
                    }
                });

                $(document).on("click", ".toggleRow", function(e) {
                    if (!$(e.target).is("select, button, input, label")) {
                        const tr = $(this).closest('tr');
                        const row = userTable.row(tr);
                        const employeeId = $(this).data("id");
                        const selectedRole = $(this).find('select[name="privilege"]').val();

                        if (row.child.isShown()) {
                            row.child.hide();
                            tr.removeClass('shown sticky-employee-row');
                        } else if (selectedRole) {
                            userTable.rows().every(function() {
                                if (this.child.isShown()) {
                                    this.child.hide();
                                    $(this.node()).removeClass('shown sticky-employee-row');
                                }
                            });

                    if (row.child.isShown()) {
                        row.child.hide();
                        tr.removeClass('shown');
                    } else if (selectedRole) {
                        userTable.rows().every(function() {
                            if (this.child.isShown()) {
                                this.child.hide();
                                $(this.node()).removeClass('shown');
                            }
                        });

                        const permissionTable = `
                    <div class="data-table table-responsive align-top toggleTable">
                        <table class="table tableStandard table-striped table-sm mb-0 align-top">
                            <thead>
                                <tr>
                                    <th>Module</th>
                                    <th>Sub Modules</th>
                                    <th>Links</th>
                                    <th>Sub Links</th>
                                    <th colspan="4">Permissions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                `;

                        row.child(permissionTable).show();
                        tr.addClass('shown');
                        // fetchPermissions(selectedRole, employeeId, $(row.child()));
                    }
                }
            });
        });
        $(document).on('change', '.user-actions-select', function() {
            var employeeId = $(this).data('id');
            var userId = $(this).data('user-id');
            var selectedAction = $(this).val();
            var selectElement = $(this);
            if (selectedAction !== "") {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to perform the '" + selectedAction + "' action?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, do it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        if (selectedAction === 'View Logs') {
                            window.location.href = '/user/' + userId + '/logs';
                            return;
                        }
                    }
                });
            });
            $(document).on('change', '.user-actions-select', function() {
                var employeeId = $(this).data('id');
                var userId = $(this).data('user-id');
                var selectedAction = $(this).val();
                var selectElement = $(this);
                if (selectedAction !== "") {
                    Swal.fire({
                        title: 'Are you sure?',
                        text: "Do you want to perform the '" + selectedAction + "' action?",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, do it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (selectedAction === 'View Logs') {
                                window.location.href = '/user/' + userId + '/logs';
                                return;
                            }
                            $.ajax({
                                url: '/handle-user-action/' + employeeId,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    employee_id: employeeId,
                                    user_id: userId,
                                    user_actions: selectedAction
                                },
                                success: function(response) {
                                    console.log(response);
                                    if (response.success === true) {
                                        // Swal.fire(
                                        //     'Success!',
                                        //     'Action performed successfully.',
                                        //     'success'
                                        // ).then(() => {
                                        location.reload();
                                        // });
                                    } else {
                                        Swal.fire(
                                            'Error!',
                                            'Something went wrong. Please try again.',
                                            'error'
                                        );
                                    }
                                },
                                error: function(error) {
                                    console.error(error);
                                    Swal.fire(
                                        'Error!',
                                        'An unexpected error occurred.',
                                        'error'
                                    );
                                }
                            });
                        } else {
                            selectElement.val(''); // Reset select value if cancelled
                        }
                    });
                }
            });

            $(document).ready(function() {

                $('.save-btn').on('click', function() {
                    let employeeId = $(this).data('id');
                    let selectedRoleId = $('#privilege_' + employeeId).val();
                    let userId = $(this).data('user-id');

                    let selectedPermissions = [];
                    $(this)
                        .closest('tr')
                        .next()
                        .find('input[name="permissions[]"]:checked')
                        .each(function() {
                            selectedPermissions.push(parseInt($(this).val()));
                        });
                    // let selectedAction = $('#user_actions_' + employeeId).val(); // Get selected action value


                    $.ajax({
                        url: '{{ url('/update-user-type') }}/' + employeeId,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            privilege: selectedRoleId,
                            permissions: selectedPermissions,
                            // user_actions: selectedAction, // Add selectedAction here

                        },
                        success: function(response) {
                            if (response.success) {
                                // alert('Role updated successfully!');
                                location.reload();
                            } else {
                                alert('Failed to update the role.');
                            }
                        },
                        error: function() {
                            alert('An error occurred.');
                        },
                    });
                });


            });


            $(document).ready(function() {
                $(".toggleTable").hide();

                // Row click event to toggle the permissions table
                $(".toggleRow").on("click", function(e) {
                    // Ensure the target is not a select, button, or input element
                    if (!$(e.target).is("select, button, input, label")) {
                        // Get the next row for the current clicked row to toggle
                        const permissionRow = $(this).closest("tr").next().find(".toggleTable");
                        const employeeId = $(this).data("id");
                        const selectedRole = $(this).find('select[name="privilege"]').val();

                        // Close all other open permission tables
                        $(".toggleTable").not(permissionRow).slideUp(500);

                        // If the selected role exists, toggle the visibility of the permissions table
                        if (selectedRole) {
                            if (permissionRow.is(":visible")) {
                                permissionRow.slideUp(500);
                            } else {
                                // Fetch permissions and display
                                fetchPermissions(selectedRole, employeeId, permissionRow);
                            }
                        }
                    }
                });

                // When a role is changed, fetch permissions dynamically (without showing the table yet)
                $('select[name="privilege"]').change(function() {
                    const roleId = $(this).val();
                    const employeeId = $(this).closest("tr").data("id");

                    if (!roleId) return;

                    // Fetch permissions for the selected role, without showing the table immediately
                    fetchPermissions(roleId, employeeId, null);
                });



                // $('select[name="privilege"]').change(function() {
                //     let roleId = $(this).val();
                //     let employeeId = $(this).closest("tr").data("id");

                //     if (!roleId) return;
                function fetchPermissions(roleId, employeeId, permissionRow) {
                    $.ajax({
                        url: "{{ route('get-role-permissions') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            role_id: roleId,
                            employee_id: employeeId
                        },
                        success: function(response) {
                            if (response.success) {
                                let permissionsHtml = "";

                                response.permissionsByModule.forEach((module) => {
                                    permissionsHtml += `
        <tr>
            <td rowspan="${module.row_span}">
                <input type="checkbox" value="${module.permission_id}"
                       name="permissions[]"
                       id="module-${module.permission_id}"
                       class="module-checkbox"
                       data-module-id="${module.permission_id}"
                       ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
                <label for="module-${module.permission_id}">${module.name}</label>
            </td>
        `;

                                    module.children.forEach((subModule, subModuleIndex) => {
                                        if (subModuleIndex > 0) permissionsHtml += `<tr>`;

                                        permissionsHtml += `
            <td rowspan="${subModule.row_span}">
                <input type="checkbox" value="${subModule.permission_id}"
                       name="permissions[]"
                       id="submodule-${subModule.permission_id}"
                       class="submodule-checkbox"
                       data-module-parent="${module.permission_id}"
                       data-submodule-id="${subModule.permission_id}"
                       ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : ''}>
                <label for="submodule-${subModule.permission_id}">${subModule.name}</label>
            </td>
            `;

                                        subModule.children.forEach((link, linkIndex) => {
                                            if (linkIndex > 0) permissionsHtml +=
                                                `<tr>`;

                                            permissionsHtml += `
                <td rowspan="${link.row_span}">
                    <input type="checkbox" value="${link.permission_id}"
                           name="permissions[]"
                           id="link-${link.permission_id}"
                           class="link-checkbox"
                           data-module-parent="${module.permission_id}"
                           data-submodule-parent="${subModule.permission_id}"
                           data-link-id="${link.permission_id}"
                           ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
                    <label for="link-${link.permission_id}">${link.name}</label>
                </td>
                `;

                                            link.children.forEach((subLink,
                                                subLinkIndex) => {
                                                if (subLinkIndex > 0)
                                                    permissionsHtml +=
                                                    `<tr>`;

                                                permissionsHtml += `
                    <td>
                        <input type="checkbox" value="${subLink.permission_id}"
                               name="permissions[]"
                               id="sublink-${subLink.permission_id}"
                               class="sublink-checkbox"
                               data-module-parent="${module.permission_id}"
                               data-submodule-parent="${subModule.permission_id}"
                               data-link-parent="${link.permission_id}"
                               data-sublink-id="${subLink.permission_id}"
                               ${response.role_has_permissions.includes(subLink.permission_id) ? 'checked' : ''}>
                        <label for="sublink-${subLink.permission_id}">${subLink.name}</label>
                    </td>
                    <td>
                    `;

                                                subLink.children.forEach((
                                                    permission) => {
                                                    permissionsHtml
                                                        += `
                        <input type="checkbox" value="${permission.permission_id}"
                               name="permissions[]"
                               id="permission-${permission.permission_id}"
                               class="permission-checkbox"
                               data-module-parent="${module.permission_id}"
                               data-submodule-parent="${subModule.permission_id}"
                               data-link-parent="${link.permission_id}"
                               data-sublink-parent="${subLink.permission_id}"
                               ${response.role_has_permissions.includes(permission.permission_id) ? 'checked' : ''}>
                        <label for="permission-${permission.permission_id}">${permission.name}</label>
                        `;
                                                });

                                                permissionsHtml += `</td>`;
                                                if (subLinkIndex > 0)
                                                    permissionsHtml +=
                                                    `</tr>`;
                                            });

                                            if (linkIndex > 0) permissionsHtml +=
                                                `</tr>`;
                                        });

                                        if (subModuleIndex > 0) permissionsHtml += `</tr>`;
                                    });

                                    permissionsHtml += `</tr>`;
                                });

                                // Insert the permissions HTML into the table
                                $(`#userTable tr[data-id="${employeeId}"]`)
                                    .next()
                                    .find("tbody")
                                    .html(permissionsHtml);

                                addCheckboxHandlers();

                                // Remove empty checkboxes
                                removeEmptyCheckboxes();
                                if (permissionRow) {
                                    permissionRow.slideDown(500);
                                }

                                // $(`#userTable tr[data-id="${employeeId}"]`)
                                //     .next()
                                //     .find(".toggleTable")
                                //     .hide();
                            } else {
                                alert("Failed to fetch permissions.");
                            }
                        },
                        error: function() {
                            alert("An error occurred while fetching permissions.");
                        },
                    });
                }


                function addCheckboxHandlers() {
                    $('.module-checkbox').on('change', function() {
                        const moduleId = $(this).data('module-id');
                        const isChecked = $(this).prop('checked');

                        $(`input[data-module-parent="${moduleId}"]`).prop('checked', isChecked);
                    });

                    $('.submodule-checkbox').on('change', function() {
                        const submoduleId = $(this).data('submodule-id');
                        const moduleId = $(this).data('module-parent');
                        const isChecked = $(this).prop('checked');

                        $(`input[data-submodule-parent="${submoduleId}"]`).prop('checked', isChecked);

                        updateParentModuleCheckbox(moduleId);
                    });

                    $('.link-checkbox').on('change', function() {
                        const linkId = $(this).data('link-id');
                        const moduleId = $(this).data('module-parent');
                        const submoduleId = $(this).data('submodule-parent');
                        const isChecked = $(this).prop('checked');

                        $(`input[data-link-parent="${linkId}"]`).prop('checked', isChecked);

                        updateParentSubmoduleCheckbox(submoduleId);
                        updateParentModuleCheckbox(moduleId);
                    });

                    $('.sublink-checkbox').on('change', function() {
                        const sublinkId = $(this).data('sublink-id');
                        const moduleId = $(this).data('module-parent');
                        const submoduleId = $(this).data('submodule-parent');
                        const linkId = $(this).data('link-parent');
                        const isChecked = $(this).prop('checked');

                        $(`input[data-sublink-parent="${sublinkId}"]`).prop('checked', isChecked);

                        updateParentLinkCheckbox(linkId);
                        updateParentSubmoduleCheckbox(submoduleId);
                        updateParentModuleCheckbox(moduleId);
                    });

                    $('.permission-checkbox').on('change', function() {
                        const moduleId = $(this).data('module-parent');
                        const submoduleId = $(this).data('submodule-parent');
                        const linkId = $(this).data('link-parent');
                        const sublinkId = $(this).data('sublink-parent');

                        updateParentSublinkCheckbox(sublinkId);
                        updateParentLinkCheckbox(linkId);
                        updateParentSubmoduleCheckbox(submoduleId);
                        updateParentModuleCheckbox(moduleId);
                    });
                }

                function removeEmptyCheckboxes() {
                    $('input[type="checkbox"]').each(function() {
                        if (!$(this).val()) {
                            $(this).closest('td').css('visibility',
                                'hidden'
                            ); // Hide the entire <td> containing the checkbox without removing space
                        }
                    });
                }

                function updateParentModuleCheckbox(moduleId) {
                    const $moduleCheckbox = $(`input[data-module-id="${moduleId}"]`);

                    const $submodules = $(`input.submodule-checkbox[data-module-parent="${moduleId}"]`);

                    const anyChecked = $submodules.filter(':checked').length > 0;

                    $moduleCheckbox.prop('checked', anyChecked);
                }

                function updateParentSubmoduleCheckbox(submoduleId) {
                    const $children = $(`input[data-submodule-parent="${submoduleId}"]`);
                    const $submoduleCheckbox = $(`input[data-submodule-id="${submoduleId}"]`);

                    const anyChecked = $children.filter(':checked').length > 0;

                    $submoduleCheckbox.prop('checked', anyChecked);

                    const moduleId = $submoduleCheckbox.data('module-parent');
                    if (moduleId) {
                        updateParentModuleCheckbox(moduleId);
                    }
                }

                function updateParentLinkCheckbox(linkId) {
                    const $children = $(`input[data-link-parent="${linkId}"]`);
                    const $linkCheckbox = $(`input[data-link-id="${linkId}"]`);

                    const anyChecked = $children.filter(':checked').length > 0;

                    $linkCheckbox.prop('checked', anyChecked);

                    const submoduleId = $linkCheckbox.data('submodule-parent');
                    if (submoduleId) {
                        updateParentSubmoduleCheckbox(submoduleId);
                    }
                }

                function updateParentSublinkCheckbox(sublinkId) {
                    const $children = $(`input[data-sublink-parent="${sublinkId}"]`);
                    const $sublinkCheckbox = $(`input[data-sublink-id="${sublinkId}"]`);

                    const anyChecked = $children.filter(':checked').length > 0;

                    $sublinkCheckbox.prop('checked', anyChecked);

                    const linkId = $sublinkCheckbox.data('link-parent');
                    if (linkId) {
                        updateParentLinkCheckbox(linkId);
                    }
                }
            });
        </script>
    @endpush
</x-default-layout>
