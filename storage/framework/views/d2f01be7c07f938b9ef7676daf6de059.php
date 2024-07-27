<div class="modal fade" id="kt_modal_add_aircraft_reg" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered">
        <!--begin::Modal content-->
        <div class="modal-content" style="background: #F4F6FC;">



































































































































































































            <!--end::Modal body-->
            <!--begin::Form new design-->
            <form id="kt_modal_add_aircraft_reg" class="form" action="#" wire:submit.prevent="submit" enctype="multipart/form-data">
            <div class="modal-header"
                 style="background: #4e54c8;color: white !important;font-weight: 0 !important;padding: 5px !important;">
                <h5 class="modal-title" id="toddlersLabel" style="width: 39%;color: white;font-size: 17px;font-weight: 100 !important;"> Add New Aircraft</h5>
                <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                        <?php echo getIcon('cross','fs-1'); ?>

                    </div>
                <!--end::Close-->
            </div>
            <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 form-group">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C Registration</label>
                            <input type="text" wire:model.defer="rname" name="rname" placeholder="Registration Name" style="width: 60%;">
                        </div>
                            <?php $__errorArgs = ['rname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">A/C Type</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Aircraft Type</option>
                                <?php $__currentLoopData = $aircraftType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>"><?php echo e($name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['aircraft_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Sub Fleet</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;"></select>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airline</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;"  wire:model="airline">
                                <option disabled selected>Select Airline</option>
                                <?php $__currentLoopData = $airlinelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>"><?php echo e($name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['airline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Engine</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Engine</option>
                                    <?php $__currentLoopData = $enginelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($key); ?>"><?php echo e($name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['engine'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Cons. Number MSN</label>
                            <input type="text" wire:model.defer="cn_msn" name="cn_msn" placeholder="Cons." style="width: 60%;border: none;">
                            <?php $__errorArgs = ['cn_msn'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Line Number</label>
                            <input type="text"  wire:model.defer="line_number" name="line_number" style="width: 60%;border: none;">
                            <?php $__errorArgs = ['line_number'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-danger"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">First Flight</label>
                            <input type="text" style="width: 60%;border: none;">
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Airframe  Status</label>
                            <select type="text" style="width: 60%;border: none;height: 22px;">
                                <option disabled selected>Select Airframe </option>
                                <?php $__currentLoopData = $airframelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $name): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>"><?php echo e($name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                                <?php $__errorArgs = ['airframe'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-sm-12">
                            <label style="margin-left: 3%;background: #f0f0f0;padding: 0px 0px 0px 10px;width: 30%;text-align: left;">Config</label>
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">F</label>
                                <input type="text" wire:model.defer="conf_f" name="conf_f"  style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">C</label>
                                <input type="text" wire:model.defer="conf_c" name="conf_c"  style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">W</label>
                                <input type="text" style="width: 7%;border: none;">
                            <label style="/* margin-left: 3%; *//* background: #f0f0f0; */padding: 0px 0px 0px 10px;width: 6%;lign: left;">Y</label>
                                <input type="text" style="width: 7%;border: none;">

                                <?php $__errorArgs = ['conf_c'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                <?php $__errorArgs = ['conf_f'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-danger"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                <div class="modal-footer">


                    <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal" aria-label="Close" wire:loading.attr="disabled">Discard</button>
                    <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
                        <span class="indicator-label" wire:loading.remove>Submit</span>
                        <span class="indicator-progress" wire:loading wire:target="submit">
                        Please wait...
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                    </button>
                </div>
            </div>
            </form>
            <!--end::Form  new design-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\livewire\aircraft\add-aircraft-modal.blade.php ENDPATH**/ ?>