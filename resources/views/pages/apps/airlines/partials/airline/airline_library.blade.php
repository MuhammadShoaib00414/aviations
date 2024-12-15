<ul class="nav nav-tabs nav-line-tabs " role="tablist">
    @can('Airline Detail Library')
    <li class="nav-item-inner" role="presentation">
        <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#tabLibrary"
            class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center">
            Library
            <span class="underline"></span>
        </a>
    </li>
    @endCan
    @can('Folder Structure')
    <li class="nav-item-inner ms-2" role="presentation">
        <a class=" nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
            role="tab" aria-selected="false" href="#tabFolderStructure" data-bs-toggle="tab" tabindex="-1">
            Folder Structure
            <span class="underline"></span>
        </a>
    </li>
    @endCan
    @can('Read & Sign')
    <li class="nav-item-inner ms-2" role="presentation">
        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
            role="tab" aria-selected="false" href="#tabReadAndSign" data-bs-toggle="tab" tabindex="-1">
            Read & Sign
            <span class="underline"></span>
        </a>
    </li>
    @endCan
</ul>

<style>
    .accordion-header {
        width: 100%;
        padding: 8px;
        text-align: left;
        font-weight: bold;
        border: none;
        outline: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .buttons1 {
        padding: 6.2px;
        font-size: 18px;
        font-weight: bold;
        color: #fff;
        outline: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .accordion-content {
        overflow: hidden;
        max-height: 0;
        transition: max-height 0.3s ease-out;
        margin-left: 15px;
    }

    .always-open {
        max-height: none !important;
        overflow: visible;
    }

    .accordion-item.nested .accordion-content {
        margin-left: 30px;
    }

    .folder-icons .icon {
        cursor: pointer;
        font-size: 16px;
        /* Adjust the icon size if needed */
    }
</style>
<div class="tab-content">
    <div class="tab-pane fade" role="tabpanel" aria-labelledby="readAndSignTab" id="tabReadAndSign">
        <!-- Start of Read & Sign Content -->
        <div class="col-12">
            <ul class="nav nav-tabs nav-line-tabs my-2" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" data-bs-toggle="tab" aria-selected="true" role="tab" tabindex="-1">WING
                        04_2024 views</a>
                </li>
            </ul>
            <h5>
                Created On 02 Feb 24 12:45
            </h5>
            @if ($mode === 'edit')
                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                    <button class="editBtn rounded-start w-75px">View</button>
                    <button class="blueBtn rounded-end w-75px">Download</button>
                </div>
            @endif
            <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="true" href="#filter" data-bs-toggle="tab"
                        class="n nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0 active">
                        Filters
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="false" href="#staff" data-bs-toggle="tab"
                        class="n nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                        id="airline_info" role="tab" aria-selected="false" href="#tabsubfleet" data-bs-toggle="tab"
                        tabindex="-1">
                        Staff
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade active show" id="filter" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="add-search row align-items-center mt-md-1">
                        <div class="row my-2">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i>
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-4" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns">
                                    <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-up fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export
                                                as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export
                                                as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export
                                                as
                                                PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                    <div data-kt-docs-table-toolbar="base">
                                        <button type="button" class="btn btn-primary btn-sm w-95px"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Filters
                                        </button>
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                            data-kt-menu="true" id="kt-toolbar-filter">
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
                        <div class="data-table table-responsive align-middle">
                            <table class="table align-middle" id="kt_table_read_and_sign_library_filter">
                                <thead class="text-center">
                                    <tr class="align-middle">
                                        <th rowspan="2" class="px-5">No</th>
                                        <th rowspan="2" class="px-5">Station</th>
                                        <th rowspan="2" class="px-5">Departments</th>
                                        <th rowspan="2" class="px-5">Positions</th>
                                        <th rowspan="2" class="px-5">Staff</th>
                                        <th colspan="2" class="px-5">Created</th>
                                    </tr>
                                    <tr class="align-middle">
                                        <th class="px-5">User</th>
                                        <th class="px-5">Datetime</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="staff" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="add-search row align-items-center mt-md-1">
                        <div class="row my-2">
                            <div class="col ms-0 searchCol">
                                <div class="d-flex align-items-center position-relative my-1">
                                    <i>
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                    <input type="text" data-kt-docs-table-filter="search" name="datatables-search"
                                        class="input rounded py-2 w-250px ps-4" placeholder="Search">
                                </div>
                            </div>
                            <div class="col-sm-5 mt-1 m-t-1">
                                <div class="d-flex justify-content-end exportBtns">
                                    <button type="button" class="btn btn-primary btn-sm  me-5 w-95px"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        <i class="ki-duotone ki-exit-up fs-2">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        Export
                                    </button>
                                    <div id="kt_datatable_export_menu"
                                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                        data-kt-menu="true">
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy
                                                to
                                                clipboard</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export
                                                as
                                                Excel</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export
                                                as
                                                CSV</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export
                                                as
                                                PDF</a>
                                        </div>
                                    </div>
                                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                                    <div data-kt-docs-table-toolbar="base">
                                        <button type="button" class="btn btn-primary btn-sm w-95px"
                                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                            <i class="ki-duotone ki-filter fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Filters
                                        </button>
                                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                            data-kt-menu="true" id="kt-toolbar-filter">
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
                                                            <option selected="" value="Y">Online
                                                            </option>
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
                    <div class="data-table table-responsive align-middle">
                        <table class="table align-middle tableStandard mt-0" id="kt_table_read_and_sign_library_staff">
                            <thead class="text-center">
                                <tr class="align-middle">
                                    <th rowspan="1">No</th>
                                    <th rowspan="1">Staff</th>
                                    <th rowspan="1">Station</th>
                                    <th rowspan="1">Last Viewed</th>
                                    <th rowspan="1">Viewed & Signed</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Read & Sign Content -->
    </div>
    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="flightsTab-tab" id="tabLibrary">
        <div class="add-search row align-items-center mt-md-1">
            <div class="add-button px-1 col-11 ms-2 col-lg-4 text-md-start">
                @if ($mode === 'edit')
                @can('Airline Detail Library Create')
                <button id="addLibraryButton" class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2"
                    data-bs-toggle="modal" data-bs-target="#addnewlibrarymodal">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add Library
                </button>
                @endCan
                @can('Airline Detail Library Folder View')

                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" data-bs-toggle="modal"
                    data-bs-target="#Create-Folder2">
                    <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                    Create Folder
                </button>
                @endCan
                @endif
            </div>
        </div>
        <ul id="folder-tabs" class="nav nav-tabs nav-line-tabs border-0" role="tablist">
            <li class="nav-item-inner mt-3" role="presentation">
                <a role="tab" aria-selected="true" id="all-folder" data-bs-toggle="tab"
                    class="active nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0">
                    All
                </a>
            </li>
            @foreach ($folders ?? [] as $folder)
                @if ($folder->parent_id === null)
                    <li class="nav-item-inner mt-3" role="presentation">
                        <a class=" nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                            style="margin-top: 1px" role="tab" data-bs-toggle="tab" data-folder-id="{{ $folder->id }}">
                            {{ $folder->name }}
                        </a>
                    </li>
                @endif
            @endforeach
        </ul>

        @can('Airline Detail Library View')
        <div class="tab-content">
            <div class="tab-content ">
                <div class="tab-pane fade  show active" id="subfoldersTab" role="tabpanel">
                    <ul class="nav nav-tabs nav-line-tabs border-0 mt-2" role="tablist" id="subfoldersTabList">
                    </ul>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i>
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" class="input rounded py-2 w-250px ps-4"
                            id="searchlibrary" placeholder="Search Library">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 m-t-1">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-5 w-95px" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-up fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export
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
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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

            <div class="data-table table-responsive align-middle">

                <table class="table align-middle" id="kt_table_airline_library2">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th class="px-5 align-middle text-center" nowrap="nowrap" rowspan="2">No.</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Name</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Abbr</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Category</th>
                            <th class="px-5" nowrap="nowrap" rowspan="2">Read & Sign</th>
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
                            <th class="px-5">Datetime
                            </th>
                            <th class="px-5">User
                            </th>
                            <th class="px-5">Datetime
                            </th>
                            <th class="px-5">User
                            </th>
                            <th class="px-5">Datetime
                            </th>
                            <th class="px-5">User
                            </th>
                        </tr>
                    </thead>
                </table>

            </div>

        </div>
        @endCan
    </div>
    <div class="tab-pane fade" role="tabpanel" aria-labelledby="flightsTab-tab" id="tabFolderStructure">


        <div id="accordion">
            @foreach ($folders ?? [] as $folder)
                @if ($folder->parent_id === null && $folder->airline_id === $airlineId)
                    <div class="accordion-header-container d-flex justify-content-between align-items-center">
                        <button class="step1 accordion-header rounded-start mb-2 d-flex"
                                onclick="toggleAccordion('folder-{{ $folder->id }}')">
                            <i class="bi bi-folder d-flex align-items-center fs-3 ps-3 me-3"
                               style="color: black !important;"></i> {{ $folder->name }}
                        </button>
                        <div class="step1 buttons1 rounded-end mb-2">
                            <div class="folder-icons d-flex align-items-center">
                                <i class="fas fa-edit icon text-dark mx-2" onclick="editFolder({{ $folder->id }})"></i>
                                @if ($folder->type !== 'airline')
                                     <i class="fas fa-trash icon text-dark" onclick="deleteFolder({{ $folder->id }})"></i>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="accordion-content" id="folder-{{ $folder->id }}">
                        <!-- Step 2 (always open when Step 1 is toggled) -->
                        @foreach ($folders as $subfolder)
                            @if ($subfolder->parent_id === $folder->id)
                                <div class="accordion-item nested">
                                    <div
                                        class="accordion-header-container d-flex justify-content-between align-items-center">
                                        <button class="step2 accordion-header rounded-start mb-2 d-flex"
                                                onclick="toggleAccordion('subfolder-{{ $subfolder->id }}')">
                                            {{ $subfolder->name }}
                                        </button>
                                        <div class="step2 buttons1 rounded-end mb-2">
                                            <div class="folder-icons d-flex align-items-center">
                                                <i class="fas fa-edit icon text-dark mx-2"
                                                   onclick="editFolder({{ $subfolder->id }})"></i>
                                                <i class="fas fa-trash icon text-dark"
                                                   onclick="deleteFolder({{ $subfolder->id }})"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="accordion-content always-open" id="subfolder-{{ $subfolder->id }}">
                                        <!-- Step 3 (nested in Step 2) -->
                                        @foreach ($folders as $subchild)
                                            @if ($subchild->parent_id === $subfolder->id)
                                                <div class="accordion-item nested">
                                                    <div
                                                        class="accordion-header-container d-flex justify-content-between align-items-center">
                                                        <button class="step3 accordion-header rounded-start mb-2 d-flex"
                                                                onclick="toggleAccordion('subchild-{{ $subchild->id }}')">
                                                            {{ $subchild->name }}
                                                        </button>
                                                        <div class="step3 buttons1 rounded-end mb-2">
                                                            <div class="folder-icons d-flex align-items-center">
                                                                <i class="fas fa-edit icon text-light mx-2"
                                                                   onclick="editFolder({{ $subchild->id }})"></i>
                                                                <i class="fas fa-trash icon text-light"
                                                                   onclick="deleteFolder({{ $subchild->id }})"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="accordion-content" id="subchild-{{ $subchild->id }}">
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endforeach
{{--            @foreach ($folders ?? [] as $folder)--}}
{{--                @if ($folder->parent_id === null && $folder->airline_id === $airlineId)--}}
{{--                    <div class="card mt-6">--}}
{{--                        <div class="ps-3  align-items-center" id="heading{{ $folder->id }}">--}}
{{--                            <button class="btn btn-link btn-active-color-dark" data-toggle="collapse"--}}
{{--                                data-target="#collapse{{ $folder->id }}" aria-expanded="false"--}}
{{--                                aria-controls="collapse{{ $folder->id }}">--}}
{{--                                <i class="bi bi-folder d-flex align-items-center fs-3 ps-3" style="color: black !important;">{{ $folder->name }}</i>--}}
{{--                            </button>--}}
{{--                            @if ($mode === 'edit')--}}
{{--                                <div class="quickAction mt-4 float-end">--}}
{{--                                    <i class="fas fa-edit icon mx-2" onclick="editFolder({{ $folder->id }})"></i>--}}
{{--                                    <i class="fas fa-trash icon" onclick="deleteFolder({{ $folder->id }})"></i>--}}
{{--                                </div>--}}
{{--                            @endif--}}
{{--                        </div>--}}

{{--                        <div id="collapse{{ $folder->id }}" class="collapse" aria-labelledby="heading{{ $folder->id }}"--}}
{{--                            data-parent="#accordion">--}}
{{--                            <div class="card-body p-3">--}}
{{--                                @foreach ($folder->children as $subfolder)--}}
{{--                                    <div class=" row">--}}
{{--                                        <div class="col-11">--}}
{{--                                            <i class="bi bi-folder fs-4 ps-7" style="color: black !important;">{{ $subfolder->name }}</i>--}}
{{--                                        </div>--}}

{{--                                        <div class="col pe-0">--}}
{{--                                            <div class="float-end">--}}
{{--                                                <i class="fas fa-edit icon mx-2" onclick="editFolder({{ $subfolder->id }})"></i>--}}
{{--                                                <i class="fas fa-trash icon" onclick="deleteFolder({{ $subfolder->id }})"></i>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}

{{--                                    </div>--}}
{{--                                @endforeach--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endif--}}
{{--            @endforeach--}}
        </div>
    </div>
</div>
<div class="modal fade" id="addnewlibrarymodal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="modalLable"> </span>
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="row">

                    <div class="col-sm-12 d-flex mt-4">
                        <input type="hidden" id="airline_id" name="airline_id" value="{{ $airlineId }}">
                        <label class="w-175px">Location</label>

                        <div class="input-group w-100">
                            <select id="locationMultiselect" class="form-control location_field" multiple="multiple">
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}">
                                        {{ $location->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-4" id="nameDiv">
                        <label class="w-175px">Name</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                                value="" id="library_name">
                        </div>
                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Abbr</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                                value="" id="library_abbr">
                        </div>

                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class="w-175px">Folder</label>
                        <div class="input-group">
                            <select class="form-select input rounded" id="folder_id"
                                style="padding: 0.075rem 1.5rem 0.375rem 0.75rem;">
                                <option value="">Select a folder</option>
                                @foreach ($folders ?? [] as $folder)
                                    @if ($folder->parent_id === null)
                                        <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                        @foreach ($folders as $child)
                                            @if ($child->parent_id == $folder->id)
                                                <option value="{{ $child->id }}">-- {{ $child->name }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </select>
                            <button class="button bg-transparent border-0 px-1" id="openCreateFolderModal">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex">
                        <!-- <input type="hidden" id="airline_id" name="airline_id" value=""> -->
                        <input type="hidden" id="library_id" name="library_id" value="">
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Type</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                                value="" id="type">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Issue Date</label>
                        <div class="input-group">
                            <input required="" name="text" autocomplete="off" class="input rounded " value=""
                                id="issue_date">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Effective Date</label>
                        <div class="input-group">
                            <input required="" name="text" autocomplete="off" class="input rounded " value=""
                                id="effective_date">
                        </div>

                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-125px">Read & Sign</label>
                        <div class="input-group ms-1 w-25px">
                            <input required="" type="checkbox" id="toggleInputButton" name="text" autocomplete="off"
                                class="input rounded w-20px h-20px" value="">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Edition No</label>
                        <div class="input-group ">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded "
                                value="" id="edition">
                        </div>

                    </div>

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Details / Notes</label>
                        <div class="input-group">
                            <textarea required="" name="text" autocomplete="off" class="input rounded "
                                id="details"></textarea>
                        </div>

                    </div>
                </div>
            </div>
            <input type="hidden" id="assigned_by" value="{{ Auth::user()->id }}">
            <div class="modal-footer pt-0">
                <button class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center"
                    onclick="library_save()">Save <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="readAndsignModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Assign Document
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="assignForm">
                <div class="modal-body">
                    <div class="col-12 d-flex mt-3">
                        <label class="w-150px" for="departmentSelect">Department</label>
                        <select class="input rounded" id="departmentSelect">
                            <option value="">Select Department</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex mt-3">
                        <label class="w-150px" for="positionSelect">Position</label>
                        <select class="input rounded" id="positionSelect" multiple="multiple">
                            <option value="">Select Position</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex mt-3">
                        <label class="w-150px" for="employeeSelect">Employee</label>
                        <select class="input rounded" id="employeeSelect" multiple="multiple">
                            <option value="">Select Employee</option>
                            <!-- Employees will be dynamically populated -->
                        </select>
                    </div>
                    <div class="col-12 d-flex mt-3">
                        <label for="timeLimit" class="w-150px">Time Limit:</label>
                        <input class="input rounded target-time-limit" id="timeLimit">
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton">Assign</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="Create-Folder2" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="flodermodalLable"> </span>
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
                            <select required name="parent_id" id="parent_id" class="input h-25px rounded">
                                <option value="">Select a parent directory</option>
                                @foreach ($folders ?? [] as $folder)
                                    @if ($folder->parent_id === null)
                                        <!-- Display parent folder -->
                                        <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                        @foreach ($folders as $child)
                                            @if ($child->parent_id == $folder->id)
                                                <!-- Indented child folder -->
                                                <option value="{{ $child->id }}">-- {{ $child->name }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>



                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Folder</label>
                        <div class="input-group">
                            <input required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                id="folder_name">
                        </div>
                    </div>
                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-175px">Description</label>
                        <div class="input-group">
                            <!-- <textarea required="" name="description" autocomplete="off" class="input rounded" id="description"></textarea> -->
                            <input type="text" id="description" name="description" class="input rounded">

                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button onclick="folder_save()"
                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                    <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Upload Document
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="uploadForm">
                    <input type="hidden" id="library_id" name="library_id" value="">
                    <div class="mb-3 d-flex">
                        <label for="document" class="form-label w-200px">Choose Document:</label>
                        <input type="file" class="input rounded ms-3" id="document" name="document">
                    </div>
                </form>
            </div>
            <div class="modal-footer pt-0">
                <button type="button" class="submitButton" id="uploadSubmit" onclick="upload_document()">Upload</button>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/jquery-datetimepicker@2.5.20/build/jquery.datetimepicker.min.css">
    <link
        href="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.css"
        rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script
        src="https://demos.codexworld.com/multi-select-dropdown-list-with-checkbox-jquery/js/multiselect/jquery.multiselect.js">
        </script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script> -->
    <script src="https://cdn.jsdelivr.net/npm/jquery-datetimepicker@2.5.20/build/jquery.datetimepicker.full.min.js">
    </script>
    <script>
        function toggleStep1() {
            const step1 = document.getElementById('step-1');
            const isOpen = step1.style.maxHeight;

            // Toggle Step 1
            if (isOpen) {
                step1.style.maxHeight = null;
            } else {
                step1.style.maxHeight = step1.scrollHeight + "px";

                // Ensure Step 2 is always visible when Step 1 is open
                const step2 = document.getElementById('step-2');
                step2.style.maxHeight = step2.scrollHeight + "px";
            }
        }

        function toggleAccordion(stepId, parentStepId = null) {
            const step = document.getElementById(stepId);
            const isOpen = step.style.maxHeight;

            // Toggle the current step
            if (isOpen) {
                step.style.maxHeight = null;
            } else {
                step.style.maxHeight = step.scrollHeight + "px";

                // Update parent height dynamically if provided
                if (parentStepId) {
                    updateParentHeight(parentStepId);
                }
            }
        }

        function updateParentHeight(parentStepId) {
            const parentStep = document.getElementById(parentStepId);
            if (parentStep) {
                parentStep.style.maxHeight = null; // Reset height
                parentStep.style.maxHeight = parentStep.scrollHeight + "px"; // Adjust to new content
            }
        }


        $(document).ready(function () {
            $('#issue_date').datetimepicker({
                format: 'Y-m-d H:i',
                timepicker: true,
                todayButton: true,
            });
            $('#effective_date').datetimepicker({
                format: 'Y-m-d H:i',
                timepicker: true,
                todayButton: true,
            });
            $('#timeLimit').datetimepicker({
                format: 'Y-m-d H:i',
                timepicker: true,
                todayButton: true,
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $('#locationMultiselect').multiselect({
                columns: 1,
                placeholder: 'Select Location(s)',
                search: true,
                selectAll: true,
                onChange: function (option, checked) {
                    var selectedValues = $('#locationMultiselect').val();
                    console.log('Multi-Select changed. Selected Values:', selectedValues);
                }
            });
        });

        $(document).ready(function () {
            $('#locationMultiselect').multiselect({
                columns: 1,
                placeholder: 'Select Location(s)',
                search: true,
                selectAll: true,
                onChange: function (option, checked) {
                    var selectedValues = $('#locationMultiselect').val();
                    console.log('Multi-Select changed. Selected Values:', selectedValues);
                }
            });

            $('#addnewlibrarymodal').on('show.bs.modal', function () {
                updateMultiselectFromCheckboxes();
            });

            function updateMultiselectFromCheckboxes() {
                var selectedOptions = [];
                $('.location-checkbox:checked').each(function () {
                    selectedOptions.push($(this).val());
                });
                $('#locationMultiselect').val(selectedOptions).multiselect('reload');
            }
        });



        const ReadAndSignTable = $('#kt_table_read_and_sign_library_filter').DataTable({
            processing: true,
            searching: true,
            fixedHeader: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            fixedColumns: {
                leftColumns: 3
            },
            ajax: {
                url: "{{ route('admin.Airline_ReadAndSign_filter.index') }}",
                type: "GET",
                data: function (d) {
                    d.airline_id = $('#airline_id').val(); // Add airline_id to the request
                }
            },
            columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'station',
                name: 'station',
                class: 'text-nowrap'
            }, // Station column
            {
                data: 'department',
                name: 'department',
                class: 'text-nowrap'
            },
            {
                data: 'position',
                name: 'position',
                class: 'text-nowrap'
            },
            {
                data: 'staff',
                name: 'staff',
                class: 'text-nowrap'
            },
            {
                data: 'user_name',
                name: 'user_name',
                class: 'text-nowrap'
            },
            {
                data: 'created_at',
                name: 'created_at',
                class: 'text-nowrap'
            },
            ],

            order: [
                [1, 'asc']
            ],
        });
        const ReadAndSignTableStaff = $('#kt_table_read_and_sign_library_staff').DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            fixedHeader: true,
            paging: true,
            pageLength: 500,
            lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
            ajax: {
                url: "{{ route('admin.Airline_ReadAndSign_filter.index') }}", // Ensure this route returns the correct data for staff
                type: "GET",
            },
            columns: [{
                data: 'DT_RowIndex',
                name: 'DT_RowIndex',
                orderable: false,
                searchable: false
            },
            {
                data: 'staff',
                name: 'staff',
                class: 'text-nowrap'
            }, // Use 'staff' instead of 'users.name'
            {
                data: 'station',
                name: 'station',
                class: 'text-nowrap'
            },
            {
                data: 'viewed_at',
                name: 'viewed_at',
                class: 'text-nowrap'
            },
            {
                data: 'signed_at',
                name: 'signed_at',
                class: 'text-nowrap'
            },
            ],

            order: [
                [1, 'asc']
            ],

        });
    </script>


    <script>
        $(document).ready(function () {
            // Initialize Select2 when the document is ready
            $('#positionSelect, #employeeSelect').select2({
                dropdownParent: $('#readAndsignModal'),
                width: '100%',
                multiple: true,
                placeholder: 'Select an option',
                allowClear: true
            });

            // Fetch all departments on modal load
            $.ajax({
                url: '/library-departments',
                method: 'GET',
                success: function (departments) {
                    let departmentDropdown = $('#departmentSelect');
                    departmentDropdown.empty(); // Clear previous options
                    departmentDropdown.append(
                        '<option value="">Select Department</option>'); // Add placeholder option
                    $.each(departments, function (key, department) {
                        departmentDropdown.append('<option value="' + department.id + '">' +
                            department.name + '</option>');
                    });

                    // If a department is already selected, trigger the change event to load positions
                    if ($('#departmentSelect').val()) {
                        $('#departmentSelect').trigger('change');
                    }
                },
                error: function (xhr, status, error) {
                    console.error('Error fetching departments:', error);
                }
            });

            // Fetch positions when a department is selected
            $('#departmentSelect').change(function () {
                let departmentId = $(this).val();
                if (departmentId) {
                    $.ajax({
                        url: '/positions-by-department',
                        method: 'GET',
                        data: {
                            department_id: departmentId
                        },
                        success: function (positions) {
                            let positionDropdown = $('#positionSelect');
                            positionDropdown.empty(); // Clear previous options
                            positionDropdown.append(
                                '<option value="">Select Position</option>'
                            ); // Add placeholder option
                            $.each(positions, function (key, position) {
                                positionDropdown.append('<option value="' + position
                                    .id + '">' + position.name + '</option>');
                            });

                            // Set the positions if they are already selected
                            if (typeof positionValue !== 'undefined' && positionValue.length >
                                0) {
                                positionDropdown.val(positionValue).trigger('change');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching positions:', error);
                        }
                    });
                }
            });

            // Fetch employees when positions are selected
            $('#positionSelect').change(function () {
                let positionIds = $(this).val(); // Get selected position IDs (array)
                if (positionIds && positionIds.length > 0) {
                    $.ajax({
                        url: '/employees-by-positions',
                        method: 'GET',
                        data: {
                            position_ids: positionIds
                        },
                        success: function (employees) {
                            let employeeDropdown = $('#employeeSelect');
                            employeeDropdown.empty(); // Clear previous options
                            employeeDropdown.append(
                                '<option value="">Select Employee</option>'
                            ); // Add placeholder option
                            $.each(employees, function (key, employee) {
                                employeeDropdown.append('<option value="' + employee
                                    .id + '">' + employee.name + '</option>');
                            });

                            // Set the employees if they are already selected
                            if (typeof employeeValue !== 'undefined' && employeeValue.length >
                                0) {
                                employeeDropdown.val(employeeValue).trigger('change');
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching employees:', error);
                        }
                    });
                }
            });

            // Set the values after showing the modal
            $('#readAndsignModal').on('shown.bs.modal', function () {
                // Trigger the department change to load positions and employees
                if ($('#departmentSelect').val()) {
                    $('#departmentSelect').trigger('change');
                }
            });
        });
    </script>

    <script>
        $('#toggleInputButton').change(function () {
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
        $('#addLibraryButton').on('click', function () {

            $('#library_id').val('');
            $('#library_name').val('');
            $('#library_abbr').val('');
            $('#folder_id').val('');
            // $('#new_folder').val('');
            $('#type').val('');
            $('#issue_date').val('');
            $('#effective_date').val('');
            $('#edition').val('');
            $('#details').val('');
            $('#userSelect').val('');
            $('#timeLimit').val('');
            $('.location-checkbox').prop('checked', false);
            $('#location' + location.location_id).prop('checked', false);
            $("#modalLable").text("Add Library");
        });

        $('#assignForm').submit(function (e) {
            e.preventDefault();
            $('#readAndsignModal').modal('hide');

            $('#addnewlibrarymodal').modal('show');
        });

        function library_save() {
            // Get the selected locations from the multi-select dropdown
            var selectedLocations = $('#locationMultiselect').val();


            // If no locations are selected, show an error
            if (!selectedLocations || selectedLocations.length === 0) {
                alert("Please select at least one location.");
                return;
            }

            const selectedUser = $('#employeeSelect').val();
            const timeLimit = $('#timeLimit').val();
            const assignedBy = $('#assigned_by').val();

            var airlineId = $('#airline_id').val();
            var id = $('#library_id').val();
            var name = $('#library_name').val();
            var abb = $('#library_abbr').val();
            var folder_id = $('#folder_id').val();
            // var new_folder = $('#new_folder').val();
            var type = $('#type').val();
            var issue_date = $('#issue_date').val();
            var effective_date = $('#effective_date').val();
            var edition = $('#edition').val();
            var details = $('#details').val();
            var department_id = $('#departmentSelect').val();
            var employee_id = $('#employeeSelect').val();
            var position_id = $('#positionSelect').val();

            console.log('The selected locations are:', selectedLocations);

            var data = {
                id: id,
                airline_id: airlineId,
                location: selectedLocations,
                name: name,
                abbr: abb,
                folder_id: folder_id,
                // new_folder: new_folder,

                type: type,
                issue_date: issue_date,
                effective_date: effective_date,
                edition: edition,
                details: details,
                selectedUser: selectedUser,
                timeLimit: timeLimit,
                department_id: department_id,
                employee_id: employee_id,
                position_id: position_id,
                assigned_by: assignedBy,
            };


            $.ajax({
                type: 'POST',
                url: "/admin/airline/library/library_save", // Ensure this is correct
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $('#addnewlibrarymodal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_airline_library2').DataTable().ajax.reload(null, false);
                        ReadAndSignTable.ajax.reload(null, false);
                        ReadAndSignTableStaff.ajax.reload(null, false);
                    } else {
                        $('#flash-message-container').html(response.flasher);
                    }
                },

                error: function (xhr) {
                    // Default error message
                    var errorMessage = 'Error occurred while saving the library.';

                    // If there's a specific error message from the server
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        errorMessage = xhr.responseJSON.error;
                    }

                    // Display error message using Flasher
                    flasher.error(errorMessage);
                }
            });
        }





        function editFolder(id) {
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
                    $('#folder_id').val(response.id);
                    $('#parent_id').val(response.parent_id);
                    $('#folder_name').val(response.name);
                    $('#description').val(response.description);
                    $("#flodermodalLable").text("Edit Folder");
                    $('#Create-Folder2').modal('show');

                },
                error: function () {

                },
            });
        }


        $(document).on('click', '[id^="editLib"]', function () {

            var LibraryId = $(this).data('id');

            // Construct the edit route URL using the LibraryId
            var editRoute = "{{ route('admin.airlines.editLibrary', ['id' => ':id']) }}".replace(':id', LibraryId);

            if (editRoute) {
                // Make an AJAX request to fetch the library data for the specified LibraryId
                $.ajax({
                    type: 'GET',
                    url: editRoute,
                    success: function (response) {

                        // Populate the library data into the modal fields
                        $('#library_name').val(response.library.name);
                        $('#library_abbr').val(response.library.abbr);
                        $('#airline_id').val(response.library.airline_id);
                        $('#library_id').val(response.library.id);
                        $('#type').val(response.library.type);
                        $('#issue_date').val(response.library.issue_date);
                        $('#effective_date').val(response.library.effective_date);
                        $('#edition').val(response.library.edition_no);
                        $('#details').val(response.library.details);

                        // Clear previous selections in the multi-select
                        $('#locationMultiselect').val([]).multiselect('reload');

                        // Handle selected locations
                        console.log('Selected locations:', response.selected_locations);
                        if (response.selected_locations && Array.isArray(response.selected_locations)) {
                            // Set selected options
                            $('#locationMultiselect').val(response.selected_locations).multiselect('reload');
                        }

                        // Set the selected folder in the Folder dropdown
                        $('#folder_id').val(response.library.folder_id).trigger('change');

                        // Handle Read & Sign data (Optional handling)
                        if (response.read_and_sign && response.read_and_sign.length > 0) {
                            let positionValues = [];
                            let employeeValues = [];

                            response.read_and_sign.forEach(function (record) {
                                positionValues.push(record.position_id);
                                employeeValues.push(record.employee_id);
                            });

                            var departmentId = response.read_and_sign[0].department_id;


                            // Set the positions after the department change
                            $('#departmentSelect').val(response.read_and_sign[0].department_id).trigger(
                                'change');

                            $('#departmentSelect').on('change', function () {
                                let departmentId = $(this).val();
                                if (departmentId) {
                                    $.ajax({
                                        url: '/positions-by-department',
                                        method: 'GET',
                                        data: {
                                            department_id: departmentId
                                        },
                                        success: function (positions) {
                                            let positionDropdown = $(
                                                '#positionSelect');
                                            positionDropdown.empty();
                                            positionDropdown.append(
                                                '<option value="">Select Position</option>'
                                            );
                                            $.each(positions, function (key,
                                                position) {
                                                positionDropdown.append(
                                                    '<option value="' +
                                                    position.id + '">' +
                                                    position.name +
                                                    '</option>');
                                            });
                                            // Set the positions from the fetched data
                                            positionDropdown.val(positionValues)
                                                .trigger('change');
                                        },
                                        error: function (xhr, status, error) {
                                            console.error(
                                                'Error fetching positions:',
                                                error);
                                        }
                                    });
                                }
                            });

                            // Fetch employees based on selected positions
                            $('#positionSelect').on('change', function () {
                                let positionIds = $(this).val();
                                if (positionIds && positionIds.length > 0) {
                                    $.ajax({
                                        url: '/employees-by-positions',
                                        method: 'GET',
                                        data: {
                                            position_ids: positionIds
                                        },
                                        success: function (employees) {
                                            let employeeDropdown = $(
                                                '#employeeSelect');
                                            employeeDropdown.empty();
                                            employeeDropdown.append(
                                                '<option value="">Select Employee</option>'
                                            );
                                            $.each(employees, function (key,
                                                employee) {
                                                employeeDropdown.append(
                                                    '<option value="' +
                                                    employee.id + '">' +
                                                    employee.name +
                                                    '</option>');
                                            });
                                            // Set the employees from the fetched data
                                            employeeDropdown.val(employeeValues)
                                                .trigger('change');
                                        },
                                        error: function (xhr, status, error) {
                                            console.error(
                                                'Error fetching employees:',
                                                error);
                                        }
                                    });
                                }
                            });

                            // Trigger the change event for department to load positions and employees
                            // $('#departmentSelect').trigger('change');
                            $('#departmentSelect').val(departmentId).trigger('change');



                            // Set the time limit for the read and sign
                            $('#timeLimit').val(response.read_and_sign[0].time_limit);

                            // Show the read and sign modal if it was checked
                            $('#toggleInputButton').prop('checked', true);

                        } else {
                            // If read_and_sign is empty, reset related fields
                            $('#departmentSelect').val('');
                            $('#positionSelect').val('').trigger('change');
                            $('#employeeSelect').val('').trigger('change');
                            $('#timeLimit').val('');
                            $('#toggleInputButton').prop('checked', false);
                        }

                        // Finally, open the edit modal
                        $("#modalLable").text("Edit Library")
                        $('#addnewlibrarymodal').modal('show');
                    },
                    error: function (error) {
                        console.log('Error fetching data:', error);
                    }
                });
            } else {
                console.log('Edit route is not defined.');
            }
        });









        function clearInputs() {
            $('#departmentSelect').val('').trigger('change');
            $('#positionSelect').val('').trigger('change');
            $('#employeeSelect').val('').trigger('change');
            $('#timeLimit').val('');
        }





        $(document).ready(function () {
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
            $('#searchlibrary').on('keyup', function () {

                var searchValue = $(this).val();

                Airlinelibrarytable.search(searchValue).draw();
            });

            function fetchSubfolders(folderId) {
                $.ajax({
                    url: '/get-subfolders',
                    method: 'GET',
                    data: {
                        folder_id: folderId
                    },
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
                        class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTabb ms-1 text-dark rounded border-0 ',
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
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2
                    },

                    ajax: {
                        url: "/admin/airline/library/index",
                        type: "GET",
                        data: function (d) {
                            d.airline_id = airlineId;
                            d.folder_id = selectedfolderId;
                            d.search = $('#searchlibrary').val();
                        },
                        dataSrc: function (json) {
                            console.log(json);
                            return json.data;
                        }
                    },
                    pageLength: 500,
                    columns: [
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
                        render: function (data, type, row, meta) {
                            return data; // This will render either '✔️' or '❌'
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
                        render: function (data, type, row, meta) {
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
                        render: function (data, type, row, meta) {
                            // return row.uploaded_by_user !== null ? data : '';
                            return data ? data : '';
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
                            return row.updated_by_user !== null ? data : '';
                        }
                    },
                    {
                        data: 'updated_by_user',
                        name: 'updated_by_user',
                        class: 'text-nowrap',
                    },
                        @if($mode == 'edit')
                                                {
                                data: 'document',
                                name: 'attachments',
                                class: 'text-nowrap text-center',
                                render: function (data, type, row, meta) {
                                    if (data === null) {
                                        return '<button class="rounded blueBtn w-55px" data-id="' +
                                            row.id +
                                            '" id="uploadButton" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload</button>';
                                    } else {
                                        var viewUrl =
                                            '{{ route('admin.documents.show', ':libraryId') }}';
                                        viewUrl = viewUrl.replace(':libraryId', row.id);

                                        var downloadUrl =
                                            '{{ route('admin.documents.download', ':libraryId') }}';
                                        downloadUrl = downloadUrl.replace(':libraryId', row.id);

                                        return '<div class="btn-group" role="group">' +
                                            '<a href="' + viewUrl +
                                            '" target="_blank" class="rounded-start greenBtn w-60px" style="line-height:2">View</a>' +
                                            '<a href="' + downloadUrl +
                                            '" class=" blueBtn w-60px" style="line-height:2" download>Download</a>' +
                                            '<button type="button" class="rounded-end deleteBtn w-60px" data-id="' +
                                            row.id + '" onclick="destroy_document(' + row.id +
                                            ')">Delete</button>' +
                                            '</div>';
                                    }
                                }
                            },
                        @endif


                                @if($mode == 'edit')
                                                            {
                                        data: 'actions',
                                        name: 'actions',
                                        class: 'text-nowrap text-center',
                                        orderable: false,
                                        searchable: false
                                    }
                                   @endif
                    ],
                    columnDefs: [{
                        targets: [0, 1],
                        width: "5%"
                    }],
                    order: [
                        [1, 'asc']
                    ]
                });
            }

            $('[href="#tablibrary"]').on('shown.bs.tab', function (e) {
                initializeDataTable();
            });

            $(document).on('click', '#uploadButton', function () {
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

            // Select the button using a class or other unique attribute if it doesn't have an ID
            var $uploadButton = $('#uploadModal').find('.btn-upload'); // Adjust based on the actual button class or ID

            // Disable the Upload button and change the text
            $uploadButton.prop('disabled', true).text('Uploading...');

            $.ajax({
                type: 'POST',
                url: "{{ route('admin.airline.upload_library_document') }}",
                data: formData,
                contentType: false,
                processData: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $('#uploadModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        $('#kt_table_airline_library2').DataTable().ajax.reload(null, false);
                        $uploadButton.prop('disabled', false).text('Upload');
                    }

                },
                error: function (error) {

                    console.error('Error uploading document:', error);

                    // Re-enable the button even if there is an error
                    $uploadButton.prop('disabled', false).text('Upload');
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
                        if (response.success) {
                            // Update the UI with the flash message
                            $('#flash-message-container').html(response.flasher);

                            // Reload the DataTable to reflect the deletion
                            $('#kt_table_airline_library2').DataTable().ajax.reload(null, false);
                        } else {
                            // Handle unexpected response
                            alert('An error occurred while deleting the library.');
                        }
                    },

                    error: function(xhr, status, error) {
                        // Handle any Ajax errors (e.g., network issues)
                        console.error('Error deleting library:', error);
                        alert('Failed to delete library. Please try again later.');
                    }
                });
            }
        }


        function destroy_document(libraryId) {
            if (confirm('Are you sure you want to delete this document?')) {
                var url = '{{ route('admin.documents.destroy', ':libraryId') }}'.replace(':libraryId', libraryId);
                console.log('Request URL:', url);

                $.ajax({
                    type: 'DELETE',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response.success) {
                            $('#kt_table_airline_library2').DataTable().ajax.reload(null,
                                false); // Reload the table and keep the current page
                            $('#flash-message-container').html(response.flasher);
                        }
                    },
                    error: function (error) {
                        console.error('Error deleting document:', error);
                    }
                });
            }
        }


        function deleteFolder(id) {
            var result = confirm("Are you sure you want to delete this folder?");


                if (result) {
                    $.ajax({
                        type: 'DELETE',
                        url: "{{ route('admin.deleteFolder') }}",
                        data: {
                            id: id,
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                window.location.reload();
                            }
                        },

                        error: function () {
                            $('#flash-message-container').html(response.flasher);
                        },
                    });
                }

        }

        function folder_save() {
            var name = document.getElementById('folder_name').value;
            var parent_id = document.getElementById('parent_id').value;
            var description = document.getElementById('description').value;
            console.log('Description:', description);
            var airlineId = document.getElementById('airline_id').value; // Assuming you have airline_id in your form

            $.ajax({
                type: 'POST',
                url: "{{ route('admin.airline.airline_folder_save') }}",
                data: {
                    airline_id: airlineId,
                    name: name,
                    parent_id: parent_id,
                    description: description,
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $('#flash-message-container').html(response.flasher);
                        var folderSelect = document.getElementById('folder_id');

                        var newOption = document.createElement('option');
                        newOption.value = response.folder.id;
                        newOption.text = response.folder.name;

                        folderSelect.appendChild(newOption);

                        folderSelect.value = response.folder.id;
                        if (!parent_id) {
                            var folderTabs = document.getElementById('folder-tabs');

                            var newFolder = document.createElement('li');
                            newFolder.classList.add('nav-item-inner');
                            newFolder.setAttribute('role', 'presentation');

                            var newFolderLink = document.createElement('a');
                            newFolderLink.classList.add('nav-link', 'top-button', 'pt-0', 'pb-1', 'px-2', 'fs-6', 'subTab', 'ms-1', 'text-dark', 'rounded', 'border-0');
                            newFolderLink.setAttribute('role', 'tab');
                            newFolderLink.setAttribute('data-bs-toggle', 'tab');
                            newFolderLink.setAttribute('data-folder-id', response.folder.id);
                            newFolderLink.innerText = response.folder.name;

                            var underlineSpan = document.createElement('span');
                            underlineSpan.classList.add('underline');
                            newFolderLink.appendChild(underlineSpan);

                            newFolder.appendChild(newFolderLink);

                            folderTabs.appendChild(newFolder);
                        }

                        $('#Create-Folder2').modal('hide');

                        document.getElementById('folder_name').value = '';
                        document.getElementById('parent_id').value = '';
                        document.getElementById('description').value = '';
                    }
                },
                error: function (xhr) {
                    var errorMessage = 'Error occurred while saving the folder.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    $('#flash-message-container').html(response.flasher);
                }
            });

        }
    </script>
    <script>
        document.getElementById('openCreateFolderModal').addEventListener('click', function () {

            $("#flodermodalLable").text("Create Folder");
            $('#addnewlibrarymodal').modal('show');

            $('#Create-Folder2').modal('show');
        });
    </script>
@endpush
