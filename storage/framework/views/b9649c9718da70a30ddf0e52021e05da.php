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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    <?php $__env->startSection('title'); ?>

    <?php $__env->stopSection(); ?>

    <button type="button" class="submitButton submitButton-red">Delete</button>
    <h2>Found Flights 18</h2>
    <div class="row mt-2 mb-4">
        <div class="col ms-0 searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
            </div>
        </div>
        <div class="col-sm-5 mt-1 m-t-1">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </button>
                <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                            Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                            PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Filters
                    </button>
                    <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                        <div class="px-7 py-5">
                            <div class="fs-4 text-dark fw-bold">Filter Options</div>
                        </div>
                        <div class="separator border-gray-200"></div>
                        <div class="px-7 py-5">
                            <section class="mb-10">
                                <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                <div class="d-flex flex-column flex-wrap fw-semibold">
                                    <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">
                                        <option selected="" value="Y">Online</option>
                                        <option value="N">Offline</option>&gt;
                                    </select>
                                </div>
                            </section>

                            <div class="d-flex justify-content-end">
                                <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="data-table table-responsive  ">
        <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_aircraft">
            <thead class="text-center">
                <tr>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flight</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Sector</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Aircraft</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Departure</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Arrival</th>
                    <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Message</th>
                    <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX BKD</th>
                    <th colspan="3" class="px-5 align-middle" nowrap="nowrap">PAX ACT</th>



                </tr>
                <tr>
                    <th nowrap="nowrap">C</th>
                    <th nowrap="nowrap">Y</th>
                    <th nowrap="nowrap">INF</th>
                    <th nowrap="nowrap">C</th>
                    <th nowrap="nowrap">Y</th>
                    <th nowrap="nowrap">INF</th>

                </tr>
            </thead>
            <tbody>

                <tr>
                    <td class="text-nowrap">1</td>
                    <td class="text-nowrap">AZ-407</td>
                    <td class="text-nowrap">FRA-FCO</td>
                    <td class="text-nowrap">EI-INE</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">7</span></span>
                            <span class="py-1 w-50px label bg-color-green">MVT D<span class="py-1 label rounded bg-color-grayDark">5</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                            <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                            <span class="py-1 w-50px label bg-color-pink">PTM<span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-green">CPM</span>
                            <span class="py-1 w-50px label bg-color-red">LDM</span>
                            <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                        </div>
                    </td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">170</td>
                    <td class="text-nowrap"></td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">163</td>
                    <td class="text-nowrap">3</td>

                </tr>

                <tr>
                    <td class="text-nowrap">2</td>
                    <td class="text-nowrap">AZ-407</td>
                    <td class="text-nowrap">FRA-FCO</td>
                    <td class="text-nowrap">EI-INE</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">7</span></span>
                            <span class="py-1 w-50px label bg-color-green">MVT D<span class="py-1 label rounded bg-color-grayDark">5</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                            <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                            <span class="py-1 w-50px label bg-color-pink">PTM<span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-green">CPM</span>
                            <span class="py-1 w-50px label bg-color-red">LDM</span>
                            <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                        </div>
                    </td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">170</td>
                    <td class="text-nowrap"></td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">163</td>
                    <td class="text-nowrap">3</td>

                </tr>

                <tr>
                    <td class="text-nowrap">3</td>
                    <td class="text-nowrap">AZ-407</td>
                    <td class="text-nowrap">FRA-FCO</td>
                    <td class="text-nowrap">EI-INE</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">7</span></span>
                            <span class="py-1 w-50px label bg-color-green">MVT D<span class="py-1 label rounded bg-color-grayDark">5</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                            <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                            <span class="py-1 w-50px label bg-color-pink">PTM<span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-green">CPM</span>
                            <span class="py-1 w-50px label bg-color-red">LDM</span>
                            <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                        </div>
                    </td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">170</td>
                    <td class="text-nowrap"></td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">163</td>
                    <td class="text-nowrap">3</td>

                </tr>

                <tr>
                    <td class="text-nowrap">4</td>
                    <td class="text-nowrap">AZ-407</td>
                    <td class="text-nowrap">FRA-FCO</td>
                    <td class="text-nowrap">EI-INE</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">7</span></span>
                            <span class="py-1 w-50px label bg-color-green">MVT D<span class="py-1 label rounded bg-color-grayDark">5</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                            <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                            <span class="py-1 w-50px label bg-color-pink">PTM<span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-green">CPM</span>
                            <span class="py-1 w-50px label bg-color-red">LDM</span>
                            <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                        </div>
                    </td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">170</td>
                    <td class="text-nowrap"></td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">163</td>
                    <td class="text-nowrap">3</td>

                </tr>

                <tr>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">AZ-407</td>
                    <td class="text-nowrap">FRA-FCO</td>
                    <td class="text-nowrap">EI-INE</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">STD: 15/Mar/24 17:20 <br>

                        PTD: 15/Mar/24 17:20 <br>

                        ETD: 15/Mar/24 17:20 <br>

                        ATD: 15/Mar/24 17:20 <br>

                        ABN: 15/Mar/24 17:20</td>
                    <td class="text-nowrap">
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">7</span></span>
                            <span class="py-1 w-50px label bg-color-green">MVT D<span class="py-1 label rounded bg-color-grayDark">5</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A</span>
                            <span class="py-1 w-50px label bg-color-yellow">PSM</span>
                            <span class="py-1 w-50px label bg-color-pink">PTM<span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-green">CPM</span>
                            <span class="py-1 w-50px label bg-color-red">LDM</span>
                            <span class="py-1 w-50px label bg-color-grayDark">LDS</span>
                        </div>
                    </td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">170</td>
                    <td class="text-nowrap"></td>
                    <td class="text-nowrap">5</td>
                    <td class="text-nowrap">163</td>
                    <td class="text-nowrap">3</td>

                </tr>
            </tbody>

        </table>
    </div>






    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft_registration\aircraft-show-flight.blade.php ENDPATH**/ ?>