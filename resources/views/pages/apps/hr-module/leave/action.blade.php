{{ Form::open(['url' => 'leave/changeaction', 'method' => 'post']) }}
<div class="modal-body">
    <div class="row">
        <div class="col-12">
            <table class="table modal-table" id="pc-dt-simple">
                <tr role="row">
                    <th>{{ __('Employee') }}</th>
                    <td>{{ !empty($employee->name) ? $employee->name : '' }}</td>
                </tr>
                <tr>
                    <th>{{ __('Leave Type ') }}</th>
                    <td>{{ !empty($leavetype->title) ? $leavetype->title : '' }}</td>
                </tr>
                <tr>
                    <th>{{ __('Appplied On') }}</th>
                    <td>{{ \Auth::user()->dateFormat($leave->applied_on) }}</td>
                </tr>
                <tr>
                    <th>{{ __('Start Date') }}</th>
                    <td>{{ \Auth::user()->dateFormat($leave->start_date) }}</td>
                </tr>
                <tr>
                    <th>{{ __('End Date') }}</th>
                    <td>{{ \Auth::user()->dateFormat($leave->end_date) }}</td>
                </tr>
                <tr>
                    <th>{{ __('Leave Reason') }}</th>
                    <td>{{ !empty($leave->leave_reason) ? $leave->leave_reason : '' }}</td>
                </tr>
                <tr>
                    <th>{{ __('Status') }}</th>
                    <td>{{ !empty($leave->status) ? $leave->status : '' }}</td>
                </tr>
                @if (!empty($leave->approvals))
                    @foreach ($leave->approvals as $approval)
                        <tr>
                            @if ($approval->level === 'first')
                                <th>{{ __('First Approval') }}</th>
                                <td>
                                    {{ !empty($approval->approver) ? $approval->approver->name : '' }}
                                <td>
                                    @if ($leave->status == 'Pending')
                                        <div class="badge bg-warning p-2 px-3 rounded status-badge5">
                                            {{ $leave->status }}</div>
                                    @elseif($leave->status == 'Approved')
                                        <div class="badge bg-success p-2 px-3 rounded status-badge5">
                                            {{ $leave->status }}</div>
                                    @elseif($leave->status == 'Reject')
                                        <div class="badge bg-danger p-2 px-3 rounded status-badge5">
                                            {{ $leave->status }}</div>
                                    @endif
                                </td>
                                </td>
                        </tr>
                    @endif
                    @if ($approval->level === 'second')
                        <tr>
                            <th>{{ __('Second Approval') }}</th>
                            <td>
                                {{ !empty($approval->approver) ? $approval->approver->name : '' }}
                            <td>
                                @if ($leave->status == 'Pending')
                                    <div class="badge bg-warning p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Approved')
                                    <div class="badge bg-success p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Reject')
                                    <div class="badge bg-danger p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @endif
                            </td>
                            </td>
                        </tr>
                    @endif
                    @if ($approval->level === 'third')
                        <tr>
                            <th>{{ __('Third Approval') }}</th>
                            <td>
                                {{ !empty($approval->approver) ? $approval->approver->name : '' }}
                            <td>
                                @if ($leave->status == 'Pending')
                                    <div class="badge bg-warning p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Approved')
                                    <div class="badge bg-success p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Reject')
                                    <div class="badge bg-danger p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @endif
                            </td>
                            </td>
                        </tr>
                    @endif
                    @if ($approval->level === 'fourth')
                        <tr>

                            <th>{{ __('Overrider Approval') }}</th>
                            <td>
                                {{ !empty($approval->approver) ? $approval->approver->name : '' }}
                            <td>
                                @if ($leave->status == 'Pending')
                                    <div class="badge bg-warning p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Approved')
                                    <div class="badge bg-success p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @elseif($leave->status == 'Reject')
                                    <div class="badge bg-danger p-2 px-3 rounded status-badge5">
                                        {{ $leave->status }}</div>
                                @endif
                            </td>
                            </td>
                        </tr>
                    @endif
                @endforeach
                @endif
                <input type="hidden" value="{{ $leave->id }}" name="leave_id">
            </table>
        </div>
    </div>
</div>

@if (Auth::user()->type == 'company' || Auth::user()->type == 'hr')
    <div class="modal-footer">
        <input type="submit" value="{{ __('Approved') }}" class="btn btn-success rounded" name="status">
        <input type="submit" value="{{ __('Reject') }}" class="btn btn-danger rounded" name="status">
    </div>
@endif

{{ Form::close() }}
