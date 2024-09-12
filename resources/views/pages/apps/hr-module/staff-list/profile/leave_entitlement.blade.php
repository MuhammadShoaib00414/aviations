 <div class="card-body pt-2">
        <div class="row">
            <div class="col-xl-12">
                <div class="table-responsive">
                    <table class="table tableStandard" id="pc-dt-simple6">
                        <thead>
                            <tr>
                                <th class="px-4 py-1">{{ __('Year') }}</th>
                                <th class="px-4 py-1">{{ __('Entitlement (Days)') }}</th>
                                <th class="px-4 py-1">{{ __('Leave Type') }}</th>
                                <th class="px-4 py-1">{{ __('Panding (Days)') }}</th>
                                <th class="px-4 py-1">{{ __('Used (Days)') }}</th>
                                <th class="px-4 py-1">{{ __('Balance (Days)') }}</th>
                                <th class="px-4 py-1">{{ __('Leave Reason') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse(\Auth::user()->dateFormat($leave->created_at))->format('Y') }}
                                        </td>
                                        <td>{{ $leave->leaveType->days }}</td>
                                        <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}
                                        </td>

                                        @if ($leave->status == 'Approved')
                                            <td>0</td>
                                        @else
                                            <td>{{ $leave->total_leave_days }}</td>
                                        @endif

                                        @if ($leave->status == 'Approved')
                                            <td>{{ $leave->total_leave_days }}</td>
                                        @else
                                            <td>0</td>
                                        @endif

                                        <td>
                                            @if ($leave->status == 'Approved')
                                                {{ $leave->leaveType->days - $leave->total_leave_days }}
                                            @else
                                                {{ $leave->leaveType->days }}
                                            @endif
                                        </td>
                                        <td>{{ $leave->leave_reason }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
