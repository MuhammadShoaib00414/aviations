<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Roles
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Roles</a></li>
            </ul>
        </div>
    </div>
    <div class="add-button  col-11  col-lg-3  text-md-start my-4">
        <a class="rounded border-0 py-3 px-5 px-lg-4 fw-medium my-3 text-dark bg-gray-200"
            href="{{ url('roles-permissions') }}" target="_blank">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
            Add New Role
        </a>
    </div>
    <div class="row mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch"
                    name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search "
                    fdprocessedid="li852g">
            </div>
        </div>
        <div class="col-sm-5 mt-1 ">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end" fdprocessedid="lihj86">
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
                        data-kt-menu-placement="bottom-end" fdprocessedid="i2p6oo">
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
        <table class="table  dataTable mt-4 tableStandard" id="emailGroupsTable">
            <thead>
                <tr>
                    <th class="text-nowrap px-5 align-middle w-1" rowspan="2">No</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Name</th>
                    <th class="text-nowrap px-5" colspan="2">Created</th>
                    <th class="text-nowrap px-5" colspan="2">Updated</th>
                    <th class="text-nowrap px-5 align-middle" rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th class="text-nowrap px-5">User</th>
                    <th class="text-nowrap px-5">Datetime</th>
                    <th class="text-nowrap px-5">User</th>
                    <th class="text-nowrap px-5">Datetime</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Operations</td>
                    <td>Jane Moris</td>
                    <td class="text-center">2024-07-08 12:26:22</td>
                    <td>Luin Mox</td>
                    <td class="text-center">2024-07-10 12:26:22</td>
                    <td class="  text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start">Edit</button>
                            <button class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Finance</td>
                    <td>Kylie Jenner</td>
                    <td class="text-center">2024-08-23 12:26:22</td>
                    <td>Sharoon Morph Cristian</td>
                    <td class="text-center">2024-08-30 12:26:22</td>
                    <td class="  text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start">Edit</button>
                            <button class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
