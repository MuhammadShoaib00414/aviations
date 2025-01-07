@if(isset($airline_fhr_fields) && count($airline_fhr_fields) > 0)
    @foreach($airline_fhr_fields AS $airline_fhr_field)
        @php
            $us_field_name = preg_replace('/\s+/', '_', $airline_fhr_field->field_name);
        @endphp
        <div class="">
            <div class="input-group my-4">
                <textarea type="text" name="{{$us_field_name}}" autocomplete="off" class="input rounded fhr_fields" rows="3"
                    id="{{$us_field_name}}"></textarea>
                <label class="user-label">{{$airline_fhr_field->field_name}}</label>
            </div>
        </div>
    @endforeach
@else
    <div class="">
        <div class="input-group my-4">
            <textarea type="text" name="missed_artsg" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="missed_artsg"></textarea>
            <label class="user-label">MISSED ARTSG 5 EXPLANATION</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="delay_explanation" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="delay_explanation"></textarea>
            <label class="user-label">DELAY EXPLANATION</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="checkin_issue" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="checkin_issue"></textarea>
            <label class="user-label">CHECK-IN/TKTG ISSUES</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="ramp" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="ramp"></textarea>
            <label class="user-label">RAMP/CREWDISRUPTIVE PAX ETC</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="safety" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="safety"></textarea>
            <label class="user-label">SAFETY/SECURITY/SYSTEM</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="other" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="other"></textarea>
            <label class="user-label">OTHER</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-4">
            <textarea type="text" name="invol_denied_boarding" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="invol_denied_boarding"></textarea>
            <label class="user-label">INVOL DENIED BOARDING</label>
        </div>
    </div>


@endif
    <div class="d-flex">
        <button class="submitButton saveChangesBtn submitButton-green w-100px" onclick="fhr_save()">Save
            Changes</button>
    </div>