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
@can('Staff Profile Permission Edit')
    <div class="d-flex justify-content-end">
        <div class="form-check form-switch d-flex align-items-center w-225px">
            <label class="form-check-label fw-medium w-100 mb-0" for="PermissionEditEnabledBtn">
                Edit Permissions
            </label>
            <input class="form-check-input" type="checkbox" id="PermissionEditEnabledBtn">
        </div>
        <button id="PermissionEditBtn" type="button"data-id="{{ $employee->id }}" data-role-id="{{ $role->id }}"
            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center d-none">Save
            <i class="fa-save fa-solid"></i></button>
    </div>
@endcan
<div class="data-table table-responsive">
    <table class="table tableStandard table-striped table-sm mb-0" id="StaffProfilePermissionTable">
        <thead>
            <tr>
                <th style="background: #2e4362 !important;color:white !important" class="align-middle">Module</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {



        // All CheckBox Selected Here

        $(document).on('change', '.select-all', function() {
            const target = $(this).data('target');
            $(target).prop('checked', this.checked);
        });



        // $(document).on('change', "input[type='checkbox']", function() {
        //     var moduleId = $(this).attr('id');
        //     var isChecked = $(this).is(':checked');
        //     if (isChecked) {
        //         $("." + moduleId).prop('checked', true);
        //     } else {
        //         $("." + moduleId).prop('checked', false);
        //     }
        // });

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
                fetchPermission()
                isPermissionFetch = true
            }
        })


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
                    // console.log(response);
                    if (response.success) {
                        let permissionsHtml = "";

                        // Module loop
                        response.permissionsByModule.forEach((module) => {
                            // Module row with collapse trigger
                            permissionsHtml += `
        <tr data-bs-toggle="collapse" data-bs-target="#collapse${module.permission_id}"
            aria-expanded="false" aria-controls="collapse${module.permission_id}">
            <td class="checkbox-containers align-items-center h-25px">
                <input disabled type="checkbox"  value="${module.permission_id}" name="permissions[]"
                    class="module-checkbox disabled-checkbox h-15px w-15px" data-id="${module.permission_id}"
                    id="module-${module.permission_id}"
                    ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
                <label class="mb-0 ms-2 h-15px" for="module-${module.permission_id}">${module.name}</label>
            </td>
        </tr>
        <tr class="collapse" id="collapse${module.permission_id}">
            <td style="padding:3px !important">
                <div class="data-table table-responsive">
                    <table class="table tableStandard table-striped table-sm mb-0">
                        <thead class="h-30px">
                            <tr>
                                <th class="align-middle">Sub Modules</th>
                                <th class="align-middle">Links</th>
                                <th class="align-middle">Sub Links</th>
                                <th class="align-middle" colspan="5">Permission</th>
                            </tr>
                        </thead>
                        <tbody>
        `;

                            // Sub-modules loop
                            module.children.forEach((subModule, subModuleIndex) => {
                                if (subModuleIndex > 0) {
                                    permissionsHtml += `<tr>`;
                                }

                                // Sub Module Name
                                permissionsHtml += `
            <td class="checkbox-containers align-items-center h-25px" rowspan="${subModule.row_span}" style="border-right: 1px solid lightgray !important;width:20%">
                <input type="checkbox" value="${subModule.permission_id}"
                    name="permissions[]"
                    disabled
                    class="module-${module.permission_id} submodule-checkbox h-15px w-15px"
                    data-id="${module.permission_id}"
                    id="submodule-${subModule.permission_id}"
                    ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : ''}>
                <label class="mb-0 ms-2 h-15px" for="submodule-${subModule.permission_id}">${subModule.name}</label>
            </td>
            `;

                                // Links and Permissions
                                subModule.children.forEach((subLink,
                                    subLinkIndex) => {
                                    if (subLinkIndex > 0) {
                                        permissionsHtml += `<tr>`;
                                    }

                                    // Link Name
                                    permissionsHtml += `
                <td class="checkbox-containers align-items-center h-25px" rowspan="${subLink.row_span}" style="border: 1px solid lightgray !important;width:20%">
                    ${subLink.name ? `
                    <input type="checkbox" value="${subLink.permission_id}"
                        name="permissions[]"
                        disabled
                        class="module-${module.permission_id} submodule-${subModule.permission_id} h-15px w-15px"
                        id="link-${subLink.permission_id}"
                        ${response.role_has_permissions.includes(subLink.permission_id) ? 'checked' : ''}>
                    <label class="mb-0 ms-2 h-15px" for="link-${subLink.permission_id}">${subLink.name}</label>
                    ` : ''}
                </td>
                `;

                                    // Sub-links
                                    subLink.children.forEach((subLink1,
                                        subLinkIndex1) => {
                                        if (subLinkIndex1 > 0) {
                                            permissionsHtml +=
                                                `<tr>`;
                                        }

                                        // Sub-link Name
                                        permissionsHtml += `
                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:20%">
                        ${subLink1.name ? `
                        <input type="checkbox" value="${subLink1.permission_id}"
                            name="permissions[]"
                            disabled
                            class="module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id}"
                            id="sublink-${subLink1.permission_id}"
                            ${response.role_has_permissions.includes(subLink1.permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px" for="sublink-${subLink1.permission_id}">${subLink1.name}</label>
                        ` : ''}
                    </td>
                    `;

                                        // Permissions
                                        permissionsHtml += `
                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:10%">
                        ${subLink1.children?.find(p => p.name === 'Create') ? `
                        <input disabled class="form-check-input1 module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id} sublink-${subLink1.permission_id}"
                            name="permissions[]" type="checkbox"
                            value="${subLink1.children.find(p => p.name === 'Create').permission_id}"
                            id="c-permission-${subLink1.children.find(p => p.name === 'Create').permission_id}"
                            ${response.role_has_permissions.includes(subLink1.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px"
                            for="c-permission-${subLink1.children.find(p => p.name === 'Create').permission_id}">Create</label>
                        ` : ''}
                    </td>

                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:10%">
                        ${subLink1.children?.find(p => p.name === 'View') ? `
                        <input disabled class="form-check-input1 module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id} sublink-${subLink1.permission_id}"
                            name="permissions[]" type="checkbox"
                            value="${subLink1.children.find(p => p.name === 'View').permission_id}"
                            id="v-permission-${subLink1.children.find(p => p.name === 'View').permission_id}"
                            ${response.role_has_permissions.includes(subLink1.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px"
                            for="v-permission-${subLink1.children.find(p => p.name === 'View').permission_id}">View</label>
                        ` : ''}
                    </td>

                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:10%">
                        ${subLink1.children?.find(p => p.name === 'Edit') ? `
                        <input disabled class="form-check-input1 module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id} sublink-${subLink1.permission_id}"
                            name="permissions[]" type="checkbox"
                            value="${subLink1.children.find(p => p.name === 'Edit').permission_id}"
                            id="e-permission-${subLink1.children.find(p => p.name === 'Edit').permission_id}"
                            ${response.role_has_permissions.includes(subLink1.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px"
                            for="e-permission-${subLink1.children.find(p => p.name === 'Edit').permission_id}">Edit</label>
                        ` : ''}
                    </td>

                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:10%">
                        ${subLink1.children?.find(p => p.name === 'Delete') ? `
                        <input disabled class="form-check-input1 module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id} sublink-${subLink1.permission_id}"
                            name="permissions[]" type="checkbox"
                            value="${subLink1.children.find(p => p.name === 'Delete').permission_id}"
                            id="d-permission-${subLink1.children.find(p => p.name === 'Delete').permission_id}"
                            ${response.role_has_permissions.includes(subLink1.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px"
                            for="d-permission-${subLink1.children.find(p => p.name === 'Delete').permission_id}">Delete</label>
                        ` : ''}
                    </td>

                    <td class="checkbox-containers align-items-center h-25px" style="border: 1px solid lightgray !important;width:10%">
                        ${subLink1.children?.find(p => p.name === 'Export') ? `
                        <input disabled class="form-check-input1 module-${module.permission_id} submodule-${subModule.permission_id} link-${subLink.permission_id} sublink-${subLink1.permission_id}"
                            name="permissions[]" type="checkbox"
                            value="${subLink1.children.find(p => p.name === 'Export').permission_id}"
                            id="d-permission-${subLink1.children.find(p => p.name === 'Export').permission_id}"
                            ${response.role_has_permissions.includes(subLink1.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                        <label class="mb-0 ms-2 h-15px"
                            for="d-permission-${subLink1.children.find(p => p.name === 'Export').permission_id}">Export</label>
                        ` : ''}
                    </td>
                    `;

                                        if (subLinkIndex1 > 0) {
                                            permissionsHtml +=
                                                `</tr>`;
                                        }
                                    });

                                    if (subLinkIndex > 0) {
                                        permissionsHtml += `</tr>`;
                                    }
                                });

                                if (subModuleIndex > 0) {
                                    permissionsHtml += `</tr>`;
                                }
                            });

                            // Close all opened tags
                            permissionsHtml += `
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
        `;
                        });

                        // Insert into DOM
                        $("#StaffProfilePermissionTable").find("tbody").html(permissionsHtml);

                    } else {
                        $("#StaffProfilePermissionTable").find("tbody").html(
                            '<tr><td colspan="7" class="text-center">Failed to load permissions.</td></tr>'
                        );
                    }
                },
                error: function() {
                    $("#StaffProfilePermissionTable").find("tbody").html(
                        '<tr><td colspan="7" class="text-center">An error occurred while fetching permissions.</td></tr>'
                    );
                }
            });



        }
    })
</script>
