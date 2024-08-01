<div class="row">
    <div class="col ms-0 searchCol">
        <div class="d-flex align-items-center position-relative my-1">
            <div class="add-button px-1 col-11 ms-2 col-lg-4 text-md-start">
                <button id="addFlightButton" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2"
                    data-bs-toggle="modal" href="#exampleModalToggle" role="button">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add New Flight No
                </button>
            </div>

        </div>
    </div>
    <div class="col-sm-5 mt-1 m-t-1">
        <div class="d-flex justify-content-end exportBtns">
            <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                data-kt-menu-placement="bottom-end">
                <i class="ki-solid ki-exit-down fs-2">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                Export Report
            </button>
            <div id="kt_datatable_export_menu"
                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                data-kt-menu="true">
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                        clipboard</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                        Excel</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                        CSV</a>
                </div>
                <div class="menu-item px-3">
                    <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                        PDF</a>
                </div>
            </div>
            <div id="kt_datatable_export_buttons" class="d-none"></div>
            <div data-kt-docs-table-toolbar="base">
                <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-solid ki-filter fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Filters
                </button>
                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                    id="kt-toolbar-filter">
                    <div class="px-7 py-5">
                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                    </div>
                    <div class="separator border-gray-200"></div>
                    <div class="px-7 py-5">
                        <section class="mb-10">
                            <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                <select class="form-select form-select-sm form-select-solid" name="filter_status"
                                    id="filter_status">
                                    <option selected="" value="Y">Online</option>
                                    <option value="N">Offline</option>&gt;
                                </select>
                            </div>
                        </section>

                        <div class="d-flex justify-content-end">
                            <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                            <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                data-kt-docs-table-filter="filter">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
    <div class="width100">
        <div class="col-sm-7 d-flex ps-1">
            <input class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                type="checkbox" id="newSelectAllCheckbox" aria-label="Select All">
            <p class="pt-5">Select All</p>
            <button id="newDeleteSelectedBtn"
                class="material-icons ms-4 text-danger fs-3 rounded  delete-selected-btn bg-transparent border-0 ">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="red" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="white" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                </svg>
            </button>
        </div>
    </div>
</div>

<div class="data-table table-responsive align-middle">
    <table class="table mt-4 align-middle" id="kt_table_flightNum">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="px-5" scope="col">Sel</th>
                <th class="px-5" class="align-middle text-center" scope="col">No.</th>
                <th class="px-5" scope="col">Airline</th>
                <th class="px-5" scope="col">Flight Number</th>
                <th class="px-5" scope="col">SVC Type</th>
                <th class="px-5" scope="col">ATC CIS</th>
                <th class="px-5" scope="col">Departure Airport</th>
                <th class="px-5" scope="col">Arrival Airport</th>
                <th class="px-5" scope="col">Direction</th>
                <th class="px-5" scope="col">Duration</th>
                <th class="px-5" scope="col">Distance (km)</th>
                <th class="px-5" scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>
    <div class="modal fade" id="exampleModalToggle" data-bs-backdrop="static" aria-hidden="true"
        aria-labelledby="exampleModalToggleLabel" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add New Flight Number
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Flight Type</label>
                            <div class="input-group ">
                                <select name="flight_type_id" id="flight_type_id" type="text"
                                    class="input rounded">
                                    <option selected disabled>Select Flight Type</option>
                                    <?php $__empty_1 = true; $__currentLoopData = $flighttypes ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $flighttype): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <option value="<?php echo e($flighttype->id); ?>"> <?php echo e($flighttype->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <button class="button ms-2" data-bs-target="#exampleModalToggle2" data-bs-toggle="modal"
                                data-bs-dismiss="modal">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Airline</label>
                            <div class="input-group">
                                <input list="airlineDatalist" name="airline" id="airline" class="input rounded" />
                                <datalist id="airlineDatalist">
                                    <?php $__currentLoopData = $airlines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airline): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option data-id="<?php echo e($airline->id); ?>"><?php echo e($airline->icao); ?> |
                                            <?php echo e($airline->iata); ?> |
                                            <?php echo e($airline->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                        </div>
                        <!-- Departure Airport Dropdown -->
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Departure Airport</label>
                            <div class="input-group">
                                <input list="departureAirportDatalist" name="departure_airport" id="departureAirport"
                                    class="input rounded" />
                                <datalist id="departureAirportDatalist">
                                    <?php $__currentLoopData = $airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option data-id="<?php echo e($airport->id); ?>"><?php echo e($airport->icao_code); ?> |
                                            <?php echo e($airport->iata_code); ?> | <?php echo e($airport->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                        </div>

                        <!-- Arrival Airport Dropdown -->
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Arrival Airport</label>
                            <div class="input-group">
                                <input list="arrivalAirportDatalist" name="arrival_airport" id="arrivalAirport"
                                    class="input rounded" />
                                <datalist id="arrivalAirportDatalist">
                                    <?php $__currentLoopData = $airports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $airport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option data-id="<?php echo e($airport->id); ?>"><?php echo e($airport->icao_code); ?> |
                                            <?php echo e($airport->iata_code); ?> | <?php echo e($airport->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-175px">Direction</label>
                            <div class="input-group">
                                <select name="direction" class="input rounded">
                                    <option selected disabled>Select Direction</option>
                                    <option value="Out-Bound">Out-Bound</option>
                                    <option value="In-Bound">In-Bound</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" name="flight_number" autocomplete="off"
                                    id="flight_number" class="input rounded">
                                <label class="user-label">Flight Number</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="time" name="duration" autocomplete="off"
                                    class="input rounded">
                                <label class="user-label">Duration (mins)</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="number" name="distance" autocomplete="off"
                                    class="input rounded">
                                <label class="user-label">Distance (km)</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <p class="text-danger fs-7 ms-5">*Note that the
                                distance is calculated based on latitude and longitude points at
                                airports and may not be precised</p>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button class="submitButton" id="btnflightNumber">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModalToggle2" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                        Add New Flight Type
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <?php echo csrf_field(); ?>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" name="Flight_type_name" id="flight_type_name"
                                    autocomplete="off" class="input rounded">
                                <label class="user-label">Flight Type Name</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="input-group mt-4">
                                <input required="" type="text" name="code" id="code"
                                    autocomplete="off" class="input rounded">
                                <label class="user-label">Code</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="submitButton w-100px" id="submitBtn" data-bs-target="#exampleModalToggle"
                        data-bs-toggle="modal">Back to first</button>
                </div>
            </div>
        </div>
    </div>

</div>
<?php $__env->startPush('scripts'); ?>
    <script>
        $(document).ready(function() {
            var airlines = <?php echo json_encode($airlines); ?>;


            function populateAirlineDatalist(datalist, airlines) {
                $(datalist).empty();

                $.each(airlines, function(index, airline) {
                    var optionText = airline.icao + ' | ' + airline.iata + ' | ' + airline.name;

                    $(datalist).append('<option data-id="' + airline.id + '">' + optionText + '</option>');
                });
            }

            // Airline
            populateAirlineDatalist('#airlineDatalist', airlines);
            $('#airline').attr('list', 'airlineDatalist');
            var airports = <?php echo json_encode($airports); ?>;

            // Function to populate airports in the datalist
            function populateAirportDatalist(datalist, airports) {
                $(datalist).empty();

                $.each(airports, function(index, airport) {
                    var optionText = airport.icao_code + ' | ' + airport.iata_code + ' | ' + airport.name;

                    $(datalist).append('<option data-id="' + airport.id + '" data-latitude="' + airport
                        .latitude + '" data-longitude="' + airport.longitude + '">' + optionText +
                        '</option>');
                });
            }

            // Departure Airport
            populateAirportDatalist('#departureAirportDatalist', airports);
            $('#departureAirport').attr('list', 'departureAirportDatalist');

            // Arrival Airport
            populateAirportDatalist('#arrivalAirportDatalist', airports);
            $('#arrivalAirport').attr('list', 'arrivalAirportDatalist');
        });




        $(document).ready(function() {
            function calculateDistance(lat1, lon1, lat2, lon2) {
                console.log('Calculating distance...');
                var R = 6371;
                var dLat = (lat2 - lat1) * (Math.PI / 180);
                var dLon = (lon2 - lon1) * (Math.PI / 180);
                var a =
                    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                var distance = R * c;

                distance = Math.round(distance);

                console.log('Distance:', distance);
                return distance;
            }


            $('#btnflightNumber').click(function() {
                var departureAirportInput = $('input[name="departure_airport"]');
                var arrivalAirportInput = $('input[name="arrival_airport"]');

                var departureAirportId = getSelectedAirportId(departureAirportInput,
                    '#departureAirportDatalist');

                var arrivalAirportId = getSelectedAirportId(arrivalAirportInput, '#arrivalAirportDatalist');

                function getSelectedAirportId(inputElement, datalistId) {
                    var enteredValue = inputElement.val().trim().toLowerCase();
                    var matchingOption = $(datalistId + ' option').filter(function() {
                        return $(this).val().trim().toLowerCase() === enteredValue;
                    });

                    if (matchingOption.length > 0) {
                        return matchingOption.data('id');
                    } else {
                        return null;
                    }
                }
                var flightType = $('#flight_type_id').val();
                var airlineInput = $('input[name="airline"]');
                var selectedAirlineId = getSelectedAirlineId(airlineInput, '#airlineDatalist');

                function getSelectedAirlineId(inputElement, datalistId) {
                    var enteredValue = inputElement.val().trim().toLowerCase();
                    var matchingOption = $(datalistId + ' option').filter(function() {
                        return $(this).val().trim().toLowerCase() === enteredValue;
                    });

                    if (matchingOption.length > 0) {
                        return matchingOption.data('id');
                    } else {
                        return null;
                    }
                }


                var direction = $('select[name="direction"]').val();
                var flightNumber = $('input[name="flight_number"]').val();
                var duration = $('input[name="duration"]').val();
                if (departureAirportId && arrivalAirportId) {

                    var departureLat = parseFloat(getSelectedAirportData(departureAirportInput,
                        '#departureAirportDatalist', 'latitude'));
                    var departureLon = parseFloat(getSelectedAirportData(departureAirportInput,
                        '#departureAirportDatalist', 'longitude'));

                    var arrivalLat = parseFloat(getSelectedAirportData(arrivalAirportInput,
                        '#arrivalAirportDatalist', 'latitude'));
                    var arrivalLon = parseFloat(getSelectedAirportData(arrivalAirportInput,
                        '#arrivalAirportDatalist', 'longitude'));

                    function getSelectedAirportData(inputElement, datalistId, dataAttribute) {
                        var enteredValue = inputElement.val().trim().toLowerCase();
                        var matchingOption = $(datalistId + ' option').filter(function() {
                            return $(this).val().trim().toLowerCase() === enteredValue;
                        });

                        if (matchingOption.length > 0) {
                            return matchingOption.data(dataAttribute);
                        } else {
                            return null;
                        }
                    }
                    var distance = calculateDistance(departureLat, departureLon, arrivalLat, arrivalLon);
                    $('input[name="distance"]').val(distance.toFixed(2));

                } else {
                    alert('Please select both departure and arrival airports.');
                }

                var requestData = {
                    id: editedServiceId,
                    departure_airport_id: departureAirportId,
                    arrival_airport_id: arrivalAirportId,
                    flight_type_id: flightType,
                    airline_id: selectedAirlineId,
                    bound: direction,
                    flight_number: flightNumber,
                    duration: duration,
                    distance: distance,
                    _token: "<?php echo e(csrf_token()); ?>",
                };

                $.ajax({
                    type: 'POST',
                    url: '<?php echo e(route('admin.airline.flightnum-add')); ?>',
                    data: requestData,
                    dataType: 'json',
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Flight Numbers Added',
                            text: response.message,
                        });
                        $('select[name="departure_airport_id"]').val('');
                        $('select[name="arrival_airport_id"]').val('');
                        $('#flight_type_id').val('');
                        $('select[name="airline_id"]').val('');
                        $('select[name="direction"]').val('');
                        $('input[name="flight_number"]').val('');
                        $('input[name="duration"]').val('');
                        $('input[name="distance"]').val('');
                        $('#kt_table_flightNum').DataTable().ajax.reload();
                        $('#exampleModalToggle').modal('hide');
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                        clearModalInputs();
                        if (response.success) {}
                    },
                    error: function(error) {
                        alert('Error adding flight type. Please try again.');
                    }
                });

            });

        });
        $('#flnum').on('click', function() {
            if ($.fn.DataTable.isDataTable('#kt_table_flightNum')) {
                $('#kt_table_flightNum').DataTable().destroy();
            }
            var airlineId = window.location.pathname.split('/').pop();
            var FlightNumberTable = $('#kt_table_flightNum').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                lengthChange: false,
                ajax: {
                    url: "<?php echo e(route('admin.flight-number.index')); ?>",
                    data: {
                        airline_id: airlineId
                    },
                    data1: function(d) {
                        d.airline_id = airlineId;

                    },
                    type: "GET",
                },
                columns: [{
                        data: 'sel',
                        name: 'sel',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, full, meta) {
                            return '<input type="checkbox" data-id="' + full.id +
                                '" id="newSelectCheckbox' + meta.row + '">';
                        }
                    },
                    {
                        data: 'flight_type_id',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'airline_name',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'flight_number',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'flight_type_name',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'cs',
                        class: 'text-nowrap'
                    },
                    {

                        data: 'departure_airport_name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'arrival_airport_name',
                        class: 'text-nowrap text-start'
                    },
                    {
                        data: 'bound',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'duration',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'distance',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'actions',
                        class: 'text-nowrap'
                    },

                ],
                select: {
                    style: 'single',
                },
                createdRow: function(row, data, dataIndex) {
                    $('td:eq(1)', row).html(dataIndex + 1);
                },


            });

            $(document).ready(function() {
                $('#newSelectAllCheckbox').on('change', function() {
                    var isChecked = $(this).prop('checked');
                    $('input[id^="newSelectCheckbox"]').prop('checked', isChecked);
                });

                $('#newDeleteSelectedBtn').on('click', function() {
                    var selectedIds = [];

                    $('input[id^="newSelectCheckbox"]:checked').each(function() {
                        selectedIds.push($(this).data('id'));
                    });

                    if (selectedIds.length === 0) {
                        Swal.fire({
                            title: 'No Items Selected',
                            text: 'Please select items to delete.',
                            icon: 'warning',
                        });
                        return;
                    }

                    console.log('Selected IDs:', selectedIds);

                    $.ajax({
                        url: "<?php echo e(route('admin.airline.flight-number.delete_selected')); ?>",
                        type: 'DELETE',
                        data: {
                            ids: selectedIds,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Flight Number has been deleted.',
                                icon: 'success'
                            });
                            document.getElementById('newSelectAllCheckbox').checked =
                                false;
                            FlightNumberTable.ajax.reload();
                        },
                        error: function(error) {
                            console.error(error);
                        }
                    });
                });
            });
        });


        $(document).ready(function() {


            $('#submitBtn').click(function(event) {
                event.preventDefault();

                var name = $('#flight_type_name').val();
                var code = $('#code').val();

                var requestData = {
                    name: name,
                    code: code,
                    _token: "<?php echo e(csrf_token()); ?>",
                };

                $.ajax({
                    type: 'POST',
                    url: '<?php echo e(route('admin.airline.flighttype-add')); ?>',
                    data: requestData,
                    dataType: 'json',
                    success: function(response) {
                        clearModalInputs();
                        Swal.fire({
                            icon: 'success',
                            title: 'Flight Type Added',
                            text: response.message,
                        });
                        if (response.success) {
                            $('#flight_type_id').load(window.location.href +
                                ' #flight_type_id > *');
                        }
                    },
                    error: function(error) {
                        alert('Error adding flight type. Please try again.');
                    }
                });
            });

            $('#backToFirstBtn').click(function() {
                $('form').submit();
            });
        });
        $(document).on('click', '[id^="deleteBtn"]', function() {
            var Id = $(this).data('service-id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'You will not be able to recover this item!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "<?php echo e(route('admin.airline.flight-number.delete', ['id' => ':Id'])); ?>"
                            .replace(':Id', Id),
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function() {
                            // Show success message
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Flight Number has been deleted.',
                                icon: 'success'
                            });

                            $('#kt_table_flightNum').DataTable().ajax.reload();
                        },
                        error: function() {
                            // Optionally, you can handle errors here
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while deleting the Flight Number.',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });
        var editedServiceId;

        $(document).on('click', '[id^="editBtn_"]', function() {
            editedServiceId = $(this).data('service-id');
            console.log('Clicked Edit Button. Service ID:', editedServiceId);

            clearModalInputs();

            var editRoute = "<?php echo e(route('admin.airline-flight-number.edit', ['id' => ':id'])); ?>".replace(':id',
                editedServiceId);

            if (editRoute) {
                editRoute = editRoute.replace(':id', editedServiceId);
                $.ajax({
                    type: 'GET',
                    url: editRoute,
                    success: function(data) {
                        console.log('the data for flight numbers are :', data);
                        $('#serviceId').val(data.id);
                        $('select[name="flight_type_id"]').val(data.flight_type_id);
                        $('input[name="duration"]').val(data.duration);
                        $('select[name="direction"]').val(data.bound);
                        $('input[name="distance"]').val(data.distance);


                        $('#airlineDatalist option').each(function() {
                            if ($(this).data('id') == data.airline_id) {
                                $('#airline').val($(this).text());
                                return false;
                            }
                        });
                        $('#departureAirportDatalist option').each(function() {
                            if ($(this).data('id') == data.departure_airport_id) {
                                $('#departureAirport').val($(this).text());
                                return false;
                            }
                        });
                        $('#arrivalAirportDatalist option').each(function() {
                            if ($(this).data('id') == data.arrival_airport_id) {
                                $('#arrivalAirport').val($(this).text());
                                return false;
                            }
                        });
                        $('input[name="flight_number"]').val(data.flight_number);
                        // Show the modal
                        $('#exampleModalToggle').modal('show');
                    },
                    error: function(error) {
                        console.log('Error fetching data:', error);
                    }
                });
            } else {
                console.log('Edit route is not defined.');
            }
        });

        // Function to clear modal inputs
        function clearModalInputs() {
            $('#serviceId').val('');
            $('select[name="flight_type_id"]').val('');
            $('input[name="duration"]').val('');
            $('select[name="direction"]').val('');
            $('input[name="distance"]').val('');
            $('#airline').val('');
            $('#departureAirport').val('');
            $('#arrivalAirport').val('');
            $('input[name="flight_number"]').val('');
        }
        document.addEventListener("DOMContentLoaded", function() {
            // Find the button by its ID
            var addButton = document.getElementById('addFlightButton');

            // Attach a click event listener to the button
            addButton.addEventListener("click", function() {
                // Find the modal form by its ID
                var modalForm = document.getElementById('flightForm');

                // Reset the form
                clearModalInputs();
            });
        });
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_flight_numbers.blade.php ENDPATH**/ ?>