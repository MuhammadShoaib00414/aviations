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
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end pe-4">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                 <i class="fa-refresh  fa-solid"></i>   </button>
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px">
                        Generate<svg version="1.0" xmlns="http://www.w3.org/2000/svg" class="w-22px h-22px" viewBox="0 0 512.000000 512.000000" fill="white" stroke="white" preserveAspectRatio="xMidYMid meet">

                                        <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)" fill="#ffff">
                                        <path d="M3140 4953 c-58 -22 -109 -95 -110 -155 0 -15 18 -62 40 -104 39 -73
                                        40 -76 18 -72 -235 51 -365 68 -528 68 -798 0 -1536 -454 -1898 -1168 -309
                                        -607 -308 -1318 1 -1926 33 -66 76 -136 94 -157 74 -82 201 -66 255 31 30 55
                                        20 119 -35 215 -223 393 -284 880 -168 1332 166 645 702 1163 1351 1307 207
                                        45 395 57 588 35 105 -11 282 -46 295 -58 4 -4 -34 -27 -84 -51 -116 -55 -144
                                        -89 -144 -171 0 -65 18 -98 76 -137 61 -42 100 -31 399 112 146 70 277 139
                                        293 154 34 32 52 88 43 135 -7 37 -283 526 -319 566 -39 42 -117 63 -167 44z"></path>
                                        <path d="M4197 3726 c-109 -39 -136 -138 -71 -256 132 -244 206 -472 233 -722
                                        49 -451 -83 -919 -362 -1288 -60 -78 -210 -233 -292 -300 -425 -348 -986 -484
                                        -1525 -369 -52 12 -98 24 -103 28 -4 4 33 26 83 50 116 55 145 89 145 172 0
                                        96 -58 154 -153 154 -52 -1 -80 -12 -322 -129 -146 -70 -277 -139 -293 -154
                                        -34 -32 -52 -88 -43 -135 7 -37 283 -526 319 -566 48 -52 122 -64 188 -31 46
                                        24 75 66 85 123 5 35 1 51 -34 119 -23 43 -37 78 -32 78 4 0 46 -9 92 -20 112
                                        -27 320 -50 444 -50 1017 0 1894 720 2093 1719 76 377 41 792 -95 1158 -43
                                        115 -145 321 -181 364 -47 55 -115 77 -176 55z"></path>
                                        <path d="M2485 3576 c-58 -26 -82 -66 -144 -235 -68 -186 -101 -246 -184 -337
                                        -90 -99 -179 -152 -373 -223 -176 -65 -215 -89 -240 -148 -18 -41 -18 -105 0
                                        -146 25 -60 64 -84 235 -146 202 -74 254 -104 356 -206 102 -102 132 -154 206
                                        -356 38 -104 69 -173 86 -191 74 -77 194 -78 265 -1 18 18 49 86 87 192 74
                                        202 104 254 206 356 102 102 154 132 356 206 171 62 210 86 235 146 18 41 18
                                        105 0 146 -25 60 -64 84 -235 146 -202 74 -254 104 -356 206 -102 102 -132
                                        154 -206 356 -62 171 -86 210 -146 235 -41 18 -109 17 -148 0z m105 -602 c75
                                        -142 273 -336 403 -395 34 -15 34 -23 0 -38 -130 -59 -328 -253 -403 -395 -14
                                        -25 -27 -46 -30 -46 -3 0 -16 21 -30 46 -75 142 -273 336 -403 395 -34 15 -34
                                        23 0 38 130 59 328 253 403 395 14 25 27 46 30 46 3 0 16 -21 30 -46z"></path>
                                        </g>
                                        </svg>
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
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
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
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
