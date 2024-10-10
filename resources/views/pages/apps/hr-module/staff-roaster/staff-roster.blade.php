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
            @if (request()->has('key'))
                <li class="nav-item-inner" role="presentation">
                    <a href="staff-roster"
                        class="{{ !request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                        Roster
                    </a>
                </li>
            @else
                <li class="nav-item-inner" role="presentation">
                    <a role="tab" aria-selected="{{ !request()->has('key') ? 'true' : 'false' }}"
                        data-bs-toggle="tab" href="#Roster"
                        class="{{ !request()->has('key') ? 'active nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' : 'nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0' }}">
                        Roster
                    </a>
                </li>
            @endif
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
                                Staff Settings
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-150px mt-1">Max Hours</label>
                            <div class="input-group">
                                <input required type="text" name="max_hours" autocomplete="off" value="4"
                                    class="input rounded w-200px h-25px" id="max_hours">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 d-flex">
                            <label class="w-150px mt-1">Min Hours</label>
                            <div class="input-group">
                                <input required type="text" name="min_hours" autocomplete="off" value="3"
                                    class="input rounded w-200px h-25px" id="min_hours">
                            </div>
                        </div>
                        <div class="col-lg-4 col-sm-6 d-flex">
                            <label class="w-200px mt-1">Min Rest Time</label>
                            <div class="input-group">
                                <input required type="text" name="min_res_time" autocomplete="off" value="10.5"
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
                    </div>
                </form>
                <hr>
                <div class="flights-content px-3">
                    <div id="loader" style="display:none;text-align: center;">
                        <img src="https://media0.giphy.com/media/y1ZBcOGOOtlpC/200w.gif?cid=82a1493b7y99egos9cm4yks2287tujcyx51sgri7dhhvmzy1&ep=v1_gifs_related&rid=200w.gif&ct=g"
                            alt="">
                    </div>
                    <div id="reportResult">
                        @include('pages.apps.hr-module.staff-roaster.partial.flights-service')
                    </div>

                    <input type="hidden" name="airport_id" id="airport_id" value="">
                    <input type="hidden" name="airline_ids[]" id="airline_ids" value="">
                    <input type="hidden" name="fromDate" id="from_date" value="">
                    <input type="hidden" name="toDate" id="to_date" value="">
                    <input type="hidden" name="time_zone" id="time_zone" value="">


                    <div class="row">
                        <div class="col-md-12">
                            <button type="button" id="loadMoreBtn" data-next-page="" class="submitButton"> Load
                                More</button>
                        </div>
                    </div>

                    @include('pages.apps.hr-module.staff-roaster.partial.published-staff-list')

                </div>
            </div>
            <div class="tab-pane fade" id="TrainingsandOfficeDuties" role="tabpanel"
                aria-labelledby="trainingsTab-tab">

                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    @foreach ($handling_airlines as $handling_airline)
                        <li class="nav-item-inner ms-2" role="presentation">
                            <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2 text-dark border-0 position-relative"
                                role="tab" aria-selected="false" href="javascript:void(0);"
                                data-airport-id="{{ $handling_airline->id }}"
                                onclick="loadEmployees({{ $handling_airline->id }})">
                                {{ $handling_airline->iata_code }}
                                <span class="underline"></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                    <li class="nav-item-inner ms-2" role="presentation">
                        <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                            role="tab" aria-selected="false" href="#List" data-bs-toggle="tab"
                            tabindex="-1">
                            List
                            <span class="underline"></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <ul class="nav nav-tabs nav-line-tabs mb-3" role="tablist">
                <li class="nav-item-inner ms-2" role="presentation">
                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative active"
                        role="tab" aria-selected="false" href="#List" data-bs-toggle="tab" tabindex="-1">
                        List
                        <span class="underline"></span>
                    </a>
                </li>
{{--                <li class="nav-item-inner ms-2" role="presentation">--}}
{{--                    <a class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative"--}}
{{--                        role="tab" aria-selected="false" href="#Create" data-bs-toggle="tab" tabindex="-1">--}}
{{--                        Create--}}
{{--                        <span class="underline"></span>--}}
{{--                    </a>--}}
{{--                </li>--}}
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
                                    <th class="px-5 text-nowrap">Company</th>
                                    <th class="px-5 text-nowrap">Base</th>
                                    <th class="px-5 text-nowrap">Condition</th>
                                    <th class="px-5 text-nowrap">Airline</th>
                                    <th class="px-5 text-nowrap">Shift</th>
                                    <th class="px-5 text-nowrap">From</th>
                                    <th class="px-5 text-nowrap">To</th>
                                    <th class="px-5 text-nowrap">Actual Time In</th>
                                    <th class="px-5 text-nowrap">Acutal Time Out</th>
                                    <th class="px-5 text-nowrap">RMKS</th>
                                    <th class="px-5 text-nowrap">Created at</th>
                                    <th class="px-5 text-nowrap">Updated by</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($listData as $data)
                                <tr>
                                <td style="text-align:start !important">{{ $loop->iteration }}</td>
                                    <td style="text-align:start !important">{{ $data->staff_no }}</td>
                                    <td style="text-align:start !important" class="text-start">{{ $data->first_name }} </td>
                                    <td style="text-align:start !important" class="text-start">{{ $data->last_name }}</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">{{ $data->position_name }}</td>
                                    <td style="text-align:start !important"></td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->company }}</td>
                                    <td style="text-align:start !important">{{ $data->airline_icao_code }}</td>
                                    <td style="text-align:start !important" class="text-nowrap text-start">{{ $data->condition_name }}
                                    </td>
                                    <td style="text-align:start !important">{{ $data->airline_icao_code }}</td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->shift_name }}</td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->time_in }}/td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->time_out }}</td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->actual_time_in }}</td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->actual_time_out }}</td>
                                    <td style="text-align:start !important">{{ $data->remark }}</td>
                                    <td style="text-align:start !important" class="text-nowrap">{{ $data->created_at ? $data->created_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                    <td style="text-align:start !important" class="text-nowrap"> {{ $data->updated_at ? $data->updated_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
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
                            @include('pages.apps.hr-module.staff-roaster.multiple-inputs')
                        </div>

                        <div class="tab-pane fade" id="Query">
                            <form id="queryDataForm">
                                <div class="row px-3 mt-4">
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Airport</label>
                                        <div class="input-group">
                                            <select name="airport_ids[]" id="airport_field_id" class="airport_field_id input rounded h-25px" multiple>

                                                @foreach($handling_airlines as $airports )
                                                    <option value="{{ $airports->id }}">{{ $airports->iata_code }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Staff</label>
                                        <div class="input-group">
                                            <select name="staff_ids[]"  class="staff_field_id input rounded h-25px" id="staff_field_id" multiple>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id }}">
                                                        {{ $employee->first_name }} {{ $employee->last_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Condition</label>
                                        <div class="input-group d-flex">
                                            <select name="condition_ids[]"  id="condition_field_id"
                                                    class="condition_field_id input rounded h-25px"  multiple>
                                                @foreach($conditions as $condition)
                                                <option value="{{ $condition->id }}">{{ $condition->name }}</option>
                                                @endforeach

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">SLA</label>
                                        <div class="input-group">
                                            <select name="sla_ids[]" id="sla_field_id" class="sla_field_id input rounded h-25px" multiple>
                                                @foreach($sla as $service )
                                                    <option value="{{ $service->id }}">{{ $service->abbr }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                </div>
                                <div class="row px-3 mt-4">
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Airline</label>
                                        <div class="input-group">
                                            <select name="airline_ids[]" id="airline_field_id" multiple class="multiselect input rounded h-25px" >
                                                @foreach ($airlines as $airline)
                                                    <option value="{{ $airline->id }}">
                                                        {{ $airline->iata }} | {{ $airline->icao }} | {{ $airline->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Shift</label>
                                        <div class="input-group">

                                                <select name="shift_ids[]" id="shift_field_id" class="shift_field_id input rounded h-25px" multiple>
                                                    @foreach($shifts as $shift)
                                                        <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                                                    @endforeach

                                                </select>

                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">Start</label>
                                        <div class="input-group">
                                            <input id="startTime" name="text" autocomplete="off"
                                                class="input rounded h-25px datetimepicker-input" value="">
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-sm-6 d-flex">
                                        <label class="text-end pe-1 w-75px">End</label>
                                        <div class="input-group">
                                            <input id="endTime" name="text" autocomplete="off"
                                                class="input rounded h-25px datetimepicker-input" value="">
                                        </div>
                                    </div>

                                </div>
                                <button type="button" id="searchBtn" class="submitButton mt-2">Search</button>
                            </form>
                            <div class="row mt-2">
                                <div class="col searchCol ">
                                    <div class="d-flex align-items-center position-relative">
                                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                        <input type="text" data-kt-docs-table-filter="search"
                                            id="airlineOperatorSearch" name="datatables-search"
                                            class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                            fdprocessedid="ol4mhp">
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">Condition</label>
                                        <div class="input-group d-flex">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">SLA</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">Airline</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">Shift</label>
                                        <div class="input-group">
                                            <select autocomplete="off" class="input rounded h-25px">
                                                <option>SELECT</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">Start</label>
                                        <div class="input-group">
                                            <input required="" name="text" autocomplete="off"
                                                class="input rounded h-25px datetimepicker-input" value="">
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label class="ps-2 w-75px">End</label>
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
                                            <input type="text" data-kt-docs-table-filter="search"
                                                id="airlineOperatorSearch" name="datatables-search"
                                                class="input rounded py-2 w-250px ps-15" placeholder="Search"
                                                fdprocessedid="ol4mhp">
                                        </div>
                                    </div>
                                    <div class="col-sm-5 mt-1 ">
                                        <div class="d-flex justify-content-end exportBtns pe-9">
                                            <button type="button" class="btn btn-primary btn-sm  me-5"
                                                data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                                fdprocessedid="bectcv">
                                                <i class="ki-duotone ki-exit-down fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                Export
                                            </button>
                                            <div id="kt_datatable_export_menu"
                                                class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                                                data-kt-menu="true">
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="copy">Copy
                                                        to clipboard</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="excel">Export as Excel</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="csv">Export as CSV</a>
                                                </div>
                                                <div class="menu-item px-3">
                                                    <a href="#" class="menu-link px-3"
                                                        data-kt-export="pdf">Export as PDF</a>
                                                </div>
                                            </div>
                                            <div id="kt_datatable_export_buttons" class="d-none"></div>
                                            <div data-kt-docs-table-toolbar="base">
                                                <button type="button" class="btn btn-primary btn-sm"
                                                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"
                                                    fdprocessedid="84tfr">
                                                    <i class="ki-duotone ki-filter fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Filters
                                                </button>
                                                <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px"
                                                    data-kt-menu="true" id="kt-toolbar-filter">
                                                    <div class="px-7 py-5">
                                                        <div class="fs-4 text-dark fw-bold">Filter Options</div>
                                                    </div>
                                                    <div class="separator border-gray-200"></div>
                                                    <div class="px-7 py-5">
                                                        <section class="mb-10">
                                                            <label
                                                                class="form-label fs-5 fw-semibold mb-3">Status:</label>
                                                            <div class="d-flex flex-column flex-wrap fw-semibold">
                                                                <select
                                                                    class="form-select form-select-sm form-select-solid"
                                                                    name="filter_status" id="filter_status">

                                                                    <option selected="" value="Y">Online
                                                                    </option>
                                                                    <option value="N">Offline</option>&gt;
                                                                </select>
                                                            </div>
                                                        </section>

                                                        <div class="d-flex justify-content-end">
                                                            <button
                                                                class="btn-filter-reset btn btn-sm btn-light btn-active-light-primary me-2"
                                                                data-kt-menu-dismiss="true"
                                                                data-kt-docs-table-filter="reset">Reset</button>
                                                            <button class="btn-filter-apply btn btn-sm btn-primary"
                                                                data-kt-menu-dismiss="true"
                                                                data-kt-docs-table-filter="filter">Apply</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table mt-1 tableStandard" id="queryTable">
                                    <thead class="text-center">
                                        <tr>
{{--                                            <th class="px-5 align-middle text-center w-1">No.</th>--}}
                                            <th class="px-5" scope="col">Staff</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Description</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Service</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">Note</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time
                                            </th>
                                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time
                                            </th>
                                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date
                                                Time</th>
                                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date
                                                Time</th>
                                            <th class="px-5" scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
{{--                                        @foreach($QueryTabData as $employee)--}}
{{--                                        <tr>--}}
{{--                                            <td>1</td>--}}
{{--                                            <td>{{ $employee->first_name }} {{ $employee->last_name }}--}}
{{--                                            </td>--}}
{{--                                            <td>{{ $employee->airline_icao_code ?? 'N/A' }}</td>--}}
{{--                                            <td>{{ $employee->condition_name ?? 'N/A' }} </td>--}}
{{--                                            <td>{{ $employee->airline_iata_code . ' | ' . $employee->airline_iata_code }}</td>--}}

{{--                                            <td> {{ $employee->remark ?? 'N/A' }}</td>--}}
{{--                                            <td>{{ $employee->time_in }}</td>--}}
{{--                                            <td>{{ $employee->actual_time_in }} </td>--}}
{{--                                            <td>{{ $employee->time_out }}</td>--}}
{{--                                            <td>{{ $employee->actual_time_out }} </td>--}}
{{--                                            <td>--}}
{{--                                                <div class="btn-group btn-group-sm" role="group">--}}
{{--                                                    <button class="editBtn rounded-start">Edit</button>--}}
{{--                                                    <button class="deleteBtn rounded-end">Delete</button>--}}
{{--                                                </div>--}}
{{--                                            </td>--}}
{{--                                        </tr>--}}
{{--                                        @endforeach--}}
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="Conditions">
                            <div class="add-button col-11 col-lg-3 mt-2 text-md-start">
                                <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium" data-bs-toggle="modal"
                                    data-bs-target="#CreateCondition">
                                    <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                    Add New Condition
                                </button>
                            </div>

                            <div class="data-table table-responsive">
                                <table class="table dataTable no-footer mt-4 tableStandard" id="conditionsTable">
                                    <thead>
                                        <tr>
                                            <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                            <th class="text-start align-middle text-nowrap px-5">Name</th>
                                            <th class="text-center align-middle text-nowrap px-5 w-25">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($conditions as $condition)
                                            <tr>
                                                <th class="px-5 align-middle text-center w-1">No.</th>
                                                <th class="px-5" scope="col">Staff</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Station</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Condition</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Airline</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">Note</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time
                                                </th>
                                                <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time
                                                </th>
                                                <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date
                                                    Time</th>
                                                <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date
                                                    Time</th>
                                                <th class="px-5" scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($QueryTabData as $employee)
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $employee->first_name }} {{ $employee->last_name }}
                                                    </td>
                                                    <td>{{ $employee->airline_icao_code ?? 'N/A' }}</td>
                                                    <td>{{ $employee->condition_name ?? 'N/A' }} </td>
                                                    <td>{{ $employee->airline_iata_code . ' | ' . $employee->airline_iata_code }}
                                                    </td>

                                                    <td> {{ $employee->remark ?? 'N/A' }}</td>
                                                    <td>{{ $employee->time_in }}</td>
                                                    <td>{{ $employee->actual_time_in }} </td>
                                                    <td>{{ $employee->time_out }}</td>
                                                    <td>{{ $employee->actual_time_out }} </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="editBtn rounded-start">Edit</button>
                                                            <button class="deleteBtn rounded-end">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="Conditions">
                                <div class="add-button col-11 col-lg-3 mt-2 text-md-start">
                                    <button class="rounded border-0 py-2 px-5 px-lg-4 fw-medium"
                                        data-bs-toggle="modal" data-bs-target="#CreateCondition">
                                        <span class="rounded me-1 text-white py-1 px-2 greenBtn">+</span>
                                        Add New Condition
                                    </button>
                                </div>

                                <div class="data-table table-responsive">
                                    <table class="table dataTable no-footer mt-4 tableStandard" id="conditionsTable">
                                        <thead>
                                            <tr>
                                                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                                <th class="text-start align-middle text-nowrap px-5">Name</th>
                                                <th class="text-center align-middle text-nowrap px-5 w-25">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($conditions as $condition)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td style="text-align: start !important">{{ $condition->name }}
                                                    </td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button class="editBtn rounded-start"
                                                                data-id="{{ $condition->id }}"
                                                                data-name="{{ $condition->name }}"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#CreateCondition">
                                                                Edit
                                                            </button>
                                                            <button class="deleteBtn rounded-end"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#">Delete</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Modal for Adding/Editing a Condition -->
                                <div class="modal fade" id="CreateCondition" tabindex="-1" role="dialog"
                                    aria-labelledby="conditionLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content bg-light">
                                            <form method="POST" id="conditionForm">
                                                @csrf
                                                <!-- Hidden input for condition ID (for edit) -->
                                                <input type="hidden" id="condition_id" name="condition_id">

                                                <div class="modal-header darkbluebg text-white px-2 py-0">
                                                    <h5 class="modal-title fs-6 text-white fw-bold" id="modalTitle">
                                                        Add
                                                        New Condition</h5>
                                                    <button type="button"
                                                        class="close w-30px rounded-circle deleteBtn"
                                                        data-bs-dismiss="modal" aria-label="Close">
                                                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body py-2">
                                                    <div class="row">
                                                        <div class="col-sm-12 d-flex my-5">
                                                            <label class="w-175px">Condition Name</label>
                                                            <div class="input-group">
                                                                <input required="" name="condition_name"
                                                                    id="condition_name" type="text"
                                                                    autocomplete="off" class="input rounded">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer pt-0">
                                                    <button type="button" class="submitButton w-100px"
                                                        id="submitCondition">Save Changes</button>
                                                </div>
                                            </form>
                                            <div id="response-message" class="alert d-none"></div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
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
                                        ->where('type', '=', 1)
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
            function initializeMultiSelect() {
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
            initDateTimePicker();
            $('.dmyDatepicker').datetimepicker({
                format: 'd-M-Y',
                timepicker: false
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
                $('.staff_field_id').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                $('.condition_field_id').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                $('.sla_field_id').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                $('.airport_field_id').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                $('.shift_field_id').multiselect({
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
                            if (response.nextPageUrl) {
                                $('#loadMoreBtn').show();
                            } else {
                                $('#loadMoreBtn').hide();
                            }
                            $('#loader').hide();
                            $('#airport_id').val(response.airportId);
                            $('#airline_ids').val(response.airline_ids);
                            $('#from_date').val(response.fromDate);
                            $('#to_date').val(response.toDate);
                            $('#time_zone').val(response.time_zone);
                            $('#loadMoreBtn').data('next-page', response.nextPageUrl);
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


            $(document).ready(function() {
                // Initially hide the button if no next page is provided
                let nextPageUrl = $('#loadMoreBtn').data('next-page');
                if (!nextPageUrl) {
                    $('#loadMoreBtn').hide(); // Hide the button if no next page is available
                } else {
                    $('#loadMoreBtn').show();
                }
                let currentPage = 1;
                // Handle the Load More button click
                $(document).on('click', '#loadMoreBtn', function() {
                    currentPage++;
                    let nextPageUrl = $(this).data('next-page');

                    if (nextPageUrl) {
                        $.ajax({
                            url: nextPageUrl,
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                airport_id: $('#airport_id').val(), // Preserving validated airport_id
                                airline_ids: $('#airline_ids').val().split(
                                    ','), // Preserving validated airline_ids
                                from_date: $('#from_date').val(), // Can be omitted on page > 1
                                to_date: $('#to_date').val(), // Can be omitted on page > 1
                                time_zone: $('#time_zone').val(),
                                page: currentPage // Sending page for pagination
                            },
                            beforeSend: function() {
                                $('#loadMoreBtn').text('Loading...').attr('disabled',
                                    true); // Disable button during loading
                            },
                            success: function(response) {
                                // Append the new flights data to the existing flight container
                                $('#flight-container').append(response.html);
                                initializeMultiSelect();
                                // Update the next page URL or hide the button if no more data
                                if (response.nextPageUrl) {
                                    $('#loadMoreBtn').data('next-page', response.nextPageUrl);
                                    $('#loadMoreBtn').text('Load More').attr('disabled',
                                        false); // Re-enable the button
                                } else {
                                    $('#loadMoreBtn').hide(); // No more data, hide the button
                                }

                            },
                            error: function() {
                                alert('Something went wrong! Please try again.');
                                $('#loadMoreBtn').text('Load More').attr('disabled',
                                    false); // Re-enable the button on error
                            }
                        });
                    }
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

                                setTimeout(function() {
                                    window.location.href =
                                        '{{ url('staff-roster') }}';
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

        <script>
            $(document).ready(function() {
                var conditionsTable = $('#conditionsTable').DataTable();

                $('#submitCondition').on('click', function(e) {
                    e.preventDefault();

                    var conditionId = $('#condition_id').val();
                    var url = conditionId ? "{{ route('hr.condition.update', '') }}/" + conditionId :
                        "{{ route('hr.condition.store') }}";
                    var type = conditionId ? 'PUT' : 'POST';

                    // Get form data
                    var formData = {
                        '_token': $('input[name="_token"]').val(),
                        'condition_name': $('#condition_name').val()
                    };

                    // AJAX request to submit form data
                    $.ajax({
                        url: url, // Laravel route
                        type: type,
                        data: formData,
                        success: function(response) {
                            // Hide the modal
                            $('#CreateCondition').modal('hide');

                            // Show success Toastr message
                            toastr.success(conditionId ? 'Condition updated successfully!' :
                                'Condition added successfully!');

                            // Optionally, reset the form after successful submission
                            $('#conditionForm')[0].reset();
                            $('#condition_id').val(''); // Clear the condition_id field

                            // Reload the DataTable with new data
                            conditionsTable.ajax.reload();
                        },
                        error: function(xhr, status, error) {
                            // Handle error
                            toastr.error('An error occurred while saving the condition.');
                        }
                    });
                });


                // Handle edit button click
                $('.editBtn').on('click', function() {
                    var conditionId = $(this).data('id');
                    var conditionName = $(this).data('name');

                    // Populate modal with existing data
                    $('#condition_id').val(conditionId);
                    $('#condition_name').val(conditionName);

                    // Change modal title
                    $('#modalTitle').text('Edit Condition');

                    // Show the modal
                    $('#CreateCondition').modal('show');
                });

                // Handle add button click
                $('.addBtn').on('click', function() {
                    // Reset modal for adding a new condition
                    $('#conditionForm')[0].reset();
                    $('#condition_id').val(''); // Clear the condition_id field

                    // Change modal title
                    $('#modalTitle').text('Add New Condition');

                    // Show the modal
                    $('#CreateCondition').modal('show');
                });
            });
        </script>

        <script>
            function loadEmployees(airportId) {
                // Set the selected airport ID in the hidden input
                $('#selectedAirportId').val(airportId);
                $('#multipleAirportId').val(airportId);

                // Remove active class from all tabs
                $('.nav-link').removeClass('active');

                $('[data-airport-id="' + airportId + '"]').addClass('active');


                // Make an AJAX request to fetch employees based on the selected airport
                $.ajax({
                    url: '{{ route('admin.getEmployeesByAirport') }}', // Replace with your route
                    type: 'GET',
                    data: {
                        airport_id: airportId
                    },
                    success: function(response) {
                        // Update the employees dropdown
                        let employeeDropdown = $('select[name="employee_id[]"]');
                        employeeDropdown.empty(); // Clear the dropdown
                        employeeDropdown.append('<option>SELECT</option>'); // Add default option

                            $.each(response.employees, function (key, employee) {
                                employeeDropdown.append('<option value="' + employee.id + '">' + employee.user.airport.iata_code + '-' + employee.first_name + '-' + employee.last_name + '</option>');
                            });
                        }
                    });

                }

                // QuerySearchFilter
                $(document).on('click', '#searchBtn', function () {
                    var staff_field_id = $('#staff_field_id').val();
                    var condition_field_id = $('#condition_field_id').val();
                    var sla_field_id = $('#sla_field_id').val();
                    var airport_field_id = $('#airport_field_id').val();
                    var airline_field_id = $('#airline_field_id').val();
                    var shift_field_id = $('#shift_field_id').val();
                    var start = $('#startTime').val();
                    var end = $('#endTime').val();

                    $.ajax({
                        url: '{{ url('querySearchReport') }}',
                        type: 'get',
                        data: {
                            staff_id: staff_field_id,
                            condition_id: condition_field_id,
                            sla_id: sla_field_id,
                            airport_id: airport_field_id,
                            airline_id: airline_field_id,
                            shift_id: shift_field_id,
                            start: start,
                            end: end
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token for security
                        },
                        success: function (response) {

                            // Destroy the previous DataTable instance if it exists
                            if ($.fn.DataTable.isDataTable('#queryTable')) {
                                $('#queryTable').DataTable().clear().destroy();
                            }



                            // Initialize DataTable with new data
                            $('#queryTable').DataTable({
                                processing: true,
                                searching: true,
                                paging: true,
                                pageLength: 500,
                                lengthMenu: [[10, 25, 50, 100, 500, -1], [10, 25, 50, 100, 500, "All"]],
                                fixedHeader: true,
                                scrollX: true,
                                fixedColumns: {
                                    leftColumns: 3
                                },
                                data: response.data,
                                columns: [
                                    // { data: 'id', title: 'ID' },
                                    { data: 'staff', title: 'Staff' },
                                    { data: 'station', title: 'Station' },
                                    { data: 'description', title: 'Description' },
                                    { data: 'airline', title: 'Airline' },
                                    { data: 'service', title: 'Service' },
                                    { data: 'note', title: 'Note' },
                                    { data: 'time_in', title: 'PLN-Start Date Time' },
                                    { data: 'actual_time_in', title: 'ACT-Start Date Time' },
                                    { data: 'time_out', title: 'PLN-Release Date Time' },
                                    { data: 'actual_time_out', title: 'ACT-Release Date Time' },
                                    {
                                        data: null,
                                        title: 'Actions',
                                        render: function (data, type, row) {
                                            return `
                                <button class="btn btn-sm btn-primary editBtn" data-id="${row.id}">Edit</button>
                                <button class="btn btn-sm btn-danger deleteBtn" data-id="${row.id}">Delete</button>`;
                                        }
                                    }
                                ],
                                // Ensure the table is redrawn with proper layout after data is loaded
                                drawCallback: function () {
                                    $('.editBtn').on('click', function () {
                                        var id = $(this).data('id');
                                        // Edit action code
                                        console.log('Edit button clicked for ID:', id);
                                    });
                                    $('.deleteBtn').on('click', function () {
                                        var id = $(this).data('id');
                                        // Delete action code
                                        console.log('Delete button clicked for ID:', id);
                                    });
                                }
                            });
                        },
                        error: function (xhr) {
                            // Handle error
                            alert('An error occurred: ' + xhr.responseText);
                        }


                    });
                });
            </script>
    @endpush
</x-fullscreen-layout>
