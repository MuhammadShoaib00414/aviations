{{-- 
    <div class="card-header">
        <h5 class="mb-0">{{ __('My Leave Information') }}</h5>

    </div> --}}
    <div class="card-body">
        <div class="row">
            <div class="col-xl-12">

                <div class="card-header card-body table-border-style">
                    {{-- <h5></h5> --}}
                    <div class="table-responsive">
                        <table class="table tableStandard" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    @if (\Auth::user()->type != 'employee')
                                        <th class="px-4 py-1">{{ __('Employee') }}</th>
                                    @endif
                                    <th class="px-4 py-1">{{ __('Status') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Type') }}</th>
                                    <th class="px-4 py-1">{{ __('Total Days') }}</th>
                                    <th class="px-4 py-1">{{ __('Applied On') }}</th>
                                    <th class="px-4 py-1">{{ __('Start Date') }}</th>
                                    <th class="px-4 py-1">{{ __('End Date') }}</th>
                                    <th class="px-4 py-1">{{ __('Document') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Reason') }}</th>
                                    <th class="px-4 py-1">{{ __('Notes') }}</th>

                                    <th class="px-4 py-1">{{ __('Last Update') }}</th>
                                    <th class="px-4 py-1" width="200px">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    @if ($leave->status != 'Pending')
                                        <tr>
                                            @if (\Auth::user()->type != 'employee')
                                                <td>{{ !empty($leave->employee_id) ? $leave->employees->name : '' }}
                                                </td>
                                            @endif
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
                                            <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}
                                            <td>{{ $leave->total_leave_days }}</td>
                                            <td>{{ \Auth::user()->dateFormat($leave->applied_on) }}</td>
                                            <td>{{ \Auth::user()->dateFormat($leave->start_date) }}</td>
                                            <td>{{ \Auth::user()->dateFormat($leave->end_date) }}</td>
                                            <td> <span
                                                    class="mx-3 btn btn-sm  align-items-center badge bg-success  rounded status-badge3">
                                                    <i class="fa fa-download"></i></span> </td>
                                            <td>{{ $leave->leave_reason }}</td>
                                            <td>{{ $leave->remark }}</td>
                                            <td>{{ \Auth::user()->dateFormat($leave->updated_at) }}</td>


                                            <td class="Action">

                                                <span>
                                                    @if (\Auth::user()->type != 'employee')
                                                        <div class="action-btn bg-success ms-2">
                                                            <a href="#"
                                                                class="mx-3 btn btn-sm  align-items-center"
                                                                data-size="lg"
                                                                data-url="{{ URL::to('leave/' . $leave->id . '/action') }}"
                                                                data-ajax-popup="true" data-size="md"
                                                                data-bs-toggle="tooltip" title=""
                                                                data-title="{{ __('Leave Action') }}"
                                                                data-bs-original-title="{{ __('Manage Leave') }}">
                                                                <i class="ti ti-caret-right text-white"></i>
                                                            </a>
                                                        </div>
                                                        @can('Edit Leave')
                                                            <div class="action-btn bg-info ms-2">
                                                                <a href="#"
                                                                    class="mx-3 btn btn-sm  align-items-center"
                                                                    data-size="lg"
                                                                    data-url="{{ URL::to('leave/' . $leave->id . '/edit') }}"
                                                                    data-ajax-popup="true" data-size="md"
                                                                    data-bs-toggle="tooltip" title=""
                                                                    data-title="{{ __('Edit Leave') }}"
                                                                    data-bs-original-title="{{ __('Edit') }}">
                                                                    <i class="ti ti-pencil text-white"></i>
                                                                </a>
                                                            </div>
                                                        @endcan
                                                        @can('Delete Leave')
                                                            @if (\Auth::user()->type != 'employee')
                                                                <div class="action-btn bg-danger ms-2">
                                                                    {!! Form::open([
                                                                        'method' => 'DELETE',
                                                                        // 'route' => ['leave.destroy', $leave->id],
                                                                        'id' => 'delete-form-' . $leave->id,
                                                                    ]) !!}
                                                                    <a href="#"
                                                                        class="mx-3 btn btn-sm  align-items-center bs-pass-para"
                                                                        data-bs-toggle="tooltip" title=""
                                                                        data-bs-original-title="Delete"
                                                                        aria-label="Delete"><i
                                                                            class="ti ti-trash text-white text-white"></i></a>
                                                                    </form>
                                                                </div>
                                                            @endif
                                                        @endcan
                                                    @else
                                                        <div class="action-btn bg-success ms-2">
                                                            <a href="#"
                                                                class="mx-3 btn btn-sm  align-items-center"
                                                                data-size="lg"
                                                                data-url="{{ URL::to('leave/' . $leave->id . '/action') }}"
                                                                data-ajax-popup="true" data-size="md"
                                                                data-bs-toggle="tooltip" title=""
                                                                data-title="{{ __('Leave Action') }}"
                                                                data-bs-original-title="{{ __('Manage Leave') }}">
                                                                <i class="ti ti-caret-right text-white"></i>
                                                            </a>
                                                        </div>
                                                    @endif

                                                </span>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>

        </div>
    </div>

