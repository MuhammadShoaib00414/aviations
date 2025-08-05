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

        .accordion-button::after {
            display: none;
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
    </style>
    @section('title')
        Roles & Permissions
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div id="plane-loader" class="loader-overlay">
        <div class="plane-animation"></div>
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ route('admin-list') }}" aria-current="page">User Admin</a></li>
                <li><a href="#" class="w-225px">Roles & Permissions</a></li>
            </ul>
        </div>
    </div>
    <div class="row pt-4">
        <div class="col-lg-3 col-sm-6">
            <div class="my-3 d-flex justify-content-center align-items-center">
                <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        @php
                            if (isset($employee->user) && !empty($employee->user->avatar)) {
                                $profileImage = asset('uploads/avatar/' . $employee->user->avatar);
                            } else {
                                // Check gender and set default image
                                if ($employee->gender != null && $employee->gender->name === 'Male') {
                                    $profileImage = asset('uploads/avatar/male.jpg');
                                } elseif ($employee->gender != null && $employee->gender->name === 'Female') {
                                    $profileImage = asset('uploads/avatar/female.jpg');
                                } else {
                                    $profileImage = asset('uploads/avatar/male.jpg'); // Default avatar for unspecified gender
                                }
                            }
                        @endphp
                        <div
                            class="profile-container position-relative w-150px symbol symbol-120px symbol-lg-130px flex-column">
                            <!-- Profile Image -->
                            <img id="blah" class="profile-img w-100 h-100" src="{{ $profileImage }}"
                                alt="Profile Image">
                        </div>

                        <input type="file" name="profile" id="fileInput" style="display: none;" accept="image/*" />
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-5 col-sm-6 mt-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2 ">

                <div class="d-flex flex-column">
                    <h2 class="mb-2 p-2"> <strong>{{ ucwords($employee->first_name) }}
                            {{ ucwords($employee->last_name) }}</strong></h2>
                    <h5 class="mb-2 text-muted p-1 fs-7">
                        <i class="fa fa-user"></i>
                        {{ ucwords($employee->position?->name) }}
                    </h5>
                    <h5 class="mb-2 text-muted p-1 fs-7"> <i class="fa fa-envelope" aria-hidden="true"></i>
                        {{ $employee->email }}</h5>
                    <h5 class="mb-2 text-muted p-1 fs-7">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>
                        {{ $employee->airport?->iata_code }}
                    </h5>

                </div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 mt-4 border-start">
            <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">

                <div class="d-flex flex-column">
                    <h4 class="mb-2 p-2">Reports To {{ $employeesReportingTo->name ?? 'N/A' }}</h4>

                    <h5 class="mb-2 text-muted p-1 fs-7">
                        <i class="fa fa-user"></i>
                        @php
                            $positions = null;
                            if ($employeesReportingTo) {
                                $positions = DB::table('positions')
                                    ->where('id', $employeesReportingTo->designation_id)
                                    ->select('name')
                                    ->first();
                            }
                        @endphp
                        {{ $positions->name ?? 'N/A' }}
                    </h5>

                    <h5 class="mb-2 text-muted p-1 fs-7"> <i class="fa fa-envelope" aria-hidden="true"></i>
                        {{ $employeesReportingTo->email ?? 'N/A' }}</h5>

                    <h5 class="mb-2 text-muted p-1 fs-7">
                        <i class="fa fa-map-marker" aria-hidden="true"></i>

                        @php
                            if ($employeesReportingTo) {
                                $airport_name = DB::table('airports')
                                    ->where('id', $employeesReportingTo->airport_id)
                                    ->select('iata_code')
                                    ->first();

                                if ($airport_name) {
                                    if ($airport_name) {
                                        echo $airport_name->iata_code;
                                    } else {
                                        echo 'No Airports found';
                                    }
                                } else {
                                    echo 'No Airports found';
                                }
                            } else {
                                echo 'No Employees Reporting To found';
                            }
                        @endphp
                    </h5>

                </div>

            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col-lg-1 col-sm-3 mt-4 pt-1">Roles</div>
        <div class="col-lg-3 col-sm-3 mt-4">
            <select name="role" id="role" class="input rounded h-25px" data-employee-id="{{ $employee->id }}">
                <option value="" disabled selected>Select a role</option>
                @foreach ($filteredRoles as $role)
                    <option value="{{ $role->id }}" {{ $employee->user->type == $role->name ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach

            </select>
        </div>


        <div class="col d-flex justify-content-end mt-2">

            <button type="button" id="SaveButton"
                class="submitButton h-30px submitButton-green d-flex justify-content-between mt-0 ms-0 align-items-center w-95px me-0">Save
                <i class="fa-save fa-solid"></i>
            </button>
        </div>
    </div>

    <hr>
    <h2 class="mt-3">
        Permissions
    </h2>
    {{-- <div class="data-table table-responsive">
        <table class="table tableStandard table-striped table-sm mb-0" id='PermissionTable'>
            <thead style="background: #2e4362 !important">
                <tr>
                    <th style="background: #2e4362 !important;color:white !important">Module</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permissionsByModule as $module)
                    Module Row
                    <tr data-bs-toggle="collapse" data-bs-target="#collapse{{ $module['permission_id'] }}"
                        aria-expanded="false" aria-controls="collapse{{ $module['permission_id'] }}">
                        <td>
                            <input type="checkbox" value="{{ $module['permission_id'] }}" name="permissions[]"
                                class="module-checkbox" data-id="{{ $module['permission_id'] }}"
                                id="module-{{ $module['permission_id'] }}"
                                @if (in_array($module['permission_id'], $role_has_permissions)) checked @endif>
                            <label for="module-{{ $module['permission_id'] }}">{{ $module['name'] }}</label>
                        </td>
                    </tr>
                    <tr class="collapse" id="collapse{{ $module['permission_id'] }}">
                        <td style="padding:3px !important">
                            <div class="data-table table-responsive">
                                <table class="table tableStandard table-striped table-sm mb-0">
                                    <thead class="h-20px">
                                        <tr>
                                            <th>Sub Modules</th>
                                            <th>Links</th>
                                            <th>Sub Links</th>
                                            <th colspan="4">Permission</th>
                                        </tr>
                                    </thead>
                                    Loop through Sub-modules
                                    <tbody>
                                        @foreach ($module['children'] as $subModuleIndex => $subModule)
                                            @if ($subModuleIndex > 0)
                                                <tr>
                                            @endif

                                            Sub Module Name
                                            <td rowspan="{{ $subModule['row_span'] }}"
                                                style="border-right: 1px solid lightgray !important;width:20%">
                                                <input type="checkbox" value="{{ $subModule['permission_id'] }}"
                                                    name="permissions[]"
                                                    class="module-{{ $module['permission_id'] }} submodule-checkbox"
                                                    data-id="{{ $module['permission_id'] }}"
                                                    id="submodule-{{ $subModule['permission_id'] }}"
                                                    @if (in_array($subModule['permission_id'], $role_has_permissions)) checked @endif>
                                                <label
                                                    for="submodule-{{ $subModule['permission_id'] }}">{{ $subModule['name'] }}</label>
                                            </td>

                                            Links and Permissions
                                            @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                                @if ($subLinkIndex > 0)
                                                    <tr>
                                                @endif

                                                Link Name
                                                <td rowspan="{{ $subLink['row_span'] }}"
                                                    style="border: 1px solid lightgray !important;width:20%">
                                                    @if ($subLink['name'] != '')
                                                        <input type="checkbox" value="{{ $subLink['permission_id'] }}"
                                                            name="permissions[]"
                                                            class="module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }}"
                                                            id="link-{{ $subLink['permission_id'] }}"
                                                            @if (in_array($subLink['permission_id'], $role_has_permissions)) checked @endif>
                                                        <label
                                                            for="link-{{ $subLink['permission_id'] }}">{{ $subLink['name'] }}</label>
                                                    @endif
                                                </td>

                                                @foreach ($subLink['children'] as $subLinkIndex1 => $subLink1)
                                                    @if ($subLinkIndex1 > 0)
                                                        <tr>
                                                    @endif
                                                    Sub-Link Name
                                                    <td style="border: 1px solid lightgray !important;width:20%">
                                                        @if ($subLink1['name'] != '')
                                                            <input type="checkbox"
                                                                value="{{ $subLink1['permission_id'] }}"
                                                                name="permissions[]"
                                                                class="module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }}"
                                                                id="sublink-{{ $subLink1['permission_id'] }}"
                                                                @if (in_array($subLink1['permission_id'], $role_has_permissions)) checked @endif>
                                                            <label
                                                                for="sublink-{{ $subLink1['permission_id'] }}">{{ $subLink1['name'] }}</label>
                                                        @endif
                                                    </td>
                                                    Permissions
                                                    <td style="border: 1px solid lightgray !important;width:10%">
                                                        @if (isset($subLink1['children']))
                                                            @foreach ($subLink1['children'] as $permission)
                                                                @if ($permission['name'] == 'Create')
                                                                    <input
                                                                        class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                        name="permissions[]" type="checkbox"
                                                                        value="{{ $permission['permission_id'] }}"
                                                                        id="c-permission-{{ $permission['permission_id'] }}"
                                                                        @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
                                                                    <label class="form-check-label"
                                                                        for="c-permission-{{ $permission['permission_id'] }}">Create</label>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>

                                                    <td style="border: 1px solid lightgray !important;width:10%">
                                                        @if (isset($subLink1['children']))
                                                            @foreach ($subLink1['children'] as $permission)
                                                                @if ($permission['name'] == 'View')
                                                                    <input
                                                                        class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                        name="permissions[]" type="checkbox"
                                                                        value="{{ $permission['permission_id'] }}"
                                                                        id="v-permission-{{ $permission['permission_id'] }}"
                                                                        @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
                                                                    <label class="form-check-label"
                                                                        for="v-permission-{{ $permission['permission_id'] }}">View</label>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>

                                                    <td style="border: 1px solid lightgray !important;width:10%">
                                                        @if (isset($subLink1['children']))
                                                            @foreach ($subLink1['children'] as $permission)
                                                                @if ($permission['name'] == 'Edit')
                                                                    <input
                                                                        class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                        name="permissions[]" type="checkbox"
                                                                        value="{{ $permission['permission_id'] }}"
                                                                        id="e-permission-{{ $permission['permission_id'] }}"
                                                                        @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
                                                                    <label class="form-check-label"
                                                                        for="e-permission-{{ $permission['permission_id'] }}">Edit</label>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>

                                                    <td style="border: 1px solid lightgray !important;width:10%">
                                                        @if (isset($subLink1['children']))
                                                            @foreach ($subLink1['children'] as $permission)
                                                                @if ($permission['name'] == 'Delete')
                                                                    <input
                                                                        class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                        name="permissions[]" type="checkbox"
                                                                        value="{{ $permission['permission_id'] }}"
                                                                        id="d-permission-{{ $permission['permission_id'] }}"
                                                                        @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
                                                                    <label class="form-check-label"
                                                                        for="d-permission-{{ $permission['permission_id'] }}">Delete</label>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    Permissions
                                                    @if ($subLinkIndex1 > 0)
                    </tr>
                @endif
                @endforeach
                @if ($subLinkIndex > 0)
                    </tr>
                @endif
                @endforeach

                @if ($subModuleIndex > 0)
                    </tr>
                @endif
                @endforeach
            </tbody>
        </table>
    </div>
    </td>
    </tr>
    @endforeach

    </tbody>
    </table>
    </div> --}}

    <div class="data-table table-responsive">
        <div id="PermissionTable"></div>
    </div>


    @push('scripts')
        <script>
            $(document).ready(function() {

                $('#role').select2({
                    dropdownAutoWidth: true,
                })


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


                // Fetch Employee Permission

                function FetchEmployeePermission() {
                    const employeeId = @json($employeeId);

                    $("#PermissionTable").html(
                        '<div class="text-center">loading permissions...</div>'
                    );

                    $.ajax({
                        url: "{{ route('permissions.assign.data') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            employee_id: employeeId,
                        },
                        success: function(response) {
                            document.getElementById('plane-loader').style.display = 'none';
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
                                            <input  type="checkbox" value="${module.permission_id}" 
                                                name="permissions[]"
                                                class="h-15px w-15px me-2 module-checkbox" 
                                                id="module-${module.permission_id}"
                                                data-id="${module.permission_id}"
                                                ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
                                            <label class="fw-bold" for="module-${module.permission_id}">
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
                                            <button class="accordion-button collapsed py-2" type="button" 
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse-${subModule.permission_id}" 
                                                    aria-expanded="false"
                                                    aria-controls="collapse-${subModule.permission_id}">
                                                <div class="d-flex align-items-center">
                                                    <!-- Sub-module Checkbox (Added as per old UI) -->
                                                    <input  type="checkbox" value="${subModule.permission_id}" 
                                                        name="permissions[]"
                                                        data-module-id='${module.permission_id}'
                                                        class=" module-${module.permission_id} h-15px w-15px me-2 submodule-checkbox" 
                                                        id="submodule-${subModule.permission_id}"
                                                        
                                                        ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : ''}>
                                                    <label  for="submodule-${subModule.permission_id}">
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
                                        //         subModule.children.forEach((link) => {
                                        //             link.children.forEach((
                                        //                 sublink) => {
                                        //                 tabContent += `
                                //                 <tr>
                                //                     <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                //                         <!-- Link Checkbox (Added as per old UI) -->
                                //                         ${link.name ? `
                                        //                                                                                                         <input type="checkbox" value="${link.permission_id}"
                                        //                                                                                                                name="permissions[]"
                                        //                                                                                                                data-submodule-id='${subModule.permission_id}'
                                        //                                                                                                                class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id}"
                                        //                                                                                                                id="link-${link.permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
                                        //                                                                                                         <label class="mb-0 ms-2 h-15px" for="link-${link.permission_id}">${link.name}</label>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                //                         <!-- Sublink Checkbox (Added as per old UI) -->
                                //                         ${sublink.name ? `
                                        //                                                                                                         <input type="checkbox" value="${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]"

                                        //                                                                                                                data-link-id='${link.permission_id}'
                                        //                                                                                                                class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id}"
                                        //                                                                                                                id="sublink-${sublink.permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.permission_id) ? 'checked' : ''}>
                                        //                                                                                                         <label class="mb-0 ms-2 h-15px" for="sublink-${sublink.permission_id}">${sublink.name}</label>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <!-- Permission Checkboxes (Added as per old UI) -->
                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Create') ? `
                                        //                                                                                                         <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]" type="checkbox"
                                        //                                                                                                                value="${sublink.children.find(p => p.name === 'Create').permission_id}"
                                        //                                                                                                                id="c-permission-${sublink.children.find(p => p.name === 'Create').permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'View') ? `
                                        //                                                                                                         <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]" type="checkbox"
                                        //                                                                                                                value="${sublink.children.find(p => p.name === 'View').permission_id}"
                                        //                                                                                                                id="v-permission-${sublink.children.find(p => p.name === 'View').permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Edit') ? `
                                        //                                                                                                         <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]" type="checkbox"
                                        //                                                                                                                value="${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                        //                                                                                                                id="e-permission-${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Delete') ? `
                                        //                                                                                                         <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]" type="checkbox"
                                        //                                                                                                                value="${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                        //                                                                                                                id="d-permission-${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                                        //                                                                                                         ` : ''}
                                //                     </td>

                                //                     <td class="checkbox-containers align-items-center h-25px text-center">
                                //                         ${sublink.children?.find(p => p.name === 'Export') ? `
                                        //                                                                                                         <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                        //                                                                                                                name="permissions[]" type="checkbox"
                                        //                                                                                                                value="${sublink.children.find(p => p.name === 'Export').permission_id}"
                                        //                                                                                                                id="ex-permission-${sublink.children.find(p => p.name === 'Export').permission_id}"
                                        //                                                                                                                ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                                        //                                                                                                         ` : ''}
                                //                     </td>
                                //                 </tr>
                                // `;
                                        //             });
                                        //         });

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
                                $("#PermissionTable").html(tabNav + tabContent);
                            } else {
                                $("#PermissionTable").html(
                                    '<div class="text-center">Failed to load permissions.</div>'
                                );
                            }
                        },
                        error: function() {
                            $("#PermissionTable").html(
                                '<div class="text-center">An error occurred while fetching permissions.</div>'
                            );
                        }
                    });

                }

                FetchEmployeePermission()

                function buildSublinkRow(sublink, module, subModule, link, response) {
                    return `
            <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                ${sublink.name ? `
                                                <input type="checkbox" value="${sublink.permission_id}"
                                                       name="permissions[]"
                                                       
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
                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                                                       name="permissions[]" type="checkbox"
                                                       value="${item.children.find(p => p.name === 'Create').permission_id}"
                                                       id="c-permission-${item.children.find(p => p.name === 'Create').permission_id}"
                                                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                                                ` : ''}
            </td>
            
            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'View') ? `
                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                                                       name="permissions[]" type="checkbox"
                                                       value="${item.children.find(p => p.name === 'View').permission_id}"
                                                       id="v-permission-${item.children.find(p => p.name === 'View').permission_id}"
                                                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                                                ` : ''}
            </td>
            
            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Edit') ? `
                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                                                       name="permissions[]" type="checkbox"
                                                       value="${item.children.find(p => p.name === 'Edit').permission_id}"
                                                       id="e-permission-${item.children.find(p => p.name === 'Edit').permission_id}"
                                                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                                                ` : ''}
            </td>
            
            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Delete') ? `
                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                                                       name="permissions[]" type="checkbox"
                                                       value="${item.children.find(p => p.name === 'Delete').permission_id}"
                                                       id="d-permission-${item.children.find(p => p.name === 'Delete').permission_id}"
                                                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                                                ` : ''}
            </td>
            
            <td class="checkbox-containers align-items-center h-25px text-center">
                ${item.children?.find(p => p.name === 'Export') ? `
                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} ${linkClass} ${itemType}-${item.permission_id}"
                                                       name="permissions[]" type="checkbox"
                                                       value="${item.children.find(p => p.name === 'Export').permission_id}"
                                                       id="ex-permission-${item.children.find(p => p.name === 'Export').permission_id}"
                                                       ${response.role_has_permissions.includes(item.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                                                ` : ''}
            </td>`;
                }


                // Fetch Permission By Role Here

                $('#role').on('change', function() {

                    let employeeId = $(this).data('employee-id');
                    let roleId = $(this).val();
                    document.getElementById('plane-loader').style.display = 'flex';

                    $('#SaveButton').prop('disabled', true);

                    $("#PermissionTable").html(
                        '<div  class="text-center">loading permissions...</div>'
                    );

                    $.ajax({
                        url: "{{ route('get-role-permissions') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            role_id: roleId,
                            employee_id: employeeId
                        },
                        success: function(response) {
                            $('#SaveButton').prop('disabled', false);
                            document.getElementById('plane-loader').style.display = 'none';


                            // console.log(response);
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
                                            <input  type="checkbox" value="${module.permission_id}" 
                                                name="permissions[]"
                                                class="h-15px w-15px me-2 module-checkbox" 
                                                id="module-${module.permission_id}"
                                                data-id="${module.permission_id}"
                                                ${response.role_has_permissions.includes(module.permission_id) ? 'checked' : ''}>
                                            <label class="fw-bold" for="module-${module.permission_id}">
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
                                            <button class="accordion-button collapsed py-2" type="button" 
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapse-${subModule.permission_id}" 
                                                    aria-expanded="false"
                                                    aria-controls="collapse-${subModule.permission_id}">
                                                <div class="d-flex align-items-center">
                                                    <!-- Sub-module Checkbox (Added as per old UI) -->
                                                    <input  type="checkbox" value="${subModule.permission_id}" 
                                                        name="permissions[]"
                                                        data-module-id='${module.permission_id}'
                                                        class="module-${module.permission_id} h-15px w-15px me-2 submodule-checkbox" 
                                                        id="submodule-${subModule.permission_id}"
                                                        
                                                        ${response.role_has_permissions.includes(subModule.permission_id) ? 'checked' : ''}>
                                                    <label  for="submodule-${subModule.permission_id}">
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
                                        subModule.children.forEach((link) => {
                                            link.children.forEach((
                                                sublink) => {
                                                tabContent += `
                                                <tr>
                                                    <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                                        <!-- Link Checkbox (Added as per old UI) -->
                                                        ${link.name ? `
                                                                                                                                                                                <input type="checkbox" value="${link.permission_id}"
                                                                                                                                                                                       name="permissions[]"
                                                                                                                                                                                       data-submodule-id='${subModule.permission_id}'
                                                                                                                                                                                       class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id}"
                                                                                                                                                                                       id="link-${link.permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(link.permission_id) ? 'checked' : ''}>
                                                                                                                                                                                <label class="mb-0 ms-2 h-15px" for="link-${link.permission_id}">${link.name}</label>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <td class="checkbox-containers align-items-center h-25px" style="border-right: 1px solid lightgray !important;">
                                                        <!-- Sublink Checkbox (Added as per old UI) -->
                                                        ${sublink.name ? `
                                                                                                                                                                                <input type="checkbox" value="${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]"
                                                                                                                                                                                       data-link-id='${link.permission_id}'
                                                                                                                                                                                       class="h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id}"
                                                                                                                                                                                       id="sublink-${sublink.permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.permission_id) ? 'checked' : ''}>
                                                                                                                                                                                <label class="mb-0 ms-2 h-15px" for="sublink-${sublink.permission_id}">${sublink.name}</label>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <!-- Permission Checkboxes (Added as per old UI) -->
                                                    <td class="checkbox-containers align-items-center h-25px text-center">
                                                        ${sublink.children?.find(p => p.name === 'Create') ? `
                                                                                                                                                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]" type="checkbox"
                                                                                                                                                                                       value="${sublink.children.find(p => p.name === 'Create').permission_id}"
                                                                                                                                                                                       id="c-permission-${sublink.children.find(p => p.name === 'Create').permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Create').permission_id) ? 'checked' : ''}>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <td class="checkbox-containers align-items-center h-25px text-center">
                                                        ${sublink.children?.find(p => p.name === 'View') ? `
                                                                                                                                                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]" type="checkbox"
                                                                                                                                                                                       value="${sublink.children.find(p => p.name === 'View').permission_id}"
                                                                                                                                                                                       id="v-permission-${sublink.children.find(p => p.name === 'View').permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'View').permission_id) ? 'checked' : ''}>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <td class="checkbox-containers align-items-center h-25px text-center">
                                                        ${sublink.children?.find(p => p.name === 'Edit') ? `
                                                                                                                                                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]" type="checkbox"
                                                                                                                                                                                       value="${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                                                                                                                                                                       id="e-permission-${sublink.children.find(p => p.name === 'Edit').permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Edit').permission_id) ? 'checked' : ''}>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <td class="checkbox-containers align-items-center h-25px text-center">
                                                        ${sublink.children?.find(p => p.name === 'Delete') ? `
                                                                                                                                                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]" type="checkbox"
                                                                                                                                                                                       value="${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                                                                                                                                                                       id="d-permission-${sublink.children.find(p => p.name === 'Delete').permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Delete').permission_id) ? 'checked' : ''}>
                                                                                                                                                                                ` : ''}
                                                    </td>
                                                    
                                                    <td class="checkbox-containers align-items-center h-25px text-center">
                                                        ${sublink.children?.find(p => p.name === 'Export') ? `
                                                                                                                                                                                <input  class="form-check-input1 h-15px w-15px module-${module.permission_id} submodule-${subModule.permission_id} link-${link.permission_id} sublink-${sublink.permission_id}"
                                                                                                                                                                                       name="permissions[]" type="checkbox"
                                                                                                                                                                                       value="${sublink.children.find(p => p.name === 'Export').permission_id}"
                                                                                                                                                                                       id="ex-permission-${sublink.children.find(p => p.name === 'Export').permission_id}"
                                                                                                                                                                                       ${response.role_has_permissions.includes(sublink.children.find(p => p.name === 'Export').permission_id) ? 'checked' : ''}>
                                                                                                                                                                                ` : ''}
                                                    </td>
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
                                $("#PermissionTable").html(tabNav + tabContent);

                            } else {
                                $("#PermissionTable").find("tbody").html(
                                    '<tr><td colspan="7" class="text-center">Failed to load permissions.</td></tr>'
                                );
                            }
                        },
                        error: function() {
                            $('#SaveButton').prop('disabled', false);

                            $("#PermissionTable").find("tbody").html(
                                '<tr><td colspan="7" class="text-center">An error occurred while fetching permissions.</td></tr>'
                            );
                        }
                    });

                })

                $(document).on('click', '#SaveButton', function() {
                    let employeeId = $("#role").data('employee-id');
                    let selectedRoleId = $('#role').val();
                    $('#SaveButton').prop('disabled', true);


                    let selectedPermissions = [];
                    $("#PermissionTable")
                        .find('input[name="permissions[]"]:checked')
                        .each(function() {
                            selectedPermissions.push(parseInt($(this).val()));
                        });

                    $(this)
                        .closest('tr')
                        .next()
                        .find('input[name="permissions[]"]:checked')
                        .each(function() {
                            selectedPermissions.push(parseInt($(this).val()));
                        });

                    $.ajax({
                        url: '{{ url('/update-role-and-permissions') }}/' + employeeId,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            privilege: selectedRoleId,
                            permissions: selectedPermissions
                        },
                        success: function(response) {
                            $('#SaveButton').prop('disabled', false);

                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);

                                // location.reload();
                            } else {
                                alert('Failed to update the role.');
                            }
                        },
                        error: function() {
                            $('#SaveButton').prop('disabled', false);
                            alert('An error occurred.');
                        },
                    });
                });
            })
        </script>
    @endpush
</x-default-layout>
