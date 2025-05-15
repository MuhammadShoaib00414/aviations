<div class="row align-items-center mt-4">
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-90px w-sm-150px me-3">A/C Type</label>
        <div class="input-group w-150px">
        	<select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select A/C Type" data-allow-clear="true" id="aircraft_type_id" name="aircraft_type_id" >
                <option selected disabled>Select A/C Type</option>
                @foreach ($aircraft_types as $aircraft_type)
                    <option {{($flight->aircraft_type_id == $aircraft_type->id)?'selected':''}} value="{{ $aircraft_type->id }}">
                        {{ $aircraft_type->icao }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-90px w-sm-150px me-3">A/C REG</label>
        <div class="input-group w-150px">
            <select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select A/C REG" data-allow-clear="true" id="aircraft_id" name="aircraft_id" >
                <option selected disabled>Select A/C REG</option>
                @foreach ($aircrafts as $aircraft)
                    <option {{($flight->aircraft_id == $aircraft->id)?'selected':''}} value="{{ $aircraft->id }}">
                        {{ $aircraft->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-100px">Flight Number</label>
        <div class="input-group w-150px">
            <select class="input rounded h-25px w-150px" data-control="select2" data-close-on-select="false" data-placeholder="Select Flight Number" data-allow-clear="true" id="master_id" name="master_id" >
                @foreach ($flight_numbers as $flight_number)
                    @php
                        $airport_detail 	= 	$flight_number->departureAirport?->iata_code ?? null;
                        $airport_detail 	.= 	' - '.$flight_number->arrivalAirport?->iata_code ?? null;

                    @endphp
                    <option {{($flight->master_id == $flight_number->id)?'selected':''}} value="{{$flight_number->id}}">{{$flight_number->flight_info.' '.$airport_detail}}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="d-flex col-lg-3 col-sm-6 align-items-center pe-5">
        <label class="me-5">Manual Flight No</label>
        <div class="input-group w-25px">
            <input  type="checkbox" name="manualFlightNo" id="manualFlightNo" autocomplete="off" class="input rounded h-20px" value="">
        </div>
    </div>
    <div class="col displayNone"></div>
</div>

<div id="toggleInput" style="display:none;">
    <div class="row">

        <div class="col-md-3 d-flex mt-4 ">
        </div>
        <div class="col-md-3 d-flex mt-4 ">
            <label class="w-125px text-nowrap text-danger">New Flight Number</label>
            <div class="input-group w-150px ps-1">
                <input  type="text" name="new_flight_number" id="new_flight_number" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>

        <div class="d-flex col-lg-2 mt-4 col-sm-6 align-items-center">
            <label class="w-lg-90px w-sm-150px me-4">From</label>
            <div class="input-group w-150px">
                <input  type="text" name="departure_airport" id="departure_airport" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>

        <div class="d-flex col-lg-2 mt-4 col-sm-6 align-items-center ms-5">
            <label class="w-lg-90px w-sm-150px me-4">To</label>
            <div class="input-group w-150px">
                <input  type="text" name="arrival_airport" id="arrival_airport" autocomplete="off" class="input rounded h-25px w-125px" value="">
            </div>
        </div>
        <div class="col-1"></div>
    </div>
</div>

<div class="row mt-4 mb-4 align-items-center mt-4">
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px" for="std">STD</label>
        <div class="input-group w-150px">
            <input  type="text" name="std" id="std" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->std?formatTimestamps($flight->std)['date_time']:''}}">
        </div>
    </div>



    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px" for="etd">ETD</label>
        <div class="input-group w-150px">
            <input  type="text" name="etd" id="etd" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->etd?formatTimestamps($flight->etd)['date_time']:''}}">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px" for="atd">ATD</label>
        <div class="input-group w-150px">
            <input  type="text" name="atd" id="atd" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->atd?formatTimestamps($flight->atd)['date_time']:''}}">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px" for="abn">ABN</label>
        <div class="input-group w-150px">
            <input  type="text" name="abn" id="abn" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->abn?formatTimestamps($flight->abn)['date_time']:''}}">
        </div>
    </div>
</div>

<div class="row align-items-center mt-4">
    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px" for="sta">STA</label>
        <div class="input-group w-150px">
            <input  type="text" name="sta" id="sta" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->sta?formatTimestamps($flight->sta)['date_time']:''}}">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-100px w-sm-150px" for="eta">ETA</label>
        <div class="input-group w-150px">
            <input  type="text" name="eta" id="eta" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->eta?formatTimestamps($flight->eta)['date_time']:''}}">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-100px w-sm-150px" for="tdn">TDN</label>
        <div class="input-group w-150px">
            <input  type="text" name="tdn" id="tdn" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->tdn?formatTimestamps($flight->tdn)['date_time']:''}}">
        </div>
    </div>

    <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
        <label class="w-lg-100px w-sm-150px" for="ata">ATA</label>
        <div class="input-group w-150px">
            <input  type="text" name="ata" id="ata" placeholder="YYYY-MM-DD HH:MM"  autocomplete="off" class="input rounded w-150px h-25px datetimepicker-input" value="{{$flight->ata?formatTimestamps($flight->ata)['date_time']:''}}">
        </div>
    </div>
</div>
<div class="row align-items-center mt-4">
    <div class="d-flex col-lg-6 col-sm-6 align-items-center">
        <label class="w-lg-100px w-sm-150px">Notes (Remarks)</label>
        <div class="input-group ps-5 pe-3">
            <textarea  type="text" autocomplete="off" class="input rounded" ></textarea>
        </div>
    </div>

    <div class="d-flex col-lg-6 col-sm-6 align-items-center ">
        <label class="w-lg-100px w-sm-150px">Notes (Report)</label>
        <div class="input-group ps-5 pe-3">
            <textarea  type="text" autocomplete="off" class="input rounded" ></textarea>
        </div>
    </div>
</div>
