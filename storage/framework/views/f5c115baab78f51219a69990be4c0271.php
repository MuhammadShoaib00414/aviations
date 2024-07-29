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

        <?php $__env->stopSection(); ?>

    <button class="submitButton w-150px">Delete Flight Number</button>
<h2 class="mt-2">Found: 5</h2>
    <div class="row exportBtnsRow">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" id="mySearchButtonDeparture" data-kt-docs-table-filter="search" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5 mt-1 mb-2">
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
                        <a class="menu-link px-3" data-kt-export="copy" id="flight_departure_copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="excel" id="flight_departure_excel">Export as
                            Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="csv" id="flight_departure_csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="pdf" id="flight_departure_pdf">Export as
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

    <div class="table-responsive">
        <table class="table dataTable tableStandard border-top" id="" role="grid" aria-describedby="flightMessages_info">
            <thead class="text-center">
                <tr>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">No
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Flight
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Aircraft
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Departure
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Arrival</th>
                    <th class="text-center align-middle px-3 text-nowrap" rowspan="2">Message</th>
                    <th class="text-center align-middle px-3 text-nowrap" colspan="3">PAX BKD</th>
                    <th class="text-center align-middle px-3 text-nowrap" colspan="3">PAX ACT</th>
                <tr>
                    <th class="px-5" nowrap="nowrap">C</th>
                    <th class="px-5" nowrap="nowrap">Y</th>
                    <th class="px-5" nowrap="nowrap">INF</th>
                    <th class="px-5" nowrap="nowrap">C</th>
                    <th class="px-5" nowrap="nowrap">Y</th>
                    <th class="px-5" nowrap="nowrap">INF</th>

                </tr>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>484
                    </td>
                    <td nowrap="nowrap">4Y-404</td>
                    <td>
                        EI-INA
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 12:55</div>
                        <div>PTA: 01/Apr/23 12:55</div>
                        <div>ATA: 01/Apr/23 13:26</div>
                        <div>ABN: 01/Apr/23 13:31</div>
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 15:00</div>
                        <div>PTA: 01/Apr/23 15:00</div>
                        <div>ETA: 01/Apr/23 15:05</div>
                        <div>TDN: 01/Apr/23 15:00</div>
                        <div>ATA: 01/Apr/23 15:06</div>
                    </td>
                    <td >
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-green">MVT D <span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A </span>
                                    <span class="py-1 w-50px label bg-color-yellow">MVT A</span>
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-red">PRL</span>
                                    <span class="py-1 w-50px label bg-color-purple">MVT D</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>2</td>
                    <td>152</td>
                    <td>3</td>

                </tr>
                <tr>
                    <td>484
                    </td>
                    <td nowrap="nowrap">4Y-404</td>
                    <td>
                        EI-INA
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 12:55</div>
                        <div>PTA: 01/Apr/23 12:55</div>
                        <div>ATA: 01/Apr/23 13:26</div>
                        <div>ABN: 01/Apr/23 13:31</div>
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 15:00</div>
                        <div>PTA: 01/Apr/23 15:00</div>
                        <div>ETA: 01/Apr/23 15:05</div>
                        <div>TDN: 01/Apr/23 15:00</div>
                        <div>ATA: 01/Apr/23 15:06</div>
                    </td>
                    <td >
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-green">MVT D <span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A </span>
                                    <span class="py-1 w-50px label bg-color-yellow">MVT A</span>
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-red">PRL</span>
                                    <span class="py-1 w-50px label bg-color-purple">MVT D</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>4</td>
                    <td>130</td>
                    <td>3</td>

                </tr>
                <tr>
                    <td>484
                    </td>
                    <td nowrap="nowrap">4Y-404</td>
                    <td>
                        EI-INA
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 12:55</div>
                        <div>PTA: 01/Apr/23 12:55</div>
                        <div>ATA: 01/Apr/23 13:26</div>
                        <div>ABN: 01/Apr/23 13:31</div>
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 15:00</div>
                        <div>PTA: 01/Apr/23 15:00</div>
                        <div>ETA: 01/Apr/23 15:05</div>
                        <div>TDN: 01/Apr/23 15:00</div>
                        <div>ATA: 01/Apr/23 15:06</div>
                    </td>
                    <td >
                        <div class="d-flex">
                            <span class="py-1 w-50px label bg-color-green">MVT D <span class="py-1 label rounded bg-color-grayDark">2</span></span>
                            <span class="py-1 w-50px label bg-color-blue">MVT A </span>
                                    <span class="py-1 w-50px label bg-color-yellow">MVT A</span>
                                    <span class="py-1 w-50px label bg-color-pink">PRL<span class="py-1 label rounded bg-color-grayDark">22</span></span>
                                    <span class="py-1 w-50px label bg-color-red">PRL</span>
                                    <span class="py-1 w-50px label bg-color-purple">MVT D</span>
                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>10</td>
                    <td>29</td>
                    <td>3</td>

                </tr>
                <tr>
                    <td>484
                    </td>
                    <td nowrap="nowrap">4Y-404</td>
                    <td>
                        EI-INA
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 12:55</div>
                        <div>PTA: 01/Apr/23 12:55</div>

                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 15:00</div>
                        <div>PTA: 01/Apr/23 15:00</div>

                    </td>
                    <td >

                                            </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                                            <td></td>

                </tr>
                                        <tr>
                    <td>484
                    </td>
                    <td nowrap="nowrap">4Y-404</td>
                    <td>
                        EI-INA
                    </td>
                    <td nowrap="nowrap">
                        <div>STA: 01/Apr/23 12:55</div>
                        <div>PTA: 01/Apr/23 12:55</div>

                    </td>
                    <td nowrap="nowrap">

                        <div>PTA: 01/Apr/23 15:00</div>
                        <div>ETA: 01/Apr/23 15:05</div>
                        <div>TDN: 01/Apr/23 15:00</div>
                        <                        div>ATA: 01/Apr/23 15:06</div>
                    </td>
                                            <td >
                        <div class="d-flex">

                            <span class="py-1 w-50px label bg-color-blue">MVT A </span>

                        </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                                                <td></td>
                    <td></td>

                </tr>
            </                                    tbody>
        </table>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-number\showflight.blade.php ENDPATH**/ ?>