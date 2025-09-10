<style>
    .accordion-button::after {
        display: none;
    }

    .form-check-input:checked {
        background-color: rgb(0, 89, 255);
        border-color: rgb(0, 89, 255);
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

    .loader-overlay {
        text-align: center;
        background: rgb(0 0 0 / 31%);
        position: fixed;
        z-index: 100000;
        height: 100vh;
        width: 100%;
        top: 0px;
        backdrop-filter: blur(3px);
        left: 0;
        display: none;
    }

    .plane-animation {
        width: 85px;
        padding: 17px;
        aspect-ratio: 1;
        border-radius: 50%;
        background: #3378b9;
        --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
        -webkit-mask: var(--_m);
        mask: var(--_m);
        -webkit-mask-composite: source-out;
        mask-composite: subtract;
        animation: l3 1s infinite linear;
        margin: auto;
        position: relative;
        top: 10%;
    }

    @keyframes l3 {
        to {
            transform: rotate(1turn)
        }
    }

    #sortableTableBody tr,
    .card-item {
        cursor: move;
    }

.ui-sortable-placeholder {
    background: #f8f9fa;
    border-radius: 8px;
    min-height: 120px;
    border: 2px dashed #0d6efd;
    visibility: visible !important;
}
.priority-cards{
    border: 2px dashed #606163;
}
.ui-sortable-placeholder.col-lg-3 {
    flex: 0 0 33.3333%;
    max-width: 33.3333%;
}
.ui-sortable-placeholder.col-lg-4 {
    flex: 0 0 25%;
    max-width: 25%;
}

</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<div id="permission-plane-loader" class="loader-overlay">
    <div class="plane-animation"></div>
</div>
<ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
    @can('Permissions Airline/Airport View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active"
                href="#modules-permissions" id="ModulePermissionTabBtn">
                {{ __('Authorized SLAs') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Permissions General View')
        <li class="nav-item-inner ms-1" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative "
                href="#generalTab" id="generalTabBTN">
                {{ __('General') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan
    @can('Permissions System Access View')
        <li class="nav-item-inner ms-3" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative"
                href="#system-permissions" id="SystemPermissionTabBtn">
                {{ __('Airline/Airport') }}
                <span class="underline"></span>
            </a>
        </li>
    @endcan


</ul>

<div class="tab-content">
    @can('Permissions Airline/Airport View')
        <div class="tab-pane fade active show" id="modules-permissions" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.module-permissions')
        </div>
    @endcan
    @can('Permissions General View')
        <div class="tab-pane fade " id="generalTab" aria-labelledby="assetTab">
            <div class="card-body pe-3 ps-4 py-2">
                @can('Permissions General Edit')
                    <div class="d-flex justify-content-end">
                        <div class="form-check form-switch d-flex align-items-center w-225px">
                            <label class="form-check-label fw-medium w-100 mb-0 ms-2" for="PermissionEditEnabledBtn">
                                Edit Permissions
                            </label>
                            <input class="form-check-input h-25px w-75px" type="checkbox" id="PermissionEditEnabledBtn">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button id="PermissionEditBtn" type="button"data-id="{{ $employee->id }}"
                            data-role-id="{{ $role?->id }}"
                            class="w-65px submitButton h-25px submitButton-green d-flex justify-content-between align-items-center d-none me-0">Save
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
    

    @can('Permissions System Access View')
        <div class="tab-pane fade" id="system-permissions" role="tabpanel">
            @include('pages.apps.hr-module.staff-list.system-permission')
        </div>
    @endcan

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

            // -------------------------------
            // ✅ PARENT TO CHILD PROPAGATION
            // -------------------------------
            if (checkbox.hasClass('module-checkbox')) {
                const moduleId = checkbox.data('id');
                $(`.module-${moduleId}`).prop('checked', isChecked);
            } else if (checkbox.hasClass('submodule-checkbox')) {
                const submoduleId = checkbox.val();
                $(`.submodule-${submoduleId}`).prop('checked', isChecked);
            } else if (checkbox.attr('id')?.startsWith('link-')) {
                const linkId = checkbox.val();
                $(`.link-${linkId}`).prop('checked', isChecked);
            } else if (checkbox.attr('id')?.startsWith('sublink-')) {
                const sublinkId = checkbox.val();
                $(`.sublink-${sublinkId}`).prop('checked', isChecked);
            }

            // -------------------------------
            // ✅ CHILD TO PARENT PROPAGATION
            // -------------------------------
            const classes = checkbox.attr('class') ? checkbox.attr('class').split(' ') : [];

            if (isChecked) {
                classes.forEach(cls => {
                    if (cls.startsWith('sublink-')) {
                        const sublinkId = cls.replace('sublink-', '');
                        $(`#sublink-${sublinkId}`).prop('checked', true);

                        const linkId = $(`#sublink-${sublinkId}`).data('link-id');
                        if (linkId) {
                            $(`#link-${linkId}`).prop('checked', true);

                            const submoduleId = $(`#link-${linkId}`).data('submodule-id');
                            if (submoduleId) {
                                $(`#submodule-${submoduleId}`).prop('checked', true);

                                const moduleId = $(`#submodule-${submoduleId}`).data(
                                    'module-id');
                                if (moduleId) {
                                    $(`#module-${moduleId}`).prop('checked', true);
                                }
                            }
                        }
                    } else if (cls.startsWith('link-')) {
                        const linkId = cls.replace('link-', '');
                        $(`#link-${linkId}`).prop('checked', true);
                    } else if (cls.startsWith('submodule-')) {
                        const submoduleId = cls.replace('submodule-', '');
                        $(`#submodule-${submoduleId}`).prop('checked', true);
                    } else if (cls.startsWith('module-')) {
                        const moduleId = cls.replace('module-', '');
                        $(`#module-${moduleId}`).prop('checked', true);
                    }
                });

                // Permission → Sublink
                if (checkbox.attr('id')?.includes('permission-')) {
                    const sublinkClass = checkbox.attr('class').match(/sublink-\d+/);
                    if (sublinkClass) {
                        const sublinkId = sublinkClass[0].replace('sublink-', '');
                        $(`#sublink-${sublinkId}`).prop('checked', true);
                    }
                }
            } else {
                // UNCHECK LOGIC: recursively go up and uncheck if no child is checked
                classes.forEach(cls => {
                    if (cls.startsWith('sublink-')) {
                        const sublinkId = cls.replace('sublink-', '');
                        if ($(`.sublink-${sublinkId}:checked`).length === 0) {
                            $(`#sublink-${sublinkId}`).prop('checked', false);

                            const linkId = $(`#sublink-${sublinkId}`).data('link-id');
                            if (linkId && $(`.link-${linkId}:checked`).length === 0) {
                                $(`#link-${linkId}`).prop('checked', false);

                                const submoduleId = $(`#link-${linkId}`).data('submodule-id');
                                if (submoduleId && $(`.submodule-${submoduleId}:checked`)
                                    .length === 0) {
                                    $(`#submodule-${submoduleId}`).prop('checked', false);

                                    const moduleId = $(`#submodule-${submoduleId}`).data(
                                        'module-id');
                                    if (moduleId && $(`.module-${moduleId}:checked`).length ===
                                        0) {
                                        $(`#module-${moduleId}`).prop('checked', false);
                                    }
                                }
                            }
                        }
                    }

                    if (cls.startsWith('link-')) {
                        const linkId = cls.replace('link-', '');
                        if ($(`.link-${linkId}:checked`).length === 0) {
                            $(`#link-${linkId}`).prop('checked', false);

                            const submoduleId = $(`#link-${linkId}`).data('submodule-id');
                            if (submoduleId && $(`.submodule-${submoduleId}:checked`).length ===
                                0) {
                                $(`#submodule-${submoduleId}`).prop('checked', false);

                                const moduleId = $(`#submodule-${submoduleId}`).data(
                                    'module-id');
                                if (moduleId && $(`.module-${moduleId}:checked`).length === 0) {
                                    $(`#module-${moduleId}`).prop('checked', false);
                                }
                            }
                        }
                    }

                    if (cls.startsWith('submodule-')) {
                        const submoduleId = cls.replace('submodule-', '');
                        if ($(`.submodule-${submoduleId}:checked`).length === 0) {
                            $(`#submodule-${submoduleId}`).prop('checked', false);

                            const moduleId = $(`#submodule-${submoduleId}`).data('module-id');
                            if (moduleId && $(`.module-${moduleId}:checked`).length === 0) {
                                $(`#module-${moduleId}`).prop('checked', false);
                            }
                        }
                    }

                    if (cls.startsWith('module-')) {
                        const moduleId = cls.replace('module-', '');
                        if ($(`.module-${moduleId}:checked`).length === 0) {
                            $(`#module-${moduleId}`).prop('checked', false);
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
            $("#StaffProfilePermissionTable")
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
        $(document).on("click", "#generalTabBTN", function() {
            if (!isPermissionFetch) {
                fetchPermission()
                isPermissionFetch = true
            }
        })


        // Fetch Permission Function Here

        //         function fetchPermission() {

        //             const employee = @json($employee);
        //             const role = @json($role);
        //             $("#StaffProfilePermissionTable").find("tbody").html(
        //                 '<tr><td colspan="7" class="text-center">loading permissions...</td></tr>'
        //             );

        //             $.ajax({
        //                         url: "{{ route('get-role-permissions') }}",
        //                         method: "POST",
        //                         data: {
        //                             _token: "{{ csrf_token() }}",
        //                             role_id: role.id,
        //                             employee_id: employee.id
        //                         },
        //                         success: function(response) {
        //                             console.log("Response from server:", response);
        //                             if (!response.permissionsByModule || !Array.isArray(response
        //                                     .permissionsByModule)) {
        //                                 console.error("permissionsByModule data missing or not an array");
        //                                 return;
        //                             }

        //                             let tabNav =
        //                                 '<ul class="nav nav-tabs nav-line-tabs mb-3" id="moduleTabs" role="tablist">';
        //                             let tabContent = '<div class="tab-content" id="moduleTabContent">';

        //                             response.permissionsByModule.forEach(function(module, index) {
        //                                 tabNav += `
        //                                 <li class="nav-item-inner" role="presentation">
        //                                     <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 ${index === 0 ? 'active' : ''}"
        //                                     id="tab-${module.permission_id}"
        //                                     data-bs-toggle="tab"
        //                                     data-bs-target="#module-${module.permission_id}">
        //                                         ${module.name}
        //                                     </a>
        //                                 </li>`;
        //                             });

        //                             tabContent += `
        //                 <div class="tab-pane fade ${index === 0 ? 'show active' : ''}" id="module-${module.permission_id}"
        //                      role="tabpanel" aria-labelledby="tab-${module.permission_id}">
        //                     <div class="accordion" id="accordion-${module.permission_id}">
        //                          <input disabled type="checkbox"  value="${module.permission_id}" name="permissions[]"
        //                 class="module-checkbox disabled-checkbox h-15px w-15px" data-id="${module.permission_id}"
        //                 id="module-${module.permission_id}"
        //                 ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
        //             `;

        //                             module.children.forEach(function(subModule, subIndex) {
        //                                 tabContent += `

        //                     <div class="accordion-item">
        //                         <h2 class="accordion-header" id="heading-${subModule.permission_id}">
        //                             <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
        //                                     data-bs-target="#collapse-${subModule.permission_id}" aria-expanded="false"
        //                                     aria-controls="collapse-${subModule.permission_id}">
        // <span>${subModule.name}</span>

        //                             </button>
        //                         </h2>
        //                        <div id="collapse-${subModule.permission_id}" class="accordion-collapse collapse"
        //  aria-labelledby="heading-${subModule.permission_id}">
        //                             <div class="accordion-body">
        //                                 <table class="table tableStandard table-striped table-sm mb-0">
        //                                     <thead>
        //                                         <tr>
        //                                             <th class="align-middle" style="width: 20%;">Link</th>
        //                                             <th class="align-middle" style="width: 20%;">Sublink</th>
        //                                             <th class="align-middle">Create</th>
        //                                             <th class="align-middle">View</th>
        //                                             <th class="align-middle">Edit</th>
        //                                             <th class="align-middle">Delete</th>
        //                                             <th class="align-middle">Export</th>
        //                                         </tr>
        //                                     </thead>
        //                                     <tbody>
        //                 `;

        //                                 subModule.children.forEach(function(link) {
        //                                     link.children.forEach(function(sublink) {
        //                                         tabContent += `
        //                             <tr>
        //                                 <td style="border-right: 1px solid lightgray !important;width="20%">${renderLinkCheckbox(link, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="20%">${renderLinkCheckbox(sublink, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Create', sublink, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('View', sublink, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Edit', sublink, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Delete', sublink, response.role_has_permissions)}</td>
        //                                 <td style="border: 1px solid lightgray !important;width="10%">${renderPermissionCheckbox('Export', sublink, response.role_has_permissions)}</td>
        //                             </tr>
        //                         `;
        //                                     });
        //                                 });

        //                                 tabContent += `
        //                                     </tbody>
        //                                 </table>
        //                             </div>
        //                         </div>
        //                     </div>
        //                 `;
        //                             });

        //                             tabContent += `
        //                     </div>
        //                 </div>
        //             `;
        //                         });

        //                     tabNav += '</ul>'; tabContent += '</div>';

        //                     $('#StaffProfilePermissionTable').html(tabNav + tabContent);
        //                 },
        //                 error: function(xhr, status, error) {
        //                     console.error("Failed to fetch permissions:", error);
        //                 }
        //         });
        // }

        // function renderPermissionCheckbox(type, sublink, rolePermissions) {
        //     if (!sublink.children) return '';

        //     const permission = sublink.children.find(p => p.name.toLowerCase() === type.toLowerCase());
        //     if (!permission) return '';

        //     const isChecked = rolePermissions.includes(permission.permission_id) ? 'checked' : '';
        //     return `
        //         <div class="checkbox-containers align-items-center">
        //             <input type="checkbox" class="h-15px w-15px" disabled
        //                    id="${type.toLowerCase()}-permission-${permission.permission_id}"
        //                    value="${permission.permission_id}" name="permissions[]" ${isChecked}>
        //             <label class="mb-0 ms-2 h-15px"for="${type.toLowerCase()}-permission-${permission.permission_id}">${type}</label>
        //         </div>
        //     `;
        // }

        // function renderLinkCheckbox(item, rolePermissions) {
        //     if (!item.permission_id) return item.name; // Fallback if no permission ID

        //     const isChecked = rolePermissions.includes(item.permission_id) ? 'checked' : '';
        //     return `
        // <div class="checkbox-containers align-items-center">
        //     <input type="checkbox" class="h-15px w-15px" disabled
        //            id="link-permission-${item.permission_id}"
        //            value="${item.permission_id}" name="permissions[]" ${isChecked}>
        //     <label class="mb-0 ms-2 h-15px" for="link-permission-${item.permission_id}">${item.name}</label>
        // </div>
        // `;
        // }

        // Fetch Permission Function Here
        // Fetch Permission Function Here
        function fetchPermission() {
            const employee = @json($employee);
            const role = @json($role);
            $("#StaffProfilePermissionTable").html(
                '<div class="text-center">loading permissions...</div>'
            );
            document.getElementById('permission-plane-loader').style.display = 'flex';

            $.ajax({
                url: "{{ route('get-role-permissions') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    role_id: role?.id,
                    employee_id: employee.id
                },
                success: function(response) {
                    if (response.success) {
                        let tabNav =
                            '<ul class="nav nav-tabs nav-line-tabs mb-3" id="moduleTabs" role="tablist">';
                        let tabContent = '<div class="tab-content" id="moduleTabContent">';

                        // Module loop
                        response.permissionsByModule.forEach((module, index) => {
                            // Tab navigation item
                            tabNav += `
                                <li class="nav-item-inner" role="presentation">
                                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 ${index === 0 ? 'active' : ''}"
                                    id="tab-${module.permission_id}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#module-${module.permission_id}"
                                    type="button" role="tab"
                                    aria-controls="module-${module.permission_id}"
                                    aria-selected="${index === 0 ? 'true' : 'false'}">
                                        ${module.name}
                                    </a>
                                </li>`;

                            // Tab content panel
                            tabContent += `
                                    <div class="tab-pane fade ${index === 0 ? 'show active' : ''}"
                                        id="module-${module.permission_id}"
                                        role="tabpanel"
                                        aria-labelledby="tab-${module.permission_id}">

                                        <!-- Module Checkbox (Added as per old UI) -->
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="checkbox-containers align-items-center h-15px">
                                            <input disabled type="checkbox" value="${module.permission_id}"
                                                name="permissions[]"
                                                class="disabled-checkbox h-15px w-15px me-2 module-checkbox"
                                                id="module-${module.permission_id}"
                                                data-id="${module.permission_id}"
                                                ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
                                                </div>
                                            <label class="mb-0 ms-2 h-15px fw-bold" for="module-${module.permission_id}">
                                                ${module.name} Module Permissions
                                            </label>
                                        </div>

                                        <div class="accordion" id="accordion-${module.permission_id}">
                                    `;

                            // Sub-modules loop
                            module.children.forEach((subModule) => {
                                tabContent += `
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading-${subModule.permission_id}">
                                         <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse-${subModule.permission_id}" aria-expanded="false"
                                                aria-controls="collapse-${subModule.permission_id}">
                                                <div class="d-flex align-items-center">
                                                    <!-- Sub-module Checkbox (Added as per old UI) -->
                                                    <div class="checkbox-containers align-items-center h-15px">
                                                        <input disabled type="checkbox" value="${subModule.permission_id}" name="permissions[]"
                                                            data-module-id='${module.permission_id}'
                                                            class="disabled-checkbox module-${module.permission_id} h-15px w-15px me-2 submodule-checkbox"
                                                            id="submodule-${subModule.permission_id}"
                                                            ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : '' }>
                                                    </div>
                                                    <label class="mb-0 ms-2 h-15px" for="submodule-${subModule.permission_id}">
                                                        ${subModule.name}
                                                    </label>
                                                </div>
                                            </button>
                                        </h2>

                                        <div id="collapse-${subModule.permission_id}"
                                            class="accordion-collapse collapse"
                                            aria-labelledby="heading-${subModule.permission_id}">
                                            <div class="accordion-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table tableStandard table-striped table-sm mb-0">
                                                        <thead class="h-30px">
                                                            <tr>
                                                                <th class="align-middle" style="width: 20%;">Links</th>
                                                                <th class="align-middle" style="width: 20%;">Sub Links</th>
                                                                <th class="align-middle" style="width: 12%;">Create</th>
                                                                <th class="align-middle" style="width: 12%;">View</th>
                                                                <th class="align-middle" style="width: 12%;">Edit</th>
                                                                <th class="align-middle" style="width: 12%;">Delete</th>
                                                                <th class="align-middle" style="width: 12%;">Export</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>`;

                                // Links and sublinks loop
                                // subModule.children.forEach((link) => {
                                //     link.children.forEach((
                                //         sublink) => {
                                //         tabContent += `
                                //                 <tr>
                                //                     <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                //                         <!-- Link Checkbox (Added as per old UI) -->
                                //                         ${link.name ? `
                                //                         <input type="checkbox" value="${link.permission_id}"
                                //                                name="permissions[]"
                                //                                disabled
                                //                                data-submodule-id='${subModule.permission_id}'
                                //                                class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id}"
                                //                                id="link-${link.permission_id}"
                                //                                ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
                                //                         <label class="mb-0 ms-2 h-15px" for="link-${link.permission_id}">${link.name}</label>
                                //                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                //                         <!-- Sublink Checkbox (Added as per old UI) -->
                                //                         ${sublink.name ? `
                                //                         <input type="checkbox" value="${sublink.permission_id}"
                                //                                name="permissions[]"
                                //                                disabled
                                //                                data-link-id='${link.permission_id}'
                                //                                class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id}"
                                //                                id="sublink-${sublink.permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.permission_id) ? 'checked' : ''}>
                                //                         <label class="mb-0 ms-2 h-15px" for="sublink-${sublink.permission_id}">${sublink.name}</label>
                                //                         ` : ''}
                                //                     </td>

                                //                     <!-- Permission Checkboxes (Added as per old UI) -->
                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Create') ? `
                                //                         <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                //                                name="permissions[]" type="checkbox"
                                //                                value="${sublink.children.find(p => p.name === 'Create').permission_id}"
                                //                                id="c-permission-${sublink.children.find(p => p.name === 'Create').permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                                //                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'View') ? `
                                //                         <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                //                                name="permissions[]" type="checkbox"
                                //                                value="${sublink.children.find(p => p.name === 'View').permission_id}"
                                //                                id="v-permission-${sublink.children.find(p => p.name === 'View').permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                                //                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Edit') ? `
                                //                         <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                //                                name="permissions[]" type="checkbox"
                                //                                value="${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                //                                id="e-permission-${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                                //                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Delete') ? `
                                //                         <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                //                                name="permissions[]" type="checkbox"
                                //                                value="${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                //                                id="d-permission-${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                                //                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Export') ? `
                                //                         <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                //                                name="permissions[]" type="checkbox"
                                //                                value="${sublink.children.find(p => p.name === 'Export').permission_id}"
                                //                                id="ex-permission-${sublink.children.find(p => p.name === 'Export').permission_id}"
                                //                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                                //                         ` : ''}
                                //                     </td>
                                //                 </tr>
                                // `;
                                //     });
                                // });
                                subModule.children.forEach((link) => {
                                    // Calculate rowspan based on sublinks count (minimum 1)
                                    const rowspan = Math.max(link.children
                                        ?.length || 1, 1);

                                    tabContent += `
                                                <tr>
                                                    <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;" rowspan="${rowspan}">
                                                        ${link.name ? `
                                                        <input type="checkbox" value="${link.permission_id}"
                                                            name="permissions[]"
                                                            disabled
                                                            data-submodule-id='${subModule.permission_id}'
                                                            class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id}"
                                                            id="link-${link.permission_id}"
                                                            ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
                                                        <label class="mb-0 ms-2 h-15px" for="link-${link.permission_id}">${link.name}</label>
                                                        ` : ''}
                                                    </td>`;

                                    // Check if link has sublinks
                                    if (link.children && link.children
                                        .length > 0) {
                                        // Sublinks loop - each in separate row
                                        link.children.forEach((sublink,
                                            sublinkIndex) => {
                                            if (sublinkIndex > 0) {
                                                tabContent +=
                                                    `<tr>`;
                                            }

                                            tabContent +=
                                                buildSublinkRow(
                                                    sublink, module,
                                                    subModule, link,
                                                    response);

                                            if (sublinkIndex ===
                                                link.children
                                                .length - 1) {
                                                tabContent +=
                                                    `</tr>`;
                                            }
                                        });
                                    } else {
                                        // Case when link has no sublinks (direct permissions)
                                        tabContent += buildPermissionCells(
                                            link, module, subModule,
                                            null, response);
                                        tabContent += `</tr>`;
                                    }
                                });

                                tabContent += `
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            </div>
                            `;
                            });

                            tabContent += `
                                </div> <!-- End Accordion -->
                            </div> <!-- End Tab Panel -->
                            `;
                        });

                        tabNav += '</ul>';
                        tabContent += '</div>';

                        // Insert into DOM
                        $("#StaffProfilePermissionTable").html(tabNav + tabContent);
                        document.getElementById('permission-plane-loader').style.display = 'none';

                    } else {
                        $("#StaffProfilePermissionTable").html(
                            '<div class="text-center">Failed to load permissions.</div>'
                        );
                        document.getElementById('permission-plane-loader').style.display = 'none';
                    }

                },
                error: function() {
                    $("#StaffProfilePermissionTable").html(
                        '<div class="text-center">An error occurred while fetching permissions.</div>'
                    );
                    document.getElementById('permission-plane-loader').style.display = 'none';

                }
            });
        }

        function buildSublinkRow(sublink, module, subModule, link, response) {
            return `
            <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                ${sublink.name ? `
                <input type="checkbox" value="${sublink.permission_id}"
                       name="permissions[]"
                       disabled
                       data-link-id='${link.permission_id}'
                       class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id}"
                       id="sublink-${sublink.permission_id}"
                       ${response.role_has_permissions.includes(sublink.permission_id) ? 'checked' : ''}>
                <label class="mb-0 ms-2 h-15px" for="sublink-${sublink.permission_id}">${sublink.name}</label>
                ` : ''}
            </td>
            ${buildPermissionCells(sublink, module, subModule, link, response)}`;
        }

        // Helper function to build permission cells
        function buildPermissionCells(item, module, subModule, link, response) {
            const itemType = link ? 'sublink' : 'link';
            const linkClass = link ? `link-${link.permission_id}` : '';

            return `
            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Create') ? `
                <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                       name="permissions[]" type="checkbox"
                       value="${item.children.find(p => p.name === 'Create').permission_id}"
                       id="c-permission-${item.children.find(p => p.name === 'Create').permission_id}"
                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                ` : ''}
            </td>

            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'View') ? `
                <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                       name="permissions[]" type="checkbox"
                       value="${item.children.find(p => p.name === 'View').permission_id}"
                       id="v-permission-${item.children.find(p => p.name === 'View').permission_id}"
                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                ` : ''}
            </td>

            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Edit') ? `
                <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                       name="permissions[]" type="checkbox"
                       value="${item.children.find(p => p.name === 'Edit').permission_id}"
                       id="e-permission-${item.children.find(p => p.name === 'Edit').permission_id}"
                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                ` : ''}
            </td>

            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Delete') ? `
                <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                       name="permissions[]" type="checkbox"
                       value="${item.children.find(p => p.name === 'Delete').permission_id}"
                       id="d-permission-${item.children.find(p => p.name === 'Delete').permission_id}"
                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                ` : ''}
            </td>

            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Export') ? `
                <input disabled class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                       name="permissions[]" type="checkbox"
                       value="${item.children.find(p => p.name === 'Export').permission_id}"
                       id="ex-permission-${item.children.find(p => p.name === 'Export').permission_id}"
                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                ` : ''}
            </td>`;
        }
    })
</script>
