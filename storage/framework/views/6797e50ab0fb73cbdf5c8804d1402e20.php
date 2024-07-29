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
    Aircraft Registration
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#" >Admin</a></li>
                <li><a href="#" class="secondStep w-200px">Aircraft Registration</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                role="tab" aria-selected="true" href="#aircraft_reg" data-bs-toggle="tab" tabindex="-1">
                Aircraft</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                role="tab" aria-selected="false" href="#certificates" data-bs-toggle="tab" tabindex="-1">
                Certificates</button>
        </li>
        <li class="nav-item-inner px-0" role="presentation">
            <button
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                role="tab" aria-selected="false" href="#engine" data-bs-toggle="tab" tabindex="-1">
                Engine</button>
        </li>
    </ul>

    <div class="modal fade" id="addNewaircraftreg" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Add Aircraft Registration
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row d-flex">
                        <div class="col-sm-12 col-lg-5">
                            <div class="row">
                                <div class="col-sm-10 d-flex mt-4">
                                <input type="hidden" id="editAcreg">
                                    <label class=" w-325px">Name</label>
                                    <div class="input-group " >
                                        <input  type="text" id="name" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">MVT Name</label>
                                    <div class="input-group " >
                                        <input  type="text" id="mvt_name" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">HEX Code</label>
                                    <div class="input-group " >
                                        <input  type="Email" id="hex_code" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Type</label>
                                    <div class="input-group">
                                        <select type="text" class="input rounded w-200px">
                                            <option selected="" disabled="">Select Type</option>
                                            <option value="1">Type 1</option>
                                            <option value="2">Type 2</option>
                                            <option value="3">Type 3</option>
                                            <option value="4">Type 4</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Airline</label>
                                    <div class="input-group">
                                            <select type="text" class="input rounded w-200px" id="airline_id">
                                            <option selected="" disabled="">Airline</option>
                                            <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($airline->id); ?>"><?php echo e($airline->iata.' - '.$airline->icao.' - '.$airline->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                </div>

                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Engine</label>
                                    <div class="input-group">
                                        <select type="text" class="input rounded w-200px">
                                            <option selected="" disabled="">Select Engine</option>
                                            <option value="1">Engine 1</option>
                                            <option value="2">Engine 2</option>
                                            <option value="3">Engine 3</option>
                                            <option value="4">Engine 4</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Delivery Date</label>
                                    <div class="input-group " >
                                        <input  type="date" id="delivery_date" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Description</label>
                                    <div class="input-group " >
                                        <textarea  type="text area" id="description" name="text" autocomplete="off" class="input rounded w-200px" value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Construction Number MSN</label>
                                    <div class="input-group " id="msn">
                                        <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">

                                    <label class=" w-325px">Line Number</label>
                                    <div class="input-group" >
                                        <input  type="text" id="line_number" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">First Flight</label>
                                    <div class="input-group" >
                                        <input  type="text" id="first_flight" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Airline Status</label>
                                    <div class="input-group" id="status">
                                        <select type="text" class="input rounded w-200px">
                                            <option selected="" disabled="">Select Airline Status</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px" >Noise Category</label>
                                    <div class="input-group ">
                                        <input  type="text" id="noise_category" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Cargo Compartments
                                    </label>
                                    <div class="input-group " >
                                        <input  type="text" id="cargo_compartments" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px" >Total Cargo Volume
                                    </label>
                                    <div class="input-group ">
                                        <input  type="text" id="total_cargo_vol" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Hourly Feul Consumption
                                    </label>
                                    <div class="input-group " >
                                        <input  type="text" id="hourly_flue_comsumption" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class=" w-325px">Email Recipients
                                    </label>
                                    <div class="input-group " >
                                        <textarea  type="text area" id="email_recipients" name="text" autocomplete="off" class="input rounded w-200px" value=""></textarea>
                                    </div>
                                </div>
                                <div class="col-sm-10 d-flex mt-4">
                                    <label class="w-325px" >Stop Email Forwarding</label>
                                    <div class="input-group" >
                                        <span class="d-flex">
                                            <input type="checkbox" id="email_forwarding" name="text" class="input rounded w-20px h-20px">
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-lg-7">
                            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                                <li class="nav-item-inner" role="presentation">
                                    <a role="tab" aria-selected="true" href="#firstclass" data-bs-toggle="tab" class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">
                                        First Class (F)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#businessclass" data-bs-toggle="tab" tabindex="-1">
                                        Business Class (B)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-2" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#premiumeconomyclass" data-bs-toggle="tab" tabindex="-1">
                                        Premium Economy Class (W)
                                        <span class="underline"></span>
                                    </a>
                                </li>
                                <li class="nav-item-inner ms-0" role="presentation">
                                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative" role="tab" aria-selected="false" href="#economyclass" data-bs-toggle="tab" tabindex="-1">
                                        Economy Class (Y)
                                        <span class="underline"></span>
                                    </a>
                                </li>

                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="firstclass" role="tabpanel" aria-labelledby="flightsTab-tab">

                                    <div class="row">

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Capactiy</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row Starts</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row End</label>
                                            <div class="input-group ">
                                                <input  type="Email" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>
                                            </div>


                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Rows
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Seats
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Extra Space
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Flexi Config
                                            </label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input " type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Number Of Decks
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <span class="d-flex">

                                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">

                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade " id="businessclass" role="tabpanel" aria-labelledby="flightsTab-tab">

                                    <div class="row">

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Capactiy</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row Starts</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row End</label>
                                            <div class="input-group ">
                                                <input  type="Email" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>
                                            </div>


                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Rows
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Seats
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Extra Space
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Flexi Config
                                            </label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input " type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Number Of Decks
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <span class="d-flex">

                                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">

                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade " id="premiumeconomyclass" role="tabpanel" aria-labelledby="flightsTab-tab">

                                    <div class="row">

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Capactiy</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row Starts</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row End</label>
                                            <div class="input-group ">
                                                <input  type="Email" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>
                                            </div>


                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Rows
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Seats
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Extra Space
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Flexi Config
                                            </label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input " type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Number Of Decks
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <span class="d-flex">

                                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">

                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                            <div class="tab-content">
                                <div class="tab-pane fade " id="economyclass" role="tabpanel" aria-labelledby="flightsTab-tab">

                                    <div class="row">

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Capactiy</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row Starts</label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Row End</label>
                                            <div class="input-group ">
                                                <input  type="Email" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Seat Letters</label>
                                            <div class="d-flex align-items-center">

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>

                                                <div class="input-group w-80px">
                                                    <input  type="text" name="text" autocomplete="off" class="input rounded h-25px w-40px" value="">
                                                </div>
                                            </div>


                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Rows
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Empty Seats
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Extra Space
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>

                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-225px">Flexi Config
                                            </label>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input " type="checkbox" role="switch" id="flexSwitchCheckDefault">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class=" w-375px">Number Of Decks
                                            </label>
                                            <div class="input-group ">
                                                <input  type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
                                            </div>

                                        </div>
                                        <div class="col-sm-10 d-flex mt-4">
                                            <label class="w-375px">Set As Aircraft Default Configuration</label>
                                            <div class="input-group">
                                                <span class="d-flex">

                                                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">

                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="modal-footer pt-0">
                    <div class="col-sm-8 d-flex mt-4 justify-content-end">
                    <button type="button" class="submitButton w-100px" onclick="Aircraftreg_save()">Save Change</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickeditaircraft" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Quick Edit
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">
                    <input type="hidden" id="QeditAcreg">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Name</label>
                            <div class="input-group" >
                                <input type="text" id="Qname" class="rounded input">

                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">MVT Name</label>
                            <div class="input-group" >
                                <input type="text" id="Qmvt_name" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">HEX Code</label>
                            <div class="input-group" >
                                <input type="text" id="Qhex_code" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-150px">Type</label>
                            <div class="input-group ms-6" id="type">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Type</option>
                                    <option value="1">Type 1</option>
                                    <option value="2">Type 2</option>
                                    <option value="3">Type 3</option>
                                    <option value="4">Type 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-150px">Airline</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded" id="Qairline_id">
                                    <option selected="" disabled="">Airline</option>
                                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($airline->id); ?>"><?php echo e($airline->iata.' - '.$airline->icao.' - '.$airline->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer pt-0">
                    <div class=" d-flex ">
                        <button class="submitButton" onclick="Aircraftreg_save()">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active " id="aircraft_reg" role="tabpanel" aria-labelledby="flightsTab-tab">

            <div class="add-button px-0 col-11 ms-0 col-lg-4 text-md-start">
                <!-- <a href="<?php echo e(url('/add-aircraft_reg')); ?>"> -->
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal" data-bs-target="#addNewaircraftreg">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Aircraft
                </button>
                <!-- </a> -->
            </div>

            <div class="row mt-2">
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
            <div class=" table-responsive  ">
                <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle" id="kt_table_aircraft_registration">
                    <thead class="text-center">
                        <tr>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">No</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">AC Reg</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MVT</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">HEX Code</th>
                            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Type</th>
                            <th colspan="3" class="px-5 align-middle" nowrap="nowrap">Airline</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Fleet Type</th>
                            <th colspan="4" class="px-5 align-middle" nowrap="nowrap">Configuration</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Flexi Config</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Engine</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Delivered</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">MSN</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Line Number</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">First Flight</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Status</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Email Forwarding</th>
                            <th rowspan="2" class="px-5 align-middle" nowrap="nowrap">Action</th>


                        </tr>
                        <tr>
                            <th nowrap="nowrap" class="px-5">IATA</th>
                            <th nowrap="nowrap" class="px-5">ICAO</th>
                            <th nowrap="nowrap" class="px-5">Subfleet</th>
                            <th nowrap="nowrap" class="px-5">Name</th>
                            <th nowrap="nowrap" class="px-5">IATA</th>
                            <th nowrap="nowrap" class="px-5">ICAO</th>
                            <th nowrap="nowrap" class="px-5">F</th>
                            <th nowrap="nowrap" class="px-5">C</th>
                            <th nowrap="nowrap" class="px-5">W</th>
                            <th nowrap="nowrap" class="px-5">Y</th>
                        </tr>
                    </thead>

                </table>
            </div>

        </div>
        <div class="tab-pane fade " id="certificates" role="tabpanel" aria-labelledby="flightsTab-tab">


        </div>
        <div class="tab-pane fade " id="engine" role="tabpanel" aria-labelledby="flightsTab-tab">


        </div>
    </div>
    <?php $__env->startPush('scripts'); ?>

    <script>
        $(document).ready(function() {
            var AT_REGtable = $('#kt_table_aircraft_registration').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": "<?php echo e(route('admin.Aircraft_reg_index')); ?>",
                "pageLength": 500,
                "columns": [{
                        "data": "id"
                    },
                    {
                        "data": "name",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "mvt_name",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "hex_code",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "iata_code",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "icao_code",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "render": function(data, type, row) {
                            var Subfleet = ["-"];
                            return Subfleet;
                        }
                    },
                    {
                        "data": "airline_name",
                        "class": "text-nowrap px-5  align-middle"
                    },
                    {
                        "data": "airline_iata",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "airline_icao",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "render": function(data, type, row) {
                            var fleetTypes = ["NB", "WB"];
                            var randomFleetType = fleetTypes[Math.floor(Math.random() * fleetTypes.length)];

                            return randomFleetType;
                        }
                    },
                    {
                        "data": "config_a",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "config_c",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "config_w",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "config_y",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "flexi_config",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "engine_id",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "delivery_date",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "msn",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "line_number",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "first_flight",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "airframe_status",
                        "class": "text-nowrap px-5",
                        "render": function(data, type, row) {
                            return data ? data : "-";
                        }
                    },
                    {
                        "data": "stop_emails",
                        "render": function(data, type, row) {
                            if (data === null || data === 0) {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg text-danger w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path>' +
                                    '</svg>';
                            } else {
                                return '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg text-success w-15px h-16px" viewBox="0 0 16 16">' +
                                    '<path d="M6.61 11.22a.75.75 0 0 0 1.08 0l5.5-5.5a.75.75 0 0 0-1.06-1.06L7.5 9.44 5.97 7.91a.75.75 0 0 0-1.06 1.06l2.5 2.5z"></path>' +
                                    '</svg>';
                            }
                        }
                    },
                    {
                        "data": null,
                        "class": "text-nowrap px-5",
                        "orderable": false,
                        "searchable": false,
                        "render": function(data, type, row) {
                            var editBtnId = 'editBtn_' + row.id;
                            var deleteBtnId = 'deleteBtn_' + row.id;
                            return   '<button type="button" class="blueBtn rounded-start">Show Flight</button>' +
                                    '<button id="' + editBtnId + '" class="editBtn" onclick="editAircraftreg(' + row.id + ')">Edit</button>' +
                                    '<button type="button" class="greenBtn">View</button>'+
                                    '<button type="button" id="' + editBtnId + '" class="editBtn" onclick="QuickeditAircraftreg(' + row.id + ')">Quick Edit</button>' +
                                     '<button type="button" class="deleteBtn rounded-end">Remove</button>'
                        }

                    },

                ]
            });
            $('[data-kt-docs-table-filter="search"]').on('keyup', function() {

                var searchText = $(this).val();

                AT_REGtable.search(searchText).draw();
            });

        });
        function Aircraftreg_save() {
            const id = document.getElementById('editAcreg').value;
            const name = document.getElementById('name').value;
            const mvt_name = document.getElementById('mvt_name').value;
            const hex_code = document.getElementById('hex_code').value;
            const airline_id = document.getElementById('airline_id').value;
            const delivery_date = document.getElementById('delivery_date').value;
            const description = document.getElementById('description').value;
            const msn = document.getElementById('msn').value;
            const line_number = document.getElementById('line_number').value;
            const first_flight = document.getElementById('first_flight').value;
            const noise_category = document.getElementById('noise_category').value;
            const cargo_compartments = document.getElementById('cargo_compartments').value;
            const total_cargo_vol = document.getElementById('total_cargo_vol').value;
            const hourly_flue_comsumption = document.getElementById('hourly_flue_comsumption').value;
            const email_recipients = document.getElementById('email_recipients').value;
            const email_forwarding = document.getElementById('email_forwarding').value;

            const payload = {
                id: id,
                name: name,
                mvt_name: mvt_name,
                hex_code: hex_code,
                airline_id: airline_id,
                delivery_date: delivery_date,
                description: description,
                msn: msn,
                line_number: line_number,
                first_flight: first_flight,
                noise_category: noise_category,
                cargo_compartments: cargo_compartments,
                total_cargo_vol: total_cargo_vol,
                hourly_flue_comsumption: hourly_flue_comsumption,
                email_recipients: email_recipients,
                stop_emails: email_forwarding,
            };

            const method = id ? 'PUT' : 'POST';

            $.ajax({
                type: method,
                url: '/aircraft_registration/' + (id ? 'update/' + id : 'add'),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(payload),
                contentType: 'application/json',
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: 'Aircraft ' + (id ? 'updated' : 'Register') + ' successfully',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    $('#kt_table_aircraft_registration').DataTable().ajax.reload();
                    $('#addNewaircraftreg').modal('hide');
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to ' + (id ? 'update' : 'register') + ' aircraft'
                    });
                }
            });
        }
        var airline_id = <?php echo json_encode($airlines); ?>;

        function populateairlineDatalistdelay(datalist, airlines) {
            $(datalist).empty();

            $.each(airlines, function (index, airline) {
                var optionText = airline.icao + ' | ' + airline.iata + ' | ' + airline.name;
                $(datalist).append('<option data-id="' + airline.id + '">' + optionText + '</option>');
            });
        }
        function editAircraftreg(id) {
            $.ajax({
                url: '/aircraft_registration/edit/' + id,
                type: 'GET',
                success: function(response) {
                    $('#editAcreg').val(response.id);
                    $('#name').val(response.name);
                    $('#mvt_name').val(response.mvt_name);
                    $('#hex_code').val(response.hex_code);
                    $('#airline_id').val(response.airline_id);
                    $('#delivery_date').val(response.delivery_date);
                    $('#description').val(response.description);
                    $('#msn').val(response.msn);
                    $('#line_number').val(response.line_number);
                    $('#first_flight').val(response.first_flight);
                    $('#noise_category').val(response.noise_category);
                    $('#cargo_compartments').val(response.cargo_compartments);

                    $('#addNewaircraftreg').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching aircraft type:', error);
                }
            });
        }
        function QuickeditAircraftreg(id) {
            $.ajax({
                url: '/aircraft_registration/edit/' + id,
                type: 'GET',
                success: function(response) {
                    $('#QeditAcreg').val(response.id);
                    $('#Qname').val(response.name);
                    $('#Qmvt_name').val(response.mvt_name);
                    $('#Qhex_code').val(response.hex_code);
                    $('#Qairline_id').val(response.airline_id);
                    $('#quickeditaircraft').modal('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching aircraft type:', error);
                }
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft_registration\aircraft-registration-home.blade.php ENDPATH**/ ?>