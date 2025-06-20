<x-default-layout>
    @section('title')
        Department
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="/departments" aria-current="page">Settings</a></li>

                @can('Department View')
                    @if (Request::is('departments*'))
                        <li><a href="{{ url('/departments') }}">Departments</a></li>
                    @endif
                @endcan

                @can('Leave Hierarchy View')
                    @if (Request::is('leave-hierarchy*'))
                        <li><a href="{{ url('leave-hierarchy') }}">Leave Hierarchy</a></li>
                    @endif
                @endcan

                @can('Departments Organization View')
                    @if (Request::is('department-organisation*'))
                        <li><a href="{{ url('department-organisation') }}">Organisation</a></li>
                    @endif
                @endcan

                @can('Positions View')
                    @if (Request::is('department-positions*'))
                        <li><a href="{{ url('department-positions') }}"> Positions</a></li>
                    @endif
                @endcan

                @can('Departments Leave Type View')
                    @if (Request::is('leave-type*'))
                        <li><a href="{{ url('leave-type') }}"> Leave Type</a></li>
                    @endif
                @endcan

                @can('Departments Public Holiday View')
                    @if (Request::is('public-holiday*'))
                        <li><a href="{{ url('public-holiday') }}"> Public holiday</a></li>
                    @endif
                @endcan

                @can('Departments Shifts View')
                    @if (Request::is('Shifts*'))
                        <li><a href="{{ url('Shifts') }}"> Shifts</a></li>
                    @endif
                @endcan

                @can('Leave Setting View')
                @if (Request::is('Leave-Setting*'))
                    <li><a href="{{ url('Leave-Setting') }}"> Leave Setting</a></li>
                @endif    
                @endcan
                
                @if (Request::is('Attendance-Setting*'))
                    <li><a href="{{ url('Attendance-Setting') }}" class="w-225px"> Attendance Setting</a></li>
                @endif
                @if (Request::is('Gender-Setting*'))
                    <li><a href="{{ url('Gender-Setting') }}" class="w-200px"> Gender Setting</a></li>
                @endif

            </ul>
        </div>
    </div>
    <div class="navigation mt-1">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Department View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0
                {{ Request::is('departments') ? 'active' : '' }}"
                        href="{{ url('departments') }}">
                        Department
                    </a>
                </li>
            @endcan
            @can('Departments Organization View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('organisation-hierarchy') }}">
                        Organization
                    </a>
                </li>
            @endcan
            @can('Positions View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('department-positions') }}">
                        Positions
                    </a>
                </li>
            @endcan
            @can('Leave Hierarchy View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('leave-hierarchy') }}">
                        Leave Hierarchy
                    </a>
                </li>
            @endcan
            @can('Leave Type View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('leave-type') }}">
                        Leave Type
                    </a>
                </li>
            @endcan
            @can('Public Holiday View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('public-holiday') }}">
                        Public Holiday
                    </a>
                </li>
            @endcan
            @can('Shifts View')
                <li class="nav-item-inner px-0" role="presentation">
                    <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
                        href="{{ url('Shifts') }}">
                        Shifts
                    </a>
                </li>
            @endcan
            @can('Leave Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0
              {{ Request::is('Leave-Setting') ? 'active' : '' }}"
                    href="{{ url('Leave-Setting') }}">
                    Leave Setting
                </a>
            </li>
            @endcan
            @can('Attendance Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0
              {{ Request::is('Attendance-Setting') ? 'active' : '' }}"
                    href="{{ url('Attendance-Setting') }}">
                    Attendance Setting
                </a>
            </li>
            @endcan
            @can('Gender Setting View')
            <li class="nav-item-inner px-0" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0
              {{ Request::is('Gender-Setting') ? 'active' : '' }}"
                    href="{{ url('Gender-Setting') }}">
                    Gender Setting
                </a>
            </li>
            @endcan
        </ul>
    </div>

    <div class="tab-content">
        @can('Department View')
            <div class="tab-pane fade show active tableStandard" id="Department" role="tabpanel"
                aria-labelledby="flightsTab-tab">

                <div class="row mt-2">
                    <div class="add-button col-sm-6 col-lg-3 mt-1 text-md-start">
                        @can('Department Create')
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                                data-bs-target="#addNewDepartment">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                Add New Department
                            </button>
                        @endcan
                    </div>
                    <div class="col-sm-12 col-lg-9 mt-1 ">
                        <div class="d-flex justify-content-end exportBtns mt-1">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-exit-up fs-2">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                Export
                            </button>
                            <div id="kt_datatable_export_menu"
                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard1">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel1">Export to
                                        Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv1">Export to
                                        CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf1">Export to
                                        PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 align-middle tableStandard" id="example">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Abbr</th>
                                <th class="text-center align-middle text-nowrap px-5">Staff Count</th>
                                <th class="text-center align-middle text-nowrap px-5">Sub Department</th>
                                <th class="text-center align-middle text-nowrap px-5">Library</th>
                                <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @if (isset($departments) && count($departments) > 0)
                                @foreach ($departments as $department)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-nowrap text-start">{{ $department->name }}</td>
                                        <td class="text-nowrap text-start">{{ $department->abbr }}</td>
                                        <td>{{ $department->employees->count() }}</td>
                                        <td>


                                            @if ($department->sub_department == '1')
                                                ✔️
                                            @else
                                                ❌
                                            @endif
                                        </td>
                                        <td>
                                            @if ($department->library)
                                                ✔️
                                            @else
                                                ❌
                                            @endif

                                        </td>
                                        <td class="text-start">{{ $department->updated_at->format('Y-m-d H:i') }}</td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sx" role="group"
                                                aria-label="Basic example">

                                                @can('Department Organization View')
                                                    <a target="_blank"
                                                        href="{{ url('organisation-hierarchy?department_id=' . $department->id) }}">
                                                        <button type="button"
                                                            class="blueBtn h-25px rounded-start">Organisation</button>
                                                    </a>
                                                @endcan
                                                @can('Department Edit')
                                                    <button type="button" class="editBtn depEditBtn h-25px w-65px"
                                                        data-id="{{ $department->id }}">Edit</button>
                                                @endcan
                                                @if ($department->sub_department)
                                                    <button type="button" class="bg-primary-active text-white border-0"
                                                        data-bs-toggle="modal" data-bs-target="#subDepartment"
                                                        data-department-id="{{ $department->id }}">Sub-Department</button>
                                                @endif
                                                @can('Department Position View')
                                                    <a href="{{ url('positions-department/' . $department->id) }}">
                                                        <button type="button"
                                                            class="greenBtn h-25px w-65px">Positions</button>
                                                    </a>
                                                @endcan
                                                @can('Department Delete')
                                                    <form method="POST"
                                                        action="{{ route('admin.departments.destroy', $department->id) }}"
                                                        onsubmit="return confirm('Are you sure you want to delete department {{ $department->name }}?');"
                                                        style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="deleteBtn h-25px rounded-end w-65px">Delete</button>
                                                    </form>
                                                @endcan

                                            </div>
                                        </td>


                                        {{-- <!-- Delete confirmation modal -->

                                        <div class="modal fade" id="confirmDelete{{ $department->id }}" tabindex="-1"
                                            role="dialog" aria-labelledby="confirmDeleteLabel{{ $department->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content bg-light">
                                                    <div class="modal-header darkbluebg text-white px-2 py-0">
                                                        <h5 class="modal-title fs-6 text-white fw-light"
                                                            id="confirmDeleteLabel{{ $department->id }}">
                                                            <img class="py-2 px-1"
                                                                src="{{ asset('assets/media/modal-icon.png') }}"
                                                                height="35px">
                                                            Confirm Delete
                                                        </h5>
                                                        <button type="button"
                                                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                                            data-bs-dismiss="modal" aria-label="Close">
                                                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body py-2 p-10"
                                                        style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">

                                                        Are you sure you want to delete department
                                                        "{{ $department->name }}"?

                                                    </div>

                                                    <div class="modal-footer pt-0">
                                                        <!-- Delete button -->
                                                        <form
                                                            action="{{ route('admin.departments.destroy', $department->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger  btn-sm">Delete</button>
                                                        </form>
                                                        <!-- Cancel button -->
                                                        <button type="button" class="btn btn-secondary  btn-sm"
                                                            data-dismiss="modal" data-bs-dismiss="modal"
                                                            aria-label="Close">Cancel</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}

                                        {{-- sub department add --}}
                                        <form
                                            action="{{ route('admin.departments.sub_departments-store', ['departmentId' => $department->id]) }}"
                                            method="POST">
                                            @csrf
                                            <div class="modal fade" id="addSubdepartment" tabindex="-1" role="dialog"
                                                aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content bg-light">
                                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                                            <h5 class="modal-title fs-6 text-white fw-ligh">
                                                                <img class="py-2 px-1"
                                                                    src="{{ asset('assets/media/modal-icon.png') }}"
                                                                    height="35px">
                                                                Add New Sub Department
                                                            </h5>
                                                            <button type="button"
                                                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                                                data-bs-dismiss="modal" aria-label="Close">
                                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body py-2">
                                                            <div class="row">
                                                                <div class="col-sm-12 d-flex mt-4">
                                                                    <label class="w-175px">Name</label>
                                                                    <div class="input-group w-75">
                                                                        <input required="" type="text"
                                                                            name="name" autocomplete="off"
                                                                            class="input rounded " value=""
                                                                            required>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12 d-flex mt-4">
                                                                    <label class="w-175px">Position</label>
                                                                    <div class="input-group w-75">
                                                                        <input required="" type="text"
                                                                            name="position" autocomplete="off"
                                                                            class="input rounded " value="">
                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                        <div class="modal-footer pt-0">
                                                            <button type="button"
                                                                class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                                                                data-bs-toggle="modal" data-bs-target="#subDepartment"
                                                                data-department-id="{{ $department->id }}"><i
                                                                    class="fa-arrow-left fa-solid"></i> Back</button>
                                                            <button
                                                                class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                                                                <i class="fa-save fa-solid"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                        {{-- edit sub department --}}
                                        <div class="modal fade" id="editSubdepartment" tabindex="-1" role="dialog"
                                            aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content bg-light">
                                                    <div class="modal-header darkbluebg text-white px-2 py-0">
                                                        <h5 class="modal-title fs-6 text-white fw-light">
                                                            <img class="py-2 px-1"
                                                                src="{{ asset('assets/media/modal-icon.png') }}"
                                                                height="35px">
                                                            Edit Sub Department
                                                        </h5>
                                                        <button type="button"
                                                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                                            data-bs-dismiss="modal" aria-label="Close">
                                                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body py-2">
                                                        <form id="editSubdepartmentForm" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="subdepartment_id" value="">
                                                            <div class="row">
                                                                <div class="col-sm-12 d-flex mt-4">
                                                                    <label class="w-175px">Name</label>
                                                                    <div class="input-group w-75">
                                                                        <input required="" type="text"
                                                                            name="name" autocomplete="off"
                                                                            class="input rounded " value="">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12 d-flex mt-4">
                                                                    <label class="w-175px">Position</label>
                                                                    <div class="input-group w-75">
                                                                        <input required="" type="text"
                                                                            name="position" autocomplete="off"
                                                                            class="input rounded" value="">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer pt-0">
                                                                <button type="button"
                                                                    class="submitButton submitButton-red"
                                                                    data-bs-dismiss="modal">Back</button>
                                                                <button type="submit"
                                                                    class="submitButton submitButton-green">Save</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan
        @can('Organization View')
            <div class="tab-pane fade tableStandard" id="Organisation" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="row">
                    <div class="col-lg-2 col-sm-6 mt-4 pe-lg-0 d-flex">
                        <label class="w-125px">Department</label>
                        <select class="input rounded h-25px w-75 " fdprocessedid="wfg5hl">
                            <option value="" disabled="" selected="">Select</option>
                            <option>Finance</option>
                            <option>HR</option>
                            <option>Management</option>
                            <option>Operations</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-sm-6 mt-1  d-flex">
                        <button class="submitButton ">
                            Submit
                        </button>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 col-sm-12 mt-5">
                        <div class="border scroll-y h-lg-auto mh-650px p-3">
                            <h3>
                                Auto Layout Options
                            </h3>
                            <div class="detailBox">
                                <h5 class="mt-4">Page Fit Mode</h5>
                                <div class="form-check">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        None
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Page Width
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Page Height
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Fit to Page
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Print Preview
                                    </span>
                                </div>
                            </div>
                            <div class="detailBox">
                                <h5 class="mt-4">Orientation</h5>
                                <div class="form-check">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        Top
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Bottom
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Left
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Right
                                    </span>
                                </div>
                            </div>
                            <div class="detailBox">
                                <h5 class="mt-4">Items Vertical Alignment</h5>
                                <div class="form-check">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        Top
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        Middle
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Bottom
                                    </span>
                                </div>
                            </div>
                            <div class="detailBox">
                                <h5 class="mt-4">tems Horizontal Alignment</h5>
                                <div class="form-check">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        Auto
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Vertical
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Horizontal
                                    </span>
                                </div>
                            </div>
                            <div class="detailBox">
                                <h5 class="mt-4">Leaves Placement</h5>
                                <div class="form-check">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                                        id="flexRadioDefault1">
                                    <span class="form-check-label text-dark" for="flexRadioDefault1">
                                        Auto
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Normal
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Dot
                                    </span>
                                </div>
                                <div class="form-check mt-3">
                                    <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                                        id="flexRadioDefault2" checked>
                                    <span class="form-check-label text-dark" for="flexRadioDefault2">
                                        Line
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="col-lg-9 col-sm-12 ">
                        <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                            <li class="mt-5">
                                <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                    <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                        FRA, John Albert
                                    </div>
                                    <div class="d-flex ">
                                        <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                        <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                    </div>
                                </div>
                                <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-5">
                                <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                    <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                        FRA, John Albert
                                    </div>
                                    <div class="d-flex ">
                                        <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                        <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                    </div>
                                </div>
                                <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-5">
                                <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                    <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                        FRA, John Albert
                                    </div>
                                    <div class="d-flex ">
                                        <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                        <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                    </div>
                                </div>
                                <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                </ol>
                            </li>
                            <li class="mt-5">
                                <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                                    <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                        FRA, John Albert
                                    </div>
                                    <div class="d-flex ">
                                        <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                                        <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                                    </div>
                                </div>
                                <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                    <li>
                                        <h4
                                            class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                            <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                                FRA, Henry William
                                            </div>
                                            <div class="d-flex ">
                                                <img src="assets/media/avatars/300-15.jpg" height="35px"
                                                    class="rounded">
                                                <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                                            </div>
                                        </h4>
                                    </li>
                                </ol>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        @endcan
        @can('Positions View')
            <div class="tab-pane fade tableStandard" id="Position" role="tabpanel" aria-labelledby="flightsTab-tab">
                @can('Positions Create')
                    <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                            data-bs-target="#addNewPosition">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                            Add Position
                        </button>
                    </div>
                @endcan
                <div class="row mt-2">
                    <div class="col searchCol">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                class="input rounded py-2 w-250px ps-4" placeholder="Search">
                        </div>
                    </div>
                    <div class="col-sm-5 mt-1 ">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                                <i class="ki-duotone ki-exit-up fs-2">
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
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive  ">
                    <table class="table  dataTable no-footer mt-4 tableStandard">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Name</th>
                                <th class="text-center align-middle text-nowrap px-5">Reports To</th>
                                <th class="text-center align-middle text-nowrap px-5">Head</th>
                                <th class="text-center align-middle text-nowrap px-5">Type</th>
                                <th class="text-center align-middle text-nowrap px-5">Show All Leave Requests</th>
                                <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    1
                                </td>
                                <td class="text-start text-nowrap">
                                    Head of Finance
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    2
                                </td>
                                <td class="text-start text-nowrap">
                                    Head of HR
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-28 05:41
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    3
                                </td>
                                <td class="text-start text-nowrap">
                                    Quality and Compliance
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    4
                                </td>
                                <td class="text-start text-nowrap">
                                    Manager Operation
                                </td>
                                <td class="text-start text-nowrap">
                                    Quality and Compliance
                                </td>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    5
                                </td>
                                <td class="text-start text-nowrap">
                                    Station Manager
                                </td>
                                <td class="text-start text-nowrap">
                                    Quality and Compliance
                                </td>
                                <td>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px"
                                        viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    6
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td class="text-start text-nowrap">
                                    EMPTY
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    7
                                </td>
                                <td class="text-start text-nowrap">
                                    Finance Assistant
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    8
                                </td>
                                <td class="text-start text-nowrap">
                                    HR Assistant
                                </td>
                                <td class="text-start text-nowrap">
                                    CEO
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    9
                                </td>
                                <td class="text-start text-nowrap">
                                    Customer Service Agent
                                </td>
                                <td class="text-start text-nowrap">
                                    Station Manager
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    10
                                </td>
                                <td class="text-start text-nowrap">
                                    Customer Service Supervisor
                                </td>
                                <td class="text-start text-nowrap">
                                    Station Manager
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    11
                                </td>
                                <td class="text-start text-nowrap">
                                    Lead Agent
                                </td>
                                <td class="text-start text-nowrap">
                                    Station Manager
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    12
                                </td>
                                <td class="text-start text-nowrap">
                                    Load Control Agent
                                </td>
                                <td class="text-start text-nowrap">
                                    Station Manager
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    13
                                </td>
                                <td class="text-start">
                                    Lost & Found
                                </td>
                                <td class="text-start">
                                    Station Manager
                                </td>
                                <td>
                                </td>
                                <td>
                                    STAFF
                                </td>
                                <td>

                                </td>
                                <td>
                                    2024-04-29 14:11
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                            data-bs-target="#">Edit</button>
                                        <button type="button" class="deleteBtn rounded-end">Delete</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        @endcan

    </div>



    <div class="modal fade" id="editDepartment" tabindex="-1" role="dialog" aria-labelledby="editDepartmentLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form id="editdepartmentrForm">
                    @csrf

                    <input type="hidden" id="dep_id">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Edit Department
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">

                                    <input type="text" class="input rounded" id="name" name="name">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">abbr</label>
                                <div class="input-group w-75">

                                    <input type="text" class="input rounded" id="abbr" name="abbr">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Library</label>
                                <div class="input-group w-25px ps-2">
                                    <input class="input rounded h-20px w-20px" type="checkbox" id="library"
                                        name="library">
                                </div>
                            </div>



                            <div class="col-sm-12 d-flex mt-4">

                                <label class="w-150px" for="sub_department">Sub
                                    Department</label>
                                <div class="input-group w-25px ps-2">

                                    <input class="input rounded h-20px w-20px subDep_checkbox" type="checkbox"
                                        id="toggleInputButton" name="sub_department">
                                </div>
                            </div>
                            <div id="toggleInput" class="subDep_field" style="display: none;">
                                <div class="row">
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-175px" for="sub_department_name">Sub Department
                                            Name</label>
                                        <div class="input-group w-75">
                                            <input type="text" class="input rounded" id="sub_department_name"
                                                name="sub_department_name">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button"
                            class="submitButton updateDepBtn h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save
                            Changes<i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="subDepartment" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Sub department
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <button class="submitButton submitButton-green w-175px" data-bs-target="#addSubdepartment"
                        data-bs-toggle="modal">Add New Sub department</button>
                    <div class="data-table table-responsive">
                        <table class="table dataTable no-footer mt-4 align-middle tableStandard">
                            <thead>
                                <tr>
                                    <th class="text-center align-middle text-nowrap px-5">No</th>
                                    <th class="text-center align-middle text-nowrap px-5">Name</th>
                                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                                    <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be dynamically populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    {{-- <button class="submitButton">Save</button> --}}
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewPosition" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Postion
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group w-75">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded " value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group w-75">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                    <option value="">Admin</option>
                                    <option value="">Management</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Type</label>
                            <div class="input-group w-75">
                                <select class=" input rounded">
                                    <option value="">Select </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-3">
                            <label class="w-175px">Head of Department</label>
                            <div class="input-group w-75 form-check">
                                <input class="form-check-input border-dark border-opacity-50 h-20px w-20px"
                                    type="checkbox" value="" id="defaultCheck1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton">Add</button>
                </div>
            </div>
        </div>
    </div>
    <form action="{{ route('admin.departments.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="addNewDepartment" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-light">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add New Department
                        </h5>
                        <button type="button"
                            class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Name</label>
                                <div class="input-group w-75">
                                    <input required type="text" name="name" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">abbr</label>
                                <div class="input-group w-75">
                                    <input required type="text" name="abbr" autocomplete="off"
                                        class="input rounded" value="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Library</label>
                                <div class="input-group w-25px ps-2">
                                    <input type="checkbox" name="library" autocomplete="off"
                                        class="input rounded h-20px w-20px" value="1">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-150px">Sub department</label>
                                <div class="input-group w-25px ps-2">
                                    <input type="checkbox" id="toggleInputButton" name="sub_department"
                                        autocomplete="off" class="input rounded h-20px w-20px subDep_checkbox"
                                        value="1">
                                </div>
                            </div>
                            <div id="toggleInput" class="subDep_field" style="display: none;">
                                <div class="row">
                                    <div class="col-sm-12 d-flex mt-4">
                                        <label class="w-175px">Name</label>
                                        <div class="input-group w-75">
                                            <input type="text" name="sub_department_name" autocomplete="off"
                                                class="input rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </form>



    @push('scripts')
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                var example = $('#example').DataTable({
                    serverSide: false,
                    processing: true,
                    searching: true,
                    enableExport: true,
                    paging: true,
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    initComplete: function() {
                        const $tableWrapper = $('#example').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "Departments",
                            filename: 'Departments_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "Departments"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "Departments",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    dom: 'lfrtip'

                });
                // Export to CSV
                $('.exportCsv1').on('click', function() {
                    example.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel1').on('click', function() {
                    example.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf1').on('click', function() {
                    example.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard1').on('click', function() {
                    example.button('.buttons-copy').trigger();
                });

                const buttons = document.querySelectorAll('.nav-link');

                buttons.forEach(button => {
                    button.addEventListener('click', function() {
                        const href = this.getAttribute('data-href');
                        if (href) {
                            window.location.href = href;
                        }
                    });
                });
            });



            // document.addEventListener('DOMContentLoaded', function() {
            //     const subDepartmentCheckbox = document.getElementById('toggleInputButton');
            //     const subDepartmentNameGroup = document.getElementById('toggleInput');
            //     subDepartmentCheckbox.addEventListener('change', function() {
            //         if (this.checked) {
            //             subDepartmentNameGroup.style.display = 'block';
            //         } else {
            //             subDepartmentNameGroup.style.display = 'none';
            //         }
            //     });
            // });




            document.addEventListener('DOMContentLoaded', function() {
                $('#subDepartment').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var departmentId = button.data('department-id');

                    var modal = $(this);
                    var tbody = modal.find('tbody');
                    tbody.empty();
                    $.ajax({
                        url: '/department/' + departmentId + '/sub-departments',
                        method: 'GET',
                        success: function(data) {
                            console.log(data);
                            if (data.length > 0) {
                                data.forEach(function(subDepartment, index) {
                                    var dateString = new Date(subDepartment.updated_at);
                                    var date = new Date(dateString);
                                    var year = date.getFullYear();
                                    var month = ('0' + (date.getMonth() + 1)).slice(-2);
                                    var day = ('0' + date.getDate()).slice(-2);
                                    var hours = ('0' + date.getHours()).slice(-2);
                                    var minutes = ('0' + date.getMinutes()).slice(-2);
                                    var formattedDate =
                                        `${year}-${month}-${day} ${hours}:${minutes}`;
                                    var row = `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${subDepartment.name}</td>
                                        <td>${subDepartment.position }</td>
                                        <td class="text-start">${formattedDate}</td>
                                       <td>
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                      <button type="button" class="editBtn rounded-start"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editSubdepartment"
                                            data-subdepartment-id="${subDepartment.id}"
                                            data-subdepartment-name="${subDepartment.name}"
                                            data-subdepartment-position="${subDepartment.position}">
                                            Edit
                                        </button>

                                        <button type="button" class="deleteBtn deleteBtnsub rounded-end"
                                            data-subdepartment-id="${subDepartment.id}"
                                            data-name="${subDepartment.name}">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                                    </tr>
                                `;
                                    tbody.append(row);
                                });
                            } else {
                                tbody.append(
                                    '<tr><td colspan="3">No sub-departments found.</td></tr>');
                            }
                        }
                    });
                });
                $('#editSubdepartment').on('show.bs.modal', function(event) {
                    var button = $(event.relatedTarget);
                    var subDepartmentId = button.data('subdepartment-id');
                    var subDepartmentName = button.data('subdepartment-name');
                    var subDepartmentPosition = button.data('subdepartment-position');

                    var modal = $(this);
                    modal.find('input[name="subdepartment_id"]').val(subDepartmentId);
                    modal.find('input[name="name"]').val(subDepartmentName);
                    modal.find('input[name="position"]').val(subDepartmentPosition);

                    var form = modal.find('form');
                    form.attr('action', '/sub-departments/' + subDepartmentId);
                });
            });

            $(document).on('click', '.depEditBtn', function() {

                var id = $(this).data('id');
                $.ajax({
                    url: '/departments/' + id + '/edit', // Ensure this route exists
                    type: 'GET',
                    success: function(response) {
                        if (response) {
                            $('#dep_id').val(response.id);
                            $('#name').val(response.name);
                            $('#abbr').val(response.abbr);
                            $('#library').prop('checked', response.library);
                            $('#toggleInputButton').prop('checked', response.sub_department);

                            if (response.sub_department) {
                                $('#toggleInput').show();
                                $('#sub_department_name').val(response.sub_department_name);
                            } else {
                                $('#toggleInput').hide();
                                $('#sub_department_name').val('');
                            }

                            $('#editDepartment').modal('show');
                        } else {
                            alert('Department not found!');
                        }
                    },
                    error: function() {
                        alert('Error fetching department data');
                    }
                });
            });

            $(document).on('click', '.updateDepBtn', function() {
                var id = $('#dep_id').val();
                var formData = {
                    _token: $('input[name="_token"]').val(),
                    name: $('#name').val(),
                    abbr: $('#abbr').val(),
                    library: $('#library').prop('checked') ? 1 : 0,
                    sub_department: $('#toggleInputButton').prop('checked') ? 1 : 0,
                    sub_department_name: $('#sub_department_name').val(),
                };

                $.ajax({
                    url: '/update/' + id,
                    type: 'POST',
                    data: formData,
                    success: function(response) {

                        $('#editDepartment').modal('hide');
                        location.reload();

                    },
                    error: function() {
                        alert('Error processing request.');
                    }
                });
            });


            $(document).on('click', '.deleteBtnsub', function(event) {
                var subDepartmentId = $(this).data('subdepartment-id');
                var subDepartmentName = $(this).data('name');

                var confirmDelete = confirm(`Are you sure you want to delete sub-department "${subDepartmentName}"?`);

                if (confirmDelete) {
                    $.ajax({
                        url: '/sub-departments/' + subDepartmentId,
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('button[data-subdepartment-id="' + subDepartmentId + '"]').closest('tr')
                                .remove();
                            setTimeout(function() {
                                location.reload();
                            }, 3000);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error deleting sub-department:', error);
                        }
                    });
                } else {
                    console.log('Delete operation canceled.');
                }
            });


            $('.subDep_checkbox').on('change', function() {

                if ($(this).is(':checked')) {
                    $('.subDep_field').show();
                } else {
                    $('.subDep_field').hide();
                }
            });
        </script>
    @endpush
</x-default-layout>
