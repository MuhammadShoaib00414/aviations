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
    Edit Service
    <?php $__env->stopSection(); ?>

    <?php $__env->startSection('breadcrumbs'); ?>
    
    <?php $__env->stopSection(); ?>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


    <div class="card p-5">
        <div id="serviceContent" data-edit-route="<?php echo e(route('admin.services.create', ['id' => ':serviceId'])); ?>"
            class="">
            <form id="createsla">
                <?php echo csrf_field(); ?>
                <script>
                    function capitalizeInput(element) {
                        element.value = element.value.toUpperCase();
                    }
                </script>
                <div class="row mt-5 mb-3">
                    <div class="col-2 no-left-padding">
                        <div class="input-group">
                            <input type="text" name="abbr" autocomplete="off" class="input rounded" value=""
                                required="" oninput="capitalizeInput(this)">
                            <label class="user-label">Abbrivation*</label>
                        </div>
                    </div>
                    <div class="col-2 no-left-padding">
                        <div class="input-group">
                            <input type="text" name="name" autocomplete="off" class="input rounded" value=""
                                required="" oninput="capitalizeInput(this)">
                            <label class="user-label">Name*</label>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom border-dark pb-3">
                    <div class="col d-flex">
                        <label class="text-danger ps-2">Include all Station</label>
                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="include_all_stations" value="1">
                            <label class="form-check-label serviceLabel mt-2" for="include_all_stations">Yes</label>
                        </div>
                        <div class="form-check form-check-inline h-20px mt-1">
                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                name="include_all_stations" id="include_all_stations" value="0">
                            <label class="form-check-label include_all_stations mt-2" for="include_all_stations">No</label>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Arrival Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2" for="arrival_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="arrival_service" id="arrival_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2" for="arrival_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_req" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input  type="number" name="arr_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_time_check" id="arr_report_time_check_b" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_report_time_check_b">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_report_time_check" id="arr_report_time_check_a" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_report_time_check_a">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="arr_staff_min" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input  type="number" name="arr_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_time_check" id="arr_release_time_check_b" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_release_time_check_b">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="arr_release_time_check" id="arr_release_time_check_a" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="arr_release_time_check_a">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Turnaround Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="turnaround_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="turnaround_service" id="turnaround_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="turnaround_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_req" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" name="turn_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_time_check" id="turn_report_time_check_b" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_report_time_check_b">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_report_time_check" id="turn_report_time_check_a" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_report_time_check_a">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="turn_staff_min" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="text" name="turn_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_time_check" id="turn_release_time_check_before"
                                            value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_release_time_check_before">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="turn_release_time_check" id="turn_release_time_check_after" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="turn_release_time_check_after">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
                    <div class="col no-left-padding">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading">Departure Services</label>
                            </div>
                            <div class="optionss ms-1 mt-1">
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_yes" value="1">
                                    <label class="form-check-label serviceLabel mt-2"
                                        for="departure_service_yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                        name="departure_service" id="departure_service_no" value="0">
                                    <label class="form-check-label serviceLabel mt-2" for="departure_service_no">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_req" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Report Time</label>
                                    <input type="number" name="dep_report_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_time_check" id="dep_report_time_check_b" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_report_time_check_b">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_report_time_check" id="dep_report_time_check_a" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_report_time_check_a">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="dep_staff_min" autocomplete="off" class="input rounded"
                                        value="" required="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-150px">Release Time</label>
                                    <input type="number" name="dep_release_time" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-70px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2">
                                    <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_time_check" id="dep_release_time_check_b" value="1">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_release_time_check_b">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                            name="dep_release_time_check" id="dep_release_time_check_a" value="0">
                                        <label class="form-check-label serviceLabel w-150px mt-2"
                                            for="dep_release_time_check_a">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <button class="submitButton" type="button" id="btnsla">Save Changes</button>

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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    $(".kt_datepicker_8").flatpickr({
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
    });
    $(document).ready(function () {
        // Assuming you've passed the service data to the view and it's available in the $service variable
        var serviceData = <?php echo json_encode($service); ?>;

    // Log the service data to the console for debugging (optional)
    console.log(serviceData);

    // Populate the form with existing data
    $('input[name="abbr"]').val(serviceData.abbr);
    $('input[name="name"]').val(serviceData.name);

    // Populate include_all_stations radio buttons
    $('input[name="include_all_stations"][value="' + serviceData.include_all_stations + '"]').prop('checked', true);

    // Populate Arrival Services
    $('input[name="arrival_service"][value="' + serviceData.arrival_service + '"]').prop('checked', true);
    $('input[name="arr_staff_req"]').val(serviceData.arr_staff_req);
    $('input[name="arr_staff_min"]').val(serviceData.arr_staff_min);
    $('input[name="arr_report_time"]').val(serviceData.arr_report_time);
    $('input[name="arr_release_time"]').val(serviceData.arr_release_time);
    $('input[name="arr_report_time_check"][value="' + serviceData.arr_report_time_check + '"]').prop('checked', true);
    $('input[name="arr_release_time_check"][value="' + serviceData.arr_release_time_check + '"]').prop('checked', true);

    // Populate Turnaround Services
    $('input[name="turnaround_service"][value="' + serviceData.turnaround_service + '"]').prop('checked', true);
    $('input[name="turn_staff_req"]').val(serviceData.turn_staff_req);
    $('input[name="turn_staff_min"]').val(serviceData.turn_staff_min);
    $('input[name="turn_report_time"]').val(serviceData.turn_report_time);
    $('input[name="turn_release_time"]').val(serviceData.turn_release_time);
    $('input[name="turn_report_time_check"][value="' + serviceData.turn_report_time_check + '"]').prop('checked', true);
    $('input[name="turn_release_time_check"][value="' + serviceData.turn_release_time_check + '"]').prop('checked', true);

    // Populate Departure Services
    $('input[name="departure_service"][value="' + serviceData.departure_service + '"]').prop('checked', true);
    $('input[name="dep_staff_req"]').val(serviceData.dep_staff_req);
    $('input[name="dep_staff_min"]').val(serviceData.dep_staff_min);
    $('input[name="dep_report_time"]').val(serviceData.dep_report_time);
    $('input[name="dep_release_time"]').val(serviceData.dep_release_time);
    $('input[name="dep_report_time_check"][value="' + serviceData.dep_report_time_check + '"]').prop('checked', true);
    $('input[name="dep_release_time_check"][value="' + serviceData.dep_release_time_check + '"]').prop('checked', true);

        // Add any other JavaScript logic for dynamic behavior
    });
    $(document).ready(function () {
        function getCurrentUTCTime() {
            const now = new Date();
            const hours = now.getUTCHours();
            const minutes = now.getUTCMinutes();
            const formattedHours = hours.toString().padStart(2, '0');
            const formattedMinutes = minutes.toString().padStart(2, '0');
            return `${formattedHours}:${formattedMinutes}`;
        }

        $('.getTimeButton').click(function () {
            const utcTime = getCurrentUTCTime();
            let parentDiv = $(this).parent();
            parentDiv.find('.utcTimeInput').val(utcTime);
        });

        $(document).ready(function () {
            $("#btnsla").on("click", function () {
                var formData = $("#createsla").serialize() + "&id=<?php echo e($service->id); ?>";
                $.ajax({
                    type: "POST",
                    url: "<?php echo e(route('admin.services.store')); ?>",
                    data: formData,
                    success: function (response) {
                        console.log(response);
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        }).then(function () {

                            window.location.href = response.redirect;
                        });
                    },
                    error: function (error) {
                        console.log(error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred while processing your request. Please try again.',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    }
                });
            });
        });
    });
</script>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\editService.blade.php ENDPATH**/ ?>