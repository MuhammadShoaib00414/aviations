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

    @section('title')
        Roles & Permissions
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('roles') }}" aria-current="page">Roles</a></li>
                <li><a href="#" class="w-225px">Roles & Permissions</a></li>
            </ul>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')
        <div class="row mt-3">
            <div class="col-lg-1 col-sm-3 pt-1">Role Name</div>
            <div class="col-lg-3 col-sm-3"><input type="text" name="name" class="input rounded h-25px"
                    value="{{ $role->name ?? old('name') }}"></div>
            <div class="col-lg-1 col-sm-3 pt-1">Role Level</div>
            <div class="col-lg-3 col-sm-3">
                <select name="role_level" id="" class="input rounded h-25px" required>
                    <option value="">Select an option</option>
                    @foreach (range(1, 10) as $level)
                        <option value="{{ $level }}" {{ $role->role_level == $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-lg-4 col-sm-6 d-flex justify-content-end align-items-center">
                <a href="{{ url('/roles-permissions-name-change') }}" target="_blank">
                    <button type="button" style="height: 27px" class="submitButton my-0 w-150px me-5">
                        Edit Permission Name
                    </button>
                </a>
                <button type="reset"
                    style="height: 27px" class="submitButton submitButton-orange d-flex justify-content-between my-0 align-items-center w-95px me-5">
                    Reset <i class="fa-refresh  fa-solid"></i>
                </button>
                <button type="submit"
                    style="height: 27px" class="submitButton submitButton-green d-flex justify-content-between my-0 ms-0 align-items-center w-95px me-0">Save
                    <i class="fa-save fa-solid"></i>
                </button>
            </div>
            <x-input-error-field class="" :messages="$errors->get('name')" />
        </div>

        <hr>

        <h2 class="mt-3">
            Permissions
        </h2>
        <div class="data-table table-responsive">
            <div class="nav nav-tabs nav-line-tabs mb-3" id="moduleTabs" role="tablist">
                @foreach ($permissionsByModule as $moduleIndex => $module)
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
                @foreach ($permissionsByModule as $moduleIndex => $module)
                    <div class="tab-pane fade {{ $moduleIndex === 0 ? 'show active' : '' }}"
                        id="module-{{ $module['permission_id'] }}" role="tabpanel"
                        aria-labelledby="tab-{{ $module['permission_id'] }}">

                        <!-- Module Checkbox -->
                        <div class="d-flex align-items-center mb-3">
                            <input type="checkbox" value="{{ $module['permission_id'] }}" name="permissions[]"
                                class="h-15px w-15px me-2 module-checkbox" id="module-{{ $module['permission_id'] }}"
                                data-id="{{ $module['permission_id'] }}"
                                @if (in_array($module['permission_id'], $role_has_permissions)) checked @endif>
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
                                                    name="permissions[]"
                                                    data-module-id="{{ $module['permission_id'] }}"
                                                    class="module-{{ $module['permission_id'] }} h-15px w-15px me-2 submodule-checkbox"
                                                    id="submodule-{{ $subModule['permission_id'] }}"
                                                    @if (in_array($subModule['permission_id'], $role_has_permissions)) checked @endif>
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
                                                        {{-- @foreach ($subModule['children'] as $link)
                                                            @foreach ($link['children'] as $sublink)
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
                                                                                @if (in_array($link['permission_id'], $role_has_permissions)) checked @endif>
                                                                            <label class="mb-0 ms-2 h-15px"
                                                                                for="link-{{ $link['permission_id'] }}">{{ $link['name'] }}</label>
                                                                        @endif
                                                                    </td>

                                                                    <td class="checkbox-containers align-items-center h-25px"
                                                                        style="border-right: 1px solid lightgray !important;">
                                                                        @if ($sublink['name'])
                                                                            <input type="checkbox"
                                                                                value="{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]"
                                                                                data-link-id="{{ $link['permission_id'] }}"
                                                                                class="h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }}"
                                                                                id="sublink-{{ $sublink['permission_id'] }}"
                                                                                @if (in_array($sublink['permission_id'], $role_has_permissions)) checked @endif>
                                                                            <label class="mb-0 ms-2 h-15px"
                                                                                for="sublink-{{ $sublink['permission_id'] }}">{{ $sublink['name'] }}</label>
                                                                        @endif
                                                                    </td>

                                                                    <!-- Permission Checkboxes -->
                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php $createPermission = collect($sublink['children'] ?? [])->firstWhere('name', 'Create') @endphp
                                                                        @if ($createPermission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $createPermission['permission_id'] }}"
                                                                                id="c-permission-{{ $createPermission['permission_id'] }}"
                                                                                @if (in_array($createPermission['permission_id'], $role_has_permissions)) checked @endif>
                                                                        @endif
                                                                    </td>

                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php $viewPermission = collect($sublink['children'] ?? [])->firstWhere('name', 'View') @endphp
                                                                        @if ($viewPermission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $viewPermission['permission_id'] }}"
                                                                                id="v-permission-{{ $viewPermission['permission_id'] }}"
                                                                                @if (in_array($viewPermission['permission_id'], $role_has_permissions)) checked @endif>
                                                                        @endif
                                                                    </td>

                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php $editPermission = collect($sublink['children'] ?? [])->firstWhere('name', 'Edit') @endphp
                                                                        @if ($editPermission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $editPermission['permission_id'] }}"
                                                                                id="e-permission-{{ $editPermission['permission_id'] }}"
                                                                                @if (in_array($editPermission['permission_id'], $role_has_permissions)) checked @endif>
                                                                        @endif
                                                                    </td>

                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php $deletePermission = collect($sublink['children'] ?? [])->firstWhere('name', 'Delete') @endphp
                                                                        @if ($deletePermission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $deletePermission['permission_id'] }}"
                                                                                id="d-permission-{{ $deletePermission['permission_id'] }}"
                                                                                @if (in_array($deletePermission['permission_id'], $role_has_permissions)) checked @endif>
                                                                        @endif
                                                                    </td>

                                                                    <td
                                                                        class="checkbox-containers align-items-center h-25px text-center">
                                                                        @php $exportPermission = collect($sublink['children'] ?? [])->firstWhere('name', 'Export') @endphp
                                                                        @if ($exportPermission)
                                                                            <input
                                                                                class="form-check-input1 h-15px w-15px module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $link['permission_id'] }} sublink-{{ $sublink['permission_id'] }}"
                                                                                name="permissions[]" type="checkbox"
                                                                                value="{{ $exportPermission['permission_id'] }}"
                                                                                id="ex-permission-{{ $exportPermission['permission_id'] }}"
                                                                                @if (in_array($exportPermission['permission_id'], $role_has_permissions)) checked @endif>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endforeach --}}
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
                                                                                        @if (in_array($link['permission_id'], $role_has_permissions)) checked @endif>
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
                                                                                    @if (in_array($sublink['permission_id'], $role_has_permissions)) checked @endif>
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
                                                                                        @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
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
                                                                                @if (in_array($link['permission_id'], $role_has_permissions)) checked @endif>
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
                                                                                    name="permissions[]"
                                                                                    type="checkbox"
                                                                                    value="{{ $permission['permission_id'] }}"
                                                                                    id="{{ strtolower($action[0]) }}-permission-{{ $permission['permission_id'] }}"
                                                                                    @if (in_array($permission['permission_id'], $role_has_permissions)) checked @endif>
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

        <div class="row">
            <div class="col-12 mt-5 d-flex justify-content-end">
                <button type="reset"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                    Reset <i class="fa-refresh  fa-solid"></i>
                </button>
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center w-95px me-0">Save
                    <i class="fa-save fa-solid"></i>
                </button>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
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
        </script>
    @endpush
</x-default-layout>
