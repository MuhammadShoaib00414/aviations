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
    Library
    <?php $__env->stopSection(); ?>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Library</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs " role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#tabDhs"
                class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active">
                DHS
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                role="tab" aria-selected="false" href="#tabairline" data-bs-toggle="tab" tabindex="-1">
                Airline
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" role="tabpanel" aria-labelledby="flightsTab-tab"
            id="tabDhs">

            <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex">
                <a href="<?php echo e(url('/add-library')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 mr-2" data-toggle="modal"
                        data-target="#addaircraft">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                        Add Library
                    </button></a>
                <a href="<?php echo e(url('/fold-structure')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-toggle="modal"
                        data-target="">
                        Folder Structure
                    </button></a>
                <a href="<?php echo e(url('/Read&Sign')); ?>">
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-toggle="modal"
                        data-target="">
                        Read & Sign
                    </button></a>

                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-bs-toggle="modal"
                    data-bs-target="#Create-Folder">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                    Create Folder
                </button>
            </div>

            <ul class="nav nav-tabs nav-line-tabs border-0 mb-4" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#taball" id="all-folder" data-bs-toggle="tab"
                        class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                        All
                        <span class="underline"></span>
                    </a>
                </li>

                <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($folder->parent_id === null): ?>
                        <li class="nav-item-inner" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                                role="tab" data-bs-toggle="tab" href="#taball" data-folder-id="<?php echo e($folder->id); ?>">
                                <?php echo e($folder->name); ?>

                                <span class="underline"></span>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>


            <div class="tab-content">
                <div class="tab-pane fade show active mb-1 tableStandard" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="row">
                        <div class="col ms-0 searchCol">
                            <div class="d-flex align-items-center position-relative my-1">
                                <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                    class="input rounded py-2 w-250px ps-15" placeholder="Search Airline">
                            </div>
                        </div>
                        <div class="col-sm-5 mt-1 m-t-1">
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
                                                    <select class="form-select form-select-sm form-select-solid"
                                                        name="filter_status" id="filter_status">
                                                        <option selected="" value="Y">Online</option>
                                                        <option value="N">Offline</option>&gt;
                                                    </select>
                                                </div>
                                            </section>

                                            <div class="d-flex justify-content-end">
                                                <button
                                                    class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="reset">Reset</button>
                                                <button class="btn-filter-apply btn btn-sm btn-primary"
                                                    data-kt-menu-dismiss="true"
                                                    data-kt-docs-table-filter="filter">Apply</button>
                                            </div>
                                        </div>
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

            <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">

                <div class="data-table table-responsive  ">
                    <table class="table align-middle" id="kt_table_library">
                        <thead class="text-center">
                            <tr class="align-middle">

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
        <div class="tab-pane fade" id="tabairline" role="tabpanel">
            <div class="row mb-4">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                            class="input rounded py-2 w-250px ps-15" placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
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
                                            <select class="form-select form-select-sm form-select-solid"
                                                name="filter_status" id="filter_status">
                                                <option selected="" value="Y">Online</option>
                                                <option value="N">Offline</option>&gt;
                                            </select>
                                        </div>
                                    </section>
                                    <div class="d-flex justify-content-end">
                                        <button
                                            class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                            data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                        <button class="btn-filter-apply btn btn-sm btn-primary"
                                            data-kt-menu-dismiss="true"
                                            data-kt-docs-table-filter="filter">Apply</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="data-table table-responsive align-middle mt-3">
                <table class="table align-middle tableStandard" id="kt_table_airline_library">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th rowspan="1">No</th>
                            <th rowspan="1">Logo</th>
                            <th rowspan="1">Airline</th>
                            <th rowspan="1">IATA</th>
                            <th rowspan="1">ICAO</th>
                            <th rowspan="1">No of Documents</th>
                            <th rowspan="1">Last Updated</th>
                        </tr>
                    </thead>

                </table>
            </div>
        </div>
    </div>
    </div>
    <div class="modal fade" id="Create-Folder" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
                                <select required name="parent_id" id="parent_id" class="input rounded">
                                    <option value="">Select a parent directory</option>
                                    <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
                                <input required="" type="text" name="text" autocomplete="off" class="input rounded"
                                    value="" id="folder_name">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">Description</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="text" autocomplete="off" class="input rounded"
                                    value="" id="description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="submitButton" onclick="folder_save()">Add Folder</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="uploadSubmit"
                        onclick="upload_document()">Upload</button>
                </div>
            </div>
        </div>
    </div>
    <?php $__env->startPush('scripts'); ?>
        <script>
            var LibraryTable;
            $(document).ready(function () {
                $('.nav-tabs a:first').tab('show');

                $('.nav-tabs a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
                    var targetTabId = $(e.target).attr('href');
                    $(targetTabId).find('.nav-tabs a:first').tab('show');
                });

                $('.nav-link').on('click', function () {
                    var folderId = $(this).data('folder-id');
                    fetchSubfolders(folderId);

                    selectedfolderId = $(this).data('folder-id');
                    LibraryTable.ajax.reload();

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
                var selectedfolderId;
                function renderSubfolders(subfolders) {
                    var subfoldersTabList = $('#subfoldersTabList');
                    subfoldersTabList.empty();

                    $.each(subfolders, function (index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0',
                            role: 'tab',
                            'data-bs-toggle': 'tab',
                            href: '#subfolder-' + subfolder.id,
                            text: subfolder.name
                        });

                        link.on('click', function () {
                            selectedfolderId = $(this).data('folder-id');
                            LibraryTable.ajax.reload();
                        });

                        link.attr('data-folder-id', subfolder.id);

                        listItem.append(link);
                        subfoldersTabList.append(listItem);
                    });
                }

                LibraryTable = $('#kt_table_library').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: true,
                    ajax: {
                        url: "<?php echo e(route('admin.library.index')); ?>",
                        data: function (d) {
                            d.folder_id = selectedfolderId;
                        },
                        type: "GET",
                    },
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'name', name: 'name', class: 'text-nowrap' },
                        { data: 'abbr', name: 'abbr', class: 'text-nowrap' },
                        { data: 'type', name: 'type', class: 'text-nowrap' },
                        {
                            data: 'read_and_sign',
                            name: 'read_and_sign',
                            render: function (data, type, row, meta) {
                                if (data !== null && data !== 'x') {
                                    // Return a tick mark if there's data (other than 'x')
                                    return '<span class="text-success">&#10004;</span>'; // This will render a tick mark
                                } else {
                                    // Return a cross if there's no data or data is 'x'
                                    return '<span class="text-danger">&#10008;</span>'; // This will render a cross
                                }
                            }
                        },

                        {
                            data: 'location',
                            name: 'location',
                            class: 'text-nowrap',
                            orderable: false,
                            searchable: false
                        },
                        { data: 'issue_date', name: 'issue_date', class: 'text-nowrap' },
                        { data: 'effective_date', name: 'effective_date', class: 'text-nowrap' },
                        { data: 'edition_no', name: 'edition_no', class: 'text-nowrap' },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            class: 'text-nowrap',
                            render: function (data, type, row, meta) {
                                return row.created_by_user !== null ? data : ''; // Ensures created_at shows up only if created_by_user exists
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
                            render: function (data, type, row, meta) {
                                return row.uploaded_by_user !== null ? data : ''; // Ensures uploaded_at shows up only if uploaded_by_user exists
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
                            render: function (data, type, row, meta) {
                                return row.updated_by_user !== null ? data : ''; // Ensures updated_at shows up only if updated_by_user exists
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
                            render: function (data, type, row, meta) {
                                if (data === null) {
                                    return '<button class="btn btn-sm btn-outline-primary blueBtn" data-id="' + row.id + '" id="uploadButton" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload</button>';
                                } else {
                                    var viewUrl = '<?php echo e(route("admin.documents.show", ":libraryId")); ?>';
                                    viewUrl = viewUrl.replace(':libraryId', row.id);

                                    var downloadUrl = '<?php echo e(route("admin.documents.download", ":libraryId")); ?>';
                                    downloadUrl = downloadUrl.replace(':libraryId', row.id);

                                    return '<div class="btn-group" role="group">' +
                                        '<a href="' + viewUrl + '" target="_blank" class="btn btn-sm btn-outline-primary editBtn">View</a>' +
                                        '<a href="' + downloadUrl + '" class="btn btn-sm btn-outline-secondary blueBtn">Download</a>' +
                                        '<button type="button" class="btn btn-sm btn-outline-danger deleteBtn" data-id="' + row.id + '" onclick="destroy_document(' + row.id + ')">Delete</button>' +
                                        '</div>';
                                }
                            }
                        },
                        { data: 'actions', name: 'actions', class: 'text-nowrap', orderable: false, searchable: false },
                    ],
                    columnDefs: [
                        { targets: [0], width: "5%" },
                        { targets: [1], width: "5%" },
                    ],
                    order: [[1, 'asc']],
                    rawColumns: [0, 15],
                });



                $('#uploadButton').on('click', function () {
                    $('#uploadModal').modal('show');
                });

                $(document).on('click', '#uploadButton', function () {
                    var libraryId = $(this).data('id');
                    $('#library_id').val(libraryId);
                });


            });
            function upload_document() {
                var library_id = $('#library_id').val();
                var documentFile = $('#document')[0].files[0];

                var formData = new FormData();
                formData.append('document', documentFile);
                formData.append('library_id', library_id);

                $.ajax({
                    type: 'POST',
                    url: 'library/upload_document',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#uploadModal').modal('hide');
                        LibraryTable.ajax.reload();

                        Swal.fire({
                            icon: 'success',
                            title: 'File uploaded successfully!',
                            showConfirmButton: false,
                            timer: 1500
                        });
                    },
                    error: function (error) {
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
                        success: function (response) {
                            console.log(response);
                            LibraryTable.ajax.reload();
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            function destroy_document(libraryId) {
                if (confirm('Are you sure you want to delete this document?')) {
                    var url = '<?php echo e(route("admin.documents.destroy", ":libraryId")); ?>'.replace(':libraryId', libraryId);
                    console.log('Request URL:', url);

                    $.ajax({
                        type: 'DELETE',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            console.log('Success:', response);
                            LibraryTable.ajax.reload();
                        },
                        error: function (error) {
                            console.error('Error deleting document:', error);
                        }
                    });
                }
            }

            function folder_save() {
                var name = document.getElementById('folder_name').value;
                var parent_id = document.getElementById('parent_id').value;
                var description = document.getElementById('description').value;

                $.ajax({
                    type: 'POST',
                    url: 'library/folder_save',
                    data: {
                        name: name,
                        parent_id: parent_id,
                        description: description,
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        console.log(response);

                        if (response.message === 'Folder name saved successfully' || response.message === 'Subfolder is generated') {
                            Swal.fire({
                                icon: 'success',
                                title: response.message,
                                showConfirmButton: false,
                                timer: 1500
                            });

                            $('#Create-Folder').modal('hide');

                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error occurred.',
                                text: response.message || 'Failed to add folder.',
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error occurred.',
                            text: 'Failed to add folder.',
                        });
                    },
                });
            }


            LibraryAirlineTable = $('#kt_table_airline_library').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                ajax: {
                    url: "<?php echo e(route('admin.library.airlines')); ?>",
                    type: "GET",
                },
                columns: [

                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'picture', name: 'logo', class: 'text-nowrap' },
                    { data: 'name', name: 'Airline', class: 'text-nowrap text-start' },
                    { data: 'iata', name: 'IATA', class: 'text-nowrap' },
                    { data: 'icao', name: 'ICAO', class: 'text-nowrap', orderable: false, searchable: false },
                    { data: 'document_count', name: 'Documents', class: 'text-nowrap', orderable: false, searchable: false },
                    { data: 'last_updated', name: 'last_updated', class: 'text-nowrap', orderable: false, searchable: false },

                ],

                order: [[1, 'ASC']]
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
<?php endif; ?><?php /**PATH D:\laragon\www\ams_fr\resources\views\pages\apps\library\Library.blade.php ENDPATH**/ ?>