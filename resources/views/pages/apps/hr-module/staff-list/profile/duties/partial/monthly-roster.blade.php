@foreach ($weeksData as $week)
    <div class="week">
        <div class="d-flex justify-content-between">
            <h4 class="ms-2 mb-0 mt-5">Week {{ $week['week_number'] }}</h4>
            <button class="submitButton w-90px expand-week-btn" data-week="{{ $week['week_number'] }}">Expand
                All</button>
        </div>
        <div class="grid-container">
            @foreach ($week['days'] as $dayIndex => $day)
                <div class="dateBox mt-5 py-2 px-1 collapse-toggle-btn cursor-pointer border border-3 border-light"
                    data-week="{{ $week['week_number'] }}"
                    @if ($day['duties']->isNotEmpty()) id="collapseIcon"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}"
                        aria-expanded="false"
                        aria-controls="collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}" @endif>

                    <h5 class="fs-7 text-nowrap text-center">{{ $day['date'] }} {{ $day['day_name'] }}
                    </h5>

                    @if ($day['on_leave'] && !$day['has_duties'])
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                <div class="card position-relative p-3 rounded w-125px Leave h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Leave
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($day['is_holiday_off'] && !$day['has_duties'])
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Public Holiday
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>    
                    @elseif($day['is_day_off'] && !$day['has_duties'])
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                <div class="card position-relative p-3 rounded w-125px dayOff h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Day Off
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif($day['is_not_available'])
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                <div class="card position-relative p-3 rounded w-125px NotAvailable h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Not Available
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @elseif ($day['has_duties'])
                        <div class="mt-2 d-flex justify-content-center align-items-center flex-column">
                            <span
                                class="label-warning-PlnStaff rounded fs-8 text-light p-1 text-center d-block w-125px mb-2">
                                Start Time
                                {{ $day['StartTime'] ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '--:--' }}
                            </span>
                            <span
                                class="label-warning-ActStaff rounded fs-8 text-light p-1 text-center d-inline-block w-125px mb-2">
                                End Time
                                {{ $day['EndTime'] ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '--:--' }}
                            </span>
                            <span
                                class="breakTime BreakTimeBtn text-light rounded fs-8  p-1 text-center d-inline-block w-125px mb-2">
                                Break Time
                                @if ($day['breakHours'] == 0.0)
                                    {{ $day['breakMinutes'] == 0 ? '-' : $day['breakMinutes'] . 'm' }}
                                @else
                                    {{ number_format($day['breakHours'], 2) }}h
                                    {{ $day['breakMinutes'] }}m
                                @endif
                            </span>
                            <span
                                class="label-warning-slaStaff rounded fs-8 text-light p-1 text-center d-inline-block w-125px">
                                Duty Period {{ $day['total_period_hours'] ?? '0.00' }}hr
                            </span>

                        </div>
                    @else
                        <div class="row h-75 align-items-center">
                            <div class="col-lg-12 col-sm-2 d-flex justify-content-center pb-3">
                                <div class="card position-relative p-3 rounded w-125px unassign h-25px">
                                    <div class="card-details h-100 d-grid">
                                        <p class="mb-2 text-title text-nowrap text-center fw-bold fs-7 mb-0 mt-2">
                                            Unassigned
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @foreach ($week['days'] as $dayIndex => $day)
            @if ($day['duties']->isNotEmpty())
                <div class="row mb-5 collapse" id="collapse_roster_{{ $week['week_number'] }}_{{ $dayIndex }}"
                    data-week="{{ $week['week_number'] }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mt-5 ms-2 mt-5 ms-2 fs-7">
                            {{ \Carbon\Carbon::parse($day['date'])->format('Y-m-d l') ?? '-' }}
                        </h5>

                        <div class="d-flex align-items-center mt-5 ms-2">
                            @can('Rosters / Hours Duties Edit')
                                <button type="button"
                                    class="submitButton AddBreakTimeBtn h-25px w-125px d-flex justify-content-between align-items-center me-3 my-0 text-nowrap"
                                    data-date="{{ \Carbon\Carbon::parse($day['date'])->format('Y-m-d') }}"
                                    data-employee="{{ $employee_id }}"
                                    data-start-time="{{ $day['StartTime'] !== null ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '-' }}"
                                    data-end-time="{{ $day['EndTime'] !== null ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '-' }}">Add
                                    Break Time
                                    <i class="ki-duotone ki-plus-circle fs-2 text-white">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </button>
                            @endcan

                            <span class="label-warning-PlnStaff rounded fs-7 text-light p-1">Start
                                time
                                {{ $day['StartTime'] ? \Carbon\Carbon::parse($day['StartTime'])->format('H:i') : '-' }}
                            </span><span class="label-warning-ActStaff rounded fs-7 text-light p-1 ms-3">End
                                Time
                                {{ $day['EndTime'] ? \Carbon\Carbon::parse($day['EndTime'])->format('H:i') : '--:--' }}</span>
                            <span style="background-color: #eb9a00" class="rounded fs-7 text-light p-1 ms-3">Total Duty
                                Time
                                {{ $day['total_duty_hours'] ?? '0' }}</span>
                            <span style="background-color: #FF680B" class=" rounded fs-7 text-light p-1 ms-3">Total
                                Shift
                                Time
                                {{ $day['shiftFormattedTime'] ?? '0' }}</span>
                            <span style="background-color: #B52950" class=" rounded fs-7 text-light p-1 ms-3">Break
                                Time
                                {{ $day['formattedDutyBreakTime'] ?? '0' }}</span>
                        </div>
                    </div>

                    @foreach ($day['duties'] as $duty)
                        @if (isset($duty->type) && $duty->type == 'reporting_period')
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #e8c900">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Reporting Time
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($duty->is_travel == 1)
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #BD740E">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                {{ $duty->terminal_name ? $duty->terminal_name : '' }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif ($duty->is_break == 1)
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #B52950">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Break
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @elseif (isset($duty->type) && $duty->type == 'Release_period')
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card position-relative p-0 h-55px rounded"
                                    style="background-color: #e8c900">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px">
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px">
                                                Release Period
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start ps-5 'mt-n1'">
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            @php

                                $turnaround_service = null;
                                $departure_service = null;
                                $arrival_service = null;

                                // Get Condition Data
                                $condition_id = $duty->condition_id;
                                $condition = \App\Models\HRM\Condition::where('id', $condition_id)->first();
                                if ($condition) {
                                    $condition_name = $condition->abbr;
                                } else {
                                    $condition_name = 'Office Duty';
                                }

                                $cardClass = '';
                                $Color = '';
                                $ActualTimeIn = $duty->actual_time_in;
                                $ActualTimeOut = $duty->actual_time_out;

                                $service_abbr = $duty->airlineSla?->services
                                    ? $duty->airlineSla?->services?->abbr
                                    : '-';

                                $rosterService = $duty->rosterService;
                                $slaService = $rosterService ? $rosterService->slaService : null;

                                if ($slaService) {
                                    $AirlineSlaService = \App\Models\Admin\Sla::where(
                                        'id',
                                        $slaService->airline_sla_id,
                                    )->first();
                                    $DutyService = $AirlineSlaService != null ? $AirlineSlaService->services : null;
                                    $Color = !$duty->is_training
                                        ? ($DutyService && $DutyService->color
                                            ? $DutyService->color
                                            : '')
                                        : '#ff8ca0';
                                    $cardClass = $slaService->abbr;
                                    $cardClass = $slaService->abbr;
                                    $turnaround_service = $slaService->turnaround_service ?? null;
                                    $departure_service = $slaService->departure_service ?? null;
                                    $arrival_service = $slaService->arrival_service ?? null;
                                }

                                $flight = \App\Models\Admin\Flight::where('id', $duty->flight_id)->first();

                                if ($flight) {
                                    $flight_info = $flight->flight_info;
                                } else {
                                    $flight_info = '';
                                }

                                if ($ActualTimeIn !== null && $ActualTimeOut !== null) {
                                    $cardClass = 'markedDuties';
                                }

                                // Show Terminal
                                $airline = \App\Models\Admin\Airline::where('id', $duty->airline_id)
                                    ->select('id')
                                    ->with(['airlineHandlingAirports.airlineAirportTerminals'])
                                    ->first();

                                $terminal_name = null; // Default fallback

                                if ($airline) {
                                    $airlineHandlingAirport = $airline->airlineHandlingAirports
                                        ->where('airport_id', $duty->airport_id)
                                        ->first();

                                    if ($airlineHandlingAirport) {
                                        $assignedTerminals = $airlineHandlingAirport->airlineAirportTerminals;
                                        $firstTerminal = $assignedTerminals->last(); // or first() based on your logic

                                        if ($firstTerminal) {
                                            $terminal_id = $firstTerminal->airport_terminal_id;
                                            $terminal = \App\Models\AirportTerminal::find($terminal_id);
                                            $terminal_name = $terminal?->terminal_name;
                                        }
                                    }
                                }
                            @endphp
                            <div class="col-lg-2 col-sm-6 my-5">
                                <div class="card card-duty position-relative p-0 h-55px rounded {{ $duty->roster_type_id == 1 ? 'CKIN' . ' text-light' : ($duty->roster_type_id == 2 && $cardClass == 'markedDuties' ? $cardClass : 'officeDuties') }}"
                                    style="background-color: {{ $cardClass == 'markedDuties' ? '' : $Color }}">
                                    <div class="card-details h-100 d-grid">
                                        <div
                                            class="d-flex justify-content-between align-items-center min-w-140px min-w-135px
                                                     {{-- {{ $cardClass == 'markedDuties' ? 'mt-1' : ' ' }} --}}
                                                       {{ $duty->roster_type_id == 2 ? 'px-1' : '' }}">
                                            <div
                                                class="d-flex  {{ $duty->roster_type_id == 2 ? 'd-none mt-n1' : '' }}">
                                                @if ($turnaround_service && $turnaround_service == 1)
                                                    <span class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                        style="margin-top: 3px"> T </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                        style="margin-top:2px">
                                                        {{ $terminal_name }}</p>
                                                @elseif($departure_service && $departure_service == 1)
                                                    <span class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                        style="margin-top: 3px"> D </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                        style="margin-top:2px">
                                                        {{ $terminal_name }}</p>
                                                @elseif ($arrival_service && $arrival_service == 1)
                                                    <span class="IconCircle bg-white h-15px w-15px pt-0 fs-7"
                                                        style="margin-top: 3px"> A </span>
                                                    <p class="mb-0 text-title text-nowrap ms-1 fs-7"
                                                        style="margin-top:2px">
                                                        {{ $terminal_name }}</p>
                                                @endif
                                            </div>
                                            <p class="mb-0 text-title text-nowrap text-center fw-bold fs-7 h-20px"
                                                style="margin-top:2px">
                                                @if ($duty->roster_type_id == 1)
                                                    {{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}
                                                @elseif($duty->roster_type_id == 2)
                                                    {{ $condition_name != '-' ? $condition_name : ($condition_name == '-' && $service_abbr == '-' ? 'Office Duty' : $service_abbr) }}
                                                @endif
                                            </p>
                                            <p class="mb-0 text-nowrap text-center fs-7 {{ $flight_info ? 'h-20px' : '' }}"
                                                style="margin-top:2px">
                                                {{ $flight_info }}
                                            </p>

                                        </div>

                                        <div class="">
                                            <p
                                                class="mb-0 fs-7 text-nowrap rounded text-start ps-5 {{ $cardClass == 'markedDuties' ? 'mt-n1' : 'mt-n1' }}">
                                                PLN -
                                                {{ \Carbon\Carbon::parse($duty->time_in)->format('H:i') }}-{{ \Carbon\Carbon::parse($duty->time_out)->format('H:i') }}
                                            </p>
                                            <p class="mb-0 fs-7 text-nowrap rounded text-start mt-n1 ps-5">
                                                ACT -
                                                @if ($ActualTimeIn !== null && $ActualTimeOut !== null)
                                                    {{ \Carbon\Carbon::parse($ActualTimeIn)->format('H:i') }}-{{ \Carbon\Carbon::parse($ActualTimeOut)->format('H:i') }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    @can('Rosters / Hours Duties Edit')
                                        @if ($ActualTimeIn == null && $ActualTimeOut == null)
                                            <button
                                                class="card-button MarkedDutyButton rounded-3 text-nowrap px-lg-1 px-xxl-2 fs-5 position-absolute border-0"
                                                data-bs-toggle="modal" data-bs-target="#inputTime"
                                                data-roster-id="{{ $duty->id }}"
                                                @if ($duty->roster_type_id == 1) data-services-name="{{ $slaService && $slaService->abbr ? $slaService->abbr : '-' }}{{ $duty->is_training ? '-T' : '' }}"
                                                data-services-color="{{ $Color ? $Color : '' }}"
                                                data-terminal="{{ $terminal_name }}"
                                                @elseif($duty->roster_type_id == 2)
                                                data-condition-name="{{ $condition_name }}"
                                                data-services-name="{{ $service_abbr }}" @endif
                                                data-roster-type="{{ $duty->roster_type_id }}"
                                                data-planned-start="{{ $duty->time_in }}"
                                                data-service="{{ $slaService }}"
                                                data-planned-end="{{ $duty->time_out }}">Mark
                                                Duty</button>
                                        @endif
                                    @endcan

                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        @endforeach

        <hr>
    </div>
@endforeach

<div class="row">
    <div class="col-sm-12 d-flex flex-wrap">
        <span
            class="w-150px officeDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Office
            Duties</span>
        <span
            class="w-150px markedDuties h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Marked
            Duties</span>
        <span
            class="w-150px Leave h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
            style="height: 25px !important">Leave</span>
        <span
            class="w-150px dayOff h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center"
            style="height: 25px !important">Day
            Off</span>
        <span
            class="w-150px unassign h-25px text-center text-dark fs-7 me-4 rounded mt-2 d-flex justify-content-center align-items-center">Unassigned</span>
    </div>
    <div class="col-sm-12 d-flex flex-wrap">
        @foreach ($services as $service)
            <span
                class="color_item flight_color w-65px ADMN h-25px text-center text-white fs-7 me-6 rounded mt-4 d-flex justify-content-center align-items-center"
                style="background-color: {{ $service->color }}">{{ $service->abbr }}</span>
        @endforeach
    </div>
</div>
