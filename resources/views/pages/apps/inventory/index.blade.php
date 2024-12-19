<x-default-layout>
    @section('title')
        Inventory
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Assets</a></li>
                <li><a href="#">Inventory</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">
                <h4 class="text-muted">Filter Criteria</h4>
                <hr class="m-0">
                <div class="col mt-4 ">
                    <label class="mb-0">Asset type</label>
                    <select class="input rounded h-25px">

                        <option value="5">Mobile</option>
                        <option value="6">Vehicle</option>
                        <option value="7">Laptop</option>
                    </select>
                </div>

                <div class="col mt-4  ">
                    <label class="mb-0">Department</label>
                    <select class="input  rounded h-25px">
                        <option>Security Services (SEC)</option>
                        <option>Passenger Handling Services (PHS)</option>
                        <option>Head Office (HDQ)</option>
                    </select>
                </div>
                <div class="col mt-4  ">
                    <label class="mb-0">Asset Location</label>
                    <select class="input  rounded h-25px">
                        <option>EDDF | FRA</option>
                        <option>EDDH | HAM</option>
                        <option>EDDL | DUS</option>
                    </select>
                </div>
                <div class="col mt-4  ">
                    <label class="mb-0">Asset Status</label>
                    <select class="input  rounded h-25px">
                        <option>In Use</option>
                        <option>In Stock</option>
                    </select>
                </div>
                <div class="col mt-4 ">
                        <label class="my-0 ms-2">From</label>
                        <input class="datepicker  input  rounded h-25px  ">
                </div>
                <div class="col mt-4   ">
                    <label class="my-0 ms-2">To </label>
                    <input class="datepicker input  rounded h-25px" id="input4">
                </div>
        </div>
        <div class="card-footer p-3 pe-0">
            <div class="col-sm-12 mt-1 ">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4">
                        Reset
                 <i class="fa-refresh  fa-solid"></i>   </button>
                    <button type="submit" class="submitButton h-30px d-flex justify-content-between align-items-center w-95px me-0" >
                        Search <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    </div>
    <div class="row mt-2">
        <div class="col ms-0 searchCol ps-lg-8">
            <div class="d-flex align-items-center position-relative my-1">
                <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 pe-lg-7">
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
</x-default-layout>
