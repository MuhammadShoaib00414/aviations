<x-default-layout>
    @section('title')
        Department
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Department</a></li>
            </ul>
        </div>
    </div>

    <div class="navigation mt-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">

            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    data-href="{{ url('departments') }}">
                    Department
                </button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    data-href="{{ url('department-organisation') }}">
                    Organization
                </button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    data-href="{{ url('department-positions') }}">
                    Positions
                </button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#leaveHierarchy" aria-selected="false" role="tab" tabindex="-1">
                    Leave Hierarchy</button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="Department" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewDepartment">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Department
                </button>
            </div>
            <div class="row mt-2">

                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-15"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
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
                            <th class="text-center align-middle text-nowrap px-5">Staff No</th>
                            <th class="text-center align-middle text-nowrap px-5">Sub Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Library</th>
                            <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-nowrap text-start">{{ $department->name }}</td>
                                <td>{{ $department->employees->count() }}</td>
                                <td>

                                    @if ($department->sub_department)
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                        class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                @else
                                    <i  style="color: #ff0000;">
                                        <span class="">x</span>
                                    </i>
                                @endif
                                </td>
                                <td>
                                    @if ($department->library)
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                        class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16">
                                        <path
                                            d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z">
                                        </path>
                                    </svg>
                                @else
                                    <i  style="color: #ff0000;">
                                        <span class="">x</span>
                                    </i>
                                @endif

                                </td>
                                <td class="text-start">{{ $department->updated_at->format('Y-m-d H:i') }}</td>
                                <td class="text-start">
                                    <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                        <a href="{{ url('Department-organisation') }}">
                                            <button type="button" class="blueBtn rounded-start">Organisation</button>
                                        </a>
                                        <button type="button" class="editBtn" data-bs-toggle="modal"
                                            data-bs-target="#editDepartment{{ $department->id }}">Edit</button>
                                        @if ($department->sub_department)
                                            <button type="button" class="bg-primary-active text-white border-0"
                                                data-bs-toggle="modal" data-bs-target="#subDepartment"
                                                data-department-id="{{ $department->id }}">Sub-Department</button>
                                        @endif

                                        <a href="{{ url('department-positions') }}">
                                            <button type="button" class="greenBtn">Positions</button>
                                        </a>
                                        <button type="button" class="deleteBtn rounded-end" data-bs-toggle="modal"
                                            data-bs-target="#confirmDelete{{ $department->id }}">Delete</button>

                                    </div>
                                </td>
                                <form action="{{ route('admin.departments.update', $department->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal fade" id="editDepartment{{ $department->id }}" tabindex="-1"
                                        role="dialog" aria-labelledby="editDepartmentLabel{{ $department->id }}"
                                        aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content bg-light">
                                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                                    <h5 class="modal-title fs-6 text-white fw-light">
                                                        <img class="py-2 px-1"
                                                            src="{{ asset('assets/media/modal-icon.png') }}"
                                                            height="35px">
                                                        Edit Department
                                                    </h5>
                                                    <button type="button"
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class="w-175px">Name</label>
                                                            <div class="input-group w-75">

                                                                <input type="text" class="input rounded"
                                                                    id="name" name="name"
                                                                    value="{{ $department->name }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class="w-150px">Library</label>
                                                            <div class="input-group w-25px ps-2">
                                                                <input class="input rounded h-20px w-20px"
                                                                    type="checkbox" id="library" name="library"
                                                                    {{ $department->library ? 'checked' : '' }}
                                                                    value="1">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">

                                                            <label class="w-150px" for="sub_department">Sub
                                                                Department</label>
                                                            <div class="input-group w-25px ps-2">

                                                                <input class="input rounded h-20px w-20px"
                                                                    type="checkbox" id="toggleInputButton"
                                                                    name="sub_department"
                                                                    {{ $department->sub_department ? 'checked' : '' }}
                                                                    value="1">
                                                            </div>
                                                        </div>
                                                        <div id="toggleInput">
                                                            <div class="row">
                                                                <div class="col-sm-12 d-flex mt-4">
                                                                    <label class="w-175px"
                                                                        for="sub_department_name">Sub Department
                                                                        Name</label>
                                                                    <div class="input-group w-75">
                                                                        <input type="text" class="input rounded"
                                                                            id="sub_department_name"
                                                                            name="sub_department_name"
                                                                            value="{{ $department->subDepartments->first()->name ?? '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer pt-0">
                                                    <button type="submit" class="submitButton">Update</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- Delete confirmation modal -->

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
                                                <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                    data-bs-dismiss="modal" aria-label="Close">
                                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                            <div class="modal-body py-2 p-10"
                                                style="font-size: 18px;font-weight: 500;margin-bottom: 40px;margin-top: 16px;">

                                                Are you sure you want to delete department "{{ $department->name }}"?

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
                                </div>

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
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class="w-175px">Name</label>
                                                            <div class="input-group w-75">
                                                                <input required="" type="text" name="name"
                                                                    autocomplete="off" class="input rounded "
                                                                    value="" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class="w-175px">Position</label>
                                                            <div class="input-group w-75">
                                                                <input required="" type="text" name="position"
                                                                    autocomplete="off" class="input rounded "
                                                                    value="">
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="modal-footer pt-0">
                                                    <button class="submitButton submitButton-red"
                                                        data-bs-toggle="modal" data-bs-target="#subDepartment"
                                                        data-department-id="{{ $department->id }}">Back</button>
                                                    <button class="submitButton">Add</button>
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
                                                <button type="button" class="close w-30px rounded-circle deleteBtn"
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
                                                                <input required="" type="text" name="name"
                                                                    autocomplete="off" class="input rounded "
                                                                    value="">
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 d-flex mt-4">
                                                            <label class="w-225px">Position</label>
                                                            <div class="input-group w-75">
                                                                <input required="" type="text" name="position"
                                                                    autocomplete="off" class="input rounded w-225px"
                                                                    value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer pt-0">
                                                        <button type="button" class="submitButton submitButton-red"
                                                            data-bs-dismiss="modal">Back</button>
                                                        <button type="submit" class="submitButton">Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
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
        <div class="tab-pane fade tableStandard" id="Position" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewPosition">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Position
                </button>
            </div>
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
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
        <div class="tab-pane fade tableStandard" id="leaveHierarchy" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">

                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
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
                            <th class="text-center align-middle text-nowrap px-5"> Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Leave Approved by</th>
                            <th class="text-center align-middle text-nowrap px-5">Final Approver</th>
                            <th class="text-center align-middle text-nowrap px-5">Leave Override</th>
                            <th class="text-center align-middle text-nowrap px-5">Last Update</th>
                            <th class="text-center align-middle text-nowrap px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="text-start">Finance Assistant</td>
                            <td class="text-start">Finance</td>
                            <td>CEO</td>
                            <td>CEO</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
                            <td>
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>1</td>
                            <td class="text-start">CEO</td>
                            <td class="text-start">Management</td>
                            <td>EMPTY</td>
                            <td>Chain</td>
                            <td>EMPTY</td>
                            <td>2024-04-29 15:21</td>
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
    </div>

    <div class="modal fade" id="subDepartment" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Sub department
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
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







    {{-- <div class="modal fade" id="addsubdepartposition" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Postion
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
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
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton submitButton-red"  data-bs-toggle="modal" data-bs-target="#subDepartment">Back</button>
                    <button class="submitButton">Add</button>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal fade" id="addNewPosition" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Postion
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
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
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px">
                            Add New Department
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn"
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
                                        autocomplete="off" class="input rounded h-20px w-20px" value="1">
                                </div>
                            </div>
                            <div id="toggleInput">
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
                        <button type="submit" class="submitButton">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
    @push('scripts')
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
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

            $(document).ready(function() {
                // $("#toggleInput").hide();

                // $("#toggleInputButton").click(function() {
                //     $("#toggleInput").slideToggle(500);
                // });
                $('#search-input').on('keyup', function() {
                    var value = $(this).val().toLowerCase();
                    $('#example tbody tr').filter(function() {
                        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                    });
                });

            });
            document.addEventListener('DOMContentLoaded', function() {
                const subDepartmentCheckbox = document.getElementById('sub_department');
                const subDepartmentNameGroup = document.getElementById('sub_department_name_group');
                subDepartmentCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        subDepartmentNameGroup.style.display = 'block';
                    } else {
                        subDepartmentNameGroup.style.display = 'none';
                    }
                });
            });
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
        </script>
    @endpush
</x-default-layout>
