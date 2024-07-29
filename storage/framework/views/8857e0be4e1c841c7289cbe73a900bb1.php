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
        Airports
    <?php $__env->stopSection(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airport</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        <li class="nav-item-inner px-0" role="presentation">
            <button
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active" data-bs-toggle="tab" href="#kt_tab_handling_airports" aria-selected="true" role="tab"
                tabindex="-1">Handling Airports</button>
        </li>
        
        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 kt_tab_handling_airlines px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0" data-bs-toggle="tab" href="#kt_tab_handling_airlines" id="handlingAirlines" aria-selected="false" role="tab" tabindex="-1">Handling Airlines</button>
        </li>

        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"data-bs-toggle="tab" href="#kt_tab_staff_locations" aria-selected="false" role="tab" tabindex="-1">Staff Locations</button>
        </li>

        <li class="nav-item-inner px-0" role="presentation">
            <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0" data-bs-toggle="tab" href="#kt_tab_all_airports" id="allAirportTab" aria-selected="false" role="tab" tabindex="-1">All Airports</button>
        </li>
    </ul>

    <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="kt_tab_handling_airports" role="tabpanel">
            <?php echo $__env->make('pages.apps.airport.partials.handling_airports', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="tab-pane fade" id="kt_tab_handling_airlines" role="tabpanel">

            <div class="d-flex justify-content-end" >
                <div class="form-check form-switch d-flex align-items-center" style="position: absolute;top: 185px;">
                    <label class="form-check-label fw-medium" for="ahaSwitch" style="color: var(--bs-body-color); margin-right: 55px;">
                        Edit Airline Handling Airport
                    </label>
                    <input class="form-check-input" style="margin-bottom: 7px;" type="checkbox" role="switch" id="ahaSwitch">
                </div>
            </div>

            <div id="viewAHA">
                <?php echo $__env->make('pages.apps.airport.partials.handling_airlines', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <div id="editAHA" style="display: none;">
                <?php echo $__env->make('pages.apps.airport.partials.edit_handling_airlines', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            
        </div>

        <div class="tab-pane fade" id="kt_tab_staff_locations" role="tabpanel">
            <?php echo $__env->make('pages.apps.airport.partials.staff_locations', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <div class="tab-pane fade" id="kt_tab_all_airports" role="tabpanel">
            <?php echo $__env->make('pages.apps.airport.partials.all_airports', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>

    <div class="modal fade" id="addAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <form id="addAirportForm" action="<?php echo e(route('admin.airport.saveAirport')); ?>">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                            Add New Airport
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2" id="addAirportFormBody">
                        
                    </div>
                    <div class="modal-footer pt-0">
                        <button class="submitButton w-100px">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->startPush('scripts'); ?>
<script>

    $(document).ready(function(){
        $(document).on('change','#ahaSwitch',function(){
            if($(this).is(':checked')) {
                edit_airline_handling_airports();
                $("#edit_airline_handling_airports").click();
                $("#viewAHA").css('display','none');
                $('#editAHA').css('display','block');
            } else {
                airline_handling_airports();
                $("#editAHA").css('display','none');
                $('#viewAHA').css('display','block');
            } 
        });

        $(document).on('click','.addAirport',function(){
            $.ajax({
                url: "<?php echo e(route('admin.airport.addAirportForm')); ?>",
                success: function(response) {
                    $("#addAirportFormBody").html(response);
                    $('[data-control="select2"]').select2({ dropdownParent: "#addAirportForm" })
                    $('#addAirportModal').modal('show');
                    
                },
                error: function(xhr, status, error) {
                    // Handle the error response
                    console.error(error);
                    toastr.error(error);
                }
            });
        });

        $(document).on('submit','#addAirportForm',function(e){
            e.preventDefault(); // Prevent default form submission

            var url = $(this).attr('action');
            var form_data = $(this).serialize();

            $.ajax({
                url: url,
                type: 'POST',
                data: form_data,
                success: function(response) {
                    if (response.status === false) {
                        toastr.error(response.message);
                    } else {
                        $("#addAirportModal").modal('hide');
                        $('#addAirportForm')[0].reset();
                        toastr.success(response.message);
                        allAirportTable.ajax.reload(); // Reload the DataTable
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    toastr.error(error);
                }
            });
        })

        $(document).on('click','.addMoreTerminal3',function(){
            var row = $(this).closest('.modal-body').find('.newAirports3').last();
            var row_clone = row.clone();
            row_clone.find('input').val('');
            row.after(row_clone);
            if($('.terminals3').length > 1){
                $('.t-lable').closest('col-sm-12').addClass('d-flex');
                $('.t-lable').removeClass('w-175px');
                $('.t-lable').addClass('w-183px');
                $('.removeTerminal3').css('display','block');
            }
        });

        $(document).on('click','.removeTerminal3',function(){
            
            $(this).closest('.row').remove();
            if($('.terminals3').length < 2){
                $('.t-lable').closest('row').find('.col-sm-12').removeClass('d-flex');
                $('.t-lable').removeClass('w-183px');
                $('.t-lable').addClass('w-175px');
                $('.removeTerminal3').css('display','none');
            }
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airport\index.blade.php ENDPATH**/ ?>