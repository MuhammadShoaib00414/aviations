<x-default-layout>
    @section('title')
        Device Registration
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-225px">Device Registration</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#RegisteredDevices" data-bs-toggle="tab"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active"
                tabindex="-1">Registered Devices
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#PendingDevices" data-bs-toggle="tab" id="airline_info"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                tabindex="-1">
                Pending Devices
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#TemporaryDevices" data-bs-toggle="tab" id="airline_info"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                tabindex="-1">
                Temporary Registered
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" href="#RejectedDevices" data-bs-toggle="tab" id="airline_info"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 "
                tabindex="-1">
                Rejected Devices
                <span class="underline"></span>
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="RegisteredDevices" role="tabpanel">
            @can('Shifts Create')
                <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal"
                        data-bs-target="#addNewDevice">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                        Add New Device
                    </button>

                </div>
            @endcan
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Status</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5">By</th>
                            <th class="text-center align-middle px-5">Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p
                                    class="label-warning-PlnStaff text-light text-center rounded w-55px fs-8 me-2 px-2 h-20px mb-0 lh-lg">
                                    Active</p>
                            </td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start w-45px h-20px"data-bs-toggle="modal"
                                        data-bs-target="#editNewDevice">Edit</button>
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="PendingDevices" role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5">By</th>
                            <th class="text-center align-middle px-5">Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn rounded-start h-20px">
                                        Register
                                    </button>
                                    <button class="deleteBtn rounded-end h-20px">Reject</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">Alex Norph</td>
                            <td class="">Apple iPhone X</td>
                            <td class="">03154</td>
                            <td class="">IOS</td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn rounded-start h-20px">
                                        Register
                                    </button>
                                    <button class="greenBtn h-20px" data-bs-toggle="modal"
                                        data-bs-target="#temporaryRegisterDevice">
                                        Temporary Register
                                    </button>
                                    <button class="deleteBtn rounded-end h-20px">Reject</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="TemporaryDevices" role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Status</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5">By</th>
                            <th class="text-center align-middle px-5">Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p
                                    class="label-warning-PlnStaff text-light text-center rounded w-55px fs-8 me-2 px-2 h-20px mb-0 lh-lg">
                                    Valid</p>
                            </td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="deleteBtn rounded h-20px">
                                        Cancel
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">Alex Norph</td>
                            <td class="">Apple iPhone X</td>
                            <td class="">03154</td>
                            <td class="">IOS</td>
                            <td class="d-flex justify-content-center align-items-center">
                                <p
                                    class="label-red text-light text-center rounded w-55px fs-8 me-2 px-2 h-20px mb-0 lh-lg">
                                    Expired</p>
                            </td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="editBtn rounded-start h-20px"data-bs-toggle="modal"
                                        data-bs-target="#temporaryRegisterDevice">Edit</button>
                                    <button class="deleteBtn rounded-end h-20px">Cancel</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade" id="RejectedDevices" role="tabpanel">
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <input type="text" id="search-input" class="input rounded py-2 w-250px ps-4"
                            placeholder="Search">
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
            <!-- Device Data Table -->
            <div class="data-table table-responsive">
                <table class="table dataTable no-footer mt-4 tableStandard">
                    <thead>
                        <tr>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5 w-1">No</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Staff Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Name</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device ID</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Device Type</th>
                            <th colspan="2" class="text-center align-middle text-nowrap px-5">Updated</th>
                            <th rowspan="2" class="text-center align-middle text-nowrap px-5">Action</th>
                        </tr>
                        <tr>
                            <th class="text-center align-middle px-5">By</th>
                            <th class="text-center align-middle px-5">Datetime</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="">1</td>
                            <td class="">Jane Moris</td>
                            <td class="">Techno Camon 19</td>
                            <td class="">023145</td>
                            <td class="">Android</td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group"> <button
                                        class="greenBtn rounded-start h-20px">
                                        Restore
                                    </button>
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="">2</td>
                            <td class="">Alex Norph</td>
                            <td class="">Apple iPhone X</td>
                            <td class="">03154</td>
                            <td class="">IOS</td>
                            <td class="">Eugenio Manzano</td>
                            <td class="">2024-12-10 13:22</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="blueBtn rounded-start h-20px">
                                        Register
                                    </button>
                                    <button class="deleteBtn rounded-end w-45px h-20px">Delete</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addNewDevice" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add New Device
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Staff</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option> </option>
                                    <option> </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Device Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Device Type</label>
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
    <div class="modal fade" id="editNewDevice" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Edit Device
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Status</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>Active</option>
                                    <option>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Device Name</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Device Type</label>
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
    <div class="modal fade" id="temporaryRegisterDevice" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Temporary Register Device
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">From</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">To</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Reason</label>
                            <div class="input-group">
                                <textarea required="" type="text" autocomplete="off" class="input rounded" value=""></textarea>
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
</x-default-layout>
