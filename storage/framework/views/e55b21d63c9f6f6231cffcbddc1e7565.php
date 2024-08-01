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
        Airline Setting
    <?php $__env->stopSection(); ?>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airline Details</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>

    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">

    <div class="card p-5">
        <div class="tabLowerTrc1 rounded p-1">
            <form>
                <?php echo csrf_field(); ?>
                <div class="row mb-3 p-3">
                    <div class="col">
                        <div class="serviceHead d-flex mb-2">
                            <div class="w-150px">
                                <label class="serviceHeading fs-5">SLA Setting</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-1 col-sm-6 fs-6">Arrival </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault"
                                    id="flexRadioDefault2" checked>
                                <div class="selectLabel w-100px">
                                    Body Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>Wide</option>
                                        <option>Narrow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault"
                                id="flexRadioDefault1">
                                <div class="selectLabel w-100px">
                                    A/C Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>ABC</option>
                                        <option>DEF</option>
                                        <option>GHI</option>
                                        <option>JKL</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-1 col-sm-6 fs-6">Departure </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault10"
                                    id="flexRadioDefault3" checked>
                                <div class="selectLabel w-100px">
                                    Body Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>Wide</option>
                                        <option>Narrow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault10"
                                id="flexRadioDefault6">
                                <div class="selectLabel w-100px">
                                    A/C Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>ABC</option>
                                        <option>DEF</option>
                                        <option>GHI</option>
                                        <option>JKL</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-1 col-sm-6 fs-6">Turnaround </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Minimum</label>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 fs-6">
                                <div class="input-group">
                                    <input type="number" autocomplete="off" class="input rounded" value="">
                                    <label class="user-label">Staff Required</label>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault11"
                                    id="flexRadioDefault4" checked>
                                <div class="selectLabel w-100px">
                                    Body Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>Wide</option>
                                        <option>Narrow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col d-flex">
                                <input class="form-check-input h-15px w-20px me-3 mt-1" type="radio" name="flexRadioDefault11"
                                id="flexRadioDefault7">
                                <div class="selectLabel w-100px">
                                    A/C Type
                                </div>
                                <div class="input-group">
                                    <select required="" type="text" autocomplete="off"
                                        class="input rounded h-25px">
                                        <option disabled selected>SELECT</option>
                                        <option>ABC</option>
                                        <option>DEF</option>
                                        <option>GHI</option>
                                        <option>JKL</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive border-top border-gray-500">
                    <table class="table  mt-4 align-middle slaSettingTable tableStandard">
                        <thead class="text-center">
                            <tr class="align-middle">
                                <th class="align-middle text-center px-2">No.</th>
                                <th class="px-2" >Body Type</th>
                                <th class="px-2" >A/C Type</th>
                                <th class="px-2">Staff Req</th>
                                <th class="px-2 text-center">Staff Min</th>
                                <th class="px-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="align-middle text-center px-2">1</td>
                                <td class="px-2 text-center" >Wide</td>
                                <td class="px-2 text-center" ></td>
                                <td class="px-2 text-center">10</td>
                                <td class="px-2 text-center">7</td>
                                <td class="px-2 text-center"><a data-bs-target="#slaType" data-bs-toggle="modal"
                                    data-bs-dismiss="modal"><button class="editBtn rounded-start" >Edit</button></a><a><button class="deleteBtn rounded-end">Delete</button></a></td>
                            </tr>

                            <tr>
                                <td class="align-middle text-center px-2">2</td>
                                <td class="px-2 text-center" >Narrow</td>
                                <td class="px-2 text-center" ></td>
                                <td class="px-2 text-center">5</td>
                                <td class="px-2 text-center">3</td>
                                <td class="px-2 text-center"><a data-bs-target="#slaType" data-bs-toggle="modal"
                                    data-bs-dismiss="modal"><button class="editBtn rounded-start" >Edit</button></a><a><button class="deleteBtn rounded-end">Delete</button></a></td>
                            </tr>
                            <tr>
                                <td class="align-middle text-center px-2">3</td>
                                <td class="px-2 text-center" ></td>
                                <td class="px-2 text-center" >ABC63</td>
                                <td class="px-2 text-center">12</td>
                                <td class="px-2 text-center">10</td>
                                <td class="px-2 text-center"><a data-bs-target="#slaType" data-bs-toggle="modal"
                                    data-bs-dismiss="modal"><button class="editBtn rounded-start" >Edit</button></a><a><button class="deleteBtn rounded-end">Delete</button></a></td>
                            </tr>
                            <tr>
                                <td class="align-middle text-center px-2">4</td>
                                <td class="px-2 text-center" ></td>
                                <td class="px-2 text-center" >DEF69</td>
                                <td class="px-2 text-center">15</td>
                                <td class="px-2 text-center">13</td>
                                <td class="px-2 text-center"><a data-bs-target="#slaType" data-bs-toggle="modal"
                                    data-bs-dismiss="modal"><button class="editBtn rounded-start" >Edit</button></a><a><button class="deleteBtn rounded-end">Delete</button></a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </form>
            <button class="submitButton w-100px" type="button" id="btnsla">Save Changes</button>
        </div>
    </div>
    <div class="modal fade" id="slaType" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add Type
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="w-175px">
                                Select Type
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-25px">
                                    <option value="" selected disabled>Select Type</option>

                                    <option>A/C Type</option>

                                    <option>Body Type</option>

                                </select>
                            </div>

                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="w-175px">
                                Name
                            </div>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded ">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4 my-1">
                            <div class="w-175px">
                                Staff Required
                            </div>
                            <div class="input-group">
                                <input required="" type="number" autocomplete="off" class="input rounded ">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4 my-1">
                            <div class="w-175px">
                                Staff Minimun
                            </div>
                            <div class="input-group">
                                <input required="" type="number" autocomplete="off" class="input rounded ">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button id="addServicesBtn" type="button" class="submitButton">Add Type</button>
                </div>
                </form>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_setting.blade.php ENDPATH**/ ?>