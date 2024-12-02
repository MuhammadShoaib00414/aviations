<x-default-layout>
    @section('title')
        Assets
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Assets</a></li>
            </ul>
        </div>
    </div>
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
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="Staff-Assets"  role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewAsset">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Assets
                </button>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Brand</th>
                            <th class="text-center align-middle text-nowrap px-5">Model</th>
                            <th class="text-center align-middle text-nowrap px-5">Serial Number</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Warranty Expiry Date</th>
                            <th class="text-center align-middle text-nowrap px-5">Purchase Cost/Value</th>
                            <th class="text-center align-middle text-nowrap px-5">Condition </th>
                            <th class="text-center align-middle text-nowrap px-5">Department</th>
                            <th class="text-center align-middle text-nowrap px-5">Accountability</th>
                            <th class="text-center align-middle text-nowrap px-5">Asset Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="text-center"><span
                                    class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 px-2">Active</span>
                            </td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="Equipments"  role="tabpanel">
            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                    data-bs-target="#addNewAsset">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Assets
                </button>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="text-center"><span
                                    class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 px-2">Active</span>
                            </td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                @can('Shifts Edit')
                                    <button class="editBtn rounded-start w-45px">Edit</button>
                                    @endcan
                                    @can('Shifts Delete')
                                    <button class="deleteBtn rounded-end w-45px">Delete</button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="AllAssets"  role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input"  class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th class="text-center align-middle text-nowrap px-5">Status</th>
                            <th class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class=""><span
                                    class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 px-2">Active</span>
                            </td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start">Edit</button>
                                    <button class="deleteBtn rounded-end">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">Alex Norph</td>
                            <td class="">Apple iPhone X</td>
                            <td class="">03154</td>
                            <td class="">IOS</td>
                            <td class=""><span
                                    class="label-red text-light text-center rounded w-75px fs-8 me-2 px-2">Inactive</span></td>
                            <td class="">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn rounded">
                                        Register
                                    </button>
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
                            <label class="w-175px">Asset Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Brand</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Model</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Serial Number</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Purchase Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Warranty Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Purchase Cost</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Condition</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Accountable (Staff)</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewEquipment" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
                            <label class="w-175px">Asset Type</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Brand</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Model</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Serial Number</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Purchase Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Warranty Date</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Purchase Cost</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Condition</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Department</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Accountable (Staff)</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Asset Status</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
