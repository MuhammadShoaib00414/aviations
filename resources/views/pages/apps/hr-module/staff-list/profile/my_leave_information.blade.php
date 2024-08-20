<div class="row px-4">
    <div class="col-lg-12 mt-4">
        <div class="table-responsive">
            <table class="table tableStandard" id="pc-dt-simple">
                <thead>
                    <tr>
                        @if (\Auth::user()->type != 'employee')
                            <th class="px-4 text-nowrap py-1">{{ __('Employee') }}</th>
                        @endif
                        <th class="px-4 py-1">{{ __('Notes') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Status') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Leave Type') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Total Days') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Applied On') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Start Date') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('End Date') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Document') }}</th>
                        <th class="px-4 py-1 text-nowrap">{{ __('Leave Reason') }}</th>
                        {{-- <th class="px-4 py-1 text-nowrap">{{ __('Notes') }}</th> --}}
                        {{-- <th class="px-4 py-1 text-nowrap">{{ __('Remarks') }}</th> --}}
                        <th class="px-4 py-1 text-nowrap">{{ __('Last Update') }}</th>
                        <th class="px-4 py-1 text-nowrap" width="200px">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($allLeave as $leave)
                        <tr>
                            @if (\Auth::user()->type != 'employee')
                                <td>{{ !empty($leave->employee_id) ? $leave->employees->name : '' }}
                                </td>
                            @endif
                            {{-- <td>

                                    </td> --}}

                            <td class="">
                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8" data-bs-toggle="modal"
                                    data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                    See Approval
                                </div>
                                {{-- @if ($leave->status == 'Pending')
                                                <div class="label-warning-ActStaff text-light rounded w-75px" data-bs-toggle="modal"
                                                    data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                                    {{ $leave->status }}
                                                </div>
                                            @elseif($leave->status == 'Approved')
                                                <div class="greenBtn text-light text-center rounded w-75px"  data-bs-toggle="modal"
                                                data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                                    {{ $leave->status }}
                                                </div>
                                            @elseif($leave->status == 'Cancelled')
                                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"  data-bs-toggle="modal"
                                                data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                                    cancel
                                                </div>
                                            @elseif($leave->status == 'Reject')
                                                <div class="action-btn bg-danger text-light rounded w-75px fs-8" data-bs-toggle="modal"
                                                data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                                    Declined
                                                </div>
                                            @elseif($leave->status == 'review-required')
                                                <!-- The "Review Required" link -->
                                                <a  data-bs-toggle="modal"
                                                    data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}"
                                                    class="bg-info text-light px-2 rounded text-nowrap"
                                                    style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                    Review Required
                                                </a>
                                            @endif --}}
                            </td>


                            <td class="d-flex justify-content-center">

                                @if ($leave->status == 'Pending')
                                    <div class="label-warning-ActStaff text-light rounded w-75px" data-bs-toggle="modal"
                                        data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                        {{ $leave->status }}
                                    </div>
                                @elseif($leave->status == 'Approved')
                                    <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                        data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                        {{ $leave->status }}
                                    </div>
                                @elseif($leave->status == 'Cancelled')
                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                        data-leave-id="{{ $leave->id }}">
                                        cancel
                                    </div>
                                @elseif($leave->status == 'Rejected')
                                    <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                        data-leave-id="{{ $leave->id }}">
                                        Declined
                                    </div>

                                @elseif($leave->status == 'review-required')
                                    <!-- The "Review Required" link -->
                                    <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                        data-leave-id="{{ $leave->id }}"
                                        class="bg-info text-light px-2 rounded text-nowrap"
                                        style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                        Review Required
                                    </a>
                                @endif

                            </td>

                            <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}
                            <td>{{ $leave->total_leave_days }}</td>
                            <td>{{ \Auth::user()->dateFormat($leave->applied_on) }}</td>
                            <td>{{ \Auth::user()->dateFormat($leave->start_date) }}</td>
                            <td>{{ \Auth::user()->dateFormat($leave->end_date) }}</td>
                            <td>
                                @if ($leave?->leave_attachment)
                                    <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                        download="{{ $leave->leave_attachment }}">
                                        <i class="fa fa-download">
                                            <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                alt="" style="width:20%">
                                        </i>
                                    </a>
                                @else
                                    <span>N/A</span>
                                @endif
                            </td>

                            <td class="text-nowrap">{{ $leave->leave_reason }}</td>

                            <td>{{ \Auth::user()->dateFormat($leave->updated_at) }}</td>

                            <td class="Action">
                                @php
                                // Fetch the review record based on leave ID
                                $review = App\Models\ReviewRequired::where('leave_id', $leave->id)->exists();
                            @endphp

                            @if (($review == 0 && $leave->status == 'Pending') || ($review  > 0  && $leave->status == 'review-required'))
                                <span class="d-flex px-4">
                                    @if ($leave->status != 'Approved')
                                        @can('Edit Leave')
                                            <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                <button type="button" class="editBtn rounded-start" data-bs-toggle="modal" data-bs-target="#editPositionModal" data-id="{{ $leave->id }}">Edit</button>
                                            </div>
                                        @endcan
                                    @endif

                                    @can('Delete Leave')
                                        @if ($leave->status != 'Approved')
                                            <button type="button" class="action-btn bg-danger align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-form-id="{{ $leave->id }}" data-bs-original-title="Delete" aria-label="Delete">Cancel</button>
                                        @endif
                                    @endcan
                                </span>
                            @endif


                            </td>

                        </tr>

                        <!-- Edit Position Modal -->
                        <div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-body">
                                    <div class="modal-content bg-light">
                                        <div class="modal-header darkbluebg text-white px-2 py-0">
                                            <h5 class="modal-title fs-6 text-white fw-light" id="editEmailGroupLabel">
                                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                                    height="35px">
                                                Apply for Leave
                                            </h5>
                                            <button type="button" class=" w-30px rounded-circle  mt-1"
                                                data-bs-dismiss="modal" aria-label="Close">
                                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                            </button>


                                        </div>
                                        <div class="modal-body py-2">
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-6">
                                                    <input type="hidden" name="employee_id" value="">
                                                    <div class="form-group">
                                                        {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                                                        <select name="leave_type_id" id="leave_type_id"
                                                            class="form-control select">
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
                                                        <input type="file" class="form-control" id="profile"
                                                            name="profile">
                                                    </div>

                                                </div>
                                                <div class="col-lg-1 pt-5">
                                                    <div id="attachment-section" class="form-group"></div>
                                                </div>
                                            </div>
                                            <div class="row" id="modal-body-1">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        {{ Form::label('start_date', __('Start Date'), ['class' => 'col-form-label']) }}
                                                        {{ Form::text('start_date', null, ['class' => 'form-control d_week datepicker current_date', 'autocomplete' => 'off', 'id' => 'start_date']) }}
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        {{ Form::label('end_date', __('End Date'), ['class' => 'col-form-label']) }}
                                                        {{ Form::text('end_date', null, ['class' => 'form-control d_week datepicker current_date', 'autocomplete' => 'off', 'id' => 'end_date']) }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" id="modal-body-2">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        {{ Form::label('total_days', __('Total Days'), ['class' => 'col-form-label']) }}
                                                        <input type="text" id="total_days" name="total_days"
                                                            class="form-control total_days" readonly>
                                                    </div>
                                                </div>


                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        {{ Form::label('leave_reason', __('Leave Reason'), ['class' => 'col-form-label']) }}
                                                        <textarea name="leave_reason" class="form-control" id="leave_reason" cols="30" rows="3"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="submitButton submitButton-red"
                                                data-bs-dismiss="modal">{{ __('Close') }}</button>
                                            <input type="submit" value="{{ __('Update') }}" class="submitButton"
                                                id="updateBtn">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!-- Delete Confirmation Modal -->
                    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog"
                        aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content bg-light">
                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                    <h5 class="modal-title fs-6 text-white fw-ligh" id="confirmDeleteModalLabel">
                                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                            height="35px"> Confirm Deletion
                                    </h5>
                                    <button type="button" class="w-30px rounded-circle  mt-1"
                                        data-bs-dismiss="modal" aria-label="Close">
                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    Are you sure you want to delete this leave request?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="submitButton submitButton-red"
                                        data-bs-dismiss="modal">cancel </button>
                                    <button type="button" class="submitButton submitButton-green"
                                        id="confirmDeleteBtn">confirm </button>
                                </div>
                            </div>
                        </div>
                    </div>


                </tbody>
            </table>
        </div>
    </div>

</div>

<div class="modal fade" id="userApprovalDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-1 px-2">
                <h5 class="modal-title fs-6 text-white" id="toddlersLabel"></h5>
                <button type="button" class="close w-30px rounded-circle " data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="data-table table-responsive">
                    <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Reason</th>
                                <th class="align-middle px-5">Leave Type</th>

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
<div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true" style="display: none">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-1 px-2">
                <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                    <!-- Modal title will be set dynamically -->
                </h5>
                <button type="button" class="w-30px rounded-circle " data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="data-table table-responsive">
                    <table class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                        <thead class="text-center">
                            <tr>
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Reason</th>
                                <th class="align-middle px-5">Leave Type</th>
                                {{-- <th class="align-middle px-5">Remark</th> --}}
                                <th class="align-middle px-5">Notes</th>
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
<div class="modal fade" id="LeavesStatusShow" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-1 px-2">
                <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                    Marvin Kliendiem | Annual Leave | Period: 27-Mar-24 - 30-Mar-2024
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">

                <div class="data-table table-responsive">
                    <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Message</th>
                                <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                <th class="align-middle px-5">Status</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>1</td>
                                <td>Dominica Doruch</td>
                                <td>HDQ</td>
                                <td nowrap="nowrap">Quality Compliance</td>
                                <td></td>
                                <td>06 Feb 24 07:32</td>
                                <td>
                                    <div class="label-warning-ActStaff text-light rounded w-75px">
                                        Pending</div>
                                </td>
                            </tr>
                            <tr>
                                <td>1</td>
                                <td>Aquil Saleh</td>
                                <td>HAM</td>
                                <td nowrap="nowrap">Station Manager</td>
                                <td></td>
                                <td>06 Feb 24 07:32</td>
                                <td>
                                    <div class="bg-info text-light rounded w-100px">Review Override
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Set the CSRF token in the AJAX request headers
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Edit button click event
        $('.editBtn').on('click', function() {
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
                        $('#attachment-section').html('');
                    }

                    $('#editPositionModal').modal('show');
                }
            });
        });


        var leaveIdToDelete;

        // Delete button click event
        $('.deleteBtn').on('click', function() {
            leaveIdToDelete = $(this).data('form-id');
            $('#confirmDeleteModal').modal('show');
        });

        // Confirm delete button click event
        $('#confirmDeleteBtn').on('click', function() {
            $.ajax({
                url: '/hr/leave-management/destroy/' + leaveIdToDelete,
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#confirmDeleteModal').modal('hide');
                    if (response.success) {
                        alert(response.success);
                        location.reload();
                    } else if (response.error) {
                        alert(response.error);
                    }
                },
                error: function(xhr, status, error) {
                    $('#confirmDeleteModal').modal('hide');
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        alert(xhr.responseJSON.error);
                    } else {
                        alert('Failed to delete leave request');
                    }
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

                    location.reload();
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
    // $(document).ready(function() {
    //     function calculateTotalDays() {
    //         var startDate = $('#start_date').val();
    //         var endDate = $('#end_date').val();

    //         if (startDate && endDate) {
    //             var start = new Date(startDate);
    //             var end = new Date(endDate);
    //             if (startDate > endDate) {
    //                 alert(
    //                     "The start date cannot be later than the end date. Please choose a valid date range."
    //                 );
    //                 $('.total_days').val('');
    //                 return; // Exit the function if the date range is invalid
    //             }

    //             if (!isNaN(start) && !isNaN(end)) {
    //                 var timeDiff = end - start;
    //                 var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
    //                     1; // Add 1 to include the end date in the count
    //                 $('.total_days').val(daysDiff);
    //             } else {
    //                 $('.total_days').val('');
    //             }
    //         } else {
    //             $('.total_days').val('');
    //         }
    //     }

    //     $('#start_date, #end_date').on('change', function() {
    //         calculateTotalDays();
    //     });
    // });
    $(document).ready(function() {
        $('#pendingLeavesDetails').on('show.bs.modal', function(event) {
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
                                'greenBtn text-light text-center rounded w-75px';
                            if (detail.status === 'Pending') {
                                statusClass =
                                    'label-warning-ActStaff text-light rounded w-75px';
                            } else if (detail.status === 'Review Required') {
                                statusClass =
                                    'action-btn bg-danger text-light rounded w-75px fs-8';
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn bg-danger text-light rounded w-75px fs-8';
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-dark bg-opacity-50 text-light rounded w-75px fs-8';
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
                                '<td>' + detail.notes + '</td>' +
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
        $('#userApprovalDetails').on('show.bs.modal', function(event) {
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
                                'greenBtn text-light text-center rounded w-75px';
                            var statusText = detail
                            .status; // Default to the status value

                            if (detail.status === 'Pending') {
                                statusClass =
                                    'label-warning-ActStaff text-light rounded w-75px';
                            } else if (detail.status === 'review-required') {
                                statusClass =
                                    'bg-info text-light px-2 rounded text-nowrap';
                                statusText =
                                'Review Required'; // Show "Review Required" instead of "review-required"
                            } else if (detail.status === 'Rejected') {
                                statusClass =
                                    'action-btn bg-danger text-light rounded w-75px fs-8';
                                statusText =
                                'Declined'; // Show "Declined" instead of "Reject"
                            }
                            else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-dark bg-opacity-50 text-light rounded w-75px fs-8';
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
                                '<td>' + detail.leaveType + '</td>' +
                                // '<td>' + detail.leaveType + '</td>' +
                                '<td>' + detail.notes + '</td>' +
                                '<td>' + detail.reviewed_at + '</td>' +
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
