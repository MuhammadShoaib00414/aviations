@push('styles')
<style>
.select2-container{
    z-index: 9998;
}
.user-label.aircraft_type{
    z-index:9999;
}
</style>
@endpush
<ul class="nav nav-tabs nav-line-tabs" id='airport-filter' role="tablist" style="border-bottom: none;">
    <div class="d-flex w-50">
        <span role="presentation" class="mr-3 nav-item-inner">
            <a role="tab" aria-selected="true" href="javascript:void(0)"
                class="active nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2  text-dark border-0 position-relative text-center active filter-anchor all-airports-tab"
                data-airport-id="all_airports" data-airline-id="{{ $airlineId }}">
                All Airports
                <span class="underline"></span>

            </a>
        </span>
        @php
            $uniqueAirports = collect($slaData)->unique('airport_id');
        @endphp

        @foreach ($uniqueAirports as $sla)
            <span role="presentation" class="mr-3 nav-item-inner">
                <a role="tab" aria-selected="true" href="javascript:void(0)"
                    class="nav-link subNav rounded-0 py-2 px-2 fs-6 mb-2  text-dark border-0 position-relative text-center filter-anchor airport-tab ms-2"
                    data-airport-id="{{ $sla->airport_id }}" data-airline-id="{{ $airlineId }}">
                    {{ $sla->airport_iata_code }}
                    <span class="underline"></span>

                </a>
            </span>
        @endforeach

    </div>
    <div class="d-flex justify-content-end w-50">
        <a href="{{ url('/sla_setting') }}" class="submitButton submitButton-green float-end w-100px pt-3 ps-3">SLA
            Settings</a>
    </div>
</ul>

<div class="row">
    <div class="add-button px-1 col-11 ms-2 col-lg-3 text-md-start">
        <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium mt-md-1 mt-2" id="addServicesToAirport">
            <span class="rounded-2 me-1 text-white py-1 px-2 greenBtn">+</span>
            Add Services To All Airports
        </button>
    </div>
</div>

<div class="data-table table-responsive align-middle">
    <table class="table  mt-4 align-middle" id="kt_table_handling_airline_sla">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="align-middle text-center px-5" rowspan="2">No.</th>
                <th class="px-5" rowspan="2">Service</th>
                <th class="px-5" rowspan="2">Configuration Type</th>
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
                <td nowrap="nowrap" class="px-5">Staff Req
                </td>
                <td nowrap="nowrap" class="px-5">Staff Min
                </td>
                <td nowrap="nowrap" class="px-6">Report
                    Time
                </td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration
                </td>
                <td nowrap="nowrap" class="px-5">Staff Req
                </td>
                <td nowrap="nowrap" class="px-5">Staff Min
                </td>
                <td nowrap="nowrap" class="px-6">Report
                    Time
                </td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration
                </td>
                <td nowrap="nowrap" class="px-5">Staff Req
                </td>
                <td nowrap="nowrap" class="px-5">Staff Min
                </td>
                <td nowrap="nowrap" class="px-6">Report
                    Time
                </td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration
                </td>
                <td nowrap="nowrap" class="px-5">
                    From</td>
                <td nowrap="nowrap" class="px-5">To
                </td>
            </tr>
        </thead>
    </table>
    {{-- <table class="table  mt-4 align-middle" id="kt_table_handling_airline_sla">
        <thead class="text-center">
            <tr class="align-middle">
                <th class="align-middle text-center px-5" rowspan="2">No.</th>
                <th class="px-5" rowspan="2">Service</th>
                <th class="px-5" rowspan="2">Decode</th>
                <th nowrap="nowrap" class="px-5" rowspan="2">Include All Stations</th>
                <th nowrap="nowrap" class="px-5 text-center" colspan="5">
                    Turnaround Services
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
                <td nowrap="nowrap" class="px-5">Staff Req </td>
                <td nowrap="nowrap" class="px-5">Staff Min </td>
                <td nowrap="nowrap" class="px-6">Report Time </td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration </td>

                <td nowrap="nowrap" class="px-5">Staff Req</td>
                <td nowrap="nowrap" class="px-5">Staff Min</td>
                <td nowrap="nowrap" class="px-6">Report Time</td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration</td>

                <td nowrap="nowrap" class="px-5">Staff Req</td>
                <td nowrap="nowrap" class="px-5">Staff Min</td>
                <td nowrap="nowrap" class="px-6">Report Time</td>
                <td nowrap="nowrap" class="px-6">Release Time</td>
                <td nowrap="nowrap"> &nbsp;Duration</td>

                <td nowrap="nowrap" class="px-5">From</td>
                <td nowrap="nowrap" class="px-5">To</td>
            </tr>
        </thead>
    </table> --}}
</div>

<div class="modal fade" id="addServicesToAirportModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <input type="hidden" name="airline_id" value="{{ $airline->id }}">
            <div class="modal-header darkbluebg text-white py-0 px-2">
                <h5 class="modal-title fs-6 text-white fw-light" id="toddlersLabel">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    Add Services To All Airports
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <form id="addServicesToAirportForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="w-175px">
                                Airport
                            </div>
                            <div class="input-group">
                                <select class="form-select" data-control="select2" data-close-on-select="false"
                                    data-placeholder="Select" data-allow-clear="true" id="airportIds"
                                    multiple="multiple" name="airportIds">
                                    @foreach ($airlineAirports as $airport)
                                        <option value="{{ $airport->id }}"> {{ $airport->icao_code ?? 'X' }} |
                                            {{ $airport->iata_code ?? 'X' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4 my-1">
                            <div class="w-175px">
                                Service
                            </div>
                            <div class="input-group">
                                <select class="form-select" data-control="select2" data-close-on-select="false"
                                    data-placeholder="Select" data-allow-clear="true" id="service_id"
                                    multiple="multiple" name="service_id">
                                   @forelse($services as $service)
                                        <option value="{{ $service->id }}">{{ $service->abbr }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <div class="w-175px">
                                Effective Date
                            </div>
                            <div class="input-group">
                                <input type="date" name="effective_from" autocomplete="off"
                                    class="input rounded">
                            </div>
                        </div>

                        <div class="col-sm-12 d-flex mt-4 my-1">
                            <div class="w-175px">
                                Discontinue Date
                            </div>
                            <div class="input-group">
                                <input type="date" name="effective_to" autocomplete="off" class="input rounded">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button id="addServicesBtn" type="button" class="submitButton w-100px">Add Services</button>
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
                    Edit Service
                </h5>
                <button type="button" class="close w-30px rounded-circle deleteBtn" data-dismiss="modal"
                    aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body pt-0">
                <!-- start -->
                <div id="serviceContent" class="">
                    <form id="editsla">
                        @csrf
                        <div class="row mt-4">
                            <div class="col-2 no-left-padding ">
                                <div class="input-group">
                                    <input class="input rounded" type="hidden" name="id" id="serviceId"
                                        autocomplete="off" value="" required="">
                                    <input type="text" autocomplete="off" name="abbr" id="abbr"
                                        class="input rounded" value="" required="">
                                    <label class="user-label">Abbrivation*</label>
                                </div>
                            </div>
                            <div class="col-2 no-left-padding ">
                                <div class="input-group">
                                    <input type="text" autocomplete="off" id="name" name="name"
                                        class="input rounded" value="" required="">
                                    <label class="user-label">Name*</label>
                                </div>
                            </div>
                        </div>
                        <div class="row border-bottom border-dark mt-3">
                            <div class="col d-flex">
                                <label class="text-danger ps-2">Include all Station</label>
                                <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                    <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                        name="include_all_stations" id="include_all_stations" value="1">
                                    <label class="form-check-label serviceLabel bg-transparent mt-2"
                                        for="include_all_stations">Yes</label>
                                </div>
                                <div class="form-check form-check-inline h-20px mt-1">

                                    <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                        name="include_all_stations" id="include_all_stations" value="0">
                                    <label class="form-check-label serviceLabel bg-transparent mt-2"
                                        for="include_all_stations">no</label>
                                </div>
                            </div>
                        </div>

                        <div class="row arrivalServiceContent border border-dark rounded mt-3 mb-2 p-3">
                            <div class="col no-left-padding ">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Arrival Services</label>
                                    </div>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="arrival_service" id="arrival_service_yes" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="arrival_service_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck " type="radio"
                                                name="arrival_service" id="arrival_service_no" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="arrival_service_no">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-green serviceSetting" type="button">Setting</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="arr_staff_req" autocomplete="off"
                                                class="input rounded" value="" required="">
                                            <label class="user-label">Staff Required</label>
                                        </div>

                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-150px">Report Time</label>
                                            <input type="number" id="arr_report_time" name="arr_report_time"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-70px">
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
                                        <div class="optionss w-150px  mt-2">
                                            <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="arr_report_time_check"
                                                    id="arr_report_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px mt-2"
                                                    for="arr_report_time_check_b">Before
                                                    Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck "
                                                    type="radio" name="arr_report_time_check"
                                                    id="arr_report_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px mt-2"
                                                    for="arr_report_time_check_a">After
                                                    Arrival</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-5 no-left-padding ">

                                        <div class="input-group">
                                            <input type="number" name="arr_staff_min" autocomplete="off"
                                                class="input rounded" value="" required="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-150px">Release Time</label>
                                            <input type="number" id="arr_release_time" name="arr_release_time"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-70px">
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
                                        <div class="optionss w-150px mt-2">
                                            <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="arr_release_time_check"
                                                    id="arr_release_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px mt-2"
                                                    for="arr_release_time_check_b">Before
                                                    Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="arr_release_time_check"
                                                    id="arr_release_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-100px mt-2"
                                                    for="arr_release_time_check_a">After
                                                    Arrival</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row departureServiceContent border border-dark rounded mt-3 mb-2 p-3">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <div class="w-150px">
                                        <label class="serviceHeading">Departure Services</label>
                                    </div>

                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="departure_service" id="departure_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="departure_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="departure_service" id="departure_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="departure_service_n">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-green serviceSetting" type="button">Setting</button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_req" autocomplete="off"
                                                class="input rounded" value="" required="">
                                            <label class="user-label">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input name="dep_report_time" id="dep_report_time" type="text"
                                                name="text" autocomplete="off"
                                                class="rounded-start rounded-0 h-25px w-lg-70px">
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
                                        <div class="optionss mt-1">
                                            <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="dep_report_time_check"
                                                    id="dep_report_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="dep_report_time_check_b">Before
                                                    Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="dep_report_time_check"
                                                    id="dep_report_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="dep_report_time_check_a">After
                                                    Departure</label>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="dep_staff_min" autocomplete="off"
                                                class="input rounded" value="" required="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>

                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input name="dep_release_time" type="text" name="text"
                                                id ="dep_release_time" autocomplete="off"
                                                class="rounded-start
                                      rounded-0 h-25px w-lg-70px">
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

                                        <div class="optionss mt-1">
                                            <div class="form-check form-check-inline h-20px ms-1 mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="dep_release_time_check"
                                                    id="dep_release_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="dep_release_time_check_b">Before
                                                    Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline h-20px ms-1 mt-1">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="dep_release_time_check"
                                                    id="dep_release_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="dep_release_time_check_a">After
                                                    Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row turnaroundServiceContent border border-dark rounded mt-3 mb-2 p-3">
                            <div class="col no-left-padding">
                                <div class="serviceHead d-flex mb-2">
                                    <label class="serviceHeading">Turnaround Services</label>
                                    <div class="optionss ms-1 mt-1">
                                        <div class="form-check form-check-inline h-20px ms-5 mt-1">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="turnaround_service" id="turnaround_service_y" value="1">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="turnaround_service_y">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="h-15px w-15px form-check-input serviceCheck" type="radio"
                                                name="turnaround_service" id="turnaround_service_n" value="0">
                                            <label class="form-check-label serviceLabel bg-transparent mt-2"
                                                for="turnaround_service_n">No</label>
                                        </div>
                                    </div>
                                    <div class="col d-flex justify-content-end">
                                        <button class="submitButton submitButton-green serviceSetting" type="button">Setting</button>
                                    </div>
                                </div>
                                <!-- Turnaround Services Details -->
                                <div class="row">
                                    <div class="col-5 no-left-padding">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_req" autocomplete="off"
                                                class="input rounded" value="" required="">
                                            <label class="user-label">Staff Required</label>
                                        </div>
                                        <br>
                                        <div class=" d-flex">
                                            <label class="w-125px">Report Time</label>
                                            <input type="text" name="turn_report_time" id="turn_report_time"
                                                autocomplete="off"
                                                class="rounded-0
                                     h-25px w-lg-70px flatpickr-input"
                                                readonly="readonly">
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
                                        <div class="optionss mt-1">
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="turn_report_time_check"
                                                    id="turn_report_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="turn_report_time_check_b">Before
                                                    Arrival</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="turn_report_time_check"
                                                    id="turn_report_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="turn_report_time_check_a">After Arrival</label>
                                            </div>
                                        </div>
                                        <br>
                                    </div>

                                    <div class="col-5 no-left-padding ">
                                        <div class="input-group">
                                            <input type="number" name="turn_staff_min" id="turn_staff_min"
                                                autocomplete="off" class="input rounded" value=""
                                                required="">
                                            <label class="user-label">Staff Minimum</label>
                                        </div>
                                        <br>

                                        <div class=" d-flex">
                                            <label class="w-125px">Release Time</label>
                                            <input type="number" name="turn_release_time" id="turn_release_time"
                                                autocomplete="off" class="rounded-start rounded-0 h-25px w-lg-70px "
                                                readonly="readonly">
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
                                        <div class="optionss mt-1">
                                            <div class="form-check form-check-inline mt-2">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="turn_release_time_check"
                                                    id="turn_release_time_check_b" value="1">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-150px mt-2"
                                                    for="turn_release_time_check_b">Before
                                                    Departure</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="h-15px w-15px form-check-input serviceCheck"
                                                    type="radio" name="turn_release_time_check"
                                                    id="turn_release_time_check_a" value="0">
                                                <label
                                                    class="form-check-label serviceLabel bg-transparent w-125px mt-2"
                                                    for="turn_release_time_check_a">After Departure</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                        <input required="" type="date" name="text" id="effective_from"
                                            autocomplete="off" class="input rounded" value="">
                                        <label class="user-label"></label>
                                    </div>
                                    <br>
                                </div>
                                <div class="col-5 no-left-padding">
                                    <div class="">
                                        <input required="" type="date" name="text" id="effective_to"
                                            autocomplete="off" class="input rounded" value="">
                                        <label class="user-label"></label>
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
                <button class="submitButton" type="button" id="btnservice_airport">Save</button>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="serviceSettingModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="serviceSettingForm">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Aircraft Configuration
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    @csrf
                    <input type="hidden" name="airline_sla_service_id" id="airline_sla_service_id">
                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type" id="ac_type" value="A/C Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1" for="ac_type">A/C Type</label>
                            </div>
                        </div>
                    </div>

                    <div class="row ps-6 mb-2">
                        <div class="col-lg-3 px-0">
                            <div class="input-group">
                                <select class="input rounded aircraft_type_id" data-control="select2" data-close-on-select="false"
                                    data-placeholder="Select" data-allow-clear="true" id="aircraft_type_id"
                                    multiple="multiple" name="aircraft_type_id[0][]">
                                    @if(isset($aircraft_types) && count($aircraft_types) > 0)
                                        @foreach($aircraft_types AS $aircraft_type)
                                            <option value="{{$aircraft_type->id}}">{{$aircraft_type->name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                                {{--
                                <select name="aircraft_type_id[]" id="aircraft_type_id" autocomplete="off" class="input rounded">
                                    <option value="">Select</option>
                                    @if(isset($aircraft_types) && count($aircraft_types) > 0)
                                        @foreach($aircraft_types AS $aircraft_type)
                                            <option value="{{$aircraft_type->id}}">{{$aircraft_type->name}}</option>
                                        @endforeach
                                    @endif
                                </select>
                                --}}
                                <label class="user-label aircraft_type">A/C Type</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" min="0" name="staff_required[]" autocomplete="off" class="input rounded" value="">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" min="0" name="staff_minimum[]" autocomplete="off" class="input rounded" value="">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-2 px-0 d-flex">
                            <button type="button" class="button  px-2  border-0 bg-transparent aircraft_type_add_more">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                            <button type="button" class="button border-0 bg-transparent px-0 aircraft_type_remove">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="row mt-5">
                        <div class="col-12 ps-0">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type" id="body_type" value="Body Type">
                                <label class="serviceHeading fs-5 bg-transparent mt-1"
                                    for="body_type">Body Type</label>
                            </div>
                        </div>
                    </div>
                    <div class="row ps-6">
                        <div class="col-lg-3 px-0 d-flex">
                            <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                id="wide_body" value="Wide Body">
                            <span class="fs-8 ms-2" for="wide_body">Wide Body</span>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="wb_staff_required" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="wb_staff_minimum" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3 ps-6">
                        <div class="col-lg-3 px-0 d-flex">
                            <input class="h-15px w-15px form-check-input" type="radio" name="body_type"
                                id="narrow_body" value="Narrow Body">
                            <span class="fs-8 ms-2" for="narrow_body">Narrow Body</span>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="nb_staff_required" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="nb_staff_minimum" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-3 px-0 mt-2">
                            <div class=" d-flex">
                                <input class="h-15px w-15px form-check-input" type="radio" name="type" id="booked_load" value="Booked Load">
                                <label class="serviceHeading fs-5 bg-transparent mt-1" for="booked_load">Booked Load</label>
                            </div>
                        </div>
                    </div>
                    <div class="row ps-6 mb-2">
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="passengers[]" autocomplete="off" class="input rounded"
                                    value="" min="0">
                                <label class="user-label">Passengers</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="p_staff_required[]" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Required</label>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="input-group">
                                <input type="number" name="p_staff_minimum[]" autocomplete="off" class="input rounded" value="" min="0">
                                <label class="user-label">Staff Minimum</label>
                            </div>
                        </div>
                        <div class="col-2 px-0 d-flex">
                            <button type="button" class="button  px-2  border-0 bg-transparent addMoreBookedLoad" fdprocessedid="n74smr">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                    <path
                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                        stroke-width="1.5"></path>
                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                </svg>
                            </button>
                            <button type="button" class="button border-0 bg-transparent px-0 removeBookedLoad" fdprocessedid="dkuuqn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton submitButton-red w-100px" data-bs-dismiss="modal"
                        aria-label="Close">Back</button>
                    <button type="submit" class="submitButton w-100px">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="serviceSettingEditModal" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" id="serviceSettingEditForm">
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Aircraft Configuration
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2" id="serviceSettingEditModalBody">
                </div>
                <div class="modal-footer pt-0">
                    <button type="button" class="submitButton submitButton-red w-100px" data-bs-dismiss="modal"
                        aria-label="Close">Back</button>
                    <button type="submit" class="submitButton w-100px">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>


        $(".kt_datepicker_8").flatpickr({
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true,
        });

        /*document.addEventListener('DOMContentLoaded', function() {
            var airlineId = window.location.pathname.split('/').pop();
            var airportSelect = document.querySelector('select[name="airport_id"]');
            var serviceSelect = document.getElementById('service_id');

            function updateMultiselect(selectElement, data) {
                selectElement.innerHTML = '';
                var defaultOption = document.createElement('option');
                defaultOption.text = 'Select Service';
                defaultOption.disabled = true;
                defaultOption.selected = true;
                selectElement.add(defaultOption);

                data.forEach(function(service) {
                    var option = document.createElement('option');
                    option.value = service.id;
                    option.text = service.abbr;
                    selectElement.add(option);
                });
            }

            function fetchUnassignedServices(airlineId, airportId) {
                axios.get('/admin/airline/get-services', {
                        params: {
                            airline_id: airlineId,
                            airport_id: airportId
                        }
                    })
                    .then(function(response) {
                        var unassignedServices = response.data.unassignedServices;

                        if ('allServices' in response.data) {
                            unassignedServices = response.data.allServices;
                        }

                        updateMultiselect(serviceSelect, unassignedServices);
                    })
                    .catch(function(error) {
                        console.error('Error fetching unassigned services:', error);
                    });
            }
            airportSelect.addEventListener('change', function() {
                var airportId = this.value;
                if (airlineId && airportId) {
                    fetchUnassignedServices(airlineId, airportId);
                }
            });

            fetchUnassignedServices(airlineId, airportSelect.value);
        });*/

        var airlineId = window.location.pathname.split('/').pop();
        var Slatables;

        function initializeDataTable(selectedAirportId) {
            if ($.fn.DataTable.isDataTable('#kt_table_handling_airline_sla')) {
                $('#kt_table_handling_airline_sla').DataTable().destroy();
            }
            /*Slatables = $('#kt_table_handling_airline_sla').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.airline.showSla') }}",
                    data: {
                        airline_id: airlineId,
                        airport_id: selectedAirportId
                    },
                    type: "GET",
                },
                columns: [
                    {
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold dtr-control'
                    },
                    { data: 'abbr', name: 'abbr' },
                    { data: 'name', name: 'name' },
                    { data: 'include_all_stations', name: 'include_all_stations' },
                    {
                        data: 'turnaround_services',
                        name: 'turnaround_services',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    {
                        data: 'arrival_services',
                        name: 'arrival_services',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    {
                        data: 'departure_services',
                        name: 'departure_services',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    {
                        data: 'effective_from',
                        class: 'text-nowrap'
                    },
                    {
                        data: 'effective_to',
                        class: 'text-nowrap'
                    },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false }
                ],
                drawCallback: function(settings) {
                    $('#kt_table_handling_airline_sla tbody tr').each(function() {
                        // Find the specific <td> elements within the current row
                        var $tds = $(this).children('td');

                        // Remove previous colspan settings
                        $tds.removeAttr('colspan');

                        // Apply colspan to specific columns (0-based index)
                        if(!$tds.hasClass('inner-td')){
                            $tds.eq(4).attr('colspan', '6'); // Adjust index and colspan as needed
                            $tds.eq(5).attr('colspan', '6'); // Adjust index and colspan as needed
                            $tds.eq(6).attr('colspan', '6'); // Adjust index and colspan as needed
                        }
                    });
                }
            });*/

            Slatables = $('#kt_table_handling_airline_sla').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                paging: false,
                lengthChange: false,
                ajax: {
                    url: "{{ route('admin.airline.showSla') }}",
                    data: {
                        airline_id: airlineId,
                        airport_id: selectedAirportId
                    },
                    type: "GET",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false,
                        class: 'fw-bold dtr-control'
                    },
                    {
                        data: 'abbr',
                        class: 'text-nowrap text-start h-40px'
                    },
                    {
                        data: 'configuration_type',
                        class: 'text-nowrap text-start',
                        render: function(data) {
                            return data ?data:"";
                        }
                    },
                    {
                        data: 'include_all_stations',
                        render: function(data) {
                            return data ?
                                '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-check-lg text-success h-15px w-15px" viewBox="0 0 16 16"><path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"></path></svg>' :
                                '<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"class="bi bi-x-lg text-danger h-15px w-15px" viewBox="0 0 16 16"><path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"></path></svg>';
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
                                var arrivalStatus = row.turn_report_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.turn_report_time + '<br>' + arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.turn_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = row.turn_release_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.turn_release_time + '<br>' + arrivalStatus;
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
                                var arrivalStatus = row.arr_report_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.arr_report_time + '<br>' + arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.arr_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = row.arr_release_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.arr_release_time + '<br>' + arrivalStatus;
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
                                var arrivalStatus = row.dep_report_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.dep_report_time + '<br>' + arrivalStatus;
                            }
                        }
                    },
                    {
                        "data": null,
                        "render": function(data, type, row) {
                            if (row.dep_release_time === null) {
                                return null;
                            } else {
                                var arrivalStatus = row.dep_release_time_check === 1 ?
                                    '<span class="label-warning-ActStaff rounded p-1 text-light fw-normal fs-10">Before Departure</span>' :
                                    '<span class="deleteBtn rounded p-1 text-light fw-normal fs-10">After Departure</span>';

                                return row.dep_release_time + '<br>' + arrivalStatus;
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
                    {
                        data: null,
                        name: 'Actions',
                        render: function(data, type, row) {
                            var actions = '';
                            // var editUrl = "{{ route('admin.airline.edit-sla', ':id') }}".replace(':id', row
                            //     .id);
                            actions +=
                                '<a href="javascript:void(0);" class="editBtn editBtn-sla p-1 rounded-start" data-id="' +
                                row.id + '">Edit</a>';
                            var deleteUrl = "{{ route('admin.airline.delete-sla', ':id') }}".replace(':id',
                                row.id);
                            actions +=
                                '<a href="javascript:void(0);" class="deleteBtn p-1 deleteBtn-sla rounded-end" data-url="' +
                                deleteUrl +
                                '">Delete</a>';
                            return actions;
                        }
                    },
                ],

            });
        }

        $(document).ready(function() {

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

            initializeDataTable();

            $(document).on('click', '.airport-tab', function(e) {
                if ($(".airport-tab").hasClass("active")) {
                    $(".airport-tab").removeClass("active");
                }
                $(this).addClass("active")
                e.preventDefault();
                var selectedAirportId = $(this).data('airport-id');
                console.log('Selected Airport ID:', selectedAirportId);
                initializeDataTable(selectedAirportId);
            });

            $('.all-airports-tab').on('click', function(e) {
                initializeDataTable();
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
                        $('#serviceId').val(data.id);
                        $('#abbr').val(data.abbr);
                        $('#name').val(data.name);
                        $('input[name="include_all_stations"][value="' + data
                            .include_all_stations + '"]').prop('checked', true);
                        if(data.arrival_service != 1){
                            $(".arrivalServiceContent").hide();
                        } else {
                            $(".arrivalServiceContent").show();
                        }

                        $('input[name="arrival_service"][value="' + data.arrival_service + '"]')
                            .prop('checked', true);
                        $('input[name="arr_staff_min"]').val(data.arr_staff_min);
                        $('input[name="arr_staff_req"]').val(data.arr_staff_req);
                        $('input[name="arr_report_time"]').val((data.arr_report_time));
                        $('input[name="arr_release_time"]').val((data.arr_release_time));
                        $('input[name="arr_report_time_check"][value="' + data
                            .arr_report_time_check + '"]').prop('checked', true);
                        $('input[name="arr_release_time_check"][value="' + data
                            .arr_release_time_check + '"]').prop('checked', true);

                        if(data.departure_service != 1){
                            $(".departureServiceContent").hide();
                        } else {
                            $(".departureServiceContent").show();
                        }
                        
                        $('input[name="departure_service"][value="' + data.departure_service +
                            '"]').prop('checked', true);
                        $('input[name="dep_staff_min"]').val(data.dep_staff_min);
                        $('input[name="dep_staff_req"]').val(data.dep_staff_req);
                        $('input[name="dep_report_time"]').val((data.dep_report_time));
                        $('input[name="dep_release_time"]').val((data.dep_release_time));
                        $('input[name="dep_report_time_check"][value="' + data
                            .dep_report_time_check + '"]').prop('checked', true);
                        $('input[name="dep_release_time_check"][value="' + data
                            .dep_release_time_check + '"]').prop('checked', true);

                        if(data.turnaround_service != 1){
                            $(".turnaroundServiceContent").hide();
                        } else {
                            $(".turnaroundServiceContent").show();
                        }

                        $('input[name="turnaround_service"][value="' + data.turnaround_service +
                            '"]').prop('checked', true);
                        $('input[name="turn_staff_min"]').val(data.turn_staff_min);
                        $('input[name="turn_staff_req"]').val(data.turn_staff_req);
                        $('input[name="turn_report_time"]').val((data.turn_report_time));
                        $('input[name="turn_release_time"]').val((data.turn_release_time));
                        $('input[name="turn_report_time_check"][value="' + data
                            .turn_report_time_check + '"]').prop('checked', true);
                        $('input[name="turn_release_time_check"][value="' + data
                            .turn_release_time_check + '"]').prop('checked', true);


                        $('#effective_from').val((data.effective_from));
                        $('#effective_to').val((data.effective_to));
                        $(".serviceSetting").attr("airline_sla_service_id",data.id);
                        $(".serviceSetting").attr("airline_sla_service_type",data.type);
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

            $(document).on('click', '#btnservice_airport', function() {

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
                        arr_report_time_check: $('input[name="arr_report_time_check"]:checked')
                            .val(),
                        arr_release_time: $('input[name="arr_release_time"]').val(),
                        arr_release_time_check: $('input[name="arr_release_time_check"]:checked')
                            .val(),

                        departure_service: $('input[name="departure_service"]:checked').val(),
                        dep_staff_req: $('input[name="dep_staff_req"]').val(),
                        dep_staff_min: $('input[name="dep_staff_min"]').val(),
                        dep_report_time: $('input[name="dep_report_time"]').val(),
                        dep_report_time_check: $('input[name="dep_report_time_check"]:checked')
                            .val(),
                        dep_release_time: $('input[name="dep_release_time"]').val(),
                        dep_release_time_check: $('input[name="dep_release_time_check"]:checked')
                            .val(),

                        turnaround_service: $('input[name="turnaround_service"]:checked').val(),
                        turn_staff_req: $('input[name="turn_staff_req"]').val(),
                        turn_staff_min: $('input[name="turn_staff_min"]').val(),
                        turn_report_time: $('input[name="turn_report_time"]').val(),
                        turn_report_time_check: $('input[name="turn_report_time_check"]:checked')
                            .val(),
                        turn_release_time: $('input[name="turn_release_time"]').val(),
                        turn_release_time_check: $('input[name="turn_release_time_check"]:checked')
                            .val(),

                        effective_from: $('#effective_from').val(),
                        effective_to: $('#effective_to').val(),
                        id: fetchedId,
                    },
                    success: function(data) {
                        if (data.status === 'success') {
                            $("#editservicesSla").modal("hide");

                            // $('#editservicesSla').removeClass('show');
                            // $('body').removeClass('modal-open');
                            // $('.modal-backdrop').remove();
                            Swal.fire({
                                title: 'Edited!',
                                text: 'Your record has been Edited.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            // Slatables.ajax.reload();
                        } else {
                            console.error('Update failed:', data.message);
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to edit record.',
                                icon: 'error',
                                timer: 1500,
                                showConfirmButton: false
                            });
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
                var effectiveDate = $('input[type="date"][name="effective_from"]').val();
                var discontinuationDate = $('input[type="date"][name="effective_to"]').val();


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
                        data: data
                    })
                    .done(function(response) {
                        clearFormFields();
                        $("#addServicesToAirportModal").modal('hide');
                        // $('#slamodal').removeClass('show');
                        // $('body').removeClass('modal-open');
                        // $('.modal-backdrop').remove();
                        Slatables.ajax.reload();
                        var $section = $('#airport-filter');
                        $section.load(window.location.href + ' #airport-filter > *');

                        Swal.fire({
                            title: 'Added!',
                            text: 'Your record has been Added.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    })
                    .fail(function(xhr, status, error) {
                        Swal.fire({
                            title: 'Sorry!',
                            text: 'Your record has not been Added.',
                            icon: 'error',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        Slatables.ajax.reload();
                    })
            });

            function clearFormFields() {
                $('select[name="airport_id"]').val('');
                $('#service_id').val(null).trigger('change');
                $('input[type="date"][name="effective_from"]').val('');
                $('input[type="date"][name="effective_to"]').val('');
            }

            $('#kt_table_handling_airline_sla').on('click', '.deleteBtn-sla', function(e) {
                e.preventDefault();
                var deleteUrl = $(this).data('url');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete(deleteUrl)
                            .then(function(response) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'Your record has been deleted.',
                                    icon: 'success',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                var $section = $('#airport-filter');
                                $section.load(window.location.href + ' #airport-filter > *');
                                Slatables.ajax.reload();
                            })
                            .catch(function(error) {
                                console.error('Error deleting record:', error);
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Failed to delete record.',
                                    icon: 'error',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            });
                    }
                });
            });

            $(document).on('click','.serviceSetting',function(){
                var airline_sla_service_id = $(this).attr('airline_sla_service_id');
                var airline_sla_service_type = $(this).attr('airline_sla_service_type');
                if(airline_sla_service_type != 'Default') {
                    $.ajax({
                        url: "{{ route('admin.airline.sla-service.editConfig') }}",
                        type: "GET",
                        data: {
                            airline_sla_service_id: airline_sla_service_id
                        },
                        success: function(response) {
                            $("#editservicesSla").modal("hide");
                            $("#serviceSettingEditModalBody").html(response);
                            //.val(airline_sla_service_id);
                            $("#serviceSettingEditModal").modal("show");
                            $('#serviceSettingEditForm [data-control="select2"]').select2({ dropdownParent: "#serviceSettingEditModal" });
                        }
                    });
                } else {
                    $("#editservicesSla").modal("hide");
                    $("#airline_sla_service_id").val(airline_sla_service_id);
                    $("#serviceSettingModal").modal("show");
                }
            });

            // $(document).on('click','.aircraft_type_add_more',function(){
            //     var row = $(this).closest('.row');
            //     var row_clone = row.clone();
            //     row.after(row_clone);
            //     $('#serviceSettingForm select[data-control="select2"]').select2();
            // });

            $(document).on('click', '.aircraft_type_add_more', function () {
                var row = $(this).closest('.row');

                row.find('select[data-control="select2"]').select2('destroy');

                // Clone the row
                var row_clone = row.clone();

                // Reinitialize Select2 on the original row
                row.find('select[data-control="select2"]').select2({
                    dropdownParent: $('#serviceSettingModal'), // Optional: Add if used in a modal
                    closeOnSelect: false,
                    allowClear: true,
                    placeholder: "Select"
                });

                // Reattach the change event listener to update selected count
                row.find('select.aircraft_type_id').on('change', function() {
                    updateSelect2Count($(this));
                });

                // Update the index in the cloned row
                row_clone.find('select').each(function () {
                    var name = $(this).attr('name'); // e.g., "aircraft_type_id[0][]"
                    var newIndex = parseInt(name.match(/\d+/)) + 1; // Increment index by 1
                    var newName = name.replace(/\d+/, newIndex); // Replace the index in the name
                    $(this).attr('name', newName);
                    $(this).attr('id', 'aircraft_type_id_' + newIndex); // Update ID if necessary
                });

                // Insert the cloned row after the current row
                row.after(row_clone);

                // Initialize Select2 on the cloned row
                row_clone.find('select[data-control="select2"]').select2({
                    dropdownParent: $('#serviceSettingModal'), // Optional: Add if used in a modal
                    closeOnSelect: false,
                    allowClear: true,
                    placeholder: "Select"
                });

                // Reattach the change event listener to the cloned select
                row_clone.find('select.aircraft_type_id').on('change', function() {
                    updateSelect2Count($(this));
                });
            });

            $(document).on('change', '.aircraft_type_id', function() {
                const $select = $(this);
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('.select2-selection__clear').css('right','5px');
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            });

            function updateSelect2Count($select) {
                const numSelected = $select.select2('data').length;
                if (numSelected > 0) {
                    $select.next('span.select2').find('.select2-selection__clear').css('right','5px');
                    $select.next('span.select2').find('ul').html(function() {
                        return `<li class="select2-selection__choice">${numSelected} selected</li>`;
                    });
                }
            }

            $(document).on('click','.aircraft_type_remove',function(){
                $(this).closest('.row').remove();
            });

            $(document).on('click','.addMoreBookedLoad',function(){
                var row = $(this).closest('.row');
                var row_clone = row.clone();
                row.after(row_clone);
            });

            $(document).on('click','.removeBookedLoad',function(){
                $(this).closest('.row').remove();
            });

            $(document).on('submit','#serviceSettingForm',function(e){
                e.preventDefault();

                if ($('input[name="type"]:checked').length > 0) {
                    var flag = true;
                    var type_val = $('input[name="type"]:checked').val();
                    if(type_val == "A/C Type") {
                        if ($('#aircraft_type_id').val().length < 1) {
                            flag = false;
                            toastr.error("", "No aircraft type is selected.", '');
                        }
                    } else if(type_val == "Body Type"){
                        if ($('input[name="body_type"]:checked').length > 0) {
                            var body_type = $('input[name="type"]:checked').val();
                            if(body_type == "Wide Body"){

                            } else if(body_type == "Narrow Body") {

                            }

                        } else {
                            flag = false;
                            toastr.error("", "No body type is selected.", '');
                        }
                    } else if(type_val == "Booked Load") {

                    }

                    if(flag == true){
                        var form_fields = $(this).serializeArray();
                        $.ajax({
                            url: "{{route('admin.airline.sla-service.configSubmit')}}",
                            method: 'POST',
                            data: form_fields,
                            success: function(data) {
                                if (data.status == false) {
                                    toastr.error("Error", data.message, '');
                                } else {
                                    $("#serviceSettingModal").modal('hide');
                                    $("#serviceSettingForm")[0].reset();
                                    toastr.success("Success", data.message, '');
                                    Slatables.ajax.reload();
                                    // var $section = $('#airport-filter');
                                    // $section.load(window.location.href + ' #airport-filter > *');
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
                                    .responseJSON.message : "Failed to remove flight";
                                toastr.error("Error", errorMessage, '');
                            }
                        });
                    }
                } else {
                    toastr.error("", "No radio button is selected.", '');
                }

            });

            $(document).on('submit','#serviceSettingEditForm',function(e){
                e.preventDefault();
                if ($('input[name="type"]:checked').length > 0) {
                    var flag = true;
                    var type_val = $('input[name="type"]:checked').val();
                    if(type_val == "A/C Type") {
                        if ($('#e_aircraft_type_id').val().length < 1) {
                            flag = false;
                            toastr.error("", "No aircraft type is selected.", '');
                        }
                    } else if(type_val == "Body Type"){
                        if ($('input[name="body_type"]:checked').length > 0) {
                            var body_type = $('input[name="type"]:checked').val();
                            if(body_type == "Wide Body"){

                            } else if(body_type == "Narrow Body") {

                            }

                        } else {
                            flag = false;
                            toastr.error("", "No body type is selected.", '');
                        }
                    } else if(type_val == "Booked Load") {

                    }

                    if(flag == true){
                        var form_fields = $(this).serializeArray();
                        $.ajax({
                            url: "{{route('admin.airline.sla-service.configUpdate')}}",
                            method: 'POST',
                            data: form_fields,
                            success: function(data) {
                                if (data.status == false) {
                                    toastr.error("Error", data.message, '');
                                } else {
                                    $("#serviceSettingEditModal").modal('hide');
                                    $("#serviceSettingEditForm")[0].reset();
                                    toastr.success("Success", data.message, '');
                                    Slatables.ajax.reload();
                                    // var $section = $('#airport-filter');
                                    // $section.load(window.location.href + ' #airport-filter > *');
                                }
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr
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
