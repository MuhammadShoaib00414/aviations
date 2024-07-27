<?php
$h_airports = \App\Models\Admin\Airport::with('airportTerminals')->select('id', 'iata_code')->where('handling_airport',1)->orderBy('iata_code','ASC')->get();
?>
<?php $__env->startPush('styles'); ?>
<style>
    
    table.terminalsTable tr td {
        white-space: nowrap;
        border: 1px solid #ddd !important;
        padding:4px;
    }
    
    .form-check-input[type=checkbox] {
        border-radius: 0.25em;
    }

    .form-check-input {
        --bs-form-check-bg: transparent;
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.2rem;
        vertical-align: top;
        background-color: var(--bs-form-check-bg);
        background-image: var(--bs-form-check-bg-image);
        background-repeat: no-repeat;
        background-position: center;
        background-size: contain;
        border: 1px solid var(--bs-gray-300);
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .form-check {
        margin-bottom: 0px !important;
        padding-left: 0 !important;
        margin-right: 8px !important;
/*        border-right: 1px solid #ddd !important;*/
    }
</style>
<?php $__env->stopPush(); ?>

<div class="row mt-2">
    <div class="col searchCol ">
        <div class="d-flex align-items-center position-relative">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="editAirlineHandlingAirportSearch" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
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

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_edit_airline_handling_airports">
        <thead>
            <tr>
                <th class="text-center align-middle" style="width: 15px!important;">No</th>
                <th class="text-center align-middle py-3 px-5">Airline</th>
                <?php $__empty_1 = true; $__currentLoopData = $h_airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h_airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <th class="text-center align-middle px-5 text-nowrap"><?php echo e($h_airport->iata_code); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php endif; ?>              
            </tr>

        </thead>
    </table>
</div>

<?php $__env->startPush('scripts'); ?>
<script>

    function edit_airline_handling_airports(){
        if ($.fn.DataTable.isDataTable('#kt_table_edit_airline_handling_airports')) {
            $('#kt_table_edit_airline_handling_airports').DataTable().destroy();
        }

        DataTable = $('#kt_table_edit_airline_handling_airports').DataTable({
            processing: true,
            serverSide: false,
            enableExport: true,
            paging: false,
            reportName: "Export Airline Handling Airports",
            lengthChange: false,
            ajax: {
                url: "<?php echo e(route('admin.airline.airline_handling_airports')); ?>",
                type: "GET",
            },
            columns: [
                { 
                    data: 'DT_RowIndex', searchable: false, sortable: true, class: 'fw-bold p-0',width: '15px',
                },
                { data: 'name', class:'text-start text-nowrap',searchable: true,sortable: true },
            
                 <?php $__currentLoopData = $h_airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h_airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(isset($h_airport->airportTerminals) && count($h_airport->airportTerminals)): ?>
                        {
                            orderable: false,
                            searchable: false,
                            data: 'h_airports.<?php echo e($loop->index); ?>',
                            class: 'text-center',
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return $('<span/>').html(data).text();
                                }
                                return data;
                                return data ? data : '';
                            }
                        },
                    <?php else: ?>
                        {
                            data: 'h_airports.<?php echo e($loop->index); ?>',
                            name: 'h_airports.<?php echo e($loop->index); ?>',
                            searchable: false,
                            orderable: false,
                            render: function(data, type, row) {
                                if (type === 'display') {
                                    return $('<span/>').html(data).text();
                                }
                                return data; 
                                return data ? data : '';
                            }
                        },
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            ],
        });
            
            
        $('#editAirlineHandlingAirportSearch').on('keyup', function() {
            DataTable.search($('#editAirlineHandlingAirportSearch').val()).draw();
        });
    }
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $(document).on('change','.formCheckInput',function(){

            var is_checked = 0;
            if($(this).is(':checked')) {
                var is_checked = 1;
            } 
            var airline_id = $(this).attr('airline');
            var terminal = $(this).attr('terminal')?$(this).attr('terminal'):0;
            var airport_id = $(this).val();

            $.ajax({
                    url: "<?php echo e(route('admin.airline.airline_handling_airports.submit')); ?>",
                    method: 'POST',
                    data: {
                        is_checked:is_checked,
                        airline_id:airline_id,
                        terminal:terminal,
                        airport_id:airport_id
                    },
                    success: function(data) {
                        if (data.status == false) {
                            toastr.error("", data.message, '');
                        } else {
                            DataTable.ajax.reload();
                            // toastr.success("", data.message, '');
                        }
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to remove flight";
                        toastr.error("", errorMessage, '');
                    }
                });
        });
</script>
<?php $__env->stopPush(); ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\edit_airline_handling_airports.blade.php ENDPATH**/ ?>