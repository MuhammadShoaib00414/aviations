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

                                @if ($leaves->isEmpty())
                                    <tr>
                                        <td colspan="12" class="text-center">No records found</td>
                                    </tr>
                                @else
                                    @php
                                        $i = 1;
                                    @endphp
                                    @foreach ($leaves as $leave)
                                        @if ($leave->status != 'Approved')
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                {{-- <td></td> --}}

                                                <td class="d-flex justify-content-center">
                                                    @if ($leave->status == 'Pending')
                                                        <div
                                                            class="label-warning-ActStaff text-light text-center rounded w-75px"  data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $leave->id }}">
                                                            {{ $leave->status }}
                                                        </div>
                                                    @elseif($leave->status == 'review-required')
                                                        <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $leave->id }}"
                                                            class="bg-info text-light px-2 rounded text-nowrap"
                                                            style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                            Review Required
                                                        </a>
                                                    @elseif($leave->status == 'Approved')
                                                        <div class="greenBtn text-light text-center rounded w-75px"  data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                        data-leave-id="{{ $leave->id }}">
                                                            {{ $leave->status }}
                                                        </div>
                                                    @elseif($leave->status == 'Reject')
                                                        <div
                                                            class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"  data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                                            data-leave-id="{{ $leave->id }}">
                                                            {{ $leave->status }}
                                                        </div>
                                                    @endif
                                                </td>

                                                <td nowrap="nowrap"> <a >{{ $leave->leaveType?->title }}</a>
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
                                                    {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                                </td>
                                                <td class="Action">
                                                    {{-- {{ $leave}} --}}
                                                    {{-- @if ($leave->level != 1 && $leave->leave_approved_by != \Auth::user()->id) --}}
                                                    @if ($leave->created_by != \Auth::user()->id)
                                                        <div class="btn-group btn-group-sx" role="group"
                                                            aria-label="Basic example">

                                                            <button type="button"
                                                                class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                                data-bs-toggle="modal" data-bs-target="#manageaction"
                                                                data-id="{{ $leave->leave_id }}">Manage</button>

                                                        </div>
                                                        {{-- @endif --}}
                                                    @endif
                                                    <span>
                                                        {{-- @if ($leave->status != 'Approved')
                                                            @can('Edit Leave')
                                                                <div class="btn-group btn-group-sx" role="group"
                                                                    aria-label="Basic example">
                                                                    <button type="button" class="editBtn rounded-start"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#editPositionModal"
                                                                        data-id="{{ $leave->id }}">Edit</button>

                                                                </div>
                                                            @endcan
                                                        @endif --}}
                                                        {{-- @can('Delete Leave')

                                                            @if ($leave->status != 'Approved')
                                                                <div class="action-btn bg-danger ms-2">
                                                                    {!! Form::open([
                                                                        'method' => 'DELETE',
                                                                        'url' => ['hr.leave.destroy', $leave->id],
                                                                        'id' => 'delete-form-' . $leave->id,
                                                                    ]) !!}
                                                                    <button type="button"
                                                                        class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#confirmDeleteModal" data-form-id="17"
                                                                        data-bs-original-title="Delete"
                                                                        aria-label="Delete">Delete</button>
                                                                    </form>
                                                                </div>
                                                            @endif
                                                        @endcan --}}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endif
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
                                        <label for="remark">{{ __('New Leave Reason') }}</label>
                                        <input type="hidden" name="changeStatus" id="changeStatus"
                                            value="changeStatus">
                                        <textarea id="remark" name="remark" class="form-control" rows="4"></textarea>
                                        <button type="button" class="submitButton h-25px"
                                            id="save-change-btn">Save</button>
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


        {{-- <div class="modal fade" id="pendingLeavesDetails" tabindex="-1" role="dialog"
            aria-labelledby="toddlersLabel" aria-hidden="true">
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
        </div> --}}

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
                            <table
                                class="table tableStandard table-bordered table-hover border-dark mt-0 align-middle">
                                <thead class="text-center">
                                    <tr>
                                        <th class="align-middle px-5">No</th>
                                        <th class="align-middle px-5" nowrap="nowrap">Pending With</th>
                                        {{-- <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Position</th> --}}
                                        <th class="align-middle px-5">Message</th>
                                        <th class="align-middle px-5" nowrap="nowrap">Reviewed at</th>
                                        <th class="align-middle px-5 text-nowrap">Status Notes</th>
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

        <div class="tab-pane fade" id="OverrideLeaves" role="tabpanel" aria-labelledby="flightsTab-tab">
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
                            <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($allLeaveOverride->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allLeaveOverride as $leave)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    {{-- <td></td> --}}
                                    <td class="d-flex justify-content-center">
                                        <div class="greenBtn text-light text-center rounded w-75px">
                                            {{ $leave->status }}</div>
                                    </td>
                                    <td nowrap="nowrap"> <a >{{ $leave->leaveType?->title }}</a>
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
                                        @if ($leave?->leave_attachment)
                                            <a href="uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                download="{{ $leave->leave_attachment }}">
                                                <i class="fa fa-download">
                                                    <img src="uploads/leave-attachment/{{ $leave->leave_attachment }}"
                                                        alt="Download Attachment">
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

                                    </td>
                                    <td nowrap="nowrap">
                                        {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                    </td>

                                    <td class="Action">
                                        @if ($leave->created_by == \Auth::user()->id && $leave->level == 3)
                                            <div class="btn-group btn-group-sx" role="group"
                                                aria-label="Basic example">
                                                <button type="button"
                                                    class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                    data-id="{{ $leave->leave_id }}">Manage</button>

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
                            {{-- <th class="align-middle px-5">Status</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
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
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allLeaveInline as $leave)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    {{-- <td></td> --}}
                                    <td class="d-flex justify-content-center">
                                        <div class="label-warning-ActStaff text-light rounded w-75px" >
                                            {{ $leave->status }}</div>
                                    </td>
                                    <td nowrap="nowrap"> <a  data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                        data-leave-id="{{ $leave->id }}">{{ $leave->leaveType?->title }}</a>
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
                                        @if ($leave->created_by != \Auth::user()->id)
                                            <div class="btn-group btn-group-sx" role="group"
                                                aria-label="Basic example">
                                                <button type="button"
                                                    class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                    data-id="{{ $leave->leave_id }}">Manage</button>

                                            </div>
                                        @endif
                                    </td>
                                </tr>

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
                        @if ($allApprovedLeave->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allApprovedLeave as $leave)
                                @if ($leave->status == 'Approved')
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        {{-- <td></td> --}}
                                        <td class="d-flex justify-content-center">
                                            @if ($leave->status == 'Approved')
                                                <div class="greenBtn text-light text-center rounded w-75px">
                                                    {{ $leave->status }}</div>
                                            @elseif($leave->status == 'Cancelled')
                                                <div class="bg-danger text-light rounded w-75px">{{ $leave->status }}
                                                </div>
                                            @else
                                                <div class="label-warning-ActStaff text-light rounded w-75px">
                                                    {{ $leave->status }}</div>
                                            @endif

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
                                            {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                        </td>
                                        <td class="Action" style="display: none">

                                            @if ($leave->created_by != \Auth::user()->id)
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">

                                                    <button type="button"
                                                        class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                        data-bs-toggle="modal" data-bs-target="#manageaction"
                                                        data-id="{{ $leave->leave_id }}">Manage</button>

                                                </div>
                                            @endif

                                            {{-- @can('Edit Leave')
                                                    <div class="btn-group btn-group-sx" role="group"
                                                        aria-label="Basic example">
                                                        <button type="button" class="editBtn rounded-start"
                                                            data-bs-toggle="modal" data-bs-target="#editPositionModal"
                                                            data-id="{{ $leave->id }}">Edit</button>

                                                    </div>
                                                @endcan --}}

                                            {{-- @can('Delete Leave')
                                                    @if (\Auth::user()->type != 'employee')
                                                        <div class="action-btn bg-danger ms-2">
                                                            {!! Form::open([
                                                                'method' => 'DELETE',
                                                                'url' => ['hr.leave.destroy', $leave->id],
                                                                'id' => 'delete-form-' . $leave->id,
                                                            ]) !!}
                                                            <button type="button"
                                                                class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#confirmDeleteModal" data-form-id="17"
                                                                data-bs-original-title="Delete"
                                                                aria-label="Delete">Delete</button>
                                                            </form>
                                                        </div>
                                                    @endif
                                                @endcan --}}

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
                            {{-- <th class="align-middle px-5">Status</th> --}}
                            <th class="align-middle px-5" nowrap="nowrap">Application Status</th>
                            <th class="align-middle px-5">Requests</th>
                            <th class="align-middle px-5">Period</th>
                            <th class="align-middle px-5">Days</th>
                            <th class="align-middle px-5">Employee</th>
                            <th class="align-middle px-5">Station</th>
                            <th class="align-middle px-5">Document</th>
                            <th class="align-middle px-5">Reasons</th>
                            <th class="align-middle px-5" nowrap="nowrap">Status Notes</th>
                            <th class="align-middle px-5" nowrap="nowrap">Last Updated </th>
                            <th class="align-middle px-5">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if ($allLeaveDeclined->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allLeaveDeclined as $leave)
                                @if ($leave->level == 3 && $leave->status === 'Reject' && $leave->leave_override == \Auth::user()->id)
                                    {{ $leave->Reject }}
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        {{-- <td></td> --}}
                                        <td class="d-flex justify-content-center">
                                            <div
                                                class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2">
                                                {{ $leave->status }}</div>
                                        </td>
                                        {{-- <td class="d-flex justify-content-center">
                                            @if ($leave->status == 'Approved')
                                                <div class="label-warning-PlnStaff  text-light rounded w-75px">
                                                    {{ $leave->status }}</div>
                                            @elseif($leave->status == 'Cancelled')
                                                <div class="bg-danger text-light rounded w-75px">{{ $leave->status }}
                                                </div>
                                            @else
                                                <div class="label-warning-ActStaff text-light rounded w-75px">
                                                    {{ $leave->status }}</div>
                                            @endif

                                        </td> --}}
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
                                            @if ($leave->level == 3 && $leave->status === 'Reject' && $leave->leave_override == \Auth::user()->id)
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
                                    {{-- <td></td> --}}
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
                            {{-- <th class="align-middle px-5">Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @if ($allLeave->isEmpty())
                            <tr>
                                <td colspan="12" class="text-center">No records found</td>
                            </tr>
                        @else
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($allLeave as $leave)
                                {{-- @dd($leaves) --}}
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    {{-- <td></td> --}}
                                    <td class="d-flex justify-content-center">
                                        @if ($leave->status == 'Approved')
                                            <div class="greenBtn text-light text-center rounded w-75px">
                                                {{ $leave->status }}</div>
                                        @elseif($leave->status == 'Cancelled')
                                            <div class="bg-danger text-light rounded w-75px">{{ $leave->status }}
                                            </div>
                                        @elseif($leave->status == 'review-required')
                                            <a data-bs-toggle="modal" data-bs-target="#pendingLeavesDetails"
                                        data-leave-id="{{ $leave->id }}"
                                                class="text-light rounded bg-info text-light rounded px-2 fs-8"
                                                style="padding-top: 0.05rem; padding-bottom:0.05rem">
                                                Review Required
                                            </a>
                                        @else
                                            <div class="label-warning-ActStaff text-light rounded w-75px">
                                                {{ $leave->status }}</div>
                                        @endif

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
                                        {{ \Carbon\Carbon::parse($leave->updated_at)->format('d-M-y') }}
                                    </td>

                                    <td class="Action" style="display: none">

                                        @if ($leave->created_by != \Auth::user()->id)
                                            <div class="btn-group btn-group-sx" role="group"
                                                aria-label="Basic example">

                                                <button type="button"
                                                    class="greenBtn rounded-start px-1 pb-1-1 fs-7 rounded-end"
                                                    data-bs-toggle="modal" data-bs-target="#manageaction"
                                                    data-id="{{ $leave->leave_id }}">Manage</button>

                                            </div>
                                        @endif
                                        <span>
                                            @can('Edit Leave')
                                                <div class="btn-group btn-group-sx" role="group"
                                                    aria-label="Basic example">
                                                    <button type="button" class="editBtn rounded-start"
                                                        data-bs-toggle="modal" data-bs-target="#editPositionModal"
                                                        data-id="{{ $leave->id }}">Edit</button>

                                                </div>
                                            @endcan

                                            @can('Delete Leave')
                                                @if (\Auth::user()->type != 'employee')
                                                    <div class="action-btn bg-danger ms-2">
                                                        {!! Form::open([
                                                            'method' => 'DELETE',
                                                            'url' => ['hr.leave.destroy', $leave->id],
                                                            'id' => 'delete-form-' . $leave->id,
                                                        ]) !!}
                                                        <button type="button"
                                                            class="align-items-center bs-pass-para deleteBtn text-white rounded-end ps-1 pe-2"
                                                            data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                                            data-form-id="17" data-bs-original-title="Delete"
                                                            aria-label="Delete">Delete</button>
                                                        </form>
                                                    </div>
                                                @endif
                                            @endcan
                                        </span>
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

        $('#approve-btn').on('click', function() {
            submitForm('Approved');
        });

        $('#reject-btn').on('click', function() {
            submitForm('Reject');
        });

        $('#change-btn').on('click', function() {
            $('#leave-details').toggle();
            $('#change-reason-container').toggle();
        });

        $('#save-change-btn').on('click', function() {
            var newLeaveReason = $('#remark').val();
            $('#leave-reason').text(newLeaveReason); // Update the leave reason in the table
            $('input[name="remark"]').val(
                newLeaveReason); // Set the new leave reason in the hidden input
            $('#leave-action-form').submit();
        });

        function submitForm(status) {
            $('<input>').attr({
                type: 'hidden',
                name: 'status',
                value: status
            }).appendTo('#leave-action-form');
            $('#leave-action-form').submit();
        }

        function submitForm(status) {
            var leaveId = $('#leave-id').val();
            var formData = {
                leave_id: leaveId,
                status: status,
                _token: $('input[name="_token"]').val() // Include CSRF token
            };

            $.ajax({
                url: '/leave/changeaction',
                method: 'POST',
                data: formData,
                success: function(response) {
                    if (response) {
                        $('#manageaction').modal('hide');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                        // alert(response.message); // Show a success message
                    }
                },
                error: function(error) {
                    // console.log(error);
                    alert('An error occurred. Please try again.'); // Show an error message
                }
            });
        }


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

            $.ajax({
                url: '/hr/leave-management/details/' + leaveId,
                method: 'GET',
                success: function(response) {
                    if (response.leaveDetails) {
                        var tbody = $('#leaveDetailsTableBody');
                        tbody.empty(); // Clear existing rows

                        response.leaveDetails.forEach(function(detail, index) {
                            var row = '<tr>' +
                                '<td>' + (index + 1) + '</td>' +
                                '<td>' + detail.pending_with + '</td>' +
                                // '<td>' + (detail.station ? detail.station : '-') + '</td>' +
                                // '<td nowrap="nowrap">' + (detail.position ? detail.position : '-') + '</td>' +
                                '<td>' + detail.message + '</td>' +
                                '<td>' + detail.reviewed_at + '</td>' +
                                '<td>' + detail.notes + '</td>' +
                                '</tr>';
                            tbody.append(row);
                        });

                        modal.find('.modal-title').text(response.user_name + ' | ' +
                            response.leave_type + ' | Period: ' + response.start_date +
                            ' - ' + response.end_date);
                    } else {
                        alert('Failed to load leave details.');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Failed to load leave details.');
                }
            });
        });
    });
</script>
