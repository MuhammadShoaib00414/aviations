<input type="hidden" value="{{$flight->id}}" id="r_flight_id" name="flight_id">
<input type="hidden" id="r_updated_by_id" name="updated_by_id" value="{{$user_id}}">
<input type="hidden" id="r_airline_id_main" name="airline_id" value="{{!empty($airline)?$airline->id:''}}">
@php
    $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
    $ib_flight_checked = "";
    $ob_flight_checked = "";
@endphp
<input type="hidden" id="r_flight_datetime_main" name="datetime_main" value="{{$flight_datetime}}">
<div class="row">
    <div class="col-md-12">
        <h6>{{!empty($airline)?$airline->name.' | ':''}} {{$flight_datetime}}</h6>
    </div>
</div>
<div class="row my-3" style="margin-top:0px!important;">
    {{-- <div class="col">
        <label class="fw-semibold table-heading-conf mb-0" for="r_airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

        <select disabled class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="r_airline_id_main" name="airline_id">
            @if (!empty($airline))
                <option  value="{{ $airline->id }}" ><span class="w-30px"> {{ $airline->icao }}</span> |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span> | {{ $airline->name }}</option>
            @endif
        </select>
        <div class="text-danger" id="error_r_airline_id_main"></div>
    </div>

    <div class="col">
        <label class=" fw-semibold table-heading-conf mb-0" for="r_flight_datetime_main">Date<span class="text-danger" >*</span></label>
        @php
            $flight_datetime = \Carbon\Carbon::parse($flight->flight_datetime)->format('d-M-Y');
        @endphp
        <input autocomplete="off" disabled class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker " value="{{$flight_datetime}}" name="datetime_main" id="r_flight_datetime_main" type="text" />

        <div class="text-danger" id="error_r_flight_datetime_main"></div>
    </div> --}}

    <div class="col-lg-5 col-sm-6">
        <label class="fw-semibold table-heading-conf mb-0" for="r_inbound_flight_id_main">Inbound Flight No.<span class="text-danger" >*</span></label>

        <div class="d-flex">
            <select  class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select"  id="r_inbound_flight_id_main" name="inbound_flight_id">
                <option value="">Select</option>
                @foreach ($inbound_flights as $inbound_flight)
                    @php
                        $airport_detail = "";
                        $flight_info = "";
                        $selected = "";
                        $date = "";
                        $timings_arr = '';
                        // if(!empty($inbound_flight->flightNumber)){
                            if(!empty($inbound_pairing_flight) && ($inbound_pairing_flight == $inbound_flight->id)){
                                $selected = "selected";
                                $ib_flight_checked = 1;
                            }
                            $airport_detail = $inbound_flight->departureAirport?->iata_code ?? null;
                            $airport_detail .= '-' . $inbound_flight->arrivalAirport?->iata_code ?? null;
                            $flight_info = substr($inbound_flight->flight_info, 2);

                            $date = \Carbon\Carbon::parse($inbound_flight->flight_datetime)->format('dM');

                            if(isset($inbound_flight->ata) and !empty($inbound_flight->ata) and $inbound_flight->ata != "--") {
                                $timings_arr = 'ATA ' . formatTimestamps($inbound_flight->ata)['time'];
                            }elseif(isset($inbound_flight->eta) and !empty($inbound_flight->eta) and $inbound_flight->eta != "--") {
                                $timings_arr = 'ETA ' . formatTimestamps($inbound_flight->eta)['time'];
                            }elseif(isset($inbound_flight->pta) and !empty($inbound_flight->pta) and $inbound_flight->pta != "--") {
                                $timings_arr = 'PTA ' . formatTimestamps($inbound_flight->pta)['time'];
                            }elseif(isset($inbound_flight->sta) and !empty($inbound_flight->sta) and $inbound_flight->sta != "--") {
                                $timings_arr = 'STA ' . formatTimestamps($inbound_flight->sta)['time'];
                            }
                        // }
                    @endphp
                    <option {{$selected}} value="{{ $inbound_flight->id }}">{{ $flight_info . ' ' . $airport_detail }} - {{$date}} - {{$timings_arr}}</option>
                @endforeach
            </select>
            <input type="checkbox" {{($ib_flight_checked == 1)?"checked":""}} id="r_ib_flight_checked_main" name="ib_flight_checked" value="1" class="ms-2">
        </div>
        <div class="text-danger" id="error_r_inbound_flight_id"></div>
    </div>
    <div class="col-lg-5 col-sm-6">
        <label class=" fw-semibold table-heading-conf mb-0" for="r_outbound_flight_id">Outbound Flight No<span class="text-danger" >*</span></label>

        <div class="d-flex">
            <select class="form-select fs-8 h-25px input rounded pe-0" data-control="select2" data-close-on-select="true" data-placeholder="Select" id="r_outbound_flight_id" name="outbound_flight_id">
                <option value="">Select</option>
                @foreach ($outbound_flights as $outbound_flight)
                    @php
                        $airport_detail = "";
                        $flight_info = "";
                        $selected = "";
                        $date = "";
                        // if(!empty($outbound_flight->flightNumber)){
                            if(!empty($outbound_pairing_flight) && ($outbound_pairing_flight == $outbound_flight->id)){
                                $selected = "selected";
                                $ob_flight_checked = 1;
                            }
                            $airport_detail = $outbound_flight->departureAirport?->iata_code ?? null;
                            $airport_detail .= '-' . $outbound_flight->arrivalAirport?->iata_code ?? null;
                            $flight_info = substr($outbound_flight->flight_info, 2);

                            $date = \Carbon\Carbon::parse($outbound_flight->flight_datetime)->format('dM');
                        // }

                        $timings_dep = '';
                        if(isset($outbound_flight->atd) and !empty($outbound_flight->atd) and $outbound_flight->atd != "--") {
                            $timings_dep = 'ATD ' . formatTimestamps($outbound_flight->atd)['time'];
                        }elseif(isset($outbound_flight->etd) and !empty($outbound_flight->etd) and $outbound_flight->etd != "--") {
                            $timings_dep = 'ETD ' . formatTimestamps($outbound_flight->etd)['time'];
                        }elseif(isset($outbound_flight->ptd) and !empty($outbound_flight->ptd) and $outbound_flight->ptd != "--") {
                            $timings_dep = 'PTD ' . formatTimestamps($outbound_flight->ptd)['time'];
                        }elseif(isset($outbound_flight->std) and !empty($outbound_flight->std) and $outbound_flight->std != "--") {
                            $timings_dep = 'STD ' . formatTimestamps($outbound_flight->std)['time'];
                        }
                    @endphp
                    <option {{$selected}} value="{{ $outbound_flight->id }}">{{ $flight_info . ' ' . $airport_detail }} - {{$date}} - {!!$timings_dep!!}</option>
                @endforeach
            </select>
            <input type="checkbox" {{($ob_flight_checked == 1)?"checked":""}} id="r_ob_flight_checked_main" name="ob_flight_checked" value="1" class="ms-2">
        </div>
        <div class="text-danger" id="error_r_outbound_flight_id"></div>
    </div>
    <div class="col-lg-2 col-sm-6 ps-0">
        <div class="d-flex mt-7">
            <label class="fw-semibold table-heading-conf mb-0" for="remove_both">Remove Both</label>
            <input type="checkbox" {{($ib_flight_checked == 1 && $ob_flight_checked ==1)?"checked":""}} id="remove_both" name="remove_both" class="ms-1">
        </div>
    </div>
</div>

<div class="row mb-2">

    <div class="col-10">
        <label style="display:block;" class="fw-semibold table-heading-conf mb-0">Reason for removal (optional)</label>
        <textarea class="input rounded border border-dark fs-8 border-opacity-50" name="removal_reason" id="removal_reason_main" placeholder="Reason for Removal" rows="1" style="width: 96.5%"></textarea>
    </div>

</div>
