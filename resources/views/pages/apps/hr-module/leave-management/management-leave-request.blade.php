<x-default-layout>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
    Leave Management
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-225px secondStep">Leave Management</a></li>
            </ul>
        </div>
    </div>

    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        @can('Entitlements View')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 {{ request()->is('hr/leave-management') ? 'active' : '' }}"
                    role="tab" aria-selected="true" href="javascript:void(0);"
                    onclick="window.location.href='{{ url('/hr/leave-management') }}'" data-bs-toggle="tab" tabindex="-1"
                    data-bs-toggle="tab">
                    Entitlements
                </a>
            </li>
        @endcan
        @can('Leave Requests View')
            <li class="nav-item-inner" role="presentation">
                <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 lightwatchTab ms-2 text-dark rounded border-0 {{ request()->is('hr/leave-management-request') ? 'active' : '' }}"
                    role="tab" aria-selected="true" href="javascript:void(0);"
                    onclick="window.location.href='{{ url('/hr/leave-management-request') }}'" data-bs-toggle="tab"
                    tabindex="-1">
                    Leave Requests
                </a>
            </li>
        @endcan
    </ul>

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
                        aria-selected="false" href="#OverrideLeaves" data-bs-toggle="tab" tabindex="-1">
                        Review Overriden
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-1" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#In-LineLeaves" data-bs-toggle="tab" tabindex="-1">
                        In-Line
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-1" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#ApprovedLeaves" data-bs-toggle="tab" tabindex="-1">
                        Approved
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inne ms-1r" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#DeclinedLeaves" data-bs-toggle="tab" tabindex="-1">
                        <span class="underline"></span>
                        Declined
                    </a>
                </li>
                {{-- <li class="nav-item- ms-1inner" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#CancelledLeaves" data-bs-toggle="tab" tabindex="-1">
                        <span class="underline"></span>
                        Cancelled
                    </a>
                </li> --}}
                <li class="nav-item-inne ms-1r" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#VoidLeaves" data-bs-toggle="tab" tabindex="-1">
                        <span class="underline"></span>
                        Void
                    </a>
                </li>
                <li class="nav-item-inner ms-1" role="presentation">
                    <a class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative" role="tab"
                        aria-selected="false" href="#AllLeaves" data-bs-toggle="tab" tabindex="-1">
                        All
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active " id="pendingLeaves" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered border-dark mt-0 align-middle">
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
                                @php
                                    $userId = \Auth::user()->id;
                                    $isFirstApprover = App\Models\LeaveApproval::where(
                                        'leave_approved_by',
                                        $userId,
                                    )->exists();

                                    $isFinalApprover = App\Models\LeaveApproval::where(
                                        'final_approver',
                                        $userId,
                                    )->exists();

                                    $isOverrideApprover = App\Models\LeaveApproval::where(
                                        'leave_override',
                                        $userId,
                                    )->exists();
                                @endphp

                                @if($isFirstApprover || $isOverrideApprover)

                                                        @if(count($pendingLeaves) == 0)
                                                            <tr>
                                                                <td colspan="12" class="text-center">No pending leave requests found.</td>
                                                            </tr>
                                                        @else
                                                                                @php        $i = 1;@endphp
                                                                                @foreach($pendingLeaves as $leaveApproval)
                                                                                                        @php
                                                                                                            $leave = $leaveApproval->leave;
                                                                                                            $employee = $leave->employee;
                                                                                                        @endphp
                                                                                                        <tr>
                                                                                                            <td>{{ $i++ }}</td>
                                                                                                            <td>
                                                                                                                <div class="bg-dark bg-opacity-50 text-light text-center rounded w-75px fs-8"
                                                                                                                    data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                                                    See Approval
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                                                    {{ $leaveApproval->status }}
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td>{{ $leave->leaveType?->title }}</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                                            <td>{{ $leave->total_leave_days }}</td>
                                                                                                            <td>{{ $employee->name }}</td>
                                                                                                            <td>
                                                                                                                @php
                                                                                                                    $airport_name = DB::table('airports')
                                                                                                                        ->where('id', $leave->employees->user->airport_id)
                                                                                                                        ->first();

                                                                                                                    echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                                                                @endphp
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                @if ($leave->leave_attachment)
                                                                                                                    <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                                        download="{{ $leave->leave_attachment }}">
                                                                                                                        <i class="fa fa-download">
                                                                                                                            <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                                                style="width:20%" alt="">
                                                                                                                        </i>
                                                                                                                    </a>
                                                                                                                @else
                                                                                                                    <span>N/A</span>
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td>{{ $leave->leave_reason }}</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>
                                                                                                            <td class="Action">

                                                                                                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                                                                                    <button type="button"
                                                                                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                                        data-id="{{ $leave->id }}">Manage</button>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                @endforeach
                                                        @endif
                                @else
                                                        @if(count($pendingApprovalDeclineLeaves) == 0)
                                                            <tr>
                                                                <td colspan="12" class="text-center">No pending leave requests found.</td>
                                                            </tr>
                                                        @else
                                                                                @php        $i = 1;@endphp
                                                                                @foreach($pendingApprovalDeclineLeaves as $leaveApproval)
                                                                                                        @php
                                                                                                            $leave = $leaveApproval->leave;
                                                                                                            $employee = $leave->employee;
                                                                                                        @endphp
                                                                                                        <tr>
                                                                                                            <td>{{ $i++ }}</td>
                                                                                                            <td>
                                                                                                                <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                                                                    data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                                                    See Approval
                                                                                                                </div>
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                @if($leaveApproval->status == 'Approved' || $leaveApproval->status == 'Declined')
                                                                                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                                                        data-leave-id="{{ $leave->id }}">
                                                                                                                        Pending
                                                                                                                    </div>
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td>{{ $leave->leaveType?->title }}</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                                            <td>{{ $leave->total_leave_days }}</td>
                                                                                                            <td>{{ $employee->name }}</td>
                                                                                                            <td>
                                                                                                                @php
                                                                                                                    $airport_name = DB::table('airports')
                                                                                                                        ->where('id', $leave->employees->user->airport_id)
                                                                                                                        ->first();

                                                                                                                    echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                                                                @endphp
                                                                                                            </td>
                                                                                                            <td>
                                                                                                                @if ($leave->leave_attachment)
                                                                                                                    <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                                        download="{{ $leave->leave_attachment }}">
                                                                                                                        <i class="fa fa-download">
                                                                                                                            <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                                                style="width:20%" alt="">
                                                                                                                        </i>
                                                                                                                    </a>
                                                                                                                @else
                                                                                                                    <span>N/A</span>
                                                                                                                @endif
                                                                                                            </td>
                                                                                                            <td>{{ $leave->leave_reason }}</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>
                                                                                                            <td class="Action">

                                                                                                                <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                                                                                                    <button type="button"
                                                                                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                                        data-id="{{ $leave->id }}">Manage</button>
                                                                                                                </div>
                                                                                                            </td>
                                                                                                        </tr>
                                                                                @endforeach
                                                        @endif
                                @endif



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
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span>Processing...</span>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <table class="table modal-table tableStandard" id="leave-details">
                                        <tr role="row">
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Employee') }}
                                            </th>
                                            <td id="employee-name"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Leave Type ') }}
                                            </th>
                                            <td id="leave-type"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Applied On') }}
                                            </th>
                                            <td id="applied-on"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Start Date') }}
                                            </th>
                                            <td id="start-date"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('End Date') }}
                                            </th>
                                            <td id="end-date"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Leave Reason') }}
                                            </th>
                                            <td id="leave-reason"></td>
                                        </tr>
                                        <tr>
                                            <th class="px-4 text-nowrap" style="text-align: start !important">
                                                {{ __('Status') }}
                                            </th>
                                            <td id="leave-status"></td>
                                        </tr>
                                        <input type="hidden" id="leave-id" name="leave_id">
                                    </table>
                                    <div id="change-reason-container" style="display: none;">
                                        <label for="remark">{{ __('Remark') }}</label>
                                        <input type="hidden" name="changeStatus" id="changeStatus" value="changeStatus">
                                        <textarea id="remark" name="remark" class="form-control" rows="4"></textarea>
                                        <button type="button" class="submitButton submitButton-green h-25px"
                                            id="save-change-btn">Save</button>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="modal-footer pt-2">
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


        <div class="modal fade" id="userApprovalDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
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
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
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
                        @if(count($reviewOverridenLeaves) == 0)
                            <tr>
                                <td colspan="12" class="text-center"> No review overriden leave requests found.</td>
                            </tr>
                        @else
                                            @php    $i = 1; @endphp
                                            @foreach($reviewOverridenLeaves as $leaveApproval)
                                                                @php
                                                                    $leave = $leaveApproval->leave;
                                                                    $employee = $leave->employee;
                                                                    $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();

                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>
                                                                        <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                            data-leave-id="{{ $leave->id }}">
                                                                            See Approval
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if($leaveApproval->status == 'Approved')
                                                                            <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                {{ $leaveApproval->status }}
                                                                            </div>
                                                                        @elseif($leaveApproval->status == 'Declined')
                                                                            <div class="redBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                {{ $leaveApproval->status }}
                                                                            </div>
                                                                        @elseif($leaveApproval->status == 'review-required')
                                                                            <div class="bg-info text-center text-light px-2 rounded text-nowrap"
                                                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                data-leave-id="{{ $leave->id }}">
                                                                                Review Required
                                                                            </div>
                                                                        @endif

                                                                    </td>
                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                    <td>{{ $employee->name }}</td>
                                                                    <td>
                                                                        @php
                                                                            $airport_name = DB::table('airports')
                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                ->first();

                                                                            echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                        @endphp
                                                                    </td>
                                                                    <td>
                                                                        @if ($leave->leave_attachment)
                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                download="{{ $leave->leave_attachment }}">
                                                                                <i class="fa fa-download">
                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                        style="width:20%" alt="">
                                                                                </i>
                                                                            </a>
                                                                        @else
                                                                            <span>N/A</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $leave->leave_reason }}</td>

                                                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>
                                                                    <td>
                                                                        @if($leave_override)
                                                                            <div class="btn-group btn-group-sx" role="group">
                                                                                <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                    data-id="{{ $leaveApproval->leave_id }}">Manage</button>
                                                                            </div>
                                                                        @endif
                                                                    </td>

                                                                </tr>
                                            @endforeach
                        @endif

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
                <table class="table table-bordered border-dark mt-0 align-middle">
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

                        @if(count($inlineLeaves) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No in-line leave requests found.</td>
                            </tr>
                        @else
                                            @php    $i = 1; @endphp
                                            @foreach($inlineLeaves as $leaveApproval)
                                                                @php
                                                                    $leave = $leaveApproval->leave;
                                                                    $employee = $leave->employee;
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>
                                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8" data-bs-toggle="modal"
                                                                            data-bs-target="#userApprovalDetails" data-leave-id="{{ $leave->id }}">
                                                                            See Approval
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                            data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                            data-leave-id="{{ $leave->id }}">
                                                                            {{ $leaveApproval->status }}
                                                                        </div>
                                                                    </td>
                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                    <td>{{ $employee->name }}</td>
                                                                    <td>
                                                                        @php
                                                                            $airport_name = DB::table('airports')
                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                ->first();

                                                                            echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                        @endphp
                                                                    </td>
                                                                    <td>
                                                                        @if ($leave->leave_attachment)
                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                download="{{ $leave->leave_attachment }}">
                                                                                <i class="fa fa-download">
                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                        style="width:20%" alt="">
                                                                                </i>
                                                                            </a>
                                                                        @else
                                                                            <span>N/A</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $leave->leave_reason }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>

                                                                </tr>
                                            @endforeach
                        @endif`
                    </tbody>
                </table>


            </div>
        </div>
        <div class="tab-pane fade " id="ApprovedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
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
                        @if(count($approvedLeaves) == 0)
                            <tr>
                                <td colspan="9" class="text-center">No approved leave requests found.</td>
                            </tr>
                        @else
                                                @php    $i = 1;
                                                    $currentApproval = App\Models\LeaveApproval::where('leave_approved_by', \Auth::user()->id)->first();
                                                    $final_approver = App\Models\LeaveApproval::where('final_approver', \Auth::user()->id)->first();
                                                    $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();
                                                @endphp
                                                @if($final_approver)
                                                                @foreach($finalApprovalApprovedLeaves as $leaveApproval)
                                                                                @php
                                                                                    $leave = $leaveApproval->leave;
                                                                                    $employee = $leave->employee;

                                                                                @endphp
                                                                                <tr>
                                                                                    <td>{{ $i++ }}</td>
                                                                                    <td>
                                                                                        <div class="bg-dark bg-opacity-50 text-light text-center rounded w-75px fs-8"
                                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                            data-leave-id="{{ $leave->id }}">
                                                                                            See Approval
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                            data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                            {{ $leaveApproval->status }}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                                    <td>{{ $employee->name }}</td>
                                                                                    <td>
                                                                                        @php
                                                                                            $airport_name = DB::table('airports')
                                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                                ->first();

                                                                                            echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                                        @endphp
                                                                                    </td>
                                                                                    <td>
                                                                                        @if ($leave->leave_attachment)
                                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                download="{{ $leave->leave_attachment }}">
                                                                                                <i class="fa fa-download">
                                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                        style="width:20%" alt="">
                                                                                                </i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span>N/A</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>{{ $leave->leave_reason }}</td>


                                                                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>

                                                                                </tr>
                                                                @endforeach
                                                @else
                                                                @foreach($approvedLeaves as $leaveApproval)
                                                                                @php
                                                                                    $leave = $leaveApproval->leave;
                                                                                    $employee = $leave->employee;

                                                                                @endphp
                                                                                <tr>
                                                                                    <td>{{ $i++ }}</td>
                                                                                    <td>
                                                                                        <div class="bg-dark bg-opacity-50 text-light text-center rounded w-75px fs-8"
                                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                            data-leave-id="{{ $leave->id }}">
                                                                                            See Approval
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                            data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                            {{ $leaveApproval->status }}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                                    <td>{{ $employee->name }}</td>
                                                                                    <td>
                                                                                        @php
                                                                                            $airport_name = DB::table('airports')
                                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                                ->first();

                                                                                            echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                                        @endphp
                                                                                    </td>
                                                                                    <td>
                                                                                        @if ($leave->leave_attachment)
                                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                download="{{ $leave->leave_attachment }}">
                                                                                                <i class="fa fa-download">
                                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                        style="width:20%" alt="">
                                                                                                </i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span>N/A</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>{{ $leave->leave_reason }}</td>


                                                                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>


                                                                                    <td class="Action">
                                                                                        @php

                                                                                            $currentApproval = App\Models\LeaveApproval::where('leave_approved_by', \Auth::user()->id)->first();
                                                                                            $final_approver = App\Models\LeaveApproval::where('final_approver', \Auth::user()->id)->first();
                                                                                            $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();

                                                                                        @endphp

                                                                                        @if($leave_override)
                                                                                            <div class="btn-group btn-group-sx" role="group">
                                                                                                <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                    data-id="{{ $leaveApproval->leave_id }}">Manage</button>
                                                                                            </div>
                                                                                        @endif

                                                                                    </td>
                                                                                </tr>
                                                                @endforeach
                                                @endif
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="approvedLeavesDetails" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-1 px-2">
                            <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                Veronica Kusova | Annual Leave | Period: 07-Jul-24 - 15-Jul-2024
                            </h5>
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
                                            <td>Norbert Ricokzi</td>
                                            <td>HDQ</td>
                                            <td nowrap="nowrap">Quality Compliance</td>
                                            <td></td>
                                            <td>06 Feb 24 07:32</td>
                                            <td>
                                                <div class="label-warning-PlnStaff text-light rounded w-75px">
                                                    Approved</div>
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
        <div class="tab-pane fade " id="DeclinedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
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
                        @if(count($declinedLeaves) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No declined leave requests found.</td>
                            </tr>
                        @else
                                                @php    $i = 1;
                                                    $final_approver = App\Models\LeaveApproval::where('final_approver', \Auth::user()->id)->first();
                                                    $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();

                                                @endphp
                                                @if($final_approver)
                                                                @foreach($finalApprovalDeclinedLeaves as $leaveApproval)
                                                                                @php
                                                                                    $leave = $leaveApproval->leave;
                                                                                    $employee = $leave->employee;

                                                                                @endphp
                                                                                <tr>
                                                                                    <td>{{ $i++ }}</td>
                                                                                    <td>
                                                                                        <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                            data-leave-id="{{ $leave->id }}">
                                                                                            See Approval
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="bg-danger  text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                            data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                            {{ $leaveApproval->status }}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                                    <td>{{ $employee->name }}</td>
                                                                                    <td>
                                                                                        @php
                                                                                            $airport_name = DB::table('airports')
                                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                                ->first();
                                                                                        @endphp
                                                                                        {{ $airport_name ? $airport_name->iata_code : 'N/A' }}
                                                                                    </td>
                                                                                    <td>
                                                                                        @if ($leave->leave_attachment)
                                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                download="{{ $leave->leave_attachment }}">
                                                                                                <i class="fa fa-download">
                                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                        style="width:20%" alt="">
                                                                                                </i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span>N/A</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>{{ $leave->leave_reason }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>

                                                                                </tr>
                                                                @endforeach

                                                @else
                                                                @foreach($declinedLeaves as $leaveApproval)
                                                                                @php
                                                                                    $leave = $leaveApproval->leave;
                                                                                    $employee = $leave->employee;

                                                                                @endphp
                                                                                <tr>
                                                                                    <td>{{ $i++ }}</td>
                                                                                    <td>
                                                                                        <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                                            data-leave-id="{{ $leave->id }}">
                                                                                            See Approval
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>
                                                                                        <div class="bg-danger  text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                            data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                            {{ $leaveApproval->status }}
                                                                                        </div>
                                                                                    </td>
                                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                                    <td>{{ $employee->name }}</td>
                                                                                    <td>
                                                                                        @php
                                                                                            $airport_name = DB::table('airports')
                                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                                ->first();
                                                                                        @endphp
                                                                                        {{ $airport_name ? $airport_name->iata_code : 'N/A' }}
                                                                                    </td>
                                                                                    <td>
                                                                                        @if ($leave->leave_attachment)
                                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                download="{{ $leave->leave_attachment }}">
                                                                                                <i class="fa fa-download">
                                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                                        style="width:20%" alt="">
                                                                                                </i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span>N/A</span>
                                                                                        @endif
                                                                                    </td>
                                                                                    <td>{{ $leave->leave_reason }}</td>
                                                                                    <td>{{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}</td>
                                                                                    <td class="Action">
                                                                                        @php
                                                                                            $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();
                                                                                        @endphp
                                                                                        @if($leave_override)
                                                                                            <div class="btn-group btn-group-sx" role="group">
                                                                                                <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                    data-id="{{ $leaveApproval->leave_id }}">Manage</button>
                                                                                            </div>
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                @endforeach
                                                @endif
                        @endif
                    </tbody>
                </table>

            </div>
            <div class="modal fade" id="declinedLeavesDetails" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-1 px-2">
                            <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                            </h5>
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
                                                <div class="bg-danger text-light rounded w-75px">
                                                    Declined</div>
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
        <div class="tab-pane fade " id="CancelledLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
                    <thead class="text-center">
                        <tr>
                            <th class="align-middle px-5">No</th>
                            {{-- <th class="align-middle px-5">Status</th> --}}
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

                        <tr>
                            <td>1</td>
                            <td></td>
                            <td class="d-flex justify-content-center">
                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                            </td>
                            <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                    data-bs-target="#cancelledLeavesDetails">Unpaid Leave</a></td>
                            <td nowrap="nowrap">23-Nov-24 03-Dec-2024</td>
                            <td>10</td>
                            <td nowrap="nowrap">Joerg Ruediger</td>
                            <td>HAM</td>
                            <td></td>
                            <td nowrap="nowrap">Summer Holiday Vacation</td>
                            <td nowrap="nowrap">Declined By Norbert Rakoczi, 29 Jan 24 07:32</td>
                            <td>29 Jan 24 07:32</td>
                            <td></td>

                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td>
                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px">Cancelled</div>
                            </td>
                            <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                    data-bs-target="#cancelledLeavesDetails">Annual Leave</a></td>
                            <td nowrap="nowrap">07-Jul-24 15-Jul-2024</td>
                            <td>8</td>
                            <td nowrap="nowrap">Veronica Kusova</td>
                            <td>MUC</td>
                            <td></td>
                            <td nowrap="nowrap">Wedding</td>
                            <td nowrap="nowrap">Declined By Norbert Rakoczi, 09 Feb 24 11:24</td>
                            <td>09 Feb 24 11:24</td>
                            <td></td>

                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="cancelledLeavesDetails" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-1 px-2">
                            <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                            </h5>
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
                                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px">
                                                    Cancelled</div>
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
        <div class="tab-pane fade " id="VoidLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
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
                        @if ($voidLeaves->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                                                @php
                                                    $i = 1;

                                                @endphp
                                                @foreach ($voidLeaves as $leaveApproval)
                                                    <tr>
                                                        <td>{{ $i++ }}</td>
                                                        <td>

                                                            <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                data-leave-id="{{ $leaveApproval->id }}">
                                                                See Approval
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="bg-dark bg-opacity-50 text-light rounded w-75px" data-bs-toggle="modal"
                                                                data-bs-target="#pendingLeavesDetails"
                                                                data-leave-id="{{ $leaveApproval->leave_id }}">
                                                                {{ $leaveApproval->status }}

                                                            </div>
                                                        </td>
                                                        <td>{{ $leaveApproval->leave->leaveType->title ?? 'N/A' }}</td>
                                                        <td nowrap="nowrap">
                                                            {{ \Carbon\Carbon::parse($leaveApproval->leave->start_date)->format('d-M-y') }} -
                                                            {{ \Carbon\Carbon::parse($leaveApproval->leave->end_date)->format('d-M-y') }}
                                                        </td>
                                                        <td>{{ $leaveApproval->leave->total_leave_days ?? 'N/A' }}</td>
                                                        <td>{{ $leaveApproval->leave->employee->name ?? 'N/A' }}</td>
                                                        <td>
                                                            {{ $leaveApproval->leave->employee->station->iata_code ?? 'N/A' }}
                                                        </td>
                                                        <td>
                                                            @if ($leaveApproval->leave->leave_attachment)
                                                                <a href="{{ asset('uploads/leave-attachment/' . $leaveApproval->leave->leave_attachment) }}"
                                                                    download="{{ $leaveApproval->leave->leave_attachment }}">
                                                                    <i class="fa fa-download"></i> Download
                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>{{ $leaveApproval->leave->leave_reason ?? 'N/A' }}</td>
                                                        <td nowrap="nowrap">
                                                            {{ \Carbon\Carbon::parse($leaveApproval->updated_at)->format('d-M-y') }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="voidLeavesDetails" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-1 px-2">
                            <h5 class="modal-title fs-6 text-white" id="toddlersLabel">
                                Joerg Ruediger | Unpaid Leave | Period: 23-Nov-24 - 03-Dec-2024
                            </h5>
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
                                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px">
                                                    Cancelled</div>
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
        <div class="tab-pane fade " id="AllLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered border-dark mt-0 align-middle">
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
                        @if(count($allLeaves) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No leave requests found.</td>
                            </tr>
                        @else
                                            @php    $i = 1; @endphp
                                            @foreach($allLeaves as $leaveApproval)
                                                                @php
                                                                    $leave = $leaveApproval->leave;
                                                                    $employee = $leave->employee;
                                                                    $currentApproval = App\Models\LeaveApproval::where('leave_approved_by', \Auth::user()->id)->first();
                                                                    $final_approver = App\Models\LeaveApproval::where('final_approver', \Auth::user()->id)->first();
                                                                    $leave_override = App\Models\LeaveApproval::where('leave_override', \Auth::user()->id)->first();
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>
                                                                        <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8"
                                                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                                            data-leave-id="{{ $leave->id }}">
                                                                            See Approval
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if($final_approver)
                                                                            @if($leaveApproval->level == 1 && $leaveApproval->status == 'Approved')
                                                                                <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                    Pending
                                                                                </div>
                                                                            @elseif($leaveApproval->level == 1 && $leaveApproval->status == 'Declined')
                                                                                <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                    Pending
                                                                                </div>
                                                                            @else
                                                                                @if($leaveApproval->status == 'Approved')
                                                                                    <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                        data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                        {{ $leaveApproval->status }}
                                                                                    </div>
                                                                                @endif
                                                                                @if($leaveApproval->status == 'Declined')
                                                                                    <div class="bg-danger text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                        data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                        {{ $leaveApproval->status }}
                                                                                    </div>
                                                                                @endif
                                                                                @if($leaveApproval->status == 'Cancelled')
                                                                                    <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px"
                                                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                        data-leave-id="{{ $leave->id }}">
                                                                                        {{ $leaveApproval->status }}
                                                                                    </div>
                                                                                @endif
                                                                                @if($leaveApproval->status == 'review-required')
                                                                                    <div class="bg-info text-center text-light px-2 rounded text-nowrap"
                                                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                        data-leave-id="{{ $leave->id }}">
                                                                                        Review Required
                                                                                    </div>
                                                                                @endif

                                                                                @if($leaveApproval->status == 'Pending')
                                                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                        data-leave-id="{{ $leave->id }}">
                                                                                        {{ $leaveApproval->status }}
                                                                                    </div>
                                                                                @endif
                                                                            @endif

                                                                        @else
                                                                            @if($leaveApproval->status == 'Approved')
                                                                                <div class="greenBtn text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                    data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                    {{ $leaveApproval->status }}
                                                                                </div>
                                                                            @endif

                                                                            @if($leaveApproval->status == 'Declined')
                                                                                <div class="bg-danger text-light text-center rounded w-75px" data-bs-toggle="modal"
                                                                                    data-bs-target="#pendingLeavesDetails" data-leave-id="{{ $leave->id }}">
                                                                                    {{ $leaveApproval->status }}
                                                                                </div>
                                                                            @endif

                                                                            @if($leaveApproval->status == 'Cancelled')
                                                                                <div class="bg-dark bg-opacity-50 text-center text-light rounded w-75px"
                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                    {{ $leaveApproval->status }}
                                                                                </div>
                                                                            @endif

                                                                            @if($leaveApproval->status == 'Pending')
                                                                                <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                    {{ $leaveApproval->status }}
                                                                                </div>
                                                                            @endif

                                                                            @if($leaveApproval->status == 'review-required')
                                                                                <div class="bg-info text-center text-light px-2 rounded text-nowrap"
                                                                                    data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                                                    data-leave-id="{{ $leave->id }}">
                                                                                    Review Required
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $leave->leaveType?->title }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                                        {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}</td>
                                                                    <td>{{ $leave->total_leave_days }}</td>
                                                                    <td>{{ $employee->name }}</td>
                                                                    <td>
                                                                        @php
                                                                            $airport_name = DB::table('airports')
                                                                                ->where('id', $leave->employees->user->airport_id)
                                                                                ->first();

                                                                            echo $airport_name ? $airport_name->iata_code : 'N/A';
                                                                        @endphp
                                                                    </td>
                                                                    <td>
                                                                        @if ($leave->leave_attachment)
                                                                            <a href="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                download="{{ $leave->leave_attachment }}">
                                                                                <i class="fa fa-download">
                                                                                    <img src="/uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                                                        style="width:20%" alt="">
                                                                                </i>
                                                                            </a>
                                                                        @else
                                                                            <span>N/A</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $leave->leave_reason }}</td>
                                                                    <td>{{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>
                                                                    <td class="Action">

                                                                        @if($currentApproval && $leaveApproval->level == 1)
                                                                                                @if(
                                                                                                        $leaveApproval->status != 'Cancelled' && $leaveApproval->status != 'Approved' &&
                                                                                                        $leaveApproval->status != 'Declined' && $leaveApproval->status != 'review-required'
                                                                                                    )
                                                                                                                        <div class="btn-group btn-group-sx" role="group">
                                                                                                                            <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                                                data-id="{{ $leave->id }}">Manage</button>
                                                                                                                        </div>
                                                                                                @endif
                                                                        @elseif ($final_approver)
                                                                                            @if($leaveApproval->level == 1)
                                                                                                                @if(
                                                                                                                        $leaveApproval->status != 'Cancelled' && $leaveApproval->status != 'review-required'
                                                                                                                        && $leaveApproval->status != 'Pending'
                                                                                                                    )
                                                                                                                                    <div class="btn-group btn-group-sx" role="group">
                                                                                                                                        <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                                                                            data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                                                                            data-id="{{ $leave->id }}">Manage</button>
                                                                                                                                    </div>
                                                                                                                @endif
                                                                                            @endif
                                                                        @elseif ($leave_override)
                                                                            @if($leaveApproval->status != 'Cancelled')
                                                                                <div class="btn-group btn-group-sx" role="group">
                                                                                    <button type="button" class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end w-75px"
                                                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                                        data-id="{{ $leave->id }}">Manage</button>
                                                                                </div>
                                                                            @endif
                                                                        @endif
                                                                    </td>

                                                                </tr>
                                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-default-layout>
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
    document.addEventListener('DOMContentLoaded', function () {

        $('#manageaction').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var leaveId = button.data('id');


            $.ajax({
                url: '/leave/' + leaveId + '/get-action-data',
                method: 'GET',
                success: function (data) {
                    $('#employee-name').text(data.employee.name || '');
                    $('#leave-type').text(data.leavetype.title || '');
                    $('#applied-on').text(formatDate(data.leave.applied_on));
                    $('#start-date').text(formatDate(data.leave.start_date));
                    $('#end-date').text(formatDate(data.leave.end_date));
                    $('#leave-reason').text(data.leave.leave_reason || '');
                    $('#leave-status').text(data.leave.status || '');
                    $('#leave-id').val(data.leave.id);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        });


        $(document).ready(function () {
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
                        leave_id: $('#leave-id').val(),
                        status: status,
                        remark: remark, // Include the remark in the AJAX request
                        _token: $('input[name="_token"]').val() // Include CSRF token
                    },
                    success: function (response) {
                        $('#manageaction').modal('hide'); // Hide the modal on success
                        setTimeout(function () {
                            window.location.reload(); // Refresh the page after a delay
                        }, 2000);
                    },
                    error: function (error) {
                        alert('An error occurred. Please try again.'); // Show error message
                        hideLoading(); // Hide loading indicator and enable buttons
                    }
                });
            }

            $('#approve-btn').on('click', function () {
                submitForm('Approved');
            });

            $('#reject-btn').on('click', function () {
                submitForm('Declined');
            });

            $('#change-btn').on('click', function () {
                $('#leave-details').toggle();
                $('#change-reason-container').toggle();
            });

            $('#save-change-btn').on('click', function () {
                var newLeaveReason = $('#remark').val(); // Get the new leave reason

                $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
                $('#changeStatus').val('changeStatus'); // Set the status in the hidden input
                submitForm('review-required', newLeaveReason); // Submit form with "review-required" status and the new remark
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
    $(document).ready(function () {
        $('#pendingLeavesDetails').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);
            var tbody = $('#leaveDetailsTableBody');

            // Show loading indicator
            tbody.html('<tr><td colspan="9" class="text-center">Loading...</td></tr>');

            $.ajax({
                url: '/hr/leave-management/details/' + leaveId,
                method: 'GET',
                success: function (response) {
                    tbody.empty(); // Clear loading indicator

                    if (response.leaveDetails.length > 0) {
                        response.leaveDetails.forEach(function (detail, index) {
                            var statusClass =
                                'greenBtn text-light text-center rounded w-75px';
                            if (detail.status === 'Pending') {
                                statusClass =
                                    'label-warning-ActStaff text-center text-light rounded w-75px';
                            } else if (detail.status === 'Review Required') {
                                statusClass =
                                    'bg-info text-light px-2 text-center rounded text-nowrap w-115px';
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn bg-danger text-center text-light rounded w-75px fs-8';
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Cancelled'; // Show "Declined" instead of "Reject"
                            } else if (detail.status === 'Rejected') {
                                statusClass =
                                    'action-btn bg-danger text-center text-light rounded w-75px fs-8';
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
                error: function (xhr, status, error) {
                    tbody.html(
                        '<tr><td colspan="9" class="text-center text-danger">Failed to load leave details: ' +
                        error + '</td></tr>');
                }
            });
        });
    });
    $(document).ready(function () {

        $('#userApprovalDetails').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var leaveId = button.data('leave-id'); // Extract info from data-* attributes
            var modal = $(this);

            $.ajax({
                url: '/hr/leave-management/user-details/' + leaveId,
                method: 'GET',
                success: function (response) {
                    var tbody = $('#leaveDetailsTableBodyShow');
                    tbody.empty(); // Clear existing rows

                    if (response.leaveDetails && response.leaveDetails.length > 0) {
                        response.leaveDetails.forEach(function (detail, index) {
                            var statusClass =
                                'greenBtn text-light text-center rounded w-75px';
                            var statusText = detail
                                .status; // Default to the status value

                            if (detail.status === 'Pending') {
                                statusClass =
                                    'label-warning-ActStaff text-center text-light rounded w-75px';
                            } else if (detail.status === 'review-required') {
                                statusClass =
                                    'bg-info text-light px-2 text-center rounded text-nowrap';
                                statusText =
                                    'Review Required'; // Show "Review Required" instead of "review-required"
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn bg-danger text-center text-light rounded w-75px fs-8';
                                statusText =
                                    'Declined'; // Show "Declined" instead of "Reject"
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-dark bg-opacity-50 text-center text-light rounded w-75px fs-8';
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
                error: function (xhr, status, error) {
                    alert('Failed to load leave details.');
                }
            });


        });

    });
</script>
