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
</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>
<form method="POST" id="ClientPermissionForm">
    @csrf
    <div class="row mt-3">
        <div class="col-lg-3">
            <div class="ms-2">Role Name</div>
            <div class=""><input type="text" name="name" class="input rounded h-25px"
                    value="{{ $permissionData['role']->name ?? old('name') }}"></div>
        </div>
        <div class="col-lg-3">
            <div class="ms-2">User Name</div>
            <div class=""><input type="text" name="user_name" class="input rounded h-25px"
                    value="{{ $permissionData['employee']?->name ?? old('user_name') }}"></div>
        </div>
        <div class="col-lg-3">
            <div class="ms-2">User Email</div>
            <div class=""><input type="text" name="user_email" class="input rounded h-25px"
                    value="{{ $permissionData['employee']?->email ?? old('user_email') }}"></div>
        </div>
        <div class="col-lg-3">
            <div class="ms-2">Password</div>
            <div class=""><input type="password" name="password" class="input rounded h-25px" value="">
            </div>
        </div>
        <div class="col mt-2 d-flex justify-content-end align-items-center">

            <button type="submit" style="height: 27px" id="PermissionSaveButton"
                class="submitButton submitButton-green d-flex justify-content-between my-0 ms-0 align-items-center w-95px me-0">Save
                <i class="fa-save fa-solid"></i>
            </button>
        </div>
        <x-input-error-field class="" :messages="$errors->get('name')" />
    </div>

    <hr>

    <h2 class="mt-3 ms-2">
        Permissions
    </h2>
    <div class="data-table table-responsive">
        <div class="nav nav-tabs nav-line-tabs mb-3" id="moduleTabs" role="tablist">
            @foreach ($permissionData['permissionsByModule'] as $moduleIndex => $module)
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0 {{ $moduleIndex === 0 ? 'active' : '' }}"
                        id="tab-{{ $module['permission_id'] }}" data-bs-toggle="tab"
                        data-bs-target="#module-{{ $module['permission_id'] }}" type="button" role="tab"
                        aria-controls="module-{{ $module['permission_id'] }}"
                        aria-selected="{{ $moduleIndex === 0 ? 'true' : 'false' }}">
                        {{ $module['name'] }}
                    </a>
                </li>
            @endforeach
        </div>

        <div class="tab-content" id="moduleTabContent">
            @foreach ($permissionData['permissionsByModule'] as $moduleIndex => $module)
                <div class="tab-pane fade {{ $moduleIndex === 0 ? 'show active' : '' }}"
                    id="module-{{ $module['permission_id'] }}" role="tabpanel"
                    aria-labelledby="tab-{{ $module['permission_id'] }}">

                    <!-- Module Checkbox -->
                    <div class="d-flex align-items-center mb-3">
                        <input type="checkbox" value="{{ $module['permission_id'] }}" name="permissions[]"
                            class="h-15px w-15px me-2 module-checkbox" id="module-{{ $module['permission_id'] }}"
                            data-id="{{ $module['permission_id'] }}" @if (in_array($module['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                        <label class="fw-bold" for="module-{{ $module['permission_id'] }}">
                            {{ $module['name'] }} Module Permissions
                        </label>
                    </div>

                    <div class="accordion" id="accordion-{{ $module['permission_id'] }}">
                        @foreach ($module['children'] as $subModule)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading-{{ $subModule['permission_id'] }}">
                                    <button class="accordion-button collapsed py-2" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse-{{ $subModule['permission_id'] }}"
                                        aria-expanded="false"
                                        aria-controls="collapse-{{ $subModule['permission_id'] }}">
                                        <div class="d-flex align-items-center">
                                            <!-- Sub-module Checkbox -->
                                            <input type="checkbox" value="{{ $subModule['permission_id'] }}"
                                                name="permissions[]" data-module-id="{{ $module['permission_id'] }}"
                                                class="module-{{ $module['permission_id'] }} h-15px w-15px me-2 submodule-checkbox"
                                                id="submodule-{{ $subModule['permission_id'] }}"
                                                @if (in_array($subModule['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                            <label for="submodule-{{ $subModule['permission_id'] }}">
                                                {{ $subModule['name'] }}
                                            </label>
                                        </div>
                                    </button>
                                </h2>

                                <div id="collapse-{{ $subModule['permission_id'] }}"
                                    class="accordion-collapse collapse"
                                    aria-labelledby="heading-{{ $subModule['permission_id'] }}">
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
                                                <tbody>

                                                    @foreach ($subModule['children'] as $link)
                                                        @php
                                                            $sublinks = $link['children'] ?? [];
                                                            $rowspan = count($sublinks);
                                                        @endphp

                                                        @if ($rowspan > 0)
                                                            {{-- Link has sublinks --}}
                                                            @foreach ($sublinks as $index => $sublink)
                                                                <tr>
                                                                    {{-- Link cell (only show in first row with rowspan) --}}
                                                                    @if ($index === 0)
                                                                        <td class="checkbox-containers align-items-center h-25px"
                                                                            style="border-right: 1px solid lightgray !important;"
                                                                            rowspan="{{ $rowspan }}">
                                                                            @if ($link['name'])
                                                                                <input type="checkbox"
                                                                                    value="{{ $link['permission_id'] }}"
                                                                                    name="permissions[]"
                                                                                    data-submodule-id="{{ $subModule['permission_id'] }}"
                                                                                    class="h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }}"
                                                                                    id="link-{{ $link['permission_id'] }}"
                                                                                    @if (in_array($link['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                                                                <label class="mb-0 ms-2 h-15px"
                                                                                    for="link-{{ $link['permission_id'] }}">{{ $link['name'] }}</label>
                                                                            @endif
                                                                        </td>
                                                                    @endif

                                                                    {{-- Sublink cell --}}
                                                                    <td class="checkbox-containers align-items-center h-25px"
                                                                        style="border-right: 1px solid lightgray !important;">
                                                                        @if ($sublink['name'])
                                                                            <input type="checkbox"
                                                                                value="{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]"
                                                                                data-link-id="{{ $link['permission_id'] }}"
                                                                                class="h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }}"
                                                                                id="sublink-{{ $sublink['permission_id'] }}"
                                                                                @if (in_array($sublink['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                                                            <label class="mb-0 ms-2 h-15px"
                                                                                for="sublink-{{ $sublink['permission_id'] }}">{{ $sublink['name'] }}</label>
                                                                        @endif
                                                                    </td>

                                                                    {{-- Permission checkboxes --}}
                                                                    @foreach (['Create', 'View', 'Edit', 'Delete', 'Export'] as $action)
                                                                        <td
                                                                            class="checkbox-containers align-items-center h-25px text-center">
                                                                            @php
                                                                                $permission = collect(
                                                                                    $sublink['children'] ?? [],
                                                                                )->firstWhere('name', $action);
                                                                            @endphp
                                                                            @if ($permission)
                                                                                <input
                                                                                    class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                    name="permissions[]"
                                                                                    type="checkbox"
                                                                                    value="{{ $permission['permission_id'] }}"
                                                                                    id="{{ strtolower($action[0]) }}-permission-{{ $permission['permission_id'] }}"
                                                                                    @if (in_array($permission['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                                                            @endif
                                                                        </td>
                                                                    @endforeach
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            {{-- Link without sublinks (direct permissions) --}}
                                                            <tr>
                                                                <td class="checkbox-containers align-items-center h-25px"
                                                                    style="border-right: 1px solid lightgray !important;">
                                                                    @if ($link['name'])
                                                                        <input type="checkbox"
                                                                            value="{{ $link['permission_id'] }}"
                                                                            name="permissions[]"
                                                                            data-submodule-id="{{ $subModule['permission_id'] }}"
                                                                            class="h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }}"
                                                                            id="link-{{ $link['permission_id'] }}"
                                                                            @if (in_array($link['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                                                        <label class="mb-0 ms-2 h-15px"
                                                                            for="link-{{ $link['permission_id'] }}">{{ $link['name'] }}</label>
                                                                    @endif
                                                                </td>

                                                                {{-- Empty sublink cell --}}
                                                                <td class="checkbox-containers align-items-center h-25px"
                                                                    style="border-right: 1px solid lightgray !important;">
                                                                </td>

                                                                {{-- Permission checkboxes --}}
                                                                @foreach (['Create', 'View', 'Edit', 'Delete', 'Export'] as $action)
                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php
                                                                            $permission = collect(
                                                                                $link['children'] ?? [],
                                                                            )->firstWhere('name', $action);
                                                                        @endphp
                                                                        @if ($permission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $permission['permission_id'] }}"
                                                                                id="{{ strtolower($action[0]) }}-permission-{{ $permission['permission_id'] }}"
                                                                                @if (in_array($permission['permission_id'], $permissionData['role_has_permissions'])) checked @endif>
                                                                        @endif
                                                                    </td>
                                                                @endforeach
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</form>
@push('scripts')
    <script>
        $(document).ready(function() {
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

            $('#ClientPermissionForm').submit(function(event) {
                event.preventDefault();

                const formData = $(this).serialize();
                $('#PermissionSaveButton').prop('disabled', true);


                $.ajax({
                    url: '{{ route('admin.StoreClientPermission') }}',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        $('#PermissionSaveButton').prop('disabled', false);

                        $('#flash-message-container').html(response.flasher);

                    },
                    error: function() {
                        $('#PermissionSaveButton').prop('disabled', false);
                        alert('An error occurred.');
                    },
                });
            });
        })
    </script>
@endpush
