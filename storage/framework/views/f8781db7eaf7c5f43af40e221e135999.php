<form id="updateGeneralForm" action="<?php echo e(route('admin.airline.general', ['id' => $airline->id])); ?>" method="POST"
    enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    
    <div class="container-fluid">
        <div class="row mt-3 justify-content-between">
            <div class="col-lg-4 col-sm-4 mt-9">
                <div class="d-flex content-center mb-3">
                    <label class="w-175px">Logo</label>
                    <input name="logo" type="file" class="input rounded ">
                </div>
                <div class="d-flex content-center">
                    <label class="w-175px">Airline</label>
                    <input type="text" name="group_name" readonly autocomplete="off" class="input rounded"
                        value="<?php echo e($airline->name); ?>">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Country</label>
                    <select class="input rounded w-100 h-25px" name="country_id">
                        <option value="" disabled>Select Country</option>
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
                    <input type="text" name="frequent_flyer" value="<?php echo e($airline->frequent_flyer); ?>"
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
                        value="<?php echo e(date('Y-m-d\TH:i', strtotime($airline->commenced))); ?>" class="input rounded">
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
                    <input type="text" name="websites" value="<?php echo e($airline->websites); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Slogans</label>
                    <input type="text" name="slogans" value="<?php echo e($airline->slogans); ?>" autocomplete="off"
                        class="input rounded">
                </div>
                <div class="d-flex content-center mt-2">
                    <label class="w-175px">Operation Bases</label>
                    <input type="text" name="operation_base" value="<?php echo e($airline->operation_base); ?>"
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
        <!-- <div class="row mt-2">
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="number" name="phone_no" value="655223334" autocomplete="off" class="input rounded">
                    <label class="user-label">Phone No</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="email" name="email" value="sdasdsd@gmail.com" autocomplete="off" class="input rounded">
                    <label class="user-label">Email</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="input-group mt-2">
                    <input required="" type="text" value="" autocomplete="off" class="input rounded">
                    <label class="user-label">SITA</label>
                </div>
            </div>
            <div class="col-lg-3 col-sm-3">
                <div class="d-flex align-items-center mt-1">
                    <button class="button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div> -->
        <button type="submit" create="" id="btnGeneral" class="submitButton mt-4 w-100px"> Edit
            Details</button>

    </div>
</form>

<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function() {
            var contactCounter = <?php echo e($contact_airline->count()); ?>; // Initialize counter for unique IDs

            // Add contact row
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
                if (contactCounter > 1) { // Check if there is more than one contact row
                    $('#contact-container .contact-row:last').remove(); // Remove the last contact row
                    contactCounter--; // Decrement counter
                }
                if (contactCounter == 1) {
                    $('.remove-contact').hide(); // Hide remove button if there is only one row left
                }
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

            var initialAirlineId = $('select[name="airline_id"]').val();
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