    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Request') }}</h5>

    </div> --}}

    @php

        // if (Auth::user()->type == 'employee') {
        //     $employees = Employee::where('user_id', '=', \Auth::user()->id)->first();
        // } else {
        //     $employees = Employee::where('created_by', '=', \Auth::user()->id)
        //         ->get()
        //         ->pluck('name', 'id');
        // }
        $leavetypes = \App\Models\HRM\LeaveType::get();
        // $leavetypes_days = LeaveType::where('created_by', '=', \Auth::user()->creatorId())->get();
    @endphp

    <div class="card-body pt-2">
        <div class="row ">
            <div class="col ">

                <button data-url="" data-title="{{ __('Apply for Leave') }}" data-size="lg" data-bs-toggle="modal"
                    data-bs-target="#applyLeave" class="submitButton" data-bs-toggle="tooltip"
                    data-bs-original-title="{{ __('Apply for Leave') }}" style="width: 10rem">
                    {{-- <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span> --}}
                    Apply For Leave
                </button>
            </div>
            <div class="col">
                <div class="d-flex justify-content-end">
                    <a href="{{ route('hr.employee.export') }}" data-bs-toggle="tooltip" data-bs-placement="top"
                        data-bs-original-title="{{ __('Export') }}" class="btn btn-sm btn-primary">
                        <i class="ti ti-file-export"></i> Export Report
                    </a>

                    <a href="#" data-url="{{ route('hr.employee.file.import') }}" data-ajax-popup="true"
                        data-title="{{ __('Import  Employee CSV File') }}" data-bs-toggle="tooltip" title=""
                        class="btn btn-sm btn-primary ms-2" data-bs-original-title="{{ __('Import') }}">
                        <i class="ti ti-file"></i> Import Report
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">

                <div class="card-header card-body table-border-style">
                    {{-- <h5></h5> --}}
                    <div class="table-responsive">
                        <table class="table tableStandard" id="pc-dt-simple6">
                            <thead>
                                <tr>
                                    <th class="px-4 py-1">{{ __('Year') }}</th>
                                    <th class="px-4 py-1">{{ __('Entitlement (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Type') }}</th>
                                    <th class="px-4 py-1">{{ __('Pending (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Used (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Balance (Days)') }}</th>
                                    <th class="px-4 py-1">{{ __('Leave Reason)') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leaves as $leave)
                                    {{-- @if ($leave->status == 'Pending') --}}
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse(\Auth::user()->dateFormat($leave->created_at))->format('Y') }}
                                            </td>
                                            <td>{{ $leave->leaveType->days }}</td>
                                            <td>{{ !empty($leave->leave_type_id) ? $leave->leaveType->title : '' }}
                                            </td>
                                            <td>{{ $leave->total_leave_days }}</td>
                                            @if ($leave->status == 'Approved')
                                                <td>{{ $leave->total_leave_days }}</td>
                                            @else
                                                <td>0</td>
                                            @endif

                                            <td>
                                                @if($leave->status == 'Approved')
                                                    {{ $leave->leaveType->days - $leave->total_leave_days }}

                                                @else
                                                  {{ $leave->leaveType->days}}
                                                @endif
                                            </td>



                                            <td>{{ $leave->leave_reason }}</td>
                                        </tr>
                                    {{-- @endif --}}
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <style>
                .p-20 {
                    padding: 8px 5px !important;
                }
            </style>

            {{ Form::open(['url' => 'hr/leave-management', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
            <div class="modal-body">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-ligh" id="editEmailGroupLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Apply for Leave
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-md-12">
                                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                                <input type="hidden" name="designation_id" value="{{$userDetail->designation_id}}">
                                <div class="form-group">
                                    {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                                    <select name="leave_type_id" id="leave_type_id" class="form-control select">
                                        <option value="">{{ __('Select Leave Type') }}</option>
                                        @foreach ($leavetypes as $leave)
                                            <option value="{{ $leave->id }}">{{ $leave->title }} (<p
                                                    class="float-right pr-5">
                                                    {{ $leave->days }}</p>)</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row pb-2">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group mb-0">
                                    {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label']) }}
                                    <input type="file" class="form-control" id="profile" name="profile" />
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
                                    <input type="text" id="total_days" class="form-control " readonly>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    {{ Form::label('Leave Reason', __('Leave Reason'), ['class' => 'col-form-label']) }}
                                    <textarea name="leave_reason" class="form-control" id="" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="submitButton submitButton-red"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <input type="submit" value="{{ __('Create') }}" class="submitButton">
                    </div>
                </div>

            </div>
            {{ Form::close() }}
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1);
            var day = now.getDate();
            if (month < 10) month = "0" + month;
            if (day < 10) day = "0" + day;
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);
        });
        $(document).ready(function() {
            setTimeout(() => {
                var employee_id = $('#employee_id').val();
                if (employee_id) {
                    $('#employee_id').trigger('change');
                }
            }, 100);
        });
        $(document).ready(function() {
            function calculateTotalDays() {
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();

                if (startDate && endDate) {
                    var start = new Date(startDate);
                    var end = new Date(endDate);
                    if (startDate > endDate) {
                        alert(
                            "The start date cannot be later than the end date. Please choose a valid date range."
                        );
                    } else {
                        // Optionally, you can add code here if the dates are valid (e.g., submit a form)
                        // alert("Dates are valid!");
                    }


                    if (!isNaN(start) && !isNaN(end)) {
                        var timeDiff = end - start;
                        var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
                            1; // Add 1 to include the end date in the count
                        $('#total_days').val(daysDiff);
                    } else {
                        $('#total_days').val('');
                    }
                } else {
                    $('#total_days').val('');
                }
            }

            $('#start_date, #end_date , #modal-body').click(function() {
                console.log('ds');
                calculateTotalDays();
            });
        });
    </script>
