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
    <style>
    .logo-img {
        width: 160px;

    }

    .nav-line-tabs .nav-item-inner .nav-link.active,
    .nav-line-tabs .nav-item-inner .nav-link:hover:not(.disabled),
    .nav-line-tabs .nav-item-inner.show .nav-link {
        border-top: 4px solid black !important;
    }

    .col-sm-12 {
        padding-top: 10px;
    }

    .add {
        height: 35px;
    }

    input.search-bar.form-control.mt-2.mt-md-1.col-12.col-sm-auto {
        font-size: 0.7rem;
    }

    th.align-middle.text-center {
        padding: 0 0.75rem;
    }

    .border-dark {

        border-color: #c6c6c6 !important;
    }

    button.btn.btn-primary.btn-sm {
        padding: calc(0.5rem + 0px) calc(0rem + 20px) !important;
    }

    .btn-group-sm>.btn:not(.btn-outline):not(.btn-dashed):not(.btn-bordered):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon),
    .btn:not(.btn-outline):not(.btn-dashed):not(.btn-bordered):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon).btn-sm {
        padding: calc(0.6rem + 0px) calc(0.7rem + 3px) !important;
    }

    th {
        padding: 0 0.75rem !important;
        background: #eeeeef !important;
    }

    a.nav-link.top-button.py-0.px-2.fs-6.mt-2 {
        border-top: 4px solid transparent;
    }
    </style>
    <?php $__env->startSection('title'); ?>
    Airline Details
    <?php $__env->stopSection(); ?>
    <div class="card">
        <div class="card-body">
            <div class="main">
                <div class="row"><img class="logo-img"
                        src="https://logos-world.net/wp-content/uploads/2023/01/Aer-Lingus-Logo-500x281.png" alt="">
                </div>
                <div class="navigation my-1 ">
                    <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabgeneral" aria-selected="false" role="tab"
                               style="padding: 0.2rem 0;margin: 0 1rem;" tabindex="-1">General</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tabsla" aria-selected="true"
                               role="tab">SLA</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabfhr" aria-selected="false" role="tab"
                               tabindex="-1">FHR</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tablicapproval" aria-selected="false"
                               role="tab" tabindex="-1">
                                Licenses Aapprovals
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#appstaff" aria-selected="false" role="tab"
                               tabindex="-1">Approved Staff</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabaircraft" aria-selected="false"
                               role="tab" tabindex="-1">Aircraft</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabdc" aria-selected="false" tabindex="-1"
                               role="tab">Delay Codes</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabflightno" aria-selected="false"
                               tabindex="-1" role="tab">Flight Numbers</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tabschedule" aria-selected="false"
                               tabindex="-1" role="tab">Schedule</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tablibrary" aria-selected="false"
                               tabindex="-1" role="tab" style="margin: 0 1rem;">Library</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content">
                    <div class="tab-pane fade" id="tabaircraft" role="tabpanel" aria-labelledby="flightsTab-tab">
                        <div class="tab-content">
                            <div class="add-button px-1 col-11 ms-2 col-lg-2 text-center text-md-start">
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal" data-bs-target="#kt_modal_add_aircraft_reg">
                            <span class="rounded me-1 text-white py-0 px-1"
                                  style="padding: 0px 4px 2px 4px !important;    background: #00a100;">+</span>
                                    Add New Aircraft
                                </button>
                            </div>
                            <ul class="nav nav-tabs nav-line-tabs" role="tablist" style="border-bottom: none;">
                                <li class="nav-item-inner" role="presentation">
                                    <a id="reloadDataTableButton" role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
                                       class="nav-link top-button py-0 px-2 fs-6 mt-2 active" style="background:
                                #eeeeef;border-radius: 0;margin: 4px;color: black;">
                                        A/C Type
                                    </a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a id="sub-fleet" class="nav-link top-button py-0 px-2 fs-6 mt-2" role="tab" aria-selected="false"
                                       href="#tabsubfleet" data-bs-toggle="tab"
                                       style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                                        Sub Fleet
                                    </a>
                                </li>
                                <li class="nav-item-inner" role="presentation">
                                    <a id="aircraft-reg" class="nav-link top-button py-0 px-2 fs-6 mt-2" role="tab" aria-selected="false"
                                       href="#tabreg" data-bs-toggle="tab"
                                       style="background: #eeeeef;border-radius: 0;margin: 4px;color: black;" tabindex="-1">
                                        A/C Registration
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
                                <div class="data-table table-responsive align-middle">
                                    <table class="table table-bordered border-dark mt-4 align-middle" id="aircraft-type-table">
                                        <thead class="text-center">
                                        <tr class="align-middle">
                                            <th class="align-middle text-center" scope="col" rowspan="2">No.</th>
                                            <th class="text-center" scope="col" rowspan="2">Name</th>
                                            <th class="text-center" scope="col" rowspan="2">IATA</th>
                                            <th class="text-center" scope="col" rowspan="2">ICAO</th>
                                            
                                            <th class="text-center" scope="col" colspan="3" style="border-bottom: solid #c7c7c7 1px">Airline</th>
                                            <th class="text-center" scope="col" rowspan="2">Fleet Type</th>
                                            <th class="text-center" scope="col" colspan="4" style="border-bottom: solid #c7c7c7 1px">Configuration</th>
                                            <th class="text-center" scope="col" rowspan="2">Flexi Config</th>
                                            <th class="text-center" scope="col" colspan="2" style="border-bottom: solid #c7c7c7 1px">FCM Requirement</th>
                                            <th class="text-center" scope="col" colspan="2" style="border-bottom: solid #c7c7c7 1px">CCM Requirement</th>
                                            <th class="text-center" scope="col" rowspan="2">Action</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" >Name</th>
                                            <th class="text-center" >IATA</th>
                                            <th class="text-center" >ICAO</th>

                                            <th class="text-center" scope="col" >F</th>
                                            <th class="text-center" scope="col" >C</th>
                                            <th class="text-center" scope="col" >Y</th>
                                            <th class="text-center" scope="col" >W</th>

                                            <th class="text-center" scope="col" >Min</th>
                                            <th class="text-center" scope="col" >POI</th>

                                            <th class="text-center" scope="col" >Min</th>
                                            <th class="text-center" scope="col" >POI</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
                                <div class="data-table table-responsive align-middle">
                                    <table class="table table-bordered border-dark mt-4 align-middle" id="sub-fleet-table">
                                        <thead class="text-center">
                                        <tr class="align-middle">
                                            <th class="align-middle text-center" scope="col" rowspan="2">No.</th>
                                            <th class="text-center" scope="col" rowspan="2">Name</th>
                                            <th class="text-center" scope="col" rowspan="2">IATA</th>
                                            <th class="text-center" scope="col" rowspan="2">ICAO</th>
                                            
                                            <th class="text-center" scope="col" colspan="3" style="border-bottom: solid #c7c7c7 1px">Airline</th>
                                            <th class="text-center" scope="col" rowspan="2">Fleet Type</th>
                                            <th class="text-center" scope="col" colspan="4" style="border-bottom: solid #c7c7c7 1px">Configuration</th>
                                            <th class="text-center" scope="col" rowspan="2">Flexi Config</th>
                                            <th class="text-center" scope="col" colspan="2" style="border-bottom: solid #c7c7c7 1px">FCM Requirement</th>
                                            <th class="text-center" scope="col" colspan="2" style="border-bottom: solid #c7c7c7 1px">CCM Requirement</th>
                                            <th class="text-center" scope="col" rowspan="2">Action</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" >Name</th>
                                            <th class="text-center" >IATA</th>
                                            <th class="text-center" >ICAO</th>

                                            <th class="text-center" scope="col" >F</th>
                                            <th class="text-center" scope="col" >C</th>
                                            <th class="text-center" scope="col" >Y</th>
                                            <th class="text-center" scope="col" >W</th>

                                            <th class="text-center" scope="col" >Min</th>
                                            <th class="text-center" scope="col" >POI</th>

                                            <th class="text-center" scope="col" >Min</th>
                                            <th class="text-center" scope="col" >POI</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="tabreg" role="tabpanel" aria-labelledby="flightsTab-tab">
                                <div class="data-table table-responsive align-middle">
                                    <table class="table table-bordered border-dark mt-4 align-middle" id="aircraft-table">
                                        <thead class="text-center">
                                        <tr class="align-middle">
                                            <th class="text-center" scope="col" rowspan="2">No.</th>
                                            <th class="text-center" scope="col" rowspan="2">A/C Reg</th>
                                            <th class="text-center" scope="col" rowspan="2">MVT</th>
                                            <th class="text-center" scope="col" rowspan="2">HEX Code</th>
                                            <th class="text-center" scope="col" colspan="2" style="border-bottom: solid #c7c7c7 1px">Type</th>
                                            <th class="text-center" scope="col" rowspan="2">Type ID</th>
                                            <th class="text-center" scope="col" colspan="3" style="border-bottom: solid #c7c7c7 1px">Airline</th>
                                            <th class="text-center" scope="col" rowspan="2">Fleet Type</th>
                                            <th class="text-center" scope="col" colspan="4" style="border-bottom: solid #c7c7c7 1px">Configuration</th>
                                            <th class="text-center" scope="col" rowspan="2">Flexi Config</th>
                                            <th class="text-center" scope="col" rowspan="2">Engine</th>
                                            <th class="text-center" scope="col" rowspan="2">Delivery</th>
                                            <th class="text-center" scope="col" rowspan="2">MSN</th>
                                            <th class="text-center" scope="col" rowspan="2">Line Number</th>
                                            <th class="text-center" scope="col" rowspan="2">First Flight</th>
                                            <th class="text-center" scope="col" rowspan="2">Status</th>
                                            <th class="text-center" scope="col" rowspan="2">Email Forwarding</th>
                                            <th class="text-center" scope="col" rowspan="2">Action</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" scope="col">IATA</th>
                                            <th class="text-center" scope="col" >ICAO</th>
                                            <th class="text-center" scope="col" >Name</th>
                                            <th class="text-center" scope="col" >IATA</th>
                                            <th class="text-center" scope="col" >ICAO</th>
                                            <th class="text-center" scope="col" >F</th>
                                            <th class="text-center" scope="col" >C</th>
                                            <th class="text-center" scope="col" >Y</th>
                                            <th class="text-center" scope="col" >W</th>
                                        </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
  </div>
        </div>
    </div>
    <?php
if (! isset($_instance)) {
    $html = \Livewire\Livewire::mount('aircraft.add-aircraft-modal', [])->html();
} elseif ($_instance->childHasBeenRendered('LvS4exe')) {
    $componentId = $_instance->getRenderedChildComponentId('LvS4exe');
    $componentTag = $_instance->getRenderedChildComponentTagName('LvS4exe');
    $html = \Livewire\Livewire::dummyMount($componentId, $componentTag);
    $_instance->preserveRenderedChild('LvS4exe');
} else {
    $response = \Livewire\Livewire::mount('aircraft.add-aircraft-modal', []);
    $html = $response->html();
    $_instance->logRenderedChild('LvS4exe', $response->id(), \Livewire\Livewire::getRootElementTagName($html));
}
echo $html;
?></livewire:aircraft.add-aircraft-modal>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <?php $__env->startPush('scripts'); ?>

    <script>

        $(function () {
            $('#aircraft-reg').on('click', function () {
                AircraftRegistrtionDataTable();
            });

            $('#sub-fleet').on('click', function () {
                SubFleetDataTable();
            });

            AircraftTypeDataTable();
        });

        function AircraftRegistrtionDataTable() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

            let data = [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'mvt_name', name: 'mvt_name' },
                { data: 'hex_code', name: 'hex_code' },
                { data: 'icao', name: 'icao' },
                { data: 'iata_name', name: 'iata_name' },
                { data: 'Aircraft_type_id', name: 'Aircraft_type_id' },
                { data: 'airline_name', name: 'airline_name' },
                { data: 'airline_iata', name: 'airline_iata' },
                { data: 'airline_icao', name: 'airline_icao' },
                { data: 'fleet_type', name: 'fleet_type' },
                { data: 'config_a', name: 'config_a' },
                { data: 'config_c', name: 'config_c' },
                { data: 'config_w', name: 'config_w' },
                { data: 'config_y', name: 'config_y' },
                { data: 'flexi_config', name: 'flexi_config' },
                { data: 'engine_id', name: 'engine_id' },
                { data: 'delivery_date', name: 'delivery_date' },
                { data: 'msn', name: 'msn' },
                { data: 'line_number', name: 'line_number' },
                { data: 'first_flight', name: 'first_flight' },
                { data: 'airframe_status', name: 'airframe_status' },
                { data: 'email_recipients', name: 'email_recipients' },
                { data: 'action', name: 'action',orderable:false,searchable:false }
            ]
            DataTableCall('#aircraft-table', "<?php echo e(route('admin.aircraft.index')); ?>", dtButtons, data)
        }

        function AircraftTypeDataTable() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

            let data = [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'iata_name', name: 'iata_name' },
                { data: 'icao', name: 'icao' },
                { data: 'airline_name', name: 'airline_name' },
                { data: 'airline_iata', name: 'airline_iata' },
                { data: 'airline_icao', name: 'airline_icao' },
                { data: 'airline_fleet_size', name: 'airline_fleet_size' },
                { data: 'config_a', name: 'config_a' },
                { data: 'config_c', name: 'config_c' },
                { data: 'config_w', name: 'config_w' },
                { data: 'config_y', name: 'config_y' },
                { data: 'flexi_config', name: 'flexi_config' },
                { data: 'min_fcm', name: 'min_fcm' },
                { data: 'policy_fcm', name: 'policy_fcm' },
                { data: 'min_ccm', name: 'min_ccm' },
                { data: 'policy_ccm', name: 'policy_ccm' },
                { data: 'action', name: 'action',orderable:false,searchable:false }
            ]
            DataTableCall('#aircraft-type-table', "<?php echo e(route('admin.aircraft-type.index')); ?>", dtButtons, data)
        }

        function SubFleetDataTable() {
            let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)

            let data = [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'iata_name', name: 'iata_name' },
                { data: 'icao', name: 'icao' },
                { data: 'airline_name', name: 'airline_name' },
                { data: 'airline_iata', name: 'airline_iata' },
                { data: 'airline_icao', name: 'airline_icao' },
                { data: 'airline_fleet_size', name: 'airline_fleet_size' },
                { data: 'config_a', name: 'config_a' },
                { data: 'config_c', name: 'config_c' },
                { data: 'config_w', name: 'config_w' },
                { data: 'config_y', name: 'config_y' },
                { data: 'flexi_config', name: 'flexi_config' },
                { data: 'min_fcm', name: 'min_fcm' },
                { data: 'policy_fcm', name: 'policy_fcm' },
                { data: 'min_ccm', name: 'min_ccm' },
                { data: 'policy_ccm', name: 'policy_ccm' },
                { data: 'action', name: 'action',orderable:false,searchable:false }
            ]
            DataTableCall('#sub-fleet-table', "<?php echo e(route('admin.aircraft-type.index')); ?>", dtButtons, data)
        }



        function DataTableCall(tableClass, url, dtButton, data)
        {
            let dtOverrideGlobals = {
                buttons: dtButton,
                processing: true,
                serverSide: true,
                retrieve: true,
                aaSorting: [],
                ajax: url,
                columns: data,
                orderCellsTop: true,
                order: [[ 1, 'desc' ]],
                pageLength: 100,
            };
            let table = $(tableClass).DataTable(dtOverrideGlobals);
            $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
                $($.fn.dataTable.tables(true)).DataTable()
                    .columns.adjust();
            });
        }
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\custom\airline_details.blade.php ENDPATH**/ ?>