<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
    Library Settings
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Library Settings</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs " role="tablist">
        @can('Library Gsrm View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#tabDhs"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active">
                    GSRM
                </a>
            </li>
        @endcan
        @can('Library Airline View')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0"
                    role="tab" aria-selected="false" href="#tabairline" data-bs-toggle="tab" tabindex="-1">
                    Airline
                </a>
            </li>
        @endcan
    </ul>
    <div class="tab-content">
        @can('Library Gsrm View')
         <div class="tab-pane fade show active tableStandard" role="tabpanel" aria-labelledby="flightsTab-tab"
            id="tabDhs">

            <div class="add-button px-0 col-11 ms-0 col-lg-6  text-md-start d-flex">
                @can('Add Library Create')
                    <a href="{{ url('/add-library') }}" target="_blank">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 mr-2" data-toggle="modal"
                            data-target="#addaircraft">
                            <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                            Add Library
                        </button></a>
                @endcan
                @can('Folder Structure View')
                    <a href="{{ url('/fold-structure') }}" target="_blank">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-toggle="modal"
                            data-target="">
                            Folder Structure
                        </button></a>
                @endcan

                @can('Read & Sign View')
                    <a href="{{ url('/Read&Sign') }}" target="_blank">
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-toggle="modal"
                            data-target="">
                            Read & Sign
                        </button></a>
                @endcan

                @can('Folder Structure Create')
                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 ms-2" data-bs-toggle="modal"
                        data-bs-target="#Create-Folder">
                        <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                        Create Folder
                    </button>
                @endcan
            </div>



                         <ul class="nav nav-tabs nav-line-tabs border-0 mb-1" role="tablist">
                             <li class="nav-item-inner" role="presentation">
                                 <a role="tab" aria-selected="true" href="#taball" id="all-folder" data-bs-toggle="tab"
                                     class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative">
                                     All
                                     <span class="underline"></span>
                                 </a>
                             </li>

                             @foreach($folders as $folder)
                                 @if($folder->parent_id === null)
                                     <li class="nav-item-inner" role="presentation">
                                         <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 ms-1 text-dark border-0 position-relative"
                                             role="tab" data-bs-toggle="tab" href="#taball" data-folder-id="{{ $folder->id }}">
                                             {{ $folder->name }}
                                             <span class="underline"></span>
                                         </a>
                                     </li>
                                 @endif
                             @endforeach
                         </ul>
                            {{-- Second Child--}}
                         <div class="tab-content ">
                             <div class="tab-pane fade  show active" id="subfoldersTab" role="tabpanel">
                                 <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist" id="subfoldersTabList">
                                 </ul>
                             </div>
                         </div>

                            {{-- Third Child--}}

                         <div class="tab-content ">
                             <div class="tab-pane fade  show active" id="subsfoldersTab" role="tabpanel">
                                 <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist" id="subChildfoldersTabList">
                                 </ul>
                             </div>
                         </div>



             <div class="row">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i  >
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" id="librarySearchField" name="datatables-search"
                             class="input rounded py-2 w-250px ps-4" placeholder="Search Airline">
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

            <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">

                <div class="data-table table-responsive  ">
                    <table class="table align-middle" id="kt_table_library">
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
        </div>
        @endcan
        <div class="tab-pane fade" id="tabairline" role="tabpanel">
            <div class="row my-2">
                <div class="col ms-0 searchCol">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i  >
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" data-kt-docs-table-filter="search" id="airlneSearchField" name="as-search"
                             class="input rounded py-2 w-250px ps-4" placeholder="Search">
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
            <div class="data-table table-responsive align-middle mt-1">
                <table class="table align-middle tableStandard" id="kt_table_airline_library">
                    <thead class="text-center">
                        <tr class="align-middle">
                            <th rowspan="1" class="w-1">No</th>
                            <th rowspan="1" class="px-5">Logo</th>
                            <th rowspan="1" class="px-5">Airline</th>
                            <th rowspan="1" class="px-5">IATA</th>
                            <th rowspan="1" class="px-5">ICAO</th>
                            <th rowspan="1" class="px-5">No of Documents</th>
                            <th rowspan="1" class="px-5">Last Updated</th>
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
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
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
                                <select required name="parent_id"  id="parent_id" class="input rounded" data-control="select2">
                                    <option value="">Select a parent directory</option>
                                    @foreach($folders as $folder)
                                        @if($folder->parent_id === null)
                                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                            @foreach ($folder->subfolders as $subfolder)
                                                <option value="{{ $subfolder->id }}">-- {{ $subfolder->name }}</option>

                                                @foreach ($subfolder->subfolders as $subsubfolder)
                                                    <option value="{{ $subsubfolder->id }}">---{{ $subsubfolder->name }}</option>
                                                @endforeach
                                            @endforeach
                                        @endif
                                    @endforeach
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
                <div class="modal-footer pt-1">
                    <button onclick="folder_save()" class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save <i class="fa-save fa-solid"></i></button>
                </div>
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
                       Upload Library
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm">
                        <input type="hidden" id="library_id" name="library_id" value="">
                        <div class="row">
                            <div class="col-5">
                                <label for="document" class="form-label">Choose Document:</label>
                            </div>
                            <div class="col-7">
                                <input type="file" class="input rounded" id="document" name="document">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer pt-1">
                    <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="submitButton" id="uploadSubmit"
                        onclick="upload_document()">Upload</button>

                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $('#parent_id').select2({
            });



            document.querySelectorAll('.nav-link').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Toggle the current folder's subfolder visibility
                    const folderId = this.getAttribute('data-folder-id');
                    const subfolderList = document.getElementById('subfolder-' + folderId);

                    // Toggle subfolder visibility
                    if (subfolderList.style.display === 'none' || subfolderList.style.display === '') {
                        subfolderList.style.display = 'block';
                    } else {
                        subfolderList.style.display = 'none';
                    }
                });
            });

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
                    var subChildfoldersTabList = $('#subChildfoldersTabList');

                    subChildfoldersTabList.empty();
                    subfoldersTabList.empty();

                    $.each(subfolders, function (index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0',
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

                // Third Child Folder
                $('#subfoldersTabList').on('click', 'a', function (e) {

                    var folderId = $(this).data('folder-id');
                    $.ajax({
                        url: '/get-subfolders',
                        method: 'GET',
                        data: { folder_id: folderId },
                        success: function (response) {
                            renderSubChildfolders(response.subfolders);
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching subfolders:', error);
                        }
                    });
                });

                 function renderSubChildfolders(subfolders) {
                    var subChildfoldersTabList = $('#subChildfoldersTabList');

                    subChildfoldersTabList.empty();

                    $.each(subfolders, function (index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0',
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
                        subChildfoldersTabList.append(listItem);
                    });

                }




                LibraryTable = $('#kt_table_library').DataTable({
                    processing: true,
                    serverSide: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns:4,
                    },
                    ajax: {
                        url: "{{ route('admin.library.index_main') }}",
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
                            data: 'document',
                            name: 'attachments',
                            class: 'text-nowrap',
                            @can('Attach')
                            render: function (data, type, row, meta) {
                                if (data === null) {
                                    return '<button class="blueBtn rounded" data-id="' + row.id + '" id="uploadButton" data-bs-toggle="modal" data-bs-target="#uploadModal">Upload</button>';
                                } else {
                                    var viewUrl = '{{ route("admin.documents.show", ":libraryId") }}';
                                    viewUrl = viewUrl.replace(':libraryId', row.id);

                                    var downloadUrl = '{{ asset('storage/attachment') }}/' + data;

                                    return '<div class="btn-group" role="group">' +
                                        '<a href="' + viewUrl + '" target="_blank" class="rounded-start greenBtn px-2">View</a>' +
                                        '<button class="downloadBtn blueBtn px-2" data-document="' + downloadUrl + '">Download</button>' +
                                        '<button type="button" class="rounded-end deleteBtn" data-id="' + row.id + '" onclick="destroy_document(' + row.id + ')">Delete</button>' +
                                        '</div>';
                                }
                            }
                            @endcan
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

                $('#librarySearchField').on('keyup', function() {
                    var table = $('#kt_table_library').DataTable();
                    table.search($('#librarySearchField').val()).draw();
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
                        if (response.success) {
                            $('#uploadModal').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            $('#document').val('');
                            LibraryTable.ajax.reload();
                        }
                    },
                    error: function (error) {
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
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                LibraryTable.ajax.reload();
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            function destroy_document(libraryId) {
                if (confirm('Are you sure you want to delete this document?')) {
                    var url = '{{ route("admin.documents.destroy", ":libraryId") }}'.replace(':libraryId', libraryId);
                    console.log('Request URL:', url);

                    $.ajax({
                        type: 'DELETE',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            if (response.success) {
                                // Update the UI with the flash message
                                $('#flash-message-container').html(response.flasher);
                                LibraryTable.ajax.reload();
                            }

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

                        if (response.success) {
                            $('#Create-Folder').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            location.reload();
                        }else{
                            $('#Create-Folder').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                        }

                    },
                    error: function () {

                    },
                });
            }


            LibraryAirlineTable = $('#kt_table_airline_library').DataTable({
                processing: true,
                serverSide: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                ajax: {
                    url: "{{ route('admin.library.airlines') }}",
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

            $('#airlneSearchField').on('keyup', function() {
                var table = $('#kt_table_airline_library').DataTable();
                table.search($('#airlneSearchField').val()).draw();
            });

            // Download Document
            $(document).on('click', '.downloadBtn', function() {
                var fileUrl = $(this).data('document');
                var link = document.createElement('a');
                link.href = fileUrl;
                link.download = '';
                link.click();
            });

        </script>
    @endpush
</x-default-layout>
