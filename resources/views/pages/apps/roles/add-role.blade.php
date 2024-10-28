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
        .sub-module-bg {
            background-color: #d1ecf1; /* Light blue for sub-modules */
        }

        .permission-bg {
            background-color: #cfe2f3; /* Slightly different light blue for permissions */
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
            <thead>
                <tr>
                    <th nowrap="nowrap" class="px-5" colspan="1">Module</th>
                    <th nowrap="nowrap" class="px-5" colspan="1">Sub-modules</th>
                    <th nowrap="nowrap" class="px-5" colspan="1">Permissions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Loop through modules and sub-modules --}}
                @foreach($permissionsByModule as $module => $subModules)
                    @foreach($subModules as $subModule => $permissions)
                        @php
                            $subModuleName = ucwords(str_replace(['/', '-'], ' ', $subModule));
                            $permissionActions = []; 
                        @endphp
                        <tr>
                            <!-- Module Name -->
                            @if ($loop->first) <!-- Only show the module name for the first sub-module -->
                                <td rowspan="{{ count($subModules) }}"
                                    style="border-right:1px solid lightgrey !important;padding-right:0px !important;background-color:gray">
                                    <div class="d-flex justify-content-start ps-4 align-items-center">
                                        <div class="w-65px">{{ ucfirst($module) }}</div>
                                    </div>
                                </td>
                            @endif
    
                            <!-- Sub-module Name -->
                            <td style="background-color: #d1ecf1;"> 
                                <div class="d-flex align-items-center">
                                    <label class="bg-transparent w-115px">{{ $subModuleName }}</label>
                                </div>
                            </td>
    
                            <!-- Permissions and Select All -->
                            <td style="background-color: #cfe2f3;"> <!-- Slightly different light blue for permissions -->
                                <div class="d-flex align-items-center" id="sub-module-{{ $loop->parent->index }}-{{ $loop->index }}">
                                    
                                    <!-- Select All Checkbox -->
                                    <div class="pe-5 me-5">
                                        <input type="checkbox" class="select-all" id="select-all-{{ $loop->parent->index }}-{{ $loop->index }}"
                                               data-target="#sub-module-{{ $loop->parent->index }}-{{ $loop->index }} input[type=checkbox]">
                                        <label class="bg-transparent ps-2" for="select-all-{{ $loop->parent->index }}-{{ $loop->index }}">Select All</label>
                                    </div>
    
                                    <!-- Permission Checkboxes -->
                                    @foreach($permissions as $permission)
                                        @php
                                            $content = explode('.', $permission->name);
                                            $action = ucfirst($content[1] ?? ''); 
                                            $permissionActions[] = $action; 
                                        @endphp
                                        <div class="pe-2 permission-checkbox">
                                            <input type="checkbox" class="permission-checkbox" id="permission-{{ $loop->parent->index }}-{{ $loop->index }}-{{ $loop->iteration }}">
                                            <label class="bg-transparent ps-2" for="permission-{{ $loop->parent->index }}-{{ $loop->index }}-{{ $loop->iteration }}">{{ $action }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>
         
</x-default-layout>
<style>
    .m_title {
        text-transform: capitalize;
    }
</style>


    
<script>
    // jQuery to handle the Select All functionality
    $(document).ready(function() {
        $('.select-all').change(function() {
            const target = $(this).data('target');
            $(target).prop('checked', this.checked);
        });
    });
</script>
