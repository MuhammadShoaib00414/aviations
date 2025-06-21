<x-default-layout>
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(-15%) scale(0.95) !important;
            background-color: #ffffff;
            padding: 0rem;
            color: #032e66;
            height: 7px;
            margin-left: 5px;
        }

        .sub-module-bg {
            background-color: #d1ecf1;
            /* Light blue for sub-modules */
        }

        .permission-bg {
            background-color: #cfe2f3;
            /* Slightly different light blue for permissions */
        }

        .select-all-container {
            text-align: right;
            /* Align the Select All checkbox to the right */
        }
    </style>

    @section('title')
        Roles & Permissions
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>

    {{-- Recursive Helper Function to Render Children --}}

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a aria-current="page" href="{{url('/roles')}}">Roles</a></li>
                <li><a href="#" class="w-225px">Roles & Permissions</a></li>
            </ul>
        </div>
    </div>

    <h2 class="mt-3">
        Roles
    </h2>

    <form method="POST" action="{{ route('admin.updateModuleName') }}">
        @csrf
        <div class="row">
            <div class="col-1">Name:</div>
            <div class="col-3">
                <input type="text" name="name" class="input rounded" required>
            </div>
            <x-input-error-field class="" :messages="$errors->get('name')" />
            {{-- <button class="submitButton" id="actionBtn">Add Role</button> --}}

            <div class="col-8 d-flex justify-content-end">
                <button type="reset"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between mt-0 align-items-center w-95px me-5">
                    Reset <i class="fa-refresh  fa-solid"></i>
                </button>
                <button type="submit"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between mt-0 ms-0 align-items-center w-95px me-0"
                    fdprocessedid="lavvme">Save <i class="fa-save fa-solid"></i>
                </button>
            </div>
        </div>

        <hr>

        <h2 class="mt-3">Permissions</h2>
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
                            {{-- Module name label and edit button --}}
                            <td>
                                <input type="checkbox" value="{{ $module['permission_id'] }}" name="permissions[]"
                                    class="module-checkbox" data-id="{{ $module['permission_id'] }}"
                                    id="module-{{ $module['permission_id'] }}">
                                <label class="bg-transparent fw-bold" id="label-{{ $module['permission_id'] }}"
                                    for="module-{{ $module['permission_id'] }}">{{ $module['subname'] }}</label>
                                <button type="button" class="btn btn-sm btn-primary edit-btn ms-2"
                                    data-id="{{ $module['module_id'] }}" data-name="{{ $module['subname'] }}">
                                    <i class="fa-solid fa-edit"></i>
                                </button>

                                {{-- Hidden input field for editing --}}
                                <div id="edit-form-{{ $module['module_id'] }}" style="display:none;" class="mt-2">
                                    <input type="text" class="form-control form-control-sm d-inline-block me-2"
                                        id="edit-input-{{ $module['module_id'] }}" style="width: 200px;"
                                        value="{{ $module['subname'] }}">
                                    <button type="button" class="btn btn-sm btn-success save-btn"
                                        data-id="{{ $module['module_id'] }}">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger cancel-btn ms-1"
                                        data-id="{{ $module['module_id'] }}">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr class="collapse" id="collapse{{ $module['permission_id'] }}">
                            <td style="padding:3px !important">
                                <div class="data-table table-responsive">
                                    <table class="table tableStandard table-striped table-sm mb-0">
                                        <thead>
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
                                                    style="border-right: 1px solid lightgray !important">
                                                    <input type="checkbox" value="{{ $subModule['permission_id'] }}"
                                                        name="permissions[]"
                                                        class="module-{{ $module['permission_id'] }} submodule-checkbox"
                                                        data-id="{{ $module['permission_id'] }}"
                                                        id="submodule-{{ $subModule['permission_id'] }}">

                                                    <label class="bg-transparent fw-bold"
                                                        id="sublabel-{{ $subModule['permission_id'] }}"
                                                        for="submodule-{{ $subModule['permission_id'] }}">{{ $subModule['subname'] }}</label>

                                                    <button type="button"
                                                        class="btn btn-sm btn-primary edit-submodule-btn ms-2"
                                                        data-id="{{ $subModule['module_id'] }}"
                                                        data-name="{{ $subModule['subname'] }}">
                                                        <i class="fa-solid fa-edit"></i>
                                                    </button>

                                                    {{-- Hidden input field for editing submodule --}}
                                                    <div id="edit-submodule-form-{{ $subModule['module_id'] }}"
                                                        style="display:none;" class="mt-2">
                                                        <input type="text"
                                                            class="form-control form-control-sm d-inline-block me-2"
                                                            id="edit-submodule-input-{{ $subModule['module_id'] }}"
                                                            style="width: 200px;" value="{{ $subModule['subname'] }}">
                                                        <button type="button"
                                                            class="btn btn-sm btn-success save-submodule-btn"
                                                            data-id="{{ $subModule['module_id'] }}">
                                                            <i class="fa-solid fa-check"></i>
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-sm btn-danger cancel-submodule-btn ms-1"
                                                            data-id="{{ $subModule['module_id'] }}">
                                                            <i class="fa-solid fa-times"></i>
                                                        </button>
                                                    </div>
                                                </td>

                                                {{-- Links and Permissions --}}
                                                @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                                    @if ($subLinkIndex > 0)
                                                        <tr>
                                                    @endif

                                                    {{-- Link Name --}}
                                                    <td rowspan="{{ $subLink['row_span'] }}">
                                                        @if ($subLink['name'] != '')
                                                            <input type="checkbox"
                                                                value="{{ $subLink['permission_id'] }}"
                                                                name="permissions[]"
                                                                class="module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }}"
                                                                id="link-{{ $subLink['permission_id'] }}">

                                                            <label class="bg-transparent"
                                                                id="link-label-{{ $subLink['permission_id'] }}"
                                                                for="link-{{ $subLink['permission_id'] }}">{{ $subLink['subname'] }}</label>

                                                            <button type="button"
                                                                class="btn btn-sm btn-primary edit-link-btn ms-2"
                                                                data-id="{{ $subLink['module_id'] }}"
                                                                data-name="{{ $subLink['subname'] }}">
                                                                <i class="fa-solid fa-edit"></i>
                                                            </button>

                                                            {{-- Hidden input field for editing link --}}
                                                            <div id="edit-link-form-{{ $subLink['module_id'] }}"
                                                                style="display:none;" class="mt-2">
                                                                <input type="text"
                                                                    class="form-control form-control-sm d-inline-block me-2"
                                                                    id="edit-link-input-{{ $subLink['module_id'] }}"
                                                                    style="width: 200px;"
                                                                    value="{{ $subLink['subname'] }}">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success save-link-btn"
                                                                    data-id="{{ $subLink['module_id'] }}">
                                                                    <i class="fa-solid fa-check"></i>
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger cancel-link-btn ms-1"
                                                                    data-id="{{ $subLink['module_id'] }}">
                                                                    <i class="fa-solid fa-times"></i>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    @foreach ($subLink['children'] as $subLinkIndex1 => $subLink1)
                                                        @if ($subLinkIndex1 > 0)
                                                            <tr>
                                                        @endif
                                                        {{-- Sub-Link Name --}}
                                                        <td>
                                                            @if ($subLink1['name'] != '')
                                                                <input type="checkbox"
                                                                    value="{{ $subLink1['permission_id'] }}"
                                                                    name="permissions[]"
                                                                    class="module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }}"
                                                                    id="sublink-{{ $subLink1['permission_id'] }}">

                                                                <label class="bg-transparent"
                                                                    id="sublink-label-{{ $subLink1['permission_id'] }}"
                                                                    for="sublink-{{ $subLink1['permission_id'] }}">{{ $subLink1['name'] }}</label>

                                                                <button type="button"
                                                                    class="btn btn-sm btn-primary edit-sublink-btn ms-2"
                                                                    data-id="{{ $subLink1['module_id'] ?? '' }}"
                                                                    {{-- Add null coalescing operator --}}
                                                                    data-name="{{ $subLink1['name'] }}">
                                                                    <i class="fa-solid fa-edit"></i>
                                                                </button>

                                                                {{-- Hidden input field for editing sublink --}}
                                                                <div id="edit-sublink-form-{{ $subLink1['module_id'] ?? '' }}"
                                                                    style="display:none;" class="mt-2">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm d-inline-block me-2"
                                                                        id="edit-sublink-input-{{ $subLink1['module_id'] ?? '' }}"
                                                                        style="width: 200px;"
                                                                        value="{{ $subLink1['name'] }}">
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-success save-sublink-btn"
                                                                        data-id="{{ $subLink1['module_id'] ?? '' }}">
                                                                        <i class="fa-solid fa-check"></i>
                                                                    </button>
                                                                    <button type="button"
                                                                        class="btn btn-sm btn-danger cancel-sublink-btn ms-1"
                                                                        data-id="{{ $subLink1['module_id'] ?? '' }}">
                                                                        <i class="fa-solid fa-times"></i>
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        {{-- Permissions --}}
                                                        <td>
                                                            @if (isset($subLink1['children']))
                                                                @foreach ($subLink1['children'] as $permission)
                                                                    @if ($permission['name'] == 'Create')
                                                                        <input
                                                                            class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                            name="permissions[]" type="checkbox"
                                                                            value="{{ $permission['permission_id'] }}"
                                                                            id="c-permission-{{ $permission['permission_id'] }}">
                                                                        <label class="form-check-label bg-transparent"
                                                                            for="c-permission-{{ $permission['permission_id'] }}">Create</label>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($subLink1['children']))
                                                                @foreach ($subLink1['children'] as $permission)
                                                                    @if ($permission['name'] == 'View')
                                                                        <input
                                                                            class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                            name="permissions[]" type="checkbox"
                                                                            value="{{ $permission['permission_id'] }}"
                                                                            id="v-permission-{{ $permission['permission_id'] }}">
                                                                        <label class="form-check-label bg-transparent"
                                                                            for="v-permission-{{ $permission['permission_id'] }}">View</label>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($subLink1['children']))
                                                                @foreach ($subLink1['children'] as $permission)
                                                                    @if ($permission['name'] == 'Edit')
                                                                        <input
                                                                            class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                            name="permissions[]" type="checkbox"
                                                                            value="{{ $permission['permission_id'] }}"
                                                                            id="e-permission-{{ $permission['permission_id'] }}">
                                                                        <label class="form-check-label bg-transparent"
                                                                            for="e-permission-{{ $permission['permission_id'] }}">Edit</label>
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($subLink1['children']))
                                                                @foreach ($subLink1['children'] as $permission)
                                                                    @if ($permission['name'] == 'Delete')
                                                                        <input
                                                                            class="form-check-input1 module-{{ $module['permission_id'] }} submodule-{{ $subModule['permission_id'] }} link-{{ $subLink['permission_id'] }} sublink-{{ $subLink1['permission_id'] }}"
                                                                            name="permissions[]" type="checkbox"
                                                                            value="{{ $permission['permission_id'] }}"
                                                                            id="d-permission-{{ $permission['permission_id'] }}">
                                                                        <label class="form-check-label bg-transparent"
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
                    class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center w-95px me-0"
                    fdprocessedid="lavvme">Save <i class="fa-save fa-solid"></i>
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
            $(document).ready(function() {
                // Your existing checkbox handlers
                $('.select-all').change(function() {
                    const target = $(this).data('target');
                    $(target).prop('checked', this.checked);
                });

                $($("input[type='checkbox']")).change(function() {
                    var moduleId = $(this).attr('id');
                    var isChecked = $(this).is(':checked');
                    if (isChecked) {
                        $("." + moduleId).prop('checked', true);
                    } else {
                        $("." + moduleId).prop('checked', false);
                    }
                });

                // Module Edit Handlers
                $('.edit-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#label-${id}`).hide();
                    $(this).hide();
                    $(`#edit-form-${id}`).show();
                });

                $('.cancel-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#edit-form-${id}`).hide();
                    $(`#label-${id}`).show();
                    $(`.edit-btn[data-id="${id}"]`).show();
                });

                $('.save-btn').click(function() {
                    const id = $(this).data('id');
                    const newName = $(`#edit-input-${id}`).val();
                    updateModuleName(id, newName, 'module');
                });

                // Sub Module Edit Handlers
                $('.edit-submodule-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#sublabel-${id}`).hide();
                    $(this).hide();
                    $(`#edit-submodule-form-${id}`).show();
                });

                $('.cancel-submodule-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#edit-submodule-form-${id}`).hide();
                    $(`#sublabel-${id}`).show();
                    $(`.edit-submodule-btn[data-id="${id}"]`).show();
                });

                $('.save-submodule-btn').click(function() {
                    const id = $(this).data('id');
                    const newName = $(`#edit-submodule-input-${id}`).val();
                    updateModuleName(id, newName, 'submodule');
                });

                // Link Edit Handlers
                $('.edit-link-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#link-label-${id}`).hide();
                    $(this).hide();
                    $(`#edit-link-form-${id}`).show();
                });

                $('.cancel-link-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#edit-link-form-${id}`).hide();
                    $(`#link-label-${id}`).show();
                    $(`.edit-link-btn[data-id="${id}"]`).show();
                });

                $('.save-link-btn').click(function() {
                    const id = $(this).data('id');
                    const newName = $(`#edit-link-input-${id}`).val();
                    updateModuleName(id, newName, 'link');
                });

                // Sub Link Edit Handlers
                $('.edit-sublink-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#sublink-label-${id}`).hide();
                    $(this).hide();
                    $(`#edit-sublink-form-${id}`).show();
                });

                $('.cancel-sublink-btn').click(function() {
                    const id = $(this).data('id');
                    $(`#edit-sublink-form-${id}`).hide();
                    $(`#sublink-label-${id}`).show();
                    $(`.edit-sublink-btn[data-id="${id}"]`).show();
                });

                $('.save-sublink-btn').click(function() {
                    const id = $(this).data('id');
                    const newName = $(`#edit-sublink-input-${id}`).val();
                    updateModuleName(id, newName, 'sublink');
                });

                // Common update function for all types
                function updateModuleName(id, newName, type) {
                    // Show loading indicator or disable buttons if needed
                    const saveBtn = $(`.save-${type}-btn[data-id="${id}"]`);
                    const originalSaveText = saveBtn.html();
                    saveBtn.html('<i class="fa-solid fa-spinner fa-spin"></i>');
                    saveBtn.prop('disabled', true);

                    $.ajax({
                        url: '/update-module-name',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            module_id: id,
                            new_name: newName,
                            type: type
                        },
                        success: function(response) {
                            if (response.success) {
                                // Update label text based on type
                                const labelId = type === 'module' ? `label-${id}` :
                                    type === 'submodule' ? `sublabel-${id}` :
                                    type === 'link' ? `link-label-${id}` :
                                    `sublink-label-${id}`;

                                $(`#${labelId}`).text(newName);

                                // Hide edit form
                                $(`#edit-${type}-form-${id}`).hide();
                                $(`#${labelId}`).show();
                                $(`.edit-${type}-btn[data-id="${id}"]`).show();

                                // Show success notification
                                // toastr.success('Name updated successfully!');
                                renderFlasher(
                                    'success', // Type (success/error/warning/info)
                                    'Success', // Title
                                    'Name updated' // Message
                                );
                            } else {
                                toastr.error('Failed to update name');
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'Failed to update name';
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }
                            // toastr.error(errorMessage);
                            renderFlasher(
                                'error', // Type (success/error/warning/info)
                                'Error', // Title
                                errorMessage // Message
                            );
                        },
                        complete: function() {
                            // Reset save button state
                            saveBtn.html(originalSaveText);
                            saveBtn.prop('disabled', false);
                        }
                    });
                }

                // Add CSRF token to all AJAX requests
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            });
        </script>
    @endpush

</x-default-layout>
