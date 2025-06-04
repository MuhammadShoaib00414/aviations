<style>
    .accordion-button::after{
        display: none;
    }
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

    .sub-module-bg {
        background-color: #d1ecf1;
    }

    .permission-bg {
        background-color: #cfe2f3;
    }

    .select-all-container {
        text-align: right;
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

    .checkbox-containers input:disabled:checked {
        display: none;
    }

    .checkbox-containers:has(> input:disabled:checked)::before {
        width: 15px;
        height: 15px;
        display: inline-block;
        color: white;
        line-height: 15px;
        position: relative;
        content: "✔";
        text-align: center;
        background: green;
        border-radius: 3px;
    }
</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>

<ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
    <li class="nav-item-inner ms-1" role="presentation">
        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
            class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active"
            href="#generalTab" id="">
            {{ __('General') }}
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative"
            href="#modules-permissions" id="=">
            {{ __('Airline/Airport') }}
            <span class="underline"></span>
        </a>
    </li>
</ul>

<div class="tab-content">
    @can('General Info Asset')
        <div class="tab-pane fade active show" id="generalTab" aria-labelledby="assetTab">
            <div class="card-body">
                @can('Staff Profile Permission Edit')
                    <div class="d-flex justify-content-end">
                        <div class="form-check form-switch d-flex align-items-center w-225px">
                            <label class="form-check-label fw-medium w-100 mb-0" for="PermissionEditEnabledBtn">
                                Edit Permissions
                            </label>
                            <input class="form-check-input" type="checkbox" id="PermissionEditEnabledBtn">
                        </div>
                        <button id="PermissionEditBtn" type="button"data-id="{{ $employee->id }}"
                            data-role-id="{{ $role->id }}"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center d-none">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                @endcan
                {{-- <div class="data-table table-responsive">
                    <table class="table tableStandard table-striped table-sm mb-0" id="StaffProfilePermissionTable">
                        <thead>
                            <tr>
                                <th style="background: #2e4362 !important;color:white !important" class="align-middle">
                                    Module</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div> --}}
                <div class="data-table table-responsive">
                    <div id="StaffProfilePermissionTable"></div>
                </div>


            </div>
        </div>
    @endcan
    <div class="tab-pane fade" id="modules-permissions" role="tabpanel">
        @include('pages.apps.hr-module.staff-list.module-permissions')
    </div>
</div>

<script>
    $(document).ready(function() {
        $(document).on('change', '.select-all', function() {
            const target = $(this).data('target');
            $(target).prop('checked', this.checked);
        });

        $(document).on('change', "input[type='checkbox']", function() {
            const checkbox = $(this);
            const isChecked = checkbox.is(':checked');

            // Handle parent-to-child propagation
            if (checkbox.hasClass('module-checkbox')) {
                // Module checkbox changed - update all submodules, links, sublinks and permissions
                const moduleId = checkbox.data('id');
                $(`.module-${moduleId}`).prop('checked', isChecked);
            } else if (checkbox.hasClass('submodule-checkbox')) {
                // Submodule checkbox changed - update all links, sublinks and permissions
                const submoduleId = checkbox.val();
                $(`.submodule-${submoduleId}`).prop('checked', isChecked);
            } else if (checkbox.attr('id') && checkbox.attr('id').startsWith('link-')) {
                // Link checkbox changed - update all sublinks and permissions
                const linkId = checkbox.val();
                $(`.link-${linkId}`).prop('checked', isChecked);
            } else if (checkbox.attr('id') && checkbox.attr('id').startsWith('sublink-')) {
                // Sublink checkbox changed - update all permissions
                const sublinkId = checkbox.val();
                $(`.sublink-${sublinkId}`).prop('checked', isChecked);
            }

            // Handle child-to-parent propagation
            if (isChecked) {
                // Get all classes of the current checkbox
                const classes = checkbox.attr('class') ? checkbox.attr('class').split(' ') : [];

                // Check parent checkboxes
                classes.forEach(cls => {
                    if (cls.startsWith('module-')) {
                        $(`#module-${cls.replace('module-', '')}`).prop('checked', true);
                    } else if (cls.startsWith('submodule-')) {
                        $(`#submodule-${cls.replace('submodule-', '')}`).prop('checked', true);
                    } else if (cls.startsWith('link-')) {
                        $(`#link-${cls.replace('link-', '')}`).prop('checked', true);
                    } else if (cls.startsWith('sublink-')) {
                        $(`#sublink-${cls.replace('sublink-', '')}`).prop('checked', true);
                    }
                });

                // Special case: If a permission is checked, check its sublink
                if (checkbox.attr('id') && checkbox.attr('id').includes('permission-')) {
                    const sublinkClass = checkbox.attr('class').match(/sublink-\d+/);
                    if (sublinkClass) {
                        $(`#${sublinkClass[0].replace('sublink-', 'sublink-')}`).prop('checked', true);
                    }
                }
            } else {
                // Get all classes of the current checkbox
                const classes = checkbox.attr('class') ? checkbox.attr('class').split(' ') : [];

                // Uncheck parent checkboxes if no children are checked
                classes.forEach(cls => {
                    if (cls.startsWith('module-')) {
                        const moduleId = cls.replace('module-', '');
                        if ($(`.module-${moduleId}:checked`).length === 0) {
                            $(`#module-${moduleId}`).prop('checked', false);
                        }
                    } else if (cls.startsWith('submodule-')) {
                        const submoduleId = cls.replace('submodule-', '');
                        if ($(`.submodule-${submoduleId}:checked`).length === 0) {
                            $(`#submodule-${submoduleId}`).prop('checked', false);
                        }
                    } else if (cls.startsWith('link-')) {
                        const linkId = cls.replace('link-', '');
                        if ($(`.link-${linkId}:checked`).length === 0) {
                            $(`#link-${linkId}`).prop('checked', false);
                        }
                    } else if (cls.startsWith('sublink-')) {
                        const sublinkId = cls.replace('sublink-', '');
                        if ($(`.sublink-${sublinkId}:checked`).length === 0) {
                            $(`#sublink-${sublinkId}`).prop('checked', false);
                        }
                    }
                });
            }
        });






        // Edit Permission Checkbox Here

        $(document).on('change', "#PermissionEditEnabledBtn", function() {
            const allPermissionInputs = document.querySelectorAll('input[name="permissions[]"]');
            allPermissionInputs.forEach(input => {
                input.disabled = !this.checked;
                if (this.checked) {
                    $('#PermissionEditBtn').removeClass('d-none')
                } else {
                    $('#PermissionEditBtn').addClass('d-none')

                }
            });
        })


        // Update Permission Here

        $(document).on('click', '#PermissionEditBtn', function() {

            const EmployeeID = $(this).data('id');
            const RoleID = $(this).data('role-id');

            let selectedPermissions = [];
            $("#StaffProfilePermissionTable tbody")
                .find('input[name="permissions[]"]:checked')
                .each(function() {
                    selectedPermissions.push(parseInt($(this).val()));
                });

            $(this).prop('disabled', true);

            $.ajax({
                url: '{{ url('/update-user-permission') }}/' + EmployeeID,
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    RoleID: RoleID,
                    permissions: selectedPermissions
                },
                success: function(response) {
                    $("#PermissionEditBtn").prop('disabled', false);

                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                    } else {
                        alert('Failed to update the role.');
                    }
                },
                error: function() {
                    alert('An error occurred.');
                },
            });


        })


        // Permission Tab Button Here
        let isPermissionFetch = false;
        $(document).on("click", "#PermissionTabBtn", function() {
            if (!isPermissionFetch) {
                const staffId = $(this).data('id'); // <- get staff ID from button
                fetchPermission(staffId); // <- pass staff ID
                isPermissionFetch = true;
            }
        });
        // Fetch Permission Function Here

        function fetchPermission() {

            const employee = @json($employee);
            const role = @json($role);
            $("#StaffProfilePermissionTable").find("tbody").html(
                '<tr><td colspan="7" class="text-center">loading permissions...</td></tr>'
            );

            $.ajax({
                url: "{{ route('get-role-permissions') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    role_id: role.id,
                    employee_id: employee.id
                },
                success: function(response) {
                    console.log("Response from server:", response);
                    if (!response.permissionsByModule || !Array.isArray(response
                            .permissionsByModule)) {
                        console.error("permissionsByModule data missing or not an array");
                        return;
                    }

                    let tabNav =
                        '<ul class="nav nav-tabs nav-line-tabs mb-3" id="moduleTabs" role="tablist">';
                    let tabContent = '<div class="tab-content" id="moduleTabContent">';

                    response.permissionsByModule.forEach(function(module, index) {
                        tabNav += `
                    <li class="nav-item-inner" role="presentation">
                        <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 ${index === 0 ? 'active' : ''}" id="tab-${module.permission_id}" 
                                data-bs-toggle="tab" data-bs-target="#module-${module.permission_id}" 
                                type="button" role="tab" aria-controls="module-${module.permission_id}" 
                                aria-selected="${index === 0 ? 'true' : 'false'}">
                            ${module.name}
                        </a>
                    </li>
                `;

                        tabContent += `
                    <div class="tab-pane fade ${index === 0 ? 'show active' : ''}" id="module-${module.permission_id}" 
                         role="tabpanel" aria-labelledby="tab-${module.permission_id}">
                        <div class="accordion" id="accordion-${module.permission_id}">
                `;

                        module.children.forEach(function(subModule, subIndex) {
                            tabContent += `
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-${subModule.permission_id}">
                                <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse-${subModule.permission_id}" aria-expanded="false"
                                        aria-controls="collapse-${subModule.permission_id}">
    <span>${subModule.name}</span>

                                </button>
                            </h2>
                           <div id="collapse-${subModule.permission_id}" class="accordion-collapse collapse"
     aria-labelledby="heading-${subModule.permission_id}">
                                <div class="accordion-body">
                                    <table class="table tableStandard table-striped table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th class="align-middle" style="width: 20%;">Link</th>
                                                <th class="align-middle" style="width: 20%;">Sublink</th>
                                                <th class="align-middle">Create</th>
                                                <th class="align-middle">View</th>
                                                <th class="align-middle">Edit</th>
                                                <th class="align-middle">Delete</th>
                                                <th class="align-middle">Export</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                    `;

                            subModule.children.forEach(function(link) {
                                link.children.forEach(function(sublink) {
                                    tabContent += `
                                <tr>
                                    <td style="border-right: 1px solid lightgray !important;width="20%">${link.name}</td>
                                    <td style="border: 1px solid lightgray !important;width="20%">${sublink.name}</td>
                                    <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Create', sublink, response.role_has_permissions)}</td>
                                    <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('View', sublink, response.role_has_permissions)}</td>
                                    <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Edit', sublink, response.role_has_permissions)}</td>
                                    <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Delete', sublink, response.role_has_permissions)}</td>
                                    <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Export', sublink, response.role_has_permissions)}</td>
                                </tr>
                            `;
                                });
                            });

                            tabContent += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    `;
                        });

                        tabContent += `
                        </div>
                    </div>
                `;
                    });

                    tabNav += '</ul>';
                    tabContent += '</div>';

                    $('#StaffProfilePermissionTable').html(tabNav + tabContent);
                },
                error: function(xhr, status, error) {
                    console.error("Failed to fetch permissions:", error);
                }
            });
        }

        function renderPermissionCheckbox(type, sublink, rolePermissions) {
            if (!sublink.children) return '';

            const permission = sublink.children.find(p => p.name.toLowerCase() === type.toLowerCase());
            if (!permission) return '';

            const isChecked = rolePermissions.includes(permission.permission_id) ? 'checked' : '';
            return `
        <div class="checkbox-containers align-items-center">
            <input type="checkbox" class="h-15px w-15px" disabled
                   id="${type.toLowerCase()}-permission-${permission.permission_id}"
                   value="${permission.permission_id}" name="permissions[]" ${isChecked}>
            <label class="mb-0 ms-2 h-15px"for="${type.toLowerCase()}-permission-${permission.permission_id}">${type}</label>
        </div>
    `;
        }

    })
</script>
