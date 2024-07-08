
<form id="mergeFlightPopupForm">
    <div class=" w-100 m-0 pt-0">
        <input type="hidden" name="flight_id" id="m_flight_id_main" value="{{$flight->id}}">
        <div class="row mb-2">
            <div class="col-md-3 ">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="m_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                <select  class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="m_airline_id_main" name="airline_id">
                    @if (!empty($airline))
                        <option  value="{{ $airline->id }}" ><span class="w-30px"> {{ $airline->icao }}</span> |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                    @endif
                </select>
                <div class="text-danger" id="error_m_airline_id_main"></div>
            </div>

            <div class="col-md-3">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="m_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                @php 
                    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                @endphp
                <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="{{$flight_datetime}}" name="datetime_main" id="m_flight_datetime_main" type="text" />

                <div class="text-danger" id="error_m_flight_datetime_main"></div>
            </div>

            <div class="col-md-3">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="m_flight_number_id_main">Flight No.</label>

                <div class="d-flex">
                    <select  class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="m_flight_number_id_main" name="flight_number_id">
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
                <div class="text-danger" id="error_m_flight_number_id_main"></div>
            </div>

            <div class="col-md-3">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="m__merge_flight_id_main">Merge Flight No.<span class="text-danger" >*</span></label>

                <div class="d-flex">
                    <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="m__merge_flight_id_main" name="merge_flight__id">
                        <option value="">Select</option>
                        @foreach ($merging_flights as $merging_flight)
                            @php
                                $airport_detail = "";
                                $flight_info = "";

                                if(!empty($merging_flight->flightNumber)){ 
                                    $airport_detail = $merging_flight->flightNumber->departureAirport?->iata_code ?? null;
                                    $airport_detail .= ' - ' . $merging_flight->flightNumber->arrivalAirport?->iata_code ?? null;
                                    $flight_info = substr($merging_flight->flight_info, 2);
                                }
                            @endphp
                            <option {{($flight->master_id == $merging_flight->master_id)?"selected":""}} value="{{ $merging_flight->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-danger" id="error_m_merge_flight__id_main"></div>
            </div>
        </div>
        <div class="row mb-2" id="messagesBody">
            {{-- <div class="col-md-12">
                <div class="checkbox-group" style="position: relative;top: 10px!important;">
                    <input type="checkbox" id="checkbox1">
                    <label for="checkbox1">Checkbox 1</label>

                    <input type="checkbox" id="checkbox2">
                    <label for="checkbox2">Checkbox 2</label>

                    <input type="checkbox" id="checkbox3">
                    <label for="checkbox3">Checkbox 3</label>
                </div>
            </div> --}}
        </div>

        <div class="col-md-12"  style="text-align: right;">
            <button type="submit" class="btn btn-sm btn-primary editFlightPopupFormBtn">
                <span class="indicator-label ">Update</span>
            </button>
        </div>

        <div class="col-md-12">
            <p class="text-danger" id="editFlightAlreadyExistMain"></p>
        </div>

    </div>
</form>
        