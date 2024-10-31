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
                        {{-- <th>Sub-Links</th>
                        <th>Permissions</th> --}}
                    </tr>
                </thead>
                <tbody>
                <tr>
                    <th rowspan="2">Admin</th>
                    <td>Airline</td>
                </tr>
                <tr>
                    <td>Master Aircraft Type</td>
                </tr>

                <tr>
                    <th rowspan="2">Admin</th>
                    <td>Airline</td>
                </tr>
                <tr>
                    <td>Master Aircraft Type</td>
                </tr>
                    {{-- 
                    @foreach($permissionsByModule as $module)
                        <tr>
                            <td rowspan="{{$module['row_span']}}">{{$module['name']}}</td>
                            @if(isset($module['children']) && count($module['children']) > 0)
                                @foreach($module['children'] as $module1)
                                    <tr>
                                        <td >{{$module1['name']}}</td>
                                    </tr>
                                @endforeach
                            @else
                                <td colspan="3"></td>
                            @endif
                        </tr>
                    @endforeach
                    --}}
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