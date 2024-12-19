<x-default-layout>
    @section('title')
        Assets
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Assets</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-10">
            <ul class="nav nav-tabs nav-line-tabs" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="false" href="#Staff-Assets" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
                        tabindex="-1">Staff Assets
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#Equipments" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        Equipments
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#AllAssets" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        All
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#AssetType" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        Asset Type
                    </a>
                </li>
            </ul>
        </div>
        <div class="col-lg-2 d-flex justify-content-end">
            <a href="{{ url('Admin-Inventory') }}" target="_blank">
                <button class="submitButton w-150px" fdprocessedid="4h9q9">Asset Inventory Report</button>
            </a>
            {{-- <a href="{{url('Admin-Inventory')}}" target="_blank">
                <button class="submitButton submitButton-orange w-90px" fdprocessedid="4h9q9">Asset Type</button>
            </a> --}}
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="Staff-Assets" role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewAsset" id="addAsset">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Assets
                </button>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset ID</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Type</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Brand</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Model</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Serial Number</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Details</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Warranty Expiry Date
                            </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Purchase Cost/Value
                            </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Condition </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Current Location
                            </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Authorised By </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Order By </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Recieve By </th>
                            <th colspan="4" class="text-center align-middle text-nowrap px-5">Accountability</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Status</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assigned By</th>
                            <th colspan="4" class="text-center align-middle text-nowrap px-5">Assigned to</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Review Date </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Asset Location</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Employee</th>
                            <th class="text-center align-middle text-nowrap px-5">Document</th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Employee</th>
                            <th class="text-center align-middle text-nowrap px-5">Document</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">A12345</td>
                            <td class="">Laptop</td>
                            <td class="">Dell Intel Core i7</td>
                            <td class="">Dell </td>
                            <td class="">Intel Core i7</td>
                            <td>SN1234567890
                            </td>
                            <td class="">16GB RAM, 512GB SSD, Black</td>
                            <td class="">2024-01-15</td>
                            <td class="">2026-01-14</td>
                            <td class="">$1,200</td>
                            <td class="">New</td>
                            <td class="">FRA</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Orge Mathew</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Manager Operational Safety and Quality</td>
                            <td class="">Linea Keblucia</td>
                            <td class=""><button class="blueBtn rounded">Upload</button></td>
                            <td class="">In Use</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Manager Operational Safety and Quality</td>
                            <td class="">Olevia Ostiologorm</td>
                            <td class=""><button class="blueBtn rounded">Upload</button></td>
                            <td class="">2024-11-15</td>
                            <td class="">N/A</td>
                            <td class="">office work</td>
                            <td class="">office</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="darkbluebg  text-white border-0 w-65px" data-bs-toggle="modal"
                                        data-bs-target="#UnassignStaff">Unassign</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">P45678</td>
                            <td class="">Smartphone</td>
                            <td class="">iPhone 15 Pro</td>
                            <td class="">iPhone</td>
                            <td class="">15 Pro</td>
                            <td>IP123456789XYZ
                            </td>
                            <td class="">256GB, Black Titanium</td>
                            <td class="">2024-10-01</td>
                            <td class="">2025-10-01</td>
                            <td class="">$1,300</td>
                            <td class="">New</td>
                            <td class="">FRA</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Orge Mathew</td>
                            <td class="">Operations Control Center (OCC)</td>
                            <td class="">Operation Control Center - Controller</td>
                            <td class="">Ander Romaniaka</td>
                            <td class=""><button class="blueBtn rounded">Upload</button></td>

                            <td class="">In Stock</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="blueBtn w-65px" data-bs-toggle="modal"
                                        data-bs-target="#allocateStaff" id="assignToStaff">Assign</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">3</td>
                            <td class="">C78901</td>
                            <td class="">Vehicle</td>
                            <td class="">Toyota Camry 2023</td>
                            <td class="">Toyota </td>
                            <td class="">Camry 2023</td>
                            <td>VIN123456789ABCDE
                            </td>
                            <td class="">Sedan, Black, Hybrid</td>
                            <td class="">2024-01-10</td>
                            <td class="">2027-01-10</td>
                            <td class="">$30,000</td>
                            <td class="">New</td>
                            <td class="">FRA</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Linana Dispaci</td>
                            <td class="">Orge Mathew</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Director Operations</td>
                            <td class="">Carmelio Foller</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="greenBtn w-45px">View</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                            <td class="">In Use</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Manager Operational Safety and Quality</td>
                            <td class="">Olevia Ostiologorm</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="greenBtn w-45px">View</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                            <td class="">2024-11-15</td>
                            <td class="">N/A</td>
                            <td class="">travel</td>
                            <td class="">remote location</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="darkbluebg  text-white border-0 w-65px" data-bs-toggle="modal"
                                        data-bs-target="#UnassignStaff">Unassign</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="Equipments" role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewEquipment">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Equipment
                </button>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="9">Asset Identification
                            </th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="5">Ownership and
                                Location</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="4">Specifications</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="3">Financial Details
                            </th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="4">Maintenance and
                                Safety</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="3">Usage Tracking</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Asset Status</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>

                        </tr>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                            <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Model</th>
                            <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                            <th class="text-center align-middle text-nowrap px-5">Registration Number</th>
                            <th class="text-center align-middle text-nowrap px-5">QR Code</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Warranty Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Owner/Company Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Employee</th>
                            <th class="text-center align-middle text-nowrap px-5">Year of Manufacture</th>
                            <th class="text-center align-middle text-nowrap px-5">Specifications</th>
                            <th class="text-center align-middle text-nowrap px-5">Fuel Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Operational Use</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Cost</th>
                            <th class="text-center align-middle text-nowrap px-5">Current Value</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Life Span</th>
                            <th class="text-center align-middle text-nowrap px-5">Last Maintenance Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Maintenance Schedule</th>
                            <th class="text-center align-middle text-nowrap px-5">Condition</th>
                            <th class="text-center align-middle text-nowrap px-5">Tracking Number</th>
                            <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
                            <th class="text-center align-middle text-nowrap px-5">Mileage/Usage Count</th>
                            <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">ASSET001</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Pushback Tug</td>
                            <td class="">TLD TMX-150</td>
                            <td class="">TMX15020231234</td>
                            <td class="">REG12345TG</td>
                            <td class="">https://example.com/asset/ASSET001</td>
                            <td class="">2023-01-15</td>
                            <td class="">2025-01-14</td>
                            <td class="">Sky Ground Services Ltd.</td>
                            <td class="">FRA</td>
                            <td class="">Passenger Handling Services (PHS)</td>
                            <td class="">Passenger Handling - Passenger Service Agent</td>
                            <td class="">Cherish Monilio</td>
                            <td class="">2022</td>
                            <td class="">Max Tow Weight: 150,000 lbs, Speed: 25 mph</td>
                            <td class="">Diesel</td>
                            <td class="">Towing Aircraft</td>
                            <td class="">$125,000</td>
                            <td class="">$100,000</td>
                            <td class="">10 years</td>
                            <td class="">2024-11-01</td>
                            <td class="">Quarterly</td>
                            <td class="">Good</td>
                            <td class="">GPS enabled</td>
                            <td class="">3,000 hrs</td>
                            <td class="">50,000 miles</td>
                            <td class="">15 MPG</td>
                            <td class="">In Use</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">ASSET002</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Aircraft Loader</td>
                            <td class="">Genie GTH-844</td>
                            <td class="">GTH84412345678</td>
                            <td class="">ALD22344G</td>
                            <td class="">https://example.com/asset/ASSET002</td>
                            <td class="">2022-08-10</td>
                            <td class="">2024-08-10</td>
                            <td class="">AirPro Handling Services</td>
                            <td class="">HAM</td>
                            <td class="">Security Services (SEC)</td>
                            <td class="">Security Agent</td>
                            <td class="">Vasakoda Leta</td>
                            <td class="">2020</td>
                            <td class="">Lift Capacity: 8,000 kg, Reach: 14.5 m</td>
                            <td class="">Gasoline</td>
                            <td class="">Loading and unloading cargo</td>
                            <td class="">$80,000</td>
                            <td class="">$60,000</td>
                            <td class="">12 years</td>
                            <td class="">2024-07-30</td>
                            <td class="">Annually</td>
                            <td class="">Excellent</td>
                            <td class="">45486559</td>
                            <td class="">1,200 hrs</td>
                            <td class="">10,000 miles</td>
                            <td class="">20 MPG</td>
                            <td class="">In Stock</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">3</td>
                            <td class="">ASSET003</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Belt Loader</td>
                            <td class="">Konecranes B-628</td>
                            <td class="">B628SKL78456</td>
                            <td class="">BLD45876</td>
                            <td class="">https://example.com/asset/ASSET003</td>
                            <td class="">2021-12-01</td>
                            <td class="">2023-12-01</td>
                            <td class="">AeroGround Services</td>
                            <td class="">DUS</td>
                            <td class="">Passenger Handling Services (PHS)</td>
                            <td class="">Passenger Handling - Turnaround Coordinator</td>
                            <td class="">Michael Taylor</td>
                            <td class="">2018</td>
                            <td class="">Load Capacity: 2,500 kg, Speed: 20 km/h</td>
                            <td class="">Diesel</td>
                            <td class="">Transporting luggage</td>
                            <td class="">$45,000</td>
                            <td class="">$35,000</td>
                            <td class="">8 years</td>
                            <td class="">2024-05-15</td>
                            <td class="">Quarterly</td>
                            <td class="">Need Repair</td>
                            <td class="">N/A</td>
                            <td class="">2,500 hrs</td>
                            <td class="">15,000 miles</td>
                            <td class="">10 MPG</td>
                            <td class="">Under Maintenance</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">4</td>
                            <td class="">ASSET004</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Aircraft Towbar</td>
                            <td class="">JBT TUG-50</td>
                            <td class="">TUG50123456789</td>
                            <td class="">TBG77654</td>
                            <td class="">https://example.com/asset/ASSET004</td>
                            <td class="">2020-06-25</td>
                            <td class="">2023-06-25</td>
                            <td class="">GroundForce</td>
                            <td class="">MUC</td>
                            <td class="">Passenger Handling Services (PHS)</td>
                            <td class="">Passenger Handling - Supervisor</td>
                            <td class="">Sarah Lee</td>
                            <td class="">2015</td>
                            <td class="">Max Tow Weight: 50,000 lbs, Speed: 20 mph</td>
                            <td class="">Diesel</td>
                            <td class="">Towing Aircraft</td>
                            <td class="">$100,000</td>
                            <td class="">$85,000</td>
                            <td class="">10 years</td>
                            <td class="">2024-04-10</td>
                            <td class="">Annually</td>
                            <td class="">Not Good</td>
                            <td class="">Standard operation</td>
                            <td class="">2,000 hrs</td>
                            <td class="">30,000 miles</td>
                            <td class="">12 MPG</td>
                            <td class="">Retired</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="AllAssets" role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset ID</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th>
                            <th class="text-center align-middle text-nowrap px-5">Condition </th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Accountability</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned By</th>
                            <th class="text-center align-middle text-nowrap px-5">Employee Assigned to</th>
                            <th class="text-center align-middle text-nowrap px-5">Assignment Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Usage Purpose </th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">ASSET001</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Pushback Tug</td>
                            <td class="">2023-01-15</td>
                            <td class="">2025-01-14</td>
                            <td class="">$125,000</td>
                            <td class="">Good</td>
                            <td class="">Passenger Handling Services (PHS)</td>
                            <td class="">Passenger Handling - Passenger Service Agent</td>
                            <td class="">Cherish Monilio</td>
                            <td class="">In Use</td>
                            <td class="">Cherish Monilio</td>
                            <td class="">Max Tow</td>
                            <td class="">2024-11-01</td>
                            <td class=""></td>
                            <td class="">FRA</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">C78901</td>
                            <td class="">Vehicle</td>
                            <td class="">Toyota Camry 2023</td>
                            <td class="">2024-01-10</td>
                            <td class="">2027-01-10</td>
                            <td class="">$30,000</td>
                            <td class="">New</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Director Operations</td>
                            <td class="">Carmelio Foller</td>
                            <td class="">In Use</td>
                            <td class="">Carmelio Foller</td>
                            <td class="">Pamanop Kamigo</td>
                            <td class="">2024-12-15</td>
                            <td class="">travel</td>
                            <td class="">remote location</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">3</td>
                            <td class="">ASSET002</td>
                            <td class="">Ground Support Equipment</td>
                            <td class="">Aircraft Loader</td>
                            <td class="">2022-08-10</td>
                            <td class="">2024-08-10</td>
                            <td class="">$80,000</td>
                            <td class="">Excellent</td>
                            <td class="">Security Services (SEC)</td>
                            <td class="">Security Agent</td>
                            <td class="">Vasakoda Leta</td>
                            <td class="">In Stock</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">HAM</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="blueBtn w-50px" data-bs-toggle="modal"
                                        data-bs-target="#assignAsset">Assign</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">4</td>
                            <td class="">A12345</td>
                            <td class="">Laptop</td>
                            <td class="">Toyota Camry 2023</td>
                            <td class="">2024-01-15</td>
                            <td class="">2026-01-14</td>
                            <td class="">$1,200</td>
                            <td class="">New</td>
                            <td class="">Head Office (HDQ)</td>
                            <td class="">Manager Operational Safety and Quality</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">In Use</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">Olevia Ostiologorm</td>
                            <td class="">2024-11-15</td>
                            <td class="">office work</td>
                            <td class="">office</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">5</td>
                            <td class="">P45678</td>
                            <td class="">Smartphone</td>
                            <td class="">iPhone 15 Pro</td>
                            <td class="">2024-10-01</td>
                            <td class="">2025-10-01</td>
                            <td class="">$1,300</td>
                            <td class="">New</td>
                            <td class="">Operations Control Center (OCC)</td>
                            <td class="">Operation Control Center - Controller</td>
                            <td class="">Ander Romaniaka</td>
                            <td class="">In Stock</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="blueBtn w-50px" data-bs-toggle="modal"
                                        data-bs-target="#assignAsset">Assign</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="AssetType" role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewType" id="addAssetType">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Asset Type
                </button>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Name</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="2">Created</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="2">Updated</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>
                        </tr>
                        <tr>
                            <th>User</th>
                            <th>Datetime</th>
                            <th>User</th>
                            <th>Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Laptop</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">2024-12-04 11:35</td>
                            <td class="">Linea Keblucia</td>
                            <td class="">2024-12-14 21:40</td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">Smartphone</td>
                            <td class="">Carmelio Foller</td>
                            <td class="">2024-11-19 19:40</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">3</td>
                            <td class="">Vehicle</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">4</td>
                            <td class="">Ground Support Equipment</td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class=""></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewAsset" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Asset
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Type</label>
                            <div class="input-group">
                                <select class="input rounded h-25px w-250px">
                                    <option value="">Select Asset Type</option>
                                    <option value="5">Mobile</option>
                                    <option value="6">Vehicle</option>
                                    <option value="7">Laptop</option>
                                </select>
                                <button type="button" class=" bg-transparent border-0 pe-0" data-bs-toggle="modal"
                                    data-bs-target="#addNewType">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset ID</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" disabled>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Brand</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Model</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Serial Number</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Details</label>
                            <div class="input-group">
                                <textarea class="input rounded" rows="1"> </textarea>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Purchase Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Warranty Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Purchase Cost</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Condition</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Current Location</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Authorised By</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Purchased By</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Do you want to allocate?</label>
                            <div class="d-flex">
                                <div class="d-flex">
                                    <input class="h-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault1" value="no">
                                    <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                        for="flexRadioDefault1">
                                        No
                                    </label>
                                </div>
                                <div class="d-flex ms-3">
                                    <input class="h-20px" type="radio" name="flexRadioDefault"
                                        id="flexRadioDefault2" value="yes">
                                    <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                        for="flexRadioDefault2">
                                        Yes
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px d-flex justify-content-between align-items-center disabled"
                        id="nextButton" data-bs-toggle="modal" data-bs-target="#allocateStaff">
                        Next
                        <i class="fa-arrow-right fa-solid"></i>
                    </button>
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewEquipment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Asset
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-6 pe-0">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Asset Identification</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Equipment Type</label>
                                    <div class="input-group w-200px">
                                        <select class="input rounded h-25px" style="width: 170px">
                                            <option value="">Select Equipment Type</option>
                                            <option value="5">Ground Support Equipment</option>
                                        </select>
                                        <button type="button" class=" bg-transparent border-0 pe-0"
                                            data-bs-toggle="modal" data-bs-target="#addNewType">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Equipment Name</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Model</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Serial Number</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Registration Number</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">QR Code</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Purchase Date</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px datepicker" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Warranty Date</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px datepicker" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 d-flex justify-content-end">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-175px">
                                        <label class="serviceHeading">Ownership and Location</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Company Name</label>
                                    <div class="input-group w-200px h-25px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Asset Location</label>
                                    <div class="input-group w-200px h-25px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Attachment</label>
                                    <div class="input-group">
                                        <input required="" type="file" autocomplete="off"
                                            class="input rounded h-25px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Assigned Department</label>
                                    <div class="input-group w-200px h-25px">
                                        <select required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value=""></select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Assigned Position</label>
                                    <div class="input-group w-200px h-25px">
                                        <select required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value=""></select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Assigned Employee</label>
                                    <div class="input-group w-200px h-25px">
                                        <select required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value=""></select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Assignment Date</label>
                                    <div class="input-group w-200px h-25px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px datepicker" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 pe-0">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Specifications</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Year of Manufacture</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Details</label>
                                    <div class="input-group w-200px">
                                        <textarea required="" type="text" autocomplete="off" class="input rounded w-200px" rows="1"
                                            value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Fuel Type</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Operational Use</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 d-flex justify-content-end">

                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-175px">
                                        <label class="serviceHeading">Maintenance and Safety</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Last Maintenance Date</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px datepicker" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Maintenance Schedule</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Condition</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Tracking Number</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 pe-0">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Financial Details</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Purchase Cost</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Current Value</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Asset Life Span</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 d-flex justify-content-end">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Usage Tracking</label>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Operating Hours</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Mileage/Usage Count</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px"> Fuel Consumption</label>
                                    <div class="input-group w-200px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px" value="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="UnassignStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Unassign Asset
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Returned From</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input required="" type="file" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Department Return to</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Position Return To</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Employee Return To</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Return Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Reason Of Return</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Asset Type
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" id="typeBackBtn"
                        class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addNewAsset"><i
                            class="fa-arrow-left fa-solid"></i> Back</button>
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="allocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Assign Asset
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="d-flex mt-3">
                        <input class="h-15px w-15px" type="checkbox" name="flexCheckDefault"
                            id="flexCheckDefault" value="">
                        <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                            Asset Accountability
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input required="" type="file" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Department</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Position</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Accountable (Staff)</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                    <div class="d-flex mt-3">
                        <input class="h-15px w-15px" type="checkbox" name="flexCheckDefault"
                            id="flexCheckDefault" value="">
                        <label class="form-check-label bg-transparent mt-0 fs-5 text-dark" for="flexCheckDefault">
                            Asset assign to staff
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Attachment</label>
                            <div class="input-group">
                                <input required="" type="file" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Department</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Position</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Employee</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Assigning Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Review Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off"
                                    class="input rounded datepicker" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Usage Purpose</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addNewAsset" id="BackBtn"><i
                            class="fa-arrow-left fa-solid"></i> Back</button>
                    <button type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $("#flexRadioDefault2").on("change", function() {
                    if ($(this).is(":checked")) {
                        $("#nextButton").removeClass("disabled").removeAttr("disabled");
                    }
                });
                $("#flexRadioDefault1").on("change", function() {
                    if ($(this).is(":checked")) {
                        $("#nextButton").addClass("disabled").attr("disabled", "true");
                    }
                });
                $('#assignToStaff').on('click', function() {
                    $('#BackBtn').addClass('d-none');
                });
                $('#addAssetType').on('click', function() {
                    $('#typeBackBtn').addClass('d-none');
                });
                $('#addAsset').on('click', function() {
                    $('#BackBtn').removeClass('d-none');
                    $('#typeBackBtn').removeClass('d-none');
                });
            });
        </script>
    @endpush
</x-default-layout>
