@if (isset($airline_fhr_fields) && count($airline_fhr_fields) > 0)
    {{--     {{dd($airline_fhr_fields)}} --}}
    @foreach ($airline_fhr_fields as $airline_fhr_field)
        @php
            //             dd($lastfhr);
            //            $us_field_name = preg_replace('/\s+/', '_', $airline_fhr_field->field_name);
            $us_field_name = $airline_fhr_field->field_name;

            $fhr_value = isset($lastfhr[$us_field_name]) ? $lastfhr[$us_field_name] : '';

        @endphp
        <div class="">
            <div class="input-group my-5">
                <textarea type="text" name="{{ $us_field_name }}" autocomplete="off" class="input rounded fhr_fields" rows="3"
                    id="{{ $us_field_name }}">{{ $fhr_value }}</textarea>
                <label class="user-label">{{ $airline_fhr_field->field_name }}</label>
            </div>
        </div>
    @endforeach
@else
    {{--    {{dd('no')}} --}}
    <div class="">
        <div class="input-group my-5">
            <textarea type="text" name="MISSED_ARTSG_5_EXPLANATION" autocomplete="off" class="input rounded fhr_fields"
                rows="3" id="missed_artsg">{{ $lastfhr['MISSED ARTSG 5 EXPLANATION'] ?? '' }}</textarea>
            <label class="user-label">MISSED ARTG-5 EXPLANATION</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="DELAY_EXPLANATION" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="delay_explanation">{{ $lastfhr['DELAY EXPLANATION'] ?? '' }}</textarea>
            <label class="user-label">DELAY EXPLANATION</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="CHECK-IN/TKTG ISSUES" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="checkin_issue">{{ $lastfhr['CHECK-IN/TKTG ISSUES'] ?? '' }}</textarea>
            <label class="user-label">CHECK-IN/TKTG ISSUES</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="RAMP/CREWDISRUPTIVE PAX ETC" autocomplete="off" class="input rounded fhr_fields"
                rows="3" id="ramp">{{ $lastfhr['RAMP/CREWDISRUPTIVE PAX ETC'] ?? '' }}</textarea>
            <label class="user-label">RAMP/CREWDISRUPTIVE PAX ETC</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="SAFETY/SECURITY/SYSTEM" autocomplete="off" class="input rounded fhr_fields"
                rows="3" id="safety">{{ $lastfhr['SAFETY/SECURITY/SYSTEM'] ?? '' }}</textarea>
            <label class="user-label">SAFETY/SECURITY/SYSTEM</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="OTHER" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="other">{{ $lastfhr['OTHER'] ?? '' }}</textarea>
            <label class="user-label">OTHER</label>
        </div>
    </div>
    <div class="">
        <div class="input-group mb-5">
            <textarea type="text" name="INVOL DENIED BOARDING" autocomplete="off" class="input rounded fhr_fields" rows="3"
                id="invol_denied_boarding">{{ $lastfhr['INVOL DENIED BOARDING'] ?? '' }}</textarea>
            <label class="user-label">INVOL DENIED BOARDING</label>
        </div>
    </div>


@endif
@can('Flight Comms FHR Edit')
    <div class="d-flex justify-content-end">
        <button class="submitButton saveChangesBtn submitButton-green me-0 w-100px float-end" onclick="fhr_save()">Save
            Changes</button>
    </div>
@endcan
