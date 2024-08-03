@php
    $setting = App\Models\Utility::settings();
    $plan = Utility::getChatGPTSettings();
@endphp
<style>
.p-20 {
    padding: 8px 5px!important;
}
</style>
{{ Form::open(['url' => 'leave', 'method' => 'post', 'enctype' => 'multipart/form-data']) }}
<div class="modal-body" >


    @if (\Auth::user()->type != 'employee')
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    {{ Form::label('employee_id', __('Employee'), ['class' => 'col-form-label']) }}
                    {{ Form::select('employee_id', $employees, null, ['class' => 'form-control select2', 'id' => 'employee_id', 'placeholder' => __('Select Employee')]) }}
                </div>
            </div>
        </div>
    @else
        {!! Form::hidden('employee_id', !empty($employees) ? $employees->id : 0, ['id' => 'employee_id']) !!}
    @endif
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                {{ Form::label('leave_type_id', __('Leave Type*'), ['class' => 'col-form-label']) }}
                <select name="leave_type_id" id="leave_type_id" class="form-control select">
                    <option value="">{{ __('Select Leave Type') }}</option>
                    @foreach ($leavetypes as $leave)
                        <option value="{{ $leave->id }}">{{ $leave->title }} (<p class="float-right pr-5">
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
                <input type="file" class="form-control" id="profile" name="profile"  />
            </div>
        </div>
    </div>
    <div class="row" id="modal-body">
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('start_date', __('Start Date'), ['class' => 'col-form-label']) }}
                {{ Form::text('start_date', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off', 'id' => 'start_date']) }}
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                {{ Form::label('end_date', __('End Date'), ['class' => 'col-form-label']) }}
                {{ Form::text('end_date', null, ['class' => 'form-control d_week current_date', 'autocomplete' => 'off', 'id' => 'end_date']) }}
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
    </div>



    @if (isset($setting['is_enabled']) && $setting['is_enabled'] == 'on')
        <div class="form-group col-md-6">
            {{ Form::label('synchronize_type', __('Synchroniz in Google Calendar ?'), ['class' => 'form-label']) }}
            <div class=" form-switch">
                <input type="checkbox" class="form-check-input mt-2" name="synchronize_type" id="switch-shadow"
                    value="google_calender">
                <label class="form-check-label" for="switch-shadow"></label>
            </div>
        </div>
    @endif
</div>
<div class="modal-footer">
    <button type="button" class="btn  btn-light" data-bs-dismiss="modal">{{ __('Close') }}</button>
    <input type="submit" value="{{ __('Create') }}" class="btn  btn-primary">
</div>
{{ Form::close() }}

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
