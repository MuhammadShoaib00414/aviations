<x-default-layout>
    @section('title')
        Telephone Directory
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-200px">Telephone Directory</a></li>
            </ul>
        </div>
    </div>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                    data-bs-toggle="tab" href="#AirlineTab" aria-selected="true" role="tab" tabindex="-1">
                    Airline</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" id="service_sla" href="#AirportTab" aria-selected="false" role="tab"
                    tabindex="-1">
                    Airport</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#VendorsTAb" aria-selected="false" role="tab" tabindex="-1">
                    Vendors/Suppliers</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#StaffTAb" aria-selected="false" role="tab" tabindex="-1">
                    Staff</button>
            </li>
            <li class="nav-item-inner px-0" role="presentation">
                <button
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                    data-bs-toggle="tab" href="#AllTAb" aria-selected="false" role="tab" tabindex="-1">
                    All</button>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="AirlineTab" role="tabpanel"
            aria-labelledby="flightsTab-tab">
            <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#addairlineNum" fdprocessedid="595jpq">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Airline Number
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
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-2 w-25px">IATA</th>
                            <th class="text-center align-middle text-nowrap px-5">Location</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Phone</th>
                            <th class="text-center align-middle text-nowrap px-5">Email</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Airbaltic
                            </td>
                            <td>
                                BT
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                (+371) 6720 7726
                            </td>
                            <td class="text-start">
                                sustainability@airbaltic.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start">
                                Finnair
                            </td>
                            <td>
                                AY
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +358 9 818 0800
                            </td>
                            <td class="text-start">
                                finnair@123.com </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Iberia
                            </td>
                            <td>
                                Ib
                            </td>
                            <td></td>
                            <td></td>
                            <td>
                                +233 9 818 0800
                            </td>
                            <td class="text-start">
                                Vacaciones.iberia@ba.com</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="AirportTab" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#addairportNum" fdprocessedid="595jpq">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Airport Number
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
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-2 w-25px">IATA</th>
                            <th class="text-center align-middle text-nowrap px-5">Location</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Phone</th>
                            <th class="text-center align-middle text-nowrap px-5">Email</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                1
                            </td>
                            <td class="text-start">
                                Dortmund Airport
                            </td>
                            <td>
                                DTM
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49.231.9213-01
                            </td>
                            <td>

                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                2
                            </td>
                            <td class="text-start text-nowrap">
                                Dusseldorf International Airport </td>
                            <td>
                                DUS
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49 211 421-0
                            </td>
                            <td class="text-start">
                                customerservice@dus.com
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                3
                            </td>
                            <td class="text-start">
                                Frankfurt am Main International Airport </td>
                            <td>
                                FRA
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49 180 6 3724636 </td>
                            <td class="text-start">
                                info@fraport.de.
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                4
                            </td>
                            <td class="text-start">
                                Hamburg Airport </td>
                            <td>
                                HAM
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49 40 50750 </td>
                            <td class="text-start">
                                info@ham.airport.de
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                5
                            </td>
                            <td class="text-start">
                                Munich International Airport </td>
                            <td>
                                MUC
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49 89 97500 </td>
                            <td class="text-start">
                                info@munich-airport.de
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                6
                            </td>
                            <td class="text-start">
                                Stuttgart Airport </td>
                            <td>
                                STR
                            </td>
                            <td></td>
                            <td></td>
                            <td class="text-start">
                                +49 711 948-112 </td>
                            <td class="text-start">
                                info@stuttgart-airport.com
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                    <button type="button" class="editBtn rounded-start" data-bs-toggle="modal"
                                        data-bs-target="#editNewLicense" fdprocessedid="tkznim">Edit</button>
                                    <button type="button" class="deleteBtn rounded-end"
                                        fdprocessedid="s9avdq">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="VendorsTAb" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#addsupplier" fdprocessedid="595jpq">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Supplier Number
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
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Company Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Loaction</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Phone</th>
                            <th class="text-center align-middle text-nowrap px-5">Email</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="StaffTAb" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="add-button  col-lg-3 col-sm-6 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#addstaffNum" fdprocessedid="595jpq">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Staff Number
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
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Loaction</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Phone</th>
                            <th class="text-center align-middle text-nowrap px-5">Email</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
        <div class="tab-pane fade tableStandard" id="AllTAb" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                            <th class="text-center align-middle text-nowrap px-2 w-25px">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Company Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Loaction</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Phone</th>
                            <th class="text-center align-middle text-nowrap px-5">Email</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addairlineNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Airline Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">

                            <label class="w-175px">Airline</label>
                            <div class="input-group">
                                <select required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value=""></select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Loaction</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Phone</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Email</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addairportNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Airport Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">

                            <label class="w-175px">Airport</label>
                            <div class="input-group">
                                <select required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value=""></select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Loaction</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Phone</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Email</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addsupplier" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Supplier/Vendor Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Company Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Loaction</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Phone</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Email</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addstaffNum" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Staff Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Loaction</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Phone</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex  mt-4">
                            <label class="w-175px">Email</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-115px px-1">Save Changes<i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
