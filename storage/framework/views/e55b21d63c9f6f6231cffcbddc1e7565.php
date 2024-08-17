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
    <style>
        #editor-preview-container {
            display: flex;
        }

        #editor-container {
            flex: 1;
        }

        #editor-preview {
            flex: 1;
            text-align: center;
            padding-left: 20px;
        }

        #cropped-preview {
            max-width: 100%;
            border: 1px solid #ddd;
            padding: 5px;
        }

        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .button-container .btn {
            margin: 5px;
        }

        #imageEditorModal .modal-dialog {
            max-width: 900px;
        }

        #editor-container {
            flex: 2;
        }

        #editor-preview {
            flex: 1;
            text-align: center;
            margin-left: 20px;
        }

        #cropped-preview {
            max-width: 100%;
            border: 1px solid #ccc;
            padding: 5px;
        }

        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .button-container .btn {
            min-width: 100px;
            margin: 5px;
        }
    </style>
    <style>
        #editor-preview-container {
            display: flex;
        }

        #editor-container {
            flex: 1;
        }

        #editor-preview {
            flex: 1;
            text-align: center;
            padding-left: 20px;
        }

        #cropped-preview {
            max-width: 100%;
            border: 1px solid #ddd;
            padding: 5px;
        }

        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .button-container .btn {
            margin: 5px;
        }

        #imageEditorModal .modal-dialog {
            max-width: 900px;
        }

        #editor-container {
            flex: 2;
        }

        #editor-preview {
            flex: 1;
            text-align: center;
            margin-left: 20px;
        }

        #cropped-preview {
            max-width: 100%;
            border: 1px solid #ccc;
            padding: 5px;
        }

        .button-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .button-container .btn {
            min-width: 100px;
            margin: 5px;
        }
    </style>

    <?php $__env->startSection('title'); ?>
    Airline Setting
    <?php $__env->stopSection(); ?>

    <div class="d-flex align-items-start">

        <!-- <button type="button" id="edit-button" class="button mt-2">Edit Image</button> -->



        <!-- <button type="button" id="edit-button" class="button mt-2">Edit Image</button> -->


        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airline Details</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>

    <!-- Modal Structure -->


    <!-- Modal Structure -->



    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="card p-5">
        <div class="tabLowerTrc1 rounded p-1">
            <form id="settingsForm" enctype="multipart/form-data" method="POST"
                action="<?php echo e(route('admin.airline-settings.store')); ?>">
            <form id="settingsForm" enctype="multipart/form-data" method="POST"
                action="<?php echo e(route('admin.airline-settings.store')); ?>">
                <?php echo csrf_field(); ?>
                <?php
                    $id = Request::segment(2);
                ?>

                <div class="d-flex content-center mb-3">
                    <label class="w-175px">Logo</label>
                    <input style="width:20%" id="logo-input" name="logo" type="file" class="input rounded">
                </div>
                <div class="d-flex content-center">
                    <label class="w-175px">Logo Preview</label>
                    <img id="logo-preview" src="" alt="Logo Preview" style="max-width: 150px; display: none;">
                </div>
                <div id="imageEditorModal" class="modal fade" tabindex="-1" role="dialog"
                    aria-labelledby="imageEditorModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header darkbluebg text-white py-0 px-2">
                                <h5 class="modal-title fs-6 text-white fw-light" id="imageEditorModalLabel">
                                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                                    Edit Image
                                </h5>
                                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body"
                                style="display: flex; justify-content: space-between; align-items: center;">
                                <div id="editor-container" style="flex: 2;">
                                    <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
                                </div>
                                <div id="editor-preview" style="flex: 1; text-align: center; margin-left: 20px;">
                                    <img id="cropped-preview" src="" alt="Cropped Image Preview"
                                        style="max-width: 100%; border: 1px solid #ccc;">
                                </div>
                            </div>
                            <div class="modal-footer py-3">
                                <div class="button-container">
                                    <div class="row">
                                        <div class="col-9">
                                            <button class="submitButton w-100px" type="button" id="zoom-in">Zoom In</button>
                                            <button class="submitButton w-100px" type="button" id="move-up">Move Up</button>

                                            <button class="submitButton w-100px" type="button" id="move-right">Move Right</button>
                                            <button class="submitButton w-100px" type="button" id="rotate-right">Rotate Right</button>

                                            <button class="submitButton w-100px" type="button" id="scale-x">Flip Horizontal</button>
                                            <button class="submitButton w-100px" type="button" id="zoom-out">Zoom Out</button>
                                            <button class="submitButton w-100px" type="button" id="move-down">Move Down</button>

                                            <button class="submitButton w-100px" type="button" id="move-left">Move Left</button>
                                            <button class="submitButton w-100px" type="button" id="rotate-left">Rotate Left</button>
                                            <button class="submitButton w-100px" type="button" id="scale-y">Flip Vertical</button>
                                        </div>
                                        <div class="col-3">
                                            <button class="submitButton submitButton-red" type="button" id="reset">Reset</button>
                                            <button class="submitButton submitButton-green w-90px" type="button" id="save-button">Save Image</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="col-lg-2 col-sm-6">
                    <?php
                        $id = request('id');

                        $GLOBALS['airline'] = $airline->where('id', $id)->first();

                        $imagePath = $GLOBALS['airline']
                            ? asset('storage/airline_img/' . $GLOBALS['airline']->picture)
                            : null;
                    ?>


                    <?php if($imagePath): ?>
                        <img class="logo-img w-125px" src="<?php echo e($imagePath); ?>" alt="">
                    <?php endif; ?>
                </div>

                <label for="keywords">Keywords:</label>
                <select class="form-control" id="keywords" name="keywords[]" multiple="multiple">
                    <?php if($airlineSetting && $airlineSetting->keywords): ?>
                        <?php $__currentLoopData = $airlineSetting->keywords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($keyword); ?>" selected><?php echo e($keyword); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                    <?php if($airlineSetting && $airlineSetting->keywords): ?>
                        <?php $__currentLoopData = $airlineSetting->keywords; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $keyword): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($keyword); ?>" selected><?php echo e($keyword); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                </select>


                <input name="ticket_id" type="hidden" value="<?php echo e($id); ?>">


                <input name="ticket_id" type="hidden" value="<?php echo e($id); ?>">
                <button class="submitButton w-100px" type="submit" id="btnsla">Save Changes</button>
            </form>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('logo-input');
            const logoPreview = document.getElementById('logo-preview');
            const imageToEdit = document.getElementById('image-to-edit');
            const saveButton = document.getElementById('save-button');
            const rotateLeftButton = document.getElementById('rotate-left');
            const rotateRightButton = document.getElementById('rotate-right');
            const zoomInButton = document.getElementById('zoom-in');
            const zoomOutButton = document.getElementById('zoom-out');
            const moveLeftButton = document.getElementById('move-left');
            const moveRightButton = document.getElementById('move-right');
            const moveUpButton = document.getElementById('move-up');
            const moveDownButton = document.getElementById('move-down');
            const scaleXButton = document.getElementById('scale-x');
            const scaleYButton = document.getElementById('scale-y');
            const resetButton = document.getElementById('reset');
            const croppedPreview = document.getElementById('cropped-preview');
            let cropper;

            logoPreview.style.display = 'none';

            function openModalWithCropper(imageSrc) {
                imageToEdit.src = imageSrc;
                $('#imageEditorModal').modal('show');
                $('#imageEditorModal').on('shown.bs.modal', function () {
                    if (cropper) {
                        cropper.destroy();
                    }
                    cropper = new Cropper(imageToEdit, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1,
                        scalable: true,
                        zoomable: true,
                        movable: true,
                        rotatable: true,
                        crop: function () {
                            updatePreview();
                        }
                    });
                });
            }

            function updatePreview() {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 150,
                        height: 150
                    });
                    const dataURL = canvas.toDataURL('image/png');
                    croppedPreview.src = dataURL;
                }
            }

            fileInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        openModalWithCropper(e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });

            saveButton.addEventListener('click', function () {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 800,
                        height: 800
                    });
                    const dataURL = canvas.toDataURL('image/png');
                    logoPreview.src = dataURL;
                    logoPreview.style.display = 'block';

                    $('#imageEditorModal').modal('hide');

                    canvas.toBlob(function (blob) {
                        const editedFile = new File([blob], fileInput.files[0].name, {
                            type: 'image/png'
                        });

                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(editedFile);
                        fileInput.files = dataTransfer.files;
                    });

                    cropper.destroy();
                    cropper = null;
                }
            });

            rotateLeftButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(-90);
                    updatePreview();
                }
            });

            rotateRightButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(90);
                    updatePreview();
                }
            });

            zoomInButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(0.1);
                    updatePreview();
                }
            });

            zoomOutButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(-0.1);
                    updatePreview();
                }
            });

            moveLeftButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(-10, 0);
                    updatePreview();
                }
            });

            moveRightButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(10, 0);
                    updatePreview();
                }
            });

            moveUpButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(0, -10);
                    updatePreview();
                }
            });

            moveDownButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(0, 10);
                    updatePreview();
                }
            });

            scaleXButton.addEventListener('click', function () {
                if (cropper) {
                    const scaleX = cropper.getData().scaleX * -1;
                    cropper.scaleX(scaleX);
                    updatePreview();
                }
            });

            scaleYButton.addEventListener('click', function () {
                if (cropper) {
                    const scaleY = cropper.getData().scaleY * -1;
                    cropper.scaleY(scaleY);
                    updatePreview();
                }
            });

            resetButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.reset();
                    updatePreview();
                }
            });

            $('#imageEditorModal').on('hidden.bs.modal', function () {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });
        });


    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fileInput = document.getElementById('logo-input');
            const logoPreview = document.getElementById('logo-preview');
            const imageToEdit = document.getElementById('image-to-edit');
            const saveButton = document.getElementById('save-button');
            const rotateLeftButton = document.getElementById('rotate-left');
            const rotateRightButton = document.getElementById('rotate-right');
            const zoomInButton = document.getElementById('zoom-in');
            const zoomOutButton = document.getElementById('zoom-out');
            const moveLeftButton = document.getElementById('move-left');
            const moveRightButton = document.getElementById('move-right');
            const moveUpButton = document.getElementById('move-up');
            const moveDownButton = document.getElementById('move-down');
            const scaleXButton = document.getElementById('scale-x');
            const scaleYButton = document.getElementById('scale-y');
            const resetButton = document.getElementById('reset');
            const croppedPreview = document.getElementById('cropped-preview');
            let cropper;

            logoPreview.style.display = 'none';

            function openModalWithCropper(imageSrc) {
                imageToEdit.src = imageSrc;
                $('#imageEditorModal').modal('show');
                $('#imageEditorModal').on('shown.bs.modal', function () {
                    if (cropper) {
                        cropper.destroy();
                    }
                    cropper = new Cropper(imageToEdit, {
                        aspectRatio: 1,
                        viewMode: 1,
                        autoCropArea: 1,
                        scalable: true,
                        zoomable: true,
                        movable: true,
                        rotatable: true,
                        crop: function () {
                            updatePreview();
                        }
                    });
                });
            }

            function updatePreview() {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 150,
                        height: 150
                    });
                    const dataURL = canvas.toDataURL('image/png');
                    croppedPreview.src = dataURL;
                }
            }

            fileInput.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        openModalWithCropper(e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });

            saveButton.addEventListener('click', function () {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 800,
                        height: 800
                    });
                    const dataURL = canvas.toDataURL('image/png');
                    logoPreview.src = dataURL;
                    logoPreview.style.display = 'block';

                    $('#imageEditorModal').modal('hide');

                    canvas.toBlob(function (blob) {
                        const editedFile = new File([blob], fileInput.files[0].name, {
                            type: 'image/png'
                        });

                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(editedFile);
                        fileInput.files = dataTransfer.files;
                    });

                    cropper.destroy();
                    cropper = null;
                }
            });

            rotateLeftButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(-90);
                    updatePreview();
                }
            });

            rotateRightButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.rotate(90);
                    updatePreview();
                }
            });

            zoomInButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(0.1);
                    updatePreview();
                }
            });

            zoomOutButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.zoom(-0.1);
                    updatePreview();
                }
            });

            moveLeftButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(-10, 0);
                    updatePreview();
                }
            });

            moveRightButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(10, 0);
                    updatePreview();
                }
            });

            moveUpButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(0, -10);
                    updatePreview();
                }
            });

            moveDownButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.move(0, 10);
                    updatePreview();
                }
            });

            scaleXButton.addEventListener('click', function () {
                if (cropper) {
                    const scaleX = cropper.getData().scaleX * -1;
                    cropper.scaleX(scaleX);
                    updatePreview();
                }
            });

            scaleYButton.addEventListener('click', function () {
                if (cropper) {
                    const scaleY = cropper.getData().scaleY * -1;
                    cropper.scaleY(scaleY);
                    updatePreview();
                }
            });

            resetButton.addEventListener('click', function () {
                if (cropper) {
                    cropper.reset();
                    updatePreview();
                }
            });

            $('#imageEditorModal').on('hidden.bs.modal', function () {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });
        });


    </script>
    <script>
        $(document).ready(function () {
        $(document).ready(function () {
            $('#keywords').select2({
                tags: true,
                tags: true,
                tokenSeparators: [',', ' '],
                placeholder: 'Select or add keywords',
                allowClear: true
                placeholder: 'Select or add keywords',
                allowClear: true
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $('.close').click(function () {
                $('#imageEditorModal').modal('hide');
            });
        });

    </script>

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