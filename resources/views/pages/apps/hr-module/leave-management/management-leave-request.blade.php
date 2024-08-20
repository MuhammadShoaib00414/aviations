<x-default-layout>

    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        Leave Management
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#" class="w-200px">Leave Management</a></li>
            </ul>
        </div>
    </div>

    <ul class="nav nav-tabs nav-line-tabs mt-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0 {{ request()->is('hr/leave-management') ? 'active' : '' }}"
                role="tab" aria-selected="true" href="javascript:void(0);"
                onclick="window.location.href='{{ url('/hr/leave-management') }}'" data-bs-toggle="tab" tabindex="-1"
                data-bs-toggle="tab">
                Entitlements
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a class="nav-link top-button py-0 px-2 fs-6 mt-2 border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0 {{ request()->is('hr/leave-management-request') ? 'active' : '' }}"
                role="tab" aria-selected="true" href="javascript:void(0);"
                onclick="window.location.href='{{ url('/hr/leave-management-request') }}'" data-bs-toggle="tab"
                tabindex="-1">
                Leave Requests
            </a>
        </li>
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
                <li class="nav-item-inner" role="presentation">
                    <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#pendingLeaves" data-bs-toggle="tab" tabindex="-1">
                        Pending
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#OverrideLeaves" data-bs-toggle="tab" tabindex="-1">
                        Review Override
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#In-LineLeaves" data-bs-toggle="tab" tabindex="-1">
                        In-Line
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#ApprovedLeaves" data-bs-toggle="tab" tabindex="-1">
                        Approved
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#DeclinedLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Declined
                    </a>
                </li>
                {{-- <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#CancelledLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Cancelled
                    </a>
                </li> --}}
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#VoidLeaves" data-bs-toggle="tab"
                        tabindex="-1">
                        Void
                    </a>
                </li>
                <li class="nav-item-inner" role="presentation">
                    <a class="nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-3 bg-body-secondary ms-1 text-dark rounded border-0"
                        role="tab" aria-selected="false" href="#AllLeaves" data-bs-toggle="tab" tabindex="-1">
                        All
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active " id="pendingLeaves" role="tabpanel"
                    aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive  mt-3">
                        <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                                @if ($leaves->isEmpty())
                                    <tr>
                                        <td colspan="12" class="text-center">No records found</td>
                                    </tr>
                                @else
                                    @php
                                        $i = 1;
                                        $currentApproval = App\Models\LeaveApproval::where(
                                            'leave_approved_by',
                                            \Auth::user()->id,
                                        )->exists();
                                        $final_approver = App\Models\LeaveApproval::where(
                                            'final_approver',
                                            \Auth::user()->id,
                                        )->exists();
                                        $leave_override = App\Models\LeaveApproval::where(
                                            'leave_override',
                                            \Auth::user()->id,
                                        )->exists();

                                    @endphp


                                    @foreach ($leaves as $data)
                                        @php

                                            $userleave = App\Models\ReviewRequired::where('leave_id', $data->id)
                                                ->where('user_id', \Auth::user()->id)
                                                ->exists();

                                            $userleavestatus = App\Models\ReviewRequired::where(
                                                'leave_id',
                                                $data->id,
                                            )->first();
                                        @endphp

                                        @if ($currentApproval && $data->status == 'Pending' && !$userleave)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>
                                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                        data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                        data-leave-id="{{ $data->id }}">
                                                        See Approval
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($data->status == 'Pending')
                                                        <div class="label-warning-ActStaff text-light rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            {{ $data->status }}
                                                        </div>
                                                    @elseif($data->status == 'Approved')
                                                        <div class="greenBtn text-light text-center rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Approved
                                                        </div>
                                                    @elseif($data->status == 'Cancelled')
                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Cancelled
                                                        </div>
                                                    @elseif($data->status == 'Rejected')
                                                        <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Declined
                                                        </div>
                                                    @elseif($data->status == 'review-required')
                                                        <a data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}"
                                                            class="bg-info text-light px-2 rounded text-nowrap"
                                                            style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                            Review Required
                                                        </a>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                        {{ App\Models\HRM\LeaveType::where('id', $data->leave_type_id)->first()->title ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data->start_date)->format('d-M-y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($data->end_date)->format('d-M-y') }}
                                                </td>
                                                <td>{{ $data->total_leave_days ?? 'N/A' }}</td>
                                                @php
                                                    $users = \DB::table('hrm_employees')
                                                        ->where('id', $data->employee_id)
                                                        ->first();
                                                @endphp
                                                <td>{{ $users->name ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $airportid = \DB::table('users')
                                                            ->where('id', $users->user_id)
                                                            ->first();

                                                        $airport_name = DB::table('airports')
                                                            ->where('id', $airportid->airport_id)
                                                            ->first();
                                                        echo $airport_name->iata_code ?? 'N/A';
                                                    @endphp
                                                </td>
                                                <td>
                                                    @if ($data->leave_attachment)
                                                        <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                            download="{{ $data->leave_attachment }}">
                                                            <i class="fa fa-download">
                                                                <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                                    style="width:20%" alt="">
                                                            </i>
                                                        </a>
                                                    @else
                                                        <span>N/A</span>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ $data->leave_reason ?? 'N/A' }}
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data?->updated_at)->format('d-M-y') }}
                                                </td>
                                                <td class="Action">
                                                    @if ($data->created_by != \Auth::user()->id)
                                                        <div class="btn-group btn-group-sx" role="group"
                                                            aria-label="Basic example">
                                                            <button type="button"
                                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                data-id="{{ $data->id }}">
                                                                Manage
                                                            </button>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif

                                        @php
                                            // Check for current approval conditions
                                            $user_id = \Auth::user()->id;

                                            $currentApprovals = App\Models\LeaveApproval::where(
                                                'leave_approved_by',
                                                $user_id,
                                            )->first();
                                            $finalApprovers = App\Models\LeaveApproval::where(
                                                'final_approver',
                                                $user_id,
                                            )->first();
                                            $leaveOverrides = App\Models\LeaveApproval::where(
                                                'leave_override',
                                                $user_id,
                                            )->first();

                                            // Check if the user has reviewed the leave
                                            $userLeaves = 0; // Default value if $finalApprovers is null

                                            if ($finalApprovers) {
                                                $userLeaves = App\Models\ReviewRequired::where('leave_id', $data->id)
                                                    ->where('user_id', $finalApprovers->leave_approved_by)
                                                    ->count();
                                            }

                                            $userLeaveStatuss = App\Models\ReviewRequired::where(
                                                'leave_id',
                                                $data->id,
                                            )->first();
                                        @endphp

                                        @if (isset($finalApprovers) && $data->status == 'Pending' && $userLeaves)
                                            {{-- @if (($final_approver && $data->status == 'Pending' && $userleave) || (isset($userleavestatus->status) == 'Approved' && isset($userleavestatus->status) != 'Rejected')) --}}
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>
                                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                        data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                        data-leave-id="{{ $data->id }}">
                                                        See Approval
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($data->status == 'Pending')
                                                        <div class="label-warning-ActStaff text-light rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            {{ $data->status }}
                                                        </div>
                                                    @elseif($data->status == 'Approved')
                                                        <div class="greenBtn text-light text-center rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Approved
                                                        </div>
                                                    @elseif($data->status == 'Cancelled')
                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Cancelled
                                                        </div>
                                                    @elseif($data->status == 'Rejected')
                                                        <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Declined
                                                        </div>
                                                    @elseif($data->status == 'review-required')
                                                        <a data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}"
                                                            class="bg-info text-light px-2 rounded text-nowrap"
                                                            style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                            Review Required
                                                        </a>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                        {{ App\Models\HRM\LeaveType::where('id', $data->leave_type_id)->first()->title ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data->start_date)->format('d-M-y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($data->end_date)->format('d-M-y') }}
                                                </td>
                                                <td>{{ $data->total_leave_days ?? 'N/A' }}</td>
                                                @php
                                                    $users = \DB::table('hrm_employees')
                                                        ->where('id', $data->employee_id)
                                                        ->first();
                                                @endphp
                                                <td>{{ $users->name ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $airportid = \DB::table('users')
                                                            ->where('id', $users->user_id)
                                                            ->first();

                                                        $airport_name = DB::table('airports')
                                                            ->where('id', $airportid->airport_id)
                                                            ->first();
                                                        echo $airport_name->iata_code ?? 'N/A';
                                                    @endphp
                                                </td>
                                                <td>
                                                    @if ($data->leave_attachment)
                                                        <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                            download="{{ $data->leave_attachment }}">
                                                            <i class="fa fa-download">
                                                                <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                                    style="width:20%" alt="">
                                                            </i>
                                                        </a>
                                                    @else
                                                        <span>N/A</span>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ $data->leave_reason ?? 'N/A' }}
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data?->updated_at)->format('d-M-y') }}
                                                </td>
                                                <td class="Action">
                                                    @if ($data->created_by != \Auth::user()->id)
                                                        <div class="btn-group btn-group-sx" role="group"
                                                            aria-label="Basic example">
                                                            <button type="button"
                                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                data-id="{{ $data->id }}">
                                                                Manage
                                                            </button>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                        @if ($leave_override && $data->status == 'Pending' && isset($userleavestatus->status) != 'Rejected' && !$userleave)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>
                                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                        data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                        data-leave-id="{{ $data->id }}">
                                                        See Approval
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($data->status == 'Pending')
                                                        <div class="label-warning-ActStaff text-light rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            {{ $data->status }}
                                                        </div>
                                                    @elseif($data->status == 'Approved')
                                                        <div class="greenBtn text-light text-center rounded w-75px"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Approved
                                                        </div>
                                                    @elseif($data->status == 'Cancelled')
                                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Cancelled
                                                        </div>
                                                    @elseif($data->status == 'Rejected')
                                                        <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}">
                                                            Declined
                                                        </div>
                                                    @elseif($data->status == 'review-required')
                                                        <a data-bs-toggle="modal"
                                                            data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $data->id }}"
                                                            class="bg-info text-light px-2 rounded text-nowrap"
                                                            style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                            Review Required
                                                        </a>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                        {{ App\Models\HRM\LeaveType::where('id', $data->leave_type_id)->first()->title ?? 'N/A' }}
                                                    </a>
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data->start_date)->format('d-M-y') }}
                                                    -
                                                    {{ \Carbon\Carbon::parse($data->end_date)->format('d-M-y') }}
                                                </td>
                                                <td>{{ $data->total_leave_days ?? 'N/A' }}</td>
                                                @php
                                                    $users = \DB::table('hrm_employees')
                                                        ->where('id', $data->employee_id)
                                                        ->first();
                                                @endphp
                                                <td>{{ $users->name ?? 'N/A' }}</td>
                                                <td>
                                                    @php
                                                        $airportid = \DB::table('users')
                                                            ->where('id', $users->user_id)
                                                            ->first();

                                                        $airport_name = DB::table('airports')
                                                            ->where('id', $airportid->airport_id)
                                                            ->first();
                                                        echo $airport_name->iata_code ?? 'N/A';
                                                    @endphp
                                                </td>
                                                <td>
                                                    @if ($data->leave_attachment)
                                                        <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                            download="{{ $data->leave_attachment }}">
                                                            <i class="fa fa-download">
                                                                <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                                    style="width:20%" alt="">
                                                            </i>
                                                        </a>
                                                    @else
                                                        <span>N/A</span>
                                                    @endif
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ $data->leave_reason ?? 'N/A' }}
                                                </td>
                                                <td nowrap="nowrap">
                                                    {{ \Carbon\Carbon::parse($data?->updated_at)->format('d-M-y') }}
                                                </td>
                                                <td class="Action">
                                                    @if ($data->created_by != \Auth::user()->id)
                                                        <div class="btn-group btn-group-sx" role="group"
                                                            aria-label="Basic example">
                                                            <button type="button"
                                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                data-id="{{ $data->id }}">
                                                                Manage
                                                            </button>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>


                            <tbody style="display: none">
                                @php
                                    $currentApproval = App\Models\LeaveApproval::where(
                                        'leave_approved_by',
                                        \Auth::user()->id,
                                    )->exists();
                                    $final_approver = App\Models\LeaveApproval::where(
                                        'final_approver',
                                        \Auth::user()->id,
                                    )->exists();
                                    $leave_override = App\Models\LeaveApproval::where(
                                        'leave_override',
                                        \Auth::user()->id,
                                    )->exists();
                                @endphp

                                @if ($leaves->isEmpty())
                                    <tr>
                                        <td colspan="12" class="text-center">No records found</td>
                                    </tr>
                                @else
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($leaves as $leave)
                                        <tr>
                                            {{-- {{$leave->status}}
                                            {{$leave->level}} --}}
                                            <td>{{ $i++ }} </td>
                                            <td class="">

                                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                    data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                    data-leave-id="{{ $leave->id }}">
                                                    See Approval
                                                </div>
                                            </td>
                                            <td class="d-flex justify-content-center">
                                                @if ($currentApproval && $leave->status == 'Pending')
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @elseif($final_approver && $leave->status == 'Pending' && $leave->level == 1)
                                                    <div class="greenBtn text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @elseif($leave_override && $leave->status == 'Pending' && $leave->level == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @elseif($leave_override && $leave->status == 'Approved' && $leave->level == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @elseif($final_approver && $leave->status == 'Pending' && $leave->level == 1)
                                                    <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @elseif($final_approver && $leave->status == 'Approved' && $leave->level == 1)
                                                    <div class="label-warning-ActStaff text-light rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                        Pending
                                                    </div>
                                                @endif
                                            </td>
                                            <td nowrap="nowrap"><a>{{ $leave->leaveType?->title }}</a></td>
                                            <td nowrap="nowrap">
                                                {{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}
                                            </td>
                                            <td>{{ $leave->total_leave_days }}</td>
                                            <td>{{ $leave->employees?->name }}</td>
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
                                            <td nowrap="nowrap">{{ $leave->leave_reason }}</td>
                                            <td nowrap="nowrap">
                                                {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}</td>
                                            <td class="Action">
                                                @if ($leave->created_by != \Auth::user()->id)
                                                    <div class="btn-group btn-group-sx" role="group"
                                                        aria-label="Basic example">
                                                        <button type="button"
                                                            class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                            data-bs-toggle="modal" data-bs-target="#manageaction"
                                                            data-id="{{ $leave->id }}">
                                                            Manage
                                                        </button>
                                                    </div>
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
                                    {{-- <div id="change-reason-container" style="display: none;">
                                        <label for="remark">{{ __('Remark') }}</label>
                                        <input type="hidden" name="changeStatus" id="changeStatus"
                                            value="changeStatus">
                                        <textarea id="remark" name="remark" class="form-control" rows="4"></textarea>
                                        <button type="button" class="submitButton h-25px"
                                            id="save-change-btn">Save</button>
                                    </div> --}}
                                    <div id="change-reason-container" style="display: none;">
                                        <label for="remark">{{ __('Remark') }}</label>
                                        <input type="hidden" name="changeStatus" id="changeStatus"
                                            value="changeStatus">
                                        <textarea id="remark" name="remark" class="form-control" rows="4"></textarea>
                                        <button type="button" class="submitButton h-25px"
                                            id="save-change-btn">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="modal-footer pt-2">
                            <button type="button" class="submitButton submitButton-green"
                                id="approve-btn">Approve</button>
                            <button type="button" class="submitButton submitButton-red"
                                id="reject-btn">Reject</button>
                            <button type="button" class="submitButton" id="change-btn">Change</button>
                        </div> --}}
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


        <div class="modal fade" id="userApprovalDetails" tabindex="-1" role="dialog"
            aria-labelledby="toddlersLabel" aria-hidden="true">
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
                            <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                <thead class="text-center">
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
                                </thead>
                                <tbody id="leaveDetailsTableBodyShow"></tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- HTML code -->
        <div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog"
            aria-labelledby="toddlersLabel" aria-hidden="true">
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
                            <table class="table table-bordered table-hover border-dark mt-0 align-middle">
                                <thead class="text-center">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                        @if (count($allLeaveOverride) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php $i = 1; @endphp
                            @foreach ($allLeaveOverride as $data)
                                @php
                                    $currentApproval = App\Models\LeaveApproval::where(
                                        'leave_approved_by',
                                        \Auth::user()->id,
                                    )->first();
                                    $final_approver = App\Models\LeaveApproval::where(
                                        'final_approver',
                                        \Auth::user()->id,
                                    )->first();
                                    $leave_override = App\Models\LeaveApproval::where(
                                        'leave_override',
                                        \Auth::user()->id,
                                    )->first();

                                    $userLeaves = 0; // Default value if $leave_override or $finalApprovers is null

                                    if ($leave_override && isset($leave_override->final_approver)) {
                                        $userLeaves = App\Models\ReviewRequired::where('leave_id', $data->id)
                                            ->where('user_id', $leave_override->final_approver)
                                            ->count();
                                    }
                                @endphp

                                @if ($leave_override && $data->leave->level == 3 && $userLeaves)
                                    @if ($data->status == 'Rejected' || $data->status == 'Approved')
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>
                                                <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                    data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                    data-leave-id="{{ $data->leave_id }}">
                                                    See Approval
                                                </div>
                                            </td>
                                            <td class="d-flex justify-content-center">
                                                @if ($data->status == 'Pending')
                                                    <div class="label-warning-ActStaff text-light rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $data->leave_id }}">
                                                        {{ $data->status }}
                                                    </div>
                                                @elseif($data->status == 'Approved')
                                                    <div class="greenBtn text-light text-center rounded w-75px"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $data->leave_id }}">
                                                        Approved
                                                    </div>
                                                @elseif($data->status == 'Cancelled')
                                                    <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $data->leave_id }}">
                                                        Cancelled
                                                    </div>
                                                @elseif($data->status == 'Rejected')
                                                    <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                        data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $data->leave_id }}">
                                                        Declined
                                                    </div>
                                                @elseif($data->status == 'review-required')
                                                    <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $data->leave_id }}"
                                                        class="bg-info text-light px-2 rounded text-nowrap"
                                                        style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                        Review Required
                                                    </a>
                                                @endif
                                            </td>
                                            <td nowrap="nowrap">
                                                <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                    {{ App\Models\HRM\LeaveType::where('id', $data->leave->leave_type_id)->first()->title ?? 'N/A' }}
                                                </a>
                                            </td>
                                            <td nowrap="nowrap">
                                                {{ \Carbon\Carbon::parse($data->leave?->start_date)->format('d-M-y') }}
                                                -
                                                {{ \Carbon\Carbon::parse($data->leave?->end_date)->format('d-M-y') }}
                                            </td>
                                            <td>{{ $data->leave?->total_leave_days ?? 'N/A' }}</td>
                                            @php
                                                $username = App\Models\HRM\Employee::find($data->leave->employee_id)
                                                    ->name;
                                            @endphp
                                            <td>{{ $username ?? 'N/A' }}</td>
                                            <td>
                                                @php
                                                    $airport_name = DB::table('airports')
                                                        ->where('id', $data->user->airport_id)
                                                        ->first();
                                                    echo $airport_name->iata_code ?? 'N/A';
                                                @endphp
                                            </td>
                                            <td>
                                                @if ($data->leave_attachment)
                                                    <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                        download="{{ $data->leave_attachment }}">
                                                        <i class="fa fa-download">
                                                            <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                                style="width:20%" alt="">
                                                        </i>
                                                    </a>
                                                @else
                                                    <span>N/A</span>
                                                @endif
                                            </td>
                                            <td nowrap="nowrap">
                                                {{ $data->leave?->leave_reason ?? 'N/A' }}
                                            </td>
                                            <td nowrap="nowrap">
                                                {{ \Carbon\Carbon::parse($data->leave->updated_at)->format('d-M-y') }}
                                            </td>


                                            <td class="Action">
                                                @if (($leave_override && $data->leave->level == 3 && $data->status == 'Rejected') || $data->status != 'Approved')
                                                    <div class="btn-group btn-group-sx" role="group"
                                                        aria-label="Basic example">
                                                        <button type="button"
                                                            class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                            data-bs-toggle="modal" data-bs-target="#manageaction"
                                                            data-id="{{ $data->leave_id }}">
                                                            Manage
                                                        </button>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endif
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
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="data-table table-responsive">
                                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                        @if ($allLeaveInline->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php $i = 1; @endphp

                            @foreach ($allLeaveInline as $leave)
                                @php
                                    // Check for current approval conditions
                                    $user_id = \Auth::user()->id;

                                    $currentApproval = App\Models\LeaveApproval::where(
                                        'leave_approved_by',
                                        $user_id,
                                    )->first();
                                    $finalApprover = App\Models\LeaveApproval::where(
                                        'final_approver',
                                        $user_id,
                                    )->first();
                                    $leaveOverride = App\Models\LeaveApproval::where(
                                        'leave_override',
                                        $user_id,
                                    )->first();
                                    // Check if the user has reviewed the leave
                                    $userLeaves = 0; // Default value if $finalApprovers is null
                                    if ($finalApprovers) {
                                        $userLeaves = App\Models\ReviewRequired::where('leave_id', $data->id)
                                            ->where('user_id', $finalApprovers->leave_approved_by)
                                            ->count();
                                    }

                                    $userLeaveStatus = App\Models\ReviewRequired::where('leave_id', $leave->id)
                                        ->pluck('leave_id')
                                        ->toArray();
                                @endphp
                                {{-- isset($finalApprover) && $leave->status == 'Pending' && !$userLeaves --}}
                                @if (isset($finalApprover) && !in_array($leave->id, $userLeaveStatus))
                                    <tr>

                                        <td>{{ $i++ }}


                                        </td>
                                        <td>
                                            <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                data-leave-id="{{ $leave->id }}">
                                                See Approval
                                            </div>
                                        </td>
                                        <td class="d-flex justify-content-center">
                                            <div class="label-warning-ActStaff text-light text-center rounded w-75px"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $leave->id }}">
                                                {{ $leave->status }}
                                            </div>
                                        </td>
                                        <td nowrap="nowrap">
                                            <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $leave->id }}">
                                                {{ $leave->leaveType?->title }}
                                            </a>
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($leave->start_date)->format('d-M-y') }} -
                                            {{ \Carbon\Carbon::parse($leave->end_date)->format('d-M-y') }}
                                        </td>
                                        <td>{{ $leave->total_leave_days }} </td>
                                        <td>{{ $leave->employees?->name }}</td>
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
                                        <td nowrap="nowrap">
                                            {{ $leave->leave_reason }}
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                        </td>
                                        <td class="Action">
                                            {{-- @if ($leave->created_by != \Auth::user()->id)
                                        <div class="btn-group btn-group-sx" role="group" aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                data-id="{{ $leave->leave_id }}">Manage</button>
                                        </div>
                                    @endif --}}
                                        </td>
                                    </tr>
                                @endif


                                <!-- Edit Position Modal -->
                                <div class="modal fade" id="editPositionModal" tabindex="-1" role="dialog"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-body">
                                            <div class="modal-content bg-light">
                                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                                    <h5 class="modal-title fs-6 text-white fw-ligh"
                                                        id="editEmailGroupLabel">
                                                        <img class="py-2 px-1"
                                                            src="{{ asset('assets/media/modal-icon.png') }}"
                                                            height="35px">
                                                        Apply for Leave
                                                    </h5>
                                                    <button type="button"
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <input type="hidden" name="employee_id"
                                                                value="{{ $leave->id }}">
                                                            <div class="form-group">
                                                                {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                                                                <select name="leave_type_id" id="leave_type_id"
                                                                    class="form-control select">
                                                                    <option value="">
                                                                        {{ __('Select Leave Type') }}
                                                                    </option>
                                                                    @foreach ($leavetypes as $leave)
                                                                        <option value="{{ $leave->id }}">
                                                                            {{ $leave->title }} (<p
                                                                                class="float-right pr-5">
                                                                                {{ $leave->days }}</p>)
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row pb-2">
                                                        <div class="col-lg-6 col-md-12">
                                                            <div class="form-group mb-0">
                                                                {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label']) }}
                                                                <input type="file" class="form-control"
                                                                    id="profile" name="profile" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row" id="modal-body">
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
                                                    <div class="row" id="modal-body">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                {{ Form::label('total_days', __('Total Days'), ['class' => 'col-form-label']) }}
                                                                <input type="text" id="total_days"
                                                                    class="form-control " readonly>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                {{ Form::label('remarks', __('Remarks'), ['class' => 'col-form-label']) }}
                                                                <textarea name="remarks" class="form-control" id="" cols="30" rows="10"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="submitButton submitButton-red"
                                                        data-bs-dismiss="modal">{{ __('Close') }}</button>
                                                    <input type="submit" value="{{ __('Create') }}"
                                                        class="submitButton">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </tbody>
                </table>

            </div>
        </div>
        <div class="tab-pane fade " id="ApprovedLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
            <div class="data-table table-responsive  mt-3">
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                        @if (count($allApprovedLeave) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php $i = 1; @endphp

                            @foreach ($allApprovedLeave as $data)
                                {{-- {{ $data->leave}} --}}
                                @if ($data->status == 'Approved' && $data->leave->status == 'Pending')
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>
                                            <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                See Approval
                                            </div>
                                        </td>
                                        <td class="d-flex justify-content-center">
                                            <div class="greenBtn text-light text-center rounded w-75px"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                {{ $data->status }}
                                            </div>
                                        </td>
                                        <td nowrap="nowrap">
                                            <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                {{ App\Models\HRM\LeaveType::where('id', $data->leave->leave_type_id)->first()->title ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($data->leave?->start_date)->format('d-M-y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($data->leave?->end_date)->format('d-M-y') }}
                                        </td>
                                        <td>{{ $data->leave?->total_leave_days ?? 'N/A' }}</td>
                                        @php
                                            $username = App\Models\HRM\Employee::find($data->leave->employee_id)->name;
                                        @endphp
                                        <td>{{ $username ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $airport_name = DB::table('airports')
                                                    ->where('id', $data->user->airport_id)
                                                    ->first();
                                                echo $airport_name->iata_code ?? 'N/A';
                                            @endphp
                                        </td>
                                        <td>
                                            @if ($data->leave_attachment)
                                                <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                    download="{{ $data->leave_attachment }}">
                                                    <i class="fa fa-download">
                                                        <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                            style="width:20%" alt="">
                                                    </i>
                                                </a>
                                            @else
                                                <span>N/A</span>
                                            @endif
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ $data->leave?->leave_reason ?? 'N/A' }}
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($data->leave?->updated_at)->format('d-M-y') }}
                                        </td>
                                        @php
                                            $currentApproval = App\Models\LeaveApproval::where(
                                                'leave_approved_by',
                                                \Auth::user()->id,
                                            )->first();
                                            $final_approver = App\Models\LeaveApproval::where(
                                                'final_approver',
                                                \Auth::user()->id,
                                            )->first();
                                            $leave_override = App\Models\LeaveApproval::where(
                                                'leave_override',
                                                \Auth::user()->id,
                                            )->first();
                                        @endphp

                                        <td class="Action">
                                            @if ($leave_override)
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                        data-id="{{ $data->leave_id }}">
                                                        Manage
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach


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
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="data-table table-responsive">
                                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                        @if (count($allLeaveDeclined) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php $i = 1; @endphp
                            @foreach ($allLeaveDeclined as $data)
                                @if ($data->status == 'Rejected')
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>
                                            <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                See Approval
                                            </div>
                                        </td>
                                        <td class="d-flex justify-content-center">
                                            <div class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                Declined
                                            </div>

                                        </td>
                                        <td nowrap="nowrap">
                                            <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                                {{ App\Models\HRM\LeaveType::where('id', $data->leave->leave_type_id)->first()->title ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($data->leave?->start_date)->format('d-M-y') }} -
                                            {{ \Carbon\Carbon::parse($data->leave?->end_date)->format('d-M-y') }}
                                        </td>
                                        <td>{{ $data->leave?->total_leave_days ?? 'N/A' }}</td>
                                        @php
                                            $username = App\Models\HRM\Employee::find($data->leave->employee_id)->name;
                                        @endphp
                                        <td>{{ $username ?? 'N/A' }}</td>
                                        <td>
                                            @php
                                                $airport_name = DB::table('airports')
                                                    ->where('id', $data->user->airport_id)
                                                    ->first();
                                                echo $airport_name->iata_code ?? 'N/A';
                                            @endphp
                                        </td>
                                        <td>
                                            @if ($data->leave_attachment)
                                                <a href="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                    download="{{ $data->leave_attachment }}">
                                                    <i class="fa fa-download">
                                                        <img src="/uploads/leave-attachment/{{ $data->leave_attachment }}"
                                                            style="width:20%" alt="">
                                                    </i>
                                                </a>
                                            @else
                                                <span>N/A</span>
                                            @endif
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ $data->leave?->leave_reason ?? 'N/A' }}
                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($data->leave->updated_at)->format('d-M-y') }}
                                        </td>
                                        @php
                                            $currentApproval = App\Models\LeaveApproval::where(
                                                'leave_approved_by',
                                                \Auth::user()->id,
                                            )->first();
                                            $final_approver = App\Models\LeaveApproval::where(
                                                'final_approver',
                                                \Auth::user()->id,
                                            )->first();
                                            $leave_override = App\Models\LeaveApproval::where(
                                                'leave_override',
                                                \Auth::user()->id,
                                            )->first();
                                        @endphp

                                        <td class="Action">
                                            @if ($leave_override && $data->status == 'Rejected')
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                        data-id="{{ $data->leave_id }}">
                                                        Manage
                                                    </button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach


                        @endif
                    </tbody>

                    <tbody style="display: none;">
                        @if (count($allLeaveDeclined) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allLeaveDeclined as $leave)
                                @if ($leave->level == 3 && $leave->status === 'Rejected' && $leave->leave_override == \Auth::user()->id)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        {{-- <td></td> --}}
                                        <td class="d-flex justify-content-center">
                                            <div
                                                class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2">
                                                Declined
                                            </div>
                                        </td>

                                        <td nowrap="nowrap"> <a data-bs-toggle="modal"
                                                data-bs-target="#pendingLeavesDetails">{{ $leave->leaveType?->title }}</a>
                                        </td>

                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($leave?->start_date)->format('d-M-y') }} -
                                            {{ \Carbon\Carbon::parse($leave?->end_date)->format('d-M-y') }}
                                        </td>

                                        <td>{{ $leave?->total_leave_days }} </td>
                                        <td>{{ $leave->employees?->name }}</td>
                                        <td>
                                            @php
                                                $airport_name = DB::table('airports')
                                                    ->where('id', $leave->employees->user->airport_id)
                                                    ->first();

                                                if ($airport_name) {
                                                    echo $airport_name->iata_code; // Assuming 'iata_code' is the field you want to display
                                                } else {
                                                    echo 'N/A';
                                                }

                                            @endphp
                                        </td>
                                        <td>
                                            <a href="uploads/leave-attachment/{{ $leave?->leave_attachment }}"
                                                download="{{ $leave?->leave_attachment }}">
                                                <i class="fa fa-download">
                                                    <img src="uploads/leave-attachment/{{ $leave?->leave_attachment }}"
                                                        alt="">
                                                </i>
                                            </a>
                                        </td>

                                        <td nowrap="nowrap">
                                            {{ $leave->leave_reason }}
                                        </td>
                                        <td nowrap="nowrap">

                                        </td>
                                        <td nowrap="nowrap">
                                            {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                        </td>

                                        <td class="Action">
                                            @if ($leave->level == 3 && $leave->status === 'Rejected' && $leave->leave_override == \Auth::user()->id)
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button"
                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                        data-id="{{ $leave->id }}">Manage</button>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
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
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="data-table table-responsive">
                                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">

                            <div class="data-table table-responsive">
                                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                        @if ($voidLeave->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($voidLeave as $leave)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                            data-leave-id="{{ $leave->id }}">
                                            See Approval
                                        </div>
                                    </td>
                                    <td class="d-flex justify-content-center">
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px">
                                            Cancelled</div>
                                    </td>
                                    <td>{{ $leave->leaveType?->title }}</a>
                                    </td>
                                    <td nowrap="nowrap">
                                        {{ \Carbon\Carbon::parse($leave?->start_date)->format('d-M-y') }} -
                                        {{ \Carbon\Carbon::parse($leave?->end_date)->format('d-M-y') }}
                                    </td>
                                    <td>{{ $leave?->total_leave_days }} </td>
                                    <td>{{ $leave->employees?->name }}</td>
                                    <td>
                                        @php
                                            $airport_name = DB::table('airports')
                                                ->where('id', $leave->employees->user->airport_id)
                                                ->first();
                                            if ($airport_name) {
                                                echo $airport_name->iata_code; // Assuming 'iata_code' is the field you want to display
                                            } else {
                                                echo 'N/A';
                                            }
                                        @endphp
                                    </td>
                                    <td>
                                        <a href="uploads/leave-attachment/{{ $leave?->leave_attachment }}"
                                            download="{{ $leave?->leave_attachment }}">
                                            <i class="fa fa-download">
                                                <img src="uploads/leave-attachment/{{ $leave?->leave_attachment }}"
                                                    alt="">
                                            </i>
                                        </a>
                                    </td>

                                    <td nowrap="nowrap">
                                        {{ $leave->leave_reason }}
                                    </td>
                                    <td nowrap="nowrap">
                                        Cancelled By Employee,
                                        {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                    </td>
                                    <td nowrap="nowrap">
                                        {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="modal fade" id="voidLeavesDetails" tabindex="-1" role="dialog"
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
                                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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
                <table class="table table-bordered table-hover border-dark mt-0 align-middle">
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


                        @if (count($allApprovedLeave) == 0)
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php $i = 1; @endphp
                            @foreach ($allApprovedLeave as $data)
                                @php
                                    $userleavestatus = App\Models\ReviewRequired::where('leave_id', $data->id)->first();
                                @endphp
                                @php
                                    $currentApproval = App\Models\LeaveApproval::where(
                                        'leave_approved_by',
                                        \Auth::user()->id,
                                    )->first();
                                    $final_approver = App\Models\LeaveApproval::where(
                                        'final_approver',
                                        \Auth::user()->id,
                                    )->first();
                                    $leave_override = App\Models\LeaveApproval::where(
                                        'leave_override',
                                        \Auth::user()->id,
                                    )->first();
                                @endphp

                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                            data-bs-toggle="modal" data-bs-target="#userApprovalDetails"
                                            data-leave-id="{{ $data->leave_id }}">
                                            See Approval
                                        </div>
                                    </td>
                                    <td>



                                        @if ($data->status == 'Pending' && $data->leave->status == 'Pending')
                                            <div class="label-warning-ActStaff text-light rounded w-75px"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                {{ $data->status }}
                                            </div>
                                        @elseif($data->status == 'Approved' && $data->leave->status == 'Approved')
                                            <div class="greenBtn text-light text-center rounded w-75px"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                Approved </div>
                                        @elseif($data->status == 'Approved' && $data->leave->status == 'Pending')
                                            <div class="greenBtn text-light text-center rounded w-75px"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                Approved </div>
                                        @elseif($data->status == 'Cancelled' && $data->leave->status == 'Cancelled')
                                            <div class="bg-dark bg-opacity-50 text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                cancel
                                            </div>
                                        @elseif($data->status == 'Pending' && $data->leave->status == 'Rejected')
                                            <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                Declined
                                            </div>
                                        @elseif($data->status == 'Rejected' && $data->leave->status == 'Pending')
                                            <div class="action-btn bg-danger text-light rounded w-75px fs-8"
                                                data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}">
                                                Declined
                                            </div>
                                        @elseif($data->leave->status== 'review-required')
                                            <!-- The "Review Required" link -->
                                            <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                data-leave-id="{{ $data->leave_id }}"
                                                class="bg-info text-light px-2 rounded text-nowrap"
                                                style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                Review Required
                                            </a>
                                        @endif
                                    </td>
                                    <td nowrap="nowrap">
                                        <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails">
                                            {{ App\Models\HRM\LeaveType::where('id', $data->leave->leave_type_id)->first()->title ?? 'N/A' }}
                                        </a>
                                    </td>
                                    <td nowrap="nowrap">
                                        {{ \Carbon\Carbon::parse($data->leave?->start_date)->format('d-M-y') }} -
                                        {{ \Carbon\Carbon::parse($data->leave?->end_date)->format('d-M-y') }}
                                    </td>
                                    <td>{{ $data->leave?->total_leave_days ?? 'N/A' }}</td>
                                    @php
                                        $username = App\Models\HRM\Employee::find($data->leave->employee_id)->name;
                                    @endphp
                                    <td>{{ $username ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $airport_name = DB::table('airports')
                                                ->where('id', $data->user->airport_id)
                                                ->first();
                                            echo $airport_name->iata_code ?? 'N/A';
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
                                    <td nowrap="nowrap">
                                        {{ $data->leave?->leave_reason ?? 'N/A' }}
                                    </td>
                                    <td nowrap="nowrap">
                                        {{ \Carbon\Carbon::parse($data->leave?->updated_at)->format('d-M-y') }}
                                    </td>
                                    {{-- <td class="Action">

                                        <div class="btn-group btn-group-sx" role="group"
                                            aria-label="Basic example">
                                            <button type="button"
                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                data-id="{{ $data->leave->leave_id }}">
                                                Manage
                                            </button>
                                        </div>

                                    </td> --}}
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
    document.addEventListener('DOMContentLoaded', function() {
        $('#manageaction').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var leaveId = button.data('id');

            $.ajax({
                url: '/leave/' + leaveId + '/get-action-data',
                method: 'GET',
                success: function(data) {
                    $('#employee-name').text(data.employee.name || '');
                    $('#leave-type').text(data.leavetype.title || '');
                    $('#applied-on').text(formatDate(data.leave.applied_on));
                    $('#start-date').text(formatDate(data.leave.start_date));
                    $('#end-date').text(formatDate(data.leave.end_date));
                    $('#leave-reason').text(data.leave.leave_reason || '');
                    $('#leave-status').text(data.leave.status || '');
                    $('#leave-id').val(data.leave.id);
                },
                error: function(error) {
                    console.log(error);
                }
            });
        });

        // $('#approve-btn').on('click', function() {
        //     submitForm('Approved');
        // });

        // $('#reject-btn').on('click', function() {
        //     submitForm('Rejected');
        // });

        // $('#change-btn').on('click', function() {
        //     $('#leave-details').toggle();
        //     $('#change-reason-container').toggle();
        // });

        // $('#save-change-btn').on('click', function() {
        //     var newLeaveReason = $('#remark').val();
        //     $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
        //     $('input[name="remark"]').val(
        //         newLeaveReason); // Set the new leave reason in the hidden input
        //     $('#leave-action-form').submit();
        // });

        // function submitForm(status) {
        //     $('<input>').attr({
        //         type: 'hidden',
        //         name: 'status',
        //         value: status
        //     }).appendTo('#leave-action-form');
        //     $('#leave-action-form').submit();
        // }

        // function submitForm(status) {
        //     var leaveId = $('#leave-id').val();
        //     var formData = {
        //         leave_id: leaveId,
        //         status: status,
        //         _token: $('input[name="_token"]').val() // Include CSRF token
        //     };

        //     $.ajax({
        //         url: '/leave/changeaction',
        //         method: 'POST',
        //         data: formData,
        //         success: function(response) {
        //             if (response) {
        //                 $('#manageaction').modal('hide');
        //                 setTimeout(function() {
        //                     window.location.reload();
        //                 }, 2000);
        //                 // alert(response.message); // Show a success message
        //             }
        //         },
        //         error: function(error) {
        //             // console.log(error);
        //             alert('An error occurred. Please try again.'); // Show an error message
        //         }
        //     });
        // }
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

            function submitForm(status) {
                showLoading(); // Show loading indicator and disable buttons

                $.ajax({
                    url: '/leave/changeaction',
                    method: 'POST',
                    data: {
                        leave_id: $('#leave-id').val(),
                        status: status,
                        _token: $('input[name="_token"]').val() // Include CSRF token
                    },
                    success: function(response) {
                        $('#manageaction').modal('hide');
                        setTimeout(function() {
                            window.location.reload(); // Refresh page after a delay
                        }, 2000);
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
                submitForm('Rejected');
            });

            $('#change-btn').on('click', function() {
                $('#leave-details').toggle();
                $('#change-reason-container').toggle();
            });

            $('#save-change-btn').on('click', function() {
                var newLeaveReason = $('#remark').val();
                $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
                $('#changeStatus').val(
                    'changeStatus'); // Set the new leave reason in the hidden input
                submitForm('review-required'); // Submit form with "Changed" status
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
                                    'bg-info text-light px-2 rounded text-nowrap';
                            } else if (detail.status === 'Declined') {
                                statusClass =
                                    'action-btn bg-danger text-light rounded w-75px fs-8';
                            } else if (detail.status === 'Cancelled') {
                                statusClass =
                                    'bg-dark bg-opacity-50 text-light rounded w-75px fs-8';
                                statusText =
                                    'Cancelled'; // Show "Declined" instead of "Reject"
                            } else if (detail.status === 'Rejected') {
                                statusClass =
                                    'action-btn bg-danger text-light rounded w-75px fs-8';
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
                            } else if (detail.status === 'Cancelled') {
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
