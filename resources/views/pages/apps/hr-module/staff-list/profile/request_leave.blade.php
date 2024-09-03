    {{-- <div class="card-header">
        <h5 class="mb-0">{{ __('Leave Request') }}</h5>

    </div> --}}
    @push("styles")
        <style>
            .p-20 {
                padding: 8px 5px !important;
            }
        </style>
    @endpush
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
            <div class="col-sm-5 mt-1 ">
                <div class="d-flex justify-content-end exportBtns">
                    <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end" fdprocessedid="9raz7">
                        <i class="ki-duotone ki-exit-down fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export Report
                    </button>
                    <div id="kt_datatable_export_menu"
                        class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                        data-kt-menu="true">
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                        </div>
                        <div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                        </div>
                    </div>
                    <div id="kt_datatable_export_buttons" class="d-none"></div>
                    <div data-kt-docs-table-toolbar="base">
                        <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end" fdprocessedid="47k6a">
                            <i class="ki-duotone ki-filter fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Filters
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true"
                            id="kt-toolbar-filter">
                            <div class="px-7 py-5">
                                <div class="fs-4 text-dark fw-bold">Filter Options</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5">
                                <section class="mb-10">
                                    <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                    <div class="d-flex flex-column flex-wrap fw-semibold">
                                        <select class="form-select form-select-sm form-select-solid"
                                            name="filter_status" id="filter_status">

                                            <option selected="" value="Y">Online</option>
                                            <option value="N">Offline</option>&gt;
                                        </select>
                                    </div>
                                </section>

                                <div class="d-flex justify-content-end">
                                    <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                    <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true"
                                        data-kt-docs-table-filter="filter">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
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
                                {{-- @endif --}}
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="applyLeave" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            {{ Form::open(['url' => 'hr/leave-management', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-ligh">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Apply for Leave
                    </h5>
                    <button type="button" class="close w-30px rounded-circle  mt-1 deleteBtn"
                        data-bs-dismiss="modal"> <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-lg-6 col-sm-6">
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <input type="hidden" name="designation_id" value="{{ $userDetail->designation_id }}">
                            <div class="form-group">
                                {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label pb-0']) }}
                                <select name="leave_type_id" id="leave_type_id" class="input rounded h-25px select">
                                    <option value="">{{ __('Select Leave Type') }}</option>
                                    @foreach ($leavetypes as $leave)
                                        <option value="{{ $leave->id }}">{{ $leave->title }} (<p
                                                class="float-right pr-5">
                                                {{ $leave->days }}</p>)</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-6">
                            <div class="form-group mb-0">
                                {{ Form::label('profile', __('Attach Document'), ['class' => 'col-form-label pb-0']) }}
                                <input type="file" class="input rounded h-25px" id="profile" name="profile" />
                            </div>
                        </div>
                    </div>
                    <div class="row" id="modal-body-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                {{ Form::label('start_dates', __('Start Date'), ['class' => 'col-form-label pb-0']) }}
                                {{ Form::text('start_dates', null, ['class' => 'input rounded h-25px d_week datepickers current_date', 'autocomplete' => 'off', 'id' => 'start_dates']) }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                {{ Form::label('end_dates', __('End Date'), ['class' => 'col-form-label pb-0']) }}
                                {{ Form::text('end_dates', null, ['class' => 'input rounded h-25px d_week datepickers current_date', 'autocomplete' => 'off', 'id' => 'end_dates']) }}
                            </div>
                        </div>
                    </div>
                    <div class="row" id="modal-body-2">
                        <div class="col-md-12">
                            <div class="form-group">
                                {{ Form::label('total_days_show', __('Total Days'), ['class' => 'col-form-label pb-0']) }}
                                <input type="text" id="total_days_show" class="input rounded h-25px" readonly>
                            </div>
                        </div>




                        <div class="col-md-12">
                            <div class="form-group">
                                {{ Form::label('Leave Reason', __('Leave Reason'), ['class' => 'col-form-label pb-0']) }}
                                <textarea name="leave_reason" class="input rounded" id="" cols="30" rows="3"></textarea>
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
            {{ Form::close() }}
        </div>
    </div>
@push('scripts')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            setTimeout(() => {
                var employee_id = $('#employee_id').val();
                if (employee_id) {
                    $('#employee_id').trigger('change');
                }
            }, 100);
        });

        $(document).ready(function() {
            var now = new Date();
            var month = (now.getMonth() + 1);
            var day = now.getDate();
            if (month < 10) month = "0" + month;
            if (day < 10) day = "0" + day;
            var today = now.getFullYear() + '-' + month + '-' + day;
            $('.current_date').val(today);

            $('.datepickers').datepicker({
                changeYear: true,
                yearRange: "1900:2030",
                dateFormat: "yy-mm-dd",
                onSelect: function(dateText, inst) {
                    if (inst.id === "start_dates") {
                        var startDate = $(this).val();
                        $("#end_dates").datepicker("option", "minDate", startDate);
                        calculateTotalDays();
                    } else if (inst.id === "end_dates") {
                        calculateTotalDays();
                    }
                }
            });

            $('#start_dates').val(today);

            function calculateTotalDays() {
                var startDate = $('#start_dates').val();
                var endDate = $('#end_dates').val();

                console.log("Start Date: ", startDate);
                console.log("End Date: ", endDate);

                if (startDate && endDate) {
                    var start = new Date(startDate);
                    var end = new Date(endDate);

                    console.log("Parsed Start Date: ", start);
                    console.log("Parsed End Date: ", end);

                    if (!isNaN(start) && !isNaN(end) && end >= start) {
                        var timeDiff = end - start;
                        var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date

                        console.log("Total Days: ", daysDiff);

                        $('#total_days_show').val(daysDiff);
                    } else {
                        $('#total_days_show').val('');
                    }
                } else {
                    $('#total_days_show').val('');
                }
            }

            $('#start_dates, #end_dates').on('change', function() {
                calculateTotalDays();
            });
        });

    </script>
@endpush