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
        Add Fleet
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">Admin</a></li>
                <li><a href="#">Add Fleet</a></li>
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
                    <label class="w-125px">Aircraft</label>
                    <div class="input-group w-175px">
                        <select required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                            <option>Boeing 777-300</option>
                            <option>Boeing 320-300</option>
                        </select>

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">Name</label>
                    <div class="input-group w-175px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">ICAO Code</label>
                    <div class="input-group w-175px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">IATA Code</label>
                    <div class="input-group w-175px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-150px" value="">
                    </div>
                </div>

            </div>
            <div class="row align-items-center mt-4">

                <div class="d-flex col-lg-6 col-sm-6 align-items-center">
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
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-125px">flexi Config</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault">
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\aircraft\add-fleet.blade.php ENDPATH**/ ?>