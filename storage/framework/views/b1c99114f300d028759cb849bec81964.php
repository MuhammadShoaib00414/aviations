
<div class="add-button  col-11  col-lg-2  text-md-start mt-2">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
    data-bs-target="#addStaffLocation">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Staff Location
    </button>
</div>

<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                class="input rounded py-2 w-250px ps-15" placeholder="Search ">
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
                                <select class="form-select form-select-sm form-select-solid"
                                    name="filter_status" id="filter_status">

                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button
                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class=" table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_stafflocations">
        <thead>
            <tr>
        <th class="px-5 text-nowrap">No.</th>
        <th class="px-5 text-nowrap">Name</th>
        <th class="px-5 text-nowrap">IATA</th>
        <th class="px-5 text-nowrap">ICAO</th>
        <th class="px-5 text-nowrap">City</th>

        <th class="px-5 text-nowrap">Country</th>
        <th class="px-5 text-nowrap">Time-zone</th>
        <th class="px-5 text-nowrap">Handling Airports</th>
        <th class="px-5 text-nowrap">Email Forwarding</th>
        <th class="no_export" class="px-5 text-nowrap">Actions</th>
    </tr>
    </thead>
    <tbody></tbody>
</table>

<div class="modal fade" id="addStaffLocation" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form  id="create-modal-form"  data-url="<?php echo e(route('admin.staff-location.store')); ?>">
        <div class="modal-content" style="background: #F4F6FC;">
            <div class="modal-header" style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                <h5 class="modal-title" id="toddlersLabel" style="width: 39%;color: white;font-size: 14px;font-weight: 100 !important;white-space: nowrap;">
                    <img src="<?php echo e(image('modal-icon.png')); ?>" style="width: 9%;padding: 0px 2px 3px 2px;">
                    Add New Staff Location
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;background: #f30012;border: none;border-radius: 100%;width: 25px;height: 25px;">
                    <span aria-hidden="true" style="font-size: 22px;position: relative;top: -6px;*">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <label >Locations</label>
                        <select class="form-select form-select-solid" name="location">
                            <option disabled selected>Select location</option>
                            <?php $__currentLoopData = $airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($airport->id); ?>"><?php echo e($airport->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="" style="float: inline-end;color: white;background: green;border: none;padding: 2px 16px;">Add
                    Staff Location</button>
            </div>
        </div>
        </form>
    </div>
</div>


</div>
<?php $__env->startPush('scripts'); ?>
    <script>
        $('#stafflocations').on('click', function () {

            const TblCrudStaffLocation = new Crud({
                search: {
                    custom: true,
                    selector: $('[name="datatables-search"]')
                },
                data: {
                    filter_status: 'Active',
                },
                enableExport: true,
                reportName: "Export Handling Staff Locations",
                datatables: "#kt_table_handling_stafflocations",
                pageLength: 50,
                columns: [
                    { data: 'DT_RowIndex', searchable: false, sortable: false, class: 'fw-bold' },
                    { data: 'name', class: 'w-100px'  },
                    { data: 'iata_code' },
                    { data: 'icao_code' },
                    { data: 'city' },
                    { data: 'country' },
                    { data: 'timezone' },
                    { data: 'handling_airports', class: 'text-center' },
                    { data: 'email_fordwarding', class: 'text-center' },
                    { data: 'actions', class: 'text-center', searchable: false, sortable: false },
                ],
                routes: {
                    index: "<?php echo e(route('admin.staff-location.index')); ?>",
                },
                order: [[1, 'ASC']]
            });
            $(this).attr('id', '');
            $(this).attr('class', 'nav-link active btn btn-active-light btn-active-color-dark fw-bold btn-filter-reset');
            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn           = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if(btn.is('.btn-filter-apply')){
                    TblCrudStaffLocation.data.filter_status   = filter_status.val();
                }
                if(btn.is('.btn-filter-reset')){
                    TblCrudStaffLocation.data.filter_status   = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                TblCrudStaffLocation.refreshTable();
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\partials\staff_locations.blade.php ENDPATH**/ ?>