@extends('layouts.admin')

@section('page-title')
    {{ __('Leave Application Hierarchy') }}
@endsection
@section('breadcrumb')
    <ul class="breadcrumb">
        <div class=" d-flex align-items-start mt-2">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="{{ route('dashboard') }}">{{ __('Home') }}</a></li>
                    <li><a href="#" class="secondStep" style="width:300px">{{ __('Leave Application Hierarchy') }}</a></li>
                </ul>
            </div>
        </div>
    </ul>
@endsection
{{--
@section('action-button')
    <a href="{{ route('leave.export') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
        data-bs-original-title="{{ __('Export') }}">
        <i class="ti ti-file-export"></i>
    </a>

    <a href="{{ route('leave.calender') }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip"
        data-bs-original-title="{{ __('Calendar View') }}">
        <i class="ti ti-calendar"></i>
    </a>

    @can('Create Leave')
        <a href="#" data-url="{{ route('leave.create') }}" data-ajax-popup="true"
            data-title="{{ __('Create New Leave') }}" data-size="lg" data-bs-toggle="tooltip" title=""
            class="btn btn-sm btn-primary" data-bs-original-title="{{ __('Create') }}">
            <i class="ti ti-plus"></i>
        </a>
    @endcan
@endsection --}}
@section('content')
    <div class="row">

        <div class="col-xl-12">
            <div class="card">
                <div class="card-header card-body table-border-style">
                    {{-- <h5> </h5> --}}
                    <div class="table-responsive ">
                        <table class="table tableStandard" id="pc-dt-simple">
                            <thead>
                                <tr>
                                    <th class="px-4 py-1">{{ __('No') }}</td>
                                    @if (\Auth::user()->type != 'employee')
                                        <th class="px-4 py-1">{{ __('Employee') }}</th>
                                    @endif
                                    <th class="px-4 py-1">{{ __('Position') }}</th>
                                    <th class="px-4 py-1">{{ __('Department') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Approve By') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Approve By') }}</th>
                                    <th class="px-4 py-1">{{ __('Final Approver') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Override') }}</th>
                                    <th class="px-4 py-1">{{ __('Last Update') }}</th>

                                    <th class="px-4 py-1" width="200px">{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($leaves as $leave)
                                    <tr>
                                        <td>{{ $i++ }}</td>

                                        @if (\Auth::user()->type != 'employee')
                                            <td>{{ !empty($leave->employee_id) ? $leave->employees?->name : '' }}
                                            </td>
                                        @endif
                                        <td>
                                            {{ $leave->employee ? $leave->employee->designation?->name : 'empty' }}
                                        </td>
                                        <td>
                                            {{ $leave->employee ? $leave->employee->department?->name : 'empty' }}
                                        </td>
                                        {{-- @if (!empty($leave->approvals))
                                            @foreach ($leave->approvals as $approval)

                                                @if ($approval->level === 'second')
                                                    <td>
                                                        {{ !empty($approval->approver) ? \App\Models\Designation::where('id', $approval->approver->designation_id)->value('name') : 'empty' }}
                                                    </td>
                                                @endif
                                                @if ($approval->level === 'third')
                                                    <td>
                                                        {{ !empty($approval->approver) ? \App\Models\Designation::where('id', $approval->approver->designation_id)->value('name') : 'empty' }}

                                                    </td>
                                                @endif
                                                @if ($approval->level === 'fourth')
                                                    <td>
                                                        {{ !empty($approval->approver) ? \App\Models\Designation::where('id', $approval->approver->designation_id)->value('name') : 'empty' }}
                                                    </td>
                                                @endif
                                            @endforeach

                                        @endif --}}
                                        @if (!empty($leave->approvals))
                                            @php
                                                $levels = ['first', 'second', 'third', 'fourth'];
                                            @endphp

                                            @foreach ($levels as $level)
                                                @php
                                                    $approval = $leave->approvals->firstWhere('level', $level);
                                                @endphp

                                                <td>
                                                    @if ($approval && !empty($approval->approver))
                                                        {{ \App\Models\Designation::where('id', $approval->approver->designation_id)->value('name') ?? 'empty' }}
                                                    @else
                                                        empty
                                                    @endif
                                                </td>
                                            @endforeach
                                        @endif


                                        {{-- <td>{{ \Auth::user()->dateFormat($leave->applied_on) }}</td> --}}
                                        <td>{{ \Auth::user()->dateFormat($leave->start_date) }}</td>
                                        {{-- <td>{{ \Auth::user()->dateFormat($leave->end_date) }}</td> --}}

                                        {{-- <td>{{ $leave->total_leave_days }}</td> --}}
                                        {{-- <td>{{ $leave->leave_reason }}</td> --}}
                                        {{-- <td>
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
                                        </td> --}}

                                        <td class="Action">

                                            <span>
                                                @if (\Auth::user()->type != 'employee')
                                                    {{-- <div class="action-btn bg-success ms-2">
                                                        <a href="#" class="mx-3 btn btn-sm  align-items-center"
                                                            data-size="lg"
                                                            data-url="{{ URL::to('leave/' . $leave->id . '/action') }}"
                                                            data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip"
                                                            title="" data-title="{{ __('Leave Action') }}"
                                                            data-bs-original-title="{{ __('Manage Leave') }}">
                                                            <i class="ti ti-caret-right text-white"></i>
                                                        </a>
                                                    </div> --}}
                                                    <div class="btn-group btn-group-sx p-0" role="group"
                                                    aria-label="Basic example">
                                                    @can('Edit Leave')
                                                        <div class="editBtn text-white rounded-start px-1">
                                                            <a href="#" class="editBtn text-white rounded-start"
                                                                data-size="lg"
                                                                data-url="{{ URL::to('leave/' . $leave->id . '/edit') }}"
                                                                data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip"
                                                                title="" data-title="{{ __('Edit Leave') }}"
                                                                data-bs-original-title="{{ __('Edit') }}">Edit
                                                            </a>
                                                        </div>
                                                    @endcan
                                                    @can('Delete Leave')
                                                        @if (\Auth::user()->type != 'employee')
                                                            <div class=" deleteBtn text-white rounded-end">
                                                                {!! Form::open([
                                                                    'method' => 'DELETE',
                                                                    'route' => ['leave.destroy', $leave->id],
                                                                    'id' => 'delete-form-' . $leave->id,
                                                                ]) !!}
                                                                <a href="#"
                                                                class="align-items-center bs-pass-para deleteBtn text-white rounded-end px-1 pb-1-1"
                                                                data-bs-toggle="tooltip" title=""
                                                                data-bs-original-title="Delete"
                                                                aria-label="Delete">Delete</a>
                                                                </form>
                                                            </div>
                                                        @endif
                                                    @endcan
                                                    </div>
                                                @else
                                                    <div class="action-btn bg-success ms-2">
                                                        <a href="#" class="mx-3 btn btn-sm  align-items-center"
                                                            data-size="lg"
                                                            data-url="{{ URL::to('leave/' . $leave->id . '/action') }}"
                                                            data-ajax-popup="true" data-size="md" data-bs-toggle="tooltip"
                                                            title="" data-title="{{ __('Leave Action') }}"
                                                            data-bs-original-title="{{ __('Manage Leave') }}">
                                                            <i class="ti ti-caret-right text-white"></i>
                                                        </a>
                                                    </div>
                                                @endif

                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('script-page')
    <script>
        $(document).on('change', '#employee_id', function() {
            var employee_id = $(this).val();

            $.ajax({
                url: '{{ route('leave.jsoncount') }}',
                type: 'POST',
                data: {
                    "employee_id": employee_id,
                    "_token": "{{ csrf_token() }}",
                },
                success: function(data) {
                    var oldval = $('#leave_type_id').val();
                    $('#leave_type_id').empty();
                    $('#leave_type_id').append(
                        '<option value="">{{ __('Select Leave Type') }}</option>');

                    $.each(data, function(key, value) {

                        if (value.total_leave == value.days) {
                            $('#leave_type_id').append('<option value="' + value.id +
                                '" disabled>' + value.title + '&nbsp(' + value.total_leave +
                                '/' + value.days + ')</option>');
                        } else {
                            $('#leave_type_id').append('<option value="' + value.id + '">' +
                                value.title + '&nbsp(' + value.total_leave + '/' + value
                                .days + ')</option>');
                        }
                        if (oldval) {
                            if (oldval == value.id) {
                                $("#leave_type_id option[value=" + oldval + "]").attr(
                                    "selected", "selected");
                            }
                        }
                    });
                }
            });
        });
    </script>
@endpush
