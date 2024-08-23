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
        Flight Number
    <?php $__env->stopSection(); ?>
    <div class="navigation my-0 ">
        <div class=" d-flex align-items-start">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="#">Admin</a></li>
                    <li><a href="#" class="secondStep">Flight Numbers</a></li>
                </ul>
            </div>
        </div>
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-2 mt-2" data-bs-toggle="modal"
            data-bs-target="#AddNewFlightNumber">
            <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
            Add New Flight Number
        </button>
    </div>
    <div class="row exportBtnsRow mt-2">
        <div class="col searchCol">
            <div class="d-flex align-items-center position-relative">
                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" id="mySearchButtonDeparture" data-kt-docs-table-filter="search"
                    name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search">
            </div>
        </div>
        <div class="col-sm-5">
            <div class="d-flex justify-content-end exportBtns">
                <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                    data-kt-menu-placement="bottom-end">
                    <i class="ki-duotone ki-exit-down fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export Report
                </button>
                <div id="kt_datatable_export_menu"
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="copy" id="flight_departure_copy">Copy to
                            clipboard</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="excel" id="flight_departure_excel">Export as
                            Excel</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="csv" id="flight_departure_csv">Export as
                            CSV</a>
                    </div>
                    <div class="menu-item px-3">
                        <a class="menu-link px-3" data-kt-export="pdf" id="flight_departure_pdf">Export as
                            PDF</a>
                    </div>
                </div>
                <div id="kt_datatable_export_buttons" class="d-none"></div>
                <div data-kt-docs-table-toolbar="base">
                    <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-filter fs-2">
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
    <div class="table-responsive">
        <table class="table dataTable tableStandard border-top mt-0" id="" role="grid"
            aria-describedby="flightMessages_info">
            <thead class="text-center">
                <tr>
                    <th class="text-center align-middle px-3 text-nowrap w-1">No
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap">Airline
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap">Flight Number
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap">SVC Type
                    </th>
                    <th class="text-center align-middle px-3 text-nowrap">ATC C/S</th>
                    <th class="text-center align-middle px-3 text-nowrap">Departure Airport</th>
                    <th class="text-center align-middle px-3 text-nowrap">Arrival Airport</th>
                    <th class="text-center align-middle px-3 text-nowrap">Direction</th>
                    <th class="text-center align-middle px-3 text-nowrap">Duration</th>
                    <th class="text-center align-middle px-3 text-nowrap">Distance,km</th>
                    <th class="text-center align-middle px-3 text-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        10
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>FRA</td>
                    <td>CUN</td>
                    <td>inbound</td>
                    <td></td>
                    <td>8604</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
                <tr>
                    <td>2
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        10
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>CUN</td>
                    <td>FRA</td>
                    <td>Outbound</td>
                    <td></td>
                    <td>8604</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
                <tr>
                    <td>3
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        10
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>CUN</td>
                    <td>FRA</td>
                    <td>inbound</td>
                    <td></td>
                    <td>8655</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
                <tr>
                    <td>4
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        1031
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>FRA</td>
                    <td>CUN</td>
                    <td>Outbound</td>
                    <td></td>
                    <td>6674</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
                <tr>
                    <td>5
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        1055
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>FRA</td>
                    <td>CUN</td>
                    <td>inbound</td>
                    <td></td>
                    <td>7304</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
                <tr>
                    <td>6
                    </td>
                    <td nowrap="nowrap">4Y - Eurowings Discover</td>
                    <td>
                        11
                    </td>
                    <td><a href="http://127.0.0.1:8000/Flight-Tracker">Empty</a></td>
                    <td></td>
                    <td>FRA</td>
                    <td>CUN</td>
                    <td>Outbound</td>
                    <td></td>
                    <td>9104</td>


                    <td nowrap="nowrap">
                        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
                            <a href="<?php echo e(url('/Show-Flight')); ?>">
                                <button type="button" class="greenBtn rounded-start">Show Flights</button></a>
                            <button type="button" class="editBtn" data-bs-toggle="modal"
                                data-bs-target="#EditFlightNumber">Edit</button>
                            <button type="button" class="deleteBtn rounded-end">Delete</button>
                        </div>
                    </td>

                </tr>
            </tbody>
        </table>
    </div>
    <div class="modal fade " id="AddNewFlightNumber" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>"height="35px">
                            Add New Flight Number
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Flight Type</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Flight Type</option>
                                    <option value="1">Flight Type 1</option>
                                    <option value="2">Flight Type 2</option>
                                    <option value="3">Flight Type 3</option>
                                    <option value="4">Flight Type 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Airline</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Airline</option>
                                    <option value="1">Airline 1</option>
                                    <option value="2">Airline 2</option>
                                    <option value="3">Airline 3</option>
                                    <option value="4">Airline 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Flight Number</label>
                            <div class="input-group ms-11">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Departure Airport</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Departure Airport</option>
                                    <option value="1">Departure Airport 1</option>
                                    <option value="2">Departure Airport 2</option>
                                    <option value="3">Departure Airport 3</option>
                                    <option value="4">Departure Airport 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Arrival Airport</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Department</option>
                                    <option value="1">Arrival Airport 1</option>
                                    <option value="2">Arrival Airport 2</option>
                                    <option value="3">Arrival Airport 3</option>
                                    <option value="4">Arrival Airport 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Direction</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Direction</option>
                                    <option value="1">Direction 1</option>
                                    <option value="2">Direction 2</option>
                                    <option value="3">Direction 3</option>
                                    <option value="4">Direction 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Duration (mins)</label>
                            <div class="input-group ms-7">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Distance (km)</label>
                            <div class="input-group ms-7">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer pt-0">
                    <div class=" d-flex mt-4">
                        <button class="submitButton">Add</button>
                        <!-- <button type="button" aria-hidden="true" class="submitButton submitButton-red" data-bs-dismiss="modal" aria-label="Close">Back</button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="EditFlightNumber" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>"
                                height="35px">
                            Edit Flight Number
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                </div>
                <div class="modal-body">
                    <div class="row">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Flight Type</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Flight Type</option>
                                    <option value="1">Flight Type 1</option>
                                    <option value="2">Flight Type 2</option>
                                    <option value="3">Flight Type 3</option>
                                    <option value="4">Flight Type 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Airline</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Airline</option>
                                    <option value="1">Airline 1</option>
                                    <option value="2">Airline 2</option>
                                    <option value="3">Airline 3</option>
                                    <option value="4">Airline 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Flight Number</label>
                            <div class="input-group ms-11">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">ATC C/S</label>
                            <div class="input-group ms-11">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Departure Airport</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Departure Airport</option>
                                    <option value="1">Departure Airport 1</option>
                                    <option value="2">Departure Airport 2</option>
                                    <option value="3">Departure Airport 3</option>
                                    <option value="4">Departure Airport 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Arrival Airport</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Department</option>
                                    <option value="1">Arrival Airport 1</option>
                                    <option value="2">Arrival Airport 2</option>
                                    <option value="3">Arrival Airport 3</option>
                                    <option value="4">Arrival Airport 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Direction</label>
                            <div class="input-group ms-6">
                                <select type="text" class="input rounded">
                                    <option selected="" disabled="">Direction</option>
                                    <option value="1">Direction 1</option>
                                    <option value="2">Direction 2</option>
                                    <option value="3">Direction 3</option>
                                    <option value="4">Direction 4</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Duration (mins)</label>
                            <div class="input-group ms-7">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-200px">Distance (km)</label>
                            <div class="input-group ms-7">
                                <input type="Password" class="rounded input">
                            </div>
                        </div>

                    </div>

                </div>
                <div class="modal-footer pt-0">
                    <div class=" d-flex mt-4">
                        <button class="submitButton w-100px">Save Changes</button>
                        <!-- <button type="button" aria-hidden="true" class="submitButton submitButton-red" data-bs-dismiss="modal" aria-label="Close">Back</button> -->
                    </div>
                </div>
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
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\flight-number\Flight-Number.blade.php ENDPATH**/ ?>