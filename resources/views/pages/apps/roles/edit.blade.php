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
            background-color: #d1ecf1; /* Light blue for sub-modules */
        }

        .permission-bg {
            background-color: #cfe2f3; /* Slightly different light blue for permissions */
        }

        .select-all-container {
            text-align: right; /* Align the Select All checkbox to the right */
        }
    </style>

    @section('title')
    Roles & Permissions
    @endsection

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
    
    <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-1">Name:</div>
            <div class="col-3"><input  type="text" name="name" class="input rounded" value="{{ $role->name ?? old('name') }}"></div>
            <x-input-error-field class="" :messages="$errors->get('name')" />
            {{-- <button class="submitButton" id="actionBtn">Add Role</button> --}}
        </div>

        <hr>

        <h2 class="mt-3">
            Permissions
        </h2>

        <div class="data-table table-responsive">
            <table class="table tableStandard table-striped table-sm mb-0">
                <thead>
                    <tr>
                        <th nowrap="nowrap" class="px-5" colspan="1">Module</th>
                        <th nowrap="nowrap" class="px-5" colspan="1">Sub-modules</th>
                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop through modules and sub-modules --}}
                    @foreach($permissionsByModule as $module => $subModules)
                        @foreach($subModules as $subModule => $permissions)
                            @php
                                $subModuleName = ucwords(str_replace(['/', '-'], ' ', $subModule));
                            @endphp
                            <tr>
                                <!-- Module Name -->
                                @if ($loop->first) <!-- Only show the module name for the first sub-module -->
                                    <td rowspan="{{ count($subModules) }}"
                                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:gray">
                                        <div class="d-flex justify-content-start ps-4 align-items-center">
                                            <div class="w-65px">{{ ucfirst($module) }}</div>
                                        </div>
                                    </td>
                                @endif
        
                                <!-- Sub-module Name -->
                                <td style="background-color: #d1ecf1;"> 
                                    <div class="d-flex justify-content-between align-items-center">
                                        <!-- Sub-module Name -->
                                        <label class="bg-transparent">{{ $subModuleName }}</label>
                                
                                        <!-- Select All Checkbox -->
                                        <div>
                                            <input type="checkbox" class="select-all" id="select-all-{{ $loop->parent->index }}-{{ $loop->index }}"
                                                data-target="#sub-module-{{ $loop->parent->index }}-{{ $loop->index }} input[type=checkbox]">
                                            <label class="bg-transparent ps-2" for="select-all-{{ $loop->parent->index }}-{{ $loop->index }}">Select All</label>
                                        </div>
                                    </div>
                                </td>
        
                                <!-- Permissions -->
                                <td style="background-color: #cfe2f3;"> <!-- Slightly different light blue for permissions -->
                                    <div class="d-flex align-items-center" id="sub-module-{{ $loop->parent->index }}-{{ $loop->index }}">
                                        @foreach($permissions as $permission)
                                            @php
                                                $content = explode('.', $permission->name);
                                                $action = ucfirst($content[1] ?? ''); 
                                            @endphp
                                            <div class="pe-2 permission-checkbox">
                                                <input name="permissions[]" type="checkbox" class="permission-checkbox" id="permission-{{ $loop->parent->index }}-{{ $loop->index }}-{{ $loop->iteration }}" value="{{ $permission->name }}" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                <label class="bg-transparent ps-2" for="permission-{{ $loop->parent->index }}-{{ $loop->index }}-{{ $loop->iteration }}">{{ $action }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="row">
            <div class="col-12 mt-5">
                <button type="submit" class="submitButton mx-0 submitButton-orange me-6">
                    <i class="fa fa-check-circle opacity-50 me-1"></i> Submit
                </button>
                <button type="reset" class="submitButton mx-0 submitButton-orange me-6"><i class="fa fa-undo opacity-50 me-1"></i>Reset</button>
            </div>
        </div>
    </form>
</x-default-layout>

<script>
    // jQuery to handle the Select All functionality
    $(document).ready(function() {
        $('.select-all').change(function() {
            const target = $(this).data('target');
            $(target).prop('checked', this.checked);
        });
    });
</script>
