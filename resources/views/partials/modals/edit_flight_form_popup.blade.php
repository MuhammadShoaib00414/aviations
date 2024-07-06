
<form id="editFlightPopupForm">
    <div class=" w-100 m-0 pt-0">
        <input type="hidden" name="flight_id" id="e_flight_id_main" value="{{$flight->id}}">
        <div class="row mb-2">
            <div class="col-md-4 ">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_airline_id_main" name="airline_id">
                    <option value="">Select</option>
                    @foreach ($airlines as $airline)
                        <?php
                            $selected_airline = "";
                            if(!empty($flight) && $flight->airline_id == $airline->id){
                                $selected_airline = "selected";
                            }
                        ?>
                        <option {{$selected_airline}}  value="{{ $airline->id }}" ><span class="w-30px"> {{ $airline->icao }}</span> |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
                    @endforeach
                </select>
                <div class="text-danger" id="error_e_airline_id_main"></div>
            </div>

            <div class="col-md-4">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_flight_number_id_main">Flight No.<span class="text-danger" >*</span></label>

                <div class="d-flex">
                    <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_flight_number_id_main" name="flight_number_id">
                        <option value="">Select</option>
                        @foreach ($flight_numbers as $flight_number)
                            @php
                                $airport_detail = $flight_number->departureAirport?->iata_code ?? null;
                                $airport_detail .= ' - ' . $flight_number->arrivalAirport?->iata_code ?? null;
                                $flight_info = substr($flight_number->flight_info, 2);
                            @endphp
                            <option {{($flight->master_id == $flight_number->id)?"selected":""}} value="{{ $flight_number->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                        @endforeach
                    </select>

                    {{-- <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="showAddFlightFieldsBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon " style="width: 23px; height: 23px;" >
                                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div> --}}
                </div>
                <div class="text-danger" id="error_e_flight_number_id_main"></div>

            </div>

            <div class="col-md-4">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_flight_datetime_main">Date<span class="text-danger" >*</span></label>
                @php 
                    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
                @endphp
                <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="{{$flight_datetime}}" name="datetime_main" id="e_flight_datetime_main" type="text" />

                <div class="text-danger" id="error_e_flight_datetime_main"></div>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_std_main">SOBT | STD<span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->std)?formatTimestamps($flight->std)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="std" id="e_std_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->std)?$flight->std:''}}">

                    <div class="text-danger" id="error_e_std_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_etd_main">EOBT | ETD</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->etd)?formatTimestamps($flight->etd)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="etd" id="e_etd_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->edt)?$flight->edt:''}}">

                    <div class="text-danger" id="error_e_etd_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_atd_main">AOBT | ATD</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->atd)?formatTimestamps($flight->atd)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="atd" id="e_atd_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->atd)?$flight->atd:''}}">

                    <div class="text-danger" id="error_e_atd_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_abn_main">ATOT | ABN</label>
                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->abn)?formatTimestamps($flight->abn)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="abn" id="e_abn_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->abn)?$flight->abn:''}}">

                    <div class="text-danger" id="error_e_abn_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_sta_main">SIBT | STA<span class="text-danger">*</span></label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->sta)?formatTimestamps($flight->sta)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="sta" id="e_sta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->sta)?$flight->sta:''}}">

                    <div class="text-danger" id="error_e_sta_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_eta_main">ELDT | ETA</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->eta)?formatTimestamps($flight->eta)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="eta" id="e_eta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->eta)?$flight->eta:''}}">

                    <div class="text-danger" id="error_e_eta_main"></div>
                </div>
            </div>

        </div>

        <!-- Add New Flight Number Begin-->
        {{-- <div class="row addFlightNumberFields" style="display: none;">
            <div class="col-md-4 mb-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_main">New Flight No.</label>
                
                <input type="text" name="flight_number_main" id="flight_number_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" value="">
            </div>
            
            <div class="col-md-4 mb-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="departure_airport_id_main">Dep Airport</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="departure_airport_id_main" name="departure_airport_id_main">
                    <option value="">Select</option>
                    @foreach ($airports as $item)
                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                            {{ $item->iata_code }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="arrival_airport_id_main">Arr Airport</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="arrival_airport_id_main" name="arrival_airport_id_main">
                    <option value="">Select</option>
                    @foreach ($airports as $item)
                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                            {{ $item->iata_code }}</option>
                    @endforeach
                </select>
            </div>
        </div> --}}
        <!-- Add New Flight Number End -->

        <div class="row mb-2">
            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_tdn_main">ALDT | TDN</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->tdn)?formatTimestamps($flight->tdn)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="tdn" id="e_tdn_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->tdn)?$flight->tdn:''}}">

                    <div class="text-danger" id="error_e_tdn_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_eibt_main">EIBT</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->eibt)?formatTimestamps($flight->eibt)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="eibt" id="e_eibt_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->eibt)?$flight->eibt:''}}">

                    <div class="text-danger" id="error_e_eibt_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_ata_main">AIBT | ATA</label>

                <div class="input-group">
                    <div class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{formatTimestamps($flight->ata)?formatTimestamps($flight->ata)['day_time']:''}}</div>
                    
                    <input  type="hidden" name="ata" id="e_ata_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 datetimepicker-input required" value="{{!empty($flight->ata)?$flight->ata:''}}">

                    <div class="text-danger" id="error_e_ata_main"></div>
                </div>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_aircraft_type_id_main">A/C Type</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_aircraft_type_id_main" name="aircraft_type_id">
                    <option value="">Select</option>
                    @foreach ($aircraftTypes as $aircraftType)
                        <option {{(!empty($flight->aircraft_type_id) && $flight->aircraft_type_id == $aircraftType->id)?"selected":""}} value="{{ $aircraftType->id }}">{{ $aircraftType->icao }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="e_aircraft_id_main">A/C REGN</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="e_aircraft_id_main" name="aircraft_id">
                    <option value="">Select</option>
                    @foreach ($aircrafts as $aircraft)
                        <option {{(!empty($flight->aircraft_id) && $flight->aircraft_id == $aircraft->id)?"selected":""}} value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="w-175px fw-semibold table-heading-conf mb-0" for="svc_type_main">SVC Type</label>

                <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" data-allow-clear="true" id="svc_type_main" name="svc_type_main">
                    <option value="">Select</option>
                </select>
            </div>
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
        