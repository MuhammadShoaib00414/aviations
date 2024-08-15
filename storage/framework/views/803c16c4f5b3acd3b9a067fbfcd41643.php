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
        OTP-By Station
    <?php $__env->stopSection(); ?>
    <style>
        label {
            display: inline-block;
            max-width: 100%;
            margin-bottom: 5px;
            text-align: end;
            margin-top: 0.15rem;
            padding-right: 8px;
            font-weight: 500;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            display: inline-block !important;
            max-width: 100% !important;
            text-align: end !important;
            padding-right: 8px !important;
            font-weight: 500 !important;
            color: black
        }

        .mt-1-3 {
            margin-top: 0.35rem
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">OCC</a></li>
                <li><a href="#" aria-current="page">OTP</a></li>
                <li><a href="#">By Station</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex">
            <label class="w-60px">Airline</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airline</option>
                <option value="airline1">Airline 1</option>
                <option value="airline2">Airline 2</option>
                <option value="airline3">Airline 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Airport</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Airport</option>
                <option value="airline1">Airport 1</option>
                <option value="airline2">Airport 2</option>
                <option value="airline3">Airport 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Type</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Type</option>
                <option value="airline1">Type 1</option>
                <option value="airline2">Type 2</option>
                <option value="airline3">Type 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">Sector</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">Select Sector</option>
                <option value="airline1">Sector 1</option>
                <option value="airline2">Sector 2</option>
                <option value="airline3">Sector 3</option>
            </select>
        </div>
        <div class="col-lg-3 col-sm-6 mt-4 px-2  d-flex">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-115px mt-4 fs-5 ms-n2">Flight Number</label>
            <select class="input w-115px rounded h-25px ms-n3">
                <option value="" disabled="" selected="">Select Flight </option>
                <option value="airline1">Flight Number 1</option>
                <option value="airline2">Flight Number 2</option>
                <option value="airline3">Flight Number 3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex pe-2">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">From</label>
            <input type="date" class=" input w-115px rounded h-25px" placeholder="">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2 d-flex  ">
            <label class="w-60px">To </label>
            <input type="date" placeholder="" class="input w-115px rounded h-25px" id="input4">
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex ">
            <input class="form-check-input w-15px h-15px mt-1-3" type="radio">
            <label class="w-45px mt-4 fs-5">Period</label>
            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">1</option>
                <option value="flight2">2</option>
                <option value="flight3">3</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-60px">Month</label>

            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">Jan</option>
                <option value="flight2">Feb</option>
                <option value="flight3">Mar</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-4 px-2  d-flex">
            <label class="w-35px">Year</label>

            <select class="input w-115px rounded h-25px">
                <option value="" disabled="" selected="">None</option>
                <option value="flight1">2023</option>
                <option value="flight2">2022</option>
                <option value="flight3">2021</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-1 d-flex justify-content-end">
            <button type="submit" class="submitButton">
                Submit
            </button>
        </div>
    </div>
    <div class="darkbluebg px-2 py-1 text-light">Punctuality By Station</div>
    <div class="data-table table-responsive  ">
        <table class="table  dataTable no-footer mt-4 align-middle tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">Station</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">FRA</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">HAM</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">DUS</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">MUC</th>
                    <th class="text-center align-middle text-nowrap px-5" colspan="2">STR</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success"></div>
                    </td>
                    <td class="text-start">On-Time</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-success bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 15 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-25"></div>
                    </td>
                    <td class="text-start">Within 30 mins</td>
                    <td>4</td>
                    <td>70%</td>
                    <td>6</td>
                    <td>73%</td>
                    <td>1</td>
                    <td>50%</td>
                    <td>5</td>
                    <td>82%</td>
                    <td>1</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger bg-opacity-50"></div>
                    </td>
                    <td class="text-start">Within 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
                <tr>
                    <td>
                        <div class="colorBox w-60px h-20px bg-danger"></div>
                    </td>
                    <td class="text-start">Above 60 mins</td>
                    <td>12</td>
                    <td>52%</td>
                    <td>2</td>
                    <td>18%</td>
                    <td>5</td>
                    <td>42%</td>
                    <td>13</td>
                    <td>59%</td>
                    <td>2</td>
                    <td>67%</td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="row">
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">On-Time</h4>
                <div id="kt_charts_widget_27"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 15 mins</h4>
                <div id="kt_charts_widget_27_1"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 30 mins</h4>
                <div id="kt_charts_widget_27_2"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card pt-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Within 60 mins</h4>
                <div id="kt_charts_widget_27_3"   class="min-h-auto mb-3 h-250px"></div>
            </div>
        </div>
        <div class="col-lg-4 col-sm-12 mt-4 px-1">
            <div class="card py-4 ps-0 pe-2 pb-0">
                <h4 class="ps-4 mb-0">Above 60 mins</h4>
                <div id="kt_charts_widget_27_4"   class="min-h-auto mb-3 h-250px"></div>
            </div>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\occ\punctuality\by-station.blade.php ENDPATH**/ ?>