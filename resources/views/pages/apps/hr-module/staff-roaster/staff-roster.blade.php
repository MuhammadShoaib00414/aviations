<x-fullscreen-layout>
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

            .tableStandard td,
            #tabgeneral td,
            .airlineDetailsTable td {
                text-align: center !important;
            }
        </style>
        <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('datetimepicker/jquery.datetimepicker.css') }}">
    @endpush

    @section('title')
        Staff Roster
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <div class="container-fluid">
        <div class="main-logo mt-6">
            <img alt="Logo" src="assets/media/logo/logo_client.png" class="h-60px">

        </div>
        <hr>
        <ul class="nav nav-tabs nav-line-tabs mt-4" role="tablist">
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="{{ !request()->has('key') ? 'true' : 'false' }}" data-bs-toggle="tab"
                    href="#Roster"
                    class="{{ !request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                    Roster
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="false" href="#TrainingsandOfficeDuties" data-bs-toggle="tab"
                    class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0">
                    Trainings and Office Duties
                </a>
            </li>
            <li class="nav-item-inner" role="presentation">
                <a role="tab" aria-selected="{{ request()->has('key') ? 'true' : 'false' }}" href="#LoadAndPublish"
                    data-bs-toggle="tab"
                    class="{{ request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                    Load And Publish
                </a>
            </li>
        </ul>

        <div class="tab-content">
            {{-- tab-pane fade show active  --}}
            <div class="tab-pane fade {{ !request()->has('key') ? 'show active' : '' }}" id="Roster" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                <form id="generateReportForm">
                    @csrf
                    <div class="row mt-4">
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airport
                            </div>
                            <div class="input-group">
                                <select class="input rounded h-25px" name="airport_id" required>
                                    <option value="">Select Airport</option>
                                    @foreach ($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->icao_code }} | {{ $airport->iata_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex mt-2">
                            <div class="w-60px mt-0">
                                Airline
                            </div>
                            <div class="input-group">
                                <select name="airline_ids[]" multiple class="input rounded multiselect h-20px" required>
                                    @foreach ($airlines as $airline)
                                        <option value="{{ $airline->id }}">
                                            {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
                                From
                            </div>
                            <div class="input-group">
                                <input required type="text" name="from_date" autocomplete="off"
                                    class="input rounded h-25px current_date datepicker">
                            </div>
                        </div>
                        <div class="col-lg-2 mt-2 col-sm-6 d-flex">
                            <div class="w-60px mt-0">
                                To
                            </div>
                            <div class="input-group">
                                <input required type="text" name="to_date" autocomplete="off"
                                    class="input rounded h-25px current_date datepicker">
                            </div>
                        </div>
                        <div class="col-lg-1 col-sm-6">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-2" type="radio" name="time_zone"
                                    value="UTC" checked>
                                <p class="form-check-label text-dark fs-6 ms-2 mt-2" for="flexRadioDefault2">
                                    UTC
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="" role="group" aria-label="Basic example">
                                <button type="button" class="submitButton" id="generateReportButton">Generate</button>
                                <button type="button" class="submitButton submitButton-green">Save</button>
                                <button type="button" class="submitButton submitButton-red">Reset</button>
                            </div>
                        </div>
                    </div>



                    <div id="reportResults" class="mt-4"></div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-2 col-sm-6">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                Type
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="radio"
                                    name="flexRadioDefault2" id="flexRadioDefault2">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="flexRadioDefault2">
                                    Auto Roster
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="manual_roster" name="manual_roster">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="manual_roster">
                                    Manual Roster
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="include_roster_staff" name="include_roster_staff">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="include_roster_staff">
                                    Include Rostered Staff
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-lg-2 col-sm-6">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                Staff Setting
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-150px mt-1">Max Hours</label>
                            <div class="input-group">
                                <input required type="text" name="max_hours" autocomplete="off"
                                    class="input rounded w-200px h-25px" id="max_hours">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-150px mt-1">Min Hours</label>
                            <div class="input-group">
                                <input required type="text" name="min_hours" autocomplete="off"
                                    class="input rounded w-200px h-25px" id="min_hours">
                            </div>
                        </div>

                        <div class="col-lg-4 col-sm-6 d-flex">
                            <label class="w-200px mt-1">Min Rest Time</label>
                            <div class="input-group">
                                <input required type="text" name="min_res_time" autocomplete="off"
                                    class="input rounded w-200px h-25px" id="min_res_time">
                            </div>
                        </div>
                    </div>


                    <div class="row mt-6">
                        <div class="col-lg-2 col-sm-6">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                Other Setting
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="airport_license" name="airport_license">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="airport_license">
                                    Airport License Check
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="form-check d-flex">
                                <input class="form-check-input h-20px w-20px mt-1" type="checkbox" value="1"
                                    id="airline_license" name="airline_license">
                                <p class="form-check-label text-dark fs-6 ms-2 mt-1" for="airline_license">
                                    Airline License Check
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-lg-2 col-sm-6">
                            <div class="blueBtn w-100 rounded text-center py-1 fs-6">
                                Manual Staff Assignment
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-150px mt-1">Date</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded w-200px h-25px" value="" id="name">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-100px mt-1">Flights</label>
                            <div class="input-group w-200px">
                                <select autocomplete="off" class="input rounded w-200px h-25px">

                                </select>
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 d-flex">
                            <div class="mt-n2" role="group" aria-label="Basic example">
                                <button type="button" class="submitButton submitButton-yellow w-100px">Load
                                    Flights</button>
                                <button type="button" class="submitButton submitButton-green w-100px">Add
                                    Flights</button>
                                <button type="button" class="submitButton ">Add all</button>
                                <button id="saveReportButton" class="submitButton w-100px">Save Changes</button>
                                {{-- <button type="button" class="submitButton w-100px" id="saveReportButton">Save Changes</button> --}}

                            </div>
                        </div>
                </form>
            </div>
            <hr>
            <div class="flights-content px-3">
                <div id="loader" style="display:none;text-align: center;">
                    <img src="https://media0.giphy.com/media/y1ZBcOGOOtlpC/200w.gif?cid=82a1493b7y99egos9cm4yks2287tujcyx51sgri7dhhvmzy1&ep=v1_gifs_related&rid=200w.gif&ct=g"
                        alt="">
                </div>
                <div id="reportResult">
                    @include('pages.apps.hr-module.staff-roaster.partial.flights-service')
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="TrainingsandOfficeDuties" role="tabpanel" aria-labelledby="trainingsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="false" href="#List" data-bs-toggle="tab" tabindex="-1">
                        List
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#Create" data-bs-toggle="tab" tabindex="-1">
                        Create
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#MultipleInput" data-bs-toggle="tab"
                        tabindex="-1">
                        Multiple Input
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="List" role="tabpanel"
                    aria-labelledby="flightsTab-tab">

                    <div class="data-table table-responsive align-middle mb-5">
                        <table class="table align-middle w-100 tableStandard" id="emailGroupsTable">
                            <thead class="text-center">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5" nowrap="nowrap">Staff No</th>
                                    <th class="px-5" nowrap="nowrap">First Name</th>
                                    <th class="px-5" nowrap="nowrap">Last Name</th>
                                    <th class="px-5" nowrap="nowrap">Position</th>
                                    <th class="px-5" nowrap="nowrap">Cost Center</th>
                                    <th class="px-5">Company</th>
                                    <th class="px-5">Base</th>
                                    <th class="px-5">Condition</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">Shift</th>
                                    <th class="px-5">From</th>
                                    <th class="px-5">To</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5 text-nowrap">Created at</th>
                                    <th class="px-5 text-nowrap">Created by</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align:start !important">1</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">2</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">3</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">4</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">5</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">6</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">12 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">14 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">7</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">8</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">21 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">1</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">2</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">3</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">4</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">5</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">6</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">12 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">14 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">7</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">8</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">21 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">1</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">2</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">3</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">4</td>
                                    <td style="text-align:start !important">325</td>
                                    <td style="text-align:start !important" class="text-start">Elijah </td>
                                    <td style="text-align:start !important" class="text-start">Ryan </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DAY OFF</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">15 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">5</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">29 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">30 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">6</td>
                                    <td style="text-align:start !important">113</td>
                                    <td style="text-align:start !important" class="text-start">James </td>
                                    <td style="text-align:start !important" class="text-start">Patricia </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">12 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">14 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">7</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">16 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td style="text-align:start !important">8</td>
                                    <td style="text-align:start !important">121</td>
                                    <td style="text-align:start !important" class="text-start">Bertram </td>
                                    <td style="text-align:start !important" class="text-start">Ciaran </td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td style="text-align:start !important">1010</td>
                                    <td style="text-align:start !important" class="text-nowrap">ABCDEFGHIJ</td>
                                    <td style="text-align:start !important">FRA</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">Shift 1</td>
                                    <td style="text-align:start !important" class="text-nowrap">20 Feb 24 00:00</td>
                                    <td style="text-align:start !important" class="text-nowrap">21 Feb 24 23:59</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">19 Jan 24 22:16</td>
                                    <td style="text-align:start !important" class="text-nowrap">Farley Egon </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade  " id="Create" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive align-middle">
                        <table class="table align-middle w-100 tableStandard" id="emailGroupsTable">
                            <thead class="text-center">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5" nowrap="nowrap">Staff Name</th>
                                    <th class="px-5">Condition</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">Date</th>
                                    <th class="px-5">Shift</th>
                                    <th class="px-5">From</th>
                                    <th class="px-5">To</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5" colspan="2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px dmyDatepicker" value="">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px datetimepicker-input" value="">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px datetimepicker-input" value="">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px" value="">
                                        </div>
                                    </td>
                                    <td>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="h-25px W-25PX bi bi-floppy"
                                            viewBox="0 0 16 16">
                                            <path d="M11 2H9v3h2z" />
                                            <path
                                                d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z" />
                                        </svg>
                                    </td>
                                    <td>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="h-25px W-25PX bi bi-x-circle"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path
                                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                                        </svg>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <button type="button" class="submitButton ">Add</button>
                </div>
                <div class="tab-pane fade  " id="MultipleInput" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <ul class="nav nav-tabs nav-line-tabs border-0" role="tablist">
                        <li class="nav-item-inner" role="presentation"><a
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0 active"
                                role="tab" data-bs-toggle="tab" href="#CreateMultiple" data-folder-id="9">
                                Create</a></li>
                        <li class="nav-item-inner" role="presentation"><a
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                                role="tab" data-bs-toggle="tab" href="#Query" data-folder-id="9">
                                Query</a></li>
                        <li class="nav-item-inner" role="presentation"><a
                                class="nav-link top-button pt-0 pb-1 px-2 fs-6 subTab ms-1 text-dark rounded border-0"
                                role="tab" data-bs-toggle="tab" href="#Conditions" data-folder-id="9">
                                Condition</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="CreateMultiple">
                            <div class="row">
                                <div class="col-11">
                                    <div class="row px-3 mt-4">
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">Staff</label>
                                            <div class="input-group">
                                                <select autocomplete="off" class="input rounded h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">Condition</label>
                                            <div class="input-group d-flex">
                                                <select autocomplete="off" class="input rounded h-25px w-200px">
                                                    <option>SELECT</option>
                                                </select>
                                                <div class="d-flex align-items-center ">
                                                    <button class="button bg-transparent border-0 px-1" data-bs-toggle="modal"
                                                        data-bs-target="#CreateCondition">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            class="icon">
                                                            <path
                                                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                                stroke-width="1.5"></path>
                                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">SLA</label>
                                            <div class="input-group">
                                                <select autocomplete="off" class="input rounded h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">RMKS</label>
                                            <div class="input-group">
                                                <input required="" type="text" name="text" autocomplete="off"
                                                    class="input rounded h-25px" value="" id="name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row px-3 mt-4">
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">Airline</label>
                                            <div class="input-group">
                                                <select autocomplete="off" class="input rounded h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">Shift</label>
                                            <div class="input-group">
                                                <select autocomplete="off" class="input rounded h-25px">
                                                    <option>SELECT</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">Start</label>
                                            <div class="input-group">
                                                <input required="" autocomplete="off"
                                                    class="input rounded h-25px datetimepicker-input" value="" id="name">
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-sm-6 d-flex">
                                            <label class="text-end pe-1 w-75px">End</label>
                                            <div class="input-group">
                                                <input required="" autocomplete="off"
                                                    class="input rounded h-25px datetimepicker-input" value="" id="name">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-1 d-flex align-items-center justify-content-betwee">
                                        <div class="d-flex align-items-center mt-1 ">
                                            <button class="button bg-transparent border-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0 ps-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="iconMinus">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                            </div>
                            <button type="button" class="submitButton mt-2">Submit</button>
                        </div>
                        <div class="tab-pane fade" id="Query">
                            <div class="row px-3 mt-4">
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">Staff</label>
                                    <div class="input-group">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">Condition</label>
                                    <div class="input-group d-flex">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">SLA</label>
                                    <div class="input-group">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row px-3 mt-4">
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">Airline</label>
                                    <div class="input-group">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">Shift</label>
                                    <div class="input-group">
                                        <select autocomplete="off" class="input rounded h-25px">
                                            <option>SELECT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">Start</label>
                                    <div class="input-group">
                                        <input required="" name="text" autocomplete="off"
                                            class="input rounded h-25px datetimepicker-input" value="">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-sm-6 d-flex">
                                    <label class="text-end pe-1 w-75px">End</label>
                                    <div class="input-group">
                                        <input required="" name="text" autocomplete="off"
                                            class="input rounded h-25px datetimepicker-input" value="">
                                    </div>
                                </div>

                            </div>
                            <button type="button" class="submitButton mt-2">Search</button>
                            <div class="row mt-2">
                                <div class="col searchCol ">
                                    <div class="d-flex align-items-center position-relative">
                                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search" class="input rounded py-2 w-250px ps-15" placeholder="Search" fdprocessedid="ol4mhp">
                                    </div>
                                </div>
                                <div class="col-sm-5 mt-1 ">
                                    <div class="d-flex justify-content-end exportBtns">
                                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="bectcv">
                                            <i class="ki-duotone ki-exit-down fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Export Report
                                        </button>
                                        <div id="kt_datatable_export_menu" class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4" data-kt-menu="true">
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to clipboard</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as Excel</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as CSV</a>
                                            </div>
                                            <div class="menu-item px-3">
                                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as PDF</a>
                                            </div>
                                        </div>
                                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                                        <div data-kt-docs-table-toolbar="base">
                                            <button type="button" class="btn btn-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" fdprocessedid="84tfr">
                                                <i class="ki-duotone ki-filter fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Filters
                                            </button>
                                            <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true" id="kt-toolbar-filter">
                                                <div class="px-7 py-5">
                                                    <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                </div>
                                                <div class="separator border-gray-200"></div>
                                                <div class="px-7 py-5">
                                                    <section class="mb-10">
                                                        <label class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                        <div class="d-flex flex-column flex-wrap fw-semibold">
                                                            <select class="form-select form-select-sm form-select-solid" name="filter_status" id="filter_status">

                                                                <option selected="" value="Y">Online</option>
                                                                <option value="N">Offline</option>&gt;
                                                            </select>
                                                        </div>
                                                    </section>

                                                    <div class="d-flex justify-content-end">
                                                        <button class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2" data-kt-menu-dismiss="true" data-kt-docs-table-filter="reset">Reset</button>
                                                        <button class="btn-filter-apply btn btn-sm btn-primary" data-kt-menu-dismiss="true" data-kt-docs-table-filter="filter">Apply</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table mt-1 tableStandard" id="">
                                    <thead class="text-center">
                                        <tr>
                                            <th class="px-5 align-middle text-center w-1">No.</th>
                                            <th class="px-5" scope="col">Staff</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Condition</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Note</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date Time</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date Time</th>
                                            <th class="px-5" scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Jane Moris
                                            </td>
                                            <td>FRA</td>
                                            <td> </td>
                                            <td>Aer Lingus</td>
                                            <td> </td>
                                            <td>2024-09-06 08:15</td>
                                            <td>2024-09-06 08:15</td>
                                            <td>2024-09-06 10:45</td>
                                            <td>2024-09-06 10:45</td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded-start">Edit</button>
                                                    <button class="deleteBtn rounded-end">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Conditions">
                            <div class="add-button  col-11  col-lg-3 mt-2 text-md-start">
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium " data-bs-toggle="modal" data-bs-target="#CreateCondition">
                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                    Add New Condition
                                </button>

                            </div>
                            <div class="data-table table-responsive  ">
                                <table class="table  dataTable no-footer mt-4 tableStandard" id="example">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                            <th class="text-center align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5 w-25">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>

                                            <td>1</td>
                                            <td style="text-align: start !important">Condition Name</td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded-start" data-bs-toggle="modal"
                                                        data-bs-target="#">Edit</button>
                                                    <button class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                        data-bs-target="#">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>

                                            <td>1</td>
                                            <td style="text-align: start !important">Condition Name</td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button class="editBtn rounded-start" data-bs-toggle="modal"
                                                        data-bs-target="#">Edit</button>
                                                    <button class="deleteBtn rounded-end" data-bs-toggle="modal"
                                                        data-bs-target="#">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>
                        </div>
                        <div class="tab-pane fade  " id="Settings" role="tabpanel" aria-labelledby="flightsTab-tab">

                        </div>
                    </div>
            </div>

        </div>
        <div class="tab-pane fade" id="TrainingsandOfficeDuties" role="tabpanel" aria-labelledby="trainingsTab-tab">
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="false" href="#List" data-bs-toggle="tab" tabindex="-1">
                        List
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#Create" data-bs-toggle="tab" tabindex="-1">
                        Create
                        <span class="underline"></span>
                    </a>
                </li>
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"
                        role="tab" aria-selected="false" href="#MultipleInput" data-bs-toggle="tab"
                        tabindex="-1">
                        Multiple Input
                        <span class="underline"></span>
                    </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="List" role="tabpanel"
                    aria-labelledby="flightsTab-tab">

                    <div class="data-table table-responsive align-middle mb-5">
                        <table class="table align-middle width100 tableStandard" id="emailGroupsTable">
                            <thead class="text-center">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5" nowrap="nowrap">Staff No</th>
                                    <th class="px-5" nowrap="nowrap">First Name</th>
                                    <th class="px-5" nowrap="nowrap">Last Name</th>
                                    <th class="px-5" nowrap="nowrap">Position</th>
                                    <th class="px-5" nowrap="nowrap">Cost Center</th>
                                    <th class="px-5">Company</th>
                                    <th class="px-5">Base</th>
                                    <th class="px-5">Condition</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">From</th>
                                    <th class="px-5">To</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5 text-nowrap">Created at</th>
                                    <th class="px-5 text-nowrap">Created by</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Feb 24 00:00</td>
                                    <td class="text-nowrap">20 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">12 Feb 24 00:00</td>
                                    <td class="text-nowrap">14 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">16 Feb 24 00:00</td>
                                    <td class="text-nowrap">16 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">20 Feb 24 00:00</td>
                                    <td class="text-nowrap">21 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Feb 24 00:00</td>
                                    <td class="text-nowrap">20 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">12 Feb 24 00:00</td>
                                    <td class="text-nowrap">14 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">16 Feb 24 00:00</td>
                                    <td class="text-nowrap">16 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">20 Feb 24 00:00</td>
                                    <td class="text-nowrap">21 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td>1</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Feb 24 00:00</td>
                                    <td class="text-nowrap">20 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>325</td>
                                    <td class="text-start">Elijah </td>
                                    <td class="text-start">Ryan </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DAY OFF</td>
                                    <td></td>
                                    <td class="text-nowrap">15 Feb 24 00:00</td>
                                    <td class="text-nowrap">15 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">29 Feb 24 00:00</td>
                                    <td class="text-nowrap">30 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>113</td>
                                    <td class="text-start">James </td>
                                    <td class="text-start">Patricia </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Passenger Service
                                        Agent</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">DUTY OFFICER</td>
                                    <td></td>
                                    <td class="text-nowrap">12 Feb 24 00:00</td>
                                    <td class="text-nowrap">14 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">William Richard </td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">16 Feb 24 00:00</td>
                                    <td class="text-nowrap">16 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>121</td>
                                    <td class="text-start">Bertram </td>
                                    <td class="text-start">Ciaran </td>
                                    <td class="text-nowrap text-start">Passenger Handling - Duty Officer</td>
                                    <td>1010</td>
                                    <td class="text-nowrap">ABCDEFGHIJ</td>
                                    <td>FRA</td>
                                    <td class="text-nowrap text-start">NOT AVAILABLE</td>
                                    <td></td>
                                    <td class="text-nowrap">20 Feb 24 00:00</td>
                                    <td class="text-nowrap">21 Feb 24 23:59</td>
                                    <td></td>
                                    <td class="text-nowrap">19 Jan 24 22:16</td>
                                    <td class="text-nowrap">Farley Egon </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade  " id="Create" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="data-table table-responsive align-middle">
                        <table class="table align-middle width100 tableStandard" id="emailGroupsTable">
                            <thead class="text-center">
                                <tr>
                                    <th class="px-5">No</th>
                                    <th class="px-5" nowrap="nowrap">Staff Name</th>
                                    <th class="px-5">Condition</th>
                                    <th class="px-5">Airline</th>
                                    <th class="px-5">From</th>
                                    <th class="px-5">To</th>
                                    <th class="px-5">RMKS</th>
                                    <th class="px-5" colspan="2">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded w-175px h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded w-175px h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group w-200px">
                                            <select autocomplete="off" class="input rounded w-175px h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px" value="" id="name">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px" value="" id="name">
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group">
                                            <input required="" type="text" name="text" autocomplete="off"
                                                class="input rounded w-200px h-25px" value="" id="name">
                                        </div>
                                    </td>
                                    <td>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="h-25px W-25PX bi bi-floppy"
                                            viewBox="0 0 16 16">
                                            <path d="M11 2H9v3h2z" />
                                            <path
                                                d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z" />
                                        </svg>
                                    </td>
                                    <td>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="h-25px W-25PX bi bi-x-circle"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                            <path
                                                d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708" />
                                        </svg>
                                    </td>
                                </tr>
                            </tbody>

                        </table>
                    </div>
                    <button type="button" class="submitButton ">Add</button>
                </div>
                <div class="tab-pane fade  " id="MultipleInput" role="tabpanel" aria-labelledby="flightsTab-tab">
                    <div class="row px-3">
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-75px">Staff</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>SELECT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-125px">Condition</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>SELECT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-75px">SLA</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>SELECT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-100px">Date</label>
                            <div class="input-group">
                                <input required="" type="text" name="text" autocomplete="off"
                                    class="input rounded h-25px" value="" id="name">
                            </div>
                        </div>
                    </div>
                    <div class="row px-3 mt-4">
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-75px">Airline</label>
                            <div class="input-group">
                                <select autocomplete="off" class="input rounded h-25px">
                                    <option>SELECT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-125px">Start</label>
                            <div class="input-group">
                                <input required="" type="date" name="text" autocomplete="off"
                                    class="input rounded h-25px" value="" id="name">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-75px">End</label>
                            <div class="input-group">
                                <input required="" type="date" name="text" autocomplete="off"
                                    class="input rounded h-25px" value="" id="name">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <div class="d-flex align-items-center mt-1 ">
                                <button class="button bg-transparent border-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path
                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                            stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button class="button bg-transparent border-0 ps-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="submitButton mt-2">Submit</button>
                </div>
            </div>
        </div>
        {{-- @dd($selectedRoster); --}}
        <div class="tab-pane fade {{ request()->has('key') ? 'show active' : '' }}" id="LoadAndPublish"
            role="tabpanel" aria-labelledby="publishTab-tab">

            <div class="row mt-4">
                <div class="col-lg-4 col-sm-6 d-flex">
                    <label class="w-75px">Flights</label>
                    <div class="input-group">
                        <select id="flightSelect" class="input rounded h-25px">
                            @php
                                // Get airport IDs and their details
                                $airportIdsselected = $draftPublishedAirline->pluck('id')->toArray();
                                $airportIds = $draftPublishedAirline->pluck('airport_id');
                                $airports = DB::table('airports')->whereIn('id', $airportIds)->get()->keyBy('id');
                                $currentDate = \Carbon\Carbon::now()->format('d/M/y');
                                $selectedRosterId = $selectedRoster && $selectedRoster->id ?? null;
                            @endphp
                            <option value="" selected>Select</option>
                            @foreach ($draftPublishedAirline as $key => $value)
                                @php
                                    $airport = $airports->get($value->airport_id);
                                    $statusText = $value->status == 1 ? 'Published' : 'Draft';
                                    $fromDate = \Carbon\Carbon::parse($value->from)->format('d/M/y');
                                    $toDate = \Carbon\Carbon::parse($value->to)->format('d/M/y');
                                    $encryptedId = encrypt($value->id);

                                    // Check if the current value is the selected one
                                    $isSelected = $value->id == $selectedRosterId ? 'selected' : '';
                                @endphp
                                <option value="{{ $encryptedId }}" {{ $isSelected }}>
                                    {{ $selectedRosterId }} - {{ $airport->iata_code }} | {{ $statusText }} on:
                                    {{ $currentDate }} | From: {{ $fromDate }} To: {{ $toDate }}
                                </option>
                            @endforeach
                        </select>

                    </div>
                </div>

                <div class="col-lg-3 col-sm-6 d-flex">
                    <div class="mt-n2" role="group" aria-label="Basic example">

                        <button type="button" id="loadFlightsBtn"
                            class="submitButton submitButton-yellow w-100px mt-1">Load Flights</button>
                        @if (isset($selectedRoster))
                            @php
                                $rosterStatus = DB::table('rosters')
                                    ->where('id', $selectedRoster->id)
                                    ->first();
                            @endphp
                            @if ($rosterStatus && $rosterStatus->status == 0)
                                <button type="button" id="publishBtn"
                                    class="submitButton submitButton-green w-100px mt-1">Publish</button>
                            @endif
                        @endif


                    </div>
                </div>
            </div>
            @if (request()->has('key'))
                {{-- Include the specific partial Blade file --}}
                @include('pages.apps.hr-module.staff-roaster.partial.staff-list')
            @endif
        </div>

    </div>
    </div>

    <div class="modal fade" id="CreateCondition" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="http://ams.test/assets/media/modal-icon.png" height="35px">
                            Add New Condition
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close" fdprocessedid="ffuepda">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5">
                                <label class="w-175px">Name</label>
                                <div class="input-group">
                                    <input required="" type="text" name="icao" autocomplete="off"
                                        class="input rounded" value="" fdprocessedid="r0dhhm">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button type="submit" class="submitButton w-100px" fdprocessedid="a6vxlh">Save
                            Changes</button>
                    </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
        </script>

        <script src="{{ asset('datetimepicker/jquery.datetimepicker.full.min.js') }}"></script>
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
                function initDateTimePicker() {
        $(".datetimepicker-input").datetimepicker({
            format:'Y-m-d H:i',
            step: 5,
            closeOnDateSelect: true,
            onChangeDateTime: function(ct, $i) {
                var formattedDate = moment(ct).format("DD H:mm");
                if (formattedDate !== "Invalid date") {
                    $(this).parent().find('.datetimepicker-view.active').focus().html(formattedDate).blur();
                }
                $(this).parent().find('.datetimepicker-view.active').css({'display':'flex','align-items':'center'});
                $(this).parent().find('.datetimepicker-view.active').removeClass('active');
                $(this).parent().find('.datetimepicker-input.active').attr('type', 'hidden');
            }
        });
    }
    initDateTimePicker();
    $('.dmyDatepicker').datetimepicker({
                format:'d-M-Y',
                timepicker:false
            });
            $(document).ready(function() {
                $('.multiselect').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

            });

            $(document).ready(function() {
                $(".toggleTable").hide();
                $(".toggleRow").click(function() {
                    $(this).closest('tr').next().find('.toggleTable').slideToggle(500);
                });
            });
            $(document).ready(function() {
                $('.select2').select2();
                $('#designation_id').select2();
                $('#report_id').select2();
                $('#department_id').select2();
                $('#branch_id').select2();
            });

            $(document).ready(function() {
                $('#generateReportButton').on('click', function() {
                    // alert('tst');
                    // Show loader
                    $('#loader').show();

                    $.ajax({
                        url: '{{ route('admin.generateReport') }}',
                        type: 'POST',
                        data: $('#generateReportForm').serialize(),
                        success: function(response) {
                            // Hide loader
                            $('#loader').hide();

                            if (response.html) {
                                $('#reportResult').html(response.html);
                                $('.multiselect').multiselect({
                                    columns: 1,
                                    texts: {
                                        placeholder: 'Select',
                                        search: 'Search'
                                    },
                                    search: true,
                                    selectAll: true
                                });
                            }
                        },
                        error: function(xhr) {
                            // Hide loader
                            $('#loader').hide();

                            if (xhr.status === 422) {
                                // Validation error
                                let errors = JSON.parse(xhr.responseText).errors;
                                let errorMessage = '';
                                for (let key in errors) {
                                    errorMessage += errors[key].join('<br>');
                                }
                                // Show validation errors
                                $('#reportResult').html('<div class="alert alert-danger">' +
                                    errorMessage + '</div>');
                            } else if (xhr.status === 404) {
                                // Show message if no records found
                                $('#reportResult').html('<p>No records found.</p>');
                            } else {
                                console.log(xhr.responseText);
                                alert('An error occurred. Please try again.');
                            }
                        }

                    });
                });
            });
            document.getElementById('loadFlightsBtn').addEventListener('click', function() {
                // Get the selected value from the dropdown
                var selectedValue = document.getElementById('flightSelect').value;

                // Check if a value is selected
                if (selectedValue) {
                    // Redirect to the URL with the selected key
                    window.location.href = "staff-roster?key=" + selectedValue;
                } else {
                    alert('Please select a flight first.');
                }
            });
            $(document).ready(function() {
                $('#publishBtn').on('click', function() {
                    var selectedOption = $('#flightSelect').val();

                    if (selectedOption) {
                        $.ajax({
                            url: '{{ route('admin.updateStatus') }}', // The route to your controller method
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}', // Laravel CSRF token
                                key: selectedOption // The encrypted ID from the selected option
                            },
                            success: function(response) {
                                // Show a success message
                                alert(response.message);

                                // Redirect to the new URL after 3 seconds
                                setTimeout(function() {
                                    window.location.href =
                                        '{{ url('staff-roster?staff-list=published') }}';
                                }, 3000);
                            },
                            error: function(xhr) {
                                // Handle error
                                alert('An error occurred: ' + xhr.responseText);
                            }
                        });
                    } else {
                        alert('Please select an option.');
                    }
                });

            });
            $('.datepicker').datetimepicker({
                format: 'Y-m-d',
                timepicker: false
            });

            $(".datetimepicker").datetimepicker({
                format: 'Y-m-d H:i',
                step: 5,
            });

            document.addEventListener('livewire:load', () => {
                Livewire.on('success', (message) => {
                    toastr.success(message);
                });
                Livewire.on('error', (message) => {
                    toastr.error(message);
                });
                Livewire.on('swal', (message, icon, confirmButtonText) => {
                    if (typeof icon === 'undefined') {
                        icon = 'success';
                    }
                    if (typeof confirmButtonText === 'undefined') {
                        confirmButtonText = 'Ok, got it!';
                    }
                    Swal.fire({
                        text: message,
                        icon: icon,
                        buttonsStyling: false,
                        confirmButtonText: confirmButtonText,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                });
            });
        </script>
    @endpush
</x-fullscreen-layout>
