<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Leave Management
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Leave Management</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                role="tab" aria-selected="true" href="#Entitlements" data-bs-toggle="tab">
                Entitlements
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                role="tab" aria-selected="false" href="#leaveRequests" data-bs-toggle="tab" tabindex="-1">
                Leave Requests
            </a>
        </li>
    </ul>

    <div class="tab-content tableStandard">
        <div class="tab-pane fade show active " id="Entitlements" role="tabpanel" aria-labelledby="flightsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="true" href="#all" data-bs-toggle="tab">
                        All
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#DUS" data-bs-toggle="tab" tabindex="-1">
                        DUS
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#" data-bs-toggle="tab" tabindex="-1">
                        FRA
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#" data-bs-toggle="tab" tabindex="-1">
                        HAM
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#" data-bs-toggle="tab" tabindex="-1">
                        MUC
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#" data-bs-toggle="tab" tabindex="-1">
                        HDQ
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active " id="all" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row mt-3">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-duotone ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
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
                                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                            clipboard</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                            Excel</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                            CSV</a>
                                    </div>
                                    <div class="menu-item px-3">
                                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                            PDF</a>
                                    </div>
                                </div>
                                <div id="kt_datatable_export_buttons" class="d-none"></div>
                                <div data-kt-docs-table-toolbar="base">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-filter fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Filters
                                    </button>
                                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                        data-kt-menu="true" id="kt-toolbar-filter">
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
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">No</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Picture</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">First Name</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Last Name</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Station</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Department</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Position</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Work Type</th>
                                    <th class="align-middle px-5" nowrap="nowrap" colspan="5">2023</th>
                                    <th class="align-middle px-5" nowrap="nowrap" colspan="5">2024</th>
                                    <th class="align-middle px-5" nowrap="nowrap" colspan="5">2025</th>
                                    <th class="align-middle px-5" nowrap="nowrap" rowspan="2">Actions</th>
                                </tr>
                                <tr>
                                    <th class="px-5" nowrap="nowrap">Entitlement (days)</th>
                                    <th class="px-5" nowrap="nowrap">Leave Type</th>
                                    <th class="px-5" nowrap="nowrap">Used (days)</th>
                                    <th class="px-5" nowrap="nowrap">Pending (days)</th>
                                    <th class="px-5" nowrap="nowrap">Balance (days)</th>
                                    <th class="px-5" nowrap="nowrap">Entitlement (days)</th>
                                    <th class="px-5" nowrap="nowrap">Leave Type</th>
                                    <th class="px-5" nowrap="nowrap">Used (days)</th>
                                    <th class="px-5" nowrap="nowrap">Pending (days)</th>
                                    <th class="px-5" nowrap="nowrap">Balance (days)</th>
                                    <th class="px-5" nowrap="nowrap">Entitlement (days)</th>
                                    <th class="px-5" nowrap="nowrap">Leave Type</th>
                                    <th class="px-5" nowrap="nowrap">Used (days)</th>
                                    <th class="px-5" nowrap="nowrap">Pending (days)</th>
                                    <th class="px-5" nowrap="nowrap">Balance (days)</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>John</td>
                                    <td>Fubar</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Full Time (F)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Adeena</td>
                                    <td>sraswati</td>
                                    <td>MUC</td>
                                    <td nowrap="nowrap">Operations</td>
                                    <td nowrap="nowrap">Turnaround Coordinator</td>
                                    <td nowrap="nowrap">Full Time (F)</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Amuna</td>
                                    <td>Sunata</td>
                                    <td>HAM</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Load Control Agent</td>
                                    <td nowrap="nowrap">Mini Jobber (M)</td>
                                    <td>0</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>25</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>25</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>25</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Alisibat</td>
                                    <td>Anam</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Student (S)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Ali</td>
                                    <td>Raza</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Operations</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Part Time (P)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>

                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>John</td>
                                    <td>Fubar</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Full Time (F)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Adeena</td>
                                    <td>sraswati</td>
                                    <td>MUC</td>
                                    <td nowrap="nowrap">Operations</td>
                                    <td nowrap="nowrap">Turnaround Coordinator</td>
                                    <td nowrap="nowrap">Full Time (F)</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Amuna</td>
                                    <td>Sunata</td>
                                    <td>HAM</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Load Control Agent</td>
                                    <td nowrap="nowrap">Mini Jobber (M)</td>
                                    <td>0</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>25</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td> </td>
                                    <td> </td>
                                    <td>25</td>
                                    <td>Working</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>25</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Alisibat</td>
                                    <td>Anam</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Passenger Services</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Student (S)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>
                                        <img class="h-20px w-20px" src="assets/media/avatars/blank.png"
                                            alt="Logo">
                                    </td>
                                    <td>Ali</td>
                                    <td>Raza</td>
                                    <td>FRA</td>
                                    <td nowrap="nowrap">Operations</td>
                                    <td nowrap="nowrap">Customer Service Agent</td>
                                    <td nowrap="nowrap">Part Time (P)</td>
                                    <td>15</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>30</td>
                                    <td>Working</td>
                                    <td>15</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>
                                        <div class="btn-group btn-group-sx p-0" role="group"
                                            aria-label="Basic example">
                                            <button type="button" class="editBtn rounded">Edit</button>
                                        </div>
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="DUS" role="tabpanel" aria-labelledby="flightsTab-tab">
                    DUS
                </div>
            </div>
        </div>
        <div class="tab-pane fade " id="leaveRequests" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
                <div class="row ps-2 mt-3">
                    <div class="col-lg-2 col-sm-6 d-flex ">
                        <div class="w-60px mt-2">
                            From
                        </div>
                        <div class="input-group mt-2">
                            <input required="" type="date" name="" autocomplete="off"
                                class="input rounded h-25px">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex">
                        <div class="w-60px mt-2">
                            To
                        </div>
                        <div class="input-group mt-2">
                            <input required="" type="date" name="" autocomplete="off"
                                class="input rounded h-25px">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6">
                        <button type="button" class=" submitButton h-25px">Submit</button>
                    </div>
                </div>
            </div>
            <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#pendingLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Pending
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#OverrideLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Review Override
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#In-LineLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        In-Line
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#ApprovedLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Approved
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#DeclinedLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Declined
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#CancelledLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Cancelled
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#VoidLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Void
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#AllLeaves" data-bs-toggle="tab" tabindex="-1">
                        All
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active " id="pendingLeaves" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#pendingLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">27-Mar-24 30-Mar-2024</td>
                                    <td>3</td>
                                    <td nowrap="nowrap">Marvin Kliendiem</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>06 Feb 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#pendingLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">11-Mar-24 15-Mar-2024</td>
                                    <td>5</td>
                                    <td nowrap="nowrap">Javier Ruiz Blay</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Medical Intervention</td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#pendingLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">06-Apr-24 10-Apr-2024</td>
                                    <td>4</td>
                                    <td nowrap="nowrap">Ava Coslov</td>
                                    <td>FRA</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>12 Mar 24 19:45</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Marvin Kliendiem | Annual Leave | Period: 27-Mar-24 - 30-Mar-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Dominica Doruch</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="label-warning-ActStaff text-light rounded w-75px">
                                                            Pending</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review Override
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="OverrideLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#overrideLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#overrideLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="overrideLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With
                                                    </th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Dominica Doruch</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="label-warning-ActStaff text-light rounded w-75px">
                                                            Pending</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review
                                                            Override</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="In-LineLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade " id="ApprovedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">Approved</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#approvedLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">Approved</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#approvedLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#approvedLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">27-Mar-24 30-Mar-2024</td>
                                    <td>3</td>
                                    <td nowrap="nowrap">Marvin Kliendiem</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>06 Feb 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#approvedLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">11-Mar-24 15-Mar-2024</td>
                                    <td>5</td>
                                    <td nowrap="nowrap">Javier Ruiz Blay</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Medical Intervention</td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#approvedLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">06-Apr-24 10-Apr-2024</td>
                                    <td>4</td>
                                    <td nowrap="nowrap">Ava Coslov</td>
                                    <td>FRA</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>12 Mar 24 19:45</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="approvedLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Veronica Kusova | Annual Leave | Period: 07-Jul-24 - 15-Jul-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With
                                                    </th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Norbert Ricokzi</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="label-warning-PlnStaff text-light rounded w-75px">
                                                            Approved</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review
                                                            Override</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="DeclinedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-danger text-light rounded w-75px">Declined</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#declinedLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap">Wedding</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-danger text-light rounded w-75px">Declined</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#declinedLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="declinedLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With
                                                    </th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Dominica Doruch</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-danger text-light rounded w-75px">
                                                            Declined</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review
                                                            Override</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="CancelledLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#cancelledLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap">Summer Holiday Vacation</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#cancelledLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Wedding</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="cancelledLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With
                                                    </th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Dominica Doruch</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">
                                                            Cancelled</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review
                                                            Override</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="VoidLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#voidLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Employee, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#voidLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Employee, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#voidLeavesDetails">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Employee, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#voidLeavesDetails">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Employee, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal fade" id="voidLeavesDetails" tabindex="-1" role="dialog"
                        aria-labelledby="toddlersLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white py-1 px-2">
                                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                        Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                                    </h5>
                                    <button type="button" class="close w-30px rounded-circle deleteBtn"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <div class="data-table table-responsive">
                                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                            <thead class="text-center">
                                                <tr>
                                                    <th class="align-middle px-5">No</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Pending With
                                                    </th>
                                                    <th class="align-middle px-5">Station</th>
                                                    <th class="align-middle px-5">Position</th>
                                                    <th class="align-middle px-5">Message</th>
                                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                                    <th class="align-middle px-5">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <tr>
                                                    <td>1</td>
                                                    <td>Dominica Doruch</td>
                                                    <td>HDQ</td>
                                                    <td nowrap="nowrap">Quality Compliance</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">
                                                            Cancelled</div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>1</td>
                                                    <td>Aquil Saleh</td>
                                                    <td>HAM</td>
                                                    <td nowrap="nowrap">Station Manager</td>
                                                    <td></td>
                                                    <td>06 Feb 24 07:32</td>
                                                    <td>
                                                        <div class="bg-info text-light rounded w-100px">Review
                                                            Override</div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade " id="AllLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5">Status</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                                    <th class="align-middle px-5">Requests</th>
                                    <th class="align-middle px-5">Period</th>
                                    <th class="align-middle px-5">Days</th>
                                    <th class="align-middle px-5">Employee</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Document</th>
                                    <th class="align-middle px-5">Reasons</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                                    <th class="align-middle px-5">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">27-Mar-24 30-Mar-2024</td>
                                    <td>3</td>
                                    <td nowrap="nowrap">Marvin Kliendiem</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>06 Feb 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap">Summer Holiday Vacation</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Wedding</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">11-Mar-24 15-Mar-2024</td>
                                    <td>5</td>
                                    <td nowrap="nowrap">Javier Ruiz Blay</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Medical Intervention</td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-ActStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">06-Apr-24 10-Apr-2024</td>
                                    <td>4</td>
                                    <td nowrap="nowrap">Ava Coslov</td>
                                    <td>FRA</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>12 Mar 24 19:45</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">Approved</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff  text-light rounded w-75px">Approved</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-danger text-light rounded w-75px">Declined</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Unpaid Leave</a></td>
                                    <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                                    <td>10</td>
                                    <td nowrap="nowrap">Joerg Ruediger</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap">Wedding</td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 29 Jan 24 07:32</td>
                                    <td>29 Jan 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td></td>
                                    <td>
                                        <div class="bg-danger text-light rounded w-75px">Declined</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                                    <td>8</td>
                                    <td nowrap="nowrap">Veronica Kusova</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td nowrap="nowrap">Declined By Norbert Rakoczi, 09 Feb 24 11:24</td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">27-Mar-24 30-Mar-2024</td>
                                    <td>3</td>
                                    <td nowrap="nowrap">Marvin Kliendiem</td>
                                    <td>HAM</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>06 Feb 24 07:32</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">11-Mar-24 15-Mar-2024</td>
                                    <td>5</td>
                                    <td nowrap="nowrap">Javier Ruiz Blay</td>
                                    <td>MUC</td>
                                    <td></td>
                                    <td nowrap="nowrap">Medical Intervention</td>
                                    <td></td>
                                    <td>09 Feb 24 11:24</td>
                                    <td></td>

                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td></td>
                                    <td>
                                        <div class="label-warning-PlnStaff text-light rounded w-75px">Pending</div>
                                    </td>
                                    <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                            data-bs-target="#">Annual Leave</a></td>
                                    <td nowrap="nowrap">06-Apr-24 10-Apr-2024</td>
                                    <td>4</td>
                                    <td nowrap="nowrap">Ava Coslov</td>
                                    <td>FRA</td>
                                    <td></td>
                                    <td nowrap="nowrap"></td>
                                    <td></td>
                                    <td>12 Mar 24 19:45</td>
                                    <td></td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-default-layout>
