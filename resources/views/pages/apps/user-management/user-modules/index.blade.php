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

        .tableStandard td,
        #tabgeneral td,
        .airlineDetailsTable td {
            padding: 3px 15px !important;
        }
    </style>
    @section('title')
        User Module
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">User Module</a></li>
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
                    <select class="input rounded h-25px">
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
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-1 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-1">Picture</th>
                    <th class="text-center align-middle text-nowrap px-1">First Name</th>
                    <th class="text-center align-middle text-nowrap px-1">Last Name</th>
                    <th class="text-center align-middle text-nowrap px-1">Email</th>
                    <th class="text-center align-middle text-nowrap px-1">Base</th>
                    <th class="text-center align-middle text-nowrap px-1">User Role</th>
                    <th class="text-center align-middle text-nowrap px-1">Department</th>
                    <th class="text-center align-middle text-nowrap px-1">Position</th>
                    <th class="text-center align-middle text-nowrap px-1">Status</th>
                    <th class="text-center align-middle text-nowrap px-1">Privilege</th>
                    <th class="text-center align-middle text-nowrap px-1">Modules</th>
                    <th class="text-center align-middle text-nowrap px-1">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter</td>
                    <td class="text-start">Rause</td>
                    <td class="text-start">peterrause@gmail.com</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                <button class="editBtn rounded">
                                    Edit
                                </button>
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John</td>
                    <td class="text-start">Albert</td>
                    <td class="text-start">johnalbert@gmail.com</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora</td>
                    <td class="text-start">Lens</td>
                    <td class="text-start">adoralens@gmail.com</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td class="text-start text-danger">Deactivated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter</td>
                    <td class="text-start">Rause</td>
                    <td class="text-start">peterrause@gmail.com</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                <button class="editBtn rounded">
                                    Edit
                                </button>
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John</td>
                    <td class="text-start">Albert</td>
                    <td class="text-start">johnalbert@gmail.com</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora</td>
                    <td class="text-start">Lens</td>
                    <td class="text-start">adoralens@gmail.com</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td class="text-start text-danger">Deactivated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter</td>
                    <td class="text-start">Rause</td>
                    <td class="text-start">peterrause@gmail.com</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                <button class="editBtn rounded">
                                    Edit
                                </button>
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John</td>
                    <td class="text-start">Albert</td>
                    <td class="text-start">johnalbert@gmail.com</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora</td>
                    <td class="text-start">Lens</td>
                    <td class="text-start">adoralens@gmail.com</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td class="text-start text-danger">Deactivated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter</td>
                    <td class="text-start">Rause</td>
                    <td class="text-start">peterrause@gmail.com</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                <button class="editBtn rounded">
                                    Edit
                                </button>
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John</td>
                    <td class="text-start">Albert</td>
                    <td class="text-start">johnalbert@gmail.com</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td class="text-start text-success">Activated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora</td>
                    <td class="text-start">Lens</td>
                    <td class="text-start">adoralens@gmail.com</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td class="text-start text-danger">Deactivated
                    </td>
                    <td class="text-start">
                        <div class="d-flex justify-content-center align-items-center">
                            <select class="input rounded w-100px h-25px" fdprocessedid="ksaxvv">
                                <option>
                                    Admin
                                </option>
                                <option>
                                    Departmemt Admin
                                </option>
                                <option>
                                    User
                                </option>
                            </select>
                            <button class="submitButton submitButton-green py-2 h-25px w-50px"
                                fdprocessedid="nrh4qa">Save</button>
                        </div>
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                    <td>
                        <select class="input rounded w-100px h-25px">
                            <option>
                                Edit
                            </option>
                            <option>
                                Delete
                            </option>
                            <option>
                                Deactivate
                            </option>
                            <option>
                                Permanent Deletion
                            </option>
                            <option>
                                Send Temp Password
                            </option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="13" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">
                                                    Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-center">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent ps-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>

            </tbody>
        </table>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>
    @endpush
</x-default-layout>
