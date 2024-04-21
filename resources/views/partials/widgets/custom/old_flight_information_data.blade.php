@push('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet" />
@endpush
{{-- <form method="POST" action="#" accept-charset="UTF-8" class="form-horizontal" id="form_flight_watch"> --}}
    <ul class="nav nav-tabs nav-line-tabs" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#flightDetailsTab" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active">Flight
                Details
                <span class="underline"></span>
            </a>
        </li>
        <li class="nav-item-inner ms-2" role="presentation">
            <a role="tab" aria-selected="false" href="#staffTab" data-bs-toggle="tab"
                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                tabindex="-1">Staff
                <span class="underline"></span>
            </a>
        </li>
        <div class="col-lg-10 col-md-8 col-sm-6 ms-lg-16  ms-sm-0 d-flex justify-content-end align-items-end">

            <button
                class="submitButton-green submitButton w-100px" id="update_data">Save
                Changes</button>
            <button class="submitButton-yellow submitButton mt-5 me-2 float-end" id="reset">Reset</button>
        </div>
    </ul>
    <input type="hidden" value="{{ $flight_details['flight']['id'] }}" id="flight_id">
    <div class="tab-content">
        <div class="tab-pane active" id="flightDetailsTab">
            <div class="row mt-3 px-1">
                <div class="col-lg-2 col-sm-6 pe-2 w-lg-275px">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Airline / Operator
                    </div>
                    <div class="d-flex">
                        <div class="input-group">
                            <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                                style="  white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis; "
                                data-placeholder="Select Airline" data-allow-clear="true" id="airline-f-info">
                                <option></option>
                                @foreach ($airlines as $airline)
                                    <option value="{{ $airline->id }}"
                                        {{ $airline->id == $flight_details['airline_id'] ? 'selected' : '' }}>
                                        {{ $airline->icao }} |
                                        {{ empty($airline->iata) ? ' ' : $airline->iata }} |<br> {{ $airline->name }}
                                    </option>
                                @endforeach                
                            </select>
                        </div>
                        <div class="d-flex align-items-center">
                            <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#addoperator">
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

                <div class="col px-2 ">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Flight No.
                    </div>
                    <div class="d-flex">
                        <div class="input-group">
                            <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                                data-placeholder="Select Flight No" data-allow-clear="true" id="flight-f-info">
                                @foreach ($flights as $flight)
                                    <option @if($flight_details['flight']['flight_info'] == $flight->flight_info) selected @endif > {{substr($flight->flight_info, 2) }}  
                                        {{ $flight->departureAirport->iata_code ?? null }} - {{ $flight->arrivalAirport->iata_code ?? null }} 
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex align-items-center">
                            <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#addFlightNo">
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
                <div class="col-lg-1 px-2 w-lg-140px col-sm-6">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Call Sign
                    </div>
                    <div class="input-group">
                        <input autocomplete="off" class="input rounded h-25px fs-8" id="call_sign" value="{{$flight_details['flight']['call_sign']}}"/>
                    </div>
                </div>
                <div class="col-lg-1 px-2 w-lg-140px col-sm-6">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Date
                    </div>
                    <div class="input-group">

                        <input autocomplete="off" class="input rounded h-25px fs-8" type="date"
                            value="{{ $flight_details['scheduled_departure_date_format'] }}"  />
                    </div>
                </div>
                <div class="col px-2 ">
                    <div class="table-heading-conf fw-semibold ps-2">
                        A/C Type
                    </div>
                    <div class="d-flex">
                        <div class="input-group" >
                            <select class="input rounded h-25px fs-8"
                                    data-control="select2"
                                    data-close-on-select="false"
                                    data-placeholder="Select A/C Type"
                                    data-allow-clear="true"
                                      id="aircraft_type_id">
                                @if(isset( $flight_details['flight']['aircraft_type_id'] ))
                                <option selected value="{{ $flight_details['flight']['aircraft_type_id'] }}" >{{ $flight_details['aircraftType']['icao'] }}</option>
                                @else
                                <option selected disabled >Select Aircraft Type</option>
                                @endif
                                @foreach ($aircraftTypes as $aircraftType)
                                <option value="{{ $aircraftType->id }}" >
                                    {{ $aircraftType->icao }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex align-items-center">
                            <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#addaircraftType">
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
                <div class="col px-2">
                    <div class="table-heading-conf fw-semibold ps-2">
                        A/C REGN
                    </div>
                    <div class="d-flex">
                        <div class="input-group">
                            <select class="input rounded h-25px fs-8" data-control="select2" data-close-on-select="false"
                                data-placeholder="Select A/C REGN" data-allow-clear="true" id="aircraft_regn_id">
                                @if(isset( $flight_details['aircraft_id'] ))
                                <option selected value="{{ $flight_details['aircraft']['id'] }}">{{ $flight_details['aircraft']['name'] }}</option>
                                @else
                                <option selected >Select Aircraft Regn</option>
                                @endif
                                @foreach ($aircrafts as $aircraft)
                                    <option value="{{ $aircraft->id }}"
                                        >
                                        {{ $aircraft->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex align-items-center">
                            <a class="button ms-1">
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
                <div class="col-lg-1 ol-sm-6  px-2">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Gate
                    </div>
                    <div class="input-group">
                        <input autocomplete="off" class="input rounded h-25px fs-8"
                            value="{{ $flight_details['flight']['gate'] }}"  id="gate" />
                    </div>
                </div>
                <div class="col-lg-1 ol-sm-6  px-2">
                    <div class="table-heading-conf fw-semibold ps-2">
                        Stand
                    </div>
                    <div class="input-group">
                        <input autocomplete="off" class="input rounded h-25px fs-8"
                            value="{{ $flight_details['flight']['pos'] }}"   id="pos"/>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="addoperator" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
                aria-modal="true" id="airline">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-0 px-2">
                            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Add Operator
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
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
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Add Delay Code
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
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
            <div class="modal fade" id="addFlightNo" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
                aria-modal="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-0 px-2">
                            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Add Flight No
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body py-4">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-2">
                                    <label class=" w-200px"> Flight No</label>
                                    <div class="input-group">
                                        <input type="text" class="rounded input" id="flight_info">
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-2">
                                    <label class=" w-200px">From</label>
                                    <div class="input-group">
                                        <select type="text" class="input rounded fs-8 h-20px mb-1"
                                            id="from" required>
                                            <option selected disabled>Select Departure Airport</option>
                                            @foreach ($airport as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->iata_code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-12 d-flex mt-2">
                                    <label class=" w-200px">To</label>
                                    <div class="input-group">
                                        <select type="text" class="input rounded fs-8 h-20px mb-1"
                                            required id="to">
                                            <option selected disabled>Select Arrival Airport</option>
                                            @foreach ($airport as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->iata_code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer py-1">
                            <div class=" d-flex mt-4">
                                <button class="submitButton" id="add_flight_no">Add</button>
                                <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                                    data-bs-dismiss="modal" aria-label="Close">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="addaircraftType" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-modal="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-0 px-2">
                            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Add A/C Type
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
                                <span class="fs-3 pt-0" aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body py-4">
                            <div class="row">
                                <div class="col-sm-12 d-flex mt-4">
                                    <label class=" w-175px">A/C Type</label>
                                    <div class="input-group ms-6">
                                        <select type="text" class="input rounded fs-8 h-20px mb-1"
                                            id="aircraft_type" required>
                                            @foreach ($master_aircraftTypes as $item)
                                                <option value="{{ $item->id }}">
                                                    {{ $item->iata_name }}-{{ $item->icao }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" value="{{ $flight_details['airline_id'] }}" id="airline_id">
                        @csrf
                        <div class="modal-footer py-1">
                            <div class=" d-flex mt-4">

                                <button id="add_aircraft_type" class="submitButton lh-lg text-center">Add</button>
                                <button type="button" aria-hidden="true" class="submitButton submitButton-red"
                                    data-bs-dismiss="modal" aria-label="Close">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="addaircraftRegn" tabindex="-1" role="dialog"
                aria-labelledby="toddlersLabel" aria-modal="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content bg-light">
                        <div class="modal-header darkbluebg text-white py-0 px-2">
                            <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                                <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}"
                                    height="35px">
                                Add A/C REGN
                            </h5>

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
                                data-bs-dismiss="modal" aria-label="Close">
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
                <div class="col-lg-2 col-sm-6">
                    <div class="tables-structure mt-4 mx-0 px-2 h-200px">
                        <div class=" d-flex mt-2">
                            <table class="inline-table">
                                <thead>
                                    <tr>
                                        <th colspan="1"
                                            class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                                            Config</th>
                                        <th colspan="1"
                                            class=" border-bottom py-0 border-dark fw-semibold fs-9 text-center text-nowrap">
        
                                        </th>
                                        <th colspan="1"
                                            class=" border-bottom py-0 border-dark fw-semibold fs-9 text-center ">
                                            {{ $flight_details['aircraftType']['icao'] }}</th>
                                        <th colspan="1"
                                            class=" border-bottom py-0 border-dark fw-semibold fs-9 text-center ">
                                            {{ $flight_details['aircraftType']['iata'] }}</th>
                                        <th colspan="1"
                                            class=" border-bottom py-0 border-dark fw-semibold fs-9 text-center text-nowrap">
                                        </th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                    </tr>
                                    <tr class="fs-8 fw-normal text-center">
                                        <td></td>
                                        <td>F</td>
                                        <td>C</td>
                                        <td>W</td>
                                        <td>Y</td>
                                    </tr>
                                </thead>
                                <tbody>
        
                                    <tr class="h-30px">
                                        <td class=" text-dark fs-8">CAP</td>
                                        <td class="border-0">
                                            
                                            <input type="hidden" value="{{$flight_details['aircraft']['id']}}" id="aircraft_id">
                                                <input  type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                    value="{{ $flight_details['aircraft']['config_a'] }}" id="aircraft_config_a">
                                        </td>
                                        <td class="border-0">
                                           
                                                <input  type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                    value="{{ $flight_details['aircraft']['config_c'] }}" id="aircraft_config_c">
                                        </td>
                                        <td class="border-0">
                                           
                                                <input  type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                    value="{{ $flight_details['aircraft']['config_w'] }}" id="aircraft_config_w">
                                        </td>
                                        <td class="border-0">
                                            
                                                <input  type="text" name="text" autocomplete="off"
                                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                    value="{{ $flight_details['aircraft']['config_y'] }}" id="aircraft_config_y">
                                        </td>
                                    </tr>
                                    <tr class="h-75px">
                                        <td class=" text-dark fs-8">CFG</td>
                                        <td class="border-0">
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                value="{{ $flight_details['flight']['capacity_f']  }}" id="cfg_capacity_a">
                                        </td>
                                        <td class="border-0">
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                value="{{ $flight_details['flight']['capacity_c'] }}" id="cfg_capacity_c">
                                        </td>
                                        <td class="border-0">
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                value="{{ $flight_details['flight']['capacity_w'] }}" id="cfg_capacity_w">
                                        </td>
                                        <td class="border-0">
                                            <input type="text" name="text" autocomplete="off"
                                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                                value="{{ $flight_details['flight']['capacity_y'] }}" id="cfg_capacity_y">
                                        </td>
                                    </tr>
                             
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-10 col-sm-12">
                    <div class="tables-structure mt-4 mx-0 ">
                          
                        <div class=" mt-2">
                            <div class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                                MVT</div>
                            <div class="row">
                                    <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                        <div class="fs-8 text-dark pe-1 d-flex"><span class="w-30px me-1">SOBT</span> | <span
                                                class="w-30px ms-1">STD</span></div>
                                        <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                                value="{{ $flight_details['flight']['std']['day_time'] ?? '00 00:00' }}" id="std">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1"></div> | <div class="w-30px ms-1">PTD</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['ptd']['day_time'] ?? '00 00:00' }}" id="ptd">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">EOBT</div> | <div class="w-30px ms-1">ETD</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['etd']['day_time'] ?? '00 00:00' }}" id="etd">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">TSAT</div> | <div class="w-30px ms-1"></div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['tsat']['day_time'] ?? '00 00:00' }}" id="tsat">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">TOBT</div> | <div class="w-30px ms-1"></div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off" 
                                        value="{{ $flight_details['flight']['tobt']['day_time'] ?? '00 00:00' }}" id="tobt">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">AOBT</div> | <div class="w-30px ms-1"> ATD</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                        value="{{ $flight_details['flight']['atd']['day_time'] ?? '00 00:00' }}"
                                        id="atd">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">ETOT</div> | <div class="w-30px ms-1"></div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['etot']['day_time'] ?? '00 00:00' }}" id="etot">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">CTOT</div> | <div class="w-30px ms-1"></div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off" 
                                        value="{{ $flight_details['flight']['ctot']['day_time'] ?? '00 00:00' }}" id="ctot">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">ATOT</div> | <div class="w-30px ms-1"> ABN</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['abn']['day_time'] ?? '00 00:00' }}" id="abn">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">SIBT</div> | <div class="w-30px ms-1">STA</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['sta']['day_time'] ?? '00 00:00' }}" id="sta">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1"> </div> | <div class="w-30px ms-1">PTA</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['pta']['day_time'] ?? '00 00:00' }}" id="pta">
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">ELDT</div> | <div class="w-30px ms-1">ETA</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['eta']['day_time'] ?? '00 00:00' }}" id="eta" />
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">ALDT</div> | <div class="w-30px ms-1">TDN</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['tdn']['day_time'] ?? '00 00:00' }}" id="tdn" />
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">EIBT</div> | <div class="w-30px ms-1"></div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                            value="{{ $flight_details['flight']['eibt']['day_time'] ?? '00 00:00' }}" id="eibt" />
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 d-flex mt-4">
                                    <div class="fs-8 text-dark pe-1 d-flex">
                                        <div class="w-30px me-1">AIBT</div> | <div class="w-30px ms-1">ATA</div>
                                    </div>
                                    <div><input class="input rounded fi-mvt-date fs-8 " autocomplete="off"
                                        value="{{ $flight_details['flight']['ata']['day_time'] ?? '00 00:00' }}" id="ata">
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="row mt-2">
                            <div class="col-lg-1 col-sm-6 d-flex mt-4 ">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                        class="mt-1"data-bs-target="#diversionmodal" />
                                    <span>DIV</span>
                                </label>
                            </div>
                            <div class="col-lg-1 col-sm-6 d-flex mt-4 ">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1" data-bs-toggle="modal"
                                        class="mt-1"data-bs-target="#rrmodal" />
                                    <span>RR</span>
                                </label>
                            </div>
                            <div class="col-lg-2 col-sm-6 d-flex mt-4 ">
                                <label class="radio radio-square fw-semibold text-danger">
                                    <input type="radio" name="radios15_1"class="mt-1"
                                        data-bs-toggle="modal" data-bs-target="#frmodal" />
                                    <span>FR</span>
                                </label>
                            </div>
                            <div class="col-lg-4">
                                @foreach ($flight_delays as $item)
                                    <div id="loop_delay">
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Code <div class="d-flex">
                                                    <select type="text" class="input rounded mb-1 fs-8 h-25px"
                                                        fdprocessedid="xwygei" id="delay_code_{{$item->id}}" >
                                                        @foreach ($flight_delays as $sub)
                                                            <option value="{{$sub->id}}" @if($sub->id==$item->id) selected @endif>{{$sub->delay_code}}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="d-flex align-items-center mt-n1">
                                                        <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#adddelaycode">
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
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Time
                                                <input type="text" name="text" autocomplete="off"
                                                    class="input rounded mb-1 fs-8 h-25px" value="{{$item->delay_date}}" id="delay_date_{{$item->id}}">
                                            </div>    
                                        </div>
                                    </div>

                                    
                                @endforeach
                                    <div id="delayRows_1" style="display:none">
                                        <div class="row check">
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Codes 
                                                <div class="d-flex">
                                                    <select type="text" class="input rounded mb-1 fs-8 h-25px delay-code-1">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                    </select>
                                                    <div class="d-flex align-items-center mt-n1">
                                                        <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#adddelaycode">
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
                                        
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Time
                                                <input type="text" name="text" autocomplete="off" class="input rounded mb-1 fs-8 h-25px delay-time-1">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div id="delayRowsContainer"></div>
                                <input type="hidden" value="{{$flight_details['flight_datetime']}}" id="flight_datetime">
                                @if($flight_delays==null || empty($flight_delays)  || $flight_delays=='[]' )
                                    <div id="delayRows">
                                        <div class="row">
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Code 
                                                <div class="d-flex">
                                                    <select type="text" class="input rounded mb-1 fs-8 h-25px delay-code">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                    </select>
                                                    <div class="d-flex align-items-center mt-n1">
                                                        <a class="button ms-1" data-bs-toggle="modal" data-bs-target="#adddelaycode">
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
                                        
                                            <div class="col-lg-6 col-sm-6">
                                                Delay Time
                                                <input type="text" name="text" autocomplete="off" class="input rounded mb-1 fs-8 h-25px delay-time">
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
                            $total_minutes = ($hours * 60) + $minutes;
                            }else{
                                $total_minutes = "--";
                            }
                            @endphp
                            <div class="col-lg-2 col-sm-6 ">Total Delay
                                <input type="text" name="text" autocomplete="off" 
                                value="{{$total_minutes}}"
                                    class="input rounded mb-1 fs-8 h-25px">
                            </div>
                            @php
                             $flight_delays_count = count($flight_delays);
                            @endphp

                            @if($flight_delays_count > 0 )

                            <div class="col-lg-2 col-sm-6 mt-3 float-end d-flex">
                                <button class="submitButton-green submitButton" id="addRowBtn" >Add</button>
                                <button class="submitButton-red submitButton removeButton" >Remove</button>
                            </div>

                            @else

                            <div class="col-lg-2 col-sm-6 mt-3 float-end d-flex">
                                <button class="submitButton-green submitButton" id="addRowBtn_create" >Add</button>
                                <button class="submitButton-red submitButton removeButton_create" >Remove</button>
                            </div>

                            @endif
                        </div>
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

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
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

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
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

                            <button type="button" class="close w-30px rounded-circle deleteBtn"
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

            <table class=" inline-table" style="width: 18%;">
                <thead>
                    <tr>
                        <th colspan="6" class="table-heading-conf border-bottom py-0 border-dark fw-semibold ">
                            Booked Pax</th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td></td>
                        <td>F</td>
                        <td>C</td>
                        <td>W</td>
                        <td>Y</td>
                        <td>INF</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_a_booked']}}" id="pax_a_booked">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_c_booked']}}" id="pax_c_booked">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_w_booked']}}" id="pax_w_booked">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_y_booked']}}" id="pax_y_booked">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_inf_booked']}}" id="pax_inf_booked">
                        </td>
                    </tr>

                    <tr>

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                        <td class="fs-8 text-dark">{{$item->arrivalAirport->iata_code}}-{{$flight_details['departure_airport']['iata_code']}}</td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_a_booked }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_a_booked_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_c_booked }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_c_booked_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_w_booked }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_w_booked_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_y_booked }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_y_booked_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_inf_booked }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_inf_booked_sector">
                            </td>
                        @endforeach
                        @endif

                    </tr>

                    <tr>
                        <td class="fs-8 text-dark">Total</td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_a_booked']) ? $item['pax_a_booked'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_a_booked']) ? $flight_details['flight']['pax_a_booked'] : 0;
                        @endphp
                        <td>
                            <input type="text" name="text"
                                value="{{$total_value}}" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_c_booked']) ? $item['pax_c_booked'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_c_booked']) ? $flight_details['flight']['pax_c_booked'] : 0;
                        @endphp
                            <input type="text" name="text"
                            value="{{$total_value}}" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_w_booked']) ? $item['pax_w_booked'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_w_booked']) ? $flight_details['flight']['pax_w_booked'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_y_booked']) ? $item['pax_y_booked'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_y_booked']) ? $flight_details['flight']['pax_y_booked'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_inf_booked']) ? $item['pax_inf_booked'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_inf_booked']) ? $flight_details['flight']['pax_inf_booked'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value}}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr>

                    <tr>
                        <td class="fs-9 text-dark">AVBL</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class=" inline-table" style="width: 18%; margin-top: 10px;">
                <thead>
                    <tr>
                        <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Actual Pax
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td></td>
                        <td>F</td>
                        <td>C</td>
                        <td>W</td>
                        <td>Y</td>
                        <td>INF</td>
                        <td>JMP</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td>
                                <input type="text" name="text" 
                                    value="{{ $flight_details['flight']['pax_a_actual'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_a_actual">
                             
                        </td>
                        <td>
                 
                                <input type="text" name="text" 
                                    value="{{ $flight_details['flight']['pax_c_actual'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_c_actual">
                            
                        </td>
                        <td>
                  
                                <input type="text" name="text" 
                                    value="{{ $flight_details['flight']['pax_w_actual'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_w_actual">
                             
                        </td>
                        <td>

                                <input type="text" name="text" 
                                    value="{{ $flight_details['flight']['pax_y_actual'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_y_actual">

                        </td>
                        <td>
                                <input type="text" name="text" 
                                    value="{{ $flight_details['flight']['pax_inf_actual'] }}" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_inf_actual">
                         
                        </td>
                        <td>
                                <input type="text" name="text"  value=""
                                    autocomplete="off" class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr>
                    <tr>

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="fs-8 text-dark">
                                    {{ $item->arrivalAirport->iata_code }}-{{ $flight_details['departure_airport']['iata_code'] }}
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value="{{ $item->pax_a_actual }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_a_actual_sector">
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value="{{ $item->pax_c_actual }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_c_actual_sector">
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value="{{ $item->pax_w_actual }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_w_actual_sector">
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value="{{ $item->pax_y_actual }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_y_actual_sector">
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value="{{ $item->pax_inf_actual }}"
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_inf_actual_sector">
                                </td>
                            @endforeach
                        @endif

                        @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td>
                                    <input type="text" name="text" value=""
                                        autocomplete="off"
                                        class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                                </td>
                            @endforeach
                        @endif

                    </tr>

                    


                    <tr>
                        <td class="fs-8 text-dark">Total</td>
                        @php
                            $total_value = 0;
                            if (
                                !empty($flight_details['flight']['sector_ldm']) &&
                                $flight_details['flight']['sector_ldm'] != '-'
                            ) {
                                foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                    $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                }
                            }
                            $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                ? $flight_details['flight']['pax_a_actual']
                                : 0;
                        @endphp
                        <td>
                            <input type="text" name="text" value="{{ $total_value }}" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                    ? $flight_details['flight']['pax_c_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" value="{{ $total_value }}" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                    ? $flight_details['flight']['pax_w_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off" value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                    ? $flight_details['flight']['pax_y_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off" value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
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
                            <input type="text" name="text" autocomplete="off" value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off" value=" "
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr>


                    <tr>
                        <td class="fs-9 text-dark">AVBL</td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_a_actual'])
                                    ? $flight_details['flight']['pax_a_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                value="{{ intval($flight_details['flight']['capacity_f']) - $total_value  }}">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_c_actual'])
                                    ? $flight_details['flight']['pax_c_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                value="{{ intval($flight_details['flight']['capacity_c']) - $total_value  }}">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_w_actual'])
                                    ? $flight_details['flight']['pax_w_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                value="{{ intval($flight_details['flight']['capacity_w']) - $total_value  }}">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                if (
                                    !empty($flight_details['flight']['sector_ldm']) &&
                                    $flight_details['flight']['sector_ldm'] != '-'
                                ) {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_y_actual'])
                                    ? $flight_details['flight']['pax_y_actual']
                                    : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8"
                                value="{{ intval($flight_details['flight']['capacity_y']) - $total_value  }}">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off" value=" "
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off" value=" "
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class=" inline-table mt-4" style="width: 22%">
                <thead>
                    <tr>
                        <th colspan="7" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">Pax Type</th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td></td>
                        <td>A</td>
                        <td>M</td>
                        <td>F</td>
                        <td>C</td>
                        <td>I</td>
                        <td>JMP</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_adults_actual']}}" id="pax_adults_actual">
                               
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_m_actual']}}" id="pax_m_actual">
                               
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_f_actual']}}" id="pax_f_actual">
                               
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_ch_actual']}}" id="pax_ch_actual">
                               
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['pax_inf_actual']}}" id="pax_inf_actual_pax">
                               
                        </td>
                        <td>
                           
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="">
                               
                        </td>
                    </tr>

                    <tr>

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                        <td class="fs-8 text-dark">{{$item->arrivalAirport->iata_code}}-{{$flight_details['departure_airport']['iata_code']}}</td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_adults_actual }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_adults_actual_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_m_actual }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_m_actual_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_f_actual }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_f_actual_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_ch_actual }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_ch_actual_sector">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="{{ $item->pax_inf_actual }}" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="pax_inf_actual_sector_pax">
                            </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                            <td>
                                <input type="text" name="text"
                                    value="" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                            </td>
                        @endforeach
                        @endif

                    </tr>

                    <tr>
                        <td class="fs-8 text-dark">Total</td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_adults_actual']) ? $item['pax_adults_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_adults_actual']) ? $flight_details['flight']['pax_adults_actual'] : 0;
                        @endphp
                        <td>
                            <input type="text" name="text"
                                value="{{$total_value}}" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_m_actual']) ? $item['pax_m_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_m_actual']) ? $flight_details['flight']['pax_m_actual'] : 0;
                        @endphp
                            <input type="text" name="text"
                            value="{{$total_value}}" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_f_actual']) ? $item['pax_f_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_f_actual']) ? $flight_details['flight']['pax_f_actual'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_ch_actual']) ? $item['pax_ch_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_ch_actual']) ? $flight_details['flight']['pax_ch_actual'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value }}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                        @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['pax_inf_actual']) ? $flight_details['flight']['pax_inf_actual'] : 0;
                        @endphp
                            <input type="text" name="text" autocomplete="off"
                            value="{{ $total_value}}"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            @php
                                $total_value = 0;
                                    if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                            $total_value += is_numeric($item['pax_inf_actual']) ? $item['pax_inf_actual'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['pax_inf_actual']) ? $flight_details['flight']['pax_inf_actual'] : 0;
                            @endphp
                                <input type="text" name="text" autocomplete="off"
                                value=""
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                            </td>
                    </tr>

                </tbody>
            </table>
            <table class=" inline-table   mt-4" style="width: 18%">
                <thead>
                    <tr>
                        <th colspan="6" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Zone
                            Seating
                        </th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td></td>
                        <td>OA</td>
                        <td>OB</td>
                        <td>OC</td>
                        <td>OD</td>
                        <td>OE</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['zone_seating']['oa']}}" id="oa">
                                
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['zone_seating']['ob']}}" id="ob">
                                
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['zone_seating']['oc']}}" id="oc">
                                
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['zone_seating']['od']}}" id="od">
                                
                        </td>
                        <td>
                            
                            <input  type="text" name="text" autocomplete="off"
                                class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['zone_seating']['oe']}}" id="oe">
                                
                        </td>
                    </tr>

                   
                    <tr>
                        
                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                            <td class="fs-8 text-dark">{{$item->arrivalAirport->iata_code}}-{{$flight_details['departure_airport']['iata_code']}}</td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->oa }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="oa_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->ob }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="ob_sector"> 
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->oc }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="oc_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->od }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="od_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->oe }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="oe_sector">
                        </td>
                        @endforeach
                        @endif
                    </tr>



                    <tr>
                        <td class="fs-9 text-dark">Total</td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oa']) ? $item['oa'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oa']) ? $flight_details['flight']['zone_seating']['oa'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['ob']) ? $item['ob'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['ob']) ? $flight_details['flight']['zone_seating']['ob'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oc']) ? $item['oc'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oc']) ? $flight_details['flight']['zone_seating']['oc'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['od']) ? $item['od'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['od']) ? $flight_details['flight']['zone_seating']['od'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['oe']) ? $item['oe'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['zone_seating']['oe']) ? $flight_details['flight']['zone_seating']['oe'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                    </tr>
                </tbody>
            </table>
            <table class="inline-table mt-4 " style="width: 18.7%">
                <thead>
                    <tr>
                        <th colspan="6" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">
                            Catering</th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                    <tr class="fs-8 fw-normal text-center">
                        <td></td>
                        <td>F</td>
                        <td>C</td>
                        <td>W</td>
                        <td>Y</td>
                        <td>INF</td>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fs-9 text-dark text-nowrap">
                            {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['catering']['catering_f']}}" id="catering_f">
                               
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['catering']['catering_c']}}" id="catering_c">
                               
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['catering']['catering_w']}}" id="catering_w">
                               
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['catering']['catering_y']}}" id="catering_y">
                               
                        </td>
                        <td>
                            
                                <input  type="text" name="text" autocomplete="off"
                                    class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$flight_details['flight']['catering']['catering_inf']}}" id="catering_inf">
                               
                        </td>
                    </tr>
                     
                    <tr>
                        
                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach ($flight_details['flight']['sector_ldm'] as $item)
                            <td class="fs-8 text-dark">{{$item->arrivalAirport->iata_code}}-{{$flight_details['departure_airport']['iata_code']}}</td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->catering_f }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="catering_f_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->catering_c }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="catering_c_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->catering_w }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="catering_w_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->catering_y }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="catering_y_sector">
                        </td>
                        @endforeach
                        @endif

                        @if(!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-' )
                        @foreach($flight_details['flight']['sector_ldm'] as $item)
                        <td>
                            <input type="text" name="text"
                            value="{{ $item->catering_inf }}" autocomplete="off"
                            class="border border-dark border-opacity-50 input rounded mb-1 w-lg-30px fs-8" id="catering_inf_sector">
                        </td>
                        @endforeach
                        @endif
                    </tr>



                    <tr>
                        <td class="fs-9 text-dark">Total</td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['catering_f']) ? $item['catering_f'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['catering']['catering_f']) ? $flight_details['flight']['catering']['catering_f'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['catering_c']) ? $item['catering_c'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['catering']['catering_c']) ? $flight_details['flight']['catering']['catering_c'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['catering_w']) ? $item['catering_w'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['catering']['catering_w']) ? $flight_details['flight']['catering']['catering_w'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['catering_y']) ? $item['catering_y'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['catering']['catering_y']) ? $flight_details['flight']['catering']['catering_y'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                        <td>
                            @php
                            $total_value = 0;
                                if (!empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-') {
                                    foreach ($flight_details['flight']['sector_ldm'] as $item) {
                                        $total_value += is_numeric($item['catering_inf']) ? $item['catering_inf'] : 0;
                                    }
                                }
                                $total_value += is_numeric($flight_details['flight']['catering']['catering_inf']) ? $flight_details['flight']['catering']['catering_inf'] : 0;
                            @endphp
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8" value="{{$total_value}}">
                        </td>
                    </tr>
                    {{-- <tr>
                        <td class="fs-9 text-dark">Total</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-30px fs-8">
                        </td>
                    </tr> --}}
                </tbody>
            </table>
            <table class="mt-1 inline-table" style="width:64%;">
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
            <table class=" inline-table mt-1" style="width:17%;">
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
                                class="input rounded mb-1 fs-8 border border-dark fs-8 border-opacity-50" value="{{$flight_details['flight']['ckin_desk_used']}}">
                        </td>
                    </tr>
                    <tr>
                        <td class="fs-9 text-dark" colspan="3">CKIN Counter No.</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <input type="text" name="text" autocomplete="off"
                                class="input rounded mb-1 fs-8 border border-dark fs-8 border-opacity-50" value="{{$flight_details['flight']['ckin_desk_no']}}">
                        </td>
                    </tr>
                    <tr>
                        <td colspan="1 "class="fs-9 text-dark">SSR:</td>
                        <td colspan="2"> <select type="text" class="input rounded mb-1 fs-8 h-25px">
                            <option>{{$flight_details['flight']['ssr']['ssr_name']}}</option>  
                        </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="fs-9 text-dark" colspan="1">UMNR</td>
                        <td class="fs-9 text-dark" colspan="1">MAAS</td>
                        <td class="fs-9 text-dark" colspan="1">VIP</td>
                    </tr>
                    <tr>
                        <td colspan="1"> <select type="text"
                                class="input rounded mb-1 fs-8 h-25px">
                                <option>{{$flight_details['flight']['ssr']['umnr']}}</option>  
                            </select></td>
                        <td colspan="1"> <select type="text"
                                class="input rounded mb-1 fs-8 h-25px">
                                <option>{{$flight_details['flight']['ssr']['maas']}}</option>  
                            </select></td>
                        <td colspan="1"> <select type="text"
                                class="input rounded mb-1 fs-8 h-25px">
                                <option>{{$flight_details['flight']['ssr']['vip']}}</option>  
                            </select></td>
                    </tr>
                </tbody>
            </table>
            <table class=" inline-table mt-1" style="width:18%;">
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
                    if (  !empty($flight_details['flight']['sector_ldm']) && $flight_details['flight']['sector_ldm'] != '-' ) {
                        foreach ($flight_details['flight']['sector_ldm'] as $item) {
                            $total_value += is_numeric($item['pax_a_actual']) ? $item['pax_a_actual'] : 0;
                            $total_value += is_numeric($item['pax_c_actual']) ? $item['pax_c_actual'] : 0;
                            $total_value += is_numeric($item['pax_w_actual']) ? $item['pax_w_actual'] : 0;
                            $total_value += is_numeric($item['pax_y_actual']) ? $item['pax_y_actual'] : 0;
                        }
                    }
                    $total_value += is_numeric($flight_details['flight']['pax_a_actual']) ? $flight_details['flight']['pax_a_actual'] : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_c_actual']) ? $flight_details['flight']['pax_c_actual'] : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_w_actual']) ? $flight_details['flight']['pax_w_actual'] : 0;
                    $total_value += is_numeric($flight_details['flight']['pax_y_actual']) ? $flight_details['flight']['pax_y_actual'] : 0;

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
                        <td class=" pt-20 fs-1 fw-bolder text-danger">
                            
                            {{$total_value}}+ {{$total_value_inf}} INF </td>
                    </tr>
                </tbody>
            </table>
            <table class="ms-1 inline-table mt-4" style="width: 35%;">
                <thead>
                    <tr>
                        <th colspan="8" class="table-heading-conf border-bottom py-0 border-dark fw-semibold">

                            A/C & Fuel Data</th>
                    </tr>
                    <tr>
                        <th></th>
                    </tr>
                </thead>
                <tbody>


                    <tr>
                        <td class="fs-9 text-dark">CREW</td>
                        <td>
                            <input type="input" value="{{ $flight_details['flight']['crew'] }}" name="text"
                                autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="crew">
                        </td>
                        <td class="fs-9 text-dark">PANTRY</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->pantry ?? null }}" id="pantry">
                        </td>
                        <td class="fs-9 text-dark">DOW</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->dow ?? null }}" id="dow">
                        </td>
                        <td class="fs-9 text-dark">DOI</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->doi_trc ?? null }}" id="doi_trc">
                        </td>
                    </tr>

                    <tr>
                        <td class="fs-9 text-dark">MTOW</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->mtow ?? null }}" id="mtow">
                        </td>
                        <td class="fs-9 text-dark">RTOW</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->rtow ?? null }}" id="rtow">
                        </td>
                        <td class="fs-9 text-dark">BLOCK</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->block ?? null }}" id="block">
                        </td>
                        <td class="fs-9 text-dark">E.E.T.</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->eet ?? null }}" id="eet">
                        </td>
                
                    <tr>
                        <td class="fs-9 text-dark">TRIP</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->trip ?? null }}" id="trip">
                        </td>
                        <td class="fs-9 text-dark">TOF FUEL</td>
                        <td>
                            <input type="text" name="text" autocomplete="off"
                                class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" value="{{$trc->tof_fuel ?? null }}" id="tof_fuel">
                        </td>

                    </tr>
                </tbody>
            </table>
            <div class="table-responsive payloadTableMain">
                <table class=" inline-table mt-1 ms-1" style="width:64%;">
                    <tr>
                        <th></th>
                    </tr>
                    <thead>
                        <tr>
                            <th colspan="1" class="table-heading-conf border-bottom py-0 border-dark fw-semibold ps-1">Payload</th>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">CARGO</td>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">BAG</td>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">MAIL</td>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">EIC</td>
                            <th colspan="2" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">TRANSIT</td>
                            <th colspan="1" class="text-center border-bottom border-dark fs-8 py-0 fw-semibold">TOTAL</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="fw-normal">
                            <td></td>
                            <td class="text-center fs-8 border-0">PCS</td>
                            <td class="text-center fs-8 border-0">WT</td>
                            <td class="text-center fs-8 border-0">PCS</td>
                            <td class="text-center fs-8 border-0">WT</td>
                            <td class="text-center fs-8 border-0">PCS</td>
                            <td class="text-center fs-8 border-0">WT</td>
                            <td class="text-center fs-8 border-0">PCS</td>
                            <td class="text-center fs-8 border-0">WT</td>
                            <td class="text-center fs-8 border-0">PCS</td>
                            <td class="text-center fs-8 border-0">WT</td>
                            <td class="text-center fs-8 border-0"></td>
                        </tr>
                    <tbody>
                        <tr>
                            <td class="fs-9 text-dark text-nowrap border-">
                                {{ $flight_details['departure_airport']['iata_code'] }}-{{ $flight_details['arrival_airport']['iata_code'] }}
                            </td>

                            <td class="ps-1">
                                
                                    <input type="text" name="text" 
                                        value="{{ $flight_details['flight']['cargo_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="cargo_pcs">
                                    
                            </td>
                            <td class="ps-1">
                                
                                    <input type="text" name="text" 
                                        value="{{ $flight_details['flight']['cargo'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="cargo">
                                    
                            </td>
                            <td class="ps-3">
                                
                                    <input type="text" name="text" 
                                        value="{{ $flight_details['flight']['baggage_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="baggage_pcs">
                                    
                            </td>
                            <td class="ps-1">
                                
                                    <input type="text" name="text" 
                                        value="{{ $flight_details['flight']['baggage'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="baggage">
                                    
                            </td>
                            <td class="ps-3">
                                
                                    <input type="text" name="text" 
                                        value="{{ $flight_details['flight']['mail_pcs'] }}" autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="mail_pcs">
                                    
                            </td>
                            <td class="ps-1">
                                
                                    <input type="text" name="text"  autocomplete="off"
                                    value="{{ $flight_details['flight']['mail'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="mail">
                                                 
                            <td class="ps-3">
                                
                                    <input type="text" name="text"  autocomplete="off"
                                    value="{{ $flight_details['flight']['eic_pcs'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="eic_pcs">
                
                             
                            <td class="ps-1">
                                
                                    <input type="text" name="text"  autocomplete="off"
                                    value="{{ $flight_details['flight']['eic'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="eic">
                                                
                            <td class="ps-3">
                                
                                    <input type="text" name="text"  autocomplete="off"
                                    value="{{ $flight_details['flight']['transit_pcs'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="transit_pcs">
                
                            
                            <td class="ps-1">
                                
                                    <input type="text" name="text"  autocomplete="off"
                                    value="{{ $flight_details['flight']['transit'] }}"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="transit">
                                                
                            <td class="ps-3">
                                <input type="text" name="text" autocomplete="off" value="{{$flight_details['flight']['cmp_total_wt'] }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8">
                            </td>
                        </tr>
                        <tr class="fs-9 text-dark text-nowrap ">
                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="fs-8 text-dark">
                                        {{ $item->arrivalAirport->iata_code }}-{{ $flight_details['departure_airport']['iata_code'] }}
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->cargo_pcs }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="cargo_pcs_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->cargo }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="cargo_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->baggage_pcs }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="baggage_pcs_sector">
                                    </td>
                                @endforeach
                            @endif


                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->baggage }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="baggage_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->mail_pcs }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="mail_pcs_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->mail }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="mail_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->eic_pcs }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="eic_pcs_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->eic }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="eic_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->transit_pcs }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="transit_pcs_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                                @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                    <td class="">
                                        <input type="text" name="text" value="{{ $item->transit }}"
                                            autocomplete="off"
                                            class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8" id="transit_sector">
                                    </td>
                                @endforeach
                            @endif

                            @if (!empty($flight_details['flight']['sector_ldm']) || $flight_details['flight']['sector_ldm'] == '-')
                            @foreach ($flight_details['flight']['sector_ldm'] as $item)
                                <td class="">
                                    <input type="text" name="text" value="{{ $item->total_dead_weight }}"
                                        autocomplete="off"
                                        class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8">
                                </td>
                            @endforeach
                        @endif
                        </tr>
                        <tr>
                            <td class="fs-9 text-dark">Total</td>


                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
                                    value="{{ $total_value }}">
                            </td>

                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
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
                                            $total_value += is_numeric($item['baggage_pcs']) ? $item['baggage_pcs'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['baggage_pcs'])
                                        ? $flight_details['flight']['baggage_pcs']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
                                    value="{{ $total_value }}">
                            </td>

                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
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
                                            $total_value += is_numeric($item['mail_pcs']) ? $item['mail_pcs'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['mail_pcs'])
                                        ? $flight_details['flight']['mail_pcs']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
                                    value="{{ $total_value }}">
                            </td>

                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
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
                                            $total_value += is_numeric($item['eic']) ? $item['eic'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['eic'])
                                        ? $flight_details['flight']['eic']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
                                    value="{{ $total_value }}">
                            </td>

                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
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
                                            $total_value += is_numeric($item['transit']) ? $item['transit'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['transit'])
                                        ? $flight_details['flight']['transit']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
                                    value="{{ $total_value }}">
                            </td>


                            <td class="ps-1">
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
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8"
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
                                            $total_value += is_numeric($item['total_dead_weight']) ? $item['total_dead_weight'] : 0;
                                        }
                                    }
                                    $total_value += is_numeric($flight_details['flight']['cmp_total_wt'])
                                        ? $flight_details['flight']['cmp_total_wt']
                                        : 0;
                                @endphp
                                <input type="text" name="text" autocomplete="off"  value="{{ $total_value }}"
                                    class="border border-dark fs-8 border-opacity-50 input rounded mb-1 w-lg-55px fs-8">
                            </td>

                        </tr>
                    </tbody>
                </table>
            </div>


            <div class="row pt-5">
                <div class="col-sm-5">
                    <label class="ps-2 w-100px fw-semibold table-heading-conf mb-1">Notes - 1</label>
                    <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                        value="">
                </div>
                <div class="col-sm-5 pe-1 ps-0">
                    <label class="ps-2 w-100px fw-semibold table-heading-conf mb-1">Notes - 2</label>
                    <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                        value="">
                </div>
                <div class="col col-lg-2 col-sm-6 mt-1 pt-1 d-flex justify-content-end align-items-end"><button
                        class="submitButton-green submitButton me-2 w-125px">Save
                        Changes</button>
                    <button class="submitButton-yellow submitButton w-90px mx-0 mt-5 float-end" >Reset</button>
                </div>
            </div>
            <div class="row w-100 m-0 pt-0" id="cancel_flight_div">
                <div class="col-sm-5 ps-0">
                    <label class="ps-2 w-175px fw-semibold table-heading-conf mb-1">Reason For Cancellation</label>
                    <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                        value="" placeholder="Reason for Cancellation">
                </div>
                <div class="col  pe-1 ps-0">
                    <label class="ps-2 w-175px fw-semibold table-heading-conf mb-1">Cancellation Received at</label>
                    <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                        value="">
                </div>
                <div class="col d-flex justify-content-end align-items-end ">
                    <div class="d-flex">
                        <input type="checkbox" name="sod_completed" id="sod_completed" value="1">
                        <h6 class="pb-1 w-175px fw-semibold table-heading-conf ms-2 mt-3">SOD Completed</h6>
                    </div>
                </div>
                <div class=" col d-flex justify-content-end align-items-end">
                    <button class="submitButton-red w-150px mb-0 submitButton float-end">Cancel
                        Flight</button>
                </div>
            </div>
            <div class="row w-100 m-0 pt-2">
                <div class="col-sm-10 px-0">
                    <label class="ps-2 w-175px  fw-semibold table-heading-conf mb-1">Reason For Removal</label>
                    <input type="text" class="input rounded h-30px border border-dark fs-8 border-opacity-50"
                        value="" placeholder="Reason for Removal" required>
                </div>
                <div class="col d-flex justify-content-end align-items-end">
                    <button class="w-150px mb-0 submitButton-yellow submitButton">Remove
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
                                                <button class="button ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <button class="button ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <button class="button ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <button class="button ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <button class="button ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                                <span
                                                    class="label label-warning-slaStaff default-label-staff">SLA</span>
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
                                                <span
                                                    class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off"
                                                    class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                                            <a
                                                class="pt-1 greenBtn h-25px w-60px rounded-end fs-8 px-5 getTimeButton">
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
                        <input type="checkbox" name="sod_completed" id="sod_completed" value="1">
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
    </div>

{{-- </form> --}}


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script>
    $(document).ready(function() {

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

        function getCurrentUTCTime() {
            const now = new Date();
            const hours = now.getUTCHours();
            const minutes = now.getUTCMinutes();
            const formattedHours = hours.toString().padStart(2, '0');
            const formattedMinutes = minutes.toString().padStart(2, '0');
            return formattedHours+":"+formattedMinutes;
        }


        $('.getTimeButton').click(function() {
            const utcTime = getCurrentUTCTime();
            // let parentDiv = $(this).parent();
            // parentDiv.find('.utcTimeInput').val(utcTime);
        });

        
        $('.removeButton_create').click(function() {
            var rowCount = $('#delayRows .row').length;
            if (rowCount > 1) {
                $('#delayRows .row:last').remove();
            }
        });

        // $('#reset').click(function() {

        // });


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

        $('#add_aircraft_type').on('click', function() {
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
                    console.log(data.message);
                    toastr.success("Success", data.message, MESSAGE_SUCCESS);
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add aircraft reg";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        });

        $('#add_flight_no').on('click', function() {
            var flight_info = $('#flight_info').val();
            var from = $('#from').val();
            var to = $('#to').val();
            $.ajax({
                url: "{{ route('add_flight_no') }}",
                method: 'POST',
                data: {
                    flight_info: flight_info,
                    from: from,
                    to: to
                },
                success: function(data) {
                    console.log(data.message);
                    toastr.success("Success", data.message, MESSAGE_SUCCESS);
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                        .responseJSON.message : "Failed to add Flight No ";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });
        });

        function updateValues() {
            @foreach ($flight_delays as $item)
                var delay_code = $('#delay_code_{{$item->id}}').val();
                var delay_date = $('#delay_date_{{$item->id}}').val();
                $.ajax({
                    url: "{{ route('update_flight') }}",
                    type: 'POST',
                    data: { delay_id: {{$item->id}}, delay_date: delay_date },
                    success: function(response) {
                        console.log(response);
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
            delayData_create.push({ delay_code: delayCode, delay_time: delayTime });
            });
            
            

            var delayData = [];
            $('#delayRowsContainer  .row').each(function() {
                var delayCode = $(this).find('.delay-code-1').val();
                var delayTime = $(this).find('.delay-time-1').val();
                delayData.push({ delay_code: delayCode, delay_time: delayTime });
            });
            // console.log("create is ",delayData_create);

            console.log("update is ",delayData);

            updateValues();

            var formData = {};
            var inputIds = ['flight_id', 'call_sign', 'aircraft_type_id', 'aircraft_regn_id', 'gate', 'pos', 'abn', 'std', 'sta', 'etd', 'ptd',
             'ctot','atd', 'etot', 'pta', 'eta', 'tobt', 'tdn', 'eibt', 'ata', 'tsat', 'aircraft_config_a', 'aircraft_config_c', 'aircraft_config_w', 
             'aircraft_config_y', 'cfg_capacity_a', 'cfg_capacity_c', 'cfg_capacity_w', 'cfg_capacity_y', 'aircraft_id', 'pax_a_booked', 'pax_c_booked', 
             'pax_w_booked', 'pax_y_booked', 'pax_inf_booked', 'pax_a_booked_sector', 'pax_c_booked_sector', 'pax_w_booked_sector', 'pax_y_booked_sector',
              'pax_inf_booked_sector', 'pax_a_actual', 'pax_c_actual', 'pax_w_actual', 'pax_y_actual', 'pax_inf_actual', 'pax_a_actual_sector', 'pax_c_actual_sector', 
              'pax_w_actual_sector', 'pax_y_actual_sector', 'pax_inf_actual_sector','pax_adults_actual','pax_m_actual','pax_f_actual','pax_ch_actual','pax_inf_actual_pax',
              'pax_adults_actual_sector','pax_m_actual_sector','pax_f_actual_sector','pax_ch_actual_sector','pax_inf_actual_sector_pax',
              'oa','ob','oc','od','oe','oa_sector','ob_sector','oc_sector','od_sector','oe_sector',
              'catering_f','catering_c','catering_w','catering_y','catering_inf',
              'catering_f_sector','catering_c_sector','catering_w_sector','catering_y_sector','catering_inf_sector',
              'tof_fuel','trip','eet','block','rtow','mtow','doi_trc','dow','pantry','crew',
              'baggage','baggage_pcs','cargo','cargo_pcs','mail','mail_pcs', 'eic_pcs','transit_pcs','transit','eic',
              'baggage_sector','baggage_pcs_sector','cargo_sector','cargo_pcs_sector','mail_sector','mail_pcs_sector', 'eic_pcs_sector','transit_pcs_sector','transit_sector','eic_sector',
              'flight_datetime'
            ];

            inputIds.forEach(function(id) {
                formData[id] = $('#' + id).val();
            });

                formData.delay_data = delayData;
                formData.delay_data_create = delayData_create;

            $.ajax({
                url: "{{ route('update_flight') }}",
                method: 'POST',
                data: formData,
                success: function(data) {
                    console.log(data);
                    toastr.success("Success", data.message, MESSAGE_SUCCESS);
                },
                error: function(xhr, status, error) {
                    var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : "Failed to add Flight No ";
                    toastr.error("Error", errorMessage, MESSAGE_ERROR);
                }
            });

        });

    })
</script>
