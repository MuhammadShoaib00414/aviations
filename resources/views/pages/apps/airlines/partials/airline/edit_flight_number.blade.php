<div class="row">
    <input type="hidden" name="id" id="e_id" value="{{$flight_number->id}}">
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="e_airline_id">Airline</label>
        <div class="input-group">
            <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_airline_id" name="airline_id">
                @foreach($airlines ?? [] as $airline)
                    @if($airline->id == $flight_number->airline_id)
                    <option value="{{ $airline->id }}">{{!empty($airline->iata) ? $airline->iata : ""}} | {{!empty($airline->icao) ? $airline->icao : ""}} | {{ $airline->name }}</option>
                    @endif
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="e_flight_number">Flight Number</label>
        <div class="input-group">
            @php
                $flt_num = "";
                if(!empty($flight_number->flight_number)){
                    $flt_num    =   $flight_number->flight_number;
                } else {
                    $flt_num    =   $flight_number->flight_info;
                }
            @endphp
            <input name="flight_number" id="e_flight_number" value="{{$flt_num}}" class="input rounded" />
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="e_direction">Direction</label>
        <div class="input-group">
            <select name="direction" id="e_direction" class="input rounded">
                <option value="">Select Direction</option>
                <option {{($flight_number->bound == "In Bound")?"selected":""}} value="In Bound">In-Bound</option>
                <option{{($flight_number->bound == "Out Bound")?"selected":""}} value="Out Bound">Out-Bound</option>
            </select>
        </div>
    </div>

    @if($flight_number->bound == "In Bound")
        <!-- Departure Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-4">
            <label class="w-175px" for="e_departure_airport">Departure Airport {{$flight_number->departure_airport_id}}</label>
            <div class="input-group">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_departure_airport" name="departure_airport">
                    <option value="">Select</option>
                    @foreach($airports AS $airport)
                        <option {{($flight_number->departure_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Arrival Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-4">
            <label class="w-175px" for="e_arrival_airport">Arrival Airport</label>
            <div class="input-group">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_arrival_airport" name="arrival_airport">
                    <option value="">Select</option>
                    @foreach($handling_airports AS $airport)
                        <option {{($flight_number->arrival_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @else
        <!-- Departure Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-4">
            <label class="w-175px" for="e_departure_airport">Departure Airport</label>
            <div class="input-group">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_departure_airport" name="departure_airport">
                    <option value="">Select</option>
                    @foreach($handling_airports AS $airport)
                        <option {{($flight_number->departure_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Arrival Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-4">
            <label class="w-175px" for="e_arrival_airport">Arrival Airport</label>
            <div class="input-group">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_arrival_airport" name="arrival_airport">
                    <option value="">Select</option>
                    @foreach($airports AS $airport)
                        <option {{($flight_number->arrival_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="e_distance">Distance (km)</label>
        <div class="input-group">
            <input type="number" name="distance" id="e_distance" value="{{$flight_number->distance}}" class="input rounded" />
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-4">
        <label class="w-175px" for="e_flight_type_id">Flight Type</label>
        <div class="input-group ">
            <select class=" fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_flight_type_id" name="flight_type_id">
                <option value="">Select</option>
                @foreach($flighttypes ?? [] as $flighttype)
                    <option {{($flighttype->id == $flight_number->flight_type_id)?"selected":""}} value="{{ $flighttype->id }}"> {{ $flighttype->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-sm-12">
        <p class="text-danger fs-7 ms-5">*Note that the
            distance is calculated based on latitude and longitude points at
            airports and may not be precised</p>
    </div>

</div>
