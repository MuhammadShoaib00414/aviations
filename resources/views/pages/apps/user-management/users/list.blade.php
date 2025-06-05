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

        .toggleTable table {
            background-color: white
        }

        #userTable_wrapper .dataTables_length {
            padding-right: 2.15rem !important;
        }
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
    <form action="" id="FilterForm">
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row justify-content-center">
                    <h4 class="text-muted">Filter Criteria</h4>
                    <hr class="m-0">
                    <div class="col me-4 mt-4">
                        <label class="ms-2 mb-0">First Name</label>
                        <input class="input rounded h-25px" name="employee_first_name" id="employee_first_name"
                            value="">
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Last Name</label>
                        <input class="input rounded h-25px" name="employee_last_name" id="employee_last_name"
                            value="">
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Department</label>
                        <select class="input rounded h-25px" name="department" id="department">
                            <option value="">Select Department</option>
                            @foreach ($departments as $dep)
                                <option value="{{ $dep->id }}">{{ $dep->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col mx-4 mt-4">
                        <label class="ms-2 mb-0">Role</label>
                        <select class="input rounded h-25px" name="employee_role" id="employee_role">
                            <option value="" selected>Select Role</option>
                            @foreach ($filteredRoles as $val)
                                <option value="{{ $val->id }}">{{ $val->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
            <div class="card-footer p-3">
                <div class="row">
                    <div class="col-12 mt-1 px-1 d-flex justify-content-end pe-lg-7">
                        <a href="jabascript:void(0)">
                            <button type="button" id="ResetBtn"
                                class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                                Reset
                                <i class="fa-refresh  fa-solid"></i></button>
                        </a>
                        <button type="button" id="SearchBtn"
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
            <div class="d-flex justify-content-end exportBtns pe-lg-9">
                <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
    <div class="data-table table-responsive  ">
        <table id="userTable" class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Picture</th>
                    <th class="text-center align-middle text-nowrap px-5">First Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Email</th>
                    <th class="text-center align-middle text-nowrap px-5">Base</th>
                    <th class="text-center align-middle text-nowrap px-5">User Role</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                    <th class="text-center align-middle text-nowrap px-5">Status</th>
                    {{-- <th class="text-center align-middle text-nowrap px-5">Privilige</th> --}}
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>

                {{-- @foreach ($employees as $employee)
                    <tr data-id="{{ $employee->id }}">
                        <td class="text-center align-middle text-nowrap px-5">{{ $loop->iteration }}</td>
                        <td class="align-middle text-nowrap px-5">
                            <span class="theme-avtar">
                                <img id="blah" width="35" src="{{ $employee->profileImage }}"
                                    loading="lazy" />
                            </span>
                        </td>
                        <td class="align-middle text-nowrap px-5">
                            <a href="{{ route('hr.profile.user', ['id' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                                target="_blank">
                                {{ $employee->first_name }}
                            </a>
                        </td>
                        <td class="align-middle text-nowrap px-5">
                            <a href="{{ route('hr.profile.user', ['id' => Illuminate\Support\Facades\Crypt::encrypt($employee->id)]) }}"
                                target="_blank">
                                {{ $employee->last_name }}
                            </a>
                        </td>
                        <td class="align-middle text-nowrap px-5">{{ $employee->email }}</td>
                        <td class="align-middle text-nowrap px-5">
                            @php
                                $airport_name = DB::table('airports')
                                    ->select('iata_code')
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

                                <a href="{{ route('permissions.assign', ['id' => $employee->id, 'user_id' => $employee->user->id]) }}"
                                    class="submitButton submitButton-green py-2 h-25px w-100px">
                                    Assigned Permission
                                </a>
                            </div>
                        </td>



                    </tr>
                @endforeach --}}



            </tbody>
        </table>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#department').select2({
                    dropdownAutoWidth: true,
                });
                $('#employee_role').select2();

                // Initialize DataTable
                function InitializeDataTable() {
                    window.userTable = $('#userTable').DataTable({
                        processing: true,
                        searching: true,
                        paging: true,
                        pageLength: 500,
                        lengthMenu: [
                            [10, 25, 50, 100, 500, -1],
                            [10, 25, 50, 100, 500, "All"]
                        ],

                        initComplete: function() {
                            const $tableWrapper = $('#userTable').closest(
                                '.dataTables_wrapper');
                            const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                                .first(); // Use first to avoid multiple matches
                            enableHorizontalScrollOnDrag($scrollBody);
                        },
                        buttons: [{
                                extend: 'excelHtml5',
                                title: () => "User-Modules",
                                filename: 'User-Modules_' + new Date().toISOString().slice(0, 10),
                                exportOptions: {
                                    columns: ':visible' // Export only visible columns
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: 'CSV',
                                title: () => "User-Modules"
                            },
                            {
                                extend: 'pdfHtml5',
                                title: () => "User-Modules",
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
                        ajax: {
                            url: '{{ route('admin-data') }}',
                            type: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                employee_first_name: $('#employee_first_name').val(),
                                employee_last_name: $('#employee_last_name').val(),
                                department: $('#department').val(),
                                employee_role: $('#employee_role').val(),
                            }
                        },
                        columns: [{
                                data: null,
                                name: 'id',
                                render: function(data, type, row, meta) {
                                    return meta.row + 1;
                                }
                            },
                            {
                                data: 'profile',
                                name: 'profile'
                            },
                            {
                                data: 'first_name',
                                name: 'first_name'
                            },
                            {
                                data: 'last_name',
                                name: 'last_name',
                            },
                            {
                                data: 'email',
                                name: 'email'
                            },
                            {
                                data: 'base',
                                name: 'base'
                            },
                            {
                                data: 'user_role',
                                name: 'user_role'
                            },
                            {
                                data: 'department',
                                name: 'department'
                            },
                            {
                                data: 'position',
                                name: 'position',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'action',
                                name: 'action',
                                class: 'text-center',
                                orderable: false,
                                searchable: false
                            }
                        ],
                        dom: 'lfrtip',
                        fixedHeader: true,
                        scrollX: true,
                        fixedColumns: {
                            leftColumns: 3
                        }
                    });
                }

                InitializeDataTable();

                // Search Function Here

                $(document).on('click', '#SearchBtn', function() {

                    if ($.fn.DataTable.isDataTable('#userTable')) {
                        let table = $('#userTable').DataTable();
                        table.destroy();
                    }

                    InitializeDataTable()

                })

                // Reset Function Here

                $(document).on('click', '#ResetBtn', function() {

                    $('#FilterForm')[0].reset();

                    $('#employee_role').val('').trigger('change')
                    $('#department').val('').trigger('change')

                    var table = $('#userTable').DataTable();

                    if ($.fn.DataTable.isDataTable('#userTable')) {
                        table.destroy();
                        $('#userTable tbody').empty();
                    }

                })






                // Export to CSV
                $('.exportCsv').on('click', function() {
                    window.userTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    window.userTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    window.userTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    window.userTable.button('.buttons-copy').trigger();
                });



                // Function to fetch permissions via AJAX
                // let debounceTimer;

                // function fetchPermissions(roleId, employeeId, row) {
                //     clearTimeout(debounceTimer);
                //     debounceTimer = setTimeout(() => {
                //         $.ajax({
                //             url: "{{ route('get-role-permissions') }}",
                //             method: "POST",
                //             data: {
                //                 _token: "{{ csrf_token() }}",
                //                 role_id: roleId,
                //                 employee_id: employeeId
                //             },
                //             success: function(response) {
                //                 console.log(response); // Debug response
                //                 if (response.success) {
                //                     let permissionsHtml = "";

                //                     response.permissionsByModule.forEach((module) => {
                //                         permissionsHtml += `
        //                         <tr>
        //                             <td rowspan="${module.row_span}" style="border-right: 1px solid lightgray !important;">
        //                                 <input type="checkbox" value="${module.permission_id}"
        //                                     name="permissions[]"
        //                                     id="module-${module.permission_id}"
        //                                     class="module-checkbox"
        //                                     data-module-id="${module.permission_id}"
        //                                     ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
        //                                 <label for="module-${module.permission_id}">${module.name}</label>
        //                             </td>
        //                     `;

                //                         // Render submodules
                //                         module.children.forEach((subModule,
                //                             subModuleIndex) => {
                //                             if (subModuleIndex > 0) {
                //                                 permissionsHtml += `<tr>`;
                //                             }

                //                             permissionsHtml += `
        //                             <td rowspan="${subModule.row_span}" style="border: 1px solid lightgray !important;">
        //                                 <input type="checkbox" value="${subModule.permission_id}"
        //                                     name="permissions[]"
        //                                     id="submodule-${subModule.permission_id}"
        //                                     class="submodule-checkbox"
        //                                     data-module-parent="${module.permission_id}"
        //                                     data-submodule-id="${subModule.permission_id}"
        //                                     ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : ''}>
        //                                 <label for="submodule-${subModule.permission_id}">${subModule.name}</label>
        //                             </td>
        //                         `;

                //                             // Render links
                //                             subModule.children.forEach((link,
                //                                 linkIndex) => {
                //                                 if (linkIndex > 0) {
                //                                     permissionsHtml +=
                //                                         `<tr>`;
                //                                 }

                //                                 permissionsHtml += `
        //                                 <td rowspan="${link.row_span}" style="border: 1px solid lightgray !important;">
        //                                     <input type="checkbox" value="${link.permission_id}"
        //                                         name="permissions[]"
        //                                         id="link-${link.permission_id}"
        //                                         class="link-checkbox"
        //                                         data-module-parent="${module.permission_id}"
        //                                         data-submodule-parent="${subModule.permission_id}"
        //                                         data-link-id="${link.permission_id}"
        //                                         ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
        //                                     <label for="link-${link.permission_id}">${link.name}</label>
        //                                 </td>
        //                             `;

                //                                 // Render sublinks
                //                                 link.children.forEach((
                //                                     subLink,
                //                                     subLinkIndex
                //                                 ) => {
                //                                     if (subLinkIndex >
                //                                         0) {
                //                                         permissionsHtml
                //                                             +=
                //                                             `<tr>`;
                //                                     }

                //                                     permissionsHtml
                //                                         += `
        //                                     <td style="border: 1px solid lightgray !important;">
        //                                         <input type="checkbox" value="${subLink.permission_id}"
        //                                             name="permissions[]"
        //                                             id="sublink-${subLink.permission_id}"
        //                                             class="sublink-checkbox"
        //                                             data-module-parent="${module.permission_id}"
        //                                             data-submodule-parent="${subModule.permission_id}"
        //                                             data-link-parent="${link.permission_id}"
        //                                             data-sublink-id="${subLink.permission_id}"
        //                                             ${response.role_has_permissions.includes(subLink.permission_id) ? 'checked' : ''}>
        //                                         <label for="sublink-${subLink.permission_id}">${subLink.name}</label>
        //                                     </td>
        //                                     <td style="border: 1px solid lightgray !important;">
        //                                 `;

                //                                     // Render permissions
                //                                     subLink.children
                //                                         .forEach((
                //                                             permission
                //                                         ) => {
                //                                             permissionsHtml
                //                                                 += `
        //                                         <input type="checkbox" value="${permission.permission_id}"
        //                                             name="permissions[]"
        //                                             id="permission-${permission.permission_id}"
        //                                             class="permission-checkbox"
        //                                             data-module-parent="${module.permission_id}"
        //                                             data-submodule-parent="${subModule.permission_id}"
        //                                             data-link-parent="${link.permission_id}"
        //                                             data-sublink-parent="${subLink.permission_id}"
        //                                             ${response.role_has_permissions.includes(permission.permission_id) ? 'checked' : ''}>
        //                                         <label for="permission-${permission.permission_id}">${permission.name}</label>
        //                                     `;
                //                                         });

                //                                     permissionsHtml
                //                                         += `</td>`;
                //                                     if (subLinkIndex >
                //                                         0) {
                //                                         permissionsHtml
                //                                             +=
                //                                             `</tr>`;
                //                                     }
                //                                 });

                //                                 if (linkIndex > 0) {
                //                                     permissionsHtml +=
                //                                         `</tr>`;
                //                                 }
                //                             });

                //                             if (subModuleIndex > 0) {
                //                                 permissionsHtml += `</tr>`;
                //                             }
                //                         });

                //                         permissionsHtml += `</tr>`;
                //                     });

                //                     row.child().find("tbody").html(permissionsHtml);
                //                     addCheckboxHandlers();
                //                     removeEmptyCheckboxes();
                //                 } else {
                //                     row.child().find("tbody").html(
                //                         '<tr><td colspan="7" class="text-center">Failed to load permissions.</td></tr>'
                //                     );
                //                 }
                //             },
                //             error: function() {
                //                 row.child().find("tbody").html(
                //                     '<tr><td colspan="7" class="text-center">An error occurred while fetching permissions.</td></tr>'
                //                 );
                //             }
                //         });
                //     }, 300); // 300ms debounce time
                // }

                // Function to handle checkbox interactions
                // function addCheckboxHandlers() {
                //     $('.module-checkbox').on('change', function() {
                //         const moduleId = $(this).data('module-id');
                //         const isChecked = $(this).prop('checked');

                //         $(`input[data-module-parent="${moduleId}"]`).prop('checked', isChecked);
                //     });

                //     $('.submodule-checkbox').on('change', function() {
                //         const submoduleId = $(this).data('submodule-id');
                //         const moduleId = $(this).data('module-parent');
                //         const isChecked = $(this).prop('checked');

                //         $(`input[data-submodule-parent="${submoduleId}"]`).prop('checked', isChecked);

                //         updateParentModuleCheckbox(moduleId);
                //     });

                //     $('.link-checkbox').on('change', function() {
                //         const linkId = $(this).data('link-id');
                //         const moduleId = $(this).data('module-parent');
                //         const submoduleId = $(this).data('submodule-parent');
                //         const isChecked = $(this).prop('checked');

                //         $(`input[data-link-parent="${linkId}"]`).prop('checked', isChecked);

                //         updateParentSubmoduleCheckbox(submoduleId);
                //         updateParentModuleCheckbox(moduleId);
                //     });

                //     $('.sublink-checkbox').on('change', function() {
                //         const sublinkId = $(this).data('sublink-id');
                //         const moduleId = $(this).data('module-parent');
                //         const submoduleId = $(this).data('submodule-parent');
                //         const linkId = $(this).data('link-parent');
                //         const isChecked = $(this).prop('checked');

                //         $(`input[data-sublink-parent="${sublinkId}"]`).prop('checked', isChecked);

                //         updateParentLinkCheckbox(linkId);
                //         updateParentSubmoduleCheckbox(submoduleId);
                //         updateParentModuleCheckbox(moduleId);
                //     });

                //     $('.permission-checkbox').on('change', function() {
                //         const moduleId = $(this).data('module-parent');
                //         const submoduleId = $(this).data('submodule-parent');
                //         const linkId = $(this).data('link-parent');
                //         const sublinkId = $(this).data('sublink-parent');

                //         updateParentSublinkCheckbox(sublinkId);
                //         updateParentLinkCheckbox(linkId);
                //         updateParentSubmoduleCheckbox(submoduleId);
                //         updateParentModuleCheckbox(moduleId);
                //     });
                // }

                // Function to remove empty checkboxes
                // function removeEmptyCheckboxes() {
                //     $('input[type="checkbox"]').each(function() {
                //         if (!$(this).val()) {
                //             $(this).closest('td').css('visibility',
                //                 'hidden'
                //             ); // Hide the entire <td> containing the checkbox without removing space
                //         }
                //     });
                // }

                // Function to update parent module checkbox
                // function updateParentModuleCheckbox(moduleId) {
                //     const $moduleCheckbox = $(`input[data-module-id="${moduleId}"]`);
                //     const $submodules = $(`input.submodule-checkbox[data-module-parent="${moduleId}"]`);
                //     const anyChecked = $submodules.filter(':checked').length > 0;
                //     $moduleCheckbox.prop('checked', anyChecked);
                // }

                // Function to update parent submodule checkbox
                // function updateParentSubmoduleCheckbox(submoduleId) {
                //     const $children = $(`input[data-submodule-parent="${submoduleId}"]`);
                //     const $submoduleCheckbox = $(`input[data-submodule-id="${submoduleId}"]`);
                //     const anyChecked = $children.filter(':checked').length > 0;
                //     $submoduleCheckbox.prop('checked', anyChecked);

                //     const moduleId = $submoduleCheckbox.data('module-parent');
                //     if (moduleId) {
                //         updateParentModuleCheckbox(moduleId);
                //     }
                // }

                // Function to update parent link checkbox
                // function updateParentLinkCheckbox(linkId) {
                //     const $children = $(`input[data-link-parent="${linkId}"]`);
                //     const $linkCheckbox = $(`input[data-link-id="${linkId}"]`);
                //     const anyChecked = $children.filter(':checked').length > 0;
                //     $linkCheckbox.prop('checked', anyChecked);

                //     const submoduleId = $linkCheckbox.data('submodule-parent');
                //     if (submoduleId) {
                //         updateParentSubmoduleCheckbox(submoduleId);
                //     }
                // }

                // Function to update parent sublink checkbox
                // function updateParentSublinkCheckbox(sublinkId) {
                //     const $children = $(`input[data-sublink-parent="${sublinkId}"]`);
                //     const $sublinkCheckbox = $(`input[data-sublink-id="${sublinkId}"]`);
                //     const anyChecked = $children.filter(':checked').length > 0;
                //     $sublinkCheckbox.prop('checked', anyChecked);

                //     const linkId = $sublinkCheckbox.data('link-parent');
                //     if (linkId) {
                //         updateParentLinkCheckbox(linkId);
                //     }
                // }

                // Event listener for row click to toggle permissions
                // $(document).on("click", ".toggleRow", function(e) {
                //     if (!$(e.target).is("select, button, input, label")) {
                //         const tr = $(this).closest('tr');
                //         const row = userTable.row(tr);
                //         const employeeId = $(this).data("id");
                //         const selectedRole = $(this).find('select[name="privilege"]').val();

                //         console.log("Employee ID:", employeeId); // Debug employeeId
                //         console.log("Selected Role:", selectedRole); // Debug selectedRole

                //         if (row.child.isShown()) {
                //             row.child.hide();
                //             tr.removeClass('shown');
                //         } else if (selectedRole) {
                //             userTable.rows().every(function() {
                //                 if (this.child.isShown()) {
                //                     this.child.hide();
                //                     $(this.node()).removeClass('shown');
                //                 }
                //             });

                //             const permissionTable = `
        //             <div class="data-table table-responsive align-top toggleTable">
        //                 <table class="table tableStandard table-striped table-sm mb-0 align-top">
        //                     <thead>
        //                         <tr>
        //                             <th>Module</th>
        //                             <th>Sub Modules</th>
        //                             <th>Links</th>
        //                             <th>Sub Links</th>
        //                             <th colspan="4">Permissions</th>
        //                         </tr>
        //                     </thead>
        //                     <tbody>
        //                         <tr><td colspan="7" class="text-center">Loading permissions...</td></tr>
        //                     </tbody>
        //                 </table>
        //             </div>
        //         `;

                //             row.child(permissionTable).show();
                //             tr.addClass('shown');

                //             // Fetch permissions via AJAX
                //             fetchPermissions(selectedRole, employeeId, row);
                //         }
                //     }
                // });

                // Event listener for user actions dropdown
                $(document).on('change', '.user-actions-select', function() {
                    var employeeId = $(this).data('id');
                    var userId = $(this).data('user-id');
                    var selectedAction = $(this).val();
                    var selectElement = $(this);

                    if (selectedAction === 'View Logs') {
                        window.location.href = '/user/' + userId + '/logs';
                        return;
                    }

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
                                        if (response.success === true) {
                                            location.reload();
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

                // Event listener for save button
                // $(document).on('click', '.save-btn', function() {
                //     let employeeId = $(this).data('id');
                //     let selectedRoleId = $('#privilege_' + employeeId).val();
                //     let userId = $(this).data('user-id');

                //     let selectedPermissions = [];
                //     $(this)
                //         .closest('tr')
                //         .next()
                //         .find('input[name="permissions[]"]:checked')
                //         .each(function() {
                //             selectedPermissions.push(parseInt($(this).val()));
                //         });

                //     $.ajax({
                //         url: '{{ url('/update-user-type') }}/' + employeeId,
                //         type: 'POST',
                //         data: {
                //             _token: '{{ csrf_token() }}',
                //             privilege: selectedRoleId,
                //             permissions: selectedPermissions
                //         },
                //         success: function(response) {
                //             if (response.success) {
                //                 location.reload();
                //             } else {
                //                 alert('Failed to update the role.');
                //             }
                //         },
                //         error: function() {
                //             alert('An error occurred.');
                //         },
                //     });
                // }); 
            });
        </script>
    @endpush
</x-default-layout>
