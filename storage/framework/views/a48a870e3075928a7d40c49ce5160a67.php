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
    Add Sub Fleet
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">Admin</a></li>
                <li><a href="#">Add Sub Fleet</a></li>
            </ul>
        </div>
    </div>
    <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
        <div class="col no-left-padding">
            <div class="serviceHead d-flex mb-2">
                <div class="w-150px">
                    <label class="serviceHeading">General</label>
                </div>
            </div>
            <div class="row align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">Fleet</label>
                    <div class="input-group w-175px">
                        <select required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                            <option>Fleet 1 </option>
                            <option>Fleet 2</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex col-lg-4 col-sm-6 align-items-center ps-lg-8">
                    <label class="w-125px">Airline / Operator</label>
                    <div class="input-group w-150px">
                        <select required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                            <option>Airline 1 </option>
                            <option>Airline 2</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center ps-3">
                        <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#addoperator">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon blueIcon">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="d-flex col-lg-4 col-sm-6 align-items-center">
                    <label class="w-125px">Subfleet Name</label>
                    <div class="input-group w-175px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>


            </div>
            <div class="row align-items-center mt-4">
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">ICAO Code</label>
                    <div class="input-group w-175px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-4 col-sm-6 align-items-center ps-lg-8">
                    <label class="w-125px">IATA Code</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-5 col-sm-6 align-items-center">
                    <label class="w-100px">Config</label>
                    <label class="w-25px ms-6">F</label>
                    <div class="input-group w-80px">
                        <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded h-25px w-50px" value="">
                    </div>
                    <label class="w-25px">C</label>
                    <div class="input-group w-80px">
                        <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded h-25px w-50px" value="">
                    </div>
                    <label class="w-25px">W</label>
                    <div class="input-group w-80px">
                        <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded h-25px w-50px" value="">
                    </div>
                    <label class="w-25px">Y</label>
                    <div class="input-group w-80px">
                        <input required="" type="text" name="text" autocomplete="off"
                        class="input rounded h-25px w-50px" value="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addoperator" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>"
                        height="35px">
                    Add Operator
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-4">
                <div class="row">
                    <div class="col-sm-12 d-flex mt-2">
                        <label class=" w-200px">Operator Name</label>
                        <div class="input-group">
                            <input type="text" class="rounded input">

                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer py-1">
                <div class=" d-flex mt-4">
                    <button class="submitButton">Add</button>
                    <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                        data-bs-dismiss="modal" aria-label="Close">Back</button>
                </div>
            </div>
        </div>
    </div>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft\add-sub-fleet.blade.php ENDPATH**/ ?>