
{{-- <form method="POST" action="#" accept-charset="UTF-8" class="form-horizontal" id="form_flight_watch"> --}}
<ul class="nav nav-tabs nav-line-tabs" role="tablist">
    <li class="nav-item-inner col" role="presentation">
        <a role="tab" aria-selected="true" href="#flightDetailsTab" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center active">Flight
            Details
            <span class="underline"></span>
        </a>
    </li>
    <li class="nav-item-inner ms-2 col-1 w-100px" role="presentation">
        <a role="tab" aria-selected="false" href="#staffTab" data-bs-toggle="tab"
            class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center"
            tabindex="-1">Staff
            <span class="underline"></span>
        </a>
    </li>
    <div class="col-lg-10 col-md-9 d-flex justify-content-end align-items-end">
        <button class="submitButton-green submitButton w-100px" id="update_data">Save
            Changes</button>
        <button class="submitButton-yellow submitButton mt-5 me-2 float-end" id="reset">Reset</button>
    </div>
</ul>
<input type="hidden" value="{{ $flight_details['flight']['id'] }}" id="flight_id">
<div class="tab-content">
    <div class="tab-pane active" id="flightDetailsTab">
        <div class="row px-1">
            <div class="col-xl-3 col-xxl-2 w-xxl-300px col-sm-6 pe-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">
                    Airline / Operator
                </div>
                <div class="d-flex">
                    {{-- <select class="form-select" data-control="select2" data-close-on-select="false"
                            data-placeholder="Select Airport" data-allow-clear="true" id="airport" multiple="multiple">
                                <option value="1"> asd</option>
                                <option value="1"> asd</option>
                                <option value="1"> asd</option>
                                <option value="1"> asd</option>
                        </select> --}}
                    <div class="input-group">
                        <select class="form-select fs-8 h-25px input rounded" data-control="select2" data-close-on-select="false"
                            data-placeholder="Select Airport" data-allow-clear="true" id="airline_id">
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}"
                                    {{ $airline->id == $flight_details['airline_id'] ? 'selected' : '' }}>
                                    <span class="w-30px"> {{ $airline->icao }}</span>
                                    |<span class="w-30px"> {{ empty($airline->iata) ? ' ' : $airline->iata }}</span>
                                    | {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal" data-bs-target="#addoperator">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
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
                            data-placeholder="Select Flight No" data-allow-clear="true" id="flight_number"
                            name="flight_number">

                            @foreach ($flight_numbers as $flight)
                                @php
                                    $airport_detail = $flight->departureAirport?->iata_code ?? null;
                                    $airport_detail .= ' - ' . $flight->arrivalAirport?->iata_code ?? null;
                                    $flight_info = substr($flight->flight_info, 2);
                                @endphp

                                <option {{ $flight_details['flight']['master_id'] == $flight->id ? 'selected' : '' }}
                                    value="{{ $flight->id }}">{{ $flight_info . ' ' . $airport_detail }}</option>
                                {{--
                                    <option @if ($flight_details['flight']['flight_number_id'] == $flight->id) selected @endif > {{substr($flight->flight_info, 2) }}
                                        {{ $flight->departureAirport->iata_code ?? null }} - {{ $flight->arrivalAirport->iata_code ?? null }}
                                    </option>
                                    --}}
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="addFlightNo">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon ">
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
                <div class="table-heading-conf fw-semibold ps-2">
                    Callsign
                </div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        id="call_sign" value="{{ $flight_details['flight']['call_sign'] }}" />
                </div>
            </div>

            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">
                    Date
                </div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50 dmyDatepicker" value="{{ $flight_details['scheduled_departure_date_format']?date('d-M-Y', strtotime($flight_details['scheduled_departure_date_format'])):'' }}" name="flight_datetime" id="flight_datetime" type="text" />
                </div>
            </div>

            <div class="col px-2 mt-3 ">
                <div class="table-heading-conf fw-semibold ps-2">
                    A/C Type
                </div>
                <div class="d-flex">
                    <div class="input-group">
                        <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                            data-placeholder="Select A/C Type" data-allow-clear="true" id="aircraft_type_id">

                            @if (isset($flight_details['aircraft']['aircraftType']['id']))
                                <option value="{{ $flight_details['aircraft']['aircraftType']['id'] }}">
                                    {{ $flight_details['aircraft']['aircraftType']['icao'] }}</option>
                            @elseif(isset($flight_details['flight']['aircraft_type_id']) && !empty($flight_details['flight']['aircraft_type_id']))
                                <option value="{{ $flight_details['aircraftType']['id'] }}">
                                    {{ $flight_details['aircraftType']['icao'] }}</option>
                            @else
                            <option disabled selected>Select A/C Type</option>
                            @endif
                            @foreach ($aircraftTypes as $aircraftType)
                                <option value="{{ $aircraftType->id }}">
                                    {{ $aircraftType->icao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1" id="addAircraftType">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon ">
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
                <div class="table-heading-conf fw-semibold ps-2">
                    A/C REGN
                </div>
                <div class="d-flex">
                    <div class="input-group">
                        <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                            data-placeholder="Select A/C REGN" data-allow-clear="true" id="aircraft_regn_id">
                            @if (isset($flight_details['aircraft_id']))
                                <option selected value="{{ $flight_details['aircraft']['id'] }}">
                                    {{ $flight_details['aircraft']['name'] }}</option>
                            @else
                                <option selected disabled>Select Aircraft Regn</option>
                            @endif
                            @foreach ($aircrafts as $aircraft)
                                <option value="{{ $aircraft->id }}">
                                    {{ $aircraft->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="button bg-transparent border-0 ms-1">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon "
                                data-bs-toggle="modal" data-bs-target="#addaircraftRegn">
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
                <div class="table-heading-conf fw-semibold ps-2">
                    Gate
                </div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        value="{{ $flight_details['flight']['gate'] }}" id="gate" />
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">
                    Stand
                </div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        value="{{ $flight_details['flight']['pos'] }}" id="pos" />
                </div>
            </div>
            <div class="col px-2 mt-3">
                <div class="table-heading-conf fw-semibold ps-2">
                    Baggage Belt
                </div>
                <div class="input-group">
                    <input autocomplete="off" class="input rounded h-25px border border-dark fs-8 border-opacity-50"
                        id=" " name=" "/>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addoperator" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
            aria-modal="true" id="airline">
            <div class="modal-dialog" role="document">
                <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white py-0 px-2">
                        <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Add Operator
                        </h5>

                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-12 d-flex mt-2">
                                <label class=" w-200px">Operator Name</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input" id="airline_name">
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button id="add_airline" class="submitButton">Add</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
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

                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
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
                            <button class="submitButton">Add</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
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

                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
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
                                        @foreach ($master_aircraftTypes as $item)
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
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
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
                        <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            MVT</div>
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex"><span class="w-30px me-1">SOBT</span> | <span
                                        class="w-30px ms-1">STD</span></div>
                                <div class="input-group">
                                    {{--
                                    <input type="text" name="std_display" id="std_display" autocomplete="off"
                                        value="{{ $flight_details['flight']['std']['day_time'] }}"
                                        class="datetime input rounded border border-dark fs-8 border-opacity-50 w-75 fs-8" />
                                    <input type="hidden" name="std" id="std"
                                        value="{{ $flight_details['flight']['std']['date_time'] ?? '00 00:00' }}">
                                    --}}
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['std']['day_time'] }}</div>
                                    <input  type="hidden" name="std" id="std" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['std']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">EOBT</div> | <div class="w-30px ms-1">ETD</div>
                                </div>
                                <div class="input-group">
                                    {{--
                                    <input type="text" name="etd_display" id="etd_display" autocomplete="off"
                                        value="{{ $flight_details['flight']['etd']['day_time'] }}"
                                        class="datetime input rounded border border-dark fs-8 border-opacity-50 w-75 fs-8" />
                                    <input type="hidden" name="etd" id="etd"
                                        value="{{ $flight_details['flight']['etd']['date_time'] ?? '00 00:00' }}">
                                    --}}

                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['etd']['day_time'] }}</div>
                                    <input  type="hidden" name="etd" id="etd" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['etd']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">TSAT</div> | <div class="w-30px ms-1"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['tsat']['day_time'] }}</div>
                                    <input  type="hidden" name="tsat" id="tsat" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['tsat']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">TOBT</div> | <div class="w-30px ms-1"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['tobt']['day_time'] }}</div>
                                    <input  type="hidden" name="tobt" id="tobt" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['tobt']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">AOBT</div> | <div class="w-30px ms-1"> ATD</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['atd']['day_time'] }}</div>
                                    <input  type="hidden" name="atd" id="atd" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['atd']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">ETOT</div> | <div class="w-30px ms-1"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['etot']['day_time'] }}</div>
                                    <input  type="hidden" name="etot" id="etot" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['etot']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">CTOT</div> | <div class="w-30px ms-1"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['ctot']['day_time'] }}</div>
                                    <input  type="hidden" name="ctot" id="ctot" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['ctot']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">ATOT</div> | <div class="w-30px ms-1"> ABN</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['abn']['day_time'] }}</div>
                                    <input  type="hidden" name="abn" id="abn" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['abn']['date_time'] ?? '' }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">SIBT</div> | <div class="w-30px ms-1">STA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['sta']['day_time'] }}</div>
                                    <input  type="hidden" name="sta" id="sta" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['sta']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">ELDT</div> | <div class="w-30px ms-1">ETA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['eta']['day_time'] }}</div>
                                    <input  type="hidden" name="eta" id="eta" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['eta']['date_time'] ?? '' }}">
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">ALDT</div> | <div class="w-30px ms-1">TDN</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['tdn']['day_time'] }}</div>
                                    <input  type="hidden" name="tdn" id="tdn" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['tdn']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">EIBT</div> | <div class="w-30px ms-1"></div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['eibt']['day_time'] }}</div>
                                    <input  type="hidden" name="eibt" id="eibt" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['eibt']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-4">
                                <div class="fs-8 text-dark pe-1 d-flex">
                                    <div class="w-30px me-1">AIBT</div> | <div class="w-30px ms-1">ATA</div>
                                </div>
                                <div class="input-group">
                                    <div class="input rounded border border-dark border-opacity-50  fs-8 datetimepicker-view" style="display: flex;align-items: center;height: 20px;" contenteditable="true">{{ $flight_details['flight']['ata']['day_time'] }}</div>
                                    <input  type="hidden" name="ata" id="ata" autocomplete="off" class="input rounded border border-dark  border-opacity-50  fs-8 datetimepicker-input" value="{{ $flight_details['flight']['ata']['date_time'] ?? '' }}">
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-6 displayNone">

                            </div>
                            <div class="col-lg-3 col-sm-6 d-flex mt-6">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                        class="mt-1"data-bs-target="#diversionmodal" />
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

                    {{-- <div class="row mt-2">
                        <div class="col-1 displayNone">

                        </div>
                        <div class="col-lg-1 col-sm-6 d-flex mt-6">
                            <label class="radio radio-square fw-semibold text-danger">
                                <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                    class="mt-1"data-bs-target="#diversionmodal" />
                                <span>DIV</span>
                            </label>
                        </div>
                        <div class="col-lg-1 col-sm-6 d-flex mt-6 ">
                            <label class="radio radio-square fw-semibold text-danger">
                                <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                    class="mt-1"data-bs-target="#rrmodal" />
                                <span>RR</span>
                            </label>
                        </div>
                        <div class="col-lg-1 col-sm-6 d-flex mt-6 ">
                            <label class="radio radio-square fw-semibold text-danger">
                                <input type="radio" name="radios15_1"class="mt-1" data-bs-toggle="modal"
                                    data-bs-target="#frmodal" />
                                <span>FR</span>
                            </label>
                        </div>
                    </div> --}}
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
                                    @foreach ($flight_delays as $item)
                                        <div id="loop_delay">
                                            <div class="row ">
                                                <div class="col-lg-6 col-sm-6 fs-8">
                                                    Delay Code <div class="d-flex">
                                                        <select type="text" class="input rounded mb-1 fs-8 h-25px"
                                                            fdprocessedid="xwygei" id="delay_code_{{ $item->id }}">
                                                            @foreach ($flight_delays as $sub)
                                                                <option value="{{ $sub->id }}"
                                                                    @if ($sub->id == $item->id) selected @endif>
                                                                    {{ $sub->delay_code }}</option>
                                                            @endforeach
                                                        </select>
                                                        <div class="d-flex align-items-center mt-n1">
                                                            <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal"
                                                                data-bs-target="#adddelaycode">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                                    class="icon ">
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
                                                        class="input rounded mb-1 fs-8 h-25px border border-dark border-opacity-50 w-75"
                                                        value="{{ $item->delay_date }}"
                                                        id="delay_date_{{ $item->id }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div id="delayRows_1" style="display:none">
                                        <div class="row check">
                                            <div class="col-lg-6 col-sm-6 fs-8">
                                                Delay Codes
                                                <div class="d-flex">
                                                    <select type="text"
                                                        class="input rounded mb-1 fs-8 h-25px delay-code-1">

                                                    </select>
                                                    <div class="d-flex align-items-center mt-n1">
                                                        <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal"
                                                            data-bs-target="#adddelaycode">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                                class="icon ">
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
                                                    class="input rounded mb-1 w-75 fs-8 h-25px delay-time-1  border border-dark border-opacity-50">
                                            </div>
                                        </div>
                                    </div>

                                    <div id="delayRowsContainer"></div>
                                    <input type="hidden" value="{{ $flight_details['flight_datetime'] }}"
                                        id="flight_datetime">
                                    @if ($flight_delays == null || empty($flight_delays) || $flight_delays == '[]')
                                        <div id="delayRows">
                                            <div class="row">
                                                <div class="col-lg-6 col-sm-6 fs-8">
                                                    Delay Code
                                                    <div class="d-flex">
                                                        <select type="text"
                                                            class="input rounded mb-1 fs-8 h-25px delay-code">

                                                        </select>
                                                        <div class="d-flex align-items-center mt-n1">
                                                            <a class="button bg-transparent border-0 ms-1" data-bs-toggle="modal"
                                                                data-bs-target="#adddelaycode">
                                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                                    class="icon ">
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
                                                        class="input rounded mb-1 w-75 fs-8 h-25px delay-time  border border-dark border-opacity-50">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                @php
                                    $atd = $flight_details['flight']['atd']['time'];
                                    $std = $flight_details['flight']['std']['time'];
                                    if ($atd !== '--' && $std !== '--') {
                                        $time1 = new DateTime($atd);
                                        $time2 = new DateTime($std);
                                        $interval = $time1->diff($time2);
                                        $hours = $interval->format('%h');
                                        $minutes = $interval->format('%i');
                                        $total_minutes = $hours * 60 + $minutes;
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

                                @if ($flight_delays_count > 0)
                                    <div class="col ps-2 mt-4 justify-content-end d-flex">
                                        <button class="h-20px w-50px submitButton-green submitButton" id="addRowBtn">Add</button>
                                        <button class="h-20px w-65px mx-0 submitButton-red submitButton removeButton">Remove</button>
                                    </div>
                                @else
                                    <div class="col ps-2 mt-4 justify-content-end d-flex">
                                        <button class="h-20px w-50px submitButton-green submitButton" id="addRowBtn_create">Add</button>
                                        <button class="h-20px w-65px mx-0 submitButton-red submitButton removeButton_create">Remove</button>
                                    </div>
                                @endif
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
                            <th colspan="1"
                                class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                A/C type</th>
                                <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap">
                            <th colspan="2"
                                class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap text-center">
                                {{ $flight_details['aircraft']['name'] }}
                            </th>

                            </th>
                            <th class="fs-8 border-bottom py-0 border-dark fw-semibold text-nowrap">

                            </th>
                        </tr>
                        <tr>
                            <th></th>
                        </tr>
                        <tr class="h-25px">
                            <th class="w-65px"></th>
                            <th colspan="1"
                                class="fw-semibold table-heading-conf text-center text-nowrap px-3">
                                @if($flight_details['flight']['aircraft_type_id'] != null AND $flight_details['flight']['aircraft_type_id'] != 0 )
                                {{ $flight_details['aircraftType']['icao'] }}
                                @else
                                {{ $flight_details['aircraft']['aircraftType']['icao'] }}
                                @endif
                            </th>
                            <th colspan="2" class="fw-semibold table-heading-conf text-center px-4">
                                @if($flight_details['flight']['aircraft_type_id'] != null AND $flight_details['flight']['aircraft_type_id'] != 0 )
                                {{ $flight_details['aircraftType']['iata'] }}
                                @else
                                {{ $flight_details['aircraft']['aircraftType']['iata'] }}
                                @endif
                                {{-- {{ $flight_details['aircraft']['aircraftType']['iata'] }} --}}
                            </th>
                            <th colspan="1"
                                class=" fw-semibold table-heading-conf text-center text-nowrap">
                                {{$flight_details['airline']['iata']}}-@if($flight_details['flight']['aircraft_type_id'] != null AND $flight_details['flight']['aircraft_type_id'] != 0 ){{$flight_details['aircraftType']['iata']}}
                                @else
                                {{$flight_details['aircraft']['aircraftType']['iata'] }}
                                @endif

                            </th>
                        </tr>
                        <tr class="fw-semibold table-heading-conf h-20px">
                            <td colspan="5">Config</td>
                        </tr>
                        <tr class="fs-8 fw-normal text-center">

                            <td class="border-0"></td>
                            @if($flight_details['flight']['capacity_f'] != null  )
                            <td class="border-0">F</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_j'] != null)
                            <td class="border-0">J</td>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                            <td class="border-0">C</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_s'] != null)
                            <td class="border-0">S</td>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                            <td class="border-0">W</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_m'] != null)
                            <td class="border-0">M</td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                            <td class="border-0">Y</td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                            <td class="border-0">Y</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                        </tr>
                    </thead>
                    <tbody>

                        <tr class="h-30px">
                            <td class=" text-dark fs-8">CAP</td>

                            <td class="border-0 text-center">
                                <input type="hidden" value="{{ $flight_details['aircraft']['id'] }}"
                                    id="aircraft_id">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['aircraft']['config_a'] }}"
                                    id="aircraft_config_a">
                            </td>

                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['aircraft']['config_c'] }}"
                                    id="aircraft_config_c">
                            </td>

                            <td class="border-0 text-center">

                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['aircraft']['config_w'] }}"
                                    id="aircraft_config_w">
                            </td>

                            @if($flight_details['airline']['flag_mvt_ldm'] == 1 )
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_y'] }}"
                                        id="aircraft_config_y">
                                </td>
                            @else
                                <td class="border-0 text-center">

                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['aircraft']['config_y'] }}"
                                        id="aircraft_config_y">
                                </td>
                            @endif
                        </tr>
                        <tr class="h-55px">
                            <td class=" text-dark fs-8">CFG</td>

                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_f'] }}"
                                    id="cfg_capacity_a">
                            </td>

                            @if($flight_details['flight']['capacity_j'] == null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_c'] }}"
                                        id="cfg_capacity_c">
                                </td>
                            @else
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_j'] }}"
                                        id="cfg_capacity_j">
                                </td>
                            @endif

                            @if($flight_details['flight']['capacity_s'] == null)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_w'] }}"
                                        id="cfg_capacity_w">
                                </td>
                            @else
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_s'] }}"
                                        id="cfg_capacity_s">
                                </td>
                            @endif


                            @if($flight_details['airline']['flag_mvt_ldm'] == 1 )
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['capacity_y'] }}"
                                        id="cfg_capacity_y">
                                </td>
                            @else
                            @if($flight_details['flight']['capacity_m'] == null)
                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_y'] }}"
                                    id="cfg_capacity_y">
                            </td>
                            @else

                            <td class="border-0 text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ $flight_details['flight']['capacity_m'] }}"
                                    id="cfg_capacity_m">
                            </td>
                            @endif
                            @endif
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
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                    Booked Pax</th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                                <td class="border-0"></td>
                                @if($flight_details['flight']['capacity_f'] != null  )
                                <td class="border-0">F</td>
                                @else
                                <td class="border-0"></td>
                                @endif

                                @if($flight_details['flight']['capacity_j'] != null)
                                <td class="border-0">J</td>
                                @elseif($flight_details['flight']['capacity_c'] != null)
                                <td class="border-0">C</td>
                                @else
                                <td class="border-0"></td>
                                @endif

                                @if($flight_details['flight']['capacity_s'] != null)
                                <td class="border-0">S</td>
                                @elseif($flight_details['flight']['capacity_w'] != null)
                                <td class="border-0">W</td>
                                @else
                                <td class="border-0"></td>
                                @endif

                                @if($flight_details['flight']['capacity_m'] != null)
                                <td class="border-0">M</td>
                                @elseif($flight_details['flight']['capacity_y'] != null)
                                <td class="border-0">Y</td>
                                @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                                <td class="border-0">Y</td>
                                @else
                                <td class="border-0"></td>
                                @endif
{{--
                                <td class="border-0">F</td>
                                @if($flight_details['flight']['capacity_j'] == null)
                                <td class="border-0">C</td>
                                @else
                                <td class="border-0">J</td>
                                @endif
                                @if($flight_details['flight']['capacity_s'] == null)
                                <td class="border-0">W</td>
                                @else
                                <td class="border-0">S</td>
                                @endif
                                @if($flight_details['flight']['capacity_m'] == null)
                                <td class="border-0">Y</td>
                                @else
                                <td class="border-0">M</td>
                                @endif --}}
                                <td class="border-0 fw-bold">Total</td>
                                <td class="border-0">INF</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['pax_a_booked'] }}" id="pax_a_booked">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['pax_c_booked'] }}" id="pax_c_booked">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['pax_w_booked'] }}" id="pax_w_booked">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['pax_y_booked'] }}" id="pax_y_booked">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value=""
                                        id="">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        value="{{ $flight_details['flight']['pax_inf_booked'] }}"
                                        id="pax_inf_booked">
                                </td>
                            </tr>

                            <tr>
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_a_booked }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_a_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_c_booked }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_c_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_w_booked }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_w_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_y_booked }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_y_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value=""
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_inf_booked }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                                id="pax_inf_booked_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="border-0 text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8  text-center ps-0"
                                            disabled value='-'>
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td class="fs-9 text-dark text-nowrap">Total</td>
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
                                @endphp
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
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
                                    @endphp
                                    <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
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
                                                $total_value += is_numeric($item['pax_y_booked'])
                                                    ? $item['pax_y_booked']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['pax_y_booked'])
                                            ? $flight_details['flight']['pax_y_booked']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    {{-- @php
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
                                    @endphp --}}
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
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
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>

                            <tr>
                                <td class="fs-9 text-dark">Available</td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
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
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                    Actual Pax
                                </th>
                            </tr>
                            <tr>
                                <th></th>
                            </tr>
                            <tr class="fs-8 fw-normal text-center">
                        {{--
                        <td class="border-0">F</td>
                        @if($flight_details['flight']['capacity_j'] == null)
                        <td class="border-0">C</td>
                        @else
                        <td class="border-0">J</td>
                        @endif

                        @if($flight_details['flight']['capacity_s'] == null)
                            <td class="border-0">W</td>
                        @else
                            <td class="border-0">S</td>
                        @endif
                        @if($flight_details['flight']['capacity_m'] == null)
                            <td class="border-0">Y</td>
                        @else
                            <td class="border-0">M</td>
                        @endif --}}
                        <td class="border-0"></td>
                        @if($flight_details['flight']['capacity_f'] != null  )
                        <td class="border-0">F</td>
                        @else
                        <td class="border-0"> </td>
                        @endif

                        @if($flight_details['flight']['capacity_j'] != null)
                        <td class="border-0">J</td>
                        @elseif($flight_details['flight']['capacity_c'] != null)
                        <td class="border-0">C</td>
                        @else
                        <td class="border-0"> </td>
                        @endif

                        @if($flight_details['flight']['capacity_s'] != null)
                        <td class="border-0">S</td>
                        @elseif($flight_details['flight']['capacity_w'] != null)
                        <td class="border-0">W</td>
                        @else
                        <td class="border-0" ></td>
                        @endif

                        @if($flight_details['flight']['capacity_m'] != null)
                        <td class="border-0">M</td>
                        @elseif($flight_details['flight']['capacity_y'] != null)
                        <td class="border-0">Y</td>
                        @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                        <td class="border-0">Y</td>
                        @else
                        <td class="border-0"></td>
                        @endif
                        <td class="border-0 fw-bold">Total</td>
                        <td class="border-0">INF</td>
                        <td class="border-0">JMP</td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="h-30px">
                                <td class="fs-9 text-dark text-nowrap ">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_a_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_a_actual">
                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_c_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_c_actual">

                                </td>
                                <td class="border-0 text-center">

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_w_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                        id="pax_w_actual">

                                </td>
                                <td class="border-0 text-center">

                                    @if($flight_details['airline']['flag_mvt_ldm'] == 1 )
                                    <input type="text" name="text"
                                    value="{{ $flight_details['flight']['pax_mvt_total'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                    id="pax_y_actual">

                                    @else

                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_y_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                        id="pax_y_actual">
                                    @endif

                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text"
                                        value="{{ $flight_details['flight']['pax_inf_actual'] }}" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                        id="pax_inf_actual">

                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="" autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
                            </tr>
                            <tr class="h-30px">

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap ">
                                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center"></td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_a_actual }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_a_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_c_actual }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_c_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_w_actual }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_w_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="border-0 text-center">
                                            <input type="text" name="text" value="{{ $item->pax_y_actual }}"
                                                autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                                id="pax_y_actual_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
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
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="text-center">
                                            <input type="text" name="text" value="" autocomplete="off"
                                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0"
                                            value="-" disabled>
                                    </td>
                                @endif

                            </tr>
                            <tr class="h-30px">
                                <td class="fs-9 text-dark text-nowrap">Total</td>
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
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                                </td>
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
                                    <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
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
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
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
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value == 0 ? '-' : $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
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
                                    <input type="text" name="text" autocomplete="off" value=" "
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            </tr>
                            <tr class="h-30px">
                                <td class="fs-9 text-dark">Available</td>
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
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        @php
                                        $result = intval($flight_details['flight']['capacity_f']) - $total_value;
                                        @endphp
                                        value="{{ $result == 0 ? '-' : $result }}">
                                </td>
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
                                        @if($flight_details['flight']['capacity_j'] == null)
                                            <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            @php
                                                $result = intval($flight_details['flight']['capacity_c']) - $total_value;
                                            @endphp
                                            value="{{ $result == 0 ? '-' : $result }}">
                                        @else
                                            <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                            @php
                                                $result = intval($flight_details['flight']['capacity_j']) - $total_value;
                                            @endphp
                                           value="{{ $result == 0 ? '-' : $result }}">
                                        @endif

                                </td>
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
                                    @if($flight_details['flight']['capacity_s'] == null)
                                        <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        @php
                                        $result = intval($flight_details['flight']['capacity_w']) - $total_value;
                                        @endphp
                                       value="{{ $result == 0 ? '-' : $result }}">
                                    @else
                                        <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        @php
                                            $result = intval($flight_details['flight']['capacity_s']) - $total_value;
                                        @endphp
                                       value="{{ $result == 0 ? '-' : $result }}">
                                    @endif
                                </td>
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

                                    @if($flight_details['airline']['flag_mvt_ldm'] == 1 )

                                    <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">

                                    @elseif($flight_details['flight']['capacity_m'] == null)

                                    <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ intval($flight_details['flight']['capacity_y']) - $total_value }}">

                                    @else

                                    <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="{{ intval($flight_details['flight']['capacity_m']) - $total_value }}">


                                    @endif
                                </td>
                                <td class="border-0 text-center">
                                    <input type="text" name="text" autocomplete="off" value=" "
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
                                height="35px">
                            DIVERSION
                        </h5>

                        <button type="button" class="close w-40px rounded-circle deleteBtn"
                            data-bs-dismiss="modal" aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="row">
                            <div class="col-sm-6 d-flex mt-2">
                                <label class="  w-125px">Airport</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <label class="mt-2">Flight to Original
                                    Destination</label>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">PTD</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
                            <div class="col-sm-6 d-flex mt-2">
                                <label class=" w-125px">PTA</label>
                                <div class="input-group">
                                    <input type="text" class="rounded input">
                                </div>
                            </div>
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

                        </div>
                    </div>
                    <div class="modal-footer py-1">
                        <div class=" d-flex mt-4">
                            <button class="submitButton">Update</button>
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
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

                        <button type="button" class="close w-40px rounded-circle deleteBtn"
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
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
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

                        <button type="button" class="close w-40px rounded-circle deleteBtn"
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
                            <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                                data-bs-dismiss="modal" aria-label="Close">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<div class="row justify-content-between">
    <div class="col-lg-3 col-sm-12 px-lg-0 ms-lg-5">
        <div class="table-responsive payloadTableMain">
            <table class=" inline-table mt-4" style="width:110%">
                <thead>
                    <tr>
                        <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Catering</th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td class="border-0"></td>
                        @if($flight_details['flight']['capacity_f'] != null  )
                            <td class="border-0">F</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_j'] != null)
                            <td class="border-0">J</td>
                            @elseif($flight_details['flight']['capacity_c'] != null)
                            <td class="border-0">C</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_s'] != null)
                            <td class="border-0">S</td>
                            @elseif($flight_details['flight']['capacity_w'] != null)
                            <td class="border-0">W</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                            @if($flight_details['flight']['capacity_m'] != null)
                            <td class="border-0">M</td>
                            @elseif($flight_details['flight']['capacity_y'] != null)
                            <td class="border-0">Y</td>
                            @elseif($flight_details['airline']['flag_mvt_ldm'] == 1)
                            <td class="border-0">Y</td>
                            @else
                            <td class="border-0"></td>
                            @endif

                        <td class="border-0 fw-bold">Total</td>
                        <td class="border-0">INF</td>
                    </tr>
                </thead>
                <tbody>
                    <tr class="h-30px">
                        <td class="fs-9 text-dark text-nowrap ">
                            STD MEAL
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['std_meal_f'] }}" id="std_meal_f">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['std_meal_c'] }}" id="std_meal_c">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['std_meal_w'] }}" id="std_meal_w">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['std_meal_y'] }}" id="std_meal_y">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value=" "
                                id=" ">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['std_meal_inf'] }}"
                                id="std_meal_inf">

                        </td>
                    </tr>

                    <tr class="h-30px">
                        <td class="fs-9 text-dark text-nowrap ">
                            SPCL MEAL
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['spcl_meal_f'] }}"
                                id="spcl_meal_f">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['spcl_meal_c'] }}"
                                id="spcl_meal_c">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['spcl_meal_w'] }}"
                                id="spcl_meal_w">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['spcl_meal_y'] }}"
                                id="spcl_meal_y">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['catering']['spcl_meal_inf'] }}"
                                id="spcl_meal_inf">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value=" "
                                id=" ">

                        </td>
                    </tr>

                    <tr class="h-30px">
                        <td class="fs-9 text-dark">Total</td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                        <td class="border-0 text-center">
                            {{-- @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp --}}
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                $std_meal_f = is_numeric($flight_details['flight']['catering']['std_meal_f']);
                                $spcl_meal_f = is_numeric($flight_details['flight']['catering']['spcl_meal_f']);
                                $total_value = $std_meal_f + $spcl_meal_f;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                value="{{ $total_value == 0 ? '-' : $total_value }}">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-3 col-sm-12 px-lg-0">
        <table class=" inline-table mt-4" style="width:110%">
            <thead>
                <tr>
                    <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                        Zone
                        Seating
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
                    <td class="border-0">OF</td>
                </tr>
            </thead>
            <tbody>
                <tr class="h-30px">
                    <td class="fs-9 text-dark text-nowrap">
                        {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value="{{ $flight_details['flight']['zone_seating']['oa'] }}" id="oa">

                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value="{{ $flight_details['flight']['zone_seating']['ob'] }}" id="ob">

                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value="{{ $flight_details['flight']['zone_seating']['oc'] }}" id="oc">

                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value="{{ $flight_details['flight']['zone_seating']['od'] }}" id="od">

                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value="{{ $flight_details['flight']['zone_seating']['oe'] }}" id="oe">

                    </td>
                    <td class="border-0 text-center">

                        <input type="text" name="text" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                            value=" " id=" ">

                    </td>
                </tr>
                <tr class="h-30px">

                    @if ($flight_details['flight']['sector_ldm'] != '[]')
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                            <td class="fs-9 text-dark text-nowrap">
                                {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                            </td>
                        @endforeach
                    @else
                        <td class="fs-9 text-dark text-nowrap text-center">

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
                        @endforeach
                    @else
                        <td class="border-0 text-center">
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
                        @endforeach
                    @else
                        <td class="border-0 text-center">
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
                        @endforeach
                    @else
                        <td class="border-0 text-center">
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
                        @endforeach
                    @else
                        <td class="border-0 text-center">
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
                        @endforeach
                    @else
                        <td class="border-0 text-center">
                            <input type="text" name="text" value="-" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                disabled>
                        </td>
                    @endif
                    @if ($flight_details['flight']['sector_ldm'] != '[]')
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                            <td class="border-0 text-center">
                                <input type="text" name="text" value=" "
                                    autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                    id=" ">
                            </td>
                        @endforeach
                    @else
                        <td class="border-0 text-center">
                            <input type="text" name="text" value="-" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                disabled>
                        </td>
                    @endif

                </tr>
                <tr class="h-30px">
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
                            value="{{ $total_value == 0 ? '-' : $total_value }}">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="col-lg-4 col-sm-12 ">
        <div class="table-responsive payloadTableMain">
            <table class=" inline-table mt-4 w-100">
                <thead>
                    <tr>
                        <th colspan="8" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">Pax Type</th>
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
                    <tr class="h-30px">
                        <td class="fs-9 text-dark text-nowrap ">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['pax_adults_actual'] }}"
                                id="pax_adults_actual">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['pax_m_actual'] }}" id="pax_m_actual">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['pax_f_actual'] }}" id="pax_f_actual">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['pax_ch_actual'] }}" id="pax_ch_actual">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="{{ $flight_details['flight']['pax_inf_actual'] }}" id="pax_inf_actual_pax">

                        </td>
                        <td class="border-0 text-center">

                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px fs-8 text-center ps-0"
                                value="">

                        </td>
                    </tr>
                    <tr class="h-30px">

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="fs-9 text-dark text-nowrap">
                                    {{ $flight_details['departure_airport']['iata_code'] }}-{{ $item->arrivalAirport->iata_code }}
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">

                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $item->pax_adults_actual }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        id="pax_adults_actual_sector">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $item->pax_m_actual }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        id="pax_m_actual_sector">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $item->pax_f_actual }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        id="pax_f_actual_sector">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $item->pax_ch_actual }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        id="pax_ch_actual_sector">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="{{ $item->pax_inf_actual }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                        id="pax_inf_actual_sector_pax">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                        @if ($flight_details['flight']['sector_ldm'] != '[]')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="border-0 text-center">
                                    <input type="text" name="text" value="" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                                </td>
                            @endforeach
                        @else
                            <td class="fs-9 text-dark text-nowrap text-center">
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8"
                                    value="-" disabled>
                            </td>
                        @endif

                    </tr>
                    <tr class="h-30px">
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
                        @endphp
                        <td class="border-0 text-center">
                            <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-40px  fs-8 text-center ps-0">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_m_actual']) ? $item['pax_m_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_m_actual'])
                                    ? $flight_details['flight']['pax_m_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" value="{{ $total_value == 0 ? '-' : $total_value }}"
                                autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-40px  fs-8">
                        </td>
                        <td class="border-0 text-center">
                            @php
                                $total_value = 0;
                                if ($flight_details['flight']['sector_ldm'] != '[]') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_f_actual']) ? $item['pax_f_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_f_actual'])
                                    ? $flight_details['flight']['pax_f_actual']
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
                                        $total_value += is_numeric($item['pax_ch_actual']) ? $item['pax_ch_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_ch_actual'])
                                    ? $flight_details['flight']['pax_ch_actual']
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
                            <input type="text" name="text" autocomplete="off"
                                value=" "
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
                            <input type="text" name="text" autocomplete="off" value=""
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
                            value="{{ $flight_details['flight']['ckin_desk_used'] }}">
                    </td>
                </tr>
                <tr>
                    <td class="fs-9 text-dark" colspan="3">CKIN Counter No.</td>
                </tr>
                <tr>
                    <td colspan="3">
                        <input type="text" name="text" autocomplete="off"
                            class="input rounded mb-1 fs-8 border border-dark fs-8 border-opacity-50"
                            value="{{ $flight_details['flight']['ckin_desk_no'] }}">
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
                @endphp
                <tr>
                    <td class="d-flex pt-12 fs-2 fw-bolder text-danger ps-5">
                        @if($flight_details['airline']['flag_mvt_ldm'] == 1 )
                        PAX  &nbsp; &nbsp;: {{$flight_details['flight']['pax_mvt_total']}} + {{$total_value_inf}} INF
                        @else
                        @if($total_value == 0 AND $total_value_inf == 0)
                        @else
                            PAX &nbsp; &nbsp;:
                                    {{$total_value}}
                                @if($total_value_inf > 0)
                                    + {{$total_value_inf}} INF
                                @else
                                   + 0 INF
                                @endif
                            @endif
                        @endif
                    </td>
                    <td class="d-flex pt-2 fs-2 fw-bolder text-danger ps-5">
                        @if($total_bags != 0)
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
                            <th colspan="8" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">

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
                                <input type="input" value="{{ $flight_details['flight']['crew'] }}" name="text"
                                    autocomplete="off"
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
                                    class="table-heading-conf border-bottom py-0 border-dark fw-semibold ps-1">Payload</th>
                                <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">CARGO
                                    </td>
                                <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">BAG
                                    </td>
                                <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">MAIL
                                    </td>
                                <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">EIC
                                    </td>
                                <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">
                                    TRANSIT</td>
                                <th colspan="1" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">TOTAL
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
                                <td class="text-center fs-8 border-0"></td>
                            </tr>
                        <tbody>
                            <tr class="h-30px">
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

                                <td class="ps-3">
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $flight_details['flight']['cmp_total_wt'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8">
                                </td>
                            </tr>
                            <tr class="h-30px">
                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="fs-9 text-dark text-nowrap">
                                            {{ $item->arrivalAirport->iata_code }}-{{ $flight_details['departure_airport']['iata_code'] }}
                                        </td>
                                    @endforeach
                                @else
                                    <td class="fs-9 text-dark text-nowrap ">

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
                                    <td class="text-center">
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
                                    <td class="text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text" value="{{ $item->baggage_pcs }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="baggage_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center">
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
                                    <td class="text-center">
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
                                    <td class="ps-5 text-center">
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
                                    <td class="text-center">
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
                                    <td class="ps-5 text-center">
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
                                    <td class="text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-5 text-center">
                                            <input type="text" name="text" value="{{ $item->transit_pcs }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                                id="transit_pcs_sector">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-5 text-center">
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
                                    <td class="text-center">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif

                                @if ($flight_details['flight']['sector_ldm'] != '[]')
                                    @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                        <td class="ps-3">
                                            <input type="text" name="text" value="{{ $item->total_dead_weight }}"
                                                autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8">
                                        </td>
                                    @endforeach
                                @else
                                    <td class="ps-3">
                                        <input type="text" name="text" autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8"
                                            value="-" disabled>
                                    </td>
                                @endif
                            </tr>
                            <tr class="h-30px">
                                <td class="fs-9 text-dark">Total</td>


                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['cargo_pcs']) ? $item['cargo_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['cargo_pcs'])
                                            ? $flight_details['flight']['cargo_pcs']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['cargo']) ? $item['cargo'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['cargo'])
                                            ? $flight_details['flight']['cargo']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['baggage_pcs'])
                                            ? $flight_details['flight']['baggage_pcs']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['baggage']) ? $item['baggage'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['baggage'])
                                            ? $flight_details['flight']['baggage']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['mail_pcs']) ? $item['mail_pcs'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['mail_pcs'])
                                            ? $flight_details['flight']['mail_pcs']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['mail']) ? $item['mail'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['mail'])
                                            ? $flight_details['flight']['mail']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>


                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['eic'])
                                            ? $flight_details['flight']['eic']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['eic'])
                                            ? $flight_details['flight']['eic']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>

                                <td class="ps-5 text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['transit'])
                                            ? $flight_details['flight']['transit']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>


                                <td class="text-center">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['transit'])
                                            ? $flight_details['flight']['transit']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1"
                                        value="{{ $total_value }}">
                                </td>
                                <td class="ps-3">
                                    @php
                                        $total_value = 0;
                                        if (
                                            !empty($flight_details['flight']['sector_ldm']) &&
                                            $flight_details['flight']['sector_ldm'] != '-'
                                        ) {
                                            foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                                $total_value += is_numeric($item['total_dead_weight'])
                                                    ? $item['total_dead_weight']
                                                    : 0;
                                            }
                                        }
                                        $total_value += is_numeric($flight_details['flight']['cmp_total_wt'])
                                            ? $flight_details['flight']['cmp_total_wt']
                                            : 0;
                                    @endphp
                                    <input type="text" name="text" autocomplete="off"
                                        value="{{ $total_value }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded text-center ps-0 mb-1 w-55px w-xxl-60px fs-8 ps-1">
                                </td>

                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="row pt-5">
            <div class="col-sm-5 ps-lg-5">
                <label for="note_1" class="ps-2 w-100px fw-semibold table-heading-conf mb-0">Notes - 1</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="{{ $flight_details['flight']['note_1'] }}" id="note_1" name="note_1">
                <div class="text-danger" id="error_note_1"></div>
            </div>
            <div class="col-sm-5 pe-1 ps-lg-0">
                <label for="note_2" class="ps-2 w-100px fw-semibold table-heading-conf mb-0">Notes - 2</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="{{ $flight_details['flight']['note_2'] }}" id="note_2" name="note_2">
                <div class="text-danger" id="error_note_2"></div>
            </div>
            <div class="col col-lg-2 col-sm-12 pt-1 d-flex justify-content-end align-items-end">
                <button class="submitButton-green submitButton saveFlightNotes me-2 w-125px">Save
                    Changes</button>
                <button
                    class="submitButton-yellow submitButton resetFlightNotes w-90px mx-0 mt-5 float-end">Reset</button>
            </div>
        </div>
        <div class="row w-100 m-0 pt-0" id="cancel_flight_div">
            <div class="col d-flex justify-content-end align-items-end pe-0">
                <button id="removeFlightBtn"
                    class="w-150px mb-0 submitButton-yellow submitButton me-0">Remove
                    Flight</button>
                <button data-bs-toggle="modal" data-bs-target="#cancelFlightModal"
                    class="submitButton-red w-150px mb-0 submitButton float-end me-0">Cancel
                    Flight</button>
            </div>
        </div>
        <div class="clearfix"></div>
    </div>
    <div class="tab-pane" id="staffTab">
        <div class="row">
            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                    data-num="1">
                    <div class="col-sm-12 no-padding sla-info">
                        <div class="row justify-content-evenly">
                            <div class="col-lg-3 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col-3 px-0 py-2">
                                        <span
                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">B-COOR</span>
                                        <span class="assigned-service-num"></span>
                                    </div>

                                    <p class="col-9 my-2 fw-semibold">
                                        <span
                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                        <span class="sla-staff-required">Required: 3</span>
                                        <input class="assigned-sla-type" name="t_8" type="hidden"
                                            value="a" />
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-8 p-0">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="h-25px assigned-staff input rounded" name="s_8[]">
                                                <option>Select Staff</option>
                                                <option value="1571">
                                                    HAM - Banu Kurul
                                                </option>
                                                <option value="1764">
                                                    HAM - Christopher Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1560">
                                                    HAM - Dajana Milosevic
                                                </option>
                                                <option value="1747">
                                                    HAM - Daniela Sierak
                                                </option>
                                                <option value="1390">
                                                    HAM - Diana Yanbei Mi
                                                </option>
                                                <option value="1787">
                                                    HAM - Goldy Shikarpuri
                                                </option>
                                                <option value="1153">
                                                    HAM - Homayon Behn
                                                </option>
                                                <option value="1521">
                                                    HAM - Lucia B Koch
                                                </option>
                                                <option value="1519">
                                                    HAM - Marc Schomaker Cabrera
                                                </option>
                                                <option value="578">
                                                    HAM - Massiel Katinska Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1653">
                                                    HAM - Matty Barrow
                                                </option>
                                                <option value="1678">
                                                    HAM - Milani Pawar
                                                </option>
                                                <option value="1497">
                                                    HAM - Monica Di Francesco
                                                </option>
                                                <option value="1608">
                                                    HAM - Monika Birnbacher
                                                </option>
                                                <option value="1558">
                                                    HAM - Müslüm Calar
                                                </option>
                                                <option value="1645">
                                                    HAM - Paulina Alejandra Urra
                                                    Leyton
                                                </option>
                                                <option value="891">
                                                    HAM - Ronni Alexis Montero
                                                    Escalante
                                                </option>
                                                <option value="1529">
                                                    HAM - Suzan Adrian
                                                </option>
                                                <option value="1707">
                                                    HAM - Thu Huong Do
                                                </option>
                                                <option value="1761">
                                                    HAM - Vania Assuncao Barreira
                                                </option>
                                            </select>

                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="staffBtns d-flex text-end">
                                            <button class="button bg-transparent border-0 ms-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-7"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-2 h-6px">
                                            Start Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Start Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-3">
                                            Start Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 mt-2 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                            Release Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Release Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-3">
                                            Release Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mt-2">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                    data-num="1">
                    <div class="col-sm-12 no-padding sla-info">
                        <div class="row justify-content-evenly">
                            <div class="col-lg-3 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col-3 px-0 py-2">
                                        <span
                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">C-COOR</span>
                                        <span class="assigned-service-num"></span>
                                    </div>

                                    <p class="col-9 my-2 fw-semibold">
                                        <span
                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                        <span class="sla-staff-required">Required: 3</span>
                                        <input class="assigned-sla-type" name="t_8" type="hidden"
                                            value="a" />
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-8 p-0">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="h-25px assigned-staff input rounded" name="s_8[]">
                                                <option>Select Staff</option>
                                                <option value="1571">
                                                    HAM - Banu Kurul
                                                </option>
                                                <option value="1764">
                                                    HAM - Christopher Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1560">
                                                    HAM - Dajana Milosevic
                                                </option>
                                                <option value="1747">
                                                    HAM - Daniela Sierak
                                                </option>
                                                <option value="1390">
                                                    HAM - Diana Yanbei Mi
                                                </option>
                                                <option value="1787">
                                                    HAM - Goldy Shikarpuri
                                                </option>
                                                <option value="1153">
                                                    HAM - Homayon Behn
                                                </option>
                                                <option value="1521">
                                                    HAM - Lucia B Koch
                                                </option>
                                                <option value="1519">
                                                    HAM - Marc Schomaker Cabrera
                                                </option>
                                                <option value="578">
                                                    HAM - Massiel Katinska Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1653">
                                                    HAM - Matty Barrow
                                                </option>
                                                <option value="1678">
                                                    HAM - Milani Pawar
                                                </option>
                                                <option value="1497">
                                                    HAM - Monica Di Francesco
                                                </option>
                                                <option value="1608">
                                                    HAM - Monika Birnbacher
                                                </option>
                                                <option value="1558">
                                                    HAM - Müslüm Calar
                                                </option>
                                                <option value="1645">
                                                    HAM - Paulina Alejandra Urra
                                                    Leyton
                                                </option>
                                                <option value="891">
                                                    HAM - Ronni Alexis Montero
                                                    Escalante
                                                </option>
                                                <option value="1529">
                                                    HAM - Suzan Adrian
                                                </option>
                                                <option value="1707">
                                                    HAM - Thu Huong Do
                                                </option>
                                                <option value="1761">
                                                    HAM - Vania Assuncao Barreira
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="staffBtns d-flex text-end">
                                            <button class="button bg-transparent border-0 ms-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-7"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-2 h-6px">
                                            Start Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Start Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-3">
                                            Start Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 mt-2 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                            Release Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Release Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-3">
                                            Release Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mt-2">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                    data-num="1">
                    <div class="col-sm-12 no-padding sla-info">
                        <div class="row justify-content-evenly">
                            <div class="col-lg-3 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col-3 px-0 py-2">
                                        <span
                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">CKIN</span>
                                        <span class="assigned-service-num"></span>
                                    </div>

                                    <p class="col-9 my-2 fw-semibold">
                                        <span
                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                        <span class="sla-staff-required">Required: 3</span>
                                        <input class="assigned-sla-type" name="t_8" type="hidden"
                                            value="a" />
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-8 p-0">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="h-25px assigned-staff input rounded" name="s_8[]">
                                                <option>Select Staff</option>
                                                <option value="1571">
                                                    HAM - Banu Kurul
                                                </option>
                                                <option value="1764">
                                                    HAM - Christopher Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1560">
                                                    HAM - Dajana Milosevic
                                                </option>
                                                <option value="1747">
                                                    HAM - Daniela Sierak
                                                </option>
                                                <option value="1390">
                                                    HAM - Diana Yanbei Mi
                                                </option>
                                                <option value="1787">
                                                    HAM - Goldy Shikarpuri
                                                </option>
                                                <option value="1153">
                                                    HAM - Homayon Behn
                                                </option>
                                                <option value="1521">
                                                    HAM - Lucia B Koch
                                                </option>
                                                <option value="1519">
                                                    HAM - Marc Schomaker Cabrera
                                                </option>
                                                <option value="578">
                                                    HAM - Massiel Katinska Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1653">
                                                    HAM - Matty Barrow
                                                </option>
                                                <option value="1678">
                                                    HAM - Milani Pawar
                                                </option>
                                                <option value="1497">
                                                    HAM - Monica Di Francesco
                                                </option>
                                                <option value="1608">
                                                    HAM - Monika Birnbacher
                                                </option>
                                                <option value="1558">
                                                    HAM - Müslüm Calar
                                                </option>
                                                <option value="1645">
                                                    HAM - Paulina Alejandra Urra
                                                    Leyton
                                                </option>
                                                <option value="891">
                                                    HAM - Ronni Alexis Montero
                                                    Escalante
                                                </option>
                                                <option value="1529">
                                                    HAM - Suzan Adrian
                                                </option>
                                                <option value="1707">
                                                    HAM - Thu Huong Do
                                                </option>
                                                <option value="1761">
                                                    HAM - Vania Assuncao Barreira
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="staffBtns d-flex text-end">
                                            <button class="button bg-transparent border-0 ms-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-7"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-2 h-6px">
                                            Start Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Start Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-3">
                                            Start Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 mt-2 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                            Release Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Release Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-3">
                                            Release Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mt-2">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                    data-num="1">
                    <div class="col-sm-12 no-padding sla-info">
                        <div class="row justify-content-evenly">
                            <div class="col-lg-3 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col-3 px-0 py-2">
                                        <span
                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">GATE</span>
                                        <span class="assigned-service-num"></span>
                                    </div>

                                    <p class="col-9 my-2 fw-semibold">
                                        <span
                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                        <span class="sla-staff-required">Required: 3</span>
                                        <input class="assigned-sla-type" name="t_8" type="hidden"
                                            value="a" />
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-8 p-0">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="h-25px assigned-staff input rounded" name="s_8[]">
                                                <option>Select Staff</option>
                                                <option value="1571">
                                                    HAM - Banu Kurul
                                                </option>
                                                <option value="1764">
                                                    HAM - Christopher Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1560">
                                                    HAM - Dajana Milosevic
                                                </option>
                                                <option value="1747">
                                                    HAM - Daniela Sierak
                                                </option>
                                                <option value="1390">
                                                    HAM - Diana Yanbei Mi
                                                </option>
                                                <option value="1787">
                                                    HAM - Goldy Shikarpuri
                                                </option>
                                                <option value="1153">
                                                    HAM - Homayon Behn
                                                </option>
                                                <option value="1521">
                                                    HAM - Lucia B Koch
                                                </option>
                                                <option value="1519">
                                                    HAM - Marc Schomaker Cabrera
                                                </option>
                                                <option value="578">
                                                    HAM - Massiel Katinska Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1653">
                                                    HAM - Matty Barrow
                                                </option>
                                                <option value="1678">
                                                    HAM - Milani Pawar
                                                </option>
                                                <option value="1497">
                                                    HAM - Monica Di Francesco
                                                </option>
                                                <option value="1608">
                                                    HAM - Monika Birnbacher
                                                </option>
                                                <option value="1558">
                                                    HAM - Müslüm Calar
                                                </option>
                                                <option value="1645">
                                                    HAM - Paulina Alejandra Urra
                                                    Leyton
                                                </option>
                                                <option value="891">
                                                    HAM - Ronni Alexis Montero
                                                    Escalante
                                                </option>
                                                <option value="1529">
                                                    HAM - Suzan Adrian
                                                </option>
                                                <option value="1707">
                                                    HAM - Thu Huong Do
                                                </option>
                                                <option value="1761">
                                                    HAM - Vania Assuncao Barreira
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="staffBtns d-flex text-end">
                                            <button class="button bg-transparent border-0 ms-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-7"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-2 h-6px">
                                            Start Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Start Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-3">
                                            Start Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 mt-2 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                            Release Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Release Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-3">
                                            Release Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mt-2">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin"
                    data-num="1">
                    <div class="col-sm-12 no-padding sla-info">
                        <div class="row justify-content-evenly">
                            <div class="col-lg-3 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col-3 px-0 py-2">
                                        <span
                                            class="label font-md assigned-service label-warning-ActStaff default-label-staff">TRC</span>
                                        <span class="assigned-service-num"></span>
                                    </div>

                                    <p class="col-9 my-2 fw-semibold">
                                        <span
                                            class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                        <span class="sla-staff-required">Required: 3</span>
                                        <input class="assigned-sla-type" name="t_8" type="hidden"
                                            value="a" />
                                    </p>
                                </div>
                                <div class="row">
                                    <div class="col-8 p-0">
                                        <div class="input-group">
                                            <select type="text" name="text" autocomplete="off"
                                                class="h-25px assigned-staff input rounded" name="s_8[]">
                                                <option>Select Staff</option>
                                                <option value="1571">
                                                    HAM - Banu Kurul
                                                </option>
                                                <option value="1764">
                                                    HAM - Christopher Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1560">
                                                    HAM - Dajana Milosevic
                                                </option>
                                                <option value="1747">
                                                    HAM - Daniela Sierak
                                                </option>
                                                <option value="1390">
                                                    HAM - Diana Yanbei Mi
                                                </option>
                                                <option value="1787">
                                                    HAM - Goldy Shikarpuri
                                                </option>
                                                <option value="1153">
                                                    HAM - Homayon Behn
                                                </option>
                                                <option value="1521">
                                                    HAM - Lucia B Koch
                                                </option>
                                                <option value="1519">
                                                    HAM - Marc Schomaker Cabrera
                                                </option>
                                                <option value="578">
                                                    HAM - Massiel Katinska Dulanto
                                                    Gamarra
                                                </option>
                                                <option value="1653">
                                                    HAM - Matty Barrow
                                                </option>
                                                <option value="1678">
                                                    HAM - Milani Pawar
                                                </option>
                                                <option value="1497">
                                                    HAM - Monica Di Francesco
                                                </option>
                                                <option value="1608">
                                                    HAM - Monika Birnbacher
                                                </option>
                                                <option value="1558">
                                                    HAM - Müslüm Calar
                                                </option>
                                                <option value="1645">
                                                    HAM - Paulina Alejandra Urra
                                                    Leyton
                                                </option>
                                                <option value="891">
                                                    HAM - Ronni Alexis Montero
                                                    Escalante
                                                </option>
                                                <option value="1529">
                                                    HAM - Suzan Adrian
                                                </option>
                                                <option value="1707">
                                                    HAM - Thu Huong Do
                                                </option>
                                                <option value="1761">
                                                    HAM - Vania Assuncao Barreira
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="staffBtns d-flex text-end">
                                            <button class="button bg-transparent border-0 ms-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-7"></div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-2 h-6px">
                                            Start Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Start Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col pe-0 ps-5">
                                        <p class="no-padding staffTime mt-3">
                                            Start Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 mt-2 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-sm-6 p-0">
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                            Release Time
                                            <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mb-2">
                                        <div class="input rounded h-25px">2024-03-31</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-1 h-6px">
                                            Release Time
                                            <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col px-0">
                                        <p class="no-padding staffTime mt-3">
                                            Release Time
                                            <span
                                                class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                        </p>
                                    </div>
                                    <div class="col-6 d-flex mt-2">
                                        <div class="no-padding">
                                            <input type="text" name="text" autocomplete="off"
                                                class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                        </div>
                                        <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                class="w-6 h-6 h-20px">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row pt-5">
            <div class="col-sm-5">
                <label class="pb-1 w-100px fw-semibold">Notes - 1</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="">
            </div>
            <div class="col-sm-5 pe-1 ps-0">
                <label class="pb-1 w-100px fw-semibold">Notes - 2</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="">
            </div>
            <div class="col col-lg-2 col-sm-6 mt-3 pt-1 d-flex justify-content-end align-items-end"><button
                    class="submitButton-green submitButton me-2 w-125px">Save
                    Changes</button>
                <button class="submitButton-yellow submitButton w-90px mx-0 mt-5 float-end">Reset</button>
            </div>
        </div>
        <div class="row w-100 m-0 pt-3" id="cancel_flight_div">
            <div class="col-sm-5 ps-0">
                <label class="pb-1 w-175px fw-semibold">Reason For Cancellation</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="" placeholder="Reason for Cancellation">
            </div>
            <div class="col  pe-1 ps-0">
                <label class="pb-1 w-175px fw-semibold">Cancellation Received at</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="">
            </div>
            <div class="col d-flex justify-content-end align-items-end ">
                <div class="d-flex">
                    <input type="checkbox" name="sod_completed" value="1">
                    <h6 class="pb-1 w-175px fw-semibold ms-2 mt-3">SOD Completed</h6>
                </div>
            </div>
            <div class=" col d-flex justify-content-end align-items-end">
                <button class="submitButton-red w-150px mb-0 submitButton float-end">Cancel
                    Flight</button>
            </div>
        </div>
        <div class="row w-100 m-0 pt-3">
            <div class="col-sm-10 px-0">
                <label class="pb-1 w-175px  fw-semibold">Reason For Removal</label>
                <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                    value="" placeholder="Reason for Removal">
            </div>
            <div class="col d-flex justify-content-end align-items-end">
                <button class="w-150px mb-0 submitButton-red submitButton">Remove
                    Flight</button>
            </div>
        </div>
        <div class="clearfix"></div>


    </div>
</div>

{{-- </form> --}}
<!-- Add Flight Modal Begin -->
<div class="modal fade" id="addFlightNoModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Flight No
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <form action="{{ route('add_flight_no') }}" id="edit_add_flight_no_form" method="POST">
                <div class="modal-body py-4">
                    <div class="row">
                        <input type="hidden" name="airline_id" id="addFlightNo_airline_id">
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px"> Flight No <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="rounded input required" id="flight_info"
                                    name="flight_info">
                                <div class="text-danger" id="error_flight_info"></div>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">From <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <select class="input rounded h-25px fs-8 required" data-control="select2"
                                    data-close-on-select="false"
                                    style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                                    data-placeholder="Select Airline" data-allow-clear="true"
                                    id="departure_airport_id" name="departure_airport_id">
                                    <option value=""></option>
                                    @foreach ($airport as $item)
                                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                            {{ $item->iata_code }}</option>
                                    @endforeach
                                </select>
                                <div class="text-danger" id="error_departure_airport_id"></div>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-2">
                            <label class=" w-200px">To <span class="text-danger">*</span></label>
                            <div class="input-group">

                                <select class="input rounded h-25px fs-8 required" data-control="select2"
                                    data-close-on-select="false"
                                    style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                                    data-placeholder="Select Airline" data-allow-clear="true"
                                    id="arrival_airport_id" name="arrival_airport_id">
                                    <option value=""></option>
                                    @foreach ($airport as $item)
                                        <option value="{{ $item->id }}">{{ $item->icao_code }} |
                                            {{ $item->iata_code }}</option>
                                    @endforeach
                                </select>

                                <div class="text-danger" id="error_arrival_airport_id"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <div class=" d-flex mt-4">
                        <button type="submit" class="submitButton">Add</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- Add Flight Modal End -->

<!-- Add Aircraft Type Modal Begin -->
<div class="modal fade" id="addAircraftTypeModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form action="{{ route('add_aircraft_type') }}" id="addAircraftTypeForm" method="POST">
                <div class="modal-header darkbluebg text-white py-0 px-2">
                    <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Add A/C Type
                    </h5>

                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-4">
                    <div class="row">
                        <input type="hidden" value="" id="addAircraftType_airline_id" name="airline_id">

                        <div class="col-sm-12 d-flex mt-4">
                            <label class=" w-175px">A/C Type</label>
                            <div class="input-group ms-6">

                                <select class="input rounded h-25px fs-8 required" data-control="select2"
                                    data-close-on-select="false"
                                    style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; "
                                    data-placeholder="Select Aircraft Type" data-allow-clear="true"
                                    id="aircraft_type" name="aircraft_type">
                                    <option value=""></option>
                                    @foreach ($master_aircraftTypes as $item)
                                        <option value="{{ $item->id }}">
                                            {{ $item->iata_name }}-{{ $item->icao }}</option>
                                    @endforeach
                                </select>
                                <div class="text-danger" id="error_aircraft_type"></div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer py-1">
                    <div class=" d-flex mt-4">
                        <button type="submit" class="submitButton lh-lg text-center">Add</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Back</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Add Aircraft Type Modal End -->

<!--  Remove Flight Modal Begin -->
<div class="modal fade" id="removeFlightModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Remove Flight
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-4">
                <div class="row">
                    <input type="hidden" value="" id="addAircraftType_airline_id" name="airline_id">

                    <div class="col-sm-12 d-flex mt-4">
                        <label class=" w-lg-225px">Reason For Removal (optional)</label>
                        <div class="input-group ms-6">
                            <textarea cols="50" rows="4" type="text"
                                class="input rounded border border-dark fs-8 border-opacity-50" value="" name="removal_reason"
                                id="removal_reason" placeholder="Reason for Removal"></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-1">
                <div class=" d-flex">
                    <button type="submit" id="removeFlight"
                        class="submitButton lh-lg text-center">Remove</button>
                    <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                        data-bs-dismiss="modal" aria-label="Close">Back</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Remove Flight Modal End -->

<!-- Cancel Flight modal -->
<div class="modal fade" id="cancelFlightModal" role="dialog" aria-labelledby="toddlersLabel"
    aria-modal="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="heading">Cancel</span>
                </h5>

                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>

            <form action="javascript:void(0)" id="cancel_flight_form" method="POST">
                <div class="modal-body py-4">
                    <div class="row w-100 m-0 pt-0" id="cancel_flight_div">
                        {{-- <input type="text" name="flight_id" id="c_flight_id">
                        <input type="text" name="flight_datetime" id="c_flight_datetime">
                        <input type="text" name="cancel_from" id="cancel_from"> --}}
                        <div class="col-md-12 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0">Reason For Cancellation</label>
                            <input type="text"
                                class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                value="" name="cancellation_reason" id="cancellation_reason"
                                placeholder="Reason for Cancellation">
                        </div>

                        <div class="col-md-12 mb-2">
                            <label class="w-175px fw-semibold table-heading-conf mb-0">Cancellation Received
                                At</label>
                            <input type="text" name="cancellation_received_at" id="cancellation_received_at"
                                class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                                value="">
                        </div>

                        <div class="col-md-12 ">
                            <div class="d-flex">
                                <input type="checkbox" name="sod_completed" id="sod_completed" class="mb-2">
                                <h6 class="pb-1 w-175px fw-semibold table-heading-conf ms-2 mt-3">
                                    <label for="sod_completed mb-0">SOD Completed</label>
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-1">
                    <div class=" d-flex mt-4">
                        <button type="submit" id="cancelFlight" class="submitButton">Confirm</button>
                        <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                            data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
<!-- Cancel Flight modal -->

@push('scripts')

    <script>
        $(document).ready(function() {
            $('.dmyDatepicker').datetimepicker({
                format:'d-M-Y',
                timepicker:false
            });

            initDateTimePicker();
            function initDateTimePicker() {
                $(".datetimepicker-input").datetimepicker({
                    format:'Y-m-d H:i',
                    step: 5,
                    closeOnDateSelect: true,
                    onChangeDateTime: function(ct, $i) {
                        var formattedDate = moment(ct).format("DD H:mm");
                        if (formattedDate != "Invalid date") {
                            $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                        }
                        $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                        $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                        $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
                    }
                });
            }

            $(document).on('click','.datetimepicker-view',function(){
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

            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            //Dates formatting begin
            $("#std_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#std").val(selectedDate)
            });

            //Dates formatting begin
            $("#ptd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ptd").val(selectedDate)
            });

            //Dates formatting begin
            $("#etd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#etd").val(selectedDate)
            });

            //Dates formatting begin
            $("#tsat_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tsat").val(selectedDate)
            });

            //Dates formatting begin
            $("#tobt_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tobt").val(selectedDate)
            });

            //Dates formatting begin
            $("#atd_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#atd").val(selectedDate)
            });

            //Dates formatting begin
            $("#etot_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#etot").val(selectedDate)
            });

            //Dates formatting begin
            $("#ctot_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ctot").val(selectedDate)
            });

            //Dates formatting begin
            $("#abn_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#abn").val(selectedDate)
            });

            //Dates formatting begin
            $("#sta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#sta").val(selectedDate)
            });

            //Dates formatting begin
            $("#pta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#pta").val(selectedDate)
            });

            //Dates formatting begin
            $("#eta_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#eta").val(selectedDate)
            });

            //Dates formatting begin
            $("#tdn_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#tdn").val(selectedDate)
            });

            //Dates formatting begin
            $("#eibt_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#eibt").val(selectedDate)
            });

            //Dates formatting begin
            $("#ata_display").on('dp.change', function(e) {
                var selectedDate = e.date.format('YYYY-MM-DD HH:mm');
                $("#ata").val(selectedDate)
            });


            function getCurrentUTCTime() {
                const now = new Date();
                const hours = now.getUTCHours();
                const minutes = now.getUTCMinutes();
                const formattedHours = hours.toString().padStart(2, '0');
                const formattedMinutes = minutes.toString().padStart(2, '0');
                return formattedHours + ":" + formattedMinutes;
            }


            $('.getTimeButton').click(function() {
                const utcTime = getCurrentUTCTime();
                // let parentDiv = $(this).parent();
                // parentDiv.find('.utcTimeInput').val(utcTime);
            });


            //Dates formatting end

            $("#airline_id").on('change', function() {
                getAirlineFlights();
                getAirlineAircraftType();
                getAirlineAircraft();
            });

            function getAirlineFlights() {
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
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft type";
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
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft type";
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
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft type";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            }


            $('.removeButton').click(function() {
                $('#delayRows .row:last').remove();
            });

            $('#reset').click(function() {
                jQuery('.flighInfoHtmlContent').empty();
                jQuery('.flighInfoHtmlContent2').show();
                $('.flighInfoHtmlContent2 select[data-control="select2"]').select2();
            });

            $('.removeButton').click(function() {
                $('#delayRowsContainer .row:last').remove();

                var rowCount = $('#loop_delay .row').length;
                if (rowCount > 1) {
                    $('#loop_delay .row:last').remove();
                }
            });


            $('#add_airline').on('click', function() {

                var airline_name = $('#airline_name').val();
                $.ajax({
                    url: "{{ route('add_airline') }}",
                    method: 'POST',
                    data: {
                        airline_name: airline_name
                    },
                    success: function(data) {
                        toastr.success("Success", "Airline Added!", MESSAGE_SUCCESS);
                    }
                });
            });

            /*$('#add_aircraft_type').on('click', function() {
                var airline_id = $('#airline_id').val();
                var aircraft_type = $('#aircraft_type').val();

                $.ajax({
                    url: "{{ route('add_aircraft_type') }}",
                    method: 'POST',
                    data: {
                        airline_id: airline_id,
                        aircraft_type: aircraft_type
                    },
                    success: function(data) {
                        console.log(data.message);
                        toastr.success("Success", data.message, MESSAGE_SUCCESS);
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft type";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            });*/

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
                        // console.log(data.message);
                        toastr.success("Success", data.message, MESSAGE_SUCCESS);
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add aircraft reg";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });
            });

            //Add Flight Number Begin
            $("#addFlightNo").on('click', function() {
                var airline_id = $("#airline_id").val();
                if (airline_id) {
                    $("#addFlightNo_airline_id").val(airline_id);
                    $('#addFlightNoModal').modal('show');
                    // $('#add_flight_no_form [data-control="select2"]').remove();
                    // .select2({ dropdownParent: "#addFlightNoModal" });
                    // $("#departure_airport_id").select2({ dropdownParent: "#addFlightNoModal" });
                } else {
                    toastr.error("Error", 'Select airline first.', MESSAGE_ERROR);
                }
            });

            $(document).on('submit', '#edit_add_flight_no_form', function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var form_fields = $(this).serializeArray();
                var flag = true;
                $.each(form_fields, function(index, field) {
                    var f_name = field.name;
                    var f_value = field.value;
                    if ($("#" + f_name).hasClass('required') && f_value == '') {
                        flag = false;
                        $("#error_" + f_name).html(f_name + " is required.");
                    } else {
                        $("#error_" + f_name).html("");
                    }
                });
                if (flag == true) {
                    // console.log(url);
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    // ShowNotification(data.message,'failed');
                                    toastr.error("Error", data.message, MESSAGE_ERROR);
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#addFlightNoModal").modal('hide');
                                $("#add_flight_no_form")[0].reset();
                                getAirlineFlights();
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                                // ShowNotification(data.message,'success');
                            }

                            // toastr.success("Success", data.message, MESSAGE_SUCCESS);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            //Add Aircraft Type Begin
            $("#addAircraftType").on('click', function() {
                var airline_id = $("#airline_id").val();
                if (airline_id) {
                    $("#addAircraftType_airline_id").val(airline_id);
                    $('#addAircraftTypeModal').modal('show');
                    // $('#addAircraftTypeForm [data-control="select2"]').select2({ dropdownParent: "#addAircraftTypeModal" });
                } else {
                    toastr.error("Error", 'Select airline first.', MESSAGE_ERROR);
                }
            });

            $(document).on('submit', '#addAircraftTypeForm', function(e) {
                e.preventDefault();
                var url = $(this).attr('action');
                var form_fields = $(this).serializeArray();
                var flag = true;
                $.each(form_fields, function(index, field) {
                    var f_name = field.name;
                    var f_value = field.value;
                    if ($("#" + f_name).hasClass('required') && f_value == '') {
                        flag = false;
                        $("#error_" + f_name).html(f_name + " is required.");
                    } else {
                        $("#error_" + f_name).html("");
                    }
                });
                if (flag == true) {
                    // console.log(url);
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: form_fields,
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    // ShowNotification(data.message,'failed');
                                    toastr.error("Error", data.message, MESSAGE_ERROR);
                                } else {
                                    $("#error_" + data.error_code).html(data.message);
                                }
                            } else {
                                $("#addAircraftTypeModal").modal('hide');
                                $("#addAircraftTypeForm")[0].reset();
                                getAirlineAircraftType();
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                                // ShowNotification(data.message,'success');
                            }

                            // toastr.success("Success", data.message, MESSAGE_SUCCESS);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });
            //Add Aircraft Type End

            //Flight Notes Begin
            $(document).on('click', '.saveFlightNotes', function() {
                var url = "{{ route('flight-watch.update_flight_note') }}";
                var note_1 = $('#note_1').val() ?? '';
                var note_2 = $('#note_2').val() ?? '';
                var flight_id = $('#flight_id').val() ?? '';
                var flag = true;
                var flight_datetime = $("#flight_datetime").val();
                // console.log(flight_datetime);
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
                                // $("#add_flight_no_form")[0].reset();
                                // customMethod(flight_datetime)
                                // my_method(flight_datetime)
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            $(document).on('click', '.resetFlightNotes', function() {
                $('#note_1').val('');
                $('#note_2').val('');
            });
            //Flight Notes End

            $(document).on('click', '#cancelFlight', function() {
                var cancellation_reason = $('#cancellation_reason').val() ?? '';
                var cancellation_received_at = $('#cancellation_received_at').val() ?? '';
                var sod_completed = $('#sod_completed').prop('checked') ? 1 : '';;
                var flight_id = $('#flight_id').val() ?? '';
                var date = $('#input_date').val();
                if (confirm('Are you sure you want to cancel flight?')) {
                    $.ajax({
                        url: "{{ route('flight-watch.cancel_flight') }}",
                        method: 'POST',
                        data: {
                            'flight_datetime': date,
                            'flight_id': flight_id,
                            'cancellation_reason': cancellation_reason,
                            'cancellation_received_at': cancellation_received_at,
                            'sod_completed': sod_completed,
                        },
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    toastr.error("Error", data.message, MESSAGE_ERROR);
                                } else {
                                    $("#error_note_1").text(data.message);
                                }
                            } else {
                                // $("#add_flight_no_form")[0].reset();
                                customMethod(date)
                                my_method(date)
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });

            $(document).on('click',"#removeFlightBtn",function(){
                $("#removeFlightModal").modal("show");
            })

            $('#removeFlight').on('click', function() {
                var removal_reason = $('#removal_reason').val() ?? '';
                var flight_id = $('#flight_id').val() ?? '';
                var date = $('#input_date').val();
                if (confirm('Are you sure you want to remove flight?')) {
                    $.ajax({
                        url: "{{ route('flight-watch.remove_flight') }}",
                        method: 'POST',
                        data: {
                            'flight_datetime': date,
                            'flight_id': flight_id,
                            'removal_reason': removal_reason,
                            'updated_by_id': "{{\Auth::user()->id??0}}"
                        },
                        success: function(data) {
                            if (data.status == false) {
                                if (data.error_code == "error_exception") {
                                    toastr.error("Error", data.message, MESSAGE_ERROR);
                                } else {
                                    $("#error_note_1").text(data.message);
                                }
                            } else {
                                // $("#add_flight_no_form")[0].reset();
                                $("#removeFlightModal").modal("hide");
                                $('#removal_reason').val("");
                                customMethod(date)
                                my_method(date)
                                toastr.success("Success", data.message, MESSAGE_SUCCESS);
                            }
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = xhr.responseJSON && xhr.responseJSON.message ?
                                xhr
                                .responseJSON.message : "Failed to add Flight No ";
                            toastr.error("Error", errorMessage, MESSAGE_ERROR);
                        }
                    });
                }
            });
            // $('#addRowBtn').click(function() {

            //     var clonedRow = $('#delayRows_1').clone().removeAttr('id');

            //     clonedRow.show().appendTo('#delayRowsContainer');

            //     var newRow = $('#delayRows .row').first().clone().show();
            //     $('#delayRows').append(newRow);
            // });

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
                        success: function(response) {
                            // console.log(response);
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                @endforeach
            }

            $('#addRowBtn').click(function() {

                var clonedRow = $('#delayRows_1').clone().removeAttr('id');
                clonedRow.show().appendTo('#delayRowsContainer');
            });

            $('#addRowBtn_create').click(function() {
                var newRow = $('#delayRows .row').first().clone().show();
                $('#delayRows').append(newRow);
            });


            $('#update_data').on('click', function() {

                var delayData_create = [];
                $('#delayRows .row').each(function() {
                    var delayCode = $(this).find('.delay-code').val();
                    var delayTime = $(this).find('.delay-time').val();
                    delayData_create.push({
                        delay_code: delayCode,
                        delay_time: delayTime
                    });
                });



                var delayData = [];
                $('#delayRowsContainer  .row').each(function() {
                    var delayCode = $(this).find('.delay-code-1').val();
                    var delayTime = $(this).find('.delay-time-1').val();
                    delayData.push({
                        delay_code: delayCode,
                        delay_time: delayTime
                    });
                });

                // console.log("Update is ",delayData);
                // console.log("Create is ",delayData_create);

                updateValues();

            var formData = {};
            var inputIds = ['flight_id','airline_id','flight_number' ,'call_sign', 'aircraft_type_id', 'aircraft_regn_id', 'gate', 'pos', 'abn', 'std', 'sta', 'etd', 'ptd',
             'atd', 'etot', 'pta', 'eta', 'tobt', 'tdn', 'eibt', 'ata', 'tsat', 'aircraft_config_a', 'aircraft_config_c', 'aircraft_config_w',
             'aircraft_config_y', 'cfg_capacity_a', 'cfg_capacity_c', 'cfg_capacity_w', 'cfg_capacity_y', 'aircraft_id', 'pax_a_booked', 'pax_c_booked',
             'pax_w_booked', 'pax_y_booked', 'pax_inf_booked', 'pax_a_booked_sector', 'pax_c_booked_sector', 'pax_w_booked_sector', 'pax_y_booked_sector',
              'pax_inf_booked_sector', 'pax_a_actual', 'pax_c_actual', 'pax_w_actual', 'pax_y_actual', 'pax_inf_actual', 'pax_a_actual_sector', 'pax_c_actual_sector',
              'pax_w_actual_sector', 'pax_y_actual_sector', 'pax_inf_actual_sector','pax_adults_actual','pax_m_actual','pax_f_actual','pax_ch_actual','pax_inf_actual_pax',
              'pax_adults_actual_sector','pax_m_actual_sector','pax_f_actual_sector','pax_ch_actual_sector','pax_inf_actual_sector_pax',
              'oa','ob','oc','od','oe','oa_sector','ob_sector','oc_sector','od_sector','oe_sector',
              'tof_fuel','trip','eet','block','rtow','mtow','doi_trc','dow','pantry','crew',
              'baggage','baggage_pcs','cargo','cargo_pcs','mail','mail_pcs', 'eic_pcs','transit_pcs','transit','eic',
              'baggage_sector','baggage_pcs_sector','cargo_sector','cargo_pcs_sector','mail_sector','mail_pcs_sector', 'eic_pcs_sector','transit_pcs_sector','transit_sector','eic_sector',
              'flight_datetime','taxi','ctot',
              'std_meal_f','std_meal_c','std_meal_w','std_meal_y','std_meal_inf',
              'spcl_meal_f','spcl_meal_c','spcl_meal_w','spcl_meal_y','spcl_meal_inf', 'cfg_capacity_s','cfg_capacity_m','cfg_capacity_j'
            ];

                inputIds.forEach(function(id) {
                    formData[id] = $('#' + id).val();
                });


                formData.delay_data = delayData;
                formData.delay_data_create = delayData_create;
                var flight_datetime = $("#flight_datetime").val();
                console.log(formData);
                $.ajax({
                    url: "{{ route('update_flight') }}",
                    method: 'POST',
                    data: formData,
                    success: function(data) {
                        toastr.success("Success", data.message, MESSAGE_SUCCESS);
                        // console.log(data);
                        customMethod(flight_datetime)
                        my_method(flight_datetime)
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                            .responseJSON.message : "Failed to add Flight No ";
                        toastr.error("Error", errorMessage, MESSAGE_ERROR);
                    }
                });

            });

        })
    </script>
