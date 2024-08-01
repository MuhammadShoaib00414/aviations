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
    <?php $__env->startSection('title'); ?>
        Pax Detailed Report
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" class="secondStep w-225px">Pax Detailed Report</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col mt-4 d-flex px-1">
            <label class="w-85px">Airline</label>
            <select class=" w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select Airline</option>
                <option value="airline1">Airline 1</option>
                <option value="airline2">Airline 2</option>
                <option value="airline3">Airline 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-85px">Airport</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-85px">Type</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select Type</option>
                <option value="airline1">Type 1</option>
                <option value="airline2">Type 2</option>
                <option value="airline3">Type 3</option>
            </select>
        </div>

        <div class="col mt-4  d-flex px-1">
            <input class="form-check-input w-15px h-15px mt-1" type="radio">
            <label class="w-90px mt-4 fs-5">Sector</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select Sector</option>
                <option value="airline1">Sector 1</option>
                <option value="airline2">Sector 2</option>
                <option value="airline3">Sector 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <input class="form-check-input w-15px h-15px mt-1" type="radio">
            <label class="w-90px mt-4 fs-5">FLT Number</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select</option>
                <option value="airline1">Flight Number 1</option>
                <option value="airline2">Flight Number 2</option>
                <option value="airline3">Flight Number 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-85px">Transfer</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select Transfer</option>
                <option value="airline1">Transfer 1</option>
                <option value="airline2">Transfer 2</option>
                <option value="airline3">Transfer 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-85px">SSR</label>
            <select class="w-125px input rounded h-25px">
                <option value="" disabled="" selected="">Select SSR</option>
                <option value="airline1">SSR 1</option>
                <option value="airline2">SSR 2</option>
                <option value="airline3">SSR 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <input class="form-check-input w-15px h-15px mt-1" type="radio">
            <label class="w-65px mt-4 fs-5">From</label>
            <input class="input rounded h-25px w-125px" type="date">

        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-85px">To</label>
            <input class="input rounded h-25px w-125px" type="date">

        </div>
        <div class="col mt-4  d-flex px-1">
            <input class="form-check-input w-15px h-15px mt-1" type="radio">
            <label class="w-90px mt-4 fs-5">Month</label>
            <input class="input rounded h-25px w-125px" type="date">

        </div>
        <div class="col mt-4 d-flex px-1">
            <label class="w-85px">Year</label>
            <select class="input rounded w-125px h-25px">
                <option value="" disabled="" selected="">Select Year</option>
                <option value="Year1">Year 1</option>
                <option value="Year2">Year 2</option>
                <option value="Year3">Year 3</option>
            </select>
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-90px">First Name</label>
            <input class="input rounded w-125px h-25px" type="text">
        </div>
        <div class="col mt-4  d-flex px-1">
            <label class="w-90px">Last Name</label>
            <input class="input rounded w-125px h-25px" type="text">

        </div>
        <div class="col-5 mt-1 d-flex px-1 justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
    <div class="row">
        <h4>Add Details</h4>
        <hr class="m-0">
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">SOURCE</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">GENDER</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="text-nowrap">TKT NO</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">CPN</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">GRP</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">PNR</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">FQTV</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">SPML</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">I/B</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">O/B</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="text-nowrap">Code-Share</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">SSR</label>
        </div>
        <div class="col d-flex mt-4">
            <div class="input-group w-25px pe-2">
                <input type="checkbox" autocomplete="off" class="input rounded h-20px w-20px " value="">
            </div>
            <label class="">BAGGAGE</label>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\pax-detailed.blade.php ENDPATH**/ ?>