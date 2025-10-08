
    <div class=" w-100 m-0 pt-0">
        <input type="hidden" name="flight_id" id="m_flight_id_main" value="{{$flight->id}}">
        <div class="row mb-2">
            <div class="col-lg-3 col-sm-6 ">
                <label class=" fw-semibold table-heading-conf mb-0" for="m_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="m_airline_id_main" name="airline_id">
                    @if (!empty($airline))
                        <option  value="{{ $airline->id }}" ><span class="w-30px"> {{ $airline->icao }}</span> |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                    @endif
                </select>
                <div class="text-danger" id="error_m_airline_id_main"></div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <label class=" fw-semibold table-heading-conf mb-0" for="m_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                @php
                    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                @endphp
                <input autocomplete="off" readonly class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="{{$flight_datetime}}" name="datetime_main" id="m_flight_datetime_main" type="text" />

                <div class="text-danger" id="error_m_flight_datetime_main"></div>
            </div>

            <div class="col-lg-2 col-sm-6">
                <label class="fw-semibold table-heading-conf mb-0" for="m_flight_number_id_main">Merge To.</label>

                <div class="d-flex">
                    <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="m_flight_number_id_main" name="flight_number_id">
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

            <div class="col-lg-2 col-sm-6">
                <label class=" fw-semibold table-heading-conf mb-0" for="m_merge_flight_id_main">Merge From.<span class="text-danger" >*</span></label>

                <div class="d-flex">
                    <select class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="m_merge_flight_id_main" name="merge_flight_id">
                        <option value="">Select</option>
                        @foreach ($merging_flights as $merging_flight)
                            @php
                                $airport_detail = "";
                                $flight_info = "";
                                $date = \Carbon\Carbon::parse($merging_flight->flight_datetime)->format('dM');
                                $timings_arr = '';

                                if(!empty($merging_flight->flightNumber)){
                                    $airport_detail = $merging_flight->departureAirport?->iata_code ?? null;
                                    $airport_detail .= ' - ' . $merging_flight->arrivalAirport?->iata_code ?? null;
                                    $flight_info = substr($merging_flight->flight_info, 2);

                                    if(isset($merging_flight->ata) and !empty($merging_flight->ata) and $merging_flight->ata != "--") {
                                        $timings_arr = 'ATA ' . formatTimestamps($merging_flight->ata)['time'];
                                    }elseif(isset($merging_flight->eta) and !empty($merging_flight->eta) and $merging_flight->eta != "--") {
                                        $timings_arr = 'ETA ' . formatTimestamps($merging_flight->eta)['time'];
                                    }elseif(isset($merging_flight->pta) and !empty($merging_flight->pta) and $merging_flight->pta != "--") {
                                        $timings_arr = 'PTA ' . formatTimestamps($merging_flight->pta)['time'];
                                    }elseif(isset($merging_flight->sta) and !empty($merging_flight->sta) and $merging_flight->sta != "--") {
                                        $timings_arr = 'STA ' . formatTimestamps($merging_flight->sta)['time'];
                                    }
                                }
                            @endphp
                            <option {{($flight->master_id == $merging_flight->master_id)?"selected":""}} value="{{ $merging_flight->id }}">{{ $flight_info . ' ' . $airport_detail }} - {{$date}} - {{$timings_arr}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="text-danger" id="error_m_merge_flight__id_main"></div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="d-flex mt-6">
                    <label class=" fw-semibold table-heading-conf mb-0" for="m_flight_cancel_main">Copy & Remove Flight</label>
                <input type="checkbox" id="m_flight_cancel_main" name="flight_cancel" value="1" class="ms-2">
                </div>
                <div class="text-danger" id="error_m_flight_cancel_main"></div>
            </div>
        </div>

        <div class="row mb-2" id="messagesBody">
        </div>

        <div class="row mb-2" id="messagesTabsBody">
        </div>


        <div class="col-md-12"  style="text-align: right;">
            <button type="submit" class="submitButton h-30px submitButton-green d-flex justify-content-between ms-0 align-items-center mergeFlightSubmitBtn  float-end me-0">Merge <i class="fa-save fa-solid"></i> </button>
        </div>

    </div>
