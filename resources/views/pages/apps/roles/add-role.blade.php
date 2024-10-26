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
    </style>
    @section('title')
    Roles & Permissions
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">

            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Roles</a></li>
                <li><a href="#" class="w-225px">Roles & Permissions</a></li>
            </ul>
        </div>
    </div>
    <h2 class="mt-3">
        Roles
    </h2>
    <div class="row">
        <div class="col-1">Name:</div>
        <div class="col-3"><input class="input rounded"></div>

        <button class="submitButton" id="actionBtn">Add Role</button>
    </div>

    <hr>
    <h2 class="mt-3">
        Permissions
    </h2>
    <div class="row mt-2 pe-0">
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
        <div class="col-sm-5 mt-1 pe-0">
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
    <div class="data-table table-responsive">
        <table class="table tableStandard table-striped table-sm mb-0">
            <thead class="">
                <tr>
                    <th nowrap="nowrap" class="px-5" colspan="1">Module
                    </th>
                    <th nowrap="nowrap" class="px-5" colspan="1">Sub-modules
                    </th>
                    <th nowrap="nowrap" class="px-5" colspan="1">Sub-Links
                    </th>
                    <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                    </th>
                </tr>
            </thead>
            <tbody style="display:none">
                {{-- @dd($rolesPermissions); --}}
                @foreach($rolesPermissions as $module)
                    <tr>
                        <!-- Module Name -->
                        <td rowspan="{{ $module->children->count() > 0 ? $module->children->count() : 1 }}"
                            style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:gray">
                            <div class="d-flex justify-content-start ps-4 align-items-center">
                                <div class="w-65px">{{ $module->name }}</div><br>
                                <!-- <input type="checkbox" class="h-15px w-15px pe-2"> -->
                                <!-- <div class="ps-2">Select All</div> -->
                            </div>
                        </td>

                        <!-- Sub-modules (first entry) -->
                        @if($module->children->isNotEmpty())
                            <td rowspan="{{ $module->children->count() }}"
                                style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                               @foreach($module->children as $c_module)
                                <div class="d-flex">
                                    <label class="bg-transparent w-115px">{{ $c_module->name }}</label>
                                     <input type="checkbox" class="h-15px w-15px pe-2">
                                                                        <label class="bg-transparent ps-2">Select All</label>
                                </div>
                                @endforeach
                            </td>
                        @else
                            <td>No Sub-modules</td>
                        @endif

                        <!-- Sub-links -->
                        <td>
                            <div class="d-flex ps-3">
                                <!-- <td>    </td> -->

                            </div>
                        </td>

                        <!-- Permissions for the module -->
                        <td>
                            <div class="d-flex ps-3 justify-content-end">
                                @if($module->permissions->isNotEmpty())
                                    @foreach($module->permissions as $permission)
                                        <div class="w-100px d-flex">
                                            <!-- <input type="checkbox" class="h-15px w-15px"> -->
                                            <!-- <label class="bg-transparent ps-2">{{ $permission->name }}</label> -->
                                        </div>
                                    @endforeach
                                @else
                                    <!-- <div class="w-100px d-flex">No Permissions</div> -->
                                @endif
                            </div>
                        </td>
                    </tr>

                    <!-- Remaining Sub-modules -->
                    @foreach($module->children->slice(1) as $subModule)
                        <tr>
                            <td>
                                <div class="d-flex">
                                    <input type="checkbox" class="h-15px w-15px pe-2">
                                    <label class="bg-transparent w-115px">{{ $subModule->name }}</label>

                                    <!-- <label class="bg-transparent ps-2">Select All</label> -->
                                </div>
                            </td>

                            <!-- Sub-links -->
                            <td>
                                <div class="d-flex ps-3">
                                    @if($subModule->permissions->isNotEmpty())
                                        @foreach($subModule->permissions as $permission)
                                            <div class="w-100px d-flex">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent ps-2">{{ $permission->name }}</label>
                                            </div>
                                        @endforeach
                                    @else
                                        <!-- <div class="w-100px d-flex">No Permissions</div> -->
                                    @endif
                                </div>
                            </td>

                            <!-- Permissions for each sub-module -->
                            <!-- <td>
                                                        <div class="d-flex ">
                                                            @if($subModule->permissions->isNotEmpty())
                                                                @foreach($subModule->permissions as $permission)
                                                                    <div class="w-100px d-flex">
                                                                        <input type="checkbox" class="h-15px w-15px">
                                                                        <label class="bg-transparent ps-2">{{ $permission->rights }}</label>
                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="w-100px d-flex">No Permissions</div>
                                                            @endif
                                                        </div>
                                                    </td> -->
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
            <tbody >
                <tr>
                    <td rowspan="59"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:gray">
                        <div class="d-flex justify-content-start ps-4 align-items-center">
                            <div class="w-65px">Admin</div><br>

                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td rowspan="21"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex">
                            <label class="bg-transparent w-115px">
                                Airline </label>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <label class="bg-transparent ps-2">
                                Select All </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airline Operator </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent ps-2  labelFont mb-0 ps-7">
                                Airline Info </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                Airline Service </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airline Handling Airport </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Services </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                Airline Reports </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airline Setting </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                General </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                SLA </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                FHR </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                FHR Settings </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Licence Approval </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                Approved Staff </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                A/C Type </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                Sub Fleet </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                A/C Registration </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Delay Codes </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flight Numbers </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flight Schedule </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Library </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Contact </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>

                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Master Aircraft Type</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Aircraft Type</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Airports</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Hanling Airport </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Hanling Airlines </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>

                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Staff Location </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                All Airport </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#ededed !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Delay Codes</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Email Notifications</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Delay Diversion </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                FHR </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Type</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Numbers</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="5"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flights</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Live </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Cancelled </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Removed </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Manually Created </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Auto Created </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">


                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="5"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Library</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                List </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Attach </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent ps-2  labelFont mb-0 ps-7">
                                Add Library </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Folder Structure </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Read & Sign </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent ps-2  labelFont mb-0 ps-7">
                                Airline </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="5"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">License Approval</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                List </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airline </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airport </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                GSRM </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Others </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="3"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Modules</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Module List </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Module Map </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Edit Permissions </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Public Holiday</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="5"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Telephone Directory</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airline </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Airport </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Vendor / Suppliers </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Staff</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                All </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">User Admin</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">User Module</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Roles & Permissions</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#aaaaaa">
                        <div class="d-flex justify-content-start ps-4 align-items-center">
                            <div class="w-65px">Finance</div><br>

                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Billing Report</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">

                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="52"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:gray">
                        <div class="d-flex justify-content-start ps-4 align-items-center">
                            <div class="w-65px">HR</div><br>

                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Add New Staff</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">

                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Leave Management</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Entitlements </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Manage </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Leave Requests </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Manage </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#ededed">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Payroll Hours Report</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">

                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Staff List</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                List </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Manage </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7">
                                Upload Staff </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="17"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Staff reports</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Roster &amp; Hours Reports </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                Hours Report
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                Export Roster
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                Staff Allocation Report
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                By Staff
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                Office Duties
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                By Airline
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                By Flight
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 mb-0">
                                By Flight Date
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Expiry Report </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Daily Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                7 Days Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                14 Days Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                30 Days Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                60 Days Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                90 Days Reminder
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Expiry Summary Report </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="11"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Staff Roster</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Roster </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Staff List
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Flights
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Settings
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent fw-bold">
                                Trainigs And Office Duties </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                List
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-6">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Multiple Inputs
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-15">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Create
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Query
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Condition
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Load And Publish </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Staff Turnover</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-7">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                List </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Veiw </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Upload Staff list</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-7">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Upload </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="12"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Departments</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Department </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2">
                                Positions
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2">
                                Organization
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Organization </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Positions </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Leave Hierarchy </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Leave Type </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Public Holiday </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Shifts</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Device Registration</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2">
                                Registered Devices
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2">
                                Pending Devices
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Staff Watch</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Staff Watch</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Add New </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>

                    </td>

                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Organisation</div>
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">My Duties</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">


                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Manage </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="80"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#000000">
                        <div class="d-flex justify-content-start ps-4 align-items-center">
                            <div class="w-65px">OCC</div><br>

                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td rowspan="21"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Comms</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Flights</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                TRC</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                CHECK IN</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                SSR</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                ARR</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                PTS</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                DSR</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                FHR</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                STAFF</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                OCC</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                PIC</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                MVT</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                LDM</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                LIR</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                LDS</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                NOTOC</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                CPM</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                PAL/CAL</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                PSM</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                PTM</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                SOD</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="20"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Tracker</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Flights</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flights Messages</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flight Tracker</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Flights
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Flight Messages
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                PRL
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                PNL
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                MVT
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                LDM
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                LIR
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                CPM
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                CAL
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                PSM
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                PTM
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                LDS
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                NOCTOC
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                ONLOAD
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                OTHS
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                SOD
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                SOD History
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>






                <tr>
                    <td rowspan="4"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#ededed ">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Schedule</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Active</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Draft</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Publish </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Create Schedule</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Upload Schedule</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Upload </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="13"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Flight Watch</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flights</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Departure
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Arrival
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                All
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flight Messages</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Messages Recieved
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Manual Entry
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Create </label>

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Flight Information</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Flight Details
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Staff
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delete </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                MVT</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Departure
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Arrival
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Turnaround Watch</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Turnaround Service</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Turnaround Details</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Monthly Statics</div>
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#ededed !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">OPS Report</div>
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Pax Report</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                List</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-6">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                PAX Report Detail
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-15">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Arrivals
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-15">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Departures
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">PAX Detailed Report</div>
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">PTS Report</div>
                        </div>
                    </td>
                    <td>

                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">Pax Transfer Report</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                List</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                Summary</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">OTP</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                By Station</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Network</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Dashboard
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-11">
                            <label class="bg-transparent ps-2 fs-9 align-middle mb-0">
                                Delayed Flights
                            </label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-15 justify-content-end">
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="2"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:lightgray !important">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">SCM Report</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <input type="checkbox" class="h-15px w-15px">
                            <label class="bg-transparent ps-2 fw-bold">
                                Create</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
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
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Edit </label>
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    Delte </label>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                SCM</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td rowspan="4"
                        style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:#6e6c6c ">
                        <div class="d-flex justify-content-start align-items-center">
                            <div class="w-115px">ULD Reports</div>
                            <input type="checkbox" class="h-15px w-15px pe-2">
                            <div class="ps-2">Select All</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                ULD Movement</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                ULD Stock by type</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View
                                </label>
                            </div>
                            <div class="w-100px d-flex">

                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                ULD Stock by ID</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="d-flex ps-3">
                            <label class="bg-transparent labelFont mb-0 ps-7 fw-bold">
                                ULD Search</label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex ps-3 justify-content-end">
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                                <input type="checkbox" class="h-15px w-15px">
                                <label class="bg-transparent ps-2">
                                    View </label>
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                            <div class="w-100px d-flex">
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
<style>
    .m_title {
        text-transform: capitalize;
    }
</style>
