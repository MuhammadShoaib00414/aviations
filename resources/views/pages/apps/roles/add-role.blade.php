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

    {{-- Recursive Helper Function to Render Children --}}

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Roles</a></li>
                <li><a href="#" class="w-225px">Roles & Permissions</a></li>
            </ul>
        </div>
    </div>

    <h2 class="mt-3">
        Roles
    </h2>

    <form method="POST" action="{{ route('admin.roles.store') }}">
        @csrf
        <div class="row">
            <div class="col-1">Name:</div>
            <div class="col-3">
                <input type="text" name="name" class="input rounded" required>
            </div>
            <x-input-error-field class="" :messages="$errors->get('name')" />
            {{-- <button class="submitButton" id="actionBtn">Add Role</button> --}}
        </div>

        <hr>

        <h2 class="mt-3">Permissions</h2>
        <div class="data-table table-responsive">
            <table class="table tableStandard table-striped table-sm mb-0">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Sub-modules</th>
                        <th>Links</th>
                        <th>Sub-Links</th>
                        <th colspan="4">Permission</th>

                    </tr>
                </thead>
                <tbody>
                     @foreach($permissionsByModule as $module)
                        {{-- Module Row --}}
                        <tr>
                            <!-- <td rowspan="{{ $module['row_span'] }}">{{ $module['name'] }}</td> -->

                            <td rowspan="{{ $module['row_span'] }}">
                                <input type="checkbox" class="module-checkbox" id="module-{{ $module['name'] }}">
                                <label for="module-{{ $module['name'] }}">{{ $module['name'] }}</label>
                            </td>
                            
                            {{-- Loop through Sub-modules --}}
                            @foreach ($module['children'] as $subModuleIndex => $subModule)
                                @if ($subModuleIndex > 0) <tr> @endif 
                                
                                {{-- Sub-module Name --}}
                                <!-- <td rowspan="{{ $subModule['row_span'] }}">{{ $subModule['name'] }}</td> -->
                                <td rowspan="{{ $subModule['row_span'] }}">
                                        <input type="checkbox" class="submodule-checkbox" id="submodule-{{ $subModule['name'] }}"
                                            data-module="module-{{ $module['name'] }}">
                                        <label for="submodule-{{ $subModule['name'] }}">{{ $subModule['name'] }}</label>
                                    </td>
                                
                                {{-- Sub-links and Permissions --}}
                                @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                    @if ($subLinkIndex > 0) <tr> @endif
                                    
                                    {{-- Sub-Link Name --}}
                                    <!-- <td rowspan="{{ $subLink['row_span'] }}">{{ $subLink['name'] }}</td> -->

                                    <td rowspan="{{ $subLink['row_span'] }}">
                                    @if ($subLink['name'] != '')
                                                <input type="checkbox" class="link-checkbox" id="link-{{ $subLink['name'] }}"
                                                    data-submodule="submodule-{{ $subModule['name'] }}">
                                                <label for="link-{{ $subLink['name'] }}">{{ $subLink['name'] }}</label>
                                                @endif
                                            </td>
                                    @foreach ($subLink['children'] as $subLinkIndex1 => $subLink1)
                                        @if ($subLinkIndex1 > 0) <tr> @endif
                                        
                                        {{-- Sub-Link Name --}}
                                        <!-- <td >{{ $subLink1['name'] }}</td> -->
                                        <td>
                                            @if ($subLink1['name'] != '')
                                            <input type="checkbox" class="sublink-checkbox" id="sublink-{{ $subLink1['name'] }}"
                                                            data-link="link-{{ $subLink['name'] }}">
                                                        <label for="sublink-{{ $subLink1['name'] }}">{{ $subLink1['name'] }}</label>
                                            @endif
                                                       
                                                    </td>

                                        {{-- Permissions --}}
                                        <td>
                                            @if(isset($subLink1['children']))
                                                @foreach($subLink1['children'] as $permission)
                                                    @if($permission['name'] == "Create")
                                                        <input class="form-check-input1" name="permissions[]" type="checkbox" value="{{$permission['permission_id']}}" id="c-permission-{{$permission['permission_id']}}">
                                                        <label class="form-check-label" for="c-permission-{{$permission['permission_id']}}">Create</label>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if(isset($subLink1['children']))
                                                @foreach($subLink1['children'] as $permission)
                                                    @if($permission['name'] == "View")
                                                        <input class="form-check-input1" name="permissions[]" type="checkbox" value="{{$permission['permission_id']}}" id="v-permission-{{$permission['permission_id']}}">
                                                        <label class="form-check-label" for="v-permission-{{$permission['permission_id']}}">View</label>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if(isset($subLink1['children']))
                                                @foreach($subLink1['children'] as $permission)
                                                    @if($permission['name'] == "Edit")
                                                        <input class="form-check-input1" name="permissions[]" type="checkbox" value="{{$permission['permission_id']}}" id="e-permission-{{$permission['permission_id']}}">
                                                        <label class="form-check-label" for="e-permission-{{$permission['permission_id']}}">Edit</label>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>

                                        <td>
                                            @if(isset($subLink1['children']))
                                                @foreach($subLink1['children'] as $permission)
                                                    @if($permission['name'] == "Delete")
                                                        <input class="form-check-input1" name="permissions[]" type="checkbox" value="{{$permission['permission_id']}}" id="d-permission-{{$permission['permission_id']}}">
                                                        <label class="form-check-label" for="d-permission-{{$permission['permission_id']}}">Delete</label>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </td>
                                    {{-- Permissions --}}


                                        @if ($subLinkIndex1 > 0) </tr> @endif
                                    @endforeach

                                    

                                    @if ($subLinkIndex > 0) </tr> @endif
                                @endforeach

                                @if ($subModuleIndex > 0) </tr> @endif
                            @endforeach
                        </tr>
                    @endforeach 

                    <!-- @foreach($permissionsByModule as $module)
                        {{-- Module Row --}}
                        <tr>
                            <td rowspan="{{ $module['row_span'] }}">
                                <input type="checkbox" class="module-checkbox" id="module-{{ $module['name'] }}">
                                <label for="module-{{ $module['name'] }}">{{ $module['name'] }}</label>
                            </td>

                            {{-- Loop through Sub-modules --}}
                            @foreach ($module['children'] as $subModuleIndex => $subModule)
                                    @if ($subModuleIndex > 0)
                                    <tr> @endif

                                    {{-- Sub-module Name --}}
                                    <td rowspan="{{ $subModule['row_span'] }}">
                                        <input type="checkbox" class="submodule-checkbox" id="submodule-{{ $subModule['name'] }}"
                                            data-module="module-{{ $module['name'] }}">
                                        <label for="submodule-{{ $subModule['name'] }}">{{ $subModule['name'] }}</label>
                                    </td>

                                    {{-- Sub-links and Permissions --}}
                                    @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                            @if ($subLinkIndex > 0)
                                            <tr> @endif

                                            {{-- Sub-Link Name --}}
                                            <td rowspan="{{ $subLink['row_span'] }}">
                                                <input type="checkbox" class="link-checkbox" id="link-{{ $subLink['name'] }}"
                                                    data-submodule="submodule-{{ $subModule['name'] }}">
                                                <label for="link-{{ $subLink['name'] }}">{{ $subLink['name'] }}</label>
                                            </td>

                                            @foreach ($subLink['children'] as $subLinkIndex1 => $subLink1)
                                                    @if ($subLinkIndex1 > 0)
                                                    <tr> @endif

                                                    {{-- Sub-Link Name --}}
                                                    <td>
                                                        <input type="checkbox" class="sublink-checkbox" id="sublink-{{ $subLink1['name'] }}"
                                                            data-link="link-{{ $subLink['name'] }}">
                                                        <label for="sublink-{{ $subLink1['name'] }}">{{ $subLink1['name'] }}</label>
                                                    </td>

                                                    {{-- Permissions --}}
                                                    <td>
                                                        @if(isset($subLink1['children']))
                                                            @foreach($subLink1['children'] as $permission)
                                                                @if($permission['name'] == "Create")
                                                                    <input class="form-check-input1 permission-checkbox" name="permissions[]" type="checkbox"
                                                                        value="{{$permission['permission_id']}}"
                                                                        id="c-permission-{{$permission['permission_id']}}"
                                                                        data-sublink="sublink-{{ $subLink1['name'] }}">
                                                                    <label class="form-check-label"
                                                                        for="c-permission-{{$permission['permission_id']}}">Create</label>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </td>
                                                    {{-- Other permissions (View, Edit, Delete) similar to Create --}}
                                            @endforeach

                                            @if ($subLinkIndex > 0)
                                            </tr> @endif
                                    @endforeach

                                @if ($subModuleIndex > 0) </tr> @endif
                            @endforeach
                        </tr>
                    @endforeach -->

                </tbody>
            </table>
        </div>

        <div class="row">
            <div class="col-12 mt-5">
                <button type="submit" class="submitButton mx-0 submitButton-orange me-6">
                    <i class="fa fa-check-circle opacity-50 me-1"></i> Submit
                </button>
                <button type="reset" class="submitButton mx-0 submitButton-orange me-6">
                    <i class="fa fa-undo opacity-50 me-1"></i>Reset
                </button>
            </div>
        </div>
    </form>


</x-default-layout>

<script>
    $(document).ready(function () {
        $('.select-all').change(function () {
            const target = $(this).data('target');
            $(target).prop('checked', this.checked);
        });
    });
    $(document).ready(function () {
        // When module checkbox is checked/unchecked
        $('.module-checkbox').change(function () {
            var module = $(this).attr('id');
            var isChecked = $(this).is(':checked');

            // Check/uncheck all submodule, link, sublink, and permission checkboxes under this module
            $('input[data-module="' + module + '"], input[data-submodule], input[data-link], input[data-sublink]').prop('checked', isChecked);
        });

        // When submodule checkbox is checked/unchecked
        $('.submodule-checkbox').change(function () {
            var submodule = $(this).attr('id');
            var isChecked = $(this).is(':checked');

            // Check/uncheck all link, sublink, and permission checkboxes under this submodule
            $('input[data-submodule="' + submodule + '"], input[data-link], input[data-sublink]').prop('checked', isChecked);

            // If all submodules under this module are checked/unchecked, update the module checkbox
            updateModuleCheckbox($(this).data('module'));
        });

        // When link checkbox is checked/unchecked
        $('.link-checkbox').change(function () {
            var link = $(this).attr('id');
            var isChecked = $(this).is(':checked');

            // Check/uncheck all sublink and permission checkboxes under this link
            $('input[data-link="' + link + '"], input[data-sublink]').prop('checked', isChecked);

            // If all links under this submodule are checked/unchecked, update the submodule checkbox
            updateSubmoduleCheckbox($(this).data('submodule'));
        });

        // When sublink checkbox is checked/unchecked
        $('.sublink-checkbox').change(function () {
            var sublink = $(this).attr('id');
            var isChecked = $(this).is(':checked');

            // If all sublinks under this link are checked/unchecked, update the link checkbox
            updateLinkCheckbox($(this).data('link'));
        });

        // Helper functions to update parent checkboxes
        function updateModuleCheckbox(moduleId) {
            var allChecked = $('input[data-module="' + moduleId + '"]:not(:checked)').length === 0;
            $('#' + moduleId).prop('checked', allChecked);
        }

        function updateSubmoduleCheckbox(submoduleId) {
            var allChecked = $('input[data-submodule="' + submoduleId + '"]:not(:checked)').length === 0;
            $('#' + submoduleId).prop('checked', allChecked);
        }

        function updateLinkCheckbox(linkId) {
            var allChecked = $('input[data-link="' + linkId + '"]:not(:checked)').length === 0;
            $('#' + linkId).prop('checked', allChecked);
        }
    });

</script>