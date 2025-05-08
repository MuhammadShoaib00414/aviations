<div class="card-body pt-2">
    <div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
        <form method="GET" action="{{ url('/hr/leave-management-request') }}">
            <div class="row ps-7 mt-3">
                <div class="col-lg-2 col-sm-6 d-flex">
                    <div class="w-60px mt-2">From</div>
                    <div class="input-group mt-2">
                        <input required type="text" name="from_date" autocomplete="off"
                            class="input rounded h-25px datetimepicker-input" value="{{ $from_date ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6 d-flex">
                    <div class="w-60px mt-2">To</div>
                    <div class="input-group mt-2">
                        <input required type="text" name="to_date" autocomplete="off"
                            class="input rounded h-25px datetimepicker-input" value="{{ $to_date ?? '' }}">
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <button type="submit" class="submitButton h-25px">Submit</button>
                </div>
            </div>
        </form>

    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2 ps-8 border-bottom-0" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a class="active nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0"
                role="tab" aria-selected="false" href="#pendingLeaves" data-bs-toggle="tab" tabindex="-1">
                Pending
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#OverrideLeaves" data-bs-toggle="tab" tabindex="-1" id="overrideLeavesTab">
                Review Overriden
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#In-LineLeaves" data-bs-toggle="tab" tabindex="-1" id="inlineLeavesTab">
                In-Line
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#ApprovedLeaves" data-bs-toggle="tab" tabindex="-1" id="approvedLeavesTab">
                Approved
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#DeclinedLeaves" data-bs-toggle="tab" tabindex="-1" id="declinedLeavesTab">
                Declined
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#VoidLeaves" data-bs-toggle="tab" tabindex="-1" id="voidLeavesTab">
                Cancelled
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-3 text-dark rounded border-0" role="tab"
                aria-selected="false" href="#AllLeaves" data-bs-toggle="tab" tabindex="-1" id="allLeavesTab">
                All
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="pendingLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="pendingLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            {{-- <th class="align-middle px-5" nowrap="nowrap">Status Notes</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>


                    <tbody>


                    </tbody>


                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="OverrideLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="overrideLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="overrideLeavesDetails" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-1 px-2">
                            <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                            </h5>
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="data-table table-responsive">
                                <table class="table tableStandard mt-0 align-middle">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="align-middle px-5">No</th>
                                            <th class="align-middle px-5" nowrap="nowrap">Pending With
                                            </th>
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
                                                <div class="bg-info text-light rounded w-100px">Review
                                                    Override</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade " id="In-LineLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="inLineLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>


            </div>
        </div>
        <div class="tab-pane fade " id="ApprovedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="approvedLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            {{-- <th class="align-middle px-5" nowrap="nowrap">Status Notes</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="DeclinedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="declinedLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated</th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>

            </div>

        </div>
        <div class="tab-pane fade " id="VoidLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="voidLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            {{-- <th class="align-middle px-5" nowrap="nowrap">Status Notes</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>

                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="tab-pane fade " id="AllLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table tableStandard mt-0 align-middle" id="allLeaveTable">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            <th class="align-middle px-5">Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            {{-- <th class="align-middle px-5" nowrap="nowrap">Status Notes</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Edit Position Modal -->

    <div class="modal fade" id="manageaction" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-light">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Leave Action
                    </h5>
                    <span id="modal-employee-name" class="fw-bold text-white me-3"></span>
                    <span id="modal-employee-station" class="text-white-50"></span>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    {{ Form::open(['url' => 'leave/changeaction', 'method' => 'post', 'id' => 'leave-action-form']) }}
                    <div class="modal-body p-0">
                        <div id="loading" style="display: none; text-align: center; padding: 10px;">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <span>Processing...</span>
                        </div>
                        <div class="row">
                            <div class="col-12 modal-table" id="leave-details">
                                <div class="d-flex flex-column gap-2 ">
                                    <!-- Info Row -->
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Employee</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="employee-name"></span>
                                    </div>
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Department</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="employee-department"></span>
                                    </div>
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Position</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="employee-position"></span>
                                    </div>
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Station</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="employee-station"></span>
                                    </div>
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Leave Type</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="leave-type"></span>
                                    </div>
                                    <div class="d-flex border-bottom pb-2">
                                        <p class="fw-semibold w-125px my-2">Date Applied</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-325px" id="applied-on"></span>
                                    </div>
                                    <div class="d-flex">
                                        <div class="d-flex border-bottom pb-2">
                                            <p class="fw-semibold w-125px my-2">Start Date</p>
                                            <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-115px" id="start-date"></span>
                                        </div>
                                        <div class="d-flex border-bottom pb-2">
                                            <p class="fw-semibold w-95px my-2 ps-6">End Date</p>
                                            <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-115px" id="end-date"></span>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="d-flex border-bottom pb-2">
                                            <p class="fw-semibold w-125px my-2">No of Days</p>
                                            <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-115px" id="total-days"></span>
                                        </div>
                                        <div class="d-flex border-bottom pb-2">
                                            <p class="fw-semibold w-95px my-2 ps-6">Status</p>
                                            <span class="rounded border border-dark my-1 border-opacity-25 ps-2 h-25px lh-lg w-115px" id="leave-status"></span>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <p class="fw-semibold w-125px my-2">Leave Reason</p>
                                        <span class="rounded border border-dark my-1 border-opacity-25 ps-2 min-h-25px lh-lg w-325px" class="fw-semibold text-end" id="leave-reason"></span>
                                    </div>
                                    <input type="hidden" id="leave-id" name="leave_id">
                                </div>
                            </div>
                        </div>
                        <div id="change-reason-container" style="display: none;">
                            <label for="remark">{{ __('Remark') }}</label>
                            <input type="hidden" name="changeStatus" id="changeStatus" value="changeStatus">
                            <textarea id="remark" name="remark" rows="4" class="input rounded"></textarea>
                            <button type="button" class="submitButton h-25px submitButton-green d-flex justify-content-between align-items-center"
                                id="save-change-btn">Save <i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                    <div class="modal-footer p-4">
                        <button type="button" class="submitButton submitButton-green"
                            id="approve-btn">Approve</button>
                        <button type="button" class="submitButton submitButton-red" id="reject-btn">Reject</button>
                        <button type="button" class="submitButton" id="change-btn">Change</button>
                    </div>
                    {{ Form::close() }}
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="userApprovalDetails" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-1 px-2">
                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel"></h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <div class="data-table table-responsive">
                        <table class="table tableStandard mt-0 align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th class="align-middle px-5">No</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                    <th class="align-middle px-5">Station</th>
                                    <th class="align-middle px-5">Position</th>
                                    <th class="align-middle px-5">Reason</th>
                                    <th class="align-middle px-5 text-nowrap">Leave Type</th>
                                    <th class="align-middle px-5">Notes</th>
                                    <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                    <th class="align-middle px-5">Status</th>
                                </tr>
                            </thead>
                            <tbody id="empleaveDetailTableBodyShow">

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HTML code -->
    <div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog"
        aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-1 px-2">
                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                        <!-- Modal title will be set dynamically -->
                    </h5>
                    <button type="button" class="w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body p-3">
                    <div class="data-table table-responsive">
                        <table class="table tableStandard mt-0 align-middle">
                            <thead class="text-center">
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
                            </thead>
                            <tbody id="empleaveDetailsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="rejectLeaveModal" tabindex="-1" role="dialog" aria-labelledby="rejectLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">

            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-light" id="rejectLeaveModalLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px"> Confirm Rejection
                </h5>
                <button type="button" class="w-30px rounded-circle mt-1 deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <div class="modal-body">
                <p>Are you sure you want to reject this leave request?</p>
                <div class="form-group">
                    <label for="rejectRemark">Enter Remark</label>
                    <textarea class="input rounded" id="rejectRemark" name="remark" placeholder="Enter a reason for rejection"></textarea>
                </div>
                <div id="rejectRemarkError" class="text-danger" style="display: none; margin-top: 10px;"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="submitButton submitButton-red" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="submitButton submitButton-green" id="confirmRejectBtn">Confirm</button>
            </div>

        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        const loading = $('#loading');
        const approveBtn = $('#approve-btn');
        const rejectBtn = $('#reject-btn');
        const changeBtn = $('#change-btn');
        const saveChangeBtn = $('#save-change-btn');

        function showLoading() {
            loading.show(); // Show loading indicator
            approveBtn.prop('disabled', true); // Disable buttons
            rejectBtn.prop('disabled', true);
            changeBtn.prop('disabled', true);
            saveChangeBtn.prop('disabled', true);
        }

        function hideLoading() {
            loading.hide(); // Hide loading indicator
            approveBtn.prop('disabled', false); // Enable buttons
            rejectBtn.prop('disabled', false);
            changeBtn.prop('disabled', false);
            saveChangeBtn.prop('disabled', false);
        }

        function submitForm(status, remark) {
            showLoading(); // Show loading indicator and disable buttons

            $.ajax({
                url: '/leave/changeaction',
                method: 'POST',
                data: {
                    staff_id: "{{ $edit_user_id }}",
                    leave_id: $('#leave-id').val(),
                    status: status,
                    remark: remark, // Include the remark in the AJAX request
                    _token: $('input[name="_token"]').val() // Include CSRF token
                },
                success: function(response) {
                    if (response.success) {
                        $('#manageaction').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                        location.reload();
                    } else {
                        $('#manageaction').modal('hide');
                        $('#flash-message-container').html(response.flasher);
                    }
                    // $('#manageaction').modal('hide'); // Hide the modal on success
                    // setTimeout(function () {
                    //     window.location.reload(); // Refresh the page after a delay
                    // }, 2000);
                },
                error: function(error) {
                    alert('An error occurred. Please try again.'); // Show error message
                    hideLoading(); // Hide loading indicator and enable buttons
                }
            });
        }

        $('#approve-btn').on('click', function() {
            submitForm('Approved');
        });

        $('#reject-btn').on('click', function() {
            $('#rejectLeaveModal').modal('show');
            // submitForm('Declined');
        });

        $('#rejectLeaveModal').on('show.bs.modal', function () {
            $('#rejectRemark').val('');
            $('#rejectRemarkError').hide();
        });

        $('#change-btn').on('click', function() {
            $('#leave-details').toggle();
            $('#change-reason-container').toggle();
        });

        $('#save-change-btn').on('click', function() {
            var newLeaveReason = $('#remark').val(); // Get the new leave reason

            $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
            $('#changeStatus').val('changeStatus'); // Set the status in the hidden input
            submitForm('review-required',
                newLeaveReason); // Submit form with "review-required" status and the new remark
        });


        $('#confirmRejectBtn').on('click', function() {
            const remark = $('#rejectRemark').val().trim();

            // if (remark === '') {
            //     $('#rejectRemarkError').text('Please enter a remark.').show();
            //     return;
            // } else {
            //     $('#rejectRemarkError').hide();
            // }

            submitForm('Declined', remark);
            $('#rejectLeaveModal').modal('hide');
        });
    });

    $(document).ready(function() {
        // Click on Employee Request Tab
        var pendingLeaveTable;
        $(document).on('click', '#employeeLeaveRequestTab', function() {
            initializePendingLeavesDataTable();
        });

        function initializePendingLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#pendingLeaveTable')) {
                $('#pendingLeaveTable').DataTable().destroy();
            }
            pendingLeaveTable = $('#pendingLeaveTable').DataTable({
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
                    const $tableWrapper = $('#pendingLeaveTable').closest(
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
                    url: "{{ url('pending-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";

                    }

                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }


        // Click on Override Leave Tab
        var overrideLeaveTable;
        $(document).on('click', '#overrideLeavesTab', function() {
            initializeOverrideLeavesDataTable();
        });

        function initializeOverrideLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#overrideLeaveTable')) {
                $('#overrideLeaveTable').DataTable().destroy();
            }
            overrideLeaveTable = $('#overrideLeaveTable').DataTable({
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
                    const $tableWrapper = $('#overrideLeaveTable').closest(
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
                    url: "{{ url('override-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }

        // Click on InLine Leave Tab
        var inLineLeaveTable;
        $(document).on('click', '#inlineLeavesTab', function() {
            initializeInLineLeavesDataTable();
        });

        function initializeInLineLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#inLineLeaveTable')) {
                $('#inLineLeaveTable').DataTable().destroy();
            }
            inLineLeaveTable = $('#inLineLeaveTable').DataTable({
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
                    const $tableWrapper = $('#inLineLeaveTable').closest(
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
                    url: "{{ url('inline-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }

        // Approved Leave Table
        var approvedLeaveTable;
        $(document).on('click', '#approvedLeavesTab', function() {
            initializeApprovedLeavesDataTable();
        });

        function initializeApprovedLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#approvedLeaveTable')) {
                $('#approvedLeaveTable').DataTable().destroy();
            }
            approvedLeaveTable = $('#approvedLeaveTable').DataTable({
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
                    const $tableWrapper = $('#approvedLeaveTable').closest(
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
                    url: "{{ url('approved-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }


        // Declined Leave Table
        var declinedLeaveTable;
        $(document).on('click', '#declinedLeavesTab', function() {
            initializeDeclinedLeavesDataTable();
        });

        function initializeDeclinedLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#declinedLeaveTable')) {
                $('#declinedLeaveTable').DataTable().destroy();
            }
            declinedLeaveTable = $('#declinedLeaveTable').DataTable({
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
                    const $tableWrapper = $('#declinedLeaveTable').closest(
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
                    url: "{{ url('declined-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }

        // Void Leave Table
        var voidLeaveTable;
        $(document).on('click', '#voidLeavesTab', function() {
            initializeVoidLeavesDataTable();
        });

        function initializeVoidLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#voidLeaveTable')) {
                $('#voidLeaveTable').DataTable().destroy();
            }
            voidLeaveTable = $('#voidLeaveTable').DataTable({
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
                    const $tableWrapper = $('#voidLeaveTable').closest(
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
                    url: "{{ url('void-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                ],

            });
        }

        // All Leave Table
        var allLeaveTable;
        $(document).on('click', '#allLeavesTab', function() {
            initializeAllLeavesDataTable();
        });

        function initializeAllLeavesDataTable() {
            if ($.fn.DataTable.isDataTable('#allLeaveTable')) {
                $('#allLeaveTable').DataTable().destroy();
            }
            allLeaveTable = $('#allLeaveTable').DataTable({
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
                    const $tableWrapper = $('#allLeaveTable').closest(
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
                    url: "{{ url('all-leaves') }}",
                    type: "GET",
                    data: function(d) {
                        d.from_date = $('input[name="from_date"]').val();
                        d.to_date = $('input[name="to_date"]').val();
                        d.staff_id = "{{ $edit_user_id }}";
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'approval',
                        name: 'approval',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'leave_type',
                        name: 'leave_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'total_days',
                        name: 'total_days'
                    },
                    {
                        data: 'employee',
                        name: 'employee'
                    },
                    {
                        data: 'station',
                        name: 'station'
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
                    }
                ],

            });
        }



        $('#userApprovalDetails').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);

            $.ajax({
                url: '/hr/leave-management/user-details/' + leaveId,
                method: 'GET',
                success: function(response) {
                    var tbody = $('#empleaveDetailTableBodyShow');
                    tbody.empty(); // Clear existing rows

                    if (response.leaveDetails && response.leaveDetails.length > 0) {
                        response.leaveDetails.forEach(function(detail, index) {
                            var statusClass =
                                'greenBtn text-light text-center rounded w-75px';
                            var statusText = detail
                                .status; // Default to the status value

                            if (detail.status === 'Pending') {
                                statusClass =
                                    'editBtn text-center text-light rounded w-75px';
                            } else if (detail.status === 'review-required') {
                                statusClass =
                                    'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                                statusText =
                                    'Review Required'; // Show "Review Required" instead of "review-required"
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn deleteBtn text-center text-light rounded w-75px fs-8';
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

        // Pending Leave Details
        $('#pendingLeavesDetails').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);
            var tbody = $('#empleaveDetailsTableBody');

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
                                    'editBtn text-center text-light rounded w-75px';
                            } else if (detail.status === 'Review Required') {
                                statusClass =
                                    'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn deleteBtn text-center text-light rounded w-75px fs-8';
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-danger text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Cancelled'; // Show "Declined" instead of "Reject"
                            } else if (detail.status === 'Rejected') {
                                statusClass =
                                    'action-btn deleteBtn text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Declined'; // Show "Declined" instead of "Reject"
                            }

                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                '<td>' + detail.pending_with + '</td>' +
                                '<td>' + detail.station + '</td>' +
                                '<td>' + detail.position + '</td>' +
                                '<td>' + detail.message + '</td>' +
                                '<td>' + detail.leaveType + '</td>' +
                                '<td>' + detail.notes + '</td>' +
                                '<td>' + detail.remark + '</td>' +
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

        // Manage Action Modal
        $('#manageaction').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var leaveId = button.data('id');


            $.ajax({
                url: '/leave/' + leaveId + '/get-action-data',
                method: 'GET',

                success: function(data) {
                    $('#employee-name').text(data.employee.name || '');
                            $('#employee-department').text(data.employee.department?.name || '');
                            $('#employee-position').text(data.employee.devicedesignation?.name || '');
                            $('#leave-type').text(data.leavetype.title || '');
                            $('#applied-on').text(formatDate(data.leave.applied_on));
                            $('#start-date').text(formatDate(data.leave.start_date));
                            $('#end-date').text(formatDate(data.leave.end_date));
                            $('#leave-reason').text(data.leave.leave_reason || '');
                            $('#leave-status').text(data.leave.status || '');
                            $('#leave-id').val(data.leave.id);
                            $('#total-days').text(data.total_days);
                            $('#employee-station').text(data.employee_station || '');

                            $('#modal-employee-name').text(data.employee.name || '');
                            $('#modal-employee-station').text(data.employee_station || '');
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        $(document).on('click', '.approveSave-btn', function () {
            const leaveId = $(this).data('id');

            if (!confirm('Are you sure you want to approve this leave?')) return;

            $.ajax({
                url: '/leave/changeaction',
                method: 'POST',
                data: {
                    staff_id: "{{ $edit_user_id }}",
                    leave_id: leaveId,
                    status: 'Approved',

                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    alert(response.message || 'Leave approved successfully.');
                    $('#your-datatable-id').DataTable().ajax.reload(); // Reload your table if needed
                },
                error: function (xhr) {
                    alert('Something went wrong. Please try again.');
                }
            });
        });


        function formatDate(dateString) {
            var options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }


    });
</script>
