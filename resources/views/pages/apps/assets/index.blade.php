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
                {{-- <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#AllAssets" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        All
                    </a>
                </li> --}}
                <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#AssetType" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        Asset Type
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a role="tab" aria-selected="false" href="#EquipmentType" data-bs-toggle="tab"
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        tabindex="-1">
                        Equipment Type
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
                <table class="table dataTable no-footer mt-4 tableStandard" id="assetTable">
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
                <table class="table dataTable no-footer mt-4 tableStandard" id="EquipnmentTable">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1" rowspan="2">No</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="13">Equipment Identification
                            </th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="5">Ownership and
                                Location</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="4">Specifications</th>
                            <th class="text-center align-middle text-nowrap px-5" colspan="3">Financial Details
                            </th>
                            {{-- <th class="text-center align-middle text-nowrap px-5" colspan="4">Maintenance and --}}
                                Safety</th>
                            {{-- <th class="text-center align-middle text-nowrap px-5" colspan="3">Usage Tracking</th> --}}
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Equipment Status</th>
                            <th class="text-center align-middle text-nowrap px-5" rowspan="2">Action</th>

                        </tr>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5">Equipment ID</th>
                            <th class="text-center align-middle text-nowrap px-5">Equipment Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Owner/Company Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Equipment Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Model</th>
                            <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                            <th class="text-center align-middle text-nowrap px-5">Registration Number</th>
                            <th class="text-center align-middle text-nowrap px-5">QR Code</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Warranty Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Authorised By</th>
                            <th class="text-center align-middle text-nowrap px-5">Order By</th>
                            <th class="text-center align-middle text-nowrap px-5">Receive By</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Location</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Position</th>
                            <th class="text-center align-middle text-nowrap px-5">Assigned Employee</th>
                            <th class="text-center align-middle text-nowrap px-5">Attachment</th>
                            <th class="text-center align-middle text-nowrap px-5">Year of Manufacture</th>
                            <th class="text-center align-middle text-nowrap px-5">Specifications</th>
                            <th class="text-center align-middle text-nowrap px-5">Fuel Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Operational Use</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Cost</th>
                            <th class="text-center align-middle text-nowrap px-5">Current Value</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Life Span</th>
                            {{-- <th class="text-center align-middle text-nowrap px-5">Last Maintenance Date</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Maintenance Schedule</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Condition</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Tracking Number</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Operating Hours</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Mileage/Usage Count</th> --}}
                            {{-- <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th> --}}
                            
                        </tr>
                    </thead>
                    <tbody>
                    {{-- <tr>
                    <td class="">1</td>
                    <td class="">ASSET001</td>
                    <td class="">Ground Support Equipment</td>
                    <td class="">Sky Ground Services Ltd.</td>
                    <td class="">Pushback Tug</td>
                    <td class="">TLD TMX-150</td>
                    <td class="">TMX15020231234</td>
                    <td class="">REG12345TG</td>
                    <td class="">https://example.com/asset/ASSET001</td>
                    <td class="">2023-01-15</td>
                    <td class="">2025-01-14</td>
                    <td class="">Abdul Rehman Lodhi</td>
                    <td class="">Adelina Alexandra Gutui</td>
                    <td class="">Adelina Alexandra Gutui</td>
                    <td class="">FRA</td>
                    <td class="">Passenger Handling Services (PHS)</td>
                    <td class="">Passenger Handling - Passenger Service Agent</td>
                    <td class="">Cherish Monilio</td>
                    <td><button class="blueBtn rounded">Upload</button></td>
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
                </tr>  --}}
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
                <table class="table dataTable no-footer mt-4 tableStandard" id="assetTypeTable">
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
                       
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="EquipmentType" role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addEquipmentsNewType" id="addAssetType">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Equipment Type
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
                <table class="table dataTable no-footer mt-4 tableStandard" id="equipmentTypeTable">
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
                    <h5 class="modal-title fs-6 text-white fw-bold" id="addEditModalTitle">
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
                        <form id="addasset">
                            @csrf
                            <span id="output1" class="alert alert-success  py-3 px-4 mb-3 text-center rounded"
                                style="font-size: 1.2rem; display: none">
                            </span>
                            <div class="col-sm-12 d-flex mt-4">
                                <input type="hidden" name="asset_id" id="assetId">

                                <label class="w-250px">Asset Type</label>
                                <div class="input-group">
                                    {{-- <select class="input rounded h-25px w-250px" name="asset_type" id="assetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                        @foreach ($assetTypes as $item)
                                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    <select class="input rounded h-25px" style="width: 170px" name="asset_type" id="assetTypeDropdown">
                                        <option value="">Select Asset Type</option>
                                    </select>
                                    <button type="button" class=" bg-transparent border-0 pe-0"
                                        data-bs-toggle="modal" data-bs-target="#addNewType">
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
                                        value="" name="asset" readonly>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="asset_name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Brand</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="brand">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Model</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="model">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Serial Number</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="serial_number">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Details</label>
                                <div class="input-group">
                                    <textarea class="input rounded" rows="1" name="details"> </textarea>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Purchase Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datepicker" value="" name="purchase_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Warranty Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datepicker" value="" name="warranty_expiry_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Purchase Cost</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchase_cost">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Condition</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="condition">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Current Location</label>
                                <div class="input-group">
                                    {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="current_location"> --}}
                                    <select autocomplete="off" class="input rounded h-25px" name="current_location">
                                        <option value="" selected disabled>Select Location</option>
                                        @foreach ($handling as $item)
                                            <option value="{{ $item->iata_code }}">{{ $item->iata_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Authorised By</label>
                                <div class="input-group">
                                    {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="authorised_by"> --}}
                                    <select autocomplete="off" class="input rounded h-25px" name="authorised_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Order By</label>
                                <div class="input-group">
                                    {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="purchased_by"> --}}
                                    <select autocomplete="off" class="input rounded h-25px" name="order_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Receive By</label>
                                <div class="input-group">
                                    {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="" name="purchased_by"> --}}
                                    <select autocomplete="off" class="input rounded h-25px" name="receive_by">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-175px">Do you want to allocate?</label>
                                <div class="d-flex">
                                    <div class="d-flex">
                                        <input class="h-20px" type="radio" name="allocate_now"
                                            id="flexRadioDefault1" value="0" checked>
                                        <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                            for="flexRadioDefault1">
                                            No
                                        </label>
                                    </div>
                                    <div class="d-flex ms-3">
                                        <input class="h-20px" type="radio" name="allocate_now"
                                            id="flexRadioDefault2" value="1">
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
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center disabled nextButtonasset"
                        data-bs-toggle="modal" data-bs-target="#allocateStaff">
                        Next
                        <i class="fa-arrow-right fa-solid"></i>
                    </button>
                    <button type="submit" id="btnSubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
            </form>
        </div>
    </div>
    <div class="modal fade" id="addNewEquipment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold" id="eqEditModalTitle">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Equipment
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="EquipmentsForm">
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-6">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Asset Identification</label>
                                    </div>
                                </div>
                                <input type="hidden" id="Equipment_ID" name="Equipment_ID" value="">

                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Equipment Type</label>
                                    <div class="input-group">
                                        <select class="input rounded h-25px" style="width: 170px" name="equipment_type" id="equipmentTypeDropdown">
                                            <option value="">Select Equipment Type</option>
                                        </select>
                                        <button type="button" class=" bg-transparent border-0 pe-0"
                                            data-bs-toggle="modal" data-bs-target="#addEquipmentsNewType">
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
                                    <label class="w-250px">Equipment ID</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off" class="input rounded"
                                            value="" name="equipment" readonly>
                                    </div>
                                </div>

                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Equipment Name</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded" value=""  name="Equipment_name">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-150px">Company Name</label>
                                    <div class="input-group w-200px h-25px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded w-200px h-25px" value="" name="Company_name">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Model</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded" value="" name="Model">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Serial Number</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded" value="" name="Serial_number">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Registration Number</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded" value="" name="Registration_number">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">QR Code</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded" value="" name="QR_code">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Purchase Date</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded datepicker" value="" name="Purchase_date">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Warranty Date</label>
                                    <div class="input-group">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded datepicker" value="" name="Warranty_date">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Authorised By</label>
                                    <div class="input-group">
                                        {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="authorised_by"> --}}
                                        <select autocomplete="off" class="input rounded h-25px"
                                            name="authorised_by">
                                            <option value="" selected disabled>Select Staff</option>
                                            @foreach ($employee as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Order By</label>
                                    <div class="input-group">
                                        {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                        <select autocomplete="off" class="input rounded h-25px" name="order_by">
                                            <option value="" selected disabled>Select Staff</option>
                                            @foreach ($employee as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Receive By</label>
                                    <div class="input-group">
                                        {{-- <input required="" type="text" autocomplete="off" class="input rounded"
                                        value="" name="purchased_by"> --}}
                                        <select autocomplete="off" class="input rounded h-25px" name="receive_by">
                                            <option value="" selected disabled>Select Staff</option>
                                            @foreach ($employee as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 pe-0 ">
                            <div class="row">
                                <div class="col-12">
                                    <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                        <div class="serviceHead d-flex mb-2">
                                            <div class="w-250px">
                                                <label class="serviceHeading">Specifications</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Year of Manufacture</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="year_of_manufacture">
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Details</label>
                                            <div class="input-group">
                                                <textarea required="" type="text" autocomplete="off" class="input rounded" rows="1"
                                                    value="" name="details"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Fuel Type</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="fuel_type">
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Operational Use</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="operational_use">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                        <div class="serviceHead d-flex mb-2">
                                            <div class="w-250px">
                                                <label class="serviceHeading">Financial Details</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Purchase Cost</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="purchase_cost">
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Current Value</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="current_value">
                                            </div>
                                        </div>
                                        <div class="col-sm-12 d-flex mt-4">
                                            <label class="w-250px">Asset Life Span</label>
                                            <div class="input-group">
                                                <input required="" type="text" autocomplete="off"
                                                    class="input rounded" value="" name="asset_life_span">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-175px">Do you want to allocate?</label>
                                    <div class="d-flex">
                                        <div class="d-flex">
                                            <input class="h-20px" type="radio" name="allocate_now2"
                                                id="flexRadioDefault3" value="0" checked>
                                            <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                                for="flexRadioDefault3">
                                                No
                                            </label>
                                        </div>
                                        <div class="d-flex ms-3">
                                            <input class="h-20px" type="radio" name="allocate_now2"
                                                id="flexRadioDefault4" value="1">
                                            <label class="form-check-label bg-transparent mt-1 fs-5 text-dark"
                                                for="flexRadioDefault4">
                                                Yes
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"
                        class="submitButton h-30px d-flex justify-content-between align-items-center disabled nextButton"
                        data-bs-toggle="modal" data-bs-target="#allocateEquipmentStaff">
                        Next
                        <i class="fa-arrow-right fa-solid"></i>
                    </button>
                    <button type="submit" id="BtnSubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i>
                    </button>
                </div>
            </div>
        </form>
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
                <form id="returnForm">
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" name="asset_id" value="">

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Asset Name</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded" value="" name="asset_name" readonly="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Returned From</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded" value="" name="returned_from"
                                        readonly="">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input required="" type="file" autocomplete="off"
                                        class="input rounded" value="" name="return_attachment">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Department Returned to</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="department_id">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Position Returned To</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="position_id">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Employee Returned To</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" name="employee_id">
                                        <option value="" selected disabled>Select employee</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Return Date</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded datepicker" value="" name="Return_Date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Reason Of Return</label>
                                <div class="input-group">
                                    <input required="" type="text" autocomplete="off"
                                        class="input rounded" value="" name="Return_Reason">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" id="returnsubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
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
                <form id="asset-type">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row">
                            <input type="hidden" id="actionType" name="actionType" value="add"> <!-- Add or Edit -->
                            <input type="hidden" id="assetTypeId" name="id" value=""> <!-- ID for editing -->
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px" >Asset Type</label>
                                <div class="input-group">
                                    <input required="" name="name" type="text" autocomplete="off"
                                        class="input rounded" value="" id="name">
                                    <span class="text-danger" id="nameError"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                    <div class="modal-footer pt-0">
                        <button type="button" id="typeBackBtn"
                            class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                            data-bs-toggle="modal" data-bs-target="#addNewAsset"><i
                                class="fa-arrow-left fa-solid"></i> Back</button>
                        <button type="submit" id="btnSubmit"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addEquipmentsNewType" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add Equipment Type
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="Equipment_type">
                    @csrf

                    <div class="modal-body py-2">
                        <input type="hidden" id="ActionMethod" name="ActionMethod" value="add">
                        <input type="hidden" id="equipmentTypeId" name="equipmentTypeId" value="">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Equipment Type</label>
                            <div class="input-group">
                                <input required="" name="name" type="text" autocomplete="off"
                                    class="input rounded" value="" id="Ename">
                                <span class="text-danger" id="nameError"></span>
                            </div>
                        </div>
                    </div>
                    
                </div>
                <span id="output" class="alert alert-success p-2 rounded" style="display: none"></span>

                <div class="modal-footer pt-0">
                    <button type="button" id="typeBackBtn"
                        class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addNewEquipment"><i
                            class="fa-arrow-left fa-solid"></i> Back</button>
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
            </div>

        </div>
    </div>
    <div class="modal fade" id="allocateStaff" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <form id="assignAssetForm" enctype="multipart/form-data" class="p-4 border rounded">
                    @csrf
                    <input type="hidden" name="asset_id" id="asset_id" value="" />

                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px">
                            Assign Asset
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>

                    <div class="modal-body py-2">
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckAccountability"
                                id="flexCheckDefault" value="1">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                for="flexCheckDefault">
                                Asset Accountability
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="attachmentD">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Department</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="department_id" name="department_id">
                                        <option value="" selected disabled>Select Department</option>
                                        @foreach ($department as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Position</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="position_id" name="position_id">
                                        <option value="" selected disabled>Select Postion</option>
                                        @foreach ($position as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Accountable (Staff)</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="staff_id" name="staff_id">
                                        <option value="" selected disabled>Select Staff</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-sm-12 d-flex mt-4">
                            <label class="w-250px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div> --}}
                        </div>
                        <div class="d-flex mt-3">
                            <input class="h-15px w-15px" type="checkbox" name="flexCheckstaff"
                                id="flexCheckDefault" value="1">
                            <label class="form-check-label bg-transparent mt-0 fs-5 text-dark"
                                for="flexCheckDefault">
                                Asset assign to staff
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Attachment</label>
                                <div class="input-group">
                                    <input type="file" autocomplete="off" class="input rounded"
                                        value="" name="attachmentE">
                                </div>
                            </div>

                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Employee</label>
                                <div class="input-group">
                                    <select autocomplete="off" class="input rounded h-25px" id="employee_id" name="employee_id">
                                        <option value="" selected disabled>Select Employee</option>
                                        @foreach ($employee as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Assigning Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="assigning_date" id="assigning_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Review Date</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" class="input rounded datepicker"
                                        value="" name="review_date" id="review_date">
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-4">
                                <label class="w-250px">Usage Purpose</label>
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="usage_purpose" class="input rounded"
                                        value="" name="usage_purpose">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="button"
                            class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                            data-bs-toggle="modal" data-bs-target="#addNewAsset" id="BackBtn"><i
                                class="fa-arrow-left fa-solid"></i> Back</button>
                        <button type="submit" id="btnsub"
                            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                            <i class="fa-save fa-solid"></i></button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <div class="modal fade" id="allocateEquipmentStaff" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Assign Equipment
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="equipmentassign">
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-12 d-flex justify-content-end">
                            <div class="row  border border-dark rounded mt-3 mb-2 py-3 px-0 w-100">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-175px">
                                        <label class="serviceHeading">Ownership and Location</label>
                                    </div>
                                </div>

                                <input type="hidden" name="equipment_id" id="equipment_id" value="" />


                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Asset Location</label>
                                    <div class="input-group h-25px">
                                        {{-- <input required="" type="text" autocomplete="off"
                                            class="input rounded h-25px" value="" name="asset_location"> --}}
                                            <select autocomplete="off" class="input rounded h-25px" name="asset_location" id="asset_location">
                                                <option value="" selected disabled>Select Location</option>
                                                @foreach ($handling as $item)
                                                    <option value="{{ $item->iata_code }}">{{ $item->iata_code }}</option>
                                                @endforeach
                                            </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Attachment</label>
                                    <div class="input-group">
                                        <input type="file" autocomplete="off"
                                            class="input rounded h-25px" value="" name="attachment">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Assigned Department</label>
                                    <div class="input-group h-25px">
                                        <select autocomplete="off" class="input rounded h-25px" name="department_id" id="departmentid">
                                            <option value="" selected disabled>Select Department</option>
                                            @foreach ($department as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Assigned Position</label>
                                    <div class="input-group h-25px">
                                        <select autocomplete="off" class="input rounded h-25px" name="position_id" id="positionid">
                                            <option value="" selected disabled>Select Postion</option>
                                            @foreach ($position as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Assigned Employee</label>
                                    <div class="input-group h-25px">
                                        <select autocomplete="off" class="input rounded h-25px" name="employee_id" id="employeeid">
                                            <option value="" selected disabled>Select Employee</option>
                                            @foreach ($employee as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class="w-250px">Assignment Date</label>
                                    <div class="input-group h-25px">
                                        <input required="" type="text" autocomplete="off"
                                            class="input rounded h-25px datepicker" value="" name="assignment_date" id="assignment_date">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton submitButton-red d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#addNewEquipment" id="BackBtn"><i
                            class="fa-arrow-left fa-solid"></i> Back</button>
                    <button type="submit" id="BtnSubmit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </form>
    </div>
    <div id="documentModal" class="modal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Document Viewer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="documentImage" src="" alt="Document" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentForm" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="documentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="form-control" name="attachmentD" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveDocument">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="uploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentForm" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="uploadDocumentId">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="form-control" name="attachmentD" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModalE" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentFormE" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="documentIdE">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="form-control" name="attachmentE" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveDocumentE">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div id="editDocumentModalEQ" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editDocumentFormEQ" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="equipment_id" id="equipmentid">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Upload New File</label>
                            <input type="file" class="form-control" name="attachment" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveDocumentEQ">Save</button>
                </div>
            </div>
        </div>
    </div>

    <div id="EQuploadDocumentModal" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentFormEQ" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="equipment_id" id="equipmentids">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="form-control" name="attachment" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="EQuploadDocumentButton">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <div id="uploadDocumentModalE" class="modal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadDocumentFormE" enctype="multipart/form-data">
                        <input type="hidden" name="assignment_id" id="uploadDocumentIdE">
                        <div class="mb-3">
                            <label for="documentFile" class="form-label">Choose File</label>
                            <input type="file" class="form-control" name="attachmentE" id="documentFile"
                                required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadDocumentButtonE">Upload</button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $("#flexRadioDefault2").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButtonasset").removeClass("disabled").removeAttr("disabled");
                    }
                });
                $("#flexRadioDefault1").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButtonasset").addClass("disabled").attr("disabled", "true");
                    }
                });
                $("#flexRadioDefault4").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButton").removeClass("disabled").removeAttr("disabled");
                    }
                });
                $("#flexRadioDefault3").on("change", function() {
                    if ($(this).is(":checked")) {
                        $(".nextButton").addClass("disabled").attr("disabled", "true");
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

                $('#EquipnmentTable').on('click', '.deleteEquipnment', function() {
                const equipmentId = $(this).data('id'); // Get the asset ID from the button's data-id attribute
                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform the delete operation via AJAX
                    $.ajax({
                        url: `/equipment/${equipmentId}`, // Your API endpoint for deleting assets
                        type: 'DELETE',
                        success: function(response) {
                            // alert(response.message); // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                            });
                            $('#EquipnmentTable').DataTable().ajax.reload(); // Reload the DataTable
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });
        });

           $('#EquipnmentTable').on('click', '.deleteDocumentEQ', function() {
                const id = $(this).data('id'); 

                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {

                    $.ajax({
                        url: `/equipment/${id}/delete-document`, 
                        type: 'DELETE',
                        headers: {
                       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                            });
                            $('#EquipnmentTable').DataTable().ajax.reload(); 
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });
        });


            $(document).on('click', '.EQuploadDocument', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);

                
                $('#equipmentids').val(id);

                // Show the modal
                $('#EQuploadDocumentModal').modal('show');
            });

                        // Handle the file upload form submission
             $('#EQuploadDocumentButton').on('click', function() {
                const formData = new FormData($('#uploadDocumentFormEQ')[0]);

                $.ajax({
                    url: '/upload-equipment-document', // Backend route for upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded!',
                            text: response.message,
                        });
                        // alert('Document uploaded successfully!');
                        $('#EQuploadDocumentModal').modal('hide');
                        $('#EquipnmentTable').DataTable().ajax.reload(); // Reload the DataTable

                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });

            $(document).on('click', '.editDocumentEq', function() {
                const id = $(this).data('id');
                console.log(id);
                $('#equipmentid').val(id); // Populate the modal form with the document ID
                $('#editDocumentModalEQ').modal('show');
            });
           // Save updated document
           $('#saveDocumentEQ').on('click', function() {
                const formData = new FormData($('#editDocumentFormEQ')[0]);

                $.ajax({
                    url: '/equipment.edit-document', // Backend route for editing
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#editDocumentModalEQ').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'updated!',
                            text: response.message,
                        });
                        $('#EquipnmentTable').DataTable().ajax.reload();
                        // location.reload(); // Optionally refresh the table
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });


                $(document).ready(function() {
    // Initialize DataTable
    $('#EquipnmentTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/equipment/data", // URL to fetch data
        },
        columns: [
            { 
            data: null, // Use null to indicate that the data is derived
            name: 'serial',
            render: function (data, type, row, meta) {
                return meta.row + 1; // meta.row provides the row index
            }
        },
            { data: 'equipment_id', name: 'equipment_id', defaultContent: 'N/A'},
    { data: 'equipment_type', name: 'equipment_type' , defaultContent: 'N/A'},
    { data: 'company_name', name: 'company_name', defaultContent: 'N/A' },
    { data: 'equipment_name', name: 'equipment_name' , defaultContent: 'N/A'},
    { data: 'model', name: 'model' , defaultContent: 'N/A'},
    { data: 'serial_number', name: 'serial_number' , defaultContent: 'N/A'},
    { data: 'registration_number', name: 'registration_number', defaultContent: 'N/A' },
    { data: 'qr_code', name: 'qr_code', defaultContent: 'N/A' },
    { data: 'purchase_date', name: 'purchase_date' , defaultContent: 'N/A'},
    { data: 'warranty_date', name: 'warranty_date', defaultContent: 'N/A' },
    { data: 'authorised_by', name: 'authorised_by' , defaultContent: 'N/A'},
    { data: 'order_by', name: 'order_by' , defaultContent: 'N/A'},
    { data: 'receive_by', name: 'receive_by' , defaultContent: 'N/A'},
    { data: 'asset_location', name: 'asset_location', defaultContent: 'N/A'},
    { data: 'department', name: 'department' , defaultContent: 'N/A'},
    { data: 'position', name: 'position' , defaultContent: 'N/A'},
    { data: 'employee', name: 'employee' , defaultContent: 'N/A'},
    {
                            data: 'attachment',
                            name: 'attachment',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== 'N/A') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="greenBtn w-45px viewDocument" data-url="${data}">View</button>
                              <button class="editBtn w-45px editDocumentEq" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-45px deleteDocumentEQ" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.employee) {
                                    return `<button class="blueBtn rounded EQuploadDocument" data-id="${row.id}">Upload</button>`;
                                }
                                else {
                                  return ''; // Return empty string if employee data is null
                               }
                            },
                            defaultContent: '',
                        },
    { data: 'year_of_manufacture', name: 'year_of_manufacture', defaultContent: 'N/A' },
    { data: 'details', name: 'details', defaultContent: 'N/A' },
    { data: 'fuel_type', name: 'fuel_type' },
    { data: 'operational_use', name: 'operational_use' , defaultContent: 'N/A'},
    { data: 'purchase_cost', name: 'purchase_cost', defaultContent: 'N/A' },
    { data: 'current_value', name: 'current_value' , defaultContent: 'N/A'},
    { data: 'asset_life_span', name: 'asset_life_span' , defaultContent: 'N/A'},
    { data: 'equipment_status', name: 'equipment_status' , defaultContent: 'N/A'},
    {
      data: 'action', name: 'action',
           render: function(data, type, row) {
             // Check if the asset is assigned
             if (row.employee) {
              return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editequipment rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deleteEquipnment rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
               } else {
                return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editequipment rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="deleteBtn deleteEquipnment rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
                   }
             },
         defaultContent: ''
      }
]
    });
});

                $(document).ready(function(){
                    $("#equipmentassign").submit(function(event){
                        event.preventDefault();
                        var form = $("#equipmentassign")[0];
                        var formData = new FormData(form)

                        $.ajax({
                            url: '/equipment-assign',
                            type: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            success: function(data){
                                Swal.fire({
                                icon: 'success',
                                title: 'Added!',
                                text: data.message,
                              });     
                              $("#allocateEquipmentStaff").modal('hide');
                              $("#equipmentassign")[0].reset();
                              $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                              },
                              error: function (xhr) {
                let errorMessage = 'Failed to save the equipment.';
                
                // Check for a detailed error message from the server
                if (xhr.responseJSON) {
                    const serverMessage = xhr.responseJSON.message || '';
                    const errors = xhr.responseJSON.errors;

                    // Use the detailed server error message if available
                    if (serverMessage) {
                        errorMessage = serverMessage;
                    }

                    // Include validation errors if present
                    if (errors) {
                        errorMessage += '\n' + Object.values(errors).map(err => err[0]).join('\n');
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage,
                });
            },
                        });
                    });
                });


     $(document).ready(function () {
    // Handle form submission
    $("#EquipmentsForm").submit(function (event) {
        event.preventDefault(); // Prevent default form submission

        const form = $("#EquipmentsForm")[0];
        const formData = new FormData(form);

        const equipmentid = $('#Equipment_ID').val(); // Check for comment ID (to distinguish between create and update)
        const url = equipmentid ? `/new-equipment/${equipmentid}` : '/new-equipment';
        const method = equipmentid ? 'POST' : 'POST'; // Always use POST, add _method for PUT
        console.log(equipmentid);
        if (equipmentid) {
            formData.append('_method', 'PUT'); // Add _method for PUT requests (update)
        }

        $("#BtnSubmit").prop("disabled", true); // Disable submit button to prevent duplicates

        $.ajax({
            url: url,
            type: method,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                // Display success feedback

                if (response.redirect_to_assignment) {
                                $('#equipment_id').val(response.equipment_id);
                                $('#asset_location').val(response.asset_location);
                                $('#departmentid').val(response.department_id);
                                $('#positionid').val(response.position_id);
                                $('#employeeid').val(response.employee_id);
                                $('#assignment_date').val(response.assignment_date);

                            }
                            if (!response.redirect_to_assignment) {
                                Swal.fire({
                                icon: 'success',
                                title: equipmentid ? 'Updated!' : 'Added!',
                                text: response.message,
                                });
                                $('#addNewEquipment').modal('hide');

                            }


                // Hide modal and reload DataTable
                // $('#addNewComment').modal('hide');
                $('#EquipnmentTable').DataTable().ajax.reload(null, false);

                // Reset form and re-enable submit button
                // $('#comments')[0].reset();
                $("#BtnSubmit").prop("disabled", false);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    // Handle validation errors
                    if (errors.equipment) {
                        $('#equipmentError').text(errors.equipment[0]); // Example error handling for 'comment'
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: xhr.responseJSON.message || 'Please check the form fields.',
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON.message || 'An error occurred.',
                    });
                }
                $("#BtnSubmit").prop("disabled", false);
            },
        });
    });
    $('#allocateEquipmentStaff').on('hidden.bs.modal', function () {
        $('#equipmentassign')[0].reset(); // Reset form fields
        $('#equipment_id').val(''); // Clear the comment ID field
        $('.text-danger').text(''); // Clear validation error messages
        $("#BtnSubmit").prop("disabled", false); // Re-enable submit button
    });
    // Reset form and clear errors when modal is closed
    $('#addNewEquipment').on('hidden.bs.modal', function () {
        $('#eqEditModalTitle').text('Add New Equipment');
        $('#EquipmentsForm')[0].reset(); // Reset form fields
        $('#Equipment_ID').val(''); // Clear the comment ID field
        $('.text-danger').text(''); // Clear validation error messages
        $("#BtnSubmit").prop("disabled", false); // Re-enable submit button
    });

    // Edit button logic
    $('#EquipnmentTable').on('click', '.editequipment', function () {
        const equipmentid = $(this).data('id');
        $('#eqEditModalTitle').text('Update Equipment');

        $.get(`/equipment/${equipmentid}/edit`, function (data) {
            console.log(data); // Ensure `data.id` exists
            $('#Equipment_ID').val(data.id);
            // $('textarea[name="comment"]').val(data.comment);
            $('select[name="equipment_type"]').val(data.equipment_type);
            $('input[name="equipment"]').val(data.equipment_id);
            $('input[name="Equipment_name"]').val(data.equipment_name);
            $('input[name="Company_name"]').val(data.company_name);
            $('input[name="Model"]').val(data.model);
            $('input[name="Serial_number"]').val(data.serial_number);
            $('input[name="Registration_number"]').val(data.registration_number);
            $('input[name="QR_code"]').val(data.qr_code);
            $('input[name="Purchase_date"]').val(data.purchase_date);
            $('input[name="Warranty_date"]').val(data.warranty_date);
            $('select[name="authorised_by"]').val(data.authorised_by);
            $('select[name="order_by"]').val(data.order_by);
            $('select[name="receive_by"]').val(data.receive_by);
            $('input[name="year_of_manufacture"]').val(data.year_of_manufacture);
            $('textarea[name="details"]').val(data.details);
            $('input[name="fuel_type"]').val(data.fuel_type);
            $('input[name="operational_use"]').val(data.operational_use);
            $('input[name="purchase_cost"]').val(data.purchase_cost);
            $('input[name="current_value"]').val(data.current_value);
            $('input[name="asset_life_span"]').val(data.asset_life_span);

            // Show modal
            $('#addNewEquipment').modal('show');
        });
    });
});
//                 $(document).ready(function () {
//     $('#EquipmentsForm').submit(function (event) {
//         event.preventDefault(); // Prevent the default form submission

//         const formData = new FormData(this);

//         $.ajax({
//             url: '/new-equipment', // Route to the controller method
//             type: 'POST',
//             data: formData,
//             processData: false, // Prevent jQuery from processing the FormData
//             contentType: false, // Prevent jQuery from setting content type
//             success: function (response) {
//                 if (response.redirect_to_assignment) {
//                   $('#equipment_id').val(response.equipment_id);
//                  }
//                  if (!response.redirect_to_assignment) {
//                  Swal.fire({
//                  icon: 'success',
//                  title: 'Added!',
//                  text: response.message,
//                  });
//                 }
//                 // Optionally reset the form
//                 $('#EquipmentsForm')[0].reset();

//                 // Refresh dropdown or other related UI if needed
//                 refreshEquipmentTypeDropdown();
//             },
//             error: function (xhr) {
//                 const errors = xhr.responseJSON.errors;
//                 let errorMessage = 'Failed to save the equipment.';

//                 // Display validation errors if present
//                 if (errors) {
//                     errorMessage = Object.values(errors).map(err => err[0]).join('\n');
//                 }

//                 Swal.fire({
//                     icon: 'error',
//                     title: 'Error!',
//                     text: errorMessage,
//                 });
//             },
//         });
//     });
// });

function refreshEquipmentTypeDropdown() {

    // Fetch equipment types on page load
    $.ajax({
        url: '/equipment-types', // Backend route
        type: 'GET',
        success: function (response) {
            if (response.success) {
                // Populate the dropdown
                let options = '<option value="">Select Equipment Type</option>';
                response.data.forEach(function (type) {
                    options += `<option value="${type.id}">${type.name}</option>`;
                });
                $('#equipmentTypeDropdown').html(options);
            }
        },
        error: function () {
            alert('Failed to load equipment types.');
        },
    });
}
refreshEquipmentTypeDropdown()


//                 $(document).ready(function () {
//     $("#Equipment_type").on("submit", function (e) {
//         e.preventDefault(); // Prevent default form submission

//         let formData = $(this).serialize();

//         $.ajax({
//             url: "/equipment-types", // Update the route accordingly
//             type: "POST",
//             data: formData,
//             success: function (response) {
//                 if (response.success) {
//                     Swal.fire({
//                                     icon: 'success',
//                                     title: 'Added!',
//                                     text: response.message,
//                                 });

//                     // Reset the form

//                     $("#Equipment_type")[0].reset();
//                     $('#addEquipmentsNewType').modal('hide');
//                     refreshEquipmentTypeDropdown()
//                 }
//             },
//             error: function (xhr) {
//                 let errors = xhr.responseJSON.errors;
//                 if (errors.name) {
//                     Swal.fire({
//                                     icon: 'error',
//                                     title: 'error!',
//                                     text: xhr.responseJSON.errors,
//                                 });
//                     $("#nameError").text(errors.name[0]);
//                 }
//             },
//         });
//     });
// });
function refreshAssetTypeDropdown() {

// Fetch equipment types on page load
$.ajax({
    url: '/asset-types', // Backend route
    type: 'GET',
    success: function (response) {
        if (response.success) {
            // Populate the dropdown
            let options = '<option value="">Select Asset Type</option>';
            response.data.forEach(function (type) {
                options += `<option value="${type.id}">${type.name}</option>`;
            });
            $('#assetTypeDropdown').html(options);
        }
    },
    error: function () {
        alert('Failed to load asset types.');
    },
});
}
refreshAssetTypeDropdown()

$(document).ready(function () {
    // Open the modal for "Add New Equipment Type"
    $("#addNewEquipmentTypeBtn").click(function () {
        $("#Equipment_type")[0].reset(); // Reset the form
        $("#ActionMethod").val("add"); // Set action to "add"
        $("#equipmentTypeId").val(""); // Clear ID
        $("#btnSubmit").text("Add Equipment Type"); // Update button text
        $('#addEquipmentsNewType').modal('show'); // Show the modal
    });

    // Open the modal for "Edit Equipment Type"
    $('#equipmentTypeTable').on('click', '.edit-btn', function () {
        const id = $(this).data('id');

        // Fetch the equipment type data
        $.ajax({
            url: `/equipment-types/${id}/edit`,
            type: 'GET',
            success: function (response) {
                const equipmentType = response.equipmentType;

                if (equipmentType) {
                    $("#Ename").val(equipmentType.name); // Populate form
                    $("#ActionMethod").val("edit"); // Set action to "edit"
                    $("#equipmentTypeId").val(equipmentType.id); // Set ID
                    $("#btnSubmit").text("Update Equipment Type"); // Update button text
                    $('#addEquipmentsNewType').modal('show'); // Show modal
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Unable to fetch equipment type data.',
                });
            },
        });
    });

    // Handle form submission (Add or Edit)
    $("#Equipment_type").on("submit", function (e) {
        e.preventDefault();

        const ActionMethod = $("#ActionMethod").val(); // Determine action
        const id = $("#equipmentTypeId").val();
        const formData = $(this).serialize();
        const url = ActionMethod === "edit" ? `/equipment-types/${id}` : "/equipment-types";
        const method = ActionMethod === "edit" ? "PUT" : "POST";

        $("#btnSubmit").prop("disabled", true); // Disable the button to prevent multiple submissions

        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: ActionMethod === "edit" ? 'Updated!' : 'Added!',
                    text: response.message,
                }).then(() => {
                    $('#addEquipmentsNewType').modal('hide'); // Hide modal
                    $("#Equipment_type")[0].reset(); // Reset the form
                    $("#btnSubmit").prop("disabled", false);
                    $('#equipmentTypeTable').DataTable().ajax.reload(null,
                    false); 
                refreshEquipmentTypeDropdown()
});
            },
            error: function (xhr) {
                $("#btnSubmit").prop("disabled", false);
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors && errors.name) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error!',
                            text: errors.name[0],
                        });
                        $("#nameError").text(errors.name[0]); // Show error on form
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong.',
                    });
                }
            },
        });
    });
});





//                 $(document).ready(function () {
//     $("#asset-type").on("submit", function (e) {
//         e.preventDefault(); // Prevent default form submission

//         let formData = $(this).serialize();
//         $("#btnSubmit").prop("disabled", true); // Disable the button to prevent multiple submissions

//         $.ajax({
//             url: "{{ route('Assets.type') }}", // Ensure this route is correct in your Laravel routes
//             type: "POST",
//             data: formData,
//             success: function (response) {
//                 console.log(response); // Debugging: Check the server response
//                 if (response.message) {
//                     Swal.fire({
//                         icon: 'success',
//                         title: 'Added!',
//                         text: response.message,
//                     }).then(() => {
//                         // Reset the form and hide the modal after confirmation
//                         $("#asset-type")[0].reset();
//                         $('#addNewType').modal('hide');
//                         refreshAssetTypeDropdown(); // Refresh dropdown or table (if implemented)
//                     });
//                 } else {
//                     Swal.fire({
//                         icon: 'error',
//                         title: 'Error!',
//                         text: 'Unexpected response. Please try again.',
//                     });
//                 }
//                 $("#btnSubmit").prop("disabled", false);
//             },
//             error: function (xhr) {
//                 console.log(xhr); // Debugging: Check the error response
//                 $("#btnSubmit").prop("disabled", false); // Re-enable the button
                
//                 if (xhr.status === 422) {
//                     let errors = xhr.responseJSON.errors;

//                     if (errors && errors.name) {
//                         Swal.fire({
//                             icon: 'error',
//                             title: 'Validation Error!',
//                             text: errors.name[0],
//                         });

//                         $("#nameError").text(errors.name[0]); // Show error on form
//                     }
//                 } else {
//                     Swal.fire({
//                         icon: 'error',
//                         title: 'Oops...',
//                         text: 'Something went wrong. Please try again later.',
//                     });
//                 }
//             },
//         });
//     });
// });

$(document).ready(function () {
    // Open the modal for "Add New" (Reset Fields)
    $("#addNewTypeBtn").click(function () {
        $("#asset-type")[0].reset();
        $("#actionType").val("add"); // Set action type to "add"
        $("#assetTypeId").val(""); // Clear asset type ID
        $("#btnSubmit").text("Add Asset Type"); // Update button text
        $('#addNewType').modal('show'); // Show the modal
    });

    // Open the modal for "Edit"
    $('#assetTypeTable').on('click', '.edit-btn', function () {
        const id = $(this).data('id');

        // Fetch the data for the selected asset type
        $.ajax({
            url: `/asset-types/${id}/edit`, // Laravel route to fetch the asset type
            type: 'GET',
            success: function (response) {
                const assetType = response.assetType; // Adjust key based on response structure
                $("#name").val(assetType.name); // Populate name field
                $("#actionType").val("edit"); // Set action type to "edit"
                $("#assetTypeId").val(assetType.id); // Set the ID
                $("#btnSubmit").text("Update Asset Type"); // Update button text
                $('#addNewType').modal('show'); // Show the modal
            },
            error: function (xhr) {
                console.log(xhr);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Failed to fetch asset type data.',
                });
            },
        });
    });

    // Handle form submission (Add or Edit)
    $("#asset-type").on("submit", function (e) {
        e.preventDefault();

        const actionType = $("#actionType").val(); // Determine action
        const id = $("#assetTypeId").val();
        const formData = $(this).serialize();
        const url = actionType === "edit" ? `/asset-types/${id}` : "{{ route('Assets.type') }}";
        const method = actionType === "edit" ? "PUT" : "POST";

        $("#btnSubmit").prop("disabled", true);

        $.ajax({
            url: url,
            type: method,
            data: formData,
            success: function (response) {
                Swal.fire({
                    icon: 'success',
                    title: actionType === "edit" ? 'Updated!' : 'Added!',
                    text: response.message,
                }).then(() => {
                    $('#addNewType').modal('hide'); // Hide modal
                    $("#asset-type")[0].reset(); // Reset form
                    $("#btnSubmit").prop("disabled", false);
                    refreshAssetTypeTable(); // Reload the table
                    $('#assetTypeTable').DataTable().ajax.reload(); // Reload the DataTable
                });
                $('#assetTypeTable').DataTable().ajax.reload(null,
                false);
            },
            error: function (xhr) {
                $("#btnSubmit").prop("disabled", false);
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    if (errors && errors.name) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Validation Error!',
                            text: errors.name[0],
                        });
                        $("#nameError").text(errors.name[0]); // Show error on form
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong.',
                    });
                }
            },
        });
    });
});

$(document).ready(function () {
    const assetTypeTable = $('#assetTypeTable').DataTable({
        processing: true,
        serverSide: false, // Set to true if fetching large data from the server
        ajax: {
            url: '/asset-types-data', // Replace with your route
            type: 'GET',
        },
        columns: [
            { 
            data: null, // Use null to indicate that the data is derived
            name: 'serial',
            render: function (data, type, row, meta) {
                return meta.row + 1; // meta.row provides the row index
            }
        },            { data: 'name', name: 'name' },
            { data: 'created_by', name: 'created_by' },
            { data: 'created_date', name: 'created_date' },
            { data: 'updated_by', name: 'updated_by' },
            { data: 'updated_date', name: 'updated_date' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });
    // Handle Delete Button Click
    $('#assetTypeTable').on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {            $.ajax({
                url: `/assets-types/${id}/delete`,
                type: 'DELETE',
                success: function (response) {
                    Swal.fire({
                                    icon: 'success',
                                    title:'Deleted!',
                                    text: response.message,
                                });
                    assetTypeTable.ajax.reload(); // Refresh table
                },
                error: function (xhr) {
                    alert('Error deleting asset type');
                },
            });
        }
    });
});
});


$(document).ready(function () {
    const equipmentTypeTable = $('#equipmentTypeTable').DataTable({
        processing: true,
        serverSide: false, // Set to true if fetching large data from the server
        ajax: {
            url: '/equipment-types-data', // Replace with your route
            type: 'GET',
        },
        columns: [
            { 
            data: null, // Use null to indicate that the data is derived
            name: 'serial',
            render: function (data, type, row, meta) {
                return meta.row + 1; // meta.row provides the row index
            }
        },            { data: 'name', name: 'name' },
            { data: 'created_by', name: 'created_by' },
            { data: 'created_date', name: 'created_date' },
            { data: 'updated_by', name: 'updated_by' },
            { data: 'updated_date', name: 'updated_date' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });
    // Handle Delete Button Click
    $('#equipmentTypeTable').on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        console.log(id);
        Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {           
             $.ajax({
                url: `/equipment-types/${id}/delete`,
                type: 'DELETE',
                success: function (response) {
                    Swal.fire({
                                    icon: 'success',
                                    title:'Deleted!',
                                    text: response.message,
                                });
                                equipmentTypeTable.ajax.reload(); // Refresh table
                },
                error: function (xhr) {
                    alert('Error deleting asset type');
                },
            });
        }
    });
});
});
        </script>
        <script>
            $(document).ready(function() {
                $("#addasset").submit(function(event) {
                    event.preventDefault(); // Prevent the default form submission

                    // Prepare the form data
                    var form = $("#addasset")[0];
                    var formData = new FormData(form);

                    $("#btnSubmit").prop("disabled",true);
                    // Add _method field for PUT requests
                    const assetId = $('#assetId').val();
                    if (assetId) {
                        formData.append('_method', 'PUT'); // Laravel requires this for PUT
                    }

                    const url = assetId ? `/assets/${assetId}` : '{{ route('new.assets') }}';
                    const method = assetId ? 'POST' : 'POST'; // Always use POST for compatibility

                    $.ajax({
                        url: url, // Laravel route
                        type: method,
                        data: formData,
                        processData: false, // Prevent jQuery from automatically processing the FormData
                        contentType: false, // Prevent jQuery from setting contentType (it needs to be multipart/form-data)
                        success: function(response) {
                            // Hide modal and reload DataTable
                            $('#addNewAsset').modal('hide');
                            $('#assetTable').DataTable().ajax.reload(null,
                                false); // Reload without resetting pagination
                            // Show assignment form if applicable
                            if (response.redirect_to_assignment) {
                                $('#asset_id').val(response.asset_id);
                                $('#department_id').val(response.department_id);
                                $('#position_id').val(response.position_id);
                                $('#staff_id').val(response.staff_id);
                                $('#employee_id').val(response.employee_id);
                                $('#assigning_date').val(response.assigning_date);
                                $('#review_date').val(response.review_date);
                                $('#usage_purpose').val(response.usage_purpose);
                            }
                            if (!response.redirect_to_assignment) {
                                Swal.fire({
                                    icon: 'success',
                                    title: assetId ? 'Updated!' : 'Added!',
                                    text: response.message,
                                });
                            }

                            $('#addNewAsset').modal('hide');

                            $("#btnSubmit").prop("disabled",false);

                            $('#addasset')[0].reset(); // Reset the form

                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;

                                // Display validation errors
                                if (errors.asset_name) {
                                    $('#nameError').text(errors.asset_name[
                                        0]); // Example error field
                                }
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: xhr.responseJSON.message || 'An error occurred.',
                                });
                            }

                            console.log(xhr);
                            $("#btnSubmit").prop("disabled", false);
                        }
                    });
                });
            });

                // Reset form and clear errors when modal is closed
    $('#addNewAsset').on('hidden.bs.modal', function () {
        $('#addEditModalTitle').text('Add New Asset');
        $('#addasset')[0].reset(); // Reset form fields
        $('#asset_id').val(''); // Clear the comment ID field
        $('.text-danger').text(''); // Clear validation error messages
        $("#btnSubmit").prop("disabled", false); // Re-enable submit button
    });
    $('#allocateStaff').on('hidden.bs.modal', function () {
        $('#assignAssetForm')[0].reset(); // Reset form fields
        $('#asset_id').val(''); // Clear the comment ID field
        $('.text-danger').text(''); // Clear validation error messages
        $("#btnsub").prop("disabled", false); // Re-enable submit button
    });
        </script>

        <script>
            $(document).ready(function() {
                $("#assignAssetForm").submit(function(event) {
                    event.preventDefault(); // Prevent form from refreshing the page

                    var form = $("#assignAssetForm")[0];
                    var formData = new FormData(form); // Use FormData to capture all fields, including files
                    $("#btnSubmit").prop("disabled", true);

                    $.ajax({
                        url: "{{ route('assign.asset') }}", // Laravel route
                        type: "POST",
                        data: formData,
                        processData: false, // Prevent jQuery from processing the data
                        contentType: false, // Use content type set by FormData
                        success: function(response) {
                            console.log(response.message);
                            $('#allocateStaff').modal('hide'); // Hide modal
                            $("#btnSubmit").prop("disabled", false);
                            $('#assetTable').DataTable().ajax.reload(null,
                                false); // Reload without resetting pagination
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                            });

                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                // Handle validation errors
                                const errors = xhr.responseJSON.errors;
                                console.log(errors); // Log errors to the console
                                // Optionally display errors on the form
                            } else {
                                console.error("Error: " + xhr.responseText); // Log other errors
                            }
                            $("#btnSubmit").prop("disabled", false);
                        }
                    });
                });
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#assetTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('asset.assignments.data') }}",
                    columns: [       
                         { 
            data: null,
            orderable: false,
            searchable: false,
            render: function (data, type, row, meta) {
                return meta.row + 1;
            }
        },
                        {
                            data: 'asset_id',
                            name: 'asset_id',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_type',
                            name: 'asset_type',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_name',
                            name: 'asset_name',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'brand',
                            name: 'brand',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'model',
                            name: 'model',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'serial_number',
                            name: 'serial_number',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'details',
                            name: 'details',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_date',
                            name: 'purchase_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'warranty_expiry_date',
                            name: 'warranty_expiry_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'purchase_cost',
                            name: 'purchase_cost',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'condition',
                            name: 'condition',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'current_location',
                            name: 'current_location',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'authorised_by',
                            name: 'authorised_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'order_by',
                            name: 'order_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'receive_by',
                            name: 'receive_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'department_acc',
                            name: 'department',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'position',
                            name: 'position',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'staff_id',
                            name: 'employee',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'documentD',
                            name: 'documentD',
                            render: function(data, type, row) {
                                if (row.department_acc && data && data !== 'N/A') {
                                    return `
                          <div class="btn-group btn-group-sm" role="group">
                              <button class="greenBtn w-45px viewDocument" data-url="${data}">View</button>
                              <button class="editBtn w-45px editDocument" data-id="${row.id}">Edit</button>
                              <button class="deleteBtn w-45px deleteDocument" data-id="${row.id}">Delete</button>
                          </div>`;
                                } else if (row.department_acc) {
                                    return `<button class="blueBtn rounded uploadDocument" data-id="${row.id}">Upload</button>`;
                                }
                                else {
                                  return ''; // Return empty string if employee data is null
                               }
                            },
                            defaultContent: '',
                        },
                        {
                            data: 'asset_status',
                            name: 'asset_status',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'assigned_by',
                            name: 'assigned_by',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'department',
                            name: 'department',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'position',
                            name: 'position',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'employee',
                            name: 'employee',
                            defaultContent: 'N/A'
                        },

                        {
                            data: 'documentE',
                            name: 'documentE',
                            render: function(data, type, row) {
                                if (row.employee && data && data !== 'N/A') {
        return `
            <div class="btn-group btn-group-sm" role="group">
            <button class="greenBtn w-45px viewDocument" data-url="${data}">View</button>
            <button class="editBtn w-45px editDocumentE" data-id="${row.id}">Edit</button>
            <button class="deleteBtn w-45px deleteDocumentE" data-id="${row.id}">Delete</button>
            </div>`;
    } else if (row.employee) {
        return `<button class="blueBtn rounded uploadDocumentE" data-id="${row.id}">Upload</button>`;
    } else {
        return ''; // Return empty string if employee data is null
    }
                            },
                            defaultContent: '',
                        },
                        // { data: 'documentE', name: 'document', defaultContent: `<button class="blueBtn rounded">Upload</button>` },
                        {
                            data: 'assignment_date',
                            name: 'assignment_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'review_date',
                            name: 'review_date',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'usage_purpose',
                            name: 'usage_purpose',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'asset_location',
                            name: 'asset_location',
                            defaultContent: 'N/A'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            render: function(data, type, row) {
                                // Check if the asset is assigned
                                if (row.is_assigned) {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="darkbluebg text-white border-0 w-65px" data-bs-toggle="modal" data-bs-target="#UnassignStaff">Unassign</button>
                    <button class="deleteBtn deleteasset rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
                                } else {
                                    return `
                <div class="btn-group btn-group-sm" role="group">
                    <button class="editBtn editasset rounded-start w-45px" data-id="${row.id}">Edit</button>
                    <button class="darkbluebg text-white border-0 w-65px" data-bs-toggle="modal" data-bs-target="#allocateStaff" id="assignToStaff">Assign</button>
                    <button class="deleteBtn deleteasset rounded-end w-45px" data-id="${row.id}">Delete</button>
                </div>`;
                                }
                            },
                            defaultContent: ''
                        }
                    ]
                });
                var table = $('#assetTable').DataTable();

                $('#search-input').on('keyup', function() {
                    table.search(this.value).draw();
                });
            });



            $(document).on('click', '.editasset', function() {
                const assetId = $(this).data('id'); // Get the asset ID from the button

                // Update modal title
                $('#addEditModalTitle').text('Edit Asset');

                // Fetch asset details
                $.ajax({
                    url: `/assets/${assetId}`, // Adjust this URL as per your routes
                    type: 'GET',
                    success: function(response) {
                        // Populate form fields
                        $('#assetId').val(response.id);
                        $('select[name="asset_type"]').val(response.asset_type).trigger(
                            'change'); // Use trigger for Select2
                        $('input[name="asset"]').val(response.asset_id);
                        $('input[name="asset_name"]').val(response.asset_name);
                        $('input[name="brand"]').val(response.brand);
                        $('input[name="model"]').val(response.model);
                        $('input[name="serial_number"]').val(response.serial_number);
                        $('textarea[name="details"]').val(response.details);
                        $('input[name="purchase_date"]').val(response.purchase_date);
                        $('input[name="warranty_expiry_date"]').val(response.warranty_expiry_date);
                        $('input[name="purchase_cost"]').val(response.purchase_cost);
                        $('input[name="condition"]').val(response.condition);
                        $('select[name="current_location"]').val(response.current_location).trigger(
                            'change');
                        $('select[name="authorised_by"]').val(response.authorised_by).trigger('change');
                        $('select[name="order_by"]').val(response.order_by).trigger('change');
                        $('select[name="receive_by"]').val(response.receive_by).trigger('change');
                        // $(`input[name="allocate_now"][value="${response.allocate_now}"]`).prop('checked',
                        //     true);
                    },
                    error: function(xhr) {
                        console.error('Error fetching asset details:', xhr);
                    }
                });

                // Open the modal
                $('#addNewAsset').modal('show');
            });

            $(document).on('click', '.nextButtonasset', function () {
    const assetId = $('#assetId').val(); // Ensure you have asset ID in a hidden input field.

    // Fetch and populate data for the next modal
    $.ajax({
        url: `/assets/${assetId}`, // Your route for fetching asset data
        type: 'GET',
        success: function (response) {
            // Populate fields in #allocateStaff modal
            $('#asset_id').val(response.id);
            $('select[name="department_id"]').val(response.department_id).trigger('change');
            $('select[name="position_id"]').val(response.position_id).trigger('change');
            $('select[name="staff_id"]').val(response.staff_id).trigger('change');
            $('input[name="assigning_date"]').val(response.assigning_date);
            $('input[name="review_date"]').val(response.review_date);
            $('input[name="usage_purpose"]').val(response.usage_purpose);
        },
        error: function (xhr) {
            console.error('Error fetching asset details:', xhr);
        },
    });

    // Open the next modal
    $('#allocateStaff').modal('show');
});
            // $('#addNewAsset').on('show.bs.modal', function(event) {
            //     const button = $(event.relatedTarget); // Button that triggered the modal

            //     if (button.hasClass('addNewBtn')) { // If "Add New Asset" button is clicked
            //         $('#addEditModalTitle').text('Add New Asset');
            //         $('#addasset')[0].reset(); // Reset the form
            //         $('#assetId').val(''); // Clear the asset ID
            //     }
            // });

            $('#assetTable').on('click', '.deleteasset', function() {
                const assetId = $(this).data('id'); // Get the asset ID from the button's data-id attribute

                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                    $.ajax({
                        url: `/assets/${assetId}`, // Your API endpoint for deleting assets
                        type: 'DELETE',
                        success: function(response) {
                            // alert(response.message); // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                            });
                            $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                        },
                        error: function(xhr) {
                            alert('Error: Unable to delete the asset.');
                        }
                    });
                }
            });

            });

            $(document).ready(function() {
                // Handle Unassign button click
                $('#assetTable').on('click', 'button[data-bs-target="#UnassignStaff"]', function() {
                    // Get the row data from DataTable
                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

                    // Populate the modal fields with the row data
                    $('#UnassignStaff').find('input[name="asset_name"]').val(rowData.asset_name);
                    $('#UnassignStaff').find('input[name="returned_from"]').val(rowData.employee);
                    $('#UnassignStaff').find('input[name="asset_id"]').val(rowData.id);
                    // Open the modal (Bootstrap automatically handles this via data-bs-target)
                });

                // Handle Assign button click
                $('#assetTable').on('click', 'button#assignToStaff', function() {
                    // Get the row data from DataTable
                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

                    // Populate the Assign modal fields with the row data
                    $('#allocateStaff').find('input[name="asset_name"]').val(rowData.asset_name);
                    $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id);

                    // Open the modal (Bootstrap automatically handles this via data-bs-target)
                });
            });

            
            $(document).ready(function() {
                // Handle Unassign button click
                $('#assetTable').on('click', '.editasset', function() {
                    // Get the row data from DataTable
                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

                    // Populate the modal fields with the row data
                    $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id);
                    $('#allocateStaff').find('select[name="department_id"]').val(rowData.department);
                    $('#allocateStaff').find('input[name="position_id"]').val(rowData.asset_name);
                    // Open the modal (Bootstrap automatically handles this via data-bs-target)
                });

                // Handle Assign button click
                $('#assetTable').on('click', 'button#allocateStaff', function() {
                    // Get the row data from DataTable
                    const rowData = $('#assetTable').DataTable().row($(this).closest('tr')).data();

                    // Populate the Assign modal fields with the row data
                    $('#allocateStaff').find('select[name="department_id"]').val(rowData.department);
                    $('#allocateStaff').find('input[name="asset_id"]').val(rowData.id);

                    // Open the modal (Bootstrap automatically handles this via data-bs-target)
                });
            });



            $('#returnsubmit').on('click', function() {
                const formData = new FormData($('#returnForm')[0]);
                $("#returnsubmit").prop("disabled", true);

                $.ajax({
                    url: '/return-Form',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $("#returnsubmit").prop("disabled", false)
                        Swal.fire({
                            icon: 'success',
                            title: 'Assigned!',
                            text: response.message,
                        });
                        $("#returnsubmit").prop("disabled", false);

                        // alert('Document Unassigne successfully!');
                        $('#UnassignStaff').modal('hide');
                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                      $("#returnsubmit").prop("disabled", false);
                    },
                });
            });
            // $(document).on('click', '.editDocuments', function () {
            //     const id = $(this).data('id');
            //     console.log('Edit document for ID:', id);
            // });
            $(document).on('click', '.editDocumentE', function() {
                const id = $(this).data('id');
                $('#documentIdE').val(id);
                console.log('Edit document for ID:', id);
                $('#editDocumentModalE').modal('show');
            });

            $('#saveDocumentE').on('click', function() {
                const formData = new FormData($('#editDocumentFormE')[0]);

                $.ajax({
                    url: '/edit-documentE',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        // alert('Document updated successfully!');
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: response.message,
                        });
                        $('#editDocumentModal').modal('hide');
                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });
            $(document).on('click', '.deleteDocumentE', function() {
                const id = $(this).data('id');
                console.log('Delete document for ID:', id);

                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform the delete operation via AJAX
                        $.ajax({
                            url: `/asset-assignment/${id}/delete-documentE`, // Backend route for deleting the document
                            type: 'DELETE',
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                });
                                $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'There was an error deleting the document.',
                                });
                            },
                        });
                    }
                });
            });

            $(document).on('click', '.uploadDocumentE', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);

                // Set the assignment ID in the hidden input
                $('#uploadDocumentIdE').val(id);

                // Show the modal
                $('#uploadDocumentModalE').modal('show');
            });

            // Handle the file upload form submission
            $('#uploadDocumentButtonE').on('click', function() {
                const formData = new FormData($('#uploadDocumentFormE')[0]);

                $.ajax({
                    url: '/upload-documentE', // Backend route for upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#uploadDocumentModalE').modal('hide');

                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded!',
                            text: response.message,
                        });
                        $('#assetTable').DataTable().ajax.reload(); // Reload the DataTable
                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });


            $(document).on('click', '.viewDocument', function() {
                const url = $(this).data('url');
                $('#documentImage').attr('src', url);
                $('#documentModal').modal('show');
            });

            $(document).on('click', '.editDocument', function() {
                const id = $(this).data('id');
                $('#documentId').val(id); // Populate the modal form with the document ID
                $('#editDocumentModal').modal('show');
            });
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            // Save updated document
            $('#saveDocument').on('click', function() {
                const formData = new FormData($('#editDocumentForm')[0]);

                $.ajax({
                    url: '/edit-document', // Backend route for editing
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#editDocumentModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'updated!',
                            text: response.message,
                        });
                        $('#assetTable').DataTable().ajax.reload();
                        // location.reload(); // Optionally refresh the table
                    },
                    error: function(xhr) {
                        alert('Error updating the document.');
                    },
                });
            });

            // $(document).on('click', '.deleteDocument', function () {
            //     const id = $(this).data('id');
            //     console.log('Edit document for ID:', id);

            //     if (confirm('Are you sure you want to delete this document?')) {
            //         $.ajax({
            //             url: `/asset-assignment/${id}/delete-document`,
            //             type: 'DELETE',
            //             success: function (response) {
            //                 alert(response.message);
            //                 $('#assetTable').DataTable().ajax.reload();

            //                 // location.reload(); // Refresh the table after deletion
            //             },
            //             error: function (xhr) {
            //                 alert('Error deleting the document.');
            //             },
            //         });
            //     }
            // });
            $(document).on('click', '.deleteDocument', function() {
                const id = $(this).data('id');
                console.log('Delete document for ID:', id);

                // Use Swal for confirmation
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you really want to delete this document? This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/asset-assignment/${id}/delete-document`,
                            type: 'DELETE',
                            success: function(response) {
                                // Show success popup
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message,
                                });

                                // Reload the DataTable
                                $('#assetTable').DataTable().ajax.reload();
                            },
                            error: function(xhr) {
                                // Show error popup
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Failed to delete the document. Please try again.',
                                });
                            },
                        });
                    }
                });
            });
            </script>

            <script>
            $(document).on('click', '.uploadDocument', function() {
                const id = $(this).data('id');
                console.log('Upload document for ID:', id);

                // Set the assignment ID in the hidden input
                $('#uploadDocumentId').val(id);

                // Show the modal
                $('#uploadDocumentModal').modal('show');
            });

            // Handle the file upload form submission
            $('#uploadDocumentButton').on('click', function() {
                const formData = new FormData($('#uploadDocumentForm')[0]);

                $.ajax({
                    url: '/upload-document', // Backend route for upload
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Uploaded!',
                            text: response.message,
                        });
                        // alert('Document uploaded successfully!');
                        $('#uploadDocumentModal').modal('hide');
                        $('#assetTable').DataTable().ajax.reload();

                    },
                    error: function(xhr) {
                        alert('Error uploading the document.');
                    },
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const assetTypeDropdown = document.querySelector('select[name="asset_type"]');
                const assetIdInput = document.querySelector('input[name="asset"]');

                assetTypeDropdown.addEventListener('change', function() {
                    const assetType = assetTypeDropdown.value;

                    if (assetType) {
                        // Make an AJAX request to fetch the next asset ID
                        fetch(`/get-next-asset-id/${assetType}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.nextAssetId) {
                                    // Update the input field with the next asset ID
                                    assetIdInput.value = data.nextAssetId;
                                }
                            })
                            .catch(error => console.error('Error fetching asset ID:', error));
                    } else {
                        assetIdInput.value = ''; // Clear input if no asset type is selected
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function () {
    const equipmentTypeDropdown = document.querySelector('select[name="equipment_type"]');
    const equipmentIdInput = document.querySelector('input[name="equipment"]');

    equipmentTypeDropdown.addEventListener('change', function () {
        const equipmentType = equipmentTypeDropdown.value;

        if (equipmentType) {
            // Make an AJAX request to fetch the next equipment ID
            fetch(`/get-next-equipment-id/${equipmentType}`)
                .then(response => response.json())
                .then(data => {
                    if (data.nextEquipmentId) {
                        // Update the input field with the next equipment ID
                        equipmentIdInput.value = data.nextEquipmentId;
                    }
                })
                .catch(error => console.error('Error fetching equipment ID:', error));
        } else {
            equipmentIdInput.value = ''; // Clear input if no equipment type is selected
        }
    });
});
        </script>
    @endpush


</x-default-layout>
