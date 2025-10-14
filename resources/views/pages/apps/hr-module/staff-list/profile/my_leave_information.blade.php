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
<div class="row px-4">
    <div class="col-lg-12 mt-4">
        <div class="table-responsive">
            <table class="table tableStandard" id="leaveInformationTable">
                <thead>
                    <tr>
                        @if (\Auth::user()->type != 'employee')
                            <th class="px-4 align-middle text-nowrap py-1">{{ __('Employee') }}</th>
                        @endif
                        <th class="px-4 align-middle py-1">{{ __('Notes') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Status') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Leave Type') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Total Days') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Applied On') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Start Date') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('End Date') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Document') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Leave Reason') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Last Update') }}</th>
                        <th class="px-4 align-middle py-1 text-nowrap">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>


                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Edit Position Modal -->
<div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-body">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light" id="editEmailGroupLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Apply for Leave
                    </h5>
                    <button type="button" class=" w-30px rounded-circle  mt-1 deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>


                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6">
                            <input type="hidden" name="employee_id" value="">
                            <div class="form-group">
                                {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                                <select name="leave_type_id" id="leave_type_id" class="input rounded select h-25px">
                                    <option value="">
                                        {{ __('Select Leave Type') }}</option>
                                    @foreach ($leavetypes as $data)
                                        <option value="{{ $data->id }}">
                                            {{ $data->title }} (<p class="float-right pr-5">
                                                {{ $data->days }}</p>)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class=" col-lg-5 col-sm-5 pe-0">
                            <div class="form-group mb-0">
                                {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label']) }}
                                <input type="file" class="input rounded h-25px" id="profile" name="profile">
                            </div>

                        </div>
                        <div class="col-lg-1 pt-14">
                            <div id="attachment-section" class="form-group"></div>
                        </div>
                    </div>
                    <div class="row" id="modal-body-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                {{ Form::label('start_date', __('Start Date'), ['class' => 'col-form-label']) }}
                                {{ Form::text('start_date', null, ['class' => 'input rounded d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'start_date']) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{ Form::label('end_date', __('End Date'), ['class' => 'col-form-label']) }}
                                {{ Form::text('end_date', null, ['class' => 'input rounded d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'end_date']) }}
                            </div>
                        </div>
                    </div>
                    <div class="row" id="modal-body-2">
                        <div class="col-md-12">
                            <div class="form-group">
                                {{ Form::label('total_days', __('Total Days'), ['class' => 'col-form-label']) }}
                                <input type="text" id="total_days" name="total_days" class="input rounded total_days"
                                    readonly>
                            </div>
                        </div>


                        <div class="col-md-12">
                            <div class="form-group">
                                {{ Form::label('leave_reason', __('Leave Reason'), ['class' => 'col-form-label']) }}
                                <textarea name="leave_reason" class="input rounded" id="leave_reason" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="submit" value="{{ __('Update') }}" class="submitButton" id="updateBtn">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-light" id="confirmDeleteModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px"> Confirm
                    Cancellation
                </h5>
                <button type="button" class="w-30px rounded-circle mt-1 deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-3">
                <p>Are you sure you want to Cancel this leave request?</p>
                <!-- Remark field -->
                <div class="form-group">
                    <label for="deleteRemark">Enter Remark</label>
                    <textarea class="input rounded" id="deleteRemark" name="remark" placeholder="Enter a reason for cancellation"></textarea>
                </div>
                <!-- Error message placeholder -->
                <div id="remarkError" class="text-danger" style="display: none; margin-top: 10px;"></div>
            </div>
            <div class="modal-footer py-3">
                <button type="button" class="submitButton submitButton-green" id="confirmDeleteBtn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userInfoApprovalDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-1 px-2">
                <h5 class="modal-title fs-6 text-white" id="toddlersLabel"></h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="data-table table-responsive">
                    <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Reason</th>
                                <th class="align-middle px-5" nowrap="nowrap">Leave Type</th>
                                <th class="align-middle px-5">Notes</th>
                                <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                <th class="align-middle px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody id="leaveDetailsTableBodyShow"></tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
<!-- HTML code -->
<div class="modal fade" id="pendingInfoLeavesDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true" style="display: none">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-1 px-2">
                <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                    <!-- Modal title will be set dynamically -->
                </h5>
                <button type="button" class="w-30px rounded-circle deleteBtn " data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="data-table table-responsive">
                    <table class="table tableStandard table-bordered border-dark mt-0 align-middle">
                        <thead class="text-center">
                            <tr>
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Reason</th>
                                <th class="align-middle px-5 text-nowrap">Leave Type</th>
                                <th class="align-middle px-5">Notes</th>
                                <th class="align-middle px-5">Remarks</th>
                                <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                <th class="align-middle px-5">Status</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody id="leaveDetailsTableBody">
                            <!-- Leave details will be inserted here dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="LeaveViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="LeaveViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="LeaveViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {

        var leaveInformationTable;

        $(document).on('click', '#LeaveManagementTab', function() {
            initializeMyLeaveInfoDataTable();
        });

        $(document).on('click', '#myLeaveInformationTab', function() {
            initializeMyLeaveInfoDataTable();
        });

        function initializeMyLeaveInfoDataTable() {
            if ($.fn.DataTable.isDataTable('#leaveInformationTable')) {
                $('#leaveInformationTable').DataTable().destroy();
            }
            leaveInformationTable = $('#leaveInformationTable').DataTable({
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                initComplete: function() {
                    const $tableWrapper = $('#leaveInformationTable').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                dom: 'lfrtip',
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 2
                },
                scrollX: true,

                ajax: {
                    url: "{{ url('my-leave-information') }}",
                    type: "GET",
                    data: function(d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [
                    @if (\Auth::user()->type != 'employee')
                        {
                            data: 'employee',
                            name: 'employee'
                        },
                    @endif {
                        data: 'notes',
                        name: 'notes',
                        orderable: false,
                        searchable: false,
                        class: 'cursor-pointer'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        class: 'cursor-pointer'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'applied_on',
                        name: 'applied_on'
                    },
                    {
                        data: 'start_date',
                        name: 'start_date'
                    },
                    {
                        data: 'end_date',
                        name: 'end_date'
                    },
                    {
                        data: 'document',
                        name: 'document',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'leave_reason',
                        name: 'leave_reason'
                    },
                    {
                        data: 'last_update',
                        name: 'last_update'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        }

        // Set the CSRF token in the AJAX request headers
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // View Document Here

        $(document).on("click", ".viewDocumentBtn", function() {
            let FileName = $(this).data("url");
            let FileNameTitle = $(this).data("name");
            $("#LeaveViewerTitle").text(FileNameTitle);
            let ext = FileName.split('.').pop().toLowerCase();
            let html = "";
            let fileUrl = FileName ? `{{ asset('uploads/leave-attachment/${FileName}') }}` :
                null;

            if (ext == "pdf") {
                html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                $("#LeaveViewerModalBody").html(html);
                $('.pdfViewer').attr('data', fileUrl);

            } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                html =
                    `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                $("#LeaveViewerModalBody").html(html);

            } else if (ext == "txt") {
                html =
                    `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                $("#LeaveViewerModalBody").html(html);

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
                $("#LeaveViewerModalBody").html(html);

            } else if (ext == "csv") {
                html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                $("#LeaveViewerModalBody").html(html);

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
                $("#LeaveViewerModalBody").html(html);
            }

            $("#LeaveViewDocument").modal("show");
        });

        // Edit button click event
        $(document).on('click', '.leaveEditBtn', function() {
            var leaveId = $(this).data('id');

            // Make an AJAX request to get the leave details
            $.ajax({
                url: '/leave/' + leaveId + '/get-action-data',
                method: 'GET',
                success: function(response) {
                    console.log(response.leave.total_leave_days);
                    $('#editPositionModal').find('input[name="employee_id"]').val(response
                        .leave.id);
                    $('#editPositionModal').find('select[name="leave_type_id"]').val(
                        response.leave.leave_type_id);
                    $('#editPositionModal').find('input[name="start_date"]').val(response
                        .leave.start_date);
                    $('#editPositionModal').find('input[name="end_date"]').val(response
                        .leave.end_date);
                    $('#editPositionModal').find('input[name="total_days"]').val(response
                        .leave.total_leave_days);
                    $('#editPositionModal').find('textarea[name="leave_reason"]').val(
                        response
                        .leave.leave_reason);

                    // Check if leave attachment is available
                    if (response.leave.leave_attachment) {
                        $('#attachment-section').html(`
                        <a href="uploads/leave-attachment/${response.leave.leave_attachment}" download="${response.leave.leave_attachment}">
                            <i class="fa fa-download">
                                <img src="uploads/leave-attachment/${response.leave.leave_attachment}" alt="">
                            </i>
                        </a>
                    `);
                    } else {
                        $('#attachment-section').html(`
                        <a>
                            <i class="fa fa-download">
                                <img alt="">
                            </i>
                        </a>
                    `);
                    }

                    $('#editPositionModal').modal('show');
                }
            });
        });


        // Delete button click event
        let leaveIdToDelete;
        $(document).on('click', '.leaveDelBtn', function() {
            leaveIdToDelete = $(this).data('form-id');
            $('#confirmDeleteModal').modal('show');
        });

        // Confirm delete button click event
        $(document).on('click', '#confirmDeleteBtn', function() {
            const remark = $('#deleteRemark').val();
            const remarkError = $('#remarkError');

            // remarkError.text('').hide();
            //
            // if (!remark.trim()) {
            //     remarkError.text('Please enter a reason for cancelling the leave.').show();
            //     return;
            // }

            $.ajax({
                url: '/hr/leave-management/destroy/' + leaveIdToDelete,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    remark: remark
                },
                success: function(response) {
                    if (response.success) {
                        $('#confirmDeleteModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        leaveInformationTable.ajax.reload();
                    } else {
                        $('#confirmDeleteModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }
                },
                error: function(xhr, status, error) {
                    $('#confirmDeleteModal').modal('hide');

                }
            });
        });

        // Update button click event
        $('#updateBtn').on('click', function() {
            var leaveId = $('#editPositionModal').find('input[name="employee_id"]').val();
            var formData = new FormData();
            formData.append('leave_type_id', $('#editPositionModal').find(
                'select[name="leave_type_id"]').val());
            formData.append('start_date', $('#editPositionModal').find('input[name="start_date"]')
                .val());
            formData.append('end_date', $('#editPositionModal').find('input[name="end_date"]').val());
            formData.append('leave_reason', $('#editPositionModal').find(
                'textarea[name="leave_reason"]').val());

            var fileInput = $('#editPositionModal').find('input[name="profile"]')[0];
            if (fileInput.files.length > 0) {
                formData.append('profile', fileInput.files[0]);
            }

            $.ajax({
                url: '/hr/leave-management/' + leaveId,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        $('#editPositionModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        leaveInformationTable.ajax.reload();

                    } else {
                        $('#editPositionModal').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }


                },
                error: function(xhr, status, error) {

                }
            });
        });
    });
    $(document).ready(function() {
        // Initialize datepickers with year range
        $('.datepicker').datepicker({
            changeYear: true,
            yearRange: "1900:2030",
            dateFormat: "yy-mm-dd",
            onSelect: function(dateText, inst) {
                // Handle changes in the datepicker
                if (inst.id === "start_date") {
                    var startDate = $(this).val();
                    $("#end_date").datepicker("option", "minDate", startDate);
                    calculateTotalDays();
                } else if (inst.id === "end_date") {
                    calculateTotalDays();
                }
            }
        });

        // Set current date in start_date field
        var now = new Date();
        var month = (now.getMonth() + 1);
        var day = now.getDate();
        if (month < 10) month = "0" + month;
        if (day < 10) day = "0" + day;
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('#start_date').val(today);

        // Function to calculate total days
        function calculateTotalDays() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);
                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
                        1; // Add 1 to include the end date
                    $('#total_days').val(daysDiff);
                } else {
                    $('#total_days').val('');
                }
            } else {
                $('#total_days').val('');
            }
        }

        // Event listeners for date changes
        $('#start_date, #end_date').on('change', function() {
            calculateTotalDays();
        });
    });

    $(document).ready(function() {
        $('#pendingInfoLeavesDetails').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);
            var tbody = $('#leaveDetailsTableBody');

            // Show loading indicator
            tbody.html('<tr><td colspan="9" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: '/hr/leave-management/details/' + leaveId,
                method: 'GET',
                success: function(response) {
                    tbody.empty(); // Clear loading indicator


                    if (response.leaveDetails.length > 0) {
                        response.leaveDetails.forEach(function(detail, index) {

                            var statusClass =
                                'greenBtn text-light text-center rounded w-75px h-15px pb-5';
                            if (detail.status === 'Pending') {
                                statusClass =
                                    'editBtn text-center text-light rounded w-75px h-15px pb-5';
                            } else if (detail.status === 'Review Required') {
                                statusClass =
                                    'action-btn bg-info text-center text-light rounded w-115px fs-8';
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn deleteBtn text-center text-light rounded w-75px h-15px pb-5 fs-8';
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-danger text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Cancelled'; // Show "Declined" instead of "Reject"
                            }

                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                '<td>' + detail.pending_with + '</td>' +
                                '<td>' + detail.station + '</td>' +
                                '<td>' + detail.position + '</td>' +
                                '<td>' + detail.message + '</td>' +
                                '<td>' + detail.leaveType + '</td>' +
                                '<td class="text-nowrap">' + detail.notes +
                                '</td>' +
                                '<td class="text-nowrap">' + detail.remark +
                                '</td>' +
                                '<td>' + detail.reviewed_at + '</td>' +
                                '<td><div class="' + statusClass + '">' + detail
                                .status + '</div></td>' +
                                '</tr>';
                            tbody.append(row);
                        });

                        modal.find('.modal-title').text(response.user_name + ' | ' +
                            response.leave_type + ' | Period: ' + response.start_date +
                            ' - ' + response.end_date);
                    } else {
                        tbody.html(
                            '<tr><td colspan="9" class="text-center">No record found for this leave request.</td></tr>'
                        );
                    }
                },
                error: function(xhr, status, error) {
                    tbody.html(
                        '<tr><td colspan="9" class="text-center text-danger">Failed to load leave details: ' +
                        error + '</td></tr>');
                }
            });
        });
    });

    $(document).ready(function() {
        $('#userInfoApprovalDetails').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);

            $.ajax({
                url: '/hr/leave-management/user-details/' + leaveId,
                method: 'GET',
                success: function(response) {
                    var tbody = $('#leaveDetailsTableBodyShow');
                    tbody.empty(); // Clear existing rows

                    if (response.leaveDetails && response.leaveDetails.length > 0) {
                        response.leaveDetails.forEach(function(detail, index) {
                            var statusClass =
                                'greenBtn text-light text-center rounded w-75px h-15px pb-5';
                            var statusText = detail
                                .status; // Default to the status value

                            if (detail.status === 'Pending') {
                                statusClass =
                                    'editBtn text-center text-light rounded w-75px h-15px pb-5';
                            } else if (detail.status === 'review-required') {
                                statusClass =
                                    'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                                statusText =
                                    'Review Required'; // Show "Review Required" instead of "review-required"
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn deleteBtn text-center text-light rounded w-75px h-15px pb-5 fs-8';
                                statusText =
                                    'Declined'; // Show "Declined" instead of "Reject"
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-danger text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Cancelled'; // Show "Declined" instead of "Reject"
                            }

                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                // '<td>' + detail.role + '</td>' +
                                // Added role information
                                '<td>' + detail.pending_with + '</td>' +
                                '<td>' + (detail.station ? detail.station : '-') +
                                '</td>' +
                                '<td nowrap="nowrap">' + (detail.position ? detail
                                    .position : '-') + '</td>' +
                                '<td>' + (detail.message ? detail.message : '-') +
                                '</td>' +
                                '<td nowrap="nowrap">' + detail.leaveType +
                                '</td>' +
                                // '<td>' + detail.leaveType + '</td>' +
                                '<td nowrap="nowrap">' + detail.notes + '</td>' +
                                '<td nowrap="nowrap">' + detail.reviewed_at +
                                '</td>' +
                                '<td><div class="' + statusClass +
                                ' text-light rounded w-75px">' + statusText +
                                '</div></td>' +
                                '</tr>';
                            tbody.append(row);
                        });

                        modal.find('.modal-title').text(response.user_name + ' | ' +
                            response.leave_type + ' | Period: ' + response.start_date +
                            ' - ' + response.end_date);
                    } else {
                        // Show "No record found" if no approvals have been made
                        var row =
                            '<tr><td colspan="10" class="text-center">No record found for this leave request.</td></tr>';
                        tbody.append(row);
                        modal.find('.modal-title').text('No Record Found');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Failed to load leave details.');
                }
            });
        });
    });
</script>
