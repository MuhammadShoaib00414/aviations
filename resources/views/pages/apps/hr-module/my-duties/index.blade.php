<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        My Duties
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#" class="w-200px">My Duties</a></li>
            </ul>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-4" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="false" data-bs-toggle="tab" href="#RosterDuties"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 active"
               tabindex="-1">
                Roster Duties
            </a>
        </li>
        <li class="nav-item-inner" role="presentation">
            <a role="tab" aria-selected="true" href="#OfficeDuties" data-bs-toggle="tab"
               class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-1 text-dark rounded border-0 ">
                Office Duties
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active" id="RosterDuties">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative ">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="services-search-input" class="input rounded py-2 w-250px ps-15"
                               placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                                data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu"
                             class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                             data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                    clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                    Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                    CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                    PDF</a>
                            </div>
                        </div>
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mt-4 tableStandard" id="">
                    <thead class="text-center">
                    <tr>
                        <th class="px-5 align-middle text-center w-1">No.</th>
                        <th class="px-5" scope="col">Details</th>
                        <th class="px-5" scope="col" nowrap="nowrap">Service</th>
                        <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time</th>
                        <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time</th>
                        <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date Time</th>
                        <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date Time</th>
                        <th class="px-5" scope="col">RMKS</th>
                        <th class="px-5" scope="col">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($rosterEmployees as $rosEmployee)
                        @php
                            $rosterService = $rosEmployee->rosterService;
                            $flight = $rosterService->flight;
                            $slaService= $rosterService->slaService;
                            // dd($slaService);

                            $departureAirport = \App\Models\HRM\Airport::where('id', $flight->departure_airport_id)->first();
                            $arrivalAirport = \App\Models\HRM\Airport::where('id', $flight->arrival_airport_id)->first();

                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{$flight->flight_info}} {{ $departureAirport->iata_code}} - {{ $arrivalAirport->iata_code}}<br>
                                <div class="d-flex">
                                    @if($slaService->turnaround_service == 1)
                                        <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            TURNAROUND
                                        </div>
                                        {{date('d-M-Y h:i', strtotime($flight->scheduled_departure_time))}}
                                    @elseif($slaService->departure_service == 1)
                                        <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            DEPARTURE
                                        </div>
                                        {{date('d-M-Y h:i', strtotime($flight->scheduled_departure_time))}}
                                    @elseif ($slaService->arrival_service == 1)
                                        <div class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            ARRIVAL
                                        </div>
                                        {{date('d-M-Y h:i', strtotime($flight->scheduled_arrival_time))}}
                                    @endif

                                </div>
                            </td>
                            <td>{{ $slaService->abbr}}</td>
                            <td>{{ $rosEmployee->time_in ? date('d-M-Y h:i', strtotime($rosEmployee->time_in)) : '-' }}</td>
                            <td>{{ $rosEmployee->actual_time_in ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_in)) : '-' }}</td>
                            <td>{{ $rosEmployee->time_out ? date('d-M-Y h:i', strtotime($rosEmployee->time_out)) : '-' }}</td>
                            <td>{{ $rosEmployee->actual_time_out ? date('d-M-Y h:i', strtotime($rosEmployee->actual_time_out)) : '-' }}</td>
                            <td>{{ $rosEmployee->remark ?? '-' }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button
                                        class="editBtn inputBtn rounded"
                                        data-bs-toggle="modal"
                                        data-bs-target="#inputTime"
                                        data-roster-id="{{ $rosEmployee->id }}"
                                        data-service-name="{{ $slaService->abbr }}"
                                        data-flight-info="{{ $flight->flight_info }}"
                                        data-departure-airport="{{ $departureAirport->iata_code }}"
                                        data-arrival-airport="{{ $arrivalAirport->iata_code }}"
                                        data-planned-start="{{$rosEmployee->time_in}}"
                                        data-planned-end="{{ $rosEmployee->time_out }}">Input Actuals</button>
                                </div>
                            </td>

                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>
        </div>

        <div class="tab-pane fade" id="OfficeDuties">
            <div class="row mt-2">
                <div class="col searchCol">
                    <div class="d-flex align-items-center position-relative ">
                        <i class="ki-solid ki-magnifier fs-1 position-absolute ms-6">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        <input type="text" id="services-search-input" class="input rounded py-2 w-250px ps-15"
                            placeholder="Search">
                    </div>
                </div>
                <div class="col-sm-5 mt-1 ">
                    <div class="d-flex justify-content-end exportBtns">
                        <button type="button" class="btn btn-primary btn-sm  me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="ki-duotone ki-exit-down fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            Export Report
                        </button>
                        <div id="kt_datatable_export_menu"
                            class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-200px py-4"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="copy">Copy to
                                    clipboard</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="excel">Export as
                                    Excel</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="csv">Export as
                                    CSV</a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3" data-kt-export="pdf">Export as
                                    PDF</a>
                            </div>
                        </div>
                        <div id="kt_datatable_export_buttons" class="d-none"></div>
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
                            <th class="px-5" scope="col" nowrap="nowrap">RMKS</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Start Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">PLN-Release Date Time</th>
                            <th class="px-5" scope="col" nowrap="nowrap">ACT-Release Date Time</th>
                            <th class="px-5" scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($QueryTabData as $index => $employee)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                                <td>{{ $employee->airline_icao_code ?? 'N/A' }}</td>
                                <td>{{ $employee->condition_name ?? 'N/A' }}</td>
                                <td>{{ $employee->airline_iata_code . ' | ' . $employee->airline_iata_code }}</td>
                                <td>{{ $employee->remark ?? 'N/A' }}</td>
                                <td>{{ $employee->time_in }}</td>
                                <td>{{ $employee->actual_time_in }} </td>
                                <td>{{ $employee->time_out }}</td>
                                <td>{{ $employee->actual_time_out }} </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="editBtn rounded" data-bs-toggle="modal"
                                            data-bs-target="#OfficeInputTime-{{ $index }}"
                                            data-time_in="{{ $employee->time_in }}"
                                            data-time_out="{{ $employee->time_out }}"
                                            data-remark="{{ $employee->remark }}">
                                            Input Actuals
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal for each record with unique ID -->
                            <div class="modal fade" id="OfficeInputTime-{{ $index }}" tabindex="-1"
                                role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content bg-light">
                                        <form method="POST" action="{{ route('hr.update.actual.times') }}">
                                            @csrf
                                            <div class="modal-header darkbluebg text-white px-2 py-1">
                                                <h5 class="modal-title fs-6 text-white fw-bold">Condition Name</h5>
                                                <button type="button" class="close w-30px rounded-circle deleteBtn"
                                                    data-bs-dismiss="modal" aria-label="Close">
                                                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                                                </button>
                                            </div>
                                            <div class="modal-body py-2">
                                                <!-- Form fields for planned and actual time -->
                                                <div class="row mt-3">
                                                    <div class="w-150px">
                                                        <label class="serviceHeading">Start Time</label>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="row w-100 mt-2">
                                                            <div class="col d-flex pe-0">
                                                                <label class="w-65px">Planned</label>
                                                                <div class="input-group w-125px">
                                                                    <input type="text" name="time_in"
                                                                        autocomplete="off"
                                                                        class="input rounded w-125px"
                                                                        value="{{ $employee->time_in }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-1">
                                                                <button class="border-0 bg-transparent px-0 copyTime"
                                                                    data-time_in="{{ $employee->time_in }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none" viewBox="0 0 24 24"
                                                                        stroke-width="1.5" stroke="currentColor"
                                                                        class="size-6 h-25px">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <div class="col d-flex pe-0">
                                                                <label class="w-65px">Actual</label>
                                                                <div class="input-group w-125px">
                                                                    <input type="text" name="actual_time_in"
                                                                        id="actual_time_in" autocomplete="off"
                                                                        class="input rounded w-125px" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Similar row for time_out -->
                                                <div class="row mt-3">
                                                    <div class="w-150px">
                                                        <label class="serviceHeading">Release Time</label>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="row w-100 mt-2">
                                                            <div class="col d-flex pe-0">
                                                                <label class="w-65px">Planned</label>
                                                                <div class="input-group w-125px">
                                                                    <input type="text" name="time_out"
                                                                        id="time_out" autocomplete="off"
                                                                        class="input rounded w-125px"
                                                                        value="{{ $employee->time_out }}">
                                                                </div>
                                                            </div>
                                                            <div class="col-1">
                                                                <button class="border-0 bg-transparent px-0 copyTime"
                                                                    data-time_out="{{ $employee->time_out }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        fill="none" viewBox="0 0 24 24"
                                                                        stroke-width="1.5" stroke="currentColor"
                                                                        class="size-6 h-25px">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round"
                                                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <div class="col d-flex pe-0">
                                                                <label class="w-65px">Actual</label>
                                                                <div class="input-group w-125px">
                                                                    <input type="text" name="actual_time_out"
                                                                        id="actual_time_out" autocomplete="off"
                                                                        class="input rounded w-125px" value="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- RMKS field -->
                                                <div class="row mt-3">
                                                    <div class="col-sm-12 d-flex">
                                                        <label class="w-65px">RMKS</label>
                                                        <div class="input-group">
                                                            <input type="text" name="remark" id="remark"
                                                                autocomplete="off" class="input rounded w-375px ms-3"
                                                                value="{{ $employee->remark }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Save button -->
                                            <input type="hidden" name="user_id" value="{{ $employee->user_id }}">
                                            <input type="hidden" name="roster_service_id"
                                                value="{{ $employee->roster_service_id }}">

                                            <div class="modal-footer pt-0">
                                                <button type="submit" class="submitButton w-100px">Save
                                                    Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-2">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <div class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 infoData " style="background-color:#099123">
                            serviceName</div>
                        flightInfo (departureAirport-arrivalAirport)
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="myDuty">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="modal-body py-2">
                        <input type="hidden" name="roster_id" id="roster-id" value="">
                        <div class="row mt-3">
                            <div class="w-150px">
                                <label class="serviceHeading">Start Time</label>
                            </div>
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-65px">Planned</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_start" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0" id="arrow-start">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <label class="w-65px">Actual</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_start" id="actual-start" autocomplete="off"
                                                   class="input rounded w-125px datetimepicker-input" value="" disabled>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="w-150px">
                                <label class="serviceHeading">Release Time</label>
                            </div>
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-65px">Planned</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_end" class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0" id="arrow-end">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <label class="w-65px">Actual</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_end" id="actual-end" autocomplete="off"
                                                   class="input rounded w-125px datetimepicker-input" value="" disabled>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-sm-12 d-flex">
                                <label class="w-175px">Remarks</label>
                                <div class="input-group">
                                    <input type="text" name="remark" id="remark" autocomplete="off" class="input rounded w-300px ms-3" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-0">
                        <button class="submitButton storeRosterBtn w-100px">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="OfficeInputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light">
                <div class="modal-header darkbluebg text-white px-2 py-1">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        Condition Name
                    </h5>
                    <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row mt-3">
                        <div class="w-150px">
                            <label class="serviceHeading">Start Time</label>
                        </div>
                        <div class="col-sm-12">
                            <div class="row w-100 mt-2">
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Planned</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button class="border-0 bg-transparent px-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Actual</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="w-150px">
                            <label class="serviceHeading">Release Time</label>
                        </div>
                        <div class="col-sm-12">
                            <div class="row w-100 mt-2">
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Planned</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                    </div>
                                </div>
                                <div class="col-1">
                                    <button class="border-0 bg-transparent px-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 h-25px">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="col d-flex pe-0">
                                    <label class="w-65px">Actual</label>
                                    <div class="input-group w-125px">
                                        <input required="" type="text" name="icao" autocomplete="off" class="input rounded w-125px" value="">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-12 d-flex">
                            <label class="w-65px">RMKS</label>
                            <div class="input-group">
                                <input required="" type="text" name="iata" autocomplete="off" class="input rounded w-375px ms-3" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit" class="submitButton w-100px">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
</x-default-layout>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize DateTimePicker with date range
        function initDateTimePicker(plannedStart, plannedEnd) {
            $(".datetimepicker-input").datetimepicker({
                format: 'y-M-d H:i',
                step: 5,
                closeOnDateSelect: true,
                minDate: plannedStart ? new Date(plannedStart) : false, // Set min date to planned start
                maxDate: plannedEnd ? new Date(plannedEnd) : false // Set max date to planned end
            });
        }

        // Handle Start Time Arrow Button Click
        document.getElementById('arrow-start').addEventListener('click', function() {
            var plannedStart = document.querySelector("input[name='planned_start']").value;
            var plannedEnd = document.querySelector("input[name='planned_end']").value;

            document.getElementById('actual-start').value = plannedStart;
            document.getElementById('actual-start').disabled = false; // Enable the actual start field

            // Reinitialize DateTimePicker with the correct range
            initDateTimePicker(plannedStart, plannedEnd);
        });

        // Handle Release Time Arrow Button Click
        document.getElementById('arrow-end').addEventListener('click', function() {
            var plannedStart = document.querySelector("input[name='planned_start']").value;
            var plannedEnd = document.querySelector("input[name='planned_end']").value;

            document.getElementById('actual-end').value = plannedEnd;
            document.getElementById('actual-end').disabled = false; // Enable the actual end field

            // Reinitialize DateTimePicker with the correct range
            initDateTimePicker(plannedStart, plannedEnd);
        });
    });



    $(document).ready(function() {
        $('.inputBtn').on('click', function() {
            // Get data from the clicked row
            let rosterId = $(this).data('roster-id');
            let serviceName = $(this).data('service-name');
            let flightInfo = $(this).data('flight-info');
            let departureAirport = $(this).data('departure-airport');
            let arrivalAirport = $(this).data('arrival-airport');
            let plannedStart = $(this).data('planned-start');
            let plannedEnd = $(this).data('planned-end');

            $("#roster-id").val(rosterId);

            // Append data into modal title and planned time inputs
            $("#inputTime .modal-title").html(`
            <div class="label-warning-PlnStaff text-light text-center rounded w-75px fs-8 me-2 infoData" style="background-color:#099123">
                ${serviceName}
            </div>
            ${flightInfo} (${departureAirport}-${arrivalAirport})
        `);

            // Set Planned Start and End times
            $("input[name='planned_start']").val(plannedStart);
            $("input[name='planned_end']").val(plannedEnd);


        });

        document.querySelector('.storeRosterBtn').addEventListener('click', function(e) {
            e.preventDefault(); // Prevent the form from submitting normally
            // Get values from the modal fields
            var rosterId = document.getElementById('roster-id').value;
            var actualStart = document.getElementById('actual-start').value;
            var actualEnd = document.getElementById('actual-end').value;
            var remark = document.getElementById('remark').value;

            actualStart = moment(actualStart, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');
            actualEnd = moment(actualEnd, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');


            var formData = {
                roster_id: rosterId,
                actual_start: actualStart,
                actual_end: actualEnd,
                remark: remark,
            };

            // Example of sending the data via AJAX (you can customize the URL)
            $.ajax({
                url: '/hr/store-my-duties',
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Include the CSRF token in the headers
                },

            });
            $('#inputTime').modal('hide');
            $('#myDuty').trigger('reset');
            location.reload();
        });
    });
</script>
