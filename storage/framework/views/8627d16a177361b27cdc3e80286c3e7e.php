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
        Upload Flight Schedule
    <?php $__env->stopSection(); ?>
    <form action="<?php echo e(route('occ.submitUploadFlightSchedule')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>

        <div class="row">
            

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Template Name</label>
                <div class="input-group ">
                    <input required type="text" name="template_name" autocomplete="off" class="input rounded w-200px" value="Test">
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Time-zone</label>
                <div class="input-group">
                    <select name="time_zone" class="input rounded w-200px">
                        <option selected value="utc">UTC</option>
                        <option value="local">Local</option>
                    </select>
                </div>
            </div>

            
            
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Type</label>
                <div class="input-group">
                    <select name="file_type" class="input rounded w-200px">
                        <option selected value="flt_no">FLT No</option>
                        <option value="airline_flt_no">Airline FLT No</option>
                    </select>
                </div>

            </div>
            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-175px">Excel File</label>
                <div class="input-group me-6">
                    <input id="file" name="file" type="file" class="rounded input w-200px" />
                </div>
            </div>

            <div class="col-sm-8 d-flex mt-4">
                <label class=" w-125px">Remove All Flights</label>
                <div class="input-group ms-4 w-25px">
                    <input type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                        class="input rounded w-20px h-20px" value="">
                </div>
            </div>

            <div id="toggleInput">
                <div class="col-sm-8 d-flex mt-4">
                    <label class=" w-175px">Airport</label>
                    <div class="input-group">
                        <select type="text" class="input rounded w-200px">
                            <option selected disabled>Select Airport</option>
                            <option value="1">Airport 1</option>
                            <option value="2">Airport 2</option>
                            <option value="3">Airport 3</option>
                            <option value="4">Airport 4</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-8 d-flex mt-4">
                <button type="submit" class="submitButton">Upload</button>
            </div>
        </div>
    </form>
    <hr>
    <div class="data-table table-responsive align-middle mt-3">
        <h4>Template For Flight Schedule</h4>
        <div class="row tempHeader darkbluebg text-Light w-100">
            <div class="col-11">
                <h5 class="text-light mt-2 ms-2">Type-FLT No</h5>
            </div>
            <div class="col-1 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff"
                    class="bi bi-copy cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16"
                    onclick="copyToClipboard('#p1')" data-bs-toggle="tooltip" data-bs-placement="top"
                    data-bs-title="Copy">
                    <path fill-rule="evenodd"
                        d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1z" />
                </svg>
                <a href="<?php echo e(asset('storage/flightScheduleDemo/flt-type.jpg')); ?>" download>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff"
                        class="bi bi-download ms-5 cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16"
                        data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Download">
                        <path
                            d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5" />
                        <path
                            d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z" />
                    </svg>
                </a>
            </div>
        </div>
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center" id="p1">
                <tr class="align-middle">
                    <th rowspan="1" class="text-danger">FLT No</th>
                    <th rowspan="1" class="text-danger">EFF Date</th>
                    <th rowspan="1">End Date</th>
                    <th rowspan="1" nowrap="nowrap">FREQ (days)</th>
                    <th rowspan="1" class="text-danger">Origin</th>
                    <th rowspan="1" class="text-danger" nowrap="nowrap">DEP Time (UTC)</th>
                    <th rowspan="1" class="text-danger">DESTN</th>
                    <th rowspan="1" class="text-danger" nowrap="nowrap">ARR Time (UTC)</th>
                    <th rowspan="1">A/C Type </th>
                    <th rowspan="1">A/C REG</th>
                    <th rowspan="1">CFG-F</th>
                    <th rowspan="1">CFG-C</th>
                    <th rowspan="1">CFG-Y</th>
                    <th rowspan="1">CFG-W</th>
                    <th rowspan="1">BXD-C</th>
                    <th rowspan="1">BXD-Y</th>
                    <th rowspan="1">NOTES</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>IB1</td>
                    <td nowrap="nowrap">2024-01-01</td>
                    <td nowrap="nowrap">2024-03-31</td>
                    <td>1234567 </td>
                    <td>AAA</td>
                    <td>01:12</td>
                    <td>BBB</td>
                    <td>03:00</td>
                    <td>320</td>
                    <td nowrap="nowrap">EC-ABC</td>
                    <td>14</td>
                    <td>160</td>
                    <td>14</td>
                    <td>160</td>
                    <td>10</td>
                    <td>120</td>
                    <td>Ferry</td>
                </tr>
                <tr>
                    <td>IB2</td>
                    <td nowrap="nowrap">2024-01-01</td>
                    <td></td>
                    <td>1234567 </td>
                    <td>BBB</td>
                    <td>02:12</td>
                    <td>CCC</td>
                    <td>10:00</td>
                    <td>160</td>
                    <td>EC-FGB</td>
                    <td>50</td>
                    <td>130</td>
                    <td>15</td>
                    <td>130</td>
                    <td>15</td>
                    <td>30</td>
                    <td>FERRY</td>
                </tr>
            </tbody>
        </table>
        <div class="row tempHeader darkbluebg text-Light w-100">
            <div class="col-11">
                <h5 class="text-light mt-2 ms-2">Type-Ariline-FLT No</h5>
            </div>
            <div class="col-1 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff"
                    class="bi bi-copy cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16"
                    onclick="copyToClipboard('#p2')" data-bs-toggle="tooltip" data-bs-placement="top"
                    data-bs-title="Copy">
                    <path fill-rule="evenodd"
                        d="M4 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zM2 5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1v-1h1v1a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h1v1z" />
                </svg>
                <a href="<?php echo e(asset('storage/flightScheduleDemo/flt-airline-type.jpg')); ?>" download>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#fff"
                        class="bi bi-download ms-5 cursor-pointer focus-ring focus-ring-info" viewBox="0 0 16 16"
                        data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Download">
                        <path
                            d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5" />
                        <path
                            d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708z" />
                    </svg>
                </a>
            </div>
        </div>
        <table class="table align-middle tableStandard mt-4">
            <thead class="text-center" id="p2">
                <tr class="align-middle">
                    <th rowspan="1" class="text-danger">Airline</th>
                    <th rowspan="1" class="text-danger">FLT No</th>
                    <th rowspan="1" class="text-danger">EFF Date</th>
                    <th rowspan="1">End Date</th>
                    <th rowspan="1" nowrap="nowrap">FREQ (days)</th>
                    <th rowspan="1" class="text-danger">Origin</th>
                    <th rowspan="1" class="text-danger" nowrap="nowrap">DEP Time (UTC)</th>
                    <th rowspan="1" class="text-danger">DESTN</th>
                    <th rowspan="1" class="text-danger" nowrap="nowrap">ARR Time (UTC)</th>
                    <th rowspan="1" nowrap="nowrap">A/C Type </th>
                    <th rowspan="1">A/C REG</th>
                    <th rowspan="1">CFG-F</th>
                    <th rowspan="1">CFG-C</th>
                    <th rowspan="1">CFG-Y</th>
                    <th rowspan="1">CFG-W</th>
                    <th rowspan="1">BXD-C</th>
                    <th rowspan="1">BXD-Y</th>
                    <th rowspan="1">NOTES</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>IB</td>
                    <td>3</td>
                    <td nowrap="nowrap">2024-01-01</td>
                    <td nowrap="nowrap">2024-03-31</td>
                    <td>1234567 </td>
                    <td>AAA</td>
                    <td>01:12</td>
                    <td>BBB</td>
                    <td>03:00</td>
                    <td>320</td>
                    <td nowrap="nowrap">EC-ABC</td>
                    <td>14</td>
                    <td>30</td>
                    <td>02</td>
                    <td>160</td>
                    <td>10</td>
                    <td>120</td>
                    <td>Ferry</td>
                </tr>
                <tr>
                    <td>IB</td>
                    <td>247</td>
                    <td nowrap="nowrap">2024-01-01</td>
                    <td></td>
                    <td>1234567 </td>
                    <td>BBB</td>
                    <td>02:12</td>
                    <td>CCC</td>
                    <td>10:00</td>
                    <td>160</td>
                    <td>EC-FGB</td>
                    <td>50</td>
                    <td></td>
                    <td>15</td>
                    <td>30</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>


    <?php $__env->startPush('scripts'); ?>
        <script type="text/javascript">
            Livewire.on('swal', (message, icon, confirmButtonText) => {
                if (typeof icon === 'undefined') {
                    icon = 'success';
                }
                if (typeof confirmButtonText === 'undefined') {
                    confirmButtonText = 'Ok, got it!';
                }
                Swal.fire({
                    text: message,
                    icon: icon,
                    buttonsStyling: false,
                    confirmButtonText: confirmButtonText,
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                });
            });
            $(document).ready(function() {
                $("#toggleInput").hide();

                $("#toggleInputButton").click(function() {
                    $("#toggleInput").slideToggle(500);
                });
            });

            function copyToClipboard(element) {
                var $temp = $("<input>");
                $("body").append($temp);
                $temp.val($(element).text()).select();
                document.execCommand("copy");
                $temp.remove();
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-schedule\Upload-Schedule.blade.php ENDPATH**/ ?>