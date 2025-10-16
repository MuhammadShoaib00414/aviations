<x-default-layout>
    @section('title')
        Roster Setting
    @endsection
    @include('pages.apps.inner-navbar')
    <div id="flash-message-container">
        {!! Flasher::render() !!}
        <!-- Initial message rendering if available -->
    </div>
    <div class="row justify-content-between">
        <div class="col">
            <ul class="nav nav-tabs nav-line-tabs border-0" id="airport-filter" role="tablist">
                <div class="d-flex w-50">
                    @foreach ($handling_airports as $index => $handling_airport)
                        <span role="presentation" class="mr-3 nav-item-inner ms-1">
                            <a role="tab" aria-selected="{{ $index == 0 ? 'true' : 'false' }}"
                                href="javascript:void(0)"
                                class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center filter-anchor airport-tab {{ $index == 0 ? 'active' : '' }}"
                                data-airport-id="{{ $handling_airport->id }}"
                                id="airport-tab-{{ $handling_airport->id }}">
                                <span class="underline"></span>
                                {{ $handling_airport->iata_code }}
                            </a>
                        </span>
                    @endforeach
                </div>
            </ul>
        </div>
        <div class="col-lg-3 col-sm-6 mt-1">
            <div class="form-group mb-3 d-flex">
                <input type="checkbox" class="me-3 align-self-start mt-1" id="toggle_airports">
                <div class="w-100">
                    <label for="delay-tolerance">Apply changes to all airports</label>
                    <select name="selected_handling_airports[]" id="selected_handling_airports" class="form-control"
                        multiple="multiple">
                        @foreach ($handling_airports as $airport)
                            <option value="{{ $airport->id }}">{{ $airport->iata_code }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <form id="roster-setting-form" method="post">
        @csrf
        <div class="row justify-content-end">
            <div class="col-3">
                <button
                    class="submitButton h-30px me-0 submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 save-changes float-end my-3">Save
                    Changes <i class="fa-save fa-solid"></i></button>
            </div>
        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Shift Duty Timings</label>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Minimum Duty Time (Mins)</label>
                    <input type="number" value="" name="minimum_duty_hours" id="minimum_duty_hours"
                        class="input rounded h-25px">
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Maximum Duty Time (Mins)</label>
                    <input type="number" value="" name="maximum_duty_hours" id="maximum_duty_hours"
                        class="input rounded h-25px">
                </div>

            </div>
        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Overlapping and Gaps</label>
            </div>

            <div class="row">
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Overlapping Allowed (Mins)</label>
                    <div class="d-flex ms-2" style="gap:15px;">
                        <div class="d-flex">
                            <input class="h-25px" id="allowed_overlapping_yes" name="allowed_overlapping" type="radio"
                                value="yes">
                            <label for="allowed_overlapping_yes"
                                class="form-check-label bg-transparent mt-2 ms-1 fs-5">Yes</label>
                        </div>
                        <div class="d-flex">
                            <input class="h-25px" id="allowed_overlapping_no" name="allowed_overlapping" type="radio"
                                value="no">
                            <label for="allowed_overlapping_no"
                                class="form-check-label bg-transparent mt-2 ms-1 fs-5">No</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Overlapping Minutes</label>
                    <input type="number" value="" name="allowed_overlapping_minutes"
                        id="allowed_overlapping_minutes" class="input rounded h-25px">
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Allowed Gap (Mins)</label>
                    <input type="number" value="" name="allowed_gap" id="allowed_gap"
                        class="input rounded h-25px">
                </div>

            </div>
        </div>
        <div class="row px-1">
            <div class="col-6">
                <div class="tabLowerTrc1 rounded my-1 px-4 py-1 h-100">
                    <div class="w-250px d-block">
                        <label class="serviceHeading">Reporting Time Variance</label>
                    </div>
                    <div class="col-lg-8 col-sm-6 my-3">
                        <div class="d-flex">
                            <input class="h-25px me-3 reporting-time-variance" id="reporting_time_variance_sla"
                                name="reporting_time_variance" type="radio" value="by_sla">
                            <div id="reportingSlaContainerGroup" class="d-inline-grid">
                                <div class=" reporting-time-sla-container ">
                                    <div class="w-100">
                                        <label class="fs-7 mb-0 ms-2" for="">Reporting time before start
                                            of
                                            SLA</label>
                                        <div class="d-flex">
                                            <select class="input rounded h-25px me-3 reporting-time-sla"
                                                name="reporting_time_sla[]">
                                                <option value="">Select Service</option>
                                                @foreach ($services as $service)
                                                    <option value="{{ $service->id }}">
                                                        {{ $service->abbr }}</option>
                                                @endforeach
                                            </select>
                                            <div class="d-flex ms-3">
                                                <input type="number" autocomplete="off"
                                                    name="reporting_time_sla_time[]"
                                                    class="input rounded h-25px w-100px" placeholder="Duration (Min)">
                                                <button type="button"
                                                    class="button ms-1 border-0 bg-transparent add-reporting-time-sla-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button"
                                                    class="button border-0 bg-transparent px-0 remove-reporting-time-sla-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center my-4">
                            <input class="h-25px me-3 reporting-time-variance" id="reporting_time_variance_duty"
                                name="reporting_time_variance" type="radio" value="all_slas">
                            <div>
                                <label class="fs-7 mb-0 ms-2 d-block" for="">Reporting time before start
                                    of
                                    duty</label>
                                <input type="number" name="reporting_start_of_duty" id="reporting_start_of_duty"
                                    autocomplete="off" class="input rounded h-25px w-100px"
                                    placeholder="Duration (Min)">
                            </div>
                        </div>
                        <input class="h-25px me-3 reporting-time-variance" id="reporting_time_variance_default"
                            name="reporting_time_variance" type="radio" value="by_default">
                        <label class="fs-5 mt-n7 ms-n2 d-block" for="">Default</label>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="tabLowerTrc1 rounded my-1 px-4 py-1 h-100">
                    <div class="w-250px d-block">
                        <label class="serviceHeading">Release Time Variance</label>
                    </div>
                    <div class="col-lg-8 col-sm-6 my-3">
                        <div class="d-flex">
                            <input class="h-25px me-3 release-time-variance" id="release_time_variance_sla"
                                name="release_time_variance" type="radio" value="by_sla">
                            <div id="releaseSlaContainerGroup" class="d-inline-grid">
                                <div class="w-100 release-time-sla-container">
                                    <label class="fs-7 mb-0 ms-2" for="">Release time before start of
                                        SLA</label>
                                    <div class="d-flex align-items-center">

                                        <div class="d-flex">
                                            <select class="input rounded h-25px me-3 release-time-sla"
                                                name="release_time_sla[]">
                                                <option value="">Select Service</option>
                                                @foreach ($services as $service)
                                                    <option value="{{ $service->id }}">
                                                        {{ $service->abbr }}</option>
                                                @endforeach
                                            </select>
                                            <div class="d-flex ms-3">
                                                <input type="number" autocomplete="off"
                                                    class="input rounded h-25px w-100px" placeholder="Duration (Min)"
                                                    name="release_time_sla_time[]">
                                                <button type="button"
                                                    class="button ms-1 border-0 bg-transparent add-release-time-sla-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="icon">
                                                        <path
                                                            d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                            stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button type="button"
                                                    class="button border-0 bg-transparent px-0 remove-release-time-sla-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center my-4">
                            <input class="h-25px me-3 release-time-variance" id="release_time_variance_duty"
                                name="release_time_variance" type="radio" value="all_slas">
                            <div>
                                <label class="fs-7 mb-0 ms-2 d-block" for="">Release time after end of
                                    shift
                                    duty</label>
                                <input type="text" autocomplete="off" name="release_start_of_duty"
                                    id="release_start_of_duty" class="input rounded h-25px w-100px"
                                    placeholder="Duration (Min)">
                            </div>
                        </div>
                        <input class="h-25px me-3 release-time-variance" id="release_time_variance_default"
                            name="release_time_variance" type="radio" value="by_default">
                        <label class="fs-5 mt-n7 ms-n2 d-block" for="">Default</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Break Management</label>
            </div>
            <div class="row">

                {{-- <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Extra Terminal Time</label>
                    <input name="" id="" class="input rounded h-25px">
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Break Time (Mins)</label>
                    <input name="break_time" value="" id="break_time" class="input rounded h-25px">
                </div> --}}
                <div class="col-lg-3 col-sm-6 mb-3 mt-4">
                    <label class="fs-7 mb-1 ms-2" for="">Min duty time to allocate break</label>
                    <input type="number" name="min_duty_before_break" value="" id="min_duty_before_break"
                        class="input rounded h-25px">
                </div>
                <div class="col-lg-2 col-sm-6 mb-3 mt-4">
                    <label class="fs-7 mb-1 ms-2" for="">Break Time (Mins)</label>
                    <input name="break_time" type="number" value="" id="break_time"
                        class="input rounded h-25px">

                </div>

                <div class="col-lg-4 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Break Type</label><button
                        class="button ms-1 border-0 bg-transparent">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                            <path
                                d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                stroke-width="1.5"></path>
                            <path d="M8 12H16" stroke-width="1.5"></path>
                            <path d="M12 16V8" stroke-width="1.5"></path>
                        </svg>
                    </button>
                    <div class="d-flex">
                        <select autocomplete="off" class="input rounded h-25px" id="" name="">
                            <option value="">Select Break Type</option>
                            <option>Mandatory
                            </option>
                            <option>Meal
                            </option>
                        </select>

                        <input name="" value="" id="" class="input rounded h-25px ms-3"
                            placeholder="Duration (Min)">
                        <button class="button ms-1 border-0 bg-transparent">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </button>
                        <button class="button border-0 bg-transparent px-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6mb-3 mt-4">
                    <label class="fs-7 mb-1 ms-2" for="">Break Condition</label>
                    <select autocomplete="off" class="input rounded h-25px" id="break_type" name="break_type">
                        <option value="">Select Break Condition</option>
                        <option value="shortest">Shortest
                        </option>
                        <option value="most_isolated">Most
                            Isolated</option>

                    </select>
                </div>
            </div>
        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Line Mechanism</label>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Exclude SLAs</label>
                    <select autocomplete="off" class="input rounded h-25px" id="exclude_service_id"
                        name="exclude_service_id[]" data-allow-clear="true" data-close-on-select="false"
                        data-placeholder="Select Service" multiple="multiple">
                        <option value="select-all">Select all</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->abbr }}</option>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Single Line Services</label>
                    <select autocomplete="off" class="input rounded h-25px" id="single_line_service_id"
                        name="single_line_service_id[]" data-allow-clear="true" data-close-on-select="false"
                        data-placeholder="Select Service" multiple="multiple">
                        <option value="select-all">Select all</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->abbr }}</option>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Single Line Overlapping</label>
                    <select autocomplete="off" class="input rounded h-25px" id="assigned_service_id"
                        name="assigned_service_id">
                        <option value="">Select Service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">
                                {{ $service->abbr }}</option>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2 d-block" for="">Group SLA / Flight</label>
                    <div class="d-flex ms-2" style="gap:15px;">
                        <div class="d-flex">
                            <input class="h-25px" id="group_flight_yes" name="group_flight" type="radio"
                                value="yes">
                            <label for="" class="form-check-label bg-transparent mt-2 ms-1 fs-5">Yes</label>
                        </div>
                        <div class="d-flex">
                            <input class="h-25px" id="group_flight_no" name="group_flight" type="radio"
                                value="no">
                            <label for="" class="form-check-label bg-transparent mt-2 ms-1 fs-5">No</label>
                        </div>
                    </div>
                    {{-- <input class="form-check-input ms-2 mt-1" type="checkbox" id="group_flight" name="group_flight"> --}}
                </div>
            </div>
        </div>
        <div class="row px-1">
            <div class="col-lg-6 col-12">
                <div class="tabLowerTrc1 rounded my-1 px-4 py-1 h-100">
                    <div class="w-250px d-block">
                        <label class="serviceHeading">Department Filter Criteria</label>
                    </div>
                    <div class="row">
                        <div class="col my-3">
                            <div class="d-flex" style="gap:15px;">
                                <div class="d-flex">
                                    <input class="h-25px" id="department_type_staff" name="department_type"
                                        value="by_staff" type="radio">
                                    <label for="department_type_staff"
                                        class="form-check-label bg-transparent mt-2 ms-1 fs-5">By
                                        Staff</label>
                                </div>
                                <div class="d-flex">
                                    <input class="h-25px" id="department_type_sla" name="department_type"
                                        value="by_sla" type="radio">
                                    <label for="department_type_sla"
                                        class="form-check-label bg-transparent mt-2 ms-1 fs-5">By
                                        SLA</label>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-12">
                <div class="tabLowerTrc1 rounded my-1 px-4 py-1 h-100">
                    <div class="w-250px d-block">
                        <label class="serviceHeading">Airline Filter Criteria</label>
                    </div>
                    <div class="row">
                        <div class="col my-3">
                            <div class="d-flex">
                                <div class="d-flex">
                                    <input class="h-25px" id="airline_type_with_staff" value="with_staff"
                                        name="airline_type" type="radio">
                                    <label for="airline_type_with_staff"
                                        class="form-check-label bg-transparent mt-2 text-nowrap fs-5">With
                                        Preffered Staff</label>
                                </div>
                                <div class="d-flex">
                                    <input class="h-25px" id="airline_type_without_staff" value="without_staff"
                                        name="airline_type" type="radio">
                                    <label for="airline_type_without_staff"
                                        class="form-check-label bg-transparent mt-2 text-nowrap fs-5">Without
                                        Preffered Staff</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Shift Roster</label>
            </div>
            <div class="row">
                <div class="col-3 my-3">
                    <div class="">
                        <label class="fs-7 mb-0 ms-2" for="">Shift Department</label>
                        <select autocomplete="off" class="input rounded h-25px" id="shift_department"
                            name="shift_department[]" data-allow-clear="true" data-close-on-select="false"
                            data-placeholder="Select Department" multiple="multiple">
                            <option value="select-all">Select all</option>
                            @foreach ($departments as $department)
                                <option data-id="{{ $department->id }}" data-name="{{ $department->abbr }}"
                                    value="{{ $department->id }}">
                                    {{ $department->name }}</option>
                            @endforeach

                        </select>
                    </div>
                </div>
                <div class="col-3 my-3">
                    <div class="">
                        <label class="fs-7 mb-0 ms-2" for="">Select Employee</label>
                        <select autocomplete="off" class="input rounded h-25px" id="shift_employee"
                            name="shift_employee[]" data-allow-clear="true" data-close-on-select="false"
                            data-placeholder="Select Employee" multiple="multiple">
                            <option value="select-all">Select all</option>
                            <option data-id="" data-name="" value=""></option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="main-shift-container row">

            </div>

        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Terminal Setting</label>
            </div>
            <div class="col-lg-2 col-sm-6 my-3 d-flex align-items-center">
                <input class="mt-5" id="terminal_setting" name="terminal_setting" value="yes" type="checkbox">
                <label class="fs-5 mb-0 mt-3 text-nowrap" for="">Apply Terminal settings</label>
            </div>
            <div id="MainTerminalContainer">
                <div class="row distance-row TerminalContainer">
                    <div class="col-lg-3 col-sm-6 my-3">
                        <label class="fs-7 mb-0 ms-2" for="">From</label>
                        <select id="terminal_from" name="terminal_from[]" class="input rounded h-25px">

                        </select>
                    </div>
                    <div class="col-lg-3 col-sm-6 my-3">
                        <label class="fs-7 mb-0 ms-2" for="">To</label>
                        <select id="terminal_to" name="terminal_to[]" class="input rounded h-25px">

                        </select>
                    </div>
                    <div class="col-lg-3 col-sm-6 my-3">
                        <label class="fs-7 mb-0 ms-2" for="">Time (MIns)</label>
                        <input type="number" name="time[]" class="input rounded h-25px" value="">
                    </div>
                    <div class="col-1 mt-5 d-flex justify-content-center">
                        <button type="button" class="button ms-1 border-0 bg-transparent add-terminal-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                <path
                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                    stroke-width="1.5"></path>
                                <path d="M8 12H16" stroke-width="1.5"></path>
                                <path d="M12 16V8" stroke-width="1.5"></path>
                            </svg>
                        </button>
                        <button type="button" class="button border-0 bg-transparent px-0 remove-terminal-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

        </div>
        <div class="tabLowerTrc1 rounded my-5 mx-1 px-4 py-1">
            <div class="w-250px d-block">
                <label class="serviceHeading">Position Setting</label>
            </div>
            <div class="row">
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Hidden Position</label>
                    <select autocomplete="off" class="input rounded h-25px" id="hidden_position_id"
                        name="hidden_position_id[]" data-allow-clear="true" data-close-on-select="false"
                        data-placeholder="Select Position" multiple="multiple">
                        <option value="select-all">Select all</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}">
                                {{ $position->name }}</option>
                        @endforeach

                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 my-3">
                    <label class="fs-7 mb-0 ms-2" for="">Exempt Position</label>
                    <select autocomplete="off" class="input rounded h-25px" id="exempt_position_id"
                        name="exempt_position_id[]" data-allow-clear="true" data-close-on-select="false"
                        data-placeholder="Select Position" multiple="multiple">
                        <option value="select-all">Select all</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}">
                                {{ $position->name }}</option>
                        @endforeach

                    </select>
                </div>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            let departments = @json($department->pluck('name', 'id'));
            let shifts = @json($shifts);
            // Global tracking object
            let shiftDepartmentTracker = {
                previousValues: [],
                currentValues: [],
                initialized: false,

                init: function() {
                    this.previousValues = $('#shift_department').val() || [];
                    this.currentValues = [...this.previousValues];
                    this.initialized = true;
                },

                getChanges: function() {
                    const added = this.currentValues.filter(val =>
                        !this.previousValues.includes(val)
                    );
                    const removed = this.previousValues.filter(val =>
                        !this.currentValues.includes(val)
                    );

                    return {
                        added: added,
                        removed: removed,
                        previous: [...this.previousValues],
                        current: [...this.currentValues]
                    };
                },

                update: function(newValues) {
                    this.previousValues = [...this.currentValues];
                    this.currentValues = newValues || [];

                    const changes = this.getChanges();

                    return changes;
                }
            };

            $(document).ready(function() {
                let departmentsShifts = {};

                // Initialize tracker



                function MultiSelect2(element) {
                    $(element).select2({
                        dropdownAutoWidth: true,
                        closeOnSelect: false,
                        templateSelection: function(data) {
                            if (data.id === 'select-all') return data.text; // don't show × for select-all
                            return data.text;
                        }
                    });

                    $(element).on('select2:select', function(e) {
                        const selectedValue = e.params.data.id;
                        const $select = $(this);

                        if (selectedValue === "select-all") {
                            $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                                true);
                            $select.trigger('change');
                            $select.select2("close");
                        }
                    });

                    $(element).on('change', function() {
                        const $select = $(this);
                        const allOptions = $select.find('option:not([value="select-all"])');
                        const selectedOptions = $select.find('option:not([value="select-all"]):selected')
                            .length;
                        const allSelected = selectedOptions === allOptions.length;

                        if (allSelected) {
                            $select.find('option[value="select-all"]').prop('selected', true).text(
                                "Select All");
                        } else {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        const anyOptionUnselected = allOptions.toArray().some(option => !option.selected);
                        if (anyOptionUnselected) {
                            $select.find('option[value="select-all"]').prop('selected', false).text(
                                "Select All");
                        }

                        // Show count like "3 selected"
                        if (selectedOptions > 0) {
                            $select.next('span.select2').find('ul').html(
                                `<li class="select2-selection__choice">${selectedOptions} selected</li>`
                            );
                        } else {
                            $select.next('span.select2').find('ul').html('');
                        }
                    });
                }

                MultiSelect2('#exclude_service_id')
                MultiSelect2('#single_line_service_id')
                MultiSelect2('#shift_department')
                MultiSelect2('#hidden_position_id')
                MultiSelect2('#exempt_position_id')


                setTimeout(() => {
                    $('#exclude_service_id').trigger('change')
                    $('#single_line_service_id').trigger('change')
                    $('#shift_employee').trigger('change')
                }, 500);

                $('#assigned_service_id').select2()


                $('#break_type').select2()

                function reportingTimeSLASelect() {
                    $('select[name="reporting_time_sla[]"]').each(function() {
                        $(this).select2({
                            placeholder: 'Select Service',
                            dropdownAutoWidth: true,

                        });
                    });
                }
                reportingTimeSLASelect();


                // Function to update the container counter


                // Add new container
                $(document).on('click', '.add-reporting-time-sla-btn', function() {
                    const originalContainer = $('.reporting-time-sla-container:first');

                    const clonedContainer = originalContainer.clone(false);

                    clonedContainer.find('input[type="number"]').val('');
                    clonedContainer.find('select').val('');

                    clonedContainer.find('.select2-container').remove();
                    clonedContainer.find('select')
                        .removeClass('select2-hidden-accessible')
                        .removeAttr('data-select2-id')

                    // Add to container group
                    $('#reportingSlaContainerGroup').append(clonedContainer);
                    reportingTimeSLASelect();

                    // Re-initialize Select2 on the NEW select element only

                });

                $(document).on('click', '.remove-reporting-time-sla-btn', function() {
                    const $container = $(this).closest('.reporting-time-sla-container');

                    if ($('.reporting-time-sla-container').length > 1) {
                        $container.remove();
                    } else {
                        alert('At least one SLA container must remain.');
                    }
                });

                function ReportingTimeInitialize(val = null) {
                    if (val != null) {
                        if (val == 'by_sla') {
                            $('select[name="reporting_time_sla[]"]').each(function() {
                                $(this).prop('disabled', false)
                            });
                            $('input[name="reporting_time_sla_time[]"]').each(function() {
                                $(this).removeAttr('readonly')
                            });
                            $('button.add-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', false)
                            });
                            $('button.remove-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', false)
                            });


                            $('#reporting_start_of_duty').prop('readonly', true);
                            $('#reporting_start_of_duty').val('');
                        } else if (val == 'all_slas') {
                            $('select[name="reporting_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                                $(this).prop('disabled', true)
                            });
                            $('input[name="reporting_time_sla_time[]"]').each(function() {
                                $(this).val('')
                                $(this).prop('readonly', true);
                            });
                            $('button.add-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('button.remove-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('#reportingSlaContainerGroup').children('.reporting-time-sla-container:not(:first)')
                                .remove();

                            $('#reporting_start_of_duty').removeAttr('readonly')
                        } else {
                            $('select[name="reporting_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                                $(this).prop('disabled', true)
                            });
                            $('input[name="reporting_time_sla_time[]"]').each(function() {
                                $(this).val('')
                                $(this).prop('readonly', true);
                            });
                            $('button.add-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('button.remove-reporting-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('#reportingSlaContainerGroup').children('.reporting-time-sla-container:not(:first)')
                                .remove();

                            $('#reporting_start_of_duty').prop('readonly', true);
                        }
                    }

                }

                function StartReportingTimeInitialize() {
                    $('select[name="reporting_time_sla[]"]').each(function() {
                        $(this).val('').trigger('change')
                        $(this).prop('disabled', true)
                    });
                    $('input[name="reporting_time_sla_time[]"]').each(function() {
                        $(this).val('')
                        $(this).prop('readonly', true);
                    });
                    $('button.add-reporting-time-sla-btn').each(function() {
                        $(this).prop('disabled', true)
                    });
                    $('button.remove-reporting-time-sla-btn').each(function() {
                        $(this).prop('disabled', true)
                    });
                    $('#reportingSlaContainerGroup').children('.reporting-time-sla-container:not(:first)')
                        .remove();

                    $('#reporting_start_of_duty').prop('readonly', true);
                }

                $(document).on('change', '.reporting-time-variance', function() {
                    let val = $(this).val()

                    if (val == 'by_sla') {
                        $('select[name="reporting_time_sla[]"]').each(function() {
                            $(this).prop('disabled', false)
                        });
                        $('input[name="reporting_time_sla_time[]"]').each(function() {
                            $(this).removeAttr('readonly')
                        });
                        $('button.add-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', false)
                        });
                        $('button.remove-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', false)
                        });


                        $('#reporting_start_of_duty').prop('readonly', true);
                        $('#reporting_start_of_duty').val('');
                    } else if (val == 'all_slas') {
                        $('select[name="reporting_time_sla[]"]').each(function() {
                            $(this).val('').trigger('change')
                            $(this).prop('disabled', true)
                        });
                        $('input[name="reporting_time_sla_time[]"]').each(function() {
                            $(this).val('')
                            $(this).prop('readonly', true);
                        });
                        $('button.add-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('button.remove-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('#reportingSlaContainerGroup').children('.reporting-time-sla-container:not(:first)')
                            .remove();

                        $('#reporting_start_of_duty').removeAttr('readonly')
                    } else {
                        $('select[name="reporting_time_sla[]"]').each(function() {
                            $(this).val('').trigger('change')
                            $(this).prop('disabled', true)
                        });
                        $('input[name="reporting_time_sla_time[]"]').each(function() {
                            $(this).val('')
                            $(this).prop('readonly', true);
                        });
                        $('button.add-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('button.remove-reporting-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('#reportingSlaContainerGroup').children('.reporting-time-sla-container:not(:first)')
                            .remove();

                        $('#reporting_start_of_duty').prop('readonly', true);
                    }

                })


                // Initialize container count



                function releaseTimeSLASelect() {
                    $('select[name="release_time_sla[]"]').each(function() {
                        $(this).select2({
                            placeholder: 'Select Service',
                            dropdownAutoWidth: true,

                        });
                    });
                }
                releaseTimeSLASelect();




                // Add new container
                $(document).on('click', '.add-release-time-sla-btn', function() {
                    const originalContainer = $('.release-time-sla-container:first');

                    const clonedContainer = originalContainer.clone(false);

                    clonedContainer.find('input[type="number"]').val('');
                    clonedContainer.find('select').val('');

                    clonedContainer.find('.select2-container').remove();
                    clonedContainer.find('select')
                        .removeClass('select2-hidden-accessible')
                        .removeAttr('data-select2-id')

                    // Add to container group
                    $('#releaseSlaContainerGroup').append(clonedContainer);
                    releaseTimeSLASelect();


                });

                $(document).on('click', '.remove-release-time-sla-btn', function() {
                    const $container = $(this).closest('.release-time-sla-container');

                    if ($('.release-time-sla-container').length > 1) {
                        $container.remove();
                    } else {
                        alert('At least one SLA container must remain.');
                    }
                });

                function ReleaseTimeInitialize(val = null) {
                    if (val != null) {
                        if (val == 'by_sla') {
                            $('select[name="release_time_sla[]"]').each(function() {
                                $(this).prop('disabled', false)
                            });
                            $('input[name="release_time_sla_time[]"]').each(function() {
                                $(this).removeAttr('readonly')
                            });
                            $('button.add-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', false)
                            });
                            $('button.remove-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', false)
                            });


                            $('#release_start_of_duty').prop('readonly', true);
                            $('#release_start_of_duty').val('');
                        } else if (val == 'all_slas') {
                            $('select[name="release_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                                $(this).prop('disabled', true)
                            });
                            $('input[name="release_time_sla_time[]"]').each(function() {
                                $(this).val('')
                                $(this).prop('readonly', true);
                            });
                            $('button.add-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('button.remove-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('#releaseSlaContainerGroup').children('.release-time-sla-container:not(:first)')
                                .remove();

                            $('#release_start_of_duty').removeAttr('readonly')
                        } else {
                            $('select[name="release_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                                $(this).prop('disabled', true)
                            });
                            $('input[name="release_time_sla_time[]"]').each(function() {
                                $(this).val('')
                                $(this).prop('readonly', true);
                            });
                            $('button.add-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('button.remove-release-time-sla-btn').each(function() {
                                $(this).prop('disabled', true)
                            });
                            $('#releaseSlaContainerGroup').children('.release-time-sla-container:not(:first)')
                                .remove();

                            $('#release_start_of_duty').prop('readonly', true);
                        }
                    }

                }

                function StartReleaseTimeInitialize() {
                    $('select[name="release_time_sla[]"]').each(function() {
                        $(this).val('').trigger('change')
                        $(this).prop('disabled', true)
                    });
                    $('input[name="release_time_sla_time[]"]').each(function() {
                        $(this).val('')
                        $(this).prop('readonly', true);
                    });
                    $('button.add-release-time-sla-btn').each(function() {
                        $(this).prop('disabled', true)
                    });
                    $('button.remove-release-time-sla-btn').each(function() {
                        $(this).prop('disabled', true)
                    });
                    $('#releaseSlaContainerGroup').children('.release-time-sla-container:not(:first)')
                        .remove();

                    $('#release_start_of_duty').prop('readonly', true);
                }

                $(document).on('change', '.release-time-variance', function() {
                    let val = $(this).val()
                    if (val == 'by_sla') {
                        $('select[name="release_time_sla[]"]').each(function() {
                            $(this).prop('disabled', false)
                        });
                        $('input[name="release_time_sla_time[]"]').each(function() {
                            $(this).removeAttr('readonly')
                        });
                        $('button.add-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', false)
                        });
                        $('button.remove-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', false)
                        });


                        $('#release_start_of_duty').prop('readonly', true);
                        $('#release_start_of_duty').val('');
                    } else if (val == 'all_slas') {
                        $('select[name="release_time_sla[]"]').each(function() {
                            $(this).val('').trigger('change')
                            $(this).prop('disabled', true)
                        });
                        $('input[name="release_time_sla_time[]"]').each(function() {
                            $(this).val('')
                            $(this).prop('readonly', true);
                        });
                        $('button.add-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('button.remove-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('#releaseSlaContainerGroup').children('.release-time-sla-container:not(:first)')
                            .remove();

                        $('#release_start_of_duty').removeAttr('readonly')
                    } else {
                        $('select[name="release_time_sla[]"]').each(function() {
                            $(this).val('').trigger('change')
                            $(this).prop('disabled', true)
                        });
                        $('input[name="release_time_sla_time[]"]').each(function() {
                            $(this).val('')
                            $(this).prop('readonly', true);
                        });
                        $('button.add-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('button.remove-release-time-sla-btn').each(function() {
                            $(this).prop('disabled', true)
                        });
                        $('#releaseSlaContainerGroup').children('.release-time-sla-container:not(:first)')
                            .remove();

                        $('#release_start_of_duty').prop('readonly', true);
                    }

                })






                $('#selected_handling_airports').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                // disable on load
                $('#selected_handling_airports').prop('disabled', true).multiselect('reload');

                // toggle with checkbox
                $('#toggle_airports').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('#selected_handling_airports').prop('disabled', false).multiselect('reload');
                    } else {
                        $('#selected_handling_airports').prop('disabled', true).multiselect('reload');

                        // Reset to the active tab airport
                        var activeAirportId = $('.airport-tab.active').data('airport-id');
                        $('#selected_handling_airports').val([activeAirportId]).multiselect('reload');
                    }
                });

                var firstAirportTab = $('.airport-tab').first();
                firstAirportTab.addClass('active');
                var firstAirportId = firstAirportTab.data('airport-id');
                $('#selected_handling_airports').val([firstAirportId]).multiselect('reload');
                fetchAirportRosterSetting(firstAirportId);


                $('.airport-tab').on('click', function() {
                    $('.airport-tab').removeClass('active');
                    $(this).addClass('active');

                    var airportId = $(this).data('airport-id');

                    // Only auto-update dropdown if toggle is OFF
                    if (!$('#toggle_airports').is(':checked')) {
                        $('#selected_handling_airports').val([airportId]).multiselect('reload');
                    }

                    fetchAirportRosterSetting(airportId);
                });
                // Ensure default active airport is always selected
                const defaultAirportId = $('.airport-tab.active').data('airport-id');
                if (defaultAirportId) {
                    $('#selected_handling_airports').val([defaultAirportId]);
                    $('#selected_handling_airports').multiselect('refresh');
                }

                let AirportTerminal = [];

                function fetchAirportRosterSetting(airportId) {

                    $.ajax({
                        url: "{{ route('hr.roster.settings.fetch') }}",
                        type: 'GET',
                        data: {
                            airport_id: airportId,
                        },
                        success: function(response) {
                            $('#roster-setting-form')[0].reset();
                            $('#exclude_service_id').val('').trigger(
                                'change');
                            $('#single_line_service_id').val('')
                                .trigger('change');
                            $('#shift_department').val('')
                                .trigger('change');
                            $('#shift_employee').val('')
                                .trigger('change');
                            $('#assigned_service_id').val('').trigger('change');
                            $('select[name="reporting_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                            });
                            $('#reportingSlaContainerGroup').children(
                                    '.reporting-time-sla-container:not(:first)')
                                .remove();
                            StartReportingTimeInitialize();

                            $('select[name="release_time_sla[]"]').each(function() {
                                $(this).val('').trigger('change')
                            });
                            $('#releaseSlaContainerGroup').children(
                                    '.release-time-sla-container:not(:first)')
                                .remove();
                            StartReleaseTimeInitialize();

                            $('#MainTerminalContainer').children(
                                    '.TerminalContainer:not(:first)')
                                .remove();


                            $('#selected_handling_airports').val([airportId]).multiselect('reload');

                            $('#allowed_gap').val(response['setting']?.allowed_gap);
                            $('#minimum_duty_hours').val(response['setting']?.minimum_duty_hours);
                            $('#maximum_duty_hours').val(response['setting']?.maximum_duty_hours);
                            if (response['setting']?.allowed_overlapping == 'yes') {
                                $('#allowed_overlapping_yes').prop('checked', true);
                            } else if (response['setting']?.allowed_overlapping == 'no') {
                                $('#allowed_overlapping_no').prop('checked', true);

                            }

                            $('#allowed_overlapping_minutes').val(response['setting']
                                ?.allowed_overlapping_minutes);
                            $('#break_time').val(response['setting']?.break_time);
                            $('#min_duty_before_break').val(response['setting']?.min_duty_before_break);

                            if (response['setting']?.exclude_services) {
                                $('#exclude_service_id').val(JSON.parse(response['setting']
                                        ?.exclude_services))
                                    .trigger(
                                        'change');
                            }

                            if (response['setting']
                                ?.single_line_services) {
                                $('#single_line_service_id').val(JSON.parse(response['setting']
                                        ?.single_line_services))
                                    .trigger('change');
                            }

                            if (response['setting']?.department_shifts) {
                                let shiftData = JSON.parse(response['setting']?.department_shifts);

                                departmentsShifts = shiftData.reduce((acc, item) => {
                                    acc[item.department_id] = item.shifts;
                                    return acc;
                                }, {});

                            } else {
                                departmentsShifts = {};
                            }

                            if (response['setting']
                                ?.shift_department) {
                                shiftDepartmentTracker.init();
                                $('#shift_department').val(JSON.parse(response['setting']
                                        ?.shift_department))
                                    .trigger('change');

                            }

                            if (response['setting']?.assigned_services) {
                                $('#assigned_service_id').val(response['setting'].assigned_services)
                                    .trigger(
                                        'change');

                            }

                            if (response['setting']?.break_type) {

                                $('#break_type').val(response['setting'].break_type).trigger('change');
                            }

                            if (response['setting']?.flight_group == 1) {
                                $('#group_flight_yes').prop('checked', true)
                            } else if (response['setting']?.flight_group == 0) {
                                $('#group_flight_no').prop('checked', true)

                            }

                            if (response['setting']?.reporting_type == 'all_slas') {
                                $('#reporting_start_of_duty').val(response['setting']?.reporting_minutes);
                                $('#reporting_time_variance_duty').prop('checked', true)
                            } else if (response['setting']?.reporting_type == 'by_sla') {
                                const dataObject = response['setting']?.reporting_slas ? JSON.parse(
                                    response['setting']?.reporting_slas) : {};
                                const entries = Object.entries(dataObject);

                                entries.forEach(function(item) {
                                    const data = item;

                                    const originalContainer = $(
                                        '.reporting-time-sla-container:first');
                                    const clonedContainer = originalContainer.clone(false);

                                    clonedContainer.find('.select2-container').remove();
                                    clonedContainer.find('select')
                                        .removeClass('select2-hidden-accessible')
                                        .removeAttr('data-select2-id')

                                    $('#reportingSlaContainerGroup').append(clonedContainer);
                                    reportingTimeSLASelect();

                                    clonedContainer.find('select[name="reporting_time_sla[]"]').val(
                                        data[0]).trigger('change');
                                    clonedContainer.find('input[name="reporting_time_sla_time[]"]')
                                        .val(data[1]);
                                });
                                $('.reporting-time-sla-container:first').remove();
                                $('#reporting_time_variance_sla').prop('checked', true)
                            } else {
                                $('#reporting_time_variance_default').prop('checked', true)
                            }

                            ReportingTimeInitialize(response['setting']?.reporting_type)


                            if (response['setting']?.release_type == 'all_slas') {
                                $('#release_start_of_duty').val(response['setting']?.release_minutes);
                                $('#release_time_variance_duty').prop('checked', true)
                            } else if (response['setting']?.release_type == 'by_sla') {
                                const dataObject = response['setting']?.release_slas ? JSON.parse(response[
                                    'setting']?.release_slas) : {};
                                const entries = Object.entries(dataObject);

                                entries.forEach(function(item) {
                                    const data = item;


                                    const originalContainer = $(
                                        '.release-time-sla-container:first');
                                    const clonedContainer = originalContainer.clone(false);

                                    clonedContainer.find('.select2-container').remove();
                                    clonedContainer.find('select')
                                        .removeClass('select2-hidden-accessible')
                                        .removeAttr('data-select2-id')

                                    $('#releaseSlaContainerGroup').append(clonedContainer);
                                    releaseTimeSLASelect();

                                    clonedContainer.find('select[name="release_time_sla[]"]').val(
                                        data[0]).trigger('change');
                                    clonedContainer.find('input[name="release_time_sla_time[]"]')
                                        .val(data[1]);
                                });
                                $('.release-time-sla-container:first').remove();
                                $('#release_time_variance_sla').prop('checked', true)
                            } else {
                                $('#release_time_variance_default').prop('checked', true)
                            }


                            ReleaseTimeInitialize(response['setting']?.release_type)


                            if (response['setting']?.department_type == 'by_staff') {
                                $('#department_type_staff').prop('checked', true)
                            } else if (response['setting']?.department_type == 'by_sla') {
                                $('#department_type_sla').prop('checked', true)

                            }

                            if (response['setting']?.airline_type == 'with_staff') {
                                $('#airline_type_with_staff').prop('checked', true)
                            } else if (response['setting']?.airline_type == 'without_staff') {
                                $('#airline_type_without_staff').prop('checked', true)

                            }

                            if (response['setting']?.terminal_setting == 1) {
                                $('#terminal_setting').prop('checked', true)
                            } else {
                                $('#terminal_setting').prop('checked', false)

                            }


                            populateTerminalDropdowns(response['airportTerminals'])
                            if (response['airportTerminalData'] && response[
                                    'airportTerminalData'].length > 0) {
                                response['airportTerminalData'].forEach(function(terminalData, index) {
                                    if (index > 0) {
                                        cloneTerminalContainer(terminalData, response[
                                            'airportTerminals']);
                                    } else {
                                        updateTerminalContainer($('.TerminalContainer')
                                            .first(), terminalData, response['airportTerminals']
                                        );
                                    }
                                });
                            }

                            AirportTerminal = response['airportTerminals'];

                            if (response['setting']
                                ?.hidden_positions) {
                                $('#hidden_position_id').val(JSON.parse(response['setting']
                                        ?.hidden_positions))
                                    .trigger('change');
                            }
                            if (response['setting']
                                ?.exempt_positions) {
                                $('#exempt_position_id').val(JSON.parse(response['setting']
                                        ?.exempt_positions))
                                    .trigger('change');
                            }

                            if (response['employees']) {
                                let employeeSelect = $('#shift_employee');
                                employeeSelect.empty();
                                employeeSelect.append($('<option>', {
                                    value: "select-all",
                                    text: "Select All"
                                }));


                                response['employees'].forEach(function(item) {
                                    let option = `<option value="${item.id}">${item.name}</option>`;
                                    employeeSelect.append(option);
                                })
                            }

                            MultiSelect2('#shift_employee');


                            if (response['setting']
                                ?.shift_employee) {
                                $('#shift_employee').val(JSON.parse(response['setting']
                                        ?.shift_employee))
                                    .trigger('change');
                            }


                        },
                        error: function(xhr) {
                            console.error("Error fetching airport fields:", xhr.responseText);
                        }
                    });

                }

                function cloneTerminalContainer(terminalData = null, airportTerminals = null) {
                    var originalContainer = $('.TerminalContainer:first');
                    var newContainer = originalContainer.clone();

                    newContainer.removeAttr('id');
                    newContainer.find('select, input').each(function() {
                        var name = $(this).attr('name');
                        $(this).attr('name', name);
                    });

                    newContainer.find('input[type="number"]').val('');

                    $('#MainTerminalContainer').append(newContainer);

                    populateSingleContainerDropdowns(newContainer, airportTerminals);

                    if (terminalData) {
                        updateTerminalContainer(newContainer, terminalData);
                    }
                }

                function populateTerminalDropdowns(airportTerminals) {
                    $('.TerminalContainer').each(function() {
                        populateSingleContainerDropdowns($(this), airportTerminals);
                    });
                }

                function populateSingleContainerDropdowns(container, airportTerminals) {
                    var fromSelect = container.find('select[name="terminal_from[]"]');
                    var toSelect = container.find('select[name="terminal_to[]"]');

                    fromSelect.empty();
                    toSelect.empty();

                    fromSelect.append($('<option>', {
                        value: "",
                        text: "Select Terminal"
                    }));
                    toSelect.append($('<option>', {
                        value: "",
                        text: "Select Terminal"
                    }));
                    airportTerminals.forEach(function(terminal) {
                        fromSelect.append($('<option>', {
                            value: terminal,
                            text: terminal
                        }));

                        toSelect.append($('<option>', {
                            value: terminal,
                            text: terminal
                        }));
                    });
                }

                function updateTerminalContainer(container, data, airportTerminals) {
                    container.find('select[name="terminal_from[]"]').val(data.terminal_from);
                    container.find('select[name="terminal_to[]"]').val(data.terminal_to);
                    container.find('input[name="time[]"]').val(data.distance);
                }

                $(document).on('click', '.add-terminal-btn', function() {
                    cloneTerminalContainer(null, AirportTerminal);
                });

                $(document).on('click', '.remove-terminal-btn',
                    function() {
                        if ($('.TerminalContainer').length > 1) {
                            $(this).closest('.TerminalContainer').remove();
                        }
                    });


                $('#roster-setting-form').on('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);

                    let selected_handling_airports = $('#selected_handling_airports').val();
                    if (selected_handling_airports && selected_handling_airports.length > 0) {
                        selected_handling_airports.forEach(function(id) {
                            formData.append('selected_handling_airports[]', id);
                        });
                    }

                    let result = prepareDepartmentData();
                    if (!result.isValid) {
                        return;
                    }
                    formData.append('departments', JSON.stringify(result.data.departments))

                    $.ajax({
                        url: "{{ route('hr.roster.settings.store') }}",
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#flash-message-container').html(response.flasher);
                        },
                        error: function(xhr) {
                            $('#response-message').text('Something went wrong.').css('color',
                                'red');
                        }
                    });
                });

                function prepareDepartmentData() {
                    let data = {
                        'departments': []
                    };

                    let isValid = true;
                    let elements = $('.shift-department');

                    elements.each(function(index, el) {
                        let $dept = $(el);
                        let departmentId = $dept.find('input[name="shift_department_ids[]"]').val();
                        let departmentName = $dept.find('.department-name').text() ||
                            `Department ${departmentId}`;

                        let shiftRows = $dept.find('.shift-row');
                        let shifts = [];
                        let usedShifts = new Set();

                        if (shiftRows.length === 0) {
                            isValid = false;
                            renderFlasher('error', 'Error',
                                `Department ${departmentName} must have at least one shift`);
                            return false;
                        }

                        shiftRows.each(function(shiftIndex, shiftEl) {
                            let $shift = $(shiftEl);
                            let shiftId = $shift.find('select[name^="department_shift_select[]"]')
                                .val();
                            let shiftName = $shift.find('select[name^="department_shift_select[]"]')
                                .find('option:selected')
                                .data(
                                    'name');
                            let requiredStaff = $shift.find(
                                    'input[name^="shift_required_staff"][type="number"]')
                                .val();


                            if (!shiftName || !requiredStaff) {
                                isValid = false;
                                renderFlasher('error', 'Error',
                                    `Department ${departmentName}: Shift ${shiftIndex + 1} must have both shift type and staff count`
                                );
                                return false;

                            }

                            if (usedShifts.has(shiftName)) {
                                isValid = false;
                                renderFlasher('error', 'Error',
                                    `Department ${departmentName}: Shift "${shiftName}" cannot be added multiple times`
                                );
                                return false;

                            }

                            usedShifts.add(shiftName);

                            // Remove error class if valid
                            $shift.removeClass('error');

                            shifts.push({
                                'shift_id': shiftId,
                                'required_staff': parseInt(requiredStaff)
                            });
                        });

                        if (!isValid) {
                            return false;
                        }
                        if (shifts.length > 0) {
                            data.departments.push({
                                'department_id': departmentId,
                                'department_name': departmentName,
                                'shifts': shifts
                            });
                        }
                    });

                    return {
                        data: data,
                        isValid: isValid,
                    };
                }

                function removeDepartmentContainer(departmentId) {
                    const $container = $(`#shift-department-${departmentId}`);
                    if ($container.length > 0) {
                        $container.remove();
                    }
                }

                // SHift Department Work Here

                function MainShiftDepartmentContainerHTML(departmentId, departmentName) {


                    let ShiftElement = '';

                    if (Object.keys(departmentsShifts).length > 0 && departmentsShifts[parseInt(departmentId)]) {
                        let allShifts = departmentsShifts[parseInt(departmentId)] ?? [];
                        allShifts.forEach((data) => {
                            let optionHtml = '';

                            if (shifts.length > 0) {
                                shifts.forEach((item) => {
                                    optionHtml +=
                                        `<option data-name="${item.shift_name}" ${(item.id == data.shift_id) ? 'selected' : ''} value="${item.id}">${item.shift_name}</option>`;
                                })
                            }

                            ShiftElement += `<div class="shift-row row mx-1">
                                    <div class="col-5 my-3">
                                        <div class="">
                                            <label class="fs-7 mb-0 ms-2" for="">Shift</label>
                                            <select autocomplete="off" class="input rounded h-25px department_shift_select" id=""
                                                name="department_shift_select[]" data-placeholder="Select Shift">
                                                <option value="">Select Shift</option>
                                                ${optionHtml}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-5 my-3">
                                        <div class="">
                                            <label class="fs-7 mb-0 ms-2" for="">Required Staff</label>
                                            <input class="input rounded h-25px" name="shift_required_staff" type="number" value="${data.required_staff}">
                                        </div>
                                    </div>
                                    <div class="col-2 mt-5 d-flex">
                                        <button type="button" class="button border-0 bg-transparent add-shift-btn ps-1" data-dep-id="${departmentId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent px-0 remove-shift-btn" data-dep-id="${departmentId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>`
                        })

                    } else {
                        let optionHtml = '';
                        if (shifts.length > 0) {
                            shifts.forEach((item) => {
                                optionHtml +=
                                    `<option data-name="${item.shift_name}"  value="${item.id}">${item.shift_name}</option>`;
                            })
                        }

                        ShiftElement += `<div class="shift-row row mx-1">
                                    <div class="col-5 my-3">
                                        <div class="">
                                            <label class="fs-7 mb-0 ms-2" for="">Shift</label>
                                            <select autocomplete="off" class="input rounded h-25px department_shift_select" id=""
                                                name="department_shift_select[]" data-placeholder="Select Shift">
                                                <option value="">Select Shift</option>
                                                ${optionHtml}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-5 my-3">
                                        <div class="">
                                            <label class="fs-7 mb-0 ms-2" for="">Required Staff</label>
                                            <input class="input rounded h-25px" name="shift_required_staff" type="number" value="">
                                        </div>
                                    </div>
                                    <div class="col-2 mt-5 d-flex">
                                        <button type="button" class="button border-0 bg-transparent add-shift-btn ps-1" data-dep-id="${departmentId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent px-0 remove-shift-btn" data-dep-id="${departmentId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>`
                        console.log("departmentsShifts object empty hai");
                    }



                    $html = `<div class="col-6">
                    <div id="shift-department-${departmentId}" class="shift-department border border-dark border-opacity-50 mb-3">
                            <p class="ps-6 mb-0 mt-3 fw-semibold department-name">${departmentName}</p>
                            <input class="input rounded h-25px" name="shift_department_ids[]" type="hidden" value="${departmentId}">
                            <div class="child-shift-container">
                               ${ShiftElement}
                            </div>
                    </div></div>`;

                    $('.main-shift-container').append($html)
                    ApplySelect2OnShiftSelect();
                }

                $('#shift_department').on('change', function() {
                    const currentValues = $(this).val() || [];

                    const changes = shiftDepartmentTracker.update(currentValues);



                    if (changes.added.length > 0) {
                        handleAddedDepartments(changes.added);
                    }

                    if (changes.removed.length > 0) {
                        handleRemovedDepartments(changes.removed);
                    }
                    if (currentValues.length > 0) {
                        ShiftDepartment = [...currentValues];

                    }
                });

                function handleAddedDepartments(addedValues) {
                    addedValues.forEach(deptId => {


                        console.log(departments[deptId])
                        if (departments[deptId]) {
                            const deptName = departments[deptId];
                            MainShiftDepartmentContainerHTML(deptId, deptName);

                        }
                    });
                }

                // Handle removed departments
                function handleRemovedDepartments(removedValues) {
                    removedValues.forEach(deptId => {
                        removeDepartmentContainer(deptId);
                    });
                }

                function ApplySelect2OnShiftSelect() {
                    $('select[name="department_shift_select[]"]').each(function() {
                        $(this).select2({
                            placeholder: 'Select Shift',
                            dropdownAutoWidth: true,
                        });
                    })
                }

                function DepartmentShiftRowHTML(deptId) {
                    let optionHtml = '';

                    if (shifts.length > 0) {
                        shifts.forEach((item) => {
                            optionHtml +=
                                `<option data-name="${item.shift_name}" value="${item.id}">${item.shift_name}</option>`;
                        })
                    }

                    return `<div class="shift-row row mx-1">
                                <div class="col-5 my-3">
                                    <div class="">
                                        <label class="fs-7 mb-0 ms-2" for="">Shift</label>
                                        <select autocomplete="off" class="input rounded h-25px department_shift_select" id=""
                                            name="department_shift_select[]" data-placeholder="Select Shift">
                                            <option value="">Select Shift</option>
                                            ${optionHtml}
                                        </select>
                                    </div>
                                </div>
                                    <div class="col-5 my-3">
                                        <div class="">
                                            <label class="fs-7 mb-0 ms-2" for="">Required Staff</label>
                                            <input class="input rounded h-25px" name="shift_required_staff" type="number">
                                        </div>
                                    </div>
                                    <div class="col-2 mt-5 d-flex">
                                        <button type="button" class="button border-0 bg-transparent add-shift-btn ps-1" data-dep-id="${deptId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent px-0 remove-shift-btn" data-dep-id="${deptId}">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>`;


                }

                $(document).on('click', '.add-shift-btn', function() {
                    const deptId = $(this).data('dep-id');
                    const currentShiftCount = $(`#shift-department-${deptId} .child-shift-container .shift-row`)
                        .length
                    if (currentShiftCount >= shifts.length) {
                        renderFlasher('error', 'Error',
                            `You can only add maximum ${shifts.length} shifts per department!`)
                        return;

                    }
                    let shiftHTML = DepartmentShiftRowHTML(deptId);
                    $(`#shift-department-${deptId} .child-shift-container`).append(shiftHTML);
                    ApplySelect2OnShiftSelect();
                })

                $(document).on('click', '.remove-shift-btn', function() {
                    const deptId = $(this).data('dep-id');
                    const currentShiftCount = $(`#shift-department-${deptId} .child-shift-container .shift-row`)
                        .length
                    if (currentShiftCount > 1) {
                        $(this).closest('.shift-row').remove();
                    }
                })




            })
        </script>
    @endpush
</x-default-layout>
