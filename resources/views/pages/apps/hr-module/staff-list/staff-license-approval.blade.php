@push('script-page')
    <script>
        var scrollSpy = new bootstrap.ScrollSpy(document.body, {
            target: '#useradd-sidenav',
            offset: 300
        })
    </script>
@endpush

@php
    $User = \App\Models\User::where('id', $employee->user_id)->select('type')->first();
@endphp

<style>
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
        <div class="card p-5">
            @can('Staff Profile License Approvals Create')
                <div class="row">
                    <div class="col ps-8">
                        <button class="submitButton w-200px" id="attachLicenseBtn">Attach Licenses & Approvals
                        </button>
                    </div>
                </div>
            @endcan
            <div class="data-table table-responsive  ">
                <table class="table tableStandard table-bordered border-dark mt-2 align-middle" id="attachLicensesTable"
                    style="width:100%">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5 text-nowrap">No</th>
                            <th class="align-middle px-5 text-nowrap">Licenses & Approvals</th>
                            <th class="align-middle px-5">Abbr</th>
                            <th class="align-middle px-5">DOI</th>
                            <th class="align-middle px-5">DEX</th>
                            <th class="align-middle px-5">Document</th>
                            {{-- <th class="align-middle px-5">Upload</th> --}}
                            <th class="align-middle px-5">Created</th>
                            <th class="align-middle px-5">Updated</th>
                            <th class="align-middle px-5">History</th>
                            <th class="align-middle px-5">Status</th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <input type="hidden" id="attachLicenseId" value="">
            <input type="file" id="filedocumentInput" style="display: none;">

            <div class="modal fade" id="attachLicenseApproval" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white px-2 py-0">
                            <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                                Attach Licenses & Approvals
                            </h5>
                            <button type="button"
                                class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body py-2">
                            <form id="approvalLicenceForm">
                                <div class="row">
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class=" w-175px">Staff</label>
                                        <div class="input-group">

                                            {{ $employee->name }}
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class=" w-150px">License</label>
                                        <div class="input-group ms-6">
                                            <select class="input rounded h-25px" data-control="select2" id="license"
                                                name="license">
                                                <option value="" selected disabled>Select Type</option>
                                                @foreach ($licenseApprovals as $licenseApproval)
                                                    <option value="{{ $licenseApproval->id }}">
                                                        {{ $licenseApproval->name }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7">
                                        <label class="w-175px">DOI</label>
                                        <div class="input-group">
                                            <input type="text" class="rounded input dmyDatepicker" id="doi"
                                                value="{{ $from_date ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 d-flex mt-7 mb-4">
                                        <label class="w-175px">DEX</label>
                                        <div class="input-group">
                                            <input type="text" class="rounded input dmyDatepicker" id="dex"
                                                value="{{ $to_date ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer py-4">
                            <div class=" d-flex mt-4">
                                <button class="submitButton" id="attachBtn">Attach</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<div class="modal fade" id="LicenseApprovalviewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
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

<script>
    $(document).ready(function() {
        let employeeId = "{{ $employee->id }}"; // Get employee ID from Blade variable

        var attachLicensesTable;


        $(document).on('click', '#licenseApprovalTab', function() {
            // alert('as');
            initializeLicenseApprovalDataTable();
        });

        function initializeLicenseApprovalDataTable() {
            if ($.fn.DataTable.isDataTable('#attachLicensesTable')) {
                $('#attachLicensesTable').DataTable().destroy();
            }

            attachLicensesTable = $('#attachLicensesTable').DataTable({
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
                    const $tableWrapper = $('#attachLicensesTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                ajax: "/hr/attach-licenses/data/{{ Crypt::encrypt($employee->id) }}",
                columns: [
                    // {
                    //     data: 'no',
                    //     name: 'no',
                    //     orderable: false,   // disables sorting
                    //     searchable: false   // disables searching
                    // },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'license_name',
                        name: 'license_name',
                        orderable: true,
                        searchable: true,
                    },
                    {
                        data: 'abbr',
                        name: 'abbr'
                    },
                    {
                        data: 'doi',
                        name: 'doi'
                    },
                    {
                        data: 'dex',
                        name: 'dex',
                        render: function(data, type, row) {
                            return `<span class="dex-date" data-id="${row.id}" data-date="${data}">${data}</span>`;

                        }
                    },

                    {
                        data: 'actions',
                        name: 'actions',
                        class: 'text-center',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (data) {
                                return `
                                    <div class="btn-group btn-group-sx" role="group">
                                        <button class="blueBtn w-65px rounded-start viewLicenseDocument" data-name="${row.license.name}" data-url="${data}">View</button>
                                        <button onclick="downloadDocument('/uploads/attach-license-document/${data}')"class="downloadBtn w-90px"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
</svg>Download</button>
                                        <button class="removeBtn w-65px rounded-end" onclick="removeDocument(${row.remove})">Remove</button>
<!--                                        <button class="greenBtn rounded-end" onclick="triggerFileUpload(${row.remove})">Upload</button>-->
                                    </div>
                                `;
                            }
                            return `<button class="uploadBtn w-90px rounded" onclick="triggerFileUpload(${row.remove})"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-20px">
  <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
</svg>Upload</button>`;
                        }
                    },
                    // {
                    //     data: 'document',
                    //     name: 'document'
                    // },
                    {
                        data: 'created',
                        name: 'created_at'
                    },
                    {
                        data: 'updated',
                        name: 'updated_at'
                    },
                    {
                        data: 'history',
                        name: 'history',
                        render: function(data, type, row) {
                            return `<a class="text-danger text-nowrap" href="${data}">Show History</a>`;
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            let statusClass = data === 'Valid' ? 'greenBtn' : 'deleteBtn';
                            return `<button class="${statusClass} rounded w-70px">${data}</button>`;
                        }
                    },
                    {
                        data: 'remove',
                        name: 'remove',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return data ?
                                `<button class="deleteBtn delAttachLicense rounded w-70px" data-id="${data}">Delete</button>` :
                                '';
                        }
                    }
                ]
            });

        }


        $('#attachLicenseApproval').on('hidden.bs.modal', function() {
            $('#approvalLicenceForm')[0].reset();
            var now = new Date();
            var today = now.getFullYear() + '-' + ('0' + (now.getMonth() + 1)).slice(-2) + '-' + ('0' +
                now
                .getDate()).slice(-2);
            $('#doi').val(today);
        })



        // Update DEX date
        $(document).on('click', '.dex-date', function(e) {
            e.preventDefault();

            const licenseId = $(this).data('id');
            const currentDate = $(this).data('date');
            const clickedElement = $(this);

            // Create a temporary input element for the date picker
            const dateInput = $('<input>', {
                type: 'text',
                id: 'tempDatePicker',
                class: 'tempDateFilter',
                value: currentDate !== '--' ? currentDate : ''
            });


            clickedElement.replaceWith(dateInput);


            $('.tempDateFilter').datetimepicker({
                format: 'd-M-Y',
                timepicker: false,
                onSelectDate: function(dp, $input) {
                    const newDate = $input.val();

                    // Send AJAX request to update the date
                    $.ajax({
                        url: '/hr/attach-licenses/update-dex',
                        method: 'POST',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            license_id: licenseId,
                            dex_date: newDate
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#flash-message-container').html(response
                                    .flasher);
                                attachLicensesTable.ajax.reload(null, false);
                            }
                        },
                        error: function(xhr) {
                            alert('Failed to update DEX date');
                            attachLicensesTable.ajax.reload(null, false);
                        }
                    });
                }
            });

            // Open the datetimepicker immediately
            $('.tempDateFilter').datetimepicker('show');

            // Handle click away - destroy the picker if clicked elsewhere
            $(document).one('click', function(e) {
                if (!$(e.target).closest('.xdsoft_datetimepicker, #tempDatePicker').length) {
                    $('.tempDateFilter').datetimepicker('destroy');
                    attachLicensesTable.ajax.reload(null, false);
                }
            });
        });

        $(document).on('click', '#attachLicenseBtn', function() {
            $("#attachLicenseApproval").modal("show");

            // Initialize Select2 with search enabled (default behavior)
            $('#license').select2({
                dropdownParent: $(
                    '#attachLicenseApproval') // Make sure this matches the modal's ID
            });
        });

        $('#attachBtn').on('click', function(event) {
            event.preventDefault();
            var $btn = $(this);
            $btn.prop('disabled', true).text('Attaching...');

            var formData = {
                license_id: $('#license').val(),
                doi: $('#doi').val(),
                dex: $('#dex').val(),
                _token: '{{ csrf_token() }}'
            };

            $.ajax({
                url: '/hr/attach-license',
                type: 'POST',
                data: formData,
                success: function(response) {

                    if (response.success) {
                        const selectedLicenseId = $('#license').val();
                        $('#license option[value="' + selectedLicenseId + '"]').remove();


                        $("#attachLicenseApproval").modal('hide');
                        // Reset form
                        $('#license').val(null).trigger('change');
                        $('#doi').val('');
                        $('#dex').val('');

                        $('#flash-message-container').html(response.flasher);
                        attachLicensesTable.ajax.reload();
                    } else {
                        // Handle error response
                        alert('Something went wrong. Please try again.');
                    }


                    // location.reload();
                },

                complete: function() {
                    $btn.prop('disabled', false).text('Attach');
                }

            });
        });


        $(document).on('click', '.delAttachLicense', function() {
            let attachlicenseId = $(this).data('id');

            var result = confirm("Are you sure you want to delete?");

            if (result) {
                // Make the AJAX request if the user confirms
                $.ajax({
                    url: '/hr/attach-licenses/delete/' + attachlicenseId,
                    method: 'Get',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            attachLicensesTable.ajax.reload();
                        } else {
                            // Handle error response
                            alert('Something went wrong. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('Error deleting the attachment: ' + error);
                    }
                });
            }
        });


    });
</script>
{{-- </x-default-layout> --}}
<script type="text/javascript">
    $(document).ready(function() {
        $('.dmyDatepicker').datetimepicker({
            format: 'Y-m-d',
            timepicker: false
        });
        // Set today's date for DOI field
        var now = new Date();
        var today = now.getFullYear() + '-' + ('0' + (now.getMonth() + 1)).slice(-2) + '-' + ('0' + now
            .getDate()).slice(-2);
        $('#doi').val(today);

        // Date picker for DOI and DEX
        $('.datepicker').datepicker({
            changeYear: true,
            yearRange: "1900:2030",
            dateFormat: "Y-m-d",
            onSelect: function(dateText, inst) {
                if (inst.id === "doi") {
                    var startDate = $(this).val();
                    $("#dex").datepicker("option", "minDate", startDate); // Set min date for DEX
                    calculateTotalDays();
                } else if (inst.id === "dex") {
                    calculateTotalDays();
                }
            }
        });

        // Function to calculate total days between DOI and DEX
        function calculateTotalDays() {
            var startDate = $('#doi').val();
            var endDate = $('#dex').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);

                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date

                    $('#total_days_show').val(daysDiff); // Display total days
                } else {
                    $('#total_days_show').val('');
                }
            } else {
                $('#total_days_show').val('');
            }
        }

        // Event listener to recalculate total days on DOI/DEX change
        $('#doi, #dex').on('change', function() {
            calculateTotalDays();
        });





        // Get Date Calendar for DOI and DEX
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1);
            var day = now.getDate();
            if (month < 10) month = "0" + month;
            if (day < 10) day = "0" + day;
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);

            // Initialize datepickers
            $('.datepicker').datepicker({
                changeYear: true,
                yearRange: "1900:2030",
                dateFormat: "yy-mm-dd",
                onSelect: function(dateText, inst) {
                    if (inst.id === "doi") {
                        var startDate = $(this).val();
                        $("#dex").datepicker("option", "minDate",
                            startDate); // Set min date for DEX
                        calculateTotalDays();
                    } else if (inst.id === "dex") {
                        calculateTotalDays();
                    }
                }
            });

            $('#doi').val(today); // Set today's date for DOI


            function calculateTotalDays() {
                var startDate = $('#doi').val();
                var endDate = $('#dex').val();

                if (startDate && endDate) {
                    var start = new Date(startDate);
                    var end = new Date(endDate);

                    if (!isNaN(start) && !isNaN(end) && end >= start) {
                        var timeDiff = end - start;
                        var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date

                        $('#total_days_show').val(daysDiff); // Display total days
                    } else {
                        $('#total_days_show').val('');
                    }
                } else {
                    $('#total_days_show').val('');
                }
            }

            $('#doi, #dex').on('change', function() {
                calculateTotalDays();
            });
        });


    });


    // Upload document for license
    function triggerFileUpload(attachLicenseId) {
        let attachLicenseInput = document.getElementById('attachLicenseId');
        let fileInput = document.getElementById('filedocumentInput');

        if (!attachLicenseInput || !fileInput) {
            console.error("Error: Required input fields not found.");
            return;
        }

        attachLicenseInput.value = attachLicenseId;
        fileInput.click();
    }

    document.getElementById('filedocumentInput').addEventListener('change', function(event) {
        let file = event.target.files[0];
        let attachLicenseId = document.getElementById('attachLicenseId').value;

        if (file && attachLicenseId) {
            let formData = new FormData();
            formData.append('document', file);
            formData.append('attach_license_id', attachLicenseId);
            formData.append('_token', '{{ csrf_token() }}'); // CSRF token

            fetch('{{ url('/hr/licenses/upload') }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json()) // Convert response to JSON
                .then(data => {

                    if (data.success) {
                        $('#flash-message-container').html(data.flasher);
                        $('#attachLicensesTable').DataTable().ajax.reload(null, false);
                    } else {
                        alert('Upload failed. Please try again.');
                    }
                })
                .catch(error => console.error("Upload Error:", error));
        }
    });

    // Remove attach license document
    function removeDocument(attachLicenseId) {
        if (confirm('Are you sure you want to remove this document?')) {
            fetch('{{ url('/hr/licenses/remove') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // CSRF token
                    },
                    body: JSON.stringify({
                        attach_license_id: attachLicenseId
                    })
                })
                .then(response => response.json()) // Convert response to JSON
                .then(data => {

                    if (data.success) {
                        $('#flash-message-container').html(data.flasher);
                        $('#attachLicensesTable').DataTable().ajax.reload(null, false);
                    } else {
                        alert('Remove failed. Please try again.');
                    }

                })
                .catch(error => console.error("Remove Error:", error));
        }
    }
    // View Document
    // function viewLicenseDocument(fileUrl) {
    //     // Open the file in a new tab
    //     window.open(fileUrl, '_blank');
    // }

    $(document).on("click", ".viewLicenseDocument", function() {
        let FileName = $(this).data("url");
        let FileNameTitle = $(this).data("name");
        $("#LicenseApprovalviewDocument #ViewerTitle").text(FileNameTitle);
        let ext = FileName.split('.').pop().toLowerCase();
        let html = "";
        let fileUrl = FileName ? `{{ asset('uploads/attach-license-document/${FileName}') }}` : null;

        if (ext == "pdf") {
            html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);
            $('.pdfViewer').attr('data', fileUrl);

        } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
            html =
                `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);

        } else if (ext == "txt") {
            html =
                `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);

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
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);

        } else if (ext == "csv") {
            html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);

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
            $("#LicenseApprovalviewDocument #ViewerModalBody").html(html);
        }

        $("#LicenseApprovalviewDocument").modal("show");
    });

    // Download document
    function downloadDocument(fileUrl) {

        var link = document.createElement('a');
        link.href = fileUrl;
        link.download = fileUrl.split('/').pop(); // Extract file name from URL


        document.body.appendChild(link);

        // Programmatically click the link to trigger the download
        link.click();

        // Remove the link from the body
        document.body.removeChild(link);
    }
</script>
