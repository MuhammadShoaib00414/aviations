@php
    $profile = \App\Models\Utility::get_file('uploads/avatar/');

@endphp

<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .form-check-input[type=checkbox] {
        border-radius: 0.25em;
    }

    #pc-dt-simple tr {
        background-color: white !important
    }

    #readAndSignTable tr {
        background: white !important
    }

    #readAndSignTable td {
        border: 1px solid #ddd !important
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

<div class="row">
    <div class="col-xl-12">
        <div class="row">
            <div class="col-xl-12">
                <div class="card p-5">
                    <div class="table-responsive ">
                        <table class="table tableStandard fixed" id="readAndSignTable">
                            <thead class="">
                                <tr>
                                    <th class="px-4 py-1 align-middle text-nowrap">{{ __('No') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Name') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Airline') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Created') }}</th>
                                    <th class="px-4 py-1 align-middle" nowrap="nowrap">{{ __('Last Viewed') }}</th>
                                    <th class="px-4 py-1 align-middle">{{ __('Actions') }}</th>
                                    <th class="px-4 py-1 align-middle" nowrap="nowrap">{{ __('Viewed & Signed') }}</th>
                                    <th class="px-4 py-1 align-middle">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="StaffReadAndSignViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@push('scripts')
    <script>
        function downloadReadDocument(url) {
            let link = document.createElement("a");
            link.href = url;
            link.download = url.substring(url.lastIndexOf('/') + 1);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }




        $(document).ready(function() {
            let employeeId = "{{ $employee->id }}";

            var readAndSignTable;


            $(document).on('click', '#readSignTab', function() {
                initializeReadAndSignDataTable();
            });

            function initializeReadAndSignDataTable() {
                if ($.fn.DataTable.isDataTable('#readAndSignTable')) {
                    $('#readAndSignTable').DataTable().destroy();
                }
                readAndSignTable = $('#readAndSignTable').DataTable({
                    processing: true,
                    serverSide: false,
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
                        const $tableWrapper = $('#readAndSignTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    // order: [[3, 'desc']],
                    ajax: {
                        url: "/hr/read-sign/" + employeeId + "/change",
                        type: 'GET',
                        dataSrc: function(json) {
                            console.log("AJAX Response:", json);
                            return json.data;
                        },
                        error: function(xhr) {
                            console.log("AJAX Error:", xhr.responseText);
                            alert("Error loading data. Check console.");
                        }
                    },
                    columns: [{
                            "data": "no"
                        },
                        {
                            "data": "name"
                        },
                        {
                            "data": "airline"
                        },
                        {
                            "data": "created"
                        },
                        {
                            "data": "last_viewed"
                        },
                        {
                            "data": "actions",
                            "class": "text-center",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                if (row.actions) {
                                    return `
    <td style="border: 1px solid #ddd !important;" class="text-center">
        <div class="btn-group btn-group-sx p-0" role="group" aria-label="Basic example">
            <button data-name="${row.name}" data-url="${row.actions}" data-id="${row.read_id}" type="button" class="blueBtn viewStaffReadAndSignDocumentBtn viewBtn rounded-start w-65px" onclick="viewDocument(${row.read_id})">
                View
            </button>
            <button type="button" class="downloadBtn rounded-end w-90px"
                onclick="downloadReadDocument('/storage/attachment/${row.actions}')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                Download
            </button>
        </div>
    </td>
`;

                                } else {
                                    return `<td style="border: 1px solid #ddd !important;" class="text-center">No Document Available</td>`;
                                }
                            }
                        },
                        {
                            "data": "viewed_signed",
                            "render": function(data, type, row) {
                                if (row.viewed_signed) {
                                    return `<td style="border: 1px solid #ddd !important;">${row.viewed_signed}</td>`;
                                } else {
                                    return `
                            <td style="border: 1px solid #ddd !important;" class="text-center">
                             ❌
                            </td>
                        `;
                                }
                            }
                        },
                        {
                            "data": "read_id",
                            "orderable": false,
                            "searchable": false,
                            "render": function(data, type, row) {
                                if (!row.viewed_signed) {
                                    return `
                                    @can('Staff Profile Read & Sign Edit')
                                        
                                    
                            <td style="border: 1px solid #ddd !important;" class="text-start">
                                <div class="text-danger text-nowrap">
                                    Please view or download the document and then sign it.
                                </div>
                                <div class="my-2 d-flex">
                                    <input class="form-check-input h-15px w-15px view-sign-checkbox" type="checkbox" data-id="${row.read_id}">
                                    <span class="ms-2">Check here to indicate that you have read and signed the document</span>
                                </div>
                                <div class="btn-group btn-group-sx p-0" role="group">
                                    <button type="button" class="submitButton submitButton-green confirmBtn rounded ms-0" data-id="${row.read_id}">Confirm</button>
                                </div>
                            </td>@endcan`;
                                } else {
                                    return `<td style="border: 1px solid #ddd !important;">✔️ Signed</td>`;
                                }
                            }
                        }
                    ],
                    rowCallback: function(row, data, index) {
                        // Indexing starts from 1, so we add 1 to the index for correct numbering
                        $('td', row).eq(0).html(index + 1); // Add the row number to the first column
                    },
                    drawCallback: function() {
                        bindConfirmButtonEvents();
                    }
                });
            }






            function bindConfirmButtonEvents() {
                $('.confirmBtn').off('click').on('click', function() {
                    let row = $(this).closest('tr');
                    let readId = $(this).data('id');
                    let checkbox = row.find('.view-sign-checkbox');

                    if (checkbox.is(':checked')) {
                        $.ajax({
                            url: '/hr/read&sign-update-sign-at',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                read_id: readId,
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#flash-message-container').html(response.flasher);
                                    readAndSignTable.ajax.reload(null, false);
                                    // $('#readandsign').DataTable().ajax.reload(null, false);
                                } else {
                                    alert('Remove failed. Please try again.');
                                }

                                // console.log("Updated successfully", response);
                                // $('#readandsign').DataTable().ajax.reload(null, false);
                            },
                            error: function(xhr) {
                                console.log("Error:", xhr.responseText);
                                alert("Something went wrong. Check console.");
                            }
                        });
                    } else {
                        alert("Please check the box before confirming.");
                    }
                });
            }

        });


        // function viewDocument(fileUrl, readId) {
        //
        //  $.ajax({
        //    url: '/hr/read&sign-update-last-viewed',
        //  method: 'POST',
        // data: {
        //   _token: '{{ csrf_token() }}',
        // read_id: readId,
        //},
        //success: function(response) {
        //  window.open(fileUrl, '_blank');
        // $('#readAndSignTable').DataTable().ajax.reload(null, false);

        //},
        //error: function(xhr) {
        //  console.log("Error:", xhr.responseText);
        // alert("Something went wrong.");
        //}

        // });

        // location.reload();
        //}

        $(document).on("click", ".viewStaffReadAndSignDocumentBtn", function() {
            let FileName = $(this).data("url");
            let FileNameTitle = $(this).data("name");
            $("#StaffReadAndSignViewDocument #ViewerTitle").text(FileNameTitle);
            let ext = FileName.split('.').pop().toLowerCase();
            let html = "";
            let fileUrl = FileName ? `{{ asset('/storage/attachment/${FileName}') }}` : null;

            if (ext == "pdf") {
                html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);
                $('.pdfViewer').attr('data', fileUrl);

            } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                html =
                    `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);

            } else if (ext == "txt") {
                html =
                    `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);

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
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);

            } else if (ext == "csv") {
                html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);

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
                $("#StaffReadAndSignViewDocument #ViewerModalBody").html(html);
            }

            $("#StaffReadAndSignViewDocument").modal("show");
        });
    </script>
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })

        function viewDocument(readId) {
            // console.log('Viewing document for Read ID:', readId);
            $.ajax({
                url: '/update-read-date/' + readId, // Assuming you have a route for this
                method: 'PUT', // Or POST if you're adding a new date
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'), // CSRF Token
                    read_id: readId
                },
                success: function(response) {
                    $('#readAndSignTable').DataTable().ajax.reload(null, false);
                },
                error: function(error) {
                    console.error('Error updating date:', error);
                }
            });
        }
    </script>
    {{-- <script type="text/javascript">
        // View Document


        // Download document
        function downloadReadDocument(fileUrl) {
            var link = document.createElement('a');
            link.href = fileUrl;
            link.download = fileUrl.split('/').pop(); // Extract file name from URL
            document.body.appendChild(link);
            // Programmatically click the link to trigger the download
            link.click();

            // Remove the link from the body
            document.body.removeChild(link);
        }

        // Confirm button click
        $(document).ready(function() {
            // Handle confirm button click
            $('.confirmBtn').on('click', function() {
                let row = $(this).closest('tr');
                let readId = $(this).data('id');
                let checkbox = row.find('.view-sign-checkbox');

                if (checkbox.is(':checked')) {

                    $.ajax({
                        url: '/hr/read&sign-update-sign-at', // Update this URL based on your routes
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            read_id: readId,
                        },
                    });
                    location.reload();
                }
            });
        });
    </script> --}}
@endpush
{{-- </x-default-layout> --}}
