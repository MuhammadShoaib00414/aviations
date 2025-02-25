

<div class="tab-content tableStandard">
    <div class="tab-pane fade show active " id="all" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="add-button px-1 col-12 col-lg-12 text-center text-md-start desk">
            <form method="GET" action="{{ url('/hr/leave-management-request') }}">
                <div class="row ps-2 mt-3">
                    <div class="col-lg-2 col-sm-6 d-flex">
                        <div class="w-60px mt-2">From</div>
                        <div class="input-group mt-2">
                            <input required type="text" name="from_date" autocomplete="off"
                                   class="input rounded h-25px datepicker" value="{{ $from_date ?? '' }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6 d-flex">
                        <div class="w-60px mt-2">To</div>
                        <div class="input-group mt-2">
                            <input required type="text" name="to_date" autocomplete="off"
                                   class="input rounded h-25px datepicker" value="{{ $to_date ?? '' }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-sm-6">
                        <button type="submit" class="submitButton h-25px">Submit</button>
                    </div>
                </div>
            </form>

        </div>
        <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="active nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   role="tab" aria-selected="false" href="#pendingLeaves" data-bs-toggle="tab" tabindex="-1">
                    Pending
                    <span class="underline"></span>
                </a>
            </li>
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#OverrideLeaves" data-bs-toggle="tab" tabindex="-1" id="overrideLeavesTab">
                    Review Overriden
                    <span class="underline"></span>
                </a>
            </li>
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#In-LineLeaves" data-bs-toggle="tab" tabindex="-1" id="inlineLeavesTab">
                    In-Line
                    <span class="underline"></span>
                </a>
            </li>
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#ApprovedLeaves" data-bs-toggle="tab" tabindex="-1" id="approvedLeavesTab">
                    Approved
                    <span class="underline"></span>
                </a>
            </li>
            <li class="nav-item-inne ms-1r" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#DeclinedLeaves" data-bs-toggle="tab" tabindex="-1" id="declinedLeavesTab">
                    <span class="underline"></span>
                    Declined
                </a>
            </li>

            <li class="nav-item-inne ms-1r" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#VoidLeaves" data-bs-toggle="tab" tabindex="-1" id="voidLeavesTab">
                    <span class="underline"></span>
                    Void
                </a>
            </li>
            <li class="nav-item-inner ms-1" role="presentation">
                <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                   aria-selected="false" href="#AllLeaves" data-bs-toggle="tab" tabindex="-1" id="allLeavesTab">
                    All
                    <span class="underline"></span>
                </a>
            </li>
        </ul>

        {{-- Pending Leaves--}}
        <div class="tab-content">
            <div class="tab-pane fade show active " id="pendingLeaves" role="tabpanel"
                 aria-labelledby="flightsTab-tab">
                <div class="data-table table-responsive  mt-3">
                    <table class="table table-bordered border-dark mt-0 align-middle" id="pendingLeaveTable">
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
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    {{ Form::open(['url' => 'leave/changeaction', 'method' => 'post', 'id' => 'leave-action-form']) }}
                    <div class="modal-body p-0">
                        <div id="loading" style="display: none; text-align: center; padding: 10px;">
                                <span class="spinner-border spinner-border-sm" role="status"
                                      aria-hidden="true"></span>
                            <span>Processing...</span>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <table class="table modal-table tableStandard" id="leave-details">
                                    <tr role="row">
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Employee') }}</th>
                                        <td id="employee-name"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Leave Type ') }}</th>
                                        <td id="leave-type"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Applied On') }}</th>
                                        <td id="applied-on"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Start Date') }}</th>
                                        <td id="start-date"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('End Date') }}</th>
                                        <td id="end-date"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Leave Reason') }}</th>
                                        <td id="leave-reason"></td>
                                    </tr>
                                    <tr>
                                        <th class="px-4 text-nowrap" style="text-align: start !important">
                                            {{ __('Status') }}</th>
                                        <td id="leave-status"></td>
                                    </tr>
                                    <input type="hidden" id="leave-id" name="leave_id">
                                </table>
                                <div id="change-reason-container" style="display: none;">
                                    <label for="remark">{{ __('Remark') }}</label>
                                    <input type="hidden" name="changeStatus" id="changeStatus" value="changeStatus">
                                    <textarea id="remark" name="remark" class="form-control" rows="4"></textarea>
                                    <button type="button" class="submitButton submitButton-green h-25px" id="save-change-btn">Save</button>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-2">
                        <button type="button" class="submitButton submitButton-green"
                                id="approve-btn">Approve</button>
                        <button type="button" class="submitButton submitButton-red"
                                id="reject-btn">Reject</button>
                        <button type="button" class="submitButton" id="change-btn">Change</button>
                    </div>
                    {{ Form::close() }}
                </div>

            </div>
        </div>
    </div>


    <div class="modal fade" id="userApprovalDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white py-1 px-2">
                    <h5 class="modal-title fs-6 text-white" id="toddlersLabel"></h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="data-table table-responsive">
                        <table class="table table-bordered border-dark mt-0 align-middle">
                            <thead class="text-center">
                            <tr>
                                <th class="align-middle px-5">No</th>
                                <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                <th class="align-middle px-5">Station</th>
                                <th class="align-middle px-5">Position</th>
                                <th class="align-middle px-5">Reason</th>
                                <th class="align-middle px-5 text-nowrap">Leave Type</th>
                                {{-- <th class="align-middle px-5">Remark</th> --}}
                                <th class="align-middle px-5">Notes</th>
                                <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                <th class="align-middle px-5">Status</th>
                            </tr>
                            </thead>
                            <tbody id="leaveDetailsTableBodyShow">

                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- HTML code -->
    <div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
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
                <div class="modal-body">
                    <div class="data-table table-responsive">
                        <table class="table table-bordered border-dark mt-0 align-middle">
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
                            <tbody id="leaveDetailsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="OverrideLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive  mt-3" >
            <table class="table table-bordered border-dark mt-0 align-middle" id="overrideLeaveTable">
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
                    <th class="align-middle px-5" >Last Updated </th>
                    <th class="align-middle px-5">Actions</th>
                </tr>
                </thead>
                <tbody>

{{--                        @if(count($reviewOverridenLeaves) == 0)--}}
{{--                            <tr>--}}
{{--                                <td colspan="12" class="text-center"> No review overriden leave requests found.</td>--}}
{{--                            </tr>--}}
{{--                        @else--}}
{{--                            @php    $i = 1; @endphp--}}
{{--                            @foreach($reviewOverridenLeaves as $leaveApproval)--}}
{{--                                @php--}}
{{--                                    $leave = $leaveApproval->leave;--}}
{{--                                    $employee = $leave->employee;--}}
{{--                                    $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();--}}

{{--                                @endphp--}}
{{--                                <tr>--}}
{{--                                    <td>{{ $i++ }}</td>--}}
{{--                                    <td>--}}
{{--                                        <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"--}}
{{--                                             data-bs-toggle="modal" data-bs-target="#userApprovalDetails"--}}
{{--                                             data-leave-id="{{ $leave->id }}">--}}
{{--                                            See Approval--}}
{{--                                        </div>--}}
{{--                                    </td>--}}
{{--                                    <td>--}}
{{--                                        @if($leaveApproval->status == 'Approved')--}}
{{--                                            <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"--}}
{{--                                                 data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">--}}
{{--                                                {{ $leaveApproval->status }}--}}
{{--                                            </div>--}}
{{--                                        @elseif($leaveApproval->status == 'Declined')--}}
{{--                                            <div class="redBtn text-light text-center rounded w-75px" data-bs-toggle="modal"--}}
{{--                                                 data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">--}}
{{--                                                {{ $leaveApproval->status }}--}}
{{--                                            </div>--}}
{{--                                        @elseif($leaveApproval->status == 'review-required')--}}
{{--                                            <div class="bg-info text-center text-light px-2 rounded text-nowrap"--}}
{{--                                                 data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"--}}
{{--                                                 data-leave-id="{{ $leave->id }}">--}}
{{--                                                Review Required--}}
{{--                                            </div>--}}
{{--                                        @endif--}}

{{--                                    </td>--}}
{{--                                    <td>{{ $leave->leaveType?->title }}</td>--}}
{{--                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} ---}}
{{--                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>--}}
{{--                                    <td>{{ $leave->total_leave_days }}</td>--}}
{{--                                    <td>{{ $employee->name }}</td>--}}
{{--                                    <td>--}}
{{--                                        @php--}}
{{--                                            $airport_name = DB::table('airports')--}}
{{--                                                ->where('id', $leave->employees->user->airport_id)--}}
{{--                                                ->first();--}}

{{--                                            echo $airport_name ? $airport_name->iata_code : 'N/A';--}}
{{--                                        @endphp--}}
{{--                                    </td>--}}
{{--                                    <td>--}}
{{--                                        @if ($leave->leave_attachment)--}}
{{--                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"--}}
{{--                                               download="{{ $leave->leave_attachment }}">--}}
{{--                                                <i class="fa fa-download">--}}
{{--                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"--}}
{{--                                                         style="width:20%" alt="">--}}
{{--                                                </i>--}}
{{--                                            </a>--}}
{{--                                        @else--}}
{{--                                            <span>N/A</span>--}}
{{--                                        @endif--}}
{{--                                    </td>--}}
{{--                                    <td>{{ $leave->leave_reason }}</td>--}}

{{--                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>--}}
{{--                                    <td>--}}
{{--                                        @if($leave_override)--}}
{{--                                            <div class="btn-group btn-group-sx" role="group">--}}
{{--                                                <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"--}}
{{--                                                        data-bs-toggle="modal" data-bs-target="#manageaction"--}}
{{--                                                        data-id="{{ $leaveApproval->leave_id }}">Manage</button>--}}
{{--                                            </div>--}}
{{--                                        @endif--}}
{{--                                    </td>--}}

{{--                                </tr>--}}
{{--                            @endforeach--}}
{{--                        @endif--}}

                </tbody>
            </table>
        </div>

    </div>

    <div class="tab-pane fade " id="In-LineLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive  mt-3">
            <table class="table table-bordered border-dark mt-0 align-middle" id="inLineLeaveTable">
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

{{--                @if(count($inlineLeaves) == 0)--}}
{{--                    <tr>--}}
{{--                        <td colspan="12" class="text-center">No in-line leave requests found.</td>--}}
{{--                    </tr>--}}
{{--                @else--}}
{{--                    @php    $i = 1; @endphp--}}
{{--                    @foreach($inlineLeaves as $leaveApproval)--}}
{{--                        @php--}}
{{--                            $leave = $leaveApproval->leave;--}}
{{--                            $employee = $leave->employee;--}}
{{--                        @endphp--}}
{{--                        <tr>--}}
{{--                            <td>{{ $i++ }}</td>--}}
{{--                            <td>--}}
{{--                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8" data-bs-toggle="modal"--}}
{{--                                     data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">--}}
{{--                                    See Approval--}}
{{--                                </div>--}}
{{--                            </td>--}}
{{--                            <td>--}}
{{--                                <div class="label-warning-ActStaff text-light text-center rounded w-75px"--}}
{{--                                     data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"--}}
{{--                                     data-leave-id="{{ $leave->id }}">--}}
{{--                                    {{ $leaveApproval->status }}--}}
{{--                                </div>--}}
{{--                            </td>--}}
{{--                            <td>{{ $leave->leaveType?->title }}</td>--}}
{{--                            <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} ---}}
{{--                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>--}}
{{--                            <td>{{ $leave->total_leave_days }}</td>--}}
{{--                            <td>{{ $employee->name }}</td>--}}
{{--                            <td>--}}
{{--                                @php--}}
{{--                                    $airport_name = DB::table('airports')--}}
{{--                                        ->where('id', $leave->employees->user->airport_id)--}}
{{--                                        ->first();--}}

{{--                                    echo $airport_name ? $airport_name->iata_code : 'N/A';--}}
{{--                                @endphp--}}
{{--                            </td>--}}
{{--                            <td>--}}
{{--                                @if ($leave->leave_attachment)--}}
{{--                                    <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"--}}
{{--                                       download="{{ $leave->leave_attachment }}">--}}
{{--                                        <i class="fa fa-download">--}}
{{--                                            <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"--}}
{{--                                                 style="width:20%" alt="">--}}
{{--                                        </i>--}}
{{--                                    </a>--}}
{{--                                @else--}}
{{--                                    <span>N/A</span>--}}
{{--                                @endif--}}
{{--                            </td>--}}
{{--                            <td>{{ $leave->leave_reason }}</td>--}}
{{--                            <td>{{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>--}}

{{--                        </tr>--}}
{{--                    @endforeach--}}
{{--                @endif`--}}
                </tbody>
            </table>


        </div>
    </div>

    <div class="tab-pane fade " id="ApprovedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
        <div class="data-table table-responsive  mt-3">
            <table class="table table-bordered border-dark mt-0 align-middle" id="approvedLeaveTable">
                <thead class="text-center">
                <tr>
                    <th class="align-middle px-5">No</th>
                    <th class="align-middle px-5">Notes</th>
                    <th class="align-middle px-5" >Application Status</th>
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
            <table class="table table-bordered border-dark mt-0 align-middle" id="declinedLeaveTable">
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
            <table class="table table-bordered border-dark mt-0 align-middle" id="voidLeaveTable">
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
            <table class="table table-bordered border-dark mt-0 align-middle" id="allLeaveTable">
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



<script>

    $(document).ready(function () {
        $('.datepicker').datetimepicker({
            format: 'Y-m-d',
            timepicker: false
        });

        $(".datetimepicker").datetimepicker({
            format: 'Y-m-d H:i',
            step: 5,
        });


    });



    // InLine Leaves






</script>
