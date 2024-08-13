<?php $__env->startPush('styles'); ?>
<style>
    /*.terminalsTable td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
    }*/

    table.terminalsTable tr td {
        white-space: nowrap;
        border: 1px solid #ddd !important;
        padding: 8px;
    }
</style>
<?php $__env->stopPush(); ?>
<div class="add-button  col-11  col-lg-2  text-md-start mt-2">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 addAirport">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airport
    </button>
</div>

<div class="row mt-2">
    <div class="col searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
            <input type="text" data-kt-docs-table-filter="search" id="handlingAirportSearch" name="datatables-search"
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
<div class=" table-responsive">
    <table class="table mt-4 align-middle tableStandard" id="kt_table_handling_airports">
        <thead>
            <tr>
                <th class="text-nowrap px-5">No.</th>
                <th class="text-nowrap px-5">Name</th>
                <th class="text-nowrap px-5">IATA</th>
                <th class="text-nowrap px-5">ICAO</th>
                <th class="text-nowrap px-5">City</th>
                <th class="text-nowrap px-5">Country</th>
                <th class="text-nowrap px-5">Time-zone</th>
                <th class="text-nowrap px-5">Handling Airports</th>
                <th class="text-nowrap px-5">Terminals</th>
                <th class="text-nowrap px-5">Staff Locations</th>
                <th class="text-nowrap px-5">Flight Watch</th>
                <th class="text-nowrap px-5">Email Forwarding</th>
                <th class="no_export" class="text-nowrap px-5">Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<div class="modal fade" id="addTerminalModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <form action="<?php echo e(route('admin.airport.terminal.store')); ?>" id="submitAirportTerminal">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        <span id="addTerminalTitle">Add New Terminal</span>
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <input type="hidden" name="terminal_airport_id" id="terminal_airport_id">
                    <div id="oldAirportTerminals"></div>
                    <div class="row newAirports">
                        <div class="col-sm-12 d-flex my-2">

                            <label class="w-100px">Terminal:</label>
                            <div class="input-group">
                                <input type="text" name="terminals[]" autocomplete="off" class="input rounded terminals" value="">
                            </div>
                            <button class="button border-0 bg-transparent px-0 removeTerminal" fdprocessedid="mxun6">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </button>

                        </div>
                    </div>
                    <a href="javascript:void(0)" class="button ms-1 border-0 bg-transparent addMoreTerminal float-end" fdprocessedid="r7bcqs">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </a>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(window).on('load', function() {

           handlingAirportTable = $('#kt_table_handling_airports').DataTable({
                // search: {
                //     custom: true,
                //     selector: $('[name="datatables-search"]')
                // },
                // data: {
                //     filter_status: 'Active',
                // },
                processing: true,
                serverSide: false,
                searching: true,
                enableExport: true,
                paging: false,
                reportName: "Export Handling Airports",
                pageLength: 50,
                ajax: {
                    type: "GET",
                    url: "<?php echo e(route('admin.airports.index')); ?>",
                    // data: function (d) {
                    //     d.filter_status = $('[name="filter_status"]').val();
                    // }
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: true,
                        class: 'fw-bold'
                    },
                    {
                        data: 'name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'iata_code'
                    },
                    {
                        data: 'icao_code'
                    },
                    {
                        data: 'city',
                        class: 'text-start'
                    },
                    {
                        data: 'country',
                        class: 'text-start'
                    },
                    {
                        data: 'timezone'
                    },
                    {
                        data: 'handling_airports',
                        class: 'text-center'
                    },
                    {
                        orderable: false,
                        searchable: false,
                        data: 'terminals',
                        class: 'text-center'
                    },
                    {
                        data: 'staff_locations',
                        class: 'text-center'
                    },
                    {
                        data: 'flight_watch',
                        class: 'text-center'
                    },
                    {
                        data: 'email_fordwarding',
                        class: 'text-center'
                    },
                    {
                        data: 'actions',
                        class: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ],
                // routes: {
                //     index: "<?php echo e(route('admin.airports.index')); ?>",
                // },
                // order: [
                //     [1, 'DESC']
                // ]
            });


            $('#handlingAirportSearch').on('keyup', function() {
                handlingAirportTable.search($('#handlingAirportSearch').val()).draw();
            });

            $('.btn-filter-reset, .btn-filter-apply').on('click', (e) => {
                const btn = $(e.currentTarget);
                const filter_status = $('[name="filter_status"]');
                if (btn.is('.btn-filter-apply')) {
                    handlingAirportTable.data.filter_status = filter_status.val();
                }
                if (btn.is('.btn-filter-reset')) {
                    handlingAirportTable.data.filter_status = 'Active';
                    filter_status.eq(1).prop('selected', true);
                }
                handlingAirportTable.refreshTable();
            });
        });


        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $(document).on('click','.airportTerminal',function(){
                var airport_id = $(this).attr('data-id');
                var airport_name = $(this).attr('airport-name');

                $.ajax({
                    url: "<?php echo e(url('admin/airport/terminals/')); ?>/"+airport_id, // Route to handle the form submission
                    type: 'GET',
                    success: function(response) {
                        $("#oldAirportTerminals").empty();
                        $("#oldAirportTerminals").html(response);
                        if($('.terminals').length > 1){
                            $('.removeTerminal').css('display','block');
                        }
                        $("#terminal_airport_id").val(airport_id);
                        $('.newAirports').not(':first').remove();
                        $('.newAirports input').val('');
                        $("#addTerminalTitle").text(airport_name+" Terminal");
                        $("#addTerminalModal").modal('show');
                        // if (response.status == false) {
                        //     toastr.error(response.message);
                        // } else {
                        //     toastr.success(response.message);
                        //     handlingAirportTable.ajax.reload();
                        //     // HideLoader();
                        //     // $("#createModal").modal('hide');

                        //     // table.draw();
                        //     // ShowNotification(data.message,'success');
                        // }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        toastr.error(error);
                    }
                });


            });

            $(document).on('click','.addMoreTerminal',function(){
                var row = $(this).closest('.modal-body').find('.row').last();
                var row_clone = row.clone();
                row_clone.find('input').val('');
                row.after(row_clone);
                if($('.terminals').length > 1){
                    $('.removeTerminal').css('display','block');
                }
            });

            $(document).on('click','.removeTerminal',function(){
                var id = $(this).attr('data-id');
                if(id != undefined){
                    $.ajax({
                        url: "<?php echo e(route('admin.airport.terminal.airportTerminalDelete')); ?>",
                        type: 'POST',
                        data: {id:id},
                        success: function(response) {
                            console.log(response);
                            handlingAirportTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            toastr.error(error);
                        }
                    });
                }
                $(this).closest('.row').remove();
                if($('.terminals').length < 2){
                    $('.removeTerminal').css('display','none');
                }
            });

            $("#submitAirportTerminal").submit(function(e){
                e.preventDefault();
                var url = $(this).attr('action');
                var form_data = $(this).serialize();
                $.ajax({
                    url: url, // Route to handle the form submission
                    type: 'POST',
                    data: form_data, // Serialize the form data
                    success: function(response) {
                        if (response.status == false) {
                            toastr.error(response.message);
                        } else {
                            $("#addTerminalModal").modal('hide');
                            toastr.success(response.message);
                            handlingAirportTable.ajax.reload();
                            // HideLoader();
                            // $("#createModal").modal('hide');

                            // table.draw();
                            // ShowNotification(data.message,'success');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response
                        console.error(error);
                        toastr.error(error);
                    }
                });
            });

            $(document).on('click','.removeHandlingAirport',function(){
                var id  =   $(this).attr('data-id');
                var url =   $(this).attr('data-url');
                if(confirm('Are you sure you to remove?')){
                    $.ajax({
                        url: url, // Route to handle the form submission
                        type: 'POST',
                        data: {id:id}, // Serialize the form data
                        success: function(response) {
                            if (response.status == false) {
                                toastr.error(response.message);
                            } else {
                                $("#addTerminalModal").modal('hide');
                                toastr.success(response.message);
                                handlingAirportTable.ajax.reload();
                                // HideLoader();
                                // $("#createModal").modal('hide');

                                // table.draw();
                                // ShowNotification(data.message,'success');
                            }
                        },
                        error: function(xhr, status, error) {
                            // Handle the error response
                            console.error(error);
                            toastr.error(error);
                        }
                    });
                }
            });

        })
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\partials\handling_airports.blade.php ENDPATH**/ ?>