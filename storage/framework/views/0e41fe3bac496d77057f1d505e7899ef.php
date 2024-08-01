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
    Organisation
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Organisation</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-2 col-sm-6 mt-4 pe-lg-0 d-flex">
            <label class="w-125px">Department</label>
            <select class="input rounded h-25px w-75 " fdprocessedid="wfg5hl">
                <option value="" disabled="" selected="">Select</option>
                <option>Finance</option>
                <option>HR</option>
                <option>Management</option>
                <option>Operations</option>
            </select>
        </div>
        <div class="col-lg-2 col-sm-6 mt-1  d-flex">
         <button class="submitButton ">
            Submit
         </button>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 col-sm-12 mt-5">
            <div class="border scroll-y h-lg-auto mh-650px p-3">
                <h3>
                    Auto Layout Options
                </h3>
                <div class="detailBox">
                    <h5 class="mt-4">Page Fit Mode</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            None
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Width
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Page Height
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Fit to Page
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Print Preview
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Orientation</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Left
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault3"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Right
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Items Vertical Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Top
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Middle
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault4"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Bottom
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">tems Horizontal Alignment</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Vertical
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault5"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Horizontal
                        </span>
                    </div>
                </div>
                <div class="detailBox">
                    <h5 class="mt-4">Leaves Placement</h5>
                    <div class="form-check">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault1">
                        <span class="form-check-label text-dark" for="flexRadioDefault1">
                            Auto
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                           Normal
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Dot
                        </span>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input h-20px w-20px" type="radio" name="flexRadioDefault6"
                            id="flexRadioDefault2" checked>
                        <span class="form-check-label text-dark" for="flexRadioDefault2">
                            Line
                        </span>
                    </div>
                </div>
            </div>

        </div>
        <div class="col-lg-9 col-sm-12 ">
            <ol class="level-3-wrapper list-style-none position-relative d-grid my-0 mx-auto ps-0 w-100">
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                    </ol>
                </li>
                <li class="mt-5">
                    <div class="bg-opacity-25 bg-dark mb-4 rectangle shadow-sm position-relative px-4 py-2">
                        <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                            John Albert | FRA
                        </div>
                        <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-5 text-dark ms-2 mt-2">Station Manager</span>
                        </div>
                    </div>
                    <ol class="level-4-wrapper position-relative w-75 ms-auto list-style-none ps-0">
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                        <li>
                            <h4
                                class="level-4 fw-normal bg-secondary bg-opacity-75 rectangle shadow-sm position-relative px-4 py-2">
                                <div class="blueBtn w-100 rounded text-center py-1 fs-6 mb-3">
                                    Henry William | FRA
                                </div>
                            <div class="d-flex ">
                            <img src="assets/media/avatars/300-15.jpg" height="35px" class="rounded">
                          <span class="fs-7 text-dark ms-2 mt-2">Customer Service Agent</span>
                        </div>
                            </h4>
                        </li>
                    </ol>
                </li>
            </ol>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\organisation\organisation.blade.php ENDPATH**/ ?>