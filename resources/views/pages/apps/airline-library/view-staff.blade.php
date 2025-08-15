<x-default-layout>
    <style>
        #emailGroupsTable_filter {
            display: none;
        }

        #kt_table_read_and_sign_library_staff .bg-whitee {
            background-color: white !important
        }

        #kt_table_read_and_sign_library_staff .bg-successs {
            background-color: rgb(1 155 129 / 21%) !important
        }

        #kt_table_read_and_sign_library_staff .bg-dangerr {
            background-color: #fff4e2 !important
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

        #kt_table_read_and_sign_library_staff tbody tr {
            height: 35px;
        }
    </style>
    @section('title', 'View Staff')
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="" aria-current="page">Library</a></li>
                <li><a href="#">View Staff</a></li>
            </ul>
        </div>
    </div>
    <main class="container-fluid ps-0">
        <div class="row">
            <div class="col-12 my-3">
                <a class="oceanBg text-white py-1 px-3 fs-6 rounded my-2" data-bs-toggle="tab" aria-selected="true"
                    role="tab" tabindex="-1">{{ $library->name }} </a>
            </div>
        </div>
        <h5>
            Created On {{ date('d M y H:i', strtotime($library->created_at)) }}
        </h5>
        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
            <a href="javascript:void(0)" data-name="{{ $library->name }}" data-url="{{ $library->document }}"
                class="document-view-btn blueBtn text-center rounded-start w-100px pt-1">View</a>
            <button class="downloadBtns downloadBtn rounded-end w-100px"
                data-document="{{ asset('storage/attachment/' . $library->document) }}"><svg
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="h-20px">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>Download</button>
        </div>
        <ul class="nav nav-tabs nav-line-tabs ps-0" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#filters" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active"
                    tabindex="-1">Filters
                </a>
            </li>
            <li class="nav-item-inner ms-3" role="presentation">
                <a role="tab" aria-selected="false" href="#staffFilters" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0">Staff
                </a>
            </li>
        </ul>
        <div class="tab-content mb-2">
            <div class="tab-pane fade show active" id="filters" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="data-table table-responsive align-middle mt-1">
                    <table class="table align-middle tableStandard" id="filterTable">
                        <thead class="text-center">
                            <tr class="align-middle">
                                <th class="px-1">No</th>
                                <th>Station</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Staff</th>
                                <th>Created By</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="staffFilters" role="tabpanel" aria-labelledby="flightsTab-tab">
                <div class="data-table table-responsive align-middle mt-1">
                    <table class="table align-middle tableStandard" id="kt_table_read_and_sign_library_staff">
                        <thead class="text-center">
                            <tr class="align-middle">
                                <th class="px-1" style="width: 7%">No</th>
                                <th>Staff</th>
                                <th>Station</th>
                                <th>Last Viewed</th>
                                <th>Viewed & Signed</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td></td>
                                <td>
                                    <h6>Filters:</h6>
                                    <div class="d-flex">
                                        <div class="me-3 fw-bold">Locations:</div>
                                        @if (!empty($LocationNames))
                                            @foreach ($LocationNames as $name)
                                                <div class="me-2">{{ $name }}</div>
                                            @endforeach

                                        @endif
                                    </div>
                                    <div class="d-flex">
                                        <div class="me-3 fw-bold">Department:</div>
                                        @if (!empty($departments))
                                            @foreach ($departments as $department)
                                                <div class="me-2">{{ $department }}</div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="d-flex w-400px flex-wrap">
                                        <div class="me-3 fw-bold">Positions:</div>
                                        @if (!empty($positions))
                                            @foreach ($positions as $position)
                                                <div class="me-2 ">{{ $position }}</div>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="d-flex">
                                        <div class="me-3 fw-bold">Created By:</div>
                                        <div>{{ $createdBy != null ? $createdBy : '' }}
                                        </div>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



    </main>
    <div class="modal fade" id="ReadAndSignViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
            var staticRow = $('#kt_table_read_and_sign_library_staff tbody tr').first().detach();
            var ReadAndSignTableStaff = null;
            var filterTable = null;

            function ReadAndSign() {
                ReadAndSignTableStaff = $('#kt_table_read_and_sign_library_staff').DataTable({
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
                    ajax: {
                        url: "{{ route('admin.viewAirlineStaff.index', ['id' => $library->id]) }}", // Ensure this route returns the correct data for staff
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
                            class: 'text-nowrap',
                            render: function(data, type, row) {
                                return '<a href="' + data.staff_url + '" target="_blank">' + data.name + '</a>';
                            }
                        },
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
                    initComplete: function() {
                        $(this).prepend(staticRow);
                        const $tableWrapper = $('#kt_table_read_and_sign_library_staff').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    rowCallback: function(row, data, index) {
                        // Apply the background color based on the status_color
                        if (data.status_color) {
                            $(row).addClass(data.status_color);
                        }
                    }

                });
            }


            $('#viewSearchField').on('keyup', function() {
                ReadAndSignTableStaff.search(this.value).draw();
            });

            function FilterTable() {
                filterTable = $('#filterTable').DataTable({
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
                    ajax: {
                        url: "{{ route('admin.viewAirlineStaff.filter', ['id' => $library->id]) }}", // Ensure this route returns the correct data for staff
                        type: "GET",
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
                            class: 'text-nowrap',
                        },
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
                            data: 'employee',
                            name: 'employee',
                            class: 'text-nowrap'
                        },
                        {
                            data: 'created_by',
                            name: 'created_by',
                            class: 'text-nowrap'
                        },
                    ],
                    initComplete: function() {

                        const $tableWrapper = $('#filterTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    rowCallback: function(row, data, index) {
                        // Apply the background color based on the status_color
                        if (data.status_color) {
                            $(row).addClass(data.status_color);
                        }
                    }

                });
            }

            FilterTable();
            $('a[href="#staffFilters"]').on('shown.bs.tab', function() {
                if ($.fn.DataTable.isDataTable('#kt_table_read_and_sign_library_staff')) {
                    $('#kt_table_read_and_sign_library_staff').DataTable().destroy();
                }
                ReadAndSign();
            });

            $('a[href="#filters"]').on('shown.bs.tab', function() {
                if ($.fn.DataTable.isDataTable('#filterTable')) {
                    $('#filterTable').DataTable().destroy();
                }
                FilterTable();
            });



            $(document).on('click', '.downloadBtns', function() {
                var fileUrl = $(this).data('document');
                var link = document.createElement('a');
                link.href = fileUrl;
                link.download = '';
                link.click();
            });

            $(document).on("click", ".document-view-btn", function() {
                let FileName = $(this).data("url");
                let FileNameTitle = $(this).data("name");
                $("#ReadAndSignViewDocument #ViewerTitle").text(FileNameTitle);
                let ext = FileName.split('.').pop().toLowerCase();
                let html = "";
                let fileUrl = FileName ? `{{ asset('/storage/attachment/${FileName}') }}` : null;

                if (ext == "pdf") {
                    html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);
                    $('.pdfViewer').attr('data', fileUrl);

                } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                    html =
                        `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);

                } else if (ext == "txt") {
                    html =
                        `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);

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
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);

                } else if (ext == "csv") {
                    html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);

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
                    $("#ReadAndSignViewDocument #ViewerModalBody").html(html);
                }

                $("#ReadAndSignViewDocument").modal("show");
            });
        </script>
    @endpush
</x-default-layout>
