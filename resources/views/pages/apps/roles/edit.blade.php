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
        <div class="row">
            <div class="col-lg-1 col-sm-3 mt-4 pt-1">Role Name</div>
            <div class="col-lg-3 col-sm-3 mt-4"><input type="text" name="name" class="input rounded h-25px"
                    value="{{ $role->name ?? old('name') }}"></div>
            <div class="col-lg-1 col-sm-3 mt-4 pt-1">Role Level</div>
            <div class="col-lg-3 col-sm-3 mt-4">
                <select name="role_level" id="" class="input rounded h-25px" required>
                    <option value="">Select an option</option>
                    @foreach (range(1, 10) as $level)
                        <option value="{{ $level }}" {{ $role->role_level == $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="col-lg-4 col-sm-6 d-flex justify-content-end mt-2 align-items-center">
                <a href="{{ url('/roles-permissions-name-change') }}" target="_blank">
                    <button type="button" class="submitButton h-30px mt-0 w-150px me-5">
                        Edit Permission Name
                    </button>
                </a>
                <button type="reset"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between mt-0 align-items-center w-95px me-5">
                    Reset <i class="fa-refresh  fa-solid"></i>
                </button>
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between mt-0 ms-0 align-items-center w-95px me-0">Save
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
            <table class="table tableStandard table-striped table-sm mb-0">
                <thead style="background: #2e4362 !important">
                    <tr>
                        <th style="background: #2e4362 !important;color:white !important">Module</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permissionsByModule as $module)
                        {{-- Module Row --}}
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
                                        {{-- Loop through Sub-modules --}}
                                        <tbody>
                                            @foreach ($module['children'] as $subModuleIndex => $subModule)
                                                @if ($subModuleIndex > 0)
                                                    <tr>
                                                @endif

                                                {{-- Sub Module Name --}}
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

                                                {{-- Links and Permissions --}}
                                                @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                                    @if ($subLinkIndex > 0)
                                                        <tr>
                                                    @endif

                                                    {{-- Link Name --}}
                                                    <td rowspan="{{ $subLink['row_span'] }}"
                                                        style="border: 1px solid lightgray !important;width:20%">
                                                        @if ($subLink['name'] != '')
                                                            <input type="checkbox"
                                                                value="{{ $subLink['permission_id'] }}"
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
                                                        {{-- Sub-Link Name --}}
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
                                                        {{-- Permissions --}}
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
                                                        {{-- Permissions --}}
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
            $(document).ready(function() {
                $('.select-all').change(function() {
                    const target = $(this).data('target');
                    $(target).prop('checked', this.checked);
                });
            });
            $(document).ready(function() {
                // When checkbox is checked/unchecked
                $($("input[type='checkbox']")).change(function() {
                    var moduleId = $(this).attr('id');
                    var isChecked = $(this).is(':checked');
                    if (isChecked) {
                        $("." + moduleId).prop('checked', true);
                    } else {
                        $("." + moduleId).prop('checked', false);
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
