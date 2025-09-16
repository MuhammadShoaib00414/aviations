<input type="hidden" name="import_flight_schedule_id" value="{{$import_flight_schedule_detail->import_flight_schedule_id}}">
<input type="hidden" name="import_flight_schedule_detail_id" value="{{$import_flight_schedule_detail->id}}">

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="field2" class="form-label">New Values</label>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <label for="field3" class="form-label">Previous Values</label>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3" style="text-align: right;">
            <label for="from_date" class="form-label">Effective Date</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <input type="date" class="datepicker input rounded w-200px" id="from_date" value="{{$import_flight_schedule_detail->from_date}}" name="from_date">
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <input type="text" class="datepicker input rounded w-200px" value="{{$import_flight_schedule_detail->from_date}}"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3" style="text-align: right;">
            <label for="to_date" class="form-label">Discontinue Date</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <input type="date" class="datepicker input rounded w-200px" id="to_date" value="{{$import_flight_schedule_detail->to_date}}" name="to_date">
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <input type="text" class="datepicker input rounded w-200px" value="{{$import_flight_schedule_detail->to_date}}"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3" style="text-align: right;">
            <label for="schedule_days" class="form-label">Frequency </label>
        </div>
    </div>
    <div class="col-md-4">
        @php
            $schedule_days_arry  =   explode(',', $import_flight_schedule_detail->schedule_days);
        @endphp
        <div class="mb-3">
            {{-- <select name="schedule_days[]" required class="form-select w-200px" data-control="select2" data-close-on-select="false" data-placeholder="Select Frequency" data-allow-clear="true" multiple>
                @for($i=1;$i <= 7;$i++)
                    <option {{in_array($i, $schedule_days_arry)?'selected':''}} value="{{$i}}">{{$i}}</option>
                @endfor
            </select> --}}
            <select autocomplete="off" class="input rounded period  w-200px" name="schedule_days[]"
                data-close-on-select="false" data-placeholder="Select" data-allow-clear="true" id="schedule_days" multiple="multiple" data-control="select2">
                <option value="select-all" >All</option>
                @for($i=1;$i <= 7;$i++)
                    <option {{in_array($i, $schedule_days_arry)?'selected':''}} value="{{$i}}">{{$i}}</option>
                @endfor
            </select>
        </div>

    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <input type="text" class="input rounded w-200px" value="{{$import_flight_schedule_detail->schedule_days}}"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3" style="text-align: right;">
            <label for="departure_time"  class="form-label">Departure Time</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <input type="time" required="" name="departure_time" autocomplete="off" class="input rounded w-200px flatpickr-input  kt_datepicker_8 " value="{{$import_flight_schedule_detail->departure_time}}">
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <input type="time" class="input rounded w-200px" value="{{$import_flight_schedule_detail->departure_time}}"  disabled>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3" style="text-align: right;">
            <label for="arrival_time" class="form-label">Arrival Time</label>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <input type="time" required="" name="arrival_time" autocomplete="off" class="input rounded w-200px flatpickr-input  kt_datepicker_8 " value="{{$import_flight_schedule_detail->arrival_time}}">
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="mb-3">
            <input type="time" class="input rounded w-200px" value="{{$import_flight_schedule_detail->arrival_time}}"  disabled>
        </div>
    </div>
</div>
