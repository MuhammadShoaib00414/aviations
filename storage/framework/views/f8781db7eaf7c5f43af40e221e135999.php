<form id="updateGeneralForm" action="<?php echo e(route('admin.airline.general', ['id' => $airline->id])); ?>" method="POST"
    enctype="multipart/form-data">

    <?php echo csrf_field(); ?>

    <div class="container-fluid">
        <div class="row mt-3 justify-content-between">
            <div class="col-lg-4 col-sm-4 mt-9">
               <div class="d-flex content-center mb-3">
            <label class="w-175px">Logo</label>
            <input id="logo-input" name="logo" type="file" class="input rounded ">
        </div>
        <div class="d-flex content-center">
            <label class="w-175px">Logo Preview</label>
            <img id="logo-preview" src="" alt="Logo Preview" style="max-width: 100%; display: none;">
        </div>
        <button type="button" id="edit-button" class="button mt-2">Edit Image</button>
        <div id="editor-container" style="display: none;">
            <div>
                <img id="image-to-edit" src="" alt="Image to Edit" style="max-width: 100%;">
            </div>
            <button type="button" id="save-button" class="button mt-2">Save Image</button>
        </div>
                <div class="d-flex content-center">
                    <label class="w-175px">Airline</label>
                    <input type="text" name="group_name" readonly autocomplete="off" class="input rounded"
                        value="<?php echo e($airline->name); ?>">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Country</label>
                    <select class="input rounded w-100 h-25px" name="country_id">
                        <option value="" selected>Select Country</option>
                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($country->id); ?>" <?php if($country->id == $airline->country_id): ?> selected <?php endif; ?>>
                                <?php echo e($country->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Founded</label>
                    <input type="datetime-local" name="founded"
                        value="<?php echo e(date('Y-m-d\TH:i', strtotime($airline->founded))); ?>" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Frequent Flyer</label>
                    <input type="text" name="frequent_flyer" value="<?php echo e($airline->ffp); ?>"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Fleet Size</label>
                    <input type="number" name="fleet_size" value="<?php echo e($airline->fleet_size); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2  ">
                    <label class="w-175px">Destinations</label>
                    <input type="number" name="destinations" value="<?php echo e($airline->destinations); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Key People</label>
                    <input type="text" name="key_people" value="<?php echo e($airline->key_people); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Headquarters</label>
                    <input type="text" name="headquarters" value="<?php echo e($airline->headquarters); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Employees</label>
                    <input type="number" name="employees" value="<?php echo e($airline->employees); ?>" autocomplete="off"
                        class="input rounded">
                </div>

                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Commenced</label>
                    <input type="datetime-local" name="commenced"
                        value="<?php echo e(!empty($airline->$airline->commenced)?date('Y-m-d\TH:i', strtotime($airline->commenced)):''); ?>" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Hubs</label>
                    <input type="text" name="hubs" value="<?php echo e($airline->hubs); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Parent Company</label>
                    <input type="text" name="parent_company" value="<?php echo e($airline->parent_company); ?>"
                        autocomplete="off" class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Websites</label>
                    <input type="text" name="websites" value="<?php echo e($airline->website); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Slogans</label>
                    <input type="text" name="slogans" value="<?php echo e($airline->slogan); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Operation Bases</label>
                    <input type="text" name="operation_base" value="<?php echo e($airline->operating_bases); ?>"
                        autocomplete="off" class="input rounded">
                </div>
            </div>
            <div class="col-lg-7 col-sm-8" id="contact-details">
                <h4>Contact Details</h4>
                <div id="contact-container">
                    <?php if(count($contact_airline) > 0): ?>
                        <?php $__currentLoopData = $contact_airline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $contact): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="row mt-2 contact-row">
                                <div class="col-lg-3 col-sm-6">
                                    <div class="input-group">
                                        <input type="text" name="" value=" " autocomplete="off" class="input rounded h-25px">
                                        <label class="user-label">Name/Department</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="input-group">
                                        <input type="number" name="phone_no[]" value="<?php echo e($contact->phone_no); ?>" autocomplete="off" class="input rounded h-25px">
                                        <label class="user-label">Phone No</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6">
                                    <div class="input-group">
                                        <input type="email" name="email[]" value="<?php echo e($contact->email); ?>" autocomplete="off" class="input rounded h-25px">
                                        <label class="user-label">Email</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <div class="input-group">
                                        <input type="text" name="sita[]" value="<?php echo e($contact->sita); ?>" autocomplete="off" class="input rounded h-25px">
                                        <label class="user-label">SITA</label>
                                    </div>
                                    <div class="d-flex align-items-center ">
                                        <button class="button border-0 bg-transparent remove-contact">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <div class="row mt-2 contact-row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <input type="text" name="" value=" " autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Name/Department</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <input type="number" name="phone_no[]" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Phone No</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="input-group">
                                <input type="email" name="email[]" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">Email</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="input-group">
                                <input type="text" name="sita[]" autocomplete="off" class="input rounded h-25px">
                                <label class="user-label">SITA</label>
                            </div>
                            <div class="d-flex align-items-center">
                                <button class="button border-0 bg-transparent remove-contact">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <div class="d-flex align-items-center">
                    <button class="button border-0 bg-transparent ps-0" id="addContact">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col">

            </div>
        </div>
        <input type="hidden" name="airline_id" value="<?php echo e($airline->id); ?>">
        <button type="submit" create="" id="btnGeneral" class="submitButton mt-4 w-100px"> Edit
            Details</button>

    </div>
</form>

<?php $__env->startPush('scripts'); ?>
 <!-- Include Cropper.js -->
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.css">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@latest/dist/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('logo-input');
    const logoPreview = document.getElementById('logo-preview');
    const editButton = document.getElementById('edit-button');
    const editorContainer = document.getElementById('editor-container');
    const imageToEdit = document.getElementById('image-to-edit');
    const saveButton = document.getElementById('save-button');

    // Initially hide the preview and edit button
    logoPreview.style.display = 'none';
    editButton.style.display = 'none';

    let cropper;

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                logoPreview.src = e.target.result;
                logoPreview.style.display = 'block'; // Show preview
                editButton.style.display = 'block'; // Show edit button
            };
            reader.readAsDataURL(file);
        } else {
            logoPreview.style.display = 'none'; // Hide preview
            editButton.style.display = 'none'; // Hide edit button
        }
    });

    editButton.addEventListener('click', function() {
        if (logoPreview.src) {
            imageToEdit.src = logoPreview.src;
            editorContainer.style.display = 'block';
            
            // Initialize Cropper
            cropper = new Cropper(imageToEdit, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1
            });
        }
    });

    saveButton.addEventListener('click', function() {
        if (cropper) {
            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 800
            });
            const dataURL = canvas.toDataURL('image/png');
            logoPreview.src = dataURL; // Update preview with edited image
            editorContainer.style.display = 'none';
            cropper.destroy(); // Destroy cropper instance
        }
    });
});
</script>
    <script>
        $(document).ready(function() {
            var contactCounter = <?php echo e($contact_airline->count()); ?>;
            $('#addContact').on('click', function(e) {
                e.preventDefault();
                var clonedRow = $('.contact-row').first().clone(); // Clone the first row
                clonedRow.find('input').val(''); // Clear input values in the cloned row
                $('#contact-container').append(clonedRow); // Append cloned row to contact details section
                $('.remove-contact').show(); // Show remove button
                contactCounter++; // Increment counter
            });

            // Remove last added contact row
            $(document).on('click', '.remove-contact', function(e) {
                e.preventDefault();
                if (contactCounter > 0) { // Check if there is more than one contact row
                    $(this).closest('.contact-row').remove();
                    // $('#contact-container .contact-row:last').remove(); // Remove the last contact row
                    contactCounter--; // Decrement counter
                }
                // if (contactCounter == 1) {
                //     $('.remove-contact').hide(); // Hide remove button if there is only one row left
                // }
            });

            function showHideGeneralInformation(airlineId) {
                $.ajax({
                    url: '/admin/airlines/list/' + airlineId,
                    type: 'GET',
                    success: function(data) {
                        $('input[name="founded"]').val(data.founded);
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }

            $('select[name="airline_id"]').change(function() {
                var selectedAirlineId = $(this).val();
                showHideGeneralInformation(selectedAirlineId);
            });

            var initialAirlineId = $('input[name="airline_id"]').val();
            showHideGeneralInformation(initialAirlineId);

            $('#updateGeneralForm').submit(function(event) {
                event.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response.message);
                        var airlineId = $('input[name="airline_id"]').val();
                        $.ajax({
                            url: '/admin/airline/lists/' + airlineId,
                            type: 'GET',
                            success: function(data) {
                                $('#targetDiv').html(data);
                                // location.reload();
                            },
                            error: function(xhr, status, error) {
                                console.error(xhr.responseText);
                            }
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_general.blade.php ENDPATH**/ ?>