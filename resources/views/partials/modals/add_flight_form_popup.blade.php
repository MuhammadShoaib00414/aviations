<div class="tab-pane" id="flightMessagesTab">
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                role="tab" aria-selected="false" href="#autoCreatedTabMain" data-bs-toggle="tab"
                tabindex="-1">
                Auto Create
                <span class="underline"></span>
            </a>
        </li>

        <li class="nav-item-inner ms-2" role="presentation">
            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative "
                role="tab" aria-selected="true" href="#manualCreatedTabMain" data-bs-toggle="tab"
                tabindex="-1"> Manual Create
                <span class="underline"></span>
            </a>
        </li>
    </ul>

    <div class="tab-content mt-5">
        <!-- -->
        <div class="tab-pane fade show active bg-color-white editable_div" id="autoCreatedTabMain">
            <div class="row">
                <div class="col-md-12 px-5">
                    <form accept-charset="UTF-8" class="form-horizontal" id="formParseMessages">
                        @csrf
                        <div class="form-group">
                            <div class="col-sm-8">
                                <label class="control-label">Input Flight No.<span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            {{-- CRF --}}
                            <div class="col-sm-12">
                                <textarea class="form-control input rounded" rows="10" placeholder="BA1234" required="required" name="message" id="message_main"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="col-sm-12" style="text-align: right;">
                                <button type="submit" class="btn btn-sm btn-primary" id="manual_entry_main">
                                    <span class="indicator-label">Submit</span>
                                    <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- -->

        <div class="tab-pane fade show  bg-color-white editable_div w-100" id="manualCreatedTabMain">
            <form id="manualCreatedFormMain">
                <div class=" w-100 m-0 pt-0" id="manualCreatedTabMainDiv">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="airline_id_main">Airline / Operator<span class="text-danger">*</span></label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select Airline / Operator" data-allow-clear="true" id="airline_id_main" name="airline_id_main">
                                <option value="">Select</option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}" >
                                        <span class="w-30px"> {{ $airline->icao }}</span>
                                        |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                        | {{ $airline->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_number_main">Flight No.<span class="text-danger" >*</span></label>

                            <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" value="" name="flight_number_main" id="flight_number_main" type="text" />
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="departure_airport_id_main">Dep</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select Airport" data-allow-clear="true" id="departure_airport_id_main" name="departure_airport_id_main">
                                <option value="">Select</option>
                                @foreach ($airports as $item)
                                    <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                        {{ $item->iata_code }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="arrival_airport_id_main">Arr</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select Airport" data-allow-clear="true" id="arrival_airport_id_main" name="arrival_airport_id_main">
                                <option value="">Select</option>
                                @foreach ($airports as $item)
                                    <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                        {{ $item->iata_code }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="flight_datetime_main">Date<span class="text-danger" >*</span></label>

                            <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker" value="" name="flight_datetime_main" id="flight_datetime_main" type="text" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="aircraft_type_id_main">A/C Type</label>

                            <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="true" data-placeholder="Select A/C Type" data-allow-clear="true" id="aircraft_type_id_main" name="aircraft_type_id_main">
                                <option value="">Select</option>
                                @foreach ($aircrafts as $aircraft)
                                    <option value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="std_main">STD</label>

                            <input type="text" name="std_main" id="std_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50  datetimepicker-input" value="">
                        </div>

                        <div class="col-md-3 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0" for="sta_main">STA</label>

                            <input type="text" name="sta_main" id="sta_main" autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50  datetimepicker-input" value="">
                        </div>
                    </div>


                    <div class="col-sm-12"  style="text-align: right;">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label manualCreatedMainSubmitBtn">Submit</span>
                            <span class="indicator-progress">Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
    </div>
</div>