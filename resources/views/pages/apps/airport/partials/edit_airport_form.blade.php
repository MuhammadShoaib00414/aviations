<div class="row">
    <input type="hidden" name="id" value="{{$airport->id}}" id="id">
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="name">Name</label>
        <div class="input-group">
            <input  type="text" name="name" id="name" autocomplete="off" class="input rounded" value="{{$airport?->name}}">
        </div>
    </div>
    
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="iata_code">IATA</label>
        <div class="input-group">
            <input  type="text" name="iata_code" id="iata_code" autocomplete="off" class="input rounded" value="{{$airport?->iata_code}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="icao_code">ICAO</label>
        <div class="input-group">
            <input  type="text" name="icao_code" id="icao_code" autocomplete="off" class="input rounded" value="{{$airport?->icao_code}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="local_code">LID</label>
        <div class="input-group">
            <input  type="text" name="local_code" id="local_code" autocomplete="off" class="input rounded" value="{{$airport?->local_code}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="elevation_ft">Elevation</label>
        <div class="input-group">
            <input  type="text" name="elevation_ft" id="elevation_ft" autocomplete="off" class="input rounded" value="{{$airport?->elevation_ft}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="country_id">Country</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false" data-placeholder="Select Country" data-allow-clear="true" id="country_id" name="country_id">
                <option value=""></option>
                @foreach ($countries as $k => $country)
                    @php 
                        $selected = "";
                        if($country->id == $airport->country_id){
                            $selected = "selected";
                        }
                    @endphp
                    <option {{$selected}} value="{{ $country->id }}">{{$country->name}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="city">City</label>
        <div class="input-group">
            <input  type="text" name="city" id="city" autocomplete="off" class="input rounded" value="{{$airport?->city}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="latitude">Latitude</label>
        <div class="input-group">
            <input  type="text" name="latitude" id="latitude" autocomplete="off" class="input rounded" value="{{$airport?->latitude}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="longitude">Longitude</label>
        <div class="input-group">
            <input  type="text" name="longitude" id="longitude" autocomplete="off" class="input rounded" value="{{$airport?->longitude}}">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="timezone_id">Time-zone</label>
        <div class="input-group">
            <select class="input rounded  h-25px" data-control="select2" data-close-on-select="false" data-placeholder="Select Time-zone" data-allow-clear="true" id="timezone_id" name="timezone_id">
                <option value=""></option>
                @foreach ($timezones as $k => $timezone)
                    @php 
                        $selected = "";
                        if($timezone->id == $airport->timezone_id){
                            $selected = "selected";
                        }
                    @endphp
                    <option {{$selected}} value="{{ $timezone->id }}">{{$timezone->timezone}}</option>
                @endforeach
            </select>
        </div>
    </div>

    <?php
    $airportTerminals = \App\Models\AirportTerminal::where('airport_id',$airport->id)->get();
    $w = "w-175px";
    if (isset($airportTerminals) &&  count($airportTerminals) > 0) {
        $w = "w-183px";
        foreach ($airportTerminals as $key => $airportTerminal) {
            $terminal_name = ltrim($airportTerminal->terminal_name,'T-');
    ?>
    <div class="row newAirports2" style="margin:0px;padding: 0px;">
        <div class="col-sm-12 d-flex mt-5">
            <label class="{{$w}} t-lable" for="old_terminals">Terminal</label>
            <div class="input-group">
                
                <input type="text" id="old_terminals" name="old_terminals[{{$airportTerminal->id}}]" autocomplete="off" class="input rounded terminals2" value="{{$terminal_name}}">
            </div>

            <button type="button" class="close rounded-circle deleteBtn removeTerminal2" style="margin-left: 5px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
        </div>
    </div>
    <?php }
    } ?>

    <div class="row newAirports2" style="margin:0px;padding: 0px;">
        <div class="col-sm-12 d-flex mt-5">

            <label class="{{$w}} t-lable">Terminal:</label>
            <div class="input-group">
                <input type="text" name="terminals[]" autocomplete="off" class="input rounded terminals2" value="">
            </div>
            <button type="button" class="close rounded-circle deleteBtn removeTerminal2" style="margin-left: 5px;width: 25px !important;height: 25px;display: flex;justify-content: center!important;align-items: center!important;display: none;"><span class="fs-3 pt-0" aria-hidden="true">×</span>
            </button>
        </div>
    </div>

    <div class="d-flex justify-content-end mt-2">
        <a href="javascript:void(0)" class="btn btn-primary rounded fs-7 py-1 px-2 addMoreTerminal2" style="width: 72px;">Add More</a>
    </div>
    
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="handling_airport">Handling Airport</label>
        <div class="input-group">
            <input  type="checkbox" name="handling_airport" id="handling_airport" autocomplete="off" class="input rounded" value="1" {{ $airport->handling_airport ? 'checked' : '' }} style="width:24px;">
        </div>
    </div>
    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="operated">Operated</label>
        <div class="input-group">
            <input  type="checkbox" name="operated" id="operated" autocomplete="off" class="input rounded" value="1" {{ $airport->operated ? 'checked' : '' }} style="width:24px;">
        </div>
    </div>


    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="flight_watch">Flight Watch</label>
        <div class="input-group">
            <input  type="checkbox" name="flight_watch" id="flight_watch" autocomplete="off" class="input rounded" value="1" {{ $airport->flight_watch ? 'checked' : '' }} style="width:24px;">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="email_hub">Email Hub</label>
        <div class="input-group">
            <input  type="checkbox" name="email_hub" id="email_hub" autocomplete="off" class="input rounded" value="1" {{ $airport->email_hub ? 'checked' : '' }} style="width:24px;">
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-5">
        <label class="w-175px" for="stop_emails">Stop Email Forwarding</label>
        <div class="input-group">
            <input  type="checkbox" name="stop_emails" id="stop_emails" autocomplete="off" class="input rounded" value="1" {{ $airport->stop_emails ? 'checked' : '' }} style="width:24px;">
        </div>
    </div>
    
    {{-- <div class="col-sm-12 d-flex">
        <label class="w-175px">Enter IATA Code</label>
        <div class="input-group">
            <input required="" type="text" name="text" autocomplete="off"
                class="input rounded" value="">
        </div>
    </div> --}}
</div>