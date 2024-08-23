<?php if (isset($component)) { $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e = $attributes; } ?>
<?php $component = App\View\Components\DefaultLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('default-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(App\View\Components\DefaultLayout::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <?php $__env->startSection('title'); ?>
        User Module
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">User Module</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-6 mt-4 d-flex pe-2">
            <label class="w-150px">First Name</label>
            <input type="input" class=" input rounded h-25px" placeholder="">
        </div>
        <div class="col-lg-3 col-sm-6 mt-4 d-flex  pe-0">
            <label class="w-150px">Last Name</label>
            <input type="input" placeholder="" class="input rounded h-25px" id="input4">
        </div>
        <div class="col mt-4  d-flex">
            <label class="w-125px">Department</label>

            <select class="input rounded h-25px">

                <option value="" disabled="" selected="">Select</option>
                <option>Finance</option>
                <option>HR</option>
                <option>Management</option>
                <option>Operations</option>
            </select>
        </div>
        <div class="col mt-4  d-flex">
            <label class="w-75px">Privilege</label>

            <select class="input rounded h-25px">
                <option value="" selected="">All</option>
            </select>
        </div>
        <div class="col-1 mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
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
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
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
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Picture</th>
                    <th class="text-center align-middle text-nowrap px-5">Full Name</th>
                    <th class="text-center align-middle text-nowrap px-5">Base</th>
                    <th class="text-center align-middle text-nowrap px-5">User Role</th>
                    <th class="text-center align-middle text-nowrap px-5">Department</th>
                    <th class="text-center align-middle text-nowrap px-5">Position</th>
                    <th class="text-center align-middle text-nowrap px-5">Modules</th>
                </tr>
            </thead>
            <tbody>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter Rause</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John Albert</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora Lens</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter Rause</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John Albert</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora Lens</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>1</td>
                    <td><img src="assets/media/avatars/300-19.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Peter Rause</td>
                    <td>MUC</td>
                    <td class="text-start">User</td>
                    <td class="text-start">Finance</td>
                    <td class="text-start">Head of Finance
                    </td>
                    <td><span class="badge badge-primary rounded-pill">12</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>2</td>
                    <td><img src="assets/media/avatars/300-15.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">John Albert</td>
                    <td>HDQ</td>
                    <td class="text-start">Admin</td>
                    <td class="text-start">Management</td>
                    <td class="text-start">CEO
                    </td>
                    <td><span class="badge badge-primary rounded-pill">19</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Licenses Approval </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                    Flight Numbers </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
                <tr class="toggleRow">
                    <td>3</td>
                    <td><img src="assets/media/avatars/300-10.jpg" height="35px" alt="Donald Image"></td>
                    <td class="text-start">Adaora Lens</td>
                    <td>FRA</td>
                    <td class="text-start">Department Admin</td>
                    <td class="text-start">HR</td>
                    <td class="text-start">HR Assistant
                    </td>
                    <td><span class="badge badge-primary rounded-pill">11</span></td>
                </tr>
                <tr>
                    <td colspan="8" class="p-0 ">
                        <div class="data-table table-responsive align-top toggleTable">
                            <table class="table tableStandard table-striped table-sm table-primary mb-0 align-top">
                                <thead class="">
                                    <tr>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Modules
                                        </th>
                                        <th nowrap="nowrap" class="px-5" colspan="1">Permissions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Organisation </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   User Admin </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Edit </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-4">
                                                    Flights</label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex ps-3">
                                                <input type="checkbox" class="h-15px w-15px">
                                                <label class="bg-transparent fs-5 mt-2 ps-2">
                                                   Delay codes </label>

                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex ps-3 justify-content-end">
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Delete </label>
                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        Create </label>

                                                </div>
                                                <div class="w-100px d-flex">
                                                    <input type="checkbox" class="h-15px w-15px">
                                                    <label class="bg-transparent fs-5 mt-2">
                                                        View </label>

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </td>

                </tr>
            </tbody>
        </table>
    </div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $attributes = $__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__attributesOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e)): ?>
<?php $component = $__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e; ?>
<?php unset($__componentOriginal1c2e2f4f77e507b499e79defc0d48b7e); ?>
<?php endif; ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\user-management\user-modules\index.blade.php ENDPATH**/ ?>