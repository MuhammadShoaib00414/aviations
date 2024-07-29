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
    Edit-Flights
    <?php $__env->stopSection(); ?>

    <div class="navigation my-0 ">
        <ul class="nav nav-tabs nav-line-tabs mb-5 " role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#handlingairport" aria-selected="true" role="tab" tabindex="-1">Admin / Flight / Edit</a>
            </li>
        </ul>
    </div>
    <h2>H4-404 | 20 Jan 24</h2>
    <h4>SVC TYPE: </h4><br>


            <div class="row align-items-center mt-4">
                <div class="d-flex col align-items-center">
                    <label class="w-lg-90px w-sm-150px me-3">A/C Type</label>
                    <div class="input-group">
                        <select type="text" class="input rounded h-25px w-150px">
                            <option selected disabled>Select A/C Type</option>
                            <option value="1">A/C Type 1</option>
                            <option value="2">A/C Type 2</option>
                            <option value="3">A/C Type 3</option>
                            <option value="4">A/C Type 4</option>
                        </select>
                        <!-- <input required="" type="text" name="text" autocomplete="off" class="input rounded h-25px w-200px" value=""> -->
                    </div>
                </div>
                <div class="d-flex col align-items-center">
                    <label class="w-lg-90px w-sm-150px me-3">A/C REG</label>
                    <div class="input-group">
                        <select type="text" class="input rounded h-25px w-150px">
                            <option selected disabled>Select A/C REG</option>
                            <option value="1">A/C Reg 1</option>
                            <option value="2">A/C Reg 2</option>
                            <option value="3">A/C Reg 3</option>
                            <option value="4">A/C Reg 4</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex col align-items-center">
                    <label class="w-150px me-3">Flight Number</label>
                    <div class="input-group">
                        <select type="text" class="input rounded h-25px w-150px align-items-center">
                            <option selected disabled>Select Flight Number</option>
                            <option value="1">Flight Numbe 1</option>
                            <option value="2">Flight Numbe 2</option>
                            <option value="3">Flight Numbe 3</option>
                            <option value="4">Flight Numbe 4</option>
                        </select>
                    </div>
                </div>
                <div class="d-flex col align-items-center">
                    <label class="w-175px me-3">Manual Flt No</label>
                    <div class="input-group">
                        <input required="" type="checkbox" name="text"  id="toggleInputButton"  autocomplete="off" class="input rounded h-20px" value="">
                    </div>
                </div>
                <div class="col displayNone">

                </div>
            </div>
            <div id="toggleInput" >
                <div class="row justify-content-end">
                    <div class="col-md-3 d-flex mt-4 ">
                        <label class=" w-250px text-danger">New Flight Number</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded h-25px w-125px"
                                value="">
                        </div>
                    </div>
                        <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-4">
                            <label class="w-lg-90px w-sm-150px me-4">From</label>
                            <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                            </div>
                        </div>
                        <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5 me-lg-14 me-md-0">
                            <label class="w-lg-90px w-sm-150px me-4">To</label>
                            <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                            </div>
                        </div>
                    <div class="col-1"></div>
                </div>

            </div>
            <div class="row mt-4 mb-4 align-items-center mt-4">
                <div class="d-flex col-lg-2 col-sm-6 align-items-center">
                    <label class="w-lg-90px w-sm-150px me-4">STD</label>
                    <div class="input-group">

                        <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">PTD</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-150px me-0">ETD</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">ATD</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">ABN</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>

        <div class="row align-items-center mt-4">
                <div class="d-flex col-lg-2 col-sm-6 align-items-center">
                    <label class="w-lg-90px w-sm-150px me-4">STD</label>
                    <div class="input-group">

                        <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">PTD</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-150px me-0">ETA</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">TDN</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-2 col-sm-6 align-items-center ms-5">
                    <label class="w-lg-90px w-sm-150px me-4">ATA</label>
                    <div class="input-group">
                    <input required="" type="datetime-local" name="text" autocomplete="off" class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button class="submitButton w-100px">Save Changes</button>
            </div>





    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <?php $__env->startPush('scripts'); ?>

    <script type="text/javascript">
       $(document).ready(function() {
        $("#toggleInput").hide();

        $("#toggleInputButton").click(function() {
            $("#toggleInput").slideToggle(500);
        });
    });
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flights-admin\Edit-flight.blade.php ENDPATH**/ ?>