<div class="row">
    <input type="hidden" name="id" id="e_id" value="{{ $flight_number->id }}">
    <div class="col-sm-12 d-flex mt-4">
        <label class="w-125px" for="e_airline_id">Airline</label>
        <div class="input-group w-325px ps-2">
            @foreach ($airlines ?? [] as $airline)
                @if ($airline->id == $flight_number->airline_id)
                    <input type="hidden" name="airline_id" id="e_airline_id" value="{{ $flight_number->airline_id }}">
                    <p for="">{{ !empty($airline->iata) ? $airline->iata : '' }} |
                        {{ !empty($airline->icao) ? $airline->icao : '' }} | {{ $airline->name }}</p>
                @endif
            @endforeach

            {{-- <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="e_airline_id" name="airline_id">
                @foreach ($airlines ?? [] as $airline)
                    @if ($airline->id == $flight_number->airline_id)
                    <option value="{{ $airline->id }}">{{!empty($airline->iata) ? $airline->iata : ""}} | {{!empty($airline->icao) ? $airline->icao : ""}} | {{ $airline->name }}</option>
                    @endif
                @endforeach
            </select> --}}
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-7">
        <label class="w-125px" for="e_flight_number">Flight Number</label>
        <div class="input-group w-325px">
            @php
                $flt_num = '';
                if (!empty($flight_number->flight_number)) {
                    $flt_num = $flight_number->flight_number;
                } else {
                    $flt_num = $flight_number->flight_info;
                }
            @endphp
            <input name="flight_number" id="e_flight_number" value="{{ $flt_num }}" class="input rounded"
                required />
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-7">
        <label class="w-125px" for="e_direction">Direction</label>
        <div class="input-group w-325px">
            <select name="direction" id="e_direction" class="input rounded" required>
                <option value="">Select Direction</option>
                <option {{ $flight_number->bound == 'In Bound' ? 'selected' : '' }} value="In Bound">In-Bound</option>
                <option {{ $flight_number->bound == 'Out Bound' ? 'selected' : '' }} value="Out Bound">Out-Bound
                </option>
            </select>
        </div>
    </div>

    @if ($flight_number->bound == 'In Bound')
        <!-- Departure Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-7">
            <label class="w-125px" for="e_departure_airport">Departure Airport</label>
            <div class="input-group w-325px">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true"
                    data-placeholder="Select" id="e_departure_airport" name="departure_airport" required>
                    <option value="">Select</option>
                    {{-- @foreach ($airports as $airport)
                        <option {{($flight_number->departure_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach --}}
                    @foreach ($airports as $airport)
                        <option {{ $flight_number->departure_airport_id == $airport->id ? 'selected' : '' }}
                            value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                            data-icao="{{ $airport->icao_code }}" data-name="{{ $airport->name }}">
                            {{ $airport->iata_code }}|{{ $airport->icao_code }}|{{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Arrival Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-7">
            <label class="w-125px" for="e_arrival_airport">Arrival Airport</label>
            <div class="input-group w-325px">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true"
                    data-placeholder="Select" id="e_arrival_airport" name="arrival_airport" required>
                    <option value="">Select</option>
                    {{-- @foreach ($handling_airports as $airport)
                        <option {{($flight_number->arrival_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach --}}
                    @foreach ($handling_airports as $airport)
                        <option {{ $flight_number->arrival_airport_id == $airport->id ? 'selected' : '' }}
                            value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                            data-icao="{{ $airport->icao_code }}" data-name="{{ $airport->name }}">
                            {{ $airport->iata_code }}|{{ $airport->icao_code }}|{{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    @else
        <!-- Departure Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-7">
            <label class="w-125px" for="e_departure_airport">Departure Airport</label>
            <div class="input-group w-325px">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true"
                    data-placeholder="Select" id="e_departure_airport" name="departure_airport" required>
                    <option value="">Select</option>
                    {{-- @foreach ($handling_airports as $airport)
                        <option {{($flight_number->departure_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach --}}
                    @foreach ($handling_airports as $airport)
                        <option {{ $flight_number->departure_airport_id == $airport->id ? 'selected' : '' }}
                            value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                            data-icao="{{ $airport->icao_code }}" data-name="{{ $airport->name }}">
                            {{ $airport->iata_code }}|{{ $airport->icao_code }}|{{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Arrival Airport Dropdown -->
        <div class="col-sm-12 d-flex mt-7">
            <label class="w-125px" for="e_arrival_airport">Arrival Airport</label>
            <div class="input-group w-325px">
                <select class="fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true"
                    data-placeholder="Select" id="e_arrival_airport" name="arrival_airport" required>
                    <option value="">Select</option>
                    {{-- @foreach ($airports as $airport)
                        <option {{($flight_number->arrival_airport_id == $airport->id)?"selected":""}} value="{{$airport->id}}">{{$airport->icao_code}} | {{$airport->iata_code}} | {{$airport->name}}</option>
                    @endforeach --}}
                    @foreach ($airports as $airport)
                        <option {{ $flight_number->arrival_airport_id == $airport->id ? 'selected' : '' }}
                            value="{{ $airport->id }}" data-iata="{{ $airport->iata_code }}"
                            data-icao="{{ $airport->icao_code }}" data-name="{{ $airport->name }}">
                            {{ $airport->iata_code }}|{{ $airport->icao_code }}|{{ $airport->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <div class="col-sm-12 d-flex mt-7">
        <label class="w-125px" for="e_distance">Distance (km)</label>
        <div class="input-group w-325px">
            <input type="number" name="distance" id="e_distance" value="{{ $flight_number->distance }}"
                class="input rounded" />
        </div>
    </div>

    <div class="col-sm-12 d-flex mt-7">
        <label class="w-125px" for="e_flight_type_id">Flight Type</label>
        <div class="input-group w-325px">
            <select class=" fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true"
                data-placeholder="Select" id="e_flight_type_id" name="flight_type_id">
                <option value="">Select</option>
                @foreach ($flighttypes ?? [] as $flighttype)
                    <option {{ $flighttype->id == $flight_number->flight_type_id ? 'selected' : '' }}
                        value="{{ $flighttype->id }}"> {{ $flighttype->code }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-sm-12 d-flex">
        <div class="w-125px">

        </div>
        <p class="text-danger fs-7 w-325px ps-2 mt-2">*Note that the
            distance is calculated based on latitude and longitude points at
            airports and may not be precised</p>
    </div>

</div>
<script>
    $(document).ready(function() {
        $('#e_departure_airport').select2({
            dropdownAutoWidth: true,
            dropdownParent: $('#editFlightNumberModal'),
            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            console.log(iata);
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return $(
                `<div style="display: grid; grid-template-columns: 28px 5px 34px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return `${iata} | ${icao} | ${name}`;
        }
    });

    $(document).ready(function() {
        $('#e_arrival_airport').select2({
            dropdownAutoWidth: true,
            dropdownAutoWidth: true,
            dropdownParent: $('#editFlightNumberModal'),

            templateResult: formatOption, // Customize option appearance
            templateSelection: formatSelection // Customize selected item
        });

        // Format options with minimized spacing
        function formatOption(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            console.log(iata);
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return $(
                `<div style="display: grid; grid-template-columns: 28px 5px 34px 5px 2fr; gap: 3px;">
                    <span>${iata}</span>
                    <span>|</span>
                    <span>${icao}</span>
                    <span>|</span>
                    <span>${name}</span>
                </div>`
            );
        }

        // Format the selected option
        function formatSelection(option) {
            if (!option.id) return option.text; // For placeholder
            const iata = $(option.element).data('iata');
            const icao = $(option.element).data('icao');
            const name = $(option.element).data('name');

            return `${iata} | ${icao} | ${name}`;
        }
    });
</script>
