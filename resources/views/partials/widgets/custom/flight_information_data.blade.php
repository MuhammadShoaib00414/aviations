@push('styles')
    <style>
        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(0%) scale(0.8);
        }

        div.ms-options-wrap {
            width: 155px !important;
        }

        .input:focus~label,
        input:valid~label,
        select:valid~label,
        textarea:valid~label {
            transform: translateY(0%) scale(0.8);
        }

        div.ms-options-wrap {
            width: 155px !important;
        }

        .ms-has-selections {
            width: 100%;
            !important;
        }
    </style>
    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
@endpush
<div class="row">
    <div class="col-lg-3">
        <ul class="nav nav-tabs nav-line-tabs" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="true" href="#flightDetailsTab" data-bs-toggle="tab"
                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active">
                    Flight Details <span class="underline"></span>
                </a>
            </li>
            <li class="nav-item-inner ms-2" role="presentation">
                <a role="tab" aria-selected="false" href="#staffTabDetail" data-bs-toggle="tab"
                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
                    tabindex="-1" data-id="{{ $flight_details['flight']['id'] }}">
                    Staff <span class="underline"></span>
                </a>
            </li>
        </ul>
    </div>
    <div class="col-lg-9 d-flex justify-content-end align-items-end">
        <button type="button"
            class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetFiUpdate">Reset
            <i class="fa-refresh  fa-solid"></i></button>

        {{-- id="update_data_save" --}}
        <button type="button"
            class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-95px update_flight_data">Save<i
                class="fa-save fa-solid"></i></button>
    </div>
</div>

<input type="hidden" value="{{ $flight_details['flight']['id'] }}" id="flight_id">
<div id="loader" style="display:none;text-align: center;">
    <img src="https://media0.giphy.com/media/y1ZBcOGOOtlpC/200w.gif?cid=82a1493b7y99egos9cm4yks2287tujcyx51sgri7dhhvmzy1&ep=v1_gifs_related&rid=200w.gif&ct=g"
        alt="">
</div>

<div class="tab-content">
    <div class="tab-pane active" id="flightDetailsTab">
        <div class="row px-1">
            <div class="col-xl-3 col-xxl-2 w-xxl-300px col-sm-6 pe-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Airline / Operator</div>
                <div class="d-flex">


                    <div class="input-group">
                        <select autocomplete="off" class="form-select fs-8 h-25px input rounded"
                            data-close-on-select="false" data-placeholder="" data-allow-clear="true" id="airline_id"
                            data-control="select2">
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" class="airline-option"
                                    data-icao="{{ $airline->icao }}"
                                    data-iata="{{ empty($airline->iata) ? ' ' : $airline->iata }}"
                                    {{ $airline->id == $flight_details['airline_id'] ? 'selected' : '' }}>
                                    <span>{{ $airline->icao }}</span> |
                                    <span>{{ empty($airline->iata) ? ' ' : $airline->iata }}</span> |
                                    {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="addoperator">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width: 23px; height: 23px;"
                                viewBox="0 0 24 24" class="icon">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 w-lg-175px px-2 mt-3 ">
                <div class="table-heading-conf fw-semibold ps-2">
                    Flight No.
                </div>
                <div class="d-flex">
                    <div class="input-group">
                        <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                            data-placeholder="" data-allow-clear="true" id="flight_number" name="flight_number">
                            @foreach ($flight_numbers as $flight)
                                @php
                                    $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                    $airport_detail .= '-' . $flight->arrivalAirport?->iata_code ?? null;
                                    // $airport_detail = trim($airport_detail,'-');
                                    $flight_info = substr($flight->flight_info, 2);
                                @endphp
                                <option @selected($flight_details['flight']['master_id'] == $flight->id) value="{{ $flight->id }}">
                                    {{ $flight_info . ' ' . $airport_detail }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="addFlightNoFI">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                style="width: 23px; height: 23px;">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Callsign</div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        id="call_sign" value="{{ $flight_details['flight']['call_sign'] }}" />
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Date</div>
                <div class="input-group">
                    <input autocomplete="off"
                        class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker"
                        value="{{ $flight_details['scheduled_departure_date_format'] ? date('d-M-Y', strtotime($flight_details['scheduled_departure_date_format'])) : '' }}"
                        name="flight_datetime" id="flight_datetime" type="text" />
                </div>
            </div>
            <div class="col px-2 mt-3 ">
                <div class="table-heading-conf fw-semibold ps-2">A/C Type</div>
                <div class="d-flex">
                    <div class="input-group">
                        <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                            data-placeholder="" data-allow-clear="true" id="aircraft_type_id">
                            @if (isset($flight_details['aircraft']['aircraftType']['id']))
                                <option value="{{ $flight_details['aircraft']['aircraftType']['id'] }}">
                                    {{ $flight_details['aircraft']['aircraftType']['icao'] }}</option>
                            @elseif(isset($flight_details['flight']['aircraft_type_id']) && !empty($flight_details['flight']['aircraft_type_id']))
                                <option value="{{ $flight_details['aircraftType']['id'] }}">
                                    {{ $flight_details['aircraftType']['icao'] }}</option>
                            @else
                            @endif
                            @foreach ($aircraftTypes as $aircraftType)
                                <option value="{{ $aircraftType->id }}">{{ $aircraftType->icao }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="addAircraftTypeFI">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                style="width: 23px; height: 23px;">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">A/C REGN</div>
                <div class="d-flex">
                    <div class="input-group">
                        <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                            data-placeholder="" data-allow-clear="true" id="aircraft_regn_id">
                            @if (isset($flight_details['aircraft_id']))
                                <option selected value="{{ $flight_details['aircraft']['id'] }}">
                                    {{ $flight_details['aircraft']['name'] }}</option>
                            @else
                            @endif
                            @foreach ($aircrafts as $aircraft)
                                <option value="{{ $aircraft->id }}">{{ $aircraft->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                style="width: 23px; height: 23px;" data-bs-toggle="modal"
                                data-bs-target="#addaircraftRegn">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Gate</div>
                <div class="input-group">
                    @php
                        $gate = "";
                        if($flight_details['departure_airport']['handling_airport']){
                            $gate = $flight_details['flight']['gate'];
                        }elseif($flight_details['arrival_airport']['handling_airport']){
                            $gate = $flight_details['flight']['gate_dep'];
                        }
                    @endphp
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50" value="{{ $gate }}" id="gate" />
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Stand</div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        value="{{ $flight_details['flight']['pos'] }}" id="pos" />
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">Baggage Belt</div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        id="baggage" name="" value="{{ $flight_details['flight']['baggage'] }}" />
                </div>
            </div>
        </div>



        <div class="modal fade" id="adddelaycode" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-modal="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Delay Code
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-2">
                                <label class=" w-200px">Delay Code</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button class="submitButton ">Add</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-info"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addaircraftRegn" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-modal="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add A/C REGN
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-4">
                                <label class=" w-175px">A/C Type</label>
                                <div class="input-group ms-6">
                                    <select type="text" class="input rounded fs-8 h-20px mb-1"
                                        id="aircraft_type_id">
                                        @foreach ($aircraftTypes as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->iata_name }}-{{ $item->icao }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-12 d-flex mt-2">
                                <label class=" w-200px">A/C REGN</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="name">
                                    <input type="hidden" value="{{ $flight_details['airline_id'] }}"
                                        id="airline_id">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button class="submitButton lh-lg text-center" id="add_aircraft_registration">Add</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-info"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-sm-12 ">
                <div class="tables-structure mt-4 mx-0 h-lg-200px">
                    <div class=" mt-2">
                        <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">MVT</div>
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex"><span class="w-35px me-1">SOBT</span> | <span
                                        class="w-35px ms-3">STD</span></div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['std']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="std" id="std" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['std']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">EOBT</div> | <div class="w-35px ms-3">ETD</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['etd']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="etd" id="etd" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['etd']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">TSAT</div> | <div class="w-35px ms-3"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['tsat']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="tsat" id="tsat" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['tsat']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">TOBT</div> | <div class="w-35px ms-3"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['tobt']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="tobt" id="tobt" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['tobt']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">AOBT</div> | <div class="w-35px ms-3"> ATD</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['atd']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="atd" id="atd" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['atd']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">ETOT</div> | <div class="w-35px ms-3"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['etot']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="etot" id="etot" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['etot']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">CTOT</div> | <div class="w-35px ms-3"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['ctot']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="ctot" id="ctot" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['ctot']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">ATOT</div> | <div class="w-35px ms-3"> ABN</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['abn']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="abn" id="abn" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['abn']['date_time'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">SIBT</div> | <div class="w-35px ms-3">STA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['sta']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="sta" id="sta" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['sta']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">ELDT</div> | <div class="w-35px ms-3">ETA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['eta']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="eta" id="eta" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['eta']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">ALDT</div> | <div class="w-35px ms-3">TDN</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['tdn']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="tdn" id="tdn" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['tdn']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">EIBT</div> | <div class="w-35px ms-3"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['eibt']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="eibt" id="eibt" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['eibt']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-35px me-1">AIBT</div> | <div class="w-35px ms-3">ATA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true">{{ $flight_details['flight']['ata']['day_time'] }}
                                    </div>
                                    <input type="hidden" name="ata" id="ata" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="{{ $flight_details['flight']['ata']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-6 displayNone">
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-6">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1" data-bs-toggle="modal" class="mt-1"
                                        data-bs-target="#diversionmodal" />
                                    <span>DIV</span>
                                </label>
                            </div>
                            <div class="col-lg-2 col-sm-6 d-flex mt-6 ps-lg-0">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                        class="mt-1"data-bs-target="#rrmodal" />
                                    <span>RR</span>
                                </label>
                            </div>
                            <div class="col-lg-1 col-sm-6 d-flex mt-6 justify-content-end">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1"class="mt-1" data-bs-toggle="modal"
                                        data-bs-target="#frmodal" />
                                    <span>FR</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12 pe-0">
                <div class="tables-structure mt-4 mx-0 h-min-200px">
                    <div class=" d-flex mt-2">
                        <div class=" mx-0 h-min-200px">
                            <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                Delay Code
                            </div>
                            <div class="d-flex mt-3">
                                <div class="col-lg-6 col-sm-6">
                                    <div id="loop_delay">
                                        @if (isset($flight_delays) && count($flight_delays) > 0)
                                            @foreach ($flight_delays as $item)
                                                <div class="row ">
                                                    <div class="col-lg-6 col-sm-6 fs-8">Delay Code
                                                        <div class="d-flex">
                                                            <select type="text"
                                                                class="input rounded mb-1 fs-8 h-25px delay_code"
                                                                fdprocessedid="xwygei"
                                                                id="delay_code_{{ $item->id }}">
                                                                @foreach ($flight_delays as $sub)
                                                                    <option value="{{ $sub->id }}"
                                                                        @if ($sub->id == $item->id) selected @endif>
                                                                        {{ $sub->delay_code }}</option>
                                                                @endforeach
                                                            </select>
                                                            <div class="d-flex align-items-center mt-n1">
                                                                <a class="button bg-transparent border-0 ms-1"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#adddelaycode">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 24 24" class="icon "
                                                                        style="width: 23px;height: 23px;">
                                                                        <path
                                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                            stroke-width="1.5"></path>
                                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                                    </svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-sm-6 fs-8">
                                                        Delay Time
                                                        <input type="text" name="text" autocomplete="off"
                                                            class="input rounded mb-1 fs-8 h-25px border border-dark border-opacity-50 w-75 delay_time"
                                                            value="{{ $item->delay_date }}"
                                                            id="delay_date_{{ $item->id }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-6 fs-8">
                                                    Delay Codes
                                                    <div class="d-flex">
                                                        <select type="text"
                                                            class="input rounded mb-1 fs-8 h-25px delay-code-1 delay_code"></select>
                                                        <div class="d-flex align-items-center mt-n1">
                                                            <a class="button bg-transparent border-0 ms-1"
                                                                data-bs-toggle="modal" data-bs-target="#adddelaycode">
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    viewBox="0 0 24 24" class="icon "
                                                                    style="width: 23px;height: 23px;">
                                                                    <path
                                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                        stroke-width="1.5"></path>
                                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                                </svg>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-sm-6 fs-8">
                                                    Delay Time
                                                    <input type="text" name="text" autocomplete="off"
                                                        class="input rounded mb-1 w-75 fs-8 h-25px delay-time-1  border border-dark border-opacity-50 delay_time">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $atd = $flight_details['flight']['atd']['time'];
                                    $std = $flight_details['flight']['std']['time'];
                                    if ($atd !== '--' && $std !== '--') {
                                        $time1 = new DateTime($atd);
                                        $time2 = new DateTime($std);

                                        // Check if $atd is less than $std
                                        if ($time1 < $time2) {
                                            $interval = $time2->diff($time1); // Reverse the order to get a positive interval
                                            $hours = $interval->format('%h');
                                            $minutes = $interval->format('%i');
                                            $total_minutes = -($hours * 60 + $minutes); // Negate the result
                                        } else {
                                            $interval = $time1->diff($time2);
                                            $hours = $interval->format('%h');
                                            $minutes = $interval->format('%i');
                                            $total_minutes = $hours * 60 + $minutes;
                                        }

                                        // Check if the result is negative and display '--' if it is
                                        if ($total_minutes < 0) {
                                            $total_minutes = '--';
                                        }
                                    } else {
                                        $total_minutes = '--';
                                    }
                                @endphp
                                <div class="col-lg-2 col-sm-3 fs-8">Total Delay
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_minutes }}"
                                        class="input rounded mb-1 border border-dark fs-8 border-opacity-50 h-25px">
                                </div>
                                @php
                                    $flight_delays_count = count($flight_delays);
                                @endphp
                                <div class="col ps-2 mt-4 justify-content-end d-flex">
                                    <button class="h-20px w-50px submitButton submitButton-info"
                                        id="addRowBtn">Add</button>
                                    <button
                                        class="h-20px w-65px mx-0 submitButton-red submitButton removeButton">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-between">
            <div class="col-lg-3 col-sm-12 px-lg-0 ms-lg-5">
                <table class="inline-table border-0 mt-3" style="width:110%">
                    <thead>
                        <tr>
                            <th colspan="1" class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                A/C REG</th>
                            <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap"></th>
                            <th colspan="2"
                                class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap text-center">
                                {{ $flight_details['aircraft']['name'] }}
                            </th>
                            <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap"></th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                        <tr class="h-25px">
                            <th class="fw-semibold table-heading-conf ">A/C Type</th>
                            <th colspan="1" class="fw-semibold table-heading-conf text-center text-nowrap px-3">
                                @if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                    {{ $flight_details['aircraftType']['icao'] }}
                                @else
                                    {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                                @endif
                            </th>
                            <th colspan="2" class="fw-semibold table-heading-conf text-center px-4">
                                @if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                    {{ $flight_details['aircraftType']['iata'] }}
                                @else
                                    {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                                @endif
                            </th>
                            <th colspan="1" class=" fw-semibold table-heading-conf text-center text-nowrap">
                                {{ $flight_details['airline']['iata'] }}-@if ($flight_details['flight']['aircraft_type_id'] != null and $flight_details['flight']['aircraft_type_id'] != 0)
                                    {{ $flight_details['aircraftType']['iata'] }}
                                @else
                                    {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                                @endif
                            </th>
                        </tr>
                        <tr class="fw-semibold table-heading-conf h-20px">
                            <td colspan="5">Config</td>
                        </tr>
                        <tr class="fs-8 fw-normal text-center">
                            <td class="border-0"></td>
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <td class="border-0">F</td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] != null)
                                <td class="border-0">J</td>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                                <td class="border-0">C</td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_s'] != null)
                                <td class="border-0">S</td>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                                <td class="border-0">W</td>
                            @elseif($flight_details['flight']['capacity_r'] != null)
                                <td class="border-0">R</td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            @if ($flight_details['flight']['capacity_m'] != null)
                                <td class="border-0">M</td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="border-0">Y</td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="border-0">Y</td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif
                            <td class="border-0">Total</td>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class=" text-dark fs-8">CAP</td>
                            <input type="hidden" value="{{ $flight_details['aircraft']['id'] }}" id="aircraft_id">
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_a'] }}" id="aircraft_config_a">
                                </td>
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        disabled>
                                </td>
                            @endif

                            @if ($flight_details['flight']['capacity_j'] == null)
                                @if ($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['aircraft']['config_c'] }}"
                                            id="aircraft_config_c">
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @else
                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['aircraft']['config_c'] }}"
                                            id="aircraft_config_c">
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif
                            @endif

                            {{-- Remaining --}}
                            @if ($flight_details['flight']['capacity_r'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        disabled>
                                </td>
                            @endif
                            {{-- Remaining --}}

                            @if ($flight_details['flight']['capacity_s'] == null)
                                @if ($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['aircraft']['config_w'] }}"
                                            id="aircraft_config_w">
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif

                            @else
                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $flight_details['aircraft']['config_w'] }}"
                                            id="aircraft_config_w">
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @endif

                            @endif

                            <!-- Capacity Y or M -->
                            @if ($flight_details['flight']['capacity_m'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_y'] }}" id="aircraft_config_y">
                                </td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_y'] }}" id="aircraft_config_y">
                                </td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_y'] }}" id="aircraft_config_y">
                                </td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif

                            <td class="border-0 text-center">
                                @php
                                    $config_a = (int) ($flight_details['aircraft']['config_a'] ?? 0);
                                    $config_c = (int) ($flight_details['aircraft']['config_c'] ?? 0);
                                    $config_w = (int) ($flight_details['aircraft']['config_w'] ?? 0);
                                    $config_y = (int) ($flight_details['aircraft']['config_y'] ?? 0);

                                    $cap_total = $config_a + $config_c + $config_w + $config_y;
                                @endphp

                                <input type="text" name="text" autocomplete="off"   value="{{ $cap_total }}"
                                    class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8" disabled>
                            </td>
                        </tr>
                        <tr class="h-55px">
                            <td class="text-dark fs-8">CFG</td>

                            <!-- Capacity F -->
                            @if ($flight_details['flight']['capacity_f'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_f'] }}" id="cfg_capacity_a">
                                </td>
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['aircraft']['config_a'] }}" id="cfg_capacity_a">
                                </td>
                            @endif


                            <!-- Capacity J or C -->
                            @if ($flight_details['flight']['capacity_j'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_j'] }}" id="cfg_capacity_j">
                                </td>
                            @elseif ($flight_details['flight']['capacity_c'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_c'] }}" id="cfg_capacity_c">
                                </td>
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['aircraft']['config_c'] }}" id="cfg_capacity_c">
                                </td>
                            @endif

                            <!-- Capacity S or W -->
                            @if ($flight_details['flight']['capacity_s'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_s'] }}" id="cfg_capacity_s">
                                </td>
                            @elseif ($flight_details['flight']['capacity_w'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_w'] }}" id="cfg_capacity_w">
                                </td>
                            @elseif ($flight_details['flight']['capacity_r'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_r'] }}" id="cfg_capacity_r">
                                </td>
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['aircraft']['config_w'] }}" id="cfg_capacity_w">
                                </td>
                            @endif

                            <!-- Capacity Y or M -->
                            @if ($flight_details['flight']['capacity_m'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_m'] }}" id="cfg_capacity_m">
                                </td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_y'] }}" id="cfg_capacity_y">
                                </td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        value="{{ $flight_details['flight']['capacity_y'] }}" id="cfg_capacity_y">
                                </td>
                            @else
                                <td class="border-0 d-none"></td>
                            @endif
                            <td class="border-0 text-center">
                                @php
                                    $total_capacity = 0;
                                    if ($flight_details['flight']['capacity_f'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_f'];
                                    }
                                    if ($flight_details['flight']['capacity_j'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_j'];
                                    }
                                    if ($flight_details['flight']['capacity_s'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_s'];
                                    }
                                    if ($flight_details['flight']['capacity_m'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_m'];
                                    }
                                    if ($flight_details['flight']['capacity_y'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_y'];
                                    }
                                    if ($flight_details['flight']['capacity_w'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_w'];
                                    }
                                    if ($flight_details['flight']['capacity_c'] != null) {
                                        $total_capacity += $flight_details['flight']['capacity_c'];
                                    }

                                @endphp
                                <input type="text" name="text" autocomplete="off"  value="{{ $total_capacity }}" id="total_capacity"
                                    class="capacity-input border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8" disabled>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-3 col-sm-12 px-lg-0">
                <div class=" mt-2 mx-0 h-175px">
                    <table class=" inline-table h-175px " style="width:110%">
                        <thead>
                            <tr>
                                <th colspan="7"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">Booked Pax
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                                <td class="border-0"></td>

                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0">F</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0">J</td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0">C</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0">S</td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0">W</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0">M</td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0">Y</td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0">Y</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 fw-bold">Total</td>
                                <td class="border-0">INF</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @php
                                    $booked_pax_row1_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>

                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_a_booked" autocomplete="off"
                                            class="bookpax-input book-a-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_a_booked'] }}"
                                            id="pax_a_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_a_booked'],
                                            )
                                                ? $flight_details['flight']['pax_a_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="pax_a_booked" autocomplete="off"
                                            class="bookpax-input book-a-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_c_booked" autocomplete="off"
                                            class="bookpax-input book-b-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_c_booked'] }}"
                                            id="pax_c_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_c_booked'],
                                            )
                                                ? $flight_details['flight']['pax_c_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_c_booked" autocomplete="off"
                                            class="bookpax-input book-b-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_c_booked'] }}"
                                            id="pax_c_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_c_booked'],
                                            )
                                                ? $flight_details['flight']['pax_c_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_w_booked" autocomplete="off"
                                            class="bookpax-input book-c-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_w_booked'] }}"
                                            id="pax_w_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_w_booked'],
                                            )
                                                ? $flight_details['flight']['pax_w_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_w_booked" autocomplete="off"
                                            class="bookpax-input book-c-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_w_booked'] }}"
                                            id="pax_w_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_w_booked'],
                                            )
                                                ? $flight_details['flight']['pax_w_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_y_booked" autocomplete="off"
                                            class="bookpax-input book-d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                            id="pax_y_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_y_booked'],
                                            )
                                                ? $flight_details['flight']['pax_y_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_y_booked" autocomplete="off"
                                            class="bookpax-input book-d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                            id="pax_y_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_y_booked'],
                                            )
                                                ? $flight_details['flight']['pax_y_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        <input type="text" name="pax_y_booked" autocomplete="off"
                                            class="bookpax-input book-d-pax border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                            placeholder="-" value="{{ $flight_details['flight']['pax_y_booked'] }}"
                                            id="pax_y_booked">
                                        @php
                                            $booked_pax_row1_total += is_numeric(
                                                $flight_details['flight']['pax_y_booked'],
                                            )
                                                ? $flight_details['flight']['pax_y_booked']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" id="bookpax_total"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        placeholder="-" value="{{ $booked_pax_row1_total }}">
                                </td>

                                <td class="border-0 text-center">
                                    <input type="text" name="pax_inf_booked" autocomplete="off"
                                        class="booked-inf border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                        placeholder="-" value="{{ $flight_details['flight']['pax_inf_booked'] }}"
                                        id="pax_inf_booked">
                                </td>
                            </tr>

                            <tr>
                                @php
                                    $booked_pax_row2_total = 0;
                                @endphp

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_a_booked_sector"
                                                value="{{ $item->pax_a_booked }}" autocomplete="off"
                                                class="book-a-pax border  border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_a_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_a_booked)
                                                ? $item->pax_a_booked
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_c_booked_sector"
                                                value="{{ $item->pax_c_booked }}" autocomplete="off"
                                                class="book-b-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_c_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_c_booked)
                                                ? $item->pax_c_booked
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_w_booked_sector"
                                                value="{{ $item->pax_w_booked }}" autocomplete="off"
                                                class="book-c-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_w_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_w_booked)
                                                ? $item->pax_w_booked
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="book-d-pax border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_y_booked_sector"
                                                value="{{ $item->pax_y_booked }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_y_booked_sector">
                                        </td>
                                        @php
                                            $booked_pax_row2_total += is_numeric($item->pax_y_booked)
                                                ? $item->pax_y_booked
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $booked_pax_row2_total }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="pax_inf_booked_sector"
                                                value="{{ $item->pax_inf_booked }}" autocomplete="off"
                                                class="bookINFTotal border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_inf_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif
                            </tr>

                            <tr>
                                @php
                                    $booked_pax_final_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap">Total</td>

                                @if ($flight_details['flight']['capacity_f'] != null)
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_a_booked'])
                                                    ? $item['pax_a_booked']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_a_booked'])
                                            ? $flight_details['flight']['pax_a_booked']
                                            : 0;
                                        $booked_pax_final_total += $total_value;
                                    @endphp
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" placeholder="-" id="bookpaxatotal"
                                            value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            disabled>
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null || $flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_c_booked'])
                                                        ? $item['pax_c_booked']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_c_booked'])
                                                ? $flight_details['flight']['pax_c_booked']
                                                : 0;
                                            $booked_pax_final_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" placeholder="-" id="bookpaxbtotal"
                                            value="{{ $total_value == 0 ? '' : $total_value }}" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null || $flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_booked'])
                                                        ? $item['pax_w_booked']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_booked'])
                                                ? $flight_details['flight']['pax_w_booked']
                                                : 0;
                                            $booked_pax_final_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off" id="bookpaxctotal"
                                            value="{{ $total_value == 0 ? '' : $total_value }}" placeholder="-"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            disabled>
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if (
                                    $flight_details['flight']['capacity_m'] != null ||
                                        $flight_details['flight']['capacity_y'] != null ||
                                        $flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_booked'])
                                                        ? $item['pax_y_booked']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_booked'])
                                                ? $flight_details['flight']['pax_y_booked']
                                                : 0;
                                            $booked_pax_final_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off" id="bookpaxdtotal"
                                            value="{{ $total_value == 0 ? '' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            placeholder="-">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" id="all_book_pax_total"
                                        value="{{ $booked_pax_final_total == 0 ? '' : $booked_pax_final_total }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-">
                                </td>

                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_inf_booked'])
                                                    ? $item['pax_inf_booked']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_booked'])
                                            ? $flight_details['flight']['pax_inf_booked']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '' : $total_value }}" id="bookedINFTotal"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        placeholder="-">
                                </td>
                            </tr>

                            <tr class="">
                                @php
                                    $available_pax_total = 0;
                                @endphp
                                <td class="fs-9 text-dark">Available</td>

                                {{-- First Class (F) Available --}}
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_f = 0;
                                            // Add main flight booked passengers
                                            $booked_total_f += is_numeric($flight_details['flight']['pax_a_booked'])
                                                ? $flight_details['flight']['pax_a_booked'] : 0;

                                            // Add sector passengers if exists
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_f += is_numeric($item->pax_a_booked) ? $item->pax_a_booked : 0;
                                                }
                                            }

                                            $available_f = intval($flight_details['flight']['capacity_f']) - $booked_total_f;
                                            $available_pax_total += $available_f;
                                        @endphp
                                        <input type="text" name="available_f" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_f <= 0 ? '-' : $available_f }}" readonly>
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="available_f" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="-" readonly>
                                    </td>
                                @endif

                                {{-- Business Class (J/C) Available --}}
                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_j = 0;
                                            $booked_total_j += is_numeric($flight_details['flight']['pax_c_booked'])
                                                ? $flight_details['flight']['pax_c_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_j += is_numeric($item->pax_c_booked) ? $item->pax_c_booked : 0;
                                                }
                                            }

                                            $available_j = intval($flight_details['flight']['capacity_j']) - $booked_total_j;
                                            $available_pax_total += $available_j;
                                        @endphp
                                        <input type="text" name="available_j" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_j <= 0 ? '-' : $available_j }}" readonly>
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_c = 0;
                                            $booked_total_c += is_numeric($flight_details['flight']['pax_c_booked'])
                                                ? $flight_details['flight']['pax_c_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_c += is_numeric($item->pax_c_booked) ? $item->pax_c_booked : 0;
                                                }
                                            }

                                            $available_c = intval($flight_details['flight']['capacity_c']) - $booked_total_c;
                                            $available_pax_total += $available_c;
                                        @endphp
                                        <input type="text" name="available_c" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_c <= 0 ? '-' : $available_c }}" readonly>
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="available_jc" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="-" readonly>
                                    </td>
                                @endif

                                {{-- Premium Economy (S/W) Available --}}
                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_s = 0;
                                            $booked_total_s += is_numeric($flight_details['flight']['pax_w_booked'])
                                                ? $flight_details['flight']['pax_w_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_s += is_numeric($item->pax_w_booked) ? $item->pax_w_booked : 0;
                                                }
                                            }

                                            $available_s = intval($flight_details['flight']['capacity_s']) - $booked_total_s;
                                            $available_pax_total += $available_s;
                                        @endphp
                                        <input type="text" name="available_s" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_s <= 0 ? '-' : $available_s }}" readonly>
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_w = 0;
                                            $booked_total_w += is_numeric($flight_details['flight']['pax_w_booked'])
                                                ? $flight_details['flight']['pax_w_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_w += is_numeric($item->pax_w_booked) ? $item->pax_w_booked : 0;
                                                }
                                            }

                                            $available_w = intval($flight_details['flight']['capacity_w']) - $booked_total_w;
                                            $available_pax_total += $available_w;
                                        @endphp
                                        <input type="text" name="available_w" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_w <= 0 ? '-' : $available_w }}" readonly>
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="available_sw" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="-" readonly>
                                    </td>
                                @endif

                                {{-- Economy Class (M/Y) Available --}}
                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_m = 0;
                                            $booked_total_m += is_numeric($flight_details['flight']['pax_y_booked'])
                                                ? $flight_details['flight']['pax_y_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_m += is_numeric($item->pax_y_booked) ? $item->pax_y_booked : 0;
                                                }
                                            }

                                            $available_m = intval($flight_details['flight']['capacity_m']) - $booked_total_m;
                                            $available_pax_total += $available_m;
                                        @endphp
                                        <input type="text" name="available_m" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_m <= 0 ? '-' : $available_m }}" readonly>
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_y = 0;
                                            $booked_total_y += is_numeric($flight_details['flight']['pax_y_booked'])
                                                ? $flight_details['flight']['pax_y_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_y += is_numeric($item->pax_y_booked) ? $item->pax_y_booked : 0;
                                                }
                                            }

                                            $available_y = intval($flight_details['flight']['capacity_y']) - $booked_total_y;
                                            $available_pax_total += $available_y;
                                        @endphp
                                        <input type="text" name="available_y" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_y <= 0 ? '-' : $available_y }}" readonly>
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        @php
                                            $booked_total_ldm = 0;
                                            $booked_total_ldm += is_numeric($flight_details['flight']['pax_y_booked'])
                                                ? $flight_details['flight']['pax_y_booked'] : 0;

                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $booked_total_ldm += is_numeric($item->pax_y_booked) ? $item->pax_y_booked : 0;
                                                }
                                            }

                                            $available_ldm = intval($flight_details['flight']['capacity_y']) - $booked_total_ldm;
                                            $available_pax_total += $available_ldm;
                                        @endphp
                                        <input type="text" name="available_ldm" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="{{ $available_ldm <= 0 ? '-' : $available_ldm }}" readonly>
                                    </td>
                                @else
                                    <td class="border-0 text-center d-none">
                                        <input type="text" name="available_my" autocomplete="off"
                                               class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                               value="-" readonly>
                                    </td>
                                @endif

                                {{-- Total Available --}}
                                <td class="border-0 text-center">
                                    <input type="text" name="available_total" autocomplete="off" id="available_total"
                                           value="{{ $available_pax_total <= 0 ? '-' : $available_pax_total }}"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                           readonly>
                                </td>

                                {{-- Infant Available (usually same as booked or empty) --}}
                                <td class="border-0 text-center">
                                    <input type="text" name="available_infant" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px fs-8"
                                           value="-" readonly>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="table-responsive payloadTableMain">
                    <table class=" inline-table w-100 h-175px mt-2">
                        <thead>
                            <tr>
                                <th colspan="8"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">Actual Pax
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                                <td class="border-0"></td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0">F</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0">J</td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0">C</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0">S</td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0">W</td>
                                @elseif($flight_details['flight']['capacity_r'] != null)
                                    <td class="border-0">R</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0">M</td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0">Y</td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0">Y</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                <td class="border-0 fw-bold">Total</td>
                                <td class="border-0">INF</td>
                                <td class="border-0">JMP</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fs-9 text-dark text-nowrap ">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_a_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_a_actual">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_c_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_c_actual">

                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_c_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_c_actual">

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_w_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_w_actual">

                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_w_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_w_actual">

                                    </td>
                                @elseif($flight_details['flight']['capacity_r'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text"
                                            value="{{ $flight_details['flight']['pax_w_actual'] }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="pax_w_actual">

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_mvt_total'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @else
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_y_actual'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @endif

                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_mvt_total'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @else
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_y_actual'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @endif

                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_mvt_total'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @else
                                            <input type="text" name="text"
                                                value="{{ $flight_details['flight']['pax_y_actual'] }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                                id="pax_y_actual">
                                        @endif

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 text-center">
                                    <?php
                                    $actual_pax_row1_total = 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_a_actual'] != '' && $flight_details['flight']['pax_a_actual'] != '-' ? $flight_details['flight']['pax_a_actual'] : 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_c_actual'] != '' && $flight_details['flight']['pax_c_actual'] != '-' ? $flight_details['flight']['pax_c_actual'] : 0;

                                    $actual_pax_row1_total += $flight_details['flight']['pax_w_actual'] != '' && $flight_details['flight']['pax_w_actual'] != '-' ? $flight_details['flight']['pax_w_actual'] : 0;

                                    if ($flight_details['airline']['flag_mvt_ldm'] == 1) {
                                        $actual_pax_row1_total += $flight_details['flight']['pax_mvt_total'] != '' && $flight_details['flight']['pax_mvt_total'] != '-' ? $flight_details['flight']['pax_mvt_total'] : 0;
                                    } else {
                                        $actual_pax_row1_total += $flight_details['flight']['pax_y_actual'] != '' && $flight_details['flight']['pax_y_actual'] != '-' ? $flight_details['flight']['pax_y_actual'] : 0;
                                    }
                                    ?>
                                    <input type="text" name="text" value="{{ $actual_pax_row1_total }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                        id="pax_inf_actual">

                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $flight_details['flight']['pax_jmp_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
                            </tr>
                            <tr>
                                @php
                                    $actual_pax_row2_total = 0;
                                @endphp
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap ">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            @php
                                                $actual_pax_row2_total += is_numeric($item->pax_a_actual)
                                                    ? $item->pax_a_actual
                                                    : 0;
                                            @endphp
                                            <input type="text" name="text"
                                                value="{{ $item->pax_a_actual }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_a_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        @php
                                            $actual_pax_row2_total += is_numeric($item->pax_c_actual)
                                                ? $item->pax_c_actual
                                                : 0;
                                        @endphp
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_c_actual }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_c_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        @php
                                            $actual_pax_row2_total += is_numeric($item->pax_w_actual)
                                                ? $item->pax_w_actual
                                                : 0;
                                        @endphp
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_w_actual }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_w_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        @php
                                            $actual_pax_row2_total += is_numeric($item->pax_y_actual)
                                                ? $item->pax_y_actual
                                                : 0;
                                        @endphp
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_y_actual }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_y_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text"
                                                value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="{{ $actual_pax_row2_total > 0 ? $actual_pax_row2_total : '-' }}"
                                            disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_inf_actual }}" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_inf_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value=""
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                            </tr>
                            <tr>
                                @php
                                    $actual_pax_row3_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap">Total</td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_a_actual'])
                                                        ? $item['pax_a_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                                ? $flight_details['flight']['pax_a_actual']
                                                : 0;

                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_c_actual'])
                                                        ? $item['pax_c_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                                ? $flight_details['flight']['pax_c_actual']
                                                : 0;

                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_c_actual'])
                                                        ? $item['pax_c_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                                ? $flight_details['flight']['pax_c_actual']
                                                : 0;

                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @elseif($flight_details['flight']['capacity_r'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                            $actual_pax_row3_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $actual_pax_row3_total }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>

                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                    ? $item['pax_inf_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                            ? $flight_details['flight']['pax_inf_actual']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>

                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value="{{ $flight_details['flight']['pax_jmp_actual'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                            <tr>
                                @php
                                    $actual_pax_row4_total = 0;
                                @endphp
                                <td class="fs-9 text-dark">Available</td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_a_actual'])
                                                        ? $item['pax_a_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                                ? $flight_details['flight']['pax_a_actual']
                                                : 0;
                                        @endphp
                                        @php
                                            $result = intval($flight_details['flight']['capacity_f']) - $total_value;
                                            $actual_pax_row4_total += $result;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $result == 0 ? '-' : $result }}">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif


                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_c_actual'])
                                                        ? $item['pax_c_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                                ? $flight_details['flight']['pax_c_actual']
                                                : 0;
                                        @endphp
                                        @if ($flight_details['flight']['capacity_j'] == null)
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_c']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @else
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_j']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @endif

                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_c_actual'])
                                                        ? $item['pax_c_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                                ? $flight_details['flight']['pax_c_actual']
                                                : 0;
                                        @endphp
                                        @if ($flight_details['flight']['capacity_j'] == null)
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_c']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @else
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_j']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @endif

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif


                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                        @endphp
                                        @if ($flight_details['flight']['capacity_s'] == null)
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_w']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @else
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_s']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @endif
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                        @endphp
                                        @if ($flight_details['flight']['capacity_s'] == null)
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_w']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @else
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_s']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">
                                        @endif
                                    </td>
                                {{-- New --}}
                                @elseif($flight_details['flight']['capacity_r'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_w_actual'])
                                                        ? $item['pax_w_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                                ? $flight_details['flight']['pax_w_actual']
                                                : 0;
                                        @endphp
                                        @if ($flight_details['flight']['capacity_r'] |= null)
                                            @php
                                                $result =
                                                    intval($flight_details['flight']['capacity_r']) - $total_value;
                                                $actual_pax_row4_total += $result;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ $result == 0 ? '-' : $result }}">

                                        @endif
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif



                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                        @endphp

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @elseif($flight_details['flight']['capacity_m'] == null)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @else
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_m']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                                        @endif
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                        @endphp

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @elseif($flight_details['flight']['capacity_m'] == null)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @else
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_m']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                                        @endif
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                    $total_value += is_numeric($item['pax_y_actual'])
                                                        ? $item['pax_y_actual']
                                                        : 0;
                                                }
                                            }
                                            $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                                ? $flight_details['flight']['pax_y_actual']
                                                : 0;
                                        @endphp

                                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @elseif($flight_details['flight']['capacity_m'] == null)
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_y']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">
                                        @else
                                            @php
                                                $actual_pax_row4_total +=
                                                    intval($flight_details['flight']['capacity_m']) - $total_value;
                                            @endphp
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">
                                        @endif
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif


                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $actual_pax_row4_total }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="modal fade" id="diversionmodal" tabindex="-1" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px"> DIVERSION
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-6 d-flex mt-2">
                                <label class="  w-125px">Airport <span class="required"></span></label>
                                <div class="input-group">
                                    <input type="text" name="div_airport" id="div_airport" required
                                        class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <label class="mt-2">Flight to Original Destination</label>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">PTD</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="ptd_airport" id="ptd_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input"
                                        value="">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">PTA</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="pta_airport" id="pta_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ETD</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="etd_airport" id="etd_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ETA</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="eta_airport" id="eta_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ATD</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="atd_airport" id="atd_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ATA</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="ata_airport" id="ata_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">TDN</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="tdn_airport" id="tdn_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ABN</label>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view"
                                        style="display: flex;align-items: center;height: 20px;"
                                        contenteditable="true"></div>
                                    <input type="hidden" name="abn_airport" id="abn_airport" autocomplete="off"
                                        class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button id="div_update" class="submitButton">Update</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-info"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="rrmodal" tabindex="-1" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px">
                            RR.
                        </h5>

                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">EIBT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ATA</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button class="submitButton">Update</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-info"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="frmodal" tabindex="-1" aria-labelledby="toddlersLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                height="35px">
                            FR.
                        </h5>

                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">

                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ETD</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ETA</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ATD</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ATA</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">TDN</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ABN</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">ETOT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">CTOT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">TOBT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">EIBT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">TSAT</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button class="submitButton">Update</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-info"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-between">
            <div class="col-lg-3 col-sm-12 px-lg-0 ms-lg-5">
                <div class="table-responsive payloadTableMain">
                    <table class=" inline-table mt-4 min-h-175px" style="width:110%">
                        <thead>
                            <tr>
                                <th colspan="7"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                    Catering</th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                                <td class="border-0"></td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0">F</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0">J</td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0">C</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0">S</td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0">W</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0">M</td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0">Y</td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0">Y</td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 fw-bold">Total</td>
                                <td class="border-0">INF</td>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $catering_row1_total = 0;
                            @endphp
                            <tr>
                                <td class="fs-9 text-dark text-nowrap ">
                                    STD MEAL
                                </td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_f'] }}"
                                            id="std_meal_f">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_f'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_f']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_c'] }}"
                                            id="std_meal_c">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_c']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_c'] }}"
                                            id="std_meal_c">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_c']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif



                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_w'] }}"
                                            id="std_meal_w">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_w']
                                                : 0;
                                        @endphp
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_w'] }}"
                                            id="std_meal_w">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_w']
                                                : 0;
                                        @endphp
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                            id="std_meal_y">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                            id="std_meal_y">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            value="{{ $flight_details['flight']['catering']['std_meal_y'] }}"
                                            id="std_meal_y">
                                        @php
                                            $catering_row1_total += is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif

                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $catering_row1_total == 0 ? '-' : $catering_row1_total }}"
                                        id=" ">
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['catering']['std_meal_inf'] }}"
                                        id="std_meal_inf">

                                </td>
                            </tr>

                            <tr>
                                @php
                                    $catering_row2_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap border-0">
                                    SPCL MEAL
                                </td>
                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input f-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_f'] }}"
                                               id="spcl_meal_f">

                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_f'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_f']
                                                : 0;
                                        @endphp

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                               id="spcl_meal_c">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_c']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input c-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                               id="spcl_meal_c">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_c']
                                                : 0;
                                        @endphp

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                               id="spcl_meal_w">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_w']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input w-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                               id="spcl_meal_w">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_w']
                                                : 0;
                                        @endphp

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                               id="spcl_meal_y">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                               id="spcl_meal_y">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">

                                        <input type="text" name="text" autocomplete="off"
                                               class="spcl-input y-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                               value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                               id="spcl_meal_y">
                                        @php
                                            $catering_row2_total += is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                        @endphp

                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                           value="{{ $catering_row2_total == 0 ? '-' : $catering_row2_total }}"
                                           id="spcl_total" disabled>

                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                           class="inf-input border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                           value="{{ $flight_details['flight']['catering']['spcl_meal_inf'] }}"
                                           id="spcl_meal_inf">

                                </td>
                            </tr>

                            <tr>
                                @php
                                    $catering_total = 0;
                                @endphp
                                <td class="fs-9 text-dark">Total</td>


                                @if ($flight_details['flight']['capacity_f'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_f = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_f'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_f']
                                                : 0;
                                            $spcl_meal_f = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_f'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_f']
                                                : 0;
                                            $total_value = $std_meal_f + $spcl_meal_f;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif


                                @if ($flight_details['flight']['capacity_j'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_c = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_c']
                                                : 0;
                                            $spcl_meal_c = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_c']
                                                : 0;
                                            $total_value = $std_meal_c + $spcl_meal_c;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_c = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_c']
                                                : 0;
                                            $spcl_meal_c = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_c'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_c']
                                                : 0;
                                            $total_value = $std_meal_c + $spcl_meal_c;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif




                                @if ($flight_details['flight']['capacity_s'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_w = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_w']
                                                : 0;
                                            $spcl_meal_w = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_w']
                                                : 0;
                                            $total_value = $std_meal_w + $spcl_meal_w;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_w = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_w']
                                                : 0;
                                            $spcl_meal_w = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_w'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_w']
                                                : 0;
                                            $total_value = $std_meal_w + $spcl_meal_w;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif



                                @if ($flight_details['flight']['capacity_m'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                            $spcl_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                            $total_value = $std_meal_y + $spcl_meal_y;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                            $spcl_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                            $total_value = $std_meal_y + $spcl_meal_y;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                    <td class="border-0 text-center">
                                        @php
                                            $total_value = 0;
                                            $std_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['std_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['std_meal_y']
                                                : 0;
                                            $spcl_meal_y = is_numeric(
                                                $flight_details['flight']['catering']['spcl_meal_y'],
                                            )
                                                ? $flight_details['flight']['catering']['spcl_meal_y']
                                                : 0;
                                            $total_value = $std_meal_y + $spcl_meal_y;
                                            $catering_total += $total_value;
                                        @endphp
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                                    </td>
                                @else
                                    <td class="border-0 d-none"></td>
                                @endif


                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $catering_total == 0 ? '-' : $catering_total }}">
                                </td>
                                <td class="border-0 text-center">

                                    @php
                                        $inf_total = 0;
                                        $std_meal_inf = is_numeric($flight_details['flight']['catering']['std_meal_inf'])
                                            ? $flight_details['flight']['catering']['std_meal_inf']
                                            : 0;
                                        $spcl_meal_inf = is_numeric($flight_details['flight']['catering']['spcl_meal_inf'])
                                            ? $flight_details['flight']['catering']['spcl_meal_inf']
                                            : 0;
                                        $inf_total = $std_meal_inf + $spcl_meal_inf;
                                    @endphp

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                           value="{{ $inf_total == 0 ? '-' : $inf_total }}" disabled>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-3 col-sm-12 px-lg-0">
                <table class=" inline-table mt-4 min-h-150px" style="width:110%">
                    <thead>
                        <tr>
                            <th colspan="7"
                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                Zone Seating
                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                        <tr class="fs-8 fw-normal text-center">
                            <td class="border-0"></td>
                            <td class="border-0">OA</td>
                            <td class="border-0">OB</td>
                            <td class="border-0">OC</td>
                            <td class="border-0">OD</td>
                            <td class="border-0">OE</td>
                            <td class="border-0">Total</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            @php
                                $zone_seating_row1_total = 0;
                            @endphp
                            <td class="fs-9 text-dark text-nowrap">
                                {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['zone_seating']['oa'] }}" id="oa">
                                @php
                                    $zone_seating_row1_total += is_numeric(
                                        $flight_details['flight']['zone_seating']['oa'],
                                    )
                                        ? $flight_details['flight']['zone_seating']['oa']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['zone_seating']['ob'] }}" id="ob">
                                @php
                                    $zone_seating_row1_total += is_numeric(
                                        $flight_details['flight']['zone_seating']['ob'],
                                    )
                                        ? $flight_details['flight']['zone_seating']['ob']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['zone_seating']['oc'] }}" id="oc">
                                @php
                                    $zone_seating_row1_total += is_numeric(
                                        $flight_details['flight']['zone_seating']['oc'],
                                    )
                                        ? $flight_details['flight']['zone_seating']['oc']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['zone_seating']['od'] }}" id="od">
                                @php
                                    $zone_seating_row1_total += is_numeric(
                                        $flight_details['flight']['zone_seating']['od'],
                                    )
                                        ? $flight_details['flight']['zone_seating']['od']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $flight_details['flight']['zone_seating']['oe'] }}" id="oe">
                                @php
                                    $zone_seating_row1_total += is_numeric(
                                        $flight_details['flight']['zone_seating']['oe'],
                                    )
                                        ? $flight_details['flight']['zone_seating']['oe']
                                        : 0;
                                @endphp
                            </td>
                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    value="{{ $zone_seating_row1_total == 0 ? '-' : $zone_seating_row1_total }}"
                                    id=" ">

                            </td>
                        </tr>
                        <tr>
                            @php
                                $zone_seating_row2_total = 0;
                            @endphp
                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="fs-9 text-dark text-nowrap">
                                        {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                    </td>
                                @endforeach
                            @else
                                <td class="fs-9 text-dark text-nowrap text-center d-none">

                                </td>
                            @endif

                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value="{{ $item->oa }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="oa_sector">
                                    </td>
                                    @php
                                        $zone_seating_row2_total += is_numeric($item->oa) ? $item->oa : 0;
                                    @endphp
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif


                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value="{{ $item->ob }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="ob_sector">
                                    </td>
                                    @php
                                        $zone_seating_row2_total += is_numeric($item->ob) ? $item->ob : 0;
                                    @endphp
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif


                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value="{{ $item->oc }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="oc_sector">
                                    </td>
                                    @php
                                        $zone_seating_row2_total += is_numeric($item->oc) ? $item->oc : 0;
                                    @endphp
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif


                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value="{{ $item->od }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="od_sector">
                                    </td>
                                    @php
                                        $zone_seating_row2_total += is_numeric($item->od) ? $item->od : 0;
                                    @endphp
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif


                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value="{{ $item->oe }}"
                                            autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="oe_sector">
                                    </td>
                                    @php
                                        $zone_seating_row2_total += is_numeric($item->oe) ? $item->oe : 0;
                                    @endphp
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif
                            @if ($flight_details['flight']['sector_ldm'] != '[]')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" value=" " autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                            id="{{ $zone_seating_row2_total == 0 ? '-' : $zone_seating_row2_total }}">
                                    </td>
                                @endforeach
                            @else
                                <td class="border-0 text-center d-none">
                                    <input type="text" name="text" value="-" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        disabled>
                                </td>
                            @endif

                        </tr>
                        <tr>
                            @php
                                $zone_seating_total = 0;
                            @endphp
                            <td class="fs-9 text-dark">Total</td>
                            <td class="border-0 text-center">
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['oa']) ? $item['oa'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['zone_seating']['oa'])
                                        ? $flight_details['flight']['zone_seating']['oa']
                                        : 0;
                                    $zone_seating_total += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                            </td>
                            <td class="border-0 text-center">
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['ob']) ? $item['ob'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['zone_seating']['ob'])
                                        ? $flight_details['flight']['zone_seating']['ob']
                                        : 0;
                                    $zone_seating_total += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                            </td>
                            <td class="border-0 text-center">
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['oc']) ? $item['oc'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['zone_seating']['oc'])
                                        ? $flight_details['flight']['zone_seating']['oc']
                                        : 0;
                                    $zone_seating_total += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                            </td>
                            <td class="border-0 text-center">
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['od']) ? $item['od'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['zone_seating']['od'])
                                        ? $flight_details['flight']['zone_seating']['od']
                                        : 0;
                                    $zone_seating_total += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                            </td>
                            <td class="border-0 text-center">
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['oe']) ? $item['oe'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['zone_seating']['oe'])
                                        ? $flight_details['flight']['zone_seating']['oe']
                                        : 0;
                                    $zone_seating_total += $total_value;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $total_value == 0 ? '-' : $total_value }}">
                            </td>
                            <td class="border-0 text-center">
                                {{-- @php
                            $total_value = 0;
                            if ($flight_details['flight']['sector_ldm'] != '[]') {
                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                    $total_value += is_numeric($item[' ']) ? $item[' '] : 0;
                                }
                            }
                            $total_value += is_numeric($flight_details['flight']['zone_seating'][' '])
                                ? $flight_details['flight']['zone_seating'][' ']
                                : 0;
                        @endphp --}}
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $zone_seating_total == 0 ? '-' : $zone_seating_total }}">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-lg-4 col-sm-12 ">
                <div class="table-responsive payloadTableMain">
                    <table class=" inline-table mt-4 w-100 min-h-150px ">
                        <thead>
                            <tr>
                                <th colspan="8"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">Pax Type
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                                <td class="border-0"></td>
                                <td class="border-0">A</td>
                                <td class="border-0">M</td>
                                <td class="border-0">F</td>
                                <td class="border-0">C</td>
                                <td class="border-0 fw-bold">Total</td>
                                <td class="border-0">INF</td>
                                <td class="border-0">JMP</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                @php
                                    $pax_type_row1_total = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap ">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_adults_actual'] }}"
                                        id="pax_adults_actual">
                                    @php
                                        $pax_type_row1_total += is_numeric(
                                            $flight_details['flight']['pax_adults_actual'],
                                        )
                                            ? $flight_details['flight']['pax_adults_actual']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_m_actual'] }}" id="pax_m_actual">
                                    @php
                                        $pax_type_row1_total += is_numeric($flight_details['flight']['pax_m_actual'])
                                            ? $flight_details['flight']['pax_m_actual']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_f_actual'] }}" id="pax_f_actual">
                                    @php
                                        $pax_type_row1_total += is_numeric($flight_details['flight']['pax_f_actual'])
                                            ? $flight_details['flight']['pax_f_actual']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_ch_actual'] }}"
                                        id="pax_ch_actual">
                                    @php
                                        $pax_type_row1_total += is_numeric($flight_details['flight']['pax_ch_actual'])
                                            ? $flight_details['flight']['pax_ch_actual']
                                            : 0;
                                    @endphp
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $pax_type_row1_total == 0 ? '-' : $pax_type_row1_total }}">
                                </td>

                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}"
                                        id="pax_inf_actual_pax">

                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        value="{{ $flight_details['flight']['pax_jmp_actual'] }}">

                                </td>
                            </tr>
                            <tr>
                                @php
                                    $pax_type_row2_total = 0;
                                @endphp
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">

                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_adults_actual }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                id="pax_adults_actual_sector">
                                        </td>
                                        @php
                                            $pax_type_row2_total += is_numeric($item->pax_adults_actual)
                                                ? $item->pax_adults_actual
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_m_actual }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                id="pax_m_actual_sector">
                                        </td>
                                        @php
                                            $pax_type_row2_total += is_numeric($item->pax_m_actual)
                                                ? $item->pax_m_actual
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_f_actual }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                id="pax_f_actual_sector">
                                        </td>
                                        @php
                                            $pax_type_row2_total += is_numeric($item->pax_f_actual)
                                                ? $item->pax_f_actual
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_ch_actual }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                id="pax_ch_actual_sector">
                                        </td>
                                        @php
                                            $pax_type_row2_total += is_numeric($item->pax_ch_actual)
                                                ? $item->pax_ch_actual
                                                : 0;
                                        @endphp
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $pax_type_row2_total == 0 ? '-' : $pax_type_row2_total }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->pax_inf_actual }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                                id="pax_inf_actual_sector_pax">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value=""
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                            </tr>
                            <tr>
                                @php
                                    $pax_type_totals = 0;
                                @endphp
                                <td class="fs-9 text-dark text-nowrap ">Total</td>
                                @php
                                    $total_value = 0;
                                    if ($flight_details['flight']['sector_ldm'] != '[]') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['pax_adults_actual'])
                                                ? $item['pax_adults_actual']
                                                : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['pax_adults_actual'])
                                        ? $flight_details['flight']['pax_adults_actual']
                                        : 0;
                                    $pax_type_totals += $total_value;
                                @endphp
                                <td class="border-0 text-center">
                                    <input type="text" name="text"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>

                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_m_actual'])
                                                    ? $item['pax_m_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_m_actual'])
                                            ? $flight_details['flight']['pax_m_actual']
                                            : 0;
                                        $pax_type_totals += $total_value;
                                    @endphp
                                    <input type="text" name="text"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_f_actual'])
                                                    ? $item['pax_f_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_f_actual'])
                                            ? $flight_details['flight']['pax_f_actual']
                                            : 0;
                                        $pax_type_totals += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_ch_actual'])
                                                    ? $item['pax_ch_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_ch_actual'])
                                            ? $flight_details['flight']['pax_ch_actual']
                                            : 0;
                                        $pax_type_totals += $total_value;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                    ? $item['pax_inf_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                            ? $flight_details['flight']['pax_inf_actual']
                                            : 0;

                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $pax_type_totals == 0 ? '-' : $pax_type_totals }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                    ? $item['pax_inf_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                            ? $flight_details['flight']['pax_inf_actual']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    @php
                                        $total_value = 0;
                                        if ($flight_details['flight']['sector_ldm'] != '[]') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['pax_inf_actual'])
                                                    ? $item['pax_inf_actual']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_inf_actual'])
                                            ? $flight_details['flight']['pax_inf_actual']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off" value="{{ $flight_details['flight']['pax_jmp_actual'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <table class="mt-4 inline-table ms-lg-1" style="width:63%;">
            <thead>
                <tr>
                    <th colspan="5" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        Flight
                        Briefing
                    </th>
                </tr>
                <tr>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr class="">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">SPECIALS: &nbsp;&nbsp;&nbsp;
                        {{ $flight_details['flight']['flight_special'] }} </td>
                </tr>
                <tr class="border border-0">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">BOOKING STATUS:
                        &nbsp;&nbsp;&nbsp; {{ $flight_details['flight']['flight_booking_status'] }}</td>
                </tr>
                <tr class="border border-0">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">SCHEDULE INFO: &nbsp;&nbsp;&nbsp;
                        {{ $flight_details['flight']['flight_schedule_info'] }}</td>
                </tr>
                <tr class="border border-0">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">DOCS CHECK: &nbsp;&nbsp;&nbsp;
                        {{ $flight_details['flight']['flight_docs_check'] }}</td>
                </tr>
                <tr class="border border-0">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">RAMP (SPECIAL):
                        &nbsp;&nbsp;&nbsp; {{ $flight_details['flight']['flight_ramp'] }}</td>
                </tr>
                <tr class="border border-0">
                    <td class="b-row fs-8 ps-2 py-2 fw-semibold border border-0">OTHERS: &nbsp;&nbsp;&nbsp;
                        {{ $flight_details['flight']['flight_other'] }}</td>
                </tr>
            </tbody>
        </table>

        <table class=" inline-table mt-4 ms-2" style="width:17%;">
            <thead>
                <tr>
                    <th colspan="3" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        Others</th>
                </tr>
                <tr>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fs-9 text-dark" colspan="3">No. of CKIN Desks used</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <input type="text" name="text" autocomplete="off"
                            class="input rounded mb-1 fs-8 border border-dark fs-8 border-opacity-50"
                            value="{{ $flight_details['flight']['ckin']['desk_used'] }}">
                    </td>
                </tr>
                <tr>
                    <td class="fs-9 text-dark" colspan="3">CKIN Desk No.</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <input type="text" name="text" autocomplete="off"
                            class="input rounded mb-1 fs-8 border border-dark fs-8 border-opacity-50"
                            value="{{ $flight_details['flight']['ckin']['desk_no'] }}">
                    </td>
                </tr>
                <tr>
                    <td colspan="1 "class="fs-9 text-dark">SSR:</td>
                    <td colspan="2"> <select type="text" class="input rounded mb-1 fs-8 h-25px">
                            <option>{{ $flight_details['flight']['ssr']['ssr_name'] }}</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="fs-9 text-dark" colspan="1">UMNR</td>
                    <td class="fs-9 text-dark" colspan="1">MAAS</td>
                    <td class="fs-9 text-dark" colspan="1">VIP</td>
                </tr>
                <tr>
                    <td colspan="1"> <select type="text" class="input rounded mb-1 fs-8 h-25px">
                            <option>{{ $flight_details['flight']['ssr']['umnr'] }}</option>
                        </select></td>
                    <td colspan="1"> <select type="text" class="input rounded mb-1 fs-8 h-25px">
                            <option>{{ $flight_details['flight']['ssr']['maas'] }}</option>
                        </select></td>
                    <td colspan="1"> <select type="text" class="input rounded mb-1 fs-8 h-25px">
                            <option>{{ $flight_details['flight']['ssr']['vip'] }}</option>
                        </select></td>
                </tr>
            </tbody>
        </table>

        <table class=" inline-table mt-4 ms-2" style="width:17%;">
            <thead>
                <tr>
                    <th class="table-heading-conf border-bottom py-0 border-dark fw-semibold">

                        TOTAL ONBOARD</th>
                </tr>
                <tr>
                    <th></th>
                </tr>
            </thead>
            <tbody>

                @php
                    $total_value = 0;
                    $total_bags = 0;
                    if (
                        !empty($flight_details['flight']['sector_ldm']) &&
                        $flight_details['flight']['sector_ldm'] != '-'
                    ) {
                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                            $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                            $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                            $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                            $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                            $total_bags += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                        }
                    }
                    $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                        ? $flight_details['flight']['pax_a_actual']
                        : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                        ? $flight_details['flight']['pax_c_actual']
                        : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                        ? $flight_details['flight']['pax_w_actual']
                        : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                        ? $flight_details['flight']['pax_y_actual']
                        : 0;
                    $total_bags += is_numeric($flight_details['flight']['baggage_pcs'])
                        ? $flight_details['flight']['baggage_pcs']
                        : 0;

                    $total_value_inf = 0;
                    if (
                        !empty($flight_details['flight']['sector_ldm']) &&
                        $flight_details['flight']['sector_ldm'] != '-'
                    ) {
                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                            $total_value_inf += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                        }
                    }
                    $total_value_inf += is_numeric($flight_details['flight']['pax_inf_actual'])
                        ? $flight_details['flight']['pax_inf_actual']
                        : 0;

                     $total_value_jmp = 0;
                    if (
                        !empty($flight_details['flight']['sector_ldm']) &&
                        $flight_details['flight']['sector_ldm'] != '-'
                    ) {
                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                            $total_value_jmp += is_numeric($item['pax_jmp_actual']) ? $item['pax_jmp_actual'] : 0;
                        }
                    }
                    $total_value_jmp += is_numeric($flight_details['flight']['pax_jmp_actual'])
                        ? $flight_details['flight']['pax_jmp_actual']
                        : 0;
                @endphp
                <tr>
                    <td class="d-flex pt-12 fs-2 fw-bolder text-danger ps-5">
                        @if ($flight_details['airline']['flag_mvt_ldm'] == 1)
                            PAX &nbsp; &nbsp;: {{ $flight_details['flight']['pax_mvt_total'] }} +
                            {{ $total_value_inf }} INF
                        @else
                            @if ($total_value == 0 and $total_value_inf == 0)
                            @else
                                PAX &nbsp; &nbsp;:
                                {{ $total_value }}
                                @if ($total_value_inf > 0)
                                    + {{ $total_value_inf }} INF
                                @else
                                @endif
                                @if ($total_value_jmp > 0)
                                    + {{ $total_value_jmp }} JMP
                                @else
                                @endif
                            @endif
                        @endif
                    </td>
                    <td class="d-flex pt-2 fs-2 fw-bolder text-danger ps-5">
                        @if ($total_bags != 0)
                            BAGS : {{ $total_bags }} PCs
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="row justify-content-between">
            <div class="col-lg-3 col-sm-12">
                <table class="inline-table mt-4 ms-lg-1 w-100">
                    <thead>
                        <tr>
                            <th colspan="8"
                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold">

                                A/C & Fuel Data</th>
                        </tr>
                        <tr class="h-25px">
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>


                        <tr>
                            <td class="fs-9 text-dark">CREW</td>
                            <td class="border-0 text-center">
                                <input type="input" value="{{ $flight_details['flight']['crew'] }}"
                                    name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    id="crew">
                            </td>
                            <td class="fs-9 text-dark">PANTRY</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->pantry ?? null }}" id="pantry">
                            </td>
                            <td class="fs-9 text-dark">DOW</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->dow ?? null }}" id="dow">
                            </td>
                            <td class="fs-9 text-dark">DOI</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->doi_trc ?? null }}" id="doi_trc">
                            </td>
                        </tr>

                        <tr>
                            <td class="fs-9 text-dark">MTOW</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->mtow ?? null }}" id="mtow">
                            </td>
                            <td class="fs-9 text-dark">RTOW</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->rtow ?? null }}" id="rtow">
                            </td>


                            <td class="fs-9 text-dark">E.E.T.</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->eet ?? null }}" id="eet">
                            </td>

                        <tr>
                            <td class="fs-9 text-dark text-nowrap">BLOCK FUEL</td>
                            <td class="text-center">
                                @php
                                    $taxi = isset($flight_details['flight']['trcs']['taxi'])
                                        ? floatval($flight_details['flight']['trcs']['taxi'])
                                        : '-';
                                    $tof_fuel = isset($flight_details['flight']['trcs']['tof_fuel'])
                                        ? floatval($flight_details['flight']['trcs']['tof_fuel'])
                                        : '-';
                                    if (is_numeric($taxi) && is_numeric($tof_fuel)) {
                                        $block = $taxi + $tof_fuel;
                                    } else {
                                        $block = '-';
                                    }
                                @endphp
                                <input type="text" disabled name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $block }}" id="block">
                            </td>
                            <td class="fs-9 text-dark text-nowrap ">TAXI </td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->taxi ?? null }}" id="taxi">
                            </td>
                            <td class="fs-9 text-dark text-nowrap ">TOF </td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->tof_fuel ?? null }}" id="tof_fuel">
                            </td>
                            <td class="fs-9 text-dark">TRIP</td>
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-xl-55px w-xxl-60px w-lg-40px fs-8"
                                    value="{{ $trc->trip ?? null }}" id="trip">
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-8 col-sm-12">
                <div class="table-responsive payloadTableMain">
                    <table class=" inline-table mt-4 w-100">
                        <tr>
                            <th></th>
                        </tr>
                        <thead>
                            <tr>
                                <th colspan="1"
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ps-1">Payload
                                </th>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">CARGO
                                    </td>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">BAG
                                    </td>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">MAIL
                                    </td>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">EIC
                                    </td>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                    TRANSIT</td>
                                <th colspan="2"
                                    class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">TOTAL
                                    </td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fw-normal">
                                <td class="border-0"></td>
                                <td class="text-center fs-8 border-0">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                                <td class="text-center fs-8 border-0 ps-5">PCS</td>
                                <td class="text-center fs-8 border-0">WT</td>
                            </tr>
                        <tbody>
                            <tr>
                                <td class="fs-9 text-dark text-nowrap border-">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>

                                <td class="text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['cargo_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="cargo_pcs">

                                </td>
                                <td class="text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['cargo'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="cargo">

                                </td>
                                <td class="ps-5 text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['baggage_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="baggage_pcs">

                                </td>
                                <td class="text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['baggage'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="baggage">

                                </td>
                                <td class="ps-5 text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['mail_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="mail_pcs">

                                </td>
                                <td class="text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['mail'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="mail">

                                <td class="ps-5 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['eic_pcs'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="eic_pcs">


                                <td class="text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['eic'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="eic">

                                <td class="ps-5 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['transit_pcs'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="transit_pcs">


                                <td class="text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['transit'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                        id="transit">
                                </td>

                                <td class="ps-3">
                                    @php
                                        $cargo_pcs = $flight_details['flight']['cargo_pcs'] ?? 0;
                                        $baggage_pcs = $flight_details['flight']['baggage_pcs'] ?? 0;
                                        $mail_pcs = $flight_details['flight']['mail_pcs'] ?? 0;
                                        $eic_pcs = $flight_details['flight']['eic_pcs'] ?? 0;
                                        $transit_pcs = $flight_details['flight']['transit_pcs'] ?? 0;

                                        // Clean and convert to float
                                        $total =
                                            floatval(str_replace(',', '', $cargo_pcs)) +
                                            floatval(str_replace(',', '', $baggage_pcs)) +
                                            floatval(str_replace(',', '', $mail_pcs)) +
                                            floatval(str_replace(',', '', $eic_pcs)) +
                                            floatval(str_replace(',', '', $transit_pcs));

                                        $formatted_total = number_format($total);
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           value="{{ $formatted_total }}"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           readonly>
                                </td>

                                <td class="ps-3">
                                    @php
                                        $cargo    = $flight_details['flight']['cargo'] ?? 0;
                                        $baggage  = $flight_details['flight']['baggage'] ?? 0;
                                        $mail     = $flight_details['flight']['mail'] ?? 0;
                                        $eic      = $flight_details['flight']['eic'] ?? 0;
                                        $transit  = $flight_details['flight']['transit'] ?? 0;

                                        // Calculate total after stripping commas and casting to float
                                        $total =
                                            floatval(str_replace(',', '', $cargo)) +
                                            floatval(str_replace(',', '', $baggage)) +
                                            floatval(str_replace(',', '', $mail)) +
                                            floatval(str_replace(',', '', $eic)) +
                                            floatval(str_replace(',', '', $transit));

                                        // Format total with commas
                                        $formatted_WTtotal = number_format($total);
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           value="{{ $formatted_WTtotal }}"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           readonly>
                                </td>

                            </tr>
                            <tr>
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $item->arrivalAirport->iata_code }}-{{ $flight_details['departure_airport']['iata_code'] }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap d-none">

                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->cargo_pcs }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="cargo_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->cargo }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="cargo_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->baggage_pcs }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="baggage_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif


                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->baggage }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="baggage_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text" value="{{ $item->mail_pcs }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="mail_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->mail }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="mail_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text" value="{{ $item->eic_pcs }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="eic_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->eic }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="eic_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text"
                                                value="{{ $item->transit_pcs }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="transit_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="{{ $item->transit }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="transit_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="text-center d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-3">
                                            <input type="text" name="text"
                                                value="{{ $item->total_dead_weight }}" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-3  d-none">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td class="fs-9 text-dark">Total</td>

                                <!-- Cargo PCS Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['cargo_pcs']) ? $item['cargo_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['cargo_pcs']) ? $flight_details['flight']['cargo_pcs'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Cargo Weight Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['cargo']) ? $item['cargo'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['cargo']) ? $flight_details['flight']['cargo'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Baggage PCS Total - CORRECT -->
                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['baggage_pcs']) ? $flight_details['flight']['baggage_pcs'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Baggage Weight Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['baggage']) ? $item['baggage'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['baggage']) ? $flight_details['flight']['baggage'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Mail PCS Total - CORRECT -->
                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['mail_pcs']) ? $item['mail_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['mail_pcs']) ? $flight_details['flight']['mail_pcs'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Mail Weight Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['mail']) ? $item['mail'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['mail']) ? $flight_details['flight']['mail'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $flight_details['flight']['mail'] }}" readonly>
                                </td>

                                <!-- EIC PCS Total - FIXED (was using 'eic' instead of 'eic_pcs') -->
                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['eic_pcs']) ? $item['eic_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['eic_pcs']) ? $flight_details['flight']['eic_pcs'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- EIC Weight Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['eic']) ? $flight_details['flight']['eic'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $flight_details['flight']['eic'] }}" readonly>
                                </td>

                                <!-- Transit PCS Total - FIXED (was using 'transit' instead of 'transit_pcs') -->
                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['transit_pcs']) ? $item['transit_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['transit_pcs']) ? $flight_details['flight']['transit_pcs'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $total_value }}" readonly>
                                </td>

                                <!-- Transit Weight Total - CORRECT -->
                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['transit']) ? $flight_details['flight']['transit'] : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           value="{{ $flight_details['flight']['transit'] }}" readonly>
                                </td>

                                <!-- Total Dead Weight - CORRECT -->
                                <td class="ps-3">
                                    @php
                                        $cargo_pcs = $flight_details['flight']['cargo_pcs'] ?? 0;
                                        $baggage_pcs = $flight_details['flight']['baggage_pcs'] ?? 0;
                                        $mail_pcs = $flight_details['flight']['mail_pcs'] ?? 0;
                                        $eic_pcs = $flight_details['flight']['eic_pcs'] ?? 0;
                                        $transit_pcs = $flight_details['flight']['transit_pcs'] ?? 0;

                                        // Clean and convert to float
                                        $total =
                                            floatval(str_replace(',', '', $cargo_pcs)) +
                                            floatval(str_replace(',', '', $baggage_pcs)) +
                                            floatval(str_replace(',', '', $mail_pcs)) +
                                            floatval(str_replace(',', '', $eic_pcs)) +
                                            floatval(str_replace(',', '', $transit_pcs));

                                        $formatted_total = number_format($total);
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           value="{{ $formatted_total }}"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           readonly>
                                </td>

                                <td class="ps-3">
                                    @php
                                        $cargo    = $flight_details['flight']['cargo'] ?? 0;
                                        $baggage  = $flight_details['flight']['baggage'] ?? 0;
                                        $mail     = $flight_details['flight']['mail'] ?? 0;
                                        $eic      = $flight_details['flight']['eic'] ?? 0;
                                        $transit  = $flight_details['flight']['transit'] ?? 0;

                                        // Calculate total after stripping commas and casting to float
                                        $total =
                                            floatval(str_replace(',', '', $cargo)) +
                                            floatval(str_replace(',', '', $baggage)) +
                                            floatval(str_replace(',', '', $mail)) +
                                            floatval(str_replace(',', '', $eic)) +
                                            floatval(str_replace(',', '', $transit));

                                        // Format total with commas
                                        $formatted_WTtotal = number_format($total);
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                           value="{{ $formatted_WTtotal }}"
                                           class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                           readonly>
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="row pt-5">
            <div class="col ps-lg-5">
                <label for="note_1" class="ps-2 w-100px fw-semibold table-heading-conf mb-0">Notes - 1</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="{{ $flight_details['flight']['note_1'] }}" id="note_1" name="note_1">
                <div class="text-danger" id="error_note_1"></div>
            </div>
            <div class="col pe-1 ps-lg-0">
                <label for="note_2" class="ps-2 w-100px fw-semibold table-heading-conf mb-0">Notes - 2</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="{{ $flight_details['flight']['note_2'] }}" id="note_2" name="note_2">
                <div class="text-danger" id="error_note_2"></div>
            </div>
            <div class="col col-lg-3 col-sm-12 pt-1 d-flex justify-content-end align-items-end">
                <button type="button"
                    class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-4 resetFiUpdate">Reset
                    <i class="fa-refresh  fa-solid"></i></button>
                <button type="button"
                    class="saveFlightNotes submitButton h-30px submitButton-green d-flex justify-content-between align-items-center w-95px update_flight_data">Save<i
                        class="fa-save fa-solid"></i></button>
            </div>
        </div>

        <div class="row w-100 m-0 pt-0" id="cancel_flight_div">
            <div class="col d-flex justify-content-end align-items-end pe-0">
                <button class="w-150px mb-0 submitButton-green submitButton me-0" id="mergeFlightBtn"
                    type="button">Merge Flights</button>
                <button id="removeFlightBtn" class="w-150px mb-0 submitButton-yellow submitButton me-0">Remove
                    Flight</button>
                <button id="cancelFlightBtn"
                    class="submitButton-red w-150px mb-0 submitButton float-end me-0">Cancel Flight</button>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>

    <div class="tab-pane" id="staffTabDetail">
        <div id="staffTabDetailBody" style="margin-top: 15px;"></div>
    </div>

    <div class="clearfix"></div>

</div>
</div>

{{-- </form> --}}




<style>
    .greenBtn {
        cursor: pointer;
    }
</style>

@push('scripts')
    <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
    <script>
        $(function() {

            /*$('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
            });*/

            $(document).on('click', '.datetimepicker-view', function() {
                var sl = $(this);
                sl.css('display', 'none');
                sl.addClass("active");
                sl.parent().find('.datetimepicker-input').attr('type', 'text');
                sl.parent().find('.datetimepicker-input').addClass("active");
                sl.closest('.input-group').find('.datetimepicker-input').datetimepicker("show");
            });

            $('.datetime').datetimepicker({
                format: 'DD HH:mm',
                locale: 'en',
                sideBySide: true,
                icons: {
                    up: 'fas fa-chevron-up',
                    down: 'fas fa-chevron-down',
                    previous: 'fas fa-chevron-left',
                    next: 'fas fa-chevron-right'
                }
            })
            $(".cancellation_received_at").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
            });
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            $("#std_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#std").val(selectedDate)
            });

            $("#ptd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ptd").val(selectedDate)
            });

            $("#etd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#etd").val(selectedDate)
            });

            $("#tsat_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tsat").val(selectedDate)
            });

            $("#tobt_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tobt").val(selectedDate)
            });

            $("#atd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#atd").val(selectedDate)
            });

            $("#etot_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#etot").val(selectedDate)
            });

            $("#ctot_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ctot").val(selectedDate)
            });

            $("#abn_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#abn").val(selectedDate)
            });

            $("#sta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#sta").val(selectedDate)
            });

            $("#pta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#pta").val(selectedDate)
            });

            $("#eta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#eta").val(selectedDate)
            });

            $("#tdn_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tdn").val(selectedDate)
            });

            $("#eibt_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#eibt").val(selectedDate)
            });

            $("#ata_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ata").val(selectedDate)
            });

            $('.getTimeButton').click(function() {
                const utcTime = getCurrentUTCTime();
                // let parentDiv = $(this).parent();
                // parentDiv.find('.utcTimeInput').val(utcTime);
            });



            $('.removeButton').click(function() {
                $('#delayRows .row:last').remove();
            });

            // $('#reset').click(function() {
            //     jQuery('.flighInfoHtmlContent').empty();
            //     jQuery('.flighInfoHtmlContent2').show();
            //     $('.flighInfoHtmlContent2 select[data-control="select2"]').select2();
            // });

            $('.removeButton').click(function() {
                $('#delayRowsContainer .row:last').remove();
                var rowCount = $('#loop_delay .row').length;
                if (rowCount > 1) {
                    $('#loop_delay .row:last').remove();
                }
            });


            $('#add_aircraft_registration').on('click', function() {
                var aircraft_type_id = $('#aircraft_type_id').val();
                var name = $('#name').val();
                var airline_id = $('#airline_id').val();
                $.ajax({
                    url: "{{ route('add_aircraft_reg') }}",
                    method: 'POST',
                    data: {
                        aircraft_type_id: aircraft_type_id,
                        airline_id: airline_id,
                        name: name
                    },
                    success: function(data) {
                        toastr.success("Success", data.message, MESSAGE_SUCCESS);
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft reg";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            });


            $(document).on('click', '.saveFlightNotes', function() {
                alert("Work");
                var url = "{{ route('flight-watch.update_flight_note') }}";
                var note_1 = $('#note_1').val() ?? '';
                var note_2 = $('#note_2').val() ?? '';
                var flight_id = $('#flight_id').val() ?? '';
                var flag = true;
                var flight_datetime = $("#flight_datetime").val();
                if (note_1 == '' && note_2 == '') {
                    flag = false;
                    $("#error_note_1").text("Notes - 1 is required.");
                    $("#error_note_2").text("Notes - 2 is required.");
                } else {
                    $("#error_note_1").text("");
                    $("#error_note_2").text("");
                }
                if (flag == true) {
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            'flight_id': flight_id,
                            'note_1': note_1,
                            'note_2': note_2
                        },
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    toastr.error("Error", data.message, MESSAGE_ERROR);
                                } else {
                                    $("#error_note_1").text(data.message);
                                }
                            } else {
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            $(document).on('click', '.resetFlightNotes', function() {
                $('#note_1').val('');
                $('#note_2').val('');
            });

            $('#addRowBtn').click(function() {
                var row = $('#loop_delay .row').last();
                var row_clone = row.clone();
                row_clone.find('.delay_code').val("");
                row_clone.find('.delay_time').val("");
                row.after(row_clone);
            });



            $('#div_update').on('click', function() {
                let div_airport = $('#div_airport').val();
                let ptd_airport = $('#ptd_airport').val();
                let etd_airport = $('#etd_airport').val();
                let atd_airport = $('#atd_airport').val();
                let tdn_airport = $('#tdn_airport').val();
                let pta_airport = $('#pta_airport').val();
                let eta_airport = $('#eta_airport').val();
                let ata_airport = $('#ata_airport').val();
                let abn_airport = $('#abn_airport').val();

                if (div_airport) {
                    $.ajax({
                        url: "{{ route('update_diversion') }}",
                        method: 'POST',
                        data: {
                            flight_id: $('#flight_id').val(),
                            div_airport: div_airport,
                            ptd_airport: ptd_airport,
                            etd_airport: etd_airport,
                            atd_airport: atd_airport,
                            tdn_airport: tdn_airport,
                            pta_airport: pta_airport,
                            eta_airport: eta_airport,
                            ata_airport: ata_airport,
                            abn_airport: abn_airport
                        },
                        success: function(data) {
                            $("#diversionmodal").modal('hide');
                            toastr.success("", data.message, MESSAGE_SUCCESS);
                            $('.flighInfoHtmlContent').empty();
                            $('.flighInfoHtmlContent2').show();
                            $('.flighInfoHtmlContent2 select[data-control="select2"]')
                                .select2();
                            var inputDate = $(".dateFilter").val();
                            customMethod(inputDate);
                            my_method(inputDate);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr.responseJSON.message : "Failed to add the diversion ";
                            toastr.error("", errorMessage, MESSAGE_ERROR);
                        }
                    });
                } else {
                    toastr.error("", "Please select diversion airport", MESSAGE_ERROR);
                }
            });
        });

        function getCurrentUTCTime() {
            const now = new Date();
            const hours = now.getUTCHours();
            const minutes = now.getUTCMinutes();
            const formattedHours = hours.toString().padStart(2, '0');
            const formattedMinutes = minutes.toString().padStart(2, '0');
            return formattedHours + ":" + formattedMinutes;
        }

        /*$("#airline_id").on('change', function() {
                getAirlineFlights();
                getAirlineAircraftType();
                getAirlineAircraft();
            });*/
        /*function getAirlineFlights() {
            var airline_id = $("#airline_id").val();
            $.ajax({
                url: "{{ route('flight-watch.getAirlineFlights') }}",
                method: 'GET',
                data: {
                    airline_id: airline_id,
                },
                success: function(data) {
                    var flight_number = $('#flight_number');
                    flight_number.empty();
                    flight_number.append(data)
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
                        "Failed to add aircraft type";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        }

        function getAirlineAircraftType() {
            var airline_id = $("#airline_id").val();
            $.ajax({
                url: "{{ route('flight-watch.getAirlineAircraftType') }}",
                method: 'GET',
                data: {
                    airline_id: airline_id,
                },
                success: function(data) {
                    var aircraft_type_id = $('#aircraft_type_id');
                    aircraft_type_id.empty();
                    aircraft_type_id.append(data)
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
                        "Failed to add aircraft type";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        }

        function getAirlineAircraft() {
            var airline_id = $("#airline_id").val();
            $.ajax({
                url: "{{ route('flight-watch.getAirlineAircraft') }}",
                method: 'GET',
                data: {
                    airline_id: airline_id,
                },
                success: function(data) {
                    var aircraft_id = $('#aircraft_regn_id');
                    aircraft_id.empty();
                    aircraft_id.append(data)
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message :
                        "Failed to add aircraft type";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        }*/

        function updateValues() {
            @foreach ($flight_delays as $item)
                var delay_code = $('#delay_code_{{ $item->id }}').val();
                var delay_date = $('#delay_date_{{ $item->id }}').val();
                $.ajax({
                    url: "{{ route('update_flight') }}",
                    type: 'POST',
                    data: {
                        delay_id: {{ $item->id }},
                        delay_date: delay_date
                    },
                    success: function(response) {},
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            @endforeach
        }

        function initDateTimePicker() {
            $(".datetimepicker-input").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
                closeOnDateSelect: true,
                onChangeDateTime: function(ct, $i) {
                    var formattedDate = moment(ct).format("DD H:mm");
                    if (formattedDate !== "Invalid date") {
                        $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                    }
                    $(this).parent().find('.datetimepicker-view.active').css({
                        'display': 'flex',
                        'align-items': 'center'
                    });
                    $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                    $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                }
            });
        }

        function disableMultiselectOption() {
            var multiselect = $('.multiselect');

            multiselect.find('option[disabled]').each(function() {

                const $option = $(this);
                const optionValue = $option.val();
                var multiselectContainer = multiselect.next('.ms-options-wrap').find('input[type="checkbox"]');

                multiselectContainer.each(function() {
                    const $checkbox = $(this);
                    if ($checkbox.val() == optionValue) {
                        $checkbox.prop('disabled', true);
                    }
                });
            });
        }
        initDateTimePicker();
        disableMultiselectOption();
    </script>


@endpush
