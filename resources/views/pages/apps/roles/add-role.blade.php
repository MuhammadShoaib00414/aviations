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
                            <td rowspan="{{ $module['row_span'] }}">{{ $module['name'] }}</td>
                            
                            {{-- Loop through Sub-modules --}}
                            @foreach ($module['children'] as $subModuleIndex => $subModule)
                                @if ($subModuleIndex > 0) <tr> @endif {{-- Start new row for each sub-module --}}
                                
                                {{-- Sub-module Name --}}
                                <td rowspan="{{ $subModule['row_span'] }}">{{ $subModule['name'] }}</td>
                                
                                {{-- Sub-links and Permissions --}}
                                @foreach ($subModule['children'] as $subLinkIndex => $subLink)
                                    @if ($subLinkIndex > 0) <tr> @endif
                                    
                                    {{-- Sub-Link Name --}}
                                    <td rowspan="{{ $subLink['row_span'] }}">{{ $subLink['name'] }}</td>


                                    @foreach ($subLink['children'] as $subLinkIndex1 => $subLink1)
                                        @if ($subLinkIndex1 > 0) <tr> @endif
                                        
                                        {{-- Sub-Link Name --}}
                                        <td >{{ $subLink1['name'] }}</td>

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
</script>