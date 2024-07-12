
    <div class=" w-100 m-0 pt-0">
        <input type="hidden" name="flight_id" id="p_flight_id_main" value="{{$flight->id}}">
        <div class="row mb-2">
            <div class="col ">
                <label class=" fw-semibold table-heading-conf mb-0" for="p_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                <select  class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="p_airline_id_main" name="airline_id">
                    @if (!empty($airline))
                        <option  value="{{ $airline->id }}" ><span class="w-30px"> {{ $airline->icao }}</span> |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                    @endif
                </select>
                <div class="text-danger" id="error_p_airline_id_main"></div>
            </div>

            <div class="col">
                <label class=" fw-semibold table-heading-conf mb-0" for="p_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                @php 
                    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                @endphp
                <input autocomplete="off" readonly class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="{{$flight_datetime}}" name="datetime_main" id="p_flight_datetime_main" type="text" />

                <div class="text-danger" id="error_p_flight_datetime_main"></div>
            </div>

            <div class="col">
                <label class="fw-semibold table-heading-conf mb-0" for="p_flight_number_id_main">Inbound Flight No.</label>

                <div class="d-flex">
                    <select  class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="p_flight_number_id_main" name="flight_number_id">
                        @if (!empty($selected_flight_number))
                            @php
                                $airport_detail = $selected_flight_number->departureAirport?->iata_code ?? null;
                                $airport_detail .= ' - ' . $selected_flight_number->arrivalAirport?->iata_code ?? null;
                                $flight_info = substr($selected_flight_number->flight_info, 2);
                            @endphp
                            <option  value="{{ $selected_flight_number->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                        @endif
                    </select>
                </div>
                <div class="text-danger" id="error_p_flight_number_id_main"></div>
            </div>

            <div class="col">
                <label class=" fw-semibold table-heading-conf mb-0" for="p_paired_flight">Outbound Flight No<span class="text-danger" >*</span></label>

                <div class="d-flex">
                    <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="p_paired_flight" name="p_paired_flight_id">
                        <option value="">Select</option>
                        @foreach ($paired_flights as $paired_flight)
                            @php
                                $airport_detail = "";
                                $flight_info = "";

                                if(!empty($paired_flight->flightNumber)){ 
                                    $airport_detail = $paired_flight->flightNumber->departureAirport?->iata_code ?? null;
                                    $airport_detail .= ' - ' . $paired_flight->flightNumber->arrivalAirport?->iata_code ?? null;
                                    $flight_info = substr($paired_flight->flight_info, 2);
                                }
                            @endphp
                            <option value="{{ $paired_flight->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-danger" id="error_p_paired_flight"></div>
            </div>

        </div>

        
        <div class="col-md-12"  style="text-align: right;">
            <button type="submit" class="btn btn-sm btn-primary pairedFlightSubmitBtn">
                <span class="indicator-label ">Submit</span>
            </button>
        </div>

    </div>
        