@push('styles')
    <style>
        .user-label.aircraft_type {
            z-index: 9999;
        }

        .editBtn-sla {
            background-color: rgb(240, 160, 11);
            color: white;
            border: none;
            padding: 5.5px 13px !important;
        }

        #ms-list-3 button {
            height: 23.5px !important;
        }

        .select2-results__option {
            font-size: 12px
        }

        .ms-options-wrap {
            display: flex;
            justify-content: center
        }

        #tabreports .select2-container--bootstrap5 .select2-selection__clear {
            right: 1rem !important;
        }

        .w-130px {
            width: 130px;
        }

        .child-row {
            padding-left: 20px;
        }

        tr:has(td .child-row) {
            background-color: #ffffff !important;
            border: 0px solid #ddd !important;
            color: green !important;
            font-style: italic
        }

        tr:has(td .parent-row) {
            background-color: #fdff91 !important;
            border: 0px solid #ddd !important;
        }
    </style>
@endpush

@if ($mode === 'edit')
    <div class="row justify-content-between">
        <div class="add-button px-1 col-11 ms-2 col-lg-3 text-md-start">
                @can('Airline Detail SLA Create')
                <button class="rounded border-0 py-2 px-5 px-lg-4 text-nowrap fw-medium mt-md-1 mt-2"
                    id="addServicesToAirport">
                    <span class="rounded-2 me-1 text-white py-1 px-2 greenBtn">+</span>
                    Add SLA to Airport
                </button>
                @endcan
            </div>
        {{-- @can('SLA Settings Create')
            <div class="col-2">
                <div class="d-flex justify-content-end">
                    <a href="{{ url('/sla_setting') }}"
                        class="submitButton submitButton-info float-end w-100px pt-3 ps-3 me-1">
                        SLA Settings
                    </a>
                </div>
            </div>
        @endcan --}}
    </div>
@endif

<ul class="nav nav-tabs nav-line-tabs ps-5" id='airport-filter' role="tablist" style="border-bottom: none;">
    <div class="d-flex w-50">
        @php
            $uniqueAirports = collect($slaData ?? [])->unique('airport_id');

            $defaultAirportId = $uniqueAirports->count() ? $uniqueAirports->first()->airport_id : null;
        @endphp

        @foreach ($uniqueAirports as $sla)
            <span role="presentation" class="mr-3 nav-item-inner">
                <a role="tab" aria-selected="{{ $sla->airport_id == $defaultAirportId ? 'true' : 'false' }}"
                    href="javascript:void(0)"
                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2 text-dark border-0 position-relative text-center filter-anchor airport-tab ms-2 {{ $sla->airport_id == $defaultAirportId ? 'active' : '' }}"
                    data-airport-id="{{ $sla->airport_id }}" data-airline-id="{{ $airlineId }}">
                    {{ $sla->airport_iata_code }}
                    <span class="underline"></span>
                </a>
            </span>
        @endforeach

    </div>

</ul>
<div class="table-responsive">
    <table class="table  mt-4 align-middle " id="kt_table_handling_airline_sla">
        <thead class="text-center h-20px">
            <tr class="align-middle">
                <th class="align-middle text-center px-5" rowspan="2">No.</th>
                <th class="px-5" rowspan="2">Service</th>
                <th class="px-5" nowrap="nowrap" rowspan="2">Configuration Type</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Include All Stations</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="5">Turnaround
                    Services
                </th>
                <th nowrap="nowrap" colspan="5" class="text-center">
                    Arrival Services
                </th>
                <th nowrap="nowrap" colspan="5" class="text-center">
                    Departure Services
                </th>
                <th nowrap="nowrap" colspan="2" class="px-5 text-center">
                    Effective Time
                </th>
                <th nowrap="nowrap" class="px-5 text-center" rowspan="2">Actions</th>
            </tr>
            <tr>
                <th nowrap="nowrap" class="px-5">Staff Req
                </th>
                <th nowrap="nowrap" class="px-5">Staff Min
                </th>
                <th nowrap="nowrap" class="px-6">Start Time
                </th>
                <th nowrap="nowrap" class="pe-5 ps-3 w-125px">Release Time</th>
                <th nowrap="nowrap" class="px-6">Duration
                </th>
                <th nowrap="nowrap" class="px-5">Staff Req
                </th>
                <th nowrap="nowrap" class="px-5">Staff Min
                </th>
                <th nowrap="nowrap" class="px-6">Start Time
                </th>
                <th nowrap="nowrap" class="pe-5 ps-3">Release Time</th>
                <th nowrap="nowrap" class="px-6">Duration
                </th>
                <th nowrap="nowrap" class="px-5">Staff Req
                </th>
                <th nowrap="nowrap" class="px-5">Staff Min
                </th>
                <th nowrap="nowrap" class="px-6">Start Time
                </th>
                <th nowrap="nowrap" class="pe-5 ps-3">Release Time</th>
                <th nowrap="nowrap" class="px-6">Duration
                </th>
                <th nowrap="nowrap" class="px-5">
                    From
                </th>
                <th nowrap="nowrap" class="px-5">To
                </th>
            </tr>
        </thead>
    </table>
</div>

<div class="modal fade" id="addServicesToAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <input type="hidden" name="airline_id" value="{{ $airline->id }}">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Services To All Airports
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="addServicesToAirportForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex">
                            <div class="w-175px">
                                Airport
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-25px" id="airportIds" name="airportIds"
                                    data-close-on-select="false" data-placeholder="Select Airport"
                                    data-allow-clear="true" multiple="multiple">
                                    <option value="select-all">Select All</option>
                                    @foreach ($mapping_airline_airports as $mapping)
                                        <option value="{{ $mapping->airport->id }}" data-icao="{{ $mapping->airport->icao_code }}"
                                                data-iata="{{ $mapping->airport->iata_code }}" {{ count($mapping_airline_airports) === 1 ? 'selected' : '' }}>
                                            {{ $mapping->airport->icao_code }} | {{ $mapping->airport->iata_code }}
                                        </option>
                                    @endforeach


{{--                                    @foreach ($airport1 as $codes)--}}
{{--                                        <option value="{{ $codes->id }}" data-icao="{{ $codes->icao_code }}"--}}
{{--                                            data-iata="{{ $codes->iata_code }}"  {{ count($airport1) === 1 ? 'selected' : '' }}>--}}
{{--                                            {{ $codes->icao_code }} | {{ $codes->iata_code }}--}}
{{--                                        </option>--}}
{{--                                    @endforeach--}}
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <div class="w-175px">
                                Service
                            </div>
                            <div class="input-group">
                                <select name="service_id" id="service_id" class="input rounded  w-100"
                                    data-close-on-select="false" data-placeholder="Select Service"
                                    data-allow-clear="true" multiple="multiple">
                                    <option value="select-all">Select All</option>
{{--                                    @foreach ($services as $service)--}}
{{--                                        <option value="{{ $service->id }}" data-abbr="{{ $service->abbr }}"--}}
{{--                                            {{ in_array($service->id, $save_service ?? []) ? 'selected' : '' }}>--}}
{{--                                            {{ $service->abbr }}</option>--}}
{{--                                    @endforeach--}}
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-7">
                            <div class="w-175px">
                                Effective Date
                            </div>
                            <div class="input-group">
                                <input type="text" name="effective_from" autocomplete="off"
                                    class="input rounded datepicker">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-7">
                            <div class="w-175px">
                                Discontinue Date
                            </div>
                            <div class="input-group">
                                <input type="text" name="effective_to" autocomplete="off"
                                    class="input rounded datepicker">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-4">
                    <button id="addServicesBtn" type="button"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade " id="editservicesSla" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Edit SLA -<span class="service_name"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <!-- start -->
                <div id="serviceContent" class="">
                    <form id="editsla">
                        @csrf
                        <div class="row mt-4 align-items-center">
                            <div class="col-2 no-left-padding ">
                                <div class="input-group">
                                    <input class="input rounded" type="hidden" name="id" id="serviceId"
                                        autocomplete="off" value="" required="">
                                    <input type="text" autocomplete="off" name="abbr" id="abbr"
                                        class="input rounded" value="" required="">
                                    <label class="user-label h-1px">Abbrivation*</label>
                                </div>
                            </div>
                            <div class="col-4 no-left-padding ">
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="name" name="name"
                                        class="input rounded" value="" required="">
                                    <label class="user-label h-1px">Name*</label>
                                </div>
                            </div>
                            <div class="col ">
                                <div class="d-flex align-items-center">
                                    <label class="text-danger ps-2">Include all Station</label>
                                    <div class="form-check form-check-inline h-20px ps-1 mx-1 mt-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                            name="include_all_stations" id="include_all_stations" value="1">
                                        <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                            for="include_all_stations">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ps-1 mt-1 me-0">

                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                            name="include_all_stations" id="include_all_stations" value="0">
                                        <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                            for="include_all_stations">No</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 d-flex justify-content-end pe-1">
                                <button
                                    class="submitButton me-0 h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1"
                                    type="button" id="btnservice_airport">Save Changes<i
                                        class="fa-save fa-solid"></i></button>
                            </div>
                        </div>
                        <div class="row border-bottom border-dark mt-3">

                        </div>

                        {{-- Arrival Service Content --}}
                        <div class="row arrivalServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding ">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Arrival Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="arrival_service" id="arrival_service_yes" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="arrival_service_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                                name="arrival_service" id="arrival_service_no" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="arrival_service_no">No</label>
                                        </div>
                                    </div>
                                    @can('SLA Settings Create')
                                        <div class="col d-flex justify-content-end">
                                            <button class="submitButton submitButton-info serviceSetting arrival"
                                                type="button">Setting
                                            </button>
                                        </div>
                                    @endcan

                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="arr_staff_req" autocomplete="off"
                                                class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input type="number" id="arr_report_time" name="arr_report_time"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>

                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="arr_report_type"
                                                    id="arr_report_time_check_b" value="Before Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="arr_report_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="arr_report_type"
                                                    id="arr_report_time_check_a" value="After Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="arr_report_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="arr_staff_min" autocomplete="off"
                                                class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Minimum</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input type="number" id="arr_release_time" name="arr_release_time"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="arr_release_type"
                                                    id="arr_release_time_check_b" value="Before Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="arr_release_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="arr_release_type"
                                                    id="arr_release_time_check_a" value="After Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="arr_release_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="arivalAddBtn" type="button"
                                                class="button  px-2  border-0 bg-transparent" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button type="button" id="arivalMinusBtn"
                                                class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Child Row --}}
                                <div id="arrivalChildContainer"></div>
                                {{-- Child Data --}}
                            </div>
                        </div>

                        {{-- Departure Service Content --}}
                        <div class="row departureServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Departure Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="departure_service" id="departure_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="departure_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                                name="departure_service" id="departure_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="departure_service_n">No</label>
                                        </div>
                                    </div>
                                    @can('SLA Settings Create')
                                        <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-info serviceSetting departure"
                                            type="button">Setting
                                        </button>
                                    </div>
                                    @endcan

                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_req" autocomplete="off"
                                                class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input name="dep_report_time" id="dep_report_time" type="text"
                                                name="text" autocomplete="off"
                                                class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="dep_report_type"
                                                    id="dep_report_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                    for="dep_report_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="dep_report_type"
                                                    id="dep_report_time_check_a" value="After Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                    for="dep_report_time_check_a">After Departure</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_min" autocomplete="off"
                                                class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Minimum</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input name="dep_release_time" type="text" name="text"
                                                id="dep_release_time" autocomplete="off"
                                                class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="dep_release_type"
                                                    id="dep_release_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                    for="dep_release_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="dep_release_type"
                                                    id="dep_release_time_check_a" value="After Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="dep_release_time_check_a">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="depAddBtn" type="button"
                                                class="button  px-2  border-0 bg-transparent" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button id="depMinusBtn" type="button"
                                                class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Child  Data --}}
                                <div id="depChildContainer"></div>

                            </div>
                        </div>

                        {{-- Turnaround Service Content --}}
                        <div class="row turnaroundServiceContent border border-dark rounded mt-3 mb-2 p-1">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Turnaround Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="turnaround_service" id="turnaround_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="turnaround_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="turnaround_service" id="turnaround_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent bg-transparent"
                                                for="turnaround_service_n">No</label>
                                        </div>
                                    </div>
                                    @can('SLA Settings Create')
                                        <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-info serviceSetting  turnaround"
                                            type="button">Setting
                                        </button>
                                    </div>
                                    @endcan

                                </div>
                                <!-- Turnaround Services Details -->
                                <div class="row">
                                    <div class="col-5 no-left-padding">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_req" autocomplete="off"
                                                class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input type="number" min="0" name="turn_report_time"
                                                id="turn_report_time" autocomplete="off"
                                                class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="turn_report_type"
                                                    id="turn_report_time_check_b" value="Before Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="turn_report_time_check_b">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="turn_report_type"
                                                    id="turn_report_time_check_a" value="After Arrival">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="turn_report_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                        <br>
                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_min" id="turn_staff_min"
                                                autocomplete="off" class="input rounded w-225px" value="">
                                            <label class="user-label h-1px">Staff Minimum</label>
                                        </div>
                                        <br>

                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input type="number" min="0" name="turn_release_time"
                                                id="turn_release_time" autocomplete="off"
                                                class="rounded-start rounded-0 h-25px w-lg-65px">
                                            <a
                                                class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 d-flex align-items-center">
                                            <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                    type="radio" name="turn_release_type"
                                                    id="turn_release_time_check_b" value="Before Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                    for="turn_release_time_check_b">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                    type="radio" name="turn_release_type"
                                                    id="turn_release_time_check_a" value="After Departure">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                    for="turn_release_time_check_a">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1 pe-5">
                                        <div class=" px-0 d-flex justify-content-end">
                                            <button id="turnAddBtn" type="button"
                                                class="button  px-2  border-0 bg-transparent" aria-expanded="false">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button id="turnMinusBtn" type="button"
                                                class="button border-0 bg-transparent px-0 ">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Child Data --}}
                                <div id="turnChildContainer"></div>

                            </div>

                        </div>

                        <div class="row border border-dark rounded mt-3 mb-2 p-3">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <label class="serviceHeading">Effective Time</label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5 no-left-padding">
                                    <div class="input-group">
                                        <input type="text" name="text" id="effective_from" autocomplete="off"
                                            class="input rounded datepicker" value="">
                                        <label class="user-label h-1px"></label>
                                    </div>
                                    <br>
                                </div>
                                <div class="col-5 no-left-padding">
                                    <div class="">
                                        <input type="text" name="text" id="effective_to" autocomplete="off"
                                            class="input rounded datepicker" value="">
                                        <label class="user-label h-1px"></label>
                                    </div>

                                    <br>
                                </div>
                            </div>
                        </div>

                        <!-- end -->
                    </form>
                </div>
            </div>
            <div class="modal-footer pt-0">
                <button
                    class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1"
                    type="button" id="btnservice_airport">Save Changes<i class="fa-save fa-solid"></i></button>

            </div>
        </div>
    </div>
</div>

{{--{{dd($aircraft_types)}}--}}

<div class="modal fade" id="serviceSettingModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="serviceSettingForm">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        SLA Setting - <span id="serviceSettingTitle"></span>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-toggle="modal" data-bs-target="#editservicesSla">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2 ps-10">
                    @csrf
                    <input type="hidden" name="airline_sla_service_id" id="airline_sla_service_id">

                    <input type="hidden" id="current_service_type" name="current_service_type" value="">
                    <input type="hidden" id="update_service" name="update_service" value="">

                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                    id="ac_type" value="A/C Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100" for="ac_type">A/C
                                    Type</label>
                            </div>
                        </div>
                    </div>

                    {{-- Aircraft Type --}}
                    <div class="row ps-5 mb-2" data-air-parent-id="parent-0">

                        <input type="hidden" name="parent_id[]" value="parent-0">



                        <div class="col-lg-2 mt-3">
{{--                            <div class="input-group">--}}
{{--                                <select name="aircraft_type_id[0][]" multiple id="aircraft_type_id"--}}
{{--                                    class="select2 input rounded aircraft_type_id">--}}
{{--                                    <option value="select-all">Select All</option>--}}
{{--                                    @if (isset($aircraft_types) && count($aircraft_types) > 0)--}}
{{--                                        @foreach ($aircraft_types as $aircraft_type)--}}
{{--                                            <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}--}}
{{--                                            </option>--}}
{{--                                        @endforeach--}}
{{--                                    @endif--}}
{{--                                </select>--}}
{{--                                <label class="user-label aircraft_type">A/C Type</label>--}}
{{--                            </div>--}}
                            <div class="input-group">
                                <select name="aircraft_type_id[0][]" multiple id="aircraft_type_id"
                                        class="input rounded aircraft_type_data select2-aircraft">
                                    <option value="select-all">Select All</option>
                                    @if (isset($aircraft_types) && count($aircraft_types) > 0)
                                        @foreach ($aircraft_types as $aircraft_type)
                                            <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                <label class="user-label aircraft_type">A/C Type</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="aircraft_staff_req[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="aircraft_staff_minimum[]"
                                    autocomplete="off" class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="aircraft_report_time[]"
                                    id="aircraft_report_time" autocomplete="off"
                                    class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center aircraft-report-container text-nowrap arrival-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio"
                                        type="radio" name="aircraft_arr_report_type[]" id="aircraft_report_type_a"
                                        value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_report_type_a">Before Arrival</label>
                                </div>
                                <div
                                    class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 aircraft_report_type_radio">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="aircraft_arr_report_type[]" id="aircraft_report_type_b"
                                        value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_report_type_b">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center aircraft-report-container text-nowrap departure-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio"
                                        type="radio" name="aircraft_dep_report_type[]" id="aircraft_report_type"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="aircraft_report_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-1 aircraft_report_type_radio"
                                        type="radio" name="aircraft_dep_report_type[]" id="aircraft_report_type"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="aircraft_report_type">After Departure</label>
                                </div>
                            </div>


                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center aircraft-report-container text-nowrap turnaround-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio"
                                        type="radio" name="aircraft_turn_report_type[]" id="aircraft_report_type"
                                        value="Before Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="aircraft_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-1 aircraft_report_type_radio"
                                        type="radio" name="aircraft_turn_report_type[]" id="aircraft_report_type"
                                        value="After Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="aircraft_report_type">After Arrival</label>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="aircraft_release_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center aircraft-release-container text-nowrap arrival-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio"
                                        type="radio" name="aircraft_arr_release_type[]"
                                        id="aircraft_release_type_a" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_release_type_a">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0  aircraft_release_type_radio"
                                        type="radio" name="aircraft_arr_release_type[]"
                                        id="aircraft_release_type_b" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_release_type_b">After Arrival</label>
                                </div>
                            </div>
                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 align-items-center aircraft-release-container text-nowrap departure-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio"
                                        type="radio" name="aircraft_dep_release_type[]"
                                        id="aircraft_release_type_a" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_release_type_a">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0  aircraft_release_type_radio"
                                        type="radio" name="aircraft_dep_release_type[]"
                                        id="aircraft_release_type_b" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_release_type_b">After Departure</label>
                                </div>
                            </div>
                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 align-items-center aircraft-release-container text-nowrap turnaround-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio"
                                        type="radio" name="aircraft_turn_release_type[]"
                                        id="aircraft_release_type_a" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_release_type_a">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0  aircraft_release_type_radio"
                                        type="radio" name="aircraft_turn_release_type[]"
                                        id="aircraft_release_type_b" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_release_type_b">After Departure</label>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button type="button"
                                    class="button  px-2  border-0 bg-transparent addMoreAircraftTypeBtn"
                                    fdprocessedid="n74smr">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button"
                                    class="button border-0 bg-transparent px-0 removeAircraftTypeBtn"
                                    fdprocessedid="dkuuqn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                                <button class="submitButton my-0 text-nowrap addMoreAircrafChildBtn"
                                    aria-expanded="false" type="button">Config
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- Child Data --}}
                    {{--                    <div id="aircraftOwnChildContainerData"></div> --}}

                    <div class="aircraftChildContainer emptydata" id="aircraftsubChild"
                        data-air-parent-id="parent-0">
                    </div>

                    {{-- End Child Data --}}

                    {{-- Child Row --}}
                    <div id="aircraftChildContainer"></div>
                    {{-- Child Data --}}

                    {{-- Body Type --}}
                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                    id="body_type" value="Body Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100" for="body_type">Body
                                    Type</label>
                            </div>
                        </div>
                    </div>

                    {{-- Wide Body --}}
                    <div class="row ps-5">
                        <div class="col-lg-2 mt-3">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                    id="wide_body" value="Wide Body">
                                <span class="fs-7 ms-2 bg-transparent text-dark" for="wide_body">Wide Body</span>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="wb_staff_require" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="wb_staff_minimum" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="wb_report_time" id="wb_report_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_arr_report_type" id="wb_arr_report_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wb_arr_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_arr_report_type" id="wb_arr_report_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wb_arr_report_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_dep_report_type" id="wb_dep_report_type" value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="wb_dep_report_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="wb_dep_report_type" id="wb_dep_report_type_a" value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="wb_dep_report_type_a">After Departure</label>
                                </div>
                            </div>

                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_turn_report_type" id="wb_turn_report_type" value="Before Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="wb_turn_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="wb_turn_report_type" id="wb_turn_report_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="wb_turn_report_type_a">After Arrival</label>
                                </div>
                            </div>
                        </div>


                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="wd_release_time" id="wd_release_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_arr_release_type" id="wb_arr_release_type"
                                        value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wb_arr_release_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_arr_release_type" id="wb_arr_release_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wb_arr_release_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_dep_release_type" id="wb_dep_release_time"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="wb_dep_release_time">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="wb_dep_release_type" id="wb_dep_release_time_a"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="wb_dep_release_time_a">After Departure</label>
                                </div>
                            </div>
                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="wb_turn_release_type" id="wb_turn_release_time"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="wb_turn_release_time">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="wb_turn_release_type" id="wb_turn_release_time_a"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="wb_turn_release_time_a">After Departure</label>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button class="submitButton my-0 text-nowrap w-60px addMoreWideBodyBtn"
                                    aria-expanded="false" type="button">Config
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="wideBodyChildContainer"></div>

                    {{-- End Wide Body --}}



                    {{-- Narrow Body --}}
                    <div class="row mt-3 ps-5">
                        <div class="col-lg-2 col-sm-6 mt-3">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                    id="narrow_body" value="Narrow Body">
                                <span class="fs-7 ms-2 bg-transparent text-dark" for="narrow_body">Narrow
                                    Body</span>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="nb_staff_require" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="nb_staff_minimum" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="nb_report_time" id="nb_report_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_arr_report_type" id="nb_arr_report_type" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_arr_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_arr_report_type" id="nb_arr_report_type_a" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_arr_report_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_dep_report_type" id="nb_dep_report_type"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="nb_dep_report_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="nb_dep_report_type" id="nd_report_type_a" value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="nd_report_type_a">After Departure</label>
                                </div>
                            </div>

                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_turn_report_type" id="nb_turn_report_type"
                                        value="Before Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="nb_turn_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="nb_turn_report_type" id="nb_turn_report_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="nb_turn_report_type_a">After Arrival</label>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="nb_release_time" id="nb_release_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_arr_release_type" id="nb_arr_release_type"
                                        value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_arr_release_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_arr_release_type" id="nb_arr_release_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_arr_release_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_dep_release_type" id="nb_dep_release_type"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="nb_dep_release_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="nb_dep_release_type" id="nb_dep_release_type_a"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="nb_dep_release_type_a">After Departure</label>
                                </div>
                            </div>
                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center  turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="nb_turn_release_type" id="nb_turn_release_type"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="nb_turn_release_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-1" type="radio"
                                        name="nb_turn_release_type" id="nb_release_time_a"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="nb_release_time_a">After Departure</label>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button class="submitButton my-0 text-nowrap w-60px addMoreNarrowBodyBtn"
                                    type="button">Config
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="narrowBodyChildContainer"></div>

                    {{-- End Body Type --}}


                    {{-- Booked Load --}}
                    <div class="row mt-5">
                        <div class="col-3 px-0 mt-2">
                            <div class="d-flex align-items-center">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type"
                                    id="booked_load" value="Booked Load">
                                <label class="serviceHeading fs-5 bg-transparent mt-1 h-100"
                                    for="booked_load">Booked
                                    Load</label>
                            </div>
                        </div>
                    </div>
                    <div class="row ps-5 mb-2" data-parent-id="parent_0">
                        {{-- Set Id --}}
                        <input type="hidden" name="parent_ids[]" value="parent_0">

                        <div class="col-lg-2 col-sm-6 mt-3">
                            <div class="input-group">
                                <input type="number" name="passengers[]" autocomplete="off"
                                    class="input rounded" value="" min="0">
                                <label class="user-label h-1px">No of Booked Passengers</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_req[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_minimum[]"
                                    autocomplete="off" class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="book_report_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center book-report-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio"
                                        type="radio" name="book_report_type[]" id="book_report_type"
                                        value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio"
                                        type="radio" name="book_report_type[]" id="book_report_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_report_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center book-report-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio"
                                        type="radio" name="book_report_type[]" id="book_report_type"
                                        value="Before Departure">
                                    <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                        for="book_report_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio"
                                        type="radio" name="book_report_type[]" id="book_report_type_a"
                                        value="After Departure">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="book_report_type_a">After Departure</label>
                                </div>
                            </div>

                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 d-flex align-items-center book-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0" type="radio"
                                        name="book_report_type[]" id="book_report_type" value="Before Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="book_report_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-1 book_report_type_radio"
                                        type="radio" name="book_report_type[]" id="book_report_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="book_report_type_a">After Arrival</label>
                                </div>
                            </div>


                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="book_release_time[]"
                                    id="book_release_time" autocomplete="off"
                                    class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>

                            {{-- Arrival Setting --}}
                            <div
                                class="optionss mt-2 align-items-center book-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_arr_release_type[]" id="book_release_type"
                                        value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_release_type">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_arr_release_type[]" id="book_release_type_a"
                                        value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_release_type_a">After Arrival</label>
                                </div>
                            </div>

                            {{-- Departure Setting --}}
                            <div
                                class="optionss mt-2 align-items-center book-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_dep_release_type[]" id="book_dep_release_type"
                                        value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_dep_release_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_dep_release_type[]" id="book_dep_release_type_a"
                                        value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_dep_release_type_a">After Departure</label>
                                </div>
                            </div>

                            {{-- Turnaround Setting --}}
                            <div
                                class="optionss mt-2 align-items-center book-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_turn_release_type[]" id="book_turn_release_type"
                                        value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_turn_release_type">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input
                                        class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio"
                                        type="radio" name="book_turn_release_type[]"
                                        id="book_turn_release_type_a" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_turn_release_type_a">After Departure</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                                <button type="button"
                                    class="button  px-2  border-0 bg-transparent addMoreBookedLoadBtn"
                                    fdprocessedid="n74smr">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoad"
                                    fdprocessedid="dkuuqn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                                <button class="submitButton my-0 text-nowrap addMoreBookedLoadChildBtn"
                                    aria-expanded="false" type="button">Config
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Booked Load Child --}}
                    {{--                    <div class="bookedLoadChildContainer" data-parent="parent_initial" id="bookedLoadChildContainerData"></div> --}}

                    <div class="bookedLoadChildContainer emptydata" id="bookedsubChild" data-parent-id="parent_0">
                    </div>


                    <div id="bookedLoadContainer"></div>


                    {{-- End Booked Load --}}
                </div>
                <div class="modal-footer pt-0">
                    <button type="button"
                        class="submitButton submitButton-info d-flex justify-content-between align-items-center"
                        data-bs-toggle="modal" data-bs-target="#editservicesSla"><i
                            class="fa-arrow-left fa-solid"></i>
                        Back
                    </button>
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">
                        Save
                        <i class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
    <script>
        $(document).ready(function () {
            // $('.select2-aircraft').select2({
            //     placeholder: "Select Aircraft Type",
            //     allowClear: true,
            //     width: '100%',
            //     dropdownParent: $('#serviceSettingModal') // Replace this with your actual modal ID
            // }).on('select2:select', function (e) {
            //     const selected = e.params.data.id;
            //     const $this = $(this);
            //
            //     if (selected === 'select-all') {
            //         $this.find('option:not([value="select-all"])').prop('selected', true);
            //         $this.trigger('change.select2');
            //     }
            // }).on('select2:unselect', function (e) {
            //     const unselected = e.params.data.id;
            //     const $this = $(this);
            //
            //     if (unselected !== 'select-all') {
            //         $this.find('option[value="select-all"]').prop('selected', false);
            //         $this.trigger('change.select2');
            //     }
            // });

            // $('.select2-aircraft').select2({
            //     placeholder: "Select A/C Type",
            //     allowClear: true,
            //     dropdownAutoWidth: true,
            //     dropdownParent: $('#serviceSettingModal')
            // });
            //
            // $('.select2-aircraft').on('select2:select', function(e) {
            //     const selectedValue = e.params.data.id;
            //     const $select = $(this);
            //
            //     if (selectedValue === 'select-all') {
            //         $select.find('option:not([value="select-all"])').prop('selected', true);
            //         $select.find('option[value="select-all"]').prop('selected', false);
            //         $select.trigger('change');
            //     }
            // });

            $('.select2-aircraft').select2({
                placeholder: "Select A/C Type",
                allowClear: true,
                dropdownAutoWidth: true,
                dropdownParent: $('#serviceSettingModal')
            });

            $('.select2-aircraft').on('change', function() {
                const $select = $(this);
                const selectedValues = $select.val() || [];

                if (selectedValues.includes("select-all")) {
                    $select.find('option').prop('selected', true);
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false);
                }

                $select.trigger('change.select2');
            });

            $('.select2-aircraft').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                // if (selectedOptions > 0) {
                //     $select.next('span.select2').find('ul').html(
                //         `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                //     );
                // } else {
                //     $select.next('span.select2').find('ul').html('');
                // }

                if (selectedOptions > 0) {
                    const $selection = $select.next('span.select2').find('ul');

                    if ($selection.length) {
                        $selection.html(`<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                    }
                } else {
                    const $selection = $select.next('span.select2').find('ul');

                    if ($selection.length) {
                        $selection.html('');
                    }
                }
            });
        });
    </script>



    <script>
        {{-- Arrival Service Append Child --}}
        document.getElementById("arivalAddBtn").addEventListener("click", function() {
            let arrivalChildContainer = document.getElementById("arrivalChildContainer");
            let rowIndex = arrivalChildContainer.children.length;

            // Check if max limit reached
            if (arrivalChildContainer.children.length >= 3) {
                alert("Maximum 3 child rows allowed!");
                return;
            }

            let newChild = document.createElement("div");
            newChild.classList.add("row", "mt-3");
            newChild.innerHTML = `

                 <div class="row mt-3">
                    <div class="col-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                        </svg>
                    </div>

                    <div class="col-11 ps-0">
                        <div class="row">
                            <div class="col-5 no-left-padding ">
                                <div class="input-group">
                                    <input type="number" name="arr_child_staff_req[]" autocomplete="off" id="arr_child_staff_req"
                                        class="input rounded w-225px" value="">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                                <br>
                                <div class=" d-flex">
                                    <label class="w-125px">Report Time</label>
                                    <input type="number" id="arr_child_report_time" name="arr_child_report_time[]"
                                        autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a
                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>

                                <div class="optionss mt-2 d-flex align-items-center">
                                     <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                        type="radio" name="arr_child_report_type_${rowIndex}[]"
                                        id="arr_child_report_time_check_b_${rowIndex}" value="Before Arrival">
                                         <label
                                        class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                        for="arr_child_report_time_check_b_${rowIndex}">Before Arrival</label>
                                    </div>

                                     <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="arr_child_report_type_${rowIndex}[]"
                                            id="arr_child_report_time_check_a_${rowIndex}" value="After Arrival">
                                        <label
                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_report_time_check_a_${rowIndex}">After Arrival</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-5 no-left-padding ">
                                <div class="h-20px"></div>
                                <div class=" d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="arr_release_time"
                                        name="arr_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a
                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">

                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="arr_child_release_type_${rowIndex}[]"
                                            id="arr_child_release_time_check_b_${rowIndex}" value="Before Arrival">
                                        <label
                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_release_time_check_b_${rowIndex}">Before Arrival</label>
                                    </div>


                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="arr_child_release_type_${rowIndex}[]"
                                            id="arr_child_release_time_check_a_${rowIndex}" value="After Arrival">
                                        <label
                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_release_time_check_a_${rowIndex}">After Arrival</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                 </div>
            `;

            // Append to modal body
            arrivalChildContainer.appendChild(newChild);


        });
        document.getElementById("arivalMinusBtn").addEventListener("click", function() {
            let arrivalChildContainer = document.getElementById("arrivalChildContainer");

            if (arrivalChildContainer.children.length > 0) {
                arrivalChildContainer.removeChild(arrivalChildContainer.lastElementChild);
            }
        });
        // End Arrival Service Append Child


        // Departure Service Append Child
        document.getElementById("depAddBtn").addEventListener("click", function() {
            let depChildContainer = document.getElementById("depChildContainer");
            let rowIndex = depChildContainer.children.length;

            // Check if max limit reached
            if (depChildContainer.children.length >= 3) {
                alert("Maximum 3 child rows allowed!");
                return;
            }

            let newChild = document.createElement("div");
            newChild.classList.add("row", "mt-3");
            newChild.innerHTML = `

                  <div class="row mt-3">
                                    <div class="col-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                                        </svg>
                                    </div>
                                    <div class="col-11 ps-0">
                                        <div class="row">
                                            <div class="col-5 no-left-padding ">
                                                <div class="input-group">
                                                    <input type="number" name="dep_child_staff_req[]" autocomplete="off"
                                                        class="input rounded w-225px" value="">
                                                    <label class="user-label h-1px">Staff Required</label>
                                                </div>
                                                <br>
                                                <div class=" d-flex">
                                                    <label class="w-125px">Report Time</label>
                                                    <input type="number" id="dep_child_report_time" name="dep_child_report_time[]"
                                                        autocomplete="off"
                                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                                    <a
                                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>

                                                <div class="optionss mt-2 d-flex align-items-center">

                                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                            type="radio" name="dep_child_report_type_${rowIndex}[]"
                                                            id="dep_child_report_type_${rowIndex}" value="Before Departure">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                            for="dep_child_report_type_${rowIndex}">Before Departure</label>
                                                    </div>


                                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                            type="radio" name="dep_child_report_type_${rowIndex}[]"
                                                            id="dep_child_report_time_a_${rowIndex}" value="After Departure">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                            for="dep_child_report_time_a_${rowIndex}">After Departure</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-5 no-left-padding ">
  <div class="h-20px"></div>
                                                <div class=" d-flex mt-7">
                                                    <label class="w-125px">Release Time</label>
                                                    <input type="number" id="arr_release_time"
                                                        name="dep_child_release_time[]" autocomplete="off"
                                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                                    <a
                                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>
                                                <div class="optionss mt-2 d-flex align-items-center">


                                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                            type="radio" name="dep_child_release_type_${rowIndex}[]"
                                                            id="dep_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                                            for="dep_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                                    </div>

                                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                            type="radio" name="dep_child_release_type_${rowIndex}[]"
                                                            id="dep_child_release_time_check_a_${rowIndex}" value="After Departure">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                            for="dep_child_release_time_check_a_${rowIndex}">After Departure</label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
    `;

            // Append to modal body
            depChildContainer.appendChild(newChild);


        });
        document.getElementById("depMinusBtn").addEventListener("click", function() {
            let depChildContainer = document.getElementById("depChildContainer");

            if (depChildContainer.children.length > 0) {
                depChildContainer.removeChild(depChildContainer.lastElementChild);
            }
        });
        // End Departure Service Apped Child

        // Turnaround Service Append Child
        document.getElementById("turnAddBtn").addEventListener("click", function() {
            let turnChildContainer = document.getElementById("turnChildContainer");
            let rowIndex = turnChildContainer.children.length;

            // Check if max limit reached
            if (turnChildContainer.children.length >= 3) {
                alert("Maximum 3 child rows allowed!");
                return;
            }

            let newChild = document.createElement("div");
            newChild.classList.add("row", "mt-3");
            newChild.innerHTML = `
                 <div class="row mt-3">
                        <div class="col-1">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-11 ps-0">
                                        <div class="row">
                                            <div class="col-5 no-left-padding ">
                                                <div class="input-group">
                                                    <input type="number" name="turn_child_staff_req[]" autocomplete="off"
                                                        class="input rounded w-225px" value="">
                                                    <label class="user-label h-1px">Staff Required</label>
                                                </div>
                                                <br>
                                                <div class=" d-flex">
                                                    <label class="w-125px">Report Time</label>
                                                    <input type="number" id="turn_child_report_time" name="turn_child_report_time[]"
                                                        autocomplete="off"
                                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                                    <a
                                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5"
                                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                    </a>
                                                </div>

                                                <div class="optionss mt-2 d-flex align-items-center">


                                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                                            type="radio" name="turn_child_report_type_${rowIndex}[]"
                                                            id="turn_child_report_time_check_b_${rowIndex}" value="Before Arrival">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                            for="turn_child_report_time_check_b_${rowIndex}">Before Arrival</label>
                                                    </div>


                                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                                            type="radio" name="turn_child_report_type_${rowIndex}[]"
                                                            id="turn_child_report_time_check_a_${rowIndex}" value="After Arrival">
                                                        <label
                                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                            for="turn_child_report_time_check_a_${rowIndex}">After Arrival</label>
                                                    </div>
                                                </div>
                                            </div>

                                <div class="col-5 no-left-padding ">
                                 <div class="h-20px"></div>
                                <div class=" d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="arr_release_time"
                                        name="turn_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a
                                        class=" pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">



                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="turn_child_release_type_${rowIndex}[]"
                                            id="turn_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                        <label
                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap text-nowrap"
                                            for="turn_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                    </div>



                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="turn_child_release_type_${rowIndex}[]"
                                            id="turn_child_release_time_check_a_${rowIndex}" value="After Departure">
                                        <label
                                            class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="turn_child_release_time_check_a_${rowIndex}">After Departure</label>
                                    </div>
                                </div>
                        </div>
                </div>
            </div>
            </div>

`;

            // Append to modal body
            turnChildContainer.appendChild(newChild);


        });
        document.getElementById("turnMinusBtn").addEventListener("click", function() {
            let turnChildContainer = document.getElementById("turnChildContainer");

            if (turnChildContainer.children.length > 0) {
                turnChildContainer.removeChild(turnChildContainer.lastElementChild);
            }
        });

        // Append Aircraft Type Same Field

        $(document).on('click', '.addMoreAircraftTypeBtn', function() {
            let aircraftChildContainer = document.getElementById("aircraftChildContainer");
            let rowIndex = aircraftChildContainer.children.length;
            let currentServiceType = $("#current_service_type").val();
            let parent_id = "parent-" + (aircraftChildContainer.children.length + 1);
            let newChild = document.createElement("div");
            // newChild.classList.add("row", "mt-3");
            newChild.setAttribute("data-air-parent-id", parent_id);
            newChild.innerHTML = `
                <input type="hidden" name="parent_id[]" value="${parent_id}">
                    <div class="row ps-5 mb-2">
                        <div class="col-lg-2 mt-3">
                            <div class="input-group">
                                <select name="aircraft_type_id[0][]" multiple
                                    class="select2 input rounded aircraft_type_ids">
                                    <option value="select-all">Select All</option>
                                    @if (isset($aircraft_types) && count($aircraft_types) > 0)
                                        @foreach ($aircraft_types as $aircraft_type)
                                        <option value="{{ $aircraft_type->id }}">{{ $aircraft_type->name }}
                                        </option>
                                        @endforeach
                                    @endif
                                    </select>
                                 <label class="user-label aircraft_type">A/C Type</label>
                               </div>
                            </div>
                            <div class="col-lg-1 mt-3 w-115px">
                                <div class="input-group">
                                    <input type="number" min="0" name="aircraft_staff_req[]" autocomplete="off"
                                        class="input rounded h-25px" value="">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                            </div>
                            <div class="col-lg-1 mt-3 w-115px">
                                <div class="input-group">
                                    <input type="number" min="0" name="aircraft_staff_minimum[]" autocomplete="off"
                                        class="input rounded h-25px" value="">
                                    <label class="user-label h-1px">Staff Minimum</label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mt-3">
                                <div class=" d-flex">
                                    <label class="w-130px">Report Time</label>
                                    <input type="number" min="0" name="aircraft_report_time[]" id="aircraft_report_time"
                                        autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                    <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>

                                <div class="optionss mt-2 align-items-center aircraft-report-container text-nowrap arrival-settings service-settings">
                                    <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                            name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_c" value="Before Arrival">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                                for="aircraft_report_type_c">Before Arrival</label>
                                                        </div>
                                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                                                name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_d" value="After Arrival">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                                for="aircraft_report_type_d">After Arrival</label>
                                                        </div>
                                                    </div>

                                                    <div class="optionss mt-2 align-items-center aircraft-report-container text-nowrap departure-settings service-settings">
                                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                                                name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_c" value="Before Departure">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                                for="aircraft_report_type_c">Before Departure</label>
                                                        </div>
                                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                                                name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_d" value="After Departure">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                                for="aircraft_report_type_d">After Departure</label>
                                                        </div>
                                                    </div>

                                                    <div class="optionss mt-2 align-items-center aircraft-report-container text-nowrap turnaround-settings service-settings">
                                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                                                name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_c" value="Before Arrival">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                                for="aircraft_report_type_c">Before Arrival</label>
                                                        </div>
                                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_report_type_radio" type="radio"
                                                                name="aircraft_report_Type_${rowIndex}[]" id="aircraft_report_type_d" value="After Arrival">
                                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                                for="aircraft_report_type_d">After Arrival</label>
                                                        </div>
                                                    </div>

                                                </div>
                                <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                                    <div class=" d-flex">
                                        <label class="w-130px">Release Time</label>
                                        <input type="number" min="0" name="aircraft_release_time[]" id=""
                                            autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                        <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="optionss mt-2 align-items-center aircraft-release-container text-nowrap arrival-settings service-settings">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_c" value="Before Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="aircraft_release_type_c">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                            name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_d" value="After Arrival">
                                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                            for="aircraft_release_type_d">After Arrival</label>
                                                    </div>
                                                </div>

                                        <div class="optionss mt-2 align-items-center aircraft-release-container text-nowrap departure-settings service-settings">
                                            <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                    name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_c" value="Before Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="aircraft_release_type_c">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                    name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_d" value="After Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="aircraft_release_type_d">After Departure</label>
                                            </div>
                                        </div>

                                    <div class="optionss mt-2 align-items-center aircraft-release-container text-nowrap turnaround-settings service-settings">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_c" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="aircraft_release_type_c">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft_release_type_radio" type="radio"
                                                name="aircraft_releasetype_${rowIndex}[]" id="aircraft_release_type_d" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="aircraft_release_type_d">After Departure</label>
                                        </div>
                                    </div>
                        </div>
                             <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                        <div class=" px-0 d-flex align-items-center h-40px justify-content-end">
                            <button class="submitButton my-0 text-nowrap addMoreAircrafChildBtn" aria-expanded="false"
                            type="button">Config</button>
                        </div>
                    </div>

                  <div class="aircraftChildContainer" data-air-parent-id="${parent_id}"></div>
                `;

            // Append to modal body
            aircraftChildContainer.appendChild(newChild);

            if (currentServiceType === "departure") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".departure-settings").removeClass('d-none');
            } else if (currentServiceType === "arrival") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".arrival-settings").removeClass('d-none');
            } else if (currentServiceType === "turnaround") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".turnaround-settings").removeClass('d-none');
            }


            $('.aircraft_type_ids').select2({
                placeholder: "Select A/C Type",
                allowClear: true,
                dropdownAutoWidth: true,
                dropdownParent: $('#serviceSettingModal')
            });

            $('.aircraft_type_ids').on('change', function() {
                const $select = $(this);
                const selectedValues = $select.val() || [];

                if (selectedValues.includes("select-all")) {
                    $select.find('option').prop('selected', true);
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false);
                }

                $select.trigger('change.select2');
            });

            $('.aircraft_type_ids').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                // if (selectedOptions > 0) {
                //     $select.next('span.select2').find('ul').html(
                //         `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                //     );
                // } else {
                //     $select.next('span.select2').find('ul').html('');
                // }

                if (selectedOptions > 0) {
                    const $selection = $select.next('span.select2').find('ul');

                    if ($selection.length) {
                        $selection.html(`<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                    }
                } else {
                    const $selection = $select.next('span.select2').find('ul');

                    if ($selection.length) {
                        $selection.html('');
                    }
                }
            });


        });
        $(document).on('click', '.removeAircraftTypeBtn', function() {
            let aircraftChildContainer = document.getElementById("aircraftChildContainer");

            if (aircraftChildContainer.children.length > 0) {
                aircraftChildContainer.removeChild(aircraftChildContainer.lastElementChild);
            }
        });

        // Append Aircraft Type Own Child
        $(document).on('click', '.addMoreAircrafChildBtn', function() {

            let parentRow = $(this).closest('.row');
            let parentId = parentRow.attr('data-air-parent-id');
            let currentServiceType = $("#current_service_type").val();

            // Count the number of child rows within the parent
            let childCount = parentRow.children('.aircraftChildRow').length;
            if (childCount < 3) {
                let newChild = `

                    <input type="hidden" name="aircraft_child_parent_ids[]" value="${parentId}">
                    <div class="row ps-5 aircraftChildRow">
                        <div class="col-1 w-45px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px pe-0">
                            <div class="input-group">
                                <input type="number" min="0" name="aircraft_child_staff_required[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ps-8">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="aircraft_child_report_time[]" id="aircraft_child_report_tim"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center aircraft-child-report-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_type_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_report_type_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center aircraft-child-report-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-7 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_type_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_report_type_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_typea_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_report_typea_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center aircraft-child-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_type_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_report_type_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio" type="radio"
                                        name="aircraft_child_report_type_${parentId}_${childCount}[]" id="aircraft_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="aircraft_child_release_time[]" id="aircraft_child_release_tim"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center aircraft-child-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_check_b_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_release_time_check_b_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_checka_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_release_time_checka_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center aircraft-child-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_check_b_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_release_time_check_b_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_checka_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_release_time_checka_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center aircraft-child-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_check_b_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="aircraft_child_release_time_check_b_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                        name="aircraft_child_release_type_${parentId}_${childCount}[]" id="aircraft_child_release_time_checka_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="aircraft_child_release_time_checka_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1">
                            <div class=" px-0 d-flex align-items-center h-40px">

                                <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoadChildBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-4">
                    </div>
        `;

                parentRow.append(newChild);

                let $newChild = parentRow.children('.aircraftChildRow').last();

                // Now apply the service type filtering
                if (currentServiceType === "departure") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".departure-settings").removeClass('d-none');
                } else if (currentServiceType === "arrival") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".arrival-settings").removeClass('d-none');
                } else if (currentServiceType === "turnaround") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".turnaround-settings").removeClass('d-none');
                }
            } else {
                alert("Only 3 child rows can be added.");
            }


        });
        $(document).on('click', '.removeAircraftOwnChildBtn', function() {
            let aircraftOwnChildContainerData = document.getElementById("aircraftOwnChildContainerData");

            if (aircraftOwnChildContainerData.children.length > 0) {
                aircraftOwnChildContainerData.removeChild(aircraftOwnChildContainerData.lastElementChild);
            }
        });
        // End Aircraft Type Own Child


        // Append Wide Body Child
        $(document).on('click', '.addMoreWideBodyBtn', function() {
            let wideBodyChildContainer = document.getElementById("wideBodyChildContainer");
            let rowIndex = wideBodyChildContainer.children.length;
            // Get the current selected service
            let currentServiceType = $("#current_service_type").val();

            // Check if max limit reached
            if (wideBodyChildContainer.children.length >= 3) {
                alert("Maximum 3 child rows allowed!");
                return;
            }

            let newChild = document.createElement("div");
            // newChild.classList.add("row", "mt-3");
            newChild.innerHTML = `
              <div class="row ps-5">
                        <div class="col-1 w-45px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px pe-0">
                            <div class="input-group">
                                <input type="number" min="0" name="wd_child_staff_required[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="wd_child_report_time[]" id="wd_child_report_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center text-nowrap wide-report-container arrival-settings service-settings">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio" type="radio"
                                        name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_type_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wd_child_report_type_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio" type="radio"
                                        name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_time_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wd_child_report_time_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>

                           <div class="optionss mt-2 align-items-center wide-report-container departure-settings service-settings text-nowrap">
                            <div class="form-check form-check-inline h-20px ms-0 me-7 mt-2 ps-0">
                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio" type="radio"
                                    name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_type_${rowIndex}" value="Before Departure">
                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                    for="wd_child_report_type_${rowIndex}">Before Departure</label>
                            </div>
                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio"  type="radio"
                                    name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_time_a_${rowIndex}" value="After Departure">
                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                    for="wd_child_report_time_a_${rowIndex}">After Departure</label>
                            </div>
                            </div>

                            <div class="optionss mt-2 align-items-center wide-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio" type="radio"
                                        name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_type_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wd_child_report_type_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0" >
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio" type="radio"
                                        name="wd_child_report_type_${rowIndex}[]" id="wd_child_report_time_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wd_child_report_time_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="wd_child_release_time[]" id="wd_child_release_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center wide-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio" type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_b_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wd_child_release_time_check_b_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio" type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wd_child_release_time_check_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center wide-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio"  type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wd_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio" type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_a_${rowIndex}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wd_child_release_time_check_a_${rowIndex}">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center wide-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio" type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="wd_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio" type="radio"
                                        name="wd_child_release_type_${rowIndex}[]" id="wd_child_release_time_check_a_${rowIndex}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="wd_child_release_time_check_a_${rowIndex}">After Departure</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1">
                            <div class=" px-0 d-flex align-items-center h-40px">
                                <button type="button" class="button  px-2  border-0 bg-transparent addMoreWideBodyBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeWideBodyBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-4">
                    </div>
            `;
            // Append to modal body
            wideBodyChildContainer.appendChild(newChild);

            if (currentServiceType === "departure") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".departure-settings").removeClass('d-none');
            } else if (currentServiceType === "arrival") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".arrival-settings").removeClass('d-none');
            } else if (currentServiceType === "turnaround") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".turnaround-settings").removeClass('d-none');
            }
        });
        $(document).on('click', '.removeWideBodyBtn', function() {
            let wideBodyChildContainer = document.getElementById("wideBodyChildContainer");

            if (wideBodyChildContainer.children.length > 0) {
                wideBodyChildContainer.removeChild(wideBodyChildContainer.lastElementChild);
            }
        });
        // End Append Wide Body Child

        // Append Narrow Body Child
        $(document).on('click', '.addMoreNarrowBodyBtn', function() {
            let narrowBodyChildContainer = document.getElementById("narrowBodyChildContainer");
            let rowIndex = narrowBodyChildContainer.children.length;

            let currentServiceType = $("#current_service_type").val();
            // Check if max limit reached
            if (narrowBodyChildContainer.children.length >= 3) {
                alert("Maximum 3 child rows allowed!");
                return;
            }


            let newChild = document.createElement("div");
            // newChild.classList.add("row", "mt-3");
            newChild.innerHTML = `
              <div class="row ps-5">
                        <div class="col-1 w-45px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px pe-0">
                            <div class="input-group">
                                <input type="number" min="0" name="nb_child_staff_require[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="nb_child_report_time[]" id="nb_child_report_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center narrow-report-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_type_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_report_type_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_time_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_report_time_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center narrow-report-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-7 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_type_${rowIndex}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_report_type_${rowIndex}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_time_a_${rowIndex}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_report_time_a_${rowIndex}">After Departure</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center narrow-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_type_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_report_type_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                        name="nb_child_report_type_${rowIndex}[]" id="nb_child_report_time_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_report_time_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="nb_child_release_time[]" id="nb_child_release_time"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center narrow-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_b_${rowIndex}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_release_time_check_b_${rowIndex}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_a_${rowIndex}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_release_time_check_a_${rowIndex}">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center narrow-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 ">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_a_${rowIndex}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_release_time_check_a_${rowIndex}">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center narrow-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_b_${rowIndex}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="nb_child_release_time_check_b_${rowIndex}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                        name="nb_child_release_type_${rowIndex}[]" id="nb_child_release_time_check_a_${rowIndex}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="nb_child_release_time_check_a_${rowIndex}">After Departure</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1">
                            <div class=" px-0 d-flex align-items-center h-40px">
                                <button type="button" class="button  px-2  border-0 bg-transparent addMoreNarrowBodyBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeNarrowBodyBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-4">
                    </div>
            `;

            // Append to modal body
            narrowBodyChildContainer.appendChild(newChild);

            if (currentServiceType === "departure") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".departure-settings").removeClass('d-none');
            } else if (currentServiceType === "arrival") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".arrival-settings").removeClass('d-none');
            } else if (currentServiceType === "turnaround") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".turnaround-settings").removeClass('d-none');
            }
        });
        $(document).on('click', '.removeNarrowBodyBtn', function() {
            let narrowBodyChildContainer = document.getElementById("narrowBodyChildContainer");

            if (narrowBodyChildContainer.children.length > 0) {
                narrowBodyChildContainer.removeChild(narrowBodyChildContainer.lastElementChild);
            }
        });
        // End Append Narrow Body Child

        // Append Booked Load Field
        $(document).on('click', '.addMoreBookedLoadBtn', function() {
            let bookedLoadContainer = document.getElementById("bookedLoadContainer");
            let rowIndex = bookedLoadContainer.children.length;
            let currentServiceType = $("#current_service_type").val();

            let parentId = "parent_" + (bookedLoadContainer.children.length + 1);
            let newChild = document.createElement("div");
            // newChild.classList.add("row", "mt-3");
            newChild.setAttribute("data-parent-id", parentId);
            newChild.innerHTML = `

               <input type="hidden" name="parent_ids[]" value="${parentId}">
               <div class="row ps-5 mb-2">
                        <div class="col-lg-2 col-sm-6 mt-3">
                            <div class="input-group">
                                <input type="number" name="passengers[]" autocomplete="off"
                                    class="input rounded" value="" min="0">
                                <label class="user-label h-1px">No of Booked Passengers</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_req[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px">
                            <div class="input-group">
                                <input type="number" min="0" name="book_staff_minimum[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="book_report_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-report-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_b" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_report_type_b">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_c" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_report_type_c">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-report-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_b" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_report_type_b">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_c" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_report_type_c">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_b" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_report_type_b">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_report_type_radio" type="radio"
                                        name="book_reporttype_${rowIndex}[]" id="book_report_type_c" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_report_type_c">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="book_release_time[]" id=""
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_c" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_release_type_c">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_d" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_release_type_d">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_c" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_release_type_c">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_d" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_release_type_d">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_c" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_release_type_c">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book_release_type_radio" type="radio"
                                        name="book_releasetype_${rowIndex}[]" id="book_release_type_d" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_release_type_d">After Departure</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6 mt-1 w-150px">
                            <div class=" px-0 d-flex align-items-center h-40px justify-content-end">

                                <button class="submitButton my-0 text-nowrap addMoreBookedLoadChildBtn"
                                    type="button">Config</button>
                            </div>
                        </div>
                    </div>

                  <div class="bookedLoadChildContainer" data-parent-id="${parentId}"></div>
            `;

            // Append to modal body
            bookedLoadContainer.appendChild(newChild);
            if (currentServiceType === "departure") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".departure-settings").removeClass('d-none');
            } else if (currentServiceType === "arrival") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".arrival-settings").removeClass('d-none');
            } else if (currentServiceType === "turnaround") {
                $(newChild).find(".service-settings").addClass('d-none');
                $(newChild).find(".turnaround-settings").removeClass('d-none');
            }

        });
        $(document).on('click', '.removeBookedLoad', function() {
            let bookedLoadContainer = document.getElementById("bookedLoadContainer");

            if (bookedLoadContainer.children.length > 0) {
                bookedLoadContainer.removeChild(bookedLoadContainer.lastElementChild);
            }
        });

        // End Booked Load Field

        // Append Booked Load Child

        $(document).on('click', '.addMoreBookedLoadChildBtn', function() {
            let parentRow = $(this).closest('.row');
            let parentId = parentRow.attr('data-parent-id');
            // console.log("Child Parent ID: ", parentId);

            let currentServiceType = $("#current_service_type").val();
            // Count the number of child rows within the parent
            let childCount = parentRow.children('.bookedLoadChildRow').length;

            if (childCount < 3) {
                let newChild = `
                    <input type="hidden" name="book_child_parent_ids[]" value="${parentId}">
                    <div class="row ps-5 bookedLoadChildRow">
                        <div class="col-1 w-45px">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="h-25px">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                            </svg>
                        </div>
                        <div class="col-lg-1 mt-3 w-115px pe-0">
                            <div class="input-group">
                                <input type="number" min="0" name="book_child_staff_required[]" autocomplete="off"
                                    class="input rounded h-25px" value="">
                                <label class="user-label h-1px">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ps-8">
                            <div class=" d-flex">
                                <label class="w-130px">Report Time</label>
                                <input type="number" min="0" name="book_child_report_time[]" id="book_child_report_tim"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-child-report-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_arr_child_report_type_${parentId}_${childCount}[]" id="book_arr_child_report_type_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_arr_child_report_type_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_arr_child_report_type_${parentId}_${childCount}[]" id="book_arr_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_arr_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-child-report-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-7 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_dep_child_report_type_${parentId}_${childCount}[]" id="book_dep_child_report_type_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_dep_child_report_type_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_dep_child_report_type_${parentId}_${childCount}[]" id="book_dep_child_report_typea_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_dep_child_report_typea_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-child-report-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_turn_child_report_type_${parentId}_${childCount}[]" id="book_turn_child_report_type_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_turn_child_report_type_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                        name="book_turn_child_report_type_${parentId}_${childCount}[]" id="book_turn_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_turn_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                            <div class=" d-flex">
                                <label class="w-130px">Release Time</label>
                                <input type="number" min="0" name="book_child_release_time[]" id="book_child_release_tim"
                                    autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="optionss mt-2 align-items-center book-child-release-container arrival-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_check_b_${parentId}_${childCount}" value="Before Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_child_release_time_check_b_${parentId}_${childCount}">Before Arrival</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_checka_${parentId}_${childCount}" value="After Arrival">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_child_release_time_checka_${parentId}_${childCount}">After Arrival</label>
                                </div>
                            </div>

                            <div class="optionss mt-2 align-items-center book-child-release-container departure-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_check_b_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_child_release_time_check_b_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_checka_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_child_release_time_checka_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>

                             <div class="optionss mt-2 align-items-center book-child-release-container turnaround-settings service-settings text-nowrap">
                                <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_check_b_${parentId}_${childCount}" value="Before Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                        for="book_child_release_time_check_b_${parentId}_${childCount}">Before Departure</label>
                                </div>
                                <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                    <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                        name="book_child_release_type_${parentId}_${childCount}[]" id="book_child_release_time_checka_${parentId}_${childCount}" value="After Departure">
                                    <label class="form-check-label bg-transparent serviceLabel w-75px"
                                        for="book_child_release_time_checka_${parentId}_${childCount}">After Departure</label>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-2 col-sm-6 mt-1">
                            <div class=" px-0 d-flex align-items-center h-40px">
                                <button type="button" class="button  px-2  border-0 bg-transparent addMoreBookedLoadChildBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoadChildBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <hr class="mt-4">
                    </div>
        `;

                parentRow.append(newChild);
                let $newChild = parentRow.children('.bookedLoadChildRow').last();
                // Now apply the service type filtering
                if (currentServiceType === "departure") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".departure-settings").removeClass('d-none');
                } else if (currentServiceType === "arrival") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".arrival-settings").removeClass('d-none');
                } else if (currentServiceType === "turnaround") {
                    $newChild.find(".service-settings").addClass('d-none');
                    $newChild.find(".turnaround-settings").removeClass('d-none');
                }


            } else {
                alert("Only 3 child rows can be added.");
            }
        });

        // Remove button functionality
        $(document).on('click', '.removeBookedLoadChildBtn', function() {
            $(this).closest('.row.ps-5').remove();
        });

        // End Append Booked Load Child
        document.addEventListener("input", function(event) {
            if (event.target.matches('[name="arr_child_staff_req[]"]')) {
                let parentStaffReq = document.querySelector('[name="arr_staff_req"]').value;
                let childStaffReq = event.target.value;

                if (parseInt(childStaffReq) > parseInt(parentStaffReq)) {
                    alert("Child Staff Required cannot be greater than Parent Staff Required!");
                    event.target.value = parentStaffReq; // Reset child value to max allowed
                }
            }

            // Check if dep child staff required is greater than parent staff required
            if (event.target.name.startsWith("dep_child_staff_req")) {
                let parentStaff = document.querySelector("input[name='dep_staff_req']").value;
                if (parseInt(event.target.value) > parseInt(parentStaff)) {
                    alert("Child staff required cannot be greater than parent staff required!");
                    event.target.value = parentStaff;
                }
            }

            if (event.target.name.startsWith("turn_child_staff_req")) {
                let parentStaff = document.querySelector("input[name='turn_staff_req']").value;
                if (parseInt(event.target.value) > parseInt(parentStaff)) {
                    alert("Child staff required cannot be greater than parent staff required!");
                    event.target.value = parentStaff;
                }
            }


        });
    </script>

    <script>
        $(document).ready(function() {

            if ($('#airportIds').val()?.length > 0) {
                fetchServicesFromAirports();
            }

            function initializeSelect2(selector, formatOption, formatSelection) {
                $(selector).select2({
                    dropdownAutoWidth: true,
                    templateResult: formatOption,
                    templateSelection: formatSelection,
                    closeOnSelect: false
                });
            }

            function formatOption(option, type) {
                if (!option.id) return option.text;
                if (option.text === "Select All") return $(`<div class="${type}-option">Select All</div>`);
                return $(
                    `<div class="${type}-option">` +
                    `<span class="${type}-option-iata">${option.element.dataset.abbr || option.element.dataset.iata || ' '}</span>` +
                    (option.element.dataset.icao ?
                        ` | <span class="${type}-option-icao">${option.element.dataset.icao}</span>` : '') +
                    `</div>`
                );
            }

            function formatSelection(option, type) {
                if (!option.id) return option.text;
                return option.text === "Select All" ? "Select All" :
                    `${option.element.dataset.iata ? option.element.dataset.iata + ' | ' : ''}${option.element.dataset.icao || option.text}`;
            }

            function handleSelectAll(selector) {
                $(selector).on("select2:select", function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {
                        $select.find("option:not([value='select-all']):not(:selected)").prop("selected",
                            true);
                        $select.trigger("change").select2("close");
                    }
                });
            }

            function updateSelectAllState(selector) {
                $(selector).on("change", function() {
                    const $select = $(this);
                    const allOptions = $select.find("option:not([value='select-all'])");
                    const selectedOptions = allOptions.filter(":selected").length;
                    const allSelected = selectedOptions === allOptions.length;
                    const $selectAllOption = $select.find("option[value='select-all']");

                    $selectAllOption.prop("selected", allSelected).text("Select All");

                    if (selectedOptions > 0) {
                        $select.next("span.select2").find("ul").html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                        );
                    } else {
                        $select.next("span.select2").find("ul").html('');

                    }
                });
            }

            initializeSelect2('#airportIds', option => formatOption(option, 'airport'), option => formatSelection(
                option, 'airport'));
            initializeSelect2('#service_id', option => formatOption(option, 'service'), option => formatSelection(
                option, 'service'));

            handleSelectAll('#airportIds');
            handleSelectAll('#service_id');

            updateSelectAllState('#airportIds');
            updateSelectAllState('#service_id');


            function fetchServicesFromAirports() {
                const selectedAirports = $('#airportIds').val();
                const airline_id = "{{ $airline->id }}";

                if (!selectedAirports || selectedAirports.length === 0) {
                    $('#service_id').empty().trigger('change');
                    return;
                }

                $.ajax({
                    url: "{{ route('admin.sla.fetchServicesByAirport') }}",
                    method: "GET",
                    data: {
                        airport_ids: selectedAirports,
                        airline_id: airline_id,
                    },
                    success: function (response) {
                        const services = response.services;
                        const $serviceSelect = $('#service_id');

                        // Remove old options
                        $serviceSelect.empty();

                        // Add "Select All" first
                        $serviceSelect.append('<option value="select-all">Select All</option>');

                        // Add new service options
                        services.forEach(function (service) {
                            $serviceSelect.append(
                                `<option value="${service.id}" data-abbr="${service.abbr}">${service.abbr}</option>`
                            );
                        });

                        // Destroy old Select2
                        $serviceSelect.select2('destroy');

                        // ✅ Reinitialize with formatting
                        initializeSelect2('#service_id',
                            option => formatOption(option, 'service'),
                            option => formatSelection(option, 'service')
                        );
                        handleSelectAll('#service_id');
                        updateSelectAllState('#service_id');
                    },
                    error: function (xhr) {
                        console.error("Error fetching services:", xhr);
                    }
                });
            }

// 🔁 Trigger on change
            $('#airportIds').on('change', fetchServicesFromAirports);
   //
   // // 🔁 Also trigger on opening dropdown (click)
   //          $('#airportIds').on('select2:opening', fetchServicesFromAirports);

        });
        var airlineId = window.location.pathname.split('/').pop();
        var Slatables;

        $(document).ready(function() {
            var defaultAirportId = "{{ $defaultAirportId }}";
            $(document).on('click', '#sla', function() {
                initializeDataTable(defaultAirportId);
            })
            $('.airport-tab[data-airport-id="' + defaultAirportId + '"]').addClass('active').attr('aria-selected',
                true);
        });

        $(document).on('click', '.airport-tab', function() {
            var selectedAirportId = $(this).data('airport-id');
            // Tab selection ko update karna
            $('.airport-tab').removeClass('active').attr('aria-selected', false);
            $(this).addClass('active').attr('aria-selected', true);
            // DataTable initialize karna
            initializeDataTable(selectedAirportId);
        });

        function initializeDataTable(selectedAirportId) {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_sla')) {
                $('#kt_table_handling_airline_sla').DataTable().destroy();
            }
            Slatables = $('#kt_table_handling_airline_sla').DataTable({
                processing: true,
                // serverSide: true,
                searching: true,
                enableExport: true,
                paging: true,
                pageLength: 500,
                lengthMenu: [
                    [10, 25, 50, 100, 500, -1],
                    [10, 25, 50, 100, 500, "All"]
                ],
                dom: 'lfrtip',
                fixedHeader: true,
                scrollX: true,
                fixedColumns: {
                    leftColumns: 2
                },


                ajax: {
                    url: "{{ route('admin.airline.showSla') }}",
                    data: {
                        airline_id: airlineId,
                        airport_id: selectedAirportId
                    },
                    type: "GET",
                },
                initComplete: function() {
                    const $tableWrapper = $('#kt_table_handling_airline_sla').closest(
                        '.dataTables_wrapper');
                    const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                        .first(); // Use first to avoid multiple matches
                    enableHorizontalScrollOnDrag($scrollBody);
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold dtr-control'
                    },

                    {
                        data: 'abbr',
                        class: 'text-nowrap text-start h-40px',
                        render: function(data, type, row) {
                            if (row.is_parent === true) {
                                return '<span class="parent-row">' + data + '</span>';
                            }
                            let cssClass = row.css_class ? row.css_class : '';
                            return '<span class="' + cssClass + '">' + data + '</span>';
                        }
                    },
                    {
                        data: 'configuration_type',
                        class: 'text-nowrap text-start',
                        render: function(data) {
                            return data ? data : "";
                        }
                    },
                    {
                        data: 'include_all_stations',
                        render: function(data) {
                            return data ?
                                '✔️' :
                                '❌';
                        }
                    },
                    {
                        data: 'turn_staff_req'
                    },
                    {
                        data: 'turn_staff_min'
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.turn_report_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.turn_report_type !== null) {
                                    arrivalStatus = row.turn_report_type === 'Before Arrival' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.turn_report_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.turn_report_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.turn_report_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.turn_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.turn_release_type !== null) {
                                    arrivalStatus = row.turn_release_type === 'Before Departure' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.turn_release_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.turn_release_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.turn_release_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        data: 'tur_duration',
                        searchable: false
                    },
                    {
                        data: 'arr_staff_req'
                    },
                    {
                        data: 'arr_staff_min'
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.arr_report_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.arr_report_type !== null) {
                                    arrivalStatus = row.arr_report_type === 'Before Arrival' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.arr_report_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.arr_report_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.arr_report_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.arr_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.arr_release_type !== null) {
                                    arrivalStatus = row.arr_release_type === 'Before Arrival' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.arr_release_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.arr_release_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.arr_release_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        data: 'arr_duration',
                        searchable: false
                    },
                    {
                        data: 'dep_staff_req'
                    },
                    {
                        data: 'dep_staff_min'
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.dep_report_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.dep_report_type !== null) {
                                    arrivalStatus = row.dep_report_type === 'Before Departure' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.dep_report_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.dep_report_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.dep_report_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.dep_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = "";
                                if (row.dep_release_type !== null) {
                                    arrivalStatus = row.dep_release_type === 'Before Departure' ?
                                        '<span class="label-warning-ActStaff rounded text-center p-1 text-light fw-normal w-60px d-block fs-10">' +
                                        row.dep_release_type + '</span>' :
                                        '<span class="text-light rounded p-1 text-light fw-normal fs-10 w-60px d-block text-center" style="background-color:#660095">' +
                                        row.dep_release_type + '</span>';
                                }

                                return '<p class="mb-0 ms-3">' + row.dep_release_time + '</p>' +
                                    arrivalStatus;
                            }
                        }
                    },
                    {
                        data: 'dep_duration',
                        searchable: false
                    },
                    {
                        data: 'effective_from',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'effective_to',
                        class: 'text-nowrap'
                    },
                    @if ($mode == 'edit')
                        {
                            data: null,
                            name: 'Actions',

                            render: function(data, type, row) {

                                var actions = '';
                                // var editUrl = "{{ route('admin.airline.edit-sla', ':id') }}".replace(':id', row
                                //     .id);
                                @if (auth()->user()->can('Airline Detail SLA Edit'))
                                    actions +=
                                        '<a href="javascript:void(0);" class="editBtn-sla p-1 w-45px rounded-start" data-id="' +
                                        row.id + '">Edit</a>';

                                @endif
                                @if (auth()->user()->can('Airline Detail SLA Delete'))
                                var deleteUrl = "{{ route('admin.airline.delete-sla', ':id') }}"
                                        .replace(':id',
                                            row.id);
                                    actions +=
                                        '<a href="javascript:void(0);" class="deleteBtn p-1 deleteBtn-sla w-45px rounded-end" style="padding: 5.5px 6px !important;" data-url="' +
                                        deleteUrl + '">Delete</a>';
                                @endif
                                return actions;


                            }

                        },
                    @elseif ($mode == 'view') {
                            data: null,
                            name: 'Actions',
                            render: function() {
                                return '';
                            },
                            visible: false
                        },
                        @else {
                             data: null,
                            name: 'Actions',
                            render: function() {
                                return '';
                            },
                            visible: false
                        }
                    @endif
                ],

            });
            Slatables.fixedHeader.adjust();

        }


        $(document).ready(function() {

            // Airline Service Modal Hidden Work Here
            $('#addServicesToAirportModal').on('hidden.bs.modal' , function(){
                $('#addServicesToAirportForm')[0].reset();
                // $('#airportIds').val('').trigger('change');
                // $('#service_id').val('').trigger('change');

            })

            function getCurrentUTCTime() {
                const now = new Date();
                const hours = now.getUTCHours();
                const minutes = now.getUTCMinutes();
                const formattedHours = hours.toString().padStart(2, '0');
                const formattedMinutes = minutes.toString().padStart(2, '0');
                return `${formattedHours}:${formattedMinutes}`;
            }

            $('.getTimeButton').click(function() {
                const utcTime = getCurrentUTCTime();
                let parentDiv = $(this).parent();
                parentDiv.find('.utcTimeInput').val(utcTime);
            });

            var fetchedId;

            $(document).on('click', '.editBtn-sla', function() {
                var editId = $(this).data('id');
                $.ajax({
                    url: "{{ route('admin.airline.fetch') }}",
                    type: "GET",
                    data: {
                        id: editId
                    },
                    success: function(data) {
                        fetchedId = data.id;
                        $('.service_name').text(data.abbr);

                        $('#serviceId').val(data.id);
                        $('#abbr').val(data.abbr);
                        $('#name').val(data.name);
                        $('input[name="include_all_stations"][value="' + data
                            .include_all_stations + '"]').prop('checked', true);

                        $('input[name="arrival_service"][value="' + data.arrival_service + '"]')
                            .prop('checked', true);
                        $('input[name="arr_staff_min"]').val(data.arr_staff_min);
                        $('input[name="arr_staff_req"]').val(data.arr_staff_req);
                        $('input[name="arr_report_time"]').val((data.arr_report_time));
                        $('input[name="arr_report_type"][value="' + data
                            .arr_report_type + '"]').prop('checked', true);

                        $('input[name="arr_release_time"]').val((data.arr_release_time));
                        $('input[name="arr_release_type"][value="' + data
                            .arr_release_type + '"]').prop('checked', true);

                        if (data.has_child === 1) {
                            populateArrivalData(data);
                            populateDepartureData(data);
                            populateTurnaroundData(data);
                        } else {
                            $("#arrivalChildContainer, #depChildContainer, #turnChildContainer")
                                .html('');
                        }


                        $('input[name="departure_service"][value="' + data.departure_service +
                            '"]').prop('checked', true);
                        $('input[name="dep_staff_min"]').val(data.dep_staff_min);
                        $('input[name="dep_staff_req"]').val(data.dep_staff_req);
                        $('input[name="dep_report_time"]').val((data.dep_report_time));
                        $('input[name="dep_release_time"]').val((data.dep_release_time));
                        $('input[name="dep_report_type"][value="' + data
                            .dep_report_type + '"]').prop('checked', true);
                        $('input[name="dep_release_type"][value="' + data
                            .dep_release_type + '"]').prop('checked', true);


                        $('input[name="turnaround_service"][value="' + data.turnaround_service +
                            '"]').prop('checked', true);
                        $('input[name="turn_staff_min"]').val(data.turn_staff_min);
                        $('input[name="turn_staff_req"]').val(data.turn_staff_req);
                        $('input[name="turn_report_time"]').val((data.turn_report_time));
                        $('input[name="turn_release_time"]').val((data.turn_release_time));
                        $('input[name="turn_report_type"][value="' + data
                            .turn_report_type + '"]').prop('checked', true);
                        $('input[name="turn_release_type"][value="' + data
                            .turn_release_type + '"]').prop('checked', true);


                        $('#effective_from').val((data.effective_from));
                        $('#effective_to').val((data.effective_to));
                        $(".serviceSetting").attr("airline_sla_service_id", data.id);
                        $(".serviceSetting").attr("airline_sla_service_type", data.type);
                        $("#editservicesSla").modal("show");
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        alert(
                            'An error occurred while fetching data. Please check the console for more details.'
                        );
                    }
                });
            });

            // Arrival Data
            function populateArrivalData(data) {
                let arrivalChildContainer = document.getElementById("arrivalChildContainer");
                arrivalChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.arrival)) {
                    data.child_rows.arrival.forEach((entry, index) => {
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");
                        newChild.innerHTML = `
                <div class="row mt-3">
                    <div class="col-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                        </svg>
                    </div>
                    <div class="col-11 ps-0">
                        <div class="row">
                            <div class="col-5 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="arr_child_staff_req[]" autocomplete="off"
                                        class="input rounded w-225px" value="${entry.staff_req || ''}">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-125px">Report Time</label>
                                    <input type="number" id="arr_child_report_time" name="arr_child_report_time[]"
                                        autocomplete="off" value="${entry.report_time || ''}"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="arr_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="arr_child_report_time_check_b_${index}" value="Before Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_report_time_check_b_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="arr_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="arr_child_report_time_check_a_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_report_time_check_a_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5 no-left-padding">
                                <div class="h-20px"></div>
                                <div class="d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="arr_release_time"
                                        name="arr_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px" value="${entry.release_time || ''}">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                            id="arr_child_release_time_check_b_${index}" value="Before Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_release_time_check_b_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                            id="arr_child_release_time_check_a_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_release_time_check_a_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                        arrivalChildContainer.appendChild(newChild);
                    });
                }
            }

            // Departure Data
            function populateDepartureData(data) {

                let departureChildContainer = document.getElementById("depChildContainer");
                departureChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.departure)) {
                    data.child_rows.departure.forEach((entry, index) => {
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");
                        newChild.innerHTML = `
                <div class="row mt-3">
                    <div class="col-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                        </svg>
                    </div>
                    <div class="col-11 ps-0">
                        <div class="row">
                            <div class="col-5 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="dep_child_staff_req[]" autocomplete="off"
                                        class="input rounded w-225px" value="${entry.staff_req || ''}">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-125px">Report Time</label>
                                    <input type="number" id="dep_child_report_time" name="dep_child_report_time[]"
                                        autocomplete="off" value="${entry.report_time || ''}"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="dep_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Departure' ? 'checked' : ''}
                                            id="dep_child_report_type_${index}" value="Before Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="dep_child_report_type_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="dep_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Departure' ? 'checked' : ''}
                                            id="dep_child_report_time_check_a_${index}" value="After Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="dep_child_report_time_check_a_${index}">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5 no-left-padding">
                                <div class="h-20px"></div>
                                <div class="d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="dep_child_release_time"
                                        name="dep_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px" value="${entry.release_time || ''}">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="arr_child_release_time_check_b_${index}" value="Before Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="arr_child_release_time_check_b_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="dep_child_report_time_check_a_${index}" value="After Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="dep_child_report_time_check_a_${index}">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                        departureChildContainer.appendChild(newChild);
                    });
                }
            }

            // Turnaround Data
            function populateTurnaroundData(data) {
                let turnaroundChildContainer = document.getElementById("turnChildContainer");
                turnaroundChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.turnaround)) {
                    data.child_rows.turnaround.forEach((entry, index) => {
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");
                        newChild.innerHTML = `
                <div class="row mt-3">
                    <div class="col-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                        </svg>
                    </div>
                    <div class="col-11 ps-0">
                        <div class="row">
                            <div class="col-5 no-left-padding">
                                <div class="input-group">
                                    <input type="number" name="turn_child_staff_req[]" autocomplete="off"
                                        class="input rounded w-225px" value="${entry.staff_req || ''}">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                                <br>
                                <div class="d-flex">
                                    <label class="w-125px">Report Time</label>
                                    <input type="number" id="turn_child_report_time" name="turn_child_report_time[]"
                                        autocomplete="off" value="${entry.report_time || ''}"
                                        class="rounded-start rounded-0 h-25px w-lg-65px">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="turn_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="turn_child_report_time_check_b_${index}" value="Before Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="turn_child_report_time_check_b_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="turn_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="turn_child_report_time_check_a_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="turn_child_report_time_check_a_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-5 no-left-padding">
                                <div class="h-20px"></div>
                                <div class="d-flex mt-7">
                                    <label class="w-125px">Release Time</label>
                                    <input type="number" id="arr_release_time"
                                        name="turn_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-65px" value="${entry.release_time || ''}">
                                    <a class="pt-1 darkBlueBtn h-25px w-35px rounded-end fs-7 ps-2 getTimeButton">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 d-flex align-items-center">
                                    <div class="form-check form-check-inline h-20px ms-0 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0"
                                            type="radio" name="turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="turn_child_release_time_check_b_${index}" value="Before Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="turn_child_release_time_check_b_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-1 mt-1 ps-1">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="turn_child_release_time_check_a_${index}" value="After Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="turn_child_release_time_check_a_${index}">After Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                        turnaroundChildContainer.appendChild(newChild);
                    });
                }
            }


            $(document).on('click', '#btnservice_airport', function() {

                let arrchildReportTypes = [];
                let arrchildReleaseTypes = [];

                for (let i = 0; i < $('#arrivalChildContainer').children().length; i++) {
                    // Get the checked radio button values for this row
                    let reportType = $(`input[name="arr_child_report_type_${i}[]"]:checked`).val() || '';
                    let releaseType = $(`input[name="arr_child_release_type_${i}[]"]:checked`).val() || '';

                    // Add values to arrays
                    arrchildReportTypes.push(reportType);
                    arrchildReleaseTypes.push(releaseType);
                }

                let depchildReportTypes = [];
                let depchildReleaseTypes = [];

                for (let i = 0; i < $('#depChildContainer').children().length; i++) {
                    // Get the checked radio button values for this row
                    let reportType = $(`input[name="dep_child_report_type_${i}[]"]:checked`).val() || '';
                    let releaseType = $(`input[name="dep_child_release_type_${i}[]"]:checked`).val() || '';

                    // Add values to arrays
                    depchildReportTypes.push(reportType);
                    depchildReleaseTypes.push(releaseType);
                }

                let turnchildReportTypes = [];
                let turnchildReleaseTypes = [];

                for (let i = 0; i < $('#turnChildContainer').children().length; i++) {
                    // Get the checked radio button values for this row
                    let reportType = $(`input[name="turn_child_report_type_${i}[]"]:checked`).val() || '';
                    let releaseType = $(`input[name="turn_child_release_type_${i}[]"]:checked`).val() || '';

                    // Add values to arrays
                    turnchildReportTypes.push(reportType);
                    turnchildReleaseTypes.push(releaseType);
                }


                $.ajax({
                    url: "{{ route('admin.airline.update', ['id' => ':id']) }}".replace(':id',
                        fetchedId),
                    type: "POST",
                    data: {
                        id: fetchedId,
                        _token: "{{ csrf_token() }}",
                        abbr: $('#abbr').val(),
                        name: $('#name').val(),
                        include_all_stations: $('input[name="include_all_stations"]:checked').val(),

                        arrival_service: $('input[name="arrival_service"]:checked').val(),
                        arr_staff_req: $('input[name="arr_staff_req"]').val(),
                        arr_staff_min: $('input[name="arr_staff_min"]').val(),
                        arr_report_time: $('input[name="arr_report_time"]').val(),
                        arr_report_type: $('input[name="arr_report_type"]:checked').val(),
                        arr_release_time: $('input[name="arr_release_time"]').val(),
                        arr_release_type: $('input[name="arr_release_type"]:checked').val(),

                        // Child Data
                        arr_child_staff_req: $('input[name="arr_child_staff_req[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        arr_child_report_time: $('input[name="arr_child_report_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        arr_child_report_type: arrchildReportTypes,
                        arr_child_release_time: $('input[name="arr_child_release_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        arr_child_release_type: arrchildReleaseTypes,


                        departure_service: $('input[name="departure_service"]:checked').val(),
                        dep_staff_req: $('input[name="dep_staff_req"]').val(),
                        dep_staff_min: $('input[name="dep_staff_min"]').val(),
                        dep_report_time: $('input[name="dep_report_time"]').val(),
                        dep_report_type: $('input[name="dep_report_type"]:checked').val(),
                        dep_release_time: $('input[name="dep_release_time"]').val(),
                        dep_release_type: $('input[name="dep_release_type"]:checked').val(),

                        // dep Child Data
                        dep_child_staff_req: $('input[name="dep_child_staff_req[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        dep_child_report_time: $('input[name="dep_child_report_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        dep_child_report_type: depchildReportTypes,
                        dep_child_release_time: $('input[name="dep_child_release_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        dep_child_release_type: depchildReleaseTypes,

                        turnaround_service: $('input[name="turnaround_service"]:checked').val(),
                        turn_staff_req: $('input[name="turn_staff_req"]').val(),
                        turn_staff_min: $('input[name="turn_staff_min"]').val(),
                        turn_report_time: $('input[name="turn_report_time"]').val(),
                        turn_report_type: $('input[name="turn_report_type"]:checked').val(),
                        turn_release_time: $('input[name="turn_release_time"]').val(),
                        turn_release_type: $('input[name="turn_release_type"]:checked').val(),

                        // Turn Child Data
                        turn_child_staff_req: $('input[name="turn_child_staff_req[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        turn_child_report_time: $('input[name="turn_child_report_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        turn_child_report_type: turnchildReportTypes,
                        turn_child_release_time: $('input[name="turn_child_release_time[]"]').map(
                            function() {
                                return $(this).val();
                            }).get(),
                        turn_child_release_type: turnchildReleaseTypes,


                        effective_from: $('#effective_from').val(),
                        effective_to: $('#effective_to').val(),
                        id: fetchedId,
                    },
                    success: function(response) {
                        if (response.success) {
                            $("#editservicesSla").modal("hide");
                            $('#flash-message-container').html(response.flasher);
                            Slatables.ajax.reload();
                            var $section = $('#airport-filter');
                            $section.load(window.location.href + ' #airport-filter > *');

                        } else {
                            $('#flash-message-container').html(response.flasher ||
                                '<div class="error">An error occurred.</div>');
                        }
                    },

                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                        alert(
                            'An error occurred while updating data. Please check the console for more details.'
                        );
                    }
                });
            });

            $(document).on('click', '#addServicesToAirport', function() {
                $("#addServicesToAirportModal").modal('show');
                $('#addServicesToAirportModal [data-control="select2"]').select2({
                    dropdownParent: "#addServicesToAirportForm"
                });
            });

            $('#addServicesBtn').click(function() {
                var airportIds = $('#airportIds').val();
                var serviceIds = $('#service_id').val();
                var effectiveDate = $('input[type="text"][name="effective_from"]').val();
                var discontinuationDate = $('input[type="text"][name="effective_to"]').val();

                var csrfToken = "{{ csrf_token() }}";
                var data = {
                    _token: csrfToken,
                    airport_ids: airportIds,
                    service_ids: serviceIds,
                    effective_from: effectiveDate,
                    effective_to: discontinuationDate,
                    airline_id: airlineId
                };
                if (!airportIds || !serviceIds) {
                    alert("Please fill in all required fields.");
                    return;
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.airline.addSla') }}",
                    data: data,

                    success: function(response) {
                        if (response.success) {
                            $('#flash-message-container').html(response.flasher);
                            clearFormFields();
                            $("#addServicesToAirportModal").modal('hide');
                            $("#addServicesToAirportForm")[0].reset();
                            Slatables.ajax.reload();
                            var $section = $('#airport-filter');
                            $section.load(window.location.href + ' #airport-filter > *');
                        }
                    },
                    error: function(xhr, status, error) {
                        $('#flash-message-container').html(response.flasher ||
                            '<div class="error">An error occurred.</div>');
                    }
                })
            });

            function clearFormFields() {
                $('.multiselect').val(null);
                // $('.multiselect').val(null).trigger('change');
                $('input[type="text"][name="effective_from"]').val('');
                $('input[type="text"][name="effective_to"]').val('');
            }


            $('#kt_table_handling_airline_sla').on('click', '.deleteBtn-sla', function (e) {
                e.preventDefault();

                const deleteUrl = $(this).data('url'); // ✅ Correct route here
                const rowData = Slatables.row($(this).closest('tr')).data();
                const rowId = rowData.id;

                const isParent = rowData.is_parent === true;
                const deleteType = isParent ? 'parent' : 'child';

                const confirmMessage = isParent
                    ? 'Are you sure you want to delete this record?'
                    : 'Are you sure you want to delete this record?';

                if (confirm(confirmMessage)) {
                    axios.delete(deleteUrl, {
                        data: {
                            delete_type: deleteType,
                            row_id: rowId
                        }
                    })
                        .then(response => {
                            if (response.data.success) {
                                $('#flash-message-container').html(response.data.flasher);
                                Slatables.ajax.reload();
                            } else {
                                alert("Deletion failed.");
                            }
                        })
                        .catch(error => {
                            console.error(error);
                            alert("An error occurred during deletion.");
                        });
                }
            });



            // When Click On Service Setting
            $(document).on('click', '.serviceSetting', function() {


                let serviceName = $(".service_name").text().trim();
                $("#serviceSettingTitle").text(serviceName);

                var serviceType = "";
                if ($(this).hasClass("arrival")) {
                    serviceType = "arrival";
                } else if ($(this).hasClass("departure")) {
                    serviceType = "departure";
                } else if ($(this).hasClass("turnaround")) {
                    serviceType = "turnaround";
                }

                $("#current_service_type").val(serviceType);
                $(".service-settings").addClass('d-none');

                if (serviceType === "departure") {
                    $(".departure-settings").removeClass('d-none');
                } else if (serviceType === "arrival") {
                    $(".arrival-settings").removeClass('d-none');
                } else if (serviceType === "turnaround") {
                    $(".turnaround-settings").removeClass('d-none');
                }

                var airline_sla_service_id = $(this).attr('airline_sla_service_id');
                var airline_sla_service_type = $(this).attr('airline_sla_service_type');



                resetFields();

                if (airline_sla_service_type != 'Default') {
                    $.ajax({
                        url: "{{ route('admin.airline.sla-service.editConfig') }}",
                        type: "GET",
                        data: {
                            airline_sla_service_id: airline_sla_service_id
                        },
                        success: function(response) {
                            $("#editservicesSla").modal("hide");



                            $("#update_service").val('update');

                            $('input[name="body_type"]').prop('checked', false);
                            $('input[name="type"]').prop('checked', false);
                            $('input[name="type"][value="' + response.slaService.type + '"]')
                                .prop('checked', true);

                            if (response.slaService.has_child === 1) {
                                populateAircraftChild(response.slaService, serviceType);
                                populateWideBodyChild(response.slaService, serviceType);
                                populateNarrowBodyChild(response.slaService, serviceType);
                                populateBookedLoadChild(response.slaService, serviceType);
                            }
                            if (response.airlineSlaServiceConfigs && response
                                .airlineSlaServiceConfigs.length > 0) {
                                let bodyType = response.airlineSlaServiceConfigs[0]
                                    .body_type; // Access first object
                                let configType = response.airlineSlaServiceConfigs[0].type;

                                if (bodyType) {
                                    $('input[name="body_type"][value="' + bodyType + '"]').prop(
                                        'checked', true);
                                }
                                if (bodyType == "Wide Body") {
                                    function updateWideBodyFields(data, type) {
                                        $('input[name="wb_staff_require"]').val(data.staff_req);
                                        $('input[name="wb_staff_minimum"]').val(data.staff_min);
                                        $('input[name="wb_report_time"]').val(data.report_time);
                                        $('input[name="wb_' + type + '_report_type"][value="' +
                                            data.report_type + '"]').prop("checked", true);
                                        $('input[name="wd_release_time"]').val(data
                                            .release_time);
                                        $('input[name="wb_' + type + '_release_type"][value="' +
                                            data.release_type + '"]').prop("checked", true);
                                    }


                                    const slaService = response.slaService;

                                    if (slaService.arrival_service == 1) {
                                        updateWideBodyFields({
                                            staff_req: slaService.arr_staff_req,
                                            staff_min: slaService.arr_staff_min,
                                            report_time: slaService.arr_report_time,
                                            report_type: slaService.arr_report_type,
                                            release_time: slaService.arr_release_time,
                                            release_type: slaService.arr_release_type
                                        }, "arr");
                                    }

                                    if (slaService.departure_service == 1) {
                                        updateWideBodyFields({
                                            staff_req: slaService.dep_staff_req,
                                            staff_min: slaService.dep_staff_min,
                                            report_time: slaService.dep_report_time,
                                            report_type: slaService.dep_report_type,
                                            release_time: slaService.dep_release_time,
                                            release_type: slaService.dep_release_type
                                        }, "dep");
                                    }

                                    if (slaService.turnaround_service == 1) {
                                        updateWideBodyFields({
                                            staff_req: slaService.turn_staff_req,
                                            staff_min: slaService.turn_staff_min,
                                            report_time: slaService.turn_report_time,
                                            report_type: slaService.turn_report_type,
                                            release_time: slaService.turn_release_time,
                                            release_type: slaService.turn_release_type
                                        }, "turn");
                                    }

                                }

                                if (bodyType == "Narrow Body") {

                                    function updateNarrowBodyFields(data, type) {
                                        $('input[name="nb_staff_require"]').val(data.staff_req);
                                        $('input[name="nb_staff_minimum"]').val(data.staff_min);
                                        $('input[name="nb_report_time"]').val(data.report_time);
                                        $('input[name="nb_' + type + '_report_type"][value="' +
                                            data.report_type + '"]').prop("checked", true);
                                        $('input[name="nb_release_time"]').val(data
                                            .release_time);
                                        $('input[name="nb_' + type + '_release_type"][value="' +
                                            data.release_type + '"]').prop("checked", true);
                                    }

                                    const slaService = response.slaService;

                                    if (slaService.arrival_service == 1) {
                                        updateNarrowBodyFields({
                                            staff_req: slaService.arr_staff_req,
                                            staff_min: slaService.arr_staff_min,
                                            report_time: slaService.arr_report_time,
                                            report_type: slaService.arr_report_type,
                                            release_time: slaService.arr_release_time,
                                            release_type: slaService.arr_release_type
                                        }, "arr");
                                    }

                                    if (slaService.departure_service == 1) {
                                        updateNarrowBodyFields({
                                            staff_req: slaService.dep_staff_req,
                                            staff_min: slaService.dep_staff_min,
                                            report_time: slaService.dep_report_time,
                                            report_type: slaService.dep_report_type,
                                            release_time: slaService.dep_release_time,
                                            release_type: slaService.dep_release_type
                                        }, "dep");
                                    }

                                    if (slaService.turnaround_service == 1) {
                                        updateNarrowBodyFields({
                                            staff_req: slaService.turn_staff_req,
                                            staff_min: slaService.turn_staff_min,
                                            report_time: slaService.turn_report_time,
                                            report_type: slaService.turn_report_type,
                                            release_time: slaService.turn_release_time,
                                            release_type: slaService.turn_release_type
                                        }, "turn");
                                    }

                                }

                                if (configType === "Booked Load") {
                                    // Set Passengers
                                    $('input[name="passengers[]"]').val(response
                                        .airlineSlaServiceConfigs[0].passengers);

                                    // Define a helper function to update fields
                                    function updateBookedLoadFields(service, type) {
                                        $('input[name="book_staff_req[]"]').val(service
                                            .staff_req);
                                        $('input[name="book_staff_minimum[]"]').val(service
                                            .staff_min);
                                        $('input[name="book_report_time[]"]').val(service
                                            .report_time);
                                        $('input[name="book_report_type[]"][value="' + service
                                            .report_type + '"]').prop('checked', true);
                                        $('input[name="book_' + type +
                                            '_report_type[]"][value="' + service
                                            .release_type + '"]').prop("checked", true);
                                        $('input[name="book_release_time[]"]').val(service
                                            .release_time);
                                        $('input[name="book_' + type +
                                            '_release_type[]"][value="' + service
                                            .release_type + '"]').prop("checked", true);
                                        // $('input[name="book_release_type[]"][value="' + service
                                        //     .release_type + '"]').prop('checked', true);
                                    }



                                    // Check for each service type and apply values
                                    const slaService = response.slaService;

                                    if (slaService.arrival_service == 1) {
                                        updateBookedLoadFields({
                                            staff_req: slaService.arr_staff_req,
                                            staff_min: slaService.arr_staff_min,
                                            report_time: slaService.arr_report_time,
                                            report_type: slaService.arr_report_type,
                                            release_time: slaService.arr_release_time,
                                            release_type: slaService.arr_release_type
                                        }, "arr");
                                    }

                                    if (slaService.departure_service == 1) {
                                        updateBookedLoadFields({
                                            staff_req: slaService.dep_staff_req,
                                            staff_min: slaService.dep_staff_min,
                                            report_time: slaService.dep_report_time,
                                            report_type: slaService.dep_report_type,
                                            release_time: slaService.dep_release_time,
                                            release_type: slaService.dep_release_type
                                        }, "dep");
                                    }

                                    if (slaService.turnaround_service == 1) {
                                        updateBookedLoadFields({
                                            staff_req: slaService.turn_staff_req,
                                            staff_min: slaService.turn_staff_min,
                                            report_time: slaService.turn_report_time,
                                            report_type: slaService.turn_report_type,
                                            release_time: slaService.turn_release_time,
                                            release_type: slaService.turn_release_type
                                        }, "turn");
                                    }

                                }

                                if (configType === "A/C Type") {
                                    let selectedAircraftTypes = response
                                        .airlineSlaServiceConfigs.map(config => config
                                            .aircraft_type_id);
                                    // Set aircraft_type_id in the select field
                                    $('.aircraft_type_data').val(selectedAircraftTypes).trigger(
                                        'change');

                                    function updateAircraftFields(data, type) {
                                        $('input[name="aircraft_staff_req[]"]').val(data
                                            .staff_req);
                                        $('input[name="aircraft_staff_minimum[]"]').val(data
                                            .staff_min);
                                        $('input[name="aircraft_report_time[]"]').val(data
                                            .report_time);
                                        $('input[name="aircraft_' + type +
                                            '_report_type[]"][value="' + data.report_type +
                                            '"]').prop("checked", true);
                                        $('input[name="aircraft_release_time[]"]').val(data
                                            .release_time);
                                        $('input[name="aircraft_' + type +
                                            '_release_type[]"][value="' + data
                                            .release_type + '"]').prop("checked", true);
                                    }

                                    // Check for each service type and apply values
                                    const slaService = response.slaService;

                                    if (slaService.arrival_service == 1) {
                                        updateAircraftFields({
                                            staff_req: slaService.arr_staff_req,
                                            staff_min: slaService.arr_staff_min,
                                            report_time: slaService.arr_report_time,
                                            report_type: slaService.arr_report_type,
                                            release_time: slaService.arr_release_time,
                                            release_type: slaService.arr_release_type
                                        }, "arr");
                                    }

                                    if (slaService.departure_service == 1) {
                                        updateAircraftFields({
                                            staff_req: slaService.dep_staff_req,
                                            staff_min: slaService.dep_staff_min,
                                            report_time: slaService.dep_report_time,
                                            report_type: slaService.dep_report_type,
                                            release_time: slaService.dep_release_time,
                                            release_type: slaService.dep_release_type
                                        }, "dep");
                                    }

                                    if (slaService.turnaround_service == 1) {
                                        updateAircraftFields({
                                            staff_req: slaService.turn_staff_req,
                                            staff_min: slaService.turn_staff_min,
                                            report_time: slaService.turn_report_time,
                                            report_type: slaService.turn_report_type,
                                            release_time: slaService.turn_release_time,
                                            release_type: slaService.turn_release_type
                                        }, "turn");
                                    }

                                }

                            }
                            $("#airline_sla_service_id").val(airline_sla_service_id);
                            $("#serviceSettingModal").modal('show');

                        }
                    });
                } else {
                    $('#serviceSettingForm')[0].reset();

                    $(".aircraftChildContainer, #wideBodyChildContainer, #narrowBodyChildContainer, .bookedLoadChildContainer")
                        .html('');

                    // resetFields();
                    $("#editservicesSla").modal("hide");
                    $("#airline_sla_service_id").val(airline_sla_service_id);
                    $("#serviceSettingModal").modal("show");
                }
            });

            function resetFields() {
                // $('.aircraft_type_data').val(null);
                $('.aircraft_type_data').val(null).trigger('change');
                $('#update_service').val('');
                // $("input[type='text'], input[type='number']").val("");
                $("input[type='radio']").prop("checked", false);
            }

            // Aircraft Child
            function populateAircraftChild(data, currentServiceType) {
                let aircraftChildContainer = document.querySelector(
                    '.aircraftChildContainer[data-air-parent-id="parent-0"]');


                aircraftChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.Aircraft)) {
                    data.child_rows.Aircraft.forEach((entry, index) => {
                        let childCount = aircraftChildContainer.querySelectorAll('.aircraftChildRow')
                            .length;
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");

                        // Hardcoded parentId
                        let parentId = "parent-0";

                        newChild.innerHTML = `
                            <input type="hidden" name="aircraft_child_parent_ids[]" value="${parentId}">
                            <div class="row ps-5 aircraftChildRow">
                                <div class="col-1 w-45px">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="h-25px">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                                    </svg>
                                </div>
                                <div class="col-lg-1 mt-3 w-115px pe-0">
                                    <div class="input-group">
                                        <input type="number" min="0" name="aircraft_child_staff_required[]" autocomplete="off"
                                            class="input rounded h-25px" value="${entry.staff_req || ''}">
                                        <label class="user-label h-1px">Staff Required</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                                    <div class=" d-flex">
                                        <label class="w-130px">Report Time</label>
                                        <input type="number" min="0" name="aircraft_child_report_time[]" id="aircraft_child_report_time" value="${entry.report_time || ''}"
                                            autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px" >
                                        <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="optionss mt-2 align-items-center aircraft-child-report-container arrival-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio"
                                                type="radio" name="aircraft_child_report_type_${index}[]"
                                                ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                                id="aircraft_child_report_typeaad_${index}" value="Before Arrival">
                                            <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                for="aircraft_child_report_typeaad_${index}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1 aircraft-report-radio"
                                            type="radio" name="aircraft_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="aircraft_child_report_typeaawf_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="aircraft_child_report_typeaawf_${index}">After Arrival</label>
                                        </div>
                                    </div>

                                    <div class="optionss mt-2 align-items-center aircraft-child-report-container departure-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio"
                                                type="radio" name="aircraft_child_report_type_${index}[]"
                                                ${entry.report_type === 'Before Departure' ? 'checked' : ''}
                                                id="aircraft_child_report_typeaad_${index}" value="Before Departure">
                                            <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                for="aircraft_child_report_typeaad_${index}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1 aircraft-report-radio"
                                            type="radio" name="aircraft_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Departure' ? 'checked' : ''}
                                            id="aircraft_child_report_typeaawf_${index}" value="After Departure">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="aircraft_child_report_typeaawf_${index}">After Departure</label>
                                        </div>
                                    </div>

                                    <div class="optionss mt-2 align-items-center aircraft-child-report-container turnaround-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-report-radio"
                                                type="radio" name="aircraft_child_report_type_${index}[]"
                                                ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                                id="aircraft_child_report_typeaad_${index}" value="Before Arrival">
                                            <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                                for="aircraft_child_report_typeaad_${index}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1 aircraft-report-radio"
                                            type="radio" name="aircraft_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="aircraft_child_report_typeaawf_${index}" value="After Arrival">
                                        <label class="form-check-label serviceLabel bg-transparent w-100px text-nowrap"
                                            for="aircraft_child_report_typeaawf_${index}">After Arrival</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                                    <div class=" d-flex">
                                        <label class="w-130px">Release Time</label>
                                        <input type="number" min="0" name="aircraft_child_release_time[]" id="aircraft_child_release_time" value="${entry.release_time || ''}"
                                            autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                        <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="optionss mt-2 align-items-center aircraft-child-release-container arrival-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_arr_child_release_type_${index}[]"
                                                ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                                id="aircraft_child_release_time_check_bad_${parentId}_${childCount}" value="Before Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="aircraft_child_release_time_check_bad_${parentId}_${childCount}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_arr_child_release_type_${index}[]"
                                                    ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                                id="aircraft_child_release_time_checkaa_${parentId}_${childCount}" value="After Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="aircraft_child_release_time_checkaa_${parentId}_${childCount}">After Arrival</label>
                                        </div>
                                    </div>

                                     <div class="optionss mt-2 align-items-center aircraft-child-release-container departure-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_dep_child_release_type_${index}[]"
                                                ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                                id="aircraft_child_release_time_check_bad_${parentId}_${childCount}" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="aircraft_child_release_time_check_bad_${parentId}_${childCount}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_dep_child_release_type_${index}[]"
                                                    ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                                id="aircraft_child_release_time_checkaa_${parentId}_${childCount}" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="aircraft_child_release_time_checkaa_${parentId}_${childCount}">After Departure</label>
                                        </div>
                                    </div>

                                    <div class="optionss mt-2 align-items-center aircraft-child-release-container turnaround-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_turn_child_release_type_${index}[]"
                                                ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                                id="aircraft_child_release_time_check_bad_${parentId}_${childCount}" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="aircraft_child_release_time_check_bad_${parentId}_${childCount}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 aircraft-release-radio" type="radio"
                                                name="aircraft_turn_child_release_type_${index}[]"
                                                    ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                                id="aircraft_child_release_time_checkaa_${parentId}_${childCount}" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="aircraft_child_release_time_checkaa_${parentId}_${childCount}">After Departure</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 mt-1">
                                    <div class=" px-0 d-flex align-items-center h-40px">

                                        <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoadChildBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <hr class="mt-4">
                            </div>
                        `;

                        aircraftChildContainer.appendChild(newChild);

                        if (currentServiceType === "departure") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".departure-settings").removeClass('d-none');
                        } else if (currentServiceType === "arrival") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".arrival-settings").removeClass('d-none');
                        } else if (currentServiceType === "turnaround") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".turnaround-settings").removeClass('d-none');
                        }

                    });
                }
            }

            // Wide Body Child
            function populateWideBodyChild(data, currentServiceType) {
                let wideBodyChildContainer = document.getElementById("wideBodyChildContainer");
                wideBodyChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.wide_body)) {
                    data.child_rows.wide_body.forEach((entry, index) => {
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");
                        newChild.innerHTML = `

                            <div class="row ps-5">
                                <div class="col-1 w-45px">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="h-25px">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                                    </svg>
                                </div>
                                <div class="col-lg-1 mt-3 w-115px pe-0">
                                    <div class="input-group">
                                       <input type="number" name="wd_child_staff_required[]" autocomplete="off"
                                        class="input rounded" value="${entry.staff_req || ''}">
                                        <label class="user-label h-1px">Staff Required</label>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                                    <div class=" d-flex">
                                        <label class="w-130px">Report Time</label>
                                         <input type="number" id="wd_child_report_time" name="wd_child_report_time[]"
                                            autocomplete="off" value="${entry.report_time || ''}"
                                            class="rounded-start rounded-0 h-25px w-lg-55px">
                                        <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="optionss mt-2 align-items-center wide-report-container arrival-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio"
                                            type="radio" name="wd_arr_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="wd_arr_child_report_type_${index}" value="Before Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_arr_child_report_type_${index}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0 wide-report-radio">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1"
                                            type="radio" name="wd_arr_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="wd_arr_child_report_type_a_${index}" value="After Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_arr_child_report_type_a_${index}">After Arrival</label>
                                        </div>
                                    </div>
                                    <div class="optionss mt-2 align-items-center wide-report-container departure-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio"
                                            type="radio" name="wd_dep_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Departure' ? 'checked' : ''}
                                            id="wd_dep_child_report_type_${index}" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_dep_child_report_type_${index}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1 wide-report-radio"
                                            type="radio" name="wd_dep_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Departure' ? 'checked' : ''}
                                            id="wd_dep_child_report_type_a_${index}" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_dep_child_report_type_a_${index}">After Departure</label>
                                        </div>
                                    </div>
                                    <div class="optionss mt-2 align-items-center wide-report-container turnaround-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-report-radio"
                                            type="radio" name="wd_turn_child_report_type_${index}[]"
                                            ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="wd_turn_child_report_type_${index}" value="Before Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_turn_child_report_type_${index}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                            <input class="h-15px w-15px form-check-input serviceCheck ms-1 wide-report-radio"
                                            type="radio" name="wd_turn_child_report_type_${index}[]"
                                            ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="wd_turn_child_report_type_a_${index}" value="After Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_turn_child_report_type_a_${index}">After Arrival</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                                    <div class=" d-flex">
                                        <label class="w-130px">Release Time</label>
                                         <input type="number" id="wd_child_release_time"
                                            name="wd_child_release_time[]" autocomplete="off"
                                            class="rounded-start rounded-0 h-25px w-lg-55px" value="${entry.release_time || ''}">
                                        <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="optionss mt-2 align-items-center wide-release-container arrival-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                           <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio"
                                            type="radio" name="wd_arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                            id="wd_child_release_type_ac_${index}" value="Before Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_child_release_type_ac_${index}">Before Arrival</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                             <input class="h-15px w-15px form-check-input serviceCheck ms-1 wide-release-radio"
                                            type="radio" name="wd_arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                            id="wd_child_release_type_d${index}" value="After Arrival">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_child_release_type_d${index}">After Arrival</label>
                                        </div>
                                    </div>

                                     <div class="optionss mt-2 align-items-center wide-release-container departure-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                           <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio"
                                            type="radio" name="wd_dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="wd_child_release_type_ac_${index}" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_child_release_type_ac_${index}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                             <input class="h-15px w-15px form-check-input serviceCheck ms-1 wide-release-radio"
                                            type="radio" name="wd_dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="wd_child_release_type_d${index}" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_child_release_type_d${index}">After Departure</label>
                                        </div>
                                    </div>

                                     <div class="optionss mt-2 align-items-center wide-release-container turnaround-settings service-settings text-nowrap">
                                        <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                           <input class="h-15px w-15px form-check-input serviceCheck ms-0 wide-release-radio"
                                            type="radio" name="wd_turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="wd_child_release_type_ac_${index}" value="Before Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                for="wd_child_release_type_ac_${index}">Before Departure</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                             <input class="h-15px w-15px form-check-input serviceCheck ms-1 wide-release-radio"
                                            type="radio" name="wd_turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="wd_child_release_type_d${index}" value="After Departure">
                                            <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                for="wd_child_release_type_d${index}">After Departure</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-2 col-sm-6 mt-1">
                                    <div class=" px-0 d-flex align-items-center h-40px">
                                        <button type="button" class="button  px-2  border-0 bg-transparent addMoreWideBodyBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent px-0 removeWideBodyBtn">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <hr class="mt-4">
                         </div>
                        `;

                        wideBodyChildContainer.appendChild(newChild);

                        if (currentServiceType === "departure") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".departure-settings").removeClass('d-none');
                        } else if (currentServiceType === "arrival") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".arrival-settings").removeClass('d-none');
                        } else if (currentServiceType === "turnaround") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".turnaround-settings").removeClass('d-none');
                        }
                    });
                }
            }

            // Narrow Body Child
            function populateNarrowBodyChild(data, currentServiceType) {
                let narrowBodyChildContainer = document.getElementById("narrowBodyChildContainer");
                narrowBodyChildContainer.innerHTML = '';

                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.narrow_body)) {
                    data.child_rows.narrow_body.forEach((entry, index) => {
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");
                        newChild.innerHTML = `
                         <div class="row ps-5">
                            <div class="col-1 w-45px">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="h-25px">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                                </svg>
                            </div>
                            <div class="col-lg-1 mt-3 w-115px pe-0">
                                <div class="input-group">
                                    <input type="number" min="0" name="nb_child_staff_require[]" autocomplete="off"
                                        class="input rounded h-25px" value="${entry.staff_req || ''}">
                                    <label class="user-label h-1px">Staff Required</label>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                                <div class=" d-flex">
                                    <label class="w-130px">Report Time</label>
                                     <input type="number" id="nb_child_report_time" name="nb_child_report_time[]"
                                        autocomplete="off" value="${entry.report_time || ''}"
                                        class="rounded-start rounded-0 h-25px w-lg-55px">
                                    <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 align-items-center narrow-report-container arrival-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="narrow_arr_child_report_type_${index}[]" ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="nb_child_report_typeaa_${index}" value="Before Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_child_report_typeaa_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="narrow_arr_child_report_type_${index}[]"
                                             ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="nb_child_report_typeaaw_${index}" value="After Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_child_report_typeaaw_${index}">After Arrival</label>
                                    </div>
                                </div>

                                <div class="optionss mt-2 align-items-center narrow-report-container departure-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-7 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="narrow_dep_child_report_type_${index}[]" ${entry.report_type === 'Before Departure' ? 'checked' : ''}
                                            id="nb_child_report_typeaa_${index}" value="Before Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_child_report_typeaa_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="narrow_dep_child_report_type_${index}[]"
                                             ${entry.report_type === 'After Departure' ? 'checked' : ''}
                                            id="nb_child_report_typeaaw_${index}" value="After Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_child_report_typeaaw_${index}">After Departure</label>
                                    </div>
                                </div>

                                <div class="optionss mt-2 align-items-center narrow-report-container turnaround-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="nb_child_report_type_${index}[]" ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                            id="nb_child_report_typeaa_${index}" value="Before Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_child_report_typeaa_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-report-radio" type="radio"
                                            name="nb_child_report_type_${index}[]"
                                             ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                            id="nb_child_report_typeaaw_${index}" value="After Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_child_report_typeaaw_${index}">After Arrival</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                                <div class=" d-flex">
                                    <label class="w-130px">Release Time</label>
                                    <input type="number" id="nb_child_release_time"
                                        name="nb_child_release_time[]" autocomplete="off"
                                        class="rounded-start rounded-0 h-25px w-lg-55px" value="${entry.release_time || ''}">
                                    <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </a>
                                </div>
                                <div class="optionss mt-2 align-items-center narrow-release-container arrival-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                            id="nb_child_release_typeas_${index}" value="Before Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_child_release_typeas_${index}">Before Arrival</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_arr_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                            id="nb_arr_child_release_typeass_${index}" value="After Arrival">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_arr_child_release_typeass_${index}">After Arrival</label>
                                    </div>
                                </div>

                                <div class="optionss mt-2 align-items-center narrow-release-container departure-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="nb_dep_child_release_typeas_${index}" value="Before Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_dep_child_release_typeas_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_dep_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="nb_dep_child_release_typeass_${index}" value="After Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_dep_child_release_typeass_${index}">After Departure</label>
                                    </div>
                                </div>

                                <div class="optionss mt-2 align-items-center narrow-release-container turnaround-settings service-settings text-nowrap">
                                    <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                            id="nb_turn_child_release_typeas_${index}" value="Before Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                            for="nb_turn_child_release_typeas_${index}">Before Departure</label>
                                    </div>
                                    <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                        <input class="h-15px w-15px form-check-input serviceCheck ms-0 narrow-release-radio" type="radio"
                                            name="nb_turn_child_release_type_${index}[]"
                                            ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                            id="nb_turn_child_release_typeass_${index}" value="After Departure">
                                        <label class="form-check-label bg-transparent serviceLabel w-75px"
                                            for="nb_turn_child_release_typeass_${index}">After Departure</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6 mt-1">
                                <div class=" px-0 d-flex align-items-center h-40px">
                                    <button type="button" class="button  px-2  border-0 bg-transparent addMoreNarrowBodyBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                            <path
                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </button>
                                    <button type="button" class="button border-0 bg-transparent px-0 removeNarrowBodyBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </div>
                        </div>
                        <hr class="mt-4">
                    </div>
            `;

                        narrowBodyChildContainer.appendChild(newChild);

                        if (currentServiceType === "departure") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".departure-settings").removeClass('d-none');
                        } else if (currentServiceType === "arrival") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".arrival-settings").removeClass('d-none');
                        } else if (currentServiceType === "turnaround") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".turnaround-settings").removeClass('d-none');
                        }
                    });
                }
            }

            // Booked Load Child
            function populateBookedLoadChild(data, currentServiceType) {
                let bookedLoadChildContainer = document.querySelector(
                    '.bookedLoadChildContainer[data-parent-id="parent_0"]');

                bookedLoadChildContainer.innerHTML = '';
                if (data.has_child === 1 && data.child_rows && Array.isArray(data.child_rows.booked_load)) {
                    data.child_rows.booked_load.forEach((entry, index) => {
                        let childCount = aircraftChildContainer.querySelectorAll('.aircraftChildRow')
                            .length;
                        let newChild = document.createElement("div");
                        // newChild.classList.add("row", "mt-3");

                        let parentId = "parent_0";

                        newChild.innerHTML = `
                                <input type="hidden" name="book_child_parent_ids[]" value="${parentId}">
                                <div class="row ps-5 bookedLoadChildRow">
                                    <div class="col-1 w-45px">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.49 12 3.75 3.75m0 0-3.75 3.75m3.75-3.75H3.74V4.499" />
                                        </svg>
                                    </div>
                                    <div class="col-lg-1 mt-3 w-115px pe-0">
                                        <div class="input-group">
                                            <input type="number" min="0" name="book_child_staff_required[]" autocomplete="off"
                                                class="input rounded h-25px" value="${entry.staff_req || ''}">
                                            <label class="user-label h-1px">Staff Required</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 mt-3 ps-10">
                                        <div class=" d-flex">
                                            <label class="w-130px">Report Time</label>
                                            <input type="number" min="0" name="book_child_report_time[]" id="" value="${entry.report_time || ''}"
                                                autocomplete="off" class="input rounded h-25px">
                                            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 align-items-center book-child-report-container arrival-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                                    id="book_child_report_typef_${parentId}_${childCount}" value="Before Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_report_typef_${parentId}_${childCount}">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                                    id="book_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                            </div>
                                        </div>

                                        <div class="optionss mt-2 align-items-center book-child-report-container departure-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'Before Departure' ? 'checked' : ''}
                                                    id="book_child_report_typef_${parentId}_${childCount}" value="Before Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_report_typef_${parentId}_${childCount}">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'After Departure' ? 'checked' : ''}
                                                    id="book_child_report_typea_${parentId}_${childCount}" value="After Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_report_typea_${parentId}_${childCount}">After Departure</label>
                                            </div>
                                        </div>

                                        <div class="optionss mt-2 align-items-center book-child-report-container turnaround-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'Before Arrival' ? 'checked' : ''}
                                                    id="book_child_report_typef_${parentId}_${childCount}" value="Before Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_report_typef_${parentId}_${childCount}">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-report-radio" type="radio"
                                                    name="book_child_report_type_${index}[]"
                                                    ${entry.report_type === 'After Arrival' ? 'checked' : ''}
                                                    id="book_child_report_typea_${parentId}_${childCount}" value="After Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_report_typea_${parentId}_${childCount}">After Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 mt-3 ms-n6">
                                        <div class=" d-flex">
                                            <label class="w-130px">Release Time</label>
                                            <input type="number" min="0" name="book_child_release_time[]" id="" value="${entry.release_time || ''}"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-55px">
                                            <a class=" pt-1 darkBlueBtn h-25px w-30px rounded-end fs-7 ps-1 getTimeButton ">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px ">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div class="optionss mt-2 align-items-center book-child-release-container arrival-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-12 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_arr_child_release_type_${index}[]"
                                                    ${entry.release_type === 'Before Arrival' ? 'checked' : ''}
                                                    id="book_child_release_time_check_bc_${parentId}_${childCount}" value="Before Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_release_time_check_bc_${parentId}_${childCount}">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_arr_child_release_type_${index}[]"
                                                         ${entry.release_type === 'After Arrival' ? 'checked' : ''}
                                                        id="book_child_release_time_checkac_${parentId}_${childCount}" value="After Arrival">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_release_time_checkac_${parentId}_${childCount}">After Arrival</label>
                                            </div>
                                        </div>

                                        <div class="optionss mt-2 align-items-center book-child-release-container  departure-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_dep_child_release_type_${index}[]"
                                                    ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                                    id="book_child_release_time_check_bc_${parentId}_${childCount}" value="Before Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_release_time_check_bc_${parentId}_${childCount}">Before Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_dep_child_release_type_${index}[]"
                                                         ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                                        id="book_child_release_time_checkac_${parentId}_${childCount}" value="After Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_release_time_checkac_${parentId}_${childCount}">After Departure</label>
                                            </div>
                                        </div>

                                        <div class="optionss mt-2 align-items-center book-child-release-container turnaround-settings service-settings text-nowrap">
                                            <div class="form-check form-check-inline h-20px ms-0 me-5 mt-2 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_turn_child_release_type_${index}[]"
                                                    ${entry.release_type === 'Before Departure' ? 'checked' : ''}
                                                    id="book_child_release_time_check_bc_${parentId}_${childCount}" value="Before Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px text-nowrap"
                                                    for="book_child_release_time_check_bc_${parentId}_${childCount}">Before Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-0 mt-1 ps-0">
                                                <input class="h-15px w-15px form-check-input serviceCheck ms-0 book-release-radio" type="radio"
                                                    name="book_turn_child_release_type_${index}[]"
                                                         ${entry.release_type === 'After Departure' ? 'checked' : ''}
                                                        id="book_child_release_time_checkac_${parentId}_${childCount}" value="After Departure">
                                                <label class="form-check-label bg-transparent serviceLabel w-75px"
                                                    for="book_child_release_time_checkac_${parentId}_${childCount}">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-sm-6 mt-1">
                                        <div class=" px-0 d-flex align-items-center h-40px">
                                            <button type="button" class="button  px-2  border-0 bg-transparent addMoreBookedLoadChildBtn">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoadChildBtn">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-4">
                                </div>

                         `;

                        bookedLoadChildContainer.appendChild(newChild);

                        if (currentServiceType === "departure") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".departure-settings").removeClass('d-none');
                        } else if (currentServiceType === "arrival") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".arrival-settings").removeClass('d-none');
                        } else if (currentServiceType === "turnaround") {
                            $(newChild).find(".service-settings").addClass('d-none');
                            $(newChild).find(".turnaround-settings").removeClass('d-none');
                        }
                    });
                }
            }

            $('.aircraft_type_id').select2({
                placeholder: "Select A/C Type",
                allowClear: true,
                dropdownAutoWidth: true
            });

            $('.aircraft_type_id').on('change', function() {
                const $select = $(this);
                const selectedValues = $select.val() || [];

                if (selectedValues.includes("select-all")) {
                    $select.find('option').prop('selected', true);
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false);
                }

                $select.trigger('change.select2');
            });

            $('.aircraft_type_id').on('change', function() {
                const $select = $(this);
                const allOptions = $select.find('option:not([value="select-all"])');
                const selectedOptions = $select.find('option:not([value="select-all"]):selected').length;
                const allSelected = selectedOptions === allOptions.length;

                if (allSelected) {
                    $select.find('option[value="select-all"]').prop('selected', true).text("Select All");
                } else {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);

                if (anyOptionUnselected) {
                    $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                }

                if (selectedOptions > 0) {
                    $select.next('span.select2').find('ul').html(
                        `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                    );
                } else {
                    $select.next('span.select2').find('ul').html('');
                }
            });

            $(document).on('submit', '#serviceSettingForm', function(e) {
                console.log('as');
                e.preventDefault();
                // Get Service Type
                const serviceType = $('#current_service_type').val();

                // Aircraft Child
                let aircraftChildData = [];
                $('.aircraftChildRow').each(function(index) {
                    let parentId = $(this).find('input[name="aircraft_child_parent_ids[]"]').val();

                    if (!parentId) {
                        // Try to get parent ID from the parent element
                        parentId = $(this).closest('[data-air-parent-id]').attr(
                            'data-air-parent-id');
                    }


                    let staffRequired = $(this).find(
                        'input[name="aircraft_child_staff_required[]"]').val() || '';
                    let reportTime = $(this).find('input[name="aircraft_child_report_time[]"]')
                        .val() || '';
                    let releaseTime = $(this).find('input[name="aircraft_child_release_time[]"]')
                        .val() || '';


                    let reportType = $(this).find(
                            'input[type="radio"][name^="aircraft_child_report_type"]:checked')
                        .val() || '';

                    let releaseType = $(this).find(
                        'input[type="radio"][class*="aircraft-release-radio"]:checked'
                    ).val() || '';

                    // let releaseType = $(this).find(
                    //     'input[type="radio"][name^="aircraft_child_release_type"]:checked')
                    //     .val() || '';

                    aircraftChildData.push({
                        parentId,
                        staffRequired,
                        reportTime,
                        reportType,
                        releaseTime,
                        releaseType
                    });
                });

                // Wide Body

                let wb_report_type = "";
                let wb_release_type = "";

                // Narrow Body
                let nb_report_type = "";
                let nb_release_type = "";

                if (serviceType === "arrival") {
                    // Wide Body
                    wb_report_type = $('input[name="wb_arr_report_type"]:checked').val();
                    wb_release_type = $('input[name="wb_arr_release_type"]:checked').val();

                    // Narrow Body
                    nb_report_type = $('input[name="nb_arr_report_type"]:checked').val();
                    nb_release_type = $('input[name="nb_arr_release_type"]:checked').val();

                } else if (serviceType === "departure") {

                    // Wide Body
                    wb_report_type = $('input[name="wb_dep_report_type"]:checked').val();
                    wb_release_type = $('input[name="wb_dep_release_type"]:checked').val();

                    // // Narrow Body
                    nb_report_type = $('input[name="nb_dep_report_type"]:checked').val();
                    nb_release_type = $('input[name="nb_dep_release_type"]:checked').val();

                } else if (serviceType === "turnaround") {
                    // Wide Body
                    wb_report_type = $('input[name="wb_turn_report_type"]:checked').val();
                    wb_release_type = $('input[name="wb_turn_release_type"]:checked').val();

                    // Narrow Body
                    nb_report_type = $('input[name="nb_turn_report_type"]:checked').val();
                    nb_release_type = $('input[name="nb_turn_release_type"]:checked').val();
                }




                // Booked Load Child Data
                let bookedLoadChildData = [];
                $('.bookedLoadChildRow').each(function(index) {
                    let parentId = $(this).find('input[name="book_child_parent_ids[]"]').val();

                    if (!parentId) {
                        // Try to get parent ID from the parent element
                        parentId = $(this).closest('[data-parent-id]').attr('data-parent-id');
                    }


                    let staffRequired = $(this).find('input[name="book_child_staff_required[]"]')
                        .val() || '';
                    let reportTime = $(this).find('input[name="book_child_report_time[]"]').val() ||
                        '';
                    let releaseTime = $(this).find('input[name="book_child_release_time[]"]')
                        .val() || '';

                    let reportType = $(this).find(
                        'input[type="radio"][class*="book-report-radio"]:checked'
                    ).val() || '';


                    let releaseType = $(this).find(
                        'input[type="radio"][class*="book-release-radio"]:checked'
                    ).val() || '';



                    bookedLoadChildData.push({
                        parentId,
                        staffRequired,
                        reportTime,
                        reportType,
                        releaseTime,
                        releaseType
                    });
                });

                if ($('input[name="type"]:checked').length > 0) {
                    var flag = true;
                    var type_val = $('input[name="type"]:checked').val();
                    if (type_val == "A/C Type") {
                        if ($('#aircraft_type_id').val().length < 1) {
                            flag = false;
                            toastr.error("", "No aircraft type is selected.", '');
                        }
                    } else if (type_val == "Body Type") {
                        if ($('input[name="body_type"]:checked').length > 0) {
                            var body_type = $('input[name="type"]:checked').val();
                            if (body_type == "Wide Body") {


                            } else if (body_type == "Narrow Body") {

                            }

                        } else {
                            flag = false;
                            toastr.error("", "No body type is selected.", '');
                        }
                    } else if (type_val == "Booked Load") {

                    }

                    if (flag == true) {

                        let aircraftTypeArray = {};
                        $("select[name^='aircraft_type_id']").each(function(index) {
                            let selectedValues = $(this).val();
                            if (selectedValues && selectedValues.length > 0) {
                                aircraftTypeArray[index] = selectedValues; // Maintain proper index
                            }
                        });
                        $.ajax({
                            url: "{{ route('admin.airline.sla-service.configSubmit') }}",
                            method: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",

                                // Set update value on updation
                                update_service: $('#update_service').val(),
                                type: type_val,
                                airline_sla_service_id: $('#airline_sla_service_id').val(),
                                aircraft_type_id: (function() {
                                    let aircraftTypeArray = {};
                                    $("select[name^='aircraft_type_id']").each(function(
                                        index) {
                                        let selectedValues = $(this).val();
                                        if (selectedValues && selectedValues
                                            .length > 0) {
                                            aircraftTypeArray[index] =
                                                selectedValues;
                                        }
                                    });
                                    return aircraftTypeArray;
                                })(),
                                body_type: $('input[name="body_type"]:checked').val(),
                                booked_load: $('#booked_load').val(),

                                // Aircraft
                                parent_id: $('input[name="parent_id[]"]').map(function() {
                                    return $(this).val();
                                }).get(),
                                aircraft_type_ids: $("select[name^='aircraft_type_id']").map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                aircraft_staff_require: $('input[name="aircraft_staff_req[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                aircraft_staff_minimum: $('input[name="aircraft_staff_minimum[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                aircraft_report_time: $('input[name="aircraft_report_time[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                aircraft_report_type: $(
                                    '.aircraft-report-container input.aircraft_report_type_radio:checked'
                                ).map(function() {
                                    return $(this).val();
                                }).get(),
                                aircraft_release_time: $('input[name="aircraft_release_time[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                aircraft_release_type: $(
                                    '.aircraft-release-container input.aircraft_release_type_radio:checked'
                                ).map(function() {
                                    return $(this).val();
                                }).get(),

                                //Child
                                aircraft_child_data: aircraftChildData,

                                //  Body

                                // Wide Body
                                wb_staff_require: $('input[name="wb_staff_require"]').val(),
                                wb_staff_minimum: $('input[name="wb_staff_minimum"]').val(),
                                wb_report_time: $('input[name="wb_report_time"]').val(),
                                wb_report_type: wb_report_type,
                                wb_release_time: $('input[name="wd_release_time"]').val(),
                                wb_release_type: wb_release_type,

                                // Child Data
                                wd_child_staff_req: $('input[name="wd_child_staff_required[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                wd_child_report_time: $('input[name="wd_child_report_time[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                // wd_child_report_type: wideBodychildReportTypes,
                                wd_child_report_type: $(
                                        '.wide-report-container input.wide-report-radio:checked')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),

                                wd_child_release_time: $('input[name="wd_child_release_time[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                wd_child_release_type: $(
                                        '.wide-release-container input.wide-release-radio:checked')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                // wd_child_release_type: wideBodychildReleaseTypes,

                                // Narrow Body
                                nb_staff_require: $('input[name="nb_staff_require"]').val(),
                                nb_staff_minimum: $('input[name="nb_staff_minimum"]').val(),
                                nb_report_time: $('input[name="nb_report_time"]').val(),
                                nb_report_type: nb_report_type,
                                nb_release_time: $('input[name="nb_release_time"]').val(),
                                nb_release_type: nb_release_type,

                                // Child Data
                                nb_child_staff_require: $('input[name="nb_child_staff_require[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),
                                nb_child_report_time: $('input[name="nb_child_report_time[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                nb_child_report_type: $(
                                    '.narrow-report-container input.narrow-report-radio:checked'
                                    ).map(function() {
                                    return $(this).val();
                                }).get(),

                                // nb_child_report_type: narrowBodychildReportTypes,
                                nb_child_release_time: $('input[name="nb_child_release_time[]"]')
                                    .map(function() {
                                        return $(this).val();
                                    }).get(),

                                nb_child_release_type: $(
                                    '.narrow-release-container input.narrow-release-radio:checked'
                                    ).map(function() {
                                    return $(this).val();
                                }).get(),
                                // nb_child_release_type: narrowBodychildReleaseTypes,

                                // Booked Load Data
                                parent_ids: $('input[name="parent_ids[]"]').map(function() {
                                    return $(this).val();
                                }).get(),
                                passengers: $('input[name="passengers[]"]').map(function() {
                                    return $(this).val();
                                }).get(),
                                book_staff_require: $('input[name="book_staff_req[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                book_staff_minimum: $('input[name="book_staff_minimum[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                book_report_time: $('input[name="book_report_time[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                book_report_type: $(
                                    '.book-report-container input.book_report_type_radio:checked'
                                ).map(function() {
                                    return $(this).val();
                                }).get(),
                                book_release_time: $('input[name="book_release_time[]"]').map(
                                    function() {
                                        return $(this).val();
                                    }).get(),
                                book_release_type: $(
                                    '.book-release-container input.book_release_type_radio:checked'
                                ).map(function() {
                                    return $(this).val();
                                }).get(),

                                //Child
                                book_child_data: bookedLoadChildData

                            },
                            success: function(response) {

                                if (response.success) {
                                    $("#wideBodyChildContainer, #narrowBodyChildContainer,  #bookedLoadContainer")
                                        .html('');
                                    $('#aircraftChildContainer').html('');

                                    $('.aircraftChildRow').empty();

                                    $('.aircraft_type_ids').val(null).trigger('change');

                                    // $('.aircraftChildRow').html('');
                                    // $('#bookedsubChild').html('');


                                    $('#flash-message-container').html(response.flasher);
                                    $("#serviceSettingModal").modal('hide');
                                    $("#serviceSettingForm")[0].reset();
                                    // toastr.success("Success", data.message, '');
                                    Slatables.ajax.reload();
                                } else {
                                    $('#flash-message-container').html(response.flasher);
                                    $("#serviceSettingModal").modal('hide');
                                    $("#serviceSettingForm")[0].reset();
                                }
                                // if (data.status == false) {
                                //     toastr.error("Error", data.message, '');
                                // } else {

                                // var $section = $('#airport-filter');
                                // $section.load(window.location.href + ' #airport-filter > *');
                                // }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON
                                    .message ? xhr
                                    .responseJSON.message : "Failed to remove flight";
                                toastr.error("Error", errorMessage, '');
                            }
                        });
                    }
                } else {
                    toastr.error("", "No radio button is selected.", '');
                }
            });





        });
    </script>
@endpush
