<div class="add-button  col-11  col-lg-2  text-md-start">
    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
        data-bs-target="#addairline">
        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
        Add Airline
    </button>
</div>


<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" href="#tabactype" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active" tabindex="-1"> Airline/Operators
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab" id="airline_info"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Info
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#tabsubfleet-l" data-bs-toggle="tab" id="airline_service"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Services
            <span class="underline"></span>
        </a>
    </li>

    <li class="nav-item-inner ms-3" role="presentation">
        <a role="tab" aria-selected="false" href="#airline_handling_airports_tab" data-bs-toggle="tab" id="airline_handling_airports"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Airline Handling Airports
            <span class="underline"></span>
        </a>
    </li>
</ul>



<div class="tab-content mb-2">
    <div class="tab-pane fade show active" id="tabactype" role="tabpanel" aria-labelledby="flightsTab-tab">
        <?php echo $__env->make('pages.apps.airlines.partials.airline.airline_operator', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="tabsubfleet" role="tabpanel" aria-labelledby="flightsTab-tab">
        <?php echo $__env->make('pages.apps.airlines.partials.airline.airline_info', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <div class="tab-pane fade" id="tabsubfleet-l" role="tabpanel" aria-labelledby="flightsTab-tab">
        <?php echo $__env->make('pages.apps.airlines.partials.airline.airline_service', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>

    <div class="tab-pane fade" id="airline_handling_airports_tab" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="d-flex justify-content-end" >
            <div class="form-check form-switch d-flex align-items-center" style="position: absolute;top: 265px;">
                <label class="form-check-label fw-medium" for="ahaSwitch" style="color: var(--bs-body-color); margin-right: 55px;">
                    Edit Airline Handling Airport
                </label>
                <input class="form-check-input" style="margin-bottom: 7px;" type="checkbox" role="switch" id="ahaSwitch">
            </div>
        </div>

        <div id="viewAHA">
            <?php echo $__env->make('pages.apps.airlines.partials.airline.airline_handling_airport_listing', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        <div id="editAHA" style="display: none;">
            <?php echo $__env->make('pages.apps.airlines.partials.airline.edit_airline_handling_airports', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div>

<!-- <div class="modal fade" id="addairline" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-ligh">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Add New Airline
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5">

                        <label class="w-175px">Enter ICAO Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex">
                        <label class="w-175px">Enter IATA Code</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button class="submitButton w-100px">Save Changes</button>
            </div>
        </div>
    </div>
</div> -->
<div class="modal fade" id="addairline" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
        <form method="POST" action="<?php echo e(route('admin.airlines.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add New Airline
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex my-5">
                            <label class="w-175px">Enter ICAO Code</label>
                            <div class="input-group">
                                <input required="" type="text" name="icao" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Enter IATA Code</label>
                            <div class="input-group">
                                <input required="" type="text" name="iata" autocomplete="off" class="input rounded" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
<script>

    $(document).on('change','#ahaSwitch',function(){
        if($(this).is(':checked')) {
            edit_airline_handling_airports();
            $("#edit_airline_handling_airports").click();
            $("#viewAHA").css('display','none');
            $('#editAHA').css('display','block');
        } else {
            airline_handling_airports();
            $("#editAHA").css('display','none');
            $('#viewAHA').css('display','block');
        } 
    })
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\handling_airlines.blade.php ENDPATH**/ ?>