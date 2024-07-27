<ul class="nav nav-tabs nav-line-tabs " role="tablist">
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#tabLibrary"
            class="active nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0">
            Library
        </a>
    </li>
    <li class="nav-item-inner" role="presentation">
        <a class=" nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
            role="tab" aria-selected="false" href="#tabFolderStructure" data-bs-toggle="tab" tabindex="-1">
            Folder Structure
        </a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="flightsTab-tab" id="tabLibrary">
        <div class="add-search row align-items-center mt-md-1">
            <div class="add-button px-1 col-11 ms-2 col-lg-4 text-md-start">
                <button id="addLibraryButton" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-toggle="modal"
                    data-target="#addnewlibrarymodal">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Library
                </button>
                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#Create-Folder2">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                    Create Folder
                </button>
            </div>
        </div>
        <ul id="folder-tabs" class="nav nav-tabs nav-line-tabs border-0 mb-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" id="all-folder" data-bs-toggle="tab"
                   class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                    All
                    <span class="underline"></span>
                </a>
            </li>
            <?php $__currentLoopData = $folders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($folder->parent_id === null): ?>
                    <li class="nav-item-inner" role="presentation">
                        <a class=" nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                           role="tab" data-bs-toggle="tab" data-folder-id="<?php echo e($folder->id); ?>">
                            <?php echo e($folder->name); ?>

                            <span class="underline"></span>
                        </a>
                    </li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>


        <div class="tab-content">
            <div class="tab-pane fade show active admin-depart-4" id="tabfra" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <div class="delete-data fw-medium fs-5 dc-desk row align-items-baseline">
                    <div class="width100">
                        <!-- <div class="col-sm-7 d-flex ps-1">
                                <input
                                    class="form-check-input border border-1 border-black mt-6 me-2 select-all-checkbox h-15px w-15px "
                                    type="checkbox" id="selectAllCheckbox" aria-label="Select All">
                                <p class="pt-5">Select All</p>
                                <button
                                    class="material-icons ms-4 text-danger fs-3 rounded  delete-selected-btn bg-transparent border-0 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="red" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="white" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button> -->
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search"
                               class="input rounded py-2 w-250px ps-15" id="searchlibrary" placeholder="Search Library">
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
                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>

                                    <div class="d-flex justify-content-end">
                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content ">
                <div class="tab-pane fade  show active" id="subfoldersTab" role="tabpanel">
                    <ul class="nav nav-tabs nav-line-tabs border-0 mb-4" role="tablist" id="subfoldersTabList">
                    </ul>
                </div>
            </div>
            <div class="data-table table-responsive align-middle">
                <table class="table align-middle" id="kt_table_airline_library2">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th class="px-5" nowrap="nowrap" rowspan="2">Sel</th>
                            <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">No.</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Name</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Abbr</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Category</th>
                            <th class="px-5 text-success" nowrap="nowrap" rowspan="2">Read & Sign</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Location</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Issue Date</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Effected Date</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Edition No</th>
                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                Created
                            </th>
                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                Uploaded
                            </th>
                            <th class="px-5 text-center" nowrap="nowrap" colspan="2">
                                Updated
                            </th>

                            <th class="px-5" nowrap="nowrap" rowspan="2">Attachments</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Actions</th>
                        </tr>
                        <tr>
                            <td class="px-5">Datetime
                            </td>
                            <td class="px-5">User
                            </td>
                            <td class="px-5">Datetime
                            </td>
                            <td class="px-5">User
                            </td>
                            <td class="px-5">Datetime
                            </td>
                            <td class="px-5">User
                            </td>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" role="tabpanel" aria-labelledby="flightsTab-tab" id="tabFolderStructure">
        <div id="accordion">
            <?php $__currentLoopData = $folders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($folder->parent_id === null && $folder->airline_id === $airlineId): ?>
                    <div class="card mt-6">
                        <div class="ps-3  align-items-center" id="heading<?php echo e($folder->id); ?>">
                            <button class="btn btn-link btn-active-color-dark" data-toggle="collapse"
                                data-target="#collapse<?php echo e($folder->id); ?>" aria-expanded="false"
                                aria-controls="collapse<?php echo e($folder->id); ?>">
                                <i class="bi bi-folder fs-3 ps-3"><?php echo e($folder->name); ?></i>
                            </button>
                            <div class="quickAction mt-4 float-end">
                                <i class="fas fa-edit icon mx-2" onclick="editFolder(<?php echo e($folder->id); ?>)"></i>
                                <i class="fas fa-trash icon" onclick="deleteFolder(<?php echo e($folder->id); ?>)"></i>
                            </div>
                        </div>

                        <div id="collapse<?php echo e($folder->id); ?>" class="collapse"
                            aria-labelledby="heading<?php echo e($folder->id); ?>" data-parent="#accordion">
                            <div class="card-body p-3">
                                <?php $__currentLoopData = $folder->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subfolder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class=" row">
                                        <div class="col-11">
                                            <i class="bi bi-folder fs-4 ps-7"><?php echo e($subfolder->name); ?></i>
                                        </div>
                                        <div class="col pe-0">
                                            <div class="float-end">
                                                <i class="fas fa-edit icon mx-2"
                                                    onclick="editFolder(<?php echo e($subfolder->id); ?>)"></i>
                                                <i class="fas fa-trash icon"
                                                    onclick="deleteFolder(<?php echo e($subfolder->id); ?>)"></i>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<div class="modal fade" id="addnewlibrarymodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px" >
                    Add New Item in Library
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px ">Location</label>
                        <div class="dropdown w-100">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="locationDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Select Location
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="locationDropdown">
                                <li>
                                    <input type="checkbox" id="selectAll" class="dropdown-item">
                                    <label for="selectAll">Select All</label>
                                </li>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <input type="checkbox" id="location<?php echo e($location->id); ?>"
                                            class="dropdown-item location-checkbox" value="<?php echo e($location->id); ?>">
                                        <label
                                            for="location<?php echo e($location->id); ?>"><?php echo e($location->iata_code . '-' . $location->icao_code); ?></label>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4" id="nameDiv">
                        <label class="w-175px">Name</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded " value="" id="library_name">
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Abbr</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded " value="" id="library_abbr">
                        </div>

                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Folder</label>
                        <div class="input-group">
                            <select class="form-select input rounded" id="folder_id">
                                <option value="">Select a folder</option>
                                <?php $__currentLoopData = $folders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($folder->id); ?>"><?php echo e($folder->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex">
                        <input type="hidden" id="airline_id" name="airline_id" value="">
                        <input type="hidden" id="library_id" name="library_id" value="">
                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">New Folder</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded " value="" id="new_folder">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Type</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded " value="" id="type">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Issue Date</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                class="input rounded " value="" id="issue_date">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Effective Date</label>
                        <div class="input-group">
                            <input required="" type="date" name="text" autocomplete="off"
                                class="input rounded " value="" id="effective_date">
                        </div>

                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-125px">Read & Sign</label>
                        <div class="input-group ms-6 w-25px">
                        <input required="" type="checkbox" id="toggleInputButton" name="text" autocomplete="off" class="input rounded w-20px h-20px" value="">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Edition No</label>
                        <div class="input-group ">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded " value="" id="edition">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Details / Notes</label>
                        <div class="input-group">
                            <textarea required="" name="text" autocomplete="off" class="input rounded " id="details"></textarea>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button class="submitButton" onclick="library_save()">Add</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Assign Document</h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="assignForm">
                    <div class="form-group">
                        <label for="userSelect">Select User:</label>
                        <select class="form-control target-dropdown" id="userSelect">
                            <?php $__currentLoopData = $users ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="timeLimit">Time Limit:</label>
                        <input type="datetime-local" class="form-control target-time-limit" id="timeLimit">
                    </div>
                    <button type="submit" class="btn btn-primary">Assign</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="Create-Folder2" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="<?php echo e(asset('assets/media/modal-icon.png')); ?>" height="35px">
                    Create Folder
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Parent directory</label>
                        <div class="input-group">
                            <select required name="parent_id" id="parent_id" class="form-select rounded">
                                <option value="">Select a parent directory</option>
                                <?php $__currentLoopData = $folders ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($folder->parent_id === null): ?>
                                        <option value="<?php echo e($folder->id); ?>"><?php echo e($folder->name); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Folder</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded" value="" id="folder_name">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Description</label>
                        <div class="input-group">
                            <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                id="description"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button class="submitButton w-100px" onclick="folder_save()">Add Folder</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Upload Document</h5>
                <button type="button" class="btn-close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm">
                    <input type="hidden" id="library_id" name="library_id" value="">
                    <div class="mb-3">
                        <label for="document" class="form-label">Choose Document:</label>
                        <input type="file" class="form-control" id="document" name="document">
                    </div>
                </form>
            </div>
            <div class="modal-footer pt-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="uploadSubmit"
                    onclick="upload_document()">Upload</button>
            </div>
        </div>
    </div>
</div>


<?php $__env->startPush('scripts'); ?>
    <script>
$('#toggleInputButton').change(function() {
    if ($(this).is(":checked")) {
        $('#readAndsignModal').modal('show');
    } else {
        $('#readAndsignModal').modal('hide');
        clearInputs();
    }
});
function clearInputs() {
    document.getElementById('userSelect').value = '';
    document.getElementById('timeLimit').value = '';
}
// Add click event handler to the button
$('#addLibraryButton').on('click', function() {

    $('#library_id').val('');
    $('#library_name').val('');
    $('#library_abbr').val('');
    $('#folder_id').val('');
    $('#new_folder').val('');
    $('#type').val('');
    $('#issue_date').val('');
    $('#effective_date').val('');
    $('#edition').val('');
    $('#details').val('');
    $('#userSelect').val('');
    $('#timeLimit').val('');
    $('.location-checkbox').prop('checked', false);
    $('#location' + location.location_id).prop('checked', false);
});

$('#assignForm').submit(function(e) {
    e.preventDefault();
    $('#readAndsignModal').modal('hide');
    $('#addnewlibrarymodal').modal('show');
});

function library_save() {
    const selectedUser = $('#userSelect').val();
    const timeLimit = $('#timeLimit').val();

    var selectedLocations = [];
    $('input[type=checkbox].dropdown-item:checked').each(function() {
        var value = $(this).val();
        if (value !== 'on') {
            selectedLocations.push(value);
        }
    });
    var airlineId = window.location.pathname.split('/').pop();
    var id = $('#library_id').val();
    var name = $('#library_name').val();
    var abb = $('#library_abbr').val();
    var folder_id = $('#folder_id').val();
    var new_folder = $('#new_folder').val();
    var type = $('#type').val();
    var issue_date = $('#issue_date').val();
    var effective_date = $('#effective_date').val();
    var edition = $('#edition').val();
    var details = $('#details').val();

    console.log('the selected locations are', selectedLocations);

    var data = {
        id: id,
        airline_id: airlineId,
        location: selectedLocations,
        name: name,
        abbr: abb,
        folder_id: folder_id,
        new_folder: new_folder,
        type: type,
        issue_date: issue_date,
        effective_date: effective_date,
        edition: edition,
        details: details,
        selectedUser: selectedUser,
        timeLimit: timeLimit
    };

    $.ajax({
        type: 'POST',
        url: "<?php echo e(route('admin.airline.airline_library_save')); ?>",
        data: data,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log(response);
            $('#addnewlibrarymodal').modal('hide');
            $('#readAndsignModal').modal('hide');
            $('.modal-backdrop').remove();
            Airline_LibraryTable.ajax.reload();
            Swal.fire({
                icon: 'success',
                title: response.message,
                confirmButtonText: 'OK',
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error occurred.',
                confirmButtonText: 'OK',
            });
        },
    });
}



        function editFolder(id) {
            console.log('Edit folder clicked with id:', id);

            $.ajax({
                type: 'get',
                url: '/edit-folder',
                data: {
                    id: id,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    console.log(response);
                    $('#Create-Folder2').modal('show');
                    window.location.reload();
                    $('#folder_id').val(response.id);
                    $('#parent_id').val(response.parent_id);
                    $('#folder_name').val(response.name);
                    $('#description').val(response.description);
                },
                error: function () {

                },
            });
        }

        $(document).on('click', '[id^="editLib"]', function() {
            var LibraryId = $(this).data('id');
            console.log('Clicked Edit Button. Library ID:', LibraryId);

            var editRoute = "<?php echo e(route('admin.airlines.editLibrary', ['id' => ':id'])); ?>".replace(':id', LibraryId);

            if (editRoute) {
                editRoute = editRoute.replace(':id', LibraryId);
                $.ajax({
                    type: 'GET',
                    url: editRoute,
                    success: function(data) {
                        console.log('the data for library are :', data);
                        $('#library_name').val(data.name);
                        $('#library_abbr').val(data.abbr);
                        $('#folder_id').val(data.folder_id);
                        $('#airline_id').val(data.airline_id);
                        $('#library_id').val(LibraryId);
                        $('#type').val(data.type);
                        $('#issue_date').val(data.issue_date);
                        $('#effective_date').val(data.effective_date);
                        $('#edition').val(data.edition_no);
                        $('#details').val(data.details);

                        $('.location-checkbox').prop('checked', false);


                    data.library_locations.forEach(function(location) {
                        $('#location' + location.location_id).prop('checked', true);
                    });
                        // Show the modal
                        $('#addnewlibrarymodal').modal('show');
                    },
                    error: function(error) {
                        console.log('Error fetching data:', error);
                    }
                });
            } else {
                console.log('Edit route is not defined.');
            }
        });

        $(document).ready(function() {
            var selectAllCheckbox = document.getElementById('selectAll');
            var locationCheckboxes = document.querySelectorAll('.dropdown-item:not(#selectAll)');

            selectAllCheckbox.addEventListener('change', function() {
                locationCheckboxes.forEach(function(checkbox) {
                    checkbox.checked = selectAllCheckbox.checked;
                });
            });

            locationCheckboxes.forEach(function(checkbox) {
                checkbox.addEventListener('change', function() {
                    if (!this.checked) {
                        selectAllCheckbox.checked = false;
                    } else {
                        var allChecked = true;
                        locationCheckboxes.forEach(function(locationCheckbox) {
                            if (!locationCheckbox.checked) {
                                allChecked = false;
                            }
                        });
                        selectAllCheckbox.checked = allChecked;
                    }
                });
            });
        });

        $(document).ready(function() {
            var Airlinelibrarytable;

            var selectedfolderId;

            $('.nav-tabs a:first').tab('show');

            $('.nav-tabs a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                var targetTabId = $(e.target).attr('href');
                $(targetTabId).find('.nav-tabs a:first').tab('show');
            });

            $('.nav-link').on('click', function () {
                var folderId = $(this).data('folder-id');
                fetchSubfolders(folderId);

                selectedfolderId = $(this).data('folder-id');
                Airlinelibrarytable.ajax.reload();
            });
            $('#searchlibrary').on('keyup', function() {

                var searchValue = $(this).val();

                Airlinelibrarytable.search(searchValue).draw();
            });

            function fetchSubfolders(folderId) {
                $.ajax({
                    url: '/get-subfolders',
                    method: 'GET',
                    data: { folder_id: folderId },
                    success: function (response) {
                        renderSubfolders(response.subfolders);
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching subfolders:', error);
                    }
                });
            }

            function renderSubfolders(subfolders) {
                var subfoldersTabList = $('#subfoldersTabList');
                subfoldersTabList.empty();

                $.each(subfolders, function (index, subfolder) {
                    var listItem = $('<li>', {
                        class: 'nav-item-inner',
                        role: 'presentation'
                    });

                    var link = $('<a>', {
                        class: 'nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0',
                        role: 'tab',
                        'data-bs-toggle': 'tab',
                        href: '#subfolder-' + subfolder.id,
                        text: subfolder.name
                    });

                    link.on('click', function () {
                        selectedfolderId = $(this).data('folder-id');
                        Airlinelibrarytable.ajax.reload();
                    });

                    link.attr('data-folder-id', subfolder.id);

                    listItem.append(link);
                    subfoldersTabList.append(listItem);
                });
            }

            function initializeDataTable() {
                if ($.fn.DataTable.isDataTable('#kt_table_airline_library2')) {
                    $('#kt_table_airline_library2').DataTable().destroy();
                }
                var airlineId = window.location.pathname.split('/').pop();

                Airlinelibrarytable = $('#kt_table_airline_library2').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: false,
                    ajax: {
                        url: "/admin/airline/library/index",
                        type: "GET",
                        data: function (d) {
                            d.airline_id = airlineId;
                            d.folder_id = selectedfolderId;
                        },
                    },
                    columns: [{
                        data: 'select',
                        name: 'select',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return '<input type="checkbox" class="select-row" data-id="' + row
                                .id + '">';
                        }
                    },
                        {
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'abbr',
                            name: 'abbr',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'type',
                            name: 'type',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'read_and_sign',
                            name: 'read_and_sign',
                            render: function(data, type, row, meta) {
                                return data !== null ? data : 'x';
                            }
                        },
                        {
                            data: 'location',
                            name: 'location',
                            class: 'text-nowrap',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'issue_date',
                            name: 'issue_date',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'effective_date',
                            name: 'effective_date',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'edition_no',
                            name: 'edition_no',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.created_by_user !== null ? data : '';
                            }
                        },
                        {
                            data: 'created_by_user',
                            name: 'created_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'uploaded_at',
                            name: 'uploaded_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.uploaded_by_user !== null ? data : '';
                            }
                        },
                        {
                            data: 'uploaded_by_user',
                            name: 'uploaded_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'updated_at',
                            name: 'updated_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.updated_by_user !== null ? data : '';
                            }
                        },
                        {
                            data: 'updated_by_user',
                            name: 'updated_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'document_id',
                            name: 'attachments',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                if (data === null) {
                                    return '<button class="btn btn-sm btn-outline-primary blueBtn" data-id="' +
                                        row.id +
                                        '" id="uploadButton" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload</button>';
                                } else {
                                    var viewUrl =
                                        '<?php echo e(route('admin.documents.show', ':libraryId')); ?>';
                                    viewUrl = viewUrl.replace(':libraryId', row.id);

                                    var downloadUrl =
                                        '<?php echo e(route('admin.documents.download', ':libraryId')); ?>';
                                    downloadUrl = downloadUrl.replace(':libraryId', row.id);

                                    return '<div class="btn-group" role="group">' +
                                        '<a href="' + viewUrl +
                                        '" target="_blank" class="btn btn-sm btn-outline-primary editBtn">View</a>' +
                                        '<a href="' + downloadUrl +
                                        '" class="btn btn-sm btn-outline-secondary blueBtn">Download</a>' +
                                        '<button type="button" class="btn btn-sm btn-outline-danger deleteBtn" data-id="' +
                                        row.id + '" onclick="destroy_document(' + row.id +
                                        ')">Delete</button>' +
                                        '</div>';
                                }
                            }
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-nowrap',
                            orderable: false,
                            searchable: false
                        },
                    ],
                    columnDefs: [
                        {
                            targets: [0, 1],
                            width: "5%"
                        }
                    ],
                    order: [[1, 'asc']],
                    rawColumns: [0, 15]
                });
            }

            $('[href="#tablibrary"]').on('shown.bs.tab', function(e) {
                initializeDataTable();
            });

            $(document).on('click', '#uploadButton', function() {
                $('#uploadModal').modal('show');
                var libraryId = $(this).data('id');
                $('#library_id').val(libraryId);
            });




        });



        function upload_document() {
            var library_id = $('#library_id').val();
            var documentFile = $('#document')[0].files[0];
            var airline_id = window.location.pathname.split('/').pop();
            var formData = new FormData();
            formData.append('document', documentFile);
            formData.append('library_id', library_id);
            formData.append('airline_id', airline_id);
            $.ajax({
                type: 'POST',
                url: "<?php echo e(route('admin.airline.upload_library_document')); ?>",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#uploadModal').modal('hide');
                    Airlinelibrarytable.ajax.reload();

                    Swal.fire({
                        icon: 'success',
                        title: 'File uploaded successfully!',
                        showConfirmButton: false,
                        timer: 1500
                    });
                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error uploading document',
                        text: 'An error occurred while uploading the file.',
                    });
                    console.error('Error uploading document:', error);
                }
            });
        }

        function deleteLibrary(libraryId) {
            if (confirm("Are you sure you want to delete this library?")) {
                $.ajax({
                    url: '/delete-library/' + libraryId,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log(response);
                        Airlinelibrarytable.ajax.reload();
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            }
        }

        function destroy_document(libraryId) {
            if (confirm('Are you sure you want to delete this document?')) {
                var url = '<?php echo e(route('admin.documents.destroy', ':libraryId')); ?>'.replace(':libraryId', libraryId);
                console.log('Request URL:', url);

                $.ajax({
                    type: 'DELETE',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        console.log('Success:', response);
                        Airlinelibrarytable.ajax.reload();
                        window.location.reload();
                    },
                    error: function(error) {
                        console.error('Error deleting document:', error);
                    }
                });
            }
        }

        function deleteFolder(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: 'You won\'t be able to revert this!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: 'DELETE',
                        url: "<?php echo e(route('admin.deleteFolder')); ?>",
                        data: {
                            id: id,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            console.log(response);
                            window.location.reload();
                            if (response.message === 'Folder and its subfolders deleted successfully') {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.message,
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                window.location.reload();
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: response.message,
                                });
                                window.location.reload();
                            }
                        },

                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error occurred.',
                                text: 'Failed to delete folder.',
                            });
                        },
                    });
                }
            });
        }

        function folder_save() {
            var name = document.getElementById('folder_name').value;
            var parent_id = document.getElementById('parent_id').value;
            var description = document.getElementById('description').value;
            var folderId = document.getElementById('folder_id').value;

            $.ajax({
                type: 'POST',
                url: "<?php echo e(route('admin.airline.airline_folder_save')); ?>",
                data: {
                    airline_id: airlineId,
                    id : folderId,
                    name: name,
                    parent_id: parent_id,
                    description: description,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);
                        Swal.fire({
                            icon: 'success',
                            title: response.message,
                            showConfirmButton: false,
                            timer: 1500
                        });
                        window.location.reload();
                    $('#folder-tabs').load(location.href + ' #folder-tabs');
                    $('#Create-Folder2').modal('hide');
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error occurred.',
                        text: 'Failed to add folder.',
                    });
                },
            });
        }

    </script>

<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\airlines\partials\airline\airline_library.blade.php ENDPATH**/ ?>