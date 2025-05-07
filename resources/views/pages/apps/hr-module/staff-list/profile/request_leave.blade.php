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
        $leavetypes = \App\Models\HRM\LeaveType::get();
    @endphp

<div class="card-body pt-2">
    <div class="row ">
        <div class="col ps-lg-9">

            <button data-url="" data-title="{{ __('Apply for Leave') }}" data-size="lg" data-bs-toggle="modal"
                    data-bs-target="#applyLeave" class="submitButton" data-bs-toggle="tooltip"
                    data-bs-original-title="{{ __('Apply for Leave') }}" style="width: 10rem">
                    Apply For Leave
                </button>
            </div>
            <div class="col-sm-5 mt-1 ">
                <div class="d-flex justify-content-end exportBtns pe-6">
                    <button type="button" class="btn btn-primary btn-sm w-95px" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end" fdprocessedid="9raz7">
                    <i class="ki-duotone ki-exit-up fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    Export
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
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="table-responsive">
                    <table class="table tableStandard" id="leaveRequestTable">
                        <thead>
                            <tr>
                                <th class="px-4 py-1 align-middle">{{ __('No') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Year') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Entitlement (Days)') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Leave Type') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Pending (Days)') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Used (Days)') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Balance (Days)') }}</th>
                                <th class="px-4 py-1 align-middle">{{ __('Leave Reason)') }}</th>
                            </tr>
                        </thead>
                        <tbody>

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
                            {{ Form::text('start_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'start_dates']) }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            {{ Form::label('end_dates', __('End Date'), ['class' => 'col-form-label pb-0']) }}
                            {{ Form::text('end_dates', null, ['class' => 'input rounded h-25px d_week datetimepicker-input current_date', 'autocomplete' => 'off', 'id' => 'end_dates']) }}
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
                            <textarea name="leave_reason" class="input rounded" cols="30" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <input type="submit" value="{{ __('Apply') }}" class="submitButton submitButton-green">
            </div>
        </div>
        {{ Form::close() }}
    </div>
</div>

<script>
    $(document).ready(function() {
        var leaveRequestTable;

        $(document).on('click','#requestLeaveTab',function(){
           initializeRequestLeaveDataTable();
        });

        function initializeRequestLeaveDataTable() {
            if ($.fn.DataTable.isDataTable('#leaveRequestTable')) {
                $('#leaveRequestTable').DataTable().destroy();
            }

            leaveRequestTable= $('#leaveRequestTable').DataTable({
                processing: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                fixedColumns: {
                    leftColumns: 2
                },
                scrollX: true,

                ajax: {
                    url: "{{ url('leave-request-data') }}",
                    type: "GET",
                    data: function (d) {
                        d.staff_id = "{{ $edit_user_id }}";
                    },
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'year', name: 'year' },
                    { data: 'entitlement', name: 'entitlement' },
                    { data: 'leave_type', name: 'leave_type' },
                    { data: 'pending', name: 'pending' },
                    { data: 'used', name: 'used' },
                    { data: 'balance', name: 'balance' },
                    { data: 'leave_reason', name: 'leave_reason' }
                ],
                order: [[1, 'asc']],
            });
        }

        // Trigger change for employee_id
        setTimeout(() => {
            var employee_id = $('#employee_id').val();
            if (employee_id) {
                $('#employee_id').trigger('change');
            }
        }, 100);

        // Set current date for datepickers
        var now = new Date();
        var month = (now.getMonth() + 1);
        var day = now.getDate();
        if (month < 10) month = "0" + month;
        if (day < 10) day = "0" + day;
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('.current_date').val(today);

        // Initialize datetimepicker
        $('.datetimepicker-input').datetimepicker({
            format: 'Y-m-d', // Format adjusted for the datetimepicker library
            timepicker:false,
            onSelectDate: function(current_date) {
                if ($(this).attr('id') === "start_dates") {
                    $("#end_dates").datetimepicker("option", "minDate", current_date);
                    calculateTotalDays();
                } else if ($(this).attr('id') === "end_dates") {
                    calculateTotalDays();
                }
            }
        });

        $('#start_dates').val(today); // Set start date to today's date

        // Calculate total days function
        function calculateTotalDays() {
            var startDate = $('#start_dates').val();
            var endDate = $('#end_dates').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);

                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) + 1; // Include end date
                    $('#total_days_show').val(daysDiff);
                } else {
                    $('#total_days_show').val(''); // Reset if invalid dates
                }
            } else {
                $('#total_days_show').val(''); // Reset if dates are not filled
            }
        }

        // Trigger total days calculation when dates change
        $('#start_dates, #end_dates').on('change', calculateTotalDays);
    });
</script>

