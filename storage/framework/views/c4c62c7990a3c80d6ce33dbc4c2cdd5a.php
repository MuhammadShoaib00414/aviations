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
        Airlines
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airlines</a></li>
            </ul>
        </div>
    </div>
        <link rel="stylesheet" href="<?php echo e(asset('assets/css/custom.mini.css')); ?>">
        <div class="navigation my-1 ">
            <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
                <li class="nav-item-inner px-0" role="presentation">
                    <button  class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active "
                        data-bs-toggle="tab" href="#handlingairport" aria-selected="true"
                        role="tab" tabindex="-1">
                        Airlines</button>
                </li>
                <li class="nav-item-inner px-0" role="presentation">
                    <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 "
                        data-bs-toggle="tab" id="service_sla" href="#tabstaffloc"
                        aria-selected="false" role="tab" tabindex="-1">
                        Services</button>
                </li>
                <li class="nav-item-inner px-0" role="presentation">
                    <button class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 " data-bs-toggle="tab" href="#tabreports"
                        aria-selected="false" role="tab" tabindex="-1">
                        Reports</button>
                </li>
            </ul>
        </div>

        <div class="tab-content">
            <div class="tab-pane fade show active tableStandard" id="handlingairport" role="tabpanel" aria-labelledby="flightsTab-tab">
                 <?php echo $__env->make('pages.apps.airlines.partials.handling_airlines', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
            <!-- ------------services tab----------- -->
            <div class="tab-pane fade tableStandard" id="tabstaffloc" role="tabpanel" aria-labelledby="flightsTab-tab">
                <?php echo $__env->make('pages.apps.airlines.partials.services', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
                        <!-- ------------report tab----------- -->
            <div class="tab-pane fade tableStandard" id="tabreports" role="tabpanel" aria-labelledby="flightsTab-tab">
                <?php echo $__env->make('pages.apps.airlines.partials.reports', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
<?php $__env->startPush('script'); ?>
        <script>
            document.getElementById("showService").addEventListener("click", function() {
                var serviceContent = document.getElementById("serviceContent");
                var serviceTable = document.getElementById("serviceTable");
                if (serviceContent.style.display === "none") {
                    serviceContent.style.display = "block";
                    serviceTable.style.display = "block";
                } else {
                    serviceContent.style.display = "none";
                    serviceTable.style.display = "none";
                }
            });
        </script>


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
        </script>
        <!-- Include Bootstrap JS (you may need to adjust the path) -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
        <script>
            // JavaScript to handle tab switching
            $(document).ready(function() {
                $("a[data-toggle='tab']").on('shown.bs.tab', function(e) {
                    var target = $(e.target).attr("href"); // Get the current tab's href
                    $(target).css('display', 'block').addClass('active'); // Show the target tab's content
                    $('.tab-content > .tab-pane').not(target).css('display', 'none').removeClass(
                    'active'); // Hide other tab contents
                });
            });
        </script>


        <script>
            $("#kt_datatable_both_scrolls").DataTable({
                "scrollY": 300,
                "scrollX": true




            });
            "use strict";


            // Class definition
            var KTDatatablesExample = function() {
                // Shared variables
                var table;
                var datatable;


                // Private functions
                var initDatatable = function() {
                    // Set date data order
                    const tableRows = table.querySelectorAll('tbody tr');


                    tableRows.forEach(row => {
                        const dateRow = row.querySelectorAll('td');
                        const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT")
                    .format(); // select date from 4th column in table
                        dateRow[3].setAttribute('data-order', realDate);
                    });


                    // Init datatable --- more info on datatables: https://datatables.net/manual/
                    datatable = $(table).DataTable({
                        "info": false,
                        'order': [],
                        'pageLength': 10,
                    });
                }


                // Hook export buttons
                var exportButtons = () => {
                    const documentTitle = 'Customer Orders Report';
                    var buttons = new $.fn.dataTable.Buttons(table, {
                        buttons: [{
                                extend: 'copyHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'excelHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'csvHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'pdfHtml5',
                                title: documentTitle
                            }
                        ]
                    }).container().appendTo($('#kt_datatable_example_buttons'));


                    // Hook dropdown menu click event to datatable export buttons
                    const exportButtons = document.querySelectorAll(
                        '#kt_datatable_example_export_menu [data-kt-export]');
                    exportButtons.forEach(exportButton => {
                        exportButton.addEventListener('click', e => {
                            e.preventDefault();


                            // Get clicked export value
                            const exportValue = e.target.getAttribute('data-kt-export');
                            const target = document.querySelector('.dt-buttons .buttons-' +
                            exportValue);


                            // Trigger click event on hidden datatable export buttons
                            target.click();
                        });
                    });
                }


                // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
                var handleSearchDatatable = () => {
                    const filterSearch = document.querySelector('[data-kt-filter="search"]');
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }


                // Public methods
                return {
                    init: function() {
                        table = document.querySelector('#kt_datatable_example');


                        if (!table) {
                            return;
                        }


                        initDatatable();
                        exportButtons();
                        handleSearchDatatable();
                    }
                };
            }();


            // On document ready
            KTUtil.onDOMContentLoaded(function() {
                KTDatatablesExample.init();
            });
        </script>


        <script>
            // JavaScript to allow both radio buttons to be selected
            document.querySelectorAll('.form-check-input').forEach(function(input) {
                input.addEventListener('click', function() {
                    if (this.checked) {
                        this.setAttribute('data-checked', 'true');
                    } else {
                        this.removeAttribute('data-checked');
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\index.blade.php ENDPATH**/ ?>