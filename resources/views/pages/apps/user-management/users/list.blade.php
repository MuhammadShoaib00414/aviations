<x-default-layout>
    <style>
        .input:focus ~ label, input:valid ~ label, select:valid ~ label, textarea:valid ~ label {
            transform: translateY(0%) scale(0.95) !important;
            background-color: #ffffff;
            padding: 0rem;
            color: #032e66;
            height: 7px;
        }
    </style>
    @section('title')
        User Admin
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">User Admin</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mx-4 mt-4   ">
                    <label class="ms-2 mb-0">First name </label>
                    <input class=" input  rounded h-25px" id="input4">
                </div>

                <div class="col mx-4 mt-4   ">
                    <label class="ms-2 mb-0">Last Name </label>
                    <input class=" input  rounded h-25px" id="input4">
                </div>
                <div class="col mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Department</label>
                    <select class="input rounded h-25px" >
                        <option>Finance</option>
                        <option>HR</option>
                        <option>Management</option>
                        <option>Operations</option>
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                    <label class="ms-2 mb-0">Privilege</label>

                    <select class="input rounded h-25px">
                        <option value="" selected="">All</option>
                    </select>
                </div>
                <div class="col mx-4 mt-4  ">
                </div>
            </div>
        </div>
        <div class="card-footer p-3">
            <div class="row justify-content-end pe-lg-6">
                <div class="col-lg-1 col-sm-6 mt-1 px-1 me-2">
                    <button type="submit" class="submitButton mx-0 submitButton-red">
                        Reset
                    </button>
                </div>
                <div class="col-lg-1 col-sm-6 mt-1 px-1">
                    <button type="submit" class="submitButton mx-0">
                        Generate
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-2">
        <div class="col searchCol ms-7">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                       class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 pe-lg-8">
            <div class="d-flex justify-content-end exportBtns pe-4">
                <button type="button" class="btn btn-primary btn-sm  me-5" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
                </button>
                <div id="kt_datatable_export_menu"
                     class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                     data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                         id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                            id="filter_status">

                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table id="userTable" class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
            <tr>
                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                <th class="text-center align-middle text-nowrap px-5">Picture</th>
                <th class="text-center align-middle text-nowrap px-5">First Name</th>
                <th class="text-center align-middle text-nowrap px-5">Last Name</th>
                <th class="text-center align-middle text-nowrap px-5">Email</th>
                <th class="text-center align-middle text-nowrap px-5">Base</th>
                <th class="text-center align-middle text-nowrap px-5">User Role</th>
                <th class="text-center align-middle text-nowrap px-5">Department</th>
                <th class="text-center align-middle text-nowrap px-5">Position</th>
                <th class="text-center align-middle text-nowrap px-5">Status</th>
                <th class="text-center align-middle text-nowrap px-5">Privilige</th>
                <th class="text-center align-middle text-nowrap px-5">Modules</th>
            </tr>
            </thead>
            <tbody>

                @foreach($employees as $employee)

                    <tr class="toggleRow">
                        <td class="text-center align-middle text-nowrap px-5">{{ $loop->iteration }}</td>
                        <td class="text-center align-middle text-nowrap px-5">
                            <span class="theme-avtar">
                                <img id="blah" width="35"
                                     src="{{ isset($employee->user) && !empty($employee->user->avatar) ? asset('uploads/avatar/' . $employee->user->avatar) : asset('uploads/avatar/avatar.png') }}" />

                           </span>
                        </td>
                        <td class="text-center align-middle text-nowrap px-5">{{ $employee->first_name }}</td>
                        <td class="text-center align-middle text-nowrap px-5">{{ $employee->last_name }}</td>
                        <td class="text-center align-middle text-nowrap px-5">{{ $employee->user->email }}</td>
                        <td class="text-center align-middle text-nowrap px-5">
                            @php
                                $airport_name = DB::table('airports')
                                    ->where('id', $employee->user?->airport_id)
                                    ->first();
                                if ($airport_name) {
                                    echo $airport_name->iata_code;
                                } else {
                                    echo 'N/A';
                                }
                            @endphp
                        </td>
                        <td class="text-center align-middle text-nowrap px-5">
                            {{ $employee->user->type }}
                        </td>
                        <td class="text-center align-middle text-nowrap px-5">{{ $employee->department->name ?? '-' }}</td>
                        <td class="text-center align-middle text-nowrap px-5">{{ $employee->position->name ?? '-'}}</td>
                        <td class="text-center align-middle text-nowrap px-5">
                            @if($employee->is_active == 1)
                                <span class="badge badge-light-success">Activated</span>
                            @else
                                <span class="badge badge-light-danger">Deactivated</span>
                            @endif
                        </td>
                        <td class="text-center align-middle text-nowrap px-5">
{{--                            <form action="{{ url('/update-privilege/'.$employee->id) }}" method="POST">--}}
{{--                                @csrf--}}
                                <div class="d-flex justify-content-center align-items-center">
                                    <select name="privilege" class="form-select form-select-sm w-50">
                                        <option value="admin" selected>Admin</option>
                                        <option value="manager" >Manager</option>
                                        <option value="staff" >Staff</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-success ms-2">Save</button>
                                </div>
{{--                            </form>--}}
                        </td>
                        <td class="text-center align-middle text-nowrap px-5">
                            <span class="badge badge-primary rounded-pill">12</span>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#userTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    fixedHeader: true,
                    scrollX: true,   // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 2,
                    },
                });
            });
        </script>
    @endpush
</x-default-layout>
