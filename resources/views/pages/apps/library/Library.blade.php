<x-default-layout>
    @section('title')
        Library Settings
    @endsection
    <style>
        #kt_table_airline_library thead {
            position: sticky !important;
            top: 5.3rem;
            z-index: 89;
            left: 0;
        }

        .csv-preview-container {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background: white;
        }

        #csvTable {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        #csvTable th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        #csvTable tr:hover td {
            background-color: #f8f9fa !important;
        }

        #csvTable td {
            border: 1px solid #ececec;
            vertical-align: top;
        }

        .csv-info {
            padding: 6px 12px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-200px">Library Settings</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        @can('Library Gsrm View')
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" data-bs-toggle="tab" href="#tabDhs"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 active">
                    {{ $logo->company_abbr }}
                </a>
            </li>
        @endcan
        @can('Library Airline View')
            <li class="nav-item-inner ms-2" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0"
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

                <div class="add-button px-0 col-11 ms-0  text-md-start d-flex">
                    @can('Add Library Create')
                        <a href="{{ url('/add-library') }}" target="_blank">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 me-2" data-toggle="modal"
                                data-target="#addaircraft">
                                <span class="rounded me-1 text-white py-1 px-2 greenBtn mb-2">+</span>
                                Add Document
                            </button></a>
                    @endcan
                    @can('Folder Structure View')
                        <a href="{{ url('/fold-structure') }}" target="_blank">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 me-2" data-toggle="modal"
                                data-target="">
                                Folder Structure
                            </button></a>
                    @endcan

                    @can('Read & Sign View')
                        <a href="{{ url('/Read&Sign') }}" target="_blank">
                            <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 me-2" data-toggle="modal"
                                data-target="">
                                Read & Sign
                            </button></a>
                    @endcan

                    @can('Folder Structure Create')
                        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2 me-2" data-bs-toggle="modal"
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

                    @foreach ($folders as $folder)
                        @if ($folder->parent_id === null)
                            <li class="nav-item-inner" role="presentation">
                                <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative"
                                    role="tab" data-bs-toggle="tab" href="#taball" data-folder-id="{{ $folder->id }}">
                                    {{ $folder->name }}
                                    <span class="underline"></span>
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
                {{-- Second Child --}}
                <div class="tab-content ">
                    <div class="tab-pane fade  show active" id="subfoldersTab" role="tabpanel">
                        <ul class="nav nav-tabs nav-line-tabs border-0 ms-6" role="tablist" id="subfoldersTabList">
                        </ul>
                    </div>
                </div>

                {{-- Third Child --}}

                <div class="tab-content ">
                    <div class="tab-pane fade  show active" id="subsfoldersTab" role="tabpanel">
                        <ul class="nav nav-tabs nav-line-tabs border-0 ms-6" role="tablist" id="subChildfoldersTabList">
                        </ul>
                    </div>
                </div>



                <div class="row">

                    <div class="col-md-12 mt-1 m-t-1">
                        <div class="d-flex justify-content-end exportBtns">

                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel">Export to
                                        Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv">Export to
                                        CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf">Export to
                                        PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade show active" id="taball" role="tabpanel" aria-labelledby="flightsTab-tab">

                    <div class="data-table table-responsive  ">
                        <table class="table align-middle" id="kt_table_library">
                            <thead class="text-center h-20px">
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
                                    <th class="px-5">User
                                    </th>
                                    <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                                    </th>
                                    <th class="px-5">User
                                    </th>
                                    <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                                    </th>
                                    <th class="px-5">User
                                    </th>
                                    <th class="px-5" style="border-right: 1px solid #ddd !important">Time
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        @endcan
        @can('Library Airline View')
            <div class="tab-pane fade" id="tabairline" role="tabpanel">
                <div class="row mt-2">
                    <div class="col">
                        <div class="d-flex justify-content-end exportBtns">
                            <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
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
                                    <button class="menu-link px-3 tableExportBtns copyToClipboard2">Copy to
                                        Clipboard</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportExcel2">Export to Excel</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportCsv2">Export to CSV</button>
                                </div>
                                <div class="menu-item px-3">
                                    <button class="menu-link px-3 tableExportBtns exportPdf2">Export to PDF</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="data-table">
                    <table class="table tableStandard" id="kt_table_airline_library" style="width: 100% !important">
                        <thead class="text-center">
                            <tr class="align-middle">
                                <th class="px-5">No</th>
                                <th class="px-5">Logo</th>
                                <th class="px-5">IATA</th>
                                <th class="px-5">ICAO</th>
                                <th class="px-5">No of Documents</th>
                                <th class="px-5">Last Updated</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        @endcan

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
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <div class="col-sm-12 d-flex">
                            <label class="w-175px">Parent Folder</label>
                            <div class="input-group">
                                <select required name="parent_id" id="parent_id" class="input rounded"
                                    data-control="select2">
                                    <option value="">Select a parent folder</option>
                                    @foreach ($folders as $folder)
                                        @if ($folder->parent_id === null)
                                            <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                            @foreach ($folder->subfolders as $subfolder)
                                                <option value="{{ $subfolder->id }}">-- {{ $subfolder->name }}
                                                </option>

                                                @foreach ($subfolder->subfolders as $subsubfolder)
                                                    <option value="{{ $subsubfolder->id }}">
                                                        ---{{ $subsubfolder->name }}</option>
                                                @endforeach
                                            @endforeach
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-6">
                            <label class=" w-175px">Folder</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded" value="" id="folder_name">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-6">
                            <label class=" w-175px">Description</label>
                            <div class="input-group">
                                <textarea required="" type="text" name="text" autocomplete="off" class="input rounded" value=""
                                    id="description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-1">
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
                        Upload Library
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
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
                    <button type="button" class="submitButton submitButton-red"
                        data-bs-dismiss="modal">Close</button>
                    <button type="button" class="submitButton" id="uploadSubmit"
                        onclick="upload_document()">Upload</button>

                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        <span id="ViewerTitle"></span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex my-5" id="ViewerModalBody">

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $('#parent_id').select2({});

            $(document).ready(function() {
                $('#parent_id').select2({
                    dropdownParent: $('#Create-Folder'),
                });

                // Tool Tip initialize
                $('[data-bs-toggle="tooltip"]').tooltip();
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
            $(document).ready(function() {
                $('.nav-tabs a:first').tab('show');

                $('.nav-tabs a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                    var targetTabId = $(e.target).attr('href');
                    $(targetTabId).find('.nav-tabs a:first').tab('show');
                });

                $('.nav-link').on('click', function() {
                    var folderId = $(this).data('folder-id');
                    fetchSubfolders(folderId);

                    selectedfolderId = $(this).data('folder-id');
                    LibraryTable.ajax.reload();

                });



                function fetchSubfolders(folderId) {
                    $.ajax({
                        url: '/get-subfolders',
                        method: 'GET',
                        data: {
                            folder_id: folderId
                        },
                        success: function(response) {
                            renderSubfolders(response.subfolders);
                        },
                        error: function(xhr, status, error) {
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

                    $.each(subfolders, function(index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTab me-2 text-dark rounded border-0',
                            role: 'tab',
                            'data-bs-toggle': 'tab',
                            href: '#subfolder-' + subfolder.id,
                            text: subfolder.name
                        });

                        link.on('click', function() {
                            selectedfolderId = $(this).data('folder-id');
                            LibraryTable.ajax.reload();
                        });

                        link.attr('data-folder-id', subfolder.id);

                        listItem.append(link);
                        subfoldersTabList.append(listItem);
                    });

                }

                // Third Child Folder
                $('#subfoldersTabList').on('click', 'a', function(e) {

                    var folderId = $(this).data('folder-id');
                    $.ajax({
                        url: '/get-subfolders',
                        method: 'GET',
                        data: {
                            folder_id: folderId
                        },
                        success: function(response) {
                            renderSubChildfolders(response.subfolders);
                        },
                        error: function(xhr, status, error) {
                            console.error('Error fetching subfolders:', error);
                        }
                    });
                });

                function renderSubChildfolders(subfolders) {
                    var subChildfoldersTabList = $('#subChildfoldersTabList');

                    subChildfoldersTabList.empty();

                    $.each(subfolders, function(index, subfolder) {
                        var listItem = $('<li>', {
                            class: 'nav-item-inner',
                            role: 'presentation'
                        });

                        var link = $('<a>', {
                            class: 'nav-link top-button pt-0 pb-1 px-2 fs-6 subTab me-2 text-dark rounded border-0',
                            role: 'tab',
                            'data-bs-toggle': 'tab',
                            href: '#subfolder-' + subfolder.id,
                            text: subfolder.name
                        });

                        link.on('click', function() {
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
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true,
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    initComplete: function() {
                        const $tableWrapper = $('#kt_table_library').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    order: [
                        [9, 'desc']
                    ],
                    buttons: [{
                            extend: 'excelHtml5',
                            title: () => "GSRM-Library",
                            filename: 'GSRM-Library_' + new Date().toISOString().slice(0, 10),
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        },
                        {
                            extend: 'csvHtml5',
                            text: 'CSV',
                            title: () => "GSRM-Library"
                        },
                        {
                            extend: 'pdfHtml5',
                            title: () => "GSRM-Library",
                            orientation: 'landscape',
                            pageSize: 'A2',
                            customize: (doc) => {
                                doc.pageMargins = [10, 10, 10, 10]; // Reduce margins
                                doc.content[1].layout = {
                                    hLineWidth: () => 0.5,
                                    vLineWidth: () => 0.1,
                                    paddingLeft: () => 4,
                                    paddingRight: () => 4
                                };
                            }
                        },
                        {
                            extend: 'copyHtml5', // Add Copy Button
                            text: 'Copy to Clipboard', // Customize button text
                            exportOptions: {
                                columns: ':visible' // Export only visible columns
                            }
                        }
                    ],
                    ajax: {
                        url: "{{ route('admin.library.index_main') }}",
                        data: function(d) {
                            d.folder_id = selectedfolderId;
                        },
                        type: "GET",
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'name',
                            name: 'name',
                            class: 'text-wrap'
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
                                if (data !== null && data !== 'x') {
                                    // Return a tick mark if there's data (other than 'x')
                                    return '✔️'; // This will render a tick mark
                                } else {
                                    // Return a cross if there's no data or data is 'x'
                                    return '❌'; // This will render a cross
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
                            data: 'created_by_user',
                            name: 'created_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'created_at',
                            name: 'created_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.created_by_user !== null ? data :
                                    ''; // Ensures created_at shows up only if created_by_user exists
                            }
                        },
                        {
                            data: 'uploaded_by_user',
                            name: 'uploaded_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'uploaded_at',
                            name: 'uploaded_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.uploaded_by_user !== null ? data :
                                    ''; // Ensures uploaded_at shows up only if uploaded_by_user exists
                            }
                        },
                        {
                            data: 'updated_by_user',
                            name: 'updated_by_user',
                            class: 'text-nowrap',
                        },
                        {
                            data: 'updated_at',
                            name: 'updated_at',
                            class: 'text-nowrap',
                            render: function(data, type, row, meta) {
                                return row.updated_by_user !== null ? data :
                                    ''; // Ensures updated_at shows up only if updated_by_user exists
                            }
                        },
                        {
                            data: 'document',
                            name: 'attachments',
                            class: 'text-nowrap text-center',
                            @can('Attachment')
                                render: function(data, type, row, meta) {
                                    if (data === null) {
                                        return `@can('Attachment Create')
                <button class="uploadBtn w-90px rounded" 
                        data-id="${row.id}" 
                        id="uploadButton" 
                        data-bs-toggle="modal" 
                        data-bs-target="#uploadModal">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
                         stroke-width="1.5" stroke="currentColor" class="h-20px">
                        <path stroke-linecap="round" stroke-linejoin="round" 
                              d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    Upload
                </button>
            @else ${''} @endcan`;
                                    } else {
                                        var viewUrl = data ? data : '';
                                        var downloadUrl = '{{ asset('storage/attachment') }}/' + data;

                                        var buttons = [];

                                        @can('Attachment View')
                                            buttons.push(
                                                '<a href="javascript:void(0)" ' +
                                                'data-name="' + row.raw_name + '" ' +
                                                'data-url="' + viewUrl + '" ' +
                                                'class="LibraryDocumentViewBtn blueBtn px-2 w-65px" ' +
                                                'style="line-height:2.2">View</a>'
                                            );
                                            buttons.push(
                                                '<button class="downloadBtn downloadBtns px-2 w-90px" data-document="' +
                                                downloadUrl + '">' +
                                                '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" ' +
                                                'stroke-width="1.5" stroke="currentColor" class="h-20px">' +
                                                '<path stroke-linecap="round" stroke-linejoin="round" ' +
                                                'd="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />' +
                                                '</svg>Download</button>'
                                            );
                                        @endcan

                                        @can('Attachment Delete')
                                            buttons.push(
                                                '<button type="button" class="deleteBtn w-65px" data-id="' +
                                                row.id +
                                                '" onclick="destroy_document(' + row.id +
                                                ')">Delete</button>'
                                            );
                                        @endcan

                                        // Apply rounded classes dynamically
                                        if (buttons.length > 0) {
                                            buttons[0] = buttons[0].replace('class="',
                                                'class="rounded-start ');
                                            buttons[buttons.length - 1] = buttons[buttons.length - 1]
                                                .replace('class="', 'class="rounded-end ');
                                        }

                                        return '<div class="btn-group" role="group">' + buttons.join(
                                            '') + '</div>';
                                    }
                                }
                            @endcan
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            class: 'text-nowrap',
                            orderable: false,
                            searchable: false
                        },
                    ],

                    drawCallback: function(settings) {
                        // Force renumbering after every draw (sorting, pagination, etc.)
                        var api = this.api();
                        api.column(0, {
                            page: 'current'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }

                });
                // Export to CSV
                $('.exportCsv').on('click', function() {
                    LibraryTable.button('.buttons-csv').trigger(); // Trigger CSV export
                });

                // Export to Excel
                $('.exportExcel').on('click', function() {
                    LibraryTable.button('.buttons-excel').trigger(); // Trigger Excel export
                });

                // Export to PDF
                $('.exportPdf').on('click', function() {
                    LibraryTable.button('.buttons-pdf').trigger(); // Trigger PDF export
                });

                // Trigger Copy to Clipboard
                $('.copyToClipboard').on('click', function() {
                    LibraryTable.button('.buttons-copy').trigger();
                });
                $('#librarySearchField').on('keyup', function() {
                    LibraryTable.search($('#librarySearchField').val()).draw();
                });


                // Document Viewer Here

                $(document).on("click", ".LibraryDocumentViewBtn", function() {
                    let FileName = $(this).data("url");
                    let title = $(this).data("name");
                    $("#ViewerTitle").text(title);
                    let ext = FileName.split('.').pop().toLowerCase();
                    let html = "";
                    let fileUrl = FileName ? `{{ asset('storage/attachment/${FileName}') }}` :
                        null;

                    if (ext == "pdf") {
                        html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                        $("#ViewerModalBody").html(html);
                        $('.pdfViewer').attr('data', fileUrl);

                    } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                        html =
                            `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "txt") {
                        html =
                            `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                $(".txt-preview-container").text(data);
                            },
                            error: function() {
                                $(".txt-preview-container").text(
                                    "Error: File could not be loaded.");
                            }
                        });

                    } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                        ext == "pptx") {
                        html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "csv") {
                        html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                let lines = data.split('\n').filter(line => line.trim() !== '');
                                let tableHead = '';
                                let tableBody = '';
                                let rowCount = 0;
                                let colCount = 0;

                                if (lines.length > 0) {
                                    // Process headers
                                    let headers = lines[0].split(',');
                                    colCount = headers.length;
                                    tableHead += '<tr>';
                                    headers.forEach(header => {
                                        tableHead +=
                                            `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                                    });
                                    tableHead += '</tr>';

                                    // Process rows
                                    for (let i = 1; i < lines.length; i++) {
                                        let cells = lines[i].split(',');
                                        if (cells.length === colCount) { // Only add complete rows
                                            rowCount++;
                                            tableBody += '<tr>';
                                            cells.forEach(cell => {
                                                tableBody +=
                                                    `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                            });
                                            tableBody += '</tr>';
                                        }
                                    }
                                }

                                $("#csvTable thead").html(tableHead);
                                $("#csvTable tbody").html(tableBody);
                                $(".csv-info").html(
                                    `Showing ${rowCount} rows × ${colCount} columns`);

                                // Apply additional styling after table is loaded
                                $("#csvTable").css('width', '100%');
                                $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                                $("#csvTable").addClass('table-sm'); // For more compact view
                            },
                            error: function() {
                                $("#csvTable").html(
                                    '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                                );
                            }
                        });
                    } else {
                        html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
                        $("#ViewerModalBody").html(html);
                    }

                    $("#viewDocument").modal("show");
                });




                $('#uploadButton').on('click', function() {
                    $('#uploadModal').modal('show');
                });

                $(document).on('click', '#uploadButton', function() {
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

                if (!documentFile) {
                    alert('Please select a file first.');
                    return;
                }

                // const allowedType = 'application/pdf';
                // const allowedExt = /\.pdf$/i;

                // if (documentFile.type !== allowedType || !allowedExt.test(documentFile.name)) {
                //     alert('❌ Only PDF files are allowed.');
                //     $('#document').val(''); // reset input
                //     return;
                // }

                $.ajax({
                    type: 'POST',
                    url: 'library/upload_document',
                    data: formData,
                    contentType: false,
                    processData: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#uploadModal').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            $('#document').val('');
                            LibraryTable.ajax.reload();
                        }
                    },
                    error: function(error) {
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
                            if (response.success) {
                                $('#flash-message-container').html(response.flasher);
                                LibraryTable.ajax.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            }

            function destroy_document(libraryId) {
                if (confirm('Are you sure you want to delete this document?')) {
                    var url = '{{ route('admin.documents.destroy', ':libraryId') }}'.replace(':libraryId', libraryId);


                    $.ajax({
                        type: 'DELETE',
                        url: url,
                        data: {
                            flag: 'admin_library',
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if (response.success) {
                                // Update the UI with the flash message
                                $('#flash-message-container').html(response.flasher);
                                LibraryTable.ajax.reload();
                            }

                        },
                        error: function(error) {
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
                    success: function(response) {

                        if (response.success) {
                            $('#Create-Folder').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                            location.reload();
                        } else {
                            $('#Create-Folder').modal('hide');
                            $('#flash-message-container').html(response.flasher);
                        }

                    },
                    error: function() {

                    },
                });
            }


            LibraryAirlineTable = $('#kt_table_airline_library').DataTable({
                processing: true,
                searching: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                order: [
                    [1, 'asc']
                ],
                buttons: [{
                        extend: 'excelHtml5',
                        title: () => "Airline-Library",
                        filename: 'Airline-Library_' + new Date().toISOString()
                            .slice(0, 10),
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',
                        title: () => "Airline-Library"
                    },
                    {
                        extend: 'pdfHtml5',
                        title: () => "Airline-Library",
                        orientation: 'landscape',
                        pageSize: 'A2',
                        customize: (doc) => {
                            doc.pageMargins = [10, 10, 10,
                                10
                            ]; // Reduce margins
                            doc.content[1].layout = {
                                hLineWidth: () => 0.5,
                                vLineWidth: () => 0.1,
                                paddingLeft: () => 4,
                                paddingRight: () => 4
                            };
                        }
                    },
                    {
                        extend: 'copyHtml5', // Add Copy Button
                        text: 'Copy to Clipboard', // Customize button text
                        exportOptions: {
                            columns: ':visible' // Export only visible columns
                        }
                    }
                ],
                ajax: {
                    url: "{{ route('admin.library.airlines') }}",
                    type: "GET",
                },
                columns: [

                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'picture',
                        name: 'logo',
                        class: 'text-nowrap'
                    },

                    {
                        data: 'iata',
                        name: 'IATA',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'icao',
                        name: 'ICAO',
                        class: 'text-nowrap',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'document_count',
                        name: 'Documents',
                        class: 'text-nowrap',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'last_updated',
                        name: 'last_updated',
                        class: 'text-nowrap',
                        orderable: false,
                        searchable: false
                    },

                ],
                drawCallback: function(settings) {
                    var api = this.api();
                    api.column(0, {
                        page: 'current'
                    }).nodes().each(function(cell, i) {
                        cell.innerHTML = i + 1;
                    });
                },
            });
            // Export to CSV
            $('.exportCsv2').on('click', function() {
                LibraryAirlineTable.button('.buttons-csv').trigger(); // Trigger CSV export
            });

            // Export to Excel
            $('.exportExcel2').on('click', function() {
                LibraryAirlineTable.button('.buttons-excel').trigger(); // Trigger Excel export
            });

            // Export to PDF
            $('.exportPdf2').on('click', function() {
                LibraryAirlineTable.button('.buttons-pdf').trigger(); // Trigger PDF export
            });

            // Trigger Copy to Clipboard
            $('.copyToClipboard2').on('click', function() {
                LibraryAirlineTable.button('.buttons-copy').trigger();
            });
            $('#airlineSearchField').on('keyup', function() {
                LibraryAirlineTable.search($('#airlineSearchField').val()).draw();
            });

            $('#kt_table_airline_library').on('draw.dt', function() {
                $('[data-bs-toggle="tooltip"]').tooltip();
            });



            // Download Document
            $(document).on('click', '.downloadBtns', function() {
                var fileUrl = $(this).data('document');
                var link = document.createElement('a');
                link.href = fileUrl;
                link.download = '';
                link.click();
            });
        </script>
    @endpush


</x-default-layout>
<style>
    div#kt_table_library_length {
        position: absolute !important;
        right: 0 !important;
    }

    div.dataTables_wrapper div.dataTables_filter {
        text-align: left !important;
    }
</style>
