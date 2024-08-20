@php
    $plan = Utility::getChatGPTSettings();

@endphp
<style>
    .choices[data-type*="select-one"] .choices__inner {
        padding-bottom: 0px !important;
    }

    .choices__inner {
        padding: 0px 3px !important;
        min-height: 28px !important;
    }

    .choices__list--multiple .choices__item {
        padding: 1px 3px !important;
    }

    .choices[data-type*="select-multiple"] .choices__button,
    .choices[data-type*="text"] .choices__button {
        margin: 0px !important;
    }

    .choices__input {
        border: 0px !important
    }

    .choices__input:focus {
        border: 0px !important
    }
</style>
{{ Form::model($leave, ['route' => ['leave.update', $leave->id], 'method' => 'PUT']) }}
<div class="modal-body">

    @if ($plan->enable_chatgpt == 'on')
        <div class="card-footer text-end">
            <a href="#" class="btn btn-sm btn-primary" data-size="medium" data-ajax-popup-over="true"
                data-url="{{ route('generate', ['leave']) }}" data-bs-toggle="tooltip" data-bs-placement="top"
                title="{{ __('Generate') }}" data-title="{{ __('Generate Content With AI') }}">
                <i class="fas fa-robot"></i>{{ __(' Generate With AI') }}
            </a>
        </div>
    @endif

    @if (\Auth::user()->type != 'employee')
        <div class="row">
            <div class="col-12 ">
                <div class="row">
                    <div class="col-5">
                        {{ Form::label('employee_id', __('Employee'), ['class' => 'text-dark']) }}
                    </div>
                    <div class="col-7">
                        {{ Form::select('employee_id', $employees, null, ['class' => 'input rounded h-25px select2', 'placeholder' => __('Select Employee')]) }}
                    </div>
                </div>
            </div>
        @else
            {!! Form::hidden('employee_id', !empty($employees) ? $employees->id : 0, ['id' => 'employee_id']) !!}
    @endif
    <div class="col-12 mt-4">
        <div class="row">
            <div class="col-5">
                {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'text-dark']) }}
            </div>
            <div class="col-7">
                <select name="leave_type_id" id="leave_type_id" class="input rounded h-25px select">
                    {{-- <option value="">{{ __('Select Leave Type') }}</option> --}}
                    @foreach ($leavetypes as $leave)
                        <option value="{{ $leave->id }}">{{ $leave->title }} (<p class="float-right pr-5">
                                {{ $leave->days }}</p>)</option>
                    @endforeach
                </select>
            </div>
            {{-- {{ Form::select('leave_type_id', $leavetypes, null, ['class' => 'input rounded h-25px select', 'placeholder' => __('Select Leave Type')]) }} --}}
        </div>
    </div>
    <div class="col-lg-12 col-md-12 mt-4">
        <div class="row">
            @php
                $leave_attachment = \App\Models\Leave::where('leave_type_id', $leave->id)->first();
            @endphp
            <div class="col-5">
                {{ Form::label('profile', __('Attach Document'), ['class' => 'text-dark']) }}
            </div>
            <div class="col-7">
                <input type="file" class="input rounded h-25px" id="profile" name="profile" />
                <span class="p-2">{{ $leave_attachment->leave_attachment }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 mt-4">
        <div class="row">
            @php
                $totalleave = \App\Models\Leave::where('leave_type_id', $leave->id)->first();
            @endphp
            <div class="col-5">
                {{ Form::label('total_leave_days', __('Total Days'), ['class' => 'text-dark']) }}
            </div>
            <div class="col-7">
                <input type="text" id="total_leave_days" class="input rounded h-25px"
                    value="{{ $totalleave->total_leave_days }}" readonly>
            </div>
        </div>
    </div>
</div>
<div class="row" id="modal-body">
    <div class="col-12 mt-4">
        <div class="row">
            <div class="col-5">
                {{ Form::label('start_date', __('Start Date'), ['class' => 'text-dark']) }}
            </div>
            <div class="col-7">
                {{ Form::text('start_date', null, ['class' => 'input rounded h-25px d_week current_date', 'autocomplete' => 'off', 'id' => 'start_date']) }}
            </div>
        </div>
    </div>
    <div class="col-12 mt-4">
        <div class="row">
            <div class="col-5">
                {{ Form::label('end_date', __('End Date'), ['class' => 'text-dark']) }}
            </div>
            <div class="col-7">
                {{ Form::text('end_date', null, ['class' => 'input rounded h-25px d_week current_date', 'autocomplete' => 'off', 'id' => 'end_date']) }}
            </div>
        </div>
    </div>
</div>
<div class="row" id="modal-body">

</div>
{{-- <div class="row">
        <div class="col-md-12 mt-4">
            <div class="row">
                {{ Form::label('leave_reason', __('Leave Reason'), ['class' => 'text-dark']) }}
                {{ Form::textarea('leave_reason', null, ['class' => 'input rounded h-25px', 'placeholder' => __('Leave Reason'), 'rows' => '3']) }}
            </div>
        </div>
    </div> --}}
{{-- <div class="row">
        <div class="col-md-12 mt-4">
            <div class="form-group">

                {{ Form::label('remark', __('Remark'), ['class' => 'text-dark']) }}

                @if ($plan->enable_chatgpt == 'on')
                    <a href="#" data-size="md" class="btn btn-primary btn-icon btn-sm" data-ajax-popup-over="true"
                        id="grammarCheck" data-url="{{ route('grammar', ['grammar']) }}" data-bs-placement="top"
                        data-title="{{ __('Grammar check with AI') }}">
                        <i class="ti ti-rotate"></i> <span>{{ __('Grammar check with AI') }}</span>
                    </a>
                @endif

                {{ Form::textarea('remark', null, ['class' => 'input rounded h-25px grammer_textarea', 'placeholder' => __('Leave Remark'), 'rows' => '3']) }}
            </div>
        </div>
    </div> --}}
@role('Company')
    <div class="row">
        <div class="col-md-12 mt-4">
            <div class="row">
                <div class="col-5">
                    {{ Form::label('status', __('Status'), ['class' => 'text-dark']) }}
                </div>
                <div class="col-7">
                    <select name="status" id="" class="input rounded h-25px select2">
                        <option value="">{{ __('Select Status') }}</option>
                        <option value="Pending" @if ($leave->status == 'Pending') selected="" @endif>{{ __('Pending') }}
                        </option>
                        <option value="Approved" @if ($leave->status == 'Approved') selected="" @endif>{{ __('Approved') }}
                        </option>
                        <option value="Reject" @if ($leave->status == 'Reject') selected="" @endif>{{ __('Reject') }}
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </div>
@endrole
</div>
<div class="modal-footer pt-0">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
    <input type="submit" value="{{ __('Update') }}" class="submitButton">

</div>
{{ Form::close() }}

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
        // Initialize datepickers with year range
        $('.datepicker').datepicker({
            changeYear: true,
            yearRange: "1900:2030",
            dateFormat: "yy-mm-dd",
            onSelect: function(dateText, inst) {
                // Handle changes in the datepicker
                if (inst.id === "start_date") {
                    var startDate = $(this).val();
                    $("#end_date").datepicker("option", "minDate", startDate);
                    calculateTotalDays();
                } else if (inst.id === "end_date") {
                    calculateTotalDays();
                }
            }
        });

        // Set current date in start_date field
        var now = new Date();
        var month = (now.getMonth() + 1);
        var day = now.getDate();
        if (month < 10) month = "0" + month;
        if (day < 10) day = "0" + day;
        var today = now.getFullYear() + '-' + month + '-' + day;
        $('#start_date').val(today);

        // Function to calculate total days
        function calculateTotalDays() {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();

            if (startDate && endDate) {
                var start = new Date(startDate);
                var end = new Date(endDate);
                if (!isNaN(start) && !isNaN(end) && end >= start) {
                    var timeDiff = end - start;
                    var daysDiff = Math.ceil(timeDiff / (1000 * 3600 * 24)) +
                    1; // Add 1 to include the end date
                    $('#total_days').val(daysDiff);
                } else {
                    $('#total_days').val('');
                }
            } else {
                $('#total_days').val('');
            }
        }

        // Event listeners for date changes
        $('#start_date, #end_date').on('change', function() {
            calculateTotalDays();
        });
    });
</script>
