<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    @section('title')
        My Duties
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-200px secondStep">My Duties</a></li>
            </ul>
        </div>
    </div>
    <form method="GET" action="{{ url('/hr/my-duties') }}">
        <div class="row ps-lg-7 mt-3">
            <div class="col-lg-2 col-sm-6 d-flex">
                <div class="w-80px mt-2">From</div>
                <div class="input-group mt-2">
                    <input type="text" name="from_date" autocomplete="off" class="input rounded h-25px datepicker"
                        value=" {{ $fromDate ? $fromDate : '' }}">
                </div>
            </div>
            <div class="col-lg-2 col-sm-6 d-flex ps-9">
                <div class="w-40px mt-2">To</div>
                <div class="input-group mt-2">
                    <input type="text" name="to_date" autocomplete="off" class="input rounded h-25px datepicker"
                        value="{{ $toDate ? $toDate : '' }}">
                </div>
            </div>
            <div class="col-lg-2 col-sm-6">
                <button type="submit" class="submitButton h-25px" fdprocessedid="1m7a86">Submit</button>
            </div>
            <div class="col-sm-6 mt-1">
                <div class="d-flex justify-content-end exportBtns">
                    <button type="button" class="btn btn-primary w-95px btn-sm" data-kt-menu-trigger="click"
                        data-kt-menu-placement="bottom-end">
                        <i class="ki-duotone ki-exit-up fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                        Export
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
                </div>
            </div>
        </div>
    </form>
    <div class="table-responsive">
        <table id="myDutyTable" class="table mt-4 tableStandard">
            <thead class="text-center h-20px">
                <tr>
                    <th class="px-5 text-nowrap align-middle text-center" rowspan="2">No.</th>
                    <th class="px-5 align-middle" scope="col" rowspan="2">Details</th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">Airline</th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">Service</th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">PLN-Start Date Time</th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">ACT-Start Date Time</th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">PLN-Release Date Time
                    </th>
                    <th class="px-5 align-middle" scope="col" nowrap="nowrap" rowspan="2">ACT-Release Date
                        Time
                    </th>
                    <th class="px-5 align-middle text-nowrap" scope="col" colspan="2">Break Time</th>
                    <th class="px-5 align-middle" scope="col" rowspan="2">RMKS</th>
                    <th class="px-5 align-middle" scope="col" rowspan="2">Actions</th>
                </tr>
                <tr>
                    <th class="px-5">From</th>
                    <th class="px-5">To</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rosterEmployees as $rosEmployee)
                    @php
                        //Get Roster Data
                        $roster_id = $rosEmployee->roster_id;
                        $roster = \App\Models\HRM\Roster::where('id', $roster_id)->first();

                        // Get Condition Data
                        $condition_id = $rosEmployee->condition_id;
                        $condition = \App\Models\HRM\Condition::where('id', $condition_id)->first();
                        if ($condition) {
                            $condition_name = $condition->name;
                        } else {
                            $condition_name = '-';
                        }

                        // Get Sla Service For Operational Roster
                        $sla_id = $rosEmployee->sla_id;
                        $service = \App\Models\HRM\Service::where('id', $sla_id)->first();

                        if ($service) {
                            $service_abbr = $service->abbr;
                        } else {
                            $service_abbr = '-';
                        }

                        $rosterService = $rosEmployee->rosterService;

                        if ($rosterService) {
                            $slaService = $rosterService->slaService;

                            if ($slaService) {
                                $turnaround_service = $slaService->turnaround_service ?? null;
                                $departure_service = $slaService->departure_service ?? null;
                                $arrival_service = $slaService->arrival_service ?? null;
                            }
                        }

                        $flight = $rosterService->flight;

                        if ($flight) {
                            $flight_info = $flight->flight_info;
                            $departureAirport = \App\Models\HRM\Airport::where(
                                'id',
                                $flight->departure_airport_id,
                            )->first();
                            $arrivalAirport = \App\Models\HRM\Airport::where(
                                'id',
                                $flight->arrival_airport_id,
                            )->first();

                            // Show Airline which is assigned to the Flight
                            $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                            $airline_icao_codes_str = $airline->iata . ' | ' . $airline->icao . ' | ' . $airline->name;
                        } else {
                            $flight_info = '';
                            $departureAirport = 'N/A';
                            $arrivalAirport = 'N/A';
                            $airline_icao_codes_str = '-';
                        }

                        //office Duty Airline
                        $offAirline = \App\Models\HRM\Airline::where('id', $rosEmployee->airline_id)->first();

                        $offAirline_icao_codes = array_filter([
                            $offAirline->iata ?? null,
                            $offAirline->icao ?? null,
                            $offAirline->name ?? null,
                        ]);

                        $offAirline_icao_codes_str = !empty($offAirline_icao_codes)
                            ? implode(' | ', $offAirline_icao_codes)
                            : '-';

                        // Show Break Time
                        $breaks = \App\Models\HRM\StaffBreak::where(
                            'roster_service_employee_id',
                            $rosEmployee->id,
                        )->get();

                        foreach ($breaks as $break) {
                            $break_from = date('h:i', strtotime($break->from));
                            $break_to = date('h:i', strtotime($break->to));
                        }

                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        @if ($roster->type == 1)
                            <td>{{ $flight_info }} {{ $departureAirport?->iata_code ?? ' ' }} -
                                {{ $arrivalAirport?->iata_code ?? '' }}<br>
                                <div class="d-flex">
                                    @if ($slaService && $slaService->turnaround_service == 1)
                                        <div
                                            class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            TURNAROUND
                                        </div>
                                        {{ date('d-M-Y h:i', strtotime($flight->scheduled_departure_time)) }}
                                    @elseif($slaService && $slaService->departure_service == 1)
                                        <div
                                            class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            DEPARTURE
                                        </div>
                                        {{ $flight?->scheduled_departure_time ? date('d-M-Y h:i', strtotime($flight->scheduled_departure_time)) : '' }}
                                    @elseif ($slaService && $slaService->arrival_service == 1)
                                        <div
                                            class="label-warning-ActStaff text-light text-center rounded w-75px fs-8 me-2 ">
                                            ARRIVAL
                                        </div>
                                        {{ date('d-M-Y h:i', strtotime($flight->scheduled_arrival_time)) }}
                                    @endif

                                </div>
                            </td>
                        @elseif ($roster->type == 2)
                            <td>{{ $condition_name }}</td>
                        @endif

                        @if ($roster->type == 1)
                            <td>
                                @php
                                    $airline = \App\Models\HRM\Airline::where('id', $flight->airline_id)->first();
                                @endphp
                                @if ($airline)
                                    <a target="_blank"
                                        href="{{ route('admin.airline-list.index', ['id' => $airline->id, 'mode' => 'edit']) }}">
                                        {{ $airline_icao_codes_str }}
                                    </a>
                                @else
                                    {{ $airline_icao_codes_str }} {{-- Display text without a link if airline not found --}}
                                @endif
                            </td>
                        @else
                            <td>
                                @php
                                    $offAirline = \App\Models\HRM\Airline::where(
                                        'id',
                                        $rosEmployee->airline_id,
                                    )->first();
                                @endphp
                                @if ($offAirline)
                                    <a target="_blank"
                                        href="{{ route('admin.airline-list.index', ['id' => $offAirline->id, 'mode' => 'edit']) }}">
                                        {{ $offAirline_icao_codes_str }} {{-- Assuming 'icao_code' is the correct column in the database --}}
                                    </a>
                                @else
                                    {{ $offAirline_icao_codes_str }} {{-- Display existing string if no airline found --}}
                                @endif
                            </td>
                        @endif

                        @if ($roster->type == 1)
                            <td>{{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}</td>
                        @elseif($roster->type == 2)
                            <td>{{ $service_abbr }}</td>
                        @endif
                        <td>{{ $rosEmployee->time_in ? \Carbon\Carbon::parse($rosEmployee->time_in)->format('d-M-Y h:i') : '-' }}
                        </td>
                        <td>{{ $rosEmployee->actual_time_in ? \Carbon\Carbon::parse($rosEmployee->actual_time_in)->format('d-M-Y h:i') : '-' }}
                        </td>
                        <td>{{ $rosEmployee->time_out ? \Carbon\Carbon::parse($rosEmployee->time_out)->format('d-M-Y h:i') : '-' }}
                        </td>
                        <td>{{ $rosEmployee->actual_time_out ? \Carbon\Carbon::parse($rosEmployee->actual_time_out)->format('d-M-Y h:i') : '-' }}
                        </td>

                        <td>
                            @if ($breaks->count() > 0)
                                @foreach ($breaks as $break)
                                    <div>{{ date('h:i', strtotime($break->from)) }}
                                    </div>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if ($breaks->count() > 0)
                                @foreach ($breaks as $break)
                                    <div>{{ date('h:i', strtotime($break->to)) }}
                                    </div>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $rosEmployee->remark ?? '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="editBtn inputBtn rounded" data-bs-toggle="modal"
                                    data-bs-target="#inputTime" data-roster-id="{{ $rosEmployee->id }}"
                                    @if ($roster->type == 1) data-service-name="{{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}"
                                    data-flight-info="{{ $flight?->flight_info ?? 'N/A' }}"
                                    data-departure-airport="{{ $departureAirport?->iata_code ?? 'N/A' }}"
                                    data-arrival-airport="{{ $arrivalAirport?->iata_code ?? 'N/A' }}"
                                    @elseif($roster->type == 2)
                                        data-condition-name="{{ $condition_name }}"
                                    data-services-name="{{ $service_abbr }}" @endif
                                    data-roster-type="{{ $roster->type }}"
                                    data-planned-start="{{ $rosEmployee->time_in }}"
                                    data-planned-end="{{ $rosEmployee->time_out }}">Input Actuals
                                </button>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
    <div class="modal fade" id="inputTime" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content bg-light" style="width: 90%">
                <div class="modal-header darkbluebg text-white px-2 py-2">
                    <h5 class="modal-title fs-6 text-white fw-bold d-flex align-items-center">
                        flightInfo (departureAirport-arrivalAirport)
                        <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px editBtn"
                            style="background-color:#ffdd00 !important;padding-top:0.12rem">
                            serviceName
                        </div>
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>

                <form id="myDuty">
                    <meta name="csrf-token" content="{{ csrf_token() }}">
                    <div class="modal-body py-2">
                        <input type="hidden" name="roster_id" id="roster-id" value="">
                        <input type="hidden" name="time_in" id="timein" value="">


                        <div class="row mt-3">
                            {{-- <div class="w-150px">
                                <label class="serviceHeading">Start Time</label>
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="row w-100 mt-2">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px"></label>

                                        <div class="input-group w-125px text-center">
                                            <label class="w-115px">Planned</label>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">

                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <div class="col text-center"><label class="w-65px">Actual</label>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row w-100 mt-7">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">Start Time</label>

                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_start"
                                                class="input rounded pln_start" readonly>
                                        </div>
                                    </div>


                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0"
                                                id="arrow-start">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_start" id="actual-start"
                                                autocomplete="off" class="input rounded w-125px datetimepicker-input"
                                                value="" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-5">
                            {{-- <div class="w-150px">
                                <label class="serviceHeading"></label>
                            </div> --}}
                            <div class="col-sm-12">
                                <div class="row w-100 mt-5">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">Release Time</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="planned_end" class="input rounded" readonly>
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        <div class="col-1">
                                            <button type="button" class="border-0 bg-transparent px-0"
                                                id="arrow-end">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="size-6 h-25px">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name="actual_end" id="actual-end"
                                                autocomplete="off" class="input rounded w-125px datetimepicker-input"
                                                value="" disabled>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="w-150px">
                                <label class="serviceHeading">Break Time</label>
                            </div>
                            <div class="col-sm-12">
                                <div class="row w-100 mt-5">
                                    <div class="col d-flex pe-0">
                                        <label class="w-100px">From</label>
                                        <div class="input-group w-125px">
                                            <input type="text" name="from" id="from"
                                                class="input rounded datetimepicker-input" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="col-1">
                                        To
                                    </div>
                                    <div class="col d-flex pe-0">
                                        <div class="input-group w-125px">
                                            <input type="text" name="to" id="to" autocomplete="off"
                                                class="input rounded w-125px datetimepicker-input" value="">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="row mt-7 mb-4">
                            <div class="col-sm-12 d-flex">
                                <label class="w-95px">Remarks</label>
                                <div class="input-group w-300px ps-2">
                                    <input type="text" name="remark" id="remark" autocomplete="off"
                                        class="input rounded w-300px" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-4">
                        <button class="submitButton submitButton-green storeRosterBtn w-100px">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script type="text/javascript">
            $(document).ready(function() {
                $('#myDutyTable').DataTable({
                    processing: true,
                    searching: true,
                    paging: true,
                    pageLength: 500,
                    lengthMenu: [
                        [10, 25, 50, 100, 500, -1],
                        [10, 25, 50, 100, 500, "All"]
                    ],
                    dom: 'lfrtip',
                    fixedHeader: true,
                    scrollX: true, // Enable horizontal scrolling
                    fixedColumns: {
                        leftColumns: 2,
                    },
                    initComplete: function() {
                        const $tableWrapper = $('#myDutyTable').closest(
                            '.dataTables_wrapper');
                        const $scrollBody = $tableWrapper.find('.dataTables_scrollBody')
                            .first(); // Use first to avoid multiple matches
                        enableHorizontalScrollOnDrag($scrollBody);
                    },
                    drawCallback: function(settings) {
                        var table = this.api();
                        table.column(0, {
                            order: 'applied'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = i + 1;
                        });
                    }
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                // Initialize DateTimePicker with date range
                function initDateTimePicker(plannedStart, plannedEnd) {

                    $(".datetimepicker-input").datetimepicker({
                        format: 'y-M-d H:i',
                        step: 5,
                        closeOnDateSelect: true,
                        minDate: plannedStart ? new Date(plannedStart) : false, // Set min date to planned start
                        maxDate: plannedEnd ? new Date(plannedEnd) : false, // Set max date to planned end
                    });

                }


                // Handle Start Time Arrow Button Click
                document.getElementById('arrow-start').addEventListener('click', function() {
                    var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                    var plannedStart = document.querySelector("input[name='planned_start']").value;
                    var plannedEnd = document.querySelector("input[name='planned_end']").value;

                    var plannedStartDate = plannedStart.split(' ')[0];

                    // Compare today's date with the planned start date
                    if (plannedStartDate <= today) {
                        document.getElementById('actual-start').value = plannedStart;
                        document.getElementById('actual-start').disabled = false;

                        // Reinitialize DateTimePicker with the correct range
                        initDateTimePicker(plannedStart, plannedEnd);
                    } else {
                        alert('Start time can only be set for today or earlier..');
                    }
                });


                // Handle Release Time Arrow Button Click
                document.getElementById('arrow-end').addEventListener('click', function() {
                    var today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
                    var plannedStart = document.querySelector("input[name='planned_start']").value;
                    var plannedEnd = document.querySelector("input[name='planned_end']").value;

                    var plannedStartDate = plannedStart.split(' ')[0];

                    // Compare today's date with the planned start date
                    if (plannedStartDate <= today) {
                        document.getElementById('actual-end').value = plannedEnd;
                        document.getElementById('actual-end').disabled = false; // Enable the actual end field

                        // Reinitialize DateTimePicker with the correct range
                        initDateTimePicker(plannedStart, plannedEnd, '#from', '#to');
                    } else {
                        alert('Release time can only be set for today or earlier.');
                    }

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
                    let conditionName = $(this).data('condition-name');
                    let rosterType = $(this).data('roster-type');
                    let servesName = $(this).data('services-name');


                    $("#roster-id").val(rosterId);

                    // Append data into modal title and planned time inputs
                    if (rosterType == 1) {

                        $("#inputTime .modal-title").html(`
            ${flightInfo} (${departureAirport}-${arrivalAirport})
            <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px" style="background-color:#ffdd00 !important;padding-top:0.12rem">
                ${serviceName}
            </div>
              `);
                    } else {
                        $("#inputTime .modal-title").html(`
                ${conditionName}
                <div class="text-dark text-center rounded w-75px fs-8 ms-2 infoData h-20px" style="background-color:#ffdd00 !important;padding-top:0.12rem">
                    ${servesName}
                </div>
                  `);
                    }

                    // Set Planned Start and End times
                    var PlannedStartTime = plannedStart.replace(/:00$/, '');
                    var PlannedEndTime = plannedEnd.replace(/:00$/, '');
                    $("input[name='planned_start']").val(PlannedStartTime);
                    $("input[name='planned_end']").val(PlannedEndTime);
                    $("#timein").val(plannedStart);

                    function initDateTimePicker(fromElement, toElement) {
                        // Get the value of time_in and convert to a Date object
                        const timeIn = document.getElementById('timein').value;

                        const dateIn = timeIn ? new Date(timeIn) : null;

                        // Initialize the DateTimePicker for "From" and "To"
                        $(fromElement).datetimepicker({
                            format: 'y-M-d H:i',
                            step: 5,
                            closeOnDateSelect: true,
                            minDate: dateIn, // Set minimum date to time_in
                            maxDate: dateIn // Set maximum date to time_in
                        });

                        $(toElement).datetimepicker({
                            format: 'y-M-d H:i',
                            step: 5,
                            closeOnDateSelect: true,
                            minDate: dateIn, // Set minimum date to time_in
                            maxDate: dateIn // Set maximum date to time_in
                        });
                    }

                    // Initialize DateTimePicker for "From" and "To" fields
                    initDateTimePicker('#from', '#to');

                });

                document.querySelector('.storeRosterBtn').addEventListener('click', function(e) {
                    e.preventDefault(); // Prevent the form from submitting normally
                    // Get values from the modal fields
                    var rosterId = document.getElementById('roster-id').value;
                    var actualStart = document.getElementById('actual-start').value;
                    var actualEnd = document.getElementById('actual-end').value;
                    var remark = document.getElementById('remark').value;
                    var from = document.getElementById('from').value;
                    var to = document.getElementById('to').value;

                    // actualStart = moment(actualStart, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');
                    // actualEnd = moment(actualEnd, 'DD-MMM-YY HH:mm').format('YYYY-MM-DD HH:mm:ss');


                    var formData = {
                        roster_id: rosterId,
                        actual_start: actualStart,
                        actual_end: actualEnd,
                        remark: remark,
                        from: from,
                        to: to,
                    };

                    // Example of sending the data via AJAX (you can customize the URL)
                    $.ajax({
                        url: '/hr/store-my-duties',
                        type: 'POST',
                        data: formData,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Include the CSRF token in the headers
                        },

                    });
                    $('#inputTime').modal('hide');
                    $('#myDuty').trigger('reset');
                    location.reload();
                });
            });
        </script>
    @endpush
</x-default-layout>
